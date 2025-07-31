
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Makeup Fashion Steps - Luxury Beauty Salon</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <style>
        :root {
            --primary: #d4a6b5;
            --secondary: #5a3a4a;
            --light: #f9f4f6;
            --dark: #2a1a23;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5 {
            font-family: 'Playfair Display', serif;
            color: var(--secondary);
        }
        
        .logo {
            font-family: 'Playfair Display', serif;
            text-decoration: none;
            color: var(--secondary);
            font-weight: 700;
            font-size: 1.8rem;
            line-height: 1.2;
        }
        
        .logo div:first-child {
            color: var(--primary);
        }
        
        .navbar {
            background-color:  #ffffff;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
        }
        
        .nav-link {
            color: var(--secondary) !important;
            font-weight: 500;
            margin: 0 10px;
            position: relative;
        }
        
        .nav-link:hover, .nav-link.active {
            color: var(--primary) !important;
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
        
        /* Root Colors */
:root {
  --primary-color: #5b0a2d;
  --dark-color: #7a113e;
}

/* Reset */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* Navbar Styling */
.navbar {
  background-color: #000;
  padding: 20px 40px;
  box-shadow: 0 4px 6px rgba(0,0,0,0.3);
}

.nav-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo {
  color: white;
  font-size: 22px;
  font-weight: bold;
  letter-spacing: 1px;
}

.nav-links a {
  color: white !important;  /* Force default white */
  text-decoration: none;
  font-weight: 500;
  transition: color 0.3s ease;
}

.nav-links a:hover {
  color: white !important;  /* Force hover white */
}

.nav-links a:focus,
.nav-links a.active {
  color: red !important;  /* Force click/focus red */
  outline: none;
}


/* Click/focus color red */
.nav-links a:focus,
.nav-links a.active {
  color: red;
  outline: none;
}

/* Cart icon white */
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
      background: rgba(212, 166, 181, 0.4); /* var(--primary) transparent */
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



        

        .contact-hero {
            background: linear-gradient(rgba(220, 20, 60, 0.7), rgba(139, 0, 0, 0.7)), url('img/contact5.jpg');
background-size: cover;

            background-position: center;
            padding: 120px 0 80px;
            color: white;
            text-align: center;
            margin-bottom: 60px;
        }
        
        .contact-hero h1 {
            color: white;
            font-size: 3.5rem;
            margin-bottom: 20px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        
        .contact-hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 30px;
        }
        
        .contact-section {
            padding: 60px 0;
        }
        
        .contact-card {
            background-color: var(--light-color);
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            height: 55%;
        }
        
        .contact-info {
            margin-bottom: 40px;
        }
        
        .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 25px;
        }
        
        .contact-icon {
            background-color: var(--primary-color);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            flex-shrink: 0;
        }
        
        .contact-details h4 {
            margin-bottom: 5px;
            font-size: 1.2rem;
        }
        
        .contact-details p {
            margin: 0;
            color: #666;
        }
        
        .form-control, .form-select {
            border: 2px solid #e6e6e6;
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(212, 166, 181, 0.25);
        }
        
        textarea.form-control {
            height: 150px;
            resize: none;
        }
        
        .map-container {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            height: 100%;
        }
        
        .map-container iframe {
            width: 100%;
            height: 100%;
            min-height: 400px;
            border: none;
        }
        
        .hours-list {
            list-style: none;
            padding: 0;
        }
        
        .hours-list li {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .hours-list li:last-child {
            border-bottom: none;
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }
        
        .social-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary-color);
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            background-color: var(--dark-color);
            transform: translateY(-3px);
        }
        
         footer {
            background-color: var(--dark-color);
            color: white;
            padding: 60px 0 30px;
            margin-top: 650px;
        }
        
        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: white;
            margin-bottom: 20px;
            display: block;
        }
        
        .footer-links h5 {
            color: var(--primary-color);
            margin-bottom: 60px;
            font-weight: 600;
        }
        
        .footer-links ul {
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
        @media (max-width: 992px) {
            .contact-hero h1 {
                font-size: 2.8rem;
            }
            
            .map-container {
                margin-top: 40px;
                min-height: 350px;
            }
        }
        
        @media (max-width: 768px) {
            .contact-hero {
                padding: 80px 0 50px;
            }
            
            .contact-hero h1 {
                font-size: 2.3rem;
            }
            
            .contact-card {
                padding: 30px;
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
                    <a class="nav-link" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#services') }}">Services</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#shop') }}">Shop</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/#blog') }}">Blog</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/contact00') }}">Contact</a>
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

    <!-- Hero Section -->
    <section class="contact-hero">
        <div class="container">
            <h1>Get in Touch With Us</h1>
            <p>We'd love to hear from you! Whether you have questions about our services, want to book an appointment, or just want to say hello, our team is ready to assist you.</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="row g-5">
                <!-- Contact Form and Info -->
                <div class="col-lg-6">
                    <div class="contact-card">
                        <div class="contact-info">
                            <h2 class="mb-4">Send Us a Message</h2>
                            <form>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control" placeholder="Your Name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="email" class="form-control" placeholder="Your Email" required>
                                    </div>
                                </div>
                                <input type="text" class="form-control" placeholder="Subject">
                                <textarea class="form-control" placeholder="Your Message" required></textarea>
                                <button type="submit" class="btn btn-primary w-100">Send Message</button>
                            </form>
                        </div>
                        
                        <div class="contact-details">
                            <h3 class="mb-4">Contact Information</h3>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Our Location</h4>
                                    <p>123 Beauty Street, Maharagama, Colombo, Sri Lanka</p>
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Phone Number</h4>
                                    <p>+94 112 345 678</p>
                                </div>
                            </div>
                            
                            <div class="contact-item">
                                <div class="contact-icon">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div class="contact-details">
                                    <h4>Email Address</h4>
                                    <p>info@makeupfashionsteps.com</p>
                                </div>
                            </div>
                            
                            <div class="social-icons">
                                <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-icon"><i class="fab fa-pinterest-p"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Map and Hours -->
                <div class="col-lg-6">
                    <div class="map-container mb-5">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31690.69181411353!2d79.90421593690186!3d6.850208859636441!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae2507105492fab%3A0x5adc83492aee3910!2sMaharagama!5e0!3m2!1sen!2slk!4v1750923143701!5m2!1sen!2slk" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                    
                    <div class="contact-card">
                        <h3 class="mb-4">Working Hours</h3>
                        <ul class="hours-list">
                            <li>
                                <span>Monday</span>
                                <span>9:00 AM - 7:00 PM</span>
                            </li>
                            <li>
                                <span>Tuesday</span>
                                <span>9:00 AM - 7:00 PM</span>
                            </li>
                            <li>
                                <span>Wednesday</span>
                                <span>9:00 AM - 7:00 PM</span>
                            </li>
                            <li>
                                <span>Thursday</span>
                                <span>9:00 AM - 7:00 PM</span>
                            </li>
                            <li>
                                <span>Friday</span>
                                <span>9:00 AM - 8:00 PM</span>
                            </li>
                            <li>
                                <span>Saturday</span>
                                <span>8:00 AM - 8:00 PM</span>
                            </li>
                            <li>
                                <span>Sunday</span>
                                <span>10:00 AM - 5:00 PM</span>
                            </li>
                        </ul>
                        
                        <div class="mt-5">
                            <h4>Book an Appointment</h4>
                            <p class="mb-4">Ready for your beauty transformation? Book your appointment today!</p>
                            <a href="#book" class="btn btn-primary">Book Now</a>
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
                    <div class="social-icons mt-4">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-5 mb-md-0">
                    <div class="footer-links">
                        <h5>Quick Links</h5>
                       <ul>
                        <li><a href="index.html#home">Home</a></li>
                        <li><a href="index.html.#about">About Us</a></li>
                        <li><a href="index.html#services">Services</a></li>
                        <li><a href="index.html#shop">Shop</a></li>
                        <li><a href="index.html#blog">Blog</a></li>
                    </ul>

                    </div>
                </div>
                
                <div class="col-lg-3 col-md-4 mb-5 mb-md-0">
                    <div class="footer-links">
                        <h5>Our Services</h5>
                        <ul>
                            <li><a href="#">Hair Styling</a></li>
                            <li><a href="#">Makeup</a></li>
                            <li><a href="#">Skincare</a></li>
                            <li><a href="#">Nail Art</a></li>
                            <li><a href="#">Spa Treatments</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-4">
                    <div class="footer-links">
                        <h5>Contact Info</h5>
                        <ul>
                            <li><i class="fas fa-map-marker-alt me-2"></i> 123 Beauty Street, Maharagama</li>
                            <li><i class="fas fa-phone-alt me-2"></i> +94 112 345 678</li>
                            <li><i class="fas fa-envelope me-2"></i> info@makeupfashionsteps.com</li>
                            <li><i class="fas fa-clock me-2"></i> Mon-Sat: 9AM - 8PM</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2023 Makeup Fashion Steps. All rights reserved.</p>
            </div>
        </div>
    </footer> 

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>