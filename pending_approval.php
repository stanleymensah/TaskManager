<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tektur:wght@400..900&display=swap" rel="stylesheet">
    <title>Pending</title>
    <style>
        * {
            font-family: "Tektur", sans-serif;
            font-style: normal;
        }

        body {
            background-color: rgb(58, 56, 56);
            overflow: hidden;
        }

        .message {
            color: rgb(22, 21, 21);
            font-size: 20px;
            margin-top: 150px;
            text-align: center;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-dark text-white p-2" style="background:rgb(13, 13, 14);">
        <div class="col-8">
            <img src="images/todo.png" style="max-width: 35px; max-height: 35px;" alt="">
        </div>
        <div class="col-4 text-end">
            <h4>Task Bit</h4>
        </div>
    </nav>

    <div class="message">
        <h2>Your account is pending approval</h2>
        <p>Please wait for an admin to approve your account before logging in.</p>
        <a href="index.php" style="text-decoration: none; color:rgb(233, 222, 222);">Back to login</a>
    </div>

</body>

</html>