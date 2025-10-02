<?php 
include 'config.php';

session_start();

$admin_id = $_SESSION['email2'];




if(!isset($admin_id)){
   header('location: login.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Title -->
    <title>Dashboard | Admin Urban CLothing</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <!-- Favicon -->
    <link rel="shortcut icon" href="public/img/favicon.png">


<!--===============================================================================================-->
<link rel="stylesheet" type="text/css" href="fonts/iconic/css/material-design-iconic-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/linearicons-v1.0.0/icon-font.min.css">
<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
    <!-- DEMO CHARTS -->
    <link rel="stylesheet" href="public/demo/chartist.css">
    <link rel="stylesheet" href="public/demo/chartist-plugin-tooltip.css">
    <link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">


    <!-- Template -->
    <link rel="stylesheet" href="public/graindashboard/css/graindashboard.css">

</head>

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
                                                Order <strong>#568</strong> has been updated.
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
                            <!--img class="avatar rounded-circle mr-md-2" src="#" alt="John Doe"-->
                            <?php 
                                $em_query = "SELECT Username FROM admin WHERE Email = '$admin_id'";

                                $row232 = mysqli_query($conn,$em_query);
                                 
                                while ($data = mysqli_fetch_assoc($row232)){
                                    $nnname = $data['Username'];
                                    $charArray = str_split($nnname);
                                   
?>
                            <span class="mr-md-2 avatar-placeholder"> <?php echo $charArray[0] ?></span>
                            <span class="d-none d-md-block"><?php echo $data['Username']?></span>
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
                
            </ul>
        </aside>
        <!-- End Sidebar Nav -->

        <div class="content">
            <div class="py-4 px-3 px-md-4">

                <div class="mb-3 mb-md-4 d-flex justify-content-between">
                    <div class="h3 mb-0">Dashboard</div>
                </div>

                <div class="row">
                    <div class="col-md-6 col-xl-4 mb-3 mb-md-4">
                        <!-- Card -->
                        <div class="card h-100">
                            <div class="card-header d-flex">
                                <h5 class="h6 font-weight-semi-bold text-uppercase mb-0">Inventory Stock</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="media align-items-center px-3 px-md-4 mb-3 mb-md-4">
                                    <div class="media-body">
                                        <h4 class="h3 lh-1 mb-2">$25,312.24</h4>
                                        <p class="small text-muted mb-0">
                                            +$5,213.38 <span class="text-success mx-1">+10.23%</span> This Month
                                        </p>
                                    </div>
                                </div>

                                <div class="js-area-chart chart--points-invisible chart--labels-hidden position-relative"
                                    data-series='[
                             [
                               {"meta":"Items","value":"700"},
                               {"meta":"Items","value":"520"},
                               {"meta":"Items","value":"470"},
                               {"meta":"Items","value":"580"},
                               {"meta":"Items","value":"380"},
                               {"meta":"Items","value":"600"},
                               {"meta":"Items","value":"707"},
                               {"meta":"Items","value":"400"},
                               {"meta":"Items","value":"301"},
                               {"meta":"Items","value":"530"},
                               {"meta":"Items","value":"600"},
                               {"meta":"Items","value":"403"},
                               {"meta":"Items","value":"550"},
                               {"meta":"Items","value":"400"},
                               {"meta":"Items","value":"300"},
                               {"meta":"Items","value":"700"},
                               {"meta":"Items","value":"630"}
                             ]
                           ]' data-height="115" data-high="1000" data-chart-padding='{"top": 5}'
                                    data-is-hide-area="true" data-line-colors='["#8069f2"]' data-line-dasharrays='[0,0]'
                                    data-line-width='["2px","2px"]' data-is-line-smooth='[false]' data-fill-opacity="1"
                                    data-fill-colors='["#8069f2"]' data-stroke-dash-array-axis-y="4"
                                    data-is-show-tooltips="true"
                                    data-tooltip-custom-class="chart-tooltip chart-tooltip--sections-blocked chart-tooltip__meta--text-muted small text-white text-nowrap p-2"
                                    data-tooltip-currency="In Stock " data-is-show-points="true"
                                    data-point-custom-class='chart__point--donut chart__point--border-xs border-primary rounded-circle'
                                    data-point-dimensions='{"width":15,"height":15}'></div>
                            </div>
                        </div>
                        <!-- End Card -->
                    </div>
                    <div class="col-md-6 col-xl-4 mb-3 mb-md-4">
                        <!-- Card -->
                        <div class="card h-100">
                            <div class="card-header d-flex">
                                <h5 class="h6 font-weight-semi-bold text-uppercase mb-0">Orders History</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="media align-items-center px-3 px-md-4 mb-3 mb-md-4">
                                    <div class="media-body">
                                        <h4 class="h3 lh-1 mb-2">$6,926.32</h4>
                                        <p class="small text-muted mb-0">
                                            +$570.5 <span class="text-success mx-1">+2.31%</span> This Month
                                        </p>
                                    </div>
                                </div>

                                <div class="js-area-chart chart chart--axis-x chart--points-invisible position-relative chart--labels-hidden"
                                    data-series='[
                             [
                               {"meta":"Orders","value":"40"},
                               {"meta":"Orders","value":"42"},
                               {"meta":"Orders","value":"45"},
                               {"meta":"Orders","value":"80"},
                               {"meta":"Orders","value":"70"},
                               {"meta":"Orders","value":"70"},
                               {"meta":"Orders","value":"40"},
                               {"meta":"Orders","value":"20"},
                               {"meta":"Orders","value":"20"},
                               {"meta":"Orders","value":"35"},
                               {"meta":"Orders","value":"35"},
                               {"meta":"Orders","value":"32"},
                               {"meta":"Orders","value":"32"},
                               {"meta":"Orders","value":"35"},
                               {"meta":"Orders","value":"40"},
                               {"meta":"Orders","value":"50"},
                               {"meta":"Orders","value":"50"},
                               {"meta":"Orders","value":"80"},
                               {"meta":"Orders","value":"80"},
                               {"meta":"Orders","value":"90"},
                               {"meta":"Orders","value":"90"},
                               {"meta":"Orders","value":"100"},
                               {"meta":"Orders","value":"100"},
                               {"meta":"Orders","value":"80"},
                               {"meta":"Orders","value":"80"}
                             ]
                           ]' data-height="115" data-high="115" data-is-line-smooth='[false]' data-line-width='["1px"]'
                                    data-line-colors='["#8069f2"]' data-fill-opacity=".3"
                                    data-is-fill-colors-gradient="true" data-fill-colors='[
                             ["rgba(128,105,242,.7)","rgba(255,255,255,.6)"]
                           ]' data-is-show-tooltips="true" data-is-tooltips-append-to-body="true"
                                    data-tooltip-custom-class="chart-tooltip chart-tooltip--sections-blocked chart-tooltip__meta--text-muted small text-white p-2"
                                    data-tooltip-currency="Qty " data-is-show-points="true"
                                    data-point-custom-class='chart__point--donut chart__point--border-xxs border-primary rounded-circle'
                                    data-point-dimensions='{"width":8,"height":8}'></div>

                            </div>
                        </div>
                        <!-- End Card -->
                    </div>
                    <div class="col-md-6 col-xl-4 mb-3 mb-md-4">
                        <!-- Card -->
                        <div class="card h-100">
                            <div class="card-header d-flex">
                                <h5 class="h6 font-weight-semi-bold text-uppercase mb-0">Marketing</h5>
                            </div>
                            <div class="card-body pt-0">
                                <h4 class="h2 lh-1 mb-2">+15,870.98 USD</h4>

                                <p class="mb-3 mb-md-4">Total Income</p>

                                <div class="d-flex align-items-center">
                                    <div>
                                        <strong class="d-block mb-3">Conversion Rate</strong>

                                        <div class="d-flex align-items-center text-muted mb-2">
                                            <span
                                                class="indicator indicator-lg indicator-primary rounded-circle mr-2"></span>
                                            <small>AdWords</small>
                                        </div>

                                        <div class="d-flex align-items-center text-muted">
                                            <span
                                                class="indicator indicator-lg bg-semi-lighter rounded-circle mr-2"></span>
                                            <small>Facebook</small>
                                        </div>
                                    </div>

                                    <div class="js-donut-chart position-relative d-flex ml-auto"
                                        style="width: 120px; height: 120px;" data-series='[
                               {"meta":"AdWords - ","value":78},
                               {"meta":"Facebook - ","value":22}
                             ]' data-border-width="8" data-start-angle="0" data-fill-colors='["#8069f2","#eeeef1"]'
                                        data-is-show-tooltips="true" data-tooltip-currency="%"
                                        data-is-tooltip-currency-reverse="true"
                                        data-tooltip-custom-class="chart-tooltip chart-tooltip--none-triangle chart-tooltip--centered chart-tooltip--black small text-white text-nowrap px-2 py-1">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Card -->
                    </div>
                    <div class="col-md-6 col-xl-4 mb-3 mb-xl-4">
                        <!-- Widget -->
                        <div class="card flex-row align-items-center p-3 p-md-4">
                            <div class="icon icon-lg bg-soft-primary rounded-circle mr-3">
                                <i class="gd-bar-chart icon-text d-inline-block text-primary"></i>
                            </div>
                            <div>
                                <h4 class="lh-1 mb-1">75%</h4>
                                <h6 class="mb-0">Conversion Rate</h6>
                            </div>
                            <i class="gd-arrow-up icon-text d-flex text-success ml-auto"></i>
                        </div>
                        <!-- End Widget -->
                    </div>

                    <div class="col-md-6 col-xl-4 mb-3 mb-xl-4">
                        <!-- Widget -->
                        <div class="card flex-row align-items-center p-3 p-md-4">
                            <div class="icon icon-lg bg-soft-secondary rounded-circle mr-3">
                                <i class="gd-wallet icon-text d-inline-block text-secondary"></i>
                            </div>
                            <div>
                                <h4 class="lh-1 mb-1">$18,000.00</h4>
                                <h6 class="mb-0">Total Sales</h6>
                            </div>
                            <i class="gd-arrow-down icon-text d-flex text-danger ml-auto"></i>
                        </div>
                        <!-- End Widget -->
                    </div>

                    <div class="col-md-6 col-xl-4 mb-3 mb-xl-4">
                        <!-- Widget -->
                        <div class="card flex-row align-items-center p-3 p-md-4">
                            <div class="icon icon-lg bg-soft-warning rounded-circle mr-3">
                                <i class="gd-money icon-text d-inline-block text-warning"></i>
                            </div>
                            <div>
                                <h4 class="lh-1 mb-1">$10,000.00</h4>
                                <h6 class="mb-0">Net Revenue</h6>
                            </div>
                            <i class="gd-arrow-up icon-text d-flex text-success ml-auto"></i>
                        </div>
                        <!-- End Widget -->
                    </div>

                </div>

                <div class="row">
                    <div class="col-md-6 col-xl-4 mb-3 mb-md-4">
                        <!-- Card -->
                        <div class="card h-100">
                            <div class="card-header d-flex">
                                <h5 class="h6 font-weight-semi-bold text-uppercase mb-0">Balance</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="border-bottom p-3 p-md-4 mt-3 pb-md-6">
                                    <div class="js-bar-chart position-relative" style="height: 160px;" data-series="[
                               [160,160,160,160,160,160,160,160,160,160,160,160],
                               [92,97,124,137,97,124,46,97,90,97,111,90],
                               [69,47,69,53,45,94,34,31,68,73,83,68]
                             ]" data-height="160" data-high="160" data-low="0" data-distance="20" data-stroke-width="5"
                                        data-stroke-color='["#e0f6fc","#a0eee7","#8069f2"]' data-is-stack-bars="true"
                                        data-is-show-axis-x="false" data-is-show-axis-y="false"
                                        data-is-show-label-axis-x="false" data-is-show-label-axis-y="false"
                                        data-is-stroke-rounded="true" data-is-show-tooltips="true" data-postfix="%"
                                        data-tooltip-custom-class="chart-tooltip chart-tooltip--black small text-white px-2 py-1">
                                    </div>
                                </div>

                                <div class="border-bottom media align-items-center p-3">
                                    <div class="media-body d-flex align-items-center mr-2">
                                        <span>Expenses</span>
                                        <span class="ml-auto">$393.15</span>
                                    </div>

                                    <i class="gd-arrow-down icon-text icon-text-xs d-flex text-danger ml-auto"></i>
                                </div>

                                <div class="media align-items-center p-3">
                                    <div class="media-body d-flex align-items-center mr-2">
                                        <span>Profit</span>
                                        <span class="ml-auto">$7,040.87</span>
                                    </div>

                                    <i class="gd-arrow-up icon-text icon-text-xs d-flex text-success ml-auto"></i>
                                </div>
                            </div>
                        </div>
                        <!-- End Card -->
                    </div>
                    <div class="col-md-6 col-xl-4 mb-3 mb-md-4">
                        <!-- Card -->
                        <div class="card h-100">
                            <div class="card-header d-flex">
                                <h5 class="h6 font-weight-semi-bold text-uppercase mb-0">Available Balance</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="border-bottom text-center p-3 p-md-4 pb-md-6">
                                    <div class="js-donut-chart position-relative d-flex mx-auto mb-3 mb-md-4"
                                        style="width: 130px; height: 130px;" data-series="[65,35]"
                                        data-border-width="12" data-slice-margin="2" data-start-angle="0"
                                        data-fill-colors='["#8069f2","#0cdcB9"]' data-is-show-tooltips="true"
                                        data-tooltip-currency="%" data-is-tooltip-currency-reverse="true"
                                        data-tooltip-custom-class="chart-tooltip chart-tooltip--triangle-right chart-tooltip--black small text-white px-2 py-1 mt-5 ml-n5">
                                    </div>

                                    <div class="small text-muted">Total Balance â‰ˆ 32,754.56 USD</div>
                                </div>

                                <div class="border-bottom media align-items-center p-3">
                                    <div class="media-body d-flex align-items-center mr-2">
                                        <span>Cash</span>
                                        <span class="ml-auto">$13,380.25</span>
                                    </div>

                                    <i class="gd-arrow-up icon-text icon-text-xs d-flex text-success ml-auto"></i>
                                </div>

                                <div class="media align-items-center p-3">
                                    <div class="media-body d-flex align-items-center mr-2">
                                        <span>Bank Account</span>
                                        <span class="ml-auto">$19,432.80</span>
                                    </div>

                                    <i class="gd-arrow-up icon-text icon-text-xs d-flex text-success ml-auto"></i>
                                </div>
                            </div>
                        </div>
                        <!-- End Card -->
                    </div>
                    <div class="col-lg-6 col-xl-4 mb-3 mb-lg-4">
                        <!-- Card -->
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="h6 text-uppercase font-weight-semi-bold mb-0">Recent Transactions</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="border-top p-3 px-md-4 mx-0">
                                    <div class="row justify-content-between small mb-2">
                                        <div class="col">
                                            <span class="text-primary mr-3">TOK</span>

                                            <span class="mr-1">$3,320.98</span>
                                            <i class="gd-arrow-left text-success mr-3"></i>
                                        </div>

                                        <div class="col-auto text-muted">
                                            3h ago
                                        </div>
                                    </div>

                                    Balance update
                                </div>
                                <div class="border-top p-3 px-md-4 mx-0">
                                    <div class="row justify-content-between small mb-2">
                                        <div class="col">
                                            <span class="text-primary mr-3">NYC</span>

                                            <span class="mr-1">$4,320.98</span>
                                            <i class="gd-arrow-left text-success mr-3"></i>
                                        </div>

                                        <div class="col-auto text-muted">
                                            5h ago
                                        </div>
                                    </div>

                                    Balance update
                                </div>
                                <div class="border-top p-3 px-md-4 mx-0">
                                    <div class="row justify-content-between small mb-2">
                                        <div class="col">
                                            <span class="text-primary mr-3">NYC</span>

                                            <span class="mr-1">$3,320.98</span>
                                            <i class="gd-arrow-right text-danger mr-3"></i>
                                        </div>

                                        <div class="col-auto text-muted">
                                            7h ago
                                        </div>
                                    </div>
                                    Marketing Expenses
                                </div>
                                <div class="border-top p-3 px-md-4 mx-0">
                                    <div class="row justify-content-between small mb-2">
                                        <div class="col">
                                            <span class="text-primary mr-3">NYC</span>

                                            <span class="mr-1">$1,320.98</span>
                                            <i class="gd-arrow-left text-success mr-3"></i>
                                        </div>

                                        <div class="col-auto text-muted">
                                            12h ago
                                        </div>
                                    </div>

                                    Balance update
                                </div>

                            </div>
                        </div>
                        <!-- End Card -->
                    </div>

                    <div class="col-md-6 col-xl-4 mb-3 mb-md-4">
                        <!-- Card -->
                        <div class="card flex-row align-items-center p-3 p-md-4">
                            <div>
                                <h5 class="lh-1 mb-0">Orers</h5>
                                <small>125 (+5)</small>
                            </div>
                            <div class="js-area-chart chart--points-invisible chart--labels-hidden py-1 ml-auto"
                                data-series='[
                           [
                            {"value":"25"},
                            {"value":"35"},
                            {"value":"10"},
                            {"value":"40"},
                            {"value":"20"}
                           ]
                         ]' data-width="100" data-height="40" data-high="40" data-is-line-smooth='["simple"]'
                                data-line-width='["1px"]' data-line-colors='["#0cdcB9"]' data-fill-opacity=".3"
                                data-is-fill-colors-gradient="true" data-fill-colors='[
                           ["rgba(28,240,221,.6)","rgba(255,255,255,.6)"]
                         ]' data-is-show-tooltips="true" data-is-tooltips-append-to-body="true"
                                data-tooltip-custom-class="chart-tooltip chart-tooltip--none-triangle d-flex align-items-center small text-white p-2 mt-5 ml-5"
                                data-tooltip-badge-markup='<span class="indicator indicator-sm bg-secondary rounded-circle mr-1"></span>'
                                data-is-show-points="true" data-point-custom-class='chart__point--hidden'
                                data-point-dimensions='{"width":8,"height":8}'></div>
                        </div>
                        <!-- End Card -->
                    </div>

                    <div class="col-md-6 col-xl-4 mb-3 mb-md-4">
                        <!-- Card -->
                        <div class="card flex-row align-items-center p-3 p-md-4">
                            <div>
                                <h5 class="lh-1 mb-0">Visitors</h5>
                                <small>1,450 (+325)</small>
                            </div>
                            <div class="js-area-chart chart--points-invisible chart--labels-hidden py-2 ml-auto"
                                data-series='[
                           [
                             {"value":"40"},
                             {"value":"40"},
                             {"value":"40"},
                             {"value":"25"},
                             {"value":"30"},
                             {"value":"35"},
                             {"value":"50"},
                             {"value":"35"},
                             {"value":"35"},
                             {"value":"35"},
                             {"value":"30"},
                             {"value":"30"},
                             {"value":"40"},
                             {"value":"35"},
                             {"value":"35"},
                             {"value":"55"},
                             {"value":"50"},
                             {"value":"45"},
                             {"value":"60"},
                             {"value":"70"},
                             {"value":"80"}
                           ]
                         ]' data-width="100" data-height="40" data-high="100" data-is-line-smooth='[false]'
                                data-line-width='["1px"]' data-line-colors='["#8069f2"]' data-fill-opacity=".3"
                                data-is-fill-colors-gradient="true" data-fill-colors='[
                           ["rgba(128,105,242,.7)","rgba(255,255,255,.6)"]
                         ]' data-is-show-tooltips="true" data-is-tooltips-append-to-body="true"
                                data-tooltip-custom-class="chart-tooltip chart-tooltip--none-triangle d-flex align-items-center small text-white p-2 mt-5 ml-5"
                                data-tooltip-badge-markup='<span class="indicator indicator-sm bg-primary rounded-circle mr-1"></span>'
                                data-is-show-points="true" data-point-custom-class='chart__point--hidden'
                                data-point-dimensions='{"width":8,"height":8}'></div>
                        </div>
                        <!-- End Card -->
                    </div>

                    <div class="col-md-6 col-xl-4 mb-3 mb-md-4">
                        <!-- Card -->
                        <div class="card flex-row align-items-center p-3 p-md-4">
                            <div>
                                <h5 class="lh-1 mb-0">Customers</h5>
                                <small>320 (+20)</small>
                            </div>
                            <div class="js-area-chart chart--points-invisible chart--labels-hidden py-2 ml-auto"
                                data-series='[
                           [
                             {"value":"35"},
                             {"value":"20"},
                             {"value":"10"},
                             {"value":"20"},
                             {"value":"20"},
                             {"value":"0"},
                             {"value":"10"},
                             {"value":"0"},
                             {"value":"10"},
                             {"value":"10"},
                             {"value":"15"},
                             {"value":"35"},
                             {"value":"15"},
                             {"value":"20"},
                             {"value":"35"},
                             {"value":"35"},
                             {"value":"40"},
                             {"value":"42"}
                           ]
                         ]' data-is-hide-area="true" data-width="123" data-height="42" data-high="42"
                                data-is-line-smooth='[false]' data-line-width='["2px"]' data-line-colors='["#8069f2"]'
                                data-is-show-tooltips="true" data-is-tooltips-append-to-body="true"
                                data-tooltip-custom-class="chart-tooltip chart-tooltip--none-triangle d-flex align-items-center small text-white p-2 mt-5 ml-5"
                                data-tooltip-badge-markup='<span class="indicator indicator-sm bg-primary rounded-circle mr-1"></span>'
                                data-is-show-points="true" data-point-custom-class='chart__point--hidden'
                                data-point-dimensions='{"width":8,"height":8}'></div>
                        </div>
                        <!-- End Card -->
                    </div>

                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card mb-3 mb-md-4">
                            <div class="card-header">
                                <h5 class="font-weight-semi-bold mb-0">Recent Orders</h5>
                            </div>

                            <div class="card-body pt-0">
                                <div class="table-responsive-xl">
                                <table class="table text-nowrap mb-0">
                                <thead>
                                    <tr>
                                        <th class="font-weight-semi-bold border-top-0 py-2">#</th>
                                        <th class="font-weight-semi-bold border-top-0 py-2">Customer</th>
                                        <th class="font-weight-semi-bold border-top-0 py-2">Email</th>
                                        <th class="font-weight-semi-bold border-top-0 py-2">Price</th>
                                        <th class="font-weight-semi-bold border-top-0 py-2">Status</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    
                                    
                                    // Query to retrieve data
                                    $userid = $_SESSION['id'];
                                    $sql = "SELECT * FROM orders limit 6";
                                    $result = $conn->query($sql);
                                    
                                    // Check if there are rows returned
                                    if ($result->num_rows > 0) {
                                        // Output data of each row
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td class='py-3'>" . $row["order_number"] . "</td>";
                                            echo "<td class='py-3'>" . $row["name"] . "</td>";
                                            echo "<td class='py-3'>" . $row["email"] . "</td>";
                                            
                                            echo "<td class='py-3'>PKR " . $row["total_price"] . "</td>";
                                            if($row["payment_status"] == "pending"){
                                                echo '<td class="py-3">
                                                <span class="badge py-2 pr-3 pl-3 badge-pill badge-warning">Pending</span>
                                            </td>';
                                                
                                            }
                                            elseif($row["payment_status"] == "completed"){
                                                echo '<td class="py-3">
                                                <span class="badge py-2 pr-2 pl-2 badge-pill badge-success">Completed</span>
                                            </td>';
                                                
                                            } 
                                            else{
                                                echo '<td class="py-3">
                                                <span class="badge py-2 pr-3 pl-3 badge-pill badge-danger">Cancelled</span>
                                            </td>';

                                            }
                                            echo "</tr>";
                                        }
                                    } else {
                                        // If no results found
                                        echo "<tr><td colspan='4' class='text-center'>No orders found</td></tr>";
                                    }
                                    
                                    // Close connection
                                    $conn->close();
                                    ?>
                                    

                                    
                                </tbody>
                            </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>

            <!-- Footer -->
            <footer class="small p-3 px-md-4 mt-auto">
                <div class="row justify-content-between">
                    <div class="col-lg text-center text-lg-left mb-3 mb-lg-0">
                        <ul class="list-dot list-inline mb-0">
                            <li class="list-dot-item list-dot-item-not list-inline-item mr-lg-2"><a class="link-dark"
                                    href="#">FAQ</a></li>
                            <li class="list-dot-item list-inline-item mr-lg-2"><a class="link-dark" href="#">Support</a>
                            </li>
                            <li class="list-dot-item list-inline-item mr-lg-2"><a class="link-dark" href="#">Contact
                                    us</a></li>
                        </ul>
                    </div>

                    <div class="col-lg text-center mb-3 mb-lg-0">
                        <ul class="list-inline mb-0">
                            <li class="list-inline-item mx-2"><a class="link-muted" href="#"><i
                                        class="gd-twitter-alt"></i></a></li>
                            <li class="list-inline-item mx-2"><a class="link-muted" href="#"><i
                                        class="gd-facebook"></i></a></li>
                            <li class="list-inline-item mx-2"><a class="link-muted" href="#"><i
                                        class="gd-github"></i></a></li>
                        </ul>
                    </div>

                    <div class="col-lg text-center text-lg-right">
                        &copy; 2019 Graindashboard. All Rights Reserved.
                    </div>
                </div>
            </footer>
            <!-- End Footer -->
        </div>
    </main>


    <script src="public/graindashboard/js/graindashboard.js"></script>
    <script src="public/graindashboard/js/graindashboard.vendor.js"></script>

    <!-- DEMO CHARTS -->
    <script src="public/demo/resizeSensor.js"></script>
    <script src="public/demo/chartist.js"></script>
    <script src="public/demo/chartist-plugin-tooltip.js"></script>
    <script src="public/demo/gd.chartist-area.js"></script>
    <script src="public/demo/gd.chartist-bar.js"></script>
    <script src="public/demo/gd.chartist-donut.js"></script>
    <script>
        $.GDCore.components.GDChartistArea.init('.js-area-chart');
        $.GDCore.components.GDChartistBar.init('.js-bar-chart');
        $.GDCore.components.GDChartistDonut.init('.js-donut-chart');
    </script>
</body>

</html>