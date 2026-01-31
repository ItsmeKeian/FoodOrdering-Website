<?php
include('dbconnect.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $votersid = $_POST['votersid'];
    $votersiduser = $_POST['votersiduser'];
    $lastname = $_POST['lastname'];
    $firstname = $_POST['firstname'];
    $password = $_POST['password'];

    try {
        $dbh = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
        $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $qry = "UPDATE voters SET votersiduser = ?, lastname = ?, firstname = ?,  password = ? WHERE votersid = ?";
        $stmt = $dbh->prepare($qry);
        $stmt->execute([$votersiduser, $lastname, $firstname, $password, $votersid]);

        echo json_encode(["status" => 1, "message" => "Record updated successfully."]);
    } catch (PDOException $e) {
        echo json_encode(["status" => 0, "message" => "Update failed: " . $e->getMessage()]);
    }
}
?>
