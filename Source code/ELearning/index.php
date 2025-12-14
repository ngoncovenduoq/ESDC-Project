<?php
  include('./dbConnection.php');
  include('./mainInclude/header.php'); 
?>  

<!-- Video Background -->
<div class="container-fluid remove-vid-marg">
  <div class="vid-parent">
    <video playsinline autoplay muted loop>
      <source src="video/vid.mp4" />
    </video>
    <div class="vid-overlay"></div>
    <div class="vid-content">
      <h1 class="my-content">Welcome to Owlearn</h1>
      <small class="my-content">
        OwlLearn is an interactive platform to help you master programming 
        through step-by-step video tutorials.<br>
        Whether you're a beginner or looking to sharpen your skills,<br>our lessons and projects will guide you.<br>
        Start learning today and build your future in tech!
      </small>
      <br>
      <form action="courses.php" method="GET" class="input-group mt-3">
        <input type="text" class="form-control" name="search" placeholder="Search courses..." aria-label="Search" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
        <button type="submit" class="btn btn-red"><i class="fa fa-search text-white"></i></button>
      </form>
      <?php    
        if (!isset($_SESSION['is_login'])) {
          echo '<a class="btn btn-red mt-3 ripple" href="#" data-toggle="modal" data-target="#stuRegModalCenter">Start Learning Today</a>';
        } else {
          echo '<a class="btn btn-red mt-3" href="student/studentProfile.php">My Profile</a>';
        }
      ?> 
    </div>
  </div>
</div>

<!-- What you'll get -->
<section class="py-3 section-light">
  <div class="container">
    <h2 class="text-center mb-4">What you'll get</h2>
    <div class="row text-center">
      <div class="col-md-3">
        <i class="fas fa-chalkboard-teacher fa-2x mb-2 text-yellow"></i>
        <h5>Expert Instructors</h5>
        <p>Learn from industry professionals</p>
      </div>
      <div class="col-md-3">
        <i class="fas fa-book-open fa-2x mb-2 text-yellow"></i>
        <h5>Course Materials</h5>
        <p>Downloadable content and notes</p>
      </div>
      <div class="col-md-3">
        <i class="fas fa-laptop-code fa-2x mb-2 text-yellow"></i>
        <h5>Hands-on Projects</h5>
        <p>Practice with real-world tasks</p>
      </div>
      <div class="col-md-3">
        <i class="fas fa-certificate fa-2x mb-2 text-yellow"></i>
        <h5>Certificate</h5>
        <p>Get certified after completion</p>
      </div>
    </div>
  </div>
</section>

<!-- Start Students Testimonial -->
<div class="container-fluid" style="background-color:#fdf9f3" id="Feedback">
  <h2 class="text-center p-4">What our Student say</h2>
  <div class="row">
    <div class="col-md-12">
      <div id="testimonial-slider" class="owl-carousel">
        <?php 
          $sql = "SELECT s.stu_name, s.stu_occ, s.stu_img, f.f_content 
                  FROM student AS s 
                  JOIN feedback AS f ON s.stu_id = f.stu_id";
          $result = $conn->query($sql);
          if($result->num_rows > 0) {
            while($row = $result->fetch_assoc()){
              $s_img = $row['stu_img'];
              $n_img = str_replace('../', '', $s_img);
        ?>
          <div class="testimonial">
            <p class="description">
              <?php echo htmlspecialchars($row['f_content']); ?>  
            </p>
            <div class="pic">
              <img src="<?php echo $n_img; ?>" alt=""/>
            </div>
            <div class="testimonial-prof">
              <h4><?php echo htmlspecialchars($row['stu_name']); ?></h4>
              <small><?php echo htmlspecialchars($row['stu_occ']); ?></small>
            </div>
          </div>
        <?php }} ?>
      </div>
    </div>
  </div>
</div>
<!-- End Students Testimonial -->

<!-- Statistics -->
<section class="py-3 bg-dark text-white">
  <div class="container text-center">
    <div class="row">
      <div class="col-6 col-md-3">
        <h4 class="text-yellow mb-1">10K+</h4>
        <small>Students Enrolled</small>
      </div>
      <div class="col-6 col-md-3">
        <h4 class="text-yellow mb-1">500+</h4>
        <small>Courses Available</small>
      </div>
      <div class="col-6 col-md-3">
        <h4 class="text-yellow mb-1">200+</h4>
        <small>Expert Instructors</small>
      </div>
      <div class="col-6 col-md-3">
        <h4 class="text-yellow mb-1">4.8/5</h4>
        <small>Average Rating</small>
      </div>
    </div>
  </div>
</section>

<!-- Popular Categories -->
<div class="container mt-5">
  <h6 class="text-center text-muted">CATEGORIES</h6>
  <h2 class="text-center mb-4">Popular Categories</h2>
  <div class="row text-center">
    <?php
      $categories = [
        ["Java", "java.png", "Java Development"],
        ["Python", "python.png", "Python Development"],
        ["C#", "csharp.png", "C# Development"],
        ["PHP", "php.png", "PHP Development"]
      ];
      foreach ($categories as $cat) {
        echo '
        <div class="col-md-3 mb-4">
          <a href="courses.php?category='.urlencode($cat[0]).'" class="text-decoration-none text-dark">
            <div class="card p-3">
              <img src="image/'.$cat[1].'" alt="'.$cat[0].'" style="height: 50px;" class="mx-auto mb-2">
              <h5>'.$cat[2].'</h5>
              <p>5 Courses</p>
            </div>
          </a>
        </div>';
      }
    ?>
  </div>
</div>

<!-- Recommended Courses -->
<div class="container mt-5">
  <h1 class="text-center">Recommended Courses</h1>
  <div class="row mt-4">
    <?php
      $sql = "SELECT * FROM course ORDER BY RAND() LIMIT 6";
      $result = $conn->query($sql);
      if($result->num_rows > 0){ 
        while($row = $result->fetch_assoc()){
          $course_id = $row['course_id'];
          echo '
          <div class="col-md-4 mb-4">
            <div class="card h-100 d-flex flex-column course-card">
              <div class="position-relative">
                <img src="'.str_replace('..', '.', $row['course_img']).'" class="card-img-top" alt="Course Image">
              </div>
              <div class="card-body d-flex flex-column flex-grow-1">
                <h5 class="card-title">'.$row['course_name'].'</h5>
                <p class="card-text flex-grow-1">'.substr($row['course_desc'], 0, 100).'...</p>
              </div>
              <div class="mt-auto card-footer bg-white border-0 text-end">
                <a class="btn btn-primary text-white font-weight-bolder ripple" href="coursedetails.php?course_id='.$course_id.'">Enroll</a>
              </div>
            </div>
          </div>';
        }
      }
    ?>
  </div>
  <div class="text-center mt-4">
    <a href="courses.php" class="btn btn-yellow">View All Courses</a>
  </div>
</div>

<?php include('./mainInclude/footer.php'); ?>
