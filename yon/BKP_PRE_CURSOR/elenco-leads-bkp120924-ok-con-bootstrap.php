<?php
/*Template name: leads*/
?>
<?php get_header('vuoto');?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    
    $campProv = $_GET["camp"];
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
                $coloreBgStato = get_post_meta($post->ID, 'coloreBgStato', true);
                $coloreTextStato = get_post_meta($post->ID, 'coloreTextStato', true);
                $ruoloEsclusivoStato = get_post_meta($post->ID, 'ruoloEsclusivoStato', true);
                // echo $ruoloEsclusivoStato;
                $slugStato = $post->post_name;
                $elencoStati[] = $slugStato;
                $nomeStati[] = get_the_title();
                $bgColStati[] = $coloreBgStato;
                $TxtColStati[] = $coloreTextStato;
                $elencoRuoliEsclusiviStati[] = $ruoloEsclusivoStato;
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
<div class="wrap h-100 pt-4" style="background-color:#FAFAFA">
    <div class="container-fluid">
        <div class="row overflow-hidden h-100">
            <?php 
            $numLeads = 0;
            $campagneArray = array();//FILTRO CAMPAGNA: CREO LISTA VUOTA PER CAMPAGNE ID
            $campagneArrayTitolo = array();//FILTRO CAMPAGNA: CREO LISTA VUOTA PER CAMPAGNE ID
            for ($x = 0; $x < $numStati; $x++) { 
                if ($statiAttiviXCampArray[$x]!="n"){ ?>
                    <div class="col bg-light mh-100">
                        <div class="py-3 text-center text-uppercase mb-0 h5 font-600" style="background-color:<?php echo $bgColStati[$x];?>;color:<?php echo $TxtColStati[$x];?>;border-radius:1rem 1rem 0 0"><?php echo $nomeStati[$x];?></div>
                        <div class="py-2 mb-1 h-100 bg-grigioCc">
                            <?php
                            $the_query = new WP_Query( array( 'post_type' => 'leads', 'meta_key' => 'statoLead', 'meta_value' => $nomeStati[$x]) );
                            if ( $the_query->have_posts() ) {
                                $indiceLead = 1;
                                while ( $the_query->have_posts() ) {
                                    $the_query->the_post();
                                    $titolo = get_the_title();
                                    // echo $titolo;
                                    $idLead = get_the_ID();
                                    $autore = get_the_author();
                                    $dataLead = get_the_date( 'd-m-Y');
                                    $campagnaLead = get_post_meta($post->ID, 'campagnaLead', true);
                                    $campagnaLeadID = get_post_meta($post->ID, 'campagnaLeadID', true);
                                    $tipoLead = get_post_meta($post->ID, 'tipoLead', true);
                                    $statoLead = get_post_meta($post->ID, 'statoLead', true);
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
                                    $indirizzoAziendaCliente = get_post_meta($post->ID, 'indirizzoAziendaCliente', true);
                                    $cittaAziendaCliente = get_post_meta($post->ID, 'cittaAziendaCliente', true);
                                    $provAziendaCliente = get_post_meta($post->ID, 'provAziendaCliente', true);
                                    $capAziendaCliente = get_post_meta($post->ID, 'capAziendaCliente', true);
                                    // echo 'id e c= '.$campagnaLead.' - '.$campagnaLeadID;
                                    $noteLead = get_post_meta($post->ID, 'noteLead', true);
                                    $LeadVisibile = 0;//INIZIALMENTE IL LEAD NON È VISIBILE
                                    $the_queryCampagne = new WP_Query( array( 'post_type' => 'campagne', 'page_id' => $campagnaLeadID));//CARICO LE CAMPAGNE PER RECUPERARE RESELLER O NEGOZI
                                    if ( $the_queryCampagne->have_posts() ) {
                                        while ( $the_queryCampagne->have_posts() ) {
                                            $the_queryCampagne->the_post();
                                            $listaNegoziCampagna = get_post_meta($post->ID, 'listaNegoziCampagna', true);                                        
                                            $listaResellerCampagna = get_post_meta($post->ID, 'listaResellerCampagna', true);
                                            if ($ruolo == "reseller") { //CONTROLLO SE NELLA CAMPAGNA CI SIA IL RESELLER CHE SI È COLLEGATO
                                                if ($listaResellerCampagna == $my_user) {
                                                    $LeadVisibile=1;
                                                    // echo "lead<br>";
                                                    $numLeads = $numLeads + 1;
                                                }
                                            }
                                            // echo $numLeads;
                                            if ($ruolo == "negozio") { //CONTROLLO SE NELLA CAMPAGNA CI SIA IL NEGOZIO CHE SI È COLLEGATO
                                                // the_title();
                                                $listaNegoziCampagnaArray = explode(",", $listaNegoziCampagna);
                                                $totNegozi = count($listaNegoziCampagnaArray);
                                                for ($neg = 0; $neg <= $totNegozi; $neg++) {
                                                    // echo "in for";
                                                    if ($listaNegoziCampagnaArray[$neg] == $my_user) {
                                                        $LeadVisibile=1;
                                                        // echo "lead<br>";
                                                        $numLeads = $numLeads + 1;
                                                    }
                                                } 
                                            }
                                            // echo $numLeads;
                                            if ($ruolo == "amministrazione") { //CONTROLLO SE SI SIA COLLEGATO UN UTENTE DELL'AMMNISTRAZIONE
                                                $LeadVisibile=1;
                                                $numLeads++;
                                            }
                                            // echo $numLeads;
                                        }
                                    }
                                    wp_reset_postdata();
                                    if ($LeadVisibile != 0) {
                                        // echo "ok";
                                        //VERIFICA SE CAMPAGNA GIÀ ESISTE
                                        $totCamp = count($campagneArray);
                                        $campCe = 0;
                                        for ($camp = 0; $camp <= $totCamp; $camp++) {
                                            if ($campagneArray[$camp]==$campagnaLeadID) {
                                                $campCe =1; 
                                                // echo "ok";
                                            }
                                        }
                                        if ($campCe ==0) {
                                            $campagneArray[] = $campagnaLeadID;//FILTRO CAMPAGNE: AGGIUNGO LA CAMPAGNA DI OGNI LEAD
                                            $campagneArrayTitolo[] = $campagnaLead;//FILTRO CAMPAGNE: AGGIUNGO LA CAMPAGNA DI OGNI LEAD
                                            // echo 'inserito camp ID: '.$campagnaLeadID.', in lista';
                                        }
                                        $campCe = 0;
                                        ?>
                                        <div id="lead_<?php echo $idLead;?>" class="singolo-lead bg-white rounded-4 shadow mb-3 px-3 py-2 position-relative d-none pb-5 mx-2">
                                            <?php if($ruolo == "negozio" OR $ruolo == "amministrazione") { ?>
                                                <div class='z-3 btn-brand font-14 text-uppercase p-2 position-absolute bottom-0 start-50 translate-middle-x w-100 text-center' style="cursor:pointer;border-radius: 0 0 16px 1rem" onclick="cambiaStato('<?php echo $titolo;?>','<?php echo $idLead;?>','<?php echo $campagnaLeadID;?>','<?php echo $statoLead;?>')" data-bs-toggle="modal" data-bs-target="#cambiaStato">CAMBIA STATO <i class="ms-2 ph-bold ph-flow-arrow font-500 font-20"></i></div>
                                                <div class='btn-brand font-14 rounded-circle text-uppercase p-2 text-center shadow position-absolute top-0 end-0 mt-1 me-1' style="cursor:pointer;width: 36px;height:36px" onclick="modificaLead('#lead_<?php echo $idLead;?>')" data-bs-toggle="modal" data-bs-target="#modificaLead"><i class="ph-bold ph-pencil-simple font-500 font-20"></i></div>
                                            <?php } ?>
                                            <p class="titoloLead mb-1 font-16 text-black mt-1 w-80 border-bottom"><strong><?php echo $titolo;?></strong></p>
                                            <p class='text-black d-none statoLead font-10'><?php echo $nomeStati[$x];?></p>
                                            <?php echo "<p class='font-10 mb-1'><em>$dataLead</em> | $autore<br><span class='text-uppercase font-11 text-black'>$tipoLead</span></p>
                                            <p class='font-14 mb-1'><span class='text-uppercase font-11'>Campagna</span><br><span class='text-black font-600'>$campagnaLead</span> (<span class='campagna'>$campagnaLeadID</span>)</p>
                                            <p class='font-14 mb-1'><span class='text-uppercase font-11'>Negozi</span><br><span class='font-600 text-black'>$listaNegoziCampagna</span></p>
                                            <p class='font-14 mb-1'><span class='text-uppercase font-11'>Reseller</span><br><span class='text-black font-600'>$listaResellerCampagna</span></p>";?>
                                            <div class="accordion accordion-flush" id="accordionFlushExample_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>">
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header">
                                                        <button class="accordion-button collapsed font-14 px-0 py-2" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>" aria-expanded="false" aria-controls="flush-collapseOne_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>">
                                                        DETTAGLI
                                                        </button>
                                                    </h2>
                                                    <div id="flush-collapseOne_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample_<?php echo $indiceLead;?>_<?php echo $elencoStati[$x];?>">
                                                        <div class="accordion-body p-0 text-grigio">
                                                            <?php
                                                            //DATI REFERENTE
                                                            echo "<i class='ph-bold ph-user me-2'></i><span class='nomeCli text-black'>$nomeCliente</span> <span class='cognomeCli text-black'>$cognomeCliente</span><br>
                                                            <i class='ph-bold ph-envelope-simple me-2'></i><a href='mailto:$emailCliente'><span class='emailCli text-primary'>$emailCliente</span></a><br>
                                                            <i class='ph-bold ph-phone me-2'></i><a href='tel:$telCliente'><span class='telCli text-primary'>$telCliente</span></a><br>";
                                                            if ($tipoLead == "privato") {
                                                                // DATI CONTATTO PRIVATO
                                                                echo "<i class='ph-bold ph-house me-2'></i><span class='indirizzoCli text-black'>$indirizzoCliente</span><br>
                                                                <i class='ph-bold ph-city me-2'></i><span class='cittaCli text-black'>$cittaCliente</span> (<span class='provCli text-black'>$provCliente</span>)<br>
                                                                <i class='ph-bold ph-map-pin me-2'></i><span class='capCli text-black'>$capCliente</span><br>
                                                                <i class='ph-bold ph-identification-card me-2'></i> <span class='cfCli text-black'>$cfCliente</span><br>
                                                                <i class='ph-bold ph-flag me-2'></i><span class='idLead text-black'>$idLead</span><br>";
                                                            }
                                                            if ($tipoLead == "business") {
                                                                // DATI CONTATTO BUSINESS
                                                                echo "<i class='ph-bold ph-storefront me-2'></i><span class='nomeAzi text-black'>$nomeAziendaCliente</span><br>
                                                                <i class='ph-bold ph-stamp me-2'></i><span class='ivaAzi text-black'>$ivaAziendaCliente</span><br>
                                                                <i class='ph-bold ph-map-trifold me-2'></i><span class='sedeAzi text-black'>$indirizzoAziendaCliente</span><br>
                                                                <i class='ph-bold ph-city me-2'></i><span class='cittaAzi text-black'>$cittaAziendaCliente</span> (<span class='provAzi text-black'>$provAziendaCliente</span>)<br>
                                                                <i class='ph-bold ph-map-pin me-2'></i><span class='capAzi text-black'>$capAziendaCliente</span><br>";
                                                            }
                                                            // NOTE
                                                            echo "Note: <span class='notaLead text-black'><em>$noteLead</em></span>";
                                                            ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php
                                    }
                                    $indiceLead++;
                                    $LeadVisibile = 0;//RESTORE A FALSE  
                                }
                            } else {
                                // esc_html_e( 'Nessun lead presente' );
                            }
                            wp_reset_postdata();
                            ?>
                        </div>
                    </div>
                <?php } ?>
            <?php } ?>
            <?php $totCampagne = count($campagneArray); ?>
            <div class="filtro campagne col-12 order-first mb-4 d-flex justify-content-start align-items-center">
                <div class="form-floating p-2 bg-white rounded-2">
                     <select id="filtraCampagna" name="filtraCampagna" class="form-select" onchange="selectFiltraCampagna()">
                        <option selected value="Seleziona una campagna">Seleziona una campagna</option>
                        <?php for ($y = 0; $y < $totCampagne; $y++) { ?>
                            <option value="<?php echo $campagneArray[$y];?>"><?php echo $campagneArrayTitolo[$y];?></option>
                            <!-- <button type="button" class="btn btn-sm btn-primary me-3" onclick="filtraPer('<?php //echo $campagneArray[$y];?>')"><?php //echo $campagneArray[$y];?></button> -->
                        <?php } ?>
                    </select>
                    <label for="filtraCampagna">FILTRA PER CAMPAGNA</label>
                </div>
                <div id="caricamento" class="d-none m-0 ms-3 h2"><i class="ph-bold ph-circle-notch"></i></div>
                <?php
                for ($qCamp = 0; $qCamp < $totCampagne; $qCamp++) {
                    if ($campagneArray[$qCamp] == $campProv) { ?>
                        <h3 id="nomeCampagnaFiltrata" class="mb-0 ms-4 font-700"><?php echo $campagneArrayTitolo[$qCamp];?></h3>
                    <?php } else { ?>
                        <!-- <h3 id="nomeCampagnaFiltrata" class="mb-0 ms-4 font-700">Seleziona una campagna</h3> -->
                    <?php }
                }
                ?>
            </div>
        </div>
    </div>
