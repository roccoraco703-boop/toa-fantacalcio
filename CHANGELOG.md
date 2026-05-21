# Changelog

All notable changes to this project will be documented in this file.

## [1.0.0] - 2026-05-16

### Added
- Installer wizard automatico con verifica server e setup database
- CMS proprietario completo con gestione utenti, ruoli e permessi
- Backend enterprise con API REST v1, JWT auth, rate limiting
- Frontend moderno dark theme responsive, mobile-ready
- Realtime engine con Redis pub/sub e websocket fallback
- Aste live con timer, rilanci e gestione crediti
- Pannello admin con gestione Leghe, Squadre, Giocatori, Menu, Media
- Docker production stack (nginx, php-fpm, mysql, redis, queue worker)
- Security hardening: HTTPS, HSTS, CSP, X-Frame, rate limit, brute force protection
- Backup engine automatico per database e uploads
- Queue workers per processi asincroni
- Cron jobs per cache refresh, cleanup e notifiche
- CI/CD con GitHub Actions (test, build, deploy)
- Database indexes per performance ottimizzata
- Cache layer con Redis

### Security
- Force HTTPS in production
- Cookie secure, httponly, samesite=Lax
- Content Security Policy abilitato
- X-Frame-Options DENY
- X-Content-Type-Options nosniff
- Rate limiting 100 req/min per IP
- Brute force login protection con IP block
- Security logging per audit trail

### Performance
- Redis cache per standings, scores, menus, settings
- OpCache configurato per produzione
- Gzip compression nginx
- Static asset caching 30d
- MySQL query cache e slow query log
- Database indexes su tabelle critiche

## [Unreleased]
- Miglioramenti continui
