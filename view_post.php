<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>View Post - Primus</title>
    <link rel="stylesheet" href="style1.css" />
</head>
<body>
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: loginbutton.php");
    exit();
}
$post_id = $_GET['id'];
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
            <div id="post">
                <!-- Post will be loaded here -->
            </div>
            <div id="comments">
                <!-- Comments will be loaded here -->
            </div>
            <form id="commentForm">
                <label for="comment">Add Comment:</label>
                <textarea id="comment" required></textarea>
                <button type="submit">Post Comment</button>
            </form>
        </div>
        <div class="sidebar">
            <div class="card">
                <h3>Post Rules</h3>
                <ul>
                    <li>Stay on topic</li>
                    <li>Be constructive</li>
                    <li>Vote thoughtfully</li>
                </ul>
            </div>
        </div>
    </main>
    <script>
        const postId = <?php echo $post_id; ?>;

        async function vote(type, id, voteValue) {
            const response = await fetch('../../Backend/votes.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ type, id, vote: voteValue })
            });
            const result = await response.json();
            if (response.ok) {
                if (type === 'post') loadPost();
                else loadComments();
            }
        }

        async function loadPost() {
            const response = await fetch(`../../Backend/posts.php?id=${postId}`);
            const post = await response.json();
            if (post) {
                const postDiv = document.getElementById('post');
                postDiv.className = 'post';
                const upvoted = post.user_vote === 1 ? 'upvoted' : '';
                const downvoted = post.user_vote === -1 ? 'downvoted' : '';
                postDiv.innerHTML = `
                    <div class="vote">
                        <button class="${upvoted}" onclick="vote('post', ${post.id}, 1)">▲</button>
                        <div class="score">${post.score || 0}</div>
                        <button class="${downvoted}" onclick="vote('post', ${post.id}, -1)">▼</button>
                    </div>
                    <div class="content">
                        <h2>${post.title}</h2>
                        <p>${post.content}</p>
                        <div class="meta">Posted by ${post.username} ${new Date(post.created_at).toLocaleString()}</div>
                    </div>
                `;
            }
        }

        async function loadComments() {
            const response = await fetch(`../../Backend/comments.php?post_id=${postId}`);
            const comments = await response.json();
            const commentsDiv = document.getElementById('comments');
            commentsDiv.innerHTML = '<h3>Comments</h3>';
            comments.forEach(comment => {
                const commentDiv = document.createElement('div');
                commentDiv.className = 'comment';
                const upvoted = comment.user_vote === 1 ? 'upvoted' : '';
                const downvoted = comment.user_vote === -1 ? 'downvoted' : '';
                commentDiv.innerHTML = `
                    <div class="vote">
                        <button class="${upvoted}" onclick="vote('comment', ${comment.id}, 1)">▲</button>
                        <span class="score">${comment.score || 0}</span>
                        <button class="${downvoted}" onclick="vote('comment', ${comment.id}, -1)">▼</button>
                    </div>
                    <div class="content">
                        <p>${comment.content}</p>
                        <div class="meta">By ${comment.username} ${new Date(comment.created_at).toLocaleString()}</div>
                    </div>
                `;
                commentsDiv.appendChild(commentDiv);
            });
        }

        document.getElementById('commentForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const content = document.getElementById('comment').value;
            const response = await fetch('../../Backend/comments.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ post_id: postId, content })
            });
            const result = await response.json();
            if (response.ok) {
                document.getElementById('comment').value = '';
                loadComments();
            } else {
                alert('Error: ' + result.error);
            }
        });

        loadPost();
        loadComments();
    </script>
</body>
</html>
