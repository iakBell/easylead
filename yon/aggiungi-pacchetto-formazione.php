<?php
/*Template name: aggiungi pacchetto formazione*/
get_header('vuoto');

// Verifica che sia una richiesta POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    wp_die('Metodo non consentito', 'Errore', array('response' => 405));
}

// Verifica nonce per sicurezza
if (!isset($_POST['aggiungi_pacchetto_nonce']) || !wp_verify_nonce($_POST['aggiungi_pacchetto_nonce'], 'aggiungi_pacchetto_action')) {
    wp_die('Verifica di sicurezza fallita', 'Errore di sicurezza', array('response' => 403));
}

if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

    // Sanitizzazione e validazione dei dati in input
    $formazId = intval($_POST['formazId']);
    $cliId = intval($_POST['cliId']);
    $nuovoPaccNome = sanitize_text_field($_POST['nuovoPaccNome']);
    $nuovoPaccSecOre = intval($_POST['nuovoPaccSecOre']);
    $nuovoPaccSecMin = intval($_POST['nuovoPaccSecMin']);
    $nuovoPaccScad = sanitize_text_field($_POST['nuovoPaccScad']);

    // Validazione dei dati
    if ($formazId <= 0 || empty($nuovoPaccNome) || $nuovoPaccSecOre < 0 || $nuovoPaccSecMin < 0) {
        wp_die('Dati non validi. Verificare che tutti i campi siano compilati correttamente.', 'Errore di validazione', array('response' => 400));
    }

    // Verifica che il post formazione esista
    $post_formazione = get_post($formazId);
    if (!$post_formazione || $post_formazione->post_type !== 'formazione') {
        wp_die('Formazione non trovata', 'Errore', array('response' => 404));
    }
    // Recupera i metadati esistenti del pacchetto formazione
    $formazElencoNomePack = get_post_meta($formazId, 'formazElencoNomePack', true);
    $formazElencoSecPack = get_post_meta($formazId, 'formazElencoSecPack', true);
    $formazElencoErogatoPack = get_post_meta($formazId, 'formazElencoErogatoPack', true);
    $formazElencoScadPack = get_post_meta($formazId, 'formazElencoScadPack', true);
    // Calcola il totale dei minuti
    $totMin = $nuovoPaccSecMin + ($nuovoPaccSecOre * 60);
    
    // Verifica se esiste già un pacchetto con lo stesso nome
    if (!empty($formazElencoNomePack)) {
        $pacchetti_esistenti = array_map('trim', explode(',', $formazElencoNomePack));
        if (in_array($nuovoPaccNome, $pacchetti_esistenti)) {
            wp_die('Un pacchetto con questo nome esiste già in questa formazione', 'Errore di validazione', array('response' => 400));
        }
    }
    
    // Aggiunge il nuovo pacchetto
    if (!empty($formazElencoNomePack)) {
        $formazElencoErogatoPack .= ",0";
        $formazElencoNomePack .= "," . $nuovoPaccNome;
        $formazElencoSecPack .= "," . $totMin;
        $formazElencoScadPack .= "," . $nuovoPaccScad;
    } else {
        $formazElencoErogatoPack = "0";
        $formazElencoNomePack = $nuovoPaccNome;
        $formazElencoSecPack = $totMin;
        $formazElencoScadPack = $nuovoPaccScad;
    }
    ?>
    <div class="wrap">
        <div class="container">
            <div class="row">
                <div class="col-12 border-bottom mb-3">
                    <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Aggiungi un pacchetto a un'istanza di formazione</strong></h1>
                </div> 
                <div class="col-12 my-5">
                    <?php
                    // Aggiorna il post con i nuovi metadati
                    $post_arr = array(
                        'ID' => $formazId,
                        'post_status' => 'publish',
                        'post_type' => 'formazione',
                        'meta_input' => array(
                            'formazElencoNomePack' => $formazElencoNomePack,
                            'formazElencoSecPack' => $formazElencoSecPack,
                            'formazElencoErogatoPack' => $formazElencoErogatoPack,
                            'formazElencoScadPack' => $formazElencoScadPack,
                        )
                    );
                    
                    $post_id = wp_update_post($post_arr);
                    
                    if (!is_wp_error($post_id)) {
                        echo "<div class='alert alert-success text-center mb-5'>";
                        echo "<h4 class='mb-3'><i class='fas fa-check-circle'></i> Pacchetto aggiunto con successo!</h4>";
                        echo "<p>Il pacchetto <strong>" . esc_html($nuovoPaccNome) . "</strong> è stato aggiunto alla formazione.</p>";
                        echo "</div>";
                    } else {
                        echo "<div class='alert alert-danger text-center mb-5'>";
                        echo "<h4 class='mb-3'><i class='fas fa-exclamation-triangle'></i> Errore durante l'aggiunta</h4>";
                        echo "<p>Si è verificato un errore: " . esc_html($post_id->get_error_message()) . "</p>";
                        echo "</div>";
                    }
                    ?>

                    <div class="d-flex justify-content-center align-items-center flex-column">
                        <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                        <p class="text-center mt-3">Aggiornamento in corso...</p>
                        <script>
                            setTimeout(function() {
                                location.href = "<?php echo home_url(); ?>/vedi-formazione/?frm=<?php echo $formazId;?>";
                            }, 2000);
                        </script>
                    </div>
                </div> 
            </div>
        </div>
    </div>
<?php 
} else {
    wp_die('Accesso negato. È necessario essere autenticati per accedere a questa pagina.', 'Accesso negato', array('response' => 403));
}
?>
<?php get_footer('vuoto');?>