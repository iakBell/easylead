<?php
/*Template name: aggiorna chat*/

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
if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'update_chat_nonce')) {
    wp_send_json_error(array('message' => 'Token di sicurezza non valido'), 403);
}

// Validazione e sanitizzazione dei dati in input
$risorsa_id = isset($_POST['risorsaP']) ? intval($_POST['risorsaP']) : 0;
$contenuto_html = isset($_POST['contenutoP']) ? $_POST['contenutoP'] : '';

// Debug: log dei dati ricevuti
error_log('Debug - Risorsa ID ricevuto: ' . $risorsa_id);
error_log('Debug - Contenuto ricevuto (PRESERVATO): ' . substr($contenuto_html, 0, 200) . '...');
error_log('Debug - Nonce ricevuto: ' . (isset($_POST['_wpnonce']) ? $_POST['_wpnonce'] : 'NON PRESENTE'));

// Validazione ID risorsa
if ($risorsa_id <= 0) {
    wp_send_json_error(array('message' => 'ID risorsa non valido'), 400);
}

// Verifica che il post esista e sia una risorsa
$post = get_post($risorsa_id);
if (!$post || $post->post_type !== 'risorse') {
    wp_send_json_error(array('message' => 'Risorsa non trovata'), 404);
}

// NON sanitizzare il contenuto HTML per preservare JavaScript e HTML completo
// Il contenuto della chat deve mantenere tutti i tag HTML e JavaScript per funzionare correttamente
// $contenuto_html = wp_kses_post($contenuto_html); // RIMOSSO - cancellava JavaScript

// Rimuovi temporaneamente i filtri che sanitizzano il contenuto
// Questo è necessario per preservare JavaScript e HTML completo
kses_remove_filters();

// risorsaAlert: ID responsabile (risorsaResp) + ID utenti con ruolo agentehr, separati da virgola (sovrascrive il valore precedente)
$risorsaResp = get_post_meta($risorsa_id, 'risorsaResp', true);
$risorsaAlert_ids = array();
if (!empty($risorsaResp)) {
    $risorsaAlert_ids[] = (int) $risorsaResp;
}
$agentehr_users = get_users(array('role' => 'agentehr', 'fields' => 'ID'));
if (!empty($agentehr_users)) {
    foreach ($agentehr_users as $uid) {
        $risorsaAlert_ids[] = (int) $uid;
    }
}
$risorsaAlert_ids = array_unique(array_filter($risorsaAlert_ids));
$risorsaAlert_value = implode(',', $risorsaAlert_ids);

// Aggiornamento del post usando WordPress API
$updated = wp_update_post(array(
    'ID' => $risorsa_id,
    'post_content' => $contenuto_html,
    'meta_input' => array(
        'risorsaAlert' => $risorsaAlert_value
    )
));

// Ripristina i filtri di sicurezza
kses_init_filters();

// Gestione del risultato
if (is_wp_error($updated)) {
    error_log('Errore aggiornamento risorsa ID ' . $risorsa_id . ': ' . $updated->get_error_message());
    wp_send_json_error(array('message' => 'Errore durante l\'aggiornamento della chat'), 500);
}

if ($updated === 0) {
    wp_send_json_error(array('message' => 'Nessuna modifica effettuata'), 200);
}

// Log dell'operazione per audit
error_log('Chat risorsa ID ' . $risorsa_id . ' aggiornata da utente ID ' . get_current_user_id());
error_log('Debug - Contenuto salvato: ' . substr($contenuto_html, 0, 200) . '...');

