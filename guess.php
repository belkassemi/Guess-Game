<?php
include_once 'function.php';


$message = '';
$game = new guess();


if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['guess'])) {
    $user_guess = $_POST['guess'];
    $message = $game->check_guess($user_guess);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guess Game</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Guess the Number</h1>
        <p>Pick a number between 1 and 100</p>
        
        <form method="POST" action="">
            <input type="number" name="guess" min="1" max="100" placeholder="Your guess" required autofocus>
            <button type="submit">Guess</button>
        </form>
        
        <?php if (!empty($message)) {
            $msgClass = '';
            if (stripos($message, 'up') !== false) $msgClass = 'up';
            elseif (stripos($message, 'down') !== false) $msgClass = 'down';
            elseif (stripos($message, 'correct') !== false) $msgClass = 'correct';
            else $msgClass = 'error';
        ?>
            <div class="message <?php echo $msgClass; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php } ?>
    </div>
</body>
</html>

