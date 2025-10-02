<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account | Urban CLothing</title>
	<link rel="stylesheet" type="text/css" href="css/custom.css">
    
	<link rel="icon" type="image/png" href="images/icons/favicon.png" />

</head>
<body>
<?php
session_start();
include "config.php";
include "header.php";

if (!isset($_GET["id"]) && !isset($_SESSION["id"])) {
    echo "<script>alert('Something Went Wrong'); window.location.assign('index.php')</script>";
}

$user_id = $_GET["id"] ;

?>
<style>
    .clr{
        color: #800000;
        text-decoration: none;
    }

    .clr:hover{
        color: #800000;
    
        text-decoration:underline;
        
    }
</style>
<script>
function showTab(tabId) {
        var tabs = document.querySelectorAll('.tab-pane');
        tabs.forEach(function (tab) {
            tab.classList.remove('active');
            tab.classList.add('inactive');
        });

        var activeTab = document.getElementById(tabId);
        activeTab.classList.remove('inactive');
        activeTab.classList.add('active');
    }


</script>
<!-- WISHLIST AREA START -->
<div class="liton__wishlist-area pb-120 mt-140">
    <div class="container">
        <h2 class="text-center my-5">My Account</h2>
        <div class="row">
            <div class="col-lg-12">
                <!-- PRODUCT TAB AREA START -->
                <div class="ltn__product-tab-area">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="ltn__tab-menu-list">
                                    <div class="nav">
                                        <a class="active show clr" data-toggle="tab" href="#liton_tab_1_1"
                                            onclick="showTab('liton_tab_1_1')">Dashboard <i class="fa fa-home"></i></a>
                                        <a class="clr" data-toggle="tab" href="#liton_tab_1_2"
                                            onclick="showTab('liton_tab_1_2')">New Orders <i class="fa fa-light fa-file"></i></a>
                                        <a class="clr" data-toggle="tab" href="#liton_tab_1_3"
                                            onclick="showTab('liton_tab_1_3')">Completed Orders <i
                                                class="fa fa-light fa-file"></i></a>
                                        <a class="clr" data-toggle="tab" href="#liton_tab_1_5"
                                            onclick="showTab('liton_tab_1_5')">Account Details <i
                                                class="fa fa-user"></i></a>
                                        <a class="clr" href="logout.php">Logout <i class="fa fa-sign-out-alt"></i></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="tab-content">
                                    <div class="tab-pane fade active show" id="liton_tab_1_1">
                                        <div class="ltn__myaccount-tab-content-inner">
                                            <?php 
                                        $user_id = $_SESSION["id"];
                                $em_query = "SELECT * FROM users WHERE id = '$user_id'";

                                $row232 = mysqli_query($conn,$em_query);
                                 
                                if($data = mysqli_fetch_assoc($row232)){
?>
                                            <p>Hello <strong>
                                                    <?php echo $data["Username"]; ?>
                                                </strong> (? <small><a href="logout.php">Log out</a></small> )</p>
                                            <p>From your account dashboard you can view your <span>recent orders</span>,
                                                manage your <span>shipping and billing addresses</span>, and <span>edit
                                                    your password and account details</span>.</p>
                                            <?php }
