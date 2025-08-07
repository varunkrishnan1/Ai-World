<?php
require_once 'connection.php';
require __DIR__ . '/vendor/autoload.php';
use Orhanerday\OpenAi\OpenAi;

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Hardcoded API key (same as other files)
$open_ai_key = "your openai api key here";
$open_ai = new OpenAi($open_ai_key);

$success_message = '';
$error_message = '';

// Check if user has authenticated with required platforms
function checkPlatformAuth($conn, $user_id, $platform) {
    $sql = "SELECT * FROM social_media_credentials WHERE user_id = ? AND platform = ? AND token_expires_at > NOW()";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('is', $user_id, $platform);
    $stmt->execute();
    return $stmt->get_result()->num_rows > 0;
}

// Handle social media authentication
if (isset($_GET['platform'])) {
    $platform = $_GET['platform'];
    switch($platform) {
        case 'facebook':
            header("Location: auth/facebook_auth.php");
            exit;
        case 'instagram':
            header("Location: auth/instagram_auth.php");
            exit;
        case 'twitter':
            header("Location: auth/twitter_auth.php");
            exit;
    }
}

// Handle post scheduling
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['schedule_post'])) {
    try {
        $product_description = $_POST['product_description'] ?? '';
        $post_type = $_POST['post_type'] ?? '';
        $platforms = $_POST['platforms'] ?? [];
        $schedule_date = $_POST['schedule_date'] ?? '';
        $schedule_time = $_POST['schedule_time'] ?? '';
        
        // Validate image upload
        $image_path = null;
        if (!isset($_FILES['product_image']) || $_FILES['product_image']['error'] !== UPLOAD_ERR_OK) {
            $error_message = '<div class="alert alert-danger">Please upload a product image.</div>';
        } else {
            // Process image upload
            $upload_dir = 'uploads/';
            $file_extension = strtolower(pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png'];
            
            if (!in_array($file_extension, $allowed_extensions)) {
                $error_message = '<div class="alert alert-danger">Only JPG, JPEG & PNG files are allowed.</div>';
            } else {
                $image_path = $upload_dir . uniqid() . '.' . $file_extension;
                move_uploaded_file($_FILES['product_image']['tmp_name'], $image_path);
            }
        }

        // Validate platform authentication
        foreach ($platforms as $platform) {
            if (!checkPlatformAuth($conn, $_SESSION['user_id'], strtolower($platform))) {
                $error_message = '<div class="alert alert-danger">Please authenticate with ' . $platform . ' first.</div>';
                break;
            }
        }

        if (empty($error_message)) {
            // Generate AI content based on post type
            $prompt = "Create a {$post_type} post for the following product. Make it engaging and suitable for social media:\n" .
                     "Product Description: {$product_description}\n" .
                     "Platform(s): " . implode(", ", $platforms) . "\n" .
                     "Note: Keep it concise, engaging, and include relevant hashtags.";

            $complete = $open_ai->completion([
                'model' => 'gpt-3.5-turbo-instruct',
                'prompt' => $prompt,
                'temperature' => 0.7,
                'max_tokens' => 500,
                'frequency_penalty' => 0,
                'presence_penalty' => 0,
            ]);

            $response = json_decode($complete, true);
            
            if (isset($response['choices'][0]['text'])) {
                $generated_content = trim($response['choices'][0]['text']);
                
                // Store in database with image path
                $scheduled_datetime = date('Y-m-d H:i:s', strtotime("$schedule_date $schedule_time"));
                $platforms_str = implode(',', $platforms);
                
                $sql = "INSERT INTO scheduled_posts (user_id, content, image_path, platforms, scheduled_datetime, status, created_at) 
                        VALUES (?, ?, ?, ?, ?, 'pending', NOW())";
                        
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('issss', $_SESSION['user_id'], $generated_content, $image_path, $platforms_str, $scheduled_datetime);
                
                if ($stmt->execute()) {
                    $success_message = '<div class="alert alert-success">Post scheduled successfully!</div>';
                } else {
                    $error_message = '<div class="alert alert-danger">Failed to schedule post. Please try again.</div>';
                }
            } else {
                $error_message = '<div class="alert alert-danger">Failed to generate content. Please try again.</div>';
            }
        }
    } catch (Exception $e) {
        $error_message = '<div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
}

// Fetch scheduled posts
$scheduled_posts = [];
$sql = "SELECT * FROM scheduled_posts WHERE user_id = ? ORDER BY scheduled_datetime ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $scheduled_posts[] = $row;
}

// Get user's authenticated platforms
$authenticated_platforms = [];
$sql = "SELECT platform, platform_username FROM social_media_credentials WHERE user_id = ? AND token_expires_at > NOW()";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $authenticated_platforms[$row['platform']] = $row['platform_username'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auto-Posting & Scheduling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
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
        .platform-checkbox {
            display: none;
        }
        .platform-label {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 15px;
            margin: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }
        .platform-checkbox:checked + .platform-label {
            background: rgba(99, 102, 241, 0.3);
            border-color: #6366f1;
            transform: translateY(-2px);
        }
        .scheduled-post {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 3px solid #6366f1;
        }
        .scheduled-post .platforms {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        .platform-badge {
            background: rgba(255, 255, 255, 0.1);
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.9em;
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
        .platform-container {
            position: relative;
        }
        .platform-username {
            font-size: 0.8em;
            opacity: 0.8;
            margin-top: 5px;
        }
        .auth-link {
            display: inline-block;
            margin-top: 5px;
            color: #6366f1;
            text-decoration: none;
            font-size: 0.9em;
        }
        .auth-link:hover {
            text-decoration: underline;
            color: #818cf8;
        }
        .platform-label {
            min-width: 120px;
        }
    </style>
</head>
<body>
    <a href="ai index.php" class="back-button">
        ← Back to Home
    </a>
    <div class="container">
        <h1 class="text-center mb-5 animate__animated animate__fadeInDown">Auto-Posting & Scheduling</h1>

        <?php if (!empty($error_message)): ?>
            <div class="animate__animated animate__fadeIn">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success_message)): ?>
            <div class="animate__animated animate__fadeIn">
                <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card animate__animated animate__fadeInUp">
                    <form method="POST" id="schedulerForm" enctype="multipart/form-data">
                        <div class="mb-4">
                            <label for="product_description" class="form-label">Product Description</label>
                            <textarea class="form-control" id="product_description" name="product_description" rows="4" required 
                                    placeholder="Describe your product for content generation..."></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="product_image" class="form-label">Product Image</label>
                            <input type="file" class="form-control" id="product_image" name="product_image" accept="image/jpeg,image/png" required>
                            <small class="text-light">Upload a JPG, JPEG or PNG image of your product</small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Select Platforms</label>
                            <div class="d-flex flex-wrap">
                                <?php foreach(['Facebook', 'Instagram', 'Twitter'] as $platform): ?>
                                    <div class="me-3 platform-container">
                                        <input type="checkbox" class="platform-checkbox" 
                                               id="<?php echo strtolower($platform); ?>" 
                                               name="platforms[]" 
                                               value="<?php echo $platform; ?>"
                                               <?php echo isset($authenticated_platforms[strtolower($platform)]) ? '' : 'disabled'; ?>>
                                        <label class="platform-label" for="<?php echo strtolower($platform); ?>">
                                            <?php echo $platform; ?>
                                            <?php if (isset($authenticated_platforms[strtolower($platform)])): ?>
                                                <div class="platform-username"><?php echo $authenticated_platforms[strtolower($platform)]; ?></div>
                                            <?php else: ?>
                                                <a href="?platform=<?php echo strtolower($platform); ?>" class="auth-link">Connect</a>
                                            <?php endif; ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="post_type" class="form-label">Post Type</label>
                            <select class="form-select" id="post_type" name="post_type" required>
                                <option value="">Select post type</option>
                                <option value="promotional">Promotional</option>
                                <option value="engagement">Engagement</option>
                                <option value="informative">Informative</option>
                                <option value="story">Story Format</option>
                            </select>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="schedule_date" class="form-label">Schedule Date</label>
                                <input type="date" class="form-control" id="schedule_date" name="schedule_date" required>
                            </div>
                            <div class="col-md-6">
                                <label for="schedule_time" class="form-label">Schedule Time</label>
                                <input type="time" class="form-control" id="schedule_time" name="schedule_time" required>
                            </div>
                        </div>

                        <div class="text-center">
                            <button type="submit" name="schedule_post" class="btn btn-primary btn-lg">Schedule Post</button>
                        </div>
                    </form>
                </div>

                <?php if (!empty($scheduled_posts)): ?>
                <div class="mt-5">
                    <h3 class="mb-4">Scheduled Posts</h3>
                    <?php foreach ($scheduled_posts as $post): ?>
                        <div class="scheduled-post">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h5><?php echo date('F j, Y g:i A', strtotime($post['scheduled_datetime'])); ?></h5>
                                    <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
                                    <div class="platforms">
                                        <?php foreach (explode(',', $post['platforms']) as $platform): ?>
                                            <span class="platform-badge"><?php echo htmlspecialchars($platform); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <span class="badge bg-<?php echo $post['status'] === 'pending' ? 'warning' : 'success'; ?>">
                                    <?php echo ucfirst($post['status']); ?>
                                </span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        // Initialize date and time pickers
        flatpickr("#schedule_date", {
            minDate: "today",
            dateFormat: "Y-m-d"
        });

        flatpickr("#schedule_time", {
            enableTime: true,
            noCalendar: true,
            dateFormat: "H:i",
            time_24hr: true
        });
    </script>
</body>
</html> 