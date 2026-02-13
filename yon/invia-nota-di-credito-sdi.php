<?php
/*Template name: invia nota credito sdi*/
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

    $contrattoOrig = $_POST["NCcontrattoOrig"];
    $IDnotacredito = $_POST["NCIDnotacredito"];
    $fattIdPost = $_POST["NCfatturaID"];
    $fattTitolo =$_POST["NCfatturaTitolo"];
    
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
    $urlInvio = "https://api-v2.fattureincloud.it/c/$emittFidID/issued_documents/$IDnotacredito/e_invoice/send";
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
    },
    "options": {
        "dry_run": true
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
    echo "<div class='d-nonmme'>$response</div>";
    $data = json_decode($response, true);
    $elencoData = $data['data'];
    // Output dei dati con operatori PHP
    $notacreditoEsito = $elencoData['name'];
    $notacreditoEsitoData = $elencoData['date'];
    echo "Esito: $notacreditoEsito<br>";
    echo "Esito data: $notacreditoEsitoData";

// AGGIORNO LA FATTURA CON IL NUMERO DI ID RILASCIATO DA FATTURE IN CLOUD
$post_arr = array(
        'ID'   => $fattIdPost,
        'post_status'  => 'publish',
        'post_type' => 'fatture',
        'post_author'  => $my_user_id,
        'meta_input'   => array(
            'notacreditoEsitoFic' => $notacreditoEsito,
            'notacreditoEsitoDataFic' => $notacreditoEsitoData,
            'fatturaStato' => 'Nota di credito',
        )
    );

    if ($fattIdPost && $fattIdPost !="" ) {
        $post_id = wp_update_post( $post_arr );
        echo "<p class='text-center mb-5 h4'>Nota di credito inviata</p>";
    } else {
        echo "<p class='text-center text-danger mb-5 h4'>NOTA DI CREDITO NON INVIATA</p>";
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Invio nota di credito allo SDI</strong></h1>
            </div> 
            <div class="col-12 my-5">

            <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/fattura?fatt=<?php echo $fattIdPost;?>";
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