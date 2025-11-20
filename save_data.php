<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Database configuration
$servername = "localhost";
$username = "your_username";
$password = "your_password";
$dbname = "roblox_clone";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Connection failed: " . $conn->connect_error]));
}

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

$username = $conn->real_escape_string($input['username'] ?? '');
$email = $conn->real_escape_string($input['email'] ?? '');
$password = password_hash($conn->real_escape_string($input['password'] ?? ''), PASSWORD_DEFAULT);
$timestamp = $conn->real_escape_string($input['timestamp'] ?? date('Y-m-d H:i:s'));

// Validate data
if (empty($username) || empty($email) || empty($input['password'])) {
    echo json_encode(["success" => false, "message" => "All fields are required"]);
    exit;
}

// Check if user already exists
$check_sql = "SELECT id FROM users WHERE username = '$username' OR email = '$email'";
$result = $conn->query($check_sql);

if ($result->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Username or email already exists"]);
    exit;
}

// Insert new user
$sql = "INSERT INTO users (username, email, password, created_at) 
        VALUES ('$username', '$email', '$password', '$timestamp')";

if ($conn->query($sql) === TRUE) {
    // Log the registration
    $log_sql = "INSERT INTO user_logs (username, action, timestamp) 
                VALUES ('$username', 'registered', '$timestamp')";
    $conn->query($log_sql);
    
    echo json_encode([
        "success" => true, 
        "message" => "User registered successfully! Welcome to Roblox Clone, $username!"
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Error: " . $conn->error]);
}

$conn->close();
?>