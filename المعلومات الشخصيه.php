<?php
session_start();

// تحقق من أن المستخدم مسجل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// إعدادات الاتصال بقاعدة البيانات
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "dalily";  

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$name = $phone = $email = "";
$successMessage = "";

// جلب معلومات المستخدم الحالية من قاعدة البيانات
$sql = "SELECT name, phone, email FROM personal_info WHERE user_id = $user_id";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $name = $row['name'];
    $phone = $row['phone'];
    $email = $row['email'];
}

// إذا المستخدم عدل البيانات
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    // تحقق إذا البيانات موجودة مسبقاً لتحديثها أو إضافتها
    $checkSql = "SELECT user_id FROM personal_info WHERE user_id = $user_id";
    $checkResult = $conn->query($checkSql);

    if ($checkResult && $checkResult->num_rows > 0) {
        // تحديث البيانات
        $sql = "UPDATE personal_info SET name='$name', phone='$phone', email='$email' WHERE user_id = $user_id";
    } else {
        // إدخال جديد
        $sql = "INSERT INTO personal_info (user_id, name, phone, email) VALUES ($user_id, '$name', '$phone', '$email')";
    }

    if ($conn->query($sql) === TRUE) {
        $successMessage = "تم حفظ المعلومات بنجاح!";
    } else {
        $successMessage = "حدث خطأ: " . $conn->error;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>المعلومات الشخصية</title>
  <link rel="stylesheet" href="../css/styles3.css">
   <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal&display=swap" rel="stylesheet">
</head>
<body>
  <div class="top-green-bar"></div>
  <div class="container">
    <div class="back-arrow-inside">
      <a href="الصفحه الرئيسيه.php">
        <img src="../foto/arrow.png" alt="رجوع">
      </a>
    </div>

    <div class="form">
      <h2>المعلومات الشخصية</h2>
      <p>مرحبًا، <?php echo htmlspecialchars($name); ?>!</p>
      <form method="POST" action="">
        <label for="name">الإسم</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>

        <label for="phone">رقم الهاتف</label>
        <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>" required>

        <label for="email">البريد الإلكتروني</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
      
        <button type="submit">حفظ</button>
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