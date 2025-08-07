<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login - AI Marketing Suite</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #2563eb;
            --secondary: #3b82f6;
            --background: #f8fafc;
            --surface: #ffffff;
            --text: #1e293b;
            --accent: rgba(37, 99, 235, 0.1);
        }

        body {
            background: linear-gradient(135deg, var(--background), #eef2ff);
            min-height: 100vh;
            perspective: 1000px;
        }

        .login-container {
            transform-style: preserve-3d;
            animation: containerFloat 0.6s ease-out;
        }

        @keyframes containerFloat {
            from { opacity: 0; transform: translateY(20px) rotateX(-10deg); }
            to { opacity: 1; transform: translateY(0) rotateX(0); }
        }

        .card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transform-style: preserve-3d;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px) rotateX(2deg);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .login-image {
            transform-style: preserve-3d;
            transition: transform 0.3s ease;
        }

        .login-image:hover {
            transform: translateZ(20px);
        }

        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 16px !important;
            padding: 12px 20px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--surface);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--accent);
            transform: translateZ(10px);
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
            transform-style: preserve-3d;
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text);
            z-index: 10;
            transition: all 0.3s ease;
        }

        .form-control:focus + .input-icon {
            color: var(--primary);
            transform: translateY(-50%) translateZ(20px);
        }

        .btn-login {
            background: var(--primary);
            border: none;
            border-radius: 16px !important;
            padding: 12px 30px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            transform-style: preserve-3d;
        }

        .btn-login:hover {
            background: var(--secondary);
            transform: translateY(-2px) translateZ(20px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
        }

        .back-button {
            position: fixed;
            top: 20px;
            left: 20px;
            background: var(--surface);
            color: var(--text);
            padding: 10px 20px;
            border-radius: 12px;
            text-decoration: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 1000;
        }

        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            color: var(--primary);
        }

        .register-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .register-link:hover {
            color: var(--secondary);
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .card {
                margin: 1rem;
            }
        }

        .forgot-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .forgot-link:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        .form-check-input {
            cursor: pointer;
            border-color: #2563eb;
        }

        .form-check-input:checked {
            background-color: #2563eb;
            border-color: #2563eb;
        }

        .form-check-label {
            cursor: pointer;
            font-size: 0.9rem;
            color: #4b5563;
        }

        .form-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 100;
            cursor: pointer;
            color: #64748b;
            transition: all 0.3s ease;
            padding: 5px;
        }

        .password-toggle:hover {
            color: var(--primary);
        }

        .input-group:has(#password) .input-icon {
            right: 45px;
        }

        .input-group:has(#password) .form-control {
            padding-right: 75px;
        }
    </style>
</head>
<body>

<a href="index.php" class="back-button">
    <i class="bi bi-arrow-left"></i>
    <span>Back</span>
</a>

<section class="vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card login-container">
                    <div class="row g-0">
                        <div class="col-md-6 d-flex align-items-center justify-content-center p-4">
                            <img src="login1.png" class="img-fluid login-image" alt="Login illustration">
                        </div>
                        <div class="col-md-6 p-5">
                            <div class="text-center mb-4">
                                <h2 class="fw-bold">Welcome Back</h2>
                                <p class="text-muted">Sign in to continue to your dashboard</p>
                            </div>
                            
                            <form action="login.php" method="post">
                                <div class="input-group">
                                    <input type="email" 
                                           class="form-control" 
                                           name="username" 
                                           placeholder="Email address"
                                           required 
                                           autocomplete="off">
                                    <i class="bi bi-person-circle input-icon"></i>
                                </div>

                                <div class="input-group">
                                    <input type="password" 
                                           class="form-control" 
                                           name="password" 
                                           id="password"
                                           placeholder="Password"
                                           required>
                                    <i class="bi bi-lock input-icon"></i>
                                    <i class="bi bi-eye-slash password-toggle" id="togglePassword"></i>
                                </div>

                                <div class="form-outline flex-fill mb-3" data-aos="fade-up" data-aos-delay="300">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="rememberMe">
                                            <label class="form-check-label" for="rememberMe">Remember me</label>
                                        </div>
                                        <a href="forgot.php" class="forgot-link">
                                            Forgot Password?
                                        </a>
                                    </div>
                                </div>

                                <button type="submit" name="login" class="btn btn-login text-white w-100 mb-4">
                                    Sign In
                                </button>

                                <p class="text-center mb-0">
                                    Don't have an account? 
                                    <a href="register.php" class="register-link">Register Here</a>
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // 3D card effect
        $('.card').on('mousemove', function(e) {
            const card = $(this);
            const rect = card[0].getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = ((y - centerY) / 50) * -1;
            const rotateY = (x - centerX) / 50;
            
            card.css('transform', `
                perspective(1000px) 
                rotateX(${rotateX}deg) 
                rotateY(${rotateY}deg)
                translateZ(10px)
            `);
        });

        $('.card').on('mouseleave', function() {
            $(this).css('transform', 'none');
        });
    });

    // Password toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function(e) {
            e.preventDefault();
            // Toggle the type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            // Toggle the icon
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    });
</script>
</body>
</html>