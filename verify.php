<?php

include "db.php";

if (!isset($_GET['token']) || empty($_GET['token'])) {
    die("Invalid verification link.");
}

$token = $_GET['token'];

$sql = "SELECT id, username, is_verified 
        FROM users 
        WHERE verification_token = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $token);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Invalid or expired verification link.");
}

$user = $result->fetch_assoc();

if ($user['is_verified'] == 1) {
    die("Your email is already verified. You can login.");
}

$update = "UPDATE users 
           SET is_verified = 1, verification_token = NULL 
           WHERE id = ?";

$stmt2 = $conn->prepare($update);
$stmt2->bind_param("i", $user['id']);

if ($stmt2->execute()) {
    echo "<h2>Email Verified Successfully!</h2>";
    echo "<p>Your account has been verified.</p>";
    echo "<p><a href='login.php'>Click here to Login</a></p>";
} else {
    echo "Verification failed. Please try again.";
}

?>