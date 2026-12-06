<?php
session_start();
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = isset($_POST['fullname']) ? mysqli_real_escape_string($conn, $_POST['fullname']) : '';
    $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
    $phone = isset($_POST['phone']) ? mysqli_real_escape_string($conn, $_POST['phone']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    
    $errors = [];
    
    // Remove +966 if user entered it
    $phone = preg_replace('/^\+966/', '', $phone);
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    if (empty($fullname)) {
        $errors[] = 'Full name is required';
    }
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address (example: name@domain.com)';
    }
    if (empty($phone)) {
        $errors[] = 'Phone number is required';
    } elseif (!preg_match('/^[0-9]{9,10}$/', $phone)) {
        $errors[] = 'Enter a valid Saudi phone number (9-10 digits after +966)';
    }
    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters';
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $errors[] = 'Password must contain at least one uppercase letter (A-Z)';
    } elseif (!preg_match('/[a-z]/', $password)) {
        $errors[] = 'Password must contain at least one lowercase letter (a-z)';
    } elseif (!preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password must contain at least one number (0-9)';
    }
    if ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match';
    }
    
    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $check_result = $stmt->get_result();
    if ($check_result->num_rows > 0) {
        $errors[] = 'Email already registered. Please login.';
    }
    
    // Check if phone already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE phone = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $check_phone_result = $stmt->get_result();
    if ($check_phone_result->num_rows > 0) {
        $errors[] = 'Phone number already registered.';
    }
    
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO users (fullname, email, phone, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $fullname, $email, $phone, $hashed_password);
        
        if ($stmt->execute()) {
            $success = 'Account created successfully! Redirecting to login...';
            echo '<script>setTimeout(function(){ window.location.href = "login.php"; }, 2000);</script>';
        } else {
            $error = 'Database error: ' . $conn->error;
        }
    } else {
        $error = implode('<br>', $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumiana Hotel - Sign Up</title>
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

<section class="signup-section">
    <div class="auth-container">

        <h2>Create New Account</h2>
        <p class="subtitle">Join Lumiana Hotel and enjoy exclusive benefits</p>

        <?php if($error): ?>
            <div class="error-message">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="success-message">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="" id="signupForm">

            <div class="input-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" required>
            </div>

            <div class="input-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
                <small class="input-hint">Example: ahmed@lumiana.com</small>
            </div>

            <div class="input-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <div class="password-strength"></div>
            </div>

            <div class="input-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
                <div class="confirm-message"></div>
            </div>

            <button type="submit" class="btn-signup">Sign Up</button>

        </form>

        <div class="login-link">
            <p>Already have an account? <a href="login.php">Sign In →</a></p>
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
        const passwordInput = document.getElementById('password');
        const strengthDiv = document.getElementById('passwordStrength');
        const confirmInput = document.getElementById('confirm_password');
        const confirmMessage = document.getElementById('confirmMessage');
        
        function checkPasswordStrength(password) {
            let strength = 0;
            let messages = [];
            
            if (password.length >= 8) strength++; else messages.push('At least 8 characters');
            if (password.match(/[A-Z]/)) strength++; else messages.push('One uppercase letter (A-Z)');
            if (password.match(/[a-z]/)) strength++; else messages.push('One lowercase letter (a-z)');
            if (password.match(/[0-9]/)) strength++; else messages.push('One number (0-9)');
            
            let strengthText = '';
            let strengthClass = '';
            
            if (password.length === 0) {
                strengthText = '';
                strengthClass = '';
            } else if (strength === 4) {
                strengthText = '✓ Strong password!';
                strengthClass = 'strength-strong';
            } else if (strength === 3) {
                strengthText = '⚠️ Medium password - ' + messages.join(', ');
                strengthClass = 'strength-medium';
            } else {
                strengthText = '❌ Weak password - ' + messages.join(', ');
                strengthClass = 'strength-weak';
            }
            
            strengthDiv.innerHTML = strengthText;
            strengthDiv.className = 'password-strength ' + strengthClass;
        }
        
        function checkPasswordMatch() {
            const password = passwordInput.value;
            const confirm = confirmInput.value;
            
            if (confirm.length === 0) {
                confirmMessage.innerHTML = '';
                confirmMessage.className = 'confirm-message';
            } else if (password === confirm) {
                confirmMessage.innerHTML = '✓ Passwords match';
                confirmMessage.className = 'confirm-message match';
            } else {
                confirmMessage.innerHTML = '✗ Passwords do not match';
                confirmMessage.className = 'confirm-message mismatch';
            }
        }
        
        if (passwordInput && confirmInput) {
            passwordInput.addEventListener('keyup', function() {
                checkPasswordStrength(this.value);
                checkPasswordMatch();
            });
            
            confirmInput.addEventListener('keyup', checkPasswordMatch);
        }
        
        const form = document.getElementById('signupForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                const fullname = document.getElementById('fullname').value;
                const email = document.getElementById('email').value;
                let phone = document.getElementById('phone').value;
                const password = passwordInput.value;
                const confirm = confirmInput.value;
                let errors = [];
                
                let cleanPhone = phone.replace(/^\+966/, '').replace(/[^0-9]/g, '');
                
                if (fullname.trim() === '') errors.push('Full name is required');
                if (email.trim() === '' || !email.includes('@') || !email.includes('.')) errors.push('Enter a valid email');
                if (phone.trim() === '' || cleanPhone.length < 9 || cleanPhone.length > 10) errors.push('Invalid phone');
                if (password.length < 8) errors.push('Password must be at least 8 characters');
                if (!password.match(/[A-Z]/)) errors.push('Missing uppercase');
                if (!password.match(/[a-z]/)) errors.push('Missing lowercase');
                if (!password.match(/[0-9]/)) errors.push('Missing number');
                if (password !== confirm) errors.push('Passwords do not match');
                
                if (errors.length > 0) {
                    e.preventDefault();
                    alert(errors.join('\n'));
                }
            });
        }
        
        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function() {
                let value = this.value.replace(/[^0-9]/g, '');
                if (value.length > 0 && !this.value.startsWith('+966')) {
                    this.value = '+966 ' + value;
                }
            });
        }
    </script>

</body>
</html>