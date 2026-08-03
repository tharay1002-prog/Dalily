<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>دليلي - الصفحة الرئيسية</title>
  <link rel="stylesheet" href="../css/Main page.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal&display=swap" rel="stylesheet">
</head>
<body>
  <!-- الهيدر -->
  <div class="header"></div>
  <!-- اللوقو -->
  <div class="logo-container">
    <img src="../foto/لوقو.jpg" alt="شعار دليلي">
  </div>

  <!-- الكروت -->
  <div class="card-container">
    <a href="مناسك الحج.php">
      <div class="card">
      <img src="../foto/مناسك_الحج.png" alt="مناسك الحج">
      <p>مناسك الحج</p>
    </div> </a>
    <a href="مناسك العمره.php">
      <div class="card">
      <img src="../foto/مناسك العمره.png" alt="مناسك العمره">
      <p>مناسك العمره</p>
    </div></a>
  <a href="دليل الفنادق.php">
    <div class="card">
    <img src="../foto/دليل الفنادق.png" alt="دليل الفنادق">
    <p>دليل الفنادق</p>
  </div></a>
    <a href="الاذكار.php">
        <div class="card">
      <img src="../foto/الاذكار.png" alt="الاذكار">
      <p>الاذكار</p>
    </div></a>
    <a href="صفحة الادعيه.php">
        <div class="card">
      <img src="../foto/الادعيه.png" alt="الادعيه">
      <p>الادعيه</p>
    </div></a>
    <a href="دليل الحرم.php">
        <div class="card">
      <img src="../foto/دليل الحرم.png" alt="دليل الحرم">
      <p>دليل الحرم</p>
    </div></a>

  </div>
  <!-- أيقونة المستخدم -->
  <div class="user-icon" onclick="toggleSidebar()">
    <img src="../foto/user_icon.png" alt="أيقونة المستخدم">
  </div>

  <!-- طبقة التعتيم -->
  <div class="overlay" id="overlay" onclick="closeSidebar()"></div>

  <!-- القائمة الجانبية -->
  <div class="sidebar" id="sidebar">
    <div class="sidebar-content">
      <img src="../foto/user_icon.png" alt="الصورة الشخصية" class="profile-img">

      <!-- عنوان إدارة الحساب -->
      <h3 class="sidebar-title">إدارة الحساب</h3>
      <a href="المعلومات الشخصيه.php" class="sidebar-btn">
        <img src="../foto/user_icon.png" alt="أيقونة"> المعلومات الشخصية
      </a>

      <!-- عنوان الإعدادات -->
     <h3 class="sidebar-title">الإعدادات</h3>

    <a href=" اختيار اللغه.php" class="sidebar-btn">
      <img src="../foto/language.png" alt="ايقونه" >تغيير اللغه
    </a>

  <a href="نبذه عن الموقع.php" class="sidebar-btn">
  <img src="../foto/overview.png" alt="أيقونة"> نبذة عن الموقع
  </a>
    </div>

    <!-- زر تسجيل دخول / إنشاء حساب مقسم -->
<div class="sidebar-btn">
  <img src="../foto/user_icon.png" alt="أيقونة">
  <a href="تسجيل دخول.php" style="color: black;"> تسجيل دخول
  /
  <a href="انشاء حساب.php" style="color: black;"> إنشاء حساب
  </a>
</div>

    <!-- زر تسجيل الخروج -->
     <a href="عربي.php">
       <p class="logout-text">تسجيل الخروج</p></a>
  </div>

  <script>
    function toggleSidebar() {
      document.getElementById("sidebar").classList.add("active");
      document.getElementById("overlay").classList.add("active");
    }
    function closeSidebar() {
      document.getElementById("sidebar").classList.remove("active");
      document.getElementById("overlay").classList.remove("active");
    }
  </script>

</body>
</html>