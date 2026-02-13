<?php
/**
 * ESEMPI DI UTILIZZO DEL CENTRO NOTIFICHE
 * 
 * Questo file contiene esempi di come utilizzare NotificationCenter
 * NON includere questo file in produzione - è solo per riferimento
 */

// ============================================
// ESEMPIO 1: Invio semplice a un destinatario
// ============================================
$result = send_notification([
    'to' => 'destinatario@example.com',
    'subject' => 'Notifica importante',
    'body' => '<h1>Ciao!</h1><p>Questa è una notifica di test.</p>'
]);

if ($result['success']) {
    echo "Email inviata con successo!";
} else {
    echo "Errore: " . $result['message'];
}

// ============================================
// ESEMPIO 2: Invio a più destinatari
// ============================================
$result = send_notification([
    'to' => ['email1@example.com', 'email2@example.com', 'email3@example.com'],
    'subject' => 'Notifica a più utenti',
    'body' => '<h1>Notifica</h1><p>Messaggio per tutti.</p>'
]);

// ============================================
// ESEMPIO 3: Email con link
// ============================================
$link = home_url('/pagina-destinazione');
$result = send_notification([
    'to' => 'utente@example.com',
    'subject' => 'Clicca qui per continuare',
    'body' => '<h1>Benvenuto!</h1>
               <p>Clicca sul seguente link per accedere:</p>
               <p><a href="' . esc_url($link) . '" style="background-color: #007cba; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">Accedi</a></p>
               <p>Oppure copia e incolla questo link nel browser:</p>
               <p>' . esc_url($link) . '</p>'
]);

// ============================================
// ESEMPIO 4: Email con CC e BCC
// ============================================
$result = send_notification([
    'to' => 'destinatario@example.com',
    'cc' => ['copia1@example.com', 'copia2@example.com'],
    'bcc' => 'copia-nascosta@example.com',
    'subject' => 'Email con copie',
    'body' => '<p>Messaggio con copie visibili e nascoste.</p>'
]);

// ============================================
// ESEMPIO 5: Email con allegati
// ============================================
$result = send_notification([
    'to' => 'destinatario@example.com',
    'subject' => 'Documento in allegato',
    'body' => '<p>Trova il documento in allegato.</p>',
    'attachments' => [
        '/percorso/completo/al/file.pdf',
        ['path' => '/percorso/al/file2.pdf', 'name' => 'documento-importante.pdf']
    ]
]);

// ============================================
// ESEMPIO 6: Invio a utenti per ruolo WordPress
// ============================================
// Invia a tutti gli amministratori
$result = send_notification_to_roles(
    'administrator',
    'Notifica amministratori',
    '<h1>Notifica</h1><p>Messaggio per gli amministratori.</p>'
);

// Invia a più ruoli contemporaneamente
$result = send_notification_to_roles(
    ['administrator', 'agentehr'],
    'Notifica HR e Admin',
    '<h1>Notifica</h1><p>Messaggio per HR e amministratori.</p>'
);

// ============================================
// ESEMPIO 7: Utilizzo diretto della classe
// ============================================
$notification = new NotificationCenter();

// Con configurazione personalizzata
$custom_config = array(
    'from_email' => 'custom@example.com',
    'from_name' => 'Mio Sistema'
);
$notification_custom = new NotificationCenter($custom_config);

$result = $notification_custom->send([
    'to' => 'destinatario@example.com',
    'subject' => 'Email da sistema personalizzato',
    'body' => '<p>Messaggio.</p>'
]);

// ============================================
// ESEMPIO 8: Email con versione testo alternativo
// ============================================
$result = send_notification([
    'to' => 'destinatario@example.com',
    'subject' => 'Email con testo alternativo',
    'body' => '<h1>Titolo</h1><p>Contenuto <strong>HTML</strong>.</p>',
    'alt_body' => 'Titolo\n\nContenuto testo semplice.'
]);

// ============================================
// ESEMPIO 9: Gestione errori completa
// ============================================
$result = send_notification([
    'to' => 'destinatario@example.com',
    'subject' => 'Test',
    'body' => '<p>Test</p>'
]);

if ($result['success']) {
    // Email inviata con successo
    error_log("Email inviata a: " . implode(', ', $result['recipients']));
} else {
    // Gestione errore
    error_log("Errore invio email: " . $result['message']);
    if (isset($result['error_info'])) {
        error_log("Dettagli errore: " . $result['error_info']);
    }
}

// ============================================
// ESEMPIO 10: Integrazione in funzione esistente
// ============================================
function mia_funzione_che_invia_email() {
    // La tua logica qui...
    $dati = array(
        'nome' => 'Mario',
        'email' => 'mario@example.com'
    );
    
    // Invia notifica
    $result = send_notification([
        'to' => $dati['email'],
        'subject' => 'Benvenuto ' . $dati['nome'],
        'body' => '<h1>Ciao ' . esc_html($dati['nome']) . '!</h1>
                   <p>Grazie per esserti registrato.</p>
                   <p><a href="' . home_url('/dashboard') . '">Accedi alla dashboard</a></p>'
    ]);
    
    return $result['success'];
}
