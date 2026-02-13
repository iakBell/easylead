<?php
/*Template name: elimina preventivo*/
?>
<?php get_header('vuoto');?>

<div class="wrap ms-5 ps-5">
<?php 
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    // echo "<div class='ms-5'>Salve $my_user</div>";

    $method = 'POST';
    
    // Verifica nonce per sicurezza CSRF
    if ( !isset($_POST['elimina_preventivo_nonce']) || !wp_verify_nonce($_POST['elimina_preventivo_nonce'], 'elimina_preventivo_action') ) {
        wp_die('Errore di sicurezza. Token non valido.');
    }
    
    // Validazione e sanitizzazione dei dati POST
    if ( !isset($_POST['prevDaEliminare']) || empty($_POST['prevDaEliminare']) || !is_numeric($_POST['prevDaEliminare']) ) {
        wp_die('ID preventivo non valido o mancante.');
    }
    
    if ( !isset($_POST['prevDaEliminareTit']) || empty($_POST['prevDaEliminareTit']) ) {
        wp_die('Titolo preventivo mancante.');
    }
    
    $prevID = intval($_POST['prevDaEliminare']);
    $prevTit = sanitize_text_field($_POST['prevDaEliminareTit']);


?>

<div class="container">
    <div class="row">
        <div class="col-12 border-bottom mb-3">
            <h1 class="py-3 text-center mb-0 pt-4"><strong>Elimino preventivo <?php echo esc_html($prevTit);?></strong></h1>
        </div> 
        <div class="col-12 my-5">
            <?php 

                $post = get_post( $prevID );
                if ( ! $post ) {
                    $error = 'Preventivo non trovato.';
                } elseif ( $post->post_type !== 'preventivi' ) {
                    $error = 'Tipo di contenuto non valido.';
                } elseif ( $ruolo != "amministrazione" && $ruolo != "administrator" && $ruolo != "gestore" ) {
                    $error = 'Permessi insufficienti per eliminare questo preventivo.';
                } else {
                    $result = wp_update_post( array(
                        'ID' => $prevID,
                        'post_status' => 'draft'
                    ) );

                    if ( is_wp_error( $result ) ) {
                        $error = $result->get_error_message();
                    } elseif ( ! $result ) {
                        $error = 'Eliminazione non riuscita.';
                    } else {
                        $success = true;
                    }
                }

            if ( $success ) {
                echo "<p class='text-center mb-5 h4'>Il preventivo " . esc_html($prevTit) . " è stato eliminato</p>";
            } else {
                echo "<p class='text-center text-danger mb-5 h4'>Il preventivo " . esc_html($prevTit) . " NON è stato eliminato</p>";
                if ( $error ) {
                    echo "<p class='text-center text-danger mb-5 h4'>" . esc_html($error) . "</p>";
                }
            }
            ?> 
            <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/elenco-preventivi";
                        }, 2000);
                    </script>
                
                </div>
        </div> 
    </div>
</div>

<?php } ?>

<?php get_footer('vuoto');?>