<?php
/*ini_set('session.gc_maxlifetime', 1200);
ini_set("session.cookie_lifetime", 1200);
*/
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/*if (isset($_SESSION["LAST_ACTIVITY"]) && (time() - $_SESSION["LAST_ACTIVITY"] > 1200)) {
    session_unset();
    session_destroy();
    header("Location: JustIndex.php");
    exit();
}

$_SESSION["LAST_ACTIVITY"] = time();
*/

if (!isset($_SESSION["user"])) {
    header("Location: TestHome2.php");
    exit();
}


function logout1() {
    setcookie("user", "", time() - 1200, "/");
    session_unset();
    session_destroy();
    header("Location: TestHome2.php");
    exit();
}
if (isset($_GET["logout11"]) && $_GET["logout11"] == "true") {
    logout1();
}
?>
<!-------------Some--------->
<!-------------Test--------->
<?php
$hostName = "localhost";
$dbUser = "root";
$dbPassword = "";
$dbName = "justomom";
$conn = mysqli_connect($hostName, $dbUser, $dbPassword, $dbName);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (!isset($_SESSION["user"])) {
    die("User not logged in");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- BOXICONS -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="https://kit.fontawesome.com/d67a331a91.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="style3.css">
    <title>Ludiflex | Login & Registration</title>
</head>
<body>
<div class="wrapper">
    <nav class="nav">
        <div class="nav-logo">
            <p>LOGO .</p>
        </div>
        <div class="nav-menu" id="navMenu">
            <ul>
                <li><a href="#" class="link active">Home</a></li>
                <li><a href="#" class="link">Blog</a></li>
                <li><a href="#" class="link">Services</a></li>
                <li><a href="#" class="link">About</a></li>
            </ul>
        </div>
        <div class="nav-button">

            <?php
            if (isset($_GET["logout11"]) && $_GET["logout11"] == "true") {
                logout1();
            }
            ?>

            <button class="btn" id="registerBtn">Sign Up</button>
            <button class="btn white-btn" name="logout11" id="loginBtn" onclick="window.location.href='?logout11=true'">Sign Out</button> 
        </div>
        <div class="nav-menu-btn">
            <i class="bx bx-menu" onclick="myMenuFunction()"></i>            
        </div>
    </nav>

    <div class="form-box">

        <?php
        
        $userEmail = $_SESSION["user"];

        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["save"])) {
            $newFirstname = $_POST["firstname"];
            $newLastname = $_POST["lastname"];
            $newEmail = $_POST["email"];
            $smsm = array();

            $sql = "UPDATE okko SET firstname = ?, lastname = ?, email = ? WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $newFirstname, $newLastname, $newEmail, $userEmail);

            if ($stmt->execute()) {
                $_SESSION["user"] = $newEmail; // อัปเดต Session ด้วยอีเมลใหม่
                echo array_push($smsm, "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    if (window.innerWidth > 540) {
                        ShowToT(AllReqMsg);
                    }
                });
                </script>");
                $userEmail = $newEmail; // อัปเดตตัวแปร $userEmail ด้วยอีเมลใหม่
            } else {
                echo "Error updating record: " . $conn->error;
            }

            $stmt->close();
        }

        // ดึงข้อมูลผู้ใช้จากฐานข้อมูล
        $sql = "SELECT firstname, lastname, email FROM okko WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $userEmail);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $firstname = $row['firstname'];
            $lastname = $row['lastname'];
            $email = $row['email'];
        } else {
            echo "No user found";
        }

        $stmt->close();
        $conn->close();
        
        ?>

        <!-------------Form--------->
        <form action="" method="POST">
            <div class="login-container" id="login">
                <div class="top">

                </div>

                <div class="two-forms">
                    <div class="input-box">
                    <input type="text" class="input-field" name="firstname" placeholder="Firstname" value="<?php echo isset($firstname) ? $firstname : ''; ?>">
                        <i class="bx bx-user"></i>
                    </div>
                    <div class="input-box">
                        <input type="text" class="input-field" name="lastname" placeholder="Lastname" value="<?php echo isset($lastname) ? $lastname : ''; ?>">
                        <i class="bx bx-user"></i>
                    </div>
                </div>
                <div class="input-box">
                        <input type="text" class="input-field" name="email" placeholder="Your Email" value="<?php echo isset($email) ? $email : ''; ?>">
                        <i class="bx bx-envelope"></i>
                </div>
                
                <div class="input-box">
                    <input type="submit" class="submit" name="save" value="Save">
                </div>
                <div class="two-col">
            
                </div>
            </div>
        </form>

    </div>
