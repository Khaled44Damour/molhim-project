<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
$username = $_SESSION['username'] ?? 'مُبرمجنا';

// قائمة الاختصارات المرتبة حسب الفئات
$shortcuts_data = [
    'vs_code_win' => [
        'title' => 'اختصارات VS Code (نظام Windows)',
        'icon' => 'fa-code',
        'items' => [
            ['shortcut' => 'Ctrl + Shift + P', 'desc' => 'فتح لوحة الأوامر الشاملة (Command Palette)'],
            ['shortcut' => 'Ctrl + P', 'desc' => 'البحث السريع عن أي ملف في المشروع وفتحه'],
            ['shortcut' => 'Alt + Shift + Down', 'desc' => 'تكرار السطر الحالي لأسفل'],
            ['shortcut' => 'Ctrl + D', 'desc' => 'تحديد الكلمات المتطابقة لتعديلها دفعة واحدة'],
            ['shortcut' => 'Ctrl + /', 'desc' => 'تعليق أو إلغاء تعليق السطر الحالي (Toggle Comment)'],
            ['shortcut' => 'Alt + Up / Down', 'desc' => 'تحريك السطر الحالي للأعلى أو الأسفل'],
            ['shortcut' => 'Ctrl + B', 'desc' => 'إخفاء أو إظهار الشريط الجانبي (Sidebar)']
        ]
    ],
    'git' => [
        'title' => 'أوامر Git الأساسية والمهمة',
        'icon' => 'fa-code-branch',
        'items' => [
            ['shortcut' => 'git init', 'desc' => 'إنشاء مستودع Git جديد داخل مجلد المشروع'],
            ['shortcut' => 'git status', 'desc' => 'معرفة حالة الملفات (المعدلة وغير المحفوظة)'],
            ['shortcut' => 'git add .', 'desc' => 'إضافة كافة الملفات الجديدة لتكون جاهزة للـ Commit'],
            ['shortcut' => 'git commit -m "رسالة"', 'desc' => 'حفظ التعديلات بررسالة توضيحية'],
            ['shortcut' => 'git branch -M main', 'desc' => 'تسمية الفرع الرئيسي باسم main'],
            ['shortcut' => 'git push -u origin main', 'desc' => 'رفع المشروع لأول مرة على حساب GitHub'],
            ['shortcut' => 'git pull', 'desc' => 'سحب وتحديث التعديلات الأخيرة من المستودع البعيد']
        ]
    ],
    'html_js' => [
        'title' => 'اختصارات Emmet في HTML',
        'icon' => 'fa-html5',
        'items' => [
            ['shortcut' => '! + Tab', 'desc' => 'إنشاء الهيكل الأساسي لصفحة HTML تلقائياً'],
            ['shortcut' => 'div.container', 'desc' => 'إنشاء div يحمل كلاس container بضغطة زر'],
            ['shortcut' => 'ul>li*4', 'desc' => 'إنشاء قائمة ul تحتوي على 4 عناصر li مباشرة'],
            ['shortcut' => 'a[href="#"]', 'desc' => 'إنشاء رابط تشعبي مع خاصية الـ href فارغة']
        ]
    ]
];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>دليل الاختصارات السريعة - منصة مُلهم</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; }
        body {
            background-color: #0f172a;
            color: #fff;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(15, 23, 42, 0.9);
            padding: 20px 30px;
            border-radius: 12px;
            border: 1px solid rgba(56, 189, 248, 0.3);
            margin-bottom: 25px;
        }
        .top-bar h2 {
            margin: 0;
            color: #38bdf8;
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .back-btn {
            background: rgba(56, 189, 248, 0.1);
            border: 1px solid #38bdf8;
            color: #38bdf8;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .section-card {
            background: rgba(15, 23, 42, 0.95);
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 14px;
            padding: 25px;
            margin-bottom: 25px;box-shadow: 0 8px 25px rgba(0,0,0,0.4);
        }
        .section-title {
            color: #38bdf8;
            font-size: 18px;
            margin-top: 0;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(56, 189, 248, 0.2);
            padding-bottom: 10px;
        }
        .shortcut-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 15px;
        }
        .shortcut-item {
            background: rgba(30, 41, 59, 0.6);
            border: 1px solid rgba(56, 189, 248, 0.2);
            padding: 15px;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .shortcut-badge {
            background: rgba(56, 189, 248, 0.15);
            color: #38bdf8;
            padding: 6px 12px;
            border-radius: 6px;
            font-family: monospace;
            font-size: 14px;
            font-weight: bold;
            display: inline-block;
            border: 1px solid rgba(56, 189, 248, 0.3);
            width: fit-content;
        }
        .shortcut-desc {
            color: #cbd5e1;
            font-size: 14px;
            line-height: 1.4;
        }
    
    
    </style>
    <link rel="icon" type="image/png" href="images/logo_full.png">
</head>
<body>

    <div class="container">
        
        <div class="top-bar">
            <h2><i class="fa-solid fa-keyboard"></i> لوحة الطوارئ واختصارات المبرمجين</h2>
            <a href="dashboard.php" class="back-btn">
                <i class="fa-solid fa-arrow-left"></i> <span>العودة لوحة التحكم</span>
            </a>
        </div>

        <div style="background: rgba(56, 189, 248, 0.1); border: 1px solid rgba(56, 189, 248, 0.3); padding: 15px 20px; border-radius: 10px; margin-bottom: 25px; color: #38bdf8; font-size: 14px;">
            <i class="fa-solid fa-bolt"></i> أهلاً بك يا <strong><?php echo htmlspecialchars($username); ?></strong>. هذه اللوحة تضم أهم الاختصارات البرمجية وأوامر الـ Git التي تضاعف من سرعة كتابتك للكود وتختصر عليك الوقت!
        </div>

        <?php foreach ($shortcuts_data as $cat): ?>
            <div class="section-card">
                <h3 class="section-title">
                    <i class="fa-solid <?php echo $cat['icon']; ?>"></i> 
                    <?php echo $cat['title']; ?>
                </h3>
                <div class="shortcut-grid">
                    <?php foreach ($cat['items'] as $item): ?>
                        <div class="shortcut-item">
                            <span class="shortcut-badge"><?php echo htmlspecialchars($item['shortcut']); ?></span>
                            <span class="shortcut-desc"><?php echo htmlspecialchars($item['desc']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>

    </div>

</body>
</html>