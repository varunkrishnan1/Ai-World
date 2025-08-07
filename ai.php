<?php 

require __DIR__.'/vendor/autoload.php';

use Orhanerday\OpenAi\OpenAi;

$open_ai_key = trim(file_get_contents('key.txt'));

$open_ai = new OpenAi($open_ai_key);

$prompt = $_POST['prompt'];

$complete = $open_ai->completion([
    'model' => 'gpt-3.5-turbo-instruct',
    'prompt' => "Provide a simple, step-by-step guide to sell " . $prompt . ". Include:

1. Basic Product Description
- Key features and benefits
- Unique selling points

2. Target Customer
- Who would buy this?
- Where to find them?

3. Simple Marketing Steps
- Online platforms to use
- Basic advertising ideas
- Price suggestions

4. Sales Tips
- How to present the product
- Handling customer questions
- Closing the sale

Keep each point brief and practical, focusing on beginner-friendly steps.",
    'temperature' => 0.7,
    'max_tokens' => 500,
    'frequency_penalty' => 0.5,
    'presence_penalty' => 0.3,
]);

$response = json_decode($complete, true);
$response = $response["choices"][0]["text"];

// Parse the response into sections
$sections = preg_split('/(\d\.\s+[A-Za-z\s]+)/', $response, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>How to Sell <?= htmlspecialchars($prompt) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background: #f0f2f5;
            color: #333;
            line-height: 1.6;
        }

        .header {
            background: #4f46e5;
            color: white;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .title {
            font-size: 2rem;
            margin: 0;
            font-weight: 600;
        }

        .subtitle {
            font-size: 1rem;
            opacity: 0.9;
            margin-top: 0.5rem;
        }

        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #e5e7eb;
        }

        .card-title {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: #4f46e5;
            font-size: 1.25rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .card-content {
            color: #4b5563;
            font-size: 1rem;
        }

        .back-button {
            position: fixed;
            top: 1rem;
            left: 1rem;
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            transition: all 0.3s ease;
        }

        .back-button:hover {
            background: rgba(255,255,255,0.3);
        }

        .copy-button {
            position: fixed;
            top: 1rem;
            right: 1rem;
            background: #10b981;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .copy-button:hover {
            background: #059669;
        }

        @media (max-width: 640px) {
            .title {
                font-size: 1.5rem;
            }
            .card {
                padding: 1rem;
            }
            .back-button span, 
            .copy-button span {
                display: none;
            }
        }
    </style>
</head>
<body>
    <a href="ai index.php" class="back-button">
        <i class="fas fa-arrow-left"></i>
        <span>Back</span>
    </a>

    <button class="copy-button" onclick="copyToClipboard()">
        <i class="fas fa-copy"></i>
        <span>Copy</span>
    </button>

    <div class="header">
        <h1 class="title">How to Sell <?= htmlspecialchars(ucfirst($prompt)) ?></h1>
        <p class="subtitle">Simple steps to start selling</p>
    </div>

    <div class="container">
        <?php
        $icons = [
            'Basic Product Description' => 'fa-box',
            'Target Customer' => 'fa-users',
            'Simple Marketing Steps' => 'fa-bullhorn',
            'Sales Tips' => 'fa-lightbulb'
        ];

        for ($i = 0; $i < count($sections); $i += 2) {
            $title = trim(preg_replace('/^\d+\.\s+/', '', $sections[$i]));
            $content = isset($sections[$i + 1]) ? trim($sections[$i + 1]) : '';
            $icon = isset($icons[$title]) ? $icons[$title] : 'fa-star';
            ?>
            <div class="card">
                <div class="card-title">
                    <i class="fas <?= $icon ?>"></i>
                    <?= htmlspecialchars($title) ?>
                </div>
                <div class="card-content">
                    <?= nl2br(htmlspecialchars($content)) ?>
                </div>
            </div>
        <?php } ?>
    </div>

    <script>
        function copyToClipboard() {
            const cards = document.querySelectorAll('.card');
            let text = '';
            
            cards.forEach(card => {
                const title = card.querySelector('.card-title').textContent.trim();
                const content = card.querySelector('.card-content').textContent.trim();
                text += `${title}\n\n${content}\n\n`;
            });
            
            navigator.clipboard.writeText(text).then(() => {
                const button = document.querySelector('.copy-button');
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check"></i><span>Copied!</span>';
                setTimeout(() => {
                    button.innerHTML = originalText;
                }, 2000);
            });
        }
    </script>
</body>
</html>
