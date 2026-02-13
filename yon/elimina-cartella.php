<?php
/*Template name: elimina cartella*/
?>
<?php get_header('vuoto');
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

?>

<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Elimina cartella</strong></h1>
            </div> 
            <div class="col-12 my-5">
                
                <?php 
                // Verifica nonce per sicurezza
                if (!isset($_POST['elimina_cartella_nonce']) || !wp_verify_nonce($_POST['elimina_cartella_nonce'], 'elimina_cartella_action')) {
                    wp_die('Errore di sicurezza. Operazione non autorizzata.');
                }

                $eliminaCartellaID = isset($_POST['eliminaCartellaID']) ? intval($_POST['eliminaCartellaID']) : 0;

                echo "<p class='text-center'>Elimino cartella...</p>";
                $post_arr = array(
                    'ID' => $eliminaCartellaID,
                    'post_status'  => 'draft',
                    'post_type' => 'folder',
                );
                ?>

                <?php
                if ($eliminaCartellaID && $eliminaCartellaID !="") {
                    $post_id = wp_update_post( $post_arr );
                    echo "<p class='text-center mb-5 h4'>La cartella è stata eliminata!</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>CARTELLA NON ELIMINATA</p>";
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
                            location.href = "<?php echo home_url(); ?>/elenco-file";
                        }, 2000);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php }

get_footer('vuoto');?>