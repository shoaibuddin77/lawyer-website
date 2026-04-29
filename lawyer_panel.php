<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'lawyer') {
    header('Location: login.php');
    exit;
}
$conn = new mysqli('localhost', 'root', '', 'jalegal');
$lawyer_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $spec = $_POST['specialization'];
    $loc = $_POST['location'];
    $bio = $_POST['bio'];
    $slots = json_encode(array_filter(array_map('trim', explode("\n", $_POST['slots']))));
    $conn->query("UPDATE lawyers SET specialization='$spec', location='$loc', bio='$bio', available_slots='$slots' WHERE user_id=$lawyer_id");
    $success = "Profile updated!";
}

$lawyer = $conn->query("SELECT * FROM lawyers WHERE user_id=$lawyer_id")->fetch_assoc();
$appointments = $conn->query("SELECT a.*, u.name FROM appointments a JOIN users u ON a.customer_id = u.id WHERE a.lawyer_id=$lawyer_id ORDER BY a.appointment_date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Lawyer Panel - JA LEGAL</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f9f9f9; }
        nav { background: #1a1a1a; padding: 1rem 5%; display: flex; justify-content: space-between; align-items: center; }
        .logo { color: #d4af37; font-size: 1.8rem; font-weight: 900; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 0 5%; }
        .card { background: white; border-radius: 8px; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 0.3rem; }
        input, textarea, select { width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 4px; }
        .btn { background: #d4af37; color: #1a1a1a; padding: 0.7rem 1.5rem; border: none; border-radius: 4px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.8rem; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f0f0f0; }
        .success { color: green; margin-bottom: 1rem; }
        .header-right a { color: white; margin-left: 1rem; }
    </style>
</head>
<body>
    <nav>
        <div class="logo">JA LEGAL - Lawyer Panel</div>
        <div class="header-right">
            <span style="color:#d4af37;">Welcome, <?= $_SESSION['user_name'] ?></span>
            <a href="logout.php" class="btn">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h2>Update Your Profile</h2>
            <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Specialization</label>
                    <input type="text" name="specialization" value="<?= $lawyer['specialization'] ?>" required>
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" value="<?= $lawyer['location'] ?>" required>
                </div>
                <div class="form-group">
                    <label>Bio</label>
                    <textarea name="bio" rows="4"><?= $lawyer['bio'] ?></textarea>
                </div>
                <div class="form-group">
                    <label>Available Slots (one per line, format: YYYY-MM-DD HH:MM)</label>
                    <textarea name="slots" rows="5"><?= implode("\n", json_decode($lawyer['available_slots'] ?? '[]', true) ?? []) ?></textarea>
                </div>
                <button type="submit" class="btn">Update Profile</button>
            </form>
        </div>

        <div class="card">
            <h2>Your Appointments</h2>
            <table>
                <tr>
                    <th>Client Name</th>
                    <th>Date & Time</th>
                    <th>Status</th>
                </tr>
                <?php if($appointments->num_rows == 0): ?>
                <tr><td colspan="3" style="text-align:center;">No appointments yet</td></tr>
                <?php else: ?>
                <?php while($apt = $appointments->fetch_assoc()): ?>
                <tr>
                    <td><?= $apt['name'] ?></td>
                    <td><?= date('d M Y, h:i A', strtotime($apt['appointment_date'])) ?></td>
                    <td><span style="background:#f0f0f0; padding:0.2rem 0.8rem; border-radius:20px;"><?= $apt['status'] ?></span></td>
                </tr>
                <?php endwhile; ?>
                <?php endif; ?>
            </table>
        </div>
    </div>
</body>
</html>