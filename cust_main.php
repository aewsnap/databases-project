<!DOCTYPE html>
<?php
require "db.php";
require "common.php";
//start session
if (!isset($_SESSION['username'])) {
    top_header();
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
    <p>
        <a href="login.php">Log in</a>
        to add products to your cart.
    </p>
    <?php
    show_table();
    ?>
    
</html>


<?php
} else /*check if employee or customer?*/{
?>
<html>
    <?php
        top_header();
        //echo "<h1>".$_POST["page"]."</h1>";
    ?>
    <p>Welcome, <?=htmlspecialchars(cust_name($_SESSION["username"]))?>!</p>
    <h1>
        test header ig
    </h1>

    
    
<?php
}
?>