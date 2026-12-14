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
        <a class="brand" href="">Husky Store</a>
        <nav>
            <a href="cust_main.php"> Shop </a>
            <a href="login.php"> Login </a>
            <a href="login.php?form=reg"> Register </a>
        </nav>
    </header>

<?php
} else if ($_SESSION["role"] == 1) {
?>
<header>
    <a class="brand" href="cust_main.php">Husky Store</a>
    <nav>
        <a href="cust_main.php"> Shop </a>
        <?php
        echo "<a href='cust_main.php?cart=show'> Cart (".cart_size($_SESSION["username"]).") </a>";
        ?>
        <a href="cust_main.php?orders=show"> My orders </a>
        <a href="login.php?form=pass"> Change password </a>
        <a href="login.php?logout=ask"> Logout </a>
    </nav>
</header>
<?php
} else if ($_SESSION["role"] == 2) {
    ?>
<header>
    <a class="brand" href="">Husky Store</a>
    <nav>
        <a href="emp_main.php"> Products </a>
        <a href="login.php?logout=ask"> Logout </a>
    </nav>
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
            echo "<td>" . htmlspecialchars($row[0]) . "</td>";
            echo "<td>" . htmlspecialchars($row[1]) . "</td>";
            echo "<td>" . htmlspecialchars($row[2]) . "</td>";
            echo "<td>" . htmlspecialchars($row[3]) . "</td>";
            if (isset($_SESSION["username"])){
                //i could change this to use a page as an argument if employee needs something similar
                echo "<td>";
                echo "<form method='post' action='cust_main.php'>";
                echo "<input type='number' name='amount' value='1' min='1'>";
                echo "<button type='submit' name='add_item' value='".htmlspecialchars($row[0])."'>Add to cart</button>";
                echo "</form>";
                echo "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    }
};   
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
        //commented out for testing
        $total = 0.00;
        foreach ($products as $row) {

        //add the next row
            echo "<tr>";
        //add each col in the row
            echo "<td>" . htmlspecialchars($row[0]) . "</td>";
            echo "<td>$". htmlspecialchars($row[1]) . "</td>";
            echo "<td>";
            echo "<form action='cust_main.php?cart=show' method='post'>";
            echo "<input type='number' name='amount' value='".htmlspecialchars($row[2])."'>"; echo "<button type='submit' name='update' value='".htmlspecialchars($row[0])."'>Update</button>";
            echo "</form>";
            echo "</td>";
            $total = $total + $row[3];
            echo "<td>$" . htmlspecialchars($row[3])."<form action='cust_main.php?cart=show' method='post'>"."<button class='secondary' type='submit' name='remove' value='".$row[0]."'>Remove</button>";
            echo "</form>";
            echo "</td>";
            echo "</tr>";
        }
        echo "<tr>";
        echo "<td>Total (prices are final at checkout)</td>";
        echo "<td></td>";
        echo "<td></td>";
        echo "<td>$".htmlspecialchars($total)."</td>";
        $_SESSION["total"] = $total;
        echo "</tr>";
        echo "</table>";
    }
};


function find_orders($user) {
    try {
        $dbh = connectDB();
        $custId = get_cust_id($user);
        $statement = $dbh->prepare(
            "SELECT order_id, customer_id, order_price, status, Date
                FROM orders
                WHERE customer_id = :customer_id
                ORDER BY order_id DESC"
        );
        $statement->execute([':customer_id' => $custId]);
        $out = $statement->fetchAll(PDO::FETCH_ASSOC);
        $dbh = null;
        return $out;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}

function show_orders($user) {
    $orders = find_orders($user);

    if (empty($orders)) {
        echo "<p>No orders found.</p>";
        return;
    }

    foreach ($orders as $order) {
        $orderId = (int) $order['order_id'];
        $date = htmlspecialchars($order['Date']);
        $status = htmlspecialchars(strtolower($order['status']));
        $total = htmlspecialchars(number_format((float) $order['order_price'], 2));
        $items = find_order_items($orderId);
        ?>
        <details open>
            <summary>
                Order #<?php echo $orderId; ?>
                &middot; <?php echo $date; ?>
                &middot; <?php echo $status; ?>
                &middot; total $<?php echo $total; ?>
            </summary>

            <table>
                <tr>
                    <th>Product ID</th>
                    <th>Product</th>
                    <th>Price at order</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
                <?php
                foreach ($items as $row) {
                    $price = (float) $row['Price at order'];
                    $qty = (int) $row['Quantity'];
                    $subtotal = (float) $row['Subtotal'];

                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['Product ID']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Product']) . "</td>";
                    echo "<td>$" . htmlspecialchars(number_format($price, 2)) . "</td>";
                    echo "<td>" . htmlspecialchars($qty) . "</td>";
                    echo "<td>$" . htmlspecialchars(number_format($subtotal, 2)) . "</td>";
                    echo "</tr>";
                }
                ?>
            </table>
        </details>
        <?php
    }
}
?>