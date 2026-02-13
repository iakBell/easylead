<?php
/*Template name: crea nuovo leads da landing*/
?>
    <?php get_header('vuoto');?>
<div class="wrap" style="margin-left:4.5rem">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Inserimento richiesta</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                
<?php 
$daDove = $_GET['org'];
//Dati PRELIMINARI
$campagnaLandingID = $_POST['campagnaLandingID'];
// echo "ID camp: $campagnaLandingID";
$campagnaLanding = $_POST['campagnaLanding'];
$resellerLanding = $_POST['resellerLanding'];
$agenteLanding  = $_POST['agenteLanding'];
$emailCliCreazioneLeadLanding = $_POST['emailCliCreazioneLeadLanding'];
$agente = get_user_by('login',$agenteLanding);
$indirizzoAg = $agente->user_email;
$indirizzoAlt [] = $indirizzoAg;
// echo $campagnaLandingID;
// echo $campagnaLanding;
////////////////////////////////////////////////////////////////////////////////////
///// RIPRENDERE DA QUI E CONTROLLARE TUTTI I NOMI DEI CAMPI
$nuovoLeadTipoCliente = $_POST['nuovoLeadTipoCliente'];
//Dati REFERENTE
$nuovoLeadNome = $_POST['nuovoLeadNome'];
$nuovoLeadCognome = $_POST['nuovoLeadCognome'];
$nuovoLeadTel = $_POST['nuovoLeadTel'];
$nuovoLeadEmail = $_POST['nuovoLeadEmail'];
//Dati CLIENTE PRIVATO
$nuovoLeadIndirizzo = $_POST['nuovoLeadIndirizzo'];
$nuovoLeadCitta = $_POST['nuovoLeadCitta'];
$nuovoLeadProv = $_POST['nuovoLeadProv'];
$nuovoLeadCap = $_POST['nuovoLeadCap'];
$nuovoLeadCf = $_POST['nuovoLeadCf'];
//Dati CLIENTE BUSINESS
$nuovoLeadAzienda = $_POST['nuovoLeadAzienda'];
$nuovoLeadAziendaSettore = $_POST['nuovoLeadAziendaSettore'];
$nuovoLeadIva = $_POST['nuovoLeadIva'];
$nuovoLeadAziendaIndirizzo = $_POST['nuovoLeadAziendaIndirizzo'];
$nuovoLeadAziendaCitta = $_POST['nuovoLeadAziendaCitta'];
$nuovoLeadAziendaProv = $_POST['nuovoLeadAziendaProv'];
$nuovoLeadAziendaCap = $_POST['nuovoLeadAziendaCap'];
$nuovoLeadNote = $_POST['nuovoLeadNote'];

// creo il titolo del LEAD
if ($nuovoLeadTipoCliente == "privato") {
    $nuovoLeadTitolo = "<strong>$nuovoLeadNome $nuovoLeadCognome ($campagnaLanding)</strong>";
} else {
    if ($nuovoLeadAzienda && $nuovoLeadAzienda != "nd") {
        $nuovoLeadTitolo = "<strong>$nuovoLeadAzienda</strong>";
    } else {
        $nuovoLeadTitolo = "<strong>$nuovoLeadNome $nuovoLeadCognome ($campagnaLanding)</strong>";
    }
}

$dataDelLead = date("Y-m-d");

