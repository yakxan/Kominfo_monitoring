<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Logs - NetMon</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        /* Header */
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .header h1 {
            font-size: 24px;
        }
        
        .header p {
            opacity: 0.9;
            margin-top: 5px;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.2s;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #666;
            font-size: 14px;
        }
        
        .stat-info .stat-number { color: #2196F3; }
        .stat-warning .stat-number { color: #FF9800; }
        .stat-error .stat-number { color: #f44336; }
        .stat-success .stat-number { color: #4CAF50; }
        
        /* Filter Bar */
        .filter-bar {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        
        .filter-form select, .filter-form input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .filter-form button {
            padding: 8px 16px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.2s;
        }
        
        .filter-form button:hover {
            background: #5a67d8;
        }
        
        .btn-danger {
            background: #f44336 !important;
        }
        
        .btn-danger:hover {
            background: #da190b !important;
        }
        
        .btn-success {
            background: #4CAF50 !important;
        }
        
        /* Table */
        .table-container {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #4CAF50;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
        }
        
        tr:hover {
            background: #f9f9f9;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
        }
        
        .badge-info { background: #2196F3; color: white; }
        .badge-warning { background: #FF9800; color: white; }
        .badge-error { background: #f44336; color: white; }
        .badge-success { background: #4CAF50; color: white; }
        
        .log-info { border-left: 3px solid #2196F3; }
        .log-warning { border-left: 3px solid #FF9800; }
        .log-error { border-left: 3px solid #f44336; }
        .log-success { border-left: 3px solid #4CAF50; }
        
        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 20px;
            padding: 20px;
        }
        
        .pagination button {
            padding: 8px 12px;
            border: 1px solid #ddd;
            background: white;
            cursor: pointer;
            border-radius: 5px;
            transition: all 0.2s;
        }
        
        .pagination button:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        
        .pagination button.active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
        }
        
        .modal-content {
            background: white;
            margin: 50px auto;
            padding: 20px;
            width: 600px;
            max-width: 90%;
            border-radius: 10px;
            max-height: 80%;
            overflow-y: auto;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .close {
            cursor: pointer;
            font-size: 24px;
            color: #999;
        }
        
        .close:hover {
            color: #333;
        }
        
        /* Loading */
        .loading {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .filter-form {
                flex-direction: column;
            }
            
            .filter-form select, .filter-form input, .filter-form button {
                width: 100%;
            }
            
            table {
                font-size: 12px;
            }
            
            th, td {
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📋 System Monitoring Logs</h1>
            <p>Catatan aktivitas dan event sistem NetMon</p>
        </div>
        
        <!-- Statistics Cards -->
        <div class="stats-grid" id="statsContainer">
            <div class="stat-card">
                <div class="stat-number">-</div>
                <div class="stat-label">Total Logs</div>
            </div>
        </div>
        
        <!-- Filter Bar -->
        <div class="filter-bar">
            <form class="filter-form" id="filterForm">
                <select name="log_type" id="logType">
                    <option value="">Semua Tipe</option>
                    <option value="info">📘 Info</option>
                    <option value="warning">⚠️ Warning</option>
                    <option value="error">❌ Error</option>
                    <option value="success">✅ Success</option>
                </select>
                
                <input type="date" name="date_from" id="dateFrom" placeholder="Dari Tanggal">
                <input type="date" name="date_to" id="dateTo" placeholder="Sampai Tanggal">
                <input type="text" name="category" id="category" placeholder="Cari Kategori..." style="min-width: 150px;">
                
                <button type="submit">🔍 Filter</button>
                <button type="button" onclick="resetFilter()">🔄 Reset</button>
                <button type="button" onclick="exportLogs()">📥 Export CSV</button>
                <button type="button" onclick="deleteOldLogs()" class="btn-danger">🗑️ Hapus Log Lama</button>
                <button type="button" onclick="refreshData()" class="btn-success">🔄 Refresh</button>
            </form>
        </div>
        
        <!-- Table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tipe</th>
                        <th>Kategori</th>
                        <th>Pesan</th>
                        <th>IP</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="logsBody">
                    <tr>
                        <td colspan="7" class="loading">Loading data...</td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="pagination" id="pagination"></div>
    </div>
    
    <!-- Modal Detail -->
    <div id="detailModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>📄 Detail Log</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div id="modalBody">
                <p>Loading...</p>
            </div>
        </div>
    </div>
    
    <script>
        let currentPage = 0;
        let currentFilters = {};
        
        // Load logs
        function loadLogs(page = 0, filters = {}) {
            currentPage = page;
            currentFilters = filters;
            
            const params = new URLSearchParams({
                action: 'get_logs',
                page: page,
                limit: 50,
                ...filters
            });
            
            document.getElementById('logsBody').innerHTML = '<tr><td colspan="7" class="loading">Loading...</td></tr>';
            
            fetch(`log_api.php?${params}`)
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        renderLogsTable(data.data);
                        renderPagination(data.page, data.total_pages);
                    } else {
                        document.getElementById('logsBody').innerHTML = '<tr><td colspan="7" style="text-align:center;">Gagal memuat data</td></tr>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('logsBody').innerHTML = '<tr><td colspan="7" style="text-align:center;">Error memuat data</td></tr>';
                });
        }
        
        // Render table
        function renderLogsTable(logs) {
            const tbody = document.getElementById('logsBody');
            if(!logs || logs.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;">📭 Tidak ada data log</td></tr>';
                return;
            }
            
            tbody.innerHTML = logs.map(log => `
                <tr class="log-${log.log_type}">
                    <td>${log.id}</td>
                    <td><span class="badge badge-${log.log_type}">${getBadgeIcon(log.log_type)} ${log.log_type}</span></td>
                    <td>${escapeHtml(log.event_category)}</td>
                    <td>${escapeHtml(log.event_message.substring(0, 80))}${log.event_message.length > 80 ? '...' : ''}</td>
                    <td>${log.ip_address || '-'}</td>
                    <td>${formatDate(log.created_at)}</td>
                    <td>
                        <button onclick="viewDetail(${log.id})" style="padding:4px 8px;margin-right:5px;">👁️ Detail</button>
                    </td>
                </tr>
            `).join('');
        }
        
        function getBadgeIcon(type) {
            switch(type) {
                case 'info': return '📘';
                case 'warning': return '⚠️';
                case 'error': return '❌';
                case 'success': return '✅';
                default: return '📝';
            }
        }
        
        // Render pagination
        function renderPagination(currentPage, totalPages) {
            const paginationDiv = document.getElementById('pagination');
            if(totalPages <= 1) {
                paginationDiv.innerHTML = '';
                return;
            }
            
            let html = '';
            html += `<button onclick="loadLogs(0, currentFilters)" ${currentPage === 0 ? 'disabled' : ''}>« First</button>`;
            html += `<button onclick="loadLogs(${currentPage - 1}, currentFilters)" ${currentPage === 0 ? 'disabled' : ''}>‹ Prev</button>`;
            
            // Show page numbers
            let startPage = Math.max(0, currentPage - 2);
            let endPage = Math.min(totalPages - 1, currentPage + 2);
            
            for(let i = startPage; i <= endPage; i++) {
                html += `<button onclick="loadLogs(${i}, currentFilters)" class="${i === currentPage ? 'active' : ''}">${i + 1}</button>`;
            }
            
            html += `<button onclick="loadLogs(${currentPage + 1}, currentFilters)" ${currentPage >= totalPages - 1 ? 'disabled' : ''}>Next ›</button>`;
            html += `<button onclick="loadLogs(${totalPages - 1}, currentFilters)" ${currentPage >= totalPages - 1 ? 'disabled' : ''}>Last »</button>`;
            
            paginationDiv.innerHTML = html;
        }
        
        // Load statistics
        function loadStatistics() {
            fetch('log_api.php?action=get_stats')
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        const stats = data.stats;
                        const html = `
                            <div class="stat-card stat-info">
                                <div class="stat-number">${stats.by_type?.info || 0}</div>
                                <div class="stat-label">📘 Info</div>
                            </div>
                            <div class="stat-card stat-warning">
                                <div class="stat-number">${stats.by_type?.warning || 0}</div>
                                <div class="stat-label">⚠️ Warning</div>
                            </div>
                            <div class="stat-card stat-error">
                                <div class="stat-number">${stats.by_type?.error || 0}</div>
                                <div class="stat-label">❌ Error</div>
                            </div>
                            <div class="stat-card stat-success">
                                <div class="stat-number">${stats.by_type?.success || 0}</div>
                                <div class="stat-label">✅ Success</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number">${stats.total || 0}</div>
                                <div class="stat-label">📊 Total Logs</div>
                            </div>
                        `;
                        document.getElementById('statsContainer').innerHTML = html;
                    }
                })
                .catch(error => console.error('Error loading stats:', error));
        }
        
        // View detail
        function viewDetail(logId) {
            fetch(`log_api.php?action=get_detail&id=${logId}`)
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        const log = data.log;
                        const modalBody = `
                            <p><strong>ID:</strong> ${log.id}</p>
                            <p><strong>Tipe:</strong> <span class="badge badge-${log.log_type}">${log.log_type}</span></p>
                            <p><strong>Kategori:</strong> ${escapeHtml(log.event_category)}</p>
                            <p><strong>Pesan:</strong></p>
                            <p style="background:#f5f5f5;padding:10px;border-radius:5px;">${escapeHtml(log.event_message)}</p>
                            <p><strong>IP Address:</strong> ${log.ip_address || '-'}</p>
                            <p><strong>User Agent:</strong> ${log.user_agent || '-'}</p>
                            <p><strong>User ID:</strong> ${log.user_id || '-'}</p>
                            <p><strong>Waktu:</strong> ${formatDate(log.created_at)}</p>
                            ${log.additional_data ? `<p><strong>Data Tambahan:</strong></p><pre style="background:#f5f5f5;padding:10px;border-radius:5px;overflow-x:auto;">${JSON.stringify(log.additional_data, null, 2)}</pre>` : ''}
                        `;
                        document.getElementById('modalBody').innerHTML = modalBody;
                        document.getElementById('detailModal').style.display = 'block';
                    }
                });
        }
        
        // Delete old logs
        function deleteOldLogs() {
            if(confirm('⚠️ Hapus semua log yang lebih dari 30 hari? Tindakan ini tidak dapat dibatalkan!')) {
                fetch('log_api.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                    body: 'action=delete_old&days=30'
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        alert(`✅ ${data.deleted} log berhasil dihapus`);
                        refreshData();
                    }
                });
            }
        }
        
        // Export logs
        function exportLogs() {
            const params = new URLSearchParams({
                action: 'export',
                log_type: document.getElementById('logType').value,
                date_from: document.getElementById('dateFrom').value,
                date_to: document.getElementById('dateTo').value
            });
            window.location.href = `log_api.php?${params}`;
        }
        
        // Reset filter
        function resetFilter() {
            document.getElementById('filterForm').reset();
            loadLogs(0, {});
            loadStatistics();
        }
        
        // Refresh data
        function refreshData() {
            loadLogs(currentPage, currentFilters);
            loadStatistics();
        }
        
        // Close modal
        function closeModal() {
            document.getElementById('detailModal').style.display = 'none';
        }
        
        // Format date
        function formatDate(dateString) {
            if(!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleString('id-ID', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }
        
        // Escape HTML
        function escapeHtml(text) {
            if(!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        // Filter form submit
        document.getElementById('filterForm').addEventListener('submit', (e) => {
            e.preventDefault();
            const filters = {
                log_type: document.getElementById('logType').value,
                date_from: document.getElementById('dateFrom').value,
                date_to: document.getElementById('dateTo').value,
                category: document.getElementById('category').value
            };
            // Remove empty filters
            Object.keys(filters).forEach(key => !filters[key] && delete filters[key]);
            loadLogs(0, filters);
        });
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('detailModal');
            if(event.target === modal) {
                closeModal();
            }
        }
        
        // Initial load
        loadLogs(0, {});
        loadStatistics();
        
        // Auto refresh every 30 seconds
        setInterval(() => {
            if(document.hasFocus()) {
                loadStatistics();
                loadLogs(currentPage, currentFilters);
            }
        }, 30000);
    </script>
</body>
</html>