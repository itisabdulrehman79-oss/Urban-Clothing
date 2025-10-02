<?php 
include 'config.php';

session_start();

$admin_id = $_SESSION['email2'];

if(!isset($admin_id)){
   header('location: login.php');
}
?>
<?php
error_reporting(0);
include ('config.php');

if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    
    $delete_image_query = mysqli_query($conn, "SELECT image FROM products WHERE id = '$delete_id'") or die('query failed 2');
    $fetch_delete_image = mysqli_fetch_assoc($delete_image_query);
    unlink('uploaded_img/'.$fetch_delete_image['image']);
    mysqli_query($conn, "DELETE FROM products WHERE id = '$delete_id'") or die('query failed3');
    
 header('Location: addprod.php');

 }
 
 if(isset($_POST['update_product'])){
 
    $update_p_id = $_POST['update_p_id'];
    $update_name = $_POST['update_name'];
    $update_price = $_POST['update_price'];
 
    $updateSelC = $_POST['CategoryId'];
    $updateSelProc = $_POST['CategoryId2'];
    mysqli_query($conn, "UPDATE `products` SET name = '$update_name', price = '$update_price' ,Category_Id = '$updateSelC', procat_id = '$updateSelProc' WHERE id = '$update_p_id'") or die('query failed 4');
 
    $update_image = $_FILES['update_image']['name'];
    $update_image_tmp_name = $_FILES['update_image']['tmp_name'];
    $update_image_size = $_FILES['update_image']['size'];
    $update_folder = 'uploaded_img/'.$update_image;
    $update_old_image = $_POST['update_old_image'];
 
    if(!empty($update_image)){
       if($update_image_size > 2000000){
          $message[] = 'image file size is too large';
       }else{
          mysqli_query($conn, "UPDATE `products` SET image = '$update_image' WHERE id = '$update_p_id'") or die('query failed 4');
          move_uploaded_file($update_image_tmp_name, $update_folder);
          unlink('uploaded_img/'.$update_old_image);
       }
    }
    
    echo "<script>alert('Product Updated')</script>";
    
    echo '<script type="text/javascript">window.location.href = "http://localhost/uc/admin/addprod.php";</script>';


 
 }


?>
<?php


if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $SelC = $_POST['Category_Id'];
    $SelProc = $_POST['Category_Id2'];
    $image_size = $_FILES['image']['size'];
    // Get the base64-encoded image data
    $base64Image = $_POST['croppedImage'];

    // Decode the base64 image data
    $decodedImage = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64Image));

    // Folder to store uploaded images
    $folderPath = 'uploaded_img/';
    $file = uniqid() . '.jpg';

    // Save the decoded image data to a file
    file_put_contents($folderPath . $file, $decodedImage);
    $select_product_name = mysqli_query($conn, "SELECT name FROM `products` WHERE name = '$name'") or die('query failed 1');

    if(mysqli_num_rows($select_product_name) > 0){
        echo "<script>alert('product name already exist')</script>";
       
    }
    else{
    // After moving the decoded image file, update the database with the file name
    $query2 = "INSERT INTO products(name, price, image, Category_id, procat_id) VALUES ('$name', '$price', '$file', '$SelC', '$SelProc')";
    $run2 = mysqli_query($conn, $query2);

    if($run2){
        if($image_size > 2000000){
           echo "<script>alert('image size is too large')</script>";
           
        }else{
           move_uploaded_file($image_tmp_name, $image_folder);
           echo "<script>alert('product added successfully!')</script>";
        }
     }
     else{
        echo "<script>alert('product added failed!')</script>";
        
     }
}
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Title -->
    <title>Add Products | Admin dashboard</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <!-- Favicon -->
    <link rel="shortcut icon" href="public/img/favicon.png">


    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" />
    <link href="cropperjs/cropper.min.css" rel="stylesheet" type="text/css" />

    <!-- Template -->
    <link rel="stylesheet" href="public/graindashboard/css/graindashboard.css">
