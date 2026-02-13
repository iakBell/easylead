<?php
/*Template name: gestisci emittente*/
?>
    <?php get_header('vuoto');?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    
    // Verifica che l'utente abbia i permessi necessari
    if ($ruolo != "gestore" && $ruolo != "amministrazione" && $ruolo != "administrator") {
        ?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Aggiornamento emittente</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center text-danger h4">Accesso negato. Non hai i permessi necessari per accedere a questa pagina.</p>
            </div>
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>
<?php
        exit;
    }
    ?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Aggiornamento emittente</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
<?php 
// Verifica del nonce per sicurezza CSRF
if (!isset($_POST['gestisci_emittente_nonce']) || !wp_verify_nonce($_POST['gestisci_emittente_nonce'], 'gestisci_emittente_action')) {
    wp_die('Operazione non autorizzata. La sicurezza della richiesta non è stata verificata.');
}

$emittId = isset($_POST['emittId']) ? $_POST['emittId'] : '';
$emittNome = isset($_POST['emittNome']) ? $_POST['emittNome'] : '';
$emittIndirizzo = isset($_POST['emittIndirizzo']) ? $_POST['emittIndirizzo'] : '';
$emittCap = isset($_POST['emittCap']) ? $_POST['emittCap'] : '';
$emittCitta = isset($_POST['emittCitta']) ? $_POST['emittCitta'] : '';
$emittProv = isset($_POST['emittProv']) ? $_POST['emittProv'] : '';
$emittPiva = isset($_POST['emittPiva']) ? $_POST['emittPiva'] : '';
$emittCF = isset($_POST['emittCF']) ? $_POST['emittCF'] : '';
$emittPEC = isset($_POST['emittPEC']) ? $_POST['emittPEC'] : '';
$emittREA = isset($_POST['emittREA']) ? $_POST['emittREA'] : '';
$emittCodDest = isset($_POST['emittCodDest']) ? $_POST['emittCodDest'] : '';
$emittPrevAnni = isset($_POST['emittPrevAnni']) ? $_POST['emittPrevAnni'] : '';
$emittPrevNumeri = isset($_POST['emittPrevNumeri']) ? $_POST['emittPrevNumeri'] : '';
$emittContrAnni = isset($_POST['emittContrAnni']) ? $_POST['emittContrAnni'] : '';
$emittContrNumeri = isset($_POST['emittContrNumeri']) ? $_POST['emittContrNumeri'] : '';
$emittFidToken = isset($_POST['emittFidToken']) ? $_POST['emittFidToken'] : '';
$emittFidID = isset($_POST['emittFidID']) ? $_POST['emittFidID'] : '';
$emittFicEmail = isset($_POST['emittFicEmail']) ? $_POST['emittFicEmail'] : '';
$emittElencoUtenti = isset($_POST['emittElencoUtenti']) ? $_POST['emittElencoUtenti'] : '';
$emittCostoRIDEuro = isset($_POST['emittCostoRIDEuro']) ? $_POST['emittCostoRIDEuro'] : '';
$emittCostoRIDCent = isset($_POST['emittCostoRIDCent']) ? $_POST['emittCostoRIDCent'] : '';
$redirect_after_save = isset($_POST['redirect_after_save']) && $_POST['redirect_after_save'] !== '' ? esc_url( $_POST['redirect_after_save'] ) : '';

// echo "$gestione<br>";
// echo "$emittId<br>";
// echo "$emittNome<br>";
// echo "$emittIndirizzo<br>";
// echo "$emittCap<br>";
// echo "$emittCitta<br>";
// echo "$emittProv<br>";
// echo "$emittPiva<br>";
// echo "$emittCF<br>";
// echo "$emittPrevAnni<br>";
// echo "$emittPrevNumeri<br>";
// echo "$emittContrAnni<br>";
// echo "$emittContrNumeri<br>";
// echo "$emittElencoUtenti<br>";

echo "<p>Modifico emittente...</p>";
$post_arr = array(
    'ID'   => $emittId,
    'post_title'   => $emittNome,
    'post_status'  => 'publish',
    'post_type' => 'emittenti',
    'meta_input'   => array(
        'emittNome' => $emittNome,
        'emittIndirizzo' => $emittIndirizzo,
        'emittCap' => $emittCap,
        'emittCitta' => $emittCitta,
        'emittProv' => $emittProv,
        'emittPiva' => $emittPiva,
        'emittCF' => $emittCF,
        'emittPEC' => $emittPEC,
        'emittREA' => $emittREA,
        'emittCodDest' => $emittCodDest,
        'emittPrevAnni' => $emittPrevAnni,
        'emittPrevNumeri' => $emittPrevNumeri,
        'emittContrAnni' => $emittContrAnni,
        'emittContrNumeri' => $emittContrNumeri,
        'emittFidToken' => $emittFidToken,
        'emittFidID' => $emittFidID,
        'emittFicEmail' => $emittFicEmail,
        'emittElencoUtenti' => $emittElencoUtenti,
        'emittCostoRIDEuro' => $emittCostoRIDEuro,
        'emittCostoRIDCent' => $emittCostoRIDCent,
    )
);
?>

<?php

if ($emittNome && $emittNome !="" && $emittId && $emittId!="" ) {
    $post_id = wp_insert_post( $post_arr );
    echo "<p class='text-center mb-5 h4'>L'emittente <span class='text-black font-600'>$emittNome</span> è stata aggiornata!</p>";
} else {
    echo "<p class='text-center text-danger mb-5 h4'>EMITTENTE NON AGGIORNATA</p>";
}
if (!is_wp_error($post_id)) {
} else {
    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
    echo $post_id->get_error_message();
    echo "</p>";
}
?>

                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo esc_js( $redirect_after_save ? $redirect_after_save : home_url( '/elenco-emittenti' ) ); ?>";
                        }, 3500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php } else { 
    get_template_part('pagina-riservata');
}?>
<?php get_footer('vuoto');?>