<?php
// admin_auth.php


// 1. التحقق من أن المستخدم مسجل دخول
if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// 2. اسم مستخدم الأدمن الوحيد
$admin_username_target = 'khaled'; // تأكد أن هذا هو اسم المستخدم الخاص بك

// 3. منع أي شخص آخر من دخول لوحة التحكم
if ($_SESSION['username'] !== $admin_username_target) {
    header("Location: dashboard.php");
    exit();
}
?>