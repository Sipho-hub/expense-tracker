
<?php
// Tells server that code that foolows is PHP

session_start();
// Start session to store user login
// allows  data to persist across 
// Required before using $_SESSION
// Used here to remember the logged-in user



require "../../config/db.php";
// Include DB connection




$data = json_decode(file_get_contents("php://input"), true);
// Get login data
// php://input
// Reads the raw HTTP request body
// Used when data is sent as JSON (not form data)



// Find user by email
$stmt = $conn->prepare(
    "SELECT id, password FROM users WHERE email=?"
);

//Prepares a safe SQL query.

//? is a placeholder for the email value.

// Protects against SQL injection.

// Only selects:

// id → stored in session

// password → hashed password for verification








$stmt->bind_param("s", $data['email']);
// Replaces ? with the email value.
// "s" means string data type.
// Prevents malicious SQL input.
// If removed → query would fail.


$stmt->execute();
// Sends the prepared SQL query to the database.
//Database searches for a user with the given email.





// Fetch user record
$user = $stmt->get_result()->fetch_assoc();
// Retrieves the result from the query.

// fetch_assoc() returns:

// An associative array if user exists

// null if no user is found




// Verify password
if ($user && password_verify($data['password'], $user['password'])) {
//  $user
// Confirms the user exists in the database.
//  password_verify(...)
// Compares:
// Plain password entered by the user
// Hashed password stored in the database
// Returns true if they match.

// ✔ Secure password comparison
// ❌ No plaintext passwords





    // Store user ID in session
    $_SESSION['user_id'] = $user['id'];

// Stores the logged-in user’s ID.

// Used later to:

// Protect routes

// Identify the user

// Check authentication

// This is how the app remembers the user is logged in.





    echo json_encode(["msg" => "Login successful"]);
    // Sends a JSON response to the frontend.

// Example response:

// {
//   "msg": "Login successful"
// }
// Frontend can now redirect the user.



} else {
    // Invalid login
    http_response_code(401);
    // Sets status code to 401 Unauthorized.
// Helps frontend understand it’s an authentication error.
    echo json_encode(["msg" => "Invalid credentials"]);
    // Sends JSON error message to frontend.

// Does not reveal whether email or password was wrong (good security practice).
}

?>
<!-- Ends the conditional and PHP execution. -->

