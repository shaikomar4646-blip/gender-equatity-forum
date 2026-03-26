<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

$currentUser = getCurrentUser($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gender Equality Forum - Home</title>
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
                        <li><span>Welcome, <?php echo htmlspecialchars($currentUser['fullname']); ?></span></li>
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
            <div class="hero">
                <h1>Empowering Voices for Gender Equality</h1>
                <p>Join our community to discuss, learn, and advocate for a more equal world.</p>
            </div>
            
            <div style="text-align: center;">
                <h2>Upcoming Events & Discussions</h2>
                <p style="margin-top: 20px;">Check back soon for our latest forum topics and events!</p>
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