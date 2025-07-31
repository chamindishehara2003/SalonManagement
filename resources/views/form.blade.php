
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


 footer {
    background-color: var(--dark-color);
    color: white;
    padding: 60px 0 30px;
    margin-top: 80px; /* ✅ Add small margin if needed */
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



        :root {
    --primary: #d4a6b5;
    --secondary: #5a3a4a;
    --dark: #2a1a23;
    --light: #f9f4f6;
  }

 .create-account-form {
  max-width: 450px;
  margin: 80px auto;
  padding: 30px;
  background: white;
  border-radius: 20px;
  box-shadow: 0 10px 25px rgba(90, 58, 74, 0.1);
  font-family: 'Poppins', sans-serif;
  color: var(--dark-color);
  

}


  .create-account-form h3 {
    text-align: center;
    color: var(--dark);
    font-weight: 700;
    margin-bottom: 30px;
  }

  .form-label {
    color: var(--dark);
    font-weight: 600;
  }

  .form-control {
    border-radius: 10px;
    border: 1.5px solid var(--primary);
    padding: 10px 15px;
    transition: border-color 0.3s ease;
  }

  .form-control:focus {
    border-color: var(--secondary);
    box-shadow: 0 0 8px rgba(90, 58, 74, 0.3);
  }

  .input-group-text {
    border-radius: 10px 0 0 10px;
    border: 1.5px solid var(--primary);
    border-right: 0;
    background-color: #f9f4f6;
    color: var(--secondary);
    font-weight: 600;
  }

  .form-check-label {
    color: var(--secondary);
    font-weight: 600;
  }

  .btn-submit {
    background-color: var(--primary);
    color: white;
    border: none;
    border-radius: 10px;
    padding: 12px 0;
    width: 100%;
    font-weight: 600;
    font-size: 1.1rem;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  .btn-submit:hover {
    background-color: var(--secondary);
  }

  .login-text {
    margin-top: 20px;
    text-align: center;
    font-weight: 600;
    color: var(--secondary);
  }

  .login-text a {
    color: var(--primary);
    text-decoration: none;
    font-weight: 700;
    margin-left: 5px;
  }

  .login-text a:hover {
    text-decoration: underline;
  }
  




</style>

<!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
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
                        <a class="nav-link active" href="index.html">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#shop">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#blog">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.html">Contact</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center ms-lg-4">
                    <a href="#log in" class="btn btn-primary d-none d-md-inline-block me-3">Log In</a>
                    <a href="user.html" class="icon-hover mx-2"><i class="fas fa-user"></i></a>
                    <a href="#" class="icon-hover mx-2"><i class="fas fa-shopping-cart"></i></a>
                    <a href="#" class="icon-hover mx-2"><i class="fas fa-heart"></i></a>

                </div>
            </div>
        </div>
    </nav>



    <div class="create-account-form">
  <h3>Create an Account</h3>
  <form>
    <div class="row mb-3">
      <div class="col">
        <label for="firstName" class="form-label">First Name</label>
        <input type="text" class="form-control" id="FirstName" placeholder="first name" required>
      </div>
      <div class="col">
        <label for="lastName" class="form-label">Last Name</label>
        <input type="text" class="form-control" id="lastName" placeholder="Last name" required>
      </div>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email Address</label>
      <input type="email" class="form-control" id="email" placeholder="example@gmail.com" required>
    </div>

    <div class="mb-3">
      <label for="mobile" class="form-label">Mobile Number</label>
      <div class="input-group">
        <span class="input-group-text">+94</span>
        <input type="tel" class="form-control" id="mobile" placeholder="xxxxxxxxxx" pattern="[0-9]{9}" required>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Gender</label><br>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="male" value="Male" required>
        <label class="form-check-label" for="male">Male</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="gender" id="female" value="Female" required>
        <label class="form-check-label" for="female">Female</label>
      </div>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" class="form-control" id="password" placeholder="Enter password" required>
    </div>

    <div class="mb-3">
      <label for="confirmPassword" class="form-label">Confirm Password</label>
      <input type="password" class="form-control" id="confirmPassword" placeholder="Confirm password" required>
    </div>

    <button type="submit" class="btn-submit">Create Account</button>
  </form>

  <p class="login-text">
    Already have an account?
    <a href="loginform.html">Login</a>
  </p>
</div>


    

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