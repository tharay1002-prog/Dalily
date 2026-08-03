<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>مناسك الحج</title>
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
      <a href="مهامي الحج.php" class="my-tasks-link">مهامي</a>
    </nav>
  </header>

  <!-- الشعار -->
  <div class="logo">
    <img src="../foto/لوقو.jpg" alt="شعار دليلي" class="logo-img">
  </div>

  <!-- المحتوى الرئيسي -->
  <div class="content-wrapper">

    <!-- قائمة المناسك -->
    <div class="steps-list">
      <div class="manasik-title">
        <h1>مناسك الحج</h1>
      </div>
      <ul class="steps">
  <li class="step" onclick="showContent('ihram')">1- الإحرام</li>
  <li class="step" onclick="showContent('tawaf')">2- الطواف بالكعبة</li>
  <li class="step" onclick="showContent('sai')">3- السعي بين الصفا والمروة</li>
  <li class="step" onclick="showContent('tarwiyah')">4- يوم التروية</li>
  <li class="step" onclick="showContent('arafa')">5- يوم عرفة</li>
  <li class="step" onclick="showContent('muzdalifah')">6- المبيت في مزدلفة</li>
  <li class="step" onclick="showContent('jamrah')">7- رمي جمرة العقبة</li>
  <li class="step" onclick="showContent('naher')">8- ذبح الهدي</li>
  <li class="step" onclick="showContent('halq')">9- الحلق أو التقصير</li>
  <li class="step" onclick="showContent('tashreeq')">10- رمي الجمرات في أيام التشريق</li>
  <li class="step" onclick="showContent('wada')">11- طواف الوداع</li>
</ul>
    </div>

    <!-- نص المناسك -->
    <div class="content-text">
    <div id="ihram" class="manasik-info" style="display:none;">
  <h2 class="title">الإحرام</h2>
  <p>
    • يُحرم الحاج من <strong>الميقات</strong>، وهو المكان المحدد له شرعًا.<br>
    • يلبس الرجل <strong>إزارًا ورداءً غير مخيط</strong>، وتلبس المرأة <strong>لباسًا محتشمًا</strong> دون تغطية الوجه والكفين.<br>
    • ينوي الحج بقلبه ويقول:<br>
    <strong>"لبيك اللهم حجًا"</strong><br><br>
    • ثم يردد التلبية:<br>
    <strong>
      "لبيك اللهم لبيك، لبيك لا شريك لك لبيك، إن الحمد والنعمة لك والملك، لا شريك لك"
    </strong>
  </p>
</div>

      <div id="tawaf" class="manasik-info" style="display:none;">
        <h2 class="title">الطواف بالكعبة (طواف القدوم)</h2>
        <p>
          • عند الوصول إلى مكة، يتجه الحاج إلى المسجد الحرام ويطوف بالكعبة سبعة أشواط ابتداءً من الحجر الأسود.<br><br>
          • يستحب تقبيل الحجر الأسود إن أمكن، أو الإشارة إليه.<br><br>
          • يصلي ركعتين بعد الطواف خلف مقام إبراهيم إن أمكن.
        </p>
      </div>

      <div id="sai" class="manasik-info" style="display:none;">
        <h2 class="title">السعي بين الصفا والمروة</h2>
        <p>
          • بعد الطواف، يسعى الحاج بين جبلي الصفا والمروة سبعة أشواط، تذكرًا لسعي السيدة هاجر بحثًا عن الماء.<br><br>
          • يبدأ من الصفا وينتهي بالمروة.
        </p>
      </div>

      <div id="tarwiyah" class="manasik-info" style="display:none;">
  <h2 class="title">يوم التروية</h2>
  <p>
    • يصادف يوم التروية اليوم الثامن من ذي الحجة.<br>

    • يقضي الحاج هذا اليوم في <strong>منى</strong>، ويكثر فيه من التلبية والذكر.
  </p>
</div>

<div id="arafa" class="manasik-info" style="display:none;">
  <h2 class="title">يوم عرفة</h2>
  <p>
    • يتوجه الحاج من منى إلى عرفة في اليوم التاسع من ذي الحجة.<br>
    • يقف بعرفة من طلوع الفجر إلى غروب الشمس.<br>
    • يبدأ يومه بالصلاة وقراءة القرآن، ويُكثر من الدعاء والذكر.
  </p>
</div>

<div id="muzdalifah" class="manasik-info" style="display:none;">
  <h2 class="title">المبيت في مزدلفة</h2>
  <p>
    • ينتقل الحاج بعد غروب شمس عرفة إلى مزدلفة.<br>
    • يقضي ليلة التاسع من ذي الحجة هناك.<br>
    • يتم جمع <strong>سبع حصيات</strong> لرمي جمرة العقبة.
  </p>
</div>

<div id="jamrah" class="manasik-info" style="display:none;">
  <h2 class="title">رمي جمرة العقبة</h2>
  <p>
    • يرمي الحاج <strong>جمرة العقبة الكبرى</strong> في اليوم العاشر من ذي الحجة.<br>
    • عدد الحصيات: <strong>سبع</strong> حصيات متتابعة.
  </p>
</div>

<div id="naher" class="manasik-info" style="display:none;">
  <h2 class="title">ذبح الهدي</h2>
  <p>
    • يذبح الحاج هديه <strong>إن كان واجبًا عليه</strong> (مثل المتمتع والقارن).
  </p>
</div>

<div id="halq" class="manasik-info" style="display:none;">
  <h2 class="title">الحلق أو التقصير</h2>
  <p>
    • بعد رمي الجمرات، يحلق الحاج رأسه كاملاً أو يقصر شعره.<br>
    • يتحلل من إحرامه <strong>تحللًا أصغر</strong> ويتوجه إلى مكة المكرمة.
  </p>
</div>

<div id="tashreeq" class="manasik-info" style="display:none;">
  <h2 class="title">رمي الجمرات في أيام التشريق</h2>
  <p>
    • يقيم الحاج في مكة <strong>أيام التشريق الثلاث</strong>.<br>
    • يقوم برمي الجمرات الثلاث: الصغرى، الوسطى، والعقبة (الكبرى).<br>
    • يتم الرمي <strong>بسبع حصيات لكل جمرة</strong> في كل يوم من أيام التشريق.
  </p>
</div>

      <div id="wada" class="manasik-info" style="display:none;">
        <h2 class="title">طواف الوداع</h2>
        <p>
          • عند انتهاء الحج، يتوجه الحاج إلى مكة لأداء طواف الوداع (سبعة أشواط حول الكعبة) ثم يغادر مكة.<br><br>
          (بهذا يكون الحاج قد أتم مناسك الحج كاملة، نسأل الله القبول والتيسير للجميع)
        </p>
      </div>
    </div>

  </div>

  <script>
    function showContent(contentId) {
      var allContents = document.querySelectorAll('.manasik-info');
      allContents.forEach(function(content) {
        content.style.display = 'none';
      });

      var contentToShow = document.getElementById(contentId);
      contentToShow.style.display = 'block';

      var steps = document.querySelectorAll('.step');
      steps.forEach(function(step) {
        step.classList.remove('active');
      });

      var activeStep = document.querySelector('[onclick="showContent(\'' + contentId + '\')"]');
      activeStep.classList.add('active');
    }
  </script>

</body>
</html>