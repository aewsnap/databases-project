<!DOCTYPE html>

<?php
require "db.php";
//start session
session_start();
if (!isset($_SESSION['username'])) {
    //header("LOCATION:login.php");
    ?>
    <html>
    <header>
        <ul>
            <a href="">Shop</a>
            <a href="">Login</a>
            <a href="">Register</a>
                
        </ul>
    </header>
        <h1> Shop by category </h1>
    
    <!-- form for selecting product category or showing available products -->
    <form method="post" action="cust_main.php">
        <!-- //make the list of options to select in the drop down -->
        <p>Category
            <select name="category">
                <option value="grocery">Grocery</option>
                <option value="tech">Technology</option>
                <option value="stationary">Stationary</option>
                <option value="Hygiene">Hygiene</option>
            <input type="submit" name="products" value="Show products">
        </p>
    </form>
    <!-- //line underneath with link to login page -->
    <p>
        <a href="login.php">Log in</a>
        to add products to your cart.
    </p>
    <?php
    if ($_POST["products"]==0){
        $products = product_table(/**PUT A CATEGORY VARIABLE HERE */);
        ?>
        <table>
            <tr>
            <th>Product</th>
            <th>Description</th>
            <th>Price</th>
            <th>In stock</th>
            </tr>
        <?php
        foreach ($products as $row) {
        //add the next row
            echo "<tr>";
        //add each col in the row
            echo "<td>" . $row[0] . "</td>";
            echo "<td>" . $row[1] . "</td>";
            echo "<td>" . $row[2] . "</td>";
            echo "<td>" . $row[3] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    ?>
    
</html>


<?php
} else {
?>
<html>
    <header>
        <nav>
            
            <?php
            //when user is logged in, webpage looks like this
            if (isset($_SESSION['username'])){
            ?>
            //TODO: need to adjust where things link to / what they do 
            <form action="cust_main.php" method="post">
                <input type="submit" name = "page" value="Shop">
                <input type="submit" name = "page" value="Cart">
                <input type="submit" name = "page" value="My orders">
                <input type="submit" name = "page" value="Change password">
                <input type="submit" name = "page" value="Logout">
            </form>
            <?php
            }
            ?>
        </nav>
    </header>
    <?php
        echo "<h1>".$_POST["page"]."</h1>";
    ?>

    
    
<?php
}
?>