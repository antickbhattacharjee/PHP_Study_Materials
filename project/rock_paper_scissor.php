<?php
/**
 * Rock-Paper-Scissors Game
 * Demonstrates basic form handling, array randomisation, and UI generation in PHP.
 */

$userChoice = $computerChoice = $result = "";

// Array mapping options to image URLs
$images = [
    'rock' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/7/7e/Rock-paper-scissors_%28rock%29.png/960px-Rock-paper-scissors_%28rock%29.png?20170424014708',
    'paper' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/a/af/Rock-paper-scissors_%28paper%29.png/960px-Rock-paper-scissors_%28paper%29.png?20170424014840',
    'scissor' => 'https://upload.wikimedia.org/wikipedia/commons/5/5f/Rock-paper-scissors_%28scissors%29.png'
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Get the user's choice from the form
    $userChoice = $_POST['choice'];
    
    // 2. Generate the computer's choice randomly
    $choices = ['rock', 'paper', 'scissor'];
    $computerChoice = $choices[array_rand($choices)];

    // 3. Determine the winner using game logic
    if ($userChoice === $computerChoice) {
        $result = "It's a tie!";
    } elseif (
        ($userChoice === 'rock' && $computerChoice === 'scissor') ||
        ($userChoice === 'paper' && $computerChoice === 'rock') ||
        ($userChoice === 'scissor' && $computerChoice === 'paper')
    ) {
        $result = "You win!";
    } else {
        $result = "You lose!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rock-Paper-Scissors</title>
    <style>
        /* CSS styling for a modern, animated interface */
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #e0eafc, #cfdef3);
            text-align: center;
            padding: 40px;
        }

        .game-container {
            background: white;
            border-radius: 16px;
            padding: 30px;
            display: inline-block;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1s ease;
        }

        h1 {
            font-size: 2.2em;
            margin-bottom: 20px;
            color: #333;
        }

        .options {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin: 20px 0;
        }

        .options button {
            border: none;
            background: none;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .options button:hover {
            transform: scale(1.1);
        }

        .options img {
            width: 100px;
            height: 100px;
            border-radius: 12px;
            border: 2px solid transparent;
        }

        .choices, .result {
            margin-top: 30px;
        }

        .choices img {
            width: 100px;
            height: 100px;
        }

        .result p {
            font-size: 1.5em;
            color: #222;
            font-weight: bold;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="game-container">
    <h1>Rock-Paper-Scissors</h1>
    
    <!-- Game Form -->
    <form method="post">
        <div class="options">
            <!-- Dynamically generate the buttons based on the array -->
            <?php foreach ($images as $key => $img): ?>
                <!-- The 'value' attribute is sent to $_POST['choice'] -->
                <button type="submit" name="choice" value="<?= htmlspecialchars($key) ?>">
                    <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($key) ?>" title="<?= ucfirst(htmlspecialchars($key)) ?>">
                </button>
            <?php endforeach; ?>
        </div>
    </form>

    <!-- Results Section (Only displays after submission) -->
    <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <div class="choices">
            <h2>Your Choice vs Computer</h2>
            <p>You chose:</p>
            <img src="<?= htmlspecialchars($images[$userChoice]) ?>" alt="<?= htmlspecialchars($userChoice) ?>">
            <p>Computer chose:</p>
            <img src="<?= htmlspecialchars($images[$computerChoice]) ?>" alt="<?= htmlspecialchars($computerChoice) ?>">
        </div>
        <div class="result">
            <p><?= htmlspecialchars($result) ?></p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>