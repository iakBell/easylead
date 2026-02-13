<?php
/*Template name: modifica listino*/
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
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica listino</strong></h1>
            </div> 
            <div class="col-12 mb-5">
                <p class="text-center text-danger h4">Accesso negato. Non hai i permessi necessari per accedere a questa pagina.</p>
            </div>
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>
<?php
        exit;
    }

$back = isset($_GET["back"]) ? $_GET["back"] : '';
$get1 = isset($_GET["get1"]) ? $_GET["get1"] : '';
$val1 = isset($_GET["val1"]) ? $_GET["val1"] : '';

$dove= "$back?$get1=$val1";
?>

<div class="wrap">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica listino</strong></h1>
            </div> 
            <div class="col-12 mb-5">
                <p class="text-center"><strong>Esito:</strong></p>
                
                <?php 
// Verifica del nonce per sicurezza CSRF
if (!isset($_POST['modifica_listino_nonce']) || !wp_verify_nonce($_POST['modifica_listino_nonce'], 'modifica_listino_action')) {
    wp_die('Operazione non autorizzata. La sicurezza della richiesta non è stata verificata.');
}

                $modListinoId = isset($_POST['modListinoId']) ? $_POST['modListinoId'] : '';
                $modListinoNome = isset($_POST['modListinoNome']) ? $_POST['modListinoNome'] : '';
                $modListinoVisibile = isset($_POST['modListinoVisibile']) ? $_POST['modListinoVisibile'] : '';
                $modlistinoFornitoreRif = isset($_POST['modlistinoFornitoreRif']) ? $_POST['modlistinoFornitoreRif'] : '';

                $post_arr = array(
                    'ID'   => $modListinoId,
                    'post_title'  => $modListinoNome,
                    'post_status'  => 'publish',
                    'post_type' => 'listini',
                    'meta_input' => array(
                        'listinoVisibile' => $modListinoVisibile,
                        'listinoFornitoreRif' => $modlistinoFornitoreRif,
                        )
                    );?>

                <?php
                $post_upd = wp_update_post( $post_arr );

                if (!is_wp_error($post_upd)) {
                    echo "<p class='text-center'>Il listino $modListinoNome è stato modificato</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Ops... c'è stato un problema</p>";
                    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                    echo $post_upd->get_error_message();
                    echo "</p>";
                }
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/<?php echo $dove;?>";
                        }, 2000);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php } else { ?>
<div class="wrap">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica listino</strong></h1>
            </div> 
            <div class="col-12 mb-5">
                <p class="text-center">Pagina riservata. Esegui l'accesso per vederla.</p>
            </div>
        </div>
    </div>
</div>
<?php }?>
<?php get_footer('vuoto');?>