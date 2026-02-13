<?php
/*Template name: nuova cartella*/
?>
    <?php get_header('vuoto');?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Crea nuova cartella</strong></h1>
            </div> 
            <div class="col-12 my-5">
                
                <?php 
                // Verifica nonce per sicurezza
                if (!wp_verify_nonce($_POST['nuova_cartella_nonce'], 'nuova_cartella_action')) {
                    wp_die('Errore di sicurezza. Operazione non autorizzata.');
                }

                // Sanitizza input
                $nuovaCartellaNome = isset($_POST['nuovaCartellaNome']) ? sanitize_text_field($_POST['nuovaCartellaNome']) : '';
                $nuovaCartellaDescr = isset($_POST['nuovaCartellaDescr']) ? sanitize_textarea_field($_POST['nuovaCartellaDescr']) : '';

                // Validazione input
                if (empty($nuovaCartellaNome) || strlen($nuovaCartellaNome) > 100) {
                    wp_die('Nome cartella non valido.');
                }

                $post_arr = array(
                    'post_title'   => $nuovaCartellaNome,
                    'post_status'  => 'publish',
                    'post_type' => 'folder',
                    'post_author'  => get_current_user_id(),
                    'post_excerpt'  => $nuovaCartellaDescr,
                );

                if ($nuovaCartellaNome && $nuovaCartellaNome !="" ) {
                    $post_id = wp_insert_post( $post_arr );
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Ops... c'è stato un problema, cartella non registrata</p>";
                }
                if (!is_wp_error($post_id)) {
                    echo "<p class='text-center mb-5'>La cartella $nuovaCartellaNome è stata creata</a></p>";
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
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>