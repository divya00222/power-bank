<?php
require_once '../../config/config.php';
require_once '../../config/database.php';

header('Content-Type: application/json');

if (!is_logged_in()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check CSRF
    $csrf_token = '';
    
    // Check in JSON body
    $inputJSON = file_get_contents('php://input');
    $input = json_decode($inputJSON, true);
    
    if ($input && isset($input['csrf_token'])) {
        $csrf_token = $input['csrf_token'];
    } elseif (isset($_POST['csrf_token'])) {
        $csrf_token = $_POST['csrf_token'];
    } elseif (isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
        $csrf_token = $_SERVER['HTTP_X_CSRF_TOKEN'];
    }

    if (!verify_csrf($csrf_token)) {
        echo json_encode(['success' => false, 'message' => 'Invalid security token.']);
        exit;
    }

    if ($input) {
        $name = trim($input['name'] ?? '');
        $mobile = trim($input['mobile'] ?? '');
    } else {
        $name = trim($_POST['name'] ?? '');
        $mobile = trim($_POST['mobile'] ?? '');
    }

    if (empty($name) || empty($mobile)) {
        echo json_encode(['success' => false, 'message' => 'Name and Mobile are required.']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE users SET name = ?, mobile = ? WHERE id = ?");
        $stmt->execute([$name, $mobile, $_SESSION['user_id']]);
        
        // Update session
        $_SESSION['user_name'] = $name;
        
        echo json_encode(['success' => true, 'message' => 'Profile updated successfully.']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error occurred.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
