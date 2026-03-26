<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Gender Equality Forum</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <a href="index.php">Gender Equality Forum</a>
                </div>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="logout.php" class="btn-logout">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="signup.php">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <h1>About Our Forum</h1>
            <div style="margin-top: 30px; line-height: 1.8;">
                <p>The Gender Equality Forum is a community-driven platform dedicated to promoting gender equality in all aspects of life.</p>
                <br>
                <h3>Our Mission</h3>
                <p>To create a safe, inclusive space where individuals can share experiences, learn from experts, and collaborate on initiatives that advance gender equality worldwide.</p>
                <br>
                <h3>Our Vision</h3>
                <p>A world where everyone, regardless of gender, has equal opportunities, rights, and respect.</p>
                <br>
                <h3>Join Us</h3>
                <p>Whether you're an activist, educator, student, or simply someone who believes in equality, your voice matters here. Sign up today to become part of our growing community!</p>
            </div>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2024 Gender Equality Forum. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>