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
    } else if (isset($_POST["cancel"])){
        if ($_SESSION["role"] == 2){
            header("LOCATION:emp_main.php");
            return; 
        }
        header("LOCATION:cust_main.php");
        return;
    }
    top_header();
?>

<?php 

if (isset($_POST["created"])){
    echo "<p class='msg ok'>Your account was created. Please log in.</p>";

}


?>
<?php 
    if(isset($_POST["login"])){
        $auth = authenticate_cust($_POST["username"],$_POST["password"]);
        if($auth == 0){
            echo '<p class="warn">Incorrect username and password</p>';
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
    if (!isset($_GET["form"]) && !isset($_GET["logout"])){
        ?> 
    <h1>Customer Login</h1>
    <form class="box" action="login.php" method="post">
            <label for="username">Username </label>
            <p><input type="text" id="username" name="username"></p>
            <label for="password">Password </label>
            <p><input type="password" id="password" name="password"></p>
            <p><button type="submit" name="login" value="login">Log in</button></p>
        </form>
<?php
//show the registration form
    } else if (isset($_GET["form"]) && $_GET["form"] === "reg"){
        if (isset($_POST["stopreg"])){
            //go back
            header("LOCATION:login.php");
            return;
        }
        if (isset($_POST["create"])){
            //check for status messages
            if ($_POST["password"] != $_POST["cpassword"]){
                echo "<p class='warn'>The two passwords do not match.</p>";
            } else if (mb_strlen($_POST["password"]) >= 8){
                echo "<p class='warn'>Password is not 8+ characters.</p>";
            } else{
                $result = add_cust($_POST["username"], $_POST["password"],$_POST["cpassword"],$_POST["firstname"],$_POST["lastname"],$_POST["email"],$_POST["address"]);
                if($result){
                    //on success, redirect
                    header("LOCATION:login.php");
                    return;
                } else {
                 echo "<p class='warn'>That username is already taken.</p>";    
                }
            }
            
            
        }
        ?>
        <h1>Create an account</h1>
        <form class="box" action="login.php?form=reg" method="post">
            <label for="username">Username </label>
            <p><input type="text" id="username" name="username"></p>
            <label for="password">Password </label>
            <p><input type="password" id="password" name="password"></p>
            <label for="cpass">Confirm password </label>
            <p><input type="password" id="password" name="cpassword"></p>
            <label for="firstname">First name </label>
            <p><input type="text" id="firstname" name="firstname"></p>
            <label for="lastname">Last name </label>
            <p><input type="text" id="lastname" name="lastname"></p>
            <label for="email">Email </label>
            <p><input type="text" id="email" name="email"></p>
            <label for="address">Shipping address </label>
            <p><input type="text" id="address" name="address"></p>
            <button type="submit" name="create" value="new_user">Register</button>
            <button class="secondary" type="submit" name="stopreg" value="cancel">Cancel</button>
        </form>
    <?php
    } else if (isset($_GET["form"]) && $_GET["form"] === "pass"){
        //needs sql functions
        if (isset($_POST["nochange"])){
            //go back
            header("LOCATION:cust_main.php");
            return;
        }
        if (isset($_POST["changepass"])){
            //update password then go back
            if ($_POST["conf"] != $_POST["newpass"]){
                echo "<p class='warn'>New passwords do not match.</p>";
            } else if ($_POST["newpass"] == $_POST["current"]){
                echo "<p class='warn'>New password same as old one.</p>";
            } else if (mb_strlen($_POST["newpass"]) >= 8){
                echo "<p class='warn'>New password is not 8 characters.</p>";
            } else{
                $update = change_password($_SESSION["username"], $_POST["current"], $_POST["newpass"], $_POST["conf"]);
            }
            if ($update){
                header("LOCATION:cust_main.php");
                return;
            } else {
                
                header("LOCATION:login.php?form=pass&failed=true");
                return;
            }
        }
    if ($_SESSION["role"] == 1){
        echo "<p class='welcome'>Welcome, ".htmlspecialchars(cust_name($_SESSION["username"]))."!</p>";
    } else if ($_SESSION["role"] == 2){
        echo "<p class='welcome'>Welcome, ".htmlspecialchars($_SESSION["username"])."!</p>";
    }

    if (isset($_GET["failed"])){
        echo "<p class='warn'>Wrong password.</p>";
    }
    ?>
    <h1>Change password</h1>
        <form class="box" action="login.php?form=pass" method="post">
            <label for="current">Current password </label>
            <p><input type="password" id="current" name="current"></p>
            <label for="newpass">New password (at least 8 characters) </label>
            <p><input type="password" id="newpass" name="newpass"></p>
            <label for="conf">Confirm password </label>
            <p><input type="password" id="conf" name="conf"></p>
            <button type="submit" name="changepass" value="change">Change password</button>
            <button class="secondary" type="submit" name="nochange" value="cancel">Cancel</button>
        </form>
        <?php
    } else {
        
        if ($_SESSION["role"] == 1){
            echo "<p class='welcome'>Welcome, ".htmlspecialchars(cust_name($_SESSION["username"]))."!</p>";
        } else if ($_SESSION["role"] == 2){
            echo "<p class='welcome'>Welcome, ".htmlspecialchars($_SESSION["username"])."!</p>";
        }
        ?>
        <h1>Logout</h1>
        <div>
        <form action="login.php" method="post">
            <button type="submit" name="logout_conf" value="conf">Log out</button>
            <button class="secondary" type="submit" name="cancel" value="cancel">Stay logged in</button>
        </form>
        </div>
    <?php
    }
?>


</main>