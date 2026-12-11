<?php
declare(strict_types=1);

// Application SQL logging only: no database schema or server settings change.
function queryLogValue(mixed $value): string
{
    return strtr(var_export($value, true), ["\r" => '\r', "\n" => '\n', "\t" => '\t']);
}

function querySqlLiteral(mixed $value, mysqli $db, string $type = 's'): string
{
    if ($value === null) {
        return 'NULL';
    }
    if ($type === 'i') {
        return (string)(int)$value;
    }
    if ($type === 'd') {
        return var_export((float)$value, true);
    }
    return "'" . $db->real_escape_string((string)$value) . "'";
}

// Replace parameter markers only, leaving question marks in SQL strings,
// quoted identifiers and comments untouched. This text is for logging only.
function expandedQuerySql(string $sql, array $parameters, mysqli $db, string $types = ''): string
{
    $output = '';
    $parameter = 0;
    $quote = null;
    $comment = null;
    $length = strlen($sql);
    for ($i = 0; $i < $length; $i++) {
        $char = $sql[$i];
        $next = $sql[$i + 1] ?? '';
        $output .= $char;
        if ($comment === 'line') {
            if ($char === "\n" || $char === "\r") $comment = null;
        } elseif ($comment === 'block') {
            if ($char === '*' && $next === '/') {
                $output .= $next;
                $i++;
                $comment = null;
            }
        } elseif ($quote !== null) {
            if ($char === '\\' || ($char === $quote && $next === $quote)) {
                $output .= $next;
                $i++;
            } elseif ($char === $quote) {
                $quote = null;
            }
        } elseif ($char === "'" || $char === '"' || $char === '`') {
            $quote = $char;
        } elseif ($char === '#') {
            $comment = 'line';
        } elseif ($char === '-' && $next === '-' && ord($sql[$i + 2] ?? ' ') <= 32) {
            $comment = 'line';
        } elseif ($char === '/' && $next === '*') {
            $output .= $next;
            $i++;
            $comment = 'block';
        } elseif ($char === '?' && array_key_exists($parameter, $parameters)) {
            $output = substr($output, 0, -1) . querySqlLiteral($parameters[$parameter], $db, $types[$parameter] ?? 's');
            $parameter++;
        }
    }
    return $output;
}

function logSql(string $sql, array $parameters, float $started, ?Throwable $error = null, string $phase = 'EXECUTE'): void
{
    static $requestId = null;
    static $writeWarning = false;
    $requestId ??= bin2hex(random_bytes(8));
    $time = (new DateTimeImmutable('now', new DateTimeZone('Asia/Dhaka')))->format('Y-m-d H:i:s.u P');
    $actor = $_SESSION['user'] ?? (PHP_SAPI === 'cli' ? 'CLI' : 'guest');
    $action = $_POST['action'] ?? $_GET['view'] ?? 'page-load';
    $entry = '-- [' . $time . '] request=' . $requestId
        . ' user=' . queryLogValue($actor) . ' action=' . queryLogValue($action)
        . ' database=' . queryLogValue(DB_NAME) . ' phase=' . $phase
        . ' status=' . ($error === null ? 'OK' : 'ERROR')
        . ' duration_ms=' . number_format((microtime(true) - $started) * 1000, 3, '.', '') . PHP_EOL
        . rtrim(rtrim($sql), ';') . ';' . PHP_EOL;
    if ($error !== null) {
        $entry .= '-- ERROR: code=' . $error->getCode() . ' message=' . queryLogValue($error->getMessage()) . PHP_EOL;
    }
    // One locked append per entry prevents concurrent requests mixing lines.
    if (@file_put_contents(__DIR__ . '/query.log', $entry . PHP_EOL, FILE_APPEND | LOCK_EX) === false && !$writeWarning) {
        $writeWarning = true;
        error_log('CaponeVault: cannot append query.log; grant the PHP/Apache user write access.');
    }
}

function runLoggedSql(string $sql, array $parameters, callable $operation, string $phase = 'EXECUTE'): mixed
{
    $started = microtime(true);
    try {
        $result = $operation();
    } catch (Throwable $error) {
        logSql($sql, $parameters, $started, $error, $phase);
        throw $error;
    }
    logSql($sql, $parameters, $started, null, $phase);
    return $result;
}

class LoggedMysqli extends mysqli
{
    public function query(string $query, int $result_mode = MYSQLI_STORE_RESULT): mysqli_result|bool
    {
        return runLoggedSql($query, [], fn() => parent::query($query, $result_mode));
    }

    public function prepare(string $query): mysqli_stmt|false
    {
        $statement = new LoggedMysqliStatement($this);
        return $statement->prepare($query) ? $statement : false;
    }

    public function set_charset(string $charset): bool
    {
        return runLoggedSql('SET NAMES ' . $charset, [], fn() => parent::set_charset($charset));
    }

    public function begin_transaction(int $flags = 0, ?string $name = null): bool
    {
        return runLoggedSql('START TRANSACTION', ['flags' => $flags, 'name' => $name],
            fn() => parent::begin_transaction($flags, $name));
    }

    public function commit(int $flags = 0, ?string $name = null): bool
    {
        return runLoggedSql('COMMIT', ['flags' => $flags, 'name' => $name],
            fn() => parent::commit($flags, $name));
    }

    public function rollback(int $flags = 0, ?string $name = null): bool
    {
        return runLoggedSql('ROLLBACK', ['flags' => $flags, 'name' => $name],
            fn() => parent::rollback($flags, $name));
    }
}

class LoggedMysqliStatement extends mysqli_stmt
{
    private string $sql = '';
    private array $boundValues = [];
    private string $boundTypes = '';
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
        parent::__construct($connection);
    }

    public function prepare(string $query): bool
    {
        $this->sql = $query;
        $this->boundValues = [];
        $this->boundTypes = '';
        $started = microtime(true);
        try {
            // Successful preparation does not execute SQL. Log the full SQL
            // once when execute() supplies the actual parameter values.
            return parent::prepare($query);
        } catch (Throwable $error) {
            logSql($query, [], $started, $error, 'PREPARE');
            throw $error;
        }
    }

    public function bind_param(string $types, mixed &...$vars): bool
    {
        $result = parent::bind_param($types, ...$vars);
        if ($result) {
            $this->boundTypes = $types;
            // Keep references: values can change between repeated executions.
            $this->boundValues = [];
            foreach ($vars as &$value) {
                $this->boundValues[] =& $value;
            }
            unset($value);
        }
        return $result;
    }

    public function execute(?array $params = null): bool
    {
        $values = $params ?? $this->boundValues;
        $sql = expandedQuerySql($this->sql, $values, $this->connection, $params === null ? $this->boundTypes : '');
        return runLoggedSql($sql, $values,
            fn() => parent::execute($params));
    }
}
