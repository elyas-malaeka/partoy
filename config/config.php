<?php
$host = "localhost";
$db_name = "negar";
$user = "root";
$password = "";
$db = mysqli_connect($host,$user,$password,$db_name);
    if (!$db) {
        echo "به دلیل خطای " . $mysqli->connect_error . " به دیتابیس وصل نشدی ";
    }
    ini_set('display_errors',1);
    error_reporting(E_ALL);
    session_start();
    
?>
