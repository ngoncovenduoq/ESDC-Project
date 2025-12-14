<?php
  include('./dbConnection.php');
  include('./mainInclude/header.php'); 

  if (!isset($_SESSION)) {
    session_start();
  }
  $student_id = isset($_SESSION['stu_id']) ? $_SESSION['stu_id'] : null;

  if(isset($_GET['course_id'])){
    $course_id = $_GET['course_id'];
    $_SESSION['course_id'] = $course_id;
    $sql = "SELECT * FROM course WHERE course_id = '$course_id'";
    $result = $conn->query($sql);
    if($result->num_rows > 0){ 
      while($row = $result->fetch_assoc()){
        ?>
        <div class="container-fluid bg-dark">
          <div class="row">
            <img src="./image/coursebanner.png" alt="courses" style="height:200px; width:100%; object-fit:cover;" />
          </div>
        </div>

        <div class="container my-5">
          <div class="row g-4">
            <div class="col-md-5">
              <div class="card shadow-sm rounded-3 mb-4">
                <img src="<?php echo str_replace('..', '.', $row['course_img']); ?>" class="card-img-top rounded-top" alt="Course Image">
              </div>
              <div class="card shadow-sm p-4 rounded-3">
                <h3 class="mb-3 text-warning"><?php echo $row['course_name']; ?></h3>
                <p class="text-muted"><?php echo $row['course_desc']; ?></p>

                <?php
                  if (!$student_id) {
                    echo '<div class="alert alert-warning mt-3">Please <a href="login.php" class="alert-link">log in</a> to join the course.</div>';
                  } else {
                    $checkStatus = "SELECT * FROM course_rq WHERE stu_id='$student_id' AND course_id='$course_id'";
                    $statusResult = $conn->query($checkStatus);

                    if ($statusResult->num_rows > 0) {
                      $rqRow = $statusResult->fetch_assoc();
                      $rq_status = $rqRow['rq_status'];

                      if ($rq_status == 'pending') {
                        echo '<span class="badge bg-warning text-dark mb-3">Pending Approval</span><br>';
                        echo '<button class="btn btn-outline-secondary" disabled>Waiting for approval</button>';
                      } else if ($rq_status == 'approved') {
                        echo '<span class="badge bg-success mb-3">Enrolled</span><br>';
                        echo '<a href="Student/watchcourse.php?course_id='.$course_id.'" class="btn btn-success">Start Learning</a>';
                      } else {
                        echo '<span class="badge bg-danger mb-3">Denied</span><br>';
                        echo '<button class="btn btn-outline-dark" disabled>Request Denied</button>';
                      }
                    } else {
                      echo '
                        <form method="post">
                          <input type="hidden" name="confirm_join" value="1" />
                          <button type="submit" class="btn btn-primary">Confirm Course Enrollment</button>
                        </form>
                      ';
                    }
                  }
                ?>
              </div>
            </div>

            <div class="col-md-7">
              <?php
                $lessonSQL = "SELECT * FROM lesson WHERE course_id = '$course_id'";
                $lessonResult = $conn->query($lessonSQL);
                if($lessonResult->num_rows > 0){
                  echo '
                    <div class="card shadow-sm p-4 rounded-3 h-100">
                      <h4 class="mb-3 text-dark">Lessons</h4>
                      <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle">
                          <thead class="table-warning">
                            <tr>
                              <th scope="col" style="width: 10%;">#</th>
                              <th scope="col">Lesson Name</th>
                            </tr>
                          </thead>
                          <tbody>';
                          $num = 1;
                          while($row = $lessonResult->fetch_assoc()){
                            echo "<tr><td>$num</td><td>{$row['lesson_name']}</td></tr>";
                            $num++;
                          }
                  echo '
                          </tbody>
                        </table>
                      </div>
                    </div>
                  ';
                } else {
                  echo '<div class="alert alert-info">This course currently has no lessons available.</div>';
                }
              ?>
            </div>
          </div>
        </div>
        <?php
      }
    }
  }

  // Handle course join request
  if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['confirm_join'])) {
    $checkExist = "SELECT * FROM course_rq WHERE stu_id='$student_id' AND course_id='$course_id'";
    $existResult = $conn->query($checkExist);
    if ($existResult->num_rows == 0) {
      $insertRequest = "INSERT INTO course_rq (stu_id, course_id, rq_status) VALUES ('$student_id', '$course_id', 'pending')";
      $conn->query($insertRequest);
      echo "<script>location.reload();</script>";
    }
  }

  // When student starts course, insert into lesson_progress and course_progress
  if (isset($_GET['start_course']) && $_GET['start_course'] == '1') {
    $lessonSQL = "SELECT * FROM lesson WHERE course_id = '$course_id'";
    $lessonResult = $conn->query($lessonSQL);

    // Insert into lesson_progress
    if ($lessonResult->num_rows > 0) {
      while ($lesson = $lessonResult->fetch_assoc()) {
        $lesson_id = $lesson['lesson_id'];
        $insertLessonProgress = "INSERT INTO lesson_progress (stu_id, lesson_id, course_id, status) 
                                 VALUES ('$student_id', '$lesson_id', '$course_id', 'not_started')";
        $conn->query($insertLessonProgress);
      }
    }

    // Insert into course_progress
    $insertCourseProgress = "INSERT INTO course_progress (stu_id, course_id, status) 
                             VALUES ('$student_id', '$course_id', 'not_started')";
    $conn->query($insertCourseProgress);

    // Redirect to course page
    header("Location: Student/watchcourse.php?course_id=$course_id");
    exit;
  }

  include('./mainInclude/footer.php'); 
?>
