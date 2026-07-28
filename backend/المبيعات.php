<?php

// Import required database connection file
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized access'));
    exit;
}

// Get input data from JSON body or POST request
$inputData = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Check if input data is valid
if (empty($inputData)) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request'));
    exit;
}

// Define database table name
$tableName = 'المبيعات';

// Define PDO connection
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);

// Define user role authorization function
function authorize($role) {
    global $_SESSION;
    return $_SESSION['user_role'] === 'admin' || $_SESSION['user_role'] === $role;
}

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check if user is authorized to view sales
    if (!authorize('user')) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden access'));
        exit;
    }

    // Prepare SQL query to retrieve sales
    $stmt = $pdo->prepare("SELECT * FROM $tableName");
    $stmt->execute();
    $sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return sales data in JSON format
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($sales);
}

// Handle POST request
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is authorized to create sales
    if (!authorize('user')) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden access'));
        exit;
    }

    // Validate input data
    $requiredFields = array('product_name', 'quantity', 'price');
    foreach ($requiredFields as $field) {
        if (!isset($inputData[$field]) || empty($inputData[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            exit;
        }
    }

    // Sanitize input data
    $inputData['product_name'] = htmlspecialchars($inputData['product_name']);
    $inputData['quantity'] = intval($inputData['quantity']);
    $inputData['price'] = floatval($inputData['price']);

    // Prepare SQL query to insert sales
    $stmt = $pdo->prepare("INSERT INTO $tableName (product_name, quantity, price) VALUES (:product_name, :quantity, :price)");
    $stmt->bindParam(':product_name', $inputData['product_name']);
    $stmt->bindParam(':quantity', $inputData['quantity']);
    $stmt->bindParam(':price', $inputData['price']);
    $stmt->execute();

    // Return inserted sales data in JSON format
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode($inputData);
}

// Handle PUT request
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is authorized to edit sales
    if (!authorize('admin')) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden access'));
        exit;
    }

    // Validate input data
    $requiredFields = array('id', 'product_name', 'quantity', 'price');
    foreach ($requiredFields as $field) {
        if (!isset($inputData[$field]) || empty($inputData[$field])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid request'));
            exit;
        }
    }

    // Sanitize input data
    $inputData['product_name'] = htmlspecialchars($inputData['product_name']);
    $inputData['quantity'] = intval($inputData['quantity']);
    $inputData['price'] = floatval($inputData['price']);

    // Prepare SQL query to update sales
    $stmt = $pdo->prepare("UPDATE $tableName SET product_name = :product_name, quantity = :quantity, price = :price WHERE id = :id");
    $stmt->bindParam(':id', $inputData['id']);
    $stmt->bindParam(':product_name', $inputData['product_name']);
    $stmt->bindParam(':quantity', $inputData['quantity']);
    $stmt->bindParam(':price', $inputData['price']);
    $stmt->execute();

    // Return updated sales data in JSON format
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($inputData);
}

// Handle DELETE request
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is authorized to delete sales
    if (!authorize('admin')) {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden access'));
        exit;
    }

    // Validate input data
    if (!isset($inputData['id']) || empty($inputData['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Prepare SQL query to delete sales
    $stmt = $pdo->prepare("DELETE FROM $tableName WHERE id = :id");
    $stmt->bindParam(':id', $inputData['id']);
    $stmt->execute();

    // Return deleted sales data in JSON format
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Sales deleted successfully'));
}

// Return error response for unsupported HTTP methods
else {
    http_response_code(405);
    echo json_encode(array('error' => 'Method not allowed'));
}