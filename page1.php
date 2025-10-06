<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Primus</title>
    <link rel="stylesheet" href="style1.css" />
</head>
<body>
<?php
session_start();
$logged_in = isset($_SESSION['user_id']);
?>
    <header>
        <h1>Primus</h1>
        <nav>
            <?php if ($logged_in): ?>
                <a href="page1.php">Home</a>
                <a href="create_post.php">Create Post</a>
                <a href="messages.php">Messages</a>
                <a href="../../Backend/logout.php">Logout</a>
            <?php else: ?>
                <a href="loginbutton.php">Login</a>
                <a href="registerbutton.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <div class="sidebar">
            <div class="sidebar-buttons">
                <?php if ($logged_in): ?>
                    <button onclick="openChatModal()" class="sidebar-btn">💬 Write a Message</button>
                    <a href="create_post.php" class="sidebar-btn">✏️ Create Post</a>
                    <a href="messages.php" class="sidebar-btn">📨 All Messages</a>
                    <a href="../../Backend/logout.php" class="sidebar-btn logout-btn">🚪 Logout</a>
                <?php else: ?>
                    <a href="loginbutton.php" class="sidebar-btn">🔑 Login</a>
                    <a href="registerbutton.php" class="sidebar-btn">📝 Register</a>
                <?php endif; ?>
                <a href="about.php" class="sidebar-btn">ℹ️ About Primus</a>
                <div class="sidebar-btn rules-btn">
                    <strong>Rules:</strong>
                    <ul>
                        <li>Be respectful</li>
                        <li>No spam</li>
                        <li>Upvote good content</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="content">
            <?php if ($logged_in): ?>
                <div id="posts">
                    <!-- Posts will be loaded here -->
                </div>
            <?php else: ?>
                <div class="welcome-section">
                    <h2>Welcome to Primus</h2>
                    <p>Join our community to share ideas, vote on content, and engage in discussions.</p>
                    <div class="auth-buttons">
                        <a href="loginbutton.php" class="btn-primary">Login</a>
                        <a href="registerbutton.php" class="btn-secondary">Register</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Floating Chat Button -->
    <?php if ($logged_in): ?>
        <div id="chatButton" class="chat-button">
            💬
        </div>
    <?php endif; ?>

    <!-- Chat Modal -->
    <div id="chatModal" class="modal">
        <div class="modal-content chat-modal-content">
            <span class="close" onclick="closeChatModal()">&times;</span>
            <h3>Messages</h3>
            <div id="messagesList">
                <!-- Messages will be loaded here -->
            </div>
            <form onsubmit="sendMessage(event)">
                <input type="text" id="messageInput" placeholder="Type a message..." required>
                <button type="submit">Send</button>
            </form>
        </div>
    </div>

    <!-- Post Modal -->
    <div id="postModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closePostModal()">&times;</span>
            <div id="postDetails">
                <!-- Post details will be loaded here -->
            </div>
        </div>
    </div>

    <script>
        async function vote(type, id, voteValue) {
            const response = await fetch('../../Backend/votes.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ type, id, vote: voteValue })
            });
            const result = await response.json();
            if (response.ok) {
                loadPosts();
            }
        }

        async function loadPosts() {
            const response = await fetch('../../Backend/posts.php');
            const posts = await response.json();
            const postsDiv = document.getElementById('posts');
            postsDiv.innerHTML = '';
            posts.forEach(post => {
                const postDiv = document.createElement('div');
                postDiv.className = 'post';
                const upvoted = post.user_vote === 1 ? 'upvoted' : '';
                const downvoted = post.user_vote === -1 ? 'downvoted' : '';
                postDiv.innerHTML = `
                    <div class="vote">
                        <button class="${upvoted}" onclick="vote('post', ${post.id}, 1)">▲</button>
                        <div class="score">${post.score}</div>
                        <button class="${downvoted}" onclick="vote('post', ${post.id}, -1)">▼</button>
                    </div>
                    <div class="content">
                        <h3><a href="#" onclick="openPostModal(${post.id})">${post.title}</a></h3>
                        <p>${post.content}</p>
                        <div class="meta">Posted by ${post.username} ${new Date(post.created_at).toLocaleString()}</div>
                    </div>
                `;
                postsDiv.appendChild(postDiv);
            });
        }

        async function openPostModal(postId) {
            const response = await fetch(`../../Backend/post_details.php?id=${postId}`);
            const data = await response.json();
            if (response.ok) {
                const post = data.post;
                const comments = data.comments;
                const modal = document.getElementById('postModal');
                const detailsDiv = document.getElementById('postDetails');

                const upvoted = post.user_vote === 1 ? 'upvoted' : '';
                const downvoted = post.user_vote === -1 ? 'downvoted' : '';

                let commentsHtml = '';
                comments.forEach(comment => {
                    const cupvoted = comment.user_vote === 1 ? 'upvoted' : '';
                    const cdownvoted = comment.user_vote === -1 ? 'downvoted' : '';
                    commentsHtml += `
                        <div class="comment">
                            <div class="vote">
                                <button class="${cupvoted}" onclick="vote('comment', ${comment.id}, 1)">▲</button>
                                <div class="score">${comment.score}</div>
                                <button class="${cdownvoted}" onclick="vote('comment', ${comment.id}, -1)">▼</button>
                            </div>
                            <div class="content">
                                <p>${comment.content}</p>
                                <div class="meta">Commented by ${comment.username} ${new Date(comment.created_at).toLocaleString()}</div>
                            </div>
                        </div>
                    `;
                });

                detailsDiv.innerHTML = `
                    <div class="post-modal">
                        <div class="vote">
                            <button class="${upvoted}" onclick="vote('post', ${post.id}, 1)">▲</button>
                            <div class="score">${post.score}</div>
                            <button class="${downvoted}" onclick="vote('post', ${post.id}, -1)">▼</button>
                        </div>
                        <div class="content">
                            <h2>${post.title}</h2>
                            <p>${post.content}</p>
                            <div class="meta">Posted by ${post.username} ${new Date(post.created_at).toLocaleString()}</div>
                        </div>
                    </div>
                    <div class="comments-section">
                        <h3>Comments</h3>
                        ${commentsHtml}
                        <form onsubmit="addComment(event, ${postId})">
                            <textarea name="content" placeholder="Add a comment..." required></textarea>
                            <button type="submit">Comment</button>
                        </form>
                    </div>
                `;

                modal.style.display = 'block';
            }
        }

        function closePostModal() {
            document.getElementById('postModal').style.display = 'none';
        }

        async function addComment(event, postId) {
            event.preventDefault();
            const formData = new FormData(event.target);
            const content = formData.get('content');

            const response = await fetch('../../Backend/comments.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ post_id: postId, content })
            });

            if (response.ok) {
                openPostModal(postId); // Reload modal
            }
        }

        // Chat functions
        document.getElementById('chatButton').addEventListener('click', openChatModal);

        async function openChatModal() {
            const modal = document.getElementById('chatModal');
            modal.style.display = 'block';
            loadMessages();
        }

        function closeChatModal() {
            document.getElementById('chatModal').style.display = 'none';
        }

        async function loadMessages() {
            const response = await fetch('../../Backend/messages.php');
            const messages = await response.json();
            const messagesDiv = document.getElementById('messagesList');
            messagesDiv.innerHTML = '';
            messages.forEach(message => {
                const messageDiv = document.createElement('div');
                messageDiv.className = 'message';
                messageDiv.innerHTML = `
                    <strong>${message.sender_username}:</strong> ${message.content}
                    <small>${new Date(message.created_at).toLocaleString()}</small>
                `;
                messagesDiv.appendChild(messageDiv);
            });
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }

        async function sendMessage(event) {
            event.preventDefault();
            const input = document.getElementById('messageInput');
            const content = input.value.trim();
            if (!content) return;

            const response = await fetch('../../Backend/messages.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ content })
            });

            if (response.ok) {
                input.value = '';
                loadMessages();
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const postModal = document.getElementById('postModal');
            const chatModal = document.getElementById('chatModal');
            if (event.target == postModal) {
                postModal.style.display = 'none';
            }
            if (event.target == chatModal) {
                chatModal.style.display = 'none';
            }
        }

        loadPosts();
    </script>
</body>
</html>
