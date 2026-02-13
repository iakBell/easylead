<?php
/*Template name: carica contenuto chat*/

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

// Debug: log dei dati ricevuti PRIMA della verifica
// error_log('=== DEBUG carica-contenuto-chat.php ===');
// error_log('POST _wpnonce presente: ' . (isset($_POST['_wpnonce']) ? 'SI' : 'NO'));
// error_log('POST _wpnonce valore: ' . (isset($_POST['_wpnonce']) ? $_POST['_wpnonce'] : 'VUOTO'));
// error_log('User logged in: ' . (is_user_logged_in() ? 'SI' : 'NO'));
// error_log('User ID: ' . get_current_user_id());

// Verifica nonce per CSRF protection
if (!isset($_POST['_wpnonce'])) {
    // error_log('ERRORE: Nonce non presente nella richiesta POST');
    wp_send_json_error(array('message' => 'Token di sicurezza non presente nella richiesta'), 403);
}

$nonce_verificato = wp_verify_nonce($_POST['_wpnonce'], 'carica_contenuto_chat_nonce');
// error_log('Risultato wp_verify_nonce: ' . ($nonce_verificato ? 'VALIDO' : 'NON VALIDO'));

if (!$nonce_verificato) {
    // error_log('ERRORE: Verifica nonce fallita');
    wp_send_json_error(array(
        'message' => 'Token di sicurezza non valido o scaduto. Ricarica la pagina per ottenere un nuovo token.'
    ), 403);
}

// error_log('Nonce verificato con successo');

// Validazione e sanitizzazione dei dati in input
$chatID = isset($_POST['chatIDP']) ? intval($_POST['chatIDP']) : 0;
// error_log('Chat ID ricevuto: ' . $chatID);

// Validazione ID risorsa
if ($chatID <= 0) {
    wp_send_json_error(array('message' => 'ID chat non valido'), 400);
}

// Verifica che il post esista e sia una risorsa
$post = get_post($chatID);
if (!$post || $post->post_type !== 'chat') {
    wp_send_json_error(array('message' => 'Chat non trovata'), 404);
}

// Recupera il contenuto e il titolo della chat
$contenuto_html = get_post_field('post_content', $chatID);
$titolo_chat = get_the_title($chatID);
$chat_admin = get_post_meta($chatID, 'chatAmministratori', true);
$chatTipo = get_post_meta($chatID, 'chatTipo', true);
$chat_divieto_scrittura = get_post_meta($chatID, 'chatDivietoScrittura', true);
$chat_partecipanti = get_post_meta($chatID, 'chatPartecipanti', true);
$chat_notifiche_partecipanti = get_post_meta($chatID, 'chatNotifichePartecipanti', true);
$chat_creatore = get_post_meta($chatID, 'chatCreatore', true);

// Aggiorna le notifiche: imposta a "n" la notifica dell'utente loggato
if ($chat_partecipanti && $chat_notifiche_partecipanti) {
    $current_user_id = get_current_user_id();
    
    // Converti le stringhe in array
    $chat_partecipantiArray = array_filter(array_map('trim', explode(',', $chat_partecipanti)), 'strlen');
    $chat_notifiche_partecipantiArray = array_filter(array_map('trim', explode(',', $chat_notifiche_partecipanti)), 'strlen');
    
    // Trova l'indice dell'utente loggato nell'array dei partecipanti
    $indice = array_search((string) $current_user_id, $chat_partecipantiArray, true);
    
    // Se l'utente è presente e l'indice è valido, aggiorna la notifica
    if ($indice !== false && isset($chat_notifiche_partecipantiArray[$indice])) {
        $chat_notifiche_partecipantiArray[$indice] = 'n';
        
        // Ricostruisci la stringa e salva
        $chat_notifiche_partecipanti = implode(',', $chat_notifiche_partecipantiArray);
        update_post_meta($chatID, 'chatNotifichePartecipanti', $chat_notifiche_partecipanti);
    }
}

// Array per i nomi dei partecipanti (usato per chat tipo "g" e per altre chat)
$nomiPartecipanti = array();

if ($chat_partecipanti) {
    $current_user_id = get_current_user_id();
    $chatPartecipantiArray = array_filter(array_map('trim', explode(',', $chat_partecipanti)), 'strlen');

    foreach ($chatPartecipantiArray as $partecipante_id) {
        if ((int) $partecipante_id === $current_user_id) {
            continue;
        }
        $utente = get_user_by('id', (int) $partecipante_id);
        if ($utente) {
            $nome_partecipante = trim($utente->first_name . ' ' . $utente->last_name);
            if ($nome_partecipante === '') {
                $nome_partecipante = $utente->display_name;
            }
            if ($nome_partecipante !== '') {
                $nomiPartecipanti[] = $nome_partecipante;
            }
        }
    }

    // Per chat tipo diverso da "g", usa i nomi come titolo
    if ($chatTipo !== 'g' && !empty($nomiPartecipanti)) {
        $titolo_chat = implode(' - ', $nomiPartecipanti);
    }
}

// Risposta di successo con contenuto HTML, titolo e riferimento al foglio di stile
wp_send_json_success(array(
    'message' => 'Contenuto chat caricato con successo',
    'contenuto_html' => $contenuto_html,
    'titolo_chat' => esc_html($titolo_chat),
    'stylesheet' => get_stylesheet_uri(),
    'chat_id' => $chatID,
    'updated_at' => current_time('mysql'),
    'chatAmministratori' => $chat_admin,
    'chatDivietoScrittura' => $chat_divieto_scrittura,
    'chatTipo' => $chatTipo,
    'chatPartecipanti' => $chat_partecipanti,
    'chatCreatore' => $chat_creatore,
    'nomiPartecipanti' => $nomiPartecipanti, // Nomi dei partecipanti per chat tipo "g"
    'chatNotifichePartecipanti' => $chat_notifiche_partecipanti,
));
?>
