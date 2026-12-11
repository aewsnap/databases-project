<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="style.css">
</head>

<?php
require "db.php";
require "common.php";
//start session

if (!isset($_SESSION['username'])) {
?>
    ?>
    <html>
    <header>
        <p align="right">
        <ul>
            <a href="cust_main.php">Shop</a>
            <a href="login.php">Login</a>
            <a href="login.php?=">Register</a>
                
        </ul>
    </p>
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
    if (isset($_POST["products"])){
        $products = product_table($_POST["category"]);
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
            //TODO: need to adjust where things link to / what they do 
            <form action="cust_main.php" method="post">
                <input type="submit" name = "page" value="Shop">
                <input type="submit" name = "page" value="Cart">
                <input type="submit" name = "page" value="My orders">
                <input type="submit" name = "page" value="Change password">
                <input type="submit" name = "page" value="Logout">
            </form>
        </nav>
    </header>
    <?php
         echo '<p align="right"> Welcome '. $_SESSION["username"].'</p>';
        echo "<h1>".$_POST["page"]."</h1>";
    ?>

    
    
<?php
}
?>