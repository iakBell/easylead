<?php
/*Template name: scarica pdf*/

// Include WordPress bootstrap
require_once( dirname(__FILE__) . '/../../../wp-load.php' );
// Include the main TCPDF library (search for installation path).

// Verifica che sia passato l'ID del preventivo
$prevId = isset($_GET['prev']) ? floatval($_GET['prev']) : 0.0;
$prezzoTotPrev = isset($_GET['prezzoTotPrev']) ? floatval($_GET['prezzoTotPrev']) : 0.0;
$prezzoTotPrev = number_format($prezzoTotPrev,2,",","");
$prezzoSIva = isset($_GET['prezzoSIva']) ? floatval($_GET['prezzoSIva']) : 0.0;
$prezzoIva = isset($_GET['prezzoIva']) ? floatval($_GET['prezzoIva']) : 0.0;
$prezzoConIva = isset($_GET['prezzoConIva']) ? floatval($_GET['prezzoConIva']) : 0.0;
$prezzoSIva = number_format($prezzoSIva,2,",","");
$prezzoIva = number_format($prezzoIva,2,",","");
$prezzoConIva = number_format($prezzoConIva,2,",","");
$prevSconto = isset($_GET['prevSconto']) ? floatval(str_replace(',', '.', $_GET['prevSconto'])) : 0.0;
$prevTipoSconto = isset($_GET['prevTipoSconto']) ? sanitize_text_field($_GET['prevTipoSconto']) : '';
if ($prevTipoSconto == "euro") {
    $prevTipoScontoSimb = "€";
} else {
    $prevTipoScontoSimb = "%";
}
$totaleImponibile = isset($_GET['totaleImponibile']) ? floatval(str_replace(',', '.', $_GET['totaleImponibile'])) : 0.0;
$totaleSconti = isset($_GET['totaleSconti']) ? floatval(str_replace(',', '.', $_GET['totaleSconti'])) : 0.0;

if (empty($prevId)) {
    die('ID preventivo mancante.');
}

