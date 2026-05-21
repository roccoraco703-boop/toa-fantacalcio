<?= $this->extend('themes/frontend/layouts/main') ?>

<?= $this->section('content') ?>

<div class="mb-4">
    <h1 class="h1">Classifica</h1>
    <div class="text-secondary">Serie A 2025/26 &middot; Giornata 7</div>
</div>

<div class="card mb-5 animate-fade-up">
    <table class="standings-table">
        <tr>
            <td><div class="pos pos-1">1</div></td>
            <td>
                <div class="list-title">Inter Stellar</div>
                <div class="list-subtitle">7G &middot; 6V 1P 0S</div>
            </td>
            <td style="text-align:right; font-weight:700;">48</td>
        </tr>
        <tr>
            <td><div class="pos pos-2">2</div></td>
            <td>
                <div class="list-title">Juve Stars</div>
                <div class="list-subtitle">7G &middot; 5V 1P 1S</div>
            </td>
            <td style="text-align:right; font-weight:700;">44</td>
        </tr>
        <tr>
            <td><div class="pos pos-3">3</div></td>
            <td>
                <div class="list-title">Milano FC</div>
                <div class="list-subtitle">7G &middot; 4V 2P 1S</div>
            </td>
            <td style="text-align:right; font-weight:700; color:var(--gold);">42</td>
        </tr>
        <tr>
            <td><div class="pos pos-other">4</div></td>
            <td>
                <div class="list-title">Roma United</div>
                <div class="list-subtitle">7G &middot; 3V 2P 2S</div>
            </td>
            <td style="text-align:right; font-weight:700;">38</td>
        </tr>
        <tr>
            <td><div class="pos pos-other">5</div></td>
            <td>
                <div class="list-title">Napoli City</div>
                <div class="list-subtitle">7G &middot; 2V 3P 2S</div>
            </td>
            <td style="text-align:right; font-weight:700;">35</td>
        </tr>
        <tr>
            <td><div class="pos pos-other">6</div></td>
            <td>
                <div class="list-title">Torino Tigers</div>
                <div class="list-subtitle">7G &middot; 2V 1P 4S</div>
            </td>
            <td style="text-align:right; font-weight:700;">28</td>
        </tr>
    </table>
</div>

<?= $this->endSection() ?>
