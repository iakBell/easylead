<?php
/*Template name: plancia leads*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    
    $the_queryStati = new WP_Query( array( 'post_type' => 'stati','orderby' => 'meta_value_num', 'meta_key' => 'ordineStato','order' => 'ASC','meta_query' => array( array('key' => 'sospendiStato','value' => 'non attivo','compare' => '!=',),) ) );
    if ( $the_queryStati->have_posts() ) {
        while ( $the_queryStati->have_posts() ) {
            $the_queryStati->the_post();
            $titStato = get_the_title();
            $idStato = get_the_ID();
            $elencoStati [] = $titStato;
            $elencoIdStati [] = $idStato;
        }
    }
    $elencoIdStatiTot = count($elencoIdStati);

    //SELEZIONO CAMPAGNE RELATIVE AL GESTORE
    if ($ruolo == "amministrazione" || $ruolo == "administrator") {
        $the_queryCampagne = new WP_Query( array( 'post_type' => 'campagne') );
        // echo "-----------------------------------------------------tutte";
    } else {
        $the_queryCampagne = new WP_Query( array( 'post_type' => 'campagne', 'meta_key' => 'gestoreCampagna','meta_value' => $my_user) );
    }
    if ( $the_queryCampagne->have_posts() ) {
        while ( $the_queryCampagne->have_posts() ) {
            $the_queryCampagne->the_post();
            $titCampagna = get_the_title();
            // echo $titCampagna;
            $elencoCampagne [] = $titCampagna;
            $listaAgentiCampagna = get_post_meta($post->ID, 'listaAgentiCampagna', true);//multiplo
            $listaAgentiCampagnaArray = explode("|", $listaAgentiCampagna);
            $listaAgentiCampagnaArrayTot = count($listaAgentiCampagnaArray);
            for ($agent =0; $agent<$listaAgentiCampagnaArrayTot; $agent++) {
                $elencoAgenti [] = $listaAgentiCampagnaArray[$agent];
            }
            //$listaAgentiCampagna
            //aggiungere reseller
            //aggiungere agenti
            //aggiungere osservatore
            //utilizzare array_unique per tutte le liste
        }
    }
    $elencoCampagneTot = count($elencoCampagne);
    // echo "agenti: $elencoAgenti[0]";
    ?>
    
    
    <?php if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { 
        // echo $ruolo;
        ?>
        <div class="wrap" style="margin-left:4.5rem">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 mt-4 d-flex justify-content-start align-items-center">
                        <h1 class="mb-0"><strong>Leads</strong></h1>
                        <?php if ($ruolo == "gestore" || $ruolo == "amministrazione"  || $ruolo == "administrator") { ?>
                            <a href="<?php echo home_url(); ?>/elenco-clienti" class="ms-auto bottoncino-brand"><i class="ph ph-folder-user"></i></a>
                            <a href="<?php echo home_url(); ?>/elenco-leads" class="ms-3 btn bottoncino-brand"><i class="ph-fill ph-kanban"></i></a>
                        <?php } ?>
                    </div>
                    <div id="filtraLeads" class="col-12">
                        <div class="mx-2 py-3 mb-3 border-bottom d-flex justify-content-start align-items-center">
                            <!-- <button id="applicaFiltri" class="btn btn-verde"><i class="ph-fill ph-magnifying-glass h3"></i></button> -->
                            <!-- <div id="filtri" class="justify-content-start align-items-center flex-wrap" style="display:none">
                                <div class="form-group me-3 mb-3 mb-md-0" >
                                    <label for='elencoCampagne'>Campagna:</label>
                                    <select id='elencoCampagne' class="form-select">
                                        <option value="">Nessuna</option>
                                        <?php //for ($ca=0;$ca <$elencoCampagneTot; $ca++) {
                                            //echo "<option value='$elencoCampagne[$ca]'>$elencoCampagne[$ca]</option>";
                                        //} ?>
                                    </select>
                                </div>
                                <div class="form-group me-3 mb-3 mb-md-0" >
                                    <label for='elencoAgenti'>Agente:</label>
                                    <select id="elencoAgenti" class="form-select">
                                        <option value="">Nessuno</option>
                                        <?php //for ($agen=0;$agen <$listaAgentiCampagnaArrayTot; $agen++) {
                                            //echo "<option value='$elencoAgenti[$agen]'>$elencoAgenti[$agen]</option>";
                                        //} ?>
                                    </select>
                                </div>
                                <div class="form-group me-3 mb-3 mb-md-0" >
                                    <label for='elencoStati'>Stato:</label>
                                    <select id="elencoStati" class="form-select">
                                        <option value="">Nessuno</option>
                                        <?php //for ($stat=0;$stat <$elencoIdStatiTot; $stat++) {
                                            //echo "<option value='$elencoStati[$stat]'>$elencoStati[$stat]</option>";
                                        //} ?>
                                    </select>
                                </div>
                                <div class="form-group me-3 mb-3 mb-md-0" >
                                    <label for='dataDa'>Data da:</label>
                                    <input type="date" class="form-control" value="" id="dataDa" name="dataDa">
                                </div>
                                <div class="form-group me-3 mb-3 mb-md-0" >
                                    <label for='dataAl'>Data a:</label>
                                    <input type="date" class="form-control" value="" id="dataAl" name="dataAl">
                                </div>
                                <div class="form-group me-3 mb-3 mb-md-0" >
                                    <label for='cliente'>Cliente:</label>
                                    <input type="text" class="form-control" value="" id="cliente" name="cliente">
                                </div>
                                <div class="form-group me-3 mb-3 mb-md-0" >
                                    <label for='cliente'>Cognome:</label>
                                    <input type="text" class="form-control" value="" id="cognome" name="cognome">
                                </div>
                                <button id="resetFiltri" tyoe="button" class="me-3 btn btn-arancione" ><i class="ph-bold ph-arrows-clockwise h3"></i></button>
                                <button id="cancellaFiltri" tyoe="button" class="me-3 btn btn-rosso" ><i class="ph-fill ph-prohibit h3"></i></button>
                            </div> -->
                            <i class="ph ph-magnifying-glass font-20 me-3"></i>
                            <input type="text" onkeyup="cercaCerca(this,'.singolo-lead','.titoloLead')" class="form-control me-3" placeholder="Filtra per titolo..." style="max-width:360px">
                            <input type="text" onkeyup="cercaCerca(this,'.singolo-lead','.descrPostTitle')" class="form-control me-3" placeholder="Filtra per descrizione..." style="max-width:360px">
                            <input type="text" onkeyup="cercaCerca(this,'.singolo-lead','.agenteLeadFiltro')" class="form-control me-3" placeholder="Filtra per agente..." style="max-width:360px">
                            <select class="form-select me-3" onchange="cercaCerca(this,'.singolo-lead','.statoLeadFiltro')">
                                <option value="">Filtra per stato...</option>
                                <?php
                                foreach ($elencoStati as $stato) {
                                    echo "<option value='$stato'>$stato</option>";
                                }   
                                unset ($stato);
                                ?>
                            </select>
                            <select class="form-select" onchange="cercaCerca(this,'.singolo-lead','.campagnaLeadFiltro')">
                                <option value="">Filtra per campagna...</option>
                                <?php
                                foreach ($elencoCampagne as $campagna) {
                                    echo "<option value='$campagna'>$campagna</option>";
                                }   
                                unset ($campagna);
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-12 d-flex flex-wrap">
                        <?php $the_query = new WP_Query( array( 'post_type' => 'leads', 'post_status' => 'publish','orderby' => 'meta_value','meta_key' => 'statoLead',) );
                        $indiceLead = 0;
                        if ( $the_query->have_posts() ) {
                            while ( $the_query->have_posts() ) {
                                $the_query->the_post();
                                $idLead = get_the_ID();
                                $titolo = get_the_title();
                                // echo $titolo;
                                $autore = get_the_author();
                                // $dataLead = get_the_date( 'd-m-Y');
                                $dataInserimento = get_post_meta($post->ID, 'dataInserimento', true);
                                $dataLead = $dataInserimento;
                                $dataLeadArray = explode("-",$dataLead);
                                $dataLeadIt = $dataLeadArray[2]."-".$dataLeadArray[1]."-".$dataLeadArray[0];
                                // $campagnaLead = get_post_meta($post->ID, 'campagnaLead', true);
                                $campagnaLeadID = get_post_meta($post->ID, 'campagnaLeadID', true);
                                // echo "$campagnaLeadID - $campagnaLead<br>";
                                $agenteLead = get_post_meta($post->ID, 'agenteLead', true);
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
                                $codDestCliente = get_post_meta($post->ID, 'codDestCliente', true);
                                $pecCliente = get_post_meta($post->ID, 'pecCliente', true);
                                $ivaAziendaCliente = get_post_meta($post->ID, 'ivaAziendaCliente', true);
                                $nomeAziendaCliente = get_post_meta($post->ID, 'nomeAziendaCliente', true);
                                $settoreAziendaCliente = get_post_meta($post->ID, 'settoreAziendaCliente', true);
                                $indirizzoAziendaCliente = get_post_meta($post->ID, 'indirizzoAziendaCliente', true);
                                $cittaAziendaCliente = get_post_meta($post->ID, 'cittaAziendaCliente', true);
                                $provAziendaCliente = get_post_meta($post->ID, 'provAziendaCliente', true);
                                $capAziendaCliente = get_post_meta($post->ID, 'capAziendaCliente', true);
                                // echo 'id e c= '.$campagnaLead.' - '.$campagnaLeadID;
                                // echo "settore: ".$settoreAziendaCliente;
                                // creo il titolo del LEAD
                                if ($tipoLead == "privato") {
                                    $titoloLead = "$idLead. $nomeCliente $cognomeCliente";
                                } else {
                                    if ($nomeAziendaCliente && $nomeAziendaCliente != "nd") {
                                        $titoloLead = "$idLead. $nomeAziendaCliente";
                                    } else {
                                        $titoloLead = "$idLead. $nomeCliente $cognomeCliente";
                                    }
                                }
                                $notaGestore = get_post_meta($post->ID, 'notaGestore', true);
                                $notaReseller = get_post_meta($post->ID, 'notaReseller', true);
                                $notaAgente = get_post_meta($post->ID, 'notaAgente', true);
                                $noteLead = get_post_meta($post->ID, 'noteLead', true);
                                $the_queryCampagne = new WP_Query( array( 'post_type' => 'campagne', 'page_id' => $campagnaLeadID));
                                // echo $statoLead;
                                if ( $the_queryCampagne->have_posts() ) {
                                    while ( $the_queryCampagne->have_posts() ) {
                                        $the_queryCampagne->the_post();
                                        $gestoreCampagna = get_post_meta($post->ID, 'gestoreCampagna', true);
                                        $osservatoreCampagna = get_post_meta($post->ID, 'osservatoreCampagna', true);
                                        $nomeCampagna = get_the_title();
                                    }
                                }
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
                                if ($my_user == $gestoreCampagna  || $ruolo == "amministrazione" || $ruolo == "administrator") {
                                    $the_queryStato = new WP_Query( array( 'post_type' => 'stati') );
                                    if ( $the_queryStato->have_posts() ) {
                                        while ( $the_queryStato->have_posts() ) {
                                            $the_queryStato->the_post();
                                            $tit = get_the_title();
                                            
                                            if ($tit == $statoLead) {
                                                $coloreBgStato = get_post_meta($post->ID, 'coloreBgStato', true);
                                                $coloreTextStato = get_post_meta($post->ID, 'coloreTextStato', true);
                                            }
                                        }
                                    }
                                    ?>
                                
                                    <!-- INIZIO LEAD -->
                                    <div id="lead_<?php echo $idLead;?>" class="singolo-lead bg-white rounded-4 shadow mb-3 mx-2" style="width:240px;">
                                        <?php //echo "sinistra: $sinistra";
                                        //echo "sopra: $sopra";
                                        //echo $indiceLead;?>
                                        <div class="position-relative px-3 py-2 pb-5 h-100">
                                            <div class='btn-brand font-12 rounded-circle text-uppercase p-2 text-center shadow position-absolute end-0 mt-1 me-1' style="cursor:pointer;width: 36px;height:36px;top:36px" onclick="modificaLeadPlancia('#lead_<?php echo $idLead;?>')" data-bs-toggle="modal" data-bs-target="#modificaLead"><i class="ph-bold ph-pencil-simple font-500 font-20"></i></div>
                                            <div class='z-3 btn-brand font-12 text-uppercase p-2 position-absolute bottom-0 start-50 translate-middle-x w-100 text-center' style="cursor:pointer;border-radius: 0 0 16px 1rem" onclick="cambiaStato('<?php echo $titolo;?>','<?php echo $idLead;?>','<?php echo $campagnaLeadID;?>','<?php echo $statoLead;?>','<?php echo $agenteLead;?>')" data-bs-toggle="modal" data-bs-target="#cambiaStato">CAMBIA STATO <i class="ms-2 ph-bold ph-flow-arrow font-500 font-20"></i></div>
                                            <p class="titoloLead font-14 text-black mt-1 w-80 mb-0" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;"><strong><?php echo $titoloLead;?></strong></p>
                                            <p class="descrPostTitle mb-2 font-12 text-black w-80 border-bottom" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;"><em><?php echo $titolo;?></em></p>
                                            <?php echo "<p class='font-12 mb-1'><span class='text-uppercase font-12 text-black tipoLeadFiltro'>$tipoLead</span> / <span class='dataLeadFiltro d-none'>$dataLead</span>$dataLeadIt</p>
                                            <p class='font-12 mb-1 px-2 rounded-pill' style='background-color:$coloreBgStato;width:max-content'><strong class='statoLeadFiltro' style='color:$coloreTextStato'>$statoLead</strong></p>
                                            <p class='font-12 mb-1'>Gestore: <strong class='text-uppercase font-12 text-black'>$gestoreCampagna</strong></p>
                                            <p class='font-12 mb-1'>Campagna: <strong class='text-uppercase text-black font-12 campagnaLeadFiltro'>$nomeCampagna</strong> <span class='campagna d-none'>$campagnaLeadID</span></p>
                                            <p class='font-12 mb-1'>Agente: <strong class='text-uppercase font-12 text-black agenteLeadFiltro'>$agenteLead</strong></p>
                                            <p class='font-12 mb-1'>Reseller: <strong class='text-uppercase text-black font-12'>$resellerXQuestoAgente</strong></p>
                                            <p class='font-12 mb-1'>Partner: <strong class='text-uppercase font-12 text-black'>$osservatoreCampagna</strong></p>
                                            <p class='font-12 mb-1'>Cliente: <strong class='font-12 text-black'>$nomeCliente $cognomeCliente ($tipoLead)</strong></p>
                                            ";?>
                                            <div class="datiLead_<?php echo $idLead;?> d-none">
                                                <input type="text" class="idLead" name="idLead" value="<?php echo $idLead;?>">
                                                <input type="text" class="statoLead" name="statoLead" value="<?php echo $statoLead;?>">
                                                <input type="text" class="campagnaLead" name="campagnaLead" value="<?php echo $nomeCampagna;?>">
                                                <input type="text" class="titolo" name="titolo" value="<?php echo $titolo;?>">
                                                <input type="text" class="nomeCliente" name="nomeCliente" value="<?php echo $nomeCliente;?>">
                                                <input type="text" class="cognomeCliente" name="cognomeCliente" value="<?php echo $cognomeCliente;?>">
                                                <input type="text" class="emailCliente" name="emailCliente" value="<?php echo $emailCliente;?>">
                                                <input type="text" class="telCliente" name="telCliente" value="<?php echo $telCliente;?>">
                                                <input type="text" class="codDestCliente" name="codDestCliente" value="<?php echo $codDestCliente;?>">
                                                <input type="text" class="pecCliente" name="pecCliente" value="<?php echo $pecCliente;?>">
                                                <?php if ($tipoLead == "privato") { ?>
                                                    <!--  DATI CONTATTO PRIVATO -->
                                                    <input type="text" class="indirizzoCliente" name="indirizzoCliente" value="<?php echo $indirizzoCliente;?>">
                                                    <input type="text" class="cittaCliente" name="cittaCliente" value="<?php echo $cittaCliente;?>">
                                                    <input type="text" class="provCliente" name="provCliente" value="<?php echo $provCliente;?>">
                                                    <input type="text" class="capCliente" name="capCliente" value="<?php echo $capCliente;?>">
                                                    <input type="text" class="cfCliente" name="cfCliente" value="<?php echo $cfCliente;?>">
                                                    <?php } ?>
                                                    <?php if ($tipoLead == "business") { ?>
                                                        <!-- DATI CONTATTO BUSINESS -->
                                                        <input type="text" class="nomeAziendaCliente" name="nomeAziendaCliente" value="<?php echo $nomeAziendaCliente;?>">
                                                        <input type="text" class="settoreAziendaCliente" name="settoreAziendaCliente" value="<?php echo $settoreAziendaCliente;?>">
                                                        <input type="text" class="ivaAziendaCliente" name="ivaAziendaCliente" value="<?php echo $ivaAziendaCliente;?>">
                                                        <input type="text" class="indirizzoAziendaCliente" name="indirizzoAziendaCliente" value="<?php echo $indirizzoAziendaCliente;?>">
                                                        <input type="text" class="cittaAziendaCliente" name="cittaAziendaCliente" value="<?php echo $cittaAziendaCliente;?>">
                                                        <input type="text" class="provAziendaCliente" name="provAziendaCliente" value="<?php echo $provAziendaCliente;?>">
                                                        <input type="text" class="capAziendaCliente" name="capAziendaCliente" value="<?php echo $capAziendaCliente;?>">
                                                        <?php } ?>
                                                        <!-- NOTE -->
                                                        <textarea class="noteLead" name="noteLead" class="form-control mb-2"><?php echo $noteLead;?></textarea>
                                                        <textarea class="notaGestore" name="notaGestore" class="form-control mb-2"><?php echo $notaGestore;?></textarea>
                                                        <textarea class="notaReseller" name="notaReseller" class="form-control mb-2" disabled><?php echo $notaReseller;?></textarea>
                                                        <textarea class="notaAgente" name="notaAgente" class="form-control mb-2" disabled><?php echo $notaAgente;?></textarea>
                                                    </div>
                                                    
                                                </div>
                                            </div>
                                    <!-- FINE LEAD -->
                                    
                                    <?php 
                                // echo "QUI";
                                }
                                $indiceLead++;
                            }
                        } else {
                        }
                        wp_reset_postdata();?>
                    </div>
                </div>
            </div>
        </div>
    <?php }
} else { ?>
    <div class="wrap">
        <div class="contaier">
            <div class="row">
                <div class="col-12 text-center">
                    <h3 class="text-center">Pagina riservata</h3>
                    <p class="text-center py-5"><a href="<?php echo home_url(); ?>/wp-login.php" class="btn-brand text-uppercase">ACCEDI</a></p>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<div class="modal fade" id="modificaLead" tabindex="-1" aria-labelledby="modificaLeadLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <p class="modal-title fs-5" id="modificaLeadLabel">Modifica Lead</p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/modifica-lead-plancia">
                <div class="modal-body">
                    <p>Stai per modificare il seguente lead:</p>
                    <input type="text" id="titoloModificaLead" name="titoloModificaLead" class="form-control mb-4" value="">
                    <div class="form-group mb-3 d-none">
                        <input type="text" id="idModificaLead" name="idModificaLead" class="form-control" value="" readonly>
                        <input type="text" id="campagnaIdModificaLead" name="campagnaIdModificaLead" class="form-control" value="" readonly>
                    </div>
                    <p class="text-black h5">CAMPAGNA</p>
                    <div class="form-group mb-3">
                        <label for="scegliCampagna" class="form-label">Campagna attuale:</label>
                        <input type="text" id="campagnaModificaLead" name="campagnaModificaLead" class="form-control" value="" readonly>
                        <label for="scegliCampagna" class="form-label">Sposta in:</label>
                        <select name="scegliCampagna" id="scegliCampagna" class="form-select">
                            <?php //SELEZIONO CAMPAGNE RELATIVE AL GESTORE
                           echo "<option>Scegli nuova campagna...</option>";
                            $the_queryCampagne = new WP_Query( array( 'post_type' => 'campagne', 'meta_key' => 'gestoreCampagna','meta_value' => $my_user) );
                            if ( $the_queryCampagne->have_posts() ) {
                                while ( $the_queryCampagne->have_posts() ) {
                                    $the_queryCampagne->the_post();
                                    $campId = get_the_ID();
                                    $campTitolo = get_the_title();
                                    echo "<option value='$campId'>$campTitolo</option>";
                                }
                            }
                            ?>
                        </select>
                        <p id="avvisoCambioCamp" class="d-none testo-rosso mt-3"><em>Attenzione: assicurati che questo lead sia in uno stato attivo nelle nuova campagna!</em></p>
                    </div>
                    <p class="text-black h5">STATO</p>
                    <div class="form-group mb-3">
                        <label for="statoModificaLead" class="form-label">Stato attuale: <span id="statoAttuale" class="bold-700 text-uppercase"></span><br>Modifica in:</label>
                        <select id="statoModificaLead" name="statoModificaLead" class="form-select">
                            <?php for ($s =0;$s <$elencoIdStatiTot;$s++) {
                                echo "<option value='$elencoStati[$s]'>$elencoStati[$s]</option>";
                            } ?>
                        </select>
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
                    <p class="text-black h5">NOTE</p>
                    <div class="form-group mb-3">
                        <label for="notaClienteMod" class="form-label">Nota cliente</label>
                        <textarea type="text" id="notaClienteMod" name="notaClienteMod" class="form-control" disabled></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label for="notaGestoreMod" class="form-label">Nota gestore</label>
                        <textarea type="text" id="notaGestoreMod" name="notaGestoreMod" class="form-control"></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label for="notaResellerMod" class="form-label">Nota reseller</label>
                        <textarea type="text" id="notaResellerMod" name="notaResellerMod" class="form-control" disabled></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label for="notaAgenteMod" class="form-label">Nota agente</label>
                        <textarea type="text" id="notaAgenteMod" name="notaAgenteMod" class="form-control" disabled></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde">Modifica lead</button>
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
            <form method="POST" action="<?php echo home_url(); ?>/cambia-stato">
                <div class="modal-body">
                    <p>Stai per cambaire stato al seguente lead: <span id="titoloLeadInSpan" class="text-black"></span></p>
                    <input type="text" id="titoloLeadCambioStato" name="titoloLeadCambioStato" class="form-control d-none" value="" readonly>
                    <input type="text" id="idLeadCambioStato" name="idLeadCambioStato" class="form-control d-none" value="" readonly>
                    <input type="text" id="campagnaProvenienzaCambioStato" name="campagnaProvenienzaCambioStato" class="form-control d-none" value="" readonly>
                    <input type="text" id="statoProvenienzaCambioStato" name="statoProvenienzaCambioStato" class="form-control d-none" value="" readonly>
                    <input type="text" id="agenteLead" name="agenteLead" class="form-control d-none" value="" readonly>
                    <input type="text" id="daDove" name="daDove" class="form-control d-none" value="plancia" readonly>

                    <div class="form-group mb-3">
                        <label for="nuovoStatoLead" class="form-label">Scegli nuovo stato:</label>
                        <?php //echo $numStati;?>

                        <div class="form-group mb-3">
                            <label for="nuovoStatoLead" class="form-label"><br>Cambia stato in:</label>
                            <select id="nuovoStatoLead" name="nuovoStatoLead" class="form-select" required>
                                <?php for ($s =0;$s <$elencoIdStatiTot;$s++) {
                                    echo "<option value='$elencoStati[$s]'>$elencoStati[$s]</option>";
                                } ?>
                            </select>
                        </div>

                        <!-- <select class="form-select" name="nuovoStatoLead" id="nuovoStatoLead" required>
                            <?php 
                            // for ($stato = 0; $stato < $numStati; $stato++) {
                                
                            //     // controllo se non sia uno stato esclusivo
                            //     $elencoRuoliEsclusiviStatiArrayTot = count($elencoRuoliEsclusiviStatiArray);
                            //     $permesso = 0;
                            //     for ($ruoli = 0; $ruoli < $elencoRuoliEsclusiviStatiArrayTot; $ruoli++) { 
                            //         if ($elencoRuoliEsclusiviStatiArray[$ruoli]==$ruolo || $ruolo=="amministrazione") {
                            //             $permesso = 1;
                            //         }

                            //     }
                            //     if ($permesso==1) {?>
                                    <option value='<?php //echo $nomeStati[$stato];?>'><?php //echo $nomeStati[$stato];?></option>
                                <?php //} ?>
                            <?php //} ?>
                        </select> -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde">Cambio stato</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php get_footer();?>

