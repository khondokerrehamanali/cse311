<?php
declare(strict_types=1);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
header('Content-Type: application/json; charset=utf-8');


function respond(array $payload, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

require_once __DIR__ . '/config.php';

function initializeSchema(mysqli $db): void
{
    // All tables, views, triggers and procedures come from group_project.sql
    $required = ["Customers", "Accounts", "Transactions", "Investigations", "Alerts", "AuditTrail"];
    $tables = array_map(static fn(array $r): string => (string)$r[0], $db->query("SHOW TABLES")->fetch_all(MYSQLI_NUM));
    $missing = array_diff($required, $tables);
    if ($missing !== []) {
        throw new RuntimeException("Missing tables: " . implode(", ", $missing) . ". Import main.sql in phpMyAdmin first.");
    }
}

function detectionData(mysqli $db): array
{
    $large = records($db, 'SELECT * FROM v_large_transactions ORDER BY amount DESC');
    foreach ($large as &$r) { $r['transaction_id'] = externalId('transaction', $r['transaction_id']); $r['amount'] = (float)$r['amount']; }
    unset($r);
    $structuring = records($db, 'SELECT * FROM v_structuring');
    foreach ($structuring as &$r) { $r['account_id'] = externalId('account', $r['account_id']); $r['total_amount'] = (float)$r['total_amount']; }
    unset($r);
    $rapid = records($db, 'SELECT * FROM v_rapid_movement');
    foreach ($rapid as &$r) {
        $r['inbound_txn'] = externalId('transaction', $r['inbound_txn']);
        $r['outbound_txn'] = externalId('transaction', $r['outbound_txn']);
        $r['pass_through_account'] = externalId('account', $r['pass_through_account']);
        $r['amount_in'] = (float)$r['amount_in'];
        $r['amount_out'] = (float)$r['amount_out'];
    }
    unset($r);
    $aboveAvg = records($db, 'SELECT * FROM v_above_average_customers ORDER BY total_volume DESC');
    foreach ($aboveAvg as &$r) { $r['customer_id'] = externalId('customer', $r['customer_id']); $r['total_volume'] = (float)$r['total_volume']; }
    unset($r);
    $risk = records($db, 'SELECT * FROM v_customer_risk_summary ORDER BY high_alerts DESC, alerts DESC');
    foreach ($risk as &$r) { $r['customer_id'] = externalId('customer', $r['customer_id']); }
    unset($r);
    return [
        'LARGE' => $large,
        'STRUCTURING' => $structuring,
        'RAPID' => $rapid,
        'ABOVE_AVG' => $aboveAvg,
        'RISK' => $risk,
        'STATS' => records($db, 'SELECT * FROM v_investigation_stats ORDER BY status, risk_level'),
    ];
}

/**
 * Turn detection-engine hits into alerts. Alerts must belong to a case, so a
 * flagged transaction is attached to the customer's newest open case, or to a
 * new "Auto-flagged" case when the customer has none.
 */
function generateAlerts(mysqli $db): int
{
    $hits = records($db,
        "SELECT t.transaction_id, a.customer_id, 'Large Transaction' AS alert_type, 'High' AS severity,
                CONCAT('Detection engine: ', t.transaction_type, ' of ', FORMAT(t.amount, 2), ' BDT is above the 500,000 BDT review threshold.') AS description
           FROM Transactions t JOIN Accounts a ON a.account_id = t.account_id
          WHERE t.amount >= 500000
         UNION
         SELECT t.transaction_id, a.customer_id, 'Structuring', 'High',
                CONCAT('Detection engine: deposit of ', FORMAT(t.amount, 2), ' BDT is one of several just below the 1,000,000 BDT threshold.')
           FROM Transactions t JOIN Accounts a ON a.account_id = t.account_id
          WHERE t.account_id IN (SELECT account_id FROM v_structuring)
            AND t.transaction_type = 'Deposit' AND t.amount BETWEEN 900000 AND 999999.99
         UNION
         SELECT r.outbound_txn, a.customer_id, 'Rapid Movement', 'Critical',
                CONCAT('Detection engine: funds forwarded ', r.minutes_between, ' minutes after being received.')
           FROM v_rapid_movement r JOIN Accounts a ON a.account_id = r.pass_through_account"
    );

    $created = 0;
    foreach ($hits as $hit) {
        $txn = (int)$hit['transaction_id'];
        $stmt = $db->prepare('SELECT COUNT(*) FROM Alerts WHERE transaction_id = ? AND alert_type = ?');
        $stmt->bind_param('is', $txn, $hit['alert_type']);
        $stmt->execute();
        if ((int)$stmt->get_result()->fetch_row()[0] > 0) {
            continue;
        }

        $customer = (int)$hit['customer_id'];
        $stmt = $db->prepare("SELECT investigation_id FROM Investigations WHERE customer_id = ? AND status <> 'Closed' ORDER BY opened_at DESC LIMIT 1");
        $stmt->bind_param('i', $customer);
        $stmt->execute();
        $case = $stmt->get_result()->fetch_row();
        if ($case) {
            $caseId = (int)$case[0];
        } else {
            $caseId = (int)$db->query('SELECT COALESCE(MAX(investigation_id), 0) + 1 FROM Investigations')->fetch_row()[0];
            $title = 'Auto-flagged by Detection Engine';
            $desc = 'Case opened automatically because the detection engine flagged this customer\'s activity. Requires human review.';
            $who = 'Unassigned';
            $status = 'Open';
            $riskLevel = $hit['severity'] === 'Critical' ? 'Critical' : 'High';
            $stmt = $db->prepare('INSERT INTO Investigations (investigation_id, customer_id, assigned_investigator, case_title, case_description, status, risk_level) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('iisssss', $caseId, $customer, $who, $title, $desc, $status, $riskLevel);
            $stmt->execute();
            audit($db, 'Investigations', externalId('investigation', $caseId), 'CREATE', null, ['case_title' => $title, 'source' => 'Detection Engine']);
        }

        $alertId = (int)$db->query('SELECT COALESCE(MAX(alert_id), 0) + 1 FROM Alerts')->fetch_row()[0];
        $new = 'New';
        $stmt = $db->prepare('INSERT INTO Alerts (alert_id, transaction_id, investigation_id, alert_type, severity, description, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('iiissss', $alertId, $txn, $caseId, $hit['alert_type'], $hit['severity'], $hit['description'], $new);
        $stmt->execute();
        audit($db, 'Alerts', externalId('alert', $alertId), 'CREATE', null, ['type' => $hit['alert_type'], 'source' => 'Detection Engine']);
        $created++;
    }
    return $created;
}

function externalId(string $kind, int|string|null $id): ?string
{
    if ($id === null) {
        return null;
    }
    $prefixes = [
        'customer' => ['CUST-', 1000],
        'account' => ['ACC-', 2000],
        'transaction' => ['TXN-', 5000],
        'alert' => ['ALT-', 7000],
        'investigation' => ['INV-', 9000],
    ];
    [$prefix, $offset] = $prefixes[$kind];
    return $prefix . ((int)$id + $offset);
}

function internalId(mixed $id, string $kind): int
{
    if (!is_string($id) && !is_int($id)) {
        throw new InvalidArgumentException('A valid ' . $kind . ' ID is required.');
    }
    $prefixes = ['customer' => 'CUST-', 'account' => 'ACC-', 'transaction' => 'TXN-', 'alert' => 'ALT-', 'investigation' => 'INV-'];
    $prefix = $prefixes[$kind];
    $value = (string)$id;
    if (!preg_match('/^' . preg_quote($prefix, '/') . '(\d+)$/', $value, $match)) {
        throw new InvalidArgumentException('Invalid ' . $kind . ' ID.');
    }
    $offsets = ['customer' => 1000, 'account' => 2000, 'transaction' => 5000, 'alert' => 7000, 'investigation' => 9000];
    return (int)$match[1] - $offsets[$kind];
}

function mapIds(array $rows, string $field, string $kind): array
{
    foreach ($rows as &$row) {
        $row[$field] = externalId($kind, $row[$field]);
    }
    unset($row);
    return $rows;
}

function records(mysqli $db, string $sql): array
{
    return $db->query($sql)->fetch_all(MYSQLI_ASSOC);
}

function audit(mysqli $db, string $table, string $id, string $action, mixed $old, mixed $new): void
{
    $stmt = $db->prepare('INSERT INTO AuditTrail (table_name, record_id, action, old_value, new_value) VALUES (?, ?, ?, ?, ?)');
    $oldValue = $old === null ? null : json_encode($old, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    $newValue = $new === null ? null : json_encode($new, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    $stmt->bind_param('sssss', $table, $id, $action, $oldValue, $newValue);
    $stmt->execute();
}

function requiredString(array $input, string $key, int $maxLength): string
{
    $value = trim((string)($input[$key] ?? ''));
    if ($value === '' || mb_strlen($value) > $maxLength) {
        throw new InvalidArgumentException('Please provide a valid ' . str_replace('_', ' ', $key) . '.');
    }
    return $value;
}

function handleAction(mysqli $db, string $action, array $input): array
{
    switch ($action) {
        case 'data':
            $customers = records($db, 'SELECT * FROM Customers ORDER BY customer_id DESC');
            $accounts = records($db, 'SELECT * FROM Accounts ORDER BY account_id DESC');
            $transactions = records($db, 'SELECT * FROM Transactions ORDER BY transaction_date DESC, transaction_id DESC');
            $investigations = records($db, 'SELECT * FROM Investigations ORDER BY opened_at DESC, investigation_id DESC');
            $alerts = records($db, 'SELECT * FROM Alerts ORDER BY generated_at DESC, alert_id DESC');
            foreach ($customers as &$row) {
                $row['customer_id'] = externalId('customer', $row['customer_id']);
            }
            unset($row);
            foreach ($accounts as &$row) {
                $row['account_id'] = externalId('account', $row['account_id']);
                $row['customer_id'] = externalId('customer', $row['customer_id']);
                $row['balance'] = (float)$row['balance'];
            }
            unset($row);
            foreach ($transactions as &$row) {
                $row['transaction_id'] = externalId('transaction', $row['transaction_id']);
                $row['account_id'] = externalId('account', $row['account_id']);
                $row['related_account_id'] = externalId('account', $row['related_account_id']);
                $row['amount'] = (float)$row['amount'];
            }
            unset($row);
            foreach ($investigations as &$row) {
                $row['investigation_id'] = externalId('investigation', $row['investigation_id']);
                $row['customer_id'] = externalId('customer', $row['customer_id']);
            }
            unset($row);
            foreach ($alerts as &$row) {
                $row['alert_id'] = externalId('alert', $row['alert_id']);
                $row['transaction_id'] = externalId('transaction', $row['transaction_id']);
                $row['investigation_id'] = externalId('investigation', $row['investigation_id']);
            }
            unset($row);
            $auditTrail = records($db, 'SELECT * FROM AuditTrail ORDER BY changed_at DESC, audit_id DESC LIMIT 100');
            return ['data' => [
                'CUSTOMERS' => $customers,
                'ACCOUNTS' => $accounts,
                'TRANSACTIONS' => $transactions,
                'INVESTIGATIONS' => $investigations,
                'ALERTS' => $alerts,
                'AUDIT_TRAIL' => $auditTrail,
            ]];

        case 'save_customer':
            $name = requiredString($input, 'full_name', 100);
            $dob = requiredString($input, 'date_of_birth', 10);
            $nid = requiredString($input, 'national_id', 20);
            $email = requiredString($input, 'email', 100);
            $phone = requiredString($input, 'phone', 20);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) {
                throw new InvalidArgumentException('Please check the email and date of birth.');
            }
            if (isset($input['customer_id']) && $input['customer_id'] !== '') {
                $id = internalId($input['customer_id'], 'customer');
                $stmt = $db->prepare('SELECT full_name, date_of_birth, national_id, email, phone FROM Customers WHERE customer_id = ?');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $old = $stmt->get_result()->fetch_assoc();
                if (!$old) {
                    throw new InvalidArgumentException('Customer was not found.');
                }
                $stmt = $db->prepare('UPDATE Customers SET full_name=?, date_of_birth=?, national_id=?, email=?, phone=? WHERE customer_id=?');
                $stmt->bind_param('sssssi', $name, $dob, $nid, $email, $phone, $id);
                $stmt->execute();
                audit($db, 'Customers', externalId('customer', $id), 'UPDATE', $old, compact('name', 'dob', 'nid', 'email', 'phone'));
                return ['message' => 'Customer updated.'];
            }
            $result = $db->query('SELECT COALESCE(MAX(customer_id), 0) + 1 AS next_id FROM Customers')->fetch_assoc();
            $id = (int)$result['next_id'];
            $stmt = $db->prepare('INSERT INTO Customers (customer_id, full_name, date_of_birth, national_id, email, phone) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('isssss', $id, $name, $dob, $nid, $email, $phone);
            $stmt->execute();
            audit($db, 'Customers', externalId('customer', $id), 'CREATE', null, ['full_name' => $name]);
            return ['message' => 'Customer created.'];

        case 'save_account':
            $id = internalId($input['account_id'] ?? null, 'account');
            $type = requiredString($input, 'account_type', 20);
            $status = requiredString($input, 'status', 20);
            $balance = filter_var($input['balance'] ?? null, FILTER_VALIDATE_FLOAT);
            if ($balance === false || $balance < 0) {
                throw new InvalidArgumentException('Please provide a valid non-negative balance.');
            }
            $stmt = $db->prepare('SELECT account_type, balance, status FROM Accounts WHERE account_id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $old = $stmt->get_result()->fetch_assoc();
            if (!$old) {
                throw new InvalidArgumentException('Account was not found.');
            }
            $stmt = $db->prepare('UPDATE Accounts SET account_type=?, balance=?, status=? WHERE account_id=?');
            $stmt->bind_param('sdsi', $type, $balance, $status, $id);
            $stmt->execute();
            return ['message' => 'Account updated.'];

        case 'save_alert':
            $transactionId = internalId($input['transaction_id'] ?? null, 'transaction');
            $investigationId = internalId($input['investigation_id'] ?? null, 'investigation');
            $type = requiredString($input, 'alert_type', 50);
            $severity = requiredString($input, 'severity', 20);
            $description = requiredString($input, 'description', 65535);
            $next = (int)$db->query('SELECT COALESCE(MAX(alert_id), 0) + 1 AS next_id FROM Alerts')->fetch_assoc()['next_id'];
            $status = 'New';
            $stmt = $db->prepare('INSERT INTO Alerts (alert_id, transaction_id, investigation_id, alert_type, severity, description, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('iiissss', $next, $transactionId, $investigationId, $type, $severity, $description, $status);
            $stmt->execute();
            audit($db, 'Alerts', externalId('alert', $next), 'CREATE', null, ['status' => $status, 'severity' => $severity, 'type' => $type]);
            return ['message' => 'Alert created.'];

        case 'alert_status':
            $id = internalId($input['alert_id'] ?? null, 'alert');
            $status = requiredString($input, 'status', 20);
            if (!in_array($status, ['New', 'Reviewed', 'Escalated', 'Closed', 'Pending', 'Under Review', 'Resolved'], true)) {
                throw new InvalidArgumentException('Invalid alert status.');
            }
            $stmt = $db->prepare('SELECT status FROM Alerts WHERE alert_id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $old = $stmt->get_result()->fetch_assoc();
            if (!$old) {
                throw new InvalidArgumentException('Alert was not found.');
            }
            $stmt = $db->prepare('UPDATE Alerts SET status=? WHERE alert_id=?');
            $stmt->bind_param('si', $status, $id);
            $stmt->execute();
            return ['message' => 'Alert status updated.'];

        case 'save_investigation':
            $title = requiredString($input, 'case_title', 150);
            $agent = requiredString($input, 'assigned_investigator', 100);
            $description = requiredString($input, 'case_description', 65535);
            $risk = requiredString($input, 'risk_level', 20);
            if (!in_array($risk, ['High', 'Medium', 'Low', 'Critical'], true)) {
                throw new InvalidArgumentException('Invalid risk level.');
            }
            if (isset($input['investigation_id']) && $input['investigation_id'] !== '') {
                $id = internalId($input['investigation_id'], 'investigation');
                $stmt = $db->prepare('SELECT case_title, assigned_investigator, case_description, risk_level FROM Investigations WHERE investigation_id = ?');
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $old = $stmt->get_result()->fetch_assoc();
                if (!$old) {
                    throw new InvalidArgumentException('Investigation was not found.');
                }
                $stmt = $db->prepare('UPDATE Investigations SET case_title=?, assigned_investigator=?, case_description=?, risk_level=? WHERE investigation_id=?');
                $stmt->bind_param('ssssi', $title, $agent, $description, $risk, $id);
                $stmt->execute();
                return ['message' => 'Investigation updated.'];
            }
            $customerId = internalId($input['customer_id'] ?? null, 'customer');
            $next = (int)$db->query('SELECT COALESCE(MAX(investigation_id), 0) + 1 AS next_id FROM Investigations')->fetch_assoc()['next_id'];
            $status = 'Open';
            $stmt = $db->prepare('INSERT INTO Investigations (investigation_id, customer_id, assigned_investigator, case_title, case_description, status, risk_level) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('iisssss', $next, $customerId, $agent, $title, $description, $status, $risk);
            $stmt->execute();
            audit($db, 'Investigations', externalId('investigation', $next), 'CREATE', null, ['case_title' => $title, 'customer_id' => externalId('customer', $customerId)]);
            return ['message' => 'Investigation created.'];

        case 'investigation_status':
            $id = internalId($input['investigation_id'] ?? null, 'investigation');
            $status = requiredString($input, 'status', 20);
            if (!in_array($status, ['Open', 'Under Review', 'Escalated', 'Closed'], true)) {
                throw new InvalidArgumentException('Invalid investigation status.');
            }
            $stmt = $db->prepare('SELECT status FROM Investigations WHERE investigation_id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $old = $stmt->get_result()->fetch_assoc();
            if (!$old) {
                throw new InvalidArgumentException('Investigation was not found.');
            }
            $stmt = $db->prepare('UPDATE Investigations SET status=? WHERE investigation_id=?');
            $stmt->bind_param('si', $status, $id);
            $stmt->execute();
            return ['message' => 'Investigation status updated.'];

        case 'detection':
            return ['data' => detectionData($db)];

        case 'run_detection':
            $count = generateAlerts($db);
            return ['message' => $count === 0
                ? 'Detection engine ran: no new suspicious activity (all hits already have alerts).'
                : "Detection engine ran: {$count} new alert(s) generated."];

        case 'close_investigation':
            // Stored procedure with IN and OUT parameters
            $id = internalId($input['investigation_id'] ?? null, 'investigation');
            $stmt = $db->prepare('CALL sp_close_investigation(?, @alerts_closed)');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            while ($db->more_results() && $db->next_result()) {
                // flush procedure result sets
            }
            $closed = (int)$db->query('SELECT @alerts_closed')->fetch_row()[0];
            return ['message' => "Case closed via sp_close_investigation; {$closed} linked alert(s) closed."];

        case 'customer_summary':
            $id = internalId($input['customer_id'] ?? null, 'customer');
            $stmt = $db->prepare('CALL sp_customer_alert_count(?, @total_alerts, @open_cases)');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();
            while ($db->more_results() && $db->next_result()) {
            }
            $row = $db->query('SELECT @total_alerts AS total_alerts, @open_cases AS open_cases')->fetch_assoc();
            return ['data' => ['total_alerts' => (int)$row['total_alerts'], 'open_cases' => (int)$row['open_cases']]];

        case 'delete_customer':
            $id = internalId($input['customer_id'] ?? null, 'customer');
            $stmt = $db->prepare('SELECT full_name, national_id, email, phone FROM Customers WHERE customer_id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $old = $stmt->get_result()->fetch_assoc();
            if (!$old) {
                throw new InvalidArgumentException('Customer was not found.');
            }
            // Foreign keys protect linked records: block delete if accounts or cases exist
            $stmt = $db->prepare(
                'SELECT (SELECT COUNT(*) FROM Accounts WHERE customer_id = ?),
                        (SELECT COUNT(*) FROM Investigations WHERE customer_id = ?)'
            );
            $stmt->bind_param('ii', $id, $id);
            $stmt->execute();
            [$accounts, $cases] = $stmt->get_result()->fetch_row();
            if ($accounts > 0 || $cases > 0) {
                throw new InvalidArgumentException(
                    "Cannot delete: customer has {$accounts} account(s) and {$cases} investigation(s) linked by foreign key."
                );
            }
            $stmt = $db->prepare('DELETE FROM Customers WHERE customer_id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            audit($db, 'Customers', externalId('customer', $id), 'DELETE', $old, null);
            return ['message' => 'Customer deleted.'];

        case 'delete_alert':
            $id = internalId($input['alert_id'] ?? null, 'alert');
            $stmt = $db->prepare('SELECT alert_type, severity, status, description FROM Alerts WHERE alert_id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $old = $stmt->get_result()->fetch_assoc();
            if (!$old) {
                throw new InvalidArgumentException('Alert was not found.');
            }
            $stmt = $db->prepare('DELETE FROM Alerts WHERE alert_id = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            audit($db, 'Alerts', externalId('alert', $id), 'DELETE', $old, null);
            return ['message' => 'Alert deleted (false positive).'];

        default:
            throw new InvalidArgumentException('Unknown API action.');
    }
}

try {
    session_start();
    $action = (string)($_GET['action'] ?? '');
    $input = json_decode(file_get_contents('php://input') ?: '{}', true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($input)) {
        throw new InvalidArgumentException('Request body must be a JSON object.');
    }
    if (!in_array($action, ['data', 'detection', 'session'], true) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        respond(['error' => 'POST is required for this action.'], 405);
    }

    // ---- Authentication (PHP session) ----
    if ($action === 'session') {
        respond(['logged_in' => isset($_SESSION['user']), 'user' => $_SESSION['user'] ?? null]);
    }
    if ($action === 'login') {
        $email = trim((string)($input['email'] ?? ''));
        $password = (string)($input['password'] ?? '');
        if (strcasecmp($email, ADMIN_EMAIL) !== 0 || !hash_equals(ADMIN_PASSWORD, $password)) {
            respond(['error' => 'Invalid email or password.'], 401);
        }
        session_regenerate_id(true);
        $_SESSION['user'] = ADMIN_EMAIL;
        respond(['message' => 'Signed in as ' . ADMIN_EMAIL, 'user' => ADMIN_EMAIL]);
    }
    if ($action === 'logout') {
        $_SESSION = [];
        session_destroy();
        respond(['message' => 'Logged out.']);
    }
    if (!isset($_SESSION['user'])) {
        respond(['error' => 'Please log in first.'], 401);
    }

    $db = database();
    initializeSchema($db);
    respond(handleAction($db, $action, $input));
} catch (InvalidArgumentException $error) {
    respond(['error' => $error->getMessage()], 400);
} catch (Throwable $error) {
    error_log('CaponeVault API: ' . $error->getMessage());
    respond(['error' => 'Database operation failed: ' . $error->getMessage()], 500);
}