</div>

<script>
    let TottBox = document.getElementById("TottBox");
    // all msg fpr PC
    let RegSuccessMsg = "<i class='fa-regular fa-circle-check'></i> <div class='message'><span class='textt title'>Successfully!</span><span class='textt subtitle'>You are registered successfully</span></div><i class='fa-solid fa-x closee'></i>";

    // da regiserr msg
    let AllReqMsg = "<i class='fa-regular fa-circle-xmark'></i> <div class='message'><span class='textt title'>All fields are required!</span><span class='textt subtitle'>You need to enter all the information</span></div><i class='fa-solid fa-x closee'></i>";
    let YourNameMsg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title nnn'>Warning!</span><span class='textt subtitle nnn'>Please enter your firstname and lastname</span></div><i class='fa-solid fa-x closee'></i>";
    let EmailValMsg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>Warning!</span><span class='textt subtitle'>The Email need has @ for register</span></div><i class='fa-solid fa-x closee'></i>";
    let EnterPasswordMsg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>Warning!</span><span class='textt subtitle'>Please enter your password</span></div><i class='fa-solid fa-x closee'></i>";
    let Password44Msg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>Warning!</span><span class='textt subtitle'>Password must be at least 4 charactes long</span></div><i class='fa-solid fa-x closee'></i>";
    let EmailExiMsg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>Warning!</span><span class='textt subtitle'>Email is alredy exists</span></div><i class='fa-solid fa-x closee'></i>";
    
    // da login msg
    let EmailMsg = "<i class='fa-regular fa-circle-xmark'></i> <div class='message'><span class='textt title'>Something went wrong!</span><span class='textt subtitle'>Email does not match!</span></div><i class='fa-solid fa-x closee'></i>";
    let PasswordMsg = "<i class='fa-regular fa-circle-xmark'></i> <div class='message'><span class='textt title'>Something went wrong!</span><span class='textt subtitle'>Password does not match</span></div><i class='fa-solid fa-x closee'></i>";
    let EmailememMsg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>Warning!</span><span class='textt subtitle'>Please enter your Email</span></div><i class='fa-solid fa-x closee'></i>";

    // all msg for mobali
    let mobaAllrq = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>All fields are required!</span><span class='textt subtitle'>You need to enter all your info for login!</span></div><i class='fa-solid fa-x closee'></i>";
    let mobaEmorPass = "<i class='fa-regular fa-circle-xmark'></i> <div class='message'><span class='textt title'>Something went wrong!</span><span class='textt subtitle'>Email or Password does not match!</span></div><i class='fa-solid fa-x closee'></i>";

    function ShowToT(msg){
        let tottss = document.createElement("div");
        tottss.classList.add("tottss");
        tottss.innerHTML = msg;
        TottBox.appendChild(tottss);

        if(msg.includes("Email does not match")){
            tottss.classList.add("emailnot");
        }
        if(msg.includes("Password does not match")){
            tottss.classList.add("passnot");
        }
        if(msg.includes("All fields are required")){
            tottss.classList.add("all");
        }
        if(msg.includes("firstname and lastname")){
            tottss.classList.add("enteryouname");
        }
        if(msg.includes("The Email need has")){
            tottss.classList.add("emailvalid");
        }
        if(msg.includes("Please enter your password")){
            tottss.classList.add("enterpass");
        }
        if(msg.includes("least 4 charactes long")){
            tottss.classList.add("password44");
        }
        if(msg.includes("alredy exists")){
            tottss.classList.add("emailexists");
        }
        if(msg.includes("enter your Email")){
            tottss.classList.add("emailemem");
        }
        if(msg.includes("all your info for login!")){
            tottss.classList.add("mobaalllogin");
        }
        if(msg.includes("Email or Password does not match!")){
            tottss.classList.add("mobaemorpass");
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