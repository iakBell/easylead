<?php
/**
 * Template Name: Elimina Cartella S3
 * Elimina una cartella S3 usando post type WordPress (solo se vuota)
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
if (!isset($_POST['elimina_cartella_s3_nonce']) || !wp_verify_nonce($_POST['elimina_cartella_s3_nonce'], 'elimina_cartella_s3_action')) {
    error_log('S3 Drive Error: Verifica nonce fallita');
    wp_die('Verifica di sicurezza fallita');
}

// Carica funzioni helper per cartelle S3
require_once(get_template_directory() . '/includes/s3-cartelle-functions.php');

// Carica S3Manager per verificare se la cartella è vuota
try {
    require_once(get_template_directory() . '/includes/S3Manager.php');
    $s3 = new S3Manager();
} catch (Exception $e) {
    error_log('S3 Drive Error: Impossibile caricare S3Manager - ' . $e->getMessage());
    wp_die('Errore durante il caricamento di S3Manager: ' . $e->getMessage());
}

// Recupera ID cartella (ora è l'ID del post type)
$cartellaID = isset($_POST['eliminaCartellaID']) ? intval($_POST['eliminaCartellaID']) : 0;

if ($cartellaID <= 0) {
    error_log('S3 Drive elimina-cartella-s3.php: ID cartella non valido');
    wp_die('ID cartella non valido');
}

// Verifica che la cartella esista
$cartella_post = get_post($cartellaID);
if (!$cartella_post || $cartella_post->post_type !== 'cartelle' || $cartella_post->post_status !== 'publish') {
    error_log('S3 Drive elimina-cartella-s3.php: Cartella non trovata - ID: ' . $cartellaID);
    wp_die('La cartella selezionata non esiste');
}

$cartellaNome = $cartella_post->post_title;

// Verifica se la cartella è vuota (controlla file S3)
$cartellaPath = get_s3_folder_path($cartellaID);
$files = get_s3_files_by_cartella($cartellaID, $s3);
$numFile = count($files);

// Verifica se ci sono sottocartelle (post con questo come parent)
$sottocartelle = get_posts(array(
    'post_type' => 'cartelle',
    'post_parent' => $cartellaID,
    'post_status' => 'publish',
    'posts_per_page' => 1
));

$numSottocartelle = count($sottocartelle);

if ($numFile > 0 || $numSottocartelle > 0) {
    error_log('S3 Drive elimina-cartella-s3.php: Cartella non vuota - File: ' . $numFile . ', Sottocartelle: ' . $numSottocartelle);
    get_header('vuoto');
    echo '<div class="wrap"><div class="container"><div class="row"><div class="col-12 border-bottom mb-3"><h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Errore</strong></h1></div><div class="col-12 my-5"><p class="text-center text-danger mb-5 h4">La cartella non è vuota. Elimina prima tutti i file e le sottocartelle.</p><div class="d-flex justify-content-center align-items-center flex-column"><i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i><p class="text-center mt-3">Aggiornamento in corso...</p><script>setTimeout(function(){location.href="' . home_url() . '/elenco-drive-s3";},2000);</script></div></div></div></div></div>';
    get_footer('vuoto');
    exit;
}

// Elimina il post WordPress
$delete_result = wp_delete_post($cartellaID, true); // true = force delete (bypass trash)

if (!$delete_result) {
    error_log('S3 Drive elimina-cartella-s3.php: Errore durante l\'eliminazione del post - ID: ' . $cartellaID);
    get_header('vuoto');
    echo '<div class="wrap"><div class="container"><div class="row"><div class="col-12 border-bottom mb-3"><h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Errore</strong></h1></div><div class="col-12 my-5"><p class="text-center text-danger mb-5 h4">Errore durante l\'eliminazione della cartella</p><div class="d-flex justify-content-center align-items-center flex-column"><i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i><p class="text-center mt-3">Aggiornamento in corso...</p><script>setTimeout(function(){location.href="' . home_url() . '/elenco-drive-s3";},2000);</script></div></div></div></div></div>';
    get_footer('vuoto');
    exit;
}

// Log dell'operazione
if (function_exists('write_log')) {
    write_log('Cartella S3 eliminata (post type): ' . $cartellaNome . ' (ID: ' . $cartellaID . ') da utente ' . get_current_user_id());
}

// Mostra la pagina di risultato
get_header('vuoto');
?>

<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Elimina cartella S3</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center mb-5 h4">La cartella <span class="text-black font-600"><?php echo esc_html($cartellaNome); ?></span> è stata eliminata con successo</p>
                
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
