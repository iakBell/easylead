<?php
/*Template name: modifica movimenti collegati*/

?>
<?php get_header('vuoto');?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0]; ?>

<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica movimenti collegati</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
<?php 
// Verifica nonce per sicurezza
if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'modifica_movimenti_collegati_action')) {
    echo "<p class='text-center text-danger mb-5 h4'>Errore di sicurezza. Operazione non autorizzata.</p>";
} else {
    // Raccolgo gli ID dei movimenti da modificare (separati da virgola)
    $modificaSoloQuestiMov = isset($_POST['modificaSoloQuestiMov']) ? sanitize_text_field($_POST['modificaSoloQuestiMov']) : '';
    
    // Raccolgo le variabili POST del form
    $modificaSoloQuestiMovRagSoc = isset($_POST['modificaSoloQuestiMovRagSoc']) ? sanitize_text_field($_POST['modificaSoloQuestiMovRagSoc']) : '';
    $modificaSoloQuestiMovTipo = isset($_POST['modificaSoloQuestiMovTipo']) ? sanitize_text_field($_POST['modificaSoloQuestiMovTipo']) : '';
    $modificaSoloQuestiMovCore = isset($_POST['modificaSoloQuestiMovCore']) ? sanitize_text_field($_POST['modificaSoloQuestiMovCore']) : '';
    $modificaSoloQuestiMovCausale = isset($_POST['modificaSoloQuestiMovCausale']) ? sanitize_text_field($_POST['modificaSoloQuestiMovCausale']) : '';
    $modificaSoloQuestiMovDestinatario = isset($_POST['modificaSoloQuestiMovDestinatario']) ? sanitize_text_field($_POST['modificaSoloQuestiMovDestinatario']) : '';
    $modificaSoloQuestiMovDestinatarioTipo = isset($_POST['modificaSoloQuestiMovDestinatarioTipo']) ? sanitize_text_field($_POST['modificaSoloQuestiMovDestinatarioTipo']) : '';
    $modificaSoloQuestiMovStato = isset($_POST['modificaSoloQuestiMovStato']) ? sanitize_text_field($_POST['modificaSoloQuestiMovStato']) : '';
    $modificaSoloQuestiMovTag = isset($_POST['modificaSoloQuestiMovTag']) ? sanitize_text_field($_POST['modificaSoloQuestiMovTag']) : '';
    $modificaSoloQuestiMovVerifica = isset($_POST['modificaSoloQuestiMovVerifica']) ? sanitize_text_field($_POST['modificaSoloQuestiMovVerifica']) : '';
    $modificaSoloQuestiMovImporto = isset($_POST['modificaSoloQuestiMovImporto']) ? sanitize_text_field($_POST['modificaSoloQuestiMovImporto']) : '';
    $modificaSoloQuestiMovImportoCent = isset($_POST['modificaSoloQuestiMovImportoCent']) ? sanitize_text_field($_POST['modificaSoloQuestiMovImportoCent']) : '';
    $modificaSoloQuestiMovTipoIVA = isset($_POST['modificaSoloQuestiMovTipoIVA']) ? sanitize_text_field($_POST['modificaSoloQuestiMovTipoIVA']) : '';
    $modificaSoloQuestiMovIVA = isset($_POST['modificaSoloQuestiMovIVA']) ? sanitize_text_field($_POST['modificaSoloQuestiMovIVA']) : '';

    $dataOggi = date('Y-m-d H:i:s');
    
    // Verifica che ci siano ID di movimenti da modificare
    if (empty($modificaSoloQuestiMov)) {
        echo "<p class='text-center text-danger mb-5 h4'>Errore: nessun movimento selezionato per la modifica.</p>";
    } else {
        // Converti la stringa degli ID in array
        $movimentiIds = array_map('trim', explode(',', $modificaSoloQuestiMov));
        $movimentiIds = array_filter($movimentiIds, 'is_numeric'); // Filtra solo i numeri
        
        if (empty($movimentiIds)) {
            echo "<p class='text-center text-danger mb-5 h4'>Errore: ID movimenti non validi.</p>";
        } else {
            $movimentiModificati = 0;
            $errori = array();
            
            // Ottieni il nome del destinatario se specificato
            $destinatarioTitolo = '';
            if ($modificaSoloQuestiMovDestinatario && $modificaSoloQuestiMovDestinatarioTipo) {
                $wp_queryDestinatario = new WP_Query( array( 'post_type' => $modificaSoloQuestiMovDestinatarioTipo, 'page_id' => $modificaSoloQuestiMovDestinatario) );
                if ($wp_queryDestinatario->have_posts()) {
                    while ($wp_queryDestinatario->have_posts()) {
                        $wp_queryDestinatario->the_post();
                        $destinatarioTitolo = get_the_title();
                    }
                    wp_reset_postdata();
                }
            }
            
            // Cicla attraverso tutti gli ID dei movimenti
            foreach ($movimentiIds as $movimentoId) {
                $movimentoId = intval($movimentoId);
                
                // Verifica che il movimento esista e sia del tipo corretto
                if (!$movimentoId || get_post_type($movimentoId) != 'movimenti') {
                    $errori[] = "Movimento ID $movimentoId non trovato o non valido";
                    continue;
                }
                
                // Ottieni il contenuto corrente del movimento
                $movimentoContenuto = get_post_field('post_content', $movimentoId);
                if (empty($movimentoContenuto)) {
                    $movimentoContenuto = "Nessun log disponibile per questo movimento";
                }
                
                // Get current movement data for title
                $movDataInserimentoCorrente = get_post_meta($movimentoId, 'movDataInserimento', true);
                if (!$movDataInserimentoCorrente) {
                    $movDataInserimentoCorrente = date('Y-m-d');
                }
                
                // Creo un titolo per il movimento basato su data e causale
                $movimentoTitolo = "Movimento del " . $movDataInserimentoCorrente;
                if ($modificaSoloQuestiMovCausale) {
                    $movimentoTitolo .= " - " . $modificaSoloQuestiMovCausale;
                }
                
                // Aggiungi log di modifica
                $logAggiuntivo = "<p>[$dataOggi] Autore: $my_user (id: $my_user_id) - MODIFICA MULTIPLA - Rag. soc.: $modificaSoloQuestiMovRagSoc - Tipo mov.: $modificaSoloQuestiMovTipo - Core: $modificaSoloQuestiMovCore - Causale: $modificaSoloQuestiMovCausale - Destinatario: $destinatarioTitolo (id: $modificaSoloQuestiMovDestinatario - tipo: $modificaSoloQuestiMovDestinatarioTipo) - Stato mov.: $modificaSoloQuestiMovStato - Tag: $modificaSoloQuestiMovTag - Verifica: $modificaSoloQuestiMovVerifica - Importo: $modificaSoloQuestiMovImporto,$modificaSoloQuestiMovImportoCent (+ IVA $modificaSoloQuestiMovTipoIVA% = $modificaSoloQuestiMovIVA)</p>";
                $contenutoAggiornato = $movimentoContenuto . $logAggiuntivo;
                
                // Aggiorno il post
                $post_arr = array(
                    'ID'           => $movimentoId,
                    'post_title'   => $movimentoTitolo,
                    'post_status'  => 'publish',
                    'post_type'    => 'movimenti',
                    'post_author'  => $my_user_id,
                    'post_content' => $contenutoAggiornato,
                );

                $post_id = wp_update_post( $post_arr );
                
                if (!is_wp_error($post_id)) {
                    // Aggiorno i metadati solo se sono stati forniti nel form
                    if ($modificaSoloQuestiMovRagSoc) {
                        update_post_meta($movimentoId, 'movRagSoc', $modificaSoloQuestiMovRagSoc);
                    }
                    if ($modificaSoloQuestiMovTipo) {
                        update_post_meta($movimentoId, 'movTipo', $modificaSoloQuestiMovTipo);
                    }
                    if ($modificaSoloQuestiMovCore) {
                        update_post_meta($movimentoId, 'movCore', $modificaSoloQuestiMovCore);
                    }
                    if ($modificaSoloQuestiMovCausale) {
                        update_post_meta($movimentoId, 'movCausale', $modificaSoloQuestiMovCausale);
                    }
                    if ($modificaSoloQuestiMovDestinatario) {
                        update_post_meta($movimentoId, 'movDestinatario', $modificaSoloQuestiMovDestinatario);
                    }
                    if ($modificaSoloQuestiMovDestinatarioTipo) {
                        update_post_meta($movimentoId, 'movDestinatarioTipo', $modificaSoloQuestiMovDestinatarioTipo);
                    }
                    if ($modificaSoloQuestiMovStato) {
                        update_post_meta($movimentoId, 'movStato', $modificaSoloQuestiMovStato);
                    }
                    if ($modificaSoloQuestiMovTag) {
                        update_post_meta($movimentoId, 'movTag', $modificaSoloQuestiMovTag);
                    }
                    if ($modificaSoloQuestiMovVerifica) {
                        update_post_meta($movimentoId, 'movVerifica', $modificaSoloQuestiMovVerifica);
                    }
                    if ($modificaSoloQuestiMovImporto) {
                        update_post_meta($movimentoId, 'movImporto', $modificaSoloQuestiMovImporto);
                    }
                    if ($modificaSoloQuestiMovImportoCent) {
                        update_post_meta($movimentoId, 'movImportoCent', $modificaSoloQuestiMovImportoCent);
                    }
                    if ($modificaSoloQuestiMovTipoIVA) {
                        update_post_meta($movimentoId, 'movTipoIVA', $modificaSoloQuestiMovTipoIVA);
                    }
                    if ($modificaSoloQuestiMovIVA) {
                        update_post_meta($movimentoId, 'movIVA', $modificaSoloQuestiMovIVA);
                    }
                    
                    $movimentiModificati++;
                } else {
                    $errori[] = "Errore modificando movimento ID $movimentoId: " . $post_id->get_error_message();
                }
            }
            
            // Mostra il riepilogo
            if ($movimentiModificati > 0) {
                if ($movimentiModificati == 1) {
                    echo "<p class='text-center mb-5 h4'>Il movimento è stato modificato con successo!</p>";
                } else {
                    echo "<p class='text-center mb-5 h4'>Sono stati modificati <span class='text-black font-600'>$movimentiModificati movimenti</span>!</p>";
                }
            }
            if (count($errori) > 0) {
                echo "<p class='text-center text-danger mb-3 h5'>Errori durante la modifica:</p>";
                foreach ($errori as $errore) {
                    echo "<p class='text-center text-danger'>$errore</p>";
                }
            }
        }
    }
}
?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/elenco-movimenti";
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>

<?php } ?>
<?php get_footer('vuoto');?>