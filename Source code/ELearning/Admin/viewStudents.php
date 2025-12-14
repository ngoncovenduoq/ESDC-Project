<?php
session_start();
define('TITLE', 'Students');
define('PAGE', 'students');
include('./adminInclude/header.php');
include('../dbConnection.php');

if (!isset($_SESSION['is_admin_login'])) {
    echo "<script> location.href='../index.php'; </script>";
    exit;
}
?>

<div class="col-sm-9 mt-5"> <!-- Đảm bảo nội dung nằm trong khu vực chính -->
<?php
if (isset($_GET['course_id'])) {
    $course_id = $_GET['course_id'];

    // Lấy danh sách học viên trong khóa học
    $sql = "SELECT student.stu_id, student.stu_name, student.stu_email, course_rq.rq_id, course_rq.rq_status,
                   course_progress.status AS course_status,
                   COUNT(lesson_progress.status) AS completed_lessons,
                   (SELECT COUNT(*) FROM lesson WHERE course_id = '$course_id') AS total_lessons
            FROM student
            JOIN course_rq ON student.stu_id = course_rq.stu_id
            LEFT JOIN course_progress ON student.stu_id = course_progress.stu_id AND course_progress.course_id = '$course_id'
            LEFT JOIN lesson_progress ON student.stu_id = lesson_progress.stu_id AND lesson_progress.course_id = '$course_id' AND lesson_progress.status = 'completed'
            WHERE course_rq.course_id = '$course_id'
            GROUP BY student.stu_id";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo '<p class="bg-dark text-white p-2">List of students in the course</p>
              <table class="table">
                  <thead>
                      <tr>
                          <th>Student ID</th>
                          <th>Name</th>
                          <th>Email</th>
                          <th>Quiz Score</th>
                          <th>View work</th>
                          <th>Learning Progress</th>
                          <th>Course Status</th>
                          <th>Action</th>
                      </tr>
                  </thead>
                  <tbody>';

        while ($row = $result->fetch_assoc()) {
            $stu_id = $row['stu_id'];

            // Lấy điểm quiz mới nhất của học viên trong khóa học này
            $quizScoreSql = "SELECT MAX(score) AS max_score 
                             FROM student_quiz_result 
                             WHERE stu_id = $stu_id AND quiz_id IN 
                                  (SELECT quiz_id FROM quiz WHERE course_id = $course_id)";
            $quizScoreResult = $conn->query($quizScoreSql);
            $quizScore = ($quizScoreResult->num_rows > 0) ? $quizScoreResult->fetch_assoc()['max_score'] : null;

            // Lấy link bài tập nếu có
            $assignmentSql = "SELECT file_link 
                              FROM student_assignment_submission 
                              WHERE stu_id = $stu_id AND assignment_id IN 
                                    (SELECT assignment_id FROM assignment WHERE course_id = $course_id)";
            $assignmentResult = $conn->query($assignmentSql);
            $assignmentLink = ($assignmentResult->num_rows > 0) ? $assignmentResult->fetch_assoc()['file_link'] : null;

            $completed_lessons = $row['completed_lessons'];
            $total_lessons = $row['total_lessons'];
            $learning_progress = $completed_lessons . '/' . $total_lessons;

            $course_status = ($completed_lessons == $total_lessons) ? 'Completed' : 'In Progress';

            echo '<tr>';
            echo '<td>' . $stu_id . '</td>';
            echo '<td>' . $row["stu_name"] . '</td>';
            echo '<td>' . $row["stu_email"] . '</td>';

            // Hiển thị điểm quiz
            echo '<td>';
            echo $quizScore !== null ? $quizScore . ' điểm' : '<span class="text-muted">Not done</span>';
            echo '</td>';

            // Liên kết xem bài làm quiz
            echo '<td>';
            // Lấy danh sách quiz trong khóa học
            $quizSql = "SELECT quiz_id, quiz_title FROM quiz WHERE course_id = '$course_id'";
            $quizResult = $conn->query($quizSql);

            if ($quizResult->num_rows > 0) {
                while ($quizRow = $quizResult->fetch_assoc()) {
                    echo '<a href="viewQuizSubmission.php?stu_id=' . $stu_id . '&quiz_id=' . $quizRow['quiz_id'] . '&course_id=' . $course_id . '" class="btn btn-primary btn-sm mb-1">📄 View quiz: ' . htmlspecialchars($quizRow['quiz_title']) . '</a><br>';
                }
            } else {
                echo "<span class='text-muted'>There are no quizzes for this course yet.</span>";
            }

            // Liên kết tải bài tập nếu có
            if ($assignmentLink) {
                echo '<a href="' . $assignmentLink . '" class="btn btn-secondary btn-sm mt-1" download>📎 Download assignment</a>';
            } else {
                echo '<span class="text-muted">Not submitted</span>';
            }
            echo '</td>';

            // Tiến độ học tập
            echo '<td>' . $learning_progress . '</td>';
            echo '<td>' . $course_status . '</td>';

            // Xử lý hành động duyệt yêu cầu
            echo '<td>';
            if (isset($row["rq_status"]) && $row["rq_status"] == "pending") {
                echo '<form action="" method="POST" class="d-inline">
                        <input type="hidden" name="request_id" value="' . $row["rq_id"] . '">
                        <button type="submit" class="btn btn-success btn-sm" name="approve" value="Approve">Approve</button>
                      </form>';
            } else {
                echo '<button class="btn btn-secondary btn-sm" disabled>Processed</button>';
            }
            echo '</td>';

            echo '</tr>';
        }

        echo '</tbody></table>';
    } else {
        echo "<p class='text-warning mt-3'>There are no students in this course.</p>";
    }
} else {
    echo "<p class='text-danger mt-3'>Không có khóa học được chọn.</p>";
}
?>
</div> <!-- Đóng khu vực nội dung chính -->

<?php
include('./adminInclude/footer.php');
?>