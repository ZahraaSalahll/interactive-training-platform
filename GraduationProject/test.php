<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Typing Tutor</title>
    <style>
        :root {
            --key-size: 50px;
            --key-gap: 6px;
            --key-bg: #484b59ff;
            --key-border: #1c1d24ff;
            --text-color: #f8f9fbff;
            --correct-color: #4CAF50;
            --wrong-color: #f44336;
            --current-bg: #e0e8ff;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #4d4e59ff;
            color: var(--text-color);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }
#typing-display {
  font-family: 'Courier New', Courier, monospace;
  font-size: 1.5rem;
  font-weight: bold;
  letter-spacing: 2px;
  margin: 20px auto;
  padding: 10px 20px; 
  border: 1.5px solid #0f4a6e;
  border-radius: 10px;
  max-width: 700px;
  max-height: 200px;
  text-align: left;
  line-height: 1.6;
  background-color: #fdfdfdee !important;
  color: #636774ff;
  overflow: hidden;
  margin-top: 0px;
  white-space: pre-wrap;
  word-wrap: break-word;
}

        #typing-display span {
            padding: 2px 0;
            border-radius: 2px;
        }

        #typing-display .current {
            background-color: var(--current-bg);
            text-decoration: underline;
        }

        #typing-display .correct {
            color: var(--correct-color);
        }

        #typing-display .wrong {
            color: var(--wrong-color);
            background-color: #ffebee;
        }

        #keyboard-container {
            position: relative;
            margin-top: -20px;
        }


        .keyboard {
            transform: scale(0.8);
            display: flex;
            flex-direction: column;
            gap: var(--key-gap);
            padding: var(--key-gap);
            background-color: #242630ff;
            justify-content: center;
            align-items:center;S
        }

        .k-row {
            display: flex;
            justify-content: center;
            gap: var(--key-gap);
        }

        .k-key {
            height: 55px;
            width: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--key-bg);
            border-bottom-width: 3px;
            border-radius: 5px;
            font-size: 18px;
            font-weight: 500;
            transition: all 0.1s ease-in-out;
            user-select: none;
        }

        .k-key.correct {
            background-color: var(--correct-color);
            color: white;
            border-color: #388E3C;
            transform: scale(1.1);
        }

        .k-key.wrong {
            background-color: var(--wrong-color);
            color: white;
            border-color: #D32F2F;
            transform: scale(1.1);
        }

        .k-key.active {
             background-color: #c1c1c1;
             transform: scale(0.95);
        }

        /* Special key sizes */
        .k-key[data-key="Backspace"],
        .k-key[data-key="Tab"],
        .k-key[data-key="CapsLock"],
        .k-key[data-key="Enter"],
        .k-key[data-key="ShiftLeft"],
        .k-key[data-key="ShiftRight"] { width: auto; padding: 0 15px; }

        .k-key[data-key="Backspace"] { width: 100px; }
        .k-key[data-key="Tab"] { width: 100px; }
        .k-key[data-key="CapsLock"] { width: 92px; }
        .k-key[data-key="Enter"] { width: 92px; }
        .k-key[data-key="ShiftLeft"] { width: 123px; }
        .k-key[data-key="ShiftRight"] { width: 125px; }
        .k-key[data-key="Space"] { width: 925px; }


        #results-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: none; /* Hidden by default */
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        #results-box {
            background: white;
            color: #000000;
            padding: 2rem 3rem;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(31, 30, 30, 0.3);
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        #results-box h2 {
            margin-top: 0;
            font-size: 2rem;
        }

        .stats {
            display: flex;
            justify-content: space-around;
            gap: 2rem;
            margin: 2rem 0;
        }

        .stat-item {
            display: flex;
            flex-direction: column;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: bold;
        }

        .stat-label {
            font-size: 1rem;
            color: #000000ff;
        }
        
        .result-buttons {
            margin-top: 1.5rem;
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .result-buttons button, .result-buttons a {
            padding: 10px 20px;
            font-size: 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.2s;
        }

        .result-buttons button {
            background-color: #1d2228ff;
            color: white;
        }
        .result-buttons button:hover {
            background-color: #0056b3;
        }

        .result-buttons a {
            background-color: #1d2228ff;
            color: white;
        }
        .result-buttons a:hover {
            background-color: #0056b3;
        }
        #timer {
        font-size: 1.5rem;
        font-weight: bold;
        color: #ff5252;
        text-align: right;
        margin-bottom: 0px;
        padding-right: 20px; 
        padding-bottom: 0px;
        }
    </style>
