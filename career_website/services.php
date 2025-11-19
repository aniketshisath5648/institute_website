<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CareerPath - Services</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<div id="bgChanger" class="site-background" style="background-image: url('images/background1.jpg'); background-attachment: fixed; background-size: cover; background-position: center;">
<?php include('includes/navbar.php'); ?>

<!-- Hero Section -->
<section class="hero py-5 text-center">
  <div class="container">
    <h1 class="fw-bold mb-3">Our Career Counseling Services</h1>
    <p class="lead mb-4">Explore the range of services we offer to help you achieve your professional goals.</p>
  </div>
</section>

<!-- Services Grid -->
<section class="services py-5">
  <div class="container">
    <div class="row g-4">
      <?php
        $services = [
          ["Career Guidance", "Personalized sessions to discover your best career fit.", "images/service3.jpeg"],
          ["Resume Building", "Get professional resume and LinkedIn profile assistance.", "images/service1.jpeg"],
          ["Interview Preparation", "Mock interviews and feedback from experts.", "images/service2.jpeg"],
          ["Skill Assessment", "Evaluate and enhance your skills for your dream job.", "images/service3.jpeg"]
        ];

        foreach ($services as $service) {
          echo '
          <div class="col-md-3">
            <div class="service-card shadow rounded h-100">
              <img src="'.$service[2].'" class="service-img img-fluid" alt="'.$service[0].'">
              <div class="service-text p-3 text-center">
                <h5 class="fw-bold mb-2">'.$service[0].'</h5>
                <p>'.$service[1].'</p>
              </div>
            </div>
          </div>';
        }
      ?>
    </div>
  </div>
</section>

<?php include('includes/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</div>
</html>
