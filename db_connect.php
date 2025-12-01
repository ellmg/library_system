<?php
if (session_status() === PHP_SESSION_NONE) {
   session_start();
}
 
$servername = "localhost";
$dbname = "librarydb_final";

$username = "notLoggedInUser";
$password = "notloggedinpass";
 
if (isset($_SESSION["accessLevel"])) {
 
   if ($_SESSION["accessLevel"] >= 100) {
       $username = "libadminUser";
       $password = "libadminpass";
   }
   else {
       $username = "loggedInUser";
       $password = "loggedinpass";
   }
}
 
try {
   $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}
catch (PDOException $e) {
  die("Connection failed: " . $e->getMessage());
}
  
?>