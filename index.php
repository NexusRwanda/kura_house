<?php
/**
 * Home Page
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/includes/functions.php';

// Get published events
$stmt = $pdo->query("SELECT * FROM events WHERE status = 'published' ORDER BY event_date ASC LIMIT 3");
$events = $stmt->fetchAll();

// Get published projects
$stmt = $pdo->query("SELECT * FROM projects WHERE status = 'published' ORDER BY created_at DESC LIMIT 3");
$projects = $stmt->fetchAll();

// Get team members
$stmt = $pdo->query("SELECT * FROM team_members ORDER BY created_at DESC LIMIT 4");
$teamMembers = $stmt->fetchAll();

// Get website settings
$stmt = $pdo->query("SELECT * FROM settings LIMIT 1");
$settings = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo htmlspecialchars($settings['site_name'] ?? 'KURA - HOUSE'); ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="https://res.cloudinary.com/disrdp2si/image/upload/v1783172676/hero_lybli2.jpg" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

 
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


    <link href="css/bootstrap.min.css" rel="stylesheet">

   
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    
    <!-- Spinner Start -->
    <!-- <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div> -->
    <!-- Spinner End -->


    <!-- Navbar Start -->
    <div class="container-fluid fixed-top px-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="top-bar text-white-50 row gx-0 align-items-center d-none d-lg-flex">
            <div class="col-lg-6 px-5 text-start">
                <small><i class="fa fa-map-marker-alt me-2"></i><?php echo htmlspecialchars($settings['address'] ?? 'Kigali - Rwanda'); ?></small>
                <small class="ms-4"><i class="fa fa-envelope me-2"></i><?php echo htmlspecialchars($settings['email'] ?? 'info@kurahouse.org'); ?></small>
            </div>
            
        </div>

        <nav class="navbar navbar-expand-lg navbar-dark py-lg-0 px-lg-5 wow fadeIn" data-wow-delay="0.1s">
            <a href="index.php" class="navbar-brand ms-4 ms-lg-0">
                <h1 class="fw-bold text-primary m-0">KURA<span class="text-white">HOUSE</span></h1>
            </a>
            <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto p-4 p-lg-0">
                    <a href="index.php" class="nav-item nav-link active">Home</a>
                    <a href="#about" class="nav-item nav-link">About</a>
                    <a href="#events" class="nav-item nav-link">Events</a>
                     <a href="#team" class="nav-item nav-link">team</a>
                   <a href="#projects" class="nav-item nav-link">projects</a>                   
                    <a href="contact.php" class="nav-item nav-link">Contact</a>
                </div>
                <div class="d-none d-lg-flex ms-2">
                    <a  class="btn btn-outline-primary py-2 px-3" href="#donate">
                        Donate Now
                        <div class="d-inline-flex btn-sm-square bg-white text-primary rounded-circle ms-2">
                            <i class="fa fa-arrow-right"></i>
                        </div>
                    </a>
                </div>
            </div>
        </nav>
    </div>
    <!-- Navbar End -->


    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="https://res.cloudinary.com/disrdp2si/image/upload/v1783172681/hero_1_vrewfw.jpg" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-7 pt-5">
                                    <h1 class="display-4 text-white mb-3 animated slideInDown"> WELCOME TO KURAHOUSE RWANDA</h1>
                                    <p class="fs-5 text-white-50 mb-5 animated slideInDown">Providing shelter, education, and care for vulnerable children and youth.</p>
                                    <a class="btn btn-primary py-2 px-3 animated slideInDown" href="">
                                        Learn More
                                        <div class="d-inline-flex btn-sm-square bg-white text-primary rounded-circle ms-2">
                                            <i class="fa fa-arrow-right"></i>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="https://res.cloudinary.com/disrdp2si/image/upload/v1783172676/hero_lybli2.jpg" alt="Image">
                    <div class="carousel-caption">
                        <div class="container">
                            <div class="row justify-content-center">
                                <div class="col-lg-7 pt-5">
                                    <h1 class="display-4 text-white mb-3 animated slideInDown">Hope Lives Here</h1>
                                    <p class="fs-5 text-white-50 mb-5 animated slideInDown">From shelter to skills, we walk with children and youth toward a brighter tomorrow.</p>
                                    <a class="btn btn-primary py-2 px-3 animated slideInDown" href="">
                                        Learn More
                                        <div class="d-inline-flex btn-sm-square bg-white text-primary rounded-circle ms-2">
                                            <i class="fa fa-arrow-right"></i>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
 
    
  <section class="container py-5">
    <div class="row text-center mb-4">
      <h2 class="fw-bold">Who We Are</h2>
      <p class="text-muted"><?php echo htmlspecialchars($settings['about'] ?? 'We provide vulnerable children and youth a safe home, education, and opportunities to grow with dignity.'); ?></p>
    </div>
    <div class="row g-4">
      <div class="col-md-6">
        <div class="icon-box">
          <h4 class="fw-bold">Our Mission</h4>
          <p>To support children and youth affected by poverty, HIV, and trauma by giving them safe shelter, education, and life skills for a hopeful future.</p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="icon-box">
          <h4 class="fw-bold">Our Vision</h4>
          <p>A Rwanda where every child and young mother lives in dignity, free from stigma, empowered to build a brighter tomorrow.</p>
        </div>
      </div>
    </div>
  </section>
   
   
  <section id="about" style="background-image: url('https://res.cloudinary.com/disrdp2si/image/upload/v1783172686/done_w3nd0t.jpg');" class="hero-section">
    <div class="content">
      <h1 style="color: orange;" class="display-4 fw-bold">About Kura House Bethléem</h1>
      <p class="lead">Restoring Dignity and Hope for Children and Youth in Rwanda</p>
    </div>
  </section>


  <!-- What We Do -->
  <section class="bg-light py-5">
    <div class="container">
      <div class="row text-center mb-4">
        <h2 class="fw-bold text-primary">What We Do</h2>
        <p class="text-muted">We create pathways for dignity, healing, and sustainable livelihoods.</p>
      </div>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="icon-box">
            <h5 class="fw-bold"> Safe Shelter</h5>
            <p>Providing temporary housing and life orientation to prepare beneficiaries for stable futures.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="icon-box">
            <h5 class="fw-bold"> Medical & Psychosocial</h5>
            <p>Monitoring treatments, offering counseling, and supporting trauma healing sessions.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="icon-box">
            <h5 class="fw-bold"> Education & Skills</h5>
            <p>Academic tutoring and practical skills like sewing, cooking, and hairdressing.</p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="icon-box">
            <h5 class="fw-bold"> Nutrition Support</h5>
            <p>Daily meals and food security programs through shared farming and family gardens.</p>
          </div>
        </div>
        <div class="col-md-6">
          <div class="icon-box">
            <h5 class="fw-bold"> Income Initiatives</h5>
            <p>Training parents in small trades and crafts to build household resilience.</p>
          </div>
        </div>
      </div>
    </div>
  </section>




  <!-- Impact Section -->
  <section class="py-5" style="background-color: black;">
    <div class="container">
      <div class="row text-center text-white mb-4">
        <h2 class="fw-bold text-primary">Our Impact</h2>
        <p>Touching lives and shaping futures with compassion and dignity.</p>
      </div>
      <div class="row g-4">
        <div class="col-md-3 impact-box">
          <h3 class="fw-bold text-primary">40+</h3>
          <p>Children & Youth Supported</p>
        </div>
        <div class="col-md-3 impact-box">
          <h3 class="fw-bold text-primary">90%</h3>
          <p>Improved Academic Performance</p>
        </div>
        <div class="col-md-3 impact-box">
          <h3 class="fw-bold text-primary">200+</h3>
          <p>Meals Served Monthly</p>
        </div>
        <div class="col-md-3 impact-box">
          <h3 class="fw-bold text-primary">100%</h3>
          <p>Commitment to Dignity & Hope</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Call to Action -->
  <section class="text-center py-5">
    <h2 class="fw-bold text-primary">Join Us in Restoring Dignity</h2>
    <p class="mb-4">Your support can help us expand training, provide medical care, and build a brighter future for vulnerable youth.</p>
    <a href="#donate" class="btn btn-primary btn-lg">Donate Now</a>
    <a href="contact.php" class="btn btn-outline-dark btn-lg">Get Involved</a>
  </section>


    <!-- Service Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <div class="d-inline-block rounded-pill bg-secondary text-primary py-1 px-3 mb-3">What We Do</div>
                <h1 class="display-6 mb-5">Learn More What We Do And Get Involved</h1>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item bg-white text-center h-100 p-4 p-xl-5">
                        <img class="img-fluid mb-4" src="https://res.cloudinary.com/disrdp2si/image/upload/v1783172676/icon-1_o2wzz5.png" alt="">
                        <h4 class="mb-3">Child Education</h4>
                        <p class="mb-4">Tempor ut dolore lorem kasd vero ipsum sit eirmod sit. Ipsum diam justo sed vero dolor duo.</p>
                        <a class="btn btn-outline-primary px-3" href="">
                            Learn More
                            <div class="d-inline-flex btn-sm-square bg-primary text-white rounded-circle ms-2">
                                <i class="fa fa-arrow-right"></i>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item bg-white text-center h-100 p-4 p-xl-5">
                        <img class="img-fluid mb-4" src="https://res.cloudinary.com/disrdp2si/image/upload/v1783172676/icon-2_mnjkcz.png" alt="">
                        <h4 class="mb-3">Medical Treatment</h4>
                        <p class="mb-4">Tempor ut dolore lorem kasd vero ipsum sit eirmod sit. Ipsum diam justo sed vero dolor duo.</p>
                        <a class="btn btn-outline-primary px-3" href="">
                            Learn More
                            <div class="d-inline-flex btn-sm-square bg-primary text-white rounded-circle ms-2">
                                <i class="fa fa-arrow-right"></i>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item bg-white text-center h-100 p-4 p-xl-5">
                        <img class="img-fluid mb-4" src="https://res.cloudinary.com/disrdp2si/image/upload/v1783172671/icon-3_an65gb.png" alt="">
                        <h4 class="mb-3">Pure Drinking Water</h4>
                        <p class="mb-4">Tempor ut dolore lorem kasd vero ipsum sit eirmod sit. Ipsum diam justo sed vero dolor duo.</p>
                        <a class="btn btn-outline-primary px-3" href="">
                            Learn More
                            <div class="d-inline-flex btn-sm-square bg-primary text-white rounded-circle ms-2">
                                <i class="fa fa-arrow-right"></i>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->


    <!-- Donate Start -->
    <div id="donate" class="container-fluid donate my-5 py-5" data-parallax="scroll" data-image-src="https://res.cloudinary.com/disrdp2si/image/upload/v1783172672/carousel-2_nxxjba.jpg">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <div class="d-inline-block rounded-pill bg-secondary text-primary py-1 px-3 mb-3">Donate Now</div>
                    <h1 class="display-6 text-white mb-5">Thanks For The Results Achieved With You</h1>
                    <p class="text-white-50 mb-0">Your suppurt at a child.....</p>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    <div class="h-100 bg-white p-5">
                        <form>
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" class="form-control bg-light border-0" id="name" placeholder="Your Name">
                                        <label for="name">Your Name</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="email" class="form-control bg-light border-0" id="email" placeholder="Your Email">
                                        <label for="email">Your Email</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="btn-group d-flex justify-content-around">
                                        <input type="radio" class="btn-check" name="btnradio" id="btnradio1" checked>
                                        <label class="btn btn-light py-3" for="btnradio1">$10</label>

                                        <input type="radio" class="btn-check" name="btnradio" id="btnradio2">
                                        <label class="btn btn-light py-3" for="btnradio2">$20</label>

                                        <input type="radio" class="btn-check" name="btnradio" id="btnradio3">
                                        <label class="btn btn-light py-3" for="btnradio3">$30</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary px-5" style="height: 60px;">
                                        Donate Now
                                        <div class="d-inline-flex btn-sm-square bg-white text-primary rounded-circle ms-2">
                                            <i class="fa fa-arrow-right"></i>
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Donate End -->


    <!-- Team Start -->
    <div id="team" class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <div class="d-inline-block rounded-pill bg-secondary text-primary py-1 px-3 mb-3">Team Members</div>
                <h1 class="display-6 mb-5">Let's Meet With Our Ordinary Soldiers</h1>
            </div>
            <div class="row g-4">
                <?php foreach ($teamMembers as $member): ?>
                <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item position-relative rounded overflow-hidden">
                        <div class="overflow-hidden">
                            <?php if ($member['image']): ?>
                                <img class="img-fluid" src="<?php echo UPLOAD_URL . $member['image']; ?>" alt="<?php echo htmlspecialchars($member['name']); ?>">
                            <?php else: ?>
                                <img class="img-fluid" src="img/team-1.jpg" alt="">
                            <?php endif; ?>
                        </div>
                        <div class="team-text bg-light text-center p-4">
                            <h5><?php echo htmlspecialchars($member['name']); ?></h5>
                            <p class="text-primary"><?php echo htmlspecialchars($member['position'] ?? 'Team Member'); ?></p>
                            <div class="team-social text-center">
                                <?php if ($member['facebook']): ?>
                                    <a class="btn btn-square" href="<?php echo htmlspecialchars($member['facebook']); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                <?php endif; ?>
                                <?php if ($member['instagram']): ?>
                                    <a class="btn btn-square" href="<?php echo htmlspecialchars($member['instagram']); ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                                <?php endif; ?>
                                <?php if ($member['linkedin']): ?>
                                    <a class="btn btn-square" href="<?php echo htmlspecialchars($member['linkedin']); ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <!-- Team End -->

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-white-50 footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h1 class="fw-bold text-primary mb-4">KURA<span class="text-white">HOUSE</span></h1>
                    <p>Kura House non profit organisation</p>
                    <div class="d-flex pt-2">
                        <?php if ($settings['facebook']): ?>
                            <a class="btn btn-square me-1" href="<?php echo htmlspecialchars($settings['facebook']); ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                        <?php endif; ?>
                        <?php if ($settings['facebook']): ?>
                            <a class="btn btn-square me-1" href="<?php echo htmlspecialchars($settings['facebook']); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <?php endif; ?>
                        <?php if ($settings['youtube']): ?>
                            <a class="btn btn-square me-1" href="<?php echo htmlspecialchars($settings['youtube']); ?>" target="_blank"><i class="fab fa-youtube"></i></a>
                        <?php endif; ?>
                        <?php if ($settings['linkedin']): ?>
                            <a class="btn btn-square me-0" href="<?php echo htmlspecialchars($settings['linkedin']); ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-light mb-4">Address</h5>
                    <p><i class="fa fa-map-marker-alt me-3"></i><?php echo htmlspecialchars($settings['address'] ?? 'Kigali - RWANDA'); ?></p>
                    <p><i class="fa fa-phone-alt me-3"></i><?php echo htmlspecialchars($settings['phone'] ?? '+012 345 67890'); ?></p>
                    <p><i class="fa fa-envelope me-3"></i><?php echo htmlspecialchars($settings['email'] ?? 'info@kurahouse.com'); ?></p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-light mb-4">Quick Links</h5>
                    <a class="btn btn-link" href="about.php">About Us</a>
                   
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-light mb-4">Newsletter</h5>
                    <p>Subcribe to our news letter</p>
                    <div class="position-relative mx-auto" style="max-width: 400px;">
                        <input class="form-control bg-transparent w-100 py-3 ps-4 pe-5" type="text" placeholder="Your email">
                        <button type="button" class="btn btn-primary py-2 position-absolute top-0 end-0 mt-2 me-2">SignUp</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid copyright">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a href="#">Kura House</a>, All Right Reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                       
                        Designed By <a href="">Christopher - Saltel</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

    

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



    
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/parallax/parallax.min.js"></script>

    
    <script src="js/main.js"></script>
</body>

</html>
