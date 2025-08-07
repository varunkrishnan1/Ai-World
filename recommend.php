<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Marketing Recommendations</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --secondary: #3b82f6;
            --background: #f8fafc;
            --surface: #ffffff;
            --text: #1e293b;
            --text-light: #64748b;
            --shadow: rgba(0, 0, 0, 0.1);
            --hover: rgba(37, 99, 235, 0.1);
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--background);
            margin: 0;
            padding: 2rem;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--text);
            perspective: 1000px;
        }

        .container {
            background: var(--surface);
            padding: 3rem;
            border-radius: 16px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 4px 20px var(--shadow);
            transform-style: preserve-3d;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        header {
            text-align: center;
            margin-bottom: 2.5rem;
            transform: translateZ(30px);
        }

        h1 {
            font-size: 2rem;
            margin: 0 0 0.5rem;
            color: var(--text);
            font-weight: 600;
        }

        header p {
            color: var(--text-light);
            margin: 0;
            font-size: 1rem;
        }

        .input-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        input[type="text"] {
            width: 100%;
            padding: 1rem 1.2rem;
            font-size: 1rem;
            background: var(--surface);
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            color: var(--text);
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--hover);
        }

        input[type="text"]::placeholder {
            color: var(--text-light);
        }

        .input-icon {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            pointer-events: none;
            transition: color 0.3s ease;
        }

        input[type="text"]:focus + .input-icon {
            color: var(--primary);
        }

        button {
            width: 100%;
            padding: 1rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
        }

        button:hover {
            background: var(--secondary);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px var(--shadow);
        }

        .back-button {
            position: fixed;
            top: 2rem;
            left: 2rem;
            background: var(--surface);
            color: var(--text);
            padding: 0.8rem 1.2rem;
            border-radius: 8px;
            text-decoration: none;
            box-shadow: 0 2px 4px var(--shadow);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        .back-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px var(--shadow);
            color: var(--primary);
        }

        @media (max-width: 768px) {
            body { padding: 1rem; }
            .container { padding: 2rem; }
            .back-button span { display: none; }
            h1 { font-size: 1.8rem; }
        }
    </style>
</head>
<body>
    <a href="ai index.php" class="back-button">
        <i class="fas fa-arrow-left"></i>
        <span>Back to AI Tools</span>
    </a>

    <div class="container">
        <header>
            <h1>Marketing Recommendations</h1>
            <p>Find the perfect platforms for your product</p>
        </header>

        <form action="site.php" method="post" id="recommendForm">
            <div class="input-group">
                <input 
                    type="text" 
                    name="product" 
                    placeholder="Enter Product Name" 
                    required 
                    autocomplete="off"
                >
                <i class="fas fa-box input-icon"></i>
            </div>
            
            <div class="input-group">
                <input 
                    type="text" 
                    name="category" 
                    placeholder="Enter Product Category" 
                    required 
                    autocomplete="off"
                >
                <i class="fas fa-tag input-icon"></i>
            </div>

            <button type="submit">
                Get Recommendations
            </button>
        </form>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            // Subtle 3D effect
            $('.container').on('mousemove', function(e) {
                const container = $(this);
                const rect = container[0].getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = ((y - centerY) / 40) * -1;
                const rotateY = (x - centerX) / 40;
                
                container.css('transform', `
                    perspective(1000px) 
                    rotateX(${rotateX}deg) 
                    rotateY(${rotateY}deg)
                `);
            });

            $('.container').on('mouseleave', function() {
                $(this).css('transform', 'none');
            });

            // Form submission animation
            $('#recommendForm').on('submit', function() {
                const button = $(this).find('button');
                button.css('transform', 'scale(0.98)');
                setTimeout(() => {
                    button.css('transform', 'none');
                }, 100);
            });
        });
    </script>
</body>
</html>
