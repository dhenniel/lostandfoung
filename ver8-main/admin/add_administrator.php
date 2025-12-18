<?php
require('../config/connection.php');
session_start();

function redirect_with_message($msg, $type = 'success') {
    $_SESSION['reg_msg'] = ['text' => $msg, 'type' => $type];
    header('Location: administrator.php'); // Change if your user management page is different
    exit();
}




if(isset($_POST['add_user'])){
// Sanitize and validate input
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$first_name = trim($_POST['first_name'] ?? '');
$middle_name = trim($_POST['middle_name'] ?? ''); // optional
$last_name = trim($_POST['last_name'] ?? '');
$role = $_POST['role'] ?? '';

if (
    !$username ||
    !$password ||
    !$confirm_password ||
    !$first_name ||
    !$last_name ||
    !$role ||
    !in_array($role, ['admin', 'user manager'])
) {
    redirect_with_message('Please fill in all required fields and select a valid role.', 'danger');
}

if (strlen($username) < 3 || strlen($username) > 50) {
    redirect_with_message('Username must be between 3 and 50 characters.', 'danger');
}

if (strlen($password) < 8) {
    redirect_with_message('Password must be at least 8 characters.', 'danger');
}

if ($password !== $confirm_password) {
    redirect_with_message('Passwords do not match.', 'danger');
}

// Check if username already exists
$stmt = $connection->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->store_result();
if ($stmt->num_rows > 0) {
    $stmt->close();
    $connection->close();
    redirect_with_message('Username is already taken.', 'danger');
}
$stmt->close();

// Insert user (plain password, not hashed)
$stmt = $connection->prepare("INSERT INTO users (username, password, firstname, middlename, lastname, user_type) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param('ssssss', $username, $password, $first_name, $middle_name, $last_name, $role);

if ($stmt->execute()) {
    $stmt->close();
    $connection->close();
    redirect_with_message('User registered successfully!', 'success');
} else {
    $stmt->close();
    $connection->close();
    redirect_with_message('An error occurred while registering the user.', 'danger');
}

}

?>