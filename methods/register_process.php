<?php
require_once 'config/database.php';
require_once 'methods/auth.php'; 

class UserRegistration
{
    private $conn;
    public $errors = ['username' => '', 'email' => '', 'password' => '', 'confirm_password' => ''];

    public function registerUser()
    {
        session_start(); 

        $this->conn = Database::getConnection();

        if (isset($_POST['submit'])) {

            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            // Validation
            if (empty($username)) {
                $this->errors['username'] = 'Username is required';
            } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $username)) {
                $this->errors['username'] = 'Only letters and numbers are allowed';
            }

            if (empty($email)) {
                $this->errors['email'] = 'Email is required';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->errors['email'] = 'Invalid email format';
            }

            if (empty($password)) {
                $this->errors['password'] = 'Password required';
            } elseif (!preg_match('/^[a-zA-Z0-9]+$/', $password)) {
                $this->errors['password'] = 'Only letters and numbers are allowed';
            }

            if (empty($confirm_password)) {
                $this->errors['confirm_password'] = 'Please confirm password';
            } elseif ($password !== $confirm_password) {
                $this->errors['confirm_password'] = 'Passwords do not match';
            }

            // If no errors, insert data
            if (!array_filter($this->errors)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $role = 'user';

                $sql = "INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                if (!$stmt) {
                    die("Error preparing statement: " . $this->conn->error);
                }

                $stmt->bind_param("ssss", $username, $email, $hashed_password, $role);
                
                if ($stmt->execute()) {
                    $user_id = $stmt->insert_id; 

                    
                    Auth::login($user_id, $role);

                    $_SESSION['success'] = "Registration successful! Please wait for admin approval";

                    header('Location: pending_approval.php');
                    exit;
                }

                $stmt->close();
            }
        }
    }
}
?>
