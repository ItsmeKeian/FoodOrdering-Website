<?php
include('dbconnect.php');

try {
    $ab = isset($_POST['a']) ? $_POST['a'] : "";

    $dbh = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME, DB_USER, DB_PASS);
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Use = instead of LIKE for exact match
    $qry = "SELECT * FROM `belmont_certification` WHERE `certif_id` = :ab";
    $stmt = $dbh->prepare($qry);
    $stmt->bindParam(":ab", $ab);
    $stmt->execute();

    $count = $stmt->rowCount();

    if ($count > 0) {
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        $a1 = $data["inv_date"];
        $a2 = $data["inv_no"];
        $a3 = $data["cust_name"];
        $a4 = $data["cust_address"];
        $a5 = $data["description"];
        $a6 = $data["model_no"];
        $a7 = $data["serial_no"];
        $a8 = $data["control_no"];
        $a9 = $data["certif_id"];

        $arr = array("a1" => $a1, "a2" => $a2, "a3" => $a3, "a4" => $a4, "a5" => $a5, "a6" => $a6, "a7" => $a7, "a8" => $a8, "a9" => $a9, "status" => 1);
    } else {
        $arr = array("status" => 0);
    }

    echo json_encode($arr);
} catch (PDOException $e) {
    $arr = array("err" => $e->getMessage());
    echo json_encode($arr);
}

$dbh = null;
?>