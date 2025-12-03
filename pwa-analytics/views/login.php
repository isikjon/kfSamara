<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>PWA Analytics — Авторизация</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --bg: #0a0a0a;
            --surface: #141414;
            --surface-2: #1a1a1a;
            --border: #252525;
            --text: #ffffff;
            --text-secondary: #888888;
            --accent: #f5e91f;
            --error: #ff4444;
            --success: #22c55e;
        }
        
        body {
            font-family: 'SF Pro Display', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            width: 100%;
            max-width: 400px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .login-logo {
            width: 64px;
            height: 64px;
            background: var(--accent);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }
        
        .login-logo svg {
            width: 32px;
            height: 32px;
            fill: var(--bg);
        }
        
        .login-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }
        
        .login-subtitle {
            color: var(--text-secondary);
            font-size: 14px;
        }
        
        .login-form {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }
        
        .form-input {
            width: 100%;
            padding: 14px 16px;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-size: 15px;
            font-family: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(245, 233, 31, 0.1);
        }
        
        .form-input::placeholder {
            color: #555;
        }
        
        .form-error {
            display: none;
            margin-top: 16px;
            padding: 12px 16px;
            background: rgba(255, 68, 68, 0.1);
            border: 1px solid rgba(255, 68, 68, 0.2);
            border-radius: 8px;
            color: var(--error);
            font-size: 13px;
        }
        
        .form-error.show {
            display: block;
        }
        
        .form-submit {
            width: 100%;
            padding: 14px 24px;
            background: var(--accent);
            border: none;
            border-radius: 8px;
            color: var(--bg);
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: transform 0.1s, opacity 0.2s;
        }
        
        .form-submit:hover {
            opacity: 0.9;
        }
        
        .form-submit:active {
            transform: scale(0.98);
        }
        
        .form-submit:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .login-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: var(--text-secondary);
        }
        
        .loader {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid var(--bg);
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin: 0 auto;
        }
        
        .form-submit.loading .loader {
            display: inline-block;
        }
        
        .form-submit.loading span {
            display: none;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="login-logo">
                <svg viewBox="0 0 24 24">
                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                </svg>
            </div>
            <h1 class="login-title">PWA Analytics</h1>
            <p class="login-subtitle">Панель управления установками</p>
        </div>
        
        <form class="login-form" id="loginForm">
            <div class="form-group">
                <label class="form-label" for="login">Логин</label>
                <input 
                    type="text" 
                    id="login" 
                    name="login" 
                    class="form-input" 
                    placeholder="Введите логин"
                    autocomplete="username"
                    required
                >
            </div>
            
            <div class="form-group">
                <label class="form-label" for="password">Пароль</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-input" 
                    placeholder="Введите пароль"
                    autocomplete="current-password"
                    required
                >
            </div>
            
            <div class="form-error" id="formError"></div>
            
            <button type="submit" class="form-submit" id="submitBtn">
                <span>Войти</span>
                <div class="loader"></div>
            </button>
        </form>
        
        <div class="login-footer">
            KF Samara &copy; <?= date('Y') ?>
        </div>
    </div>
    
    <script>
        const form = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');
        const errorEl = document.getElementById('formError');
        
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const login = document.getElementById('login').value.trim();
            const password = document.getElementById('password').value;
            
            if (!login || !password) {
                showError('Заполните все поля');
                return;
            }
            
            submitBtn.classList.add('loading');
            submitBtn.disabled = true;
            errorEl.classList.remove('show');
            
            try {
                const res = await fetch('/pwa-analytics/api/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ login, password })
                });
                
                const data = await res.json();
                
                if (res.ok && data.success) {
                    window.location.reload();
                } else {
                    showError(data.error || 'Ошибка авторизации');
                }
            } catch (err) {
                showError('Ошибка соединения');
            } finally {
                submitBtn.classList.remove('loading');
                submitBtn.disabled = false;
            }
        });
        
        function showError(msg) {
            errorEl.textContent = msg;
            errorEl.classList.add('show');
        }
    </script>
</body>
</html>

