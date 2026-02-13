<?php
/*Template name: modifica settings mov*/
?>
<?php get_header('vuoto');?>
    
<?php 
// Verifica sicurezza CSRF
if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'modifica_settings_mov_action')) {
    wp_die('Errore di sicurezza: richiesta non valida. <a href="'.home_url().'/elenco-movimenti">Torna all\'elenco movimenti</a>');
}

// Verifica che sia una richiesta POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    wp_die('Metodo non consentito. <a href="'.home_url().'/elenco-movimenti">Torna all\'elenco movimenti</a>');
}

// Sanitizzazione e validazione input
$settingsMovId = isset($_POST['settingsMovId']) ? intval($_POST['settingsMovId']) : 0;

// Verifica se il post esiste
$post_exists = false;
$existing_post = null;
if ($settingsMovId > 0) {
    $existing_post = get_post($settingsMovId);
    if ($existing_post && $existing_post->post_type === 'settings') {
        $post_exists = true;
    }
}

$settingsMovVerifiche = isset($_POST['settingsMovVerifiche']) ? sanitize_textarea_field($_POST['settingsMovVerifiche']) : '';
$settingsMovStati = isset($_POST['settingsMovStati']) ? sanitize_textarea_field($_POST['settingsMovStati']) : '';
$settingsMovTags = isset($_POST['settingsMovTags']) ? sanitize_textarea_field($_POST['settingsMovTags']) : '';
$settingsMovCore = isset($_POST['settingsMovCore']) ? sanitize_textarea_field($_POST['settingsMovCore']) : '';
$settingsMovTipo = isset($_POST['settingsMovTipo']) ? sanitize_textarea_field($_POST['settingsMovTipo']) : '';

// Converti textarea in array e rimuovi righe vuote
$settingsMovVerificheArray = array_filter(array_map('trim', explode("\n", $settingsMovVerifiche)));
$settingsMovStatiArray = array_filter(array_map('trim', explode("\n", $settingsMovStati)));
$settingsMovTagsArray = array_filter(array_map('trim', explode("\n", $settingsMovTags)));
$settingsMovCoreArray = array_filter(array_map('trim', explode("\n", $settingsMovCore)));
$settingsMovTipoArray = array_filter(array_map('trim', explode("\n", $settingsMovTipo)));

// Verifica se il settings è "movimenti" (creazione o modifica)
$isMovimentiSettings = false;
if ($post_exists && $existing_post) {
    if (strtolower(trim($existing_post->post_title)) === 'movimenti') {
        $isMovimentiSettings = true;
    }
} else {
    // Se stiamo creando un nuovo settings, verifica se il titolo sarà "movimenti"
    $isMovimentiSettings = true; // Assumiamo che se non esiste, stiamo creando "movimenti"
}

// Se è il settings "movimenti", verifica che "Entrata" e "Uscita" siano presenti
if ($isMovimentiSettings) {
    // Converte l'array in lowercase per il confronto (case-insensitive)
    $settingsMovTipoArrayLower = array_map('strtolower', $settingsMovTipoArray);
    
    // Verifica e aggiungi "Entrata" se manca
    if (!in_array('entrata', $settingsMovTipoArrayLower)) {
        $settingsMovTipoArray[] = 'Entrata';
    }
    
    // Verifica e aggiungi "Uscita" se manca
    if (!in_array('uscita', $settingsMovTipoArrayLower)) {
        $settingsMovTipoArray[] = 'Uscita';
    }
}

// Converti array in stringhe con separatore
$settingsMovVerifiche = implode("|", $settingsMovVerificheArray);
$settingsMovStati = implode("|", $settingsMovStatiArray);
$settingsMovTags = implode("|", $settingsMovTagsArray);
$settingsMovCore = implode("|", $settingsMovCoreArray);
$settingsMovTipo = implode("|", $settingsMovTipoArray);
?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifico settings movimenti</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                if ($post_exists) {
                    // Aggiorna il post esistente
                    $post_arr = array(
                        'ID'   => $settingsMovId,
                        'post_status'  => 'publish',
                        'post_type' => 'settings',
                        'meta_input' => array(
                            'elencoVerificheMov' => $settingsMovVerifiche,
                            'elencoStatiMov' => $settingsMovStati,
                            'elencoTagMov' => $settingsMovTags,
                            'elencoCoreMov' => $settingsMovCore,
                            'elencoTipoMov' => $settingsMovTipo,
                        )
                    );        
                    $post_id = wp_update_post( $post_arr );
                    
                    if (!is_wp_error($post_id)) {
                        echo "<p class='text-center mb-5 h4'>Il settings movimenti è stato aggiornato</p>";
                    } else {
                        echo "<p class='text-center mt-3'>Errore: settings movimenti NON modificato, torno alla scheda settings movimenti...</p>";
                        echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                        echo $post_id->get_error_message();
                        echo "</p>";
                    }
                } else {
                    // Crea un nuovo post
                    $post_arr = array(
                        'post_title'   => 'movimenti',
                        'post_status'  => 'publish',
                        'post_type' => 'settings',
                        'meta_input' => array(
                            'elencoVerificheMov' => $settingsMovVerifiche,
                            'elencoStatiMov' => $settingsMovStati,
                            'elencoTagMov' => $settingsMovTags,
                            'elencoCoreMov' => $settingsMovCore,
                            'elencoTipoMov' => $settingsMovTipo,
                        )
                    );        
                    $post_id = wp_insert_post( $post_arr );
                    
                    if (!is_wp_error($post_id)) {
                        echo "<p class='text-center mb-5 h4'>Il settings movimenti è stato creato</p>";
                    } else {
                        echo "<p class='text-center mt-3'>Errore: settings movimenti NON creato, torno alla scheda settings movimenti...</p>";
                        echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                        echo $post_id->get_error_message();
                        echo "</p>";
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
<?php get_footer('vuoto');?>