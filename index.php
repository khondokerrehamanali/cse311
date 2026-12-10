<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Capone Vault — Financial Crime Monitoring &amp; Investigation</title>
  <!-- Google Fonts: Inter & JetBrains Mono -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" />
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'system-ui', 'sans-serif'],
            mono: ['JetBrains Mono', 'monospace'],
          },
          colors: {
            navy: {
              900: '#0F172A',
              800: '#1E293B',
              700: '#334155',
            },
            teal: {
              600: '#0D9488',
              700: '#0F766E',
            }
          }
        }
      }
    };
  </script>
  <style>
    body {
      font-family: 'Inter', system-ui, sans-serif;
      background-color: #F8FAFC;
      color: #0F172A;
    }
    .font-mono-num {
      font-family: 'JetBrains Mono', monospace;
      font-variant-numeric: tabular-nums;
    }
    /* Sidebar active indicator */
    .nav-item-active {
      background-color: #1E293B;
      border-left: 3px solid #0D9488;
      color: #FFFFFF;
    }
    .nav-item-inactive {
      border-left: 3px solid transparent;
      color: #94A3B8;
    }
    .nav-item-inactive:hover {
      background-color: rgba(30, 41, 59, 0.6);
      color: #F8FAFC;
    }
    /* Density toggle: Balanced (default) vs Compact */
    .aegis-table th {
      padding: 0.75rem 1rem;
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      color: #64748B;
      background-color: #F8FAFC;
      border-bottom: 1px solid #E2E8F0;
      text-align: left;
      white-space: nowrap;
    }
    .aegis-table td {
      padding: 0.85rem 1rem;
      font-size: 0.875rem;
      border-bottom: 1px solid #E2E8F0;
      vertical-align: middle;
    }
    body.density-compact .aegis-table th {
      padding: 0.5rem 0.75rem;
    }
    body.density-compact .aegis-table td {
      padding: 0.45rem 0.75rem;
      font-size: 0.8125rem;
    }
    /* Custom subtle scrollbar */
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    ::-webkit-scrollbar-track {
      background: transparent;
    }
    ::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 9999px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>
