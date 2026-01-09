<?php include("./db.php");
session_start();
if (isset($_POST['update'])) {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $id = $_SESSION['user']['id'];

    if ($username && $email) {

        $query = "UPDATE users SET username='$username', email='$email' WHERE id=$id";
        $result = mysqli_query($conn, $query);

        if ($result) {

            $_SESSION['user']['username'] = $username;
            $_SESSION['user']['email'] = $email;

            header("location: userDisplay.php");

            exit();
        }else {
            die("Update Failed: ");
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UserHub Update Profile</title>
    <link rel="stylesheet" href="./style.css">
    <link rel="icon" type="image/png" href="./Images/Gemini_Generated_Image_tetxritetxritetx.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <form class="container pt-5" action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post" id="regForm">
        <h1 id="sign-up-h1">Update Profile</h1>
        <div class="row mb-3 sign-up-inputs">
            <label for="text" class="col-sm-2 col-form-label">Username</label>
            <div class="col-sm-10">
                <input type="text" class="form-control" id="text" name="username" value="<?php echo ($_SESSION['user']['username']); ?>">
            </div>
        </div>
        <div class="row mb-3 sign-up-inputs">
            <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
            <div class="col-sm-10">
                <input type="email" class="form-control" id="inputEmail3" name="email" value="<?php echo ($_SESSION['user']['email']); ?>">
            </div>
        </div>
        <button type="submit" name="update" class="btn" id="sign-up-btn">Update Profile</button>
    </form>
</body>
</html>