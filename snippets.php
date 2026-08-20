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

// معالجة إضافة كود جديد
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_snippet'])) {
    $snippet_title = trim($_POST['snippet_title']);
    $programming_language = trim($_POST['programming_language']);
    $code_content = trim($_POST['code_content']);
    $snippet_desc = trim($_POST['snippet_desc']);

    if (!empty($snippet_title) && !empty($code_content)) {
        $stmt = $conn->prepare("INSERT INTO code_snippets (user_id, snippet_title, programming_language, code_content, snippet_desc) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$user_id, $snippet_title, $programming_language, $code_content, $snippet_desc])) {
            $message = "تم حفظ الكود في البنك بنجاح! 🚀";
        } else {
            $message = "حدث خطأ أثناء حفظ الكود.";
        }
    } else {
        $message = "الرجاء إدخال عنوان الكود ومحتواه على الأقل!";
    }
}

// معالجة حذف الكود
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM code_snippets WHERE id = ? AND user_id = ?");
    $stmt->execute([$delete_id, $user_id]);
    header("Location: snippets.php");
    exit();
}

// جلب الأكواد الخاصة بالمستخدم
$stmt = $conn->prepare("SELECT * FROM code_snippets WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$snippets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Code Bank - Molhim Project</title>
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
            <h2 style="margin: 0; color: #38bdf8;"><i class="fa-solid fa-code"></i> بنك الأكواد والمكتبة البرمجية</h2>
        </div>

        <?php if (!empty($message)) { echo "<p style='background: rgba(56, 189, 248, 0.2); border: 1px solid #38bdf8; padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 20px;'>$message</p>"; } ?>

        <!-- نموذج إضافة كود جديد -->
        <div class="neon-card" style="padding: 25px; width: 100%; box-sizing: border-box; margin-bottom: 30px;">
            <h3 style="color: #38bdf8; margin-top: 0;">إضافة مقتطف كود جديد (Snippet)</h3>
            <form action="snippets.php" method="POST" autocomplete="off">
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-file-code"></i>
                    <input type="text" name="snippet_title" placeholder="عنوان الكود (مثال: اتصال قاعدة البيانات PDO)" required style="width: 100%;">
                </div>
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-laptop-code"></i>
                    <input type="text" name="programming_language" placeholder="لغة البرمجة (Python, Java, PHP, SQL...)" required style="width: 100%;">
                </div>
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-pen"></i>
                    <input type="text" name="snippet_desc" placeholder="وصف مبسط لما يفعله الكود..." style="width: 100%;">
                </div>
                <!-- مربع النص الخاص بالكود البرمجى -->
                <div style="margin-bottom: 20px;"><label style="display: block; color: #38bdf8; margin-bottom: 8px; font-size: 14px;"><i class="fa-solid fa-terminal"></i> الصق الكود البرمجي هنا:</label>
                    <textarea name="code_content" rows="6" placeholder="اكتب أو الصق الكود البرمجي هنا..." required style="width: 100%; background: rgba(15, 23, 42, 0.8); border: 1px solid rgba(56, 189, 248, 0.4); color: #38bdf8; padding: 12px; border-radius: 8px; font-family: monospace; font-size: 14px; box-sizing: border-box; resize: vertical;"></textarea>
                </div>
                <button type="submit" name="add_snippet" class="neon-btn">حفظ الكود في البنك</button>
            </form>
        </div>

        <!-- قائمة الأكواد المحفوظة -->
        <h3 style="color: #38bdf8; border-bottom: 1px solid rgba(56, 189, 248, 0.3); padding-bottom: 10px; margin-bottom: 20px;">المكتبة البرمجية المحفوظة</h3>
        
        <?php if (count($snippets) > 0): ?>
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <?php foreach ($snippets as $snp): ?>
                    <div class="neon-card" style="padding: 20px; width: 100%; box-sizing: border-box;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <div style="display: flex; gap: 10px; align-items: center;">
                                <h4 style="margin: 0; color: #fff; font-size: 18px;"><?php echo htmlspecialchars($snp['snippet_title']); ?></h4>
                                <span style="font-size: 11px; color: #38bdf8; background: rgba(56, 189, 248, 0.1); border: 1px solid rgba(56, 189, 248, 0.3); padding: 2px 8px; border-radius: 4px;"><?php echo htmlspecialchars($snp['programming_language']); ?></span>
                            </div>
                            <!-- زر الحذف -->
                            <a href="snippets.php?delete_id=<?php echo $snp['id']; ?>" onclick="return confirm('هل أنت متأكد من حذف هذا الكود؟');" style="background: rgba(244, 63, 94, 0.2); color: #f43f5e; border: 1px solid #f43f5e; padding: 5px 10px; border-radius: 6px; text-decoration: none; font-size: 12px; white-space: nowrap;">
                                <i class="fa-solid fa-trash"></i> حذف
                            </a>
                        </div>
                        <?php if(!empty($snp['snippet_desc'])): ?>
                            <p style="margin: 0 0 12px 0; color: #94a3b8; font-size: 13px;"><?php echo htmlspecialchars($snp['snippet_desc']); ?></p>
                        <?php endif; ?>
                        <!-- عرض الكود البرمجى داخل صندوق مخصص -->
                        <pre style="background: #090d16; border: 1px solid rgba(56, 189, 248, 0.2); padding: 15px; border-radius: 8px; overflow-x: auto; margin: 0; color: #38bdf8; font-family: monospace; font-size: 13px; direction: ltr; text-align: left;"><code><?php echo htmlspecialchars($snp['code_content']); ?></code></pre>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="color: #94a3b8; text-align: center; margin-top: 30px;">لا توجد أكواد محفوظة بعد. ابدأ بإضافة مقتطفك البرمجي الأول بالأعلى!</p>
        <?php endif; ?>

    </div>

</body>
</html>