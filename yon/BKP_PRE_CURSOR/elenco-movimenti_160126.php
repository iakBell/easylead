<?php
/*Template name: elenco movimenti*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_name = $current_user->display_name;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

    if ($ruolo == "amministrazione" || $ruolo == "administrator" || $ruolo == "analyst" || $ruolo == "subanalyst") {
        // CARICO IL POST DI TIPO SETTINGS IL CUI SLUG È MOVIMENTI
        $the_querySettings = new WP_Query( array( 'post_type' => 'settings', 'post_status' => 'publish', 'name' => 'movimenti' ) );
        if ( $the_querySettings->have_posts() ) {
            $the_querySettings->the_post();
            $settingsMovId = get_the_ID();
            $elencoTipoMov = get_post_meta($post->ID, 'elencoTipoMov', true);
            $elencoTipoMovArray = explode("|",$elencoTipoMov);
            $elencoTipoMovTot = count($elencoTipoMovArray);
            $elencoCoreMov = get_post_meta($post->ID, 'elencoCoreMov', true);
            $elencoCoreMovArray = explode("|",$elencoCoreMov);
            $elencoCoreMovTot = count($elencoCoreMovArray);
            $elencoStatiMov = get_post_meta($post->ID, 'elencoStatiMov', true);
            $elencoStatiMovArray = explode("|",$elencoStatiMov);
            $elencoStatiMovTot = count($elencoStatiMovArray);
            $elencoTagMov = get_post_meta($post->ID, 'elencoTagMov', true);
            $elencoTagMovArray = explode("|",$elencoTagMov);
            $elencoTagMovTot = count($elencoTagMovArray);
            $elencoVerificheMov = get_post_meta($post->ID, 'elencoVerificheMov', true);
            $elencoVerificheMovArray = explode("|",$elencoVerificheMov);
            $elencoVerificheMovTot = count($elencoVerificheMovArray);
        }
        wp_reset_postdata();
        // CARICO TUTTE LE AZIENDE
        $the_queryEmittenti = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish' ) );
        if ( $the_queryEmittenti->have_posts() ) {
            $tutteEmittentiTit = array();
            $tutteEmittentiID = array();
            while ( $the_queryEmittenti->have_posts() ) {
                $the_queryEmittenti->the_post();
                $emittTit = get_the_title();
                $emittId = get_the_ID();
                $tutteEmittentiTit []=$emittTit;
                $tutteEmittentiID []=$emittId;
            }
            $tutteEmittentiIDTot = count($tutteEmittentiID);
            wp_reset_postdata();
        }
        // CARICO TUTTI I KLIENTI
        $the_queryKlienti = new WP_Query( array( 'post_type' => 'klienti', 'post_status' => 'publish' ) );
        if ( $the_queryKlienti->have_posts() ) {
            $tuttiKlientiTit = array();
            $tuttiKlientiID = array();
            while ( $the_queryKlienti->have_posts() ) {
                $the_queryKlienti->the_post();
                $kliId = get_the_ID();
                $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                if ($kliTipo=="azienda") {
                    $kliTit = get_post_meta($post->ID, 'kliAziendaNome', true);
                } else {
                    $kliTit = get_post_meta($post->ID, 'kliNome', true).' '.get_post_meta($post->ID, 'kliCognome', true);
                }
                $tuttiKlientiTit []=$kliTit;
                $tuttiKlientiID []=$kliId;
            }
            $tuttiKlientiIDTot = count($tuttiKlientiID);
            wp_reset_postdata();
        }
        // CARICO TUTTE LE RISORSE
        $the_queryRisorse = new WP_Query( array( 'post_type' => 'risorse', 'post_status' => 'publish' ) );
        if ( $the_queryRisorse->have_posts() ) {
            $tutteRisorseTit = array();
            $tutteRisorseID = array();
            while ( $the_queryRisorse->have_posts() ) {
                $the_queryRisorse->the_post();
                $risTit = get_the_title();
                $risId = get_the_ID();
                $tutteRisorseTit []=$risTit;
                $tutteRisorseID []=$risId;
            }
            $tutteRisorseIDTot = count($tutteRisorseID);
            wp_reset_postdata();
        }
        // CARICO TUTTI I FORNITORI
        $the_queryFornitori = new WP_Query( array( 'post_type' => 'fornitori', 'post_status' => 'publish' ) );
        if ( $the_queryFornitori->have_posts() ) {
            $tuttiFornitoriTit = array();
            $tuttiFornitoriID = array();
            while ( $the_queryFornitori->have_posts() ) {
                $the_queryFornitori->the_post();
                $forTit = get_the_title();
                $forId = get_the_ID();
                $tuttiFornitoriTit []=$forTit;
                $tuttiFornitoriID []=$forId;
            }
            $tuttiFornitoriIDTot = count($tuttiFornitoriID);
            wp_reset_postdata();
        }
        // CARICO TUTTE LE IVE
        $the_queryIva = new WP_Query( array( 'post_type' => 'iva', 'post_status' => 'publish' ) );
        if ( $the_queryIva->have_posts() ) {
            $tutteIvaPerc = [];
            while ( $the_queryIva->have_posts() ) {
                $the_queryIva->the_post();
                $ivaTit = get_the_title();
                $ivaPerc = get_post_meta($post->ID, 'ivaPerc', true);
                $tutteIvaPerc []=$ivaPerc;
            }
            $tutteIvaPercTot = count($tutteIvaPerc);
            wp_reset_postdata();
        }
    ?>
<div class="wrap pt-0 pt-md-4 position-relative">
  <div class="position-absolute px-3 pb-2 text-center top-0 start-50 translate-middle-x"><button type="button" data-bs-toggle="modal" data-bs-target="#info" class="btn font-14 font-400 btn-comincia">Comincia da qui</button></div>
        <div class="container-fluid">
            <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
                <h1 class="mb-0"><strong>Movimenti</strong></h1>
                <?php if ($ruolo == "amministrazione" || $ruolo == "administrator" || $ruolo == "analyst" || $ruolo == "subanalyst") { ?>
                    <button title="Nuovo movimento" class='ms-auto bottoncino-verde' data-bs-toggle='modal' data-bs-target='#nuovoMov'><i class='ph ph-plus'></i></button>
                <?php } ?>
                <?php if ($ruolo == "amministrazione" || $ruolo == "administrator") { ?>
                    <button title="Modifica settings" class="ms-3 bottoncino-brand" data-bs-toggle='modal' data-bs-target='#settingsMov'><i class="ph-fill ph-gear-six"></i></button>
                    <a title="Vedi log di tutti i movimenti" href="<?php echo home_url(); ?>/log-movimenti" class="ms-3 bottoncino-brand"><i class="ph-fill ph-notebook"></i></a>
                <?php } ?>
            </div>
            <div class="col-12 d-flex justify-content-start align-items-center mb-3">
                <h3 class="mb-0">Dashboard</h3>
                <button title="Apri/chiudi i filtri" id="toggleDashboard" tyoe="button" class="bottoncino-arancione ms-4" ><i class="ph-fill ph-arrow-fat-lines-up"></i></button>
            </div>
            <div id="dashboard" class="col-12 mb-4 pb-4 border-bottom">
                <div class="row">
                    <div id="overviewDashboard" class="col-12 mb-4">
                        <?php
                        // Calcola i box di overview dopo aver raccolto i dati
                        // Questi valori saranno popolati dopo il ciclo dei movimenti
                        ?>
                        <div class="row g-3" id="boxOverview">
                            <!-- I box verranno popolati dopo il caricamento dei movimenti -->
                        </div>
                    </div>
                    <!-- Menu laterale filtri -->
                    <div class="col-12 col-lg-3 mb-4 mb-lg-0">
                        <div class="bg-white p-3 rounded shadow-sm h-100">
                            <h5 class="mb-3">Filtri</h5>
                            
                            <div class="mb-3">
                              <label for="filtroRagioneSociale" class="form-label small">Ragione Sociale</label>
                              <select id="filtroRagioneSociale" class="form-select form-select-sm">
                                    <option value="">Tutte</option>
                                    <?php for ($emitt=0;$emitt<$tutteEmittentiIDTot; $emitt++) {
                                      echo "<option value='$tutteEmittentiTit[$emitt]'>$tutteEmittentiTit[$emitt]</option>";
                                    } ?>
                                </select>
                              </div>
                              <div class="mb-3">
                                  <label for="filtroStato" class="form-label small">Stato</label>
                                  <select id="filtroStato" class="form-select form-select-sm">
                                      <option value="">Tutti</option>
                                      <?php for ($stato=0;$stato<$elencoStatiMovTot; $stato++) {
                                          echo "<option value='$elencoStatiMovArray[$stato]'>$elencoStatiMovArray[$stato]</option>";
                                      } ?>
                                  </select>
                              </div>
                            
                            <div class="mb-3">
                                <label for="filtroCore" class="form-label small">Core</label>
                                <select id="filtroCore" class="form-select form-select-sm">
                                    <option value="">Tutti</option>
                                    <?php for ($core=0;$core<$elencoCoreMovTot; $core++) {
                                        echo "<option value='$elencoCoreMovArray[$core]'>$elencoCoreMovArray[$core]</option>";
                                    } ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="filtroTipo" class="form-label small">Tipo</label>
                                <select id="filtroTipo" class="form-select form-select-sm">
                                    <option value="">Tutti</option>
                                    <?php for ($tipo=0;$tipo<$elencoTipoMovTot; $tipo++) {
                                        echo "<option value='$elencoTipoMovArray[$tipo]'>$elencoTipoMovArray[$tipo]</option>";
                                    } ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="filtroCliente" class="form-label small">Cliente</label>
                                <select id="filtroCliente" class="form-select form-select-sm">
                                    <option value="">Tutti</option>
                                    <?php for ($kli=0;$kli<$tuttiKlientiIDTot; $kli++) {
                                        echo "<option value='$tuttiKlientiTit[$kli]'>$tuttiKlientiTit[$kli]</option>";
                                    } ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="filtroRisorsa" class="form-label small">Risorsa</label>
                                <select id="filtroRisorsa" class="form-select form-select-sm">
                                    <option value="">Tutte</option>
                                    <?php for ($ris=0;$ris<$tutteRisorseIDTot; $ris++) {
                                        echo "<option value='$tutteRisorseTit[$ris]'>$tutteRisorseTit[$ris]</option>";
                                    } ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="filtroFornitore" class="form-label small">Fornitore</label>
                                <select id="filtroFornitore" class="form-select form-select-sm">
                                    <option value="">Tutti</option>
                                    <?php for ($for=0;$for<$tuttiFornitoriIDTot; $for++) {
                                        echo "<option value='$tuttiFornitoriTit[$for]'>$tuttiFornitoriTit[$for]</option>";
                                    } ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="filtroDataInizio" class="form-label small">Flusso: data inizio</label>
                                <input type="date" id="filtroDataInizio" class="form-control form-control-sm">
                            </div>
                            
                            <div class="mb-3">
                                <label for="filtroDataFine" class="form-label small">Flusso: data fine</label>
                                <input type="date" id="filtroDataFine" class="form-control form-control-sm">
                            </div>
                            
                            <button id="btnResetFiltri" class="bottoncino-arancione w-100" title="Reset Filtri"><i class="ph ph-arrows-clockwise me-2"></i></button>
                        </div>
                    </div>
                    <!-- Grafici -->
                    <div class="col-12 col-lg-9">
                        <div class="row">
                            <div class="col-12 col-xl-6 mb-4">
                                <div class="bg-white p-4 rounded shadow-sm h-100">
                                    <h5 class="mb-1">Entrate/Uscite</h5>
                                    <div id="dettagliFiltriMovimenti" class="mb-3 small text-muted"></div>
                                    <div style="max-width: 400px; margin: 0 auto;">
                                        <canvas id="graficoMovimenti"></canvas>
                                    </div>
                                    <div id="saldoNettoMovimenti" class="mt-3" style="color: #0047B2; font-size: 12px; padding: 10px 0; text-align: center;"></div>
                                    <div id="messaggioGraficoMovimenti" class="text-center py-5 d-none">
                                        <i class="ph ph-warning-circle" style="font-size: 48px; color: #FF9417;"></i>
                                        <p class="mt-3 mb-0">Nessun movimento da visualizzare, modifica i filtri a lato</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-xl-6 mb-4">
                                <div class="bg-white p-4 rounded shadow-sm h-100">
                                    <h5 class="mb-5">Grafico Movimenti</h5>
                                    <div style="max-width: 400px; margin: 0 auto;">
                                        <canvas id="movimentiChart"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="bg-white p-4 rounded shadow-sm h-100">
                                    <h5 class="mb-1">Andamento Temporale</h5>
                                    <div id="dettagliFiltriTemporale" class="mb-3 small text-muted"></div>
                                    <div>
                                        <canvas id="graficoTemporale"></canvas>
                                    </div>
                                    <div id="saldoNettoTemporale" class="mt-3" style="color: #0047B2; font-size: 12px; padding: 10px 0; text-align: center;"></div>
                                    <div id="messaggioGraficoTemporale" class="text-center py-5 d-none">
                                        <i class="ph ph-warning-circle" style="font-size: 48px; color: #FF9417;"></i>
                                        <p class="mt-3 mb-0">Nessun movimento da visualizzare, modifica i filtri a lato</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- INIZIO FILTRI -->
             <div class="col-12 d-flex justify-content-start align-items-center mb-3">
                <h3 class="mb-0">Filtri rapidi</h3>
                <button title="Apri/chiudi i filtri" id="toggleFiltriMov" tyoe="button" class="bottoncino-arancione ms-4" ><i class="ph-fill ph-arrow-fat-lines-up"></i></button>
            </div>
            <div id="filtri" class="col-12 py-2 mb-4 border-bottom border-top bg-white">
                <div class="mx-2 d-flex justify-content-start align-items-center flex-wrap font-14 pt-3" id="box-filtri">
                    <i class="ph ph-magnifying-glass me-3 font-20 mb-3"></i>
                    <div class="me-3 mb-3">
                        <select name='elencoEmittentiMov' class="form-select font-14" onchange="cercaCerca(this,'.mov','.movRagSoc')">
                            <option value="">Scegli ragione sociale...</option>
                            <?php for ($emitt=0;$emitt<$tutteEmittentiIDTot; $emitt++) {
                                echo "<option value='$tutteEmittentiTit[$emitt]'>$tutteEmittentiTit[$emitt]</option>";
                            } ?>
                        </select>
                    </div>
                    <div class="me-3 mb-3">
                        <select name="tipoMov" class="form-select font-14" onchange="cercaCerca(this,'.mov','.movTipo')">
                            <option value="">Scegli tipo...</option>
                            <?php for ($tipo=0;$tipo<$elencoTipoMovTot; $tipo++) {
                                echo "<option value='$elencoTipoMovArray[$tipo]'>$elencoTipoMovArray[$tipo]</option>";
                            } ?>
                        </select>
                    </div>
                    <div class="me-3 mb-3">
                        <select name="coreMov" class="form-select font-14" onchange="cercaCerca(this,'.mov','.movCore')">
                            <option value="">Scegli core...</option>
                            <?php for ($core=0;$core<$elencoCoreMovTot; $core++) {
                                echo "<option value='$elencoCoreMovArray[$core]'>$elencoCoreMovArray[$core]</option>";
                            } ?>
                        </select>
                    </div>
                    <div class="me-3 mb-3">
                        <input name="causaleMov" type="text" class="form-control font-14" onkeyup="cercaCerca(this,'.mov','.movCausale')" placeholder="Causale..." style="width:180px">
                    </div>
                    <div class="me-3 mb-3">
                        <input name="destinatarioMov" type="text" class="form-control font-14" onkeyup="cercaCerca(this,'.mov','.movDestinatario')" placeholder="Destinatario..." style="width:180px">
                    </div>
                    <div class="me-3 mb-3">
                        <select name="statoMov" class="form-select font-14" onchange="cercaCerca(this,'.mov','.movStato')">
                            <option value="">Scegli stato...</option>
                            <?php for ($stato=0;$stato<$elencoStatiMovTot; $stato++) {
                                echo "<option value='$elencoStatiMovArray[$stato]'>$elencoStatiMovArray[$stato]</option>";
                            } ?>
                        </select>
                    </div>
                    <div class="me-3 mb-3">
                        <select name="tagMov" class="form-select font-14" onchange="cercaCerca(this,'.mov','.movTag')">
                            <option value="">Scegli tag...</option>
                            <?php for ($tag=0;$tag<$elencoTagMovTot; $tag++) {
                                echo "<option value='$elencoTagMovArray[$tag]'>$elencoTagMovArray[$tag]</option>";
                            } ?>
                        </select>
                    </div>
                    <div class="me-3 mb-3 d-flex justify-content-start align-items-center">
                        <p class='me-3 mb-0'>Data inserimento dal:</p>
                        <input type="date" class="form-control font-14 me-3 fit-content" value="" id="dataDaMovIns" name="dataDaMovIns">
                    </div>
                    <div class="me-3 mb-3 d-flex justify-content-start align-items-center">
                        <p class='me-3 mb-0'>al:</p>
                        <input type="date" class="form-control font-14 me-3 fit-content" value="" id="dataAlMovIns" name="dataAlMovIns">
                        <button title="cerca per data inserimento" type="button" id="btnCercaDataIns" class="bottoncino-verde" onclick="cercaPerData('#dataDaMovIns','#dataAlMovIns','.mov','.movDataInserimento')"><i class="ph ph-check"></i></button>
                    </div>
                    <div class="me-3 mb-3 d-flex justify-content-start align-items-center">
                        <p class='me-3 mb-0'>Data flusso dal:</p>
                        <input type="date" class="form-control font-14 me-3 fit-content" value="" id="dataDaMov" name="dataDaMov">
                    </div>
                    <div class="me-3 mb-3 d-flex justify-content-start align-items-center">
                      <p class='me-3 mb-0'>al:</p>
                      <input type="date" class="form-control font-14 me-3 fit-content" value="" id="dataAlMov" name="dataAlMov">
                      <button title="cerca per data flusso" type="button" id="btnCercaDataFlusso" class="bottoncino-verde" onclick="cercaPerData('#dataDaMov','#dataAlMov','.mov','.movDataFlusso')"><i class="ph ph-check"></i></button>
                      <button title="azzera tutti i filtri" id="resetFiltriMov" type="button" class="ms-3 bottoncino-arancione"><i class="ph-fill ph-eraser"></i></button>
                    </div>
                    <div id="movCollegati" class="w-100 my-3 bg-white d-none justify-content-center align-items-center">
                      <button title="Seleziona visibili" onclick="selezionaMovVisibili()" type="button" class="btn btn-arancione mx-3"><i class="ph-fill ph-selection-all"></i> Seleziona visibili</button>
                      <button title="Deseleziona tutti" onclick="deselezionaTutti()" type="button" class="btn btn-arancione mx-3"><i class="ph ph-selection-slash"></i> Deseleziona tutti</button>
                      <button title="Modifica i movimenti selezionati" type="button" class="btn btn-arancione mx-3" id="btnModificaMovCollegati" data-bs-toggle="modal" data-bs-target="#modificaMovCollegati"><i class="ph ph-pencil"></i> Modifica selezionati</button>
                    </div>
                  </div>
            </div>
            <!-- FINE FILTRI -->
            <div class="col-12">
                    <div class="table-responsive">
                        <table class="table font-12">
                            <thead>
                                <tr id='elenco_fornitori'>
                                    <th scope="col"><i class="ph ph-selection"></i></th>
                                    <th scope="col">Data Inserimento</th>
                                    <th scope="col">Data flusso</th>
                                    <th scope="col">Ricorrenza</th>
                                    <th scope="col">Ragione Sociale</th>
                                    <th scope="col">Tipo</th>
                                    <th scope="col">Core</th>
                                    <th scope="col">Causale</th>
                                    <th scope="col">Destinatario</th>
                                    <th scope="col">Stato</th>
                                    <th scope="col">Tag</th>
                                    <th scope="col">Importo</th>
                                    <th scope="col">IVA</th>
                                    <th scope="col">Verifica</th>
                                    <th scope="col" class="text-center"><i class="ph ph-paperclip font-20"></i></th>
                                    <th scope="col">Azioni</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                // Inizializza variabili per i totali dell'anno corrente
                                $annoCorrente = date('Y');
                                $totaleEntrateAnno = 0;
                                $totaleUsciteAnno = 0;
                                $numEntrateAnno = 0;
                                $numUsciteAnno = 0;
                                if ($ruolo == "subanalyst") {
                                  $the_queryMov = new WP_Query( array( 'post_type' => 'movimenti', 'post_status' => 'publish','orderby' => 'meta_value', 'meta_key' => 'movDataInserimento', 'author' => $my_user_id ) );
                                } else {
                                  $the_queryMov = new WP_Query( array( 'post_type' => 'movimenti', 'post_status' => 'publish','orderby' => 'meta_value', 'meta_key' => 'movDataInserimento' ) );
                               }
                                if ( $the_queryMov->have_posts() ) {
                                    while ( $the_queryMov->have_posts() ) {
                                        $the_queryMov->the_post();
                                        $movId = get_the_ID();
                                        $movTitolo = get_the_title();
                                        $movContenuto = get_the_content();
                                        $movAuthor = get_the_author_meta( 'ID' );
                                        $movDataInserimento = get_post_meta($movId, 'movDataInserimento', true);
                                        // Converti data inserimento da yyyy-mm-dd a dd/mm/yyyy
                                        if ($movDataInserimento && strpos($movDataInserimento, '-') !== false) {
                                            $dataParti = explode('-', $movDataInserimento);
                                            if (count($dataParti) == 3) {
                                                $movDataInserimento = $dataParti[2] . '/' . $dataParti[1] . '/' . $dataParti[0];
                                            }
                                        }
                                        
                                        $movDataFlusso = get_post_meta($movId, 'movDataFlusso', true);
                                        // Converti data flusso da yyyy-mm-dd a dd/mm/yyyy
                                        if ($movDataFlusso && strpos($movDataFlusso, '-') !== false) {
                                            $dataParti = explode('-', $movDataFlusso);
                                            if (count($dataParti) == 3) {
                                                $movDataFlusso = $dataParti[2] . '/' . $dataParti[1] . '/' . $dataParti[0];
                                            }
                                        }
                                        
                                        $movRagSoc = get_post_meta($movId, 'movRagSoc', true);
                                        for ($emitt=0;$emitt<$tutteEmittentiIDTot; $emitt++) {
                                            if ($tutteEmittentiID[$emitt] == $movRagSoc) {
                                                $movRagSocNome = $tutteEmittentiTit[$emitt];
                                            }
                                        }
                                        $movTipo = get_post_meta($movId, 'movTipo', true);
                                        $movCore = get_post_meta($movId, 'movCore', true);
                                        $movCausale = get_post_meta($movId, 'movCausale', true);
                                        $movDestinatario = get_post_meta($movId, 'movDestinatario', true);
                                        $movDestinatarioTipo = get_post_meta($movId, 'movDestinatarioTipo', true);
                                        if ($movDestinatarioTipo == "klienti") {
                                            for ($kli=0;$kli<$tuttiKlientiIDTot; $kli++) {
                                                if ($tuttiKlientiID[$kli] == $movDestinatario) {
                                                    $movDestinatarioNome = $tuttiKlientiTit[$kli];
                                                    break;
                                                }
                                            }
                                            unset ($kli);
                                        } elseif ($movDestinatarioTipo == "fornitori") {
                                            for ($for=0;$for<$tuttiFornitoriIDTot; $for++) {
                                                if ($tuttiFornitoriID[$for] == $movDestinatario) {
                                                    $movDestinatarioNome = $tuttiFornitoriTit[$for];
                                                    break;
                                                }
                                            }
                                            unset ($for);
                                        } else {
                                            for ($ris=0;$ris<$tutteRisorseIDTot; $ris++) {
                                                if ($tutteRisorseID[$ris] == $movDestinatario) {
                                                    $movDestinatarioNome = $tutteRisorseTit[$ris];
                                                    break;
                                                }
                                            }
                                            unset ($ris);
                                        }
                                        $movStato = get_post_meta($movId, 'movStato', true);
                                        $movTag = get_post_meta($movId, 'movTag', true);
                                        $movImporto = get_post_meta($movId, 'movImporto', true);
                                        $movImportoCent = get_post_meta($movId, 'movImportoCent', true);
                                        $movImportoCent = str_pad($movImportoCent, 2, '0', STR_PAD_LEFT);
                                        $movTipoIVA = get_post_meta($movId, 'movTipoIVA', true);
                                        $movIVA = get_post_meta($movId, 'movIVA', true);
                                        // Formatta IVA con 2 decimali in formato euro
                                        $movIVAFormattata = number_format(floatval($movIVA), 2, ',', '');
                                        $movVerifica = get_post_meta($movId, 'movVerifica', true);
                                        $movNote = get_post_meta($movId, 'movNote', true);   
                                        $movRicorrente = get_post_meta($movId, 'movRicorrente', true);
                                        $movRicCodice = get_post_meta($post->ID, 'movRicCodice', true);
                                        // RECUPERO EVENTUALI ALLEGATI
                                        $args = array(
                                                'post_type' => 'attachment',
                                                'numberposts' => -1,
                                                'post_status' => null,
                                                'post_parent' => $movId,
                                                'orderby' => 'title',
                                                'order' => 'ASC'
                                        );
                                        $attachments = get_posts( $args );
                                        // Calcola totali per overview dell'anno corrente
                                        $movDataFlussoOriginale = get_post_meta($movId, 'movDataFlusso', true);
                                        if ($movDataFlussoOriginale && strpos($movDataFlussoOriginale, '-') !== false) {
                                            $dataPartiAnno = explode('-', $movDataFlussoOriginale);
                                            $annoMovimento = $dataPartiAnno[0];
                                            
                                            if ($annoMovimento == $annoCorrente) {
                                                // Calcola importo totale comprensivo di IVA
                                                $importoTotale = floatval($movImporto) + (floatval($movImportoCent) / 100) + floatval($movIVA);
                                                
                                                // Verifica il tipo di movimento
                                                $movTipoLower = strtolower($movTipo);
                                                if (strpos($movTipoLower, 'entrata') !== false || strpos($movTipoLower, 'incasso') !== false || strpos($movTipoLower, 'ricavo') !== false) {
                                                    $totaleEntrateAnno += $importoTotale;
                                                    $numEntrateAnno++;
                                                } elseif (strpos($movTipoLower, 'uscita') !== false || strpos($movTipoLower, 'spesa') !== false || strpos($movTipoLower, 'costo') !== false) {
                                                    $totaleUsciteAnno += $importoTotale;
                                                    $numUsciteAnno++;
                                                }
                                            }
                                        }

                                        // INIZIO SCHEDA CLIENTE
                                        echo "<tr id='mov_$movId' class='mov bg-light'>";
                                            echo "<td><input onclick='selezionaMov()' type='checkbox' class='movSelezione' value='$movId'></td>";
                                            echo "<td class='movDataInserimento'>$movDataInserimento</td>";
                                            echo "<td class='movDataFlusso'>$movDataFlusso</td>";
                                            echo "<td class='movRicorrente'>$movRicorrente</td>";
                                            echo "<td><span class='movRagSoc'>$movRagSocNome</span><span class='movRagSocID d-none'>$movRagSoc</span><span class='codice d-none'>$movRicCodice</span></td>";
                                            echo "<td class='movTipo'>$movTipo</td>";
                                            echo "<td class='movCore'>$movCore</td>";
                                            echo "<td class='movCausale'>$movCausale</td>";
                                            echo "<td><span class='movDestinatarioTipo d-none'>$movDestinatarioTipo</span><span class='movDestinatario'>$movDestinatarioNome</span><span class='movDestinatarioID d-none'>$movDestinatario</span></td>";
                                            echo "<td class='movStato'>$movStato</td>";
                                            echo "<td class='movTag'>$movTag</td>";
                                            echo "<td><span class='movImporto'>$movImporto</span>,<span class='movImportoCent'>$movImportoCent</span> €</td>";
                                            echo "<td><span class='movIVA d-none'>$movIVA</span><span class='movIVADisplay'>$movIVAFormattata</span><span class='movTipoIVA d-none'>$movTipoIVA</span> €</td>";
                                            echo "<td><span class='movVerifica'>$movVerifica</span><span class='movNote d-none'>$movNote</span></td>";
                                            echo "<td>";
                                            if ( $attachments ) {
                                              foreach ( $attachments as $attachment ) {
                                                  // $controllo_nome = apply_filters( 'the_title', $attachment->post_title );
                                                  $attachment_metadata = wp_get_attachment_metadata( $attachment->ID );
                                                  $IDfile = $attachment->ID;
                                                  $nomeCompletoFile = home_url()."/wp-content/uploads/".$attachment->post_title;
                                                  $pesoFile = $attachment_metadata['filesize'];
                                                  $pesoFile = $pesoFile/1000;
                                                  $pesoFile = number_format($pesoFile,0);
                                                  ?>
                                                      <div class="d-flex justify-content-center align-items-center">
                                                        <a href="<?php echo $nomeCompletoFile;?>" class="bottoncino-brand" target="_blank" title="<?php echo $attachment->post_title;?>">
                                                          <i class="ph-bold ph-eye"></i>
                                                        </a>
                                                        <button title="elimina allegato" data-bs-toggle='modal' data-bs-target='#formEliminaFile' onclick="jQuery('#formEliminaFile').find('form').prop('action','<?php echo home_url(); ?>/cancella-file?IDfile=<?php echo $IDfile;?>&rdc=elenco-movimenti&pTp=nn&pID=nn'),jQuery('#fileDaEliminare').text('<?php echo $attachment->post_title;?>')" class="bottoncino-rosso ms-3"><i class="ph ph-file-x"></i></button>
                                                        <!-- <a title="elimina allegato" href="/cancella-file?IDfile=<?php //echo $IDfile;?>&rdc=elenco-movimenti&pTp=nn&pID=nn" class="bottoncino-rosso ms-3"><i class="ph ph-file-x"></i></a> -->
                                                      </div>
                                                      <?php
                                              }
                                            } else {
                                              echo "<div class='d-flex justify-content-center align-items-center'>";
                                                echo "<button title='Aggiungi allegato' onclick='jQuery(\"#IdContenuto\").val($movId);' data-bs-toggle='modal' data-bs-target='#aggiungiAllegato' class='bottoncino-verde mx-3'><i class='ph ph-file-plus'></i></button>";
                                              echo "</div>";
                                            }
                                            echo "</td>";
                                            echo "<td>";
                                                echo "<div class='d-flex justify-content-end align-items-center'>";
                                                echo "<span class='movTitolo d-none'>$movTitolo</span>";
                                                if ($ruolo == "amministrazione" || $ruolo == "administrator") {
                                                  if ($movContenuto != "") {
                                                    echo "<div class='movContenuto d-none'>$movContenuto</div>";
                                                  } else { 
                                                    echo "<div class='movContenuto d-none'>Nessun log disponibile per questo movimento</div>";
                                                  }
                                                  if ($movRicCodice) {
                                                    echo "<button title='Visualizza movimenti collegati' onclick='movCollegati(\"$movRicCodice\")' class='bottoncino-brand me-2'><i class='ph ph-crosshair'></i></button>";
                                                  }
                                                  echo "<button title='Visualizza log movimento' onclick='logMov($movId)' class='bottoncino-brand me-2' data-bs-toggle='modal' data-bs-target='#logMov'><i class='ph ph-notebook'></i></button>";
                                                  echo "<button title='Modifica movimento' onclick='modificaMov($movId)' class='bottoncino-arancione mx-2' data-bs-toggle='modal' data-bs-target='#modificaMov'><i class='ph-fill ph-pencil'></i></button>";
                                                  echo "<button title='Elimina movimento' onclick='jQuery(\"#eliminaMovId\").val($movId); jQuery(\"#eliminaMovTit\").text(\"$movDataInserimento - $movDataFlusso - $movRagSocNome\");' class='bottoncino-rosso mx-2' data-bs-toggle='modal' data-bs-target='#eliminaMov'><i class='ph ph-trash'></i></button>";
                                                }
                                                echo "</div>";
                                            echo "</td>";
                                        echo "</tr>";// FINE SCHEDA MOVIMENTO
                                    }
                                    wp_reset_postdata();
                                } else {
                                    echo "<tr><td colspan='15'><em>Non ci sono ancora movimenti</em></td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="nuovoMov" tabindex="-1" aria-labelledby="nuovoMovLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="nuovoMovLabel">Nuovo movimento</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/nuovo-movimento" name="registraNuovoMov" onsubmit="return false;">
                    <?php wp_nonce_field('nuovo_movimento_action', '_wpnonce'); ?>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <p class="font-12"><em>Per modificare i valori delle select "tipo", "core", "stato", "tag" e "verifica", chiudi questa finestra e fai click sul bottone <i class="ph-fill ph-gear-six testo-blu font-20"></i></em></p>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='nuovaRisorsaNome' class="testo-blu">Data inserimento*</label>
                                <input type='date' name='nuovoMovDataInserimento' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='nuovaRisorsaCognome'>Data flusso</label>
                                <input type='date' name='nuovoMovDataFlusso' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='nuovaRisorsaDataNascita' class="testo-blu">Ragione sociale*</label>
                                <select name='nuovoMovRagSoc' class='form-select'>
                                    <option value=''>Scegli la ragione sociale...</option>
                                    <?php for ($emitt=0;$emitt<$tutteEmittentiIDTot; $emitt++) {
                                        echo "<option value='$tutteEmittentiID[$emitt]'>$tutteEmittentiTit[$emitt]</option>";
                                    } ?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='nuovoMovTipo'>Tipo</label>
                                <select name='nuovoMovTipo' class='form-select'>
                                    <option value=''>Scegli il tipo...</option>
                                    <?php for ($tipo=0;$tipo<$elencoTipoMovTot; $tipo++) {
                                        echo "<option value='$elencoTipoMovArray[$tipo]'>$elencoTipoMovArray[$tipo]</option>";
                                    } ?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='nuovoMovCore'>Core</label>
                                <select name='nuovoMovCore' class='form-select'>
                                    <option value=''>Scegli il core...</option>
                                    <?php for ($core=0;$core<$elencoCoreMovTot; $core++) {
                                        echo "<option value='$elencoCoreMovArray[$core]'>$elencoCoreMovArray[$core]</option>";
                                    } ?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='nuovoMovCausale'>Causale</label>
                                <input type='text' name='nuovoMovCausale' class='form-control' value=''>
                            </div>
                            <h4 class="col-12 bg-light mb-0 py-3 testo-blu">Destinatario*</h4>
                            <input type='text' name='nuovoMovDestinatario' class='form-control d-none' value='' >
                            <input type='text' name='nuovoMovDestinatarioTipo' class='form-control d-none' value='' >
                            <div class='pb-3 col-12 col-md-6 bg-light'>
                                <label for='tipologiaKli'>Tipologia</label>
                                <select id='tipologiaKli' name='tipologiaKli' class='form-select' onchange="toggleTipoKliDivs('tipologiaKli');">
                                    <option value=''>Scegli tipologia di destinatario...</option>
                                    <option value='tipoKli'>Cliente</option>
                                    <option value='tipoRis'>Risorsa</option>
                                    <option value='tipoFor'>Fornitore</option>
                                </select>
                            </div>
                            <div class='pb-3 col-12 col-md-6 bg-light'>
                              <div id='tipoKli' class="d-none">
                                <label for='nuovoMovDestinatarioKli'>Cliente</label>
                                <select id='nuovoMovDestinatarioKli' name='nuovoMovDestinatarioKli' class='form-select' onchange="jQuery('input[name=\'nuovoMovDestinatario\']').val(jQuery(this).val()); jQuery('input[name=\'nuovoMovDestinatarioTipo\']').val('klienti');jQuery('#nuovoMovDestinatarioRisorsa').val('')">
                                    <option value=''>Scegli il destinatario...</option>
                                    <?php for ($kli=0;$kli<$tuttiKlientiIDTot; $kli++) {
                                        echo "<option value='$tuttiKlientiID[$kli]'>$tuttiKlientiTit[$kli]</option>";
                                    } 
                                    unset ($kli);
                                    ?>
                                </select>
                              </div>
                              <div id='tipoRis' class="d-none">
                                <label for='nuovoMovDestinatarioRisorsa'>Risorsa</label>
                                <select id='nuovoMovDestinatarioRisorsa' name='nuovoMovDestinatarioRisorsa' class='form-select' onchange="jQuery('input[name=\'nuovoMovDestinatario\']').val(jQuery(this).val()); jQuery('input[name=\'nuovoMovDestinatarioTipo\']').val('risorse');jQuery('#nuovoMovDestinatarioKli').val('')">
                                    <option value=''>Scegli il destinatario...</option>
                                    <?php for ($ris=0;$ris<$tutteRisorseIDTot; $ris++) {
                                        echo "<option value='$tutteRisorseID[$ris]'>$tutteRisorseTit[$ris]</option>";
                                    } 
                                    unset ($ris);
                                    ?>
                                </select>
                              </div>
                              <div id='tipoFor' class="d-none">
                                <label for='nuovoMovDestinatarioFornitore'>Fornitore</label>
                                <select id='nuovoMovDestinatarioFornitore' name='nuovoMovDestinatarioFornitore' class='form-select' onchange="jQuery('input[name=\'nuovoMovDestinatario\']').val(jQuery(this).val()); jQuery('input[name=\'nuovoMovDestinatarioTipo\']').val('fornitori');jQuery('#nuovoMovDestinatarioKli').val('')">
                                    <option value=''>Scegli il destinatario...</option>
                                    <?php for ($for=0;$for<$tuttiFornitoriIDTot; $for++) {
                                        echo "<option value='$tuttiFornitoriID[$for]'>$tuttiFornitoriTit[$for]</option>";
                                    } 
                                    unset ($for);
                                    ?>
                                </select>
                              </div>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='nuovoMovStato'>Stato</label>
                                <select name='nuovoMovStato' class='form-select'>
                                    <option value=''>Scegli...</option>
                                    <?php for ($stato=0;$stato<$elencoStatiMovTot; $stato++) {
                                        echo "<option value='$elencoStatiMovArray[$stato]'>$elencoStatiMovArray[$stato]</option>";
                                    } ?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='nuovoMovTag'>Tag</label>
                                <select name='nuovoMovTag' class='form-select'>
                                    <option value=''>Scegli...</option>
                                    <?php for ($tag=0;$tag<$elencoTagMovTot; $tag++) {
                                        echo "<option value='$elencoTagMovArray[$tag]'>$elencoTagMovArray[$tag]</option>";
                                    } ?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='nuovoMovVerifica'>Verifica</label>
                                <select name='nuovoMovVerifica' class='form-select'>
                                    <option value=''>Scegli...</option>
                                    <?php for ($verifica=0;$verifica<$elencoVerificheMovTot; $verifica++) {
                                        echo "<option value='$elencoVerificheMovArray[$verifica]'>$elencoVerificheMovArray[$verifica]</option>";
                                    } ?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-5'>
                                <label for='nuovoMovImporto' class="testo-blu">Importo*</label>
                                <div class="d-flex justify-content-start align-items-center">
                                <input type='number' onchange='calcolaIVAMov()' name='nuovoMovImporto' id='nuovoMovImporto' class='form-control' value=''>,
                                <input type='number' onchange='calcolaIVAMov()' name='nuovoMovImportoCent' id='nuovoMovImportoCent' class='form-control' value='00' min='0' max='99' step='1'> <p class="mb-0 mx-2">€</p>
                                </div>
                            </div>
                            <div class='mb-3 col-12 col-md-2'>
                                <label for='nuovoMovTipoIVA' class="testo-blu">Percentuale IVA*</label>
                                <select name='nuovoMovTipoIVA' id='nuovoMovTipoIVA' class='form-select' onchange='calcolaIVAMov()'>
                                    <option value=''>Scegli l'IVA...</option>
                                    <?php for ($iva=0;$iva<$tutteIvaPercTot; $iva++) {
                                        echo "<option value='$tutteIvaPerc[$iva]'>$tutteIvaPerc[$iva]</option>";
                                    } ?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-5'>
                                <label for='nuovoMovIVA' class="testo-blu">IVA*</label>
                                <div class="d-flex justify-content-start align-items-center">
                                    <input type='number' name='nuovoMovIVA' id='nuovoMovIVA' class='form-control bg-light' value='' step='0.01' readonly> <p class="mb-0 mx-2">€</p>
                                </div>
                            </div>
                            <div class='mb-3 col-12'>
                                <h4>Ricorrente?</h4>
                                <div class="d-flex justify-content-start align-items-center">
                                  <p class="mb-0 mx-2">Numero di ricorrenze: </p>
                                  <input type='number' name='nuovoMovRipete' id='nuovoMovRipete' class='form-control' value='' step='1' min='1' style="width: 100px;">
                                  <p class="mb-0 mx-2">Frequenza in mesi: </p>
                                  <input type='number' name='nuovoMovFrequenza' id='nuovoMovFrequenza' class='form-control' value='' step='1' min='1' style="width: 100px;">
                                </div>
                            </div>
                            <div class='mb-3 col-12'>
                                <p class="text-muted font-12">Lascia vuoto se non ricorrente, altrimenti inserisci il numero di volte e la frequenza in mesi<br>
                                Se è ricorrente, il movimento verrà ripetuto per il numero di volte specificato e le date verranno calcolate automaticamente in base alle volte e alla frequenza</p>
                            </div>
                            <div class='mb-3 col-12'>
                                <label for='nuovoMovNote'>Note</label>
                                <textarea type='email' name='nuovoMovNote' class='form-control' ></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                        <button type="button" class="btn btn-verde" onclick="validaFormNuovoMov()">Registra</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
   
    <div class="modal fade" id="modificaMov" tabindex="-1" aria-labelledby="modificaMovLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content"> 
                <div class="modal-header">
                    <h3 class="" id="modificaMovLabel">Modifica movimento</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/modifica-movimento" name="registraModificaMov" onsubmit="return false;">
                    <?php wp_nonce_field('modifica_movimento_action', '_wpnonce'); ?>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <p class="font-12"><em>Per modificare i valori delle select "tipo", "core", "stato", "tag" e "verifica", chiudi questa finestra e fai click sul bottone <i class="ph-fill ph-gear-six testo-blu font-20"></i></em></p>
                                <input type='text' id='modificaMovID' name='modificaMovID' class='form-control d-none' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='modificaMovDataInserimento' class="testo-blu">Data inserimento*</label>
                                <input type='date' id='modificaMovDataInserimento' name='modificaMovDataInserimento' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='modificaMovDataFlusso'>Data flusso</label>
                                <input type='date' id='modificaMovDataFlusso' name='modificaMovDataFlusso' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='modificaMovRagSoc' class="testo-blu">Ragione sociale*</label>
                                <select id='modificaMovRagSoc' name='modificaMovRagSoc' class='form-select'>
                                    <option value=''>Scegli la ragione sociale...</option>
                                    <?php for ($emitt=0;$emitt<$tutteEmittentiIDTot; $emitt++) {
                                        echo "<option value='$tutteEmittentiID[$emitt]'>$tutteEmittentiTit[$emitt]</option>";
                                    } 
                                    unset ($emitt);?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='modificaMovTipo'>Tipo</label>
                                <select id='modificaMovTipo' name='modificaMovTipo' class='form-select'>
                                    <option value=''>Scegli il tipo...</option>
                                    <?php for ($tipo=0;$tipo<$elencoTipoMovTot; $tipo++) {
                                        echo "<option value='$elencoTipoMovArray[$tipo]'>$elencoTipoMovArray[$tipo]</option>";
                                    } 
                                    unset ($tipo);?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='modificaMovCore'>Core</label>
                                <select id='modificaMovCore' name='modificaMovCore' class='form-select'>
                                    <option value=''>Scegli il core...</option>
                                    <?php for ($core=0;$core<$elencoCoreMovTot; $core++) {
                                        echo "<option value='$elencoCoreMovArray[$core]'>$elencoCoreMovArray[$core]</option>";
                                    } 
                                    unset ($core);?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='modificaMovCausale'>Causale</label>
                                <input type='text' id='modificaMovCausale' name='modificaMovCausale' class='form-control' value=''>
                            </div>
                            <h4 class="col-12 bg-light mb-0 py-3 testo-blu">Destinatario*</h4>
                            <input type='text' id='modificaMovDestinatario' name='modificaMovDestinatario' class='form-control d-none' value='' >
                            <input type='text' id='modificaMovDestinatarioTipo' name='modificaMovDestinatarioTipo' class='form-control d-none' value='' >
                            <div class='pb-3 col-12 col-md-6 bg-light'>
                              <label for='tipologiaKli2'>Tipologia</label>
                                <select id='tipologiaKli2' name='tipologiaKli2' class='form-select' onchange="toggleTipoKliDivs('tipologiaKli2');">
                                    <option value=''>Scegli tipologia di destinatario...</option>
                                    <option value='tipoKli2'>Cliente</option>
                                    <option value='tipoRis2'>Risorsa</option>
                                    <option value='tipoFor2'>Fornitore</option>
                                </select>
                            </div>
                            <div class='pb-3 col-12 col-md-6 bg-light'>
                              <div id='tipoKli2' class="d-none">
                                <label for='modificaMovDestinatarioKli'>Cliente</label>
                                <select id='modificaMovDestinatarioKli' name='modificaMovDestinatarioKli' class='form-select' onchange="jQuery('input[name=\'modificaMovDestinatario\']').val(jQuery(this).val()); jQuery('input[name=\'modificaMovDestinatarioTipo\']').val('klienti');jQuery('#modificaMovDestinatarioRisorsa').val('')">
                                    <option value=''>Scegli il destinatario...</option>
                                    <?php for ($kli=0;$kli<$tuttiKlientiIDTot; $kli++) {
                                        echo "<option value='$tuttiKlientiID[$kli]'>$tuttiKlientiTit[$kli]</option>";
                                    } 
                                    unset ($kli);?>
                                </select>
                              </div>
                              <div id='tipoRis2' class="d-none">
                                <label for='modificaMovDestinatarioRisorsa'>Risorsa</label>
                                <select id='modificaMovDestinatarioRisorsa' name='modificaMovDestinatarioRisorsa' class='form-select' onchange="jQuery('input[name=\'modificaMovDestinatario\']').val(jQuery(this).val()); jQuery('input[name=\'modificaMovDestinatarioTipo\']').val('risorse');jQuery('#modificaMovDestinatarioKli').val('')">
                                    <option value=''>Scegli il destinatario...</option>
                                    <?php for ($ris=0;$ris<$tutteRisorseIDTot; $ris++) {
                                        echo "<option value='$tutteRisorseID[$ris]'>$tutteRisorseTit[$ris]</option>";
                                    } 
                                    unset ($ris);?>
                                </select>
                              </div>
                              <div id='tipoFor2' class="d-none">
                                <label for='modificaMovDestinatarioFornitore'>Fornitore</label>
                                <select id='modificaMovDestinatarioFornitore' name='modificaMovDestinatarioFornitore' class='form-select' onchange="jQuery('input[name=\'modificaMovDestinatario\']').val(jQuery(this).val()); jQuery('input[name=\'modificaMovDestinatarioTipo\']').val('fornitori');jQuery('#modificaMovDestinatarioKli').val('')">
                                    <option value=''>Scegli il destinatario...</option>
                                    <?php for ($for=0;$for<$tuttiFornitoriIDTot; $for++) {
                                        echo "<option value='$tuttiFornitoriID[$for]'>$tuttiFornitoriTit[$for]</option>";
                                    } 
                                    unset ($for);?>
                                </select>
                              </div>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='modificaMovStato'>Stato</label>
                                    <select id='modificaMovStato' name='modificaMovStato' class='form-select'>
                                    <option value=''>Scegli...</option>
                                    <?php for ($stato=0;$stato<$elencoStatiMovTot; $stato++) {
                                        echo "<option value='$elencoStatiMovArray[$stato]'>$elencoStatiMovArray[$stato]</option>";
                                    } 
                                    unset ($stato);?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='modificaMovTag'>Tag</label>
                                <select name='modificaMovTag' class='form-select'>
                                    <option value=''>Scegli...</option>
                                    <?php for ($tag=0;$tag<$elencoTagMovTot; $tag++) {
                                        echo "<option value='$elencoTagMovArray[$tag]'>$elencoTagMovArray[$tag]</option>";
                                    } 
                                    unset ($tag);?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='modificaMovVerifica'>Verifica</label>
                                <select id='modificaMovVerifica' name='modificaMovVerifica' class='form-select'>
                                    <option value=''>Scegli...</option>
                                    <?php for ($verifica=0;$verifica<$elencoVerificheMovTot; $verifica++) {
                                        echo "<option value='$elencoVerificheMovArray[$verifica]'>$elencoVerificheMovArray[$verifica]</option>";
                                    } 
                                    unset ($verifica);?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-5'>
                                <label for='modificaMovImporto' class="testo-blu">Importo*</label>
                                <div class="d-flex justify-content-start align-items-center">
                                <input type='number' onchange='calcolaIVAModificaMov()' name='modificaMovImporto' id='modificaMovImporto' class='form-control' value=''>,
                                <input type='number' onchange='calcolaIVAModificaMov()' name='modificaMovImportoCent' id='modificaMovImportoCent' class='form-control' value='00' min='0' max='99' step='1'> <p class="mb-0 mx-2">€</p>
                                </div>
                            </div>
                            <div class='mb-3 col-12 col-md-2'>
                                <label for='modificaMovTipoIVA' class="testo-blu">Percentuale IVA*</label>
                                <select name='modificaMovTipoIVA' id='modificaMovTipoIVA' class='form-select' onchange='calcolaIVAModificaMov()'>
                                    <option value=''>Scegli l'IVA...</option>
                                    <?php for ($iva=0;$iva<$tutteIvaPercTot; $iva++) {
                                        echo "<option value='$tutteIvaPerc[$iva]'>$tutteIvaPerc[$iva]</option>";
                                    } 
                                    unset ($iva);?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-5'>
                                <label for='modificaMovIVA' class="testo-blu">IVA*</label>
                                <div class="d-flex justify-content-start align-items-center">
                                    <input type='number' name='modificaMovIVA' id='modificaMovIVA' class='form-control bg-light' value='' step='0.01' readonly> <p class="mb-0 mx-2">€</p>
                                </div>
                            </div>
                            <div class='mb-3 col-12'>
                                <label for='modificaMovRicorrente' class="testo-blu">Numero rata</label>
                                <div class="d-flex justify-content-start align-items-center">
                                  <input type='text' name='modificaMovRicorrente' id='modificaMovRicorrente' class='form-control' value=''>
                                </div>
                            </div>
                            
                            <div class='mb-3 col-12'>
                                <label for='modificaMovNote'>Note</label>
                                <textarea type='email' id='modificaMovNote' name='modificaMovNote' class='form-control' value=''></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                        <button type="button" class="btn btn-verde" onclick="validaFormModificaMov()">Registra</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<div class="modal fade" id="modificaMovCollegati" tabindex="-1" aria-labelledby="modificaMovCollegatiLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="modificaMovCollegatiLabel">Modifica movimenti selezionati</h3>
            </div>
            <div class="modal-body">
                <form method="POST" action="<?php echo home_url(); ?>/modifica-movimenti-collegati" name="registraModificaMovCollegati" onsubmit="return false;">
                    <?php wp_nonce_field('modifica_movimenti_collegati_action', '_wpnonce'); ?>
                    <div class="row">
                        <div class='mb-3 col-12'>
                            <label for='modificaSoloQuestiMov' class="testo-blu">Modifica solo questi movimenti</label>
                            <input type='text' id='modificaSoloQuestiMov' name='modificaSoloQuestiMov' class='form-control' value=''>
                        </div>
                        <div class='mb-3 col-12 col-md-4'>
                                <label for='modificaSoloQuestiMovRagSoc' class="testo-blu">Ragione sociale*</label>
                                <select id='modificaSoloQuestiMovRagSoc' name='modificaSoloQuestiMovRagSoc' class='form-select'>
                                    <option value=''>Scegli la ragione sociale...</option>
                                    <?php for ($emitt=0;$emitt<$tutteEmittentiIDTot; $emitt++) {
                                        echo "<option value='$tutteEmittentiID[$emitt]'>$tutteEmittentiTit[$emitt]</option>";
                                    } 
                                    unset ($emitt);?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='modificaSoloQuestiMovTipo'>Tipo</label>
                                <select id='modificaSoloQuestiMovTipo' name='modificaSoloQuestiMovTipo' class='form-select'>
                                    <option value=''>Scegli il tipo...</option>
                                    <?php for ($tipo=0;$tipo<$elencoTipoMovTot; $tipo++) {
                                        echo "<option value='$elencoTipoMovArray[$tipo]'>$elencoTipoMovArray[$tipo]</option>";
                                    } 
                                    unset ($tipo);?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='modificaSoloQuestiMovCore'>Core</label>
                                <select id='modificaSoloQuestiMovCore' name='modificaSoloQuestiMovCore' class='form-select'>
                                    <option value=''>Scegli il core...</option>
                                    <?php for ($core=0;$core<$elencoCoreMovTot; $core++) {
                                        echo "<option value='$elencoCoreMovArray[$core]'>$elencoCoreMovArray[$core]</option>";
                                    } 
                                    unset ($core);?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='modificaSoloQuestiMovCausale'>Causale</label>
                                <input type='text' id='modificaSoloQuestiMovCausale' name='modificaSoloQuestiMovCausale' class='form-control' value=''>
                            </div>
                            <h4 class="col-12 bg-light mb-0 py-3 testo-blu">Destinatario*</h4>
                            <input type='text' id='modificaSoloQuestiMovDestinatario' name='modificaSoloQuestiMovDestinatario' class='form-control d-none' value='' >
                            <input type='text' id='modificaSoloQuestiMovDestinatarioTipo' name='modificaSoloQuestiMovDestinatarioTipo' class='form-control d-none' value='' >
                            <div class='pb-3 col-12 col-md-6 bg-light'>
                              <label for='modificaSoloQuestiMovTipologia'>Tipologia</label>
                                <select id='modificaSoloQuestiMovTipologia' name='modificaSoloQuestiMovTipologia' class='form-select' onchange="toggleTipoKliDivs('modificaSoloQuestiMovTipologia');">
                                    <option value=''>Scegli tipologia di destinatario...</option>
                                    <option value='modificaSoloQuestiMovTipologiaKli'>Cliente</option>
                                    <option value='modificaSoloQuestiMovTipologiaRisorsa'>Risorsa</option>
                                    <option value='modificaSoloQuestiMovTipologiaFornitore'>Fornitore</option>
                                </select>
                            </div>
                            <div class='pb-3 col-12 col-md-6 bg-light'>
                              <div id='modificaSoloQuestiMovTipologiaKli' class="d-none">
                                <label for='modificaSoloQuestiMovDestinatarioKli'>Cliente</label>
                                <select id='modificaSoloQuestiMovDestinatarioKli' name='modificaSoloQuestiMovDestinatarioKli' class='form-select' onchange="jQuery('input[name=\'modificaSoloQuestiMovDestinatario\']').val(jQuery(this).val()); jQuery('input[name=\'modificaSoloQuestiMovDestinatarioTipo\']').val('klienti');jQuery('#modificaSoloQuestiMovDestinatarioRisorsa').val('')">
                                    <option value=''>Scegli il destinatario...</option>
                                    <?php for ($kli=0;$kli<$tuttiKlientiIDTot; $kli++) {
                                        echo "<option value='$tuttiKlientiID[$kli]'>$tuttiKlientiTit[$kli]</option>";
                                    } 
                                    unset ($kli);?>
                                </select>
                              </div>
                              <div id='modificaSoloQuestiMovTipologiaRisorsa' class="d-none">
                                <label for='modificaSoloQuestiMovDestinatarioRisorsa'>Risorsa</label>
                                <select id='modificaSoloQuestiMovDestinatarioRisorsa' name='modificaSoloQuestiMovDestinatarioRisorsa' class='form-select' onchange="jQuery('input[name=\'modificaSoloQuestiMovDestinatario\']').val(jQuery(this).val()); jQuery('input[name=\'modificaSoloQuestiMovDestinatarioTipo\']').val('risorse');jQuery('#modificaSoloQuestiMovDestinatarioKli').val('')">
                                    <option value=''>Scegli il destinatario...</option>
                                    <?php for ($ris=0;$ris<$tutteRisorseIDTot; $ris++) {
                                        echo "<option value='$tutteRisorseID[$ris]'>$tutteRisorseTit[$ris]</option>";
                                    } 
                                    unset ($ris);?>
                                </select>
                              </div>
                              <div id='modificaSoloQuestiMovTipologiaFornitore' class="d-none">
                                <label for='modificaSoloQuestiMovDestinatarioFornitore'>Fornitore</label>
                                <select id='modificaSoloQuestiMovDestinatarioFornitore' name='modificaSoloQuestiMovDestinatarioFornitore' class='form-select' onchange="jQuery('input[name=\'modificaSoloQuestiMovDestinatario\']').val(jQuery(this).val()); jQuery('input[name=\'modificaSoloQuestiMovDestinatarioTipo\']').val('fornitori');jQuery('#modificaSoloQuestiMovDestinatarioKli').val('')">
                                    <option value=''>Scegli il destinatario...</option>
                                    <?php for ($for=0;$for<$tuttiFornitoriIDTot; $for++) {
                                        echo "<option value='$tuttiFornitoriID[$for]'>$tuttiFornitoriTit[$for]</option>";
                                    } 
                                    unset ($for);?>
                                </select>
                              </div>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='modificaSoloQuestiMovStato'>Stato</label>
                                    <select id='modificaSoloQuestiMovStato' name='modificaSoloQuestiMovStato' class='form-select'>
                                    <option value=''>Scegli...</option>
                                    <?php for ($stato=0;$stato<$elencoStatiMovTot; $stato++) {
                                        echo "<option value='$elencoStatiMovArray[$stato]'>$elencoStatiMovArray[$stato]</option>";
                                    } 
                                    unset ($stato);?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='modificaSoloQuestiMovTag'>Tag</label>
                                <select name='modificaSoloQuestiMovTag' class='form-select'>
                                    <option value=''>Scegli...</option>
                                    <?php for ($tag=0;$tag<$elencoTagMovTot; $tag++) {
                                        echo "<option value='$elencoTagMovArray[$tag]'>$elencoTagMovArray[$tag]</option>";
                                    } 
                                    unset ($tag);?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='modificaSoloQuestiMovVerifica'>Verifica</label>
                                <select id='modificaSoloQuestiMovVerifica' name='modificaSoloQuestiMovVerifica' class='form-select'>
                                    <option value=''>Scegli...</option>
                                    <?php for ($verifica=0;$verifica<$elencoVerificheMovTot; $verifica++) {
                                        echo "<option value='$elencoVerificheMovArray[$verifica]'>$elencoVerificheMovArray[$verifica]</option>";
                                    } 
                                    unset ($verifica);?>
                                </select>
                            </div>
                        <div class='mb-3 col-12 col-md-5'>
                            <label for='modificaSoloQuestiMovImporto' class="testo-blu">Importo*</label>
                            <div class="d-flex justify-content-start align-items-center">
                            <input type='number' onchange='calcolaIVAModificaSoloQuestiMov()' name='modificaSoloQuestiMovImporto' id='modificaSoloQuestiMovImporto' class='form-control' value=''>,
                            <input type='number' onchange='calcolaIVAModificaSoloQuestiMov()' name='modificaSoloQuestiMovImportoCent' id='modificaSoloQuestiMovImportoCent' class='form-control' value='00' min='0' max='99' step='1'> <p class="mb-0 mx-2">€</p>
                            </div>
                        </div>
                        <div class='mb-3 col-12 col-md-2'>
                            <label for='modificaSoloQuestiMovTipoIVA' class="testo-blu">Percentuale IVA*</label>
                            <select name='modificaSoloQuestiMovTipoIVA' id='modificaSoloQuestiMovTipoIVA' class='form-select' onchange='calcolaIVAModificaSoloQuestiMov()'>
                                <option value=''>Scegli l'IVA...</option>
                                <?php for ($iva=0;$iva<$tutteIvaPercTot; $iva++) {
                                    echo "<option value='$tutteIvaPerc[$iva]'>$tutteIvaPerc[$iva]</option>";
                                } 
                                unset ($iva);?>
                            </select>
                        </div>
                        <div class='mb-3 col-12 col-md-5'>
                            <label for='modificaSoloQuestiMovIVA' class="testo-blu">IVA*</label>
                            <div class="d-flex justify-content-start align-items-center">
                                <input type='number' name='modificaSoloQuestiMovIVA' id='modificaSoloQuestiMovIVA' class='form-control bg-light' value='' step='0.01' readonly> <p class="mb-0 mx-2">€</p>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                <button type="button" class="btn btn-verde" onclick="document.registraModificaMovCollegati.submit()">Modifica</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="settingsMov" tabindex="-1" aria-labelledby="settingsMovLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="settingsMovLabel">Modifica settings</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/modifica-settings-mov" name="registraModificaSettingsMov" onsubmit="return false;">
                    <?php wp_nonce_field('modifica_settings_mov_action', '_wpnonce'); ?>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <p>Scrivi un valore per riga e premi invio per aggiungere un nuovo valore</p>
                                <input type="hidden" name="settingsMovId" value="<?php echo $settingsMovId; ?>">
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label for="settingsMovVerifiche">VERIFICHE</label>
                                <textarea name="settingsMovVerifiche" class="form-control" style="height:200px"><?php echo implode("\n", $elencoVerificheMovArray); ?></textarea>
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label for="settingsMovStati">STATI</label>
                                <textarea name="settingsMovStati" class="form-control" style="height:200px"><?php echo implode("\n", $elencoStatiMovArray); ?></textarea>
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label for="settingsMovTags">TAGS</label>
                                <textarea name="settingsMovTags" class="form-control" style="height:200px"><?php echo implode("\n", $elencoTagMovArray); ?></textarea>
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label for="settingsMovCore">CORE</label>
                                <textarea name="settingsMovCore" class="form-control" style="height:200px"><?php echo implode("\n", $elencoCoreMovArray); ?></textarea>
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label for="settingsMovTipo">TIPI</label>
                                <textarea name="settingsMovTipo" class="form-control" style="height:200px"><?php echo implode("\n", $elencoTipoMovArray); ?></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                        <button type="button" class="btn btn-verde" onclick="document.registraModificaSettingsMov.submit()">Salva tutto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="eliminaMov" tabindex="-1" aria-labelledby="eliminaMovLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="eliminaMovLabel">Elimina movimento</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/elimina-movimento" name="registraEliminaMov" onsubmit="return false;">
                    <?php wp_nonce_field('elimina_movimento_action', '_wpnonce'); ?>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <p>Sei sicuro di voler eliminare il movimento <span id="eliminaMovTit" class="text-black"></span>?</p>
                                <input type="hidden" name="eliminaMovId" value="" id="eliminaMovId">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                        <button type="button" class="btn btn-verde" onclick="document.registraEliminaMov.submit()">Elimina</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="logMov" tabindex="-1" aria-labelledby="logMovLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="logMovLabel">Log per <span id="logMovTit" class="text-black"></span></h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div id="logMovContenuto" class="movContenuto"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Chiudi</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="info" tabindex="-1" aria-labelledby="infoLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="infoLabel">Elenco movimenti</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                          <?php 
                            if ( have_posts() ) {
                              while ( have_posts() ) {
                                the_post(); 
                                the_content();                                
                              } 
                            }
                          ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="aggiungiAllegato" tabindex="-1" aria-labelledby="aggiungiAllegatoLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="aggiungiAllegatoLabel">Aggiungi allegato</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-5">
                    <div class="row">
                        <div class="col-12">
                          <form action="<?php echo home_url(); ?>/carica-file?rdc=elenco-movimenti&pTp=nn&pID=nn" method="post" enctype="multipart/form-data" class="d-flex justify-content-start align-items-start">
                            <input type="hidden" name="IdContenuto" id="IdContenuto" required value="">
                            <input type="file" name="profile_picture" class="form-control me-4 p-4 rounded-3 mb-2" onchange="jQuery('#btnCaricaAllegato').removeClass('d-none')" style="border:4px dashed #dee2e6;" />
                            <button title="carica allegato" type="submit" name="submit" class="bottoncino-verde d-none" id="btnCaricaAllegato"><i class="ph-bold ph-upload-simple"></i></button>
                          </form>
                          <p class="font-12"><em>Trascina o premi sfoglia</em></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="formEliminaFile" tabindex="-1" aria-labelledby="formEliminaFileLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="formEliminaFileLabel">Elimina allegato</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/cancella-file" name="registraEliminaFile" onsubmit="return false;">
                    <?php wp_nonce_field('elimina_file_action', '_wpnonce'); ?>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <p>Sei sicuro di voler eliminare l'allegato <span id="fileDaEliminare" class="text-black"></span>?</p>
                                <input type="hidden" name="IDfile" id="IDfile" value="">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                        <button type="button" class="btn btn-rosso" onclick="document.registraEliminaFile.submit()">Elimina</button>
                    </div>
                </form>
            </div>
        </div>  
    </div>

    <?php } else {
echo "<p class='text-center mt-5'>Non hai i permessi per visualizzare questa pagina</p>";
        }
    } else {
    get_template_part('pagina-riservata');
} ?>

<script>
jQuery(document).ready(function() {
  jQuery(window).keydown(function(event){
    if(event.keyCode == 13) {
      // Permetti Enter nelle textarea
      var element = event.target;
      if (element.tagName == 'TEXTAREA') {
        return true;
      }
      event.preventDefault();
      return false;
    }
  });
});

// Reset filtri movimenti
jQuery("#resetFiltriMov").click(function(){
  jQuery(".mov").each(function(){
    jQuery(this).css("display", "table-row");
    jQuery(this).removeClass("d-none");
  });
  jQuery("select[name='elencoEmittentiMov']").val("");
  jQuery("select[name='tipoMov']").val("");
  jQuery("select[name='coreMov']").val("");
  jQuery("input[name='causaleMov']").val("");
  jQuery("input[name='destinatarioMov']").val("");
  jQuery("select[name='statoMov']").val("");
  jQuery("select[name='tagMov']").val("");
  jQuery("#dataDaMovIns").val("");
  jQuery("#dataAlMovIns").val("");
  jQuery("#dataDaMov").val("");
  jQuery("#dataAlMov").val("");
});

function resetRighe () {
  jQuery(".mov").each(function(){
    jQuery(this).css("display", "table-row");
    jQuery(this).removeClass("d-none");
  });
}

// Funzione per mostrare/nascondere div in base alla selezione del tipo cliente
function toggleTipoKliDivs(selectId) {
  // Se non viene passato un parametro, determina automaticamente quale select ha chiamato la funzione
  if (!selectId) {
    selectId = jQuery(event.target).attr('id');
  }
  
  var selectedValue = jQuery('#' + selectId).val();
  
  // Determina quale set di valori usare in base all'ID della select
  var allValues;
  if (selectId === 'tipologiaKli') {
    allValues = ['tipoKli', 'tipoRis', 'tipoFor'];
  } else if (selectId === 'tipologiaKli2') {
    allValues = ['tipoKli2', 'tipoRis2', 'tipoFor2'];
  }
  
  // Nascondi tutti i div
  if (allValues) {
    allValues.forEach(function(value) {
      jQuery('#' + value).addClass('d-none');
    });
    
    // Mostra solo il div corrispondente al valore selezionato
    if (selectedValue && selectedValue !== '') {
      jQuery('#' + selectedValue).removeClass('d-none');
    }
  }
}

// Event listener per resettare i campi data opposti quando si cerca
jQuery(document).ready(function() {
  // Quando si clicca sul bottone cerca data inserimento, resetta i campi data flusso
  jQuery("#btnCercaDataIns").on("click", function() {
    jQuery("#dataDaMov").val("");
    jQuery("#dataAlMov").val("");
  });
  
  // Quando si clicca sul bottone cerca data flusso, resetta i campi data inserimento
  jQuery("#btnCercaDataFlusso").on("click", function() {
    jQuery("#dataDaMovIns").val("");
    jQuery("#dataAlMovIns").val("");
  });
  
  // Toggle filtri con effetto tendina
  jQuery("#toggleFiltriMov").on("click", function(e) {
    e.preventDefault();
    e.stopPropagation();
    toggleContenuto("#box-filtri", this);
    return false;
  });
  
  // Toggle dashboard con effetto tendina
  jQuery("#toggleDashboard").on("click", function(e) {
    e.preventDefault();
    e.stopPropagation();
    toggleContenuto("#dashboard", this);
    return false;
  });
});

// Funzione per calcolare l'IVA del movimento
function calcolaIVAMov() {
  var euro = parseFloat(jQuery("#nuovoMovImporto").val()) || 0;
  var centesimi = parseFloat(jQuery("#nuovoMovImportoCent").val()) || 0;
  var percentualeIVA = parseFloat(jQuery("#nuovoMovTipoIVA").val());
  
  // Calcola l'importo totale combinando euro e centesimi
  var importo = euro + (centesimi / 100);
  
  // Verifica se è stato inserito un importo
  if (!importo || importo <= 0 || isNaN(importo)) {
    alert("Attenzione: devi prima inserire un valore nel campo Importo!");
    jQuery("#nuovoMovTipoIVA").val("");
    return false;
  }
  
  // Verifica se è stata scelta una percentuale IVA
  if (percentualeIVA === null || percentualeIVA === undefined || isNaN(percentualeIVA)) {
    jQuery("#nuovoMovIVA").val("");
    return false;
  }
  
  // Calcola l'IVA
  var ivaCalcolata = (importo * percentualeIVA) / 100;
  
  // Arrotonda a 2 decimali
  ivaCalcolata = Math.round(ivaCalcolata * 100) / 100;
  
  // Inserisce il valore calcolato nel campo IVA
  jQuery("#nuovoMovIVA").val(ivaCalcolata.toFixed(2));
}

// Funzione per validare il form nuovo movimento
function validaFormNuovoMov() {
  var dataInserimento = jQuery("input[name='nuovoMovDataInserimento']").val();
  var destinatario = jQuery("input[name='nuovoMovDestinatario']").val();
  var nuovoMovRagSoc = jQuery("select[name='nuovoMovRagSoc']").val();
  var destinatarioTipo = jQuery("input[name='nuovoMovDestinatarioTipo']").val();
  var importo = jQuery("#nuovoMovImporto").val();
  var tipoIVA = jQuery("#nuovoMovTipoIVA").val();
  var iva = jQuery("#nuovoMovIVA").val();
  
  // Array per raccogliere i campi mancanti
  var campiMancanti = [];
  
  if (!dataInserimento || dataInserimento.trim() === "") {
    campiMancanti.push("Data inserimento");
  } 

  if (!nuovoMovRagSoc || nuovoMovRagSoc.trim() === "") {
    campiMancanti.push("Ragione sociale");
  }
  
  if (!destinatario || destinatario.trim() === "") {
    campiMancanti.push("Destinatario (Cliente o...)");
  }
  
  if (!destinatarioTipo || destinatarioTipo.trim() === "") {
    campiMancanti.push("Destinatario (...Risorsa)");
  }
  
  if (!importo || importo.trim() === "" || parseFloat(importo) <= 0) {
    campiMancanti.push("Importo");
  }
  
  if (!tipoIVA || tipoIVA.trim() === "") {
    campiMancanti.push("Percentuale IVA");
  }
  
  if (!iva || iva.trim() === "" || parseFloat(iva) < 0) {
    campiMancanti.push("IVA");
  }
  
  // Se ci sono campi mancanti, mostra un alert
  if (campiMancanti.length > 0) {
    var messaggio = "Attenzione! I seguenti campi sono obbligatori:\n\n";
    messaggio += "- " + campiMancanti.join("\n- ");
    messaggio += "\n\nCompila tutti i campi obbligatori prima di procedere.";
    alert(messaggio);
    return false;
  }
  
  // Se tutto è ok, invia il form
  document.registraNuovoMov.submit();
}

// Funzione per calcolare l'IVA del movimento in modifica
function calcolaIVAModificaMov() {
  var euro = parseFloat(jQuery("#modificaMovImporto").val()) || 0;
  var centesimi = parseFloat(jQuery("#modificaMovImportoCent").val()) || 0;
  var importo = euro + (centesimi / 100);
  var percentualeIVA = parseFloat(jQuery("#modificaMovTipoIVA").val());
  
  // Verifica se è stato inserito un importo
  if (!importo || importo <= 0 || isNaN(importo)) {
    alert("Attenzione: devi prima inserire un valore nel campo Importo!");
    jQuery("#modificaMovTipoIVA").val("");
    return false;
  }
  
  // Verifica se è stata scelta una percentuale IVA
  if (!percentualeIVA || isNaN(percentualeIVA)) {
    jQuery("#modificaMovIVA").val("");
    return false;
  }
  
  // Calcola l'IVA
  var ivaCalcolata = (importo * percentualeIVA) / 100;
  
  // Arrotonda a 2 decimali
  ivaCalcolata = Math.round(ivaCalcolata * 100) / 100;
  
  // Inserisce il valore calcolato nel campo IVA
  jQuery("#modificaMovIVA").val(ivaCalcolata.toFixed(2));
}

// Funzione per calcolare l'IVA del movimento in modifica
function calcolaIVAModificaSoloQuestiMov() {
  var euro = parseFloat(jQuery("#modificaSoloQuestiMovImporto").val()) || 0;
  var centesimi = parseFloat(jQuery("#modificaSoloQuestiMovImportoCent").val()) || 0;
  var importo = euro + (centesimi / 100);
  var percentualeIVA = parseFloat(jQuery("#modificaSoloQuestiMovTipoIVA").val());
  
  // Verifica se è stato inserito un importo
  if (!importo || importo <= 0 || isNaN(importo)) {
    alert("Attenzione: devi prima inserire un valore nel campo Importo!");
    jQuery("#modificaSoloQuestiMovTipoIVA").val("");
    return false;
  }
  
  // Verifica se è stata scelta una percentuale IVA
  if (!percentualeIVA || isNaN(percentualeIVA)) {
    jQuery("#modificaSoloQuestiMovIVA").val("");
    return false;
  }
  
  // Calcola l'IVA
  var ivaCalcolata = (importo * percentualeIVA) / 100;
  
  // Arrotonda a 2 decimali
  ivaCalcolata = Math.round(ivaCalcolata * 100) / 100;
  
  // Inserisce il valore calcolato nel campo IVA
  jQuery("#modificaSoloQuestiMovIVA").val(ivaCalcolata.toFixed(2));
}

// Funzione per validare il form modifica movimento
function validaFormModificaMov() {
  var dataInserimento = jQuery("input[name='modificaMovDataInserimento']").val();
  var ragSoc = jQuery("select[name='modificaMovRagSoc']").val();
  var destinatario = jQuery("input[name='modificaMovDestinatario']").val();
  var destinatarioTipo = jQuery("input[name='modificaMovDestinatarioTipo']").val();
  var importo = jQuery("#modificaMovImporto").val();
  var tipoIVA = jQuery("#modificaMovTipoIVA").val();
  var iva = jQuery("#modificaMovIVA").val();
  
  // Array per raccogliere i campi mancanti
  var campiMancanti = [];
  
  if (!dataInserimento || dataInserimento.trim() === "") {
    campiMancanti.push("Data inserimento");
  }
  
  if (!ragSoc || ragSoc.trim() === "") {
    campiMancanti.push("Ragione sociale");
  }
  
  if (!destinatario || destinatario.trim() === "") {
    campiMancanti.push("Destinatario (Cliente o...)");
  }
  
  if (!destinatarioTipo || destinatarioTipo.trim() === "") {
    campiMancanti.push("Destinatario (...Risorsa)");
  }
  
  if (!importo || importo.trim() === "" || parseFloat(importo) <= 0) {
    campiMancanti.push("Importo");
  }
  
  if (!tipoIVA || tipoIVA.trim() === "") {
    campiMancanti.push("Percentuale IVA");
  }
  
  if (!iva || iva.trim() === "" || parseFloat(iva) < 0) {
    campiMancanti.push("IVA");
  }
  
  // Se ci sono campi mancanti, mostra un alert
  if (campiMancanti.length > 0) {
    var messaggio = "Attenzione! I seguenti campi sono obbligatori:\n\n";
    messaggio += "- " + campiMancanti.join("\n- ");
    messaggio += "\n\nCompila tutti i campi obbligatori prima di procedere.";
    alert(messaggio);
    return false;
  }
  
  // Se tutto è ok, invia il form
  document.registraModificaMov.submit();
}

// Funzione per creare il grafico dei movimenti
function creaGraficoMovimenti(filtroRagSoc, filtroCore, filtroTipo, filtroCliente, filtroRisorsa, filtroFornitore, filtroStato, dataInizio, dataFine) {
  var tipiMovimenti = {};
  var conteggioMovimenti = {};
  
  // Raccogli tutti i movimenti dalla tabella
  jQuery('.mov').each(function() {
    var ragSoc = jQuery(this).find('.movRagSoc').text().trim();
    
    // Applica il filtro per ragione sociale se presente
    if (filtroRagSoc && filtroRagSoc !== '' && ragSoc !== filtroRagSoc) {
      return; // Salta questo movimento se non corrisponde al filtro
    }
    
    // Applica il filtro per core se presente
    var core = jQuery(this).find('.movCore').text().trim();
    if (filtroCore && filtroCore !== '' && core !== filtroCore) {
      return; // Salta questo movimento se non corrisponde al filtro core
    }
    
    // Applica il filtro per tipo se presente
    var tipo = jQuery(this).find('.movTipo').text().trim();
    if (filtroTipo && filtroTipo !== '' && tipo !== filtroTipo) {
      return; // Salta questo movimento se non corrisponde al filtro tipo
    }
    
    // Applica il filtro per cliente, risorsa o fornitore se presente
    var destinatario = jQuery(this).find('.movDestinatario').text().trim();
    if ((filtroCliente && filtroCliente !== '' && destinatario !== filtroCliente) ||
        (filtroRisorsa && filtroRisorsa !== '' && destinatario !== filtroRisorsa) ||
        (filtroFornitore && filtroFornitore !== '' && destinatario !== filtroFornitore)) {
      return; // Salta questo movimento se non corrisponde al filtro destinatario
    }
    
    // Applica il filtro per stato se presente
    var stato = jQuery(this).find('.movStato').text().trim();
    if (filtroStato && filtroStato !== '' && stato !== filtroStato) {
      return; // Salta questo movimento se non corrisponde al filtro stato
    }
    
    // Applica il filtro per intervallo di date se presente
    if ((dataInizio && dataInizio !== '') || (dataFine && dataFine !== '')) {
      var dataFlusso = jQuery(this).find('.movDataFlusso').text().trim();
      if (!dataFlusso) {
        return; // Salta se non ha data e ci sono filtri attivi
      }
      
      // Converti la data da formato italiano (dd/mm/yyyy) a oggetto Date
      var partiData = dataFlusso.split('/');
      if (partiData.length !== 3) {
        return; // Salta se la data non è nel formato corretto
      }
      
      // Crea la data del movimento normalizzata a mezzanotte
      var dataMovimento = new Date(partiData[2], partiData[1] - 1, partiData[0]);
      dataMovimento.setHours(0, 0, 0, 0);
      
      if (dataInizio && dataInizio !== '') {
        var dataInizioObj = new Date(dataInizio);
        dataInizioObj.setHours(0, 0, 0, 0);
        if (dataMovimento < dataInizioObj) {
          return; // Salta se la data è precedente all'inizio
        }
      }
      
      if (dataFine && dataFine !== '') {
        var dataFineObj = new Date(dataFine);
        dataFineObj.setHours(0, 0, 0, 0);
        if (dataMovimento > dataFineObj) {
          return; // Salta se la data è successiva alla fine
        }
      }
    }
    
    var tipo = jQuery(this).find('.movTipo').text().trim();
    var euro = parseFloat(jQuery(this).find('.movImporto').text()) || 0;
    var centesimi = parseFloat(jQuery(this).find('.movImportoCent').text()) || 0;
    var importo = euro + (centesimi / 100);
    
    if (tipo && importo > 0) {
      if (!tipiMovimenti[tipo]) {
        tipiMovimenti[tipo] = 0;
        conteggioMovimenti[tipo] = 0;
      }
      tipiMovimenti[tipo] += importo;
      conteggioMovimenti[tipo]++;
    }
  });
  
  // Prepara i dati per il grafico
  var labels = [];
  var data = [];
  var backgroundColors = [];
  
  // Funzione per assegnare colore in base al tipo
  function getColorePerTipo(tipo) {
    var tipoLower = tipo.toLowerCase();
    if (tipoLower.includes('entrata') || tipoLower.includes('incasso') || tipoLower.includes('ricavo')) {
      return '#61bb2d'; // Verde per entrate
    } else if (tipoLower.includes('uscita') || tipoLower.includes('spesa') || tipoLower.includes('costo')) {
      return '#bb2d3b'; // Rosso per uscite
    } else {
      return '#FF9417'; // Arancione per altri tipi
    }
  }
  
  for (var tipo in tipiMovimenti) {
    labels.push(tipo);
    data.push(tipiMovimenti[tipo].toFixed(2));
    backgroundColors.push(getColorePerTipo(tipo));
  }
  
  // Verifica se ci sono dati da visualizzare
  if (labels.length === 0) {
    // Nessun dato: mostra messaggio e nascondi grafico
    jQuery('#graficoMovimenti').hide();
    jQuery('#messaggioGraficoMovimenti').removeClass('d-none');
    jQuery('#saldoNettoMovimenti').html(''); // Pulisci il saldo
    if (window.graficoMovimentiChart) {
      window.graficoMovimentiChart.destroy();
    }
    return;
  }
  
  // Ci sono dati: mostra grafico e nascondi messaggio
  jQuery('#graficoMovimenti').show();
  jQuery('#messaggioGraficoMovimenti').addClass('d-none');
  
  // Calcola il saldo netto (entrate - uscite)
  var totaleEntrate = 0;
  var totaleUscite = 0;
  
  for (var tipo in tipiMovimenti) {
    var tipoLower = tipo.toLowerCase();
    if (tipoLower.includes('entrata') || tipoLower.includes('incasso') || tipoLower.includes('ricavo')) {
      totaleEntrate += tipiMovimenti[tipo];
    } else if (tipoLower.includes('uscita') || tipoLower.includes('spesa') || tipoLower.includes('costo')) {
      totaleUscite += tipiMovimenti[tipo];
    }
  }
  
  var saldoNetto = totaleEntrate - totaleUscite;
  
  // Nascondi il div separato del saldo netto (sarà nella legenda del grafico)
  jQuery('#saldoNettoMovimenti').html('');
  
  // Salva i dati per la legenda
  var conteggioMovimentiGrafico = conteggioMovimenti;
  var saldoNettoGrafico = saldoNetto;
  
  // Crea o aggiorna il grafico
  var ctx = document.getElementById('graficoMovimenti');
  if (ctx) {
    if (window.graficoMovimentiChart) {
      window.graficoMovimentiChart.destroy();
    }
    
    window.graficoMovimentiChart = new Chart(ctx, {
      type: 'pie',
      data: {
        labels: labels,
        datasets: [{
          data: data,
          backgroundColor: backgroundColors,
          borderWidth: 2,
          borderColor: '#fff'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
          legend: {
            position: 'bottom',
            align: 'start',
            labels: {
              padding: 15,
              font: {
                size: 12
              },
              generateLabels: function(chart) {
                const data = chart.data;
                var labels = [];
                
                if (data.labels.length && data.datasets.length) {
                  labels = data.labels.map((label, i) => {
                    const value = data.datasets[0].data[i];
                    const numMov = conteggioMovimentiGrafico[label] || 0;
                    return {
                      text: label + ': ' + value + ' € (+IVA) - ' + numMov + ' mov',
                      fillStyle: data.datasets[0].backgroundColor[i],
                      hidden: false,
                      index: i
                    };
                  });
                  
                  // Aggiungi il saldo netto alla legenda con colore blu
                  var segnoSaldo = saldoNettoGrafico >= 0 ? '+' : '';
                  labels.push({
                    text: 'Saldo Netto: ' + segnoSaldo + saldoNettoGrafico.toFixed(2) + ' €',
                    fillStyle: '#0047B2',
                    hidden: false,
                    index: -1
                  });
                }
                
                return labels;
              }
            }
          },
          tooltip: {
            callbacks: {
              label: function(context) {
                var label = context.label || '';
                if (label) {
                  label += ': ';
                }
                label += context.parsed + ' € (+IVA)';
                return label;
              }
            }
          }
        }
      }
    });
  }
}

// Funzione per creare il grafico temporale (istogramma)
function creaGraficoTemporale(filtroRagSoc, filtroCore, filtroTipo, filtroCliente, filtroRisorsa, filtroFornitore, filtroStato, dataInizio, dataFine) {
  var movimentiPerData = {};
  var conteggioMovimentiPerTipo = {};
  
  // Raccogli tutti i movimenti dalla tabella
  jQuery('.mov').each(function() {
    var ragSoc = jQuery(this).find('.movRagSoc').text().trim();
    
    // Applica il filtro per ragione sociale se presente
    if (filtroRagSoc && filtroRagSoc !== '' && ragSoc !== filtroRagSoc) {
      return; // Salta questo movimento se non corrisponde al filtro
    }
    
    // Applica il filtro per core se presente
    var core = jQuery(this).find('.movCore').text().trim();
    if (filtroCore && filtroCore !== '' && core !== filtroCore) {
      return; // Salta questo movimento se non corrisponde al filtro core
    }
    
    // Applica il filtro per tipo se presente
    var tipo = jQuery(this).find('.movTipo').text().trim();
    if (filtroTipo && filtroTipo !== '' && tipo !== filtroTipo) {
      return; // Salta questo movimento se non corrisponde al filtro tipo
    }
    
    // Applica il filtro per cliente, risorsa o fornitore se presente
    var destinatario = jQuery(this).find('.movDestinatario').text().trim();
    if ((filtroCliente && filtroCliente !== '' && destinatario !== filtroCliente) ||
        (filtroRisorsa && filtroRisorsa !== '' && destinatario !== filtroRisorsa) ||
        (filtroFornitore && filtroFornitore !== '' && destinatario !== filtroFornitore)) {
      return; // Salta questo movimento se non corrisponde al filtro destinatario
    }
    
    // Applica il filtro per stato se presente
    var stato = jQuery(this).find('.movStato').text().trim();
    if (filtroStato && filtroStato !== '' && stato !== filtroStato) {
      return; // Salta questo movimento se non corrisponde al filtro stato
    }
    
    var dataFlusso = jQuery(this).find('.movDataFlusso').text().trim();
    
    // Applica il filtro per intervallo di date se presente
    if ((dataInizio && dataInizio !== '') || (dataFine && dataFine !== '')) {
      if (!dataFlusso) {
        return; // Salta se non ha data e ci sono filtri attivi
      }
      
      // Converti la data da formato italiano (dd/mm/yyyy) a oggetto Date
      var partiData = dataFlusso.split('/');
      if (partiData.length !== 3) {
        return; // Salta se la data non è nel formato corretto
      }
      
      // Crea la data del movimento normalizzata a mezzanotte
      var dataMovimento = new Date(partiData[2], partiData[1] - 1, partiData[0]);
      dataMovimento.setHours(0, 0, 0, 0);
      
      if (dataInizio && dataInizio !== '') {
        var dataInizioObj = new Date(dataInizio);
        dataInizioObj.setHours(0, 0, 0, 0);
        if (dataMovimento < dataInizioObj) {
          return; // Salta se la data è precedente all'inizio
        }
      }
      
      if (dataFine && dataFine !== '') {
        var dataFineObj = new Date(dataFine);
        dataFineObj.setHours(0, 0, 0, 0);
        if (dataMovimento > dataFineObj) {
          return; // Salta se la data è successiva alla fine
        }
      }
    }
    
    var tipo = jQuery(this).find('.movTipo').text().trim();
    var euro = parseFloat(jQuery(this).find('.movImporto').text()) || 0;
    var centesimi = parseFloat(jQuery(this).find('.movImportoCent').text()) || 0;
    var importo = euro + (centesimi / 100);
    
    if (dataFlusso && tipo && importo > 0) {
      if (!movimentiPerData[dataFlusso]) {
        movimentiPerData[dataFlusso] = {};
      }
      if (!movimentiPerData[dataFlusso][tipo]) {
        movimentiPerData[dataFlusso][tipo] = 0;
      }
      movimentiPerData[dataFlusso][tipo] += importo;
      
      // Conta i movimenti per tipo
      if (!conteggioMovimentiPerTipo[tipo]) {
        conteggioMovimentiPerTipo[tipo] = 0;
      }
      conteggioMovimentiPerTipo[tipo]++;
    }
  });
  
  // Ordina le date
  var dateOrdinate = Object.keys(movimentiPerData).sort(function(a, b) {
    // Converti le date in formato italiano (dd/mm/yyyy) in oggetti Date per confrontarle
    var partiA = a.split('/');
    var partiB = b.split('/');
    var dataA = new Date(partiA[2], partiA[1] - 1, partiA[0]);
    var dataB = new Date(partiB[2], partiB[1] - 1, partiB[0]);
    return dataA - dataB;
  });
  
  // Raccogli tutti i tipi unici
  var tipiUnici = new Set();
  for (var data in movimentiPerData) {
    for (var tipo in movimentiPerData[data]) {
      tipiUnici.add(tipo);
    }
  }
  var tipiArray = Array.from(tipiUnici);
  
  // Funzione per assegnare colore in base al tipo
  function getColorePerTipo(tipo) {
    var tipoLower = tipo.toLowerCase();
    if (tipoLower.includes('entrata') || tipoLower.includes('incasso') || tipoLower.includes('ricavo')) {
      return '#61bb2d'; // Verde per entrate
    } else if (tipoLower.includes('uscita') || tipoLower.includes('spesa') || tipoLower.includes('costo')) {
      return '#bb2d3b'; // Rosso per uscite
    } else {
      return '#FF9417'; // Arancione per altri tipi
    }
  }
  
  // Prepara i dataset per ogni tipo
  var datasets = [];
  
  var totaliPerTipo = {};
  
  tipiArray.forEach(function(tipo, index) {
    var dati = dateOrdinate.map(function(data) {
      return movimentiPerData[data][tipo] ? movimentiPerData[data][tipo].toFixed(2) : 0;
    });
    
    // Calcola il totale per questo tipo
    var totale = dati.reduce(function(sum, val) {
      return sum + parseFloat(val);
    }, 0);
    totaliPerTipo[tipo] = totale.toFixed(2);
    
    var colore = getColorePerTipo(tipo);
    
    datasets.push({
      label: tipo,
      data: dati,
      backgroundColor: colore,
      borderColor: colore,
      borderWidth: 1
    });
  });
  
  // Verifica se ci sono dati da visualizzare
  if (dateOrdinate.length === 0 || datasets.length === 0) {
    // Nessun dato: mostra messaggio e nascondi grafico
    jQuery('#graficoTemporale').hide();
    jQuery('#messaggioGraficoTemporale').removeClass('d-none');
    jQuery('#saldoNettoTemporale').html(''); // Pulisci il saldo
    if (window.graficoTemporaleChart) {
      window.graficoTemporaleChart.destroy();
    }
    return;
  }
  
  // Ci sono dati: mostra grafico e nascondi messaggio
  jQuery('#graficoTemporale').show();
  jQuery('#messaggioGraficoTemporale').addClass('d-none');
  
  // Calcola il saldo netto (entrate - uscite)
  var totaleEntrate = 0;
  var totaleUscite = 0;
  
  for (var tipo in totaliPerTipo) {
    var tipoLower = tipo.toLowerCase();
    var importo = parseFloat(totaliPerTipo[tipo]);
    if (tipoLower.includes('entrata') || tipoLower.includes('incasso') || tipoLower.includes('ricavo')) {
      totaleEntrate += importo;
    } else if (tipoLower.includes('uscita') || tipoLower.includes('spesa') || tipoLower.includes('costo')) {
      totaleUscite += importo;
    }
  }
  
  var saldoNetto = totaleEntrate - totaleUscite;
  
  // Nascondi il div separato del saldo netto (sarà nella legenda del grafico)
  jQuery('#saldoNettoTemporale').html('');
  
  // Salva i dati per la legenda
  var conteggioMovGraficoTemp = conteggioMovimentiPerTipo;
  var saldoNettoGraficoTemp = saldoNetto;
  
  // Crea o aggiorna il grafico
  var ctx = document.getElementById('graficoTemporale');
  if (ctx) {
    if (window.graficoTemporaleChart) {
      window.graficoTemporaleChart.destroy();
    }
    
    window.graficoTemporaleChart = new Chart(ctx, {
      type: 'bar',
      data: {
        labels: dateOrdinate,
        datasets: datasets
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
          x: {
            stacked: false,
            title: {
              display: true,
              text: 'Data Flusso'
            }
          },
          y: {
            stacked: false,
            beginAtZero: true,
            title: {
              display: true,
              text: 'Importo (€ +IVA)'
            },
            ticks: {
              callback: function(value) {
                return value + ' €';
              }
            }
          }
        },
        plugins: {
          legend: {
            position: 'bottom',
            align: 'start',
            labels: {
              padding: 10,
              font: {
                size: 11
              },
              generateLabels: function(chart) {
                const data = chart.data;
                var labels = [];
                
                if (data.datasets.length) {
                  labels = data.datasets.map((dataset, i) => {
                    var tipo = dataset.label;
                    var totale = totaliPerTipo[tipo] || '0.00';
                    var numMov = conteggioMovGraficoTemp[tipo] || 0;
                    return {
                      text: tipo + ': ' + totale + ' € (+IVA) - ' + numMov + ' mov',
                      fillStyle: dataset.backgroundColor,
                      hidden: !chart.isDatasetVisible(i),
                      lineCap: dataset.borderCapStyle,
                      lineDash: dataset.borderDash,
                      lineDashOffset: dataset.borderDashOffset,
                      lineJoin: dataset.borderJoinStyle,
                      lineWidth: dataset.borderWidth,
                      strokeStyle: dataset.borderColor,
                      pointStyle: dataset.pointStyle,
                      datasetIndex: i
                    };
                  });
                  
                  // Aggiungi il saldo netto alla legenda con colore blu
                  var segnoSaldo = saldoNettoGraficoTemp >= 0 ? '+' : '';
                  labels.push({
                    text: 'Saldo Netto: ' + segnoSaldo + saldoNettoGraficoTemp.toFixed(2) + ' €',
                    fillStyle: '#0047B2',
                    hidden: false,
                    lineCap: 'butt',
                    lineDash: [],
                    lineDashOffset: 0,
                    lineJoin: 'miter',
                    lineWidth: 1,
                    strokeStyle: '#0047B2',
                    pointStyle: 'rect',
                    datasetIndex: -1
                  });
                }
                
                return labels;
              }
            }
          },
          tooltip: {
            callbacks: {
              label: function(context) {
                var label = context.dataset.label || '';
                if (label) {
                  label += ': ';
                }
                label += context.parsed.y + ' € (+IVA)';
                return label;
              }
            }
          }
        }
      }
    });
  }
}

// Funzione per creare i box di overview dell'anno corrente
function creaOverviewAnnoCorrente() {
  var annoCorrente = new Date().getFullYear();
  var totaleEntrate = 0;
  var totaleUscite = 0;
  var numEntrate = 0;
  var numUscite = 0;
  
  // Scorre tutti i movimenti nella tabella
  jQuery('.mov').each(function() {
    var dataFlusso = jQuery(this).find('.movDataFlusso').text().trim();
    
    if (dataFlusso) {
      // Estrai l'anno dalla data (formato dd/mm/yyyy)
      var partiData = dataFlusso.split('/');
      if (partiData.length === 3) {
        var annoMovimento = parseInt(partiData[2]);
        
        if (annoMovimento === annoCorrente) {
          var tipo = jQuery(this).find('.movTipo').text().trim();
          var euro = parseFloat(jQuery(this).find('.movImporto').text()) || 0;
          var centesimi = parseFloat(jQuery(this).find('.movImportoCent').text()) || 0;
          var iva = parseFloat(jQuery(this).find('.movIVA').text()) || 0;
          var importoTotale = euro + (centesimi / 100) + iva;
          
          var tipoLower = tipo.toLowerCase();
          if (tipoLower.includes('entrata') || tipoLower.includes('incasso') || tipoLower.includes('ricavo')) {
            totaleEntrate += importoTotale;
            numEntrate++;
          } else if (tipoLower.includes('uscita') || tipoLower.includes('spesa') || tipoLower.includes('costo')) {
            totaleUscite += importoTotale;
            numUscite++;
          }
        }
      }
    }
  });
  
  // Calcola il saldo netto e la percentuale
  var saldoNetto = totaleEntrate - totaleUscite;
  var percentualeSaldo = totaleEntrate > 0 ? ((saldoNetto / totaleEntrate) * 100) : 0;
  
  // Formatta i valori
  var entrateFormatted = totaleEntrate.toFixed(2);
  var usciteFormatted = totaleUscite.toFixed(2);
  var saldoFormatted = saldoNetto.toFixed(2);
  var percentualeFormatted = percentualeSaldo.toFixed(1);
  var segnoSaldo = saldoNetto >= 0 ? '+' : '';
  var segnoPercentuale = percentualeSaldo >= 0 ? '+' : '';
  
  // Crea i box HTML
  var htmlBoxes = '';
  
  // Box 1 - Entrate (verde)
  htmlBoxes += '<div class="col-12 col-md-6 col-xl-3">';
  htmlBoxes += '  <div class="bg-white p-3 rounded shadow-sm border-start border-5" style="border-color: #61bb2d !important;">';
  htmlBoxes += '    <div class="d-flex justify-content-between align-items-center">';
  htmlBoxes += '      <div>';
  htmlBoxes += '        <div class="text-muted small">ENTRATE ' + annoCorrente + '</div>';
  htmlBoxes += '        <div class="fs-4 fw-bold" style="color: #61bb2d;">' + entrateFormatted + ' €</div>';
  htmlBoxes += '        <div class="small text-muted">' + numEntrate + ' movimenti</div>';
  htmlBoxes += '      </div>';
  htmlBoxes += '      <i class="ph-fill ph-arrow-up" style="font-size: 40px; color: #61bb2d; opacity: 0.3;"></i>';
  htmlBoxes += '    </div>';
  htmlBoxes += '  </div>';
  htmlBoxes += '</div>';
  
  // Box 2 - Uscite (rosso)
  htmlBoxes += '<div class="col-12 col-md-6 col-xl-3">';
  htmlBoxes += '  <div class="bg-white p-3 rounded shadow-sm border-start border-5" style="border-color: #bb2d3b !important;">';
  htmlBoxes += '    <div class="d-flex justify-content-between align-items-center">';
  htmlBoxes += '      <div>';
  htmlBoxes += '        <div class="text-muted small">USCITE ' + annoCorrente + '</div>';
  htmlBoxes += '        <div class="fs-4 fw-bold" style="color: #bb2d3b;">' + usciteFormatted + ' €</div>';
  htmlBoxes += '        <div class="small text-muted">' + numUscite + ' movimenti</div>';
  htmlBoxes += '      </div>';
  htmlBoxes += '      <i class="ph-fill ph-arrow-down" style="font-size: 40px; color: #bb2d3b; opacity: 0.3;"></i>';
  htmlBoxes += '    </div>';
  htmlBoxes += '  </div>';
  htmlBoxes += '</div>';
  
  // Box 3 - Saldo Netto (blu)
  htmlBoxes += '<div class="col-12 col-md-6 col-xl-3">';
  htmlBoxes += '  <div class="bg-white p-3 rounded shadow-sm border-start border-5" style="border-color: #0047B2 !important;">';
  htmlBoxes += '    <div class="d-flex justify-content-between align-items-center">';
  htmlBoxes += '      <div>';
  htmlBoxes += '        <div class="text-muted small">SALDO NETTO</div>';
  htmlBoxes += '        <div class="fs-4 fw-bold" style="color: #0047B2;">' + segnoSaldo + saldoFormatted + ' €</div>';
  htmlBoxes += '        <div class="small text-muted">Comprensivo IVA</div>';
  htmlBoxes += '      </div>';
  htmlBoxes += '      <i class="ph-fill ph-equals" style="font-size: 40px; color: #0047B2; opacity: 0.3;"></i>';
  htmlBoxes += '    </div>';
  htmlBoxes += '  </div>';
  htmlBoxes += '</div>';
  
  // Box 4 - Percentuale Saldo (arancione)
  htmlBoxes += '<div class="col-12 col-md-6 col-xl-3">';
  htmlBoxes += '  <div class="bg-white p-3 rounded shadow-sm border-start border-5" style="border-color: #FF9417 !important;">';
  htmlBoxes += '    <div class="d-flex justify-content-between align-items-center">';
  htmlBoxes += '      <div>';
  htmlBoxes += '        <div class="text-muted small">PERCENTUALE SALDO</div>';
  htmlBoxes += '        <div class="fs-4 fw-bold" style="color: #FF9417;">' + segnoPercentuale + percentualeFormatted + ' %</div>';
  htmlBoxes += '        <div class="small text-muted">Rispetto alle entrate</div>';
  htmlBoxes += '      </div>';
  htmlBoxes += '      <i class="ph-fill ph-percent" style="font-size: 40px; color: #FF9417; opacity: 0.3;"></i>';
  htmlBoxes += '    </div>';
  htmlBoxes += '  </div>';
  htmlBoxes += '</div>';
  
  // Inserisci i box nel DOM
  jQuery('#boxOverview').html(htmlBoxes);
}

// Funzione per aggiornare i grafici con i filtri
function aggiornaGraficiConFiltri() {
  var filtroRagSoc = jQuery('#filtroRagioneSociale').val();
  var filtroCore = jQuery('#filtroCore').val();
  var filtroTipo = jQuery('#filtroTipo').val();
  var filtroCliente = jQuery('#filtroCliente').val();
  var filtroRisorsa = jQuery('#filtroRisorsa').val();
  var filtroFornitore = jQuery('#filtroFornitore').val();
  var filtroStato = jQuery('#filtroStato').val();
  var dataInizio = jQuery('#filtroDataInizio').val();
  var dataFine = jQuery('#filtroDataFine').val();
  
  // Costruisci il testo dei dettagli filtri
  var dettagliFiltri = [];
  
  if (filtroRagSoc && filtroRagSoc !== '') {
    dettagliFiltri.push(filtroRagSoc);
  }
  
  if (filtroCore && filtroCore !== '') {
    dettagliFiltri.push(filtroCore);
  }
  
  if (filtroTipo && filtroTipo !== '') {
    dettagliFiltri.push('Tipo: ' + filtroTipo);
  }
  
  if (filtroCliente && filtroCliente !== '') {
    dettagliFiltri.push(filtroCliente);
  } else if (filtroRisorsa && filtroRisorsa !== '') {
    dettagliFiltri.push(filtroRisorsa);
  } else if (filtroFornitore && filtroFornitore !== '') {
    dettagliFiltri.push(filtroFornitore);
  }
  
  if (filtroStato && filtroStato !== '') {
    dettagliFiltri.push('Stato: ' + filtroStato);
  }
  
  if (dataInizio && dataInizio !== '' && dataFine && dataFine !== '') {
    // Converti le date dal formato yyyy-mm-dd a dd/mm/yyyy
    var dataInizioParti = dataInizio.split('-');
    var dataFineParti = dataFine.split('-');
    var dataInizioFormattata = dataInizioParti[2] + '/' + dataInizioParti[1] + '/' + dataInizioParti[0];
    var dataFineFormattata = dataFineParti[2] + '/' + dataFineParti[1] + '/' + dataFineParti[0];
    dettagliFiltri.push('Periodo: ' + dataInizioFormattata + ' - ' + dataFineFormattata);
  } else if (dataInizio && dataInizio !== '') {
    var dataInizioParti = dataInizio.split('-');
    var dataInizioFormattata = dataInizioParti[2] + '/' + dataInizioParti[1] + '/' + dataInizioParti[0];
    dettagliFiltri.push('Da: ' + dataInizioFormattata);
  } else if (dataFine && dataFine !== '') {
    var dataFineParti = dataFine.split('-');
    var dataFineFormattata = dataFineParti[2] + '/' + dataFineParti[1] + '/' + dataFineParti[0];
    dettagliFiltri.push('Fino a: ' + dataFineFormattata);
  }
  
  // Aggiorna i div dei dettagli filtri
  var testoDettagli = dettagliFiltri.length > 0 ? dettagliFiltri.join(' • ') : '';
  jQuery('#dettagliFiltriMovimenti').html(testoDettagli);
  jQuery('#dettagliFiltriTemporale').html(testoDettagli);
  
  creaGraficoMovimenti(filtroRagSoc, filtroCore, filtroTipo, filtroCliente, filtroRisorsa, filtroFornitore, filtroStato, dataInizio, dataFine);
  creaGraficoTemporale(filtroRagSoc, filtroCore, filtroTipo, filtroCliente, filtroRisorsa, filtroFornitore, filtroStato, dataInizio, dataFine);
}

// Esegui il grafico quando la pagina è caricata
jQuery(document).ready(function() {
  // Crea i box di overview dell'anno corrente
  creaOverviewAnnoCorrente();
  
  // Carica Chart.js se non è già presente
  if (typeof Chart === 'undefined') {
    var script = document.createElement('script');
    script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js';
    script.onload = function() {
      aggiornaGraficiConFiltri();
    };
    document.head.appendChild(script);
  } else {
    aggiornaGraficiConFiltri();
  }
  
  // Event listener per il filtro ragione sociale
  jQuery('#filtroRagioneSociale').on('change', function() {
    aggiornaGraficiConFiltri();
  });
  
  // Event listener per il filtro core
  jQuery('#filtroCore').on('change', function() {
    aggiornaGraficiConFiltri();
  });
  
  // Event listener per il filtro tipo
  jQuery('#filtroTipo').on('change', function() {
    aggiornaGraficiConFiltri();
  });
  
  // Event listener per il filtro cliente
  jQuery('#filtroCliente').on('change', function() {
    if (jQuery(this).val() !== '') {
      jQuery('#filtroRisorsa').val(''); // Azzera filtro risorsa se si seleziona un cliente
      jQuery('#filtroFornitore').val(''); // Azzera filtro fornitore se si seleziona un cliente
    }
    aggiornaGraficiConFiltri();
  });
  
  // Event listener per il filtro risorsa
  jQuery('#filtroRisorsa').on('change', function() {
    if (jQuery(this).val() !== '') {
      jQuery('#filtroCliente').val(''); // Azzera filtro cliente se si seleziona una risorsa
      jQuery('#filtroFornitore').val(''); // Azzera filtro fornitore se si seleziona una risorsa
    }
    aggiornaGraficiConFiltri();
  });
  
  // Event listener per il filtro fornitore
  jQuery('#filtroFornitore').on('change', function() {
    if (jQuery(this).val() !== '') {
      jQuery('#filtroCliente').val(''); // Azzera filtro cliente se si seleziona un fornitore
      jQuery('#filtroRisorsa').val(''); // Azzera filtro risorsa se si seleziona un fornitore
    }
    aggiornaGraficiConFiltri();
  });
  
  // Event listener per il filtro stato
  jQuery('#filtroStato').on('change', function() {
    aggiornaGraficiConFiltri();
  });
  
  // Event listener per il filtro data inizio
  jQuery('#filtroDataInizio').on('change', function() {
    aggiornaGraficiConFiltri();
  });
  
  // Event listener per il filtro data fine
  jQuery('#filtroDataFine').on('change', function() {
    aggiornaGraficiConFiltri();
  });
  
  // Event listener per il pulsante reset filtri
  jQuery('#btnResetFiltri').on('click', function() {
  jQuery('#filtroRagioneSociale').val('');
  jQuery('#filtroCore').val('');
  jQuery('#filtroTipo').val('');
  jQuery('#filtroCliente').val('');
    jQuery('#filtroRisorsa').val('');
    jQuery('#filtroFornitore').val('');
    jQuery('#filtroStato').val('');
    jQuery('#filtroDataInizio').val('');
    jQuery('#filtroDataFine').val('');
    aggiornaGraficiConFiltri();
  });

  // Inizializza il grafico dei movimenti
  function initMovimentiChart() {
    const ctx = document.getElementById('movimentiChart').getContext('2d');
    
    // Raccogli dati dai movimenti
    const movimentiData = {
      labels: [],
      entrate: [],
      uscite: [],
      saldo: []
    };
    
    let saldoCumulativo = 0;
    const movimentiPerMese = {};
    
    // Raccogli tutti i movimenti dalla tabella
    jQuery('.mov').each(function() {
      const dataInserimento = jQuery(this).find('.movDataInserimento').text().trim();
      const importo = parseFloat(jQuery(this).find('.movImporto').text().trim().replace(',', '.'));
      const importoCent = parseFloat(jQuery(this).find('.movImportoCent').text().trim()) / 100;
      const importoTotale = importo + importoCent;
      const tipo = jQuery(this).find('.movTipo').text().trim();
      
      if (dataInserimento && !isNaN(importoTotale)) {
        // Estrai mese e anno dalla data (formato dd/mm/yyyy)
        const partiData = dataInserimento.split('/');
        if (partiData.length === 3) {
          const mese = partiData[1];
          const anno = partiData[2];
          const meseAnno = mese + '/' + anno;
          
          if (!movimentiPerMese[meseAnno]) {
            movimentiPerMese[meseAnno] = { entrate: 0, uscite: 0 };
          }
          
          if (tipo.toLowerCase().includes('entrata') || tipo.toLowerCase().includes('incasso')) {
            movimentiPerMese[meseAnno].entrate += importoTotale;
          } else {
            movimentiPerMese[meseAnno].uscite += importoTotale;
          }
        }
      }
    });
    
    // Genera tutti i mesi dell'anno corrente
    const annoCorrente = new Date().getFullYear();
    const mesiAnnoCorrente = [];
    for (let mese = 1; mese <= 12; mese++) {
      const meseFormattato = mese.toString().padStart(2, '0');
      mesiAnnoCorrente.push(meseFormattato + '/' + annoCorrente);
    }
    
    // Prepara i dati per tutti i mesi dell'anno
    mesiAnnoCorrente.forEach(mese => {
      movimentiData.labels.push(mese);
      
      // Se ci sono movimenti per questo mese, usa i dati, altrimenti usa 0
      const datiMese = movimentiPerMese[mese] || { entrate: 0, uscite: 0 };
      movimentiData.entrate.push(datiMese.entrate);
      movimentiData.uscite.push(datiMese.uscite);
      
      saldoCumulativo += datiMese.entrate - datiMese.uscite;
      movimentiData.saldo.push(saldoCumulativo);
    });
    
    // Crea il grafico
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: movimentiData.labels,
        datasets: [
          {
            label: 'Entrate',
            data: movimentiData.entrate,
            borderColor: '#28a745',
            backgroundColor: 'rgba(40, 167, 69, 0.1)',
            tension: 0.1,
            fill: false
          },
          {
            label: 'Uscite',
            data: movimentiData.uscite,
            borderColor: '#dc3545',
            backgroundColor: 'rgba(220, 53, 69, 0.1)',
            tension: 0.1,
            fill: false
          },
          {
            label: 'Saldo Netto',
            data: movimentiData.saldo,
            borderColor: '#007bff',
            backgroundColor: 'rgba(0, 123, 255, 0.1)',
            tension: 0.1,
            fill: false
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: true,
        aspectRatio: 1.5,
        scales: {
          x: {
            title: {
              display: true,
              text: 'Tempo (Mese/Anno)'
            }
          },
          y: {
            beginAtZero: true,
            title: {
              display: true,
              text: 'Importo (€)'
            },
            ticks: {
              callback: function(value) {
                return '€ ' + value.toFixed(2);
              }
            }
          }
        },
        plugins: {
          legend: {
            position: 'bottom',
          },
          tooltip: {
            callbacks: {
              label: function(context) {
                return context.dataset.label + ': €' + context.parsed.y.toFixed(2);
              }
            }
          }
        }
      }
    });
  }
  
  // Inizializza il grafico quando il documento è pronto
  jQuery(document).ready(function() {
    // Includi Chart.js se non è già incluso
    if (typeof Chart === 'undefined') {
      const script = document.createElement('script');
      script.src = 'https://cdn.jsdelivr.net/npm/chart.js';
      script.onload = function() {
        initMovimentiChart();
      };
      document.head.appendChild(script);
    } else {
      initMovimentiChart();
    }
  });
});
</script>

<?php get_footer('vuoto');?>