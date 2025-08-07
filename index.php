<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI WORLD - Next Generation Marketing</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap');

        :root {
            --primary: #5247B9;
            --secondary: #3B3291;
            --accent: #86A8DB;
            --background: #D2E2FB;
            --text: #1E293B;
            --light: #FFFFFF;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
        }

        body {
            overflow-x: hidden;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 100px;
            padding: 0 5%;
            position: fixed;
            width: 100%;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        header.scrolled {
            height: 80px;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        header.scrolled nav a {
            color: var(--text);
        }

        .logo {
            font-size: 2rem;
            font-weight: 800;
            color: var(--light);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        header.scrolled .logo {
            color: var(--primary);
        }

        header nav {
            display: flex;
            gap: 30px;
        }

        header nav a {
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 99px;
            transition: 0.3s;
            color: var(--light);
        }

        header nav a.active, header nav a:hover {
            background: var(--primary);
            color: white;
        }

        .home {
            min-height: 100vh;
            background: linear-gradient(135deg, #4158D0, #C850C0);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding-top: 80px;
        }

        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .title-container {
            text-align: center;
            color: white;
            z-index: 2;
            transform-style: preserve-3d;
            perspective: 1000px;
        }

        .title {
            font-size: 5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            animation: floatTitle 3s ease-in-out infinite;
        }

        .subtitle {
            font-size: 1.5rem;
            opacity: 0.9;
        }

        @keyframes floatTitle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .scroll-indicator {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            color: white;
            font-size: 2rem;
            animation: bounce 2s infinite;
            cursor: pointer;
            z-index: 2;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-20px); }
            60% { transform: translateY(-10px); }
        }

        .about, .contact {
            padding: 100px 10%;
            background: var(--light);
            position: relative;
            z-index: 2;
        }

        .section-title {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 2rem;
            text-align: center;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .team-member {
            text-align: center;
            padding: 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .team-member:hover {
            transform: translateY(-10px);
        }

        .contact-info {
            text-align: center;
            max-width: 600px;
            margin: 0 auto;
        }

        .contact-item {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            margin: 1.5rem 0;
            font-size: 1.2rem;
        }

        .contact-item i {
            color: var(--primary);
            font-size: 1.5rem;
        }

        footer {
            background: var(--secondary);
            color: white;
            text-align: center;
            padding: 2rem;
        }

        @media (max-width: 768px) {
            .title { font-size: 3rem; }
            .subtitle { font-size: 1.2rem; }
            header nav { display: none; }
        }
    </style>
</head>
<body>
    <header>
        <a href="#" class="logo">AI WORLD</a>
        <nav>
            <a href="#home" class="active">Home</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
            <a href="index1.php">User Registration</a>
            <a href="admin index.php">Admin</a>
            <a href="feedback.php">Feedback</a>
        </nav>
    </header>

    <section id="home" class="home">
        <div class="particles" id="particles-js"></div>
        <div class="title-container" data-aos="fade-up">
            <h1 class="title">AI WORLD</h1>
            <p class="subtitle">Revolutionizing Marketing with Artificial Intelligence</p>
        </div>
        <a href="#about" class="scroll-indicator">
            <i class="fas fa-chevron-down"></i>
        </a>
    </section>

    <section id="about" class="about">
        <h2 class="section-title" data-aos="fade-up">About Us</h2>
        <div class="team-grid">
            <div class="team-member" data-aos="fade-up" data-aos-delay="100">
                <h3>Varun</h3>
                <p>Lead Developer</p>
            </div>
            <div class="team-member" data-aos="fade-up" data-aos-delay="200">
                <h3>Aswini</h3>
                <p>Team Member</p>
            </div>
            <div class="team-member" data-aos="fade-up" data-aos-delay="300">
                <h3>Vinayak</h3>
                <p>Team Member</p>
            </div>
            <div class="team-member" data-aos="fade-up" data-aos-delay="400">
                <h3>Athulya</h3>
                <p>Team Member</p>
            </div>
        </div>
    </section>

    <section id="contact" class="contact">
        <h2 class="section-title" data-aos="fade-up">Contact Us</h2>
        <div class="contact-info" data-aos="fade-up" data-aos-delay="100">
            <div class="contact-item">
                <i class="fas fa-phone"></i>
                <p>+91 7306532696</p>
            </div>
            <div class="contact-item">
                <i class="fas fa-envelope"></i>
                <p>support@gmail.com</p>
            </div>
        </div>
    </section>

    <footer>
        <p>&copy; 2024 AI WORLD. All rights reserved.</p>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true
        });

        // Particle.js configuration
        particlesJS("particles-js", {
            particles: {
                number: { value: 80 },
                color: { value: "#ffffff" },
                shape: { type: "circle" },
                opacity: {
                    value: 0.5,
                    random: true
                },
                size: {
                    value: 3,
                    random: true
                },
                move: {
                    enable: true,
                    speed: 2
                }
            }
        });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>
