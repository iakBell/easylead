<?php
/*Template name: elimina messaggio chat*/

// Include WordPress bootstrap
require_once( dirname(__FILE__) . '/../../../wp-load.php' );

// Verifica che sia una richiesta POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    wp_send_json_error(array('message' => 'Metodo non consentito'), 405);
}

// Verifica autenticazione utente
if (!is_user_logged_in()) {
    wp_send_json_error(array('message' => 'Accesso richiesto'), 401);
}

// Verifica nonce per CSRF protection
if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'elimina_messaggio_nonce')) {
    wp_send_json_error(array('message' => 'Token di sicurezza non valido'), 403);
}

// Validazione e sanitizzazione dei dati in input
$chatID = isset($_POST['chatIDP']) ? intval($_POST['chatIDP']) : 0;
$numeroMessaggio = isset($_POST['numeroMessaggioP']) ? intval($_POST['numeroMessaggioP']) : 0;

// Debug: log dei dati ricevuti
error_log('Debug - Chat ID ricevuto: ' . $chatID);
error_log('Debug - Numero messaggio ricevuto: ' . $numeroMessaggio);

// Validazione ID chat
if ($chatID <= 0) {
    wp_send_json_error(array('message' => 'ID chat non valido'), 400);
}

// Validazione numero messaggio
if ($numeroMessaggio <= 0) {
    wp_send_json_error(array('message' => 'Numero messaggio non valido'), 400);
}

// Verifica che il post esista e sia una chat
$post = get_post($chatID);
if (!$post || $post->post_type !== 'chat') {
    wp_send_json_error(array('message' => 'Chat non trovata'), 404);
}

// Recupera il contenuto attuale del post
$contenuto = $post->post_content;

// Se il contenuto è vuoto, non c'è nulla da eliminare
if (empty($contenuto)) {
    wp_send_json_error(array('message' => 'Il contenuto della chat è vuoto'), 400);
}

// Usa DOMDocument per parsare l'HTML
libxml_use_internal_errors(true);
$dom = new DOMDocument();
// Avvolgi il contenuto in un div per gestire HTML parziale
$html_wrapper = '<div id="temp-wrapper">' . $contenuto . '</div>';
$dom->loadHTML('<?xml encoding="UTF-8">' . $html_wrapper, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

// Trova tutti gli elementi con classe "messaggio"
$xpath = new DOMXPath($dom);
$messaggi = $xpath->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' messaggio ')]");

// Verifica che il numero messaggio sia valido
if ($numeroMessaggio > $messaggi->length || $messaggi->length == 0) {
    wp_send_json_error(array('message' => 'Numero messaggio non valido'), 400);
}

// Rimuovi l'elemento corrispondente al numero messaggio (1-based, quindi -1 per l'indice)
$messaggioDaEliminare = $messaggi->item($numeroMessaggio - 1);
if ($messaggioDaEliminare) {
    $messaggioDaEliminare->parentNode->removeChild($messaggioDaEliminare);
}

// Estrai il contenuto dal wrapper
$wrapper = $dom->getElementById('temp-wrapper');
if ($wrapper) {
    $contenutoAggiornato = '';
    foreach ($wrapper->childNodes as $child) {
        $contenutoAggiornato .= $dom->saveHTML($child);
    }
} else {
    // Fallback: salva tutto l'HTML e rimuovi i tag aggiunti
    $contenutoAggiornato = $dom->saveHTML();
    // Rimuovi il tag XML encoding se presente
    $contenutoAggiornato = preg_replace('/^<\?xml encoding="UTF-8"\?>/', '', $contenutoAggiornato);
    // Rimuovi i tag html/body se aggiunti da DOMDocument
    $contenutoAggiornato = preg_replace('/^<!DOCTYPE[^>]*>/i', '', $contenutoAggiornato);
    $contenutoAggiornato = preg_replace('/^<html[^>]*>/i', '', $contenutoAggiornato);
    $contenutoAggiornato = preg_replace('/<\/html>$/i', '', $contenutoAggiornato);
    $contenutoAggiornato = preg_replace('/^<body[^>]*>/i', '', $contenutoAggiornato);
    $contenutoAggiornato = preg_replace('/<\/body>$/i', '', $contenutoAggiornato);
    // Rimuovi il wrapper se presente
    $contenutoAggiornato = preg_replace('/^<div id="temp-wrapper">/i', '', $contenutoAggiornato);
    $contenutoAggiornato = preg_replace('/<\/div>$/i', '', $contenutoAggiornato);
}

$contenutoAggiornato = trim($contenutoAggiornato);

// Aggiorna il post
$update_result = wp_update_post(array(
    'ID' => $chatID,
    'post_content' => $contenutoAggiornato,
), true);

if (is_wp_error($update_result)) {
    wp_send_json_error(array(
        'message' => 'Errore durante l\'eliminazione del messaggio',
        'details' => $update_result->get_error_message(),
    ), 500);
}

wp_send_json_success(array(
    'message' => 'Messaggio eliminato con successo',
    'chat_id' => $chatID,
    'numero_messaggio' => $numeroMessaggio,
    'updated_at' => current_time('mysql'),
));
?>

