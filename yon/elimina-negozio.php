<?php
/*Template name: elimina negozio*/
?>
<?php get_header('vuoto');?>

<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Negozio in bozza</strong></h1>
            </div>
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                <?php
                if ( ! is_user_logged_in() ) {
                    echo "<p class='text-center text-danger mb-5 h4'>Operazione non autorizzata.</p>";
                } else {
                    if ( ! isset( $_POST['elimina_negozio_nonce'] ) || ! wp_verify_nonce( $_POST['elimina_negozio_nonce'], 'elimina_negozio_action' ) ) {
                        echo "<p class='text-center text-danger mb-5 h4'>Operazione non autorizzata. Token di sicurezza mancante o non valido.</p>";
                    } else {
                        $negozio_id = isset( $_POST['negozio_id'] ) ? intval( $_POST['negozio_id'] ) : 0;
                        $post = $negozio_id > 0 ? get_post( $negozio_id ) : null;

                        if ( $negozio_id <= 0 || ! $post || $post->post_type !== 'negozi' ) {
                            echo "<p class='text-center text-danger mb-5 h4'>ID negozio non valido o negozio non trovato.</p>";
                        } else {
                            echo "<p class='text-center'>Sposto negozio in bozza...</p>";
                            $post_arr = array(
                                'ID'         => $negozio_id,
                                'post_status' => 'draft',
                                'post_type'  => 'negozi',
                            );
                            $updated = wp_update_post( $post_arr );
                            if ( ! is_wp_error( $updated ) ) {
                                echo "<p class='text-center mb-5 h4'>Il negozio <span class='text-black font-600'>" . esc_html( get_the_title( $negozio_id ) ) . "</span> è stato spostato in bozza.</p>";
                            } else {
                                echo "<p class='text-center text-danger mb-5 h4'>Errore: " . esc_html( $updated->get_error_message() ) . "</p>";
                            }
                        }
                    }
                }
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Reindirizzamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo esc_url( home_url( '/elenco-negozi' ) ); ?>";
                        }, 2000);
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>
