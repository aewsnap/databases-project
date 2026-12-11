<head>
    <link rel="stylesheet" href="style.css">
</head>

<?php 
if (session_status === PHP_SESSION_NONE){
    session_start();
}
?>
<?php
function top_header(){
 ?>
    <header>
        <p align="left">
            Husky Store
        <ul>
            <a href="cust_main.php">Shop</a>
            <a href="login.php">Login</a>
            <a href="login.php?=">Register</a>
                
        </ul>
    </p>
    </header>
<?php
}
?>