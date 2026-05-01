<?php
include_once __DIR__ . '/../config/db.php';

function jsonResponse($status, $message, $data = null, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    $response = ['status' => $status, 'message' => $message];

    if ($data !== null) {
        $response['data'] = $data;
    }

    echo json_encode($response);
    exit;
}

function getJsonInput() {
    $raw = trim(file_get_contents('php://input'));
    if ($raw === '') {
        return (object)[];
    }
    $data = json_decode($raw);
    if (json_last_error() !== JSON_ERROR_NONE) {
        jsonResponse('error', 'Invalid JSON payload', null, 400);
    }
    return $data;
}

function sanitizeText($value) {
    if (!is_string($value)) {
        return $value;
    }
    return trim(htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));
}

function sanitizeEmail($email) {
    return filter_var(trim($email), FILTER_VALIDATE_EMAIL);
}

function requireJsonField($obj, $field) {
    if (!isset($obj->$field) || strlen(trim((string)$obj->$field)) === 0) {
        jsonResponse('error', "Missing field: {$field}", null, 422);
    }
    return $obj->$field;
}

function getDbConnection() {
    global $conn;
    if (!isset($conn)) {
        include_once __DIR__ . '/../config/db.php';
    }
    return $conn;
}

function requireAuth() {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['user_id'])) {
        jsonResponse('error', 'Authentication required', null, 401);
    }
    return $_SESSION;
}

function requireRole($requiredRole) {
    $session = requireAuth();
    if (!isset($session['role']) || $session['role'] !== $requiredRole) {
        jsonResponse('error', 'Insufficient privileges', null, 403);
    }
    return $session;
}

function currentUserId() {
    $session = requireAuth();
    return $session['user_id'];
}

function currentUserRole() {
    $session = requireAuth();
    return $session['role'];
}

function currentUserName() {
    $session = requireAuth();
    return $session['name'] ?? '';
}

function buildSeverity($type, $description) {
    $text = strtolower($type . ' ' . $description);
    $riskScore = 10;

    if (strpos($text, 'phishing') !== false || strpos($text, 'credential') !== false || strpos($text, 'spear') !== false) {
        $riskScore = 90;
    } elseif (strpos($text, 'ransomware') !== false || strpos($text, 'trojan') !== false || strpos($text, 'malware') !== false) {
        $riskScore = 75;
    } elseif (strpos($text, 'suspicious') !== false || strpos($text, 'unauthorized') !== false || strpos($text, 'data leak') !== false) {
        $riskScore = 55;
    } elseif (strpos($text, 'brute force') !== false || strpos($text, 'port scan') !== false) {
        $riskScore = 60;
    }

    $severity = 'low';
    if (strpos($text, 'phishing') !== false) {
        $severity = 'high';
    } elseif (strpos($text, 'malware') !== false || strpos($text, 'ransomware') !== false || strpos($text, 'trojan') !== false) {
        $severity = $riskScore >= 80 ? 'high' : 'medium';
    } elseif (strpos($text, 'suspicious') !== false || strpos($text, 'unauthorized') !== false || strpos($text, 'data leak') !== false) {
        $severity = 'medium';
    }

    if ($riskScore >= 80) {
        $severity = 'high';
    }

    return ['severity' => $severity, 'risk_score' => $riskScore];
}
