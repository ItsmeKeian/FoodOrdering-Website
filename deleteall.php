<?php
header('Content-Type: application/json');
include('php/dbconnect.php');

try {
    // Create DB connection here like in deleterec.php
    $dbh = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "DELETE FROM orders"; // Your actual table name

    $stmt = $dbh->prepare($sql);
    $stmt->execute();

    echo json_encode(['status' => 1, 'message' => 'All records deleted successfully']);
} catch (PDOException $e) {
    echo json_encode(['status' => 0, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
