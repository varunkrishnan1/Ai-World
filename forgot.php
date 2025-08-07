<?php
session_start();
include_once('connection.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reset Password - AI Marketing Suite</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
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
            font-family: 'Poppins', sans-serif;
            perspective: 1000px;
        }

        .reset-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .reset-card {
            background: var(--surface);
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            padding: 2.5rem;
            transform-style: preserve-3d;
            transition: all 0.3s ease;
            animation: cardFloat 0.6s ease-out;
        }

        .reset-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .reset-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .reset-header h2 {
            color: var(--text);
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .reset-header p {
            color: #64748b;
            font-size: 1rem;
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-control {
            height: 3.5rem;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            padding: 1rem 3rem 1rem 1.5rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            width: 100%;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--accent);
            transform: translateY(-2px);
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            transition: all 0.3s ease;
        }

        .form-control:focus + .input-icon {
            color: var(--primary);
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

        .input-group:has([type="password"]) .input-icon {
            right: 45px;
        }

        .reset-btn {
            background: var(--primary);
            color: white;
            border: none;
            width: 100%;
            padding: 1rem;
            border-radius: 16px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .reset-btn:hover {
            background: var(--secondary);
            transform: translateY(-2px);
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

        @keyframes cardFloat {
            from { 
                opacity: 0; 
                transform: translateY(20px) rotateX(-10deg); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0) rotateX(0); 
            }
        }
    </style>
</head>
<body>
    <a href="index1.php" class="back-button">
        <i class="fas fa-arrow-left"></i>
        <span>Back to Login</span>
    </a>

    <div class="reset-container">
        <div class="reset-card">
            <div class="reset-header">
                <h2>Reset Password</h2>
                <p>Enter your email and new password to reset</p>
            </div>

            <form action="reset_process.php" method="post">
                <div class="input-group">
                    <input type="email" 
                           class="form-control" 
                           name="username"
                           placeholder="Enter your email address"
                           required>
                    <i class="fas fa-envelope input-icon"></i>
                </div>

                <div class="input-group">
                    <input type="password" 
                           class="form-control" 
                           name="password"
                           id="newPassword"
                           placeholder="New password"
                           required>
                    <i class="fas fa-lock input-icon"></i>
                    <i class="fas fa-eye-slash password-toggle" id="toggleNewPassword"></i>
                </div>

                <div class="input-group">
                    <input type="password" 
                           class="form-control" 
                           name="confirm_password" 
                           id="confirmPassword"
                           placeholder="Confirm password"
                           required>
                    <i class="fas fa-lock input-icon"></i>
                    <i class="fas fa-eye-slash password-toggle" id="toggleConfirmPassword"></i>
                </div>

                <button type="submit" name="reset" class="reset-btn">
                    Reset Password
                </button>
            </form>
        </div>
    </div>

    <script>
        // Password toggle functionality
        function setupPasswordToggle(toggleId, passwordId) {
            const toggle = document.querySelector(`#${toggleId}`);
            const password = document.querySelector(`#${passwordId}`);

            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        }

        // Initialize password toggles
        document.addEventListener('DOMContentLoaded', function() {
            setupPasswordToggle('toggleNewPassword', 'newPassword');
            setupPasswordToggle('toggleConfirmPassword', 'confirmPassword');
        });
    </script>
</body>
</html> 