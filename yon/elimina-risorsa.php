<?php
/*Template name: elimina risorsa*/
?>
<?php get_header('vuoto');?>

<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Elimina risorsa</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                <?php 
                // Verifica nonce per sicurezza CSRF
                if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'elimina_risorsa_action')) {
                    wp_die('Operazione non autorizzata. Token di sicurezza mancante o non valido.');
                }

                // Sanitizza e valida l'input
                $eliminaRisorsaID = isset($_POST['eliminaRisorsaID']) ? intval($_POST['eliminaRisorsaID']) : 0;

                // Verifica che l'ID sia valido e che il post esista
                if ($eliminaRisorsaID <= 0 || !get_post($eliminaRisorsaID)) {
                    echo "<p class='text-center text-danger mb-5 h4'>ID risorsa non valido o risorsa non trovata!</p>";
                } else {
                    echo "<p class='text-center'>Sposto risorsa in bozza...</p>";
                    
                    $post_arr = array(
                        'ID' => $eliminaRisorsaID,
                        'post_status' => 'draft',
                        'post_type' => 'risorse',
                    );

                    $post_id = wp_update_post($post_arr);
                    
                    if (!is_wp_error($post_id)) {
                        echo "<p class='text-center mb-5 h4'>La risorsa <span class='text-black font-600'>" . esc_html($eliminaRisorsaID) . "</span> è stata spostata in bozza!</p>";
                    } else {
                        echo "<p class='text-center text-danger mb-5 h4'>Errore durante l'operazione:<br>";
                        echo esc_html($post_id->get_error_message());
                        echo "</p>";
                    }
                }
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/elenco-risorse";
                        }, 3500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>