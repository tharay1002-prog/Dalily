<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>دليلي - دليل الفنادق</title>
  <link rel="stylesheet" href="../css/دليل الفنادق.css">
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
      <a href="favourites.php">المفضلة</a>
    </nav>
  </header>

  <!-- الشعار -->
  <div class="logo">
    <img src="../foto/لوقو.jpg" alt="شعار دليلي" class="logo-img">
  </div>

  <main>
    <!-- قائمة الترتيب -->
    <div class="sort-container">
      <select>
        <option>ترتيب حسب</option>
        <option value="من الأعلى إلى الأقل">من الأعلى إلى الأقل</option>
        <option value="من الأقل إلى الأعلى">من الأقل إلى الأعلى</option>
      </select>
    </div>

    <!-- تغليف الكروت داخل wrapper -->
    <div id="hotels-wrapper">

      <!-- كرت 1 -->
      <div class="hotel-card" data-price="300">
        <img src="../hotel 1/1.jpg" alt="صورة فندق">
        <div class="hotel-info">
          <h2>فندق شيراتون مكّة المُكرّمة جبل الكعبة</h2>
          <p>احصل على راحة البال أثناء رحلة العمرة في فندق شيراتون مكة جبل الكعبة. يتميز هذا الفندق بغرف واسعة ومرافق عصرية على بُعد خطوات من المسجد الحرام.</p>
          <p class="price">السعر: 300 ريال</p>
          <a href="../hotel 1/hotel-details.php" class="details-button">عرض تفاصيل الفندق</a>
          <div class="heart-container">
            <div class="favorite-message">تمت الإضافة للمفضلة</div>
            <div class="heart">♡</div>
          </div>
        </div>
      </div>

      <!-- كرت 2 -->
      <div class="hotel-card" data-price="150">
        <img src="../hotel 5/5.JPG" alt="صورة فندق">
        <div class="hotel-info">
          <h2>فندق الصفوة رويال أوركيد</h2>
          <p>يتمتع الفندق بإطلالة مباشرة على المسجد الحرام ويوفر إقامة مريحة ومرافق ممتازة للحجاج والمعتمرين.</p>
          <p class="price">السعر: 150 ريال</p>
          <a href="../hotel 5/hotel-details5.php" class="details-button">عرض تفاصيل الفندق</a>
          <div class="heart-container">
            <div class="favorite-message">تمت الإضافة للمفضلة</div>
            <div class="heart">♡</div>
          </div>
        </div>
      </div>

      <!-- كرت 3 -->
      <div class="hotel-card" data-price="550">
        <img src="../hotel 2/2.JPG" alt="صورة فندق">
        <div class="hotel-info">
          <h2>فندق جبل عمر ماريوت مكة</h2>
          <p>أقم بالقرب من المسجد الحرام واستمتع بالخدمة الراقية والغرف الفاخرة في فندق ماريوت.</p>
          <p class="price">السعر: 550 ريال</p>
          <a href="../hotel 2/hotel-details2.php" class="details-button">عرض تفاصيل الفندق</a>
          <div class="heart-container">
            <div class="favorite-message">تمت الإضافة للمفضلة</div>
            <div class="heart">♡</div>
          </div>
        </div>
      </div>

      <!-- كرت 4 -->
      <div class="hotel-card" data-price="480">
        <img src="../hotel 3/3.JPG" alt="صورة فندق">
        <div class="hotel-info">
          <h2>فندق كورتيارد مكة</h2>
          <p>فندق راقٍ يقدم الراحة والهدوء على بُعد دقائق من الحرم، مع خدمات فندقية مميزة.</p>
          <p class="price">السعر: 480 ريال</p>
          <a href="../hotel 3/hotel-details3.php" class="details-button">عرض تفاصيل الفندق</a>
          <div class="heart-container">
            <div class="favorite-message">تمت الإضافة للمفضلة</div>
            <div class="heart">♡</div>
          </div>
        </div>
      </div>

      <!-- كرت 5 -->
      <div class="hotel-card" data-price="420">
        <img src="../hotel 4/4.jpg" alt="صورة فندق">
        <div class="hotel-info">
          <h2>فندق فور بوينتس باي شيراتون</h2>
          <p>يوفر الفندق إقامة مريحة بسعر مناسب وخدمات تلبي احتياجات الحجاج والمعتمرين.</p>
          <p class="price">السعر: 420 ريال</p>
          <a href="../hotel 4/hotel-details4.php" class="details-button">عرض تفاصيل الفندق</a>
          <div class="heart-container">
            <div class="favorite-message">تمت الإضافة للمفضلة</div>
            <div class="heart">♡</div>
          </div>
        </div>
      </div>

      <!-- كرت 6 -->
      <div class="hotel-card" data-price="120">
        <img src="../hotel 6/6.jpg" alt="صورة فندق">
        <div class="hotel-info">
          <h2>فندق بارك إن باي راديسون</h2>
          <p>مكان إقامة هادئ واقتصادي، يوفر خدمات جيدة بأسعار في متناول الجميع.</p>
          <p class="price">السعر: 120 ريال</p>
          <a href="../hotel 6/hotel-details6.php" class="details-button">عرض تفاصيل الفندق</a>
          <div class="heart-container">
            <div class="favorite-message">تمت الإضافة للمفضلة</div>
            <div class="heart">♡</div>
          </div>
        </div>
      </div>

      <!-- كرت 7 -->
      <div class="hotel-card" data-price="130">
        <img src="../hotel 7/7.jpg" alt="صورة فندق">
        <div class="hotel-info">
          <h2>فندق لو ميريديان مكة</h2>
          <p>استمتع بالرفاهية والخدمة المتميزة في أحد فنادق مكة الشهيرة بالقرب من الحرم.</p>
          <p class="price">السعر: 130 ريال</p>
          <a href="../hotel 7/hotel-details7.php" class="details-button">عرض تفاصيل الفندق</a>
          <div class="heart-container">
            <div class="favorite-message">تمت الإضافة للمفضلة</div>
            <div class="heart">♡</div>
          </div>
        </div>
      </div>

      <!-- كرت 8 -->
      <div class="hotel-card" data-price="100">
        <img src="../hotel 8/8.jpg" alt="صورة فندق">
        <div class="hotel-info">
          <h2>فندق أبراج لو ميريديان</h2>
          <p>يوفر الفندق غرفًا واسعة ومرافق عائلية في موقع مميز بجوار المسجد الحرام.</p>
          <p class="price">السعر: 100 ريال</p>
          <a href="../hotel 8/hotel-details8.php" class="details-button">عرض تفاصيل الفندق</a>
          <div class="heart-container">
            <div class="favorite-message">تمت الإضافة للمفضلة</div>
            <div class="heart">♡</div>
          </div>
        </div>
      </div>

    </div>
  </main>

  <!-- الجافا سكربت -->
 
  <script>
 // تفعيل قلوب المفضلة وإرسال البيانات إلى PHP