</div>

<button class="fixed-bottom shadow btn-brand border border-dark d-flex justify-content-center align-items-center px-5 py-3 font-20" data-bs-toggle="modal" data-bs-target="#exampleModal" style="bottom:30px;right:30px;left:auto"><i class="ph-bold ph-user-focus h3 me-3 mb-0"></i> AGGIUNGI NUOVO LEAD</button>

<?php } else { ?>
    <div class="wrap">
        <div class="contaier">
            <div class="row">
                <div class="col-12 text-center">
                    <h3 class="text-center">Pagina riservata</h3>
                    <p class="text-center py-5"><a href="/wp-login.php" class="btn-brand text-uppercase">ACCEDI</a></p>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<!-- INIZIO MODALI -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <p class="h4 text-uppercase text-black" id="exampleModalLabel"><strong>Crea nuovo lead</strong></p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="/crea-lead" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="nuovoLeadTitolo" class="form-label">Titolo del lead</label>
                        <input type="text" id="nuovoLeadTitolo" name="nuovoLeadTitolo" class="form-control" required>
                        <div class="invalid-feedback">
                            Inserire un titolo per questo lead
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="nuovoLeadCampagna" class="form-label">Campagna</label>
                        <select class="form-select" name="nuovoLeadCampagna" id="nuovoLeadCampagna" required>
                            <option selected></option>
                            <?php for ($y = 0; $y < $totCampagne; $y++) { ?>
                                <option value="<?php echo $campagneArray[$y];?>"><?php echo $campagneArrayTitolo[$y];?></option>
                            <?php } ?>
                        </select>
                        <div class="invalid-feedback">
                            Scegliere una camagna
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="nuovoLeadTipoCliente" class="form-label">Tipologia cliente</label>
                        <select class="form-select" name="nuovoLeadTipoCliente" id="nuovoLeadTipoCliente" onchange="tipoCliente()" required>
                            <option selected>Scegli...</option>
                            <option value="privato">Privato</option>
                            <option value="business">Business</option>
                        </select>
                    </div>
                    <div id="datiReferente" class="d-none">
                        <p class="text-black h5">DATI REFERENTE</p>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadNome" class="form-label">Nome </label>
                            <input type="text" id="nuovoLeadNome" name="nuovoLeadNome" class="form-control" value="">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadCognome" class="form-label">Cogome </label>
                            <input type="text" id="nuovoLeadCognome" name="nuovoLeadCognome" class="form-control" value="">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadTel" class="form-label">Telefono </label>
                            <input type="text" id="nuovoLeadTel" name="nuovoLeadTel" class="form-control" value="">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadEmail" class="form-label">Email </label>
                            <input type="text" id="nuovoLeadEmail" name="nuovoLeadEmail" class="form-control" value="">
                        </div>
                    </div>
                    <div id="datiPrivato" class="d-none">
                        <p class="text-black h5">DATI CONTATTO PRIVATO</p>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadIndirizzo" class="form-label">Indirizzo </label>
                            <input type="text" id="nuovoLeadIndirizzo" name="nuovoLeadIndirizzo" class="form-control" value="">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadCitta" class="form-label">Città </label>
                            <input type="text" id="nuovoLeadCitta" name="nuovoLeadCitta" class="form-control" value="">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadProv" class="form-label">Provincia </label>
                            <input type="text" id="nuovoLeadProv" name="nuovoLeadProv" class="form-control" value="">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadCap" class="form-label">CAP </label>
                            <input type="text" id="nuovoLeadCap" name="nuovoLeadCap" class="form-control" value="">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadCf" class="form-label">CF </label>
                            <input type="text" id="nuovoLeadCf" name="nuovoLeadCf" class="form-control" value="">
                        </div>
                    </div>
                    <div id="datiBusiness" class="d-none">
                        <p class="text-black h5">DATI CONTATTO BUSINESS</p>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadAzienda" class="form-label">Nome Azienda </label>
                            <input type="text" id="nuovoLeadAzienda" name="nuovoLeadAzienda" class="form-control" value="">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadIva" class="form-label">IVA </label>
                            <input type="text" id="nuovoLeadIva" name="nuovoLeadIva" class="form-control" value="">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadAziendaIndirizzo" class="form-label">Indirizzo Azienda </label>
                            <input type="text" id="nuovoLeadAziendaIndirizzo" name="nuovoLeadAziendaIndirizzo" class="form-control" value="">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadAziendaCitta" class="form-label">Città Azienda </label>
                            <input type="text" id="nuovoLeadAziendaCitta" name="nuovoLeadAziendaCitta" class="form-control" value="">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadAziendaProv" class="form-label">Provincia Azienda </label>
                            <input type="text" id="nuovoLeadAziendaProv" name="nuovoLeadAziendaProv" class="form-control" value="">
                        </div>
                        <div class="form-group mb-3">
                            <label for="nuovoLeadAziendaCap" class="form-label">CAP Azienda </label>
                            <input type="text" id="nuovoLeadAziendaCap" name="nuovoLeadAziendaCap" class="form-control" value="">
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
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-primary">Crea lead</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="cambiaStato" tabindex="-1" aria-labelledby="cambiaStatoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <p class="modal-title fs-5" id="cambiaStatoLabel">Cambio stato</p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="/cambia-stato">
                <div class="modal-body">
                    <p>Stai per cambaire stato al seguente lead: <span id="titoloLeadInSpan" class="text-black"></span></p>
                    <input type="text" id="titoloLeadCambioStato" name="titoloLeadCambioStato" class="form-control d-none" value="" readonly>
                    <input type="text" id="idLeadCambioStato" name="idLeadCambioStato" class="form-control d-none" value="" readonly>
                    <input type="text" id="campagnaProvenienzaCambioStato" name="campagnaProvenienzaCambioStato" class="form-control d-none" value="" readonly>
                    <input type="text" id="statoProvenienzaCambioStato" name="statoProvenienzaCambioStato" class="form-control d-none" value="" readonly>

                    <div class="form-group mb-3">
                        <label for="nuovoStatoLead" class="form-label">Scegli nuovo stato:</label>
                        <?php //echo $numStati;?>
                        <select class="form-select" name="nuovoStatoLead" id="nuovoStatoLead" required>
                            <?php for ($stato = 0; $stato < $numStati; $stato++) { 
                                
                                // controllo se non sia uno stato esclusivo
                                if ($elencoRuoliEsclusiviStati[$stato]== "Tutti" || $elencoRuoliEsclusiviStati[$stato]==$ruolo || $ruolo=="amministrazione") {?>
                                    <option value='<?php echo $nomeStati[$stato];?>'><?php echo $nomeStati[$stato];?></option>
                                <?php } ?>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-primary">Cambio stato</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modificaLead" tabindex="-1" aria-labelledby="modificaLeadLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <p class="modal-title fs-5" id="modificaLeadLabel">Modifica Lead</p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="/modifica-lead">
                <div class="modal-body">
                    <p>Stai per modificare il seguente lead:</p>
                    <div class="form-group mb-3 d-nocne">
                        <input type="text" id="idModificaLead" name="idModificaLead" class="form-control d-none" value="" readonly>
                        <input type="text" id="statoModificaLead" name="statoModificaLead" class="form-control d-none" value="" readonly>
                        <input type="text" id="campagnaModificaLead" name="campagnaModificaLead" class="form-control d-none" value="" readonly>
                    </div>
                    <div class="form-group mb-3">
                        <label for="titoloModificaLead" class="form-label">Titolo lead</label>
                        <input type="text" id="titoloModificaLead" name="titoloModificaLead" class="form-control" value="" readonly>
                    </div>
                    <p class="text-black h5">DATI CLIENTE</p>
                    <div class="form-group mb-3">
                        <label for="nomeCliModificaLead" class="form-label">Nome </label>
                        <input type="text" id="nomeCliModificaLead" name="nomeCliModificaLead" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="cognomeCliModificaLead" class="form-label">Cogome </label>
                        <input type="text" id="cognomeCliModificaLead" name="cognomeCliModificaLead" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="indirizzoCliModificaLead" class="form-label">Indirizzo </label>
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
                        <label for="telCliModificaLead" class="form-label">Telefono </label>
                        <input type="text" id="telCliModificaLead" name="telCliModificaLead" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="emailCliModificaLead" class="form-label">Email </label>
                        <input type="text" id="emailCliModificaLead" name="emailCliModificaLead" class="form-control" value="">
                    </div>
                    <div class="form-group mb-3">
                        <label for="cfCliModificaLead" class="form-label">CF </label>
                        <input type="text" id="cfCliModificaLead" name="cfCliModificaLead" class="form-control" value="">
                    </div>
                    <p class="text-black h5">DATI AZIENDA (opzionali)</p>
                    <div class="form-group mb-3">
                        <label for="nomeAziendaModificaLead" class="form-label">Nome Azienda </label>
                        <input type="text" id="nomeAziendaModificaLead" name="nomeAziendaModificaLead" class="form-control" value="">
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
                    <p class="text-black h5">NOTE</p>
                    <div class="form-group mb-3">
                        <textarea type="text" id="noteAziendaModificaLead" name="noteAziendaModificaLead" class="form-control"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-primary">Modifica lead</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if($campProv!= "") { ?>
    <script>
        jQuery("#filtraCampagna").val("<?php echo $campProv;?>");
        // alert ("<?php //echo $campProv;?>");
        //$("#nomeCampagnaFiltrata").text("<?php //echo $campProv;?>");
        $(".singolo-lead").each(function () {
            $(this).addClass("d-none");
            const campagna = $(this).find(".campagna").text();
            if (campagna == "<?php echo $campProv;?>") {
                $(this).removeClass("d-none");
            }
        });
    </script>
<?php } ?>


<?php get_footer('vuoto');?>