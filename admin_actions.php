<?php
session_start();
include "db_connect.php"; 


$isAdmin = (isset($_SESSION["accessLevel"]) && $_SESSION["accessLevel"] >= 100);

if (!$isAdmin) {
    $_SESSION['error_message'] = "You do not have sufficient privileges.";
    header("Location: homepage.php");
    exit();
}

// Try to Delete 
function handleDeleteAction($conn, $entity, $id) {
    $conn->beginTransaction();
    $message = '';

    try {
        switch ($entity) {
            case 'user':
                $conn->prepare("DELETE FROM userRole WHERE netID = ?")->execute([$id]);
                $conn->prepare("DELETE FROM reservation WHERE netID = ?")->execute([$id]);
                $conn->prepare("DELETE FROM library_user WHERE netID = ?")->execute([$id]);
                $message = "Delete successful.";
                break;
            
            case 'room':
                $conn->prepare("DELETE FROM reservation WHERE roomID = ?")->execute([$id]);
                $conn->prepare("DELETE FROM roomFeatures WHERE roomID = ?")->execute([$id]);
                $conn->prepare("DELETE FROM room WHERE roomID = ?")->execute([$id]);
                $message = "Delete successful.";
                break;
            
            default:
                throw new Exception("Invalid.");
        }

        $conn->commit();
        $_SESSION['success_message'] = $message;

    } catch (Exception $e) {
        $conn->rollBack();
        $_SESSION['error_message'] = "Deletion Failed: " . $e->getMessage();
    }
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    
    //  Update Lib Hours 
    if (isset($_POST['action']) && $_POST['action'] === 'update_library_hours') {
        $libID = $_POST['libraryID'] ?? null;
        $openTime = $_POST['openTime'] ?? null;
        $closeTime = $_POST['closeTime'] ?? null;
        $libraryName = ''; //added
        

        if (!$libID || !$openTime || !$closeTime) {
            $_SESSION['error_message'] = "Missing data.";
        } else {
            try {
                
                $stmt = $conn->prepare("UPDATE library SET openTime = ?, closeTime = ? WHERE libraryID = ?");
                $stmt->execute([$openTime, $closeTime, (int)$libID]);
                
                if ($stmt->rowCount() > 0) {
                    $_SESSION['success_message'] = "Hours updated successfully.";
                } else {
                    $_SESSION['error_message'] = "Hours were not changed";
                }
            } catch (PDOException $e) {
                $_SESSION['error_message'] = "Update Failed: " . $e->getMessage();
            }
        }
    } 
    
    // Delete
    elseif (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $entity = $_POST['entity'] ?? null;
        $id = $_POST['id'] ?? null;
        $netID = $_POST['netID'] ?? null; 

        $targetId = ($entity === 'user') ? $netID : (int)$id;

        if ($entity && $targetId) {
            handleDeleteAction($conn, $entity, $targetId);
        } else {
            $_SESSION['error_message'] = "Invalid deletion request parameters.";
        }
    }
    else {
        $_SESSION['error_message'] = "Invalid administrative action received.";
    }

    header("Location: admin_dashboard.php");
    exit();

} else {
    $_SESSION['error_message'] = "Invalid access to admin actions.";
    header("Location: admin_dashboard.php");
    exit();
}
?>