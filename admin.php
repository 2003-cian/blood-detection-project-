<?php
// PHP backend script for admin data with a database
header('Content-Type: application/json');
session_start();
require_once 'db_connect.php'; // Include the database connection file

// In a real application, you would verify the user's session to ensure they are an admin.
// For this simulation, we'll check the session variable set during login.
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403); // Forbidden
    echo json_encode(['status' => 'error', 'message' => 'Access denied.']);
    exit();
}

try {
    // Fetch all users from the database
    $stmt = $pdo->query("SELECT username, role FROM users ORDER BY created_at DESC");
    $users_list = $stmt->fetchAll();

    $response = [
        'status' => 'success',
        'users' => $users_list
    ];

    echo json_encode($response);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Failed to retrieve data: ' . $e->getMessage()]);
}
?>
