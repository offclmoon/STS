<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Gab Phoenixian Store | Sales System</title>

<link rel="stylesheet" type="text/css" href="systemdesign1.css">

<style>
    body{
     background-image: url(https://images.rawpixel.com/image_800/czNmcy1wcml2YXRlL3Jhd3BpeGVsX2ltYWdlcy93ZWJzaXRlX2NvbnRlbnQvbHIvdjEwMTYtYy0wMmQta3NoNnFkcWcuanBn.jpg) ; padding-top: 100px; 
     padding-left: 400px; 
     background-size: cover; 
     background-repeat: repeat-x;   

/* Hero Section Upgrade */
.hero{
    max-width: 900px;
    margin-left: 120px;
    margin-top: 120px;
}

.brand-box{
    display: flex;
    align-items: center;
    gap: 30px;
    margin-bottom: 40px;
}



.hero h1{
    font-size: 48px;
    font-weight: 700;
    line-height: 1.2;
}

.hero span{
    color: #00e5ff;
}

.glass-box{
    margin-top: 40px;
    width: 600px;
    padding: 30px;
    border-radius: 18px;
    font-size: 16px;
    line-height: 1.6;
}

.brand-logo{
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);

    border: 1px solid rgba(255,255,255,0.2);
    padding: 20px;
    border-radius: 20px;

    box-shadow: 0 10px 30px rgba(0,229,255,0.3);
}

.brand-logo img{
    width: 80px;   /* smaller logo */
    height: auto;
}

/* Text Styling */
.welcome-text{
    font-size: 20px;
    font-weight: 400;
    color: #cbd5e1;
}

.store-title{
    font-size: 48px;
    font-weight: 700;
    background: linear-gradient(90deg,#00e5ff,#2563eb);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin: 5px 0 10px 0;
}

.tagline{
    font-size: 17px;
    color: #94a3b8;
}

/* CTA */
.cta-btn{
    display: inline-block;
    margin-top: 30px;
    background: linear-gradient(135deg,#00e5ff,#2563eb);
    padding: 14px 28px;
    border-radius: 10px;
    text-decoration: none;
    color: white;
    font-weight: 600;
    transition: 0.3s;
}

.cta-btn:hover{
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(0,229,255,0.4);
}

/* Logo inside navbar */
.logo-wrap{
    display: flex;
    align-items: center;
    gap: 12px;
}

.logo-wrap img{
    width: 60px;
    height: 60px;
    object-fit: contain;
}

.store-name{
    font-size: 20px;
    font-weight: 700;
    color: #00e5ff;
}

</style>

</head>
<body>

<nav id="navb" class="navbar">
    <div id="divb" class="navdiv">

        <!-- LOGO + STORE NAME -->
        <div class="logo-wrap">
            <img src="assets/image/logosts.png" alt="Store Logo">
            <div class="store-name">SALES TRACKER SYSTEM</div>
        </div>

        <ul id="ulb">
            <li><a href="dashboard.php">HOME</a></li>
            <li><a href="info.php">ABOUT</a></li>
            <li><a href="inventory.php">INVENTORY</a></li>
            <li><a href="summary.php">SUMMARY</a></li>

            <div class="menu">
                <li class="btn7">SETTING
                    <div class="content">
                        <a href="myprof.php">Profile</a>
                        <a href="logout.php">Logout</a>
                    </div>
                </li>
            </div>
        </ul>

    </div>
</nav>

<!-- HERO SECTION -->
<div class="hero">

    <div class="brand-box">

        <div class="brand-logo">
            <img src="assets/image/logo.png" alt="Gab Phoenixian Store Logo">
        </div>

        <div class="brand-text">
            <h2 class="welcome-text">Welcome </h2>
            <h1 class="store-title">Gab Phoenixian Store</h1>
            <p class="tagline">
                By STS Powering your business with intelligence, speed, and precision.
            </p>
        </div>

    </div>

    <div class="glass-box">
        Track sales, manage inventory, analyze performance, 
        and grow your business with a modern digital system 
        designed for clarity and total control.
    </div>

    <a href="inventory.php" class="cta-btn">Start Managing →</a>

</div>

</body>
</html>