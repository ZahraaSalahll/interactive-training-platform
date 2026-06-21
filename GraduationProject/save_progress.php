<?php
session_start();
header('Content-Type: application/json'); 
include 'db_connect.php';// ← عدّلي المسار إذا لازم

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];

$level = $_POST['level'] ?? '';
$lesson = $_POST['lesson'] ?? '';
$wpm = floatval($_POST['wpm'] ?? 0);
$accuracy = floatval($_POST['accuracy'] ?? 0);
$timeSec = floatval($_POST['time_sec'] ?? 0);
$typedText = $_POST['typed_text'] ?? '';

$sql = "INSERT INTO progress (
            user_id, last_level, last_lesson, last_wpm, 
            last_accuracy, last_time_sec, last_typed_text, 
            total_sessions, avg_wpm, best_wpm
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, ?)
        ON DUPLICATE KEY UPDATE
            last_level = VALUES(last_level),
            last_lesson = VALUES(last_lesson),
            last_wpm = VALUES(last_wpm),
            last_accuracy = VALUES(last_accuracy),
            last_time_sec = VALUES(last_time_sec),
            last_typed_text = VALUES(last_typed_text),
            total_sessions = total_sessions + 1,
            avg_wpm = (avg_wpm + VALUES(avg_wpm)) / 2,
            best_wpm = GREATEST(best_wpm, VALUES(best_wpm)),
            last_practice_at = CURRENT_TIMESTAMP";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "isidddsdd",
    $user_id,
    $level,
    $lesson,
    $wpm,
    $accuracy,
    $timeSec,
    $typedText,
    $wpm,
    $wpm
);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'Progress saved successfully!',
        'received' => $_POST
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $stmt->error
    ]);
}
?>
