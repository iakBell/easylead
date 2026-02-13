<?php
/*Template name: aggiorna formazione*/

// Verifica che sia una richiesta POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    wp_die('Metodo non consentito', 'Errore', array('response' => 405));
}

// Verifica nonce per sicurezza
if (!isset($_POST['aggiorna_formazione_nonce']) || !wp_verify_nonce($_POST['aggiorna_formazione_nonce'], 'aggiorna_formazione_action')) {
    wp_die('Verifica di sicurezza fallita', 'Errore di sicurezza', array('response' => 403));
}

// Verifica permessi utente
if (!current_user_can('edit_posts')) {
    wp_die('Permessi insufficienti', 'Accesso negato', array('response' => 403));
}

// Sanitizzazione e validazione dei dati in input
$frmIdP = intval($_POST['frmIdP']);
$minTuttiPackP = sanitize_text_field($_POST['minTuttiPackP']);
$qualePackP = intval($_POST['qualePackP']);
$durataPackP = intval($_POST['durataPackP']);

// Validazione dei dati
if ($frmIdP <= 0 || $qualePackP < 0 || $durataPackP < 0) {
    wp_die('Dati non validi', 'Errore di validazione', array('response' => 400));
}

// Verifica che il post esista
$post = get_post($frmIdP);
if (!$post) {
    wp_die('Formazione non trovata', 'Errore', array('response' => 404));
}

try {
    // Elaborazione dei dati
    $minTuttiPackPArray = explode(",", $minTuttiPackP);
    
    // Verifica che l'indice del pacchetto sia valido
    if (!isset($minTuttiPackPArray[$qualePackP])) {
        wp_die('Indice pacchetto non valido', 'Errore di validazione', array('response' => 400));
    }
    
    $minAttuali = intval($minTuttiPackPArray[$qualePackP]);
    $minTuttiPackPArray[$qualePackP] = $minAttuali + $durataPackP;
    $minTuttiPackP = implode(",", $minTuttiPackPArray);
    
    // Aggiornamento usando WordPress API
    $updated = update_post_meta($frmIdP, 'formazElencoErogatoPack', $minTuttiPackP);
    
    if ($updated === false) {
        wp_die('Errore durante l\'aggiornamento', 'Errore del database', array('response' => 500));
    }
    
    // Output del risultato
    wp_send_json_success(array(
        'message' => 'Formazione aggiornata con successo',
        'nuovi_minuti' => $minTuttiPackP,
        'pacchetto_aggiornato' => $qualePackP,
        'durata_aggiunta' => $durataPackP
    ));
    
} catch (Exception $e) {
    // Log dell'errore
    error_log('Errore in aggiorna-formazione.php: ' . $e->getMessage());
    wp_die('Errore interno del server', 'Errore', array('response' => 500));
}
?>
