<?php require_once '../config/config.php'; ?>
<!doctype html>
<html lang="FA_IR" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>  ایجاد پست - پرتوی اندیشه</title>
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
     text: "برای ایجاد پست  باید وارد شوید",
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
                  
                        
                        <a href="../config/loguot-admin.php">  <input type="submit" class="btn btn-sm  bg-gradient-info  mb-0 me-1" value="مشاهده  فروشگاه" name="logout"></a>
                      
                        
                      
                      
                      
                      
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
<h2 style="text-align: center;"> ایجاد پست</h2>
        <section class="py-sm-7 py-5 position-relative">
        <form id="post-form" role="form" action="#" method="POST">
  <div class="row">
    <div class="col-md-8">
      <div class="form-group">
        <label for="title">عنوان</label>
        <input type="text" class="form-control" id="title" name="title" placeholder="عنوان پست" >
      </div>
      <div class="form-group">
        <label for="content">محتوا</label>
        <textarea class="form-control" id="content" name="content" rows="15" placeholder="محتوای پست" ></textarea>
      </div>
      <div class="form-group">
        <label for="slug">نامک (Slug)</label>
        <input type="text" class="form-control" id="slug" name="slug" placeholder="نامک پست" >
      </div>
      <div class="form-group">
        <label for="meta_description">توضیحات متا</label>
        <textarea class="form-control" id="meta_description" name="meta_description" rows="3" placeholder="توضیحات متا پست" ></textarea>
      </div>
    </div>
    <div class="col-md-4">
      <div class="form-group">
    <?php
    $sqlaut = "SELECT post_authors_id,name FROM post_authors";
    $resultaut = mysqli_query($db, $sqlaut);
    echo '<div class="form-group">
  <label for="author">نویسنده:</label>
  <select class="form-control" id="author" name="author">
    <option>نویسنده مقاله را انتخاب کنید</option>';

  
while ($rowaut = mysqli_fetch_assoc($resultaut)) {
  $post_authors_id = $rowaut['post_authors_id'];
  $post_authors = $rowaut['name'];
  if (!empty($getprd['post_authors_id'])) {
    $selected = ($getprd['post_authors_id'] == $post_authors_id) ? 'selected' : '';
  } else {
    $selected = '';
  }
  echo '<option value="' . $post_authors_id . '" ' . $selected . '>' . $post_authors . '</option>';
}echo '</select> </div>';?>
</div>
      </div>
      <div class="col-md-4">
      <div class="form-group">
    <?php
    $sqlcat_post = "SELECT category_post_id,name FROM post_categories";
    $resultaut = mysqli_query($db, $sqlcat_post);
    echo '<div class="form-group">
  <label for="post_categories">دسته بندی:</label>
  <select class="form-control" id="post_categories" name="post_categories">
    <option>دسته بندی مقاله را انتخاب کنید</option>';

  
while ($rowaut = mysqli_fetch_assoc($resultaut)) {
  $category_post_id = $rowaut['category_post_id'];
  $post_categories = $rowaut['name'];
  if (!empty($getprd['category_post_id'])) {
    $selected = ($getprd['category_post_id'] == $category_post_id) ? 'selected' : '';
  } else {
    $selected = '';
  }
  echo '<option value="' . $category_post_id . '" ' . $selected . '>' . $post_categories . '</option>';
}echo '</select> </div>';?>
</div>
      </div>
      <div class="form-group">
        <label for="publication_date">تاریخ انتشار</label>
        <input type="datetime-local" class="form-control" id="publication_date" name="publication_date" >
      </div>
      <div class="form-group">
        <label for="featured_image">تصویر شاخص</label>
        <input type="file" class="form-control-file" id="featured_image" name="featured_image" onchange="previewImage(event)" >
        <div class="mt-2">
          <img id="featured-image-preview" src="#" alt="پیش‌نمایش تصویر شاخص" style="max-width: 100%; max-height: 300px; border-radius: 8px; display: none;" />
        </div>
      </div>
      <div class="form-group">
        <div class="custom-control custom-checkbox">
          <input type="checkbox" class="custom-control-input" id="is_featured" name="is_featured">
          <label class="custom-control-label" for="is_featured">پست شاخص</label>
        </div>
      </div>
    </div>
  </div>
  <input name="newposts" type="submit" class="btn btn-primary" value="انتشار پست">
</form>
<?php
if(isset($_POST['newposts'])){
  $nameـPost=$_POST['title'];
  $content=$_POST['content'];
  $slug=$_POST['slug'];
  $meta_description=$_POST['meta_description'];
  $author=$_POST['author'];
  //$category=$_POST['category_id'];'$category'category_id
  $image=$_POST['featured_image'];
  $newpost = mysqli_query( $db,"INSERT INTO posts (title,content,slug,meta_description,author,featured_image)
  VALUES ('$nameـPost', '$content', '$slug', '$meta_description', '$author', '$image')");
if ($newpost) {
  ?>
  <script>
    Swal.fire({
      title: "عملیات موفق بود",
      text: "پست مورد نظر با موفقیت منتشر شد",
      icon: "success",
      confirmButtonText: "متوجه شدم",
    });
  </script>
  <?php
}else{
  ?>
<script>
    Swal.fire({
      title: "خطا",
      text: "انتشار پست با خطا رو به رو شد است.",
      icon: "error",
      confirmButtonText: "متوجه شدم",
    });
</script>
<?php
  }}
?>
        </section>
</div>
<script>
  function previewImage(event) {
    var imageInput = document.getElementById('featured_image');
    var imagePreview = document.getElementById('featured-image-preview');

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