<?php
session_start();

// Age-appropriate word lists by difficulty
$wordLists = [
    'easy' => [
        ['word' => 'cat', 'hint' => 'A furry pet that says meow'],
        ['word' => 'dog', 'hint' => 'A loyal pet that barks'],
        ['word' => 'sun', 'hint' => 'Bright star in the sky'],
        ['word' => 'moon', 'hint' => 'Shines at night'],
        ['word' => 'star', 'hint' => 'Twinkles in the sky'],
        ['word' => 'tree', 'hint' => 'Has leaves and branches'],
        ['word' => 'bird', 'hint' => 'Flies in the sky'],
        ['word' => 'fish', 'hint' => 'Lives in water'],
        ['word' => 'book', 'hint' => 'You read this'],
        ['word' => 'ball', 'hint' => 'You play with this'],
        ['word' => 'car', 'hint' => 'Vehicle with wheels'],
        ['word' => 'house', 'hint' => 'Where you live'],
        ['word' => 'apple', 'hint' => 'Red or green fruit'],
        ['word' => 'happy', 'hint' => 'Feeling good'],
        ['word' => 'water', 'hint' => 'You drink this'],
    ],
    'medium' => [
        ['word' => 'school', 'hint' => 'Where you learn'],
        ['word' => 'friend', 'hint' => 'Someone you like'],
        ['word' => 'garden', 'hint' => 'Where flowers grow'],
        ['word' => 'pencil', 'hint' => 'You write with this'],
        ['word' => 'window', 'hint' => 'You look through this'],
        ['word' => 'butterfly', 'hint' => 'Colorful flying insect'],
        ['word' => 'rainbow', 'hint' => 'Appears after rain'],
        ['word' => 'elephant', 'hint' => 'Big animal with trunk'],
        ['word' => 'dinosaur', 'hint' => 'Extinct giant reptile'],
        ['word' => 'computer', 'hint' => 'Electronic device'],
        ['word' => 'library', 'hint' => 'Place with many books'],
        ['word' => 'teacher', 'hint' => 'Helps you learn'],
        ['word' => 'bicycle', 'hint' => 'Two-wheeled vehicle'],
        ['word' => 'chocolate', 'hint' => 'Sweet brown treat'],
        ['word' => 'adventure', 'hint' => 'Exciting journey'],
    ],
    'hard' => [
        ['word' => 'beautiful', 'hint' => 'Very pretty'],
        ['word' => 'mountain', 'hint' => 'Very tall hill'],
        ['word' => 'ocean', 'hint' => 'Large body of water'],
        ['word' => 'magical', 'hint' => 'Like a fairy tale'],
        ['word' => 'explorer', 'hint' => 'Someone who discovers'],
        ['word' => 'treasure', 'hint' => 'Valuable hidden items'],
        ['word' => 'kingdom', 'hint' => 'Where a king rules'],
        ['word' => 'dragon', 'hint' => 'Mythical fire-breathing creature'],
        ['word' => 'wizard', 'hint' => 'Magical person'],
        ['word' => 'journey', 'hint' => 'Long trip'],
        ['word' => 'mystery', 'hint' => 'Something unknown'],
        ['word' => 'crystal', 'hint' => 'Shiny clear stone'],
        ['word' => 'adventure', 'hint' => 'Exciting experience'],
        ['word' => 'wonderful', 'hint' => 'Amazing and great'],
        ['word' => 'fantastic', 'hint' => 'Really awesome'],
    ]
];

// Get player name and game type from POST
$playerName = isset($_POST['playerName']) ? htmlspecialchars($_POST['playerName']) : '';
$gameType = isset($_POST['gameType']) ? $_POST['gameType'] : '';

// If coming from difficulty selection, get from POST
if (isset($_POST['difficulty'])) {
    $_SESSION['playerName'] = $playerName;
    $_SESSION['gameType'] = $gameType;
    $_SESSION['difficulty'] = $_POST['difficulty'];
    $_SESSION['score'] = 0;
    $_SESSION['questionNum'] = 0;
    header('Location: wordscramble.php');
    exit;
}

// Get from session if available
$playerName = $playerName ?: (isset($_SESSION['playerName']) ? $_SESSION['playerName'] : '');
$gameType = $gameType ?: (isset($_SESSION['gameType']) ? $_SESSION['gameType'] : '');
$difficulty = isset($_SESSION['difficulty']) ? $_SESSION['difficulty'] : '';

// If no game type, redirect to home
if (!$gameType) {
    header('Location: index.php');
    exit;
}

