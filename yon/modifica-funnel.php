<?php
/*Template name: modifica funnel*/
?>
<?php get_header('vuoto');?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0]; ?>

<div class="wrap">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica funnel</strong></h1>
            </div> 
            <div class="col-12 mb-5">
                <p class="text-center"><strong>Esito:</strong></p>
                
                    <?php 

                    $funnelID = $_POST['funnelID'];
                    $funnelVisibile = $_POST['funnelVisibile'];
                    $funnelNome = $_POST['funnelNome'];

                    $post_arr = array(
                        'ID'   => $funnelID,
                        'post_title'  => $funnelNome,
                        'post_status'  => 'publish',
                        'post_type' => 'funnel',
                        'meta_input' => array(
                            'funnelVisibile' => $funnelVisibile,
                            )
                        );?>

                    <?php
                    $post_upd = wp_insert_post( $post_arr );

                    if (!is_wp_error($post_upd)) {
                        echo "<p class='text-center'>Salve $my_user,<br>hai modificato il funnel $funnelNome ($funnelID) con successo</p>";
                    } else {
                        echo "<p class='text-center'>ERRORE! NON è stato possibile modificare il funnel $funnelNome ($funnelID). Descrizione dell'errore:<br>";
                        echo $post_upd->get_error_message();
                        echo "</p>";
                    }
                    ?>
                    <div class="d-flex justify-content-center align-items-center flex-column">
                        <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                        <p class="text-center mt-3">Aggiornamento in corso...</p>
                        <script>
                            setTimeout(function() {
                                location.href = "<?php echo home_url(); ?>/elenco-funnel";
                            }, 3500);
                        </script>
                    </div>
                
            </div> 
        </div>
    </div>
</div>

<?php } ?>

<?php get_footer('vuoto');?>