<?php
// Import database connection
require_once 'db.php';

// Initialize database connection
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME;
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
$pdo = new PDO($dsn, DB_USER, DB_PASSWORD, $options);

// Function to validate user role
function validateUserRole($role) {
    // For demonstration purposes, assume a logged-in user with admin role
    // In a real application, you would retrieve the user's role from the session or database
    $loggedInUserRole = 'admin'; // Replace with actual user role
    if ($role === 'admin' && $loggedInUserRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
}

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate user role
    validateUserRole('user');

    // Prepare SQL query to retrieve all records
    $stmt = $pdo->prepare('SELECT * FROM الأرباح');
    $stmt->execute();

    // Fetch all records
    $records = $stmt->fetchAll();

    // Set HTTP response headers
    http_response_code(200);
    header('Content-Type: application/json');

    // Output records in JSON format
    echo json_encode($records);
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate user role
    validateUserRole('admin');

    // Read input data from request body
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($inputData['column1']) || !isset($inputData['column2'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Prepare SQL query to insert new record
    $stmt = $pdo->prepare('INSERT INTO الأرباح (column1, column2) VALUES (:column1, :column2)');
    $stmt->bindParam(':column1', $inputData['column1']);
    $stmt->bindParam(':column2', $inputData['column2']);

    // Execute SQL query
    if ($stmt->execute()) {
        // Set HTTP response headers
        http_response_code(201);
        header('Content-Type: application/json');

        // Output inserted record in JSON format
        echo json_encode(['message' => 'Record inserted successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to insert record']);
    }
}

// Handle PUT requests
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate user role
    validateUserRole('admin');

    // Read input data from request body
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($inputData['id']) || !isset($inputData['column1']) || !isset($inputData['column2'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Prepare SQL query to update existing record
    $stmt = $pdo->prepare('UPDATE الأرباح SET column1 = :column1, column2 = :column2 WHERE id = :id');
    $stmt->bindParam(':id', $inputData['id']);
    $stmt->bindParam(':column1', $inputData['column1']);
    $stmt->bindParam(':column2', $inputData['column2']);

    // Execute SQL query
    if ($stmt->execute()) {
        // Set HTTP response headers
        http_response_code(200);
        header('Content-Type: application/json');

        // Output updated record in JSON format
        echo json_encode(['message' => 'Record updated successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update record']);
    }
}

// Handle DELETE requests
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate user role
    validateUserRole('admin');

    // Read input data from request body
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate input data
    if (!isset($inputData['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Prepare SQL query to delete existing record
    $stmt = $pdo->prepare('DELETE FROM الأرباح WHERE id = :id');
    $stmt->bindParam(':id', $inputData['id']);

    // Execute SQL query
    if ($stmt->execute()) {
        // Set HTTP response headers
        http_response_code(200);
        header('Content-Type: application/json');

        // Output deleted record in JSON format
        echo json_encode(['message' => 'Record deleted successfully']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete record']);
    }
}