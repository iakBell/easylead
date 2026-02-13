<?php
/*Template name: nuovo fornitore*/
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
    wp_die('Accesso negato. Non hai i permessi necessari per creare fornitori.');
}

// Verifica che sia una richiesta POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    wp_die('Metodo non consentito.');
}

// Verifica CSRF nonce
if (!isset($_POST['nuovo_fornitore_nonce_field']) || !wp_verify_nonce($_POST['nuovo_fornitore_nonce_field'], 'nuovo_fornitore_nonce')) {
    wp_die('Errore di sicurezza. Token non valido.');
}

// Validazione e sanitizzazione dei dati POST
$fornitoreVisibile = isset($_POST['nuovoFornitoreVisibile']) ? sanitize_text_field($_POST['nuovoFornitoreVisibile']) : 'si';
$fornitoreRagSoc = isset($_POST['nuovoFornitoreRagSoc']) ? sanitize_text_field($_POST['nuovoFornitoreRagSoc']) : '';
$fornitoreSettore = isset($_POST['nuovoFornitoreSettore']) ? sanitize_text_field($_POST['nuovoFornitoreSettore']) : '';
$fornitorePiva = isset($_POST['nuovoFornitorePiva']) ? sanitize_text_field($_POST['nuovoFornitorePiva']) : '';
$fornitoreCf = isset($_POST['nuovoFornitoreCf']) ? sanitize_text_field($_POST['nuovoFornitoreCf']) : '';
$fornitoreCodiceDest = isset($_POST['nuovoFornitoreCodiceDest']) ? sanitize_text_field($_POST['nuovoFornitoreCodiceDest']) : '';
$fornitorePec = isset($_POST['nuovoFornitorePec']) ? sanitize_email($_POST['nuovoFornitorePec']) : '';
$fornitoreNomeRef = isset($_POST['nuovoFornitoreNomeRef']) ? sanitize_text_field($_POST['nuovoFornitoreNomeRef']) : '';
$fornitoreCognomeRef = isset($_POST['nuovoFornitoreCognomeRef']) ? sanitize_text_field($_POST['nuovoFornitoreCognomeRef']) : '';
$fornitoreTelRef = isset($_POST['nuovoFornitoreTelRef']) ? sanitize_text_field($_POST['nuovoFornitoreTelRef']) : '';
$fornitoreEmailRef = isset($_POST['nuovoFornitoreEmailRef']) ? sanitize_email($_POST['nuovoFornitoreEmailRef']) : '';
$fornitoreIndirizzo = isset($_POST['nuovoFornitoreIndirizzo']) ? sanitize_text_field($_POST['nuovoFornitoreIndirizzo']) : '';
$fornitoreCap = isset($_POST['nuovoFornitoreCap']) ? sanitize_text_field($_POST['nuovoFornitoreCap']) : '';
$fornitoreCitta = isset($_POST['nuovoFornitoreCitta']) ? sanitize_text_field($_POST['nuovoFornitoreCitta']) : '';
$fornitoreProv = isset($_POST['nuovoFornitoreProv']) ? sanitize_text_field($_POST['nuovoFornitoreProv']) : '';
$fornitoreTelefoni = isset($_POST['nuovoFornitoreTelefoni']) ? sanitize_text_field($_POST['nuovoFornitoreTelefoni']) : '';
$fornitoreEmails = isset($_POST['nuovoFornitoreEmails']) ? sanitize_text_field($_POST['nuovoFornitoreEmails']) : '';

// Validazione dei campi obbligatori
$errors = array();
if (empty($fornitoreRagSoc)) {
    $errors[] = 'La ragione sociale è obbligatoria.';
}

if (!empty($fornitoreEmailRef) && !is_email($fornitoreEmailRef)) {
    $errors[] = 'L\'email del referente non è valida.';
}

if (!empty($fornitorePec) && !is_email($fornitorePec)) {
    $errors[] = 'La PEC non è valida.';
}

// Se ci sono errori, mostra il messaggio e interrompi
if (!empty($errors)) {
    echo "<div class='wrap'><div class='container-fluid'><div class='row'><div class='col-12 border-bottom mb-3'>";
    echo "<h1 class='text-uppercase py-3 text-center mb-0 pt-4'><strong>Errore nella creazione del fornitore</strong></h1>";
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

// Creazione del post
$post_arr = array(
    'post_title'  => $fornitoreRagSoc,
    'post_status'  => 'publish',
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

$post_new = wp_insert_post( $post_arr );

if (!is_wp_error($post_new)) {
    echo "<div class='wrap'><div class='container-fluid'><div class='row'>";
    echo "<div class='col-12 border-bottom mb-3'>";
    echo "<h1 class='text-uppercase py-3 text-center mb-0 pt-4'><strong>Fornitore creato con successo</strong></h1>";
    echo "</div><div class='col-12 mb-5'>";
    echo "<div class='alert alert-success'>";
    echo "<p class='text-center'>Hai creato il fornitore: <strong>" . esc_html($fornitoreRagSoc) . "</strong></p>";
    echo "</div>";
} else {
    echo "<div class='wrap'><div class='container-fluid'><div class='row'>";
    echo "<div class='col-12 border-bottom mb-3'>";
    echo "<h1 class='text-uppercase py-3 text-center mb-0 pt-4'><strong>Errore nella creazione del fornitore</strong></h1>";
    echo "</div><div class='col-12 mb-5'>";
    echo "<div class='alert alert-danger'>";
    echo "<p class='text-center'>ERRORE! NON è stato possibile creare il fornitore " . esc_html($fornitoreRagSoc) . ". Descrizione dell'errore:<br>";
    echo esc_html($post_new->get_error_message());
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