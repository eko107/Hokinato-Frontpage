<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Accessories | Wilchat Marketing</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root {
      --primary-color: #ffffff;
      --secondary-color: #f5f5f5;
      --accent-color: #a02727;
      --light-color: #000000;
      --muted-color: #333333;
    }

    body {
      background-color: var(--primary-color);
      color: var(--light-color);
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }

    /* Fixed header */
    .fixed-header{
      position: fixed;
      top:0;
      left:0;
      width:100%;
      z-index: 999;
      background-color: var(--primary-color);
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }

    .navbar-nav .nav-link {
      color: var(--light-color) !important;
      font-weight: 500;
    }

    .navbar-nav .nav-link:hover {
      color: var(--accent-color) !important;
    }

    .navbar-nav .nav-link.active {
      color: var(--accent-color) !important;
    }

    main{ margin-top:130px; padding:40px 0; }

    /* Texture cards */
    .texture-card{
      border-radius:8px;
      overflow:hidden;
      border:1px solid #e6e6e6;
      background:#fff;
      cursor:pointer;
      transition: transform .18s ease, box-shadow .18s ease;
    }
    .texture-card:hover{
      transform: translateY(-6px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }
    .texture-card img{
      width:100%;
      height:250px;
      object-fit:cover;
      display:block;
    }
    .texture-info{
      background: var(--secondary-color);
      color: var(--muted-color);
      padding:10px;
      text-align:left;
      font-weight:600;
      font-size:14px;
    }

    /* Modal styles */
    .modal-content{ border-radius:10px; }
    .detail-label{ font-weight:700; color:var(--accent-color); }

    .modal-body img {
        width: 450px;          /* smaller size */
        height: auto;
        display: block;
        margin: 0 auto 15px;   /* center image and add space below */
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    }

    /* Footer */
    footer{ background:var(--light-color); color:#fff; padding:16px 0; text-align:center; margin-top:50px; }

    @media (max-width:576px){
      .texture-card img{ height:100px; }
      main{ margin-top:110px; padding:20px 0; }
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        filter: invert(1); /* makes arrows visible on light backgrounds */
    }
  </style>
</head>
<body>

  <!-- Navbar -->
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
  <main class="container">
    <h2 class="text-center fw-bold mb-5">Ceilings</h2>

    <div class="row g-4">
      <!-- MANUAL CARDS START -->
      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal1">
          <img src="assets/c1.jpg" alt="Texture 1">
          <div class="texture-info">Aluminum Honeycomb Ceiling Board</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal2">
          <img src="assets/c2.jpg" alt="Texture 1">
          <div class="texture-info">Aluminum Honeycomb Ceiling Board</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal3">
          <img src="assets/c3.jpg" alt="Texture 1">
          <div class="texture-info">Aluminum Honeycomb Ceiling Board</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal4">
          <img src="assets/c4.jpg" alt="Texture 1">
          <div class="texture-info">Aluminum Honeycomb Ceiling Board</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal5">
          <img src="assets/c5.jpg" alt="Texture 1">
          <div class="texture-info">Aluminum Honeycomb Ceiling Board</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal6">
          <img src="assets/c6.jpg" alt="Texture 1">
          <div class="texture-info">Aluminum Honeycomb Ceiling Board</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal7">
          <img src="assets/c7.jpg" alt="Texture 1">
          <div class="texture-info">Aluminum Honeycomb Ceiling Board</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal8">
          <img src="assets/c8.png" alt="Texture 1">
          <div class="texture-info">Aluminum Honeycomb Ceiling Board</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal9">
          <img src="assets/c9.jpg" alt="Texture 1">
          <div class="texture-info">Bamboo Fiber Panel</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal10">
          <img src="assets/c10.jpg" alt="Texture 1">
          <div class="texture-info">Bamboo Fiber Panel</div>
        </div>
      </div>
    </main>


  <!-- MANUAL MODALS START -->
  <!-- Modal 1 -->
<div class="modal fade" id="textureModal1" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Aluminum Honeycomb Ceiling Board</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel1" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/c1.jpg" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c11.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c111.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c1111.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel1" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel1" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Ceiling</p>
          <p><b>Used:</b> Aluminum Honeycomb Ceiling Board</p>
          <p><b>Lights Used:</b> LEDDOWNLIGHT6W</p>
          <p><b>Code:</b> B1</p>
          <p><b>Lights Used 2:</b> GRID LIGHTS 18W</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 2 -->
<div class="modal fade" id="textureModal2" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Aluminum Honeycomb Ceiling Board</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel2" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/c2.jpg" class="d-block w-50"></div>
            <div class="carousel-item active"><img src="assets/c22.png" class="d-block w-50"></div>
            <div class="carousel-item active"><img src="assets/c222.png" class="d-block w-50"></div>
            <div class="carousel-item active"><img src="assets/c2222.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel2" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel2" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Ceiling</p>
          <p><b>Used:</b> Aluminum Honeycomb Ceiling Board</p>
          <p><b>Lights Used:</b> 8mm Strip lights with diffuser</p>
          <p><b>Code:</b> B1</p>
          <p><b>Lights Used 2:</b> Ultra Thin Square Downlight 7w</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 3 -->
<div class="modal fade" id="textureModal3" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Aluminum Honeycomb Ceiling Board</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel3" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/c3.jpg" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c33.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c333.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c3333.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c33333.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel3" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel3" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Ceiling</p>
          <p><b>Used:</b> Aluminum Honeycomb Ceiling Board</p>
          <p><b>Lights Used:</b> LEDDOWNLIGHT6W</p>
          <p><b>Code:</b> B1</p>
          <p><b>Lights Used 2:</b> 8mm Strip Lights</p>
          <p><b>Lights Used 3:</b> Square Cup 5 Spotlight Black 10w</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 4 -->
<div class="modal fade" id="textureModal4" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Aluminum Honeycomb Ceiling Board</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel4" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/c4.jpg" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c44.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c444.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c4444.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c44444.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel4" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel4" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Ceiling</p>
          <p><b>Used:</b> Aluminum Honeycomb Ceiling Board</p>
          <p><b>Lights Used:</b> Grid Lights 18w</p>
          <p><b>Code:</b> B1</p>
          <p><b>Lights Used 2:</b> 8mm strip lights</p>
          <p><b>Lights Used 2:</b> XINGSHANG SINGLE-HEAD SQUARE  DOWNLIGHT 10</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 5 -->
<div class="modal fade" id="textureModal5" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Aluminum Honeycomb Ceiling Board</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel5" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/c5.jpg" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c55.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c555.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c5555.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel5" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel5" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Ceiling</p>
          <p><b>Used:</b> Aluminum Honeycomb Ceiling Board</p>
          <p><b>Lights Used:</b> LEDDOWNLIGHT6W</p>
          <p><b>Code:</b> B1</p>
          <p><b>Lights Used 2:</b> 8mm strip lights</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 6 -->
<div class="modal fade" id="textureModal6" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Aluminum Honeycomb Ceiling Board</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel6" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/c6.jpg" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c66.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c666.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c6666.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel6" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel6" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Ceiling</p>
          <p><b>Used:</b> Aluminum Honeycomb Ceiling Board</p>
          <p><b>Lights Used:</b> LEDDOWNLIGHT6W</p>
          <p><b>Code:</b> B1</p>
          <p><b>Lights Used 2:</b> 8mm strip lights</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 7 -->
<div class="modal fade" id="textureModal7" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Aluminum Honeycomb Ceiling Board</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel7" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/c7.jpg" class="d-block w-50"></div>
            <div class="carousel-item active"><img src="assets/c77.png" class="d-block w-50"></div>
            <div class="carousel-item active"><img src="assets/c777.png" class="d-block w-50"></div>
            <div class="carousel-item active"><img src="assets/c7777.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel7" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel7" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Ceiling</p>
          <p><b>Used:</b> Aluminum Honeycomb Ceiling Board</p>
          <p><b>Lights Used:</b> LEDDOWNLIGHT6W</p>
          <p><b>Code:</b> B1</p>
          <p><b>Lights Used 2:</b> 8mm strip lights</p>
        </div>
      </div>
    </div>
  </div>
</div>

  <!-- Modal 8 -->
<div class="modal fade" id="textureModal8" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Aluminum Honeycomb Ceiling Board</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel8" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/c8.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c88.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel8" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel8" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Ceiling</p>
          <p><b>Used:</b> Aluminum Honeycomb Ceiling Board</p>
          <p><b>Code:</b> B1</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 9 -->
<div class="modal fade" id="textureModal9" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">BAMBOO FIBER PANEL</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel9" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/c9.jpg" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c99.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c999.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel9" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel9" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Ceiling</p>
          <p><b>Used:</b> BAMBOO FIBER PANEL</p>
          <p><b>Lights Used:</b> BG-BF432</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 10 -->
<div class="modal fade" id="textureModal10" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">BAMBOO FIBER PANEL</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel10" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/c10.jpg" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c101.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/c1011.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel10" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel10" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Ceiling</p>
          <p><b>Used:</b> BAMBOO FIBER PANEL</p>
          <p><b>Ceiling Used:</b> Aluminum Honeycomb CeilingBoard</p>
        </div>
      </div>
    </div>
  </div>
</div>

  <!-- Footer -->
  <footer>
    <div class="container">
      <p class="mb-0">© 2025 Wilchat Marketing | All Rights Reserved</p>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
