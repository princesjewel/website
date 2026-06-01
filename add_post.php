<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Create Weather Post</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins', sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

    color:white;

    background:
    linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.75)),
    url('https://images.pexels.com/photos/9202348/pexels-photo-9202348.jpeg') no-repeat center center fixed;

    background-size:cover;
}

/* CARD */
.post-card{
    width:100%;
    max-width:550px;

    background:rgba(255,255,255,0.10);
    border:1px solid rgba(255,255,255,0.15);
    border-radius:22px;

    backdrop-filter:blur(12px);

    padding:35px;
    box-shadow:0 10px 30px rgba(0,0,0,0.25);
}

/* HEADER */
.header{
    text-align:center;
    margin-bottom:25px;
}

.header h2{
    font-size:28px;
    margin-bottom:8px;
}

.header p{
    color:rgba(255,255,255,0.7);
    font-size:14px;
}

/* INPUTS */
.form-group{
    margin-bottom:20px;
}

label{
    display:block;
    margin-bottom:8px;
    font-size:13px;
    color:#8fd3ff;
    font-weight:600;
}

input, textarea{
    width:100%;
    padding:14px;
    border-radius:12px;

    border:1px solid rgba(255,255,255,0.2);
    background:rgba(0,0,0,0.3);

    color:white;
    outline:none;
}

textarea{
    resize:none;
}

/* FILE BOX */
.file-upload-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
    margin-bottom:20px;
}

.file-box{
    position:relative;
    padding:20px;
    text-align:center;

    border-radius:12px;
    border:1px dashed rgba(255,255,255,0.3);

    background:rgba(0,0,0,0.25);

    cursor:pointer;
}

.file-box span{
    font-size:13px;
    color:rgba(255,255,255,0.7);
}

.file-box input{
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    opacity:0;
}

/* BUTTON */
.submit-btn{
    width:100%;
    padding:15px;

    border:none;
    border-radius:30px;

    background:#8fd3ff;
    color:#111;

    font-weight:700;
    cursor:pointer;

    transition:0.3s;
}

.submit-btn:hover{
    background:white;
    transform:translateY(-2px);
}

/* BACK */
.back-link{
    display:block;
    text-align:center;
    margin-top:15px;
    color:rgba(255,255,255,0.7);
    text-decoration:none;
    font-size:13px;
}

.back-link:hover{
    color:#8fd3ff;
}

</style>
</head>

<body>

<div class="post-card">

    <div class="header">
        <h2>Weather Insights</h2>
        <p>A system that provides clear information about daily weather conditions.</p>
    </div>

    <form action="save_post.php" method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>Weather Type</label>
            <input type="text" name="title" placeholder="Sunny, Cloudly, Partly Cloudy..." required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4" placeholder="Describe the weather..." required></textarea>
        </div>

        <div class="file-upload-grid">

            <div class="file-box">
                <span>Upload Image</span>
                <input type="file" name="image" accept="image/*">
            </div>

            <div class="file-box">
                <span>Upload Video</span>
                <input type="file" name="video" accept="video/*">
            </div>

        </div>

        <button type="submit" class="submit-btn">
            Save Post
        </button>

    </form>

    <a class="back-link" href="index.php">← Back to Home</a>

</div>

</body>
</html>