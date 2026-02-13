<?php
/*Template name: modifica fornitore*/
?>
<?php get_header('vuoto');?>

<?php 
// Verifica che l'utente sia loggato
if (!is_user_logged_in()) {
    wp_redirect('/wp-login.php');
    exit;
}

// Verifica che l'utente abbia i permessi necessari
global $current_user;
$ruolo = $current_user->roles[0];
if ($ruolo != "gestore" && $ruolo != "amministrazione" && $ruolo != "administrator") {
    wp_die('Accesso negato. Non hai i permessi necessari per modificare fornitori.');
}

// Verifica che sia una richiesta POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    wp_die('Metodo non consentito.');
}

// Verifica CSRF nonce
if (!isset($_POST['modifica_fornitore_nonce_field']) || !wp_verify_nonce($_POST['modifica_fornitore_nonce_field'], 'modifica_fornitore_nonce')) {
    wp_die('Errore di sicurezza. Token non valido.');
}

// Validazione e sanitizzazione dei dati POST
$fornitoreId = isset($_POST['fornitoreId']) ? intval($_POST['fornitoreId']) : 0;
$fornitoreVisibile = isset($_POST['modFornitoreVisibile']) ? sanitize_text_field($_POST['modFornitoreVisibile']) : 'si';
$fornitoreRagSoc = isset($_POST['modFornitoreRagSoc']) ? sanitize_text_field($_POST['modFornitoreRagSoc']) : '';
$fornitoreSettore = isset($_POST['modFornitoreSettore']) ? sanitize_text_field($_POST['modFornitoreSettore']) : '';
$fornitorePiva = isset($_POST['modFornitorePiva']) ? sanitize_text_field($_POST['modFornitorePiva']) : '';
$fornitoreCf = isset($_POST['modFornitoreCf']) ? sanitize_text_field($_POST['modFornitoreCf']) : '';
$fornitoreCodiceDest = isset($_POST['modFornitoreCodiceDest']) ? sanitize_text_field($_POST['modFornitoreCodiceDest']) : '';
$fornitorePec = isset($_POST['modFornitorePec']) ? sanitize_email($_POST['modFornitorePec']) : '';
$fornitoreNomeRef = isset($_POST['modFornitoreNomeRef']) ? sanitize_text_field($_POST['modFornitoreNomeRef']) : '';
$fornitoreCognomeRef = isset($_POST['modFornitoreCognomeRef']) ? sanitize_text_field($_POST['modFornitoreCognomeRef']) : '';
$fornitoreTelRef = isset($_POST['modFornitoreTelRef']) ? sanitize_text_field($_POST['modFornitoreTelRef']) : '';
$fornitoreEmailRef = isset($_POST['modFornitoreEmailRef']) ? sanitize_email($_POST['modFornitoreEmailRef']) : '';
$fornitoreIndirizzo = isset($_POST['modFornitoreIndirizzo']) ? sanitize_text_field($_POST['modFornitoreIndirizzo']) : '';
$fornitoreCap = isset($_POST['modFornitoreCap']) ? sanitize_text_field($_POST['modFornitoreCap']) : '';
$fornitoreCitta = isset($_POST['modFornitoreCitta']) ? sanitize_text_field($_POST['modFornitoreCitta']) : '';
$fornitoreProv = isset($_POST['modFornitoreProv']) ? sanitize_text_field($_POST['modFornitoreProv']) : '';
$fornitoreTelefoni = isset($_POST['modFornitoreTelefoni']) ? sanitize_text_field($_POST['modFornitoreTelefoni']) : '';
$fornitoreEmails = isset($_POST['modFornitoreEmails']) ? sanitize_text_field($_POST['modFornitoreEmails']) : '';

// Validazione dei campi obbligatori
$errors = array();
if (empty($fornitoreId) || $fornitoreId <= 0) {
    $errors[] = 'ID fornitore non valido.';
}

if (empty($fornitoreRagSoc)) {
    $errors[] = 'La ragione sociale è obbligatoria.';
}

if (!empty($fornitoreEmailRef) && !is_email($fornitoreEmailRef)) {
    $errors[] = 'L\'email del referente non è valida.';
}

if (!empty($fornitorePec) && !is_email($fornitorePec)) {
    $errors[] = 'La PEC non è valida.';
}

