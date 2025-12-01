<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Spaces</title>

    <link rel="stylesheet" href="styles.css">

</head>
<body>

<?php include "header.php"; ?>

<div class="hero-bar gradient-background">
    <h1>Reserve a Library Room in Seconds</h1>
    <h4>Easily book study rooms at any campus library</h4>
    <button onclick="window.location.href='/library_system/booking.php'" class="primary-button">Book a Room</button>
</div>


<div class="cards">
    <!-- Libraries -->
    <a href="libraries.php" class="card-link">
        <div class="card">
            <img src="images/libraries.jpg" alt="Libraries">
            <div class="card-title"><?php include "images/location-pin.svg"; ?> Locations</div>
            <div class="card-desc">Find libraries on campus.</div>
        </div>
    </a>
    

    <!-- Ask Us -->
    <a href="contact.php" class="card-link">
        <div class="card">
            <img src="images/askus.jpg" alt="Ask Us">
            <div class="card-title"><?php include "images/contact-us.svg"; ?> Ask Us</div>
            <div class="card-desc">Get help or more information.</div>
        </div>
    </a>

    <!-- Policies -->
    <a href="policies.php" class="card-link">
        <div class="card">
            <img src="images/policies.jpg" alt="Policies">
            <div class="card-title"><?php include "images/policies.svg"; ?> Policies</div>
            <div class="card-desc">Read user conduct rules.</div>
        </div>
    </a>
</div>

</body>
</html>
