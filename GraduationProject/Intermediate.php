<?php
session_start();
$user_id = $_SESSION['user_id'] ?? 1;
include 'db_connect.php';

$last_completed_lesson_num = 0;
$last_lesson_name = 'Lesson0';

$current_level_prefix = 'IntermediateLesson';

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare("SELECT last_lesson, last_level FROM progress WHERE user_id = :user_id");
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result && $result['last_level'] === 'Intermediate') {
        $last_lesson_name = $result['last_lesson'];
        $last_completed_lesson_num = (int)filter_var($last_lesson_name, FILTER_SANITIZE_NUMBER_INT);
    }
} catch (PDOException $e) {}

$lessons = [
    1 => ['title' => 'Home Row Speed Boost', 'desc' => 'Est. time: 1 min'],
    2 => ['title' => 'Quick Words & Simple Sentences', 'desc' => 'Est. time: 2 mins'],
    3 => ['title' => 'Shift Key & Capital Letter Control', 'desc' => 'Est. time: 3 mins'],
    4 => ['title' => 'Touch Typing Focus', 'desc' => 'Est. time: 3 mins'],
    5 => ['title' => 'Numbers & Symbols Accuracy', 'desc' => 'Est. time: 3 mins'],
    6 => ['title' => 'Long Text Speed Challenge', 'desc' => 'Est. time: 5 mins'],
];

$next_lesson_to_start = $last_completed_lesson_num + 1;
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Type Master - Intermediate</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Poppins',sans-serif;background-color:#0E4B66;color:white;min-height:100vh;}
.header{width:100%;border-bottom:1px solid black;padding:0 20px;background-color:#0E4B66;}
.header-container{max-width:1200px;margin:0 auto;}
.nav{display:flex;justify-content:space-between;align-items:center;padding:10px 0;}
.logo{font-size:24px;font-weight:bold;color:#f0d53b;}
.nav-links{display:flex;gap:8px;align-items:center;}
.nav-link{color:#e2e8f0;text-decoration:none;padding:6px 12px;background:rgba(255,255,255,0.1);border-radius:20px;font-size:14px;transition:background .3s;}
.nav-link:hover{background:rgba(255,255,255,0.2);}
.main{max-width:1200px;margin:0 auto;padding:32px 20px;}
.lessons-header{max-width:300px;width:100%;margin:0 auto 30px auto;}
.title{font-size:19px;font-weight:bold;color:#fbf9f7;background-color:#155d75;border-radius:50px;padding:10px 30px;text-align:center;display:block;}
.lessons-container{display:flex;flex-direction:column;gap:16px;max-width:800px;width:100%;margin:0 auto;}
.lesson-card{width:100%;background:#155d75;padding:15px 25px;border-radius:10px;box-shadow:0 4px 6px rgba(0,0,0,0.1);transition:.3s;}
.lesson-card:hover{transform:scale(1.01);box-shadow:0 10px 15px rgba(0,0,0,0.2);}
.lesson-content{display:flex;flex-direction:column;gap:16px;}
@media(min-width:640px){.lesson-content{flex-direction:row;justify-content:space-between;align-items:center;}}
.lesson-info{flex:1;width:100%;}
.lesson-title{font-size:20px;font-weight:600;color:#f1f5f9;margin-bottom:5px;}
.lesson-time{font-size:14px;color:#cbd5e1;margin-bottom:0;}
.lesson-actions{flex-shrink:0;width:100%;}
@media(min-width:640px){.lesson-actions{width:auto;}}
.btn{display:block;width:100%;padding:12px 40px;font-weight:bold;border-radius:25px;border:none;cursor:pointer;font-size:16px;transition:background .3s;text-align:center;text-decoration:none;}
@media(min-width:640px){.btn{width:auto;}}
.btn-primary{background:#eab308;color:#0f4a6e;}
.btn-primary:hover{background:#f59e0b;}
.btn-secondary{background:#38a169;color:white;}
.btn-secondary:hover{background:#2f855a;}
.btn-disabled{background:#718096;color:#cbd5e1;cursor:not-allowed;opacity:.8;}
.btn-disabled:hover{background:#718096;}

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
<div class="lessons-header">
<h1 class="title">Intermediate Lessons</h1>
</div>
<div class="lessons-container">
<?php
foreach($lessons as $lesson_number=>$lesson):
    $show_completed_icon=false;

    if($lesson_number < $next_lesson_to_start){
        $button_text='Complete ';
        $button_class='btn-secondary';
        $button_link="{$current_level_prefix}/Lesson{$lesson_number}.php";
        $show_completed_icon=true;
    }elseif($lesson_number === $next_lesson_to_start){
        $button_text='Start ';
        $button_class='btn-primary';
        $button_link="{$current_level_prefix}/Lesson{$lesson_number}.php";
    }else{
        $button_text='Locked ';
        $button_class='btn-disabled';
        $button_link='#';
    }
?>
<div class="lesson-card">
<div class="lesson-content">
<div class="lesson-info">
<h2 class="lesson-title"><?php echo $lesson_number.'. '.$lesson['title']; ?></h2>
<p class="lesson-time"><?php echo $lesson['desc']; ?></p>
</div>
<div class="lesson-actions">
<a href="<?php echo $button_link; ?>" class="btn <?php echo $button_class; ?>"><?php echo $button_text; ?></a>
<?php if($show_completed_icon): ?>
<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
</svg>
<?php endif; ?>
</div>
</div>
</div>
<?php endforeach; ?>
</div>
</main>
</body>
</html>
