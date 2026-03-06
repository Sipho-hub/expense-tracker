
<?php
// Create a connection to MySQL database
$conn = new mysqli(
    "localhost",        // Database host
    "root",             // Database username
    "",                 // Database password
    "expense_tracker"   // Database name
);

// If connection fails, stop the app
if ($conn->connect_error) {
    die("Database connection failed");
}
?>

