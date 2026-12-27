<?php
include "db.php";
$item_id = (int)$_POST["item_id"];
$quantity = max(1, (int)$_POST["quantity"]);
$name = $_POST["customer_name"];
$phone = $_POST["phone"];

$stmt = $conn->prepare("INSERT INTO orders (item_id, quantity, customer_name, phone) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiss", $item_id, $quantity, $name, $phone);
$stmt->execute();

$item = $conn->query("SELECT * FROM menu_items WHERE id = $item_id")->fetch_assoc();
$total = $item["price"] * $quantity;

echo "شكراً يا " . htmlspecialchars($name, ENT_QUOTES, "UTF-8") . "، تم استلام طلبك: $quantity × " . htmlspecialchars($item["name"], ENT_QUOTES, "UTF-8") . " والمجموع $total شيكل";
echo '<br><a href="menu.php">رجوع للمنيو</a>';

$message = "طلب جديد من موقع مطعم بلدنا\n";
$message .= "الصنف: " . $item["name"] . "\n";
$message .= "الكمية: " . $quantity . "\n";
$message .= "المجموع: " . $total . " شيكل\n";
$message .= "الاسم: " . $name . "\n";
$message .= "الجوال: " . $phone;

$link = "https://wa.me/970597651314?text=" . urlencode($message);
echo '<br><a href="' . $link . '" target="_blank">إرسال الطلب واتساب</a>';