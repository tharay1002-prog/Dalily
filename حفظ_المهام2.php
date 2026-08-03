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

// الحصول على المهام المرسلة من النموذج
if (isset($_POST['task'])) {
    foreach ($_POST['task'] as $task_name => $is_done) {
        // التحقق إذا كانت المهمة موجودة في قاعدة البيانات أو لا
        $task_name_clean = preg_replace('/^\d+-\s*/', '', $task_name); // إزالة الرقم من اسم المهمة
        $is_done = $is_done == 'on' ? 1 : 0; // تحويل قيمة المهمة إلى 1 أو 0

        // تحديث أو إضافة المهمة في قاعدة البيانات
        $stmt = $conn->prepare("SELECT id FROM mahami_omrah WHERE user_id = ? AND task_name = ?");
        $stmt->bind_param("is", $user_id, $task_name_clean);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // المهمة موجودة، نقوم بتحديث حالتها
            $update_stmt = $conn->prepare("UPDATE mahami_omrah SET is_done = ? WHERE user_id = ? AND task_name = ?");
            $update_stmt->bind_param("iis", $is_done, $user_id, $task_name_clean);
            $update_stmt->execute();
        } else {
            // المهمة غير موجودة، نقوم بإضافتها
            $insert_stmt = $conn->prepare("INSERT INTO mahami_omrah (user_id, task_name, is_done) VALUES (?, ?, ?)");
            $insert_stmt->bind_param("isi", $user_id, $task_name_clean, $is_done);
            $insert_stmt->execute();
        }
    }

    // رد يفيد بأنه تم حفظ التغييرات
    echo "تم حفظ التغييرات";
} else {
    echo "لم يتم إرسال المهام.";
}

$conn->close();
?>