const hearts = document.querySelectorAll('.heart');
const messages = document.querySelectorAll('.favorite-message');

hearts.forEach((heart, index) => {
  heart.addEventListener('click', () => {
    heart.classList.toggle('active');

    const card = heart.closest('.hotel-card');
    const hotelName = card.querySelector('h2').textContent.trim();
    const hotelImage = card.querySelector('img').getAttribute('src');
    const hotelPrice = parseInt(card.querySelector('.price').textContent.replace(/[^\d]/g, ''));
    const detailsLink = card.querySelector('.details-button').getAttribute('href');

    // فقط الإضافة
    if (heart.classList.contains('active')) {
      fetch('../ar/favourite-handler.php', { // <-- تأكدي إن اسم الملف فيه U
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          hotel_name: hotelName,
          hotel_image: hotelImage,
          hotel_price: hotelPrice,
          details_link: detailsLink
        })
      });

      messages[index].classList.add('show');
      setTimeout(() => messages[index].classList.remove('show'), 2000);
    } else {
      messages[index].classList.remove('show');
      // إذا تبين تسوين حذف من المفضلة، نضيف كود خاص له هنا
    }
  });
});
</script>
<script>
  // ترتيب الكروت
  const select = document.querySelector('select');
  const cardsContainer = document.querySelector('#hotels-wrapper');
  let cards = Array.from(document.querySelectorAll('.hotel-card'));

  select.addEventListener('change', () => {
    if (select.value === 'من الأقل إلى الأعلى') {
      cards.sort((a, b) => parseInt(a.dataset.price) - parseInt(b.dataset.price));
    } else if (select.value === 'من الأعلى إلى الأقل') {
      cards.sort((a, b) => parseInt(b.dataset.price) - parseInt(a.dataset.price));
    }

    cards.forEach(card => cardsContainer.removeChild(card));
    cards.forEach(card => cardsContainer.appendChild(card));
  });
</script>
</body>
</html>