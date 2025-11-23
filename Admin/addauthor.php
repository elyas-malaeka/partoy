<?php require_once '../config/config.php'; ?>
<!doctype html>
<html lang="FA_IR" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> اضافه کردن نویسنده - پرتوی اندیشه</title>
    <link href="../assets/Media/logo/logo.png" rel="shortcut icon">
    <link rel="stylesheet" href="../assets/css/Style.css">
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="../assets/svg/nucleo-icons.css" rel="stylesheet" />
   <link href="../assets/svg/nucleo-svg.css" rel="stylesheet" />
  <link id="pagestyle" href="../assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link href='https://cdn.jsdelivr.net/npm/froala-editor@latest/css/froala_editor.pkgd.min.css' rel='stylesheet' type='text/css' />
</head>
<body>
<?php if(!isset($_SESSION['admin-login'])){ ?>
 <script>
   Swal.fire({
     title: "خطا",
     text: "برای دسترسی به اضافه کردن نویسنده  باید وارد شوید",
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
<h2 style="text-align: center;"> اضافه نمودن نویسنده جدید</h2>
        <section class="py-sm-7 py-5 position-relative">
        <form id="author-form" role="form" action="#" method="POST">
  <div class="form-group row">
    <label for="name" class="col-sm-3 col-form-label">نام:</label>
    <div class="col-sm-9">
      <input type="text" class="form-control" id="name" name="name" required>
    </div>
  </div>

  <div class="form-group">
        <label for="description">بیوگرافی:</label>
        <textarea class="form-control" id="description" name="description" rows="5" placeholder="محتوا" ></textarea>
      </div>

  <div class="form-group row">
    <label for="website" class="col-sm-3 col-form-label">وب‌سایت:</label>
    <div class="col-sm-9">
      <input type="text" class="form-control" id="website" name="website" required>
    </div>
  </div>

  <div class="form-group row">
    <label for="image" class="col-sm-3 col-form-label">تصویر:</label>
    <div class="col-sm-9">
      <input type="file" class="form-control-file" id="image" name="image" onchange="previewImage(event)" required>
      <div class="mt-2">
        <img id="image-preview" src="#" alt="پیش‌نمایش تصویر" style="max-width: 200px; max-height: 200px; border-radius: 8px; display: none;" />
      </div>
    </div>
  </div>

  <div class="form-group row">
    <label for="birth_date" class="col-sm-3 col-form-label">تاریخ تولد:</label>
    <div class="col-sm-9">
      <input type="date" class="form-control" id="birth_date" name="birth_date" required>
    </div>
  </div>

  <div class="form-group row">
    <label for="nationality" class="col-sm-3 col-form-label">ملیت:</label>
    <div class="col-sm-9">
      <input type="text" class="form-control" id="nationality" name="nationality" required>
    </div>
  </div>

  <div class="form-group row">
    <label for="gender" class="col-sm-3 col-form-label">جنسیت:</label>
    <div class="col-sm-9">
      <select class="form-control" id="gender" name="gender" required>
        <option value="">انتخاب کنید</option>
        <option value="male">خانم </option>
        <option value="female">آقا</option>
      </select>
    </div>
  </div>

  <div class="form-group row">
    <label for="awards" class="col-sm-3 col-form-label">جوایز:</label>
    <div class="col-sm-9">
      <textarea class="form-control" id="awards" name="awards" rows="3" required></textarea>
    </div>
  </div>

  <div class="form-group row">
    <label for="social_media" class="col-sm-3 col-form-label">شبکه‌های اجتماعی:</label>
    <div class="col-sm-9">
      <textarea class="form-control" id="social_media" name="social_media" rows="3" required></textarea>
    </div>
  </div>

  <button type="submit" class="btn btn-primary">ثبت</button>
</form>
<?php
if(isset($_POST['submit'])) {

  $author_id = $_POST['author_id'];
  $name = $_POST['name'];
  $biography = $_POST['description'];
$website = $_POST['website'];
$birth_date = $_POST['birth_date'];
$nationality = $_POST['nationality'];
$gender = $_POST['gender'];
$awards = $_POST['awards'];
$social_media = $_POST['social_media'];
$image = $_FILES['image']['name'];
$image_tmp = $_FILES['image']['tmp_name'];
move_uploaded_file($image_tmp, "مسیر_ذخیره_تصاویر/$image");
$sql = $query=mysqli_query($db,"INSERT INTO authors (name, description, website, image, birth_date, nationality, gender, awards, social_media) VALUES ('$name', '$biography', '$website', '$image', '$birth_date', '$nationality', '$gender', '$awards', '$social_media')");

    if ($update_result) {
?>
  <script>
      Swal.fire({
        title: "موفقیت",
        text: "نویسنده با موفقیت ویرایش شد",
        icon: "success",
        confirmButtonText: "متوجه شدم",
      });
    </script>
  <?php
  } else {
  ?>
    <script>
      Swal.fire({
        title: "خطا",
        text: "ویرایش نویسنده با خطا مواجه شد",
        icon: "error",
        confirmButtonText: "متوجه شدم",
      });
    </script>
<?php
  }
} 

?>


<script>
  function previewImage(event) {
    var imageInput = document.getElementById('image');
    var imagePreview = document.getElementById('image-preview');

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
        </section>
</div>
</body>
</html>