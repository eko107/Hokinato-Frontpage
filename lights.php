<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lights | Wilchat Marketing</title>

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
    <h2 class="text-center fw-bold mb-5">Lights</h2>

    <div class="row g-4">
      <!-- MANUAL CARDS START -->
      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal1">
          <img src="assets/l1.png" alt="Texture 1">
          <div class="texture-info">BG-BF432</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal2">
          <img src="assets/l2.png" alt="Texture 1">
          <div class="texture-info">BG-BF431</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal3">
          <img src="assets/l3.png" alt="Texture 1">
          <div class="texture-info">BG-BF432</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal4">
          <img src="assets/l4.png" alt="Texture 1">
          <div class="texture-info">BG-BF467</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal5">
          <img src="assets/l5.png" alt="Texture 1">
          <div class="texture-info">BG-BF467</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal6">
          <img src="assets/l6.png" alt="Texture 1">
          <div class="texture-info">BG-BF456</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal7">
          <img src="assets/l7.png" alt="Texture 1">
          <div class="texture-info">BG-BF470</div>
        </div>
      </div>
    </div>
    </main>


  <!-- MANUAL MODALS START -->
  <!-- Modal 1 -->
  <div class="modal fade" id="textureModal1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">BG-BF432</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/l1.png" alt="Texture 1">
          <p><span class="detail-label">Power:</span> 96W STEPLESS DIMMING+REMOTE CONTROL+TUYA SMART SYSTEM+VOICE CONTROL</p>
          <p><span class="detail-label">Input Power:</span> 20W</p>
          <p><span class="detail-label">Type:</span> LIGHTS</p>
          <p><span class="detail-label">Material:</span> IRON+ACRYLIC</p>
          <p><span class="detail-label">Size:</span> DIAMETER 500MM X HEIGHT 90M</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal2" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">BG-BF431</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/l2.png" alt="Texture 1">
          <p><span class="detail-label">Power:</span> 300W STEPLESS DIMMING+REMOTE CONTROL+TUYA SMART SYSTEM+VOICE CONTROL</p>
          <p><span class="detail-label">Input Power:</span> 30W</p>
          <p><span class="detail-label">Type:</span> LIGHTS</p>
          <p><span class="detail-label">Material:</span> IRON+ACRYLIC</p>
          <p><span class="detail-label">Size:</span> L1100mm X W700mm X H90mm</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal3" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">BG-BF432</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/l3.png" alt="Texture 1">
          <p><span class="detail-label">Power:</span> 110W STEPLESS DIMMING+REMOTE CONTROL+TUYA SMART SYSTEM+VOICE CONTROL</p>
          <p><span class="detail-label">Input Power:</span> 20W</p>
          <p><span class="detail-label">Type:</span> LIGHTS</p>
          <p><span class="detail-label">Material:</span> IRON+ACRYLIC</p>
          <p><span class="detail-label">Size:</span> L500 X W500 X H90 MM</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal4" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">BG-BF467</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/l4.png" alt="Texture 1">
          <p><span class="detail-label">Power:</span> 96W THREE COLOR LIGHT+REMOTE CONTROL+APP+VOICE CONTROL</p>
          <p><span class="detail-label">Type:</span> LIGHTS</p>
          <p><span class="detail-label">Material:</span> IRON+ACRYLIC</p>
          <p><span class="detail-label">Size:</span> L500 X W500 X H140 MM</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal5" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">BG-BF467</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/l5.png" alt="Texture 1">
          <p><span class="detail-label">Power:</span> 80W THREE COLOR LIGHT+REMOTE CONTROL+APP+VOICE CONTROL</p>
          <p><span class="detail-label">Type:</span> LIGHTS</p>
          <p><span class="detail-label">Material:</span> IRON+ACRYLIC</p>
          <p><span class="detail-label">Size:</span> DIAMETER 500MM X HEIGHT 140MM</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal6" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">BG-BF456</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/l6.png" alt="Texture 1">
          <p><span class="detail-label">Power:</span> 300W STEPLESS DIMMING+REMOTE CONTROL+TUYA SMART SYSTEM+VOICE CONTROL</p>
          <p><span class="detail-label">Input Power:</span> 30W</p>
          <p><span class="detail-label">Type:</span> LIGHTS</p>
          <p><span class="detail-label">Material:</span> IRON+ACRYLIC</p>
          <p><span class="detail-label">Size:</span> L110 X W700 X H90 MM</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal7" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">BG-BF470</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/l7.png" alt="Texture 1">
          <p><span class="detail-label">Power:</span> 480W THREE COLOR LIGHT+ REMOTE CONTROL + TUYA SMART SYSTEM+VOICE CONTROL</p>
          <p><span class="detail-label">Input Power:</span> 30W</p>
          <p><span class="detail-label">Type:</span> LIGHTS</p>
          <p><span class="detail-label">Material:</span> IRON+ACRYLIC</p>
          <p><span class="detail-label">Size:</span> L1100 X W700 XH120 MM</p>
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
