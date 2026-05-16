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
    <h2 class="text-center fw-bold mb-5">Accessories</h2>

    <div class="row g-4">
      <!-- MANUAL CARDS START -->
      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal1">
          <img src="assets/a1.png" alt="Texture 1">
          <div class="texture-info">SL-QB08501 + Y2102</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal2">
          <img src="assets/a2.png" alt="Texture 1">
          <div class="texture-info">S202</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal3">
          <img src="assets/a3.png" alt="Texture 1">
          <div class="texture-info">SL-QB08502</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal4">
          <img src="assets/a4.png" alt="Texture 1">
          <div class="texture-info">SL-QB08512</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal5">
          <img src="assets/a5.png" alt="Texture 1">
          <div class="texture-info">SL-QB08203</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal6">
          <img src="assets/a6.png" alt="Texture 1">
          <div class="texture-info">SL-QB08505</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal7">
          <img src="assets/a7.png" alt="Texture 1">
          <div class="texture-info">S126</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal8">
          <img src="assets/a8.png" alt="Texture 1">
          <div class="texture-info">SL-QD1085T+2102</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal9">
          <img src="assets/a9.png" alt="Texture 1">
          <div class="texture-info">SL-QB08515 +5033</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal10">
          <img src="assets/a10.png" alt="Texture 1">
          <div class="texture-info">SL-QB08510</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal11">
          <img src="assets/a011.png" alt="Texture 1">
          <div class="texture-info">SL-QB08511</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal12">
          <img src="assets/a12.png" alt="Texture 1">
          <div class="texture-info">SL-QB08507</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal13">
          <img src="assets/a13.png" alt="Texture 1">
          <div class="texture-info">SL-QB08519</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal14">
          <img src="assets/a14.png" alt="Texture 1">
          <div class="texture-info">SL-QB08506</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal15">
          <img src="assets/a15.png" alt="Texture 1">
          <div class="texture-info">SL-QB08508</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal16">
          <img src="assets/a16.png" alt="Texture 1">
          <div class="texture-info">SL-QB08509</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal17">
          <img src="assets/a17.png" alt="Texture 1">
          <div class="texture-info">ZH-6CM</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal18">
          <img src="assets/a18.png" alt="Texture 1">
          <div class="texture-info">FW9015-1B</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal19">
          <img src="assets/a19.png" alt="Texture 1">
          <div class="texture-info">ZZM003</div>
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
        <h5 class="modal-title">SL-QB08501 + Y2102</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel1" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a1.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a11.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a111.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a1111.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel1" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel1" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Uses:</b> FOR CONNECTING 2 BOARDS (WITH STRIP LIGHT SOCKET) [TO RISE OTHER BOARD LEVEL]</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK/GOLD</p>
          <p><b>Length:</b> 3 METERS</p>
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
        <h5 class="modal-title">M971 (BIG)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel2" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a2.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel2" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel2" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Uses:</b> BASEBOARD</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK/GOLD</p>
          <p><b>Length:</b> 3 METERS</p>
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
        <h5 class="modal-title">SL-QB08502</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel3" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a3.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a33.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a333.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a3333.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel3" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel3" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Uses:</b> TOP CORNER, FOR ENDING OF BOARD</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK/GOLD</p>
          <p><b>Length:</b> 3 METERS</p>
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
        <h5 class="modal-title">SL-QB08512</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel4" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a4.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a44.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a444.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a4444.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel4" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel4" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Uses:</b> FOR CORNERS, OR CONNECTING 2 BOARDS</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK/GOLD</p>
          <p><b>Length:</b> 3 METERS</p>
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
        <h5 class="modal-title">SL-QB08203</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel5" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a5.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a55.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a555.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a5555.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel5" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel5" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Uses:</b> FOR CONNECTING 2 BOARDS</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK/GOLD</p>
          <p><b>Length:</b> 3 METERS</p>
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
        <h5 class="modal-title">SL-QB08505</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel6" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a6.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a66.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a666.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel6" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel6" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Uses:</b> FOR CONNECTING 2 BOARDS (WITH NARROW GAP/SPACE LINE)</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK/GOLD</p>
          <p><b>Length:</b> 3 METERS</p>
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
        <h5 class="modal-title">S126</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel7" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a7.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel7" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel7" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Uses:</b> FOR CONNECTING 2 BOARDS (WITH WIDE GAP/SPACE LINE)</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK/GOLD</p>
          <p><b>Length:</b> 3 METERS</p>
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
        <h5 class="modal-title">SL-QD1085T+2102</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel8" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a8.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a88.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a888.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a8888.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel8" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel8" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Uses:</b> FOR CORNERS, OR CONNECTING 2 BOARDS (WITH STRIP LIGHT SOCKET)</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK/GOLD</p>
          <p><b>Length:</b> 3 METERS</p>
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
        <h5 class="modal-title">SL-QB08515 +5033</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel9" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a9.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a99.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel9" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel9" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Uses:</b> FOR CONNECTING 2 BOARDS (WITH STRIP LIGHT SOCKET) [TO RISE OTHER BOARD LEVEL]</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK/GOLD</p>
          <p><b>Length:</b> 3 METERS</p>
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
        <h5 class="modal-title">SL-QB08510</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel10" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a10.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a101.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel10" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel10" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Uses:</b> FOR CONNECTING 2 BOARDS (SEAMLESS CONNECTION) [NEED FINGER JOINT TRIM]</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK/GOLD</p>
          <p><b>Length:</b> 3 METERS</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 11 -->
