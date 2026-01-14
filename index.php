<?php
// Always call session_start() at the top of the file
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Internship Portal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            overflow-x: hidden;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #667eea;
        }

        .btn {
            padding: 0.8rem 2rem;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-secondary:hover {
            background: #667eea;
            color: white;
        }

        .hero {
            padding: 8rem 5% 5rem;
            text-align: center;
            color: white;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            animation: fadeInUp 1s ease;
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 3rem;
            opacity: 0.95;
            animation: fadeInUp 1s ease 0.2s backwards;
        }

        .hero-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            animation: fadeInUp 1s ease 0.4s backwards;
        }

        .features {
            background: white;
            padding: 5rem 5%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
        }

        .feature-card {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 2.5rem;
            border-radius: 20px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #667eea;
        }

        .stats {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 5rem 5%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 3rem;
            color: white;
            text-align: center;
        }

        .stat-item h2 {
            font-size: 3rem;
            margin-bottom: 0.5rem;
        }

        .cta {
            background: white;
            padding: 5rem 5%;
            text-align: center;
        }

        .cta h2 {
            font-size: 2.5rem;
            margin-bottom: 2rem;
            color: #333;
        }

        footer {
            background: #1a1a2e;
            color: white;
            padding: 3rem 5%;
            text-align: center;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">🚀 Smart Internship</div>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#features">Features</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
        <div style="display: flex; gap: 1rem;">
            <a href="login.php" class="btn btn-primary">Login</a>
            <a href="reg.php" class="btn btn-primary">Sign Up</a>
        </div>             
    </nav>

    <section class="hero" id="home">
        <h1>Find Your Dream Internship</h1>
        <p>Connect with top companies and kickstart your career journey with our intelligent matching system</p>
        <div class="hero-buttons">
            <button class="btn btn-primary" onclick="window.location.href='login.php'">Get Started</button>
            <button class="btn btn-secondary" onclick="document.getElementById('features').scrollIntoView({ behavior: 'smooth' });">Learn More</button>
        </div>
    </section>

    <section class="features" id="features">
        <div class="feature-card">
            <div class="feature-icon">🎯</div>
            <h3>Smart Matching</h3>
            <p>Our AI-powered algorithm matches you with internships that fit your skills and interests perfectly</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">💼</div>
            <h3>Top Companies</h3>
            <p>Access exclusive opportunities from leading companies across various industries</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📊</div>
            <h3>Track Progress</h3>
            <p>Monitor your applications and get real-time updates on your internship journey</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🤝</div>
            <h3>Mentorship</h3>
            <p>Connect with industry professionals who can guide you through your career path</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🎓</div>
            <h3>Skill Development</h3>
            <p>Access resources and courses to enhance your skills and stand out to employers</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">⚡</div>
            <h3>Quick Apply</h3>
            <p>Apply to multiple internships with one click using your saved profile</p>
        </div>
    </section>

    <section class="stats">
        <div class="stat-item">
            <h2>10K+</h2>
            <p>Active Internships</p>
        </div>
        <div class="stat-item">
            <h2>500+</h2>
            <p>Partner Companies</p>
        </div>
        <div class="stat-item">
            <h2>50K+</h2>
            <p>Students Placed</p>
        </div>
        <div class="stat-item">
            <h2>95%</h2>
            <p>Success Rate</p>
        </div>
    </section>

    <section class="cta">
        <h2>Ready to Start Your Journey?</h2>
        <p style="margin-bottom: 2rem; font-size: 1.2rem; color: #666;">Join thousands of students who found their dream internships</p>
        <button class="btn btn-primary" onclick="window.location.href='login.php'">Create Your Profile</button>
    </section>

    <!-- About Section -->
    <section id="about" style="background: #f5f7fa; padding: 5rem 10%; text-align: center;">
        <h2 style="font-size: 2.5rem; color: #333; margin-bottom: 1.5rem;">About Us</h2>
        <p style="font-size: 1.2rem; color: #555; max-width: 800px; margin: 0 auto;">
            The Smart Internship Portal bridges the gap between students and companies by offering a seamless platform for finding, applying, and managing internships. 
            We aim to empower students with real-world experience and help companies discover fresh talent ready to innovate and grow.
        </p>
    </section>

    <!-- Contact Section -->
    <section id="contact" style="background: white; padding: 5rem 10%; text-align: center;">
        <h2 style="font-size: 2.5rem; color: #333; margin-bottom: 1.5rem;">Contact Us</h2>
        <p style="font-size: 1.2rem; color: #555;">📧 Email: admin@smartinternship.com</p>
        <p style="font-size: 1.2rem; color: #555;">📞 Phone: +91 99123 55816</p>
        <p style="font-size: 1.2rem; color: #555;">🏢 Address: Warangal, India</p>
    </section>

    <footer>
        <p style="margin-top: 1rem;">Empowering the next generation of professionals</p>
    </footer>

    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        const featureCards = document.querySelectorAll('.feature-card');
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.animation = `fadeInUp 0.6s ease forwards`;
                    }, index * 100);
                }
            });
        }, observerOptions);

        featureCards.forEach(card => observer.observe(card));
    </script>
</body>
</html>
