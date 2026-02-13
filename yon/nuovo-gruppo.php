<?php
/*Template name: nuovo gruppo*/
?>
    <?php get_header('vuoto');?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Registra nuovo gruppo</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
                <?php 
                $nuovoGruppoTit = $_POST['nuovoGruppoTit'];
                

                $post_arr = array(
                    'post_title'   => $nuovoGruppoTit,
                    'post_status'  => 'publish',
                    'post_type' => 'gruppi',
                    'post_author'  => get_current_user_id(),
                );

                if ($nuovoGruppoTit && $nuovoGruppoTit !="" ) {
                    $post_id = wp_insert_post( $post_arr );
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Ops... c'è stato un problema</p>";
                    ?>
                    <div class="d-flex justify-content-center align-items-center flex-column">
                        <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                        <p class="text-center mt-3">Sto tornando all'elenco gruppi...</p>
                        <script>
                            setTimeout(function() {
                                location.href = "<?php echo home_url(); ?>/elenco-gruppi";
                            }, 2500);
                        </script>
                    </div>
                    <?php
                }
                if (!is_wp_error($post_id)) {
                    echo "<p class='text-center mb-5'>Il gruppo $nuovoGruppoTit è stato creato</a></p>";
                    ?>
                    <div class="d-flex justify-content-center align-items-center flex-column">
                        <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                        <p class="text-center mt-3">Aggiornamento in corso...</p>
                        <script>
                            setTimeout(function() {
                                location.href = "<?php echo home_url(); ?>/vedi-gruppo?grp=<?php echo $post_id;?>";
                            }, 2500);
                        </script>
                    </div>

                <?php
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                    echo $post_id->get_error_message();
                    echo "</p>";
                    ?>
                    <div class="d-flex justify-content-center align-items-center flex-column">
                        <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                        <p class="text-center mt-3">Sto tornando all'elenco gruppi...</p>
                        <script>
                            setTimeout(function() {
                                location.href = "<?php echo home_url(); ?>/elenco-gruppi";
                            }, 2500);
                        </script>
                    </div>
                    <?php
                }
                ?>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>