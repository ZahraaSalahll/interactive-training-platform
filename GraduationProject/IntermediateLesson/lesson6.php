<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Typing Tutor</title>
    <link rel="stylesheet" href="../css/lesson.css">
</head>
<body>
    <div id="timer"> 05:00</div> 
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
                <a href="../Intermediate.php" id="next-btn">Back to lesson</a>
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
    const timerEl = document.getElementById('timer');
    const keyboardContainer = document.getElementById('keyboard-container');

    // --- اللغة والنص ---
    const lang = localStorage.getItem('typingLang') || 'en';
    let lessonText = "";
    if(lang === 'ar') {
        lessonText ="١ ٢ ٣ ٤ ٥ ٦ ٧ ٨ ٩ ٠في صباح مشمس خرج الطلاب إلى الحديقة للقيام بأنشطة متنوعة.هذا التمرين يركز على الكتابة السريعة مع الحفاظ على الدقة.حاول كتابة كل كلمة بدون أخطاء، وركز على السرعة والدقة معًا.الكتابة المستمرة تساعد على تحسين مهارة الطباعة باستخدام الأصابع بشكل صحيح.تدرّب على استخدام Shift لكتابة الحروف الكبيرة والرموز بشكل صحيح أثناء التمرين.استمر بالكتابة حتى تنتهي المدة المحددة ثلاث دقائق.";
    } else {
        lessonText = "Typing is not just about hitting keys quickly. Accuracy comes first, then speed. Focus on keeping your fingers on the home row and maintaining a steady rhythm. Watch your typing patterns and correct mistakes immediately. Practice each sentence multiple times to build muscle memory. Try different types of text: short sentences, numbers, symbols, and longer paragraphs. Take breaks when needed to avoid fatigue."; 

    }

    // --- توزيع النص على spans ---
    typingDisplay.innerHTML = lessonText.split('').map(char => `<span>${char}</span>`).join('');
    let lessonSpans = typingDisplay.querySelectorAll('span');
    lessonSpans[0].classList.add('current');

    // --- STATE ---
    let currentIndex = 0;
    let errors = 0;
    let typedChars = 0;
    let startTime = null;
    let isFinished = false;
    let countdown;

    // --- تحميل الكيبورد حسب اللغة ---
    const kbFile = lang === 'ar' ? '../KB_ar.html' : '../KB_en.html';
    fetch(kbFile)
        .then(res => res.text())
        .then(html => keyboardContainer.innerHTML = html)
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
        let timeLeft = 300; // 3 دقايق
        timerEl.textContent = "05:00";

        countdown = setInterval(() => {
            if (isFinished) { clearInterval(countdown); return; }

            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            timerEl.textContent = ` ${minutes.toString().padStart(2,'0')}:${seconds.toString().padStart(2,'0')}`;
            timeLeft--;

            if(timeLeft < 0){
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
        if(isFinished) return;

        const pressedKey = e.key;
        const pressedCode = e.code;

        if(['Shift','Control','Alt','Meta','CapsLock','Tab'].includes(pressedKey)){
            if(pressedCode.startsWith('Shift')){
                const shiftKey = document.querySelector(`.k-key[data-key="${pressedCode}"]`);
                shiftKey?.classList.add('active');
                document.addEventListener('keyup', upEvent => {
                    if(upEvent.code === pressedCode){
                        shiftKey?.classList.remove('active');
                    }
                }, { once: true });
            }
            return;
        }

        if([' ','Enter','Backspace'].includes(pressedKey)){
            e.preventDefault();
        }

        if(!startTime){ startTime = new Date(); startTimer(); }

        const expectedChar = lessonSpans[currentIndex].textContent;
        let isCorrect = pressedKey === expectedChar;
        if(pressedCode === 'Enter' && expectedChar.charCodeAt(0) === 10){
            isCorrect = true;
        }

        typedChars++;
        if(isCorrect){
            correctSound.currentTime = 0;
            correctSound.play();
            lessonSpans[currentIndex].classList.add('correct');
            highlightKey(pressedCode,true);
        } else {
            wrongSound.currentTime = 0;
            wrongSound.play();
            errors++;
            lessonSpans[currentIndex].classList.add('wrong');
            highlightKey(pressedCode,false);
        }
         scrollToCurrentChar();
        lessonSpans[currentIndex].classList.remove('current');
        currentIndex++;
        if(currentIndex < lessonSpans.length){
            lessonSpans[currentIndex].classList.add('current');
        } else {
            finishLesson();
        }
    }

    // --- UI FEEDBACK ---
    function highlightKey(code,isCorrect){
        const key = document.querySelector(`.k-key[data-key="${code}"]`);
        if(key){
            key.classList.add(isCorrect?'correct':'wrong');
            setTimeout(()=>{ key.classList.remove('correct','wrong'); },200);
        }
    }

    // --- LESSON COMPLETION ---
    function finishLesson(){
        isFinished = true;
        clearInterval(countdown);
        document.removeEventListener('keydown', handleKeyDown);

        const endTime = new Date();
        const timeTakenSec = (endTime - startTime)/1000;
        const grossWPM = (typedChars/5)/(timeTakenSec/60);
        const accuracy = typedChars>0?((typedChars-errors)/typedChars)*100:0;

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

        postResults(grossWPM,timeTakenSec,accuracy);
    }

    // --- SAVE PROGRESS ---
    function postResults(wpm,time,accuracy){
        const lessonName = 6; 
        const levelName = "Intermediate"; 

        fetch("../save_progress.php",{
            method:"POST",
            headers:{"Content-Type":"application/x-www-form-urlencoded"},
            body:`lesson=${lessonName}&level=${levelName}&wpm=${wpm}&accuracy=${accuracy}&time_sec=${time}`
        })
        .then(res=>res.json())
        .then(data=>console.log("Saved progress:",data))
        .catch(err=>console.error("Error saving progress:",err));
    }

    function scrollToCurrentChar(){
        const currentChar = document.querySelector('#typing-display .current');
        if(currentChar){
            currentChar.scrollIntoView({behavior:'smooth',block:'center'});
        }
    }

    init();
});
</script>

</body>
</html>