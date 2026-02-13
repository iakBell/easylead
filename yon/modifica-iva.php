<?php
/*Template name: modifica iva*/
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica IVA</strong></h1>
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica IVA</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
<?php 
// Verifica del nonce per sicurezza CSRF
if (!isset($_POST['modifica_iva_nonce']) || !wp_verify_nonce($_POST['modifica_iva_nonce'], 'modifica_iva_action')) {
    wp_die('Operazione non autorizzata. La sicurezza della richiesta non è stata verificata.');
}

$ivaId = isset($_POST['ivaId']) ? intval($_POST['ivaId']) : 0;
$modIvaTit = isset($_POST['modIvaTit']) ? sanitize_text_field($_POST['modIvaTit']) : '';
$modIvaDescr = isset($_POST['modIvaDescr']) ? sanitize_text_field($_POST['modIvaDescr']) : '';
$modIvaPerc = isset($_POST['modIvaPerc']) ? floatval($_POST['modIvaPerc']) : 0;

$post_arr = array(
    'ID'   => $ivaId,
    'post_title'   => $modIvaTit,
    'post_status'  => 'publish',
    'post_type' => 'iva',
    'post_author'  => $my_user_id,
    'meta_input'   => array(
        'ivaDescr' => $modIvaDescr,
        'ivaPerc' => $modIvaPerc,
    )
);

if ($modIvaTit && $modIvaTit !="" ) {
    $post_id = wp_update_post( $post_arr );
    echo "<p class='text-center mb-5 h4'>L'IVA <span class='text-black font-600'>$modIvaTit</span> è stata modificata</p>";
} else {
    echo "<p class='text-center text-danger mb-5 h4'>IVA non modificata</p>";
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
                            location.href = "<?php echo home_url(); ?>/elenco-iva";
                        }, 2000);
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