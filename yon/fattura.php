<?php
/*Template name: fattura*/
?>
<?php get_header('vuoto');?>
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />    

<?php 
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    
    // Controllo autorizzazione: solo amministrazione e administrator
    if (!in_array('administrator', $current_user->roles) && !in_array('amministrazione', $current_user->roles)) {
        echo "<div class='mt-5 text-center w-100'><h2>Accesso negato</h2><p>Non hai i permessi necessari per visualizzare questa pagina.</p><p>Questa pagina è riservata agli amministratori.</p></div>";
        get_footer('vuoto');
        exit;
    }

$fattIdPost = $_GET["fatt"];

?>
<div class="wrap noPrint">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 text-black">
                <?php
                $the_queryFattura = new WP_Query( array( 'post_type' => 'fatture','page_id' => $fattIdPost ) );
                if ( $the_queryFattura->have_posts() ) {
                    while ( $the_queryFattura->have_posts() ) {
                        $the_queryFattura->the_post();
                        $fattId = get_the_ID();
                        $fattTitolo = get_the_title();
                        $fatturaNum = get_post_meta($post->ID, 'fatturaNum', true);
                        $fatturaStato = get_post_meta($post->ID, 'fatturaStato', true);
                        // echo "fatturaStato: $fatturaStato";
                        $fatturaContrRif = get_post_meta($post->ID, 'fatturaContrRif', true);
                        $fatturaDataEffettiva = get_post_meta($post->ID, 'fatturaDataEffettiva', true);
                        $fatturaNotaInserimento = get_post_meta($post->ID, 'fatturaNotaInserimento', true);
                        $fatturaNotaStorno = get_post_meta($post->ID, 'fatturaNotaStorno', true);
                        $fatturaNotaGenerale = get_post_meta($post->ID, 'fatturaNotaGenerale', true);
                        $fatturaImportoNetto = get_post_meta($post->ID, 'fatturaImportoNetto', true);
                        $fatturaIva = get_post_meta($post->ID, 'fatturaIva', true);
                        // echo "fatturaIva: $fatturaIva<br>";
                        // Calcola correttamente il moltiplicatore: 1 + (IVA/100)
                        // Es: IVA 4% → 1 + (4/100) = 1.04, IVA 22% → 1 + (22/100) = 1.22
                        $fatturaIvaNum = floatval($fatturaIva);
                        $moltiplicatoreIva = 1 + ($fatturaIvaNum / 100);
                        // echo "Moltiplicatore IVA: $moltiplicatoreIva (per IVA $fatturaIva%)<br>";
                        // echo "Aliquota IVA: $fatturaIva<br>";
                        $descrFattura = get_post_meta($post->ID, 'descrFattura', true);
                        $fatturaCambioKli = get_post_meta($post->ID, 'fatturaCambioKli', true);///// SECONDA SCELTA, LA PRIMA È RATACAMBIOKLI DEL CONTRATTO
                        $fatturaImportoCustomEuro = get_post_meta($post->ID, 'fatturaImportoCustomEuro', true);
                        $fatturaImportoCustomCent = get_post_meta($post->ID, 'fatturaImportoCustomCent', true);
                        // $importoNetto = str_replace(",",".",$fatturaImportoNetto);
                        // $importoLordo = $importoNetto*$moltiplicatoreIva;
                        // $importoLordo = number_format($importoLordo,2,".","");
                        // // echo "Importo rata: $importoLordo";
                        // // importo netto per fattura gestita senza FiC
                        // if ($fatturaImportoCustomEuro && $fatturaImportoCustomEuro !="") {
                        //     $importoNettoCustom = $fatturaImportoCustomEuro.".".$fatturaImportoCustomCent;
                        //     $importoNettoCustom = number_format($importoNettoCustom,2,".","");
                        //     // echo "importoNettoCustom: $importoNettoCustom<br>";
                        //     $importoLordoCustom = $importoNettoCustom*$moltiplicatoreIva;
                        //     $importoLordoCustom = number_format($importoLordoCustom,2,".","");
                        // }
                        $fatturaDataEffettivaArray = explode("/",$fatturaDataEffettiva);
                        $fatturaDataEffettivaEng = $fatturaDataEffettivaArray[2]."-".$fatturaDataEffettivaArray[1]."-".$fatturaDataEffettivaArray[0];
                        $fatturaNotaImportoCustom = get_post_meta($post->ID, 'fatturaNotaImportoCustom', true);
                        $fatturaGestione = get_post_meta($post->ID, 'fatturaGestione', true);
                        $fatturaIDFic = get_post_meta($post->ID, 'fatturaIDFic', true);
                        $fatturaDataFic = get_post_meta($post->ID, 'fatturaDataFic', true);
                        $fatturaEsitoFic = get_post_meta($post->ID, 'fatturaEsitoFic', true);
                        $fatturaEsitoDataFic = get_post_meta($post->ID, 'fatturaEsitoDataFic', true);
                        $fatturaProforma = get_post_meta($post->ID, 'fatturaProforma', true);
                        $fatturaPayId = get_post_meta($post->ID, 'fatturaPayId', true);
                        $fatturaDuedate = get_post_meta($post->ID, 'fatturaDuedate', true);
                        $fatturaStatoFic = get_post_meta($post->ID, 'fatturaStatoFic', true);
                        $fatturaProformaArray = explode(",", $fatturaProforma);
                        $notacreditoIDFic = get_post_meta($post->ID, 'notacreditoIDFic', true);
                        $fatturaDataEmissFic = get_post_meta($post->ID, 'fatturaDataEmissFic', true);
                        $fatturaNumberFic = get_post_meta($post->ID, 'fatturaNumberFic', true);
                        $notacreditoEsitoFic = get_post_meta($post->ID, 'notacreditoEsitoFic', true);
                        $notacreditoEsitoDataFic = get_post_meta($post->ID, 'notacreditoEsitoDataFic', true);
                        // INIZIO SALDO PARZIALE
                        $fatturaSaldoParzEuro = get_post_meta($post->ID, 'fatturaSaldoParzEuro', true);
                        $fatturaSaldoParzEuroArray = explode("|", $fatturaSaldoParzEuro);
                        $fatturaSaldoParzEuroArrayTot = count($fatturaSaldoParzEuroArray);
                        $fatturaSaldoParzCent = get_post_meta($post->ID, 'fatturaSaldoParzCent', true);
                        $fatturaSaldoParzCentArray = explode("|", $fatturaSaldoParzCent);
                        $fatturaSaldoParzDate = get_post_meta($post->ID, 'fatturaSaldoParzDate', true);
                        $fatturaSaldoParzDateArray = explode("|", $fatturaSaldoParzDate);
                        // FINE SALDO PARZIALE
                        $fattureStatiArray = array("Non emittibile", "Emittibile", "Emessa", "Parzialmente saldata", "Saldata", "Nota di credito");
                        $fattureStatiArrayTot = count($fattureStatiArray);
                        $fattureColoreStatiArray = array("#ffffff", "#000000", "#ffffff", "#ffffff", "#ffffff", "#ffffff");
                        $fattureColoreBgStatiArray = array("#222222", "#e7cf00", "#980000", "#f06501", "#06b600", "#0097f4");
                        if ($fatturaSaldoParzEuro >0) {
                            $fatturaStato = "Parzialmente saldata";
                        }
                        for ($stt = 0; $stt <=$fattureStatiArrayTot; $stt++) {
                            if ($fattureStatiArray[$stt] == $fatturaStato) {
                                $sttCol = $fattureColoreStatiArray[$stt];
                                $sttColBg = $fattureColoreBgStatiArray[$stt];
                                // echo "-----------------------------------------------------------$fattureColoreStatiArray[$stt]";
                                break;
                            }
                        }
                        // echo "------------------------------------------Stato da wp: <span style='color:$sttCol'>$fatturaStato</span>";
                    }
                }

                // QUESTO FILE SERVE SOLO PER CONFIGURARE, LA CREAZIONE O MODIFICA VA SPOSTATA SU UN ALTRO FILE
                    // echo "prevId =$prevId";
                    $the_queryContratto = new WP_Query( array( 'post_type' => 'contratti','page_id' => $fatturaContrRif ) );
                    if ( $the_queryContratto->have_posts() ) {
                        while ( $the_queryContratto->have_posts() ) {
                            $the_queryContratto->the_post();
                            $contrattoId = get_the_ID();
                            $contrattoTitolo = get_the_title();
                            $contrattoNumero = get_post_meta($post->ID, 'contrattoNumero', true);
                            $contrattoAnno = get_post_meta($post->ID, 'contrattoAnno', true);
                            $contrattoRataCambioKli = get_post_meta($post->ID, 'contrattoRataCambioKli', true);//// PRIMA SCELTA PER DETERMINARE IL CLIENTE A CUI FATTURARE
                            $contrattoDataInizio = get_post_meta($post->ID, 'contrattoDataInizio', true);
                            // echo "CONTRATTO CAMBIO KLI: $contrattoRataCambioKli";
                            $contrattoCliente = get_post_meta($post->ID, 'contrattoCliente', true);// CLIENTE
                            $contrattoEmittente = get_post_meta($post->ID, 'contrattoEmittente', true);
                            
                            $contrattoDurata = get_post_meta($post->ID, 'contrattoDurata', true);
                            $contrattoFrequenza = get_post_meta($post->ID, 'contrattoFrequenza', true);
                            $contrattoModPagamento = get_post_meta($post->ID, 'contrattoModPagamento', true);
                            // echo "contrattoModPagamento: $contrattoModPagamento<br>";
                            $contrattoModPagamentoNome = get_post_meta($post->ID, 'contrattoModPagamentoNome', true);
                            // echo "contrattoModPagamentoNome: $contrattoModPagamentoNome<br>";
                            $presenzaRID = 0;
                            if (stripos($contrattoModPagamentoNome, "RID") !== false) {
                                $presenzaRID = 1;
                            }
                            // echo "presenzaRID: $presenzaRID<br>";
                            
                            $contrattoElencoIdProdotti = get_post_meta($post->ID, 'contrattoElencoIdProdotti', true);
                            $contrattoElencoQtaProdotti = get_post_meta($post->ID, 'contrattoElencoQtaProdotti', true);
                            $contrattoStato = get_post_meta($post->ID, 'contrattoStato', true);
                            $contrattoPrevRif = get_post_meta($post->ID, 'contrattoPrevRif', true);
                            $contrattoRinnovo = get_post_meta($post->ID, 'contrattoRinnovo', true);
                            $contrattoSconto = get_post_meta($post->ID, 'contrattoSconto', true);
                            $contrattoTipoSconto = get_post_meta($post->ID, 'contrattoTipoSconto', true);
                            $contrattoAutore = get_post_meta($post->ID, 'contrattoAutore', true);
                            $contrattoTotImponibile = get_post_meta($post->ID, 'contrattoTotImponibile', true);
                            $contrattoIva = get_post_meta($post->ID, 'contrattoIva', true);
                            $contrattoMeseUT = get_post_meta($post->ID, 'contrattoMeseUT', true);
                            $contrattoDescrizioneGenerale = get_post_meta($post->ID, 'contrattoDescrizioneGenerale', true);

                            // INIZIO NUOVA VERSIONE CERCa KLIENTE
                            // DA QUI INIZIA IL CONTROLLO DI CHI È IL CLIENTE
                            // LO SCOPO È OTTENERE IL CORRETTO $contrattoCliente
                            // TEST 1: CONTROLLO SE C'È UN CAMBIO RATA NEL CONTRATTO: CONTRATTO -> RATACAMBIO -> CERCA RATA  -> CAMBIO KLI
                            // TEST 2: SE PRECEDENTE NON C'È ALLORA CONTROLLA IL CAMBIO KLIENTE INTERMO
                            // TEST 3: SE I PRECEDENTI FOSSERO VUOTI, ALLORA CERCA IL KLINTE DAL CONTRATTO
                            // echo "RATA CONTR: $contrattoRataCambioKli<br>";
                            // echo "controllo se c'è una rata cambio kli nel contratto di riferimento<br>";
                            if ($contrattoRataCambioKli && $contrattoRataCambioKli!="" && $contrattoRataCambioKli<=$fatturaNum) {// VERIFICO SE C'È UNA RATA CAMBIO KLI DAL CONTRATTO
                                //SÌ C'È UNA RATA CAMBIO KLI DA CONTRATTO
                                // echo "sì, c'è...<br>";
                                $the_queryRataCambioKli = new WP_Query( array( 'post_type' => 'fatture','meta_query' => array(array('key'=>'fatturaNum','value'=>$contrattoRataCambioKli),array('key'=>'fatturaContrRif','value'=>$fatturaContrRif)) ) );
                                if ( $the_queryRataCambioKli->have_posts() ) {
                                    while ( $the_queryRataCambioKli->have_posts() ) {
                                        $the_queryRataCambioKli->the_post();
                                        $rataCambioKli = get_the_id();
                                        $fatturaCambioKli = get_post_meta($post->ID, 'fatturaCambioKli', true);
                                        $contrattoCliente = $fatturaCambioKli;// TEST 1
                                        // echo "id del cliente cambio permanente: $contrattoCliente($fatturaCambioKli)<br>";
                                        $origineKliAvv = "da cambio permanente";
                                        $origineKli = "p";
                                    }
                                } else {
                                    // echo "questa fattura non esiste ancora<br>";
                                }
                            } else {
                                // echo "no, no c'è...<br>";
                                // echo "verifico se c'è un cambio a livello di questa fattura...<br>";
                                //NO, NON C'È UNA RATA CAMBIO KLI DA CONTRATTO
                                //ALLORA VEDO SE QUESTA RATA ABBIA UN CAMBIO KLI 
                                //SÌ QUESTA RATA AH UN CAMBIO KLI
                                if ($fatturaCambioKli && $fatturaCambioKli!="") {
                                    // echo "sì, c'è...<br>";
                                    $origineKliAvv = "da fattura";
                                    $origineKli = "f";
                                    $contrattoCliente = $fatturaCambioKli;// TEST 1
                                } else {
                                    // echo "no, non c'è quindi prendo quello del contratto...<br>";
                                    $origineKliAvv = "da contratto";
                                    $origineKli = "c";
                                    // NO, QUESTA RATA NON HA NESSUN CAMBIO KLI, QUINDI LA PRENDO DAL CONTRATTO DI RIFERIMENTO
                                }
                            }
                            // echo "id cliente= $contrattoCliente<br>";
                            //FINE NUOVA VERSIONE CERCA CLIENTE

                            
                        }
                    }

                    // Carica i costi RID dell'emittente prima del calcolo dell'importo netto
                    $emittCostoRIDEuro = '';
                    $emittCostoRIDCent = '';
                    $costoRID = 0;
                    $the_queryEmittRID = new WP_Query( array( 'post_type' => 'emittenti','page_id' => $contrattoEmittente ) );
                    if ( $the_queryEmittRID->have_posts() ) {
                        while ( $the_queryEmittRID->have_posts() ) {
                            $the_queryEmittRID->the_post();
                            $emittCostoRIDEuro = get_post_meta($post->ID, 'emittCostoRIDEuro', true);
                            $emittCostoRIDCent = get_post_meta($post->ID, 'emittCostoRIDCent', true);
                            // Calcola il costo RID per JavaScript
                            $costoRIDEuro = floatval($emittCostoRIDEuro) ?: 0;
                            $costoRIDCent = floatval($emittCostoRIDCent) ?: 0;
                            $costoRID = $costoRIDEuro + ($costoRIDCent / 100);
                        }
                        wp_reset_postdata();
                    }
                            
                    $importoNetto = str_replace(",",".",$fatturaImportoNetto);
                    
                    // Aggiungi costo RID se presente
                    if ($presenzaRID == 1 && isset($emittCostoRIDEuro) && isset($emittCostoRIDCent)) {
                        $costoRIDEuro = floatval($emittCostoRIDEuro) ?: 0;
                        $costoRIDCent = floatval($emittCostoRIDCent) ?: 0;
                        $costoRID = $costoRIDEuro + ($costoRIDCent / 100);
                        $importoNetto = floatval($importoNetto) + $costoRID;
                        $importoNetto = number_format($importoNetto, 2, ".", "");
                        echo "importo netto con RID: $importoNetto";
                    }
                    
                    $importoLordo = $importoNetto*$moltiplicatoreIva;
                    $importoLordo = number_format($importoLordo,2,".","");
                    // echo "Importo rata: $importoLordo";
                    // importo netto per fattura gestita senza FiC
                    if ($fatturaImportoCustomEuro && $fatturaImportoCustomEuro !="") {
                        $importoNettoCustom = $fatturaImportoCustomEuro.".".$fatturaImportoCustomCent;
                        $importoNettoCustom = number_format($importoNettoCustom,2,".","");
                        
                        // Aggiungi costo RID anche all'importo custom se presente
                        if ($presenzaRID == 1 && isset($emittCostoRIDEuro) && isset($emittCostoRIDCent)) {
                            $costoRIDEuro = floatval($emittCostoRIDEuro) ?: 0;
                            $costoRIDCent = floatval($emittCostoRIDCent) ?: 0;
                            $costoRID = $costoRIDEuro + ($costoRIDCent / 100);
                            $importoNettoCustom = floatval($importoNettoCustom) + $costoRID;
                            $importoNettoCustom = number_format($importoNettoCustom, 2, ".", "");
                        }
                        
                        // echo "importoNettoCustom: $importoNettoCustom<br>";
                        $importoLordoCustom = $importoNettoCustom*$moltiplicatoreIva;
                        $importoLordoCustom = number_format($importoLordoCustom,2,".","");
                    }
                     // CARICO I DATI DEL CLIENTE IN CASO DOVESSERO ESSERE UTILI
                    $the_queryKliente = new WP_Query( array( 'post_type' => 'klienti','page_id' => $contrattoCliente ) );
                    if ( $the_queryKliente->have_posts() ) {
                        while ( $the_queryKliente->have_posts() ) {
                            $the_queryKliente->the_post();
                            $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                            $kliCodiceDestinatario = get_post_meta($post->ID, 'kliCodiceDestinatario', true);
                            if ($kliCodiceDestinatario =="nocoded" || $kliCodiceDestinatario=="NOCODED") {
                                $kliCodiceDestinatario = null;
                            }
                            $kliPEC = get_post_meta($post->ID, 'kliPEC', true);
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
                                $nomeXFatt = $kliNome." ".$kliCognome;
                                $indirizzoXFatt = $kliPrivIndirizzo;
                                $cittaXFatt = $kliPrivCitta;
                                $provXFatt = $kliPrivProv;
                                $capXFatt = $kliPrivCap;
                                $kliAziendaPiva = get_post_meta($post->ID, 'kliAziendaPiva', true);
                            } else {
                                //dati azienda
                                $kliAziendaNome = get_post_meta($post->ID, 'kliAziendaNome', true);
                                $kliAziendaPiva = get_post_meta($post->ID, 'kliAziendaPiva', true);
                                $kliAziendaIndirizzo = get_post_meta($post->ID, 'kliAziendaIndirizzo', true);
                                $kliAziendaCitta = get_post_meta($post->ID, 'kliAziendaCitta', true);
                                $kliAziendaProv = get_post_meta($post->ID, 'kliAziendaProv', true);
                                $kliAziendaCap = get_post_meta($post->ID, 'kliAziendaCap', true);
                                $kliAziendaEmail = get_post_meta($post->ID, 'kliAziendaEmail', true);
                                $nomeXFatt = $kliAziendaNome;
                                $indirizzoXFatt = $kliAziendaIndirizzo;
                                $cittaXFatt = $kliAziendaCitta;
                                $provXFatt = $kliAziendaProv;
                                $capXFatt = $kliAziendaCap;
                            }
                        }
                    }
                    // CARICO I DATI DELL'EMITTENTE PER OTTENERE TOKEN E ID DI FiC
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
                            $emittFicEmail = get_post_meta($post->ID, 'emittFicEmail', true);
                            $emittFidToken = get_post_meta($post->ID, 'emittFidToken', true);
                            $emittFidID = get_post_meta($post->ID, 'emittFidID', true);
                            // echo "$emittFidToken<br>$emittFicEmail<br>$emittFidID";
                        // echo "--------------------------------------------------------- $emittFicEmail";
                        }
                    }
                    // CARICA NOME PRODOTTO
                    
                    $the_queryPROD = new WP_Query( array( 'post_type' => 'prodotti','page_id' => $contrattoElencoIdProdotti[0] ) );
                    if ( $the_queryPROD->have_posts() ) {
                        while ( $the_queryPROD->have_posts() ) {
                            $the_queryPROD->the_post();
                            $titProd = get_the_title();
                        }
                    }
                    $titoloPag = "(#$fattId)Fattura N. $fatturaNum del Contratto $contrattoNumero/$contrattoAnno di $emittNome";
                if ($fatturaIDFic && $fatturaIDFic !="") {
                    $autorizzazione = "Authorization: Bearer $emittFidToken";
                    // VERIFICA CORRETTEZZA FATTURA XML SU FiC
                    $curl = curl_init();
                    $urlVerifica = "https://api-v2.fattureincloud.it/c/$emittFidID/issued_documents/$fatturaIDFic/e_invoice/xml_verify";
                    curl_setopt_array($curl, array(
                        CURLOPT_URL => $urlVerifica,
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
                    // echo $response;

                    echo "<div class='d-none'>$response</div>";
                    $data = json_decode($response, true);
                    $elencoData = $data['data'];
                    $verificaFattEsito = $elencoData['success'];
                    // echo "----------------------------------------------Esito verifica: $verificaFattEsito";
                }

                ?>
                <div class="mb-3 d-flex justify-content-start align-items-center my-4">
                    <a href='<?php echo home_url(); ?>/contratto/?contr=<?php echo $contrattoId;?>' class='btn-tondo-b me-3 flex-shrink-0'><i class="ph ph-caret-left"></i></a>
                    <h1 class="mb-0"><strong><?php echo $titoloPag;?></strong></h1>
                </div>
                <div class="row mb-3 justify-content-start align-items-start">
                    <div class="col-12 mb-4">
                        <h3 class="font-700 text-uppercase">Dati del contratto</h3>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th scope="col">Azienda</th>
                                        <th scope="col">Cliente</th>
                                        <th scope="col">Data inizio</th>
                                        <th scope="col">Imponibile</th>
                                        <th scope="col">IVA</th>
                                        <th scope="col">Sconto</th>
                                        <th scope="col">Stato</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><?php echo $emittNome;?></td>
                                        <td>
                                            <p class='font-12 testo-grigio mb-0'><em><?php echo $origineKliAvv;?></em></p>
                                            <div class="d-flex justify-content-start align-items-center">
                                            <!--- MODIFICARE -->
                                            <?php 
                                            if ($kliTipo == "privato") {
                                                echo "<span id='nomeDelCliente'>$kliNome $kliCognome</span>";
                                            } else {
                                                echo "<span id='nomeDelCliente'>$kliAziendaNome</span>";
                                            }
                                            switch ($origineKli) {
                                                case "c":
                                                    // echo "avviso: c";
                                                    echo "<button id='btnCambioKli' type='button' class='bottoncino-verde ms-3' data-bs-toggle='modal' data-bs-target='#cercaKliente'><i class='ph-fill ph-pencil'></i></button><br>";
                                                    echo "<br><p id='avvisoSalvaCambioKli' class='testo-rosso ms-3 d-none font-14 mb-0'><em><strong><a href='#gestConsolle'>Fai click su Salva <i class='ph-fill ph-arrow-bend-right-down'></i></a></strong></em></p>";
                                                    break;
                                                    case "p":
                                                        // echo "avviso: p";
                                                        break;
                                                    case "f":
                                                        echo "<button type='button' class='bottoncino-rosso mx-3' data-bs-toggle='modal' data-bs-target='#resetKliente'name='Ripristina cliente del contratto'><i class='ph ph-x'></i></button><br>";
                                                        echo "<button type='button' class='bottoncino-brand me-3' data-bs-toggle='modal' data-bs-target='#permKliente' name='Imposta anche per le fatture successive'><i class='ph-fill ph-push-pin'></i></button><br>";
                                                    // echo "avviso: f";
                                                    break;
                                                default:
                                                    echo "avviso: mah!";
                                            }
                                            ?>  
                                                <!-- <button type="button" class="btn-alink testo-verde font-20 mb-1" data-bs-container="body" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="Il cambio di cliente avrà effetto SOLO su questa fattura, le altre utilizzeranno quello ereditato dal contratto."><i class="ph-fill ph-info"></i></button>
                                                <button id="btnPerm" type="button" class="btn btn-verde" data-bs-toggle="modal" data-bs-target="#cambiaKliPerm">Rendi permanente</button>
                                                <em><span id="avvisoCambioKli" class="text-danger font-700"></span></em> -->
                                            </div>
                                        </td>
                                        <td><?php echo $contrattoDataInizio;?></td>
                                        <td><?php echo $contrattoTotImponibile;?> €</td>
                                        <td><?php echo $contrattoIva;?> €</td>
                                        <?php if ($contrattoTipoSconto == "perc") {
                                            $cts = "%";
                                        } else {
                                            $cts = "€";
                                        } ?>
                                        <td><?php echo $contrattoSconto." ".$cts;?></td>
                                        <td>
                                        <?php 
                                        $elencoStatiArray = ['Bozza','Emesso','Firmato','Iniziato','In essere','In scadenza','Disdetto','Variato','Rinnovato'];
                                        $elencoStatiArrayTot = count($elencoStatiArray);
                                        for ($stato = 0;$stato<$elencoStatiArrayTot;$stato++) {
                                            if ($elencoStatiArray[$stato]== $contrattoStato) {
                                                echo "$elencoStatiArray[$stato]";
                                            }
                                        }
                                        ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <form class="col-12 text-black" method='POST' action='<?php echo home_url(); ?>/aggiorna-fattura'>
                        <?php wp_nonce_field('aggiorna_fattura_action', 'aggiorna_fattura_nonce'); ?>
                        <div class="row">
                            <div class="col-12 mb-4">
                                <h3 class="font-700 text-uppercase">Dati della fattura</h3>
                                <input class="d-none" type="text" id="fatturaCambioKli" name="fatturaCambioKli" value="<?php echo $fatturaCambioKli;?>" style="width:64px">
                                <div class="d-none">
                                    <label>ID interno <input type="text" id="fattId" name="fattId" value="<?php echo $fattId;?>" class="form-control w-40"></label>
                                    <label>ID contratto di riferimento <input type="text" id="fatturaContrRif" name="fatturaContrRif" value="<?php echo $fatturaContrRif;?>" class="form-control w-40"></label>
                                    <label>Numero fattura <input type="text" id="fatturaNum" name="fatturaNum" value="<?php echo $fatturaNum;?>" class="form-control w-40"></label>
                                </div>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th scope="col">N. rata</th>
                                                <th scope="col">N. fattura</th>
                                                <th scope="col">Importo netto</th>
                                                <th scope="col">Data creazione</th>
                                                <th scope="col">Nota inserimento SEPA</th>
                                                <th scope="col">Nota storno SEPA</th>
                                                <th scope="col">Nota generale</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><?php echo $fatturaNum;?></td>
                                                <td><?php echo $fatturaNumberFic." (".$fatturaDataEmissFic.")";?></td>
                                                <?php if ($fatturaImportoCustomEuro && $fatturaImportoCustomEuro !="" || $fatturaImportoCustomEuro==0) { ?>
                                                    <td><?php echo $fatturaImportoCustomEuro.",".$fatturaImportoCustomCent;?> €</td>
                                                <?php } else { ?>
                                                    <td><?php echo $importoNetto;?> €</td>
                                                <?php } ?>
                                                <td><input type="text" id="fatturaDataEffettiva" name="fatturaDataEffettiva" value="<?php echo $fatturaDataEffettiva;?>" class="form-control" style="max-width:200px" readonly></td>
                                                <td><textarea name="fatturaNotaInserimento" id="fatturaNotaInserimento" class="form-control"><?php echo $fatturaNotaInserimento;?></textarea></td>
                                                <td><textarea name="fatturaNotaStorno" id="fatturaNotaStorno" class="form-control"><?php echo $fatturaNotaStorno;?></textarea></td>
                                                <td><textarea name="fatturaNotaGenerale" id="fatturaNotaGenerale" class="form-control"><?php echo $fatturaNotaGenerale;?></textarea></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <div class="col-12 mb-3 border-bottom">
                                <h3 class="font-700 text-uppercase">Gestione fattura</h3>
                                <?php if ($fatturaIDFic && $fatturaIDFic!="") { ?>
                                    <div class="d-flex justify-content-start align-items-center mb-3">
                                        <p class="w-25"><strong>Gestione fattura:</strong></p>
                                        <input type="text" class="w-75 form-control" name="fatturaGestione" class="regular-text" value="Fatture in Cloud">
                                    </div>
                                    <?php } else { ?>
                                        <div class="d-flex justify-content-start align-items-center mb-3">
                                            <p class="w-25"><strong>Gestione fattura:</strong></p>
                                            <?php $fatturaGestioneArray = array("Fatture in Cloud", "Interna");
                                        echo "<select id='fatturaGestione' name='fatturaGestione' class='form-select' style='width:fit-content'>";
                                        echo "<option>Scegli...</option>";
                                        foreach ($fatturaGestioneArray as $fattGest) {
                                            if ($fattGest == $fatturaGestione) {
                                                echo "<option value='$fattGest' selected>$fattGest</option>";
                                            } else {
                                                echo "<option value='$fattGest'>$fattGest</option>";
                                            }
                                        }
                                        echo "</select>";
                                        ?>
                                    </div>
                                <?php } ?>
                                <div class="d-flex justify-content-start align-items-center mb-3">
                                    <p class="w-25"><strong>Aliquota IVA:</strong></p>
                                    <select name="fatturaIva" id="fatturaIva" class="form-select" style="width:auto" onchange="mostraBottoneSalvaIva()">
                                        <option value="">Scegli aliquota IVA</option>
                                        <?php
                                        // Solo 22% e 0% disponibili
                                        $iva_options = array(22, 0);
                                        foreach ($iva_options as $ivaPerc) {
                                            $isSelected = false;
                                            // Confronta solo se $fatturaIva ha un valore (lo zero è un valore valido)
                                            if ($fatturaIva !== null && $fatturaIva !== '' && $ivaPerc == $fatturaIva) {
                                                $isSelected = true;
                                            }
                                            if ($isSelected) { ?>
                                                <option value="<?php echo $ivaPerc; ?>" selected><?php echo $ivaPerc."%"; ?></option>
                                            <?php } else { ?>
                                                <option value="<?php echo $ivaPerc; ?>"><?php echo $ivaPerc."%"; ?></option>
                                            <?php }
                                        }
                                        ?>
                                    </select>
                                    <button type="button" id="btnSalvaIva" class="bottoncino-verde ms-2" style="display:none;" data-bs-toggle="modal" data-bs-target="#modaleModificaIva"><i class="ph ph-check"></i></button>
                                </div>
                                <?php if ($fatturaGestione=="Interna") { ?>
                                    <div class="d-flex justify-content-start align-items-center mb-3">
                                        <p class="w-25"><strong>Stato fattura: </strong><em class="d-none"><?php echo $fatturaStato;?></em></p>
                                        <select name="fatturaStatoNew" id="fatturaStatoNew" class="form-select" style="width:auto">
                                            <option value="">Scegli...</option>
                                            <?php foreach ($fattureStatiArray as $fattStato) { 
                                                if ($fattStato == $fatturaStato) {
                                                    echo "<option value='$fattStato' selected>$fattStato</option>";
                                                } else {
                                                    echo "<option value='$fattStato'>$fattStato</option>";
                                                }
                                            } ?>
                                        </select>
                                    </div>
                                <?php } ?>
                                </div>
                            </div>
                            <div class="col-12 mb-3 mb-3">
                                <h3 class="font-700 text-uppercase">Gestione importo</h3>
                                <div class="d-flex justify-content-start align-items-center mb-3">
                                    <p class="w-25"><strong>Modifica importo della fattura:</strong><br>Imposta zero Euro per annullare la fattura</p>
                                    <input type="number" name="fatturaImportoCustomEuro" id="fatturaImportoCustomEuro" class="form-control text-end" style="width:120px" value="<?php echo $fatturaImportoCustomEuro;?>" placeholder="euro">
                                    <p class="mb-0 mx-2">,</p>
                                    <input type="number" name="fatturaImportoCustomCent" class="form-control text-end" style="width:80px" value="<?php echo $fatturaImportoCustomCent;?>" placeholder="cent">
                                    <p class="mb-0 mx-2">€</p>
                                    <p class="mb-0 mx-2">IVA esclusa</p>
                                </div>
                                <div class="d-flex justify-content-start align-items-center mb-3">
                                    <p class="w-25 d-flex justify-content-start align-items-center"><strong>NOTA obbligatoria</strong><button type="button" class="btn-alink testo-verde font-20 mb-1" data-bs-container="body" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="Se modifichi l'importo o lo imposti a zero, questa nota è obbligatoria, altrimenti la funzione salva andrà in errore."><i class="ph-fill ph-info"></i></button></p>
                                    <textarea class="form-control" name="fatturaNotaImportoCustom" id="fatturaNotaImportoCustom"><?php echo $fatturaNotaImportoCustom;?></textarea>
                                </div>
                            </div>
                            
                            <!-- <div class="col-12 mb-3">
                                </div> -->
                                <?php 
                            if ($emittFicEmail && $emittFicEmail !="" && $emittFidToken && $emittFidToken !="" && $emittFidID && $emittFidID !="") {
                                if (!$fatturaGestione || $fatturaGestione=="Fatture in Cloud") { 
                                    // Mostra i box se Fatture in Cloud è selezionato e IVA ha un valore (può essere 0, ma non vuoto)
                                    $showFICBoxes = ($fatturaGestione == "Fatture in Cloud" && $fatturaIva !== null && $fatturaIva !== false && $fatturaIva !== "");
                                    $ficBoxClass = $showFICBoxes ? "col-12 mb-3" : "col-12 mb-3 d-none";
                                ?>
                            <div id="boxFIC" class="<?php echo $ficBoxClass; ?>">
                                <h3 class="font-700 text-uppercase">Dati da Fatture in Cloud</h3>
                                <?php
                                if ($fatturaStatoFic =="") { ?>
                                    <div class="mb-3 p-3 bg-white" style="border-left:4px solid #ff9b00;">
                                        <!-- Se lo stato è compatibile con la saldatura parziale, mostrare qui sotto, altrimenti nascondere -->
                                        <p class="mb-2"><strong>STORICO SALDO PARZIALE</strong></p>
                                         <?php if ($fatturaSaldoParzEuroArray[0] != "") {
                                            $totaleAvuto = 0;
                                            $totaleAvere = 0;
                                         for($i=0;$i<$fatturaSaldoParzEuroArrayTot;$i++) { 
                                            $fatturaSaldoParzDataIta = explode("-", $fatturaSaldoParzDateArray[$i]);
                                            $fatturaSaldoParzDataIta = $fatturaSaldoParzDataIta[2]."/".$fatturaSaldoParzDataIta[1]."/".$fatturaSaldoParzDataIta[0];
                                            $totSaldo=$fatturaSaldoParzEuroArray[$i].".".$fatturaSaldoParzCentArray[$i];
                                            $totaleAvuto += $totSaldo;
                                            ?>
                                            <p class="border-bottom pb-2 d-flex justify-content-start align-items-center">n. <?php echo $i+1;?> del <?php echo $fatturaSaldoParzDataIta;?>: <strong class="ms-2"><?php echo $fatturaSaldoParzEuroArray[$i];?>,<?php echo $fatturaSaldoParzCentArray[$i];?>€</strong> <a href="<?php echo home_url(); ?>/elimina-saldo-parziale?fattId=<?php echo $fattId;?>&saldoParzID=<?php echo $i;?>" class="btn-tondo-r ms-3"><i class="ph ph-trash"></i></a></p>
                                        <?php } 
                                        $totaleAvere = $importoNetto - $totaleAvuto;
                                        ?>
                                        <p>Totale avuto: <span class="font-700 testo-verde"><?php echo $totaleAvuto;?>€</span> / Totale avere: <span class="font-700 testo-rosso"><?php echo $totaleAvere;?>€</span></p>
                                        <?php } else { ?>
                                            <p><em>Nessun saldo parziale</em></p>
                                         <?php } ?>
                                        <p><i class="ph-fill ph-plus-circle"></i> Nuovo saldo parziale:</p>
                                        <div class="d-flex justify-content-start align-items-center">
                                            <input type="number" name="saldoParzialeEuro" class="form-control text-end" style="width:120px" value="" placeholder="euro">
                                            <p class="mb-0 mx-2">,</p>
                                            <input type="number" name="saldoParzialeCent" class="form-control text-end" style="width:80px" value="" placeholder="cent">
                                            <p class="mb-0 mx-2 text-nowrap">€, in data:</p>
                                            <input type="date" name="saldoParzialeDate" class="form-control" value="" style="max-width: fit-content;">
                                            <button id="btnSalvaSaldoParziale" type="button" class="bottoncino-verde ms-3" onclick="$('#salvaSaldoParziale').show();$(this).hide();"><i class="ph ph-plus"></i></button>
                                            <div id="salvaSaldoParziale" style="display:none;">
                                                <p class="font-12"><em>Sei sicuro di voler salvare questo saldo parziale?</em></p>
                                                <button type="button" class="btn btn-rosso ms-3" onclick="$('#salvaSaldoParziale').hide();$('#btnSalvaSaldoParziale').show();">Annulla</button>
                                                <button type="submit" class="btn btn-verde ms-3">Sì, procedi</button>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                                <div class="bg-white mb-4 p-3 ">
                                    <h4 class="d-flex mb-3">Descrizione fattura<button type="button" class="bottoncino-arancione ms-3" data-bs-toggle="modal" data-bs-target="#descrFattura"><i class="ph-fill ph-pencil"></i></button><button type="button" class="bottoncino-brand ms-3" data-bs-toggle="modal" data-bs-target="#descrFattura" data-contratto-descrizione="<?php echo htmlspecialchars($contrattoDescrizioneGenerale, ENT_QUOTES, 'UTF-8'); ?>" onclick="inserisciContrattoDescrizione(this)"><i class="ph ph-pencil-ruler"></i></button></h4>
                                    <div class="p-3 rounded-3 bg-light border border-2 border-danger mb-3"><?php echo $descrFattura;?></div>
                                    <p class="text-rosso"><em>ATTENZIONE! I seguenti caratteri causano errori di verifica e impediscono l'invio della fattura allo SDI:</em></p>
                                    <img src="/wp-content/uploads/caratteri-non-permessi-in-fatt-sdi.png" alt="Caratteri non permessi dallo SDI" class="mb-3 img-fluid">
                                </div>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Stato</th>
                                                <!-- <th scope="col">ID fattura</th> -->
                                                <th scope="col">Stato fattura</th>
                                                <th scope="col">Invio allo SDI</th>
                                                <th scope="col">Date invii proforma</th>
                                                <th scope="col">Nota di credito</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <p style='color:<?php echo $sttCol;?>;background-color:<?php echo $sttColBg;?>' class="text-center px-3 py-1 rounded mb-0"><?php echo $fatturaStato;?></p>
                                                    <?php
                                                        // if ($fatturaStatoFic == "paid") {
                                                        //     echo "<span class='testo-verde font-700'>SALDATA</span>";
                                                        // } else {
                                                        //     echo "<span class='testo-rosso font-700'>NON SALDATA</span>";
                                                        // }
                                                    ?>
                                                </td>
                                                <!-- <td><input type="text" id="fatturaIDFic" name="fatturaIDFic" value="<?php //echo $fatturaIDFic;?>" class="form-control" style="max-width:200px" readonly></td> -->
                                                <?php if ($fatturaIDFic!="") { ?>
                                                    <td>
                                                        <div style="display:flex;justify-content:start;align-items:center;">
                                                            Fattura creata il
                                                            <input type="text" id="fatturaDataFic" name="fatturaDataFic" value="<?php echo $fatturaDataFic;?>" class="form-control bg-transparent border-0" style="max-width:200px" readonly>
                                                            <input type="text" id="fatturaIDFic" name="fatturaIDFic" value="<?php echo $fatturaIDFic;?>" class="d-none" style="max-width:200px" readonly>
                                                        </div>
                                                    </td>
                                                <?php }  else { ?>
                                                    <td style="display:flex;justify-content:start;align-items:center;">
                                                        Fattura da creare
                                                        <input type="text" id="fatturaDataFic" name="fatturaDataFic" value="<?php echo $fatturaDataFic;?>" class="form-control bg-transparent border-0" style="max-width:200px" readonly>
                                                        <input type="text" id="fatturaIDFic" name="fatturaIDFic" value="<?php echo $fatturaIDFic;?>" class="d-none" style="max-width:200px" readonly>
                                                    </td>
                                                <?php } ?>
                                                <?php if ($fatturaEsitoDataFic!="") { ?>
                                                    <td>Fattura inviata il <?php echo $fatturaEsitoDataFic;?></td>
                                                <?php }  else { ?>
                                                    <td>Fattura non inviata allo SDI</td>
                                                <?php } ?>
                                                <td>
                                                    <?php 
                                                    if ($fatturaProforma!="") {
                                                        foreach ($fatturaProformaArray as $proforma) {
                                                            echo "$proforma<br>";
                                                        }
                                                    } else {
                                                        echo "<em>Nessun invio proforma</em>";
                                                    }
                                                    ?>
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-start align-items-center">
                                                        <?php
                                                        if ($notacreditoIDFic!="") {
                                                            if ($notacreditoEsitoFic !="") {
                                                                echo "Inviata allo SDI il: $notacreditoEsitoDataFic<input type='text' id='notacreditoIDFic' name='notacreditoIDFic' value='$notacreditoIDFic' class='form-control bg-transparent border-0' style='max-width:200px' readonly>";
                                                            } else {
                                                                echo "Nota di credito creata ma non inviata allo SDI <input type='text' id='notacreditoIDFic' name='notacreditoIDFic' value='$notacreditoIDFic' class='d-none' style='max-width:200px' readonly>";
                                                            }
                                                        } else {
                                                            echo "Non presente <input type='text' id='notacreditoIDFic' name='notacreditoIDFic' value='$notacreditoIDFic' class='form-control mb-2 d-none' style='max-width:200px' readonly>";
                                                        }
                                                        ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <?php 
                                $ficButtonsClass = isset($showFICBoxes) && $showFICBoxes ? "col-12 mb-5" : "col-12 mb-5 d-none";
                            ?>
                            <div id="boxFICButtons" class="<?php echo $ficButtonsClass; ?>">
                                <div class="d-flex justify-content-center align-items-center">
                                    <?php if ($fatturaIDFic && $fatturaIDFic!="") { ?>
                                        <!-- <div class="d-flex justify-content-start align-items-center mb-3"><strong class="me-3">ID in Fatture in Cloud</strong> <input type="text" id="fatturaIDFic" name="fatturaIDFic" value="<?php //echo $fatturaIDFic;?>" class="form-control ms-3" style="max-width:200px" readonly></div> -->
                                        <!-- <div class="d-flex justify-content-start align-items-center mb-3"><strong class="me-3">Data in Fatture in Cloud</strong> <input type="text" id="fatturaDataFic" name="fatturaDataFic" value="<?php //echo $fatturaDataFic;?>" class="form-control ms-3" style="max-width:200px" readonly></div> -->
                                        <?php if ($fatturaEsitoDataFic && $fatturaEsitoDataFic !="") { ?>
                                            <!-- <div class="alert alert-success" role="alert" style="width:fit-content;">Questa fattura è stata inviata allo SDI in data: <strong><?php //echo $fatturaEsitoDataFic;?></strong></div> -->
                                            <!-- <div class="alert alert-success" role="alert" style="width:fit-content;">È stata inviata come proforma in data:<ul> -->
                                                <?php
                                                // foreach ($fatturaProformaArray as $proforma) {
                                                //     echo "<li>$proforma</li>";
                                                // }
                                                ?>
                                                <!-- </ul> -->
                                            <!-- </div> -->
                                            <!-- <p> -->
                                            <button type="button" class="btn btn-brand me-3" data-bs-toggle="modal" data-bs-target="#FicModalProforma">Invia fattura proforma</button>
                                            <?php if ($fatturaEsitoFic == "CARICATO") { 
                                                if ($fatturaStatoFic !="paid") { ?>
                                                    <button type="button" class="btn btn-brand me-3" data-bs-toggle="modal" data-bs-target="#FicSaldata">Rendi saldata</button>
                                                    <?php } ?>
                                                    <?php if ($notacreditoIDFic!="") { 
                                                        if ($notacreditoEsitoFic !="") {
                                                            // $quandoNCSDI = "inviata allo SDI il: $notacreditoEsitoDataFic";
                                                        } else { ?>
                                                            <button type="button" class="btn btn-arancione ms-auto" data-bs-toggle="modal" data-bs-target="#FicModalNotacreditoSDI">Invia nota di credito allo SDI</button>
                                                        <?php } ?>
                                                    <?php } else { ?>
                                                        <button type="button" class="btn btn-arancione ms-auto" data-bs-toggle="modal" data-bs-target="#FicModalNotacredito">Crea nota di credito</button>
                                                    <?php } ?>
                                                <?php } ?>
                                            </p>
                                        <?php } else { ?>
                                            <!-- <p> -->
                                                <button type="button" class="btn btn-rosso me-4" data-bs-toggle="modal" data-bs-target="#FicModalElimina">Elimina fattura da FiC</button>
                                                <?php if ($verificaFattEsito && $verificaFattEsito == TRUE) { ?>
                                                    <button type="button" class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#FicModalInvio">Invia fattura allo SDI</button>
                                                <?php } else { ?>
                                                    <div class="alert alert-danger" role="alert" style="width:fit-content;"><strong>ATTENZIONE:</strong> la verifica della fattura NON è andata a buon fine.</div>
                                                <?php } ?>
                                            <!-- </p> -->
                                        <?php } ?>
                                    <?php } else { ?>
                                        <!-- <div class="alert alert-warning" role="alert" style="width:fit-content;"><em>Questa fattura NON risulta ancora registrata sulla piattaforma Fatture in Cloud.</em></div> -->
                                        <p><button type="button" class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#FicModal">Genera fattura</button></p>
                                    <?php } ?>
                                </div>
                            </div>

                            <?php } else { ?>
                                    <p class="mb-3">Per gesitre questa fattura sulla piattaforma Fatture in Cloud, seleziona la relativa opzione nella sezione <strong>GESTIONE FATTURA</strong>.</p>
                                <?php } 
                                
                                } else {
                                    echo "<p>Attenzione: non risultano inserite le credenziali di accesso a Fatture in Cloud per questa azienda.</p>";
                                }
                                ?>
                            <div id="gestConsolle" class="col-12 border-bottom mb-4"></div>
                                <div class="col-12 d-flex justify-content-evenly align-items-center">
                                    <a href="<?php echo home_url();?>/contratto?contr=<?php echo $fatturaContrRif;?>" class="btn btn-brand">Torna al contratto</a><button type="submit" class="btn btn-verde">Salva</button>
                                </div>
                            </div>
                        </form>
                    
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

<?php 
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
// $contrattoModPagamentoNome = $elencoData[0]['name'];
// $contrattoModPagamento = $elencoData[0]['id'];
// echo "Metodo di pagamento rilevato: $contrattoModPagamentoNome";
// echo var_dump ($elencoData);
// echo "<br>";
// echo "token: $emittFidToken<br>";
// FINE CHIAMATA FIC PER METODI DI PAGAMENTO
?>
<div class="modal fade" id="FicModal" tabindex="-1" aria-labelledby="FicModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="FicModalLabel">Registra su fatture in cloud</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

                <div class="test-fattura col-12 py-3">
                    <form action="<?php echo home_url(); ?>/salva-fattura-su-fatture-in-cloud" method="POST" class="row">
                        <div class="col-12 mb-3 d-none">
                            Titolo fatt: <input name="fattTitolo" value="<?php echo $fattTitolo;?>" placeholder="Titolo fattura" class="form-control"><br>
                            ID fattura: <input name="fattIdPost" value="<?php echo $fattIdPost;?>" placeholder="ID FATTURA" class="form-control"><br>
                            Nome azienda: <input name="nome" value="<?php echo $nomeXFatt;?>" placeholder="Nome Azienda" class="form-control"><br>
                            P.IVA: <input name="p_iva" value="<?php echo $kliAziendaPiva;?>" placeholder="P IVA" class="form-control"><br>
                            CF: <input name="cf" value="<?php echo $kliCf;?>" placeholder="CF" class="form-control"><br>
                            Indirizzo: <input name="indirizzo" value="<?php echo $indirizzoXFatt;?>" placeholder="Indirizzo" class="form-control"><br>
                            CAP: <input name="cap" value="<?php echo $capXFatt;?>" placeholder="CAP" class="form-control"><br>
                            Città: <input name="comune" value="<?php echo $cittaXFatt;?>" placeholder="Comune" class="form-control"><br>
                            Prov: <input name="provincia" value="<?php echo $provXFatt;?>" placeholder="Provincia" class="form-control"><br>
                            Nazione: <input name="nazione" value="Italia" placeholder="Nazione" class="form-control"><br>
                            Data en: <input name="data_fattura" value="<?php echo $fatturaDataEffettivaEng;?>" placeholder="data" class="form-control"><br>
                            Titolo: <input name="oggetto" value="Fattura N. <?php echo $fatturaNum." del Contratto ".$contrattoNumero."/".$contrattoAnno;?>" placeholder="Titolo fattura" class="form-control"><br>
                            Titolo visibile: <input name="oggetto_visibile" value="Fattura N. <?php echo $fatturaNum." del Contratto ".$contrattoNumero."/".$contrattoAnno;?>" placeholder="Titolo fattura" class="form-control"><br>
                            Nome item: <input name="nome_item" value="Rata N. <?php echo $fatturaNum;?>" placeholder="Rata n 1" class="form-control"><br>
                            Descriz. item: <input name="descrizione_item" value="<?php echo $descrFattura;?>" placeholder="Rata 1" class="form-control"><br>
                            Aliquota IVA: <input name="fatturaIvaXFic" id="fatturaIvaXFic" value="<?php echo $fatturaIva;?>" placeholder="Aliquota IVA" class="form-control"><br>
                            <?php if ($fatturaImportoCustomEuro && $fatturaImportoCustomEuro !="" || $fatturaImportoCustomEuro==0) { ?>
                                Prezzo netto: <input name="prezzo_netto" id="prezzo_netto" value="<?php echo $importoNettoCustom;?>" placeholder="Prezzo netto" class="form-control"><br>
                            <?php } else { ?>
                                Prezzo netto: <input name="prezzo_netto" id="prezzo_netto" value="<?php echo $importoNetto;?>" placeholder="Prezzo netto" class="form-control"><br>
                            <?php } ?>
                            <?php if ($fatturaImportoCustomEuro && $fatturaImportoCustomEuro !="" || $fatturaImportoCustomEuro==0) { ?>
                                Prezzo lordo: <input name="prezzo_lordo" id="prezzo_lordo" value="<?php echo $importoLordoCustom;?>" placeholder="Prezzo lordo" class="form-control"><br>
                            <?php } else { ?>
                                Prezzo lordo: <input name="prezzo_lordo" id="prezzo_lordo" value="<?php echo $importoLordo;?>" placeholder="Prezzo lordo" class="form-control"><br>
                            <?php } ?>
                            Cod. destinatario: <input name="codice_destinatario" value="<?php echo $kliCodiceDestinatario;?>" placeholder="Codice destinatario" class="form-control"><br>
                            PEC: <input name="pec" value="<?php echo $kliPEC;?>" placeholder="PEC cliente" class="form-control"><br>
                            Contratto rif: <input name="contr_rif" value="<?php echo $fatturaContrRif;?>" placeholder="Contratto di riferimento" class="form-control"><br>
                            Emittente ID: <input name="contrattoEmittente" value="<?php echo $contrattoEmittente;?>" type="text" class="form-control"><br>
                        </div>
                        <p class="text-black mb-2">Vuoi inserire una nota interna (non visibile all'utente)?</p>
                        <input type="text" name="notaInterna" id="notaInterna" class="form-control mb-4" value="" placeholder="Inserisci una nota interna (non visibile all'utente)"> 
                        <p class="text-black mb-4">L'attuale metodo di pagmento per questa fattura è:<br><strong><?php echo $contrattoModPagamentoNome;?></strong> (ereditato dal contratto)<br>
                        <strong>Se vuoi modificarlo solo per questa fattura</strong>, selezionane uno dal menu qui sotto:</p>
                        <?php
                        $codMPBonifico = stristr($contrattoModPagamentoNome,"onific");
                        if ($codMPBonifico!=FALSE) {
                            $MPcode = "MP05";
                        }
                        // echo "------------------------------------------------------Bonifico: $codMPBonifico - $MPcode<br>";
                        $codMPRid = stristr($contrattoModPagamentoNome,"RID");
                        if ($codMPRid!=FALSE) {
                            $MPcode = "MP09";
                        }
                        // echo "SEPA: $codMPRid<br>";
                        $codMPCarta = stristr($contrattoModPagamentoNome,"carta");
                        if ($codMPCarta!=FALSE) {
                            $MPcode = "MP08";
                        }
                        // echo "Carta: $codMPCarta<br>";
                        $codMPContanti = stristr($contrattoModPagamentoNome,"ontanti");
                        if ($codMPContanti!=FALSE) {
                            $MPcode = "MP01";
                        }
                        // echo "Contanti: $codMPContanti<br>";
                        echo "<select class='form-select mb-4' id='CambiaModPagamento' name='CambiaModPagamento' style='max-width:fit-content'>";
                        echo "<option value=''>Cambia metodo di pagamento...</option>";
                            foreach ($elencoData as $dato) {
                                $tempId = $dato['id'];
                                $tempName = $dato['name'];
                                // Se presenzaRID=1, escludi le opzioni che contengono "RID" (case insensitive)
                                if ($presenzaRID == 1 && stripos($tempName, "RID") !== false) {
                                    continue;
                                }
                                echo "<option value='$tempId'>$tempName</option>";
                            }
                        echo "</select>";
                        ?>
                        <div class="col-12 col-md-3 mb-3"><input name="mp_code" id="mp_code" value="<?php echo $MPcode;?>" placeholder="MP code" class="form-control"></div>
                        <div class="col-12 col-md-3 mb-3"><input name="mod_pagamentoID" id="mod_pagamentoID" value="<?php echo $contrattoModPagamento;?>" placeholder="ID mod. pagamento" class="form-control"></div>
                        <div class="col-12 d-flex justify-content-center align-items-center mb-3"><button type="submit" class="btn btn-verde">Registra fattura su FiC</button></div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="FicModalInvio" tabindex="-1" aria-labelledby="FicModalInvioLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="FicModalInvioLabel">Invia allo SDI</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?php echo home_url(); ?>/invia-fattura-sdi" method="POST">
                    <input name="contrattoOrig" value="<?php echo $fatturaContrRif;?>" type="text">
                    <input name="emittenteID" value="<?php echo $contrattoEmittente;?>" type="text">
                    <input name="IDfattura" value="<?php echo $fatturaIDFic;?>" type="text">
                    <input name="fatturaID" value="<?php echo $fattId;?>" type="text">
                    <input name="fatturaTitolo" value="<?php echo $fattTitolo;?>" type="text">
                    <button type="submit" class="btn btn-verde">Invia allo SDI</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cambiaKliPerm" tabindex="-1" aria-labelledby="cambiaKliPermLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="cambiaKliPermLabel">Cambio cliente permanente</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo home_url(); ?>/cambio-cliente-permanente" method="POST">
                <div class="modal-body">
                    <p>Cambia cliente per il resto delle fatture di questo contratto.</p>
                    <input name="contrattoOrig" value="<?php echo $fatturaContrRif;?>" type="text">
                    <input name="contrattoRataCambioKli" value="<?php echo $fatturaNum;?>" type="text">
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde">Cambia</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="FicModalNotacreditoSDI" tabindex="-1" aria-labelledby="FicModalNotacreditoSDILabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="FicModalNotacreditoSDILabel">Invia nota di credito allo SDI</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?php echo home_url(); ?>/invia-nota-di-credito-allo-sdi" method="POST">
                    <input name="emittenteID" value="<?php echo $contrattoEmittente;?>" type="text">
                    <input name="NCcontrattoOrig" value="<?php echo $fatturaContrRif;?>" type="text">
                    <!-- <input name="NCcodEmittente" value="1148883" type="text"> -->
                    <input name="NCIDnotacredito" value="<?php echo $notacreditoIDFic;?>" type="text">
                    <input name="NCfatturaID" value="<?php echo $fattId;?>" type="text">
                    <input name="NCfatturaTitolo" value="<?php echo $fattTitolo;?>" type="text">
                    <button type="submit" class="btn btn-verde">Invia allo SDI</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="FicSaldata" tabindex="-1" aria-labelledby="FicSaldataLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="FicSaldataLabel">Rendi saldata</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Vuoi impostare questa fattura come saldata?</p>
                <form action="<?php echo home_url(); ?>/salda-fattura" method="POST">
                    <input name="emittenteID" value="<?php echo $contrattoEmittente;?>" type="text">
                    <input name="fatturaPayId" value="<?php echo $fatturaPayId;?>" type="text">
                    <input name="fatturaDuedate" value="<?php echo $fatturaDuedate;?>" type="text">
                    <?php 
                    $oggi = date_create("Today");//calcolo l'ora attuale
                    $oggiF =  $oggi->format("Y-m-d");
                    ?>
                    <input name="dataOggi" value="<?php echo $oggiF;?>" type="text">
                    <input name="fatturaID" value="<?php echo $fattId;?>" type="text">
                    <input name="fatturaTitolo" value="<?php echo $fattTitolo;?>" type="text">
                    <!-- <input name="codEmittente" value="1148883" type="text"> -->
                    <input name="IDfattura" value="<?php echo $fatturaIDFic;?>" type="text">
                    <button type="submit" class="btn btn-verde">Rendi saldata</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="FicModalElimina" tabindex="-1" aria-labelledby="FicModalEliminaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="FicModalEliminaLabel">Eliminare fattura su Fatture in Cloud </h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Confermi di voler eliminare questa fattura su Fatture in Cloud?</p>
                <form action="<?php echo home_url(); ?>/elimina-fattura-fic" method="POST">
                    <input name="emittenteID" value="<?php echo $contrattoEmittente;?>" type="text">
                    <input name="contrattoOrig" value="<?php echo $fatturaContrRif;?>" type="text">
                    <input name="fatturaID" value="<?php echo $fattId;?>" type="text">
                    <input name="fatturaTitolo" value="<?php echo $fattTitolo;?>" type="text">
                    <!-- <input name="codEmittente" value="1148883" type="text"> -->
                    <input name="IDfattura" value="<?php echo $fatturaIDFic;?>" type="text">
                    <button type="submit" class="btn btn-verde">Elimina su Fatture in Cloud</button>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="FicModalProforma" tabindex="-1" aria-labelledby="FicModalProformaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="FicModalProformaLabel">Invia fattura proforma tramite Fatture in Cloud </h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="<?php echo home_url(); ?>/invia-fattura-proforma" method="POST">
                    <input name="emittenteID" value="<?php echo $contrattoEmittente;?>" type="text">
                    <div class="col-12 col-md-3 mb-3"><input name="idFattFic" value="<?php echo $fatturaIDFic;?>" placeholder="id fatt FiC" class="form-control"></div>
                    <div class="col-12 col-md-3 mb-3"><input name="idFattPost" value="<?php echo $fattId;?>" placeholder="id fatt FiC" class="form-control"></div>
                    <div class="col-12 col-md-3 mb-3"><input name="fatturaTitolo" value="<?php echo $fattTitolo;?>" type="text"></div>
                    <!-- <div class="col-12 col-md-3 mb-3"><input name="senderEmail" value="<?php //echo $emittFicEmail;?>" placeholder="senderEmail" class="form-control"></div>sostituire con emittenteID -->
                    <?php 
                    if ($kliEmail && $kliEmail!="") {
                        if ($kliAziendaEmail && $kliAziendaEmail!="") { 
                            $doppiaEmail = "$kliEmail, $kliAziendaEmail";
                            ?>
                            <!-- doppia email recipient -->
                            <div class="col-12 col-md-3 mb-3"><input name="recipientEmail" value="<?php echo $doppiaEmail;?>" placeholder="recipientEmail" class="form-control"></div>
                        <?php } else { ?>
                            <!-- singola email recipient -->
                            <div class="col-12 col-md-3 mb-3"><input name="recipientEmail" value="<?php echo $kliEmail;?>" placeholder="recipientEmail" class="form-control"></div>
                        <?php }
                    }
                    ?>
                    <div class="col-12 col-md-3 mb-3"><input name="subject" value="<?php echo $titoloPag;?>" placeholder="subject" class="form-control"></div>
                    <div class="col-12 col-md-3 mb-3"><input name="body" value="Allego fattura proforma: <?php echo $titoloPag;?>" placeholder="body" class="form-control"></div>
                    <button typer="submit" class="btn btn-verde">Invia fattura pro-forma</button>
                </form>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="FicModalNotacredito" tabindex="-1" aria-labelledby="FicModalNotacreditoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="FicModalNotacreditoLabel">Registra nota di credito</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                
                <div class="test-fattura col-12 py-3">
                    <form action="<?php echo home_url(); ?>/crea-nota-di-credito" method="POST" class="row">
                        <div class="col-12 col-md-12 mb-3 d-noneNO">
                            Titolo Nota di credito: <input name="notaCreditoTitolo" value="Nota di credito rif. fatt. ID <?php echo $fattIdPost;?>" placeholder="Titolo nota di credito" class="form-control"><br>
                            ID fattura: <input name="notaCreditoIdPost" value="<?php echo $fattIdPost;?>" placeholder="ID FATTURA" class="form-control"><br>
                            Nome azienda: <input name="NCnome" value="<?php echo $nomeXFatt;?>" placeholder="Nome Azienda" class="form-control"><br>
                            P.IVA: <input name="NCp_iva" value="<?php echo $kliAziendaPiva;?>" placeholder="P IVA" class="form-control"><br>
                            CF: <input name="NCcf" value="<?php echo $kliCf;?>" placeholder="CF" class="form-control"><br>
                            Indirizzo: <input name="NCindirizzo" value="<?php echo $indirizzoXFatt;?>" placeholder="Indirizzo" class="form-control"><br>
                            CAP: <input name="NCcap" value="<?php echo $capXFatt;?>" placeholder="CAP" class="form-control"><br>
                            Città: <input name="NCcomune" value="<?php echo $cittaXFatt;?>" placeholder="Comune" class="form-control"><br>
                            Prov: <input name="NCprovincia" value="<?php echo $provXFatt;?>" placeholder="Provincia" class="form-control"><br>
                            Nazione: <input name="NCnazione" value="Italia" placeholder="Nazione" class="form-control"><br>
                            Titolo: <input name="NCoggetto" value="Nota di credito rif. fattura N. <?php echo $fatturaNum." del Contratto ".$contrattoNumero."/".$contrattoAnno;?>" placeholder="Titolo fattura" class="form-control"><br>
                            Titolo visibile: <input name="NCoggetto_visibile" value="Nota di credito rif. fattura N. <?php echo $fatturaNum." del Contratto ".$contrattoNumero."/".$contrattoAnno;?>" placeholder="Titolo fattura" class="form-control"><br>
                            Nome item: <input name="NCnome_item" value="Nota credito per rata N. <?php echo $fatturaNum;?>" placeholder="Rata n 1" class="form-control"><br>
                            Descriz. item: <input name="NCdescrizione_item" value="<?php echo $descrFattura;?>" placeholder="Rata 1" class="form-control"><br>
                            Prezzo netto: <input name="NCprezzo_netto" value="<?php echo $importoNetto;?>" placeholder="Prezzo netto" class="form-control"><br>
                            Prezzo lordo: <input name="NCprezzo_lordo" value="<?php echo $importoLordo;?>" placeholder="Prezzo lordo" class="form-control"><br>
                            Cod. destinatario: <input name="NCcodice_destinatario" value="<?php echo $kliCodiceDestinatario;?>" placeholder="Codice destinatario" class="form-control"><br>
                            Data emissione fattura: <input name="NCdata_emiss_fic" value="<?php echo $fatturaDataEmissFic;?>" placeholder="Data emissione fattura" class="form-control"><br>
                            Numero progressivo fattura: <input name="NCfatturaNumberFic" value="<?php echo $fatturaNumberFic;?>" placeholder="Num. progressivo" class="form-control"><br>
                            Metodo di pagamento: <input name="NCmp_code" value="<?php echo $MPcode;?>" placeholder="MP code" class="form-control"><br>
                            ID emittente: <input name="emittenteID" value="<?php echo $contrattoEmittente;?>" type="text"><br>
                            
                        </div>
                        <div class="col-12 d-flex justify-content-center align-items-center mb-3"><button type="submit" class="btn btn-verde">Registra Nota di Credito su FiC</button></div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cercaKliente" tabindex="-1" aria-labelledby="cercaKlienteLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="cercaKlienteLabel">Cambia cliente solo per questa fattura</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input name="cercaKliente" class="form-control mb-4" placeholder="cerca..." type="text">
        <?php 
        // scegli kliente per quest fattura
        $queryArgs = array( 'post_type' => 'klienti', 'post_status' => 'publish');
        if (isset($contrattoCliente) && $contrattoCliente != '') {
            $queryArgs['post__not_in'] = array($contrattoCliente);
        }
        $the_queryCambiaKliente = new WP_Query($queryArgs);
        if ( $the_queryCambiaKliente->have_posts() ) {
            echo "<div id='btnKliCont' class='d-flex flex-column'>";
            while ( $the_queryCambiaKliente->have_posts() ) {
                $the_queryCambiaKliente->the_post();
                $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                $kliID = get_the_ID();
                if ($kliTipo=="azienda") {
                    $kliAziendaNome = get_post_meta($post->ID, 'kliAziendaNome', true);
                    $kliAziendaPiva = get_post_meta($post->ID, 'kliAziendaPiva', true);
                    $etichettaKli = "$kliAziendaNome ($kliAziendaPiva)"; 
                } else {
                    $kliNome = get_post_meta($post->ID, 'kliNome', true);
                    $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                    $etichettaKli = "$kliNome $kliCognome"; 
                }
                echo "<button type='button' onclick='jQuery(\"#btnCambioKli\").addClass(\"d-none\");jQuery(\"#avvisoSalvaCambioKli\").removeClass(\"d-none\");jQuery(\"#fatturaCambioKli\").val($kliID);jQuery(\"#nomeDelCliente\").text(\"$etichettaKli\");' class='btn btn-alink mb-3 border btnLead' data-bs-dismiss='modal'>$etichettaKli</button>";
            }
            echo "</div>";
        }
        ?>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="resetKliente" tabindex="-1" aria-labelledby="resetKlienteLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="resetKlienteLabel">Ripristina cliente contratto</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="">Stai per ripristinare il cliente del contratto per questa fattura.</p>
            </div>
            <div class="modal-footer">
                <form action="<?php echo home_url(); ?>/ripristina-cliente-fattura" method="POST">
                    <input name="fattId" class="form-control mb-4" type="text" value="<?php echo $fattId;?>">
                    <button type="submit" class="btn btn-verde">Ripristina</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="permKliente" tabindex="-1" aria-labelledby="permKlienteLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="permKlienteLabel">Imposta cliente per rate successive</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="">Stai per impostare il cliente di questa fattura valido per le fatture successive in modo <strong>permanente</strong>.</p>
            </div>
            <div class="modal-footer">
                <form action="<?php echo home_url(); ?>/imposta-cliente-contratto" method="POST">
                    <input name="fattId" class="form-control mb-4" type="text" value="<?php echo $fattId;?>">
                    <input name="fatturaNum" class="form-control mb-4" type="text" value="<?php echo $fatturaNum;?>">
                    <input name="contrattoId" class="form-control mb-4" type="text" value="<?php echo $contrattoId;?>">
                    <button type="submit" class="btn btn-verde">Imposta</button>

                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="descrFattura" tabindex="-1" aria-labelledby="descrFatturaLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="descrFatturaLabel">Decrizione fattura</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="update-descrFattura-form" class="position-relative">
                        <!-- Nonce per CSRF protection -->
                        <?php wp_nonce_field('update_descrFattura_intro', '_wpnonce'); ?>
                        
                        <!-- Campo nascosto per l'ID preventivo -->
                        <input type="hidden" name="descrFatturaP" value="<?php echo $fattIdPost; ?>">
                        <!-- Create the editor container -->
                        <div id="editor" class="h-auto bg-white text-black" style="min-height:200px;border-radius: 0 0 8px 8px">
                            <?php echo $descrFattura;?>
                        </div>
                        <!-- Pulsante di invio -->
                        <button type="button" id="prendiHTMLdescFatt" class="btn btn-brand font-400 position-absolute bottom-0 end-0 me-3 mb-2 d-none" data-fattura-id="<?php echo $fattIdPost;?>">Aggiorna</button>
                        <textarea id='moddescrFattContent' name='moddescrFattContent' class='form-control d-none'></textarea>
                        <div id="message-area" style="margin-top: 20px;"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modale modifica IVA fattura -->
<div class="modal fade" id="modaleModificaIva" tabindex="-1" aria-labelledby="modaleModificaIvaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modaleModificaIvaLabel">Modifica IVA Fattura</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-4">Sei sicuro di voler modificare l'iva di questa fattura?</p>
                <form method="POST" action="<?php echo home_url(); ?>/modifica-iva-fattura" id="formModificaIvaFattura">
                    <?php wp_nonce_field('modifica_iva_fattura_action', 'modifica_iva_fattura_nonce'); ?>
                    <input type="hidden" name="fattIdPost" id="modaleFattIdPost" value="<?php echo esc_attr($fattIdPost); ?>">
                    <input type="hidden" name="fatturaIva" id="modaleFatturaIva" value="">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                <button type="submit" form="formModificaIvaFattura" class="btn btn-verde">Salva</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Descrizione...',
        // modules: {
        //     toolbar:"#toolbar",
        // }
    });
    
    
    // Make quill globally accessible
    window.quill = quill;
});

    document.addEventListener('DOMContentLoaded', function() {
        // Wait for quill to be initialized
        setTimeout(function() {
            if (window.quill) {
                window.quill.on('text-change', () => {
                jQuery("#prendiHTMLdescFatt").removeClass("d-none");
                });
                
                // Set initial content
                var htmlIniziale = jQuery("#moddescrFattContent").val();
                if (htmlIniziale) {
                    jQuery(".ql-editor").html(htmlIniziale);
                }
                jQuery("#prendiHTMLdescFatt").addClass("d-none");
            }
            
        }, 100);
    });

    // Variabile globale per memorizzare la descrizione del contratto da inserire
    var contrattoDescrizioneDaInserire = null;
    
    // Funzione per inserire la descrizione del contratto nell'editor
    function inserisciContrattoDescrizione(button) {
        contrattoDescrizioneDaInserire = jQuery(button).data('contratto-descrizione');
        if (!contrattoDescrizioneDaInserire) {
            return;
        }
    }
    
    // Event listener globale per il modal - inserisce la descrizione quando il modal si apre
    jQuery('#descrFattura').on('shown.bs.modal', function() {
        if (contrattoDescrizioneDaInserire) {
            setTimeout(function() {
                if (window.quill) {
                    window.quill.root.innerHTML = contrattoDescrizioneDaInserire;
                    // Mostra il pulsante di aggiornamento
                    jQuery("#prendiHTMLdescFatt").removeClass("d-none");
                    // Reset della variabile
                    contrattoDescrizioneDaInserire = null;
                }
            }, 150);
        }
    });

