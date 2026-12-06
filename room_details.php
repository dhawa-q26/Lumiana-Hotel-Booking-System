<?php
require_once 'config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: search_rooms.php");
    exit();
}

$room_id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->bind_param("i", $room_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows == 0) {
    header("Location: search_rooms.php");
    exit();
}

$room = $result->fetch_assoc();

// Set room specific details based on room type
if ($room['room_name'] == 'Standard Room') {
    $room_size = '30 m²';
    $bed_type = 'Queen Bed';
    $view = 'City View';
    $capacity = '2 Adults + 1 Child';
    $max_guests = 3;
    $price_display = '$120 / night';
    $features = [
        'Complimentary breakfast',
        'Free Wi-Fi (high speed)',
        'Flat-screen Smart TV',
        'Mini bar',
        'In-room safe',
        'Work desk'
    ];
} elseif ($room['room_name'] == 'Deluxe Room') {
    $room_size = '35 m²';
    $bed_type = 'King Bed';
    $view = 'City View / Partial Sea View';
    $capacity = '2 Adults + 2 Children';
    $max_guests = 4;
    $price_display = '$180 / night';
    $features = [
        'Complimentary breakfast',
        'Free Wi-Fi (high speed)',
        'Flat-screen Smart TV',
        'Mini bar with premium drinks',
        'In-room safe',
        'Work desk',
        'Coffee & tea making facilities'
    ];
} else {
    $room_size = '55 m²';
    $bed_type = 'King Bed + Sofa Bed';
    $view = 'Panoramic Sea View';
    $capacity = '4 Adults + 2 Children';
    $max_guests = 6;
    $price_display = '$280 / night';
    $features = [
        'Complimentary breakfast',
        'Free Wi-Fi (high speed)',
        'Flat-screen Smart TV (2 units)',
        'Mini bar with premium drinks',
        'In-room safe',
        'Work desk',
        'Coffee & tea making facilities',
        'Separate living area',
        'Jacuzzi bathtub',
        'Butler service upon request'
    ];
}

$amenities_array = explode(',', $room['amenities']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($room['room_name']); ?> - Lumiana Hotel</title>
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
            <li><a href="logout.php" style="color: #ff9999;">Logout</a></li>
        </ul>
    </nav>
</header>

<section class="room-details-section">
    <div class="room-details-container">

        <div class="breadcrumb">
            <a href="index.html">Home</a> > 
            <a href="search_rooms.php">Rooms</a> > 
            <span><?php echo htmlspecialchars($room['room_name']); ?></span>
        </div>

        <div class="room-details-grid">

            <div class="room-details-images">
                <div class="main-image">
                    <img id="mainImage" src="image/<?php echo htmlspecialchars($room['image_url']); ?>" alt="">
                </div>

                <div class="thumbnail-images">
                    <img src="image/<?php echo htmlspecialchars($room['image_url']); ?>" onclick="changeImage(this.src)">
                    <img src="image/HOME2.jpg" onclick="changeImage(this.src)">
                    <img src="image/Bathroom.jpg" onclick="changeImage(this.src)">
                </div>
            </div>

            <div class="room-details-info">

                <h1><?php echo htmlspecialchars($room['room_name']); ?></h1>

                <div class="room-rating">
                    <span class="stars">★★★★★</span>
                    <span class="rating-text">5.0 (250+ reviews)</span>
                </div>

                <div class="room-quick-info">
                    <div>📏 <?php echo $room_size; ?></div>
                    <div>🛏️ <?php echo $bed_type; ?></div>
                    <div>👥 <?php echo $capacity; ?></div>
                    <div>🌅 <?php echo $view; ?></div>
                </div>

                <div class="room-price-large">
                    <span class="price"><?php echo $price_display; ?></span>
                </div>

                <div class="room-description">
                    <h3>Description</h3>
                    <p><?php echo htmlspecialchars($room['description']); ?></p>
                </div>

                <div class="room-amenities-list">
                    <h3>Amenities</h3>
                    <ul>
                        <?php foreach($amenities_array as $amenity): ?>
                            <li>✓ <?php echo htmlspecialchars(trim($amenity)); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="room-features">
                    <h3>Features</h3>
                    <ul>
                        <?php foreach($features as $feature): ?>
                            <li>✓ <?php echo htmlspecialchars($feature); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="back-to-rooms">
                    <a href="search_rooms.php" class="btn-back-to-rooms">Back to All Rooms</a>
                </div>

            </div>
        </div>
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
<script>
function changeImage(src) {
    document.getElementById('mainImage').src = src;
}
</script>

</body>
</html>