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

        /* Background Slideshow Section */
        .photo-bg-section {
            position: relative;
            padding: 100px 0;
            min-height: 100vh;
            overflow: hidden;
        }
        
        .slideshow-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
        
        .slide {
            position: absolute;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
            background-attachment: fixed;
        }
        
        .slide.active {
            opacity: 1;
        }
        
        /* Slide backgrounds */
        .slide1 {
            background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('img/background35.jpg');
        }
        
        .slide2 {
            background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('img/background33.jpg');
        }
        
        .slide3 {
            background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('img/background34.jpg');
        }

        .slide3 {
            background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('img/background35.jpg');
        }

        .slide3 {
            background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('img/background36.jpg');
        }

        /* Content styling */
        .content-wrapper {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .title {
            font-size: 3.5rem;
            color: #ffcbd8;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        
        .subtitle {
            font-size: 1.4rem;
            color: #fff;
            margin-bottom: 30px;
        }
        
        /* Image styling */
        .gallery-img {
            height: 500px;
            object-fit: cover;
            border-radius: 15px;
            max-width: 100%;
            display: block;
            margin: 0 auto;
            transition: transform 0.3s ease;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        .gallery-img:hover {
            transform: scale(1.03);
        }
        
        /* Button style */
        .book-btn-container {
            margin: 30px 0;
        }
        
        .book-btn {
            background-color: #f5c1c1;
            color: black;
            padding: 8px 20px;

            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            white-space: nowrap;
            font-size: 1.2rem;
            display: inline-block;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        
        .book-btn:hover {
            background-color: #2c2c2c;
            color: white;
            border-color: #2c2c2c;
            transform: translateY(-3px);
        }
        
        /* Gallery row */
        .gallery-row {
            margin-top: 50px;
        }
        
        @media (max-width: 768px) {
            .container.flex-wrap {
                justify-content: center !important;
                text-align: center;
            }
            .book-btn-container {
                margin-top: 20px;
            }
            .title {
                font-size: 2.5rem;
            }
            .subtitle {
                font-size: 1.1rem;
            }
            .gallery-img {
                height: 350px;
                margin-bottom: 20px;
            }
        }

        /* About Section */
        .about-section {
            padding: 100px 0;
            background-color: var(--light);
        }
        
        .about-image {
            border-radius: 10px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            

        }
        
        .about-image img {
            transition: transform 0.5s ease;
        }
        
        .about-image:hover img {
            transform: scale(1.05);
        }
        
        
        /* Services Section */
        .services-section {
            padding: 100px 0;
            background-color: white;
        }
        
        .service-card {
            margin-bottom: 30px;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .service-video {
            height: 400px;
            width: 90%;
            object-fit: cover;
        }
        
        .service-info {
            padding: 20px;
            background: white;
        }
        
        .service-price {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary);
        }
        
        .service-price .discount {
            text-decoration: line-through;
            color: #999;
            margin-left: 10px;
        }
        
        .book-button {
            display: inline-block;
            padding: 8px 20px;
            background-color: var(--primary);
            color: white;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .book-button:hover {
            background-color: var(--secondary);
            color: white;
        }
        
         /* Products Section */
        .products-section {
            padding: 100px 0;
            background: url('https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80') center/cover no-repeat;
            position: relative;
        }
        
        .products-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
        }
        
        .product-card {
            background: white;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            margin-bottom: 30px;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .product-img {
            height: 200px;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f9f9f9;
            border-radius: 50px;
        }
        
        .product-img img {
            max-height: 160px;
            max-width: 100%;
            
   
    border-radius: 13px; /* ← Add this to curve the image */
}

        
        
        .product-info {
            padding: 20px;
            text-align: center;
        }
        
        .product-category {
            color: var(--primary);
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .product-price {
            font-weight: 600;
            font-size: 1.2rem;
            color: var(--secondary);
        }
        
        .product-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 15px;
        }
        
        .product-actions span {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f5f5f5;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .product-actions span:hover {
            background: var(--primary);
            color: white;
        }
        
        /* Testimonials Section */

         .testimonials-section {
    position: relative;
    padding: 100px 0;
    background-image: url('img/background37.jpg'); /* Change to your correct path */
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    z-index: 1;
}

.testimonials-section::before {
    content: "";
    position: absolute;
    top: 0; left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(255, 255, 255, 0.9); /* Optional light overlay */
    z-index: 1;
}

.testimonials-section > * {
    position: relative;
    z-index: 2;
}


 .testimonials-section {
            padding: 100px 0;
            background-color: var(--light);
        }


        
        
        .testimonial-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            text-align: center;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .testimonial-quote {
            font-size: 4rem;
            color: var(--primary);
            line-height: 1;
            margin-bottom: 20px;
        }
        
        .testimonial-text {
            font-style: italic;
            margin-bottom: 20px;
        }
        
        .testimonial-author {
            font-weight: 600;
            color: var(--secondary);
        }
        
        
        /* Team Section */
        .team-section {
            padding: 100px 0;
            background-color: white;
        }
        
        .team-card {
            text-align: center;
            margin-bottom: 30px;
            transition: all 0.3s ease;
        }
        
        .team-card:hover {
            transform: translateY(-10px);
        }
        
        .team-img {
            border-radius: 50%;
            overflow: hidden;
            width: 200px;
            height: 200px;
            margin: 0 auto 20px;
            position: relative;
        }
        
        .team-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.5s ease;
        }
        
        .team-card:hover .team-img img {
            transform: scale(1.1);
        }
        
        .team-social {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background: rgba(212, 166, 181, 0.8);
            padding: 10px;
            display: flex;
            justify-content: center;
            gap: 15px;
            transform: translateY(100%);
            transition: all 0.3s ease;
        }
        
        .team-card:hover .team-social {
            transform: translateY(0);
        }
        
        .team-social a {
            color: white;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }
        
        .team-social a:hover {
            color: var(--secondary);
        }
        
        .team-rating {
            color: gold;
            margin: 10px 0;
        }
        
        /* Blog Section */
        .blog-section {
            padding: 100px 0;
            background-color: var(--light);
        }
        
        .blog-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            margin-bottom: 30px;
            min-height: 600px; 
    
}

        
        
        .blog-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        
        .blog-img {
            height: 250px;
            position: relative;
            overflow: hidden;
        }
        
        .blog-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.5s ease;
        }
        
        .blog-card:hover .blog-img img {
            transform: scale(1.1);
        }
        
        .blog-date {
            position: absolute;
            top: 20px;
            left: 20px;
            background: var(--primary);
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-align: center;
            font-weight: 600;
        }
        
        .blog-content {
            padding: 25px;
        }
        
        .blog-stats {
            display: flex;
            gap: 20px;
            margin: 15px 0;
        }
        
        .blog-stats span {
            display: flex;
            align-items: center;
            gap: 5px;
            color: #777;
        }
        
        
        /* Footer */
        footer {
            background-color: var(--secondary);
            color: white;
            padding: 80px 0 30px;
            z-index: 2;
  overflow: hidden;
}

  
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
        
        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .hero-content {
                padding: 0 10%;
            }
        }
        
        @media (max-width: 768px) {
            .hero-slider {
                height: 80vh;
            }
            
            .hero-content h1 {
                font-size: 2rem;
            }
            
            .navbar-nav {
                margin-top: 15px;
            }
            
            .nav-link {
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
 <!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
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
                    <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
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
                    <a class="nav-link {{ Request::is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact</a>
                </li>
            </ul>
            <div class="d-flex align-items-center ms-lg-4">
                <a href="{{ url('/login') }}" class="btn btn-primary d-none d-md-inline-block me-3">Log In</a>
                <a href="{{ url('/user') }}" class="icon-hover mx-2"><i class="fas fa-user"></i></a>
                <a href="{{ url('/court') }}" class="icon-hover mx-2 position-relative">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        3
                    </span>
                </a>
                <a href="{{ url('/fav') }}" class="icon-hover mx-2 position-relative">
                    <i class="fas fa-heart"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        4
                    </span>
                </a>
            </div>
        </div>
    </div>
</nav>


    <!-- Background Slideshow Section -->
    <section class="photo-bg-section">
        <!-- Slideshow container -->
        <div class="slideshow-container">
            <div class="slide slide1 active"></div>
            <div class="slide slide2"></div>
            <div class="slide slide3"></div>
        </div>
        
         <!-- Background with 3 Photos on Top -->
  <section class="photo-bg-section">
    <div class="container text-center text-light">
      <h1 class="title">SHADES OF PINK</h1>
      <p class="subtitle">A Makeup Blog</p>

      <!-- Book Button -->
 <div class="book-btn-container">
      <a href="#appointment" class="book-btn">Book an Appointment</a>
    </div>


      <div class="row justify-content-center g-4 mt-4">
        <div class="col-md-3" data-aos="fade-down">
          <img src="img/bg5.jpg" class="img-fluid rounded shadow" alt="Photo 1" />
        </div>
        <div class="col-md-3" data-aos="fade-down" data-aos-delay="200">
          <img src="img/bg7.jpg" class="img-fluid rounded shadow" alt="Photo 2" />
        </div>
        <div class="col-md-3" data-aos="fade-down" data-aos-delay="400">
          <img src="img/bg15.jpg" class="img-fluid rounded shadow" alt="Photo 3" />
        </div>
      </div>
    </div>
  </section>

 
    <!-- About Section -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="about-image">
                        <img src="img/about9.jpg" alt="About Us">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="ps-lg-5">
                        <h2>Home of Professionals</h2>
                        <p>At Liyo Salon, our talented team is the heart of our success. Led by the visionary Dhanushka Chathuranga, our professionals are dedicated to delivering exceptional beauty services. Each team member brings a wealth of experience and a passion for excellence, ensuring you receive personalized care and outstanding results.</p>
                        <a href="#" class="btn btn-primary mt-3">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-4">Our Makeup Services</h2>
                <p class="lead">Professional beauty services tailored to your needs</p>
            </div>
            
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                      <div class="service-info">
                            <h4>Daily Makeup</h4>
                            <div class="service-price">$40.00 <span class="discount">$60.00</span></div>
                            <a href="#" class="book-button mt-3">Book Service</a>
                        </div>
                        <video class="service-video" autoplay muted loop>
                            <source src="img/daily.mp4.mp4" type="video/mp4">" type="video/mp4">
                        </video>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                        <video class="service-video" autoplay muted loop>
                            <source src="img/party.mp4 (2).mp4" type="video/mp4">
                        </video>
                        <div class="service-info">
                            <h4>Party Makeup</h4>
                            <div class="service-price">$40.00 <span class="discount">$60.00</span></div>
                            <a href="#" class="book-button mt-3">Book Service</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                       <div class="service-info">
                            <h4>Matte Makeup</h4>
                            <div class="service-price">$40.00 <span class="discount">$60.00</span></div>
                            <a href="#" class="book-button mt-3">Book Service</a>
                        </div>
                        <video class="service-video" autoplay muted loop>
                              <source src="img/matte.mp4.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                        <video class="service-video" autoplay muted loop>
                            <source src="img/wedding.mp4.mp4" type="video/mp4">
                        </video>
                        <div class="service-info">
                            <h4>Wedding Makeup</h4>
                            <div class="service-price">$40.00 <span class="discount">$60.00</span></div>
                            <a href="#" class="book-button mt-3">Book Service</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
  
     <!-- Services Section  second Row -->

    <section id="services" class="services-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                      <div class="service-info">
                            <h4>Tranditional Makeup</h4>
                            <div class="service-price">$40.00 <span class="discount">$60.00</span></div>
                            <a href="#" class="book-button mt-3">Book Service</a>
                        </div>
                        <video class="service-video" autoplay muted loop>
                               <source src="img/traditional.mp04.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                        <video class="service-video" autoplay muted loop>
                            <source src="img/photoshoot.mp4.mp4" type="video/mp4">
                        </video>
                        <div class="service-info">
                            <h4>Photoshoot Makeup</h4>
                            <div class="service-price">$40.00 <span class="discount">$60.00</span></div>
                            <a href="#" class="book-button mt-3">Book Service</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                      <div class="service-info">
                            <h4>Special Effects</h4>
                            <div class="service-price">$40.00 <span class="discount">$60.00</span></div>
                            <a href="#" class="book-button mt-3">Book Service</a>
                        </div>
                        <video class="service-video" autoplay muted loop>
                              <source src="img/photo.mp4.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="service-card">
                        <video class="service-video" autoplay muted loop>
                            <source src="img/nose.mp4.mp4" type="video/mp4">
                        </video>
                        <div class="service-info">
                            <h4>Eye Makeup</h4>
                            <div class="service-price">$40.00 <span class="discount">$60.00</span></div>
                            <a href="#" class="book-button mt-3">Book Service</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="shop" class="products-section">
        <div class="container position-relative">
            <div class="text-center mb-5">
                <h2 class="display-4">Our Products</h2>
                <p class="lead">Premium beauty products for professional results</p>
            </div>
            
            <div class="row">
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="product-card">
                        <div class="product-img">
                            <img src="img/sunblock.jpg" alt="Sunblock">
                        </div>
                        <div class="product-info">
                            <div class="product-category">Sunblock</div>
                            <h5>Lovely Whitening Facial</h5>
                            <div class="product-price">$29.00</div>
                            <div class="product-actions">
                                <span><i class="fas fa-shopping-cart"></i></span>
                                <span><i class="fas fa-heart"></i></span>
                                <span><i class="fas fa-search"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="product-card">
                        <div class="product-img">
                            <img src="img/bodyloation2.jpg" alt="Lotion">
                        </div>
                        <div class="product-info">
                            <div class="product-category">Lotion</div>
                            <h5>Silky Smooth Skin Lotion</h5>
                            <div class="product-price">$19.00</div>
                            <div class="product-actions">
                                <span><i class="fas fa-shopping-cart"></i></span>
                                <span><i class="fas fa-heart"></i></span>
                                <span><i class="fas fa-search"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="product-card">
                        <div class="product-img">
                            <img src="img/bodywash2.jpg" alt="Shampoo">
                        </div>
                        <div class="product-info">
                            <div class="product-category">Body Wash</div>
                            <h5>Herbal Hair Cleanser</h5>
                            <div class="product-price">$15.00</div>
                            <div class="product-actions">
                                <span><i class="fas fa-shopping-cart"></i></span>
                                <span><i class="fas fa-heart"></i></span>
                                <span><i class="fas fa-search"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="product-card">
                        <div class="product-img">
                            <img src="img/serum.jpg" alt="Serum">
                        </div>
                        <div class="product-info">
                            <div class="product-category">Serum</div>
                            <h5>Anti-Aging Face Serum</h5>
                            <div class="product-price">$39.00</div>
                            <div class="product-actions">
                                <span><i class="fas fa-shopping-cart"></i></span>
                                <span><i class="fas fa-heart"></i></span>
                                <span><i class="fas fa-search"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
   



    <section class="testimonials-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-4">What Our Clients Say</h2>
                <p class="lead">Real experiences from our valued customers</p>
            </div>
            
            <div class="testimonial-card">
                <div class="testimonial-quote">"</div>
                <p class="testimonial-text">The team at Makeup Fashion Steps transformed my look for my wedding day. Their attention to detail and professionalism was beyond my expectations. I felt absolutely beautiful!</p>
                <div class="testimonial-author">- Sarah Johnson</div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-4">Our Makeup Experts</h2>
                <p class="lead">Meet our team of beauty professionals</p>
            </div>
            
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="team-card">
                        <div class="team-img">
                          <img src="img/thailand2.jpg" alt="Emily Chole">

                            <div class="team-social">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                        <h4>Emily Chole</h4>
                        <div class="team-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p>Hairstylist</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="team-card">
                        <div class="team-img">
                            <img src="img/thailand10.jpg" alt="Esabella Doe">
                            <div class="team-social">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                        <h4>Esabella Doe</h4>
                        <div class="team-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <p>Makeup Artist</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="team-card">
                        <div class="team-img">
                            <img src="img/thailand13.jpg" alt="Lady Nina">
                            <div class="team-social">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                        <h4>Lady Nina</h4>
                        <div class="team-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p>Skincare Specialist</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="team-card">
                        <div class="team-img">
                            <img src="img/thailand111.jpg" alt="Nina Williams">
                            <div class="team-social">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-instagram"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                        <h4>Nina Williams</h4>
                        <div class="team-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                        <p>Nail Technician</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Section -->
    <section id="blog" class="blog-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-4">Our Blog</h2>
                <p class="lead">Latest beauty trends and tips</p>
            </div>
            
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="blog-card">
                        <div class="blog-img">
                            <img src="img/number1.jpg" alt="Blog Post">
                            <div class="blog-date">
                                <span>20</span>
                                <span>JUN</span>
                            </div>
                        </div>
                        <div class="blog-content">
                            <h5>People's Number One Choice</h5>
                            <div class="blog-stats">
                                <span><i class="fas fa-thumbs-up"></i> 222</span>
                                <span><i class="fas fa-comment"></i> 42</span>
                            </div>
                            <p>We offer a comprehensive range of beauty treatments designed to meet all your needs and exceed your expectations.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="blog-card">
                        <div class="blog-img">
                            <img src="img/beauty.jpg" alt="Blog Post">
                            <div class="blog-date">
                                <span>15</span>
                                <span>JUL</span>
                            </div>
                        </div>
                        <div class="blog-content">
                            <h5>Summer Beauty Essentials</h5>
                            <div class="blog-stats">
                                <span><i class="fas fa-thumbs-up"></i> 198</span>
                                <span><i class="fas fa-comment"></i> 36</span>
                            </div>
                            <p>Discover the must-have products to keep your skin glowing and protected during the hot summer months.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="blog-card">
                        <div class="blog-img">
                            <img src="img/haircare.jpg" alt="Blog Post">
                            <div class="blog-date">
                                <span>05</span>
                                <span>AUG</span>
                            </div>
                        </div>
                        <div class="blog-content">
                            <h5>Hair Care Secrets Revealed</h5>
                            <div class="blog-stats">
                                <span><i class="fas fa-thumbs-up"></i> 245</span>
                                <span><i class="fas fa-comment"></i> 51</span>
                            </div>
                            <p>Professional tips to transform your hair routine and achieve salon-worthy results at home.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3">
                    <div class="blog-card">
                        <div class="blog-img">
                             <img src="img/skincare.jpg" alt="Blog Post">
                            <div class="blog-date">
                                <span>28</span>
                                <span>SEP</span>
                            </div>
                        </div>
                        <div class="blog-content">
                            <h5>Skincare Routine for Fall</h5>
                            <div class="blog-stats">
                                <span><i class="fas fa-thumbs-up"></i> 187</span>
                                <span><i class="fas fa-comment"></i> 29</span>
                            </div>
                            <p>Adapt your skincare routine for the changing seasons to maintain a healthy, radiant complexion.</p>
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
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="#shop">Shop</a></li>
                        <li><a href="#blog">Blog</a></li>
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
    
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
    <script>
        // Background Slideshow
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');
        const totalSlides = slides.length;
        
        function showSlide(index) {
            // Remove active class from all slides
            slides.forEach(slide => {
                slide.classList.remove('active');
            });
            
            // Add active class to current slide
            slides[index].classList.add('active');
        }
        
        function nextSlide() {
            currentSlide = (currentSlide + 1) % totalSlides;
            showSlide(currentSlide);
        }
        
        // Start slideshow
        showSlide(0);
        setInterval(nextSlide, 2000); // Change slide every 2 seconds

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
        
        // Sticky navbar
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('shadow-sm');
            } else {
                navbar.classList.remove('shadow-sm');
            }
        });
    </script>
</body>
</html>