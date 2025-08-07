<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --surface: #ffffff;
            --background: #f1f5f9;
            --text: #1e293b;
            --shadow: rgba(0, 0, 0, 0.1);
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--background);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--text);
            display: flex;
            justify-content: center;
            align-items: center;
            perspective: 1000px;
        }

        .dashboard {
            width: 90%;
            max-width: 1200px;
            margin: 2rem auto;
            transform-style: preserve-3d;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            margin-bottom: 2rem;
            transform: translateZ(30px);
            opacity: 0;
            animation: slideIn 0.6s ease-out forwards;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateZ(30px) translateY(-20px); }
            to { opacity: 1; transform: translateZ(30px) translateY(0); }
        }

        h1 {
            font-size: 2.5rem;
            margin: 0;
            color: var(--text);
            font-weight: 600;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            perspective: 1000px;
        }

        .card {
            background: var(--surface);
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 6px var(--shadow);
            transform-style: preserve-3d;
            transition: transform 0.3s ease, box-shadow 0.3s ease, opacity 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            animation: cardEntry 0.6s ease-out backwards;
        }

        .card:nth-child(1) { animation-delay: 0.2s; }
        .card:nth-child(2) { animation-delay: 0.4s; }

        @keyframes cardEntry {
            from {
                opacity: 0;
                transform: translateY(20px) rotateX(-10deg);
            }
            to {
                opacity: 1;
                transform: translateY(0) rotateX(0);
            }
        }

        .card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(
                45deg,
                transparent,
                rgba(255, 255, 255, 0.1),
                transparent
            );
            opacity: 0;
            transition: opacity 0.3s;
        }

        .card:hover::after {
            opacity: 1;
        }

        .card-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
            transform: translateZ(20px);
        }

        .card-title {
            font-size: 1.5rem;
            margin: 0 0 1rem 0;
            transform: translateZ(15px);
        }

        .card-description {
            color: #64748b;
            margin-bottom: 1.5rem;
            line-height: 1.6;
            transform: translateZ(10px);
        }

        .card-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--primary);
            color: white;
            text-decoration: none;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            transition: transform 0.2s ease;
            transform: translateZ(20px);
            position: relative;
            overflow: hidden;
        }

        .card-button::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%) scale(0);
            border-radius: 50%;
            opacity: 0;
            transition: transform 0.3s ease, opacity 0.3s ease;
        }

        .card-button:active::after {
            transform: translate(-50%, -50%) scale(2);
            opacity: 1;
        }

        .logout-button {
            position: fixed;
            top: 1.5rem;
            right: 1.5rem;
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
            z-index: 100;
        }

        .logout-button:hover {
            transform: translateY(-2px);
            background: #dc2626;
        }

        .card.clicking {
            animation: cardClick 0.4s ease-out;
        }

        @keyframes cardClick {
            0% {
                transform: scale(1) translateZ(0);
            }
            50% {
                transform: scale(0.95) translateZ(-10px);
            }
            100% {
                transform: scale(0.98) translateZ(0);
                opacity: 0.5;
            }
        }
    </style>
</head>
<body>
    <a href="index1.php" class="logout-button">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>

    <main class="dashboard">
        <header class="header">
            <h1>AI Dashboard</h1>
        </header>

        <div class="grid">
            <div class="card" data-tilt>
                <div class="card-icon">
                    <i class="fas fa-robot"></i>
                </div>
                <h2 class="card-title">AI Marketing Tool</h2>
                <p class="card-description">
                    Advanced AI algorithms to optimize your marketing strategies and boost engagement.
                </p>
                <a href="ai index.php" class="card-button">
                    <span>Get Started</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="card" data-tilt>
                <div class="card-icon">
                    <i class="fas fa-image"></i>
                </div>
                <h2 class="card-title">Image Generation</h2>
                <p class="card-description">
                    Create unique images using state-of-the-art AI image generation technology.
                </p>
                <a href="image.php" class="card-button">
                    <span>Generate Now</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.card').on('mousemove', function(e) {
                const card = $(this);
                const rect = card[0].getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = ((y - centerY) / 10) * -1;
                const rotateY = (x - centerX) / 10;
                
                card.css('transform', `
                    perspective(1000px) 
                    rotateX(${rotateX}deg) 
                    rotateY(${rotateY}deg)
                    translateZ(10px)
                `);
                
                const shadowX = (x - centerX) / 10;
                const shadowY = (y - centerY) / 10;
                card.css('box-shadow', `
                    ${shadowX}px ${shadowY}px 20px rgba(0,0,0,0.1)
                `);
            });

            $('.card').on('mouseleave', function() {
                $(this).css({
                    'transform': 'perspective(1000px) rotateX(0) rotateY(0) translateZ(0)',
                    'box-shadow': '0 4px 6px rgba(0,0,0,0.1)'
                });
            });

            $('.card').on('click', function(e) {
                const card = $(this);
                const link = card.find('.card-button').attr('href');
                
                if (!$(e.target).closest('.card-button').length) {
                    e.preventDefault();
                    card.addClass('clicking');
                    
                    setTimeout(() => {
                        window.location.href = link;
                    }, 300);
                }
            });

            $('.card-button').hover(
                function() {
                    $(this).css('transform', 'translateZ(20px) translateY(-2px)');
                },
                function() {
                    $(this).css('transform', 'translateZ(20px)');
                }
            );

            $('.card-button').on('click', function(e) {
                const button = $(this);
                const card = button.closest('.card');
                
                e.preventDefault();
                card.addClass('clicking');
                
                setTimeout(() => {
                    window.location.href = button.attr('href');
                }, 300);
            });
        });
    </script>
</body>
</html>
