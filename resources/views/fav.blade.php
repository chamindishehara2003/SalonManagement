
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorites - Makeup Fashion Steps</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #5b0a2d;
            --secondary: #7a113e;
            --light: #f9f4f6;
            --dark: #2a1a23;
            --light-color: #f9f4f6;
            --dark-color: #7a113e;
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
            color: var(--primary);
        }
        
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
        
        .nav-link:hover, .nav-link.active {
            color: white !important;
        }
        
        .nav-link:focus, .nav-link.active {
            color: red !important;
            outline: none;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--primary);
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::after, .nav-link.active::after {
            width: 100%;
        }
        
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
            color: var(--dark-color);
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
            background: rgba(212, 166, 181, 0.4);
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
        
        .icon-hover:hover i {
            color: var(--primary);
        }
        
        /* Button styles */
        .btn-primary {
            background-color: var(--primary);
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
        
        /* Favorites Page Styles */
        .favorites-header {
            background-color: var(--light);
            padding: 80px 0 40px;
            margin-bottom: 40px;
        }
        
        .favorite-item {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            position: relative;
        }
        
        .favorite-item:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transform: translateY(-3px);
        }
        
        .favorite-item-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .favorite-item-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: var(--primary);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .remove-favorite {
            color: #dc3545;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .remove-favorite:hover {
            color: #c82333;
        }
        
        .move-to-cart {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .move-to-cart:hover {
            background-color: var(--dark-color);
            transform: translateY(-2px);
        }
        
        .empty-favorites {
            text-align: center;
            padding: 100px 0;
        }
        
        .empty-favorites i {
            font-size: 5rem;
            color: var(--primary);
            margin-bottom: 20px;
        }
        
        .empty-favorites h3 {
            margin-bottom: 20px;
        }
        
        .empty-favorites p {
            color: #777;
            margin-bottom: 30px;
        }
        
        .browse-btn {
            background-color: var(--primary);
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .browse-btn:hover {
            background-color: var(--dark-color);
            color: white;
            transform: translateY(-2px);
        }
        
        /* Footer styles */
        footer {
            background-color: var(--dark-color);
            color: white;
            padding: 80px 0 30px;
        }
        
        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: white;
            margin-bottom: 20px;
            display: block;
        }
        
        .footer-logo div:first-child {
            color: var(--primary);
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
            background: var(--primary);
            transform: translateY(-3px);
        }
        
        .footer-title {
            color: var(--primary);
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
            color: var(--primary);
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
            .favorite-item {
                flex-direction: column;
                text-align: center;
            }
            
            .favorite-item-img {
                margin: 0 auto 15px;
            }
            
            .favorite-item-badge {
                position: static;
                display: inline-block;
                margin-bottom: 10px;
            }
            
            .favorite-actions {
                justify-content: center;
                margin-top: 15px;
            }
            
            .navbar {
                padding: 15px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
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

    <!-- Favorites Header -->
    <section class="favorites-header">
        <div class="container text-center">
            <h1>Your Favorites</h1>
            <p class="lead">Your saved items for later</p>
        </div>
    </section>

    <!-- Favorites Content -->
    <section class="favorites-content py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="favorites-list">
                        <!-- Favorite Item 1 -->
                        <div class="favorite-item d-flex flex-wrap align-items-center">
                            <div class="flex-shrink-0 me-4">
                                <img src="img/sunblock.jpg" alt="Sunblock" class="favorite-item-img">
                                <span class="favorite-item-badge">Bestseller</span>
                            </div>
                            <div class="flex-grow-1 me-3">
                                <h4>Lovely Whitening Facial Sunblock</h4>
                                <p class="text-muted mb-2">SPF 50+ | 50ml | For all skin types</p>
                                <h5 class="text-primary">$29.00</h5>
                            </div>
                            <div class="favorite-actions d-flex flex-column">
                                <button class="move-to-cart mb-2">Add to Cart</button>
                                <a href="#" class="remove-favorite text-center"><i class="fas fa-trash-alt me-1"></i> Remove</a>
                            </div>
                        </div>
                        
                        <!-- Favorite Item 2 -->
                        <div class="favorite-item d-flex flex-wrap align-items-center">
                            <div class="flex-shrink-0 me-4">
                                <img src="img/bodyloation2.jpg" alt="Lotion" class="favorite-item-img">
                                <span class="favorite-item-badge">New</span>
                            </div>
                            <div class="flex-grow-1 me-3">
                                <h4>Silky Smooth Skin Lotion</h4>
                                <p class="text-muted mb-2">For dry skin | 200ml | Fragrance-free</p>
                                <h5 class="text-primary">$19.00</h5>
                            </div>
                            <div class="favorite-actions d-flex flex-column">
                                <button class="move-to-cart mb-2">Add to Cart</button>
                                <a href="#" class="remove-favorite text-center"><i class="fas fa-trash-alt me-1"></i> Remove</a>
                            </div>
                        </div>
                        
                        <!-- Favorite Item 3 -->
                        <div class="favorite-item d-flex flex-wrap align-items-center">
                            <div class="flex-shrink-0 me-4">
                                <img src="img/serum.jpg" alt="Serum" class="favorite-item-img">
                                <span class="favorite-item-badge">Limited Stock</span>
                            </div>
                            <div class="flex-grow-1 me-3">
                                <h4>Anti-Aging Face Serum</h4>
                                <p class="text-muted mb-2">Vitamin C | 30ml | Vegan</p>
                                <h5 class="text-primary">$39.00</h5>
                            </div>
                            <div class="favorite-actions d-flex flex-column">
                                <button class="move-to-cart mb-2">Add to Cart</button>
                                <a href="#" class="remove-favorite text-center"><i class="fas fa-trash-alt me-1"></i> Remove</a>
                            </div>
                        </div>
                        
                        <!-- Favorite Item 4 -->
                        <div class="favorite-item d-flex flex-wrap align-items-center">
                            <div class="flex-shrink-0 me-4">
                                <img src="img/bodywash2.jpg" alt="Body Wash" class="favorite-item-img">
                            </div>
                            <div class="flex-grow-1 me-3">
                                <h4>Herbal Hair Cleanser</h4>
                                <p class="text-muted mb-2">For all hair types | 300ml | Natural ingredients</p>
                                <h5 class="text-primary">$15.00</h5>
                            </div>
                            <div class="favorite-actions d-flex flex-column">
                                <button class="move-to-cart mb-2">Add to Cart</button>
                                <a href="#" class="remove-favorite text-center"><i class="fas fa-trash-alt me-1"></i> Remove</a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Empty Favorites State (hidden by default) -->
                    <div class="empty-favorites d-none">
                        <i class="fas fa-heart"></i>
                        <h3>Your favorites list is empty</h3>
                        <p>You haven't saved any items to your favorites yet</p>
                        <a href="index.html#shop" class="browse-btn">Browse Products</a>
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
        // Remove favorite functionality
        document.querySelectorAll('.remove-favorite').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const item = this.closest('.favorite-item');
                item.style.opacity = '0';
                setTimeout(() => {
                    item.remove();
                    // Check if favorites are empty and show empty state if needed
                    if (document.querySelectorAll('.favorite-item').length === 0) {
                        document.querySelector('.favorites-list').classList.add('d-none');
                        document.querySelector('.empty-favorites').classList.remove('d-none');
                    }
                }, 300);
            });
        });
        
        // Move to cart functionality
        document.querySelectorAll('.move-to-cart').forEach(button => {
            button.addEventListener('click', function() {
                const item = this.closest('.favorite-item');
                // In a real implementation, this would add the item to the cart
                alert('Item added to your cart!');
                // Optionally remove from favorites after adding to cart
                // item.remove();
            });
        });
        
        // Highlight current page in navigation
        document.addEventListener('DOMContentLoaded', function() {
            const currentPage = window.location.pathname.split('/').pop() || 'index.html';
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                const linkHref = link.getAttribute('href');
                if (linkHref === currentPage) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>