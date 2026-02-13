<?php
/*Template name: inoltra messaggi*/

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
$chatIDs = isset($_POST['chatIDsP']) ? $_POST['chatIDsP'] : array();
$contenutoMessaggio = isset($_POST['contenutoMessaggioP']) ? wp_kses_post($_POST['contenutoMessaggioP']) : '';
$autore = isset($_POST['autoreP']) ? intval($_POST['autoreP']) : 0;
$nomeAutore = isset($_POST['nomeAutoreP']) ? sanitize_text_field($_POST['nomeAutoreP']) : '';

// Validazione
if (empty($chatIDs) || !is_array($chatIDs)) {
    wp_send_json_error(array('message' => 'Nessuna chat selezionata'), 400);
}

if ($contenutoMessaggio === '') {
    wp_send_json_error(array('message' => 'Il contenuto del messaggio non può essere vuoto'), 400);
}

if ($autore <= 0) {
    wp_send_json_error(array('message' => 'ID autore non valido'), 400);
}

// Estrai il contenuto del messaggio dall'HTML completo
// Il contenuto è dentro un elemento con classe msgContenuto o è direttamente il contenuto
$dom = new DOMDocument();
@$dom->loadHTML('<?xml encoding="UTF-8">' . $contenutoMessaggio);
$xpath = new DOMXPath($dom);

// Cerca il contenuto dentro .msgContenuto
$msgContenutoNodes = $xpath->query("//span[contains(@class, 'msgContenuto')]");
$contenutoTesto = '';

if ($msgContenutoNodes->length > 0) {
    // Se trova .msgContenuto, usa quello
    $contenutoTesto = '';
    foreach ($msgContenutoNodes->item(0)->childNodes as $node) {
        $contenutoTesto .= $dom->saveHTML($node);
    }
} else {
    // Altrimenti prova a estrarre tutto il testo o usa il contenuto originale
    // Rimuovi i tag script, style, button, e altri elementi di controllo
    $contenutoTesto = $contenutoMessaggio;
    $contenutoTesto = preg_replace('/<button[^>]*>.*?<\/button>/is', '', $contenutoTesto);
    $contenutoTesto = preg_replace('/<script[^>]*>.*?<\/script>/is', '', $contenutoTesto);
    $contenutoTesto = preg_replace('/<style[^>]*>.*?<\/style>/is', '', $contenutoTesto);
}

// Se non abbiamo trovato contenuto, usa l'HTML originale pulito
if (trim(strip_tags($contenutoTesto)) === '') {
    $contenutoTesto = $contenutoMessaggio;
    $contenutoTesto = preg_replace('/<button[^>]*>.*?<\/button>/is', '', $contenutoTesto);
}

$risultati = array();
$errori = array();

