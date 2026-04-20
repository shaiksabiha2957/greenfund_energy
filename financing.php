<?php 
require_once __DIR__ . '/includes/init.php'; ?>
<?php
$calculated_payment = "";
$incentives = [];
$application_success = "";
$application_error = "";
?>
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/functions.php';
<?php
$loan_products = getLoanProducts($db);
?>

$database = new Database();
$db = $database->getConnection();

// global cart count for navbar
$user_id = $_SESSION['user_id'] ?? null;
$cart_count = getCartCount($db, $user_id);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Financing Options | EcoSolar - Flexible Solar Loans</title>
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

        /* Section Titles */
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

        /* Financing Grid */
        .financing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 32px;
            padding: 60px 0;
        }

        .finance-option {
            background: var(--white);
            padding: 40px 30px;
            text-align: center;
            border-radius: 20px;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .finance-option:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-md);
        }

        .finance-option i {
            font-size: 3rem;
            color: var(--forest-primary);
            margin-bottom: 20px;
        }

        .finance-option h3 {
            font-size: 1.6rem;
            margin-bottom: 15px;
            color: var(--forest-deep);
        }

        .finance-option p {
            color: #2c3e2a;
            line-height: 1.6;
        }

        /* Loan Products Section */
        .loan-products {
            padding: 60px 0;
            background: var(--cream);
        }

        .loan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 32px;
        }

        .loan-card {
            background: var(--white);
            border-radius: 20px;
            padding: 35px;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            position: relative;
        }

        .loan-card.popular {
            border: 2px solid var(--forest-primary);
            transform: scale(1.02);
        }

        .popular-badge {
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--forest-primary);
            color: white;
            padding: 5px 20px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .loan-card h3 {
            font-size: 1.6rem;
            color: var(--forest-deep);
            margin-bottom: 10px;
            text-align: center;
        }

        .interest-rate {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            color: var(--forest-primary);
            margin: 15px 0;
        }

        .interest-rate span {
            font-size: 1rem;
            font-weight: normal;
        }

        .loan-card ul {
            list-style: none;
            margin: 20px 0;
        }

        .loan-card li {
            margin: 12px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .loan-card li i {
            color: var(--forest-primary);
            width: 20px;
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
            text-align: center;
        }

        .btn-primary {
            background: var(--forest-primary);
            color: white;
            width: 100%;
        }

        .btn-primary:hover {
            background: var(--forest-deep);
            transform: translateY(-3px);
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

        /* Calculator Section */
        .calculator-section {
            padding: 60px 0;
            background: var(--sand);
        }

        .calculator-wrapper {
            max-width: 600px;
            margin: 0 auto;
            background: var(--white);
            padding: 40px;
            border-radius: 24px;
            box-shadow: var(--shadow-md);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--forest-deep);
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-size: 1rem;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--forest-primary);
        }

        .result-box {
            text-align: center;
            margin-top: 25px;
            padding: 20px;
            background: var(--cream);
            border-radius: 16px;
        }

        .result-box h3 {
            font-size: 1.8rem;
            color: var(--forest-primary);
        }

        /* Incentives Section */
        .incentives-section {
            padding: 60px 0;
            background: var(--white);
        }

        .incentives-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 32px;
        }

        .incentive-card {
            background: var(--cream);
            padding: 30px;
            border-radius: 20px;
            text-align: center;
        }

        .incentive-card i {
            font-size: 2.5rem;
            color: var(--forest-primary);
            margin-bottom: 15px;
        }

        .incentive-card h3 {
            font-size: 1.4rem;
            margin-bottom: 10px;
        }

        .incentive-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--forest-primary);
            margin: 15px 0;
        }

        /* Application Form */
        .application-section {
            padding: 60px 0;
            background: var(--cream);
        }

        .application-wrapper {
            max-width: 800px;
            margin: 0 auto;
            background: var(--white);
            padding: 40px;
            border-radius: 24px;
            box-shadow: var(--shadow-md);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 4px solid #dc3545;
        }

        /* CTA Section */
        .cta-finance {
            text-align: center;
            padding: 60px 0;
            background: var(--forest-deep);
        }

        .cta-finance .btn {
            background: var(--cream);
            color: var(--forest-deep);
            padding: 14px 40px;
            font-size: 1.1rem;
        }

        .cta-finance .btn:hover {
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
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            .page-header h1 { font-size: 2.5rem; }
            .nav-links { display: none; }
            .mobile-toggle { display: block; }
            .nav-links.show { display: flex; flex-direction: column; position: absolute; top: 80px; left: 0; right: 0; background: white; padding: 24px; box-shadow: var(--shadow-md); z-index: 999; }
            .container { padding: 0 20px; }
            .loan-card.popular { transform: scale(1); }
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
                <li><a href="about.php">About</a></li>
                <li><a href="solutions.php">Solutions</a></li>
                <li><a href="financing.php" class="active">Financing</a></li>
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
                <h1>Flexible Financing & Incentives</h1>
                <p>Make solar energy affordable with our low-interest loans and government incentives</p>
            </div>
        </section>

        <!-- Financing Options Grid -->
        <div class="container">
            <div class="financing-grid">
                <div class="finance-option">
                    <i class="fas fa-percent"></i>
                    <h3>0% Interest Loans</h3>
                    <p>Qualified homeowners can finance with zero down and 0% APR for 12 months. Perfect for immediate savings.</p>
                </div>
                <div class="finance-option">
                    <i class="fas fa-hand-holding-usd"></i>
                    <h3>Federal Tax Credit (30%)</h3>
                    <p>Claim 30% of total system cost on your taxes - no cap. Save thousands on your solar investment.</p>
                </div>
                <div class="finance-option">
                    <i class="fas fa-sun"></i>
                    <h3>PPA & Leasing</h3>
                    <p>Pay only for the energy you produce with $0 upfront. No maintenance costs ever.</p>
                </div>
                <div class="finance-option">
                    <i class="fas fa-chart-line"></i>
                    <h3>Net Metering</h3>
                    <p>Sell excess energy back to the grid and lower your bills instantly. Get credit for every kWh you produce.</p>
                </div>
            </div>
        </div>

        <!-- Loan Products Section -->
        <section class="loan-products">
            <div class="container">
                <h2 class="section-title">Our Loan Products</h2>
                <div class="loan-grid">
                    <?php if(!empty($loan_products)) { ?>
    <?php foreach($loan_products as $loan) { ?>
        <div class="loan-card">
            <h3><?php echo $loan['name'] ?? 'Loan Plan'; ?></h3>
            <p><?php echo $loan['description']; ?></p>
        </div>
    <?php } ?>
<?php } ?>
                    <div class="loan-card <?php echo $index == 1 ? 'popular' : ''; ?>">
                        <?php if ($index == 1): ?>
                            <div class="popular-badge">Most Popular</div>
                        <?php endif; ?>
                        <h3><?php echo htmlspecialchars($loan['name']); ?></h3>
                        <div class="interest-rate"><?php echo $loan['interest_rate']; ?>% <span>APR</span></div>
                        <p style="text-align: center; margin-bottom: 20px;"><?php echo htmlspecialchars($loan['description']); ?></p>
                        <ul>
                            <li><i class="fas fa-check-circle"></i> Terms: <?php echo $loan['min_term']; ?>-<?php echo $loan['max_term']; ?> years</li>
                            <li><i class="fas fa-dollar-sign"></i> Amount: $<?php echo number_format((float)$variable, 2);($loan['min_amount']); ?> - $<?php echo number_format($loan['max_amount']); ?></li>
                            <li><i class="fas fa-arrow-down"></i> Down Payment: <?php echo $loan['down_payment_required']; ?>% required</li>
                            <li><i class="fas fa-file-alt"></i> <?php echo htmlspecialchars($loan['requirements']); ?></li>
                        </ul>
                        <button class="btn btn-primary apply-now" data-plan="<?php echo htmlspecialchars($loan['name']); ?>">Apply Now →</button>
                    </div>
                
                </div>
            </div>
        </section>

        <!-- Payment Calculator -->
        <section class="calculator-section">
            <div class="container">
                <div class="calculator-wrapper">
                    <h3 style="text-align: center; margin-bottom: 25px;">Calculate Your Monthly Payment</h3>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label>Loan Amount ($)</label>
                            <input type="number" name="loan_amount" id="loanAmount" value="25000" step="1000" required>
                        </div>
                        <div class="form-group">
                            <label>Interest Rate (%)</label>
                            <input type="number" name="interest_rate" id="interestRate" value="2.99" step="0.1" required>
                        </div>
                        <div class="form-group">
                            <label>Loan Term (years)</label>
                            <select name="loan_term_years" id="loanTerm">
                                <option value="5">5 years</option>
                                <option value="10" selected>10 years</option>
                                <option value="15">15 years</option>
                                <option value="20">20 years</option>
                                <option value="25">25 years</option>
                            </select>
                        </div>
                        <button type="submit" name="calculate_payment" class="btn btn-primary">Calculate Payment</button>
                    </form>
                    
                    <?php if ($calculated_payment !== null): ?>
                    <div class="result-box">
                        <h3>Estimated Monthly Payment</h3>
                        echo number_format((float)$value, 2);
                        <h3 style="color: var(--forest-primary);">$<?php echo number_format($calculated_payment, 2); ?></h3>
                        <p style="margin-top: 10px;">*This is an estimate. Actual rates may vary based on credit approval.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Incentives Section -->
        <section class="incentives-section">
            <div class="container">
                <h2 class="section-title">Available Incentives</h2>
                <div class="incentives-grid">
                    <?php foreach ($incentives as $incentive): ?>
                    <div class="incentive-card">
                        <i class="fas fa-tag"></i>
                        <h3><?php echo htmlspecialchars($incentive['name']); ?></h3>
                        <div class="incentive-value"><?php echo htmlspecialchars($incentive['value']); ?></div>
                        <p><?php echo htmlspecialchars($incentive['description']); ?></p>
                        <small style="display: block; margin-top: 15px; color: #6c757d;"><?php echo htmlspecialchars($incentive['eligibility']); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Financing Application Form -->
        <section class="application-section">
            <div class="container">
                <div class="application-wrapper">
                    <h3 style="text-align: center; margin-bottom: 25px;">Apply for Financing</h3>
                    
                    <?php if ($application_success): ?>
                        <div class="alert-success">
                            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($application_success); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($application_error): ?>
                        <div class="alert-error">
                            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($application_error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Full Name *</label>
                                <input type="text" name="full_name" required value="<?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : ''; ?>">
                            </div>
                            <div class="form-group">
                                <label>Email Address *</label>
                                <input type="email" name="email" required value="<?php echo isset($_SESSION['user_email']) ? htmlspecialchars($_SESSION['user_email']) : ''; ?>">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Phone Number *</label>
                                <input type="tel" name="phone" required>
                            </div>
                            <div class="form-group">
                                <label>Property Type</label>
                                <select name="property_type">
                                    <option value="residential">Residential Home</option>
                                    <option value="commercial">Commercial Building</option>
                                    <option value="industrial">Industrial Facility</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Property Address *</label>
                            <input type="text" name="address" required placeholder="Street address, city, state, ZIP">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Estimated System Cost ($) *</label>
                                <input type="number" name="estimated_cost" required step="1000" placeholder="25000">
                            </div>
                            <div class="form-group">
                                <label>Down Payment ($)</label>
                                <input type="number" name="down_payment" step="1000" value="0">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Preferred Loan Term (years)</label>
                                <select name="loan_term">
                                    <option value="5">5 years</option>
                                    <option value="10" selected>10 years</option>
                                    <option value="15">15 years</option>
                                    <option value="20">20 years</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Preferred Plan</label>
                                <select name="preferred_plan" id="preferredPlan">
                                    <option value="">Select a plan</option>
                                    <?php foreach ($loan_products as $loan): ?>
                                    <option value="<?php echo htmlspecialchars($loan['name']); ?>"><?php echo htmlspecialchars($loan['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Annual Income ($)</label>
                                <input type="number" name="annual_income" step="5000" placeholder="75000">
                            </div>
                            <div class="form-group">
                                <label>Credit Score Range</label>
                                <select name="credit_score">
                                    <option value="">Select range</option>
                                    <option value="750+">750+ (Excellent)</option>
                                    <option value="700-749">700-749 (Good)</option>
                                    <option value="650-699">650-699 (Fair)</option>
                                    <option value="600-649">600-649 (Below Average)</option>
                                    <option value="below 600">Below 600</option>
                                </select>
                            </div>
                        </div>
                        <button type="submit" name="apply_financing" class="btn btn-primary">Submit Application →</button>
                    </form>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-finance">
            <div class="container">
                <a href="calculator.php" class="btn">Estimate Your Savings →</a>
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
                <?php if (isset($newsletter_message) && $newsletter_message): ?>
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

        // Set preferred plan when clicking Apply Now buttons
        document.querySelectorAll('.apply-now').forEach(button => {
            button.addEventListener('click', () => {
                const planName = button.getAttribute('data-plan');
                const preferredPlanSelect = document.getElementById('preferredPlan');
                if (preferredPlanSelect) {
                    for (let i = 0; i < preferredPlanSelect.options.length; i++) {
                        if (preferredPlanSelect.options[i].value === planName) {
                            preferredPlanSelect.selectedIndex = i;
                            break;
                        }
                    }
                }
                // Scroll to application form
                document.querySelector('.application-wrapper').scrollIntoView({ behavior: 'smooth' });
            });
        });

        // Real-time calculator update
        const loanAmount = document.getElementById('loanAmount');
        const interestRate = document.getElementById('interestRate');
        const loanTerm = document.getElementById('loanTerm');
        
        function calculatePaymentRealTime() {
            const amount = parseFloat(loanAmount.value) || 0;
            const rate = (parseFloat(interestRate.value) || 0) / 100 / 12;
            const years = parseInt(loanTerm.value) || 10;
            const months = years * 12;
            
            if (amount <= 0) return;
            
            let payment;
            if (rate == 0) {
                payment = amount / months;
            } else {
                payment = amount * rate * Math.pow(1 + rate, months) / (Math.pow(1 + rate, months) - 1);
            }
            
            const resultDiv = document.querySelector('.result-box');
            if (resultDiv && !isNaN(payment) && isFinite(payment)) {
                if (!document.querySelector('.result-box h3:first-of-type')) {
                    resultDiv.innerHTML = `<h3>Estimated Monthly Payment</h3><h3 style="color: var(--forest-primary);">$${payment.toFixed(2)}</h3><p style="margin-top: 10px;">*This is an estimate. Actual rates may vary based on credit approval.</p>`;
                } else {
                    const paymentSpan = resultDiv.querySelector('h3:last-of-type');
                    if (paymentSpan) paymentSpan.innerHTML = `$${payment.toFixed(2)}`;
                }
            }
        }
        
        if (loanAmount && interestRate && loanTerm) {
            loanAmount.addEventListener('input', calculatePaymentRealTime);
            interestRate.addEventListener('input', calculatePaymentRealTime);
            loanTerm.addEventListener('change', calculatePaymentRealTime);
        }

        // Cart system
        let cart = JSON.parse(localStorage.getItem('ecoSolarCart')) || [];
        
        function updateCartUI() {
            const badge = document.getElementById('cartCountBadge');
            const count = cart.reduce((sum, item) => sum + item.quantity, 0);
            if (badge) badge.innerText = count;
            localStorage.setItem('ecoSolarCart', JSON.stringify(cart));
        }
        
        updateCartUI();
    </script>
</body>
</html>