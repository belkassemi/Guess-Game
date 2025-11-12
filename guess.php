<?php

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guess Game</title>
    <style>
    </style>
</head>
<body>
    <div class="container">
        <h1>Guess the Number Game</h1>
        <p>Guess a number between 1 and 100</p>
        
        <form method="POST" action="">
            <input type="number" name="guess" min="1" max="100" placeholder="Enter number" required>
            <button type="submit">Guess</button>
        </form>
        
        <?php if (!empty($message)): ?>
            <div class="message <?php 
                if (strpos($message, 'up') !== false) echo 'up';
                elseif (strpos($message, 'down') !== false) echo 'down';
                elseif (strpos($message, 'correct') !== false) echo 'correct';
                else echo 'error';
            ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

