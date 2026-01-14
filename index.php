<?php
session_start();
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$first_name = $_SESSION['first_name'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wandernest Agency</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <link rel="stylesheet" href="css/style.css">


    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
<div class="topbar">
  <div class="topbar-inner">
    <div class="topbar-left">
      <span>📍 Tirana, Albania</span>
      <span>✉️ info@wandernest.com</span>
      <span>☎️ +355 69 000 0000</span>
    </div>
    <div class="topbar-right">
      <?php if ($is_logged_in): ?>
        <span>Welcome, <?php echo htmlspecialchars($first_name); ?>!</span>
        <span class="dot">•</span>
        <a href="pages/account.php">My Account</a>
        <span class="dot">•</span>
        <a href="pages/logout.php">Logout</a>
      <?php else: ?>
        <a href="pages/login.php">Login</a>
        <span class="dot">•</span>
        <a href="pages/signup.php">Sign Up</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<header class="header">
    <div class="logo">Wandernest</div>
    <nav class="nav">
        <a href="index.php">Home</a>
        <a href="pages/tours.html">Tours</a>
        <a href="pages/about.html">About</a>
        <a href="pages/contact.html">Contact</a>
        <?php if ($is_logged_in): ?>
          <a href="pages/account.php">My Account</a>
          <a href="pages/logout.php">Logout</a>
        <?php else: ?>
          <a href="pages/login.php">Login</a>
          <a href="pages/signup.php">Sign Up</a>
        <?php endif; ?>
    </nav>
</header>


<section class="hero">
    <div class="hero-content">
        <h1><?php echo $is_logged_in ? "Welcome back, " . htmlspecialchars($first_name) . "!" : "Explore the World"; ?></h1>
        <p>Discover amazing places with Wandernest Agency</p>
<div class="hero-actions">
  <a class="btn btn-primary" href="pages/tours.html">Explore Tours</a>
  <a class="btn btn-ghost" href="pages/contact.html">Contact Us</a>
</div>
        <div class="search-box">
            <input type="text" placeholder="Destination">
            <input type="date">
            <select>
                <option>Guests</option>
                <option>1</option>
                <option>2</option>
                <option>3+</option>
            </select>
            <button>Search</button>
        </div>
    </div>
    <div class="hero-stats">
  <div class="stat">
    <strong>120+</strong>
    <span>Destinations</span>
  </div>
  <div class="stat">
    <strong>4.9</strong>
    <span>Average Rating</span>
  </div>
  <div class="stat">
    <strong>24/7</strong>
    <span>Support</span>
  </div>
</div>
</section>


<section class="section">
  <h2>Popular Tours</h2>

  <div class="cards">


    <div class="card tour-card">
      <div class="tour-media">
        <img src="images/santorini.jpg" alt="Santorini">
      </div>
      <div class="card-body">
        <h3>Santorini Escape</h3>
        <p>5 Days / 4 Nights • Greece</p>
        <p class="price">From €799</p>

      </div>
    </div>

    <div class="card tour-card">
      <div class="tour-media">
        <img src="images/swiss.jpg" alt="Swiss Alps">
      </div>
      <div class="card-body">
        <h3>Swiss Alps Adventure</h3>
        <p>7 Days / 6 Nights • Switzerland</p>
        <p class="price">From €999</p>

      </div>
    </div>


    <div class="card tour-card">
      <div class="tour-media">
        <img src="images/maldives.jpg" alt="Maldives">
      </div>
      <div class="card-body">
        <h3>Maldives Paradise</h3>
        <p>6 Days / 5 Nights • Maldives</p>
        <p class="price">From €1299</p>

      </div>
    </div>


    <div class="card tour-card">
      <div class="tour-media">
        <img src="images/paris.jpg" alt="Paris">
      </div>
      <div class="card-body">
        <h3>Paris City Break</h3>
        <p>3 Days / 2 Nights • France</p>
        <p class="price">From €499</p>

      </div>
    </div>

  </div>
</section>


<section class="why">
    <div class="why-box">
        <h3>Best Prices</h3>
        <p>Affordable travel packages</p>
    </div>
    <div class="why-box">
        <h3>Expert Guides</h3>
        <p>Professional travel assistance</p>
    </div>
    <div class="why-box">
        <h3>24/7 Support</h3>
        <p>We are here for you anytime</p>
    </div>
</section>


<footer class="footer">
    <p>© 2026 Wandernest Agency. All rights reserved.</p>
</footer>

</body>
</html>
