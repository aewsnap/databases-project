<!DOCTYPE html>
<?php
require "db.php";
require "common.php";
//start session
top_header();
//make it so that the shopping page shows up if signed in or out, but can go away to show the cart and other tabs within cust_m,ain
if (!isset($_SESSION["username"])) {
    ?>
    <p class="welcome">Welcome, <?=htmlspecialchars(cust_name($_SESSION["username"]))?>!</p>
    <?php
} else if (isset($_SESSION["signout"])){
    ?>
    <p class="msg ok">You have been logged out.</p>
    <?php
}
?>
    <html>
    
        <h1> Shop by category </h1>
    
    <!-- form for selecting product category or showing available products -->
    <form method="post" action="cust_main.php">
        <!-- //make the list of options to select in the drop down -->
        <p>Category
            <select name="category">
                <option value="grocery">Grocery</option>
                <option value="tech">Technology</option>
                <option value="stationary">Stationary</option>
                <option value="hygiene">Hygiene</option>
            <input type="submit" name="products" value="Show products">
        </p>
    </form>
    <!-- //line underneath with link to login page -->
     <?php
     if (!isset($_SESSION["username"])) {
    ?>
    <p>
        <a href="login.php">Log in</a>
        to add products to your cart.
    </p>
    <?php
    }
    //need to make it so that the table shows additional cols when signed in
    show_table();
    ?>
    
</html>


<?php
if ($_SESSION["role"] === 1) /*check if employee or customer?*/{
?>
<html>
    <?php
        top_header();
        //echo "<h1>".$_POST["page"]."</h1>";
    ?>
    
    <h1>
        test header ig
    </h1>

    
    
<?php
}
?>