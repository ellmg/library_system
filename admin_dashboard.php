<?php
session_start();
include "db_connect.php";


$isAdmin = (isset($_SESSION["accessLevel"]) && $_SESSION["accessLevel"] >= 100);

if (!$isAdmin) {
    header("Location: homepage.php");
    exit();
}


function fetchData($conn, $sql, $params = []) {
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


$users = fetchData($conn, "
    SELECT netID, firstName, lastName, email
    FROM library_user
");

$userRoles = fetchData($conn, "
    SELECT ur.netID, r.roleName
    FROM userRole ur
    INNER JOIN role r ON ur.roleID = r.roleID
");

$rolesByUser = [];
foreach ($userRoles as $row) {
    $rolesByUser[$row['netID']][] = $row['roleName'];
}

foreach ($users as &$u) {
    $id = $u['netID'];
    $u['roles'] = isset($rolesByUser[$id])
        ? implode(", ", $rolesByUser[$id])
        : "None";
}
unset($u);

//get start date/end date for roles
$roleAssignments = fetchData($conn, "
    SELECT u.netID, r.roleName, ur.startDate, ur.endDate
    FROM userRole ur
    INNER JOIN library_user u ON ur.netID = u.netID
    INNER JOIN role r ON ur.roleID = r.roleID
    ORDER BY u.netID, ur.startDate DESC
");

$libraries = fetchData($conn, "SELECT * FROM library");
$roomTypes = fetchData($conn, "SELECT * FROM roomType");
$features = fetchData($conn, "SELECT * FROM feature");
$roles = fetchData($conn, "SELECT * FROM role ORDER BY roleAccessLevel ASC");

$rooms = fetchData($conn, "
    SELECT rm.roomID, rm.roomNumber, rm.floor, rm.capacity, rm.minAccessLevel,
           l.libraryName, rt.typeName AS roomType
    FROM room rm
    INNER JOIN library l ON rm.libraryID = l.libraryID
    INNER JOIN roomType rt ON rm.roomTypeID = rt.roomTypeID
    ORDER BY rm.roomID ASC
");

?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styles.css">

    <style>
        .container {
            width: 95%;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
        }
        h1 { text-align: center; color: #5fa8f5; margin-bottom: 30px; }
        h2 { border-bottom: 2px solid #ccc; padding-bottom: 5px; margin-top: 40px; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 14px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f4f4f4;
            color: #333;
        }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
       
    </style>
</head>
<body>

<?php include "header.php"; ?>

<div class="container">
    <h1>Admin Dashboard</h1>

    <?php 

    // success/error messages (in admin_actions)
    if (isset($_SESSION['success_message'])): ?>
        <div class="message-box success"><?= htmlspecialchars($_SESSION['success_message']); ?></div>
        <?php unset($_SESSION['success_message']); 
    endif;
    
    if (isset($_SESSION['error_message'])): ?>
        <div class="message-box error"><?= htmlspecialchars($_SESSION['error_message']); ?></div>
        <?php unset($_SESSION['error_message']); 
    endif;
    ?>

<h2>Users</h2>
    <table>
        <thead>
            <tr>
                <th>NetID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Roles</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= htmlspecialchars($user['netID']) ?></td>
                    <td><?= htmlspecialchars($user['firstName']) ?></td>
                    <td><?= htmlspecialchars($user['lastName']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><?= htmlspecialchars($user['roles'] ?: 'No Role') ?></td>
                    <td>
                        <form method="POST" action="admin_actions.php" class="delete-form"
                           onsubmit="return confirm('Are you sure you want to delete user <?= htmlspecialchars($user['netID']) ?>?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="entity" value="user">
                            <input type="hidden" name="netID" value="<?= htmlspecialchars($user['netID']) ?>">
                            <button type="submit" class="action-btn">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>User Roles</h2>
    <table>
        <thead>
            <tr>
                <th>NetID</th>
                <th>Role Name</th>
                <th>Start Date</th>
                <th>End Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($roleAssignments)): ?>
                <tr><td colspan="4">None</td></tr>
            <?php else: ?>
                <?php foreach ($roleAssignments as $assignment): ?>
                    <tr>
                        <td><?= htmlspecialchars($assignment['netID']) ?></td>
                        <td><?= htmlspecialchars($assignment['roleName']) ?></td>
                        <td><?= htmlspecialchars($assignment['startDate']) ?></td>
                        <td><?= htmlspecialchars($assignment['endDate'] ?: 'Present') ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    
    
    <h2>Libraries</h2>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Open Time</th>
                <th>Close Time</th>
                <th>Address</th>
                <th>Phone</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($libraries as $lib): ?>
                <tr>
                    <form method="POST" action="admin_actions.php" class="delete-form">
                        <input type="hidden" name="action" value="update_library_hours">
                        <input type="hidden" name="libraryID" value="<?= htmlspecialchars($lib['libraryID']) ?>">

                        <td><?= htmlspecialchars($lib['libraryName']) ?></td>

                        <td>
                            <input type="time" name="openTime" value="<?= substr($lib['openTime'], 0, 5) ?>" required style="width: 80px;">
                        </td>
                        <td>
                            <input type="time" name="closeTime" value="<?= substr($lib['closeTime'], 0, 5) ?>" required style="width: 80px;">
                        </td>

                        <td><?= htmlspecialchars($lib['address']) ?></td>
                        <td><?= htmlspecialchars($lib['phoneNumber']) ?></td>

                        <td>
                            <button type="submit" class="action-btn update-btn" 
                               onclick="return confirm('Confirm update of <?= htmlspecialchars($lib['libraryName']) ?> hours?');">
                               Update
                            </button>
                        </td>
                    </form>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Roles</h2>
    <table>
        <thead>
            <tr>
                <th>Role Name</th>
                <th>Access Level</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($roles as $role): ?>
                <tr>
                    <td><?= htmlspecialchars($role['roleName']) ?></td>
                    <td><?= htmlspecialchars($role['roleAccessLevel']) ?></td>
                    
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>


    <h2>Rooms</h2>
    <table>
        <thead>
            <tr>
                <th>Library</th>
                <th>Number</th>
                <th>Type</th>
                <th>Capacity</th>
                <th>Min Access Level</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rooms as $room): ?>
                <tr>
                    <td><?= htmlspecialchars($room['libraryName']) ?></td>
                    <td><?= htmlspecialchars($room['roomNumber']) ?></td>
                    <td><?= htmlspecialchars($room['roomType']) ?></td>
                    <td><?= htmlspecialchars($room['capacity']) ?></td>
                    <td><?= htmlspecialchars($room['minAccessLevel']) ?></td>
                    <td>
                        <form method="POST" action="admin_actions.php" class="delete-form"
                           onsubmit="return confirm('Are you sure you want to delete this room?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="entity" value="room">
                            <input type="hidden" name="id" value="<?= htmlspecialchars($room['roomID']) ?>">
                            <button type="submit" class="action-btn">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="display:flex; gap: 30px;">
        <div style="flex:1;">
            <h2>Room Types</h2>
            <table> 
                <thead>
                    <tr>
                        <th>Type Name</th>
                       
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($roomTypes as $type): ?>
                        <tr>
                            <td><?= htmlspecialchars($type['typeName']) ?></td>
                           
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div style="flex:1;">
            <h2>Features</h2>
            <table>
                <thead>
                    <tr>
                        <th>Feature Name</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($features as $feature): ?>
                        <tr>
                            <td><?= htmlspecialchars($feature['featureName']) ?></td>
                            
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    
</div>
</body>
</html>