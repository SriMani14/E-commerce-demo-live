<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        #edit_Btn {
            padding: 5px 60px;
            margin-left: 400px;


        }
    </style>

</head>

<body>
    <?php include("unav.php") ?>
    <?php include("uhome0.php") ?>

    <div class="container py-5">
        <h2 class="text-center">Account Details</h2>

        <div class="card shadow-lg mx-auto" style="max-width: 600px;">
            <div class="card-body">
                <form>
                    <?php if ($userdetails): ?>

                        <button type="button" class="btn btn-primary " id="edit_Btn">Edit</button>
                        <input type="hidden" id="user_id" value="<?= $userdetails['user_id'] ?>" readonly>
                        <div class="mb-3">
                            <label class="form-label">User Name</label>
                            <input type="text" class="form-control" id="user_name" value="<?= $userdetails['user_name'] ?>"
                                readonly required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" id="password"
                                value="<?= $userdetails['password'] ?>" readonly required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" value="<?= $userdetails['email'] ?>"
                                readonly required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Card Number</label>
                            <input type="text" class="form-control" id="card_number"
                                value="<?= $userdetails['card_number'] ?>" readonly required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" id="billing_address"
                                value="<?= $userdetails['billing_address'] ?>" readonly required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" class="form-control" id="city" value="<?= $userdetails['city'] ?>"
                                    readonly required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">State</label>
                                <input type="text" class="form-control" id="state" value="<?= $userdetails['state'] ?>"
                                    readonly required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Post Code</label>
                                <input type="text" class="form-control" id="postal_code"
                                    value="<?= $userdetails['postal_code'] ?>" readonly required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Country</label>
                                <input type="text" class="form-control" id="country" value="<?= $userdetails['country'] ?>"
                                    readonly required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="phone" value="<?= $userdetails['phone'] ?>" readonly
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Account Created</label>
                            <p class="form-control-plaintext"><?= $userdetails['created_at'] ?></p>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Last Updated</label>
                            <p class="form-control-plaintext"><?= $userdetails['updated_at'] ?></p>
                        </div>

                        <button type="button" class="btn btn-success w-100" id="save_Btn">Save</button>

                        <?php if ($message): ?>
                            <p class="text-danger mt-3 text-center"><?= $message ?></p>
                        <?php endif; ?>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function () {

            $("#edit_Btn").on("click", function (e) {

                e.preventDefault()
                $("input").prop("readonly", false);
                $("#edit_Btn").hide();


            });

            $("#save_Btn").on("click", function (e) {
                e.preventDefault()
                let valid = true;
                $("input").each(function () {
                    if (!$(this).val()) {
                        valid = false;
                        $(this).focus();
                        alert("Please fill all required fields"); jmhg
                        return false;
                    }
                });

                if (!valid) return;

                let user_id = $("#user_id").val();
                let user_name = $("#user_name").val();
                let password = $("#password").val();
                let email = $("#email").val();
                let card_number = $("#card_number").val();
                let billing_address = $("#billing_address").val();
                let city = $("#city").val();
                let state = $("#state").val();
                let postal_code = $("#postal_code").val();
                let country = $("#country").val();
                let phone = $("#phone").val();
                $.ajax({
                    type: "POST",
                    url: "uhome0.php",
                    data: {
                        ajax: "updateud",
                        user_id: user_id,
                        user_name: user_name,
                        password: password,
                        email: email,
                        card_number: card_number,
                        billing_address: billing_address,
                        city: city,
                        state: state,
                        postal_code: postal_code,
                        country: country,
                        phone: phone
                    },
                    dataType: "json",
                    success: function (response) {
                        alert("Update Successfully");

                        $("input").prop("readonly", true);

                        window.location.reload();


                    },
                    error: function (xhr, status, error) {
                        alert("Update failed: " + error);
                    }

                });
            })

        })
    </script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>