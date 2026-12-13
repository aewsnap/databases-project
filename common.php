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
            <a href="cust_main.php"> Shop </a>
            <a href="login.php"> Login </a>
            <a href="login.php?form=reg"> Register </a>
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
            <!--TODO: need to adjust where things link to / what they do -->
            <a href="cust_main.php"> Shop </a>
            <a href="cust_main.php?cart=show"> Cart </a>
            <a href="cust_main.php?orders=show"> My orders </a>
            <a href="login.php?form=pass"> Change password </a>
            <a href="login.php?logout=ask"> Logout </a>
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
            <?php
            if (isset($_SESSION["username"])){
                ?>
                <th>Add to cart</th>
                <?php
            }
            ?>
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
            if (isset($_SESSION["username"])){
                echo "<td>"."<input type='number' name='amount' value='1'>".
                "</td>";
                echo "<td>"."<input type='button' name='addCart' value='Add to cart'>"."</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }
}   
?>

<?php
function show_cart($user){
    //what shows in table when logged out
    if (isset($_GET["cart"])){
        $products = find_cart($user);
        ?>
        <table>
            <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            </tr>
        <?php
        
        foreach ($products as $row) {

        //add the next row
            echo "<tr>";
        //add each col in the row
            echo "<td>" . $row[0] . "</td>";
            echo "<td>" ."$". $row[1] . "</td>";
            echo "<td>"."<input type='number' name='amount' value='".$row[2]."'>"."</td>";
            echo "<td>"."<input type='button' name='update' value='Update'>"."</td>";
            echo "<td>" . $row[3] . "</td>";
            
            echo "<td>"."<input type='button' name='addCart' value='Add to cart'>"."</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
}   
?>