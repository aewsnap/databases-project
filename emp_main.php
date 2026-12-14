<main>
<?php
require "db.php";
require "common.php";
top_header();


if (first_time_employee($_SESSION["username"])){
    
    if (isset($_GET["pass"])){
        if ($_POST["newpass"] != $_POST["conf"]){
            echo "<p class='warn'>The two passwords do not match.</p>";
        } else if (mb_strlen($_POST["newpass"]) >= 8){
             echo "<p class='warn'>Password is not 8+ characters.</p>";
        } else{
            if (!emp_password_set($_SESSION["username"],$_POST["newpass"], $_POST["conf"])){
                echo "<p class='warn'>New password same as old password.</p>";
            }
        }
    }
    ?>
    <h1>Set your new password</h1>
    <p>This is your first login. Please replace the temporary password you recieved.</p>
        <form class="box" action="emp_main.php?pass=reset" method="post">
            <label for="newpass">New password (at least 8 characters) </label>
            <p><input type="password" id="newpass" name="newpass"></p>
            <label for="conf">Confirm password </label>
            <p><input type="password" id="conf" name="conf"></p>
            <button type="submit" name="changepass" value="change">Set password</button>
        </form>
        <?php
} else {


if (isset($_GET["prod"]) && isset($_GET["num"])) {

    if (isset($_POST["pChange"])) {
        priceUpdate($_SESSION["username"],$_GET["num"], $_POST["pChange"]);
        header("Location: emp_main.php?prod=" . ($_GET["prod"]) . "&num=" . ($_GET["num"]));
        exit();
    }

    if (isset($_POST["sChange"])) {
        stockUpdate($_SESSION["username"],$_GET["num"], $_POST["sChange"]);
        header("Location: emp_main.php?prod=" . ($_GET["prod"]) . "&num=" . ($_GET["num"]));
        exit();
    }
}
?>

<?php
if(isset($_SESSION['username'])){
?>

    <p class="welcome">Welcome, <?=htmlspecialchars($_SESSION["username"])?>!</p>

<?php
} elseif(isset($_POST["signout"])){
    ?>
    <p class = "msg ok">You have been logged out</p>
    <?php
}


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
            if ($row[6]){
                echo "<td>" . "discontinued" . "</td>";
            } else {
                echo "<td>" . "active" . "</td>";
            }
           
            
            echo "<td>";
            echo "<form method='post'>";
            echo "<a href ='emp_main.php?prod=".$row[1]."&num=". $row[0] ."'>Select</a>";
            echo "</form>";
            
        }
        
    ?>

        </tr>
    </table>

<?php


if(isset($_GET['prod'])){
    $row = $products[$_GET["num"]-1];
    echo "<h1>".$_GET['prod']." (product ".$_GET["num"].")</h1>";
?>

   
    <table>
    
        <td>
            <h3>Change Price</h3>
            <p>New Price ($)</p>
            <?php
            echo "<form method='post' action='emp_main.php?prod=".$row[1]."&num=".$_GET["num"]."'>";
                
                echo "<p><input type='number' name='pChange' value ='".$row[3]."' ></p>";
                ?>
                <button type = "submit">Save Price</button>
            </form>
        </td>
    
    
        <td>
            <h3>Restock</h3>
            <?php
            echo "<p>New stock quanity (now ".$row[4].")</p>";
            
            echo "<form method='post' action='emp_main.php?prod=".$row[1]."&num=".$_GET["num"]."'>";
                echo "<p><input type='number' name='sChange' value ='".$row[4]."' ></p>";
                ?>
                <button type = "submit" >Save Stock</button>
            </form>
        </td> 


    </table>
<?php




    $stockHis = prodStockHistory($_GET["num"]);
?>
    <h2>Stock History</h2>
    <table>
        <th>When</th>
        <th>Action</th>
        <th>Old_Stock</th>
        <th>New_Stock</th>
        <th>Change</th>
        <th>By</th>
        <th>Order</th>
    <tr>
<?php
    foreach($stockHis as $his){
        echo "<tr>";
        echo "<td>" . htmlspecialchars($his[0]) . "</td>";
        echo "<td>" . htmlspecialchars($his[1]) . "</td>";
        echo "<td>" . htmlspecialchars($his[2]) . "</td>";
        echo "<td>" . htmlspecialchars($his[3]) . "</td>";
        if($his[5]>0){
            echo "<td>+" . htmlspecialchars($his[4]) . "</td>";
        }else{
            echo "<td>" . htmlspecialchars($his[4]) . "</td>";
        }
        echo "<td>" . htmlspecialchars($his[5]) . "</td>";
        echo "<td>" . htmlspecialchars($his[6]) . "</td>";
    }

?>
    </tr>
    </table>
<?php  

    $priceHis = prodPriceHistory($_GET["num"]);
?>
    <h2>Price History</h2>
    <table>
        <th>When</th>
        <th>Action</th>
        <th>Old_Price</th>
        <th>New_Price</th>
        <th>Change</th>
        <th>By</th>
        <th>Order</th>
    <tr>
<?php
    foreach($priceHis as $his){
        echo "<tr>";
        echo "<td>" . htmlspecialchars($his[0]) . "</td>";
        echo "<td>" . htmlspecialchars($his[1]) . "</td>";
        echo "<td>" . htmlspecialchars($his[2]) . "</td>";
        echo "<td>" . htmlspecialchars($his[3]) . "</td>";
        if($his[5]>0){
            echo "<td>+" . htmlspecialchars($his[4]) . "</td>";
        }else{
            echo "<td>-" . htmlspecialchars($his[4]) . "</td>";
        }
        echo "<td>" . htmlspecialchars($his[5]) . "</td>";
        echo "<td>" . htmlspecialchars($his[6]) . "</td>";
    }

?>
    </tr>
    </table>
<?php
}
}
?>

</main>
