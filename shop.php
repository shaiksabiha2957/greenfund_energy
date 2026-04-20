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
    <title>Shop Solar Kits | EcoSolar - Premium Solar Products</title>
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

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, var(--forest-deep) 0%, var(--forest-primary) 100%);
            color: white;
            padding: 60px 0;
            text-align: center;
        }

        .page-header h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        .page-header p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto;
            opacity: 0.9;
        }

        /* Product Grid */
        .products-section {
            padding: 60px 0;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 32px;
            margin-top: 20px;
        }

        .product-card {
            background: var(--white);
            border-radius: 24px;
            padding: 24px;
            box-shadow: var(--shadow-sm);
            text-align: center;
            transition: var(--transition);
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-md);
        }

        .product-card img {
            width: 100%;
            height: 220px;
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
            font-size: 1.4rem;
            margin-bottom: 8px;
            color: var(--forest-deep);
        }

        .product-card .price {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--forest-primary);
            margin: 12px 0;
        }

        .product-card .description {
            color: #5a6e7c;
            font-size: 0.9rem;
            margin: 8px 0;
            line-height: 1.5;
        }

        .product-card .specs {
            font-size: 0.75rem;
            color: #6c8b6e;
            margin: 12px 0;
        }

        .btn {
            display: inline-block;
            padding: 10px 24px;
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

        /* Cart Sidebar */
        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -400px;
            width: 400px;
            height: 100%;
            background: var(--white);
            z-index: 2000;
            padding: 24px;
            box-shadow: -2px 0 30px rgba(0, 0, 0, 0.15);
            overflow-y: auto;
            transition: right 0.3s ease;
        }

        .cart-sidebar.open {
            right: 0;
        }

        .cart-sidebar h3 {
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--sage);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .close-cart {
            cursor: pointer;
            font-size: 1.2rem;
            color: #888;
            transition: color 0.2s;
        }

        .close-cart:hover {
            color: var(--forest-primary);
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .cart-item-info {
            flex: 1;
        }

        .cart-item-name {
            font-weight: 600;
            margin-bottom: 4px;
        }

        .cart-item-price {
            font-size: 0.85rem;
            color: var(--forest-primary);
        }

        .cart-item-qty {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cart-item-qty button {
            background: var(--cream);
            border: none;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            cursor: pointer;
            font-weight: bold;
            transition: var(--transition);
        }

        .cart-item-qty button:hover {
            background: var(--sage);
        }

        .remove-item {
            background: none;
            border: none;
            color: #e67e22;
            cursor: pointer;
            font-size: 1rem;
            margin-left: 12px;
        }

        .cart-total {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 2px solid var(--sage);
            text-align: right;
        }

        .cart-total p {
            margin: 8px 0;
        }

        .empty-cart {
            text-align: center;
            color: #888;
            padding: 40px 0;
        }

        .floating-cart-btn {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: var(--forest-primary);
            color: white;
            border: none;
            padding: 14px 24px;
            border-radius: 50px;
            font-weight: bold;
            z-index: 200;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: var(--transition);
            font-size: 1rem;
            font-family: inherit;
        }

        .floating-cart-btn:hover {
            transform: scale(1.05);
            background: var(--forest-deep);
        }

        /* Overlay */
        .cart-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1999;
            display: none;
        }

        .cart-overlay.show {
            display: block;
        }

        /* Checkout Form */
        .checkout-form {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .checkout-form h4 {
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 12px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
        }

        /* Toast Notification */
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

        /* Footer */
        footer {
            background: var(--forest-deep);
            color: var(--sage);
            padding: 40px 0 20px;
            margin-top: 40px;
        }

        .footer-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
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

        .newsletter {
            display: flex;
            margin-top: 10px;
        }

        .newsletter input {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 40px 0 0 40px;
            font-family: inherit;
        }

        .newsletter button {
            background: var(--forest-primary);
            border: none;
            padding: 0 15px;
            border-radius: 0 40px 40px 0;
            color: white;
            cursor: pointer;
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            margin-top: 30px;
            border-top: 1px solid rgba(181, 201, 168, 0.2);
        }

        @media (max-width: 768px) {
            .cart-sidebar {
                width: 100%;
                right: -100%;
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
                padding: 20px;
                box-shadow: var(--shadow-md);
                z-index: 999;
            }
            .container {
                padding: 0 16px;
            }
            .products-grid {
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
            <button class="mobile-toggle" id="mobileToggle">
                <i class="fas fa-bars"></i>
            </button>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="solutions.php">Solutions</a></li>
                <li><a href="financing.php">Financing</a></li>
                <li><a href="shop.php" class="active">Shop</a></li>
                <li><a href="calculator.php">Calculator</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if ($user_id): ?>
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
        <section class="page-header">
            <div class="container">
                <h1>Solar Shop — Premium Kits</h1>
                <p>High-efficiency solar solutions with warranty & free shipping</p>
            </div>
        </section>

        <section class="products-section">
            <div class="container">
                <div class="products-grid" id="productsContainer">
                    <?php foreach ($products as $product): ?>
                    <div class="product-card" data-id="<?php echo $product['id']; ?>">
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.src='https://placehold.co/400x250?text=Solar+Panel'">
                        <?php if ($product['badge']): ?>
                            <div class="badge"><?php echo htmlspecialchars($product['badge']); ?></div>
                        <?php endif; ?>
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <div class="price">$<?php echo number_format($product['price'], 2); ?></div>
                        <div class="description"><?php echo htmlspecialchars($product['description']); ?></div>
                        <div class="specs"><?php echo htmlspecialchars($product['specs']); ?></div>
                        <button class="btn btn-primary add-to-cart" data-id="<?php echo $product['id']; ?>">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    </main>

    <!-- Cart Sidebar -->
    <div class="cart-overlay" id="cartOverlay"></div>
    <div class="cart-sidebar" id="cartSidebar">
        <h3>Shopping Cart <i class="fas fa-times close-cart" id="closeCart"></i></h3>
        <div id="cartItemsList"></div>
        <div class="cart-total" id="cartTotalSection" style="display: none;">
            <p>Subtotal: $<span id="cartSubtotal">0</span></p>
            <p>Tax (8%): $<span id="cartTax">0</span></p>
            <p><strong>Total: $<span id="cartTotal">0</span></strong></p>
        </div>
        <div class="checkout-form" id="checkoutForm" style="display: none;">
            <h4>Checkout Information</h4>
            <div class="form-group">
                <input type="text" id="customerName" placeholder="Full Name *" required>
            </div>
            <div class="form-group">
                <input type="email" id="customerEmail" placeholder="Email Address *" required>
            </div>
            <div class="form-group">
                <input type="tel" id="customerPhone" placeholder="Phone Number">
            </div>
            <div class="form-group">
                <textarea id="shippingAddress" rows="3" placeholder="Shipping Address *" required></textarea>
            </div>
            <button id="checkoutBtn" class="btn btn-primary" style="width:100%;">Place Order →</button>
        </div>
    </div>

    <button id="viewCartBtn" class="floating-cart-btn">
        <i class="fas fa-shopping-cart"></i> Cart (<span id="cartFloatingCount"><?php echo $cart_count; ?></span>)
    </button>

    <footer>
        <div class="container footer-container">
            <div class="footer-col">
                <div class="logo"><img src="https://placehold.co/35x35/2d5a2a/ffffff?text=ES"> EcoSolar</div>
                <p>Clean energy for everyone.</p>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <a href="shop.php">Shop</a>
                <a href="financing.php">Financing</a>
                <a href="calculator.php">Calculator</a>
            </div>
            <div class="footer-col">
                <h4>Support</h4>
                <a href="contact.php">Contact</a>
                <a href="#">FAQ</a>
                <a href="#">Warranty</a>
            </div>
            <div class="footer-col">
                <h4>Newsletter</h4>
                <div class="newsletter">
                    <input type="email" id="newsletterEmail" placeholder="Your email">
                    <button id="newsletterBtn">→</button>
                </div>
            </div>
        </div>
        <div class="copyright">© 2025 EcoSolar — Power your future</div>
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

        // Cart functionality with AJAX
        let currentUserId = <?php echo $user_id ? $user_id : 'null'; ?>;
        
        // Show toast notification
        function showToast(message, isError = false) {
            const toast = document.createElement('div');
            toast.className = 'toast-notification';
            toast.style.background = isError ? '#e74c3c' : '#2d5a2a';
            toast.innerHTML = message;
            document.body.appendChild(toast);
            setTimeout(() => toast.remove(), 3000);
        }

        // Load cart items
        async function loadCart() {
            try {
                const formData = new FormData();
                formData.append('action', 'get_cart');
                
                const response = await fetch('shop.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                
                if (data.success) {
                    updateCartUI(data);
                }
            } catch (error) {
                console.error('Error loading cart:', error);
            }
        }

        // Update cart UI
        function updateCartUI(data) {
            const cartItemsList = document.getElementById('cartItemsList');
            const cartTotalSection = document.getElementById('cartTotalSection');
            const checkoutForm = document.getElementById('checkoutForm');
            const cartFloatingCount = document.getElementById('cartFloatingCount');
            const cartCountBadge = document.getElementById('cartCountBadge');
            
            const cartCount = data.cart_count || 0;
            if (cartFloatingCount) cartFloatingCount.innerText = cartCount;
            if (cartCountBadge) cartCountBadge.innerText = cartCount;
            
            if (!data.cart_items || data.cart_items.length === 0) {
                cartItemsList.innerHTML = '<div class="empty-cart"><i class="fas fa-shopping-bag" style="font-size:3rem; opacity:0.5;"></i><p>Your cart is empty</p><small>Add some solar products!</small></div>';
                cartTotalSection.style.display = 'none';
                checkoutForm.style.display = 'none';
                return;
            }
            
            let cartHTML = '';
            data.cart_items.forEach(item => {
                cartHTML += `
                    <div class="cart-item" data-id="${item.id}">
                        <div class="cart-item-info">
                            <div class="cart-item-name">${escapeHtml(item.name)}</div>
                            <div class="cart-item-price">$${item.price.toLocaleString()} each</div>
                        </div>
                        <div class="cart-item-qty">
                            <button class="qty-decr" data-id="${item.id}">-</button>
                            <span style="min-width: 28px; text-align:center;">${item.quantity}</span>
                            <button class="qty-incr" data-id="${item.id}">+</button>
                            <button class="remove-item" data-id="${item.id}" title="Remove"><i class="fas fa-trash-alt"></i></button>
                        </div>
                    </div>
                `;
            });
            cartItemsList.innerHTML = cartHTML;
            
            document.getElementById('cartSubtotal').innerText = data.subtotal.toLocaleString();
            document.getElementById('cartTax').innerText = data.tax.toLocaleString();
            document.getElementById('cartTotal').innerText = data.total.toLocaleString();
            cartTotalSection.style.display = 'block';
            checkoutForm.style.display = 'block';
            
            // Attach event listeners
            document.querySelectorAll('.qty-decr').forEach(btn => {
                btn.addEventListener('click', () => updateQuantity(parseInt(btn.dataset.id), -1));
            });
            document.querySelectorAll('.qty-incr').forEach(btn => {
                btn.addEventListener('click', () => updateQuantity(parseInt(btn.dataset.id), 1));
            });
            document.querySelectorAll('.remove-item').forEach(btn => {
                btn.addEventListener('click', () => removeItem(parseInt(btn.dataset.id)));
            });
        }

        // Update quantity
        async function updateQuantity(cartItemId, change) {
            const itemDiv = document.querySelector(`.cart-item[data-id="${cartItemId}"]`);
            const qtySpan = itemDiv?.querySelector('.cart-item-qty span');
            let currentQty = qtySpan ? parseInt(qtySpan.innerText) : 1;
            let newQty = currentQty + change;
            
            if (newQty < 1) {
                await removeItem(cartItemId);
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('action', 'update_quantity');
                formData.append('cart_item_id', cartItemId);
                formData.append('quantity', newQty);
                
                const response = await fetch('shop.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                
                if (data.success) {
                    await loadCart();
                } else {
                    showToast(data.message || 'Failed to update quantity', true);
                }
            } catch (error) {
                console.error('Error updating quantity:', error);
                showToast('An error occurred', true);
            }
        }

        // Remove item from cart
        async function removeItem(cartItemId) {
            try {
                const formData = new FormData();
                formData.append('action', 'remove_from_cart');
                formData.append('cart_item_id', cartItemId);
                
                const response = await fetch('shop.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                
                if (data.success) {
                    await loadCart();
                    showToast('Item removed from cart');
                } else {
                    showToast(data.message || 'Failed to remove item', true);
                }
            } catch (error) {
                console.error('Error removing item:', error);
                showToast('An error occurred', true);
            }
        }

        // Add to cart
        async function addToCart(productId) {
            try {
                const formData = new FormData();
                formData.append('action', 'add_to_cart');
                formData.append('product_id', productId);
                formData.append('quantity', 1);
                
                const response = await fetch('shop.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                
                if (data.success) {
                    showToast(data.message);
                    const cartFloatingCount = document.getElementById('cartFloatingCount');
                    if (cartFloatingCount) cartFloatingCount.innerText = data.cart_count;
                    const cartCountBadge = document.getElementById('cartCountBadge');
                    if (cartCountBadge) cartCountBadge.innerText = data.cart_count;
                    if (document.getElementById('cartSidebar').classList.contains('open')) {
                        await loadCart();
                    }
                } else {
                    showToast(data.message || 'Failed to add to cart', true);
                }
            } catch (error) {
                console.error('Error adding to cart:', error);
                showToast('An error occurred', true);
            }
        }

        // Checkout
        async function checkout() {
            const customerName = document.getElementById('customerName').value.trim();
            const customerEmail = document.getElementById('customerEmail').value.trim();
            const customerPhone = document.getElementById('customerPhone').value.trim();
            const shippingAddress = document.getElementById('shippingAddress').value.trim();
            
            if (!customerName || !customerEmail || !shippingAddress) {
                showToast('Please fill in all required fields', true);
                return;
            }
            
            if (!/^\S+@\S+\.\S+$/.test(customerEmail)) {
                showToast('Please enter a valid email address', true);
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('action', 'checkout');
                formData.append('customer_name', customerName);
                formData.append('customer_email', customerEmail);
                formData.append('customer_phone', customerPhone);
                formData.append('shipping_address', shippingAddress);
                
                const response = await fetch('shop.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                
                if (data.success) {
                    showToast(data.message);
                    document.getElementById('customerName').value = '';
                    document.getElementById('customerEmail').value = '';
                    document.getElementById('customerPhone').value = '';
                    document.getElementById('shippingAddress').value = '';
                    document.getElementById('cartSidebar').classList.remove('open');
                    document.getElementById('cartOverlay').classList.remove('show');
                    await loadCart();
                } else {
                    showToast(data.message || 'Checkout failed', true);
                }
            } catch (error) {
                console.error('Error during checkout:', error);
                showToast('An error occurred', true);
            }
        }

        // Newsletter subscription
        async function subscribeNewsletter() {
            const email = document.getElementById('newsletterEmail').value.trim();
            if (!email || !/^\S+@\S+\.\S+$/.test(email)) {
                showToast('Please enter a valid email address', true);
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('action', 'newsletter');
                formData.append('email', email);
                
                const response = await fetch('shop.php', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();
                
                if (data.success) {
                    showToast(data.message);
                    document.getElementById('newsletterEmail').value = '';
                } else {
                    showToast(data.message, true);
                }
            } catch (error) {
                console.error('Error subscribing:', error);
                showToast('An error occurred', true);
            }
        }

        // Escape HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Cart sidebar functionality
        const viewCartBtn = document.getElementById('viewCartBtn');
        const cartSidebar = document.getElementById('cartSidebar');
        const closeCart = document.getElementById('closeCart');
        const cartOverlay = document.getElementById('cartOverlay');
        
        function openCart() {
            cartSidebar.classList.add('open');
            cartOverlay.classList.add('show');
            loadCart();
        }
        
        function closeCartSidebar() {
            cartSidebar.classList.remove('open');
            cartOverlay.classList.remove('show');
        }
        
        if (viewCartBtn) viewCartBtn.addEventListener('click', openCart);
        if (closeCart) closeCart.addEventListener('click', closeCartSidebar);
        if (cartOverlay) cartOverlay.addEventListener('click', closeCartSidebar);
        
        // Add to cart buttons
        document.querySelectorAll('.add-to-cart').forEach(btn => {
            btn.addEventListener('click', () => addToCart(parseInt(btn.dataset.id)));
        });
        
        // Cart icon in navbar
        const cartIconNav = document.getElementById('cartIconNav');
        if (cartIconNav) {
            cartIconNav.addEventListener('click', (e) => {
                e.preventDefault();
                openCart();
            });
        }
        
        // Checkout button
        const checkoutBtn = document.getElementById('checkoutBtn');
        if (checkoutBtn) checkoutBtn.addEventListener('click', checkout);
        
        // Newsletter button
        const newsletterBtn = document.getElementById('newsletterBtn');
        if (newsletterBtn) newsletterBtn.addEventListener('click', subscribeNewsletter);
        document.getElementById('newsletterEmail')?.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') subscribeNewsletter();
        });
        
        // Load cart on page load
        loadCart();
    </script>
</body>
</html>