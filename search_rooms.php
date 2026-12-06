<?php
session_start();
require_once 'config.php';

// Select query - Fetch all rooms from database
$sql = "SELECT * FROM rooms";
$result = $conn->query($sql);
$rooms = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $rooms[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumiana Hotel - Search Rooms</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
 <!-- Header -->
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

    <!-- Search Form Section with Background Slider -->
    <section class="search-section" id="searchSection">
        <div class="search-slider">
            <div class="search-slide active" style="background-image: url('image/HOME1.jpg');"></div>
            <div class="search-slide" style="background-image: url('image/HOME2.jpg');"></div>
            <div class="search-slide" style="background-image: url('image/HOME3.jpg');"></div>
            <div class="search-slide" style="background-image: url('image/HOME4.jpg');"></div>
        </div>
        <div class="hero-overlay"></div>
        
        <div class="hero-text">
            <h2>Find Your Perfect Room</h2>
            <p class="subtitle">Check availability and book your stay at Lumiana Hotel</p>
            
            <form id="searchForm" class="search-form">
                <div class="search-row">
                    <div class="search-group">
                        <label for="checkin">Check-in Date</label>
                        <input type="date" id="checkin" name="checkin">
                    </div>
                    <div class="search-group">
                        <label for="checkout">Check-out Date</label>
                        <input type="date" id="checkout" name="checkout">
                    </div>
                    <div class="search-group">
                        <label for="guests">Guests</label>
                        <select id="guests" name="guests">
                            <option value="1">1 Guest</option>
                            <option value="2" selected>2 Guests</option>
                            <option value="3">3 Guests</option>
                            <option value="4">4 Guests</option>
                            <option value="5">5 Guests</option>
                            <option value="6">6 Guests</option>
                        </select>
                    </div>
                    <div class="search-group">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn-search">Search Rooms</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
    
    <!-- Rooms Results Section -->
    <section class="rooms-section" id="roomsSection">
        <div class="rooms-container">
            <h3>Our Luxury Rooms</h3>
            <div class="rooms-grid" id="roomsGrid">
                <?php if(count($rooms) > 0): ?>
                    <?php foreach($rooms as $room): 
                        $amenities_array = explode(',', $room['amenities']);
                        
                        if($room['room_name'] == 'Standard Room') {
                            $capacity = '2 Adults + 1 Child';
                            $max_guests = 3;
                            $capacity_icon = '👥';
                            $price_display = 'From $120/night';
                        } elseif($room['room_name'] == 'Deluxe Room') {
                            $capacity = '2 Adults + 2 Children';
                            $max_guests = 4;
                            $capacity_icon = '👨‍👩‍👧‍👦';
                            $price_display = 'From $180/night';
                        } else {
                            $capacity = '4 Adults + 2 Children';
                            $max_guests = 6;
                            $capacity_icon = '👨‍👩‍👧‍👦👤';
                            $price_display = 'From $280/night';
                        }
                    ?>
                    <div class="room-card" data-max-guests="<?php echo $max_guests; ?>">
                        <a href="room_details.php?id=<?php echo $room['id']; ?>" class="room-card-link">
                            <img src="image/<?php echo $room['image_url']; ?>" alt="<?php echo $room['room_name']; ?>">
                        </a>
                        <div class="room-info">
                            <div class="room-price-badge"><?php echo $price_display; ?></div>
                            <a href="room_details.php?id=<?php echo $room['id']; ?>" class="room-title-link">
                                <h4><?php echo $room['room_name']; ?></h4>
                            </a>
                            <p><?php echo $room['description']; ?></p>
                            
                            <div class="room-capacity">
                                <span class="capacity-icon"><?php echo $capacity_icon; ?></span>
                                <span class="capacity-text">Suitable for: <?php echo $capacity; ?></span>
                            </div>
                            
                            <ul class="room-amenities">
                                <?php foreach($amenities_array as $amenity): ?>
                                    <li><?php echo trim($amenity); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            
                            <div class="room-buttons">
                                <a href="room_details.php?id=<?php echo $room['id']; ?>" class="btn-view-details">View Details </a>
                                <button class="btn-book-now" onclick="bookRoom(<?php echo $room['id']; ?>, <?php echo $room['price_per_night']; ?>,
                                '<?php echo $room['room_name']; ?>', <?php echo $max_guests; ?>)">Book Now </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align:center; grid-column:1/-1;">No rooms available at the moment.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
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
        let currentSearchSlide = 0;
        const searchSlides = document.querySelectorAll('.search-slider .search-slide');

        if (searchSlides && searchSlides.length > 0) {
            function showSearchSlide(index) {
                searchSlides.forEach((slide, i) => {
                    slide.classList.toggle('active', i === index);
                });
            }

            function nextSearchSlide() {
                currentSearchSlide = (currentSearchSlide + 1) % searchSlides.length;
                showSearchSlide(currentSearchSlide);
            }

            setInterval(nextSearchSlide, 4000);
        }

        const searchForm = document.getElementById('searchForm');
        const checkinInput = document.getElementById('checkin');
        const checkoutInput = document.getElementById('checkout');

        if (checkinInput) checkinInput.min = new Date().toISOString().split('T')[0];
        if (checkoutInput) checkoutInput.min = new Date().toISOString().split('T')[0];

        if (checkinInput) {
            checkinInput.addEventListener('change', function () {
                if (checkoutInput) checkoutInput.min = this.value;
            });
        }

        function scrollToRooms() {
            const roomsSection = document.getElementById('roomsSection');
            if (roomsSection) {
                roomsSection.scrollIntoView({ behavior: 'smooth' });
            }
        }

        if (searchForm && checkinInput && checkoutInput) {
            searchForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const checkin = checkinInput.value;
                const checkout = checkoutInput.value;
                const guests = document.getElementById('guests').value;

                let errors = [];

                if (!checkin) errors.push('Select check-in date');
                if (!checkout) errors.push('Select check-out date');
                if (checkin && checkout && checkout <= checkin) errors.push('Invalid date range');

                if (errors.length > 0) {
                    alert(errors.join('\n'));
                    return;
                }

                scrollToRooms();
                filterRoomsByGuests(parseInt(guests));
            });
        }

        function filterRoomsByGuests(guestCount) {
            const roomCards = document.querySelectorAll('.room-card');
            roomCards.forEach(card => {
                const max = parseInt(card.getAttribute('data-max-guests'));
                card.style.opacity = (max >= guestCount) ? '1' : '0.4';
            });
        }

        function bookRoom(roomId, price, roomName, maxGuests) {
            const checkin = document.getElementById('checkin')?.value || '';
            const checkout = document.getElementById('checkout')?.value || '';
            const guests = parseInt(document.getElementById('guests')?.value || 2);

            <?php if (!isset($_SESSION['user_id'])) { ?>
                alert('Please login first');
                window.location.href = 'login.php';
                return;
            <?php } ?>

            if (!checkin || !checkout) {
                alert('Select dates first');
                return;
            }

            if (guests > maxGuests) {
                alert('Too many guests for this room');
                return;
            }

            const nights = Math.ceil((new Date(checkout) - new Date(checkin)) / (1000*60*60*24));
            const total = nights * price;

            if (confirm('Confirm booking?')) {
                window.location.href = `book_room.php?room_id=${roomId}&checkin=${checkin}&checkout=${checkout}&guests=${guests}&total=${total}`;
            }
        }
    </script>

</body>
</html>
