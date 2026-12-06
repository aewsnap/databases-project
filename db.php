


<?php
function product_table()
{
//connect to database
//retrieve the data and display
try {
    //TODO: $dbh = connectDB();
    //get product name, description, price and no. in stock
    $statement = $dbh->prepare("SELECT product_name as 'Product', item_description as 'Description', price as 'Price', stock as 'In stock' FROM products WHERE category = :category ORDER BY product_id asc");
    $statement->bindParam(":category", $category);
    $statement->execute();
    return $statement->fetchAll();
    //TODO: $dbh = null;
} catch (PDOException $e) {
    print "Error!" . $e->getMessage() . "<br/>";
    die();
}
};
?>