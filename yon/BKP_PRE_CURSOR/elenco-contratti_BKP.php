<?php
/*Template name: elenco contratti*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    // echo "---------------------------------$my_user ($my_user_id)";
    //colori stati
    $nomeStati = ['Bozza','Emesso','Firmato','Iniziato','In essere','In scadenza','Disdetto','Rinnovato'];
    $bgColStati = ['#b9deff','#a07df2','#42d0c3','#fffa66','#ff7b00','#ff0000','#cccccc','#01c618'];
    $TxtColStati = ['#3c434a','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'];
    $elencoStatiFatture = ["Non saldata","Saldata parzialmente","Saldata","Nota di credito"];
    $elencoStatiFattureColori = ["#e60d0d","#ff892e","#61bb2d","#868686"];
    $apriNuovoContr = $_GET['apriNC'];

    // ELENCO CONTRATTI
    // $elencoContratti=[];
    // $the_queryContratti = new WP_Query( array( 'post_type' => 'contratti', 'post_status' => 'publish') );
    // if ( $the_queryContratti->have_posts() ) {
    //     while ( $the_queryContratti->have_posts() ) {
    //         $the_queryContratti->the_post();
    //         $contrId = get_the_ID();
    //         the_title();
    //         $elencoContratti[]=$contrId;

    //     }
    // }
    // $elencoContrattiTot = count($elencoContratti);
    // // ELENCO CLIENTI
    // $elencoKlienti=[];
    // $the_queryKlienti = new WP_Query( array( 'post_type' => 'klienti', 'post_status' => 'publish', 'meta_key' => 'idComm', 'meta_value' => $my_user_id) );
    // if ( $the_queryKlienti->have_posts() ) {
    //     while ( $the_queryKlienti->have_posts() ) {
    //         $the_queryKlienti->the_post();
    //         $kliNome = get_post_meta($post->ID, 'kliNome', true);
    //         $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
    //         $kliNC = $kliNome." ".$kliCognome;
    //         $elencoKlienti[]=$kliNC;
    //     }
    // }
    // $elencoKlientiTot = count($elencoKlienti);
    // // stati dei preventivi
    // $elencoStati = ['Bozza','Inviato','Revisione','Accettato','Rifiutato'];

?>
    
<div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
                <h1 class="mb-0"><strong>Vendite</strong></h1>
            </div>
        </div>
        <div class="row">
            <!-- INIZIO NUOVO CONTRATTO -->
            <div id="nuovoContratto" class="col-12" style="display:none">
                <form class="row text-black bg-light" method='POST' action='/crea-contratto' name="registraNuovoContratto" onsubmit="return false;">
                    <h3 class="col-12 text-center"><strong>Crea nuova vendita</strong></h3>
                    <h4 class="col-12"><strong>DATI DELLA VENDITA</strong></h4>
                    <p class="col-12"><strong>Numerazione, azienda emittente e cliente di riferimento</strong>, verranno ereditati dal contratto scelto</p>
                    <div class="col-12 col-md-3 mb-3">
                        <p class="mb-0"><strong>Preventivo di riferimento</strong></p>
                    <!-- </div>
                    <div class="col-12 col-md-9 mb-3 d-flex align-items-center"> -->
                        <p class='mb-0' id='prevdRiferimentoTitolo'></p>
                        <button type="button" class="ms-3 btn btn-verde" data-bs-toggle="modal" data-bs-target="#cercaPrev">Scegli</button>
                        <input id='NewcontrattoPrevRif' name='NewcontrattoPrevRif' value="" class="form-control d-none"> 
                    </div>
                    <div class="col-12 mb-3 d-flex align-items-center justify-content-strat">
                        <p class="mb-0 me-2"><strong>Durata contratto: inizio</strong></p>                    
                        <input name="NewcontrattoPartenza" value="" class="form-control me-2" id="NewcontrattoPartenza" type="date" class="form-control" style='width:200px'>
                        <p class="mb-0 me-2"><strong>fine:</strong></p>
                        <input name="NewcontrattoFine" value="" class="form-control" id="NewcontrattoFine" type="date" class="form-control" style='width:200px'>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <p class="mb-0"><strong>Data inizio fatturazione</strong></p>
                    </div>
                    <div class="col-12 col-md-9 mb-3">
                        <input name="NewcontrattoDataInizio" value="" class="form-control" id="NewcontrattoDataInizio" type="date" class="form-control" style='width:200px'>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <p class="mb-0"><strong>Durata in mesi</strong></p>
                    </div>
                    <div class="col-12 col-md-9 mb-3">
                        <input name="NewcontrattoDurata" value="" class="form-control" id="NewcontrattoDurata" type="number" style='width:200px'>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <p class="mb-0"><strong>Frequenza emissione fatture</strong></p>
                    </div>
                    <div class="col-12 col-md-9 mb-3">
                        <div class="d-flex">
                            <input name="NewcontrattoFrequenza" value="" class="form-control" id="NewcontrattoFrequenza" type="number" min="1" max="12" style='width:200px'>
                            <p class="ms-3 mb-0">mesi</p>
                        </div>
                        <p class="ms-3 mb-0">Per vendite <em>una tantum</em> impostare durata = frequenza</p>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <p class="mb-0"><strong>Dopo quanti mesi deve partire la prima rata (anche in caso di <em>una tantum</em></strong>)</p>
                    </div>
                    <div class="col-12 col-md-9 mb-3">
                        <input name="NewcontrattoMeseUT" value="" class="form-control" id="NewcontrattoMeseUT" type="number" min="0" max="12" style='width:200px'>
                        <p class="ms-3 mb-0">mesi</p>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <p class="mb-0"><strong>Modalità di pagamento</strong></p>
                    </div>
                    <div class="col-12 col-md-9 mb-3">
                        <?php
                        // INIZIO CHIAMATA FIC PER METODI DI PAGAMENTO
                    //     $autorizzazione = "Authorization: Bearer a/eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJyZWYiOiJxNm1KaHFCYzlOWW9xcjdPV2Q0bXJOTkM1RW9abzlwRiJ9.dOkvsAskmSjmtJKVwU76hoJ_1keeWBtxy-GMdgrm7_M";
                    //     $curl = curl_init();
                        
                    //     curl_setopt_array($curl, array(
                    //     CURLOPT_URL => 'https://api-v2.fattureincloud.it/c/757387/info/payment_methods',
                    //     CURLOPT_RETURNTRANSFER => true,
                    //     CURLOPT_ENCODING => '',
                    //     CURLOPT_MAXREDIRS => 10,
                    //     CURLOPT_TIMEOUT => 0,
                    //     CURLOPT_FOLLOWLOCATION => true,
                    //     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    //     CURLOPT_CUSTOMREQUEST => 'GET',
                    //     CURLOPT_HTTPHEADER => array(
                    //         $autorizzazione
                    //     ),
                    // ));
                    
                    // $response = curl_exec($curl);
                    
                    // curl_close($curl);
                    // // echo "$response<br>";
                    // $data = json_decode($response, true);
                    // $elencoData = $data['data'];
                    // echo "<select class='form-select' id='NewcontrattoModPagamento' name='NewcontrattoModPagamento' style='max-width:fit-content'>";
                    // echo "<option value=''>Scegli un metodo di pagamento...</option>";
                    // foreach ($elencoData as $dato) {
                    //     $tempId = $dato['id'];
                    //     $tempName = $dato['name'];
                    //     echo "<option value='$tempId'>$tempName</option>";
                    // }
                    // echo "</select>";
                    // echo "<input id='NewcontrattoModPagamentoNome' name='NewcontrattoModPagamentoNome' type='text' class='form-control' value=''>";
                    // echo $risultato;
                    // FINE CHIAMATA FIC PER METODI DI PAGAMENTO
                    // $modPagArray = ['RID','Bonifico','Digitale','altro'];
                    // echo "<select id='NewcontrattoModPagamento' name='NewcontrattoModPagamento' class='form-select' style='width:fit-content'>";
                    // foreach ($modPagArray as $modPag) {
                        //     echo "<option value='$modPag'>$modPag</option>";
                        // }
                        // echo "</select>";
                        // FINE CHIAMATA FIC PER METODI DI PAGAMENTO
                        ?>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <p class="mb-0"><strong>Stato</strong></p>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <p class="mb-0"><em>Bozza</em></p>
                        <?php
                        // $statoContrArray = ['Bozza','Emesso','Firmato','Iniziato','In essere','In scadenza','Disdetto','Rinnovato'];
                        // echo "<select id='NewcontrattoStato' name='NewcontrattoStato' class='form-select'>";
                        // foreach ($statoContrArray as $statoContr) {
                        //     if ($statoContr=="Bozza") {
                        //         echo "<option value='$statoContr' selected>$statoContr</option>";
                        //     } else {
                        //         echo "<option value='$statoContr'>$statoContr</option>";
                        //     }
                        // }
                        // echo "</select>";
                        ?>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <p class="mb-0"><strong>Rinnovo automatico</strong></p>
                    </div>
                    <div class="col-12 col-md-3 mb-3">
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
                    <div class="col-12 col-md-3 mb-3">
                        <p class="mb-0"><strong>Autore</strong></p>
                    </div>
                    <div class="col-12 col-md-9 mb-3">
                        <input id="NewcontrattoAutore" name="NewcontrattoAutore" class="form-control" readonly value="<?php echo $my_user_id;?>" style='width:200px'>
                    </div>
                    <h4 class="col-12"><strong>PRODOTTI</strong></h4>
                    <div class="col-12 col-md-3 mb-3">
                        <p class="mb-0"><strong>Elenco prodotti</strong></p>
                    </div>
                    <div class="col-12 col-md-9 mb-3">
                        <p class="mb-0"><em>I prodotti, le quantità e i prezzi, verranno ereditati dal preventivo</em></p>
                    </div>
                    <h4 class="col-12"><strong>SCONTO</strong></h4>
                    <div class="col-12 col-md-3 mb-3">
                        <p class="mb-0"><strong>Entità e tipo di sconto</strong></p>
                    </div>
                    <div class="col-12 col-md-9 mb-3">
                        <p class="mb-0"><em>Verranno ereditati dal preventivo</em></p>
                    </div>
                    <!-- <div class="col-12 col-md-3 mb-3">
                        <p class="mb-0"><strong>Elenco quantità prodotti</strong></p>
                    </div>
                    <div class="col-12 col-md-9 mb-3">
                        <input name="NewcontrattoElencoQtaProdotti" value="" class="form-control" id="NewcontrattoElencoQtaProdotti" type="text">
                    </div>
                    <div class="col-12 col-md-3 mb-3">
                        <p class="mb-0"><strong>Elenco prezzi prodotti</strong></p>
                    </div>
                    <div class="col-12 col-md-9 mb-3">
                        <input name="NewcontrattoElencoPrezziProdotti" value="" class="form-control" id="NewcontrattoElencoPrezziProdotti" type="text">
                    </div> -->
                    <div class="col-12 mb-3 d-flex justify-content-center">
                        <button type="button" class="btn btn-grigio mx-3" onclick="$('#nuovoContratto').toggle();">Annulla</button>
                        <button id="registraOn" type="button" class="btn btn-verde  mx-3 d-none" onclick="document.registraNuovoContratto.submit()">Registra</button>
                        <button id="registraOff" type="button" class="btn btn-grigio mx-3">Registra</button>
                    </div>
                </form>
             </div>
            <!-- FINE NUOVO CONTRATTO -->
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-striped">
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
                            $the_queryContratti = new WP_Query( array( 'post_type' => 'contratti', 'post_status' => 'publish' ) );
                        } else {
                            // echo "--------------------------------------ruolo altro";
                            $the_queryContratti = new WP_Query( array( 'post_type' => 'contratti', 'post_status' => 'publish','meta_query' => array(array('key' => 'contrattoAutore','value' => $my_user_id ))) );
                        }
                        if ( $the_queryContratti->have_posts() ) {
                            $indiceContratti = 1;
                            echo "<tbody>";
                            while ( $the_queryContratti->have_posts() ) {
                                $the_queryContratti->the_post();
                                $contrId = get_the_ID();
                                // echo "------------------------------------------$contrId";
                                $contrattoTitolo = get_the_title();
                                $contrattoNumero = get_post_meta($post->ID, 'contrattoNumero', true);
                                $contrattoAnno = get_post_meta($post->ID, 'contrattoAnno', true);
                                $contrattoCliente = get_post_meta($post->ID, 'contrattoCliente', true);
                                $contrattoEmittente = get_post_meta($post->ID, 'contrattoEmittente', true);
                                $contrattoDataInizio = get_post_meta($post->ID, 'contrattoDataInizio', true);
                                $contrDataArray = explode("-",$contrattoDataInizio);
                                $contrDataIta = $contrDataArray[2]."-".$contrDataArray[1]."-".$contrDataArray[0];
                                $contrattoDurata = get_post_meta($post->ID, 'contrattoDurata', true);
                                $contrattoFrequenza = get_post_meta($post->ID, 'contrattoFrequenza', true);
                                $contrattoModPagamento = get_post_meta($post->ID, 'contrattoModPagamento', true);
                                $contrattoModPagamentoNome = get_post_meta($post->ID, 'contrattoModPagamentoNome', true);
                                $contrattoElencoIdProdotti = get_post_meta($post->ID, 'contrattoElencoIdProdotti', true);
                                $contrattoElencoQtaProdotti = get_post_meta($post->ID, 'contrattoElencoQtaProdotti', true);
                                $contrattoPrevRif = get_post_meta($post->ID, 'contrattoPrevRif', true);
                                $contrattoRinnovo = get_post_meta($post->ID, 'contrattoRinnovo', true);
                                $contrattoStato = get_post_meta($post->ID, 'contrattoStato', true);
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
                                $the_queryklienti = new WP_Query( array( 'post_type' => 'klienti', 'page_id' => $contrattoCliente) );
                                if ( $the_queryklienti->have_posts() ) {
                                    while ( $the_queryklienti->have_posts() ) {
                                        $the_queryklienti->the_post();
                                        $kliNome = get_post_meta($post->ID, 'kliNome', true);
                                        $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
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
                                } else {
                                    for ($a=0;$a<$emittElencoUtentiArrayTot;$a++) {
                                        if ($emittElencoUtentiArray[$a] == $my_user_id) {
                                            $abilita=1;
                                        }
                                    }
                                }
                                if ($abilita==1) {
                                    echo "<tr class='contratto'>";
                                    echo "<td scope='row' class='datoNumAnno'>$contrattoNumero/$contrattoAnno</td>";
                                    echo "<td class=''><a class='datoTitolo' href='/contratto?contr=$contrId'>$contrattoTitolo</a></td>";
                                    echo "<td class=''><a class='datoEmittente' href='/emittente?e=$contrattoEmittente'>$emittNome</a></td>";
                                    echo "<td class=''><a class='datoCliente' href='/cliente?k=$contrattoCliente'>$kliNome $kliCognome</a></td>";
                                    echo "<td class='datoData'>$contrDataIta<span class='datoData d-none'>$contrattoDataInizio</span></td>";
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
                <div class="mx-2 py-3 mb-3 border-bottom d-flex justify-content-start align-items-center">
                    <button title="Filtra o cerca" id="applicaFiltri" class="btn btn-verde"><i class="ph-fill ph-magnifying-glass h3"></i></button>
                    <div id="filtri" class="justify-content-start align-items-center flex-wrap" style="display:none">
                        <div class="form-group me-3 mb-3 mb-md-0" >
                            <label for='numAnnoPrev'>Numero:</label>
                            <input id="numAnnoPrev" name="numAnnoPrev" type="text" class="form-control" placeholder="N/YYYY">
                        </div>
                        <div class="form-group me-3 mb-3 mb-md-0" >
                            <label for='elencoEmittenti'>Emittente:</label>
                            <select id='elencoEmittenti' class="form-select">
                                <option value="">Nessuna</option>
                                <?php 
                                
                                for ($emitt=0;$emitt <$elencoEmittentiTot; $emitt++) {
                                    echo "<option value='$elencoEmittenti[$emitt]'>$elencoEmittenti[$emitt]</option>";
                                } ?>
                            </select>
                        </div>
                        <div class="form-group me-3 mb-3 mb-md-0" >
                            <label for='stringTitolo'>Titolo:</label>
                                <input id="stringTitolo" name="stringTitolo" type="text" class="form-control" >
                            </select>
                        </div>
                        <div class="form-group me-3 mb-3 mb-md-0" >
                            <label for='elencoKlienti'>Cliente:</label>
                            <select id="elencoKlienti" class="form-select">
                                <option value="">Nessuno</option>
                                <?php for ($klie=0;$klie <$elencoKlientiTot; $klie++) {
                                    echo "<option value='$elencoKlienti[$klie]'>$elencoKlienti[$klie]</option>";
                                } ?>
                            </select>
                        </div>
                        <div class="form-group me-3 mb-3 mb-md-0" >
                            <label for='elencoStati'>Stato:</label><!--  da fare -->
                            <select id="elencoStati" class="form-select">
                                <option value="">Nessuno</option>
                                <?php for ($stat=0;$stat <5; $stat++) {
                                    echo "<option value='$elencoStati[$stat]'>$elencoStati[$stat]</option>";
                                } ?>
                            </select>
                        </div>
                        <div class="form-group me-3 mb-3 mb-md-0" ><!--  da fare -->
                            <label for='dataDaPrev'>Data da:</label>
                            <input type="date" class="form-control" value="" id="dataDaPrev" name="dataDaPrev">
                        </div>
                        <div class="form-group me-3 mb-3 mb-md-0" >
                            <label for='dataAlPrev'>Data a:</label>
                            <input type="date" class="form-control" value="" id="dataAlPrev" name="dataAlPrev">
                        </div>
                        <button title="Pulisci i filtri" id="resetFiltriPrev" tyoe="button" class="me-3 btn btn-arancione" ><i class="ph-bold ph-arrows-clockwise h3"></i></button>
                        <button title="Cancella e chiudi" id="cancellaFiltriPrev" tyoe="button" class="me-3 btn btn-rosso" ><i class="ph-fill ph-prohibit h3"></i></button>
                    </div>
                    <?php if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { ?>
                        <button title="Nuovo contratto" class="ms-auto me-3 btn btn-verde" onclick="$('#nuovoContratto').toggle();"><i class="ph-bold ph-plus-circle h3"></i></button>
                    <?php } ?>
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

        $the_queryPrevContr = new WP_Query( array( 'post_type' => 'preventivi', 'meta_query' => array(array('key' => 'prevStato','value' => 'Accettato'),array('key' => 'prevAutore','value' => $my_user_id))  ) );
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

<?php } else { ?>

<?php } ?>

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