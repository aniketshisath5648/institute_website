<?php
$current_page = basename($_SERVER['PHP_SELF']);
include('db.php');
$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $mobile = $_POST['mobile'];
  $service = $_POST['service'];
  $msg = $_POST['message'];

  $sql = "INSERT INTO inquiries (name, email, mobile, service, message)
          VALUES ('$name', '$email', '$mobile', '$service', '$msg')";

  if(mysqli_query($conn, $sql)){
    $message = "<div class='alert alert-success'>Thank you! Your inquiry has been submitted successfully.</div>";
  } else {
    $message = "<div class='alert alert-danger'>Error: Unable to submit your inquiry.</div>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CareerPath - Inquiry</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<div id="bgChanger" class="site-background" style="background-image: url('images/background1.jpg'); background-attachment: fixed; background-size: cover; background-position: center;">
<?php include('includes/navbar.php'); ?>

<!-- Hero Section -->
<section class="hero py-5 text-center">
  <div class="container">
    <h1 class="fw-bold mb-3">Get in Touch With Us</h1>
    <p class="lead mb-4">Fill out the form below and our career consultants will reach out to you shortly.</p>
  </div>
</section>

<!-- Inquiry Form -->
<section class="py-5">
  <div class="container">
    <?= $message; ?>
    <div class="form-wrapper mx-auto col-md-6 glass p-4 rounded shadow">
      <h2 class="text-center fw-bold mb-4">Inquiry Form</h2>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control glass-input" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control glass-input" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Mobile Number</label>
          <input type="text" name="mobile" class="form-control glass-input" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Service Interested In</label>
          <select name="service" class="form-select glass-input" required>
            <option value="">-- Select a Service --</option>
            <option>Career Guidance</option>
            <option>Resume Building</option>
            <option>Interview Preparation</option>
            <option>Skill Assessment</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Message</label>
          <textarea name="message" class="form-control glass-input" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary w-100">Submit Inquiry</button>
      </form>
    </div>
  </div>
</section>

<?php include('includes/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</div>
</html>
