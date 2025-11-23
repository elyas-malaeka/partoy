<?php require_once '../config/config.php'; 
?>


<!DOCTYPE html>
<html lang="IR-FA"  dir="rtl" itemtype="http://schema.org/WebPage">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>صفحه ورود ادمین</title>
    <link href="../assets/Media/logo/logo.png" rel="shortcut icon">
    <link rel="stylesheet" href="../assets/css/Style.css">
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="../assets/svg/nucleo-icons.css" rel="stylesheet" />
   <link href="../assets/svg/nucleo-svg.css" rel="stylesheet" />
  <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body class="bg-gray-200">
<?php
if(isset($_SESSION['admin-login'])) {
    ?>
    <script>
    Swal.fire({
        title: "خطا",
        text: "شما وارد حساب کاربری خود شده اید.",
        icon: "warning",
        confirmButtonText: "رفتن به داشبود",
    });
    </script>
    <?php
header("Refresh: 2; url=index.php");
exit();
} else {
    
}
?>
<div class="page-header min-vh-100" style="background-image: url('https://images.unsplash.com/photo-1627850991511-fd5640f0b472?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=1951&q=80');" loading="lazy">
<div class="container my-auto">
<div class="row">
<div class="col-lg-4 col-md-7 mx-auto">
<div class="card z-index-0 my-auto">
<div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
<div class="bg-gradient-success shadow-success border-radius-lg py-3 text-center">
<h4 class="text-white mb-0 mt-1" style="font-family: estedad;">ورود به بخش مدیریت</h4>
</div>
</div>
<div class="card-body">
<form role="form" method="POST" action="#">
<div class="input-group input-group-static mb-3">
<input type="username" class="form-control" placeholder="نام کاربری خود را وارد کنید" name="username">
</div>
<div class="input-group input-group-static mb-3">
<input type="password" class="form-control" placeholder="گذرواژه خود را وارد کنید" name="password">
</div>
<div class="text-center">
<input type="submit" class="btn bg-gradient-dark btn-lg w-100 my-4 mb-2" value="وارد شوید" name="login">
</div>
</form>
<?php
  if(isset($_POST['login'])){
    $username=$_POST['username'];
    $password=md5($_POST['password']);
    $logincheck= mysqli_query($db,"SELECT * FROM users WHERE  password='$password'  AND status='active' AND username='$username' and role='admin'");
  if(mysqli_num_rows($logincheck)>0){
    ?>
    <script>
Swal.fire({
  title: "عملیات موفق بود",
  text: "با موفقیت وارد شدید",
  icon: "success",
  confirmButtonText: "متوجه شدم",
});
</script>
    <?php
    header("Refresh: 2; url=index.php");
    $_SESSION['admin-login'] = $username;
  }else{
    ?>
    <script>
Swal.fire({
  title: "خطا",
  text: "نام کاربری یا گذرواژه اشتباه است",
  icon: "error",
  confirmButtonText: "متوجه شدم",
});
</script>
<?php
  }
  }
?>
</div>
</div>
</div>
</div>
</div>
</div>

</body>
</html>