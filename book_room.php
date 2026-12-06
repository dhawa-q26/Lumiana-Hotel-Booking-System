<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = '';
$message_type = '';

if (isset($_GET['room_id'], $_GET['checkin'], $_GET['checkout'])) {

    $user_id = $_SESSION['user_id'];
    $room_id = $_GET['room_id'];
    $check_in = $_GET['checkin'];
    $check_out = $_GET['checkout'];
    $guests = $_GET['guests'];
    $total_price = $_GET['total'];

    if ($check_out <= $check_in) {
        $message = "Check-out date must be after check-in date.";
        $message_type = "error";
    } else {

        $booking_number = 'B' . time() . rand(100, 999);

        $stmt = $conn->prepare("
            INSERT INTO bookings 
            (booking_number, user_id, room_id, check_in_date, check_out_date, guests, total_price, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'confirmed')
        ");

        $stmt->bind_param(
            "siissid",
            $booking_number,
            $user_id,
            $room_id,
            $check_in,
            $check_out,
            $guests,
            $total_price
        );

        if ($stmt->execute()) {
            $message = "Booking confirmed successfully! Your booking number is: " . $booking_number;
            $message_type = "success";
        } else {
            $message = "Database error while booking.";
            $message_type = "error";
        }
    }

} else {
    $message = "Invalid booking request.";
    $message_type = "error";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation - Lumiana Hotel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">
        <h1>Lumiana Hotel</h1>
        <p>Luxury & Comfort</p>
    </div>
    <nav>
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="search_rooms.php">Search Rooms</a></li>
            <li><a href="my_bookings.php">My Bookings</a></li>
        </ul>
    </nav>
</header>

<section class="confirmation-section">
<div class="confirmation-container">

<?php if($message_type == "success"): ?>
    <div class="success-box">
        <div class="success-icon">✓</div>
        <h2>Booking Confirmed!</h2>
        <p><?php echo htmlspecialchars($message); ?></p>
    </div>

    <div class="confirmation-buttons">
        <a href="my_bookings.php" class="btn-view-bookings">View My Bookings</a>
        <a href="search_rooms.php" class="btn-book-another">Book Another Room</a>
    </div>

<?php else: ?>
    <div class="error-box">
        <div class="error-icon">✗</div>
        <h2>Booking Failed</h2>
        <p><?php echo htmlspecialchars($message); ?></p>
    </div>

    <div class="confirmation-buttons">
        <a href="search_rooms.php" class="btn-try-again">Try Again</a>
    </div>
<?php endif; ?>

</div>
</section>
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Lumiana Hotel</h3>
                <p>Luxury Avenue, Downtown<br>Saudi Arabia</p>
                <p>+966 050 456 789<br>lumianahotel@gmail.com</p>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="search_rooms.php">Search Rooms</a></li>
                    <li><a href="my_bookings.php">My Bookings</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Hours</h3>
                <p>Check-in: 2:00 PM<br>Check-out: 12:00 PM<br>24/7 Reception</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Lumiana Hotel. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>

