<?php
session_start();

include 'db_connect.php';

// اذا المستخدم مو مسجل دخول نشحته
if (!isset($_SESSION['email'])) {
    header("Location: signin_state.php");
    exit();
}
$email = $_SESSION['email'];

// نجيب بيانات المستخدم + التقدم
$sql = "SELECT u.email, u.created_at, 
               p.last_level, p.last_lesson, p.last_wpm, 
               p.last_accuracy, p.last_time_sec, 
               p.total_sessions, p.avg_wpm, p.best_wpm
        FROM user u
        LEFT JOIN progress p ON u.id = p.user_id
        WHERE u.email = ?
        ORDER BY p.last_practice_at DESC
        LIMIT 1";


$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// هاي تاخذ الاسم من الايميل 
$username = explode('@', $user['email'])[0];
?>  



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>TypingPro Profile</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background-color: #0f4a6e; 
      color: #e5e5e5;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      min-height: 100vh;
      padding: 40px;
    }

    .container {
      width: 900px;
      background-color: #113b59; 
      border-radius: 16px;
      padding: 30px;
      box-shadow: 0 0 20px rgba(0,0,0,0.4);
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
    }

    .logo {
      font-size: 22px;
      font-weight: 600;
      color: #fbbf24; 
    }

    nav a {
      margin-left: 20px;
      color: #a9a9a9;
      text-decoration: none;
      transition: 0.3s;
    }

    nav a:hover,
    nav a.active {
      color: #fbbf24; 
    }

    .profile {
      background-color: #154b70;
      border-radius: 16px;
      padding: 20px;
      margin-bottom: 25px;
    }

    .profile h2 {
      color: #fbbf24;
      margin-bottom: 10px;
      text-align: center;
    }

    .profile-item {
      font-size: 16px;
      color: #fff;
      background-color: #0b344e;
      padding: 12px 16px;
      border-radius: 10px;
      margin-bottom: 10px;
      border-left: 4px solid #fbbf24;
    }

    footer {
      text-align: center;
      margin-top: 25px;
      font-size: 13px;
      color: #ccc;
    }

    @media (max-width: 700px) {
      .profile-item {
        font-size: 14px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <header>
      <div class="logo">TypingMaster</div>
      <nav>
        <a href="home.html">home</a>
        <a href="level.html">level</a>
        <a href="about.html">about</a>
        <a href="#" class="active">Profile</a>
        <a href="logout.php" >Logout</a>
      </nav>
    </header>

    <section class="profile">
<h2>👩‍💻 User Profile</h2>
<div class="profile-item"><strong>Name:</strong> <?= htmlspecialchars($username) ?></div>
<div class="profile-item"><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></div>
<div class="profile-item"><strong>Joined:</strong> <?= $user['created_at'] ?></div>
<div class="profile-item"><strong>Last Lesson:</strong><?= htmlspecialchars($user['last_lesson']) ?> (<?= htmlspecialchars($user['last_level']) ?>)</div>
<div class="profile-item"><strong>Typing Speed:</strong> <?= htmlspecialchars($user['last_wpm']) ?> words per minute</div>
<div class="profile-item"><strong>Error Rate:</strong> <?= htmlspecialchars($user['last_accuracy']) ?>%</div>
<div class="profile-item"><strong>Total Practice Time:</strong> <?= htmlspecialchars($user['last_time_sec']) ?> seconds</div>
<div class="profile-item"><strong>Best WPM:</strong> <?= htmlspecialchars($user['best_wpm']) ?></div>
<div class="profile-item"><strong>Total Sessions:</strong> <?= htmlspecialchars($user['total_sessions']) ?></div>
<div class="profile-item"><strong>Average WPM:</strong> <?= round($user['avg_wpm'],2) ?></div>

    </section>

    <footer>
      Keep improving your speed!
    </footer>
  </div>
</body>
</html>
