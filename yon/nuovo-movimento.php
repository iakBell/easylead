<?php
/*Template name: nuovo movimento*/
?>
<?php get_header('vuoto');?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0]; ?>

<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Registra nuovo movimento</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
<?php 
// Verifica nonce per sicurezza
if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'nuovo_movimento_action')) {
    echo "<p class='text-center text-danger mb-5 h4'>Errore di sicurezza. Operazione non autorizzata.</p>";
} else {
    // Raccolgo le variabili POST
    $nuovoMovDataInserimento = isset($_POST['nuovoMovDataInserimento']) ? sanitize_text_field($_POST['nuovoMovDataInserimento']) : '';
    $nuovoMovDataFlusso = isset($_POST['nuovoMovDataFlusso']) ? sanitize_text_field($_POST['nuovoMovDataFlusso']) : '';
    $nuovoMovRagSoc = isset($_POST['nuovoMovRagSoc']) ? sanitize_text_field($_POST['nuovoMovRagSoc']) : '';
    $nuovoMovTipo = isset($_POST['nuovoMovTipo']) ? sanitize_text_field($_POST['nuovoMovTipo']) : '';
    $nuovoMovCore = isset($_POST['nuovoMovCore']) ? sanitize_text_field($_POST['nuovoMovCore']) : '';
    $nuovoMovCausale = isset($_POST['nuovoMovCausale']) ? sanitize_text_field($_POST['nuovoMovCausale']) : '';
    $nuovoMovDestinatario = isset($_POST['nuovoMovDestinatario']) ? sanitize_text_field($_POST['nuovoMovDestinatario']) : '';
    $nuovoMovDestinatarioTipo = isset($_POST['nuovoMovDestinatarioTipo']) ? sanitize_text_field($_POST['nuovoMovDestinatarioTipo']) : '';
    $wp_queryDestinatario = new WP_Query( array( 'post_type' => $nuovoMovDestinatarioTipo, 'page_id' => $nuovoMovDestinatario) );
    if ($wp_queryDestinatario->have_posts()) {
        while ($wp_queryDestinatario->have_posts()) {
            $wp_queryDestinatario->the_post();
            $destinatarioTitolo = get_the_title();
        }
    }
    $nuovoMovStato = isset($_POST['nuovoMovStato']) ? sanitize_text_field($_POST['nuovoMovStato']) : '';
    $nuovoMovTag = isset($_POST['nuovoMovTag']) ? sanitize_text_field($_POST['nuovoMovTag']) : '';
    $nuovoMovVerifica = isset($_POST['nuovoMovVerifica']) ? sanitize_text_field($_POST['nuovoMovVerifica']) : '';
    $nuovoMovImporto = isset($_POST['nuovoMovImporto']) ? sanitize_text_field($_POST['nuovoMovImporto']) : '';
    $nuovoMovImportoCent = isset($_POST['nuovoMovImportoCent']) ? sanitize_text_field($_POST['nuovoMovImportoCent']) : '';
    $nuovoMovTipoIVA = isset($_POST['nuovoMovTipoIVA']) ? sanitize_text_field($_POST['nuovoMovTipoIVA']) : '';
    $nuovoMovIVA = isset($_POST['nuovoMovIVA']) ? sanitize_text_field($_POST['nuovoMovIVA']) : '';
    $nuovoMovNote = isset($_POST['nuovoMovNote']) ? sanitize_textarea_field($_POST['nuovoMovNote']) : '';
    $nuovoMovRipete = isset($_POST['nuovoMovRipete']) ? intval(sanitize_text_field($_POST['nuovoMovRipete'])) : 1;
    $nuovoMovFrequenza = isset($_POST['nuovoMovFrequenza']) ? intval(sanitize_text_field($_POST['nuovoMovFrequenza'])) : 1;
    $nuovoMovFattCollegata = isset($_POST['nuovoMovFattCollegata']) ? absint($_POST['nuovoMovFattCollegata']) : '';
    $dataOggi = date('Y-m-d H:i:s');
    // Se nuovoMovRipete è minore di 1, imposta a 1
    if ($nuovoMovRipete < 1 || $nuovoMovRipete == "" || $nuovoMovRipete == null) {
        $nuovoMovRipete = 1;
    }
    if ($nuovoMovRipete >1) {
        // Genera un codice con data/ora + 3 caratteri alfanumerici casuali
        $dataOra = date('YmdHis'); // Formato: YYYYMMDDHHMMSS
        $caratteriCasuali = '';
        $caratteri = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789abcdefghijklmnopqrstuvwxyz';
        for ($j = 0; $j < 3; $j++) {
            $caratteriCasuali .= $caratteri[rand(0, strlen($caratteri) - 1)];
        }
        $movRicCodice = $dataOra . $caratteriCasuali;
    }
    if ($nuovoMovFrequenza < 1 || $nuovoMovFrequenza == "" || $nuovoMovFrequenza == null) {
        $nuovoMovFrequenza = 1;
    }
    if ($nuovoMovDataInserimento && $nuovoMovDataInserimento != "" ) {
        $movimentiCreati = 0;
        $errori = array();
        
        // Ciclo for per creare i movimenti ricorrenti
        for ($i = 0; $i < $nuovoMovRipete; $i++) {
            // Calcola le date per questa iterazione
            $movDataInserimentoCorrente = $nuovoMovDataInserimento;
            $movDataFlussoCorrente = $nuovoMovDataFlusso;
            
            if ($i > 0) {
                // Le date dal form arrivano in formato yyyy-mm-dd, aggiungi $i mesi
                if (!empty($nuovoMovDataInserimento)) {
                    $dataInserimentoTimestamp = strtotime($nuovoMovDataInserimento);
                    $dataInserimentoTimestamp = strtotime('+' . $i * $nuovoMovFrequenza . ' months', $dataInserimentoTimestamp);
                    $movDataInserimentoCorrente = date('Y-m-d', $dataInserimentoTimestamp);
                }
                
                if (!empty($nuovoMovDataFlusso)) {
                    $dataFlussoTimestamp = strtotime($nuovoMovDataFlusso);
                    $dataFlussoTimestamp = strtotime('+' . $i * $nuovoMovFrequenza . ' months', $dataFlussoTimestamp);
                    $movDataFlussoCorrente = date('Y-m-d', $dataFlussoTimestamp);
                }
            }
            
            // Prepara il valore del campo movRipete
            $movRipeteValore = ($i + 1) . " di " . $nuovoMovRipete;
            
            // Creo un titolo per il movimento
            $movimentoTitolo = "Mov. del " . $movDataInserimentoCorrente . " " . ($i + 1) . " di " . $nuovoMovRipete;
            $contenuto = "<p>[$dataOggi] Autore: $my_user (id: $my_user_id) - Data ins.: $movDataInserimentoCorrente - Data flusso: $movDataFlussoCorrente - Rag. soc.: $nuovoMovRagSoc - Tipo mov.: $nuovoMovTipo - Core: $nuovoMovCore - Causale: $nuovoMovCausale - Destinatario: $destinatarioTitolo (id: $nuovoMovDestinatario - tipo: $nuovoMovDestinatarioTipo) - Stato mov.: $nuovoMovStato - Tag: $nuovoMovTag - Verifica: $nuovoMovVerifica - Importo: $nuovoMovImporto,$nuovoMovImportoCent (+ IVA $nuovoMovTipoIVA% = $nuovoMovIVA) - Note: $nuovoMovNote - Rata: $movRipeteValore</p>";
            // echo $contenuto;
            // Prepara l'array meta_input
            $meta_input_array = array(
                'movDataInserimento' => $movDataInserimentoCorrente,
                'movDataFlusso' => $movDataFlussoCorrente,
                'movRagSoc' => $nuovoMovRagSoc,
                'movTipo' => $nuovoMovTipo,
                'movCore' => $nuovoMovCore,
                'movCausale' => $nuovoMovCausale,
                'movDestinatario' => $nuovoMovDestinatario,
                'movDestinatarioTipo' => $nuovoMovDestinatarioTipo,
                'movStato' => $nuovoMovStato,
                'movTag' => $nuovoMovTag,
                'movVerifica' => $nuovoMovVerifica,
                'movImporto' => $nuovoMovImporto,
                'movImportoCent' => $nuovoMovImportoCent,
                'movTipoIVA' => $nuovoMovTipoIVA,
                'movIVA' => $nuovoMovIVA,
                'movNote' => $nuovoMovNote,
                'movRicorrente' => $movRipeteValore,
                'movFattCollegata' => $nuovoMovFattCollegata,
            );
            
            // Aggiungi movRicCodice solo se è stato generato (quando nuovoMovRipete > 1)
            if (isset($movRicCodice)) {
                $meta_input_array['movRicCodice'] = $movRicCodice;
            }
            
            $post_arr = array(
                'post_title'   => $movimentoTitolo,
                'post_status'  => 'publish',
                'post_type' => 'movimenti',
                'post_author'  => $my_user_id,
                'post_content' => $contenuto,
                'meta_input'   => $meta_input_array,
            );
            
            $post_id = wp_insert_post( $post_arr );
            if (!is_wp_error($post_id)) {
                $movimentiCreati++;
            } else {
                $errori[] = "Errore creando movimento " . ($i + 1) . ": " . $post_id->get_error_message();
            }
        }
        
        // Mostra il riepilogo
        if ($movimentiCreati > 0) {
            if ($movimentiCreati == 1) {
                echo "<p class='text-center mb-5 h4'>Il movimento è stato registrato!</p>";
            } else {
                echo "<p class='text-center mb-5 h4'>Sono stati registrati <span class='text-black font-600'>$movimentiCreati movimenti</span>!</p>";
            }
        }
        if (count($errori) > 0) {
            echo "<p class='text-center text-danger mb-3 h5'>Errori durante la registrazione:</p>";
            foreach ($errori as $errore) {
                echo "<p class='text-center text-danger'>$errore</p>";
            }
        }
    } else {
        echo "<p class='text-center text-danger mb-5 h4'>Movimento non registrato: la data di inserimento è obbligatoria</p>";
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