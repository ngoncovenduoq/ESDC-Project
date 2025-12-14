<?php
include('./dbConnection.php');
include('./mainInclude/header.php');
$selectedCategory = isset($_GET['category']) ? urldecode($_GET['category']) : '';
$searchKeyword = isset($_GET['search']) ? strtolower(trim($_GET['search'])) : '';

?>
<div class="container-fluid bg-dark">
  <div class="row">
    <img src="./image/coursebanner.png" alt="courses" style="height:500px; width:100%; object-fit:cover;" />
  </div>
</div>

<div class="container mt-5">
  <div class="row">
    <!-- Filter Panel -->
    <div class="col-md-3 mb-4">
      <div class="filter-box">
        <h5 class="mb-3">Filter by Category</h5>
        <form id="filterForm">
          <?php
          $categories = ['C#', 'PHP', 'Python', 'Java'];
          foreach ($categories as $cat) {
            $checked = ($selectedCategory === $cat) ? 'checked' : '';
            echo '<div class="form-check mb-2">
                    <input class="form-check-input category-filter" type="radio" name="category" value="' . $cat . '" id="cat_' . $cat . '" ' . $checked . '>
                    <label class="form-check-label" for="cat_' . $cat . '">' . $cat . '</label>
                  </div>';
          }
          ?>
          <div class="form-check">
            <input class="form-check-input category-filter" type="radio" name="category" value="" id="cat_all" <?= $selectedCategory == '' ? 'checked' : '' ?>>
            <label class="form-check-label" for="cat_all">All</label>
          </div>
        </form>
      </div>
    </div>


    <!-- Course List -->
    <div class="col-md-9">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="mb-0">All Courses</h2>
      <input type="text" id="searchInput" class="form-control w-50" placeholder="Search course name..." value="<?= htmlspecialchars($searchKeyword) ?>">
    </div>

      <div class="row" id="courseList">
        <?php
        $sql = "SELECT * FROM course ORDER BY course_id DESC";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo '
              <div class="col-md-6 mb-4 course-card" data-category="' . $row['category'] . '" data-name="' . strtolower($row['course_name']) . '">
                <div class="card h-100 d-flex flex-column">
                  <img src="' . str_replace('..', '.', $row['course_img']) . '" class="card-img-top" alt="Course Image" />
                  <div class="card-body d-flex flex-column flex-grow-1">
                    <h5 class="card-title">' . $row['course_name'] . '</h5>
                    <p class="card-text flex-grow-1">' . $row['course_desc'] . '</p>
                  </div>
                  <div class="card-footer mt-auto bg-white border-0 text-end">
                    <a class="btn btn-primary text-white font-weight-bolder" href="coursedetails.php?course_id=' . $row['course_id'] . '">Enroll</a>
                  </div>
                </div>
              </div>';
          }          
        }
        ?>
      </div>
    </div>
  </div>
</div>

<?php include('./mainInclude/footer.php'); ?>
