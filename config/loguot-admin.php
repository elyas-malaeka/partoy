<?php require_once 'config.php'; ?>
<?php session_start();
    if(isset($_SESSION['admin-login'])){
        unset($_SESSION['admin-login']);
        header("location:../admin/login.php");
    }
    ?>