<?php 
include('dbconnect.php');

try {
    $type  = isset($_POST['type']) ? $_POST['type'] : "";

    $dbh = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($type == "certif") {
        // Get the latest certificate by ID
        $qry = "SELECT * FROM `belmont_certification` ORDER BY certif_id DESC LIMIT 1";
        $stmt = $dbh->prepare($qry);
        $stmt->execute();

        $count = $stmt->rowCount();

        if ($count > 0) {
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            $a9 = $data["certif_id"]; // this was missing!
            $arr = array("a9" => $a9, "status" => 1);
        } else {
            $arr = array("status" => 0);
        }

        echo json_encode($arr);
    } else {
        echo json_encode(array("status" => 0, "error" => "Invalid type"));
    }
} catch (PDOException $e) {
    echo json_encode(array("status" => 0, "err" => $e->getMessage()));
}

$dbh = null;
?>
