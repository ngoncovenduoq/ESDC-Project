<?php
if(!isset($_SESSION)){ 
  session_start(); 
}
define('TITLE', 'Add Course');
define('PAGE', 'courses');

include('./adminInclude/header.php'); 
include('../dbConnection.php');

if(isset($_SESSION['is_admin_login'])){
  $adminEmail = $_SESSION['adminLogEmail'];
} else {
  echo "<script> location.href='../index.php'; </script>";
}

if (isset($_REQUEST['courseSubmitBtn'])) {
  if (
    empty($_REQUEST['course_name']) ||
    empty($_REQUEST['course_desc']) ||
    empty($_REQUEST['course_author']) ||
    empty($_REQUEST['category'])
  ) {
    $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert">Please fill in all fields</div>';
  } else {
    $course_name = $_REQUEST['course_name'];
    $course_desc = $_REQUEST['course_desc'];
    $course_author = $_REQUEST['course_author'];
    $category = $_REQUEST['category'];

    $allowed_categories = ['Java', 'Python', 'C#', 'PHP'];
    if (!in_array($category, $allowed_categories)) {
      $msg = '<div class="alert alert-danger col-sm-6 ml-5 mt-2" role="alert">Invalid category selected</div>';
    } else {
      $has_quiz = isset($_REQUEST['has_quiz']) ? 1 : 0;
      $has_assignment = isset($_REQUEST['has_assignment']) ? 1 : 0;

      // Validate quiz data if "Add Quiz" is checked
      if ($has_quiz) {
        if (empty($_REQUEST['quiz_title'])) {
          $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert">Please enter Quiz Title</div>';
          goto end_validation;
        }

        if (!isset($_REQUEST['quiz']) || empty($_REQUEST['quiz'])) {
          $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert">Please add at least one question for the quiz</div>';
          goto end_validation;
        }

        foreach ($_REQUEST['quiz'] as $q) {
          if (empty($q['question'])) {
            $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert">Please enter question content</div>';
            goto end_validation;
          }
          if (empty($q['options']) || count($q['options']) < 2) {
            $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert">Each question must have at least 2 options</div>';
            goto end_validation;
          }
          if (empty($q['answer'])) {
            $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert">Please select the correct answer for each question</div>';
            goto end_validation;
          }
          $answer_key = strtoupper($q['answer']);
          $valid_answers = array_keys($q['options']);
          $valid_answers = array_map('strtoupper', $valid_answers);
          if (!in_array($answer_key, $valid_answers)) {
            $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert">Correct answer must match one of the options</div>';
            goto end_validation;
          }
        }
      }

      // Validate assignment data if "Add Assignment" is checked
      if ($has_assignment) {
        if (empty($_REQUEST['assignment_title'])) {
          $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert">Please enter Assignment Title</div>';
          goto end_validation;
        }
        if (empty($_REQUEST['assignment_desc'])) {
          $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert">Please enter Assignment Description</div>';
          goto end_validation;
        }
      }

      $course_image = $_FILES['course_img']['name'];
      $course_image_temp = $_FILES['course_img']['tmp_name'];
      $img_folder = '../image/courseimg/' . $course_image;
      move_uploaded_file($course_image_temp, $img_folder);

      $sql = "INSERT INTO course (course_name, course_desc, course_author, course_img, category, has_quiz, has_assignment) 
      VALUES (?, ?, ?, ?, ?, ?, ?)";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("sssssii", $course_name, $course_desc, $course_author, $img_folder, $category, $has_quiz, $has_assignment);

      if ($stmt->execute()) {
        $course_id = $stmt->insert_id;

        // Handle quiz
        if ($has_quiz && isset($_REQUEST['quiz_title'])) {
          $quiz_title = $_REQUEST['quiz_title'];
          $stmt_quiz = $conn->prepare("INSERT INTO quiz (course_id, quiz_title) VALUES (?, ?)");
          $stmt_quiz->bind_param("is", $course_id, $quiz_title);
          $stmt_quiz->execute();
          $quiz_id = $stmt_quiz->insert_id;

          foreach ($_POST['quiz'] as $q) {
            if (empty($q['question']) || empty($q['options']) || count($q['options']) < 2 || empty($q['answer'])) continue;

            $question_text = $q['question'];
            $answer_key = strtoupper($q['answer']);

            $stmt_q = $conn->prepare("INSERT INTO quiz_question (quiz_id, question_text) VALUES (?, ?)");
            $stmt_q->bind_param("is", $quiz_id, $question_text);
            $stmt_q->execute();
            $question_id = $stmt_q->insert_id;

            foreach ($q['options'] as $key => $option_text) {
              $is_correct = (strtoupper($key) == $answer_key) ? 1 : 0;
              $stmt_a = $conn->prepare("INSERT INTO quiz_answer (question_id, answer_text, is_correct) VALUES (?, ?, ?)");
              $stmt_a->bind_param("isi", $question_id, $option_text, $is_correct);
              $stmt_a->execute();
            }
          }
        }

        // Handle assignment
        if ($has_assignment && !empty($_REQUEST['assignment_title'])) {
          $assignment_title = $_REQUEST['assignment_title'];
          $assignment_desc = $_REQUEST['assignment_desc'];
          $conn->query("INSERT INTO assignment (course_id, title, description) VALUES ('$course_id', '$assignment_title', '$assignment_desc')");
        }

        $msg = '<div class="alert alert-success col-sm-6 ml-5 mt-2" role="alert">Course added successfully</div>';
      } else {
        $msg = '<div class="alert alert-danger col-sm-6 ml-5 mt-2" role="alert">Failed to add course</div>';
      }
    }
  }
}
end_validation:
?>

