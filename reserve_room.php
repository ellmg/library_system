<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION["netID"])) {
    header("Location: login.php");
    exit();
}

$roomID = $_POST['roomID'] ?? null;
$timeslotID = $_POST['timeslotID'] ?? null;
$reservationDate = $_POST['reservationDate'] ?? null;
$netID = $_SESSION["netID"]; 

if (!$roomID || !$timeslotID || !$reservationDate) {
    $_SESSION['error_message'] = 'Missing reservation data. Please try again.';
    header("Location: booking.php");
    exit();
}

$roomStmt = $conn->prepare("
    SELECT roomID, minAccessLevel
    FROM room
    WHERE roomID = :rid
");
$roomStmt->execute([":rid" => $roomID]);
$room = $roomStmt->fetch(PDO::FETCH_ASSOC);

if (!$room) {
    die("Invalid room.");
}


try {
    $stmt = $conn->prepare("INSERT INTO reservation (roomID, netID, timeslotID, reservationDate) VALUES (?, ?, ?, ?)");
    $stmt->execute([$roomID, $netID, $timeslotID, $reservationDate]);

    $newID = $conn->lastInsertId(); 

    header("Location: confirm_reservation.php?reservationID=" . $newID);
    exit();

} catch (PDOException $e) {
    // get message from trigger when theres an error
    $errorMessage = $e->getMessage();

    if (strpos($errorMessage, 'A user has already booked this room.') !== false) {
        $customMessage = 'A user has already booked this room.';
        } 
    elseif (strpos($errorMessage, 'You have exceeded your booking limit for today.') !== false) {
        $customMessage = 'You have exceeded your booking limit for today.';
        } 
    elseif (strpos($errorMessage, 'Your role does not have sufficient access for this room.') !== false) {
        $customMessage = 'You do not have sufficient access to book this room.';
        } 
    elseif (strpos($errorMessage, 'You already have a reservation for this time.') !== false) { //added
        $customMessage = 'You already have a reservation for this time.';
     }
    else {
        $customMessage = 'An unknown error occurred.';
    }

    echo "<script>alert('" . $customMessage . "'); window.location.href='booking.php';</script>";
    exit(); 
}
?>

