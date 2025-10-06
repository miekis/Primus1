<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Get messages for user
    $sql = "SELECT messages.id, messages.content, messages.created_at, users.username AS sender FROM messages JOIN users ON messages.sender_id = users.id WHERE receiver_id = ? ORDER BY messages.created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $messages = [];
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
    echo json_encode($messages);
    $stmt->close();
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Send message
    $data = json_decode(file_get_contents('php://input'), true);
    $receiver_username = trim($data['receiver']);
    $content = trim($data['content']);
    if (empty($receiver_username) || empty($content)) {
        http_response_code(400);
        echo json_encode(['error' => 'Receiver and content required']);
        exit();
    }
    // Get receiver id
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $receiver_username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Receiver not found']);
        $stmt->close();
        exit();
    }
    $row = $result->fetch_assoc();
    $receiver_id = $row['id'];
    $stmt->close();
    // Insert message
    $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $user_id, $receiver_id, $content);
    if ($stmt->execute()) {
        echo json_encode(['success' => 'Message sent']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to send message']);
    }
    $stmt->close();
}

$conn->close();
?>
