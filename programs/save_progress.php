<?php
session_start();
$conn = new mysqli("localhost", "root", "", "project");

if (!isset($_SESSION['user'])) {
    echo "Not logged in.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_SESSION['user']['username'];
    $course = $_POST['course'];
    $level = $_POST['level'];
    $score = $_POST['score'];
    $total = $_POST['total'];

    $stmt = $conn->prepare("INSERT INTO quiz_progress (username, course, level, score, total_questions) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssii", $username, $course, $level, $score, $total);
    $stmt->execute();
    $stmt->close();
    echo "Saved";
}
?>
