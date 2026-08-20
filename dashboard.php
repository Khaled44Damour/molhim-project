<?php
session_start();

// التحقق مما إذا كان المستخدم مسجلاً لدخوله أم لا
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require_once 'db.php';

// جلب آخر الرسائل الجماعية والإعلانات المرسلة من الأدمن
$broadcasts_stmt = $conn->query("SELECT message, created_at FROM broadcast_messages ORDER BY created_at DESC LIMIT 5");
$broadcasts = $broadcasts_stmt->fetchAll(PDO::FETCH_ASSOC);
?>



<!DOCTYPE html>
<html lang="<?php echo $html_lang; ?>" dir="<?php echo $html_dir; ?>">
<head>
    <meta charset="UTF-8">
    <title>Molhim Project</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="icon" type="image/png" href="images/logo_full.png">
</head>
<!-- أضفنا overflow-y: auto هنا للسماح بالحركة -->
<body style="overflow-y: auto !important; height: auto !important; background-color: #0f172a;">

    <!-- وأضفنا min-height و overflow هنا للحاوية الرئيسية -->
    <div class="dashboard-container" style="padding: 40px; color: #fff; font-family: 'Segoe UI', Tahoma, sans-serif; min-height: 100vh; overflow-y: visible !important;">
        <!-- شريط الترحيب العلوي -->
        <header style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(56, 189, 248, 0.3); padding-bottom: 20px; margin-bottom: 40px;">
            <div class="header-brand-logo" style="display: flex; align-items: center; gap: 12px; padding: 10px 20px;">
    <!-- الأيقونة المصغرة المستخرجة من الشعار -->
 <div style="padding: 15px 20px; text-align: start;">
    <a href="dashboard.php">
        <img src="images/logo_full.png" alt="Molhim Logo" style="max-width: 220px; height: auto; border-radius: 10px; display: block; border: 1px solid rgba(56, 189, 248, 0.3); box-shadow: 0 0 15px rgba(56, 189, 248, 0.2);">
    </a>
</div>
    <!-- الاسم والتخصص -->
    <div>
        <h2 style="margin: 0; color: #38bdf8; font-size: 16px; font-family: 'Segoe UI', Tahoma, sans-serif;">مُلهم <span style="font-size: 12px; color: #94a3b8;">Molhim</span></h2>
        <span style="font-size: 11px; color: #10b981; font-weight: bold;">k</span>
    </div>
</div>
            <div>
                <h1 style="color: #38bdf8; margin: 0; font-size: 24px;">مرحباً بك، <?php echo htmlspecialchars($_SESSION['username'] ?? 'مُبرمجنا'); ?> 🚀</h1>
                <p style="color: #94a3b8; margin: 5px 0 0 0; font-size: 14px;">منصة مُلهم الذكية لإدارة المشاريع وتتبع المهام</p>
            </div>
            <div style="display: flex; gap: 10px; align-items: center;">
                
         

              <a href="logout.php" style="text-decoration: none;">
    <button style="background: #ef4444; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: bold;">
        <i class="fa-solid fa-right-from-bracket"></i> تسجيل الخروج
    </button>
</a>

                
            </div>
        </header>
        <?php


// التحقق مما إذا كان المستخدم مسجلاً لدخوله أم لا
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require_once 'db.php';

