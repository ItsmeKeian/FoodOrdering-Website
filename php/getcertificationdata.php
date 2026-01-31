<?php
include('dbconnect.php');

try {
    $id = isset($_POST['id']) ? $_POST['id'] : null;

    if ($id === null) {
        echo json_encode(array("status" => 0, "message" => "No ID provided"));
        exit;
    }

    // Connect to the database
    $dbh = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Query to fetch data by votersid
    $qry = "SELECT * FROM `voters` WHERE `votersid` = :id";
    $stmt = $dbh->prepare($qry);
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($data) {
        echo json_encode(array("status" => 1, "data" => $data));
    } else {
        echo json_encode(array("status" => 0, "message" => "Record not found"));
    }
} catch (PDOException $e) {
    echo json_encode(array("status" => 0, "message" => "Error: " . $e->getMessage()));
}

$dbh = null;
?>
