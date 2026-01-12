<?php
session_start();

if (!isset($_SESSION['code'])) {
    header('Location: index.php');
    exit();
}

$code = $_SESSION['code'];
$language = $_SESSION['language'];
$ai_response = $_SESSION['ai_response'];

// Clear session after displaying
unset($_SESSION['code']);
unset($_SESSION['language']);
unset($_SESSION['ai_response']);

// Parse AI response
$parts = explode('BUGS_FOUND', $ai_response, 2);
$what_it_does = trim(str_replace('WHAT_IT_DOES', '', $parts[0]));
$remaining = $parts[1] ?? '';
$parts2 = explode('IMPROVEMENTS_AND_BEST_PRACTICES', $remaining, 2);
$bugs_found = trim($parts2[0]);
$improvements = trim($parts2[1] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analysis Result</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Analysis Result</h1>
        <div class="result-section">
            <h2>Submitted Code</h2>
            <p><strong>Language:</strong> <?php echo $language; ?></p>
            <pre><?php echo $code; ?></pre>
        </div>
        <div class="result-section">
            <h2>What It Does</h2>
            <p class="typewriter"><?php echo nl2br(htmlspecialchars($what_it_does)); ?></p>
        </div>
        <div class="result-section">
            <h2>Bugs Found</h2>
            <p class="typewriter"><?php echo nl2br(htmlspecialchars($bugs_found)); ?></p>
        </div>
        <div class="result-section">
            <h2>Improvements and Best Practices</h2>
            <p class="typewriter"><?php echo nl2br(htmlspecialchars($improvements)); ?></p>
        </div>
        <div class="actions">
            <button class="button" onclick="window.print()">EXPORT_PDF</button>
            <a href="index.php" class="button">RESTART_SYSTEM</a>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script src="assets/js/typewriter.js"></script>
    <script>
        // Apply typewriter effect
        applyTypewriter('.typewriter', 30);

        // Render markdown if present
        document.querySelectorAll('.typewriter').forEach(el => {
            el.innerHTML = marked.parse(el.textContent);
        });
    </script>
</body>
</html>