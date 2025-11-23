<?php require_once 'config/config.php'; ?>
<?php
$user_id= $_GET['user_id'];
$query_user = mysqli_query($db,"SELECT * FROM users WHERE user_id=$user_id");
$getusr = mysqli_fetch_assoc($query_user); 
?>
<!doctype html>
<html lang="FA_IR" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ویرایش پروفایل کاربری - پرتوی اندیشه</title>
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

  <Style>
    .image-container {
  width: 150px;
  height: 350px;
  overflow: hidden;
}

.image-container img {
  object-fit: cover;
  width: 100%;
  height: 100%;
}

  </Style>
</head>

<body>
<?php if(!isset($_SESSION['user-login'])){ ?>
 
<script>
  Swal.fire({
    title: "خطا",
    text: "برای ویرایش پروفایل خود باید وارد حساب خود بشوید",
    icon: "warning",
    confirmButtonText: "وارد حساب شوید",
});
</script>
<?php 
 header("Refresh: 2; url=sign-in.php");
exit();  } 
?>
<?php
$username_email = $_SESSION['user-login'];
$getusername= mysqli_query($db,"SELECT * FROM users WHERE username='$username_email' OR email='$username_email'");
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
    <br><br><br>

    

    <header>
        <div class="page-header min-height-400" style="background-image: url('assets/Media/photo-bg/dan.jpg');" loading="lazy">
          <span class="mask bg-gradient-dark opacity-8"></span>
        </div>
    </header>

<div class="card card-body  shadow-blur mx-3 mx-md-4 mt-n6 mb-4"  >
    <section class="py-sm-7 py-5 position-relative">
    
          <div class="card-body">
            <div class="e-profile">
              <div class="row">
                <div class="col-12 col-sm-auto mb-3">
                  <div class="mx-auto" style="width: 140px;">
                  <div class="d-flex justify-content-center align-items-center rounded image-container" style="height: 140px;">
  <img id="featured-image-preview"<?php echo 'src="' . (!empty($user['photo']) ? 'assets/Media/photo_profile_user/' . $user['photo'] : 'assets/Media/photo_profile_user/photo_default.png') . '" '; ?>  alt="پیش‌نمایش تصویر" style="max-width: 100%; max-height: 300px; border-radius: 8px;" />
  <span style="color: rgb(166, 168, 170); font: bold 8pt Arial;"></span>
</div>

                  </div>
                </div>
                <div class="col d-flex flex-column flex-sm-row justify-content-between mb-3">
                  <div class="text-center text-sm-left mb-2 mb-sm-0">
                    <h4 class="pt-sm-2 pb-1 mb-0 text-nowrap" style="text-align: right;"><?php echo $user['last_name']; ?> <?php echo $user['first_name']; ?></h4>
                    <p class="mb-0"style="text-align: right;"><?php echo $user['username']; ?>@</p>
                
                    <div class="form-group">
  <label for="featured_image">
    <span class="btn btn-primary" id="featured_image_label"><i class="fa fa-fw fa-camera"></i> بارگذاری تصویر</span>
  </label>
  <form class="form" novalidate="" method="POST" action="edituser.php">
  <input type="file" class="d-none" id="featured_image" name="featured_image" onchange="previewImage(event)" required>
  </form>
  <div class="mt-2">
    <img id="featured-image-preview" src="" alt="پیش‌نمایش تصویر شاخص" style="max-width: 100%; max-height: 300px; border-radius: 8px; display: none;">
  </div>
</div>

<script>
fetch('/get-image.php?id=123')
  .then(response => response.json())
  .then(data => {
    if (data.imageUrl) {
      document.getElementById('featured-image-preview').src = data.imageUrl;
    } else {
      document.getElementById('featured-image-preview').src = 'https://www.freepik.com/free-photos-vectors/placeholder';
    }
  });
