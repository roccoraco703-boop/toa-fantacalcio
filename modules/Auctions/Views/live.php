<?= $this->extend('themes/admin/layout') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <h1 class="mb-4">Asta Live: <?= esc($auction['name']) ?></h1>

    <?php if (session()->has('success')): ?>
        <div class="alert alert-success"><?= session('success') ?></div>
    <?php endif; ?>
    <?php if (session()->has('error')): ?>
        <div class="alert alert-danger"><?= session('error') ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between">
                    <span>Controlli</span>
                    <span class="badge bg-dark" id="auction-status"><?= esc($auction['status']) ?></span>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <?php if ($auction['status'] === 'live'): ?>
                            <form action="/admin/auctions/pause/<?= $auction['id'] ?>" method="post">
                                <?= csrf_field() ?>
                                <button class="btn btn-warning w-100">Pausa</button>
                            </form>
                            <form action="/admin/auctions/skip/<?= $auction['id'] ?>" method="post">
                                <?= csrf_field() ?>
                                <button class="btn btn-secondary w-100">Salta Giocatore</button>
                            </form>
                        <?php elseif ($auction['status'] === 'paused'): ?>
                            <form action="/admin/auctions/resume/<?= $auction['id'] ?>" method="post">
                                <?= csrf_field() ?>
                                <button class="btn btn-primary w-100">Riprendi</button>
                            </form>
                        <?php endif; ?>
                    </div>
                    <hr>
                    <h6>Forza Assegnazione</h6>
                    <form action="/admin/auctions/force-assign/<?= $auction['id'] ?>" method="post" class="row g-2">
                        <?= csrf_field() ?>
                        <div class="col-4">
                            <input type="number" name="player_id" class="form-control" placeholder="Player ID" required>
                        </div>
                        <div class="col-4">
                            <input type="number" name="team_id" class="form-control" placeholder="Team ID" required>
                        </div>
                        <div class="col-4">
                            <input type="number" step="0.01" name="price" class="form-control" placeholder="Prezzo" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-danger w-100">Assegna</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100 text-center">
                <div class="card-header">Timer</div>
                <div class="card-body">
                    <div id="auction-timer" class="display-1 fw-bold text-success">10</div>
                    <div id="timer-bar" class="progress mt-3" style="height: 20px;">
                        <div class="progress-bar bg-success" style="width: 100%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header">Giocatore Corrente</div>
                <div class="card-body text-center">
                    <div id="current-player" class="display-4">-</div>
                    <div id="current-bid" class="h3 text-primary mt-2">Offerta: 0</div>
                    <div id="current-team" class="text-muted">Team: -</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">Storico Offerte</div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Team</th>
                                <th>Importo</th>
                                <th>Orario</th>
                            </tr>
                        </thead>
                        <tbody id="bid-history">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const auctionId = <?= json_encode($auction['id']) ?>;

async function refresh() {
    try {
        const res = await fetch(`/api/auction/live/${auctionId}`);
        const data = await res.json();
        if (data.auction) {
            document.getElementById('auction-status').textContent = data.auction.status;
            document.getElementById('current-player').textContent = data.current_player ?? '-';
        }

        const tRes = await fetch(`/api/auction/timer/${auctionId}`);
        const tData = await tRes.json();
        updateTimer(tData.timer ?? 0);

        const pRes = await fetch(`/api/auction/player/${auctionId}`);
        if (pRes.ok) {
            const pData = await pRes.json();
            document.getElementById('current-bid').textContent = 'Offerta: ' + pData.current_bid;
            document.getElementById('current-team').textContent = 'Team: ' + (pData.current_team_id ?? '-');
            const tbody = document.getElementById('bid-history');
            tbody.innerHTML = pData.history.map(b => `<tr><td>${b.fantasy_team_id}</td><td>${b.bid_amount}</td><td>${b.created_at}</td></tr>`).join('');
        }
    } catch (e) {
        console.error(e);
    }
}

function updateTimer(seconds) {
    const el = document.getElementById('auction-timer');
    const bar = document.querySelector('#timer-bar .progress-bar');
    el.textContent = seconds;
    const pct = Math.max(0, (seconds / 10) * 100);
    bar.style.width = pct + '%';
    if (seconds <= 3) {
        el.className = 'display-1 fw-bold text-danger';
        bar.className = 'progress-bar bg-danger';
    } else if (seconds <= 6) {
        el.className = 'display-1 fw-bold text-warning';
        bar.className = 'progress-bar bg-warning';
    } else {
        el.className = 'display-1 fw-bold text-success';
        bar.className = 'progress-bar bg-success';
    }
}

setInterval(refresh, 1000);
refresh();
</script>

<?= $this->endSection() ?>
