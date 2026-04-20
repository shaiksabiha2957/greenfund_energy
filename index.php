<?php
// index.php - Home page
require_once 'db.php';
require_once 'includes/functions.php';
$database = new Database();
$db = $database->getConnection();

// Get cart count for logged-in user
$user_id = $_SESSION['user_id'] ?? null;
$cart_count = 0;
if ($user_id) {
    $cart_count = getCartCount($db, $user_id);
} else {
    $cart_count = getCartCount($db);
}

// Get featured products
$featured_products = getFeaturedProducts($db, 4);

// Handle newsletter subscription
$newsletter_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['newsletter_email'])) {
    $newsletter_email = filter_var(trim($_POST['newsletter_email']), FILTER_SANITIZE_EMAIL);
    
    if (filter_var($newsletter_email, FILTER_VALIDATE_EMAIL)) {
        try {
            $stmt = $db->prepare("INSERT INTO newsletter_subscribers (email) VALUES (:email)");
            $stmt->execute([':email' => $newsletter_email]);
            $newsletter_message = 'Thank you for subscribing to our newsletter!';
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $newsletter_message = 'This email is already subscribed.';
            } else {
                $newsletter_message = 'Subscription failed. Please try again.';
            }
        }
    } else {
        $newsletter_message = 'Please enter a valid email address.';
    }
}

