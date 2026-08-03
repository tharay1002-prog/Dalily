<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دليلي - اختيار اللغة</title>
    <link rel="stylesheet" href="../css/styles1.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Tajawal&display=swap" rel="stylesheet">
</head>
<body>
    <!-- الجزء الأخضر العلوي الصغير -->
    <div class="top-green-bar"></div>
    <!-- الجزء العلوي (أبيض) -->
    <div class="top-section">
        <!-- الشعار -->
        <div class="logo">
            <img src="../foto/لوقو.jpg" alt="شعار دليلي">
        </div>
    </div>
    <!-- الجزء السفلي (أخضر) -->
    <div class="bottom-section">

        <div class="content">
            <p>يرجى اختيار لغتك</p>
            <a href="عربي.php" class="btn">عربي</a>
            <a href="../en/English.html" class="btn">English</a>
        </div>
    </div>

    <script>
        function toggleLanguageMenu() {
            const menu = document.getElementById("language-menu");
            menu.style.display = menu.style.display === "block" ? "none" : "block";
        }
        // إغلاق القائمة لو المستخدم ضغط في أي مكان براها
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