<?php
// admin_welcome.php
session_start();
$admin_username_target = 'khaled';

if (!isset($_SESSION['username']) || $_SESSION['username'] !== $admin_username_target) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>أهلاً بك يا مدير - مُلهم</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            margin: 0; padding: 0; 
            background-color: #0f172a; 
            overflow: hidden; 
            display: flex; justify-content: center; align-items: center;
            height: 100vh; 
        }
        #welcomeVideo {
            width: 100%; height: 100%;
            object-fit: cover; 
        }
        .skip-btn {
            position: absolute; bottom: 30px; right: 30px;
            background: rgba(56, 189, 248, 0.2); color: #38bdf8;
            padding: 10px 20px; border-radius: 8px; text-decoration: none;
            border: 1px solid #38bdf8; font-size: 14px;
            cursor: pointer; z-index: 10; transition: all 0.3s;
            display: flex; align-items: center; gap: 8px;
            font-family: sans-serif;
        }
        .skip-btn:hover { background: #38bdf8; color: #0f172a; }
    </style>
</head>
<body>

    <!-- مشغل الفيديو (تأكد أن الفيديو بداخل مجلد uploads وباسم admin_welcome.mp4) -->
    <video id="welcomeVideo" autoplay>
        <source src="uploads/admin_welcome.mp4" type="video/mp4">
        المتصفح الخاص بك لا يدعم تشغيل الفيديو.
    </video>

    <!-- زر التخطي -->
    <a href="admin_dashboard.php" class="skip-btn">
        تخطي الفيديو <i class="fa-solid fa-forward"></i>
    </a>

    <script>
        const video = document.getElementById('welcomeVideo');
        
        // الانتقال التلقائي عند انتهاء الفيديو
        video.onended = function() {
            window.location.href = 'admin_dashboard.php';
        };
        
        // في حال فشل تحميل الفيديو لأي سبب، انتقل للوحة التحكم مباشرة
        video.onerror = function() {
            window.location.href = 'admin_dashboard.php';
        }
    </script>

</body>
</html>