<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: تسجيل_الدخول.php");
  exit();
}
$user_id = $_SESSION['user_id'];

// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "dalily");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// المهام
$tasks = [
    "1- الإحرام",
    "2- طواف الإقدام",
    "3- السعي بين الصفا و المروة",
    "4- المبيت في منى",
    "5- الوقوف بعرفات",
    "6- المبيت في مزدلفه",
    "7- رمي جمرات العقبه",
    "8- ذبح الهدي",
    "9- الحلق او التقصير",
    "10- طواف الافاضه",
    "11- رمي الجمرات الثلاث",
    "12- طواف الوداع"
];

// حالة كل مهمة
$task_status = [];
foreach ($tasks as $task) {
    // نحذف الرقم من البداية للحصول على الاسم الحقيقي في قاعدة البيانات
    $task_name = preg_replace('/^\d+-\s*/', '', $task);

    $sql = "SELECT is_done FROM mahami_hajj WHERE user_id = $user_id AND task_name = '$task_name'";
    $result = $conn->query($sql);
    $task_status[$task] = ($result->num_rows > 0) ? $result->fetch_assoc()['is_done'] : 0;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>مهام الحج</title>
  <link rel="stylesheet" href="../css/مهامي.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal&display=swap" rel="stylesheet">
</head>
<body>

<!-- الشريط العلوي الأخضر -->
<header class="navbar">
  <div class="home-icon">
    <a href="الصفحه الرئيسيه.php">
      <img src="../foto/home.png" alt="home" />
    </a>
  </div>
  <nav>
    <a href="مناسك الحج.php">مناسك الحج</a>
    <a href="مناسك العمره.php">مناسك العمرة</a>
    <a href="دليل الفنادق.php">دليل الفنادق</a>
    <a href="دليل الحرم.php">دليل الحرم</a>
    <a href="الاذكار.php">الأذكار</a>
    <a href="صفحة الادعيه.php">الأدعية</a>
  </nav>
</header>

 <!-- الشعار -->
  <div class="logo">
    <img src="../foto/لوقو.jpg" alt="شعار دليلي" class="logo-img">
  </div>

<!-- صفحة المحتوى -->
<div class="content">
  <h1>مهام الحج</h1>

  <form id="tasks-form">
    <div class="tasks-grid">
      <?php foreach ($tasks as $task): ?>
        <div class="task-button">
          <label>
            <input type="checkbox" name="task[<?php echo $task; ?>]" <?php echo $task_status[$task] ? 'checked' : ''; ?>>
            <?php echo $task; ?>
          </label>
        </div>
      <?php endforeach; ?>
    </div>
    <!-- الزر الأحمر لحفظ التغييرات -->
    <button type="submit" class="save-button red-button">تم حفظ التغييرات</button>
  </form>
</div>

<script>
  document.getElementById('tasks-form').addEventListener('submit', function(event) {
    event.preventDefault();
    var formData = new FormData(this);
    fetch('حفظ_المهام.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.text())
    .then(data => alert('تم حفظ التغييرات'))
    .catch(error => console.error('Error:', error));
  });
</script>

</body>
</html>