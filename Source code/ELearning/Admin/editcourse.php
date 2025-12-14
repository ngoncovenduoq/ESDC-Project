<?php 
if(!isset($_SESSION)){ 
  session_start(); 
}
define('TITLE', 'Edit Course');
define('PAGE', 'courses');
include('./adminInclude/header.php'); 
include('../dbConnection.php');

if(!isset($_SESSION['is_admin_login'])){
  echo "<script> location.href='../index.php'; </script>";
  exit();
}
$adminEmail = $_SESSION['adminLogEmail'];

$quizList = [];
$assignment = null;

if(isset($_REQUEST['id'])){
  $sql = "SELECT * FROM course WHERE course_id = {$_REQUEST['id']}";
  $result = $conn->query($sql);
  if ($result && $result->num_rows > 0) {
      $row = $result->fetch_assoc();
  } else {
      $row = ['course_name'=>'', 'course_desc'=>'', 'course_author'=>'', 'course_img'=>'', 'category'=>'', 'course_id'=>'', 'has_quiz'=>'0', 'has_assignment'=>'0'];
  }

  $quizSql = "SELECT * FROM quiz WHERE course_id = {$row['course_id']}";
  $quizResult = $conn->query($quizSql);
  while($q = $quizResult->fetch_assoc()) {
    $questionSql = "SELECT * FROM quiz_question WHERE quiz_id = {$q['quiz_id']}";
    $questionResult = $conn->query($questionSql);
    while($question = $questionResult->fetch_assoc()) {
      $answerSql = "SELECT * FROM quiz_answer WHERE question_id = {$question['question_id']}";
      $answerResult = $conn->query($answerSql);
      $answers = [];
      while($answer = $answerResult->fetch_assoc()) {
        $answers[] = $answer;
      }
      $q['questions'][] = [
        'question_id' => $question['question_id'],
        'question_text' => $question['question_text'],
        'answers' => $answers
      ];
    }
    $quizList[] = $q;
  }

  $assignSql = "SELECT * FROM assignment WHERE course_id = {$row['course_id']}";
  $assignResult = $conn->query($assignSql);
  if($assignResult->num_rows > 0){
    $assignment = $assignResult->fetch_assoc();
  }
}

