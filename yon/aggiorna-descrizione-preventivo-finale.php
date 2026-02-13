<?php
/*Template name: aggiorna descrizione preventivo finale*/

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

// Verifica permessi utente
// if (!current_user_can('edit_posts')) {
//     wp_send_json_error(array('message' => 'Permessi insufficienti'), 403);
// }

// Verifica nonce per CSRF protection
if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'update_preventivo_finale')) {
    wp_send_json_error(array('message' => 'Token di sicurezza non valido'), 403);
}

// Validazione e sanitizzazione dei dati in input
$preventivo_id = isset($_POST['preventivoP']) ? intval($_POST['preventivoP']) : 0;
$html_content = isset($_POST['modprevContentFinale']) ? $_POST['modprevContentFinale'] : '';

// Debug: log dei dati ricevuti
error_log('Debug - Preventivo ID ricevuto: ' . $preventivo_id);
error_log('Debug - HTML Content ricevuto: ' . substr($html_content, 0, 100) . '...');
error_log('Debug - Nonce ricevuto: ' . (isset($_POST['_wpnonce']) ? $_POST['_wpnonce'] : 'NON PRESENTE'));

// Validazione ID preventivo
if ($preventivo_id <= 0) {
    wp_send_json_error(array('message' => 'ID preventivo non valido'), 400);
}

// Verifica che il post esista e sia un prodotto
$post = get_post($preventivo_id);
if (!$post || $post->post_type !== 'preventivi') {
    wp_send_json_error(array('message' => 'Preventivo non trovato'), 404);
}

// Sanitizzazione del contenuto HTML
$html_content = wp_kses_post($html_content);

// Aggiornamento del post usando WordPress API
$updated = wp_update_post(array(
    'ID' => $preventivo_id,
    'meta_input' => array(
        'prevNotaFinale' => $html_content
    )
));

// Gestione del risultato
if (is_wp_error($updated)) {
    error_log('Errore aggiornamento preventivo ID ' . $preventivo_id . ': ' . $updated->get_error_message());
    wp_send_json_error(array('message' => 'Errore durante l\'aggiornamento del prodotto'), 500);
}

if ($updated === 0) {
    wp_send_json_error(array('message' => 'Nessuna modifica effettuata'), 200);
}

// Log dell'operazione per audit
error_log('Preventivo ID ' . $preventivo_id . ' aggiornato da utente ID ' . get_current_user_id());

// Risposta di successo
wp_send_json_success(array(
    'message' => '<i id="gear" class="ph-fill ph-gear-six font-60 text-rosso mb-4"></i><br>Descrizione prodotto aggiornata con successo. Resta su questa pagina...',
    'product_id' => $preventivo_id,
    'updated_at' => current_time('mysql')
));
?>
