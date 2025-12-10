<?php
session_start();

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
    header('Location: game.php');
    exit;
}

// Get from session if available
$playerName = $playerName ?: (isset($_SESSION['playerName']) ? $_SESSION['playerName'] : '');
if ($playerName && !isset($_SESSION['playerName'])) {
    $_SESSION['playerName'] = $playerName;
}
$oldGameType = isset($_SESSION['gameType']) ? $_SESSION['gameType'] : '';
$gameType = $gameType ?: $oldGameType;
if ($gameType && !isset($_SESSION['gameType'])) {
    $_SESSION['gameType'] = $gameType;
}
$difficulty = isset($_SESSION['difficulty']) ? $_SESSION['difficulty'] : '';

// If game type changed, reset everything
if ($gameType && $gameType != $oldGameType) {
    $_SESSION['score'] = 0;
    $_SESSION['questionNum'] = 0;
    $_SESSION['difficulty'] = '';
    $difficulty = '';
}

// If no game type, redirect to home
if (!$gameType) {
    header('Location: index.php');
    exit;
}

// Handle answer submission
$score = isset($_SESSION['score']) ? $_SESSION['score'] : 0;
$questionNum = isset($_SESSION['questionNum']) ? $_SESSION['questionNum'] : 0;
$correctAnswer = isset($_SESSION['correctAnswer']) ? $_SESSION['correctAnswer'] : null;

if (isset($_POST['answer']) && $correctAnswer !== null) {
    $userAnswer = intval($_POST['answer']);
    if ($userAnswer == $correctAnswer) {
        $score++;
        $feedback = "Correct! 🎉";
        $feedbackClass = "success";
    } else {
        $feedback = "Oops! The correct answer is $correctAnswer. Try again! 💪";
        $feedbackClass = "danger";
    }
    $questionNum++;
    $_SESSION['score'] = $score;
    $_SESSION['questionNum'] = $questionNum;
} else {
    $feedback = "";
    $feedbackClass = "";
}

// Generate new question
function generateQuestion($gameType, $difficulty) {
    $question = [];
    
    if ($difficulty == 'one') {
        $min = 1;
        $max = 9;
    } elseif ($difficulty == 'two') {
        $min = 10;
        $max = 99;
    } else { // all
        $min = 1;
        $max = 999;
    }
    
    $num1 = rand($min, $max);
    $num2 = rand($min, $max);
    
    switch ($gameType) {
        case 'addition':
            $question['num1'] = $num1;
            $question['num2'] = $num2;
            $question['operator'] = '+';
            $question['answer'] = $num1 + $num2;
            break;
            
        case 'subtraction':
            // Ensure num1 >= num2 for positive results
            if ($num1 < $num2) {
                $temp = $num1;
                $num1 = $num2;
                $num2 = $temp;
            }
            $question['num1'] = $num1;
            $question['num2'] = $num2;
            $question['operator'] = '-';
            $question['answer'] = $num1 - $num2;
            break;
            
        case 'multiplication':
            // For multiplication, limit range to avoid very large numbers
            if ($difficulty == 'one') {
                $num1 = rand(1, 9);
                $num2 = rand(1, 9);
            } elseif ($difficulty == 'two') {
                $num1 = rand(10, 99);
                $num2 = rand(1, 9);
            } else {
                $num1 = rand(1, 99);
                $num2 = rand(1, 99);
            }
            $question['num1'] = $num1;
            $question['num2'] = $num2;
            $question['operator'] = '×';
            $question['answer'] = $num1 * $num2;
            break;
            
        case 'division':
            // For division, generate numbers that divide evenly
            if ($difficulty == 'one') {
                $num2 = rand(1, 9);
                $quotient = rand(1, 9);
                $num1 = $num2 * $quotient;
            } elseif ($difficulty == 'two') {
                $num2 = rand(2, 12);
                $quotient = rand(1, 9);
                $num1 = $num2 * $quotient;
            } else {
                $num2 = rand(2, 20);
                $quotient = rand(1, 50);
                $num1 = $num2 * $quotient;
            }
            $question['num1'] = $num1;
            $question['num2'] = $num2;
            $question['operator'] = '÷';
            $question['answer'] = $num1 / $num2;
            break;
    }
    
    return $question;
}

