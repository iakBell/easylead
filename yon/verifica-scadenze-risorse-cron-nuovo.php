<?php
/**
 * Script cron per verifica scadenze contratti risorse (NUOVO SISTEMA)
 * Eseguire questo file tramite cron job del server ogni giorno
 * 
 * Questo script utilizza il nuovo sistema NotificationCenter per l'invio delle email.
 * 
 * Comando per cron job (esempio per esecuzione giornaliera alle 10:13):
 * 13 10 * * * /usr/local/bin/ea-php83 /percorso/assoluto/wp-content/themes/yon/verifica-scadenze-risorse-cron-nuovo.php
 * (sostituire /percorso/assoluto/ con il path reale: staging o live)
 */

// Disabilita la visualizzazione degli errori (per cron)
ini_set('display_errors', 0);
ini_set('log_errors', 1);
error_reporting(E_ALL);

// Log: path relativi allo script così funzionano sia su staging che su live
$log_file = dirname(__FILE__) . '/cron-scadenze.log';
$test_file = dirname(__FILE__) . '/cron-debug.txt';

// Scrivi immediatamente in un file locale per verificare che lo script parta
file_put_contents($test_file, date('Y-m-d H:i:s') . ' - Script avviato (NUOVO SISTEMA)' . "\n", FILE_APPEND);
error_log('=== CRON SCADENZE RISORSE (NUOVO SISTEMA): SCRIPT AVVIATO ===');

$start_msg = "\n" . date('Y-m-d H:i:s') . ' - === SCRIPT AVVIATO (NUOVO SISTEMA) ===' . "\n";
@file_put_contents($log_file, $start_msg, FILE_APPEND);

// Disabilita il limite di tempo per script lunghi
set_time_limit(300); // 5 minuti

// Inizia buffer output per evitare output HTML accidentale
ob_start();

// Include WordPress bootstrap
error_log('Inizio ricerca wp-load.php...');
$possible_paths = array(
    dirname(__FILE__) . '/../../../wp-load.php',
    dirname(__FILE__) . '/../../wp-load.php',
    dirname(__FILE__) . '/../wp-load.php',
    dirname(__FILE__) . '/wp-load.php',
    '../../../wp-load.php',
    '../../wp-load.php',
    '../wp-load.php',
    'wp-load.php'
);

$wp_loaded = false;
foreach ($possible_paths as $wp_load_path) {
    error_log('Verifica percorso: ' . $wp_load_path);
    if (file_exists($wp_load_path)) {
        error_log('Trovato wp-load.php in: ' . $wp_load_path);
        require_once($wp_load_path);
        $wp_loaded = true;
        error_log('wp-load.php caricato con successo');
        break;
    }
}

if (!$wp_loaded) {
    $error_msg = 'ERRORE: wp-load.php non trovato. Verificare il percorso.';
    file_put_contents($test_file, date('Y-m-d H:i:s') . ' - ' . $error_msg . "\n", FILE_APPEND);
    error_log('=== ERRORE CRITICO ===');
    error_log($error_msg);
    if (isset($log_file)) {
        @file_put_contents($log_file, date('Y-m-d H:i:s') . ' - ' . $error_msg . "\n", FILE_APPEND);
    }
    die($error_msg);
}

file_put_contents($test_file, date('Y-m-d H:i:s') . ' - wp-load.php trovato e caricato' . "\n", FILE_APPEND);
@file_put_contents($log_file, date('Y-m-d H:i:s') . ' - WordPress caricato correttamente' . "\n", FILE_APPEND);

// Verifica che WordPress sia stato caricato correttamente
error_log('Verifica funzioni WordPress...');
if (!function_exists('wp_get_current_user')) {
    $error_msg = 'ERRORE: WordPress non è stato caricato correttamente.';
    error_log('=== ERRORE CRITICO ===');
    error_log($error_msg);
    if (isset($log_file)) {
        @file_put_contents($log_file, date('Y-m-d H:i:s') . ' - ' . $error_msg . "\n", FILE_APPEND);
    }
    die($error_msg);
}

error_log('WordPress caricato correttamente');
file_put_contents($test_file, date('Y-m-d H:i:s') . ' - WordPress caricato correttamente' . "\n", FILE_APPEND);

