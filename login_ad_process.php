<?php
// login_ad_process.php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login_input = trim($_POST['user_login_xyz']); 
    $password = $_POST['pass_login_xyz'];

    if (empty($login_input) || empty($password)) {
        $_SESSION['login_error'] = "يرجى ملء جميع الحقول المطلوبة.";
        header("Location: index.php");
        exit();
    }

    // البحث عن المستخدم في قاعدة البيانات
    $stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$login_input, $login_input]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // تسجيل الدخول ناجح وحفظ الجلسة
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        // اسم مستخدم الأدمن
        $admin_username_target = 'khaled';

        if ($user['username'] === $admin_username_target) {
            // إذا كنت أنت الأدمن، توجيه مباشر لصفحة الفيديو الترحيبي
            header("Location: admin_welcome.php");
            exit();
        } else {
            // إذا كان مستخدماً عادياً، توجيه للداشبورد العادية
            header("Location: dashboard.php");
            exit();
        }
    } else {
        // فشل تسجيل الدخول: تخزين رسالة الخطأ العائمة والتحويل لصفحة index.php
        $_SESSION['login_error'] = "خطأ في اسم المستخدم أو كلمة المرور، يرجى المحاولة مجدداً!";
        header("Location: index.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>