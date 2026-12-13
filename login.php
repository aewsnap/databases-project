<main>
<?php
    require "db.php";
    require "common.php";
    if (isset($_POST["logout_conf"])) {
        session_destroy();
        session_start();
        $_SESSION["signout"] = 1;
        header("LOCATION:cust_main.php");
        return;
    }
    top_header();
?>

<?php 
if (isset($_POST["register"])){

}
?>
<?php 
    if(isset($_POST["login"])){
        $auth = authenticate_cust($_POST["username"],$_POST["password"]);
        if($auth == 0){
            echo '<p style="color:red">incorrect username and password</p>';
        }else{
            $_SESSION["username"] = $_POST["username"];
            $_SESSION["role"] = $auth;
            $_SESSION["signout"] = null;
            if ($_SESSION["role"] == 1){
                header("LOCATION:cust_main.php");
            } else {
                header("LOCATION:emp_main.php");
            }
            return;
        }
    }
    if (!isset($_GET["logout"])){
        ?> 
    <h1>Customer Login</h1>
    <form class="box" action="login.php" method="post">
        <p>Username: <input type="text"  name="username"></p>
        <p>Input: <input type="password"  name="password"></p>
        <p><input type="submit" name="login" value="Log in"></p>
    </form>
<?php
    } else {

        ?>
        <p>Welcome, <?=htmlspecialchars(cust_name($_SESSION["username"]))?>!</p>
        <h1>Logout</h1>
        <div>
        <form action="login.php" method="post">
            <p><input type="submit" name="logout_conf" value="Log out" color="blue">
            <input type="submit" name="cancel" value="Stay logged in" color="grey">
            </p>
        </form>
        </div>
    <?php
        if (isset($_POST["cancel"])){
            header("LOCATION:cust_main.php");
            return;
        }
    }
?>


</main>