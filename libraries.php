<?php
session_start();
include "db_connect.php";

$libraries = $conn->query("
    SELECT libraryID, libraryName, openTime, closeTime, address, phoneNumber 
    FROM library
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Libraries</title>
    <link rel="stylesheet" href="styles.css">

    
</head>
<body>

<?php include "header.php"; ?>

<!-- Locations -->
<div class="heading-container">
    <h1><div class="header-icon"><?php include "images/location-pin.svg"; ?></div> Library Locations</h1>
    <h4>Find study rooms at any campus library</h4>
</div>

<!-- list of libraries -->
<div class="library-list">

<?php foreach($libraries as $lib): ?>
    <div class="library-card">

        <!-- images -->
        <img src="images/library/library_<?= $lib['libraryID'] ?>.jpg" alt="Library">

        <!-- information -->
        <div class="library-info">
            <h3><?= $lib['libraryName'] ?></h3>
            <p><?= $lib['address'] ?></p>
            <p>Hours: <?= substr($lib['openTime'], 0, 5) ?> - <?= substr($lib['closeTime'], 0, 5) ?></p>
        </div>

    </div>
<?php endforeach; ?>

</div>

</body>
</html>
