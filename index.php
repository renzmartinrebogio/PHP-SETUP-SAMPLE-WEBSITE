<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ETSAB CAFETERIA</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #dc143c 0%, #b8860b 50%, #ffd700 100%);
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Header */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 3px solid #dc143c;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }

        .logo {
    font-size: 2rem;
    font-weight: bold;
    color: #dc143c;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo img {
    width: 40px;
    height: 40px;
    object-fit: contain;
}

.logo::before {
    display: none;
}
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-links a:hover {
            color: #dc143c;
            transform: translateY(-2px);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: #dc143c;
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.3));
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            text-align: center;
            padding: 8rem 0;
            margin-bottom: 4rem;
            position: relative;
        }

        .hero-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(220, 20, 60, 0.7) 0%, rgba(255, 215, 0, 0.4) 100%);
            z-index: 0;
        }

        .hero .container {
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 1s ease;
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            animation: fadeInUp 1s ease 0.3s both;
        }

        .cta-button {
            background: linear-gradient(45deg, #dc143c, #ffd700);
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: bold;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(220, 20, 60, 0.3);
            animation: fadeInUp 1s ease 0.6s both;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(220, 20, 60, 0.4);
            background: linear-gradient(45deg, #b71c1c, #ffb300);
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

        /* Main Content */
        main {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            margin: 2rem 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        /* Menu Section */
        .menu-section {
            padding: 4rem 0;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 3rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(45deg, #dc143c, #ffd700);
            border-radius: 2px;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .menu-item {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .menu-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(45deg, #dc143c, #ffd700);
        }

        .menu-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .menu-item h3 {
            color: #dc143c;
            margin-bottom: 1rem;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .menu-item ul {
            list-style: none;
        }

        .menu-item li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .menu-item li:last-child {
            border-bottom: none;
        }

        .price {
            color: #b8860b;
            font-weight: bold;
        }

        /* About Section */
        .about-section {
            background: linear-gradient(135deg, #dc143c 0%, #b8860b 50%, #ffd700 100%);
            color: white;
            padding: 4rem 0;
            text-align: center;
            border-radius: 20px;
            margin: 2rem 0;
        }

        .about-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .about-section h2 {
            font-size: 2.5rem;
            margin-bottom: 2rem;
        }

        .about-section p {
            font-size: 1.1rem;
            line-height: 1.8;
            margin-bottom: 1.5rem;
        }

        .stats {
            display: flex;
            justify-content: space-around;
            margin-top: 3rem;
            flex-wrap: wrap;
        }

        .stat {
            text-align: center;
            margin: 1rem;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #ffd700;
        }

        .stat-label {
            font-size: 1rem;
            margin-top: 0.5rem;
        }

        /* Footer */
        footer {
            background: #2d3436;
            color: white;
            text-align: center;
            padding: 3rem 0;
            margin-top: 4rem;
        }

        .team-section {
            margin-bottom: 2rem;
        }

        .team-section h3 {
            color: #ffd700;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .team-members {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .member {
            background: rgba(255, 255, 255, 0.1);
            padding: 1rem 1.5rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .member:hover {
            background: linear-gradient(45deg, rgba(220, 20, 60, 0.3), rgba(255, 215, 0, 0.2));
            transform: translateY(-3px);
        }

        .copyright {
            border-top: 1px solid #636e72;
            padding-top: 1rem;
            color: #b2bec3;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .nav-links {
                flex-direction: column;
                gap: 1rem;
            }

            .hero h1 {
                font-size: 2.5rem;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }

            .stats {
                flex-direction: column;
            }

            .team-members {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="#" class="logo">
    <img src="school-logo.png" alt="School Logo">
    ETSAB CAFETERIA
</a>
                <ul class="nav-links">
                    <li><a href="#home">Home</a></li>
                    <li><a href="#menu">Menu</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="hero" id="home">
        <img src="https://images.unsplash.com/photo-1567521464027-f127ff144326?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1974&q=80" alt="School Cafeteria" class="hero-image">
        <div class="container">
            <h1>Welcome to Our School Cafeteria!</h1>
            <p>Delicious, nutritious meals made with love for our students and staff</p>
            <a href="#menu" class="cta-button">View Today's Menu</a>
        </div>
    </section>

    <main class="container">
        <section class="menu-section" id="menu">
            <h2 class="section-title">Today's Menu</h2>
            <div class="menu-grid">
                <div class="menu-item">
                    <h3>🍕 Main Dishes</h3>
                    <ul>
                        <li>
                            <span>Grilled Chicken with Rice</span>
                            <span class="price">$4.50</span>
                        </li>
                        <li>
                            <span>Vegetarian Pizza Slice</span>
                            <span class="price">$3.75</span>
                        </li>
                        <li>
                            <span>Beef Tacos (2 pieces)</span>
                            <span class="price">$4.25</span>
                        </li>
                        <li>
                            <span>Pasta Primavera</span>
                            <span class="price">$4.00</span>
                        </li>
                    </ul>
                </div>

                <div class="menu-item">
                    <h3>🥗 Sides & Salads</h3>
                    <ul>
                        <li>
                            <span>Garden Fresh Salad</span>
                            <span class="price">$2.50</span>
                        </li>
                        <li>
                            <span>Seasoned French Fries</span>
                            <span class="price">$2.00</span>
                        </li>
                        <li>
                            <span>Steamed Vegetables</span>
                            <span class="price">$1.75</span>
                        </li>
                        <li>
                            <span>Fruit Cup</span>
                            <span class="price">$1.50</span>
                        </li>
                    </ul>
                </div>

                <div class="menu-item">
                    <h3>🥤 Beverages</h3>
                    <ul>
                        <li>
                            <span>Fresh Orange Juice</span>
                            <span class="price">$1.25</span>
                        </li>
                        <li>
                            <span>Chocolate Milk</span>
                            <span class="price">$1.00</span>
                        </li>
                        <li>
                            <span>Bottled Water</span>
                            <span class="price">$0.75</span>
                        </li>
                        <li>
                            <span>Iced Tea</span>
                            <span class="price">$1.00</span>
                        </li>
                    </ul>
                </div>

                <div class="menu-item">
                    <h3>🍰 Desserts</h3>
                    <ul>
                        <li>
                            <span>Chocolate Chip Cookies</span>
                            <span class="price">$1.25</span>
                        </li>
                        <li>
                            <span>Apple Pie Slice</span>
                            <span class="price">$2.00</span>
                        </li>
                        <li>
                            <span>Ice Cream Cup</span>
                            <span class="price">$1.50</span>
                        </li>
                        <li>
                            <span>Fresh Fruit Parfait</span>
                            <span class="price">$2.25</span>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
    </main>

    <section class="about-section" id="about">
        <div class="container">
            <div class="about-content">
                <h2>About Our Cafeteria</h2>
                <p>At ETSAB CAFETERIA, we're committed to providing healthy, delicious meals that fuel our students' minds and bodies. Our experienced kitchen staff prepares fresh meals daily using locally sourced ingredients whenever possible.</p>
                <p>We believe that good nutrition is essential for academic success, which is why we work closely with nutritionists to ensure every meal meets the highest dietary standards while still being tasty and appealing to students of all ages.</p>
                
                <div class="stats">
                    <div class="stat">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Students Served Daily</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">12</div>
                        <div class="stat-label">Years of Service</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">95%</div>
                        <div class="stat-label">Satisfaction Rate</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">30+</div>
                        <div class="stat-label">Menu Items</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer id="contact">
        <div class="container">
            <div class="team-section">
                <h3>Our Development Team</h3>
                <div class="team-members">
                    <div class="member">Joaquin</div>
                    <div class="member">Mendoza</div>
                    <div class="member">Perez</div>
                    <div class="member">Poblete</div>
                    <div class="member">Rebogio</div>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2025 ETSAB CAMPUS CAFETERIA. All rights reserved.</p>
                <p>Serving quality meals with care since 2013</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Add animation to menu items on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 0.8s ease forwards';
                }
            });
        }, observerOptions);

        // Observe all menu items
        document.querySelectorAll('.menu-item').forEach(item => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(30px)';
            observer.observe(item);
        });

        // Add hover effect to team members
        document.querySelectorAll('.member').forEach(member => {
            member.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px) scale(1.05)';
            });
            
            member.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
    </script>
</body>
</html>