$totalePreventivo = ""; // Inizializza per uso nel template HTML
$the_queryPrev = new WP_Query( array( 'post_type' => 'preventivi','p' => $prevId ) );
if ( $the_queryPrev->have_posts() ) {
    while ( $the_queryPrev->have_posts() ) {
        $the_queryPrev->the_post();
        $prevTitolo = get_post_meta($post->ID, 'prevTitolo', true);
        $prevEmitt = get_post_meta($post->ID, 'prevEmitt', true);
        $prevData = get_post_meta($post->ID, 'prevData', true);
        $prevDataArray = explode("-",$prevData);
        $prevDataIta = $prevDataArray[2]."/".$prevDataArray[1]."/".$prevDataArray[0];
        $prevNota = get_post_meta($post->ID, 'prevNota', true);
        $prevNotaFinale = get_post_meta($post->ID, 'prevNotaFinale', true);
        $prevAutore = get_post_meta($post->ID, 'prevAutore', true);
        $prevNumero = get_post_meta($post->ID, 'prevNumero', true);
        $prevAnno = get_post_meta($post->ID, 'prevAnno', true);
        $prevStato = get_post_meta($post->ID, 'prevStato', true);
        $prevModPag = get_post_meta($post->ID, 'prevModPag', true);
        $prevUnaTantum = get_post_meta($post->ID, 'prevUnaTantum', true);
        $prevImportoRateo = get_post_meta($post->ID, 'prevImportoRateo', true);
        $prevImportoNumRate = get_post_meta($post->ID, 'prevImportoNumRate', true);
        $prevMostraTot = get_post_meta($post->ID, 'prevMostraTot', true);
        $prevKli = get_post_meta($post->ID, 'prevKli', true);
        $prevIva = get_post_meta($post->ID, 'prevIva', true);
        $prevLeadRif = get_post_meta($post->ID, 'prevLeadRif', true);
        $prevElencoProd = get_post_meta($post->ID, 'prevElencoProd', true);
        $prevListRifProd = get_post_meta($post->ID, 'prevListRifProd', true);
        $prevElencoQtaProd = get_post_meta($post->ID, 'prevElencoQtaProd', true);
        $prevElencoIvaProd = get_post_meta($post->ID, 'prevElencoIvaProd', true);
        $prevElencoScontoProd = get_post_meta($post->ID, 'prevElencoScontoProd', true);
        $prevElencoTipoScontoProd = get_post_meta($post->ID, 'prevElencoTipoScontoProd', true);
        if ($prevElencoProd && $prevElencoProd!="") {
            $prevElencoProdArray = explode(",", $prevElencoProd);
            $prevElencoProdArrayTot = count($prevElencoProdArray);
            $prevListRifProdArray = explode(",",  $prevListRifProd);
            $prevElencoQtaProdArray = explode(",", $prevElencoQtaProd);
            $prevElencoIvaProdArray = explode(",", $prevElencoIvaProd);
            $prevElencoScontoProdArray = explode(",",$prevElencoScontoProd);
            $prevElencoTipoScontoProdArray = explode(",",$prevElencoTipoScontoProd);
        } else {
            // Inizializza array vuoti per evitare errori
            $prevElencoProdArray = array();
            $prevElencoProdArrayTot = 0;
            $prevListRifProdArray = array();
            $prevElencoQtaProdArray = array();
            $prevElencoIvaProdArray = array();
            $prevElencoScontoProdArray = array();
            $prevElencoTipoScontoProdArray = array();
        }
        // Totali PDF: se sconto > 0 mostra Totale imponibile, Sconto preventivo, poi Totale senza IVA, IVA, Totale preventivo; altrimenti solo gli ultimi tre
        $totaleImponibileFmt = number_format($totaleImponibile, 2, ",", "");
        $totaleScontiFmt = number_format($totaleSconti, 2, ",", "");

        $totalePreventivo .= '<table border="0" cellspacing="5" style="font-size:12px;border-bottom:2px solid #7057A8">';
        if ( $totaleSconti > 0 ) {
            $totalePreventivo .= '<tr><td width="80%" style="text-align:right;"><strong>Totale imponibile</strong></td><td style="text-align:left;">' . $totaleImponibileFmt . ' €</td></tr>';
            $totalePreventivo .= '<tr><td width="80%" style="text-align:right;"><strong>Sconto preventivo</strong></td><td style="text-align:left;">' . $totaleScontiFmt . ' €</td></tr>';
        }
        $totalePreventivo .= '<tr><td width="80%" style="text-align:right;"><strong>Totale senza IVA</strong></td><td style="text-align:left;">' . $prezzoSIva . ' €</td></tr>';
        $totalePreventivo .= '<tr><td width="80%" style="text-align:right;"><strong>IVA</strong></td><td style="text-align:left;">' . $prezzoIva . ' €</td></tr>';
        $totalePreventivo .= '<tr><td width="80%" style="text-align:right;"><strong>Totale preventivo</strong></td><td style="text-align:left;">' . $prezzoConIva . ' €</td></tr>';
        $totalePreventivo .= '</table>';
    }
    wp_reset_postdata();
    
    // INIZIO prodotti
$contenutoProdotti = "<table border='0' cellspacing='5' style='font-size:12px'>";
$indicePrev = 0; // Inizializza la variabile
for ($prod=0;$prod<$prevElencoProdArrayTot; $prod++) {
    $the_queryProdPrint = new WP_Query( array( 'post_type' => 'prodotti', 'page_id' => $prevElencoProdArray[$prod] ) );
    if ( $the_queryProdPrint->have_posts() ) {
        while ( $the_queryProdPrint->have_posts() ) {
            $the_queryProdPrint->the_post();
            $contenuto = get_the_content();
            $prodNome = get_the_title();
            $prodDescrizione = get_post_meta($post->ID, 'prodDescrizione', true);
            $prodPrezzoAppo = get_post_meta($post->ID, 'prodPrezzo', true);
            // $prodPrezzo = number_format($prodPrezzoAppo,2,",",".");
            $prodPrezzo = str_replace(",", ".", $prodPrezzoAppo);
            $prodIva = get_post_meta($post->ID, 'prodIva', true);
            $prodPrezzoEuro = get_post_meta($post->ID, 'prodPrezzoInternoEuro', true);
            $prodPrezzoCent = get_post_meta($post->ID, 'prodPrezzoInternoCent', true);
            if ( has_post_thumbnail() ) {
                $imgEvid2 = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
            }
            if ( ! empty( $imgEvid2[0] ) ) {
                $immagineProdotto = '<img src="'.$imgEvid2[0].'" width="100" >';
            } else {
                $immagineProdotto = '';
            }
            // INIZIA CERCA PREZZO
            if (isset($prevListRifProdArray[$prod]) && $prevListRifProdArray[$prod] && $prevListRifProdArray[$prod]!="n") {
                $prodPrezzo = "da listino";
                // echo var_dump($prevListRifProdArray);
                //carica listino
                $the_queryListRifProd = new WP_Query( array( 'post_type' => 'listini', 'page_id' => $prevListRifProdArray[$prod] ) );
                if ( $the_queryListRifProd->have_posts() ) {
                    while ( $the_queryListRifProd->have_posts() ) {
                        $the_queryListRifProd->the_post();
                        $listinoElencoProd = get_post_meta($post->ID, 'listinoElencoProd', true);
                        $listinoElencoProdArray = explode(",",$listinoElencoProd);
                        $listinoElencoProdArrayTot = count($listinoElencoProdArray);
                        $listinoElencoProdEuro = get_post_meta($post->ID, 'listinoElencoProdEuro', true);
                        $listinoElencoProdEuroArray = explode(",",$listinoElencoProdEuro);
                        $listinoElencoProdCent = get_post_meta($post->ID, 'listinoElencoProdCent', true);
                        $listinoElencoProdCentArray = explode(",",$listinoElencoProdCent);
                        for ($pr=0;$pr<$listinoElencoProdArrayTot;$pr++) {
                            if ($listinoElencoProdArray[$pr]==$prevElencoProdArray[$prod]) {
                                $prodPrezzoEuro = $listinoElencoProdEuroArray[$pr];
                                $prodPrezzoCent = $listinoElencoProdCentArray[$pr];
                            }
                        }
                        unset($pr);
                    }
                }
                //individua index id prod
            } else {
                // echo "prodottto: $prodotto<br>";
                // echo var_dump($prevListRifProdArray);
                // echo "non da listino: $prevListRifProd";
                
            }
            $contenutoProdotti .= '<tr style="border-bottom:2px solid #eee;margin-bottom:16px;font-size:12px">';
            $contenutoProdotti .= '<td width="20%">'.$immagineProdotto.'</td>';
            $contenutoProdotti .= '<td width="50%"><font style="font-size:12px"><strong>'.$prodNome.'</strong></font><br>';
            $contenutoProdotti .= '<font style="font-size:10px"><strong>'.$prodDescrizione.'</strong></font><br>'; 
            $contenutoProdotti .= '<font style="font-size:10px">'.$contenuto.'</font></td>';
            $contenutoProdotti .= '<td width="15%" style="font-size:10px"><strong>'.$prodPrezzoEuro.','.$prodPrezzoCent.' € (iva '.$prevElencoIvaProdArray[$indicePrev].' %)</strong></td>';
            $contenutoProdotti .= '<td width="15%" style="font-size:10px">Qtà: '.(isset($prevElencoQtaProdArray[$indicePrev]) ? $prevElencoQtaProdArray[$indicePrev] : '0').'</td>';
            $contenutoProdotti .= '</tr>';
            $contenutoProdotti .= '<tr><td colspan="4"><div style="border-bottom:2px solid #eee"></div></td></tr>';
            unset($prodPrezzo);
            unset($imgEvid2);
        }
        wp_reset_postdata();
    }
    $indicePrev++;
}
$contenutoProdotti .= '</table>';
$contenutoProdotti .= '<div style="border-bottom:2px solid #7057A8"></div>';
// FINE prodotti

// INIZIO emittente
$the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti','p' => $prevEmitt ) );
if ( $the_queryEmitt->have_posts() ) {
    while ( $the_queryEmitt->have_posts() ) {
        $the_queryEmitt->the_post();
        $emittNome = get_post_meta($post->ID, 'emittNome', true);
        $emittIndirizzo = get_post_meta($post->ID, 'emittIndirizzo', true);
        $emittCap = get_post_meta($post->ID, 'emittCap', true);
        $emittCitta = get_post_meta($post->ID, 'emittCitta', true);
        $emittProv = get_post_meta($post->ID, 'emittProv', true);
        $emittPiva = get_post_meta($post->ID, 'emittPiva', true);
        $emittCF = get_post_meta($post->ID, 'emittCF', true);
        $emittPrevAnni = get_post_meta($post->ID, 'emittPrevAnni', true);
        $emittPrevNumeri = get_post_meta($post->ID, 'emittPrevNumeri', true);
        if (has_post_thumbnail()) {
            $emittLogo = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
        } else {
            $emittLogo = array(''); // Inizializza array vuoto per evitare errori
        }
    }
    wp_reset_postdata();
} else {
    die('EMITTENTE non trovata');
}

// Inizializza variabili cliente
$nomeK = "Cliente non trovato";
$indirizzoK = "";
$indirizzoPIVCF = "";
$prevNome = "";
$prevCognome = "";

$the_queryPrevKli = new WP_Query( array( 'post_type' => 'klienti','page_id' => absint($prevKli) ) );
if ( $the_queryPrevKli->have_posts() ) {
    while ( $the_queryPrevKli->have_posts() ) {
        $the_queryPrevKli->the_post();
        $prevKliTipo = get_post_meta($post->ID, 'kliTipo', true);
        //cliente privato o referente
        $prevNome = get_post_meta($post->ID, 'kliNome', true);
        $prevCognome = get_post_meta($post->ID, 'kliCognome', true);
        $prevEmail = get_post_meta($post->ID, 'kliEmail', true);
        $prevTelefono = get_post_meta($post->ID, 'kliTelefono', true);
        if ($prevKliTipo == "privato") {
            //dati privato
            $nomeK= "$prevNome $prevCognome";
            $prevCf = get_post_meta($post->ID, 'kliCf', true);
            $prevIndirizzo = get_post_meta($post->ID, 'kliPrivIndirizzo', true);
            $prevCitta = get_post_meta($post->ID, 'kliPrivCitta', true);
            $prevProv = get_post_meta($post->ID, 'kliPrivProv', true);
            $prevCap = get_post_meta($post->ID, 'kliPrivCap', true);
            $indirizzoK = "$prevIndirizzo - $prevCap $prevCitta ($prevProv)";
            if ($prevCf && $prevCf!="") {
                $indirizzoPIVCF = "CF: $prevCf";
            }
        } else {
            //dati azienda
            $nomeK = get_post_meta($post->ID, 'kliAziendaNome', true);
            $prevAziendaCF = get_post_meta($post->ID, 'kliAziendaCF', true);
            $prevAziendaPiva = get_post_meta($post->ID, 'kliAziendaPiva', true);
            $prevAziendaIndirizzo = get_post_meta($post->ID, 'kliAziendaIndirizzo', true);
            $prevAziendaCitta = get_post_meta($post->ID, 'kliAziendaCitta', true);
            $prevAziendaProv = get_post_meta($post->ID, 'kliAziendaProv', true);
            $prevAziendaCap = get_post_meta($post->ID, 'kliAziendaCap', true);
            $indirizzoK = "$prevAziendaIndirizzo - $prevAziendaCap $prevAziendaCitta ($prevAziendaProv)";
            $indirizzoPIVCF = "P.IVA: $prevAziendaPiva<br>";
            if ($prevAziendaCF && $prevAziendaCF!="") {
                $indirizzoPIVCF .= "CF: $prevAziendaCF";
            }
        }
    }
}
wp_reset_postdata();

} else {
    die('Preventivo non trovato');
}

