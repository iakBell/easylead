<?php
// File di test per verificare che il cron funzioni
// Questo file fa solo logging, senza caricare WordPress

$log_file = '/home/srtanwfm/cron-scadenze.log';
$test_msg = "\n" . date('Y-m-d H:i:s') . ' - TEST CRON: File eseguito con successo!' . "\n";

// Prova a scrivere nel log
$result = @file_put_contents($log_file, $test_msg, FILE_APPEND);

// Scrivi anche su error_log
error_log('=== TEST CRON: File test-cron.php eseguito ===');
error_log('Data/Ora: ' . date('Y-m-d H:i:s'));
error_log('PHP Version: ' . phpversion());
error_log('Working Directory: ' . getcwd());
error_log('Script Path: ' . __FILE__);
error_log('Risultato scrittura log: ' . ($result !== false ? 'SUCCESSO (' . $result . ' bytes)' : 'FALLITO'));

// Crea anche un file di test nella directory corrente
$test_file = dirname(__FILE__) . '/test-cron-result.txt';
file_put_contents($test_file, date('Y-m-d H:i:s') . ' - Test cron eseguito con successo!', FILE_APPEND);

echo "Test completato. Controlla i log.\n";
