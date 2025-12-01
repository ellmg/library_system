<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isAdmin = (isset($_SESSION["accessLevel"]) && $_SESSION["accessLevel"] >= 100);
?>

<div class="header" 
>

    <div class="logo">
        <a href="/library_system/homepage.php" style="text-decoration:none;">
            <img src="/library_system/images/nyu_logo.png" style="height:40px;">
        </a>
    </div>

    <div class="nav" style="display:flex; gap:25px; align-items:center;">
        <a href="/library_system/libraries.php">Libraries</a>
        <a href="/library_system/contact.php">Contact Us</a>
        <a href="/library_system/policies.php">Policies</a>
        <a href="/library_system/booking.php"
            style="
                    color:white; 
                    border-radius:5px;
                ">
             
            Book Rooms</a>

        <?php if ($isAdmin): ?>
            <a href="/library_system/admin_dashboard.php" style="
                padding:6px 12px; 
                background: #0F9D96; 
                color: white; 
                border-radius:5px;
                letter-spacing: 0.5px;
            ">Admin Page</a>
        <?php endif; ?>

        <?php if (isset($_SESSION["netID"])): ?>
            <a href="/library_system/logout.php" style="
                color:white; 
                border-radius:5px;
            ">Logout</a>
            <a href="/library_system/user_profile.php"
            style="
                padding:6px 12px; 
                background: #0F9D96; 
                color: white; 
                border-radius:5px;
                letter-spacing: 0.5px;
            ">Hi, <?= htmlspecialchars($_SESSION["netID"]) ?></a>
        <?php else: ?>
            <a href="/library_system/login.php" style="
                color:white; 
                border-radius:5px;
            ">Login</a>
        <?php endif; ?>
    </div>
</div>

