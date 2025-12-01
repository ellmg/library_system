<?php 
date_default_timezone_set("America/New_York");


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<?php
include "db_connect.php";

$loggedIn = isset($_SESSION["netID"]);
$netID = $loggedIn ? $_SESSION["netID"] : null;

$selectedLibrary  = $_GET['libraryID'] ?? '';
$selectedRoomType = $_GET['roomTypeID'] ?? '';
$selectedCapacity = $_GET['capacity'] ?? '';
$selectedFeature  = $_GET['featureID'] ?? '';
$selectedDate     = $_GET['date'] ?? date("Y-m-d");
$selectedRoleID   = $_GET['roleID'] ?? ''; 
$selectedRoleAccess = null; 

$libraries  = $conn->query("SELECT libraryID, libraryName FROM library")->fetchAll(PDO::FETCH_ASSOC);
$roomTypes  = $conn->query("SELECT roomTypeID, typeName FROM roomType")->fetchAll(PDO::FETCH_ASSOC);
$capacities = $conn->query("SELECT DISTINCT capacity FROM room ORDER BY capacity ASC")->fetchAll(PDO::FETCH_ASSOC);
$features   = $conn->query("SELECT featureID, featureName FROM feature")->fetchAll(PDO::FETCH_ASSOC);
$timeslots  = $conn->query("SELECT * FROM timeslot")->fetchAll(PDO::FETCH_ASSOC);
$roles      = $conn->query("SELECT roleID, roleName, roleAccessLevel FROM role ORDER BY roleAccessLevel ASC")->fetchAll(PDO::FETCH_ASSOC);

// Get rooms
$sql = "
    SELECT r.roomID, r.roomNumber, r.libraryID, r.roomTypeID,
           r.capacity, r.floor, r.minAccessLevel,
           l.libraryName, rt.typeName, l.openTime, l.closeTime
    FROM room r
    INNER JOIN library l ON r.libraryID = l.libraryID
    INNER JOIN roomType rt ON r.roomTypeID = rt.roomTypeID
    WHERE r.roomNumber <> 0
";

if ($selectedLibrary !== '')  $sql .= " AND r.libraryID = " . intval($selectedLibrary);
if ($selectedRoomType !== '') $sql .= " AND r.roomTypeID = " . intval($selectedRoomType);
if ($selectedCapacity !== '') $sql .= " AND r.capacity = " . intval($selectedCapacity);

if ($selectedFeature !== '') {
    $sql .= "
        AND r.roomID IN (
            SELECT roomID FROM roomFeatures WHERE featureID = " . intval($selectedFeature) . "
        )
    ";
}

if ($selectedRoleID !== '') {
    $stmt = $conn->prepare("SELECT roleAccessLevel FROM role WHERE roleID = ?");
    $stmt->execute([$selectedRoleID]);
    $selectedRoleAccess = $stmt->fetchColumn();
}
if ($selectedRoleAccess !== null) {
    $sql .= " AND r.minAccessLevel <= " . intval($selectedRoleAccess);
}

$rooms = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);

//See if there is an existing reservation
$resStmt = $conn->prepare("
    SELECT roomID, timeslotID
    FROM reservation
    WHERE reservationDate = ?
      AND isCanceled = 0
");
$resStmt->execute([$selectedDate]);
$reservedList = $resStmt->fetchAll(PDO::FETCH_ASSOC);

$reservedLookup = [];
foreach ($reservedList as $r) {
    $reservedLookup[$r["roomID"]][$r["timeslotID"]] = true;
}
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="styles.css">

    <title>Booking</title>

    <style>
        .page-wrapper {
            display:inline-block;
            width:max-content;   
            min-width:100%;      
        }
          .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #0C3461;
            padding: 15px 30px;

            position: fixed; 
            top: 0;   
            left: 0;         
            width: 100%;     
            z-index: 1000;   
            box-sizing: border-box;       
        }
        select, input[type="date"] { width:90%; padding:8px; margin-top:15px; 
        margin-bottom: 10px;}

    </style>

    <script>
        let selectedRoom = null;
        let selectedTimeslot = null;

        function selectSlot(roomID, tsID, box) {
            //iterate over boxes and deselect 
            document.querySelectorAll(".slot-box").forEach(b => b.classList.remove("selected"));
            //select slot
            box.classList.add("selected");

            //save roomid + timeslotID
            selectedRoom = roomID;
            selectedTimeslot = tsID;

            document.getElementById("reservePanel").style.display = "block";
            document.getElementById("roomID").value = roomID;
            document.getElementById("timeslotID").value = tsID;
        }
    </script>

</head>
<body>

 
<div class="page-wrapper">

<?php include "header.php"; ?>

