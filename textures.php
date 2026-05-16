<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>All Textures | Wilchat Marketing</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root{
      --primary-color: #ffffff;
      --secondary-color: #f5f5f5;
      --accent-color: #a02727;
      --light-color: #000000;
      --muted-color: #333333;
    }

    body{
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

  <!-- Main -->
  <main class="container">
    <h2 class="text-center fw-bold mb-5">All Textures</h2>

    <div class="row g-4">
      <!-- MANUAL CARDS START -->
      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal1">
          <img src="assets/p1.png" alt="Texture 1">
          <div class="texture-info">TECHNOLOGY WOOD</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal2">
          <img src="assets/p2.png" alt="Texture 1">
          <div class="texture-info">TECHNOLOGY WOOD</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal3">
          <img src="assets/p3.png" alt="Texture 1">
          <div class="texture-info">TECHNOLOGY WOOD</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal4">
          <img src="assets/p4.png" alt="Texture 1">
          <div class="texture-info">TECHNOLOGY WOOD</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal5">
          <img src="assets/p5.jpg" alt="Texture 1">
          <div class="texture-info">TECHNOLOGY WOOD</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal6">
          <img src="assets/p6.png" alt="Texture 1">
          <div class="texture-info">TECHNOLOGY WOOD</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal7">
          <img src="assets/p7.png" alt="Texture 1">
          <div class="texture-info">TECHNOLOGY WOOD</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal8">
          <img src="assets/p8.png" alt="Texture 1">
          <div class="texture-info">TECHNOLOGY WOOD</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal9">
          <img src="assets/p9.png" alt="Texture 1">
          <div class="texture-info">TECHNOLOGY WOOD</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal10">
          <img src="assets/p10.png" alt="Texture 1">
          <div class="texture-info">TECHNOLOGY WOOD</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal11">
          <img src="assets/p11.png" alt="Texture 1">
          <div class="texture-info">MAPLE</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal12">
          <img src="assets/p12.png" alt="Texture 1">
          <div class="texture-info">GOLDEN CHERRY</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal13">
          <img src="assets/p13.png" alt="Texture 1">
          <div class="texture-info">LIMU</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal14">
          <img src="assets/p14.png" alt="Texture 1">
          <div class="texture-info">CLASSIC LIMU</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal15">
          <img src="assets/p15.png" alt="Texture 1">
          <div class="texture-info">CLASSIC LIMU</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal16">
          <img src="assets/p16.png" alt="Texture 1">
          <div class="texture-info">YINLI NO.5</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal17">
          <img src="assets/p17.png" alt="Texture 1">
          <div class="texture-info">GREY SILVER PEAR</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal18">
          <img src="assets/p18.png" alt="Texture 1">
          <div class="texture-info">TEAK</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal19">
          <img src="assets/p19.png" alt="Texture 1">
          <div class="texture-info">WALNUT</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal20">
          <img src="assets/p20.jpg" alt="Texture 1">
          <div class="texture-info">WOOD</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal21">
          <img src="assets/p21.png" alt="Texture 1">
          <div class="texture-info">TECHNOLOGY WOOD</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal22">
          <img src="assets/p22.png" alt="Texture 1">
          <div class="texture-info">H TECHNOLOGY WOOD</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal23">
          <img src="assets/p23.png" alt="Texture 1">
          <div class="texture-info">SEGIN</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal24">
          <img src="assets/p24.png" alt="Texture 1">
          <div class="texture-info">TECHNOLOGY WOOD</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal25">
          <img src="assets/p25.png" alt="Texture 1">
          <div class="texture-info">TECHNOLOGY WOOD</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal26">
          <img src="assets/p26.png" alt="Texture 1">
          <div class="texture-info">ATHENS SILVER PEAR</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal27">
          <img src="assets/p27.png" alt="Texture 1">
          <div class="texture-info">ATHENS SILVER PEAR</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal28">
          <img src="assets/p28.png" alt="Texture 1">
          <div class="texture-info">ACACIA WOOD</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal29">
          <img src="assets/p29.png" alt="Texture 1">
          <div class="texture-info">OAK</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal30">
          <img src="assets/p30.png" alt="Texture 1">
          <div class="texture-info">TEAK</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal31">
          <img src="assets/p31.png" alt="Texture 1">
          <div class="texture-info">WASHED GRAY OAK</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal32">
          <img src="assets/p32.png" alt="Texture 1">
          <div class="texture-info">WASHED OAK</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal33">
          <img src="assets/p33.png" alt="Texture 1">
          <div class="texture-info">EUCALYPTUS</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal34">
          <img src="assets/p34.png" alt="Texture 1">
          <div class="texture-info">OAK LOTUS POND MOONLIGHT</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal35">
          <img src="assets/p35.png" alt="Texture 1">
          <div class="texture-info">FLORENCE WHITE</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal36">
          <img src="assets/p36.png" alt="Texture 1">
          <div class="texture-info">WHITE ROCK</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal37">
          <img src="assets/p37.png" alt="Texture 1">
          <div class="texture-info">BLUE BRIDGE STYLE A</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal38">
          <img src="assets/p38.png" alt="Texture 1">
          <div class="texture-info">MILLER WHITE</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal39">
          <img src="assets/p39.png" alt="Texture 1">
          <div class="texture-info">TIANSHAN WHITE JADE</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal40">
          <img src="assets/p40.png" alt="Texture 1">
          <div class="texture-info">CLOUD DORA GRAY</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal41">
          <img src="assets/p41.png" alt="Texture 1">
          <div class="texture-info">JAZZ WHITE</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal42">
          <img src="assets/p42.png" alt="Texture 1">
          <div class="texture-info">KB-8015=2Y2</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal43">
          <img src="assets/p43.png" alt="Texture 1">
          <div class="texture-info">8037-1Y1</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal44">
          <img src="assets/p44.png" alt="Texture 1">
          <div class="texture-info">DENIM PATTERN 1</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal45">
          <img src="assets/p45.png" alt="Texture 1">
          <div class="texture-info">CARTIER SILVER</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal46">
          <img src="assets/p46.png" alt="Texture 1">
          <div class="texture-info">CARTIER GOLD</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal47">
          <img src="assets/p47.png" alt="Texture 1">
          <div class="texture-info">WHITE CLOTH PATTERN</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal48">
          <img src="assets/p48.png" alt="Texture 1">
          <div class="texture-info">PLAIN CLOTH PATTERN</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal49">
          <img src="assets/p49.png" alt="Texture 1">
          <div class="texture-info">CLOTH PATTERN</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal50">
          <img src="assets/p50.png" alt="Texture 1">
          <div class="texture-info">THOUSAND PLAID</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal51">
          <img src="assets/p51.png" alt="Texture 1">
          <div class="texture-info">23136</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal52">
          <img src="assets/p52.png" alt="Texture 1">
          <div class="texture-info">221020</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal53">
          <img src="assets/p53.png" alt="Texture 1">
          <div class="texture-info">220902</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal54">
          <img src="assets/p54.png" alt="Texture 1">
          <div class="texture-info">PANDORA</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal55">
          <img src="assets/p55.png" alt="Texture 1">
          <div class="texture-info">GOLDEN LEATHER PATTERN</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal56">
          <img src="assets/p56.png" alt="Texture 1">
          <div class="texture-info">ZHONGSHABAI</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal57">
          <img src="assets/p57.jpg" alt="Texture 1">
          <div class="texture-info">BRUSHED METALLIC, GRAY WITH GLITTERS</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal58">
          <img src="assets/p58.jpg" alt="Texture 1">
          <div class="texture-info">BRUSHED METALLIC, JUNGLE GREEN WITH GLITTERS</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal59">
          <img src="assets/p59.jpg" alt="Texture 1">
          <div class="texture-info">BRUSHED METALLIC, BRONZE WITH GLITTERS</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal60">
          <img src="assets/p60.png" alt="Texture 1">
          <div class="texture-info">LIGHT WHITE ORCHID</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal61">
          <img src="assets/p61.png" alt="Texture 1">
          <div class="texture-info">BRIGHT YELLOW</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal62">
          <img src="assets/p62.png" alt="Texture 1">
          <div class="texture-info">PINK</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal63">
          <img src="assets/p63.png" alt="Texture 1">
          <div class="texture-info">DEEP COFFEE</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal64">
          <img src="assets/p64.png" alt="Texture 1">
          <div class="texture-info">LIGHT BLUE</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal65">
          <img src="assets/p65.png" alt="Texture 1">
          <div class="texture-info">LIGHT GREEN</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal66">
          <img src="assets/p66.png" alt="Texture 1">
          <div class="texture-info">IVORY WHITE</div>
        </div>
      </div>

      <div class="col-lg-3 col-md-4 col-sm-6">
        <div class="texture-card" data-bs-toggle="modal" data-bs-target="#textureModal67">
          <img src="assets/p67.jpg" alt="Texture 1">
          <div class="texture-info">GLITTERY PEACH</div>
        </div>
      </div>
      <!-- MANUAL CARDS END -->
    </div>
  </main>

  <!-- MANUAL MODALS START -->
  <!-- Modal 1 -->
  <div class="modal fade" id="textureModal1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">TECHNOLOGY WOOD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p1.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> TECHNOLOGY WOOD</p>
          <p><span class="detail-label">Item Code:</span> E147-100</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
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
          <h5 class="modal-title">TECHNOLOGY WOOD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p2.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> TECHNOLOGY WOOD</p>
          <p><span class="detail-label">Item Code:</span> E147-99</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 3 -->
  <div class="modal fade" id="textureModal3" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">TECHNOLOGY WOOD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p3.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> TECHNOLOGY WOOD</p>
          <p><span class="detail-label">Item Code:</span> E147-87</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 4 -->
  <div class="modal fade" id="textureModal4" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">TECHNOLOGY WOOD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p4.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> TECHNOLOGY WOOD</p>
          <p><span class="detail-label">Item Code:</span> E147-72</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 5 -->
  <div class="modal fade" id="textureModal5" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">TECHNOLOGY WOOD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p5.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> TECHNOLOGY WOOD</p>
          <p><span class="detail-label">Item Code:</span> E147-67a</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 6 -->
  <div class="modal fade" id="textureModal6" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">TECHNOLOGY WOOD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p6.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> TECHNOLOGY WOOD</p>
          <p><span class="detail-label">Item Code:</span> E147-51</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 7 -->
  <div class="modal fade" id="textureModal7" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">TECHNOLOGY WOOD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p7.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> TECHNOLOGY WOOD</p>
          <p><span class="detail-label">Item Code:</span> E147-47A</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 8 -->
  <div class="modal fade" id="textureModal8" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">TECHNOLOGY WOOD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p8.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> TECHNOLOGY WOOD</p>
          <p><span class="detail-label">Item Code:</span> E147-38</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 9 -->
  <div class="modal fade" id="textureModal9" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">TECHNOLOGY WOOD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p9.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> TECHNOLOGY WOOD</p>
          <p><span class="detail-label">Item Code:</span> E147-28a</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 10 -->
  <div class="modal fade" id="textureModal10" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">TECHNOLOGY WOOD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p10.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> TECHNOLOGY WOOD</p>
          <p><span class="detail-label">Item Code:</span> E147-27</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 11 -->
  <div class="modal fade" id="textureModal11" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">MAPLE</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p11.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> MAPLE</p>
          <p><span class="detail-label">Item Code:</span> E135-1</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 12 -->
  <div class="modal fade" id="textureModal12" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">GOLDEN CHERRY</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p12.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> GOLDEN CHERRY</p>
          <p><span class="detail-label">Item Code:</span> 131-1</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 13 -->
  <div class="modal fade" id="textureModal13" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">LIMU</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p13.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> LIMU</p>
          <p><span class="detail-label">Item Code:</span> E120-30 A</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 14 -->
  <div class="modal fade" id="textureModal14" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">CLASSIC LIMU</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p14.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> CLASSIC LIMU</p>
          <p><span class="detail-label">Item Code:</span> E120-3</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 15 -->
  <div class="modal fade" id="textureModal15" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">CLASSIC LIMU</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p15.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> CLASSIC LIMU</p>
          <p><span class="detail-label">Item Code:</span> E120-1</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 16 -->
  <div class="modal fade" id="textureModal16" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">YINLI NO.5</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p16.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> YINLI NO.5</p>
          <p><span class="detail-label">Item Code:</span> E109-5</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 17 -->
  <div class="modal fade" id="textureModal17" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">GREY SILVER PEAR</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p17.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> GREY SILVER PEAR</p>
          <p><span class="detail-label">Item Code:</span> E109-2</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 18 -->
  <div class="modal fade" id="textureModal18" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">TEAK</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p18.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> TEAK</p>
          <p><span class="detail-label">Item Code:</span> 7508</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 19 -->
  <div class="modal fade" id="textureModal19" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">WALNUT</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p19.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> WALNUT</p>
          <p><span class="detail-label">Item Code:</span> 7406</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 20 -->
  <div class="modal fade" id="textureModal20" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">WOOD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p20.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> WOOD</p>
          <p><span class="detail-label">Item Code:</span> E156-2</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 21 -->
  <div class="modal fade" id="textureModal21" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">TECHNOLOGY WOOD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p21.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> TECHNOLOGY WOOD</p>
          <p><span class="detail-label">Item Code:</span> E147-66a</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 22 -->
  <div class="modal fade" id="textureModal22" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">H TECHNOLOGY WOOD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p22.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> H TECHNOLOGY WOOD</p>
          <p><span class="detail-label">Item Code:</span> E147-59A</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 23 -->
  <div class="modal fade" id="textureModal23" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">SEGIN</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p23.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> SEGIN</p>
          <p><span class="detail-label">Item Code:</span> E147-41</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 24 -->
  <div class="modal fade" id="textureModal24" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">TECHNOLOGY WOOD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p24.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> TECHNOLOGY WOOD</p>
          <p><span class="detail-label">Item Code:</span> E147-35</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 25 -->
  <div class="modal fade" id="textureModal25" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">TECHNOLOGY WOOD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p25.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> TECHNOLOGY WOOD</p>
          <p><span class="detail-label">Item Code:</span> E147-20A</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 26 -->
  <div class="modal fade" id="textureModal26" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">ATHENS SILVER PEAR</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p26.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> ATHENS SILVER PEAR</p>
          <p><span class="detail-label">Item Code:</span> E147-11</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 27 -->
  <div class="modal fade" id="textureModal27" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">ATHENS SILVER PEAR</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p27.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> ATHENS SILVER PEAR</p>
          <p><span class="detail-label">Item Code:</span> E147-6</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 28 -->
  <div class="modal fade" id="textureModal28" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">ACACIA WOOD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p28.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> ACACIA WOOD</p>
          <p><span class="detail-label">Item Code:</span> E142-1</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 29 -->
  <div class="modal fade" id="textureModal29" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">OAK</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p29.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> OAK</p>
          <p><span class="detail-label">Item Code:</span> E125-5</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 30 -->
  <div class="modal fade" id="textureModal30" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">TEAK</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p30.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> TEAK</p>
          <p><span class="detail-label">Item Code:</span> E115-1</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 31 -->
  <div class="modal fade" id="textureModal31" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">WASHED GRAY OAK</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p31.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> WASHED GRAY OAK</p>
          <p><span class="detail-label">Item Code:</span> E113-3</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 32 -->
  <div class="modal fade" id="textureModal32" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">WASHED OAK</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p32.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> WASHED OAK</p>
          <p><span class="detail-label">Item Code:</span> E113-1</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 33 -->
  <div class="modal fade" id="textureModal33" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">EUCALYPTUS</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p33.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> EUCALYPTUS</p>
          <p><span class="detail-label">Item Code:</span> E101-4</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 34 -->
  <div class="modal fade" id="textureModal34" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">OAK LOTUS POND MOONLIGHT</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p34.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> OAK LOTUS POND MOONLIGHT</p>
          <p><span class="detail-label">Item Code:</span> E101-2</p>
          <p><span class="detail-label">Type:</span> WOOD GRAIN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 35 -->
  <div class="modal fade" id="textureModal35" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">D28-1B | FLORENCE WHITE</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p35.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> D28-1B | FLORENCE WHITE</p>
          <p><span class="detail-label">Item Code:</span> D28-1B</p>
          <p><span class="detail-label">Type:</span> STONE PATTERN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 36 -->
  <div class="modal fade" id="textureModal36" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">D27-1B | WHITE ROCK</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p36.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> D27-1B | WHITE ROCK</p>
          <p><span class="detail-label">Item Code:</span> D27-1B</p>
          <p><span class="detail-label">Type:</span> STONE PATTERN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 37 -->
  <div class="modal fade" id="textureModal37" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">D24-1B | BLUE BRIDGE STYLE A</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p37.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> D24-1B | BLUE BRIDGE STYLE A</p>
          <p><span class="detail-label">Item Code:</span> D24-1B</p>
          <p><span class="detail-label">Type:</span> STONE PATTERN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 38 -->
  <div class="modal fade" id="textureModal38" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">D23-1B | MILLER WHITE</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p38.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> D23-1B | MILLER WHITE</p>
          <p><span class="detail-label">Item Code:</span> D23-1B</p>
          <p><span class="detail-label">Type:</span> STONE PATTERN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 39 -->
  <div class="modal fade" id="textureModal39" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">D20-1B | TIANSHAN WHITE JADE</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p39.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> D20-1B | TIANSHAN WHITE JADE</p>
          <p><span class="detail-label">Item Code:</span> D20-1B</p>
          <p><span class="detail-label">Type:</span> STONE PATTERN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 40 -->
  <div class="modal fade" id="textureModal40" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">D17B-1 | CLOUD DORA GRAY</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p40.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> D17B-1 | CLOUD DORA GRAY</p>
          <p><span class="detail-label">Item Code:</span> D17B-1</p>
          <p><span class="detail-label">Type:</span> STONE PATTERN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 41 -->
  <div class="modal fade" id="textureModal41" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">D04B | JAZZ WHITE</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p41.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> D04B | JAZZ WHITE</p>
          <p><span class="detail-label">Item Code:</span> D04B</p>
          <p><span class="detail-label">Type:</span> STONE PATTERN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 42 -->
  <div class="modal fade" id="textureModal42" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">KB-8015=2Y2</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p42.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> KB-8015=2Y2</p>
          <p><span class="detail-label">Item Code:</span> KB-8015=2Y2</p>
          <p><span class="detail-label">Type:</span> STONE PATTERN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 43 -->
  <div class="modal fade" id="textureModal43" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">8037-1Y1</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p43.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> 8037-1Y1</p>
          <p><span class="detail-label">Item Code:</span> 8037-1Y1</p>
          <p><span class="detail-label">Type:</span> STONE PATTERN</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 44 -->
  <div class="modal fade" id="textureModal44" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">DENIM PATTERN 1</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p44.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> DENIM PATTERN 1</p>
          <p><span class="detail-label">Item Code:</span> AQ34-1</p>
          <p><span class="detail-label">Type:</span> FABRIC</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 45 -->
  <div class="modal fade" id="textureModal45" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">CARTIER SILVER</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p45.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> CARTIER SILVER</p>
          <p><span class="detail-label">Item Code:</span> AQ31-2</p>
          <p><span class="detail-label">Type:</span> FABRIC</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 46 -->
  <div class="modal fade" id="textureModal46" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">CARTIER GOLD</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p46.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> CARTIER GOLD</p>
          <p><span class="detail-label">Item Code:</span> AQ31-1</p>
          <p><span class="detail-label">Type:</span> FABRIC</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 47 -->
  <div class="modal fade" id="textureModal47" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">WHITE CLOTH PATTERN</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p47.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> WHITE CLOTH PATTERN</p>
          <p><span class="detail-label">Item Code:</span> Q08</p>
          <p><span class="detail-label">Type:</span> FABRIC</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 48 -->
  <div class="modal fade" id="textureModal48" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">PLAIN CLOTH PATTERN</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p48.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> PLAIN CLOTH PATTERN</p>
          <p><span class="detail-label">Item Code:</span> 8302</p>
          <p><span class="detail-label">Type:</span> FABRIC</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 49 -->
  <div class="modal fade" id="textureModal49" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">CLOTH PATTERN</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p49.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> CLOTH PATTERN</p>
          <p><span class="detail-label">Item Code:</span> 8301</p>
          <p><span class="detail-label">Type:</span> FABRIC</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 50 -->
  <div class="modal fade" id="textureModal50" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">THOUSAND PLAID</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p50.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> THOUSAND PLAID</p>
          <p><span class="detail-label">Item Code:</span> B10</p>
          <p><span class="detail-label">Type:</span> FABRIC</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 51 -->
  <div class="modal fade" id="textureModal51" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">23136</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p51.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> 23136</p>
          <p><span class="detail-label">Item Code:</span> 23136</p>
          <p><span class="detail-label">Type:</span> MARBLE CONTINUES PATTERN (3 PHASES)</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 52 -->
  <div class="modal fade" id="textureModal52" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">221020</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p52.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> 221020</p>
          <p><span class="detail-label">Item Code:</span> 221020</p>
          <p><span class="detail-label">Type:</span> MARBLE CONTINUES PATTERN (3 PHASES)</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 53 -->
  <div class="modal fade" id="textureModal53" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">220902</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p53.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> 220902</p>
          <p><span class="detail-label">Item Code:</span> KSJ220902</p>
          <p><span class="detail-label">Type:</span> MARBLE CONTINUES PATTERN (4 PHASES)</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 54 -->
  <div class="modal fade" id="textureModal54" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">KSJ221008 | PANDORA</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p54.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> KSJ221008 | PANDORA</p>
          <p><span class="detail-label">Item Code:</span> KSJ221008</p>
          <p><span class="detail-label">Type:</span> MARBLE CONTINUES PATTERN (4 PHASES)</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 55 -->
  <div class="modal fade" id="textureModal55" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">GOLDEN LEATHER PATTERN</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p55.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> GOLDEN LEATHER PATTERN</p>
          <p><span class="detail-label">Item Code:</span> 1846</p>
          <p><span class="detail-label">Type:</span> LEATHER</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 56 -->
  <div class="modal fade" id="textureModal56" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">ZHONGSHABAI</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p56.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> ZHONGSHABAI</p>
          <p><span class="detail-label">Item Code:</span> 1805</p>
          <p><span class="detail-label">Type:</span> LEATHER</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 57 -->
  <div class="modal fade" id="textureModal57" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Brushed Metallic, Gray with Glitters</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p57.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> Brushed Metallic, Gray with Glitters</p>
          <p><span class="detail-label">Item Code:</span> 52212</p>
          <p><span class="detail-label">Type:</span> METALLIC</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 58 -->
  <div class="modal fade" id="textureModal58" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Brushed Metallic, Jungle Green with Glitters</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p58.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> Brushed Metallic, Jungle Green with Glitters</p>
          <p><span class="detail-label">Item Code:</span> 52208</p>
          <p><span class="detail-label">Type:</span> METALLIC</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 59 -->
  <div class="modal fade" id="textureModal59" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Brushed Metallic, Bronze with Glitters</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p59.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> Brushed Metallic, Bronze with Glitters</p>
          <p><span class="detail-label">Item Code:</span> 52211</p>
          <p><span class="detail-label">Type:</span> METALLIC</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 60 -->
  <div class="modal fade" id="textureModal60" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">LIGHT WHITE ORCHID</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p60.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> LIGHT WHITE ORCHID</p>
          <p><span class="detail-label">Item Code:</span> 1827</p>
          <p><span class="detail-label">Type:</span> SOLID COLOR</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 61 -->
  <div class="modal fade" id="textureModal61" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">BRIGHT YELLOW</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p61.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> BRIGHT YELLOW</p>
          <p><span class="detail-label">Item Code:</span> 1823</p>
          <p><span class="detail-label">Type:</span> SOLID COLOR</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 62 -->
  <div class="modal fade" id="textureModal62" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">PINK</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p62.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> PINK</p>
          <p><span class="detail-label">Item Code:</span> 1821</p>
          <p><span class="detail-label">Type:</span> SOLID COLOR</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 63 -->
  <div class="modal fade" id="textureModal63" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">DEEP COFFEE</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p63.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> DEEP COFFEE</p>
          <p><span class="detail-label">Item Code:</span> 1813</p>
          <p><span class="detail-label">Type:</span> SOLID COLOR</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 64 -->
  <div class="modal fade" id="textureModal64" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">LIGHT BLUE</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p64.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> LIGHT BLUE</p>
          <p><span class="detail-label">Item Code:</span> 1811</p>
          <p><span class="detail-label">Type:</span> SOLID COLOR</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 65 -->
  <div class="modal fade" id="textureModal65" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">LIGHT GREEN</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p65.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> LIGHT GREEN</p>
          <p><span class="detail-label">Item Code:</span> 1810</p>
          <p><span class="detail-label">Type:</span> SOLID COLOR</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 66 -->
  <div class="modal fade" id="textureModal66" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">IVORY WHITE</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p66.png" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> IVORY WHITE</p>
          <p><span class="detail-label">Item Code:</span> 1806</p>
          <p><span class="detail-label">Type:</span> SOLID COLOR</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 67 -->
  <div class="modal fade" id="textureModal67" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">GLITTERY PEACH</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <img src="assets/p67.jpg" alt="Texture 1">
          <p><span class="detail-label">Item Name:</span> GLITTERY PEACH</p>
          <p><span class="detail-label">Item Code:</span> 66122</p>
          <p><span class="detail-label">Type:</span> SOLID COLOR</p>
          <p><span class="detail-label">Available:</span> AVAILABLE</p>
        </div>
      </div>
    </div>
  </div>
  <!-- MANUAL MODALS END -->

  <!-- Footer -->
  <footer>
    <div class="container">
      <p class="mb-0">© 2025 Wilchat Marketing | All Rights Reserved</p>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>