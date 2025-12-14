<?php
if (!isset($_SESSION)) {
    session_start();
}
include('../dbConnection.php');

// Kiểm tra đăng nhập
if (!isset($_SESSION['is_login'])) {
    echo "<script> location.href='../index.php'; </script>";
    exit;
}

$stuEmail = $_SESSION['stuLogEmail'];
$student_id = $_SESSION['stu_id'];

$lessons = $completed_lessons = [];

if (isset($_GET['course_id'])) {
    $course_id = $_GET['course_id'];

    // [1] Khởi tạo course_progress nếu chưa có
    $checkCourseProgress = "SELECT * FROM course_progress WHERE stu_id='$student_id' AND course_id='$course_id'";
    if ($conn->query($checkCourseProgress)->num_rows == 0) {
        $conn->query("INSERT INTO course_progress (stu_id, course_id, status) VALUES ('$student_id', '$course_id', 'not_started')");
    }

    // [2] Lấy danh sách bài học
    $sql = "SELECT * FROM lesson WHERE course_id = '$course_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $lessons[] = $row;

            $lesson_id = $row['lesson_id'];

            // [3] Khởi tạo lesson_progress nếu chưa có
            $checkLesson = "SELECT * FROM lesson_progress WHERE stu_id='$student_id' AND lesson_id='$lesson_id'";
            if ($conn->query($checkLesson)->num_rows == 0) {
                $conn->query("INSERT INTO lesson_progress (stu_id, lesson_id, course_id, status) 
                              VALUES ('$student_id', '$lesson_id', '$course_id', 'not_started')");
            }
        }
    }

    // [4] Danh sách các bài học đã hoàn thành
    $completed_sql = "SELECT lesson_id FROM lesson_progress 
                      WHERE stu_id = '$student_id' AND course_id = '$course_id' AND status = 'completed'";
    $completed_result = $conn->query($completed_sql);
    while ($row = $completed_result->fetch_assoc()) {
        $completed_lessons[] = $row['lesson_id'];
    }
}

