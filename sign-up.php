<?php require_once 'config/config.php';?>
<html lang="FA_IR" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> ثبت نام  - پرتوی اندیشه</title>
    <link href="assets/Media/logo/logo.png" rel="shortcut icon">
    <link rel="stylesheet" href="assets/css/Style.css">
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="assets/svg/nucleo-icons.css" rel="stylesheet" />
   <link href="assets/svg/nucleo-svg.css" rel="stylesheet" />
  <link id="pagestyle" href="assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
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
    <div class="page-header align-items-start min-vh-50 pt-5 pb-11 m-3 border-radius-lg" style="background-image: url('assets/Media/photo-bg/azin.jpg') ">
      <span class="mask bg-gradient-dark opacity-6"></span>
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-5 text-center mx-auto">
            <h1 class="text-white mb-2 mt-5"> خوش آمدید!</h1><br>
            <p class="text-lead text-white"style="font-family: Maneli;">پرتوی اندیشه راهی بر تحقق آرمانشهر</p>
            <p class="text-lead text-white">حساب کاربری در پرتوی اندیشه ایجاد کنید. </p>
          </div>
        </div>
      </div>
    </div>
    <div class="container">
      <div class="row mt-lg-n10 mt-md-n11 mt-n10 justify-content-center">
        <div class="col-xl-4 col-lg-5 col-md-7 mx-auto">
          <div class="card z-index-0">
            <div class="card-header text-center pt-4">
              <h5>ثبت نام با </h5>
            </div>
            <div class="row px-xl-5 px-sm-4 px-3">
              <div class="col-3 ms-auto px-1">
                <a class="btn btn-outline-light w-100" href="javascript:;">
                <svg aria-hidden="true" class="octicon octicon-mark-github" height="32" version="1.1" viewBox="0 0 16 16" width="24"><path fill-rule="evenodd" d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.013 8.013 0 0 0 16 8c0-4.42-3.58-8-8-8z"></path>
</svg>
                </a>
              </div>
              <div class="col-3 px-1">
                <a class="btn btn-outline-light w-100" href="javascript:;">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="32" fill="currentColor" class="bi bi-twitter-x" viewBox="0 0 16 16"version="1.1">
  <path d="M12.6.75h2.454l-5.36 6.142L16 15.25h-4.937l-3.867-5.07-4.425 5.07H.316l5.733-6.57L0 .75h5.063l3.495 4.633L12.601.75Zm-.86 13.028h1.36L4.323 2.145H2.865z"/>
