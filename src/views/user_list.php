<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(APP_TITLE); ?> - Users</title>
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
            <h2>User Management</h2>
            <a href="?page=user-create" class="btn btn-success">+ Add New User</a>
        </div>

        <?php if (!empty($_SESSION['success'])): ?>
            <div class="alert alert-success">
                <?php
                echo htmlspecialchars($_SESSION['success']);
                unset($_SESSION['success']);
                ?>
            </div>
        <?php endif; ?>

        <?php if (empty($users)): ?>
            <div class="alert alert-info">
                No users found. <a href="?page=user-create">Create the first user</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Birthdate</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td><?php echo htmlspecialchars($user['birthdate']); ?></td>
                                <td><?php echo htmlspecialchars($user['phone']); ?></td>
                                <td>
                                    <a href="?page=user-edit&id=<?php echo urlencode($user['id']); ?>" class="btn btn-info btn-small">Edit</a>
                                    <a href="?page=user-delete&id=<?php echo urlencode($user['id']); ?>" class="btn btn-danger btn-small" onclick="return confirm('Are you sure?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
