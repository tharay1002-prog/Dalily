<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: تسجيل_الدخول.php");
  exit();
}
$user_id = $_SESSION['user_id'];

// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "dalily");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// التحقق من المهام
if (isset($_POST['task'])) {
    foreach ($_POST['task'] as $task => $is_done) {
       
        $task_name = preg_replace('/^\d+-\s*/', '', $task);

        // تأكد من أن القيمة هي 1 أو 0 (تم أو لم يتم)
        $is_done = $is_done ? 1 : 0;

        // تحديث حالة المهمة في قاعدة البيانات
        $sql = "INSERT INTO mahami_hajj (user_id, task_name, is_done) VALUES ($user_id, '$task_name', $is_done) 
                ON DUPLICATE KEY UPDATE is_done = $is_done";
        
        if (!$conn->query($sql)) {
            echo "Error: " . $conn->error;
        }
    }
    echo "تم حفظ التغييرات";
} else {
    echo "لم يتم تحديد أي مهمة.";
}
?>