</head>
<body>
    <div id="timer"> 01:00</div> 
    <div id="typing-display"></div>

    <div id="keyboard-container">
      
        <div class="keyboard">
            <div class="k-row">
                <div class="k-key" data-key="Backquote">~ `</div>
                <div class="k-key" data-key="Digit1">! 1</div>
                <div class="k-key" data-key="Digit2">@ 2</div>
                <div class="k-key" data-key="Digit3"># 3</div>
                <div class="k-key" data-key="Digit4">$ 4</div>
                <div class="k-key" data-key="Digit5">% 5</div>
                <div class="k-key" data-key="Digit6">^ 6</div>
                <div class="k-key" data-key="Digit7">& 7</div>
                <div class="k-key" data-key="Digit8">* 8</div>
                <div class="k-key" data-key="Digit9">( 9</div>
                <div class="k-key" data-key="Digit0">) 0</div>
                <div class="k-key" data-key="Minus">_ -</div>
                <div class="k-key" data-key="Equal">+ =</div>
                <div class="k-key" data-key="Backspace">Backspace</div>
            </div>
            <div class="k-row">
                <div class="k-key" data-key="Tab">Tab</div>
                <div class="k-key" data-key="KeyQ">Q</div>
                <div class="k-key" data-key="KeyW">W</div>
                <div class="k-key" data-key="KeyE">E</div>
                <div class="k-key" data-key="KeyR">R</div>
                <div class="k-key" data-key="KeyT">T</div>
                <div class="k-key" data-key="KeyY">Y</div>
                <div class="k-key" data-key="KeyU">U</div>
                <div class="k-key" data-key="KeyI">I</div>
                <div class="k-key" data-key="KeyO">O</div>
                <div class="k-key" data-key="KeyP">P</div>
                <div class="k-key" data-key="BracketLeft">{ [</div>
                <div class="k-key" data-key="BracketRight">} ]</div>
                <div class="k-key" data-key="Backslash">| \</div>
            </div>
            <div class="k-row">
                <div class="k-key" data-key="CapsLock">CapsLock</div>
                <div class="k-key" data-key="KeyA">A</div>
                <div class="k-key" data-key="KeyS">S</div>
                <div class="k-key" data-key="KeyD">D</div>
                <div class="k-key" data-key="KeyF">F</div>
                <div class="k-key" data-key="KeyG">G</div>
                <div class="k-key" data-key="KeyH">H</div>
                <div class="k-key" data-key="KeyJ">J</div>
                <div class="k-key" data-key="KeyK">K</div>
                <div class="k-key" data-key="KeyL">L</div>
                <div class="k-key" data-key="Semicolon">: ;</div>
                <div class="k-key" data-key="Quote">" '</div>
                <div class="k-key" data-key="Enter">Enter</div>
            </div>
            <div class="k-row">
                <div class="k-key" data-key="ShiftLeft">Shift</div>
                <div class="k-key" data-key="KeyZ">Z</div>
                <div class="k-key" data-key="KeyX">X</div>
                <div class="k-key" data-key="KeyC">C</div>
                <div class="k-key" data-key="KeyV">V</div>
                <div class="k-key" data-key="KeyB">B</div>
                <div class="k-key" data-key="KeyN">N</div>
                <div class="k-key" data-key="KeyM">M</div>
                <div class="k-key" data-key="Comma">< ,</div>
                <div class="k-key" data-key="Period">> .</div>
                <div class="k-key" data-key="Slash">? /</div>
                <div class="k-key" data-key="ShiftRight">Shift</div>
            </div>
            <div class="k-row">
                <div class="k-key" data-key="Space"></div>
            </div>
        </div>
    </div>

    <div id="results-screen">
        <div id="results-box">
            <h2>Results</h2>
            <div class="stats">
                <div class="stat-item">
                    <span id="wpm" class="stat-value">0</span>
                    <span class="stat-label">WPM</span>
                </div>
                <div class="stat-item">
                    <span id="accuracy" class="stat-value">0%</span>
                    <span class="stat-label">Accuracy</span>
                </div>
                <div class="stat-item">
                    <span id="time" class="stat-value">0s</span>
                    <span class="stat-label">Time</span>
                </div>
            </div>
            <div class="result-buttons">
                <button id="retry-btn">↺ Retry</button>
                <a href="home.html" id="exit-btn">Exit</a>
            </div>
        </div>
    </div>

    <script>
    const correctSound = new Audio('./sound/correct.wav');
    const wrongSound = new Audio('./sound/wrong.mp3');

    document.addEventListener('DOMContentLoaded', () => {
        // --- DOM ELEMENTS ---
        const typingDisplay = document.getElementById('typing-display');
        const resultsScreen = document.getElementById('results-screen');
        const wpmEl = document.getElementById('wpm');
        const accuracyEl = document.getElementById('accuracy');
        const timeEl = document.getElementById('time');
        const retryBtn = document.getElementById('retry-btn');
        const timerEl = document.getElementById('timer'); // ← ضفنا هذا للساعات

        // --- STATE ---
       const lessonText = "Emma enjoyed reading in the small park near her home. one day she found an old book left on a bench. The pages were filled with notes and drawings from someone she had never met.";

        let currentIndex = 0;
        let errors = 0;
        let typedChars = 0;
        let startTime = null;
        let isFinished = false;
        let lessonSpans;
        let countdown; // ← المؤقت

        // --- INITIALIZATION ---
        function init() {
            currentIndex = 0;
            errors = 0;
            typedChars = 0;
            startTime = null;
            isFinished = false;

            typingDisplay.innerHTML = lessonText.split('').map(char => `<span>${char}</span>`).join('');
            lessonSpans = typingDisplay.querySelectorAll('span');
            lessonSpans[0].classList.add('current');

            resultsScreen.style.display = 'none';

            document.addEventListener('keydown', handleKeyDown);
            retryBtn.addEventListener('click', () => location.reload());

           
        }

        // --- TIMER ---
        function startTimer() {
            if (!timerEl) return;
            let timeLeft = 60; 

            timerEl.textContent = "01:00";

            countdown = setInterval(() => {
                if (isFinished) {
                    clearInterval(countdown);
                    return;
                }

                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;
                timerEl.textContent = ` ${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                timeLeft--;

                if (timeLeft < 0) {
                    clearInterval(countdown);
                    timerEl.textContent = "Time Over ";
                    isFinished = true;
                    document.removeEventListener('keydown', handleKeyDown);
                    finishLesson();
                }
            }, 1000);
        }

        // --- CORE TYPING LOGIC ---
        function handleKeyDown(e) {
            if (isFinished) return;

            const pressedKey = e.key;
            const pressedCode = e.code;

            if (['Shift', 'Control', 'Alt', 'Meta', 'CapsLock', 'Tab'].includes(pressedKey)) {
                if (pressedCode.startsWith('Shift')) {
                    const shiftKey = document.querySelector(`.k-key[data-key="${pressedCode}"]`);
                    shiftKey?.classList.add('active');
                    document.addEventListener('keyup', (upEvent) => {
                        if (upEvent.code === pressedCode) {
                            shiftKey?.classList.remove('active');
                        }
                    }, { once: true });
                }
                return;
            }

            if ([' ', 'Enter', 'Backspace'].includes(pressedKey)) {
                e.preventDefault();
            }

            if (!startTime) {
                startTime = new Date();
                 startTimer(); }
            const expectedChar = lessonSpans[currentIndex].textContent;
            let isCorrect = pressedKey === expectedChar;

            if (pressedCode === 'Enter' && expectedChar.charCodeAt(0) === 10) {
                isCorrect = true;
            }

            typedChars++;

            if (isCorrect) {
                correctSound.currentTime = 0;
                correctSound.play();
                lessonSpans[currentIndex].classList.add('correct');
                highlightKey(pressedCode, true);
            } else {
                wrongSound.currentTime = 0;
                wrongSound.play();
                errors++;
                lessonSpans[currentIndex].classList.add('wrong');
                highlightKey(pressedCode, false);
            }

            scrollToCurrentChar();

            lessonSpans[currentIndex].classList.remove('current');
            currentIndex++;

            if (currentIndex < lessonText.length) {
                lessonSpans[currentIndex].classList.add('current');
            } else {
                finishLesson();
            }
        }

        // --- UI FEEDBACK ---
        function highlightKey(code, isCorrect) {
            const key = document.querySelector(`.k-key[data-key="${code}"]`);
            if (key) {
                key.classList.add(isCorrect ? 'correct' : 'wrong');
                setTimeout(() => {
                    key.classList.remove('correct', 'wrong');
                }, 200);
            }
        }

        // --- LESSON COMPLETION ---
   function finishLesson() {
    isFinished = true;
    clearInterval(countdown);
    document.removeEventListener('keydown', handleKeyDown);

    const endTime = new Date();
    const timeTakenSec = (endTime - startTime) / 1000;
    const grossWPM = (typedChars / 5) / (timeTakenSec / 60);
    const accuracy = typedChars > 0 ? ((typedChars - errors) / typedChars) * 100 : 0;

    wpmEl.textContent = Math.round(grossWPM);
    accuracyEl.textContent = `${accuracy.toFixed(1)}%`;
    timeEl.textContent = `${timeTakenSec.toFixed(1)}s`;

    // ⬅ إضافة تحديد المستوى
 
  let levelText = "";

if (grossWPM < 30) {
    levelText = "Your Level: Beginner";
} else if (grossWPM >= 30 && grossWPM <= 50) {
    levelText = "Your Level: Intermediate";
} else {
    levelText = "Your Level: Advanced";
}


    // ⬅ إضافة رسالة المستوى داخل نتائج الشاشة
    const levelMsg = document.createElement("h3");
    levelMsg.style.marginTop = "15px";
    levelMsg.style.fontSize = "1.5rem";
    levelMsg.style.color = "#1d2228";
    levelMsg.textContent = levelText;
    document.getElementById('results-box').appendChild(levelMsg);

    resultsScreen.style.display = 'flex';
}


       // هنا راح يصير التقدم ويرسلة
       function postResults(wpm, time, accuracy) {
          const lessonName = 1; 
          const levelName = "Test"; 

          fetch("../save_progress.php", {
             method: "POST",
             headers: { "Content-Type": "application/x-www-form-urlencoded" },
             body: `lesson=${lessonName}&level=${levelName}&wpm=${wpm}&accuracy=${accuracy}&time_sec=${time}`
       })
        .then(res => res.json())
        .then(data => {
           console.log(" Saved progress:", data);
        })
        .catch(err => console.error(" Error saving progress:", err));
    }
        

        function scrollToCurrentChar() {
            const currentChar = document.querySelector('#typing-display .current');
            if (currentChar) {
                currentChar.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        init();
    });
</script>
</body>
</html>