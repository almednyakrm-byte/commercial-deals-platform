<?php
require_once 'db.php';

// Get user role and authentication status
if (!isset($_SESSION['role']) || !isset($_SESSION['logged_in'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized access'));
    exit;
}

// Get input data from JSON body
$input = json_decode(file_get_contents('php://input'), true);

// Define CRUD operations
switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // Get all purchases
        if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
            $stmt = $pdo->prepare("SELECT * FROM purchases");
            $stmt->execute();
            $purchases = $stmt->fetchAll(PDO::FETCH_ASSOC);
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($purchases);
        } else {
            http_response_code(403);
            echo json_encode(array('error' => 'Forbidden access'));
        }
        break;

    case 'POST':
        // Create new purchase
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']) {
            // Validate input data
            if (!isset($input['product_id']) || !isset($input['quantity']) || !isset($input['price'])) {
                http_response_code(400);
                echo json_encode(array('error' => 'Invalid request data'));
                exit;
            }

            // Sanitize input data
            $product_id = intval($input['product_id']);
            $quantity = intval($input['quantity']);
            $price = floatval($input['price']);

            // Insert new purchase
            $stmt = $pdo->prepare("INSERT INTO purchases (product_id, quantity, price) VALUES (:product_id, :quantity, :price)");
            $stmt->bindParam(':product_id', $product_id);
            $stmt->bindParam(':quantity', $quantity);
            $stmt->bindParam(':price', $price);
            $stmt->execute();

            http_response_code(201);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Purchase created successfully'));
        } else {
            http_response_code(401);
            echo json_encode(array('error' => 'Unauthorized access'));
        }
        break;

    case 'PUT':
        // Update existing purchase
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] && $_SESSION['role'] == 'admin') {
            // Validate input data
            if (!isset($input['id']) || !isset($input['product_id']) || !isset($input['quantity']) || !isset($input['price'])) {
                http_response_code(400);
                echo json_encode(array('error' => 'Invalid request data'));
                exit;
            }

            // Sanitize input data
            $id = intval($input['id']);
            $product_id = intval($input['product_id']);
            $quantity = intval($input['quantity']);
            $price = floatval($input['price']);

            // Update existing purchase
            $stmt = $pdo->prepare("UPDATE purchases SET product_id = :product_id, quantity = :quantity, price = :price WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':product_id', $product_id);
            $stmt->bindParam(':quantity', $quantity);
            $stmt->bindParam(':price', $price);
            $stmt->execute();

            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Purchase updated successfully'));
        } else {
            http_response_code(403);
            echo json_encode(array('error' => 'Forbidden access'));
        }
        break;

    case 'DELETE':
        // Delete existing purchase
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] && $_SESSION['role'] == 'admin') {
            // Validate input data
            if (!isset($input['id'])) {
                http_response_code(400);
                echo json_encode(array('error' => 'Invalid request data'));
                exit;
            }

            // Sanitize input data
            $id = intval($input['id']);

            // Delete existing purchase
            $stmt = $pdo->prepare("DELETE FROM purchases WHERE id = :id");
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode(array('message' => 'Purchase deleted successfully'));
        } else {
            http_response_code(403);
            echo json_encode(array('error' => 'Forbidden access'));
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(array('error' => 'Method not allowed'));
}