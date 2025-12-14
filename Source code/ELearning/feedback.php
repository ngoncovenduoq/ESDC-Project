<?php
include('./mainInclude/header.php');
include_once('./dbConnection.php');
session_start();

$stu_id = $_SESSION['stu_id'] ?? null;

// Thêm feedback mới
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['f_content'], $stu_id)) {
  $f_content = $conn->real_escape_string($_POST['f_content']);
  $conn->query("INSERT INTO feedback (f_content, stu_id) VALUES ('$f_content', $stu_id)");
}
?>

<!-- Start Students Testimonial -->
<div class="container-fluid mt-5" style="background-color:#fff" id="Feedback">
  <h1 class="text-center p-4">Student Feedback</h1>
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

<!-- Form for submitting feedback -->
<div class="container py-5" style="; border-radius: 10px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);">
  <h2 class="text-center mb-4 ">Submit Your Feedback</h2>

  <?php if ($stu_id): ?>
    <form method="POST" class="mt-5">
      <div class="form-group">
        <label for="f_content">Write your feedback: </label>
        <textarea name="f_content" id="f_content" class="form-control" rows="6" required style="border-radius: 15px; border: 1px solid #ccc; box-shadow: 0 0 5px rgba(0, 0, 0, 0.1); padding: 15px;"></textarea>
      </div>
      <div class="form-group text-center">
        <button type="submit" class="btn btn-warning mt-3" style="border-radius: 25px; padding: 12px 30px; font-size: 16px;">Submit Feedback</button>
      </div>
    </form>
  <?php else: ?>
    <p class="text-center text-muted mt-4">You must be logged in to submit feedback.</p>
  <?php endif; ?>
</div>

<?php include('./mainInclude/footer.php'); ?>


