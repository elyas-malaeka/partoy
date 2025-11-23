<?php require_once '../config/config.php'; ?>
<?php
$query_orders = mysqli_query($db,"SELECT * FROM orders");
?>
<!doctype html>
<html lang="FA_IR" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> جزئیات سفارش - پرتوی اندیشه</title>
    <link href="../assets/Media/logo/logo.png" rel="shortcut icon">
    <link rel="stylesheet" href="../assets/css/Style.css">
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
   <link href="../assets/css/Style.css" rel="stylesheet" />
  <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
document.getElementById('online-users').textContent = '12';
document.getElementById('total-users').textContent = '1500';
document.getElementById('total-views').textContent = '25000';
</script>
<style>
@font-face {
    font-family: "Maneli";
    src: url("../assets/Media/font/Maneli/Maneli.ttf") format("ttf");
}</style>
</head>
<body>
<?php if(!isset($_SESSION['admin-login'])){ ?>
 <script>
   Swal.fire({
     title: "خطا",
     text: "برای دسترسی به جزییات سفارش باید وارد شوید",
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
<h2 style="text-align: center;"> جزئیات سفارش #12233 </h2>
<section class="h-100 h-custom">
<div class="card-body p-5">
 <div class="row">
              <div class="row col mb-3">
                <p class="small text-muted mb-1">تاریخ سفارش</p>
                <p>10 April 2021</p>
              </div>
              <div class="row col mb-3">
                <p class="small text-muted mb-1">شماره سفارش</p>
                <p>#999828</p>
              </div>
              <div class="row col mb-3">
                <p class="small text-muted mb-1">مشتری:</p>
                <p>محمد کاظم ساروقی</p>
              </div>
              <div class="row col mb-3">
                <p class="small text-muted mb-1">آدرس مشتری:</p>
                <p>مشهد٬ میدان بیت المقدس٬جنب بازار رضا</p>
              </div>
            </div>
            <div class="row">
              <div class="row col mb-3">
                <p class="small text-muted mb-1">شیوه پرداخت:</p>
                <p>درب به منزل</p>
              </div>
              <div class="row col mb-3">
                <p class="small text-muted mb-1">وضعیت سفارش</p>
                <p> تحویل داده شده</p>
              </div>
              <div class="row col mb-3">
                <p class="small text-muted mb-1">شماره پیگیری سفارش:</p>
                <p>#999828</p>
              </div>
              <div class="row col mb-3">
                <p class="small text-muted mb-1">تعداد محصولات:</p>
                <p>۲۸ عدد</p>
              </div>
            </div>

            <div class="mx-n5 px-5 py-4" style="background-color: #f2f2f2;border-radius: 5px;">
            <div class="table-responsive">
            <table class="table align-items-center mb-0">
                <tr  style="font-size: 20px;">
                  <th class="text-uppercase text-secondary  font-weight-bolder">نام محصول</th>
                  <th class="text-uppercase text-secondary  font-weight-bolder ps-2">تعداد محصول</th>
                  <th class="text-uppercase text-secondary  font-weight-bolder ps-2">قیمت</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                    <td>
                    <p class="col-md-8 col-lg-9">کتاب غربزدگی٬جلال آل احمد</p>
                    </td>
                    <td>
                    <p class="col-md-8 col-lg-9">2</p>
                    </td>
                    <td>
                    <span class="col-md-8 col-lg-9">75,000</span>
                    </td>
                </tr>
                <tr>
                    <td>
                    <p class="col-md-8 col-lg-9">کتاب غربزدگی٬جلال آل احمد</p>
                    </td>
                    <td>
                    <p class="col-md-8 col-lg-9">2</p>
                    </td>
                    <td>
                    <span class="col-md-8 col-lg-9">75,000</span>
                    </td>
                </tr>
                <tr>
                    <td>
                    <p class="col-md-8 col-lg-9">مبلغ حمل</p>
                    </td>
                    <td>
                    <p class="col-md-8 col-lg-9"></p>
                    </td>
                    <td>
                    <span class="col-md-8 col-lg-9">40,000</span>
                    </td>
                </tr>
                <tr style="color: black;">
                    <td>
                    <p class="lead fw-bold mb-0">مبلغ نهایی:</p>
                    </td>
                    <td>
                    <p class="col-md-8 col-lg-9"></p>
                    </td>
                    <td>
                    <span class="lead fw-bold mb-0">250,000</span>
                    </td>
                </tr>
             </tbody>
            </table>
</section>

</body>
</html>