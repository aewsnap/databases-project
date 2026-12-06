<?php
    require "db.php";
    session_start();
    $_SESSION["username"] = $_POST["username"];
    if (isset($_POST["logout"])) {
        session_destroy();
    }

?>
<?php 
    if(isset($_POST["login"])){
        $auth = authenticate_cust($_POST["username"],$_POST["password"]);
        if($auth == 1){
            header("LOCATION:main.php");
            return;
        }elseif($auth == 2){
            header("LOCATION:emp_main.php");
            return;
        }else {
            echo '<p style="color:red">incorrect username and password</p>';
        }
    }
?> 
<form action="login.php" method="post">
    <p>Username: <input type="text" value="username" name="username"></p>
    <p>Input: <input type="password" value="password" name="password"></p>
</form>
