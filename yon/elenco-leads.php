<?php
/*Template name: leads*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_name = $current_user->display_name;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    // echo "------------------------------$my_user/$ruolo<br><br><br><br>";

    if ($ruolo == "gestore") {
        $statoNotaGestore = "";
        $statoNotaReseller = "disabled";
        $statoNotaAutore = "disabled";
    }
    if ($ruolo == "reseller") {
        $statoNotaGestore = "disabled";
        $statoNotaReseller = "";
        $statoNotaAutore = "disabled";
    }
    if ($ruolo == "agente" || $ruolo == "storemanager") {
        $statoNotaGestore = "disabled";
        $statoNotaReseller = "disabled";
        $statoNotaAutore = "";
    }
    
    $campProv = isset($_GET["camp"]) ? sanitize_text_field(wp_unslash($_GET["camp"])) : '';
    $campagnaSelezionata = ( $campProv !== '' && $campProv !== 'Seleziona una campagna' && $campProv !== 'Filtra per campagna...' );
    $the_queryCampagne = new WP_Query( array( 'post_type' => 'campagne', 'page_id' => $campProv));//CARICO LE CAMPAGNE PER RECUPERARE GESTORE, PARTNER, RESELLER E AGENTI
    if ( $the_queryCampagne->have_posts() ) {
        while ( $the_queryCampagne->have_posts() ) {
            $the_queryCampagne->the_post();
            $gestoreCampagna = get_post_meta($post->ID, 'gestoreCampagna', true);
            $osservatoreCampagna = get_post_meta($post->ID, 'osservatoreCampagna', true);
            $listaResellerCampagna = get_post_meta($post->ID, 'listaResellerCampagna', true);
            $listaAgentiCampagna = get_post_meta($post->ID, 'listaAgentiCampagna', true);
            // echo "lista agenti campagna: $listaAgentiCampagna<br>";
        }
    }
    // echo "campagna provenienza: $campProv";
    if ($campProv!="" && $campProv !="Seleziona una campagna") {
        $the_queryCampProv = new WP_Query( array( 'post_type' => 'campagne', 'page_id' => $campProv ) );
        if ( $the_queryCampProv->have_posts() ) {
            while ( $the_queryCampProv->have_posts() ) {
                $the_queryCampProv->the_post();
                $StConfAttivo_Completo = get_post_meta($post->ID, 'StConfAttivo_Completo', true);
                $statiAttiviXCampArray = explode("|", $StConfAttivo_Completo);
            }
        }
    }

    if ($ruolo == "agente" || $ruolo == "storemanager") {
        //creo una lista di campagne collegate all'utente collegato
        $the_queryCampAg = new WP_Query( array( 'post_type' => 'campagne' ) );
        $listaCampagneIDAg = array();
        $listaCampagneNomeAg = array();
        $listaCampagneGestoreAg = array();
        if ( $the_queryCampAg->have_posts() ) {
            while ( $the_queryCampAg->have_posts() ) {
                $the_queryCampAg->the_post();
                $nomeCampagna = get_the_title();
                $IDCampagna = get_the_ID();
                $gestoreCampagna = get_post_meta($post->ID, 'gestoreCampagna', true);//unico
                $listaAgentiCampagna = get_post_meta($post->ID, 'listaAgentiCampagna', true);//multiplo
                // echo $listaAgentiCampagna;
                $listaAgentiCampagnaAgArray = explode ("|",$listaAgentiCampagna);
                $listaAgentiCampagnaAgArrayTot = count($listaAgentiCampagnaAgArray);
                for ($lac = 0; $lac < $listaAgentiCampagnaAgArrayTot; $lac++) {
                    if ($listaAgentiCampagnaAgArray[$lac] == $my_user) {
                        $listaCampagneIDAg [] = $IDCampagna;
                        $listaCampagneNomeAg [] = $nomeCampagna;
                        $listaCampagneGestoreAg [] = $gestoreCampagna;
                        // echo "campagna collegata all'agente: $nomeCampagna<br>";
                        }
                    }
                }
            }
        }
    ?>    

    
<!-- PREPARO LISTA STATI -->
<?php 
$elencoStati = array();
$nomeStati = array();
$bgColStati = array();
$TxtColStati = array();
$elencoRuoliEsclusiviStati = array();
$the_query = new WP_Query( array( 'post_type' => 'stati','orderby' => 'meta_value_num', 'meta_key' => 'ordineStato','order' => 'ASC','meta_query' => array( array('key' => 'sospendiStato','value' => 'non attivo','compare' => '!=',),) ) );
    if ( $the_query->have_posts() ) {
        while ( $the_query->have_posts() ) {
            $the_query->the_post();
            $sospendiStato = get_post_meta($post->ID, 'sospendiStato', true);
            if ($sospendiStato != "non attivo") {
                $ruoloEsclusivoStato = get_post_meta($post->ID, 'ruoloEsclusivoStato', true);
                $elencoRuoliEsclusiviStatiArray = explode("|",$ruoloEsclusivoStato);
                $elencoRuoliEsclusiviStatiArrayTot = count($elencoRuoliEsclusiviStatiArray);
                $ruoloOk = 0;
                for ($rrr =0; $rrr < $elencoRuoliEsclusiviStatiArrayTot; $rrr++) {
                    if (isset($elencoRuoliEsclusiviStatiArray[$rrr]) && $elencoRuoliEsclusiviStatiArray[$rrr] == $ruolo) {
                        $ruoloOk = 1;
                    }
                }
                // lo storemanager vede gli stessi stati dell'agente
                if ($ruolo == "storemanager" && $ruoloOk == 0) {
                    for ($rrr = 0; $rrr < $elencoRuoliEsclusiviStatiArrayTot; $rrr++) {
                        if (isset($elencoRuoliEsclusiviStatiArray[$rrr]) && $elencoRuoliEsclusiviStatiArray[$rrr] == "agente") {
                            $ruoloOk = 1;
                            break;
                        }
                    }
                }
                if ($ruolo == "amministrazione" || $ruolo == "administrator") { //CONTROLLO SE SI SIA COLLEGATO UN UTENTE DELL'AMMNISTRAZIONE
                    $ruoloOk = 1;
                }
                if ($ruoloOk == 1) {
                    $coloreBgStato = get_post_meta($post->ID, 'coloreBgStato', true);
                    $coloreTextStato = get_post_meta($post->ID, 'coloreTextStato', true);
                    $slugStato = $post->post_name;
                    $elencoStati[] = $slugStato;
                    $nomeStati[] = get_the_title();
                    $bgColStati[] = $coloreBgStato;
                    $TxtColStati[] = $coloreTextStato;
                }
            }
        }
    } else {
        esc_html_e( 'Nessuno stato presente' );
    }
    wp_reset_postdata();
    $numStati = count($elencoStati);
    // echo $numStati;
?>

<!-- CREO COLONNE IN BASE ALLA LISTA STATI -->

<!-- <div class="wrap h-100 pt-0 pt-md-4 position-relative" style="background-color:#FAFAFA;margin-left:4.5rem"> -->
<div class="wrap h-100 pt-0 pt-md-4 position-relative">
    <div class="position-absolute px-3 pb-2 text-center top-0 start-50 translate-middle-x"><button type="button" data-bs-toggle="modal" data-bs-target="#info" class="btn font-14 font-400 btn-comincia">Comincia da qui</button></div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 order-first mb-4">
                <h1 class="mb-0"><strong>Pipeline kanban</strong></h1>
            </div>
            <div class="col-12 bg-light mb-3 d-flex justify-content-start align-items-center">
                <i class="ph ph-magnifying-glass font-20 me-3"></i>
                <input type="text" onkeyup="cercaCerca(this,'.singolo-lead','.titoloLead')" class="form-control me-3" placeholder="Filtra per titolo..." style="max-width:360px">
                <input type="text" onkeyup="cercaCerca(this,'.singolo-lead','.descrPostTitle')" class="form-control me-3" placeholder="Filtra per descrizione..." style="max-width:360px">
                <input type="text" onkeyup="cercaCerca(this,'.singolo-lead','.cercaAgente')" class="form-control" placeholder="Filtra per agente..." style="max-width:360px">
            </div>
            <div class="col-12">
                <div class="planciaStati overflow-auto h-100 d-flex align-items-start justify-content-start" style="white-space:nowrap">
                    <?php 
                    $numLeads = 0;
                    $campagneArray = array();//FILTRO CAMPAGNA: CREO LISTA VUOTA PER CAMPAGNE ID
                    $campagneArrayTitolo = array();//FILTRO CAMPAGNA: CREO LISTA VUOTA PER CAMPAGNE ID
                    $listaAgenti = array();//ELENCO TOTALE AGENTI PER TUTTE LE CAMPAGNE IN CORSO
                    for ($x = 0; $x < $numStati; $x++) { 
                        if ($statiAttiviXCampArray[$x]!="n"){ ?>
                            <div class="stato d-inline-block bg-light h-100">
                                <div class="py-3 text-center text-uppercase mb-0 h5 font-600 sticky-top shadow" style="background-color:<?php echo $bgColStati[$x];?>;color:<?php echo $TxtColStati[$x];?>;border-radius:1rem 1rem 0 0"><?php echo $nomeStati[$x];?></div>
                                <div class="py-2 mb-1 h-100 bg-grigioCc">
                                    <?php
                                    $the_query = new WP_Query( array('post_type' => 'leads', 'meta_query' => array( array( 'key' => 'statoLead', 'value' => $nomeStati[$x], 'compare' => '=', ), array( 'key' => 'campagnaLeadID', 'value' => $campProv, 'compare' => '=', ),), ) );
                                    if ( $the_query->have_posts() ) {
                                        $indiceLead = 1;
                                        while ( $the_query->have_posts() ) {
                                            $the_query->the_post();
                                            $titolo = get_the_title();
                                            // echo $titolo;
                                            $idLead = get_the_ID();
                                            $autore = get_the_author();
                                            // $dataLead = get_the_date( 'd-m-Y');
                                            // $campagnaLead = get_post_meta($post->ID, 'campagnaLead', true);
                                            $dataInserimento = get_post_meta($post->ID, 'dataInserimento', true);
                                            $dataLead =$dataInserimento;
                                            $dataLeadArray = explode("-",$dataLead);
                                            $dataLeadIt = $dataLeadArray[2]."-".$dataLeadArray[1]."-".$dataLeadArray[0];
                                            $campagnaLeadID = get_post_meta($post->ID, 'campagnaLeadID', true);
                                            $agenteLead = get_post_meta($post->ID, 'agenteLead', true);
                                            $tipoLead = get_post_meta($post->ID, 'tipoLead', true);
                                            $statoLead = get_post_meta($post->ID, 'statoLead', true);
                                            // dati referente
                                            $nomeCliente = get_post_meta($post->ID, 'nomeCliente', true);
                                            $cognomeCliente = get_post_meta($post->ID, 'cognomeCliente', true);
                                            $indirizzoCliente = get_post_meta($post->ID, 'indirizzoCliente', true);
                                            $cittaCliente = get_post_meta($post->ID, 'cittaCliente', true);
                                            $provCliente = get_post_meta($post->ID, 'provCliente', true);
                                            $capCliente = get_post_meta($post->ID, 'capCliente', true);
                                            $telCliente = get_post_meta($post->ID, 'telCliente', true);
                                            $emailCliente = get_post_meta($post->ID, 'emailCliente', true);
                                            $cfCliente = get_post_meta($post->ID, 'cfCliente', true);
                                            $ivaAziendaCliente = get_post_meta($post->ID, 'ivaAziendaCliente', true);
                                            $nomeAziendaCliente = get_post_meta($post->ID, 'nomeAziendaCliente', true);
                                            $settoreAziendaCliente = get_post_meta($post->ID, 'settoreAziendaCliente', true);
                                            $indirizzoAziendaCliente = get_post_meta($post->ID, 'indirizzoAziendaCliente', true);
                                            $cittaAziendaCliente = get_post_meta($post->ID, 'cittaAziendaCliente', true);
                                            $provAziendaCliente = get_post_meta($post->ID, 'provAziendaCliente', true);
                                            $capAziendaCliente = get_post_meta($post->ID, 'capAziendaCliente', true);
                                            $codDestCliente = get_post_meta($post->ID, 'codDestCliente', true);
                                            $pecCliente = get_post_meta($post->ID, 'pecCliente', true);
                                            // echo 'id e c= '.$campagnaLead.' - '.$campagnaLeadID;
                                            // echo "settore: ".$settoreAziendaCliente;
                                            $notaGestore = get_post_meta($post->ID, 'notaGestore', true);
                                            $notaReseller = get_post_meta($post->ID, 'notaReseller', true);
                                            $notaAgente = get_post_meta($post->ID, 'notaAgente', true);
                                            $noteLead = get_post_meta($post->ID, 'noteLead', true);
                                            $leadIDKli = get_post_meta($post->ID, 'leadIDKli', true);
                                            // SE c'è già un cliente ssociato, carico i relativi dati
                                            if ($leadIDKli && $leadIDKli!="" && $leadIDKli!="0") {
                                                $the_queryKlientiAssoc = new WP_Query( array( 'post_type' => 'klienti','page_id' =>  $leadIDKli));
                                                if ( $the_queryKlientiAssoc->have_posts() ) {
                                                    while ( $the_queryKlientiAssoc->have_posts() ) {
                                                        $the_queryKlientiAssoc->the_post();
                                                        $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                                                        if ($kliTipo=="azienda") {
                                                            $kliChi = get_post_meta($post->ID, 'kliAziendaNome', true);
                                                            $nomeAziendaCliente = get_post_meta($post->ID, 'kliAziendaNome', true);
                                                            $ivaAziendaCliente = get_post_meta($post->ID, 'kliAziendaPiva', true);
                                                            $indirizzoAziendaCliente = get_post_meta($post->ID, 'kliAziendaIndirizzo', true);
                                                            $cittaAziendaCliente = get_post_meta($post->ID, 'kliAziendaCitta', true);
                                                            $provAziendaCliente = get_post_meta($post->ID, 'kliAziendaProv', true);
                                                            $capAziendaCliente = get_post_meta($post->ID, 'capAzienkliAziendaCapdaCliente', true);
                                                            $codDestCliente = get_post_meta($post->ID, 'kliCodiceDestinatario', true);
                                                            $pecCliente = get_post_meta($post->ID, 'kliPEC', true);
                                                        } else {
                                                            $kliNome = get_post_meta($post->ID, 'kliNome', true);
                                                            $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                                                            $kliChi = "$kliNome $kliCognome";
                                                            $indirizzoCliente = get_post_meta($post->ID, 'kliPrivIndirizzo', true);
                                                            $cittaCliente = get_post_meta($post->ID, 'kliPrivCitta', true);
                                                            $provCliente = get_post_meta($post->ID, 'kliPrivProv', true);
                                                            $capCliente = get_post_meta($post->ID, 'kliPrivCap', true);
                                                            $telCliente = get_post_meta($post->ID, 'kliTelefono', true);
                                                            $emailCliente = get_post_meta($post->ID, 'kliEmail', true);
                                                            $cfCliente = get_post_meta($post->ID, 'kliCf', true);
                                                        }
                                                        // dati da sovrascrivere

                                                    }
                                                }
                                                // $the_queryPreventiviAssoc = new WP_Query( array( 'post_type' => 'preventivi','meta_query' =>  array(array('key' => 'prevKli', 'value' => $leadIDKli),array('key' => 'prevLeadRif', 'value' => $idLead))));
                                                $the_queryPreventiviAssoc = new WP_Query( array( 'post_type' => 'preventivi','meta_query' =>  array(array('key' => 'prevKli', 'value' => $leadIDKli))));
                                                // $the_queryPreventiviAssoc = new WP_Query( array( 'post_type' => 'preventivi','meta_query' =>  array('key' => 'prevKli', 'value' => $leadIDKli)));
                                                if ( $the_queryPreventiviAssoc->have_posts() ) {
                                                    $elencoPrevTit = array();
                                                    $elencoPrevID = array();
                                                    while ( $the_queryPreventiviAssoc->have_posts() ) {
                                                        $the_queryPreventiviAssoc->the_post();
                                                        $prevTit = get_the_title();
                                                        $prevID = get_the_ID();
                                                        $elencoPrevTit []= $prevTit;
                                                        $elencoPrevID []= $prevID;
                                                    }
                                                    $elencoPrevTitTot = count($elencoPrevTit);
                                                    // echo "---------$elencoPrevTitTot";
                                                }
                                                wp_reset_postdata();
                                            }
                                            $LeadVisibile = 0;//INIZIALMENTE IL LEAD NON È VISIBILE

                                            // creo il titolo del LEAD
                                            if ($tipoLead == "privato") {
                                                $titoloLead = "<strong>$idLead. $nomeCliente $cognomeCliente</strong>";
                                            } else {
                                                if ($nomeAziendaCliente && $nomeAziendaCliente != "nd") {
                                                    $titoloLead = "<span class='me-1 rounded-pill bg-brand text-white px-2'>$idLead</span><strong> $nomeAziendaCliente</strong>";
                                                } else {
                                                    $titoloLead = "<span class='me-1 rounded-pill bg-brand text-white px-2'>$idLead</span><strong> $nomeCliente $cognomeCliente</strong>";
                                                }
                                            }
                                            // RECUPERO NOME CAMPAGNA
                                            $the_queryNomeCampa = new WP_Query( array( 'post_type' => 'campagne', 'page_id' => $campagnaLeadID));
                                            if ( $the_queryNomeCampa->have_posts() ) {
                                                while ( $the_queryNomeCampa->have_posts() ) {
                                                    $the_queryNomeCampa->the_post();
                                                    $nomeCampagna = get_the_title();
                                                }
                                            }
                                            //DETERMINO IL RESELLER DELL'AGENTE
                                            // echo 'Agente: '.$agenteLead;
                                            $agente_query = new WP_User_Query( array( 'search' => $agenteLead,'search_columns' => array( 'user_login' )) );
                                            if ( ! empty( $agente_query->get_results() ) ) {
                                                foreach ( $agente_query->get_results() as $agenteQ ) {
                                                    $resellerXQuestoAgente = $agenteQ->reseller;
                                                    // echo '<p>Reseller di questo Lead: ' . $resellerXQuestoAgente . ' / '.$agenteQ->display_name.'</p>';
                                                    // echo "nome primo reseller: ".$listaResellerXAgente[0];
                                                }
                                            } else {
                                                // echo 'Non ho trovato reseller, aggiungine uno';
                                            }
                                            
                                            //VERIFICO SE L'UTENTE CONNESSO HA QUESTA CAMPAGNA TRA LE SUE
                                            if ($ruolo == "gestore") { //CONTROLLO SE LA CAMPAGNA SIA DEL GESTORE CHE SI È COLLEGATO
                                                if ($gestoreCampagna == $my_user) {
                                                    $LeadVisibile=1;
                                                    // echo "lead visibile per gestore<br>";
                                                    $numLeads = $numLeads + 1;
                                                }
                                            }
                                            if ($ruolo == "reseller") { //CONTROLLO SE NELLA CAMPAGNA CI SIA IL RESELLER CHE SI È COLLEGATO
                                                // the_title();
                                                $listaResellerCampagnaArray = explode("|", $listaResellerCampagna);
                                                $totReseller = count($listaResellerCampagnaArray);
                                                for ($res = 0; $res <= $totReseller; $res++) {
                                                    // echo "in for";
                                                    if (isset($listaResellerCampagnaArray[$res]) && $listaResellerCampagnaArray[$res] == $my_user) {
                                                        $LeadVisibile=1;
                                                        // echo "lead<br>";
                                                        $numLeads = $numLeads + 1;
                                                    }
                                                } 
                                            }
                                            // echo $numLeads;
                                            if ($ruolo == "osservatore") { //CONTROLLO SE NELLA CAMPAGNA CI SIA L'OSSERVATORE CHE SI È COLLEGATO
                                                if ($osservatoreCampagna == $my_user) {
                                                    $LeadVisibile=1;
                                                    // echo "lead<br>";
                                                    $numLeads = $numLeads + 1;
                                                }
                                            }
                                            // echo $numLeads;
                                            if ($ruolo == "agente" || $ruolo == "storemanager") { //CONTROLLO SE L'AGENTE DI QUESTO LEAD SIA L'UTENTE CHE SI È COLLEGATO
                                                if ($agenteLead == $my_user) {
                                                    $LeadVisibile=1;
                                                    // echo "---------------------------------------------lead<br>";
                                                    $numLeads = $numLeads + 1;
                                                }
                                            }
                                            // echo $numLeads;
                                            if ($ruolo == "amministrazione" || $ruolo == "administrator") { //CONTROLLO SE SI SIA COLLEGATO UN UTENTE DELL'AMMNISTRAZIONE
                                                // echo "----------------------------------------ammOK";
                                                $LeadVisibile=1;
                                                $numLeads++;
                                            }
                                            // echo $numLeads;
                                            wp_reset_postdata();
                                            if ($LeadVisibile != 0) {
                                                // echo "ok";
                                                //VERIFICA SE CAMPAGNA GIÀ ESISTE
                                                $totCamp = count($campagneArray);
                                                $campCe = 0;
                                                for ($camp = 0; $camp <= $totCamp; $camp++) {
                                                    if (isset($campagneArray[$camp]) && $campagneArray[$camp]==$campagnaLeadID) {
                                                        $campCe =1; 
                                                        // echo "ok";
                                                    }
                                                }
                                                if ($campCe ==0) {
                                                    $campagneArray[] = $campagnaLeadID;//FILTRO CAMPAGNE: AGGIUNGO LA CAMPAGNA DI OGNI LEAD
                                                    $campagneArrayTitolo[] = $nomeCampagna;//FILTRO CAMPAGNE: AGGIUNGO LA CAMPAGNA DI OGNI LEAD
                                                    $listaAgentiCampagnaArray = explode("|", $listaAgentiCampagna);
                                                    $listaAgentiCampagnaTot = count($listaAgentiCampagnaArray);
                                                    // echo "quanti agenti per questa campagna: $listaAgentiCampagnaTot";
                                                    for ($lag =0;$lag < $listaAgentiCampagnaTot; $lag++) {
                                                        $listaAgenti [] = $listaAgentiCampagnaArray[$lag];
                                                    }
                                                    
                                                    // echo 'inserito camp ID: '.$campagnaLeadID.', in lista';
                                                }
                                                $campCe = 0;
                                                ?>
                                                <div id="lead_<?php echo $idLead;?>" class="font-12 singolo-lead bg-white rounded-4 shadow mb-3 px-3 py-2 position-relative d-none pb-5 mx-2" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;">
                                                    <?php if($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { ?>
                                                        <?php //echo "TEST".$LeadVisibile;?>
                                                        <div class='z-3 position-absolute bottom-0 start-50 translate-middle-x w-100 d-flex' style="border-radius: 0 0 16px 1rem">
                                                            <button type="button" title="Elimina lead" class='flex-fill btn btn-danger' style="border-radius: 0 0 0 1rem" onclick="eliminaLead('<?php echo $titolo;?>','<?php echo $idLead;?>')" data-bs-toggle="modal" data-bs-target="#eliminaLead" title="Elimina lead"><i class="ph-bold ph-trash font-20"></i></button>
                                                            <button type="button" title="Cambia Stato" class='flex-fill btn btn-brand' style="border-radius: 0" onclick="cambiaStato('<?php echo $titolo;?>','<?php echo $idLead;?>','<?php echo $campagnaLeadID;?>','<?php echo $statoLead;?>','<?php echo $agenteLead;?>')" data-bs-toggle="modal" data-bs-target="#cambiaStato" title="Cambia stato"><i class="ph-bold ph-flow-arrow font-20"></i></button>
                                                            <?php if ($leadIDKli && $leadIDKli!="") { ?>
                                                                <button type="button" title="Lead già trasformato in contatto" class='flex-fill btn btn-grigio' style="border-radius:0" disabled><i class="ph-bold ph-pencil-simple"></i></button>
                                                                <button type="button" title="Lead già trasformato in contatto" class='flex-fill btn btn-grigio' style="border-radius:0 0 1rem 0" disabled><i class="ph-bold ph-user-circle-plus"></i></button>
                                                                <?php } else { ?>
                                                                    <button type="button" title="Modifica lead" class='flex-fill btn btn-arancione' style="border-radius:0" onclick="modificaLead('#lead_<?php echo $idLead;?>')" data-bs-toggle="modal" data-bs-target="#modificaLead" title="Modifica lead"><i class="ph-bold ph-pencil-simple"></i></button>
                                                                <button type="button" title="Trasforma in contatto" class='flex-fill btn btn-verde' style="border-radius:0 0 1rem 0" onclick="trasformaInKli('#lead_<?php echo $idLead;?>','<?php echo $idLead;?>')" data-bs-toggle="modal" data-bs-target="#trasformaInKli"><i class="ph-bold ph-user-circle-plus"></i></button>
                                                            <?php }?>
                                                        </div>
                                                        <!-- <div class='z-3 btn-brand font-14 text-uppercase p-2 position-absolute bottom-0 start-50 translate-middle-x w-100 text-center' style="cursor:pointer;border-radius: 0 0 16px 1rem" onclick="cambiaStato('<?php //echo $titolo;?>','<?php //echo $idLead;?>','<?php //echo $campagnaLeadID;?>','<?php //echo $statoLead;?>','<?php //echo $agenteLead;?>')" data-bs-toggle="modal" data-bs-target="#cambiaStato">CAMBIA STATO <i class="ms-2 ph-bold ph-flow-arrow font-500 font-20"></i></div>
                                                        <div class='btn-arancione font-14 rounded-circle text-uppercase p-2 text-center shadow position-absolute end-0 mt-1 me-1' style="cursor:pointer;width: 36px;height:36px;top:36px" onclick="modificaLead('#lead_<?php //echo $idLead;?>')" data-bs-toggle="modal" data-bs-target="#modificaLead"><i class="ph-bold ph-pencil-simple font-500 font-20"></i></div>
                                                        <div class='bottoncino-arancione font-14 rounded-circle text-uppercase p-2 text-center shadow position-absolute end-0 mt-5 me-1' style="cursor:pointer;width: 36px;height:36px;top:36px" onclick="trasformaInKli('#lead_<?php //echo $idLead;?>')" data-bs-toggle="modal" data-bs-target="#trasformaInKli"><i class="ph-bold ph-user-circle-plus font-500 font-20"></i></div> -->
                                                        <?php //if ($nomeStati[$x] == "Accettato") { ?>
                                                            <!-- <a href="/configura-preventivo?k=" class='bottoncino-verde shadow position-absolute end-0 ms-3 me-1' style="margin-top:120px"><i class="ph-bold ph-file-plus"></i></a> -->
                                                        <?php //} ?>
                                                    <?php } ?>
                                                    <p class="titoloLead font-14 text-black mt-1 mb-0 w-80" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;"><?php echo $titoloLead;?></p>
                                                    <p class="descrPostTitle mb-2 font-12 text-black w-80 border-bottom" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;"><?php echo $titolo;?></p>
                                                    <?php if ($leadIDKli && $leadIDKli!="") { ?>
                                                        <p class='text-black kliAssociato font-12 mb-2'>Cliente associato: <a href="<?php echo home_url(); ?>/cliente/?k=<?php echo $leadIDKli;?>"><?php echo $kliChi;?></a><br>
                                                        <?php for($pr=0;$pr<$elencoPrevTitTot;$pr++) {
                                                            echo "Preventivi associati:<br>";
                                                            echo "<a href='".home_url()."/configura-preventivo/?prev=$elencoPrevID[$pr]' class='ps-2'>$elencoPrevTit[$pr]</a><br>";
                                                        } ?>
                                                        </p>
                                                        <a href="<?php echo home_url(); ?>/configura-preventivo/?k=<?php echo $leadIDKli;?>&lead=<?php echo $idLead;?>" class="btn btn-verde font-14 font-400"><i class="ph-bold ph-plus"></i> preventivo</a>
                                                    <?php } ?>
                                                    <p class='text-black d-none statoLead font-10'><?php echo $nomeStati[$x];?></p>
                                                    
                                                    <div class="accordion accordion-flush" id="accordionFlushExample_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>">
                                                        <div class="accordion-item">
                                                            <h2 class="accordion-header">
                                                                <button class="accordion-button collapsed font-12 px-0 py-2 border-bottom" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseZero_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>" aria-expanded="false" aria-controls="flush-collapseZero_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>">
                                                                DATI COMPLETI
                                                                </button>
                                                            </h2>
                                                            <div id="flush-collapseZero_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>">
                                                                <div class="accordion-body p-0 text-grigio">
                                                                    <?php 
                                                                    echo "<i class='ph-bold ph-user me-2 d-none'></i><span class='nomeCli text-black d-none'>$nomeCliente</span> <span class='cognomeCli text-black d-none'>$cognomeCliente</span>
                                                                    <span class='text-uppercase font-12 text-black'><em>$tipoLead / $dataLeadIt</em></span><br>
                                                                    <i title='email' class='ph-bold ph-envelope-simple me-2'></i><a href='mailto:$emailCliente'><span class='emailCli'>$emailCliente</span></a><br>
                                                                    <i title='telefono' class='ph-bold ph-phone me-2'></i><a href='tel:$telCliente'><span class='telCli'>$telCliente</span></a><br>
                                                                    <i title='codice destinatario' class='ph-bold ph-mailbox me-2'></i><span class='codDestCliente'>$codDestCliente</span><br>
                                                                    <i title='PEC' class='ph-bold ph-brackets-square me-2'></i><span class='pecCliente'>$pecCliente</span><br>";
                                                                    if ($tipoLead == "privato") {
                                                                        // DATI CONTATTO PRIVATO
                                                                        echo "<i title='indirizzo' class='ph-bold ph-house me-2'></i><span class='indirizzoCli text-black'>$indirizzoCliente</span><br>
                                                                        <i title='città' class='ph-bold ph-city me-2'></i><span class='cittaCli text-black'>$cittaCliente</span> (<span class='provCli text-black'>$provCliente</span>)<br>
                                                                        <i title='CAP' class='ph-bold ph-map-pin me-2'></i><span class='capCli text-black'>$capCliente</span><br>
                                                                        <i title='CF' class='ph-bold ph-identification-card me-2'></i> <span class='cfCli text-black'>$cfCliente</span><br>";
                                                                    }
                                                                    if ($tipoLead == "business") {
                                                                        // DATI CONTATTO BUSINESS
                                                                        echo "<i title='ragione sociale' class='ph-bold ph-storefront me-2'></i><span class='nomeAzi text-black'>$nomeAziendaCliente</span><br>
                                                                        <i title='settore' class='ph-bold ph-user-focus me-2'></i><span class='settoreAzi text-black'>$settoreAziendaCliente</span><br>
                                                                        <i title='IVA' class='ph-bold ph-stamp me-2'></i><span class='ivaAzi text-black'>$ivaAziendaCliente</span><br>
                                                                        <i title='indirizzo' class='ph-bold ph-map-trifold me-2'></i><span class='sedeAzi text-black'>$indirizzoAziendaCliente</span><br>
                                                                        <i title='Città' class='ph-bold ph-city me-2'></i><span class='cittaAzi text-black'>$cittaAziendaCliente</span> (<span class='provAzi text-black'>$provAziendaCliente</span>)<br>
                                                                        <i title='CAP' class='ph-bold ph-map-pin me-2'></i><span class='capAzi text-black'>$capAziendaCliente</span><br>";
                                                                    }
                                                                    // NOTE
                                                                    echo "Nota dal cliente:<br><textarea class='notaLead text-black w-100' readonly>$noteLead</textarea><br>
                                                                    <i class='ph-bold ph-flag me-2 d-none'></i><span class='idLead text-black d-none'>$idLead</span>";
                                                                    ?>
                                                                </div>
                                                            </div>
                                                            <h2 class="accordion-header">
                                                                <button class="accordion-button collapsed font-12 px-0 py-2 border-bottom" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>" aria-expanded="false" aria-controls="flush-collapseOne_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>">
                                                                DETTAGLI
                                                                </button>
                                                            </h2>
                                                            <div id="flush-collapseOne_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>">
                                                                <div class="accordion-body p-0 text-grigio">
                                                                    <?php
                                                                    //DATI DEL LEAD
                                                                    echo "
                                                                    <p type='text' class='d-none tipoKli'>$tipoLead</p>
                                                                    <p class='font-12 mb-1'>Gestore: <strong class='text-uppercase font-12 text-black'>$gestoreCampagna</strong></p>
                                                                    <p class='font-12 mb-1'>Campagna: <strong class='nomeCampagna text-uppercase text-black font-12'>$nomeCampagna</strong> <span class='campagna d-none'>$campagnaLeadID</span></p>
                                                                    <p class='font-12 mb-1'>Reseller: <strong class='text-uppercase text-black font-12'>$resellerXQuestoAgente</strong></p>
                                                                    <p class='font-12 mb-1'>Agente: <strong class='text-uppercase font-12 text-black cercaAgente'>$agenteLead</strong></p>
                                                                    <p class='font-12 mb-1'>Partner: <strong class='text-uppercase font-12 text-black'>$osservatoreCampagna</strong></p>";
                                                                    
                                                                    ?>
                                                                </div>
                                                            </div>
                                                            <h2 class="accordion-header">
                                                                <button class="accordion-button collapsed font-12 px-0 py-2" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseDue_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>" aria-expanded="false" aria-controls="flush-collapseDue_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>">
                                                                NOTE OPERATORI
                                                                </button>
                                                            </h2>
                                                            <div id="flush-collapseDue_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>">
                                                                <div class="accordion-body p-0 text-grigio">
                                                                    <form method="POST" action="<?php echo home_url(); ?>/modifica-nota?l=<?php echo $idLead;?>&a=<?php echo $ruolo;?>&n=<?php echo $my_user;?>&c=<?php echo $campProv;?>" enctype="multipart/form-data">
                                                                        <div class="d-flex flex-column justify-content-start align-items-start my-3">
                                                                            <label for="notaGestore" class="form-label">Nota gestore</label>
                                                                            <textarea type="text" id="notaGestore" name="notaGestore" class="form-control mb-2" <?php echo $statoNotaGestore;?>><?php echo $notaGestore;?></textarea>
                                                                            <input type="text" id="titLeadXNota" name="titLeadXNota" value="<?php echo $titolo;?>" class="d-none">
                                                                            <?php if ($ruolo == "gestore") { //NOTA GESTORE ?>
                                                                                <button type="submit" class="btn btn-primary align-self-end" title="Salva">SALVA</button>
                                                                            <?php } ?>
                                                                        </div>
                                                                    </form>
                                                                    <form method="POST" action="<?php echo home_url(); ?>/modifica-nota?l=<?php echo $idLead;?>&a=<?php echo $ruolo;?>&n=<?php echo $my_user;?>&c=<?php echo $campProv;?>" enctype="multipart/form-data">
                                                                        <div class="d-flex flex-column justify-content-start align-items-start my-3">
                                                                            <label for="notaReseller" class="form-label">Nota reseller</label>
                                                                            <textarea type="text" id="notaReseller" name="notaReseller" class="form-control mb-2" <?php echo $statoNotaReseller;?>><?php echo $notaReseller;?></textarea>
                                                                            <input type="text" id="titLeadXNota" name="titLeadXNota" value="<?php echo $titolo;?>" class="d-none">
                                                                            <?php if ($ruolo == "reseller") { //NOTA GESTORE ?>
                                                                                <button type="submit" class="btn btn-primary align-self-end" title="Salva">SALVA</button>
                                                                            <?php } ?>
                                                                        </div>
                                                                    </form>
                                                                    <form method="POST" action="<?php echo home_url(); ?>/modifica-nota?l=<?php echo $idLead;?>&a=<?php echo $ruolo;?>&n=<?php echo $my_user;?>&c=<?php echo $campProv;?>" enctype="multipart/form-data">
                                                                        <div class="d-flex flex-column justify-content-start align-items-start my-3">
                                                                            <label for="notaAgente" class="form-label">Nota agente</label>
                                                                            <textarea type="text" id="notaAgente" name="notaAgente" class="form-control mb-2" <?php echo $statoNotaAutore;?>><?php echo $notaAgente;?></textarea>
                                                                            <input type="text" id="titLeadXNota" name="titLeadXNota" value="<?php echo $titolo;?>" class="d-none">
                                                                            <?php if ($ruolo == "agente" || $ruolo == "storemanager") { //NOTA GESTORE ?>
                                                                                <button type="submit" class="btn btn-primary align-self-end" title="Salva">SALVA</button>
                                                                            <?php } ?>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php
                                            }
                                            $indiceLead++;
                                            $LeadVisibile = 0;//RESTORE A FALSE  
                                            $leadIDKli=0;
                                            $elencoPrevTit = array();
                                            $elencoPrevID = array();
                                            $elencoPrevTitTot = 0;
                                            // echo "-------------------------------------$leadIDKli";
                                        }
                                    } else {
                                        // esc_html_e( 'Nessun lead presente' );
                                    }
                                    wp_reset_postdata();
                                    ?>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } 
                    $listaAgentiTot = count($listaAgenti);?>
                </div>
            </div>
            <div class="col-12 order-first">
                <?php $totCampagne = count($campagneArray);?>
                <div class="filtro campagne order-first mb-4 d-flex justify-content-start align-items-center align-items-dm-center">
                    <!-- <div class="form-floating p-2 bg-white rounded-2"> -->
                        <select id="filtraCampagna" name="filtraCampagna" class="form-select" onchange="selectFiltraCampagna()" style="width:320px">
                            <?php //SELEZIONO CAMPAGNE RELATIVE AL GESTORE
                            echo "<option value=''>Filtra per campagna...</option>";
                            // verficare ruolo user logged
                            if ($ruolo == "agente" || $ruolo == "storemanager") {
                                $the_queryCampagne = new WP_Query( array( 'post_type' => 'campagne') );
                                if ( $the_queryCampagne->have_posts() ) {
                                    while ( $the_queryCampagne->have_posts() ) {
                                        $the_queryCampagne->the_post();
                                        $campId = get_the_ID();
                                        $listaAgentiCampagna = get_post_meta($post->ID, 'listaAgentiCampagna', true);//multiplo
                                        echo $listaAgentiCampagna;
                                        $ageCe = strchr($listaAgentiCampagna,$my_user);
                                        if ($ageCe!=FALSE) {
                                            $campId = get_the_ID();
                                            if ($campProv == $campId) {
                                                $titGeneraleCamp = get_the_title();
                                            }
                                            $campTitolo = get_the_title();
                                            echo "<option value='$campId'>$campTitolo</option>";
                                        }
                                    }
                                }
                            }
                            if ($ruolo == "gestore") {
                                $the_queryCampagne = new WP_Query( array( 'post_type' => 'campagne', 'meta_key' => 'gestoreCampagna','meta_value' => $my_user) );
                                if ( $the_queryCampagne->have_posts() ) {
                                    while ( $the_queryCampagne->have_posts() ) {
                                        $the_queryCampagne->the_post();
                                        $campId = get_the_ID();
                                        if ($campProv == $campId) {
                                            $titGeneraleCamp = get_the_title();
                                        }
                                        $campTitolo = get_the_title();
                                        echo "<option value='$campId'>$campTitolo</option>";
                                    }
                                }
                            }
                            if ($ruolo == "amministrazione" || $ruolo == "administrator") {
                                $the_queryCampagne = new WP_Query( array( 'post_type' => 'campagne') );
                                if ( $the_queryCampagne->have_posts() ) {
                                    while ( $the_queryCampagne->have_posts() ) {
                                        $the_queryCampagne->the_post();
                                        $campId = get_the_ID();
                                        if ($campProv == $campId) {
                                            $titGeneraleCamp = get_the_title();
                                        }
                                        $campTitolo = get_the_title();
                                        echo "<option value='$campId'>$campTitolo</option>";
                                    }
                                }
                            }
                            ?>
                        </select>
                        <!-- <label for="filtraCampagna">FILTRA PER CAMPAGNA</label> -->
                    <!-- </div> -->
                    <div id="caricamento" class="d-none m-0 ms-3 h2"><i class="ph-bold ph-circle-notch"></i></div>                    
                        <h3 id="nomeCampagnaFiltrata" class="mb-0 ms-4 font-700 d-none d-md-block"><?php echo $titGeneraleCamp;?></h3>
                        <?php if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") {
                            $modCampClass = $campagnaSelezionata ? 'ms-3 bottoncino-arancione' : 'ms-3 bottoncino-grigio';
                            $modCampHref  = $campagnaSelezionata ? '#' : 'javascript:void(0)';
                            $modCampTitle = $campagnaSelezionata ? 'Modifica campagna' : 'Modifica campagna (seleziona una campagna dal filtro)';
                        ?>
                            <a id="modCamp" href="<?php echo $modCampHref; ?>" class="<?php echo $modCampClass; ?>" title="<?php echo esc_attr($modCampTitle); ?>"><i class="ph-fill ph-pencil"></i></a>
                        <a href="<?php echo home_url(); ?>/gestisci-campagna" class="ms-auto btn-verde border-0 font-400" title="Aggiungi nuova campagna"><i class="ph-bold ph-plus me-2"></i>Aggiungi campagna</a>
                        <a href="<?php echo home_url(); ?>/elenco-clienti" class="ms-3 bottoncino-brand" title="Elenco contatti"><i class="ph ph-folder-user"></i></a>
                        <a href="<?php echo home_url(); ?>/plancia-leads" class="ms-3 bottoncino-brand" title="Plancia leads"><i class="ph-fill ph-grid-nine"></i></a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- <button class="fixed-bottom shadow btn-verde border-0 d-none d-md-flex justify-content-center align-items-center px-5 py-3 font-20" data-bs-toggle="modal" data-bs-target="#exampleModal" style="bottom:10px;right:10px;left:auto" title="Aggiungi lead"><i class="ph-bold ph-user-focus h3 me-3 mb-0"></i> AGGIUNGI LEAD</button> -->
<?php if ($campagnaSelezionata) { ?>
<button class="fixed-bottom shadow btn-verde border-0 d-flex justify-content-center align-items-center font-400" data-bs-toggle="modal" data-bs-target="#exampleModal" style="bottom:10px;right:10px;left:auto" title="Aggiungi lead"><i class="ph-bold ph-plus me-2"></i>Aggiungi lead</button>
<?php } ?>
<!-- <button class="fixed-bottom shadow btn-brand border-0 d-flex d-md-none justify-content-center align-items-center px-4 py-3 font-20" data-bs-toggle="modal" data-bs-target="#exampleModal" style="bottom:10px;right:10px;left:auto" title="Contatti"><i class="ph-bold ph-user-focus h3 mb-0"></i></button> -->
<!-- <button class="fixed-bottom shadow btn-brand border-0 d-none d-md-flex-TEMP justify-content-center align-items-center px-5 py-3 font-20" data-bs-toggle="modal" data-bs-target="#modalCampagna" style="bottom:100px;right:10px;left:auto" title="Crea campagna"><i class="ph-bold ph-flag-banner-fold h3 me-3 mb-0"></i> CREA CAMPAGNA</button> -->
<!-- <button class="fixed-bottom shadow btn-brand border border-dark d-flex d-md-none justify-content-center align-items-center px-4 py-3 font-20" data-bs-toggle="modal" data-bs-target="#modalCampagna" style="bottom:10px;right:90px;left:auto"><i class="ph-bold ph-flag-banner-fold h3 mb-0"></i></button> -->

<?php } else { 
    get_template_part('pagina-riservata');
} ?>

<!-- INIZIO MODALI -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <p class="h4 text-uppercase text-black" id="exampleModalLabel"><strong>Crea nuovo lead</strong></p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- <form method="POST" action="<?php //echo home_url(); ?>/crea-lead" enctype="multipart/form-data" name="creaLead" onsubmit="return false;"> -->
            <form method="POST" action="<?php echo home_url(); ?>/crea-lead" enctype="multipart/form-data" name="creaLead">
                <?php wp_nonce_field( 'crea_lead_action', 'crea_lead_nonce' ); ?><!-- PROPOSTA CURSOR -->
                <div class="modal-body">
                    <p class="testo-rosso"><em>Prima di registrare un lead, verrà verificato che non esista già un lead con stessa P.IVA, CF, telefono o email<br>* = campi obbligatori (è possibile sostituire con "nd", cioè non disponibile)</em></p>
                    <div class="form-group mb-3">
                        <label for="nuovoLeadTitolo" class="form-label">Titolo del lead*</label>
                        <input type="text" id="nuovoLeadTitolo" name="nuovoLeadTitolo" class="form-control" style="border:1px solid #f00" required pattern="[a-zA-Z0-9àèéìòù ]+" title="Puoi usare solo lettere, numeri e caratteri accentati">
                        <div class="invalid-feedback">
                            Inserire un titolo per questo lead
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="nuovoLeadCampagna" class="form-label">Campagna</label>
                        <?php 
                        $titoloCampagna = '';
                        if ($campProv != "" && $campProv != "Seleziona una campagna") {
                            $titoloCampagna = get_the_title($campProv);
                        }
                        ?>
                        <input type="hidden" name="nuovoLeadCampagna" id="nuovoLeadCampagna" value="<?php echo esc_attr($campProv); ?>" required>
                        <div class="form-control-plaintext">
                            <strong><?php echo esc_html($titoloCampagna); ?></strong><br>
                            <em>Se desideri cambiare campagna, scegline un'altra dalla lista iniziale</em>
                        </div>
                        <div class="invalid-feedback">
                            Scegliere una campagna
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="nuovoLeadAgente" class="form-label">Agente</label>
<?php if ($ruolo == "agente" || $ruolo == "storemanager") { ?>
                                            <input type="text" id="nuovoLeadAgente" name="nuovoLeadAgente" class="form-control" value="<?php echo $my_user;?>" required>
                        <?php } else {
                            // Recupero la lista agenti dalla campagna $campProv
                            $listaAgentiCampagna = '';
                            if ($campProv != "" && $campProv != "Seleziona una campagna") {
                                $listaAgentiCampagna = get_post_meta($campProv, 'listaAgentiCampagna', true);
                            }
                            
                            // Trasformo la stringa in array usando | come separatore
                            $listaAgentiArray = array();
                            if (!empty($listaAgentiCampagna)) {
                                $listaAgentiArray = explode("|", $listaAgentiCampagna);
                                // Rimuovo eventuali elementi vuoti
                                $listaAgentiArray = array_filter($listaAgentiArray, function($value) {
                                    return trim($value) !== '';
                                });
                            }
                            ?>

                            <select id="nuovoLeadAgente" name="nuovoLeadAgente" class="form-select" required>
                                <option value="" selected>Scegli...</option>
                                <option value="<?php echo $my_user;?>"><?php echo $my_user;?> (nessun agente)</option>
                                <?php 
                                foreach ($listaAgentiArray as $agente) {
                                    $agente = trim($agente);
                                    if (!empty($agente)) {
                                        echo "<option value='" . esc_attr($agente) . "'>" . esc_html($agente) . "</option>";
                                    }
                                }
                                ?>
                            </select>
                            <!-- <input type="text" id="nuovoLeadAgente" name="nuovoLeadAgente" class="form-control" value="" required>
                            <p class="font-12 mb-0">Inserire lo username di un agente</p>  -->
                        <?php }?>
                    </div>
                    <div class="form-group mb-3">
                        <label for="nuovoLeadTipoCliente" class="form-label">Tipologia cliente</label>
                        <select class="form-select" name="nuovoLeadTipoCliente" id="nuovoLeadTipoCliente" onchange="tipoCliente()" required>
                            <option value="" selected>Scegli...</option>
                            <option value="privato">Privato</option>
                            <option value="business">Business</option>
                        </select>
                    </div>
                    <div id="datiReferente" class="d-none">
                        <p class="text-black h5">DATI REFERENTE</p>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadNome" class="form-label text-danger">Nome *</label>
                            <input type="text" id="nuovoLeadNome" name="nuovoLeadNome" class="form-control" value="" required pattern="[a-zA-Z0-9àèéìòù ]+" title="Puoi usare solo lettere, numeri e caratteri accentati">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadCognome" class="form-label text-danger">Cognome *</label>
                            <input type="text" id="nuovoLeadCognome" name="nuovoLeadCognome" class="form-control" value="" pattern="[a-zA-Z0-9àèéìòù ]+" title="Puoi usare solo lettere, numeri e caratteri accentati">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadTel" class="form-label text-danger">Telefono *</label>
                            <input type="text" id="nuovoLeadTel" name="nuovoLeadTel" class="form-control" value="" required  pattern="[0-9 ]+" title="Puoi usare solo numeri">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadEmail" class="form-label text-danger">Email *</label>
                            <input type="email" id="nuovoLeadEmail" name="nuovoLeadEmail" class="form-control" value="" pattern="[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$" title="Inserisci un indirizzo valido" required>
                        </div>
                        <p class="text-black h5"><span class="testo-rosso">OBBLIGATORIO:</span> inserire almeno uno dei seguenti</p>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadCodiceDestinatario" class="form-label testo-rosso">Codice destinatario </label>
                            <input type="text" id="nuovoLeadCodiceDestinatario" name="nuovoLeadCodiceDestinatario" class="form-control" value="">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadPEC" class="form-label testo-rosso">PEC </label>
                            <input type="email" id="nuovoLeadPEC" name="nuovoLeadPEC" class="form-control" value="" required pattern="[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$" title="Inserisci un indirizzo valido">
                        </div>
                    </div>
                    <div id="datiPrivato" class="d-none">
                        <p class="text-black h5">DATI CONTATTO PRIVATO</p>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadIndirizzo" class="form-label">Indirizzo </label>
                            <input type="text" id="nuovoLeadIndirizzo" name="nuovoLeadIndirizzo" class="form-control" value="" pattern="[a-zA-Z0-9àèéìòù ]+" title="Puoi usare solo lettere, numeri e caratteri accentati">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadCitta" class="form-label">Città </label>
                            <input type="text" id="nuovoLeadCitta" name="nuovoLeadCitta" class="form-control" value="" pattern="[a-zA-Z0-9àèéìòù ]+" title="Puoi usare solo lettere, numeri e caratteri accentati">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadProv" class="form-label">Provincia </label>
                            <input type="text" id="nuovoLeadProv" name="nuovoLeadProv" class="form-control" value="" pattern="[A-Z]{2,3}" title="Inserisci solo 2 o 3 lettere">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadCap" class="form-label">CAP </label>
                            <input type="number" id="nuovoLeadCap" name="nuovoLeadCap" class="form-control" value="" pattern="[0-9]{5}" title="Inserisci 5 numeri">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadCf" class="form-label">CF </label>
                            <input type="text" id="nuovoLeadCf" name="nuovoLeadCf" class="form-control" value="" pattern="^[a-zA-Z]{6}[0-9]{2}[a-zA-Z][0-9]{2}[a-zA-Z][0-9]{3}[a-zA-Z]$" title="Inserisci un CF valido">
                        </div>
                    </div>
                    <div id="datiBusiness" class="d-none">
                        <p class="text-black h5">DATI CONTATTO BUSINESS</p>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadAzienda" class="form-label">Nome Azienda </label>
                            <input type="text" id="nuovoLeadAzienda" name="nuovoLeadAzienda" class="form-control" value="" pattern="[a-zA-Z0-9àèéìòù ]+" title="Puoi usare solo lettere, numeri e caratteri accentati">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadIva" class="form-label">IVA </label>
                            <input type="text" id="nuovoLeadIva" name="nuovoLeadIva" class="form-control" value="" pattern="^[A-Z]{2}[0-9]{11}$" placeholder="IT12345678901" title="Inserisci un codice valido con 2 lettere iniziali per la nazione">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadSettore" class="form-label">Settore commerciale </label>
                            <input type="text" id="nuovoLeadSettore" name="nuovoLeadSettore" class="form-control" value="" pattern="[a-zA-Z0-9àèéìòù ]+" title="Puoi usare solo lettere, numeri e caratteri accentati">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadAziendaIndirizzo" class="form-label">Indirizzo Azienda </label>
                            <input type="text" id="nuovoLeadAziendaIndirizzo" name="nuovoLeadAziendaIndirizzo" class="form-control" value="" pattern="[a-zA-Z0-9,àèéìòù ]+" title="Puoi usare solo lettere, numeri e caratteri accentati">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadAziendaCitta" class="form-label">Città Azienda </label>
                            <input type="text" id="nuovoLeadAziendaCitta" name="nuovoLeadAziendaCitta" class="form-control" value="" pattern="[a-zA-Z0-9àèéìòù ]+" title="Puoi usare solo lettere, numeri e caratteri accentati">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadAziendaProv" class="form-label">Provincia Azienda </label>
                            <input type="text" id="nuovoLeadAziendaProv" name="nuovoLeadAziendaProv" class="form-control" value="" pattern="[A-Z]{2,3}" title="Inserisci solo 2 o 3 lettere">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadAziendaCap" class="form-label">CAP Azienda </label>
                            <input type="number" id="nuovoLeadAziendaCap" name="nuovoLeadAziendaCap" class="form-control" value="" pattern="[0-9]{5}" title="Inserisci 5 numeri">
                        </div>                        
                    </div>
                    <div id="datiAltro" class="d-none">
                        <div class="form-group mb-3">
                            <label for="nuovoLeadNote" class="form-label">Note </label>
                            <textarea type="text" id="nuovoLeadNote" name="nuovoLeadNote" class="form-control"></textarea>
                        </div>
                        <div id="datiFile" class="d-none">
                            <p class="text-black h5">DOCUMENTO</p>
                            <div class="form-group mb-3">
                                <label for="nuovoLeadFile" class="form-label">Carica un documento in PDF </label>
                                <input type="file" id="nuovoLeadFile" name="nuovoLeadFile" class="form-control" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <!-- <button type="button" class="btn btn-verde" onclick="document.creaLead.submit()">Crea lead</button> -->
                    <button type="submit" class="btn btn-verde">Crea lead</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!--------------------------------------FINE---------------------------------------------------------------------->
<div class="modal fade" id="modalCampagna" tabindex="-1" aria-labelledby="modalCampagnaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <p class="h4 text-uppercase text-black" id="modalCampagnaLabel"><strong>Crea nuova campagna</strong></p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/crea-campagna" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="nuovaCampagnaTitolo" class="form-label h4 text-black">Titolo della campagna</label>
                        <input type="text" id="nuovaCampagnaTitolo" name="nuovaCampagnaTitolo" class="form-control" required>
                        <div class="invalid-feedback">
                            Inserire un titolo per questa campagna
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="nuovaCampagnaPartner" class="form-label h4 text-black">Partner</label>
                        <select id="nuovaCampagnaPartner" name="nuovaCampagnaPartner" class="form-select" required>
                            <option value="">Scegli...</option>
                            <?php 
                            $partner_query = new WP_User_Query( array( 'role' => 'Osservatore' ) );
                            if ( ! empty( $partner_query->get_results() ) ) {
                                foreach ( $partner_query->get_results() as $partnerQ ) {
                                    echo "<option value='$partnerQ->display_name'>$partnerQ->display_name</option>";
                                }
                            }
                            ?>
                        </select>
                        <div class="invalid-feedback">
                            Scegli un partner campagna
                        </div>
                    </div>
                    <!-- INIZIO RESELLER E AGRNTO PER CAMPAGNE -->
                    <p class="mb-3 h4 text-black">Reseller e agenti</p>
                    <?php $listaReseller = get_users( array( 'role' => 'reseller' ) );
                    $listaResellerCampagnaArrayTot = count ($listaReseller);
                    //echo "tot reseller: $listaResellerCampagnaArrayTot";?>
                    <div class="mb-3">
                        <?php
                        $resN=0;
                        foreach($listaReseller as $reseller) {
                            echo '<div class="bloccoResellerAgenti d-flex flex-column pb-2 mb-2">';
                                echo '<div class="d-flex border-bottom justify-content-start align-items-center py-2 px-1 bg-light">';
                                    echo '<div class="w-40 me-3 text-black">'.$reseller->display_name.'</div>';
                                    echo '<div class="w-40"><select id="res_'.$resN.'" name="res_'.$resN.'" class="selRes form-select" onchange="resAgeScegli(this)">';
                                        echo '<option value="" selected>Disabilitato</option>';
                                        echo '<option value="'.$reseller->display_name.'">Abilitato</option>';
                                    echo '</select></div>';
                                echo '</div>';
                                $agente_query = new WP_User_Query( array( 'meta_key' => 'reseller', 'meta_value' => $reseller->display_name, 'meta_compare' => '=',  'role__in' => array( 'agente', 'storemanager' ) ) );
                                if ( ! empty( $agente_query->get_results() ) ) {
                                    echo '<div class="py-1">';
                                    foreach ( $agente_query->get_results() as $agenteQ ) {
                                            echo '<div class="w-100 my-2 ps-2 d-flex justify-content-start align-items-center border-bottom">';
                                                echo '<div class="w-40 my-2 ms-2">'.$agenteQ->display_name.'</div>';
                                                $agN = 0;
                                                echo '<div class="w-40"><select id="age_'.$resN.'_'.$agN.'" name="age_'.$resN.'_'.$agN.'" class="my-1 mx-3 selAge form-select" onchange="resAgeScegli()">';
                                                    echo '<option value="" selected>Disabilitato</option>';
                                                    echo '<option value="'.$agenteQ->display_name.'">Abilitato</option>';
                                                echo '</select></div>';
                                                $agN++;
                                            echo '</div>';
                                        }
                                    echo '</div>';
                                } else {
                                    echo 'Non ho trovato agenti collegati al reseller selezionato. Aggiungi utenti di tipo agente e collegali al reseller selezionato<br>';
                                }
                            echo '</div>';
                            $resN++;
                        }
                        ?>
                        <div class="d-none">
                            <input type="text" name="listaResScegli" id="listaResScegli" value="" class="w-100" readonly>
                            <input type="text" name="listaAgeScegli" id="listaAgeScegli" value="" class="w-100" readonly>
                        </div>
                    </div>
                    
                    <p class="mb-3 h4 text-black">Configurazione stati</p>
                    <div class="accordion accordion-flush" id="gestStatiCamp">
                        <?php 
                        $numStatiCampa = 0;
                        $the_queryNCStato = new WP_Query( array( 'post_type' => 'stati','orderby' => 'meta_value_num', 'meta_key' => 'ordineStato','order' => 'ASC','meta_query' => array( array('key' => 'sospendiStato','value' => 'non attivo','compare' => '!=',),) ) );
                        if ( $the_queryNCStato->have_posts() ) {
                            while ( $the_queryNCStato->have_posts() ) {
                                $the_queryNCStato->the_post();
                                echo "<div class='p-2 accordion-item border-0'>";
                                    echo "<div class='accordion-header'>";
                                        echo "<button class='accordion-button collapsed bg-light font-600' type='button' data-bs-toggle='collapse' data-bs-target='#flush-collapse-$numStatiCampa' aria-expanded='false' aria-controls='flush-collaps-$numStatiCampa'>";
                                            the_title();
                                        echo "</button>";
                                    echo "</div>";
                                    echo "<div id='flush-collapse-$numStatiCampa' class='accordion-collapse collapse' data-bs-parent='#gestStatiCamp'>";
                                        echo "<div class='accordion-body'>";
                                            echo "<div class='d-flex'>";
                                            echo "<label class='form-check-label w-40' for='StConfAttivo_NC-$numStatiCampa'>Visibile nella campagna?</label>";
                                            echo "<select id='StConfAttivo_NC-$numStatiCampa' name='StConfAttivo_NC-$numStatiCampa' class='form-select w-40 confTool'>";
                                            echo "<option value='0' selected>No</option>";
                                            echo "<option value='1'>Sì</option>";
                                            echo "</select>";
                                            echo "</div>";
                                            echo "<p class='mb-2'><em>Quando un lead viene spostato in questo stato, invia email...</em></p>";
                                            echo "<div class='d-flex ms-3 mb-3'>";
                                            echo "<label class='form-check-label w-40' for='StConfEN_NC-$numStatiCampa'>...al gestore?</label>";
                                            echo "<select id='StConfEN_NC-$numStatiCampa' name='StConfEN_NC-$numStatiCampa' class='form-select w-40 confTool'>";
                                            echo "<option value='0' selected>No</option>";
                                            echo "<option value='1'>Sì</option>";
                                            echo "</select>";
                                            echo "</div>";
                                            echo "<div class='d-flex ms-3 mb-3'>";
                                            echo "<label class='form-check-label w-40' for='StConfER_NC-$numStatiCampa'>...al reseller?</label>";
                                            echo "<select id='StConfER_NC-$numStatiCampa' name='StConfER_NC-$numStatiCampa' class='form-select w-40 confTool'>";
                                            echo "<option value='0' selected>No</option>";
                                            echo "<option value='1'>Sì</option>";
                                            echo "</select>";
                                            echo "</div>";
                                            echo "<div class='d-flex ms-3 mb-3'>";
                                            echo "<label class='form-check-label w-40' for='StConfAg_NC-$numStatiCampa'>...all'agente?</label>";
                                            echo "<select id='StConfAg_NC-$numStatiCampa' name='StConfAg_NC-$numStatiCampa' class='form-select w-40 confTool'>";
                                            echo "<option value='0' selected>No</option>";
                                            echo "<option value='1'>Sì</option>";
                                            echo "</select>";
                                            echo "</div>";
                                            echo "<div class='d-flex ms-3 mb-3'>";
                                            echo "<label class='form-check-label w-40' for='StConfEC_NC-$numStatiCampa'>...all'cliente?</label>";
                                            echo "<select id='StConfEC_NC-$numStatiCampa' name='StConfEC_NC-$numStatiCampa' class='form-select w-40 confTool'>";
                                            echo "<option value='0' selected>No</option>";
                                            echo "<option value='1'>Sì</option>";
                                            echo "</select>";
                                            echo "</div>";
                                            echo "<div class='d-flex ms-3 mb-3'>";
                                            echo "<label class='form-check-label w-40' for='StConfEAlt_NC-$numStatiCampa'>...a indirizzi personalizzati?</label>";
                                            echo "<select id='StConfEAlt_NC-$numStatiCampa' name='StConfEAlt_NC-$numStatiCampa' class='form-select w-40 confTool'>";
                                            echo "<option value='0' selected>No</option>";
                                            echo "<option value='1'>Sì</option>";
                                            echo "</select>";
                                            echo "</div>";
                                            echo "<div class='ms-3 mb-3'>";
                                            echo "<label class='form-check-label mb-2' for='StConfElenchiEAlt_NC-$numStatiCampa'>Elenco indirizzi personalizzazti, suddivisi dal carattere | (=pipe)</label>";
                                            echo "<input id='StConfElenchiEAlt_NC-$numStatiCampa' name='StConfElenchiEAlt_NC-$numStatiCampa' class='form-control w-100 confTool'>";
                                            echo "</div>";
                                        echo "</div>";
                                    echo "</div>";
                                $numStatiCampa++;
                                echo "</div>";
                            }
                        }
                        ?>
                        <input type="text" name="StConfTitolo_NC" id="StConfTitolo_NC" value="" class="w-100" readonly>
                        <input type="text" name="StConfAttivo_NC" id="StConfAttivo_NC" value="" class="w-100" readonly>
                        <input type="text" name="StConfER_NC" id="StConfER_NC" value="" class="w-100" readonly>
                        <input type="text" name="StConfAg_NC" id="StConfAg_NC" value="" class="w-100" readonly>
                        <input type="text" name="StConfEC_NC" id="StConfEC_NC" value="" class="w-100" readonly>
                        <input type="text" name="StConfEAlt_NC" id="StConfEAlt_NC" value="" class="w-100" readonly>
                        <input type="text" name="StConfElenchiEAlt_NC" id="StConfElenchiEAlt_NC" value="" class="w-100" readonly>
                        
                    </div>
                    <!-- FINE RESELLER E AGRNTO PER CAMPAGNE -->
                    
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde d-none">Crea campagna</button>
                </div>
                </div>
            </form>
        </div><!-- content -->
    </div><!-- dialog -->
</div><!-- MODAL -->
<!----FINE MODAL CAMPAGNA-------------------------------------------------------------------------------------------------------->


<!----INIZIO MODAL CAMBIA STATO-------------------------------------------------------------------------------------------------------->

<div class="modal fade" id="cambiaStato" tabindex="-1" aria-labelledby="cambiaStatoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <p class="modal-title fs-5" id="cambiaStatoLabel">Cambio stato</p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/cambia-stato" name="cambiaStatoLead" onsubmit="return false;">
                <?php wp_nonce_field( 'cambia_stato_action', 'cambia_stato_nonce' ); ?><!-- PROPOSTA DI CURSOR -->
                <div class="modal-body">
                    <p>Stai per cambaire stato al seguente lead: <span id="titoloLeadInSpan" class="text-black"></span></p>
                    <input type="text" id="titoloLeadCambioStato" name="titoloLeadCambioStato" class="form-control d-none" value="" readonly>
                    <input type="text" id="idLeadCambioStato" name="idLeadCambioStato" class="form-control d-none" value="" readonly>
                    <input type="text" id="campagnaProvenienzaCambioStato" name="campagnaProvenienzaCambioStato" class="form-control d-none" value="" readonly>
                    <input type="text" id="statoProvenienzaCambioStato" name="statoProvenienzaCambioStato" class="form-control d-none" value="" readonly>
                    <input type="text" id="agenteLead" name="agenteLead" class="form-control d-none" value="" readonly>
                    
                    <div class="form-group mb-3">
                        <label for="nuovoStatoLead" class="form-label">Scegli nuovo stato:</label>
                        <?php //echo $numStati;?>
                        <select class="form-select" name="nuovoStatoLead" id="nuovoStatoLead" required>
                            <?php for ($stato = 0; $stato < $numStati; $stato++) {
                                
                                // controllo se non sia uno stato esclusivo
                                $elencoRuoliEsclusiviStatiArrayTot = count($elencoRuoliEsclusiviStatiArray);
                                $permesso = 0;
                                for ($ruoli = 0; $ruoli < $elencoRuoliEsclusiviStatiArrayTot; $ruoli++) { 
                                    if ($elencoRuoliEsclusiviStatiArray[$ruoli]==$ruolo || $ruolo=="amministrazione" || $ruolo == "administrator") {
                                        $permesso = 1;
                                    }
                                    
                                }
                                if ($permesso==1) {?>
                                    <option value='<?php echo $nomeStati[$stato];?>'><?php echo $nomeStati[$stato];?></option>
                                    <?php } ?>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                            <button type="button" class="btn btn-verde" onclick="document.cambiaStatoLead.submit()">Cambio stato</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
<!----FINE MODAL CAMBIA STATO-------------------------------------------------------------------------------------------------------->


<!----INIZIO MODAL ELIMINA LEAD-------------------------------------------------------------------------------------------------------->

<div class="modal fade" id="eliminaLead" tabindex="-1" aria-labelledby="eliminaLeadLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <p class="modal-title fs-5" id="eliminaLeadLabel">Elimina lead</p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/elimina-lead" name="eliminaLeadLead" onsubmit="return false;">
                <?php wp_nonce_field( 'elimina_lead_action', 'elimina_lead_nonce' ); ?>
                <div class="modal-body">
                    <p>Stai per eliminare il seguente lead: <span id="titoloLeadEliminaInSpan" class="text-black"></span></p>
                    <input type="text" id="titoloLeadElimina" name="titoloLeadElimina" class="form-control d-none" value="" readonly>
                    <input type="text" id="idLeadElimina" name="idLeadElimina" class="form-control d-none" value="" readonly>
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="button" class="btn btn-rosso" onclick="document.eliminaLeadLead.submit()">Elimina lead</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!----FINE MODAL ELIMINA LEAD-------------------------------------------------------------------------------------------------------->

<!----INIZIO MODAL MODIFICA LEAD-------------------------------------------------------------------------------------------------------->
<div class="modal fade" id="modificaLead" tabindex="-1" aria-labelledby="modificaLeadLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <p class="modal-title fs-5" id="modificaLeadLabel">Modifica Lead</p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/modifica-lead" name="modificaStatoLead" onsubmit="return false;">
                <?php wp_nonce_field( 'modifica_lead_action', 'modifica_lead_nonce' ); ?><!-- PROPOSTA DI CURSOR -->
                <div class="modal-body">
                    <p>Stai per modificare il seguente lead:</p>
                    <div class="form-group mb-3 d-nocne">
                        <input type="text" id="idModificaLead" name="idModificaLead" class="form-control d-none" value="" readonly>
                        <input type="text" id="statoModificaLead" name="statoModificaLead" class="form-control d-none" value="" readonly>
                    </div>
                    <div class="form-group mb-3">
                        <label for="titoloModificaLead" class="form-label">Titolo lead</label>
                        <input type="text" id="titoloModificaLead" name="titoloModificaLead" class="form-control" value="" >
                    </div>
                    <div class="form-group mb-3">
                        <label for="titoloModificaLead" class="form-label">Campagna attuale: <strong id='campagnaAttuale' class='text-black'></strong></label>
                        <input type="text" id="campagnaModificaLead" name="campagnaModificaLead" class="form-control d-none" value="" readonly>
                        <?php
                        $the_queryCampagna = new WP_Query( array( 'post_type' => 'campagne', 'meta_query' => array(array('key' => 'gestoreCampagna', 'value' => $my_name )) ) );//carico tutte le campagne
                        if ( $the_queryCampagna->have_posts() ) {
                            echo "<select class='form-select' id='modificaCampagna')'>";
                            echo "<option value=''>Scegli nuova campagna</option>";
                            while ( $the_queryCampagna->have_posts() ) {
                                $the_queryCampagna->the_post();
                                $idCampagna = get_the_ID();
                                $titoloCampagna = get_the_title();
                                echo "<option value='$idCampagna'>$titoloCampagna</option>";
                            }
                            echo "</select>";
                        }
                        ?>
                    </div>
                    <p class="text-black h5">DATI CLIENTE</p>
                    <div class="form-group mb-3">
                        <label for="nomeCliModificaLead" class="form-label text-danger">Nome *</label>
                        <input type="text" id="nomeCliModificaLead" name="nomeCliModificaLead" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="cognomeCliModificaLead" class="form-label text-danger">Cognome *</label>
                        <input type="text" id="cognomeCliModificaLead" name="cognomeCliModificaLead" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="indirizzoCliModificaLead" class="form-label">Indirizzo</label>
                        <input type="text" id="indirizzoCliModificaLead" name="indirizzoCliModificaLead" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="cittaCliModificaLead" class="form-label">Città </label>
                        <input type="text" id="cittaCliModificaLead" name="cittaCliModificaLead" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="provCliModificaLead" class="form-label">Provincia </label>
                        <input type="text" id="provCliModificaLead" name="provCliModificaLead" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="capCliModificaLead" class="form-label">CAP </label>
                        <input type="text" id="capCliModificaLead" name="capCliModificaLead" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="telCliModificaLead" class="form-label text-danger">Telefono *</label>
                        <input type="text" id="telCliModificaLead" name="telCliModificaLead" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="emailCliModificaLead" class="form-label text-danger">Email *</label>
                        <input type="text" id="emailCliModificaLead" name="emailCliModificaLead" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="cfCliModificaLead" class="form-label">CF </label>
                        <input type="text" id="cfCliModificaLead" name="cfCliModificaLead" class="form-control" value="">
                    </div>

                    <div class="form-group mb-3">
                            <label for="CodiceDestinatarioModificaLead" class="form-label testo-rosso">Codice destinatario </label>
                            <input type="text" id="CodiceDestinatarioModificaLead" name="CodiceDestinatarioModificaLead" class="form-control" value="">
                        </div>
                        <div class="form-group mb-3">
                            <label for="PECModificaLead" class="form-label testo-rosso">PEC </label>
                            <input type="text" id="PECModificaLead" name="PECModificaLead" class="form-control" value="" required>
                        </div>


                    <p class="text-black h5">DATI AZIENDA (opzionali)</p>
                    <div class="form-group mb-3">
                        <label for="nomeAziendaModificaLead" class="form-label">Nome Azienda </label>
                        <input type="text" id="nomeAziendaModificaLead" name="nomeAziendaModificaLead" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="settoreAziendaModificaLead" class="form-label">Settore commerciale </label>
                        <input type="text" id="settoreAziendaModificaLead" name="settoreAziendaModificaLead" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="ivaAziendaModificaLead" class="form-label">IVA </label>
                        <input type="text" id="ivaAziendaModificaLead" name="ivaAziendaModificaLead" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="indirizzoAziendaModificaLeadAzienda" class="form-label">Indirizzo Azienda </label>
                        <input type="text" id="indirizzoAziendaModificaLeadAzienda" name="indirizzoAziendaModificaLeadAzienda" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="cittaAziendaModificaLeadAzienda" class="form-label">Città Azienda </label>
                        <input type="text" id="cittaAziendaModificaLeadAzienda" name="cittaAziendaModificaLeadAzienda" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="provAziendaModificaLeadAzienda" class="form-label">Provincia Azienda </label>
                        <input type="text" id="provAziendaModificaLeadAzienda" name="provAziendaModificaLeadAzienda" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="capAziendaModificaLeadAzienda" class="form-label">CAP Azienda </label>
                        <input type="text" id="capAziendaModificaLeadAzienda" name="capAziendaModificaLeadAzienda" class="form-control" value="">
                    </div>
                    <p class="text-black h5">NOTA DEL CLIENTE</p>
                    <div class="form-group mb-3">
                        <textarea type="text" id="noteAziendaModificaLead" name="noteAziendaModificaLead" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="button" class="btn btn-verde" onclick="document.modificaStatoLead.submit()">Modifica lead</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!----FINE MODAL MODIFICA LEAD-------------------------------------------------------------------------------------------------------->

<!----INIZIO MODAL REGISTRA CLIENTE-------------------------------------------------------------------------------------------------------->
<div class="modal fade" id="trasformaInKli" tabindex="-1" aria-labelledby="trasformaInKliLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <p class="modal-title fs-5" id="trasformaInKliLabel">Registra cliente</p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="<?php echo home_url(); ?>/associa-cliente-a-lead">
                    <p>Collega un cliente già esistente a questo lead, cerca per email o cellulare:</p>
                    <div class="row">
                        <div class="mb-2 col-12 col-md-4 d-flex justify-conetnt-start align-items-center"><i class="ph-bold ph-magnifying-glass font-20 me-3"></i><input onkeyup="cercaCerca(this,'.btnKli','.nome')" name="cercaKliAzienda" class="form-control" placeholder="nome azienda..." type="text"></div>
                        <div class="mb-2 col-12 col-md-4 d-flex justify-conetnt-start align-items-center"><i class="ph-bold ph-magnifying-glass font-20 me-3"></i><input onkeyup="cercaCerca(this,'.btnKli','.tel')" name="cercaKliTel" class="form-control" placeholder="telefono..." type="text"></div>
                        <div class="mb-2 col-12 col-md-4 d-flex justify-conetnt-start align-items-center"><i class="ph-bold ph-magnifying-glass font-20 me-3"></i><input onkeyup="cercaCerca(this,'.btnKli','.email')" name="cercaKliEmail" class="form-control" placeholder="email..." type="text"></div>
                        <input type='text' id='qualeLeadKliEsistente' name='qualeLead' value='' readonly class='d-none'>
                        <input type='text' id='KliIDxLead' name='KliIDxLead' value='' readonly class='d-none'>
                    </div>
                    <?php 
                    if ($ruolo == "amministrazione" || $ruolo == "administrator") {
                        $the_queryKlienti = new WP_Query( array( 'post_type' => 'klienti'));
                    } else {
                        $the_queryKlienti = new WP_Query( array( 'post_type' => 'klienti','meta_query' => array( array('key' => 'idComm','value' => $my_user_id)) ));
                    }
                    if ( $the_queryKlienti->have_posts() ) {
                        while ( $the_queryKlienti->have_posts() ) {
                            $the_queryKlienti->the_post();
                            $kliID = get_the_ID();
                            $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                            if ($kliTipo=="azienda") {
                                // echo "-------------- Azienda";
                                $kliChiL = get_post_meta($post->ID, 'kliAziendaNome', true);
                            } else {
                                // echo "-------------- Privato";
                                $kliNome = get_post_meta($post->ID, 'kliNome', true);
                                $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                                $kliChiL = "$kliNome $kliCognome";
                            }
                            $kliEmail = get_post_meta($post->ID, 'kliEmail', true);
                            $kliTelefono = get_post_meta($post->ID, 'kliTelefono', true);
                            echo "<button class='elmKli btn btn-alink border me-3 mb-3 btnKli shadow-sm d-none' type='button' onclick='scegliKlixLead(this,$kliID)'><span class='nome'>$kliChiL</span> <span class='tel'>$kliTelefono</span> <span class='email'>$kliEmail</span></button>";
                        }
                    }
                    ?>
                    <div class="modal-footer border-0 border-bottom">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal" title="Annulla">Annulla</button>
                        <button type="submit" class="btn btn-verde" title="Registra cliente">Associa cliente</button>
                    </div>
                </form>
                <p class="text-center my-5 font-20 font-700">- oppure -</p>
                <form method="POST" action="<?php echo home_url(); ?>/gestisci-cliente">
                    <p>Crea un nuovo cliente per questo lead. Completa il modulo e salva:</p>
                    <div class='row'>
                        <div class='col-12 d-none'>
                            <input type='text' id='gestione' name='gestione' value='nuovo' readonly class='d-noneN'>
                            <input type='text' id='idComm' name='idComm' value='<?php echo $my_user_id;?>' readonly class='d-noneN'>
                            <input type='text' id='qualeLeadKliNuovo' name='qualeLead' value='' readonly class='d-noneN'>
                        </div>
                        <h4 class=''>Dati personali referente</h4>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <select class='form-select' name='kkliTipo' id='kkliTipo'>
                                <option value='azienda' selected>azienda</option>
                                <option value='privato'>privato</option>
                            </select>
                            <label for='kkliTipo'>Scegli la tipologia del cliente:</label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliNome' name='kkliNome' class='form-control' value=''>
                            <label for='kkliNome' class="text-danger">Nome *</label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliCognome' name='kkliCognome' class='form-control' value=''>
                            <label for='kkliCognome' class="text-danger">Cognome *</label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='email' id='kkliEmail' name='kkliEmail' class='form-control' value=''>
                            <label for='kkliEmail' class="text-danger">Email *</label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliTelefono' name='kkliTelefono' class='form-control' value=''>
                            <label for='kkliTelefono' >Telefono</label>
                        </div>
                        <h4 class=''>Dati per fatturazione</h4>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliCodiceDestinatario' name='kkliCodiceDestinatario' class='form-control' value=''>
                            <label for='kkliCodiceDestinatario' class="text-warning">Codice destinatario</label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliPEC' name='kkliPEC' class='form-control' value=''>
                            <label for='kkliPEC' class="text-warning">PEC</label>
                        </div>
                        <h4 class=''>Dati cliente privato <small>(Se tipologia = privato)</small></h4>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliCf' name='kkliCf' class='form-control' value=''>
                            <label for='kkliCf' class="testo-rosso">CF </label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliPrivIndirizzo' name='kkliPrivIndirizzo' class='form-control' value=''>
                            <label for='kkliPrivIndirizzo' >Indirizzo</label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliPrivCitta' name='kkliPrivCitta' class='form-control' value=''>
                            <label for='kkliPrivCitta' >Città</label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliPrivProv' name='kkliPrivProv' class='form-control' value=''>
                            <label for='kkliPrivProv' >Provincia</label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliPrivCap' name='kkliPrivCap' class='form-control' value=''>
                            <label for='kkliPrivCap' >CAP</label>
                        </div>
                        <h4 class=''>Dati cliente azienda <small>(Se tipologia = azienda)</small></h4>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliAziendaNome' name='kkliAziendaNome' class='form-control' value=''>
                            <label for='kkliAziendaNome' class="testo-rosso">Ragione sociale</label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliAziendaPiva' name='kkliAziendaPiva' class='form-control' value=''>
                            <label for='kkliAziendaPiva' class="testo-rosso">Partita IVA</label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliAziendaSettore' name='kkliAziendaSettore' class='form-control' value=''>
                            <label for='kkliAziendaSettore' >Settore</label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliAziendaIndirizzo' name='kkliAziendaIndirizzo' class='form-control' value=''>
                            <label for='kkliAziendaIndirizzo' >Indirizzo</label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliAziendaCitta' name='kkliAziendaCitta' class='form-control' value=''>
                            <label for='kkliAziendaCitta' >Città</label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliAziendaProv' name='kkliAziendaProv' class='form-control' value=''>
                            <label for='kkliAziendaProv' >Indirizzo</label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliAziendaCap' name='kkliAziendaCap' class='form-control' value=''>
                            <label for='kkliAziendaCap' >CAP</label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliAziendaSito' name='kkliAziendaSito' class='form-control' value=''>
                            <label for='kkliAziendaSito' >Sito web</label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='email' id='kkliAziendaEmail' name='kkliAziendaEmail' class='form-control' value=''>
                            <label for='kkliAziendaEmail' >Email aziendale</label>
                        </div>
                        <div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>
                            <input type='text' id='kkliAziendaTelefono' name='kkliAziendaTelefono' class='form-control' value=''>
                            <label for='kkliAziendaTelefono' >Telefono aziendale</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal" title="Annulla">Annulla</button>
                        <button type="submit" class="btn btn-verde" title="Registra cliente">Registra cliente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!----FINE MODAL REGISTRA CLIENTE-------------------------------------------------------------------------------------------------------->

<!-- INIZIO INFO -->
<div class="modal fade" id="info" tabindex="-1" aria-labelledby="infoLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="infoLabel">Kanban</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">    
                <p class="font-14"><strong>INTRO</strong><br>La <strong>Pipeline di EasyLead</strong> ti permette di gestire un flusso lead attraverso gli stati di una campagna.</p>
                <p class="font-14"><strong>CAMPAGNE</strong><br>
                Per prima cosa devi <strong>creare una campagna</strong> con il bottone <span class="bg-verde rounded-pill text-white px-2 py-1"><i class="ph ph-plus me-2"></i>Aggiungi campagna</span> e decidere:<br>
                - nome della campagna<br>
                - il gestore della campagna, cioè un utente con il ruolo "gestore", che potrà inserire e modificare lead<br>
                - l'eventuale partner (o fornitore) del servizio o prodotto oggetto della campagna, che potrà solamente vedere<br>
                - gli agenti, cioè gli utenti con ruolo "agenti", che potranno inserire e vedere i lead (ma non possono modificarli)<br>
                - decidere di quali stati si comporrà la campagna e se dovranno esserre inviate notifiche per email ogni volta che un lead cambi stato</p>
                <p class="font-14">È possibile creare più campagne. Per vedere il flusso di una specifica campagna, è necessario sceglierla dal menu a tendina "Filtra per campagna..." in alto a sinistra<br>
                Se si possiede il ruolo corretto (ad esempio "Gestore") è possibile modificare una propria campagna mediante il bottone <i class="ph-fill ph-pencil testo-arancione"></i>.</p>
                <p class="font-14"><strong>LEAD</strong><br>I lead possono entrare in una campagna:<br>
                - dal form di una landing page<br>
                - direttamente dal bottone <span class="bg-verde rounded-pill px-2 py-1 text-white"><i class="ph ph-plus me-2"></i>Aggiungi lead</span></p>
                <p class="font-14">Indipendentemente da quale modalità venga scelta, per creare un lead è necessario inserire le seguenti informazioni:<br>
                - il titolo del lead<br>
                - la campagna di riferimento (tra quelle di cui si è agenti o gestori)<br>
                - l'agente (opzionale)<br>
                - la tipologia di cliente<br>
                - i dati del cliente, facendo attenzione a quelli obbligatori come, a esempio, i dati del referente, la PEC o il codice destinatario, ecc.<br>
                - una nota iniziale (opzionale)</p>
                <p class="font-14">Il lead apparirà sotto forma di scheda e inizierà dal primo stato della campagna. Tramite la scheda lead sarà possibile:<br>
                - recuperare le informazioni e i dati cliente<br>
                - inserire note personalizzate per gestore e agente<br>
                - eliminare il lead<br>
                - spostare il lead in un nuovo stato<br>
                - modificare il lead<br>
                - trasformare il lead in un contatto profilato o collegarlo a un contatto già esistente
            </p>
                <p class="font-14">È possibile cercare uno o più lead per titolo, descrizione o agente, utilizzando i <strong>filtri</strong> posti tra il nome della campagna e le etichette degli stati.</p>
                <p class="font-14">Una volta collegato un lead a un cliente, sarà possibile associare al lead uno o più preventivi cliccando il bottone <span class="bg-verde rounded-pill text-white px-2 py-1"><i class="ph ph-plus me-2"></i>preventivo</span></p>
                <p class="font-14">I lead di tutte le campagne possono essere visualizzati anche in modalità di schede a griglia, cliccando sul bottone <span class="bg-blu rounded-circle text-white p-2"><i class="ph-fill ph-grid-nine"></i></span></p>
                <p class="font-14">Mediante il bottone <span class="bg-blu rounded-circle text-white p-2"><i class="ph ph-folder-user"></i></span> è possibile accedere all'elenco dei contatti profilati</p>
            </div>
        </div>
    </div>
</div>
<!-- FINE INFO -->

<?php if ($campagnaSelezionata) { ?>
    <script>
        jQuery("#filtraCampagna").val("<?php echo esc_js($campProv); ?>");
        jQuery(".singolo-lead").each(function () {
            jQuery(this).addClass("d-none");
            const campagna = jQuery(this).find(".campagna").text();
            if (campagna == "<?php echo esc_js($campProv); ?>") {
                jQuery(this).removeClass("d-none");
            }
        });
        jQuery("#modCamp").attr("href", "<?php echo esc_url(home_url('/gestisci-campagna?campID=' . $campProv)); ?>");
    </script>
<?php } ?>


<?php get_footer('vuoto');?>