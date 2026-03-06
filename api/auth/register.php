
<?php
// Include database connection
require "../../config/db.php";

// Read JSON data sent from frontend
$data = json_decode(file_get_contents("php://input"), true);

// Hash password for security
$hashedPassword = password_hash(
    $data['password'],
    PASSWORD_DEFAULT
);

// Prepare SQL statement to prevent SQL injection
$stmt = $conn->prepare(
    "INSERT INTO users (name, email, password)
     VALUES (?, ?, ?)"
);

// Bind values to query
$stmt->bind_param(
    "sss",
    $data['name'],
    $data['email'],
    $hashedPassword
);

// Execute query
$stmt->execute();

// Return success response
echo json_encode(["msg" => "Registered successfully"]);
?>
