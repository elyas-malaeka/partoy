<?php require_once 'config.php'; ?>
<?php session_start();
    if(isset($_SESSION['user-login'])){
        unset($_SESSION['user-login']);
        header("location:../index.php");
    }
    ?>