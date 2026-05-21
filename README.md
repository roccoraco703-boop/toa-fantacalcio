# TOA Fantacalcio v1.0

CMS proprietario completo per la gestione di leghe fantacalcio con aste live, realtime engine, API enterprise e frontend moderno.

## Stack

- **Backend**: PHP 8.2 + CodeIgniter 4.7 + CodeIgniter Shield
- **Frontend**: Dark theme responsive, mobile-first
- **Realtime**: Redis pub/sub + CodeIgniter Events fallback
- **Cache**: Redis
- **Queue**: CodeIgniter Queue (Redis/Database)
- **Auth**: JWT + Shield
- **DB**: MySQL 8.0

## Installazione

1. Clona il repository
2. Copia `env` in `.env` e configura database/baseURL
3. `composer install`
4. Visita `/install` nel browser per il wizard automatico
5. Segui i passaggi: requisiti, database, admin, migrazioni, seed

## Docker (Production)

```bash
docker-compose up -d
```

Stack:
- nginx (reverse proxy + SSL)
- php-fpm 8.2
- mysql 8.0
- redis 7
- queue worker
- scheduler

## Comandi CLI

```bash
# Backup
php spark backup:run all
php spark backup:run database
php spark backup:run uploads
php spark backup:cleanup

# Migrazioni
php spark migrate --all
php spark migrate --namespace Modules\Auctions

# Queue
php spark queue:work
```

## Sicurezza

- HTTPS forzato in produzione
- HSTS, CSP, X-Frame, X-XSS headers
- Rate limiting 100 req/min
- Brute force protection con IP block
- Cookie secure + httponly + samesite=Lax
- Security audit logging

## API

Base URL: `/api/v1`
Auth: JWT Bearer token
Docs: disponibili tramite Swagger (in sviluppo)

## Test

```bash
vendor/bin/phpunit
```

## CI/CD

GitHub Actions workflow in `.github/workflows/ci.yml`:
- PHPUnit tests
- Static analysis (PHPStan)
- Docker build & push

## Struttura Moduli

```
modules/
  admin/        Pannello amministrativo
  Api/          REST API v1
  Auctions/     Gestione aste live
  Engine/       Calcolo voti e classifiche
  Leagues/      Gestione leghe
  Lineups/      Formazioni
  Matchdays/    Giornate
  Players/      Giocatori
  Realtime/     Eventi realtime
  Setup/        Installer wizard
  Standings/    Classifiche
  Teams/        Squadre fantasy
  Transfers/    Trasferimenti
```

## Requisiti Server

- PHP 8.2+
- MySQL 8.0+
- Redis (opzionale, consigliato)
- Composer
- Apache/Nginx con mod_rewrite

## License

Proprietario - TOA Software