<div class="col-sm-8 mt-5 mx-auto jumbotron">
  <h3 class="text-center">Add New Course</h3>
  <form action="" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
    <div class="form-group">
      <label for="course_name">Course Name</label>
      <input type="text" class="form-control" id="course_name" name="course_name">
    </div>
    <div class="form-group">
      <label for="course_desc">Course Description</label>
      <textarea class="form-control" id="course_desc" name="course_desc" rows="2"></textarea>
    </div>
    <div class="form-group">
      <label for="course_author">Author</label>
      <input type="text" class="form-control" id="course_author" name="course_author">
    </div>
    <div class="form-group">
      <label for="course_img">Course Image</label>
      <input type="file" class="form-control-file" id="course_img" name="course_img">
    </div>

    <div class="form-group">
      <label for="category">Course Category</label>
      <select class="form-control" id="category" name="category" required>
        <option value="">Select Category</option>
        <option value="Java">Java</option>
        <option value="Python">Python</option>
        <option value="C#">C#</option>
        <option value="PHP">PHP</option>
      </select>
    </div>

    <div class="form-check mb-2">
      <input class="form-check-input" type="checkbox" id="add_quiz_checkbox" name="has_quiz">
      <label class="form-check-label" for="add_quiz_checkbox">Add Quiz</label>
    </div>
    <div id="quiz_form" style="display: none;">
      <h5>Quiz Information</h5>
      <div class="form-group">
        <label for="quiz_title">Quiz Title</label>
        <input type="text" class="form-control" id="quiz_title" name="quiz_title">
      </div>
      <div id="quiz_questions"></div>
      <button type="button" class="btn btn-primary mt-2" onclick="addQuestion()">Add Question</button>
    </div>

    <div class="form-check mb-2 mt-4">
      <input class="form-check-input" type="checkbox" id="add_assignment_checkbox" name="has_assignment">
      <label class="form-check-label" for="add_assignment_checkbox">Add Assignment</label>
    </div>
    <div id="assignment_form" style="display: none;">
      <h5>Assignment Information</h5>
      <div class="form-group">
        <label for="assignment_title">Assignment Title</label>
        <input type="text" class="form-control" id="assignment_title" name="assignment_title">
      </div>
      <div class="form-group">
        <label for="assignment_desc">Description</label>
        <textarea class="form-control" id="assignment_desc" name="assignment_desc" rows="3"></textarea>
      </div>
    </div>

    <div class="text-center mt-3">
      <button type="submit" class="btn btn-success" id="courseSubmitBtn" name="courseSubmitBtn">Submit</button>
      <a href="courses.php" class="btn btn-secondary">Cancel</a>
    </div>
    <?php if(isset($msg)) { echo $msg; } ?>
  </form>
</div>

