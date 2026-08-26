<?php
// includes/functions.php

/**
 * Redirect to a specific path
 */
function redirect($path) {
    header("Location: " . APP_URL . $path);
    exit();
}

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Check if user is admin
 */
function is_admin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Standard JSON Response
 */
function json_response($success, $message, $data = []) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit();
}

/**
 * CSRF Protection
 */
function verify_csrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Sanitize input
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Format currency
 */
function format_money($amount) {
    return CURRENCY . number_format($amount, 2);
}

/**
 * Add a notification for a user
 */
function add_notification($pdo, $user_id, $title, $message, $type = 'info') {
    $stmt = $pdo->prepare("INSERT INTO notifications (user_id, title, message, type) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$user_id, $title, $message, $type]);
}

/**
 * Get pagination data
 */
function get_pagination($pdo, $table, $limit, $page, $where = "", $params = []) {
    $offset = ($page - 1) * $limit;
    
    $count_sql = "SELECT COUNT(*) FROM $table" . ($where ? " WHERE $where" : "");
    $stmt = $pdo->prepare($count_sql);
    $stmt->execute($params);
    $total_items = $stmt->fetchColumn();
    $total_pages = ceil($total_items / $limit);
    
    return [
        'limit' => $limit,
        'offset' => $offset,
        'total_items' => $total_items,
        'total_pages' => $total_pages,
        'current_page' => $page
    ];
}
