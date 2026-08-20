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

// معالجة إضافة مهمة جديدة
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_task'])) {
    $task_title = trim($_POST['task_title']);
    $task_desc = trim($_POST['task_desc']);

    if (!empty($task_title)) {
        $stmt = $conn->prepare("INSERT INTO tasks (user_id, task_title, task_desc, status) VALUES (?, ?, ?, 'قيد التنفيذ')");
        if ($stmt->execute([$user_id, $task_title, $task_desc])) {
            $message = "تم إضافة المهمة بنجاح! 🚀";
        } else {
            $message = "حدث خطأ أثناء إضافة المهمة.";
        }
    } else {
        $message = "الرجاء إدخال عنوان المهمة على الأقل!";
    }
}

// معالجة تبديل حالة المهمة (قيد التنفيذ / مكتملة)
if (isset($_GET['toggle_id'])) {
    $toggle_id = $_GET['toggle_id'];
    $stmt_check = $conn->prepare("SELECT status FROM tasks WHERE id = ? AND user_id = ?");
    $stmt_check->execute([$toggle_id, $user_id]);
    $current_row = $stmt_check->fetch(PDO::FETCH_ASSOC);
    
    $current_status = $current_row['status'] ?? 'قيد التنفيذ';
    $new_status = ($current_status == 'قيد التنفيذ') ? 'مكتملة' : 'قيد التنفيذ';

    $stmt_update = $conn->prepare("UPDATE tasks SET status = ? WHERE id = ? AND user_id = ?");
    $stmt_update->execute([$new_status, $toggle_id, $user_id]);
    
    header("Location: tasks.php");
    exit();
}

// معالجة حذف المهمة
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->execute([$delete_id, $user_id]);
    header("Location: tasks.php");
    exit();
}

// جلب المهام الحالية للمستخدم
$stmt = $conn->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tasks - Molhim Project</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="icon" type="image/png" href="images/logo_full.png">
</head>
<body style="overflow-y: auto !important;">

    <div style="max-width: 800px; margin: 40px auto; padding: 20px 20px 100px 20px; color: #fff; font-family: 'Segoe UI', Tahoma, sans-serif;">
        
        <!-- شريط التنقل العلوي -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <a href="dashboard.php" style="color: #38bdf8; text-decoration: none; font-weight: bold;">
                <i class="fa-solid fa-arrow-left"></i> العودة للوحة التحكم
            </a>
            <h2 style="margin: 0; color: #38bdf8;"><i class="fa-solid fa-list-check"></i> مهامي الدراسية والبرمجية</h2>
        </div>

        <?php if (!empty($message)) { echo "<p style='background: rgba(56, 189, 248, 0.2); border: 1px solid #38bdf8; padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 20px;'>$message</p>"; } ?>

        <!-- نموذج إضافة مهمة جديدة -->
        <div class="neon-card" style="padding: 25px; width: 100%; box-sizing: border-box; margin-bottom: 30px;">
            <h3 style="color: #38bdf8; margin-top: 0;">إضافة مهمة جديدة</h3>
            <form action="tasks.php" method="POST" autocomplete="off">
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-list-check"></i>
                    <input type="text" name="task_title" placeholder="عنوان المهمة (مثال: دراسة أقسام الباك إند / كويزات الجافا)" required style="width: 100%;">
                </div>
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-pen"></i>
                    <input type="text" name="task_desc" placeholder="تفاصيل إضافية عن المهمة..." style="width: 100%;">
                </div><button type="submit" name="add_task" class="neon-btn">حفظ المهمة</button>
            </form>
        </div>

        <!-- قائمة المهام الحالية -->
        <h3 style="color: #38bdf8; border-bottom: 1px solid rgba(56, 189, 248, 0.3); padding-bottom: 10px; margin-bottom: 20px;">قائمة المهام</h3>
        
        <?php if (count($tasks) > 0): ?>
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <?php foreach ($tasks as $tsk): 
                    $status = (!empty($tsk['status'])) ? $tsk['status'] : 'قيد التنفيذ';
                    $status_color = ($status == 'مكتملة') ? '#10b981' : '#38bdf8';
                    $status_bg = ($status == 'مكتملة') ? 'rgba(16, 185, 129, 0.1)' : 'rgba(56, 189, 248, 0.1)';
                ?>
                    <div class="neon-card" style="padding: 20px; width: 100%; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;">
                        <div style="max-width: 60%;">
                            <h4 style="margin: 0 0 8px 0; color: #fff; font-size: 18px; word-break: break-word;"><?php echo htmlspecialchars($tsk['task_title']); ?></h4>
                            <p style="margin: 0; color: #94a3b8; font-size: 14px; word-break: break-word;"><?php echo !empty($tsk['task_desc']) ? htmlspecialchars($tsk['task_desc']) : 'لا توجد تفاصيل إضافية'; ?></p>
                        </div>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <!-- زر تغيير حالة المهمة -->
                            <a href="tasks.php?toggle_id=<?php echo $tsk['id']; ?>" style="font-size: 12px; color: <?php echo $status_color; ?>; background: <?php echo $status_bg; ?>; border: 1px solid <?php echo $status_color; ?>; padding: 6px 12px; border-radius: 6px; text-decoration: none; white-space: nowrap;">
                                <i class="fa-solid fa-circle-check"></i> <?php echo $status; ?>
                            </a>
                            <!-- زر الحذف -->
                            <a href="tasks.php?delete_id=<?php echo $tsk['id']; ?>" onclick="return confirm('هل أنت متأكد من حذف هذه المهمة؟');" style="background: rgba(244, 63, 94, 0.2); color: #f43f5e; border: 1px solid #f43f5e; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; white-space: nowrap;">
                                <i class="fa-solid fa-trash"></i> حذف
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="color: #94a3b8; text-align: center; margin-top: 30px;">لم تقم بإضافة أي مهمة بعد. ابدأ بتنظيم مهامك الدراسية بالأعلى!</p>
        <?php endif; ?>

    </div>

</body>
</html>