<?php
if (!isset($_SESSION)) {
  session_start();
}

define('TITLE', 'Edit Student');
define('PAGE', 'students');

include('./adminInclude/header.php');
include('../dbConnection.php');

if (!isset($_SESSION['is_admin_login'])) {
  echo "<script> location.href='../index.php'; </script>";
  exit;
}

$row = ['stu_id'=>'', 'stu_name'=>'', 'stu_email'=>'', 'stu_pass'=>'', 'stu_occ'=>''];
$input = ['stu_id'=>'', 'stu_name'=>'', 'stu_email'=>'', 'stu_pass'=>'', 'stu_occ'=>''];
$emailError = '';
$msg = '';

if (isset($_REQUEST['id'])) {
  $id = $_REQUEST['id'];
  $sql = "SELECT * FROM student WHERE stu_id = '$id'";
  $result = $conn->query($sql);
  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $input = $row; // Gán giá trị mặc định từ DB cho form
  }
}

if (isset($_REQUEST['requpdate'])) {
  $sid    = $_REQUEST['stu_id'];
  $sname  = trim($_REQUEST['stu_name']);
  $semail = trim($_REQUEST['stu_email']);
  $spass  = trim($_REQUEST['stu_pass']);
  $socc   = trim($_REQUEST['stu_occ']);

  // Lưu lại dữ liệu người dùng nhập, kể cả ID
  $input = [
    'stu_id' => $sid,
    'stu_name' => $sname,
    'stu_email' => $semail,
    'stu_pass' => $spass,
    'stu_occ' => $socc
  ];

  // Luôn đảm bảo có giá trị stu_id để hiển thị
  $row['stu_id'] = $sid;

  if ($sname == "" || $semail == "" || $spass == "") {
    $msg = '<div class="alert alert-warning mt-2">Please fill all required fields (Name, Email, Password).</div>';
  } else {
    $sql_check_email = "SELECT * FROM student WHERE stu_email = '$semail' AND stu_id != '$sid'";
    $result_check = $conn->query($sql_check_email);

    if ($result_check->num_rows > 0) {
      $emailError = 'Email already exists!';
      $input['stu_email'] = $row['stu_email']; // reset email cũ
    } else {
      $sql_update = "UPDATE student SET 
        stu_name = '$sname',
        stu_email = '$semail',
        stu_pass = '$spass',
        stu_occ = '$socc' 
        WHERE stu_id = '$sid'";

      if ($conn->query($sql_update) === TRUE) {
        $msg = '<div class="alert alert-success mt-2">Updated Successfully.</div>';
        $row = $input;
      } else {
        $msg = '<div class="alert alert-danger mt-2">Unable to Update.</div>';
      }
    }
  }
}
?>

<div class="col-sm-6 mt-5 mx-3 jumbotron">
  <h3 class="text-center">Update Student Details</h3>
  <form action="" method="POST">
    <div class="form-group">
      <label for="stu_id">ID</label>
      <input type="text" class="form-control" id="stu_id" name="stu_id"
      value="<?php echo htmlspecialchars($row['stu_id']); ?>" readonly>
    </div>
    <div class="form-group">
      <label for="stu_name">Name</label>
      <input type="text" class="form-control" id="stu_name" name="stu_name"
        value="<?php echo htmlspecialchars($input['stu_name']); ?>">
    </div>
    <div class="form-group">
      <label for="stu_email">Email</label>
      <input type="text" class="form-control" id="stu_email" name="stu_email"
        value="<?php echo htmlspecialchars($input['stu_email']); ?>">
      <?php if ($emailError != '') {
        echo '<small class="text-danger">' . $emailError . '</small>';
      } ?>
    </div>
    <div class="form-group">
      <label for="stu_pass">Password</label>
      <input type="text" class="form-control" id="stu_pass" name="stu_pass"
        value="<?php echo htmlspecialchars($input['stu_pass']); ?>">
    </div>
    <div class="form-group">
      <label for="stu_occ">Occupation</label>
      <input type="text" class="form-control" id="stu_occ" name="stu_occ"
        value="<?php echo htmlspecialchars($input['stu_occ']); ?>">
    </div>
    <div class="text-center">
      <button type="submit" class="btn btn-danger" name="requpdate">Update</button>
      <a href="students.php" class="btn btn-secondary">Close</a>
    </div>
    <?php echo $msg; ?>
  </form>
</div>

<?php include('./adminInclude/footer.php'); ?>
