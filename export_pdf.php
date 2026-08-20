<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'مُبرمجنا';

// 1. جلب إحصائيات عامة
$stmt_p = $conn->prepare("SELECT COUNT(*) FROM projects WHERE user_id = ?");
$stmt_p->execute([$user_id]);
$total_projects = $stmt_p->fetchColumn();

$stmt_t = $conn->prepare("SELECT COUNT(*) FROM tasks WHERE user_id = ?");
$stmt_t->execute([$user_id]);
$total_tasks = $stmt_t->fetchColumn();

$stmt_r = $conn->prepare("SELECT COUNT(*) FROM study_resources WHERE user_id = ?");
$stmt_r->execute([$user_id]);
$total_resources = $stmt_r->fetchColumn();

$stmt_c = $conn->prepare("SELECT COUNT(*) FROM code_snippets WHERE user_id = ?");
$stmt_c->execute([$user_id]);
$total_snippets = $stmt_c->fetchColumn();

// 2. جلب المشاريع
$stmt_proj_list = $conn->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY id DESC LIMIT 5");
$stmt_proj_list->execute([$user_id]);
$projects = $stmt_proj_list->fetchAll(PDO::FETCH_ASSOC);

// 3. جلب المراجع
$stmt_res_list = $conn->prepare("SELECT * FROM study_resources WHERE user_id = ? ORDER BY id DESC LIMIT 5");
$stmt_res_list->execute([$user_id]);
$resources = $stmt_res_list->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تقرير منصة مُلهم - <?php echo htmlspecialchars($username); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="images/logo_full.png">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #0f172a;
            color: #fff;
            margin: 0;
            padding: 30px;
        }
        .report-wrapper {
            max-width: 900px;
            margin: 0 auto;
        }
        .top-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            background: rgba(15, 23, 42, 0.8);
            padding: 15px 20px;
            border-radius: 12px;
            border: 1px solid rgba(56, 189, 248, 0.2);
        }
        .back-link {
            color: #38bdf8;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .print-btn {
            background: rgba(56, 189, 248, 0.2);
            color: #38bdf8;
            border: 1px solid #38bdf8;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }
        .print-btn:hover {
            background: #38bdf8;
            color: #0f172a;
        }
        .card-box {
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(56, 189, 248, 0.2);
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .report-title {
            color: #38bdf8;
            margin: 0 0 5px 0;
            font-size: 20px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }
        .stat-item {
            background: rgba(30, 41, 59, 0.6);
            border: 1px solid rgba(56, 189, 248, 0.2);
            padding: 15px;
            border-radius: 10px;
            text-align: center;
        }
        .stat-item span {
            display: block;color: #94a3b8;
            font-size: 12px;
            margin-bottom: 5px;
        }
        .stat-item strong {
            color: #38bdf8;
            font-size: 24px;
        }
        .section-title {
            color: #38bdf8;
            font-size: 16px;
            margin: 0 0 15px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .custom-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .custom-table th, .custom-table td {
            padding: 12px 15px;
            text-align: right;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 13px;
        }
        .custom-table th {
            background: rgba(56, 189, 248, 0.1);
            color: #38bdf8;
            font-weight: 600;
        }
        .custom-table td {
            color: #cbd5e1;
        }
        .custom-table tr:hover td {
            background: rgba(255, 255, 255, 0.02);
        }
        .empty-row {
            text-align: center;
            color: #64748b;
            padding: 20px !important;
        }

        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; color: #000 !important; padding: 0 !important; }
            .card-box { border: 1px solid #cbd5e1 !important; background: #fff !important; box-shadow: none !important; color: #000 !important; }
            .report-title, .section-title, .stat-item strong { color: #0284c7 !important; }
            .stat-item { background: #f8fafc !important; border-color: #cbd5e1 !important; }
            .stat-item span { color: #64748b !important; }
            .custom-table th { background: #f1f5f9 !important; color: #0f172a !important; }
            .custom-table td { color: #334155 !important; border-color: #e2e8f0 !important; }
        }
    </style>
</head>
<body>

<div class="report-wrapper">
    
    <!-- أزرار التحكم -->
    <div class="no-print top-actions">
        <a href="dashboard.php" class="back-link">
            <i class="fa-solid fa-arrow-right"></i> العودة للوحة التحكم
        </a>
        <button onclick="window.print()" class="print-btn">
            <i class="fa-solid fa-file-pdf"></i> طباعة / حفظ كملف PDF
        </button>
    </div>

    <div class="card-box">
        <!-- ترويسة التقرير -->
        <div class="report-header">
            <div>
                <h1 class="report-title"><i class="fa-solid fa-chart-line"></i> تقرير الإنجاز الأكاديمي والبرمجي</h1>
                <p style="margin: 0; color: #94a3b8; font-size: 13px;">منصة مُلهم - التقرير الشامل للمستخدم: <strong style="color: #fff;"><?php echo htmlspecialchars($username); ?></strong></p>
            </div>
            <div style="text-align: left; color: #94a3b8; font-size: 12px;">
                تاريخ التقرير: <?php echo date('Y-m-d'); ?>
            </div>
        </div>

        <!-- إحصائيات سريعة -->
        <div class="stats-grid">
            <div class="stat-item">
                <span>إجمالي المشاريع</span>
                <strong><?php echo $total_projects; ?></strong>
            </div>
            <div class="stat-item">
                <span>المهام الدراسية</span>
                <strong><?php echo $total_tasks; ?></strong>
            </div>
            <div class="stat-item">
                <span>المراجع والمحاضرات</span>
                <strong><?php echo $total_resources; ?></strong>
            </div>
            <div class="stat-item">
                <span>بنك الأكواد</span>
                <strong><?php echo $total_snippets; ?></strong>
            </div>
        </div>

        <!-- جدول المشاريع -->
        <h3 class="section-title"><i class="fa-solid fa-folder-open"></i> أحدث المشاريع المضافة</h3>
        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>اسم المشروع</th>
                    <th>الوصف / التفاصيل</th>
                </tr></thead>
            <tbody>
                <?php if (count($projects) > 0): foreach ($projects as $index => $p): 
                    $p_name = $p['project_name'] ?? $p['name'] ?? $p['title'] ?? 'مشروع بدون اسم';
                    $p_desc = $p['project_desc'] ?? $p['description'] ?? $p['desc'] ?? 'لا يوجد وصف';
                ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><strong><?php echo htmlspecialchars($p_name); ?></strong></td>
                        <td><?php echo htmlspecialchars($p_desc); ?></td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="3" class="empty-row">لا توجد مشاريع مضافة حتى الآن.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- جدول المراجع -->
        <h3 class="section-title" style="margin-top: 30px;"><i class="fa-solid fa-book"></i> أحدث المراجع والمحاضرات</h3>
        <table class="custom-table">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>عنوان المرجع</th>
                    <th>المادة الدراسية</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($resources) > 0): foreach ($resources as $index => $r): 
                    $r_title = $r['resource_title'] ?? $r['title'] ?? 'مرجع بدون عنوان';
                    $r_course = $r['course_name'] ?? $r['course'] ?? 'عام';
                ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo htmlspecialchars($r_title); ?></td>
                        <td><?php echo htmlspecialchars($r_course); ?></td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="3" class="empty-row">لا توجد مراجع مضافة حتى الآن.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>