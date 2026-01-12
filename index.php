<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Programming Helper</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1> AI_HELPER by Isabelle Nyada</h1>
        <p>Paste your code below and select the programming language to get AI feedback.</p>
        <?php if (isset($_SESSION['error'])): ?>
            <p class="error"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></p>
        <?php endif; ?>
        <form action="process.php" method="post">
            <label for="code">Code:</label>
            <textarea id="code" name="code" rows="20" required></textarea>
            <label for="language">Language:</label>
            <select id="language" name="language" required>
                <option value="">Select Language</option>
                <option value="PHP">PHP</option>
                <option value="Python">Python</option>
                <option value="JavaScript">JavaScript</option>
                <option value="C++">C++</option>
                <option value="HTML">HTML</option>
                <option value="HTML/CSS">HTML/CSS</option>
            </select>
            <button type="submit">Analyze Code</button>
        </form>
    </div>
</body>
</html>