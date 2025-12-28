<?php
session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: index.php');
    exit;
}

// Proses login
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Kredensial default
    $valid_username = 'admin';
    $valid_password = 'admin123';
    
    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['login_time'] = time();
        header('Location: index.php');
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Manajemen Santri</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #047857 0%, #059669 40%, #10b981 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        /* Animated Background */
        .animated-bg {
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 0;
        }
        
        .bubble {
            position: absolute;
            bottom: -100px;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: rise 10s infinite ease-in;
        }
        
        .bubble:nth-child(1) {
            width: 60px;
            height: 60px;
            left: 10%;
            animation-duration: 8s;
        }
        
        .bubble:nth-child(2) {
            width: 50px;
            height: 50px;
            left: 30%;
            animation-duration: 10s;
            animation-delay: 1s;
        }
        
        .bubble:nth-child(3) {
            width: 70px;
            height: 70px;
            left: 50%;
            animation-duration: 12s;
            animation-delay: 2s;
        }
        
        .bubble:nth-child(4) {
            width: 55px;
            height: 55px;
            left: 70%;
            animation-duration: 9s;
            animation-delay: 3s;
        }
        
        .bubble:nth-child(5) {
            width: 65px;
            height: 65px;
            left: 90%;
            animation-duration: 11s;
            animation-delay: 4s;
        }
        
        @keyframes rise {
            0% {
                bottom: -100px;
                transform: translateX(0);
                opacity: 0.5;
            }
            50% {
                transform: translateX(100px);
                opacity: 0.8;
            }
            100% {
                bottom: 1080px;
                transform: translateX(-200px);
                opacity: 0;
            }
        }
        
        /* Login Container */
        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 360px;
            padding: 15px;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            padding: 28px 26px;
            box-shadow: 0 15px 50px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(20px);
            animation: slideUp 0.6s ease;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Logo Section */
        .logo-section {
            text-align: center;
            margin-bottom: 22px;
        }
        
        .logo-icon {
            width: 55px;
            height: 55px;
            background: linear-gradient(135deg, #047857, #059669);
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
            margin-bottom: 10px;
            box-shadow: 0 6px 20px rgba(4, 120, 87, 0.35);
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-8px);
            }
        }
        
        .logo-section h1 {
            font-size: 18px;
            background: linear-gradient(135deg, #047857, #059669);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            margin-bottom: 3px;
            letter-spacing: -0.3px;
        }
        
        .logo-section p {
            color: #6b7280;
            font-size: 11px;
            font-weight: 500;
        }
        
        /* Form */
        .login-form {
            margin-top: 18px;
        }
        
        .form-group {
            margin-bottom: 14px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 11px;
            color: #374151;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 13px;
        }
        
        .form-control {
            width: 100%;
            padding: 10px 12px 10px 36px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 12px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
            font-weight: 500;
            color: #374151;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #059669;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
        }
        
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            font-size: 13px;
            transition: color 0.3s;
        }
        
        .password-toggle:hover {
            color: #059669;
        }
        
        /* Error Alert */
        .error-alert {
            background: #fee2e2;
            border: 2px solid #fecaca;
            color: #dc2626;
            padding: 8px 12px;
            border-radius: 8px;
            margin-bottom: 14px;
            font-size: 11px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 7px;
            animation: shake 0.5s;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-8px); }
            75% { transform: translateX(8px); }
        }
        
        /* Remember Me */
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            color: #6b7280;
            font-weight: 500;
        }
        
        .remember-me input[type="checkbox"] {
            width: 14px;
            height: 14px;
            cursor: pointer;
            accent-color: #059669;
        }
        
        .forgot-password {
            font-size: 11px;
            color: #059669;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }
        
        .forgot-password:hover {
            color: #047857;
        }
        
        /* Login Button */
        .btn-login {
            width: 100%;
            padding: 10px;
            background: linear-gradient(135deg, #047857, #059669);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            box-shadow: 0 4px 15px rgba(4, 120, 87, 0.3);
            letter-spacing: 0.2px;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(4, 120, 87, 0.4);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        /* Footer */
        .login-footer {
            text-align: center;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 2px solid #e5e7eb;
        }
        
        .login-footer p {
            color: #6b7280;
            font-size: 9px;
            font-weight: 500;
        }
        
        .login-footer .demo-info {
            margin-top: 10px;
            padding: 8px;
            background: #f0fdf4;
            border-radius: 8px;
            border: 2px solid #d1fae5;
        }
        
        .login-footer .demo-info strong {
            color: #047857;
            display: block;
            margin-bottom: 3px;
            font-size: 10px;
        }
        
        .login-footer .demo-info span {
            color: #059669;
            font-weight: 600;
            font-size: 10px;
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .login-card {
                padding: 22px 20px;
            }
            
            .logo-section h1 {
                font-size: 16px;
            }
            
            .logo-icon {
                width: 48px;
                height: 48px;
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="animated-bg">
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
        <div class="bubble"></div>
    </div>

    <!-- Login Container -->
    <div class="login-container">
        <div class="login-card">
            <!-- Logo Section -->
            <div class="logo-section">
                <div class="logo-icon">
                    <i class="fas fa-mosque"></i>
                </div>
                <h1>PonPes Darul Umam</h1>
                <p>Sistem Manajemen Data Santri</p>
            </div>

            <!-- Error Alert -->
            <?php if ($error): ?>
                <div class="error-alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo $error; ?></span>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" class="login-form">
                <div class="form-group">
                    <label>
                        <i class="fas fa-user"></i>
                        Username
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input 
                            type="text" 
                            name="username" 
                            class="form-control" 
                            placeholder="Masukkan username"
                            required
                            autofocus
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label>
                        <i class="fas fa-lock"></i>
                        Password
                    </label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input 
                            type="password" 
                            name="password" 
                            id="password"
                            class="form-control" 
                            placeholder="Masukkan password"
                            required
                        >
                        <button type="button" class="password-toggle" onclick="togglePassword()">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="remember-forgot">
                    <label class="remember-me">
                        <input type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>
                    <a href="#" class="forgot-password">Lupa password?</a>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Login Sekarang</span>
                </button>
            </form>

            <!-- Footer -->
            <div class="login-footer">
                <div class="demo-info">
                    <strong><i class="fas fa-info-circle"></i> Info Login Demo</strong>
                    <span>Username: admin | Password: admin123</span>
                </div>
                <p style="margin-top: 10px;">© 2024 Pondok Pesantren Modern. All rights reserved.</p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Auto-hide error after 5 seconds
        setTimeout(() => {
            const errorAlert = document.querySelector('.error-alert');
            if (errorAlert) {
                errorAlert.style.animation = 'fadeOut 0.5s';
                setTimeout(() => errorAlert.remove(), 500);
            }
        }, 5000);
    </script>
</body>
</html>