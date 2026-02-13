<?php
/*Template name: test salva fattura*/
?>
<?php get_header('vuoto');?>

<div class="wrap">
<?php 
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    // echo "<div class='ms-5'>Salve $my_user</div>";

    $fattIdPost = $_POST["fattIdPost"];
    // echo "--------------------------------------------------------------------- $fattIdPost";
    $fattTitolo = $_POST["fattTitolo"];
    // echo "--------------------------------------------------------------------- $fattTitolo";
    // INIZIO RECUPERO DATI
    // DATI CLIENTE
    $contrattoEmittente = $_POST["contrattoEmittente"];
    $nome = $_POST["nome"];
    $p_iva = $_POST["p_iva"];
    $cf = $_POST["cf"];
    $indirizzo = $_POST["indirizzo"];
    $cap = $_POST["cap"];
    $comune = $_POST["comune"];
    $provincia = $_POST["provincia"];
    $nazione = $_POST["nazione"];
    $notaInterna = $_POST["notaInterna"];
    // $data_fattura = $_POST["data_fattura"];
    $data_fattura = date_create("Now");
    $data_fattura= $data_fattura->format("Y-m-d");
    // echo "data_fattura: $data_fattura<br>";
    $oggetto = $_POST["oggetto"];
    $oggetto_visibile = $_POST["oggetto_visibile"];
    $nome_item = $_POST["nome_item"];//andava in list-item, in caso rimetterlo
    $descrizione_item = $_POST["descrizione_item"];
    // Legge il valore IVA dal POST e lo converte a intero
    $fatturaIva = isset($_POST["fatturaIvaXFic"]) ? intval($_POST["fatturaIvaXFic"]) : 0;
    
    if ($fatturaIva < 0 || $fatturaIva > 100) {
        echo "<div class='alert alert-danger'>";
        echo "<strong>ERRORE:</strong> L'aliquota IVA non è valida (deve essere tra 0 e 100).";
        echo "</div>";
        exit;
    }
    $prezzo_netto = round(floatval($_POST["prezzo_netto"]), 2); // Arrotonda a 2 decimali
    $prezzo_lordoU = $_POST["prezzo_lordo"];
    $prezzo_lordo = str_replace(",", "", $prezzo_lordoU);
    $prezzo_lordo = round(floatval($prezzo_lordo), 2); // Arrotonda a 2 decimali
    // echo "prezzo_lordo: $prezzo_lordo<br>";
    $metodo_pagamento = $_POST["mod_pagamentoID"];
    $codiceDestinatario = $_POST["codice_destinatario"];
    if ($codiceDestinatario =="nocoded" || $codiceDestinatario=="NOCODED" || $codiceDestinatario=="" || !$codiceDestinatario) {
        $codiceDestinatario = null;
    }
    $pec = $_POST["pec"];
    $fatturaContrRif = $_POST["contr_rif"];
    $mp_code = $_POST["mp_code"];
    // echo "met pag: $mp_code";
    $totTasse = round($prezzo_lordo - $prezzo_netto, 2); // Arrotonda a 2 decimali
    
    // Validazione importi per evitare errori di pagamento
    if ($prezzo_lordo <= 0) {
        echo "<div class='alert alert-danger'>";
        echo "<strong>Errore:</strong> L'importo lordo deve essere maggiore di zero.";
        echo "</div>";
        exit;
    }
    
    if ($prezzo_netto <= 0) {
        echo "<div class='alert alert-danger'>";
        echo "<strong>Errore:</strong> L'importo netto deve essere maggiore di zero.";
        echo "</div>";
        exit;
    }
    
    // Verifica che il totale delle tasse sia coerente
    $totTasseCalcolato = round($prezzo_lordo - $prezzo_netto, 2);
    if (abs($totTasse - $totTasseCalcolato) > 0.01) {
        echo "<div class='alert alert-warning'>";
        echo "<strong>Attenzione:</strong> Le tasse calcolate ($totTasseCalcolato) non corrispondono alle tasse inserite ($totTasse).";
        echo "</div>";
        $totTasse = $totTasseCalcolato; // Usa il valore calcolato
    }
    
    // Verifica finale che il totale sia esatto
    $totaleVerificato = round($prezzo_netto + $totTasse, 2);
    if (abs($totaleVerificato - $prezzo_lordo) > 0.01) {
        echo "<div class='alert alert-danger'>";
        echo "<strong>ERRORE CRITICO:</strong> Il totale calcolato ($totaleVerificato) non corrisponde al totale lordo ($prezzo_lordo).";
        echo "<br>Questo causerà l'errore 'Il totale dei pagamenti non corrisponde al totale da pagare'.";
        echo "</div>";
        // Correggi automaticamente il totale lordo
        $prezzo_lordo = $totaleVerificato;
        echo "<div class='alert alert-info'>";
        echo "<strong>Correzione automatica:</strong> Totale lordo corretto a €" . number_format($prezzo_lordo, 2, ',', '.');
        echo "</div>";
    }
    
    // echo "DATA: $data_fattura<br>";
    // echo "TOTALE LORDO: $prezzo_lordo<br>";
    // echo "TOTALE NETTO: $prezzo_netto<br>";
    // echo "TOTALE TASSE: $totTasse<br>";
    // FINE RECUPERO DATI

    // CARICO I DATI DELL'EMITTENTE
    $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti','page_id' => $contrattoEmittente ) );
    if ( $the_queryEmitt->have_posts() ) {
        while ( $the_queryEmitt->have_posts() ) {
            $the_queryEmitt->the_post();
            $emittFicEmail = get_post_meta($post->ID, 'emittFicEmail', true);
            $emittFidToken = get_post_meta($post->ID, 'emittFidToken', true);
            $emittFidID = get_post_meta($post->ID, 'emittFidID', true);
        }
    }
    wp_reset_postdata();

    if (empty($emittFidToken) || empty($emittFidID)) {
        echo "<div class='alert alert-danger'>ERRORE: Dati emittente mancanti.</div>";
        exit;
    }
    
    // Mappatura IVA: valori e relativi ID
    $vat_values = array(22, 0);
    $vat_ids = array(0, 23); // 22% -> id 0, 0% -> id 23 (Escluso Art.74 ter D.P.R. 633/72)
    
    // Cerca l'ID IVA corrispondente al valore
    $vat_id_used = null;
    foreach ($vat_values as $index => $vat_value) {
        if ($vat_value == $fatturaIva) {
            $vat_id_used = $vat_ids[$index];
            break;
        }
    }
    
    // Blocca se non trova l'ID corretto
    if ($vat_id_used === null) {
        echo "<div class='alert alert-danger'>";
        echo "<strong>ERRORE:</strong> Aliquota IVA " . $fatturaIva . "% non valida. Sono supportate solo 22% e 0%.";
        echo "</div>";
        exit;
    }
    
    /* CHIAMATA API VAT_TYPES COMMENTATA
    $vat_url = "https://api-v2.fattureincloud.it/c/$emittFidID/info/vat_types";
    $vat_autorizzazione = "Authorization: Bearer $emittFidToken";
    $vat_curl = curl_init();
    curl_setopt_array($vat_curl, array(
        CURLOPT_URL => $vat_url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => array(
            $vat_autorizzazione,
            'Content-Type: application/json'
        ),
    ));
    $vat_response = curl_exec($vat_curl);
    $vat_http_code = curl_getinfo($vat_curl, CURLINFO_HTTP_CODE);
    curl_close($vat_curl);
    */
    
    $url_chiamata = "https://api-v2.fattureincloud.it/c/$emittFidID/issued_documents";
    $url_autorizzazione = "Authorization: Bearer $emittFidToken";
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => $url_chiamata,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
        "data": {
            "type": "invoice",
            "entity": {
                "name": "'.$nome.'",
                "vat_number": "'.$p_iva.'",
                "tax_code": "'.$cf.'",
                "address_street": "'.$indirizzo.'",
                "address_postal_code": "'.$cap.'",
                "address_city": "'.$comune.'",
                "address_province": "'.$provincia.'",
                "address_extra": "",
                "country": "'.$nazione.'",
                "withholding_tax": false,
                "other_withholding_tax": false,
                "ei_code": "'.$codiceDestinatario.'",
                "certified_email": "'.$pec.'"
            },
            "amount_net": '.$prezzo_netto.',
            "amount_vat": '.$totTasse.',
            "amount_gross": '.$prezzo_lordo.',
            "amount_withholding_tax_taxable": 0,
            "amount_withholding_tax": 0,
            "amount_other_withholding_tax": 0,
            "amount_cassa": 0,
            "amount_rivalsa": 0,
            "amount_enasarco_taxable": 0,
            "amount_enasarco": 0,
            "amount_other_enasarco_taxable": 0,
            "amount_other_enasarco": 0,
            "amount_due_discount": 0,
            "show_payment_method": true,
            "date": "'.$data_fattura.'",
            "subject": "'.$notaInterna.'",
            "visible_subject": "'.$oggetto_visibile.'",
            "e_invoice": true,
            "ei_data": {
                "payment_method": "'.$mp_code.'"
            },
            "currency": {
                "id": "EUR",
                "exchange_rate": "1.00000",
                "symbol": "€"
                },
            "language": {
                "code": "it",
                "name": "Italiano"
                },
            "payment_method": {
                "id": '.$metodo_pagamento.'
            },
            "items_list": [{
                "name": "",
                "description": "'.$descrizione_item.'",
                "qty": 1,
                "net_price": '.$prezzo_netto.',
                "gross_price": '.$prezzo_lordo.',
                "vat": {
                    "id": ' . $vat_id_used . ',
                    "value": ' . $fatturaIva . '
                }
            }],
            "payments_list": [
                {
                    "due_date": "'.$data_fattura.'",
                    "amount": '.$prezzo_lordo.',
                    "status": "not_paid",
                    "payment_terms": {
                        "days": 0,
                        "type": "standard"
                    }
                }
            ],
            "options": {
                "fix_payments": true
            }
        }
    }',
    CURLOPT_HTTPHEADER => array(
        $url_autorizzazione,
        'Content-Type: application/json'
    ),
));

