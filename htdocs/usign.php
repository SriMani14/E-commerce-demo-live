<?php
require_once __DIR__ . '/db.php';
$conn = db_connect();

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['ajax']) && $_POST['ajax'] === "usign") {

    $username = trim($_POST['username'] ?? "");
    $password = trim($_POST['password'] ?? "");
    $email = trim($_POST['email'] ?? "");
    $card_number = $_POST['card_number'] ?? "";
    $billing_address = $_POST['billing_address'] ?? "";
    $city = $_POST['city'] ?? "";
    $state = $_POST['state'] ?? "";
    $postal_code = $_POST['postal_code'] ?? "";
    $country = $_POST['country'] ?? "";
    $phone = $_POST['phone'] ?? "";

    if (empty($username) || empty($password) || empty($email)) {
        echo json_encode(["message" => "Username, Email, and Password are required!"]);
        exit;
    }

    $checkUser = $conn->prepare("SELECT user_id FROM euser_details WHERE user_name = ?");
    $checkUser->bind_param("s", $username);
    $checkUser->execute();
    $userExists = $checkUser->get_result()->fetch_assoc();

    if ($userExists) {
        echo json_encode(["message" => "Username already exists!"]);
        exit;
    }

    $checkEmail = $conn->prepare("SELECT user_id FROM euser_details WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $emailExists = $checkEmail->get_result()->fetch_assoc();

    if ($emailExists) {
        echo json_encode(["message" => "Email already exists!"]);
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        INSERT INTO euser_details 
        (user_name, password, email, card_number, billing_address, city, state, postal_code, country, phone)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "ssssssssss",
        $username,
        $hashed_password,
        $email,
        $card_number,
        $billing_address,
        $city,
        $state,
        $postal_code,
        $country,
        $phone
    );

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
        exit();
    } else {
        echo json_encode(["message" => "Error: Could not register user."]);
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Sign Up</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            height: 100vh;
            background-color: #007bff;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .signup-box {
            width: 480px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 15px 25px rgba(0, 0, 0, 0.5);
            text-align: center;
        }

        .signup-box h2 {
            margin-bottom: 20px;
            color: #333;
        }
form {
    display: flex;
    flex-wrap: wrap;
    gap: 15px; /* space between rows and columns */
}

.form-group {
    flex: 0 0 calc(50% - 7.5px); /* two per row with gap */
}


        .form-group input {
            padding: 12px;
            border: none;
            border-bottom: 2px solid #007bff;
            background: transparent;
            outline: none;
            font-size: 15px;
            width: 90%;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background: #0056b3;
        }

        .message {
            color: red;
            margin-top: 10px;
            display: block;
        }

        .login-link {
            margin-top: 12px;
            display: block;
            color: #007bff;
            font-weight: bold;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="signup-box">
        <h2>Create New Account</h2>
        <form id="signup-form">
            <div class="form-group"><input type="text" name="username" placeholder="Username"></div>
            <div class="form-group"><input type="password" name="password" placeholder="Password"></div>
            <div class="form-group"><input type="email" name="email" placeholder="Email" ></div>
            <div class="form-group"><input type="text" name="card_number" placeholder="Card Number"></div>
            <div class="form-group"><input type="text" name="billing_address" placeholder="Billing Address"></div>
            <div class="form-group"><input type="text" name="city" placeholder="City"></div>
            <div class="form-group"><input type="text" name="state" placeholder="State"></div>
            <div class="form-group"><input type="text" name="postal_code" placeholder="Postal Code"></div>
            <div class="form-group"><input type="text" name="country" placeholder="Country"></div>
            <div class="form-group"><input type="text" name="phone" placeholder="Phone Number"></div>
            <button type="submit">Sign Up</button>
        </form>
        <span class="message"></span>
        <a href="login.php" class="login-link">Already have an account? Login</a>
    </div>

    <script>
        $(document).ready(function () {
            $("#signup-form").on("submit", function (e) {
                e.preventDefault();
                let username = $("input[name='username']").val().trim();
                let password = $("input[name='password']").val().trim();
                let email = $("input[name='email']").val().trim();

                if (!username || !password || !email) {
                    alert("Username, Email, and Password are required!");
                    return;
                }

                let formData = new FormData(this);
                formData.append("ajax", "usign");

                $.ajax({
                    type: "POST",
                    url: "",
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: "json",
                    success: function (response) {
                        if (response.success) {
                            alert("Signup successful!");
                            window.location.href = "login.php";
                        } else {
                            $(".message").text(response.message);
                        }
                    },
                    error: function () {
                        $(".message").text("An error occurred. Please try again.");
                    }
                });
            });
        });
    </script>
</body>
</html>
