<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مطعم بلدنا | المنيو</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <nav>
            <a href="index.html">مطعم بلدنا</a>
            <ul>
                <li><a href="index.html">الرئيسية</a></li>
                <li><a href="menu.php">المنيو</a></li>
                <li><a href="about.html">عن المطعم</a></li>
                <li><a href="contact.html">حجز وتواصل</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section class="hero">
            <h1>منيو مطعم بلدنا</h1>
            <p>اختار طبقك واطلب مباشرة.</p>
        </section>

        <section>
<?php
$result = $conn->query("SELECT * FROM menu_items ORDER BY category, id");
while ($row = $result->fetch_assoc()) {
    echo '<article class="card">';
    echo "<h3>" . htmlspecialchars($row["name"], ENT_QUOTES, "UTF-8") . "</h3>";
    echo "<p>" . htmlspecialchars($row["category"], ENT_QUOTES, "UTF-8") . "</p>";
    echo '<p class="price">' . $row["price"] . " شيكل</p>";
    echo '<form method="post" action="order.php">';
    echo '<input type="hidden" name="item_id" value="' . (int)$row["id"] . '">';
    echo '<input name="quantity" type="number" value="1" min="1">';
    echo '<input name="customer_name" type="text" placeholder="اسمك" required>';
    echo '<input name="phone" type="tel" placeholder="رقم جوالك" required>';
    echo '<button type="submit">اطلب الان</button>';
    echo "</form>";
    echo "</article>";
}
?>
        </section>
    </main>

    <footer>
        <p>مطعم بلدنا - جميع الحقوق محفوظة</p>
    </footer>

</body>
</html>