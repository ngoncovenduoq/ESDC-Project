<?php 
include_once('../dbConnection.php');
 if(!isset($_SESSION)){ 
   session_start(); 
 } 
 if(isset($_SESSION['is_login'])){
  $stuLogEmail = $_SESSION['stuLogEmail'];
 } 
 // else {
 //  echo "<script> location.href='../index.php'; </script>";
 // }
 if(isset($stuLogEmail)){
  $sql = "SELECT stu_img FROM student WHERE stu_email = '$stuLogEmail'";
  $result = $conn->query($sql);
  $row = $result->fetch_assoc();
  $stu_img = $row['stu_img'];
 }
?>

<!DOCTYPE html>
<html lang="en">

<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <meta http-equiv="X-UA-Compatible" content="ie=edge">
 <title>
  <?php echo TITLE ?>
 </title>
 <!-- Bootstrap CSS -->
 <link rel="stylesheet" href="../css/bootstrap.min.css">

 <!-- Font Awesome CSS -->
 <link rel="stylesheet" href="../css/all.min.css">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css?family=Ubuntu" rel="stylesheet">

 <!-- Custom CSS -->
 <link rel="stylesheet" href="../css/stustyle.css?v=<?= time() ?>">


</head>

<body>
<div class="d-flex align-items-center justify-content-between py-2 px-4" style="background-color: #2c2f36;">
  <a href="../" class="navbar-brand animated-logo text-white fs-4 fw-bold" style="font-family: 'Ubuntu', sans-serif;">Owlearn</a>

  <a class="nav-link text-warning fw-bold d-flex align-items-center" href="../logout.php">
    <i class="fas fa-sign-out-alt fa-lg me-2" style="min-width: 20px;"></i>
    <span>Logout</span>
  </a>
</div>



<!-- Wrapper -->
<div class="d-flex" style="min-height: 100vh;">

  <!-- Sidebar -->
  <div id="sidebar" class="bg-light text-dark p-3" style="width: 250px;">
    <ul class="nav flex-column">
      <li class="nav-item mb-2">
        <a class="nav-link text-dark d-flex align-items-center py-2" href="studentProfile.php">
          <i class="fas fa-user-circle fa-lg" style="margin-right: 1rem; min-width: 24px;"></i>
          <span>My Profile</span>
        </a>
      </li>
      <li class="nav-item mb-2">
        <a class="nav-link text-dark d-flex align-items-center py-2" href="myCourse.php">
          <i class="fas fa-book fa-lg me-3" style="margin-right: 1rem; min-width: 24px;"></i>
          <span>Courses</span>
        </a>
      </li>
      <li class="nav-item mb-2">
        <a class="nav-link text-dark d-flex align-items-center py-2" href="stufeedback.php">
          <i class="fas fa-comment-dots fa-lg me-3" style="margin-right: 1rem; min-width: 24px;"></i>
          <span>Feedback</span>
        </a>
      </li>
      <li class="nav-item mb-2">
        <a class="nav-link text-dark d-flex align-items-center py-2" href="studentChangePass.php">
          <i class="fas fa-lock fa-lg me-3" style="margin-right: 1rem; min-width: 24px;"></i>
          <span>Change Password</span>
        </a>
      </li>
    </ul>
  </div>




