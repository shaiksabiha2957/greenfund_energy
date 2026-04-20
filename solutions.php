<?php 
 require_once __DIR__ . '/includes/init.php'; ?>
 <?php
$newsletter_message = "";

// 🔥 ADD THIS LINE
$solutions = getSolutions($db);
?>
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/functions.php';

$database = new Database();
$db = $database->getConnection();

// global cart count for navbar
$user_id = $_SESSION['user_id'] ?? null;
$cart_count = getCartCount($db, $user_id);
?>
<?php
$newsletter_message = "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Solar Solutions | EcoSolar - Complete Solar Energy Systems</title>
    <!-- Google Fonts - Serif Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cormorant Garamond', 'Lora', Georgia, serif;
            background: #f5f7f0;
            color: #1a2e1f;
            line-height: 1.5;
        }

        :root {
            --forest-deep: #1a3a1f;
            --forest-primary: #2d5a2a;
            --forest-light: #4a7c3f;
            --moss: #7a9e6e;
            --sage: #b5c9a8;
            --cream: #f0f3e8;
            --sand: #e8e0c5;
            --white: #ffffff;
            --shadow-sm: 0 4px 12px rgba(0,0,0,0.05);
            --shadow-md: 0 8px 24px rgba(0,0,0,0.08);
            --transition: all 0.3s ease;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
        }

        /* Navigation */
        .navbar {
            background: var(--white);
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 16px 0;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--forest-deep);
        }

        .logo img {
            height: 44px;
            width: auto;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 28px;
            align-items: center;
        }

        .nav-links li a {
            text-decoration: none;
            font-weight: 600;
            color: var(--forest-deep);
            transition: var(--transition);
            font-size: 1.1rem;
        }

        .nav-links li a:hover,
        .nav-links li a.active {
            color: var(--forest-primary);
            border-bottom: 2px solid var(--forest-primary);
            padding-bottom: 4px;
        }

        .cart-icon {
            position: relative;
        }

        #cartCountBadge {
            background: var(--forest-primary);
            color: white;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 0.75rem;
            margin-left: 6px;
        }

        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.8rem;
            color: var(--forest-deep);
            cursor: pointer;
        }

        /* Auth Buttons */
        .auth-buttons {
            display: flex;
            gap: 12px;
            margin-left: 10px;
        }

        .btn-login, .btn-signup {
            padding: 6px 16px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .btn-login {
            background: transparent;
            border: 1px solid var(--forest-primary);
            color: var(--forest-primary);
        }

        .btn-login:hover {
            background: var(--forest-primary);
            color: white;
        }

        .btn-signup {
            background: var(--forest-primary);
            color: white;
        }

        .btn-signup:hover {
            background: var(--forest-deep);
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, var(--forest-deep) 0%, var(--forest-primary) 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        .page-header h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .page-header p {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.9;
        }

        /* Solutions Grid */
        .solutions-section {
            padding: 60px 0;
        }

        .solutions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
        }

        .solution-card {
            background: var(--white);
            border-radius: 24px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .solution-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-md);
        }

        .solution-card i {
            font-size: 3.5rem;
            color: var(--forest-primary);
            margin-bottom: 20px;
        }

        .solution-card h3 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: var(--forest-deep);
        }

        .solution-card p {
            color: #2c3e2a;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .solution-card .features-list {
            text-align: left;
            margin: 20px 0;
            padding-left: 20px;
        }

        .solution-card .features-list li {
            margin: 8px 0;
            color: #4a6b3e;
        }

        .btn {
            display: inline-block;
            padding: 12px 28px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            cursor: pointer;
            border: none;
            font-family: inherit;
        }

        .btn-primary {
            background: var(--forest-primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--forest-deep);
            transform: translateY(-2px);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--forest-primary);
            color: var(--forest-primary);
        }

        .btn-outline:hover {
            background: var(--forest-primary);
            color: white;
        }

        .btn-small {
            display: inline-block;
            padding: 10px 24px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            background: var(--forest-primary);
            color: white;
            transition: var(--transition);
        }

        .btn-small:hover {
            background: var(--forest-deep);
            transform: translateY(-2px);
        }

        /* Benefits Section */
        .benefits-section {
            padding: 60px 0;
            background: var(--cream);
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--forest-deep);
            text-align: center;
            margin-bottom: 48px;
            position: relative;
        }

        .section-title:after {
            content: '';
            display: block;
            width: 80px;
            height: 3px;
            background: var(--forest-primary);
            margin: 16px auto 0;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 32px;
        }

        .benefit-card {
            text-align: center;
            padding: 30px;
        }

        .benefit-card i {
            font-size: 2.5rem;
            color: var(--forest-primary);
            margin-bottom: 15px;
        }

        .benefit-card h4 {
            font-size: 1.3rem;
            margin-bottom: 10px;
        }

        /* CTA Section */
        .cta-section {
            padding: 60px 0;
            background: var(--forest-deep);
            color: white;
            text-align: center;
        }

        .cta-section h2 {
            font-size: 2.2rem;
            margin-bottom: 20px;
        }

        .cta-section .btn {
            background: var(--cream);
            color: var(--forest-deep);
            margin-top: 20px;
        }

        .cta-section .btn:hover {
            background: var(--sand);
        }

        /* Footer */
        footer {
            background: var(--forest-deep);
            color: var(--sage);
            padding: 56px 0 24px;
            margin-top: 0;
        }

        .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 48px;
        }

        .footer-col a {
            display: block;
            color: var(--sage);
            text-decoration: none;
            margin: 10px 0;
            transition: var(--transition);
        }

        .footer-col a:hover {
            color: white;
        }

        .socials {
            display: flex;
            gap: 20px;
            margin-top: 20px;
        }

        .socials i {
            font-size: 1.4rem;
            cursor: pointer;
            transition: var(--transition);
        }

        .socials i:hover {
            color: white;
        }

        .newsletter {
            display: flex;
            margin-top: 12px;
        }

        .newsletter input {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 40px 0 0 40px;
            font-family: inherit;
        }

        .newsletter button {
            background: var(--forest-primary);
            border: none;
            padding: 0 20px;
            border-radius: 0 40px 40px 0;
            color: white;
            cursor: pointer;
            font-size: 1.2rem;
        }

        .copyright {
            text-align: center;
            padding-top: 48px;
            margin-top: 32px;
            border-top: 1px solid rgba(181, 201, 168, 0.2);
            font-size: 0.9rem;
        }

        .newsletter-message {
            background: var(--forest-primary);
            color: white;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .page-header h1 { font-size: 2.5rem; }
            .nav-links { display: none; }
            .mobile-toggle { display: block; }
            .nav-links.show { 
                display: flex; 
                flex-direction: column; 
                position: absolute; 
                top: 80px; 
                left: 0; 
                right: 0; 
                background: white; 
                padding: 24px; 
                box-shadow: var(--shadow-md); 
                z-index: 999; 
            }
            .container { padding: 0 20px; }
            .auth-buttons { margin: 10px 0; }
        }
    </style>
