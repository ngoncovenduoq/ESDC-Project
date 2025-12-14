<?php
define('TITLE', 'Course Statistics');
define('PAGE', 'coursestats');
include('../dbConnection.php');
include('./adminInclude/header.php');

$course_id = "";
$start_date = "";
$end_date = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $course_id = $_POST['course_id'] ?? "";
  $start_date = $_POST['start_date'] ?? "";
  $end_date = $_POST['end_date'] ?? "";
}
?>

<div class="container">
  <h2 class="text-center my-4">Course Statistics Report</h2>
  <form method="post" action="">
    <div class="form-row align-items-center justify-content-center mb-3">
      <!-- Chọn khóa học -->
      <div class="col-auto">
        <label for="course_id" class="col-form-label">Select Course:</label>
      </div>
      <div class="col-auto">
        <select class="form-control form-control-sm" name="course_id" id="course_id" required>
          <option value="">-- Select Course --</option>
          <?php
          $courseSQL = "SELECT course_id, course_name FROM course";
          $courseResult = $conn->query($courseSQL);
          while ($course = $courseResult->fetch_assoc()) {
            $selected = (isset($course_id) && $course_id == $course['course_id']) ? "selected" : "";
            echo "<option value='{$course['course_id']}' $selected>{$course['course_name']}</option>";
          }
          ?>
        </select>
      </div>

      <!-- Ngày bắt đầu -->
      <div class="col-auto">
        <label for="start_date" class="col-form-label">From:</label>
      </div>
      <div class="col-auto">
        <input type="date" name="start_date" id="start_date" class="form-control form-control-sm" 
              value="<?php echo isset($start_date) ? $start_date : ''; ?>">
      </div>

      <!-- Ngày kết thúc -->
      <div class="col-auto">
        <label for="end_date" class="col-form-label">To:</label>
      </div>
      <div class="col-auto">
        <input type="date" name="end_date" id="end_date" class="form-control form-control-sm" 
              value="<?php echo isset($end_date) ? $end_date : ''; ?>">
      </div>

      <!-- Nút submit -->
      <div class="col-auto">
        <input type="submit" class="btn btn-primary btn-sm" value="Generate Report">
      </div>
    </div>
  </form>


  <?php
  if (!empty($course_id)) {
    $whereDate = "";
    if (!empty($start_date) && !empty($end_date)) {
      $whereDate = "AND rq_date BETWEEN '$start_date' AND '$end_date'";
    }

    // Tổng sinh viên đăng ký (đã được duyệt)
    $totalSQL = "SELECT COUNT(*) AS total FROM course_rq WHERE course_id = '$course_id' AND rq_status='approved' $whereDate";
    $totalResult = $conn->query($totalSQL);
    $total = $totalResult->fetch_assoc()['total'] ?? 0;

    // Đã hoàn thành
    $completedSQL = "SELECT COUNT(*) AS completed FROM course_progress WHERE course_id = '$course_id' AND status = 'completed'";
    $completedResult = $conn->query($completedSQL);
    $completed = $completedResult->fetch_assoc()['completed'] ?? 0;

    // Chưa hoàn thành
    $incomplete = $total - $completed;

    echo '
    <div class="mt-5">
      <h4 class="text-center">Report for Selected Course</h4>
      <table class="table table-bordered mt-3">
        <tr>
          <th>Total Enrolled Students</th>
          <td>' . $total . '</td>
        </tr>
        <tr>
          <th>Students Completed</th>
          <td>' . $completed . '</td>
        </tr>
        <tr>
          <th>Students Not Completed</th>
          <td>' . $incomplete . '</td>
        </tr>
      </table>
    </div>
    ';
  }
  ?>
</div>

<?php include('./adminInclude/footer.php'); ?>
