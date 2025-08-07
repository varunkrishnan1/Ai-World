<?php
session_start();
if (!isset($_SESSION['user_id']) && !isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Marketing Tool</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --secondary: #818cf8;
            --accent: #4f46e5;
            --background: #0f172a;
            --surface: rgba(30, 41, 59, 0.8);
            --text: #f8fafc;
            --text-light: #cbd5e1;
            --glow: rgba(99, 102, 241, 0.3);
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--background);
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            perspective: 1000px;
            color: var(--text);
            position: relative;
            overflow: hidden;
        }

        .background-grid {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(99, 102, 241, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99, 102, 241, 0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            z-index: -1;
            transform-style: preserve-3d;
            transform: perspective(1000px) rotateX(60deg);
            animation: gridMove 20s linear infinite;
        }

        @keyframes gridMove {
            0% { background-position: 0 0; }
            100% { background-position: 30px 30px; }
        }

        .container {
            background: var(--surface);
            padding: 3rem;
            border-radius: 24px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            max-width: 500px;
            width: 90%;
            transform-style: preserve-3d;
            animation: containerFloat 0.8s ease-out;
            box-shadow: 
                0 0 20px var(--glow),
                inset 0 0 20px rgba(99, 102, 241, 0.2);
        }

        .container::before {
            content: '';
            position: absolute;
            inset: -1px;
            border-radius: 24px;
            padding: 1px;
            background: linear-gradient(45deg, var(--primary), transparent, var(--secondary));
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }

        h1 {
            margin: 0 0 2rem;
            font-size: 2.4rem;
            text-align: center;
            transform: translateZ(50px);
            color: var(--text);
            text-shadow: 0 0 10px var(--glow);
            position: relative;
        }

        .input-container {
            position: relative;
            margin-bottom: 2rem;
            transform-style: preserve-3d;
        }

        input[type="text"] {
            width: 100%;
            padding: 1.2rem;
            font-size: 1.1rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(99, 102, 241, 0.3);
            border-radius: 12px;
            color: var(--text);
            transition: all 0.3s ease;
            transform: translateZ(20px);
            box-sizing: border-box;
            backdrop-filter: blur(5px);
        }

        input[type="text"]:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 15px var(--glow);
            transform: translateZ(25px);
        }

        input[type="text"]::placeholder {
            color: var(--text-light);
        }

        .input-icon {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%) translateZ(30px);
            color: var(--primary);
            text-shadow: 0 0 10px var(--glow);
        }

        button[type="submit"] {
            width: 100%;
            padding: 1.2rem;
            background: var(--primary);
            color: var(--text);
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            transform: translateZ(20px);
            position: relative;
            overflow: hidden;
            box-shadow: 0 0 15px var(--glow);
        }

        button[type="submit"]:hover {
            background: var(--accent);
            transform: translateZ(30px) translateY(-2px);
            box-shadow: 0 0 30px var(--glow);
        }

        .feature-link {
            position: fixed;
            text-decoration: none;
            color: var(--text);
            padding: 1rem 1.5rem;
            background: var(--surface);
            border-radius: 12px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(99, 102, 241, 0.2);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.2);
        }

        .feature-link i {
            color: var(--primary);
            text-shadow: 0 0 10px var(--glow);
        }

        .feature-link.left { top: 2rem; left: 2rem; }
        .feature-link.right { top: 2rem; right: 2rem; }
        .feature-link.bottom { bottom: 2rem; left: 50%; transform: translateX(-50%); }

        .feature-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 20px var(--glow);
            border-color: var(--primary);
        }

        .feature-link.bottom:hover {
            transform: translateX(-50%) translateY(-2px);
        }

        .floating-particles {
            position: fixed;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .particle {
            position: absolute;
            background: var(--primary);
            border-radius: 50%;
            filter: blur(1px);
            animation: float 6s infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0); }
            50% { transform: translateY(-20px) translateX(10px); }
        }

        @media (max-width: 768px) {
            .container { padding: 2rem; }
            .feature-link span { display: none; }
            h1 { font-size: 2rem; }
        }
    </style>
</head>
<body>
    <div class="background-grid"></div>
    <div class="floating-particles"></div>

    <a href="caption.php" class="feature-link left">
        <i class="fas fa-comment-dots"></i>
        <span>Marketing Captions</span>
    </a>

    <a href="recommend.php" class="feature-link right">
        <i class="fas fa-lightbulb"></i>
        <span>Get Recommendations</span>
    </a>

    <a href="influencer_recommendation.php" class="feature-link bottom">
        <i class="fas fa-bullhorn"></i>
        <span>Promote Your Product</span>
    </a>

    <a href="product_trends.php" class="feature-link" style="bottom: 2rem; right: 2rem;">
        <i class="fas fa-chart-line"></i>
        <span>Trend Analysis</span>
    </a>

    <a href="product_mockup.php" class="feature-link" style="bottom: 2rem; left: 2rem;">
        <i class="fas fa-cube"></i>
        <span>3D Mockups</span>
    </a>

    <div class="container">
        <h1>AI Marketing Assistant</h1>
        <form action="ai.php" method="post" id="productForm">
            <div class="input-container">
                <input 
                    type="text" 
                    name="prompt" 
                    placeholder="Enter your product name" 
                    required
                    autocomplete="off"
                >
                <i class="fas fa-robot input-icon"></i>
            </div>
            <button type="submit">
                <span>Generate Marketing Ideas</span>
            </button>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            // Create floating particles
            const particles = $('.floating-particles');
            for(let i = 0; i < 30; i++) {
                const size = Math.random() * 4 + 2;
                const particle = $('<div class="particle"></div>').css({
                    width: size + 'px',
                    height: size + 'px',
                    left: Math.random() * 100 + '%',
                    top: Math.random() * 100 + '%',
                    opacity: Math.random() * 0.5 + 0.2,
                    animationDelay: (Math.random() * 5) + 's'
                });
                particles.append(particle);
            }

            // Enhanced 3D effect with parallax
            $('.container').on('mousemove', function(e) {
                const container = $(this);
                const rect = container[0].getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = ((y - centerY) / 20) * -1;
                const rotateY = (x - centerX) / 20;
                
                container.css('transform', `
                    perspective(1000px) 
                    rotateX(${rotateX}deg) 
                    rotateY(${rotateY}deg)
                    translateZ(10px)
                `);

                // Parallax effect for input and button
                $('.input-container').css('transform', `translateZ(${20 + rotateX}px)`);
                $('button').css('transform', `translateZ(${30 + rotateY}px)`);
            });

            $('.container').on('mouseleave', function() {
                $(this).css('transform', 'perspective(1000px) rotateX(0) rotateY(0)');
                $('.input-container').css('transform', 'translateZ(20px)');
                $('button').css('transform', 'translateZ(20px)');
            });

            // Form submission animation
            $('#productForm').on('submit', function() {
                const button = $(this).find('button');
                button.css('transform', 'translateZ(20px) scale(0.95)');
                setTimeout(() => {
                    button.css('transform', 'translateZ(20px) scale(1)');
                }, 100);
            });
        });
    </script>
</body>
</html>
