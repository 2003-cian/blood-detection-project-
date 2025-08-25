<?php
// PHP backend script for handling user registration
header('Content-Type: application/json');

// Get the POST data from the request body
$data = json_decode(file_get_contents('php://input'), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

// Basic validation
if (empty($username) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'Username and password are required.']);
    exit();
}

// In a real application, you would connect to a database here.
// For this simulation, we'll use a simple file-based approach.
$users_file = 'users.json';
$users = file_exists($users_file) ? json_decode(file_get_contents($users_file), true) : [];

// Check if username already exists
if (array_key_exists($username, $users)) {
    echo json_encode(['status' => 'error', 'message' => 'Username already exists.']);
    exit();
}

// Hash the password for security before storing it
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// In a real system, you would insert the new user into the database.
// For this example, we'll add the new user to our simulated data file.
$users[$username] = ['password' => $hashed_password, 'role' => 'user'];
file_put_contents($users_file, json_encode($users));

$response = [
    'status' => 'success',
    'message' => 'User registered successfully.'
];

echo json_encode($response);
?>