<div class="page">

    <!-- filter -->
    <div class="filter-panel">
        <form method="GET">
            <label>Library</label>
            <select name="libraryID">
                <option value="">Any</option>
                <?php foreach($libraries as $lib): ?>
                    <option value="<?= $lib['libraryID'] ?>" <?= $selectedLibrary == $lib['libraryID'] ? "selected" : "" ?>>
                        <?= $lib['libraryName'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label style="margin-top:15px;">Room Type</label>
            <select name="roomTypeID">
                <option value="">Any</option>
                <?php foreach($roomTypes as $rt): ?>
                    <option value="<?= $rt['roomTypeID'] ?>" <?= $selectedRoomType == $rt['roomTypeID'] ? "selected" : "" ?>>
                        <?= $rt['typeName'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label style="margin-top:15px;">Capacity</label>
            <select name="capacity">
                <option value="">Any</option>
                <?php foreach($capacities as $cap): ?>
                    <option value="<?= $cap['capacity'] ?>" <?= $selectedCapacity == $cap['capacity'] ? "selected" : "" ?>>
                        <?= $cap['capacity'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label style="margin-top:15px;">Feature</label>
            <select name="featureID">
                <option value="">Any</option>
                <?php foreach($features as $f): ?>
                    <option value="<?= $f['featureID'] ?>" <?= $selectedFeature == $f['featureID'] ? "selected" : "" ?>>
                        <?= $f['featureName'] ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label style="margin-top:15px; ">Role</label>
            <select name="roleID">
                <option value="">Any</option>
                <?php foreach($roles as $role): ?>
                    <option value="<?= $role['roleID'] ?>" <?= $selectedRoleID == $role['roleID'] ? "selected" : "" ?>>
                        <?= htmlspecialchars($role['roleName']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label style="margin-top:15px; ">Date</label>
            <input type="date" name="date" value="<?= $selectedDate ?>">

            <button style="margin-top:20px;width:100%;padding:10px;">Apply</button>
        </form>

        <!-- Login to Reserve/Reserve button -->
        <div id="reservePanel" style="display:none;">
            <?php if (!$loggedIn): ?>
                
                <a href="login.php" class="reserve-btn">Login to Reserve</a>
            <?php else: ?>
                <form method="POST" action="reserve_room.php">
                    <input type="hidden" id="roomID" name="roomID">
                    <input type="hidden" id="timeslotID" name="timeslotID">
                    <input type="hidden" name="reservationDate" value="<?= $selectedDate ?>">
                    <button class="reserve-btn">Reserve Now</button>
                </form>
            <?php endif; ?>
        </div>

    </div>

    <?php
    $now = new DateTime();                 
    $today = new DateTime();
    $selected = new DateTime($selectedDate);
    $diffDays = (int)$today->diff($selected)->format("%r%a"); 

    $bookingAllowed = ($diffDays >= 0 && $diffDays < 7);
    $isToday = ($selected->format("Y-m-d") === $now->format("Y-m-d"));
    ?>

    
    <!-- Grid -->
    <div class="grid-area">

        <div class="date-header">
            <?= date("l, F jS", strtotime($selectedDate)) ?>
        </div>

        <!-- timeslots -->
        <div class="timeslot-row">
            <?php foreach($timeslots as $ts): ?>
                <div class="timeslot-col"> 
                    <?= substr($ts["timeStart"], 0, 5) ?>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Room Rows -->
        <?php foreach($rooms as $room): ?>
            <div class="room-row"> 

                <div class="room-label">
                    <?= $room["libraryName"] ?><br>
                    Room <?= $room["roomNumber"] ?>
                    <div class="sub">
                        Floor <?= $room["floor"] ?> · <?= $room["capacity"] ?> ppl · <?= $room["typeName"] ?>
                    </div>
                </div>

                <?php foreach($timeslots as $ts): ?>
                    <?php 
                    $isReserved = isset($reservedLookup[$room["roomID"]][$ts["timeslotID"]]);

                    $timeslotStart = new DateTime($selectedDate . " " . $ts["timeStart"]);
                    $timeslotEnd   = new DateTime($selectedDate . " " . $ts["timeEnd"]);

                    $libraryOpen  = new DateTime($selectedDate . " " . $room["openTime"]);
                    $libraryClose = new DateTime($selectedDate . " " . $room["closeTime"]);

                    $slotInPastToday = ($isToday && $timeslotEnd < $now);

                    $libraryClosedForSlot = ($timeslotEnd <= $libraryOpen || $timeslotStart >= $libraryClose);
                    ?>

                    <?php if (!$bookingAllowed || $slotInPastToday || $libraryClosedForSlot): ?>
                        <div class="slot-box closed"></div>
                    <?php elseif ($isReserved): ?>
                        <div class="slot-box unavailable"></div>
                    <?php else: ?>
                        <div class="slot-box available"
                            onclick="selectSlot(<?= $room['roomID'] ?>, <?= $ts['timeslotID'] ?>, this)">
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>

            </div>
        <?php endforeach; ?>

       

    </div>

</div> 
</div> 

</body>
</html>
