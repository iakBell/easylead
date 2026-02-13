<?php
/*Template name: elimina funnel*/
?>
<?php get_header('vuoto');?>

<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Elimina funnel</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                <?php 
                $eliminaFunnelId = isset($_POST['eliminaFunnelId']) ? sanitize_text_field($_POST['eliminaFunnelId']) : '';
                $eliminaFunnelTit = isset($_POST['eliminaFunnelTitV']) ? sanitize_text_field($_POST['eliminaFunnelTitV']) : '';

                echo "<p class='text-center'>Elimino funnel...</p>";
                $post_arr = array(
                    'ID' => $eliminaFunnelId,
                    'post_status'  => 'draft',
                    'post_type' => 'funnel',
                );

                $post_id = 0;
                if ($eliminaFunnelId && $eliminaFunnelId !== "") {
                    $post_id = wp_update_post( $post_arr );
                    if ( !is_wp_error($post_id) ) {
                        echo "<p class='text-center mb-5 h4'>Il funnel <span class='text-black font-600'>" . esc_html($eliminaFunnelTit) . "</span> è stato eliminato!</p>";
                    } else {
                        echo "<p class='text-center text-danger mb-5 h4'>FUNNEL NON ELIMINATO</p>";
                        echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                        echo esc_html( $post_id->get_error_message() );
                        echo "</p>";
                    }
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>FUNNEL NON ELIMINATO (ID mancante)</p>";
                }
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Reindirizzamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo esc_url( home_url( '/elenco-funnel' ) ); ?>";
                        }, 2000);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>
