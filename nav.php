<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<style>

    .custom-navbar {
        background-color: #263f50;
        padding: 14px 0;
        margin-bottom: 25px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.12);
    }

    .custom-navbar .navbar-brand {
        color: #ffffff;
        font-size: 21px;
        font-weight: bold;
    }

    .custom-navbar .navbar-brand:hover {
        color: #d5e3eb;
    }

    .custom-navbar .navbar-text {
        color: #eaf0f4;
        margin-right: 20px;
    }

    .custom-navbar .nav-link {
        color: #ffffff;
        border-radius: 6px;
        padding: 8px 15px;
        transition: 0.3s;
    }

    .custom-navbar .nav-link:hover {
        background-color: #527b91;
        color: white;
    }

</style>

<nav class="navbar navbar-expand-lg custom-navbar">

    <div class="container">

        <a class="navbar-brand" href="index.php">
            WE Student Portal
        </a>

        <div class="navbar-nav ms-auto align-items-center">

            <?php if (isset($_SESSION['user_id'])): ?>

                <span class="navbar-text">
                    Hi,
                    <?php echo htmlspecialchars($_SESSION['username']); ?>
                </span>

                <a class="nav-link" href="logout.php">
                    Logout
                </a>

            <?php else: ?>

                <a class="nav-link" href="login.php">
                    Login
                </a>

            <?php endif; ?>

        </div>

    </div>

</nav>
