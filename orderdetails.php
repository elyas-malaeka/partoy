<?php require_once 'config/config.php'; ?>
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
    <link href="assets/Media/logo/logo.png" rel="shortcut icon">
    <link rel="stylesheet" href="assets/css/Style.css">
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="assets/svg/nucleo-icons.css" rel="stylesheet" />
   <link href="assets/svg/nucleo-svg.css" rel="stylesheet" />
  <link id="pagestyle" href="assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
  <script>
document.getElementById('online-users').textContent = '12';
document.getElementById('total-users').textContent = '1500';
document.getElementById('total-views').textContent = '25000';
</script>
<style>
@font-face {
    font-family: "Maneli";
    src: url("assets/Media/font/Maneli/Maneli.ttf") format("ttf");
}</style>
  <style>
    .dropdown {
      position: relative;
      display: inline-block;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #f9f9f9;
      min-width: 160px;
      box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
      z-index: 1;
    }

    .dropdown-content a {
      color: black;
      padding: 12px 16px;
      text-decoration: none;
      display: block;
    }

    .dropdown-content a:hover {
      background-color: #f1f1f1;
    }

    .dropdown:hover .dropdown-content {
      display: block;
    }

  
  </style>
    <script>
    function toggleDropdown(element) {
      var dropdownContent = element.nextElementSibling;
      if (dropdownContent.style.display === "block") {
        dropdownContent.style.display = "none";
      } else {
        dropdownContent.style.display = "block";
      }
    }
  </script>
</head>
<body>
<?php if(!isset($_SESSION['user-login'])){ ?>
 <script>
   Swal.fire({
     title: "خطا",
     text: "برای دسترسی به جزییات سفارش باید وارد شوید",
     icon: "warning",
     confirmButtonText: "وارد حساب شوید",
 });
 </script>
 <?php 
  header("Refresh: 2; url=sign-in.php");
 exit();  } 
 ?>
 <?php
