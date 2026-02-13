<?php
/*Template name: nuova emittente*/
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Registra nuova emittente</strong></h1>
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Registra nuova emittente</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
<?php 
// Verifica del nonce per sicurezza CSRF
if (!isset($_POST['nuova_emittente_nonce']) || !wp_verify_nonce($_POST['nuova_emittente_nonce'], 'nuova_emittente_action')) {
    wp_die('Operazione non autorizzata. La sicurezza della richiesta non è stata verificata.');
}

$emittId = isset($_POST['emittNuovaId']) ? $_POST['emittNuovaId'] : '';
$emittNome = isset($_POST['emittNuovaNome']) ? $_POST['emittNuovaNome'] : '';
$emittIndirizzo = isset($_POST['emittNuovaIndirizzo']) ? $_POST['emittNuovaIndirizzo'] : '';
$emittCap = isset($_POST['emittNuovaCap']) ? $_POST['emittNuovaCap'] : '';
$emittCitta = isset($_POST['emittNuovaCitta']) ? $_POST['emittNuovaCitta'] : '';
$emittProv = isset($_POST['emittNuovaProv']) ? $_POST['emittNuovaProv'] : '';
$emittPiva = isset($_POST['emittNuovaPiva']) ? $_POST['emittNuovaPiva'] : '';
$emittCF = isset($_POST['emittNuovaCF']) ? $_POST['emittNuovaCF'] : '';
$emittCodDest = isset($_POST['emittNuovaCodDest']) ? $_POST['emittNuovaCodDest'] : '';
$emittCostoRIDEuro = isset($_POST['emittNuovaCostoRIDEuro']) ? $_POST['emittNuovaCostoRIDEuro'] : '';
$emittCostoRIDCent = isset($_POST['emittNuovaCostoRIDCent']) ? $_POST['emittNuovaCostoRIDCent'] : '';
// $emittPrevAnni = isset($_POST['emittNuovaPrevAnni']) ? $_POST['emittNuovaPrevAnni'] : '';
// $emittPrevNumeri = isset($_POST['emittNuovaPrevNumeri']) ? $_POST['emittNuovaPrevNumeri'] : '';
// $emittContrAnni = isset($_POST['emittNuovaContrAnni']) ? $_POST['emittNuovaContrAnni'] : '';
// $emittContrNumeri = isset($_POST['emittNuovaContrNumeri']) ? $_POST['emittNuovaContrNumeri'] : '';
$emittFidToken = isset($_POST['emittNuovaFidToken']) ? $_POST['emittNuovaFidToken'] : '';
$emittFidID = isset($_POST['emittNuovaFidID']) ? $_POST['emittNuovaFidID'] : '';
$emittFicEmail = isset($_POST['emittNuovaFicEmail']) ? $_POST['emittNuovaFicEmail'] : '';
$emittElencoUtenti = isset($_POST['emittNuovaElencoUtenti']) ? $_POST['emittNuovaElencoUtenti'] : '';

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


echo "<p>Creo nuova emittente...</p>";
$post_arr = array(
    'post_title'   => $emittNome,
    'post_status'  => 'publish',
    'post_type' => 'emittenti',
    'post_author'  => get_current_user_id(),
    'meta_input'   => array(
        'emittNome' => $emittNome,
        'emittIndirizzo' => $emittIndirizzo,
        'emittCap' => $emittCap,
        'emittCitta' => $emittCitta,
        'emittProv' => $emittProv,
        'emittPiva' => $emittPiva,
        'emittCF' => $emittCF,
        'emittCodDest' => $emittCodDest,
        'emittCostoRIDEuro' => $emittCostoRIDEuro,
        'emittCostoRIDCent' => $emittCostoRIDCent,
        // 'emittPrevAnni' => $emittPrevAnni,
        // 'emittPrevNumeri' => $emittPrevNumeri,
        // 'emittContrAnni' => $emittContrAnni,
        // 'emittContrNumeri' => $emittContrNumeri,
        'emittFidToken' => $emittFidToken,
        'emittFidID' => $emittFidID,
        'emittFicEmail' => $emittFicEmail,
        'emittElencoUtenti' => $emittElencoUtenti,
    )
);

?>

<?php

if ($emittNome && $emittNome !="" ) {
    $post_id = wp_insert_post( $post_arr );
    echo "<p class='text-center mb-5 h4'>L'emittente <span class='text-black font-600'>$emittNome</span> è stata registrata!</p>";
} else {
    echo "<p class='text-center text-danger mb-5 h4'>EMITTENTE NON REGISTRATA</p>";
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
                            location.href = "<?php echo home_url(); ?>/elenco-emittenti";
                        }, 2500);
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