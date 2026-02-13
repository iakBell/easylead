<?php
/*Template name: configura contratto*/
?>
<?php get_header('vuoto');?>

<?php 
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    // echo "<div class='ms-5'>Salve $my_user</div>";

$contrId = $_GET['contr'];
// $elencoStatiFatture = ["Non saldata","Saldata parzialmente","Saldata","Nota di credito"];
// $elencoStatiFattureColori = ["#fff6a9","#fdd7b6","#cfffb3","#ff929c"];
// $elencoStatiFatture = array("Non emittibile", "Emittibile", "Emessa", "Parzialmente saldata", "Saldata", "Nota di credito");
// $elencoStatiFattureColori = array("#c3bcbc", "#fff6a9", "#ff9393", "#ffb37c", "#a3ffa0", "#a0dbff");
//se questa var esiste allora si è di ritorno da un salva ?>
<div class="wrap noPrint">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 text-black">
                <?php 
                // QUESTO FILE SERVE SOLO PER CONFIGURARE, LA CREAZIONE O MODIFICA VA SPOSTATA SU UN ALTRO FILE
                    // echo "prevId =$prevId";
                    $the_queryContratto = new WP_Query( array( 'post_type' => 'contratti','page_id' => $contrId ) );
                    if ( $the_queryContratto->have_posts() ) {
                        while ( $the_queryContratto->have_posts() ) {
                            $the_queryContratto->the_post();
                            $contrattoTitolo = get_the_title();

                            // dati iniziali
                            $contrattoNumero = get_post_meta($post->ID, 'contrattoNumero', true);
                            $contrattoAnno = get_post_meta($post->ID, 'contrattoAnno', true);
                            $contrattoCliente = get_post_meta($post->ID, 'contrattoCliente', true);// CLIENTE
                            $contrattoEmittente = get_post_meta($post->ID, 'contrattoEmittente', true);
                            $contrattoPrevRif = get_post_meta($post->ID, 'contrattoPrevRif', true);
                            $contrattoAutore = get_post_meta($post->ID, 'contrattoAutore', true);
                            // date durata
                            $contrattoPartenza = get_post_meta($post->ID, 'contrattoPartenza', true);
                            $contrattoFine = get_post_meta($post->ID, 'contrattoFine', true);
                            // dati fatturazione
                            $contrattoDataInizio = get_post_meta($post->ID, 'contrattoDataInizio', true);
                            $contrattoDurata = get_post_meta($post->ID, 'contrattoDurata', true);
                            $contrattoFrequenza = get_post_meta($post->ID, 'contrattoFrequenza', true);
                            // $contrattoMeseUT = get_post_meta($post->ID, 'contrattoMeseUT', true);
                            $contrattoPrimaRataImportoEuro = get_post_meta($post->ID, 'contrattoPrimaRataImportoEuro', true);
                            $contrattoPrimaRataImportoCent = get_post_meta($post->ID, 'contrattoPrimaRataImportoCent', true);
                            $contrattoPrimaRata =0;
                            // pagamento
                            $contrattoTotImponibile = get_post_meta($post->ID, 'contrattoTotImponibile', true);
                            $contrattoIva = get_post_meta($post->ID, 'contrattoIva', true);
                            $contrattoSconto = get_post_meta($post->ID, 'contrattoSconto', true);
                            $contrattoTipoSconto = get_post_meta($post->ID, 'contrattoTipoSconto', true);
                            $contrattoModPagamento = get_post_meta($post->ID, 'contrattoModPagamento', true);
                            $contrattoModPagamentoNome = get_post_meta($post->ID, 'contrattoModPagamentoNome', true);
                            $contrattoRataCambioKli = get_post_meta($post->ID, 'contrattoRataCambioKli', true);// CLIENTE
                            // prodotti
                            $contrattoElencoIdProdotti = get_post_meta($post->ID, 'contrattoElencoIdProdotti', true);
                            $contrattoElencoQtaProdotti = get_post_meta($post->ID, 'contrattoElencoQtaProdotti', true);
                            $contrElencoAddon = get_post_meta($post->ID, 'contrElencoAddon', true);
                            $contrElencoAddonArray = explode(',', $contrElencoAddon);
                            $contrElencoAddonRataPartenza = get_post_meta($post->ID, 'contrElencoAddonRataPartenza', true);
                            $contrElencoAddonRataPartenzaArray = explode(",",$contrElencoAddonRataPartenza);
                            // altri dati
                            $contrattoStato = get_post_meta($post->ID, 'contrattoStato', true);
                            $contrattoRinnovo = get_post_meta($post->ID, 'contrattoRinnovo', true);
                            $quantiPrev = count($contrElencoAddonArray);

                            // echo "-------------------------------------------------$contrattoMeseUT";
                            // echo "elenco QTA prod: $prevElencoQtaProd";
                            if ($contrattoElencoIdProdotti && $contrattoElencoIdProdotti!="") {
                                $contrattoElencoIdProdottiArray = explode(",", $contrattoElencoIdProdotti);
                                $contrattoElencoQtaProdottiArray = explode(",", $contrattoElencoQtaProdotti);
                            }
                            // CARICO I DATI DEL CLIENTE IN CASO DOVESSERO ESSERE UTILI
                            $the_queryKliente = new WP_Query( array( 'post_type' => 'klienti','page_id' => $contrattoCliente ) );
                            if ( $the_queryKliente->have_posts() ) {
                                while ( $the_queryKliente->have_posts() ) {
                                    $the_queryKliente->the_post();
                                    $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                                    //cliente privato o referente
                                    $kliNome = get_post_meta($post->ID, 'kliNome', true);
                                    $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                                    $kliEmail = get_post_meta($post->ID, 'kliEmail', true);
                                    $kliTelefono = get_post_meta($post->ID, 'kliTelefono', true);
                                    if ($kliTipo == "privato") {
                                        //dati privato
                                        $kliCf = get_post_meta($post->ID, 'kliCf', true);
                                        $kliPrivIndirizzo = get_post_meta($post->ID, 'kliPrivIndirizzo', true);
                                        $kliPrivCitta = get_post_meta($post->ID, 'kliPrivCitta', true);
                                        $kliPrivProv = get_post_meta($post->ID, 'kliPrivProv', true);
                                        $kliPrivCap = get_post_meta($post->ID, 'kliPrivCap', true);
                                    } else {
                                        //dati azienda
                                        $kliAziendaNome = get_post_meta($post->ID, 'kliAziendaNome', true);
                                        $kliAziendaPiva = get_post_meta($post->ID, 'kliAziendaPiva', true);
                                        $kliAziendaIndirizzo = get_post_meta($post->ID, 'kliAziendaIndirizzo', true);
                                        $kliAziendaCitta = get_post_meta($post->ID, 'kliAziendaCitta', true);
                                        $kliAziendaProv = get_post_meta($post->ID, 'kliAziendaProv', true);
                                        $kliAziendaCap = get_post_meta($post->ID, 'kliAziendaCap', true);
                                    }
                                }
                            }
                            // CARICO I DATI DELL'EMITTENTE IN CASO DOVESSERO ESSERE UTILI
                            $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti','page_id' => $contrattoEmittente ) );
                            if ( $the_queryEmitt->have_posts() ) {
                                while ( $the_queryEmitt->have_posts() ) {
                                    $the_queryEmitt->the_post();
                                    $emittNome = get_post_meta($post->ID, 'emittNome', true);
                                    $emittIndirizzo = get_post_meta($post->ID, 'emittIndirizzo', true);
                                    $emittCap = get_post_meta($post->ID, 'emittCap', true);
                                    $emittCitta = get_post_meta($post->ID, 'emittCitta', true);
                                    $emittProv = get_post_meta($post->ID, 'emittProv', true);
                                    $emittPiva = get_post_meta($post->ID, 'emittPiva', true);
                                    $emittCF = get_post_meta($post->ID, 'emittCF', true);
                                    $emittPrevAnni = get_post_meta($post->ID, 'emittPrevAnni', true);
                                    $emittPrevNumeri = get_post_meta($post->ID, 'emittPrevNumeri', true);
                                    $emittContrAnni = get_post_meta($post->ID, 'emittContrAnni', true);
                                    $emittContrNumeri = get_post_meta($post->ID, 'emittContrNumeri', true);
                                    $emittElencoUtenti = get_post_meta($post->ID, 'emittElencoUtenti', true);
                                    $emittFidToken = get_post_meta($post->ID, 'emittFidToken', true);
                                    $emittFidID = get_post_meta($post->ID, 'emittFidID', true);
                                    $emittFicEmail = get_post_meta($post->ID, 'emittFicEmail', true);
                                }
                            }
                        }
                    }
                ?>
                <div class="my-3 d-flex justify-content-start align-items-center">
                    <a href='/elenco-contratti' class='btn-tondo-b me-3'><i class="ph ph-caret-left"></i></a>
                    <h1 class="mb-0"><strong><?php echo $contrattoTitolo;?></strong></h1>
                </div>
                <div class="w-100 border-bottom mb-4"></diV>
                <div class="row">
                    <div class="col-12 col-md-3 border-end">
                        <p class="mb-0"><strong>Contratto N. <?php echo $contrattoNumero."/".$contrattoAnno;?></strong></p>
                        <?php
                        $the_queryPrev = new WP_Query( array( 'post_type' => 'preventivi', 'page_id' => $contrattoPrevRif));//carico tutte le campagne
                        if ( $the_queryPrev->have_posts() ) {
                            while ( $the_queryPrev->have_posts() ) {
                                $the_queryPrev->the_post();
                                $prevPrincID = get_the_ID();
                                $titoloPrev = get_the_title();
                            }
                        }
                        ?>
                        <p class='mb-0'><strong>Preventivo di riferimento:</strong> <?php echo $titoloPrev;?></p>
                        <p class="mb-0  "><strong>Emittente:</strong> <a href="/elenco-emittenti"><?php echo $emittNome;?></a></p>
                        <p class="mb-0  "><strong>Cliente:</strong> <a href="/cliente/?k=<?php echo $contrattoCliente;?>"><?php echo $kliNome." ".$kliCognome." (".$kliAziendaNome.")";?></a></p>
                        <?php if ($contrattoRataCambioKli && $contrattoRataCambioKli!="") {
                            echo "<p class='mb-0'>Attenzione: dalla rata n. $contrattoRataCambioKli è cambiato cliente.</p>";
                        } else {
                            echo "<p class='mb-0'>Nessuna rata ha un cambio cliente.</p>";
                        }?>
                        <p class="mb-0"><strong>Data inizio fatturazione: </strong><?php echo $contrattoDataInizio;?></p>
                        <p class="mb-0"><strong>Data partenza contratto: </strong><?php echo $contrattoPartenza;?></p>
                        <p class="mb-0"><strong>Data fine contratto: </strong><?php echo $contrattoFine;?></p>
                    </div>
                    <div class="col-12 col-md-3 border-end">
                        <?php
                        if ($contrElencoAddon && $contrElencoAddon!="") {
                            echo "<p class='mb-0  '><strong>Imponibile:</strong> $contrattoTotImponibile € <span class='testo-rosso'>(+ addon)</span></p>";
                        } else {
                            echo "<p class='mb-0  '><strong>Imponibile:</strong> $contrattoTotImponibile €</p>";
                        }
                        ?>
                        <p class="mb-0  "><strong>IVA:</strong> <?php echo $contrattoIva." €";?></p>
                        <?php
                        // determinare l'importo totale SENZA la eventuale prima rata
                        $contrattoTotImponibileN = str_replace(",",".",$contrattoTotImponibile);
                        $contrattoIvaN = str_replace(",",".",$contrattoIva);
                        $totContr = $contrattoTotImponibileN + $contrattoIvaN;
                        // calcolo eventuale prima rata
                        if ($contrattoPrimaRataImportoEuro && $contrattoPrimaRataImportoEuro>0) { 
                            $contrattoPrimaRata = $contrattoPrimaRataImportoEuro.".".$contrattoPrimaRataImportoCent;
                            ?>
                            <p class="mb-0  "><strong>Importo prima rata:</strong> <?php echo $contrattoPrimaRataImportoEuro.",".$contrattoPrimaRataImportoCent." €";?></p>
                        <?php } ?>
                        <p class="mb-0  "><strong>Totale:</strong> <?php echo $totContr." €";?></p>
                    </div>
                    <div class="col-12 col-md-3 border-end">
                        <p class="mb-0  "><strong>Durata:</strong> <?php echo $contrattoDurata;?> mesi</p>
                        <?php if ($contrattoFrequenza==1) {?>
                            <p class="mb-0  "><strong>Frequenza di fatturazione:</strong> <?php echo $contrattoFrequenza;?> mese</p>
                        <?php } else { ?>
                            <p class="mb-0  "><strong>Frequenza di fatturazione:</strong> <?php echo $contrattoFrequenza;?> mesi</p>
                        <?php } ?>
                            <!-- <p class="mb-0 d-none"><strong>Mese fatturaz. prima rata:</strong> <?php //echo $contrattoMeseUT;?></p> -->
                        <?php if ($contrattoModPagamentoNome!="") { ?>
                            <p class="mb-0  "><strong>Modalità di pagamento:</strong> <?php echo $contrattoModPagamentoNome;?></p>
                        <?php } else { ?>
                            <p class="mb-0  "><strong>Imposta un metodo di pagamento:</strong></p>
                            <form action="/contratto-cambia-metodo-pagamento" method="POST" class="d-flex justify-content-start align-items-start">
                                <?php 
                                // APPO
                                // INIZIO CHIAMATA FIC PER METODI DI PAGAMENTO
                                $url_metodi = "https://api-v2.fattureincloud.it/c/$emittFidID/info/payment_methods";
                                $autorizzazione = "Authorization: Bearer $emittFidToken";
                                $curl = curl_init();

                                curl_setopt_array($curl, array(
                                CURLOPT_URL => $url_metodi,
                                CURLOPT_RETURNTRANSFER => true,
                                CURLOPT_ENCODING => '',
                                CURLOPT_MAXREDIRS => 10,
                                CURLOPT_TIMEOUT => 0,
                                CURLOPT_FOLLOWLOCATION => true,
                                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                CURLOPT_CUSTOMREQUEST => 'GET',
                                CURLOPT_HTTPHEADER => array(
                                    $autorizzazione
                                ),
                                ));

                                $response = curl_exec($curl);

                                curl_close($curl);
                                // echo "-------METODI------------------------: $response<br>";
                                $data = json_decode($response, true);
                                $elencoData = $data['data'];
                                echo "<select class='form-select mb-4' id='CambiaModPagamento' name='CambiaModPagamento' style='max-width:fit-content'>";
                                    echo "<option value=''>Scegli...</option>";
                                        foreach ($elencoData as $dato) {
                                            $tempId = $dato['id'];
                                            $tempName = $dato['name'];
                                            echo "<option value='$tempId'>$tempName</option>";
                                        }
                                echo "</select>";
                                // FINE CHIAMATA FIC PER METODI DI PAGAMENTO
                                ?>
                                <input type="text" id="contrattoCambiaPagMetID" name="contrattoCambiaPagMetID" value="" class="d-none">
                                <input type="text" id="contrattoCambiaPagMetNome" name="contrattoCambiaPagMetNome" value="" class="d-none">
                                <input type="text" id="IDContrattoCambiaPagMet" name="IDContrattoCambiaPagMet" value="<?php echo $contrId;?>" class="d-none">
                                <button type="submit" id="cambiaMetPagContratto" class="btn btn-verde" style="display:none">Salva</button>
                            </form>
                        <?php } ?>
                    </div>
                    <form action="/cambia-stato-contratto" method="POST" class="col-12 col-md-3 d-flex justify-content-start align-items-start">
                        <?php 
                        $elencoStatiArray = ['Bozza','Emesso','Firmato','Iniziato','In essere','In scadenza','Disdetto','Rinnovato'];
                        $elencoStatiArrayTot = count($elencoStatiArray);            
                        echo "<p class='mb-0 me-2 mt-1'><strong>Stato:</strong></p>";
                        echo "<select id='contrattoStato' name='contrattoStato' class='form-select' style='width:140px;'>";
                        for ($stato = 0;$stato<$elencoStatiArrayTot;$stato++) {
                            if ($elencoStatiArray[$stato]== $contrattoStato) {
                                echo "<option value='$elencoStatiArray[$stato]' selected>$elencoStatiArray[$stato]</option>";
                            } else {
                                echo "<option value='$elencoStatiArray[$stato]'>$elencoStatiArray[$stato]</option>";
                            }
                        }
                        echo "</select>";
                        ?>
                        <input type="text" id="IDContrattoCambiaStato" name="IDContrattoCambiaStato" value="<?php echo $contrId;?>" class="d-none">
                        <button type="submit" id="cambiaStatoContratto" class="btn btn-verde" style="display:none">Salva</button>
                    </form>
                </div>
                <div class="row mb-3 justify-content-start align-items-start">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-12 mt-4">
                                <p class="mb-0  text-center"><strong>RATE</strong></p>
                            </div>
                        
                            <?php 
                            /////////////////////////////////////////////
                            // INIZIO creazione il piano di rateizzazione
                            $numRateDot = $contrattoDurata / $contrattoFrequenza;
                            $numRateArray = explode (".",$numRateDot);
                            $numRate = $numRateArray[0];
                            $numRateResto = $contrattoDurata % $contrattoFrequenza;
                            if ($numRateResto>0) {
                                $numRate++;
                            } else {
                            }
                            $contrattoDataInizioArray = explode("-",$contrattoDataInizio);
                            $giorno = $contrattoDataInizioArray[2];
                            $mese = $contrattoDataInizioArray[1];
                            $anno = $contrattoDataInizioArray[0];
                            // calcolo importo mensile
                            // verificare se ci siano rate con importo custom da togliere al calcolo per importo mensile
                            $impCustoEuroArray = array();
                            $impCustoCentArray = array();
                            $decrementoSaldate = array();
                            $impCustoZeroTot = 0;
                            $decrementoContrDurata = 0;
                            $TOTcreate = 0;
                            $the_queryFatturaImpCust = new WP_Query( array( 'post_type' => 'fatture','meta_query' => array( array( 'key' => 'fatturaContrRif', 'value' => $contrId ), ), ) );
                            if ( $the_queryFatturaImpCust->have_posts() ) {
                                while ( $the_queryFatturaImpCust->have_posts() ) {
                                    $the_queryFatturaImpCust->the_post();
                                    $fatturaImportoCustomEuro = get_post_meta($post->ID, 'fatturaImportoCustomEuro', true);
                                    $fatturaImportoCustomCent = get_post_meta($post->ID, 'fatturaImportoCustomCent', true);
                                    $fatturaImportoNetto = get_post_meta($post->ID, 'fatturaImportoNetto', true);
                                    $fatturaStato = get_post_meta($post->ID, 'fatturaStato', true);
                                    if ($fatturaImportoCustomEuro>0 || $fatturaImportoCustomEuro==="0") {
                                        // echo "--------------------------------Trovata fatt con importo custom fatturaImportoCustomEuro";
                                        $impCustoEuroArray [] = $fatturaImportoCustomEuro;
                                        $impCustoCentArray [] = $fatturaImportoCustomCent;
                                    } else {
                                        if ($fatturaImportoNetto!="") {
                                            $fatturaImportoNettoN = str_replace(",",".",$fatturaImportoNetto);
                                            $decrementoSaldate [] = $fatturaImportoNettoN;
                                        }
                                    }
                                    if ($fatturaImportoCustomEuro=="0") {
                                        $impCustoZeroTot++;
                                    }
                                    $TOTcreate++;
                                }
                                $TOTimpCustEuro = array_sum($impCustoEuroArray);
                                $TOTimpCustCent = array_sum($impCustoCentArray);
                                $TOTimpCust = "$TOTimpCustEuro.$TOTimpCustCent";
                                $NUMimpCust = count($impCustoEuroArray);
                                $SOMMAdecrementoSaldate = array_sum($decrementoSaldate);
                                $decrementoSaldateTOT = count($decrementoSaldate);
                                $decrementoContrDurata = ($NUMimpCust + $decrementoSaldateTOT) * $contrattoFrequenza;
                                echo "<div class='col-12 d-none'>";
                                echo "create: $TOTcreate<br>";
                                echo "fatt pers e saldate: $decrementoContrDurata<br>";
                                echo "personalizzate: $NUMimpCust per € $TOTimpCust<br>";
                                echo "azzerate: $impCustoZeroTot<br>";
                                echo "saldate: $decrementoSaldateTOT per € $SOMMAdecrementoSaldate<br>";
                                echo "</div>";
                            }
                            if ($contrattoPrimaRata ==0) {
                                // se NON c'è la prima rata custom";
                                // VRIFICARE SE $contrattoDurata e $decrementoContrDurata sono uguali, se lo sono non metterle nel calcolo sennò viene un /0 che è impossibile
                                if ($contrattoDurata==$decrementoContrDurata) {
                                    $importoMensile = (($contrattoTotImponibileN-$TOTimpCust)-$SOMMAdecrementoSaldate);
                                } else {
                                    $importoMensile = (($contrattoTotImponibileN-$TOTimpCust)-$SOMMAdecrementoSaldate)/($contrattoDurata-$decrementoContrDurata);
                                }

                            } else {
                                // se c'è la prima rata custom";
                                $importoMensile = ((($contrattoTotImponibileN-$TOTimpCust)-$SOMMAdecrementoSaldate) - $contrattoPrimaRata)/(($contrattoDurata-$decrementoContrDurata)-$contrattoFrequenza);
                            }
                            echo "<div class='col-12 d-none'>";
                                echo "<p>Importo totale: $contrattoTotImponibileN<br>Imp mensile al netto delle rate personalizzate: $importoMensile</p>";
                            echo "</div>";
                            // FINE creazione il piano di rateizzazione
                            ///////////////////////////////////////////
                            if ($contrattoStato=="Disdetto") {
                                $fondoRate = "bg-danger";
                            } else {
                                $fondoRate = "bg-white";
                            }
                            echo "<div class='box-rate col-12 d-flexNO justify-content-center align-items-center flex-wrap py-4 $fondoRate'>";
                                if ($contrattoDurata == $contrattoFrequenza) {
                                    echo "<div class='bg-ev-giallo px-3 py-2 mb-4'><em>NOTA: contratto di tipo <strong>UNA TANTUM</strong></em></div>";
                                }
                                echo "<div class='table-responsive'>";
                                    echo "<table class='table font-14'>";
                                        echo "<thead>";
                                            echo "<tr>";
                                                echo "<th scope='col'>Numero</th>";
                                                echo "<th scope='col'>Azioni</th>";
                                                echo "<th scope='col'>Importo</th>";
                                                echo "<th scope='col'>Data scadenza</th>";
                                                echo "<th scope='col'>Cliente</th>";
                                                echo "<th scope='col'>Emettibilità</th>";
                                                echo "<th scope='col'>Data emissione</th>";
                                                echo "<th scope='col'>Stato</th>";
                                                echo "<th scope='col'>Presenza addon</th>";
                                            echo "</tr>";
                                        echo "</thead>";
                                        echo "<tbody>";
                                            $meseC = $mese;
                                            $annoC = $anno;
                                            $dataOggi = date_create("now");
                                            // echo "Oggi:".$dataOggi->format("Y-n-j")."<br>";
                                            // echo $dataOggi->format("Y-n-j");
                                            $testFatt = 1;
                                            for ($rata=1;$rata<=$numRate;$rata++) {
                                            // VERIFICA ADDON
                                            // controlle se il numero di rata coincida con una rata nell'elenco rate degli addon
                                            // $rateMancanti = $numRate-($rata-1);
                                            // echo "rate mancanti: $rateMancanti";
                                            $importoRataMensileSingoloAddonTot=0;
                                            $presenzaAddonNellaRata = "no";
                                            for ($ratAdd=0;$ratAdd < $quantiPrev; $ratAdd++) {
                                                if ($contrElencoAddonRataPartenzaArray[$ratAdd]<=$rata) {
                                                    $the_queryAddon = new WP_Query( array( 'post_type' => 'preventivi', 'page_id' => $contrElencoAddonArray[$ratAdd]) );
                                                    if ( $the_queryAddon->have_posts() ) {
                                                        while ( $the_queryAddon->have_posts() ) {
                                                            $the_queryAddon->the_post();
                                                            $IdPrevInElenco = get_the_ID();
                                                            for ($addOn =0; $addOn < $quantiPrev; $addOn++) {
                                                                if ($IdPrevInElenco == $contrElencoAddonArray[$addOn]) {
                                                                    $prevTotImponibile = get_post_meta($post->ID, 'prevTotImponibile', true);// DATO X CONTRATTO
                                                                    $prevTotImponibile = str_replace(",",".",$prevTotImponibile);
                                                                    // if ($contrattoPrimaRata ==0) {
                                                                    //     $importoRataMensileSingoloAddon = $prevTotImponibile/(($numRate-$decrementoContrDurata)-1);
                                                                    // } else {
                                                                    //     $importoRataMensileSingoloAddon = $prevTotImponibile/($numRate-$decrementoContrDurata);
                                                                    // }
                                                                    $importoRataMensileSingoloAddon = $prevTotImponibile/12;
                                                                    $importoRataMensileSingoloAddon = number_format($importoRataMensileSingoloAddon,2);
                                                                    $importoRataMensileSingoloAddonTot = $importoRataMensileSingoloAddonTot + $importoRataMensileSingoloAddon;
                                                                    $presenzaAddonNellaRata = "sì";
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                            
                                            // echo "$importoRataMensileSingoloAddonTot<br>";
                                            // SISTEMA DI CARICAMENTO FATTURE GIÀ EMESSE
                                            // inizialmente ipotizzo che la fattura ci sia e... 
                                            if ($testFatt == 1) {
                                                // echo "testFatt == 1<br>rata: $rata";
                                                // ... provo a caricare i relativi dati
                                                $the_queryFattura = new WP_Query( array( 'post_type' => 'fatture','meta_query' => array( array( 'key' => 'fatturaNum', 'value' => $rata, ), array( 'key' => 'fatturaContrRif', 'value' => $contrId ), ), ) );
                                                if ( $the_queryFattura->have_posts() ) {
                                                    // echo "Fattura trovata<br>";
                                                    while ( $the_queryFattura->have_posts() ) {
                                                        $the_queryFattura->the_post();
                                                        $fattId = get_the_ID();
                                                        $fatturaNum = get_post_meta($post->ID, 'fatturaNum', true);
                                                        $fatturaStato = get_post_meta($post->ID, 'fatturaStato', true);
                                                        $fatturaContrRif = get_post_meta($post->ID, 'fatturaContrRif', true);
                                                        $fatturaDataEffettiva = get_post_meta($post->ID, 'fatturaDataEffettiva', true);
                                                        $fatturaNotaInserimento = get_post_meta($post->ID, 'fatturaNotaInserimento', true);
                                                        $fatturaImportoNetto = get_post_meta($post->ID, 'fatturaImportoNetto', true);
                                                        $fatturaImportoCustomEuro = get_post_meta($post->ID, 'fatturaImportoCustomEuro', true);
                                                        $fatturaImportoCustomCent = get_post_meta($post->ID, 'fatturaImportoCustomCent', true);
                                                        $fatturaNotaStorno = get_post_meta($post->ID, 'fatturaNotaStorno', true);
                                                        $fatturaNotaGenerale = get_post_meta($post->ID, 'fatturaNotaGenerale', true);
                                                        $fatturaCambioKli = get_post_meta($post->ID, 'fatturaCambioKli', true);
                                                        $fatturaGestione = get_post_meta($post->ID, 'fatturaGestione', true);
                                                        $fatturaDataEffettivaArray = explode("-",$fatturaDataEffettiva);
                                                        $fatturaDataEffettivaV = "$fatturaDataEffettivaArray[2]/$fatturaDataEffettivaArray[1]/$fatturaDataEffettivaArray[0]";
                                                        $fatturaIDFic = get_post_meta($post->ID, 'fatturaIDFic', true);
                                                        $fatturaDataFic = get_post_meta($post->ID, 'fatturaDataFic', true);
                                                        $notacreditoEsitoFic = get_post_meta($post->ID, 'notacreditoEsitoFic', true);
                                                        $notacreditoEsitoDataFic = get_post_meta($post->ID, 'notacreditoEsitoDataFic', true);
                                                        $fattureStatiArray = array("Non emittibile", "Emittibile", "Emessa", "Parzialmente saldata", "Saldata", "Nota di credito");
                                                        $fattureStatiArrayTot = count($fattureStatiArray);
                                                        $fattureColoreStatiArray = array("#ffffff", "#000000", "#ffffff", "#ffffff", "#ffffff", "#ffffff");
                                                        $fattureColoreBgStatiArray = array("#222222", "#e7cf00", "#df1d1d", "#f06501", "#06b600", "#0097f4");
                                                        for ($stt = 0; $stt <=$fattureStatiArrayTot; $stt++) {
                                                            if ($fattureStatiArray[$stt] == $fatturaStato) {
                                                                $sttCol = $fattureColoreStatiArray[$stt];
                                                                $sttColBg = $fattureColoreBgStatiArray[$stt];
                                                                // echo "-----------------------------------------------------------$sttColBg$fattureColoreStatiArray[$stt]";
                                                                break;
                                                            }
                                                        }
                                                        $fattFic = $fatturaIDFic !="" ? "<i class='ph ph-file font-30 ms-2'></i>" : "<i class='ph ph-file font-30 ms-2 testo-grigio'></i>";
                                                        $fattSdiFic = $fatturaDataFic !="" ? "<i class='ph ph-file-arrow-up font-30 ms-2'></i>" : "<i class='ph ph-file-arrow-up font-30 ms-2 testo-grigio'></i>";
                                                        $NCFic = $notacreditoEsitoFic || $notacreditoEsitoFic !="" ? "<i class='ph ph-file-x font-30 ms-2 testo-blu'></i>" : "<i class='ph ph-file-x font-30 ms-2 testo-grigio'></i>";
                                                        $NCSdiFic = $notacreditoEsitoDataFic !="" ? "<i class='ph ph-file-arrow-up font-30 ms-2 testo-blu'></i>" : "<i class='ph ph-file-arrow-up font-30 ms-2 testo-grigio'></i>";
                                                        // echo "Emessa";
                                                        $rataEsiste = 1;
                                                    }
                                                } else {
                                                    // echo "-------------------- nessuna fattura";
                                                    //... ma se non c'è la fattura...
                                                    // ...imposto il test di caricamento a zero, così le prossime nemmeno le carica
                                                    $testFatt = 0;
                                                    $ultimaFatt = $rata;
                                                    $fattId = NULL;
                                                    // echo "Nessuna fattura emessa<br>";
                                                    $sttColBg ="#c3bcbc";
                                                }
                                            }

                                            // TEST SE IL CONTRATTO È UNA TANTUM
                                            if ($contrattoDurata == $contrattoFrequenza) {
                                                // echo "-------------------- una tantum<br>";
                                                // if ($contrattoMeseUT && $contrattoMeseUT!="") {
                                                // echo "<div class='bg-ev-giallo px-3 py-2 rounded-4 flat-shadow'>Nota: contratto di tipo UNA TANTUM</div>";
                                                // SE SÌ, STAMPO L'UNICA RATA
                                                $importoRata = ($importoMensile*$contrattoFrequenza)+$importoRataMensileSingoloAddonTot;
                                                // $meseC = $meseC + $contrattoMeseUT;
                                                // echo $contrattoMeseUT;
                                                if ($fatturaImportoNetto != "" && !$fatturaImportoCustomEuro && $fatturaImportoCustomEuro!="0") {
                                                    $importoRataVisivo = $fatturaImportoNetto;
                                                } else {
                                                    $importoRataVisivo = str_replace(".",",", $importoRata);
                                                }
                                                if ($meseC > 12) {
                                                    $meseC = $meseC-12;
                                                    $annoC++;
                                                }
                                                echo "<tr id='fatt_$rata' class='box-fatturaNO'>";
                                                    echo "<td style='background-color:$sttColBg'>";
                                                    echo "<div class='d-flex justify-content-center align-items-center font-20 font-600'>$rata</div>";
                                                    echo "</td>";
                                                    echo "<td class='azioniRata'>";
                                                        echo "<div class='d-flex justify-content-start align-items-center'>";
                                                            if ($fattId && $fattId !="") {    
                                                                echo "<a class='bottoncino-brand' style='top:8px;right:8px' href='/fattura?fatt=$fattId'><i class='ph ph-eye'></i></a>";
                                                            }
                                                
                                                            echo "$fattFic $fattSdiFic $NCFic $NCSdiFic";
                                                        echo "</div>";
                                                    echo "</td>";
                                                    echo "<td>$importoRataVisivo € + IVA</td>";
                                                    echo "<td>$giorno/$meseC/$annoC</td>";
                                                    ///////////////////////////////////////////////////////////////////////////
                                                    if ($contrattoRataCambioKli && $contrattoRataCambioKli===$fatturaNum) {// VERIFICO SE C'È UNA RATA CAMBIO KLI DAL CONTRATTO
                                                    //SÌ C'È UNA RATA CAMBIO KLI DA CONTRATTO
                                                        $the_queryRataCambioKli = new WP_Query( array( 'post_type' => 'fatture','meta_query' => array(array('key'=>'fatturaNum','value'=>$contrattoRataCambioKli),array('key'=>'fatturaContrRif','value'=>$fatturaContrRif)) ) );
                                                        if ( $the_queryRataCambioKli->have_posts() ) {
                                                            while ( $the_queryRataCambioKli->have_posts() ) {
                                                                $the_queryRataCambioKli->the_post();
                                                                $rataCambioKli = get_the_id();
                                                                $fatturaCambioKli = get_post_meta($post->ID, 'fatturaCambioKli', true);
                                                                $contrattoCliente = $fatturaCambioKli;// TEST 1
                                                            }
                                                        } else {
                                                        }
                                                    } else {
                                                        if ($fatturaCambioKli && $fatturaCambioKli!="") {
                                                            $contrattoCliente = $fatturaCambioKli;// TEST 1
                                                        } else {
                                                            // NO, QUESTA RATA NON HA NESSUN CAMBIO KLI, QUINDI LA PRENDO DAL CONTRATTO DI RIFERIMENTO
                                                        }
                                                    }
                                                    // echo "id cliente= $contrattoCliente<br>";
                                                    //FINE NUOVA VERIONE CERCA CLIENTE
                                                    ///////////////////////////////////////////////////////////////////////////
                                                    if ($fatturaCambioKli && $fatturaCambioKli!="") {
                                                        $the_queryCambioKliente = new WP_Query( array( 'post_type' => 'klienti','page_id' => $contrattoCliente ) );
                                                        if ( $the_queryCambioKliente->have_posts() ) {
                                                            while ( $the_queryCambioKliente->have_posts() ) {
                                                                $the_queryCambioKliente->the_post();
                                                                $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                                                                if ($kliTipo=="azienda") {
                                                                    $kliAziendaNome = get_post_meta($post->ID, 'kliAziendaNome', true);
                                                                    $kliAziendaPiva = get_post_meta($post->ID, 'kliAziendaPiva', true);
                                                                    $nomeKli = "$kliAziendaNome ($kliAziendaPiva)";
                                                                } else {
                                                                    $kliNome = get_post_meta($post->ID, 'kliNome', true);
                                                                    $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                                                                    $nomeKli = "$kliNome $kliCognome";
                                                                }
                                                            }
                                                        }
                                                        echo "<td>$nomeKli</td>";
                                                    } else {
                                                        echo "<td>$kliAziendaNome<br><em class='text-muted font-12'>Rif. $kliNome $kliCognome</em></td>";
                                                    }
                                                    $dataFatt = date_create($annoC."-".$meseC."-".$giorno);
                                                    $dataDiff = date_diff($dataFatt,$dataOggi);
                                                    $emettibilita = $dataDiff->format("%R%a");
                                                    if ($emettibilita>=0) {
                                                        echo "<td class='testo-verde'><strong>$emettibilita giorni</strong>";
                                                        if ($ultimaFatt == $rata) {
                                                            echo "<form action='/crea-fattura' method='POST'>";
                                                            echo "<input name='fattContrID' value='$contrId' type='text' class='d-none'>";
                                                            echo "<input name='NumFatt' value='$rata' type='text' class='d-none'>";
                                                            echo "<input name='ImportoRata' value='$importoRataVisivo' type='text' class='d-none'>";
                                                        
                                                            if ($contrattoStato!="Disdetto") {
                                                                echo "TEST: OK";
                                                                echo "<button type='submit' class='bottoncino-verde' style='top:8px;right:8px;'><i class='ph ph-floppy-disk'></i></button>";
                                                            } else {
                                                                echo "TEST: KO";
                                                                echo "<button type='button' class='btn btn-alink top-0 end-0 font-30'><i class='ph-fill ph-prohibit'></i></button>";
                                                            }
                                                            echo "</form>";
                                                        }
                                                    } else {
                                                        echo "<td><strong class='testo-rosso'>$emettibilita giorni</strong></td>";
                                                    }
                                                    echo "</td>";
                                            
                                                    if ($rataEsiste == 1) {
                                                        echo "<td>$fatturaDataEffettiva</td>";
                                                        echo "<td>$fatturaStato</td>";
                                                        $rataEsiste =0;
                                                    } else {
                                                        echo "<td><em>Non emessa</em></td>";
                                                        if ($emettibilita>=0) {
                                                            echo "<td>Emittibile</td>";
                                                        } else {
                                                            echo "<td>Non emittibile </span></td>";
                                                        }
                                                    }
                                    
                                                    echo "<td>$presenzaAddonNellaRata</td>";
                                                echo "</tr>";
                                        
                                                $fattFic = "<i class='ph ph-file font-30 ms-2 testo-grigio'></i>";
                                                $fattSdiFic = "<i class='ph ph-file-arrow-up font-30 ms-2 testo-grigio'></i>";
                                                $NCFic = "<i class='ph ph-file-x font-30 ms-2 testo-grigio'></i>";
                                                $NCSdiFic = "<i class='ph ph-file-arrow-up font-30 ms-2 testo-grigio'></i>";
                                            } else {
                                                // INSERIRE QUI EVENTUALE UTLIMA RATA

                                                
                                                // SE NON È UNA TANTUMA, STAMPO LE RATE
                                                // STAMPO LA RATA SE È TRA LA PRIMA E LA PENULTIMA
                                                // if ($rata>0 && $rata <$numRate) {
                                                if ($rata>0) {
                                                    if ($rata == $numRate) {
                                                        // STAMPO L'ULTIMA RATA
                                                        if ($numRateResto>0) {
                                                            $meseC = $meseC + $numRateResto;
                                                            // if ($fatturaImportoCustomEuro && $fatturaImportoCustomEuro!="" || $fatturaImportoCustomEuro==0) {
                                                            if ($fatturaImportoCustomEuro === "0" || $fatturaImportoCustomEuro>0) {
                                                                $importoRata = "$fatturaImportoCustomEuro.$fatturaImportoCustomCent";
                                                            } else {
                                                                $importoRata = ($importoMensile*$numRateResto)+$importoRataMensileSingoloAddonTot;
                                                            }
                                                        } else {
                                                            if ($fatturaImportoCustomEuro==="0" || $fatturaImportoCustomEuro>0) {
                                                                $importoRata = "$fatturaImportoCustomEuro.$fatturaImportoCustomCent";
                                                            } else {
                                                                $importoRata = ($importoMensile*$contrattoFrequenza)+$importoRataMensileSingoloAddonTot;
                                                            }
                                                            $meseC = $meseC + $contrattoFrequenza;
                                                        }
                                                        $importoRataV = number_format($importoRata,2);
                                                        if ( $fatturaImportoNetto != "" && !$fatturaImportoCustomEuro && $fatturaImportoCustomEuro!="0") {
                                                            $importoRataVisivo = $fatturaImportoNetto;
                                                        } else {
                                                            $importoRataVisivo = str_replace(".",",", $importoRataV);
                                                        }
                                                        if ($meseC > 12) {
                                                            $meseC = $meseC-12;
                                                            $annoC++;
                                                        }

                                                        echo "<tr id='fatt_$rata' class='box-fatturaNO'>";
                                                        echo "<td style='background-color:$sttColBg'>";
                                                        echo "<div class='d-flex justify-content-center align-items-center font-20 font-600'>$rata</div>";
                                                        echo "</td>";
                                                        echo "<td class='azioniRata'>";
                                                            echo "<div class='d-flex justify-content-start align-items-center'>";
                                                                // if ($contrattoElencoFattureArray[$rataInElenco] !="") {
                                                                if ($fattId && $fattId !="") {
                                                                    // echo "<a class='bottoncino-brand position-absolute top-0 end-0' href='/fattura?fatt=$fattId&imp=$importoRataVisivo'><i class='ph ph-eye'></i></a>";
                                                                    echo "<a class='bottoncino-brand' style='top:8px;right:8px' href='/fattura?fatt=$fattId'><i class='ph ph-eye'></i></a>";
                                                                }
                                                                
                                                                echo "$fattFic $fattSdiFic $NCFic $NCSdiFic";
                                                            echo "</div>";
                                                        echo "</td>";
                                                        echo "<td>$importoRataVisivo € + IVA</td>";
                                                        echo "<td>$giorno/$meseC/$annoC</td>";
                                                        // if ($fatturaCambioKli && $fatturaCambioKli!="") {
                                                        ///////////////////////////////////////////////////////////////////////////
                                                        if ($contrattoRataCambioKli && $contrattoRataCambioKli===$fatturaNum) {// VERIFICO SE C'È UNA RATA CAMBIO KLI DAL CONTRATTO
                                                            $the_queryRataCambioKli = new WP_Query( array( 'post_type' => 'fatture','meta_query' => array(array('key'=>'fatturaNum','value'=>$contrattoRataCambioKli),array('key'=>'fatturaContrRif','value'=>$fatturaContrRif)) ) );
                                                            if ( $the_queryRataCambioKli->have_posts() ) {
                                                                while ( $the_queryRataCambioKli->have_posts() ) {
                                                                    $the_queryRataCambioKli->the_post();
                                                                    $rataCambioKli = get_the_id();
                                                                    $fatturaCambioKli = get_post_meta($post->ID, 'fatturaCambioKli', true);
                                                                    $contrattoCliente = $fatturaCambioKli;// TEST 1
                                                                }
                                                            } else {
                                                            }
                                                        } else {
                                                            if ($fatturaCambioKli && $fatturaCambioKli!="") {
                                                                $contrattoCliente = $fatturaCambioKli;// TEST 1
                                                            } else {
                                                            }
                                                        }
                                                        // echo "id cliente= $contrattoCliente<br>";
                                                        //FINE NUOVA VERIONE CERCA CLIENTE
                                                        ///////////////////////////////////////////////////////////////////////////
                                                        if ($fatturaCambioKli && $fatturaCambioKli!="") {
                                                            $the_queryCambioKliente = new WP_Query( array( 'post_type' => 'klienti','page_id' => $fatturaCambioKli ) );
                                                            if ( $the_queryCambioKliente->have_posts() ) {
                                                                while ( $the_queryCambioKliente->have_posts() ) {
                                                                    $the_queryCambioKliente->the_post();
                                                                    $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                                                                    if ($kliTipo=="azienda") {
                                                                        $kliAziendaNome = get_post_meta($post->ID, 'kliAziendaNome', true);
                                                                        $kliAziendaPiva = get_post_meta($post->ID, 'kliAziendaPiva', true);
                                                                        $nomeKli = "$kliAziendaNome ($kliAziendaPiva)";
                                                                    } else {
                                                                        $kliNome = get_post_meta($post->ID, 'kliNome', true);
                                                                        $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                                                                        $nomeKli = "$kliNome $kliCognome";
                                                                    }
                                                                }
                                                            }
                                                            echo "<td>$nomeKli</td>";
                                                        } else {
                                                            echo "<td>$kliAziendaNome<br><em class='text-muted font-12'>Rif. $kliNome $kliCognome</em></td>";
                                                        }
                                                    
                                                        $dataFatt = date_create($annoC."-".$meseC."-".$giorno);
                                                        $dataDiff = date_diff($dataFatt,$dataOggi);
                                                        $emettibilita = $dataDiff->format("%R%a");
                                                        if ($emettibilita>=0) {
                                                            echo "<td class='testo-verde'><strong>$emettibilita giorni ultima rata</strong>";
                                                            if ($ultimaFatt == $rata) {
                                                                echo "<form action='/crea-fattura' method='POST'>";
                                                                echo "<input name='fattContrID' value='$contrId' type='text' class='d-none'>";
                                                                echo "<input name='NumFatt' value='$rata' type='text' class='d-none'>";
                                                                echo "<input name='ImportoRata' value='$importoRataVisivo' type='text' class='d-none'>";
                                                                
                                                                if ($contrattoStato!="Disdetto") {
                                                                    echo "<button type='submit' class='bottoncino-verde' style='top:8px;right:8px;'><i class='ph ph-floppy-disk'></i>!</button>";
                                                                } else {
                                                                    echo "<button type='button' class='btn btn-alink top-0 end-0 font-30'><i class='ph-fill ph-prohibit'></i></button>";
                                                                }
                                                                echo "</form>";
                                                            }
                                                        } else {
                                                            echo "<td><strong class='testo-rosso'>$emettibilita giorni ultima rata</strong></td>";
                                                        }
                                                        echo "</td>";
                                                        if ($rataEsiste == 1) {
                                                            echo "<td>$fatturaDataEffettiva</td>";
                                                            echo "<td>$fatturaStato</td>";
                                                            $rataEsiste =0;
                                                        } else {
                                                            echo "<td><em>Non emessa</em></td>";
                                                            if ($emettibilita>=0) {
                                                                echo "<td>Emittibile</td>";
                                                            } else {
                                                                echo "<td>Non emittibile </span></td>";
                                                            }
                                                        }
                                                        echo "<td>$presenzaAddonNellaRata</td>";
                                                    echo "</tr>";
                                                } else {
                                                    // echo "Rata successiva";
                                                    // echo "Multi rata: $rata/$numRate";
                                                    if ($rata == 1 && $contrattoPrimaRata) {
                                                        $importoRata = ($contrattoPrimaRata)+$importoRataMensileSingoloAddonTot;
                                                    } else {
                                                        // if ($fatturaImportoCustomEuro!="" || $fatturaImportoCustomEuro==0) {
                                                        if ($fatturaImportoCustomEuro === "0" || $fatturaImportoCustomEuro>0) {
                                                            $importoRata = "$fatturaImportoCustomEuro.$fatturaImportoCustomCent";
                                                            // echo "-------------------- imp cust 0 o magg 0 - $rata";
                                                        } else {
                                                            $importoRata = ($importoMensile*$contrattoFrequenza)+$importoRataMensileSingoloAddonTot;
                                                        }
                                                    }
                                                    $importoRataV = number_format($importoRata,2);
                                                    if ($fatturaImportoNetto != "" && !$fatturaImportoCustomEuro && $fatturaImportoCustomEuro!="0") {
                                                        $importoRataVisivo = $fatturaImportoNetto;
                                                    } else {
                                                        $importoRataVisivo = str_replace(".",",", $importoRataV);
                                                    }
                                                    // $importoRataVisivo = str_replace(".",",", $importoRata);
                                                    if ($rata == 1) {
                                                        // $meseC = $meseC + $contrattoMeseUT;
                                                        $meseC = $meseC;
                                                    } else {
                                                        $meseC = $meseC + $contrattoFrequenza;
                                                    }
                                                    if ($meseC > 12) {
                                                        $meseC = $meseC-12;
                                                        $annoC++;
                                                    }
                                                
                                                    echo "<tr id='fatt_$rata' class='box-fatturaNO'>";
                                                        echo "<td style='background-color:$sttColBg'>";
                                                        echo "<div class='d-flex justify-content-center align-items-center font-20 font-600'>$rata</div>";
                                                        echo "</td>";
                                                        echo "<td class='azioniRata'>";
                                                            echo "<div class='d-flex justify-content-start align-items-center'>";
                                                                if ($fattId && $fattId !="") {
                                                                    // echo "<a class='bottoncino-brand position-absolute top-0 end-0' href='/fattura?fatt=$fattId&imp=$importoRataVisivo'><i class='ph ph-eye'></i></a>";
                                                                    echo "<a class='bottoncino-brand' style='top:8px;right:8px' href='/fattura?fatt=$fattId'><i class='ph ph-eye'></i></a>";
                                                                }
                                                                // $fattFic = $fatturaIDFic !="" ? "<i class='ph ph-file font-30 ms-2'></i>" : "<i class='ph ph-file font-30 ms-2 testo-grigio'></i>";
                                                                // $fattSdiFic = $fatturaDataFic !="" ? "<i class='ph ph-file-arrow-up font-30 ms-2'></i>" : "<i class='ph ph-file-arrow-up font-30 ms-2 testo-grigio'></i>";
                                                                // $NCFic = $notacreditoEsitoFic || $notacreditoEsitoFic !="" ? "<i class='ph ph-file-x font-30 ms-2 testo-blu'></i>" : "<i class='ph ph-file-x font-30 ms-2 testo-grigio'></i>";
                                                                // $NCSdiFic = $notacreditoEsitoDataFic !="" ? "<i class='ph ph-file-arrow-up font-30 ms-2 testo-blu'></i>" : "<i class='ph ph-file-arrow-up font-30 ms-2 testo-grigio'></i>";
                                                                echo "$fattFic $fattSdiFic $NCFic $NCSdiFic";
                                                            echo "</div>";
                                                        echo "</td>";
                                                        echo "<td>$importoRataVisivo € + IVA</td>";
                                                        echo "<td>$giorno/$meseC/$annoC</td>";
                                                        ///////////////////////////////////////////////////////////////////////////
                                                        if ($contrattoRataCambioKli && $contrattoRataCambioKli===$fatturaNum) {// VERIFICO SE C'È UNA RATA CAMBIO KLI DAL CONTRATTO
                                                            $the_queryRataCambioKli = new WP_Query( array( 'post_type' => 'fatture','meta_query' => array(array('key'=>'fatturaNum','value'=>$contrattoRataCambioKli),array('key'=>'fatturaContrRif','value'=>$fatturaContrRif)) ) );
                                                            if ( $the_queryRataCambioKli->have_posts() ) {
                                                                while ( $the_queryRataCambioKli->have_posts() ) {
                                                                    $the_queryRataCambioKli->the_post();
                                                                    $rataCambioKli = get_the_id();
                                                                    $fatturaCambioKli = get_post_meta($post->ID, 'fatturaCambioKli', true);
                                                                    $contrattoCliente = $fatturaCambioKli;// TEST 1
                                                                }
                                                            } else {
                                                            }
                                                        } else {
                                                            if ($fatturaCambioKli && $fatturaCambioKli!="") {
                                                                $contrattoCliente = $fatturaCambioKli;// TEST 1
                                                            } else {
                                                            }
                                                        }
                                                        // echo "id cliente= $contrattoCliente<br>";
                                                        //FINE NUOVA VERIONE CERCA CLIENTE
                                                        ///////////////////////////////////////////////////////////////////////////
                                                        
                                                        if ($fatturaCambioKli && $fatturaCambioKli!="") {
                                                            $the_queryCambioKliente = new WP_Query( array( 'post_type' => 'klienti','page_id' => $contrattoCliente ) );
                                                            if ( $the_queryCambioKliente->have_posts() ) {
                                                                while ( $the_queryCambioKliente->have_posts() ) {
                                                                    $the_queryCambioKliente->the_post();
                                                                    $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                                                                    if ($kliTipo=="azienda") {
                                                                        $kliAziendaNome = get_post_meta($post->ID, 'kliAziendaNome', true);
                                                                        $kliAziendaPiva = get_post_meta($post->ID, 'kliAziendaPiva', true);
                                                                        $nomeKli = "$kliAziendaNome ($kliAziendaPiva)";
                                                                    } else {
                                                                        $kliNome = get_post_meta($post->ID, 'kliNome', true);
                                                                        $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                                                                        $nomeKli = "$kliNome $kliCognome";
                                                                    }
                                                                }
                                                            }
                                                            echo "<td>$nomeKli</td>";
                                                        } else {
                                                            echo "<td>$kliAziendaNome<br><em class='text-muted font-12'>Rif. $kliNome $kliCognome</em></td>";
                                                        }
                                        
                                                        $dataFatt = date_create($annoC."-".$meseC."-".$giorno);
                                                        $dataDiff = date_diff($dataFatt,$dataOggi);
                                                        $emettibilita = $dataDiff->format("%R%a");
                                                        if ($emettibilita>=0) {
                                                            echo "<td class='testo-verde'><strong>$emettibilita giorni</strong>";
                                                            if ($ultimaFatt == $rata) {
                                                                echo "<form action='/crea-fattura' method='POST'>";
                                                                echo "<input name='fattContrID' value='$contrId' type='text' class='d-none'>";
                                                                echo "<input name='NumFatt' value='$rata' type='text' class='d-none'>";
                                                                echo "<input name='ImportoRata' value='$importoRataVisivo' type='text' class='d-none'>";
                                                                // echo "<input name='fattContrTitolo' value='$contrattoTitolo' type='text'>";
                                                                // echo "<input name='fattTitolo' value='Rata n.$rata contr. n. $contrattoNumero/$contrattoAnno di $contrattoEmittente' type='text'>";
                                                                // $dataOggiV = $dataOggi->format("Y-n-j");
                                                                // echo "<input name='fattData' value='$dataOggiV' type='date'>";
                                                                if ($contrattoStato!="Disdetto") {
                                                                    echo "<button type='submit' class='bottoncino-verde' style='top:8px;right:8px;'><i class='ph ph-floppy-disk'></i></button>";
                                                                } else {
                                                                    echo "<button type='button' class='btn btn-alink top-0 end-0 font-30'><i class='ph-fill ph-prohibit'></i></button>";
                                                                }
                                                                echo "</form>";
                                                            }
                                                        } else {
                                                            echo "<td><strong class='testo-rosso'>$emettibilita giorni</strong></td>";
                                                        }
                                                        echo "</td>";
                                                        if ($rataEsiste == 1) {
                                                            echo "<td>$fatturaDataEffettiva</td>";
                                                            echo "<td>$fatturaStato</td>";
                                                        $rataEsiste =0;
                                                        } else {
                                                            echo "<td><em>Non emessa</em></td>";
                                                            if ($emettibilita>=0) {
                                                                echo "<td>Emittibile</td>";
                                                            } else {
                                                                echo "<td>Non emittibile </span></td>";
                                                            }
                                                        }

                                                        echo "<td>$presenzaAddonNellaRata</td>";
                                                    echo "</tr>";
                                                    $sttColBg ="#c3bcbc";
                                                    $fattFic = "<i class='ph ph-file font-30 ms-2 testo-grigio'></i>";
                                                    $fattSdiFic = "<i class='ph ph-file-arrow-up font-30 ms-2 testo-grigio'></i>";
                                                    $NCFic = "<i class='ph ph-file-x font-30 ms-2 testo-grigio'></i>";
                                                    $NCSdiFic = "<i class='ph ph-file-arrow-up font-30 ms-2 testo-grigio'></i>";
                                                } 
                                                }
                                            }
                                $fatturaImportoNetto="";
                                $fatturaCambioKli="";
                                $fatturaImportoCustomEuro ="";
                                $fatturaIDFic ="";
                                $fatturaDataFic ="";
                                $sttColBg ="#c3bcbc";
                                $fattFic = "<i class='ph ph-file font-30 ms-2 testo-grigio'></i>";
                                $fattSdiFic = "<i class='ph ph-file-arrow-up font-30 ms-2 testo-grigio'></i>";
                                $NCFic = "<i class='ph ph-file-x font-30 ms-2 testo-grigio'></i>";
                                $NCSdiFic = "<i class='ph ph-file-arrow-up font-30 ms-2 testo-grigio'></i>";
                            }
                            // echo "Ultima rata: $ultimaFatt";
                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                            
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="wrap noPrint">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 text-black">
                <div class="row mb-3 justify-content-start align-items-center border-bottom pb-3">
                    <div class="col-12 my-5">
                        <h3><strong>Prodotti ereditati dal preventivo "<?php echo $titoloPrev;?>"</strong></h3>
                        <?php
                        if ($contrattoPrevRif && $contrattoPrevRif!= "") {
                            echo "<div id='elencoProdotti' class='table-responsive'>";
                            echo "<table class='table'>";
                            echo "<thead>";
                            echo "<tr>";
                            echo "<th scope='col'>Nome</th>";
                            echo "<th scope='col'>Quantità</th>";
                            echo "</tr>";
                            echo "</thead>";
                            echo "<tbody>";
                            if ($contrattoElencoIdProdottiArray && $contrattoElencoIdProdottiArray!="") {
                                $indicePrev =0;
                                foreach ($contrattoElencoIdProdottiArray as $prodotto) {
                                    // echo "----------------------------------prod: $prodotto";
                                    $the_queryProd = new WP_Query( array( 'post_type' => 'prodotti', 'page_id' => $prodotto ) );
                                    if ( $the_queryProd->have_posts() ) {
                                            while ( $the_queryProd->have_posts() ) {
                                                // echo $indicePrev;
                                                $the_queryProd->the_post();
                                                $prodNome = get_the_title();
                                                echo "<tr class='singoloProdotto'>";
                                                echo "<td class='prodDescr'><a href='/prodotto?prd=$prodotto' target='_blank'>$prodNome <i class='ph-fill ph-arrow-square-out'></i></a></td>";
                                                echo "<td class='prodPrezzoUnit'>$contrattoElencoQtaProdottiArray[$indicePrev]</td>";
                                                echo "</tr>";
                                            }
                                        }
                                        $indicePrev = $indicePrev+1;
                                    }
                                } else {
                                    echo "<tr><td colspan='10' style='text-align:center;padding-top:16px;padding-bottom:16px;color:#8e8e8e'><em>Non ci sono ancora prodotti per questo preventivo</em></td></tr>";
                                } 
                                echo "</tbody>";
                                echo "</table>";   
                                echo "</div>";
                            }
                            ?>                       
                    </div>
                    <div class='col-12'>
                        <h3><strong>Add on</strong></h3>
                        <div id='elencoProdotti' class='table-responsive'>
                        <table class='table'>
                            <thead>
                                <tr>
                                    <th scope='col'>NOME PREVENTIVO</th>
                                    <th scope='col'>IMPONIBILE</th>
                                    <th scope='col'>RATA DI PARTENZA</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($contrElencoAddonArray[0] && $contrElencoAddonArray[0] !="" && $contrElencoAddonArray[0]>0) {
                                    for ($c =0; $c < $quantiPrev;$c++) {
                                        $the_queryPrevXAddon = new WP_Query( array( 'post_type' => 'preventivi', 'page_id' => $contrElencoAddonArray[$c] ));
                                        if ( $the_queryPrevXAddon->have_posts() ) {
                                            while ( $the_queryPrevXAddon->have_posts() ) {
                                                $the_queryPrevXAddon->the_post();
                                                $prevTitolo = get_post_meta($post->ID, 'prevTitolo', true);
                                                $prevTotImponibile = get_post_meta($post->ID, 'prevTotImponibile', true);
                                                echo "<tr>";
                                                echo "<td>$prevTitolo</td>";
                                                echo "<td>$prevTotImponibile €</td>";
                                                echo "<td>$contrElencoAddonRataPartenzaArray[$c]</td>";
                                                echo "</tr>";
                                            }
                                        }
                                    }
                                } else {
                                    echo "<tr>";
                                    echo "<td colspan='3'><em>Nessun addon collegato a questo contratto</em></td>";
                                    echo "</tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                        <div class="col-12 mb-5">
                            <strong>Aggiungi nuovo addon</strong>
                            <form action='/contratto-aggiorna-addon' method='POST' class="d-flex justify-content-start align-items-center mb-4">
                                <p class="me-2 mb-0">Seleziona: </p>
                                <?php 
                                $the_queryElencoPrev = new WP_Query( array( 'post_type' => 'preventivi', 'post__not_in' => array( $prevPrincID ), 'meta_query' => array(array('key' => 'prevStato', 'value' => 'Accettato'))));//carico tutte i preventivi 
                                if ( $the_queryElencoPrev->have_posts() ) {
                                    echo "<select class='form-select me-3' id='aggiungiAddon' name='aggiungiAddon' style='width:fit-content'>";
                                    while ( $the_queryElencoPrev->have_posts() ) {
                                        $the_queryElencoPrev->the_post();
                                        $idPrevAccetatto = get_the_ID();
                                        for ($c =0; $c < $quantiPrev;$c++) {
                                            if ($idPrevAccetatto!=$contrElencoAddonArray[$c]) {
                                                $titoloPrevAccetatto = get_the_title();
                                                echo "<option value='$idPrevAccetatto'>$titoloPrevAccetatto</option>";
                                            }
                                        }
                                    }
                                    echo "</select>";
                                    echo "<p class='me-3 mb-0'>Rata di partenza: <input type='text' name='rataDiPartenza' id='rataDiPartenza' value='$ultimaFatt' readonly class='bg-transparent border-0' style='width:50px'></p>";
                                    echo "<button type='submit' class='btn btn-verde'>Scegli</button>";
                                } else {
                                    echo "<p>Non ci sono preventivi accettati</p>";
                                }
                                ?>
                                <input type='text' value='<?php echo $contrId;?>' name='contrIDxAddon' id='contrIDxAddon' class='d-none'>
                                <input type='text' value='<?php echo $contrattoTitolo;?>' name='contrTitoloxAddon' id='contrTitoloxAddon' class='d-none'>
                            </form>
                        </div>
                    </div>

                    <h3 class="mb-4"><strong>Allegati</strong></h3>
                    <?php $args = array(
                        'post_type' => 'attachment',
                        'numberposts' => -1,
                        'post_status' => null,
                        'post_parent' => $contrId,
                        'orderby' => 'title',
                        'order' => 'ASC'
                    );
                    $attachments = get_posts( $args );
                    echo "<div class='row mb-4 py-4 bg-white'>";
                    if ( $attachments ) {
                        foreach ( $attachments as $attachment ) {
                            // $controllo_nome = apply_filters( 'the_title', $attachment->post_title );
                            // $foto= wp_get_attachment_image_src( $attachment->ID, 'full');
                            $attachment_metadata = wp_get_attachment_metadata( $attachment->ID );
                            $IDfile = $attachment->ID;
                            $pesoFile = $attachment_metadata['filesize'];
                            $pesoFile = $pesoFile/1000;
                            $pesoFile = number_format($pesoFile,0);
                            ?>
                            <div class="col-12 col-md-4 d-flex justify-content-center align-items-center flex-column">
                                <div class="position-relative">
                                    <?php echo wp_get_attachment_image( $attachment->ID, 'thumbnail' );?>
                                    <a href="<?php echo $attachment->post_title;?>" download class="position-absolute top-0 start-100 translate-middle bottoncino-verde" style="box-shadow:4px 4px 8px rgba(0,0,0,0.25)"><i class="ph ph-download-simple"></i></a>
                                    <a title="elimina allegato" href="/cancella-file?IDfile=<?php echo $IDfile;?>&rdc=contratto&pTp=contr&pID=<?php echo $contrId;?>" class="position-absolute top-0 start-100 translate-middle bottoncino-rosso" style="box-shadow:4px 4px 8px rgba(0,0,0,0.25)"><i class="ph ph-trash"></i></a>
                                </div>
                                <a href="<?php echo $attachment->post_title;?>" class="text-center" target="_blank">
                                    <?php
                                    // echo "<p class='text-center'>";
                                    echo $attachment->post_title;
                                    echo "<br>($pesoFile kb) <i class='ph-duotone ph-arrow-square-out'></i>";
                                    // echo "</p>";
                                    ?>
                                </a>
                            </div>
                        <?php
                        }
                    } else {
                        echo "<p><em>Non ci sono allegati</em></p>";
                    }
                    echo "</div>";
                    ?>
                    <div class="row">
                        <div class="col-12 col-md-4">
                            <p><strong>Aggiungi un allegato</strong></p>
                            <p class="font-12"><em>Trascina o premi sfoglia</em></p>
                            <form action="/carica-file?rdc=contratto&pTp=contr&pID=<?php echo $contrId;?>" method="post" enctype="multipart/form-data" class="d-flex justify-content-start align-items-start">
                                <input type="file" name="profile_picture" class="form-control me-4 p-4 rounded-3" onchange="jQuery('#btnCaricaAllegato').removeClass('d-none')"  style="border:4px dashed #dee2e6;"/>
                                <button type="submit" name="submit" class="btn btn-verde d-none" id="btnCaricaAllegato">Carica</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php 
} else {
    echo "<div class='mt-5 text-center w-100'>Nessun utente connesso. Accedi per vedere questa pagina</div>";
}
?>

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