$username= $_SESSION['user-login'];
$getusername= mysqli_query($db,"SELECT * FROM users WHERE username='$username'");
$user=mysqli_fetch_array($getusername);
?>
  
  <div class="containe position-sticky z-index-sticky top-0 "dir="rtl" >
        <div class="row">
          <div class="col-12">
            <nav
              class="navbar navbar-expand-lg bg-white  border-radius-xl position-absolute my-3 top-0 border-bottom py-3 z-index-3 shadow my-3 py-2 start-0 end-0 mx-4">
              <div class="container">
                <a class="navbar-brand" href="index.php" rel="tooltip" title="Designed and Coded by Creative Tim" data-placement="bottom" target="_blank" style="font-family: Maneli;">
                  پرتوی اندیشه
                </a>
                <div class="collapse navbar-collapse w-100 pt-3 pb-2 py-lg-0" id="navigation">
                  <ul class="navbar-nav navbar-nav-hover mx-auto">
                    <li class="nav-item mx-2">
                      <a class="nav-link ps-2 d-flex justify-content-between cursor-pointer align-items-center " role="button" href="Author.php">
                        پدید آوردگان
                      </a>
                    </li>
                    <li class="nav-item mx-2">
                      <a class="nav-link ps-2 d-flex justify-content-between cursor-pointer align-items-center" role="button" href="Publications.php">
                        ناشران
                        
                      </a>
                    </li>
                    <li class="nav-item mx-2">
                        <a class="nav-link ps-2 d-flex justify-content-between cursor-pointer align-items-center" href="About_Us.php">
                          درباره ما
                          
                        </a>
                      </li>
                    <li class="nav-item mx-2">
                      <a class="nav-link ps-2 d-flex justify-content-between cursor-pointer align-items-center" role="button" href="contact-us.php">
                        راه ارتباط با ما
                      </a>
                    </li>
      
                    <li class="nav-item mx-2">
                      <a class="nav-link ps-2 d-flex justify-content-between cursor-pointer align-items-center" href="FAQ.php">
                        سوالات متداول
                      </a>
                    </li>
                    <li class="nav-item">
                        <a href="blog.php" class="btn btn-sm  bg-gradient-info  mb-0 me-1" role="button">وبلاگ پرتوی اندیشه</a>
                      </li><pre>                    </pre>
                      <li class="nav-item mx-2" id="myBtn" role="button">
    <div class="search-container" id="search-overlay">
        <a class="ripple-hidden" href="#"> 
        <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" role="img" width="35" height="35" viewBox="0 0 64 64">
                      <radialGradient id="WtHX~pkuEeQUIdrwPnnSRa_119005_gr1" cx="242.813" cy="287.333" r="206.704" gradientUnits="userSpaceOnUse" spreadMethod="reflect"><stop offset="0" stop-color="#efdcb1"></stop><stop offset="0" stop-color="#f2e0bb"></stop><stop offset=".011" stop-color="#f2e0bc"></stop><stop offset=".362" stop-color="#f9edd2"></stop><stop offset=".699" stop-color="#fef4df"></stop><stop offset="1" stop-color="#fff7e4"></stop></radialGradient><path fill="url(#WtHX~pkuEeQUIdrwPnnSRa_119005_gr1)" d="M6,4L6,4c0-2.209,1.791-4,4-4h0c2.209,0,4,1.791,4,4v0c0,2.209-1.791,4-4,4h0 C7.791,8,6,6.209,6,4z M7.5,64L7.5,64c1.933,0,3.5-1.567,3.5-3.5v0c0-1.933-1.567-3.5-3.5-3.5h0C5.567,57,4,58.567,4,60.5v0 C4,62.433,5.567,64,7.5,64z M57.5,25h-10c-1.933,0-3.5,1.567-3.5,3.5v0c0,1.933,1.567,3.5,3.5,3.5H49c2.209,0,4,1.791,4,4v0 c0,2.209-1.791,4-4,4h-0.5c-1.381,0-2.5,1.119-2.5,2.5v0c0,1.381,1.119,2.5,2.5,2.5H54c2.209,0,4,1.791,4,4v0c0,2.209-1.791,4-4,4 h-8c-1.105,0-2,0.895-2,2v0c0,1.105,0.895,2,2,2h0.5c1.933,0,3.5,1.567,3.5,3.5v0c0,1.933-1.567,3.5-3.5,3.5h-29 c-1.933,0-3.5-1.567-3.5-3.5v0c0-1.933,1.567-3.5,3.5-3.5h0c1.381,0,2.5-1.119,2.5-2.5v0c0-1.381-1.119-2.5-2.5-2.5H9 c-2.209,0-4-1.791-4-4v0c0-2.209,1.791-4,4-4h4.5c1.933,0,3.5-1.567,3.5-3.5v0c0-1.933-1.567-3.5-3.5-3.5H5c-2.761,0-5-2.239-5-5v0 c0-2.761,2.239-5,5-5h3c1.657,0,3-1.343,3-3v0c0-1.657-1.343-3-3-3H5.5C3.567,21,2,19.433,2,17.5v0C2,15.567,3.567,14,5.5,14H24 c1.657,0,3-1.343,3-3v0c0-1.657-1.343-3-3-3h-2c-2.209,0-4-1.791-4-4v0c0-2.209,1.791-4,4-4l24,0c2.209,0,4,1.791,4,4v0 c0,2.209-1.791,4-4,4h-2c-2.209,0-4,1.791-4,4v0c0,2.209,1.791,4,4,4h13.5c2.485,0,4.5,2.015,4.5,4.5v0C62,22.985,59.985,25,57.5,25 z M63,36L63,36c0-2.209-1.791-4-4-4h0c-2.209,0-4,1.791-4,4v0c0,2.209,1.791,4,4,4h0C61.209,40,63,38.209,63,36z"></path><linearGradient id="WtHX~pkuEeQUIdrwPnnSRb_119005_gr2" x1="31.5" x2="31.5" y1="6" y2="57.004" gradientUnits="userSpaceOnUse" spreadMethod="reflect"><stop offset="0" stop-color="#a4a4a4"></stop><stop offset=".63" stop-color="#7f7f7f"></stop><stop offset="1" stop-color="#6f6f6f"></stop><stop offset="1" stop-color="#6f6f6f"></stop></linearGradient><path fill="url(#WtHX~pkuEeQUIdrwPnnSRb_119005_gr2)" d="M55.846,49.998l0.006-0.006L43.621,37.761C45.752,34.528,47,30.662,47,26.5 C47,15.178,37.822,6,26.5,6S6,15.178,6,26.5S15.178,47,26.5,47c4.163,0,8.031-1.249,11.265-3.381l12.232,12.229 c1.542,1.542,4.04,1.542,5.581,0l0.268-0.268C57.385,54.038,57.385,51.54,55.846,49.998z"></path><linearGradient id="WtHX~pkuEeQUIdrwPnnSRc_119005_gr3" x1="26.5" x2="26.5" y1="12" y2="41" gradientUnits="userSpaceOnUse" spreadMethod="reflect"><stop offset="0" stop-color="#def9ff"></stop><stop offset=".282" stop-color="#cff6ff"></stop><stop offset=".823" stop-color="#a7efff"></stop><stop offset="1" stop-color="#99ecff"></stop></linearGradient><path fill="url(#WtHX~pkuEeQUIdrwPnnSRc_119005_gr3)" d="M26.5 12A14.5 14.5 0 1 0 26.5 41A14.5 14.5 0 1 0 26.5 12Z"></path><linearGradient id="WtHX~pkuEeQUIdrwPnnSRd_119005_gr4" x1="22.5" x2="22.5" y1="35" y2="12" gradientUnits="userSpaceOnUse" spreadMethod="reflect"><stop offset="0" stop-color="#ddf9ff"></stop><stop offset=".723" stop-color="#eafcff"></stop><stop offset="1" stop-color="#f1fdff"></stop></linearGradient><path fill="url(#WtHX~pkuEeQUIdrwPnnSRd_119005_gr4)" d="M26.5,12c1.381,0,2.5,1.119,2.5,2.5c0,1.381-1.119,2.5-2.5,2.5H23c-1.105,0-2,0.895-2,2 c0,1.105,0.895,2,2,2h0.5c1.381,0,2.5,1.119,2.5,2.5c0,1.381-1.119,2.5-2.5,2.5H19c-1.105,0-2,0.895-2,2c0,1.105,0.895,2,2,2h0.5 c1.381,0,2.5,1.119,2.5,2.5c0,1.381-1.119,2.5-2.5,2.5h-4.73C13.035,32.61,12,29.679,12,26.5C12,18.492,18.492,12,26.5,12z M30.5,21 c-1.381,0-2.5,1.119-2.5,2.5s1.119,2.5,2.5,2.5s2.5-1.119,2.5-2.5S31.881,21,30.5,21z"></path>
                      </svg>
            جستجو...
        </a>
    </div>
