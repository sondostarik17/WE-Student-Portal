<?php

session_start();

include "auth_check.php";

if ($_SESSION['role'] != 'admin') {

    header("Location: student.php");
    exit();

}

?>