</head>
<body>

    <header class="navbar">
        <div class="container nav-container">
            <div class="logo">
                <img src="https://placehold.co/50x50/2d5a2a/ffffff?text=ES" alt="EcoSolar Logo">
                <span>EcoSolar</span>
            </div>
            <button class="mobile-toggle" id="mobileToggle">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="solutions.php" class="active">Solutions</a></li>
                <li><a href="financing.php">Financing</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="calculator.php">Calculator</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li class="auth-buttons">
                    <?php if ($user_id): ?>
                        <a href="dashboard.php" class="btn-login"><i class="fas fa-user"></i> Account</a>
                        <a href="logout.php" class="btn-signup">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn-login">Sign In</a>
                        <a href="signup.php" class="btn-signup">Sign Up</a>
                    <?php endif; ?>
                </li>
                <li><a href="#" id="cartIconNav" class="cart-icon"><i class="fas fa-shopping-cart"></i> <span id="cartCountBadge"><?php echo $cart_count; ?></span></a></li>
            </ul>
        </div>
    </header>

    <main>
        <!-- Page Header -->
        <section class="page-header">
            <div class="container">
                <h1>Complete Solar Solutions</h1>
                <p>Customized renewable energy systems for every need</p>
            </div>
        </section>
        <?php if(!empty($solutions)): ?>
    <?php foreach($solutions as $solution): ?>
        <!-- your solution card HTML -->
    <?php endforeach; ?>
