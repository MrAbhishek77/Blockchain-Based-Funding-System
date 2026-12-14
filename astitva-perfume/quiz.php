<?php
/**
 * Astitva Perfumes - Interactive Scent Finder Quiz
 */
$pageTitle = 'Olfactory Profiler — Find Your Signature Scent';
require_once __DIR__ . '/includes/header.php';
?>

<div style="background: radial-gradient(circle at 50% 50%, rgba(212, 175, 55, 0.12) 0%, #090a0c 100%); padding: 60px 0 30px; border-bottom: 1px solid var(--border-subtle); text-align: center;">
    <div class="container">
        <span class="section-subtitle">✦ Haute Olfactory Profiler ✦</span>
        <h1 class="section-title">Discover Your Scent Identity</h1>
        <p class="section-desc" style="max-width: 580px; margin: 0 auto;">
            Fragrance is your invisible aura. Answer 3 intuitive questions to discover which Astitva flacon echoes your true existence.
        </p>
    </div>
</div>

<div class="section-padding">
    <div class="container" style="max-width: 780px;">
        <!-- Quiz Progress Bar -->
        <div style="background:rgba(255,255,255,0.05); height:4px; border-radius:99px; margin-bottom:32px; overflow:hidden;">
            <div id="quiz-progress" style="width: 33%; height:100%; background:var(--gold-gradient); transition:width 0.4s ease;"></div>
        </div>

        <!-- Dynamic Question Card -->
        <div id="quiz-question-card" style="background:var(--bg-card); border:1px solid var(--border-gold); border-radius:var(--radius-md); padding:40px; box-shadow:var(--shadow-luxury);">
            <!-- Populated via assets/js/quiz.js -->
        </div>
    </div>
</div>

<style>
.quiz-option-card {
    background: #0d0e12;
    border: 1px solid var(--border-subtle);
    border-radius: var(--radius-sm);
    padding: 18px 24px;
    display: flex;
    align-items: center;
    gap: 16px;
    cursor: pointer;
    transition: var(--transition);
}
.quiz-option-card:hover {
    border-color: var(--gold-primary);
    background: rgba(212, 175, 55, 0.08);
    transform: translateX(4px);
}
.quiz-option-dot {
    color: var(--gold-primary);
    font-size: 1rem;
}
.quiz-option-text {
    font-size: 0.92rem;
    color: #fff;
}
</style>

<script src="assets/js/quiz.js"></script>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
