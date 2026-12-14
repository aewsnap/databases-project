<?php


function connectDB()
{
    $config = parse_ini_file("/local/my_web_files/jehoppe/db.ini");
    $dbh = new PDO($config['dsn'], $config['username'], $config['password']);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $dbh;
};

function authenticate_cust($user,$passwrd){
    try {
        
        $dbh = connectDB();
        $hashed = hash('sha256',$passwrd);
        $stmt = $dbh->prepare('SELECT count(*) FROM customer where username = :username and password_hash = :passwd');
        $stmt->bindParam(':passwd', $hashed);
        $stmt->bindParam(':username',$user);
        $stmt->execute();
        $result= $stmt->fetch();
        $result= (int) $result[0];
        if($result > 0){
            $row=$stmt->fetch();
            $dbh = null;
            return 1;
        }else{
            $dbh = null;
            return authenticate_emp($user,$passwrd);
        }
        
    }catch(PDOException $e){
        print "Error!" . $e->getMessage() . "<br/>";

        die();
    }
};

function authenticate_emp($user,$passwrd){
    try {
        $dbh = connectDB();
        $hashed = hash('sha256',$passwrd);
        $stmt = $dbh->prepare('SELECT count(*) FROM employee where username = :username and password_hash = :passwd');
        $stmt->bindParam(':passwd',$hashed);
        $stmt->bindParam(':username',$user);
       $stmt->execute();
        $result= $stmt->fetch();
        $result= (int) $result[0];
        if($result > 0){
            $row=$stmt->fetch();
            $dbh = null;
            return 2;
        }else{
            $dbh = null;
            return 0;
        }
    }catch(PDOException $e){
        print "Error!" . $e->getMessage() . "<br/>";

        die();
    }
};
?>

<?php
function product_table($category)
{
//connect to database
//retrieve the data and display
try {
    $dbh = connectDB();
    //get product name, description, price and no. in stock
    $statement = $dbh->prepare("SELECT product_name as 'Product', item_description as 'Description', price as 'Price', stock as 'In stock' FROM products WHERE category = :category and discontinued = false ORDER BY product_id asc");
    $statement->bindParam(":category", $category);
    $statement->execute();
    $out = $statement->fetchAll();
    $dbh = null;
    return $out;
} catch (PDOException $e) {
    print "Error!" . $e->getMessage() . "<br/>";
    die();
}
};
?>

