<?php

session_start();

include "db.php";

$message = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            if ($user['is_verified'] == 1) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                if (isset($_POST['remember'])) {

                    setcookie(
                        "username",
                        $username,
                        time() + (86400 * 30),
                        "/"
                    );
                }

                header("Location: dashboard.php");
                exit();

            } else {

                $message = "Please verify your email first.";

            }

        } else {

            $message = "Wrong password.";

        }

    } else {

        $message = "User not found.";

    }
}

?>

<!DOCTYPE html>
<html>
<head>

    <title>Login</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<div class="login-box">

    <div class="top-icon">
        👤
    </div>

    <h1>FORM LOGIN</h1>

    <?php if ($message != "") { ?>

        <p class="message">
            <?php echo $message; ?>
        </p>

    <?php } ?>

    <form method="POST">

        <label>User Name</label>

        <div class="input-box">

            <span>👤</span>

            <input type="text"
                   name="username"
                   placeholder="Enter Username"
                   required>

        </div>


        <label>Password</label>

        <div class="input-box">

            <span>🔒</span>

            <input type="password"
                   name="password"
                   placeholder="Enter Password"
                   required>

        </div>


        <div class="options">

            <label>
                <input type="checkbox" name="remember">
                Remember me
            </label>

            <a href="#">
                Forgot Password?
            </a>

        </div>


        <button type="submit" name="login">
            LOGIN
        </button>

    </form>


    <p class="or">
        Or login with
    </p>


    <div class="social">

        <button>f</button>

        <button>𝕏</button>

        <button>G+</button>

    </div>


    <p>
        Don't have an account?
        <a href="register.php">Create Account</a>
    </p>

</div>

</body>
</html>