<?php
require_once 'db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['reg_user_xyz']);
    $email = trim($_POST['reg_email_xyz']);
    $password = $_POST['reg_pass_xyz'];

    if (!empty($username) && !empty($email) && !empty($password)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->rowCount() > 0) {
            $message = "البريد الإلكتروني مستخدم بالفعل!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            
            if ($insert->execute([$username, $email, $hashed_password])) {
                echo "<script>alert('تم إنشاء الحساب بنجاح! سجل دخولك الآن 🚀'); window.location.href='index.php';</script>";
                exit();
            } else {
                $message = "حدث خطأ ما، يرجى المحاولة لاحقاً.";
            }
        }
    } else {
        $message = "الرجاء ملء جميع الحقول!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Molhim Project</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="icon" type="image/png" href="images/logo_full.png">
</head>
<body>

    <div class="room" style="justify-content: center;">
        <div class="neon-card" style="opacity: 1; visibility: visible; transform: translateY(0);">
            <!-- أيقونة مستخدم جديدة للتسجيل -->
            <div class="user-avatar">
                <i class="fa-solid fa-user-plus"></i>
            </div>

            <?php if (!empty($message)) { echo "<p style='color: #f43f5e; text-align: center; font-size: 13px; margin-bottom: 15px;'>$message</p>"; } ?>

            <!-- نموذج إنشاء الحساب مع إيقاف الإكمال التلقائي -->
            <form action="register.php" method="POST" autocomplete="off">
                
                <!-- حقل اسم المستخدم -->
                <div class="input-line-group">
                    <i class="fa-regular fa-user"></i>
                    <input type="text" name="reg_user_xyz" placeholder="Username" autocomplete="new-text" required>
                </div>

                <!-- حقل البريد الإلكتروني -->
                <div class="input-line-group">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" name="reg_email_xyz" placeholder="Email ID" autocomplete="new-email" required>
                </div>

                <!-- حقل كلمة المرور -->
                <div class="input-line-group">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="reg_pass_xyz" placeholder="Password" autocomplete="new-password" required>
                </div>

                <!-- زر التسجيل -->
                <button type="submit" class="neon-btn" style="margin-top: 15px;">REGISTER</button>

                <!-- العودة لتسجيل الدخول -->
                <div class="signup-prompt">
                    Already have an account? <a href="index.php">Login</a>
                </div>

            </form>
        </div>
    </div>

</body>
</html>