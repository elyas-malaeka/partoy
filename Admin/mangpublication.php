<?php require_once '../config/config.php'; ?>
<?php
$query_books = mysqli_query($db,"SELECT * FROM publishers");
?>
<!doctype html>
<html lang="FA_IR" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> ناشران - پرتوی اندیشه</title>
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
     text: "برای دسترسی به ناشران باید وارد شوید",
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
<h2 style="text-align: center;"> مدیریت ناشران </h2>

    <section class="py-sm-7 py-5 position-relative">
    <div class="row justify-content-center" dir="rtl">
      <div class="col-lg-10"><form action="" method="post">
      <div class="row">
        
      <input class="form-control  w-auto me-2 mb-0 h-100" placeholder="جست و جو...." type="text" dir="text-align: right;">
        <input type="submit" name="" class="btn bg-gradient-primary w-auto me-2" value="جست و جو کنید">
       </form>

         <div class="col-auto"> <pre>                               </pre>
        </div>
        <div class="col-auto order-last">
            <form action="" method="post">
            <a  class="btn bg-gradient-info w-auto me-2" href="addpublication.php">افزدون ناشر جدید</a>
            <input type="submit" name="dlsqluser" class="btn bg-gradient-dark w-auto me-2" value="دانلود فایل sql">
            <input type="submit" name="dlcsvuser" class="btn bg-gradient-dark w-auto me-2" value="دانلود فایل csv">
            <input type="submit" name="dljsonuser" class="btn bg-gradient-dark w-auto me-2" value="دانلود فایل json">
            
            </form>
        </div>
        <?php
        
          if(isset($_POST['dlsqluser'])) {
             
          };
          if(isset($_POST['dlcsvuser'])) {

          };
          if(isset($_POST['dljsonuser'])) {
             
          }
          ?>
      </div>
        <div class="card">
          <div class="table-responsive">
            <table class="table align-items-center mb-0">
            <thead>
  <tr style="
    font-size: 15px;
    color: rgba(10,10,10,0.9);
    text-align:center;">
    <th class="font-weight-bolder ">کد </th>
    <th class="font-weight-bolder ">نام انتشارات</th>
    <th class="font-weight-bolder text-right">وبسایت</th>
    <th class="font-weight-bolder text-right">راه ارتباطی</th>
    <th class="font-weight-bolder text-right">تاریخ ایجاد</th>
    <th class="font-weight-bolder text-right">کنش</th>
  </tr>
</thead>
<?php
            $getuser = mysqli_fetch_assoc($query_books); 
              while($getuser= mysqli_fetch_array($query_books)){
  
              ?>
<tbody style="
    font-size: 10px;
    color: black;
    text-align:center;">
  <tr>
    <td>
      <div class="d-flex px-2 py-1 ">
      <div>
          <img src="../assets/Media/logo-entesharat/<?php echo $getuser['logo']; ?>" class="avatar avatar-sm me-3" style="width: 15px;">
      </div><pre>    </pre>
        <div class="d-flex flex-column justify-content-center">
        
          <h6 class="mb-0 text-xs text-right"><?php echo $getuser['publisher_id']; ?></h6>
        </div>
        
      </div>
    </td>
    <td>
      <p class="text-xs font-weight-bold mb-0 text-right"><?php echo $getuser['name']?></p>
    </td>
    <td class="align-middle text-center text-sm text-right">
    <p class="text-xs font-weight-bold mb-0 text-right"><?php echo $getuser['website']?></p>
    </td>
    <td class="align-middle text-center text-sm text-right">
    <p class="text-xs font-weight-bold mb-0 text-right"><?php echo $getuser['contact_info']?></p>
    </td>
    <td class="align-middle text-center text-right">
      <span class="text-secondary text-xs font-weight-bold"><?php echo $getuser['founded_date']?></span>
    </td>
    <td class="align-middle text-right">
    <?php echo '<input type="submit" value="ویرایش" href="#!" class="btn btn-success" data-toggle="tooltip" data-original-title="Edituser" id="Edituser">'?>
      <?php echo '<input type="submit" style="width: 50%;" value="حذف" class="btn btn-warning " data-toggle="tooltip" data-original-title="deleteuser" name="deleteuser" id="deleteuser">'?>
       </td>
  </tr>
</tbody>
<?php

};
$query_user = mysqli_query($db, "SELECT publisher_id FROM publishers");
 if (isset($_POST['deleteuser'])) {
  $publisher = $getuser['publisher_id'];
        $deleteuser = mysqli_query($db, "DELETE FROM publishers WHERE publisher_id = $publisher ");
        ?>
        <script>
             Swal.fire({
               title: "عملیات موفق بود",
               text: "نشر مورد نظر با موفقیت حذف شد",
               icon: "success",
               confirmButtonText: "متوجه شدم",
             });
           </script>
           
           <?php } else { ?>
       <script>
       Swal.fire({
         title: "خطا",
         text: "حذف انتشارات با خطا موجه شده است",
         icon: "warning",
         confirmButtonText: "متوجه شدم",
     });
     </script>
     <?php 
    } 
  ?>

            </table>
          </div>
        </div>
      </div>
    </div>
    </section>
</div>
</body>
</html>