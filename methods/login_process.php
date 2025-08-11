<?php
require_once 'config/database.php';
require_once 'methods/auth.php';

class UserLogin
{
    public function loginUser()
    {
        $conn = Database::getConnection();
        $errors = ['email' => '', 'password' => ''];

        if (isset($_GET['login'])) {
            $email = $_GET['email'] ?? '';
            $password = $_GET['password'] ?? '';

            if (empty($email)) {
                $errors['email'] = 'Please enter your email';
            }

            if (empty($password)) {
                $errors['password'] = 'Please enter your password';
            }

            if (!array_filter($errors)) {
                $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    $user = $result->fetch_assoc();

                    if (password_verify($password, $user['password'])) {
                        // Check if the user is approved
                        if ($user['approved'] !== 'approved') {
                            $errors['email'] = "Your account is not approved yet. Please wait for an admin.";
                        } else {
                            // Store session for logged-in user
                            Auth::login($user['id'], $user['role']);

                            // Redirect based on role
                            if ($user['role'] == 'user') {
                                header('Location: dashboard.php');
                            } elseif ($user['role'] == 'admin') {
                                header('Location: admin_dashboard.php');
                            }
                            exit;
                        }
                    } else {
                        $errors['password'] = "Incorrect password.";
                    }
                } else {
                    $errors['email'] = "No user found with this email.";
                }
            }
        }
        return $errors;
    }

}
?>