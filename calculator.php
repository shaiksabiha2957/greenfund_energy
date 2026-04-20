
<?php
 require_once __DIR__ . '/includes/init.php'; ?>
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/functions.php';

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
    <title>Solar Savings Calculator | EcoSolar - Estimate Your Savings</title>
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

        /* Calculator Section */
        .calculator-section {
            padding: 60px 0;
        }

        .calculator-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            background: var(--white);
            border-radius: 30px;
            padding: 40px;
            box-shadow: var(--shadow-md);
        }

        .calculator-inputs h3,
        .calculator-results h3 {
            font-size: 1.6rem;
            color: var(--forest-deep);
            margin-bottom: 25px;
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
            box-shadow: 0 0 0 3px rgba(45, 90, 42, 0.1);
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 15px 0;
        }

        .checkbox-group input {
            width: auto;
        }

        .btn {
            display: inline-block;
            padding: 14px 32px;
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

        .result-card {
            background: var(--cream);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .result-card .result-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--forest-primary);
            margin: 10px 0;
        }

        .result-note {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
        }

        .savings-breakdown {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }

        .breakdown-item {
            background: var(--white);
            padding: 15px;
            border-radius: 12px;
            text-align: center;
        }

        .breakdown-item .label {
            font-size: 0.85rem;
            color: #6c757d;
        }

        .breakdown-item .value {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--forest-primary);
        }

        /* Quote Section */
        .quote-section {
            padding: 60px 0;
            background: var(--cream);
        }

        .quote-wrapper {
            max-width: 800px;
            margin: 0 auto;
            background: var(--white);
            border-radius: 30px;
            padding: 40px;
            box-shadow: var(--shadow-md);
            text-align: center;
        }

        .quote-wrapper h3 {
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .quote-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 30px;
            text-align: left;
        }

        .quote-form .full-width {
            grid-column: span 2;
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

        /* Features Section */
        .features-section {
            padding: 60px 0;
            background: var(--white);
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

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 32px;
        }

        .feature-item {
            text-align: center;
            padding: 30px;
            background: var(--cream);
            border-radius: 20px;
        }

        .feature-item i {
            font-size: 2.5rem;
            color: var(--forest-primary);
            margin-bottom: 15px;
        }

        .feature-item h4 {
            font-size: 1.3rem;
            margin-bottom: 10px;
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
            .calculator-wrapper {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            .quote-form {
                grid-template-columns: 1fr;
            }
            .quote-form .full-width {
                grid-column: span 1;
            }
            .page-header h1 { font-size: 2.5rem; }
            .nav-links { display: none; }
            .mobile-toggle { display: block; }
            .nav-links.show { display: flex; flex-direction: column; position: absolute; top: 80px; left: 0; right: 0; background: white; padding: 24px; box-shadow: var(--shadow-md); z-index: 999; }
            .container { padding: 0 20px; }
            .savings-breakdown {
                grid-template-columns: 1fr;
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
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="solutions.php">Solutions</a></li>
                <li><a href="financing.php">Financing</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="calculator.php" class="active">Calculator</a></li>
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
                <h1>Solar Savings Estimator</h1>
                <p>See how much you can save by switching to solar energy</p>
            </div>
        </section>

        <!-- Calculator Section -->
        <section class="calculator-section">
            <div class="container">
                <div class="calculator-wrapper">
                    <!-- Input Section -->
                    <div class="calculator-inputs">
                        <h3>Enter Your Information</h3>
                        <form method="POST" action="" id="calculatorForm">
                            <div class="form-group">
                                <label>Select Your State</label>
                                <select name="state" id="stateSelect">
                                    <?php foreach ($states as $state): ?>
                                    <option value="<?php echo $state['state_code']; ?>" <?php echo $selected_state == $state['state_code'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($state['state_name']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Monthly Electricity Bill ($)</label>
                                <input type="number" name="monthly_bill" id="monthlyBill" value="<?php echo $monthly_bill; ?>" step="10" required>
                            </div>
                            <div class="form-group">
                                <label>Average Sun Hours per Day</label>
                                <input type="number" name="sun_hours" id="sunHours" value="<?php echo $sun_hours; ?>" step="0.5">
                            </div>
                            <div class="checkbox-group">
                                <input type="checkbox" name="sun_hours_manual" id="sunHoursManual">
                                <label for="sunHoursManual">Use custom sun hours (uncheck to use state average)</label>
                            </div>
                            <div class="form-group">
                                <label>System Size (kW) - Optional</label>
                                <input type="number" name="system_size" id="systemSize" placeholder="Auto estimate" step="0.5">
                                <small>Leave empty for automatic estimation</small>
                            </div>
                            <button type="submit" name="calculate" class="btn btn-primary">Calculate Savings</button>
                        </form>
                    </div>

                    <!-- Results Section -->
                    <div class="calculator-results">
                        <h3>Your Potential Savings</h3>
                        <?php if ($calculation_result): ?>
                            <div class="result-card">
                                <div class="result-value">$<?php echo number_format($calculation_result['annual_savings']); ?></div>
                                <p>Estimated Annual Savings</p>
                            </div>
                            <div class="result-card">
                                <div class="result-value">$<?php echo number_format($calculation_result['twenty_year_savings']); ?></div>
                                <p>20-Year Total Savings</p>
                            </div>
                            <div class="savings-breakdown">
                                <div class="breakdown-item">
                                    <div class="label">Recommended System Size</div>
                                    <div class="value"><?php echo $calculation_result['system_size']; ?> kW</div>
                                </div>
                                <div class="breakdown-item">
                                    <div class="label">Estimated System Cost</div>
                                    <div class="value">$<?php echo number_format($calculation_result['estimated_cost']); ?></div>
                                </div>
                                <div class="breakdown-item">
                                    <div class="label">Payback Period</div>
                                    <div class="value"><?php echo $calculation_result['payback_years']; ?> years</div>
                                </div>
                                <div class="breakdown-item">
                                    <div class="label">ROI (20 years)</div>
                                    <div class="value"><?php echo $calculation_result['roi_percentage']; ?>%</div>
                                </div>
                                <div class="breakdown-item">
                                    <div class="label">Annual Production</div>
                                    <div class="value"><?php echo number_format($calculation_result['annual_production']); ?> kWh</div>
                                </div>
                                <div class="breakdown-item">
                                    <div class="label">CO₂ Reduction</div>
                                    <div class="value"><?php echo $calculation_result['co2_reduction']; ?> tons/year</div>
                                </div>
                            </div>
                            <div class="result-note">
                                *Based on average electricity rate. Actual savings may vary based on location, energy usage, and system orientation.
                            </div>
                        <?php else: ?>
                            <div class="result-card">
                                <p style="text-align: center; color: #6c757d;">Enter your monthly bill and click "Calculate Savings" to see your potential savings.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- Quote Request Section -->
        <section class="quote-section">
            <div class="container">
                <div class="quote-wrapper">
                    <h3>Get Your Personalized Quote</h3>
                    <p>Fill out the form below and one of our solar specialists will contact you with a custom quote.</p>
                    
                    <?php if ($quote_success): ?>
                        <div class="alert-success">
                            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($quote_success); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($quote_error): ?>
                        <div class="alert-error">
                            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($quote_error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" class="quote-form">
                        <input type="hidden" name="quote_monthly_bill" id="quoteMonthlyBill" value="<?php echo $calculation_result ? $monthly_bill : ''; ?>">
                        <input type="hidden" name="quote_system_size" id="quoteSystemSize" value="<?php echo $calculation_result ? $calculation_result['system_size'] : ''; ?>">
                        <input type="hidden" name="quote_savings" id="quoteSavings" value="<?php echo $calculation_result ? $calculation_result['annual_savings'] : ''; ?>">
                        
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="quote_name" required>
                        </div>
                        <div class="form-group">
                            <label>Email Address *</label>
                            <input type="email" name="quote_email" required>
                        </div>
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="tel" name="quote_phone">
                        </div>
                        <div class="form-group">
                            <label>Property Address</label>
                            <input type="text" name="quote_address" placeholder="Street, City, State, ZIP">
                        </div>
                        <div class="full-width">
                            <button type="submit" name="request_quote" class="btn btn-primary">Request Free Quote →</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="features-section">
            <div class="container">
                <h2 class="section-title">Why Go Solar With EcoSolar</h2>
                <div class="features-grid">
                    <div class="feature-item">
                        <i class="fas fa-dollar-sign"></i>
                        <h4>Save Money</h4>
                        <p>Reduce or eliminate your electricity bills</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-leaf"></i>
                        <h4>Eco-Friendly</h4>
                        <p>Reduce your carbon footprint</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-chart-line"></i>
                        <h4>Increase Home Value</h4>
                        <p>Solar panels increase property value</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-shield-alt"></i>
                        <h4>Energy Independence</h4>
                        <p>Protect against rising energy costs</p>
                    </div>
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

    <script>
        // Mobile menu toggle
        const toggleBtn = document.getElementById('mobileToggle');
        const navLinks = document.getElementById('navLinks');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                navLinks.classList.toggle('show');
            });
        }

        // State selection auto-fill sun hours
        const stateSelect = document.getElementById('stateSelect');
        const sunHoursInput = document.getElementById('sunHours');
        const sunHoursManual = document.getElementById('sunHoursManual');
        
        // State sun hours mapping
        const stateSunHours = {
            'CA': 5.5, 'TX': 5.0, 'NY': 4.0, 'FL': 5.2, 'IL': 4.2,
            'PA': 4.0, 'OH': 3.8, 'GA': 4.8, 'NC': 4.7, 'MI': 3.9,
            'AZ': 6.0, 'CO': 5.3, 'NV': 5.8, 'OR': 4.2, 'WA': 3.8,
            'MA': 4.1, 'NJ': 4.3, 'VA': 4.5, 'MD': 4.4, 'MN': 4.0
        };
        
        if (stateSelect) {
            stateSelect.addEventListener('change', function() {
                if (!sunHoursManual.checked) {
                    const stateCode = this.value;
                    if (stateSunHours[stateCode]) {
                        sunHoursInput.value = stateSunHours[stateCode];
                    }
                }
            });
        }
        
        // Update hidden quote fields when calculator is used
        const calculatorForm = document.getElementById('calculatorForm');
        if (calculatorForm) {
            calculatorForm.addEventListener('submit', function() {
                setTimeout(function() {
                    const monthlyBill = document.getElementById('monthlyBill').value;
                    const systemSize = document.getElementById('systemSize').value;
                    const annualSavingsElem = document.querySelector('.result-card .result-value');
                    
                    if (annualSavingsElem) {
                        const savings = annualSavingsElem.innerText.replace('$', '').replace(',', '');
                        document.getElementById('quoteMonthlyBill').value = monthlyBill;
                        document.getElementById('quoteSystemSize').value = systemSize || 'auto';
                        document.getElementById('quoteSavings').value = savings;
                    }
                }, 100);
            });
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