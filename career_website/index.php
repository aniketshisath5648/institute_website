<?php
  $current_page = basename($_SERVER['PHP_SELF']); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CareerPath - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">


</head>
<div id="bgChanger" class="site-background" style="background-image: url('images/background1.jpg'); background-attachment: fixed; background-size: cover; background-position: center;">

<?php include('includes/navbar.php'); ?>
<!-- Hero / Banner Section -->
<section class="hero text-dark py-5" style="background-image: url('/images/hero-career.jpg'); background-size: cover; background-position: center;">
  <div class="container text-center">
    <h1 class="fw-bold mb-3">Discover Your True Potential</h1>
    <p class="lead mb-4">Empowering students and professionals with personalized career guidance. Achieve your dreams with India’s trusted career consultants.</p>
    <a href="inquiry.php" class="btn btn-primary btn-lg">Start Your Career Journey</a>
  </div>
</section>

<!-- About Preview Section -->
<section class="about-preview py-5">
  <div class="container">
    <div class="row align-items-center about-row">
      
      <!-- Image Column -->
      <div class="col-md-6 mb-4 mb-md-0">
        <div class="about-img-wrapper rounded shadow overflow-hidden">
          <img src="images/hero-career.jpg" alt="Career Guidance" class="img-fluid about-img">
        </div>
      </div>

      <!-- Text Column -->
      <div class="col-md-6">
        <div class="about-text p-4 rounded shadow">
          <h2 class="fw-bold mb-3">About Our Career Counseling Services</h2>
          <p>We provide one-on-one career counseling sessions to help you make informed decisions about your education, skill development, and professional path. Our expert career consultants guide students and young professionals to explore opportunities and identify the best-fit career options. Whether you are looking for <strong>career guidance for students</strong> or personalized advice for professionals, we are here to help.</p>
          <a href="about.php" class="btn btn-outline-primary mt-3">Learn More About Us</a>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- Top Services Section -->
<section class="services py-5">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">Our Top Services</h2>
    <div class="row g-4">

      <!-- Service Card 1 -->
      <div class="col-md-4">
        <div class="service-card h-100 rounded shadow overflow-hidden">
          <img src="images/service3.jpeg" class="card-img-top service-img" alt="Career Assessment">
          <div class="card-body service-text p-3">
            <h5 class="card-title fw-bold">Career Assessment</h5>
            <p class="card-text">Analyze your strengths, interests, and skills with our comprehensive career assessment tools. Start your journey with clarity.</p>
          </div>
        </div>
      </div>

      <!-- Service Card 2 -->
      <div class="col-md-4">
        <div class="service-card h-100 rounded shadow overflow-hidden">
          <img src="images/service2.jpeg" class="card-img-top service-img" alt="Career Counseling">
          <div class="card-body service-text p-3">
            <h5 class="card-title fw-bold">Personalized Counseling</h5>
            <p class="card-text">Receive one-on-one sessions with our expert career consultants to make informed decisions about education and career paths.</p>
          </div>
        </div>
      </div>

      <!-- Service Card 3 -->
      <div class="col-md-4">
        <div class="service-card h-100 rounded shadow overflow-hidden">
          <img src="images/service1.jpeg" class="card-img-top service-img" alt="Resume & Interview">
          <div class="card-body service-text p-3">
            <h5 class="card-title fw-bold">Resume & Interview Coaching</h5>
            <p class="card-text">Enhance your resume and interview skills with our practical guidance and tips from industry professionals.</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- Testimonials Section -->
<section class="testimonials py-5">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">What Our Students Say</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class=" p-3 shadow-sm">
          <p>"Thanks to the guidance I received, I chose the right career path and felt confident during my college admission process. Highly recommend!"</p>
          <h6 class="fw-bold mb-0">Riya Sharma</h6>
          <small>Student, Mumbai</small>
        </div>
      </div>
      <div class="col-md-4">
        <div class=" p-3 shadow-sm">
          <p>"The career assessment helped me understand my strengths and weaknesses. The counselors were supportive and insightful."</p>
          <h6 class="fw-bold mb-0">Aditya Singh</h6>
          <small>Student, Pune</small>
        </div>
      </div>
      <div class="col-md-4">
        <div class=" p-3 shadow-sm">
          <p>"Professional, friendly, and motivating! Their resume and interview coaching helped me land my first job after graduation."</p>
          <h6 class="fw-bold mb-0">Sneha Kapoor</h6>
          <small>Graduate, Delhi</small>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Inquiry Section -->
<section class="cta-inquiry py-5 ">
  <div class="container text-center">
    <h2 class="fw-bold mb-3">Ready to Take the Next Step in Your Career?</h2>
    <p class="mb-4">Connect with our expert career consultants today and start building a future you’ll love. We provide guidance for students and professionals across India.</p>
    <a href="inquiry.php" class="btn btn-light btn-lg">Start Your Career Journey</a>
  </div>
</section>


<?php include 'includes/footer.php'; ?>



  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</div>
</html>














