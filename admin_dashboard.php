<?php
require_once 'config/database.php';
require_once 'methods/task.php';
require_once 'methods/auth.php';

# Check if user is logged in
if (!Auth::isLoggedIn()) {
    // Redirect to the login page if not logged in
    header('Location: index.php');
    exit();
}

# Get user id from the Auth class
$user_id = Auth::getUserID();

$Task = new Task();

// Handle task creation
if (isset($_POST['create'])) {
    $Task->createTask();
}

// Get tasks by user
$tasks = $Task->getTasksByUser($user_id);
$uncompleted_tasks = $tasks['uncompleted'] ?? [];
$completed_tasks = $tasks['completed'] ?? [];
$approved_users = $Task->createTask();

// Handle task completion
if (isset($_POST['completed'])) {
    $Task->completeTask();
}

// Handle task deletion
if (isset($_POST['delete'])) {
    $Task->deleteTask();
}
?>
<!DOCTYPE html>
<html lang="en">
<title>Admin Dashboard</title>
<?php include 'templates/heading.php' ?>
<style>
    .new-task {
        align-items: center;
        text-align: center;
        display: flex;
    }

    .col-3 {
        padding-top: 10px;
        border-radius: 10px;
        background-color: #0D0D0C;
        color: #F8F7F0;
        max-width: 300px;
    }

    .pending-tasks,
    .completed-tasks {
        margin-left: 40px;
        gap: 20px;
    }

    .row {
        display: flex;
    }

    .add {
        display: flex;
    }
</style>

<!-- Dashboard <br>
I am an Admin -->
<div class="row pt-2 adding">
    <div class="col-6">
        <div class="plus-icon dropdown">
            <button class="btn px-1 border-0 bg-transparent add" data-bs-toggle="modal" data-bs-target="#taskModal">
                <i class="bi bi-plus-lg px-1 text-white"></i>
                <div class="text-white">Add New Task</div>
            </button>
        </div>
    </div>

    <!-- Bootstrap Modal -->
    <div class="modal fade" id="taskModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="taskModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="taskModalLabel">Add New Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Task Form -->
                    <form action="dashboard.php" id="taskForm" method="post">
                        <input type="hidden" name="user_id" value="<?= $_SESSION['user_id']; ?>">

                        <div class="mb-3">
                            <label for="taskTitle" class="form-label">Task Title</label>
                            <input type="text" name="title" class="form-control" id="taskTitle"
                                value="<?php echo htmlspecialchars($_POST['title'] ?? '', ENT_QUOTES); ?>">
                            <span class="text-danger"><?php echo $errors['title'] ?? ''; ?></span>
                        </div>

                        <div class="mb-3">
                            <label for="taskDescription" class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="taskDescription" rows="3"><?php
                            echo htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES); ?></textarea>
                            <span class="text-danger"><?php echo $errors['description'] ?? ''; ?></span>
                        </div>

                        <div class="mb-3">
                            <label for="taskDueDate" class="form-label">Due Date</label>
                            <input type="date" class="form-control" name="due_date" id="taskDueDate"
                                value="<?php echo $_POST['due_date'] ?? ''; ?>">
                            <span class="text-danger"><?php echo $errors['due_date'] ?? ''; ?></span>
                        </div>

                        <div class="mb-3">
                            <label for="assigned_user_id" class="form-label">Assign Task to Approved User</label>
                            <select name="assigned_user_id" class="form-control" id="assigned_user_id">
                                <option value="">Select User</option>
                                <?php
                                // Loop through the approved users array and display them in the dropdown
                                foreach ($approved_users as $user) {
                                    echo "<option value='" . $user['id'] . "'>" . htmlspecialchars($user['username'], ENT_QUOTES) . "</option>";
                                }
                                ?>
                            </select>
                            <span class="text-danger"><?= $errors['assigned_user_id'] ?? ''; ?></span>
                        </div>

                        <div class="text-center">
                            <button type="submit" name="create" class="btn btn-primary">Create Task</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <div class="col-6">I'll put approve here</div>
</div>

<div class="text-center mx-4">
    <hr>
</div>

<div class="tasks">
    <!-- Pending tasks will show here -->
    <div class="pending-section">
        <div class="row pending-tasks">
            <?php if (count($uncompleted_tasks) > 0): ?>
                <?php foreach ($uncompleted_tasks as $task): ?>
                    <div class="col-3">
                        <div class="p-2">
                            <!-- Display username on top of the task title -->
                            <p class="username">Created by: <?php echo htmlspecialchars($task['username']); ?></p>
                            <h5>Title: <?php echo htmlspecialchars($task['title']); ?></h5>
                            <p class="description">Description: <?php echo htmlspecialchars($task['description']); ?></p>
                            <p class="created_at">Created at: <?php echo htmlspecialchars($task['created_at']); ?></p>
                            <p class="status">Status: <?php echo htmlspecialchars($task['status']); ?></p>
                            <p class="due_date">Due: <?php echo htmlspecialchars($task['due_date']); ?></p>
                        </div>

                        <!-- Buttons for Pending Tasks -->
                        <div class="row" style="display: flex;">
                            <div class="col text-end">
                                <form action="dashboard.php" method="post" style="display: inline;">
                                    <input type="hidden" name="id_to_complete" value="<?= $task['id']; ?>">
                                    <button type="submit" name="completed" class="btn btn-success btn-sm mb-3">Complete</button>
                                </form>
                                <form action="dashboard.php" method="post" style="display: inline;">
                                    <input type="hidden" name="id_to_delete" value="<?= $task['id']; ?>">
                                    <button type="submit" name="delete" class="btn btn-danger btn-sm mb-3">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="font-style: italic ;">No Pending Tasks!</p>
            <?php endif; ?>
        </div>
    </div>
    <div class="text-center mx-4">
        <hr>
    </div>

    <!-- Completed tasks will show here -->
    <div class="completed-section">
        <div class="row completed-tasks">
            <?php if (count($completed_tasks) > 0): ?>
                <?php foreach ($completed_tasks as $task): ?>
                    <div class="col-3">
                        <div class="p-2 text-secondary">
                            <!-- Display username on top of the task title -->
                            <p class="username">Created by: <?php echo htmlspecialchars($task['username']); ?></p>
                            <h5>Title: <?php echo htmlspecialchars($task['title']); ?></h5>
                            <p class="description">Description: <?php echo htmlspecialchars($task['description']); ?></p>
                            <p class="created_at">Created at: <?php echo htmlspecialchars($task['created_at']); ?></p>
                            <p class="status">Status: <?php echo htmlspecialchars($task['status']); ?></p>
                            <p class="due_date">Due: <?php echo htmlspecialchars($task['due_date']); ?></p>

                            <!-- Delete Button for Completed Tasks -->
                            <div class="row" style="display: flex;">
                                <div class="col text-end">
                                    <form action="dashboard.php" method="post" style="display: inline;">
                                        <input type="hidden" name="id_to_delete" value="<?= $task['id']; ?>">
                                        <button type="submit" name="delete"
                                            class="btn btn-secondary btn-sm mb-3">Delete</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="font-style: italic ;">No Completed Tasks!</p>
            <?php endif; ?>
        </div>
    </div>
</div>



<?php include 'templates/footing.php' ?>

</html>