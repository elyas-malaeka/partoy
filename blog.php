<html lang="FA_IR"  dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>وبلاگ - پرتوی اندیشه</title>
    <?php require_once 'config/config.php'; ?>
    <link href="assets/Media/logo/logo.png" rel="shortcut icon">
    <link rel="stylesheet" href="assets/css/Style.css">
    <script src="assets/js/custom.js"></script>
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="assets/svg/nucleo-icons.css" rel="stylesheet" />
   <link href="assets/svg/nucleo-svg.css" rel="stylesheet" />
  <link id="pagestyle" href="assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
  <script src="http://code.jquery.com/jquery-3.4.1.min.js" integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo=" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css">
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
<body style="font-family:estedad ;">
  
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
      <div class="page-header min-vh-50" style="background-image: url('https://images.unsplash.com/photo-1491156855053-9cdff72c7f85?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=2200&q=80')" loading="lazy">
      <span class="mask bg-gradient-dark"></span>
      <div class="container">
      <div class="row">
      <div class="col-lg-8 mx-auto text-white text-center">
      <h2 class="text-white">در پست های وبلاگ ما جستجو کنید</h2>
      <p class="lead">مکانی برای کارآفرینان برای به اشتراک گذاری و کشف داستان های جدید</p>
      </div>
      </div>
      </div>
      </div>
      </header>
      
      <div class="card card-body  shadow-blur mx-3 mx-md-4 mt-n6 mb-4">
      <div class="container">
      <div class="row mb-5 border-radius-xl mt-5 pb-4 w-100 w-md-75 p-0 p-md-3 mx-auto">
      <div class="col-lg-6 d-flex align-items-center ms-auto">
      <div class="input-group input-group-outline">
      <input class="form-control" type="text" placeholder="در اینجا بنویسید">
      </div>
      </div>
      <div class="col-lg-3 d-flex align-items-center me-auto">
      <button type="button" class="btn bg-gradient-dark w-100 mb-0 mt-3 mt-lg-0">جستجو کنید</button>
      </div>
      </div>
      <div class="row">
      <div class="col-lg-12">
      <div class="container">
      <div class="row">
      <div class="col-lg-6 justify-content-center d-flex flex-column">
      <div class="card">
      <div class="d-block blur-shadow-image">
      <img src="assets/Media/photo-bg/Pic2.jpg" alt="img-blur-shadow-blog-2" class="img-fluid border-radius-lg" loading="lazy">
      </div>
      </div>
      </div>
      <div class="col-lg-6 justify-content-center d-flex flex-column pl-lg-5 pt-lg-0 pt-3">
      <h6 class="category text-warning mt-3">روانشناسی</h6>
      <h3 class="card-title">
      <a href="javascript:;" class="text-dark">چرایی احساس غم در زندگی خوشبختانه</a>
      </h3>
      <p class="card-description">
        علت غم و اندوه هر چیزی که باشد تاثیر بسیار بدی بر حال ما خواهد داشت. این احساسات می توانند تا آنجا پیش بروند که امیدمان به زندگی را از بین ببرند. علت احساس غم و اندوه در افراد متفاوت است، حتی بازه سنی هم در این اتفاق بسیار دخیل است. 
        <i class="fas fa-arrow-left text-xs ms-1"></i>
      </a>
      </p>
      <p class="author">
       نویسنده :<a href="javascript:;" class="ms-1"><span class="font-weight-bold text-warning"> الیاس ملائکه </span></a>, دو  روز پیش
      </p>
      </div>
      </div>
      </div>
      <div class="container">
      <div class="row mt-5">
      <div class="col-lg-4 mb-lg-0 mb-4">
      
      <a href="javascript:;">
      <div class="card card-background shadow-lg">
      <div class="full-background" style="background-image: url('https://images.unsplash.com/photo-1491566102020-21838225c3c8?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=911&q=80')" loading="lazy"></div>
      <div class="card-body pt-12">
      <h4 class="text-white">توانایی تمرکز</h4>
      <p>چرا کسی آبی را به صورتی ترجیح می دهد؟ واضح است که صورتی رنگ بهتری است. همه با اعتماد به نفس متولد می شوند و همه چیز از شما سلب شده است</p>
      </div>
      </div>
      </a>
      
      </div>
      <div class="col-lg-4 mb-lg-0 mb-4">
      
      <a href="javascript:;">
      <div class="card card-background shadow-lg">
      <div class="full-background" style="background-image: url('https://images.unsplash.com/photo-1543781363-295b2861bb81?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=913&q=80')" loading="lazy"></div>
      <div class="card-body pt-12">
      <h4 class="text-white">جستجو و کشف</h4>
      <p>
        یک شبکه به تنهایی منجر به ایجاد فرصت نمی شود.
       باید با محتوایی که مصرف می‌کنید (کتاب، رسانه) ترکیب شود تا ببینید این شبکه چگونه است.
      </p>
      </div>
      </div>
      </a>
      
      </div>
      <div class="col-lg-4">
      
      <a href="javascript:;">
      <div class="card card-background shadow-lg">
      <div class="full-background" style="background-image: url('https://images.unsplash.com/photo-1518709268805-4e9042af9f23?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=931&q=80')" loading="lazy"></div>
      <div class="card-body pt-12">
      <h4 class="text-white">مردم مرعوب </h4>
      <p>اگر خوب زندگی کنید، باعث می‌شوید افراد ناراضی احساس بی‌اهمیتی کنند. مردم از هر چیزی که به آنها احساس کوچکی کند می ترسند.</p>
      </div>
      </div>
      </a>
      
      </div>
      </div>
      </div>
      <div class="container">
      <div class="row mt-5">
      <div class="col-lg-6 justify-content-center d-flex flex-column">
      <div class="card">
      <div class="d-block blur-shadow-image">
      <img src="assets/Media/photo-bg/sistan.jpeg" alt="img-blur-shadow-blog-2" class="img-fluid border-radius-xl" loading="lazy">
      </div>
      </div>
      </div>
      <div class="col-lg-6 justify-content-center d-flex flex-column pl-lg-5 pt-lg-0 pt-3">
        <h6 class="category text-warning mt-3">فرهنگ ٬اجتماعی</h6>
        <h3 class="card-title">
        <a href="javascript:;" class="text-dark">چگونه سیستان از دیار رستم دیار غم شد؟</a>
        </h3>
        <p class="card-description">
          علت غم و اندوه هر چیزی که باشد تاثیر بسیار بدی بر حال ما خواهد داشت. این احساسات می توانند تا آنجا پیش بروند که امیدمان به زندگی را از بین ببرند. علت احساس غم و اندوه در افراد متفاوت است، حتی بازه سنی هم در این اتفاق بسیار دخیل است. 
          <i class="fas fa-arrow-left text-xs ms-1"></i>
        </a>
        </p>
        <p class="author">
         نویسنده :<a href="javascript:;" class="ms-1"><span class="font-weight-bold text-warning"> نگار مهدوی </span></a>, سه  روز پیش
        </p>
        </div>
      </div>
      </div>
      <div class="container">
      <div class="row mt-5">
      <div class="col-lg-4 mb-lg-0 mb-4">
      
      <a href="javascript:;">
      <div class="card card-background shadow-lg">
      <div class="full-background" style="background-image: url('assets/Media/photo-bg/aleksey.jpg')" loading="lazy"></div>
      <div class="card-body pt-12">
      <h4 class="text-white">تاریخچه صنعت</h4>
      <p>
        دانستن تاریخ بهتر از هر کس دیگری یک مزیت شغلی بزرگ است،
         که وحشیانه است، زیرا اگرچه بسیار ساده است، افراد کمی آن را مطالعه می کنند.
        </p>
      </div>
      </div>
      </a>
      
      </div>
      <div class="col-lg-4 mb-lg-0 mb-4">
      
      <a href="javascript:;">
      <div class="card card-background shadow-lg">
      <div class="full-background" style="background-image: url('https://images.unsplash.com/photo-1491770042090-0810a7e20f46?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=975&q=80')" loading="lazy"></div>
      <div class="card-body pt-12">
      <h4 class="text-white">نمایندگی دیجیتال</h4>
      <p>
        هر پروتکل دارای یک نشانه است، جایی که هر برنامه دارای یک نشانه است، جایی که هر نمایش ارزشمندی از یک شی یا شخص دارای یک نشانه است.
        </p>
      </div>
      </div>
      </a>
      
      </div>
      <div class="col-lg-4">
      
      <a href="javascript:;">
      <div class="card card-background shadow-lg">
      <div class="full-background" style="background-image: url('https://images.unsplash.com/photo-1560929585-031f74da804d?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&ixlib=rb-1.2.1&auto=format&fit=crop&w=934&q=80')" loading="lazy"></div>
      <div class="card-body pt-12">
      <h4 class="text-white">آغاز یک بی نهایت</h4>
      <p>
        Wامروزه بازدیدکنندگان وب‌سایت خواهان یک تجربه کاربری بدون اصطکاک هستند - به‌ویژه هنگام استفاده از جستجو. به دلیل استانداردهای بالا.</p>
      </div>
      </div>
      </a>
      
      </div>
      </div>
      </div>
      </div>
      </div>
      </div>
