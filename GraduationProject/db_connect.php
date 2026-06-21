<?php
//  ملف  إنشاء اتصال بقاعدة البيانات ويُستخدم في كل الملفات الأخرى

$servername = "localhost";  
$username   = "root";        
$password   = "12345678";            
$dbname     = "login";  
$port       = 3307 ; 
$conn = new mysqli($servername, $username, $password, $dbname ,$port);

if ($conn->connect_error) {
    die("Connection failed:" . $conn->connect_error);
}

/*else {echo ("seccses");}*/
?>