<script>
document.getElementById('add_quiz_checkbox').addEventListener('change', function () {
  document.getElementById('quiz_form').style.display = this.checked ? 'block' : 'none';
});
document.getElementById('add_assignment_checkbox').addEventListener('change', function () {
  document.getElementById('assignment_form').style.display = this.checked ? 'block' : 'none';
});

let questionCount = 0;
function addQuestion() {
  questionCount++;
  optionCountMap[questionCount] = 0;
  const container = document.createElement('div');
  container.className = 'border p-3 mt-3';
  container.id = `question_${questionCount}`;
  container.innerHTML = `
    <button type="button" class="btn btn-danger btn-sm float-right mb-2" onclick="removeQuestion(${questionCount})">Delete</button>
    <div class="form-group">
      <label>Question ${questionCount}</label>
      <input type="text" class="form-control" name="quiz[${questionCount}][question]" required>
    </div>
    <div id="options_${questionCount}"></div>
    <button type="button" class="btn btn-sm btn-info mb-2" onclick="addOption(${questionCount})">Add Option</button>
    <div class="form-group">
      <label>Correct Answer (A, B, C...)</label>
      <input type="text" class="form-control" name="quiz[${questionCount}][answer]" required>
      <small class="text-danger" id="error_answer_${questionCount}"></small>
    </div>
  `;
  document.getElementById('quiz_questions').appendChild(container);
}

function removeQuestion(index) {
  document.getElementById(`question_${index}`).remove();
  delete optionCountMap[index];
}

const optionLabels = ['A', 'B', 'C', 'D', 'E'];
let optionCountMap = {};
function addOption(questionIndex) {
  if (!optionCountMap[questionIndex]) optionCountMap[questionIndex] = 0;
  if (optionCountMap[questionIndex] >= optionLabels.length) return;
  const label = optionLabels[optionCountMap[questionIndex]];
  const container = document.getElementById(`options_${questionIndex}`);
  const input = document.createElement('div');
  input.className = 'form-group';
  input.innerHTML = `
    <label>${label}</label>
    <input type="text" class="form-control" name="quiz[${questionIndex}][options][${label}]" required>
  `;
  container.appendChild(input);
  optionCountMap[questionIndex]++;
}

function validateForm() {
  const isQuizChecked = document.getElementById('add_quiz_checkbox').checked;
  const isAssignmentChecked = document.getElementById('add_assignment_checkbox').checked;

  if (isQuizChecked) {
    // Validate Quiz Title
    const quizTitle = document.getElementById('quiz_title').value.trim();
    if (!quizTitle) {
      alert('Please enter Quiz Title.');
      return false;
    }

    // Validate Questions
    if (questionCount === 0) {
      alert('Please add at least one question for the quiz.');
      return false;
    }

    // Validate each question
    for (let i = 1; i <= questionCount; i++) {
      if (!document.getElementById(`question_${i}`)) continue; // Skip deleted questions
      
      const questionInput = document.querySelector(`[name='quiz[${i}][question]']`);
      if (!questionInput.value.trim()) {
        alert(`Please enter content for Question ${i}.`);
        return false;
      }

      if (!optionCountMap[i] || optionCountMap[i] < 2) {
        alert(`Question ${i} must have at least 2 options.`);
        return false;
      }

      const answerInput = document.querySelector(`[name='quiz[${i}][answer]']`);
      const answerValue = answerInput.value.trim().toUpperCase();
      if (!answerValue) {
        alert(`Please enter the correct answer for Question ${i}.`);
        return false;
      }

      const validAnswers = optionLabels.slice(0, optionCountMap[i]);
      const errorField = document.getElementById(`error_answer_${i}`);
      if (!validAnswers.includes(answerValue)) {
        errorField.textContent = `Answer must be one of: ${validAnswers.join(', ')}`;
        return false;
      } else {
        errorField.textContent = '';
      }
    }
  }

  if (isAssignmentChecked) {
    // Validate Assignment Title
    const assignmentTitle = document.getElementById('assignment_title').value.trim();
    if (!assignmentTitle) {
      alert('Please enter Assignment Title.');
      return false;
    }

    // Validate Assignment Description
    const assignmentDesc = document.getElementById('assignment_desc').value.trim();
    if (!assignmentDesc) {
      alert('Please enter Assignment Description.');
      return false;
    }
  }

  return true;
}
</script>

<?php include('./adminInclude/footer.php'); ?>