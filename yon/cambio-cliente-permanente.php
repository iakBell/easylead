<?php
/*Template name: cambio cliente permanente*/
?>
    <?php get_header('vuoto');?>
<div class="wrap">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Cambio cliente permanente</strong></h1>
            </div> 
            <div class="col-12 mb-5">
                <p class="text-center"><strong>Esito:</strong></p>
                
                <?php 
                $contrattoOrig = $_POST['contrattoOrig'];
                $contrattoRataCambioKli = $_POST['contrattoRataCambioKli'];

                $post_arr = array(
                    'ID'   => $contrattoOrig,
                    'post_status'  => 'publish',
                    'post_type' => 'contratti',
                    'meta_input'   => array(
                        'contrattoRataCambioKli' => $contrattoRataCambioKli,
                    )
                    );?>

                <?php
                $post_upd = wp_update_post( $post_arr );

                if (!is_wp_error($post_upd)) {
                    echo "<p class='text-center'>Il contratto $contrattoOrig è stato modificato</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Ops... c'è stato un problema, <a href='".home_url()."/elenco-tipologie'>torna all'elenco tipologie</a></p>";
                    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                    echo $post_upd->get_error_message();
                    echo "</p>";
                }
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/contratto/?contr=<?php echo $contrattoOrig;?>";
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>