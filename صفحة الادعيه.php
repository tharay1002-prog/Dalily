<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>الأدعية</title>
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
    </nav>
  </header>

  <!-- الشعار -->
  <div class="logo">
    <img src="../foto/لوقو.jpg" alt="شعار دليلي" class="logo-img">
  </div>
  

  <!-- المحتوى -->
  <div class="content-wrapper">

    <!-- قائمة الأدعية -->
    <div class="steps-list">
        <!-- عنوان الأدعية -->
        <div class="manasik-title">
            <h1>الادعيه</h1>
          </div>
      <ul class="steps">
        <li class="step" onclick="showContent('general')">1- أدعية عامة</li>
        <li class="step" onclick="showContent('repentance')">2- أدعية الاستغفار والتوبة</li>
        <li class="step" onclick="showContent('need')">3- أدعية قضاء الحاجة</li>
        <li class="step" onclick="showContent('rizq')">4- أدعية الرزق</li>
        <li class="step" onclick="showContent('healing')">5- أدعية الشفاء</li>
        <li class="step" onclick="showContent('protection')">6- أدعية الحفظ والتحصين</li>
        <li class="step" onclick="showContent('umrah')">7- أدعية العمرة</li>
        <li class="step" onclick="showContent('hajjDuaa')">8- أدعية الحج</li>
      </ul>
    </div>

    <!-- النص الخاص بكل دعاء -->
    <div class="content-text">
      <div id="general" class="manasik-info">
        <h2 class="title">أدعية عامة</h2>
        <p>
          1. اللهم إني أسألك من فضلك ورحمتك.<br><br>
          2. اللهم اجعلنا من أهل جنتك واغفر لنا ما تقدم من ذنبنا وما تأخر.<br><br>
          3. اللهم اجعلنا من الذين يستمعون القول فيتبعون أحسنه.
        </p>
      </div>

      <div id="repentance" class="manasik-info" style="display:none;">
        <h2 class="title">أدعية الاستغفار والتوبة</h2>
        <p>
          1. اللهم اغفر لي وتب علي إنك أنت التواب الرحيم.<br><br>
          2. ربنا ظلمنا أنفسنا وإن لم تغفر لنا وترحمنا لنكونن من الخاسرين.<br><br>
          3. أستغفر الله العظيم الذي لا إله إلا هو الحي القيوم وأتوب إليه.
        </p>
      </div>

      <div id="need" class="manasik-info" style="display:none;">
        <h2 class="title">أدعية قضاء الحاجة</h2>
        <p>
          1. اللهم سهل لنا أمورنا ويسر لنا ما استصعب علينا.<br><br>
          2. اللهم افتح لي أبواب رحمتك ووفقني لقضاء حاجتي.<br><br>
          3. اللهم إني أسألك من فضلك العظيم أن تيسر لي ما عسُر علي.
        </p>
      </div>

      <div id="rizq" class="manasik-info" style="display:none;">
        <h2 class="title">أدعية الرزق</h2>
        <p>
          1. اللهم ارزقني من حيث لا أحتسب.<br><br>
          2. اللهم بارك لي في رزقي ووسع لي في حياتي.<br><br>
          3. اللهم اجعل رزقي واسعًا طيبًا مباركًا.
        </p>
      </div>

      <div id="healing" class="manasik-info" style="display:none;">
        <h2 class="title">أدعية الشفاء</h2>
        <p>
          1. اللهم اشفني شفاء لا يغادر سقماً.<br><br>
          2. اللهم رب الناس أذهب البأس، اشفِ أنت الشافي، لا شفاء إلا شفاؤك.<br><br>
          3. اللهم ارزقني الصحة والعافية.
        </p>
      </div>

      <div id="protection" class="manasik-info" style="display:none;">
        <h2 class="title">أدعية الحفظ والتحصين</h2>
        <p>
          1. اللهم احفظني من بين يدي ومن خلفي وعن يميني وعن شمالي ومن فوقي.<br><br>
          2. أعوذ بكلمات الله التامات من شر ما خلق.<br><br>
          3. اللهم اجعلني في حرزك وحصنك.
        </p>
      </div>

      <!-- أدعية العمرة -->
      <div id="umrah" class="manasik-info" style="display:none;">
        <h2 class="title">أدعية العمرة</h2>

        <h3>أدعية من القرآن الكريم</h3>
        <p>
          - رَبَّنَا آتِنَا فِي الدُّنْيَا حَسَنَةً وَفِي الآخِرَةِ حَسَنَةً وَقِنَا عَذَابَ النَّارِ.<br><br>
          - رَبَّنَا وَلَا تُحَمِّلْنَا مَا لَا طَاقَةَ لَنَا بِهِ وَاعْفُ عَنَّا وَاغْفِرْ لَنَا وَارْحَمْنَا أَنتَ مَوْلَانَا فَانصُرْنَا عَلَى الْقَوْمِ الْكَافِرِينَ.<br><br>
          - رَبِّ اغْفِرْ لِي وَلِوَالِدَيَّ وَلِلْمُؤْمِنِينَ يَوْمَ يَقُومُ الْحِسَابُ.<br><br>
          - رَبِّ إِنِّي ظَلَمْتُ نَفْسِي فَاغْفِرْ لِي.
        </p>

        <h3>أدعية من السنة النبوية</h3>
        <p>
          - اللَّهُمَّ أَصْلِحْ لي دِينِي الذي هو عِصْمَةُ أَمْرِي، وأَصلِحْ لي دُنيَايَ التي فيها معاشي، وأصلِحْ لي آخِرَتي التي إليها معادي...<br><br>
          - اللَّهُمَّ اغْفِرْ لي خَطِيئَتي وجَهْلي...<br><br>
          - اللَّهُمَّ إنِّي أَعُوذُ برِضَاكَ مِن سَخَطِكَ...<br><br>
          - اللَّهُمَّ إنِّي أَسْأَلُكَ العَفْوَ وَالعَافِيَةَ...<br><br>
          - رَبَّنَا آتِنَا فِي الدُّنْيَا حَسَنَةً...<br><br>
          - اللَّهُمَّ مَالِكَ المُلكِ تُؤتِي المُلكَ مَن تَشَاءُ...<br><br>
        </p>

        <p><strong>وادعُ بما شئت فإن الله قريبٌ مجيب.</strong></p>
      </div>

      <div id="hajjDuaa" class="manasik-info" style="display:none;">
      <h2 class="title">أدعية الحج</h2>
  <p>
    <strong>الدعاء عند الإحرام بالتلبية:</strong><br>
    اللهم إني أريد الحج فيسره لي، وأعني على أداء فرضه وتقبله مني، اللهم إني نويت أداء فريضتك في الحج فاجعلني من الذين استجابوا لك وآمنوا بوعدك واتبعوا أمرك واجعلني من وفدك الذين رضيت عنهم وارتضيت وقبلت منهم، اللهم فيسر لي ما نويت من الحج.<br><br>

    <strong>الدعاء عند دخول مكة:</strong><br>
    اللهم هذا حرمك وأمنك فحرم لحمي ودمي على النار وأمنى من عذابك يوم تبعث عبادك واجعلني من أوليائك وأهل طاعتك يا رب العالمين.<br><br>

    <strong>الدعاء عند دخول المسجد الحرام:</strong><br>
    لا إله إلا الله والله أكبر اللهم أنت السلام ومنك السلام تباركت يا ذا الجلال والإكرام، اللهم زد هذا البيت تشريفًا وتعظيمًا وتكريمًا ومهابة ورفعة وبرًّا، وزد من زاره شرفًا وتعظيمًا وتكريمًا ومهابة ورفعة وبرًّا. اللهم افتح لي أبواب رحمتك، وأدخلني جنتك، وأعذني من الشيطان الرجيم.<br><br>

    <strong>الدعاء عند لمس الحجر الأسود:</strong><br>
    اللهم أمانتي أديتها وميثاقي وفّيته اشهد لي بالموافاة.<br><br>

    <strong>الدعاء عند إتمام الطواف سبعًا:</strong><br>
    اللهم يا رب البيت العتيق، أعتق رقبتي من النار، وأعذني من الشيطان الرجيم، وأعذني من كل سوء، وقنعني بما رزقتني، وبارك لي فيما آتيتني، اللهم إن هذا البيت بيتك والعبد عبدك وهذا مقام العائذ بك من النار، اللهم اجعلني من أكرم وفدك عليك.<br><br>

    <strong>أدعية مختارة:</strong><br>
    وهناك الكثير من أدعية الحج، يمكنك أن تدعو بها أو تدعو بما شئت مما تحفظ أو ما يفتح الله به عليك.<br><br>
  </p>
</div>
    </div>

  <script>
    function showContent(id) {
      const sections = document.querySelectorAll('.manasik-info');
      sections.forEach(section => section.style.display = 'none');
      document.getElementById(id).style.display = 'block';
    }
  </script>

</body>
</html>