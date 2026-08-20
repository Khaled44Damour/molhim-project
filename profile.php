<!DOCTYPE html>
<html lang="<?php echo $html_lang; ?>" dir="<?php echo $html_dir; ?>">
<head>
    <meta charset="UTF-8">
    <title>Profile Settings - Molhim Project</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="icon" type="image/png" href="images/logo_full.png">
</head>
<body style="overflow-y: auto !important; background-color: #0f172a; color: #fff; font-family: 'Segoe UI', Tahoma, sans-serif;">
<!-- شريط التنقل العلوي المرتب -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background: rgba(15, 23, 42, 0.8); padding: 15px 25px; border-radius: 12px; border: 1px solid rgba(56, 189, 248, 0.3);">
            
            <!-- عنوان الصفحة -->
            <h2 style="margin: 0; color: #38bdf8; font-size: 20px; display: flex; align-items: center; gap: 10px;">
                <i class="fa-solid fa-user-gear"></i> الملف الشخصي والإعدادات
            </h2>

            <!-- زر العودة الصغير والمضبوط -->
            <a href="dashboard.php" style="padding: 8px 16px; font-size: 13px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; background: rgba(56, 189, 248, 0.1); border: 1px solid #38bdf8; color: #38bdf8; border-radius: 8px; width: auto; flex-grow: 0;">
                <i class="fa-solid fa-arrow-left"></i> <span>العودة لوحة التحكم</span>
            </a>

        </div>
         <div style="max-width: 800px; margin: 40px auto; padding: 20px 20px 100px 20px;">
        
<!-- حاوية تجمع الصندوقين وتجعلهما جنباً إلى جنب -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 20px;">

            <!-- نموذج تعديل المعلومات الشخصية -->
            <div class="neon-card" style="padding: 25px; background: rgba(15, 23, 42, 0.8); border: 1px solid rgba(56, 189, 248, 0.3); border-radius: 12px;">
                <h3 style="color: #38bdf8; margin-top: 0; margin-bottom: 20px;"><i class="fa-solid fa-id-card"></i> المعلومات الأساسية</h3>
                <form action="profile.php" method="POST" autocomplete="off">
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: #94a3b8; margin-bottom: 8px; font-size: 13px;">اسم المستخدم</label>
                        <input type="text" name="username" value="<?php echo htmlspecialchars($current_user['username'] ?? ''); ?>" required style="width: 100%; padding: 10px; background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(56, 189, 248, 0.4); color: #fff; border-radius: 8px; outline: none;">
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: #94a3b8; margin-bottom: 8px; font-size: 13px;">البريد الإلكتروني</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($current_user['email'] ?? ''); ?>" style="width: 100%; padding: 10px; background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(56, 189, 248, 0.4); color: #fff; border-radius: 8px; outline: none;">
                    </div>
                    <button type="submit" name="update_profile" class="neon-btn" style="padding: 10px 20px; border: none; cursor: pointer; width: 100%;">حفظ التعديلات الشخصية</button>
                </form>
            </div>

            <!-- نموذج تغيير كلمة المرور والأمان -->
            <div class="neon-card" style="padding: 25px; background: rgba(15, 23, 42, 0.8); border: 1px solid rgba(56, 189, 248, 0.3); border-radius: 12px;">
                <h3 style="color: #38bdf8; margin-top: 0; margin-bottom: 20px;"><i class="fa-solid fa-shield-halved"></i> الأمان وتغيير كلمة المرور</h3>
                <form action="profile.php" method="POST" autocomplete="off">
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: #94a3b8; margin-bottom: 8px; font-size: 13px;">كلمة المرور الحالية</label>
                        <input type="password" name="current_password" required style="width: 100%; padding: 10px; background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(56, 189, 248, 0.4); color: #fff; border-radius: 8px; outline: none;">
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: #94a3b8; margin-bottom: 8px; font-size: 13px;">كلمة المرور الجديدة</label>
                        <input type="password" name="new_password" required style="width: 100%; padding: 10px; background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(56, 189, 248, 0.4); color: #fff; border-radius: 8px; outline: none;">
                    </div>
                    <button type="submit" name="update_password" class="neon-btn" style="background: rgba(16, 185, 129, 0.2); border-color: #10b981; color: #10b981; padding: 10px 20px; border: none; cursor: pointer; width: 100%;">تحديث كلمة المرور</button>
                </form>
            </div>

        </div>
    

    </div>

</body>
</html>