<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'jalegal');
$lawyer_id = $_GET['id'];

$result = $conn->query("SELECT u.*, l.* FROM users u JOIN lawyers l ON u.id = l.user_id WHERE u.id=$lawyer_id");
$lawyer = $result->fetch_assoc();

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $slot = $_POST['slot'];
    $customer_id = $_SESSION['user_id'];
    $conn->query("INSERT INTO appointments (lawyer_id, customer_id, appointment_date) VALUES ($lawyer_id, $customer_id, '$slot')");
    $msg = "Appointment booked successfully!";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $lawyer['name'] ?> - JA LEGAL</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f9f9f9; }
        nav { background: #1a1a1a; padding: 1rem 5%; display: flex; justify-content: space-between; }
        .logo { color: #d4af37; font-size: 1.8rem; font-weight: 900; }
        .container { max-width: 1000px; margin: 2rem auto; padding: 0 5%; }
        .profile-card { background: white; border-radius: 8px; padding: 2rem; display: flex; gap: 2rem; flex-wrap: wrap; }
        .profile-card img { width: 300px; height: 300px; object-fit: cover; border-radius: 8px; }
        .btn { background: #d4af37; color: #1a1a1a; padding: 0.8rem 2rem; border: none; border-radius: 4px; cursor: pointer; }
        .slot-select { padding: 0.8rem; border: 1px solid #ddd; border-radius: 4px; width: 100%; margin: 1rem 0; }
        footer { background: #1a1a1a; color: white; text-align: center; padding: 2rem; margin-top: 3rem; }
        .success { color: green; margin: 1rem 0; }
    </style>
</head>
<body>
    <nav>
        <div class="logo">JA LEGAL</div>
        <a href="search.php" style="color:white;">← Back to Search</a>
    </nav>

    <div class="container">
        <div class="profile-card">
            <img src="<?= $lawyer['profile_image'] ?? 'https://randomuser.me/api/portraits/men/1.jpg' ?>">
            <div style="flex:1;">
                <h1><?= $lawyer['name'] ?></h1>
                <p style="font-size:1.2rem; color:#d4af37; margin:0.5rem 0;">⚖️ <?= $lawyer['specialization'] ?> Lawyer</p>
                <p><strong>📍 Location:</strong> <?= $lawyer['location'] ?></p>
                <p><strong>📝 About:</strong> <?= nl2br($lawyer['bio'] ?? '') ?></p>
                
                <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] == 'customer'): ?>
                    <h3 style="margin-top:2rem;">Book Appointment</h3>
                    <?php if(isset($msg)) echo "<p class='success'>$msg</p>"; ?>
                    <form method="POST">
                        <select name="slot" class="slot-select" required>
                            <option value="">Select Available Slot</option>
                            <?php 
                            $slots = json_decode($lawyer['available_slots'] ?? '[]', true);
                            foreach($slots as $slot): ?>
                                <option value="<?= $slot ?>">📅 <?= $slot ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" class="btn">Confirm Booking</button>
                    </form>
                <?php elseif(!isset($_SESSION['user_id'])): ?>
                    <p style="margin-top:2rem;"><a href="login.php">Login</a> as customer to book appointment</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 JA LEGAL</p>
    </footer>
</body>
</html>