$response = curl_exec($curl);
$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

// Verifica se ci sono errori nella chiamata cURL
if (curl_error($curl)) {
    echo "<div class='alert alert-danger'>";
    echo "<strong>ERRORE:</strong> Errore di connessione: " . curl_error($curl);
    echo "</div>";
    curl_close($curl);
    exit;
}

curl_close($curl);

// Verifica se la risposta è un JSON valido
$data = json_decode($response, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo "<div class='alert alert-danger'>";
    echo "<strong>ERRORE:</strong> Risposta API non valida: " . json_last_error_msg();
    echo "</div>";
    exit;
}

// Verifica se ci sono errori nella risposta API
if (isset($data['error'])) {
    echo "<div class='alert alert-danger'>";
    echo "<strong>ERRORE API:</strong> " . htmlspecialchars($data['error']['message']) . "<br>";
    if (isset($data['error']['validation_result'])) {
        echo "<strong>Errori di validazione:</strong><br>";
        foreach ($data['error']['validation_result'] as $field => $errors) {
            echo "- <strong>$field:</strong> " . implode(', ', $errors) . "<br>";
        }
    }
    echo "</div>";
    exit;
}

// Verifica se la risposta contiene i dati attesi
if (!isset($data['data'])) {
    echo "<div class='alert alert-danger'>";
    echo "<strong>Missing Data:</strong> La risposta API non contiene il campo 'data'";
    echo "</div>";
    exit;
}

