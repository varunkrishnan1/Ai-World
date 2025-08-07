<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AI Marketing Suite</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --secondary: #3b82f6;
            --accent: rgba(37, 99, 235, 0.1);
            --background: #f8fafc;
            --surface: #ffffff;
            --text: #1e293b;
            --sidebar: #1e293b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: var(--background);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .welcome-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--primary);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            animation: welcomeFade 3s forwards;
        }

        .welcome-text {
            color: white;
            font-size: 3rem;
            font-weight: 700;
            opacity: 0;
            transform: translateY(30px);
            animation: welcomeText 2s forwards;
        }

        @keyframes welcomeFade {
            0%, 80% { opacity: 1; visibility: visible; }
            100% { opacity: 0; visibility: hidden; }
        }

        @keyframes welcomeText {
            0% { opacity: 0; transform: translateY(30px); }
            20%, 80% { opacity: 1; transform: translateY(0); }
            100% { opacity: 0; transform: translateY(-30px); }
        }

        .header {
            background: var(--surface);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 100;
            transform-style: preserve-3d;
        }

        .header h2 {
            color: var(--text);
            font-weight: 700;
        }

        .header h2 span {
            color: var(--primary);
        }

        .logout-btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            transform-style: preserve-3d;
        }

        .logout-btn:hover {
            transform: translateY(-2px) translateZ(20px);
            background: var(--secondary);
            box-shadow: 0 4px 12px var(--accent);
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 80px;
            bottom: 0;
            width: 250px;
            background: var(--sidebar);
            padding: 2rem;
            transform-style: preserve-3d;
        }

        .sidebar--items {
            list-style: none;
            padding: 0;
        }

        .sidebar--items li {
            margin-bottom: 1rem;
        }

        .sidebar--items a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 1rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            transform-style: preserve-3d;
        }

        .sidebar--items a:hover, .sidebar--items a.active {
            background: var(--primary);
            transform: translateZ(20px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .main--container {
            margin-left: 250px;
            margin-top: 80px;
            padding: 2rem;
            transform-style: preserve-3d;
        }

        .section {
            background: var(--surface);
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            display: none;
            animation: sectionFade 0.6s ease-out;
            transform-style: preserve-3d;
        }

        @keyframes sectionFade {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .section.active {
            display: block;
        }

        .title {
            color: var(--text);
            margin-bottom: 2rem;
            font-weight: 700;
        }

        .form {
            background: linear-gradient(145deg, #ffffff, #f3f4f6);
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            transform-style: preserve-3d;
            transition: all 0.3s ease;
        }

        .form:hover {
            transform: translateY(-5px) translateZ(10px);
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        }

        .input-group {
            position: relative;
            margin-bottom: 2rem;
        }

        .form-label {
            position: absolute;
            left: 1rem;
            top: -0.5rem;
            background: white;
            padding: 0 0.5rem;
            color: var(--primary);
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .form-control {
            height: 3.5rem;
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            width: 100%;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--accent);
            transform: translateY(-2px);
        }

        .form-control:focus + .form-label {
            color: var(--primary);
            transform: translateY(-2px);
        }

        .btn {
            background: var(--primary);
            color: white;
            border: none;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn:hover {
            background: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px var(--accent);
        }

        #userList p {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: var(--surface);
            border-radius: 8px;
            margin-bottom: 0.5rem;
            transition: all 0.3s ease;
        }

        #userList p:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        #userList button {
            background: #ef4444;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        #userList button:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        /* Enhanced User List Styling */
        .user-list {
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        }

        .user-card {
            background: white;
            padding: 1.5rem;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
            transform-style: preserve-3d;
        }

        .user-card:hover {
            transform: translateY(-5px) translateZ(20px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
        }

        .delete-btn {
            background: #fee2e2;
            color: #ef4444;
            border: none;
            padding: 0.8rem 1.2rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .delete-btn:hover {
            background: #ef4444;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.2);
        }

        /* Enhanced Feedback Section */
        .feedback-container {
            display: grid;
            gap: 2rem;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            padding: 1rem;
        }

        .feedback-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            transition: all 0.3s ease;
            transform-style: preserve-3d;
            position: relative;
            overflow: hidden;
        }

        .feedback-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }

        .feedback-card:hover {
            transform: translateY(-10px) rotateX(2deg);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .feedback-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f1f5f9;
        }

        .feedback-user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .feedback-avatar {
            width: 50px;
            height: 50px;
            background: var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary);
            transition: all 0.3s ease;
        }

        .feedback-card:hover .feedback-avatar {
            transform: scale(1.1) rotateY(180deg);
            background: var(--primary);
            color: white;
        }

        .feedback-user {
            font-weight: 700;
            color: var(--text);
            font-size: 1.1rem;
            margin-bottom: 0.2rem;
        }

        .feedback-date {
            color: var(--text-light);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .feedback-rating {
            color: #fbbf24;
            font-size: 1.1rem;
        }

        .feedback-content {
            position: relative;
            color: var(--text);
            line-height: 1.6;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 12px;
        }

        .quote-icon {
            position: absolute;
            top: -10px;
            left: -10px;
            font-size: 1.5rem;
            color: var(--primary);
            opacity: 0.2;
        }

        .feedback-actions {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .feedback-btn {
            flex: 1;
            padding: 0.8rem;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .reply-btn {
            background: var(--accent);
            color: var(--primary);
        }

        .reply-btn:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        .archive-btn {
            background: #fee2e2;
            color: #ef4444;
        }

        .archive-btn:hover {
            background: #ef4444;
            color: white;
            transform: translateY(-2px);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .feedback-card {
            animation: fadeInUp 0.5s ease-out forwards;
        }

        /* Animation Classes */
        .fade-up {
            animation: fadeUp 0.6s ease-out forwards;
        }

        .slide-in {
            animation: slideIn 0.6s ease-out forwards;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .user-list-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .user-list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .user-list-item:last-child {
            border-bottom: none;
        }

        .user-list-item:hover {
            background: #f8fafc;
            transform: translateX(10px);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--accent);
            color: var(--primary);
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }

        .user-list-item:hover .user-avatar {
            transform: scale(1.1);
            background: var(--primary);
            color: white;
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            color: var(--text);
        }

        .user-email {
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .delete-btn {
            background: #fee2e2;
            color: #ef4444;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            opacity: 0.7;
        }

        .user-list-item:hover .delete-btn {
            opacity: 1;
        }

        .delete-btn:hover {
            background: #ef4444;
            color: white;
            transform: scale(1.1);
        }

        /* Add animation for new items */
        .user-list-item {
            animation: slideIn 0.3s ease-out forwards;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>
</head>
<body>
    <!-- Welcome Animation -->
    <div class="welcome-overlay">
        <h1 class="welcome-text">Welcome Home, Admin! 👋</h1>
    </div>

    <!-- Rest of your existing HTML structure -->
    <!-- Add data-aos attributes to elements for scroll animations -->
    <section class="header">
        <div>
            <h2><span>Admin</span> Panel</h2>
        </div>
        <button class="logout-btn" onclick="location.href='admin index.php'">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </section>

    <!-- Add this after the header section -->
    <section class="main">
        <div class="sidebar">
            <ul class="sidebar--items">
                <li>
                    <a href="#" class="active" onclick="showSection('addUser')" data-aos="fade-right" data-aos-delay="100">
                        <span class="icon"><i class="fas fa-user-plus"></i></span>
                        <div class="sidebar--item">Add User</div>
                    </a>
                </li>
                <li>
                    <a href="#" onclick="showSection('deleteUser')" data-aos="fade-right" data-aos-delay="200">
                        <span class="icon"><i class="fas fa-user-minus"></i></span>
                        <div class="sidebar--item">Delete User</div>
                    </a>
                </li>
                <li>
                    <a href="#" onclick="showSection('feedback')" data-aos="fade-right" data-aos-delay="300">
                        <span class="icon"><i class="fas fa-comments"></i></span>
                        <div class="sidebar--item">Read Feedback</div>
                    </a>
                </li>
            </ul>
        </div>

        <div class="main--container">
            <div id="addUser" class="section">
                <div class="section--title">
                    <h3 class="title">Add User</h3>
                </div>
                <form class="form" action="add_user.php" method="post" data-aos="fade-up">
                    <div class="input-group" data-aos="fade-up" data-aos-delay="100">
                        <input type="text" class="form-control" name="name" required autocomplete="off">
                        <label class="form-label">Full Name</label>
                    </div>

                    <div class="input-group" data-aos="fade-up" data-aos-delay="200">
                        <input type="email" class="form-control" name="username" required autocomplete="off">
                        <label class="form-label">Email Address</label>
                    </div>

                    <div class="input-group" data-aos="fade-up" data-aos-delay="300">
                        <input type="password" class="form-control" name="password" required autocomplete="off">
                        <label class="form-label">Password</label>
                    </div>

                    <button type="submit" name="register" class="btn" data-aos="fade-up" data-aos-delay="400">
                        <i class="fas fa-user-plus"></i> Add New User
                    </button>
                </form>
            </div>

            <div id="deleteUser" class="section">
                <div class="section--title">
                    <h3 class="title">Manage Users</h3>
                </div>
                <div class="user-list-container" data-aos="fade-up">
                    <?php
                        require_once 'connection.php';
                        $sql = "SELECT * FROM tbl_user";
                        $result = mysqli_query($conn, $sql);

                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<div class='user-list-item' data-aos='fade-up'>
                                    <div class='user-info'>
                                        <div class='user-avatar'>
                                            <i class='fas fa-user-circle'></i>
                                        </div>
                                        <div class='user-details'>
                                            <div class='user-name'>" . $row['name'] . "</div>
                                            <div class='user-email'>" . $row['username'] . "</div>
                                        </div>
                                    </div>
                                    <button class='delete-btn' onclick=\"deleteUser(" . $row['id'] . ")\">
                                        <i class='fas fa-trash'></i>
                                    </button>
                                </div>";
                        }
                    ?>
                </div>
            </div>

            <div id="feedback" class="section">
                <div class="section--title">
                    <h3 class="title">User Feedback</h3>
                </div>
                <div class="feedback-container" data-aos="fade-up">
                    <?php
                    // Assuming read_feedback.php returns feedback data
                    $feedbacks = include 'read_feedback.php';
                    foreach ($feedbacks as $feedback) {
                        echo "<div class='feedback-card' data-aos='fade-up'>
                                <div class='feedback-header'>
                                    <div class='feedback-user-info'>
                                        <div class='feedback-avatar'>
                                            <i class='fas fa-user-circle'></i>
                                        </div>
                                        <div class='feedback-user-details'>
                                            <div class='feedback-user'>" . $feedback['user'] . "</div>
                                            <div class='feedback-date'>
                                                <i class='fas fa-clock'></i> " . $feedback['date'] . "
                                            </div>
                                        </div>
                                    </div>
                                    <div class='feedback-rating'>
                                        <i class='fas fa-star'></i>
                                        <i class='fas fa-star'></i>
                                        <i class='fas fa-star'></i>
                                        <i class='fas fa-star'></i>
                                        <i class='fas fa-star-half-alt'></i>
                                    </div>
                                </div>
                                <div class='feedback-content'>
                                    <i class='fas fa-quote-left quote-icon'></i>
                                    " . $feedback['message'] . "
                                </div>
                                <div class='feedback-actions'>
                                    <button class='feedback-btn reply-btn'>
                                        <i class='fas fa-reply'></i> Reply
                                    </button>
                                    <button class='feedback-btn archive-btn'>
                                        <i class='fas fa-archive'></i> Archive
                                    </button>
                                </div>
                            </div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize AOS
            AOS.init({
                duration: 1000,
                once: true
            });

            // Show initial section
            showSection('addUser');

            // 3D effect for cards
            $('.section').on('mousemove', function(e) {
                const card = $(this);
                const rect = card[0].getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;
                
                const centerX = rect.width / 2;
                const centerY = rect.height / 2;
                
                const rotateX = ((y - centerY) / 100) * -1;
                const rotateY = (x - centerX) / 100;
                
                card.css('transform', `
                    perspective(1000px) 
                    rotateX(${rotateX}deg) 
                    rotateY(${rotateY}deg)
                    translateZ(10px)
                `);
            });

            $('.section').on('mouseleave', function() {
                $(this).css('transform', 'none');
            });

            // Smooth section switching
            $('a[onclick^="showSection"]').click(function(e) {
                e.preventDefault();
                const section = $(this).attr('onclick').match(/'(.*?)'/)[1];
                showSection(section);
            });
        });

        function showSection(sectionId) {
            $('.section').removeClass('active').fadeOut(300);
            setTimeout(() => {
                $(`#${sectionId}`).addClass('active').fadeIn(300);
            }, 300);

            // Update active state in sidebar
            $('.sidebar--items a').removeClass('active');
            $(`a[onclick="showSection('${sectionId}')"]`).addClass('active');
        }
    </script>
</body>
</html>
