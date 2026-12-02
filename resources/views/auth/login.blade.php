{{-- File: resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Perpustakaan Digital Kampus</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; background: #f1f5f9; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        
        .login-box { background: #fff; padding: 32px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,.1); width: 100%; max-width: 360px; box-sizing: border-box; }
        
        .login-box h1 { font-size: 22px; margin-top: 0; margin-bottom: 24px; text-align: center; color: #1e293b; }
        
        label { display: block; margin-top: 16px; margin-bottom: 6px; font-weight: 600; font-size: 14px; color: #334155; }
        
        input[type="email"], input[type="password"] { width: 100%; padding: 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; font-size: 14px; transition: border-color 0.2s; }
        
        input[type="email"]:focus, input[type="password"]:focus { border-color: #2563eb; outline: none; }
        
        .error { color: #b91c1c; font-size: 13px; margin-top: 6px; }
        
        .alert-success { background: #d1fae5; color: #065f46; padding: 10px 14px; border-radius: 4px; margin-bottom: 16px; font-size: 14px; }
        
        /* Perbaikan Layout Checkbox */
        .checkbox-row { display: flex; align-items: center; margin-top: 16px; margin-bottom: 24px; }
        
        .checkbox-container { display: flex; align-items: center; gap: 8px; }
        
        /* Memaksa checkbox jadi lebih kecil dan rapi */
        .checkbox-container input[type="checkbox"] { margin: 0; width: 16px; height: 16px; cursor: pointer; }
        
        .checkbox-row label { display: inline; margin: 0; font-weight: normal; font-size: 14px; color: #475569; cursor: pointer; }
        
        .btn { margin-top: 8px; width: 100%; padding: 12px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 15px; font-weight: 600; transition: background 0.2s; }
        
        .btn:hover { background: #1d4ed8; }
    </style>
</head>
<body>
    <div class="login-box">
        <h1>📚 Login Perpustakaan</h1>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" autofocus>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password">Password</label>
            <input type="password" name="password" id="password">
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="checkbox-row">
                <div class="checkbox-container">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">Ingat saya</label>
                </div>
            </div>

            <button type="submit" class="btn">Login</button>
        </form>
    </div>
</body>
</html>