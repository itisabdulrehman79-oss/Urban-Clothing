<?php 
session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
	<title>Product</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" type="image/png" href="images/icons/favicon.png" />

</head>

<body class="animsition">
	<?php 
	include('header.php');

	
?>

	<br><br><br>
	<!-- Product -->
	<div class="bg0 m-t-23">
		<div class="container">
			<div class="flex-w flex-sb-m p-b-52">

				<div class="flex-w flex-l-m filter-tope-group m-tb-10">
					<button class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 category-btn category-all"
						data-filter="*" data-category="all">
						All Products
					</button>

					<?php  
                    $select_products2 = mysqli_query($conn, "SELECT * FROM `categories`") or die('query failed');
                    if (mysqli_num_rows($select_products2) > 0) {
                        while ($fetch_products2 = mysqli_fetch_assoc($select_products2)) {
					?>
					<button class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 category-btn"
						data-category="<?php echo $fetch_products2['id']; ?>">
						<?php echo $fetch_products2['name'];?>
					</button>


					<?php
                        }
                    } 
					else {
						
                        echo "<script>alert('No category added yet!')</script>";
                    }
                ?>
				</div>
				<!-- Move this script to the bottom of your HTML file -->

				<div class="flex-w flex-c-m m-tb-10">
					<div
						class="flex-c-m stext-106 cl6 size-104 bor4 pointer hov-btn3 trans-04 m-r-8 m-tb-4 js-show-filter">
						<i class="icon-filter cl2 m-r-6 fs-15 trans-04 zmdi zmdi-filter-list"></i>
						<i class="icon-close-filter cl2 m-r-6 fs-15 trans-04 zmdi zmdi-close dis-none"></i>
						Filter
					</div>

					<div class="flex-c-m stext-106 cl6 size-105 bor4 pointer hov-btn3 trans-04 m-tb-4 js-show-search">
						<i class="icon-search cl2 m-r-6 fs-15 trans-04 zmdi zmdi-search"></i>
						<i class="icon-close-search cl2 m-r-6 fs-15 trans-04 zmdi zmdi-close dis-none"></i>
						Search
					</div>
				</div>

				<!-- Search product -->
				<div class="dis-none panel-search w-full p-t-10 p-b-15">
					<div class="bor8 dis-flex p-l-15">
						<button id="searchBtn" class="size-113 flex-c-m fs-16 cl2 hov-cl1 trans-04">
							<i class="zmdi zmdi-search"></i>
						</button>

						<input id="searchInput" class="mtext-107 cl2 size-114 plh2 p-r-15" type="text"
							name="search-product" placeholder="Search">

					</div>
				</div>


				<!-- Filter -->
				<div class="dis-none panel-filter w-full p-t-10">
					<div class="wrap-filter flex-w bg6 w-full p-lr-40 p-t-27 p-lr-15-sm">
						<div class="filter-col1 p-r-15 p-b-27">
							<div class="mtext-102 cl2 p-b-15">
								Sort By
							</div>

							<ul>
								<li class="p-b-6">
									<a id="AllBtn">All</a>
								</li>
								<li class="p-b-6">
									<a id="sortAscBtn">Sort by Price (Low to High)</a>
								</li>
								<li class="p-b-6">
									<a id="sortDescBtn">Sort by Price (High to Low)</a>
								</li>
							</ul>
						</div>

						<script>
							$(document).ready(function () {
								var $grid = $('#productGrid').isotope({
									itemSelector: '.isotope-item',
									layoutMode: 'fitRows',
									getSortData: {
										price: function (element) {
											// Traverse to find the price within the container
											return $(element).find('.product-container').data('price');
										}
									}
								});

								// Sort by price (Low to High)
								$('#sortAscBtn').on('click', function () {
									$grid.isotope({ sortBy: 'price', sortAscending: true });
								});

								// Sort by price (High to Low)
								$('#sortDescBtn').on('click', function () {
									$grid.isotope({ sortBy: 'price', sortAscending: false });
								});
							});
						</script>
						<div class="filter-col2 p-r-15 p-b-27">
							<div class="mtext-102 cl2 p-b-15">
								Price
							</div>
							<ul>
								<li class="p-b-6">
									<a href="#" onclick="filterProductsByPrice(0, 999999)"
										class="filter-price stext-106 trans-04 filter-price-all">
										All
									</a>
								</li>
								<li class="p-b-6">
									<a href="#" onclick="filterProductsByPrice(0, 2500)"
										class="filter-price stext-106 trans-04">
										Pkr 0 - Pkr 2500
									</a>
								</li>
								<li class="p-b-6">
									<a href="#" onclick="filterProductsByPrice(2500, 5000)"
										class="filter-price stext-106 trans-04">
										Pkr 2500 - Pkr 5000
									</a>
								</li>
								<li class="p-b-6">
									<a href="#" onclick="filterProductsByPrice(5000, 7500)"
										class="filter-price stext-106 trans-04">
										Pkr 5000 - Pkr 7500
									</a>
								</li>
								<li class="p-b-6">
									<a href="#" onclick="filterProductsByPrice(7500, 10000)"
										class="filter-price stext-106 trans-04">
										Pkr 7500 - Pkr 10000
									</a>
								</li>
								<li class="p-b-6">
									<a href="#" onclick="filterProductsByPrice(10000, 999999)"
										class="filter-price stext-106 trans-04">
										Pkr 10000
									</a>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</div>

			<div id="productGrid" class="row isotope-grid">
				<?php  
					$select_products = mysqli_query($conn, "SELECT * FROM `products`") or die('query failed');
					
         if(mysqli_num_rows($select_products) > 0){
            while($fetch_products = mysqli_fetch_assoc($select_products)){
      ?>
				<div class="col-sm-6 product-container col-md-4 col-lg-3 p-b-35 isotope-item category-<?php echo $fetch_products['Category_Id'] ?>"
					data-price="<?php echo $fetch_products['price']; ?>"
					data-sort="<?php echo $fetch_products['price']; ?>">
					<!-- Block2 -->
					<form enctype="multipart/form-data" method="post" action="addcart.php">
						<div class="block2">
							<div class="block2-pic hov-img0">
								<img src="admin/uploaded_img/<?php echo $fetch_products['image']; ?>" alt="IMG-PRODUCT">
								<input type="submit" name="add_to_cart" value="add to cart"
									class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04 ">
							</div>
							<div class="block2-txt flex-w flex-t p-t-14">
								<div class="block2-txt-child1 flex-col-l ">

									<a href="product-detail.html"
										class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
										<?php echo $fetch_products['name'];
									 ?>
									</a>
									<span class="stext-105 cl3  product-price">
										Pkr
										<?php echo $fetch_products['price']; ?>
									</span>
								</div>
								<input type="hidden" name="product_name" value="<?php echo $fetch_products['name']; ?>">
								<input type="hidden" name="product_price"
									value="<?php echo $fetch_products['price']; ?>">
								<input type="hidden" name="product_image"
									value="<?php echo $fetch_products['image']; ?>">
								<input type="hidden" name="product_quantity" value="1">
								<div class="block2-txt-child2 flex-r p-t-3">

									<button name="add_wishl" type="submit"
										class="dis-block icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11">
										<i class="zmdi zmdi-favorite-outline"></i>
									</button>
								</div>
							</div>
					</form>
				</div>
			</div>
			<?php
					}
      }else{
         echo "<script>alert('no products added yet!')</script>";
      }
      ?>
		</div>
	</div>

	<!-- Back to top -->
	<div class="btn-back-to-top" id="myBtn">
		<span class="symbol-btn-back-to-top">
			<i class="zmdi zmdi-chevron-up"></i>
		</span>
	</div>
<?php include("footer.php");?>
</body>

</html>