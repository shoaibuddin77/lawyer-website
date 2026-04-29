<?php
session_start();
$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = new mysqli('localhost', 'root', '', 'jalegal');
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    
    $check = $conn->query("SELECT id FROM users WHERE email='$email'");
    if($check->num_rows > 0) {
        $error = "Email already exists!";
    } else {
        $conn->query("INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$pass', '$role')");
        $user_id = $conn->insert_id;
        
        if($role == 'lawyer') {
            $spec = $_POST['specialization'];
            $loc = $_POST['location'];
            $bio = $_POST['bio'];
            $conn->query("INSERT INTO lawyers (user_id, specialization, location, bio) VALUES ($user_id, '$spec', '$loc', '$bio')");
        }
        
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_name'] = $name;
        $_SESSION['role'] = $role;
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - JA LEGAL</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Source+Sans+Pro&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Source Sans Pro', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px; }
        .register-box { background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 400px; }
        h2 { font-family: 'Playfair Display', serif; color: #1a1a1a; margin-bottom: 1.5rem; text-align: center; }
        .form-group { margin-bottom: 1rem; }
        input, select, textarea { width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px; }
        button { width: 100%; padding: 0.8rem; background: #d4af37; color: #1a1a1a; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }
        .error { color: red; text-align: center; margin-bottom: 1rem; }
        a { color: #667eea; text-decoration: none; display: block; text-align: center; margin-top: 1rem; }
        #lawyerFields { display: none; }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>JA LEGAL Register</h2>
        <?php if($error) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <div class="form-group"><input type="text" name="name" placeholder="Full Name" required></div>
            <div class="form-group"><input type="email" name="email" placeholder="Email" required></div>
            <div class="form-group"><input type="password" name="password" placeholder="Password" required></div>
            <div class="form-group">
                <select name="role" id="role" onchange="toggleLawyerFields()" required>
                    <option value="customer">Customer</option>
                    <option value="lawyer">Lawyer</option>
                </select>
            </div>
            
            <div id="lawyerFields">
                <div class="form-group">
                    <select name="specialization">
                        <option>Criminal</option>
                        <option>Divorce</option>
                        <option>Civil</option>
                        <option>Affidavit</option>
                    </select>
                </div>
                <div class="form-group"><input type="text" name="location" placeholder="City"></div>
                <div class="form-group"><textarea name="bio" placeholder="Tell about yourself..." rows="3"></textarea></div>
            </div>
            
            <button type="submit">Register</button>
        </form>
        <a href="login.php">Already have account? Login</a>
    </div>
    
    <script>
        function toggleLawyerFields() {
            var role = document.getElementById('role').value;
            document.getElementById('lawyerFields').style.display = role === 'lawyer' ? 'block' : 'none';
        }
    </script>
</body>
</html>