<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Messages - Primus</title>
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
            <div id="messages">
                <!-- Messages will be loaded here -->
            </div>
            <form id="messageForm">
                <label for="receiver">Send to (username):</label>
                <input type="text" id="receiver" required />
                <label for="message">Message:</label>
                <textarea id="message" required></textarea>
                <button type="submit">Send Message</button>
            </form>
        </div>
        <div class="sidebar">
            <div class="card">
                <h3>Message Tips</h3>
                <ul>
                    <li>Be polite</li>
                    <li>Keep it relevant</li>
                    <li>Respect privacy</li>
                </ul>
            </div>
        </div>
    </main>
    <script>
        async function loadMessages() {
            const response = await fetch('../../Backend/messages.php');
            const messages = await response.json();
            const messagesDiv = document.getElementById('messages');
            messagesDiv.innerHTML = '<h3>Your Messages</h3>';
            messages.forEach(msg => {
                const msgDiv = document.createElement('div');
                msgDiv.className = 'comment'; // Reuse comment style
                msgDiv.innerHTML = `
                    <div class="content">
                        <p>${msg.content}</p>
                        <div class="meta">From ${msg.sender} on ${new Date(msg.created_at).toLocaleString()}</div>
                    </div>
                `;
                messagesDiv.appendChild(msgDiv);
            });
        }
        document.getElementById('messageForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const receiver = document.getElementById('receiver').value;
            const content = document.getElementById('message').value;
            const response = await fetch('../../Backend/messages.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ receiver, content })
            });
            const result = await response.json();
            if (response.ok) {
                document.getElementById('receiver').value = '';
                document.getElementById('message').value = '';
                loadMessages();
            } else {
                alert('Error: ' + result.error);
            }
        });
        loadMessages();
    </script>
</body>
</html>