?>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="liton_tab_1_2">
                                        <div class="ltn__myaccount-tab-content-inner">
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>Order</th>
                                                            <th>Title</th>
                                                            <th>Date</th>
                                                            <th>Status</th>
                                                            <th>Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                              <?php 
                                                        $sql = "SELECT * FROM orders WHERE User_Id = '$user_id' ORDER BY id DESC limit 6;";
                                                        $result = $conn->query($sql);
                                                        
                                                        // Check if there are rows returned
                                                        if ($result->num_rows > 0) {
                                                            // Output data of each row
                                                            while ($row = $result->fetch_assoc()) {
                                                                echo "<tr>";
                                                                echo "<td class='py-3'>" . $row["order_number"] . "</td>";
                                                                echo "<td class='py-3'>" . $row["name"] . "</td>";
                                                                echo "<td class='py-3'>" . $row["email"] . "</td>";
                                                                echo "<td class='py-3'>" . $row["payment_status"] . "</td>";
                                                                echo "<td class='py-3'>PKR " . $row["total_price"] . "</td>";
                                                                echo "</tr>";
                                                            }
                                                        } else {
                                                            // If no results found
                                                            echo "<tr><td colspan='4' class='text-center'>No orders found</td></tr>";
                                                        }
                                                        ?>
                                                       </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="tab-pane fade" id="liton_tab_1_3">
                                        <div class="ltn__myaccount-tab-content-inner">
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>Order</th>
                                                            <th>Title</th>
                                                            <th>Date</th>
                                                            <th>Status</th>
                                                            <th>Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php 
                                                        $sql3 = "SELECT * FROM orders WHERE User_Id = '$user_id' ORDER BY id DESC;";
                                                        $result3 = $conn->query($sql3);
                                                        
                                                        // Check if there are rows returned
                                                        if ($result3->num_rows > 0) {
                                                            // Output data of each row
                                                            while ($row3 = $result3->fetch_assoc()) {
                                                                if($row3["payment_status"] == "completed"){
                                                                echo "<tr>";
                                                                echo "<td class='py-3'>" . $row3["order_number"] . "</td>";
                                                                echo "<td class='py-3'>" . $row3["name"] . "</td>";
                                                                echo "<td class='py-3'>" . $row3["email"] . "</td>";
                                                                echo "<td class='py-3'>" . $row3["payment_status"] . "</td>";
                                                                echo "<td class='py-3'>PKR " . $row3["total_price"] . "</td>";
                                                                echo "</tr>";
                                                                }
                                                            }
                                                        } else {
                                                            // If no results found
                                                            echo "<tr><td colspan='4' class='text-center'>No orders found</td></tr>";
                                                        }
                                                        ?>
                                                    
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="liton_tab_1_5">
                                        <div class="ltn__myaccount-tab-content-inner">
                                            <p>The following addresses will be used on the checkout page by default.</p>
                                            
                                            <br><div class="ltn__form-box">
                                              <?php
                                        $e_query = "SELECT * FROM users WHERE id = '$user_id'";
        
                                        $row23 = mysqli_query($conn,$e_query);
                                         
                                        if($user = mysqli_fetch_assoc($row23)){
?>
                                             
                                                <form action="" method="POST">
                                                    <div class="row mb-50">
                                                        <div class="col-md-6">
                                                            <label>First name:</label>
                                                            <input type="text" value="<?php echo $user["Username"]; ?>"
                                                            required name="name">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label>Contact:</label>
                                                            <input type="text" value="<?php echo $user["Contact"]; ?>"
                                                            required name="contact" placeholder="Contact">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label>Email:</label>
                                                            <input type="email" value="<?php echo $user["Email"]; ?>"
                                                            required name="email" placeholder="example@example.com">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label>Address:</label>
                                                            <input type="text" value="<?php echo $user["Address"]; ?>"
                                                            required name="address" placeholder="Address">
                                                        </div>
                                                    </div>
                                                    <fieldset>
                                                        <legend>Password change</legend>
                                                        <div class="row">
                                                            <div class="col-md-12">
                                                                <label>Current password (leave blank to leave
                                                                    unchanged):</label>
                                                                <input type="password" name="old_password">
                                                                <label>New password (leave blank to leave
                                                                    unchanged):</label>
                                                                <input type="password" name="new_password">
                                                                <label>Confirm new password:</label>
                                                                <input type="password" name="c_password">
                                                            </div>
                                                        </div>
                                                    </fieldset>
                                                    <div class="btn-wrapper">
                                                        <button type="submit" name="account_btn"
                                                            class="btn  text-uppercase" style="background-color: #800000; color: white ;">Save
                                                            Changes</button>
                                                    </div>
                                                </form>
                                                <?php }?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- PRODUCT TAB AREA END -->
            </div>
        </div>
    </div>
</div>

<?php
include "footer.php";

if (isset($_POST["account_btn"])) {
    
    $old_pass = $_POST["old_password"];
    $c_pass = $_POST["c_password"];
    $n_pass = $_POST["new_password"];
    
    $encrypted_password = password_hash($n_pass, PASSWORD_DEFAULT);
    if(!isset($old_pass)){
        echo "<script>alert('Old Password is not correct')</script>";
        
    }
    else{
        if($c_pass != $n_pass){
            echo "<script>alert('Confirm Password did not matched')</script>";
        }
        else{
            $query = "UPDATE users SET Password = '$encrypted_password' WHERE id = '$user_id';";
            $run = mysqli_query($conn, $query);
            if($run){
                echo "<script>alert('Password Update')</script>";
            }
        }
    }
}

?>
</body>
</html>