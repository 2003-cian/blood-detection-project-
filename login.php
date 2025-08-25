<?php
// PHP backend script for handling user login
header('Content-Type: application/json');
session_start();

// Get the POST data from the request body
$data = json_decode(file_get_contents('php://input'), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

// In a real application, you would connect to a database here.
// For this simulation, we'll use a simple file-based approach.
$users_file = 'users.json';
$users = file_exists($users_file) ? json_decode(file_get_contents($users_file), true) : [];

// Find the user and verify their password
if (isset($users[$username]) && password_verify($password, $users[$username]['password'])) {
    // User credentials are valid
    $_SESSION['user'] = $username;
    $role = ($username === 'babeli') ? 'admin' : 'user';

    $response = [
        'status' => 'success',
        'message' => 'Login successful',
        'role' => $role
    ];
} else {
    // Invalid credentials
    $response = [
        'status' => 'error',
        'message' => 'Invalid username or password'
    ];
}

echo json_encode($response);
?>