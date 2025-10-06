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
    if (isset($_GET['id'])) {
        // Get single post
        $id = $_GET['id'];
        $sql = "SELECT posts.id, posts.title, posts.content, posts.created_at, users.username FROM posts JOIN users ON posts.user_id = users.id WHERE posts.id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $post = $result->fetch_assoc();
        echo json_encode($post);
        $stmt->close();
    } else {
        // Get all posts with vote info
        $sql = "SELECT posts.id, posts.title, posts.content, posts.created_at, users.username,
                COALESCE(SUM(post_votes.vote), 0) as score,
                COALESCE((SELECT vote FROM post_votes WHERE post_id = posts.id AND user_id = ?), 0) as user_vote
                FROM posts
                JOIN users ON posts.user_id = users.id
                LEFT JOIN post_votes ON posts.id = post_votes.post_id
                GROUP BY posts.id
                ORDER BY score DESC, posts.created_at DESC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $posts = [];
        while ($row = $result->fetch_assoc()) {
            $posts[] = $row;
        }
        $stmt->close();
        echo json_encode($posts);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Create new post
    $data = json_decode(file_get_contents('php://input'), true);
    $title = trim($data['title']);
    $content = trim($data['content']);
    if (empty($title) || empty($content)) {
        http_response_code(400);
        echo json_encode(['error' => 'Title and content required']);
        exit();
    }
    $stmt = $conn->prepare("INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $title, $content);
    if ($stmt->execute()) {
        echo json_encode(['success' => 'Post created']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create post']);
    }
    $stmt->close();
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Delete post (only by owner)
    $data = json_decode(file_get_contents('php://input'), true);
    $post_id = $data['id'];
    $stmt = $conn->prepare("DELETE FROM posts WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $post_id, $user_id);
    if ($stmt->execute()) {
        echo json_encode(['success' => 'Post deleted']);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete post']);
    }
    $stmt->close();
}

$conn->close();
?>
