let jsonFile = 'sbi-mock-1.json'; // Change this to match your file, e.g., 'icici-po-1.json'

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
        // Fallback: You could load a default hardcoded array here if needed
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
    loadQuestion(currentQuestion);
    updateSidebarStats();
}

function loadQuestion(qNum) {
    if (testSubmitted || qNum > totalQuestions) return;
    const q = questions[qNum - 1];
    document.getElementById('questionTitle').textContent = `Question ${qNum}: ${q.type}`;
    document.getElementById('direction').innerHTML = q.direction || ''; // Handle missing direction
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