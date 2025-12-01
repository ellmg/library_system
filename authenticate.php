<?php
session_start();
include "db_connect.php";

if (!isset($_POST["netid"]) || !isset($_POST["password"])) {
    header("Location: login.php?error=Missing credentials");
    exit();
}

$netid = trim($_POST["netid"]);
$password = trim($_POST["password"]);

// get user (netID OR email)
$sql = "SELECT * FROM library_user 
        WHERE netID = :id OR email = :id";

$stmt = $conn->prepare($sql);
$stmt->bindParam(":id", $netid);
$stmt->execute();

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {

    if (password_verify($password, $user["user_password"])) {

        //get a users max access level (active role) and store it (for checking if 
         // user has admin privileges  
        $role_stmt = $conn->prepare("
            SELECT MAX(r.roleAccessLevel) AS maxAccess
            FROM userRole ur
            INNER JOIN role r ON ur.roleID = r.roleID
            WHERE ur.netID = :netID 
              AND (ur.endDate IS NULL OR ur.endDate >= CURDATE())
                AND startDate <= CURDATE()
        ");
        $role_stmt->bindParam(":netID", $user["netID"]);
        $role_stmt->execute();
        $access_data = $role_stmt->fetch(PDO::FETCH_ASSOC);
        $maxAccess = $access_data['maxAccess'] ?? 0;

        // session info
        $_SESSION["netID"]     = $user["netID"];
        $_SESSION["firstName"] = $user["firstName"];
        $_SESSION["lastName"]  = $user["lastName"];
        $_SESSION["email"]     = $user["email"];
        $_SESSION["role"]      = $user["role"] ?? null;
        $_SESSION["accessLevel"] = $maxAccess;

        header("Location: homepage.php");
        exit();
    }
}

header("Location: login.php?error=Incorrect username or password");
exit();
?>