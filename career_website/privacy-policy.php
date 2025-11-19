<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CareerPath - Privacy Policy</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<div id="bgChanger" class="site-background" style="background-image: url('images/background1.jpg'); background-attachment: fixed; background-size: cover; background-position: center;">
<?php include('includes/navbar.php'); ?>

<!-- Hero Section -->
<section class="hero py-5 text-center">
  <div class="container">
    <h1 class="fw-bold mb-3">Privacy Policy</h1>
    <p class="lead mb-4">Your privacy matters to us. Learn how we handle your data.</p>
  </div>
</section>

<!-- Privacy Cards Section -->
<section class="py-5">
  <div class="container">
    <div class="row g-4">

      <!-- Card 1 -->
      <div class="col-md-6">
        <div class="card privacy-card h-100 shadow-sm p-4">
          <h5 class="fw-bold mb-3">1. Information We Collect</h5>
          <p>We may collect personal details like your name, email, phone number, and messages. Non-personal data such as browser type and IP may also be collected for analytics.</p>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-6">
        <div class="card privacy-card h-100 shadow-sm p-4">
          <h5 class="fw-bold mb-3">2. Use of Information</h5>
          <p>Your information is used to respond to inquiries, provide career guidance, and improve services. We never sell your personal info to third parties for marketing.</p>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-6">
        <div class="card privacy-card h-100 shadow-sm p-4">
          <h5 class="fw-bold mb-3">3. Cookies</h5>
          <p>We use cookies to enhance user experience, track website performance, and provide better content. You can manage cookie settings in your browser.</p>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-md-6">
        <div class="card privacy-card h-100 shadow-sm p-4">
          <h5 class="fw-bold mb-3">4. Data Security</h5>
          <p>We take reasonable steps to protect your data from unauthorized access. However, no online method is 100% secure.</p>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="col-md-6">
        <div class="card privacy-card h-100 shadow-sm p-4">
          <h5 class="fw-bold mb-3">5. Third-Party Services</h5>
          <p>Trusted third-party services for hosting or analytics may be used. We encourage reviewing their privacy policies as well.</p>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="col-md-6">
        <div class="card privacy-card h-100 shadow-sm p-4">
          <h5 class="fw-bold mb-3">6. Children’s Privacy</h5>
          <p>Our website is not intended for children under 13. We do not knowingly collect data from children.</p>
        </div>
      </div>

      <!-- Card 7 -->
      <div class="col-md-6">
        <div class="card privacy-card h-100 shadow-sm p-4">
          <h5 class="fw-bold mb-3">7. Changes to Privacy Policy</h5>
          <p>We may update this policy periodically. Continued use of the site indicates acceptance of changes.</p>
        </div>
      </div>

      <!-- Card 8 -->
      <div class="col-md-6">
        <div class="card privacy-card h-100 shadow-sm p-4">
          <h5 class="fw-bold mb-3">8. Contact</h5>
          <p>For questions regarding this policy, contact us via the inquiry form on our website.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include('includes/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</div>
</html>