// Verifica che il fornitore esista
if ($fornitoreId > 0) {
    $fornitore_post = get_post($fornitoreId);
    if (!$fornitore_post || $fornitore_post->post_type !== 'fornitori') {
        $errors[] = 'Il fornitore specificato non esiste.';
    }
}

// Se ci sono errori, mostra il messaggio e interrompi
if (!empty($errors)) {
    echo "<div class='wrap'><div class='container-fluid'><div class='row'><div class='col-12 border-bottom mb-3'>";
    echo "<h1 class='text-uppercase py-3 text-center mb-0 pt-4'><strong>Errore nella modifica del fornitore</strong></h1>";
    echo "</div><div class='col-12 mb-5'>";
    echo "<div class='alert alert-danger'>";
    echo "<h4>Si sono verificati i seguenti errori:</h4><ul>";
    foreach ($errors as $error) {
        echo "<li>" . esc_html($error) . "</li>";
    }
    echo "</ul></div>";
    echo "<div class='d-flex justify-content-center align-items-center flex-column'>";
    echo "<i class='ph-fill ph-warning font-60 text-rosso'></i>";
    echo "<p class='text-center mt-3'>Torna indietro per correggere gli errori...</p>";
    echo "<script>setTimeout(function() { location.href = '".home_url()."/elenco-fornitori'; }, 3000);</script>";
    echo "</div></div></div></div></div>";
    get_footer('vuoto');
    exit;
}

// Aggiornamento del post
$post_arr = array(
    'ID' => $fornitoreId,
    'post_title' => $fornitoreRagSoc,
    'post_status' => 'publish',
    'post_type' => 'fornitori',
    'meta_input' => array(
        'fornitoreVisibile' => $fornitoreVisibile,
        'fornitoreSettore' => $fornitoreSettore,
        'fornitorePiva' => $fornitorePiva,
        'fornitoreCf' => $fornitoreCf,
        'fornitoreCodiceDest' => $fornitoreCodiceDest,
        'fornitorePec' => $fornitorePec,
        'fornitoreNomeRef' => $fornitoreNomeRef,
        'fornitoreCognomeRef' => $fornitoreCognomeRef,
        'fornitoreTelRef' => $fornitoreTelRef,
        'fornitoreEmailRef' => $fornitoreEmailRef,
        'fornitoreIndirizzo' => $fornitoreIndirizzo,
        'fornitoreCap' => $fornitoreCap,
        'fornitoreCitta' => $fornitoreCitta,
        'fornitoreProv' => $fornitoreProv,
        'fornitoreTelefoni' => $fornitoreTelefoni,
        'fornitoreEmails' => $fornitoreEmails,
    )
);

$post_updated = wp_update_post( $post_arr );

if (!is_wp_error($post_updated) && $post_updated !== 0) {
    echo "<div class='wrap'><div class='container-fluid'><div class='row'>";
    echo "<div class='col-12 border-bottom mb-3'>";
    echo "<h1 class='text-uppercase py-3 text-center mb-0 pt-4'><strong>Fornitore modificato con successo</strong></h1>";
    echo "</div><div class='col-12 mb-5'>";
    echo "<div class='alert alert-success'>";
    echo "<p class='text-center'>Hai modificato il fornitore: <strong>" . esc_html($fornitoreRagSoc) . "</strong></p>";
    echo "</div>";
} else {
    echo "<div class='wrap'><div class='container-fluid'><div class='row'>";
    echo "<div class='col-12 border-bottom mb-3'>";
    echo "<h1 class='text-uppercase py-3 text-center mb-0 pt-4'><strong>Errore nella modifica del fornitore</strong></h1>";
    echo "</div><div class='col-12 mb-5'>";
    echo "<div class='alert alert-danger'>";
    echo "<p class='text-center'>ERRORE! NON è stato possibile modificare il fornitore " . esc_html($fornitoreRagSoc) . ". Descrizione dell'errore:<br>";
    if (is_wp_error($post_updated)) {
        echo esc_html($post_updated->get_error_message());
    } else {
        echo "Errore sconosciuto durante l'aggiornamento.";
    }
    echo "</p></div>";
}
?>
                </div></div></div></div></div>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/elenco-fornitori";
                        }, 2500);
                    </script>
                </div>
                
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>