// Handle AJAX cart requests
$response = ['success' => false, 'message' => '', 'cart_count' => 0];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_to_cart') {
        $product_id = intval($_POST['product_id'] ?? 0);
        $quantity = intval($_POST['quantity'] ?? 1);
        
        if ($product_id) {
            $product = getProductById($db, $product_id);
            if ($product) {
                if (addToCart($db, $product_id, $quantity, $user_id)) {
                    $response['success'] = true;
                    $response['message'] = $product['name'] . ' added to cart!';
                    $response['cart_count'] = $user_id ? getCartCount($db, $user_id) : getCartCount($db);
                } else {
                    $response['message'] = 'Failed to add item to cart.';
                }
            } else {
                $response['message'] = 'Product not found.';
            }
        }
    } elseif ($action === 'get_cart_count') {
        $response['success'] = true;
        $response['cart_count'] = $user_id ? getCartCount($db, $user_id) : getCartCount($db);
    } elseif ($action === 'get_cart') {
        $cart_items = getCartItems($db, $user_id);
        $response['success'] = true;
        $response['cart_items'] = $cart_items;
        $response['cart_count'] = $user_id ? getCartCount($db, $user_id) : getCartCount($db);
        
        $subtotal = 0;
        foreach ($cart_items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $response['subtotal'] = $subtotal;
        $response['total'] = $subtotal;
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>EcoSolar | Clean Energy for Tomorrow</title>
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
            --shadow-sm: 0 4px 12px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 8px 24px rgba(0, 0, 0, 0.08);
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

        /* Auth Buttons */
        .auth-buttons {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .btn-login {
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 30px;
            border: 2px solid var(--forest-primary);
            color: var(--forest-primary);
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-login:hover {
            background: var(--forest-primary);
            color: white;
        }

        .btn-signup {
            text-decoration: none;
            padding: 8px 20px;
            border-radius: 30px;
            background: var(--forest-primary);
            border: 2px solid var(--forest-primary);
            color: white;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-signup:hover {
            background: white;
            color: var(--forest-primary);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--forest-deep) 0%, var(--forest-primary) 100%);
            color: white;
            padding: 100px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-content h1 {
            font-size: 3.8rem;
            font-weight: 700;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }

        .hero-content p {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 0 auto 32px;
            opacity: 0.9;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
        }

        .btn {
            display: inline-block;
            padding: 14px 36px;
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
            background: var(--cream);
            color: var(--forest-deep);
        }

        .btn-primary:hover {
            background: var(--sand);
            transform: translateY(-3px);
        }

        .btn-secondary {
            background: transparent;
            border: 2px solid var(--cream);
            color: var(--cream);
        }

        .btn-secondary:hover {
            background: var(--cream);
            color: var(--forest-deep);
        }

        .btn-light {
            background: var(--cream);
            color: var(--forest-deep);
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

        /* Features Grid */
        .features {
            padding: 80px 0;
            background: var(--cream);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 32px;
        }

        .feature-card {
            background: var(--white);
            padding: 36px 24px;
            text-align: center;
            border-radius: 20px;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-md);
        }

        .feature-card i {
            font-size: 3rem;
            color: var(--forest-primary);
            margin-bottom: 20px;
        }

        .feature-card h3 {
            font-size: 1.6rem;
            margin-bottom: 12px;
            color: var(--forest-deep);
        }

        /* Featured Products */
        .featured-products {
            padding: 80px 0;
            background: var(--white);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 32px;
        }

        .product-card {
            background: var(--white);
            border-radius: 24px;
            padding: 24px;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            border: 1px solid var(--sage);
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-md);
        }

        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 16px;
            margin-bottom: 16px;
        }

        .product-card .badge {
            display: inline-block;
            background: #e67e22;
            color: white;
            font-size: 0.7rem;
            padding: 4px 12px;
            border-radius: 20px;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .product-card h3 {
            font-size: 1.3rem;
            margin-bottom: 8px;
        }

        .product-card .price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--forest-primary);
            margin: 12px 0;
        }

        .product-card .specs {
            font-size: 0.75rem;
            color: #6c8b6e;
            margin: 8px 0;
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
            border: none;
            cursor: pointer;
        }

        .btn-small:hover {
            background: var(--forest-deep);
            transform: translateY(-2px);
        }

        /* CTA Showcase */
        .cta-showcase {
            padding: 60px 0;
            background: var(--sage);
        }

        .cta-card {
            background: var(--forest-deep);
            padding: 56px 40px;
            border-radius: 30px;
            text-align: center;
            color: white;
        }

        .cta-card h2 {
            font-size: 2.2rem;
            margin-bottom: 24px;
        }

        .cta-card h2 span {
            font-weight: 400;
            opacity: 0.9;
        }

        /* Additional Sections */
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
            text-align: center;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--forest-primary);
        }

        .testimonial-card {
            background: var(--white);
            padding: 32px;
            border-radius: 24px;
            box-shadow: var(--shadow-sm);
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 32px;
        }

        .service-card {
            text-align: center;
            padding: 32px;
            background: var(--cream);
            border-radius: 20px;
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

        .newsletter-message {
            background: var(--forest-primary);
            color: white;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Cart Modal */
        .cart-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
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

        .toast-notification {
            position: fixed;
            bottom: 100px;
            right: 30px;
            background: var(--forest-primary);
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            z-index: 2000;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Responsive */
        @media (max-width: 992px) {
            .two-columns,
            .grid-3,
            .stats-grid,
            .products-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            .hero-content h1 {
                font-size: 2.5rem;
            }
            .nav-links {
                display: none;
            }
            .mobile-toggle {
                display: block;
            }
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
            .container {
                padding: 0 20px;
            }
            .auth-buttons {
                margin-top: 10px;
                justify-content: center;
            }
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
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="solutions.php">Solutions</a></li>
                <li><a href="financing.php">Financing</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="calculator.php">Calculator</a></li>
                <li><a href="contact.php">Contact</a></li>
                <div class="auth-buttons">
                    <?php if ($user_id): ?>
                        <a href="dashboard.php" class="btn-login"><i class="fas fa-user"></i> Account</a>
                        <a href="logout.php" class="btn-signup">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn-login">Sign In</a>
                        <a href="signup.php" class="btn-signup">Sign Up</a>
                    <?php endif; ?>
                </div>
                <li><a href="#" id="cartIconNav" class="cart-icon"><i class="fas fa-shopping-cart"></i> <span id="cartCountBadge"><?php echo $cart_count; ?></span></a></li>
            </ul>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-content">
                <h1>Power Your Life With Clean Energy</h1>
                <p>Save up to 70% on electricity bills with custom solar solutions. Sustainable, affordable, and reliable.</p>
                <div class="hero-buttons">
                    <a href="calculator.php" class="btn btn-primary">Calculate Savings</a>
                    <a href="contact.php" class="btn btn-secondary">Get Free Quote</a>
                </div>
            </div>
        </section>

        <section class="features">
            <div class="container">
                <h2 class="section-title">Why Choose EcoSolar</h2>
                <div class="features-grid">
                    <div class="feature-card"><i class="fas fa-solar-panel"></i><h3>Premium Panels</h3><p>High-efficiency monocrystalline panels with 25-year warranty.</p></div>
                    <div class="feature-card"><i class="fas fa-charging-station"></i><h3>Smart Storage</h3><p>Battery backup systems to keep you powered 24/7.</p></div>
                    <div class="feature-card"><i class="fas fa-coins"></i><h3>Tax Incentives</h3><p>30% federal tax credit plus local rebates available.</p></div>
                    <div class="feature-card"><i class="fas fa-headset"></i><h3>24/7 Support</h3><p>Dedicated local experts and lifetime monitoring.</p></div>
                </div>
            </div>
        </section>

        <!-- Featured Products Section -->
        <section class="featured-products">
            <div class="container">
                <h2 class="section-title">Featured Products</h2>
                <div class="products-grid">
                    <?php foreach ($featured_products as $product): ?>
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                       <?php if(!empty($product['badge'])) { ?>
    <span class="badge"><?php echo $product['badge']; ?></span>
<?php } ?>
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="price">$<?php echo number_format($product['price'], 2); ?></div>
                        <div class="specs"><?php echo htmlspecialchars($product['specs'] ?? ''); ?></div>
                        <button class="btn-small add-to-cart" data-id="<?php echo $product['id']; ?>" data-name="<?php echo htmlspecialchars($product['name']); ?>" data-price="<?php echo $product['price']; ?>">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Additional Section 1: About Our Mission -->
        <section class="section-padding bg-white">
            <div class="container two-columns">
                <div class="image-placeholder" style="background-image: url('https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg?auto=compress&cs=tinysrgb&w=600'); background-size: cover;"></div>
                <div class="content-block">
                    <h3>Our Mission For a Greener Future</h3>
                    <p>EcoSolar was founded to make renewable energy accessible for every household. We combine cutting-edge solar technology with affordable financing to reduce carbon footprints across the nation.</p>
                    <p>With over 10,000 successful installations, we are proud to be a leader in sustainable transformation.</p>
                    <a href="about.php" class="btn btn-primary" style="background: var(--forest-primary); color: white;">Learn More</a>
                </div>
            </div>
        </section>

        <!-- Additional Section 2: Solar Impact Stats -->
        <section class="section-padding bg-sand">
            <div class="container">
                <h2 class="section-title">Our Impact So Far</h2>
                <div class="stats-grid">
                    <div><div class="stat-number">12,500+</div><p>Homes Powered</p></div>
                    <div><div class="stat-number">45,000</div><p>Tons CO2 Offset</p></div>
                    <div><div class="stat-number">$8.2M</div><p>Customer Savings</p></div>
                </div>
            </div>
        </section>

        <!-- Additional Section 3: Services / Solutions -->
        <section class="section-padding bg-cream">
            <div class="container">
                <h2 class="section-title">Complete Solar Solutions</h2>
                <div class="grid-3">
                    <div class="service-card"><i class="fas fa-home" style="font-size: 2.5rem; color: var(--forest-primary);"></i><h3 style="margin: 16px 0;">Residential Solar</h3><p>Custom rooftop systems for homes of all sizes. Zero down payment options.</p></div>
                    <div class="service-card"><i class="fas fa-building" style="font-size: 2.5rem; color: var(--forest-primary);"></i><h3 style="margin: 16px 0;">Commercial Solar</h3><p>Reduce operational costs with large-scale solar farms and carports.</p></div>
                    <div class="service-card"><i class="fas fa-car-battery" style="font-size: 2.5rem; color: var(--forest-primary);"></i><h3 style="margin: 16px 0;">Battery Storage</h3><p>Store excess energy and stay protected during grid outages.</p></div>
                </div>
            </div>
        </section>

        <!-- Additional Section 4: Customer Testimonials -->
        <section class="section-padding bg-white">
            <div class="container">
                <h2 class="section-title">What Our Customers Say</h2>
                <div class="grid-3">
                    <div class="testimonial-card"><i class="fas fa-quote-left" style="color: var(--sage); font-size: 2rem;"></i><p style="margin: 16px 0;">"EcoSolar transformed our energy bill. We now save over $200 monthly. Professional team from start to finish."</p><h4>- Linda R.</h4></div>
                    <div class="testimonial-card"><i class="fas fa-quote-left" style="color: var(--sage); font-size: 2rem;"></i><p style="margin: 16px 0;">"The installation was seamless and the financing made it affordable. Best investment for our home."</p><h4>- Michael T.</h4></div>
                    <div class="testimonial-card"><i class="fas fa-quote-left" style="color: var(--sage); font-size: 2rem;"></i><p style="margin: 16px 0;">"Customer support is outstanding. They guided us through tax credits and rebates."</p><h4>- Jessica K.</h4></div>
                </div>
            </div>
        </section>

        <!-- Additional Section 5: Technology & Innovation -->
        <section class="section-padding bg-sand">
            <div class="container two-columns">
                <div class="content-block">
                    <h3>Advanced Solar Technology</h3>
                    <p>Our monocrystalline PERC panels achieve up to 22% efficiency, generating more power even in low-light conditions. Integrated smart monitoring lets you track production in real time via mobile app.</p>
                    <p>We partner with Tier-1 manufacturers to ensure reliability and performance for decades.</p>
                </div>
                <div class="image-placeholder" style="background-image: url('https://images.pexels.com/photos/159397/technology-iphone-macbook-tablet-159397.jpeg?auto=compress&cs=tinysrgb&w=600'); background-size: cover;"></div>
            </div>
        </section>

        <!-- Additional Section 6: Financing Options -->
        <section class="section-padding bg-cream">
            <div class="container">
                <h2 class="section-title">Flexible Financing Plans</h2>
                <div class="grid-3">
                    <div class="service-card" style="background: var(--forest-deep); color: white;"><h3 style="color: white;">Zero Down</h3><p>$0 upfront cost with monthly payments lower than your current electric bill.</p><strong>APR from 2.99%</strong></div>
                    <div class="service-card" style="background: var(--forest-deep); color: white;"><h3 style="color: white;">Green Loan</h3><p>Long-term financing up to 25 years with fixed low rates and no prepayment penalty.</p></div>
                    <div class="service-card" style="background: var(--forest-deep); color: white;"><h3 style="color: white;">Lease & PPA</h3><p>Pay only for the energy produced. No maintenance costs ever.</p></div>
                </div>
            </div>
        </section>

        <!-- Additional Section 7: Installation Process -->
        <section class="section-padding bg-white">
            <div class="container">
                <h2 class="section-title">Simple 4-Step Process</h2>
                <div class="features-grid">
                    <div class="feature-card"><i class="fas fa-clipboard-list"></i><h3>1. Consultation</h3><p>Free site assessment and energy audit.</p></div>
                    <div class="feature-card"><i class="fas fa-drafting-compass"></i><h3>2. Design</h3><p>Custom 3D design and permit handling.</p></div>
                    <div class="feature-card"><i class="fas fa-tools"></i><h3>3. Installation</h3><p>Professional installation in 1-2 days.</p></div>
                    <div class="feature-card"><i class="fas fa-check-circle"></i><h3>4. Activation</h3><p>Final inspection and grid connection.</p></div>
                </div>
            </div>
        </section>

        <!-- Additional Section 8: Environmental Commitment -->
        <section class="section-padding bg-sand">
            <div class="container two-columns">
                <div class="image-placeholder" style="background-image: url('https://images.pexels.com/photos/414837/pexels-photo-414837.jpeg?auto=compress&cs=tinysrgb&w=600'); background-size: cover;"></div>
                <div class="content-block">
                    <h3>Commitment to Sustainability</h3>
                    <p>We don't just sell solar; we plant 10 trees for every installation. Our recycling program ensures old panels are disposed of responsibly. Join us in protecting the planet for future generations.</p>
                    <p>EcoSolar is a certified B Corporation meeting high standards of social and environmental performance.</p>
                </div>
            </div>
        </section>

        <section class="cta-showcase">
            <div class="container">
                <div class="cta-card">
                    <h2>Ready for solar? <span>Start your journey today</span></h2>
                    <a href="shop.php" class="btn btn-light">Shop Solar Kits →</a>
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

        // Show toast notification
        function showToast(message, isError = false) {
            const toast = document.createElement('div');
            toast.className = 'toast-notification';
            toast.style.background = isError ? '#e74c3c' : '#2d5a2a';
            toast.innerHTML = message;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }

        // Cart functionality with AJAX
        let cart = [];
        
        async function loadCart() {
            try {
                const formData = new FormData();
                formData.append('action', 'get_cart');
                
                const response = await fetch('index.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                
                if (data.success) {
                    cart = data.cart_items || [];
                    updateCartBadges(data.cart_count);
                    renderCartModal();
                }
            } catch (error) {
                console.error('Error loading cart:', error);
            }
        }
        
        function updateCartBadges(count) {
            const cartBadge = document.getElementById('cartCountBadge');
            if (cartBadge) cartBadge.innerText = count;
        }
        
        async function addToCart(productId, productName, productPrice) {
            try {
                const formData = new FormData();
                formData.append('action', 'add_to_cart');
                formData.append('product_id', productId);
                formData.append('quantity', 1);
                
                const response = await fetch('index.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                
                if (data.success) {
                    showToast(productName + ' added to cart!');
                    updateCartBadges(data.cart_count);
                    await loadCart();
                } else {
                    showToast(data.message || 'Failed to add to cart', true);
                }
            } catch (error) {
                console.error('Error adding to cart:', error);
                showToast('An error occurred', true);
            }
        }
        
        function renderCartModal() {
            const container = document.getElementById('cartItemsList');
            const totalSpan = document.getElementById('cartTotalAmount');
            if (!container) return;
            
            if (!cart || cart.length === 0) {
                container.innerHTML = '<div style="text-align:center; padding:40px;"><i class="fas fa-shopping-bag" style="font-size:3rem; opacity:0.5;"></i><p>Your cart is empty</p><small>Add some solar products!</small></div>';
                if (totalSpan) totalSpan.innerText = '0';
                return;
            }
            
            let total = 0;
            let html = '';
            cart.forEach((item, idx) => {
                total += parseFloat(item.price) * item.quantity;
                html += `<div style="display:flex; justify-content:space-between; border-bottom:1px solid #ddd; padding:12px 0;">
                    <div><strong>${escapeHtml(item.name)}</strong><br><small>$${parseFloat(item.price).toLocaleString()} each</small></div>
                    <div>Quantity: ${item.quantity}</div>
                    <div>$${(parseFloat(item.price) * item.quantity).toLocaleString()}</div>
                </div>`;
            });
            container.innerHTML = html;
            if (totalSpan) totalSpan.innerText = total.toLocaleString();
        }
        
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        // Add to cart buttons
        document.querySelectorAll('.add-to-cart').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const productId = btn.dataset.id;
                const productName = btn.dataset.name;
                const productPrice = btn.dataset.price;
                addToCart(productId, productName, productPrice);
            });
        });
        
        // Cart modal
        const cartIcon = document.getElementById('cartIconNav');
        const modal = document.getElementById('cartModal');
        const closeModal = document.getElementById('closeCartBtn');
        
        if (cartIcon) {
            cartIcon.addEventListener('click', (e) => {
                e.preventDefault();
                renderCartModal();
                modal.style.display = 'flex';
            });
        }
        
        if (closeModal) closeModal.addEventListener('click', () => modal.style.display = 'none');
        
        window.onclick = (e) => {
            if (e.target === modal) modal.style.display = 'none';
        };
        
        const checkoutBtn = document.getElementById('checkoutBtn');
        if (checkoutBtn) {
            checkoutBtn.addEventListener('click', () => {
                if (!cart || cart.length === 0) {
                    showToast('Your cart is empty!', true);
                    return;
                }
                alert('Thank you for your purchase! A solar consultant will contact you within 24 hours.');
                modal.style.display = 'none';
            });
        }
        
        // Load cart on page load
        loadCart();
    </script>
</body>
</html>