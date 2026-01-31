<?php
include('dbconnect.php');

try {
    $bb = isset($_POST['a']) ? $_POST['a'] : "";

    $dbh = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Use a prepared statement to prevent SQL injection
    $qry = "SELECT * FROM `orders` WHERE `fullname` LIKE :bb";
    $stmt = $dbh->prepare($qry);
    $searchTerm = "%$bb%";
    $stmt->bindParam(':bb', $searchTerm, PDO::PARAM_STR);
    $stmt->execute();

    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($clients) {
        echo json_encode($clients);
    } else {
        echo json_encode(["status" => 0, "message" => "No records found"]);
    }
} catch (PDOException $e) {
    echo json_encode(["status" => 0, "error" => $e->getMessage()]);
} finally {
    $dbh = null;
}
?>
