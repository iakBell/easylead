<?php
/**
 * Template Name: Carica File S3
 * Gestisce l'upload di file su Object Storage S3
 */

// Abilita error reporting per debug (rimuovi in produzione)
error_reporting(E_ALL);
ini_set('display_errors', 0); // Non mostrare errori all'utente, solo log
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

// Verifica nonce
if (!isset($_POST['carica_file_s3_nonce']) || !wp_verify_nonce($_POST['carica_file_s3_nonce'], 'carica_file_s3_action')) {
    error_log('S3 Drive Error: Verifica nonce fallita');
    wp_die('Verifica di sicurezza fallita');
}

// Carica S3Manager - verifica che ABSPATH sia definito
if (!defined('ABSPATH')) {
    error_log('S3 Drive Error: ABSPATH non definito');
    wp_die('Errore di configurazione');
}

try {
    require_once(get_template_directory() . '/includes/S3Manager.php');
    $s3 = new S3Manager();
} catch (Exception $e) {
    error_log('S3 Drive Error: Impossibile caricare S3Manager - ' . $e->getMessage());
    wp_die('Errore durante il caricamento di S3Manager: ' . $e->getMessage());
}

// Verifica che S3 sia abilitato
if (!$s3->isEnabled()) {
    $error_details = 'Object Storage S3 non è configurato o abilitato. ';
    $error_details .= 'Verifica in s3-config.php: S3_ENABLED, S3_ACCESS_KEY, S3_SECRET_KEY, S3_BUCKET_NAME, S3_ENDPOINT';
    error_log('S3 Drive Error: ' . $error_details);
    wp_die($error_details);
}

// Verifica che il file sia stato caricato
if (!isset($_FILES['fileUpload'])) {
    error_log('S3 Drive Error: File non presente in $_FILES');
    wp_die('Errore: Nessun file caricato');
}

if ($_FILES['fileUpload']['error'] !== UPLOAD_ERR_OK) {
    $error_msg = 'Errore durante il caricamento del file. Codice errore: ' . $_FILES['fileUpload']['error'];
    error_log('S3 Drive Error: ' . $error_msg);
    wp_die($error_msg);
}

// Carica funzioni helper per cartelle S3
require_once(get_template_directory() . '/includes/s3-cartelle-functions.php');

// Recupera dati - ora usa l'ID del post type "cartelle"
$cartellaID = isset($_POST['cartellaID']) ? intval($_POST['cartellaID']) : 0;
$file = $_FILES['fileUpload'];

// Verifica che la cartella esista
if ($cartellaID <= 0) {
    wp_die('Cartella non valida');
}

// Verifica che la cartella esista e sia valida
$cartella_post = get_post($cartellaID);
if (!$cartella_post || $cartella_post->post_type !== 'cartelle' || $cartella_post->post_status !== 'publish') {
    wp_die('La cartella selezionata non esiste o non è valida');
}

// Ottieni il percorso S3 della cartella
$cartellaPath = get_s3_folder_path($cartellaID);
if (empty($cartellaPath)) {
    wp_die('Errore: Impossibile determinare il percorso della cartella');
}

// Verifica dimensione file
$maxSize = S3_MAX_UPLOAD_SIZE * 1024 * 1024; // MB to bytes
if ($file['size'] > $maxSize) {
    wp_die('File troppo grande. Dimensione massima: ' . S3_MAX_UPLOAD_SIZE . ' MB');
}

// Verifica tipo file
$allowedTypes = S3_ALLOWED_TYPES;
$fileMime = mime_content_type($file['tmp_name']);
if (!in_array($fileMime, $allowedTypes)) {
    wp_die('Tipo di file non consentito');
}

// Sanitize nome file
if (function_exists('sanitize_file_name')) {
    $fileName = sanitize_file_name($file['name']);
} else {
    // Fallback: sanitizzazione manuale
    $fileName = preg_replace('/[^a-zA-Z0-9._-]/', '-', $file['name']);
}

// Upload su S3 - usa il percorso della cartella
try {
    $uploadResult = $s3->uploadFile($file['tmp_name'], $cartellaPath, $fileName);
    
    if (!$uploadResult['success']) {
        $error_msg = 'Errore durante l\'upload su S3: ' . (isset($uploadResult['error']) ? $uploadResult['error'] : 'Errore sconosciuto');
        error_log('S3 Drive Error: ' . $error_msg);
        wp_die($error_msg);
    }
} catch (Exception $e) {
    error_log('S3 Drive Exception: ' . $e->getMessage());
    error_log('S3 Drive Stack Trace: ' . $e->getTraceAsString());
    wp_die('Errore durante l\'upload su S3: ' . $e->getMessage());
}

// Salva il collegamento file-cartella in una tabella/opzione WordPress
// Usiamo un'opzione WordPress per tracciare i file S3 e le loro cartelle
$s3_files_registry = get_option('s3_files_registry', array());
if (!is_array($s3_files_registry)) {
    $s3_files_registry = array();
}

// Salva il collegamento: key S3 -> cartella ID
$file_key = $uploadResult['key'];
$s3_files_registry[$file_key] = array(
    'cartella_id' => $cartellaID,
    'file_name' => $fileName,
    'uploaded_at' => current_time('mysql'),
    'uploaded_by' => get_current_user_id()
);

update_option('s3_files_registry', $s3_files_registry);

// Log dell'operazione
if (function_exists('write_log')) {
    write_log('File caricato su S3: ' . $fileName . ' nella cartella ID ' . $cartellaID . ' (path: ' . $cartellaPath . ', key: ' . $file_key . ') da utente ' . get_current_user_id());
}
error_log('S3 Drive: File caricato - Nome: ' . $fileName . ', Cartella ID: ' . $cartellaID . ', Path: ' . $cartellaPath);

// Mostra pagina di caricamento e redirect
require_once(get_template_directory() . '/includes/s3-redirect-loader.php');
s3_show_loading_redirect(
    home_url('/elenco-drive-s3/?success=upload'),
    'File caricato con successo!'
);

