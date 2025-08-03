<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["remember_me"])) {
        ini_set("session.gc_maxlifetime", 1200);
        ini_set("session.cookie_lifetime", 1200);
    } else {
        ini_set("session.gc_maxlifetime", 0);
        ini_set("session.cookie_lifetime", 0);
    }
}
session_start();

/*
if (isset($_SESSION["user"])) {
    header("Location: JustIndex.php");
}
*/
if (isset($_SESSION["Error_msgIndex"])) {
    echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            ShowToT(WhgoIndex);
        });
        </script>";
    unset($_SESSION["Error_msgIndex"]); 
}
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
    <link rel="stylesheet" href="style.css">
    <title>SM | Login & Registration</title>
</head>
<div id="TottBox"></div>
<body>
<div class="wrapper">
    <nav class="nav">
        <div class="nav-logo">
            <p>LOGO .</p>
        </div>
        <div class="nav-menu" id="navMenu">
            <ul class="uuii">
                <a href="TestHome2eng.php">
                    <img src="image/american-flag11.png" class="imforch ww22" width="25" height="25" style="position: relative; top: 7px; right: 270px; cursor: pointer;">
                </a>
                <li><a href="JustIndex2thai.php" class="link">โปรไฟล์</a></li>
                <li><a href="ContactMe1thai.php" class="link">ติดต่อฉัน</a></li>
                <li><a href="Services1thai.php" class="link">บริการ</a></li>
                <li><a href="TestHome2thai.php" class="link active">หน้าทะเบียน</a></li>
            </ul>
        </div>
        <div class="nav-button">
            <button class="btn white-btn" id="loginBtn" onclick="login()">เข้าสู่ระบบ</button>
            <button class="btn" id="registerBtn" onclick="register()">ลงทะเบียน</button>
        </div>
        <div class="nav-menu-btn">
            <i class="bx bx-menu" onclick="myMenuFunction()"></i>            
        </div>
    </nav>

    <div class="form-box">

        <!-------------PHP Register--------->
        <?php
        
        if (isset($_POST["s_register"])) {
            $firstname = $_POST["firstname"];
            $lastname = $_POST["lastname"];
            $email = $_POST["email"];
            $password = $_POST["password"];
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $error = array();

            // For Window Destop
            if (empty($firstname) && empty($lastname) && empty($email) && empty($password)) {
                array_push($error,"<script>
                document.addEventListener('DOMContentLoaded', function() {
                    if (window.innerWidth > 786) {
                        ShowToT(AllReqMsg);
                    }
                });
                </script>");
            } else {
                if (empty($firstname) || empty($lastname)) {
                    array_push($error,"<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (window.innerWidth > 786) {
                            ShowToT(YourNameMsg);
                        }
                    });
                    </script>");
                } 
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    array_push($error,"<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (window.innerWidth > 786) {
                            ShowToT(EmailValMsg);
                        }
                    });
                    </script>");
                }
                if (empty($password)) {
                    array_push($error,"<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (window.innerWidth > 786) {
                            ShowToT(EnterPasswordMsg);
                        }
                    });
                    </script>");
                } else if (strlen($password) < 4) {
                    array_push($error,"<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (window.innerWidth > 786) {
                            ShowToT(Password44Msg);
                        }
                    });
                    </script>");
                } 
            }
            
            // for da mobblie fon
            
            require_once "database2.php";
            $sql = "SELECT * FROM okko WHERE email = '$email'";
            $result = mysqli_query($conn, $sql);
            $rowCount = mysqli_num_rows($result);
            if ($rowCount > 0) {
              array_push($error,"<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (window.innerWidth > 786) {
                            ShowToT(EmailExiMsg);
                        } if (window.innerWidth <= 786) {
                            ShowToT(EmailExiMsg);
                        }
                    });
                    </script>");
            // msg for da mobblie fon
            } else if (empty($firstname) && empty($lastname) && empty($email) && empty($password)) {
                array_push($error,"<script>
                document.addEventListener('DOMContentLoaded', function() {
                    if (window.innerWidth <= 786) {
                        ShowToT(AllReqMsg);
                    }
                });
                </script>");
            } else { 
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    array_push($error,"<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (window.innerWidth <= 786) {
                            ShowToT(EmailValMsg);
                        }
                    });
                    </script>");
                } else if (empty($password)) {
                    array_push($error,"<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (window.innerWidth <= 786) {
                            ShowToT(EnterPasswordMsg);
                        }
                    });
                    </script>");
                } else if (strlen($password) < 4) {
                    array_push($error,"<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (window.innerWidth <= 786) {
                            ShowToT(Password44Msg);
                        }
                    });
                    </script>");
                } 
            }
      
            if (count($error) > 0) {
              foreach ($error as $error) {
                echo "<div class='alert alert-danger'>$error</div>";
      
              }
            } else {
              
              $sql = "INSERT INTO okko (firstname, lastname, email, password) VALUES (?, ?, ?, ?)";
              $stmt = mysqli_stmt_init($conn);
              $preparerStmt = mysqli_stmt_prepare($stmt, $sql);
      
              if ($preparerStmt) {
                mysqli_stmt_bind_param($stmt, "ssss", $firstname, $lastname, $email, $passwordHash);
                mysqli_stmt_execute($stmt);
                echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        ShowToT(RegSuccessMsg);
                    });
                    </script>";

                
                $_SESSION["user"] = $email;
                if (isset($_POST["remember_me"])) {
                    setcookie("user", $email, time() + 1200, "/");
                }

                //header("Location: " . $_SERVER['PHP_SELF']);
                //exit();

              } else {
                die("Something went wrong");
              }
            }
          }                 
        ?>

        <!-------------PHP Login--------->
        <?php

        if (isset($_POST["s_sign_in"])) {
            $email = isset($_POST["email"]) ? $_POST["email"] : '';
            $password = isset($_POST["password"]) ? $_POST["password"] : '';
            require_once "database2.php";
            $sql = "SELECT * FROM okko WHERE email = '$email'";
            $result = mysqli_query($conn, $sql);
            $user = mysqli_fetch_array($result, MYSQLI_ASSOC);

            if ($user) {
                if (password_verify($password, $user["password"])) {
                    session_start();
                    $_SESSION["user"] = "yes";
                    header("Location: JustIndex2eng.php");                    
                    $_SESSION["user"] = $email;
                    if (isset($_POST["remember_me"])) {
                        setcookie("user", $email, time() + 1200, "/");
                    }
                    die();


                    // msg for PC destop
                } if (empty($password)) {
                    echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (window.innerWidth > 786) {
                            ShowToT(EnterPasswordMsg);
                        }
                    });
                    </script>";
                } else {
                    echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (window.innerWidth > 786) {
                            ShowToT(PasswordMsg);
                        }
                    });
                    </script>";
                }

            } else {
                /*if (empty($email) && empty($password)) {
                    echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        ShowToT(AllReqMsg);
                    });
                    </script>";
                } */
                if (empty($email)) {
                    echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (window.innerWidth > 786) {
                            ShowToT(EmailememMsg);
                        }
                    });
                    </script>";
                } else {
                    echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (window.innerWidth > 786) {
                            ShowToT(EmailMsg);
                        }
                    });
                    </script>";
                } if (empty($password)) {
                    echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (window.innerWidth > 786) {
                            ShowToT(EnterPasswordMsg);
                        }
                    });
                    </script>";
                }

                // msg for mobile phone
                if (empty($password) || empty($password)) {
                    echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (window.innerWidth <= 786) {
                            ShowToT(mobaAllrq);
                        }
                    });
                    </script>";
                } else {
                    echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (window.innerWidth <= 786) {
                            ShowToT(mobaEmorPass);
                        }
                    });
                    </script>";
                }
            }
        }
        
        ?>

        <!-------------Login--------->

        <form class="login-container" id="login" method="POST" action="">
            <div>
                <div class="top">
                    <span>ยังไม่มีบัญชี?<a href="#" onclick="register()">ลงทะเบียน</a></span>
                    <header>เข้าสู่ระบบ</header>
                </div>

                <div class="input-box">
                    <input type="text" class="input-field" name="email" placeholder="อีเมลของคุณ">
                    <i class="bx bx-user"></i>
                    <!-- <div class="error-message" id="email-error"></div> -->
                </div>
                <div class="input-box">
                    <input type="password" class="input-field pass1" id="password" name="password" placeholder="รหัสผ่าน">
                    <i class="bx bx-lock-alt"></i>
                    <i class="bx bx-hide hide-icon" id="hide" onclick="dapass()"></i>
                    <!-- <div class="error-message" id="password-error"></div> -->

                </div>
                <div class="input-box">
                    <input type="submit" class="submit" name="s_sign_in" value="เข้าสู่ระบบ">
                </div>
                <div class="two-col">
                    <div class="one">
                        <input type="checkbox" id="login-check" name="remember_me" value="1">
                        <label for="login-check"> จดจำฉัน</label>
                    </div>
                    <div class="two">
                        <label><a href="#">ลืมรหัสผ่าน?</a></label>
                    </div>
                </div>
            </div>
        </form>

        <!-------------Register--------->
        <form class="register-container" id="register" method="POST" action="">
            <div>
                <div class="top">
                    <span>มีบัญชีอยู่แล้ว? <a href="#" onclick="login()">เข้าสู่ระบบ</a></span>
                    <header>ลงทะเบียน</header>
                </div>
                <div class="two-forms">
                    <div class="input-box">
                        <input type="text" class="input-field" name="firstname" placeholder="ชื่อ">
                        <i class="bx bx-user"></i>
                    </div>
                    <div class="input-box">
                        <input type="text" class="input-field" name="lastname" placeholder="นามสกุล">
                        <i class="bx bx-user"></i>
                    </div>
                </div>
                <div class="input-box">
                    <input type="text" class="input-field" name="email" placeholder="อีเมล">
                    <i class="bx bx-envelope"></i>
                </div>
                <div class="input-box">
                    <input type="password" class="input-field pass1" id="password2" name="password" placeholder="รหัสผ่าน">
                    <i class="bx bx-lock-alt"></i>
                    <i class="bx bx-hide hide-icon" id="hide2" onclick="dapass2()"></i>
                </div>
                <div class="input-box">
                    <input type="submit" class="submit" name="s_register" value="ลงทะเบียน">
                </div>
                <div class="two-col">
                    <div class="one">
                        <input type="checkbox" id="register-check" name="remember_me" value="1">
                        <label for="register-check" name="remember_me"> จดจำฉัน</label>
                    </div>
                    <div class="two">
                        <label><a href="Services1thai.php">ข้อกำหนดและเงื่อนไข</a></label>
                    </div>
                </div>
            </div>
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

    var a = document.getElementById("loginBtn");
    var b = document.getElementById("registerBtn");
    var x = document.getElementById("login");
    var y = document.getElementById("register");

    function login() {
        x.style.left = "4px";
        y.style.right = "-520px";
        a.className += " white-btn"
        b.className = "btn";
        x.style.opacity = 1;
        y.style.opacity = 0;
    }

    function register() {
        x.style.left = "-510px";
        y.style.right = "5px";
        a.className = "btn";
        b.className += " white-btn";
        x.style.opacity = 0;
        y.style.opacity = 1;
    }