// جلب آخر الرسائل الجماعية والإعلانات المرسلة من الأدمن
$broadcasts_stmt = $conn->query("SELECT message, created_at FROM broadcast_messages ORDER BY created_at DESC LIMIT 5");
$broadcasts = $broadcasts_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!-- قسم عرض الرسائل والإعلانات الجماعية الواردة من الأدمن -->
<?php if (!empty($broadcasts)): ?>
    <div style="margin-bottom: 25px;">
        <div style="background: #1e293b; border-left: 4px solid #38bdf8; padding: 15px 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.2);">
            <h3 style="margin-top: 0; color: #38bdf8; font-size: 16px; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-bullhorn"></i> Admin Broadcasts & Announcements:
            </h3>
            <?php foreach ($broadcasts as $b): ?>
                <div style="background: #0f172a; padding: 12px 15px; margin-top: 10px; border-radius: 6px; border: 1px solid #334155;">
                    <p style="margin: 0 0 5px 0; color: #e2e8f0; font-size: 14px;"><?php echo htmlspecialchars($b['message']); ?></p>
                    <small style="color: #94a3b8; font-size: 11px;"><i class="fa-regular fa-clock"></i> <?php echo $b['created_at']; ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

        <!-- شبكة الإحصائيات أو المشاريع السريعة -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
            
            <!-- بطاقة مشاريعي (المرتبطة بصفحة المشاريع) -->
            <div class="neon-card" style="padding: 25px;">
                <h3 style="color: #38bdf8; margin-top: 0;"><i class="fa-solid fa-folder-open"></i> مشاريعي</h3>
                <p style="color: #94a3b8; font-size: 14px;">لا توجد مشاريع مضافة حالياً. ابدأ بإضافة مشروعك البرمجى الأول!</p>
                <button onclick="window.location.href='projects.php'" class="neon-btn" style="margin-top: 10px; padding: 8px; font-size: 13px; width: 100%; border: none; cursor: pointer;">+ إضافة مشروع جديد</button>
            </div>
<!-- بطاقة الملاحظات السريعة الجديدة على نفس النسق -->
           <div class="neon-card" style="padding: 25px;">
                <h3 style="color: #38bdf8; margin-top: 0;"><i class="fa-solid fa-list-check"></i> مهامي الدراسية</h3>
                <p style="color: #94a3b8; font-size: 14px;">تابع مهامك اليومية واقسام الباك اند الخاصة بك بكل سهولة.</p>
                <button onclick="window.location.href='tasks.php'" class="neon-btn" style="margin-top: 10px; padding: 8px; font-size: 13px; width: 100%; border: none; cursor: pointer;">عرض المهام</button>
            </div>
            <!-- بطاقة سجل الأخطاء والحلول البرمجية --><div class="neon-card" style="padding: 25px;">
                <h3 style="color: #38bdf8; margin-top: 0;"><i class="fa-solid fa-bug-slash"></i> سجل الأخطاء والحلول</h3>
                <p style="color: #94a3b8; font-size: 14px;">دون الأخطاء البرمجية التي تواجهك وطريقة حلها لتستفيد منها لاحقاً.</p>
                <button onclick="window.location.href='troubleshooting.php'" class="neon-btn" style="margin-top: 10px; padding: 8px; font-size: 13px; width: 100%; border: none; cursor: pointer;">فتح السجل</button>
            </div>
            <!-- بطاقة بنك الأكواد البرمجية -->
            <div class="neon-card" style="padding: 25px;">
                <h3 style="color: #38bdf8; margin-top: 0;"><i class="fa-solid fa-code"></i> بنك الأكواد والمكتبة</h3>
                <p style="color: #94a3b8; font-size: 14px;">احفظ واعرض أكوادك البرمجية المفضلة (Java, Python, SQL) للرجوع إليها بأي وقت.</p>
                <button onclick="window.location.href='snippets.php'" class="neon-btn" style="margin-top: 10px; padding: 8px; font-size: 13px; width: 100%; border: none; cursor: pointer;">فتح بنك الأكواد</button>
            </div>
            <!-- بطاقة خطة تطوير اللغة الإنجليزية -->
            <div class="neon-card" style="padding: 25px;">
                <h3 style="color: #38bdf8; margin-top: 0;"><i class="fa-solid fa-language"></i> تطوير اللغة الإنجليزية</h3>
                <p style="color: #94a3b8; font-size: 14px;">تابع مصطلحاتك التقنية واللغوية الجديدة وطور لغتك يوماً بيوم.</p>
                <button onclick="window.location.href='english_tracker.php'" class="neon-btn" style="margin-top: 10px; padding: 8px; font-size: 13px; width: 100%; border: none; cursor: pointer;">فتح ركن اللغة</button>
            </div>
            <!-- بطاقة التوثيق البرمجي API Docs -->
            <div class="neon-card" style="padding: 25px;">
                <h3 style="color: #38bdf8; margin-top: 0;"><i class="fa-solid fa-book-atlas"></i> التوثيق البرمجي (API Docs)</h3>
                <p style="color: #94a3b8; font-size: 14px;">توثيق هندسي شامل لمسارات النظام وقواعد البيانات الخلفية للمنصة.</p>
                <button onclick="window.location.href='api_docs.php'" class="neon-btn" style="margin-top: 10px; padding: 8px; font-size: 13px; width: 100%; border: none; cursor: pointer;">عرض التوثيق</button>
            </div>
            <!-- بطاقة المواعيد والعد التنازلي -->
            <div class="neon-card" style="padding: 25px;">
                <h3 style="color: #38bdf8; margin-top: 0;"><i class="fa-solid fa-clock-rotate-left"></i> المواعيد والامتحانات</h3>
                <p style="color: #94a3b8; font-size: 14px;">تتبع مواعيد تسليم مشاريعك وامتحاناتك الجامعية بدقة مع عداد تنازلي.</p>
                <button onclick="window.location.href='deadlines.php'" class="neon-btn" style="margin-top: 10px; padding: 8px; font-size: 13px; width: 100%; border: none; cursor: pointer;">فتح المواعيد</button>
            </div>
            
