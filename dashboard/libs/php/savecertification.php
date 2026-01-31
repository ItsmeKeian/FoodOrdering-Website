<?php
include('dbconnect.php');  

try {
    $ab = isset($_POST['a']) ? $_POST['a'] : '';
    $bb = isset($_POST['b']) ? $_POST['b'] : '';
    $cb = isset($_POST['c']) ? $_POST['c'] : '';
    $db = isset($_POST['d']) ? $_POST['d'] : '';
    $eb = isset($_POST['e']) ? $_POST['e'] : '';
    $fb = isset($_POST['f']) ? $_POST['f'] : '';
    $gb = isset($_POST['g']) ? $_POST['g'] : '';
    $hb = isset($_POST['h']) ? $_POST['h'] : '';

    // Check if any required fields are empty
    if (empty($ab) || empty($bb) || empty($cb) || empty($db)) {
        echo json_encode(['status' => 0, 'message' => 'Please complete all fields']);
        exit;
    }

    $dbh = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check for duplicate invoice number
    $checker = "SELECT * FROM `belmont_certification` WHERE `inv_no` = :inv_num";
    $fdup = $dbh->prepare($checker);
    $fdup->bindParam(":inv_num", $bb);
    $fdup->execute();

    if ($fdup->rowCount() > 0) {
        echo json_encode(['status' => 2, 'message' => 'A record with this invoice number already exists.']);
    } else {
        // Insert new record
        $qry = "INSERT INTO `belmont_certification`(`inv_date`, `inv_no`, `cust_name`, `cust_address`, `description`, `model_no`, `serial_no`, `control_no`) VALUES (:a, :b, :c, :d, :e, :f, :g, :h)";
        $stmt = $dbh->prepare($qry);
        $stmt->bindParam(":a", $ab);
        $stmt->bindParam(":b", $bb);
        $stmt->bindParam(":c", $cb);
        $stmt->bindParam(":d", $db);
        $stmt->bindParam(":e", $eb);
        $stmt->bindParam(":f", $fb);
        $stmt->bindParam(":g", $gb);
        $stmt->bindParam(":h", $hb);

        if ($stmt->execute()) {
            echo json_encode(['status' => 1, 'message' => 'Record saved successfully.']);
        } else {
            echo json_encode(['status' => 0, 'message' => 'Failed to save record.']);
        }
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 0, 'message' => 'Error: ' . $e->getMessage()]);
}

$dbh = null;
?>