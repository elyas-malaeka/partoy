<?php require_once '../config/config.php'; ?>
<?php
$product_id = $_GET['product_id'];
$query_book = mysqli_query($db,"SELECT * FROM books WHERE book_id = '$product_id' ");
$getprd = mysqli_fetch_assoc($query_book); 
?>
<!doctype html>
<html lang="FA_IR" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> ویرایش محصول - پرتوی اندیشه</title>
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
     text: "برای ویرایش محصول  باید وارد شوید",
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
<h2 style="text-align: center;">ویرایش کتاب <?php echo $getprd['title']?> </h2>
        <section class="py-sm-7 py-5 position-relative">
        <form role="form" action="#" method="POST" enctype="multipart/form-data">
  <div class="row">

    <div class="col-md-6">
      <div class="form-group">
        <label for="title">عنوان:</label>
        <input type="text" class="form-control" id="title" name="title" value="<?php echo $getprd['title']?>" >
      </div>
    </div>
  <div class="col-md-6">
    <?php
    $sqlaut = "SELECT author_id,name FROM authors";
    $resultaut = mysqli_query($db, $sqlaut);
    echo '<div class="form-group">
  <label for="author">نویسنده:</label>
  <select class="form-control" id="author" name="author" value="' . $getprd['author_id'] . '">
    <option value=""></option>';

  
while ($rowaut = mysqli_fetch_assoc($resultaut)) {
  $author_id = $rowaut['author_id'];
  $author_name = $rowaut['name'];
  if (!empty($getprd['author_id'])) {
    $selected = ($getprd['author_id'] == $author_id) ? 'selected' : '';
  } else {
    $selected = '';
  }
  echo '<option value="' . $author_id . '" ' . $selected . '>' . $author_name . '</option>';
}echo '</select> </div>';?>
</div>

    <div class="col-md-6">
      <div class="form-group">
        <label for="isbn">شابک:</label>
        <input type="text" class="form-control" id="isbn" name="isbn" value="<?php echo $getprd['isbn']?>">
      </div>
    </div>
    <div class="col-md-6">
    <?php
    $sqlpub = "SELECT publisher_id,name FROM publishers";
    $resultpub = mysqli_query($db, $sqlpub);
    echo '<div class="form-group">
  <label for="publishers">ناشر:</label>
  <select class="form-control" id="publishers" name="publishers" value="' . $getprd['publisher_id'] . '">
    <option value=""></option>';

  
while ($rowpub = mysqli_fetch_assoc($resultpub)) {
  $publisher_id = $rowpub['publisher_id'];
  $publisher_name = $rowpub['name'];
  if (!empty($getprd['publisher_id'])) {
    $selected = ($getprd['publisher_id'] == $publisher_id) ? 'selected' : '';
  } else {
    $selected = '';
  }
  echo '<option value="' . $publisher_id . '" ' . $selected . '>' . $publisher_name . '</option>';
}echo '</select> </div>';?>
</div>
      

  <div class="row">
    <div class="col-md-6">
      <div class="form-group">
        <label for="publication_date">تاریخ انتشار:</label>
        <input type="date" class="form-control" id="publication_date" name="publication_date" value="<?php echo $getprd['publication_date']?>" >
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label for="price">قیمت:</label>
        <input type="number" class="form-control" id="price" name="price" step="0.01" value="<?php echo $getprd['price']?>">
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6">
      <div class="form-group">
        <label for="discount_price">قیمت تخفیف‌دار:</label>
        <input type="number" class="form-control" id="discount_price" name="discount_price" step="0.01" value="<?php echo $getprd['discount_price']?>">
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label for="stock">موجودی:</label>
        <input type="number" class="form-control" id="stock" name="stock"  value="<?php echo $getprd['stock']?>">
      </div>
    </div>
    <div class="col-md-6">
    <?php
    $sqlcat = "SELECT category_id,name FROM categories";
    $resultcat = mysqli_query($db, $sqlcat);
    echo '<div class="form-group">
  <label for="category">دسته بندی:</label>
  <select class="form-control" id="category" name="category" value="' . $getprd['category_id'] . '">
    <option value=""></option>';

  
while ($rowcat = mysqli_fetch_assoc($resultcat)) {
  $categoryId = $rowcat['category_id'];
  $categoryName = $rowcat['name'];

  if (!empty($getprd['category_id'])) {
    $selected = ($getprd['category_id'] == $categoryId) ? 'selected' : '';
  } else {
    $selected = '';
  }

  echo '<option value="' . $categoryId . '" ' . $selected . '>' . $categoryName . '</option>';
}

echo '</select>
</div>';
    ?>

    

  </div>

  <div class="form-group">
        <label for="description">محتوا</label>
        <textarea class="form-control" id="description" name="description" rows="15" placeholder="محتوا"value="" ><?php echo $getprd['description']?></textarea>
      </div>
      <br>
      
    <div class="col-12 col-sm-auto mb-3">
    <div class="mx-auto" >
    <div class="d-flex justify-content-center align-items-center rounded image-container" >
    <img id="featured-image-preview"src="../assets/Media/photo-book/<?php echo $getprd['image'];?>" alt="پیش‌نمایش تصویر" style="max-width: 100%; max-height: 300px; border-radius: 8px;" />
    <span style="color: rgb(166, 168, 170); font: bold 8pt Arial;"></span>
    </div></div></div>
    <div class="form-group">
    <label for="featured_image">
    <br>
    <span class="btn btn-primary" id="featured_image_label"><i class="fa fa-fw fa-camera"></i> بارگذاری تصویر</span>
  </label>
  <input type="file" class="d-none" id="featured_image" name="featured_image" onchange="previewImage(event)">
  <div class="mt-2">
    <img id="featured-image-preview" src="" alt="پیش‌نمایش تصویر " style="max-width: 100%; max-height: 300px; border-radius: 8px; display: none;">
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
      <div class="col-md-6">
      <input name="updprd" type="submit" class="btn btn-primary" value="ثبت">
    </div>

</form>
<?php
if(isset($_POST['updprd'])){
  $book_id=$getprd['book_id'];
  $name_prd=$_POST['title'];
  $isbn=$_POST['isbn'];
  $author=$_POST['author'];
  $publishers=$_POST['publishers'];
  $publication_date=$_POST['publication_date'];
  $price=$_POST['price'];
  $discount_price=$_POST['discount_price'];
  $stock=$_POST['stock'];
  $description=$_POST['description'];
  $image=$_POST['featured_image'];
  $category=$_POST['category'];
  $updprd = mysqli_query( $db,"
  UPDATE `books` SET `title`='$name_prd',`author_id`='$author',
  `isbn`='$isbn',`publisher_id`='$publishers',`publication_date`='$publication_date',`price`='$price',
  `discount_price`='$discount_price',`description`='$description',`image`='$image',`category_id`='$category',`stock`='$stock' WHERE book_id ='$book_id'");
if ($updprd) {
  ?>
  <script>
    Swal.fire({
      title: "عملیات موفق بود",
      text: "محصول مورد نظر با موفقیت ویرایش شد",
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
      text: "ویرایش محصول مورد نظر با خطا رو به رو شده دوباره تلاش کنید.",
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

</body>
</html>