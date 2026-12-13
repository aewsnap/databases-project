<head>
    <link rel="stylesheet" href="style.css">
</head>

<?php 
session_start();
?>
<?php
function top_header(){
    if (!isset($_SESSION['username'])){
 ?>
    <header>
        <p class="brand">
            Husky Store
        <nav>
        <ul>
            <a href="cust_main.php">Shop</a>
            <a href="login.php?">Login</a>
            <a href="login.php?form=reg">Register</a>
                
        </ul>
        </nav>
</p>
    </header>

<?php
} else {
?>
<header>
    <p class="brand">
            Husky Store
        <nav>
            <ul>
            <!--TODO: need to adjust where things link to / what they do -->
                <a href="cust_main.php">Shop</a>
                <a href="cust_main.php">Cart</a>
                <a href="cust_main.php">My orders</a>
                <a href="login.php">Change password</a>
                <a href="login.php?logout=ask">Logout</a>
            </form>
            <form action="login.php" method="post">
                <input type="submit" name = "reset_pwd" value="Change password">
                <input type="submit" name = "logout" value="Logout">
            </form>
            </ul>
        </nav>
    </p>
</header>
<?php
}
}
?>

<?php
function show_table(){
    //what shows in table when logged out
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
}   
?>