</script>

<script>
    var hh;
    function dapass() {
        var passFF = document.getElementById("password");
        var iihh = document.getElementById("hide");
        if(hh == 1) {
            passFF.type = "password";
            iihh.className = "bx bx-hide hide-icon";
            hh = 0;
    }
        else {
            passFF.type = "text";
            iihh.className = "bx bx-show hide-icon";
            hh = 1;
        }
    }

    var hh2;
    function dapass2() {
        var passFF2 = document.getElementById("password2");
        var iihh2 = document.getElementById("hide2");
        if(hh2 == 1) {
            passFF2.type = "password";
            iihh2.className = "bx bx-hide hide-icon";
            hh2 = 0;
    }
        else {
            passFF2.type = "text";
            iihh2.className = "bx bx-show hide-icon";
            hh2 = 1;
        }
    }
</script>

<script>
    let TottBox = document.getElementById("TottBox");
    // all msg fpr PC
    let RegSuccessMsg = "<i class='fa-regular fa-circle-check'></i> <div class='message'><span class='textt title'>สำเร็จ!</span><span class='textt subtitle'>คุณลงทะเบียนเรียบร้อยแล้ว</span></div><i class='fa-solid fa-x closee'></i>";

    // da regiserr msg
    let AllReqMsg = "<i class='fa-regular fa-circle-xmark'></i> <div class='message'><span class='textt title'>คุณใส่ข้อมูลไม่ครบ!</span><span class='textt subtitle'>คุณต้องใส่ข้อมูลให้ครบทั้งหมดถึงจะลงทะเบียนได้</span></div><i class='fa-solid fa-x closee'></i>";
    let YourNameMsg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title nnn'>คำเตือน!</span><span class='textt subtitle nnn'>กรุณากรอกชื่อและนามสกุลของคุณ</span></div><i class='fa-solid fa-x closee'></i>";
    let EmailValMsg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>คำเตือน!</span><span class='textt subtitle'>อีเมล์ต้องมี @ สำหรับการลงทะเบียน</span></div><i class='fa-solid fa-x closee'></i>";
    let EnterPasswordMsg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>คำเตือน!</span><span class='textt subtitle'>กรุณากรอกรหัสผ่านของคุณ</span></div><i class='fa-solid fa-x closee'></i>";
    let Password44Msg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>คำเตือน!</span><span class='textt subtitle'>รหัสผ่านต้องมีความยาวอย่างน้อย 4 ตัวอักษร</span></div><i class='fa-solid fa-x closee'></i>";
    let EmailExiMsg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>คำเตือน!</span><span class='textt subtitle'>อีเมลนี้มีอยู่แล้ว</span></div><i class='fa-solid fa-x closee'></i>";
    
    // da login msg
    let EmailMsg = "<i class='fa-regular fa-circle-xmark'></i> <div class='message'><span class='textt title'>เกินข้อผิดพลาดบ้างอย่าง!</span><span class='textt subtitle'>อีเมลไม่ตรงกัน!</span></div><i class='fa-solid fa-x closee'></i>";
    let PasswordMsg = "<i class='fa-regular fa-circle-xmark'></i> <div class='message'><span class='textt title'>เกินข้อผิดพลาดบ้างอย่าง!</span><span class='textt subtitle'>รหัสผ่านไม่ตรงกัน</span></div><i class='fa-solid fa-x closee'></i>";
    let EmailememMsg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>คำเตือน!</span><span class='textt subtitle'>กรุณากรอกอีเมล์ของคุณ</span></div><i class='fa-solid fa-x closee'></i>";

    // all msg for mobali
    let mobaAllrq = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>คุณใส่ข้อมูลไม่ครบ!</span><span class='textt subtitle'>คุณต้องใส่ข้อมูลทั้งหมดก่อนเพื่อเข้าสู่ระบบ!</span></div><i class='fa-solid fa-x closee'></i>";
    let mobaEmorPass = "<i class='fa-regular fa-circle-xmark'></i> <div class='message'><span class='textt title'>เกินข้อผิดพลาดบ้างอย่าง!</span><span class='textt subtitle'>อีเมลหรือรหัสผ่านไม่ตรงกัน!</span></div><i class='fa-solid fa-x closee'></i>";

    // msg whwnm go index or gogogo
    let WhgoIndex = "<i class='fa-regular fa-circle-xmark'></i> <div class='message'><span class='textt title'>เกินข้อผิดพลาดบ้างอย่าง!</span><span class='textt subtitle'>คุณต้องเข้าสู่ระบบก่อนจึงจะไปหน้าอื่นได้!</span></div><i class='fa-solid fa-x closee'></i>";

    function ShowToT(msg){
        let tottss = document.createElement("div");
        tottss.classList.add("tottss");
        tottss.innerHTML = msg;
        TottBox.appendChild(tottss);

        if(msg.includes("อีเมลไม่ตรงกัน")){
            tottss.classList.add("emailnot");
        }
        if(msg.includes("รหัสผ่านไม่ตรงกัน")){
            tottss.classList.add("passnot");
        }
        if(msg.includes("คุณต้องใส่ข้อมูลให้ครบทั้งหมด")){
            tottss.classList.add("all");
        }
        if(msg.includes("กรุณากรอกชื่อและนามสกุลของคุณ")){
            tottss.classList.add("enteryouname");
        }
        if(msg.includes("อีเมล์ต้องมี @ สำหรับการลงทะเบียน")){
            tottss.classList.add("emailvalid");
        }
        if(msg.includes("กรุณากรอกรหัสผ่านของคุณ")){
            tottss.classList.add("enterpass");
        }
        if(msg.includes("รหัสผ่านต้องมีความยาวอย่างน้อย 4 ตัวอักษร")){
            tottss.classList.add("password44");
        }
        if(msg.includes("อีเมลนี้มีอยู่แล้ว")){
            tottss.classList.add("emailexists");
        }
        if(msg.includes("กรุณากรอกอีเมล์ของคุณ")){
            tottss.classList.add("emailemem");
        }
        if(msg.includes("คุณต้องใส่ข้อมูลทั้งหมดก่อนเพื่อเข้าสู่ระบบ!")){
            tottss.classList.add("mobaalllogin");
        }
        if(msg.includes("อีเมลหรือรหัสผ่านไม่ตรงกัน!")){
            tottss.classList.add("mobaemorpass");
        }
        if(msg.includes("คุณต้องเข้าสู่ระบบก่อนจึงจะไปหน้าอื่นได้!")){
            tottss.classList.add("whgoindex");
        }
        


        tottss.timeoutId = setTimeout(() => removeToast(tottss), 5000);
        // 1000 ms = 1s

        const CloseBut = tottss.querySelector(".closee");
        if (CloseBut) {
            CloseBut.addEventListener("click", () => removeToast(tottss));
        }
    }

    function removeToast(toasteee) {
    toasteee.classList.add("dahide");
    if (toasteee.timeoutId) clearTimeout(toasteee.timeoutId);
    setTimeout(() => toasteee.remove(), 350);
    }
</script>

</body>
</html>