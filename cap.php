<?php
require_once 'vendor/autoload.php';

use Orhanerday\OpenAi\OpenAi;

$open_ai_key = 'your openai api key';
$open_ai = new OpenAi($open_ai_key);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = $_POST['product_name'];

    $completion = $open_ai->completion([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => 'Write 3 marketing captions for ' . $product_name,
        'temperature' => 0.9,
        'max_tokens' => 150,
        'frequency_penalty' => 0,
        'presence_penalty' => 0.6,
    ]);

    $response = json_decode($completion, true);
    $captions = $response['choices'][0]['text'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Generated Captions</title>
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
            --accent: rgba(37, 99, 235, 0.1);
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
            max-width: 800px;
            background: var(--surface);
            padding: 2.5rem;
            border-radius: 24px;
            box-shadow: 0 8px 32px var(--shadow);
            transform-style: preserve-3d;
            animation: containerFloat 1s ease-out;
        }

        @keyframes containerFloat {
            from {
                opacity: 0;
                transform: translateY(40px) rotateX(-20deg);
            }
            to {
                opacity: 1;
                transform: translateY(0) rotateX(0);
            }
        }

        h1 {
            text-align: center;
            font-size: 2.5rem;
            margin: 0 0 2rem;
            transform: translateZ(50px);
            color: var(--text);
            font-weight: 600;
        }

        .product-name {
            color: var(--primary);
        }

        .captions {
            background: var(--background);
            padding: 2rem;
            border-radius: 16px;
            margin: 2rem 0;
            transform-style: preserve-3d;
            transform: translateZ(20px);
        }

        .caption-item {
            background: var(--surface);
            padding: 1.8rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 6px var(--shadow);
            transform-style: preserve-3d;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            position: relative;
            overflow: hidden;
            font-size: 1.1rem;
            line-height: 1.6;
            color: var(--text);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .caption-item:hover {
            transform: translateZ(40px) scale(1.02);
            box-shadow: 0 12px 24px var(--shadow);
            border-color: var(--primary);
        }

        .copy-btn {
            padding: 0.6rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            opacity: 0;
            transition: all 0.3s ease;
            position: absolute;
            right: 1rem;
            top: 1rem;
        }

        .copy-btn:hover {
            background: var(--secondary);
            transform: scale(1.1);
        }

        .caption-item:hover .copy-btn {
            opacity: 1;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.8rem;
            background: var(--primary);
            color: white;
            text-decoration: none;
            padding: 1rem 2.5rem;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.3s ease;
            transform: translateZ(30px);
            position: relative;
            overflow: hidden;
        }

        .btn:hover {
            transform: translateZ(40px) translateY(-5px);
            background: var(--secondary);
            box-shadow: 0 8px 20px var(--shadow);
        }

        .success-message {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #10b981;
            color: white;
            padding: 1rem 2rem;
            border-radius: 12px;
            transform: translateX(200%);
            animation: slideIn 0.3s ease-out forwards;
            box-shadow: 0 4px 12px var(--shadow);
        }

        @keyframes slideIn {
            to { transform: translateX(0); }
        }

        .caption-number {
            position: absolute;
            left: -10px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--primary);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0 20px 20px 0;
            font-size: 0.9rem;
        }

        .back-button {
            position: fixed;
            top: 1.5rem;
            left: 1.5rem;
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
        }

        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px var(--shadow);
            color: var(--primary);
        }
    </style>
</head>
<body>
    <a href="caption.php" class="back-button">
        <i class="fas fa-arrow-left"></i>
        <span>Back</span>
    </a>

    <div class="container">
        <h1>Generated Captions for <span class="product-name">"<?= htmlspecialchars($product_name) ?>"</span></h1>
        <div class="captions">
            <?php 
            if (isset($captions)) {
                $captionArray = explode("\n", trim($captions));
                $counter = 1;
                foreach ($captionArray as $caption) {
                    if (!empty(trim($caption))) {
                        echo '<div class="caption-item">';
                        echo '<div class="caption-number">#' . $counter . '</div>';
                        echo htmlspecialchars($caption);
                        echo '<button class="copy-btn" title="Copy caption"><i class="fas fa-copy"></i></button>';
                        echo '</div>';
                        $counter++;
                    }
                }
            } else {
                echo '<div class="no-captions">No captions generated.</div>';
            }
            ?>
        </div>
        <div style="text-align: center;">
            <a href="caption.php" class="btn">
                <i class="fas fa-magic"></i>
                <span>Generate New Captions</span>
            </a>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            // Enhanced 3D effect
            $('.container').on('mousemove', function(e) {
                const container = $(this);
                const rect = container[0].getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = ((y - centerY) / 50) * -1;
                const rotateY = (x - centerX) / 50;
                
                container.css('transform', `
                    perspective(1000px) 
                    rotateX(${rotateX}deg) 
                    rotateY(${rotateY}deg)
                    translateZ(10px)
                `);
            });

            $('.container').on('mouseleave', function() {
                $(this).css('transform', 'perspective(1000px) rotateX(0) rotateY(0)');
            });

            // Copy functionality
            $('.copy-btn').on('click', function(e) {
                e.stopPropagation();
                const caption = $(this).parent().text().replace(/^#\d/, '').trim();
                navigator.clipboard.writeText(caption).then(() => {
                    const message = $('<div class="success-message"><i class="fas fa-check"></i> Caption copied!</div>');
                    $('body').append(message);
                    setTimeout(() => message.remove(), 2000);
                });
            });

            // Caption hover effects
            $('.caption-item').hover(
                function() {
                    $(this).css('transform', 'translateZ(40px) scale(1.02)');
                },
                function() {
                    $(this).css('transform', 'translateZ(20px) scale(1)');
                }
            );
        });
    </script>
</body>
</html>
