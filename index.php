<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game</title>
    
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
            margin-bottom: 2rem;
        }
        .title {
            color: #fff;
            text-align: center;
            font-size: 3rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            margin-bottom: 2rem;
        }
        .game-btn {
            padding: 1.5rem;
            font-size: 1.5rem;
            border-radius: 15px;
            margin: 0.5rem;
            transition: transform 0.2s;
            border: none;
        }
        .game-btn:hover {
            transform: scale(1.05);
        }
        .btn-addition { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .btn-subtraction { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; }
        .btn-multiplication { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; }
        .btn-division { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white; }
        .name-input {
            font-size: 1.2rem;
            padding: 1rem;
            border-radius: 10px;
            border: 3px solid #667eea;
        }
        .emoji {
            font-size: 2rem;
            margin-right: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container main-container">
        <h1 class="title">
            <i class="fas fa-gamepad"></i> Game <i class="bi bi-stars"></i>
        </h1>
        
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="game-card">
                    <div class="mb-4">
                        <label for="playerName" class="form-label" style="font-size: 1.3rem; font-weight: bold;">
                            <i class="bi bi-person-circle"></i> Enter Your Name:
                        </label>
                        <input type="text" 
                               class="form-control name-input" 
                               id="playerName" 
                               name="playerName" 
                               required 
                               placeholder="Type your name here..."
                               autocomplete="off">
                    </div>
                    
                    <!-- Math Games Category -->
                    <div class="mb-4">
                        <h3 class="mb-3" style="color: #667eea; border-bottom: 3px solid #667eea; padding-bottom: 0.5rem;">
                            <i class="bi bi-calculator"></i> Math Games
                        </h3>
                        <form action="game.php" method="POST" class="math-games-form">
                            <input type="hidden" name="playerName" id="mathPlayerName">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <button type="submit" name="gameType" value="addition" class="btn game-btn btn-addition w-100">
                                        <span class="emoji">➕</span> Addition
                                    </button>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <button type="submit" name="gameType" value="subtraction" class="btn game-btn btn-subtraction w-100">
                                        <span class="emoji">➖</span> Subtraction
                                    </button>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <button type="submit" name="gameType" value="multiplication" class="btn game-btn btn-multiplication w-100">
                                        <span class="emoji">✖️</span> Multiplication
                                    </button>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <button type="submit" name="gameType" value="division" class="btn game-btn btn-division w-100">
                                        <span class="emoji">➗</span> Division
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Brain Games Category -->
                    <div class="mb-4">
                        <h3 class="mb-3" style="color: #f5576c; border-bottom: 3px solid #f5576c; padding-bottom: 0.5rem;">
                            <i class="bi bi-lightbulb"></i> Brain Games
                        </h3>
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <form action="memory.php" method="POST" class="brain-games-form d-inline w-100">
                                    <input type="hidden" name="playerName" id="brainPlayerName1">
                                    <button type="submit" name="gameType" value="memory" class="btn game-btn w-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                                        <span class="emoji">🧠</span> Memory Match
                                    </button>
                                </form>
                            </div>
                            <div class="col-md-4 mb-2">
                                <form action="pattern.php" method="POST" class="brain-games-form d-inline w-100">
                                    <input type="hidden" name="playerName" id="brainPlayerName2">
                                    <button type="submit" name="gameType" value="pattern" class="btn game-btn w-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                                        <span class="emoji">🔍</span> Pattern Recognition
                                    </button>
                                </form>
                            </div>
                            <div class="col-md-4 mb-2">
                                <form action="wordscramble.php" method="POST" class="brain-games-form d-inline w-100">
                                    <input type="hidden" name="playerName" id="brainPlayerName3">
                                    <button type="submit" name="gameType" value="wordscramble" class="btn game-btn w-100" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;">
                                        <span class="emoji">🔤</span> Word Scramble
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Update hidden inputs with player name and prevent form submission if name is empty
        const playerNameInput = document.getElementById('playerName');
        const mathPlayerName = document.getElementById('mathPlayerName');
        const brainPlayerName1 = document.getElementById('brainPlayerName1');
        const brainPlayerName2 = document.getElementById('brainPlayerName2');
        const brainPlayerName3 = document.getElementById('brainPlayerName3');
        
        // Update hidden inputs as user types
        playerNameInput.addEventListener('input', function() {
            const name = this.value.trim();
            if (mathPlayerName) mathPlayerName.value = name;
            if (brainPlayerName1) brainPlayerName1.value = name;
            if (brainPlayerName2) brainPlayerName2.value = name;
            if (brainPlayerName3) brainPlayerName3.value = name;
        });
        
        // Update hidden inputs on page load if name is already entered
        if (playerNameInput.value.trim()) {
            const name = playerNameInput.value.trim();
            if (mathPlayerName) mathPlayerName.value = name;
            if (brainPlayerName1) brainPlayerName1.value = name;
            if (brainPlayerName2) brainPlayerName2.value = name;
            if (brainPlayerName3) brainPlayerName3.value = name;
        }
        
        // Prevent form submission if name is empty
        document.querySelectorAll('.math-games-form, .brain-games-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const name = playerNameInput.value.trim();
                if (!name) {
                    e.preventDefault();
                    alert('Please enter your name!');
                    playerNameInput.focus();
                    return false;
                }
                // Ensure the hidden input is updated before submission
                const hiddenInput = this.querySelector('input[type="hidden"][name="playerName"]');
                if (hiddenInput) {
                    hiddenInput.value = name;
                }
            });
        });
    </script>
</body>
</html>

