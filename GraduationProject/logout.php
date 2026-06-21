<?php
session_start();
session_unset();   // تمسح كل القيم داخل الجلسة
session_destroy(); // تنهي الجلسة بالكامل

header("Location: login.php"); // ترجعه لصفحة تسجيل الدخول
exit();
?>
