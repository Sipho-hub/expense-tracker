
<?php
// Protect route
require "../../middleware/auth.php";

// DB connection
require "../../config/db.php";

// Fetch expenses for logged-in user only
$stmt = $conn->prepare(
    "SELECT * FROM expenses
     WHERE user_id=?
     ORDER BY expense_date DESC"
);

$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();

// Return expenses as JSON
echo json_encode(
    $stmt->get_result()->fetch_all(MYSQLI_ASSOC)
);
?>
