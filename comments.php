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
    // Get comments for a post with vote info
    $post_id = $_GET['post_id'];
    $sql = "SELECT comments.id, comments.content, comments.created_at, users.username,
            COALESCE(SUM(comment_votes.vote), 0) as score,
            COALESCE((SELECT vote FROM comment_votes WHERE comment_id = comments.id AND user_id = ?), 0) as user_vote
            FROM comments
            JOIN users ON comments.user_id = users.id
            LEFT JOIN comment_votes ON comments.id = comment_votes.comment_id
            WHERE post_id = ?
            GROUP BY comments.id
            ORDER BY score DESC, comments.created_at ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $post_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $comments = [];
    while ($row = $result->fetch_assoc()) {
        $comments[] = $row;
    }
    echo json_encode($comments);
    $stmt->close();
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Add comment
    $data = json_decode(file_get_contents('php://input'), true);
    $post_id = $data['post_id'];
    $content = trim($data['content']);
    if (empty($content)) {
        http_response_code(400);
        echo json_encode(['error' => 'Content required']);
        exit();
    }
    $stmt = $conn->prepare("INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $post_id, $user_id, $content);
    if ($stmt->execute()) {
        echo json_encode(['success' => 'Comment added']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to add comment']);
    }
    $stmt->close();
}

$conn->close();
?>
