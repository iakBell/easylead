<?php
/**
 * Template Name: Modifica Cartella S3
 * Modifica nome e descrizione di una cartella S3 usando post type WordPress
 */

// Carica WordPress
$wp_load_path = dirname(__FILE__) . '/../../../../wp-load.php';
if (!file_exists($wp_load_path)) {
    $wp_load_path = dirname(__FILE__) . '/../../../wp-load.php';
}
if (file_exists($wp_load_path)) {
    require_once($wp_load_path);
} else {
    error_log('S3 Drive Error: wp-load.php non trovato');
    wp_die('Errore di configurazione: WordPress non trovato');
}

// Verifica che WordPress sia caricato
if (!function_exists('is_user_logged_in')) {
    error_log('S3 Drive Error: WordPress non caricato correttamente');
    wp_die('Errore: WordPress non caricato correttamente');
}

// Verifica utente loggato
if (!is_user_logged_in()) {
    wp_redirect(home_url('/wp-login.php'));
    exit;
}

// Verifica nonce
if (!isset($_POST['modifica_cartella_s3_nonce']) || !wp_verify_nonce($_POST['modifica_cartella_s3_nonce'], 'modifica_cartella_s3_action')) {
    error_log('S3 Drive Error: Verifica nonce fallita');
    wp_die('Verifica di sicurezza fallita');
}

// Carica funzioni helper per cartelle S3
require_once(get_template_directory() . '/includes/s3-cartelle-functions.php');

// Recupera dati - ora usa l'ID del post type "cartelle"
$cartellaID = isset($_POST['rinominaCartellaID']) ? intval($_POST['rinominaCartellaID']) : 0;
$cartellaNomeNuovo = isset($_POST['rinominaCartellaNome']) ? trim(sanitize_text_field($_POST['rinominaCartellaNome'])) : '';
$cartellaDescr = isset($_POST['rinominaCartellaDescr']) ? sanitize_textarea_field($_POST['rinominaCartellaDescr']) : '';

// Verifica che la cartella esista
if ($cartellaID <= 0 || empty($cartellaNomeNuovo)) {
    error_log('S3 Drive Modifica: ERRORE - ID cartella o nome mancante');
    get_header('vuoto');
    echo '<div class="wrap"><div class="container"><div class="row"><div class="col-12 border-bottom mb-3"><h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Errore</strong></h1></div><div class="col-12 my-5"><p class="text-center text-danger mb-5 h4">Il nome della cartella è obbligatorio</p><div class="d-flex justify-content-center align-items-center flex-column"><i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i><p class="text-center mt-3">Aggiornamento in corso...</p><script>setTimeout(function(){location.href="' . home_url() . '/elenco-drive-s3";},2000);</script></div></div></div></div></div>';
    get_footer('vuoto');
    exit;
}

// Verifica che la cartella esista
$cartella_post = get_post($cartellaID);
if (!$cartella_post || $cartella_post->post_type !== 'cartelle' || $cartella_post->post_status !== 'publish') {
    error_log('S3 Drive Modifica: Cartella non trovata - ID: ' . $cartellaID);
    get_header('vuoto');
    echo '<div class="wrap"><div class="container"><div class="row"><div class="col-12 border-bottom mb-3"><h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Errore</strong></h1></div><div class="col-12 my-5"><p class="text-center text-danger mb-5 h4">La cartella selezionata non esiste</p><div class="d-flex justify-content-center align-items-center flex-column"><i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i><p class="text-center mt-3">Aggiornamento in corso...</p><script>setTimeout(function(){location.href="' . home_url() . '/elenco-drive-s3";},2000);</script></div></div></div></div></div>';
    get_footer('vuoto');
    exit;
}

$cartellaNomeVecchio = $cartella_post->post_title;

// Verifica se il nome è cambiato
$nomeCambiato = ($cartellaNomeVecchio !== $cartellaNomeNuovo);

// Aggiorna il post
$post_data = array(
    'ID' => $cartellaID,
    'post_title' => $cartellaNomeNuovo,
    'post_excerpt' => $cartellaDescr
);

$update_result = wp_update_post($post_data);

if (is_wp_error($update_result)) {
    error_log('S3 Drive Modifica: Errore durante l\'aggiornamento del post - ' . $update_result->get_error_message());
    get_header('vuoto');
    echo '<div class="wrap"><div class="container"><div class="row"><div class="col-12 border-bottom mb-3"><h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Errore</strong></h1></div><div class="col-12 my-5"><p class="text-center text-danger mb-5 h4">Errore durante la modifica della cartella</p><div class="d-flex justify-content-center align-items-center flex-column"><i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i><p class="text-center mt-3">Aggiornamento in corso...</p><script>setTimeout(function(){location.href="' . home_url() . '/elenco-drive-s3";},2000);</script></div></div></div></div></div>';
    get_footer('vuoto');
    exit;
}

// Aggiorna lo slug S3 se il nome è cambiato
if ($nomeCambiato) {
    // Genera nuovo slug
    $nuovo_slug = get_s3_folder_slug($cartellaID);
    // Il meta field viene aggiornato automaticamente da get_s3_folder_slug se necessario
}

// Log dell'operazione
if (function_exists('write_log')) {
    if ($nomeCambiato) {
        write_log('Cartella S3 rinominata (post type): ' . $cartellaNomeVecchio . ' -> ' . $cartellaNomeNuovo . ' (ID: ' . $cartellaID . ') da utente ' . get_current_user_id());
    } else {
        write_log('Cartella S3 modificata (post type): ' . $cartellaNomeNuovo . ' (ID: ' . $cartellaID . ') da utente ' . get_current_user_id());
    }
}

// Messaggio di successo
if ($nomeCambiato) {
    $message = 'La cartella <span class="text-black font-600">' . esc_html($cartellaNomeVecchio) . '</span> è stata rinominata in <span class="text-black font-600">' . esc_html($cartellaNomeNuovo) . '</span>';
} else {
    $message = 'La cartella <span class="text-black font-600">' . esc_html($cartellaNomeNuovo) . '</span> è stata modificata';
}

// Mostra la pagina di risultato
get_header('vuoto');
?>

<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica cartella S3</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center mb-5 h4"><?php echo $message; ?></p>
                
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/elenco-drive-s3";
                        }, 2000);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>

<?php 
get_footer('vuoto');
exit;
