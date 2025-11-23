<?php require_once '../config/config.php'; ?>
<!doctype html>
<html lang="FA_IR" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> صفحه مدیریت - پرتوی اندیشه</title>
    <link href="../assets/Media/logo/logo.png" rel="shortcut icon">
    <link rel="stylesheet" href="../assets/css/Style.css">
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="../assets/svg/nucleo-icons.css" rel="stylesheet" />
   <link href="../assets/svg/nucleo-svg.css" rel="stylesheet" />
  <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
  td{
  background-color: #f2f2f2;
}
th{
  background-color: #fff;
}
  </style>
</head>
<body>
<?php if(!isset($_SESSION['admin-login'])){ ?>
 <script>
   Swal.fire({
     title: "خطا",
     text: "برای ورود به صفحه مدیریت  باید وارد شوید",
     icon: "warning",
     confirmButtonText: "وارد حساب شوید",
 });
 </script>
 <?php 
  header("Refresh: 2; url=login.php");
 exit();  } 
 ?>
 <?php
$username= $_SESSION['admin-login'];
$getusername= mysqli_query($db,"SELECT * FROM users WHERE username='$username'");
$user=mysqli_fetch_array($getusername);
?>
<div class="containe position-sticky z-index-sticky top-0 " >
        <div class="row">
          <div class="col-12">
            <nav
              class="navbar navbar-expand-lg bg-white  border-radius-xl position-absolute my-3 top-0 border-bottom py-3 z-index-3 shadow my-3 py-2 start-0 end-0 mx-4">
              <div class="container">
              <a class="navbar-brand" href="index.php" rel="tooltip" title="Designed and Coded by Creative Tim" data-placement="bottom" target="_blank" style="font-family:Maneli;">
                  پرتوی اندیشه
                </a>
                <div class="collapse navbar-collapse w-100 pt-3 pb-2 py-lg-0" id="navigation">
                  <ul class="navbar-nav navbar-nav-hover mx-auto">
                    <li class="nav-item mx-2">
                      <a class="nav-link ps-2 d-flex justify-content-between cursor-pointer align-items-center " role="button" href="index.php">
                        صفحه اصلی
                      </a>
                    </li>
      
                    <li class="nav-item mx-2">
                      <a class="nav-link ps-2 d-flex justify-content-between cursor-pointer align-items-center" role="button" href="mgmtproduct.php">
                         محصولات
                      </a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link ps-2 d-flex justify-content-between cursor-pointer align-items-center" href="mangpost.php">
                           پست ها
                          
                        </a>
                      </li>
                      <li class="nav-item mx-2">
                      <a class="nav-link ps-2 d-flex justify-content-between cursor-pointer align-items-center" role="button" href="mangpublication.php">
                         ناشران
                      </a>
                    </li>
      
                    <li class="nav-item mx-2">
                      <a class="nav-link ps-2 d-flex justify-content-between cursor-pointer align-items-center" role="button" href="mangauthor.php">
                        پدیدآوردگان
                      </a>
                    </li>
      
                    <li class="nav-item mx-2">
                      <a class="nav-link ps-2 d-flex justify-content-between cursor-pointer align-items-center" role="button" href="manguser.php">
                       کاربران
                      </a>
                    </li>
      
                    <li class="nav-item mx-2">
                      <a class="nav-link ps-2 d-flex justify-content-between cursor-pointer align-items-center" href="comments.php">
                         نظرات
                      </a>
                    </li>
                    <li class="nav-item mx-2">
                      <a class="nav-link ps-2 d-flex justify-content-between cursor-pointer align-items-center" href="order.php">
                      سفارشات
                      </a>
                    </li>
                    <li class="nav-item">
                        
                        <a href="../config/loguot-admin.php">  <input type="submit" class="btn btn-sm  bg-gradient-dark  mb-0 me-1" value="خروج از  مدیریت" name="logout"></a>
                    
                      </li>
                  </ul>
                  
                        
                        <a href="../index.php">  <input type="submit" class="btn btn-sm  bg-gradient-info  mb-0 me-1" value="مشاهده  فروشگاه" name="logout"></a>
                      
                        
                      
                      
                      
                      
                </div>
              </div>
            </nav>
    
          </div>
        </div>
      </div>
     




  <header>
        <div class="page-header min-height-400" style="background-image: url('../assets/Media/photo-bg/dan.jpg');" loading="lazy">
          <span class="mask bg-gradient-dark opacity-8"></span>
        </div>
</header>
      <div class="card card-body  shadow-blur mx-3 mx-md-4 mt-n6 mb-4">
        <section class="py-sm-7 py-5 position-relative">
          <div class="container">
            <div class="row">
              <div class="col-12 mx-auto">
                <div class="mt-n8 mt-md-n9 text-center">
                  <img class="avatar avatar-xxl shadow-xl position-relative z-index-2" src="../assets/Media/photo_profile_user/photo_default.png" alt="bruce" loading="lazy">
                </div>
                <div class=" ">
                  <div class="col-lg-7 col-md-7 z-index-2 position-relative px-md-2 px-sm-5 mx-auto">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                      <h3 class="mb-0" style="text-align: center;"><?php echo $user['last_name']; ?> <?php echo $user['first_name']; ?></h3>
                    </div>
                   
                      <p> ایمیل:  <?php echo $user['email']; ?> </p>
                      <p>نام کاربری: <?php echo $user['username']; ?></p>
                      <p>جایگاه: <?php echo $user['role']; ?></p>
                      <p>تاریخ پیوستن: <?php echo $user['created_at']; ?></p>
                      <p>آخرین بروزسانی اطلاعات: <?php echo $user['updated_at']; ?></p>
                      <p>گذرواژه:<b>*********</b></p>
                      
                      <div class="text-center">
                    <a href="../config/loguot-admin.php">  <input type="submit" class="btn bg-gradient-dark w-100 my-4 mb-2" value="خروج از بخش مدیریت" name="logout"></a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="container-fluid my-5">
    <div class="row">
      <div class="col-md-12 card">
        <h2 class="mb-4" style="text-align: center;">تجزیه و تحلیل سایت</h2>
        <table class="table table-striped table-hover ">
          <tbody>
            <tr>
              <th>آمار بازدید امروز:</th>
              <td>10</td>
              <th>مجموعه کاربران:</th>
              <td>10</td>
            </tr>
            <tr>
              <th>آمار بازدید هفته:</th>
              <td>673</td>
              <th>محصولات برگشتی:</th>
              <td>56,789</td>
            </tr>
            <tr>
            <th>آمار بازدید ماهانه:</th>
              <td>288</td>
              <th>کاربران آنلاین:</th>
              <td>210</td>
            </tr>
            <tr>
            <th>آمار بازدید ماهانه:</th>
              <td>268</td>
              <th>تعداد محصولات فروخته شده:</th>
              <td>2,109</td>
            </tr>
            <tr>
            <th>آمار بازدید ماهانه:</th>
              <td>554</td>
              <th>جمع فروش:</th>
              <td>444,408</td>
            </tr>
            <tr>
            <th>آمار بازدید ماهانه:</th>
              <td>15,000,000</td>
            <th>تعداد سفارشات:</th>
              <td>15</td>
            </tr>
            <tr>
            <th>تعداد نظرات:</th>
              <td>403</td>
            <th>تعداد محصولات:</th>
              <td>25</td>
            </tr>
            <th>تعداد پست ها:</th>
              <td>24</td>
            <th>تعداد نویسنده ها:</th>
              <td>36</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
          </div>
        </section>
</body>
</html>