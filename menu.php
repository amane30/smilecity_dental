<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">

    <!-- Brand -->
    <a class="navbar-brand" href="index.php">
      Smile City Multispeciality Dental Clinic
    </a>

    <!-- Toggle Button -->
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Navbar Links -->
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav ml-auto">

        <li class="nav-item active">
          <a class="nav-link" href="index.php" data-toggle="popover" data-html="true" title="At Smile City Multispeciality Dental Clinic, we are committed to delivering world-class dental care with a gentle and personalized approach. Our clinic is equipped with modern technology and advanced equipment to ensure accurate diagnosis and effective treatment for every patient.

We offer a wide range of dental services including preventive care, cosmetic dentistry, root canal treatment, dental implants, orthodontics, and more — all under one roof. Our experienced team focuses on maintaining the highest standards of hygiene, safety, and patient comfort.

At Smile City, we believe that a healthy smile builds confidence. That’s why we strive to provide painless, affordable, and high-quality dental solutions for patients of all ages.">
          About Us <span class="sr-only">(current)</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="services.php">Services</a>
        </li>

        <li class="nav-item dropdown">
          <!--<a class="nav-link dropdown-toggle" href="#" id="doctorDropdown" role="button"
             data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Doctors & Support Staff
          </a>-->
		 <a class="nav-link dropdown-toggle" href="#" id="doctorDropdown" role="button"
         data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
         data-toggle="tooltip" title="Doctors & Support Staff">
         Team
         </a>
          <div class="dropdown-menu" aria-labelledby="doctorDropdown">
            <a class="dropdown-item" href="about.php">Dr. Virsen J. Patil</a>
            <a class="dropdown-item" href="about2.php">Dr. Aslesha V. Patil</a>
			<a class="dropdown-item" href="support_staff.php">Support Staff</a>
          </div>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="contact.php">Contact</a>
        </li>

        <!-- Google Maps Popover Only -->
        <li class="nav-item">
          <a class="nav-link" href="#" id="mapPopover" data-toggle="popover" data-html="true" title="Our Location"
             data-content='
                <div style="font-size:14px; margin-bottom:5px;">
                  <strong>Smile City Multispeciality Dental Clinic</strong><br>
                  Rajarampuri, 5th lane, kolhapur
                </div>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3769.157201788192!2d73.00723981500058!3d18.518594187442943!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2c17a2e819f4d%3A0xa1b7d1d6a73bb15b!2sSmile%20City%20Multispeciality%20Dental%20Clinic!5e0!3m2!1sen!2sin!4v1600000000000!5m2!1sen!2sin" width="300" height="200" style="border:0;" allowfullscreen="" loading="lazy"></iframe>'
          >
            <i class="fas fa-map-marker-alt"></i> Location
          </a>
        </li>
      </ul>
    </div>

  </div>
</nav>

<!-- JS Scripts -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>

<!-- Font Awesome for Map Icon -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<!-- Initialize Popover Only -->
<script>
$(document).ready(function() {
    function isTouchDevice() {
        return 'ontouchstart' in window || navigator.maxTouchPoints;
    }

    $('#mapPopover').popover({
        html: true,
        placement: 'bottom',
        trigger: isTouchDevice() ? 'click' : 'hover'
    });

    // Close popover when clicking outside
    $(document).on('click touchstart', function (e) {
        if (!$(e.target).closest('#mapPopover').length) {
            $('#mapPopover').popover('hide');
        }
    });
});
</script>


