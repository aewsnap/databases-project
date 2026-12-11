
<head>
    <link rel="stylesheet" href="style.css">
</head>

<h1>Customer Login</h1>
<?php
    require "db.php";
    session_start();
    if (isset($_POST["logout"])) {
        session_destroy();
    }

?>
<?php 
    if(isset($_POST["login"])){
        $_SESSION["username"] = $_POST["username"];
        $auth = authenticate_cust($_POST["username"],$_POST["password"]);
        if($auth == 1){
            echo "<p>hi</p>";
            header("LOCATION:cust_main.php");
            return;
        }elseif($auth == 2){
            header("LOCATION:emp_main.php");
            return;
        }else {
            echo '<p style="color:red">incorrect username and password</p>';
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
