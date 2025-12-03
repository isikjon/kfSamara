<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>PWA Analytics — Дашборд</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --bg: #0a0a0a;
            --surface: #111111;
            --surface-2: #1a1a1a;
            --surface-3: #222222;
            --border: #2a2a2a;
            --text: #ffffff;
            --text-secondary: #888888;
            --text-muted: #555555;
            --accent: #f5e91f;
            --accent-dim: rgba(245, 233, 31, 0.15);
            --success: #22c55e;
            --success-dim: rgba(34, 197, 94, 0.15);
            --warning: #f59e0b;
            --warning-dim: rgba(245, 158, 11, 0.15);
            --error: #ef4444;
            --error-dim: rgba(239, 68, 68, 0.15);
            --info: #3b82f6;
            --info-dim: rgba(59, 130, 246, 0.15);
        }
        
        body {
            font-family: 'SF Pro Display', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.5;
        }
        
        /* Header */
        .header {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(10, 10, 10, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 16px 24px;
        }
        
        .header-inner {
            max-width: 1600px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .header-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .logo {
            width: 40px;
            height: 40px;
            background: var(--accent);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .logo svg {
            width: 22px;
            height: 22px;
            fill: var(--bg);
        }
        
        .header-title {
            font-size: 18px;
            font-weight: 600;
            letter-spacing: -0.3px;
        }
        
        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-size: 13px;
            font-weight: 500;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
        }
        
        .btn:hover {
            background: var(--surface-3);
            border-color: #3a3a3a;
        }
        
        .btn svg {
            width: 16px;
            height: 16px;
            fill: currentColor;
        }
        
        .btn-accent {
            background: var(--accent);
            border-color: var(--accent);
            color: var(--bg);
        }
        
        .btn-accent:hover {
            background: #e6da1c;
            border-color: #e6da1c;
        }
        
        .btn-danger {
            color: var(--error);
        }
        
        .btn-danger:hover {
            background: var(--error-dim);
            border-color: var(--error);
        }
        
        /* Main */
        .main {
            max-width: 1600px;
            margin: 0 auto;
            padding: 24px;
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
        }
        
        .stat-label {
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            letter-spacing: -1px;
            line-height: 1;
        }
        
        .stat-value.accent { color: var(--accent); }
        .stat-value.success { color: var(--success); }
        .stat-value.warning { color: var(--warning); }
        .stat-value.info { color: var(--info); }
        
        .stat-change {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 8px;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .stat-change.up {
            background: var(--success-dim);
            color: var(--success);
        }
        
        .stat-change.down {
            background: var(--error-dim);
            color: var(--error);
        }
        
        /* Sections */
        .section {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 24px;
            overflow: hidden;
        }
        
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
        }
        
        .section-title {
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .section-body {
            padding: 20px;
        }
        
        /* Filters */
        .filters {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        
        .filter-input {
            padding: 10px 14px;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-size: 13px;
            font-family: inherit;
            min-width: 200px;
        }
        
        .filter-input:focus {
            outline: none;
            border-color: var(--accent);
        }
        
        .filter-select {
            padding: 10px 32px 10px 14px;
            background: var(--surface-2) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23888'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E") no-repeat right 8px center;
            background-size: 20px;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-size: 13px;
            font-family: inherit;
            appearance: none;
            cursor: pointer;
        }
        
        .filter-select:focus {
            outline: none;
            border-color: var(--accent);
        }
        
        /* Table */
        .table-wrapper {
            overflow-x: auto;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th,
        .table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }
        
        .table th {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-secondary);
            background: var(--surface-2);
            position: sticky;
            top: 0;
        }
        
        .table td {
            font-size: 13px;
        }
        
        .table tbody tr:hover {
            background: var(--surface-2);
        }
        
        .table tbody tr {
            cursor: pointer;
        }
        
        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        
        .badge-success {
            background: var(--success-dim);
            color: var(--success);
        }
        
        .badge-warning {
            background: var(--warning-dim);
            color: var(--warning);
        }
        
        .badge-error {
            background: var(--error-dim);
            color: var(--error);
        }
        
        .badge-info {
            background: var(--info-dim);
            color: var(--info);
        }
        
        .badge-neutral {
            background: var(--surface-3);
            color: var(--text-secondary);
        }
        
        /* IP & Device */
        .ip-cell {
            font-family: 'SF Mono', 'Fira Code', monospace;
            font-size: 12px;
            color: var(--text-secondary);
        }
        
        .device-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        
        .device-info .primary {
            font-weight: 500;
        }
        
        .device-info .secondary {
            font-size: 11px;
            color: var(--text-secondary);
        }
        
        /* Pagination */
        .pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-top: 1px solid var(--border);
        }
        
        .pagination-info {
            font-size: 13px;
            color: var(--text-secondary);
        }
        
        .pagination-buttons {
            display: flex;
            gap: 8px;
        }
        
        .pagination-btn {
            padding: 8px 14px;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 6px;
            color: var(--text);
            font-size: 13px;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.15s;
        }
        
        .pagination-btn:hover:not(:disabled) {
            background: var(--surface-3);
        }
        
        .pagination-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }
        
        .pagination-btn.active {
            background: var(--accent);
            border-color: var(--accent);
            color: var(--bg);
        }
        
        /* Charts placeholder */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 16px;
        }
        
        .chart-card {
            background: var(--surface-2);
            border-radius: 8px;
            padding: 20px;
            min-height: 200px;
        }
        
        .chart-title {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
        }
        
        .chart-bars {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .chart-bar {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .chart-bar-label {
            width: 80px;
            font-size: 12px;
            color: var(--text-secondary);
            flex-shrink: 0;
        }
        
        .chart-bar-track {
            flex: 1;
            height: 24px;
            background: var(--surface-3);
            border-radius: 4px;
            overflow: hidden;
        }
        
        .chart-bar-fill {
            height: 100%;
            background: var(--accent);
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 8px;
            font-size: 11px;
            font-weight: 600;
            color: var(--bg);
            min-width: 30px;
        }
        
        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            z-index: 200;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .modal-overlay.show {
            display: flex;
        }
        
        .modal {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            width: 100%;
            max-width: 700px;
            max-height: 90vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }
        
        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
        }
        
        .modal-title {
            font-size: 18px;
            font-weight: 600;
        }
        
        .modal-close {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.15s;
        }
        
        .modal-close:hover {
            background: var(--surface-3);
        }
        
        .modal-close svg {
            width: 16px;
            height: 16px;
            fill: var(--text-secondary);
        }
        
        .modal-body {
            padding: 24px;
            overflow-y: auto;
        }
        
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
        
        .detail-item {
            padding: 12px 16px;
            background: var(--surface-2);
            border-radius: 8px;
        }
        
        .detail-item.full {
            grid-column: 1 / -1;
        }
        
        .detail-label {
            font-size: 11px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-secondary);
            margin-bottom: 4px;
        }
        
        .detail-value {
            font-size: 14px;
            word-break: break-all;
        }
        
        .detail-value.mono {
            font-family: 'SF Mono', 'Fira Code', monospace;
            font-size: 12px;
        }
        
        /* Activity log */
        .activity-log {
            margin-top: 24px;
        }
        
        .activity-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 12px;
        }
        
        .activity-list {
            max-height: 200px;
            overflow-y: auto;
            background: var(--surface-2);
            border-radius: 8px;
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-bottom: 1px solid var(--border);
            font-size: 12px;
        }
        
        .activity-item:last-child {
            border-bottom: none;
        }
        
        .activity-time {
            color: var(--text-secondary);
            flex-shrink: 0;
            width: 140px;
        }
        
        .activity-page {
            color: var(--text);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        /* Loading */
        .loading {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
        }
        
        .spinner {
            width: 32px;
            height: 32px;
            border: 3px solid var(--border);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-secondary);
        }
        
        .empty-state svg {
            width: 48px;
            height: 48px;
            fill: var(--text-muted);
            margin-bottom: 16px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header {
                padding: 12px 16px;
            }
            
            .main {
                padding: 16px;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .stat-value {
                font-size: 24px;
            }
            
            .filters {
                flex-direction: column;
                align-items: stretch;
            }
            
            .filter-input,
            .filter-select {
                width: 100%;
            }
            
            .detail-grid {
                grid-template-columns: 1fr;
            }
            
            .table th,
            .table td {
                padding: 10px 12px;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-inner">
            <div class="header-left">
                <div class="logo">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                </div>
                <h1 class="header-title">PWA Analytics</h1>
            </div>
            <div class="header-right">
                <button class="btn" onclick="refreshData()">
                    <svg viewBox="0 0 24 24"><path d="M17.65 6.35A7.958 7.958 0 0012 4c-4.42 0-7.99 3.58-7.99 8s3.57 8 7.99 8c3.73 0 6.84-2.55 7.73-6h-2.08A5.99 5.99 0 0112 18c-3.31 0-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z"/></svg>
                    Обновить
                </button>
                <a href="/pwa-analytics/api/export" class="btn">
                    <svg viewBox="0 0 24 24"><path d="M19 9h-4V3H9v6H5l7 7 7-7zM5 18v2h14v-2H5z"/></svg>
                    Экспорт CSV
                </a>
                <button class="btn btn-danger" onclick="logout()">
                    <svg viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                    Выйти
                </button>
            </div>
        </div>
    </header>
    
    <main class="main">
        <!-- Stats -->
        <div class="stats-grid" id="statsGrid">
            <div class="stat-card">
                <div class="stat-label">Всего установок</div>
                <div class="stat-value accent" id="statTotal">—</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Активных (7 дней)</div>
                <div class="stat-value success" id="statActive">—</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Сегодня</div>
                <div class="stat-value info" id="statToday">—</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">За неделю</div>
                <div class="stat-value" id="statWeek">—</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">За месяц</div>
                <div class="stat-value" id="statMonth">—</div>
            </div>
        </div>
        
        <!-- Charts -->
        <div class="section">
            <div class="section-header">
                <h2 class="section-title">Аналитика</h2>
            </div>
            <div class="section-body">
                <div class="charts-grid">
                    <div class="chart-card">
                        <div class="chart-title">По платформам</div>
                        <div class="chart-bars" id="chartPlatforms"></div>
                    </div>
                    <div class="chart-card">
                        <div class="chart-title">По типу устройств</div>
                        <div class="chart-bars" id="chartDevices"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Installs Table -->
        <div class="section">
            <div class="section-header">
                <h2 class="section-title">Установки</h2>
                <div class="filters">
                    <input type="text" class="filter-input" id="filterSearch" placeholder="Поиск по IP, ID устройства...">
                    <select class="filter-select" id="filterPlatform">
                        <option value="">Все платформы</option>
                        <option value="iOS">iOS</option>
                        <option value="Android">Android</option>
                        <option value="Windows">Windows</option>
                        <option value="macOS">macOS</option>
                        <option value="Linux">Linux</option>
                    </select>
                    <select class="filter-select" id="filterStatus">
                        <option value="">Все статусы</option>
                        <option value="1">Активные</option>
                        <option value="0">Неактивные</option>
                    </select>
                </div>
            </div>
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Устройство</th>
                            <th>IP</th>
                            <th>Платформа</th>
                            <th>Экран</th>
                            <th>Статус</th>
                            <th>Последняя активность</th>
                            <th>Установлено</th>
                        </tr>
                    </thead>
                    <tbody id="installsTable">
                        <tr>
                            <td colspan="8">
                                <div class="loading"><div class="spinner"></div></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="pagination" id="pagination">
                <div class="pagination-info">Загрузка...</div>
                <div class="pagination-buttons"></div>
            </div>
        </div>
    </main>
    
    <!-- Detail Modal -->
    <div class="modal-overlay" id="detailModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">Детали установки</h3>
                <button class="modal-close" onclick="closeModal()">
                    <svg viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>
                </button>
            </div>
            <div class="modal-body" id="modalBody">
                <div class="loading"><div class="spinner"></div></div>
            </div>
        </div>
    </div>
    
    <script>
        // State
        let currentPage = 1;
        let stats = null;
        let installs = null;
        
        // Init
        document.addEventListener('DOMContentLoaded', () => {
            loadStats();
            loadInstalls();
            
            // Filters
            document.getElementById('filterSearch').addEventListener('input', debounce(loadInstalls, 300));
            document.getElementById('filterPlatform').addEventListener('change', loadInstalls);
            document.getElementById('filterStatus').addEventListener('change', loadInstalls);
        });
        
        function debounce(fn, delay) {
            let timeout;
            return function(...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => fn.apply(this, args), delay);
            };
        }
        
        async function loadStats() {
            try {
                const res = await fetch('/pwa-analytics/api/stats');
                if (!res.ok) throw new Error('Failed to load stats');
                stats = await res.json();
                renderStats();
            } catch (err) {
                console.error('Stats error:', err);
            }
        }
        
        async function loadInstalls() {
            const search = document.getElementById('filterSearch').value;
            const platform = document.getElementById('filterPlatform').value;
            const status = document.getElementById('filterStatus').value;
            
            const params = new URLSearchParams({
                page: currentPage,
                limit: 50,
                ...(search && { search }),
                ...(platform && { platform }),
                ...(status !== '' && { status })
            });
            
            try {
                const res = await fetch(`/pwa-analytics/api/installs?${params}`);
                if (!res.ok) throw new Error('Failed to load installs');
                installs = await res.json();
                renderInstalls();
            } catch (err) {
                console.error('Installs error:', err);
            }
        }
        
        function renderStats() {
            document.getElementById('statTotal').textContent = stats.total_installs.toLocaleString();
            document.getElementById('statActive').textContent = stats.active_7days.toLocaleString();
            document.getElementById('statToday').textContent = stats.today.toLocaleString();
            document.getElementById('statWeek').textContent = stats.week.toLocaleString();
            document.getElementById('statMonth').textContent = stats.month.toLocaleString();
            
            // Render platform chart
            const maxPlatform = Math.max(...stats.by_platform.map(p => p.count), 1);
            document.getElementById('chartPlatforms').innerHTML = stats.by_platform
                .slice(0, 5)
                .map(p => `
                    <div class="chart-bar">
                        <div class="chart-bar-label">${p.platform || 'Unknown'}</div>
                        <div class="chart-bar-track">
                            <div class="chart-bar-fill" style="width: ${(p.count / maxPlatform) * 100}%">${p.count}</div>
                        </div>
                    </div>
                `).join('');
            
            // Render device chart
            const maxDevice = Math.max(...stats.by_device.map(d => d.count), 1);
            document.getElementById('chartDevices').innerHTML = stats.by_device
                .slice(0, 5)
                .map(d => `
                    <div class="chart-bar">
                        <div class="chart-bar-label">${d.device_type || 'Unknown'}</div>
                        <div class="chart-bar-track">
                            <div class="chart-bar-fill" style="width: ${(d.count / maxDevice) * 100}%">${d.count}</div>
                        </div>
                    </div>
                `).join('');
        }
        
        function renderInstalls() {
            const tbody = document.getElementById('installsTable');
            
            if (!installs.installs || installs.installs.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                                <div>Нет данных</div>
                            </div>
                        </td>
                    </tr>
                `;
            } else {
                tbody.innerHTML = installs.installs.map(i => `
                    <tr onclick="openDetail(${i.id})">
                        <td>#${i.id}</td>
                        <td>
                            <div class="device-info">
                                <span class="primary">${i.device_model || i.browser || 'Unknown'}</span>
                                <span class="secondary">${i.os_name || ''} ${i.os_version || ''}</span>
                            </div>
                        </td>
                        <td class="ip-cell">${i.ip_address}</td>
                        <td><span class="badge badge-${getPlatformBadge(i.platform)}">${i.platform || 'Unknown'}</span></td>
                        <td>${i.screen_width || '—'}×${i.screen_height || '—'}</td>
                        <td><span class="badge ${i.status == 1 ? 'badge-success' : 'badge-error'}">${i.status == 1 ? 'Активен' : 'Неактивен'}</span></td>
                        <td>${formatDate(i.last_active)}</td>
                        <td>${formatDate(i.created_at)}</td>
                    </tr>
                `).join('');
            }
            
            // Pagination
            const pagination = document.getElementById('pagination');
            pagination.innerHTML = `
                <div class="pagination-info">
                    Показано ${(currentPage - 1) * installs.limit + 1}–${Math.min(currentPage * installs.limit, installs.total)} из ${installs.total}
                </div>
                <div class="pagination-buttons">
                    <button class="pagination-btn" onclick="goToPage(${currentPage - 1})" ${currentPage <= 1 ? 'disabled' : ''}>← Назад</button>
                    <button class="pagination-btn active">${currentPage}</button>
                    <button class="pagination-btn" onclick="goToPage(${currentPage + 1})" ${currentPage >= installs.pages ? 'disabled' : ''}>Вперёд →</button>
                </div>
            `;
        }
        
        function getPlatformBadge(platform) {
            const map = {
                'iOS': 'info',
                'Android': 'success',
                'Windows': 'warning',
                'macOS': 'neutral',
                'Linux': 'neutral'
            };
            return map[platform] || 'neutral';
        }
        
        function formatDate(dateStr) {
            if (!dateStr) return '—';
            const date = new Date(dateStr);
            const now = new Date();
            const diff = now - date;
            
            if (diff < 60000) return 'Только что';
            if (diff < 3600000) return Math.floor(diff / 60000) + ' мин назад';
            if (diff < 86400000) return Math.floor(diff / 3600000) + ' ч назад';
            
            return date.toLocaleDateString('ru-RU', {
                day: 'numeric',
                month: 'short',
                hour: '2-digit',
                minute: '2-digit'
            });
        }
        
        function goToPage(page) {
            currentPage = page;
            loadInstalls();
        }
        
        async function openDetail(id) {
            document.getElementById('detailModal').classList.add('show');
            document.getElementById('modalBody').innerHTML = '<div class="loading"><div class="spinner"></div></div>';
            
            try {
                const res = await fetch(`/pwa-analytics/api/install/${id}`);
                if (!res.ok) throw new Error('Failed to load detail');
                const data = await res.json();
                renderDetail(data);
            } catch (err) {
                document.getElementById('modalBody').innerHTML = '<div class="empty-state">Ошибка загрузки</div>';
            }
        }
        
        function renderDetail(data) {
            document.getElementById('modalBody').innerHTML = `
                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-label">Device ID</div>
                        <div class="detail-value mono">${data.device_id}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">IP адрес</div>
                        <div class="detail-value mono">${data.ip_address}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Платформа</div>
                        <div class="detail-value">${data.platform || '—'}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Браузер</div>
                        <div class="detail-value">${data.browser || '—'} ${data.browser_version || ''}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Устройство</div>
                        <div class="detail-value">${data.device_type || '—'} / ${data.device_model || '—'}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">ОС</div>
                        <div class="detail-value">${data.os_name || '—'} ${data.os_version || ''}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Экран</div>
                        <div class="detail-value">${data.screen_width || '—'} × ${data.screen_height || '—'}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Язык / Таймзона</div>
                        <div class="detail-value">${data.language || '—'} / ${data.timezone || '—'}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Визитов</div>
                        <div class="detail-value">${data.visits_count}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Источник</div>
                        <div class="detail-value">${data.install_source || '—'}</div>
                    </div>
                    <div class="detail-item full">
                        <div class="detail-label">User Agent</div>
                        <div class="detail-value mono" style="font-size: 11px;">${data.user_agent || '—'}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Установлено</div>
                        <div class="detail-value">${new Date(data.created_at).toLocaleString('ru-RU')}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Последняя активность</div>
                        <div class="detail-value">${data.last_active ? new Date(data.last_active).toLocaleString('ru-RU') : '—'}</div>
                    </div>
                </div>
                
                ${data.activity && data.activity.length > 0 ? `
                    <div class="activity-log">
                        <div class="activity-title">История активности (последние 100)</div>
                        <div class="activity-list">
                            ${data.activity.map(a => `
                                <div class="activity-item">
                                    <div class="activity-time">${new Date(a.created_at).toLocaleString('ru-RU')}</div>
                                    <div class="activity-page">${a.page_url || '—'}</div>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                ` : ''}
            `;
        }
        
        function closeModal() {
            document.getElementById('detailModal').classList.remove('show');
        }
        
        function refreshData() {
            loadStats();
            loadInstalls();
        }
        
        async function logout() {
            await fetch('/pwa-analytics/api/logout');
            window.location.reload();
        }
        
        // Close modal on overlay click
        document.getElementById('detailModal').addEventListener('click', (e) => {
            if (e.target === e.currentTarget) closeModal();
        });
        
        // Close modal on Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeModal();
        });
    </script>
</body>
</html>

