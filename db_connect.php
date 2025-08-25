<?php
// Database credentials
$host = 'localhost'; // Your database host
$dbname = 'cyberchatbot'; // Your database name
$user = 'root'; // Your database username
$pass = ''; // Your database password

// Data Source Name (DSN) for PDO
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

try {
    // Create a new PDO instance
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Set error mode to exception
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Set default fetch mode to associative array
        PDO::ATTR_EMULATE_PREPARES => false, // Disable emulation for better security
    ]);
} catch (PDOException $e) {
    // If the connection fails, show an error message
    http_response_code(500); // Internal Server Error
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit();
}
?>
