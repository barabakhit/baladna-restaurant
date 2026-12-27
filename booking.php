<?php
include "db.php";
$type = $_POST["type"] ?? "";
$name = $_POST["name"] ?? "";
$phone = $_POST["phone"] ?? "";
$people = !empty($_POST["people"]) ? (int)$_POST["people"] : null;
$address = $_POST["address"] ?? "";
$details = $_POST["details"] ?? "";
$notes = $_POST["notes"] ?? "";

$stmt = $conn->prepare("INSERT INTO bookings (type, name, phone, people, address, details, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssisss", $type, $name, $phone, $people, $address, $details, $notes);
$stmt->execute();

echo "شكراً يا " . htmlspecialchars($name, ENT_QUOTES, "UTF-8") . "، وصلنا طلبك وبنأكد معك بالتلفون.";
echo '<br><a href="index.html">رجوع للرئيسية</a>';