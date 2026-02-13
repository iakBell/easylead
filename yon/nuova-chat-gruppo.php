<?php
/*Template name: nuova chat gruppo*/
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Sto creando una nuova chat di gruppo</strong></h1>
            </div> 
            <div class="col-12 my-5">
                
                <?php 
                // Verifica del nonce per sicurezza CSRF
                if (!isset($_POST['nuova_chat_gruppo_nonce']) || !wp_verify_nonce($_POST['nuova_chat_gruppo_nonce'], 'nuova_chat_gruppo_action')) {
                    wp_die('Operazione non autorizzata. La sicurezza della richiesta non è stata verificata.');
                }
                $nuovaChatGruppoPartecipanti = isset($_POST['nuovaChatGruppoPartecipanti']) ? $_POST['nuovaChatGruppoPartecipanti'] : '';
                $nuovaChatGruppoAmministratori = isset($_POST['nuovaChatGruppoAmministratori']) ? $_POST['nuovaChatGruppoAmministratori'] : '';
                $nuovaChatGruppoTitolo = isset($_POST['nuovaChatGruppoTitolo']) ? $_POST['nuovaChatGruppoTitolo'] : '';
                $oggi = date('d-m-Y');
                $chatTitolo = $nuovaChatGruppoTitolo;
                $partecipanti = $nuovaChatGruppoPartecipanti . "," . $my_user_id;
                
                // Crea la stringa delle notifiche: tante "n" quanti sono i partecipanti, separate da virgole
                $partecipantiArray = array_filter(array_map('trim', explode(',', $partecipanti)));
                $numeroPartecipanti = count($partecipantiArray);
                $nuovaChatGruppoNotifichePartecipanti = str_repeat('n,', $numeroPartecipanti);
                $nuovaChatGruppoNotifichePartecipanti = rtrim($nuovaChatGruppoNotifichePartecipanti, ','); // Rimuove l'ultima virgola
                
                    $post_arr = array(
                        'post_title'   => $chatTitolo,
                        'post_status'  => 'publish',
                        'post_type' => 'chat',
                        'post_author'  => get_current_user_id(),
                        'post_content' => 'Non ci sono ancora messaggi',
                        'meta_input'   => array(
                            'chatTipo' => "g",
                            'chatCreatore' => $my_user_id,
                            'chatPartecipanti' => $partecipanti,
                            'chatNotifichePartecipanti' => $nuovaChatGruppoNotifichePartecipanti,
                            'chatAmministratori' => $nuovaChatGruppoAmministratori,
                            'chatDataModifica' => $oggi,
                        )
                    );
               

                if ($nuovaChatGruppoTitolo && $nuovaChatGruppoTitolo !="" ) {
                    $post_id = wp_insert_post( $post_arr );
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Ops... c'è stato un problema</p>";
                }
                if (!is_wp_error($post_id)) {
                    echo "<p class='text-center mb-5'>Ora puoi chattare con <strong>$chatTitolo</strong></a></p>";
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