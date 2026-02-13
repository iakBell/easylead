<?php
/*Template name: aggiungi link formazione*/
?>
<?php get_header('vuoto');?>
    
<?php 

$frm = $_GET['frm'];
// echo "recupero nuovo link<br>";
$nuovoFormazLinkNome = $_POST['nuovoformazLinkNome'];
$nuovoformazURLNome = $_POST['nuovoformazURLNome'];
// echo "se il'utente ha inserito un nuovo link valido<br>";
if ($nuovoFormazLinkNome && $nuovoFormazLinkNome!="" && $nuovoformazURLNome && $nuovoformazURLNome!="") {
    $formazLinkNome = get_post_meta($frm, 'formazLinkNome', true);
    $formazURLNome = get_post_meta($frm, 'formazURLNome', true);
    // echo "recupero link già esistenti $formazLinkNome e $formazURLNome<br>";
    // echo "li trasforno in array<br>";
    if ($formazLinkNome && $formazLinkNome!="" && $formazLinkNome!="null" && $formazURLNome && $formazURLNome!="" && $formazURLNome!="null") {
        $formazLinkNomeArray = explode("|", $formazLinkNome);
        $formazURLNomeArray = explode("|", $formazURLNome);
        // echo "conto i vecchi link<br>";
        $formazLinkNomeArrayTot = count($formazLinkNomeArray);
        // echo "formazLinkNomeArrayTot: $formazLinkNomeArrayTot<br>";
        // echo "aggiungo il nuovo link all'array<br>";
        $formazLinkNomeArray[] = $nuovoFormazLinkNome;
        $formazURLNomeArray[] = $nuovoformazURLNome;
        // echo "li trasformo in un in una stringa separata da |<br>";
        $formazLinkNome = implode("|", $formazLinkNomeArray);
        $formazURLNome = implode("|", $formazURLNomeArray);
    // echo "se i vecchi link sono da 1 in poi<br>";
    } else {
        // echo "se invece non ci sono link, lo aggiungo senza modificare l'array<br>";
        $formazLinkNome = $nuovoFormazLinkNome;
        $formazURLNome = $nuovoformazURLNome;
    }
}

?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Aggiungi un link a un'istanza di formazione</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                $post_arr = array(
                    'ID'   => $frm,
                    'post_status'  => 'publish',
                    'post_type' => 'formazione',
                    'meta_input'   => array(
                        'formazLinkNome' => $formazLinkNome,
                        'formazURLNome' => $formazURLNome,
                        )
                    );        
                    $post_id = wp_update_post( $post_arr );
                    
                    if (!is_wp_error($post_id)) {
                        echo "<p class='text-center mb-5 h4'>Il link è stato aggiunto</p>";
                        } else { ?>
                        <p class="text-center mt-3">Errore: link NON aggiunto, torno alla scheda formazione...</p>
                        <?php
                        echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                        echo $post_id->get_error_message();
                        echo "</p>";
                    }
                ?>

                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                         setTimeout(function() {
                             location.href = "<?php echo home_url(); ?>/vedi-formazione/?frm=<?php echo $frm;?>";
                         }, 2000);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>