<?php
include 'db.php';
$result = mysqli_query($conn, "SELECT * FROM posts ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Weather Insights</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

/* SCROLL */
html{
    scroll-behavior:smooth;
}

section{
    scroll-margin-top:90px;
}

body{
    min-height:100vh;
    color:white;
    background:
    linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.75)),
    url('https://images.pexels.com/photos/9202348/pexels-photo-9202348.jpeg') no-repeat center center fixed;
    background-size:cover;
}

/* NAVBAR */
.navbar{
    width:100%;
    position:fixed;
    top:0;
    left:0;
    z-index:1000;

    display:flex;
    justify-content:space-between;
    align-items:center;

    padding:18px 40px;
    background:#0f172a;
}

.logo{
    font-size:28px;
    font-weight:700;
}

.nav-links{
    display:flex;
    gap:30px;
    list-style:none;
    margin:0;
}

.nav-links a{
    color:white;
    text-decoration:none;
    transition:0.3s;
    font-weight:700; 
}

.nav-links a:hover{
    color:#8fd3ff;
}

/* HERO */
.hero{
    text-align:center;
    padding:170px 20px 120px;
}

.hero h1{
    font-size: clamp(28px, 4vw, 48px);
    margin-bottom:15px;
}

.hero p{
    max-width:700px;
    margin:auto;
    font-size:18px;
    line-height:1.7;
    color:rgba(255,255,255,0.85);
}

/* GRID */
.weather-grid{
    width:90%;
    max-width:1300px;
    margin:0 auto;
    display:grid;
    grid-template-columns:repeat(auto-fit, minmax(320px,1fr));
    gap:40px;
    padding-bottom:80px;
}

/* CARD */
.weather-card{
    background:rgba(255,255,255,0.10);
    border:1px solid rgba(255,255,255,0.18);
    border-radius:18px;
    overflow:hidden;
    backdrop-filter:blur(12px);
    box-shadow:0 10px 30px rgba(0,0,0,0.25);
}

/* MEDIA */
.media-wrapper{
    width:100%;
    height:260px;
    overflow:hidden;

    padding:8px;
    border:1px solid rgba(255,255,255,0.25);
    border-radius:15px;

    background:rgba(255,255,255,0.05);
    box-sizing:border-box;
}

.media{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
    border-radius:12px;
    transition:transform 0.6s ease, filter 0.4s ease;
}

.weather-card:hover .media{
    transform:scale(1.06);
    filter:brightness(1.05);
}

/* CONTENT */
.card-content{
    padding: 22px 28px 28px;
}

.card-content h3{
    font-size:24px;
    font-weight:600;
    margin-bottom:14px;
    text-align: left;
}

.card-content p{
    font-size:15px;
    line-height: 1.8;
    color:rgba(255,255,255,0.80);
    text-align: justify;  
    text-indent: 30px;   
}

.weather-card:hover .card-content h3{
    color:#8fd3ff;
}

/* EMPTY */
.empty{
    text-align:center;
    font-size:22px;
    padding:80px;
}

/* ABOUT */
.about{
    display:none;
    padding:120px 20px;
    text-align:center;
    max-width:900px;
    margin:auto;
}

.about h2{
    font-size:36px;
    margin-bottom:20px;
}

.about p{
    font-size:16px;
    line-height:1.8;
    color:rgba(255,255,255,0.85);
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="logo">Weather</div>

    <ul class="nav-links">
       <li><a href="#hero">HOME</a></li>
       <li><a href="#types">TYPES</a></li>
       <li><a href="about.php">ABOUT</a></li>
    </ul>
</nav>

<!-- HOME WRAPPER -->
<div id="hero">

<!-- HERO -->
<section class="hero">
    <h1>The Common Types of Weather</h1>
    <p>
        Weather is the condition of the atmosphere that constantly changes and influences daily life.
        Understanding its common types helps explain how weather affects people and the environment.
    </p>
</section>

<!-- POSTS -->
<section id="types" class="weather-grid">

<?php if(mysqli_num_rows($result) > 0){ ?>
<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="weather-card">

<?php
$imagePath = "uploads/images/" . $row['image'];
$videoPath = "uploads/videos/" . $row['video'];
?>

<?php if(!empty($row['image'])) { ?>
<div class="media-wrapper">
    <img class="media" src="<?php echo $imagePath; ?>">
</div>
<?php } ?>

<?php if(!empty($row['video'])) { ?>
<div class="media-wrapper">
    <video class="media" controls>
        <source src="<?php echo $videoPath; ?>">
    </video>
</div>
<?php } ?>

<div class="card-content">
    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
    <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
</div>

</div>

<?php } ?>
<?php } else { ?>

<div class="empty">No posts available</div>

<?php } ?>

</section>

</div>

</body>
</html>