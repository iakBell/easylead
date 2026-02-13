<?php
/*Template name: utente responsabile gruppo*/
?>
<?php get_header('vuoto');?>
    
<?php 

$gruppoId = $_GET['grp'];
$utenteId = $_GET['ut'];
if ($utenteId=="no") {
    $utenteId="";
    $annuncio="Nessun responsabile per questo gruppo";
} else {
    $annuncio="L'utente $utenteId è responsabile del gruppo";
}

?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifico utente responsabile di un gruppo</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                $post_arr = array(
                    'ID'   => $gruppoId,
                    'post_status'  => 'publish',
                    'post_type' => 'gruppi',
                    'meta_input'   => array(
                        'gruppoRespUser' => $utenteId
                        )
                    );        
                    $post_id = wp_update_post( $post_arr );
                    
                    if (!is_wp_error($post_id)) {
                        echo "<p class='text-center mb-5 h4'>$annuncio</p>";
                        ?>
                            
                        
                        
                        <?php } else { ?>
                        <p class="text-center mt-3">Errore: responsabile NON modificato, torno alla scheda gruppo...</p>
                        <?php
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
                            location.href = "<?php echo home_url(); ?>/vedi-gruppo/?grp=<?php echo $gruppoId;?>";
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>