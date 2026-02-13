<?php
/*Template name: elimina lead*/
?>
<?php get_header('vuoto');?>

<div class="wrap ms-5 ps-5">
<?php 
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    // echo "<div class='ms-5'>Salve $my_user</div>";

    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    // $leadID = $_POST["idLeadElimina"];
    // $leadTit = $_POST["titoloLeadElimina"];
    $leadID = isset($_POST['idLeadElimina']) ? intval($_POST['idLeadElimina']) : 0;
    $leadTit = isset($_POST['titoloLeadElimina']) ? sanitize_text_field($_POST['titoloLeadElimina']) : '';
?>

<div class="container">
    <div class="row">
        <div class="col-12 border-bottom mb-3">
            <h1 class="py-3 text-center mb-0 pt-4"><strong>Elimino lead <?php echo esc_html($leadTit);?></strong></h1>
        </div> 
        <div class="col-12 my-5">
            <?php 
            $error = '';
            $success = false;

            if ( $method !== 'POST' ) {
                $error = 'Richiesta non valida.';
            } elseif ( empty($_POST['elimina_lead_nonce']) || ! wp_verify_nonce( $_POST['elimina_lead_nonce'], 'elimina_lead_action' ) ) {
                $error = 'Verifica sicurezza non riuscita.';
            } elseif ( ! $leadID ) {
                $error = 'ID lead mancante o non valido.';
            } else {
                $post = get_post( $leadID );
                if ( ! $post ) {
                    $error = 'Lead non trovato.';
                } elseif ( $post->post_type !== 'leads' ) {
                    $error = 'Tipo di contenuto non valido.';
                } elseif ( $ruolo != "amministrazione" && $ruolo != "administrator" && $ruolo != "gestore" ) {
                    $error = 'Permessi insufficienti per eliminare questo lead.';
                } else {
                    $result = wp_trash_post( $leadID );

                    if ( is_wp_error( $result ) ) {
                        $error = $result->get_error_message();
                    } elseif ( ! $result ) {
                        $error = 'Eliminazione non riuscita.';
                    } else {
                        $success = true;
                    }
                }
            }

            if ( $success ) {
                echo "<p class='text-center mb-5 h4'>Il lead " . esc_html($leadTit) . " è stato eliminato</p>";
            } else {
                echo "<p class='text-center text-danger mb-5 h4'>Il lead " . esc_html($leadTit) . " NON è stato eliminato</p>";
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
                            location.href = "<?php echo home_url(); ?>/elenco-leads";
                        }, 2000);
                    </script>
                    <noscript>
                        <p class="mt-3"><a href="<?php echo home_url(); ?>/elenco-leads">Torna all'elenco leads</a></p>
                    </noscript>
                </div>
        </div> 
    </div>
</div>

<?php } ?>

<?php get_footer('vuoto');?>