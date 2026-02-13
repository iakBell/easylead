<?php
/*Template name: crea nota di credito*/
?>
<?php get_header('vuoto');?>

<div class="wrap ms-5 ps-5" style="margin-left:4.5rem;">
<?php 
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    // echo "<div class='ms-5'>Salve $my_user</div>";

    $fattIdPost = $_POST["notaCreditoIdPost"];
    // echo "--------------------------------------------------------------------- $fattIdPost";
    $fattTitolo = $_POST["notaCreditoTitolo"];
    // echo "--------------------------------------------------------------------- $fattTitolo";
    // INIZIO RECUPERO DATI
    // DATI CLIENTE
    $nome = $_POST["NCnome"];
    $p_iva = $_POST["NCp_iva"];
    $cf = $_POST["NCcf"];
    $indirizzo = $_POST["NCindirizzo"];
    $cap = $_POST["NCcap"];
    $comune = $_POST["NCcomune"];
    $provincia = $_POST["NCprovincia"];
    $nazione = $_POST["NCnazione"];
    // $data_fattura = $_POST["data_fattura"];
    $data_fattura = date_create("Now");
    $data_fattura= $data_fattura->format("Y-m-d");
    $oggetto = $_POST["NCoggetto"];
    $oggetto_visibile = $_POST["NCoggetto_visibile"];
    $nome_item = $_POST["NCnome_item"];
    $descrizione_item = $_POST["NCdescrizione_item"];
    $prezzo_netto = $_POST["NCprezzo_netto"];
    $prezzo_lordo = $_POST["NCprezzo_lordo"];
    $codiceDestinatario = $_POST["NCcodice_destinatario"];
    $fatturaDataEmissFic= $_POST["NCdata_emiss_fic"];
    $fatturaNumberFic= $_POST["NCfatturaNumberFic"];
    $mp_code =  $_POST["NCmp_code"];

    $emittenteID = $_POST["emittenteID"];

    // CARICO I DATI DELL'EMITTENTE PER OTTENERE TOKEN E ID DI FiC
    $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti','page_id' => $emittenteID ) );
    if ( $the_queryEmitt->have_posts() ) {
        while ( $the_queryEmitt->have_posts() ) {
            $the_queryEmitt->the_post();
            $emittFicEmail = get_post_meta($post->ID, 'emittFicEmail', true);
            $emittFidToken = get_post_meta($post->ID, 'emittFidToken', true);
            $emittFidID = get_post_meta($post->ID, 'emittFidID', true);
            echo "$emittFidToken<br>$emittFicEmail<br>$emittFidID";
        // echo "--------------------------------------------------------- $emittFicEmail";
        }
    }
    // FINE RECUPERO DATI
    $urlInvio = "https://api-v2.fattureincloud.it/c/$emittFidID/issued_documents";
    $autorizzazione = "Authorization: Bearer $emittFidToken";
    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => $urlInvio,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS =>'{
        "data": {
            "entity": {
                "name": "'.$nome.'",
                "vat_number": "'.$p_iva.'",
                "tax_code": "'.$cf.'",
                "address_street": "'.$indirizzo.'",
                "address_postal_code": "'.$cap.'",
                "address_city": "'.$comune.'",
                "address_province": "'.$provincia.'",
                "country": "'.$nazione.'"
            },
            "type": "credit_note",
            "subject": "'.$oggetto.'",
            "visible_subject": "'.$oggetto_visibile.'",
            "currency": {
                "id": "EUR",
                "symbol": "€",
                "exchange_rate": "1.00000"
            },
            "language": {
                "code": "it",
                "name": "Italiano"
            },
            "e_invoice": true,
            "ei_data": {
                "od_number": "'.$fatturaNumberFic.'",
                "od_date": "'.$fatturaDataEmissFic.'",
                "payment_method": "'.$mp_code.'"
            },
            "items_list": [
                {
                    "name": "'.$nome_item.'",
                    "description": "'.$descrizione_item.'",
                    "qty": 1,
                    "net_price": '.$prezzo_netto.',
                    "gross_price": '.$prezzo_lordo.'
                }
            ],
            "payments_list": [
                {
                    "due_date": "'.$data_fattura.'",
                    "amount": '.$prezzo_lordo.'
                }
            ]
        }
    }',
    CURLOPT_HTTPHEADER => array(
        $autorizzazione,
        'Content-Type: application/json',
        'Content-Type: application/json'
    ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
echo "<div class='d-noneNO'>$response</div>";
$data = json_decode($response, true);
$elencoData = $data['data'];
// Output dei dati con operatori PHP
$NotacreditoIDFic = $elencoData['id'];
// $payList = $elencoData['payments_list'];
// $payment = $payList[0];
// $paymentID = $payment['id'];
// $paymentDuedate = $payment['due_date'];
// echo "--------------------data : payments_list : id= $paymentID<br>";
// echo "--------------------data : payments_list : due_date= $paymentDuedate<br>";
// foreach ($payment as $py) {
//     echo "$py<br>";
// }
echo "<br><br>------------------------------------Post ID: " . $NotacreditoIDFic . "<br>";

// AGGIORNO LA FATTURA CON IL NUMERO DI ID RILASCIATO DA FATTURE IN CLOUD
$post_arr = array(
        'ID'   => $fattIdPost,
        'post_status'  => 'publish',
        'post_type' => 'fatture',
        'post_author'  => $my_user_id,
        'meta_input'   => array(
            'notacreditoIDFic' => $NotacreditoIDFic,
            'fatturaStato' => 'Nota di credito',
        )
    );

    if ($NotacreditoIDFic && $NotacreditoIDFic !="" ) {
        $post_id = wp_update_post( $post_arr );
        echo "<p class='text-center mb-5 h4'>Nota di credito $oggetto è stata registrata</p>";
    } else {
        echo "<p class='text-center text-danger mb-5 h4'>NOTA DI CREDITO NON REGISTRATA</p>";
    }
    if (!is_wp_error($post_id)) {
    } else {
        echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
        echo $post_id->get_error_message();
        echo "</p>";
    }    
?>


    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Registrazione nota di credito su Fatture in cloud</strong></h1>
            </div> 
            <div class="col-12 my-5">

            <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/fattura?fatt=<?php echo $fattIdPost;?>";
                        }, 3000);
                    </script>
                </div>
                <p class="text-center">
                    
                </p>
            </div> 
        </div>
    </div>
</div>
<?php } ?>

<?php

?>

<?php get_footer('vuoto');?>