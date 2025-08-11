<?php
// session_start()
session_start(); // Start session at the beginning

require_once 'config/database.php';
require_once 'methods/login_process.php';

$db = Database::getConnection();
$userLogin = new UserLogin();
$errors = $userLogin->loginUser();

if(isset($_POST['signup'])){
    header('Location: register.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<title>Login/Signup</title>
<?php include 'templates/header.php' ?>

<style>
    * {
        font-family: "Tektur", sans-serif;
        font-style: normal;
    }

    body{
        overflow: hidden;
        margin: 0px;
    }
    .message{
        margin-top: 50px;
    }

    .login {
        max-width: 500px;
        padding: 30px;
        margin-bottom: 20px;
        border-radius: 10px;
        background: #0D0D0C;
    }
</style>

<div class="row message">
    <h3 class="text-center text-white mt-2">Welcome!</h3>
</div>
<div class="container text-white mt-3 login">
    <h4 class="text-center">LOG IN</h4>

    <form action="index.php" class="container" method="get">
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
            <span class="text-danger"><?php echo $errors['email'] ?? ''; ?></span>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="exampleInputPassword1">
            <span class="text-danger"><?php echo $errors['password'] ?? ''; ?></span>
        </div>
        <div class="buttons">
            <div class="text-center"><button type="submit" name="login" class="btn btn-primary">Login</button></div>
        </div>
    </form>
</div>

<div class="text-center text-white">
    <form method="post"><p>Don't have an account? <button type="submit" name="signup" class="btn btn-link" style="text-decoration: none ;" >Signup</button></p></form>
</div>

<?php include 'templates/footer.php' ?>

</html>