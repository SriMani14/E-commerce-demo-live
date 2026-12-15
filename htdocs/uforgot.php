<?php

require_once __DIR__ . '/db.php';

$conn = db_connect();
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST["ajax"]) && ($_POST['ajax'] === "forgot")) {

    $email = $_POST['email'];
    $user_name = $_POST['user_name'];
    $newpassword = $_POST['newpassword'];

    $stmt = $conn->prepare("SELECT user_name FROM euser_details WHERE user_name = ?");
    $stmt->bind_param("s", $user_name);
    $stmt->execute();
    $count = $stmt->get_result();

    if ($count->num_rows == 0) {

        echo json_encode(["success" => false, "message" => "User name Invalid"]);
        exit;
    }

    $stmt2 = $conn->prepare("SELECT email FROM euser_details WHERE user_name = ? AND email=?");
    $stmt2->bind_param("ss", $user_name, $email);
    $stmt2->execute();
    $count2 = $stmt2->get_result();

    if ($count2->num_rows == 0) {
        echo json_encode(["success" => false, "message" => "Email Invalid"]);
        exit;
    }

    $stmt4 = $conn->prepare("SELECT password FROM euser_details WHERE user_name = ? AND email=?");
    $stmt4->bind_param("ss", $user_name, $email);
    $stmt4->execute();
    $count4 = $stmt4->get_result();


    $pass = $count4->fetch_assoc();
    $ans = $pass['password'];   // stored password

    if ($ans === $newpassword || password_verify($newpassword, $ans)) {
        echo json_encode([
            "success" => false,
            "message" => "This is old password, enter a new password"
        ]);
        exit;
    } else {

        $stmt3 = $conn->prepare("UPDATE  euser_details SET password=? WHERE user_name = ? AND email=?");
        $newHash = password_hash($newpassword, PASSWORD_DEFAULT);
        $stmt3->bind_param("sss", $newHash, $user_name, $email);
        if ($stmt3->execute()) {
            echo json_encode(["success" => true, "message" => "Password Update Successfully"]);
        }
        exit;

    }



}

?>

<head>
    <title>Forgot Password</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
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

    .forgot-box {
        width: 350px;
        background: #fff;
        padding: 40px 30px;
        border-radius: 12px;
        box-shadow: 0 15px 25px rgba(0, 0, 0, 0.5);
        text-align: center;
          margin-left: 500px;
          margin-top: 40px;
    }

    .forgot-box h2 {
        margin-bottom: 25px;
        color: #333;
        font-size: 26px;
    }

    .forgot-box input[type="text"],
    .forgot-box input[type="email"],
    .forgot-box input[type="password"] {
        width: 100%;
        padding: 12px 15px;
        margin: 12px 0;
        border: none;
        border-bottom: 2px solid #007bff;
        outline: none;
        background: transparent;
        font-size: 16px;
        transition: 0.3s;
    }

    .forgot-box input:focus {
        border-bottom-color: #0056b3;
    }

    .forgot-box button,
    .forgot-box input[type="button"] {
        width: 100%;
        padding: 12px;
        background: #007bff;
        border: none;
        border-radius: 6px;
        color: white;
        font-size: 16px;
        cursor: pointer;
        margin-top: 15px;
        transition: 0.3s;
    }

    .forgot-box button:hover,
    .forgot-box input[type="button"]:hover {
        background: #0056b3;
    }

    .message {
        color: red;
        margin-top: 15px;
        font-weight: bold;
        font-size: 14px;
    }

    a {
        margin-top: 15px;
        display: block;
        color: #007bff;
        font-weight: bold;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }

    @media(max-width: 400px) {
        .forgot-box {
            width: 90%;
            padding: 30px 20px;
        }
    }
</style>

    </style>

</head>
<body>
    <div class="forgot-box">
        <h2>Forgot Password</h2>

        <input type="text" placeholder="User Name" id="user">
        <input type="email" placeholder="Email Address" id="email">
        <input type="password" placeholder="New Password" id="password">

        <input type="button" value="Update Password" id="submit">

        <a href="login.php">Back to Login</a>
    </div>
    <script>

        $(document).ready(function () {

            $(document).on("click", "#submit", function () {
                let email = $("#email").val();
                let user_name = $("#user").val();
                let newpassword = $("#password").val();
                console.log(email);
                console.log(user_name);

                $.ajax({
                    type: "POST",
                    url: "",
                    data: { ajax: "forgot", email: email, user_name: user_name, newpassword: newpassword },
                    dataType: "json",
                    success: function (response) {
                        console.log(response.message);
                        if (response.success) {
                            alert(response.message);
                            email = $("#email").val('');
                            user_name = $("#user").val('');
                            newpassword = $("#password").val('');
                            window.location.href="login.php";

                        }
                        else {
                            alert(response.message);
                        }

                    }
                });

            })

        })

    </script>
</body>