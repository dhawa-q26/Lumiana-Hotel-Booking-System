<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$update_message = '';
$update_error = '';
$delete_message = '';
$delete_error = '';

/* ================= UPDATE BOOKING ================= */
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update') {

    $booking_id = $_POST['booking_id'];
    $new_checkin = $_POST['checkin'];
    $new_checkout = $_POST['checkout'];

    if ($new_checkout <= $new_checkin) {
        $update_error = "Check-out date must be after check-in date.";
    } else {

        $stmt = $conn->prepare("
            SELECT r.price_per_night 
            FROM bookings b 
            JOIN rooms r ON b.room_id = r.id 
            WHERE b.id = ? AND b.user_id = ?
        ");
        $stmt->bind_param("ii", $booking_id, $user_id);
        $stmt->execute();
        $price_result = $stmt->get_result();

        if ($price_result && $price_result->num_rows > 0) {

            $price_row = $price_result->fetch_assoc();
            $price_per_night = $price_row['price_per_night'];

            $checkin_date = new DateTime($new_checkin);
            $checkout_date = new DateTime($new_checkout);
            $nights = $checkin_date->diff($checkout_date)->days;

            $new_total = $price_per_night * $nights;

            $stmt = $conn->prepare("
                UPDATE bookings 
                SET check_in_date = ?, check_out_date = ?, total_price = ?, status = 'pending'
                WHERE id = ? AND user_id = ?
            ");
            $stmt->bind_param("ssdii", $new_checkin, $new_checkout, $new_total, $booking_id, $user_id);

            if ($stmt->execute()) {
                $update_message = "Booking updated successfully! New total: $$new_total";
            } else {
                $update_error = "Error updating booking.";
            }

        } else {
            $update_error = "Booking not found.";
        }
    }
}

/* ================= CANCEL BOOKING ================= */
if (isset($_GET['cancel']) && is_numeric($_GET['cancel'])) {

    $booking_id = $_GET['cancel'];

    $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $booking_id, $user_id);

    if ($stmt->execute()) {
        $delete_message = "Booking cancelled successfully!";
    } else {
        $delete_error = "Error cancelling booking.";
    }
}

/* ================= SELECT BOOKINGS ================= */
$stmt = $conn->prepare("
    SELECT b.*, r.room_name, r.price_per_night, r.image_url 
    FROM bookings b 
    JOIN rooms r ON b.room_id = r.id 
    WHERE b.user_id = ? 
    ORDER BY b.booking_date DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$bookings = [];
while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumiana Hotel - My Bookings</title>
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
            <li><a href="logout.php" style="color:#ff9999;">Logout</a></li>
        </ul>
    </nav>
</header>

<section class="bookings-section">
<div class="bookings-container">

<h2>My Bookings</h2>
<p class="subtitle">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>

<?php if($update_message): ?>
<div class="success-message"><?php echo $update_message; ?></div>
<?php endif; ?>

<?php if($delete_message): ?>
<div class="success-message"><?php echo $delete_message; ?></div>
<?php endif; ?>

<?php if($update_error): ?>
<div class="error-message"><?php echo $update_error; ?></div>
<?php endif; ?>

<?php if($delete_error): ?>
<div class="error-message"><?php echo $delete_error; ?></div>
<?php endif; ?>

<?php if(count($bookings) > 0): ?>

<div class="bookings-table-wrapper">
<table class="bookings-table">

<thead>
<tr>
<th>Booking #</th>
<th>Room</th>
<th>Check-in</th>
<th>Check-out</th>
<th>Guests</th>
<th>Total Price</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>

<tbody>
<?php foreach($bookings as $booking): ?>
<tr>
<td><?php echo htmlspecialchars($booking['booking_number']); ?></td>
<td><?php echo htmlspecialchars($booking['room_name']); ?></td>
<td><?php echo htmlspecialchars($booking['check_in_date']); ?></td>
<td><?php echo htmlspecialchars($booking['check_out_date']); ?></td>
<td><?php echo htmlspecialchars($booking['guests']); ?></td>
<td>$<?php echo number_format($booking['total_price'],2); ?></td>
<td>
<span class="status <?php echo htmlspecialchars($booking['status']); ?>">
<?php echo ucfirst($booking['status']); ?>
</span>
</td>
<td>
<button class="btn-update"
onclick="openUpdateModal(
<?php echo $booking['id']; ?>,
'<?php echo $booking['check_in_date']; ?>',
'<?php echo $booking['check_out_date']; ?>'
)">
Update
</button>

<a href="?cancel=<?php echo $booking['id']; ?>"
class="btn-cancel"
onclick="return confirm('Cancel this booking?')">
Cancel
</a>

</td>
</tr>
<?php endforeach; ?>
</tbody>

</table>
</div>

<?php else: ?>
<div class="empty-bookings">
<p>No bookings yet.</p>
<a href="search_rooms.php" class="btn">Book Now</a>
</div>
<?php endif; ?>

</div>
</section>

<!-- Update Modal -->
    <div id="updateModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3>Update Booking</h3>
            <form method="POST" action="">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="booking_id" id="updateBookingId">
                <div class="input-group">
                    <label for="updateCheckin">New Check-in Date</label>
                    <input type="date" name="checkin" id="updateCheckin" required>
                </div>
                <div class="input-group">
                    <label for="updateCheckout">New Check-out Date</label>
                    <input type="date" name="checkout" id="updateCheckout" required>
                </div>
                <button type="submit" class="btn-login">Update Booking</button>
            </form>
        </div>
</div>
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
<script>
function openUpdateModal(id, checkin, checkout){
document.getElementById('updateBookingId').value = id;
document.getElementById('updateCheckin').value = checkin;
document.getElementById('updateCheckout').value = checkout;
document.getElementById('updateModal').style.display='block';
}

function closeModal(){
document.getElementById('updateModal').style.display='none';
}
window.onclick = function(e){
if(e.target == document.getElementById('updateModal')){
closeModal();
}
}
</script>
</body>
</html>

