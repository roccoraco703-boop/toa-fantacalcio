<?= $this->extend('themes/frontend/layouts/main') ?>

<?= $this->section('content') ?>

<div class="mb-4 flex items-center justify-between">
    <h1 class="h1">Live</h1>
    <span class="live-indicator"><span class="live-dot"></span> LIVE</span>
</div>

<!-- Live Matches -->
<div class="card mb-4 animate-fade-up">
    <div class="card-header">
        <div class="card-title">Partite in Corso</div>
    </div>
    <div id="liveMatches">
        <div class="match-card">
            <div class="match-team">
                <div class="team-avatar">M</div>
                <div class="team-name">Milano FC</div>
            </div>
            <div class="match-center">
                <div class="match-score" id="score1">2 - 1</div>
                <div class="match-status text-green" id="min1">78'</div>
            </div>
            <div class="match-team">
                <div class="team-avatar">R</div>
                <div class="team-name">Roma United</div>
            </div>
        </div>
    </div>
</div>

<!-- Live Scores Table -->
<div class="card mb-4 animate-fade-up">
    <div class="card-header">
        <div class="card-title">Punteggi Fantacalcio</div>
    </div>
    <div class="list-item">
        <div class="list-content">
            <div class="list-title">Milano FC</div>
        </div>
        <div class="list-meta text-green" style="font-size:16px; font-weight:700;">72.5</div>
    </div>
    <div class="list-item">
        <div class="list-content">
            <div class="list-title">Roma United</div>
        </div>
        <div class="list-meta text-yellow" style="font-size:16px; font-weight:700;">68.0</div>
    </div>
    <div class="list-item">
        <div class="list-content">
            <div class="list-title">Napoli City</div>
        </div>
        <div class="list-meta text-red" style="font-size:16px; font-weight:700;">61.5</div>
    </div>
</div>

<script>
// Simulated live update
let minute = 78;
setInterval(() => {
    minute++;
    if (minute > 90) minute = 90;
    const el = document.getElementById('min1');
    if (el) el.textContent = minute + "'";
}, 30000);
</script>

<?= $this->endSection() ?>
