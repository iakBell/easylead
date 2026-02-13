<?php
/*Template name: modifica nota*/
?>
    <?php get_header('vuoto');?>
<div class="wrap">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica nota</strong></h1>
            </div> 
            <div class="col-12 mb-5">
                <p class="text-center"><strong>Esito:</strong></p>
                
<?php 
$campagnaModificaLead = $_GET['c'];
$autore = $_GET['a'];
$nomeAutore = $_GET['n'];
$titoloModificaLead = $_POST['titLeadXNota'];
if ($autore == "gestore") {
    $qualeNota = 'notaGestore';
    $notaTesto = $_POST['notaGestore'];
    // echo "gestore dice: ".$notaTesto;
}
if ($autore == "reseller") {
    $qualeNota = 'notaReseller';
    $notaTesto = $_POST['notaReseller'];
}
if ($autore == "agente" || $autore == "storemanager") {
    $qualeNota = 'notaAgente';
    $notaTesto = $_POST['notaAgente'];
}
$idLead = $_GET['l'];

$post_arr = array(
    'ID'   => $idLead,
    'post_title'  => $titoloModificaLead,
    'post_status'  => 'publish',
    'post_type' => 'leads',
	'meta_input' => array(
        $qualeNota => $notaTesto,
        )
    );?>

<?php
$post_upd = wp_insert_post( $post_arr );

if (!is_wp_error($post_upd)) {
    echo "<p class='text-center'>Salve $nomeAutore,<br>hai modificato la tua nota per il lead n.$idLead:<br>$notaTesto</p>";
} else {
    echo "<p class='text-center'>ERRORE! NON è stato possibile modificare la nota per il lead n. '$idLead'. Descrizione dell'errore:<br>";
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
                        }, 3500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>