<?php
// index.php
require_once 'db.php';
session_start();

$error_message = "";

// استرجاع رسالة الخطأ من الجلسة وحذفها فوراً
if (isset($_SESSION['login_error'])) {
    $error_message = $_SESSION['login_error'];
    unset($_SESSION['login_error']);
}

// التحقق من إرسال النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login_input = trim($_POST['user_login_xyz'] ?? ''); 
    $password = $_POST['pass_login_xyz'] ?? '';

    if (empty($login_input) || empty($password)) {
        $_SESSION['login_error'] = "يرجى ملء جميع الحقول المطلوبة.";
        header("Location: index.php");
        exit();
    } else {
        $stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$login_input, $login_input]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            if ($user['username'] === 'khaled') {
                header("Location: admin_welcome.php");
                exit();
            } else {
                header("Location: dashboard.php");
                exit();
            }
        } else {
            $_SESSION['login_error'] = "خطأ في اسم المستخدم أو كلمة المرور، يرجى المحاولة مجدداً!";
            header("Location: index.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Molhim Project - Login</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="images/logo_full.png">
    <style>
        .error-banner {
            background: linear-gradient(135deg, #ff416c, #ff4b2b);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            text-align: center;
            box-shadow: 0 4px 15px rgba(255, 65, 108, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            animation: shake 0.4s ease-in-out;
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-6px); }
            40%, 80% { transform: translateX(6px); }
        }
    </style>
</head>
<body>

    <div class="room">
        <!-- المصباح (الأباجورة) -->
        <div class="lamp-container" id="lamp">
            <div class="lamp-shade"></div>
            <div class="lamp-light"></div>
            <div class="lamp-base"></div>
            <div class="pull-cord" id="pullCord">
                <div class="cord"></div>
                <div class="knob"></div>
            </div>
        </div>

        <!-- بطاقة تسجيل الدخول -->
        <div class="login-card-container" id="loginContainer" style="<?php echo !empty($error_message) ? 'display: block;' : ''; ?>">
            <div class="neon-card">
                
                <?php if (!empty($error_message)): ?>
                    <div class="error-banner">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span><?php echo $error_message; ?></span>
                    </div>
                <?php endif; ?>

                <div class="user-avatar">
                    <i class="fa-regular fa-user"></i>
                </div>

                <form action="index.php" method="POST" autocomplete="off">
                    <div class="input-line-group">
                        <i class="fa-regular fa-envelope"></i>
                        <input type="text" name="user_login_xyz" placeholder="Email ID or Username" autocomplete="new-text" required>
                    </div>

                    <div class="input-line-group">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="pass_login_xyz" placeholder="Password" autocomplete="new-password" required>
                    </div>

                    <button type="submit" class="neon-btn">LOGIN</button>

                    <div class="signup-prompt">Don't have an account? <a href="register.php">Signup</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>

</body>
</html>