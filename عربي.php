<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>مرحبا بك في دليلي</title>
  <link rel="stylesheet" href="../css/styles1.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal&display=swap" rel="stylesheet">
</head>
<body>
 <!-- الجزء الأخضر العلوي الصغير -->
 <div class="top-green-bar"></div>

  <!-- الجزء العلوي -->
  <div class="top-section">

    <!-- أيقونة اللغة -->
    <div class="language-icon" onclick="toggleLanguageMenu()">
      <span>
        <img src="../foto/language.png" alt="صوره">
      </span>
      <div id="language-menu" class="language-menu">
        <a href="عربي.php">عربي</a> 
        <a href="../en/English.html">English</a>
      </div>
    </div>

    <!-- الشعار -->
    <div class="logo">
      <img src="../foto/لوقو.jpg" alt="شعار دليلي">
    </div>

    <!-- الجملة الترحيبية -->
    <p class="welcome-text">مرحبًا بك في دليلي! ودليلك دائمًا في خدمتك</p>
  </div>

  <!-- الجزء السفلي -->
  <div class="bottom-section">
    <div class="content">
      <a href="الصفحه الرئيسيه.php" class="btn">المتابعة كضيف</a>
      <a href="تسجيل دخول.php" class="btn btn-outline">تسجيل الدخول</a>
      <a href="انشاء حساب.php" class="create-account">إنشاء حساب جديد</p>
    </div>
  </div>

<script>
  function toggleLanguageMenu() {
    const menu = document.getElementById("language-menu");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
  }

  // إغلاق القائمة إذا ضغط المستخدم في أي مكان خارجها
  window.onclick = function(event) {
    const menu = document.getElementById("language-menu");
    const icon = document.querySelector(".language-icon");
    if (!icon.contains(event.target)) {
      menu.style.display = "none";
    }
  }
</script>

</body>
</html>