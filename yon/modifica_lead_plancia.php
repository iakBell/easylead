<?php
/*Template name: modifica lead plancia*/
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
$idModificaLead = $_POST['idModificaLead'];
$statoModificaLead = $_POST['statoModificaLead'];
$campagnaModificaLead = $_POST['campagnaModificaLead'];
$campagnaIdModificaLead = $_POST['campagnaIdModificaLead'];
$titoloModificaLead = $_POST['titoloModificaLead'];
$nomeCliModificaLead = $_POST['nomeCliModificaLead'];
$cognomeCliModificaLead = $_POST['cognomeCliModificaLead'];
$indirizzoCliModificaLead = $_POST['indirizzoCliModificaLead'];
$cittaCliModificaLead = $_POST['cittaCliModificaLead'];
$provCliModificaLead = $_POST['provCliModificaLead'];
$capCliModificaLead = $_POST['capCliModificaLead'];
$telCliModificaLead = $_POST['telCliModificaLead'];
$emailCliModificaLead = $_POST['emailCliModificaLead'];
$cfCliModificaLead = $_POST['cfCliModificaLead'];
$nomeAziendaModificaLead = $_POST['nomeAziendaModificaLead'];
$settoreAziendaModificaLead = $_POST['settoreAziendaModificaLead'];
$ivaAziendaModificaLead = $_POST['ivaAziendaModificaLead'];
$indirizzoAziendaModificaLeadAzienda = $_POST['indirizzoAziendaModificaLeadAzienda'];
$cittaAziendaModificaLeadAzienda = $_POST['cittaAziendaModificaLeadAzienda'];
$provAziendaModificaLeadAzienda = $_POST['provAziendaModificaLeadAzienda'];
$capAziendaModificaLeadAzienda = $_POST['capAziendaModificaLeadAzienda'];
$notaGestoreMod = $_POST['notaGestoreMod'];

echo $campagnaIdModificaLead;

$post_arr = array(
    'ID'   => $idModificaLead,
    'post_title'  => $titoloModificaLead,
    'post_status'  => 'publish',
    'post_type' => 'leads',
	'meta_input' => array(
        'campagnaLeadID' => $campagnaIdModificaLead,
        'nomeCliente' => $nomeCliModificaLead,
        'cognomeCliente' => $cognomeCliModificaLead,
        'indirizzoCliente' => $indirizzoCliModificaLead,
        'cittaCliente' => $cittaCliModificaLead,
        'provCliente' => $provCliModificaLead,
        'capCliente' => $capCliModificaLead,
        'telCliente' => $telCliModificaLead,
        'emailCliente' => $emailCliModificaLead,
        'cfCliente' => $cfCliModificaLead,
        'ivaAziendaCliente' => $ivaAziendaModificaLead,
        'nomeAziendaCliente' => $nomeAziendaModificaLead,
        'settoreAziendaCliente' => $settoreAziendaModificaLead,
        'indirizzoAziendaCliente' => $indirizzoAziendaModificaLeadAzienda,
        'cittaAziendaCliente' => $cittaAziendaModificaLeadAzienda,
        'provAziendaCliente' => $provAziendaModificaLeadAzienda,
        'capAziendaCliente' => $capAziendaModificaLeadAzienda,
        'notaGestore' => $notaGestoreMod,
        'statoLead' => $statoModificaLead,
        )
    );?>

<?php
$post_upd = wp_update_post( $post_arr );

if (!is_wp_error($post_upd)) {
    echo "<p class='text-center'>Hai modificato il lead: $titoloModificaLead ($idModificaLead)</p>";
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
                            location.href = "<?php echo home_url(); ?>/plancia-leads";
                        }, 3500);
                    </script>
                </div>
                
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>