if ($campagnaLanding && $campagnaLanding !="" && $campagnaLandingID && $campagnaLanding !="") {

    include( get_template_directory() .'/EmailManager.php');
    
    $post_arr = array(
        'post_title'   => $nuovoLeadTitolo,
        'post_status'  => 'publish',
        'post_type' => 'leads',
        'post_author'  => get_current_user_id(),
        'meta_input'   => array(
            'campagnaLead' => $campagnaLanding,
            'campagnaLeadID' => $campagnaLandingID,
            'agenteLead' => $agenteLanding,
            'statoLead' => 'Inserito',
            'tipoLead' => $nuovoLeadTipoCliente,
            'nomeCliente' => $nuovoLeadNome,
            'cognomeCliente' => $nuovoLeadCognome,
            'indirizzoCliente' => $nuovoLeadIndirizzo,
            'capCliente' => $nuovoLeadCap,
            'telCliente' => $nuovoLeadTel,
            'cittaCliente' => $nuovoLeadCitta,
            'provCliente' => $nuovoLeadProv,
            'emailCliente' => $nuovoLeadEmail,
            'cfCliente' => $nuovoLeadCf,
            'nomeAziendaCliente' => $nuovoLeadAzienda,
            'settoreAziendaCliente' => $nuovoLeadAziendaSettore,
            'ivaAziendaCliente' => $nuovoLeadIva,
            'indirizzoAziendaCliente' => $nuovoLeadAziendaIndirizzo,
            'cittaAziendaCliente' => $nuovoLeadAziendaCitta,
            'provAziendaCliente' => $nuovoLeadAziendaProv,
            'capAziendaCliente' => $nuovoLeadAziendaCap,
            'noteLead' => $nuovoLeadNote,
            'dataInserimento' => $dataDelLead,
            )
        );

        $the_queryC = new WP_Query( array( 'post_type' => 'campagne', 'page_id' => $campagnaLandingID ) );//carico tutte le campagne
         if ( $the_queryC->have_posts() ) {
             while ( $the_queryC->have_posts() ) {
                $the_queryC->the_post();
                $gestoreCampagna = get_post_meta($post->ID, 'gestoreCampagna', true);//unico
                $gestore = get_user_by('login',$gestoreCampagna);
                $indirizzoGe = $gestore->user_email;
                $indirizzoAlt [] = $indirizzoGe;
                $osservatoreCampagna = get_post_meta($post->ID, 'osservatoreCampagna', true);//unico
                $osservatore = get_user_by('login',$osservatoreCampagna);
                $indirizzoOs = $osservatore->user_email;
                $indirizzoAlt [] = $indirizzoOs;
            }
        }
                // echo "titolo: $nuovoLeadTitolo<br>campagna: $nuovoLeadCampagna<br>tel: $nuovoLeadTel<br>email: $nuovoLeadEmail";
                // if ($nuovoLeadTitolo && $nuovoLeadTitolo !="" && $nuovoLeadCampagna && $nuovoLeadCampagna != "" && $nuovoLeadCampagna != "Scegli la Campagna" && $nuovoLeadTel && $nuovoLeadTel !="" && $nuovoLeadEmail && $nuovoLeadEmail != "" && $nuovoLeadNome && $nuovoLeadNome != "" && $nuovoLeadCognome && $nuovoLeadCognome != "") {
                // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
                $post_id = wp_insert_post( $post_arr );   //RIPRISTINARE !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
                // !!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!
                // } else {
                    // echo "<p class='text-center'>ERRORE: siamo spiacenti, ma non è stato possibile inserire la tua richiesta</p>";
                // }
                if (!is_wp_error($post_id)) {
                    echo "<p class='text-center h4 mb-5'>La tua richiesta è stata inserita con successo!</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>ERRORE: siamo spiacenti, ma non è stato possibile inserire la tua richiesta<br>";
                    echo $post_id->get_error_message();
                    echo "</p>";
                }
                if ($emailCliCreazioneLeadLanding=="s") {
                    $indirizzoAlt [] = $nuovoLeadEmail;
                    $oggettoAlt = "EasyLead: la tua richiesta e' stata acquisita";
                    $testoEmailAlt = "Salve ".$nuovoLeadNome." ".$nuovoLeadCognome.",<br>la tua richiesta per l'iniziativa ".$campagnaLanding.", e' stata acquisita.<br>Cordiali Saluti<br>Il team di EasyLead";
                    $emailHelperAlt = new EmailManager();
                    $emailHelperAlt->TestEmail($oggettoAlt,$indirizzoAlt,$testoEmailAlt);
                    if ($emailHelperAlt==true) {
                        // echo "<p class='text-center'>Email inviata</p>";
                    } else {
                        // echo "<p class='text-center'>Esito: ERRORE, email non inviata</p>";
                    }
                }
                // echo "<div class='text-white'>Messaggio inviato a:";
                // foreach ($indirizzoAlt as $x) {
                // echo "$x <br>";
                // }
                // echo "</div>";
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/<?php echo $daDove;?>";
                        }, 4000);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php } ?>
<?php get_footer('vuoto');?>