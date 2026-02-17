<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pilih Kategori</title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
}

/* Background Full */
.hero {
    background: url('https://images.unsplash.com/photo-1441986300917-64674bd600d8') no-repeat center center/cover;
    height: 100vh;
    position: relative;
}

/* Overlay gelap */
.hero::before {
    content: "";
    position: absolute;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
}

/* Content */
.content {
    position: relative;
    z-index: 2;
    padding-top: 120px;
    color: white;
}

h2 {
    font-weight: bold;
    margin-bottom: 50px;
}

/* Card Style */
.card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.5);
}

.card img {
    height: 250px;
    object-fit: cover;
}

.card-body {
    font-size: 20px;
    font-weight: bold;
    text-align: center;
}

a {
    text-decoration: none;
    color: black;
}

/* Navbar transparan */
.navbar {
    background: rgba(0,0,0,0.7);
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">NORTH STORE</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Category</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Background Section -->
<div class="hero">
    <div class="container text-center content">
        <h2>Pilih Kategori</h2>

        <div class="row g-4">

            <!-- MEN -->
            <div class="col-md-4">
                <a href="category.php?cat=men">
                    <div class="card">
                        <img src="man.jpg" class="card-img-top">
                        <div class="card-body">
                            Men
                        </div>
                    </div>
                </a>
            </div>

            <!-- WOMAN -->
            <div class="col-md-4">
                <a href="category.php?cat=woman">
                    <div class="card">
                        <img src="woman.jpg" class="card-img-top">
                        <div class="card-body">
                            Woman
                        </div>
                    </div>
                </a>
            </div>

            <!-- KIDS -->
            <div class="col-md-4">
                <a href="category.php?cat=kids">
                    <div class="card">
                        <img src="kids.jpg" class="card-img-top">
                        <div class="card-body">
                            Kids
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
