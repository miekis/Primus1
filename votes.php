<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $type = $data['type']; // 'post' or 'comment'
    $id = $data['id']; // post_id or comment_id
    $vote = intval($data['vote']); // 1 or -1

    if (!in_array($type, ['post', 'comment']) || !in_array($vote, [1, -1])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid vote data']);
        exit();
    }

    if ($type === 'post') {
        $table = 'post_votes';
        $id_field = 'post_id';
    } else {
        $table = 'comment_votes';
        $id_field = 'comment_id';
    }

    // Check if user already voted
    $sql = "SELECT id, vote FROM $table WHERE $id_field = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $existing_vote = $result->fetch_assoc();
    $stmt->close();

    if ($existing_vote) {
        if ($existing_vote['vote'] == $vote) {
            // Remove vote if same
            $stmt = $conn->prepare("DELETE FROM $table WHERE id = ?");
            $stmt->bind_param("i", $existing_vote['id']);
            $stmt->execute();
            $stmt->close();
        } else {
            // Update vote
            $stmt = $conn->prepare("UPDATE $table SET vote = ? WHERE id = ?");
            $stmt->bind_param("ii", $vote, $existing_vote['id']);
            $stmt->execute();
            $stmt->close();
        }
    } else {
        // Insert new vote
        $stmt = $conn->prepare("INSERT INTO $table ($id_field, user_id, vote) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $id, $user_id, $vote);
        $stmt->execute();
        $stmt->close();
    }

    // Get updated vote count
    $sql = "SELECT SUM(vote) as score FROM $table WHERE $id_field = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $score = $row['score'] ?: 0;
    $stmt->close();

    // Get user's current vote
    $sql = "SELECT vote FROM $table WHERE $id_field = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_vote = $result->fetch_assoc()['vote'] ?? 0;
    $stmt->close();

    echo json_encode(['score' => $score, 'user_vote' => $user_vote]);
}

$conn->close();
?>
