<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>About Our Website</title>

<style>

body{
    font-family: 'Poppins', sans-serif;
    margin:0;
    padding:0;
    color:white;

    background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.75)),
    url('https://images.pexels.com/photos/9202348/pexels-photo-9202348.jpeg') no-repeat center center fixed;

    background-size:cover;
    min-height:100vh;
    position: relative; 
    padding-top: 60px; 
}

.save-btn{
    position: absolute;
    top: 30px;
    left: 50%;
    transform: translateX(-50%);
    width: 70%;
    max-width: 400px;
    padding: 12px 0;
    background: #90caf9; 
    color: black;
    border: none;
    border-radius: 50px;
    font-size: 17px;
    font-weight: 600;
    text-align: center;
    text-decoration: none;
}

.save-btn:hover{
    background: #64b5f6;
    transition: 0.3s;
}

.container{
    width:60%;
    margin:100px auto;
    padding:40px;
    background:rgba(255,255,255,0.10);
    border-radius:15px;
    backdrop-filter: blur(8px);
}

h1{
    text-align:center;
    font-size:40px;
    margin-bottom:20px;
}

p{
    font-size:18px;
    line-height: 1.8;
    text-align: justify;
    text-indent: 40px;
    margin-bottom: 15px;
}

.btn{
    display:inline-block;
    margin-top:25px;
    color:white;
    text-decoration:none;
    font-size: 16px;
    opacity: 0.85;
}

.btn::before {
    content: "← "; 
}

.btn:hover{
    opacity: 1;
    text-decoration:none;
    background: transparent; 
}

</style>

</head>
<body>

<div class="container">

    <h1>About Our Website</h1>

    <p>
       This website presents the common types of weather and provides simple information about their characteristics and effects on daily life and the environment. It aims to help users understand how different weather conditions occur and how they influence people, activities, and surroundings.
    </p>

    <p>
       The website is designed to make learning about weather more clear and engaging. Users can explore each weather category through images and descriptions that show real-life examples of how weather affects everyday situations.
    </p>

    <a href="index.php" class="btn">Back to Home</a>

</div>

</body>
</html>