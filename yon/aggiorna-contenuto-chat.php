<?php
/*Template name: aggiorna contenuto chat*/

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
if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'invia_messaggio_nonce')) {
    wp_send_json_error(array('message' => 'Token di sicurezza non valido'), 403);
}

// Validazione e sanitizzazione dei dati in input
$chatID = isset($_POST['chatIDP']) ? intval($_POST['chatIDP']) : 0;
$contenuto = isset($_POST['contenutoP']) ? wp_kses_post($_POST['contenutoP']) : '';
$idAutore = isset($_POST['idAutoreP']) ? intval($_POST['idAutoreP']) : 0;

// Debug: log dei dati ricevuti
error_log('Debug - Chat ID ricevuto: ' . $chatID);
error_log('Debug - Nonce ricevuto: ' . (isset($_POST['_wpnonce']) ? $_POST['_wpnonce'] : 'NON PRESENTE'));
error_log('Debug - Lunghezza contenuto ricevuto: ' . strlen($contenuto));
error_log('Debug - ID autore ricevuto: ' . $idAutore);

// Validazione ID risorsa
if ($chatID <= 0) {
    wp_send_json_error(array('message' => 'ID chat non valido'), 400);
}

// Verifica che il post esista e sia una risorsa
$post = get_post($chatID);
if (!$post || $post->post_type !== 'chat') {
    wp_send_json_error(array('message' => 'Chat non trovata'), 404);
}

$chat_divieto_scrittura_raw = get_post_meta($chatID, 'chatDivietoScrittura', true);
$chat_divieto_scrittura_array = array_filter(array_map('trim', explode(',', $chat_divieto_scrittura_raw)));
if ($idAutore > 0 && in_array((string) $idAutore, $chat_divieto_scrittura_array, true)) {
    wp_send_json_error(array('message' => 'Non hai i permessi per scrivere in questa chat'), 403);
}

if ($contenuto === '') {
    wp_send_json_error(array('message' => 'Il contenuto della chat non può essere vuoto'), 400);
}
// carico la chat per prelevare la var
$the_queryChat = new WP_Query( array( 'post_type' => 'chat', 'page_id' => $chatID) );
if ( $the_queryChat->have_posts() ) {
    while ( $the_queryChat->have_posts() ) {
        $the_queryChat->the_post();
        $chatNotifichePartecipanti = get_post_meta($post->ID, 'chatNotifichePartecipanti', true);
        $chatNotifichePartecipantiArray = array_filter(array_map('trim', explode(',', $chatNotifichePartecipanti)));
    }
}

for ($i = 0; $i < count($chatNotifichePartecipantiArray); $i++) {
    if ($chatNotifichePartecipantiArray[$i] == "n") {
        $chatNotifichePartecipantiArray[$i]="s";
    }
}
$chatNotifichePartecipanti = implode(',', $chatNotifichePartecipantiArray);
update_post_meta($chatID, 'chatNotifichePartecipanti', $chatNotifichePartecipanti);
$update_result = wp_update_post(array(
    'ID' => $chatID,
    'post_content' => $contenuto,
), true);

if (is_wp_error($update_result)) {
    wp_send_json_error(array(
        'message' => 'Errore durante l\'aggiornamento del contenuto della chat',
        'details' => $update_result->get_error_message(),
    ), 500);
}

wp_send_json_success(array(
    'message' => 'Contenuto chat aggiornato con successo',
    'chat_id' => $chatID,
    'updated_at' => current_time('mysql'),
));
?>