<section class="py-5">
  <div class="container">
    <div class="row">
      <div class="col-md-10 ms-auto me-auto">
        <div class="card card-plain card-blog mt-5">
          <div class="row">
            <div class="col-md-4">
              <div class="card-image position-relative border-radius-lg">
                <div class="blur-shadow-image">
                  <img class="img border-radius-lg col-lg-12" src="assets/Media/photo-bg/jaron-lanier-fixes-the-internet.jpg">
                </div>
              </div>
            </div>
            <div class="col-md-7 my-auto ms-md-3 mt-md-auto mt-4">
              <h3>
                <a href="javascript:;" class="text-dark font-weight-normal">نظریۀ شأن یا جایگاه داده از جارون لنیر</a>
              </h3>
              <p>
                الان شرکت‌های بزرگ دارن از ما بدون اینکه بفهمیم داده استخراج می‌کنن. حالا ما باید چیکار کنیم؟ پول داده‌هایی که از ما دارن می‌گیرن رو بگیریم. بیگ‌تک‌ها و هر کس دیگه‌ای که از ما داده می‌گیره باید به ما پولشو بده.
                <a href="javascript:;" class="text-dark"> بیشتر بخوانید </a>
              </p>
      				<div class="author">
      				   <img src="assets/Media/Pictures_authors/zoiapirzad.jpg" alt="..." class="avatar border-radius-lg avatar-sm shadow me-2">
      				   <p class="my-auto">زویا پیرزاد</p>
      				</div>
            </div>
          </div>
        </div>

        <div class="card card-plain card-blog mt-5">
          <div class="row">
            <div class="col-md-4">
              <div class="card-image position-relative border-radius-lg">
                <div class="blur-shadow-image">
                  <img class="img border-radius-lg col-lg-12"" src="assets/Media/photo-bg/Untitled-1-7.jpg">
                </div>
              </div>
            </div>
            <div class="col-md-7 my-auto ms-md-3 mt-md-auto mt-4">
              <h3>
                <a href="javascript:;" class="text-dark font-weight-normal">خودکار سازی هرم DIKW، مبنای هوش مصنوعی</a>
              </h3>
              <p>
                ما یه مدلی داریم که سیر تبدیل داده به دانش رو نشون می‌ده به اسم هرم داده یت هرم دانش. این هرم چهار تا سطح داره: داده (data)، اطلاعات (information)، دانش (knowledge)، حکمت (wisdom). DIKW pyramid.<a href="javascript:;" class="text-dark"> بیشتر بخوانید </a>
              </p>
              <div class="author">
               <img src="assets/Media/Pictures_authors/forugh.jpg" alt="..." class="avatar border-radius-lg avatar-sm shadow me-2">
               <p class="my-auto">فروغ فرخزاد</p>
              </div>
            </div>
          </div>
        </div>

        <div class="card card-plain card-blog mt-5">
          <div class="row">
            <div class="col-md-4">
              <div class="card-image position-relative border-radius-lg">
                <div class="blur-shadow-image">
                  <img class="img border-radius-lg col-lg-12"" src="assets/Media/photo-bg/cover-21.jpg">
                </div>
              </div>
            </div>
            <div class="col-md-7 my-auto ms-md-3 mt-md-auto mt-4">
              <h3>
                  <a href="javascript:;" class="text-dark font-weight-normal">تنفر در حرف، علاقه در عمل</a>
              </h3>
              <p>
                این مطلب از کتاب «همه دروغ می‌گویند» فصل ۴ «سرم دیجیتالی حقایق» بخش «حقیقت درباره مشتری‌های شما» انتخاب شده.
                <a href="javascript:;" class="text-dark"> بیشتر بخوانید </a>
                  </p>
              <div class="author">
                 <img src="assets/Media/Pictures_authors/jalalAlahmad.jpg" alt="..." class="avatar border-radius-lg avatar-sm shadow me-2">
                 <p class="my-auto">جلال آل احمد</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
      
      </div>


      <footer class="footer py-7 position-relative bg-gradient-dark overflow-hidden" dir="rtl">
    <div class="position-absolute w-100 z-inde-1 top-0 mt-n3">
      <svg width="100%" viewBox="0 -2 1920 157" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
          <title>wave-down</title>
          <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
              <g fill="#FFFFFF" fill-rule="nonzero">
                  <g id="wave-down">
                      <path d="M0,60.8320331 C299.333333,115.127115 618.333333,111.165365 959,47.8320321 C1299.66667,-15.5013009 1620.66667,-15.2062179 1920,47.8320331 L1920,156.389409 L0,156.389409 L0,60.8320331 Z" id="Path-Copy-2" transform="translate(960.000000, 78.416017) rotate(180.000000) translate(-960.000000, -78.416017) "></path>
                  </g>
              </g>
          </g>
      </svg>
    </div>
    <div class="container position-relative mt-8">
      <div class="row ">
        <div class="col-lg-2 col-md-2 col-4">
        
          <ul class="flex-column ms-n3 nav">
            <h6 class="text-white text-sm">نویسندگان محبوب</h6>
            <?php
