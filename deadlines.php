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
$msg_type = "info"; // لتحديد لون رسالة التنبيه (خطأ أو نجاح)

// معالجة إضافة موعد أو امتحان جديد
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_deadline'])) {
    $title = trim($_POST['title']);
    $target_date = $_POST['target_date'];
    $category = trim($_POST['category']);

    if (!empty($title) && !empty($target_date)) {
        // التحقق مما إذا كان التاريخ المدخل قديماً (قبل تاريخ اليوم)
        $today_date = date('Y-m-d');
        if ($target_date < $today_date) {
            $message = "خطأ: لا يمكن اختيار تاريخ سابق لتاريخ اليوم!";
            $msg_type = "error";
        } else {
            $stmt = $conn->prepare("INSERT INTO deadlines (user_id, title, target_date, category) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$user_id, $title, $target_date, $category])) {
                $message = "تم إضافة الموعد بنجاح! 🚀";
                $msg_type = "success";
            } else {
                $message = "حدث خطأ أثناء الحفظ.";
                $msg_type = "error";
            }
        }
    } else {
        $message = "الرجاء إدخال عنوان الموعد والتاريخ على الأقل!";
        $msg_type = "error";
    }
}

// معالجة حذف الموعد
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM deadlines WHERE id = ? AND user_id = ?");
    $stmt->execute([$delete_id, $user_id]);
    header("Location: deadlines.php");
    exit();
}

// جلب المواعيد الخاصة بالمستخدم وترتيبها حسب الأقرب موعداً
$stmt = $conn->prepare("SELECT * FROM deadlines WHERE user_id = ? ORDER BY target_date ASC");
$stmt->execute([$user_id]);
$deadlines = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Deadlines - Molhim Project</title>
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
            <h2 style="margin: 0; color: #38bdf8;"><i class="fa-solid fa-clock-rotate-left"></i> المواعيد والامتحانات والعد التنازلي</h2>
        </div>

        <?php if (!empty($message)) { 
            $bg_color = ($msg_type == 'error') ? 'rgba(244, 63, 94, 0.2)' : 'rgba(56, 189, 248, 0.2)';
            $border_color = ($msg_type == 'error') ? '#f43f5e' : '#38bdf8';
            echo "<p style='background: $bg_color; border: 1px solid $border_color; padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 20px;'>$message</p>"; 
        } ?>

        <!-- نموذج إضافة موعد جديد -->
        <div class="neon-card" style="padding: 25px; width: 100%; box-sizing: border-box; margin-bottom: 30px;">
            <h3 style="color: #38bdf8; margin-top: 0;">إضافة امتحان أو موعد تسليم جديد</h3>
            <form action="deadlines.php" method="POST" autocomplete="off">
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-calendar-days"></i>
                    <input type="text" name="title" placeholder="عنوان الموعد (مثال: امتحان كويز جافا / تسليم مشروع الباك إند)" required style="width: 100%;">
                </div>
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-tag"></i><input type="text" name="category" placeholder="التصنيف (امتحان، مشروع، تسليم...) الصيغة التقنية" required style="width: 100%;">
                </div>
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-clock"></i>
                    <!-- تم إضافة خاصية min لتحديد تاريخ اليوم كحد أدنى بالمتصفح أيضاً -->
                    <input type="date" name="target_date" min="<?php echo date('Y-m-d'); ?>" required style="width: 100%; background: transparent; color: #38bdf8; border: none; outline: none;">
                </div>
                <button type="submit" name="add_deadline" class="neon-btn">حفظ الموعد</button>
            </form>
        </div>

        <!-- قائمة المواعيد والعداد التنازلي -->
        <h3 style="color: #38bdf8; border-bottom: 1px solid rgba(56, 189, 248, 0.3); padding-bottom: 10px; margin-bottom: 20px;">المواعيد القادمة والعداد التنازلي</h3>
        
        <?php if (count($deadlines) > 0): ?>
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <?php foreach ($deadlines as $d): 
                    // حساب الفارق الزمني بالأيام
                    $target = new DateTime($d['target_date']);
                    $today = new DateTime();
                    $interval = $today->diff($target);
                    $days_left = $interval->days;
                    $is_past = $today > $target;

                    if ($is_past) {
                        $badge_text = "انتهى الموعد";
                        $badge_color = "#94a3b8";
                        $badge_bg = "rgba(148, 163, 184, 0.1)";
                    } elseif ($days_left == 0) {
                        $badge_text = "اليوم موعده! ⚠️";
                        $badge_color = "#f43f5e";
                        $badge_bg = "rgba(244, 63, 94, 0.1)";
                    } else {
                        $badge_text = "متبقي " . $days_left . " يوم";
                        $badge_color = "#38bdf8";
                        $badge_bg = "rgba(56, 189, 248, 0.1)";
                    }
                ?>
                    <div class="neon-card" style="padding: 20px; width: 100%; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;">
                        <div style="max-width: 65%;">
                            <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 5px;">
                                <h4 style="margin: 0; color: #fff; font-size: 18px;"><?php echo htmlspecialchars($d['title']); ?></h4>
                                <span style="font-size: 11px; color: #f43f5e; background: rgba(244, 63, 94, 0.1); border: 1px solid rgba(244, 63, 94, 0.3); padding: 2px 8px; border-radius: 4px;"><?php echo htmlspecialchars($d['category']); ?></span>
                            </div>
                            <p style="margin: 0; color: #94a3b8; font-size: 13px;"><i class="fa-regular fa-calendar"></i> التاريخ المستهدف: <?php echo htmlspecialchars($d['target_date']); ?></p>
                        </div>
                        <div style="display: flex; gap: 15px; align-items: center;">
                            <!-- شارة العد التنازلي -->
                            <span style="font-size: 13px; font-weight: bold; color: <?php echo $badge_color; ?>; background: <?php echo $badge_bg; ?>; border: 1px solid <?php echo $badge_color; ?>; padding: 6px 12px; border-radius: 6px; white-space: nowrap;">
                                <?php echo $badge_text; ?>
                            </span>
                            <!-- زر الحذف -->
                            <a href="deadlines.php?delete_id=<?php echo $d['id']; ?>" onclick="return confirm('هل أنت متأكد من حذف هذا الموعد؟');" style="background: rgba(244, 63, 94, 0.2); color: #f43f5e; border: 1px solid #f43f5e; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; white-space: nowrap;">
                                <i class="fa-solid fa-trash"></i> حذف
                            </a></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="color: #94a3b8; text-align: center; margin-top: 30px;">لا توجد مواعيد مضافة بعد. أضف أول امتحان أو موعد تسليم بالأعلى!</p>
        <?php endif; ?>

    </div>

</body>
</html> 