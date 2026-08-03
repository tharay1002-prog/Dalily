<?php
$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "dalily"); // قاعدة البيانات الصحيحة

    if ($conn->connect_error) {
        die("فشل الاتصال: " . $conn->connect_error);
    }

    $email = $_POST['email'];
    $newPassword = $_POST['new_password'];

    if (!empty($email) && !empty($newPassword) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare("SELECT id FROM new_account WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->close();

            // تشفير كلمة المرور الجديدة
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            $updateStmt = $conn->prepare("UPDATE new_account SET password = ? WHERE email = ?");
            $updateStmt->bind_param("ss", $hashedPassword, $email);
            if ($updateStmt->execute()) {
                $successMessage = "✅ تم تغيير كلمة المرور بنجاح!";
            } else {
                $successMessage = "❌ حدث خطأ أثناء التحديث.";
            }
            $updateStmt->close();
        } else {
            $successMessage = "❌ البريد الإلكتروني غير مسجل.";
        }
    } else {
        $successMessage = "❌ تأكد من إدخال بريد صحيح وكلمة مرور جديدة.";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>استعادة كلمة المرور</title>
  <link rel="stylesheet" href="../css/styles3.css">
   <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal&display=swap" rel="stylesheet">
</head>
<body>
  <div class="top-green-bar"></div>
  <div class="container">
    <div class="back-arrow-inside">
      <a href="تسجيل دخول.php">
        <img src="../foto/arrow.png" alt="رجوع">
      </a>
    </div>

    <div class="form">
      <h2>استعادة كلمة المرور</h2>
      <form method="POST" action="">
        <label for="email">البريد الإلكتروني</label>
        <input type="email" id="email" name="email" placeholder="أدخل بريدك الإلكتروني" required>

        <label for="new_password">كلمة المرور الجديدة</label>
        <input type="password" id="new_password" name="new_password" placeholder="أدخل كلمة مرور جديدة" required>

        <button type="submit">تحديث كلمة المرور</button>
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