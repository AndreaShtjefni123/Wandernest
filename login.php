<?php
session_start();

// If already logged in, redirect to home
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: ../index.php");
    exit();
}

require_once '../config/database.php';

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validation
    if (empty($email) || empty($password)) {
        $error_message = 'Please enter both email and password.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Invalid email format.';
    } else {
        $conn = getConnection();

        // Check if user exists
        $stmt = $conn->prepare("SELECT customer_id, first_name, last_name, email, password FROM customers WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password'])) {
                // Set session variables
                $_SESSION['customer_id'] = $user['customer_id'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name'] = $user['last_name'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['logged_in'] = true;

                // Redirect to home page
                header("Location: ../index.php");
                exit();
            } else {
                $error_message = 'Invalid email or password.';
            }
        } else {
            $error_message = 'Invalid email or password.';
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
  <title>Wandernest - Login</title>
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
    <h1>Login</h1>
    <p>Access your Wandernest account</p>
  </div>
</section>

<section class="section">
  <h2>Welcome Back</h2>

  <div style="max-width: 900px; margin: 0 auto; display:grid; grid-template-columns: 1.1fr .9fr; gap: 30px;">

    <div class="card" style="text-align:left;">
      <h3 style="margin-bottom:10px;">Sign in</h3>
      <p style="margin-bottom:18px;">Enter your details to continue.</p>

      <?php if (!empty($error_message)): ?>
        <div style="background:#f8d7da; color:#721c24; padding:12px; border-radius:4px; margin-bottom:12px;">
          <?php echo htmlspecialchars($error_message); ?>
        </div>
      <?php endif; ?>

      <form method="POST" action="login.php" style="display:grid; gap:12px;">
        <input type="email" name="email" placeholder="Email" required
               style="padding:12px; border:1px solid #ddd;"
               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">

        <input type="password" name="password" placeholder="Password" required
               style="padding:12px; border:1px solid #ddd;">

        <button type="submit" style="background:#373743; color:white; border:none; padding:12px; cursor:pointer;">
          Login
        </button>

        <p style="margin-top:10px;">
          Don't have an account?
          <a href="signup.php" style="color:#373743; font-weight:600;">Sign Up</a>
        </p>
      </form>
    </div>

    <div class="card" style="text-align:left;">
      <h3>Why create an account?</h3>
      <p style="margin:15px 0;">✔ Save your favorite trips</p>
      <p style="margin:15px 0;">✔ Book tours faster</p>
      <p style="margin:15px 0;">✔ Manage your profile</p>
      <p style="margin-top:25px;">New here?</p>
      <a href="signup.php">
        <button style="background:#373743;; color:white; border:none; padding:12px; width:100%; cursor:pointer;">
          Create Account
        </button>
      </a>
    </div>

  </div>
</section>

<footer class="footer">
  <p>© 2026 Wandernest Agency. All rights reserved.</p>
</footer>

</body>
</html>
