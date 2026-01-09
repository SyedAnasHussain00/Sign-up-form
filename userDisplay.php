<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="./dashboard.css">
    <link rel="icon" type="image/png" href="./Images/Gemini_Generated_Image_tetxritetxritetx.png">
</head>

<body>
    <div class="db-nav">
        <div class="db-nav-items">
            <img src="./Images/Gemini_Generated_Image_tetxritetxritetx-removebg-preview.png" alt="Logo">
            <h1>User Hub</h1>
        </div>
    </div>
    <div class="layout">
        <div class="sidebar">
            <ul>
                <li class="active">Dashboard</li>
                <li><a href="./update.php" class="password-a">Update Profile</a></li>
                <li><a href="./change.php" class="password-a">Change Password</a></li>
                <li class="logout"><a href="./logout.php">Logout</a></li>
            </ul>
        </div>

        <div class="dashboard">
            <h1>Welcome, <span><?php echo ($_SESSION['user']['username']); ?></span>!</h1>
            <div class="dashboard-items">
                <div class="user-details">
                    <div class="icon">👤</div>
                <h2>Username: <?php echo ($_SESSION['user']['username']); ?></h2>
                <h2>Email: <?php echo ($_SESSION['user']['email']); ?></h2>
                </div>
                <div class="dashboard-btn">
                    <button class="edit-btn"><a class="edit-a" href="./update.php">Edit Profile</a></button>
                    <button class="password-btn"><a class="password-a" href="./change.php">Change Password</a></button>
                </div>
            </div>
        </div>
    </div>



    <!-- <h2>
         Welcome <?php echo ($_SESSION['user']['username']); ?> 
    </h2>

    <a href="logout.php">Logout</a> -->
</body>

</html>