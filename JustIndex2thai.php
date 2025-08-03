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
                <a href="JustIndex2eng.php">
                    <img src="image/american-flag11.png" class="imforch ww22" width="25" height="25" style="position: relative; top: 7px; right: 270px; cursor: pointer;">
                </a>
                <li><a href="JustIndex2thai.php" class="link active">โปรไฟล์</a></li>
                <li><a href="ContactMe1thai.php" class="link">ติดต่อฉัน</a></li>
                <li><a href="Services1thai.php" class="link">บริการ</a></li>
                <li><a href="TestHome2thai.php" class="link">หน้าทะเบียน</a></li>
            </ul>
        </div>
        <div class="nav-button">
        <?php
            if (isset($_GET["logout11"]) && $_GET["logout11"] == "true") {
                logout22();
            }
            ?>

            <button class="btn bv12" id="registerBtn">Sign Up</button>
            <button class="btn white-btn" name="logout11" id="loginBtn" onclick="window.location.href='?logout11=true'">ออกจากระบบ</button> 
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
                    <a class="butting" onclick="showSection('overview')">ภาพรวม</a>
                    <a class="butting" onclick="showSection('edit-profile')">แก้ไขโปรไฟล์</a>
                    <a class="butting" onclick="showSection('change-password')">เปลี่ยนรหัสผ่าน</a>
                </nav>
                <form id="profileForm">

                    <div id="overview" class="section">
                        <div class="overview11">
                            <div class="profile-image22">
                                <img id="profileImg22" class="profileImg22 over11" src="<?php echo $profileImagePath; ?>" alt="Profile Image">
                            </div>
                            <h2 class="hh22">เหตุผลที่คุณต้องการเข้าร่วมมหาวิทยาลัยของเรา</h2>
                            <p class="hh44">
                                <?php echo isset($reason_for_enter) ? $reason_for_enter : ''; ?>
                            </p>

                            <h2 class="hh22">รายละเอียดโปรไฟล์</h2>
                            <div class="profile-item1">
                                <div class="somelabel1">ชื่อ-นามสกุล</div>
                                <div class="value12"><?php echo isset($firstname) && isset($lastname) ? $firstname . '&nbsp;&nbsp;&nbsp;&nbsp;' . $lastname : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">อีเมล</div>
                                <div class="value12"><?php echo isset($email) ? $email : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">ที่อยู่ 1</div>
                                <div class="value12"><?php echo isset($address1) ? $address1 : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">ที่อยู่ 2</div>
                                <div class="value12"><?php echo isset($address2) ? $address2 : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">สำเร็จการศึกษาจากโรงเรียน?</div>
                                <div class="value12"><?php echo isset($old_school) ? $old_school : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">เพศ</div>
                                <div class="value12"><?php echo isset($gender) ? $gender : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">เบอร์โทรศัพท์สำหรับติดต่อ</div>
                                <div class="value12"><?php echo isset($numphone) ? $numphone : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">คณะ</div>
                                <div class="value12"><?php echo isset($faculty) ? $faculty : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">สาขา</div>
                                <div class="value12"><?php echo isset($branch) ? $branch : ''; ?></div>
                            </div>
                            <div class="profile-item1">
                                <div class="somelabel1">วัน-เวลาที่คุณลงทะเบียน</div>
                                <div class="value12"><?php echo isset($date_fortime) ? $date_fortime : ''; ?></div>
                            </div>
                        </div>
                    </div>

                    <div id="edit-profile" class="section" style="display:none;">
                        <div class="form-group22">
                            <label class="dalabel">รูปโปรไฟล์</label>
                            <div class="profile-image22">
                                <input type="file" id="fileInput22" name="fileToUpload" style="display: none;">
                                <img id="profileImg22" class="profileImg22" src="<?php echo $profileImagePath; ?>" alt="Profile Image">
                                <div>
                                    <button type="button" id="uploadBtn22" class="button22 loadd">อัปโหลดภาพ</button>
                                    <button type="submit" name="delete_image" id="deleteBtn22" class="button22 loadd">ลบภาพ</button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group22">
                            <div class="two-forms22">
                                <div class="someob-wrapper">
                                    <label for="firstname" class="dalabel ffll">ชื่อ</label>
                                    <!--<input type="text" id="fullName" name="fullName" value="Kevin Anderson" required>
                                    <input type="text" id="firstname" name="firstname" class="justinput" value="<?php //echo isset($firstname) ? $firstname : ''; ?>" readonly>-->
                                    <input type="text" id="firstname" name="firstname" class="justinput someob" value="<?php echo isset($firstname) ? $firstname : ''; ?>">   
                                </div>
                                <div class="someob-wrapper">
                                    <label for="lastname" class="dalabel ffll">นามสกุล</label>
                                    <input type="text" id="lastname" name="lastname" class="justinput someob" value="<?php echo isset($lastname) ? $lastname : ''; ?>">
                                </div>
                            </div>
                        </div>
                        <div class="form-group22">
                            <label for="email" class="dalabel">อีเมล</label>
                            <input type="email" id="email" name="email" class="justinput someob" value="<?php echo isset($email) ? $email : ''; ?>" required>
                        </div>
                        <div class="form-group22">
                            <label for="address1" class="dalabel">ที่อยู่ 1</label>
                            <input type="text" id="address1" name="address1" class="justinput someob" value="<?php echo isset($address1) ? $address1 : ''; ?>">
                        </div>
                        <div class="form-group22">
                            <label for="address2" class="dalabel">ที่อยู่ 1</label>
                            <input type="text" id="address2" name="address2" class="justinput someob" value="<?php echo isset($address2) ? $address2 : ''; ?>">
                        </div>
                        <div class="form-group22">
                            <label for="old_school" class="dalabel">สำเร็จการศึกษาจากโรงเรียน?</label>
                            <input type="text" id="old_school" name="old_school" class="justinput someob" value="<?php echo isset($old_school) ? $old_school : ''; ?>">
                        </div>
                        <div class="form-group22">
                            <label for="gender" class="dalabel">เพศ</label>
                            <input type="text" id="gender" name="gender" class="justinput someob" value="<?php echo isset($gender) ? $gender : ''; ?>">
                        </div>
                        <div class="form-group22">
                            <label for="numphone" class="dalabel">เบอร์โทรศัพท์สำหรับติดต่อ</label>
                            <input type="tel" id="pnumphonehone" name="numphone" class="justinput someob" value="<?php echo isset($numphone) ? $numphone : ''; ?>">
                        </div>
                        <div class="form-group22">
                            <div class="two-forms22">
                                <div class="someob-wrapper">
                                    <label for="faculty" class="dalabel choose">คณะ</label>
                                    <select type="text" id="faculty" name="faculty" class="justinput someob choose">
                                        <option value="">Select an option</option>
                                        <option value="คณะครุศาสตร์" <?php if($faculty == 'คณะครุศาสตร์') echo 'selected'; ?>>คณะครุศาสตร์</option>
                                        <option value="คณะวิทยาศาสตร์และเทคโนโลยี" <?php if($faculty == 'คณะวิทยาศาสตร์และเทคโนโลยี') echo 'selected'; ?>>คณะวิทยาศาสตร์และเทคโนโลยี</option>
                                        <option value="คณะวิทยาการจัดการ" <?php if($faculty == 'option3') echo 'selected'; ?>>คณะวิทยาการจัดการ</option>
                                    </select>
                                </div>
                                <div class="someob-wrapper">
                                    <label for="branch" class="dalabel choose">สาขา</label>
                                    <select type="text" id="branch" name="branch" class="justinput someob choose" disabled>

                                    <?php if($faculty == 'คณะครุศาสตร์'): ?>
                                        <option value="พลศึกษา" <?php if($branch == 'พลศึกษา') echo 'selected'; ?>>- พลศึกษา</option>
                                        <option value="ภาษาไทย" <?php if($branch == 'ภาษาไทย') echo 'selected'; ?>>- ภาษาไทย</option>
                                        <option value="ภาษาอังกฤษ" <?php if($branch == 'ภาษาอังกฤษ') echo 'selected'; ?>>- ภาษาอังกฤษ</option>
                                    <?php elseif($faculty == 'คณะวิทยาศาสตร์และเทคโนโลยี'): ?>
                                        <option value="สาธารณสุข" <?php if($branch == 'สาธารณสุข') echo 'selected'; ?>>- สาธารณสุข</option>
                                        <option value="เทคโนโลยีสารสนเทศ" <?php if($branch == 'เทคโนโลยีสารสนเทศ') echo 'selected'; ?>>- เทคโนโลยีสารสนเทศ</option>
                                        <option value="วิทยาศาสตร์การกีฬา" <?php if($branch == 'วิทยาศาสตร์การกีฬา') echo 'selected'; ?>>- วิทยาศาสตร์การกีฬา</option>
                                    <?php elseif($faculty == 'คณะวิทยาการจัดการ'): ?>
                                        <option value="การบัญชี" <?php if($branch == 'การบัญชี') echo 'selected'; ?>>- การบัญชี</option>
                                        <option value="โลจิสติกส์" <?php if($branch == 'โลจิสติกส์') echo 'selected'; ?>>- โลจิสติกส์</option>
                                        <option value="การตลาด" <?php if($branch == 'การตลาด') echo 'selected'; ?>>- การตลาด</option>
                                    <?php endif; ?>

                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group22">
                            <label for="reason_for_enter" class="dalabel">เหตุผลที่คุณต้องการเข้าร่วมมหาวิทยาลัยของเรา</label>
                            <textarea id="reason_for_enter" name="reason_for_enter" rows="3" class="justarea"><?php echo isset($reason_for_enter) ? $reason_for_enter : ''; ?></textarea>
                        </div>
                        <div class="form-group22">
                            <label for="date_fortime" class="dalabel">วัน-เวลาที่คุณลงทะเบียน</label>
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
                        <button type="submit" class="button22" name="savechanges">บันทึกการเปลี่ยนแปลง</button>
                    </div>
                    
                    <div id="change-password" class="section" style="display:none;">
                        <div class="form-group22">
                            <label for="current_password" class="dalabel justinput someob">รหัสผ่านปัจจุบัน</label>
                            <input type="password" id="current_password" name="current_password" class="justinput">
                            <i class="bx bx-hide hide-icontt" id="hide" onclick="dapass()"></i>
                        </div>
                        <div class="form-group22">
                            <label for="new_password" class="dalabel justinput someob">รหัสผ่านใหม่</label>
                            <input type="password" id="new_password" name="new_password" class="justinput">
                            <i class="bx bx-hide hide-icontt" id="hide2" onclick="dapass2()"></i>
                        </div>
                        <div class="form-group22">
                            <label for="re_new_password" class="dalabel justinput someob">ใส่รหัสผ่านใหม่อีกครั้ง</label>
                            <input type="password" id="re_new_password" name="re_new_password" class="justinput">
                            <i class="bx bx-hide hide-icontt" id="hide3" onclick="dapass3()"></i>
                        </div>
                        <button type="submit" class="button22" name="save_password">บันทึกการเปลี่ยนแปลง</button>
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
    let RegSuccessMsg = "<i class='fa-regular fa-circle-check'></i> <div class='message'><span class='textt title'>สำเร็จ!</span><span class='textt subtitle'>เราได้อัปเดตข้อมูลของคุณแล้ว</span></div><i class='fa-solid fa-x closee'></i>";
    let AllError = "<i class='fa-regular fa-circle-xmark'></i> <div class='message'><span class='textt title'>เกิดข้อผิดพลาดร้ายแรง!</span><span class='textt subtitle'>เกินข้อผิดพลาดบ้างอย่าง!</span></div><i class='fa-solid fa-x closee'></i>";
    let CurrentPassword = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>คำเตือน!</span><span class='textt subtitle'>รหัสผ่านปัจจุบันไม่ถูกต้อง!</span></div><i class='fa-solid fa-x closee'></i>";
    let PassUpdate = "<i class='fa-regular fa-circle-check'></i> <div class='message'><span class='textt title'>สำเร็จ!</span><span class='textt subtitle'>อัปเดตรหัสผ่านสำเร็จแล้ว!</span></div><i class='fa-solid fa-x closee'></i>";

    // da regiserr msg
    let AllReqMsg = "<i class='fa-regular fa-circle-xmark'></i> <div class='message'><span class='textt title'>คุณใส่ข้อมูลไม่ครบ!</span><span class='textt subtitle'>คุณต้องป้อนข้อมูลทั้งหมดก่อน!</span></div><i class='fa-solid fa-x closee'></i>";
    let YourNameMsg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title nnn'>คำเตือน!</span><span class='textt subtitle nnn'>กรุณากรอกชื่อและนามสกุลของคุณ</span></div><i class='fa-solid fa-x closee'></i>";
    let EmailValMsg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>คำเตือน!</span><span class='textt subtitle'>อีเมล์ต้องมี @ สำหรับการกรองข้อมูล</span></div><i class='fa-solid fa-x closee'></i>";
    let EnterPasswordMsg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>คำเตือน!</span><span class='textt subtitle'>กรุณากรอกรหัสผ่านของคุณ</span></div><i class='fa-solid fa-x closee'></i>";
    let Password44Msg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>คำเตือน!</span><span class='textt subtitle'>รหัสผ่านต้องมีความยาวอย่างน้อย 4 ตัวอักษร</span></div><i class='fa-solid fa-x closee'></i>";
    let EmailExiMsg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>คำเตือน!</span><span class='textt subtitle'>ที่อยู่อีเมลนี้มีอยู่แล้ว</span></div><i class='fa-solid fa-x closee'></i>";
    
    // da login msg
    let EmailMsg = "<i class='fa-regular fa-circle-xmark'></i> <div class='message'><span class='textt title'>Something went wrong!</span><span class='textt subtitle'>อีเมลไม่ตรงกัน!</span></div><i class='fa-solid fa-x closee'></i>";
    let PasswordMsg = "<i class='fa-regular fa-circle-xmark'></i> <div class='message'><span class='textt title'>Something went wrong!</span><span class='textt subtitle'>รหัสผ่านไม่ตรงกัน</span></div><i class='fa-solid fa-x closee'></i>";
    let EmailememMsg = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>คำเตือน!</span><span class='textt subtitle'>กรุณากรอกอีเมล์ของคุณ</span></div><i class='fa-solid fa-x closee'></i>";

    // all msg for mobali
    let mobaAllrq = "<i class='fa-solid fa-exclamation'></i> <div class='message'><span class='textt title'>All fields are required!</span><span class='textt subtitle'>คุณต้องใส่ข้อมูลทั้งหมดก่อนเพื่อเข้าสู่ระบบ!</span></div><i class='fa-solid fa-x closee'></i>";
    let mobaEmorPass = "<i class='fa-regular fa-circle-xmark'></i> <div class='message'><span class='textt title'>Something went wrong!</span><span class='textt subtitle'>อีเมลหรือรหัสผ่านไม่ตรงกัน!</span></div><i class='fa-solid fa-x closee'></i>";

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
        if(msg.includes("คุณต้องป้อนข้อมูลทั้งหมดก่อน")){
            tottss.classList.add("all");
        }
        if(msg.includes("กรุณากรอกชื่อและนามสกุลของคุณ")){
            tottss.classList.add("enteryouname");
        }
        if(msg.includes("The Email need has")){
            tottss.classList.add("emailvalid");
        }
        if(msg.includes("กรุณากรอกรหัสผ่านของคุณ")){
            tottss.classList.add("enterpass");
        }
        if(msg.includes("รหัสผ่านต้องมีความยาวอย่างน้อย 4 ตัวอักษร")){
            tottss.classList.add("password44");
        }
        if(msg.includes("ที่อยู่อีเมลนี้มีอยู่แล้ว")){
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
        if(msg.includes("เกิดข้อผิดพลาดร้ายแรง!")){
            tottss.classList.add("criticalerror");
        }
        if(msg.includes("รหัสผ่านปัจจุบันไม่ถูกต้อง!")){
            tottss.classList.add("currentpassword");
        }
        if(msg.includes("อัปเดตรหัสผ่านสำเร็จแล้ว!")){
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

        if (this.value === "คณะครุศาสตร์") {
            branch.innerHTML = `
                <option value="พลศึกษา" <?php if($branch == 'พลศึกษา') echo 'selected'; ?>>- พลศึกษา</option>
                <option value="ภาษาไทย" <?php if($branch == 'ภาษาไทย') echo 'selected'; ?>>- ภาษาไทย</option>
                <option value="ภาษาอังกฤษ" <?php if($branch == 'ภาษาอังกฤษ') echo 'selected'; ?>>- ภาษาอังกฤษ</option>
            `;
        } else if (this.value === "คณะวิทยาศาสตร์และเทคโนโลยี") {
            branch.innerHTML = `
                <option value="สาธารณสุข" <?php if($branch == 'สาธารณสุข') echo 'selected'; ?>>- สาธารณสุข</option>
                <option value="เทคโนโลยีสารสนเทศ" <?php if($branch == 'เทคโนโลยีสารสนเทศ') echo 'selected'; ?>>- เทคโนโลยีสารสนเทศ</option>
                <option value="วิทยาศาสตร์การกีฬา" <?php if($branch == 'วิทยาศาสตร์การกีฬา') echo 'selected'; ?>>- วิทยาศาสตร์การกีฬา</option>
            `;
        } else if (this.value === "คณะวิทยาการจัดการ") {
            branch.innerHTML = `
                <option value="การบัญชี" <?php if($branch == 'การบัญชี') echo 'selected'; ?>>- การบัญชี</option>
                <option value="โลจิสติกส์" <?php if($branch == 'โลจิสติกส์') echo 'selected'; ?>>- โลจิสติกส์</option>
                <option value="การตลาด" <?php if($branch == 'การตลาด') echo 'selected'; ?>>- การตลาด</option>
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