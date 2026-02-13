<?php
/*Template name: contratto aggiorna addon*/
?>
<?php get_header('vuoto');?>
    
<?php 
$aggiungiAddon = $_POST['aggiungiAddon'];
$contrId = $_POST['contrIDxAddon'];
$contrTit = $_POST['contrTitoloxAddon'];
$rataDiPartenza = $_POST['rataDiPartenza'];
?>
<div class="wrap" style="margin-left:4.5rem;">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Aggiungo addon al contratto <?php echo $contrTit;?></strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                // recupero nome cliente
                $the_queryContr = new WP_Query( array( 'post_type' => 'contratti', 'page_id' => $contrId));
                if ( $the_queryContr->have_posts() ) {
                    while ( $the_queryContr->have_posts() ) {
                        $the_queryContr->the_post();
                        $contrElencoAddon = get_post_meta($post->ID, 'contrElencoAddon', true);
                        $contrElencoAddonRataPartenza = get_post_meta($post->ID, 'contrElencoAddonRataPartenza', true);
                    }
                }
                if ($contrElencoAddon && $contrElencoAddon !="") {
                    $elencoAddon = $contrElencoAddon.",".$aggiungiAddon;
                    $elencoRataDiPartenza = $contrElencoAddonRataPartenza.",".$rataDiPartenza;
                } else {
                    $elencoRataDiPartenza = $rataDiPartenza;
                    $elencoAddon = $aggiungiAddon;
                }
                // registro il preventivo
                $post_arr = array(
                    'ID' => $contrId,
                    'post_title'   => $contrTit,
                    'post_status'  => 'publish',
                    'post_type' => 'contratti',
                    'post_author'  => get_current_user_id(),
                    'meta_input'   => array(
                        'contrElencoAddon' => $elencoAddon,
                        'contrElencoAddonRataPartenza' => $elencoRataDiPartenza,
                        )
                    );
                if ($aggiungiAddon && $aggiungiAddon !="" ) {
                    $post_id = wp_insert_post( $post_arr );
                    echo "<p class='text-center mb-5 h4'>Il contratto $contrTit è stato aggiornato</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>CONTRATTO NON AGGIORNATO</p>";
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
                            location.href = "<?php echo home_url(); ?>/contratto?contr=<?php echo $contrId;?>";
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>