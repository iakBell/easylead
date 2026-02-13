<?php
/*Template name: modifica nota corsista*/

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
if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'update_corsista_intro_nonce')) {
    wp_send_json_error(array('message' => 'Token di sicurezza non valido'), 403);
}

// Validazione e sanitizzazione dei dati in input
$corsista_id = isset($_POST['corsistaP']) ? intval($_POST['corsistaP']) : 0;
$html_content = isset($_POST['modNotaCorsistaContent']) ? $_POST['modNotaCorsistaContent'] : '';
$formaz_id = isset($_POST['formazP']) ? intval($_POST['formazP']) : 0;
echo "$corsista_id<br>";
echo "$html_content<br>";
echo "$formaz_id<br>";
// Debug: log dei dati ricevuti
error_log('Debug - Corsista ID ricevuto: ' . $corsista_id);
error_log('Debug - HTML Content ricevuto: ' . substr($html_content, 0, 100) . '...');
error_log('Debug - Nonce ricevuto: ' . (isset($_POST['_wpnonce']) ? $_POST['_wpnonce'] : 'NON PRESENTE'));

// Validazione ID corsista
if ($corsista_id <= 0) {
    wp_send_json_error(array('message' => 'ID preventivo non valido'), 400);
}

// Verifica che il post esista e sia un prodotto
$post = get_post($corsista_id);
if (!$post || $post->post_type !== 'corsisti') {
    wp_send_json_error(array('message' => 'Corsista non trovato'), 404);
}

// Sanitizzazione del contenuto HTML
$html_content = wp_kses_post($html_content);

// Aggiornamento del post usando WordPress API
$updated = wp_update_post(array(
    'ID' => $corsista_id,
    'post_content' => $html_content
    )
);

// Gestione del risultato
if (is_wp_error($updated)) {
    error_log('Errore aggiornamento corsista ID ' . $corsista_id . ': ' . $updated->get_error_message());
    wp_send_json_error(array('message' => 'Errore durante l\'aggiornamento della nota corsista'), 500);
}

if ($updated === 0) {
    wp_send_json_error(array('message' => 'Nessuna modifica effettuata'), 200);
}

// Log dell'operazione per audit
error_log('Nota corsista ID ' . $corsista_id . ' aggiornato da utente ID ' . get_current_user_id());

// Risposta di successo
wp_send_json_success(array(
    'message' => '<i id="gear" class="ph-fill ph-gear-six font-60 text-rosso mb-4"></i><br>Nota corsista aggiornata con successo. Resta su questa pagina...',
    'product_id' => $corsista_id,
    'updated_at' => current_time('mysql')
));
?>
