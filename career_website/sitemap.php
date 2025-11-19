<?php
$current_page = basename($_SERVER['PHP_SELF']);
$pages = [
  "Home" => "index.php",
  "About" => "about.php",
  "Services" => "services.php",
  "Inquiry" => "inquiry.php",
  "Terms & Conditions" => "terms.php",
  "Privacy Policy" => "privacy-policy.php"
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CareerPath - Sitemap</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<div id="bgChanger" class="site-background" style="background-image: url('images/background1.jpg'); background-attachment: fixed; background-size: cover; background-position: center;">
<?php include('includes/navbar.php'); ?>

<!-- Hero Section -->
<section class="hero py-5 text-center">
  <div class="container text-black">
    <h1 class="fw-bold mb-3">Sitemap</h1>
    <p class="lead mb-4">Quick links to navigate our website efficiently.</p>
  </div>
</section>

<!-- Sitemap Links -->
<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <?php foreach($pages as $name => $url): ?>
        <div class="col-md-4">
          <div class="sitemap-card p-4 rounded shadow-sm text-center">
            <a href="<?= $url; ?>" class="text-decoration-none fw-bold"><?= $name; ?></a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include('includes/footer.php'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</div>
</html>
