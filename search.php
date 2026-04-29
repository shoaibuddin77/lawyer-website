<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'jalegal');
$spec = $_GET['specialization'] ?? '';
$loc = $_GET['location'] ?? '';

$sql = "SELECT u.id, u.name, l.specialization, l.location, l.bio, l.profile_image 
        FROM users u JOIN lawyers l ON u.id = l.user_id WHERE u.role='lawyer'";
if($spec) $sql .= " AND l.specialization='$spec'";
if($loc) $sql .= " AND l.location LIKE '%$loc%'";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Find Lawyer - JA LEGAL</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Source+Sans+Pro&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Source Sans Pro', sans-serif; background: #f9f9f9; }
        nav { background: #1a1a1a; padding: 1rem 5%; display: flex; justify-content: space-between; align-items: center; }
        .logo { color: #d4af37; font-size: 1.8rem; font-weight: 900; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 0 5%; }
        .card { background: white; border-radius: 8px; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .lawyer-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; }
        .lawyer-card { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); cursor: pointer; transition: 0.3s; }
        .lawyer-card:hover { transform: translateY(-5px); }
        .lawyer-card img { width: 100%; height: 200px; object-fit: cover; }
        .lawyer-card .info { padding: 1rem; }
        .lawyer-card h3 { margin-bottom: 0.5rem; }
        .btn { background: #d4af37; color: #1a1a1a; padding: 0.5rem 1.2rem; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        footer { background: #1a1a1a; color: white; text-align: center; padding: 2rem; margin-top: 3rem; }
        .search-form { display: flex; gap: 1rem; flex-wrap: wrap; }
        .search-form input, .search-form select { padding: 0.7rem; border: 1px solid #ddd; border-radius: 4px; flex: 1; }
    </style>
</head>
<body>
    <nav>
        <div class="logo">JA LEGAL</div>
        <div><a href="index.php" style="color:white;">← Back to Home</a></div>
    </nav>

    <div class="container">
        <div class="card">
            <h2>Find Your Lawyer</h2>
            <form method="GET" class="search-form">
                <select name="specialization">
                    <option value="">All Specializations</option>
                    <option value="Criminal">Criminal</option>
                    <option value="Divorce">Divorce</option>
                    <option value="Civil">Civil</option>
                    <option value="Affidavit">Affidavit</option>
                </select>
                <input type="text" name="location" placeholder="Enter city...">
                <button type="submit" class="btn">Search</button>
            </form>
        </div>

        <div class="lawyer-grid">
            <?php while($row = $result->fetch_assoc()): ?>
            <div class="lawyer-card" onclick="window.location='profile.php?id=<?= $row['id'] ?>'">
                <img src="<?= $row['profile_image'] ?? 'https://randomuser.me/api/portraits/men/1.jpg' ?>">
                <div class="info">
                    <h3><?= $row['name'] ?></h3>
                    <p><strong><?= $row['specialization'] ?></strong> • <?= $row['location'] ?></p>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 JA LEGAL. All rights reserved.</p>
    </footer>
</body>
</html>