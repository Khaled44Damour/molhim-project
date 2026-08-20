<?php
session_start();
// التحقق من تسجيل الدخول لحماية الصفحة
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>API Documentation - Molhim Project</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="images/logo_full.png">
</head>
<body style="overflow-y: auto !important;">

    <div style="max-width: 900px; margin: 40px auto; padding: 20px 20px 100px 20px; color: #fff; font-family: 'Segoe UI', Tahoma, sans-serif; box-sizing: border-box;">
        
        <!-- شريط التنقل العلوي -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <a href="dashboard.php" style="color: #38bdf8; text-decoration: none; font-weight: bold;">
                <i class="fa-solid fa-arrow-left"></i> العودة للوحة التحكم
            </a>
            <h2 style="margin: 0; color: #38bdf8;"><i class="fa-solid fa-book-atlas"></i> التوثيق الهندسي و الـ API</h2>
        </div>

        <!-- مقدمة التوثيق -->
        <div class="neon-card" style="padding: 25px; margin-bottom: 30px; text-align: right; word-break: break-word; overflow-wrap: break-word; box-sizing: border-box;">
            <h3 style="color: #38bdf8; margin-top: 0;">مرحباً بك في وثائق النظام الخلفي (Backend Docs)</h3>
            <p style="color: #94a3b8; font-size: 14px; line-height: 1.6;">
                تم تصميم منصة <strong>مُلهم (Molhim Project)</strong> وفق معايير هندسة البرمجيات الحديثة، حيث تعتمد على بنية قواعد بيانات علائقية (Relational Database) باستخدام MySQL مع نظام حماية الجلسات (Sessions) والتحقق بالـ PDO لمنع ثغرات الحقن (SQL Injection).
            </p>
        </div>

        <!-- قسم المسارات والـ Endpoints -->
        <h3 style="color: #38bdf8; border-bottom: 1px solid rgba(56, 189, 248, 0.3); padding-bottom: 10px; margin-bottom: 20px; text-align: right;">مسارات النظام الأساسية (API Endpoints)</h3>

        <!-- Endpoint 1 -->
        <div class="neon-card" style="padding: 20px; margin-bottom: 20px; word-break: break-word; overflow-wrap: break-word; box-sizing: border-box;">
            <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 10px; direction: ltr; justify-content: flex-start; flex-wrap: wrap;">
                <span style="background: rgba(16, 185, 129, 0.2); color: #10b981; border: 1px solid #10b981; padding: 4px 10px; border-radius: 4px; font-weight: bold; font-size: 12px;">POST</span>
                <code style="color: #38bdf8; font-size: 16px; word-break: break-all;">/auth/login.php</code>
            </div>
            <p style="color: #94a3b8; font-size: 13px; margin: 0 0 10px 0; text-align: right;">التحقق من بيانات المستخدم وإنشاء الجلسة الآمنة (Session).</p>
            <pre style="background: #090d16; border: 1px solid rgba(56, 189, 248, 0.2); padding: 12px; border-radius: 8px; margin: 0; color: #38bdf8; font-family: monospace; font-size: 12px; direction: ltr; text-align: left; white-space: pre-wrap; word-break: break-word;">Parameters: email, password -> Returns: Session & Redirect to Dashboard</pre>
        </div>

        <!-- Endpoint 2 -->
        <div class="neon-card" style="padding: 20px; margin-bottom: 20px; word-break: break-word; overflow-wrap: break-word; box-sizing: border-box;">
            <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 10px; direction: ltr; justify-content: flex-start; flex-wrap: wrap;">
                <span style="background: rgba(56, 189, 248, 0.2); color: #38bdf8; border: 1px solid #38bdf8; padding: 4px 10px; border-radius: 4px; font-weight: bold; font-size: 12px;">GET / POST</span>
                <code style="color: #38bdf8; font-size: 16px; word-break: break-all;">/projects.php</code>
            </div>
            <p style="color: #94a3b8; font-size: 13px; margin: 0 0 10px 0; text-align: right;">إدارة المشاريع البرمجية (إنشاء، تحديث الحالة نشط/غير نشط، وحذف).</p><pre style="background: #090d16; border: 1px solid rgba(56, 189, 248, 0.2); padding: 12px; border-radius: 8px; margin: 0; color: #38bdf8; font-family: monospace; font-size: 12px; direction: ltr; text-align: left; white-space: pre-wrap; word-break: break-word;">Table: projects (id, user_id, title, description, status, created_at)</pre>
        </div>

        <!-- Endpoint 3 -->
        <div class="neon-card" style="padding: 20px; margin-bottom: 20px; word-break: break-word; overflow-wrap: break-word; box-sizing: border-box;">
            <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 10px; direction: ltr; justify-content: flex-start; flex-wrap: wrap;">
                <span style="background: rgba(56, 189, 248, 0.2); color: #38bdf8; border: 1px solid #38bdf8; padding: 4px 10px; border-radius: 4px; font-weight: bold; font-size: 12px;">GET / POST</span>
                <code style="color: #38bdf8; font-size: 16px; word-break: break-all;">/tasks.php</code>
            </div>
            <p style="color: #94a3b8; font-size: 13px; margin: 0 0 10px 0; text-align: right;">قسم المهام البرمجية والدراسية وتتبع حالة الإنجاز.</p>
            <pre style="background: #090d16; border: 1px solid rgba(56, 189, 248, 0.2); padding: 12px; border-radius: 8px; margin: 0; color: #38bdf8; font-family: monospace; font-size: 12px; direction: ltr; text-align: left; white-space: pre-wrap; word-break: break-word;">Table: tasks (id, user_id, task_title, task_desc, status, created_at)</pre>
        </div>

        <!-- Endpoint 4 -->
        <div class="neon-card" style="padding: 20px; margin-bottom: 20px; word-break: break-word; overflow-wrap: break-word; box-sizing: border-box;">
            <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 10px; direction: ltr; justify-content: flex-start; flex-wrap: wrap;">
                <span style="background: rgba(56, 189, 248, 0.2); color: #38bdf8; border: 1px solid #38bdf8; padding: 4px 10px; border-radius: 4px; font-weight: bold; font-size: 12px;">GET / POST</span>
                <code style="color: #38bdf8; font-size: 16px; word-break: break-all;">/snippets.php</code>
            </div>
            <p style="color: #94a3b8; font-size: 13px; margin: 0 0 10px 0; text-align: right;">بنك الأكواد والمكتبة البرمجية المشتركة (Java, Python, SQL).</p>
            <pre style="background: #090d16; border: 1px solid rgba(56, 189, 248, 0.2); padding: 12px; border-radius: 8px; margin: 0; color: #38bdf8; font-family: monospace; font-size: 12px; direction: ltr; text-align: left; white-space: pre-wrap; word-break: break-word;">Table: code_snippets (id, user_id, snippet_title, programming_language, code_content, snippet_desc)</pre>
        </div>

    </div>

</body>
</html>