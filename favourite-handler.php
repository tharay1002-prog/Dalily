<?php
// عرض الأخطاء
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// الاتصال بقاعدة البيانات
$host = 'localhost';
$db = 'dalily';  // تم تغيير اسم قاعدة البيانات إلى dalily
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// استقبال بيانات JSON
$data = json_decode(file_get_contents("php://input"), true);

if (isset($data["hotel_name"], $data["hotel_image"], $data["hotel_price"], $data["details_link"])) {
    $name = $conn->real_escape_string($data["hotel_name"]);
    $image = $conn->real_escape_string($data["hotel_image"]);
    $price = intval($data["hotel_price"]);
    $link = $conn->real_escape_string($data["details_link"]);

    // التأكد من عدم التكرار
    $check = $conn->query("SELECT * FROM favourites WHERE hotel_name = '$name'");
    if ($check->num_rows === 0) {
        $sql = "INSERT INTO favourites (hotel_name, hotel_image, hotel_price, details_link) 
                VALUES ('$name', '$image', $price, '$link')";
        $conn->query($sql);
    }
}

$conn->close();
?>