<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Projects | Wilchat Marketing</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

    /* Fixed Header */
    .fixed-header {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 999;
      background-color: var(--primary-color);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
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

    /* Main section */
    main {
      margin-top: 130px;
      padding: 40px 0;
    }

    /* Project Cards */
    .project-card {
      background-color: var(--secondary-color);
      border: none;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      overflow: hidden;
    }

    .project-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    .project-card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
    }

    /* Footer */
    footer {
      background-color: #111;
      color: #fff;
      text-align: center;
      padding: 20px 0;
      margin-top: 50px;
    }

    footer a {
      color: #ccc;
      text-decoration: none;
    }

    footer a:hover {
      color: var(--accent-color);
    }

    /* Modal Image */
    .material-img {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 8px;
      margin: 5px;
      border: 1px solid #ddd;
    }
  </style>
</head>

<body>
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
  <main class="container">
    <h2 class="text-center fw-bold mb-5">Our Projects</h2>

    <div class="row g-3">
      <!-- Project Card 1 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal1">
          <img src="assets/img1.png" alt="Project 1">
          <div class="card-body">
            <h5 class="card-title">KSJ220902</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 2 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal2">
          <img src="assets/img2.jpg" alt="Project 2">
          <div class="card-body">
            <h5 class="card-title">KSJ221008</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 3 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal3">
          <img src="assets/img3.jpg" alt="Project 3">
          <div class="card-body">
            <h5 class="card-title">KSJ221020</h5>
          </div>
        </div>
      </div>
    
      <!-- Project Card 4 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal4">
          <img src="assets/img4.png" alt="Project 4">
          <div class="card-body">
            <h5 class="card-title">KSJ23136</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 5 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal5">
          <img src="assets/img5.jpg" alt="Project 5">
          <div class="card-body">
            <h5 class="card-title">8037-1Y1</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 6 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal6">
          <img src="assets/img6.png" alt="Project 6">
          <div class="card-body">
            <h5 class="card-title">KB8056</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 7 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal7">
          <img src="assets/img7.png" alt="Project 7">
          <div class="card-body">
            <h5 class="card-title">LIVING ROOM</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 8 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal8">
          <img src="assets/img8.jpg" alt="Project 8">
          <div class="card-body">
            <h5 class="card-title">HOTEL HALLWAY</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 9 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal9">
          <img src="assets/img9.jpg" alt="Project 9">
          <div class="card-body">
            <h5 class="card-title">DINING AREA</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 10 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal10">
          <img src="assets/img10.jpg" alt="Project 10">
          <div class="card-body">
            <h5 class="card-title">TV BACKGROUND</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 11 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal11">
          <img src="assets/img11.jpg" alt="Project 11">
          <div class="card-body">
            <h5 class="card-title">BEDROOM</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 12 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal12">
          <img src="assets/img12.jpg" alt="Project 12">
          <div class="card-body">
            <h5 class="card-title">HALLWAY</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 13 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal13">
          <img src="assets/img13.jpg" alt="Project 13">
          <div class="card-body">
            <h5 class="card-title">HALLWAY</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 14 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal14">
          <img src="assets/img14.jpg" alt="Project 14">
          <div class="card-body">
            <h5 class="card-title">HOTEL</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 15 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal15">
          <img src="assets/img15.jpg" alt="Project 15">
          <div class="card-body">
            <h5 class="card-title">LIVING ROOM</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 16 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal16">
          <img src="assets/img16.jpg" alt="Project 16">
          <div class="card-body">
            <h5 class="card-title">TV BACKGROUND</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 17 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal17">
          <img src="assets/img17.jpg" alt="Project 17">
          <div class="card-body">
            <h5 class="card-title">RECEPTION</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 18 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal18">
          <img src="assets/img18.jpg" alt="Project 18">
          <div class="card-body">
            <h5 class="card-title">TV BACKGROUND</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 19 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal19">
          <img src="assets/img19.png" alt="Project 19">
          <div class="card-body">
            <h5 class="card-title">STAIRCASE</h5>
          </div>
        </div>
      </div>

      <!-- Project Card 20 -->
      <div class="col-md-6 col-lg-4">
        <div class="card project-card" data-bs-toggle="modal" data-bs-target="#projectModal20">
          <img src="assets/img20.jpg" alt="Project 20">
          <div class="card-body">
            <h5 class="card-title">BEDROOM</h5>
          </div>
        </div>
      </div>
    
    </div>
  </main>

  <!-- Project Modal 1 -->
  <div class="modal fade" id="projectModal1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">MODEL: KSJ220902</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used:</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs1.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Size:</strong> 1,220 x 2,800mm</p>
          <p><strong>Surface:</strong> HIGH GLOSSY</p>
          <p><strong>Continuous:</strong> 4 PHASE</p>
          <p><strong>Usages:</strong> Suitable for home decoration and industrial decoration, TV background wall, sofa background, bathroom, hotel lobby wall.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 2 -->
  <div class="modal fade" id="projectModal2" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">KSJ221008</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used:</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs2.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Size:</strong> 1,220 x 2,800mm</p>
          <p><strong>Surface:</strong> HIGH GLOSSY</p>
          <p><strong>Continuous:</strong> 4 PHASE</p>
          <p><strong>Usages:</strong> Suitable for home decoration and industrial decoration, TV background wall, sofa background, bathroom, hotel lobby wall.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 3 -->
  <div class="modal fade" id="projectModal3" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">KSJ221020</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used:</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs3.jpg" class="material-img" alt="Material 1">
          </div>
          <p><strong>Size:</strong> 1,220 x 3,000mm</p>
          <p><strong>Surface:</strong> HIGH GLOSSY</p>
          <p><strong>Continuous:</strong> 3 PHASE</p>
          <p><strong>Usages:</strong> Suitable for home decoration and industrial decoration, TV background wall, sofa background, bathroom, hotel lobby wall.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 4 -->
  <div class="modal fade" id="projectModal4" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">KSJ23136</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used:</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs4.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Size:</strong> 1,220 x 2,800mm</p>
          <p><strong>Surface:</strong> HIGH GLOSSY</p>
          <p><strong>Continuous:</strong> 3 PHASE</p>
          <p><strong>Usages:</strong> Suitable for home decoration and industrial decoration, TV background wall, sofa background, bathroom, hotel lobby wall.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 5 -->
  <div class="modal fade" id="projectModal5" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">8037-1Y1</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used:</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs5.jpg" class="material-img" alt="Material 1">
          </div>
          <p><strong>Size:</strong> 1,220 x 2,440 1,220 x 2,600 1,220 x 2,800 1,220 x 3,000</p>
          <p><strong>Surface:</strong> GLOSSY</p>
          <p><strong>Continuous:</strong> INFINITE</p>
          <p><strong>Usages:</strong> Suitable for home decoration and industrial decoration, TV background wall, sofa background, bathroom, hotel lobby wall.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 6 -->
  <div class="modal fade" id="projectModal6" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">KB8056</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used:</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs6.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Size:</strong> 1,220 x 2,800mm</p>
          <p><strong>Surface:</strong> HIGH GLOSSY</p>
          <p><strong>Continuous:</strong> 2 PHASE</p>
          <p><strong>Usages:</strong> Suitable for home decoration and industrial decoration, TV background wall, sofa background, bathroom, hotel lobby wall.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 7 -->
  <div class="modal fade" id="projectModal7" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">LIVING ROOM</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used: CARBON CRYSTAL WALL BOARD, BAMBOO GRILLE</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs7.png" class="material-img" alt="Material 1">
            <img src="assets/imgs77.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Usages:</strong> MULTI SCENE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 8 -->
  <div class="modal fade" id="projectModal8" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">HOTEL HALLWAY</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used: CARBON CRYSTAL WALL BOARD, BAMBOO GRILLE, ALUMINUM HONEYCOMB CEILING</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs8.png" class="material-img" alt="Material 1">
            <img src="assets/imgs88.png" class="material-img" alt="Material 1">
            <img src="assets/imgs888.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Usages:</strong> MULTI SCENE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 9 -->
  <div class="modal fade" id="projectModal9" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">DINING AREA</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used: CARBON CRYSTAL WALL BOARD, ALUMINUM HONEYCOMB CEILING</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs9.png" class="material-img" alt="Material 1">
            <img src="assets/imgs99.png" class="material-img" alt="Material 1">
            <img src="assets/imgs999.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Usages:</strong> MULTI SCENE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 10 -->
  <div class="modal fade" id="projectModal10" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">TV BACKGROUND</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used: CARBON CRYSTAL BOARD, BAMBOO GRILLE</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs10.png" class="material-img" alt="Material 1">
            <img src="assets/imgs101.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Usages:</strong> MULTI SCENE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 11 -->
  <div class="modal fade" id="projectModal11" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">BEDROOM</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used: CARBON CRYSTAL BOARD, BAMBOO GRILLE</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs11.png" class="material-img" alt="Material 1">
            <img src="assets/imgs111.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Usages:</strong> MULTI SCENE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 12 -->
  <div class="modal fade" id="projectModal12" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">HALLWAY</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used: BAMBOO GRILLE, CARBON CRYSTAL BOARD, MARBLE BOARD</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs12.png" class="material-img" alt="Material 1">
            <img src="assets/imgs121.png" class="material-img" alt="Material 1">
            <img src="assets/imgs1212.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Usages:</strong> MULTI SCENE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 13 -->
  <div class="modal fade" id="projectModal13" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">HALLWAY</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used: CARBON CRYSTAL WALL BOARD</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs13.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Usages:</strong> MULTI SCENE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 14 -->
  <div class="modal fade" id="projectModal14" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">HOTEL</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used: CARBON CRYSTAL WALL BOARD</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs14.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Usages:</strong> MULTI SCENE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 15 -->
  <div class="modal fade" id="projectModal15" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">LIVING ROOM</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used: BAMBOO PANEL</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs15.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Usages:</strong> MULTI SCENE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 16 -->
  <div class="modal fade" id="projectModal16" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">TV BACKGROUND</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used: BAMBOO GRILLES, CARBON CRYSTAL WALL BOARD, 3 PHASE BOARD</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs16.png" class="material-img" alt="Material 1">
            <img src="assets/imgs161.png" class="material-img" alt="Material 1">
            <img src="assets/imgs1616.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Usages:</strong> MULTI SCENE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 17 -->
  <div class="modal fade" id="projectModal17" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">RECEPTION</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used: CARBON CRYSTAL BOARD, 4 PHASE BOARD</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs17.png" class="material-img" alt="Material 1">
            <img src="assets/imgs171.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Usages:</strong> MULTI SCENE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 18 -->
  <div class="modal fade" id="projectModal18" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">TV BACKGROUND</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used: BAMBOO GRILLE, CARBON CRYSTAL BOARD</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs18.png" class="material-img" alt="Material 1">
            <img src="assets/imgs181.png" class="material-img" alt="Material 1">
            <img src="assets/imgs1818.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Usages:</strong> MULTI SCENE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 19 -->
  <div class="modal fade" id="projectModal19" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">STAIRCASE</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used: BAMBOO GRILLE, CARBON CRYSTAL BOARD</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs19.png" class="material-img" alt="Material 1">
            <img src="assets/imgs191.png" class="material-img" alt="Material 1">
            <img src="assets/imgs1919.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Usages:</strong> MULTI SCENE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Project Modal 20 -->
  <div class="modal fade" id="projectModal20" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">BEDROOM</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <h6>Materials Used: ALUMINUM HONEYCOMB CEILING</h6>
          <div class="d-flex flex-wrap mb-3">
            <img src="assets/imgs20.png" class="material-img" alt="Material 1">
            <img src="assets/imgs202.png" class="material-img" alt="Material 1">
            <img src="assets/imgs2020.png" class="material-img" alt="Material 1">
          </div>
          <p><strong>Usages:</strong> MULTI SCENE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <p>© 2022 Wilchat Marketing | All Rights Reserved</p>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
