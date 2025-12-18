<?php
require('../config/connection.php');
session_start();

// Ensure only authorized users can access this page (e.g., admins)
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header('Location: login.php'); // Redirect to login if not authorized
    exit();
}

// Function to fetch all users (for display in the admin panel)
function getAllUsers($connection, $search_term = '') {
    $sql = "SELECT id, username, firstname, lastname, user_type, is_muted FROM users";
    $params = [];
    $types = '';

    if ($search_term) {
        $sql .= " WHERE username LIKE ? OR firstname LIKE ? OR lastname LIKE ?";
        $search_param = '%' . $search_term . '%';
        $params = [$search_param, $search_param, $search_param];
        $types = 'sss';
    }

    $stmt = $connection->prepare($sql);
    if ($params) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $users = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $users;
}

$search_query = $_GET['search'] ?? '';
$users = getAllUsers($connection, $search_query);

// Handle success/danger messages for user actions
$reg_msg = $_SESSION['reg_msg'] ?? null;
unset($_SESSION['reg_msg']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>
    <div class="container">
        <h1>Manage Users</h1>
        <form action="" method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Search users..." value="<?= htmlspecialchars($search_query) ?>">
            <button type="submit">Search</button>
        </form>

        <?php if ($reg_msg): ?>
            <div class="alert alert-<?= $reg_msg['type'] ?>">
                <?= htmlspecialchars($reg_msg['text']) ?>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname']) ?></td>
                        <td><?= htmlspecialchars($user['user_type']) ?></td>
                        <td>
                            <?php if ($user['is_muted']): ?>
                                <span style="color: red;">Muted</span>
                            <?php else: ?>
                                <span style="color: green;">Active</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="mute-toggle-btn" data-user-id="<?= $user['id'] ?>" data-is-muted="<?= $user['is_muted'] ?>">
                                <?php if ($user['is_muted']): ?>
                                    Unmute
                                <?php else: ?>
                                    Mute
                                <?php endif; ?>
                            </button>
                            </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div id="addUserModal" class="modal">
            </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="script.js"></script> </body>
</html>