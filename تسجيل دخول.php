<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>تسجيل الدخول</title>
  <link rel="stylesheet" href="../css/styles3.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal&display=swap" rel="stylesheet">
</head>
<body>

<?php
session_start(); 
$successMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "", "dalily");

    if ($conn->connect_error) {
        die("فشل الاتصال: " . $conn->connect_error);
    }

    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($email) && !empty($password) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // التحقق من وجود المستخدم
        $stmt = $conn->prepare("SELECT id, password FROM new_account WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($user_id, $storedPassword);
            $stmt->fetch();

            // مقارنة كلمات السر (إذا كانت غير مشفرة)
            if ($password === $storedPassword) {
                $_SESSION['user_id'] = $user_id;
                header("Location: الصفحه الرئيسيه.php");
                exit();
            } else {
                $successMessage = "❌ كلمة السر غير صحيحة.";
            }
        } else {
            $successMessage = "❌ البريد الإلكتروني غير مسجل.";
        }

        $stmt->close();
    } else {
        $successMessage = "❌ يرجى إدخال البريد الإلكتروني وكلمة السر بشكل صحيح.";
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
    <h2>تسجيل الدخول</h2>
    <form method="POST" action="">
      <label for="email">البريد الإلكتروني</label>
      <input type="email" id="email" name="email" placeholder="أدخل البريد الإلكتروني" required>
      <label for="password">كلمة السر</label>

      <input type="password" id="password" name="password" placeholder="أدخل كلمة السر" required>

      <div class="forgot-password-link">
       <a href="forgot_password.php" >نسيت كلمة المرور؟</a>
       </div>

      <button type="submit">تسجيل الدخول</button>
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