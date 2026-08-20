<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
$username = $_SESSION['username'] ?? 'مُبرمجنا';

// تفاصيل موسعة وعميقة لكل تخصص مع المشاريع والمراجع
$tracks = [
    'backend' => [
        'name' => 'Backend Development',
        'title' => 'تطوير الواجهات الخلفية (Backend Development)',
        'icon' => 'fa-server',
        'desc' => 'عقل التطبيق المدبر؛ المسؤول عن إدارة قواعد البيانات، الخوادم، الأمان، وتأمين استجابات سريعة وفعالة للعملاء.',
        'techs' => ['Python (Django/FastAPI)', 'Java (Spring Boot)', 'PHP (Laravel)', 'SQL / NoSQL', 'RESTful APIs', 'Docker'],
        'roadmap' => [
            '1. إتقان لغة برمجة أساسية (ننصح بـ Python أو Java أو PHP) وفهم مبادئ الـ OOP.',
            '2. فهم قواعد البيانات العلائقية (MySQL, PostgreSQL) وغير العلائقية (MongoDB).',
            '3. تعلم كيفية بناء واجهات برمجة تطبيقات آمنة (RESTful APIs & Authentication with JWT).',
            '4. دراسة مفاهيم الأمان وحماية الـ Endpoints من الثغرات الشهيرة (OWASP Top 10).'
        ],
        'projects' => ['بناء نظام إدارة مدرسة كامل مع صلاحيات مستخدمين', 'تطوير منصة تجارة إلكترونية API متكاملة مع نظام دفع'],
        'resources' => ['موقع Roadmap.sh (مسار الـ Backend)', 'دورات Mosh Hamedani في بايثون والجافا', 'وثائق Django و Laravel الرسمية']
    ],
    'frontend' => [
        'name' => 'Frontend Development',
        'title' => 'تطوير الواجهات الأمامية (Frontend Development)',
        'icon' => 'fa-laptop-code',
        'desc' => 'فن تحويل التصاميم إلى واجهات تفاعلية سلسة ومريحة للمستخدم عبر المتصفح أو الهواتف.',
        'techs' => ['HTML5 & CSS3', 'JavaScript (ES6+)', 'React.js / Vue.js', 'Tailwind CSS', 'Git & GitHub'],
        'roadmap' => [
            '1. إتقان بنية الويب الأساسية وتنسيقات التصميم المتجاوب (Responsive Design).',
            '2. فهم عميق للغة JavaScript (DOM Manipulation, Async/Await, Fetch API).',
            '3. تعلم إطار عمل حديث لإدارة المكونات مثل React.js أو Next.js.',
            '4. فهم أدوات إدارة الحالة (State Management) والتعامل مع الـ APIs.'
        ],
        'projects' => ['بناء موقع متصفح تفاعلي احترافي', 'تطوير تطبيق طقس حي يتصل بـ API خارجي ويعرض الرسوم'],
        'resources' => ['موقع Frontend Mentor للتطبيق العملي', 'الدورة الشاملة لـ Jonas Schmedtmann في جافا سكريبت', 'وثائق React الرسمية']
    ],
    'fullstack' => [
        'name' => 'Full-Stack Development',
        'title' => 'المطور الشامل (Full-Stack Development)',
        'icon' => 'fa-layer-group',
        'desc' => 'المهندس القادر على بناء المشروع من الصفر وحتى النشر، رابطاً الواجهات الأمامية بالخلفية وقواعد البيانات.',
        'techs' => ['Frontend (React)', 'Backend (Node.js/Python)', 'Databases', 'Deployment (Vercel/AWS)'],
        'roadmap' => [
            '1. إنهاء مسار الواجهات الأمامية وبناء مشاريع حية بها.',
            '2. إنهاء مسار الواجهات الخلفية وربط قواعد البيانات.',
            '3. تعلم كيفية ربط الطرفين وعمل Deployment للموقع بالكامل على الإنترنت.'
        ],
        'projects' => ['منصة تدوين ونشر مقالات متكاملة (Blog Platform)', 'لوحة تحكم إدارية مرتبطة بقاعدة بيانات حية'],
        'resources' => ['موقع The Odin Project', 'دورات FreeCodeCamp الشاملة']
    ],
    'mobile' => [
        'name' => 'Mobile App Development',
        'title' => 'تطوير تطبيقات الهواتف الذكية (Mobile Development)',
        'icon' => 'fa-mobile-screen-button',
        'desc' => 'صناعة البرمجيات التي تعمل على أنظمة الهواتف المحمولة (Android & iOS).',
        'techs' => ['Flutter (Dart)', 'React Native', 'Kotlin (Android)', 'Swift (iOS)'],
        'roadmap' => [
            '1. اختيار تقنية التطوير (Cross-Platform مثل Flutter أو Native).',
            '2. تعلم لغة البرمجة المناسبة (مثل Dart لـ Flutter).',
            '3. تصميم واجهات مستخدم متوافقة مع إيماءات الهواتف والموبايل UI/UX.',
            '4. ربط التطبيق بقواعد بيانات سحابية (مثل Firebase).'
        ],
        'projects' => ['تطبيق مهام يومية (To-Do List App) متصل بالسحابة', 'تطبيق دردشة فورية بسيط'],
        'resources' => ['وثائق Flutter الرسمية', 'دورات الدكتور أنجيلا يو (Angela Yu) لتطبيقات الموبايل']
    ],'ai_data' => [
        'name' => 'AI & Data Science',
        'title' => 'الذكاء الاصطناعي وعلم البيانات (AI & Data Science)',
        'icon' => 'fa-brain',
        'desc' => 'استنباط الأنماط، تدريب النماذج الذكية، وتحليل الكميات الهائلة من البيانات لاتخاذ القرارات.',
        'techs' => ['Python', 'Pandas & NumPy', 'Machine Learning', 'TensorFlow', 'SQL'],
        'roadmap' => [
            '1. الاحتراف التام لغة بايثون ومكتبات تحليل البيانات.',
            '2. دراسة الجبر الخطي، الإحصاء، والاحتمالات بعمق.',
            '3. تعلم خوارزميات تعلم الآلة (Machine Learning) والتعلم العميق (Deep Learning).'
        ],
        'projects' => ['نظام للتنبؤ بأسعار المنازل بناءً على البيانات التاريخية', 'نموذج ذكاء اصطناعي لتصنيف الصور'],
        'resources' => ['منصة Kaggle للمسابقات والبيانات', 'كورس Andrew Ng الشهير للذكاء الاصطناعي']
    ],
    'cybersecurity' => [
        'name' => 'Cybersecurity',
        'title' => 'أمن المعلومات والامن السيبراني (Cybersecurity)',
        'icon' => 'fa-shield-halved',
        'desc' => 'خط الدفاع الأول لحماية الأنظمة، الشبكات، والبيانات من الهجمات والاختراقات.',
        'techs' => ['Linux OS', 'Networking (TCP/IP)', 'Ethical Hacking', 'OWASP Top 10', 'Python for Security'],
        'roadmap' => [
            '1. فهم أنظمة التشغيل وخاصة نظام Linux وأوامر الطرفية (Terminal).',
            '2. دراسة شبكات الحاسوب وبروتوكولات الإنترنت بدقة.',
            '3. تعلم أساليب الاختراق الأخلاقي واكتشاف الثغرات وتأمين التطبيقات.'
        ],
        'projects' => ['تطبيق سكريبت بايثون لفحص الثغرات البسيطة في المنافذ (Port Scanner)', 'تحليل تقارير أمان لموقع ويب'],
        'resources' => ['موقع TryHackMe للتدريب العملي', 'منصة HackTheBox']
    ],
    'devops' => [
        'name' => 'DevOps Engineering',
        'title' => 'مهندس العمليات والبنية التحتية (DevOps)',
        'icon' => 'fa-infinity',
        'desc' => 'دمج فرق التطوير والتشغيل لتسريع وتيرة إطلاق وتأمين المشاريع برمجياً.',
        'techs' => ['Linux', 'Docker', 'Kubernetes', 'CI/CD (GitHub Actions)', 'AWS / Cloud'],
        'roadmap' => [
            '1. إتقان إدارة السيرفرات وأنظمة لينكس.',
            '2. تعلم كيفية عزل التطبيقات باستخدام حاويات Docker.',
            '3. إعداد خطوط الأتمتة والنشر المستمر (CI/CD Pipelines).'
        ],
        'projects' => ['نشر تطبيق وب باستخدام Docker على خادم سحابي', 'إعداد خط أنابيب نشر تلقائي عبر GitHub Actions'],
        'resources' => ['موقع Roadmap.sh/devops', 'دورات Nana Janashia على يوتيوب']
    ]
];

