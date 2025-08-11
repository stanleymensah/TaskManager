<?php
require_once 'config/database.php';
require_once 'methods/auth.php';

class User
{
    # Function to Approve A new user's account
    public static function approve($user_id)
    {
        $conn = Database::getConnection();
        $stmt = $conn->prepare("UPDATE users SET approved = 'approved' WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
    }

    # Function to Unapprove and delete a new user's account
    public static function unapprove($user_id)
    {
        $conn = Database::getConnection();

        // Delete user from the database
        $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
    }


    # Function to get all users except the logged-in user and excluding the admin
    public static function getUsers()
    {
        $user_id = Auth::getUserID();
        $role = Auth::getUserRole();

        if ($role !== 'admin') {
            return []; // Return an empty array if not an admin
        }

        $conn = Database::getConnection();
        $stmt = $conn->prepare("SELECT id, username, email, role FROM users WHERE id != ? AND role != 'admin'");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }

        return $users;
    }

    // Function to get unapproved users (excluding admin)
    public static function getUnapprovedUsers()
    {
        $user_id = Auth::getUserID();
        $role = Auth::getUserRole();

        if ($role !== 'admin') {
            return []; // Return an empty array if not an admin
        }

        $conn = Database::getConnection();
        $stmt = $conn->prepare("SELECT id, username, email, role, approved FROM users WHERE id != ? AND role != 'admin' AND approved = 'unapproved'");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }

        return $users;
    }


    // Function to get approved users (excluding admin)
    public static function getApprovedUsers()
    {
        $user_id = Auth::getUserID();
        $role = Auth::getUserRole();

        if ($role !== 'admin') {
            return []; // Return an empty array if not an admin
        }

        $conn = Database::getConnection();
        $stmt = $conn->prepare("SELECT id, username, email, role, approved FROM users WHERE id != ? AND role != 'admin' AND approved = 'approved'");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $approved_users = [];
        while ($row = $result->fetch_assoc()) {
            $approved_users[] = $row;
        }

        return $approved_users;
    }


}
?>