<?php
require_once 'db.php';
$new_password = '2004';
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'khaled'");
$stmt->execute([$hashed_password]);
echo "تم تحديث وتشفير كلمة المرور بنجاح تام! كلمة السر الجديدة هي: khaled2004";
?>