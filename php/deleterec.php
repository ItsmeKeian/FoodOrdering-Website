<?php
include('dbconnect.php');

try {
    // Ensure the 'id' parameter is set in the request
    $id = isset($_POST['id']) ? $_POST['id'] : null;

    if ($id === null) {
        echo json_encode(array("status" => 0, "message" => "No ID provided"));
        exit; // Exit early if no ID is provided
    }

    // Connect to the database
    $dbh = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Prepare the SQL query to delete the record by certif_id
    $qry = "DELETE FROM `orders` WHERE `orderid` = :id";
    $stmt = $dbh->prepare($qry);
    $stmt->bindParam(":id", $id, PDO::PARAM_INT); // Ensure the ID is treated as an integer

    // Execute the query
    $stmt->execute();

    // Check if any rows were affected (i.e., a record was deleted)
    if ($stmt->rowCount() > 0) {
        echo json_encode(array("status" => 1, "message" => "Client record successfully deleted."));
    } else {
        echo json_encode(array("status" => 0, "message" => "No record found to delete."));
    }

} catch (PDOException $e) {
    // Handle database errors
    echo json_encode(array("status" => 0, "message" => "Error deleting the record: " . $e->getMessage()));
}

$dbh = null; // Close the database connection
?>
