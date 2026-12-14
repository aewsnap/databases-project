<main>
<?php
require "db.php";
require "common.php";
top_header();


if(isset($_SESSION['username'])){
?>

    <p class="welcome">Welcome, <?=htmlspecialchars(cust_name($_SESSION["username"]))?>!</p>







<?php
} elseif(isset($_POST["signout"])){
    ?>
    <p class = "msg ok">You have been logged out</p>
    <?php
}

if(!isset($_GET["products"])){
    $products = empProducts();
?>
    <h1>Employee main page</h1>

    <h2>Products</h2>

    <p>Select a product to change its price, restock it, or view it's history</p>

    <table>
        <th>ID</th>
        <th>Product</th>
        <th>Category</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Threshold</th>
        <th>Status</th>
        <th></th>
        <tr>
    <?php
        $num = 0;
        foreach($products as $row){
        //add the next row
            echo "<tr>";
        //add each col in the row
            echo "<td>" . htmlspecialchars($row[0]) . "</td>";
            echo "<td>" . htmlspecialchars($row[1]) . "</td>";
            echo "<td>" . htmlspecialchars($row[2]) . "</td>";
            echo "<td>" . htmlspecialchars($row[3]) . "</td>";
            echo "<td>" . htmlspecialchars($row[4]) . "</td>";
            echo "<td>" . htmlspecialchars($row[5]) . "</td>";
            echo "<td>" . htmlspecialchars($row[6]) . "</td>";
            echo "<td>";
            echo "<form method='post'>";
            echo "<a href ='emp_main.php?prod=".$row[1]."&num=".$num."'>Select</a>";
            echo "</form>";
            $num++;
        }
    ?>

        </tr>
    </table>

<?php
}

if(isset($_GET["prod"])){
    $row = $products[$_GET["num"]];
    echo "<h1>".$_GET["prod"]."(product ".$row[0].")</h1>";
}
?>
</main>
