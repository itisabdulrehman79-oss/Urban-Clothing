<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title>Home</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!--===============================================================================================-->
	<link rel="icon" type="image/png" href="images/icons/favicon.png" />
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/iconic/css/material-design-iconic-font.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="fonts/linearicons-v1.0.0/icon-font.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/slick/slick.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/MagnificPopup/magnific-popup.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="vendor/perfect-scrollbar/perfect-scrollbar.css">
	<!--===============================================================================================-->
	<link rel="stylesheet" type="text/css" href="css/util.css">
	<link rel="stylesheet" type="text/css" href="css/main.css">
	<!--===============================================================================================-->
	<!-- Include jQuery -->
	<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

	<!-- Include Bootstrap JS (make sure it matches the Bootstrap version you used for CSS) -->
	<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

	<!-- Include Axios -->
	<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

	<!-- Include Moment.js -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>

	<!-- Include your custom JavaScript -->
	<script src="script.js"></script>

</head>

<body class="animsition">

	<!-- Header -->
	<header>
		<!-- Header desktop -->
		<div class="container-menu-desktop">
			<!-- Topbar -->
			<div class="top-bar">
				<div class="content-topbar flex-sb-m h-full container">
					<div class="left-top-bar">
						Free shipping for standard order over $100
					</div>

					<div class="right-top-bar flex-w h-full">
						<a href="contact.php" class="flex-c-m trans-04 p-lr-25">
							Help & FAQs
						</a>

						<?php
                         if (isset($_SESSION["id"])) {
                            echo '<a class="flex-c-m trans-04 p-lr-25" href="my_account.php?id=' . $_SESSION["id"] . '">My Account</a>';
                        } else {
							echo '<a href="login.php" class="flex-c-m trans-04 p-lr-25">My Account </a>';
                                                }
                                                ?>

						<a href="#" class="flex-c-m trans-04 p-lr-25">
							EN
						</a>

						<a href="#" class="flex-c-m trans-04 p-lr-25">
							USD
						</a>
					</div>
				</div>
			</div>

			<div class="wrap-menu-desktop">
				<nav class="limiter-menu-desktop container">

					<!-- Logo desktop -->
					<a href="#" class="logo">
						<img src="images/icons/logo-01.png" alt="IMG-LOGO">
					</a>

					<!-- Menu desktop -->
					<div class="menu-desktop">
						<ul class="main-menu">
							<li class="active-menu">
								<a href="index.php">Home</a>
								<ul class="sub-menu">
									<li><a href="index.php">Homepage 1</a></li>
									<li><a href="home-02.php">Homepage 2</a></li>
									<li><a href="home-03.php">Homepage 3</a></li>
								</ul>
							</li>

							<li>
								<a href="product.php">Shop</a>
							</li>

							<li>
								<a href="about.php">About</a>
							</li>

							<li>
								<a href="contact.php">Contact</a>
							</li>
						</ul>
					</div>

					<!-- Icon header -->
					<div class="wrap-icon-header flex-w flex-r-m">
						<div class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 js-show-modal-search">
							<i class="zmdi zmdi-search"></i>
						</div>
						<?php
										if(isset($_SESSION["id"])){
											$user_id=	$_SESSION["id"];
											$select_cart_number = mysqli_query($conn, "SELECT * FROM `cart` WHERE User_Id = '$user_id'") or die('query failed');
               							 $cart_rows_number = mysqli_num_rows($select_cart_number); 
           				
											$select_cart_number2 = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE User_Id = '$user_id'") or die('query failed');
               							 $cart_rows_number2 = mysqli_num_rows($select_cart_number2);
										 ?>
						<a class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti js-show-cart"
							href="cart.php" data-notify="<?php echo $cart_rows_number;?>">
							<i class="zmdi zmdi-shopping-cart"></i>

						</a>

						<a href="wishlist.php"
							class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti"
							data-notify="<?php echo $cart_rows_number2;?>">
							<i class="zmdi zmdi-favorite-outline"></i>
						</a>

						<?php
										}
										else{
											?>
						<a href="login.php"
							class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti js-show-cart"
							data-notify="0">
							<i class="zmdi zmdi-shopping-cart"></i>
						</a>

						<a href="login.php"
							class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti"
							data-notify="0">
							<i class="zmdi zmdi-favorite-outline"></i>
						</a>

						<?php
					}
					?>
						<div class="dropdown">
							<a href="#" id="user-iconn"
								class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11">




								<i class="fa fa-user-o"></i>
								<div class="dropdown-content">
									<a href="#">Profile Setting</a>
									<a href="orders.php">Orders</a>
									<?php if(isset($_SESSION["id"])) { ?>
									<a href="logout.php">Logout</a>
									<?php } else { ?>
									<a href="login.php">Login</a>
									<?php } ?>
								</div>
						</div>
						</a>

						<style>
							/* Dropdown Button */
							.dropbtn {
								background-color: #04AA6D;
								color: white;
								padding: 16px;
								font-size: 16px;
								border: none;
							}

							/* The container <div> - needed to position the dropdown content */
							.dropdown {
								position: relative;
								display: inline-block;
							}

							/* Dropdown Content (Hidden by Default) */
							.dropdown-content {
								display: none;
								position: absolute;
								background-color: #f1f1f1;
								min-width: 160px;
								box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
								z-index: 1;
							}

							/* Links inside the dropdown */
							.dropdown-content a {
								color: black;
								padding: 12px 16px;
								text-decoration: none;
								display: block;
							}

							/* Change color of dropdown links on hover */
							.dropdown-content a:hover {
								background-color: #ddd;
							}

							/* Show the dropdown menu on hover */
							.dropdown:hover .dropdown-content {
								display: block;
							}

							/* Change the background color of the dropdown button when the dropdown content is shown */
							.dropdown:hover .dropbtn {
								background-color: #3e8e41;
							}
						</style>



					</div>
				</nav>
			</div>
		</div>

		<!-- Header Mobile -->
		<div class="wrap-header-mobile">
			<!-- Logo moblie -->
			<div class="logo-mobile">
				<a href="index.php"><img src="images/icons/logo-01.png" alt="IMG-LOGO"></a>
			</div>

			<!-- Icon header -->
			<div class="wrap-icon-header flex-w flex-r-m m-r-15">
				<div class="icon-header-item cl2 hov-cl1 trans-04 p-r-11 js-show-modal-search">
					<i class="zmdi zmdi-search"></i>
				</div>

				<?php
										if(isset($_SESSION["id"])){
											$user_id=	$_SESSION["id"];
											$select_cart_number = mysqli_query($conn, "SELECT * FROM `cart` WHERE User_Id = '$user_id'") or die('query failed');
               							 $cart_rows_number = mysqli_num_rows($select_cart_number); 
           				
											$select_cart_number2 = mysqli_query($conn, "SELECT * FROM `wishlist` WHERE User_Id = '$user_id'") or die('query failed');
               							 $cart_rows_number2 = mysqli_num_rows($select_cart_number2);
										 ?>
				<a class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti js-show-cart"
					href="cart.php" data-notify="<?php echo $cart_rows_number;?>">
					<i class="zmdi zmdi-shopping-cart"></i>

				</a>

				<a href="wishlist.php"
					class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti"
					data-notify="<?php echo $cart_rows_number2;?>">
					<i class="zmdi zmdi-favorite-outline"></i>
				</a>

				<?php
										}
										else{
											?>
				<div class="icon-header-item cl2 hov-cl1 trans-04 p-r-11 p-l-10 icon-header-noti js-show-cart"
					data-notify="0">
					<i class="zmdi zmdi-shopping-cart"></i>
				</div>

				<a href="#" class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-r-11 p-l-10 icon-header-noti"
					data-notify="0">
					<i class="zmdi zmdi-favorite-outline"></i>
				</a>
				<?php
										}
										?>
			</div>

			<!-- Button show menu -->
			<div class="btn-show-menu-mobile hamburger hamburger--squeeze">
				<span class="hamburger-box">
					<span class="hamburger-inner"></span>
				</span>
			</div>
		</div>


		<!-- Menu Mobile -->
		<div class="menu-mobile">

			<ul class="main-menu-m">
				<li>
					<a href="index.php">Home</a>

				</li>
				<li>
					<a href="my_account.php">My Account</a>
					<ul class="sub-menu-m">
						<li><a href="orders.php">Orders</a></li>
					</ul>
					<span class="arrow-main-menu-m">
						<i class="fa fa-angle-right" aria-hidden="true"></i>
					</span>
				</li>

				<li>
					<a href="product.php" class="label1 rs1" data-label1="New">Shop</a>
				</li>

				<li>
					<a href="about.php">About</a>
				</li>

				<li>
					<a href="contact.php">Contact</a>
				</li>
				<li>
					<?php if(isset($_SESSION["id"])) { ?>
					<a href="logout.php">Logout</a>
					<?php } else { ?>
					<a href="login.php">Login</a>
					<?php } ?>
				</li>

			</ul>
		</div>

		<!-- Modal Search -->
		<div class="modal-search-header flex-c-m trans-04 js-hide-modal-search">
			<div class="container-search-header">
				<button class="flex-c-m btn-hide-modal-search trans-04 js-hide-modal-search">
					<img src="images/icons/icon-close2.png" alt="CLOSE">
				</button>

				<form class="wrap-search-header flex-w p-l-15" action="product.php">
					<button class="flex-c-m trans-04">
						<i class="zmdi zmdi-search"></i>
					</button>
					<input class="plh3" type="text" name="search" placeholder="Search...">
				</form>
			</div>
		</div>
	</header>


</body>

</html>