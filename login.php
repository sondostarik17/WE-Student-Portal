
<?php

session_start();

include "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = htmlspecialchars(trim($_POST['username']));
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ?";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$username]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: index.php");
            exit();
        } else {
            header("Location: student.php");
            exit();
        }

    } else {
        $error = "Invalid username or password!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body {
            background-color: #eaf0f4;
            font-family: Arial, sans-serif;
        }

        .login-card {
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

        .btn-login {
            background-color: #34596f;
            color: white;
            border: none;
            padding: 11px;
            border-radius: 8px;
            font-weight: bold;
        }

        .btn-login:hover {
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

            <div class="login-card">

                <h2 class="text-center mb-4">Login</h2>

                <?php if ($error != ""): ?>

                    <div class="alert alert-danger">
                        <?php echo $error; ?>
                    </div>

                <?php endif; ?>

                <form method="POST">

                    <div class="mb-3">

                        <label class="form-label">Username</label>

                        <input type="text"
                               name="username"
                               class="form-control"
                               placeholder="Enter username"
                               required>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">Password</label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Enter password"
                               required>

                    </div>

                    <button type="submit"
                            class="btn btn-login w-100">

                        Login

                    </button>

                </form>

                <p class="text-center mt-4 mb-0">

                    Don't have an account?

                    <a href="register.php">Register</a>

                </p>

            </div>

        </div>

    </div>

</div>

</body>
</html>
