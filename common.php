<head>
    <link rel="stylesheet" href="style.css">
</head>

<?php 
if (session_status === PHP_SESSION_NONE){
    session_start();
}
?>
<?php
function top_header(){
 ?>
    <header>
        <p align="left">
            Husky Store
        <ul>
            <a href="cust_main.php">Shop</a>
            <a href="login.php">Login</a>
            <a href="login.php?=">Register</a>
                
        </ul>
    </p>
    </header>
<?php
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