</li>

<div id="myModal" class="modal">
    <div class="modal-content" style="height: 25%;width: 25%;">
        <span class="close">&times;</span>
        <form action="search.php" method="GET">
            <input type="text" class="modal-input" placeholder="جستجو..." name="search" id="inputsearchbox">
            <input type="submit" value="جستجو کنید" id="submitsearchbox"   class="btn btn-sm btn-primary btn-lg mb-0 me-1">
        </form>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var modal = document.getElementById('myModal');
        var btn = document.getElementById("myBtn");
        var span = document.getElementsByClassName("close")[0];

        btn.onclick = function() {
            modal.style.display = "block";
        }

        span.onclick = function() {
            modal.style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    });
    
</script>
<pre>    </pre>






<?php
                      if (isset($_SESSION['user-login'])) {
                        $username_email = $_SESSION['user-login'];
                  $getusername= mysqli_query($db,"SELECT * FROM users WHERE username='$username_email' OR email='$username_email'");
                  $user=mysqli_fetch_array($getusername);
                  echo '<div class="dropdown">
                  <div class="d-flex align-items-center" onclick="toggleDropdown(this)">
                    <div class="flex-shrink-0">
                      <img src="' . (!empty($user['photo']) ? 'assets/Media/photo_profile_user/' . $user['photo'] : 'assets/Media/photo_profile_user/photo_default.png') . '" class="avatar avatar-sm ms-2" alt="تصویر کاربر">
                    </div>
                    <div class="flex-grow-1">
                      <h6 class="mb-0 text-xs text-right">' . $user['last_name'] . ' ' . $user['first_name'] . '</h6>
                      <p class="text-xs font-weight-bold mb-0 text-right">' . $user['username'] . '</p>
                    </div>
                  </div>
                  <div class="dropdown-content">
                    <a href="user.php">پروفایل</a>
                    <a href="Cart.php">سبد خرید</a>
                    <a href="user.php#orderlistuser">لیست سفارشات</a>
                    <a href="config/logout.php">خروج از حساب کاربری</a>
                  </div>
                </div>';
                      } else {
                        echo '
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-person-fill" viewBox="0 0 16 16"
                        class="btn btn-sm  bg-gradient-primary  mb-0 me-1 "role="button">
                            <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                          </svg>
                          <a href="sign-up.php">عضویت / </a>
                          <a href="sign-in.php"> ورود </a>
                          
                        
                      </a>';
                      }
                      ?>
                      




                </div>
                </div>
              </div>
            </nav>
          </div>
        </div>
      </div>
    
    

    <header>
        <div class="page-header min-height-400" style="background-image: url('assets/Media/photo-bg/dan.jpg');" loading="lazy">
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
            <a href="user.php">  <input type="submit" class="btn bg-gradient-dark w-100 my-4 mb-2" value="بازگشت" ></a>
                    
</section>

</body>
</html>