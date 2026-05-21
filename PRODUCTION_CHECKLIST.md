# TOA Fantacalcio - Production Checklist v1.0

## Pre-Deploy

- [ ] Copia `.env.example` in `.env` e configura tutti i valori
- [ ] `CI_ENVIRONMENT = production`
- [ ] Cambia tutte le password di default (DB, JWT, encryption)
- [ ] `app.baseURL` impostato a HTTPS
- [ ] `app.forceGlobalSecureRequests = true`
- [ ] `display_errors = 0` in `app/Config/Boot/production.php`
- [ ] `CI_DEBUG = false`

## Database

- [ ] Esegui tutte le migrazioni: `php spark migrate --all`
- [ ] Esegui seeder iniziali: `php spark db:seed DatabaseSeeder`
- [ ] Verifica che le tabelle di sicurezza esistano (`blocked_ips`, `failed_logins`, `security_logs`)
- [ ] Verifica gli indici sulle tabelle critiche

## Security

- [ ] SSL certificate valido e configurato
- [ ] HSTS header attivo
- [ ] CSP abilitato in `App.php`
- [ ] Cookie `secure`, `httponly`, `samesite=Lax`
- [ ] Rate limiting attivo
- [ ] Admin filter funzionante
- [ ] JWT secret cambiato da default

## Cache & Performance

- [ ] Redis installato e in esecuzione
- [ ] `cache.handler = Redis` in `.env`
- [ ] OpCache abilitato in PHP
- [ ] Gzip abilitato sul web server

## Queue & Workers

- [ ] Queue handler configurato (Redis o Database)
- [ ] Worker in esecuzione: `php spark queue:work`
- [ ] Supervisor configurato (Linux) o servizio systemd

## Backup

- [ ] Directory `writable/backups/` esistente e scrivibile
- [ ] Test backup: `php spark backup:run all`
- [ ] Cron job per backup automatico:
```
0 3 * * * cd /var/www/toa-fantacalcio && php spark backup:run all
0 4 * * * cd /var/www/toa-fantacalcio && php spark backup:cleanup
```

## Monitoring

- [ ] Log rotazione configurata
- [ ] Security logs monitorati
- [ ] Error tracking attivo (Sentry opzionale)

## Post-Deploy Test

- [ ] Homepage carica correttamente
- [ ] Login funziona
- [ ] Admin panel accessibile
- [ ] API v1 risponde
- [ ] Aste live caricano
- [ ] Realtime events funzionano
- [ ] Form submit con CSRF ok

## Docker (se usato)

- [ ] `docker-compose up -d` eseguito con successo
- [ ] Tutti i container in stato `Up`
- [ ] SSL certs in `docker/ssl/`

## Final

- [ ] Tag release: `git tag v1.0.0`
- [ ] Changelog aggiornato
- [ ] README aggiornato
