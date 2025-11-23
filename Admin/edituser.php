<?php require_once '../config/config.php'; ?>
<!doctype html>
<html lang="FA_IR" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> ویرایش کاربران - پرتوی اندیشه</title>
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
     text: "برای ویرایش کاربران باید وارد شوید",
     icon: "warning",
     confirmButtonText: "وارد حساب شوید",
 });
 </script>
 <?php 
  header("Refresh: 2; url=login.php");
 exit();  } 
 ?>
 <?php
$username= $_GET['user_id'];
$getusername= mysqli_query($db,"SELECT * FROM users WHERE user_id='$username'");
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
        
          <div class="card-body">
            <div class="e-profile">
              <div class="row">
                <div class="col-12 col-sm-auto mb-3">
                  <div class="mx-auto" style="width: 140px;">
                  <div class="d-flex justify-content-center align-items-center rounded image-container" style="height: 140px;">
                  <div class="mt-n8 mt-md-n9 text-center">
                  
                  <?php if (!empty($user['photo'])) : ?>
        <img class="avatar avatar-xxl shadow-xl position-relative z-index-2" src="../assets/Media/photo_profile_user/<?php echo $getuser['photo']; ?>" alt="bruce" loading="lazy" style="width: 40px;border-radius: 25%;">
    <?php else : ?>
        <img class="avatar avatar-xxl shadow-xl position-relative z-index-2" src="../assets/Media/photo_profile_user/photo_default.png" alt="bruce" loading="lazy" style="width: 40px;border-radius: 25%;">
    <?php endif; ?>
</div>
                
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
  <form action="" method="post">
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
                  <form class="form" novalidate="" method="POST" action="#">
                    <div class="row">
                      <div class="col">
                        <div class="row">
                          <div class="col">
                            <div class="form-group">
                              <label>نام</label>
                              <input class="form-control" type="text" name="name" placeholder="نگار" value="<?php $user['last_name']?>" required>
                            </div>
                          </div>
                          <div class="col">
                            <div class="form-group">
                              <label>نام خانوادگی</label>
                              <input class="form-control" type="text" name="firstname" placeholder="مهدوی" value="<?php $user['first_name']?>" required>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col">
                            <div class="form-group">
                              <label>پست الکترونیک</label>
                              <input class="form-control" type="text" placeholder="info@negar.com" value="<?php $user['email']?>" name="email" required>
                            </div>
                          </div>
                          <div class="col">
                            <div class="form-group">
                              <label>نام کاربری</label>
                              <input class="form-control" type="text" name="username" placeholder="@negar" value="<?php $user['username']?>" required>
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
                              <input class="form-control" type="password" placeholder="••••••" name="paasnew"required>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col">
                            <div class="form-group">
                              <label>تایید <span class="d-none d-xl-inline">گذرواژه</span></label>
                              <input class="form-control" type="password" placeholder="••••••" name="canpaasnew" required></div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col d-flex justify-content-end">
                        <input type="submit" value="ثبت تغییرات"class="btn btn-primary" name="submiteuseredit">
                      </div>
                    </div>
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

<?php
$name_new = $_POST['name'] ?? null;
$firstname_new = $_POST['firstname'] ?? null;
$email_new = $_POST['email'] ?? null;

$paasinput_new = $_POST['paasinput_new'] ?? null;
$pass_new = !empty($paasinput_new) ? md5($paasinput_new) : null;
$conpass_new = $_POST['canpaasnew'] ?? null;
$image = $_POST['featured_image'] ?? null;
$username_new = isset($_POST['username']) ? $_POST['username'] : null;

if (!empty($username_new)) {

    $updateuser = mysqli_query($db, "UPDATE `users` SET 
    `username`='$username_new',
    `email`='$email_new',
    `photo`='$image',
    `password`='$conpass_new',
    `first_name`='$firstname_new',
    `last_name`='$name_new'");
} else {
   
}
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
</body>
</html>