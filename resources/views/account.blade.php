
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Liyo Salon - Dashboard</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
  <header>
    <div class="logo">LIYO <span>SALON</span></div>
    <nav>
      <a href="#">HOME</a>
      <a href="#">ABOUT</a>
      <a href="#">SERVICES</a>
      <a href="#">PRODUCT</a>
      <a href="#">CONTACT</a>
    </nav>
    <button class="book-btn">BOOK NOW</button>
    <div class="user">Chamindi S...</div>
  </header>

  <main>
    <aside class="sidebar">
      <div class="profile">
        <img src="avatar.png" alt="Profile" />
        <h3>chamindi shehara</h3>
        <p>766859008</p>
      </div>
      <ul class="menu">
        <li class="active">Dashboard</li>
        <li>Appointments</li>
        <li>Logout</li>
      </ul>
    </aside>

    <section class="content">
      <div class="appointments-box">
        <h2>Appointments</h2>
        <p>Your appointments History</p>
        <div class="booking-count">
          <span>00</span>
        </div>
        <button class="view-btn">View All Bookings</button>
      </div>
    </section>
  </main>
</body>
</html>

<style>
body {
  margin: 0;
  font-family: 'Segoe UI', sans-serif;
  background: #f8f8f8;
}

header {
  background: black;
  color: white;
  padding: 15px 30px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.logo {
  font-size: 24px;
  font-weight: bold;
}

.logo span {
  font-size: 12px;
  display: block;
}

nav a {
  margin: 0 10px;
  color: white;
  text-decoration: none;
}

.book-btn {
  background: transparent;
  border: 1px solid white;
  color: white;
  padding: 5px 15px;
  cursor: pointer;
}

.user {
  margin-left: 15px;
}

main {
  display: flex;
}

.sidebar {
  background: white;
  width: 250px;
  padding: 20px;
  box-shadow: 2px 0 5px rgba(0,0,0,0.1);
}

.profile {
  text-align: center;
}

.profile img {
  width: 80px;
  border-radius: 50%;
  margin-bottom: 10px;
}

.menu {
  list-style: none;
  padding: 0;
}

.menu li {
  padding: 10px;
  cursor: pointer;
}

.menu li.active, .menu li:hover {
  background: black;
  color: white;
}

.content {
  flex-grow: 1;
  padding: 30px;
}

.appointments-box {
  background: white;
  padding: 30px;
  box-shadow: 0 0 10px rgba(0,0,0,0.05);
  text-align: center;
}

.appointments-box h2 {
  margin: 0;
}

.booking-count {
  font-size: 48px;
  margin: 20px 0;
  font-weight: bold;
}

.view-btn {
  background: #333;
  color: white;
  padding: 10px 20px;
  
  border: none;
  cursor: pointer;
}

</style>


<script>
  function redirectToLogin(event) {
    event.preventDefault(); // Stop default form submission
    const mobileInput = document.getElementById("mobile").value;

    // Simple validation (optional if using HTML `required` and `pattern`)
    if (mobileInput.length === 9 && /^[7-9][0-9]{8}$/.test(mobileInput)) {
      window.location.href = "account.html"; // Redirect to login form page
    } else {
      alert("Please enter a valid 9-digit mobile number starting with 7, 8, or 9.");
    }
  }
</script>
