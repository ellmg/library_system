<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION["netID"])) {
    header("Location: login.php");
    exit();
}

$netID = $_SESSION["netID"];
$resID = $_GET["reservationID"] ?? null;

if (!$resID) {
    die("Missing reservation ID.");
}

$stmt = $conn->prepare("CALL getReservationDetails(:rid, :nid)"); //Call procedure
$stmt->execute([
    ":rid" => $resID,
    ":nid" => $netID
]);
$info = $stmt->fetch(PDO::FETCH_ASSOC);

$stmt->closeCursor(); 

//get room features of room
$featStmt = $conn->prepare("
    SELECT f.featureName, roomID
    FROM feature f
    INNER JOIN roomFeatures rf ON f.featureID = rf.featureID
    WHERE rf.roomID = :roomID
");
$featStmt->execute([":roomID" => $info["roomID"]]);
$features = $featStmt->fetchAll(PDO::FETCH_COLUMN); 
$info["features"] = $features;

if (!$info) {
    die("Reservation not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reservation Confirmed</title>
    <link rel="stylesheet" href="styles.css">

    <style>
        .container {
            max-width: 600px;
            margin: 80px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        h1 { 
            margin-bottom: 10px; 
        }
   
    </style>
</head>
<body>

<?php include "header.php"; ?>

<div class="container">
    <h1>Reservation Confirmed</h1>
    <p>Your booking has been successfully created.</p>

    <div class="info">
        <p><strong>Library:</strong> <?= htmlspecialchars($info["libraryName"]) ?>
       <br> <strong></strong> <?= $info["address"] ?>
    </p>
        <p><strong>Room:</strong> <?= htmlspecialchars($info["roomNumber"]) ?>
            (Floor <?= (int)$info["floor"] ?>, <?= (int)$info["capacity"] ?> people)
        </p>


        <p><strong>Features:</strong> 
        <?= !empty($info["features"]) ? htmlspecialchars(implode(", ", $info["features"])) : "None" ?>
        </p>


        <p><strong>Date:</strong> <?= htmlspecialchars($info["reservationDate"]) ?></p>
        <p><strong>Time:</strong> 
            <?= substr($info["timeStart"],0,5) ?> - <?= substr($info["timeEnd"],0,5) ?>
        </p>

        <p><strong>Reservation ID:</strong> <?= (int)$info["reservationID"] ?></p>
    </div>

    <a class="btn" href="booking.php">Book Another Room</a>
    <a class="btn btn-secondary" href="user_profile.php">My Profile</a>
</div>

</body>
</html>
