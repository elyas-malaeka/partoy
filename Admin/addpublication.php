<?php require_once '../config/config.php'; ?>
<!doctype html>
<html lang="FA_IR" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> اضافه کردن ناشر - پرتوی اندیشه</title>
    <link href="../assets/Media/logo/logo.png" rel="shortcut icon">
    <link rel="stylesheet" href="../assets/css/Style.css">
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="../assets/svg/nucleo-icons.css" rel="stylesheet" />
   <link href="../assets/svg/nucleo-svg.css" rel="stylesheet" />
  <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<?php if(!isset($_SESSION['admin-login'])){ ?>
 <script>
   Swal.fire({
     title: "خطا",
     text: "برای دسترسی به اضافه کردن ناشر  باید وارد شوید",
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
<h2 style="text-align: center;"> اضافه نمودن ناشر</h2>
        <section class="py-sm-7 py-5 position-relative">
        <form id="publisher-form">

  <div class="form-group row">
    <label for="name" class="col-sm-3 col-form-label">نام انتشارات:</label>
    <div class="col-sm-9">
      <input type="text" class="form-control" id="name" name="name" required>
    </div>
  </div>

  <div class="form-group row">
    <label for="address" class="col-sm-3 col-form-label">آدرس:</label>
    <div class="col-sm-9">
      <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
    </div>
  </div>

  <div class="form-group row">
    <label for="website" class="col-sm-3 col-form-label">وب‌سایت:</label>
    <div class="col-sm-9">
      <input type="text" class="form-control" id="website" name="website" required>
    </div>
  </div>

  <div class="form-group row">
    <label for="logo" class="col-sm-3 col-form-label">لوگو:</label>
    <div class="col-sm-9">
      <input type="file" class="form-control-file" id="logo" name="logo" onchange="previewImage(event)" required>
      <div class="mt-2">
        <img id="logo-preview" src="#" alt="پیش‌نمایش لوگو" style="max-width: 200px; max-height: 200px; border-radius: 8px; display: none;" />
      </div>
    </div>
  </div>

  <div class="form-group row">
    <label for="founded_date" class="col-sm-3 col-form-label">تاریخ تأسیس:</label>
    <div class="col-sm-3">
      <input type="date" class="form-control" id="founded_date" name="founded_date" required>
    </div>
  </div>
  <div class="form-group row">
  <label for="specialization" class="col-sm-3 col-form-label">حوزه مربوطه:</label>
    <div class="col-sm-3">
      <input type="text" class="form-control" id="specialization" name="specialization" required>
    </div>
  </div>
  <div class="form-group row">
    <label for="contact_info" class="col-sm-3 col-form-label">اطلاعات تماس:</label>
    <div class="col-sm-9">
      <textarea class="form-control" id="contact_info" name="contact_info" rows="3" required></textarea>
    </div>
  </div>

  <button type="submit" class="btn btn-primary">ثبت</button>
</form>


        </section>
</div>
<script>
  function previewImage(event) {
    var imageInput = document.getElementById('logo');
    var imagePreview = document.getElementById('logo-preview');

    if (imageInput.files && imageInput.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        imagePreview.src = e.target.result;
        imagePreview.style.display = 'inline-block';
      }
      reader.readAsDataURL(imageInput.files[0]);
    } else {
      imagePreview.style.display = 'none';
    }
  }
</script>
</body>
</html>