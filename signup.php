<?php
session_start();
require_once '../config/database.php';

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error_message = 'All required fields must be filled.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Invalid email format.';
    } elseif (strlen($password) < 6) {
        $error_message = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm_password) {
        $error_message = 'Passwords do not match.';
    } else {
        $conn = getConnection();

        // Check if email already exists
        $stmt = $conn->prepare("SELECT customer_id FROM customers WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error_message = 'Email already registered. Please use a different email.';
        } else {
            // Hash the password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert new customer
            $stmt = $conn->prepare("INSERT INTO customers (first_name, last_name, email, phone, password) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $first_name, $last_name, $email, $phone, $hashed_password);

            if ($stmt->execute()) {
                // Get the newly created customer ID
                $customer_id = $conn->insert_id;

                // Set session variables to keep user logged in
                $_SESSION['customer_id'] = $customer_id;
                $_SESSION['first_name'] = $first_name;
                $_SESSION['last_name'] = $last_name;
                $_SESSION['email'] = $email;
                $_SESSION['logged_in'] = true;

                // Redirect to home page
                header("Location: ../index.php");
                exit();
            } else {
                $error_message = 'Registration failed. Please try again.';
            }
        }

        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Wandernest - Sign Up</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="../css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

<header class="header">
  <a href="../index.php" style="text-decoration: none; color: inherit;">
    <div class="logo">Wandernest</div>
  </a>
  <nav class="nav">
    <a href="../index.php">Home</a>
    <a href="tours.html">Tours</a>
    <a href="about.html">About</a>
    <a href="contact.html">Contact</a>
    <a href="login.php">Login</a>
  </nav>
</header>

<section class="hero" style="height:55vh;">
  <div class="hero-content">
    <h1>Sign Up</h1>
    <p>Create your Wandernest account</p>
  </div>
</section>

<section class="section">
  <h2>Create Account</h2>

  <div style="max-width: 900px; margin: 0 auto; display:grid; grid-template-columns: 1.1fr .9fr; gap: 30px;">
    
    <div class="card" style="text-align:left;">
      <h3 style="margin-bottom:10px;">Register</h3>
      <p style="margin-bottom:18px;">Fill the form to get started.</p>

      <?php if (!empty($error_message)): ?>
        <div style="background:#f8d7da; color:#721c24; padding:12px; border-radius:4px; margin-bottom:12px;">
          <?php echo htmlspecialchars($error_message); ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($success_message)): ?>
        <div style="background:#d4edda; color:#155724; padding:12px; border-radius:4px; margin-bottom:12px;">
          <?php echo htmlspecialchars($success_message); ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="signup.php" style="display:grid; gap:12px;">
        <input type="text" name="first_name" placeholder="First Name" required
               style="padding:12px; border:1px solid #ddd;"
               value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>">

        <input type="text" name="last_name" placeholder="Last Name" required
               style="padding:12px; border:1px solid #ddd;"
               value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>">

        <input type="email" name="email" placeholder="Email" required
               style="padding:12px; border:1px solid #ddd;"
               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">

        <input type="tel" name="phone" placeholder="Phone (optional)"
               style="padding:12px; border:1px solid #ddd;"
               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">

        <input type="password" name="password" placeholder="Password (min 6 characters)" required
               style="padding:12px; border:1px solid #ddd;">

        <input type="password" name="confirm_password" placeholder="Confirm Password" required
               style="padding:12px; border:1px solid #ddd;">

        <button type="submit" style="background:#373743; color:white; border:none; padding:12px; cursor:pointer;">
          Create Account
        </button>

        <p style="margin-top:10px;">
          Already have an account?
          <a href="login.php" style="color:#373743; font-weight:600;">Login</a>
        </p>
      </form>
    </div>

    <div class="card" style="text-align:left;">
      <h3>What you get</h3>
      <p style="margin:15px 0;">✔ Personalized recommendations</p>
      <p style="margin:15px 0;">✔ Discounts & offers</p>
      <p style="margin:15px 0;">✔ Booking history</p>
      <p style="margin-top:20px;">By signing up you agree to our terms.</p>
    </div>

  </div>
</section>

<footer class="footer">
  <p>© 2026 Wandernest Agency. All rights reserved.</p>
</footer>

</body>
</html>