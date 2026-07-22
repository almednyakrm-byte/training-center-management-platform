<?php
require_once 'db.php';

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if user is admin
if ($method === 'PUT' || $method === 'DELETE') {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Validate input data
if ($method === 'POST') {
    if (!isset($input['name']) || !isset($input['email']) || !isset($input['phone'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }
}

// Process request
if ($method === 'GET') {
    // Select all coaches
    $stmt = $pdo->prepare('SELECT * FROM coaches');
    $stmt->execute();
    $coaches = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($coaches);
} elseif ($method === 'POST') {
    // Insert new coach
    $name = $pdo->quote($input['name']);
    $email = $pdo->quote($input['email']);
    $phone = $pdo->quote($input['phone']);
    $stmt = $pdo->prepare('INSERT INTO coaches (name, email, phone) VALUES (:name, :email, :phone)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();
    http_response_code(201);
    echo json_encode(array('message' => 'Coach created successfully'));
} elseif ($method === 'GET') {
    // Select coach by ID
    $id = $_GET['id'];
    $stmt = $pdo->prepare('SELECT * FROM coaches WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $coach = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($coach) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($coach);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Coach not found'));
    }
} elseif ($method === 'PUT') {
    // Update coach
    $id = $_GET['id'];
    $name = $pdo->quote($input['name']);
    $email = $pdo->quote($input['email']);
    $phone = $pdo->quote($input['phone']);
    $stmt = $pdo->prepare('UPDATE coaches SET name = :name, email = :email, phone = :phone WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();
    http_response_code(200);
    echo json_encode(array('message' => 'Coach updated successfully'));
} elseif ($method === 'DELETE') {
    // Delete coach
    $id = $_GET['id'];
    $stmt = $pdo->prepare('DELETE FROM coaches WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    echo json_encode(array('message' => 'Coach deleted successfully'));
}