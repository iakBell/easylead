<?php
/*Template name: modifica lead*/
?>
    <?php get_header('vuoto');?>
<div class="wrap">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica lead</strong></h1>
            </div> 
            <div class="col-12 mb-5">
                <p class="text-center"><strong>Esito:</strong></p>
                
<?php 
// INIZIO PROPOSTA DI CURSOR
if ( ! is_user_logged_in() ) { echo "<p class='text-center text-danger mb-5 h4'>Accesso negato.</p>"; exit; }
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ( $method !== 'POST' ) { echo "<p class='text-center text-danger mb-5 h4'>Richiesta non valida.</p>"; exit; }
if ( empty($_POST['modifica_lead_nonce']) || ! wp_verify_nonce( $_POST['modifica_lead_nonce'], 'modifica_lead_action' ) ) {
    echo "<p class='text-center text-danger mb-5 h4'>Verifica sicurezza non riuscita.</p>"; exit;
}

$idModificaLead = isset($_POST['idModificaLead']) ? intval($_POST['idModificaLead']) : 0;
$statoModificaLead = isset($_POST['statoModificaLead']) ? sanitize_text_field($_POST['statoModificaLead']) : '';
$campagnaModificaLead = isset($_POST['campagnaModificaLead']) ? intval($_POST['campagnaModificaLead']) : 0;
$titoloModificaLead = isset($_POST['titoloModificaLead']) ? sanitize_text_field($_POST['titoloModificaLead']) : '';
$nomeCliModificaLead = isset($_POST['nomeCliModificaLead']) ? sanitize_text_field($_POST['nomeCliModificaLead']) : '';
$cognomeCliModificaLead = isset($_POST['cognomeCliModificaLead']) ? sanitize_text_field($_POST['cognomeCliModificaLead']) : '';
$indirizzoCliModificaLead = isset($_POST['indirizzoCliModificaLead']) ? sanitize_text_field($_POST['indirizzoCliModificaLead']) : '';
$cittaCliModificaLead = isset($_POST['cittaCliModificaLead']) ? sanitize_text_field($_POST['cittaCliModificaLead']) : '';
$provCliModificaLead = isset($_POST['provCliModificaLead']) ? sanitize_text_field($_POST['provCliModificaLead']) : '';
$capCliModificaLead = isset($_POST['capCliModificaLead']) ? sanitize_text_field($_POST['capCliModificaLead']) : '';
$telCliModificaLead = isset($_POST['telCliModificaLead']) ? sanitize_text_field($_POST['telCliModificaLead']) : '';
$emailCliModificaLead = isset($_POST['emailCliModificaLead']) ? sanitize_email($_POST['emailCliModificaLead']) : '';
$cfCliModificaLead = isset($_POST['cfCliModificaLead']) ? sanitize_text_field($_POST['cfCliModificaLead']) : '';
$CodiceDestinatarioModificaLead = isset($_POST['CodiceDestinatarioModificaLead']) ? sanitize_text_field($_POST['CodiceDestinatarioModificaLead']) : '';
$PECModificaLead = isset($_POST['PECModificaLead']) ? sanitize_email($_POST['PECModificaLead']) : '';
$nomeAziendaModificaLead = isset($_POST['nomeAziendaModificaLead']) ? sanitize_text_field($_POST['nomeAziendaModificaLead']) : '';
$settoreAziendaModificaLead = isset($_POST['settoreAziendaModificaLead']) ? sanitize_text_field($_POST['settoreAziendaModificaLead']) : '';
$ivaAziendaModificaLead = isset($_POST['ivaAziendaModificaLead']) ? sanitize_text_field($_POST['ivaAziendaModificaLead']) : '';
$indirizzoAziendaModificaLeadAzienda = isset($_POST['indirizzoAziendaModificaLeadAzienda']) ? sanitize_text_field($_POST['indirizzoAziendaModificaLeadAzienda']) : '';
$cittaAziendaModificaLeadAzienda = isset($_POST['cittaAziendaModificaLeadAzienda']) ? sanitize_text_field($_POST['cittaAziendaModificaLeadAzienda']) : '';
$provAziendaModificaLeadAzienda = isset($_POST['provAziendaModificaLeadAzienda']) ? sanitize_text_field($_POST['provAziendaModificaLeadAzienda']) : '';
$capAziendaModificaLeadAzienda = isset($_POST['capAziendaModificaLeadAzienda']) ? sanitize_text_field($_POST['capAziendaModificaLeadAzienda']) : '';
$noteAziendaModificaLead = isset($_POST['noteAziendaModificaLead']) ? sanitize_textarea_field($_POST['noteAziendaModificaLead']) : '';
// FINE PROPOSTA DI CURSOR

$post_arr = array(
    'ID'   => $idModificaLead,
    'post_title'  => $titoloModificaLead,
    'post_status'  => 'publish',
    'post_type' => 'leads',
	'meta_input' => array(
        'nomeCliente' => $nomeCliModificaLead,
        'cognomeCliente' => $cognomeCliModificaLead,
        'indirizzoCliente' => $indirizzoCliModificaLead,
        'cittaCliente' => $cittaCliModificaLead,
        'provCliente' => $provCliModificaLead,
        'capCliente' => $capCliModificaLead,
        'telCliente' => $telCliModificaLead,
        'emailCliente' => $emailCliModificaLead,
        'cfCliente' => $cfCliModificaLead,
        'codDestCliente' => $CodiceDestinatarioModificaLead,
        'pecCliente' => $PECModificaLead,
        'ivaAziendaCliente' => $ivaAziendaModificaLead,
        'nomeAziendaCliente' => $nomeAziendaModificaLead,
        'settoreAziendaCliente' => $settoreAziendaModificaLead,
        'indirizzoAziendaCliente' => $indirizzoAziendaModificaLeadAzienda,
        'cittaAziendaCliente' => $cittaAziendaModificaLeadAzienda,
        'provAziendaCliente' => $provAziendaModificaLeadAzienda,
        'capAziendaCliente' => $capAziendaModificaLeadAzienda,
        'noteLead' => $noteAziendaModificaLead,
        'campagnaLeadID' => $campagnaModificaLead,
        )
    );?>

<?php
$post_upd = wp_update_post( $post_arr );


if (!is_wp_error($post_upd)) {
    echo "<p class='text-center'>Hai modificato il lead: $titoloModificaLead</p>";
} else {
    echo "<p class='text-center'>ERRORE! NON è stato possibile modificare il Lead '$titoloModificaLead'. Descrizione dell'errore:<br>";
    echo $post_upd->get_error_message();
    echo "</p>";
}
?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/elenco-leads?camp=<?php echo $campagnaModificaLead;?>";
                        }, 3000);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>