<?php
// simple-human-check.php
session_start();

// Generate a new challenge if needed
if (!isset($_SESSION['human_check'])) {
    $a = rand(1, 9);
    $b = rand(1, 9);
    $_SESSION['human_check'] = $a + $b;
    $_SESSION['human_check_a'] = $a;
    $_SESSION['human_check_b'] = $b;
}

// Handle the submitted answer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['answer'])) {
    if ((int)$_POST['answer'] === $_SESSION['human_check']) {
        // ✅ Human – continue with the real form or page
        echo "<h2>Welcome, human!</h2>";
        // Your real content goes here
        exit;
    } else {
        // ❌ Wrong answer – show the form again
        // (You could also unset the session to force a new puzzle)
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Human verification</title>
</head>
<body>
    <h3>Quick check: Are you human?</h3>
    <p><?= $_SESSION['human_check_a'] ?> + <?= $_SESSION['human_check_b'] ?> = ?</p>
    <form method="post">
        <input type="number" name="answer" placeholder="Your answer">
        <button type="submit">Submit</button>
    </form>
</body>
</html>