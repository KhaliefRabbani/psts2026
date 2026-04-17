<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SMAS PGRI CIBINONG</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Helvetica', 'Arial', sans-serif;
            background: linear-gradient(135deg, #1a1f2e 0%, #2c3e50 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-container {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 450px;
            width: 100%;
            margin: 20px;
        }

        .login-header {
            background: linear-gradient(135deg, #2c3e50 0%, #1a1f2e 100%);
            color: white;
            padding: 50px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200px;
            height: 200px;
            background: rgba(52, 152, 219, 0.1);
            border-radius: 50%;
        }

        .login-header h1 {
            font-size: 32px;
            margin-bottom: 8px;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        .login-header p {
            font-size: 15px;
            opacity: 0.85;
            position: relative;
            z-index: 1;
            letter-spacing: 0.5px;
        }

        .login-form {
            padding: 45px 30px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.3px;
        }

        .form-group input {
            width: 100%;
            padding: 13px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #fafafa;
        }

        .form-group input::placeholder {
            color: #999;
        }

        .form-group input:focus {
            outline: none;
            border-color: #2c3e50;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(44, 62, 80, 0.1);
        }

        .error-message {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 7px;
            display: block;
            font-weight: 500;
        }

        .btn-login {
            width: 100%;
            padding: 14px 15px;
            background: linear-gradient(135deg, #2c3e50 0%, #1a1f2e 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            letter-spacing: 0.5px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(44, 62, 80, 0.3);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border-left: 4px solid #e74c3c;
        }

        .alert-error div {
            margin-bottom: 5px;
        }

        .alert-error div:last-child {
            margin-bottom: 0;
        }

        .login-footer {
            text-align: center;
            padding: 20px 30px;
            background: #f8f9fa;
            font-size: 12px;
            color: #666;
            border-top: 1px solid #e0e0e0;
        }

        .divider {
            text-align: center;
            margin: 25px 0;
            font-size: 12px;
            color: #aaa;
            font-weight: 500;
        }

        .credentials-info {
            background: #f0f8ff;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            border-left: 4px solid #3498db;
            font-size: 12px;
            color: #2c3e50;
        }

        .credentials-info .label {
            font-weight: 600;
            margin-bottom: 4px;
        }

        .credentials-info .value {
            font-family: 'Courier New', monospace;
            color: #555;
            margin-bottom: 8px;
        }

        @media (max-width: 600px) {
            .login-container {
                border-radius: 0;
            }

            .login-header {
                padding: 35px 25px;
            }

            .login-header h1 {
                font-size: 26px;
            }

            .login-form {
                padding: 30px 20px;
            }

            .credentials-info {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>Sistem Nilai</h1>
            <p>SMAS PGRI CIBINONG</p>
        </div>

        <div class="login-form">
            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if (session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        placeholder="Masukkan email Anda"
                        required
                    >
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Masukkan password Anda"
                        required
                    >
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-login">Masuk</button>
            </form>

            <div class="credentials-info">
                <div class="label">📋 Akun Demo</div>
                <div class="value">📧 admin@smas-pgri-cibinong.com</div>
                <div class="value">🔐 password123</div>
            </div>

            <div class="divider">
                © 2026 SMAS PGRI CIBINONG
            </div>
        </div>

        <div class="login-footer">
            <p>Hubungi administrator jika Anda mengalami masalah login</p>
        </div>
    </div>
</body>
</html>

