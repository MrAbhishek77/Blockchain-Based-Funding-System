/**
 * Astitva Perfumes - Fragrance Finder Quiz Engine
 * Matches olfactory profiles to find the user's signature scent
 */

const QUIZ_QUESTIONS = [
    {
        id: 1,
        title: "Which environment awakens your spirit?",
        subtitle: "Select the atmosphere that resonates with your true identity.",
        options: [
            { text: "Nocturnal royal palaces, velvet curtains and sacred resins", score: { 1: 3, 2: 2 } },
            { text: "Dawn gardens drenched in Mediterranean dew and blooming petals", score: { 3: 3 } },
            { text: "Ancient sacred forests, aromatic woods and meditative incense", score: { 4: 3, 2: 2 } },
            { text: "Opulent golden ballroom galas with rare elixirs and 24K grandeur", score: { 5: 3, 1: 1 } }
        ]
    },
    {
        id: 2,
        title: "What is your primary fragrance statement?",
        subtitle: "How do you desire your presence to be remembered?",
        options: [
            { text: "Magnetic, enigmatic and commanding (Leave an unforgettable trail)", score: { 1: 3, 2: 2 } },
            { text: "Regal, sovereign and steeped in timeless heritage", score: { 2: 3, 5: 2 } },
            { text: "Graceful, romantic, ethereal and luminous", score: { 3: 3 } },
            { text: "Understated elegance, tailored, calming and deeply sensual", score: { 4: 3 } }
        ]
    },
    {
        id: 3,
        title: "Which olfactory family do you feel naturally drawn toward?",
        subtitle: "Your instinctual preference for natural raw extractions.",
        options: [
            { text: "Dark Birch, Black Pepper, Bourbon Vanilla & Smoky Leather", score: { 1: 3 } },
            { text: "Wild Agarwood (Oud), Cardamom, Rosewood & Amber", score: { 2: 3 } },
            { text: "Damask Rose, Pink Lychee, Peony & White Musk", score: { 3: 3 } },
            { text: "Mysore Sandalwood, Violet Leaf, Papyrus & Cedarwood", score: { 4: 3 } }
        ]
    }
];

let currentQuestionIndex = 0;
let userScores = { 1: 0, 2: 0, 3: 0, 4: 0, 5: 0 };

function initQuiz() {
    renderQuizQuestion();
}

function renderQuizQuestion() {
    const quizCard = document.getElementById('quiz-question-card');
    const progressEl = document.getElementById('quiz-progress');

    if (!quizCard) return;

    if (currentQuestionIndex >= QUIZ_QUESTIONS.length) {
        showQuizResults();
        return;
    }

    const q = QUIZ_QUESTIONS[currentQuestionIndex];
    if (progressEl) {
        const percent = Math.round(((currentQuestionIndex + 1) / QUIZ_QUESTIONS.length) * 100);
        progressEl.style.width = percent + '%';
    }

    let optionsHtml = '';
    q.options.forEach((opt, idx) => {
        optionsHtml += `
            <div class="quiz-option-card" onclick="selectQuizAnswer(${idx})">
                <span class="quiz-option-dot">✦</span>
                <span class="quiz-option-text">${opt.text}</span>
            </div>
        `;
    });

    quizCard.innerHTML = `
        <div style="font-size:0.75rem; letter-spacing:0.2em; text-transform:uppercase; color:var(--gold-primary); margin-bottom:8px;">
            Step ${currentQuestionIndex + 1} of ${QUIZ_QUESTIONS.length}
        </div>
        <h3 style="font-family:var(--font-serif); font-size:1.8rem; margin-bottom:8px; color:#fff;">${q.title}</h3>
        <p style="font-size:0.9rem; color:var(--text-secondary); margin-bottom:28px;">${q.subtitle}</p>
        <div class="quiz-options-list" style="display:flex; flex-direction:column; gap:12px;">
            ${optionsHtml}
        </div>
    `;
}

function selectQuizAnswer(optionIndex) {
    const selected = QUIZ_QUESTIONS[currentQuestionIndex].options[optionIndex];
    for (const [pid, score] of Object.entries(selected.score)) {
        userScores[pid] = (userScores[pid] || 0) + score;
    }

    currentQuestionIndex++;
    renderQuizQuestion();
}

async function showQuizResults() {
    const quizCard = document.getElementById('quiz-question-card');
    quizCard.innerHTML = '<div style="text-align:center; padding:40px; color:var(--gold-light);">Analyzing your olfactory aura...</div>';

    // Find best match product ID
    let bestPid = 1;
    let maxScore = -1;
    for (const [pid, score] of Object.entries(userScores)) {
        if (score > maxScore) {
            maxScore = score;
            bestPid = pid;
        }
    }

    try {
        const res = await fetch(`api/product_detail.php?id=${bestPid}`);
        const data = await res.json();

        if (data.status === 'success') {
            const p = data.data;
            quizCard.innerHTML = `
                <div style="text-align:center; padding:10px 0;">
                    <div style="color:var(--gold-primary); font-size:0.8rem; letter-spacing:0.25em; text-transform:uppercase; margin-bottom:8px;">
                        ✦ Your Signature Olfactory Identity ✦
                    </div>
                    <h2 style="font-family:var(--font-serif); font-size:2.2rem; margin-bottom:12px; color:#fff;">${p.name}</h2>
                    <p style="color:var(--gold-light); font-size:0.9rem; margin-bottom:20px; font-style:italic;">${p.subtitle}</p>

                    <div style="max-width:280px; margin:0 auto 24px; border-radius:8px; overflow:hidden; border:1px solid var(--border-gold); box-shadow:var(--gold-glow);">
                        <img src="${p.image}" alt="${p.name}" style="width:100%; height:auto;">
                    </div>

                    <p style="font-size:0.92rem; color:var(--text-secondary); max-width:540px; margin:0 auto 24px; line-height:1.6;">
                        ${p.description}
                    </p>

                    <div style="display:flex; justify-content:center; gap:16px; flex-wrap:wrap; margin-bottom:20px;">
                        <a href="product.php?id=${p.id}" class="btn-outline-gold">Inspect Olfactory Pyramid</a>
                        <button onclick="addToBag(${p.id}, '100ml Flacon', 1)" class="btn-gold">
                            Acquire Flacon (${p.formatted_price})
                        </button>
                    </div>

                    <button onclick="resetQuiz()" style="background:none; border:none; color:var(--text-muted); cursor:pointer; font-size:0.8rem; text-decoration:underline;">
                        Restart Fragrance Consultation
                    </button>
                </div>
            `;
        }
    } catch (e) {
        console.error(e);
        quizCard.innerHTML = '<p style="color:#ff6b6b;">Error analyzing fragrance profile.</p>';
    }
}

function resetQuiz() {
    currentQuestionIndex = 0;
    userScores = { 1: 0, 2: 0, 3: 0, 4: 0, 5: 0 };
    renderQuizQuestion();
}

document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('quiz-question-card')) {
        initQuiz();
    }
});
