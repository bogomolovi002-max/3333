<?php
require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$fullname = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$format = trim($_POST['format'] ?? '');

if ($fullname === '' || $email === '' || $format === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Заполните имя, почту и формат участия']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Некорректный email']);
    exit;
}

try {
    $db = getDb();

    $userId = $_SESSION['user_id'] ?? null;

    $stmt = $db->prepare('INSERT INTO requests (user_id, room, start_date, payment, status) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$userId, '', '', $format, 'new']);

    echo json_encode(['ok' => true, 'id' => (int)$db->lastInsertId()]);
} catch (PDOException $e) {
    error_log('submit.php DB error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Ошибка базы данных']);
}