<?php

include 'config.php';

session_start();

$admin_id = $_SESSION['email2'];

if(!isset($admin_id)){
   header('location:login.php');
}

if (isset($_POST['update_order'])) {
    $order_update_id = isset($_POST['order_id']) ? $_POST['order_id'] : '';
    $update_payment = isset($_POST['update_payment']) ? $_POST['update_payment'] : '';
    
    if (!empty($order_update_id) && !empty($update_payment)) {
        mysqli_query($conn, "UPDATE `orders` SET payment_status = '$update_payment' WHERE id = '$order_update_id'") or die('query failed');
        
        echo "<script>alert('payment status has been updated!')</script>";
    } else {
        echo "<script>alert('Error: Both order_id and update_payment are required.')</script>";
    }
}

if(isset($_GET['delete'])){
   $delete_id = $_GET['delete'];
   mysqli_query($conn, "DELETE FROM `orders` WHERE id = '$delete_id'") or die('query failed');
   header('location:order.php');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Title -->
    <title>Order | Admin dashboard</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <!-- Favicon -->
    <link rel="shortcut icon" href="public/img/favicon.png">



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

  .delbtn {
    appearance: none;
  background-color: red;
  border: 1px solid rgba(27, 31, 35, .15);
  border-radius: 6px;
  box-shadow: rgba(27, 31, 35, .1) 0 1px 0;
  box-sizing: border-box;
  color: #fff;
  cursor: pointer;
  display: inline-block;
  font-family: -apple-system,system-ui,"Segoe UI",Helvetica,Arial,sans-serif,"Apple Color Emoji","Segoe UI Emoji";
  font-size: 14px;
  font-weight: 600;
  line-height: 20px;
  padding: 6px 16px;
  position: relative;
  text-align: center;
  text-decoration: none;
  user-select: none;
  -webkit-user-select: none;
  touch-action: manipulation;
  vertical-align: middle;
  white-space: nowrap;

    
  }

  .delbtn:hover,
  .delbtn:focus {
    text-decoration: underline;
  
    color: white; 
    box-shadow: #222 1px 0 10px;
    
  }

  .ebtn{
  appearance: none;
  background-color: #FFCC00;
  border: 1px solid rgba(27, 31, 35, .15);
  border-radius: 6px;
  box-shadow: rgba(27, 31, 35, .1) 0 1px 0;
  box-sizing: border-box;
  color: #fff;
  cursor: pointer;
  display: inline-block;
  font-family: -apple-system,system-ui,"Segoe UI",Helvetica,Arial,sans-serif,"Apple Color Emoji","Segoe UI Emoji";
  font-size: 14px;
  font-weight: 600;
  line-height: 20px;
  padding: 6px 16px;
  position: relative;
  text-align: center;
  text-decoration: none;
  user-select: none;
  -webkit-user-select: none;
  touch-action: manipulation;
  vertical-align: middle;
  white-space: nowrap;
}

.ebtn:hover,
  .ebtn:focus {
    
    text-decoration: none;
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
            <section>
                <div class="container mx-auto mt-4">
                    <div class="row">
                        <?php  
         $select_products = mysqli_query($conn, "SELECT * FROM `orders` ORDER BY id DESC;
         ") or die('query failed');
         if(mysqli_num_rows($select_products) > 0){
            while($fetch_orders = mysqli_fetch_assoc($select_products)){
      ?>
                        <div class="col-md-3" >
                            <form method="POST" action="#">
                                <div class="card" style="width: 16rem; height: auto;  ">
                                    <div class="card-body">

                                        <p> <b> User Id :</b> <span>
                                                <?php echo $fetch_orders['User_Id']; ?>
                                            </span> </p>
                                            <hr style="border: 1px solid; color: red;" >
                                        <p> <b> Placed On :</b> <span>
                                                <?php echo $fetch_orders['placed_on']; ?>
                                            </span> </p>
                                            <hr style="border: 1px solid ; color:#FFCC00">
                                        <p> <b> Name :</b> <span>
                                                <?php echo $fetch_orders['name']; ?>
                                            </span> </p>
                                            <hr style="border: 1px solid red;" >
                                        <p> <b> Email : </b><span>
                                                <?php echo $fetch_orders['email']; ?>
                                            </span> </p>
                                            <hr style="border: 1px solid ; color:#FFCC00">
                                        <p> <b> Address :</b> <span>
                                                <?php echo $fetch_orders['address']; ?>
                                            </span> </p>
                                            <hr style="border: 1px solid red;" >
                                        <p> <b> Total Products :</b> <span>
                                                <?php echo $fetch_orders['total_products']; ?>
                                            </span> </p>
                                            <hr style="border: 1px solid ; color:#FFCC00" >
                                        <p> <b> Total Price :</b> <span>$
                                                <?php echo $fetch_orders['total_price']; ?>/-
                                            </span> </p>
                                            
                                        <form method="post">
                                            <input type="hidden" name="order_id"
                                                value="<?php echo $fetch_orders['id']; ?>">
                                            <select class="form-control" name="update_payment">
                                                
                                                <option value="" selected disabled>
                                                    <?php echo $fetch_orders['payment_status']; ?>
                                                </option>
                                                <option  value="pending">Pending</option>
                                                <option value="completed">Completed</option>
                                                <option value="cancelled">Cancelled</option>
                                            </select><br><br>




                                            <div>
                                                <input type="submit" value="Update" name="update_order"
                                                    class="ebtn">
                                                <a class="delbtn" href="order.php?delete=<?php echo $fetch_orders['id']; ?>"
                                                    onclick="return confirm('delete this order?');"
                                                    class="delete-btn">Delete</a>
                                            </div>
                                        </form>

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

</body>

</html>