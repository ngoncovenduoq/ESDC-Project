<?php
if (!isset($_SESSION)) {
  session_start();
}
define('TITLE', 'Pending Course Requests');
define('PAGE', 'courserequests');
include('./adminInclude/header.php');
include('../dbConnection.php');

if (!isset($_SESSION['is_admin_login'])) {
  echo "<script> location.href='../index.php'; </script>";
  exit;
}

// Xử lý phê duyệt hoặc từ chối
if (isset($_POST['action']) && isset($_POST['rq_id'])) {
  $rq_id = $_POST['rq_id'];
  $new_status = $_POST['action'] == 'approve' ? 'approved' : 'rejected';
  $updateSQL = "UPDATE course_rq SET rq_status = '$new_status' WHERE rq_id = $rq_id";
  $conn->query($updateSQL);
}
?>

<div class="col-sm-9 mt-5">
  <p class="bg-dark text-white p-2">Pending Course Enrollment Requests</p>

  <?php
  $sql = "SELECT cr.rq_id, s.stu_email, c.course_name, cr.rq_status
          FROM course_rq cr
          JOIN student s ON cr.stu_id = s.stu_id
          JOIN course c ON cr.course_id = c.course_id
          WHERE cr.rq_status = 'pending'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    echo '
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>#</th>
          <th>Student Email</th>
          <th>Course Name</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>';

    $count = 1;
    while ($row = $result->fetch_assoc()) {
      echo '
        <tr>
          <td>' . $count++ . '</td>
          <td>' . $row['stu_email'] . '</td>
          <td>' . $row['course_name'] . '</td>
          <td><span class="badge badge-warning">' . ucfirst($row['rq_status']) . '</span></td>
          <td>
            <form method="post" class="d-inline">
              <input type="hidden" name="rq_id" value="' . $row['rq_id'] . '"/>
              <button type="submit" name="action" value="approve" class="btn btn-success btn-sm">Approve</button>
              <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">Reject</button>
            </form>
          </td>
        </tr>';
    }

    echo '</tbody></table>';
  } else {
    echo "<div class='alert alert-info'>There are no pending requests.</div>";
  }
  ?>
</div>

</div> <!-- div Row close from header -->
</div> <!-- div Container-fluid close from header -->

<?php
include('./adminInclude/footer.php');
?>
