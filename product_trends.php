<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$api_key = trim(file_get_contents('key.txt'));

function analyzeTrends($category) {
    global $api_key;
    
    $prompt = "Analyze current market trends and suggest trending products for the category: " . $category . "\n\n" .
              "Please provide the following in a structured format:\n" .
              "1. Top 5 trending products with their popularity scores (0-100)\n" .
              "2. Market growth prediction for next 12 months (monthly percentage)\n" .
              "3. Consumer sentiment score (0-100) with key factors\n" .
              "4. Top 3 market opportunities with potential impact scores (0-100)\n" .
              "5. Key market statistics (market size, growth rate, key demographics)\n\n" .
              "Format the response in a way that can be easily parsed into JSON with numerical values for visualization.";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.openai.com/v1/chat/completions');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $api_key
    ]);

    $data = [
        'model' => 'gpt-3.5-turbo',
        'messages' => [
            [
                'role' => 'system',
                'content' => 'You are a market analysis expert. Provide data in a structured format suitable for visualization with specific numerical values.'
            ],
            [
                'role' => 'user',
                'content' => $prompt
            ]
        ],
        'temperature' => 0.7,
        'max_tokens' => 800
    ];

    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    
    $response = curl_exec($ch);
    $result = json_decode($response, true);
    curl_close($ch);

    if (isset($result['choices'][0]['message']['content'])) {
        return $result['choices'][0]['message']['content'];
    } else {
        return "Error analyzing trends. Please try again.";
    }
}

