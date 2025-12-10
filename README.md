# Games Collection 🎮

A collection of educational and fun web-based games built with PHP, featuring math games and brain training exercises.

## 🎯 Overview

This project contains a variety of interactive games designed for learning and entertainment. The games are built with PHP and feature a modern, colorful UI using Bootstrap 5.

## 🎲 Available Games

### Math Games 🧮
- **Addition** ➕ - Practice addition with customizable difficulty levels
- **Subtraction** ➖ - Improve subtraction skills
- **Multiplication** ✖️ - Master multiplication tables
- **Division** ➗ - Learn division with whole number answers

### Brain Games 🧠
- **Memory Match** 🧠 - Test your memory with card matching game
- **Pattern Recognition** 🔍 - Identify and complete patterns
- **Word Scramble** 🔤 - Unscramble words with helpful hints

## ✨ Features

- **Player Name Tracking** - Personalized gaming experience
- **Difficulty Levels** - Multiple difficulty options for each game
- **Score Tracking** - Monitor your progress and performance
- **Modern UI** - Beautiful gradient designs and responsive layout
- **Session Management** - Seamless game state management
- **Hints System** - Get help when needed (Word Scramble)
- **Timer & Moves Counter** - Track your performance (Memory Match)

## 🚀 Getting Started

### Prerequisites

- PHP 7.0 or higher
- Web server (Apache, Nginx, or PHP built-in server)
- Modern web browser

### Installation

1. Clone or download this repository
2. Place the files in your web server directory (e.g., `htdocs/games/` for XAMPP)
3. Start your web server
4. Navigate to `index.php` in your browser

### Using PHP Built-in Server

If you don't have a web server configured, you can use PHP's built-in server:

```bash
php -S localhost:8000
```

Then open `http://localhost:8000/index.php` in your browser.

## 📁 Project Structure

```
games/
├── index.php          # Main landing page with game selection
├── game.php           # Math games handler (Addition, Subtraction, Multiplication, Division)
├── memory.php         # Memory Match game
├── pattern.php        # Pattern Recognition game
├── wordscramble.php   # Word Scramble game
└── README.md          # This file
```

## 🎮 How to Play

1. **Start**: Open `index.php` in your web browser
2. **Enter Name**: Type your name in the input field
3. **Choose Game**: Select a game from either Math Games or Brain Games
4. **Select Difficulty**: Choose your preferred difficulty level
5. **Play**: Follow the game-specific instructions
6. **Track Progress**: Monitor your score and performance

### Game-Specific Instructions

#### Math Games
- Select a difficulty level (One Digit, Two Digits, or All Digits)
- Solve the math problems presented
- Enter your answer and submit
- Track your score as you progress

#### Memory Match
- Choose grid size (Easy: 4x4, Medium: 6x6, Hard: 8x8)
- Click cards to flip them and find matching pairs
- Complete the game with the fewest moves and fastest time

#### Pattern Recognition
- Select difficulty (Easy, Medium, Hard)
- Observe the pattern sequence
- Determine what comes next
- Enter your answer (number or emoji)

#### Word Scramble
- Choose word difficulty (Easy: 3-5 letters, Medium: 6-9 letters, Hard: 9+ letters)
- Unscramble the given word
- Use hints if you need help
- Score points for correct answers

## 🛠️ Technologies Used

- **PHP** - Server-side scripting and session management
- **Bootstrap 5** - CSS framework for responsive design
- **Bootstrap Icons** - Icon library
- **Font Awesome** - Additional icons
- **JavaScript** - Client-side interactivity (Memory Match game)
- **HTML5/CSS3** - Modern web standards

## 🎨 Design Features

- Gradient backgrounds for visual appeal
- Responsive design for mobile and desktop
- Smooth animations and transitions
- Color-coded game categories
- User-friendly interface with clear instructions

## 📝 Notes

- Games use PHP sessions to maintain state
- Player names are sanitized for security
- All games support reset functionality
- Scores are tracked per session

## 🔒 Security Considerations

- Input sanitization using `htmlspecialchars()`
- Session-based state management
- No database required (all data stored in sessions)

## 🎯 Future Enhancements

Potential improvements could include:
- High score leaderboard
- User accounts and persistent scores
- More game variations
- Sound effects and animations
- Multiplayer support

## 📄 License

This project is open source and available for educational purposes.

## 👨‍💻 Author

Created as an educational games collection project.

---

Enjoy playing! 🎉 Have fun and learn! 📚

