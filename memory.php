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
    $_SESSION['moves'] = 0;
    $_SESSION['startTime'] = time();
    header('Location: memory.php');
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

// Show difficulty selection if not set
if (!$difficulty) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Select Difficulty - Memory Match</title>
        
        <!-- Favicon -->
        <link rel="icon" type="image/svg+xml" href="../images/favicon.svg">
        <link rel="alternate icon" href="../images/favicon.ico">
        
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            body {
                background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
            .btn-medium { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
            .btn-hard { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        </style>
    </head>
    <body>
        <div class="container main-container">
            <h1 class="title"><i class="fas fa-gamepad"></i> Hello, <?php echo $playerName; ?>! 👋</h1>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="game-card">
                        <h2 class="text-center mb-4">
                            <i class="bi bi-brain"></i> Select Difficulty Level
                        </h2>
                        <p class="text-center text-muted mb-4">Choose the grid size for your memory challenge!</p>
                        <form method="POST">
                            <input type="hidden" name="playerName" value="<?php echo $playerName; ?>">
                            <input type="hidden" name="gameType" value="<?php echo $gameType; ?>">
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <button type="submit" name="difficulty" value="easy" class="btn difficulty-btn btn-easy w-100">
                                        <i class="bi bi-1-circle"></i><br>
                                        Easy<br>
                                        <small>4x4 Grid (8 pairs)</small>
                                    </button>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <button type="submit" name="difficulty" value="medium" class="btn difficulty-btn btn-medium w-100">
                                        <i class="bi bi-2-circle"></i><br>
                                        Medium<br>
                                        <small>6x6 Grid (18 pairs)</small>
                                    </button>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <button type="submit" name="difficulty" value="hard" class="btn difficulty-btn btn-hard w-100">
                                        <i class="bi bi-3-circle"></i><br>
                                        Hard<br>
                                        <small>8x8 Grid (32 pairs)</small>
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

// Set grid size based on difficulty
$gridSizes = [
    'easy' => ['size' => 4, 'pairs' => 8],
    'medium' => ['size' => 6, 'pairs' => 18],
    'hard' => ['size' => 8, 'pairs' => 32]
];

$gridSize = $gridSizes[$difficulty]['size'];
$totalPairs = $gridSizes[$difficulty]['pairs'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memory Match - Game</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="../images/favicon.svg">
    <link rel="alternate icon" href="../images/favicon.ico">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            min-height: 100vh;
            font-family: 'Comic Sans MS', cursive, sans-serif;
            padding: 2rem 0;
        }
        .game-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .stats-board {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }
        .memory-grid {
            display: grid;
            gap: 10px;
            margin: 2rem auto;
            max-width: 600px;
        }
        .memory-grid.easy { grid-template-columns: repeat(4, 1fr); }
        .memory-grid.medium { grid-template-columns: repeat(6, 1fr); }
        .memory-grid.hard { grid-template-columns: repeat(8, 1fr); }
        
        .memory-card {
            aspect-ratio: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            cursor: pointer;
            transition: all 0.3s;
            border: 3px solid transparent;
            color: white;
            font-weight: bold;
        }
        .memory-card:hover:not(.flipped):not(.matched) {
            transform: scale(1.05);
            border-color: #fff;
        }
        .memory-card.flipped {
            background: white;
            color: #667eea;
            border-color: #667eea;
        }
        .memory-card.matched {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            cursor: default;
            opacity: 0.7;
        }
        .memory-card .card-back {
            font-size: 3rem;
        }
        .win-modal {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
        }
        @media (max-width: 768px) {
            .memory-card {
                font-size: 1.5rem;
            }
            .memory-card .card-back {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="game-card">
            <div class="stats-board">
                <div class="row text-center">
                    <div class="col-md-4">
                        <strong><i class="bi bi-person-circle"></i> Player:</strong><br>
                        <?php echo $playerName; ?>
                    </div>
                    <div class="col-md-4">
                        <strong><i class="bi bi-arrow-repeat"></i> Moves:</strong><br>
                        <span id="movesCount">0</span>
                    </div>
                    <div class="col-md-4">
                        <strong><i class="bi bi-stopwatch"></i> Time:</strong><br>
                        <span id="timer">0:00</span>
                    </div>
                </div>
            </div>
            
            <h3 class="text-center mb-4">🧠 Memory Match Game</h3>
            <p class="text-center text-muted">Click on cards to flip them and find matching pairs!</p>
            
            <div class="memory-grid <?php echo $difficulty; ?>" id="memoryGrid"></div>
            
            <div class="text-center mt-4">
                <a href="index.php" class="btn btn-outline-secondary">
                    <i class="bi bi-house"></i> Home
                </a>
                <button onclick="location.reload()" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-clockwise"></i> New Game
                </button>
            </div>
        </div>
    </div>

    <!-- Win Modal -->
    <div class="modal fade" id="winModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content win-modal">
                <div class="modal-body">
                    <h2 class="mb-3">🎉 Congratulations! 🎉</h2>
                    <p class="lead">You completed the memory game!</p>
                    <p><strong>Moves:</strong> <span id="finalMoves"></span></p>
                    <p><strong>Time:</strong> <span id="finalTime"></span></p>
                    <div class="mt-4">
                        <button onclick="location.reload()" class="btn btn-primary me-2">
                            <i class="bi bi-arrow-clockwise"></i> Play Again
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="bi bi-house"></i> Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Game configuration
        const gridSize = <?php echo $gridSize; ?>;
        const totalPairs = <?php echo $totalPairs; ?>;
        const difficulty = '<?php echo $difficulty; ?>';
        
        // Game state
        let cards = [];
        let flippedCards = [];
        let matchedPairs = 0;
        let moves = 0;
        let startTime = Date.now();
        let timerInterval;
        let canFlip = true;
        
        // Card symbols - mix of emojis, numbers, and shapes
        const symbols = [
            '🎈', '🎁', '🎂', '🎄', '🎃', '🎆', '🎇', '🎊',
            '⭐', '🌟', '💫', '✨', '🔥', '💎', '🎯', '🎪',
            '🚀', '🚁', '🚗', '🚕', '🚙', '🚌', '🚎', '🏎️',
            '🐶', '🐱', '🐭', '🐹', '🐰', '🦊', '🐻', '🐼',
            '🍎', '🍌', '🍇', '🍊', '🍋', '🍉', '🍓', '🍑',
            '⚽', '🏀', '🏈', '⚾', '🎾', '🏐', '🏉', '🎱',
            '🔴', '🟠', '🟡', '🟢', '🔵', '🟣', '⚫', '⚪',
            '1', '2', '3', '4', '5', '6', '7', '8'
        ];
        
        // Initialize game
        function initGame() {
            // Select symbols for this game
            const selectedSymbols = symbols.slice(0, totalPairs);
            // Create pairs
            const cardValues = [...selectedSymbols, ...selectedSymbols];
            // Shuffle
            shuffleArray(cardValues);
            
            // Create cards
            cards = cardValues.map((symbol, index) => ({
                id: index,
                symbol: symbol,
                flipped: false,
                matched: false
            }));
            
            renderCards();
            startTimer();
        }
        
        // Shuffle array
        function shuffleArray(array) {
            for (let i = array.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [array[i], array[j]] = [array[j], array[i]];
            }
        }
        
        // Render cards
        function renderCards() {
            const grid = document.getElementById('memoryGrid');
            grid.innerHTML = '';
            
            cards.forEach(card => {
                const cardElement = document.createElement('div');
                cardElement.className = 'memory-card';
                if (card.flipped) cardElement.classList.add('flipped');
                if (card.matched) cardElement.classList.add('matched');
                
                if (card.flipped || card.matched) {
                    cardElement.textContent = card.symbol;
                } else {
                    cardElement.innerHTML = '<div class="card-back">?</div>';
                }
                
                cardElement.addEventListener('click', () => flipCard(card.id));
                grid.appendChild(cardElement);
            });
        }
        
        // Flip card
        function flipCard(cardId) {
            if (!canFlip) return;
            
            const card = cards[cardId];
            if (card.flipped || card.matched) return;
            
            // Flip the card
            card.flipped = true;
            flippedCards.push(cardId);
            renderCards();
            
            // Check if two cards are flipped
            if (flippedCards.length === 2) {
                canFlip = false;
                moves++;
                document.getElementById('movesCount').textContent = moves;
                
                const [firstId, secondId] = flippedCards;
                const firstCard = cards[firstId];
                const secondCard = cards[secondId];
                
                if (firstCard.symbol === secondCard.symbol) {
                    // Match found!
                    firstCard.matched = true;
                    secondCard.matched = true;
                    matchedPairs++;
                    
                    flippedCards = [];
                    canFlip = true;
                    
                    // Check if game is complete
                    if (matchedPairs === totalPairs) {
                        setTimeout(() => {
                            endGame();
                        }, 500);
                    }
                } else {
                    // No match, flip back
                    setTimeout(() => {
                        firstCard.flipped = false;
                        secondCard.flipped = false;
                        flippedCards = [];
                        canFlip = true;
                        renderCards();
                    }, 1000);
                }
            }
        }
        
        // Start timer
        function startTimer() {
            timerInterval = setInterval(() => {
                const elapsed = Math.floor((Date.now() - startTime) / 1000);
                const minutes = Math.floor(elapsed / 60);
                const seconds = elapsed % 60;
                document.getElementById('timer').textContent = 
                    `${minutes}:${seconds.toString().padStart(2, '0')}`;
            }, 1000);
        }
        
        // End game
        function endGame() {
            clearInterval(timerInterval);
            const elapsed = Math.floor((Date.now() - startTime) / 1000);
            const minutes = Math.floor(elapsed / 60);
            const seconds = elapsed % 60;
            const timeString = `${minutes}:${seconds.toString().padStart(2, '0')}`;
            
            document.getElementById('finalMoves').textContent = moves;
            document.getElementById('finalTime').textContent = timeString;
            
            const winModal = new bootstrap.Modal(document.getElementById('winModal'));
            winModal.show();
        }
        
        // Initialize game on load
        initGame();
    </script>
</body>
</html>

