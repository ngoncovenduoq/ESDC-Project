<?php
session_start();
include('../dbConnection.php');
define('TITLE', 'Submit Assignment');
define('PAGE', 'assignment');

// Check if logged in
if (!isset($_SESSION['stu_id'])) {
    echo "You need to log in to submit the assignment.";
    exit;
}

$stu_id = $_SESSION['stu_id'];

// Get assignment_id from URL
if (!isset($_GET['assignment_id'])) {
    echo "Assignment not found.";
    exit;
}
$course_id = isset($_GET['course_id']) ? intval($_GET['course_id']) : 0;
$assignment_id = intval($_GET['assignment_id']);

// Fetch assignment details
$assignment_sql = "SELECT * FROM assignment WHERE assignment_id = $assignment_id";
$assignment_result = $conn->query($assignment_sql);

if ($assignment_result->num_rows === 0) {
    echo "Assignment does not exist.";
    exit;
}

$assignment = $assignment_result->fetch_assoc();

// Handle file submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['assignment_file'])) {
    if ($_FILES['assignment_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/assignments/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $originalName = basename($_FILES['assignment_file']['name']);
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);
        $newName = uniqid("assign_", true) . '.' . $extension;
        $targetPath = $uploadDir . $newName;

        if (move_uploaded_file($_FILES['assignment_file']['tmp_name'], $targetPath)) {
            $fileLink = $targetPath;

            // Check if already submitted
            $checkQuery = "SELECT * FROM student_assignment_submission WHERE assignment_id = $assignment_id AND stu_id = $stu_id";
            $checkResult = $conn->query($checkQuery);

            if ($checkResult->num_rows > 0) {
                // Already submitted → Update
                $update = "UPDATE student_assignment_submission SET file_link = '$fileLink', submitted_at = NOW() 
                           WHERE assignment_id = $assignment_id AND stu_id = $stu_id";
                $conn->query($update);
                $message = "✅ Your submission has been updated!";
                $messageType = "success";
            } else {
                // First submission
                $insert = "INSERT INTO student_assignment_submission (assignment_id, stu_id, file_link) 
                           VALUES ($assignment_id, $stu_id, '$fileLink')";
                $conn->query($insert);
                $message = "✅ Assignment submitted successfully!";
                $messageType = "success";
            }

            // ✅ Redirect về khóa học đang học sau khi nộp bài
            header("Location: watchCourse.php?course_id=$course_id");
            exit();
        } else {
            $message = "❌ Error uploading the file.";
            $messageType = "danger";
        }
    } else {
        $message = "❌ Please select a valid file.";
        $messageType = "warning";
    }
}
?>

<?php include('./stuInclude/header.php'); ?>

<div class="container my-5 p-4 shadow bg-white rounded" style="max-width: 700px;">
    <h3 class="mb-3 text-primary">Submit Assignment: <?= htmlspecialchars($assignment['title']) ?></h3>

    <div class="bg-light p-3 rounded mb-4 border">
        <?= nl2br(htmlspecialchars($assignment['description'])) ?>
    </div>

    <?php if (isset($message)): ?>
        <div class="alert alert-<?= $messageType ?>" role="alert">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="assignment_file">📎 Choose your file:</label>
            <input type="file" name="assignment_file" id="assignment_file" class="form-control-file" required>
        </div>
        <button type="submit" class="btn btn-success btn-block mt-3">Submit</button>
    </form>
</div>
</div>

<?php include('./stuInclude/footer.php'); ?>
