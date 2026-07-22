<?php

// Start the session to handle user authentication
session_start();

// Import the database connection script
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

// Handle the login request
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the username and password are set
    if (isset($_POST['username']) && isset($_POST['password'])) {
        // Sanitize the input fields to prevent SQL injection
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        // Prepare the SQL query to select the user
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if the user exists
        if ($result->num_rows > 0) {
            // Fetch the user details
            $user = $result->fetch_assoc();

            // Verify the password
            if (password_verify($password, $user['password'])) {
                // If the password is correct, log the user in
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $response = array(
                    'status' => 'logged_in',
                    'user_id' => $user['id'],
                    'username' => $user['username']
                );
                echo json_encode($response);
                exit;
            } else {
                // If the password is incorrect, return an error response
                $response = array(
                    'status' => 'error',
                    'message' => 'Invalid password'
                );
                echo json_encode($response);
                exit;
            }
        } else {
            // If the user does not exist, return an error response
            $response = array(
                'status' => 'error',
                'message' => 'Invalid username or password'
            );
            echo json_encode($response);
            exit;
        }
    } else {
        // If the username or password is missing, return an error response
        $response = array(
            'status' => 'error',
            'message' => 'Missing username or password'
        );
        echo json_encode($response);
        exit;
    }
}

// Handle the registration request
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the username, email, and password are set
    if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
        // Sanitize the input fields to prevent SQL injection
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        // Check if the username is already taken
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // If the username is taken, return an error response
            $response = array(
                'status' => 'error',
                'message' => 'Username already taken'
            );
            echo json_encode($response);
            exit;
        }

        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare the SQL query to insert the new user
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashed_password);
        $stmt->execute();

        // If the user is created successfully, log them in
        $_SESSION['user_id'] = $conn->insert_id;
        $_SESSION['username'] = $username;
        $response = array(
            'status' => 'logged_in',
            'user_id' => $conn->insert_id,
            'username' => $username
        );
        echo json_encode($response);
        exit;
    } else {
        // If the username, email, or password is missing, return an error response
        $response = array(
            'status' => 'error',
            'message' => 'Missing username, email, or password'
        );
        echo json_encode($response);
        exit;
    }
}

// Handle the logout request
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    $response = array(
        'status' => 'logged_out'
    );
    echo json_encode($response);
    exit;
}

// If no action is specified, return a JSON response with the current session status
$response = array(
    'status' => 'logged_out'
);
echo json_encode($response);
exit;