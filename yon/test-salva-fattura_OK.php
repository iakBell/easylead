<?php
/*Template name: test salva fattura*/
?>
<?php get_header('vuoto');?>

<div class="wrap ms-5 ps-5">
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
    // $data_fattura = $_POST["data_fattura"];
    $data_fattura = date_create("Now");
    $data_fattura= $data_fattura->format("Y-m-d");
    // echo "data_fattura: $data_fattura<br>";
    $oggetto = $_POST["oggetto"];
    $oggetto_visibile = $_POST["oggetto_visibile"];
    $nome_item = $_POST["nome_item"];
    $descrizione_item = $_POST["descrizione_item"];
    $prezzo_netto = round(floatval($_POST["prezzo_netto"]), 2); // Arrotonda a 2 decimali
    $prezzo_lordoU = $_POST["prezzo_lordo"];
    $prezzo_lordo = str_replace(",", "", $prezzo_lordoU);
    $prezzo_lordo = round(floatval($prezzo_lordo), 2); // Arrotonda a 2 decimali
    // echo "prezzo_lordo: $prezzo_lordo<br>";
    $metodo_pagamento = $_POST["mod_pagamentoID"];
    $codiceDestinatario = $_POST["codice_destinatario"];
    if ($codiceDestinatario=="" || !$codiceDestinatario) {
        $pec = $_POST["pec"];
    } else {
        $pec = "";
    }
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

    // CARICO I DATI DELL'EMITTENTE PER OTTENERE TOKEN E ID DI FiC
    $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti','page_id' => $contrattoEmittente ) );
    if ( $the_queryEmitt->have_posts() ) {
        while ( $the_queryEmitt->have_posts() ) {
            $the_queryEmitt->the_post();
            $emittFicEmail = get_post_meta($post->ID, 'emittFicEmail', true);
            $emittFidToken = get_post_meta($post->ID, 'emittFidToken', true);
            $emittFidID = get_post_meta($post->ID, 'emittFidID', true);
            echo "$emittFidToken<br>$emittFicEmail<br>$emittFidID<br>";
        }
    }

    // FINE
    
    // Recupera le aliquote IVA disponibili per debug
    $vat_url = "https://api-v2.fattureincloud.it/c/$emittFidID/vat_types";
    $vat_curl = curl_init();
    curl_setopt_array($vat_curl, array(
        CURLOPT_URL => $vat_url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => array(
            $url_autorizzazione,
            'Content-Type: application/json'
        ),
    ));
    $vat_response = curl_exec($vat_curl);
    $vat_data = json_decode($vat_response, true);
    
    echo "<div class='alert alert-info'>";
    echo "<h5>Aliquote IVA Disponibili:</h5>";
    $correct_vat_id = null;
    if (isset($vat_data['data'])) {
        echo "<strong>Elenco Completo delle Aliquote IVA:</strong><br>";
        echo "<table class='table table-sm table-bordered'>";
        echo "<thead><tr><th>ID</th><th>Valore</th><th>Nome</th><th>Descrizione</th><th>Stato</th></tr></thead>";
        echo "<tbody>";
        
        foreach ($vat_data['data'] as $vat) {
            $status = "";
            if ($vat['value'] == 22) {
                $correct_vat_id = $vat['id'];
                $status = "✅ <strong>CORRETTO PER 22%</strong>";
            } elseif ($vat['id'] == 0) {
                $status = "⚠️ <strong>ID 0 (Fallback)</strong>";
            }
            
            echo "<tr>";
            echo "<td><strong>" . $vat['id'] . "</strong></td>";
            echo "<td>" . $vat['value'] . "%</td>";
            echo "<td>" . $vat['name'] . "</td>";
            echo "<td>" . (isset($vat['description']) ? $vat['description'] : 'N/A') . "</td>";
            echo "<td>" . $status . "</td>";
            echo "</tr>";
        }
        
        echo "</tbody></table>";
        
        echo "<br><strong>Riepilogo:</strong><br>";
        echo "- <strong>Totale aliquote trovate:</strong> " . count($vat_data['data']) . "<br>";
        echo "- <strong>Aliquote disponibili:</strong> ";
        foreach ($vat_data['data'] as $vat) {
            echo $vat['value'] . "% ";
        }
        echo "<br>";
        
        // Mostra campi aggiuntivi se presenti
        if (count($vat_data['data']) > 0) {
            $first_vat = $vat_data['data'][0];
            $additional_fields = array_diff(array_keys($first_vat), ['id', 'value', 'name', 'description']);
            if (!empty($additional_fields)) {
                echo "- <strong>Campi aggiuntivi disponibili:</strong> " . implode(', ', $additional_fields) . "<br>";
            }
        }
        
        if ($correct_vat_id === null) {
            echo "<br>⚠️ <strong>PROBLEMA:</strong> Nessuna aliquota IVA al 22% trovata!<br>";
            echo "Le aliquote disponibili sono: ";
            foreach ($vat_data['data'] as $vat) {
                echo $vat['value'] . "% ";
            }
            echo "<br>";
            echo "<br>🔍 <strong>ANALISI:</strong> L'API userà l'ID 0 che corrisponde a: ";
            foreach ($vat_data['data'] as $vat) {
                if ($vat['id'] == 0) {
                    echo $vat['value'] . "% (" . $vat['name'] . ")";
                    break;
                }
            }
            echo "<br>";
        } else {
            echo "<br>✅ <strong>SUCCESSO:</strong> Trovato ID $correct_vat_id per l'IVA al 22%<br>";
        }
    } else {
        echo "Errore nel recupero delle aliquote IVA: " . htmlspecialchars($vat_response);
        echo "<br><br><strong>Risposta Raw API:</strong><br>";
        echo "<pre>" . htmlspecialchars($vat_response) . "</pre>";
    }
    //13442733 -- ' . ($correct_vat_id !== null ? $correct_vat_id : 0) . '
    echo "<br><strong>Debug Raw Response:</strong><br>";
    echo "<pre>" . htmlspecialchars($vat_response) . "</pre>";
    echo "</div>";
    
    curl_close($vat_curl);
    
    // Debug: mostra gli importi prima dell'invio
    echo "<div class='alert alert-info'>";
    echo "<h5>Debug Importi Finali:</h5>";
    echo "<strong>Importo Netto:</strong> €" . number_format($prezzo_netto, 2, ',', '.') . "<br>";
    echo "<strong>Importo Tasse:</strong> €" . number_format($totTasse, 2, ',', '.') . "<br>";
    echo "<strong>Importo Lordo:</strong> €" . number_format($prezzo_lordo, 2, ',', '.') . "<br>";
    echo "<strong>Importo Pagamento:</strong> €" . number_format($prezzo_lordo, 2, ',', '.') . "<br>";
    echo "<strong>Totale Calcolato:</strong> €" . number_format($prezzo_netto + $totTasse, 2, ',', '.') . "<br>";
    echo "<strong>Differenza:</strong> €" . number_format(abs(($prezzo_netto + $totTasse) - $prezzo_lordo), 2, ',', '.') . "<br>";
    echo "<strong>Verifica:</strong> " . (abs(($prezzo_netto + $totTasse) - $prezzo_lordo) < 0.01 ? "✅ Corretto" : "❌ Errore") . "<br>";
    echo "<strong>Opzioni API:</strong> fix_payments=true<br>";
    $vat_id_used = $correct_vat_id !== null ? $correct_vat_id : 0;
    echo "<strong>Item Config:</strong> net_price=" . number_format($prezzo_netto, 2, '.', '') . ", gross_price=" . number_format($prezzo_lordo, 2, '.', '') . ", vat={id: $vat_id_used, value: 22}<br>";
    echo "<strong>JSON VAT inviato:</strong> {\"id\": $vat_id_used, \"value\": 22}<br>";
    echo "<strong>ID IVA utilizzato:</strong> $vat_id_used " . ($correct_vat_id !== null ? "(✅ Corretto per 22%)" : "(⚠️ Fallback a ID 0)") . "<br>";
    echo "<strong>Ritenute:</strong> Tutte le ritenute d'acconto sono impostate a 0 per evitare calcoli automatici<br>";
    echo "<strong>Strategia Pagamento:</strong> Amount impostato a €" . number_format($prezzo_lordo, 2, '.', '') . " (senza ritenute d'acconto)<br>";
    echo "<strong>Calcolo Atteso:</strong> Netto=" . number_format($prezzo_netto, 2, '.', '') . " + IVA=" . number_format($totTasse, 2, '.', '') . " = Lordo=" . number_format($prezzo_lordo, 2, '.', '') . "<br>";
    echo "<strong>Ritenute Disabilitate:</strong> withholding_tax=false e other_withholding_tax=false nell'entità cliente<br>";
    echo "<strong>Item JSON completo:</strong><br>";
    echo "<pre>";
    echo "{\n";
    echo "  \"name\": \"$nome_item\",\n";
    echo "  \"description\": \"$descrizione_item\",\n";
    echo "  \"qty\": 1,\n";
    echo "  \"net_price\": " . number_format($prezzo_netto, 2, '.', '') . ",\n";
    echo "  \"gross_price\": " . number_format($prezzo_lordo, 2, '.', '') . ",\n";
    echo "  \"vat\": {\n";
    echo "    \"id\": $vat_id_used,\n";
    echo "    \"value\": 22\n";
    echo "  }\n";
    echo "}";
    echo "</pre>";
    echo "<br><strong>Payment JSON:</strong><br>";
    echo "<pre>";
    echo "{\n";
    echo "  \"due_date\": \"$data_fattura\",\n";
    echo "  \"amount\": " . number_format($prezzo_lordo, 2, '.', '') . ",\n";
    echo "  \"status\": \"not_paid\",\n";
    echo "  \"payment_terms\": {\n";
    echo "    \"days\": 0,\n";
    echo "    \"type\": \"standard\"\n";
    echo "  }\n";
    echo "}";
    echo "</pre>";
    echo "</div>";
    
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
                "other_withholding_tax": false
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
            "subject": "'.$oggetto.'",
            "visible_subject": "'.$oggetto_visibile.'",
            "e_invoice": true,
            "ei_code": "'.$codiceDestinatario.'",
            "certified_email": "'.$pec.'",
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
                "name": "'.$nome_item.'",
                "description": "'.$descrizione_item.'",
                "qty": 1,
                "net_price": '.$prezzo_netto.',
                "gross_price": '.$prezzo_lordo.',
                "vat": {
                    "id": ' . ($correct_vat_id !== null ? $correct_vat_id : 0) . ',
                    "value": 22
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
        'Content-Type: application/json',
        'Content-Type: application/json'
    ),
));

