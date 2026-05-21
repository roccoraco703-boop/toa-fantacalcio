<?php

use CodeIgniter\Events\Events;
use Modules\Core\Services\StandingService;

/**
 * ----------------------------------------------------------------------
 * Fantacalcio Event Listeners
 * ----------------------------------------------------------------------
 */

/**
 * matchday_completed
 *
 * Triggerato quando una giornata viene chiusa.
 * Calcola la classifica e permette ad altri moduli di agganciarsi
 * (notifiche, badge, log, etc.)
 */
Events::on('matchday_completed', static function (array $matchday): void {
    StandingService::calculate((int) $matchday['league_id']);
});

/**
 * transfer_executed
 *
 * Triggerato quando un trasferimento di mercato viene completato.
 * Futuro: notifiche utente, log mercato, aggiornamento budget.
 */
Events::on('transfer_executed', static function (array $transfer): void {
    // Futuro: notifica utente, log mercato
});

/**
 * vote_saved
 *
 * Triggerato quando i voti di una giornata vengono salvati.
 * Futuro: ricalcolo punteggi formazioni, aggiornamento classifica.
 */
Events::on('vote_saved', static function (array $data): void {
    // Futuro: ricalcola punteggi formazioni per matchday
});

/**
 * fixture_completed
 *
 * Triggerato quando una singola partita viene chiusa.
 * Aggiorna la classifica in tempo reale (live standings).
 */
Events::on('fixture_completed', static function (array $fixture): void {
    if (!empty($fixture['league_id'])) {
        StandingService::calculate((int) $fixture['league_id']);
    }
});

/**
 * fixture_event_logged
 *
 * Triggerato quando viene registrato un evento in una partita.
 * Futuro: notifiche push, aggiornamento live timeline, websocket.
 */
Events::on('fixture_event_logged', static function (array $event): void {
    $liveService = new \Engine\Services\FixtureLiveDataService();
    $fixtureId   = (int) $event['fixture_id'];

    switch ($event['event_type']) {
        case 'goal':
            // Determina se goal casa o trasferta dal contesto
            // In futuro: passare team_id nell'evento
            break;
        case 'yellow':
        case 'red':
            // Futuro: aggiornare statistiche disciplinari live
            break;
    }
});
