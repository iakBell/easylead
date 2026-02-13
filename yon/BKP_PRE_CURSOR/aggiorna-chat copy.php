<?php
/*Template name: aggiorna chat*/
?>
<?php get_header('vuoto');?>
    
<?php 
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    // echo "<div class='ms-5'>Salve $my_user</div>";

    $contenutoP = $_POST['contenutoP'];
    $risorsaP = $_POST['risorsaP'];
    // CARICARE CONTRATTO PER RECUPERARE ELENCO FATTURE 
    ?>
<div class="wrap" style="margin-left:4.5rem;">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Registrazione nuova fattura</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php //echo "$fattIdPost $fatturaNotaInserimento $fatturaNotaStorno $fatturaNotaGenerale data: $fatturaDataEffettiva";?>
                <?php
                // registro la fattura
                $post_arr = array(
                    'ID'   => $risorsaP,
                    'post_status'  => 'publish',
                    'post_content' => $contenutoP,
                    'post_type' => 'risorse',
                    'post_author'  => $my_user_id,
                    
                );
                
                if ($risorsaP && $risorsaP !="") {
                    $post_id = wp_update_post( $post_arr );
                    echo "<p class='text-center mb-5 h2'><i class='ph-fill ph-check-circle testo-verde font-60'></i></p>";
                    echo "<p class='text-center mb-5 h4'>Messaggi aggiornati</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h2'><i class='ph-fill ph-x-circle testo-rosso font-60'></i></p>";
                    echo "<p class='text-center text-danger mb-5 h4'>MESSAGGI NON AGGIORNATI</p>";
                }
                if (!is_wp_error($post_id)) {
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                    echo $post_id->get_error_message();
                    echo "</p>";
                }    
                ?>

                <p class="text-center">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <!-- <a href="/risorsa?rsr=<?php //echo $risorsaP;?>" class="btn btn-brand">Torna alla risorsa</a> -->
                    <script>
                        setTimeout(function() {
                            location.href = "/risorsa?rsr=<?php echo $risorsaP;?>";
                        }, 2500);
                    </script>
                </p>
            </div> 
        </div>
    </div>
</div>
<?php } ?>
<?php get_footer('vuoto');?>