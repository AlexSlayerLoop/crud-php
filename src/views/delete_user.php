<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(APP_TITLE); ?> - Delete User</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <h1><?php echo htmlspecialchars(APP_TITLE); ?></h1>
            </div>
            <ul class="navbar-menu">
                <li><a href="?page=dashboard">Dashboard</a></li>
                <li><a href="?page=users" class="active">Users</a></li>
                <li><a href="?page=logout" class="btn btn-danger">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2>Delete User</h2>
            <a href="?page=users" class="btn btn-secondary">← Back to Users</a>
        </div>

        <div class="confirm-box alert alert-warning">
            <h3>Are you sure?</h3>
            <p>You are about to delete the user account for:</p>
            <p class="user-email"><strong><?php echo htmlspecialchars($userEmail ?? 'Unknown'); ?></strong></p>
            <p>This action cannot be undone. Do you want to continue?</p>

            <form method="POST" action="?page=user-delete&id=<?php echo urlencode($userId); ?>" class="confirm-form">
                <button type="submit" class="btn btn-danger">Yes, Delete User</button>
                <a href="?page=users" class="btn btn-secondary">No, Cancel</a>
            </form>
        </div>
    </div>
</body>
</html>
