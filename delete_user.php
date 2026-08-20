<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "molhim_db";

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    
    // استعلام الحذف من جدول users
    $sql = "DELETE FROM users WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        // العودة للوحة التحكم بعد الحذف بنجاح
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "خطأ أثناء الحذف: " . mysqli_error($conn);
    }
} else {
    header("Location: admin_dashboard.php");
    exit();
}
?>