document.getElementById('featured_image').onchange = function(event) {
  const file = event.target.files[0];
  const reader = new FileReader();
  reader.onload = function(event) {
    document.getElementById('featured-image-preview').src = event.target.result;
  };
  reader.readAsDataURL(file);
};
</script>
                  </div>
                  </div>
                </div>
              </div>
              <div class="tab-content pt-3">
                <div class="tab-pane active">
                <form class="form" novalidate="" method="POST" action="edituser.php">
                    <div class="row">
                      <div class="col">
                        <div class="row">
                          <div class="col">
                            <div class="form-group">
                              <label>نام</label>
                              <input class="form-control" type="text" name="name" placeholder="نگار" value="<?php echo $getusr['last_name']?>" required>
                            </div>
                          </div>
                          <div class="col">
                            <div class="form-group">
                              <label>نام خانوادگی</label>
                              <form class="form" novalidate="" method="POST" action="edituser.php">
                              <input class="form-control" type="text" name="firstname" placeholder="مهدوی" value="<?php echo $getusr['first_name']?>" required>
                              </form>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col">
                            <div class="form-group">
                              <label>پست الکترونیک</label>
                              <form class="form" novalidate="" method="POST" action="edituser.php">
                              <input class="form-control" type="text" placeholder="info@negar.com" name="email"value="<?php echo $getusr['email']?>" required>
                              </form>
                            </div>
                          </div>
                          <div class="col">
                            <div class="form-group">
                              <label>نام کاربری</label>
                              <form class="form" novalidate="" method="POST" action="edituser.php">
                              <input class="form-control" type="text" name="username" placeholder="@negar" value="<?php echo $getusr['username']?>" required>
                              </form>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-12 col-sm-6 mb-3">
                        <div class="mb-2"><b>جایگزینی گذرواژه</b></div>
                        <div class="row">
                          <div class="col">
                            <div class="form-group">
                              <label>گذرواژه جدید</label>
                              <form class="form" novalidate="" method="POST" action="edituser.php">
                              <input class="form-control" type="password" placeholder="••••••" name="paasnew"required>
                              </form>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col">
                            <div class="form-group">
                              <label>تایید <span class="d-none d-xl-inline">گذرواژه</span></label>
                              <form class="form" novalidate="" method="POST" action="edituser.php">
                              <input class="form-control" type="password" placeholder="••••••" name="canpaasnew" required></div>
                              </form>
                            </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col d-flex justify-content-end">
                      <form class="form" novalidate="" method="POST" action="edituser.php">
                        <input type="submit" value="ثبت تغییرات"class="btn btn-primary" name="submiteuseredit">
                       </form>
                      </div>
                    </div>
                   
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

<?php
  $nameـnew=$_POST['name'] ?? null;
  $firstname_new=$_POST['firstname'] ?? null;
  $email_new=$_POST['email'] ?? null;
  $username_new=$_POST['username'] ?? null;
  $pass_new=md5($_POST['paasnew'] ?? null) ;
  $conpass_new=md5($_POST['canpaasnew']?? null) ;
  $image=$_POST['featured_image'];
$updateuser = mysqli_query($db, "UPDATE `users` SET 
`username`='$username_new',
`email`='$email_new',
`photo`='$image',
`password`='$conpass_new',
`first_name`='$firstname_new',
`last_name`='$name_new'");
if(isset($_POST['submiteuseredit'])){
  if( $pass_new != $conpass_new){
  ?>
<script>
    Swal.fire({
      title: "خطا",
      text: "گذرواژگان برابر نیستند.",
      icon: "error",
      confirmButtonText: "متوجه شدم",
    });
</script>
<?php
   exit;}}
  ?>
<?php
if (isset($_POST['submiteuseredit'])) {
  if ($updateuser) {
    echo "<script>";
    echo "Swal.fire({
      title: 'عملیات موفق بود',
      text: 'تغییرات صفحه کاربری شما با موفقیت ثبت شد.',
      icon: 'success',
      confirmButtonText: 'متوجه شدم',
    });";
    echo "</script>";
  } else {
    echo "<script>";
    echo "Swal.fire({
      title: 'خطا',
      text: 'ثبت تغییرات با خطا مواجه شد.',
      icon: 'error',
      confirmButtonText: 'متوجه شدم',
    });";
    echo "</script>";
  }
}
?>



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