</head>
<body class="antialiased selection:bg-teal-600/20 selection:text-teal-900">

  <!-- ==================== LOGIN SCREEN OVERLAY (Visible when logged out) ==================== -->
  <div id="login-screen" class="fixed inset-0 z-50 bg-slate-900 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-xl shadow-2xl border border-slate-200 overflow-hidden">
      <div class="bg-[#0F172A] px-8 py-7 text-center border-b border-slate-800">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-lg bg-teal-600/20 border border-teal-500/30 mb-3">
          <svg class="w-6 h-6 text-teal-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
          </svg>
        </div>
        <h1 class="text-xl font-bold tracking-wider text-white" id="login-sys-name">CAPONE VAULT</h1>
        <p class="text-[11px] tracking-widest text-slate-400 uppercase mt-1" id="login-sys-desc">Financial Crime Monitoring &amp; Investigation</p>
      </div>
      <form class="p-8" onsubmit="event.preventDefault(); handleLogin();">
        <div class="mb-5">
          <label for="login-email" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Email</label>
          <input id="login-email" type="email" required autocomplete="username" placeholder="admin@example.com" class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-lg text-slate-800 font-mono-num focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600" />
        </div>
        <div class="mb-4">
          <label for="login-password" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Password</label>
          <input id="login-password" type="password" required autocomplete="current-password" placeholder="••••" class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-300 rounded-lg text-slate-800 focus:outline-none focus:ring-2 focus:ring-teal-600/30 focus:border-teal-600" />
        </div>
        <p id="login-error" class="hidden mb-4 text-sm text-red-700 bg-red-50 border border-red-200 rounded-lg px-3 py-2"></p>
        <button type="submit" class="w-full py-2.5 px-4 bg-[#0D9488] hover:bg-[#0F766E] text-white font-semibold text-sm rounded-lg shadow-sm transition-colors flex items-center justify-center gap-2">
          <span>Login</span>
          <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" /></svg>
        </button>
        <p class="text-center text-xs text-slate-400 mt-5">Capone Vault &bull; Internal Banking Operations</p>
      </form>
    </div>
  </div>

  <!-- ==================== APP SHELL ==================== -->
  <div id="app-shell" class="min-h-screen flex">

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebar-backdrop" onclick="toggleMobileSidebar(false)" class="hidden fixed inset-0 bg-slate-900/60 z-30 lg:hidden"></div>

    <!-- Persistent Left Sidebar (260px fixed on desktop) -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-[260px] bg-[#0F172A] text-slate-200 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out border-r border-slate-800">
      <!-- Top Branding -->
      <div class="px-5 py-5 border-b border-slate-800/80">
        <div class="flex items-center justify-between">
          <div class="flex items-center gap-2.5">
            <div class="w-8 h-8 rounded-lg bg-teal-600/20 border border-teal-500/40 flex items-center justify-center shrink-0">
              <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
              </svg>
            </div>
            <span id="sidebar-sys-name" class="text-base font-bold tracking-wider text-white">CAPONE VAULT</span>
          </div>
          <button onclick="toggleMobileSidebar(false)" class="lg:hidden text-slate-400 hover:text-white p-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
          </button>
        </div>
        <div class="flex items-center gap-1.5 mt-2.5">
          <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
          <span class="text-[10px] font-semibold tracking-widest text-emerald-400 uppercase">SYSTEM ONLINE</span>
        </div>
        <p id="sidebar-sys-desc" class="text-[10px] tracking-wider text-slate-400 uppercase mt-1 leading-snug">FINANCIAL CRIME MONITORING &amp; INVESTIGATION</p>
      </div>

      <!-- Navigation List -->
      <div class="flex-1 overflow-y-auto py-4">
        <div class="px-5 mb-2">
          <span class="text-[10px] font-semibold tracking-widest text-slate-500 uppercase">MAIN NAVIGATION</span>
        </div>
        <nav id="sidebar-nav" class="space-y-0.5">
          <!-- Populated by JS -->
        </nav>
      </div>

      <!-- Bottom Sidebar Footer -->
      <div class="px-5 py-4 border-t border-slate-800 bg-slate-900/60">
        <div class="flex items-center justify-between gap-2">
          <div class="flex items-center gap-3 min-w-0">
            <div class="w-8 h-8 rounded-full bg-slate-800 border border-slate-700 flex items-center justify-center text-xs font-semibold text-teal-400 shrink-0">AD</div>
            <div class="min-w-0">
              <p class="text-xs font-semibold text-slate-200 truncate">Capone Vault Internal System</p>
              <p id="sidebar-user" class="text-[11px] text-slate-400 truncate">Administrator</p>
            </div>
          </div>
          <button onclick="handleLogout()" title="Logout" class="p-1.5 rounded-lg text-slate-400 hover:text-red-400 hover:bg-slate-800 transition-colors shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
          </button>
        </div>
      </div>
    </aside>

    <!-- Main Workspace -->
    <div class="flex-1 flex flex-col min-w-0 lg:pl-[260px]">
      <!-- Subtle Top Bar -->
      <header class="sticky top-0 z-20 h-14 bg-white/95 backdrop-blur border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 min-w-0">
          <button onclick="toggleMobileSidebar(true)" class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:bg-slate-100">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
          </button>
          <nav id="breadcrumb-bar" class="flex items-center gap-1.5 text-sm text-slate-500 truncate">
            <!-- Populated dynamically -->
          </nav>
        </div>
      </header>

      <!-- Dynamic Page Content -->
      <main id="main-content" class="flex-1 p-4 sm:p-6 max-w-[1440px] w-full mx-auto">
        <!-- Rendered by JS -->
      </main>
    </div>
  </div>

  <!-- ==================== MODAL CONTAINER ==================== -->
  <div id="modal-overlay" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[1px] flex items-center justify-center p-4">
    <div id="modal-box" class="bg-white rounded-xl shadow-xl border border-slate-200 w-full max-w-lg max-h-[90vh] flex flex-col overflow-hidden">
      <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
        <h3 id="modal-title" class="text-base font-semibold text-slate-900">Modal</h3>
        <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
      </div>
      <div id="modal-body" class="p-6 overflow-y-auto"></div>
    </div>
  </div>

  <!-- ==================== TOAST NOTIFICATION CONTAINER ==================== -->
  <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 pointer-events-none"></div>

  <!-- ==================== APPLICATION JAVASCRIPT ==================== -->
  <script>
    // =========================================================================
    // 1. DATA STORE (loaded from MySQL through api.php)
    // =========================================================================
    // In-memory copy of the database, filled from api.php (MySQL) on page load.
    const DB = { CUSTOMERS: [], ACCOUNTS: [], TRANSACTIONS: [], INVESTIGATIONS: [], ALERTS: [], AUDIT_TRAIL: [] };

    const apiRequest = async (action, data = null) => {
      const options = data === null
        ? {}
        : { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) };
      const response = await fetch(`api.php?action=${encodeURIComponent(action)}`, options);
      const result = await response.json();
      if (!response.ok || result.error) throw new Error(result.error || 'The server request failed.');
      return result;
    };

    const refreshData = async () => {
      const result = await apiRequest('data');
      Object.assign(DB, result.data);
    };

    const saveToDatabase = async (action, data, successMessage) => {
      try {
        const result = await apiRequest(action, data);
        await refreshData();
        closeModal();
        showToast(result.message || successMessage);
        renderMain();
        return true;
      } catch (error) {
        showToast(`Unable to save: ${error.message}`);
        return false;
      }
    };

    // App State
    const APP = {
      currentView: 'dashboard',
      params: {},
      history: [],
      sysName: 'Capone Vault',
      sysDesc: 'Financial Crime Monitoring & Investigation System',
      activeReport: 'top10',
      charts: {},
      // Persistent filters per list page
      filters: {
        customers: { q: '', year: '' },
        accounts: { q: '', type: '', status: '' },
        transactions: { q: '', minAmount: '', maxAmount: '', type: '', date: '', channel: '', status: '' },
        alerts: { q: '', severity: '', status: '', type: '' },
        investigations: { q: '', status: '', risk: '' }
      }
    };

    // =========================================================================
    // 2. HELPERS, FORMATTERS & DATA LOOKUPS
    // =========================================================================
    const fmtBDT = (val) => {
      const num = Number(val || 0);
      return '৳' + num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    };

    // Format YYYY-MM-DD (or YYYY-MM-DD HH:MM) as dd/mm/yyyy
    const formatDate = (str) => {
      if (!str) return '—';
      const datePart = String(str).split(' ')[0];
      const parts = datePart.split('-');
      if (parts.length !== 3) return str;
      return `${parts[2]}/${parts[1]}/${parts[0]}`;
    };

    // Format YYYY-MM-DD HH:MM as dd/mm/yyyy HH:MM
    const formatDateTime = (str) => {
      if (!str) return '—';
      const [datePart, timePart] = String(str).split(' ');
      const formatted = formatDate(datePart);
      return timePart ? `${formatted} ${timePart}` : formatted;
    };

    // Parse dd/mm/yyyy input back to YYYY-MM-DD for consistent internal storage
    const parseDDMMYYYY = (str) => {
      if (!str) return '';
      const parts = String(str).trim().split('/');
      if (parts.length === 3) {
        const [dd, mm, yyyy] = parts;
        return `${yyyy}-${mm.padStart(2, '0')}-${dd.padStart(2, '0')}`;
      }
      return str;
    };

    const badge = (label) => {
      const styles = {
        'Critical': 'bg-red-200 text-red-900 border-red-300',
        'High': 'bg-red-100 text-red-800 border-red-200',
        'Flagged': 'bg-red-100 text-red-800 border-red-200',
        'Escalated': 'bg-red-100 text-red-800 border-red-200',
        'Frozen': 'bg-red-100 text-red-800 border-red-200',
        'Blocked': 'bg-red-100 text-red-800 border-red-200',
        'Medium': 'bg-amber-100 text-amber-800 border-amber-200',
        'Pending': 'bg-amber-100 text-amber-800 border-amber-200',
        'Under Review': 'bg-amber-100 text-amber-800 border-amber-200',
        'Open': 'bg-amber-100 text-amber-800 border-amber-200',
        'Dormant': 'bg-amber-100 text-amber-800 border-amber-200',
        'Low': 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'Active': 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'Completed': 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'Resolved': 'bg-emerald-100 text-emerald-800 border-emerald-200',
        'Closed': 'bg-slate-100 text-slate-700 border-slate-200'
      };
      const cls = styles[label] || 'bg-slate-100 text-slate-700 border-slate-200';
      return `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border ${cls}">${label}</span>`;
    };

    const getCustomer = (id) => DB.CUSTOMERS.find(c => c.customer_id === id);
    const getAccount = (id) => DB.ACCOUNTS.find(a => a.account_id === id);
    const getTransaction = (id) => DB.TRANSACTIONS.find(t => t.transaction_id === id);
    const getAlert = (id) => DB.ALERTS.find(a => a.alert_id === id);
    const getInvestigation = (id) => DB.INVESTIGATIONS.find(i => i.investigation_id === id);

    // =========================================================================
    // 3. UI CONTROLS (SIDEBAR, MODAL, TOAST, AUTH)
    // =========================================================================
    const toggleMobileSidebar = (open) => {
      const sb = document.getElementById('sidebar');
      const bd = document.getElementById('sidebar-backdrop');
      if (open) {
        sb.classList.remove('-translate-x-full');
        bd.classList.remove('hidden');
      } else {
        sb.classList.add('-translate-x-full');
        bd.classList.add('hidden');
      }
    };

    const openModal = (title, html) => {
      document.getElementById('modal-title').textContent = title;
      document.getElementById('modal-body').innerHTML = html;
      document.getElementById('modal-overlay').classList.remove('hidden');
    };

    const closeModal = () => {
      document.getElementById('modal-overlay').classList.add('hidden');
    };

    const showToast = (msg) => {
      const container = document.getElementById('toast-container');
      const el = document.createElement('div');
      el.className = 'pointer-events-auto bg-[#0F172A] text-white text-sm font-medium px-4 py-2.5 rounded-lg shadow-lg border border-slate-700 flex items-center gap-2 transition-all';
      el.innerHTML = `<span class="w-2 h-2 rounded-full bg-teal-400"></span><span>${msg}</span>`;
      container.appendChild(el);
      setTimeout(() => {
        el.classList.add('opacity-0', 'translate-y-2');
        setTimeout(() => el.remove(), 250);
      }, 2800);
    };

    const showLoginScreen = () => {
      document.getElementById('login-sys-name').textContent = APP.sysName.toUpperCase();
      document.getElementById('login-sys-desc').textContent = APP.sysDesc;
      document.getElementById('login-password').value = '';
      document.getElementById('login-error').classList.add('hidden');
      document.getElementById('login-screen').classList.remove('hidden');
      document.getElementById('main-content').innerHTML = '';
      toggleMobileSidebar(false);
      document.getElementById('login-email').focus();
    };

    // Load data from MySQL and open the dashboard (only after a successful login)
    const startApp = async (user) => {
      APP.user = user;
      document.getElementById('sidebar-user').textContent = user;
      document.getElementById('login-screen').classList.add('hidden');
      try {
        await refreshData();
        APP.history = [];
        navigate('dashboard', {}, false);
      } catch (error) {
        document.getElementById('main-content').innerHTML = `
          <div class="bg-red-50 border border-red-200 rounded-xl p-5 text-red-800">
            <h1 class="font-semibold">Database connection failed</h1>
            <p class="text-sm mt-2">${escapeHTML(error.message)}</p>
            <p class="text-sm mt-2">Check that XAMPP MySQL is running and group_project.sql has been imported.</p>
          </div>`;
      }
    };

    const handleLogout = async () => {
      try { await apiRequest('logout', {}); } catch (error) {}
      Object.keys(DB).forEach(key => { DB[key] = []; });
      APP.user = null;
      showLoginScreen();
    };

    const handleLogin = async () => {
      const email = document.getElementById('login-email').value.trim();
      const password = document.getElementById('login-password').value;
      const errorBox = document.getElementById('login-error');
      try {
        const result = await apiRequest('login', { email, password });
        errorBox.classList.add('hidden');
        await startApp(result.user);
        showToast(result.message);
      } catch (error) {
        errorBox.textContent = error.message;
        errorBox.classList.remove('hidden');
      }
    };

    // =========================================================================
    // 4. NAVIGATION & ROUTER
    // =========================================================================
    const NAV_ITEMS = [
      { id: 'dashboard', label: 'Dashboard', sub: 'Overview and statistics', icon: 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z' },
      { id: 'customers', label: 'Customers', sub: 'Customer records', icon: 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z' },
      { id: 'accounts', label: 'Accounts', sub: 'Bank account records', icon: 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z' },
      { id: 'transactions', label: 'Transactions', sub: 'Financial activity', icon: 'M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5' },
      { id: 'alerts', label: 'Alerts', sub: 'Suspicious activity alerts', icon: 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z' },
      { id: 'investigations', label: 'Investigations', sub: 'Investigation cases', icon: 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m5.231 13.481L15 17.25m-4.5-15H5.625c-.621 0-1.125.504-1.125 1.125v16.5c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9zm3.75 11.625a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z' },
      { id: 'reports', label: 'Reports', sub: 'Analytical reports', icon: 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z' },
      { id: 'settings', label: 'Settings', sub: 'Basic system settings', icon: 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z M15 12a3 3 0 11-6 0 3 3 0 016 0z' }
    ];

    NAV_ITEMS.splice(4, 0, {
      id: 'detection',
      label: 'Detection Engine',
      sub: 'SQL pattern scans',
      icon: 'M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z'
    });

    NAV_ITEMS.push({
      id: 'audit',
      label: 'Audit Trail',
      sub: 'Record changes to investigations',
      icon: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'
    });

    const getParentNav = (view) => {
      if (view === 'customer-detail') return 'customers';
      if (view === 'account-detail') return 'accounts';
      if (view === 'transaction-detail') return 'transactions';
      if (view === 'alert-detail') return 'alerts';
      if (view === 'investigation-detail') return 'investigations';
      return view;
    };

    const navigate = (view, params = {}, pushHistory = true) => {
      if (pushHistory && APP.currentView) {
        APP.history.push({ view: APP.currentView, params: { ...APP.params } });
      }
      APP.currentView = view;
      APP.params = params;
      if (view === 'detection') DETECT.data = null;
      toggleMobileSidebar(false);
      renderSidebar();
      renderBreadcrumbs();
      renderMain();
      window.scrollTo({ top: 0, behavior: 'instant' });
    };

    const goBack = (fallbackView) => {
      if (APP.history.length > 0) {
        const prev = APP.history.pop();
        navigate(prev.view, prev.params, false);
      } else {
        navigate(fallbackView || 'dashboard', {}, false);
      }
    };

    const renderSidebar = () => {
      const activeSection = getParentNav(APP.currentView);
      const nav = document.getElementById('sidebar-nav');
      nav.innerHTML = NAV_ITEMS.map(item => {
        const isActive = item.id === activeSection;
        return `
          <button onclick="navigate('${item.id}')" class="w-full flex items-center gap-3 px-5 py-2.5 text-left transition-colors ${isActive ? 'nav-item-active' : 'nav-item-inactive'}">
            <svg class="w-4 h-4 shrink-0 ${isActive ? 'text-teal-400' : 'text-slate-400'}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="${item.icon}" />
            </svg>
            <div class="min-w-0">
              <div class="text-[13px] font-semibold leading-tight ${isActive ? 'text-white' : 'text-slate-200'}">${item.label}</div>
              <div class="text-[11px] text-slate-400 truncate mt-0.5">${item.sub}</div>
            </div>
          </button>
        `;
      }).join('');
    };

    const renderBreadcrumbs = () => {
      const bar = document.getElementById('breadcrumb-bar');
      const v = APP.currentView;
      const map = {
        'dashboard': [{ label: 'Dashboard' }],
        'customers': [{ label: 'Customers' }],
        'customer-detail': [{ label: 'Customers', nav: 'customers' }, { label: APP.params.id }],
        'accounts': [{ label: 'Accounts' }],
        'account-detail': [{ label: 'Accounts', nav: 'accounts' }, { label: getAccount(APP.params.id)?.account_number || APP.params.id }],
        'transactions': [{ label: 'Transactions' }],
        'transaction-detail': [{ label: 'Transactions', nav: 'transactions' }, { label: APP.params.id }],
        'alerts': [{ label: 'Alerts' }],
        'alert-detail': [{ label: 'Alerts', nav: 'alerts' }, { label: APP.params.id }],
        'investigations': [{ label: 'Investigations' }],
        'investigation-detail': [{ label: 'Investigations', nav: 'investigations' }, { label: APP.params.id }],
        'reports': [{ label: 'Reports & Analytics' }],
        'audit': [{ label: 'Audit Trail' }],
        'detection': [{ label: 'Detection Engine' }],
        'settings': [{ label: 'Settings' }]
      };
      const crumbs = map[v] || [{ label: 'Dashboard' }];
      bar.innerHTML = crumbs.map((c, idx) => {
        const isLast = idx === crumbs.length - 1;
        const item = c.nav
          ? `<button onclick="navigate('${c.nav}')" class="hover:text-teal-700 font-medium transition-colors">${c.label}</button>`
          : `<span class="font-semibold text-slate-900">${c.label}</span>`;
        return isLast ? item : `${item}<span class="text-slate-300">/</span>`;
      }).join('');
    };

    const renderMain = () => {
      // Preserve active input focus and cursor position across re-renders
      const activeEl = document.activeElement;
      const activeId = activeEl && activeEl.id ? activeEl.id : null;
      let selStart = null;
      let selEnd = null;
      if (activeId && (activeEl.tagName === 'INPUT' || activeEl.tagName === 'TEXTAREA')) {
        try {
          selStart = activeEl.selectionStart;
          selEnd = activeEl.selectionEnd;
        } catch (e) {}
      }

      // Destroy existing Chart.js instances before re-rendering
      Object.values(APP.charts).forEach(ch => { if (ch && typeof ch.destroy === 'function') ch.destroy(); });
      APP.charts = {};

      const main = document.getElementById('main-content');
      const v = APP.currentView;
      if (v === 'dashboard') main.innerHTML = viewDashboard();
      else if (v === 'customers') main.innerHTML = viewCustomers();
      else if (v === 'customer-detail') main.innerHTML = viewCustomerDetail(APP.params.id);
      else if (v === 'accounts') main.innerHTML = viewAccounts();
      else if (v === 'account-detail') main.innerHTML = viewAccountDetail(APP.params.id);
      else if (v === 'transactions') main.innerHTML = viewTransactions();
      else if (v === 'transaction-detail') main.innerHTML = viewTransactionDetail(APP.params.id);
      else if (v === 'alerts') main.innerHTML = viewAlerts();
      else if (v === 'alert-detail') main.innerHTML = viewAlertDetail(APP.params.id);
      else if (v === 'investigations') main.innerHTML = viewInvestigations();
      else if (v === 'investigation-detail') main.innerHTML = viewInvestigationDetail(APP.params.id);
      else if (v === 'reports') {
        main.innerHTML = viewReports();
        initReportCharts();
      }
      else if (v === 'settings') main.innerHTML = viewSettings();
      else if (v === 'audit') main.innerHTML = viewAuditTrail();
      else if (v === 'detection') main.innerHTML = viewDetection();

      // Restore focus and cursor position if user was typing in a filter/search input
      if (activeId) {
        const nextEl = document.getElementById(activeId);
        if (nextEl) {
          nextEl.focus();
          if (selStart !== null && selEnd !== null) {
            try {
              nextEl.setSelectionRange(selStart, selEnd);
            } catch (e) {}
          }
        }
      }
    };

    // =========================================================================
    // 5. PAGE 1 — DASHBOARD
    // =========================================================================
    const viewDashboard = () => {
      const openInvCount = DB.INVESTIGATIONS.filter(i => i.status !== 'Closed').length;
      const highAlertCount = DB.ALERTS.filter(a => a.severity === 'High').length;
      const recentTxns = DB.TRANSACTIONS.slice(0, 6);
      const recentAlerts = DB.ALERTS.slice(0, 6);

      const kpiCard = (label, value, sub, target, accentClass = 'text-slate-900') => `
        <button onclick="navigate('${target}')" class="text-left bg-white rounded-xl border border-slate-200 hover:border-teal-500/60 p-5 shadow-sm hover:shadow transition-all group">
          <div class="flex items-center justify-between">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">${label}</span>
            <svg class="w-4 h-4 text-slate-300 group-hover:text-teal-600 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
          </div>
          <div class="text-2xl font-bold font-mono-num ${accentClass} mt-2">${value}</div>
          <div class="text-xs text-slate-400 mt-1">${sub}</div>
        </button>
      `;

      return `
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
          <div>
            <h1 class="text-xl font-bold text-slate-900">Operations Dashboard</h1>
            <p class="text-sm text-slate-500">Overview of bank financial activity, suspicious alerts, and active investigation workload.</p>
          </div>
          <button onclick="openNewInvestigationModal()" class="px-4 py-2 bg-[#0D9488] hover:bg-[#0F766E] text-white text-sm font-semibold rounded-lg shadow-sm transition-colors self-start sm:self-auto">+ New Investigation</button>
        </div>

        <!-- 6 KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
          ${kpiCard('Total Customers', DB.CUSTOMERS.length, 'Customers', 'customers')}
          ${kpiCard('Total Accounts', DB.ACCOUNTS.length, 'Accounts', 'accounts')}
          ${kpiCard('Total Transactions', DB.TRANSACTIONS.length, 'Transactions', 'transactions')}
          ${kpiCard('Total Alerts', DB.ALERTS.length, 'Alerts', 'alerts')}
          ${kpiCard('Open Investigations', openInvCount, 'Active cases', 'investigations', 'text-amber-600')}
          ${kpiCard('High-Severity Alerts', highAlertCount, 'Immediate attention', 'alerts', 'text-red-600')}
        </div>

        <!-- Recent Activity Tables -->
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
          <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
              <h2 class="text-sm font-semibold text-slate-900">Recent Transactions</h2>
              <button onclick="navigate('transactions')" class="text-xs font-semibold text-teal-700 hover:underline">View All</button>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full aegis-table">
                <thead>
                  <tr><th>Txn ID</th><th>Account</th><th class="text-right">Amount</th><th>Status</th></tr>
                </thead>
                <tbody>
                  ${recentTxns.map(t => `
                    <tr class="hover:bg-slate-50">
                      <td><button onclick="navigate('transaction-detail',{id:'${t.transaction_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${t.transaction_id}</button></td>
                      <td class="font-mono-num text-slate-600">${getAccount(t.account_id)?.account_number || t.account_id}</td>
                      <td class="font-mono-num text-right font-semibold">${fmtBDT(t.amount)}</td>
                      <td>${badge(t.status)}</td>
                    </tr>
                  `).join('')}
                </tbody>
              </table>
            </div>
          </div>

          <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
              <h2 class="text-sm font-semibold text-slate-900">Recent Alerts</h2>
              <button onclick="navigate('alerts')" class="text-xs font-semibold text-teal-700 hover:underline">View All</button>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full aegis-table">
                <thead>
                  <tr><th>Alert ID</th><th>Type</th><th>Severity</th><th>Status</th></tr>
                </thead>
                <tbody>
                  ${recentAlerts.map(a => `
                    <tr class="hover:bg-slate-50">
                      <td><button onclick="navigate('alert-detail',{id:'${a.alert_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${a.alert_id}</button></td>
                      <td class="text-slate-700">${a.alert_type}</td>
                      <td>${badge(a.severity)}</td>
                      <td>${badge(a.status)}</td>
                    </tr>
                  `).join('')}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      `;
    };

    // =========================================================================
    // 6. PAGE 2 — CUSTOMERS & CUSTOMER DETAILS
    // =========================================================================
    const viewCustomers = () => {
      const f = APP.filters.customers;
      const years = [...new Set(DB.CUSTOMERS.map(c => c.created_at.slice(0, 4)))].sort().reverse();
      const rows = DB.CUSTOMERS.filter(c => {
        const q = f.q.toLowerCase();
        const matchQ = !q || c.full_name.toLowerCase().includes(q) || c.customer_id.toLowerCase().includes(q);
        const matchY = !f.year || c.created_at.startsWith(f.year);
        return matchQ && matchY;
      });

      return `
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
          <div>
            <h1 class="text-xl font-bold text-slate-900">Customers</h1>
            <p class="text-sm text-slate-500">Customer directory and linked financial records.</p>
          </div>
          <button onclick="openCustomerModal()" class="px-4 py-2 bg-[#0D9488] hover:bg-[#0F766E] text-white text-sm font-semibold rounded-lg shadow-sm transition-colors self-start sm:self-auto">+ Add Customer</button>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 mb-5 flex flex-col sm:flex-row gap-3">
          <input id="search-customers" type="text" value="${f.q}" oninput="APP.filters.customers.q=this.value; renderMain();" placeholder="Search by name or Customer ID..." class="flex-1 px-3.5 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-teal-600" />
          <select onchange="APP.filters.customers.year=this.value; renderMain();" class="px-3.5 py-2 text-sm border border-slate-200 rounded-lg bg-white text-slate-700 focus:outline-none focus:border-teal-600">
            <option value="">All Registration Years</option>
            ${years.map(y => `<option value="${y}" ${f.year===y?'selected':''}>${y}</option>`).join('')}
          </select>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full aegis-table">
              <thead>
                <tr><th>Customer ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Registration</th><th>Actions</th></tr>
              </thead>
              <tbody>
                ${rows.length ? rows.map(c => `
                  <tr class="hover:bg-slate-50">
                    <td class="font-mono-num font-semibold text-slate-700">${c.customer_id}</td>
                    <td><button onclick="navigate('customer-detail',{id:'${c.customer_id}'})" class="font-semibold text-teal-700 hover:underline">${c.full_name}</button></td>
                    <td class="font-mono-num text-slate-600">${c.phone}</td>
                    <td class="text-slate-600">${c.email}</td>
                    <td class="font-mono-num text-slate-500">${formatDate(c.created_at)}</td>
                    <td class="space-x-2 whitespace-nowrap">
                      <button onclick="navigate('customer-detail',{id:'${c.customer_id}'})" class="text-xs font-semibold text-teal-700 hover:underline">View</button>
                      <button onclick="openCustomerModal('${c.customer_id}')" class="text-xs font-semibold text-slate-500 hover:text-slate-800">Edit</button>
                      <button onclick="deleteCustomer('${c.customer_id}')" class="text-xs font-semibold text-red-600 hover:text-red-800">Delete</button>
                    </td>
                  </tr>
                `).join('') : `<tr><td colspan="6" class="text-center py-8 text-slate-400">No matching customers found.</td></tr>`}
              </tbody>
            </table>
          </div>
        </div>
      `;
    };

    const viewCustomerDetail = (id) => {
      const c = getCustomer(id);
      if (!c) return `<div class="p-6 bg-white rounded-xl border border-slate-200">Customer not found.</div>`;
      const accs = DB.ACCOUNTS.filter(a => a.customer_id === id);
      const accIds = accs.map(a => a.account_id);
      const txns = DB.TRANSACTIONS.filter(t => accIds.includes(t.account_id) || accIds.includes(t.related_account_id));
      const invs = DB.INVESTIGATIONS.filter(i => i.customer_id === id);

      return `
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
          <div class="flex items-center gap-3">
            <button onclick="goBack('customers')" class="p-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            </button>
            <div>
              <h1 class="text-xl font-bold text-slate-900">${c.full_name}</h1>
              <p class="text-xs font-mono-num text-slate-500">${c.customer_id}</p>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <button onclick="openCustomerModal('${c.customer_id}')" class="px-3.5 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold rounded-lg">Edit Customer</button>
            <button onclick="deleteCustomer('${c.customer_id}')" class="px-3.5 py-2 border border-red-200 bg-red-50 hover:bg-red-100 text-red-700 text-sm font-semibold rounded-lg">Delete Customer</button>
            <button onclick="openNewInvestigationModal('${c.customer_id}')" class="px-3.5 py-2 bg-[#0D9488] hover:bg-[#0F766E] text-white text-sm font-semibold rounded-lg">+ Open Investigation</button>
          </div>
        </div>

        <!-- Customer Profile Card -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm mb-6">
          <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-4">Customer Profile</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 text-sm">
            <div><span class="block text-xs text-slate-400">Customer ID</span><span class="font-mono-num font-semibold text-slate-900">${c.customer_id}</span></div>
            <div><span class="block text-xs text-slate-400">Full Name</span><span class="font-semibold text-slate-900">${c.full_name}</span></div>
            <div><span class="block text-xs text-slate-400">Date of Birth</span><span class="font-mono-num text-slate-700">${formatDate(c.date_of_birth)}</span></div>
            <div><span class="block text-xs text-slate-400">National ID (NID)</span><span class="font-mono-num text-slate-700">${c.national_id}</span></div>
            <div><span class="block text-xs text-slate-400">Email Address</span><span class="text-slate-700">${c.email}</span></div>
            <div><span class="block text-xs text-slate-400">Phone Number</span><span class="font-mono-num text-slate-700">${c.phone}</span></div>
            <div><span class="block text-xs text-slate-400">Registered At</span><span class="font-mono-num text-slate-700">${formatDate(c.created_at)}</span></div>
          </div>
        </div>

        <!-- Associated Accounts -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-6">
          <div class="px-5 py-4 border-b border-slate-200"><h2 class="text-sm font-semibold text-slate-900">Associated Accounts (${accs.length})</h2></div>
          <div class="overflow-x-auto">
            <table class="w-full aegis-table">
              <thead><tr><th>Account Number</th><th>Type</th><th class="text-right">Balance</th><th>Opened</th><th>Status</th></tr></thead>
              <tbody>
                ${accs.length ? accs.map(a => `
                  <tr class="hover:bg-slate-50">
                    <td><button onclick="navigate('account-detail',{id:'${a.account_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${a.account_number}</button></td>
                    <td>${a.account_type}</td>
                    <td class="font-mono-num text-right font-semibold">${fmtBDT(a.balance)}</td>
                    <td class="font-mono-num text-slate-500">${formatDate(a.opened_at)}</td>
                    <td>${badge(a.status)}</td>
                  </tr>
                `).join('') : `<tr><td colspan="5" class="text-center py-6 text-slate-400">No accounts linked.</td></tr>`}
              </tbody>
            </table>
          </div>
        </div>

        <!-- Associated Transactions & Investigations -->
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
          <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200"><h2 class="text-sm font-semibold text-slate-900">Transaction History (${txns.length})</h2></div>
            <div class="overflow-x-auto">
              <table class="w-full aegis-table">
                <thead><tr><th>Txn ID</th><th>Type</th><th class="text-right">Amount</th><th>Date</th><th>Status</th></tr></thead>
                <tbody>
                  ${txns.length ? txns.map(t => `
                    <tr class="hover:bg-slate-50">
                      <td><button onclick="navigate('transaction-detail',{id:'${t.transaction_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${t.transaction_id}</button></td>
                      <td>${t.transaction_type}</td>
                      <td class="font-mono-num text-right font-semibold">${fmtBDT(t.amount)}</td>
                      <td class="font-mono-num text-slate-500 text-xs">${formatDateTime(t.transaction_date)}</td>
                      <td>${badge(t.status)}</td>
                    </tr>
                  `).join('') : `<tr><td colspan="5" class="text-center py-6 text-slate-400">No transactions recorded.</td></tr>`}
                </tbody>
              </table>
            </div>
          </div>

          <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200"><h2 class="text-sm font-semibold text-slate-900">Investigations (${invs.length})</h2></div>
            <div class="overflow-x-auto">
              <table class="w-full aegis-table">
                <thead><tr><th>Case ID</th><th>Title</th><th>Risk</th><th>Status</th></tr></thead>
                <tbody>
                  ${invs.length ? invs.map(i => `
                    <tr class="hover:bg-slate-50">
                      <td><button onclick="navigate('investigation-detail',{id:'${i.investigation_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${i.investigation_id}</button></td>
                      <td class="font-medium text-slate-800">${i.case_title}</td>
                      <td>${badge(i.risk_level)}</td>
                      <td>${badge(i.status)}</td>
                    </tr>
                  `).join('') : `<tr><td colspan="4" class="text-center py-6 text-slate-400">No investigation cases.</td></tr>`}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      `;
    };

    // =========================================================================
    // 7. PAGE 3 — ACCOUNTS & ACCOUNT DETAILS
    // =========================================================================
    const viewAccounts = () => {
      const f = APP.filters.accounts;
      const rows = DB.ACCOUNTS.filter(a => {
        const cust = getCustomer(a.customer_id);
        const q = f.q.toLowerCase();
        const matchQ = !q || a.account_number.toLowerCase().includes(q) || a.account_id.toLowerCase().includes(q) || (cust && cust.full_name.toLowerCase().includes(q));
        const matchT = !f.type || a.account_type === f.type;
        const matchS = !f.status || a.status === f.status;
        return matchQ && matchT && matchS;
      });

      return `
        <div class="mb-5">
          <h1 class="text-xl font-bold text-slate-900">Accounts</h1>
          <p class="text-sm text-slate-500">Monitor customer bank accounts, balances, and operational status.</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 mb-5 flex flex-col sm:flex-row gap-3">
          <input id="search-accounts" type="text" value="${f.q}" oninput="APP.filters.accounts.q=this.value; renderMain();" placeholder="Search by account number or customer..." class="flex-1 px-3.5 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-teal-600" />
          <select onchange="APP.filters.accounts.type=this.value; renderMain();" class="px-3.5 py-2 text-sm border border-slate-200 rounded-lg bg-white text-slate-700">
            <option value="">All Account Types</option>
            ${['Savings','Current','Business','Fixed Deposit'].map(t => `<option value="${t}" ${f.type===t?'selected':''}>${t}</option>`).join('')}
          </select>
          <select onchange="APP.filters.accounts.status=this.value; renderMain();" class="px-3.5 py-2 text-sm border border-slate-200 rounded-lg bg-white text-slate-700">
            <option value="">All Statuses</option>
            ${['Active','Frozen','Dormant','Closed'].map(s => `<option value="${s}" ${f.status===s?'selected':''}>${s}</option>`).join('')}
          </select>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full aegis-table">
              <thead><tr><th>Account Number</th><th>Customer</th><th>Type</th><th class="text-right">Balance</th><th>Status</th><th>Actions</th></tr></thead>
              <tbody>
                ${rows.length ? rows.map(a => {
                  const cust = getCustomer(a.customer_id);
                  return `
                    <tr class="hover:bg-slate-50">
                      <td><button onclick="navigate('account-detail',{id:'${a.account_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${a.account_number}</button></td>
                      <td><button onclick="navigate('customer-detail',{id:'${a.customer_id}'})" class="font-medium text-slate-800 hover:text-teal-700 hover:underline">${cust?.full_name || a.customer_id}</button></td>
                      <td>${a.account_type}</td>
                      <td class="font-mono-num text-right font-semibold">${fmtBDT(a.balance)}</td>
                      <td>${badge(a.status)}</td>
                      <td class="space-x-2 whitespace-nowrap">
                        <button onclick="navigate('account-detail',{id:'${a.account_id}'})" class="text-xs font-semibold text-teal-700 hover:underline">View</button>
                        <button onclick="openAccountModal('${a.account_id}')" class="text-xs font-semibold text-slate-500 hover:text-slate-800">Edit</button>
                      </td>
                    </tr>
                  `;
                }).join('') : `<tr><td colspan="6" class="text-center py-8 text-slate-400">No matching accounts found.</td></tr>`}
              </tbody>
            </table>
          </div>
        </div>
      `;
    };

    const viewAccountDetail = (id) => {
      const a = getAccount(id);
      if (!a) return `<div class="p-6 bg-white rounded-xl border border-slate-200">Account not found.</div>`;
      const cust = getCustomer(a.customer_id);
      const txns = DB.TRANSACTIONS.filter(t => t.account_id === id || t.related_account_id === id);

      return `
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
          <div class="flex items-center gap-3">
            <button onclick="goBack('accounts')" class="p-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            </button>
            <div>
              <h1 class="text-xl font-bold font-mono-num text-slate-900">${a.account_number}</h1>
              <p class="text-xs text-slate-500">${a.account_type} Account &bull; ${a.account_id}</p>
            </div>
          </div>
          <button onclick="openAccountModal('${a.account_id}')" class="px-3.5 py-2 bg-[#0D9488] hover:bg-[#0F766E] text-white text-sm font-semibold rounded-lg self-start sm:self-auto">Edit Account</button>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm mb-6">
          <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-4">Account Summary</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 text-sm">
            <div>
              <span class="block text-xs text-slate-400">Account Holder</span>
              <button onclick="navigate('customer-detail',{id:'${a.customer_id}'})" class="font-semibold text-teal-700 hover:underline mt-0.5">${cust?.full_name || a.customer_id}</button>
            </div>
            <div>
              <span class="block text-xs text-slate-400">Current Balance</span>
              <span class="font-mono-num font-bold text-slate-900 text-base">${fmtBDT(a.balance)}</span>
            </div>
            <div>
              <span class="block text-xs text-slate-400">Opened Date</span>
              <span class="font-mono-num text-slate-700">${formatDate(a.opened_at)}</span>
            </div>
            <div>
              <span class="block text-xs text-slate-400">Status</span>
              <div class="mt-0.5">${badge(a.status)}</div>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
          <div class="px-5 py-4 border-b border-slate-200"><h2 class="text-sm font-semibold text-slate-900">Associated Transactions (${txns.length})</h2></div>
          <div class="overflow-x-auto">
            <table class="w-full aegis-table">
              <thead><tr><th>Txn ID</th><th>Type</th><th>Role</th><th class="text-right">Amount</th><th>Channel</th><th>Date</th><th>Status</th></tr></thead>
              <tbody>
                ${txns.length ? txns.map(t => `
                  <tr class="hover:bg-slate-50">
                    <td><button onclick="navigate('transaction-detail',{id:'${t.transaction_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${t.transaction_id}</button></td>
                    <td>${t.transaction_type}</td>
                    <td class="text-xs text-slate-500">${t.account_id === id ? 'Source' : 'Counterparty'}</td>
                    <td class="font-mono-num text-right font-semibold">${fmtBDT(t.amount)}</td>
                    <td>${t.channel}</td>
                    <td class="font-mono-num text-xs text-slate-500">${formatDateTime(t.transaction_date)}</td>
                    <td>${badge(t.status)}</td>
                  </tr>
                `).join('') : `<tr><td colspan="7" class="text-center py-6 text-slate-400">No transactions found for this account.</td></tr>`}
              </tbody>
            </table>
          </div>
        </div>
      `;
    };

    // =========================================================================
    // 8. PAGE 4 — TRANSACTIONS & TRANSACTION DETAILS
    // =========================================================================
    const viewTransactions = () => {
      const f = APP.filters.transactions;
      const rows = DB.TRANSACTIONS.filter(t => {
        const q = f.q.toLowerCase();
        const accNum = getAccount(t.account_id)?.account_number?.toLowerCase() || '';
        const matchQ = !q || t.transaction_id.toLowerCase().includes(q) || accNum.includes(q);
        const matchMin = !f.minAmount || t.amount >= Number(f.minAmount);
        const matchMax = !f.maxAmount || t.amount <= Number(f.maxAmount);
        const matchType = !f.type || t.transaction_type === f.type;
        const matchDate = !f.date || formatDate(t.transaction_date).includes(f.date.trim());
        const matchChan = !f.channel || t.channel === f.channel;
        const matchStat = !f.status || t.status === f.status;
        return matchQ && matchMin && matchMax && matchType && matchDate && matchChan && matchStat;
      });

      return `
        <div class="mb-5">
          <h1 class="text-xl font-bold text-slate-900">Transactions</h1>
          <p class="text-sm text-slate-500">Examine customer financial activity across banking channels.</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 mb-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
          <input id="search-transactions" type="text" value="${f.q}" oninput="APP.filters.transactions.q=this.value; renderMain();" placeholder="Search Transaction ID or Account..." class="px-3.5 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-teal-600" />
          <div class="flex gap-2">
            <input id="filter-txn-min" type="number" value="${f.minAmount}" oninput="APP.filters.transactions.minAmount=this.value; renderMain();" placeholder="Min BDT" class="w-1/2 px-3 py-2 text-sm border border-slate-200 rounded-lg font-mono-num" />
            <input id="filter-txn-max" type="number" value="${f.maxAmount}" oninput="APP.filters.transactions.maxAmount=this.value; renderMain();" placeholder="Max BDT" class="w-1/2 px-3 py-2 text-sm border border-slate-200 rounded-lg font-mono-num" />
          </div>
          <select onchange="APP.filters.transactions.type=this.value; renderMain();" class="px-3.5 py-2 text-sm border border-slate-200 rounded-lg bg-white text-slate-700">
            <option value="">All Types</option>
            ${['Transfer','Deposit','Withdrawal','Wire'].map(v => `<option value="${v}" ${f.type===v?'selected':''}>${v}</option>`).join('')}
          </select>
          <select onchange="APP.filters.transactions.channel=this.value; renderMain();" class="px-3.5 py-2 text-sm border border-slate-200 rounded-lg bg-white text-slate-700">
            <option value="">All Channels</option>
            ${['Online','Mobile Banking','Branch','ATM','Wire Transfer'].map(v => `<option value="${v}" ${f.channel===v?'selected':''}>${v}</option>`).join('')}
          </select>
          <select onchange="APP.filters.transactions.status=this.value; renderMain();" class="px-3.5 py-2 text-sm border border-slate-200 rounded-lg bg-white text-slate-700">
            <option value="">All Statuses</option>
            ${['Completed','Pending','Flagged','Blocked'].map(v => `<option value="${v}" ${f.status===v?'selected':''}>${v}</option>`).join('')}
          </select>
          <input id="filter-txn-date" type="text" value="${f.date}" oninput="APP.filters.transactions.date=this.value; renderMain();" placeholder="Date (dd/mm/yyyy)" class="px-3.5 py-2 text-sm border border-slate-200 rounded-lg text-slate-700 font-mono-num focus:outline-none focus:border-teal-600" />
          <button onclick="APP.filters.transactions={q:'',minAmount:'',maxAmount:'',type:'',date:'',channel:'',status:''}; renderMain();" class="px-3.5 py-2 text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg">Reset Filters</button>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full aegis-table">
              <thead><tr><th>Transaction ID</th><th>Account</th><th>Type</th><th class="text-right">Amount (BDT)</th><th>Channel</th><th>Date</th><th>Status</th></tr></thead>
              <tbody>
                ${rows.length ? rows.map(t => `
                  <tr class="hover:bg-slate-50">
                    <td><button onclick="navigate('transaction-detail',{id:'${t.transaction_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${t.transaction_id}</button></td>
                    <td><button onclick="navigate('account-detail',{id:'${t.account_id}'})" class="font-mono-num text-slate-700 hover:text-teal-700 hover:underline">${getAccount(t.account_id)?.account_number || t.account_id}</button></td>
                    <td>${t.transaction_type}</td>
                    <td class="font-mono-num text-right font-semibold">${fmtBDT(t.amount)}</td>
                    <td>${t.channel}</td>
                    <td class="font-mono-num text-xs text-slate-500">${formatDateTime(t.transaction_date)}</td>
                    <td>${badge(t.status)}</td>
                  </tr>
                `).join('') : `<tr><td colspan="7" class="text-center py-8 text-slate-400">No matching transactions found.</td></tr>`}
              </tbody>
            </table>
          </div>
        </div>
      `;
    };

    const viewTransactionDetail = (id) => {
      const t = getTransaction(id);
      if (!t) return `<div class="p-6 bg-white rounded-xl border border-slate-200">Transaction not found.</div>`;
      const srcAcc = getAccount(t.account_id);
      const srcCust = srcAcc ? getCustomer(srcAcc.customer_id) : null;
      const relAcc = t.related_account_id ? getAccount(t.related_account_id) : null;
      const relCust = relAcc ? getCustomer(relAcc.customer_id) : null;
      const alerts = DB.ALERTS.filter(a => a.transaction_id === id);

      return `
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
          <div class="flex items-center gap-3">
            <button onclick="goBack('transactions')" class="p-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            </button>
            <div>
              <h1 class="text-xl font-bold font-mono-num text-slate-900">${t.transaction_id}</h1>
              <p class="text-xs text-slate-500">${t.transaction_type} via ${t.channel} &bull; ${formatDateTime(t.transaction_date)}</p>
            </div>
          </div>
          <button onclick="openAlertModal('${t.transaction_id}')" class="px-3.5 py-2 bg-[#0D9488] hover:bg-[#0F766E] text-white text-sm font-semibold rounded-lg self-start sm:self-auto">+ Flag with Alert</button>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm mb-6">
          <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-4">Transaction Details</h2>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 text-sm">
            <div><span class="block text-xs text-slate-400">Amount</span><span class="font-mono-num text-lg font-bold text-slate-900">${fmtBDT(t.amount)}</span></div>
            <div><span class="block text-xs text-slate-400">Status</span><div class="mt-0.5">${badge(t.status)}</div></div>
            <div><span class="block text-xs text-slate-400">Date &amp; Time</span><span class="font-mono-num text-slate-700">${formatDateTime(t.transaction_date)}</span></div>
            <div>
              <span class="block text-xs text-slate-400">Source Account</span>
              <button onclick="navigate('account-detail',{id:'${t.account_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${srcAcc?.account_number || t.account_id}</button>
              ${srcCust ? `<div class="text-xs text-slate-500">Holder: <button onclick="navigate('customer-detail',{id:'${srcCust.customer_id}'})" class="hover:underline text-slate-700">${srcCust.full_name}</button></div>` : ''}
            </div>
            <div>
              <span class="block text-xs text-slate-400">Related / Counterparty Account</span>
              ${relAcc ? `
                <button onclick="navigate('account-detail',{id:'${relAcc.account_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${relAcc.account_number}</button>
                ${relCust ? `<div class="text-xs text-slate-500">Holder: <button onclick="navigate('customer-detail',{id:'${relCust.customer_id}'})" class="hover:underline text-slate-700">${relCust.full_name}</button></div>` : ''}
              ` : `<span class="text-slate-400">None (External / Cash)</span>`}
            </div>
            <div><span class="block text-xs text-slate-400">Channel &amp; Type</span><span class="text-slate-700">${t.channel} &bull; ${t.transaction_type}</span></div>
          </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
          <div class="px-5 py-4 border-b border-slate-200"><h2 class="text-sm font-semibold text-slate-900">Associated Alerts (${alerts.length})</h2></div>
          <div class="overflow-x-auto">
            <table class="w-full aegis-table">
              <thead><tr><th>Alert ID</th><th>Type</th><th>Severity</th><th>Status</th><th>Generated</th></tr></thead>
              <tbody>
                ${alerts.length ? alerts.map(a => `
                  <tr class="hover:bg-slate-50">
                    <td><button onclick="navigate('alert-detail',{id:'${a.alert_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${a.alert_id}</button></td>
                    <td>${a.alert_type}</td>
                    <td>${badge(a.severity)}</td>
                    <td>${badge(a.status)}</td>
                    <td class="font-mono-num text-xs text-slate-500">${formatDateTime(a.generated_at)}</td>
                  </tr>
                `).join('') : `<tr><td colspan="5" class="text-center py-6 text-slate-400">No alerts generated against this transaction.</td></tr>`}
              </tbody>
            </table>
          </div>
        </div>
      `;
    };

    // =========================================================================
    // 9. PAGE 5 — ALERTS & ALERT DETAILS
    // =========================================================================
    const updateAlertStatus = async (id, status) => {
      try {
        await apiRequest('alert_status', { alert_id: id, status });
        await refreshData();
        showToast(`Alert ${id} marked as ${status}`);
        renderMain();
      } catch (error) {
        showToast(`Unable to update alert: ${error.message}`);
      }
    };

    const viewAlerts = () => {
      const f = APP.filters.alerts;
      const types = [...new Set(DB.ALERTS.map(a => a.alert_type))];
      const rows = DB.ALERTS.filter(a => {
        const q = f.q.toLowerCase();
        const matchQ = !q || a.alert_id.toLowerCase().includes(q) || a.transaction_id.toLowerCase().includes(q);
        const matchSev = !f.severity || a.severity === f.severity;
        const matchStat = !f.status || a.status === f.status;
        const matchType = !f.type || a.alert_type === f.type;
        return matchQ && matchSev && matchStat && matchType;
      });

      return `
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
          <div>
            <h1 class="text-xl font-bold text-slate-900">Alerts</h1>
            <p class="text-sm text-slate-500">Assessment queue for manually logged and monitored alert indicators.</p>
          </div>
          <button onclick="openAlertModal()" class="px-4 py-2 bg-[#0D9488] hover:bg-[#0F766E] text-white text-sm font-semibold rounded-lg shadow-sm self-start sm:self-auto">+ Create Alert</button>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 mb-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
          <input id="search-alerts" type="text" value="${f.q}" oninput="APP.filters.alerts.q=this.value; renderMain();" placeholder="Search Alert ID or Txn ID..." class="px-3.5 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-teal-600" />
          <select onchange="APP.filters.alerts.severity=this.value; renderMain();" class="px-3.5 py-2 text-sm border border-slate-200 rounded-lg bg-white text-slate-700">
            <option value="">All Severities</option>
            ${['High','Medium','Low'].map(v => `<option value="${v}" ${f.severity===v?'selected':''}>${v}</option>`).join('')}
          </select>
          <select onchange="APP.filters.alerts.status=this.value; renderMain();" class="px-3.5 py-2 text-sm border border-slate-200 rounded-lg bg-white text-slate-700">
            <option value="">All Statuses</option>
            ${['New','Pending','Under Review','Reviewed','Escalated','Resolved','Closed'].map(v => `<option value="${v}" ${f.status===v?'selected':''}>${v}</option>`).join('')}
          </select>
          <select onchange="APP.filters.alerts.type=this.value; renderMain();" class="px-3.5 py-2 text-sm border border-slate-200 rounded-lg bg-white text-slate-700">
            <option value="">All Alert Types</option>
            ${types.map(v => `<option value="${v}" ${f.type===v?'selected':''}>${v}</option>`).join('')}
          </select>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full aegis-table">
              <thead><tr><th>Alert ID</th><th>Transaction ID</th><th>Alert Type</th><th>Severity</th><th>Status</th><th>Update Status</th></tr></thead>
              <tbody>
                ${rows.length ? rows.map(a => `
                  <tr class="hover:bg-slate-50">
                    <td><button onclick="navigate('alert-detail',{id:'${a.alert_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${a.alert_id}</button></td>
                    <td><button onclick="navigate('transaction-detail',{id:'${a.transaction_id}'})" class="font-mono-num text-slate-700 hover:text-teal-700 hover:underline">${a.transaction_id}</button></td>
                    <td>${a.alert_type}</td>
                    <td>${badge(a.severity)}</td>
                    <td>${badge(a.status)}</td>
                    <td>
                      <select onchange="updateAlertStatus('${a.alert_id}', this.value)" class="px-2 py-1 text-xs border border-slate-200 rounded-md bg-white text-slate-700">
                        ${['New','Pending','Under Review','Reviewed','Escalated','Resolved','Closed'].map(s => `<option value="${s}" ${a.status===s?'selected':''}>${s}</option>`).join('')}
                      </select>
                    </td>
                  </tr>
                `).join('') : `<tr><td colspan="6" class="text-center py-8 text-slate-400">No matching alerts found.</td></tr>`}
              </tbody>
            </table>
          </div>
        </div>
      `;
    };

    const viewAlertDetail = (id) => {
      const a = getAlert(id);
      if (!a) return `<div class="p-6 bg-white rounded-xl border border-slate-200">Alert not found.</div>`;
      const txn = getTransaction(a.transaction_id);
      const inv = a.investigation_id ? getInvestigation(a.investigation_id) : null;

      return `
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
          <div class="flex items-center gap-3">
            <button onclick="goBack('alerts')" class="p-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            </button>
            <div>
              <h1 class="text-xl font-bold font-mono-num text-slate-900">${a.alert_id}</h1>
              <p class="text-xs text-slate-500">${a.alert_type} &bull; Generated ${formatDateTime(a.generated_at)}</p>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <select onchange="updateAlertStatus('${a.alert_id}', this.value)" class="px-3 py-2 text-sm font-semibold border border-slate-200 rounded-lg bg-white text-slate-700">
              ${['New','Pending','Under Review','Reviewed','Escalated','Resolved','Closed'].map(s => `<option value="${s}" ${a.status===s?'selected':''}>Status: ${s}</option>`).join('')}
            </select>
            <button onclick="deleteAlert('${a.alert_id}')" class="px-3.5 py-2 border border-red-200 bg-red-50 hover:bg-red-100 text-red-700 text-sm font-semibold rounded-lg">Delete (False Positive)</button>
          </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm mb-6">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 text-sm mb-5">
            <div><span class="block text-xs text-slate-400">Severity</span><div class="mt-0.5">${badge(a.severity)}</div></div>
            <div><span class="block text-xs text-slate-400">Status</span><div class="mt-0.5">${badge(a.status)}</div></div>
            <div>
              <span class="block text-xs text-slate-400">Related Transaction</span>
              <button onclick="navigate('transaction-detail',{id:'${a.transaction_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline mt-0.5">${a.transaction_id}</button>
              ${txn ? `<div class="text-xs font-mono-num text-slate-500">${fmtBDT(txn.amount)} (${txn.transaction_type})</div>` : ''}
            </div>
            <div>
              <span class="block text-xs text-slate-400">Related Investigation</span>
              ${inv
                ? `<button onclick="navigate('investigation-detail',{id:'${inv.investigation_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline mt-0.5">${inv.investigation_id}</button><div class="text-xs text-slate-500 truncate">${inv.case_title}</div>`
                : `<span class="text-slate-400">Not linked to a case</span>`}
            </div>
          </div>
          <div class="border-t border-slate-100 pt-4">
            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Alert Description</span>
            <p class="text-sm text-slate-700 leading-relaxed">${a.description}</p>
          </div>
        </div>
      `;
    };

    // =========================================================================
    // 10. PAGE 6 — INVESTIGATIONS & CASE DETAILS
    // =========================================================================
    const updateInvestigationStatus = async (id, status) => {
      try {
        await apiRequest('investigation_status', { investigation_id: id, status });
        await refreshData();
        showToast(`Case ${id} status updated to ${status}`);
        renderMain();
      } catch (error) {
        showToast(`Unable to update case: ${error.message}`);
      }
    };

    const viewInvestigations = () => {
      const f = APP.filters.investigations;
      const rows = DB.INVESTIGATIONS.filter(i => {
        const cust = getCustomer(i.customer_id);
        const q = f.q.toLowerCase();
        const matchQ = !q || i.investigation_id.toLowerCase().includes(q) || i.case_title.toLowerCase().includes(q) || (cust && cust.full_name.toLowerCase().includes(q));
        const matchS = !f.status || i.status === f.status;
        const matchR = !f.risk || i.risk_level === f.risk;
        return matchQ && matchS && matchR;
      });

      return `
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
          <div>
            <h1 class="text-xl font-bold text-slate-900">Investigations</h1>
            <p class="text-sm text-slate-500">Manage financial crime investigation cases and assigned compliance analysts.</p>
          </div>
          <button onclick="openNewInvestigationModal()" class="px-4 py-2 bg-[#0D9488] hover:bg-[#0F766E] text-white text-sm font-semibold rounded-lg shadow-sm self-start sm:self-auto">+ New Investigation</button>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 mb-5 flex flex-col sm:flex-row gap-3">
          <input id="search-investigations" type="text" value="${f.q}" oninput="APP.filters.investigations.q=this.value; renderMain();" placeholder="Search Case ID, title, or customer..." class="flex-1 px-3.5 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-teal-600" />
          <select onchange="APP.filters.investigations.status=this.value; renderMain();" class="px-3.5 py-2 text-sm border border-slate-200 rounded-lg bg-white text-slate-700">
            <option value="">All Case Statuses</option>
            ${['Open','Under Review','Escalated','Closed'].map(v => `<option value="${v}" ${f.status===v?'selected':''}>${v}</option>`).join('')}
          </select>
          <select onchange="APP.filters.investigations.risk=this.value; renderMain();" class="px-3.5 py-2 text-sm border border-slate-200 rounded-lg bg-white text-slate-700">
            <option value="">All Risk Levels</option>
            ${['High','Medium','Low'].map(v => `<option value="${v}" ${f.risk===v?'selected':''}>${v}</option>`).join('')}
          </select>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="w-full aegis-table">
              <thead><tr><th>Case ID</th><th>Customer</th><th>Case Title</th><th>Risk Level</th><th>Status</th><th>Opened</th></tr></thead>
              <tbody>
                ${rows.length ? rows.map(i => {
                  const cust = getCustomer(i.customer_id);
                  return `
                    <tr class="hover:bg-slate-50">
                      <td><button onclick="navigate('investigation-detail',{id:'${i.investigation_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${i.investigation_id}</button></td>
                      <td><button onclick="navigate('customer-detail',{id:'${i.customer_id}'})" class="font-medium text-slate-800 hover:text-teal-700 hover:underline">${cust?.full_name || i.customer_id}</button></td>
                      <td class="text-slate-700">${i.case_title}</td>
                      <td>${badge(i.risk_level)}</td>
                      <td>${badge(i.status)}</td>
                      <td class="font-mono-num text-xs text-slate-500">${formatDate(i.opened_at)}</td>
                    </tr>
                  `;
                }).join('') : `<tr><td colspan="6" class="text-center py-8 text-slate-400">No matching investigations found.</td></tr>`}
              </tbody>
            </table>
          </div>
        </div>
      `;
    };

    const viewInvestigationDetail = (id) => {
      const inv = getInvestigation(id);
      if (!inv) return `<div class="p-6 bg-white rounded-xl border border-slate-200">Investigation case not found.</div>`;
      const cust = getCustomer(inv.customer_id);
      const alerts = DB.ALERTS.filter(a => a.investigation_id === id);
      const txnIds = [...new Set(alerts.map(a => a.transaction_id))];
      const txns = txnIds.map(tid => getTransaction(tid)).filter(Boolean);

      return `
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
          <div class="flex items-center gap-3">
            <button onclick="goBack('investigations')" class="p-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
            </button>
            <div>
              <h1 class="text-xl font-bold text-slate-900">${inv.case_title}</h1>
              <p class="text-xs font-mono-num text-slate-500">${inv.investigation_id} &bull; Opened ${formatDate(inv.opened_at)}</p>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <select onchange="updateInvestigationStatus('${inv.investigation_id}', this.value)" class="px-3 py-2 text-sm font-semibold border border-slate-200 rounded-lg bg-white text-slate-700">
              ${['Open','Under Review','Escalated','Closed'].map(s => `<option value="${s}" ${inv.status===s?'selected':''}>Status: ${s}</option>`).join('')}
            </select>
            ${inv.status !== 'Closed' ? `<button onclick="closeInvestigation('${inv.investigation_id}')" class="px-3.5 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold rounded-lg">Close Case (SP)</button>` : ''}
            <button onclick="openEditInvestigationModal('${inv.investigation_id}')" class="px-3.5 py-2 bg-[#0D9488] hover:bg-[#0F766E] text-white text-sm font-semibold rounded-lg">Edit Case</button>
          </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm mb-6">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 text-sm mb-5">
            <div><span class="block text-xs text-slate-400">Investigation ID</span><span class="font-mono-num font-semibold text-slate-900">${inv.investigation_id}</span></div>
            <div>
              <span class="block text-xs text-slate-400">Customer</span>
              <button onclick="navigate('customer-detail',{id:'${inv.customer_id}'})" class="font-semibold text-teal-700 hover:underline">${cust?.full_name || inv.customer_id}</button>
            </div>
            <div><span class="block text-xs text-slate-400">Assigned Investigator</span><span class="font-semibold text-slate-800">${inv.assigned_investigator}</span></div>
            <div><span class="block text-xs text-slate-400">Date Opened</span><span class="font-mono-num text-slate-700">${formatDate(inv.opened_at)}</span></div>
            <div><span class="block text-xs text-slate-400">Risk Level</span><div class="mt-0.5">${badge(inv.risk_level)}</div></div>
            <div><span class="block text-xs text-slate-400">Current Status</span><div class="mt-0.5">${badge(inv.status)}</div></div>
          </div>
          <div class="border-t border-slate-100 pt-4">
            <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Case Description</span>
            <p class="text-sm text-slate-700 leading-relaxed">${inv.case_description}</p>
          </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
          <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200"><h2 class="text-sm font-semibold text-slate-900">Related Alerts (${alerts.length})</h2></div>
            <div class="overflow-x-auto">
              <table class="w-full aegis-table">
                <thead><tr><th>Alert ID</th><th>Type</th><th>Severity</th><th>Status</th></tr></thead>
                <tbody>
                  ${alerts.length ? alerts.map(a => `
                    <tr class="hover:bg-slate-50">
                      <td><button onclick="navigate('alert-detail',{id:'${a.alert_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${a.alert_id}</button></td>
                      <td>${a.alert_type}</td>
                      <td>${badge(a.severity)}</td>
                      <td>${badge(a.status)}</td>
                    </tr>
                  `).join('') : `<tr><td colspan="4" class="text-center py-6 text-slate-400">No alerts linked to this case.</td></tr>`}
                </tbody>
              </table>
            </div>
          </div>

          <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200"><h2 class="text-sm font-semibold text-slate-900">Related Transactions (${txns.length})</h2></div>
            <div class="overflow-x-auto">
              <table class="w-full aegis-table">
                <thead><tr><th>Txn ID</th><th>Type</th><th class="text-right">Amount</th><th>Status</th></tr></thead>
                <tbody>
                  ${txns.length ? txns.map(t => `
                    <tr class="hover:bg-slate-50">
                      <td><button onclick="navigate('transaction-detail',{id:'${t.transaction_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${t.transaction_id}</button></td>
                      <td>${t.transaction_type}</td>
                      <td class="font-mono-num text-right font-semibold">${fmtBDT(t.amount)}</td>
                      <td>${badge(t.status)}</td>
                    </tr>
                  `).join('') : `<tr><td colspan="4" class="text-center py-6 text-slate-400">No related transactions found.</td></tr>`}
                </tbody>
              </table>
            </div>
          </div>
        </div>
      `;
    };

    // =========================================================================
    // 11. PAGE 7 — REPORTS & ANALYTICS (Chart.js + 8 Analytical Reports)
    // =========================================================================
    const escapeHTML = (value) => String(value).replace(/[&<>"']/g, char => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[char]));

    const viewAuditTrail = () => `
      <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-900">Audit Trail</h1>
        <p class="text-sm text-slate-500">Database-backed history of changes made to records and investigation statuses.</p>
      </div>
      <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full aegis-table">
            <thead><tr><th>Changed At</th><th>Record</th><th>Action</th><th>Previous Values</th><th>New Values</th><th>Operator</th></tr></thead>
            <tbody>
              ${DB.AUDIT_TRAIL.length ? DB.AUDIT_TRAIL.map(entry => `
                <tr>
                  <td class="whitespace-nowrap">${formatDateTime(entry.changed_at)}</td>
                  <td>${escapeHTML(entry.table_name)} · ${escapeHTML(entry.record_id)}</td>
                  <td>${escapeHTML(entry.action)}</td>
                  <td><pre class="whitespace-pre-wrap text-xs">${escapeHTML(entry.old_value || '—')}</pre></td>
                  <td><pre class="whitespace-pre-wrap text-xs">${escapeHTML(entry.new_value || '—')}</pre></td>
                  <td>${escapeHTML(entry.changed_by)}</td>
                </tr>`).join('') : '<tr><td colspan="6" class="text-center py-8 text-slate-400">No changes recorded yet. Update a case or alert to create an audit entry.</td></tr>'}
            </tbody>
          </table>
        </div>
      </div>
    `;

    const REPORT_DEFS = [
      { id: 'custVol', label: 'Customer Transaction Volume' },
      { id: 'avgType', label: 'Average Transaction Amount' },
      { id: 'top10', label: 'Highest-Value Transactions (Top 10)' },
      { id: 'multiAcc', label: 'Customers with Multiple Accounts' },
      { id: 'alertSev', label: 'Alerts by Severity' },
      { id: 'invStat', label: 'Investigations by Status' },
      { id: 'custNoInv', label: 'Customers without Investigations' },
      { id: 'txnNoAlert', label: 'Transactions without Alerts' }
    ];

    const renderSelectedReportTable = () => {
      const id = APP.activeReport;
      if (id === 'top10') {
        const rows = [...DB.TRANSACTIONS].sort((a,b) => b.amount - a.amount).slice(0, 10);
        return `<table class="w-full aegis-table"><thead><tr><th>Txn ID</th><th>Account</th><th>Type</th><th class="text-right">Amount</th><th>Channel</th><th>Status</th></tr></thead><tbody>
          ${rows.map(t => `<tr class="hover:bg-slate-50">
            <td><button onclick="navigate('transaction-detail',{id:'${t.transaction_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${t.transaction_id}</button></td>
            <td class="font-mono-num text-slate-600">${getAccount(t.account_id)?.account_number || t.account_id}</td>
            <td>${t.transaction_type}</td>
            <td class="font-mono-num text-right font-semibold">${fmtBDT(t.amount)}</td>
            <td>${t.channel}</td>
            <td>${badge(t.status)}</td>
          </tr>`).join('')}
        </tbody></table>`;
      }
      if (id === 'custVol') {
        const rows = DB.CUSTOMERS.map(c => {
          const accIds = DB.ACCOUNTS.filter(a => a.customer_id === c.customer_id).map(a => a.account_id);
          const txns = DB.TRANSACTIONS.filter(t => accIds.includes(t.account_id));
          return { ...c, count: txns.length, sum: txns.reduce((s,t) => s + t.amount, 0) };
        }).filter(r => r.count > 0).sort((a,b) => b.sum - a.sum);
        return `<table class="w-full aegis-table"><thead><tr><th>Customer ID</th><th>Customer Name</th><th class="text-right">Transactions</th><th class="text-right">Total Volume (BDT)</th></tr></thead><tbody>
          ${rows.map(r => `<tr class="hover:bg-slate-50">
            <td class="font-mono-num text-slate-600">${r.customer_id}</td>
            <td><button onclick="navigate('customer-detail',{id:'${r.customer_id}'})" class="font-semibold text-teal-700 hover:underline">${r.full_name}</button></td>
            <td class="font-mono-num text-right">${r.count}</td>
            <td class="font-mono-num text-right font-semibold">${fmtBDT(r.sum)}</td>
          </tr>`).join('')}
        </tbody></table>`;
      }
      if (id === 'avgType') {
        const types = [...new Set(DB.TRANSACTIONS.map(t => t.transaction_type))];
        const rows = types.map(tp => {
          const list = DB.TRANSACTIONS.filter(t => t.transaction_type === tp);
          const sum = list.reduce((s,t) => s + t.amount, 0);
          return { type: tp, count: list.length, avg: sum / list.length, max: Math.max(...list.map(t => t.amount)) };
        });
        return `<table class="w-full aegis-table"><thead><tr><th>Transaction Type</th><th class="text-right">Count</th><th class="text-right">Average Amount</th><th class="text-right">Max Amount</th></tr></thead><tbody>
          ${rows.map(r => `<tr><td class="font-semibold">${r.type}</td><td class="font-mono-num text-right">${r.count}</td><td class="font-mono-num text-right">${fmtBDT(r.avg)}</td><td class="font-mono-num text-right">${fmtBDT(r.max)}</td></tr>`).join('')}
        </tbody></table>`;
      }
      if (id === 'multiAcc') {
        const rows = DB.CUSTOMERS.map(c => {
          const accs = DB.ACCOUNTS.filter(a => a.customer_id === c.customer_id);
          return { ...c, count: accs.length, bal: accs.reduce((s,a) => s + a.balance, 0) };
        }).filter(r => r.count > 1);
        return `<table class="w-full aegis-table"><thead><tr><th>Customer ID</th><th>Customer Name</th><th class="text-right">Account Count</th><th class="text-right">Combined Balance</th></tr></thead><tbody>
          ${rows.map(r => `<tr class="hover:bg-slate-50">
            <td class="font-mono-num text-slate-600">${r.customer_id}</td>
            <td><button onclick="navigate('customer-detail',{id:'${r.customer_id}'})" class="font-semibold text-teal-700 hover:underline">${r.full_name}</button></td>
            <td class="font-mono-num text-right font-semibold">${r.count}</td>
            <td class="font-mono-num text-right">${fmtBDT(r.bal)}</td>
          </tr>`).join('')}
        </tbody></table>`;
      }
      if (id === 'alertSev') {
        const sevs = ['High', 'Medium', 'Low'];
        return `<table class="w-full aegis-table"><thead><tr><th>Severity</th><th class="text-right">Alert Count</th></tr></thead><tbody>
          ${sevs.map(s => `<tr><td>${badge(s)}</td><td class="font-mono-num text-right font-semibold">${DB.ALERTS.filter(a => a.severity === s).length}</td></tr>`).join('')}
        </tbody></table>`;
      }
      if (id === 'invStat') {
        const stats = ['Open', 'Under Review', 'Escalated', 'Closed'];
        return `<table class="w-full aegis-table"><thead><tr><th>Investigation Status</th><th class="text-right">Case Count</th></tr></thead><tbody>
          ${stats.map(s => `<tr><td>${badge(s)}</td><td class="font-mono-num text-right font-semibold">${DB.INVESTIGATIONS.filter(i => i.status === s).length}</td></tr>`).join('')}
        </tbody></table>`;
      }
      if (id === 'custNoInv') {
        const rows = DB.CUSTOMERS.filter(c => !DB.INVESTIGATIONS.some(i => i.customer_id === c.customer_id));
        return `<table class="w-full aegis-table"><thead><tr><th>Customer ID</th><th>Full Name</th><th>Email</th><th>Registered</th></tr></thead><tbody>
          ${rows.map(c => `<tr class="hover:bg-slate-50">
            <td class="font-mono-num text-slate-600">${c.customer_id}</td>
            <td><button onclick="navigate('customer-detail',{id:'${c.customer_id}'})" class="font-semibold text-teal-700 hover:underline">${c.full_name}</button></td>
            <td class="text-slate-600">${c.email}</td>
            <td class="font-mono-num text-slate-500">${formatDate(c.created_at)}</td>
          </tr>`).join('')}
        </tbody></table>`;
      }
      if (id === 'txnNoAlert') {
        const rows = DB.TRANSACTIONS.filter(t => !DB.ALERTS.some(a => a.transaction_id === t.transaction_id));
        return `<table class="w-full aegis-table"><thead><tr><th>Txn ID</th><th>Account</th><th>Type</th><th class="text-right">Amount</th><th>Status</th></tr></thead><tbody>
          ${rows.map(t => `<tr class="hover:bg-slate-50">
            <td><button onclick="navigate('transaction-detail',{id:'${t.transaction_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${t.transaction_id}</button></td>
            <td class="font-mono-num text-slate-600">${getAccount(t.account_id)?.account_number || t.account_id}</td>
            <td>${t.transaction_type}</td>
            <td class="font-mono-num text-right">${fmtBDT(t.amount)}</td>
            <td>${badge(t.status)}</td>
          </tr>`).join('')}
        </tbody></table>`;
      }
    };

    const viewReports = () => {
      const totalVal = DB.TRANSACTIONS.reduce((s, t) => s + t.amount, 0);
      const avgVal = totalVal / (DB.TRANSACTIONS.length || 1);

      return `
        <div class="mb-5">
          <h1 class="text-xl font-bold text-slate-900">Reports &amp; Analytics</h1>
          <p class="text-sm text-slate-500">Live summaries and visual breakdowns.</p>
        </div>

        <!-- Summary KPI Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
          <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Transaction Value</span>
            <div class="text-2xl font-bold font-mono-num text-slate-900 mt-1">${fmtBDT(totalVal)}</div>
            <span class="text-xs text-slate-400">Across ${DB.TRANSACTIONS.length} recorded transactions</span>
          </div>
          <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Average Transaction Value</span>
            <div class="text-2xl font-bold font-mono-num text-teal-700 mt-1">${fmtBDT(avgVal)}</div>
            <span class="text-xs text-slate-400">Mean transaction size in BDT</span>
          </div>
        </div>

        <!-- 3 Responsive Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
          <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Transactions by Type</h3>
            <div class="h-52"><canvas id="chart-txn-type"></canvas></div>
          </div>
          <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Alerts by Severity</h3>
            <div class="h-52"><canvas id="chart-alert-sev"></canvas></div>
          </div>
          <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">Investigations by Status</h3>
            <div class="h-52"><canvas id="chart-inv-status"></canvas></div>
          </div>
        </div>

        <!-- Interactive Report Explorer -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
          <div class="p-4 border-b border-slate-200 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h2 class="text-sm font-semibold text-slate-900">Report Explorer</h2>
            <select onchange="APP.activeReport=this.value; renderMain();" class="px-3.5 py-2 text-sm font-medium border border-slate-200 rounded-lg bg-white text-slate-700 focus:outline-none focus:border-teal-600 sm:min-w-[280px]">
              ${REPORT_DEFS.map(r => `<option value="${r.id}" ${APP.activeReport === r.id ? 'selected' : ''}>${r.label}</option>`).join('')}
            </select>
          </div>
          <div class="overflow-x-auto">
            ${renderSelectedReportTable()}
          </div>
        </div>
      `;
    };

    const initReportCharts = () => {
      const c1 = document.getElementById('chart-txn-type');
      const c2 = document.getElementById('chart-alert-sev');
      const c3 = document.getElementById('chart-inv-status');
      if (!c1 || !c2 || !c3) return;

      const types = ['Transfer','Deposit','Withdrawal','Wire'];
      APP.charts.txn = new Chart(c1, {
        type: 'bar',
        data: {
          labels: types,
          datasets: [{ label: 'Count', data: types.map(t => DB.TRANSACTIONS.filter(x => x.transaction_type === t).length), backgroundColor: '#0D9488', borderRadius: 4 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
      });

      const sevs = ['High','Medium','Low'];
      APP.charts.alert = new Chart(c2, {
        type: 'doughnut',
        data: {
          labels: sevs,
          datasets: [{ data: sevs.map(s => DB.ALERTS.filter(x => x.severity === s).length), backgroundColor: ['#DC2626', '#D97706', '#16A34A'], borderWidth: 0 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
      });

      const stats = ['Open','Under Review','Escalated','Closed'];
      APP.charts.inv = new Chart(c3, {
        type: 'bar',
        data: {
          labels: stats,
          datasets: [{ label: 'Cases', data: stats.map(s => DB.INVESTIGATIONS.filter(x => x.status === s).length), backgroundColor: '#1E293B', borderRadius: 4 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
      });
    };

    // =========================================================================
    // 12. PAGE 8 — SETTINGS
    // =========================================================================
    const viewSettings = () => `
      <div class="mb-5">
        <h1 class="text-xl font-bold text-slate-900">System Settings</h1>
        <p class="text-sm text-slate-500">Basic configuration and operator session.</p>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Administrator Profile -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
          <h2 class="text-sm font-semibold text-slate-900 mb-4">Administrator Profile</h2>
          <div class="flex items-center gap-3.5 mb-5">
            <div class="w-12 h-12 rounded-full bg-[#0F172A] text-teal-400 flex items-center justify-center font-bold text-base">AD</div>
            <div>
              <div class="font-semibold text-slate-900">Capone Vault Administrator</div>
              <div class="text-xs text-slate-500 font-mono-num">${escapeHTML(APP.user || '')}</div>
            </div>
          </div>
          <div class="space-y-2 text-xs text-slate-600 border-t border-slate-100 pt-4 mb-5">
            <div class="flex justify-between"><span>Role</span><span class="font-semibold text-slate-800">Compliance Officer</span></div>
            <div class="flex justify-between"><span>Branch / Unit</span><span class="font-semibold text-slate-800">FIU Head Office, Dhaka</span></div>
          </div>
          <button onclick="handleLogout()" class="w-full py-2 px-4 rounded-lg border border-red-200 bg-red-50 hover:bg-red-100 text-red-700 text-sm font-semibold transition-colors">
            Logout
          </button>
        </div>

        <!-- System Branding & Configuration -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
          <form onsubmit="saveSystemSettings(event)" class="space-y-4">
            <h2 class="text-sm font-semibold text-slate-900">System Configuration</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">System Name</label>
                <input id="set-sys-name" type="text" value="${APP.sysName}" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-teal-600" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Currency Display</label>
                <input type="text" value="BDT (৳) — Bangladeshi Taka" readonly class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-lg text-slate-500 font-mono-num" />
              </div>
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-500 mb-1">System Description</label>
              <input id="set-sys-desc" type="text" value="${APP.sysDesc}" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-teal-600" />
            </div>
            <button type="submit" class="px-4 py-2 bg-[#0D9488] hover:bg-[#0F766E] text-white text-sm font-semibold rounded-lg">Save Changes</button>
          </form>
        </div>
      </div>
    `;

    const saveSystemSettings = (e) => {
      e.preventDefault();
      APP.sysName = document.getElementById('set-sys-name').value.trim() || 'Capone Vault';
      APP.sysDesc = document.getElementById('set-sys-desc').value.trim();
      document.getElementById('sidebar-sys-name').textContent = APP.sysName.toUpperCase();
      document.getElementById('sidebar-sys-desc').textContent = APP.sysDesc;
      showToast('System branding updated');
    };

    // =========================================================================
    // 13. INTERACTIVE MODALS (CREATE / EDIT)
    // =========================================================================
    const openCustomerModal = (editId = null) => {
      const c = editId ? getCustomer(editId) : null;
      openModal(c ? `Edit Customer ${c.customer_id}` : 'Add New Customer', `
        <form onsubmit="saveCustomer(event, '${editId || ''}')" class="space-y-4">
          <div><label class="block text-xs font-semibold text-slate-500 mb-1">Full Name</label><input id="f-cname" required value="${c?.full_name || ''}" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg" /></div>
          <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold text-slate-500 mb-1">Date of Birth (dd/mm/yyyy)</label><input id="f-cdob" type="text" required pattern="\\d{2}/\\d{2}/\\d{4}" placeholder="dd/mm/yyyy" value="${c ? formatDate(c.date_of_birth) : ''}" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg font-mono-num" /></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1">National ID (NID)</label><input id="f-cnid" required value="${c?.national_id || ''}" placeholder="10-digit NID" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg font-mono-num" /></div>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold text-slate-500 mb-1">Email</label><input id="f-cemail" type="email" required value="${c?.email || ''}" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg" /></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1">Phone</label><input id="f-cphone" required value="${c?.phone || '+880 17'}" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg font-mono-num" /></div>
          </div>
          <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="closeModal()" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-lg">Cancel</button>
            <button type="submit" class="px-4 py-2 text-sm font-semibold bg-[#0D9488] hover:bg-[#0F766E] text-white rounded-lg">${c ? 'Save Changes' : 'Create Customer'}</button>
          </div>
        </form>
      `);
    };

    const saveCustomer = async (e, editId) => {
      e.preventDefault();
      const data = {
        full_name: document.getElementById('f-cname').value.trim(),
        date_of_birth: parseDDMMYYYY(document.getElementById('f-cdob').value),
        national_id: document.getElementById('f-cnid').value.trim(),
        email: document.getElementById('f-cemail').value.trim(),
        phone: document.getElementById('f-cphone').value.trim(),
      };
      if (editId) data.customer_id = editId;
      await saveToDatabase('save_customer', data, 'Customer saved.');
    };

    const openAccountModal = (id) => {
      const a = getAccount(id);
      if (!a) return;
      openModal(`Edit Account ${a.account_number}`, `
        <form onsubmit="saveAccount(event, '${id}')" class="space-y-4">
          <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold text-slate-500 mb-1">Account Type</label>
              <select id="f-atype" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                ${['Savings','Current','Business','Fixed Deposit'].map(t => `<option value="${t}" ${a.account_type===t?'selected':''}>${t}</option>`).join('')}
              </select>
            </div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1">Status</label>
              <select id="f-astatus" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                ${['Active','Frozen','Dormant','Closed'].map(s => `<option value="${s}" ${a.status===s?'selected':''}>${s}</option>`).join('')}
              </select>
            </div>
          </div>
          <div><label class="block text-xs font-semibold text-slate-500 mb-1">Balance (BDT)</label><input id="f-abal" type="number" step="0.01" required value="${a.balance}" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg font-mono-num" /></div>
          <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="closeModal()" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-lg">Cancel</button>
            <button type="submit" class="px-4 py-2 text-sm font-semibold bg-[#0D9488] hover:bg-[#0F766E] text-white rounded-lg">Update Account</button>
          </div>
        </form>
      `);
    };

    const saveAccount = async (e, id) => {
      e.preventDefault();
      await saveToDatabase('save_account', {
        account_id: id,
        account_type: document.getElementById('f-atype').value,
        status: document.getElementById('f-astatus').value,
        balance: Number(document.getElementById('f-abal').value)
      }, 'Account updated.');
    };

    const openAlertModal = (prefillTxnId = '') => {
      openModal('Create Manual Alert', `
        <form onsubmit="saveAlert(event)" class="space-y-4">
          <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold text-slate-500 mb-1">Transaction ID</label>
              <select id="f-alt-txn" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white font-mono-num">
                ${DB.TRANSACTIONS.map(t => `<option value="${t.transaction_id}" ${t.transaction_id===prefillTxnId?'selected':''}>${t.transaction_id} (${fmtBDT(t.amount)})</option>`).join('')}
              </select>
            </div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1">Link Investigation</label>
              <select id="f-alt-inv" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white font-mono-num">
                <option value="">Select a case (required)</option>
                ${DB.INVESTIGATIONS.map(i => `<option value="${i.investigation_id}">${i.investigation_id}</option>`).join('')}
              </select>
            </div>
          </div>
          <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold text-slate-500 mb-1">Alert Type</label>
              <select id="f-alt-type" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                ${['Large Cash Deposit','Rapid Transfers','Structuring','High-Risk Counterparty','Unusual Velocity'].map(v => `<option value="${v}">${v}</option>`).join('')}
              </select>
            </div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1">Severity</label>
              <select id="f-alt-sev" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                <option value="High">High</option><option value="Medium">Medium</option><option value="Low">Low</option>
              </select>
            </div>
          </div>
          <div><label class="block text-xs font-semibold text-slate-500 mb-1">Description</label><textarea id="f-alt-desc" rows="3" required placeholder="Describe suspicious indicator..." class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg"></textarea></div>
          <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="closeModal()" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-lg">Cancel</button>
            <button type="submit" class="px-4 py-2 text-sm font-semibold bg-[#0D9488] hover:bg-[#0F766E] text-white rounded-lg">Insert Alert</button>
          </div>
        </form>
      `);
    };

    const saveAlert = async (e) => {
      e.preventDefault();
      await saveToDatabase('save_alert', {
        transaction_id: document.getElementById('f-alt-txn').value,
        investigation_id: document.getElementById('f-alt-inv').value,
        alert_type: document.getElementById('f-alt-type').value,
        severity: document.getElementById('f-alt-sev').value,
        description: document.getElementById('f-alt-desc').value.trim()
      }, 'Alert created.');
    };

    const openNewInvestigationModal = (prefillCustId = '') => {
      openModal('Create New Investigation', `
        <form onsubmit="saveInvestigation(event, '')" class="space-y-4">
          <div><label class="block text-xs font-semibold text-slate-500 mb-1">Customer</label>
            <select id="f-inv-cust" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
              ${DB.CUSTOMERS.map(c => `<option value="${c.customer_id}" ${c.customer_id===prefillCustId?'selected':''}>${c.full_name} (${c.customer_id})</option>`).join('')}
            </select>
          </div>
          <div><label class="block text-xs font-semibold text-slate-500 mb-1">Case Title</label><input id="f-inv-title" required placeholder="e.g., Suspicious Wire Activity Review" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg" /></div>
          <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold text-slate-500 mb-1">Assigned Investigator</label><input id="f-inv-agent" required value="S. M. Arifuzzaman" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg" /></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1">Risk Level</label>
              <select id="f-inv-risk" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                <option value="High" selected>High</option><option value="Medium">Medium</option><option value="Low">Low</option>
              </select>
            </div>
          </div>
          <div><label class="block text-xs font-semibold text-slate-500 mb-1">Case Description</label><textarea id="f-inv-desc" rows="3" required placeholder="Initial investigation findings..." class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg"></textarea></div>
          <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="closeModal()" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-lg">Cancel</button>
            <button type="submit" class="px-4 py-2 text-sm font-semibold bg-[#0D9488] hover:bg-[#0F766E] text-white rounded-lg">Open Case</button>
          </div>
        </form>
      `);
    };

    const openEditInvestigationModal = (id) => {
      const inv = getInvestigation(id);
      if (!inv) return;
      openModal(`Edit Case ${id}`, `
        <form onsubmit="saveInvestigation(event, '${id}')" class="space-y-4">
          <div><label class="block text-xs font-semibold text-slate-500 mb-1">Case Title</label><input id="f-inv-title" required value="${inv.case_title}" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg" /></div>
          <div class="grid grid-cols-2 gap-3">
            <div><label class="block text-xs font-semibold text-slate-500 mb-1">Assigned Investigator</label><input id="f-inv-agent" required value="${inv.assigned_investigator}" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg" /></div>
            <div><label class="block text-xs font-semibold text-slate-500 mb-1">Risk Level</label>
              <select id="f-inv-risk" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                ${['High','Medium','Low'].map(r => `<option value="${r}" ${inv.risk_level===r?'selected':''}>${r}</option>`).join('')}
              </select>
            </div>
          </div>
          <div><label class="block text-xs font-semibold text-slate-500 mb-1">Case Description</label><textarea id="f-inv-desc" rows="4" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">${inv.case_description}</textarea></div>
          <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="closeModal()" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100 rounded-lg">Cancel</button>
            <button type="submit" class="px-4 py-2 text-sm font-semibold bg-[#0D9488] hover:bg-[#0F766E] text-white rounded-lg">Save Case</button>
          </div>
        </form>
      `);
    };

    const saveInvestigation = async (e, editId) => {
      e.preventDefault();
      const data = {
        case_title: document.getElementById('f-inv-title').value.trim(),
        assigned_investigator: document.getElementById('f-inv-agent').value.trim(),
        risk_level: document.getElementById('f-inv-risk').value,
        case_description: document.getElementById('f-inv-desc').value.trim()
      };
      if (editId) data.investigation_id = editId;
      else data.customer_id = document.getElementById('f-inv-cust').value;
      await saveToDatabase('save_investigation', data, 'Investigation saved.');
    };

    // =========================================================================
    // 13b. DETECTION ENGINE, STORED PROCEDURE ACTIONS, DELETE
    // =========================================================================
    const DETECT = { data: null, loading: false };

    const loadDetection = async () => {
      DETECT.loading = true;
      try {
        DETECT.data = (await apiRequest('detection')).data;
      } catch (error) {
        showToast(`Detection failed: ${error.message}`);
      }
      DETECT.loading = false;
      if (APP.currentView === 'detection') renderMain();
    };

    const runDetection = async () => {
      try {
        const result = await apiRequest('run_detection', {});
        await refreshData();
        await loadDetection();
        showToast(result.message);
      } catch (error) {
        showToast(`Detection failed: ${error.message}`);
      }
    };

    const closeInvestigation = async (id) => {
      if (!confirm(`Close ${id} and all of its linked alerts?`)) return;
      try {
        const result = await apiRequest('close_investigation', { investigation_id: id });
        await refreshData();
        renderMain();
        showToast(result.message);
      } catch (error) {
        showToast(`Unable to close case: ${error.message}`);
      }
    };

    const deleteCustomer = async (id) => {
      const c = getCustomer(id);
      if (!confirm(`Delete customer ${c ? c.full_name : id}? This cannot be undone.`)) return;
      try {
        const result = await apiRequest('delete_customer', { customer_id: id });
        await refreshData();
        navigate('customers', {}, false);
        showToast(result.message);
      } catch (error) {
        showToast(`Unable to delete: ${error.message}`);
      }
    };

    const deleteAlert = async (id) => {
      if (!confirm(`Delete ${id} as a false positive? This cannot be undone.`)) return;
      try {
        const result = await apiRequest('delete_alert', { alert_id: id });
        await refreshData();
        navigate('alerts', {}, false);
        showToast(result.message);
      } catch (error) {
        showToast(`Unable to delete alert: ${error.message}`);
      }
    };

    const detectTable = (title, sql, headers, rows, rowFn) => `
      <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden mb-6">
        <div class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
          <h2 class="text-sm font-semibold text-slate-900">${title} <span class="ml-2 text-xs font-semibold px-2 py-0.5 rounded-full ${rows.length ? 'bg-red-100 text-red-800' : 'bg-emerald-100 text-emerald-800'}">${rows.length} hit${rows.length === 1 ? '' : 's'}</span></h2>
          <code class="text-[11px] text-slate-500">${sql}</code>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full aegis-table">
            <thead><tr>${headers.map(h => `<th>${h}</th>`).join('')}</tr></thead>
            <tbody>${rows.length ? rows.map(rowFn).join('') : `<tr><td colspan="${headers.length}" class="text-center py-6 text-slate-400">No matches.</td></tr>`}</tbody>
          </table>
        </div>
      </div>`;

    const txnLink = (id) => `<button onclick="navigate('transaction-detail',{id:'${id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${id}</button>`;
    const custLink = (id, name) => `<button onclick="navigate('customer-detail',{id:'${id}'})" class="font-semibold text-teal-700 hover:underline">${escapeHTML(name)}</button>`;

    const viewDetection = () => {
      if (!DETECT.data) {
        if (!DETECT.loading) loadDetection();
        return `<div class="p-6 bg-white rounded-xl border border-slate-200 text-slate-500">Running detection queries…</div>`;
      }
      const d = DETECT.data;
      return `
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
          <div>
            <h1 class="text-xl font-bold text-slate-900">Suspicious Activity Detection Engine</h1>
            <!-- <p class="text-sm text-slate-500">Rule-based SQL scans (WHERE, GROUP BY / HAVING, joins, subqueries). Results flag <em>potentially</em> suspicious patterns for human review — they are not proof of money laundering.</p> -->
          </div>
          <div class="flex gap-2">
            <button onclick="loadDetection()" class="px-3.5 py-2 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold rounded-lg">Re-scan</button>
            <button onclick="runDetection()" class="px-3.5 py-2 bg-[#0D9488] hover:bg-[#0F766E] text-white text-sm font-semibold rounded-lg">Generate Alerts</button>
          </div>
        </div>
        <!-- v_structuring · GROUP BY … HAVING COUNT(*) >= 2 -->
        ${detectTable('Rule 1 — Structuring (repeated deposits just below 1,000,000 BDT)', '',
          ['Account', 'Customer', 'Near-threshold Deposits', 'Total', 'First Seen', 'Last Seen'], d.STRUCTURING, r => `
          <tr><td><button onclick="navigate('account-detail',{id:'${r.account_id}'})" class="font-mono-num font-semibold text-teal-700 hover:underline">${r.account_number}</button></td>
          <td>${escapeHTML(r.full_name)}</td><td class="font-mono-num">${r.near_threshold_deposits}</td>
          <td class="font-mono-num font-semibold">${fmtBDT(r.total_amount)}</td><td>${formatDateTime(r.first_seen)}</td><td>${formatDateTime(r.last_seen)}</td></tr>`)}
        <!-- v_rapid_movement · self-JOIN on Transactions -->
        ${detectTable('Rule 2 — Rapid movement / layering (funds forwarded within 3 hours)', '',
          ['Inbound Txn', 'Outbound Txn', 'Pass-through Account', 'Amount In', 'Amount Out', 'Minutes Between'], d.RAPID, r => `
          <tr><td>${txnLink(r.inbound_txn)}</td><td>${txnLink(r.outbound_txn)}</td><td class="font-mono-num">${r.pass_through_account}</td>
          <td class="font-mono-num">${fmtBDT(r.amount_in)}</td><td class="font-mono-num">${fmtBDT(r.amount_out)}</td><td class="font-mono-num font-semibold">${r.minutes_between}</td></tr>`)}
        <!-- v_large_transactions · WHERE amount >= 500000-->
        ${detectTable('Rule 3 — Unusually large transactions (≥ 500,000 BDT)', '',
          ['Txn', 'Customer', 'Type', 'Amount', 'Date', 'Channel', 'Status'], d.LARGE, r => `
          <tr><td>${txnLink(r.transaction_id)}</td><td>${escapeHTML(r.full_name)}</td><td>${r.transaction_type}</td>
          <td class="font-mono-num font-semibold">${fmtBDT(r.amount)}</td><td>${formatDateTime(r.transaction_date)}</td><td>${r.channel}</td><td>${badge(r.status)}</td></tr>`)}
        <!-- v_above_average_customers · HAVING SUM > (subquery AVG)-->
        ${detectTable('Rule 4 — Customers above average transaction volume', '',
          ['Customer', 'Total Volume'], d.ABOVE_AVG, r => `
          <tr><td>${custLink(r.customer_id, r.full_name)}</td><td class="font-mono-num font-semibold">${fmtBDT(r.total_volume)}</td></tr>`)}
        <!--v_customer_risk_summary · LEFT JOIN + GROUP BY-->
        ${detectTable('Report — Customer risk summary', '',
          ['Customer', 'Cases', 'Alerts', 'High / Critical Alerts'], d.RISK, r => `
          <tr><td>${custLink(r.customer_id, r.full_name)}</td><td class="font-mono-num">${r.cases}</td><td class="font-mono-num">${r.alerts}</td>
          <td class="font-mono-num font-semibold ${Number(r.high_alerts) > 0 ? 'text-red-700' : ''}">${r.high_alerts || 0}</td></tr>`)}
        <!-- v_investigation_stats · GROUP BY status, risk_level-->
        ${detectTable('Report — Investigation statistics', '',
          ['Status', 'Risk Level', 'Cases'], d.STATS, r => `
          <tr><td>${badge(r.status)}</td><td>${badge(r.risk_level)}</td><td class="font-mono-num font-semibold">${r.total}</td></tr>`)}
      `;
    };

    // =========================================================================
    // 14. INITIALIZE APP
    // =========================================================================
    window.addEventListener('DOMContentLoaded', async () => {
      try {
        const session = await apiRequest('session');
        if (session.logged_in) await startApp(session.user);
        else showLoginScreen();
      } catch (error) {
        document.getElementById('login-screen').classList.add('hidden');
        document.getElementById('main-content').innerHTML = `
          <div class="bg-red-50 border border-red-200 rounded-xl p-5 text-red-800">
            <h1 class="font-semibold">Database connection failed</h1>
            <p class="text-sm mt-2">${error.message}</p>
            <p class="text-sm mt-2">Check that XAMPP MySQL is running and PHP can connect to the <code>group_project</code> database.</p>
          </div>`;
      }
    });
  </script>
</body>
</html>
