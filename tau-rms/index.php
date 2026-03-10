<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>TAU Research Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        html,
        body {
            height: 100%;
        }

        /* BACKGROUND IMAGE FIX */
        body {
            background: url('assets/images/logo5.webp') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
        }

        .overlay {
            background: rgba(0, 0, 0, 0.65);
            min-height: 100vh;
            width: 100%;
        }

        /* HEADER */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 60px;
        }

        header h1 {
            font-size: 24px;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
        }

        nav a {
            color: #fff;
            margin-left: 20px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        nav a:hover {
            color: #00c9ff;
        }

        /* HERO SECTION */
        .hero {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 100px 20px;
        }

        .hero-content {
            max-width: 800px;
        }

        .hero h2 {
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 30px;
            color: #ddd;
        }

        /* BUTTONS */
        .hero-buttons a {
            display: inline-block;
            padding: 14px 32px;
            margin: 10px;
            border-radius: 30px;
            font-size: 16px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-login {
            background: #00c9ff;
            color: #000;
        }

        .btn-login:hover {
            background: #009bc2;
        }

        .btn-register {
            border: 2px solid #00c9ff;
            color: #fff;
        }

        .btn-register:hover {
            background: #00c9ff;
            color: #000;
        }

        /* ABOUT SECTION */
        .about {
            padding: 70px 60px;
            background: #fff;
            color: #000;
        }

        .about h3 {
            font-size: 32px;
            margin-bottom: 20px;
            color: #0f2c44;
        }

        .about p {
            font-size: 16px;
            line-height: 1.8;
            color: #333;
        }

        /* GALLERY SECTION */
        .gallery {
            padding: 60px;
            background: #f4f7fb;
        }

        .gallery h3 {
            text-align: center;
            margin-bottom: 30px;
            color: #0f2c44;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .gallery-grid img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .15);
            transition: .4s;
        }

        .gallery-grid img:hover {
            transform: scale(1.05);
        }

        /* FOOTER */
        footer {
            background: #0f2c44;
            padding: 20px;
            text-align: center;
            font-size: 14px;
            color: white;
        }

        @media(max-width:768px) {
            header {
                padding: 20px;
                flex-direction: column;
                gap: 10px;
            }

            .hero h2 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

    <div class="overlay">
        <header>
            <h1>TAU RMS</h1>
            <nav>
                <a href="#about">About</a>
                <a href="auth/login.php">Login</a>
                <a href="auth/register.php">Register</a>
            </nav>
        </header>

        <section class="hero">
            <div class="hero-content">
                <h2>TAU Research Management System</h2>
                <p>
                    A centralized digital platform to manage, track, and evaluate
                    research achievements of students and faculty at
                    <strong>The Apollo University</strong>.
                </p>
                <div class="hero-buttons">
                    <a href="auth/login.php" class="btn-login">Login</a>
                    <a href="auth/register.php" class="btn-register">Register</a>
                </div>
            </div>
        </section>

        <section class="about" id="about">
            <h3>About The Apollo University</h3>
            <p>
                The Apollo University is committed to excellence in education,
                research, and innovation. The Research Management System (RMS)
                is designed to streamline academic research contributions,
                ensure transparency, and support NAAC, NBA, and accreditation
                processes through digital transformation.
            </p>
        </section>

        <section class="gallery">
            <h3>Apollo University Campus</h3>
            <div class="gallery-grid">
                <img src="assets/images/logo1.jpeg" alt="Campus 1">
                <img src="assets/images/logo2.jpeg" alt="Campus 2">
                <img src="assets/images/logo3.jpeg" alt="Campus 3">
                <img src="assets/images/logo4.jpeg" alt="Campus 4">
            </div>
        </section>

        <footer>
            © <?php echo date('Y'); ?> The Apollo University | Research Management System
        </footer>
    </div>

</body>

</html>