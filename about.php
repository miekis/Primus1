<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>About Primus - Modern Social Platform</title>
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
            <a href="page1.php">Home</a>
            <a href="about.php">About</a>
            <?php if ($logged_in): ?>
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
        <div class="content">
            <div class="about-section">
                <h2>About Primus</h2>
                <p>Primus is a modern, dynamic social platform designed for sharing ideas, fostering discussions, and building communities. Inspired by the best social networks, Primus combines the power of Reddit-style voting with Facebook-like interactions.</p>

                <div class="features">
                    <div class="feature-card">
                        <h3>🚀 Share Ideas</h3>
                        <p>Post your thoughts, questions, and insights. Engage with a community that values constructive dialogue.</p>
                    </div>
                    <div class="feature-card">
                        <h3>👍 Vote & Discuss</h3>
                        <p>Upvote great content, downvote what's not helpful. Comment and build on others' ideas.</p>
                    </div>
                    <div class="feature-card">
                        <h3>💬 Connect</h3>
                        <p>Send private messages, follow discussions, and build meaningful connections.</p>
                    </div>
                    <div class="feature-card">
                        <h3>🎨 Modern Design</h3>
                        <p>Enjoy a sleek, responsive interface with glassmorphism effects and smooth animations.</p>
                    </div>
                </div>

                <div class="mission">
                    <h3>Our Mission</h3>
                    <p>To create a social platform that prioritizes quality over quantity, where every voice matters and discussions lead to growth and understanding.</p>
                </div>

                <div class="team">
                    <h3>Built With</h3>
                    <ul>
                        <li>Frontend: HTML, CSS, JavaScript</li>
                        <li>Backend: PHP</li>
                        <li>Database: MySQL</li>
                        <li>Styling: Modern CSS with gradients and animations</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="sidebar">
            <div class="card">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="page1.php">Home Feed</a></li>
                    <li><a href="create_post.php">Create Post</a></li>
                    <li><a href="messages.php">Messages</a></li>
                </ul>
            </div>
            <div class="card">
                <h3>Community Guidelines</h3>
                <ul>
                    <li>Be respectful</li>
                    <li>Stay on topic</li>
                    <li>No spam or harassment</li>
                    <li>Vote thoughtfully</li>
                </ul>
            </div>
        </div>
    </main>
</body>
</html>