$elencoData = $data['data'];
// Output dei dati con operatori PHP
$fatturaIDFic = $elencoData['id'];
$date = $elencoData['date'];
$number = $elencoData['number'];
$payList = $elencoData['payments_list'];
$payment = $payList[0];
$paymentID = $payment['id'];
$paymentDuedate = $payment['due_date'];
echo "--------------------data : payments_list : id= $paymentID<br>";
echo "--------------------data : payments_list : due_date= $paymentDuedate<br>";
foreach ($payment as $py) {
    echo "$py<br>";
}
echo "<br><br>------------------------------------Post ID: " . $fatturaIDFic . "<br>";

// AGGIORNO LA FATTURA CON IL NUMERO DI ID RILASCIATO DA FATTURE IN CLOUD
$post_arr = array(
        'ID'   => $fattIdPost,
        'post_title'   => $fattTitolo,
        'post_status'  => 'publish',
        'post_type' => 'fatture',
        'post_author'  => $my_user_id,
        'meta_input'   => array(
            'fatturaIDFic' => $fatturaIDFic,
            'fatturaDataFic' => $data_fattura,
            'fatturaPayId' => $paymentID,
            'fatturaDuedate' => $paymentDuedate,
            'fatturaDataEmissFic' => $date,
            'fatturaNumberFic' => $number,
            'fatturaStato' => 'Emessa',
        )
    );

    if ($fatturaIDFic && $fatturaIDFic !="" ) {
        $post_id = wp_insert_post( $post_arr );
        echo "<p class='text-center mb-5 h4'>Fattura $fattTitolo è stata aggiornata</p>";
    } else {
        echo "<p class='text-center text-danger mb-5 h4'>FATTURA NON AGGIORNATA</p>";
    }
    if (!is_wp_error($post_id)) {
    } else {
        echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
        echo $post_id->get_error_message();
        echo "</p>";
    }
?>

    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Salvataggio fattura su Fatture in cloud</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <!-- <a href="/fattura?fatt=<?php //echo $fattIdPost;?>" class="btn btn-brand">Torna alla fattura</a> -->
                    <script>
                        // setTimeout(function() {
                        //     location.href = "/fattura?fatt=<?php echo $fattIdPost;?>";
                        // }, 2500);
                    </script>
                    <a href="<?php echo home_url(); ?>/fattura?fatt=<?php echo $fattIdPost;?>" class="btn btn-brand">Torna alla fattura</a>
                </div>

            </div> 
        </div>
    </div>
</div>
<?php } ?>

<?php

?>

<?php get_footer('vuoto');?>