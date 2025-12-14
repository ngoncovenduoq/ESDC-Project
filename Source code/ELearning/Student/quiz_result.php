<?php
session_start();
include('../dbConnection.php');
define('TITLE', 'Quiz Result');
define('PAGE', 'quiz_result');
if (!isset($_SESSION['is_login'])) {
    echo "<script> location.href='../index.php'; </script>";
    exit;
}

$student_id = $_SESSION['stu_id'];
$quiz_id = $_GET['quiz_id'] ?? 0;

// Get course_id from quiz
$course_id = 0;
$course_sql = "SELECT course_id FROM quiz WHERE quiz_id = '$quiz_id'";
$course_result = $conn->query($course_sql);
if ($course_result && $course_row = $course_result->fetch_assoc()) {
    $course_id = $course_row['course_id'];
}

// Get the student's quiz result
$sql = "SELECT * FROM student_quiz_result WHERE stu_id = '$student_id' AND quiz_id = '$quiz_id'";
$result = $conn->query($sql);

if ($result && $row = $result->fetch_assoc()) {
    $score = $row['score'];
    $attempt_date = $row['attempt_date'];
} else {
    $score = 0.00;
    $attempt_date = "Not attempted yet";
}

$attempt_date = ($attempt_date != "Not attempted yet") ? date("d/m/Y H:i", strtotime($attempt_date)) : $attempt_date;

include('./stuInclude/header.php');
?>

<div class="container mt-5 pt-5">
    <div class="quiz-result-card">
        <h3>Quiz Result</h3>
        <p><strong>Score:</strong> <span class="quiz-score"><?= round($score, 2) ?>/10</span></p>
        <p><strong>Date Attempted:</strong> <?= $attempt_date ?></p>
        <a href="watchCourse.php?course_id=<?= $course_id ?>" class="back-btn">Back Courses</a>
    </div>
</div>
</div>

<?php include('./stuInclude/footer.php'); ?>
