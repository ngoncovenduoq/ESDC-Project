<?php
if(!isset($_SESSION)){ 
  session_start(); 
}
define('TITLE', 'Add Student');
define('PAGE', 'students');

include('./adminInclude/header.php'); 
include('../dbConnection.php');

if(isset($_SESSION['is_admin_login'])){
  $adminEmail = $_SESSION['adminLogEmail'];
} else {
  echo "<script> location.href='../index.php'; </script>";
}

$emailError = ""; 

if(isset($_REQUEST['newStuSubmitBtn'])){
  // Lấy dữ liệu đầu vào
  $stu_name = trim($_REQUEST['stu_name']);
  $stu_email = trim($_REQUEST['stu_email']);
  $stu_pass = trim($_REQUEST['stu_pass']);
  $stu_occ = trim($_REQUEST['stu_occ']);

  if($stu_name == "" || $stu_email == "" || $stu_pass == "" || $stu_occ == ""){
    $msg = '<div class="alert alert-warning col-sm-6 ml-5 mt-2" role="alert"> Fill All Fields </div>';
  } elseif (!filter_var($stu_email, FILTER_VALIDATE_EMAIL)) {
    $emailError = "Invalid email format";
  } else {
    $checkSql = "SELECT stu_email FROM student WHERE stu_email = '$stu_email'";
    $checkResult = $conn->query($checkSql);

    if ($checkResult->num_rows > 0) {
      $emailError = "Email already exists";
    } else {
      $sql = "INSERT INTO student (stu_name, stu_email, stu_pass, stu_occ) 
              VALUES ('$stu_name', '$stu_email', '$stu_pass', '$stu_occ')";
      if($conn->query($sql) == TRUE){
        $msg = '<div class="alert alert-success col-sm-6 ml-5 mt-2" role="alert"> Student Added Successfully </div>';
        // Reset form values sau khi thêm
        $_POST = array();
      } else {
        $msg = '<div class="alert alert-danger col-sm-6 ml-5 mt-2" role="alert"> Unable to Add Student </div>';
      }
    }
  }
}
?>

<div class="col-sm-6 mt-5  mx-3 jumbotron">
  <h3 class="text-center">Add New Student</h3>
  <form action="" method="POST" enctype="multipart/form-data">
    <div class="form-group">
      <label for="stu_name">Name</label>
      <input type="text" class="form-control" id="stu_name" name="stu_name" required 
            value="<?php if(isset($_POST['stu_name'])) echo $_POST['stu_name']; ?>">
    </div>
    <div class="form-group">
      <label for="stu_email">Email</label>
      <input type="email" class="form-control <?php if(!empty($emailError)) echo 'is-invalid'; ?>" 
            id="stu_email" name="stu_email" required 
            value="<?php if(isset($_POST['stu_email'])) echo $_POST['stu_email']; ?>">
      <?php if(!empty($emailError)) { ?>
        <small class="text-danger"><?php echo $emailError; ?></small>
      <?php } ?>
    </div>
    <div class="form-group">
      <label for="stu_pass">Password</label>
      <input type="text" class="form-control" id="stu_pass" name="stu_pass" required
            value="<?php if(isset($_POST['stu_pass'])) echo $_POST['stu_pass']; ?>">
    </div>
    <div class="form-group">
      <label for="stu_occ">Occupation</label>
      <input type="text" class="form-control" id="stu_occ" name="stu_occ" required
            value="<?php if(isset($_POST['stu_occ'])) echo $_POST['stu_occ']; ?>">
    </div>
    <div class="text-center">
      <button type="submit" class="btn btn-danger" id="newStuSubmitBtn" name="newStuSubmitBtn">Submit</button>
      <a href="students.php" class="btn btn-secondary">Close</a>
    </div>
    <?php if(isset($msg)) {echo $msg; } ?>
  </form>
</div>
</div>  <!-- div Row close from header -->
</div>  <!-- div Conatiner-fluid close from header -->

<?php
include('./adminInclude/footer.php'); 
?>