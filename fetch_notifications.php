<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['checked']) || $_SESSION['checked'] !== 1) {
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

require_once 'config/db.php';

try {
    // 1. Fetch unread messages count
    $stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'unread'");
    $count = (int)$stmt->fetchColumn();
    
    // 2. Fetch latest unread messages
    $items_stmt = $pdo->query("SELECT id, name, subject, created_at FROM contact_messages WHERE status = 'unread' ORDER BY id DESC LIMIT 5");
    $raw_items = $items_stmt->fetchAll();
    
    $items = [];
    foreach ($raw_items as $msg) {
        $items[] = [
            'title' => "ຂໍ້ຄວາມໃໝ່ຈາກ: " . htmlspecialchars($msg['name']),
            'text' => htmlspecialchars(mb_substr($msg['subject'], 0, 40)) . (mb_strlen($msg['subject']) > 40 ? '...' : ''),
            'link' => "admin_messages.php",
            'icon' => "fas fa-envelope",
            'color' => "text-success"
        ];
    }
    
    // 3. Fetch latest unread message ID (to trigger sound notification)
    $latest_msg_id = 0;
    if ($count > 0) {
        $latest_stmt = $pdo->query("SELECT MAX(id) FROM contact_messages WHERE status = 'unread'");
        $latest_msg_id = (int)$latest_stmt->fetchColumn();
    }
    
    // 4. Fetch maximum created_at timestamp
    $max_time = '';
    if ($count > 0) {
        $max_time_stmt = $pdo->query("SELECT MAX(created_at) FROM contact_messages WHERE status = 'unread'");
        $max_time = $max_time_stmt->fetchColumn() ?: '';
    }
    
    // Output JSON matching what menu_admin.php AJAX expects
    echo json_encode([
        'count' => $count,
        'items' => $items,
        'latest_order_id' => $latest_msg_id, // Map message ID to latest_order_id to leverage the existing sound trigger logic
        'max_time' => $max_time
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'count' => 0,
        'items' => [],
        'latest_order_id' => 0,
        'max_time' => '',
        'debug_error' => $e->getMessage()
    ]);
}
