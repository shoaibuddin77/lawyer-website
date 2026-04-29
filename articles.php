<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>About Us - JA LEGAL</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Source+Sans+Pro&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Source Sans Pro', sans-serif; background: #f9f9f9; }
        nav { background: #1a1a1a; padding: 1rem 5%; display: flex; justify-content: space-between; }
        .logo { color: #d4af37; font-size: 1.8rem; font-weight: 900; }
        .container { max-width: 800px; margin: 3rem auto; padding: 0 5%; }
        .card { background: white; border-radius: 8px; padding: 2rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { font-family: 'Playfair Display', serif; margin-bottom: 1rem; }
        p { margin-bottom: 1rem; line-height: 1.8; }
        footer { background: #1a1a1a; color: white; text-align: center; padding: 2rem; margin-top: 3rem; }
    </style>
</head>
<body>
    <nav>
        <div class="logo">JA LEGAL</div>
        <div><a href="index.php" style="color:white;">← Back to Home</a></div>
    </nav>

    <div class="container">
        <div class="card">
            <h1>About Us</h1>
            <p>JA LEGAL was founded by Ahmed, Usman, and Shah with a mission to bridge the gap between clients and legal professionals. We believe that everyone deserves access to quality legal advice and representation.</p>
            <p>Our platform connects clients with experienced lawyers specializing in various fields including Criminal Law, Divorce, Civil Litigation, and Affidavit drafting.</p>
            <p>With over 50+ registered lawyers across major cities, we make legal assistance just a click away.</p>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 JA LEGAL. All rights reserved.</p>
    </footer>
</body>
</html>