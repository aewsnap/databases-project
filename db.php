<?php

function connectDB()
{
    $config = parse_ini_file("/local/my_web_files/jehoppe/db.ini");
    $dbh = new PDO($config['dsn'], $config['username'], $config['password']);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $dbh;
}
function authenticate_cust($user,$passwrd){
    try {
        $dbh = connectDB();
        $hashed = hash('sha256',$passwrd);
        $stmt = $dbh->prepare('SELECT count(*) FROM customer where username = :username and password_hash = :passwd');
        $stmt->bindParam(':passwd',$hashed);
        $stmt->bindParam(':username',$user);
        $result = $stmt->execute();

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
}

function authenticate_emp($user,$passwrd){
    try {
        $dbh = connectDB();
        $hashed = hash('sha256',$passwrd);
        $stmt = $dbh->prepare('SELECT count(*) FROM employee where username = :username and password_hash = :passwd');
        $stmt->bindParam(':passwd',$hashed);
        $stmt->bindParam(':username',$user);
        $result = $stmt->execute();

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
}