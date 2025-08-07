<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Caption Generator</title>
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

        .container {
            width: 90%;
            max-width: 600px;
            background: var(--surface);
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 4px 6px var(--shadow);
            transform-style: preserve-3d;
            animation: containerEntry 0.6s ease-out;
        }

        @keyframes containerEntry {
            from {
                opacity: 0;
                transform: translateY(20px) rotateX(-10deg);
            }
            to {
                opacity: 1;
                transform: translateY(0) rotateX(0);
            }
        }

        h1 {
            color: var(--text);
            text-align: center;
            font-size: 2.2rem;
            margin: 0 0 2rem;
            transform: translateZ(30px);
            animation: titleFloat 1s ease-out;
        }

        @keyframes titleFloat {
            from {
                opacity: 0;
                transform: translateZ(30px) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateZ(30px) translateY(0);
            }
        }

        form {
            transform-style: preserve-3d;
            perspective: 1000px;
        }

        input[type="text"] {
            width: 100%;
            padding: 1rem 1.2rem;
            font-size: 1.1rem;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
            transform: translateZ(20px);
            box-sizing: border-box;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            transform: translateZ(25px);
        }

        button[type="submit"] {
            width: 100%;
            padding: 1rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            transform: translateZ(20px);
            position: relative;
            overflow: hidden;
        }

        button[type="submit"]::after {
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

        button[type="submit"]:hover {
            transform: translateZ(25px) translateY(-2px);
            background: #1d4ed8;
        }

        button[type="submit"]:active::after {
            transform: translate(-50%, -50%) scale(2);
            opacity: 1;
        }

        .back-arrow {
            position: fixed;
            top: 1.5rem;
            left: 1.5rem;
            color: var(--text);
            text-decoration: none;
            font-size: 1.1rem;
            padding: 0.8rem 1.2rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            background: var(--surface);
            box-shadow: 0 2px 4px var(--shadow);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            z-index: 100;
        }

        .back-arrow:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px var(--shadow);
            color: var(--primary);
        }

        .input-container {
            position: relative;
            transform-style: preserve-3d;
        }

        .input-icon {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%) translateZ(30px);
            color: #94a3b8;
            pointer-events: none;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus + .input-icon {
            color: var(--primary);
        }

        @media (max-width: 640px) {
            .container {
                padding: 1.5rem;
                width: 85%;
            }

            h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <a href="ai index.php" class="back-arrow">
        <i class="fas fa-arrow-left"></i>
        <span>Back</span>
    </a>

    <div class="container">
        <h1>Product Caption Generator</h1>
        <form action="cap.php" method="post" id="captionForm">
            <div class="input-container">
                <input 
                    type="text" 
                    name="product_name" 
                    placeholder="Enter product name" 
                    required
                    autocomplete="off"
                >
                <i class="fas fa-tag input-icon"></i>
            </div>
            <button type="submit">
                <span>Generate Caption</span>
            </button>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            // 3D effect for container
            $('.container').on('mousemove', function(e) {
                const container = $(this);
                const rect = container[0].getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = ((y - centerY) / 30) * -1;
                const rotateY = (x - centerX) / 30;
                
                container.css('transform', `
                    perspective(1000px) 
                    rotateX(${rotateX}deg) 
                    rotateY(${rotateY}deg)
                `);
            });

            $('.container').on('mouseleave', function() {
                $(this).css('transform', 'perspective(1000px) rotateX(0) rotateY(0)');
            });

            // Form submission animation
            $('#captionForm').on('submit', function() {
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