<?php endif; ?>

        <!-- Solutions Grid -->
        <section class="solutions-section">
            <div class="container">
                <div class="solutions-grid">
                    <?php foreach ($solutions as $solution): ?>
                    <div class="solution-card">
                        <i class="<?php echo htmlspecialchars($solution['icon_class']); ?>"></i>
                        <h3><?php echo htmlspecialchars($solution['name']); ?></h3>
                        <p><?php echo htmlspecialchars($solution['description']); ?></p>
                        <?php if ($solution['features']): ?>
                        <ul class="features-list">
                            <?php 
                            $features = explode(',', $solution['features']);
                            foreach ($features as $feature): 
                            ?>
                            <li><i class="fas fa-check-circle" style="color: var(--forest-primary); margin-right: 8px;"></i> <?php echo htmlspecialchars(trim($feature)); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <?php endif; ?>
                        <a href="<?php echo htmlspecialchars($solution['button_link']); ?>" class="btn-small"><?php echo htmlspecialchars($solution['button_text']); ?></a>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Benefits Section -->
        <section class="benefits-section">
            <div class="container">
                <h2 class="section-title">Why Choose EcoSolar</h2>
                <div class="benefits-grid">
                    <div class="benefit-card">
                        <i class="fas fa-certificate"></i>
                        <h4>Premium Quality</h4>
                        <p>Top-tier solar panels with 25-year warranty</p>
                    </div>
                    <div class="benefit-card">
                        <i class="fas fa-tools"></i>
                        <h4>Professional Installation</h4>
                        <p>Certified installers with years of experience</p>
                    </div>
                    <div class="benefit-card">
                        <i class="fas fa-chart-line"></i>
                        <h4>Maximize Savings</h4>
                        <p>Reduce electricity bills by up to 70%</p>
                    </div>
                    <div class="benefit-card">
                        <i class="fas fa-headset"></i>
                        <h4>24/7 Support</h4>
                        <p>Dedicated customer support team</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section">
            <div class="container">
                <h2>Ready to Make the Switch?</h2>
                <p>Get a free consultation and custom quote for your home or business</p>
                <a href="contact.php" class="btn">Get Free Quote →</a>
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-container">
            <div class="footer-col">
                <div class="logo"><img src="https://placehold.co/35x35/2d5a2a/ffffff?text=ES" style="height: 35px;"> EcoSolar</div>
                <p>Empowering homes & businesses with renewable energy since 2015.</p>
                <div class="socials">
                    <i class="fab fa-facebook-f"></i>
                    <i class="fab fa-twitter"></i>
                    <i class="fab fa-instagram"></i>
                    <i class="fab fa-linkedin-in"></i>
                </div>
            </div>
            <div class="footer-col">
                <h4>Explore</h4>
                <a href="solutions.php">Solutions</a>
                <a href="financing.php">Financing</a>
                <a href="calculator.php">Solar Calculator</a>
            </div>
            <div class="footer-col">
                <h4>Support</h4>
                <a href="contact.php">Contact</a>
                <a href="#">FAQ</a>
                <a href="#">Warranty</a>
            </div>
            <div class="footer-col">
                <h4>Newsletter</h4>
                <p>Get solar tips & rebate alerts.</p>
                <?php if ($newsletter_message): ?>
                    <div class="newsletter-message"><?php echo htmlspecialchars($newsletter_message); ?></div>
                <?php endif; ?>
                <form method="POST" action="" class="newsletter">
                    <input type="email" name="newsletter_email" placeholder="Your email" required>
                    <button type="submit">→</button>
                </form>
            </div>
        </div>
        <div class="copyright">© 2025 EcoSolar — Clean energy for everyone.</div>
    </footer>

    <script>
        // Mobile menu toggle
        const toggleBtn = document.getElementById('mobileToggle');
        const navLinks = document.getElementById('navLinks');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                navLinks.classList.toggle('show');
            });
        }

        // Cart functionality
        let cartCount = <?php echo $cart_count; ?>;
        
        async function updateCartCount() {
            try {
                const formData = new FormData();
                formData.append('action', 'get_cart_count');
                
                const response = await fetch('solutions.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                
                if (data.success) {
                    cartCount = data.cart_count;
                    const cartBadge = document.getElementById('cartCountBadge');
                    if (cartBadge) cartBadge.innerText = cartCount;
                }
            } catch (error) {
                console.error('Error updating cart count:', error);
            }
        }
        
        // Update cart count every 30 seconds
        setInterval(updateCartCount, 30000);
    </script>
</body>
</html>