<?php
session_start();
require_once 'db.php';

// التحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// معالجة إضافة خطأ وحله جديد
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_log'])) {
    $error_title = trim($_POST['error_title']);
    $error_desc = trim($_POST['error_desc']);
    $solution = trim($_POST['solution']);
    $technology = trim($_POST['technology']);

    if (!empty($error_title) && !empty($solution)) {
        $stmt = $conn->prepare("INSERT INTO troubleshooting_log (user_id, error_title, error_description, solution, technology) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$user_id, $error_title, $error_desc, $solution, $technology])) {
            $message = "تم تسجيل الخطأ وحله بنجاح! 🚀";
        } else {
            $message = "حدث خطأ أثناء الحفظ.";
        }
    } else {
        $message = "الرجاء إدخال عنوان الخطأ والحل على الأقل!";
    }
}

// معالجة حذف السجل
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM troubleshooting_log WHERE id = ? AND user_id = ?");
    $stmt->execute([$delete_id, $user_id]);
    header("Location: troubleshooting.php");
    exit();
}

// جلب السجلات الخاصة بالمستخدم
$stmt = $conn->prepare("SELECT * FROM troubleshooting_log WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Troubleshooting Log - Molhim Project</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="icon" type="image/png" href="images/logo_full.png">
</head>
<body style="overflow-y: auto !important;">

    <div style="max-width: 850px; margin: 40px auto; padding: 20px 20px 100px 20px; color: #fff; font-family: 'Segoe UI', Tahoma, sans-serif;">
        
        <!-- شريط التنقل العلوي -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <a href="dashboard.php" style="color: #38bdf8; text-decoration: none; font-weight: bold;">
                <i class="fa-solid fa-arrow-left"></i> العودة للوحة التحكم
            </a>
            <h2 style="margin: 0; color: #38bdf8;"><i class="fa-solid fa-bug-slash"></i> سجل الأخطاء والحلول البرمجية</h2>
        </div>

        <?php if (!empty($message)) { echo "<p style='background: rgba(56, 189, 248, 0.2); border: 1px solid #38bdf8; padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 20px;'>$message</p>"; } ?>

        <!-- نموذج إضافة خطأ جديد -->
        <div class="neon-card" style="padding: 25px; width: 100%; box-sizing: border-box; margin-bottom: 30px;">
            <h3 style="color: #38bdf8; margin-top: 0;">توثيق خطأ برمجى جديد وحله</h3>
            <form action="troubleshooting.php" method="POST" autocomplete="off">
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <input type="text" name="error_title" placeholder="عنوان الخطأ باختصار (مثال: Column not found in SQL)" required style="width: 100%;">
                </div>
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid lang-icon fa-code"></i>
                    <input type="text" name="technology" placeholder="التقنية المستخدمة (مثال: PHP, SQL, Java, Python)" style="width: 100%;">
                </div>
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-pen"></i>
                    <input type="text" name="error_desc" placeholder="وصف المشكلة وأين ظهرت..." style="width: 100%;">
                </div>
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-check-to-slot" style="color: #10b981;"></i><input type="text" name="solution" placeholder="كيف قمت بحل المشكلة؟ (الحل البرمجي)..." required style="width: 100%;">
                </div>
                <button type="submit" name="add_log" class="neon-btn">حفظ السجل</button>
            </form>
        </div>

        <!-- قائمة الأخطاء والحلول -->
        <h3 style="color: #38bdf8; border-bottom: 1px solid rgba(56, 189, 248, 0.3); padding-bottom: 10px; margin-bottom: 20px;">سجل الحلول المسجلة</h3>
        
        <?php if (count($logs) > 0): ?>
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <?php foreach ($logs as $log): ?>
                    <div class="neon-card" style="padding: 20px; width: 100%; box-sizing: border-box; display: flex; justify-content: space-between; align-items: flex-start;">
                        <div style="max-width: 80%;">
                            <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 8px;">
                                <h4 style="margin: 0; color: #fff; font-size: 18px; word-break: break-word;"><?php echo htmlspecialchars($log['error_title']); ?></h4>
                                <?php if(!empty($log['technology'])): ?>
                                    <span style="font-size: 11px; color: #f43f5e; background: rgba(244, 63, 94, 0.1); border: 1px solid rgba(244, 63, 94, 0.3); padding: 2px 8px; border-radius: 4px;"><?php echo htmlspecialchars($log['technology']); ?></span>
                                <?php endif; ?>
                            </div>
                            <?php if(!empty($log['error_description'])): ?>
                                <p style="margin: 0 0 8px 0; color: #94a3b8; font-size: 13px; word-break: break-word;"><strong>الوصف:</strong> <?php echo htmlspecialchars($log['error_description']); ?></p>
                            <?php endif; ?>
                            <p style="margin: 0; color: #10b981; font-size: 14px; word-break: break-word;"><strong>الحل:</strong> <?php echo htmlspecialchars($log['solution']); ?></p>
                        </div>
                        <div>
                            <!-- زر الحذف -->
                            <a href="troubleshooting.php?delete_id=<?php echo $log['id']; ?>" onclick="return confirm('هل أنت متأكد من حذف هذا السجل؟');" style="background: rgba(244, 63, 94, 0.2); color: #f43f5e; border: 1px solid #f43f5e; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; white-space: nowrap;">
                                <i class="fa-solid fa-trash"></i> حذف
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="color: #94a3b8; text-align: center; margin-top: 30px;">لا توجد أخطاء مسجلة بعد. ابدأ بتوثيق أول مشكلة وحلها بالأعلى!</p>
        <?php endif; ?>

    </div>

</body>
</html>