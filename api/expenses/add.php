
<?php
// Protect route (only logged-in users)
require "../../middleware/auth.php";

// Include database
require "../../config/db.php";

// Get expense data
$data = json_decode(file_get_contents("php://input"), true);

// Insert expense linked to logged-in user
$stmt = $conn->prepare(
    "INSERT INTO expenses
    (user_id, title, amount, category, expense_date)
    VALUES (?, ?, ?, ?, ?)"
);

// Bind values
$stmt->bind_param(
    "isdss",
    $_SESSION['user_id'],   // Owner of expense
    $data['title'],
    $data['amount'],
    $data['category'],
    $data['expense_date']
);

// Execute query
$stmt->execute();

echo json_encode(["msg" => "Expense added"]);
?>
