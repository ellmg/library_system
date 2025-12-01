<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Library Policies</title>
    <link rel="stylesheet" href="styles.css">

    <style>
        ul li { 
            margin-bottom:12px; 
            font-size:15px; 
        }
    </style>
</head>
<body>

<?php include "header.php"; ?>

<div class="container">
    <div class="heading-container">
        <h1><div class="header-icon"><?php include "images/policies.svg"; ?></div> Library Policies</h1>
        <h4>Find study rooms at any campus library</h4>
    </div>
    <ul>
        <li>Room reservations must be used by the person who created them.</li>
        <li>Please cancel reservations you cannot attend.</li>
        <li>No food or drink is allowed unless noted otherwise.</li>
        <li>Respect study spaces and keep noise to a minimum.</li>
        <li>Library staff reserve the right to enforce room usage policies.</li>
        <li>Rooms must be left clean and in good condition after use.</li>
        <li>Reservations may be revoked for policy violations.</li>
    </ul>
</div>

</body>
</html>