// Per ogni chat selezionata
foreach ($chatIDs as $chatID) {
    $chatID = intval($chatID);
    
    if ($chatID <= 0) {
        $errori[] = "ID chat non valido: $chatID";
        continue;
    }
    
    // Verifica che il post esista e sia una chat
    $post = get_post($chatID);
    if (!$post || $post->post_type !== 'chat') {
        $errori[] = "Chat non trovata: $chatID";
        continue;
    }
    
    // Verifica permessi di scrittura
    $chat_divieto_scrittura_raw = get_post_meta($chatID, 'chatDivietoScrittura', true);
    $chat_divieto_scrittura_array = array_filter(array_map('trim', explode(',', $chat_divieto_scrittura_raw)));
    if (in_array((string) $autore, $chat_divieto_scrittura_array, true)) {
        $errori[] = "Non hai i permessi per scrivere nella chat: $chatID";
        continue;
    }
    
    // Recupera il contenuto attuale della chat
    $contenutoAttuale = get_post_field('post_content', $chatID);
    
    // Recupera il tipo di chat
    $chatTipo = get_post_meta($chatID, 'chatTipo', true);
    
    // Conta i messaggi esistenti e recupera l'autore dell'ultimo messaggio
    $domAttuale = new DOMDocument();
    @$domAttuale->loadHTML('<?xml encoding="UTF-8">' . $contenutoAttuale);
    $xpathAttuale = new DOMXPath($domAttuale);
    $messaggiEsistenti = $domAttuale->getElementsByTagName('div');
    $numeroMessaggiEsistenti = 0;
    $ultimoAutore = null;
    
    foreach ($messaggiEsistenti as $div) {
        if ($div->hasAttribute('class') && strpos($div->getAttribute('class'), 'messaggio') !== false) {
            $numeroMessaggiEsistenti++;
            // Cerca l'elemento .autore in questo messaggio
            $autoreNodes = $xpathAttuale->query(".//*[contains(@class, 'autore')]", $div);
            if ($autoreNodes->length > 0) {
                $ultimoAutore = trim($autoreNodes->item(0)->textContent);
            }
        }
    }
    
    $nuovoIdMessaggio = "msg" . ($numeroMessaggiEsistenti + 1);
    
    // Formatta il contenuto del messaggio (usa formattaTesto se disponibile, altrimenti usa direttamente)
    // Per ora usiamo direttamente il contenuto HTML estratto
    $msgFormattato = $contenutoTesto;
    
    // Verifica se l'autore del messaggio da inoltrare è uguale all'autore dell'ultimo messaggio
    $mostraAutore = ($ultimoAutore === null || $ultimoAutore !== (string)$autore);
    
    // Crea il nuovo messaggio con la struttura corretta
    if ($chatTipo == "s") {
        $nuovoMessaggio = '<div id="' . esc_attr($nuovoIdMessaggio) . '" class="messaggio pt-2 position-relative msgInoltrato">' .
            '<button type="button" class="bottoncino-grigio btnChatSettings"><i class="ph-fill ph-gear-six"></i></button>';
        if ($mostraAutore) {
            $nuovoMessaggio .= '<p class="autoreInoltro d-none mb-0">' . esc_html($autore) . '</p>';
        }
        $nuovoMessaggio .= '<p class="nomeAutoreInoltroMsg mb-0 font-10 d-none"><i class="ph-bold ph-arrow-bend-up-right testo-brand font-14 me-2"></i><em>' . esc_html($nomeAutore) . '</em></p>' .
            $msgFormattato .
            '</div>';
    } else {
        $nuovoMessaggio = '<div id="' . esc_attr($nuovoIdMessaggio) . '" class="messaggio position-relative msgInoltrato">' .
            '<button type="button" class="bottoncino-grigio btnChatSettings"><i class="ph-fill ph-gear-six"></i></button>';
        if ($mostraAutore) {
            $nuovoMessaggio .= '<p class="autoreInoltro d-none mb-0">' . esc_html($autore) . '</p>';
        }
        $nuovoMessaggio .= '<p class="nomeAutoreInoltroMsg mb-0 font-10"><i class="ph-bold ph-arrow-bend-up-right testo-brand font-14 me-2"></i><em>' . esc_html($nomeAutore) . '<br></em></p>' .
            $msgFormattato .
            '</div>';
    }
    
    // Aggiungi il nuovo messaggio al contenuto esistente
    if (trim($contenutoAttuale) === '' || $contenutoAttuale === 'Non ci sono ancora messaggi') {
        $nuovoContenutoChat = $nuovoMessaggio;
    } else {
        $nuovoContenutoChat = $contenutoAttuale . $nuovoMessaggio;
    }
    
    // Rimuovi la classe .tuo da tutti i messaggi prima di salvare
    $nuovoContenutoChat = preg_replace('/class="([^"]*\s+)?tuo(\s+[^"]*)?"/', 'class="$1$2"', $nuovoContenutoChat);
    $nuovoContenutoChat = preg_replace('/class="tuo\s+([^"]*)"/', 'class="$1"', $nuovoContenutoChat);
    $nuovoContenutoChat = preg_replace('/class="([^"]*)\s+tuo"/', 'class="$1"', $nuovoContenutoChat);
    $nuovoContenutoChat = preg_replace('/class="tuo"/', '', $nuovoContenutoChat);
    
    // Salva il nuovo contenuto
    $update_result = wp_update_post(array(
        'ID' => $chatID,
        'post_content' => $nuovoContenutoChat,
    ), true);
    
    if (is_wp_error($update_result)) {
        $errori[] = "Errore durante l'aggiornamento della chat $chatID: " . $update_result->get_error_message();
    } else {
        $risultati[] = $chatID;
    }
}

// Prepara la risposta
if (count($risultati) > 0) {
    $messaggio = 'Messaggio inoltrato con successo a ' . count($risultati) . ' chat';
    if (count($errori) > 0) {
        $messaggio .= '. Errori: ' . implode(', ', $errori);
    }
    wp_send_json_success(array(
        'message' => $messaggio,
        'chat_ids' => $risultati,
        'errori' => $errori,
    ));
} else {
    wp_send_json_error(array(
        'message' => 'Nessun messaggio è stato inoltrato. Errori: ' . implode(', ', $errori),
        'errori' => $errori,
    ), 400);
}
?>

