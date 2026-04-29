<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JA LEGAL - Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Source+Sans+Pro:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="hero">
        <div class="hero-content">
            <h1>TRUSTED LEGAL SOLUTIONS FOR YOUR FUTURE</h1>
            <p>Expert lawyers at your service – find, connect, and book appointments online.</p>
            <a href="search.php" class="btn">Discover More</a>
        </div>
    </div>

    <main class="container">
        <div class="card">
            <h2>Welcome to JA LEGAL</h2>
            <p>We connect you with the best legal minds. Criminal, Divorce, Civil, Affidavit - find lawyers by location and book appointments instantly.</p>
            <div style="display: grid; grid-template-columns: repeat(3,1fr); gap:1rem; margin-top:2rem;">
                <div class="stat-box">
                    <h3>50+</h3>
                    <p>Expert Lawyers</p>
                </div>
                <div class="stat-box">
                    <h3>1000+</h3>
                    <p>Happy Clients</p>
                </div>
                <div class="stat-box">
                    <h3>24/7</h3>
                    <p>Support</p>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>