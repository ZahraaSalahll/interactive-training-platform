<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Typing Tutor</title>
    <link rel="stylesheet" href="../css/lesson.css">

</head>
<body>
    <div id="timer"> 15:00</div> 
    <div id="typing-display"></div>

    <div id="keyboard-container"></div>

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
                 <a href="../programmrPython.php" id="next-btn">Back to lesson</a>
                <button id="retry-btn">↺ Retry</button>
                <a href="../congratulations.html" id="next-btn">Next ➜</a>

            </div>
        </div>
    </div>

    <script>
    const correctSound = new Audio('../sound/correct.wav');
    const wrongSound = new Audio('../sound/wrong.mp3');

    document.addEventListener('DOMContentLoaded', () => {
        // --- DOM ELEMENTS ---
        const typingDisplay = document.getElementById('typing-display');
        const resultsScreen = document.getElementById('results-screen');
        const wpmEl = document.getElementById('wpm');
        const accuracyEl = document.getElementById('accuracy');
        const timeEl = document.getElementById('time');
        const retryBtn = document.getElementById('retry-btn');
        const timerEl = document.getElementById('timer'); // ← ضفنا هذا للساعات
        const keyboardContainer = document.getElementById('keyboard-container');
        // --- STATE ---
        const lessonText = `class BankAccount:
    def __init__(self, owner, balance=0):
        self.owner = owner
        self.balance = balance
        print(f"Account created for {self.owner} with balance {self.balance}")

    def deposit(self, amount):
        if amount > 0:
            self.balance += amount
            print(f"{self.owner} deposited {amount}. New balance: {self.balance}")
        else:
            print("Invalid deposit amount.")

    def get_balance(self):
        return self.balance

def main():
    account = BankAccount("Ali", 500)
    account.deposit(200)
    account.withdraw(100)
    print(f"Final balance for {account.owner}: {account.get_balance()}")

    another = BankAccount("Sara", 1000)
    another.withdraw(250)
    another.deposit(400)
    print(f"Final balance for {another.owner}: {another.get_balance()}")

if __name__ == "__main__":
    main()
`;

        let currentIndex = 0;
        let errors = 0;
        let typedChars = 0;
        let startTime = null;
        let isFinished = false;
        let lessonSpans;
        let countdown; // ← المؤقت


        
          // استدعاء الكيبورد
        const kbFile = '../KB_en.html'; 
        fetch(kbFile)
           .then(res => res.text())
           .then(html => {
                keyboardContainer.innerHTML = html;
        })
        .catch(err => console.error("Error loading keyboard:", err));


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
            let timeLeft = 900; 

            timerEl.textContent = "15:00";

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
                startTimer();}
             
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
            clearInterval(countdown); // ← نوقف العداد هنا
            document.removeEventListener('keydown', handleKeyDown);

            const endTime = new Date();
            const timeTakenSec = (endTime - startTime) / 1000;
            const grossWPM = (typedChars / 5) / (timeTakenSec / 60);
            const accuracy = typedChars > 0 ? ((typedChars - errors) / typedChars) * 100 : 0;

            wpmEl.textContent = Math.round(grossWPM);
            accuracyEl.textContent = `${accuracy.toFixed(1)}%`;
            timeEl.textContent = `${timeTakenSec.toFixed(1)}s`;

            resultsScreen.style.display = 'flex';
                 // هنا الازرار راح تطلع حسب الشرط
    const resultButtons = document.querySelector('.result-buttons');
    const nextBtns = resultButtons.querySelectorAll('#next-btn');
      // شرط الإعادة (وقت أو أخطاء هواي)
    if (accuracy < 50 || currentIndex < lessonSpans.length) {
        nextBtns.forEach(btn => btn.style.display = 'none');
    } else {
        nextBtns.forEach(btn => btn.style.display = 'inline-block');
    }
            postResults(grossWPM, timeTakenSec, accuracy);
        }
 // هنا راح يصير التقدم ويرسلة
       function postResults(wpm, time, accuracy) {
           const lessonName = 6; 
           const levelName = "Python"; 

           fetch("../save_progress.php", {
             method: "POST",
             headers: { "Content-Type": "application/x-www-form-urlencoded" },
             body: `lesson=${lessonName}&level=${levelName}&wpm=${wpm}&accuracy=${accuracy}&time_sec=${time}`
            
       })
           .then(res => res.json())
           .then(data => {
           console.log("Saved progress:", data);
          })
        .catch(err => console.error("Error saving progress:", err));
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