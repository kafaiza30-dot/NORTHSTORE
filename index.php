<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>North Store</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

/* ===== GLOBAL ===== */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Segoe UI', sans-serif;
}

html{
    scroll-behavior:smooth;
}

body{
    background:#111;
    color:white;
}

/* ===== NAVBAR ===== */
.navbar{
    position:fixed;
    width:100%;
    top:0;
    padding:20px 8%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    backdrop-filter: blur(10px);
    background:rgba(0,0,0,0.4);
    z-index:1000;
}

.logo{
    font-size:22px;
    font-weight:bold;
    letter-spacing:2px;
}

.navbar a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    transition:0.3s;
}

.navbar a:hover{
    color:#00f7ff;
}

/* ===== HERO ===== */
.hero{
    height:100vh;
    background:
    linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)),
    url('https://jalankebromo.com/wp-content/uploads/2022/09/bromo-960x636.jpg') center/cover no-repeat;
    
    display:flex;
    justify-content:center;
    align-items:center;
    flex-direction:column;
    text-align:center;
}

.hero h1{
    font-size:60px;
    letter-spacing:4px;
    animation:fadeDown 1.5s ease;
}

.btn{
    margin-top:20px;
    padding:12px 30px;
    background:#00f7ff;
    color:black;
    text-decoration:none;
    font-weight:bold;
    border-radius:30px;
    transition:0.3s;
}

.btn:hover{
    background:white;
}

/* ===== SECTION ===== */
.section{
    padding:100px 10%;
}

.flex{
    display:flex;
    gap:50px;
    align-items:center;
    flex-wrap:wrap;
}

/* ===== ABOUT ===== */
.about-img img{
    width:100%;
    border-radius:20px;
    box-shadow:0 0 40px rgba(0,247,255,0.3);
}

.about-text{
    flex:1;
}

.about-text h2{
    font-size:40px;
    margin-bottom:20px;
    color:#00f7ff;
}

/* ===== CONTACT ===== */
.contact{
    background:#0a0a0a;
}

.contact h2{
    text-align:center;
    font-size:40px;
    margin-bottom:50px;
    color:#00f7ff;
}

form input, form textarea{
    width:100%;
    padding:15px;
    margin-bottom:15px;
    background:#111;
    border:1px solid #333;
    color:white;
    border-radius:10px;
}

form textarea{
    height:120px;
}

form button{
    width:100%;
    padding:15px;
    background:#00f7ff;
    border:none;
    font-weight:bold;
    border-radius:30px;
    cursor:pointer;
}

form button:hover{
    background:white;
}

/* ===== FOOTER ===== */
.footer{
    text-align:center;
    padding:30px;
    background:black;
    color:#777;
}

/* ===== ANIMATION ===== */
@keyframes fadeDown{
    from{
        opacity:0;
        transform:translateY(-50px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

/* ===== RESPONSIVE ===== */
@media(max-width:768px){
    .hero h1{
        font-size:35px;
    }
}

</style>
</head>

<body>

<div class="navbar">
    <div class="logo">NORTH STORE</div>
    <div>
        <a href="#home">Home</a>
        <a href="products.php">Shop</a>
        <a href="#about">About</a>
        <a href="#contact">Contact</a>
        <a href="cart.php">Cart</a>
        <?php if(isset($_SESSION['login'])){ ?>
            <a href="logout.php">Logout</a>
        <?php } else { ?>
            <a href="login.php">Login</a>
        <?php } ?>
    </div>
</div>

<!-- HERO -->
<section class="hero" id="home">
    <h1>EXPLORE WITH STYLE</h1>
    <a href="products.php" class="btn">SHOP NOW</a>
</section>

<!-- ABOUT -->
<section class="section" id="about">
    <div class="flex">
        <div class="about-img" style="flex:1;">
            <img src="Hiking.jpg">
        </div>

        <div class="about-text">
            <h2>About North Store</h2>
            <p>
                North Store adalah brand fashion premium yang menghadirkan
                koleksi pria, wanita, dan anak dengan desain modern
                serta kualitas terbaik.
            </p>
            <br>
            <p>
                Kami percaya bahwa style adalah identitas.
                Karena itu kami menghadirkan produk yang
                stylish, nyaman, dan elegan.
            </p>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section class="section contact" id="contact">
    <h2>Contact Us</h2>

    <div class="flex">
        <div style="flex:1;">
            <form method="POST">
                <input type="text" name="nama" placeholder="Nama" required>
                <input type="email" name="email" placeholder="Email" required>
                <textarea name="pesan" placeholder="Pesan" required></textarea>
                <button type="submit">Kirim Pesan</button>
            </form>

            <?php
            if($_SERVER["REQUEST_METHOD"] == "POST"){
                echo "<p style='color:#00f7ff; margin-top:15px;'>Pesan berhasil dikirim!</p>";
            }
            ?>
        </div>

        <div style="flex:1;">
            <h3>Informasi Kontak</h3>
            <br>
            <p>📍 Jl. Ngawi No.45, Indonesia</p>
            <p>📧 support@northstore.com</p>
            <p>📞 0857-8683-1721</p>
            <p>🕒 Senin - Sabtu (08:00 - 17:00)</p>
        </div>
    </div>
</section>

<div class="footer">
    © 2026 North Store | Premium Experience
</div>

</body>
</html>
