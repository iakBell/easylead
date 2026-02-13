<?php
/*Template name: cambia titolo formazione*/


// Verifica nonce per sicurezza CSRF
if (!isset($_POST['cambia_titolo_formazione_nonce']) || !wp_verify_nonce($_POST['cambia_titolo_formazione_nonce'], 'cambia_titolo_formazione_action')) {
    wp_die(__('Errore di sicurezza. Riprova.', 'textdomain'));
}

// Verifica che sia una richiesta POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    wp_die(__('Metodo non consentito.', 'textdomain'));
}

// Sanitizzazione e validazione dei dati POST
$formazId = isset($_POST['formazId']) ? intval($_POST['formazId']) : 0;
$modFormazTit = isset($_POST['modFormazTit']) ? sanitize_text_field($_POST['modFormazTit']) : '';

// Validazione dei dati
$errors = array();

if (empty($formazId) || $formazId <= 0) {
    $errors[] = 'ID formazione non valido.';
}

if (empty($modFormazTit)) {
    $errors[] = 'Il nuovo titolo non può essere vuoto.';
} elseif (strlen($modFormazTit) > 200) {
    $errors[] = 'Il titolo non può superare i 200 caratteri.';
}

// Verifica che il post esista e sia di tipo 'formazione'
if ($formazId > 0) {
    $post = get_post($formazId);
    if (!$post || $post->post_type !== 'formazione') {
        $errors[] = 'Formazione non trovata.';
    }
}

get_header('vuoto');
?>

<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Cambia titolo istanza di formazione</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
                <?php if (!empty($errors)): ?>
                    <!-- Mostra errori di validazione -->
                    <div class="alert alert-danger text-center mb-5">
                        <h4>Errore nella validazione:</h4>
                        <ul class="list-unstyled mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo esc_html($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php else: ?>
                    <!-- Processa l'aggiornamento -->
                    <p class="text-center">Cambio titolo all'istanza di formazione...</p>
                    
                    <?php
                    $post_arr = array(
                        'ID' => $formazId,
                        'post_type' => 'formazione',
                        'post_title' => $modFormazTit,
                    );

                    $post_id = wp_update_post($post_arr);
                    
                    if (is_wp_error($post_id)) {
                        echo "<div class='alert alert-danger text-center mb-5'>";
                        echo "<h4>Errore durante l'aggiornamento:</h4>";
                        echo "<p>" . esc_html($post_id->get_error_message()) . "</p>";
                        echo "</div>";
                    } else {
                        echo "<div class='alert alert-success text-center mb-5'>";
                        echo "<h4>Operazione completata con successo!</h4>";
                        echo "<p>Hai cambiato il titolo dell'istanza di formazione in: <strong>" . esc_html($modFormazTit) . "</strong></p>";
                        echo "</div>";
                    }
                    ?>
                <?php endif; ?>
                
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/vedi-formazione/?frm=<?php echo $formazId;?>";
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>