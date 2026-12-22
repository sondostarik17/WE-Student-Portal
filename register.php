<?php

include "config.php";

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = htmlspecialchars(trim($_POST['username']));
    $passwordInput = $_POST['password'];

    if (empty($username) || empty($passwordInput)) {

        $msg = '<div class="alert alert-danger">
                Please fill in all fields!
                </div>';

    } else {

        $password = password_hash($passwordInput, PASSWORD_DEFAULT);

        $role = "student";

        try {

            $sql = "INSERT INTO users (username, password, role)
                    VALUES (?, ?, ?)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                $username,
                $password,
                $role
            ]);

            $msg = '<div class="alert alert-success">
                    Registration successful!
                    <a href="login.php">Login here</a>
                    </div>';

        } catch (PDOException $e) {

            if ($e->getCode() == 23000) {

                $msg = '<div class="alert alert-danger">
                        Username already exists!
                        </div>';

            } else {

                $msg = '<div class="alert alert-danger">
                        Registration failed!
                        </div>';

            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Register - Student Portal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body {
            background-color: #eaf0f4;
            font-family: Arial, sans-serif;
        }

        .register-card {
            background-color: #ffffff;
            border: none;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h2 {
            color: #263f50;
            font-weight: bold;
        }

        .form-label {
            color: #34495e;
            font-weight: 600;
        }

        .form-control {
            border: 1px solid #ccd6df;
            border-radius: 8px;
            padding: 11px;
        }

        .form-control:focus {
            border-color: #527b91;
            box-shadow: 0 0 5px rgba(82,123,145,0.2);
        }

        .btn-register {
            background-color: #34596f;
            color: white;
            border: none;
            padding: 11px;
            border-radius: 8px;
            font-weight: bold;
        }

        .btn-register:hover {
            background-color: #263f50;
            color: white;
        }

        a {
            color: #34596f;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

    </style>

</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-5 col-lg-4">

            <div class="register-card">

                <h2 class="text-center mb-4">
                    Create Account
                </h2>

                <?php echo $msg; ?>

                <form method="POST">

                    <div class="mb-3">

                        <label class="form-label">
                            Username
                        </label>

                        <input type="text"
                               name="username"
                               class="form-control"
                               maxlength="50"
                               placeholder="Enter username"
                               required>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Password
                        </label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Enter password"
                               required>

                    </div>

                    <button type="submit"
                            class="btn btn-register w-100">

                        Register

                    </button>

                </form>

                <p class="text-center mt-4 mb-0">

                    Already have an account?

                    <a href="login.php">Login</a>

                </p>

            </div>

        </div>

    </div>

</div>

</body>
</html>
