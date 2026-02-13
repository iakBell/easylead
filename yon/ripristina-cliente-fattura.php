<?php
/*Template name: ripristina cliente fattura*/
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

    $fattIdPost = $_POST["fattId"];
    ?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Ripristino cliente contratto per questa fattura</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php //echo "$fattIdPost $fatturaNotaInserimento $fatturaNotaStorno $fatturaNotaGenerale data: $fatturaDataEffettiva";?>
                <?php
                // registro la fattura
                $post_arr = array(
                    'ID'   => $fattIdPost,
                    'post_status'  => 'publish',
                    'post_type' => 'fatture',
                    'post_author'  => $my_user_id,
                    'meta_input'   => array(
                        'fatturaCambioKli' => "",                        
                    )
                );
                
                if ($fattIdPost && $fattIdPost !="") {
                    $post_id = wp_update_post( $post_arr );
                    echo "<p class='text-center mb-5 h2'><i class='ph-fill ph-check-circle testo-verde font-60'></i></p>";
                    echo "<p class='text-center mb-5 h4'>Fattura id. $fattIdPost aggiornata</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h2'><i class='ph-fill ph-x-circle testo-rosso font-60'></i></p>";
                    echo "<p class='text-center text-danger mb-5 h4'>FATTURA NON AGGIORNATA</p>";
                }
                if (!is_wp_error($post_id)) {
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                    echo $post_id->get_error_message();
                    echo "</p>";
                }    
                ?>

                <p class="text-center">
                    <!-- <a href="/fattura?fatt=<?php //echo $fattIdPost;?>" class="btn btn-brand">Torna alla fattura</a> -->
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/fattura?fatt=<?php echo $fattIdPost;?>";
                        }, 2500);
                    </script>
                </p>
            </div> 
        </div>
    </div>
</div>
<?php } ?>
<?php get_footer('vuoto');?>