<?php
/**
 * Template Name: Elimina File S3
 * Elimina un file da Object Storage S3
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
if (isset($_POST['elimina_file_s3_nonce'])) {
    if (!wp_verify_nonce($_POST['elimina_file_s3_nonce'], 'elimina_file_s3_action')) {
        error_log('S3 Drive elimina-file-s3.php: Verifica nonce fallita');
        if (function_exists('wp_die')) {
            wp_die('Verifica di sicurezza fallita');
        } else {
            die('Verifica di sicurezza fallita');
        }
    }
} else {
    error_log('S3 Drive elimina-file-s3.php: Nonce non presente in POST');
}

try {
    // Recupera chiave S3 (non più ID WordPress)
    if (!isset($_POST['eliminaFileId'])) {
        error_log('S3 Drive elimina-file-s3.php: eliminaFileId non presente in POST');
        wp_die('Parametro mancante: eliminaFileId');
    }
    
    $s3Key = sanitize_text_field($_POST['eliminaFileId']);
    
    if (empty($s3Key)) {
        error_log('S3 Drive elimina-file-s3.php: Chiave S3 vuota');
        wp_die('Chiave S3 non valida');
    }
    
    // Carica S3Manager
    $s3ManagerPath = get_template_directory() . '/includes/S3Manager.php';
    if (!file_exists($s3ManagerPath)) {
        error_log('S3 Drive elimina-file-s3.php: S3Manager.php non trovato in ' . $s3ManagerPath);
        wp_die('Errore: S3Manager non trovato');
    }
    
    require_once($s3ManagerPath);
    $s3 = new S3Manager();
    
    // Verifica che S3 sia abilitato
    if (!$s3->isEnabled()) {
        error_log('S3 Drive elimina-file-s3.php: S3 non abilitato');
        wp_die('Object Storage S3 non è configurato o abilitato');
    }
    
    // Elimina da S3 (non verifichiamo prima se esiste per evitare timeout)
    // Se il file non esiste, deleteFile restituirà un errore che gestiremo
    $deleteResult = $s3->deleteFile($s3Key);
    
    if (!$deleteResult['success']) {
        $errorMsg = isset($deleteResult['error']) ? $deleteResult['error'] : 'Errore sconosciuto';
        error_log('S3 Drive elimina-file-s3.php: Errore eliminazione - ' . $errorMsg . ' per key: ' . $s3Key);
        wp_die('Errore durante l\'eliminazione da S3: ' . $errorMsg);
    }
    
    // Log dell'operazione
    error_log('S3 Drive elimina-file-s3.php: File eliminato con successo - ' . $s3Key . ' da utente ' . get_current_user_id());
    
    // Mostra pagina di caricamento e redirect
    $loaderPath = get_template_directory() . '/includes/s3-redirect-loader.php';
    if (!file_exists($loaderPath)) {
        error_log('S3 Drive elimina-file-s3.php: s3-redirect-loader.php non trovato');
        wp_redirect(home_url('/elenco-drive-s3/?success=file_eliminato'));
        exit;
    }
    
    require_once($loaderPath);
    
    // Verifica che la funzione esista e che ABSPATH sia definito
    if (function_exists('s3_show_loading_redirect') && defined('ABSPATH')) {
        s3_show_loading_redirect(
            home_url('/elenco-drive-s3/?success=file_eliminato'),
            'File eliminato con successo!'
        );
    } else {
        // Fallback: redirect semplice
        error_log('S3 Drive elimina-file-s3.php: s3_show_loading_redirect non disponibile, uso redirect semplice');
        wp_redirect(home_url('/elenco-drive-s3/?success=file_eliminato'));
        exit;
    }
    
} catch (Exception $e) {
    error_log('S3 Drive elimina-file-s3.php: Eccezione - ' . $e->getMessage());
    error_log('S3 Drive elimina-file-s3.php: Stack trace - ' . $e->getTraceAsString());
    wp_die('Errore imprevisto: ' . $e->getMessage());
}