$response = curl_exec($curl);
$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

// Debug: mostra la risposta completa
echo "<div class='alert alert-info'>";
echo "<h5>Debug API Response:</h5>";
echo "<strong>HTTP Code:</strong> $httpCode<br>";
echo "<strong>Response:</strong><br>";
echo "<pre>" . htmlspecialchars($response) . "</pre>";
echo "</div>";

// Verifica se ci sono errori nella chiamata cURL
if (curl_error($curl)) {
    echo "<div class='alert alert-danger'>";
    echo "<strong>cURL Error:</strong> " . curl_error($curl);
    echo "</div>";
}

curl_close($curl);
echo "<div class='d-noneNO'>$response</div>";

// Verifica se la risposta è un JSON valido
$data = json_decode($response, true);
if (json_last_error() !== JSON_ERROR_NONE) {
    echo "<div class='alert alert-danger'>";
    echo "<strong>JSON Error:</strong> " . json_last_error_msg();
    echo "<br><strong>Response:</strong> " . htmlspecialchars($response);
    echo "</div>";
    exit;
}

// Verifica se ci sono errori nella risposta API
if (isset($data['error'])) {
    echo "<div class='alert alert-danger'>";
    echo "<strong>API Error:</strong><br>";
    echo "<strong>Message:</strong> " . htmlspecialchars($data['error']['message']) . "<br>";
    if (isset($data['error']['validation_result'])) {
        echo "<strong>Validation Errors:</strong><br>";
        foreach ($data['error']['validation_result'] as $field => $errors) {
            echo "- <strong>$field:</strong> " . implode(', ', $errors) . "<br>";
        }
    }
    
    // Mostra i totali calcolati dall'API per debug
    if (isset($data['extra']['totals'])) {
        $totals = $data['extra']['totals'];
        echo "<br><strong>Totali calcolati dall'API:</strong><br>";
        echo "- <strong>Amount Due:</strong> €" . number_format($totals['amount_due'], 2, ',', '.') . "<br>";
        echo "- <strong>Payments Sum:</strong> €" . number_format($totals['payments_sum'], 2, ',', '.') . "<br>";
        echo "- <strong>Differenza:</strong> €" . number_format($totals['payments_sum'] - $totals['amount_due'], 2, ',', '.') . "<br>";
        echo "- <strong>Amount Net:</strong> €" . number_format($totals['amount_net'], 2, ',', '.') . "<br>";
        echo "- <strong>Amount VAT:</strong> €" . number_format($totals['amount_vat'], 2, ',', '.') . "<br>";
        echo "- <strong>Amount Gross:</strong> €" . number_format($totals['amount_gross'], 2, ',', '.') . "<br>";
        
        echo "<br><strong>Confronto con i nostri calcoli:</strong><br>";
        echo "- <strong>Nostro Netto:</strong> €" . number_format($prezzo_netto, 2, ',', '.') . " vs API: €" . number_format($totals['amount_net'], 2, ',', '.') . "<br>";
        echo "- <strong>Nostra IVA:</strong> €" . number_format($totTasse, 2, ',', '.') . " vs API: €" . number_format($totals['amount_vat'], 2, ',', '.') . "<br>";
        echo "- <strong>Nostro Lordo:</strong> €" . number_format($prezzo_lordo, 2, ',', '.') . " vs API: €" . number_format($totals['amount_gross'], 2, ',', '.') . "<br>";
        
        echo "<br><strong>Analisi Ritenute d'Acconto:</strong><br>";
        if (isset($totals['amount_withholding_tax']) && $totals['amount_withholding_tax'] > 0) {
            echo "- <strong>Ritenuta d'Acconto:</strong> €" . number_format($totals['amount_withholding_tax'], 2, ',', '.') . "<br>";
        }
        if (isset($totals['amount_other_withholding_tax']) && $totals['amount_other_withholding_tax'] > 0) {
            echo "- <strong>Altra Ritenuta:</strong> €" . number_format($totals['amount_other_withholding_tax'], 2, ',', '.') . "<br>";
        }
        
        $total_withholding = (isset($totals['amount_withholding_tax']) ? $totals['amount_withholding_tax'] : 0) + 
                            (isset($totals['amount_other_withholding_tax']) ? $totals['amount_other_withholding_tax'] : 0);
        if ($total_withholding > 0) {
            echo "- <strong>Totale Ritenute:</strong> €" . number_format($total_withholding, 2, ',', '.') . "<br>";
            echo "- <strong>Calcolo Amount Due:</strong> €" . number_format($totals['amount_gross'], 2, ',', '.') . " - €" . number_format($total_withholding, 2, ',', '.') . " = €" . number_format($totals['amount_due'], 2, ',', '.') . "<br>";
        }
        
        // Calcola la differenza percentuale dell'IVA
        $ivaPercentualeCalcolata = ($totals['amount_vat'] / $totals['amount_net']) * 100;
        echo "- <strong>IVA % calcolata dall'API:</strong> " . number_format($ivaPercentualeCalcolata, 2) . "% (dovrebbe essere 22%)<br>";
        
        // Verifica se l'IVA è corretta
        if (abs($ivaPercentualeCalcolata - 22) > 0.1) {
            echo "- <strong>⚠️ PROBLEMA:</strong> L'API sta usando " . number_format($ivaPercentualeCalcolata, 2) . "% invece del 22%!<br>";
            echo "- <strong>Possibile causa:</strong> ID IVA errato o configurazione IVA nel sistema Fatture in Cloud<br>";
            echo "- <strong>ID utilizzato:</strong> $vat_id_used<br>";
            echo "- <strong>Calcolo errato:</strong> " . number_format($totals['amount_net'], 2, '.', '') . " + " . number_format($ivaPercentualeCalcolata, 2) . "% = " . number_format($totals['amount_gross'], 2, '.', '') . "<br>";
            echo "- <strong>Calcolo corretto:</strong> " . number_format($totals['amount_net'], 2, '.', '') . " + 22% = " . number_format($totals['amount_net'] * 1.22, 2, '.', '') . "<br>";
        } else {
            echo "- <strong>✅ IVA corretta:</strong> L'API sta usando il 22%<br>";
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
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/fattura?fatt=<?php echo $fattIdPost;?>";
                        }, 2500);
                    </script>
                </div>

            </div> 
        </div>
    </div>
</div>
<?php } ?>

<?php

?>

<?php get_footer('vuoto');?>