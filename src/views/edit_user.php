<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(APP_TITLE); ?> - Edit User</title>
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
            <h2>Edit User</h2>
            <a href="?page=users" class="btn btn-secondary">← Back to Users</a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <div><?php echo htmlspecialchars($error); ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="?page=user-edit&id=<?php echo
                urlencode($userId)
            ; ?>" class="form" id="userForm">
                <input type="hidden" name="action" value="edit">

                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="e.g., John Doe"
                        value="<?php echo htmlspecialchars($editUser['name']); ?>"
                        required
                        pattern="^[a-zA-Z\s\-]{2,100}$"
                        data-error="Name must contain only letters, spaces, and hyphens (2-100 characters)"
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="e.g., john@example.com"
                        value="<?php echo htmlspecialchars($editUser['email']); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="birthdate">Birthdate *</label>
                    <input
                        type="date"
                        id="birthdate"
                        name="birthdate"
                        value="<?php echo htmlspecialchars($editUser['birthdate']); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        placeholder="e.g., 555-0123 or +1-555-0123"
                        value="<?php echo htmlspecialchars($editUser['phone']); ?>"
                        required
                        pattern="^[\d\s\-\+\(\)]{10,15}$"
                        data-error="Phone must be 10-15 characters (digits, spaces, hyphens, +, parentheses)"
                    >
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success">Update User</button>
                    <a href="?page=users" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
