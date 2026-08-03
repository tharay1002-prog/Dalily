<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>مناسك العمرة</title>
  <link rel="stylesheet" href="../css/مناسك الحج.css">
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
      <a href="مهامي العمره.php" class="my-tasks-link">مهامي</a>
    </nav>
  </header>

  <!-- الشعار -->
  <div class="logo">
    <img src="../foto/لوقو.jpg" alt="شعار دليلي" class="logo-img">
  </div>


  <!-- المحتوى -->
  <div class="content-wrapper">

    <!-- قائمة المناسك -->
    <div class="steps-list">
        <!-- عنوان المناسك -->
  <div class="manasik-title">
    <h1>مناسك العمرة</h1>
  </div>
      <ul class="steps">
        <li class="step" onclick="showContent('ihram')">1- الإحرام</li>
        <li class="step" onclick="showContent('tawaf')">2- الطواف بالكعبة</li>
        <li class="step" onclick="showContent('sai')">3- السعي بين الصفا والمروة</li>
        <li class="step" onclick="showContent('arafa')">4- الحلق أو التقصير</li>
      </ul>
    </div>

    <!-- النص الخاص بكل منسك (يتغير عند الضغط) -->
    <div class="content-text">
    <div id="ihram" class="manasik-info">
  <h2 class="title">الإحرام</h2>
  <p>
    • يبدأ المعتمر بالإحرام من الميقات حسب موقعه.<br><br>
    • حدّد نيتك وارتدِ ملابس الإحرام، فيرتدي الرجل إزارًا ورداءً أبيض، أما المرأة فترتدي ملابس محتشمة لا تلفت النظر.<br><br>
    • ينوي العمرة بقلبه ويقول: <strong>"لبيك عمرة"</strong> ثم يردد:<br>
    <strong>“لبيك اللهم لبيك، لبيك لا شريك لك لبيك، إن الحمد والنعمة لك والملك، لا شريك لك”</strong><br><br>
    • تذكّر أن الإحرام يتطلب ترك المحظورات مثل قص الشعر أو الأظافر.
  </p>
</div>

<div id="tawaf" class="manasik-info" style="display:none;">
  <h2 class="title">الطواف بالكعبة</h2>
  <p>
    • عند الوصول إلى مكة، يدخل المسجد الحرام متجهًا إلى الكعبة ليبدأ الطواف.<br><br>
    • يطوف حول الكعبة سبعة أشواط، مبتدئًا من الحجر الأسود مع التكبير عند كل بداية.<br><br>
    • يُستحب تقبيل الحجر الأسود إن أمكن، أو الإشارة إليه.<br><br>
    • بعد الانتهاء، يُصلي ركعتين خلف مقام إبراهيم إن أمكن.<br><br>
    • يُستحب أثناء الطواف أن تُردد الأدعية أو التسبيحات المختلفة.
  </p>
</div>

<div id="sai" class="manasik-info" style="display:none;">
  <h2 class="title">السعي بين الصفا والمروة</h2>
  <p>
    • بعد الطواف، يتوجه المعتمر إلى الصفا ليبدأ السعي بينه وبين المروة سبعة أشواط مع الدعاء في كل مرة.<br><br>
    • يبدأ من الصفا وينتهي بالمروة، متذكّرًا سعي السيدة هاجر بحثًا عن الماء.
  </p>
</div>
      <div id="arafa" class="manasik-info" style="display:none;">
        <h2 class="title">الحلق أو التقصير</h2>
        <p>
          • بعد السعي، يحلق الرجل رأسه بالكامل أو يقصر منه، بينما تكتفي المرأة بأخذ قدر أنملة (طرف الأصبع) من شعرها.<br><br>
          • بعد ذلك، يتحلل المعتمر من إحرامه، وتنتهي مناسك العمرة.<br><br>
          <strong>(بهذا يكون المعتمر قد أتم عمرته، تقبل الله منا ومنكم صالح الأعمال)</strong>
        </p>
      </div>

    </div>

  </div>

  <script>
    function showContent(contentId) {
      // إخفاء جميع المناسك
      var allContents = document.querySelectorAll('.manasik-info');
      allContents.forEach(function(content) {
        content.style.display = 'none';
      });

      // إظهار المحتوى المختار
      var contentToShow = document.getElementById(contentId);
      contentToShow.style.display = 'block';

      // تمييز المنسك النشط
      var steps = document.querySelectorAll('.step');
      steps.forEach(function(step) {
        step.classList.remove('active');
      });

      // إضافة التمييز للمنسك النشط
      var activeStep = document.querySelector('[onclick="showContent(\'' + contentId + '\')"]');
      activeStep.classList.add('active');
    }
  </script>

</body>
</html>