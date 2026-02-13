<?php
/**
 * Template Name: Sposta File S3
 * Sposta un file da una cartella all'altra su Object Storage S3
 */

// Abilita error reporting per debug (rimuovi in produzione)
error_reporting(E_ALL);
ini_set('display_errors', 1); // Temporaneamente abilitato per debug
ini_set('log_errors', 1);

// Carica WordPress
$wp_load_path = dirname(__FILE__) . '/../../../../wp-load.php';
if (!file_exists($wp_load_path)) {
    // Prova percorso alternativo
    $wp_load_path = dirname(__FILE__) . '/../../../wp-load.php';
}
if (file_exists($wp_load_path)) {
    require_once($wp_load_path);
} else {
    error_log('S3 Drive Error: wp-load.php non trovato');
    wp_die('Errore di configurazione: WordPress non trovato');
}

// Verifica che WordPress sia caricato
if (!function_exists('is_user_logged_in')) {
    error_log('S3 Drive Error: WordPress non caricato correttamente');
    wp_die('Errore: WordPress non caricato correttamente');
}

// Verifica utente loggato
if (!is_user_logged_in()) {
    wp_redirect(home_url('/wp-login.php'));
    exit;
}

// Verifica nonce (opzionale se non presente, logga solo un warning)
if (isset($_POST['sposta_file_s3_nonce'])) {
    if (!wp_verify_nonce($_POST['sposta_file_s3_nonce'], 'sposta_file_s3_action')) {
        error_log('S3 Drive sposta-file-s3.php: Verifica nonce fallita');
        if (function_exists('wp_die')) {
            wp_die('Verifica di sicurezza fallita');
        } else {
            die('Verifica di sicurezza fallita');
        }
    }
} else {
    error_log('S3 Drive sposta-file-s3.php: Nonce non presente in POST');
}

try {
    // Recupera parametri
    if (!isset($_POST['spostaFileId'])) {
        error_log('S3 Drive sposta-file-s3.php: spostaFileId non presente in POST');
        wp_die('Parametro mancante: spostaFileId');
    }
    
    if (!isset($_POST['spostaFileCartellaCorrente'])) {
        error_log('S3 Drive sposta-file-s3.php: spostaFileCartellaCorrente non presente in POST');
        wp_die('Parametro mancante: spostaFileCartellaCorrente');
    }
    
    if (!isset($_POST['spostaFileCartellaDestinazione'])) {
        error_log('S3 Drive sposta-file-s3.php: spostaFileCartellaDestinazione non presente in POST');
        wp_die('Parametro mancante: spostaFileCartellaDestinazione');
    }
    
    $sourceKey = sanitize_text_field($_POST['spostaFileId']);
    $cartellaCorrente = sanitize_text_field($_POST['spostaFileCartellaCorrente']);
    $cartellaDestinazione = sanitize_text_field($_POST['spostaFileCartellaDestinazione']);
    
    if (empty($sourceKey) || empty($cartellaDestinazione)) {
        error_log('S3 Drive sposta-file-s3.php: Parametri vuoti');
        wp_die('Parametri non validi');
    }
    
    // Verifica che la cartella destinazione sia diversa da quella corrente
    if ($cartellaCorrente === $cartellaDestinazione) {
        error_log('S3 Drive sposta-file-s3.php: Tentativo di spostare file nella stessa cartella');
        wp_die('Il file è già nella cartella selezionata');
    }
    
    // Carica S3Manager
    $s3ManagerPath = get_template_directory() . '/includes/S3Manager.php';
    if (!file_exists($s3ManagerPath)) {
        error_log('S3 Drive sposta-file-s3.php: S3Manager.php non trovato in ' . $s3ManagerPath);
        wp_die('Errore: S3Manager non trovato');
    }
    
    require_once($s3ManagerPath);
    $s3 = new S3Manager();
    
    // Verifica che S3 sia abilitato
    if (!$s3->isEnabled()) {
        error_log('S3 Drive sposta-file-s3.php: S3 non abilitato');
        wp_die('Object Storage S3 non è configurato o abilitato');
    }
    
    // Estrai il nome del file dalla chiave sorgente
    $baseFolder = $s3->getBaseFolder();
    $fileName = basename($sourceKey);
    
    // Costruisci la nuova chiave S3 nella cartella destinazione
    $destKey = $baseFolder . $cartellaDestinazione . '/' . $fileName;
    
    // Verifica che il file di destinazione non esista già
    if ($s3->fileExists($destKey)) {
        error_log('S3 Drive sposta-file-s3.php: File già esistente nella cartella destinazione - ' . $destKey);
        wp_die('Un file con lo stesso nome esiste già nella cartella di destinazione');
    }
    
    // Copia il file nella nuova posizione
    $copyResult = $s3->copyFile($sourceKey, $destKey);
    
    if (!$copyResult['success']) {
        $errorMsg = isset($copyResult['error']) ? $copyResult['error'] : 'Errore sconosciuto';
        error_log('S3 Drive sposta-file-s3.php: Errore copia - ' . $errorMsg . ' da ' . $sourceKey . ' a ' . $destKey);
        wp_die('Errore durante la copia del file: ' . $errorMsg);
    }
    
    // Elimina il file dalla posizione originale
    $deleteResult = $s3->deleteFile($sourceKey);
    
    if (!$deleteResult['success']) {
        // Se l'eliminazione fallisce, prova a eliminare anche il file copiato per mantenere la coerenza
        $s3->deleteFile($destKey);
        $errorMsg = isset($deleteResult['error']) ? $deleteResult['error'] : 'Errore sconosciuto';
        error_log('S3 Drive sposta-file-s3.php: Errore eliminazione file originale - ' . $errorMsg . ' per key: ' . $sourceKey);
        wp_die('Errore durante l\'eliminazione del file originale: ' . $errorMsg);
    }
    
    // Log dell'operazione
    error_log('S3 Drive sposta-file-s3.php: File spostato con successo da ' . $sourceKey . ' a ' . $destKey . ' da utente ' . get_current_user_id());
    
    // Mostra pagina di caricamento e redirect
    $loaderPath = get_template_directory() . '/includes/s3-redirect-loader.php';
    if (!file_exists($loaderPath)) {
        error_log('S3 Drive sposta-file-s3.php: s3-redirect-loader.php non trovato');
        wp_redirect(home_url('/elenco-drive-s3/?success=file_spostato'));
        exit;
    }
    
    require_once($loaderPath);
    
    // Verifica che la funzione esista e che ABSPATH sia definito
    if (function_exists('s3_show_loading_redirect') && defined('ABSPATH')) {
        s3_show_loading_redirect(
            home_url('/elenco-drive-s3/?success=file_spostato'),
            'File spostato con successo!'
        );
    } else {
        // Fallback: redirect semplice
        error_log('S3 Drive sposta-file-s3.php: s3_show_loading_redirect non disponibile, uso redirect semplice');
        wp_redirect(home_url('/elenco-drive-s3/?success=file_spostato'));
        exit;
    }
    
} catch (Exception $e) {
    error_log('S3 Drive sposta-file-s3.php: Eccezione - ' . $e->getMessage());
    error_log('S3 Drive sposta-file-s3.php: Stack trace - ' . $e->getTraceAsString());
    wp_die('Errore imprevisto: ' . $e->getMessage());
}

