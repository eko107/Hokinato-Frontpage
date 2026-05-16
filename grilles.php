<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bamboo Grilles | Wilchat Marketing</title>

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
    <h2 class="text-center fw-bold mb-5">Bamboo Grilles</h2>

    <div class="row g-4">
      <!-- MANUAL CARDS START -->
      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal1">
          <img src="assets/b1.png" alt="Texture 1">
          <div class="texture-info">M941 (BIG)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal2">
          <img src="assets/b2.jpg" alt="Texture 1">
          <div class="texture-info">M971 (BIG)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal3">
          <img src="assets/b3.jpg" alt="Texture 1">
          <div class="texture-info">M939 (BIG)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal4">
          <img src="assets/b4.jpg" alt="Texture 1">
          <div class="texture-info">M901 (BIG)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal5">
          <img src="assets/b5.jpg" alt="Texture 1">
          <div class="texture-info">M941 (SMALL)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal6">
          <img src="assets/b6.jpg" alt="Texture 1">
          <div class="texture-info">F602 (SMALL)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal7">
          <img src="assets/b7.jpg" alt="Texture 1">
          <div class="texture-info">F602 (BIG)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal8">
          <img src="assets/b8.jpg" alt="Texture 1">
          <div class="texture-info">M903 (BIG)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal9">
          <img src="assets/b9.jpg" alt="Texture 1">
          <div class="texture-info">M939 (SMALL)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal10">
          <img src="assets/b10.jpg" alt="Texture 1">
          <div class="texture-info">S654 (SMALL)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal11">
          <img src="assets/b11.jpg" alt="Texture 1">
          <div class="texture-info">F607 (SMALL)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal12">
          <img src="assets/b12.jpg" alt="Texture 1">
          <div class="texture-info">M922 (BIG)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal13">
          <img src="assets/b13.jpg" alt="Texture 1">
          <div class="texture-info">F612 (BIG)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal14">
          <img src="assets/b14.jpg" alt="Texture 1">
          <div class="texture-info">S654 (BIG)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal15">
          <img src="assets/b15.jpg" alt="Texture 1">
          <div class="texture-info">F612 (SMALL)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal16">
          <img src="assets/b16.jpg" alt="Texture 1">
          <div class="texture-info">M906 (SMALL)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal17">
          <img src="assets/b17.jpg" alt="Texture 1">
          <div class="texture-info">F604 (SMALL)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal18">
          <img src="assets/b18.jpg" alt="Texture 1">
          <div class="texture-info">M914 (SMALL)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal19">
          <img src="assets/b19.jpg" alt="Texture 1">
          <div class="texture-info">F601 (SMALL)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal20">
          <img src="assets/b20.jpg" alt="Texture 1">
          <div class="texture-info">F613 (SMALL)</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal21">
          <img src="assets/b21.jpg" alt="Texture 1">
          <div class="texture-info">M903 (SMALL)</div>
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
          <h5 class="modal-title">M941 (BIG)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b1.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> M941 (BIG)</p>
          <p><span class="detail-label">Item Code:</span> M941</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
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
          <img src="assets/b2.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> M971 (BIG)</p>
          <p><span class="detail-label">Item Code:</span> M971</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal3" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">M939 (BIG)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b3.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> M939 (BIG)</p>
          <p><span class="detail-label">Item Code:</span> M939</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal4" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">M901 (BIG)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b4.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> M901 (BIG)</p>
          <p><span class="detail-label">Item Code:</span> M901</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal5" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">M941 (SMALL)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b5.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> M941 (SMALL)</p>
          <p><span class="detail-label">Item Code:</span> M941</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal6" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">F602 (SMALL)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b6.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> F602 (SMALL)</p>
          <p><span class="detail-label">Item Code:</span> F602</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal7" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">F602 (BIG)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b7.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> F602 (BIG)</p>
          <p><span class="detail-label">Item Code:</span> F602</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal8" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">M903 (BIG)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b8.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> M903 (BIG)</p>
          <p><span class="detail-label">Item Code:</span> M903</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal9" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">M939 (SMALL)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b9.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> M939 (SMALL)</p>
          <p><span class="detail-label">Item Code:</span> M939</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal10" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">S654 (SMALL)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b10.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> S654 (SMALL)</p>
          <p><span class="detail-label">Item Code:</span> S654</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal11" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">F607 (SMALL)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b11.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> F607 (SMALL)</p>
          <p><span class="detail-label">Item Code:</span> F607</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal12" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">M922 (BIG)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b12.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> M922 (BIG)</p>
          <p><span class="detail-label">Item Code:</span> M922</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal13" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">F612 (BIG)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b13.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> F612 (BIG)</p>
          <p><span class="detail-label">Item Code:</span> F612</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal14" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">S654 (BIG)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b14.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> S654 (BIG)</p>
          <p><span class="detail-label">Item Code:</span> S654</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal15" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">F612 (SMALL)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b15.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> F612 (SMALL)</p>
          <p><span class="detail-label">Item Code:</span> F612</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal16" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">M906 (SMALL)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b16.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> M906 (SMALL)</p>
          <p><span class="detail-label">Item Code:</span> M906</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal17" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">F604 (SMALL)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b17.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> F604 (SMALL)</p>
          <p><span class="detail-label">Item Code:</span> F604</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal18" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">M914 (SMALL)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b18.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> M914 (SMALL)</p>
          <p><span class="detail-label">Item Code:</span> M914</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal19" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">F601 (SMALL)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b19.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> F601 (SMALL)</p>
          <p><span class="detail-label">Item Code:</span> F601</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal20" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">F613 (SMALL)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b20.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> F613 (SMALL)</p>
          <p><span class="detail-label">Item Code:</span> F613</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 2 -->
  <div class="modal fade" id="textureModal21" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">M903 (SMALL)</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/b21.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> M903 (SMALL)</p>
          <p><span class="detail-label">Item Code:</span> M903SM</p>
          <p><span class="detail-label">Type:</span> BAMBOO GRILLE</p>
          <p><span class="detail-label">With Stack:</span> True</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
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
