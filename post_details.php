<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not logged in']);
    exit();
}

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Post ID required']);
    exit();
}

$post_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

try {
    // Get post details
    $stmt = $pdo->prepare("
        SELECT p.id, p.title, p.content, p.created_at, u.username,
               COALESCE(SUM(v.vote), 0) as score,
               COALESCE(uv.vote, 0) as user_vote
        FROM posts p
        JOIN users u ON p.user_id = u.id
        LEFT JOIN votes v ON p.id = v.post_id
        LEFT JOIN votes uv ON p.id = uv.post_id AND uv.user_id = ?
        WHERE p.id = ?
        GROUP BY p.id
    ");
    $stmt->execute([$user_id, $post_id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$post) {
        http_response_code(404);
        echo json_encode(['error' => 'Post not found']);
        exit();
    }

    // Get comments
    $stmt = $pdo->prepare("
        SELECT c.id, c.content, c.created_at, u.username,
               COALESCE(SUM(v.vote), 0) as score,
               COALESCE(uv.vote, 0) as user_vote
        FROM comments c
        JOIN users u ON c.user_id = u.id
        LEFT JOIN comment_votes v ON c.id = v.comment_id
        LEFT JOIN comment_votes uv ON c.id = uv.comment_id AND uv.user_id = ?
        WHERE c.post_id = ?
        GROUP BY c.id
        ORDER BY c.created_at ASC
    ");
    $stmt->execute([$user_id, $post_id]);
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'post' => $post,
        'comments' => $comments
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
?>
