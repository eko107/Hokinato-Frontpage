<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hokinato</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" />
    
    <style>
    :root {
        --primary-color: #FFFFFF;     /* white background */
        --secondary-color: #DCDCD6;   /* soft light gray (neutral section bg) */
        --accent-color: #EADF2B;      /* bright yellow accent */
        --highlight-color: #2C8E2A;   /* deep green (buttons, hover) */
        --muted-green: #6B8E6D;       /* soft desaturated green */
        --light-green: #A7B39F;       /* pale green tint */
        --text-color: #000000;        /* black text for clarity */
    }

    body {
        background-color: var(--primary-color); /* Set body background to white */
        color: var(--text-color); /* Set text color to black */
        font-family: Arial, sans-serif; /* Set font to Arial */
        margin: 0;
        padding: 0;
        scroll-behavior: smooth;
    }

    main {
        margin-top: 150px;
    }
    
    .fixed-header {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 999; /* keep it on top of everything */
        background-color: var(--muted-green);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2); /* subtle shadow for depth */
        transition: all 0.3s ease;
    }

    .nav-link {
        color: var(--primary-color) !important; /* Set nav link color to black */
        font-weight: 500;
    }

    .nav-link:hover {
        color: var(--accent-color) !important; /* Keep hover color as is */
    }

    main {
        background-color: var(--primary-color);
        color: var(--light-color);
        padding-top: 130px;
    }

    h1, h2, h4 {
        color: var(--text-color);
    }

    p, li {
        color: var(--text-color);
    }

    .carousel-item img {
        height: 400px;
        object-fit: cover;
    }

    .product-video {
        width: 100%;
        height: 350px;
        object-fit: cover;
    }

    .bg-white {
    background-color: var(--primary-color) !important;
    color: var(--light-color);
}

    button, .btn {
        background-color: var(--accent-color);
        color: var(--text-color);
}

/* Cards */
.card {
  background-color: var(--secondary-color);
  color: var(--light-green);
  border: none;
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
  transition: transform 0.3s ease;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}
/* Footer */
footer {
  background-color: #6B8E6D;
  color: #ffffff;
  padding: 5px 0; /* smaller footer height */
}

footer h5,
footer ul li,
footer a {
  color: #ffffff !important; /* ensure headings, list items, and links are all white */
}

footer a {
  color: #cccccc;
  text-decoration: none;
}

footer a:hover {
  color: var(--accent-color);
}

.fade-section {
      opacity: 0;
      transform: translateY(50px);
      transition: opacity 1s ease, transform 1s ease;
    }

    .fade-section.visible {
      opacity: 1;
      transform: translateY(0);
    }

/* Buttons / Active States */
.navbar-toggler-icon {
  background-color: var(--accent-color);
}

