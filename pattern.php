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
    header('Location: pattern.php');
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
$correctAnswer = isset($_SESSION['correctAnswer']) ? $_SESSION['correctAnswer'] : null;
$patternType = isset($_SESSION['patternType']) ? $_SESSION['patternType'] : '';
$patternSequence = isset($_SESSION['patternSequence']) ? $_SESSION['patternSequence'] : [];

if (isset($_POST['answer']) && $correctAnswer !== null) {
    $userAnswer = trim($_POST['answer']);
    // Handle emoji answers - compare directly, for numbers compare as strings
    $isCorrect = false;
    if (is_numeric($correctAnswer)) {
        $isCorrect = (intval($userAnswer) == intval($correctAnswer));
    } else {
        // For emojis, compare directly (trim whitespace)
        $isCorrect = (trim($userAnswer) == trim($correctAnswer));
    }
    
    if ($isCorrect) {
        $score++;
        $feedback = "Correct! 🎉";
        $feedbackClass = "success";
    } else {
        $feedback = "Oops! The correct answer is '$correctAnswer'. Try again! 💪";
        $feedbackClass = "danger";
    }
    $questionNum++;
    $_SESSION['score'] = $score;
    $_SESSION['questionNum'] = $questionNum;
} else {
    $feedback = "";
    $feedbackClass = "";
}

