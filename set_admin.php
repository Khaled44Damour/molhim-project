<?php
require_once 'db.php';
$password = password_hash('khaled2004', PASSWORD_DEFAULT);
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'khaled'");
$stmt->execute([$password]);
echo "تم تحديث كلمة المرور بنجاح تام! كلمة السر الجديدة هي: khaled2004";
?>