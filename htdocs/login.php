<?php
session_start();
require_once __DIR__ . '/db.php';

$message = "";

// Check if login button clicked
if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // ADMIN LOGIN
    if ($username === ADMIN_USER && hash_equals(ADMIN_PASS, $password)) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        header("Location: edashboard.php");
        exit;
    }

    // USER LOGIN
    $conn = db_connect();

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("SELECT user_id, user_name, password FROM euser_details WHERE user_name = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result()->fetch_assoc();


    if ($result) {


        $stored = $result['password'];
        // New accounts are hashed (usign.php); old accounts were saved as plain text.
        $isHashed = password_get_info($stored)['algo'] !== null && password_get_info($stored)['algo'] !== 0;
        $ok = $isHashed ? password_verify($password, $stored) : hash_equals($stored, $password);

        if ($ok) {

            // Upgrade old plain-text passwords to a hash on first successful login
            if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $up = $conn->prepare("UPDATE euser_details SET password = ? WHERE user_id = ?");
                $up->bind_param("si", $newHash, $result['user_id']);
                $up->execute();
            }

            session_regenerate_id(true);
            $_SESSION['user_id'] = $result['user_id'];
            header("Location: u.php");
            exit;

        } else {
            $message = "Password is Incorrect";
        }

    } else {
        $message = "Username Invalid. Please Sign In.";
    }

}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            height: 100vh;
            background-color: #007bff;
            display: flex;
            justify-content: center;
            align-items: center;
        }


        .login-box {
            width: 350px;
            background: #fff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.5);
            text-align: center;
        }


        .login-box h2 {
            margin: 0 0 30px;
            padding: 0;
            color: #333;
            font-size: 28px;
        }


        .login-box input[type="text"],
        .login-box input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin: 10px 0;
            border: none;
            border-bottom: 2px solid #007bff;
            outline: none;
            background: transparent;
            font-size: 16px;
            transition: 0.3s;
        }

        .login-box input[type="text"]:focus,
        .login-box input[type="password"]:focus {
            border-bottom-color: #007bff;
        }


        .login-box button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-box button:hover {
            background: #007bff;
        }

        .message {
            color: red;
            margin-top: 15px;
            font-weight: bold;
            font-size: 14px;
        }

        a {
            margin-top: 12px;
            display: block;
            color: #007bff;
            font-weight: bold;
        }


        @media(max-width: 400px) {
            .login-box {
                width: 90%;
                padding: 30px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="login-box">
        <h2> Login Page </h2>
        User login Id<br>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="login">Login</button><br><br>
            <a href="usign.php">Don't have account , Sign In</a>
            <p>Or</p>
            <a href="uforgot.php">Forgot Password</a>

        </form>
        <?php if ($message)
            echo "<p class='message'>$message</p>"; ?>
    </div>
</body>

</html>