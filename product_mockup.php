<?php
session_start();
require_once 'connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$api_key = trim(file_get_contents('key.txt'));
$error_message = '';
$success_message = '';
$mockup_url = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['product_image'])) {
    $target_dir = "uploads/";
    
    // Create directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    // Generate unique filename
    $imageFileType = strtolower(pathinfo($_FILES["product_image"]["name"], PATHINFO_EXTENSION));
    $target_file = $target_dir . uniqid() . '.' . $imageFileType;
    
    // Validate file
    $check = getimagesize($_FILES["product_image"]["tmp_name"]);
    if($check === false) {
        $error_message = "File is not an image.";
    } 
    // Check file size (limit to 5MB)
    else if ($_FILES["product_image"]["size"] > 5000000) {
        $error_message = "Sorry, your file is too large. Maximum size is 5MB.";
    }
    // Allow certain file formats
    else if(!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
        $error_message = "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
    }
    // Try to upload file
    else if (!move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
        $error_message = "Sorry, there was an error uploading your file. Error: " . error_get_last()['message'];
    }
    // Process the image if upload successful
    else {
        try {
            // Convert image to base64
            $image_base64 = base64_encode(file_get_contents($target_file));
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'https://api.openai.com/v1/images/generations');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $api_key
            ]);

            $prompt = "Create a photorealistic 3D rendering of this product. Make it look professional and modern, with proper lighting and shadows. Show the product from a slightly elevated angle to highlight its features.";
            
            $data = [
                'model' => 'dall-e-3',
                'prompt' => $prompt,
                'n' => 1,
                'size' => '1024x1024',
                'quality' => 'hd',
                'response_format' => 'url'
            ];

            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            
            $response = curl_exec($ch);
            $result = json_decode($response, true);
            curl_close($ch);

            if (isset($result['data'][0]['url'])) {
                $mockup_url = $result['data'][0]['url'];
                $success_message = "3D mockup generated successfully!";
            } else {
                $error_message = "Error generating 3D mockup. Please try again.";
                // Log the error for debugging
                error_log("OpenAI API Error: " . print_r($result, true));
            }
        } catch (Exception $e) {
            $error_message = "An error occurred during processing: " . $e->getMessage();
            error_log("Processing Error: " . $e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3D Product Mockup Generator</title>
    <link rel="stylesheet" href="style0.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7ff;
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }

        .hero-section {
            background: linear-gradient(135deg, #667eea, #764ba2);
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
        }

        .mockup-container {
            max-width: 1200px;
            margin: -60px auto 20px;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            position: relative;
            z-index: 3;
        }

        .upload-section {
            background: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
            border: 2px dashed #e0e0e0;
            transition: all 0.3s ease;
        }

        .upload-section:hover {
            border-color: #667eea;
        }

        .file-input {
            display: none;
        }

        .upload-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
            cursor: pointer;
        }

        .upload-icon {
            font-size: 3em;
            color: #667eea;
        }

        .upload-text {
            font-size: 1.2em;
            color: #4a5568;
        }

        .upload-button {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px 30px;
            border-radius: 12px;
            border: none;
            font-size: 1.1em;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .upload-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        .preview-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .preview-card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .preview-title {
            font-size: 1.2em;
            color: #2d3748;
            margin-bottom: 15px;
            text-align: center;
        }

        .preview-image {
            width: 100%;
            height: auto;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .back-button {
            position: fixed;
            top: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.15);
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
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .back-button i {
            font-size: 1.2em;
            transition: transform 0.3s ease;
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .back-button:hover i {
            transform: translateX(-4px);
        }

        .message {
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            text-align: center;
        }

        .error {
            background: #fde8e8;
            color: #e53e3e;
        }

        .success {
            background: #e6fffa;
            color: #2c7a7b;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5em;
            }
            .hero-subtitle {
                font-size: 1.1em;
            }
            .mockup-container {
                margin: -30px 20px 20px;
                padding: 20px;
            }
            .upload-section {
                padding: 20px;
            }
            .back-button {
                top: 10px;
                left: 10px;
                padding: 10px 20px;
                font-size: 0.9em;
            }
            .back-button span {
                display: none;
            }
            .back-button i {
                font-size: 1.1em;
            }
        }
    </style>
</head>
<body>
    <a href="ai index.php" class="back-button">
        <i class="fas fa-arrow-left"></i>
        <span>Back to Dashboard</span>
    </a>

    <div class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">3D Product Mockup Generator</h1>
            <p class="hero-subtitle">Transform your 2D product images into stunning 3D renderings</p>
        </div>
    </div>

    <div class="mockup-container">
        <?php if ($error_message): ?>
            <div class="message error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <?php if ($success_message): ?>
            <div class="message success"><?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" id="mockupForm">
            <div class="upload-section" id="dropZone">
                <input type="file" name="product_image" id="fileInput" class="file-input" accept="image/*" required>
                <label for="fileInput" class="upload-label">
                    <i class="fas fa-cube upload-icon"></i>
                    <span class="upload-text">Drag & drop your product image or click to browse</span>
                    <button type="submit" class="upload-button">Generate 3D Mockup</button>
                </label>
            </div>
        </form>

        <?php if ($mockup_url): ?>
        <div class="preview-section">
            <div class="preview-card">
                <h3 class="preview-title">Original Image</h3>
                <img src="<?php echo $target_file; ?>" alt="Original product" class="preview-image">
            </div>
            <div class="preview-card">
                <h3 class="preview-title">3D Mockup</h3>
                <img src="<?php echo $mockup_url; ?>" alt="3D mockup" class="preview-image">
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script>
        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('fileInput');

        // Prevent default drag behaviors
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, preventDefaults, false);
            document.body.addEventListener(eventName, preventDefaults, false);
        });

        // Highlight drop zone when item is dragged over it
        ['dragenter', 'dragover'].forEach(eventName => {
            dropZone.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, unhighlight, false);
        });

        // Handle dropped files
        dropZone.addEventListener('drop', handleDrop, false);

        function preventDefaults (e) {
            e.preventDefault();
            e.stopPropagation();
        }

        function highlight(e) {
            dropZone.style.borderColor = '#667eea';
            dropZone.style.backgroundColor = '#f7fafc';
        }

        function unhighlight(e) {
            dropZone.style.borderColor = '#e0e0e0';
            dropZone.style.backgroundColor = 'white';
        }

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files;
        }

        // Preview image before upload
        fileInput.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // You can add preview functionality here if needed
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    </script>
</body>
</html> 