<nav>
    <div class="logo">JA LEGAL <span>AHMED | USMAN | SHAH</span></div>
    <div class="nav-links">
        <a href="index.php">HOME</a>
        <a href="about.php">ABOUT US</a>
        <a href="expertise.php">EXPERTISE</a>
        <a href="team.php">TEAM</a>
        <a href="articles.php">LEGAL ARTICLES</a>
        <a href="updates.php">UPDATES</a>
        <a href="contact.php">CONTACT US</a>
        <a href="search.php"><i class="fas fa-search"></i> FIND LAWYER</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <?php if($_SESSION['role'] == 'lawyer'): ?>
                <a href="lawyer-panel.php">MY PANEL</a>
            <?php elseif($_SESSION['role'] == 'admin'): ?>
                <a href="admin-panel.php">ADMIN</a>
            <?php endif; ?>
            <span style="color:#d4af37;">Hi, <?= $_SESSION['user_name'] ?></span>
            <a href="logout.php" class="btn">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn">LOGIN</a>
            <a href="register.php" class="btn btn-outline">REGISTER</a>
        <?php endif; ?>
    </div>
</nav>

<style>
nav {
    background: #1a1a1a;
    padding: 1rem 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
}
.logo {
    font-size: 1.8rem;
    font-weight: 900;
    color: #d4af37;
}
.logo span {
    color: white;
    font-size: 1rem;
    font-weight: 400;
    margin-left: 5px;
}
.nav-links {
    display: flex;
    gap: 1.5rem;
    align-items: center;
    flex-wrap: wrap;
}
.nav-links a {
    color: white;
    text-decoration: none;
    transition: 0.3s;
}
.nav-links a:hover {
    color: #d4af37;
}
.btn {
    background: #d4af37;
    color: #1a1a1a;
    padding: 0.5rem 1.2rem;
    border: none;
    border-radius: 4px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
}
.btn-outline {
    background: transparent;
    border: 2px solid #d4af37;
    color: #d4af37;
}
</style>