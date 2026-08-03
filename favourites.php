<?php
// الاتصال بقاعدة البيانات
$host = 'localhost';
$db = 'dalily';  // تم تغيير اسم قاعدة البيانات إلى dalily
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// حذف فندق إذا تم الإرسال من الزر
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_hotel"])) {
    $hotelName = $conn->real_escape_string($_POST["delete_hotel"]);
    $conn->query("DELETE FROM favourites WHERE hotel_name = '$hotelName'");
}

// جلب الفنادق من الجدول
$sql = "SELECT * FROM favourites";  // تأكد من أن الجدول في قاعدة البيانات هو favourites
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>المفضلة - دليلي</title>
  <link rel="stylesheet" href="../css/دليل الفنادق.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal&display=swap" rel="stylesheet">
</head>
<body>

<header class="navbar">
    <div class="home-icon">
      <a href="الصفحه الرئيسيه.php">
        <img src="../foto/home.png" alt="home" />
      </a>
    </div>
    <nav>
      <a href="دليل الفنادق.php">العودة إلى الفنادق</a>
    </nav>
  </header>

  <div class="logo">
    <img src="../foto/لوقو.jpg" alt="شعار دليلي" class="logo-img">
  </div>

  <main>
    <h1 style="text-align:center;">الفنادق المفضلة</h1>
    <div id="hotels-wrapper">

<?php if ($result->num_rows > 0): ?>
  <?php while($row = $result->fetch_assoc()): ?>
    <div class="hotel-card">
      <img src="<?= htmlspecialchars($row['hotel_image']) ?>" alt="صورة الفندق">
      <div class="hotel-info">
        <h2><?= htmlspecialchars($row['hotel_name']) ?></h2>
        <p><strong>السعر:</strong> <?= htmlspecialchars($row['hotel_price']) ?> ريال</p>
        <a href="<?= htmlspecialchars($row['details_link']) ?>" class="details-button">عرض التفاصيل</a>
      </div>
      <form method="POST">
        <input type="hidden" name="delete_hotel" value="<?= htmlspecialchars($row['hotel_name']) ?>">
        <button type="submit" class="delete-button">إزالة من المفضلة</button>
      </form>
    </div>
  <?php endwhile; ?>
<?php else: ?>
  <p>لا توجد فنادق مفضلة حالياً.</p>
<?php endif; ?>

<?php $conn->close(); ?>

</body>
</html>