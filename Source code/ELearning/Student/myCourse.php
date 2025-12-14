<?php
if (!isset($_SESSION)) {
  session_start();
}
define('TITLE', 'My Courses');
define('PAGE', 'mycourse');
include('./stuInclude/header.php');
include_once('../dbConnection.php');

if (isset($_SESSION['is_login'])) {
  $stuLogEmail = $_SESSION['stuLogEmail'];

  $stuSql = "SELECT stu_id FROM student WHERE stu_email = '$stuLogEmail'";
  $stuResult = $conn->query($stuSql);
  if ($stuResult->num_rows > 0) {
    $stuRow = $stuResult->fetch_assoc();
    $stu_id = $stuRow['stu_id'];
  } else {
    echo "<p class='text-danger'>Student not found.</p>";
    exit;
  }
} else {
  echo "<script> location.href='../index.php'; </script>";
  exit;
}
?>

<div class="container mt-5">
  <div class="row">
    <div class="col-12">
      <h4 class="text-center mb-4">Enrolled Courses</h4>
    </div>
    <?php
      $sql = "SELECT c.course_id, c.course_name, c.course_desc, c.course_img, c.course_author, c.category, cr.rq_status
              FROM course_rq cr
              JOIN course c ON cr.course_id = c.course_id
              WHERE cr.stu_id = $stu_id";

      $result = $conn->query($sql);
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
    ?>
      <div class="col-md-6 col-lg-4 mb-4 course-card" data-category="<?php echo $row['category']; ?>" data-name="<?php echo strtolower($row['course_name']); ?>">
        <div class="card h-100 d-flex flex-column shadow-sm">
          <img src="<?php echo str_replace('..', '..', $row['course_img']); ?>" class="card-img-top course-img" alt="Course Image">
          <div class="card-body d-flex flex-column flex-grow-1">
            <h5 class="card-title"><?php echo $row['course_name']; ?></h5>
            <p class="card-text flex-grow-1"><?php echo $row['course_desc']; ?></p>
          </div>
          <div class="card-footer mt-auto bg-white border-0 text-end">
            <?php if ($row['rq_status'] == 'approved') { ?>
              <a class="btn btn-primary text-white font-weight-bolder" href="watchcourse.php?course_id=<?php echo $row['course_id']; ?>">Start Course</a>
            <?php } else { ?>
              <button class="btn btn-secondary text-white font-weight-bolder" disabled>Pending Approval</button>
            <?php } ?>
          </div>
        </div>
      </div>
    <?php 
        }
      } else {
        echo '<div class="col-12"><p class="text-center text-muted">You have not enrolled in any courses yet.</p></div>';
      }
    ?>
    <hr />
  </div>
</div>
</div>

<?php
include('./stuInclude/footer.php');
?>
