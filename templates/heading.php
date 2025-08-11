<?php
require_once 'config/database.php';
require_once 'methods/auth.php';
require_once 'methods/user.php';

$user_details = Auth::getUserDetails();
$username = $user_details['username'] ?? 'Guest';
$user_email = $user_details['email'] ?? 'N/A';
$role = $user_details['role'] ?? 'N/A';
$unapproved_users = User::getUnapprovedUsers();
$approved_users = User::getApprovedUsers();

# Handle logout if the user requests it
if (isset($_GET['logout'])) {
    Auth::logout();
    header("Location: index.php");
    exit();
}

# Handle approve and reject user requests
if (isset($_POST['approve-button'])) {
    $user_id = $_POST['user_id'];
    User::approve($user_id);
} elseif (isset($_POST['reject-button'])) {
    $user_id = $_POST['user_id']; // Get the user ID from the request
    User::unapprove($user_id); // Call the disapprove method with the user ID
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tektur:wght@400..900&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Tektur', sans-serif;
            font-weight: normal;
        }

        body {
            background-color: rgb(58, 56, 56);
            color: #C4C4AD;
        }

        body,
        html {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .info p {
            font-size: 12px;
        }

        img {
            max-width: 35px;
            max-height: 35px;
        }

        #sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100%;
            overflow-y: auto;
            z-index: 1900;
        }

        .navbar {
            z-index: 900;
        }

        #menuToggle {
            margin: 0;
            padding: 0;
        }

        .new-user {
            font-size: 27px;
            color: rgb(255, 255, 255);
        }

        .registered {
            background: rgb(0, 0, 0);
            padding: 10px;
            text-align: center;
            border-radius: 20px 0px 0px 20px;
        }

        .list-item,
        .users-list {
            text-decoration: none;
            color: rgb(17, 16, 16);
            padding-left: 10px;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <button class="btn" id="menuToggle" style="background: #212529; color: white; border: none;">
                <i class="bi bi-layout-sidebar" style="font-size: 24px;"></i>
            </button>
            <?php if ($role == 'admin'): ?>
                <a href="admin_dashboard.php"><img src="images/todo.png" class="mx-2" id="menuToggle" alt=""></a>
                <div class="com-name d-flex">
                    <!-- dropdown for new users awaiting approval -->
                    <div class="dropstart unapproved-users">
                        <i type="button" class="bi bi-person-fill-exclamation new-user" data-bs-toggle="dropdown"
                            aria-expanded="false"></i>
                        <ul class="dropdown-menu">
                            <?php if (count($unapproved_users)>0): ?>
                                <?php foreach ($unapproved_users as $user): ?>
                                    <li class="px-3 py-2">
                                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px;">
                                            <!-- Red Dot -->
                                            <i class="bi bi-dot text-danger" style="font-size: 1.5em;"></i>

                                            <!-- Username -->
                                            <span style="flex-grow: 1;"><?php echo htmlspecialchars($user['username']); ?></span>

                                            <!-- Buttons -->
                                            <div class="d-flex gap-1">
                                                <form method="post">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <div class="d-flex gap-1">
                                                        <button type="submit" name="approve-button"
                                                            class="btn p-0 border-0 bg-transparent">
                                                            <i class="bi bi-check-circle-fill ps-3 approve-button"
                                                                style="color: #157347;"></i>
                                                        </button>
                                                        <button type="submit" name="reject-button"
                                                            class="btn p-0 border-0 bg-transparent">
                                                            <i class="bi bi-x-circle-fill" style="color: #BB2D3B;"></i>
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <span style="font-size: 12px; margin-left: 10px; color: #212529;" >No Unregistered users</span>
                            <?php endif; ?>
                        </ul>
                        <a class="navbar-brand mx-2" href="#">TaskBit</a>
                    </div>
                <?php else: ?>
                    <a href="dashboard.php"><img src="images/todo.png" class="mx-2" id="menuToggle" alt=""></a>
                    <div>
                        <a class="navbar-brand mx-2" href="#">TaskBit</a>
                    </div>
                <?php endif; ?>
            </div>
    </nav>

    <!-- Sidebar -->
    <div id="sidebar"
        style="position:fixed; top:0; left:-250px; width:250px; height:100%; background:#F8F7F7; padding-top:60px; transition:0.3s;">
        <span id="closeSidebar"
            style="position:absolute; top:10px; right:20px; font-size:24px; cursor:pointer; color:white;">
            <i class="bi bi-x" style="color: #353434;"></i>
        </span>
        <div class="user-icon" style="display: flex; justify-content: center; align-items: center;">
            <?php if ($role == 'admin'): ?>
                <i class="bi bi-person-gear" style="font-size: 48px; color: #353434;" aria-hidden="true"></i>
            <?php else: ?>
                <i class="bi bi-person-circle" style="font-size: 48px; color: #353434;" aria-hidden="true"></i>
            <?php endif; ?>
        </div>
        <div class="info text-center">
            <h5 id="username" style="color: #353434; margin-bottom: 0;" class="text-capitalize">
                <?php echo htmlspecialchars($username); ?>
            </h5>
            <p class="user-email" style="color: #353434; margin-bottom: 0;"><?php echo htmlspecialchars($user_email); ?>
            </p>
            <p class="user-role text-uppercase" style="color: #353434; margin-bottom: 0;">
                <?php echo htmlspecialchars($role); ?>
            </p>
        </div>
        <br>

        <!-- What Admin sees on his sidebar -->
        <?php if ($role == 'admin'): ?>

            <?php
            // Fetch approved users
            $approved_users = User::getApprovedUsers();
            ?>

            <div class="users-list">
                <p class="text-white registered">Approved Users (<?= count($approved_users) ?>)</p>
                <ul class="list-group">
                    <?php foreach ($approved_users as $user): ?>
                        <li><a class="list-item" href="#">&#64;<?php echo htmlspecialchars($user['username']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <a href="dashboard.php?logout=true"
                style="color:rgb(214, 19, 19); padding:10px 20px; display:block; text-decoration:none;">Logout</a>

        <?php else: ?>
            <!-- What Users see on their sidebar -->
            <a href="dashboard.php" style="color: #353434; padding:10px 20px; display:block; text-decoration:none;">Home</a>
            <!-- <a href="#" style="color: #353434; padding:10px 20px; display:block; text-decoration:none;">Profile</a>
            <a href="#" style="color: #353434; padding:10px 20px; display:block; text-decoration:none;">Settings</a>
            <a href="#" style="color: #353434; padding:10px 20px; display:block; text-decoration:none;">Contact</a> -->
            <a href="dashboard.php?logout=true"
                style="color:rgb(214, 19, 19); padding:10px 20px; display:block; text-decoration:none;">Logout</a>
        <?php endif; ?>

        <hr style="color: #353434; margin-top: 140px; ">
        <div class="sidebar-footer"
            style=" flex-grow: 1; display: flex; flex-direction: column; justify-content: flex-end; color: #353434">
            <span class="copyright text-center">
                &copy; TaskBit <?php echo date('Y'); ?>
            </span>
        </div>
    </div>
</body>