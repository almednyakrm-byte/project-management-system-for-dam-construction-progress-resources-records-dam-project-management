<?php
// Start the session to store user data
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, send a JSON response with their details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array(
        'status' => 'logged_in',
        'user_id' => $user_id,
        'username' => $username
    );
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Check if the user is trying to register
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'register') {
    // Check if the required fields are present
    if (!isset($_POST['username']) || !isset($_POST['email']) || !isset($_POST['password'])) {
        $response = array(
            'status' => 'error',
            'message' => 'Please fill in all fields'
        );
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Sanitize the input fields
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Check if the username and email are unique
    $query = "SELECT * FROM users WHERE username = :username OR email = :email";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $result = $stmt->fetch();
    if ($result) {
        $response = array(
            'status' => 'error',
            'message' => 'Username or email already taken'
        );
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert the user into the database
    $query = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $hashed_password);
    $stmt->execute();

    // Send a JSON response with the user's details
    $user_id = $pdo->lastInsertId();
    $response = array(
        'status' => 'registered',
        'user_id' => $user_id,
        'username' => $username
    );
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Check if the user is trying to login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'login') {
    // Check if the required fields are present
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        $response = array(
            'status' => 'error',
            'message' => 'Please fill in all fields'
        );
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Sanitize the input fields
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

    // Check if the username and password are correct
    $query = "SELECT * FROM users WHERE username = :username";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $result = $stmt->fetch();
    if (!$result || !password_verify($password, $result['password'])) {
        $response = array(
            'status' => 'error',
            'message' => 'Invalid username or password'
        );
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // Log the user in and send a JSON response with their details
    $_SESSION['user_id'] = $result['id'];
    $_SESSION['username'] = $result['username'];
    $response = array(
        'status' => 'logged_in',
        'user_id' => $_SESSION['user_id'],
        'username' => $_SESSION['username']
    );
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Check if the user is trying to logout
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $_POST['action'] == 'logout') {
    // Log the user out and send a JSON response
    session_destroy();
    $response = array(
        'status' => 'logged_out'
    );
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}
?>