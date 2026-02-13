<?php
/*Template name: invia fattura proforma*/
?>
<?php get_header('vuoto');?>

<div class="wrap ms-5 ps-5">
<?php 
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    // echo "<div class='ms-5'>Salve $my_user</div>";

    $emittenteID = $_POST["emittenteID"];//OK
    $IDfattura = $_POST["idFattFic"];//OK
    $idFattPost = $_POST["idFattPost"];//OK
    $fatturaTitolo = $_POST["fatturaTitolo"];//OK
    $recipientEmail = $_POST["recipientEmail"];
    $subject = $_POST["subject"];
    $body = $_POST["body"];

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

    $urlInvio = "https://api-v2.fattureincloud.it/c/$emittFidID/issued_documents/$IDfattura/email";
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
        "sender_email": "'.$emittFicEmail.'",
        "recipient_email": "'.$recipientEmail.'",
        "subject": "'.$subject.'",
        "body": "'.$body.'",
        "include": {
        "document": true,
        "delivery_note": false,
        "attachment": false,
        "accompanying_invoice": false
        },
        "attach_pdf": true,
        "send_copy": false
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
    echo "<div class='d-none'>$response</div>";

    $data = json_decode($response, true);
    $elencoData = $data['data'];
    $fatturaInvioEsito = $elencoData['scheduled'];
    echo "Esito: $fatturaInvioEsito<br>";
    if ($fatturaInvioEsito == 1) {
        $oggiObj = date_create("Today");
        $oggi = date_format($oggiObj,"Y-m-d");
        // ricihamo la fattura
        $the_queryFattura = new WP_Query( array( 'post_type' => 'fatture','page_id' => $idFattPost ) );
        if ( $the_queryFattura->have_posts() ) {
            while ( $the_queryFattura->have_posts() ) {
                $the_queryFattura->the_post();
                $fatturaProforma = get_post_meta($post->ID, 'fatturaProforma', true);
            }
        }
        if ($fatturaProforma && $fatturaProforma!="") {
            $fatturaProforma =  $fatturaProforma.",".$oggi;
        } else {
            $fatturaProforma = $oggi;
        }
    }
    

// AGGIORNO LA FATTURA CON IL NUMERO DI ID RILASCIATO DA FATTURE IN CLOUD
$post_arr = array(
        'ID'   => $idFattPost,
        'post_title'   => $fatturaTitolo,
        'post_status'  => 'publish',
        'post_type' => 'fatture',
        'post_author'  => $my_user_id,
        'meta_input'   => array(
            'fatturaProforma' => $fatturaProforma
        )
    );

    if ($idFattPost && $idFattPost !="" ) {
        $post_id = wp_insert_post( $post_arr );
        echo "<p class='text-center mb-5 h4'>La fattura $fatturaTitolo è stata inviata come proforma</p>";
    } else {
        echo "<p class='text-center text-danger mb-5 h4'>FATTURA NON È STATA INVIATA</p>";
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Invio fattura proforma su Fatture in cloud</strong></h1>
            </div> 
            <div class="col-12 my-5">

            <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/fattura?fatt=<?php echo $idFattPost;?>";
                        }, 3500);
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