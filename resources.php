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

// معالجة رفع الملف و حفظ المرجع
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_resource'])) {
    $resource_title = trim($_POST['resource_title']);
    $course_name = trim($_POST['course_name']);
    $resource_desc = trim($_POST['resource_desc']);

    // التأكد من رفع ملف حقيقي
    if (!empty($resource_title) && !empty($course_name) && isset($_FILES['file_upload']) && $_FILES['file_upload']['error'] == 0) {
        $file_tmp = $_FILES['file_upload']['tmp_name'];
        $file_name = time() . '_' . basename($_FILES['file_upload']['name']); // اسم فريد لمنع تكرار الأسماء
        $upload_dir = 'uploads/';

        // التأكد من وجود مجلد uploads
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $target_file = $upload_dir . $file_name;

        // نقل الملف إلى مجلد السيرفر
        if (move_uploaded_file($file_tmp, $target_file)) {
            $stmt = $conn->prepare("INSERT INTO study_resources (user_id, resource_title, course_name, file_path, resource_desc) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$user_id, $resource_title, $course_name, $target_file, $resource_desc])) {
                $message = "تم رفع الملف وحفظ المرجع بنجاح! 🚀";
            } else {
                $message = "حدث خطأ أثناء حفظ البيانات في قاعدة البيانات.";
            }
        } else {
            $message = "فشل في رفع الملف على السيرفر.";
        }
    } else {
        $message = "الرجاء إدخال عنوان المرجع، اسم المادة، واختيار ملف للرفع!";
    }
}

// معالجة حذف المرجع والملف من السيرفر
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    
    // جلب مسار الملف لحذفه من السيرفر أيضاً
    $stmt_file = $conn->prepare("SELECT file_path FROM study_resources WHERE id = ? AND user_id = ?");
    $stmt_file->execute([$delete_id, $user_id]);
    $res_data = $stmt_file->fetch(PDO::FETCH_ASSOC);

    if ($res_data && file_exists($res_data['file_path'])) {
        unlink($res_data['file_path']); // حذف الملف من المجلد
    }

    $stmt = $conn->prepare("DELETE FROM study_resources WHERE id = ? AND user_id = ?");
    $stmt->execute([$delete_id, $user_id]);
    header("Location: resources.php");
    exit();
}

// جلب المراجع الخاصة بالمستخدم
$stmt = $conn->prepare("SELECT * FROM study_resources WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$resources = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Study Resources - Molhim Project</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="icon" type="image/png" href="images/logo_full.png">
</head>
<body style="overflow-y: auto !important;">

    <div style="max-width: 900px; margin: 40px auto; padding: 20px 20px 100px 20px; color: #fff; font-family: 'Segoe UI', Tahoma, sans-serif;">
        
        <!-- شريط التنقل العلوي -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <a href="dashboard.php" style="color: #38bdf8; text-decoration: none; font-weight: bold;">
                <i class="fa-solid fa-arrow-left"></i> العودة للوحة التحكم
            </a>
            <h2 style="margin: 0; color: #38bdf8;"><i class="fa-solid fa-folder-open"></i> مكتبة المراجع والمحاضرات الجامعية</h2>
        </div>

        <?php if (!empty($message)) { echo "<p style='background: rgba(56, 189, 248, 0.2); border: 1px solid #38bdf8; padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 20px;'>$message</p>"; } ?>

        <!-- نموذج رفع ملف جديد -->
        <div class="neon-card" style="padding: 25px; width: 100%; box-sizing: border-box; margin-bottom: 30px;">
            <h3 style="color: #38bdf8; margin-top: 0;">رفع ملف أو محاضرة جديدة (PDF, صور, فيديوهات)</h3><form action="resources.php" method="POST" enctype="multipart/form-data" autocomplete="off">
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-book-bookmark"></i>
                    <input type="text" name="resource_title" placeholder="عنوان المرجع أو المحاضرة..." required style="width: 100%;">
                </div>
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-graduation-cap"></i>
                    <input type="text" name="course_name" placeholder="اسم المادة الدراسية (مثال: Java Advanced, Databases)" required style="width: 100%;">
                </div>
                
                <!-- زر اختيار وتصفح الملفات من الجهاز -->
                <div style="margin-bottom: 20px; background: rgba(15, 23, 42, 0.8); border: 1px dashed rgba(56, 189, 248, 0.5); padding: 15px; border-radius: 8px; text-align: center;">
                    <label style="color: #38bdf8; cursor: pointer; display: block; font-size: 14px;">
                        <i class="fa-solid fa-cloud-arrow-up" style="font-size: 24px; display: block; margin-bottom: 8px;"></i>
                        اضغط لاختيار ملف من جهازك (PDF, صور، فيديوهات...)
                        <input type="file" name="file_upload" required style="display: none;" onchange="document.getElementById('file-name-display').innerText = 'الملف المختار: ' + this.files[0].name">
                    </label>
                    <p id="file-name-display" style="color: #10b981; font-size: 12px; margin-top: 8px;"></p>
                </div>

                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-pen"></i>
                    <input type="text" name="resource_desc" placeholder="وصف مبسط للملف (اختياري)..." style="width: 100%;">
                </div>
                <button type="submit" name="add_resource" class="neon-btn">رفع وحفظ في المكتبة</button>
            </form>
        </div>

        <!-- قائمة الملفات والمراجع المحفوظة -->
        <h3 style="color: #38bdf8; border-bottom: 1px solid rgba(56, 189, 248, 0.3); padding-bottom: 10px; margin-bottom: 20px;">المراجع والملفات المرفوعة</h3>
        
        <?php if (count($resources) > 0): ?>
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <?php foreach ($resources as $res): ?>
                    <div class="neon-card" style="padding: 20px; width: 100%; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;">
                        <div style="max-width: 60%;">
                            <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 5px;">
                                <h4 style="margin: 0; color: #fff; font-size: 18px;"><?php echo htmlspecialchars($res['resource_title']); ?></h4>
                                <span style="font-size: 11px; color: #38bdf8; background: rgba(56, 189, 248, 0.1); border: 1px solid rgba(56, 189, 248, 0.3); padding: 2px 8px; border-radius: 4px;"><?php echo htmlspecialchars($res['course_name']); ?></span>
                            </div>
                            <?php if(!empty($res['resource_desc'])): ?>
                                <p style="margin: 0 0 8px 0; color: #94a3b8; font-size: 13px;"><?php echo htmlspecialchars($res['resource_desc']); ?></p>
                            <?php endif; ?>
                        </div>
                        
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <!-- زر المعاينة أو التحميل المباشر -->
                            <a href="<?php echo htmlspecialchars($res['file_path']); ?>" target="_blank" style="background: rgba(16, 185, 129, 0.2); color: #10b981; border: 1px solid #10b981; padding: 6px 14px; border-radius: 6px; text-decoration: none; font-size: 12px; white-space: nowrap;">
                                <i class="fa-solid fa-download"></i> تحميل / فتح</a>
                            <!-- زر الحذف -->
                            <a href="resources.php?delete_id=<?php echo $res['id']; ?>" onclick="return confirm('هل أنت متأكد من حذف هذا الملف نهائياً؟');" style="background: rgba(244, 63, 94, 0.2); color: #f43f5e; border: 1px solid #f43f5e; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; white-space: nowrap;">
                                <i class="fa-solid fa-trash"></i> حذف
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="color: #94a3b8; text-align: center; margin-top: 30px;">لا توجد ملفات مرفوعة بعد. ابدأ برفع أول ملف أو محاضرة بالأعلى!</p>
        <?php endif; ?>

    </div>

</body>
</html>