<?php
include('php/dbconnect.php');

try {
  $fullname = $_POST['fullname'] ?? '';
  $phone = $_POST['phone'] ?? '';
  $email = $_POST['email'] ?? '';
  $address = $_POST['address'] ?? '';
  $items = isset($_POST['items']) ? json_decode($_POST['items'], true) : [];

  if (!$fullname || !$phone || !$email || !$address || empty($items)) {
    echo json_encode(['status' => 0, 'message' => 'Incomplete fields or empty cart']);
    exit;
  }

  $dbh = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
  $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  $stmt = $dbh->prepare("INSERT INTO orders 
    (fullname, phone, email, address, item_name, price, quantity, total, food_image, serial_no)
    VALUES (:fullname, :phone, :email, :address, :item_name, :price, :quantity, :total, :food_image, :serial_no)");

  foreach ($items as $item) {
    $stmt->execute([
      ':fullname' => $fullname,
      ':phone' => $phone,
      ':email' => $email,
      ':address' => $address,
      ':item_name' => $item['name'],
      ':price' => $item['price'],
      ':quantity' => $item['qty'],
      ':total' => $item['total'],
      ':food_image' => $item['foodImg'],
      ':serial_no' => $item['sn']
    ]);
  }

  echo json_encode(['status' => 1, 'message' => 'Order saved.']);
} catch (PDOException $e) {
  echo json_encode(['status' => 0, 'message' => 'DB error: ' . $e->getMessage()]);
}
?>
