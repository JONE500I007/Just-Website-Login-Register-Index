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

$userEmail = $_SESSION["user"];

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newFirstname = $_POST["firstname"];
    $newLastname = $_POST["lastname"];
    $newEmail = $_POST["email"];

    // da chah
    if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format. Please enter a valid email.";
    } else {
        $sql = "UPDATE okko SET firstname = ?, lastname = ?, email = ? WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $newFirstname, $newLastname, $newEmail, $_SESSION["user"]);

        if ($stmt->execute()) {
            $_SESSION["user"] = $newEmail;
            header("Location: JustIndex.php");
            die();
        } else {
            $message = "Error updating record: " . $conn->error;
        }

        $stmt->close();
    }
}

// fomr database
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

// nanana bobobo
$stmt->close();
$conn->close();
?>