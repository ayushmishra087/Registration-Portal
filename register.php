<?php

include "db.php";
include "mail.php";
$message = "";

if (isset($_POST['register'])) {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $token = bin2hex(random_bytes(32));

    $sql = "INSERT INTO users 
            (username, email, password, verification_token)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssss",
        $username,
        $email,
        $hashed_password,
        $token
    );

    if ($stmt->execute()) {

    if (sendVerificationEmail($email, $username, $token)) {

        $message = "Registration successful. Please check your email to verify your account.";

    } else {

        $message = "Registration successful, but verification email could not be sent.";

    }

} else {

    $message = "Registration failed. Username or Email may already exist.";

}
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Create Account</h1>

    <?php echo $message; ?>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Username"
               required>

        <input type="email"
               name="email"
               placeholder="Email"
               required>

        <input type="password"
               name="password"
               placeholder="Password"
               required>

        <button type="submit" name="register">
            REGISTER
        </button>

    </form>

    <p>
        Already have an account?
        <a href="login.php">Login</a>
    </p>

</div>

</body>
</html>