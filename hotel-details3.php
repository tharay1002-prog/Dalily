<?php
// الاتصال بقاعدة البيانات (عدلي البيانات حسب إعدادك)
$pdo = new PDO("mysql:host=localhost;dbname=dalily;charset=utf8", "root", "");

// اسم الفندق الحالي
$hotelName = "فندق كورتيارد مكة";

$bookingSuccess = false; // لتحديد ما إذا تم الحجز

// حفظ بيانات الحجز
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name']) && isset($_POST['checkin'])) {
  $stmt = $pdo->prepare("INSERT INTO bookings (name, checkin, days) VALUES (?, ?, ?)");
  $stmt->execute([$_POST['name'], $_POST['checkin'], $_POST['days']]);
  $bookingSuccess = true;
}


// حفظ التعليق
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
  $stmt = $pdo->prepare("INSERT INTO comments (comment, hotel_name) VALUES (?, ?)");
  $stmt->execute([$_POST['comment'], $hotelName]);
}


// جلب التعليقات
$stmt = $pdo->prepare("SELECT * FROM comments WHERE hotel_name = ? ORDER BY created_at DESC");
$stmt->execute([$hotelName]);
$comments = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تفاصيل الفندق</title>
  <link rel="stylesheet" href="../css/hotel-details.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal&display=swap" rel="stylesheet">
 
</head>
<body>

  <div class="container">
    
  <a href="../ar/دليل الفنادق.php" class="close-btn">×</a>

  <?php if ($bookingSuccess): ?>
      <div id="success-message" style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
        تم الحجز بنجاح!
      </div>
    <?php endif; ?>

    <!-- اسم الفندق -->
    <h1>فندق كورتيارد مكة  </h1>

    <!-- التقييم -->
    <div class="rating">
      <span class="star">★</span>
      <span>4.5</span>
    </div>

    <!-- صور الفندق -->
    <div class="image-slider">
      <img src="3-1.jpg" alt="صورة الفندق 1">
      <img src="3-2.jpg" alt="صورة الفندق 2">
      <img src="3-3.jpg" alt="صورة الفندق 3">
      <img src="3-4.jpg" alt="صورة الفندق 4">
      <img src="3-5.jpg" alt="صورة الفندق 5">
      <img src="3-6.jpg" alt="صورة الفندق 6">
    </div>

    <!-- نظرة عامة -->
    <div class="section">
      <h2>نظرة عامة</h2>
      <p>يتمتع فندق كورتيارد باي ماريوت مكة بموقع استراتيجي في شارع أجياد، وهو قريب جدًا من أهم معالم الجذب السياحي في المدينة. 
        يمكنك زيارة المعالم الأثرية ومراكز التسوق الحديثة والاستفادة من خدمة النقل بالحافلة المريحة على مدار الساعة طوال أيام الأسبوع إلى المسجد الحرام.</p>
    </div>

    <!-- الموقع -->
    <div class="section">
      <h2>الموقع</h2>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3714.6380237331327!2d39.83299152488413!3d21.404152880340856!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x15c2050105e08e9d%3A0x4febd09b14c9c098!2z2YXYp9ix2YrZiNiqINmD2YjYsdiqINmK2KfYsdiv!5e0!3m2!1sar!2ssa!4v1746119488625!5m2!1sar!2ssa" 
      width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        
      </iframe>
    </div>

    <!-- المرافق -->
    <div class="section">
      <h2>المرافق</h2>
      <ul class="facilities">
        <li> انترنت فائق السرعه المجاني</li>
        <li>  مركز اللياقة البدنيه</li>
        <li>غرف لذوي الاعاقه الحركيه</li>
        <li>خدمة توزيع الصحف </li>
        <li>خدمة تنظيف الغرف يوميا</li>
      </ul>
    </div>

   <!-- نموذج الحجز -->
   <div class="section">
      <h3>الحجز</h3>
      <form method="post">
        <label for="name">الاسم:</label>
        <input type="text" id="name" name="name" required>

        <label for="checkin">تاريخ الوصول:</label>
        <input type="date" id="checkin" name="checkin" required>

        <label for="days">عدد الأيام:</label>
        <input type="number" id="days" name="days" min="1" required>

        <button type="submit">احجز الآن</button>
      </form>
    </div>

    <!-- نموذج التعليق -->
<div class="section comment-box">
  <h2>ضع تعليقك أو تقييمك للفندق</h2>
  <form method="post">
    <textarea name="comment" placeholder="اكتب تعليقك هنا..." required></textarea>
    <button class="submit-btn" type="submit">إرسال</button>
  </form>
</div>

<!-- عرض التعليقات -->
<div class="section comments">
  <h3>التعليقات:</h3>
  <?php foreach ($comments as $c): ?>
    <div class="comment"><?= htmlspecialchars($c['comment']) ?></div>
  <?php endforeach; ?>
</div>
<script>
    window.onload = function () {
      const msg = document.getElementById("success-message");
      if (msg) {
        setTimeout(() => {
          msg.style.display = 'none';
        }, 10000);
      }
    }
  </script>
</body>
</html>

