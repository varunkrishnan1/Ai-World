<!DOCTYPE html>
<html lang="en">

<head>
  <title>Feedback - AI Marketing Suite</title>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS v5.2.1 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
  <link rel="stylesheet" href="style10.css">

  <!-- AOS Library CSS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.css" rel="stylesheet">

  <!-- Custom CSS for animations -->
  <style>
    :root {
      --primary: #2563eb;
      --secondary: #3b82f6;
      --background: #f8fafc;
      --surface: #ffffff;
      --text: #1e293b;
      --accent: rgba(37, 99, 235, 0.1);
    }

    body {
      background: linear-gradient(135deg, var(--background), #eef2ff);
      min-height: 100vh;
      font-family: 'Poppins', sans-serif;
    }

    .feedback-section {
      padding: 2rem;
      min-height: 100vh;
      display: flex;
      align-items: center;
    }

    .card {
      background: var(--surface);
      border: none;
      border-radius: 24px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      transform-style: preserve-3d;
      transition: all 0.3s ease;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    .card-body {
      padding: 3rem 2rem;
    }

    .form-title {
      color: var(--text);
      font-weight: 700;
      margin-bottom: 2rem;
      text-align: center;
      font-size: 2.5rem;
    }

    .form-control {
      height: 3.5rem;
      border: 2px solid #e2e8f0;
      border-radius: 16px;
      padding: 1rem 1.5rem;
      font-size: 1rem;
      transition: all 0.3s ease;
      background: var(--surface);
    }

    .form-control:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 4px var(--accent);
      transform: translateY(-2px);
    }

    .input-group {
      position: relative;
      margin-bottom: 2rem;
    }

    .input-icon {
      position: absolute;
      right: 1rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text);
      opacity: 0.5;
      transition: all 0.3s ease;
    }

    .form-control:focus + .input-icon {
      color: var(--primary);
      opacity: 1;
    }

    .message-input {
      height: 6rem !important;
      resize: none;
    }

    .submit-btn {
      background: var(--primary);
      color: white;
      border: none;
      border-radius: 16px;
      padding: 1rem 2rem;
      font-weight: 600;
      letter-spacing: 0.5px;
      transition: all 0.3s ease;
      width: 100%;
    }

    .submit-btn:hover {
      background: var(--secondary);
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
    }

    .feedback-image {
      transform-style: preserve-3d;
      transition: transform 0.3s ease;
    }

    .feedback-image:hover {
      transform: translateZ(20px) rotateY(-5deg);
    }

    .back-button {
      position: fixed;
      top: 20px;
      left: 20px;
      background: var(--surface);
      color: var(--text);
      padding: 10px 20px;
      border-radius: 12px;
      text-decoration: none;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 8px;
      z-index: 1000;
    }

    .back-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      color: var(--primary);
    }

    @media (max-width: 768px) {
      .card-body { padding: 2rem 1rem; }
      .form-title { font-size: 2rem; }
    }

    .password-toggle {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text);
        opacity: 0.5;
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 10;
    }

    .password-toggle:hover {
        opacity: 1;
        color: var(--primary);
    }

    .input-group.password-field .input-icon {
        right: 3rem;
    }
  </style>
</head>

<body>
  <a href="index.php" class="back-button">
    <i class="fas fa-arrow-left"></i>
    <span>Back to Home</span>
  </a>

  <section class="feedback-section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-10">
          <div class="card" data-aos="fade-up">
            <div class="card-body">
              <div class="row">
                <div class="col-lg-6 order-lg-2 mb-4 mb-lg-0">
                  <img src="asset1/bg.jpg" class="img-fluid feedback-image" alt="Feedback" data-aos="fade-left">
                </div>
                <div class="col-lg-6 order-lg-1">
                  <h1 class="form-title" data-aos="fade-down">Share Your Feedback</h1>
                  <form action="add feed.php" method="post">
                    <div class="input-group" data-aos="fade-up" data-aos-delay="100">
                      <input type="text" class="form-control" name="name" required placeholder="Your Name">
                      <i class="fas fa-user input-icon"></i>
                    </div>

                    <div class="input-group" data-aos="fade-up" data-aos-delay="200">
                      <input type="email" class="form-control" name="username" required placeholder="Your Email">
                      <i class="fas fa-envelope input-icon"></i>
                    </div>

                    <div class="input-group password-field" data-aos="fade-up" data-aos-delay="300">
                      <input type="password" class="form-control" name="password" id="password" required placeholder="Your Password">
                      <i class="fas fa-lock input-icon"></i>
                      <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                    </div>

                    <div class="input-group" data-aos="fade-up" data-aos-delay="400">
                      <textarea class="form-control message-input" name="message" required placeholder="Your Message"></textarea>
                      <i class="fas fa-comment input-icon"></i>
                    </div>

                    <button type="submit" name="feedback" class="submit-btn" data-aos="fade-up" data-aos-delay="500">
                      <i class="fas fa-paper-plane"></i> Send Feedback
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Bootstrap JavaScript Libraries -->
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.min.js" integrity="sha384-7VPbUDkoPSGFnVtYi0QogXtr74QeVeeIs99Qfg5YCF+TidwNdjvaKZX19NZ/e6oz" crossorigin="anonymous"></script>

  <!-- AOS Library JS -->
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.1/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 1000,
      once: true
    });

    // Add 3D effect on card hover
    $('.card').on('mousemove', function(e) {
      const card = $(this);
      const rect = card[0].getBoundingClientRect();
      const x = e.clientX - rect.left;
      const y = e.clientY - rect.top;
      
      const centerX = rect.width / 2;
      const centerY = rect.height / 2;
      
      const rotateX = ((y - centerY) / 50) * -1;
      const rotateY = (x - centerX) / 50;
      
      card.css('transform', `
        perspective(1000px) 
        rotateX(${rotateX}deg) 
        rotateY(${rotateY}deg)
        translateZ(10px)
      `);
    });

    $('.card').on('mouseleave', function() {
      $(this).css('transform', 'translateY(-5px)');
    });

    // Password toggle functionality
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');

    togglePassword.addEventListener('click', function (e) {
        // Toggle the type attribute
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        
        // Toggle the icon
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
  </script>
</body>

</html>
