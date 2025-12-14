$(document).ready(function() {
  $(".card").hover(
    function() {
      $(this)
        .addClass("shadow")
        .css("cursor", "pointer");
    },
    function() {
      $(this).removeClass("shadow");
    }
  );

  // Change Navbar Color on Scroll
  $(window).scroll(function() {
    if ($(window).scrollTop() >= 600) {
      $(".navbar").css("background-color", "#225470");
    } else {
      $(".navbar").css("background-color", "transparent");
    }
  });

  $(function() {
    $("#playlist li").on("click", function() {
      $("#videoarea").attr({
        src: $(this).attr("movieurl")
      });
    });
    $("#videoarea").attr({
      src: $("#playlist li")
        .eq(0)
        .attr("movieurl")
    });
  });
});

$(document).ready(function(){
  $("#testimonial-slider").owlCarousel({
    items: 1,
    margin: 10,
    autoHeight: true,
    autoplay: true,
    loop: true,
    nav: true,
    dots: false
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const searchInput = document.getElementById("searchInput");
  const categoryRadios = document.querySelectorAll(".category-filter");
  const courseCards = document.querySelectorAll(".course-card");

  function filterCourses() {
    const keyword = searchInput.value.toLowerCase().trim();
    const selectedCategory = document.querySelector(".category-filter:checked").value.toLowerCase();

    courseCards.forEach(card => {
      const courseName = card.getAttribute("data-name").toLowerCase();
      const courseCategory = card.getAttribute("data-category").toLowerCase();

      const matchesCategory = !selectedCategory || courseCategory === selectedCategory;
      const matchesName = !keyword || courseName.includes(keyword) || courseCategory.includes(keyword);

      if (matchesCategory && matchesName) {
        card.style.display = "block";
      } else {
        card.style.display = "none";
      }
    });
  }

  filterCourses();

  searchInput.addEventListener("input", filterCourses);
  categoryRadios.forEach(radio => radio.addEventListener("change", filterCourses));
});

// Video load
$(document).on('click', '#playlist li', function() {
  var videoUrl = $(this).attr('movieurl');
  $('#videoarea').attr('src', videoUrl);
});

// Mark lesson completed
$(document).on('click', '.complete-lesson', function() {
  var lesson_id = $(this).data('lessonid');
  var course_id = $(this).data('courseid');
  var button = $(this);

  $.post('watchCourse.php', { lesson_id, course_id }, function(response) {
      if (response === 'success') {
          alert('Lesson marked as completed!');
          button.removeClass('btn-success').addClass('btn-secondary').text('Completed').prop('disabled', true);
      } else {
          alert('Error completing lesson');
      }
  });
});

// Complete course
$('#completeCourseBtn').click(function() {
  var course_id = "<?php echo $course_id; ?>";
  $.post('watchCourse.php', { complete_course: true, course_id }, function(response) {
      if (response === 'success') {
          alert('Course completed!');
          window.location.href = 'myCourse.php';
      } else if (response === 'not_completed') {
          alert('Please complete all lessons first!');
      } else {
          alert('Error completing course');
      }
  });
});// Video load
$(document).on('click', '#playlist li', function() {
    var videoUrl = $(this).attr('movieurl');
    $('#videoarea').attr('src', videoUrl);
});

// Mark lesson completed
$(document).on('click', '.complete-lesson', function() {
    var lesson_id = $(this).data('lessonid');
    var course_id = $(this).data('courseid');
    var button = $(this);

    $.post('watchCourse.php', { lesson_id, course_id }, function(response) {
        if (response === 'success') {
            alert('Lesson marked as completed!');
            button.removeClass('btn-success').addClass('btn-secondary').text('Completed').prop('disabled', true);
        } else {
            alert('Error completing lesson');
        }
    });
});

// Complete course
$('#completeCourseBtn').click(function() {
    var course_id = "<?php echo $course_id; ?>";
    $.post('watchCourse.php', { complete_course: true, course_id }, function(response) {
        if (response === 'success') {
            alert('Course completed!');
            window.location.href = 'myCourse.php';
        } else if (response === 'not_completed') {
            alert('Please complete all lessons first!');
        } else {
            alert('Error completing course');
        }
    });
});