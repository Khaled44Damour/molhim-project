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

// معالجة إضافة مشروع جديد عند إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_project'])) {
    $project_name = trim($_POST['project_name']);
    $project_desc = trim($_POST['project_description']);

    if (!empty($project_name)) {
        $stmt = $conn->prepare("INSERT INTO projects (user_id, title, description, status) VALUES (?, ?, ?, 'نشط')");
        if ($stmt->execute([$user_id, $project_name, $project_desc])) {
            $message = "تم إضافة المشروع بنجاح! 🚀";
        } else {
            $message = "حدث خطأ أثناء إضافة المشروع.";
        }
    } else {
        $message = "الرجاء إدخال اسم المشروع على الأقل!";
    }
}

// معالجة تبديل حالة المشروع بين نشط وغير نشط
if (isset($_GET['toggle_id'])) {
    $toggle_id = $_GET['toggle_id'];
    
    // جلب الحالة الحالية مباشرة من قاعدة البيانات لضمان دقتها
    $stmt_check = $conn->prepare("SELECT status FROM projects WHERE id = ? AND user_id = ?");
    $stmt_check->execute([$toggle_id, $user_id]);
    $current_row = $stmt_check->fetch(PDO::FETCH_ASSOC);
    
    $current_status = $current_row['status'] ?? 'نشط';
    $new_status = ($current_status == 'نشط') ? 'غير نشط' : 'نشط';

    // تحديث الحالة الجديدة في قاعدة البيانات
    $stmt_update = $conn->prepare("UPDATE projects SET status = ? WHERE id = ? AND user_id = ?");
    $stmt_update->execute([$new_status, $toggle_id, $user_id]);
    
    header("Location: projects.php");
    exit();
}

// معالجة حذف المشروع
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM projects WHERE id = ? AND user_id = ?");
    $stmt->execute([$delete_id, $user_id]);
    header("Location: projects.php");
    exit();
}

// جلب مشاريع المستخدم الحالية من قاعدة البيانات
$stmt = $conn->prepare("SELECT * FROM projects WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Projects - Molhim Project</title>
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
            <h2 style="margin: 0; color: #38bdf8;"><i class="fa-solid fa-folder-open"></i> إدارة المشاريع</h2>
        </div>

        <?php if (!empty($message)) { echo "<p style='background: rgba(56, 189, 248, 0.2); border: 1px solid #38bdf8; padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 20px;'>$message</p>"; } ?>

        <!-- نموذج إضافة مشروع جديد -->
        <div class="neon-card" style="padding: 25px; width: 100%; box-sizing: border-box; margin-bottom: 30px;">
            <h3 style="color: #38bdf8; margin-top: 0;">إضافة مشروع برمجي جديد</h3>
            <form action="projects.php" method="POST" autocomplete="off">
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-laptop-code"></i>
                    <input type="text" name="project_name" placeholder="اسم المشروع (مثال: منصة مُلهم)" required style="width: 100%;">
                </div>
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-pen"></i><input type="text" name="project_description" placeholder="وصف مختصر عن المشروع..." style="width: 100%;">
                </div>
                <button type="submit" name="add_project" class="neon-btn">حفظ المشروع</button>
            </form>
        </div>

        <!-- قائمة المشاريع الحالية -->
        <h3 style="color: #38bdf8; border-bottom: 1px solid rgba(56, 189, 248, 0.3); padding-bottom: 10px; margin-bottom: 20px;">قائمة مشاريعك</h3>
        
        <?php if (count($projects) > 0): ?>
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <?php foreach ($projects as $proj): 
                    $status = (!empty($proj['status'])) ? $proj['status'] : 'نشط';
                    $status_color = ($status == 'نشط') ? '#38bdf8' : '#94a3b8';
                    $status_bg = ($status == 'نشط') ? 'rgba(56, 189, 248, 0.1)' : 'rgba(148, 163, 184, 0.1)';
                ?>
                    <div class="neon-card" style="padding: 20px; width: 100%; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;">
                        <div style="max-width: 60%;">
                            <h4 style="margin: 0 0 8px 0; color: #fff; font-size: 18px; word-break: break-word;"><?php echo htmlspecialchars($proj['title']); ?></h4>
                            <p style="margin: 0; color: #94a3b8; font-size: 14px; word-break: break-word;"><?php echo !empty($proj['description']) ? htmlspecialchars($proj['description']) : 'لا يوجد وصف للمشروع'; ?></p>
                        </div>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <!-- زر تغيير الحالة -->
                            <a href="projects.php?toggle_id=<?php echo $proj['id']; ?>" style="font-size: 12px; color: <?php echo $status_color; ?>; background: <?php echo $status_bg; ?>; border: 1px solid <?php echo $status_color; ?>; padding: 6px 12px; border-radius: 6px; text-decoration: none; white-space: nowrap;">
                                <i class="fa-solid fa-circle-dot"></i> <?php echo $status; ?>
                            </a>
                            <!-- زر الحذف -->
                            <a href="projects.php?delete_id=<?php echo $proj['id']; ?>" onclick="return confirm('هل أنت متأكد من حذف هذا المشروع؟');" style="background: rgba(244, 63, 94, 0.2); color: #f43f5e; border: 1px solid #f43f5e; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; white-space: nowrap;">
                                <i class="fa-solid fa-trash"></i> حذف
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="color: #94a3b8; text-align: center; margin-top: 30px;">لم تقم بإضافة أي مشروع بعد. ابدأ بإضافة مشروعك الأول بالأعلى!</p>
        <?php endif; ?>

    </div>

</body>
</html>