// require_once('tcpdf_include.php');
// require_once get_template_directory() . '/tcpdf_include.php';   
require_once('vendor/tcpdf/tcpdf.php');
// require_once('tcpdf_include.php');

// Extend the TCPDF class to create custom Header and Footer
class MYPDF extends TCPDF {

        function Footer()
            {
                $year = date('Y');
                $footertext = "<p style='margin-left:8px;font-size:10px'><strong style='font-size:12px'>$emittNome</strong><br>";
                $footertext .= "$emittIndirizzo - $emittCap $emittCitta ($emittProv)<br>";
                $footertext .= "P.IVA: $emittPiva<br>";
                $footertext .= "CF: $emittCF</p>";
                $this->writeHTMLCell(0, 0, '', '', $footertext, 0, 0, false,true, "L", true);
                $this->SetY(270);
                // Set font
                $this->SetFont('helvetica', 'P', 8);
                // Page number
                $this->writeHTML($footertext, false, true, false, true);

            }

}

// Pulisce qualsiasi output buffer per evitare errori
if (ob_get_level()) {
    ob_end_clean();
}
$pdf = new MYPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins, left-top-right
$pdf->SetMargins(20, 10, 10);

// remove default header/footer
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, 20);


// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Easy Digital Srl');
$pdf->SetTitle('Preventivo');
// $pdf->SetSubject('Preventivo');
// $pdf->SetKeywords('TCPDF, PDF, example, test, guide');

