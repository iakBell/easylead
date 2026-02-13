<?php
/*Template name: invia pdf preventivo*/
/**
 * Genera PDF preventivo e lo invia via email con PHPMailer
 * Salva il PDF su disco e lo usa come allegato
 */

// Include WordPress bootstrap
require_once(dirname(__FILE__) . '/../../../wp-load.php');

// Include PHPMailer
require_once(dirname(__FILE__) . '/PHPMailer/src/PHPMailer.php');
require_once(dirname(__FILE__) . '/PHPMailer/src/SMTP.php');
require_once(dirname(__FILE__) . '/PHPMailer/src/Exception.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Verifica che sia passato l'ID del preventivo
$prevId = isset($_GET['prev']) ? absint($_GET['prev']) : '';

if (empty($prevId)) {
    die('ID preventivo mancante. Usa: invia-pdf-preventivo.php?prev=ID_PREVENTIVO');
}

// Recupera i dati del preventivo
$the_queryPrev = new WP_Query(array('post_type' => 'preventivi', 'p' => $prevId));
if (!$the_queryPrev->have_posts()) {
    die('Preventivo non trovato');
}

while ($the_queryPrev->have_posts()) {
    $the_queryPrev->the_post();
    
    // Recupera tutti i dati del preventivo
    $prevTitolo = get_post_meta($post->ID, 'prevTitolo', true);
    $prevData = get_post_meta($post->ID, 'prevData', true);
    $prevNumero = get_post_meta($post->ID, 'prevNumero', true);
    $prevAnno = get_post_meta($post->ID, 'prevAnno', true);
    $prevNota = get_post_meta($post->ID, 'prevNota', true);
    $prevModPag = get_post_meta($post->ID, 'prevModPag', true);
    $prevUnaTantum = get_post_meta($post->ID, 'prevUnaTantum', true);
    $prevImportoRateo = get_post_meta($post->ID, 'prevImportoRateo', true);
    $prevImportoNumRate = get_post_meta($post->ID, 'prevImportoNumRate', true);
    $prevKliTipo = get_post_meta($post->ID, 'prevKliTipo', true);
    $prevNome = get_post_meta($post->ID, 'prevNome', true);
    $prevCognome = get_post_meta($post->ID, 'prevCognome', true);
    $prevAziendaNome = get_post_meta($post->ID, 'prevAziendaNome', true);
    $prevAziendaIndirizzo = get_post_meta($post->ID, 'prevAziendaIndirizzo', true);
    $prevAziendaCap = get_post_meta($post->ID, 'prevAziendaCap', true);
    $prevAziendaCitta = get_post_meta($post->ID, 'prevAziendaCitta', true);
    $prevAziendaProv = get_post_meta($post->ID, 'prevAziendaProv', true);
    $prevAziendaPiva = get_post_meta($post->ID, 'prevAziendaPiva', true);
    $prevIndirizzo = get_post_meta($post->ID, 'prevIndirizzo', true);
    $prevCap = get_post_meta($post->ID, 'prevCap', true);
    $prevCitta = get_post_meta($post->ID, 'prevCitta', true);
    $prevProv = get_post_meta($post->ID, 'prevProv', true);
    $prevCf = get_post_meta($post->ID, 'prevCf', true);
    $prevEmail = get_post_meta($post->ID, 'prevEmail', true);
    $prevTelefono = get_post_meta($post->ID, 'prevTelefono', true);
    $prevEmitt = get_post_meta($post->ID, 'prevEmitt', true);
}
wp_reset_postdata();

// Recupera dati emittente
$emittNome = 'Nome Azienda';
$emittIndirizzo = '';
$emittCap = '';
$emittCitta = '';
$emittProv = '';
$emittPiva = '';
$emittCF = '';

if ($prevEmitt && $prevEmitt != '') {
    $emittNome = get_post_meta($prevEmitt, 'emittNome', true) ?: 'Nome Azienda';
    $emittIndirizzo = get_post_meta($prevEmitt, 'emittIndirizzo', true);
    $emittCap = get_post_meta($prevEmitt, 'emittCap', true);
    $emittCitta = get_post_meta($prevEmitt, 'emittCitta', true);
    $emittProv = get_post_meta($prevEmitt, 'emittProv', true);
    $emittPiva = get_post_meta($prevEmitt, 'emittPiva', true);
    $emittCF = get_post_meta($prevEmitt, 'emittCF', true);
}

// Formatta la data
$prevDataArray = explode("-", $prevData);
$prevDataIta = $prevDataArray[2]."/".$prevDataArray[1]."/".$prevDataArray[0];

// Include TCPDF
require_once('vendor/tcpdf/tcpdf.php');

// Pulisce qualsiasi output buffer
if (ob_get_level()) {
    ob_end_clean();
}

// Crea il PDF
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Configura il PDF
$pdf->SetCreator('Sistema CRM');
$pdf->SetAuthor($emittNome);
$pdf->SetTitle('Preventivo ' . $prevNumero . '/' . $prevAnno);
$pdf->SetSubject('Preventivo ' . $prevTitolo);
$pdf->SetKeywords('preventivo, offerta, ' . $prevTitolo);

// Rimuovi header e footer
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

// Imposta margini
$pdf->SetMargins(15, 20, 15);
$pdf->SetAutoPageBreak(TRUE, 20);

// Imposta font
$pdf->SetFont('helvetica', '', 10);

// Aggiungi pagina
$pdf->AddPage();

// Costruisci l'HTML del preventivo
$html = '<div style="color:#030B6D;">';
$html .= '<p style="width:50%; float:left;"><strong>' . $emittNome . '</strong><br>';
$html .= $emittIndirizzo . '<br>';
$html .= $emittCap . ' ' . $emittCitta . ' (' . $emittProv . ')<br>';
$html .= 'P.IVA: ' . $emittPiva . '<br>';
$html .= 'CF: ' . $emittCF . '</p>';

$html .= '<p style="text-align:right; width:50%; float:left; margin-bottom:20px; padding-bottom:20px;"><strong>Prev. N. ' . $prevNumero . ' / ' . $prevAnno . ' del ' . $prevDataIta . '</strong></p>';

if ($prevKliTipo == "azienda") {
    $html .= '<p style="width:50%; text-align:right; margin-left:auto;"><strong>' . $prevAziendaNome . '</strong><br>';
    $html .= $prevAziendaIndirizzo . '<br>';
    $html .= $prevAziendaCap . ' ' . $prevAziendaCitta . ' (' . $prevAziendaProv . ')<br>';
    $html .= 'P.IVA: ' . $prevAziendaPiva . '</p>';
    $html .= '<p>Alla cortese att.ne di ' . $prevNome . ' ' . $prevCognome . '<br>';
    $html .= '<em>Email:</em> ' . $prevEmail . '<br><em>Tel.:</em> ' . $prevTelefono . '</p>';
} else {
    $html .= '<p style="text-align:right;"><strong>' . $prevNome . ' ' . $prevCognome . '</strong><br>';
    $html .= $prevIndirizzo . '<br>';
    $html .= $prevCap . ' ' . $prevCitta . ' (' . $prevProv . ')</p>';
    $html .= '<p style="text-align:right;"><em>CF:</em> ' . $prevCf . '<br>';
    $html .= '<em>Email:</em> ' . $prevEmail . '<br><em>Tel.:</em> ' . $prevTelefono . '</p>';
}

$html .= '<h3 style="text-transform:uppercase; font-weight:600; color:#251C36; margin-bottom:16px; border-bottom:2px solid #000;">OFFERTA: ' . $prevTitolo . '</h3>';

if ($prevNota && $prevNota != "") {
    $html .= $prevNota;
}

if ($prevModPag && $prevModPag != "" && $prevModPag != "--") {
    $html .= '<p style="font-size:16px;"><strong>MODALITÀ DI PAGAMENTO:</strong> ' . $prevModPag . '<br>';
}

if ($prevUnaTantum && $prevUnaTantum != "") {
    $html .= '<strong>IMPORTO UNA TANTUM:</strong> € ' . $prevUnaTantum . '<br>';
}

if ($prevImportoRateo && $prevImportoRateo != "") {
    $html .= '<strong>RATEO:</strong> ' . $prevImportoNumRate . ' rate da € ' . $prevImportoRateo . ' + IVA</p>';
}

$html .= '</div>';

// Scrivi l'HTML nel PDF
$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);