</svg>
                </a>
              </div>
              <div class="col-3 me-auto px-1">
                <a class="btn btn-outline-light w-100" href="javascript:;">
                  <svg width="24px" height="32px" viewBox="0 0 64 64" version="1.1">
                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                      <g transform="translate(3.000000, 2.000000)" fill-rule="nonzero">
                        <path d="M57.8123233,30.1515267 C57.8123233,27.7263183 57.6155321,25.9565533 57.1896408,24.1212666 L29.4960833,24.1212666 L29.4960833,35.0674653 L45.7515771,35.0674653 C45.4239683,37.7877475 43.6542033,41.8844383 39.7213169,44.6372555 L39.6661883,45.0037254 L48.4223791,51.7870338 L49.0290201,51.8475849 C54.6004021,46.7020943 57.8123233,39.1313952 57.8123233,30.1515267" fill="#4285F4"></path>
                        <path d="M29.4960833,58.9921667 C37.4599129,58.9921667 44.1456164,56.3701671 49.0290201,51.8475849 L39.7213169,44.6372555 C37.2305867,46.3742596 33.887622,47.5868638 29.4960833,47.5868638 C21.6960582,47.5868638 15.0758763,42.4415991 12.7159637,35.3297782 L12.3700541,35.3591501 L3.26524241,42.4054492 L3.14617358,42.736447 C7.9965904,52.3717589 17.959737,58.9921667 29.4960833,58.9921667" fill="#34A853"></path>
                        <path d="M12.7159637,35.3297782 C12.0932812,33.4944915 11.7329116,31.5279353 11.7329116,29.4960833 C11.7329116,27.4640054 12.0932812,25.4976752 12.6832029,23.6623884 L12.6667095,23.2715173 L3.44779955,16.1120237 L3.14617358,16.2554937 C1.14708246,20.2539019 0,24.7439491 0,29.4960833 C0,34.2482175 1.14708246,38.7380388 3.14617358,42.736447 L12.7159637,35.3297782" fill="#FBBC05"></path>
                        <path d="M29.4960833,11.4050769 C35.0347044,11.4050769 38.7707997,13.7975244 40.9011602,15.7968415 L49.2255853,7.66898166 C44.1130815,2.91684746 37.4599129,0 29.4960833,0 C17.959737,0 7.9965904,6.62018183 3.14617358,16.2554937 L12.6832029,23.6623884 C15.0758763,16.5505675 21.6960582,11.4050769 29.4960833,11.4050769" fill="#EB4335"></path>
                      </g>
                    </g>
                  </svg>
                </a>
              </div>
              <div class="mt-2 position-relative text-center">
                <p class="text-sm font-weight-bold mb-2 text-secondary text-border d-inline z-index-2 bg-white px-3">
                  یا 
                </p>
              </div>
            </div>
            <div class="card-body">
              <form role="form" action="#" method="POST"> 
                <div class="mb-3">
                  <input type="text" class="form-control" placeholder="نام خود را وارد کنید" aria-label="Name" name="Name" required>
                </div>
                <div class="mb-3">
                  <input type="text" class="form-control" placeholder="نام خانوادگی خود را وارد کنید" aria-label="firstName" name="firstName" required>
                </div>
                <div class="mb-3">
                  <input type="email" class="form-control" placeholder="ایمیل خود را وارد کنید" aria-label="Email" name="Email"required>
                </div>
                <div class="mb-3">
                  <input type="text" class="form-control" placeholder="نام کاربری خود را وارد کنید" aria-label="username" name="username" required>
                </div>
                <div class="mb-3">
                  <input type="password" class="form-control" placeholder="گذرواژه خود را وارد کنید" aria-label="Password" name="Password"required>
                </div>
                <div class="mb-3">
                  <input type="password" class="form-control" placeholder="گذرواژه خود را وارد کنید" aria-label="conPassword" name="conPassword"required>
                </div>
                <div class="form-check form-check-info text-start" style="float: right;">
                  <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" checked required>
                  <label class="form-check-label" for="flexCheckDefault">
                  </label>
                </div>
                <a href="Terms-and-Conditions.php" class="text-dark font-weight-bolder" >قوانین </a>ما را می پذیرید 
                <div class="text-center">
                  <input type="submit" class="btn bg-gradient-dark w-100 my-4 mb-2" name="signup" value="ثبت نام">
                </div>
                <p class="text-sm mt-3 mb-0">حساب کاربری در پرتوی اندیشه دارید؟<a href="sign-in.php" class="text-dark font-weight-bolder">وارد شوید</a></p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
<br><br><br>
<?php
  if(isset($_POST['signup'])){
    $name=$_POST['Name'];
    $firstName=$_POST['firstName'];
    $email=$_POST['Email'];
    $username=$_POST['username'];
    $password=md5($_POST['Password']);
    $conPassword=md5($_POST['conPassword']);
    if( $password != $conPassword){
      ?>
    <script>
Swal.fire({
  title: "خطا",
  text: "گذرواژه ها برابر نیستند.",
  icon: "error",
  confirmButtonText: "متوجه شدم",
});
</script>
<?php
    }else{
      mysqli_query($db ,"INSERT INTO `users` (`username`, `email`, `password`, `first_name`, `last_name`, `role`,`status`) VALUES ('$username', '$email', '$conPassword', '$firstName', '$name','user','active')");
      $_SESSION['user-login'] = $username or  $email ;
      ?>
      <script>
  Swal.fire({
    title: "عملیات موفق بود",
    text: "با موفقیت وارد شدید",
    icon: "success",
    confirmButtonText: "متوجه شدم",
  });
  setTimeout(function() {
    window.location.href = "user.php";
}, 2000);

  </script>
      <?php
      exit();
    }
  }
?>


    

<script src="assets/jquery/jquery-1.10.2.js" type="text/javascript"></script>
<script></script>
	<script src="assets/js/jquery-ui-1.10.4.custom.min.js" type="text/javascript"></script>
	<script src="assets/bootstrap3/js/bootstrap.js" type="text/javascript"></script>
	<script src="assets/js/gsdk-checkbox.js"></script>
	<script src="assets/js/gsdk-radio.js"></script>
	<script src="assets/js/gsdk-bootstrapswitch.js"></script>
	<script src="assets/js/get-shit-done.js"></script>
    <script src="assets/js/custom.js"></script>
</body>
</html>