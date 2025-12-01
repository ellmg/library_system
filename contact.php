<?php
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
    <link rel="stylesheet" href="styles.css">

    <style>
        

        h2 { 
            text-align:center; 
            margin-bottom:25px; 
        }

        p { 
            font-size:16px; 
            line-height:1.6; 
            color:#444; 
        }
    </style>
</head>
<body>

<?php include "header.php"; ?>

<div class="container">
    <div class="heading-container">
        <h1><div class="header-icon"><?php include "images/contact-us.svg"; ?></div> Contact Us</h1>
        <h4>We can help with any questions or issues</h4>
    </div>

    <p>
        Need help with reservations, rooms, or library services?<br><br>
        Email: <strong>library-support@nyu.edu</strong><br>
        Phone: <strong>(212) 998-xxxx</strong><br>
        Hours: 9:00 AM – 6:00 PM (Mon – Fri)
    </p>

    <p>
        For room-related issues, please provide:<br>
        • Your NetID<br>
        • Library and Room Number<br>
        • Reservation Date and Time<br>
        • Description of the issue
    </p>
</div>

</body>
</html>
