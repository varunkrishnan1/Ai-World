<?php
require_once 'connection.php';
require __DIR__ . '/vendor/autoload.php';
use Orhanerday\OpenAi\OpenAi;

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Hardcoded API key
$open_ai_key = "your openai api key here";
$open_ai = new OpenAi($open_ai_key);

$recommendation_result = '';
$error_message = '';

// Handle influencer recommendation request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['find_influencers'])) {
    try {
        $product_description = $_POST['product_description'] ?? '';
        $target_audience = $_POST['target_audience'] ?? '';
        $budget = $_POST['budget'] ?? '';
        
        if (empty($product_description)) {
            $error_message = '<div class="alert alert-danger">Please provide a product description.</div>';
        } elseif (empty($target_audience)) {
            $error_message = '<div class="alert alert-danger">Please provide target audience information.</div>';
        } elseif (empty($budget)) {
            $error_message = '<div class="alert alert-danger">Please select a budget range.</div>';
        } else {
            $prompt = "As an AI marketing expert, suggest 5 real and currently active Indian social media influencers for the following product. Only include verified, existing influencers with real channels and verifiable reach. Format the response in a clean, structured way:\n" .
                     "Product Description: $product_description\n" .
                     "Target Audience: $target_audience\n" .
                     "Budget Range: $budget\n" .
                     "For each influencer, provide in a structured format:\n" .
                     "1. Name (real, existing influencer only)\n" .
                     "2. Platform (YouTube/Instagram/Telegram) with actual channel\n" .
                     "3. Real channel link or handle\n" .
                     "4. Actual audience demographics based on their content\n" .
                     "5. Estimated reach with 📊 (based on real subscriber/follower count)\n" .
                     "6. Estimated promotion cost in Indian Rupees (₹) based on market rates\n" .
                     "Note: Only include real, active Indian influencers with verifiable presence. Provide accurate costs in Indian Rupees (₹). Do not generate fictional influencers or estimates.";

            $complete = $open_ai->completion([
                'model' => 'gpt-3.5-turbo-instruct',
                'prompt' => $prompt,
                'temperature' => 0.7,
                'max_tokens' => 1500,
                'frequency_penalty' => 0,
                'presence_penalty' => 0,
            ]);

            $response = json_decode($complete, true);
            
            if (isset($response['choices'][0]['text'])) {
                $raw_text = $response['choices'][0]['text'];
                
                // Basic validation to check for realistic content
                if (strpos($raw_text, 'youtube.com') !== false || 
                    strpos($raw_text, 'instagram.com') !== false || 
                    preg_match('/\@[\w\._]+/', $raw_text)) {
                    
                    // Process the text to add HTML formatting
                    $processed_text = preg_replace(
                        [
                            '/Estimated reach:/i',
                            '/Cost:/i',
                            '/\b([\d,]+)\s*subscribers\b/i',
                            '/₹\s*([\d,]+)/i'
                        ],
                        [
                            '📊 Estimated reach:',
                            '💰 Cost:',
                            '<span class="subscriber-count">$1 subscribers</span>',
                            '<span class="price-tag">₹$1</span>'
                        ],
                        $raw_text
                    );
                    
                    // Clean any broken/corrupted emojis
                    $processed_text = preg_replace('/[\x{10000}-\x{10FFFF}]/u', '', $processed_text);
                    
                    $recommendation_result = nl2br($processed_text);
                } else {
                    $error_message = '<div class="alert alert-danger">Unable to find real influencer data. Please try again.</div>';
                }
            } else {
                $error_message = '<div class="alert alert-danger">Unexpected API response format</div>';
            }
        }
    } catch (Exception $e) {
        $error_message = '<div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Influencer Recommendations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #1a1c2c, #4a569d);
            min-height: 100vh;
            color: #fff;
        }
        .container {
            padding-top: 50px;
            padding-bottom: 50px;
        }
        .card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            border-radius: 10px;
        }
        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            border-color: rgba(255, 255, 255, 0.3);
            box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.1);
        }
        .btn-primary {
            background: linear-gradient(45deg, #6b5ce7, #8e44ad);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .result-card {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 15px;
            padding: 30px;
            margin-top: 30px;
            animation: fadeInUp 1s ease;
            backdrop-filter: blur(10px);
        }
        .influencer-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
            animation: slideInUp 0.5s ease;
        }
        .influencer-card:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(99, 102, 241, 0.5);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .platform-icon {
            display: none;
        }
        .platform-info {
            display: flex;
            align-items: center;
            margin: 10px 0;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            font-weight: 600;
            color: #a5b4fc;
        }
        .platform-name {
            font-weight: bold;
            color: #818cf8;
        }
        .subscriber-count {
            color: #6ee7b7;
            font-weight: bold;
            display: inline-block;
            margin: 5px 0;
        }
        .price-tag {
            color: #fcd34d;
            font-weight: bold;
            display: inline-block;
            margin: 5px 0;
        }
        .recommendations {
            max-height: 70vh;
            overflow-y: auto;
            padding-right: 15px;
            scroll-behavior: smooth;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.3) transparent;
        }
        .recommendations::-webkit-scrollbar {
            width: 8px;
        }
        .recommendations::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }
        .recommendations::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 4px;
        }
        .recommendations::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.4);
        }
        @keyframes slideInUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        .loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            backdrop-filter: blur(5px);
        }
        .loading-content {
            text-align: center;
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        .loading-spinner {
            width: 80px;
            height: 80px;
            border: 8px solid #f3f3f3;
            border-top: 8px solid #6366f1;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        
        /* New styles for better content organization */
        .influencer-name {
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 15px;
            color: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            padding-bottom: 10px;
        }
        .influencer-detail {
            margin: 12px 0;
            line-height: 1.8;
            color: #ffffff;
            padding: 10px 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            letter-spacing: 0.3px;
        }
        .stats-box {
            background: rgba(0, 0, 0, 0.2);
            padding: 12px 18px;
            border-radius: 10px;
            margin: 12px 0;
            color: #ffffff;
            border-left: 3px solid var(--primary, #6366f1);
        }
        .back-button {
            position: fixed;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 10px 20px;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        .back-button:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
            color: #fff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .back-button:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>
    <a href="ai index.php" class="back-button">
        ← Back to Home
    </a>
    <div class="container">
        <h1 class="text-center mb-5 animate__animated animate__fadeInDown">AI Influencer Recommendations</h1>

        <?php if (!empty($error_message)): ?>
            <div class="animate__animated animate__fadeIn">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card animate__animated animate__fadeInUp">
                    <form method="POST" id="recommendationForm">
                        <div class="mb-4">
                            <label for="product_description" class="form-label">Product Description</label>
                            <textarea class="form-control" id="product_description" name="product_description" rows="4" required 
                                    placeholder="Describe your product, including its features, benefits, and unique selling points..."></textarea>
                        </div>
                        
                        <div class="mb-4">
                            <label for="target_audience" class="form-label">Target Audience</label>
                            <textarea class="form-control" id="target_audience" name="target_audience" rows="3" required
                                    placeholder="Describe your target audience demographics, interests, and preferences..."></textarea>
                        </div>
                        
                        <div class="mb-4">
                            <label for="budget" class="form-label">Budget Range</label>
                            <select class="form-select" id="budget" name="budget" required>
                                <option value="">Select your budget range</option>
                                <option value="₹100-₹5000">₹100-₹5000</option>
                                <option value="₹5000-₹15000">₹5000-₹15000</option>
                                <option value="₹15000-₹50000">₹15000-₹50000</option>
                                <option value="₹50000+">₹50000+</option>
                            </select>
                        </div>
                        
                        <div class="text-center">
                            <button type="submit" name="find_influencers" class="btn btn-primary btn-lg">Find Influencers</button>
                        </div>
                    </form>
                </div>

                <div class="loading">
                    <div class="loading-content">
                        <div class="loading-spinner"></div>
                        <p class="mt-3 h4">Analyzing and finding the best influencers for your product...</p>
                        <p class="text-muted">This may take a few moments</p>
                    </div>
                </div>

                <?php if (!empty($recommendation_result)): ?>
                <div class="result-card">
                    <h3 class="mb-4">Recommended Influencers</h3>
                    <div class="recommendations">
                        <?php 
                        // Split the recommendations into individual influencer cards
                        $influencers = preg_split('/(?=\d\.\s)/', $recommendation_result, -1, PREG_SPLIT_NO_EMPTY);
                        foreach ($influencers as $influencer) {
                            // Process each influencer's content
                            $content = trim($influencer);
                            
                            // Extract the name (assuming it's the first line after the number)
                            preg_match('/\d\.\s*([^\n]+)/', $content, $name_matches);
                            $name = isset($name_matches[1]) ? $name_matches[1] : '';
                            
                            echo '<div class="influencer-card">';
                            echo '<div class="influencer-name">' . $name . '</div>';
                            
                            // Split content into sections and format them
                            $sections = explode("\n", $content);
                            foreach ($sections as $section) {
                                $section = trim($section);
                                if (empty($section) || strpos($section, $name) !== false) continue;
                                
                                if (strpos($section, 'Platform:') !== false || 
                                    strpos($section, 'YouTube') !== false || 
                                    strpos($section, 'Instagram') !== false || 
                                    strpos($section, 'Telegram') !== false) {
                                    // Format platform text with YouTube emoji only
                                    $section = preg_replace(
                                        [
                                            '/Platform:\s*/i',
                                            '/\b(YouTube)\b/i',
                                            '/\b(Instagram|Telegram)\b/i'
                                        ],
                                        [
                                            'Platform: ',
                                            '📺 <span class="platform-name">$1</span>',
                                            '<span class="platform-name">$1</span>'
                                        ],
                                        $section
                                    );
                                    echo '<div class="platform-info">' . $section . '</div>';
                                }
                                else if (strpos($section, 'Estimated reach:') !== false || 
                                        strpos($section, 'Cost:') !== false) {
                                    echo '<div class="stats-box">' . $section . '</div>';
                                }
                                else {
                                    echo '<div class="influencer-detail">' . $section . '</div>';
                                }
                            }
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('recommendationForm').addEventListener('submit', function() {
            document.querySelector('.loading').style.display = 'flex';
        });
    </script>
</body>
</html> 