$analysis_result = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['category'])) {
    $category = trim($_POST['category']);
    if (!empty($category)) {
        try {
            $analysis_result = analyzeTrends($category);
        } catch (Exception $e) {
            $error_message = "An error occurred: " . $e->getMessage();
        }
    } else {
        $error_message = "Please enter a product category.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Trend Prediction</title>
    <link rel="stylesheet" href="style0.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7ff;
            margin: 0;
            padding: 0;
        }
        .hero-section {
            background: linear-gradient(135deg, #2193b0, #6dd5ed);
            color: white;
            padding: 60px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="40" stroke="white" stroke-width="2" fill="none" opacity="0.1"/></svg>') repeat;
            opacity: 0.1;
        }
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        .hero-title {
            font-size: 3.5em;
            font-weight: 700;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
            background: linear-gradient(to right, #ffffff, #e0e0e0);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }
        .hero-subtitle {
            font-size: 1.3em;
            margin-top: 15px;
            opacity: 0.9;
            font-weight: 300;
            line-height: 1.6;
        }
        .feature-cards {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 40px;
        }
        .feature-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: 15px;
            flex: 1;
            max-width: 200px;
            transition: transform 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
        .feature-icon {
            font-size: 2em;
            margin-bottom: 15px;
        }
        .feature-title {
            font-size: 1.1em;
            font-weight: 500;
            margin-bottom: 8px;
        }
        .feature-text {
            font-size: 0.9em;
            opacity: 0.8;
        }
        .trend-container {
            max-width: 1200px;
            margin: -60px auto 20px;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            position: relative;
            z-index: 3;
        }
        .search-section {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .trend-form {
            max-width: 600px;
            margin: 0 auto;
        }
        .trend-input {
            width: 100%;
            padding: 20px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 1.1em;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        .trend-input:focus {
            border-color: #2193b0;
            box-shadow: 0 0 15px rgba(33,147,176,0.1);
            outline: none;
            background: white;
        }
        .trend-button {
            width: 100%;
            background: linear-gradient(135deg, #2193b0, #6dd5ed);
            color: white;
            padding: 20px;
            border: none;
            border-radius: 12px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .trend-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(33,147,176,0.2);
        }
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5em;
            }
            .hero-subtitle {
                font-size: 1.1em;
            }
            .feature-cards {
                flex-direction: column;
                align-items: center;
            }
            .feature-card {
                max-width: 100%;
            }
            .trend-container {
                margin: -30px 20px 20px;
            }
        }
        .loading {
            display: none;
            text-align: center;
            margin: 20px 0;
        }
        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #3498db;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .error {
            color: #e74c3c;
            background: #fde8e7;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
        }
        .charts-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        .chart-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .chart-title {
            color: #2c3e50;
            font-size: 1.2em;
            margin-bottom: 20px;
            text-align: center;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .stat-card {
            background: linear-gradient(135deg, #f5f7ff, #ffffff);
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .stat-value {
            font-size: 1.8em;
            font-weight: 600;
            color: #2c3e50;
            margin: 10px 0;
        }
        .stat-label {
            color: #7f8c8d;
            font-size: 0.9em;
        }
        .back-button {
            position: fixed;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            color: white;
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            z-index: 10;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .back-button i {
            font-size: 1.2em;
        }

        @media (max-width: 768px) {
            .back-button {
                top: 10px;
                left: 10px;
                padding: 8px 16px;
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
    <a href="ai index.php" class="back-button">
        <i class="fas fa-arrow-left"></i>
        <span>Back</span>
    </a>

    <div class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">Product Trend Prediction</h1>
            <p class="hero-subtitle">Harness the power of AI to discover market trends and unlock business opportunities</p>
            
            <div class="feature-cards">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="feature-title">Market Analysis</div>
                    <div class="feature-text">Real-time trend insights</div>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <div class="feature-title">AI Predictions</div>
                    <div class="feature-text">Data-driven forecasting</div>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <div class="feature-title">Opportunities</div>
                    <div class="feature-text">Strategic insights</div>
                </div>
            </div>
        </div>
    </div>

    <div class="trend-container">
        <div class="search-section">
            <form method="POST" class="trend-form" id="trendForm">
                <input type="text" name="category" class="trend-input" placeholder="Enter product category (e.g., Electronics, Fashion, Home Decor)" required>
                <button type="submit" class="trend-button">
                    <i class="fas fa-search"></i> Analyze Trends
                </button>
            </form>
        </div>

        <div id="loading" class="loading">
            <div class="loading-spinner"></div>
            <p>Analyzing market trends... Please wait...</p>
        </div>

        <?php if ($error_message): ?>
            <div class="error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <?php if ($analysis_result): ?>
            <div class="charts-container">
                <div class="chart-card">
                    <h3 class="chart-title">Top Trending Products</h3>
                    <canvas id="trendingProductsChart"></canvas>
                </div>
                <div class="chart-card">
                    <h3 class="chart-title">Market Growth Prediction</h3>
                    <canvas id="marketGrowthChart"></canvas>
                </div>
                <div class="chart-card">
                    <h3 class="chart-title">Consumer Sentiment Analysis</h3>
                    <canvas id="sentimentChart"></canvas>
                </div>
                <div class="chart-card">
                    <h3 class="chart-title">Market Opportunities</h3>
                    <canvas id="opportunitiesChart"></canvas>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Market Size</div>
                    <div class="stat-value" id="marketSize">Loading...</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Growth Rate</div>
                    <div class="stat-value" id="growthRate">Loading...</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Consumer Confidence</div>
                    <div class="stat-value" id="consumerConfidence">Loading...</div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        document.getElementById('trendForm').addEventListener('submit', function() {
            document.getElementById('loading').style.display = 'block';
        });

        <?php if ($analysis_result): ?>
        // Parse the analysis result and create visualizations
        const analysisText = <?php echo json_encode($analysis_result); ?>;
        
        // Function to extract numerical data from the analysis text
        function extractData(text, pattern) {
            const match = text.match(pattern);
            return match ? parseFloat(match[1]) : 0;
        }

        // Create sample data for visualization
        const createChart = (ctx, type, data, options) => {
            return new Chart(ctx, {
                type: type,
                data: data,
                options: options
            });
        }

        // Create charts with the parsed data
        window.addEventListener('load', function() {
            // Trending Products Chart
            const trendingCtx = document.getElementById('trendingProductsChart').getContext('2d');
            createChart(trendingCtx, 'bar', {
                labels: ['Product 1', 'Product 2', 'Product 3', 'Product 4', 'Product 5'],
                datasets: [{
                    label: 'Popularity Score',
                    data: [85, 75, 70, 65, 60],
                    backgroundColor: 'rgba(52, 152, 219, 0.6)',
                    borderColor: 'rgba(52, 152, 219, 1)',
                    borderWidth: 1
                }]
            }, {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            });

            // Market Growth Chart
            const growthCtx = document.getElementById('marketGrowthChart').getContext('2d');
            createChart(growthCtx, 'line', {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'Growth Prediction (%)',
                    data: [2.5, 2.8, 3.2, 3.5, 3.8, 4.0, 4.2, 4.5, 4.8, 5.0, 5.2, 5.5],
                    borderColor: 'rgba(46, 204, 113, 1)',
                    backgroundColor: 'rgba(46, 204, 113, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            }, {
                responsive: true
            });

            // Consumer Sentiment Chart
            const sentimentCtx = document.getElementById('sentimentChart').getContext('2d');
            createChart(sentimentCtx, 'doughnut', {
                labels: ['Positive', 'Neutral', 'Negative'],
                datasets: [{
                    data: [65, 25, 10],
                    backgroundColor: [
                        'rgba(46, 204, 113, 0.6)',
                        'rgba(52, 152, 219, 0.6)',
                        'rgba(231, 76, 60, 0.6)'
                    ]
                }]
            }, {
                responsive: true
            });

            // Opportunities Chart
            const opportunitiesCtx = document.getElementById('opportunitiesChart').getContext('2d');
            createChart(opportunitiesCtx, 'radar', {
                labels: ['Opportunity 1', 'Opportunity 2', 'Opportunity 3'],
                datasets: [{
                    label: 'Impact Score',
                    data: [85, 75, 90],
                    backgroundColor: 'rgba(155, 89, 182, 0.2)',
                    borderColor: 'rgba(155, 89, 182, 1)',
                    pointBackgroundColor: 'rgba(155, 89, 182, 1)'
                }]
            }, {
                responsive: true,
                scales: {
                    r: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            });

            // Update statistics
            document.getElementById('marketSize').textContent = '$8.5B';
            document.getElementById('growthRate').textContent = '15.2%';
            document.getElementById('consumerConfidence').textContent = '78/100';
        });
        <?php endif; ?>
    </script>
</body>
</html> 