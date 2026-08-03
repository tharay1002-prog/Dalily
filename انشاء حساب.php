<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>إنشاء حساب جديد</title>
  <link rel="stylesheet" href="../css/styles3.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal&display=swap" rel="stylesheet">
</head>
<body>
<?php
$successMessage = ""; // رسالة النجاح أو الخطأ التي ستظهر للمستخدم

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // الاتصال بقاعدة بيانات dalily
  $conn = new mysqli("localhost", "root", "", "dalily");

  if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
  }

  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];

  if (!empty($name) && !empty($password) && !empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {

    // التحقق من وجود الإيميل مسبقًا
    $checkQuery = $conn->prepare("SELECT id FROM new_account WHERE email = ?");
    $checkQuery->bind_param("s", $email);
    $checkQuery->execute();
    $checkQuery->store_result();

    if ($checkQuery->num_rows > 0) {
      $successMessage = "❌ البريد الإلكتروني مسجل مسبقاً.";
    } else {
      // حفظ البيانات
      $stmt = $conn->prepare("INSERT INTO new_account (name, email, password) VALUES (?, ?, ?)");
      $stmt->bind_param("sss", $name, $email, $password);

      if ($stmt->execute()) {
        $successMessage = "✅ تم إنشاء الحساب بنجاح!";
      } else {
        $successMessage = "❌ حدث خطأ أثناء الحفظ: " . $stmt->error;
      }

      $stmt->close();
    }

    $checkQuery->close();
  } else {
    $successMessage = "❌ يرجى إدخال جميع الحقول بشكل صحيح.";
  }

  $conn->close();
}
?>

<div class="top-green-bar"></div>
<div class="container">
  <div class="back-arrow-inside">
    <a href="عربي.php">
      <img src="../foto/arrow.png" alt="رجوع">
    </a>
  </div>

  <div class="form">
    <h2>إنشاء حساب جديد</h2>

    <form method="POST" action="">
      <label for="name">الإسم</label>
      <input type="text" id="name" name="name" placeholder="أدخل اسمك" required>

      <label for="email">البريد الإلكتروني</label>
      <input type="email" id="email" name="email" placeholder="أدخل البريد الإلكتروني" required>
      
      <label for="password">كلمة السر</label>
      <input type="password" id="password" name="password" placeholder="أدخل كلمة السر" required>

      <button type="submit">إنشاء حساب</button>
    </form>

    <?php if (!empty($successMessage)): ?>
      <div class="success-message">
        <?php echo $successMessage; ?>
      </div>
    <?php endif; ?>
  </div>

  <div class="logo">
    <img src="../foto/لوقو.jpg" alt="شعار دليلي">
  </div>
</div>
</body>
</html>