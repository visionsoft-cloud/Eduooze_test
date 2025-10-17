let questions = {};
let currentSection = "logical";
let currentQuestionIndex = 0;
let answers = { logical: [], quant: [], english: [] };
let timer = 60 * 60; // 60 minutes

// Timer
setInterval(() => {
  let minutes = Math.floor(timer / 60);
  let seconds = timer % 60;
  document.getElementById("timer").textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
  if (timer <= 0) submitTest();
  timer--;
}, 1000);

// Load questions
fetch("questions.json")
  .then(res => res.json())
  .then(data => {
    questions = data;
    loadSection("logical");
  });

function loadSection(section) {
  currentSection = section;
  currentQuestionIndex = 0;
  renderQuestion();
  renderNav();
}

function renderQuestion() {
  const q = questions[currentSection][currentQuestionIndex];
  const container = document.getElementById("question-container");
  container.innerHTML = `
    <h5>Question ${q.id}:</h5>
    <p>${q.question}</p>
    ${q.options.map((opt, i) => `
      <div class="form-check">
        <input class="form-check-input" type="radio" name="option" id="opt${i}" 
          ${answers[currentSection][currentQuestionIndex] === i ? "checked" : ""} 
          onclick="selectOption(${i})">
        <label class="form-check-label" for="opt${i}">${opt}</label>
      </div>
    `).join('')}
    <div class="d-flex justify-content-between mt-3">
      <button class="btn btn-secondary" onclick="prevQuestion()">Prev</button>
      <button class="btn btn-primary" onclick="nextQuestion()">Next</button>
    </div>
  `;
}

function renderNav() {
  const nav = document.getElementById("question-nav");
  nav.innerHTML = "";
  questions[currentSection].forEach((q, i) => {
    const btn = document.createElement("button");
    btn.className = "btn btn-sm " + (answers[currentSection][i] !== undefined ? "btn-success" : "btn-outline-secondary");
    btn.textContent = q.id;
    btn.onclick = () => {
      currentQuestionIndex = i;
      renderQuestion();
    };
    nav.appendChild(btn);
  });
}

function selectOption(i) {
  answers[currentSection][currentQuestionIndex] = i;
  renderNav();
}

function nextQuestion() {
  if (currentQuestionIndex < questions[currentSection].length - 1) {
    currentQuestionIndex++;
    renderQuestion();
  }
}

function prevQuestion() {
  if (currentQuestionIndex > 0) {
    currentQuestionIndex--;
    renderQuestion();
  }
}

document.querySelectorAll(".section-btn").forEach(btn => {
  btn.onclick = () => loadSection(btn.dataset.section);
});

document.getElementById("submitBtn").onclick = submitTest;

function submitTest() {
  let result = { logical: 0, quant: 0, english: 0 };
  for (let sec in questions) {
    questions[sec].forEach((q, i) => {
      if (answers[sec][i] === q.answer) result[sec]++;
    });
  }

  // Send to database
  fetch("result.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(result)
  });

  document.body.innerHTML = `
    <div class='container text-center mt-5'>
      <h3>Test Submitted Successfully!</h3>
      <h5>Section-wise Score:</h5>
      <ul class='list-group'>
        <li class='list-group-item'>Logical Reasoning: ${result.logical}</li>
        <li class='list-group-item'>Quantitative Ability: ${result.quant}</li>
        <li class='list-group-item'>English Language: ${result.english}</li>
      </ul>
      <a href='index.html' class='btn btn-primary mt-3'>Restart Test</a>
    </div>
  `;
}
