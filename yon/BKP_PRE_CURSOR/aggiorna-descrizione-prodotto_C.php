<?php
/*Template name: aggiorna descrizione prodotto*/

// Verifica che WordPress sia caricato
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Verifica che l'utente sia autenticato e abbia i permessi
if (!current_user_can('edit_posts')) {
    wp_die(__('Non hai i permessi per eseguire questa operazione.', 'text-domain'));
}

// Verifica il nonce per la sicurezza CSRF
if (!isset($_POST['aggiorna_descrizione_nonce']) || 
    !wp_verify_nonce($_POST['aggiorna_descrizione_nonce'], 'aggiorna_descrizione_prodotto')) {
    wp_die(__('Verifica di sicurezza fallita. Riprova.', 'text-domain'));
}

// Verifica che sia una richiesta POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    wp_die(__('Metodo non consentito.', 'text-domain'));
}

// Validazione e sanitizzazione dei parametri
$prodotto_id = isset($_POST['prodottoP']) ? intval($_POST['prodottoP']) : 0;
$html_content = isset($_POST['htmlP']) ? wp_kses_post($_POST['htmlP']) : '';

// Verifica che l'ID prodotto sia valido
if ($prodotto_id <= 0) {
    wp_die(__('ID prodotto non valido.', 'text-domain'));
}

// Verifica che il prodotto esista
$prodotto = get_post($prodotto_id);
if (!$prodotto || $prodotto->post_type !== 'post') {
    wp_die(__('Prodotto non trovato.', 'text-domain'));
}

// Aggiorna il prodotto usando le funzioni WordPress
$update_result = wp_update_post(array(
    'ID' => $prodotto_id,
    'post_content' => $html_content,
    'post_modified' => current_time('mysql'),
    'post_modified_gmt' => current_time('mysql', 1)
));

// Gestione del risultato
if (is_wp_error($update_result)) {
    $error_message = $update_result->get_error_message();
    wp_die(sprintf(__('Errore durante l\'aggiornamento: %s', 'text-domain'), $error_message));
} else {
    // Log dell'operazione per audit
    error_log(sprintf(
        'Prodotto ID %d aggiornato da utente %s (IP: %s)',
        $prodotto_id,
        wp_get_current_user()->user_login,
        $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    ));
    
    // Redirect con messaggio di successo
    wp_redirect(add_query_arg(
        array(
            'updated' => '1',
            'prodotto_id' => $prodotto_id
        ),
        wp_get_referer()
    ));
    exit;
}
?>
