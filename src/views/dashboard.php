<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(APP_TITLE); ?> - Dashboard</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="navbar-brand">
                <h1><?php echo htmlspecialchars(APP_TITLE); ?></h1>
            </div>
            <ul class="navbar-menu">
                <li><a href="?page=dashboard" class="active">Dashboard</a></li>
                <li><a href="?page=users">Users</a></li>
                <li><a href="?page=logout" class="btn btn-danger">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['email']); ?></h2>

            <?php if (!empty($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php

                    echo htmlspecialchars($_SESSION['success']);
                    unset($_SESSION['success']);
                    ?>
                </div>
            <?php endif; ?>

            <div class="dashboard-cards">
                <div class="card">
                    <h3>Total Users</h3>
                    <p class="card-value"><?php echo count($users); ?></p>
                </div>
                <div class="card">
                    <h3>User Management</h3>
                    <p>Manage user accounts and information</p>
                    <a href="?page=users" class="btn btn-primary">Go to Users</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
