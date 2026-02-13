<?php
/*Template name: modifica movimento*/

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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica movimento</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
<?php 
// Verifica nonce per sicurezza
if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'modifica_movimento_action')) {
    echo "<p class='text-center text-danger mb-5 h4'>Errore di sicurezza. Operazione non autorizzata.</p>";
} else {
    // Raccolgo l'ID del movimento da modificare
    $modificaMovID = isset($_POST['modificaMovID']) ? intval($_POST['modificaMovID']) : 0;
    
    $dataOggi = date('Y-m-d H:i:s');
    $wp_queryMovimento = new WP_Query( array( 'post_type' => 'movimenti', 'p' => $modificaMovID) );
    if ($wp_queryMovimento->have_posts()) {
        while ($wp_queryMovimento->have_posts()) {
            $wp_queryMovimento->the_post();
            $movimentoContenuto = get_the_content();
        }
    }
    // Verifica che l'ID sia valido e che il post esista
    if (!$modificaMovID || get_post_type($modificaMovID) != 'movimenti') {
        echo "<p class='text-center text-danger mb-5 h4'>Errore: movimento non trovato o ID non valido.</p>";
    } else {
        // Raccolgo le variabili POST
        $modificaMovDataInserimento = isset($_POST['modificaMovDataInserimento']) ? sanitize_text_field($_POST['modificaMovDataInserimento']) : '';
        $modificaMovDataFlusso = isset($_POST['modificaMovDataFlusso']) ? sanitize_text_field($_POST['modificaMovDataFlusso']) : '';
        $modificaMovRagSoc = isset($_POST['modificaMovRagSoc']) ? sanitize_text_field($_POST['modificaMovRagSoc']) : '';
        $modificaMovTipo = isset($_POST['modificaMovTipo']) ? sanitize_text_field($_POST['modificaMovTipo']) : '';
        $modificaMovCore = isset($_POST['modificaMovCore']) ? sanitize_text_field($_POST['modificaMovCore']) : '';
        $modificaMovCausale = isset($_POST['modificaMovCausale']) ? sanitize_text_field($_POST['modificaMovCausale']) : '';
        $modificaMovDestinatario = isset($_POST['modificaMovDestinatario']) ? sanitize_text_field($_POST['modificaMovDestinatario']) : '';
        $modificaMovDestinatarioTipo = isset($_POST['modificaMovDestinatarioTipo']) ? sanitize_text_field($_POST['modificaMovDestinatarioTipo']) : '';
        $wp_queryDestinatario = new WP_Query( array( 'post_type' => $modificaMovDestinatarioTipo, 'page_id' => $modificaMovDestinatario) );
        if ($wp_queryDestinatario->have_posts()) {
            while ($wp_queryDestinatario->have_posts()) {
                $wp_queryDestinatario->the_post();
                $destinatarioTitolo = get_the_title();
            }
        }
        $modificaMovStato = isset($_POST['modificaMovStato']) ? sanitize_text_field($_POST['modificaMovStato']) : '';
        $modificaMovTag = isset($_POST['modificaMovTag']) ? sanitize_text_field($_POST['modificaMovTag']) : '';
        $modificaMovVerifica = isset($_POST['modificaMovVerifica']) ? sanitize_text_field($_POST['modificaMovVerifica']) : '';
        $modificaMovImporto = isset($_POST['modificaMovImporto']) ? sanitize_text_field($_POST['modificaMovImporto']) : '';
        $modificaMovImportoCent = isset($_POST['modificaMovImportoCent']) ? sanitize_text_field($_POST['modificaMovImportoCent']) : '';
        $modificaMovTipoIVA = isset($_POST['modificaMovTipoIVA']) ? sanitize_text_field($_POST['modificaMovTipoIVA']) : '';
        $modificaMovIVA = isset($_POST['modificaMovIVA']) ? sanitize_text_field($_POST['modificaMovIVA']) : '';
        $modificaMovNote = isset($_POST['modificaMovNote']) ? sanitize_textarea_field($_POST['modificaMovNote']) : '';
        $modificaMovRicorrente = isset($_POST['modificaMovRicorrente']) ? sanitize_text_field($_POST['modificaMovRicorrente']) : '';
        // Creo un titolo per il movimento basato su data e causale
        $movimentoTitolo = "Movimento del " . $modificaMovDataInserimento;
        if ($modificaMovCausale) {
            $movimentoTitolo .= " - " . $modificaMovCausale;
        }
        $contenuto = $movimentoContenuto . "<p>[$dataOggi] Autore: $my_user (id: $my_user_id) - Data ins.: $modificaMovDataInserimento - Data flusso: $modificaMovDataFlusso - Rag. soc.: $modificaMovRagSoc - Tipo mov.: $modificaMovTipo - Core: $modificaMovCore - Causale: $modificaMovCausale - Destinatario: $destinatarioTitolo (id: $modificaMovDestinatario - tipo: $modificaMovDestinatarioTipo) - Stato mov.: $modificaMovStato - Tag: $modificaMovTag - Verifica: $modificaMovVerifica - Importo: $modificaMovImporto,$modificaMovImportoCent (+ IVA $modificaMovTipoIVA% = $modificaMovIVA) - Note: $modificaMovNote - Rata: $modificaMovRicorrente</p>";
        // Aggiorno il post
        $post_arr = array(
            'ID'           => $modificaMovID,
            'post_title'   => $movimentoTitolo,
            'post_status'  => 'publish',
            'post_type'    => 'movimenti',
            'post_author'  => $my_user_id,
            'post_content' => $contenuto,
        );

        if ($modificaMovDataInserimento && $modificaMovDataInserimento != "" ) {
            $post_id = wp_update_post( $post_arr );
            
            if (!is_wp_error($post_id)) {
                // Aggiorno tutti i metadati
                update_post_meta($modificaMovID, 'movDataInserimento', $modificaMovDataInserimento);
                update_post_meta($modificaMovID, 'movDataFlusso', $modificaMovDataFlusso);
                update_post_meta($modificaMovID, 'movRagSoc', $modificaMovRagSoc);
                update_post_meta($modificaMovID, 'movTipo', $modificaMovTipo);
                update_post_meta($modificaMovID, 'movCore', $modificaMovCore);
                update_post_meta($modificaMovID, 'movCausale', $modificaMovCausale);
                update_post_meta($modificaMovID, 'movDestinatario', $modificaMovDestinatario);
                update_post_meta($modificaMovID, 'movDestinatarioTipo', $modificaMovDestinatarioTipo);
                update_post_meta($modificaMovID, 'movStato', $modificaMovStato);
                update_post_meta($modificaMovID, 'movTag', $modificaMovTag);
                update_post_meta($modificaMovID, 'movVerifica', $modificaMovVerifica);
                update_post_meta($modificaMovID, 'movImporto', $modificaMovImporto);
                update_post_meta($modificaMovID, 'movImportoCent', $modificaMovImportoCent);
                update_post_meta($modificaMovID, 'movTipoIVA', $modificaMovTipoIVA);
                update_post_meta($modificaMovID, 'movIVA', $modificaMovIVA);
                update_post_meta($modificaMovID, 'movNote', $modificaMovNote);
                update_post_meta($modificaMovID, 'movRicorrente', $modificaMovRicorrente);
                echo "<p class='text-center mb-5 h4'>Il movimento <span class='text-black font-600'>$movimentoTitolo</span> è stato modificato con successo!</p>";
            } else {
                echo "<p class='text-center text-danger mb-5 h4'>Errore durante la modifica del movimento:<br>";
                echo $post_id->get_error_message();
                echo "</p>";
            }
        } else {
            echo "<p class='text-center text-danger mb-5 h4'>Movimento non modificato: la data di inserimento è obbligatoria</p>";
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