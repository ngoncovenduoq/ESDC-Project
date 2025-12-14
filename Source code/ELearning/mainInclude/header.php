<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    
     <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">

    <!-- Font Awesome CSS -->
    <link rel="stylesheet" type="text/css" href="css/all.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <!-- Student Testimonial Owl Slider CSS -->
    <link rel="stylesheet" type="text/css" href="css/owl.min.css">
    <link rel="stylesheet" type="text/css" href="css/owl.theme.min.css">
    <link rel="stylesheet" type="text/css" href="css/testyslider.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <!-- Custom Style CSS -->
    <link rel="stylesheet" type="text/css" href="./css/style.css" />
    <title>iSchool</title>
  </head>
  <body>
     <!-- Start Nagigation -->
     <nav class="navbar navbar-expand-sm navbar-dark bg-dark fixed-top">
    <div class="container-fluid d-flex justify-content-between align-items-center">
      
    <a href="index.php" class="navbar-brand animated-logo">Owlearn</a>


    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#myMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse w-100" id="myMenu">
      <div class="d-flex justify-content-between align-items-center w-100">
        <ul class="navbar-nav custom-nav">
          <?php
            session_start();
            if (isset($_SESSION['is_login'])) {
              echo '
                <li class="nav-item custom-nav-item">
                  <a href="student/studentProfile.php" class="nav-link">
                    <i class="fas fa-user"></i> My Profile
                  </a>
                </li>';
            }
          ?>
        </ul>

        <ul class="navbar-nav custom-nav">
          <li class="nav-item custom-nav-item"><a href="index.php" class="nav-link">Home</a></li>
          <li class="nav-item custom-nav-item"><a href="courses.php" class="nav-link">Courses</a></li>
          <li class="nav-item custom-nav-item"><a href="feedback.php" class="nav-link">Feedback</a></li>
          <?php
            if (isset($_SESSION['is_login'])) {
              echo '<li class="nav-item custom-nav-item"><a href="logout.php" class="nav-link">Logout</a></li>';
            } else {
              echo '<li class="nav-item custom-nav-item"><a href="#login" class="nav-link" data-toggle="modal" data-target="#stuLoginModalCenter">Login</a></li> <li class="nav-item custom-nav-item"><a href="#signup" class="nav-link" data-toggle="modal" data-target="#stuRegModalCenter">Signup</a></li>';
            }
        ?> 
        </ul>
      </div>
    </div>
  </div>
</nav>

 <!-- End Navigation -->