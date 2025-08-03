<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="ForSome.css">
</head>
<body>
    <div class="container">
        <nav>
            <a href="#">Overview</a>
            <a href="#" class="active">Edit Profile</a>
            <a href="#">Settings</a>
            <a href="#">Change Password</a>
        </nav>
        <form id="profileForm">
            <div class="form-group">
                <label>Profile Image</label>
                <div class="profile-image">
                    <img id="profileImg" src="image/Tor444.png" alt="Profile Image">
                    <div>
                        <button type="button" id="uploadBtn">Upload</button>
                        <button type="button" id="deleteBtn">Delete</button>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label for="fullName">Full Name</label>
                <!--<input type="text" id="fullName" name="fullName" value="Kevin Anderson" required>-->
                <input type="text" id="fullName" name="fullName" value="Kevin Anderson" readonly>
            </div>
            <div class="form-group">
                <label for="about">About</label>
                <textarea id="about" name="about" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="company">Company</label>
                <input type="text" id="company" name="company">
            </div>
            <div class="form-group">
                <label for="job">Job</label>
                <input type="text" id="job" name="job" >
            </div>
            <div class="form-group">
                <label for="country">Country</label>
                <input type="text" id="country" name="country">
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address">
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <button type="submit">Save Changes</button>
        </form>
    </div>
    <script src="ddd222.js"></script>
</body>
</html>