// Show difficulty selection if not set
if (!$difficulty) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Select Difficulty - Game</title>
        
        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="../images/favicon.svg">
        <link rel="alternate icon" href="../images/favicon.ico">
        
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            body {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            .btn-one { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
            .btn-two { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
            .btn-all { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        </style>
    </head>
    <body>
        <div class="container main-container">
            <h1 class="title"><i class="fas fa-gamepad"></i> Hello, <?php echo $playerName; ?>! 👋</h1>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="game-card">
                        <h2 class="text-center mb-4">
                            <i class="bi bi-trophy"></i> Select Difficulty Level
                        </h2>
                        <form method="POST">
                            <input type="hidden" name="playerName" value="<?php echo $playerName; ?>">
                            <input type="hidden" name="gameType" value="<?php echo $gameType; ?>">
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <button type="submit" name="difficulty" value="one" class="btn difficulty-btn btn-one w-100">
                                        <i class="bi bi-1-circle"></i><br>
                                        One Digit<br>
                                        <small>(1-9)</small>
                                    </button>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <button type="submit" name="difficulty" value="two" class="btn difficulty-btn btn-two w-100">
                                        <i class="bi bi-2-circle"></i><br>
                                        Two Digits<br>
                                        <small>(10-99)</small>
                                    </button>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <button type="submit" name="difficulty" value="all" class="btn difficulty-btn btn-all w-100">
                                        <i class="bi bi-infinity"></i><br>
                                        All Digits<br>
                                        <small>(Mixed)</small>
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

// Generate new question
$question = generateQuestion($gameType, $difficulty);
$_SESSION['correctAnswer'] = $question['answer'];

// Game titles
$gameTitles = [
    'addition' => '➕ Addition',
    'subtraction' => '➖ Subtraction',
    'multiplication' => '✖️ Multiplication',
    'division' => '➗ Division'
];

$gameTitle = $gameTitles[$gameType];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $gameTitle; ?> - Game</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="../images/favicon.svg">
    <link rel="alternate icon" href="../images/favicon.ico">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        .question-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            margin: 2rem 0;
            text-align: center;
        }
        .question-numbers {
            font-size: 4rem;
            font-weight: bold;
            margin: 1rem 0;
        }
        .operator {
            font-size: 3rem;
            margin: 0 1rem;
        }
        .answer-input {
            font-size: 2rem;
            text-align: center;
            padding: 1rem;
            border-radius: 10px;
            border: 3px solid #667eea;
            width: 200px;
            margin: 1rem auto;
        }
        .score-board {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 1rem;
            margin-bottom: 1rem;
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
        }
        .btn-submit:hover {
            transform: scale(1.05);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container main-container">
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
                            <strong><i class="bi bi-controller"></i> Game:</strong> <?php echo $gameTitle; ?>
                        </div>
                    </div>
                    
                    <?php if ($feedback): ?>
                    <div class="alert alert-<?php echo $feedbackClass; ?> feedback">
                        <?php echo $feedback; ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="question-box">
                        <h3 class="mb-4">Solve this problem:</h3>
                        <div class="question-numbers">
                            <?php echo $question['num1']; ?>
                            <span class="operator"><?php echo $question['operator']; ?></span>
                            <?php echo $question['num2']; ?>
                            <span class="operator">=</span>
                            ?
                        </div>
                    </div>
                    
                    <form method="POST" class="text-center">
                        <div class="mb-4">
                            <input type="number" 
                                   name="answer" 
                                   class="form-control answer-input" 
                                   required 
                                   autofocus
                                   placeholder="?"
                                   autocomplete="off">
                        </div>
                        <button type="submit" class="btn btn-submit">
                            <i class="bi bi-check-circle"></i> Submit Answer
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <a href="index.php" class="btn btn-outline-secondary">
                            <i class="bi bi-house"></i> Home
                        </a>
                        <a href="game.php?reset=1" class="btn btn-outline-danger">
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
<?php
// Handle reset
if (isset($_GET['reset'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}
?>

