<?php
/*Template name: nuova tipologia*/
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Registra nuova tipologia</strong></h1>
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Registra nuova tipologia</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
                <?php 
// Verifica del nonce per sicurezza CSRF
if (!isset($_POST['nuova_tipologia_nonce']) || !wp_verify_nonce($_POST['nuova_tipologia_nonce'], 'nuova_tipologia_action')) {
    wp_die('Operazione non autorizzata. La sicurezza della richiesta non è stata verificata.');
}

                $nuovaTipologiaTit = isset($_POST['nuovaTipologiaTit']) ? $_POST['nuovaTipologiaTit'] : '';
                $nuovaTipologiaVisibile = isset($_POST['nuovaTipologiaVisibile']) ? $_POST['nuovaTipologiaVisibile'] : '';
                $nuovaTipologiaKategoriaRif = isset($_POST['nuovaTipologiaKategoriaRif']) ? $_POST['nuovaTipologiaKategoriaRif'] : '';

                $post_arr = array(
                    'post_title'   => $nuovaTipologiaTit,
                    'post_status'  => 'publish',
                    'post_type' => 'tipologie',
                    'post_author'  => get_current_user_id(),
                    'meta_input'   => array(
                        'tipologiaVisibile' => $nuovaTipologiaVisibile,
                        'tipologiaKategoriaRif' => $nuovaTipologiaKategoriaRif,
                    )
                );

                if ($nuovaTipologiaTit && $nuovaTipologiaTit !="" ) {
                    $post_id = wp_insert_post( $post_arr );
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Ops... c'è stato un problema, <a href='".home_url()."/elenco-tipologie'>torna all'elenco tipologie</a></p>";
                }
                if (!is_wp_error($post_id)) {
                    echo "<p class='text-center mb-5'>La categoria $nuovaTipologiaTit è stata creata</a></p>";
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