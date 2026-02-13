<?php
/*Template name: nuova chat singola*/
?>
    <?php get_header('vuoto');?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user_id = $current_user->ID;
    ?>
<div class="wrap">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Sto creando una nuova chat singola</strong></h1>
            </div> 
            <div class="col-12 my-5">
                
                <?php 
                // Verifica del nonce per sicurezza CSRF
                if (!isset($_POST['nuova_chat_singola_nonce']) || !wp_verify_nonce($_POST['nuova_chat_singola_nonce'], 'nuova_chat_singola_action')) {
                    wp_die('Operazione non autorizzata. La sicurezza della richiesta non è stata verificata.');
                }
                $nuovaChatSingolaPartecipante = isset($_POST['nuovaChatSingolaPartecipante']) ? $_POST['nuovaChatSingolaPartecipante'] : '';
                $partecipante = get_user_by('ID', $nuovaChatSingolaPartecipante);
                $partecipante_nome = '';
                if ($partecipante) {
                    $partecipante_nome = trim($partecipante->first_name . ' ' . $partecipante->last_name);
                    if (empty($partecipante_nome)) {
                        $partecipante_nome = $partecipante->display_name;
                    }
                }
                $utente_corrente_nome = trim($current_user->first_name . ' ' . $current_user->last_name);
                if (empty($utente_corrente_nome)) {
                    $utente_corrente_nome = $current_user->display_name;
                }
                $titoloChat = trim($utente_corrente_nome . ' - ' . $partecipante_nome);
                $partecipanti = $my_user_id . "," . $nuovaChatSingolaPartecipante;
                $oggi = date('d-m-Y');
                echo "$oggi<br>";
                    $post_arr = array(
                        'post_title'   => $titoloChat,
                        'post_status'  => 'publish',
                        'post_type' => 'chat',
                        'post_author'  => get_current_user_id(),
                        'post_content' => 'Non ci sono ancora messaggi',
                        'meta_input'   => array(
                            'chatTipo' => "s",
                            'chatCreatore' => $my_user_id,
                            'chatPartecipanti' => $partecipanti,
                            'chatDataModifica' => $oggi,
                        )
                    );
               

                if ($nuovaChatSingolaPartecipante && $nuovaChatSingolaPartecipante !="" ) {
                    $post_id = wp_insert_post( $post_arr );
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Ops... c'è stato un problema</p>";
                }
                if (!is_wp_error($post_id)) {
                    echo "<p class='text-center mb-5'>Ora puoi chattare con <strong>$titoloChat</strong></a></p>";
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
                            location.href = "<?php echo home_url(); ?>/elenco-chat";
                        }, 2000);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php } else { 
    get_template_part('pagina-riservata');
 }?>
<?php get_footer('vuoto');?>