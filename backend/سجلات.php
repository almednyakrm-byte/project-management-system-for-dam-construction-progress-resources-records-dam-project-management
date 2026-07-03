<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Check if user is admin
if (!isset($input['role']) || $input['role'] != 'admin') {
    $input['role'] = $_SESSION['user_role'];
}

// Handle CRUD operations
if (isset($input['action'])) {
    switch ($input['action']) {
        case 'get':
            // Get all records
            $stmt = $pdo->prepare('SELECT * FROM سجلات');
            $stmt->execute();
            $records = $stmt->fetchAll(PDO::FETCH_ASSOC);
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($records);
            break;
        case 'create':
            // Validate input data
            if (!isset($input['name']) || !isset($input['description'])) {
                http_response_code(400);
                echo json_encode(array('error' => 'Invalid input'));
                exit;
            }
            
            // Sanitize input data
            $name = htmlspecialchars($input['name']);
            $description = htmlspecialchars($input['description']);
            
            // Insert new record
            $stmt = $pdo->prepare('INSERT INTO سجلات (name, description) VALUES (:name, :description)');
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->execute();
            http_response_code(201);
            echo json_encode(array('message' => 'Record created successfully'));
            break;
        case 'update':
            // Validate input data
            if (!isset($input['id']) || !isset($input['name']) || !isset($input['description'])) {
                http_response_code(400);
                echo json_encode(array('error' => 'Invalid input'));
                exit;
            }
            
            // Sanitize input data
            $id = htmlspecialchars($input['id']);
            $name = htmlspecialchars($input['name']);
            $description = htmlspecialchars($input['description']);
            
            // Check if record exists
            $stmt = $pdo->prepare('SELECT * FROM سجلات WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $record = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$record) {
                http_response_code(404);
                echo json_encode(array('error' => 'Record not found'));
                exit;
            }
            
            // Update record
            $stmt = $pdo->prepare('UPDATE سجلات SET name = :name, description = :description WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':description', $description);
            $stmt->execute();
            http_response_code(200);
            echo json_encode(array('message' => 'Record updated successfully'));
            break;
        case 'delete':
            // Validate input data
            if (!isset($input['id'])) {
                http_response_code(400);
                echo json_encode(array('error' => 'Invalid input'));
                exit;
            }
            
            // Sanitize input data
            $id = htmlspecialchars($input['id']);
            
            // Check if record exists
            $stmt = $pdo->prepare('SELECT * FROM سجلات WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $record = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$record) {
                http_response_code(404);
                echo json_encode(array('error' => 'Record not found'));
                exit;
            }
            
            // Delete record
            $stmt = $pdo->prepare('DELETE FROM سجلات WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            http_response_code(200);
            echo json_encode(array('message' => 'Record deleted successfully'));
            break;
        default:
            http_response_code(400);
            echo json_encode(array('error' => 'Invalid action'));
            break;
    }
} else {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid input'));
}