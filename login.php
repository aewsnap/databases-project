<?php
    require "db.php";
    require "common.php";
    if (isset($_POST["logout"])) {
        session_destroy();
    }
    top_header();
?>
<h1>Customer Login</h1>
<?php 
    if(isset($_POST["login"])){
        $auth = authenticate_cust($_POST["username"],$_POST["password"]);
        if($auth == 0){
            echo '<p style="color:red">incorrect username and password</p>';
        }else{
            $_SESSION["username"] = $_POST["username"];
            $_SESSION["role"] = $auth;
            if ($_SESSION["role"] == 1){
                header("LOCATION:cust_main.php");
            } else {
                header("LOCATION:emp_main.php");
            }
            return;
        }
    }
?> 

<div>
<form action="login.php" method="post">
    <p>Username: <input type="text"  name="username"></p>
    <p>Input: <input type="password"  name="password"></p>
    <p><input type="submit" name="login" value="Log in"></p>
</form>
</div>
