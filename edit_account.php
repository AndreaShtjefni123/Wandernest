<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';

$conn = getConnection();
$customer_id = $_SESSION['customer_id'];
$success_message = '';
$error_message = '';

// Handle account update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_account'])) {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($first_name) || empty($last_name) || empty($email)) {
        $error_message = 'First name, last name, and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Invalid email format.';
    } else {
        // Check if email is already taken by another user
        $stmt = $conn->prepare("SELECT customer_id FROM customers WHERE email = ? AND customer_id != ?");
        $stmt->bind_param("si", $email, $customer_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error_message = 'Email is already taken by another user.';
        } else {
            // If changing password
            if (!empty($new_password)) {
                if (empty($current_password)) {
                    $error_message = 'Current password is required to set a new password.';
                } elseif (strlen($new_password) < 6) {
                    $error_message = 'New password must be at least 6 characters long.';
                } elseif ($new_password !== $confirm_password) {
                    $error_message = 'New passwords do not match.';
                } else {
                    // Verify current password
                    $stmt = $conn->prepare("SELECT password FROM customers WHERE customer_id = ?");
                    $stmt->bind_param("i", $customer_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $user = $result->fetch_assoc();

                    if (!password_verify($current_password, $user['password'])) {
                        $error_message = 'Current password is incorrect.';
                    } else {
                        // Update with new password
                        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                        $stmt = $conn->prepare("UPDATE customers SET first_name = ?, last_name = ?, email = ?, phone = ?, password = ? WHERE customer_id = ?");
                        $stmt->bind_param("sssssi", $first_name, $last_name, $email, $phone, $hashed_password, $customer_id);

                        if ($stmt->execute()) {
                            $_SESSION['first_name'] = $first_name;
                            $_SESSION['last_name'] = $last_name;
                            $_SESSION['email'] = $email;

                            // Redirect to account page with success message
                            header("Location: account.php?success=1");
                            exit();
                        } else {
                            $error_message = 'Failed to update account.';
                        }
                    }
                }
            } else {
                // Update without password change
                $stmt = $conn->prepare("UPDATE customers SET first_name = ?, last_name = ?, email = ?, phone = ? WHERE customer_id = ?");
                $stmt->bind_param("ssssi", $first_name, $last_name, $email, $phone, $customer_id);

                if ($stmt->execute()) {
                    $_SESSION['first_name'] = $first_name;
                    $_SESSION['last_name'] = $last_name;
                    $_SESSION['email'] = $email;

                    // Redirect to account page with success message
                    header("Location: account.php?success=1");
                    exit();
                } else {
                    $error_message = 'Failed to update account.';
                }
            }
        }
        $stmt->close();
    }
}

// Fetch user details
$stmt = $conn->prepare("SELECT first_name, last_name, email, phone FROM customers WHERE customer_id = ?");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

$conn->close();

// Use POST data if available, otherwise use database values
$first_name = $_POST['first_name'] ?? $user['first_name'];
$last_name = $_POST['last_name'] ?? $user['last_name'];
$email = $_POST['email'] ?? $user['email'];
$phone = $_POST['phone'] ?? $user['phone'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Wandernest - Edit Account</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="../css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    .edit-container {
      max-width: 700px;
      margin: 0 auto;
      padding: 30px 20px;
    }
    .form-group {
      margin-bottom: 20px;
    }
    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #373743;
      font-size: 14px;
    }
    .form-group input {
      width: 100%;
      padding: 12px;
      border: 1px solid #ddd;
      border-radius: 4px;
      box-sizing: border-box;
      font-size: 14px;
    }
    .form-group input:focus {
      outline: none;
      border-color: #373743;
    }
    .form-actions {
      display: flex;
      gap: 15px;
      margin-top: 30px;
    }
    .btn-primary {
      background: #373743;
      color: white;
      border: none;
      padding: 14px 28px;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
      font-weight: 600;
    }
    .btn-primary:hover {
      background: #2a2a33;
    }
    .btn-secondary {
      background: #6c757d;
      color: white;
      border: none;
      padding: 14px 28px;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
      font-weight: 600;
      text-decoration: none;
      display: inline-block;
      text-align: center;
    }
    .btn-secondary:hover {
      background: #5a6268;
    }
    .section-divider {
      margin: 40px 0;
      border: none;
      border-top: 2px solid #ddd;
    }
    .section-title {
      margin-bottom: 20px;
      color: #373743;
    }
    .help-text {
      font-size: 12px;
      color: #666;
      margin-top: 5px;
    }
  </style>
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
    <a href="account.php">My Account</a>
    <a href="logout.php">Logout</a>
  </nav>
</header>

<section class="hero" style="height:40vh;">
  <div class="hero-content">
    <h1>Edit Account</h1>
    <p>Update your profile information</p>
  </div>
</section>

<div class="edit-container">
  <?php if (!empty($error_message)): ?>
    <div style="background:#f8d7da; color:#721c24; padding:12px; border-radius:4px; margin-bottom:20px;">
      <?php echo htmlspecialchars($error_message); ?>
    </div>
  <?php endif; ?>

  <div class="card">
    <form method="POST" action="edit_account.php">
      <h2 class="section-title">Personal Information</h2>

      <div class="form-group">
        <label for="first_name">First Name *</label>
        <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($first_name); ?>" required>
      </div>

      <div class="form-group">
        <label for="last_name">Last Name *</label>
        <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($last_name); ?>" required>
      </div>

      <div class="form-group">
        <label for="email">Email Address *</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
      </div>

      <div class="form-group">
        <label for="phone">Phone Number</label>
        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" placeholder="Optional">
      </div>

      <hr class="section-divider">

      <h2 class="section-title">Change Password (Optional)</h2>
      <p style="color: #666; margin-bottom: 20px;">Leave password fields blank if you don't want to change your password.</p>

      <div class="form-group">
        <label for="current_password">Current Password</label>
        <input type="password" id="current_password" name="current_password" placeholder="Enter your current password">
        <div class="help-text">Required if you want to set a new password</div>
      </div>

      <div class="form-group">
        <label for="new_password">New Password</label>
        <input type="password" id="new_password" name="new_password" placeholder="Minimum 6 characters">
      </div>

      <div class="form-group">
        <label for="confirm_password">Confirm New Password</label>
        <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter your new password">
      </div>

      <div class="form-actions">
        <button type="submit" name="update_account" class="btn-primary">
          Save Changes
        </button>
        <a href="account.php" class="btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>

<footer class="footer">
  <p>© 2026 Wandernest Agency. All rights reserved.</p>
</footer>

</body>
</html>
