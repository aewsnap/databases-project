<!DOCTYPE html>
<main>
<?php
require "db.php";
require "common.php";
//start session
top_header();

//make it so that the shopping page shows up if signed in or out, but can go away to show the cart and other tabs within cust_main

if (isset($_SESSION["username"])) {
    ?>
    
    <p class="welcome">Welcome, <?=htmlspecialchars(cust_name($_SESSION["username"]))?>!</p>

    <?php
    if (isset($_POST["add_item"])){
        add_to_cart($_SESSION["username"], $_POST["add_item"], $_POST["amount"]);
        echo "<p class='msg ok'>Added ".$_POST["amount"]." X ".$_POST["add_item"]." to your cart.</p>";
    
    }
} else if (isset($_SESSION["signout"])){
    ?>
    <p class="msg ok">You have been logged out.</p>
    <?php
}
if (!isset($_GET["cart"]) && !isset($_GET["orders"])){
    ?>
    <html>
    
        <h1> Shop by category </h1>
    
    <!-- form for selecting product category or showing available products -->
    <form method="post" action="cust_main.php">
        <!-- //make the list of options to select in the drop down -->
        <p>Category
            <select name="category" >
                <option value="grocery">Grocery</option>
                <option value="technology">Technology</option>
                <option value="stationary">Stationary</option>
                <option value="hygiene">Hygiene</option>
            </select>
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
    //properly shows more columns if signed in
    show_table();
} else if (isset($_GET["cart"]) && isset($_SESSION["username"])){
    if (isset($_POST["checkout"])){
        $stock_error = check_stock($_SESSION["username"]);
        if ($stock_error == -1){
            $order_num = make_order($_SESSION["username"], $_SESSION["total"]);
            header("LOCATION:cust_main.php?orders=show&added=".$order_num);
            return;
        }
        echo "<p class='warn'>Not enough stock for ".htmlspecialchars(get_prod_name($stock_error[0])).": only ".htmlspecialchars($stock_error[1])." left. please update or remove this item. Nothing was charged and no order was created.</p>";
    
    }
    if (isset($_POST["shop"])){
        header("LOCATION:cust_main.php?");
        return;
    }
    if (isset($_POST["update"])){
        $curr_cart = amount_in_cart($_SESSION["username"], $_POST["update"]);
        $item_amount = ($_POST["amount"] - $curr_cart);
        if ($item_amount != 0){
            echo "<p class='msg ok'>The quantity was updated.</p>";
            add_to_cart($_SESSION["username"], $_POST["update"], $item_amount);
        }
    }
     if (isset($_POST["remove"])){
        echo "<p class='msg ok'>The item was removed from your cart.</p>";
        remove_from_cart($_SESSION["username"], $_POST["remove"]);
    }
    echo "<h1> Your shopping cart </h1>";
    show_cart($_SESSION["username"]);
    ?>
    <form method="post" action="cust_main.php?cart=show">
        <button type="submit" name="checkout" value="checkout">Check out</button>
        <button class="secondary" type="submit" name="shop" value="stay">Continue shopping</button>
    </form>
    <?php

} else if (isset($_GET["orders"]) && isset($_SESSION["username"])){
    if (isset($_GET["added"])){
        
        echo "<p class='msg ok'>Thank you! Your order number is ".htmlspecialchars($_GET["added"]).".</p>";
    
    }
    echo "<h1> My orders </h1>";
    show_orders($_SESSION["username"]);
}
?>    
</main>
</html>