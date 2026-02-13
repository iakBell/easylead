<?php
/*Template name: nuova formazione*/
?>
    <?php get_header('vuoto');?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Registra nuova istanza di formazione</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
                <?php 
                $nuovaFormazTit = $_POST['nuovaFormazTit'];
                $nuovaFormazIdCli = $_POST['nuovaFormazIdCli'];

                $post_arr = array(
                    'post_title'   => $nuovaFormazTit,
                    'post_status'  => 'publish',
                    'post_type' => 'formazione',
                    'post_author'  => get_current_user_id(),
                    'meta_input'   => array(
                        'formazIdCli' => $nuovaFormazIdCli,
                    )
                );

                if ($nuovaFormazTit && $nuovaFormazTit !="" ) {
                    $post_id = wp_insert_post( $post_arr );
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Ops... c'è stato un problema</p>";
                    ?>
                    <div class="d-flex justify-content-center align-items-center flex-column">
                        <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                        <p class="text-center mt-3">Sto tornando all'elenco formazione...</p>
                        <script>
                            setTimeout(function() {
                                location.href = "<?php echo home_url(); ?>/elenco-formazione";
                            }, 2500);
                        </script>
                    </div>
                    <?php
                }
                if (!is_wp_error($post_id)) {
                    echo "<p class='text-center mb-5'>L'istanza di formazione $nuovaFormazTit è stata creata</a></p>";
                    ?>
                    <div class="d-flex justify-content-center align-items-center flex-column">
                        <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                        <p class="text-center mt-3">Aggiornamento in corso...</p>
                        <script>
                            setTimeout(function() {
                                location.href = "<?php echo home_url(); ?>/vedi-formazione?frm=<?php echo $post_id;?>";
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
                        <p class="text-center mt-3">Sto tornando all'elenco formazione...</p>
                        <script>
                            setTimeout(function() {
                                location.href = "<?php echo home_url(); ?>/elenco-formazione";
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