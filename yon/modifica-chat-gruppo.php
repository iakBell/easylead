<?php
/*Template name: modifica chat gruppo*/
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Sto modificando chat di gruppo</strong></h1>
            </div> 
            <div class="col-12 my-5">
                
                <?php 
                // Verifica del nonce per sicurezza CSRF
                if (!isset($_POST['modifica_chat_gruppo_nonce']) || !wp_verify_nonce($_POST['modifica_chat_gruppo_nonce'], 'modifica_chat_gruppo_action')) {
                    wp_die('Operazione non autorizzata. La sicurezza della richiesta non è stata verificata.');
                }
                $modificaChatGruppoId = isset($_POST['modificaChatGruppoId']) ? intval($_POST['modificaChatGruppoId']) : 0;
                $modificaChatGruppoPartecipanti = isset($_POST['modificaChatGruppoPartecipanti']) ? sanitize_text_field($_POST['modificaChatGruppoPartecipanti']) : '';
                $modificaChatGruppoAmministratori = isset($_POST['modificaChatGruppoAmministratori']) ? sanitize_text_field($_POST['modificaChatGruppoAmministratori']) : '';
                $modificaChatGruppoDivietoScrittura = isset($_POST['modificaChatGruppoDivietoScrittura']) ? sanitize_text_field($_POST['modificaChatGruppoDivietoScrittura']) : '';
                $modificaChatGruppoTitolo = isset($_POST['modificaChatGruppoTitolo']) ? sanitize_text_field($_POST['modificaChatGruppoTitolo']) : '';
                $modificaChatcreatore = isset($_POST['modificaChatcreatore']) ? intval($_POST['modificaChatcreatore']) : 0;
                $oggi = date('d-m-Y');

                // Verifica se l'utente è il creatore o un amministratore
                $isCreatore = (intval($my_user_id) == $modificaChatcreatore);
                $isAmministratore = false;
                
                // Verifica se l'utente è negli amministratori
                if (!empty($modificaChatGruppoAmministratori)) {
                    $amministratoriArray = array_filter(array_map('trim', explode(',', $modificaChatGruppoAmministratori)));
                    $isAmministratore = in_array((string) $my_user_id, $amministratoriArray, true);
                }

                if ($isCreatore || $isAmministratore) {
                    
                    
                    
                    $post_arr = array(
                        'ID'   => $modificaChatGruppoId,
                        'post_title'   => $modificaChatGruppoTitolo,
                        'post_status'  => 'publish',
                        'post_type' => 'chat',
                        'meta_input'   => array(
                            'chatTipo' => "g",
                            'chatPartecipanti' => $modificaChatGruppoPartecipanti,
                            'chatAmministratori' => $modificaChatGruppoAmministratori,
                            'chatNotifichePartecipanti' => $modificaChatGruppoNotifichePartecipanti,
                            'chatDivietoScrittura' => $modificaChatGruppoDivietoScrittura,
                            'chatDataModifica' => $oggi,
                            )
                        );
                        
                        
                        if ($modificaChatGruppoId && $modificaChatGruppoId !="" ) {
                            $post_id = wp_update_post( $post_arr );
                        } else {
                            echo "<p class='text-center text-danger mb-5 h4'>Ops... c'è stato un problema</p>";
                        }
                        if (!is_wp_error($post_id)) {
                            echo "<p class='text-center mb-5'>La chat <strong>$modificaChatGruppoTitolo</strong> è stata modificata</p>";
                        } else {
                            echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                            echo $post_id->get_error_message();
                            echo "</p>";
                        }
                    } else {
                        echo "<p class='text-center text-danger mb-5 h4'>Non hai i permessi necessari per modificare questa chat.</p>";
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