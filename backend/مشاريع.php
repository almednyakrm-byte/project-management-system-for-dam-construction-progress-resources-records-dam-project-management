<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Check if input data is valid
if (empty($input)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

// Define database table name
$table_name = 'مشاريع';

// Define allowed fields for CRUD operations
$allowed_fields = ['id', 'name', 'description', 'status'];

// Check if user is admin for edit/deletion operations
if (in_array($_SESSION['user_role'], ['admin'])) {
    // Admin can perform edit/deletion operations
} else {
    // Non-admin users can only view projects
    if (isset($input['action']) && in_array($input['action'], ['edit', 'delete'])) {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
}

// Handle CRUD operations
if (isset($input['action'])) {
    switch ($input['action']) {
        case 'get':
            // Get all projects
            $stmt = $pdo->prepare("SELECT * FROM $table_name");
            $stmt->execute();
            $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($projects);
            break;
        case 'create':
            // Validate and sanitize input data
            $validated_input = [];
            foreach ($allowed_fields as $field) {
                if (isset($input[$field])) {
                    $validated_input[$field] = filter_var($input[$field], FILTER_SANITIZE_STRING);
                }
            }
            // Insert new project
            $stmt = $pdo->prepare("INSERT INTO $table_name (name, description, status) VALUES (:name, :description, :status)");
            $stmt->execute($validated_input);
            http_response_code(201);
            echo json_encode(['message' => 'Project created successfully']);
            break;
        case 'edit':
            // Validate and sanitize input data
            $validated_input = [];
            foreach ($allowed_fields as $field) {
                if (isset($input[$field])) {
                    $validated_input[$field] = filter_var($input[$field], FILTER_SANITIZE_STRING);
                }
            }
            // Update existing project
            $stmt = $pdo->prepare("UPDATE $table_name SET name = :name, description = :description, status = :status WHERE id = :id");
            $stmt->execute(array_merge($validated_input, ['id' => $input['id']]));
            http_response_code(200);
            echo json_encode(['message' => 'Project updated successfully']);
            break;
        case 'delete':
            // Delete project
            $stmt = $pdo->prepare("DELETE FROM $table_name WHERE id = :id");
            $stmt->execute(['id' => $input['id']]);
            http_response_code(200);
            echo json_encode(['message' => 'Project deleted successfully']);
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
            break;
    }
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
}



// Example usage:
// GET all projects
$input = ['action' => 'get'];
$json_input = json_encode($input);
file_put_contents('php://output', $json_input);
http_response_code(200);
header('Content-Type: application/json');

// CREATE new project
$input = ['action' => 'create', 'name' => 'New Project', 'description' => 'This is a new project'];
$json_input = json_encode($input);
file_put_contents('php://output', $json_input);
http_response_code(201);

// EDIT existing project
$input = ['action' => 'edit', 'id' => 1, 'name' => 'Updated Project', 'description' => 'This is an updated project'];
$json_input = json_encode($input);
file_put_contents('php://output', $json_input);
http_response_code(200);

// DELETE project
$input = ['action' => 'delete', 'id' => 1];
$json_input = json_encode($input);
file_put_contents('php://output', $json_input);
http_response_code(200);