jQuery(document).ready(function() {
  jQuery(window).keydown(function(event){
    if(event.keyCode == 13) {
      event.preventDefault();
      return false;
    }
  });
  
  // Event listener per il pulsante prendiHTMLdescFatt
  jQuery('#prendiHTMLdescFatt').on('click', function() {
    var fatturaId = jQuery("input[name='descrFatturaP']").val();
    // alert(fatturaId);
    if (typeof prendiHTMLdescFatt === 'function') {
      prendiHTMLdescFatt(this, fatturaId);
    } else {
      console.error('prendiHTMLdescFatt function not found. Checking if comandi.js is loaded...');
      // Prova a caricare il file comandi.js se non è disponibile
      if (typeof prendiHTMLdescFatt === 'undefined') {
        console.log('Attempting to load comandi.js...');
        jQuery.getScript('<?php echo get_template_directory_uri(); ?>/js/comandi.js')
          .done(function() {
            console.log('comandi.js loaded successfully');
            if (typeof prendiHTMLdescFatt === 'function') {
              prendiHTMLdescFatt(this, fatturaId);
            }
          })
          .fail(function() {
            console.error('Failed to load comandi.js');
            alert('Errore: Impossibile caricare le funzioni JavaScript necessarie. Ricarica la pagina.');
          });
      }
    }
  });
});

