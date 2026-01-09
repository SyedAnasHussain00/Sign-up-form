<?php 
include('./db.php');

if(isset($_POST['signup'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    if($username && $email && $password){
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO users(username, email, password) VALUES ('$username', '$email', '$hashedPassword')";
        if(mysqli_query($conn, $query)){
            header("location: login.php");
            exit();
        }else{
            die("Email Already Exists");
        }
    }else{
        die("All Field required");
    }
  header("location: signup.php");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UserHub</title>
    <link rel="stylesheet" href="./style.css">
    <link rel="icon" type="image/png" href="./Images/Gemini_Generated_Image_tetxritetxritetx.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <form class="container pt-5" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" id="regForm">
        <h1 id="sign-up-h1">UserHub Sign UP</h1>
        <div class="row mb-3 sign-up-inputs">
            <label for="text" class="col-sm-2 col-form-label">Username</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" id="text" name="username">
            </div>
        </div>
        <div class="row mb-3 sign-up-inputs">
            <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
            <div class="col-sm-10">
                <input type="email" class="form-control" id="inputEmail3" name="email">
            </div>
        </div>
        <div class="row mb-3 sign-up-inputs">
            <label for="inputPassword3" class="col-sm-2 col-form-label">Password</label>
            <div class="col-sm-10">
                <input type="password" class="form-control" id="inputPassword3" name="password">
            </div>
        </div>
        <!-- <button type="submit" class="btn btn-primary">Sign in</button> -->
        <button type="submit" name="signup" class="btn" id="sign-up-btn">Sign up</button>

        <h6>Already Have an Account <a href="./login.php">Login</a></h6>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>