<?php
/**
 * Template Name: Nuova Cartella S3
 * Crea una nuova cartella direttamente su Cloudflare R2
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
if (!isset($_POST['nuova_cartella_s3_nonce']) || !wp_verify_nonce($_POST['nuova_cartella_s3_nonce'], 'nuova_cartella_s3_action')) {
    error_log('S3 Drive Error: Verifica nonce fallita');
    wp_die('Verifica di sicurezza fallita');
}

// Carica funzioni helper per cartelle S3
require_once(get_template_directory() . '/includes/s3-cartelle-functions.php');

// Recupera dati
$cartellaNome = sanitize_text_field($_POST['nuovaCartellaNome']);
$cartellaDescr = sanitize_textarea_field($_POST['nuovaCartellaDescr']);
$cartellaPadreID = isset($_POST['nuovaCartellaPadre']) ? intval($_POST['nuovaCartellaPadre']) : 0;

if (empty($cartellaNome)) {
    wp_die('Il nome della cartella è obbligatorio');
}

// Verifica che la cartella padre esista (se specificata)
if ($cartellaPadreID > 0) {
    $parent_post = get_post($cartellaPadreID);
    if (!$parent_post || $parent_post->post_type !== 'cartelle' || $parent_post->post_status !== 'publish') {
        wp_die('La cartella padre selezionata non esiste o non è valida');
    }
}

// Crea la cartella come post type "cartelle"
$cartella_id = create_s3_cartella($cartellaNome, $cartellaDescr, $cartellaPadreID);

if (is_wp_error($cartella_id)) {
    $error_msg = 'Errore durante la creazione della cartella: ' . $cartella_id->get_error_message();
    error_log('S3 Drive Error: ' . $error_msg);
    wp_die($error_msg);
}

// Log dell'operazione
if (function_exists('write_log')) {
    write_log('Cartella S3 creata (post type): ' . $cartellaNome . ' (ID: ' . $cartella_id . ') da utente ' . get_current_user_id());
}
error_log('S3 Drive: Cartella creata con post type - ID: ' . $cartella_id . ', Nome: ' . $cartellaNome);

// Mostra pagina di caricamento e redirect
require_once(get_template_directory() . '/includes/s3-redirect-loader.php');
s3_show_loading_redirect(
    home_url('/elenco-drive-s3/?success=cartella_creata'),
    'Cartella creata con successo!'
);

