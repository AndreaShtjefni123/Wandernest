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

// Check for success message from edit page
if (isset($_GET['success']) && $_GET['success'] === '1') {
    $success_message = 'Account updated successfully!';
}

// Handle booking cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking'])) {
    $booking_id = intval($_POST['booking_id']);

    $stmt = $conn->prepare("UPDATE bookings SET status = 'cancelled' WHERE booking_id = ? AND customer_id = ?");
    $stmt->bind_param("ii", $booking_id, $customer_id);

    if ($stmt->execute()) {
        $success_message = 'Booking cancelled successfully.';
    } else {
        $error_message = 'Failed to cancel booking.';
    }
    $stmt->close();
}

// Fetch user details
$stmt = $conn->prepare("SELECT first_name, last_name, email, phone, created_at FROM customers WHERE customer_id = ?");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Fetch user's bookings with tour details
$stmt = $conn->prepare("
    SELECT b.booking_id, b.booking_date, b.number_of_guests, b.total_price, b.status, b.special_requests, b.created_at,
           t.tour_name, t.destination, t.duration, t.image_url
    FROM bookings b
    JOIN tours t ON b.tour_id = t.tour_id
    WHERE b.customer_id = ?
    ORDER BY b.created_at DESC
");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$bookings_result = $stmt->get_result();
$bookings = $bookings_result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Wandernest - My Account</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="../css/style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    .account-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 30px 20px;
    }
    .account-grid {
      display: grid;
      grid-template-columns: 1fr 2fr;
      gap: 30px;
      margin-top: 20px;
    }
    .account-sidebar {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }
    .account-main {
      display: flex;
      flex-direction: column;
      gap: 25px;
    }
    .booking-item {
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 20px;
      display: grid;
      grid-template-columns: 150px 1fr auto;
      gap: 20px;
      align-items: center;
    }
    .booking-image {
      width: 150px;
      height: 100px;
      object-fit: cover;
      border-radius: 8px;
    }
    .booking-details h3 {
      margin: 0 0 10px 0;
      color: #373743;
    }
    .booking-details p {
      margin: 5px 0;
      font-size: 14px;
      color: #666;
    }
    .booking-actions {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    .status-badge {
      display: inline-block;
      padding: 5px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
    }
    .status-pending {
      background: #fff3cd;
      color: #856404;
    }
    .status-confirmed {
      background: #d4edda;
      color: #155724;
    }
    .status-cancelled {
      background: #f8d7da;
      color: #721c24;
    }
    .btn-cancel {
      background: #dc3545;
      color: white;
      border: none;
      padding: 8px 16px;
      border-radius: 4px;
      cursor: pointer;
      font-size: 14px;
    }
    .btn-cancel:hover {
      background: #c82333;
    }
    .btn-cancel:disabled {
      background: #ccc;
      cursor: not-allowed;
    }
    .btn-edit {
      background: #373743;
      color: white;
      border: none;
      padding: 12px 24px;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
      text-decoration: none;
      display: inline-block;
      text-align: center;
      margin-top: 15px;
    }
    .btn-edit:hover {
      background: #2a2a33;
    }
    .no-bookings {
      text-align: center;
      padding: 40px;
      color: #666;
    }
    @media (max-width: 768px) {
      .account-grid {
        grid-template-columns: 1fr;
      }
      .booking-item {
        grid-template-columns: 1fr;
      }
      .booking-image {
        width: 100%;
      }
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
    <h1>My Account</h1>
    <p>Manage your profile and bookings</p>
  </div>
</section>

<div class="account-container">
  <?php if (!empty($success_message)): ?>
    <div style="background:#d4edda; color:#155724; padding:12px; border-radius:4px; margin-bottom:20px;">
      <?php echo htmlspecialchars($success_message); ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($error_message)): ?>
    <div style="background:#f8d7da; color:#721c24; padding:12px; border-radius:4px; margin-bottom:20px;">
      <?php echo htmlspecialchars($error_message); ?>
    </div>
  <?php endif; ?>

  <div class="account-grid">
    <div class="account-sidebar">
      <div class="card">
        <h3>Account Info</h3>
        <p style="margin: 10px 0;"><strong>Name:</strong> <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></p>
        <p style="margin: 10px 0;"><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p style="margin: 10px 0;"><strong>Phone:</strong> <?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></p>
        <p style="margin: 10px 0; font-size: 12px; color: #666;"><strong>Member since:</strong> <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
        <a href="edit_account.php" class="btn-edit">Edit Account</a>
      </div>
    </div>

    <div class="account-main">
      <div class="card">
        <h2 style="margin-top: 0;">My Bookings</h2>
        <?php if (count($bookings) > 0): ?>
          <?php foreach ($bookings as $booking): ?>
            <div class="booking-item">
              <img src="../<?php echo htmlspecialchars($booking['image_url']); ?>" alt="<?php echo htmlspecialchars($booking['tour_name']); ?>" class="booking-image">

              <div class="booking-details">
                <h3><?php echo htmlspecialchars($booking['tour_name']); ?></h3>
                <p><strong>Destination:</strong> <?php echo htmlspecialchars($booking['destination']); ?></p>
                <p><strong>Duration:</strong> <?php echo htmlspecialchars($booking['duration']); ?></p>
                <p><strong>Travel Date:</strong> <?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></p>
                <p><strong>Guests:</strong> <?php echo $booking['number_of_guests']; ?></p>
                <p><strong>Total Price:</strong> €<?php echo number_format($booking['total_price'], 2); ?></p>
                <p><strong>Booked on:</strong> <?php echo date('M d, Y', strtotime($booking['created_at'])); ?></p>
                <?php if (!empty($booking['special_requests'])): ?>
                  <p><strong>Special Requests:</strong> <?php echo htmlspecialchars($booking['special_requests']); ?></p>
                <?php endif; ?>
                <p><span class="status-badge status-<?php echo $booking['status']; ?>"><?php echo ucfirst($booking['status']); ?></span></p>
              </div>

              <div class="booking-actions">
                <?php if ($booking['status'] !== 'cancelled'): ?>
                  <form method="POST" action="account.php" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                    <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                    <button type="submit" name="cancel_booking" class="btn-cancel">Cancel Booking</button>
                  </form>
                <?php else: ?>
                  <button class="btn-cancel" disabled>Cancelled</button>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="no-bookings">
            <p>You haven't made any bookings yet.</p>
            <a href="tours.html" class="btn" style="display: inline-block; margin-top: 15px; background: #373743; color: white; padding: 12px 24px; text-decoration: none; border-radius: 4px;">Explore Tours</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<footer class="footer">
  <p>© 2026 Wandernest Agency. All rights reserved.</p>
</footer>

</body>
</html>
