<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION["netID"])) {
    header("Location: login.php");
    exit();
}

$netID = $_SESSION["netID"];

//CANCEL RESERVATION（先處理取消邏輯）

if (isset($_GET["cancel"])) {
    $resID = (int) $_GET["cancel"];

    // 多一層保護：只允許取消「自己的」預約
    $cancel_stmt = $conn->prepare("
        UPDATE reservation 
        SET isCanceled = TRUE 
        WHERE reservationID = :id AND netID = :netID
    ");
    $cancel_stmt->bindParam(":id", $resID, PDO::PARAM_INT);
    $cancel_stmt->bindParam(":netID", $netID, PDO::PARAM_STR);
    $cancel_stmt->execute();

    header("Location: user_profile.php");
    exit();
}

// GET USER + ROLE (list of ROLES)

$user_stmt = $conn->prepare("
    SELECT u.netID, u.email, u.firstName, u.lastName, GROUP_CONCAT(r.roleName SEPARATOR ', ') AS roles
    FROM library_user u
    INNER JOIN userrole ur ON u.netID = ur.netID
    INNER JOIN role r ON ur.roleID = r.roleID
    WHERE u.netID = :id
    GROUP BY u.netID
");
$user_stmt->bindParam(":id", $netID);
$user_stmt->execute();
$user = $user_stmt->fetch(PDO::FETCH_ASSOC);

 
   //GET USER RESERVATIONS
   
$res_stmt = $conn->prepare("
    SELECT r.reservationID, l.libraryName, rm.roomNumber,
           r.reservationDate, t.timeStart, t.timeEnd
    FROM reservation r
    INNER JOIN room rm ON r.roomID = rm.roomID
    INNER JOIN library l ON rm.libraryID = l.libraryID
    INNER JOIN timeslot t ON r.timeslotID = t.timeslotID
    WHERE r.netID = :id AND r.isCanceled = FALSE
    AND (
            r.reservationDate > CURDATE()
         OR (r.reservationDate = CURDATE() AND TIME(t.timeEnd) > CURTIME())
      )
   
    ORDER BY r.reservationDate ASC, t.timeStart ASC
");
$res_stmt->bindParam(":id", $netID);
$res_stmt->execute();
$reservations = $res_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
    <link rel="stylesheet" href="styles.css">

   
</head>
<body>

<?php include "header.php"; ?>

<!-- Profile -->
<div class="wrapper">
    <div class="profile-card">

        <!-- <div class="profile-icon">👤</div> -->
        <div class="profile-icon"><?php include "images/user-icon-profile.svg"; ?> </div>

        <h3>
            <?= htmlspecialchars($user["firstName"] . " " . $user["lastName"]) ?>
        </h3>
        <p><?= htmlspecialchars($user["email"]) ?></p>

        <div class="section-title">My Role</div>
        <p style="text-align:left; margin-top:10px;"><?= htmlspecialchars($user["roles"]) ?></p>

        <div class="section-title">My Reservations</div>

        <?php if (count($reservations) === 0): ?>
            <p style="text-align:left; margin-top:10px;">No upcoming reservations.</p>

        <?php else: ?>
            <?php foreach ($reservations as $res): ?>
                <div class="reservation-box">
                    <div>
                        <strong><?= htmlspecialchars($res["libraryName"]) ?></strong><br>
                        Room <?= htmlspecialchars($res["roomNumber"]) ?><br>
                        <?= htmlspecialchars($res["reservationDate"]) ?>,
                        <?= substr($res["timeStart"],0,5) ?> - <?= substr($res["timeEnd"],0,5) ?>
                    </div>

                    <button class="cancel-btn"
                        onclick="if(confirm('Cancel this reservation?')) 
                                 window.location.href='user_profile.php?cancel=<?= $res['reservationID'] ?>'">
                        Cancel
                    </button>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>
</div>

</body>
</html>