if(isset($_REQUEST['requpdate'])){
  if(($_REQUEST['course_id'] == "") || ($_REQUEST['course_name'] == "") || ($_REQUEST['course_desc'] == "") || ($_REQUEST['course_author'] == "")){
    $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert"> Please fill in all fields </div>';
  } else {
    $cid = $_REQUEST['course_id'];
    $cname = $_REQUEST['course_name'];
    $cdesc = $_REQUEST['course_desc'];
    $cauthor = $_REQUEST['course_author'];
    $category = $_POST['category'];
    $cimg = $_FILES['course_img']['name'] != "" ? '../image/courseimg/'. $_FILES['course_img']['name'] : null;

    if ($cimg == null) {
      $res = $conn->query("SELECT course_img FROM course WHERE course_id = '$cid'");
      $oldRow = $res->fetch_assoc();
      $cimg = $oldRow['course_img'];
    }

    $sql = "UPDATE course SET course_name='$cname', course_desc='$cdesc', course_author='$cauthor', course_img='$cimg', category='$category' WHERE course_id = '$cid'";
    if($conn->query($sql) === TRUE){
      if($_FILES['course_img']['name'] != "") {
        move_uploaded_file($_FILES['course_img']['tmp_name'], $cimg);
      }

      $has_quiz = isset($_REQUEST['has_quiz']) ? 1 : 0;
      $conn->query("UPDATE course SET has_quiz = $has_quiz WHERE course_id = '$cid'");
      $conn->query("DELETE qa FROM quiz_answer qa 
                    JOIN quiz_question qq ON qa.question_id = qq.question_id 
                    JOIN quiz q ON qq.quiz_id = q.quiz_id 
                    WHERE q.course_id = '$cid'");
      $conn->query("DELETE qq FROM quiz_question qq 
                    JOIN quiz q ON qq.quiz_id = q.quiz_id 
                    WHERE q.course_id = '$cid'");
      $conn->query("DELETE FROM quiz WHERE course_id = '$cid'");

      if($has_quiz && isset($_POST['quiz_title'])){
        $quiz_title = $_POST['quiz_title'];
        $stmt = $conn->prepare("INSERT INTO quiz (course_id, quiz_title) VALUES (?, ?)");
        $stmt->bind_param("is", $cid, $quiz_title);
        $stmt->execute();
        $quiz_id = $stmt->insert_id;

        if(isset($_POST['quiz'])) {
          foreach ($_POST['quiz'] as $q) {
            if (empty($q['question']) || empty($q['options']) || count($q['options']) < 2 || empty($q['answer'])) continue;
            $question_text = $conn->real_escape_string($q['question']);
            $stmt = $conn->prepare("INSERT INTO quiz_question (quiz_id, question_text) VALUES (?, ?)");
            $stmt->bind_param("is", $quiz_id, $question_text);
            $stmt->execute();
            $question_id = $stmt->insert_id;

            foreach ($q['options'] as $key => $opt) {
              $answer_text = $conn->real_escape_string($opt);
              $is_correct = strtoupper($q['answer']) == chr(65 + $key) ? 1 : 0;
              $stmt = $conn->prepare("INSERT INTO quiz_answer (question_id, answer_text, is_correct) VALUES (?, ?, ?)");
              $stmt->bind_param("isi", $question_id, $answer_text, $is_correct);
              $stmt->execute();
            }
          }
        }
      }

      $has_assignment = isset($_REQUEST['has_assignment']) ? 1 : 0;
      $conn->query("UPDATE course SET has_assignment = $has_assignment WHERE course_id = '$cid'");
      $conn->query("DELETE FROM assignment WHERE course_id = '$cid'");
      if($has_assignment && $_POST['assignment_title'] != "") {
        $title = $conn->real_escape_string($_POST['assignment_title']);
        $desc = $conn->real_escape_string($_POST['assignment_desc']);
        $conn->query("INSERT INTO assignment (course_id, title, description) VALUES ('$cid', '$title', '$desc')");
      }

      // Cập nhật $row với dữ liệu mới
      $row = [
        'course_id' => $cid,
        'course_name' => $cname,
        'course_desc' => $cdesc,
        'course_author' => $cauthor,
        'course_img' => $cimg,
        'category' => $category,
        'has_quiz' => $has_quiz,
        'has_assignment' => $has_assignment
      ];

      // Làm mới $quizList
      $quizList = [];
      $quizSql = "SELECT * FROM quiz WHERE course_id = '$cid'";
      $quizResult = $conn->query($quizSql);
      while($q = $quizResult->fetch_assoc()) {
        $questionSql = "SELECT * FROM quiz_question WHERE quiz_id = {$q['quiz_id']}";
        $questionResult = $conn->query($questionSql);
        while($question = $questionResult->fetch_assoc()) {
          $answerSql = "SELECT * FROM quiz_answer WHERE question_id = {$question['question_id']}";
          $answerResult = $conn->query($answerSql);
          $answers = [];
          while($answer = $answerResult->fetch_assoc()) {
            $answers[] = $answer;
          }
          $q['questions'][] = [
            'question_id' => $question['question_id'],
            'question_text' => $question['question_text'],
            'answers' => $answers
          ];
        }
        $quizList[] = $q;
      }

      // Làm mới $assignment
      $assignment = null;
      $assignSql = "SELECT * FROM assignment WHERE course_id = '$cid'";
      $assignResult = $conn->query($assignSql);
      if($assignResult->num_rows > 0){
        $assignment = $assignResult->fetch_assoc();
      }

      // Gán thông báo thành công
      $msg = '<div class="alert alert-success mt-2">Updated Successfully.</div>';
    } else {
      $msg = '<div class="alert alert-danger col-sm-6 ml-5 mt-2" role="alert"> Update failed </div>';
    }
  }
}
?>

<!-- HTML START -->
<main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-4">
      <div class="mt-5 mx-3 jumbotron">
        <h3 class="text-center">Edit Course Information</h3>
        <form action="" method="POST" enctype="multipart/form-data">
          <?php if(isset($msg)) echo $msg; ?>
          <input type="hidden" name="course_id" value="<?= $row['course_id'] ?>">
          <div class="form-group">
            <label>Course Name</label>
            <input type="text" class="form-control" name="course_name" value="<?= htmlspecialchars($row['course_name']) ?>">
          </div>
          <div class="form-group">
            <label>Description</label>
            <textarea class="form-control" name="course_desc"><?= htmlspecialchars($row['course_desc']) ?></textarea>
          </div>
          <div class="form-group">
            <label>Author</label>
            <input type="text" class="form-control" name="course_author" value="<?= htmlspecialchars($row['course_author']) ?>">
          </div>
          <div class="form-group">
            <label>Course Image</label><br>
            <img src="<?= $row['course_img'] ?>" width="150" class="mb-2"><br>
            <input type="file" class="form-control-file" name="course_img">
          </div>
          <div class="form-group">
            <label for="category">Course Category</label>
            <select class="form-control" id="category" name="category" required>
              <option value="">Select Category</option>
              <option value="Java" <?= ($row['category'] == 'Java') ? 'selected' : '' ?>>Java</option>
              <option value="Python" <?= ($row['category'] == 'Python') ? 'selected' : '' ?>>Python</option>
              <option value="C#" <?= ($row['category'] == 'C#') ? 'selected' : '' ?>>C#</option>
              <option value="PHP" <?= ($row['category'] == 'PHP') ? 'selected' : '' ?>>PHP</option>
            </select>
          </div>

          <!-- QUIZ -->
          <div class="form-check">
            <input type="checkbox" class="form-check-input" id="add_quiz_checkbox" name="has_quiz" onchange="toggleQuiz()" <?= !empty($quizList) ? 'checked' : '' ?>>
            <label class="form-check-label" for="add_quiz_checkbox">Add Quiz</label>
          </div>

          <div id="quiz_form" style="display: <?= !empty($quizList) ? 'block' : 'none' ?>;">
            <hr>
            <div class="form-group">
              <label>Quiz Title</label>
              <input type="text" name="quiz_title" class="form-control" value="<?= $quizList[0]['quiz_title'] ?? '' ?>">
            </div>
            <div id="quiz_questions">
              <?php 
              $questionIndex = 0;
              foreach($quizList as $quiz): 
                foreach($quiz['questions'] as $question):
                  $answers = $question['answers'];
                  $correct = '';
                  $options = [];
                  foreach($answers as $i => $ans) {
                    $options[] = $ans['answer_text'];
                    if ($ans['is_correct']) {
                      $correct = chr(65 + $i);
                    }
                  }
              ?>
              <div class="quiz-question border p-2 mb-3" id="question_<?= $questionIndex ?>">
                <label>Question <?= $questionIndex + 1 ?>:</label>
                <input type="text" name="quiz[<?= $questionIndex ?>][question]" class="form-control" value="<?= htmlspecialchars($question['question_text']) ?>">
                <div class="mt-2">
                  <?php foreach($options as $key => $opt): ?>
                    <input type="text" name="quiz[<?= $questionIndex ?>][options][<?= $key ?>]" placeholder="Option <?= chr(65 + $key) ?>" class="form-control mb-1" value="<?= htmlspecialchars($opt) ?>">
                  <?php endforeach; ?>
                </div>
                <label>Correct Answer (A/B/C/D):</label>
                <input type="text" name="quiz[<?= $questionIndex ?>][answer]" class="form-control" value="<?= $correct ?>">
                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeQuestion('question_<?= $questionIndex ?>')">Remove Question</button>
              </div>
              <?php 
                  $questionIndex++;
                endforeach; 
              endforeach; 
              ?>
            </div>
            <button type="button" class="btn btn-sm btn-primary mb-3" onclick="addQuestion()">+ Add Question</button>
            <button type="button" class="btn btn-sm btn-secondary mb-3" onclick="undoDelete()">Undo Delete</button>
          </div>

          <!-- ASSIGNMENT -->
          <div class="form-check mt-3">
            <input type="checkbox" class="form-check-input" id="add_assignment_checkbox" name="has_assignment" onchange="toggleAssignment()" <?= $assignment ? 'checked' : '' ?>>
            <label class="form-check-label" for="add_assignment_checkbox">Add Assignment</label>
          </div>

          <div id="assignment_form" style="display: <?= $assignment ? 'block' : 'none' ?>;">
            <hr>
            <div class="form-group">
              <label>Assignment Title</label>
              <input type="text" name="assignment_title" class="form-control" value="<?= $assignment['title'] ?? '' ?>">
            </div>
            <div class="form-group">
              <label>Assignment Description</label>
              <textarea name="assignment_desc" class="form-control"><?= $assignment['description'] ?? '' ?></textarea>
            </div>
          </div>

          <div class="text-center mt-4">
            <button type="submit" class="btn btn-danger" name="requpdate">Update</button>
            <a href="courses.php" class="btn btn-secondary">Close</a>
          </div>
        </form>
      </div>
    </main>
  </div>
</div>
<script>
  
const deletedQuestions = [];

function toggleQuiz() {
  const checkbox = document.getElementById('add_quiz_checkbox');
  const form = document.getElementById('quiz_form');
  
  // Hiện form nếu checkbox được tick
  if (checkbox.checked) {
    form.style.display = 'block';

    // Nếu form hiện tại rỗng (tức chưa có câu hỏi nào), thì thêm form mặc định
    if (!document.querySelector('#quiz_questions .quiz-question')) {
      addQuestion(); // Thêm 1 câu hỏi mặc định nếu chưa có
    }
  } else {
    form.style.display = 'none';
    form.innerHTML = ''; // Xóa toàn bộ nội dung nếu bỏ chọn
  }
}

function toggleAssignment() {
  const checkbox = document.getElementById('add_assignment_checkbox');
  const form = document.getElementById('assignment_form');

  if (checkbox.checked) {
    form.style.display = 'block';

    // Nếu chưa có trường nhập, render mặc định
    if (!document.querySelector('input[name="assignment_title"]')) {
      form.innerHTML = `
        <hr>
        <div class="form-group">
          <label>Assignment Title</label>
          <input type="text" name="assignment_title" class="form-control">
        </div>
        <div class="form-group">
          <label>Assignment Description</label>
          <textarea name="assignment_desc" class="form-control"></textarea>
        </div>
      `;
    }

  } else {
    form.style.display = 'none';
    form.innerHTML = ''; // Xóa toàn bộ form
  }
}

function addQuestion() {
  let container = document.getElementById('quiz_questions');
  let index = container.children.length;

  let html = `
    <div class="quiz-question border p-2 mb-3" id="question_${index}">
      <label>Question ${index + 1}:</label>
      <input type="text" name="quiz[${index}][question]" class="form-control mb-2">
      
      <div class="answer-options" id="answers_${index}"></div>
      <button type="button" class="btn btn-sm btn-info mb-2" onclick="addAnswer(${index})">+ Add Answer</button>

      <label>Correct Answer (A, B, C,...):</label>
      <input type="text" name="quiz[${index}][answer]" class="form-control mb-2">

      <button type="button" class="btn btn-sm btn-danger" onclick="removeQuestion('question_${index}')">Remove Question</button>
    </div>
  `;

  container.insertAdjacentHTML('beforeend', html);
}

function addAnswer(questionIndex) {
  const answerContainer = document.getElementById(`answers_${questionIndex}`);
  const optionCount = answerContainer.children.length;
  const optionLabel = String.fromCharCode(65 + optionCount);

  const html = `
    <div class="form-group">
      <label>Option ${optionLabel}:</label>
      <input type="text" class="form-control mb-1" name="quiz[${questionIndex}][options][${optionCount}]">
    </div>
  `;

  answerContainer.insertAdjacentHTML('beforeend', html);
}

function removeQuestion(id) {
  const questionDiv = document.getElementById(id);
  if (confirm("Are you sure you want to delete this question?")) {
    deletedQuestions.push(questionDiv.outerHTML);
    questionDiv.remove();
  }
}

function undoDelete() {
  if (deletedQuestions.length === 0) {
    alert("There is no question to undo.");
    return;
  }

  const container = document.getElementById('quiz_questions');
  const lastDeleted = deletedQuestions.pop();
  container.insertAdjacentHTML('beforeend', lastDeleted);

  const newQuestion = container.lastElementChild;
  const index = Array.from(container.children).indexOf(newQuestion);
  newQuestion.id = `question_${index}`;
}

document.addEventListener('DOMContentLoaded', () => {
  // Kích hoạt lại trạng thái hiển thị khi load lại trang có quiz/assignment
  if (document.getElementById('add_quiz_checkbox').checked) {
    toggleQuiz();
  }
  if (document.getElementById('add_assignment_checkbox').checked) {
    toggleAssignment();
  }
});

</script>

<?php include('./adminInclude/footer.php'); ?>