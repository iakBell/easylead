<?php
/*Template name: modifica corsista*/
?>
    <?php get_header('vuoto');
    
    if ( is_user_logged_in() ) {
        global $current_user;
        $my_user = $current_user->user_login;
        $my_user_email = $current_user->email;
        $my_user_id = $current_user->ID;
        $ruolo = $current_user->roles[0];
    
    ?>
<div class="wrap">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica corsista</strong></h1>
            </div> 
            <div class="col-12 mb-5">
                <p class="text-center"><strong>Esito:</strong></p>
                
                    <?php 
                    // CSRF Protection - Verify nonce
                    if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'modifica_corsista_action')) {
                        wp_die('Sicurezza: Richiesta non valida. Riprova.');
                    }
                    
                    $corsistaId = sanitize_text_field($_POST['corsistaId']);
                    $modCorsistaNome = sanitize_text_field($_POST['modCorsistaNome']);
                    $modCorsistaCognome = sanitize_text_field($_POST['modCorsistaCognome']);
                    $modCorsistaEmail = sanitize_email($_POST['modCorsistaEmail']);
                    $modCorsistaTelefono = sanitize_text_field($_POST['modCorsistaTelefono']);
                    $modCorsistaKli = sanitize_text_field($_POST['modCorsistaKli']);

                    $titolo = "$modCorsistaNome $modCorsistaCognome";
                    $post_arr = array(
                        'ID'   => $corsistaId,
                        'post_title'  => $titolo,
                        'post_status'  => 'publish',
                        'post_type' => 'corsisti',
                        'meta_input' => array(
                            'corsistaNome' => $modCorsistaNome,
                            'corsistaCognome' => $modCorsistaCognome,
                            'corsistaEmail' => $modCorsistaEmail,
                            'corsistaTelefono' => $modCorsistaTelefono,
                            'corsistaKli' => $modCorsistaKli,
                            )
                        );?>

                    <?php
                    $post_upd = wp_update_post( $post_arr );

                    if ($modCorsistaNome && $modCorsistaNome !="" && $modCorsistaCognome && $modCorsistaCognome !="") {
                    if (!is_wp_error($post_upd)) {
                            echo "<p class='text-center'>Hai modificato il corsista: $titolo ($corsistaId)</p>";
                    } else {
                        echo "<p class='text-center'>ERRORE! NON è stato possibile modificare il corsista $titolo ($corsistaId). Descrizione dell'errore:<br>";
                            echo $post_upd->get_error_message();
                            echo "</p>";
                        }
                    }
                    ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/elenco-corsisti";
                        }, 2000);
                    </script>
                </div>
                
            </div> 
        </div>
    </div>
</div>
<?php
}
 get_footer('vuoto');?>