$selected = $_GET['track'] ?? 'backend';
$current = $tracks[$selected] ?? $tracks['backend'];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>دليل التخصصات الشامل - منصة مُلهم</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="images/logo_full.png">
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
            max-width: 1100px;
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
        .tracks-grid {display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
            margin-bottom: 30px;
        }
        .track-tab {
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid rgba(56, 189, 248, 0.2);
            padding: 12px;
            border-radius: 10px;
            text-decoration: none;
            color: #94a3b8;
            text-align: center;
            transition: 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }
        .track-tab i {
            font-size: 20px;
            color: #38bdf8;
        }
        .track-tab span {
            font-size: 12px;
            font-weight: 600;
        }
        .track-tab.active, .track-tab:hover {
            background: rgba(56, 189, 248, 0.15);
            border-color: #38bdf8;
            color: #fff;
            transform: translateY(-2px);
        }
        .details-card {
            background: rgba(15, 23, 42, 0.95);
            border: 1px solid rgba(56, 189, 248, 0.4);
            border-radius: 14px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            margin-bottom: 30px;
        }
        .tech-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 15px 0 25px 0;
        }
        .tech-tag {
            background: rgba(56, 189, 248, 0.15);
            border: 1px solid rgba(56, 189, 248, 0.3);
            color: #38bdf8;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
        }
        .section-title {
            color: #38bdf8;
            font-size: 17px;
            margin-top: 25px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(56, 189, 248, 0.2);
            padding-bottom: 6px;
        }
        .item-box {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(56, 189, 248, 0.2);
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 10px;
            font-size: 14px;
            color: #e2e8f0;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            line-height: 1.5;
        }
        .item-box i {
            color: #10b981;
            margin-top: 3px;
        }
    </style>
