<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>دليلي - دليل الحرم</title>
  <link rel="stylesheet" href="../css/دليل الحرم.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal&display=swap" rel="stylesheet">
</head>
<body>

  <!-- الشريط العلوي -->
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

  <!-- محتوى الصفحة -->
  <div class="main-container">

    <!-- القسم الأيمن -->
    <div class="right-section">
      <h1>اختر الموقع الذي ترغب في الوصول إليه، وسنرشدك إليه بسهولة</h1>
      <h2>المسجد الحرام</h2>

      <iframe 
        src="https://www.google.com/maps?q=21.4225,39.8262&z=15&output=embed" 
        allowfullscreen 
        loading="lazy">
      </iframe>

      <div class="location-buttons">
        <button onclick="openPopup('mina-popup')">منى</button>
        <button onclick="openPopup('muzdalifah-popup')">مزدلفة</button>
        <button onclick="openPopup('arafat-popup')">عرفات</button>
      </div>
    </div>

    <!-- القسم الأيسر -->
    <div class="left-section">
      <div class="logo-container">
        <img src="../foto/لوقو.jpg" alt="شعار دليلي">
      </div>
    </div>

  </div>

  <div id="mina-popup" class="popup-overlay">
    <div class="popup-content">
      <span class="close-btn" onclick="closePopup('mina-popup')">&times;</span>
      <h2>موقع منى</h2>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14857.432135497618!2d39.897977200313576!3d21.415167735318736!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x15c2040f36853503%3A0xd6a3cb46f2b797b4!2z2YXZhtmJ2Iwg2KfZhNmF2LTYp9i52LHYjCDZhdmD2Kk!5e0!3m2!1sar!2ssa!4v1746058109535!5m2!1sar!2ssa" 
      width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>

 
  <div id="arafat-popup" class="popup-overlay">
    <div class="popup-content">
      <span class="close-btn" onclick="closePopup('arafat-popup')">&times;</span>
      <h2>موقع عرفات</h2>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14863.554834289278!2d39.99441575034158!3d21.35488458603376!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x15e9fd6b657f80a1%3A0x75796408a2d7b040!2z2KzYqNmEINi52LHZgdip!5e0!3m2!1sar!2ssa!4v1746057577478!5m2!1sar!2ssa"
       width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>

  <div id="muzdalifah-popup" class="popup-overlay">
    <div class="popup-content">
      <span class="close-btn" onclick="closePopup('muzdalifah-popup')">&times;</span>
      <h2>موقع مزدلفة</h2>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d29717.979013259923!2d39.950839866798745!3d21.39984944800812!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x15c206bb0a7b931b%3A0xd8605df1962f286b!2z2YXYstiv2YTZgdip2Iwg2KfZhNmF2LTYp9i52LHYjCDZhdmD2Kk!5e0!3m2!1sar!2ssa!4v1746058230614!5m2!1sar!2ssa" 
      width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
  </div>

  </div>

  <script>
    function openPopup(id) {
      document.getElementById(id).style.display = "flex";
    }
  
    function closePopup(id) {
      document.getElementById(id).style.display = "none";
    }
  </script>
</body>
</html>