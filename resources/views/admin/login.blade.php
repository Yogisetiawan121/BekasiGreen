<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Bekasi Green</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #0f172a; position: relative; overflow: hidden; }

        /* Animated background */
        .bg-grid { position: fixed; inset: 0; background-image:
            linear-gradient(rgba(21,128,61,.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(21,128,61,.06) 1px, transparent 1px);
            background-size: 60px 60px;
            z-index: 0;
        }
        .bg-glow-1 { position: fixed; width: 600px; height: 600px; background: radial-gradient(circle, rgba(21,128,61,.15), transparent 70%); top: -200px; right: -100px; z-index: 0; border-radius: 50%; animation: float1 8s ease-in-out infinite; }
        .bg-glow-2 { position: fixed; width: 500px; height: 500px; background: radial-gradient(circle, rgba(34,197,94,.1), transparent 70%); bottom: -150px; left: -100px; z-index: 0; border-radius: 50%; animation: float2 10s ease-in-out infinite; }
        @keyframes float1 { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(-30px, 30px); } }
        @keyframes float2 { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(30px, -20px); } }

        /* Card */
        .login-card { position: relative; z-index: 1; width: 100%; max-width: 440px; margin: 24px; }

        /* Logo area */
        .login-logo { text-align: center; margin-bottom: 40px; }
        .login-logo-icon { width: 64px; height: 64px; background: linear-gradient(135deg, #15803d, #22c55e); border-radius: 18px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 20px; box-shadow: 0 8px 32px rgba(21,128,61,.3); }
        .login-logo-icon svg { width: 32px; height: 32px; color: #fff; }
        .login-logo h1 { font-size: 28px; font-weight: 900; color: #fff; letter-spacing: -.02em; }
        .login-logo p { font-size: 15px; color: #64748b; margin-top: 6px; }

        /* Form panel */
        .login-panel { background: rgba(30,41,59,.6); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px); border: 1px solid rgba(51,65,85,.5); border-radius: 20px; padding: 40px; }

        .login-panel h2 { font-size: 22px; font-weight: 700; color: #f1f5f9; margin-bottom: 6px; }
        .login-panel .subtitle { font-size: 14px; color: #94a3b8; margin-bottom: 32px; }

        /* Alert messages */
        .alert { padding: 12px 16px; border-radius: 12px; font-size: 14px; font-weight: 500; margin-bottom: 24px; display: flex; align-items: center; gap: 10px; }
        .alert svg { width: 20px; height: 20px; flex-shrink: 0; }
        .alert-error { background: rgba(239,68,68,.12); border: 1px solid rgba(239,68,68,.25); color: #fca5a5; }
        .alert-success { background: rgba(34,197,94,.12); border: 1px solid rgba(34,197,94,.25); color: #86efac; }

        /* Form fields */
        .field { margin-bottom: 24px; }
        .field label { display: block; font-size: 13px; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: .06em; margin-bottom: 8px; }
        .field-input { position: relative; }
        .field-input svg { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); width: 20px; height: 20px; color: #475569; pointer-events: none; }
        .field-input input { width: 100%; padding: 14px 16px 14px 48px; background: rgba(15,23,42,.6); border: 1px solid #334155; border-radius: 12px; font-size: 15px; color: #f1f5f9; outline: none; transition: all .2s; font-family: 'Inter', sans-serif; }
        .field-input input::placeholder { color: #475569; }
        .field-input input:focus { border-color: #15803d; box-shadow: 0 0 0 3px rgba(21,128,61,.15); background: rgba(15,23,42,.8); }
        .field-input input.error { border-color: #ef4444; }

        .field-error { font-size: 13px; color: #fca5a5; margin-top: 8px; display: flex; align-items: center; gap: 5px; }
        .field-error svg { width: 14px; height: 14px; flex-shrink: 0; }

        /* Remember + actions */
        .field-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 32px; }
        .remember { display: flex; align-items: center; gap: 10px; cursor: pointer; }
        .remember input[type="checkbox"] { width: 18px; height: 18px; accent-color: #15803d; cursor: pointer; border-radius: 4px; }
        .remember span { font-size: 14px; color: #94a3b8; }

        /* Submit button */
        .btn-login { width: 100%; padding: 14px; background: linear-gradient(135deg, #15803d, #166534); color: #fff; border: none; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; transition: all .2s; font-family: 'Inter', sans-serif; display: flex; align-items: center; justify-content: center; gap: 10px; }
        .btn-login:hover { background: linear-gradient(135deg, #166534, #14532d); transform: translateY(-1px); box-shadow: 0 8px 24px rgba(21,128,61,.3); }
        .btn-login:active { transform: translateY(0); }
        .btn-login svg { width: 20px; height: 20px; }

        /* Footer */
        .login-footer { text-align: center; margin-top: 32px; }
        .login-footer a { font-size: 14px; color: #64748b; text-decoration: none; transition: color .15s; display: inline-flex; align-items: center; gap: 6px; }
        .login-footer a:hover { color: #22c55e; }
        .login-footer a svg { width: 16px; height: 16px; }

        /* Security badge */
        .security-badge { text-align: center; margin-top: 24px; display: flex; align-items: center; justify-content: center; gap: 8px; font-size: 12px; color: #475569; }
        .security-badge svg { width: 14px; height: 14px; color: #22c55e; }
    </style>
</head>
<body>
    <div class="bg-grid"></div>
    <div class="bg-glow-1"></div>
    <div class="bg-glow-2"></div>

    <div class="login-card">
        <!-- Logo -->
        <div class="login-logo">
            <div class="login-logo-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
            </div>
            <h1>Bekasi Green</h1>
            <p>Administration Portal</p>
        </div>

        <!-- Form Panel -->
        <div class="login-panel">
            <h2>Welcome back</h2>
            <p class="subtitle">Sign in to access the admin dashboard</p>

            {{-- Success message (e.g. after logout) --}}
            @if (session('success'))
                <div class="alert alert-success">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error message (e.g. unauthorized access attempt) --}}
            @if (session('error'))
                <div class="alert alert-error">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                <!-- Email -->
                <div class="field">
                    <label for="email">Email Address</label>
                    <div class="field-input">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@bekasigreen.co.id" class="{{ $errors->has('email') ? 'error' : '' }}" required autofocus>
                    </div>
                    @error('email')
                        <div class="field-error">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="field">
                    <label for="password">Password</label>
                    <div class="field-input">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <input type="password" id="password" name="password" placeholder="••••••••••••" class="{{ $errors->has('password') ? 'error' : '' }}" required>
                    </div>
                    @error('password')
                        <div class="field-error">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Remember me -->
                <div class="field-row">
                    <label class="remember">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Remember me</span>
                    </label>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-login">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    Sign In to Dashboard
                </button>
            </form>
        </div>

        <!-- Back to site -->
        <div class="login-footer">
            <a href="{{ route('home') }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to Bekasi Green
            </a>
        </div>

        <!-- Security badge -->
        <div class="security-badge">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            Protected by SSL encryption
        </div>
    </div>
</body>
</html>
