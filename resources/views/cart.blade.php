
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Makeup Fashion Steps</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Root Colors */
        :root {
            --primary-color: #5b0a2d;
            --dark-color: #7a113e;
            --light: #f9f4f6;
            --secondary: #5a3a4a;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
            background-color: #f8f9fa;
        }
        
        h1, h2, h3, h4, h5 {
            font-family: 'Playfair Display', serif;
            color: var(--secondary);
        }
        
        .logo {
            font-family: 'Playfair Display', serif;
            text-decoration: none;
            color: white;
            font-weight: 700;
            font-size: 1.8rem;
            line-height: 1.2;
        }
        
        .logo div:first-child {
            color: var(--primary-color);
        }
        
        /* Navbar Styling */
        .navbar {
            background-color: #000;
            padding: 20px 40px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        }
        
        .nav-link {
            color: white !important;
            font-weight: 500;
            margin: 0 10px;
            position: relative;
        }
        
        .nav-link:hover {
            color: white !important;
        }
        
        .nav-link:focus,
        .nav-link.active {
            color: red !important;
            outline: none;
        }
        
        /* Icon Hover Effects */
        .icon-hover {
            position: relative;
            display: inline-block;
            padding: 8px;
            border-radius: 50%;
            overflow: hidden;
            transition: transform 0.3s ease;
        }
        
        .icon-hover i {
            font-size: 18px;
            color: white;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }
        
        .icon-hover::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(184, 0, 50, 0.3);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            z-index: 0;
            pointer-events: none;
            transition: width 0.4s ease, height 0.4s ease, opacity 0.4s ease;
        }
        
        .icon-hover:hover {
            transform: translateY(-3px);
        }
        
        .icon-hover:hover::after {
            width: 150%;
            height: 150%;
            opacity: 0;
        }
        
        /* Button styles */
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            font-weight: 500;
            color: white;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            outline: none;
            cursor: pointer;
        }
        
        .btn-primary:hover {
            background-color: var(--dark-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary:focus::after {
            animation: borderExpand 0.4s ease forwards;
        }
        
        .btn-primary::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(184, 0, 50, 0.3);
            border-radius: 8px;
            transform: translate(-50%, -50%);
            z-index: 0;
            pointer-events: none;
        }
        
        @keyframes borderExpand {
            to {
                width: 150%;
                height: 160%;
                opacity: 0;
            }
        }
        
        .btn-primary > span {
            position: relative;
            z-index: 1;
        }
        
        /* Cart Page Styles */
        .cart-header {
            background-color: var(--light);
            padding: 80px 0 40px;
            margin-bottom: 40px;
        }
        
        .cart-item {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }
        
        .cart-item:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transform: translateY(-3px);
        }
        
        .cart-item-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
        }
        
        .quantity-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #ddd;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .quantity-btn:hover {
            background: var(--light);
        }
        
        .quantity-input {
            width: 50px;
            height: 30px;
            text-align: center;
            border: 1px solid #ddd;
            border-left: none;
            border-right: none;
        }
        
        .remove-item {
            color: #dc3545;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .remove-item:hover {
            color: #c82333;
        }
        
        .cart-summary {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            position: sticky;
            top: 20px;
        }
        
        .summary-title {
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .summary-total {
            font-weight: 600;
            font-size: 1.2rem;
            color: var(--secondary);
            border-top: 1px solid #eee;
            padding-top: 15px;
            margin-top: 15px;
        }
        
        .checkout-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            margin-top: 20px;
        }
        
        .checkout-btn:hover {
            background-color: var(--dark-color);
            transform: translateY(-2px);
        }
        
        .continue-btn {
            background-color: white;
            color: var(--secondary);
            border: 1px solid var(--secondary);
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .continue-btn:hover {
            background-color: var(--light);
        }
        
        .empty-cart {
            text-align: center;
            padding: 60px 0;
        }
        
        .empty-cart i {
            font-size: 5rem;
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        
        /* Footer styles */
        footer {
            background-color: var(--dark-color);
            color: white;
            padding: 60px 0 30px;
        }
        
        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: white;
            margin-bottom: 20px;
            display: block;
        }
        
        .footer-logo div:first-child {
            color: var(--primary-color);
        }
        
        .footer-social {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .footer-social a {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: all 0.3s ease;
        }
        
        .footer-social a:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
        }
        
        .footer-title {
            color: var(--primary-color);
            font-size: 1.2rem;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .footer-links a:hover {
            color: var(--primary-color);
            padding-left: 5px;
        }
        
        .copyright {
            text-align: center;
            padding-top: 30px;
            margin-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .cart-item {
                flex-direction: column;
            }
            
            .cart-item-img {
                margin-bottom: 15px;
            }
            
            .quantity-selector {
                justify-content: center;
                margin: 15px 0;
            }
            
            .navbar {
                padding: 15px;
            }
            
            .nav-link {
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.html">
                <div class="logo">
                    <div>Make<span>up</span></div>
                    <div>Fashion Steps</div>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
               <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#services') }}">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#services') }}">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#services') }}">Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/contact') }}">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/user') }}"></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/cart') }}"></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/user') }}"></a>
                </li>
    </ul>

                <div class="d-flex align-items-center ms-lg-4">
                    <a href="login.html" class="btn btn-primary d-none d-md-inline-block me-3">Log In</a>
                    <a href="user.html" class="icon-hover mx-2"><i class="fas fa-user"></i></a>
                    <a href="court.html" class="icon-hover mx-2 position-relative">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            3
                        </span>
                    </a>
                    <a href="fav.html" class="icon-hover mx-2 position-relative">
                        <i class="fas fa-heart"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            4
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Cart Header -->
    <section class="cart-header">
        <div class="container text-center">
            <h1>Your Shopping Cart</h1>
            <p class="lead">Review and checkout your selected items</p>
        </div>
    </section>

    <!-- Cart Content -->
    <section class="cart-content py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="cart-items">
                        <!-- Cart Item 1 -->
                        <div class="cart-item d-flex flex-wrap align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="img/sunblock.jpg" alt="Sunblock" class="cart-item-img">
                            </div>
                            <div class="flex-grow-1 me-3">
                                <h5>Lovely Whitening Facial Sunblock</h5>
                                <p class="text-muted mb-0">SPF 50+ | 50ml</p>
                            </div>
                            <div class="quantity-selector me-3">
                                <button class="quantity-btn">-</button>
                                <input type="text" class="quantity-input" value="1">
                                <button class="quantity-btn">+</button>
                            </div>
                            <div class="text-end">
                                <h5 class="mb-2">$29.00</h5>
                                <a href="#" class="remove-item"><i class="fas fa-trash-alt"></i> Remove</a>
                            </div>
                        </div>
                        
                        <!-- Cart Item 2 -->
                        <div class="cart-item d-flex flex-wrap align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="img/bodyloation2.jpg" alt="Lotion" class="cart-item-img">
                            </div>
                            <div class="flex-grow-1 me-3">
                                <h5>Silky Smooth Skin Lotion</h5>
                                <p class="text-muted mb-0">For dry skin | 200ml</p>
                            </div>
                            <div class="quantity-selector me-3">
                                <button class="quantity-btn">-</button>
                                <input type="text" class="quantity-input" value="2">
                                <button class="quantity-btn">+</button>
                            </div>
                            <div class="text-end">
                                <h5 class="mb-2">$38.00</h5>
                                <a href="#" class="remove-item"><i class="fas fa-trash-alt"></i> Remove</a>
                            </div>
                        </div>
                        
                        <!-- Cart Item 3 -->
                        <div class="cart-item d-flex flex-wrap align-items-center">
                            <div class="flex-shrink-0 me-3">
                                <img src="img/serum.jpg" alt="Serum" class="cart-item-img">
                            </div>
                            <div class="flex-grow-1 me-3">
                                <h5>Anti-Aging Face Serum</h5>
                                <p class="text-muted mb-0">Vitamin C | 30ml</p>
                            </div>
                            <div class="quantity-selector me-3">
                                <button class="quantity-btn">-</button>
                                <input type="text" class="quantity-input" value="1">
                                <button class="quantity-btn">+</button>
                            </div>
                            <div class="text-end">
                                <h5 class="mb-2">$39.00</h5>
                                <a href="#" class="remove-item"><i class="fas fa-trash-alt"></i> Remove</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Empty Cart State (hidden by default) -->
                    <div class="empty-cart d-none">
                        <i class="fas fa-shopping-cart"></i>
                        <h3>Your cart is empty</h3>
                        <p class="text-muted mb-4">Looks like you haven't added any items to your cart yet</p>
                        <a href="index.html#shop" class="btn btn-primary">Continue Shopping</a>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="cart-summary">
                        <h4 class="summary-title">Order Summary</h4>
                        
                        <div class="summary-item">
                            <span>Subtotal (3 items)</span>
                            <span>$106.00</span>
                        </div>
                        
                        <div class="summary-item">
                            <span>Shipping</span>
                            <span>Free</span>
                        </div>
                        
                        <div class="summary-item">
                            <span>Tax</span>
                            <span>$8.48</span>
                        </div>
                        
                        <div class="summary-total">
                            <span>Total</span>
                            <span>$114.48</span>
                        </div>
                        
                        <button class="checkout-btn">Proceed to Checkout</button>
                        <a href="index.html#shop" class="continue-btn">Continue Shopping</a>
                        
                        <div class="mt-4">
                            <p class="small text-muted">
                                <i class="fas fa-lock me-2"></i> Secure checkout
                            </p>
                            <div class="d-flex justify-content-between">
                                <img src="https://via.placeholder.com/40" alt="Visa" class="img-fluid">
                                <img src="https://via.placeholder.com/40" alt="Mastercard" class="img-fluid">
                                <img src="https://via.placeholder.com/40" alt="Amex" class="img-fluid">
                                <img src="https://via.placeholder.com/40" alt="PayPal" class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-5 mb-lg-0">
                    <a href="#" class="footer-logo">
                        <div>Make<span>up</span></div>
                        <div>Fashion Steps</div>
                    </a>
                    <p>Your premier destination for professional beauty services and premium cosmetic products. We help you look and feel your best.</p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-5 mb-md-0">
                    <h5 class="footer-title">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="index.html">Home</a></li>
                        <li><a href="index.html#about">About Us</a></li>
                        <li><a href="index.html#services">Services</a></li>
                        <li><a href="index.html#shop">Shop</a></li>
                        <li><a href="index.html#blog">Blog</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-4 mb-5 mb-md-0">
                    <h5 class="footer-title">Our Services</h5>
                    <ul class="footer-links">
                        <li><a href="#">Hair Styling</a></li>
                        <li><a href="#">Makeup</a></li>
                        <li><a href="#">Skincare</a></li>
                        <li><a href="#">Nail Art</a></li>
                        <li><a href="#">Spa Treatments</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-4">
                    <h5 class="footer-title">Contact Info</h5>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt me-2"></i> 123 Beauty Street, Maharagama</li>
                        <li><i class="fas fa-phone-alt me-2"></i> +94 112 345 678</li>
                        <li><i class="fas fa-envelope me-2"></i> info@makeupfashionsteps.com</li>
                        <li><i class="fas fa-clock me-2"></i> Mon-Sat: 9AM - 8PM</li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2023 Makeup Fashion Steps. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Quantity adjustment functionality
        document.querySelectorAll('.quantity-btn').forEach(button => {
            button.addEventListener('click', function() {
                const input = this.parentNode.querySelector('.quantity-input');
                let value = parseInt(input.value);
                
                if (this.textContent === '+' && value < 10) {
                    input.value = value + 1;
                } else if (this.textContent === '-' && value > 1) {
                    input.value = value - 1;
                }
                
                // In a real implementation, you would update the cart total here
            });
        });
        
        // Remove item functionality
        document.querySelectorAll('.remove-item').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const item = this.closest('.cart-item');
                item.style.opacity = '0';
                setTimeout(() => {
                    item.remove();
                    // Check if cart is empty and show empty state if needed
                    if (document.querySelectorAll('.cart-item').length === 0) {
                        document.querySelector('.cart-items').classList.add('d-none');
                        document.querySelector('.empty-cart').classList.remove('d-none');
                    }
                }, 300);
            });
        });
        
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                if (this.getAttribute('href').startsWith('#') && 
                    this.getAttribute('href').length > 1) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });
        
        // Highlight current page in navigation
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname.split('/').pop() || 'index.html';
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                const linkHref = link.getAttribute('href');
                if ((currentPage === 'index.html' && linkHref === 'index.html') || 
                    (currentPage !== 'index.html' && linkHref === currentPage)) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>