</head>
<style>
    :root {
        --gradient: linear-gradient(to left top, #DD2476 10%, #FF512F 90%) !important;
    }

    body {
        background: #ffffff;
    }

    .card {
        background: #ffffff;
        border: 1px solid #000000;
        margin-bottom: 2rem;
    }

    .btn {
        border: 1px solid;
        border-image-slice: 1;

        text-decoration: none;
        transition: all .4s ease;
    }

    .btn:hover,
    .btn:focus {

        border: 1px solid #fff !important;
        box-shadow: #222 1px 0 10px;
        text-decoration: underline;
    }


    .wrapper {
        margin-top: 80px;
        margin-bottom: 80px;
    }

    .form-signin {
        max-width: 380px;
        padding: 15px 35px 45px;
        margin: 0 auto;
        background-color: #fff;
        border: 1px solid rgba(0, 0, 0, 0.1);

        .form-signin-heading,
        .checkbox {
            margin-bottom: 30px;
        }

        .checkbox {
            font-weight: normal;
        }

        .form-control {
            position: relative;
            font-size: 16px;
            height: auto;
            padding: 10px;
            @include box-sizing(border-box);

            &:focus {
                z-index: 2;
            }
        }

        input[type="text"] {
            margin-bottom: -1px;
            border-bottom-left-radius: 0;
            border-bottom-right-radius: 0;
        }

        input[type="password"] {
            margin-bottom: 20px;
            border-top-left-radius: 0;
            border-top-right-radius: 0;
        }
    }
</style>

<body class="has-sidebar has-fixed-sidebar-and-header">
    <!-- Header -->
    <header class="header bg-body">
        <nav class="navbar flex-nowrap p-0">
            <div class="navbar-brand-wrapper d-flex align-items-center col-auto">
                <!-- Logo For Mobile View -->
                <a class="navbar-brand navbar-brand-mobile" href="index.php">
                    <img class="img-fluid w-100" src="public/img/logo-mini.png" alt="Graindashboard">
                </a>
                <!-- End Logo For Mobile View -->

                <!-- Logo For Desktop View -->
                <a class="navbar-brand navbar-brand-desktop" href="index.php">
                    <img class="side-nav-show-on-closed" src="public/img/logo-mini.png" alt="Graindashboard"
                        style="width: auto; height: 33px;">
                    <img class="side-nav-hide-on-closed" src="public/img/logo.png" alt="Graindashboard"
                        style="width: auto; height: 33px;">
                </a>
                <!-- End Logo For Desktop View -->
            </div>

            <div class="header-content col px-md-3">
                <div class="d-flex align-items-center">
                    <!-- Side Nav Toggle -->
                    <a class="js-side-nav header-invoker d-flex mr-md-2" href="#" data-close-invoker="#sidebarClose"
                        data-target="#sidebar" data-target-wrapper="body">
                        <i class="gd-align-left"></i>
                    </a>
                    <!-- End Side Nav Toggle -->

                    <!-- User Notifications -->
                    <div class="dropdown ml-auto">
                        <a id="notificationsInvoker" class="header-invoker" href="#" aria-controls="notifications"
                            aria-haspopup="true" aria-expanded="false" data-unfold-event="click"
                            data-unfold-target="#notifications" data-unfold-type="css-animation"
                            data-unfold-duration="300" data-unfold-animation-in="fadeIn"
                            data-unfold-animation-out="fadeOut">
                            <span
                                class="indicator indicator-bordered indicator-top-right indicator-primary rounded-circle"></span>
                            <i class="gd-bell"></i>
                        </a>

                        <div id="notifications"
                            class="dropdown-menu dropdown-menu-center py-0 mt-4 w-18_75rem w-md-22_5rem unfold-css-animation unfold-hidden"
                            aria-labelledby="notificationsInvoker" style="animation-duration: 300ms;">
                            <div class="card">
                                <div class="card-header d-flex align-items-center border-bottom py-3">
                                    <h5 class="mb-0">Notifications</h5>
                                    <a class="link small ml-auto" href="#">Clear All</a>
                                </div>

                                <div class="card-body p-0">
                                    <div class="list-group list-group-flush">
                                        <div class="list-group-item list-group-item-action">
                                            <div class="d-flex align-items-center text-nowrap mb-2">
                                                <i class="gd-info-alt icon-text text-primary mr-2"></i>
                                                <h6 class="font-weight-semi-bold mb-0">New Update</h6>
                                                <span class="list-group-item-date text-muted ml-auto">just now</span>
                                            </div>
                                            <p class="mb-0">
                                                Order <strong>#10000</strong> has been updated.
                                            </p>
                                            <a class="list-group-item-closer text-muted" href="#"><i
                                                    class="gd-close"></i></a>
                                        </div>
                                        <div class="list-group-item list-group-item-action">
                                            <div class="d-flex align-items-center text-nowrap mb-2">
                                                <i class="gd-info-alt icon-text text-primary mr-2"></i>
                                                <h6 class="font-weight-semi-bold mb-0">New Update</h6>
                                                <span class="list-group-item-date text-muted ml-auto">just now</span>
                                            </div>
                                            <p class="mb-0">
                                                Order <strong>#10001</strong> has been updated.
                                            </p>
                                            <a class="list-group-item-closer text-muted" href="#"><i
                                                    class="gd-close"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End User Notifications -->
                    <!-- User Avatar -->
                    <div class="dropdown mx-3 dropdown ml-2">
                        <a id="profileMenuInvoker" class="header-complex-invoker" href="#" aria-controls="profileMenu"
                            aria-haspopup="true" aria-expanded="false" data-unfold-event="click"
                            data-unfold-target="#profileMenu" data-unfold-type="css-animation"
                            data-unfold-duration="300" data-unfold-animation-in="fadeIn"
                            data-unfold-animation-out="fadeOut">
                            <?php 
                                $em_query = "SELECT Username FROM admin WHERE Email = '$admin_id'";

                                $row232 = mysqli_query($conn,$em_query);
                                 
                                while ($data = mysqli_fetch_assoc($row232)){
                                    $nnname = $data['Username'];
                                    $charArray = str_split($nnname);
                                   
?>
                            <span class="mr-md-2 avatar-placeholder">
                                <?php echo $charArray[0] ?>
                            </span>
                            <span class="d-none d-md-block">
                                <?php echo $data['Username']?>
                            </span>
                            <?php }     ?>
                            <i class="gd-angle-down d-none d-md-block ml-2"></i>
                        </a>

                        <ul id="profileMenu"
                            class="unfold unfold-user unfold-light unfold-top unfold-centered position-absolute pt-2 pb-1 mt-4 unfold-css-animation unfold-hidden fadeOut"
                            aria-labelledby="profileMenuInvoker" style="animation-duration: 300ms;">
                            <li class="unfold-item">
                                <a class="unfold-link d-flex align-items-center text-nowrap" href="#">
                                    <span class="unfold-item-icon mr-3">
                                        <i class="gd-user"></i>
                                    </span>
                                    My Profile
                                </a>
                            </li>
                            <li class="unfold-item unfold-item-has-divider">
                                <a class="unfold-link d-flex align-items-center text-nowrap" href="logout.php">
                                    <span class="unfold-item-icon mr-3">
                                        <i class="gd-power-off"></i>
                                    </span>
                                    Sign Out
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!-- End User Avatar -->
                </div>
            </div>
        </nav>
    </header>
    <!-- End Header -->

    <main class="main">
        <!-- Sidebar Nav -->
        <aside id="sidebar" class="js-custom-scroll side-nav">
            <ul id="sideNav" class="side-nav-menu side-nav-menu-top-level mb-0">
                <!-- Title -->
                <li class="sidebar-heading h6">Dashboard</li>
                <!-- End Title -->

                <!-- Product -->
                <li class="side-nav-menu-item side-nav-has-menu">
                    <a class="side-nav-menu-link media align-items-center" href="#" data-target="#subUsers">
                        <span class="side-nav-menu-icon d-flex mr-3">
                            <i class="gd-shopping-cart-full"></i>
                        </span>
                        <span class="side-nav-fadeout-on-closed media-body">Products</span>
                        <span class="side-nav-control-icon d-flex">
                            <i class="gd-angle-right side-nav-fadeout-on-closed"></i>
                        </span>
                        <span class="side-nav__indicator side-nav-fadeout-on-closed"></span>
                    </a>

                    <!-- Products: subProducts -->
                    <ul id="subUsers" class="side-nav-menu side-nav-menu-second-level mb-0">
                        <li class="side-nav-menu-item">
                            <a class="side-nav-menu-link" href="addprod.php">Add Products</a>
                        </li>
                        <li class="side-nav-menu-item">
                            <a class="side-nav-menu-link" href="addcate.php">Add Categories</a>
                        </li>
                        <li class="side-nav-menu-item">
                            <a class="side-nav-menu-link" href="addprocate.php">Add Product Categories</a>
                        </li>
                    </ul>
                    <!-- End Products: subProducts -->
                </li>
                <!-- End Products -->

                <!-- Order -->
                <li class="side-nav-menu-item">
                    <a class="side-nav-menu-link media align-items-center" href="order.php">
                        <span class="side-nav-menu-icon d-flex mr-3">
                        <i class="gd-shopping-cart"></i>                        </span>
                        <span class="side-nav-fadeout-on-closed media-body">Order</span>
                    </a>
                </li>
                <!-- Order -->
                <!-- Settings -->
                <li class="side-nav-menu-item">
                    <a class="side-nav-menu-link media align-items-center" href="settings.php">
                        <span class="side-nav-menu-icon d-flex mr-3">
                            <i class="gd-settings"></i>
                        </span>
                        <span class="side-nav-fadeout-on-closed media-body">Settings</span>
                    </a>
                </li>
                <!-- End Settings -->
            </ul>
        </aside>
        <!-- End Sidebar Nav -->



        <div class="content">
            <!-- Add Product Form Start -->

            <div class="container">
                <div class="wrapper">
                    <form method="POST" class="form-signin" enctype="multipart/form-data">
                        <h2 class="form-signin-heading">Add Product</h2>
                        <input type="text" class="form-control" name="name" placeholder="Product Name" required="" />
                        <br>
                        <input type="number" class="form-control" name="price" placeholder="Product Price"
                            required="" />
                        <br>
                        <?php
      $query = "SELECT * FROM categories";
      $result = mysqli_query($conn, $query);
      
      // Create an HTML select dropdown
      echo '<select class="form-control mb-4" name="Category_Id" required=""> id="Category_Id" ';
      echo "<option disabled selected value=''>Select Category</option>";
      
      $query = "SELECT * FROM categories";
         $result = mysqli_query($conn, $query);
      
         while ($row = mysqli_fetch_assoc($result)) {
            $cat_id = $row['id'];
         $cat_name = $row['name'];
          echo '<option  value="'.$cat_id.'">'.$cat_name.'</option>';
      }
    
      echo '</select>';


      $query2 = "SELECT * FROM procat";
      $result2 = mysqli_query($conn, $query2);
      
      // Create an HTML select dropdown
      echo '<select class="form-control" name="Category_Id2" required=""> id="Category_Id2" ';
      echo "<option disabled selected value=''>Select Category</option>";
      
      $query2 = "SELECT * FROM procat";
         $result2 = mysqli_query($conn, $query2);
      
         while ($row = mysqli_fetch_assoc($result2)) {
            $procat_id = $row['id'];
         $procat_name = $row['name'];
          echo '<option value="'.$procat_id.'">'.$procat_name.'</option>';
      }
      
      echo '</select>';


?>
                        <br>
                        <input type="file" class="form-control image" name="image"
                            accept="image/jpg, image/jpeg, image/png">
                            
                        <br>
                        <input class="btn btn-lg btn-primary btn-block" value="ADD" name="add" type="submit">
                    </form>
                </div>
            </div>



        </div>
        <div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel">Crop image</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="img-container">
                            <div class="row">
                                <div class="col-md-8">
                                    <!--  default image where we will set the src via jquery-->
                                    <img id="image">
                                </div>
                                <div class="col-md-4">
                                    <div class="preview"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary" id="crop">Crop</button>
                    </div>
                </div>
            </div>
        </div>
    

            <style type="text/css">
                img {
                    display: block;
                    max-width: 100%;
                }

                .preview {
                    overflow: hidden;
                    width: 160px;
                    height: 160px;
                    margin: 10px;
                    border: 1px solid red;
                }
            </style>
            <!-- Add Product Form End -->



</body>

</html>



<section>


    <div class="container mx-auto mt-4">
        <div class="row">
            <?php  
         $select_products = mysqli_query($conn, "SELECT * FROM `products`") or die('query failed');
         if(mysqli_num_rows($select_products) > 0){
            while($fetch_products = mysqli_fetch_assoc($select_products)){
      ?>
            <div class="col-md-3">
                <form method="POST" action="#">
                    <div class="card" style="width: 16rem;">
                        <img src="uploaded_img/<?php echo $fetch_products['image']?>" class="card-img-top" alt="...">
                        <div class="card-body">

                            <h3>
                                <?php echo $fetch_products['name']; ?>
                            </h3>
                            <h4 class="product-price"><span>PKR</span>
                                <?php echo $fetch_products['price']; ?>
                            </h4>
                            <a name="update" href="addprod.php?update=<?php echo $fetch_products['id']; ?>"
                                class="btn mr-2"><i class="fas fa-link"></i> Update</a>
                            <a name="delete" href="addprod.php?delete=<?php echo $fetch_products['id']; ?>"
                                onclick="return confirm('delete this product?');" class="btn "><i
                                    class="fab fa-github"></i> Delete</a>
                        </div>
                    </div>
                </form>
            </div>

            <?php
					}
      }else{
         echo "<script>alert('No Products Added Yet!')</script>";
      }
      ?>



        </div>
    </div>
</section>
<section>
    <?php
      if(isset($_GET['update'])){
         $update_id = $_GET['update'];
         $update_query = mysqli_query($conn, "SELECT * FROM products WHERE id = '$update_id'") or die('query failed');
         if(mysqli_num_rows($update_query) > 0){
            while($fetch_update = mysqli_fetch_assoc($update_query)){
   ?>
    <form method="POST" class="form-signin" enctype="multipart/form-data">
        <input type="hidden" name="update_p_id" value="<?php echo $fetch_update['id']; ?>">
        <input type="hidden" name="update_old_image" value="<?php echo $fetch_update['image']; ?>">
        <img src="uploaded_img/<?php echo $fetch_update['image'];  ?>" width="100%" alt="">

        <input type="text" class="form-control" name="update_name" value="<?php echo $fetch_update['name']; ?>"
            placeholder="Product Name" required="" />
        <br>
        <input type="number" class="form-control" name="update_price" placeholder="Product Price"
            value="<?php echo $fetch_update['price']; ?>" required="" />
        <br>
        <input type="file" class="form-control" name="update_image" accept="image/jpg, image/jpeg, image/png">
        <br>
        <?php
                    echo '<select class="form-control mb-4" name="CategoryId" required=""> id="Category_Id" ';
      echo "<option disabled selected value=''>Select Category</option>";
      
      $query2 = "SELECT * FROM categories";
         $result2 = mysqli_query($conn, $query2);
      
         while ($row2 = mysqli_fetch_assoc($result2)) {
            $cat_id2 = $row2['id'];
         $cat_name2 = $row2['name'];
          echo '<option  value="'.$cat_id2.'">'.$cat_name2.'</option>';
      }
    
      echo '</select>';
      

      echo '<select class="form-control mb-4" name="CategoryId2" required=""> id="Category_Id" ';
      echo "<option disabled selected value=''>Select Category</option>";
      
      $query3 = "SELECT * FROM procat";
         $result3 = mysqli_query($conn, $query3);
      
         while ($row3 = mysqli_fetch_assoc($result3)) {
            $cat_id3 = $row3['id'];
         $cat_name3 = $row3['name'];
          echo '<option  value="'.$cat_id3.'">'.$cat_name3.'</option>';
      }
    
      echo '</select>';
      ?>
        <input type="submit" value="update" name="update_product" class="btn">
        <input type="Reset" value="cancel" id="close-update" class="option-btn">
    </form>
    <?php
         }
      }
      }
      else{
         echo '<script>document.querySelector(".edit-product-form").style.display = "none";</script>';
      }
   ?>
</section>






<?php  
         include 'footer.php';
     ?>

</div>
</main>
<script>
    let navbar = document.querySelector('.header .navbar');
    let accountBox = document.querySelector('.header .account-box');

    document.querySelector('#menu-btn').onclick = () => {
        navbar.classList.toggle('active');
        accountBox.classList.remove('active');
    }

    document.querySelector('#user-btn').onclick = () => {
        accountBox.classList.toggle('active');
        navbar.classList.remove('active');
    }

    window.onscroll = () => {
        navbar.classList.remove('active');
        accountBox.classList.remove('active');
    }

    document.querySelector('#close-update').onclick = () => {
        document.querySelector('.edit-product-form').style.display = 'none';
        window.location.href = 'admin_products.php';
    }
</script>

<script src="public/graindashboard/js/graindashboard.js"></script>
<script src="public/graindashboard/js/graindashboard.vendor.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
<script src="cropperjs/cropper.min.js" type="text/javascript"></script>
<script>

    var bs_modal = $('#modal');
    var image = document.getElementById('image');
    var cropper, reader, file;

    $("body").on("change", ".image", function (e) {
        var files = e.target.files;
        var done = function (url) {
            image.src = url;
            bs_modal.modal('show');
        };

        if (files && files.length > 0) {
            file = files[0];

            if (URL) {
                done(URL.createObjectURL(file));
            } else if (FileReader) {
                reader = new FileReader();
                reader.onload = function (e) {
                    done(reader.result);
                };
                reader.readAsDataURL(file);
            }
        }
    });

    bs_modal.on('shown.bs.modal', function () {
        cropper = new Cropper(image, {
            aspectRatio: 1,
            viewMode: 3,
            preview: '.preview'
        });
    }).on('hidden.bs.modal', function () {
        cropper.destroy();
        cropper = null;
    });

    $("#crop").click(function () {
        canvas = cropper.getCroppedCanvas({
            width: 500,
            height: 500,
        });

        canvas.toBlob(function (blob) {
            url = URL.createObjectURL(blob);
            var reader = new FileReader();
            reader.readAsDataURL(blob);
            reader.onloadend = function () {
                var base64data = reader.result;
                // Set the cropped image data to a hidden input field
                $('form').append('<input type="hidden" name="croppedImage" value="' + base64data + '">');
                // Show the upload button
                $('#submitBtn').show();
                bs_modal.modal('hide');
            };
        });
    });

</script>

</body>

</html>