<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Create Post - Primus</title>
    <link rel="stylesheet" href="style1.css" />
</head>
<body>
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: loginbutton.php");
    exit();
}
?>
    <header>
        <h1>Primus</h1>
        <nav>
            <a href="page1.php">Home</a>
            <a href="create_post.php">Create Post</a>
            <a href="messages.php">Messages</a>
            <a href="../../Backend/logout.php">Logout</a>
        </nav>
    </header>
    <main>
        <div class="content">
            <form id="postForm">
                <label for="title">Title:</label>
                <input type="text" id="title" required />
                <label for="content">Content:</label>
                <textarea id="content" required></textarea>
                <button type="submit">Post Idea</button>
            </form>
        </div>
        <div class="sidebar">
            <div class="card">
                <h3>Posting Tips</h3>
                <ul>
                    <li>Choose a clear title</li>
                    <li>Provide details</li>
                    <li>Be engaging</li>
                </ul>
            </div>
        </div>
    </main>
    <script>
        document.getElementById('postForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const title = document.getElementById('title').value;
            const content = document.getElementById('content').value;
            const response = await fetch('../../Backend/posts.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ title, content })
            });
            const result = await response.json();
            if (response.ok) {
                alert('Post created!');
                window.location.href = 'page1.php';
            } else {
                alert('Error: ' + result.error);
            }
        });
    </script>
</body>
</html>
