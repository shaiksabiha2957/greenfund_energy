
<?php
session_start();

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/includes/functions.php';

$database = new Database();
$db = $database->getConnection();

// cart count for navbar
$user_id = $_SESSION['user_id'] ?? null;
$cart_count = getCartCount($db, $user_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>EcoSolar | About Us - Clean Energy for Tomorrow</title>
    <!-- Google Fonts - Serif Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Lora:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 -->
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

        /* Forest Green & Light Mix Theme */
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
            letter-spacing: 0.3px;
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

        /* Hero Section */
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

        /* Section Titles */
        .section-title {
            font-size: 2.8rem;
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

        /* About Grid */
        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            padding: 80px 0;
        }

        .about-grid img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 24px;
            box-shadow: var(--shadow-md);
        }

        .about-grid h2 {
            font-size: 2.2rem;
            color: var(--forest-deep);
            margin-bottom: 24px;
        }

        .about-grid p {
            font-size: 1.15rem;
            line-height: 1.7;
            margin-bottom: 20px;
            color: #2c3e2a;
        }

        /* Stats Row */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            text-align: center;
            background: var(--sage);
            padding: 60px 40px;
            border-radius: 30px;
            margin: 40px 0;
        }

        .stats-row h3 {
            font-size: 3rem;
            font-weight: 700;
            color: var(--forest-deep);
        }

        .stats-row p {
            font-size: 1.1rem;
            color: #1a3a1f;
        }

        /* Additional Sections Styling */
        .section-padding {
            padding: 80px 0;
        }

        .bg-sand {
            background: var(--sand);
        }

        .bg-cream {
            background: var(--cream);
        }

        .bg-white {
            background: var(--white);
        }

        .bg-moss {
            background: var(--moss);
        }

        .two-columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .image-placeholder {
            width: 100%;
            height: 380px;
            background-size: cover;
            background-position: center;
            border-radius: 24px;
            box-shadow: var(--shadow-md);
        }

        .content-block h3 {
            font-size: 2rem;
            color: var(--forest-deep);
            margin-bottom: 20px;
        }

        .content-block p {
            font-size: 1.15rem;
            color: #2c3e2a;
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .btn {
            display: inline-block;
            padding: 12px 32px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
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
            transform: translateY(-3px);
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
        }

        .grid-4 {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 32px;
        }

        .value-card {
            background: var(--white);
            padding: 36px 24px;
            text-align: center;
            border-radius: 20px;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .value-card i {
            font-size: 2.5rem;
            color: var(--forest-primary);
            margin-bottom: 20px;
        }

        .value-card h3 {
            font-size: 1.5rem;
            margin-bottom: 12px;
            color: var(--forest-deep);
        }

        .team-member {
            text-align: center;
        }

        .team-member img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            border-radius: 20px;
            margin-bottom: 16px;
        }

        .timeline-item {
            display: flex;
            gap: 24px;
            margin-bottom: 32px;
            padding: 24px;
            background: var(--cream);
            border-radius: 20px;
        }

        .timeline-year {
            font-size: 2rem;
            font-weight: 700;
            color: var(--forest-primary);
            min-width: 100px;
        }

        /* Newsletter Message */
        .newsletter-message {
            background: var(--forest-primary);
            color: white;
            padding: 12px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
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
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 48px;
        }

        .footer-col .logo {
            color: white;
            margin-bottom: 16px;
        }

        .footer-col a {
            display: block;
            color: var(--sage);
            text-decoration: none;
            margin: 12px 0;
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

        /* Responsive */
        @media (max-width: 992px) {
            .about-grid, .two-columns, .grid-3, .grid-4, .stats-row {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            .page-header h1 { font-size: 2.5rem; }
            .nav-links { display: none; }
            .mobile-toggle { display: block; }
            .nav-links.show { display: flex; flex-direction: column; position: absolute; top: 80px; left: 0; right: 0; background: white; padding: 24px; box-shadow: var(--shadow-md); z-index: 999; }
            .container { padding: 0 20px; }
            .timeline-item { flex-direction: column; }
        }

        /* Cart Modal */
        .cart-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }
        .cart-content {
            background: white;
            max-width: 500px;
            width: 90%;
            border-radius: 24px;
            padding: 32px;
            max-height: 80vh;
            overflow-y: auto;
        }
        .close-cart {
            float: right;
            font-size: 28px;
            cursor: pointer;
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
            <button class="mobile-toggle" id="mobileToggle" aria-label="Menu">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php" class="active">About</a></li>
                <li><a href="solutions.php">Solutions</a></li>
                <li><a href="financing.php">Financing</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="calculator.php">Calculator</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard.php"><i class="fas fa-user"></i> Account</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="signup.php">Sign Up</a></li>
                <?php endif; ?>
                <li><a href="#" id="cartIconNav" class="cart-icon"><i class="fas fa-shopping-cart"></i> <span id="cartCountBadge"><?php echo $cart_count; ?></span></a></li>
            </ul>
        </div>
    </header>

    <main>
        <!-- Page Header -->
        <section class="page-header">
            <div class="container">
                <h1>Our Mission: Solar for Everyone</h1>
                <p>Driving the renewable revolution with passion and purpose</p>
            </div>
        </section>

        <!-- Main About Content -->
        <div class="container">
            <div class="about-grid">
                <div>
                    <img src="https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Solar team installation" onerror="this.src='https://placehold.co/600x400?text=Clean+Energy'">
                </div>
                <div>
                    <h2>Driving the renewable revolution</h2>
                    <p>Founded in 2015, EcoSolar has helped over 12,000 households reduce carbon emissions and save millions on electricity. We believe clean energy should be accessible, transparent, and hassle-free. Our certified installers and energy advisors work with you from design to activation.</p>
                    <p>We're proud to be a B-Corp candidate and partner with local communities to build a sustainable future. Every installation brings us closer to a carbon-neutral world.</p>
                </div>
            </div>

            <div class="stats-row">
                <div><h3>12,000+</h3><p>Solar Installations</p></div>
                <div><h3>98%</h3><p>Customer Satisfaction</p></div>
                <div><h3>30,000 tons</h3><p>CO₂ Offset Yearly</p></div>
            </div>
        </div>

        <!-- Additional Section 1: Our Core Values -->
        <section class="section-padding bg-cream">
            <div class="container">
                <h2 class="section-title">Our Core Values</h2>
                <div class="grid-4">
                    <div class="value-card"><i class="fas fa-leaf"></i><h3>Sustainability</h3><p>Every decision prioritizes environmental impact reduction.</p></div>
                    <div class="value-card"><i class="fas fa-hand-holding-heart"></i><h3>Accessibility</h3><p>Making solar affordable for all income levels.</p></div>
                    <div class="value-card"><i class="fas fa-lightbulb"></i><h3>Innovation</h3><p>Continuously improving technology and processes.</p></div>
                    <div class="value-card"><i class="fas fa-users"></i><h3>Community</h3><p>Building local partnerships and green jobs.</p></div>
                </div>
            </div>
        </section>

        <!-- Additional Section 2: Our Journey Timeline -->
        <section class="section-padding bg-white">
            <div class="container">
                <h2 class="section-title">Our Journey</h2>
                <div class="timeline-item">
                    <div class="timeline-year">2015</div>
                    <div><h3>Founded in Austin, Texas</h3><p>Started with a small team of renewable energy enthusiasts and one van.</p></div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2018</div>
                    <div><h3>First 1,000 Installations</h3><p>Reached milestone and expanded to three states.</p></div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2021</div>
                    <div><h3>National Recognition</h3><p>Named Top Solar Installer by Green Energy Magazine.</p></div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2024</div>
                    <div><h3>12,000+ Homes Powered</h3><p>Launched battery storage division and virtual power plant program.</p></div>
                </div>
            </div>
        </section>

        <!-- Additional Section 3: Leadership Team -->
        <section class="section-padding bg-sand">
            <div class="container">
                <h2 class="section-title">Leadership Team</h2>
                <div class="grid-3">
                    <div class="team-member">
                        <img src="https://images.pexels.com/photos/2182970/pexels-photo-2182970.jpeg?auto=compress&cs=tinysrgb&w=400" alt="CEO portrait">
                        <h3>Sarah Chen</h3>
                        <p>Chief Executive Officer</p>
                        <p style="font-size:0.9rem;">20 years in renewable energy finance</p>
                    </div>
                    <div class="team-member">
                        <img src="https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=400" alt="CTO portrait">
                        <h3>Michael Okonkwo</h3>
                        <p>Chief Technology Officer</p>
                        <p style="font-size:0.9rem;">Former Tesla Solar engineer</p>
                    </div>
                    <div class="team-member">
                        <img src="https://images.pexels.com/photos/2380794/pexels-photo-2380794.jpeg?auto=compress&cs=tinysrgb&w=400" alt="COO portrait">
                        <h3>Elena Rodriguez</h3>
                        <p>Chief Operations Officer</p>
                        <p style="font-size:0.9rem;">Sustainability advocate and LEED fellow</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Additional Section 4: Environmental Impact -->
        <section class="section-padding bg-cream">
            <div class="container two-columns">
                <div class="content-block">
                    <h3>Our Environmental Commitment</h3>
                    <p>EcoSolar has helped reduce over 30,000 tons of carbon dioxide annually. That's equivalent to planting 500,000 trees every year. We are committed to achieving net-zero operations by 2030.</p>
                    <p>We also partner with reforestation projects and invest 5% of profits into community solar gardens for low-income neighborhoods.</p>
                    <a href="contact.php" class="btn btn-primary">Learn About Our Impact</a>
                </div>
                <div class="image-placeholder" style="background-image: url('https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg?auto=compress&cs=tinysrgb&w=600');"></div>
            </div>
        </section>

        <!-- Additional Section 5: Certifications & Awards -->
        <section class="section-padding bg-white">
            <div class="container">
                <h2 class="section-title">Certifications & Awards</h2>
                <div class="grid-4">
                    <div class="value-card"><i class="fas fa-certificate"></i><h3>B Corp Pending</h3><p>Highest social and environmental standards</p></div>
                    <div class="value-card"><i class="fas fa-trophy"></i><h3>Top Solar Installer 2023</h3><p>Solar Power World Magazine</p></div>
                    <div class="value-card"><i class="fas fa-shield-alt"></i><h3>NABCEP Certified</h3><p>North American Board of Certified Energy Practitioners</p></div>
                    <div class="value-card"><i class="fas fa-star"></i><h3>Best of Houzz 2024</h3><p>Customer service excellence</p></div>
                </div>
            </div>
        </section>

        <!-- Additional Section 6: Community Partnerships -->
        <section class="section-padding bg-sand">
            <div class="container two-columns">
                <div class="image-placeholder" style="background-image: url('https://images.pexels.com/photos/3184418/pexels-photo-3184418.jpeg?auto=compress&cs=tinysrgb&w=600');"></div>
                <div class="content-block">
                    <h3>Building Strong Communities</h3>
                    <p>We believe in giving back. EcoSolar partners with local non-profits to provide solar training for veterans and young adults. Our community solar program brings renewable energy to renters and low-income families.</p>
                    <p>To date, we have donated over $500,000 to environmental justice causes.</p>
                </div>
            </div>
        </section>

        <!-- Additional Section 7: Our Technology Partners -->
        <section class="section-padding bg-cream">
            <div class="container">
                <h2 class="section-title">Trusted Technology Partners</h2>
                <div class="grid-4">
                    <div class="value-card"><i class="fas fa-microchip"></i><h3>SunPower</h3><p>Premium solar panels</p></div>
                    <div class="value-card"><i class="fas fa-battery-full"></i><h3>Tesla Powerwall</h3><p>Energy storage solutions</p></div>
                    <div class="value-card"><i class="fas fa-charging-station"></i><h3>Enphase</h3><p>Smart microinverters</p></div>
                    <div class="value-card"><i class="fas fa-chart-line"></i><h3>SolarEdge</h3><p>Monitoring systems</p></div>
                </div>
            </div>
        </section>

        <!-- Additional Section 8: Join Our Mission -->
        <section class="section-padding" style="background: var(--forest-deep); color: white;">
            <div class="container" style="text-align: center;">
                <h2 class="section-title" style="color: white;">Join the Clean Energy Movement</h2>
                <p style="font-size: 1.2rem; max-width: 700px; margin: 0 auto 32px;">Be part of the solution. Whether you're a homeowner, business, or future employee, there's a place for you at EcoSolar.</p>
                <div style="display: flex; gap: 20px; justify-content: center;">
                    <a href="contact.php" class="btn" style="background: var(--cream); color: var(--forest-deep);">Get a Free Quote</a>
                    <a href="#" class="btn" style="background: transparent; border: 2px solid var(--cream); color: var(--cream);">Careers</a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-container">
            <div class="footer-col">
                <div class="logo"><img src="https://placehold.co/45x45/2d5a2a/ffffff?text=ES" style="height: 40px;" alt="logo"> EcoSolar</div>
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

    <!-- Cart Modal -->
    <div id="cartModal" class="cart-modal">
        <div class="cart-content">
            <span class="close-cart" id="closeCartBtn">&times;</span>
            <h2>Your Cart</h2>
            <div id="cartItemsList">No items yet.</div>
            <div style="margin-top: 20px;"><strong>Total: $<span id="cartTotalAmount">0</span></strong></div>
            <button class="btn btn-primary" style="margin-top: 20px; width:100%;" id="checkoutBtn">Checkout</button>
        </div>
    </div>

    <script>
        // Mobile menu toggle
        const toggleBtn = document.getElementById('mobileToggle');
        const navLinks = document.getElementById('navLinks');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                navLinks.classList.toggle('show');
            });
        }

        // Simple cart system
        let cart = JSON.parse(localStorage.getItem('ecoSolarCartAbout')) || [];
        
        function updateCartUI() {
            const badge = document.getElementById('cartCountBadge');
            const count = cart.reduce((sum, item) => sum + item.quantity, 0);
            if (badge) badge.innerText = count;
            localStorage.setItem('ecoSolarCartAbout', JSON.stringify(cart));
            renderCartModal();
        }
        
        function addToCart(product) {
            const existing = cart.find(p => p.id === product.id);
            if (existing) existing.quantity++;
            else cart.push({...product, quantity: 1});
            updateCartUI();
            alert(product.name + ' added to cart');
        }
        
        function renderCartModal() {
            const container = document.getElementById('cartItemsList');
            const totalSpan = document.getElementById('cartTotalAmount');
            if (!container) return;
            if (cart.length === 0) {
                container.innerHTML = 'No items yet.';
                if (totalSpan) totalSpan.innerText = '0';
                return;
            }
            let total = 0;
            let html = '';
            cart.forEach((item, idx) => {
                total += item.price * item.quantity;
                html += `<div style="display:flex; justify-content:space-between; border-bottom:1px solid #ddd; padding:8px 0;">
                    <span>${item.name} x${item.quantity}</span>
                    <span>$${(item.price * item.quantity).toFixed(2)}</span>
                    <button onclick="removeCartItem(${idx})" style="background:none; border:none; color:red; cursor:pointer;">Remove</button>
                </div>`;
            });
            container.innerHTML = html;
            if (totalSpan) totalSpan.innerText = total.toFixed(2);
        }
        
        window.removeCartItem = function(index) {
            cart.splice(index, 1);
            updateCartUI();
        };
        
        // Sample products
        const sampleProducts = [
            { id: 1, name: '5kW Solar Kit', price: 12500 },
            { id: 2, name: '10kWh Battery', price: 7500 },
            { id: 3, name: 'Smart Inverter', price: 2200 }
        ];
        
        // Attach add to cart to quote buttons
        document.querySelectorAll('.btn-primary, .btn').forEach(btn => {
            if (btn.innerText.includes('Quote') || btn.innerText.includes('Learn')) {
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    addToCart(sampleProducts[0]);
                });
            }
        });
        
        // Cart icon modal
        const cartIcon = document.getElementById('cartIconNav');
        const modal = document.getElementById('cartModal');
        const closeModal = document.getElementById('closeCartBtn');
        
        if (cartIcon) {
            cartIcon.addEventListener('click', (e) => { 
                e.preventDefault(); 
                modal.style.display = 'flex'; 
                renderCartModal(); 
            });
        }
        
        if (closeModal) closeModal.addEventListener('click', () => modal.style.display = 'none');
        
        window.onclick = (e) => { 
            if (e.target === modal) modal.style.display = 'none'; 
        };
        
        const checkoutBtn = document.getElementById('checkoutBtn');
        if (checkoutBtn) {
            checkoutBtn.addEventListener('click', () => { 
                alert('Thank you for your purchase!'); 
                cart = []; 
                updateCartUI(); 
                modal.style.display = 'none'; 
            });
        }
        
        updateCartUI();
    </script>
</body>
</html>