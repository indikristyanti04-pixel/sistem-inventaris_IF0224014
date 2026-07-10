<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Sistem Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            background: #ffffff;
            border-radius: 20px;
            padding: 35px 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 400px;
            width: 100%;
        }
        .login-header {
            text-align: center;
            margin-bottom: 25px;
        }
        .login-header .icon {
            font-size: 45px;
            color: #667eea;
            background: rgba(102,126,234,0.12);
            width: 75px;
            height: 75px;
            line-height: 75px;
            border-radius: 50%;
            display: inline-block;
            margin-bottom: 10px;
        }
        .login-header h3 {
            font-weight: 700;
            color: #333;
            margin: 0;
        }
        .login-header p {
            color: #888;
            font-size: 14px;
            margin: 0;
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            color: white;
            width: 100%;
            transition: all 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102,126,234,0.4);
            color: white;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102,126,234,0.25);
        }
        .alert-custom {
            border-radius: 10px;
            padding: 10px 15px;
            font-size: 14px;
        }
        .demo-account {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            margin-top: 20px;
            border: 1px solid #e9ecef;
        }
        .demo-item {
            text-align: center;
            padding: 5px 0;
        }
        .demo-item .role-icon {
            font-size: 18px;
        }
        .demo-item .role-name {
            font-weight: 600;
            font-size: 14px;
        }
        .demo-item .role-email {
            font-size: 11px;
            color: #888;
            word-break: break-all;
        }
        .demo-password {
            text-align: center;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed #dee2e6;
            font-size: 13px;
            color: #666;
        }
        .register-link {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }
        .register-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
        .forgot-link {
            text-align: right;
            margin-top: 5px;
        }
        .forgot-link a {
            color: #888;
            font-size: 13px;
            text-decoration: none;
        }
        .forgot-link a:hover {
            color: #667eea;
            text-decoration: underline;
        }
        .form-check-label {
            font-size: 14px;
            color: #555;
        }
        .badge-role {
            font-size: 12px;
            padding: 4px 10px;
        }
        .row-space {
            margin-top: 5px;
        }
        .col-space {
            padding: 0 5px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- HEADER -->
        <div class="login-header">
            <div class="icon"><i class="fas fa-box"></i></div>
            <h3>Sistem Inventaris</h3>
            <p>Silakan login untuk melanjutkan</p>
        </div>

        <!-- ERROR -->
        @if ($errors->any())
            <div class="alert alert-danger alert-custom">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <!-- FORM -->
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <input type="email" class="form-control" name="email" placeholder="Email Address" required autofocus>
            </div>
            <div class="mb-3">
                <input type="password" class="form-control" name="password" placeholder="Password" required>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-2 mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat Saya</label>
                </div>
                <div class="forgot-link">
                    <a href="{{ route('password.request') }}">Lupa Password?</a>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt me-2"></i> Login
            </button>
        </form>

        <!-- REGISTER -->
        <div class="register-link">
            Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
        </div>

        <!-- DEMO ACCOUNT -->
        <div class="demo-account">
            <div class="row text-center">
                <!-- Admin -->
                <div class="col-4 demo-item">
                    <div class="badge-cover">
                        <span class="badge bg-danger badge-role">👑 Admin</span>
                        <div class="role-email">admin@inventaris.com</div>
                    </div>
                </div>
                <!-- Petugas -->
                <div class="col-4 demo-item">
                    <div class="badge-cover">
                        <span class="badge bg-info badge-role text-white">📋 Petugas</span>
                        <div class="role-email">petugas@inventaris.com</div>
                    </div>
                </div>
                <!-- Pembeli -->
                <div class="col-4 demo-item">
                    <div class="badge-cover">
                        <span class="badge bg-success badge-role">🛒 Pembeli</span>
                        <div class="role-email">pembeli@inventaris.com</div>
                    </div>
                </div>
            </div>
            <div class="demo-password">
                🔑 Password: <strong>password</strong>
            </div>
        </div>
    </div>
</body>
</html>