<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SALES TRACKER SYSTEM</title>
    <link rel="stylesheet" type="text/css" href="systemdesign1.css">

    <style>
    .Socmedlogo {
        display: flex;
        justify-content: center;
        gap: 30px;
        padding: 15px;
    }

    /* Style each link as a circle button */
    .Socmedlogo a {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: 0.3s ease;
        text-decoration: none;
    }

    /* SVG icon style */
    .Socmedlogo svg {
        width: 90px;
        height: 90px;
        fill: white;
        transition: 0.3s ease;
    }

    /* Hover effects */
    .Socmedlogo a:hover {
        transform: translateY(-6px) scale(1.08);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
    }

    /* Individual hover colors */
    .Socmedlogo a:nth-child(1):hover {
        background: #1877f2; /* Facebook Blue */
    }

    .Socmedlogo a:nth-child(2):hover {
        background: #ff0000; /* YouTube Red */
    }

    .Socmedlogo a:nth-child(3):hover {
        background: #ea4335; /* Gmail Red */
    }

    .text-line {
        display: flex;
        justify-content: center;
        gap: 20px;
        font-size: 15px;
        color: white;
        font-family: serif;
    }

    /* === System Description Styling === */
    .system-description {
        max-width: 600px;
        margin: 40px auto 40px;
        background: rgba(255, 255, 255, 0.12);
        padding: 30px 40px;
        border-radius: 12px;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
        color: #f0f9ff;
        font-family: 'Poppins', sans-serif;
        text-align: center;
    }
    
    .system-description h2 {
        font-size: 2rem;
        margin-bottom: 20px;
        color: #00e5ff;
        font-weight: 700;
    }
    
    .system-description p {
        font-size: 1.1rem;
        line-height: 1.6;
        letter-spacing: 0.03em;
    }

    /* Responsive */
    @media (max-width: 640px) {
        .system-description {
            margin: 30px 20px 40px;
            padding: 25px 20px;
        }
        .system-description h2 {
            font-size: 1.6rem;
        }
    }
    </style>

</head>
<body>
    <nav id="navb" class="navbar">
        <div id="divb" class="navdiv"> <a href="#">STS ABOUT </a>
            <ul id="ulb">
                <li><a href="dashboard.php">HOME</a></li>
            <li><a href="info.php">ABOUT</a></li>
            <li><a href="inventory.php">INVENTORY</a></li>
            <li><a href="summary.php">SUMMARY</a></li>
            <div class="menu">
                <li class="btn7">SETTING

                <div class="content">
                    <a href="myprof.php">Profile </a>
                    <a href="logout.php">Logout </a>
                    
                </div>
            </div>
            
            </ul>
        </div>
    </nav>
    

  
   
    <!-- Inserted system description section -->
    <section class="system-description">
        <h2>About Sales Tracker System</h2>
        <p>
            Sales Tracker System is a modern, user-friendly platform designed to help businesses efficiently manage sales, monitor inventory, analyze performance, and make data-driven decisions. With real-time tracking, insightful summaries, and a clean interface, it empowers business owners to grow and optimize their operations effortlessly.
        </p>
    </section>

    <section class="system-description">
        <h2>About Sales Tracker System</h2>
        <p>
            Sales Tracker System  for Gab_Phoenixian Store, Located at NewPoblacion Cabusao Camarines Sur.
        </p>
    </section>


    <div class="Socmedlogo">
        <a href="#"><svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><title>Facebook</title><path d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647Z"/></svg></a>
        <a href="#"><svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><title>YouTube</title><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg></a>
        <a href="#"><svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><title>Gmail</title><path d="M24 5.457v13.909c0 .904-.732 1.636-1.636 1.636h-3.819V11.73L12 16.64l-6.545-4.91v9.273H1.636A1.636 1.636 0 0 1 0 19.366V5.457c0-2.023 2.309-3.178 3.927-1.964L5.455 4.64 12 9.548l6.545-4.91 1.528-1.145C21.69 2.28 24 3.434 24 5.457z"/></svg></a>
    </div>

    <div class="text-line">
       <h5>STS.facebook.com</h5>
       <h5>STS.youtube.com</h5>
       <h5>STS@gmail.com</h5>
    </div>
</body>
</html>