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
    $nuovoMovStato = isset($_POST['nuovoMovStato']) ? sanitize_text_field($_POST['nuovoMovStato']) : '';
    $nuovoMovTag = isset($_POST['nuovoMovTag']) ? sanitize_text_field($_POST['nuovoMovTag']) : '';
    $nuovoMovVerifica = isset($_POST['nuovoMovVerifica']) ? sanitize_text_field($_POST['nuovoMovVerifica']) : '';
    $nuovoMovImporto = isset($_POST['nuovoMovImporto']) ? sanitize_text_field($_POST['nuovoMovImporto']) : '';
    $nuovoMovImportoCent = isset($_POST['nuovoMovImportoCent']) ? sanitize_text_field($_POST['nuovoMovImportoCent']) : '';
    $nuovoMovTipoIVA = isset($_POST['nuovoMovTipoIVA']) ? sanitize_text_field($_POST['nuovoMovTipoIVA']) : '';
    $nuovoMovIVA = isset($_POST['nuovoMovIVA']) ? sanitize_text_field($_POST['nuovoMovIVA']) : '';
    $nuovoMovNote = isset($_POST['nuovoMovNote']) ? sanitize_textarea_field($_POST['nuovoMovNote']) : '';
    $nuovoMovRicorrente = isset($_POST['nuovoMovRicorrente']) ? sanitize_text_field($_POST['nuovoMovRicorrente']) : '';

    // Creo un titolo per il movimento basato su data e causale
    $movimentoTitolo = "Movimento del " . $nuovoMovDataInserimento;
    if ($nuovoMovCausale) {
        $movimentoTitolo .= " - " . $nuovoMovCausale;
    }

    $post_arr = array(
        'post_title'   => $movimentoTitolo,
        'post_status'  => 'publish',
        'post_type' => 'movimenti',
        'post_author'  => $my_user_id,
        'meta_input'   => array(
            'movDataInserimento' => $nuovoMovDataInserimento,
            'movDataFlusso' => $nuovoMovDataFlusso,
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
            'movRicorrente' => $nuovoMovRicorrente,
        )
    );

    if ($nuovoMovDataInserimento && $nuovoMovDataInserimento != "" ) {
        $post_id = wp_insert_post( $post_arr );
        if (!is_wp_error($post_id)) {
            echo "<p class='text-center mb-5 h4'>Il movimento <span class='text-black font-600'>$movimentoTitolo</span> è stato registrato!</p>";
        } else {
            echo "<p class='text-center text-danger mb-5 h4'>Errore durante la registrazione del movimento:<br>";
            echo $post_id->get_error_message();
            echo "</p>";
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
                            location.href = "/elenco-movimenti";
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>

<?php } ?>
<?php get_footer('vuoto');?>