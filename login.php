<?php
session_start();
require_once 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];
            $_SESSION['user_email'] = $user['email'];
            header("Location: search_rooms.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Email not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumiana Hotel - Login</title>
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
            </ul>
        </nav>
    </header>
    <section class="login-section">
    <div class="auth-container">

        <h2>Welcome Back</h2>
        <p class="subtitle">Sign in to continue to Lumiana Hotel</p>

        <?php if($error): ?>
            <div class="error-message">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <div class="input-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn-login">Sign In</button>

        </form>

        <div class="signup-link">
            <p>Don't have an account? <a href="signup.php">Create New Account →</a></p>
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

</body>
</html>