<div class="modal fade" id="textureModal11" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">SL-QB08511</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel11" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a011.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a0111.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a01111.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a011111.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel11" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel11" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Uses:</b> FOR CONNECTING 2 BOARDS (WITH THIN LINE) [NEED FINGER JOINT TRIM]</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK/GOLD</p>
          <p><b>Length:</b> 3 METERS</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 12 -->
<div class="modal fade" id="textureModal12" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">SL-QB08507</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel12" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a12.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a121.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a1211.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a12111.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel12" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel12" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Uses:</b> FOR OUTER CORNERS (SOFT/ROUND CORNER)</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK/GOLD</p>
          <p><b>Length:</b> 3 METERS</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 13 -->
<div class="modal fade" id="textureModal13" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">SL-QB08519</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel13" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a13.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a131.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a1311.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a13111.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel13" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel13" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Uses:</b> FOR OUTER CORNERS (HARD CORNER)</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK/GOLD</p>
          <p><b>Length:</b> 3 METERS</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 14 -->
<div class="modal fade" id="textureModal14" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">SL-QB08506</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel14" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a14.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a141.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel14" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel14" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Uses:</b> FOR OUTER CORNERS (DOUBLE CORNER)</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK/GOLD</p>
          <p><b>Length:</b> 3 METERS</p>
        </div>
      </div>
    </div>
  </div>
</div>

  <!-- Modal 15 -->
<div class="modal fade" id="textureModal15" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">SL-QB08508</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel15" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a15.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a151.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a1511.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a15111.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel15" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel15" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Uses:</b> FOR OUTER CORNERS (HARD CORNER) [NEED TO TRIM 45° TO CONNECT]</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK/GOLD</p>
          <p><b>Length:</b> 3 METERS</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 16 -->
<div class="modal fade" id="textureModal16" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">SL-QB08509</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel16" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a16.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a161.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a1611.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a16111.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel16" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel16" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Uses:</b> FOR INNER CORNER</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK/GOLD</p>
          <p><b>Length:</b> 3 METERS</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 17 -->
<div class="modal fade" id="textureModal17" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">ZH-6CM</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel17" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a17.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a171.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a1711.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a17111.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a171111.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel17" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel17" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK</p>
          <p><b>Length:</b> 2.5 METERS</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 18 -->
<div class="modal fade" id="textureModal18" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">FW9015-1B</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel18" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a18.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a181.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/b1811.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel18" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel18" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
          <p><b>Type:</b> Accessories</p>
          <p><b>Available:</b> AVAILABLE</p>
          <p><b>Color:</b> BLACK/WHITE</p>
          <p><b>Length:</b> 3.7 METERS</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal 19 -->
<div class="modal fade" id="textureModal19" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">ZZM003</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="textureCarousel19" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active"><img src="assets/a19.png" class="d-block w-50"></div>
            <div class="carousel-item"><img src="assets/a191.png" class="d-block w-50"></div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#textureCarousel19" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
          <button class="carousel-control-next" type="button" data-bs-target="#textureCarousel19" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
        </div>
        <div class="mt-3">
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