// Invio notifica email al Sales manager del negozio a cui è collegata la risorsa
// Il negozio si trova cercando l'id utente della risorsa (risorsaUser) in negStoremanagerRif o negAgentiRif dei negozi
try {
if (function_exists('send_notification') || function_exists('send_notification_to_roles')) {
    $risorsaNome    = get_post_meta($risorsa_id, 'risorsaNome', true);
    $risorsaCognome = get_post_meta($risorsa_id, 'risorsaCognome', true);
    $risorsaUser    = get_post_meta($risorsa_id, 'risorsaUser', true);
    $risorsaUser    = $risorsaUser ? (int) $risorsaUser : 0;

    $current_user = wp_get_current_user();
    $nomeRisorsaCompleto = trim($risorsaNome . ' ' . $risorsaCognome);
    if ($nomeRisorsaCompleto === '') {
        $nomeRisorsaCompleto = get_the_title($risorsa_id);
    }
    $subject = 'Nuovo commento per la risorsa ' . $nomeRisorsaCompleto;
    $linkRisorsa = home_url('/risorsa?rsr=' . $risorsa_id);

    $contenuto_per_email = '';
    if (!empty($_POST['contenutoTestoP'])) {
        $contenuto_per_email = sanitize_textarea_field( wp_unslash( $_POST['contenutoTestoP'] ) );
    }
    if ($contenuto_per_email === '' && !empty($contenuto_html)) {
        if (class_exists('DOMDocument')) {
            libxml_use_internal_errors(true);
            $dom = new DOMDocument();
            $dom->loadHTML(mb_convert_encoding($contenuto_html, 'HTML-ENTITIES', 'UTF-8'));
            libxml_clear_errors();
            $xpath = new DOMXPath($dom);
            $spans = $xpath->query('//span[contains(concat(" ", normalize-space(@class), " "), " msgAutore ")]');
            if ($spans && $spans->length > 0) {
                $ultimoSpan = $spans->item($spans->length - 1);
                $contenuto_per_email = trim($ultimoSpan->textContent);
            }
        }
        if ($contenuto_per_email === '') {
            $contenuto_per_email = wp_strip_all_tags($contenuto_html);
        }
    }
    if ($contenuto_per_email === '') {
        $contenuto_per_email = '(Nessun testo del commento)';
    }

    $body  = '<html><head><meta charset="UTF-8"></head><body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">';
    $body .= '<div style="max-width: 800px; margin: 0 auto; padding: 20px;">';
    $body .= '<p>L\'utente <strong>' . esc_html($current_user->user_login) . '</strong> ha inserito un nuovo commento per <strong>' . esc_html($nomeRisorsaCompleto) . '</strong>.</p>';
    $body .= '<div style="padding: 15px; border: 1px solid #eee; background-color: #fafafa;">' . nl2br(esc_html($contenuto_per_email)) . '</div>';
    $body .= '<p style="margin-top: 20px;">Vai alla scheda: <a href="' . esc_url($linkRisorsa) . '" style="color: #007cba; text-decoration: none;">' . esc_html($linkRisorsa) . '</a></p>';
    $body .= '</div></body></html>';

    $salesmanager_email = null;
    if ($risorsaUser > 0) {
        $the_query_negozi = new WP_Query(array(
            'post_type'      => 'negozi',
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'fields'         => 'ids'
        ));
        foreach ($the_query_negozi->posts as $negozio_id) {
            $negStoremanagerRif = get_post_meta($negozio_id, 'negStoremanagerRif', true);
            $negAgentiRif       = get_post_meta($negozio_id, 'negAgentiRif', true);
            $storemanager_ids   = $negStoremanagerRif ? array_filter(array_map('intval', explode(',', $negStoremanagerRif))) : array();
            $agenti_ids         = $negAgentiRif ? array_filter(array_map('intval', explode(',', $negAgentiRif))) : array();
            if (in_array($risorsaUser, $storemanager_ids, true) || in_array($risorsaUser, $agenti_ids, true)) {
                $sm_id = get_post_meta($negozio_id, 'negSalesmanagerRif', true);
                $sm_id = $sm_id ? (int) $sm_id : 0;
                if ($sm_id > 0) {
                    $sm_user = get_user_by('id', $sm_id);
                    if ($sm_user && !empty($sm_user->user_email)) {
                        $salesmanager_email = $sm_user->user_email;
                        break;
                    }
                }
            }
        }
        wp_reset_postdata();
    }

    $agentehr_emails = array();
    $agentehr_users = get_users(array('role' => 'agentehr', 'fields' => array('user_email')));
    foreach ($agentehr_users as $u) {
        if (!empty($u->user_email)) {
            $agentehr_emails[] = $u->user_email;
        }
    }
    $agentehr_emails = array_unique(array_filter($agentehr_emails));

    if ($salesmanager_email && function_exists('send_notification')) {
        $to_emails = array_merge(array($salesmanager_email), $agentehr_emails);
        $to_emails = array_unique(array_filter($to_emails));
        $result_notifica = send_notification(array(
            'to'      => $to_emails,
            'subject' => $subject,
            'body'    => $body,
            'bcc'     => array('i.bellavia@easydigitalgroup.it')
        ));
        if (isset($result_notifica['success']) && !$result_notifica['success']) {
            error_log('aggiorna-chat.php - Errore invio notifica al sales manager e agentehr: ' . (isset($result_notifica['message']) ? $result_notifica['message'] : ''));
        } else {
            error_log('aggiorna-chat.php - Notifica inviata al sales manager e agentehr per la risorsa ID ' . $risorsa_id);
        }
    } elseif (function_exists('send_notification_to_roles')) {
        // Fallback: nessun negozio/sales manager trovato, invio al ruolo agentehr
        $result_notifica = send_notification_to_roles(
            array('agentehr'),
            $subject,
            $body,
            array('bcc' => array('i.bellavia@easydigitalgroup.it'))
        );
        if (isset($result_notifica['success']) && !$result_notifica['success']) {
            error_log('aggiorna-chat.php - Errore invio notifica fallback agentehr: ' . $result_notifica['message']);
        } else {
            error_log('aggiorna-chat.php - Notifica fallback inviata ad agentehr (nessun negozio collegato) per risorsa ID ' . $risorsa_id);
        }
    }
} else {
    error_log('aggiorna-chat.php - Funzioni send_notification / send_notification_to_roles non disponibili.');
}
} catch (Exception $e) {
    error_log('aggiorna-chat.php - Eccezione durante invio notifica: ' . $e->getMessage());
} catch (Throwable $e) {
    error_log('aggiorna-chat.php - Errore durante invio notifica: ' . $e->getMessage());
}

// Risposta di successo
wp_send_json_success(array(
    'message' => 'Chat aggiornata con successo',
    'risorsa_id' => $risorsa_id,
    'updated_at' => current_time('mysql')
));
?>
