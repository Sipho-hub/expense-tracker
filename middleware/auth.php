
<?php
// Start session to access login data
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // If not logged in, block access
    http_response_code(401);
    echo json_encode(["msg" => "Unauthorized"]);
    exit;
}
?>
