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
    $_SESSION["Error_msgIndex"] = "just login";
    header("Location: TestHome2eng.php");
    exit();
}


function logout22() {
    setcookie("user", "", time() - 1200, "/");
    session_unset();
    session_destroy();
    header("Location: TestHome2eng.php");
    exit();
}
if (isset($_GET["logout11"]) && $_GET["logout11"] == "true") {
    logout22();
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
                <a href="JustIndex2thai.php">
                    <img src="image/Thailand-flag11.png" class="imforch ss11" width="25" height="25" width="25" height="25" style="position: relative; top: 7px; right: 230px; cursor: pointer;">
                </a>
                <li><a href="JustIndex2eng.php" class="link active">Profile</a></li>
                <li><a href="ContactMe1eng.php" class="link">Contact me</a></li>
                <li><a href="Services1eng.php" class="link">Services</a></li>
                <li><a href="TestHome2eng.php" class="link">Register Page</a></li>
            </ul>
        </div>
        <div class="nav-button">
        <?php
            if (isset($_GET["logout11"]) && $_GET["logout11"] == "true") {
                logout22();
            }
            ?>

            <button class="btn bv12" id="registerBtn">Sign Up</button>
            <button class="btn white-btn" name="logout11" id="loginBtn" onclick="window.location.href='?logout11=true'">Sign Out</button> 
        </div>
        <div class="nav-menu-btn">
            <i class="bx bx-menu" onclick="myMenuFunction()"></i>            
        </div>
    </nav>

    <div class="form-box">
        
        <?php

        require_once "database2.php";
        
        $hostName = "localhost";
        $dbUser = "root";
        $dbPassword = "";
        $dbName = "justomom";
        $conn = mysqli_connect($hostName, $dbUser, $dbPassword, $dbName);

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        if (!isset($_SESSION["user"])) {
            echo "<script>
                            document.addEventListener('DOMContentLoaded', function() {
                                ShowToT(AllError);
                            });
                            </script>";
            die("User not logged in");
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["savechanges"])) {
            // get from form
            $firstname = $_POST["firstname"];
            $lastname = $_POST["lastname"];
            $email = $_POST["email"];
            $address1 = $_POST["address1"];
            $address2 = $_POST["address2"];
            $old_school = isset($_POST["old_school"]) ? $_POST["old_school"] : '';
            $gender = $_POST["gender"];
            $numphone = isset($_POST["numphone"]) ? $_POST["numphone"] : '';
            $faculty = $_POST["faculty"];
            $branch = isset($_POST["branch"]) ? $_POST["branch"] : '';
            $reason_for_enter = isset($_POST["reason_for_enter"]) ? $_POST["reason_for_enter"] : '';
            //$profile_image = $_POST["profile_image"];
            $date_fortime = $_POST["date_fortime"];


            $currrrrEmail = $_SESSION["user"];

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                echo "Da Error but I dont know";
                // use old email for ss
                $email = $currrrrEmail;
            } else {
                // chack Email if duplicate
                $sql = "SELECT * FROM okko WHERE email = ? AND email != ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ss", $email, $currrrrEmail);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (window.innerWidth > 786) {
                            ShowToT(EmailExiMsg);
                        } if (window.innerWidth <= 786) {
                            ShowToT(EmailExiMsg);
                        }
                    });
                    </script>";
                    $email = $currrrrEmail; // sitll email to old email if ahhh something idk
                } else {
                    // update to databa
                    $sql = "UPDATE okko SET firstname = ?, lastname = ?, email = ?, address1 = ?, address2 = ?, old_school = ?, gender = ?, numphone = ?, faculty = ?, branch = ?, reason_for_enter = ? WHERE email = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("ssssssssssss", $firstname, $lastname, $email, $address1, $address2, $old_school, $gender, $numphone, $faculty, $branch, $reason_for_enter, $currrrrEmail);

                    if ($stmt->execute()) {
                        echo "<script>
                            document.addEventListener('DOMContentLoaded', function() {
                                ShowToT(RegSuccessMsg);
                            });
                            </script>";
                        // updata session with email new email
                        $_SESSION["user"] = $email;
                    } else {
                        echo "There was an error updating information: " . $stmt->error;
                    }
                }
            }
        }

        $userEmail = $_SESSION["user"];

        $sql = "SELECT firstname, lastname, email, address1, address2, old_school, gender, numphone, faculty, branch, reason_for_enter, date_fortime FROM okko WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $userEmail);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $firstname = $row["firstname"];
            $lastname = $row["lastname"];
            $email = $row["email"];
            $address1 = $row["address1"];
            $address2 = $row["address2"];
            $old_school = $row["old_school"];
            $gender = $row["gender"];
            $numphone = $row["numphone"];
            $faculty = $row["faculty"];
            $branch = $row["branch"];
            $reason_for_enter = $row["reason_for_enter"];
            //$profile_image = $row["profile_image"];
            $date_fortime = $row["date_fortime"];
        } else {
            echo "No user found";
            echo "<script>
                            document.addEventListener('DOMContentLoaded', function() {
                                ShowToT(AllError);
                            });
                            </script>";
        }

        // Extract user information from database using email  
        $userEmail = $_SESSION['user'];
        $query = "SELECT id, profile_image FROM okko WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $userEmail);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $profileImagePath = $row['profile_image'] ? $row['profile_image'] . '?t=' . time() : 'Image/Deqqq.png';
        

        if ($row) {
            $_SESSION['user_id'] = $row['id'];
            $userId = $_SESSION['user_id'];
            $profileImagePath = $row['profile_image'] ? $row['profile_image'] : 'Image/Deqqq.png';
        } else {
            echo "User not found!";
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['savechanges'])) {
            // Check if the selected file already exists.
            if (isset($_FILES['fileToUpload']) && $_FILES['fileToUpload']['error'] === UPLOAD_ERR_OK) {
                $fileName = basename($_FILES['fileToUpload']['name']);
                $targetFilePath = 'uploads/' . $fileName;

                if (move_uploaded_file($_FILES['fileToUpload']['tmp_name'], $targetFilePath)) {
                    $uploadedFilePath = $targetFilePath;

                    // Update file path in database
                    $sql = "UPDATE okko SET profile_image = ? WHERE id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("si", $uploadedFilePath, $userId);
                    $stmt->execute();
                } else {
                    echo "There was an error uploading the file.";
                }
            }
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_image'])) {
            $userId = $_SESSION['user_id'];
            $defaultImagePath = 'Image/Deqqq.png';
        
            // Update the profile picture in the database to the default picture.
            $sql = "UPDATE okko SET profile_image = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $defaultImagePath, $userId);
        
            if ($stmt->execute()) {
                // Delete the original profile picture file from the server.
                if (file_exists($profileImagePath) && $profileImagePath !== $defaultImagePath) {
                    unlink($profileImagePath);
                }
                $profileImagePath = $defaultImagePath; // Set up a new route
                echo "<script>
                        document.addEventListener('DOMContentLoaded', function() {
                            ShowToT(RegSuccessMsg);
                        });
                      </script>";
            } else {
                echo "<script>
                        document.addEventListener('DOMContentLoaded', function() {
                            ShowToT(AllError);
                        });
                      </script>";
            }
        }
        
        ?>

        <?php
        require_once "database2.php";
        
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["save_password"])) {
            $current_password = $_POST["current_password"];
            $new_password = $_POST["new_password"];
            $re_new_password = $_POST["re_new_password"];
            
            $email = $_SESSION["user"];
            
            // Fetch the current user's data
            $sql = "SELECT * FROM okko WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            
            if (password_verify($current_password, $user["password"])) {
                if ($new_password === $re_new_password) {
                    if (strlen($new_password) >= 4) {
                        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                        
                        $update_sql = "UPDATE okko SET password = ? WHERE email = ?";
                        $update_stmt = $conn->prepare($update_sql);
                        $update_stmt->bind_param("ss", $hashed_password, $email);
                        
                        if ($update_stmt->execute()) {
                            echo "<script>
                        document.addEventListener('DOMContentLoaded', function() {
                            ShowToT(PassUpdate);
                        });
                      </script>";
                        } else {
                            echo "<script>
                        document.addEventListener('DOMContentLoaded', function() {
                            ShowToT(AllError);
                        });
                      </script>";
                        }
                    } else {
                        echo "<script>
                        document.addEventListener('DOMContentLoaded', function() {
                            ShowToT(Password44Msg);
                        });
                      </script>";
                    }
                } else {
                    echo "<script>
                        document.addEventListener('DOMContentLoaded', function() {
                            ShowToT(PasswordMsg);
                        });
                      </script>";
                }
            } else {
                echo "<script>
                        document.addEventListener('DOMContentLoaded', function() {
                            ShowToT(CurrentPassword);
                        });
                      </script>";
            }
        }
        ?>

        <!-------------Form--------->

        <form class="JustFomr" id="login" method="POST" action="" enctype="multipart/form-data">
            <div class="form-box22">
                <nav class="aavv">
                    <a class="butting" onclick="showSection('overview')">Overview</a>
                    <a class="butting" onclick="showSection('edit-profile')">Edit Profile</a>
                    <a class="butting" onclick="showSection('change-password')">Change Password</a>
                </nav>
                <form id="profileForm">

                    <div id="overview" class="section">
                        <div class="overview11">
                            <div class="profile-image22">
                                <img id="profileImg22" class="profileImg22 over11" src="<?php echo $profileImagePath; ?>" alt="Profile Image">
                            </div>
                            <h2 class="hh22">Reason For You Want To Join Our University</h2>
                            <p class="hh44">
                                <?php echo isset($reason_for_enter) ? $reason_for_enter : ''; ?>
                            </p>

                            <h2 class="hh22">Profile Details</h2>
                            <div class="profile-item1">
                                <div class="somelabel1">Full Name</div>
                                <div class="value12"><?php echo isset($firstname) && isset($lastname) ? $firstname . '&nbsp;&nbsp;&nbsp;&nbsp;' . $lastname : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">Email</div>
                                <div class="value12"><?php echo isset($email) ? $email : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">Address 1</div>
                                <div class="value12"><?php echo isset($address1) ? $address1 : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">Address 2</div>
                                <div class="value12"><?php echo isset($address2) ? $address2 : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">Graduated From School?</div>
                                <div class="value12"><?php echo isset($old_school) ? $old_school : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">Gender</div>
                                <div class="value12"><?php echo isset($gender) ? $gender : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">Number Phone For Contact</div>
                                <div class="value12"><?php echo isset($numphone) ? $numphone : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">Faculty</div>
                                <div class="value12"><?php echo isset($faculty) ? $faculty : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">Branch</div>
                                <div class="value12"><?php echo isset($branch) ? $branch : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">Time Your Register</div>
                                <div class="value12"><?php echo isset($date_fortime) ? $date_fortime : ''; ?></div>
                            </div>
                        </div>
                    </div>

                    <div id="edit-profile" class="section" style="display:none;">
                        <div class="form-group22">
                            <label class="dalabel">Profile Image</label>
                            <div class="profile-image22">
                                <input type="file" id="fileInput22" name="fileToUpload" style="display: none;">
                                <img id="profileImg22" class="profileImg22" src="<?php echo $profileImagePath; ?>" alt="Profile Image">
                                <div>
                                    <button type="button" id="uploadBtn22" class="button22 loadd">Upload</button>
                                    <button type="submit" name="delete_image" id="deleteBtn22" class="button22 loadd">Delete</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group22">
                            <div class="two-forms22">
                                <div class="someob-wrapper">
                                    <label for="firstname" class="dalabel ffll">Firstname</label>
                                    <!--<input type="text" id="fullName" name="fullName" value="Kevin Anderson" required>
                                    <input type="text" id="firstname" name="firstname" class="justinput" value="<?php //echo isset($firstname) ? $firstname : ''; ?>" readonly>-->
                                    <input type="text" id="firstname" name="firstname" class="justinput someob" value="<?php echo isset($firstname) ? $firstname : ''; ?>">   
                                </div>
                                <div class="someob-wrapper">
                                    <label for="lastname" class="dalabel ffll">Lastname</label>
                                    <input type="text" id="lastname" name="lastname" class="justinput someob" value="<?php echo isset($lastname) ? $lastname : ''; ?>">
                                </div>
                            </div>
                        </div>
                        <div class="form-group22">
                            <label for="email" class="dalabel">Email</label>
                            <input type="email" id="email" name="email" class="justinput someob" value="<?php echo isset($email) ? $email : ''; ?>" required>
                        </div>
                        <div class="form-group22">
                            <label for="address1" class="dalabel">Address 1</label>
                            <input type="text" id="address1" name="address1" class="justinput someob" value="<?php echo isset($address1) ? $address1 : ''; ?>">
                        </div>
                        <div class="form-group22">
                            <label for="address2" class="dalabel">Address 2</label>
                            <input type="text" id="address2" name="address2" class="justinput someob" value="<?php echo isset($address2) ? $address2 : ''; ?>">
                        </div>
                        <div class="form-group22">
                            <label for="old_school" class="dalabel">Graduated From School?</label>
                            <input type="text" id="old_school" name="old_school" class="justinput someob" value="<?php echo isset($old_school) ? $old_school : ''; ?>">
                        </div>
                        <div class="form-group22">
                            <label for="gender" class="dalabel">Gender</label>
                            <input type="text" id="gender" name="gender" class="justinput someob" value="<?php echo isset($gender) ? $gender : ''; ?>">
                        </div>
                        <div class="form-group22">
                            <label for="numphone" class="dalabel">Number Phone For Contact</label>
                            <input type="tel" id="pnumphonehone" name="numphone" class="justinput someob" value="<?php echo isset($numphone) ? $numphone : ''; ?>">
                        </div>
                        <div class="form-group22">
                            <div class="two-forms22">
                                <div class="someob-wrapper">
                                    <label for="faculty" class="dalabel choose">Faculty</label>
                                    <select type="text" id="faculty" name="faculty" class="justinput someob choose">
                                        <option value="">Select an option</option>
                                        <option value="Faculty of Education" <?php if($faculty == 'Faculty of Education') echo 'selected'; ?>>Faculty of Education</option>
                                        <option value="Faculty of Science and Technology" <?php if($faculty == 'Faculty of Science and Technology') echo 'selected'; ?>>Faculty of Science and Technology</option>
                                        <option value="Faculty of Management Science" <?php if($faculty == 'Faculty of Management Science') echo 'selected'; ?>>Faculty of Management Science</option>
                                    </select>
                                </div>
                                <div class="someob-wrapper">
                                    <label for="branch" class="dalabel choose">Branch</label>
                                    <select type="text" id="branch" name="branch" class="justinput someob choose" disabled>

                                    <?php if($faculty == 'Faculty of Education'): ?>
                                        <option value="Physical Education" <?php if($branch == 'Physical Education') echo 'selected'; ?>>- Physical Education</option>
                                        <option value="Thai language" <?php if($branch == 'Thai language') echo 'selected'; ?>>- Thai language</option>
                                        <option value="English" <?php if($branch == 'English') echo 'selected'; ?>>- English</option>
                                    <?php elseif($faculty == 'Faculty of Science and Technology'): ?>
                                        <option value="select4" <?php if($branch == 'select4') echo 'selected'; ?>>- Public health</option>
                                        <option value="select5" <?php if($branch == 'select5') echo 'selected'; ?>>- Information Technology</option>
                                        <option value="select6" <?php if($branch == 'select6') echo 'selected'; ?>>- Sports Science</option>
                                    <?php elseif($faculty == 'Faculty of Management Science'): ?>
                                        <option value="select7" <?php if($branch == 'select7') echo 'selected'; ?>>- Accounting</option>
                                        <option value="select8" <?php if($branch == 'select8') echo 'selected'; ?>>- Logistics</option>
                                        <option value="select9" <?php if($branch == 'select9') echo 'selected'; ?>>- Marketing</option>
                                    <?php endif; ?>

                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group22">
                            <label for="reason_for_enter" class="dalabel">Reason For You Want To Join Our University</label>
                            <textarea id="reason_for_enter" name="reason_for_enter" rows="3" class="justarea"><?php echo isset($reason_for_enter) ? $reason_for_enter : ''; ?></textarea>
                        </div>
                        <div class="form-group22">
                            <label for="date_fortime" class="dalabel">Time Your Register</label>
                            <input type="text" id="date_fortime" name="date_fortime" class="justinput" value="<?php echo isset($date_fortime) ? $date_fortime : ''; ?>" readonly>
                        </div>
                    <!--
                        <div class="form-group22">
                            <div class="someob-wrapper2">
                                <label class="dalabel choose">Just Choose</label>
                                <div>
                                    <input type="radio" id="option1" name="choose" value="option1">
                                    <label for="option1">Option 1</label>
                                </div>
                                <div>
                                    <input type="radio" id="option2" name="choose" value="option2">
                                    <label for="option2">Option 2</label>
                                </div>
                                <div>
                                    <input type="radio" id="option3" name="choose" value="option3">
                                    <label for="option3">Option 3</label>
                                </div>
                            </div>
                        </div>
                    -->
                        <button type="submit" class="button22" name="savechanges">Save Changes</button>
                    </div>
                    
                    <div id="change-password" class="section" style="display:none;">
                        <div class="form-group22">
                            <label for="current_password" class="dalabel justinput someob">Current Password</label>
                            <input type="password" id="current_password" name="current_password" class="justinput">
                            <i class="bx bx-hide hide-icontt" id="hide" onclick="dapass()"></i>
                        </div>
                        <div class="form-group22">
                            <label for="new_password" class="dalabel justinput someob">New Password</label>
                            <input type="password" id="new_password" name="new_password" class="justinput">
                            <i class="bx bx-hide hide-icontt" id="hide2" onclick="dapass2()"></i>
                        </div>
                        <div class="form-group22">
                            <label for="re_new_password" class="dalabel justinput someob">Re-enter New Password</label>
                            <input type="password" id="re_new_password" name="re_new_password" class="justinput">
                            <i class="bx bx-hide hide-icontt" id="hide3" onclick="dapass3()"></i>
                        </div>
                        <button type="submit" class="button22" name="save_password">Save Changes</button>
                    </div>
                        
                </form>
            </div>
            <!--<div>
                <div class="top">
                    
                    <header>Form</header>
                </div>

                <div class="input-box">
                    <input type="text" class="input-field" name="firstname" placeholder="firstname" value="<?php //echo isset($firstname) ? $firstname : ''; ?>">
                    <i class="bx bx-user"></i>

                </div>
                <div class="input-box">
                    <input type="text" class="input-field" name="lastname" placeholder="lastname" value="<?php //echo isset($lastname) ? $lastname : ''; ?>">
                    <i class="bx bx-user"></i>
                    
                </div>
                <div class="input-box">
                    <input type="email" class="input-field pass1" id="email" name="email" placeholder="Email" value="<?php //echo isset($email) ? $email : ''; ?>">
                    <i class="bx bx-lock-alt"></i>

                </div>
                <div class="input-box">
                    <input type="submit" class="submit" name="save" value="Save">
                </div>

            </div>-->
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
        var passFF = document.getElementById("current_password");
        var iihh = document.getElementById("hide");
        if(hh == 1) {
            passFF.type = "password";
            iihh.className = "bx bx-hide hide-icontt";
            hh = 0;
    }
        else {
            passFF.type = "text";
            iihh.className = "bx bx-show hide-icontt";
            hh = 1;
        }
    }

    var hh2;
    function dapass2() {
        var passFF2 = document.getElementById("new_password");
        var iihh2 = document.getElementById("hide2");
        if(hh2 == 1) {
            passFF2.type = "password";
            iihh2.className = "bx bx-hide hide-icontt";
            hh2 = 0;
    }
        else {
            passFF2.type = "text";
            iihh2.className = "bx bx-show hide-icontt";
            hh2 = 1;
        }
    }

    var hh3;
    function dapass3() {
        var passFF3 = document.getElementById("re_new_password");
        var iihh3 = document.getElementById("hide3");
        if(hh3 == 1) {
            passFF3.type = "password";
            iihh3.className = "bx bx-hide hide-icontt";
            hh3 = 0;
    }
        else {
            passFF3.type = "text";
            iihh3.className = "bx bx-show hide-icontt";
            hh3 = 1;
        }
    }
