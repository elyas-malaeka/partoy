<?php require_once 'config/config.php'; ?>
<!doctype html>
<html lang="FA_IR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> وارد حساب کاربری خود شوید  - پرتوی اندیشه</title>
    <link href="assets/Media/logo/logo.png" rel="shortcut icon">
    <link rel="stylesheet" href="assets/css/Style.css">
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="assets/svg/nucleo-icons.css" rel="stylesheet" />
   <link href="assets/svg/nucleo-svg.css" rel="stylesheet" />
  <link id="pagestyle" href="assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<?php
if(isset($_SESSION['user-login'])) {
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
header("Refresh: 2; url=user.php");
exit();
} else {
    
}
?>
  <main class="main-content  mt-0">
    <section>
      <div class="page-header min-vh-100">
        <div class="container">
          <div class="row">
            <div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column mx-lg-0 mx-auto" >
              <div class="card card-plain">
                <div class="card-header pb-0 text-start" style="direction: rtl;">
                  <h4 class="font-weight-bolder" style="direction: rtl; text-align: right;">به حساب کاربری خود وارد شوید.</h4>
                  <p class="mb-0" style="direction: rtl; text-align: right;">برای ورود ایمیل و گذرواژه خود را وارد کنید</p>
                </div>
                <div class="card-body">
                  <form role="form" action="#" method="POST">
                    <div class="mb-3">
                      <input type="text" class="form-control form-control-lg" placeholder="ایمیل یا نام کاربری خود را وارد کنید" aria-label="username_email" name="username_email"style="direction: rtl;">
                    </div>
                    <div class="mb-3">
                      <input type="password" class="form-control form-control-lg" placeholder="گذرواژه خود را وارد کنید" aria-label="Password"  name="Password" style="direction: rtl;">
                    </div>
                    
                    <div class="form-check form-switch" style="float: right;">
                      <label class="form-check-label" for="rememberMe"  style="margin-right: 50px;">مرا به خاطر بسپار</label>

                      <input class="form-check-input" type="checkbox" id="rememberMe">
                    </div>
                    <div class="text-center">
                      <input type="submit" class="btn btn-lg btn-primary btn-lg w-100 mt-4 mb-0" style="direction: rtl;" value="وارد شوید" name="signin">
                    </div>
                  </form>
                </div>
                <div class="card-footer text-center pt-0 px-lg-2 px-1" style="direction: rtl;">
                  <p class="mb-4 text-sm mx-auto">
                    حساب کاربری ندارید؟
                    <a href="sign-up.php" class="text-primary text-gradient font-weight-bold">حساب کاربری ایجاد کنید</a>
                  </p>
                </div>
              </div>
            </div>
            <div class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 end-0 text-center justify-content-center flex-column" >
              <div class="position-relative bg-gradient-dark h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center overflow-hidden" style="background-image: url('assets/Media/photo/2022.jpeg');
          background-size: cover;">
                <span class="mask bg-gradient-primary opacity-6"></span>
                <h4 class="mt-5 text-white font-weight-bolder position-relative" style="font-family: Maneli;">پرتوی اندیشه راهی بر تحقق آرمانشهر</h4>
                <p class="text-white position-relative">ملّتی که تاریخ خود را نداند، محکوم به تکرار آن خواهد بود، و تنها راه شناخت تاریخ، پژوهش و مطالعه است.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
  <?php
  if(isset($_POST['signin'])){
    $username_email=$_POST['username_email'];
    $password=md5($_POST['Password']);
    $signincheck = mysqli_query($db, "SELECT * FROM users WHERE (password='$password' AND role='user' AND status='active' AND (username='$username_email' OR email='$username_email'))");
if (mysqli_num_rows($signincheck) > 0) {
  $_SESSION['user-login'] = $username_email;
  

    ?>
    <script>
Swal.fire({
  title: "عملیات موفق بود",
  text: "با موفقیت وارد شدید",
  icon: "success",
  confirmButtonText: "متوجه شدم",
});
setTimeout(function() {
    window.location.href = "index.php";
}, 2000);

</script>
    <?php
       exit();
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
  <script src="assets/jquery/jquery-1.10.2.js" type="text/javascript"></script>
	<script src="assets/js/jquery-ui-1.10.4.custom.min.js" type="text/javascript"></script>
	<script src="assets/bootstrap3/js/bootstrap.js" type="text/javascript"></script>
	<script src="assets/js/gsdk-checkbox.js"></script>
	<script src="assets/js/gsdk-radio.js"></script>
	<script src="assets/js/gsdk-bootstrapswitch.js"></script>
	<script src="assets/js/get-shit-done.js"></script>
    <script src="assets/js/custom.js"></script>
</body>
</html>