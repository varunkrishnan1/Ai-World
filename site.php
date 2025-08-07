<?php

require_once __DIR__.'/vendor/autoload.php';

use Orhanerday\OpenAi\OpenAi;

$openAiKey = 'your openai api key here'; // Replace with your OpenAI API key

// Function to get live success ratios from OpenAI
function getLiveSuccessRatios($openAi, $product, $category) {
    $prompt = "Given a product named '$product' in the category '$category', provide a success ratio (0-100) for marketing this product on the following platforms: Amazon, Flipkart, eBay, Etsy, Shopify, and Facebook Marketplace. Provide the results in a JSON format.";

    $response = $openAi->completion([
        'model' => 'gpt-3.5-turbo-instruct',
        'prompt' => $prompt,
        'temperature' => 0.5,
        'max_tokens' => 100,
        'frequency_penalty' => 0,
        'presence_penalty' => 0,
    ]);

    $result = json_decode($response, true);
    return json_decode($result["choices"][0]["text"], true);
}

$product = $_POST['product'] ?? '';
$category = $_POST['category'] ?? '';

$openAi = new OpenAi($openAiKey);

$recommendations = getLiveSuccessRatios($openAi, $product, $category);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketing Analysis for <?= htmlspecialchars($product) ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --secondary: #3b82f6;
            --background: #f8fafc;
            --surface: #ffffff;
            --text: #1e293b;
            --text-light: #64748b;
            --success: #10b981;
            --shadow: rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--background);
            margin: 0;
            padding: 2rem;
            min-height: 100vh;
            color: var(--text);
            line-height: 1.6;
        }

        .container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
            background: var(--surface);
            border-radius: 16px;
            box-shadow: 0 4px 20px var(--shadow);
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        header {
            text-align: center;
            margin-bottom: 3rem;
        }

        h1 {
            font-size: 2rem;
            margin: 0 0 0.5rem;
            color: var(--text);
            font-weight: 600;
        }

        h2 {
            font-size: 1.5rem;
            color: var(--text);
            margin: 2rem 0 1.5rem;
            font-weight: 500;
        }

        .platform-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .platform-card {
            background: var(--surface);
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.5rem;
            transition: all 0.3s ease;
        }

        .platform-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px var(--shadow);
            border-color: var(--primary);
        }

        .platform-name {
            font-size: 1.1rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .success-rate {
            font-size: 2rem;
            font-weight: 600;
            color: var(--primary);
            margin: 1rem 0;
        }

        .progress-bar {
            width: 100%;
            height: 6px;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
            margin-top: 0.5rem;
        }

        .progress-fill {
            height: 100%;
            background: var(--primary);
            transition: width 1s ease-out;
        }

        .nav-buttons {
            position: fixed;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 1rem;
            z-index: 100;
        }

        .back-button {
            background: var(--primary);
            color: white;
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
            background: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px var(--shadow);
        }

        @media (max-width: 768px) {
            body { padding: 1rem; }
            .container { padding: 1.5rem; }
            .nav-buttons {
                top: 1rem;
                right: 1rem;
            }
            
            .back-button {
                padding: 0.8rem;
            }
            
            .back-button span {
                display: none;
            }
            .platform-grid { grid-template-columns: 1fr; }
        }

        .analytics-section {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid #e2e8f0;
        }

        .chart-container {
            margin-top: 2rem;
            padding: 1.5rem;
            background: var(--surface);
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            height: 400px;
        }

        .platform-grid {
            margin-bottom: 2rem;
        }

        .platform-card {
            position: relative;
            overflow: hidden;
        }

        .platform-icon {
            font-size: 3rem;
            opacity: 0.1;
            position: absolute;
            right: 1rem;
            bottom: 1rem;
            transform: rotate(-15deg);
        }

        .chart-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .chart-tab {
            padding: 0.5rem 1rem;
            border: none;
            background: none;
            cursor: pointer;
            color: var(--text-light);
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .chart-tab.active {
            background: var(--primary);
            color: white;
        }
    </style>
</head>
<body>
    <div class="nav-buttons">
        <a href="dashboard.php" class="back-button">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Dashboard</span>
        </a>
    </div>

    <div class="container">
        <header>
            <h1>Marketing Analysis</h1>
            <p>Success rate analysis for <?= htmlspecialchars($product) ?> in <?= htmlspecialchars($category) ?></p>
        </header>

        <div class="platform-grid">
            <?php if ($recommendations): ?>
                <?php foreach ($recommendations as $platform => $score): ?>
                    <div class="platform-card">
                        <div class="platform-name">
                            <i class="fas fa-<?= strtolower($platform) === 'amazon' ? 'shopping-cart' : 
                                           (strtolower($platform) === 'flipkart' ? 'store' :
                                           (strtolower($platform) === 'ebay' ? 'tags' : 
                                           (strtolower($platform) === 'etsy' ? 'store' : 
                                           (strtolower($platform) === 'shopify' ? 'shopping-bag' : 
                                           (strtolower($platform) === 'facebook marketplace' ? 'facebook' : 'globe'))))) ?>"></i>
                            <?= htmlspecialchars($platform) ?>
                        </div>
                        <div class="success-rate"><?= htmlspecialchars($score) ?>%</div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?= htmlspecialchars($score) ?>%"></div>
                        </div>
                        <div class="platform-icon">
                            <i class="fas fa-<?= strtolower($platform) === 'amazon' ? 'shopping-cart' : 
                                           (strtolower($platform) === 'flipkart' ? 'store' :
                                           (strtolower($platform) === 'ebay' ? 'tags' : 
                                           (strtolower($platform) === 'etsy' ? 'store' : 
                                           (strtolower($platform) === 'shopify' ? 'shopping-bag' : 
                                           (strtolower($platform) === 'facebook marketplace' ? 'facebook' : 'globe'))))) ?>"></i>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="platform-card">
                    <p>No recommendations available at the moment. Please try again later.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="analytics-section">
            <h2>Success Rate Comparison</h2>
            <div class="chart-tabs">
                <button class="chart-tab active" data-chart="bar">Bar Chart</button>
                <button class="chart-tab" data-chart="radar">Radar Chart</button>
                <button class="chart-tab" data-chart="line">Line Chart</button>
            </div>
            <div class="chart-container">
                <canvas id="successChart"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function() {
            // Animate progress bars on load
            setTimeout(() => {
                $('.progress-fill').each(function() {
                    $(this).css('width', $(this).parent().width() * (parseInt($(this).css('width')) / 100));
                });
            }, 200);

            // Card hover effect
            $('.platform-card').hover(
                function() {
                    $(this).css('transform', 'translateY(-2px)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                }
            );

            // Initialize chart data
            const chartData = {
                labels: <?= json_encode(array_keys($recommendations)) ?>,
                datasets: [{
                    label: 'Success Rate (%)',
                    data: <?= json_encode(array_values($recommendations)) ?>,
                    backgroundColor: 'rgba(37, 99, 235, 0.2)',
                    borderColor: 'rgba(37, 99, 235, 1)',
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(37, 99, 235, 1)',
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: 'rgba(37, 99, 235, 1)'
                }]
            };

            // Chart configuration
            const config = {
                type: 'bar',
                data: chartData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100
                        }
                    }
                }
            };

            // Create initial chart
            const ctx = document.getElementById('successChart').getContext('2d');
            let successChart = new Chart(ctx, config);

            // Handle chart type switching
            $('.chart-tab').click(function() {
                $('.chart-tab').removeClass('active');
                $(this).addClass('active');
                
                const chartType = $(this).data('chart');
                successChart.destroy();
                config.type = chartType;
                
                // Adjust options based on chart type
                if (chartType === 'radar') {
                    config.options.scales = {};
                    config.options.scales.r = {
                        beginAtZero: true,
                        max: 100
                    };
                } else {
                    config.options.scales = {
                        y: {
                            beginAtZero: true,
                            max: 100
                        }
                    };
                }
                
                successChart = new Chart(ctx, config);
            });
        });
    </script>
</body>
</html>
