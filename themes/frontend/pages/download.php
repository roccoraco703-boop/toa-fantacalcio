<?= $this->extend('themes/frontend/layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Download -->
<div class="hero-card mb-5 animate-scale-in" style="background: linear-gradient(135deg, var(--primary) 0%, #8b5cf6 50%, var(--accent) 100%);">
    <img src="/themes/frontend/assets/images/logo.png" alt="TOA Fantacalcio Logo" style="width:110px; height:110px; object-fit:contain; margin-bottom:16px; border-radius:16px; box-shadow:0 4px 20px rgba(0,0,0,0.3);">
    <div class="hero-title">Scarica TOA Fantacalcio</div>
    <div class="hero-subtitle">Il primo CMS open-source italiano per leghe fantacalcio.<br>Gratuito, potente, pronto per il tuo server.</div>
    <a href="/download/package" class="btn btn-primary mt-4" style="display:inline-flex; align-items:center; gap:8px; padding:14px 32px; font-size:16px; border-radius:12px;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Scarica v1.0.0
    </a>
    <div class="text-muted mt-3" style="font-size:12px; opacity:0.8;">ZIP &middot; ~45 MB &middot; PHP 8.2+ &middot; MySQL 8.0+</div>
</div>

<!-- Version Info -->
<div class="card mb-4 animate-fade-up">
    <div class="card-header">
        <div class="card-title">Novita della v1.0.0</div>
        <span class="badge" style="background:var(--green); color:#fff; padding:2px 8px; border-radius:6px; font-size:11px;">STABLE</span>
    </div>
    <div style="padding:16px;">
        <div class="feature-grid">
            <div class="feature-item">
                <div class="feature-icon" style="background:rgba(99,102,241,0.15); color:var(--primary);">&#9889;</div>
                <div class="feature-title">Realtime Engine</div>
                <div class="feature-desc">Aggiornamenti live delle formazioni, voti e classifiche senza refresh.</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon" style="background:rgba(16,185,129,0.15); color:var(--green);">&#128181;</div>
                <div class="feature-title">Aste Live</div>
                <div class="feature-desc">Sistema di aste in tempo reale con timer, rilanci e gestione crediti.</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon" style="background:rgba(245,158,11,0.15); color:var(--gold);">&#128274;</div>
                <div class="feature-title">Auth Enterprise</div>
                <div class="feature-desc">JWT + Shield con rate limiting, brute-force protection e audit log.</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon" style="background:rgba(236,72,153,0.15); color:var(--accent);">&#128202;</div>
                <div class="feature-title">API REST v1</div>
                <div class="feature-desc">API complete con documentazione per integrazioni e app mobile.</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon" style="background:rgba(59,130,246,0.15); color:#3b82f6;">&#128187;</div>
                <div class="feature-title">Admin CMS</div>
                <div class="feature-desc">Pannello admin completo per gestire leghe, squadre, giocatori e aste.</div>
            </div>
            <div class="feature-item">
                <div class="feature-icon" style="background:rgba(139,92,246,0.15); color:#8b5cf6;">&#128736;</div>
                <div class="feature-title">Docker Ready</div>
                <div class="feature-desc">Stack Docker completo: nginx, php-fpm, mysql, redis e queue workers.</div>
            </div>
        </div>
    </div>
</div>

<!-- Requirements -->
<div class="card mb-4 animate-fade-up">
    <div class="card-header">
        <div class="card-title">Requisiti Server</div>
    </div>
    <div style="padding:16px;">
        <div class="req-row">
            <div class="req-item ok">
                <div class="req-name">PHP 8.2+</div>
                <div class="req-status">Richiesto</div>
            </div>
            <div class="req-item ok">
                <div class="req-name">MySQL 8.0+</div>
                <div class="req-status">Richiesto</div>
            </div>
            <div class="req-item ok">
                <div class="req-name">Redis</div>
                <div class="req-status">Consigliato</div>
            </div>
            <div class="req-item ok">
                <div class="req-name">Composer</div>
                <div class="req-status">Richiesto</div>
            </div>
            <div class="req-item ok">
                <div class="req-name">Apache/Nginx</div>
                <div class="req-status">mod_rewrite</div>
            </div>
            <div class="req-item ok">
                <div class="req-name">SSL</div>
                <div class="req-status">Consigliato</div>
            </div>
        </div>
    </div>
</div>

<!-- Install Steps -->
<div class="card mb-4 animate-fade-up">
    <div class="card-header">
        <div class="card-title">Installazione Rapida</div>
    </div>
    <div style="padding:16px;">
        <div class="step-list">
            <div class="step-item">
                <div class="step-num">1</div>
                <div class="step-content">
                    <div class="step-title">Scarica il pacchetto</div>
                    <div class="step-desc">Estrai lo ZIP nella root del tuo server web.</div>
                </div>
            </div>
            <div class="step-item">
                <div class="step-num">2</div>
                <div class="step-content">
                    <div class="step-title">Configura l'ambiente</div>
                    <div class="step-desc">Copia <code>env</code> in <code>.env</code> e inserisci i dati del database.</div>
                </div>
            </div>
            <div class="step-item">
                <div class="step-num">3</div>
                <div class="step-content">
                    <div class="step-title">Installa le dipendenze</div>
                    <div class="step-desc"><code>composer install</code> dalla root del progetto.</div>
                </div>
            </div>
            <div class="step-item">
                <div class="step-num">4</div>
                <div class="step-content">
                    <div class="step-title">Esegui il wizard</div>
                    <div class="step-desc">Visita <code>/install</code> nel browser e segui i 5 passaggi.</div>
                </div>
            </div>
            <div class="step-item">
                <div class="step-num">5</div>
                <div class="step-content">
                    <div class="step-title">Pronto!</div>
                    <div class="step-desc">Accedi come admin e inizia a creare la tua lega.</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Links -->
<div class="card mb-5 animate-fade-up">
    <div class="card-header">
        <div class="card-title">Link Utili</div>
    </div>
    <div style="padding:16px;">
        <div class="link-grid">
            <a href="https://github.com/toa-software/fantacalcio" target="_blank" class="link-item">
                <div class="link-icon">&#128187;</div>
                <div class="link-title">GitHub Repository</div>
                <div class="link-desc">Codice sorgente, issue e pull request.</div>
            </a>
            <a href="https://docs.toa-fantacalcio.local" target="_blank" class="link-item">
                <div class="link-icon">&#128214;</div>
                <div class="link-title">Documentazione</div>
                <div class="link-desc">Guide, API reference e tutorial.</div>
            </a>
            <a href="https://discord.gg/toa-fantacalcio" target="_blank" class="link-item">
                <div class="link-icon">&#128172;</div>
                <div class="link-title">Community Discord</div>
                <div class="link-desc">Supporto, idee e chiacchiere.</div>
            </a>
        </div>
    </div>
</div>

<style>
.feature-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:16px; }
.feature-item { background:var(--bg-elevated); border:1px solid var(--border); border-radius:12px; padding:16px; }
.feature-icon { width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:20px; margin-bottom:10px; }
.feature-title { font-weight:600; font-size:14px; color:var(--text); margin-bottom:4px; }
.feature-desc { font-size:12px; color:var(--text-muted); line-height:1.5; }

