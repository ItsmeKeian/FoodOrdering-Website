<?php
	
include('dbconnect.php');  

try {
   
    $ab = isset($_POST['a']) ? $_POST['a'] : '';
    $bb = isset($_POST['b']) ? $_POST['b'] : '';
    $cb = isset($_POST['c']) ? $_POST['c'] : '';
    $db = isset($_POST['d']) ? $_POST['d'] : '';

  
    if (empty($ab) || empty($bb) || empty($cb) || empty($db)) {
        echo json_encode(['status' => 0, 'message' => 'Please complete all fields']);
        exit;
    }

    
    $dbh = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    
    $checker = "SELECT * FROM `account` WHERE `email` = :email";
    $fdup = $dbh->prepare($checker);
    $fdup->bindParam(":email", $bb);
    $fdup->execute();

    if ($fdup->rowCount() > 0) {
        
        echo json_encode(['status' => 2, 'message' => 'Email already exists']);
    } else {
        
        $qry = "INSERT INTO `account`(`fullname`, `email`, `password`, `confirmpassword`) VALUES (:a, :b, :c, :d)";
        $stmt = $dbh->prepare($qry);
        $stmt->bindParam(":a", $ab);
        $stmt->bindParam(":b", $bb);
        $stmt->bindParam(":c", $cb);
        $stmt->bindParam(":d", $db);

        if ($stmt->execute()) {
            echo json_encode(['status' => 1, 'message' => 'Registration successful']);
        } else {
            echo json_encode(['status' => 0, 'message' => 'Failed to register']);
        }
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 0, 'message' => 'Error: ' . $e->getMessage()]);
}

$dbh = null;

?>