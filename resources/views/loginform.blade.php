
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



    body {
        background-color: #f9f4f6;
        font-family: 'Poppins', sans-serif;
    }

    .form-container {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
    padding: 40px;
    max-width: 450px; /* 🔧 Width reduced from 600px to 450px */
    margin: 50px auto;
}


    h3 {
        color: #5a3a4a;
        text-align: center;
        margin-bottom: 30px;
    }

    .form-label {
        color: #5a3a4a;
        font-weight: 500;
        margin-bottom: 6px;
    }

    .form-control,
    .input-group-text {
        border-radius: 10px;
        border: 1px solid #d4a6b5;
        background-color: #fff;
        color: #2a1a23;
        padding: 10px 15px;
        box-shadow: none;
        transition: border-color 0.3s;
    }

    .form-control:focus {
        border-color: #b57b8d;
        outline: none;
        box-shadow: 0 0 5px rgba(212, 166, 181, 0.5);
    }

    .input-group-text {
        background-color: #f3e4e9;
        font-weight: 500;
        color: #5a3a4a;
    }

    .form-check-label {
        color: #5a3a4a;
    }

    .btn-primary {
        background-color: #d4a6b5;
        border: none;
        font-weight: 500;
        padding: 10px;
        transition: all 0.3s ease;
        border-radius: 10px;
    }

    .btn-primary:hover {
        background-color: #b57b8d;
    }

    .login-link {
        text-align: center;
        margin-top: 15px;
    }

    .login-link a {
        color: #d47a95;
        text-decoration: none;
    }

    .login-link a:hover {
        text-decoration: underline;
    }

    /* Add spacing between fields */
    .mb-3, .mb-4 {
        margin-bottom: 20px !important;
    }

</style>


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
                    <a href="#log in" class="btn btn-primary d-none d-md-inline-block me-3">Log In</a>
                    <a href="user.html" class="icon-hover mx-2"><i class="fas fa-user"></i></a>
                    <a href="#" class="icon-hover mx-2"><i class="fas fa-shopping-cart"></i></a>
                    <a href="#" class="icon-hover mx-2"><i class="fas fa-heart"></i></a>

                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5" style="max-width: 600px;">
    <h3 class="text-center mb-4">Create an Account</h3>
    <form>
        <div class="row mb-3">
            <div class="col">
                <label for="firstName" class="form-label">First Name</label>
                <input type="text" class="form-control" id="firstName" placeholder="Chamindi" required>
            </div>
            <div class="col">
                <label for="lastName" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="lastName" placeholder="Shehara" required>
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
                <input type="tel" class="form-control" id="mobile" placeholder="766859008" required pattern="[0-9]{9}">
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

        <button type="submit" class="btn btn-primary w-100">Create Account</button>

        <div class="text-center mt-3">
            <p>Already have an account? <a href="loginform.html">Login</a></p>
        </div>
    </form>
</div>