.req-row { display:grid; grid-template-columns:repeat(auto-fit, minmax(140px, 1fr)); gap:12px; }
.req-item { background:var(--bg-elevated); border:1px solid var(--border); border-radius:10px; padding:12px; text-align:center; }
.req-item.ok { border-color:var(--green); }
.req-name { font-weight:600; font-size:13px; color:var(--text); }
.req-status { font-size:11px; color:var(--text-muted); margin-top:2px; }

.step-list { display:flex; flex-direction:column; gap:12px; }
.step-item { display:flex; align-items:flex-start; gap:14px; background:var(--bg-elevated); border:1px solid var(--border); border-radius:10px; padding:14px; }
.step-num { width:28px; height:28px; border-radius:50%; background:var(--primary); color:#fff; display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:700; flex-shrink:0; }
.step-title { font-weight:600; font-size:14px; color:var(--text); margin-bottom:2px; }
.step-desc { font-size:12px; color:var(--text-muted); line-height:1.5; }
.step-desc code { background:rgba(255,255,255,0.08); padding:2px 6px; border-radius:4px; font-size:12px; }

.link-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:12px; }
.link-item { display:block; background:var(--bg-elevated); border:1px solid var(--border); border-radius:10px; padding:14px; text-decoration:none; transition:all .2s; }
.link-item:hover { border-color:var(--primary); transform:translateY(-2px); }
.link-icon { font-size:22px; margin-bottom:6px; }
.link-title { font-weight:600; font-size:14px; color:var(--text); }
.link-desc { font-size:12px; color:var(--text-muted); margin-top:2px; }
</style>

<?= $this->endSection() ?>
