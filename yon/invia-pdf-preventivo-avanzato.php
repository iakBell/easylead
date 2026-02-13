<?php
/*Template name: invia pdf preventivo avanzato*/
/**
 * Versione avanzata per l'invio PDF preventivo via email
 * Usa file di configurazione e gestione errori migliorata
 */

// Abilita la visualizzazione degli errori per il debug
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

// Imposta il time limit per operazioni lunghe
set_time_limit(300); // 5 minuti

// Include WordPress bootstrap
// Prova diversi percorsi relativi per wp-load.php
$possible_paths = array(
    dirname(__FILE__) . '/../../../wp-load.php',
    dirname(__FILE__) . '/../../wp-load.php',
    dirname(__FILE__) . '/../wp-load.php',
    dirname(__FILE__) . '/wp-load.php',
    '../../../wp-load.php',
    '../../wp-load.php',
    '../wp-load.php',
    'wp-load.php'
);

$wp_loaded = false;
foreach ($possible_paths as $wp_load_path) {
    if (file_exists($wp_load_path)) {
        require_once($wp_load_path);
        $wp_loaded = true;
        break;
    }
}

if (!$wp_loaded) {
    // Ultimo tentativo: usa la directory corrente
    $current_dir = dirname($_SERVER['SCRIPT_FILENAME']);
    $wp_load_candidates = array(
        $current_dir . '/wp-load.php',
        $current_dir . '/../wp-load.php',
        $current_dir . '/../../wp-load.php',
        $current_dir . '/../../../wp-load.php'
    );
    
    foreach ($wp_load_candidates as $candidate) {
        if (file_exists($candidate)) {
            require_once($candidate);
            $wp_loaded = true;
            break;
        }
    }
}

if (!$wp_loaded) {
    die('Errore: wp-load.php non trovato. Verificare che il file sia nella root di WordPress o in una sottocartella.');
}

// Verifica che WordPress sia stato caricato correttamente
if (!function_exists('wp_get_current_user')) {
    die('Errore: WordPress non è stato caricato correttamente. Verificare che wp-load.php sia valido.');
}

// Include configurazione email
$config_email_path = dirname(__FILE__) . '/config-email.php';
if (!file_exists($config_email_path)) {
    die('Errore: configurazione-email non trovato. Verificare il percorso: ' . $config_email_path);
}
require_once($config_email_path);

// Include PHPMailer solo se non è già caricato
if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    $phpmailer_path = dirname(__FILE__) . '/PHPMailer/src/PHPMailer.php';
    if (!file_exists($phpmailer_path)) {
        die('Errore: PHPMailer non trovato. Verificare il percorso: ' . $phpmailer_path);
    }
    require_once($phpmailer_path);
    
    require_once(dirname(__FILE__) . '/PHPMailer/src/SMTP.php');
    require_once(dirname(__FILE__) . '/PHPMailer/src/Exception.php');
} else {
    // PHPMailer è già caricato da WordPress o altri plugin
    error_log('PHPMailer già caricato dal sistema. Procedo con la configurazione esistente.');
}

// Verifica che PHPMailer sia disponibile prima di procedere
if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    die('Errore: PHPMailer non è disponibile. Verificare che la libreria sia stata caricata correttamente.');
}

// Le istruzioni use devono essere all'inizio del file, ma verifichiamo che le classi esistano
// Se PHPMailer è già caricato da WordPress o altri plugin, queste istruzioni non causeranno errori
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Verifica che le costanti di configurazione siano definite
$missing_constants = array();
if (!defined('SMTP_HOST')) $missing_constants[] = 'SMTP_HOST';
if (!defined('SMTP_USERNAME')) $missing_constants[] = 'SMTP_USERNAME';
if (!defined('SMTP_PASSWORD')) $missing_constants[] = 'SMTP_PASSWORD';

if (!empty($missing_constants)) {
    die('Errore: Costanti di configurazione email mancanti: ' . implode(', ', $missing_constants) . '. Verificare config-email.php');
}

