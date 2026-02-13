<?php
/*Template name: elimina gruppo*/
?>
<?php get_header('vuoto');?>

<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Elimina gruppo</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                <?php 
                $eliminaGruppoId = $_POST['eliminaGruppoId'];
                $eliminaGruppoTitV = $_POST['eliminaGruppoTitV'];

                echo "<p class='text-center'>Elimino gruppo...</p>";
                $post_arr = array(
                    'ID' => $eliminaGruppoId,
                    'post_status'  => 'draft',
                    'post_type' => 'gruppi',
                );

                ?>

                <?php

                if ($eliminaGruppoId && $eliminaGruppoId !="") {
                    $post_id = wp_update_post( $post_arr );
                    echo "<p class='text-center mb-5 h4'>Il gruppo <span class='text-black font-600'>$eliminaGruppoTitV</span> è stato eliminato!</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>GRUPPO NON ELIMINATO</p>";
                }
                if (!is_wp_error($post_id)) {
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                    echo $post_id->get_error_message();
                    echo "</p>";
                }
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/elenco-gruppi";
                        }, 4000);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>