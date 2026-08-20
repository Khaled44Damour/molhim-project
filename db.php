<?php
// فحص ما إذا كنا نعمل على جهازك المحلي (XAMPP) أم على السيرفر الخارجي
$is_local = ($_SERVER['HTTP_HOST'] == 'localhost' || $_SERVER['HTTP_HOST'] == '127.0.0.1');

if ($is_local) {
    // إعدادات جهازك المحلي (XAMPP)
    $host = 'localhost';
    $dbname = 'molhim_db'; // اسم قاعدة البيانات المحلية لديك
    $username = 'root';
    $password = '';
} else {
    // إعدادات السيرفر الخارجي (Render أو أي استضافة سحابية)
    // ستقرأ البيانات تلقائياً من متغيرات البيئة التي سنضبطها على المنصة
    $host = getenv('DB_HOST') ?: 'localhost';
    $dbname = getenv('DB_NAME') ?: 'molhim_db';
    $username = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASS') ?: '';
}

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // إظهار رسالة خطأ واضحة في حال فشل الاتصال
    die("خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage());
}
?>