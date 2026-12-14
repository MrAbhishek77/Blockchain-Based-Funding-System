<?php
/**
 * Astitva Perfumes - Authentication API
 * Methods: GET, POST
 */

header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

$method = $_SERVER['REQUEST_METHOD'];
$db = Database::getConnection();

if ($method === 'GET') {
    $action = $_GET['action'] ?? 'me';
    if ($action === 'me') {
        echo json_encode([
            'status' => 'success',
            'is_logged_in' => isLoggedIn(),
            'user' => currentUser()
        ]);
        exit;
    }
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $action = $input['action'] ?? '';

    switch ($action) {
        case 'login':
            $email = strtolower(trim($input['email'] ?? ''));
            $password = $input['password'] ?? '';

            if (empty($email) || empty($password)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Please provide email and password']);
                exit;
            }

            $stmt = $db->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                loginUser($user);
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Welcome back, ' . htmlspecialchars($user['name']),
                    'user' => [
                        'id' => $user['id'],
                        'name' => $user['name'],
                        'email' => $user['email'],
                        'role' => $user['role']
                    ]
                ]);
            } else {
                http_response_code(401);
                echo json_encode(['status' => 'error', 'message' => 'Invalid email or password']);
            }
            exit;

        case 'register':
            $name = trim($input['name'] ?? '');
            $email = strtolower(trim($input['email'] ?? ''));
            $password = $input['password'] ?? '';
            $phone = trim($input['phone'] ?? '');

            if (empty($name) || empty($email) || empty($password)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Name, email, and password are required']);
                exit;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Please enter a valid email address']);
                exit;
            }

            if (strlen($password) < 6) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Password must be at least 6 characters']);
                exit;
            }

            // Check if email already registered
            $checkStmt = $db->prepare("SELECT id FROM users WHERE email = :email");
            $checkStmt->execute([':email' => $email]);
            if ($checkStmt->fetch()) {
                http_response_code(409);
                echo json_encode(['status' => 'error', 'message' => 'An account with this email already exists']);
                exit;
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insertStmt = $db->prepare("
                INSERT INTO users (name, email, password, phone, role) 
                VALUES (:name, :email, :password, :phone, 'customer')
            ");
            $insertStmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':password' => $hashedPassword,
                ':phone' => $phone
            ]);

            $newUserId = $db->lastInsertId();
            $newUser = [
                'id' => $newUserId,
                'name' => $name,
                'email' => $email,
                'role' => 'customer'
            ];
            loginUser($newUser);

            echo json_encode([
                'status' => 'success',
                'message' => 'Welcome to Astitva Perfumes! Your account has been created.',
                'user' => $newUser
            ]);
            exit;

        case 'logout':
            logoutUser();
            echo json_encode([
                'status' => 'success',
                'message' => 'Successfully signed out'
            ]);
            exit;

        case 'update_profile':
            if (!isLoggedIn()) {
                http_response_code(401);
                echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
                exit;
            }

            $userId = $_SESSION['user_id'];
            $name = trim($input['name'] ?? '');
            $phone = trim($input['phone'] ?? '');
            $address = trim($input['address'] ?? '');
            $city = trim($input['city'] ?? '');
            $state = trim($input['state'] ?? '');
            $pincode = trim($input['pincode'] ?? '');

            $stmt = $db->prepare("
                UPDATE users SET 
                    name = :name, 
                    phone = :phone, 
                    address = :address, 
                    city = :city, 
                    state = :state, 
                    pincode = :pincode 
                WHERE id = :id
            ");
            $stmt->execute([
                ':name' => $name,
                ':phone' => $phone,
                ':address' => $address,
                ':city' => $city,
                ':state' => $state,
                ':pincode' => $pincode,
                ':id' => $userId
            ]);

            $_SESSION['user_name'] = $name;

            echo json_encode([
                'status' => 'success',
                'message' => 'Profile updated successfully'
            ]);
            exit;

        default:
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
            exit;
    }
}
