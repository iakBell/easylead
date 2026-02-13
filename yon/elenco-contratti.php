<?php
/*Template name: elenco contratti*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    // echo $ruolo;
    // echo "---------------------------------$my_user ($my_user_id)";
    //colori stati
    $nomeStati = ['Bozza','Emesso','Firmato','Iniziato','In essere','In scadenza','Disdetto','Variato','Rinnovato'];
    $bgColStati = ['#b9deff','#a07df2','#42d0c3','#fffa66','#ff7b00','#ff0000','#cccccc','#00ff00','#01c618'];
    $TxtColStati = ['#3c434a','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'];
    $elencoStatiFatture = ["Non saldata","Saldata parzialmente","Saldata","Nota di credito"];
    $elencoStatiFattureColori = ["#e60d0d","#ff892e","#61bb2d","#868686"];
    $apriNuovoContr = $_GET['apriNC'];
    $prevDiRif = $_GET['prev'];
    // recupera dati preventivo
    if ($prevDiRif && $prevDiRif!="") {
    $the_queryPreventivoRifGET = new WP_Query( array( 'post_type' => 'preventivi', 'page_id' => $prevDiRif) );
        if ( $the_queryPreventivoRifGET->have_posts() ) {
            while ( $the_queryPreventivoRifGET->have_posts() ) {
                $the_queryPreventivoRifGET->the_post();
                $prevRifTit = get_the_title();
            }
        }    
    } else {
        $prevRifTit = "";
        $prevDiRif = "";
    }
?>
    
<!-- <div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem"> -->
<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
                <h1 class="mb-0"><strong>Vendite</strong></h1>
                <!-- <button title="Filtra o cerca" class="bottoncino-arancione ms-auto" onclick="jQuery('#filtri').toggle();"><i class="ph ph-faders"></i></button> -->
                <?php if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { ?>
                    <button id="nuovoContrattoBtn" title="Nuovo contratto" class="ms-auto bottoncino-verde" onclick="$('#nuovoContratto').toggle();"><i class="ph ph-plus"></i></button>
                <?php } ?>
            </div>
        </div>
        <div class="row">
            <!-- INIZIO NUOVO CONTRATTO -->
            <div id="nuovoContratto" class="col-12" style="display:none">
                <form class="row text-black bg-ev-giallo py-3" method='POST' action='<?php echo home_url(); ?>/crea-contratto' name="registraNuovoContratto" onsubmit="return false;">
                    <h3 class="col-12 text-center"><strong>Crea nuova vendita</strong></h3>
                    <div class="col-12 col-md-12 mb-2 d-flex justify-content-start align-items-center">
                        <p class="mb-0 me-3"><strong>Preventivo di riferimento:</strong></p>
                        <p class='mb-0' id='prevdRiferimentoTitolo'><?php echo $prevDiRif." - ".$prevRifTit;?></p>
                        <button type="button" class="ms-3 btn btn-verde" data-bs-toggle="modal" data-bs-target="#cercaPrev">Scegli</button>
                        <input id='NewcontrattoPrevRif' name='NewcontrattoPrevRif' value="<?php echo $prevDiRif;?>" class="form-control d-none"> 
                    </div>
                    <p class="col-12 mb-4"><em>I seguenti dati verranno ereditati dal preventivo: <strong>numerazione, azienda emittente, cliente, prodotti ed eventuale scontistica</strong>.</em></p>
                    <!-- <div class="col-12 mb-3 d-flex align-items-center justify-content-strat"> -->
                    <div class="col-12 col-md-4 mb-3">
                        <p class="mb-0 me-3">Inizio contratto:</p>
                        <input name="NewcontrattoPartenza" value="" class="form-control me-2" id="NewcontrattoPartenza" type="date" class="form-control" style='width:200px'>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <p class="mb-0 me-3">Fine contratto:</p>
                        <input name="NewcontrattoFine" value="" class="form-control" id="NewcontrattoFine" type="date" class="form-control" style='width:200px'>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <p class="mb-0">Inizio periodo di fatturazione:</p>
                        <input name="NewcontrattoDataInizio" value="" class="form-control" id="NewcontrattoDataInizio" type="date" class="form-control" style='width:200px'>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <p class="mb-0 me-3">Tipo di contratto:</p>
                        <select id="tipoContratto" class="form-select">
                            <option value="rate">Rateale</option>
                            <option value="unatantum">Una tantum</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <p class="mb-0 me-3">Durata periodo di fatturazione (in mesi):</p>
                        <input name="NewcontrattoDurata" value="" class="form-control" id="NewcontrattoDurata" type="number" style='width:200px' placeholder="mesi" min="1" step="1">
                    </div>
                    <div class="col-12 col-md-4 mb-2">
                        <p class="mb-0 me-3">Frequenza emissione fatture (in mesi):</p>
                        <input name="NewcontrattoFrequenza" value="" class="form-control" id="NewcontrattoFrequenza" type="number" min="1" step="1" style='width:200px' placeholder="mesi">
                    </div>
                    <div class="col-12 col-md-4 mb-3 d-none">
                        <p class="mb-0">Offset inizio pagamenti:</p>
                        <input name="NewcontrattoMeseUT" value="" class="form-control" id="NewcontrattoMeseUT" type="number" style='width:200px' placeholder="mesi">
                    </div>
                    <div class="col-12 col-md-4 mb-2 d-none">
                        <p class="mb-0">Importo prima rata o una tantum:</p>
                        <div class="d-flex justify-content-start">
                            <input name="NewcontrattoPrimaRataImportoEuro" value="" class="form-control" id="NewcontrattoPrimaRataImportoEuro" type="number" style='width:100px' placeholder="Euro">
                            <p class="mb-0 mx-2">,</p>
                            <input name="NewcontrattoPrimaRataImportoCent" value="" class="form-control" id="NewcontrattoPrimaRataImportoCent" type="number" style='width:100px' placeholder="cent">
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <p class="mb-0">Rinnovo automatico</p>
                        <?php
                        $contrattoRinnovoArray = ['Si','No'];
                        echo "<select id='NewcontrattoRinnovo' name='NewcontrattoRinnovo' class='form-select' style='width:fit-content'>";
                        foreach ($contrattoRinnovoArray as $contrattoRinn) {
                            if ($contrattoRinn=="Si") {
                                echo "<option value='$contrattoRinn' selected>$contrattoRinn</option>";
                            } else {
                                echo "<option value='$contrattoRinn'>$contrattoRinn</option>";
                            }
                        }
                        echo "</select>";
                        ?>
                    </div>
                    <div class="col-12 col-md-8 mb-3">
                        <p class="mb-0">Password per la fatturazione:<br><em><small>Imposta una password per l'emissione delle rate successive alla prima</small></em></p>
                        <input name="NewcontrattoRataPassword" value="" class="form-control" id="NewcontrattoRataPassword" type="text" style='width:200px' maxlength="8" pattern="[a-zA-Z0-9]{8}" title="8 caratteri alfanumerici">
                        <p class="mb-0"><small><em>max 8 caratteri alfanumerici</em></small></p>
                    </div>
                    <div class="col-12 mb-3">
                        <p class="mb-0">Descrizione generale:<br><em><small>Questa descrizione potrà essere utilizzata nelle fatture come template</small></em></p>
                        <textarea name="NewcontrattoDescrizioneGenerale" value="" class="form-control" id="NewcontrattoDescrizioneGenerale" type="text" style='max-width:600px' pattern="[a-zA-Z0-9]" title="Solo caratteri alfanumerici"></textarea>
                    </div>
                    <div class="col-12 col-md-3 mb-3 d-none">
                        <p class="mb-0"><strong>Autore</strong></p>
                        <input id="NewcontrattoAutore" name="NewcontrattoAutore" class="form-control" readonly value="<?php echo $my_user_id;?>" style='width:200px'>
                    </div>
                    <div class="col-12 mb-3 d-flex justify-content-center mt-4">
                        <button type="button" class="btn btn-grigio mx-3" onclick="$('#nuovoContratto').toggle();">Annulla</button>
                        <button id="registraOn" type="button" class="btn btn-verde  mx-3 d-none" onclick="document.registraNuovoContratto.submit()">Registra</button>
                        <button id="registraOff" type="button" class="btn btn-grigio mx-3">Registra</button>
                    </div>
                </form>
             </div>
            <!-- FINE NUOVO CONTRATTO -->
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table font-14">
                        <thead>
                            <tr>
                                <th scope="col">N/Anno</th>
                                <th scope="col">DESCRIZIONE</th>
                                <th scope="col">AZIENDA</th>
                                <th scope="col">CLIENTE</th>
                                <th scope="col">DATA</th>
                                <th scope="col">IMPORTO</th>
                                <th scope="col">DURATA</div>
                                <th scope="col">RATA</div>
                                <th scope="col">MOD. PAGAM.</div>
                                <th scope="col">STATO</th>
                            </tr>
                        </thead>
                        <?php
                        if ($ruolo == "administrator" || $ruolo == "amministrazione") {
                            // echo "--------------------------------------ruolo admin o ammin";
                            $the_queryContratti = new WP_Query( array( 'post_type' => 'contratti', 'post_status' => 'publish') );
                        } else {
                            // echo "--------------------------------------ruolo altro";
                            $the_queryContratti = new WP_Query( array( 'post_type' => 'contratti', 'post_status' => 'publish','meta_query' => array(array('key' => 'contrattoAutore','value' => $my_user_id ))) );
                        }
                        if ( $the_queryContratti->have_posts() ) {
                            // echo "--------------------------------------hanno posts";
                            $indiceContratti = 1;
                            echo "<tbody>";
                            while ( $the_queryContratti->have_posts() ) {
                                $the_queryContratti->the_post();
                                $contrId = get_the_ID();
                                $contrattoTitolo = get_the_title();
                                $contrattoNumero = get_post_meta($post->ID, 'contrattoNumero', true);
                                $contrattoAnno = get_post_meta($post->ID, 'contrattoAnno', true);
                                $contrattoCliente = get_post_meta($post->ID, 'contrattoCliente', true);
                                $contrattoEmittente = get_post_meta($post->ID, 'contrattoEmittente', true);
                                $contrattoDataInizio = get_post_meta($post->ID, 'contrattoDataInizio', true);
                                $contrDataArray = explode("-",$contrattoDataInizio);
                                $contrDataIta = $contrDataArray[2]."-".$contrDataArray[1]."-".$contrDataArray[0];
                                // echo "------------------------------------------$contrDataIta";
                                $contrattoDurata = get_post_meta($post->ID, 'contrattoDurata', true);
                                $contrattoFrequenza = get_post_meta($post->ID, 'contrattoFrequenza', true);
                                $contrattoPrimaRataImportoEuro = get_post_meta($post->ID, 'contrattoPrimaRataImportoEuro', true);
                                $contrattoPrimaRataImportoCent = get_post_meta($post->ID, 'contrattoPrimaRataImportoCent', true);
                                $contrattoModPagamento = get_post_meta($post->ID, 'contrattoModPagamento', true);
                                $contrattoModPagamentoNome = get_post_meta($post->ID, 'contrattoModPagamentoNome', true);
                                $contrattoElencoIdProdotti = get_post_meta($post->ID, 'contrattoElencoIdProdotti', true);
                                $contrattoElencoQtaProdotti = get_post_meta($post->ID, 'contrattoElencoQtaProdotti', true);
                                $contrattoPrevRif = get_post_meta($post->ID, 'contrattoPrevRif', true);
                                $contrattoRinnovo = get_post_meta($post->ID, 'contrattoRinnovo', true);
                                $contrattoStato = get_post_meta($post->ID, 'contrattoStato', true);
                                // echo "------------------------------------------$contrattoDurata : $contrattoFrequenza = $numRateDot";
                                $numRateDot = $contrattoDurata / $contrattoFrequenza;
                                $numRateArray = explode (".",$numRateDot);
                                $numRate = $numRateArray[0];
                                $numRateResto = $contrattoDurata % $contrattoFrequenza;
                                if ($numRateResto>0) {
                                    $numRate++;
                                } else {
                                }
                                for ($stato=0; $stato <8;$stato++) {
                                    if ($contrattoStato == $nomeStati[$stato]) {
                                        $indexStato =$stato; 
                                    }
                                }
                                // recupera nome kliente
                                // echo "--------------------------------------recupera nome kliente ($contrattoCliente)";
                                $nomeCliente = '';
                                $the_queryklienti = new WP_Query( array( 'post_type' => 'klienti', 'page_id' => $contrattoCliente) );
                                if ( $the_queryklienti->have_posts() ) {
                                    while ( $the_queryklienti->have_posts() ) {
                                        $the_queryklienti->the_post();
                                        $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                                        $kliAziendaNome = get_post_meta($post->ID, 'kliAziendaNome', true);
                                        $kliNome = get_post_meta($post->ID, 'kliNome', true);
                                        $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                                        if ($kliTipo == "privato") {
                                            $nomeCliente = "$kliNome $kliCognome";
                                        } else {
                                            if ($kliAziendaNome != "") {
                                                $nomeCliente = "$kliAziendaNome";
                                            } else {
                                                $nomeCliente = "$kliNome $kliCognome";
                                            }
                                        }
                                    }
                                }
                                // recupera dati preventivo
                                $the_queryPreventivoRif = new WP_Query( array( 'post_type' => 'preventivi', 'page_id' => $contrattoPrevRif) );
                                if ( $the_queryPreventivoRif->have_posts() ) {
                                    while ( $the_queryPreventivoRif->have_posts() ) {
                                        $the_queryPreventivoRif->the_post();
                                        $prevTotImponibile = get_post_meta($post->ID, 'prevTotImponibile', true);// DATO X CONTRATTO
                                        $prevIva = get_post_meta($post->ID, 'prevIva', true);// DATO X CONTRATTO
                                    }
                                }
                                // recupera nome emittente
                                $the_queryEmittenti = new WP_Query( array( 'post_type' => 'emittenti', 'page_id' => $contrattoEmittente) );
                                if ( $the_queryEmittenti->have_posts() ) {
                                    while ( $the_queryEmittenti->have_posts() ) {
                                        $the_queryEmittenti->the_post();
                                        $emittNome = get_post_meta($post->ID, 'emittNome', true);
                                        $emittElencoUtenti = get_post_meta($post->ID, 'emittElencoUtenti', true);
                                        $emittElencoUtentiArray = explode(",",$emittElencoUtenti);
                                        $emittElencoUtentiArrayTot = count($emittElencoUtentiArray);
                                    }
                                }
                                // test se current user è nell'elenco user dell'emittente
                                $abilita=0;
                                if ($ruolo == "administrator" || $ruolo == "amministrazione") {
                                    $abilita=1;
                                    // echo "--------------------------------------abilita 1";
                                } else {
                                    for ($a=0;$a<$emittElencoUtentiArrayTot;$a++) {
                                        if ($emittElencoUtentiArray[$a] == $my_user_id) {
                                            $abilita=1;
                                            // echo "--------------------------------------abilita 2";
                                        }
                                    }
                                }
                                // echo "--------------------------------------abilita $abilita";
                                if ($abilita==1) {
                                    echo "<tr class='contratto'>";
                                    echo "<td scope='row' class='datoNumAnno'>$contrattoNumero/$contrattoAnno</td>";
                                    echo "<td class=''><a class='datoTitolo' href='".home_url()."/contratto?contr=$contrId'>$contrattoTitolo</a></td>";
                                    echo "<td class=''><a class='datoEmittente' href='".home_url()."/emittente?e=$contrattoEmittente'>$emittNome</a></td>";
                                    echo "<td class=''><a class='datoCliente' href='".home_url()."/cliente?k=$contrattoCliente'>$nomeCliente</a></td>";
                                    echo "<td class=''>$contrDataIta<span class='datoData d-none'>$contrattoDataInizio</span></td>";
                                    echo "<td class='datoImporto'>$prevTotImponibile €<br>(iva $prevIva €)</td>";
                                    echo "<td class='datoDurata'>$contrattoDurata mesi</td>";
                                    // recupera rate
                                    $the_queryRate = new WP_Query( array( 'post_type' => 'fatture', 'meta_key' => 'fatturaNum', 'orderby' => 'meta_value_num','order' => 'ASC','meta_query' => array(array('key' => 'fatturaContrRif','value' => $contrId))) );
                                    if ( $the_queryRate->have_posts() ) {
                                        while ( $the_queryRate->have_posts() ) {
                                            $the_queryRate->the_post();
                                            $fatturaNum = get_post_meta($post->ID, 'fatturaNum', true);
                                            $fatturaStato = get_post_meta($post->ID, 'fatturaStato', true);
                                            // echo "$fatturaNum: $fatturaStato<br>";
                                        }
                                    } else {
                                        $fatturaNum=0;
                                    }
                                    $colFattPallina="#ccc";
                                    for ($colFatt =0; $colFatt<4; $colFatt++) {
                                        if ($fatturaStato == $elencoStatiFatture[$colFatt]) {
                                            $colFattPallina=$elencoStatiFattureColori[$colFatt];
                                        }
                                    }
                                    echo "<td class='datoRata'><span class='px-2 text-center font-700 text-white' style='border-radius:50px 0 0 50px;background-color:$colFattPallina'>$fatturaNum</span><span class='px-2 text-center font-700 bg-secondary text-light' style='border-radius:0 50px 50px 0;'>$numRate</span></td>";
                                    echo "<td class='datoModPag'>$contrattoModPagamentoNome</td>";
                                    $fatturaStato="";
                                    $colFattPallina="#ccc";
                                    echo "<td class=''><div class='datoStato px-3 rounded-pill text-center' style='background-color:$bgColStati[$indexStato];color:$TxtColStati[$indexStato];width: fit-content;'>$nomeStati[$indexStato]</div></td>";
                                    echo "</tr>";
                                }
                                $abilita=0;
                            }
                            echo "</tbody>";
                        }
                        // FINE ELENCO PREVENTIVI PER QUESTO CLIENTE
                        $indiceContratti++;
                        ?>
                    </table>
                </div>
            </div>

            <!-- INIZIO FILTRI -->
            <div id="filtraContratti" class="col-12 order-first">
                <div class="mx-2 mb-3 border-bottom d-flex justify-content-start align-items-center flex-wrap font-14 pb-3">
                    
                    <!-- <div id="filtri" style="display:none"> -->
                        <i class="ph ph-magnifying-glass me-3 font-20"></i>
                    <div class="form-group me-3 mb-3 mb-md-0 font-14" >
                        <input id="numAnnoContr" name="numAnnoContr" type="text" class="form-control font-14" placeholder="Num/Anno..." onkeyup="cercaCerca('#numAnnoContr', '.contratto', '.datoNumAnno')">
                    </div>
                    <div class="form-group me-3 mb-3 mb-md-0" >
                        <input id="stringTitolo" name="stringTitolo" placeholder="Titolo..." type="text" class="form-control font-14" onkeyup="cercaCerca('#stringTitolo', '.contratto', '.datoTitolo')">
                    </div>
                    <div class="form-group me-3 mb-3 mb-md-0" >
                        <select id="elencoKlienti" class="form-select font-14" onchange="cercaCerca('#elencoKlienti', '.contratto', '.datoCliente')">
                            <option value="">Cliente...</option>
                            <?php 
                            $the_queryKlient = new WP_Query( array( 'post_type' => 'klienti' ) );
                            if ( $the_queryKlient->have_posts() ) {
                                while ( $the_queryKlient->have_posts() ) {
                                    $the_queryKlient->the_post();
                                    $klientTit = get_the_title();
                                    echo "<option value='$klientTit'>$klientTit</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group me-3 mb-3 mb-md-0" >
                        <select id="elencoStati" class="form-select font-14" onchange="cercaCerca('#elencoStati', '.contratto', '.datoStato')">
                            <option value="">Stato...</option>
                            <?php for ($stat=0;$stat <5; $stat++) {
                                echo "<option value='$nomeStati[$stat]'>$nomeStati[$stat]</option>";
                            } ?>
                        </select>
                    </div>
                    <div class="form-group me-3 mb-3 mb-md-0 d-flex justify-content-start align-items-center" ><!--  da fare -->
                        <p class='me-2 mb-0'>dal:</p>
                        <input type="date" class="form-control font-14" value="" id="dataDaContr" name="dataDaContr" onchange="cercaPerData('#dataDaContr', '#dataAlContr','.contratto','.datoData')">
                    </div>
                    <div class="form-group me-3 mb-3 mb-md-0 d-flex justify-content-start align-items-center" >
                        <p class='me-2 mb-0'>al:</p>
                        <input type="date" class="form-control font-14" value="" id="dataAlContr" name="dataAlContr" onchange="cercaPerData('#dataDaContr', '#dataAlContr','.contratto','.datoData')">
                    </div>
                    <button title="Pulisci i filtri" id="resetFiltriContr" tyoe="button" class="me-3 bottoncino-arancione" ><i class="ph ph-arrows-clockwise"></i></button>
                    <!-- </div> -->
                </div>
            </div>
            <!-- FINE FILTRI -->
        </div>
    </div>
</div>

<div class="modal fade" id="cercaPrev" tabindex="-1" aria-labelledby="cercaPrevLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="cercaPrevLabel">Scegli un preventivo di riferimento</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input name="cercaPrev" class="form-control mb-4" placeholder="cerca..." type="text">
        <!-- <button type="button" class="bottoncino-verde ms-3"><i class="ph-bold ph-magnifying-glass"></i></button> -->
        <?php 
        // scegli preventivo di riferimento

        // $the_queryPrevContr = new WP_Query( array( 'post_type' => 'preventivi', 'meta_query' => array(array('key' => 'prevStato','value' => 'Accettato'),array('key' => 'prevAutore','value' => $my_user_id))  ) );
        $the_queryPrevContr = new WP_Query( array( 'post_type' => 'preventivi', 'meta_query' => array(array('key' => 'prevStato','value' => 'Accettato') )) );
        // echo $prevPrevContr;
        if ( $the_queryPrevContr->have_posts() ) {
            echo "<div id='contrContenitore' class='d-flex flex-column justify-content-center'>";
            while ( $the_queryPrevContr->have_posts() ) {
                $the_queryPrevContr->the_post();
                //cliente privato o referente
                $prevContrId = get_the_ID();
                $prevNumero = get_post_meta($prevContrId, 'prevNumero', true);
                $prevAnno = get_post_meta($prevContrId, 'prevAnno', true);
                $prevData = get_post_meta($prevContrId, 'prevData', true);
                $prevStato = get_post_meta($prevContrId, 'prevStato', true);
                $prevTitolo = get_post_meta($prevContrId, 'prevTitolo', true);
                $prevEmitt = get_post_meta($prevContrId, 'prevEmitt', true);
                $prevKli = get_post_meta($prevContrId, 'prevKli', true);
                // cerco nome dell'emittente del preventivo
                $the_queryEmittentePrev = new WP_Query( array( 'post_type' => 'emittenti','page_id' => $prevEmitt ) );
                if ( $the_queryEmittentePrev->have_posts() ) {
                    while ( $the_queryEmittentePrev->have_posts() ) {
                        $the_queryEmittentePrev->the_post();
                        $emittNome = get_post_meta($post->ID, 'emittNome', true);
                    }
                }
                // cerco nome del cliente del preventivo
                $the_queryClientePrev = new WP_Query( array( 'post_type' => 'klienti','page_id' => $prevKli ) );
                if ( $the_queryClientePrev->have_posts() ) {
                    while ( $the_queryClientePrev->have_posts() ) {
                        $the_queryClientePrev->the_post();
                        $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                        if ($kliTipo=="azienda") {
                            $qualeKli = get_post_meta($post->ID, 'kliAziendaNome', true);
                        } else {
                            $kliNome = get_post_meta($post->ID, 'kliNome', true);
                            $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                            $qualeKli = $kliNome." ".$kliCognome;
                        }
                    }
                }
                echo "<button type='button' class='btnContr btn btn-alink mb-3 border' data-bs-dismiss='modal' onclick='jQuery(\"#NewcontrattoPrevRif\").val($prevContrId);jQuery(\"#prevdRiferimentoTitolo\").text(\"#$prevContrId\"+\" - \"+\"$prevTitolo\");'>$prevNumero/$prevAnno - $prevTitolo: da $emittNome a $qualeKli ($prevContrId)</button>";
            }
            echo "</div>";
        } else {
            echo "Non ci sono preventivi in stato 'accettato'";
        }
        wp_reset_postdata();
        ?>
      </div>
    </div>
  </div>
</div>

    <?php } else { 
    get_template_part('pagina-riservata');
} ?>

<?php if ($apriNuovoContr && $apriNuovoContr==1) { ?>
    <!-- <p>Apri nuovo contratto</p> -->
        <script>
            // alert("apri nuovo contratto");
            // document.getElementById("nuovoContratto").style.display = "block";
            jQuery('#nuovoContratto').toggle();            
        </script>
    <?php } ?>

<script>
jQuery(document).ready(function() {
  jQuery(window).keydown(function(event){
    if(event.keyCode == 13) {
      event.preventDefault();
      return false;
    }
  });
});
</script>

<?php get_footer('vuoto');?>