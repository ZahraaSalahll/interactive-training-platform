<?php
session_start();
$user_id = $_SESSION['user_id'] ?? 1;
// تأكد من أن هذا الملف يحتوي على بيانات الاتصال بقاعدة البيانات
include 'db_connect.php'; 

$last_completed_lesson_num = 0;
$last_lesson_name = 'Lesson0';

// **تحديد اسم المستوى الحالي للمسارات والتحقق**
$current_level_prefix = 'AdvancedLesson'; 
$current_level_name = 'Advanced'; 

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // جلب آخر درس مكتمل والمستوى
    $stmt = $conn->prepare("SELECT last_lesson, last_level FROM progress WHERE user_id = :user_id");
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    // **التحقق: هل المستخدم حاليًا في هذا المستوى (Advanced)؟**
    if ($result && $result['last_level'] === $current_level_name) {
        $last_lesson_name = $result['last_lesson'];
        // استخلاص الرقم من اسم الدرس (مثال: من "Lesson2" إلى "2")
        $last_completed_lesson_num = (int)filter_var($last_lesson_name, FILTER_SANITIZE_NUMBER_INT);
    } 
    // إذا لم يكن في هذا المستوى، ستبقى $last_completed_lesson_num = 0، ويبدأ من الدرس رقم 1.
    
} catch (PDOException $e) {
    // في حالة فشل الاتصال/الاستعلام، سيظل $last_completed_lesson_num = 0
}

// **قائمة دروس المستوى المتقدم**
$lessons = [
    1 => ['title' => 'Finger Speed & Control', 'desc' => 'Est. time: 1 min'],
    2 => ['title' => 'Complex Words & Phrases', 'desc' => 'Est. time: 2 mins'],
    3 => ['title' => 'Capital Letters Practice', 'desc' => 'Est. time: 2 mins'],
    4 => ['title' => 'Smooth Typing Flow', 'desc' => 'Est. time: 2 mins'],
    5 => ['title' => 'Numbers, Symbols & Mix', 'desc' => 'Est. time: 2 mins'],
    6 => ['title' => 'Advanced Speed Challenge', 'desc' => 'Est. time: 4 mins'],
];

// الدرس التالي الذي يجب على المستخدم البدء به
$next_lesson_to_start = $last_completed_lesson_num + 1;
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Type Master - Advanced</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
      
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background-color: #0E4B66; color: white; min-height: 100vh; }
        .header { width: 100%; border-bottom:1px solid black; padding: 1px 0; background-color: #0E4B66; }
        .header-container { max-width: 1200px; margin: 0 auto; }
        .nav { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; }
        .logo { font-size: 24px; font-weight: bold; color: #f0d53b; }
        .nav-links { display: flex; gap: 8px; align-items: center; }
        .nav-link { color: #e2e8f0; text-decoration: none; padding: 6px 12px; background: rgba(255, 255, 255, 0.1); border-radius: 20px; font-size: 14px; transition: background 0.3s; }
        .nav-link:hover { background: rgba(255, 255, 255, 0.2); }
        .main { max-width: 1200px; margin: 0 auto; padding: 32px 20px; }
        .title { font-size: 20px; font-weight: bold; text-align: center; margin-top: 10px; margin-bottom: 40px; color: #fbf9f7; background-color: #155d75; border-radius: 50px; padding: 10px 30px; display: inline-block; margin-left: 50%; transform: translateX(-50%); }
        .lessons-container { display: flex; flex-direction: column; gap: 16px; max-width: 950px; margin: 0 auto; }
        .lesson-card { background: #155d75; padding: 20px; border-radius: 16px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); transition: all 0.3s; }
        .lesson-card:hover { transform: scale(1.02); box-shadow: 0 20px 25px rgba(0, 0, 0, 0.2); }
        .lesson-content { display: flex; flex-direction: column; gap: 16px; }
        @media (min-width: 640px) { .lesson-content { flex-direction: row; justify-content: space-between; align-items: center; } }
        .lesson-info { flex: 1; width: 100%; }
        .lesson-title { font-size: 20px; font-weight: 600; color: #f1f5f9; display: flex; align-items: center; gap: 8px; margin-bottom: 8px; }
        .lesson-time { font-size: 14px; color: #cbd5e1; margin-bottom: 8px; }
        .lesson-actions { flex-shrink: 0; width: 100%; display: flex; align-items: center; justify-content: flex-end;} /* تعديل التنسيق لـ lesson-actions */
        @media (min-width: 640px) { .lesson-actions { width: auto; } }
        .btn { display: block; width: 100%; padding: 12px 40px; font-weight: bold; border-radius: 25px; border: none !important; cursor: pointer; font-size: 16px; transition: background 0.3s; text-align: center; text-decoration:none !important ; }
        @media (min-width: 640px) { .btn { width: auto; } }
        .btn-primary { background: #eab308; color: #0f4a6e; }
        .btn-primary:hover { background: #f59e0b; text-decoration:none !important ; }
        .btn-secondary { background: #38a169; color: white; }
        .btn-secondary:hover { background: #2f855a; }
        .btn-disabled { background: #718096; color: #cbd5e1; cursor: not-allowed; opacity: 0.8; }
        .btn-disabled:hover { background: #718096; }
        @media (max-width: 767px) { .nav-link:not(.login) { display: none; } }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-container">
            <nav class="nav">
                <div class="logo">Type Master</div>
                <div class="nav-links">
                    <a href="home.html" class="nav-link">home</a>
                    <a href="level.html" class="nav-link">level</a>
                    <a href="state.php" class="nav-link">state</a>
                    <a href="about.html" class="nav-link">about</a>
                    <a href="login.php" class="nav-link login">Login</a>
                </div>
            </nav>
        </div>
    </header>

    <main class="main">
        <h1 class="title">Advanced Lessons</h1>
        
        <div class="lessons-container">
            <?php 
            foreach ($lessons as $lesson_number => $lesson) :
                
                $show_completed_icon = false;
                
                if ($lesson_number < $next_lesson_to_start) {
                    // الدرس مكتمل
                    $button_text = 'Complete ';
                    $button_class = 'btn-secondary';
                    $button_link = "{$current_level_prefix}/Lesson{$lesson_number}.php";
                 
                    
                } elseif ($lesson_number === $next_lesson_to_start) {
                    // الدرس الحالي للبدء
                    $button_text = 'Start ';
                    $button_class = 'btn-primary';
                    $button_link = "{$current_level_prefix}/Lesson{$lesson_number}.php";
                    
                } else {
                    // الدرس مقفل (يأتي بعد الدرس التالي للبدء)
                    $button_text = 'Locked ';
                    $button_class = 'btn-disabled';
                    $button_link = '#';
                }
            ?>
            <div class="lesson-card">
                <div class="lesson-content">
                    <div class="lesson-info">
                        <h2 class="lesson-title"><?php echo $lesson_number; ?>. <?php echo $lesson['title']; ?></h2>
                        <p class="lesson-time"><?php echo $lesson['desc']; ?></p>
                    </div>
                    <div class="lesson-actions">
                        
                        <?php if ($show_completed_icon) : ?>
                        <svg class="completed-icon" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <?php endif; ?>
                        
                        <a href="<?php echo $button_link; ?>" class="btn <?php echo $button_class; ?>">
                            <?php echo $button_text; ?>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>