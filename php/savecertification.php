<?php
include('dbconnect.php');

try {
    $ab = isset($_POST['a']) ? $_POST['a'] : '';
    $bb = isset($_POST['b']) ? $_POST['b'] : '';
    $cb = isset($_FILES['c']) ? $_FILES['c']['tmp_name'] : '';  // Get the uploaded file
    $db = isset($_POST['d']) ? $_POST['d'] : '';
    $eb = isset($_POST['e']) ? $_POST['e'] : '';

    // Check if any required fields are empty
    if (empty($ab) || empty($bb) || empty($cb) || empty($db)) {
        echo json_encode(['status' => 0, 'message' => 'Please complete all fields']);
        exit;
    }

    // Read the image file into a binary string
    $photo = file_get_contents($cb);
    
    // Connect to the database
    $dbh = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check for duplicate entry
    $checker = "SELECT * FROM `voters` WHERE `lastname` = :lastname";
    $fdup = $dbh->prepare($checker);
    $fdup->bindParam(":lastname", $bb);
    $fdup->execute();

    if ($fdup->rowCount() > 0) {
        echo json_encode(['status' => 2, 'message' => 'A record with this last name already exists.']);
    } else {
        // Insert the new record
        $qry = "INSERT INTO `voters`(`lastname`, `firstname`, `photo`, `votersiduser`, `password`) 
                VALUES (:a, :b, :c, :d, :e)";
        $stmt = $dbh->prepare($qry);
        $stmt->bindParam(":a", $ab);
        $stmt->bindParam(":b", $bb);
        $stmt->bindParam(":c", $photo, PDO::PARAM_LOB);  // Use LOB (Large Object) type for BLOB
        $stmt->bindParam(":d", $db);
        $stmt->bindParam(":e", $eb);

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
