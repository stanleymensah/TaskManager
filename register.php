<?php
require_once 'config/database.php';
require_once 'methods/register_process.php';

$userRegistration = new UserRegistration();
$userRegistration->registerUser();

// Get errors from the class
$errors = $userRegistration->errors;
?>

<!DOCTYPE html>
<html lang="en">
<title>Login/Signup</title>
<?php include 'templates/header.php' ?>

<style>
    .signup {
        max-width: 500px;
        padding: 30px;
        margin-top: 50px;
        border-radius: 5px;
        background: #0D0D0C;
    }
</style>
<div class="container text-white signup">
    <h4 class="text-center">Sign Up</h4>

    <form action="register.php" class="container" method="post">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" class="form-control" id="username">
            <div class="text-danger username-errors">
                <p><?php echo $errors['username']; ?></p>
            </div>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" id="email" aria-describedby="emailHelp">
            <div class="text-danger email-errors">
                <p><?php echo $errors['email']; ?></p>
            </div>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="password">
            <div class="text-danger password-errors">
                <p><?php echo $errors['password']; ?></p>
            </div>
        </div>
        <div class="mb-3">
            <label for="confirm_password" class="form-label">Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control" id="confirm_password">
            <div class="text-danger confirm-pass-errors">
                <p><?php echo $errors['confirm_password']; ?></p>
            </div>
        </div>
        <div class="buttons">
            <div class="text-center"><button type="submit" name="submit" class="btn btn-warning">Sign Up</button></div>
        </div>
    </form>
</div>

<?php include 'templates/footer.php' ?>

</html>