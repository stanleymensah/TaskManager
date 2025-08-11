<?php
require_once 'config/database.php';

class Task
{
    private $conn;
    public $errors = ['title' => '', 'description' => '', 'due_date' => ''];

    public function createTask()
    {
        // Get the database connection
        $this->conn = Database::getConnection();

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['create'])) {
            // Get the necessary form data
            $assigned_user_id = $_POST['assigned_user_id'] ?? null;
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $due_date = trim($_POST['due_date'] ?? '');

            // Validate task fields
            if (empty($title)) {
                $this->errors['title'] = "Title is required!";
            } elseif (!preg_match('/^[a-zA-Z0-9\s]+$/', $title)) {
                $this->errors['title'] = "Invalid title!";
            }

            if (empty($description)) {
                $this->errors['description'] = "Description is required!";
            } elseif (!preg_match('/^[a-zA-Z0-9\s]+$/', $description)) {
                $this->errors['description'] = "Invalid description!";
            }

            if (empty($due_date)) {
                $this->errors['due_date'] = "Pick a due date!";
            }

            // Validate the assigned user (only if selected and user is admin)
            if ($assigned_user_id !== null) {
                $stmt = $this->conn->prepare("SELECT id FROM users WHERE id = ? AND approved = 'approved'");
                $stmt->bind_param("i", $assigned_user_id);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows === 0) {
                    $this->errors['assigned_user_id'] = "The selected user is not approved!";
                }
            }

            // Only insert if no errors
            if (!array_filter($this->errors)) {
                $stmt = $this->conn->prepare("INSERT INTO tasks (user_id, title, description, due_date) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("isss", $assigned_user_id, $title, $description, $due_date);

                if ($stmt->execute()) {
                    header("Location: admin_dashboard.php?success=1");
                    exit();
                } else {
                    echo "Error: " . $stmt->error;
                }
            }
        }

        // Fetch approved users for the dropdown
        $stmt = $this->conn->prepare("SELECT id, username FROM users WHERE approved = 'approved'");
        $stmt->execute();
        $result = $stmt->get_result();
        $approved_users = [];
        while ($row = $result->fetch_assoc()) {
            $approved_users[] = $row;
        }

        return $approved_users;
    }


    public function getTasks()
    {
        $this->conn = Database::getConnection();
        $uncompleted_tasks = [];
        $completed_tasks = [];

        $stmt = $this->conn->prepare("SELECT * FROM tasks");
        $stmt->execute();
        $result = $stmt->get_result();
        $tasks = $result->fetch_all(MYSQLI_ASSOC); // Fetch all tasks as associative array

        foreach ($tasks as $task) {
            if ($task['status'] === 'uncompleted') {
                $uncompleted_tasks[] = $task;
            } elseif ($task['status'] === 'completed') {
                $completed_tasks[] = $task;
            }
        }

        return ['uncompleted' => $uncompleted_tasks, 'completed' => $completed_tasks];
    }


    public function deleteTask()
    {
        $this->conn = Database::getConnection();

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id_to_delete'])) {
            $id = $_POST['id_to_delete'];

            $stmt = $this->conn->prepare("DELETE FROM tasks WHERE id = ?");
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                // echo "Task deleted successfully!";
            } else {
                echo "Error deleting task: " . $stmt->error;
            }
        }
    }

    public function completeTask()
    {
        $this->conn = Database::getConnection();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_to_complete'])) {
            $id = $_POST['id_to_complete'];

            $stmt = $this->conn->prepare("UPDATE tasks SET status = 'completed' WHERE id = ?");
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                //echo "Task completed successfully!";
            } else {
                echo "Error completing task: " . $stmt->error;
            }
        }
    }

    public function getTasksByUser($user_id)
    {
        // Get the user's role
        $role = Auth::getUserRole();

        // If the role is admin, fetch all tasks, including the username
        if ($role === 'admin') {
            $this->conn = Database::getConnection();
            $stmt = $this->conn->prepare("SELECT tasks.*, users.username FROM tasks
                                      JOIN users ON tasks.user_id = users.id");
        } else {
            $this->conn = Database::getConnection();
            $stmt = $this->conn->prepare("SELECT tasks.*, users.username FROM tasks 
                                      JOIN users ON tasks.user_id = users.id 
                                      WHERE tasks.user_id = ?");
            $stmt->bind_param("i", $user_id); // Only bind user_id for non-admin
        }

        // Execute the query
        $stmt->execute();
        $result = $stmt->get_result();

        // Prepare tasks array with uncompleted and completed tasks
        $tasks = [
            'uncompleted' => [],
            'completed' => []
        ];

        // Fetch tasks and separate them by status
        while ($task = $result->fetch_assoc()) {
            if ($task['status'] === 'uncompleted') {
                $tasks['uncompleted'][] = $task;
            } elseif ($task['status'] === 'completed') {
                $tasks['completed'][] = $task;
            }
        }

        return $tasks;
    }



}

?>