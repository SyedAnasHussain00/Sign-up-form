<?php include("./db.php");
session_start();

if(!isset($_SESSION['user']['id'])){
    header("location: login.php");
    exit();
}

if(isset($_POST['change'])){
    $user_id = $_SESSION['user']['id'];
    $password = $_POST['password'];
    $new_password = $_POST['new_password'];

    $query = "SELECT * FROM users WHERE id='$user_id'";
    $result = mysqli_query($conn, $query);
    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){

            $hashedPasssword = password_hash($new_password, PASSWORD_DEFAULT);
            $query = "UPDATE users SET password='$hashedPasssword' WHERE id=$user_id";

            $result = mysqli_query($conn, $query);

            if($result){
            ?> <script>alert("Password Successfully Changed")</script><?php
                header("location: userDisplay.php");
                exit();
            }
        }else {
            ?> <script>alert("Wrong Password")</script><?php
        }
    }else {
        ?> <script>alert("User not found")</script> <?php 
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UserHub Change Password</title>
    <link rel="stylesheet" href="./style.css">
    <link rel="icon" type="image/png" href="./Images/Gemini_Generated_Image_tetxritetxritetx.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <form class="container pt-5" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" id="regForm">
        <h1 id="sign-up-h1">Change Password</h1>

        <div class="row mb-3">
            <label for="inputPassword3" class="col-sm-2 col-form-label">Current Password</label>
            <div class="col-sm-10">
                <input type="password" class="form-control" id="inputPassword3" name="password">
            </div>
        </div>

        <div class="row mb-3">
            <label for="inputPassword3" class="col-sm-2 col-form-label">Current Password</label>
            <div class="col-sm-10">
                <input type="password" class="form-control" id="inputPassword3" name="new_password">
            </div>
        </div>

        <button type="submit" name="change" class="btn" id="sign-up-btn">Change Password</button>
    </form>
</body>

</html>