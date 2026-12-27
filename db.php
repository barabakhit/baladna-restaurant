<?php
mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli('sql202.infinityfree.com', 'if0_43788710', 'كلمة_السر_الجديدة', 'if0_43788710_matam');
if ($conn->connect_error) {
    die('فشل الاتصال: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');