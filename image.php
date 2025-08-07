<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Image Generator</title>
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --bg-color: #f8fafc;
            --card-bg: #ffffff;
            --text-color: #1e293b;
            --border-color: #e2e8f0;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background-color: var(--bg-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-color);
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 30px;
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            transform-style: preserve-3d;
            perspective: 1000px;
            transition: transform 0.3s ease;
            animation: slideIn 0.8s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px) rotateX(-10deg);
            }
            to {
                opacity: 1;
                transform: translateY(0) rotateX(0);
            }
        }

        h1 {
            color: var(--text-color);
            text-align: center;
            font-size: 2em;
            margin-bottom: 30px;
            font-weight: 600;
        }

        #imageForm {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-bottom: 30px;
        }

        label {
            color: var(--text-color);
            font-size: 1.1em;
            margin-bottom: 8px;
        }

        input[type="text"] {
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: white;
            font-size: 1em;
            transition: all 0.2s ease;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            transform: translateZ(10px);
        }

        button[type="submit"] {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 1em;
            cursor: pointer;
            transition: all 0.2s ease;
            font-weight: 500;
            transform: translateZ(0);
        }

        button[type="submit"]:hover {
            background: #1d4ed8;
            transform: translateZ(10px) translateY(-2px);
        }

        .back-button {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #ef4444;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s ease;
            font-size: 0.9em;
        }

        .back-button:hover {
            background: #dc2626;
        }

        .download-button {
            background: var(--primary-color);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s ease;
            margin-top: 20px;
            display: inline-block;
            font-weight: 500;
            animation: buttonPop 0.4s ease-out backwards;
            animation-delay: 0.3s;
        }

        .download-button:hover {
            background: #1d4ed8;
        }

        #imagePreview {
            max-width: 100%;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1);
            margin-top: 20px;
            display: none;
            animation: imageReveal 0.6s ease-out;
        }

        @keyframes imageReveal {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(10px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .loading-spinner {
            display: none;
            width: 40px;
            height: 40px;
            border: 3px solid #e2e8f0;
            border-radius: 50%;
            border-top-color: var(--primary-color);
            animation: spin 0.8s linear infinite;
            margin: 20px auto;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }

        .feature-card {
            padding: 20px;
            text-align: center;
            transform: translateZ(0);
            transition: all 0.3s ease;
            position: relative;
            animation: cardSlideUp 0.6s ease-out backwards;
        }

        .feature-card:hover {
            transform: translateZ(20px) translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        @keyframes cardSlideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .feature-card:nth-child(1) { animation-delay: 0.2s; }
        .feature-card:nth-child(2) { animation-delay: 0.4s; }
        .feature-card:nth-child(3) { animation-delay: 0.6s; }

        .feature-icon {
            font-size: 1.5em;
            color: var(--primary-color);
            margin-bottom: 12px;
        }

        .feature-card h3 {
            margin: 0 0 8px 0;
            font-size: 1.1em;
            color: var(--text-color);
        }

        .feature-card p {
            margin: 0;
            font-size: 0.9em;
            color: #64748b;
        }

        .error-message {
            color: #dc2626;
            background: #fef2f2;
            padding: 12px;
            border-radius: 8px;
            margin-top: 20px;
            text-align: center;
        }

        #output {
            text-align: center;
        }
    </style>
</head>
<body>
    <a href="dashboard.php" class="back-button">
        <i class="fas fa-arrow-left"></i> Back
    </a>
    <div class="container">
        <h1>AI Image Generator</h1>
        <form id="imageForm">
            <label for="prompt">Enter your creative prompt:</label>
            <input type="text" id="prompt" name="prompt" required 
                   placeholder="Describe the image you want to generate...">
            <button type="submit">
                <i class="fas fa-magic"></i> Generate Image
            </button>
        </form>
        
        <div id="output">
            <div class="loading-spinner" id="loadingSpinner"></div>
            <img id="imagePreview" src="" alt="Generated Image">
            <a id="downloadButton" class="download-button" style="display: none;">
                <i class="fas fa-download"></i> Download Image
            </a>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <i class="fas fa-wand-magic-sparkles feature-icon"></i>
                <h3>AI-Powered</h3>
                <p>Advanced AI image generation</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-bolt feature-icon"></i>
                <h3>Fast Results</h3>
                <p>Quick image generation</p>
            </div>
            <div class="feature-card">
                <i class="fas fa-palette feature-icon"></i>
                <h3>Creative Freedom</h3>
                <p>Unlimited possibilities</p>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#imageForm').submit(function(event) {
                event.preventDefault();
                var prompt = $('#prompt').val().trim();

                $('#loadingSpinner').show();
                $('#imagePreview').hide();
                $('#downloadButton').hide();

                $.ajax({
                    url: 'generate_image.php',
                    method: 'POST',
                    data: { prompt: prompt },
                    dataType: 'json',
                    success: function(response) {
                        $('#loadingSpinner').hide();

                        if (response.imageUrl) {
                            $('#imagePreview').attr('src', response.imageUrl)
                                .show()
                                .css('display', 'block');
                            $('#downloadButton')
                                .attr('href', response.imageUrl)
                                .attr('download', 'generated_image.png')
                                .show();
                        } else {
                            $('#output').html('<div class="error-message"><i class="fas fa-exclamation-circle"></i> Error generating image</div>');
                        }
                    },
                    error: function() {
                        $('#loadingSpinner').hide();
                        $('#output').html('<div class="error-message"><i class="fas fa-exclamation-circle"></i> Error generating image</div>');
                    }
                });
            });

            // Add 3D tilt effect
            $('.container').on('mousemove', function(e) {
                const rect = $(this)[0].getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = (y - centerY) / 50;
                const rotateY = -(x - centerX) / 50;
                
                $(this).css('transform', `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`);
            });

            $('.container').on('mouseleave', function() {
                $(this).css('transform', 'perspective(1000px) rotateX(0) rotateY(0)');
            });

            // Add subtle hover effect to feature cards
            $('.feature-card').hover(
                function() {
                    $(this).css('transform', 'translateZ(20px) translateY(-5px)');
                },
                function() {
                    $(this).css('transform', 'translateZ(0)');
                }
            );
        });
    </script>
</body>
</html>
