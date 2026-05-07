<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Time In & Time Out</title>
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
<body class="min-h-screen flex items-center justify-center p-4">

    <!-- Container -->
    <div class="w-full max-w-md glass rounded-2xl shadow-2xl p-8 relative overflow-hidden transition-all duration-300" id="main-container">
        
        <!-- Loading Overlay -->
        <div id="loading" class="hidden absolute inset-0 bg-slate-900/80 z-50 flex items-center justify-center">
            <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-indigo-500"></div>
        </div>

        <!-- Alert Notification -->
        <div id="alert" class="hidden mb-4 p-4 rounded-lg text-sm font-medium transition-all"></div>

        <!-- Login View -->
        <div id="view-login" class="">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-cyan-400">Welcome Back</h1>
                <p class="text-slate-400 mt-2 text-sm">Sign in to your account</p>
            </div>
            <form id="form-login" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Email</label>
                    <input type="email" id="login-email" required class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all placeholder-slate-500" placeholder="you@example.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Password</label>
                    <input type="password" id="login-password" required class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all placeholder-slate-500" placeholder="••••••••">
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-400 hover:to-cyan-400 text-white font-semibold py-3 rounded-lg shadow-lg hover:shadow-cyan-500/25 transition-all transform hover:-translate-y-0.5">
                    Sign In
                </button>
            </form>
            <p class="text-center mt-6 text-sm text-slate-400">
                Don't have an account? <a href="#" onclick="switchView('view-register')" class="text-indigo-400 hover:text-indigo-300 font-medium">Register here</a>
            </p>
        </div>

        <!-- Register View -->
        <div id="view-register" class="hidden">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-cyan-400">Create Account</h1>
                <p class="text-slate-400 mt-2 text-sm">Join to track your time</p>
            </div>
            <form id="form-register" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Email</label>
                    <input type="email" id="reg-email" required class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all placeholder-slate-500" placeholder="you@example.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Password</label>
                    <input type="password" id="reg-password" required class="w-full bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all placeholder-slate-500" placeholder="••••••••">
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-400 hover:to-cyan-400 text-white font-semibold py-3 rounded-lg shadow-lg hover:shadow-cyan-500/25 transition-all transform hover:-translate-y-0.5">
                    Register
                </button>
            </form>
            <p class="text-center mt-6 text-sm text-slate-400">
                Already have an account? <a href="#" onclick="switchView('view-login')" class="text-indigo-400 hover:text-indigo-300 font-medium">Sign in</a>
            </p>
        </div>

        <!-- Verify View -->
        <div id="view-verify" class="hidden">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-indigo-400 to-cyan-400">Verify Email</h1>
                <p class="text-slate-400 mt-2 text-sm">We sent a 6-digit code to your email.</p>
                <p id="verify-email-display" class="text-indigo-400 font-medium mt-1 text-sm"></p>
            </div>
            <form id="form-verify" class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1">Verification Code</label>
                    <input type="text" id="verify-code" required maxlength="6" class="w-full text-center tracking-[0.5em] text-2xl bg-slate-800/50 border border-slate-700 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-all placeholder-slate-500" placeholder="000000">
                </div>
                <button type="submit" class="w-full bg-gradient-to-r from-indigo-500 to-cyan-500 hover:from-indigo-400 hover:to-cyan-400 text-white font-semibold py-3 rounded-lg shadow-lg hover:shadow-cyan-500/25 transition-all transform hover:-translate-y-0.5">
                    Verify Account
                </button>
            </form>
        </div>

    </div>

    <script>
        const API_URL = 'http://localhost:8000'; // Update for production
        let currentEmail = '';

        // Check if already logged in
        if (localStorage.getItem('token')) {
            window.location.href = 'dashboard.php';
        }

        function switchView(viewId) {
            document.getElementById('view-login').classList.add('hidden');
            document.getElementById('view-register').classList.add('hidden');
            document.getElementById('view-verify').classList.add('hidden');
            document.getElementById(viewId).classList.remove('hidden');
            hideAlert();
        }

        function showAlert(message, isError = false) {
            const alert = document.getElementById('alert');
            alert.textContent = message;
            alert.className = `mb-4 p-4 rounded-lg text-sm font-medium transition-all ${isError ? 'bg-red-500/20 text-red-200 border border-red-500/50' : 'bg-green-500/20 text-green-200 border border-green-500/50'}`;
            alert.classList.remove('hidden');
        }

        function hideAlert() {
            document.getElementById('alert').classList.add('hidden');
        }

        function toggleLoading(show) {
            const loading = document.getElementById('loading');
            if (show) loading.classList.remove('hidden');
            else loading.classList.add('hidden');
        }

        // Login Submit
        document.getElementById('form-login').addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAlert();
            toggleLoading(true);
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;

            try {
                const formData = new URLSearchParams();
                formData.append('username', email);
                formData.append('password', password);

                const res = await fetch(`${API_URL}/login`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: formData
                });
                const data = await res.json();

                if (res.ok) {
                    localStorage.setItem('token', data.access_token);
                    window.location.href = 'dashboard.php';
                } else {
                    if(data.detail.includes("verify your email")) {
                        currentEmail = email;
                        document.getElementById('verify-email-display').textContent = email;
                        switchView('view-verify');
                        showAlert(data.detail, true);
                    } else {
                        showAlert(data.detail, true);
                    }
                }
            } catch (err) {
                showAlert('Connection error. Is the backend running?', true);
            }
            toggleLoading(false);
        });

        // Register Submit
        document.getElementById('form-register').addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAlert();
            toggleLoading(true);
            const email = document.getElementById('reg-email').value;
            const password = document.getElementById('reg-password').value;

            try {
                const res = await fetch(`${API_URL}/register`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password })
                });
                const data = await res.json();

                if (res.ok) {
                    currentEmail = email;
                    document.getElementById('verify-email-display').textContent = email;
                    switchView('view-verify');
                    showAlert('Registration successful! Please check your email for the code.');
                } else {
                    showAlert(data.detail, true);
                }
            } catch (err) {
                showAlert('Connection error.', true);
            }
            toggleLoading(false);
        });

        // Verify Submit
        document.getElementById('form-verify').addEventListener('submit', async (e) => {
            e.preventDefault();
            hideAlert();
            toggleLoading(true);
            const code = document.getElementById('verify-code').value;

            try {
                const res = await fetch(`${API_URL}/verify`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email: currentEmail, code })
                });
                const data = await res.json();

                if (res.ok) {
                    showAlert('Email verified successfully! You can now login.');
                    setTimeout(() => switchView('view-login'), 2000);
                } else {
                    showAlert(data.detail, true);
                }
            } catch (err) {
                showAlert('Connection error.', true);
            }
            toggleLoading(false);
        });
    </script>
</body>
</html>
