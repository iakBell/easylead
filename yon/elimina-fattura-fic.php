<?php
/*Template name: elimina fattura da FiC*/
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

    $contrattoOrig = $_POST["contrattoOrig"];
    $fattIdPost = $_POST["fatturaID"];
    $fattTitolo =$_POST["fatturaTitolo"];
    $IDfattura = $_POST["IDfattura"];
    $emittenteID = $_POST["emittenteID"];

    // CARICO I DATI DELL'EMITTENTE PER OTTENERE TOKEN E ID DI FiC
    $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti','page_id' => $emittenteID ) );
    if ( $the_queryEmitt->have_posts() ) {
        while ( $the_queryEmitt->have_posts() ) {
            $the_queryEmitt->the_post();
            $emittFicEmail = get_post_meta($post->ID, 'emittFicEmail', true);
            $emittFidToken = get_post_meta($post->ID, 'emittFidToken', true);
            $emittFidID = get_post_meta($post->ID, 'emittFidID', true);
            // echo "$emittFidToken<br>$emittFicEmail<br>$emittFidID";
        // echo "--------------------------------------------------------- $emittFicEmail";
        }
    }

    $urlInvio = "https://api-v2.fattureincloud.it/c/$emittFidID/issued_documents/$IDfattura";
    $autorizzazione = "Authorization: Bearer $emittFidToken";
    
    // echo "------------------------------------------------------------ url invio: $urlInvio<br>";
    // INIZIO CODICE DI FiC
    $curl = curl_init();

    curl_setopt_array($curl, array(
    CURLOPT_URL => $urlInvio,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'DELETE',
    CURLOPT_HTTPHEADER => array(
        $autorizzazione
    ),
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    echo "------------------------------------------------------------------: $response";

// AGGIORNO LA FATTURA CON IL NUMERO DI ID RILASCIATO DA FATTURE IN CLOUD
$post_arr = array(
        'ID'   => $fattIdPost,
        'post_title'   => $fattTitolo,
        'post_status'  => 'publish',
        'post_type' => 'fatture',
        'post_author'  => $my_user_id,
        'meta_input'   => array(
            'fatturaIDFic' => '',
            'fatturaDataFic' => '',
            'fatturaStato' => 'Emittibile',
            'fatturaDataEmissFic' => "",
            'fatturaNumberFic' => "",
            'fatturaPayId' => "",
            'fatturaDuedate' => "",
        )
    );

    if ($fattIdPost && $fattIdPost !="" ) {
        $post_id = wp_insert_post( $post_arr );
        echo "<p class='text-center mb-5 h4'>Fattura $fattTitolo è stata aggiornata</p>";
    } else {
        echo "<p class='text-center text-danger mb-5 h4'>FATTURA NON È STATA AGGIORNATA</p>";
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Eliminazione fattura su Fatture in cloud</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center">
                    <a href="<?php echo home_url(); ?>/contratto?contr=<?php echo $contrattoOrig;?>" class="btn btn-rosso">Torna al contratto</a>
                </p>
            </div> 
        </div>
    </div>
</div>
<?php } ?>

<?php

?>

<?php get_footer('vuoto');?>