$footernameauthers = mysqli_query($db, "SELECT * FROM authors ORDER BY RAND() LIMIT 4");
if ($footernameauthers->num_rows > 0) {
    while ($row = $footernameauthers->fetch_assoc()) {
        ?>
        <li class="nav-item">
            <a class="nav-link text-white opacity-8" href="Author_profile.php?Author_profile_id=<?php echo $row["author_id"]; ?> " target="_blank">
                <?php echo $row["name"]; ?>
            </a>
        </li>
        <?php
    }
}
?>
          </ul>
        </div>
        <div class="col-lg-2 col-md-2 col-4">
          
          <ul class="flex-column ms-n3 nav">
            <h6 class="text-white text-sm">کتاب های مطرح</h6>
            <?php
$footernamebook = mysqli_query($db, "SELECT * FROM books ORDER BY RAND() LIMIT 4");
if ($footernamebook->num_rows > 0) {
    while ($row = $footernamebook->fetch_assoc()) {
        ?>
        <li class="nav-item">
            <a class="nav-link text-white opacity-8" href="product.php?product_id=<?php echo $row["book_id"]; ?>" target="_blank">
                <?php echo $row["title"]; ?>
            </a>
        </li>
        <?php
    }
}
?>
          </ul>
        </div>
        <div class="col-lg-2 col-md-2 col-4">
          
          <ul class="flex-column ms-n3 nav">
            <h6 class="text-white text-sm">صفحات مرتبط</h6>
            <li class="nav-item">
              <a class="nav-link text-white opacity-8" href="#" target="_blank">
                وبلاگ پرتوی اندیشه
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link text-white opacity-8" href="#" target="_blank">
                دسته بندی ها
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link text-white opacity-8" href="#" target="_blank">
                سوالات متداول
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link text-white opacity-8" href="#" target="_blank">
                ارتباط با ما
              </a>
            </li>

            <li class="nav-item">
              <a class="nav-link text-white opacity-8" href="#" target="_blank">
                درباره ما
              </a>
            </li>
          </ul>
        </div>
        <div class="col-lg-3 col-md-4 col-sm-6 col-8 ms-md-auto">
          </div>
          
        <div class="col-lg-3 col-md-4 col-sm-6 col-8 ms-md-auto">
          <h6 class="text-white text-md-end text-sm mb-0" style="text-align: center;"></h6>
          <h4 style="color: #fff;text-align: center;">امام على(ع):</h4>
          <p style="color: aliceblue;font-family:'Maneli' ; text-align: center;"> دوستت را چندان به اندازه دوست بدار که بسا روزى دشمنت شود، و دشمنت را چنان به قاعده دشمن دار که بسا روزى دوستت شود.</p>
        </div>
      </div>
      <hr class="horizontal light mb-4 mt-lg-4" >
      <div class="row">
        <div class="col-lg-6 text-start" >
          <h6 class="text-white" style="text-align: right;">با ما، همیشه یک قدم جلوتر از دیگران باشید!</h6>
          <p class="text-white opacity-8 mb-lg-0 mb-3"style="text-align: right;">با عضویت در خبرنامه ما، اولین نفری باشید که از اخبار جدید مطلع می‌شوید.</p>
        <br>
        </div>
        <form action="#" method="POST">
        <div class="col-lg-4 ms-auto text-end my-auto">
          <div class="row">
            
            <div class="col-md-8 col-7">
              <div class="form-group mb-0">
                <div class="input-group input-group-alternative">
                
                  <input class="form-control" name="subscribed" placeholder="ایمیل خود را وارد کنید" type="email">
                </div>
              </div>
            </div>
            <div class="col-md-4 col-5 text-start ps-0">
              <input type="submit"  name="submitkhabar" value="عضویت" class="btn bg-gradient-primary mb-0 h-100">
            </div>
          </div>
        </div>
      </div>
      </form>
      <hr class="horizontal light mb-4 mt-lg-4">
        <div class="row">
          <div class="col-lg-6 col-md-6 my-auto">
            <p class="text-white mb-0 opacity-8">
              تمام حقوق معنوی و مادی پرتوی اندیشه محفوظ است.©2024-۱۴۰۲
            </p>
          </div>
    </div>
  </footer>  
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['subscribed'];
    $sql = "INSERT INTO newsletters (subscribed_email) VALUES ('$email')";

    if ($db->query($sql) === TRUE) {
      ?>
               <script>
        Swal.fire({
          title: "عملیات موفق بود",
          text: "با موفقیت عضو خبرنامه شدید",
          icon: "success",
          confirmButtonText: "متوجه شدم",
        });
      
        </script>
<?php
    } else {
        echo "Error: " . $sql . "<br>" . $db->error;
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