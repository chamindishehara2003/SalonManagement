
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




/* Center container */
.mobile-login-wrapper {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 250px;
  background: var(--light);
  padding: 20px;
}

/* Form box */


/* Title */
.form-title {
  font-weight: 700;
  font-size: 22px;
  margin-bottom: 25px;
  color: var(--dark);
  letter-spacing: 1px;
}

/* Label */
.form-label {
  display: block;
  font-weight: 600;
  margin-bottom: 10px;
  text-align: left;
  color: var(--dark-color);
  font-size: 14px;
}

/* Input group */
.input-group {
  display: flex;
  margin-bottom: 20px;
  border-radius: 10px;
  overflow: hidden;
  border: none;       /* NO border */
  background-color: #e0e0e0;  /* subtle background */
}

/* Prefix +94 box */
.input-group-text {
  background-color: var(--dark);
  color: white;
  font-weight: 700;
  padding: 10px 15px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 16px;
}

/* Input box */
.form-control {
  flex: 1;
  border: none;        /* no border */
  padding: 10px 15px;
  font-size: 15px;
  outline: none;
  background-color: transparent;
  color: var(--dark);
}

.form-control::placeholder {
  color: #555;
}

.form-control:focus {
  outline: none;
  box-shadow: none;
  background-color: transparent;
}

/* Submit button */
.btn-submit {
  width: 100%;
  background-color: var(--dark);
  border: none;
  padding: 12px 0;
  border-radius: 12px;
  font-weight: 700;
  font-size: 16px;
  color: white;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.btn-submit:hover {
  background-color: #333333;
}

/* Responsive */
@media (max-width: 400px) {
  .mobile-login-box {
    width: 90%;
    padding: 25px 20px;
  }
}
 footer {
  background-color: var(--dark-color);
  color: white;
  padding: 60px 0 30px;
  margin-top: 100px;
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

.social-icons a {
  color: white;
  margin-right: 15px;
  font-size: 18px;
}

.copyright {
  text-align: center;
  padding-top: 30px;
  margin-top: 30px;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  color: rgba(255, 255, 255, 0.6);
}


</style>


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
                        <a class="nav-link" href="index.html">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.html#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.html#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.html#shop">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.html#blog">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.html">Contact</a>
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

<div class="mobile-login-wrapper">
  <div class="mobile-login-box">
    <h6 class="form-title">Login With Mobile Number</h6>
    <form class="mobile-login-form" onsubmit="return redirectToLogin(event)">
      <label for="mobile" class="form-label">Mobile Number</label>
      <div class="input-group mb-3">
        <span class="input-group-text">+94</span>
        <input type="tel" id="mobile" class="form-control" placeholder="7xxxxxxxx" required pattern="[7-9][0-9]{8}">
      </div>
      <button type="submit" class="btn-submit">Send Request to Login</button>
    </form>
  </div>
</div>

<!-- Footer -->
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
            <li><a href="index.html#about">About Us</a></li>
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

<script>
  function redirectToLogin(event) {
    event.preventDefault(); // Stop default form submission
    const mobileInput = document.getElementById("mobile").value;

    // Simple validation (optional if using HTML `required` and `pattern`)
    if (mobileInput.length === 9 && /^[7-9][0-9]{8}$/.test(mobileInput)) {
      window.location.href = "form.html"; // Redirect to login form page
    } else {
      alert("Please enter a valid 9-digit mobile number starting with 7, 8, or 9.");
    }
  }
</script>