<!-- بطاقة مكتبة المراجع والمحاضرات -->
            <div class="neon-card" style="padding: 25px;">
                <h3 style="color: #38bdf8; margin-top: 0;"><i class="fa-solid fa-folder-open"></i> مكتبة المراجع والمحاضرات</h3>
                <p style="color: #94a3b8; font-size: 14px;">احفظ ونظم روابط ومصادر محاضراتك الدراسية ومشاريع المواد.</p>

<button onclick="window.location.href='resources.php'" class="neon-btn" style="margin-top: 10px; padding: 8px; font-size: 13px; width: 100%; border: none; cursor: pointer;">فتح المكتبة</button>

            </div>
            <!-- بطاقة إعدادات الملف الشخصي -->
            <div class="neon-card" style="padding: 25px;">
                <h3 style="color: #38bdf8; margin-top: 0;"><i class="fa-solid fa-user-gear"></i> الملف الشخصي والإعدادات</h3>
                <p style="color: #94a3b8; font-size: 14px;">تعديل اسم المستخدم، البريد، وتغيير كلمة المرور بأمان تام.</p>
                <button onclick="window.location.href='profile.php'" class="neon-btn" style="margin-top: 10px; padding: 8px; font-size: 13px; width: 100%; border: none; cursor: pointer;">إعدادات الحساب</button>
            </div>
            <!-- بطاقة تصدير التقرير كـ PDF -->
            <div class="neon-card" style="padding: 25px;">
                <h3 style="color: #38bdf8; margin-top: 0;"><i class="fa-solid fa-file-pdf"></i> التقرير الشامل (PDF)</h3>
                <p style="color: #94a3b8; font-size: 14px;">استخرج تقريراً أكاديمياً وبرمجياً شاملاً بكل إنجازاتك وجاهزاً للطباعة.</p>
                <button onclick="window.location.href='export_pdf.php'" class="neon-btn" style="margin-top: 10px; padding: 8px; font-size: 13px; width: 100%; border: none; cursor: pointer;">عرض وتصدير التقرير</button>
            </div>
            <!--  مسار-->
            <div class="neon-card" style="padding: 25px;">
                <h3 style="color: #38bdf8; margin-top: 0;"><i class="fa-solid fa-code"></i> دليل المسارات البرمجية</h3>
                <p style="color: #94a3b8; font-size: 14px;">تدرب على خوارزميات بايثون وجافا وتابع تقدمك البرمجي.</p>
                <button onclick="window.location.href='roadmaps.php'" class="neon-btn" style="margin-top: 10px; padding: 8px; font-size: 13px; width: 100%; border: none; cursor: pointer;">فتح التحديات</button>
            </div>
             <div class="neon-card" style="padding: 25px;">
                <h3 style="color: #38bdf8; margin-top: 0;"><i class="fa-solid fa-folder-open"></i> لوحة الاختصارات</h3>
                <p style="color: #94a3b8; font-size: 14px;">اختصارات تسهل عليك وتسرع عليك كتابة كودك</p>
                <button onclick="window.location.href='shortcuts.php'" class="neon-btn" style="margin-top: 10px; padding: 8px; font-size: 13px; width: 100%; border: none; cursor: pointer;">+   لوحة الاختصارات</button>
            </div>
            
        </div>
        
    </div>
    

</body>
</html>