.active {
  background-color: var(--accent-color);
  color: var(--light-color) !important;
}
</style>
</head>
<body class="bg-white text-light">
    <!-- Fixed Header -->
    <header class="fixed-header py-2">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="logo-section d-flex align-items-center">
                    <img src="assets/lowgo.png" alt="Hokinato Logo" height="90">
                    <h3 class="mb-0 ms-4">Wilchat Marketing</h3>
                </div>
                <nav class="navbar navbar-expand-lg">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav">
                            <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                            <li class="nav-item"><a class="nav-link" href="projects.php">Projects</a></li>
                            <li class="nav-item"><a class="nav-link" href="textures.php">Textures</a></li>
                            <li class="nav-item"><a class="nav-link" href="grilles.php">Bamboo Grilles</a></li>
                            <li class="nav-item"><a class="nav-link" href="accessories.php">Accessories</a></li>
                            <li class="nav-item"><a class="nav-link" href="lights.php">Lights</a></li>
                            <li class="nav-item"><a class="nav-link" href="ceiling.php">Ceilings</a></li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main style="margin-top: 10px">  <!-- Changed from 80px to 120px -->
        <!-- Company Description and Carousel -->
        <section class="container py-5 fade-section">
            <div class="row">
                <div class="col-md-6 d-flex flex-column justify-content-center">
                    <h1 class="mb-4 fw-bold">Welcome to Wilchat Marketing</h1>
                    <p class="lead">We specialize in providing innovative and high-quality architectural solutions for modern spaces.</p>
                    <p>With a commitment to innovation and quality, Wilchat Marketing is your trusted partner in transforming spaces with advanced materials that make a lasting impact.</p>
                </div>
                <div class="col-md-6">
                    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="assets/pic1.png" class="d-block w-100" alt="Image 1">
                            </div>
                            <div class="carousel-item">
                                <img src="assets/pic2.png" class="d-block w-100" alt="Image 2">
                            </div>
                            <div class="carousel-item">
                                <img src="assets/pic3.png" class="d-block w-100" alt="Image 3">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Products Section -->
        <section id="products" class="py-5 bg-white fade-section">
            <div class="container">
                <h1 class="text-center mb-5 fw-bold">Our Products</h1>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <video class="product-video" autoplay loop muted>
                            <source src="assets/vid1.mp4" type="video/mp4">
                        </video>
                    </div>
                    <div class="col-md-6">
                        <h2 class="text-center mb-5">Carbon Fiberglass Board</h2>
                        <p>Our carbon fiberglass board is a cutting-edge solution for interior wall applications. It's crafted using a blend of high-quality carbon fibers and fiberglass, offering exceptional strength and durability.</p>
                        <ul class="list-unstyled">
                            <li>✓  Made from excellent bamboo carbon</li>
                            <li>✓  Sturdy and durable</li>
                            <li>✓  Formaldehyde-free, Eco-friendly</li>
                            <li>✓  No odor and can purify the air at the same time</li>
                            <li>✓  Water-resistant, fire-retardant, moisture-proof and scratch-resistant</li>
                            <li>✓  Modern design and easy to clean</li>
                            <li>✓  Easy to install</li>
                        </ul>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <video class="product-video" autoplay loop muted>
                            <source src="assets/vid2.mp4" type="video/mp4">
                        </video>
                    </div>
                    <div class="col-md-6">
                        <h2 class="text-center mb-5">Bamboo Fiberglass Panel</h2>
                        <p>Our bamboo fiberglass panels offer a unique combination of natural beauty and robust functionality. These panels feature a core made of renewable bamboo fibers, reinforced with fiberglass for added strength and stability.</p>
                        <ul class="list-unstyled">
                            <li>✓  Made from excellent bamboo’s fiber</li>
                            <li>✓  Sturdy and durable</li>
                            <li>✓  Water-resistant, fire-retardant, moisture-proof and scratch-resistant</li>
                            <li>✓  Modern design and easy to clean</li>
                            <li>✓  Easy to assemble and install</li>
                        </ul>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <video class="product-video" autoplay loop muted>
                            <source src="assets/vid3.mp4" type="video/mp4">
                        </video>
                    </div>
                    <div class="col-md-6">
                        <h2 class="text-center mb-5">Solid Bamboo Grille</h2>
                        <p>Our solid pure bamboo grille is a testament to the beauty and sustainability of bamboo. Sourced from carefully managed forests, each grille is meticulously engineered to showcase the natural elegance and strength of this eco-friendly material.</p>
                        <ul class="list-unstyled">
                            <li>✓  Made from excellent bamboo fiber</li>
                            <li>✓  Sturdy and durable</li>
                            <li>✓  No odor</li>
                            <li>✓  Water-resistant, fire-retardant, moisture-proof and scratch-resistant</li>
                            <li>✓  Modern design and easy to clean</li>
                            <li>✓  Easy to assemble and install</li>
                        </ul>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <video class="product-video" autoplay loop muted>
                            <source src="assets/vid4.mp4" type="video/mp4">
                        </video>
                    </div>
                    <div class="col-md-6">
                        <h2 class="text-center mb-5">Honeycomb Aluminum Ceiling</h2>
                        <p>Our honeycomb aluminum ceiling offers a perfect blend of functionality and aesthetics, ideal for both commercial and residential spaces.</p>
                        <ul class="list-unstyled">
                            <li>✓  Water-resistant and anti-rust</li>
                            <li>✓  Good sound insulation effect, helps reduce temperature</li>
                            <li>✓  Modern design and easy to clean</li>
                            <li>✓  Easy to assemble and install</li>
                            <li>✓  For indoor and outdoor use</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Company Description with Video -->
    <section id="wilchat" class="container py-5 fade-section">
    <div class="row align-items-center">
        <div class="col-md-6 d-flex flex-column justify-content-center">
            <h2 class="fw-bold mb-3">At WILCHAT</h2>
            <p class="lead">We don't just provide exceptional products we deliver comprehensive solutions from concept to completion.</p>
            <p>Our experienced installation team ensures seamless integration of our products into your space, guaranteeing impeccable results that exceed expectations.</p>
        </div>
        <div class="col-md-6">
            <video class="product-video" autoplay loop muted>
                <source src="assets/vid5.mp4" type="video/mp4"> <!-- Replace with your video file path -->
                Your browser does not support the video tag.
            </video>
        </div>
    </div>
    </section>

        <!-- Why Choose Us -->
    <section id="choose" class="py-5 bg-white fade-section">
      <div class="container">
        <h2 class="text-center fw-bold mb-5">Why Choose Us</h2>
        <div class="row g-4">
          <div class="col-md-3 col-6">
            <div class="card text-center p-3">
              <h4>Quality Assurance</h4>
              <p>We ensure the highest quality in all our products and services.</p>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="card text-center p-3">
              <h4>Innovative Design</h4>
              <p>Our designs are modern and tailored to your needs.</p>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="card text-center p-3">
              <h4>Expert Installation</h4>
              <p>Our experienced team ensures seamless integration.</p>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="card text-center p-3">
              <h4>Customer Satisfaction</h4>
              <p>Your satisfaction is always our top priority.</p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

    <!-- Footer -->
    <footer class="text-light me-3 py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Address</h5>
                    <ul class="list-unstyled">
                        <li>Blk. 1, Lot 7, Golden Sun 999 Quezon Road, Dela Paz, San Simon, Pampanga, Philippines</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact Us</h5>
                    <ul class="list-unstyled">
                        <li>Phone: 0962-770-1708</li>
                        <li>Email: wilchatmktg@gmail.com</li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Follow Us</h5>
                    <div class="social-links">
                        <a href="https://www.facebook.com/p/Wilchat-Marketing-100086392830682/" class="text-light me-3"><i class="bi bi-facebook"></i> Facebook</a>
                        <a href="https://www.youtube.com/channel/UCU2ybiHvHkDckQChCquiYhw" class="text-light me-3"><i class="bi bi-youtube"></i> YouTube</a>
                        <a href="https://www.tiktok.com/@hokkinato_wilchat" class="text-light me-3"><i class="bi bi-tiktok"></i> TikTok</a>
                        <a href="wilchatmktg@gmail.com" class="text-light"><i class="bi bi-envelope"></i> Gmail</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Fade-in Script -->
    <script>
    const fadeSections = document.querySelectorAll('.fade-section');
    const observer = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.2 });

    fadeSections.forEach(section => observer.observe(section));
  </script>

</body>
</html>