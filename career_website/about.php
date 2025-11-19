<?php
  $current_page = basename($_SERVER['PHP_SELF']); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CareerPath - About</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

</head>
<div id="bgChanger" class="site-background" style="background-image: url('images/background1.jpg'); background-attachment: fixed; background-size: cover; background-position: center;">

  <?php include('includes/navbar.php'); ?>


<!-- Hero Section -->
<section class="hero py-5 text-center">
  <div class="container">
    <h1 class="fw-bold mb-3">About Our Career Counseling Services</h1>
    <p class="lead mb-4">Empowering students and professionals to achieve their dreams through personalized guidance and expert advice.</p>
    <a href="inquiry.php" class="btn btn-primary btn-lg">Start Your Career Journey</a>
  </div>
</section>

<!-- Company Overview -->
<section class="py-5">
  <div class="container">
    <div class="about-text p-4 rounded shadow">
      <h2 class="fw-bold mb-3">Company Overview</h2>
      <p>Founded with a mission to empower students and professionals, CareerPath has been guiding individuals to make informed career decisions for over a decade. We combine expert knowledge, modern assessment tools, and personalized counseling to help clients discover their strengths, interests, and true potential.

Our team of experienced career consultants works closely with students, graduates, and working professionals, offering one-on-one guidance tailored to each individual’s aspirations. From selecting the right education path to skill enhancement and interview preparation, CareerPath provides holistic support for every stage of your career journey.

At CareerPath, we believe that the right guidance can transform ambition into achievement. Our commitment is to help every client identify opportunities, set realistic goals, and achieve long-term success in their chosen field.</p>
    </div>
  </div>
</section>

<!-- Mission & Vision -->
<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-6">
        <div class="about-text p-4 rounded shadow">
          <h2 class="fw-bold mb-3">Our Mission</h2>
          <p>To empower individuals with the insights, tools, and confidence to choose the right career paths that align with their skills and passions.</p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="about-text p-4 rounded shadow">
          <h2 class="fw-bold mb-3">Our Vision</h2>
          <p>To create a world where career decisions are guided by knowledge, skill, and passion, not confusion or external pressure.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Team Section -->
<section class="py-5">
  <div class="container">
    <h2 class="text-center fw-bold mb-5">Meet Our Expert Team</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="team-card rounded shadow overflow-hidden">
          <img src="images/team1.jpg" alt="Expert 1" class="team-img img-fluid">
          <div class="team-text p-3">
            <h5 class="fw-bold">Dr. Ramesh Sharma</h5>
            <p>Senior Career Consultant with 15+ years of experience guiding students in STEM and Management streams.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="team-card rounded shadow overflow-hidden">
          <img src="images/team2.jpg" alt="Expert 2" class="team-img img-fluid">
          <div class="team-text p-3">
            <h5 class="fw-bold">Ms. Priya Mehta</h5>
            <p>Expert in skill assessment and career strategy, helping professionals discover new opportunities.</p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="team-card rounded shadow overflow-hidden">
          <img src="images/team3.jpg" alt="Expert 3" class="team-img img-fluid">
          <div class="team-text p-3">
            <h5 class="fw-bold">Mr. Anjali Verma</h5>
            <p>Specialist in resume building and interview coaching with hands-on industry insights.and much more..!</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA / Inquiry Section -->
<section class="cta-inquiry py-5 text-center">
  <div class="container">
    <h2 class="fw-bold mb-3">Start Your Career Journey Today</h2>
    <p class="mb-4">Reach out to our expert consultants and take the first step towards a successful career.</p>
    <a href="inquiry.php" class="btn btn-primary btn-lg">Submit an Inquiry</a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>



  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</div>
</html>
