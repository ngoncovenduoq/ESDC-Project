<?php
if(!isset($_SESSION)){ 
  session_start(); 
}
define('TITLE', 'Dashboard');
define('PAGE', 'dashboard');
include('./adminInclude/header.php'); 
include('../dbConnection.php');

if(isset($_SESSION['is_admin_login'])){
  $adminEmail = $_SESSION['adminLogEmail'];
} else {
  echo "<script> location.href='../index.php'; </script>";
}

// Lấy tổng số khóa học
$sql = "SELECT * FROM course";
$result = $conn->query($sql);
$totalcourse = $result->num_rows;

// Lấy tổng số sinh viên
$sql = "SELECT * FROM student";
$result = $conn->query($sql);
$totalstu = $result->num_rows;

// Lấy tổng số yêu cầu từ bảng course_rq
$sql = "SELECT * FROM course_rq";
$result = $conn->query($sql);
$totalrq = $result->num_rows;
?>

<div class="col-sm-9 mt-5">
  <div class="row mx-5 text-center">
    <div class="col-sm-4 mt-5">
      <div class="card text-white bg-danger mb-3" style="max-width: 18rem;">
        <div class="card-header">Courses</div>
        <div class="card-body">
          <h4 class="card-title">
            <?php echo $totalcourse; ?>
          </h4>
          <a class="btn text-white" href="courses.php">View</a>
        </div>
      </div>
    </div>
    <div class="col-sm-4 mt-5">
      <div class="card text-white bg-success mb-3" style="max-width: 18rem;">
        <div class="card-header">Students</div>
        <div class="card-body">
          <h4 class="card-title">
            <?php echo $totalstu; ?>
          </h4>
          <a class="btn text-white" href="students.php">View</a>
        </div>
      </div>
    </div>
    <div class="col-sm-4 mt-5">
      <div class="card text-white bg-info mb-3" style="max-width: 18rem;">
        <div class="card-header">Requests</div>
        <div class="card-body">
          <h4 class="card-title">
            <?php echo $totalrq; ?>
          </h4>
          <a class="btn text-white" href="course_rq.php">View</a>
        </div>
      </div>
    </div>
  </div>

  <div class="mx-5 mt-5 text-center">
    <p class="bg-dark text-white p-2">Course Requests</p>
    <?php
    $sql = "SELECT * FROM course_rq";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
      echo '<table class="table">
        <thead>
          <tr>
            <th scope="col">Request ID</th>
            <th scope="col">Course ID</th>
            <th scope="col">Student ID</th>
            <th scope="col">Status</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>';

      while($row = $result->fetch_assoc()){
        echo '<tr>';
        echo '<th scope="row">' . (isset($row["rq_id"]) ? $row["rq_id"] : 'N/A') . '</th>';
        echo '<td>' . (isset($row["course_id"]) ? $row["course_id"] : 'N/A') . '</td>';
        echo '<td>' . (isset($row["stu_id"]) ? $row["stu_id"] : 'N/A') . '</td>';
        echo '<td>' . (isset($row["rq_status"]) ? $row["rq_status"] : 'N/A') . '</td>';

        if (isset($row["rq_status"]) && $row["rq_status"] == "pending") {
          echo '<td><form action="" method="POST" class="d-inline">
                  <input type="hidden" name="request_id" value="' . $row["rq_id"] . '">
                  <button type="submit" class="btn btn-success" name="approve" value="Approve">Approve</button>
                </form></td>';
        } else {
          echo '<td><button class="btn btn-secondary" disabled>Already Processed</button></td>';
        }

        echo '</tr>';
      }

      echo '</tbody>
      </table>';
    } else {
      echo "No requests found.";
    }

    if (isset($_POST['approve'])) {
      $request_id = $_POST['request_id'];
      $sql = "UPDATE course_rq SET rq_status = 'approved' WHERE rq_id = '$request_id'";
      if ($conn->query($sql) === TRUE) {
        echo '<meta http-equiv="refresh" content="0;URL=?approved" />';
      } else {
        echo "Unable to approve request.";
      }
    }
    ?>
  </div>
</div>

<?php
include('./adminInclude/footer.php');
?>
