<?php
/*Template name: nuovo corsista*/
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
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Registra nuovo corsista</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
                <?php 
                // CSRF Protection - Verify nonce
                if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'nuovo_corsista_action')) {
                    wp_die('Sicurezza: Richiesta non valida. Riprova.');
                }
                
                $nuovoCorsistaNome = sanitize_text_field($_POST['nuovoCorsistaNome']);
                $nuovoCorsistaCognome = sanitize_text_field($_POST['nuovoCorsistaCognome']);
                $nuovoCorsistaEmail = sanitize_email($_POST['nuovoCorsistaEmail']);
                $nuovoCorsistaTelefono = sanitize_text_field($_POST['nuovoCorsistaTelefono']);
                $nuovoCorsistaKli = sanitize_text_field($_POST['nuovoCorsistaKli']);
                $titolo = "$nuovoCorsistaNome $nuovoCorsistaCognome";

                $post_arr = array(
                    'post_title'   => $titolo,
                    'post_status'  => 'publish',
                    'post_type' => 'corsisti',
                    'post_author'  => get_current_user_id(),
                    'meta_input'   => array(
                        'corsistaNome' => $nuovoCorsistaNome,
                        'corsistaCognome' => $nuovoCorsistaCognome,
                        'corsistaEmail' => $nuovoCorsistaEmail,
                        'corsistaTelefono' => $nuovoCorsistaTelefono,
                        'corsistaKli' => $nuovoCorsistaKli,
                    )
                );

                if ($titolo && $titolo !="" ) {
                    $post_id = wp_insert_post( $post_arr );
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Ops... c'è stato un problema, <a href='".home_url()."/elenco-corsisti'>torna all'elenco corsisti</a></p>";
                }
                if (!is_wp_error($post_id)) {
                    echo "<p class='text-center mb-5'>Il corsista $titolo è stato creato</a></p>";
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
                            location.href = "<?php echo home_url(); ?>/elenco-corsisti";
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php }
get_footer('vuoto');?>