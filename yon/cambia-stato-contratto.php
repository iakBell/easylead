<?php
/*Template name: cambia stato contratto*/
?>
<?php get_header('vuoto');?>

<?php if ( is_user_logged_in() ) {
     global $current_user;
     $my_user = $current_user->user_login;
     $my_user_email = $current_user->email;
     $my_user_id = $current_user->ID;
     $ruolo = $current_user->roles[0];

$contrId = $_POST['IDContrattoCambiaStato'];
$contrattoStato = $_POST['contrattoStato'];
$contrattoVenditaCollegata = $_POST['cambiaContrattoVenditaCollegata'];
 ?>
<div class="wrap" style="margin-left:4.5rem;">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Cambio stato della vendita <?php echo $contrId;?></strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                // recupero nome cliente
                $the_queryContr = new WP_Query( array( 'post_type' => 'contratti', 'page_id' => $contrId));
                if ( $the_queryContr->have_posts() ) {
                    while ( $the_queryContr->have_posts() ) {
                        $the_queryContr->the_post();
                        $contrTit = get_the_title();
                    }
                }
                // registro il preventivo
                $post_arr = array(
                    'ID' => $contrId,
                    'post_title'   => $contrTit,
                    'post_status'  => 'publish',
                    'post_type' => 'contratti',
                    'post_author'  => get_current_user_id(),
                    'meta_input'   => array(
                        'contrattoStato' => $contrattoStato,
                        'contrattoVenditaCollegata' => $contrattoVenditaCollegata,
                        )
                    );
                
                    $post_id = wp_insert_post( $post_arr );
                    echo "<p class='text-center mb-5 h4'>Lo stato della vendita $contrTit è stata aggiornata</p>";
                if (!is_wp_error($post_id)) {
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                    echo $post_id->get_error_message();
                    echo "</p>";
                }
                    
                ?>

                <p class="text-center">
                    <div class="d-flex justify-content-center align-items-center flex-column">
                        <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                        <p class="text-center mt-3">Aggiornamento in corso...</p>
                        <script>
                            setTimeout(function() {
                                location.href = "<?php echo home_url(); ?>/contratto?contr=<?php echo $contrId;?>";
                            }, 2500);
                        </script>
                    </div>
                </p>
            </div> 
        </div>
    </div>
</div>

<?php
//chiusura controllo utente collegato
 } else { 
     echo "<p class='text-center py-5'>Accesso riservato</p>";
 }
?>
<?php get_footer('vuoto');?>