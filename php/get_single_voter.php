<?php
include('dbconnect.php');

if (isset($_POST['votersid'])) {
    $votersid = $_POST['votersid'];

    try {
        $dbh = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
        $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $qry = "SELECT * FROM voters WHERE votersid = ?";
        $stmt = $dbh->prepare($qry);
        $stmt->execute([$votersid]);
        $client = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($client) {
            if (!empty($client['photo'])) {
                $client['photo'] = base64_encode($client['photo']);
            } else {
                $client['photo'] = null;
            }
            echo json_encode($client);
        } else {
            echo json_encode(["status" => 0, "message" => "Record not found."]);
        }

        $dbh = null;
    } catch (PDOException $e) {
        echo json_encode(["status" => 0, "message" => "Error: " . $e->getMessage()]);
    }
}
?>