// Crea directory per i PDF se non esiste
$pdf_dir = dirname(__FILE__) . '/pdf_temp/';
if (!file_exists($pdf_dir)) {
    mkdir($pdf_dir, 0755, true);
}

// Nome file PDF
$pdf_filename = 'preventivo_' . $prevNumero . '_' . $prevAnno . '_' . time() . '.pdf';
$pdf_path = $pdf_dir . $pdf_filename;

// Salva il PDF su disco (Output('F'))
$pdf->Output($pdf_path, 'F');

// Verifica che il PDF sia stato creato
if (!file_exists($pdf_path)) {
    die('Errore: Impossibile creare il file PDF');
}

// Configura PHPMailer
$mail = new PHPMailer(true);

try {
    // Configurazione SMTP (modifica con i tuoi parametri)
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // Modifica con il tuo server SMTP
    $mail->SMTPAuth = true;
    $mail->Username = 'your-email@gmail.com'; // Modifica con la tua email
    $mail->Password = 'your-app-password'; // Modifica con la tua password app
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Impostazioni email
    $mail->setFrom($emittEmail ?? 'noreply@example.com', $emittNome);
    $mail->addAddress($prevEmail, $prevNome . ' ' . $prevCognome);
    
    // Aggiungi CC se necessario
    // $mail->addCC('admin@example.com');

    // Contenuto email
    $mail->isHTML(true);
    $mail->Subject = 'Preventivo ' . $prevNumero . '/' . $prevAnno . ' - ' . $prevTitolo;
    
    $mail->Body = '
    <h2>Gentile ' . $prevNome . ' ' . $prevCognome . ',</h2>
    <p>In allegato trova il preventivo richiesto:</p>
    <ul>
        <li><strong>Numero:</strong> ' . $prevNumero . '/' . $prevAnno . '</li>
        <li><strong>Titolo:</strong> ' . $prevTitolo . '</li>
        <li><strong>Data:</strong> ' . $prevDataIta . '</li>
    </ul>
    <p>Per qualsiasi domanda, non esiti a contattarci.</p>
    <p>Cordiali saluti,<br>' . $emittNome . '</p>
    ';

    $mail->AltBody = 'Preventivo ' . $prevNumero . '/' . $prevAnno . ' - ' . $prevTitolo;

    // Aggiungi il PDF come allegato
    $mail->addAttachment($pdf_path, $pdf_filename);

    // Invia l'email
    $mail->send();
    
    echo '<h2>Email inviata con successo!</h2>';
    echo '<p>Il preventivo è stato inviato a: ' . $prevEmail . '</p>';
    echo '<p>File PDF: ' . $pdf_filename . '</p>';
    
    // Opzionale: elimina il file PDF dopo l'invio
    // unlink($pdf_path);
    
} catch (Exception $e) {
    echo '<h2>Errore nell\'invio email:</h2>';
    echo '<p>Messaggio: ' . $mail->ErrorInfo . '</p>';
    
    // Mantieni il file PDF per debug
    echo '<p>File PDF salvato in: ' . $pdf_path . '</p>';
}

// Pulisci i file PDF più vecchi di 24 ore (opzionale)
$files = glob($pdf_dir . '*.pdf');
foreach ($files as $file) {
    if (filemtime($file) < time() - 86400) { // 24 ore
        unlink($file);
    }
}
?>