// Handle reset
if (isset($_GET['reset'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Handle answer submission
$score = isset($_SESSION['score']) ? $_SESSION['score'] : 0;
$questionNum = isset($_SESSION['questionNum']) ? $_SESSION['questionNum'] : 0;
$correctWord = isset($_SESSION['correctWord']) ? $_SESSION['correctWord'] : '';
$hint = isset($_SESSION['hint']) ? $_SESSION['hint'] : '';
$scrambledWord = isset($_SESSION['scrambledWord']) ? $_SESSION['scrambledWord'] : '';
$hintUsed = isset($_SESSION['hintUsed']) ? $_SESSION['hintUsed'] : false;

if (isset($_POST['answer'])) {
    $userAnswer = strtolower(trim($_POST['answer']));
    if ($userAnswer == strtolower($correctWord)) {
        $score++;
        $feedback = "Correct! 🎉 Great job!";
        $feedbackClass = "success";
        $questionNum++;
        $_SESSION['score'] = $score;
        $_SESSION['questionNum'] = $questionNum;
        $hintUsed = false; // Reset hint for next question
    } else {
        $feedback = "Not quite! Try again! 💪";
        $feedbackClass = "danger";
    }
} elseif (isset($_POST['showHint'])) {
    $hintUsed = true;
    $_SESSION['hintUsed'] = true;
    $feedback = "";
    $feedbackClass = "";
} else {
    $feedback = "";
    $feedbackClass = "";
    $hintUsed = false;
}

// Show difficulty selection if not set
if (!$difficulty) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Select Difficulty - Word Scramble</title>
        
        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="../images/favicon.svg">
        <link rel="alternate icon" href="../images/favicon.ico">
        
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            body {
                background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
                min-height: 100vh;
                font-family: 'Comic Sans MS', cursive, sans-serif;
            }
            .main-container {
                padding: 2rem 0;
            }
            .game-card {
                background: white;
                border-radius: 20px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.3);
                padding: 2rem;
            }
            .title {
                color: #fff;
                text-align: center;
                font-size: 2.5rem;
                font-weight: bold;
                text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
                margin-bottom: 2rem;
            }
            .difficulty-btn {
                padding: 2rem;
                font-size: 1.5rem;
                border-radius: 15px;
                margin: 0.5rem;
                transition: transform 0.2s;
                border: none;
                color: white;
            }
            .difficulty-btn:hover {
                transform: scale(1.05);
            }
            .btn-easy { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
            .btn-medium { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
            .btn-hard { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        </style>
    </head>
    <body>
        <div class="container main-container">
            <h1 class="title"><i class="fas fa-gamepad"></i> Hello, <?php echo $playerName; ?>! 👋</h1>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="game-card">
                        <h2 class="text-center mb-4">
                            <i class="bi bi-book"></i> Select Difficulty Level
                        </h2>
                        <p class="text-center text-muted mb-4">Choose the word difficulty level!</p>
                        <form method="POST">
                            <input type="hidden" name="playerName" value="<?php echo $playerName; ?>">
                            <input type="hidden" name="gameType" value="<?php echo $gameType; ?>">
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <button type="submit" name="difficulty" value="easy" class="btn difficulty-btn btn-easy w-100">
                                        <i class="bi bi-1-circle"></i><br>
                                        Easy<br>
                                        <small>3-5 letters</small>
                                    </button>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <button type="submit" name="difficulty" value="medium" class="btn difficulty-btn btn-medium w-100">
                                        <i class="bi bi-2-circle"></i><br>
                                        Medium<br>
                                        <small>6-9 letters</small>
                                    </button>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <button type="submit" name="difficulty" value="hard" class="btn difficulty-btn btn-hard w-100">
                                        <i class="bi bi-3-circle"></i><br>
                                        Hard<br>
                                        <small>9+ letters</small>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="text-center mt-4">
                                <a href="index.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left"></i> Back to Home
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
    exit;
}

// Scramble word function
function scrambleWord($word) {
    $letters = str_split($word);
    $scrambled = $letters;
    
    // Keep scrambling until it's different from original
    do {
        shuffle($scrambled);
    } while (implode('', $scrambled) == $word && count($letters) > 1);
    
    return strtoupper(implode('', $scrambled));
}

// Get new word
if (!isset($_SESSION['correctWord']) || isset($_POST['answer']) && strtolower(trim($_POST['answer'])) == strtolower($correctWord)) {
    $wordList = $wordLists[$difficulty];
    $randomWord = $wordList[array_rand($wordList)];
    $correctWord = $randomWord['word'];
    $hint = $randomWord['hint'];
    $scrambledWord = scrambleWord($correctWord);
    
    $_SESSION['correctWord'] = $correctWord;
    $_SESSION['hint'] = $hint;
    $_SESSION['scrambledWord'] = $scrambledWord;
    $_SESSION['hintUsed'] = false;
} else {
    $correctWord = $_SESSION['correctWord'];
    $hint = $_SESSION['hint'];
    $scrambledWord = $_SESSION['scrambledWord'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Word Scramble - Game</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="../images/favicon.svg">
    <link rel="alternate icon" href="../images/favicon.ico">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            min-height: 100vh;
            font-family: 'Comic Sans MS', cursive, sans-serif;
            padding: 2rem 0;
        }
        .game-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            padding: 2rem;
        }
        .score-board {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
            border-radius: 15px;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        .scrambled-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            margin: 2rem 0;
            text-align: center;
        }
        .scrambled-word {
            font-size: 3rem;
            font-weight: bold;
            letter-spacing: 0.5rem;
            margin: 1rem 0;
            font-family: 'Courier New', monospace;
        }
        .hint-box {
            background: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 10px;
            padding: 1rem;
            margin: 1rem 0;
        }
        .answer-input {
            font-size: 1.5rem;
            text-align: center;
            padding: 1rem;
            border-radius: 10px;
            border: 3px solid #43e97b;
            width: 100%;
            max-width: 400px;
            margin: 1rem auto;
        }
        .feedback {
            padding: 1rem;
            border-radius: 10px;
            margin: 1rem 0;
            font-size: 1.2rem;
            text-align: center;
        }
        .btn-submit {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
            padding: 1rem 3rem;
            font-size: 1.5rem;
            border-radius: 15px;
            border: none;
            margin: 0.5rem;
        }
        .btn-submit:hover {
            transform: scale(1.05);
            color: white;
        }
        .btn-hint {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            color: white;
            padding: 0.75rem 2rem;
            font-size: 1.2rem;
            border-radius: 15px;
            border: none;
        }
        .btn-hint:hover {
            transform: scale(1.05);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="game-card">
                    <div class="score-board d-flex justify-content-between align-items-center">
                        <div>
                            <strong><i class="bi bi-person-circle"></i> Player:</strong> <?php echo $playerName; ?>
                        </div>
                        <div>
                            <strong><i class="bi bi-trophy"></i> Score:</strong> <?php echo $score; ?> / <?php echo $questionNum; ?>
                        </div>
                        <div>
                            <strong><i class="bi bi-book"></i> Word Scramble</strong>
                        </div>
                    </div>
                    
                    <?php if ($feedback): ?>
                    <div class="alert alert-<?php echo $feedbackClass; ?> feedback">
                        <?php echo $feedback; ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="scrambled-box">
                        <h3 class="mb-4">Unscramble this word:</h3>
                        <div class="scrambled-word">
                            <?php echo $scrambledWord; ?>
                        </div>
                    </div>
                    
                    <?php if ($hintUsed): ?>
                    <div class="hint-box">
                        <strong><i class="bi bi-lightbulb"></i> Hint:</strong> <?php echo $hint; ?>
                    </div>
                    <?php endif; ?>
                    
                    <form method="POST" class="text-center">
                        <div class="mb-4">
                            <label for="answer" class="form-label" style="font-size: 1.2rem;">
                                What word is this?
                            </label>
                            <input type="text" 
                                   name="answer" 
                                   id="answer"
                                   class="form-control answer-input" 
                                   required 
                                   autofocus
                                   placeholder="Enter the word"
                                   autocomplete="off">
                        </div>
                        
                        <div class="mb-3">
                            <button type="submit" class="btn btn-submit">
                                <i class="bi bi-check-circle"></i> Submit Answer
                            </button>
                            <?php if (!$hintUsed): ?>
                            <button type="submit" name="showHint" value="1" class="btn btn-hint">
                                <i class="bi bi-lightbulb"></i> Show Hint
                            </button>
                            <?php endif; ?>
                        </div>
                    </form>
                    
                    <div class="text-center mt-4">
                        <a href="index.php" class="btn btn-outline-secondary">
                            <i class="bi bi-house"></i> Home
                        </a>
                        <a href="wordscramble.php?reset=1" class="btn btn-outline-danger">
                            <i class="bi bi-arrow-clockwise"></i> Reset Game
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

