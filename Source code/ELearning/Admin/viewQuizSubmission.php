<?php
session_start();
define('TITLE', 'View Quiz Submission');
define('PAGE', 'students');
include('./adminInclude/header.php');
include('../dbConnection.php');

// Check if required parameters are passed via URL
if (!isset($_GET['stu_id']) || !isset($_GET['quiz_id']) || !isset($_GET['course_id'])) {
    echo "Missing student or quiz information.";
    exit;
}

$stu_id = intval($_GET['stu_id']);
$quiz_id = intval($_GET['quiz_id']);
$course_id = intval($_GET['course_id']);

// Fetch quiz information
$quiz_sql = "SELECT * FROM quiz WHERE quiz_id = $quiz_id";
$quiz_result = $conn->query($quiz_sql);
if ($quiz_result->num_rows > 0) {
    $quiz = $quiz_result->fetch_assoc();
} else {
    echo "Quiz not found with ID: $quiz_id.";
    exit;
}

// Get the student's score
$score_sql = "SELECT score FROM student_quiz_result WHERE stu_id = $stu_id AND quiz_id = $quiz_id";
$score_result = $conn->query($score_sql);
$score = $score_result->fetch_assoc();
$final_score = $score ? $score['score'] : 0;

// Fetch all questions and the student's selected answers
$question_sql = "SELECT qq.question_id, qq.question_text, 
                        qa.answer_id, qa.answer_text, qa.is_correct,
                        sq.answer_id AS selected_answer
                 FROM quiz_question qq
                 JOIN quiz_answer qa ON qq.question_id = qa.question_id
                 LEFT JOIN student_quiz_answer sq ON sq.question_id = qq.question_id AND sq.stu_id = $stu_id
                 WHERE qq.quiz_id = $quiz_id
                 ORDER BY qq.question_id, qa.answer_id";

$result = $conn->query($question_sql);

$questions = [];
while ($row = $result->fetch_assoc()) {
    $qid = $row['question_id'];
    if (!isset($questions[$qid])) {
        $questions[$qid] = [
            'text' => $row['question_text'],
            'answers' => [],
            'selected' => $row['selected_answer']
        ];
    }
    $questions[$qid]['answers'][] = [
        'id' => $row['answer_id'],
        'text' => $row['answer_text'],
        'is_correct' => $row['is_correct']
    ];
}
?>

<div class="container my-5 pt-5">
    <div class="card shadow-lg">
        <div class="card-header text-center bg-primary text-white">
            <h4 class="mb-0">📄 Quiz Result: <?= htmlspecialchars($quiz['quiz_title']) ?></h4>
        </div>
        <div class="card-body">
            <p><strong>Score:</strong> <?= $final_score ?> / 10</p>

            <?php
            // Count number of correct answers
            $correct_answers = 0;
            foreach ($questions as $qid => $q) {
                foreach ($q['answers'] as $a) {
                    if ($q['selected'] == $a['id'] && $a['is_correct']) {
                        $correct_answers++;
                    }
                }
            }
            ?>

            <p><strong>Correct Answers:</strong> <?= $correct_answers ?> / <?= count($questions) ?></p>

            <?php foreach ($questions as $qid => $q): ?>
                <div class="mb-4 p-4 border rounded shadow-sm bg-light">
                    <h5><strong>Question:</strong> <?= htmlspecialchars($q['text']) ?></h5>
                    <ul class="list-group">
                        <?php foreach ($q['answers'] as $a):
                            $class = '';
                            if ($q['selected'] == $a['id']) {
                                // Highlight selected answer: green if correct, red if incorrect
                                $class = $a['is_correct'] ? 'list-group-item-success' : 'list-group-item-danger';
                            }
                        ?>
                            <li class="list-group-item <?= $class ?>">
                                <input type="radio" disabled <?= $q['selected'] == $a['id'] ? 'checked' : '' ?>>
                                <?= htmlspecialchars($a['text']) ?>
                                <?php if ($a['is_correct']) echo '<span class="badge bg-success ms-2">Correct Answer</span>'; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="card-footer text-center bg-secondary text-white">
            <a href="javascript:history.back()" class="btn btn-light">🔙 Go Back</a>
        </div>
    </div>
</div>

<?php include('./adminInclude/footer.php'); ?>
