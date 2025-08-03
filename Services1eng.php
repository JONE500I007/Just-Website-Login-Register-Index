<a?php
session_start();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- BOXICONS -->
    <link rel="shortcut icon" type="image/x-icon" href="image/Tor444.png">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="https://kit.fontawesome.com/d67a331a91.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style3.css">
    <title>SM | Index Profile</title>
</head>
<div id="TottBox"></div>
<body>
<div class="wrapper">
    <nav class="nav">
        <div class="nav-logo">
            <p>LOGO .</p>
        </div>
        <div class="nav-menu" id="navMenu">
            <ul>
                <a href="Services1thai.php">
                    <img src="image/Thailand-flag11.png" class="imforch ss11" width="25" height="25" style="position: relative; top: 36px; right: 240px; cursor: pointer;">
                </a>
                <li><a href="JustIndex2eng.php" class="link">Profile</a></li>
                <li><a href="ContactMe1eng.php" class="link ">Contact me</a></li>
                <li><a href="Services1eng.php" class="link active">Services</a></li>
                <li><a href="TestHome2eng.php" class="link">Register Page</a></li>
            </ul>
        </div>
        <div class="nav-button">
            <button class="btn white-btn vb11" id="loginBtn" href="TestHome2eng.php">Sign Up</button>
            <button class="btn vb11" id="registerBtn" href="TestHome2eng.php">Sign Out</button>
        </div>
        <div class="nav-menu-btn">
            <i class="bx bx-menu" onclick="myMenuFunction()"></i>            
        </div>
    </nav>

    <div class="form-box">
        
        <!-------------Form--------->

        <form class="JustFomr" id="login" method="POST" action="" enctype="multipart/form-data">

                            
                <h2 class="hh22 ss22 sss444">WE DONT HAVE FOR NOW</h2>


        </form>

    </div>
</div>

<script>
    
    function myMenuFunction() {
        var i = document.getElementById("navMenu");

        if(i.className === "nav-menu") {
            i.className += " responsive";
        } else {
            i.className = "nav-menu";
        }
    }

</script>

<script>
    window.addEventListener("scroll", function() {
    var nav = document.querySelector(".nav");
    if (window.scrollY > 50) {
        nav.classList.add("nav-scrolled");
    } else {
        nav.classList.remove("nav-scrolled");
    }
});
</script>

</body>
</html>