</script>

<script>
    let TottBox = document.getElementById("TottBox");
    // all msg fpr PC
    let RegSuccessMsg = "<i class='fa-regular fa-circle-check'></i> <div class='message'><span class='textt title'>Successfully!</span><span class='textt subtitle'>We have updated your information</span></div><i class='fa-solid fa-x closee'></i>";
    let AllError = "<i class='fa-regular fa-circle-xmark'></i> <div class='message'><span class='textt title'>Critical Error!</span><span class='textt subtitle'>Something went wrong!</span></div><i class='fa-solid fa-x closee'></i>";
    let CurrentPassword = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>Warning!</span><span class='textt subtitle'>Current password is incorrect!</span></div><i class='fa-solid fa-x closee'></i>";
    let PassUpdate = "<i class='fa-regular fa-circle-check'></i> <div class='message'><span class='textt title'>Successfully!</span><span class='textt subtitle'>Password updated successfully!</span></div><i class='fa-solid fa-x closee'></i>";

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
        if(msg.includes("Critical Error!")){
            tottss.classList.add("criticalerror");
        }
        if(msg.includes("Current password is incorrect!")){
            tottss.classList.add("currentpassword");
        }
        if(msg.includes("Password updated successfully")){
            tottss.classList.add("passupdate");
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

<script>
    /*
    let lastScrollTop = 0;
    const nav = document.querySelector(".nav");
    const navHeight = nav.offsetHeight;

    window.addEventListener("scroll", () => {
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > lastScrollTop && scrollTop > navHeight) {
            // Scrolling down & past the navbar
            nav.classList.add("nav-hidden");
        } else {
            // Scrolling up
            nav.classList.remove("nav-hidden");
        }
        
        lastScrollTop = scrollTop;
    });
</script>

<script>
    /*
    const SCROLL_THRESHOLD = 50; // Number of pixels to scroll before hiding/showing the navigation bar

    window.addEventListener("scroll", () => {
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (Math.abs(scrollTop - lastScrollTop) < SCROLL_THRESHOLD) return;
        
        if (scrollTop > lastScrollTop && scrollTop > navHeight) {
            nav.classList.add("nav-hidden");
        } else {
            nav.classList.remove("nav-hidden");
        }
        
        lastScrollTop = scrollTop;
    });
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

<script>
    document.addEventListener("DOMContentLoaded", function() {
    // go Edit Profile and add active22
    showSection("edit-profile");
    });

    function showSection(sectionId) {
        // hide section
        document.querySelectorAll(".section").forEach(section => {
            section.style.display = "none";
        });

        // show section if you want (:
        document.getElementById(sectionId).style.display = "block";

        // del active22 all butting
        document.querySelectorAll(".butting").forEach(link => {
            link.classList.remove("active22");
        });

        // add active22 for what da butting
        document.querySelector('.butting[onclick="showSection(\'' + sectionId + '\')"]').classList.add('active22');
    }

</script>


<script>
    // some not iuse bause
    document.addEventListener("Swd", function() {
        ver funas = document.getElementById("funas");
        if(funas == true) {
            branch = documentElement.gc_maxlifetime?;
        }
    })
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var faculty = document.getElementById("faculty");
        var branch = document.getElementById("branch");

        if(faculty.value !== "") {
            branch.disabled = false;
        }
    });

    document.getElementById("faculty").addEventListener("change", function() {
    var branch = document.getElementById("branch");
    branch.innerHTML = ''; // Clear current options
    branch.disabled = false; // Unlock the second select

        if (this.value === "Faculty of Education") {
            branch.innerHTML = `
                <option value="Physical Education" <?php if($branch == 'Physical Education') echo 'selected'; ?>>- Physical Education</option>
                <option value="Thai language" <?php if($branch == 'Thai language') echo 'selected'; ?>>- Thai language</option>
                <option value="English" <?php if($branch == 'English') echo 'selected'; ?>>- English</option>
            `;
        } else if (this.value === "Faculty of Science and Technology") {
            branch.innerHTML = `
                <option value="Public health" <?php if($branch == 'Public health') echo 'selected'; ?>>- Public health</option>
                <option value="Information Technology" <?php if($branch == 'Information Technology') echo 'selected'; ?>>- Information Technology</option>
                <option value="Sports Science" <?php if($branch == 'Sports Science') echo 'selected'; ?>>- Sports Science</option>
            `;
        } else if (this.value === "Faculty of Management Science") {
            branch.innerHTML = `
                <option value="Accounting" <?php if($branch == 'Accounting') echo 'selected'; ?>>- Accounting</option>
                <option value="Logistics" <?php if($branch == 'Logistics') echo 'selected'; ?>>- Logistics</option>
                <option value="Marketing" <?php if($branch == 'Marketing') echo 'selected'; ?>>- Marketing</option>
            `;
        } else {
            branch.disabled = true; // If first option is not selected, the second option will be locked
        }
    });


</script>

<script>
    // When clicking the Upload button, click on input[type="file"]
    document.getElementById("uploadBtn22").addEventListener("click", function() {
        document.getElementById("fileInput22").click();
    });

    // When selecting a file Display the selected image in img.
    document.getElementById("fileInput22").addEventListener("change", function() {
        let file = this.files[0];
        if (file) {
            document.getElementById("profileImg22").src = URL.createObjectURL(file);
        }
    });
</script>

</body>
</html>