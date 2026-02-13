<?php
/*Template name: condividi messaggio*/

// Include WordPress bootstrap
require_once( dirname(__FILE__) . '/../../../wp-load.php' );

// Verifica che sia una richiesta POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    wp_die('Metodo non consentito', 'Errore', array('response' => 405));
}

// Verifica autenticazione utente
if (!is_user_logged_in()) {
    wp_die('Accesso richiesto', 'Errore', array('response' => 401));
}

// Verifica nonce per CSRF protection
if (!isset($_POST['_wpnonce']) || !wp_verify_nonce($_POST['_wpnonce'], 'condividi_messaggio_nonce')) {
    wp_die('Token di sicurezza non valido', 'Errore', array('response' => 403));
}

// Validazione e sanitizzazione dei dati in input
$messaggio = isset($_POST['testoMsgDaCondividere']) ? sanitize_textarea_field($_POST['testoMsgDaCondividere']) : '';
$emailDestinatario = isset($_POST['destinatarioEmailMsgCondividi']) ? sanitize_email($_POST['destinatarioEmailMsgCondividi']) : '';
$risorsaId = isset($_POST['risorsaId']) ? intval($_POST['risorsaId']) : 0;
$modRisorsaTit = isset($_POST['modRisorsaTit']) ? sanitize_text_field($_POST['modRisorsaTit']) : '';

// Validazione email destinatario
if (!is_email($emailDestinatario)) {
    wp_die('Indirizzo email non valido', 'Errore', array('response' => 400));
}

// Validazione ID risorsa
if ($risorsaId <= 0) {
    wp_die('ID risorsa non valido', 'Errore', array('response' => 400));
}

// Validazione messaggio
if (empty($messaggio)) {
    wp_die('Messaggio vuoto', 'Errore', array('response' => 400));
}

// Log dell'operazione per audit
error_log('Condivisione messaggio da utente ID ' . get_current_user_id() . ' a ' . $emailDestinatario . ' per risorsa ID ' . $risorsaId);

?>
    <?php get_header('vuoto');?>
<div class="wrap">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Condividi messaggio</strong></h1>
            </div> 
            <div class="col-12 mb-5">
                <p class="text-center h4 mb-5"><strong>Esito:</strong></p>
                
                <?php
                require_once( get_template_directory() .'/EmailManager.php');
                
                $oggettoG = "Easy Digital CRM: notifica condivisione messaggio";
                $emailHelperG = new EmailManager();
                $emailHelperG->TestEmail($oggettoG, $emailDestinatario, $messaggio);
                // Il metodo TestEmail gestisce già l'output, non serve controllare il risultato
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/risorsa?rsr=<?php echo esc_js($risorsaId); ?>";
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>



<?php get_footer('vuoto');?>