// Funzione per mostrare il bottone Salva quando cambia la select fatturaIva
function mostraBottoneSalvaIva() {
  var btnSalvaIva = document.getElementById('btnSalvaIva');
  var selectIva = document.getElementById('fatturaIva');
  if (btnSalvaIva && selectIva) {
    if (selectIva.value !== '') {
      btnSalvaIva.style.display = 'flex';
    } else {
      btnSalvaIva.style.display = 'none';
    }
  }
}

// Quando la modale si apre, aggiorna l'input hidden con il valore della select
document.addEventListener('DOMContentLoaded', function() {
  var modaleModificaIva = document.getElementById('modaleModificaIva');
  if (modaleModificaIva) {
    modaleModificaIva.addEventListener('show.bs.modal', function() {
      var selectIva = document.getElementById('fatturaIva');
      var inputModaleIva = document.getElementById('modaleFatturaIva');
      if (selectIva && inputModaleIva) {
        inputModaleIva.value = selectIva.value;
      }
    });
  }
});

// Gestione cambio metodo di pagamento con aggiunta costo RID
jQuery(document).ready(function($) {
  var presenzaRID = <?php echo isset($presenzaRID) ? $presenzaRID : 0; ?>;
  var costoRID = <?php echo isset($costoRID) ? number_format($costoRID, 2, '.', '') : 0; ?>;
  var moltiplicatoreIva = <?php echo isset($moltiplicatoreIva) ? number_format($moltiplicatoreIva, 4, '.', '') : 1.22; ?>;
  var prezzoNettoIniziale = parseFloat($('#prezzo_netto').val().replace(',', '.')) || 0;
  
  // Se presenzaRID=1, il costo RID è già incluso nell'importo iniziale
  // Calcoliamo il prezzo netto originale (senza RID) per poterlo ripristinare
  var prezzoNettoOriginale = presenzaRID == 1 && costoRID > 0 
    ? prezzoNettoIniziale - costoRID 
    : prezzoNettoIniziale;
  
  var costoRIDAggiunto = presenzaRID == 1; // Se presenzaRID=1, il costo è già stato aggiunto
  
  // Verifica che la select esista
  var selectCambiaModPagamento = $('#CambiaModPagamento');
  if (selectCambiaModPagamento.length === 0) {
    console.log('Select #CambiaModPagamento non trovata');
    return;
  }
  
  selectCambiaModPagamento.on('change', function() {
    var selectedOption = $(this).find('option:selected');
    var selectedText = selectedOption.text();
    var selectedValue = selectedOption.val();
    
    // Verifica che l'input mod_pagamentoID esista
    var inputModPagamentoID = $('#mod_pagamentoID');
    if (inputModPagamentoID.length === 0) {
      console.log('Input #mod_pagamentoID non trovato');
      return;
    }
    
    // Se presenzaRID=0 e l'opzione contiene "RID" (case insensitive)
    if (presenzaRID == 0 && selectedValue !== '' && selectedText.toLowerCase().indexOf('rid') !== -1) {
      // Aggiungi il costo RID al prezzo netto solo se non è già stato aggiunto
      if (!costoRIDAggiunto && costoRID > 0) {
        var prezzoNettoAttuale = parseFloat($('#prezzo_netto').val().replace(',', '.')) || prezzoNettoOriginale;
        var nuovoPrezzoNetto = prezzoNettoAttuale + costoRID;
        $('#prezzo_netto').val(nuovoPrezzoNetto.toFixed(2).replace('.', ','));
        
        // Ricalcola l'importo lordo
        var nuovoPrezzoLordo = nuovoPrezzoNetto * moltiplicatoreIva;
        $('#prezzo_lordo').val(nuovoPrezzoLordo.toFixed(2).replace('.', ','));
        
        costoRIDAggiunto = true;
      }
      
      // Aggiorna il metodo di pagamento
      inputModPagamentoID.val(selectedValue);
    } else if (selectedValue !== '') {
      // Se viene selezionata un'opzione, aggiorna il metodo di pagamento
      inputModPagamentoID.val(selectedValue);
      
      // Se presenzaRID=1 e viene selezionata un'opzione senza RID, rimuovi il costo RID
      if (presenzaRID == 1 && selectedText.toLowerCase().indexOf('rid') === -1 && costoRID > 0) {
        var prezzoNettoAttuale = parseFloat($('#prezzo_netto').val().replace(',', '.')) || 0;
        var nuovoPrezzoNetto = prezzoNettoAttuale - costoRID;
        // Assicurati che non vada sotto il valore originale
        if (nuovoPrezzoNetto < prezzoNettoOriginale) {
          nuovoPrezzoNetto = prezzoNettoOriginale;
        }
        $('#prezzo_netto').val(nuovoPrezzoNetto.toFixed(2).replace('.', ','));
        
        // Ricalcola l'importo lordo
        var nuovoPrezzoLordo = nuovoPrezzoNetto * moltiplicatoreIva;
        $('#prezzo_lordo').val(nuovoPrezzoLordo.toFixed(2).replace('.', ','));
        
        costoRIDAggiunto = false;
      } 
      // Se presenzaRID=0 e si torna a un metodo non RID, rimuovi il costo RID se era stato aggiunto
      else if (presenzaRID == 0 && costoRIDAggiunto && selectedText.toLowerCase().indexOf('rid') === -1) {
        var prezzoNettoAttuale = parseFloat($('#prezzo_netto').val().replace(',', '.')) || 0;
        var nuovoPrezzoNetto = prezzoNettoAttuale - costoRID;
        if (nuovoPrezzoNetto < prezzoNettoOriginale) {
          nuovoPrezzoNetto = prezzoNettoOriginale;
        }
        $('#prezzo_netto').val(nuovoPrezzoNetto.toFixed(2).replace('.', ','));
        
        // Ricalcola l'importo lordo
        var nuovoPrezzoLordo = nuovoPrezzoNetto * moltiplicatoreIva;
        $('#prezzo_lordo').val(nuovoPrezzoLordo.toFixed(2).replace('.', ','));
        
        costoRIDAggiunto = false;
      }
    } else {
      // Se viene deselezionata l'opzione, ripristina i valori originali
      if (presenzaRID == 1 && costoRID > 0) {
        // Ripristina il valore con RID (quello iniziale)
        $('#prezzo_netto').val(prezzoNettoIniziale.toFixed(2).replace('.', ','));
        var prezzoLordoIniziale = prezzoNettoIniziale * moltiplicatoreIva;
        $('#prezzo_lordo').val(prezzoLordoIniziale.toFixed(2).replace('.', ','));
        costoRIDAggiunto = true;
      } else if (costoRIDAggiunto) {
        $('#prezzo_netto').val(prezzoNettoOriginale.toFixed(2).replace('.', ','));
        var prezzoLordoOriginale = prezzoNettoOriginale * moltiplicatoreIva;
        $('#prezzo_lordo').val(prezzoLordoOriginale.toFixed(2).replace('.', ','));
        costoRIDAggiunto = false;
      }
      inputModPagamentoID.val('');
    }
  });
});
</script>
<?php get_footer('vuoto');?>