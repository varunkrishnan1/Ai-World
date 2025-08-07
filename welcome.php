<?php 
session_start();
include_once('connection.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Welcome to AI World</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --secondary: #a5b4fc;
            --accent: #e0e7ff;
            --background: #f8fafc;
            --surface: #ffffff;
            --text: #1e293b;
        }

        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background: linear-gradient(45deg, #f1f5f9, #e2e8f0);
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
            perspective: 1000px;
        }

        .scene {
            position: relative;
            width: 100vw;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            transform-style: preserve-3d;
        }

        .welcome-card {
            background: rgba(255, 255, 255, 0.9);
            padding: 3rem;
            border-radius: 30px;
            box-shadow: 
                0 20px 40px rgba(0, 0, 0, 0.1),
                0 0 100px rgba(99, 102, 241, 0.1);
            width: 90%;
            max-width: 600px;
            position: relative;
            transform-style: preserve-3d;
            transform: translateZ(50px);
            animation: cardFloat 2s ease-in-out infinite;
        }

        .card-content {
            transform-style: preserve-3d;
        }

        .welcome-message {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--text);
            margin: 2rem 0;
            transform: translateZ(60px);
            text-align: center;
            padding: 0 1rem;
            white-space: normal;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: messageFloat 3s ease-in-out infinite;
        }

        .email-container {
            background: var(--accent);
            padding: 1rem 2rem;
            border-radius: 15px;
            margin: 1.5rem 0;
            transform: translateZ(40px);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .email-icon {
            color: var(--primary);
            font-size: 1.2rem;
        }

        .user-email {
            color: var(--text);
            font-size: 1rem;
            font-weight: 500;
        }

        .start-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 20px;
            font-size: 1.1rem;
            font-weight: 600;
            text-decoration: none;
            transform: translateZ(55px);
            display: inline-block;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .start-btn:hover {
            transform: translateZ(65px) scale(1.05);
            box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);
            color: white;
        }

        .start-btn::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent,
                rgba(255, 255, 255, 0.3),
                transparent
            );
            transform: rotate(45deg);
            transition: 0.5s;
        }

        .start-btn:hover::after {
            transform: rotate(45deg) translateX(100%);
        }

        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .floating-element {
            position: absolute;
            font-size: 1.5rem;
            color: var(--primary);
            opacity: 0.2;
            animation: float 6s infinite;
        }

        @keyframes cardFloat {
            0%, 100% { transform: translateZ(50px) translateY(0); }
            50% { transform: translateZ(50px) translateY(-10px); }
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(0, -20px) rotate(180deg); }
        }

        .btn-container {
            margin-top: 2rem;
            transform: translateZ(50px);
            text-align: center;
        }

        .welcome-subtitle {
            font-size: 1.2rem;
            color: var(--text);
            opacity: 0.7;
            margin: 1rem 0;
            transform: translateZ(35px);
            text-align: center;
        }

        /* Party popper styles */
        .party-popper {
            position: fixed;
            width: 100px;
            height: 100px;
            pointer-events: none;
            z-index: 1000;
            opacity: 0;
            animation: popperAnimation 1s forwards;
        }

        .confetti {
            position: absolute;
            width: 10px;
            height: 10px;
            opacity: 0;
            animation: confettiRain 3s ease-out forwards;
        }

        @keyframes popperAnimation {
            0% { transform: scale(0); opacity: 1; }
            50% { transform: scale(1.2); opacity: 1; }
            100% { transform: scale(1); opacity: 0; }
        }

        @keyframes confettiRain {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(100vh) rotate(720deg); opacity: 0; }
        }

        /* Add media query for smaller screens */
        @media (max-width: 768px) {
            .welcome-message {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <div class="scene">
        <div class="floating-elements"></div>
        <div class="welcome-card">
            <div class="card-content">
                <div class="welcome-message">
                    Welcome <?= $_SESSION['name']; ?> to AI World!
                </div>
                <div class="welcome-subtitle">Experience the Future of Technology</div>
                
                <div class="email-container">
                    <i class="fas fa-envelope email-icon"></i>
                    <div class="user-email"><?= $_SESSION['username']; ?></div>
                </div>
                
                <div class="btn-container">
                    <a href="dashboard.php" class="start-btn">
                        Launch Experience <i class="fas fa-rocket ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Create floating elements
        function createFloatingElements() {
            const icons = [
                'fas fa-microchip', 'fas fa-brain', 'fas fa-robot', 
                'fas fa-code', 'fas fa-network-wired', 'fas fa-atom'
            ];
            const container = document.querySelector('.floating-elements');
            
            for(let i = 0; i < 15; i++) {
                const element = document.createElement('div');
                element.className = 'floating-element';
                element.innerHTML = `<i class="${icons[Math.floor(Math.random() * icons.length)]}"></i>`;
                element.style.left = `${Math.random() * 100}%`;
                element.style.top = `${Math.random() * 100}%`;
                element.style.animationDelay = `${Math.random() * 5}s`;
                container.appendChild(element);
            }
        }

        // 3D card effect
        function init3DCard() {
            const card = document.querySelector('.welcome-card');
            const content = document.querySelector('.card-content');
            
            document.addEventListener('mousemove', (e) => {
                const xAxis = (window.innerWidth / 2 - e.pageX) / 25;
                const yAxis = (window.innerHeight / 2 - e.pageY) / 25;
                card.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg) translateZ(50px)`;
            });
        }

        // Create party poppers
        function createPartyPopper(x, y) {
            const popper = document.createElement('div');
            popper.className = 'party-popper';
            popper.style.left = x + 'px';
            popper.style.top = y + 'px';
            popper.innerHTML = '🎉';
            document.body.appendChild(popper);

            // Create confetti
            for(let i = 0; i < 30; i++) {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = x + 'px';
                confetti.style.top = y + 'px';
                confetti.style.background = `hsl(${Math.random() * 360}deg, 100%, 50%)`;
                confetti.style.transform = `rotate(${Math.random() * 360}deg)`;
                confetti.style.animationDelay = `${Math.random() * 0.5}s`;
                document.body.appendChild(confetti);

                // Remove confetti after animation
                setTimeout(() => confetti.remove(), 3000);
            }

            // Remove popper after animation
            setTimeout(() => popper.remove(), 1000);
        }

        // Initialize
        window.addEventListener('load', () => {
            // Create multiple poppers at different positions
            setTimeout(() => {
                createPartyPopper(100, 100);
                createPartyPopper(window.innerWidth - 150, 100);
            }, 500);

            // Create floating elements and 3D card
            createFloatingElements();
            init3DCard();
        });
    </script>
</body>
</html>