// set default header data
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

// set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));


// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// set some language-dependent strings (optional)
if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
	require_once(dirname(__FILE__).'/lang/eng.php');
	$pdf->setLanguageArray($l);
}

// ---------------------------------------------------------

// set font
$pdf->SetFont('helvetica', '', 12);
// $pdf->SetFont('Montserrat', '',12);
// add a page
$pdf->AddPage();


$html = <<<EOD
<table border="0" cellspacing="5" cellpadding="8" style="font-size:10pt">
<tr><td>
<img src="$emittLogo[0]" alt="Logo $emittNome" width="100">
</td></tr>
<tr><td align="right">
<p style="font-size:10px">Roma, $prevDataIta</p>
</td></tr>
<tr><td>
<strong style="font-size:12px">$emittNome</strong><br>
<span style="font-size:10px">$emittIndirizzo - $emittCap $emittCitta ($emittProv)<br>
P.IVA: $emittPiva<br>
CF: $emittCF</span>
</td></tr>
<tr><td align="right" bgcolor="#E6DFF5">
<div style="font-size:12px;">Spett.le<br><strong>$nomeK</strong><br>
<span style="font-size:10px">$indirizzoK<br>
$indirizzoPIVCF</span></div>
</td></tr>
<tr><td style="border-bottom:2px solid #7057A8">
<font style="font-size:10px">Alla cortese att.ne<br><strong style="font-size:12px">$prevNome $prevCognome</strong></font><br><br>
<font style="font-size:12px">OGGETTO: $prevTitolo</font>
</td></tr>
<tr><td>
$prevNota
</td></tr>
<tr><td>
$contenutoProdotti
</td></tr>
<tr><td>
$totalePreventivo
</td></tr>
<tr><td>
</td></tr>
<tr><td>
$prevNotaFinale
</td></tr>
</table>
EOD;

// Print text using writeHTMLCell()
$pdf->writeHTMLCell(0, 0, '', '', $html, 0, 1, 0, true, '', true);

// ---------------------------------------------------------

//Close and output PDF document
$pdf->Output('preventivo_' . $prevId . '.pdf', 'I');

//============================================================+
// END OF FILE
//============================================================+
?>