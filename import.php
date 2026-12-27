<?php
include "db.php";
$html = file_get_contents("menu.html");

// بنلقط الأقسام والبطاقات بالترتيب اللي ظاهرة فيه بالصفحة
preg_match_all('/<summary>(.*?)<\/summary>|<article[^>]*>(.*?)<\/article>/s', $html, $matches, PREG_SET_ORDER);

$category = "";
$count = 0;
$stmt = $conn->prepare("INSERT INTO menu_items (name, category, price) VALUES (?, ?, ?)");
$check = $conn->prepare("SELECT id FROM menu_items WHERE name = ?");

foreach ($matches as $m) {
    if (!empty($m[1])) {
        // هاد قسم جديد، بنشيل الإيموجي وكلمة قسم
        $category = trim(preg_replace('/[^\p{Arabic}\s]/u', '', strip_tags($m[1])));
        $category = trim(str_replace("قسم", "", $category));
    } else {
        preg_match('/<h3>(.*?)<\/h3>/s', $m[2], $n);
        preg_match('/(\d+(?:\.\d+)?)\s*شيكل/u', $m[2], $p);
        if (!$n || !$p) continue;
        $name = trim(strip_tags($n[1]));
        $price = (float)$p[1];
        // عشان ما يتكرر الصنف إذا شغلتي السكربت مرتين
        $check->bind_param("s", $name);
        $check->execute();
        if ($check->get_result()->num_rows > 0) continue;
        $stmt->bind_param("ssd", $name, $category, $price);
        $stmt->execute();
        $count++;
    }
}
echo "تم إدخال $count صنف من المنيو الأصلي";