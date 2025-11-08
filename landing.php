<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Starlight Hospital</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f8fb;
      color: #333;
      scroll-behavior: smooth;
    }

    /* Navbar */
    nav {
      background: linear-gradient(90deg, #001f3f, #004080);
      color: white;
      padding: 15px 0;
    }
    nav .navbar-brand {
      font-size: 1.8rem;
      font-weight: bold;
      color: white;
    }
    nav .nav-link {
      color: #e0e0e0 !important;
      margin-right: 15px;
      transition: color 0.3s;
    }
    nav .nav-link:hover {
      color: #00bfff !important;
    }

    /* Hero Section */
    .hero {
      background: url('asset/image/hospital-hero.jpg') center/cover no-repeat;
      height: 60vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: white;
      position: relative;
    }
    .hero::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0, 31, 63, 0.6);
    }
    .hero .content {
      position: relative;
      z-index: 2;
    }
    .hero h1 {
      font-size: 3rem;
      font-weight: bold;
    }
    .hero p {
      font-size: 1.2rem;
      margin: 20px 0;
    }
    .btn-cta {
      background-color: #00bfff;
      color: white;
      padding: 12px 30px;
      border-radius: 30px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.3s;
    }
    .btn-cta:hover {
      background-color: #0099cc;
    }

    /* Section Titles */
    .section-title {
      font-size: 2rem;
      color: #001f3f;
      font-weight: bold;
    }

    /* About Section */
    .about-section img {
      border-radius: 10px;
    }

    /* Services Section */
    .service-card {
      background: white;
      border-radius: 10px;
      padding: 25px;
      text-align: center;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }
    .service-card:hover {
      transform: translateY(-5px);
    }

    /* Features Section */
    .features {
      background: #eaf4fc;
      padding: 60px 0;
    }

    /* Testimonials */
    .testimonial {
      background: white;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    /* Contact Section */
    .contact-section {
      background: #001f3f;
      color: white;
      padding: 60px 0;
    }
    .contact-section .form-control {
      border-radius: 5px;
    }
    .footer {
      background: #001a33;
      color: #ccc;
      text-align: center;
      padding: 15px 0;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <a class="navbar-brand" href="#">Starlight Hospital</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
        <span class="navbar-toggler-icon bg-light"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navmenu">
        <ul class="navbar-nav">
          <li class="nav-item"><a href="#about" class="nav-link">About</a></li>
          <li class="nav-item"><a href="#services" class="nav-link">Services</a></li>
          <li class="nav-item"><a href="#vision" class="nav-link">Vision</a></li>
          <li class="nav-item"><a href="#features" class="nav-link">Features</a></li>
          <li class="nav-item"><a href="#testimonials" class="nav-link">Testimonials</a></li>
          <li class="nav-item"><a href="#contact" class="nav-link">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <section class="hero" data-aos="fade-in">
    <div class="content">
      <h1>Compassionate Care, Advanced Medicine</h1>
      <p>Your health, our priority. Schedule your visit today.</p>
      <a href="#contact" class="btn-cta">Book Appointment</a>
    </div>
  </section>

  <!-- About -->
  <section id="about" class="about-section py-5" data-aos="fade-up">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6" data-aos="zoom-in">
          <img src="asset/images/building.png" class="img-fluid" alt="About Hospital">
        </div>
        <div class="col-lg-6" data-aos="fade-left">
          <h2 class="section-title mb-3">Our Commitment to Your Health</h2>
          <p class="lead">At Starlight Hospital, we provide world-class medical services with a focus on compassion and innovation. Our mission is to ensure every patient receives personalized, expert care in a safe and welcoming environment.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Services -->
  <section id="services" class="py-5 bg-light" data-aos="fade-up">
    <div class="container text-center">
      <h2 class="section-title mb-4">Our Services</h2>
      <div class="row g-4">
        <div class="col-md-4" data-aos="fade-right">
          <div class="service-card">
            <h5>Emergency Care</h5>
            <p>24/7 emergency response with advanced trauma facilities and expert medical teams.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="zoom-in">
          <div class="service-card">
            <h5>Cardiology</h5>
            <p>State-of-the-art heart care led by experienced cardiologists and advanced diagnostic tools.</p>
          </div>
        </div>
        <div class="col-md-4" data-aos="fade-left">
          <div class="service-card">
            <h5>Pediatrics</h5>
            <p>Comprehensive care for children with a focus on comfort, safety, and family support.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Vision -->
  <section id="vision" class="py-5" data-aos="fade-right">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 order-lg-1 order-2" data-aos="fade-right">
          <h2 class="section-title mb-3">Our Vision & Mission</h2>
          <p class="lead">Our vision is to become a leader in medical excellence, providing innovative healthcare solutions that transform lives. Our mission is to deliver compassionate, affordable, and top-quality care for every patient.</p>
        </div>
        <div class="col-lg-6 order-lg-2 order-1" data-aos="zoom-in">
          <img src="asset/images/doctor.png" class="img-fluid rounded-4 shadow" alt="Our Vision">
        </div>
      </div>
    </div>
  </section>

  <!-- Features -->
  <section id="features" class="features text-center" data-aos="fade-up">
    <div class="container">
      <h2 class="section-title mb-4">Why Choose Us</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <h5>Modern Equipment</h5>
          <p>Cutting-edge technology and modern facilities for accurate diagnosis and effective treatment.</p>
        </div>
        <div class="col-md-4">
          <h5>Expert Doctors</h5>
          <p>Highly qualified specialists and medical teams with years of experience and dedication.</p>
        </div>
        <div class="col-md-4">
          <h5>Patient-Centered Care</h5>
          <p>We treat every patient with dignity, respect, and individualized attention.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonials -->
  <section id="testimonials" class="py-5 bg-light" data-aos="fade-up">
    <div class="container text-center">
      <h2 class="section-title mb-4">What Our Patients Say</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="testimonial">
            <p>“Exceptional service and caring doctors! I felt valued and supported every step of the way.”</p>
            <small>– Sarah O.</small>
          </div>
        </div>
        <div class="col-md-4">
          <div class="testimonial">
            <p>“Clean environment, professional staff, and world-class treatment. Highly recommend Starlight Hospital.”</p>
            <small>– John M.</small>
          </div>
        </div>
        <div class="col-md-4">
          <div class="testimonial">
            <p>“From admission to discharge, everything was smooth and comfortable. Thank you!”</p>
            <small>– Fatima A.</small>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact" class="contact-section" data-aos="fade-up">
    <div class="container">
      <div class="row g-5">
        <div class="col-md-6">
          <h2 class="section-title text-white mb-3">Get In Touch</h2>
          <p><strong>Address:</strong> 123 Medical Avenue, City Center</p>
          <p><strong>Phone:</strong> +234 800 123 4567</p>
          <p><strong>Email:</strong> info@starlighthospital.com</p>
        </div>
        <div class="col-md-6">
          <form>
            <div class="mb-3">
              <input type="text" class="form-control" placeholder="Your Name" required>
            </div>
            <div class="mb-3">
              <input type="email" class="form-control" placeholder="Your Email" required>
            </div>
            <div class="mb-3">
              <textarea class="form-control" rows="4" placeholder="Your Message"></textarea>
            </div>
            <button type="submit" class="btn btn-light px-4">Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <footer class="footer">
    <p>&copy; 2025 Starlight Hospital. All Rights Reserved | design by G-star.</p>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({ duration: 1000, offset: 100, once: true });
  </script>

</body>
</html>

