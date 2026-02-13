<?php
/*Template name: aggiungi collaboratore formazione*/

// Verifica che sia una richiesta POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    wp_die('Metodo non consentito', 'Errore', array('response' => 405));
}

// Verifica nonce per sicurezza
if (!isset($_POST['aggiungi_collaboratore_nonce']) || !wp_verify_nonce($_POST['aggiungi_collaboratore_nonce'], 'aggiungi_collaboratore_action')) {
    wp_die('Verifica di sicurezza fallita', 'Errore di sicurezza', array('response' => 403));
}

// Verifica permessi utente
if (!current_user_can('edit_posts')) {
    wp_die('Permessi insufficienti', 'Accesso negato', array('response' => 403));
}

// Sanitizzazione e validazione dei dati in input
$formazId = intval($_POST['formazId']);
$nuovoCollaboratore = sanitize_text_field($_POST['nuovoCollaboratore']);

// Validazione dei dati
if ($formazId <= 0 || empty($nuovoCollaboratore)) {
    wp_die('Dati non validi', 'Errore di validazione', array('response' => 400));
}

// Verifica che il post formazione esista
$post_formazione = get_post($formazId);
if (!$post_formazione || $post_formazione->post_type !== 'formazione') {
    wp_die('Formazione non trovata', 'Errore', array('response' => 404));
}

// Recupera l'elenco attuale dei collaboratori
$formazElencoCollaboratori = get_post_meta($formazId, 'formazElencoCollaboratori', true);

// Verifica se il collaboratore esiste già
$collaboratori_esistenti = array();
if (!empty($formazElencoCollaboratori)) {
    $collaboratori_esistenti = array_map('trim', explode(',', $formazElencoCollaboratori));
}

if (in_array($nuovoCollaboratore, $collaboratori_esistenti)) {
    wp_die('Il collaboratore è già presente in questa formazione', 'Errore di validazione', array('response' => 400));
}

// Aggiunge il nuovo collaboratore
if (!empty($formazElencoCollaboratori)) {
    $formazElencoCollaboratori .= "," . $nuovoCollaboratore;
} else {
    $formazElencoCollaboratori = $nuovoCollaboratore;
}
?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Aggiungi un collaboratore a un'istanza di formazione</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                try {
                    // Aggiorna i metadati del post
                    $updated = update_post_meta($formazId, 'formazElencoCollaboratori', $formazElencoCollaboratori);
                    
                    if ($updated !== false) {
                        echo "<div class='alert alert-success text-center mb-5'>";
                        echo "<h4 class='mb-3'><i class='fas fa-check-circle'></i> Collaboratore aggiunto con successo!</h4>";
                        echo "<p class='mb-2'><strong>Collaboratore:</strong> " . esc_html($nuovoCollaboratore) . "</p>";
                        echo "<p class='mb-0'><strong>Formazione:</strong> " . esc_html($post_formazione->post_title) . "</p>";
                        echo "</div>";
                        
                        // Log dell'operazione
                        error_log("Collaboratore '{$nuovoCollaboratore}' aggiunto alla formazione ID: {$formazId}");
                        
                    } else {
                        echo "<div class='alert alert-danger text-center mb-5'>";
                        echo "<h4 class='mb-3'><i class='fas fa-exclamation-triangle'></i> Errore durante l'aggiornamento</h4>";
                        echo "<p class='mb-0'>Si è verificato un errore durante il salvataggio. Riprova più tardi.</p>";
                        echo "</div>";
                    }
                    
                } catch (Exception $e) {
                    // Log dell'errore
                    error_log('Errore in aggiungi-collaboratore-formazione.php: ' . $e->getMessage());
                    
                    echo "<div class='alert alert-danger text-center mb-5'>";
                    echo "<h4 class='mb-3'><i class='fas fa-exclamation-triangle'></i> Errore interno del server</h4>";
                    echo "<p class='mb-0'>Si è verificato un errore imprevisto. Contatta l'amministratore.</p>";
                    echo "</div>";
                }
                ?>

                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Reindirizzamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo esc_url(get_permalink($formazId) . '?frm=' . $formazId); ?>";
                        }, 2000);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>