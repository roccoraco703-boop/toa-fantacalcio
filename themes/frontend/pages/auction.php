<?= $this->extend('themes/frontend/layouts/main') ?>

<?= $this->section('content') ?>

<div class="mb-4">
    <h1 class="h1">Asta Live</h1>
    <div class="text-secondary">Sessione 1 &middot; Classica</div>
</div>

<!-- Current Player -->
<div class="auction-player animate-scale-in">
    <div class="player-img">&#9917;</div>
    <h2 class="h2 mb-2">Lautaro Martinez</h2>
    <div class="text-secondary">Attaccante &middot; Inter</div>
    <div class="auction-timer green" id="auctionTimer">10</div>
    <div class="text-muted" style="font-size:13px;">Rilancio corrente</div>
    <div class="h2 text-gold mt-2">&euro; 12.5</div>
    <div class="text-muted" style="font-size:13px;">Milano FC</div>
    <button class="bid-btn">Rilancia &euro; 13.5</button>
</div>

<!-- Bid History -->
<div class="card mb-5 animate-fade-up">
    <div class="card-header">
        <div class="card-title">Storico Rilanci</div>
    </div>
    <div class="list-item">
        <div class="list-content">
            <div class="list-title">Milano FC</div>
            <div class="list-subtitle">&euro; 12.5</div>
        </div>
        <div class="list-meta">ora</div>
    </div>
    <div class="list-item">
        <div class="list-content">
            <div class="list-title">Juve Stars</div>
            <div class="list-subtitle">&euro; 11.5</div>
        </div>
        <div class="list-meta">5s fa</div>
    </div>
    <div class="list-item">
        <div class="list-content">
            <div class="list-title">Inter Stellar</div>
            <div class="list-subtitle">&euro; 10.0</div>
        </div>
        <div class="list-meta">12s fa</div>
    </div>
</div>

<script>
let timer = 10;
const timerEl = document.getElementById('auctionTimer');

setInterval(() => {
    timer--;
    if (timer < 0) timer = 0;
    timerEl.textContent = timer;
    timerEl.classList.remove('green', 'yellow', 'red');
    if (timer <= 3) timerEl.classList.add('red');
    else if (timer <= 6) timerEl.classList.add('yellow');
    else timerEl.classList.add('green');
}, 1000);
</script>

<?= $this->endSection() ?>
