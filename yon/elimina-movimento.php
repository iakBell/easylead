<?php
/*Template name: elimina movimento*/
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Elimina movimento</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
                <?php 
                // Verifica nonce per sicurezza
                if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'elimina_movimento_action')) {
                    echo "<p class='text-center text-danger mb-5 h4'>Errore di sicurezza. Operazione non autorizzata.</p>";
                } else {
                    // Raccolgo l'ID del movimento da eliminare
                    $eliminaMovId = isset($_POST['eliminaMovId']) ? intval($_POST['eliminaMovId']) : 0;
                    
                    // Verifica che l'ID sia valido e che il post esista
                    if (!$eliminaMovId || get_post_type($eliminaMovId) != 'movimenti') {
                        echo "<p class='text-center text-danger mb-5 h4'>Errore: movimento non trovato o ID non valido.</p>";
                    } else {
                        // Metto il post in draft (eliminazione soft)
                        $post_arr = array(
                            'ID' => $eliminaMovId,
                            'post_status' => 'draft',
                            'post_type' => 'movimenti',
                        );
                        
                        $post_id = wp_update_post($post_arr);
                        
                        if (!is_wp_error($post_id)) {
                            echo "<p class='text-center mb-5 h4'>Il movimento è stato eliminato con successo!</p>";
                        } else {
                            echo "<p class='text-center text-danger mb-5 h4'>Errore durante l'eliminazione del movimento:<br>";
                            echo $post_id->get_error_message();
                            echo "</p>";
                        }
                    }
                }
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/elenco-movimenti";
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php }

get_footer('vuoto');?>