// [5] AJAX xử lý hoàn thành bài học hoặc khóa học
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['lesson_id'])) {
        $lesson_id = $_POST['lesson_id'];
        $course_id = $_POST['course_id'];

        $check = "SELECT * FROM lesson_progress WHERE lesson_id = '$lesson_id' AND stu_id = '$student_id'";
        if ($conn->query($check)->num_rows > 0) {
            $update = "UPDATE lesson_progress SET status = 'completed', completion_date = NOW() 
                       WHERE lesson_id = '$lesson_id' AND stu_id = '$student_id'";
            echo $conn->query($update) ? 'success' : 'error';
        } else {
            $insert = "INSERT INTO lesson_progress (lesson_id, course_id, stu_id, status, completion_date) 
                       VALUES ('$lesson_id', '$course_id', '$student_id', 'completed', NOW())";
            echo $conn->query($insert) ? 'success' : 'error';
        }
        exit;
    }

    if (isset($_POST['complete_course'])) {
        $course_id = $_POST['course_id'];

        $check_lessons = "SELECT lesson_id FROM lesson WHERE course_id = '$course_id'";
        $result = $conn->query($check_lessons);
        $completed = true;

        while ($row = $result->fetch_assoc()) {
            $lesson_id = $row['lesson_id'];
            $check_progress = "SELECT * FROM lesson_progress 
                               WHERE lesson_id = '$lesson_id' AND stu_id = '$student_id' AND status != 'completed'";
            if ($conn->query($check_progress)->num_rows > 0) {
                $completed = false;
                break;
            }
        }

        if ($completed) {
            $update_course = "UPDATE course_progress SET status = 'completed' 
                              WHERE course_id = '$course_id' AND stu_id = '$student_id'";
            echo $conn->query($update_course) ? 'success' : 'error';
        } else {
            echo 'not_completed';
        }
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Watch Course</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <link href="https://fonts.googleapis.com/css?family=Ubuntu" rel="stylesheet">
    <link rel="stylesheet" href="../css/stustyle.css">

</head>
<body>

<div class="d-flex align-items-center justify-content-between py-2 px-4" style="background-color: #2c2f36;">
  <a href="../" class="navbar-brand animated-logo text-white fs-4 fw-bold" style="font-family: 'Ubuntu', sans-serif;">Owlearn</a>

  <a class="nav-link text-warning fw-bold d-flex align-items-center" href="../logout.php">
    <i class="fas fa-sign-out-alt fa-lg mr-2" style="min-width: 20px;"></i>
    <span>Logout</span>
  </a>
</div>


<div class="container-fluid mt-4">
    <div class="row">
        <!-- Video Section  -->
        <div class="col-sm-9 video-container hv-100">
            <video id="videoarea" class="w-100"controls poster="../images/video_cover.png"></video>
        </div>

        <!-- Sidebar Lessons  -->
        <div class="col-sm-3 sidebar">
            <h5>Lessons</h5>
            <ul id="playlist" class="nav flex-column">
                <?php foreach($lessons as $lesson): ?>
                    <?php
                        $lesson_id = $lesson['lesson_id'];
                        $status = in_array($lesson_id, $completed_lessons) ? 'Completed' : 'Complete Lesson';
                        $btnClass = in_array($lesson_id, $completed_lessons) ? 'secondary' : 'success';
                        $disabled = in_array($lesson_id, $completed_lessons) ? 'disabled' : '';
                    ?>
                    <li class="nav-item mb-1" movieurl="<?= $lesson['lesson_link'] ?>" data-lessonid="<?= $lesson_id ?>">
                        <?= $lesson['lesson_name'] ?>
                        <button class="btn btn-<?= $btnClass ?> btn-sm float-right complete-lesson"
                                data-lessonid="<?= $lesson_id ?>" data-courseid="<?= $course_id ?>" <?= $disabled ?>>
                            <?= $status ?>
                        </button>
                    </li>
                <?php endforeach; ?>
            </ul>

            <?php
            if (count($completed_lessons) == count($lessons) && count($lessons) > 0) {
                $courseCheck = "SELECT has_quiz, has_assignment FROM course WHERE course_id = '$course_id'";
                $courseResult = $conn->query($courseCheck);

                if ($courseResult->num_rows > 0) {
                    $courseData = $courseResult->fetch_assoc();
                    $has_quiz = $courseData['has_quiz'];
                    $has_assignment = $courseData['has_assignment'];

                    $quiz_completed = true;
                    if ($has_quiz == 1) {
                        $checkQuiz = "SELECT * FROM student_quiz_result WHERE quiz_id = (
                                        SELECT quiz_id FROM quiz WHERE course_id = '$course_id'
                                    ) AND stu_id = '$student_id'";
                        $quiz_completed = $conn->query($checkQuiz)->num_rows > 0;
                    }

                    $assignment_completed = true;
                    $assignment_id = null;
                    if ($has_assignment == 1) {
                        $assignmentQuery = "SELECT assignment_id FROM assignment WHERE course_id = '$course_id'";
                        $assignRes = $conn->query($assignmentQuery);
                        if ($assignRes->num_rows > 0) {
                            $assignmentRow = $assignRes->fetch_assoc();
                            $assignment_id = $assignmentRow['assignment_id'];

                            $checkAssign = "SELECT * FROM student_assignment_submission 
                                            WHERE assignment_id = '$assignment_id' AND stu_id = '$student_id'";
                            $assignment_completed = $conn->query($checkAssign)->num_rows > 0;
                        } else {
                            $assignment_completed = false;
                        }
                    }

                    $can_complete_course = false;

                    if ($has_quiz == 0 && $has_assignment == 0) {
                        $can_complete_course = true;
                    } elseif ($has_quiz == 1 && $has_assignment == 1 && $quiz_completed && $assignment_completed) {
                        $can_complete_course = true;
                    } elseif ($has_quiz == 1 && $quiz_completed && $has_assignment == 0) {
                        $can_complete_course = true;
                    } elseif ($has_assignment == 1 && $assignment_completed && $has_quiz == 0) {
                        $can_complete_course = true;
                    }

                    ?>
                    <div class="mt-4">
                        <?php if ($has_quiz == 1): ?>
                            <?= $quiz_completed
                                ? '<button class="btn btn-secondary btn-sm w-100 mb-2" disabled>Quiz Completed</button>'
                                : '<a href="quiz.php?course_id='.$course_id.'" class="btn btn-warning btn-sm w-100 mb-2">Take Quiz</a>' ?>
                        <?php endif; ?>

                        <?php if ($has_assignment == 1): ?>
                            <?= $assignment_completed
                                ? '<button class="btn btn-secondary btn-sm w-100 mb-2" disabled>Assignment Submitted</button>'
                                : (
                                    $assignment_id
                                        ? '<a href="submit_assignment.php?assignment_id='.$assignment_id.'&course_id='.$course_id.'" class="btn btn-info btn-sm w-100 mb-2">Take Assignment</a>'
                                        : '<button class="btn btn-secondary btn-sm w-100 mb-2" disabled>Assignment Not Found</button>'
                                ) ?>
                        <?php endif; ?>

                        <?php if ($can_complete_course): ?>
                            <button id="completeCourseBtn" class="btn btn-primary btn-sm w-100 mt-5">✅ Complete Course</button>
                        <?php endif; ?>
                    </div>
                <?php }
            }
            ?>
        </div>
    </div>
</div>


<!-- Scripts -->
<script src="../js/jquery.min.js"></script>
<script src="../js/bootstrap.min.js"></script>
<script>
    // Video load + auto play
    // Video load
    $(document).on('click', '#playlist li', function() {
        var videoUrl = $(this).attr('movieurl');
        $('#videoarea').attr('src', videoUrl);
        $('#videoarea')[0].play(); // Auto play
    });
    // Mark lesson completed
    $(document).on('click', '.complete-lesson', function() {
        var lesson_id = $(this).data('lessonid');
        var course_id = $(this).data('courseid');
        var button = $(this);

        $.post('watchCourse.php', { lesson_id, course_id }, function(response) {
            if (response === 'success') {
                alert('Lesson marked as completed!');
                button.removeClass('btn-success').addClass('btn-secondary').text('Completed').prop('disabled', true);
            } else {
                alert('Error completing lesson');
            }
        });
    });

    // Complete course
    $('#completeCourseBtn').click(function() {
        var course_id = "<?php echo $course_id; ?>";
        $.post('watchCourse.php', { complete_course: true, course_id }, function(response) {
            if (response === 'success') {
                alert('Course completed!');
                window.location.href = 'myCourse.php';
            } else if (response === 'not_completed') {
                alert('Please complete all lessons first!');
            } else {
                alert('Error completing course');
            }
        });
    });

</script>

</body>
</html>
