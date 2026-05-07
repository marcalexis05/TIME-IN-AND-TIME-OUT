<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Time In & Out</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0f172a;
            color: #f8fafc;
        }
        .glass {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .hidden { display: none !important; }
    </style>
</head>
<body class="min-h-screen p-4 md:p-8">

    <nav class="w-full max-w-5xl mx-auto glass rounded-xl p-4 mb-8 flex justify-between items-center shadow-lg">
        <h1 class="text-xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-cyan-400">TimeTracker</h1>
        <button onclick="logout()" class="text-sm font-medium text-slate-300 hover:text-white transition-colors bg-slate-800/50 hover:bg-slate-700 px-4 py-2 rounded-lg border border-slate-600">
            Logout
        </button>
    </nav>

    <div class="w-full max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Controls Column -->
        <div class="glass rounded-2xl p-6 shadow-xl h-fit">
            <h2 class="text-lg font-semibold mb-6">Actions</h2>
            
            <div id="alert" class="hidden mb-4 p-3 rounded-lg text-sm font-medium transition-all"></div>

            <div class="space-y-4">
                <button onclick="timeIn()" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-400 hover:to-emerald-400 text-white font-semibold py-4 rounded-xl shadow-lg hover:shadow-green-500/25 transition-all transform hover:-translate-y-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    Time In
                </button>
                <button onclick="timeOut()" class="w-full flex items-center justify-center gap-2 bg-gradient-to-r from-orange-500 to-red-500 hover:from-orange-400 hover:to-red-400 text-white font-semibold py-4 rounded-xl shadow-lg hover:shadow-orange-500/25 transition-all transform hover:-translate-y-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Time Out
                </button>
            </div>
        </div>

        <!-- Logs Column -->
        <div class="md:col-span-2 glass rounded-2xl p-6 shadow-xl">
            <h2 class="text-lg font-semibold mb-6">Your Logs</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="text-xs text-slate-400 uppercase bg-slate-800/50">
                        <tr>
                            <th scope="col" class="px-6 py-3 rounded-tl-lg">Date</th>
                            <th scope="col" class="px-6 py-3">Time In</th>
                            <th scope="col" class="px-6 py-3 rounded-tr-lg">Time Out</th>
                        </tr>
                    </thead>
                    <tbody id="logs-body">
                        <!-- Logs will be inserted here -->
                    </tbody>
                </table>
            </div>
            <div id="loading" class="py-8 text-center text-slate-500">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-indigo-500 mb-2"></div>
                <p>Loading logs...</p>
            </div>
            <div id="empty-state" class="hidden py-8 text-center text-slate-500">
                <p>No time logs found.</p>
            </div>
        </div>
    </div>

    <script>
        const API_URL = 'http://localhost:8000';
        const token = localStorage.getItem('token');

        if (!token) {
            window.location.href = 'index.php';
        }

        function logout() {
            localStorage.removeItem('token');
            window.location.href = 'index.php';
        }

        function showAlert(message, isError = false) {
            const alert = document.getElementById('alert');
            alert.textContent = message;
            alert.className = `mb-4 p-3 rounded-lg text-sm font-medium transition-all ${isError ? 'bg-red-500/20 text-red-200 border border-red-500/50' : 'bg-green-500/20 text-green-200 border border-green-500/50'}`;
            alert.classList.remove('hidden');
            setTimeout(() => alert.classList.add('hidden'), 5000);
        }

        function formatTime(dateString) {
            if (!dateString) return '-';
            const d = new Date(dateString);
            return d.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }

        function formatDate(dateString) {
            if (!dateString) return '-';
            const d = new Date(dateString);
            return d.toLocaleDateString([], { weekday: 'short', month: 'short', day: 'numeric' });
        }

        async function fetchLogs() {
            document.getElementById('loading').classList.remove('hidden');
            document.getElementById('empty-state').classList.add('hidden');
            const tbody = document.getElementById('logs-body');
            tbody.innerHTML = '';

            try {
                const res = await fetch(`${API_URL}/logs`, {
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                
                if (res.status === 401) logout();
                
                const data = await res.json();
                
                if (data.length === 0) {
                    document.getElementById('empty-state').classList.remove('hidden');
                } else {
                    data.forEach(log => {
                        const tr = document.createElement('tr');
                        tr.className = 'border-b border-slate-700/50 hover:bg-slate-800/25 transition-colors';
                        tr.innerHTML = `
                            <td class="px-6 py-4 font-medium">${formatDate(log.time_in)}</td>
                            <td class="px-6 py-4 text-emerald-400">${formatTime(log.time_in)}</td>
                            <td class="px-6 py-4 text-orange-400">${formatTime(log.time_out)}</td>
                        `;
                        tbody.appendChild(tr);
                    });
                }
            } catch (err) {
                console.error(err);
                showAlert('Failed to load logs', true);
            } finally {
                document.getElementById('loading').classList.add('hidden');
            }
        }

        async function timeIn() {
            try {
                const res = await fetch(`${API_URL}/time-in`, {
                    method: 'POST',
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                const data = await res.json();
                
                if (res.ok) {
                    showAlert('Successfully timed in!');
                    fetchLogs();
                } else {
                    showAlert(data.detail, true);
                }
            } catch (err) {
                showAlert('Connection error', true);
            }
        }

        async function timeOut() {
            try {
                const res = await fetch(`${API_URL}/time-out`, {
                    method: 'POST',
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                const data = await res.json();
                
                if (res.ok) {
                    showAlert('Successfully timed out!');
                    fetchLogs();
                } else {
                    showAlert(data.detail, true);
                }
            } catch (err) {
                showAlert('Connection error', true);
            }
        }

        // Initial load
        fetchLogs();
    </script>
</body>
</html>
