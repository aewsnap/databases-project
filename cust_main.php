<!DOCTYPE html>

<?php
require "db.php";
//start session
session_start();
if (!isset($_SESSION['username'])) {
    header("LOCATION:login.php");
    exit;
}
?>
<html>
    <header>
        <h1>Husky Store</h1>
        <nav>
            <ul>
                <li><a href="">Shop</a></li>
                <li><a href="">Login</a></li>
                <li><a href="">Register</a></li>
            </ul>
        </nav>
    </header>

    
    <h1> Shop by category </h1>

    //form for selecting product category or showing available products
    <form method="post" action=".php">
        <p>Category
            <select name="category" value="" > 
            <input type="submit" name="products" value="Show products">
        </p>
    </form>
    //line underneath with link to login page
    <p>
        <a href="login.php">Log in</a>
        to add products to your cart.
    </p>
    <?php
    if ($_POST["products"]==0){
        $products = product_table();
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