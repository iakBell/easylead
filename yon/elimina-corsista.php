<?php
/*Template name: elimina corsista*/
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Elimina corsista</strong></h1>
            </div> 
            <div class="col-12 my-5">
                
                <?php 
                $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
                $eliminaCorsistaId = isset($_POST['eliminaCorsistaId']) ? intval($_POST['eliminaCorsistaId']) : 0;
                $eliminaCorsistaTitV = isset($_POST['eliminaCorsistaTitV']) ? sanitize_text_field($_POST['eliminaCorsistaTitV']) : '';
                $eliminaCorsistaTit = isset($_POST['eliminaCorsistaTit']) ? sanitize_text_field($_POST['eliminaCorsistaTit']) : '';

                $error = '';
                $success = false;

                if ( $method !== 'POST' ) {
                    $error = 'Richiesta non valida.';
                } elseif ( empty($_POST['elimina_corsista_nonce']) || ! wp_verify_nonce( $_POST['elimina_corsista_nonce'], 'elimina_corsista_action' ) ) {
                    $error = 'Verifica sicurezza non riuscita.';
                } elseif ( ! $eliminaCorsistaId ) {
                    $error = 'ID corsista mancante o non valido.';
                } else {
                    $post = get_post( $eliminaCorsistaId );
                    if ( ! $post ) {
                        $error = 'Corsista non trovato.';
                    } elseif ( $post->post_type !== 'corsisti' ) {
                        $error = 'Tipo di contenuto non valido.';
                    } elseif ( $ruolo != "amministrazione" && $ruolo != "administrator" && $ruolo != "gestore" ) {
                        $error = 'Permessi insufficienti per eliminare questo corsista.';
                    } else {
                        $post_arr = array(
                            'ID' => $eliminaCorsistaId,
                            'post_status'  => 'draft',
                            'post_type' => 'corsisti',
                        );
                        
                        $post_id = wp_update_post( $post_arr );

                        if ( is_wp_error( $post_id ) ) {
                            $error = $post_id->get_error_message();
                        } elseif ( ! $post_id ) {
                            $error = 'Eliminazione non riuscita.';
                        } else {
                            $success = true;
                        }
                    }
                }

                if ( $success ) {
                    echo "<p class='text-center mb-5 h4'>Il corsista <span class='text-black font-600'>" . esc_html($eliminaCorsistaTitV) . "</span> è stato eliminato!</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>CORSISTA NON ELIMINATO</p>";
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
                            location.href = "<?php echo home_url(); ?>/elenco-corsisti";
                        }, 2000);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php }

get_footer('vuoto');?>