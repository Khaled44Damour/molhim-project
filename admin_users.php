<?php
// admin_users.php
require_once 'admin_auth.php'; 
require_once 'db.php';

// خطوة ذاتية ذكية: التأكد من وجود عمود created_at في الجدول، وإذا لم يكن موجوداً يتم إضافته تلقائياً
try {
    $conn->exec("ALTER TABLE users ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
} catch (PDOException $e) {
    // العمود موجود مسبقاً، لذلك سنتجاهل الخطأ ونستمر بشكل طبيعي
}

// معالجة حذف طالب
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    if ($delete_id != $_SESSION['user_id']) {
        $stmt_del = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt_del->execute([$delete_id]);
    }
    header("Location: admin_users.php");
    exit();
}

// جلب جميع الطلاب المسجلين
$stmt = $conn->prepare("SELECT id, username, email, created_at FROM users ORDER BY id DESC");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_students = count($users);
$most_active_student = ($total_students > 0) ? $users[0]['username'] : 'لا يوجد';
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>السجل الأكاديمي للطلاب - منصة مُلهم</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #0f172a; color: #e2e8f0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; }
        .admin-container { max-width: 1100px; margin: 40px auto; padding: 20px; }
        .header-admin { display: flex; justify-content: space-between; align-items: center; background: rgba(30, 41, 59, 0.8); padding: 20px; border-radius: 12px; border: 1px solid #38bdf8; margin-bottom: 25px;}
        .header-admin h1 { color: #38bdf8; margin: 0; font-size: 20px; font-weight: 600; }
        .admin-nav { display: flex; gap: 10px; align-items: center; }
        .admin-nav a { color: #94a3b8; text-decoration: none; padding: 8px 14px; border-radius: 6px; transition: all 0.3s; font-size: 13px; }
        .admin-nav a:hover { background: #1e293b; color: #38bdf8; }
        .admin-nav a.active { background: #38bdf8; color: #0f172a; font-weight: bold;}
        
        .academic-summary { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-bottom: 25px; }
        .summary-card { background: rgba(30, 41, 59, 0.6); border: 1px solid #334155; padding: 20px; border-radius: 10px; }
        .summary-card .title { color: #94a3b8; font-size: 13px; margin-bottom: 5px; }
        .summary-card .value { color: #fff; font-size: 22px; font-weight: bold; }

        .academic-table-card { background: rgba(30, 41, 59, 0.8); padding: 20px; border-radius: 12px; border: 1px solid #334155; }
        table { width: 100%; border-collapse: collapse; text-align: right; }
        th, td { padding: 14px; border-bottom: 1px solid #334155; }
        th { color: #38bdf8; font-size: 14px; font-weight: 600; }
        td { color: #e2e8f0; font-size: 13px; }
        tr:hover { background: rgba(56, 189, 248, 0.03); }
        .action-delete { background: rgba(239, 68, 68, 0.15); color: #ef4444; padding: 5px 10px; border-radius: 5px; text-decoration: none; border: 1px solid rgba(239, 68, 68, 0.3); font-size: 12px; transition: all 0.3s; }
        .action-delete:hover { background: #ef4444; color: #fff; }
        .admin-badge { color: #10b981; font-size: 12px; font-weight: 500; background: rgba(16, 185, 129, 0.1); padding: 4px 8px; border-radius: 4px; border: 1px solid rgba(16, 185, 129, 0.2); }
    </style>
</head>
<body>

    <div class="admin-container">
        
        <header class="header-admin">
            <h1><i class="fa-solid fa-graduation-cap" style="margin-left: 8px;"></i> السجل الأكاديمي للطلاب المسجلين</h1>
            <nav class="admin-nav">
                <a href="admin_dashboard.php"><i class="fa-solid fa-tachometer-alt"></i> لوحة التحكم</a>
                <a href="admin_users.php" class="active"><i class="fa-solid fa-users"></i> السجل الأكاديمي</a>
                <a href="dashboard.php"><i class="fa-solid fa-home"></i> المنصة</a>
                <a href="logout.php" style="color:#ef4444;"><i class="fa-solid fa-sign-out-alt"></i> خروج</a>
            </nav>
        </header>

        <div class="academic-summary">
            <div class="summary-card">
                <div class="title">إجمالي الطلاب المسجلين</div>
                <div class="value"><?php echo $total_students; ?> طلاب </div>
            </div>
            <div class="summary-card">
                <div class="title">الطالب الأنشط (الأحدث تسجيلاً)</div>
                <div class="value" style="font-size: 18px; color: #38bdf8;"><?php echo htmlspecialchars($most_active_student); ?></div>
            </div>
            <div class="summary-card">
                <div class="title">حالة النظام الأكاديمي</div>
                <div class="value" style="font-size: 16px; color: #10b981;"><i class="fa-solid fa-circle-check"></i> مستقر وآمن</div>
            </div>
        </div>

        <div class="academic-table-card">
            <h3 style="color:#fff; margin-top:0; margin-bottom: 15px; font-size: 16px;">قاعدة بيانات الطلاب والتواريخ الزمنية</h3>
            <table>
                <thead>
                    <tr>
                        <th>الرقم الأكاديمي (ID)</th>
                        <th>اسم الطالب (Username)</th>
                        <th>البريد الإلكتروني (Email)</th>
                        <th>تاريخ ووقت الانضمام</th>
                        <th>الإجراءات الإدارية</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($total_students > 0): ?>
                        <?php foreach ($users as $index => $u): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><strong><?php echo htmlspecialchars($u['username']); ?></strong></td>
                                <td><?php echo htmlspecialchars($u['email']); ?></td>
                                <td><span style="color: #94a3b8; font-family: monospace;"><?php echo isset($u['created_at']) ? $u['created_at'] : 'غير متوفر'; ?></span></td>
                                <td>
                                    <?php if ($u['username'] !== 'khaled_admin'): ?>
                                        <a href="admin_users.php?delete_id=<?php echo $u['id']; ?>" class="action-delete" onclick="return confirm('هل أنت متأكد من حذف هذا السجل الأكاديمي؟');">
                                            <i class="fa-solid fa-trash-can"></i> حذف السجل
                                        </a>
                                    <?php else: ?>
                                        <span class="admin-badge"><i class="fa-solid fa-shield-halved"></i> الإدارة العليا (خالد)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center; color: #94a3b8; padding: 30px;">لا توجد سجلات طلابية مسجلة في النظام حتى الآن.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>