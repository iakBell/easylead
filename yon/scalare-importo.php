<?php
/*Template name: scalare importo*/
?>
<?php get_header('vuoto');?>
    
<?php 
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

    // Verifica CSRF nonce
    if (!isset($_POST['scalare_importo_nonce']) || !wp_verify_nonce($_POST['scalare_importo_nonce'], 'scalare_importo_action')) {
        echo "<div class='wrap'><div class='container'><div class='row'><div class='col-12 my-5'><p class='text-center text-danger mb-5 h4'>Errore di sicurezza: verifica nonce fallita.</p></div></div></div></div>";
        exit;
    }

    // Recupera i valori dal form
    $contrId = isset($_POST['contrId']) ? intval($_POST['contrId']) : 0;
    $importoDaScalareEuro = isset($_POST['importoDaScalareEuro']) ? sanitize_text_field($_POST['importoDaScalareEuro']) : '0';
    $importoDaScalareCent = isset($_POST['importoDaScalareCent']) ? sanitize_text_field($_POST['importoDaScalareCent']) : '0';

    // Verifica che il contratto esista
    if ($contrId > 0) {
        $post_contratto = get_post($contrId);
        
        if ($post_contratto && $post_contratto->post_type === 'contratti') {
            // Aggiorna i custom fields
            update_post_meta($contrId, 'importoDaScalareEuro', $importoDaScalareEuro);
            update_post_meta($contrId, 'importoDaScalareCent', $importoDaScalareCent);
            
            ?>
            <div class="wrap">
                <div class="container">
                    <div class="row">
                        <div class="col-12 border-bottom mb-3">
                            <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Aggiornamento importo da scalare</strong></h1>
                        </div> 
                        <div class="col-12 my-5">
                            <p class='text-center mb-5 h2'><i class='ph-fill ph-check-circle testo-verde font-60'></i></p>
                            <p class='text-center mb-5 h4'>Importo da scalare aggiornato con successo</p>
                            <p class='text-center mb-5'>
                                Euro: <?php echo esc_html($importoDaScalareEuro); ?>, 
                                Centesimi: <?php echo esc_html($importoDaScalareCent); ?>
                            </p>

                            <p class="text-center">
                                <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                                <p class="text-center mt-3">Reindirizzamento in corso...</p>
                                <script>
                                    setTimeout(function() {
                                        location.href = "<?php echo home_url(); ?>/contratto?contr=<?php echo $contrId; ?>";
                                    }, 2500);
                                </script>
                            </p>
                        </div> 
                    </div>
                </div>
            </div>
            <?php
        } else {
            echo "<div class='wrap'><div class='container'><div class='row'><div class='col-12 my-5'><p class='text-center text-danger mb-5 h4'>Errore: Contratto non trovato.</p></div></div></div></div>";
        }
    } else {
        echo "<div class='wrap'><div class='container'><div class='row'><div class='col-12 my-5'><p class='text-center text-danger mb-5 h4'>Errore: ID contratto non valido.</p></div></div></div></div>";
    }
} else {
    echo "<div class='wrap'><div class='container'><div class='row'><div class='col-12 my-5'><p class='text-center text-danger mb-5 h4'>Errore: Accesso non autorizzato.</p></div></div></div></div>";
}
?>
<?php get_footer('vuoto');?>

