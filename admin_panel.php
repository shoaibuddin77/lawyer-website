<?php
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: login.php');
    exit;
}
$conn = new mysqli('localhost', 'root', '', 'jalegal');

// Delete lawyer
if(isset($_GET['delete'])) {
    $conn->query("DELETE FROM users WHERE id=".$_GET['delete']);
    header('Location: admin-panel.php');
    exit;
}

$lawyers = $conn->query("SELECT u.*, l.specialization, l.location FROM users u JOIN lawyers l ON u.id = l.user_id WHERE u.role='lawyer'");
$customers = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='customer'")->fetch_assoc();
$appointments = $conn->query("SELECT COUNT(*) as total FROM appointments")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - JA LEGAL</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f9f9f9; }
        nav { background: #1a1a1a; padding: 1rem 5%; display: flex; justify-content: space-between; align-items: center; }
        .logo { color: #d4af37; font-size: 1.8rem; font-weight: 900; }
        .container { max-width: 1200px; margin: 2rem auto; padding: 0 5%; }
        .card { background: white; border-radius: 8px; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stats { display: grid; grid-template-columns: repeat(3,1fr); gap: 1rem; margin-bottom: 2rem; }
        .stat-box { background: white; padding: 1.5rem; border-radius: 8px; text-align: center; }
        .stat-box h3 { font-size: 2rem; color: #d4af37; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 0.8rem; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f0f0f0; }
        .btn { background: #d4af37; color: #1a1a1a; padding: 0.4rem 0.8rem; text-decoration: none; border-radius: 4px; }
        .delete { background: #dc3545; color: white; }
    </style>
</head>
<body>
    <nav>
        <div class="logo">JA LEGAL - Admin Panel</div>
        <div>
            <span style="color:#d4af37;">Admin</span>
            <a href="logout.php" class="btn">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="stats">
            <div class="stat-box">
                <h3><?= $lawyers->num_rows ?></h3>
                <p>Total Lawyers</p>
            </div>
            <div class="stat-box">
                <h3><?= $customers['total'] ?></h3>
                <p>Total Customers</p>
            </div>
            <div class="stat-box">
                <h3><?= $appointments['total'] ?></h3>
                <p>Appointments</p>
            </div>
        </div>

        <div class="card">
            <h2>Manage Lawyers</h2>
            <table>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Specialization</th>
                    <th>Location</th>
                    <th>Action</th>
                </tr>
                <?php while($lawyer = $lawyers->fetch_assoc()): ?>
                <tr>
                    <td><?= $lawyer['name'] ?></td>
                    <td><?= $lawyer['email'] ?></td>
                    <td><?= $lawyer['specialization'] ?></td>
                    <td><?= $lawyer['location'] ?></td>
                    <td>
                        <a href="?delete=<?= $lawyer['id'] ?>" class="btn delete" onclick="return confirm('Delete this lawyer?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>