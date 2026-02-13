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
    $prezzo_netto = $_POST["prezzo_netto"];
    $prezzo_lordoU = $_POST["prezzo_lordo"];
    $prezzo_lordo = str_replace(",", "", $prezzo_lordoU);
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
    $totTasse = $prezzo_lordo - $prezzo_netto;
    // echo "DATA: $data_fattura<br>";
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
                "country": "'.$nazione.'"
            },
            "amount_net": '.$prezzo_netto.',
            "amount_vat": '.$totTasse.',
            "amount_gross": '.$prezzo_lordo.',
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
                "gross_price": '.$prezzo_lordo.'
            }],
            "payments_list": [
            {
                "due_date": "'.$data_fattura.'",
                "amount": '.$prezzo_lordo.'
            },
            "options": {
                "fix_payments": true
            }
            ]
        }
    }',
    CURLOPT_HTTPHEADER => array(
        $url_autorizzazione,
        'Content-Type: application/json',
        'Content-Type: application/json'
    ),
));

$response = curl_exec($curl);


echo "'data': {<br>
                'type': 'invoice',<br>
                'entity': {<br>
                    'name': ''$nome'',<br>
                    'vat_number': ''$p_iva'',<br>
                    'tax_code': ''$cf'',<br>
                    'address_street': ''$indirizzo'',<br>
                    'address_postal_code': ''$cap'',
                    'address_city': ''$comune'',<br>
                    'address_province': ''$provincia'',<br>
                    'address_extra': '',<br>
                    'country': ''$nazione'',<br>
            },<br>
            'amount_net': '$prezzo_netto',<br>
            'amount_vat': '$totTasse',<br>
            'amount_gross': '$prezzo_lordo',<br>
            'amount_due_discount': 0,<br>
            'amount_rivalsa': 0,<br>
            'amount_cassa': 0,<br>
            'amount_withholding_tax': 0,<br>
            'amount_other_withholding_tax': 0,<br>
            'show_payment_method': true,<br>
            'date': ''$data_fattura'',<br>
            'subject': ''$oggetto'',<br>
            'visible_subject': ''$oggetto_visibile'',<br>
            'e_invoice': true,<br>
            'ei_code': ''$codiceDestinatario'',<br>
            'certified_email': ''$pec'',<br>
            'ei_data': {<br>
                'payment_method': ''$mp_code'',<br>
            },<br>
            'currency': {<br>
                'id': 'EUR',<br>
                'exchange_rate': '1.00000',<br>
                'symbol': '€',<br>
                },<br>
            'language': {<br>
                'code': 'it',<br>
                'name': 'Italiano',<br>
                },<br>
            'payment_method': {<br>
                'id': $metodo_pagamento,<br>
            },<br>
            'items_list': [{<br>
                'name': ''$nome_item'',<br>
                'description': ''$descrizione_item'',<br>
                'qty': 1,<br>
                'net_price': '$prezzo_netto',<br>
                'gross_price': '$prezzo_lordo',<br>
            }],<br>
            'payments_list': [<br>
            {<br>
                'due_date': ''$data_fattura'',<br>
                'amount': '$prezzo_lordo',<br>
            },<br>
            'options': {<br>
                'fix_payments': true,<br>
            },<br>
            ]<br>
        }<br>
    }";
curl_close($curl);
echo "<div class='d-noneNO'>$response</div>";
$data = json_decode($response, true);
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
                        // setTimeout(function() {
                        //     location.href = "/fattura?fatt=<?php //echo $fattIdPost;?>";
                        // }, 2500);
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