// Show difficulty selection if not set
if (!$difficulty) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Select Difficulty - Pattern Recognition</title>
        
        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="../images/favicon.svg">
        <link rel="alternate icon" href="../images/favicon.ico">
        
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            body {
                background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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
            .btn-medium { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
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
                            <i class="bi bi-search"></i> Select Difficulty Level
                        </h2>
                        <p class="text-center text-muted mb-4">Choose how challenging you want the patterns to be!</p>
                        <form method="POST">
                            <input type="hidden" name="playerName" value="<?php echo $playerName; ?>">
                            <input type="hidden" name="gameType" value="<?php echo $gameType; ?>">
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <button type="submit" name="difficulty" value="easy" class="btn difficulty-btn btn-easy w-100">
                                        <i class="bi bi-1-circle"></i><br>
                                        Easy<br>
                                        <small>Simple patterns</small>
                                    </button>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <button type="submit" name="difficulty" value="medium" class="btn difficulty-btn btn-medium w-100">
                                        <i class="bi bi-2-circle"></i><br>
                                        Medium<br>
                                        <small>Moderate patterns</small>
                                    </button>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <button type="submit" name="difficulty" value="hard" class="btn difficulty-btn btn-hard w-100">
                                        <i class="bi bi-3-circle"></i><br>
                                        Hard<br>
                                        <small>Complex patterns</small>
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

// Generate pattern question
function generatePattern($difficulty) {
    $patterns = [];
    
    if ($difficulty == 'easy') {
        // Simple arithmetic sequences
        $start = rand(1, 10);
        $step = rand(1, 5);
        $sequence = [];
        for ($i = 0; $i < 4; $i++) {
            $sequence[] = $start + ($i * $step);
        }
        $answer = $start + (4 * $step);
        return [
            'type' => 'number',
            'sequence' => $sequence,
            'answer' => $answer,
            'pattern' => 'arithmetic'
        ];
        
    } elseif ($difficulty == 'medium') {
        // Mix of patterns
        $patternTypes = ['arithmetic', 'geometric', 'color', 'shape'];
        $type = $patternTypes[array_rand($patternTypes)];
        
        if ($type == 'arithmetic') {
            $start = rand(5, 20);
            $step = rand(2, 10);
            $sequence = [];
            for ($i = 0; $i < 4; $i++) {
                $sequence[] = $start + ($i * $step);
            }
            $answer = $start + (4 * $step);
            return [
                'type' => 'number',
                'sequence' => $sequence,
                'answer' => $answer,
                'pattern' => 'arithmetic'
            ];
        } elseif ($type == 'geometric') {
            $start = rand(2, 5);
            $multiplier = rand(2, 3);
            $sequence = [];
            $current = $start;
            for ($i = 0; $i < 4; $i++) {
                $sequence[] = $current;
                $current *= $multiplier;
            }
            $answer = $current;
            return [
                'type' => 'number',
                'sequence' => $sequence,
                'answer' => $answer,
                'pattern' => 'geometric'
            ];
        } elseif ($type == 'color') {
            $colors = ['🔴', '🔵', '🟢', '🟡', '🟠', '🟣'];
            $pattern = rand(0, 1); // 0 = ABAB, 1 = ABCABC
            if ($pattern == 0) {
                $sequence = ['🔴', '🔵', '🔴', '🔵'];
                $answer = '🔴';
            } else {
                $sequence = ['🔴', '🔵', '🟢', '🔴'];
                $answer = '🔵';
            }
            return [
                'type' => 'emoji',
                'sequence' => $sequence,
                'answer' => $answer,
                'pattern' => 'color'
            ];
        } else { // shape
            $shapes = ['🔺', '🔶', '🔷', '🔸', '🔹'];
            $pattern = rand(0, 1);
            if ($pattern == 0) {
                $sequence = ['🔺', '🔶', '🔺', '🔶'];
                $answer = '🔺';
            } else {
                $sequence = ['🔷', '🔸', '🔹', '🔷'];
                $answer = '🔸';
            }
            return [
                'type' => 'emoji',
                'sequence' => $sequence,
                'answer' => $answer,
                'pattern' => 'shape'
            ];
        }
        
    } else { // hard
        // Complex patterns
        $patternTypes = ['fibonacci', 'alternating', 'color_complex', 'shape_complex', 'mixed'];
        $type = $patternTypes[array_rand($patternTypes)];
        
        if ($type == 'fibonacci') {
            $sequence = [1, 1, 2, 3];
            $answer = 5;
            return [
                'type' => 'number',
                'sequence' => $sequence,
                'answer' => $answer,
                'pattern' => 'fibonacci'
            ];
        } elseif ($type == 'alternating') {
            $start1 = rand(2, 10);
            $start2 = rand(2, 10);
            $step1 = rand(2, 5);
            $step2 = rand(2, 5);
            $sequence = [$start1, $start2, $start1 + $step1, $start2 + $step2];
            $answer = $start1 + (2 * $step1);
            return [
                'type' => 'number',
                'sequence' => $sequence,
                'answer' => $answer,
                'pattern' => 'alternating'
            ];
        } elseif ($type == 'color_complex') {
            $colors = ['🔴', '🔵', '🟢', '🟡', '🟠', '🟣'];
            $sequence = ['🔴', '🔵', '🟢', '🟡'];
            $answer = '🟠';
            return [
                'type' => 'emoji',
                'sequence' => $sequence,
                'answer' => $answer,
                'pattern' => 'color_complex'
            ];
        } elseif ($type == 'shape_complex') {
            $sequence = ['🔺', '🔶', '🔷', '🔸'];
            $answer = '🔹';
            return [
                'type' => 'emoji',
                'sequence' => $sequence,
                'answer' => $answer,
                'pattern' => 'shape_complex'
            ];
        } else { // mixed
            $sequence = [2, '🔴', 4, '🔵'];
            $answer = 6;
            return [
                'type' => 'mixed',
                'sequence' => $sequence,
                'answer' => $answer,
                'pattern' => 'mixed'
            ];
        }
    }
}

// Generate new question
$pattern = generatePattern($difficulty);
$_SESSION['correctAnswer'] = $pattern['answer'];
$_SESSION['patternType'] = $pattern['type'];
$_SESSION['patternSequence'] = $pattern['sequence'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pattern Recognition - Game</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="../images/favicon.svg">
    <link rel="alternate icon" href="../images/favicon.ico">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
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
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            border-radius: 15px;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        .pattern-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 2rem;
            margin: 2rem 0;
            text-align: center;
        }
        .pattern-sequence {
            font-size: 3rem;
            font-weight: bold;
            margin: 1rem 0;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .pattern-item {
            padding: 0.5rem 1rem;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
        }
        .pattern-question {
            font-size: 4rem;
            margin: 0 1rem;
        }
        .answer-input {
            font-size: 2rem;
            text-align: center;
            padding: 1rem;
            border-radius: 10px;
            border: 3px solid #4facfe;
            width: 200px;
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
        }
        .btn-submit:hover {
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
                            <strong><i class="bi bi-search"></i> Pattern Recognition</strong>
                        </div>
                    </div>
                    
                    <?php if ($feedback): ?>
                    <div class="alert alert-<?php echo $feedbackClass; ?> feedback">
                        <?php echo $feedback; ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="pattern-box">
                        <h3 class="mb-4">Complete the pattern:</h3>
                        <div class="pattern-sequence">
                            <?php 
                            foreach ($pattern['sequence'] as $item) {
                                echo '<span class="pattern-item">' . htmlspecialchars($item) . '</span>';
                            }
                            ?>
                            <span class="pattern-question">?</span>
                        </div>
                    </div>
                    
                    <form method="POST" class="text-center">
                        <div class="mb-4">
                            <label for="answer" class="form-label" style="font-size: 1.2rem;">
                                What comes next?
                            </label>
                            <input type="text" 
                                   name="answer" 
                                   id="answer"
                                   class="form-control answer-input" 
                                   required 
                                   autofocus
                                   placeholder="Enter answer"
                                   autocomplete="off">
                            <?php if ($pattern['type'] == 'emoji'): ?>
                            <small class="text-muted d-block mt-2">Enter the emoji or color/shape name</small>
                            <?php endif; ?>
                        </div>
                        <button type="submit" class="btn btn-submit">
                            <i class="bi bi-check-circle"></i> Submit Answer
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <a href="index.php" class="btn btn-outline-secondary">
                            <i class="bi bi-house"></i> Home
                        </a>
                        <a href="pattern.php?reset=1" class="btn btn-outline-danger">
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

