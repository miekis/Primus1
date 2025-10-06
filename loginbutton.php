<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: page1.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - Primus</title>
    <link rel="stylesheet" href="style1.css" />
</head>
<body>
    <a href="https://primakov.school" target="_blank" rel="noopener noreferrer">
        <img src="logo.png" alt="Primus Logo" style="position: fixed; top: 20px; right: 20px; width: 100px; height: auto; filter: brightness(0) saturate(100%) invert(18%) sepia(91%) saturate(7491%) hue-rotate(357deg) brightness(95%) contrast(105%);" />
    </a>
    <div style="position: fixed; top: 20px; left: 50%; transform: translateX(-50%);">
        <a href="page1.php" style="text-decoration: none;">
            <button style="background: rgba(255, 255, 255, 0.1); color: white; border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 10px; padding: 20px 40px; font-size: 24px; cursor: pointer; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">Back to Primus</button>
        </a>
    </div>
    <h1>Login to Primus</h1>
    <form action="http://localhost/Primus/Backend/login.php" method="POST" style="max-width: 400px; margin: 0 auto; background: rgba(255, 255, 255, 0.1); padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
        <label for="username" style="display: block; margin-bottom: 10px; color: white;">Username:</label>
        <input type="text" id="username" name="username" required style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 5px; background: rgba(255, 255, 255, 0.1); color: white;" />
        <label for="password" style="display: block; margin-bottom: 10px; color: white;">Password:</label>
        <input type="password" id="password" name="password" required style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 5px; background: rgba(255, 255, 255, 0.1); color: white;" />
        <button type="submit" style="background: #ff0000; color: white; border: none; border-radius: 10px; padding: 15px; width: 100%; font-size: 18px; cursor: pointer;">Login</button>
    </form>
</body>
</html>