<?php
function add_cust($user, $pass, $cpass, $first, $last, $email, $address){
    if ($pass != $cpass){
        return false;
    }
    try {
        $dbh = connectDB();
        //check if username exists
        $check = $dbh->prepare("SELECT COUNT(*) FROM customer WHERE username = :user");
        $check->bindParam(":user", $user);
        $check->execute();
        $out=$check->fetch();
        $out= (int) $out[0];
        if ($out != 0){
            $dbh = null;
            return false;
        }
        
        $hashed = hash('sha256',$pass);
        //get product name, description, price and no. in stock
        //this needs to change to not include id once joel changes database to be autoincrement
        $statement = $dbh->prepare("INSERT INTO customer 
        (username, address, first_name, last_name, password_hash, email) VALUES (:user, :address, :first, :last, :pass, :email)");
        $statement->bindParam(":user", $user);
        $statement->bindParam(":address", $address);
        $statement->bindParam(":first", $first);
        $statement->bindParam(":last", $last);
        $statement->bindParam(":pass", $hashed);
        $statement->bindParam(":email", $email);
        $statement->execute();
        $dbh = null;
        return true;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
};
?>


<?php
function emp_password_set($user, $new, $conf){
    if ($new != $conf){
        return false;
    }
    try {
        $dbh = connectDB();
        $new_hashed = hash('sha256', $new);
        $compare = $dbh->prepare("SELECT password_hash FROM employee WHERE username = :user");
        $compare->bindParam(":user", $user);
        $compare->execute();
        $comp = $compare->fetch();
        if ($new_hashed == $comp[0]){
            $dbh = null;
            return false;
        }
        //get product name, description, price and no. in stock
        //this needs to change to not include id once joel changes database to be autoincrement
        $statement = $dbh->prepare("UPDATE employee SET password_hash = :new, change_pass = false WHERE username = :user");
        $statement->bindParam(":user", $user);
        $statement->bindParam(":new", $new_hashed);
        $statement->execute();
        $dbh = null;
        return true;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
};
?>


<?php
function change_password($user, $curr, $new, $conf){
    if ($new != $conf){
        return false;
    }
    if (authenticate_cust($user,$curr) == 0){
        return false;
    }
    try {
        $dbh = connectDB();
        
        $curr_hashed = hash('sha256',$curr);
        $new_hashed = hash('sha256', $new);
        //get product name, description, price and no. in stock
        //this needs to change to not include id once joel changes database to be autoincrement
        $statement = $dbh->prepare("UPDATE customer SET password_hash = :new
        WHERE username = :user and password_hash = :current");
        $statement->bindParam(":user", $user);
        $statement->bindParam(":new", $new_hashed);
        $statement->bindParam(":current", $curr_hashed);
        $statement->execute();
        $dbh = null;
        return true;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
};
?>

<?php
function cust_name($user){   
    try{
       $dbh = connectDB();
       $statement = $dbh->prepare("SELECT first_name, last_name FROM customer WHERE username = :username");
       $statement->bindParam(":username", $user);
       $statement->execute();
       $out =$statement->fetch();
       $dbh = null;
       return $out["first_name"].' '.$out["last_name"];
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
     }
};
?>


<?php
function check_stock($user){
    $user = get_cust_id($user);
    try{
       $dbh = connectDB();
       $statement = $dbh->prepare("SELECT product_id, quantity FROM shopping_cart WHERE customer_id = :username");
       $statement->bindParam(":username", $user);
       $statement->execute();
       while (($out = $statement->fetch()) != false){
         $prod = $out[0];
         $amount = $out[1];
         $curr = $dbh->prepare("SELECT stock FROM products WHERE product_id = :prod");
         $curr->bindParam(":prod", $prod);
         $curr->execute();
         $instock = $curr->fetch();
         if ($amount > $instock[0]){
            $final[0] = $out[0];
            $final[1] = $instock[0];
            $dbh = null;
            return $final;
         }
       }
       $dbh = null;
       return -1; 
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
     }
}
?>


<?php
function make_order($user, $total){
    try {
        $dbh = connectDB();
        $user = get_cust_id($user);
        $statement = $dbh->prepare("CALL checkout(:user, @order_id, @out_stock)");
        $statement->bindParam(":user", $user);
        $statement->execute();
        $outStmt = $dbh->query("SELECT @order_id AS id, @out_stock AS no_stock");
        $outputs = $outStmt->fetch(PDO::FETCH_ASSOC);
        $id = $outputs['id'] ?? null;
        $no_stock = $outputs['no_stock'] ?? null;
        $dbh = null;
        return $id;
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
};
?>

<?php
function cart_size($user){
    $user = get_cust_id($user);
    try{
       $dbh = connectDB();
       $statement = $dbh->prepare("SELECT count(*) FROM shopping_cart WHERE customer_id = :username");
       $statement->bindParam(":username", $user);
       $statement->execute();
       $out =$statement->fetch();
       $dbh = null;
       if ($out != false){
            return $out[0];
       }
       return 0; 
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
     }
}
?>

<?php
function amount_in_cart($user, $item){
    $item = get_prod_id($item);
    $user = get_cust_id($user);
    try{
       $dbh = connectDB();
        //get product no. in cart
        $statement = $dbh->prepare("SELECT quantity FROM shopping_cart WHERE product_id = :product_id and customer_id = :customer_id");
        $statement->bindParam(":customer_id", $user);
        $statement->bindParam(":product_id", $item);
        $statement->execute();
        $out = $statement->fetch();
        $dbh = null;
        return $out[0];
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
     }
};
?>


<?php
function get_prod_id($name){

    try {
    $dbh = connectDB();
    //get product name, description, price and no. in stock
    
    $statement = $dbh->prepare("SELECT product_id FROM products WHERE product_name = :name");
    $statement->bindParam(":name", $name);
    $statement->execute();
    $out = $statement->fetch();
    $dbh = null;
    return $out[0];
} catch (PDOException $e) {
    print "Error!" . $e->getMessage() . "<br/>";
    die();
}
};
?>

<?php
function get_emp_id($name){
    try {
    $dbh = connectDB();
    //get product name, description, price and no. in stock
    
    $statement = $dbh->prepare("SELECT employee_id FROM employee WHERE username = :name");
    $statement->bindParam(":name", $name);
    $statement->execute();
    $out = $statement->fetch();
    $dbh = null;
    return $out[0];
} catch (PDOException $e) {
    print "Error!" . $e->getMessage() . "<br/>";
    die();
}
};
?>

<?php
function get_cust_id($name){
    try {
    $dbh = connectDB();
    //get product name, description, price and no. in stock
    
    $statement = $dbh->prepare("SELECT customer_id FROM customer WHERE username = :name");
    $statement->bindParam(":name", $name);
    $statement->execute();
    $out = $statement->fetch();
    $dbh = null;
    return $out[0];
} catch (PDOException $e) {
    print "Error!" . $e->getMessage() . "<br/>";
    die();
}
};
?>

<?php
function get_prod_name($id){
    try {
    $dbh = connectDB();
    //get product name, description, price and no. in stock
    
    $statement = $dbh->prepare("SELECT product_name FROM products WHERE product_id = :id");
    $statement->bindParam(":id", $id);
    $statement->execute();
    $out =  $statement->fetch();
    $dbh = null;
    return $out[0];
} catch (PDOException $e) {
    print "Error!" . $e->getMessage() . "<br/>";
    die();
}
};
?>

<?php 
function find_cart($user){
    try {
    $dbh = connectDB();
    //get product name, description, price and no. in stock
    $user = get_cust_id($user);
    $statement = $dbh->prepare("SELECT p.product_name as 'Product', p.price as 'Price', sc.quantity as 'Quantity', (p.price * sc.quantity) AS 'Subtotal ' FROM shopping_cart AS sc INNER JOIN products AS p ON sc.product_id = p.product_id WHERE sc.customer_id = :customer_id");
    $statement->bindParam(":customer_id", $user);
    $statement->execute();
    $out = $statement->fetchAll();
    $dbh = null;
    return $out;
    
} catch (PDOException $e) {
    print "Error!" . $e->getMessage() . "<br/>";
    die();
}
};
?>

<?php 
function find_order_items($order_id) {
    try {
        $dbh = connectDB();
        $statement = $dbh->prepare(
            "SELECT oi.product_id AS 'Product ID',
                    p.product_name AS 'Product',
                    oi.order_price AS 'Price at order',
                    oi.quantities AS 'Quantity',
                    (oi.order_price * oi.quantities) AS 'Subtotal'
             FROM order_items AS oi
             INNER JOIN products AS p ON oi.product_id = p.product_id
             WHERE oi.order_id = :order_id
             ORDER BY oi.product_id ASC"
        );
        $statement->bindParam(":order_id", $order_id);
        $statement->execute();
        $out = $statement->fetchAll(PDO::FETCH_ASSOC);
        $dbh = null;
        return $out;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
?>


<?php
function remove_from_cart($user, $product){
    try {
        $dbh = connectDB();
        $user = get_cust_id($user);
        $product = get_prod_id($product);
        $check = $dbh->prepare("SELECT quantity FROM shopping_cart WHERE customer_id = :customer_id and product_id = :product");
        $check->bindParam(":customer_id", $user);
        $check->bindParam(":product", $product);
        $check->execute();
        $check = $check->fetch();
        if ($check != false){
            $statement = $dbh->prepare("DELETE FROM shopping_cart WHERE customer_id = :customer_id and product_id = :product");
            $statement->bindParam(":customer_id", $user);
            $statement->bindParam(":product", $product);
            $statement->execute();
            $dbh = null;
            return true;
        } else {
            $dbh = null;
            return false;
        }
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
};
?>

<?php
function first_time_employee($user){
    try{
       $dbh = connectDB();
       $statement = $dbh->prepare("SELECT Change_pass FROM employee WHERE username = :username");
       $statement->bindParam(":username", $user);
       $statement->execute();
       $out =$statement->fetch();
       $dbh = null;
       return $out[0];
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
     }
}
?>

<?php

function add_to_cart($username, $product, $quantity){
    try {
        $dbh = connectDB();
        $user = get_cust_id($username);
        $product = get_prod_id($product);
        $check = $dbh->prepare("SELECT quantity FROM shopping_cart WHERE customer_id = :customer_id and product_id = :product");
        $check->bindParam(":customer_id", $user);
        $check->bindParam(":product", $product);
        $check->execute();
        $check = $check->fetch();
        cart_size($username);
        if ($check != false){
            $statement = $dbh->prepare("UPDATE shopping_cart SET quantity = quantity + :quantity WHERE customer_id = :customer_id and product_id = :product");
            $statement->bindParam(":customer_id", $user);
            $statement->bindParam(":quantity", $quantity);
            $statement->bindParam(":product", $product);
            $statement->execute();
            $dbh = null;
            return true;
        } else {

            $statement = $dbh->prepare("INSERT INTO shopping_cart 
            (customer_id, product_id, quantity) VALUES (:user, :product, :quantity)");
            $statement->bindParam(":user", $user);
            $statement->bindParam(":quantity", $quantity);
            $statement->bindParam(":product", $product);
            $statement->execute();
            $dbh = null;
            return true;
        }
    }catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
};
?>
<?php
function empProducts(){
    try {
        $dbh = connectDB();
        //get product name, description, price and no. in stock
        $statement = $dbh->prepare("SELECT product_id as 'ID', product_name as 'Product', category as 'Category', price as 'Price', stock as 'In stock', advised_thresh as 'Threshold', discontinued as 'Status' FROM products ORDER BY product_id asc");
        $statement->execute();
        $out = $statement->fetchAll();
        $dbh = null;
        return $out;

    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
};

?>

<?php
function prodStockHistory($num){
    try{
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT Time as 'When', action as 'Action', old_stock as 'Old Stock', new_stock as 'New Stock',
        (new_stock-old_stock) as 'Change', employee_id as 'Emp', customer_id as 'Cust' , order_id as 'Order' 
        FROM product_history 
        where product_id = :id and (new_stock-old_stock) != 0 
        ORDER BY Time" );
        $statement->bindParam(":id",$num);
        $statement->execute();
        $out = $statement->fetchAll();
        $dbh = null;
        return $out;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
}
?>


<?php
function prodPriceHistory($num){
    try{
        $dbh = connectDB();
        $statement = $dbh->prepare("SELECT Time as 'When', action as 'Action', old_price as 'Old Price', new_price as 'New Price',
        (old_price-new_price) as 'Change', employee_id as 'Emp', customer_id as 'Cust' , order_id as 'Order' 
        FROM product_history 
        where product_id = :id and (new_price-old_price) != 0 
        ORDER BY Time" );
        $statement->bindParam(":id",$num);
        $statement->execute();
        $out = $statement->fetchAll();
        $dbh = null;
        return $out;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
};
?>

<?php 
function priceUpdate($emp,$num,$price){
    $emp = get_emp_id($emp);
    try{
        $dbh = connectDB();
        $before = $dbh->prepare("SELECT price FROM products where product_id = :id");
        $before->bindParam(":id", $num);
        $before->execute();
        $before = $before->fetch();
        $old = $before[0];

        $statement = $dbh->prepare("UPDATE products SET price = :price WHERE product_id = :id");
        $statement->bindParam(":id", $num);
        $statement->bindParam(":price", $price);
        $statement->execute();

        $history  = $dbh->prepare("CALL log_product_update(:id,:emp,NULL,NULL,NULL,:old,NULL,:new,'UPDATE')");
        $history->bindParam(":id",$num);
        $history->bindParam(":emp",$emp);
        $history->bindParam(":old",$old);
        $history->bindParam(":new",$price);
        $history->execute();



        $dbh = null;
        return;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
    /*IN in_product_id INT,
	IN in_employee_id INT,
	IN in_customer_id INT,
	IN in_order_id INT,
	IN in_old_stock INT,
	IN in_old_price DECIMAL(10,2),
	IN in_new_stock INT,
	IN in_new_price DECIMAL(10,2),
	IN in_action_type ENUM('INSERT', 'UPDATE', 'DELETE') */
};
?>

<?php
function stockUpdate($name, $num, $stock){
    $name = get_emp_id($name);
    try{
        $dbh = connectDB();
        $before = $dbh->prepare("SELECT stock FROM products WHERE product_id = :id");
        $before->bindParam(":id", $num);
        $before->execute();
        $before = $before->fetch();

        $statement = $dbh->prepare("UPDATE products SET stock = :stock WHERE product_id = :id");
        $statement->bindParam(":id", $num);
        $statement->bindParam(":stock", $stock);
        $statement->execute();

        $update = $dbh->prepare("CALL log_product_update(:num, :name, null, null, :old, null, :new, null, 'UPDATE')");
        $update->bindParam(":num", $num);
        $update->bindParam(":name", $name);
        $update->bindParam(":old", $before[0]);
        $update->bindParam(":new", $stock);
        $update->execute();
        $dbh = null;
        return;
    } catch (PDOException $e) {
        print "Error!" . $e->getMessage() . "<br/>";
        die();
    }
};
?>
