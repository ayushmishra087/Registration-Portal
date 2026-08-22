<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <style>
        body {
            font-family: Arial;
            text-align: center;
            margin-top: 100px;
        }

        .logout {
            display: inline-block;
            padding: 12px 30px;
            background: #e0aa00;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <h1>Welcome <?php echo $_SESSION['username']; ?></h1>

    <h2>Registration Portal</h2>

    <p>You are successfully logged in.</p>

    <br>

    <a class="logout" href="logout.php">Logout</a>

</body>
</html>