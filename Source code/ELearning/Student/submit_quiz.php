<?php
session_start();
include('../dbConnection.php');

if (!isset($_SESSION['is_login'])) {
    echo "<script> location.href='../index.php'; </script>";
    exit;
}

$student_id = $_SESSION['stu_id'];
$quiz_id = $_POST['quiz_id'] ?? 0;
$course_id = $_POST['course_id'] ?? 0;
$answers = $_POST['answers'] ?? [];

$score = 0;
$totalQuestions = count($answers);

foreach ($answers as $question_id => $answer_id) {
    $sql = "SELECT is_correct FROM quiz_answer WHERE answer_id = '$answer_id' AND question_id = '$question_id'";
    $result = $conn->query($sql);
    if ($result && $row = $result->fetch_assoc()) {
        $is_correct = $row['is_correct'];
        if ($is_correct) {
            $score++;
        }

        $insertSql = "INSERT INTO student_quiz_answer (stu_id, quiz_id, question_id, answer_id, is_correct)
                     VALUES ('$student_id', '$quiz_id', '$question_id', '$answer_id', '$is_correct')";
        $conn->query($insertSql);
    }
}

// Tính điểm theo thang 10
$finalScore = ($totalQuestions > 0) ? round(($score / $totalQuestions) * 10, 2) : 0.00;

$conn->query("DELETE FROM student_quiz_result WHERE quiz_id = '$quiz_id' AND stu_id = '$student_id'");

$insertResultSql = "INSERT INTO student_quiz_result (quiz_id, stu_id, score) 
                    VALUES ('$quiz_id', '$student_id', '$finalScore')";
$conn->query($insertResultSql);

// Chuyển sang trang kết quả
header("Location: quiz_result.php?quiz_id=$quiz_id&score=$finalScore");
exit;
?>
