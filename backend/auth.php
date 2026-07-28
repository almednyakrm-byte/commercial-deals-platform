<?php
// Start the session
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response with their details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array(
        'status' => 'logged_in',
        'user_id' => $user_id,
        'username' => $username
    );
    echo json_encode($response);
    exit;
}

// Handle login request
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Sanitize input fields
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Prepare the SQL query for login
    $stmt = $db->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch();

    // Check if the user exists and password is correct
    if ($user && password_verify($password, $user['password'])) {
        // If the password is correct, log the user in
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $response = array(
            'status' => 'logged_in',
            'user_id' => $user['id'],
            'username' => $user['username']
        );
        echo json_encode($response);
    } else {
        // If the password is incorrect, return an error message
        $response = array(
            'status' => 'error',
            'message' => 'Invalid email or password'
        );
        echo json_encode($response);
    }
}

// Handle register request
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Sanitize input fields
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
    $confirm_password = filter_var($_POST['confirm_password'], FILTER_SANITIZE_STRING);

    // Check if the password and confirm password match
    if ($password !== $confirm_password) {
        $response = array(
            'status' => 'error',
            'message' => 'Passwords do not match'
        );
        echo json_encode($response);
        exit;
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare the SQL query for registration
    $stmt = $db->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $hashed_password);
    $stmt->execute();

    // If the user is registered successfully, return a success message
    $response = array(
        'status' => 'success',
        'message' => 'User registered successfully'
    );
    echo json_encode($response);
}

// Handle logout request
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session
    session_destroy();
    $response = array(
        'status' => 'logged_out'
    );
    echo json_encode($response);
}


This code includes the following security features:

1.  **Input Sanitization**: The code uses `filter_var()` to sanitize input fields, which helps prevent SQL injection and cross-site scripting (XSS) attacks.
2.  **Password Hashing**: The code uses `password_hash()` to hash passwords, which helps protect passwords from being stored in plain text.
3.  **Prepared Statements**: The code uses prepared statements to execute SQL queries, which helps prevent SQL injection attacks.
4.  **Session Handling**: The code uses `session_start()` to start the session and `session_destroy()` to destroy the session, which helps manage user sessions securely.
5.  **JSON Responses**: The code returns JSON responses for AJAX calls, which helps provide a secure and efficient way to communicate between the client and server.