</head>
<body>

    <div class="container">
        
        <div class="top-bar">
            <h2><i class="fa-solid fa-compass"></i> الموسوعة الشاملة للتخصصات البرمجية</h2>
            <a href="dashboard.php" class="back-btn">
                <i class="fa-solid fa-arrow-left"></i> <span>العودة لوحة التحكم</span>
            </a>
        </div>

        <!-- ترويسات التخصصات (توجيه الرابط إلى roadmaps.php) -->
        <div class="tracks-grid">
            <?php foreach ($tracks as $key => $t): ?>
                <a href="roadmaps.php?track=<?php echo $key; ?>" class="track-tab <?php echo ($selected == $key) ? 'active' : ''; ?>">
                    <i class="fa-solid <?php echo $t['icon']; ?>"></i>
                    <span><?php echo $t['name']; ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- تفاصيل التخصص المختار بعمق -->
        <div class="details-card">
            <h3 style="color: #38bdf8; margin-top: 0; font-size: 22px; display: flex; align-items: center; gap: 12px;">
                <i class="fa-solid <?php echo $current['icon']; ?>"></i> 
                <?php echo $current['title']; ?>
            </h3>
            <p style="color: #94a3b8; font-size: 15px; line-height: 1.6; margin-bottom: 15px;">
                <?php echo $current['desc']; ?>
            </p>

            <div style="font-size: 13px; color: #94a3b8; font-weight: bold;">أبرز التقنيات والأدوات المستخدمة:</div>
            <div class="tech-tags"><?php foreach ($current['techs'] as $tech): ?>
                    <span class="tech-tag"><?php echo $tech; ?></span>
                <?php endforeach; ?>
            </div>

            <!-- خطة التعلم -->
            <div class="section-title"><i class="fa-solid fa-route"></i> خارطة الطريق والخطوات الأساسية:</div>
            <?php foreach ($current['roadmap'] as $step): ?>
                <div class="item-box">
                    <i class="fa-solid fa-circle-check"></i>
                    <span><?php echo $step; ?></span>
                </div>
            <?php endforeach; ?>

            <!-- مشاريع مقترحة -->
            <div class="section-title"><i class="fa-solid fa-laptop-code"></i> مشاريع عملية مقترحة للتطبيق:</div>
            <?php foreach ($current['projects'] as $proj): ?>
                <div class="item-box">
                    <i class="fa-solid fa-lightbulb" style="color: #f59e0b;"></i>
                    <span><?php echo $proj; ?></span>
                </div>
            <?php endforeach; ?>

            <!-- المراجع والترشيحات -->
            <div class="section-title"><i class="fa-solid fa-book-bookmark"></i> المراجع ومصادر التعلم المقترحة:</div>
            <?php foreach ($current['resources'] as $res): ?>
                <div class="item-box">
                    <i class="fa-solid fa-bookmark" style="color: #38bdf8;"></i>
                    <span><?php echo $res; ?></span>
                </div>
            <?php endforeach; ?>
        </div>

    </div>

</body>
</html>