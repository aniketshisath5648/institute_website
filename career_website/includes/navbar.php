<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>


<nav class="navbar navbar-expand-lg navbar-darkfixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold " href="index.php">CareerPath</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link <?php if($current_page == 'index.php'){echo 'active';} ?>" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if($current_page == 'about.php'){echo 'active';} ?>" href="about.php">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if($current_page == 'services.php'){echo 'active';} ?>" href="services.php">Services</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if($current_page == 'inquiry.php'){echo 'active';} ?>" href="inquiry.php">Inquiry</a>
        </li>
        <li class="nav-item">
        <a class="nav-link <?php if($current_page == 'terms.php'){echo 'active';} ?>" href="terms.php">Terms</a>
 
        </li>
         <li class="nav-item">
          <a class="nav-link <?php if($current_page == 'privacy-policy.php'){echo 'active';} ?>" href="privacy-policy.php">Policy</a>
        </li>
         <li class="nav-item">
          <a class="nav-link <?php if($current_page == 'sitemap.php'){echo 'active';} ?>" href="sitemap.php">sitemap</a>
        </li>
   

      </ul>
 
    </div>
  </div>
</nav>
       <a href="https://wa.me/919322756691?text=Hello,%20I%20want%20career%20counseling%20information" 
   class="whatsapp-float" target="_blank">
   <i class="fab fa-whatsapp"></i>
</a>

<div class="darkmode-float" id="darkToggle">
  🌙
</div>

<script>
  const darkToggle = document.getElementById('darkToggle');
  const body = document.body;
  const bgChanger = document.getElementById('bgChanger');


  if (localStorage.getItem('theme') === 'dark') {
    body.classList.add('dark-mode');
    bgChanger.style.backgroundImage = "url('images/darktheme.jpg')";
  }

  darkToggle.addEventListener('click', () => {
    body.classList.toggle('dark-mode');

    if (body.classList.contains('dark-mode')) {
      bgChanger.style.backgroundImage = "url('images/darktheme.jpg')";
      localStorage.setItem('theme', 'dark');
    } else {
      bgChanger.style.backgroundImage = "url('images/background1.jpg')";
      localStorage.setItem('theme', 'light');
    }
  });
</script>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


