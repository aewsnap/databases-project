<?php
require "db.php";
require "common.php";
session_start();
top_header();
?>
<Header>
    <form action="emp_main.php" method="post"></form>
    <h1>Husky Store</h1>
    <nav>
        <ul>
            <li href=""> Products</li>
            <li><input type="submit"> Logout</li>
        </ul>
    </nav>
</Header>