// Verifica che la directory PDF temporanea esista e sia scrivibile
if (defined('PDF_TEMP_DIR')) {
    $pdf_temp_dir = PDF_TEMP_DIR;
    if (!is_dir($pdf_temp_dir)) {
        if (!mkdir($pdf_temp_dir, 0755, true)) {
            die('Errore: Impossibile creare la directory PDF temporanea: ' . $pdf_temp_dir);
        }
    }
    if (!is_writable($pdf_temp_dir)) {
        die('Errore: Directory PDF temporanea non scrivibile: ' . $pdf_temp_dir);
    }
}

// Recupera l'ID del preventivo dalla GET (parametro 'prev')
$prevId = isset($_GET['prev']) ? absint($_GET['prev']) : '';

// Verifica che sia passato l'ID del preventivo
if (empty($prevId)) {
    ?>
    <!DOCTYPE html>
    <html lang="it">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Preventivo Non Trovato</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 40px; background-color: #f5f5f5; }
            .error-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 600px; margin: 0 auto; }
            .error-icon { font-size: 48px; color: #dc3545; text-align: center; margin-bottom: 20px; }
            .error-title { color: #dc3545; font-size: 24px; margin-bottom: 15px; }
            .error-message { color: #6c757d; line-height: 1.6; margin-bottom: 20px; }
            .error-suggestions { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-top: 20px; }
            .error-suggestions h4 { color: #495057; margin-top: 0; }
            .error-suggestions ul { margin: 10px 0; padding-left: 20px; }
        </style>
    </head>
    <body>
        <div class="error-container">
            <div class="error-icon">⚠️</div>
            <h1 class="error-title">Preventivo Non Trovato</h1>
            <p class="error-message">
                Il preventivo richiesto non è più disponibile o non esiste nel sistema. 
                Questo può accadere se:
            </p>
            <div class="error-suggestions">
                <h4>Possibili cause:</h4>
                <ul>
                    <li>Il preventivo è stato eliminato</li>
                    <li>Il link utilizzato non è più valido</li>
                    <li>L'ID del preventivo non è corretto</li>
                    <li>Non hai i permessi per visualizzare questo preventivo</li>
                </ul>
                <h4>Cosa puoi fare:</h4>
                <ul>
                    <li>Verifica di aver inserito correttamente l'ID del preventivo</li>
                    <li>Contatta l'amministratore per verificare la disponibilità</li>
                    <li>Torna alla lista dei preventivi per selezionarne uno valido</li>
                </ul>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Verifica che l'utente sia loggato
if (!is_user_logged_in()) {
    die('Accesso negato. È necessario effettuare il login per utilizzare questa funzione.');
}

// Funzione per generare PDF
function generaPDFPreventivo($prevId) {
    // Recupera i dati del preventivo
    $the_queryPrev = new WP_Query(array('post_type' => 'preventivi', 'p' => $prevId));
    if (!$the_queryPrev->have_posts()) {
        ?>
        <!DOCTYPE html>
        <html lang="it">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Preventivo Non Trovato</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 40px; background-color: #f5f5f5; }
                .error-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 600px; margin: 0 auto; }
                .error-icon { font-size: 48px; color: #dc3545; text-align: center; margin-bottom: 20px; }
                .error-title { color: #dc3545; font-size: 24px; margin-bottom: 15px; }
                .error-message { color: #6c757d; line-height: 1.6; margin-bottom: 20px; }
                .error-suggestions { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-top: 20px; }
                .error-suggestions h4 { color: #495057; margin-top: 0; }
                .error-suggestions ul { margin: 10px 0; padding-left: 20px; }
            </style>
        </head>
        <body>
            <div class="error-container">
                <div class="error-icon">⚠️</div>
                <h1 class="error-title">Preventivo Non Trovato</h1>
                <p class="error-message">
                    Il preventivo richiesto non è più disponibile o non esiste nel sistema. 
                    Questo può accadere se:
                </p>
                <div class="error-suggestions">
                    <h4>Possibili cause:</h4>
                    <ul>
                        <li>Il preventivo è stato eliminato</li>
                        <li>Il link utilizzato non è più valido</li>
                        <li>L'ID del preventivo non è corretto</li>
                        <li>Non hai i permessi per visualizzare questo preventivo</li>
                    </ul>
                    <h4>Cosa puoi fare:</h4>
                    <ul>
                        <li>Verifica di aver inserito correttamente l'ID del preventivo</li>
                        <li>Contatta l'amministratore per verificare la disponibilità</li>
                        <li>Torna alla lista dei preventivi per selezionarne uno valido</li>
                    </ul>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }

    while ($the_queryPrev->have_posts()) {
        $the_queryPrev->the_post();
        
        // Recupera tutti i dati del preventivo
        $dati = array(
            'titolo' => get_post_meta($post->ID, 'prevTitolo', true),
            'data' => get_post_meta($post->ID, 'prevData', true),
            'numero' => get_post_meta($post->ID, 'prevNumero', true),
            'anno' => get_post_meta($post->ID, 'prevAnno', true),
            'nota' => get_post_meta($post->ID, 'prevNota', true),
            'modPag' => get_post_meta($post->ID, 'prevModPag', true),
            'unaTantum' => get_post_meta($post->ID, 'prevUnaTantum', true),
            'importoRateo' => get_post_meta($post->ID, 'prevImportoRateo', true),
            'numeroRate' => get_post_meta($post->ID, 'prevImportoNumRate', true),
            'kliTipo' => get_post_meta($post->ID, 'prevKliTipo', true),
            'nome' => get_post_meta($post->ID, 'prevNome', true),
            'cognome' => get_post_meta($post->ID, 'prevCognome', true),
            'aziendaNome' => get_post_meta($post->ID, 'prevAziendaNome', true),
            'aziendaIndirizzo' => get_post_meta($post->ID, 'prevAziendaIndirizzo', true),
            'aziendaCap' => get_post_meta($post->ID, 'prevAziendaCap', true),
            'aziendaCitta' => get_post_meta($post->ID, 'prevAziendaCitta', true),
            'aziendaProv' => get_post_meta($post->ID, 'prevAziendaProv', true),
            'aziendaPiva' => get_post_meta($post->ID, 'prevAziendaPiva', true),
            'indirizzo' => get_post_meta($post->ID, 'prevIndirizzo', true),
            'cap' => get_post_meta($post->ID, 'prevCap', true),
            'citta' => get_post_meta($post->ID, 'prevCitta', true),
            'prov' => get_post_meta($post->ID, 'prevProv', true),
            'cf' => get_post_meta($post->ID, 'prevCf', true),
            'email' => get_post_meta($post->ID, 'prevEmail', true),
            'telefono' => get_post_meta($post->ID, 'prevTelefono', true),
            'emitt' => get_post_meta($post->ID, 'prevEmitt', true)
        );
    }
    wp_reset_postdata();

    // Recupera dati emittente
    $emittente = array(
        'nome' => 'Nome Azienda',
        'indirizzo' => '',
        'cap' => '',
        'citta' => '',
        'prov' => '',
        'piva' => '',
        'cf' => ''
    );

    if ($dati['emitt'] && $dati['emitt'] != '') {
        $emittente['nome'] = get_post_meta($dati['emitt'], 'emittNome', true) ?: 'Nome Azienda';
        $emittente['indirizzo'] = get_post_meta($dati['emitt'], 'emittIndirizzo', true);
        $emittente['cap'] = get_post_meta($dati['emitt'], 'emittCap', true);
        $emittente['citta'] = get_post_meta($dati['emitt'], 'emittCitta', true);
        $emittente['prov'] = get_post_meta($dati['emitt'], 'emittProv', true);
        $emittente['piva'] = get_post_meta($dati['emitt'], 'emittPiva', true);
        $emittente['cf'] = get_post_meta($dati['emitt'], 'emittCF', true);
    }

    // Formatta la data
    $dataArray = explode("-", $dati['data']);
    $dataIta = $dataArray[2]."/".$dataArray[1]."/".$dataArray[0];

    // Include TCPDF
    require_once('vendor/tcpdf/tcpdf.php');

    // Pulisce output buffer
    if (ob_get_level()) {
        ob_end_clean();
    }

    // Crea il PDF
    $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
    $pdf->SetCreator('Sistema CRM');
    $pdf->SetAuthor($emittente['nome']);
    $pdf->SetTitle('Preventivo ' . $dati['numero'] . '/' . $dati['anno']);
    $pdf->SetSubject('Preventivo ' . $dati['titolo']);
    $pdf->SetKeywords('preventivo, offerta, ' . $dati['titolo']);

    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    $pdf->SetMargins(15, 20, 15);
    $pdf->SetAutoPageBreak(TRUE, 20);
    $pdf->SetFont('helvetica', '', 10);
    $pdf->AddPage();

    // Costruisci HTML
    $html = '<div style="color:#030B6D;">';
    $html .= '<p style="width:50%; float:left;"><strong>' . $emittente['nome'] . '</strong><br>';
    $html .= $emittente['indirizzo'] . '<br>';
    $html .= $emittente['cap'] . ' ' . $emittente['citta'] . ' (' . $emittente['prov'] . ')<br>';
    $html .= 'P.IVA: ' . $emittente['piva'] . '<br>';
    $html .= 'CF: ' . $emittente['cf'] . '</p>';

    $html .= '<p style="text-align:right; width:50%; float:left; margin-bottom:20px; padding-bottom:20px;"><strong>Prev. N. ' . $dati['numero'] . ' / ' . $dati['anno'] . ' del ' . $dataIta . '</strong></p>';

    if ($dati['kliTipo'] == "azienda") {
        $html .= '<p style="width:50%; text-align:right; margin-left:auto;"><strong>' . $dati['aziendaNome'] . '</strong><br>';
        $html .= $dati['aziendaIndirizzo'] . '<br>';
        $html .= $dati['aziendaCap'] . ' ' . $dati['aziendaCitta'] . ' (' . $dati['aziendaProv'] . ')<br>';
        $html .= 'P.IVA: ' . $dati['aziendaPiva'] . '</p>';
        $html .= '<p>Alla cortese att.ne di ' . $dati['nome'] . ' ' . $dati['cognome'] . '<br>';
        $html .= '<em>Email:</em> ' . $dati['email'] . '<br><em>Tel.:</em> ' . $dati['telefono'] . '</p>';
    } else {
        $html .= '<p style="text-align:right;"><strong>' . $dati['nome'] . ' ' . $dati['cognome'] . '</strong><br>';
        $html .= $dati['indirizzo'] . '<br>';
        $html .= $dati['cap'] . ' ' . $dati['citta'] . ' (' . $dati['prov'] . ')</p>';
        $html .= '<p style="text-align:right;"><em>CF:</em> ' . $dati['cf'] . '<br>';
        $html .= '<em>Email:</em> ' . $dati['email'] . '<br><em>Tel.:</em> ' . $dati['telefono'] . '</p>';
    }

    $html .= '<h3 style="text-transform:uppercase; font-weight:600; color:#251C36; margin-bottom:16px; border-bottom:2px solid #000;">OFFERTA: ' . $dati['titolo'] . '</h3>';

    if ($dati['nota'] && $dati['nota'] != "") {
        $html .= $dati['nota'];
    }

    if ($dati['modPag'] && $dati['modPag'] != "" && $dati['modPag'] != "--") {
        $html .= '<p style="font-size:16px;"><strong>MODALITÀ DI PAGAMENTO:</strong> ' . $dati['modPag'] . '<br>';
    }

    if ($dati['unaTantum'] && $dati['unaTantum'] != "") {
        $html .= '<strong>IMPORTO UNA TANTUM:</strong> € ' . $dati['unaTantum'] . '<br>';
    }

    if ($dati['importoRateo'] && $dati['importoRateo'] != "") {
        $html .= '<strong>RATEO:</strong> ' . $dati['numeroRate'] . ' rate da € ' . $dati['importoRateo'] . ' + IVA</p>';
    }

    $html .= '</div>';

    $pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);

    // Crea directory PDF
    if (!file_exists(PDF_TEMP_DIR)) {
        mkdir(PDF_TEMP_DIR, 0755, true);
    }

    // Nome file PDF
    $pdf_filename = 'preventivo_' . $dati['numero'] . '_' . $dati['anno'] . '_' . time() . '.pdf';
    $pdf_path = PDF_TEMP_DIR . $pdf_filename;

    // Salva PDF su disco
    $pdf->Output($pdf_path, 'F');

    if (!file_exists($pdf_path)) {
        throw new Exception('Errore: Impossibile creare il file PDF');
    }

    return array(
        'path' => $pdf_path,
        'filename' => $pdf_filename,
        'dati' => $dati,
        'emittente' => $emittente
    );
}

// Funzione per testare configurazione SMTP
function testSMTPConfig($host, $port, $encryption, $username, $password) {
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $host;
        $mail->SMTPAuth = true;
        $mail->Username = $username;
        $mail->Password = $password;
        $mail->SMTPSecure = $encryption;
        $mail->Port = $port;
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
        $mail->Timeout = 30;
        
        $result = $mail->smtpConnect();
        $mail->smtpClose();
        return $result;
    } catch (Exception $e) {
        error_log('Test SMTP fallito (' . $host . ':' . $port . '): ' . $e->getMessage());
        return false;
    }
}

// Funzione per inviare email
function inviaEmailPreventivo($pdf_data) {
    // Verifica che le costanti SMTP siano definite
    if (!defined('SMTP_HOST') || !defined('SMTP_USERNAME') || !defined('SMTP_PASSWORD')) {
        error_log('Configurazione SMTP non completa. Verificare il file di configurazione.');
        return false;
    }
    
    // Verifica che PHPMailer sia disponibile
    if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        error_log('PHPMailer non disponibile. Verificare che la libreria sia stata caricata correttamente.');
        return false;
    }
    
    // Array di configurazioni SMTP da testare
    $smtp_configs = array(
        array(
            'host' => SMTP_HOST,
            'port' => defined('SMTP_PORT') ? SMTP_PORT : 587,
            'encryption' => defined('SMTP_ENCRYPTION') ? SMTP_ENCRYPTION : 'tls',
            'username' => SMTP_USERNAME,
            'password' => SMTP_PASSWORD,
            'name' => 'Configurazione principale'
        ),
        array(
            'host' => SMTP_HOST,
            'port' => 465,
            'encryption' => 'ssl',
            'username' => SMTP_USERNAME,
            'password' => SMTP_PASSWORD,
            'name' => 'Configurazione SSL (porta 465)'
        ),
        array(
            'host' => SMTP_HOST,
            'port' => 25,
            'encryption' => '',
            'username' => SMTP_USERNAME,
            'password' => SMTP_PASSWORD,
            'name' => 'Configurazione non crittografata (porta 25)'
        )
    );
    
    // Trova una configurazione SMTP funzionante
    $working_config = null;
    foreach ($smtp_configs as $config) {
        error_log('Testando configurazione: ' . $config['name']);
        if (testSMTPConfig($config['host'], $config['port'], $config['encryption'], $config['username'], $config['password'])) {
            $working_config = $config;
            error_log('Configurazione funzionante trovata: ' . $config['name']);
            break;
        }
    }
    
    if (!$working_config) {
        error_log('Nessuna configurazione SMTP funzionante trovata');
        return false;
    }
    
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = $working_config['host'];
        $mail->SMTPAuth = true;
        $mail->Username = $working_config['username'];
        $mail->Password = $working_config['password'];
        $mail->SMTPSecure = $working_config['encryption'];
        $mail->Port = $working_config['port'];
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );
        $mail->Timeout = 60;

        // Impostazioni email
        $from_email = defined('FROM_EMAIL') ? FROM_EMAIL : 'noreply@example.com';
        $from_name = defined('FROM_NAME') ? FROM_NAME : 'Sistema';
        $mail->setFrom($from_email, $from_name);
        $mail->addAddress($pdf_data['dati']['email'], $pdf_data['dati']['nome'] . ' ' . $pdf_data['dati']['cognome']);

        // Contenuto email
        $mail->isHTML(true);
        $mail->Subject = 'Preventivo ' . $pdf_data['dati']['numero'] . '/' . $pdf_data['dati']['anno'] . ' - ' . $pdf_data['dati']['titolo'];
        
        $mail->Body = '
        <h2>Gentile ' . $pdf_data['dati']['nome'] . ' ' . $pdf_data['dati']['cognome'] . ',</h2>
        <p>In allegato trova il preventivo richiesto:</p>
        <ul>
            <li><strong>Numero:</strong> ' . $pdf_data['dati']['numero'] . '/' . $pdf_data['dati']['anno'] . '</li>
            <li><strong>Titolo:</strong> ' . $pdf_data['dati']['titolo'] . '</li>
            <li><strong>Data:</strong> ' . date('d/m/Y', strtotime($pdf_data['dati']['data'])) . '</li>
        </ul>
        <p>Per qualsiasi domanda, non esiti a contattarci.</p>
        <p>Cordiali saluti,<br>' . $pdf_data['emittente']['nome'] . '</p>
        ';

        $mail->AltBody = 'Preventivo ' . $pdf_data['dati']['numero'] . '/' . $pdf_data['dati']['anno'] . ' - ' . $pdf_data['dati']['titolo'];

        // Aggiungi PDF come allegato
        $mail->addAttachment($pdf_data['path'], $pdf_data['filename']);

        // Invia email
        $mail->send();
        
        return true;
        
    } catch (Exception $e) {
        // Gestione sicura degli errori - non rilanciare l'eccezione
        $error_message = $e->getMessage();
        
        // Prova a ottenere informazioni aggiuntive da PHPMailer se disponibili
        if (isset($mail) && is_object($mail)) {
            try {
                // PHPMailer usa ErrorInfo come proprietà, non come metodo
                if (isset($mail->ErrorInfo) && !empty($mail->ErrorInfo)) {
                    $error_message = $mail->ErrorInfo;
                }
            } catch (Exception $mail_error) {
                // Se anche questo fallisce, usa il messaggio originale
                $error_message = $e->getMessage();
            }
        }
        
        // Restituisci false invece di rilanciare l'eccezione
        return false;
    }
}

// Funzione per pulire file PDF vecchi
function pulisciPDFVecchi() {
    // Verifica che le costanti siano definite
    if (!defined('PDF_TEMP_DIR') || !defined('PDF_CLEANUP_HOURS')) {
        return; // Esci silenziosamente se le costanti non sono definite
    }
    
    $temp_dir = PDF_TEMP_DIR;
    $cleanup_hours = PDF_CLEANUP_HOURS;
    
    // Verifica che la directory esista
    if (!is_dir($temp_dir)) {
        return;
    }
    
    $files = glob($temp_dir . '*.pdf');
    if ($files === false) {
        return; // Errore nel glob
    }
    
    foreach ($files as $file) {
        if (file_exists($file) && is_file($file)) {
            if (filemtime($file) < time() - ($cleanup_hours * 3600)) {
                @unlink($file); // Usa @ per sopprimere errori di permessi
            }
        }
    }
}

// MAIN EXECUTION
try {
    // Verifica che il preventivo esista prima di procedere
    $the_query_check = new WP_Query(array('post_type' => 'preventivi', 'p' => $prevId));
    if (!$the_query_check->have_posts()) {
        ?>
        <!DOCTYPE html>
        <html lang="it">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Preventivo Non Trovato</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 40px; background-color: #f5f5f5; }
                .error-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 600px; margin: 0 auto; }
                .error-icon { font-size: 48px; color: #dc3545; text-align: center; margin-bottom: 20px; }
                .error-title { color: #dc3545; font-size: 24px; margin-bottom: 15px; }
                .error-message { color: #6c757d; line-height: 1.6; margin-bottom: 20px; }
                .error-suggestions { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-top: 20px; }
                .error-suggestions h4 { color: #495057; margin-top: 0; }
                .error-suggestions ul { margin: 10px 0; padding-left: 20px; }
            </style>
        </head>
        <body>
            <div class="error-container">
                <div class="error-icon">⚠️</div>
                <h1 class="error-title">Preventivo Non Trovato</h1>
                <p class="error-message">
                    Il preventivo richiesto non è più disponibile o non esiste nel sistema. 
                    Questo può accadere se:
                </p>
                <div class="error-suggestions">
                    <h4>Possibili cause:</h4>
                    <ul>
                        <li>Il preventivo è stato eliminato</li>
                        <li>Il link utilizzato non è più valido</li>
                        <li>L'ID del preventivo non è corretto</li>
                        <li>Non hai i permessi per visualizzare questo preventivo</li>
                    </ul>
                    <h4>Cosa puoi fare:</h4>
                    <ul>
                        <li>Verifica di aver inserito correttamente l'ID del preventivo</li>
                        <li>Contatta l'amministratore per verificare la disponibilità</li>
                        <li>Torna alla lista dei preventivi per selezionarne uno valido</li>
                    </ul>
                </div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
    wp_reset_postdata();
    
    // Genera PDF
    $pdf_data = generaPDFPreventivo($prevId);

    // Invia email
    $email_result = inviaEmailPreventivo($pdf_data);
    
    if ($email_result === false) {
        // Gestisci l'errore senza rilanciare eccezioni
        echo '<h2>❌ Errore nell\'invio dell\'email</h2>';
        echo '<p><strong>Problema:</strong> Nessuna configurazione SMTP funzionante trovata</p>';
        echo '<p><strong>Configurazioni testate:</strong></p>';
        echo '<ul>';
        echo '<li>Host: ' . (defined('SMTP_HOST') ? SMTP_HOST : 'NON DEFINITO') . '</li>';
        echo '<li>Username: ' . (defined('SMTP_USERNAME') ? SMTP_USERNAME : 'NON DEFINITO') . '</li>';
        echo '<li>Configurazione 1: Porta 587 + TLS</li>';
        echo '<li>Configurazione 2: Porta 465 + SSL</li>';
        echo '<li>Configurazione 3: Porta 25 (non crittografata)</li>';
        echo '</ul>';
        echo '<p><strong>Possibili cause:</strong></p>';
        echo '<ul>';
        echo '<li>Credenziali SMTP errate (username/password)</li>';
        echo '<li>Server SMTP non raggiungibile o bloccato dal firewall</li>';
        echo '<li>Account email non configurato per SMTP</li>';
        echo '<li>Autenticazione a due fattori attiva (serve password app)</li>';
        echo '<li>Provider email che blocca connessioni esterne</li>';
        echo '</ul>';
        echo '<p><strong>Verificare i log degli errori per dettagli tecnici specifici.</strong></p>';
        
        // Pulisci file temporanei anche in caso di errore
        try {
            pulisciPDFVecchi();
        } catch (Exception $cleanup_error) {
            echo '<p><strong>Errore durante pulizia:</strong> ' . htmlspecialchars($cleanup_error->getMessage()) . '</p>';
        }
        
        // Termina l'esecuzione senza rilanciare eccezioni
        exit;
    }

    // Pulisci file vecchi
    pulisciPDFVecchi();

    // Risultato
    echo '<h2>✅ Email inviata con successo!</h2>';
    echo '<p><strong>Destinatario:</strong> ' . $pdf_data['dati']['email'] . '</p>';
    echo '<p><strong>Preventivo:</strong> ' . $pdf_data['dati']['numero'] . '/' . $pdf_data['dati']['anno'] . '</p>';
    echo '<p><strong>Titolo:</strong> ' . $pdf_data['dati']['titolo'] . '</p>';
    echo '<p><strong>File PDF:</strong> ' . $pdf_data['filename'] . '</p>';
    echo '<p><em>Configurazione SMTP funzionante utilizzata automaticamente.</em></p>';

    // Elimina PDF se configurato
    if (!defined('KEEP_PDF_AFTER_SEND') || !KEEP_PDF_AFTER_SEND) {
        if (isset($pdf_data['path']) && file_exists($pdf_data['path'])) {
            @unlink($pdf_data['path']);
            echo '<p><em>File PDF temporaneo eliminato</em></p>';
        }
    }

} catch (Exception $e) {
    // Abilita la visualizzazione degli errori per debug
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
    echo '<h2>❌ Errore critico:</h2>';
    echo '<p><strong>Messaggio:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '<p><strong>File:</strong> ' . $e->getFile() . '</p>';
    echo '<p><strong>Linea:</strong> ' . $e->getLine() . '</p>';
    echo '<p><strong>Stack trace:</strong></p>';
    echo '<pre>' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    
    // Log errore se configurato
    if (defined('LOG_ERRORS') && LOG_ERRORS) {
        error_log('Errore invio PDF preventivo: ' . $e->getMessage() . ' in ' . $e->getFile() . ' alla linea ' . $e->getLine());
    }
    
    if (isset($pdf_data) && file_exists($pdf_data['path'])) {
        echo '<p><strong>File PDF salvato in:</strong> ' . $pdf_data['path'] . '</p>';
    }
    
    // Pulisci file temporanei se esistono
    try {
        pulisciPDFVecchi();
    } catch (Exception $cleanup_error) {
        echo '<p><strong>Errore durante pulizia:</strong> ' . htmlspecialchars($cleanup_error->getMessage()) . '</p>';
    }
}
?>
