<?php
session_start();
include('../dbConnection.php');
define('TITLE', 'Quiz');
define('PAGE', 'quiz');
if (!isset($_SESSION['is_login'])) {
    echo "<script> location.href='../index.php'; </script>";
    exit;
}

$student_id = $_SESSION['stu_id'];
$course_id = $_GET['course_id'] ?? 0;

// Lấy quiz_id
$quizSql = "SELECT quiz_id, quiz_title FROM quiz WHERE course_id = '$course_id'";
$quizResult = $conn->query($quizSql);

if ($quizResult->num_rows == 0) {
    echo "<p class='text-danger text-center'>No quiz found for this course.</p>";
    exit;
}

$quiz = $quizResult->fetch_assoc();
$quiz_id = $quiz['quiz_id'];
$quiz_title = $quiz['quiz_title'];

// Lấy danh sách câu hỏi và đáp án
$questions = [];
$questionSql = "SELECT * FROM quiz_question WHERE quiz_id = '$quiz_id'";
$questionResult = $conn->query($questionSql);
while ($q = $questionResult->fetch_assoc()) {
    $question_id = $q['question_id'];
    $q['answers'] = [];

    $answerSql = "SELECT * FROM quiz_answer WHERE question_id = '$question_id'";
    $answerResult = $conn->query($answerSql);
    while ($a = $answerResult->fetch_assoc()) {
        $q['answers'][] = $a;
    }
    $questions[] = $q;
}

include('./stuInclude/header.php');
?>

<div class="container mt-5 pt-5 quiz-container">
    <h3 class="text-center mb-4"><?= $quiz_title ?></h3>
    <form method="POST" action="submit_quiz.php">
        <input type="hidden" name="quiz_id" value="<?= $quiz_id ?>">
        <input type="hidden" name="course_id" value="<?= $course_id ?>">

        <?php foreach ($questions as $index => $question): ?>
            <div class="mb-4">
                <h5>Question <?= $index + 1 ?>: <?= $question['question_text'] ?></h5>
                <?php foreach ($question['answers'] as $answer): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answers[<?= $question['question_id'] ?>]"
                               value="<?= $answer['answer_id'] ?>" id="answer_<?= $answer['answer_id'] ?>" required>
                        <label class="form-check-label" for="answer_<?= $answer['answer_id'] ?>">
                            <?= $answer['answer_text'] ?>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <div class="text-center">
            <button type="submit" class="btn btn-success"> Submit</button>
        </div>
    </form>
</div>
</div>

<?php include('./stuInclude/footer.php'); ?>
