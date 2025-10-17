<?php
// Start session
// session_start();

// // Check if user is logged in
// if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
//     // If not logged in, redirect to login page
//     header("Location: ../login.php");
//     exit();
// }

// // Optional: You can also restrict inactive sessions (auto logout)
// $inactive = 1800; // 30 minutes
// if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $inactive) {
//     // Session expired
//     session_unset();
//     session_destroy();
//     header("Location: login.php?session=expired");
//     exit();
// }
// $_SESSION['last_activity'] = time(); // Update activity time

// // Assume username is stored in session, e.g., $_SESSION['username']
$username = $_SESSION['username'] ?? 'vikashsingh'; // Fallback
$test_id = 4; // Or get from URL/POST, e.g., $test_id = $_GET['test_id'] ?? 4;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICICI Bank PO Mock Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            display: flex;
            flex-direction: column;
        }
        .header {
            background-color: #007bff;
            color: white;
            padding: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
        }
        .test-info {
            display: flex;
            gap: 20px;
        }
        .sections {
            display: flex;
            background-color: #e9ecef;
            padding: 10px;
            justify-content: space-around;
        }
        .section-tab {
            padding: 10px;
            cursor: pointer;
            border-bottom: 2px solid transparent;
        }
        .section-tab.active {
            border-bottom: 2px solid #007bff;
            font-weight: bold;
        }
        .main-content {
            display: flex;
            flex: 1;
        }
        .question-area {
            flex: 2;
            padding: 20px;
            background-color: white;
        }
        .results-area {
            flex: 2;
            padding: 20px;
            background-color: white;
            text-align: center;
        }
        .sidebar {
            flex: 1;
            background-color: #f8f9fa;
            padding: 20px;
            border-left: 1px solid #dee2e6;
        }
        .question-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .direction {
            margin-bottom: 20px;
            font-style: italic;
        }
        .statements {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #e9ecef;
        }
        .conclusions {
            margin-bottom: 20px;
        }
        .options {
            margin-bottom: 20px;
        }
        .option {
            margin-bottom: 10px;
        }
        .navigation {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .btn-primary {
            background-color: #28a745;
            color: white;
        }
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        .question-nav {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 5px;
        }
        .q-item {
            background-color: white;
            padding: 5px;
            text-align: center;
            border: 1px solid #dee2e6;
            cursor: pointer;
        }
        .q-item.not-visited { background-color: #fff; }
        .q-item.visited { background-color: #e7f3ff; }
        .q-item.marked { background-color: #fff3cd; }
        .q-item.answered { background-color: #d4edda; }
        .q-item.marked-answered { background-color: #ffc107; }
        .submit-btn {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            margin-top: 20px;
            cursor: pointer;
        }
        .score-card {
            background-color: #d4edda;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .instructions {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background-color: #6c757d;
            color: white;
            padding: 5px;
            border-radius: 4px;
        }
        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Eduooze ICICI Bank PO Mock Test - 1</div>
        <div class="test-info">
            <span>Time Left: <span id="timer">00:59:44</span></span>
            <span>Exit Full Screen</span>
        </div>
    </div>
    <div class="sections">
        <div class="section-tab active" onclick="switchSection('logical')">Logical Reasoning</div>
        <div class="section-tab" onclick="switchSection('quant')">Quantitative Ability</div>
        <div class="section-tab" onclick="switchSection('english')">English Language</div>
        <div style="margin-left: auto;">View in: English ▼</div>
    </div>
    <div class="main-content">
        <div class="question-area" id="questionArea">
            <div class="question-header">
                <h3 id="questionTitle">Question 1: Comprehension</h3>
                <div>Time: <span id="qTime">00:14</span> Marks: +1 - 0 <span style="margin-left: 20px;">Report</span></div>
            </div>
            <div class="direction" id="direction">
                <!-- Dynamic -->
            </div>
            <div class="statements" id="statements">
                <!-- Dynamic -->
            </div>
            <div class="conclusions" id="conclusions">
                <!-- Dynamic -->
            </div>
            <div class="options" id="options">
                <!-- Dynamic -->
            </div>
            <div class="navigation">
                <button class="btn btn-secondary" onclick="markForReview()">Mark for Review & Next</button>
                <button class="btn btn-danger" onclick="clearResponse()">Clear Response</button>
                <button class="btn btn-primary" onclick="saveAndNext()">Save & Next</button>
            </div>
            <button class="submit-btn" onclick="submitTest()">SUBMIT TEST</button>
        </div>
        <div class="results-area hidden" id="resultsArea">
            <h2>Test Results</h2>
            <div class="score-card">
                <h3>Score: <span id="totalScore">0</span> / <span id="totalQuestions">20</span></h3>
                <p>Percentage: <span id="percentage">0</span>%</p>
                <p>Correct Answers: <span id="correctCount">0</span></p>
                <p>Incorrect Answers: <span id="incorrectCount">0</span></p>
                <p>Unanswered: <span id="unansweredCount">0</span></p>
            </div>
            <button class="btn btn-primary" onclick="restartTest()">Restart Test</button>
        </div>
        <div class="sidebar">
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span id="attemptedCount">0 Attempted</span> <span id="markedCount">0 Marked</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span id="notVisited" style="color: green;">20 Not Visited</span> <span id="notAnswered" style="color: red;">0 Not Answered</span>
            </div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                <span id="markedAnswered" style="color: orange;">0 Marked & Answered</span>
            </div>
            <strong>Section: Logical Reasoning</strong>
            <div class="question-nav" id="questionNav">
                <!-- Questions 1-20 will be generated by JS -->
            </div>
            <div class="instructions">Instructions</div>
        </div>
    </div>

    <script>
        // Dynamic JSON filename (e.g., based on test_id from PHP or URL)
        const testId = <?php echo $test_id; ?>;
        let jsonFile = 'sbi-mock-1.json'; // e.g., 'icici-po-4.json' - adjust naming as needed

        let questions = []; // Will be loaded dynamically
        let currentQuestion = 1;
        let totalQuestions = 0; // Will be set after loading
        let timerInterval;
        let timeLeft = 59 * 60 + 44; // 59:44 in seconds
        let answers = []; // Will be initialized after loading
        let questionStatus = []; // Will be initialized after loading
        let qTime = 14; // Starting question time
        let testSubmitted = false;

        // Function to load questions from JSON file
        async function loadQuestionsFromJson() {
            try {
                const response = await fetch(jsonFile);
                if (!response.ok) {
                    throw new Error(`Failed to load ${jsonFile}: ${response.statusText}`);
                }
                questions = await response.json();
                totalQuestions = questions.length;
                answers = new Array(totalQuestions + 1).fill(null);
                questionStatus = new Array(totalQuestions + 1).fill('not-visited');
                console.log(`Loaded ${totalQuestions} questions from ${jsonFile}`);
            } catch (error) {
                console.error('Error loading questions:', error);
                alert(`Failed to load test questions from ${jsonFile}. Please check the file path.`);
                // Fallback: Load hardcoded questions if JSON fails (optional)
                // questions = [/* your original hardcoded array */];
                // totalQuestions = questions.length;
                // answers = new Array(totalQuestions + 1).fill(null);
                // questionStatus = new Array(totalQuestions + 1).fill('not-visited');
            }
        }

        // Initialize question navigation (now async)
        async function initQuestions() {
            await loadQuestionsFromJson(); // Wait for questions to load
            const nav = document.getElementById('questionNav');
            nav.innerHTML = ''; // Clear any existing
            for (let i = 1; i <= totalQuestions; i++) {
                const div = document.createElement('div');
                div.className = `q-item ${questionStatus[i]}`;
                div.textContent = i;
                div.onclick = () => goToQuestion(i);
                nav.appendChild(div);
            }
            if (totalQuestions > 0) {
                loadQuestion(currentQuestion);
            }
            updateSidebarStats();
        }

        function loadQuestion(qNum) {
            if (testSubmitted || qNum > totalQuestions || totalQuestions === 0) return;
            const q = questions[qNum - 1];
            document.getElementById('questionTitle').textContent = `Question ${qNum}: ${q.type}`;
            document.getElementById('direction').innerHTML = q.direction || '';
            document.getElementById('statements').innerHTML = `<strong>Statements:</strong><br>` + (q.statements ? q.statements.map(s => s).join('<br>') : '');
            document.getElementById('conclusions').innerHTML = `<strong>Conclusions:</strong><br>` + (q.conclusions && q.conclusions.length > 0 ? q.conclusions.map(c => c).join('<br>') : '');
            const optionsDiv = document.getElementById('options');
            optionsDiv.innerHTML = '';
            if (q.options) {
                q.options.forEach((opt, idx) => {
                    const div = document.createElement('div');
                    div.className = 'option';
                    div.innerHTML = `
                        <input type="radio" id="opt${idx + 1}" name="answer" value="${idx + 1}" ${answers[qNum] === idx + 1 ? 'checked' : ''}>
                        <label for="opt${idx + 1}">${opt}</label>
                    `;
                    optionsDiv.appendChild(div);
                });
            }
            document.getElementById('qTime').textContent = `00:${qTime.toString().padStart(2, '0')}`;
            // Update status to visited
            if (questionStatus[qNum] === 'not-visited') {
                questionStatus[qNum] = 'visited';
                updateQuestionNav();
                updateSidebarStats();
            }
        }

        function updateQuestionNav() {
            const items = document.querySelectorAll('.q-item');
            for (let i = 1; i <= totalQuestions; i++) {
                if (items[i - 1]) {
                    items[i - 1].className = `q-item ${questionStatus[i]}`;
                }
            }
        }

        function goToQuestion(qNum) {
            if (testSubmitted) return;
            saveCurrentAnswer(); // Save before switching
            currentQuestion = qNum;
            loadQuestion(currentQuestion);
            updateSidebarStats();
        }

        function saveCurrentAnswer() {
            const selected = document.querySelector('input[name="answer"]:checked');
            if (selected) {
                answers[currentQuestion] = parseInt(selected.value);
                if (questionStatus[currentQuestion] === 'marked') {
                    questionStatus[currentQuestion] = 'marked-answered';
                } else {
                    questionStatus[currentQuestion] = 'answered';
                }
                updateQuestionNav();
                updateSidebarStats();
            }
        }

        function updateSidebarStats() {
            const attempted = questionStatus.filter(s => s !== 'not-visited').length;
            const marked = questionStatus.filter(s => s === 'marked' || s === 'marked-answered').length;
            const notVisited = totalQuestions - attempted;
            let notAnsweredCount = 0;
            for (let i = 1; i <= totalQuestions; i++) {
                if ((questionStatus[i] === 'visited' || questionStatus[i] === 'marked') && answers[i] === null) {
                    notAnsweredCount++;
                }
            }
            const markedAnsweredCount = questionStatus.filter(s => s === 'marked-answered').length;

            document.getElementById('attemptedCount').textContent = `${attempted} Attempted`;
            document.getElementById('markedCount').textContent = `${marked} Marked`;
            document.getElementById('notVisited').textContent = `${notVisited} Not Visited`;
            document.getElementById('notAnswered').textContent = `${notAnsweredCount} Not Answered`;
            document.getElementById('markedAnswered').textContent = `${markedAnsweredCount} Marked & Answered`;
        }

        function switchSection(section) {
            // Implement section switching - for now, just update active tab
            document.querySelectorAll('.section-tab').forEach(tab => tab.classList.remove('active'));
            event.target.classList.add('active');
            // In a full app, load questions for that section
        }

        function markForReview() {
            saveCurrentAnswer();
            if (questionStatus[currentQuestion] !== 'marked' && questionStatus[currentQuestion] !== 'marked-answered') {
                questionStatus[currentQuestion] = 'marked';
            }
            saveAndNext();
        }

        function clearResponse() {
            answers[currentQuestion] = null;
            document.querySelectorAll('input[name="answer"]').forEach(radio => radio.checked = false);
            if (questionStatus[currentQuestion] === 'answered' || questionStatus[currentQuestion] === 'marked-answered') {
                questionStatus[currentQuestion] = 'visited';
            }
            updateQuestionNav();
            updateSidebarStats();
        }

        function saveAndNext() {
            saveCurrentAnswer();
            updateQuestionNav();
            updateSidebarStats();
            currentQuestion++;
            if (currentQuestion > totalQuestions) {
                currentQuestion = totalQuestions;
                alert('This is the last question.');
            } else {
                loadQuestion(currentQuestion);
            }
        }

        function calculateScore() {
            let correct = 0;
            let unanswered = 0;
            for (let i = 1; i <= totalQuestions; i++) {
                if (answers[i] === questions[i - 1].correctAnswer) {
                    correct++;
                } else if (answers[i] === null) {
                    unanswered++;
                }
            }
            const incorrect = totalQuestions - correct - unanswered;
            const score = correct * 1; // +1 for correct, 0 for others
            const percentage = Math.round((correct / totalQuestions) * 100);
            return { score, correct, incorrect, unanswered, percentage };
        }

        function submitTest() {
            if (testSubmitted) return;
            if (confirm('Are you sure you want to submit the test?')) {
                testSubmitted = true;
                clearInterval(timerInterval);
                const results = calculateScore();
                fetch('save_results.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams({
                        username: '<?php echo $username; ?>',
                        test_id: testId,
                        score: results.score,
                        correct: results.correct,
                        incorrect: results.incorrect,
                        unanswered: results.unanswered,
                        percentage: results.percentage
                    })
                })
                .then(response => response.text())
                .then(data => console.log(data))  // Log success/error
                .catch(error => console.error('Error:', error));
                document.getElementById('totalScore').textContent = results.score;
                document.getElementById('totalQuestions').textContent = totalQuestions;
                document.getElementById('percentage').textContent = results.percentage;
                document.getElementById('correctCount').textContent = results.correct;
                document.getElementById('incorrectCount').textContent = results.incorrect;
                document.getElementById('unansweredCount').textContent = results.unanswered;

                document.getElementById('questionArea').classList.add('hidden');
                document.getElementById('resultsArea').classList.remove('hidden');
            }
        }

        function restartTest() {
            testSubmitted = false;
            currentQuestion = 1;
            answers.fill(null);
            questionStatus.fill('not-visited');
            timeLeft = 59 * 60 + 44;
            document.getElementById('resultsArea').classList.add('hidden');
            document.getElementById('questionArea').classList.remove('hidden');
            initQuestions();
            timerInterval = setInterval(updateTimer, 1000);
            updateTimer();
        }

        function updateTimer() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            document.getElementById('timer').textContent = 
                `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            if (timeLeft > 0) {
                timeLeft--;
            } else {
                clearInterval(timerInterval);
                submitTest(); // Auto submit
            }
        }

        // Start timer and initialize (initQuestions is async)
        timerInterval = setInterval(updateTimer, 1000);
        initQuestions();
        updateTimer();
    </script>
</body>
</html>