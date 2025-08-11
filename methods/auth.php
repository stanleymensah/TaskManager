<?php
class Auth
{
    # function to start session if not already started
    private static function init()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    # function to check if the user is logged in
    public static function isLoggedIn()
    {
        self::init();
        return isset($_SESSION['user_id']);
    }

    # function to get logged-in user's ID
    public static function getUserID()
    {
        self::init();
        return $_SESSION['user_id'] ?? null;
    }

    # function to get user role
    public static function getUserRole()
    {
        self::init();
        return $_SESSION['user_role'] ?? null;
    }

    # set user session after logging in
    public static function login($user_id, $user_role)
    {
        self::init();
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_role'] = $user_role;
    }

    # function to get user details 
    public static function getUserDetails()
    {
        if (self::isLoggedIn()) {
            $user_id = self::getUserID();
            $conn = Database::getConnection();

            // Query to get user details from the database
            $stmt = $conn->prepare("SELECT username, email, role FROM users WHERE id = ?");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                return $result->fetch_assoc();
            }
        }
        return null; // Return null if not logged in or no user found
    }

    # function to log out the user
    public static function logout()
    {
        self::init();
        session_unset(); // Unset all session variables
        session_destroy(); // Destroy the session

        // Optionally redirect to login page after logout
        header('Location: index.php');
        exit();
    }
}
?>
