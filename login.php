<?php
session_start();
$error = isset($_GET['error']) ? $_GET['error'] : "";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Library System - Login</title>
    <link rel="stylesheet" href="styles.css">

    <style>
        input {
            width:94%;
            margin-top: 10px;
            padding: 10px;
            font-size: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            margin-top: 15px;
            width: 100%;
            padding: 10px;
            background: #000;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

    </style>
</head>
<body>

<?php include "header.php"; ?>

<div class="page-wrapper">
    <div class="login-container">
        <h2>LOGIN</h2>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="authenticate.php" method="POST">
            <input type="text" name="netid" placeholder="NetID (ex: yw8988)" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Sign In</button>
        </form>
    </div>
</div>

</body>
</html>
