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

// معالجة إضافة مصطلح أو كلمة جديدة
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_word'])) {
    $word_or_term = trim($_POST['word_or_term']);
    $meaning_arabic = trim($_POST['meaning_arabic']);
    $example_sentence = trim($_POST['example_sentence']);

    if (!empty($word_or_term) && !empty($meaning_arabic)) {
        $stmt = $conn->prepare("INSERT INTO english_tracker (user_id, word_or_term, meaning_arabic, example_sentence, status) VALUES (?, ?, ?, ?, 'قيد التعلم')");
        if ($stmt->execute([$user_id, $word_or_term, $meaning_arabic, $example_sentence])) {
            $message = "تم إضافة المصطلح بنجاح! 🚀";
        } else {
            $message = "حدث خطأ أثناء الحفظ.";
        }
    } else {
        $message = "الرجاء إدخال المصطلح ومعناه بالعربية على الأقل!";
    }
}

// معالجة تبديل حالة الحفظ (قيد التعلم / متقن)
if (isset($_GET['toggle_id'])) {
    $toggle_id = $_GET['toggle_id'];
    $stmt_check = $conn->prepare("SELECT status FROM english_tracker WHERE id = ? AND user_id = ?");
    $stmt_check->execute([$toggle_id, $user_id]);
    $current_row = $stmt_check->fetch(PDO::FETCH_ASSOC);
    
    $current_status = $current_row['status'] ?? 'قيد التعلم';
    $new_status = ($current_status == 'قيد التعلم') ? 'متقن' : 'قيد التعلم';

    $stmt_update = $conn->prepare("UPDATE english_tracker SET status = ? WHERE id = ? AND user_id = ?");
    $stmt_update->execute([$new_status, $toggle_id, $user_id]);
    
    header("Location: english_tracker.php");
    exit();
}

// معالجة حذف المصطلح
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM english_tracker WHERE id = ? AND user_id = ?");
    $stmt->execute([$delete_id, $user_id]);
    header("Location: english_tracker.php");
    exit();
}

// جلب الكلمات والمصطلحات الخاصة بالمستخدم
$stmt = $conn->prepare("SELECT * FROM english_tracker WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$user_id]);
$words = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="images/logo_full.png">
    <meta charset="UTF-8">
    <title>English Tracker - Molhim Project</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body style="overflow-y: auto !important;">

    <div style="max-width: 850px; margin: 40px auto; padding: 20px 20px 100px 20px; color: #fff; font-family: 'Segoe UI', Tahoma, sans-serif;">
        
        <!-- شريط التنقل العلوي -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <a href="dashboard.php" style="color: #38bdf8; text-decoration: none; font-weight: bold;">
                <i class="fa-solid fa-arrow-left"></i> العودة للوحة التحكم
            </a>
            <h2 style="margin: 0; color: #38bdf8;"><i class="fa-solid fa-language"></i> خطة وتتبع اللغة الإنجليزية</h2>
        </div>

        <?php if (!empty($message)) { echo "<p style='background: rgba(56, 189, 248, 0.2); border: 1px solid #38bdf8; padding: 10px; border-radius: 8px; text-align: center; margin-bottom: 20px;'>$message</p>"; } ?>

        <!-- نموذج إضافة مصطلح جديد -->
        <div class="neon-card" style="padding: 25px; width: 100%; box-sizing: border-box; margin-bottom: 30px;">
            <h3 style="color: #38bdf8; margin-top: 0;">إضافة مصطلح أو كلمة تقنية جديدة</h3>
            <form action="english_tracker.php" method="POST" autocomplete="off">
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-book"></i>
                    <input type="text" name="word_or_term" placeholder="المصطلح بالإنجليزية (مثال: Backend Architecture)" required style="width: 100%; direction: ltr; text-align: left;">
                </div><div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-pen"></i>
                    <input type="text" name="meaning_arabic" placeholder="المعنى بالعربية..." required style="width: 100%;">
                </div>
                <div class="input-line-group" style="margin-bottom: 20px;">
                    <i class="fa-solid fa-quote-left"></i>
                    <input type="text" name="example_sentence" placeholder="جملة توضيحية أو مثال (اختياري)..." style="width: 100%; direction: ltr; text-align: left;">
                </div>
                <button type="submit" name="add_word" class="neon-btn">حفظ المصطلح</button>
            </form>
        </div>

        <!-- قائمة المصطلحات المحفوظة -->
        <h3 style="color: #38bdf8; border-bottom: 1px solid rgba(56, 189, 248, 0.3); padding-bottom: 10px; margin-bottom: 20px;">المصطلحات المحفوظة</h3>
        
        <?php if (count($words) > 0): ?>
            <div style="display: flex; flex-direction: column; gap: 15px;">
                <?php foreach ($words as $w): 
                    $status = (!empty($w['status'])) ? $w['status'] : 'قيد التعلم';
                    $status_color = ($status == 'متقن') ? '#10b981' : '#38bdf8';
                    $status_bg = ($status == 'متقن') ? 'rgba(16, 185, 129, 0.1)' : 'rgba(56, 189, 248, 0.1)';
                ?>
                    <div class="neon-card" style="padding: 20px; width: 100%; box-sizing: border-box; display: flex; justify-content: space-between; align-items: center;">
                        <div style="max-width: 65%;">
                            <h4 style="margin: 0 0 5px 0; color: #fff; font-size: 18px; direction: ltr; text-align: left;"><?php echo htmlspecialchars($w['word_or_term']); ?></h4>
                            <p style="margin: 0 0 5px 0; color: #38bdf8; font-size: 14px;"><strong>المعنى:</strong> <?php echo htmlspecialchars($w['meaning_arabic']); ?></p>
                            <?php if(!empty($w['example_sentence'])): ?>
                                <p style="margin: 0; color: #94a3b8; font-size: 13px; direction: ltr; text-align: left;"><em>"<?php echo htmlspecialchars($w['example_sentence']); ?>"</em></p>
                            <?php endif; ?>
                        </div>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <!-- زر تغيير الحالة -->
                            <a href="english_tracker.php?toggle_id=<?php echo $w['id']; ?>" style="font-size: 12px; color: <?php echo $status_color; ?>; background: <?php echo $status_bg; ?>; border: 1px solid <?php echo $status_color; ?>; padding: 6px 12px; border-radius: 6px; text-decoration: none; white-space: nowrap;">
                                <i class="fa-solid fa-circle-check"></i> <?php echo $status; ?>
                            </a>
                            <!-- زر الحذف -->
                            <a href="english_tracker.php?delete_id=<?php echo $w['id']; ?>" onclick="return confirm('هل أنت متأكد من حذف هذا المصطلح؟');" style="background: rgba(244, 63, 94, 0.2); color: #f43f5e; border: 1px solid #f43f5e; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; white-space: nowrap;">
                                <i class="fa-solid fa-trash"></i> حذف
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="color: #94a3b8; text-align: center; margin-top: 30px;">لا توجد مصطلحات محفوظة بعد. ابدأ بإضافة مصطلحاتك الإنجليزية وتقويتها بالأعلى!</p>
        <?php endif; ?>

    </div>

</body>
</html>