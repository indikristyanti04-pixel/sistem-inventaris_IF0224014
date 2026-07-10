<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - Sistem Inventaris</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
        }
        .register-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 35px 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 450px;
            width: 100%;
            backdrop-filter: blur(10px);
            animation: slideUp 0.6s ease-out;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .register-header {
            text-align: center;
            margin-bottom: 25px;
        }
        .register-header .icon {
            font-size: 40px;
            color: #667eea;
            background: rgba(102, 126, 234, 0.15);
            width: 75px;
            height: 75px;
            line-height: 75px;
            border-radius: 50%;
            display: inline-block;
            margin-bottom: 12px;
        }
        .register-header h3 {
            color: #333;
            font-weight: 700;
            margin-bottom: 3px;
        }
        .register-header p {
            color: #888;
            font-size: 14px;
            margin: 0;
        }
        .form-control {
            border-radius: 10px;
            padding: 11px 15px;
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            font-size: 16px;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
        }
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            color: white;
        }
        .form-label {
            font-weight: 600;
            color: #555;
            font-size: 13px;
            margin-bottom: 3px;
        }
        .input-group-text {
            border-radius: 10px 0 0 10px;
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-right: none;
        }
        .input-group .form-control {
            border-radius: 0 10px 10px 0;
            border-left: none;
        }
        .input-group .form-control:focus {
            border-left: none;
        }
        .input-group {
            margin-bottom: 15px;
        }
        .login-link {
            text-align: center;
            margin-top: 18px;
            color: #888;
            font-size: 14px;
        }
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .alert-custom {
            border-radius: 10px;
            padding: 10px 15px;
            font-size: 13px;
            border: none;
        }
        .small-text {
            font-size: 12px;
            color: #888;
        }
        .password-toggle {
            border-radius: 0 10px 10px 0;
            border: 2px solid #e9ecef;
            border-left: none;
        }
        @media (max-width: 480px) {
            .register-container { padding: 25px 20px; }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-header">
            <div class="icon"><i class="fas fa-user-plus"></i></div>
            <h3>Buat Akun</h3>
            <p>Daftar untuk mengakses sistem</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger alert-custom mb-3">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-user text-muted"></i></span>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required>
            </div>
            @error('name')
                <small class="text-danger mt-1 d-block" style="font-size: 12px;">{{ $message }}</small>
            @enderror

            <!-- Email -->
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       name="email" placeholder="Email Address" value="{{ old('email') }}" required>
            </div>
            @error('email')
                <small class="text-danger mt-1 d-block" style="font-size: 12px;">{{ $message }}</small>
            @enderror

            <!-- Password -->
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                       name="password" placeholder="Password" required>
                <button class="btn btn-outline-secondary password-toggle" type="button" id="togglePassword">
                    <i class="fas fa-eye" id="eyeIcon"></i>
                </button>
            </div>
            @error('password')
                <small class="text-danger mt-1 d-block" style="font-size: 12px;">{{ $message }}</small>
            @enderror

            <!-- Confirm Password -->
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-check-circle text-muted"></i></span>
                <input type="password" class="form-control" name="password_confirmation" 
                       placeholder="Konfirmasi Password" required>
            </div>

            <button type="submit" class="btn-register mt-2">
                <i class="fas fa-user-plus me-2"></i> Daftar
            </button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="{{ route('login') }}">Login Sekarang</a>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.querySelector('input[name="password"]');
            const eyeIcon = document.getElementById('eyeIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        });
    </script>
</body>
</html>