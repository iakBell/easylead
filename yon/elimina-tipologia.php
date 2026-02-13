<?php
/*Template name: elimina tipologia*/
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Elimina tipologia</strong></h1>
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
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Elimina tipologia</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                <?php 
// Verifica del nonce per sicurezza CSRF
if (!isset($_POST['elimina_tipologia_nonce']) || !wp_verify_nonce($_POST['elimina_tipologia_nonce'], 'elimina_tipologia_action')) {
    wp_die('Operazione non autorizzata. La sicurezza della richiesta non è stata verificata.');
}

                $eliminaTipologiaId = isset($_POST['eliminaTipologiaId']) ? $_POST['eliminaTipologiaId'] : '';
                $eliminaTipologiaTitV = isset($_POST['eliminaTipologiaTitV']) ? $_POST['eliminaTipologiaTitV'] : '';

                echo "<p class='text-center'>Elimino categoria...</p>";
                $post_arr = array(
                    'ID' => $eliminaTipologiaId,
                    'post_status'  => 'draft',
                    'post_type' => 'tipologie',
                );

                ?>

                <?php

                if ($eliminaTipologiaId && $eliminaTipologiaId !="") {
                    $post_id = wp_update_post( $post_arr );
                    echo "<p class='text-center mb-5 h4'>La tipologia <span class='text-black font-600'>$eliminaTipologiaTitV</span> è stata eliminata!</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>TIPOLOGIA NON ELIMINATA</p>";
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
                            location.href = "<?php echo home_url(); ?>/elenco-tipologie";
                        }, 4000);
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