// Verifica che la funzione verifica_e_notifica_scadenze_risorse esista
if (!function_exists('verifica_e_notifica_scadenze_risorse')) {
    $error_msg = 'ERRORE: Funzione verifica_e_notifica_scadenze_risorse() non trovata in functions.php';
    file_put_contents($test_file, date('Y-m-d H:i:s') . ' - ' . $error_msg . "\n", FILE_APPEND);
    error_log($error_msg);
    @file_put_contents($log_file, date('Y-m-d H:i:s') . ' - ' . $error_msg . "\n", FILE_APPEND);
    die($error_msg);
}

// Log di inizio esecuzione
$log_msg = '=== INIZIO VERIFICA SCADENZE RISORSE (NUOVO SISTEMA) - ' . date('Y-m-d H:i:s') . ' ===';
error_log($log_msg);
@file_put_contents($log_file, $log_msg . "\n", FILE_APPEND);

// Esegui la verifica e l'invio notifiche
try {
    file_put_contents($test_file, date('Y-m-d H:i:s') . ' - Chiamata verifica_e_notifica_scadenze_risorse()...' . "\n", FILE_APPEND);
    
    // Chiama la funzione che verifica e invia le notifiche
    $result = verifica_e_notifica_scadenze_risorse();
    
    $log_msg = date('Y-m-d H:i:s') . ' - Verifica completata. Risorse trovate: ' . $result['risorse_count'] . '. Email inviata: ' . ($result['email_sent'] ? 'SI' : 'NO');
    file_put_contents($test_file, $log_msg . "\n", FILE_APPEND);
    error_log($log_msg);
    @file_put_contents($log_file, $log_msg . "\n", FILE_APPEND);
    
    if ($result['success']) {
        error_log("Messaggio: " . $result['message']);
        @file_put_contents($log_file, date('Y-m-d H:i:s') . ' - ' . $result['message'] . "\n", FILE_APPEND);
    } else {
        error_log("ERRORE: " . $result['message']);
        @file_put_contents($log_file, date('Y-m-d H:i:s') . ' - ERRORE: ' . $result['message'] . "\n", FILE_APPEND);
    }
    
} catch (Exception $e) {
    file_put_contents($test_file, date('Y-m-d H:i:s') . ' - ERRORE Exception: ' . $e->getMessage() . "\n", FILE_APPEND);
    $error_msg = 'ERRORE durante esecuzione: ' . $e->getMessage();
    error_log($error_msg);
    error_log('Stack trace: ' . $e->getTraceAsString());
    @file_put_contents($log_file, date('Y-m-d H:i:s') . ' - ' . $error_msg . "\n", FILE_APPEND);
} catch (Error $e) {
    $error_msg = 'ERRORE FATALE durante esecuzione: ' . $e->getMessage();
    file_put_contents($test_file, date('Y-m-d H:i:s') . ' - ' . $error_msg . "\n", FILE_APPEND);
    error_log($error_msg);
    error_log('Stack trace: ' . $e->getTraceAsString());
    @file_put_contents($log_file, date('Y-m-d H:i:s') . ' - ' . $error_msg . "\n", FILE_APPEND);
}

// Log di fine esecuzione
error_log('=== FINE VERIFICA SCADENZE RISORSE (NUOVO SISTEMA) ===');
file_put_contents($test_file, date('Y-m-d H:i:s') . ' - Script completato' . "\n", FILE_APPEND);
$log_msg = '=== FINE VERIFICA SCADENZE RISORSE (NUOVO SISTEMA) - ' . date('Y-m-d H:i:s') . ' ===';
error_log($log_msg);
@file_put_contents($log_file, $log_msg . "\n\n", FILE_APPEND);

// Pulisci buffer output per evitare output HTML
ob_end_clean();

// Output per cron (opzionale, solo se eseguito manualmente)
if (php_sapi_name() === 'cli' || isset($_GET['debug'])) {
    echo "Verifica scadenze risorse completata (NUOVO SISTEMA).\n";
    if (isset($result)) {
        echo "Risorse in scadenza: " . $result['risorse_count'] . "\n";
        echo "Email inviata: " . ($result['email_sent'] ? 'SI' : 'NO') . "\n";
        echo "Messaggio: " . $result['message'] . "\n";
    }
    echo "Data verifica: " . current_time('mysql') . "\n";
}
