<?php
/*Template name: cliente*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    $kli = $_GET["k"];
    //colori stati
    $nomeStati = ['Bozza','Emesso','Firmato','Iniziato','In essere','In scadenza','Disdetto','Variato','Rinnovato'];
    $bgColStati = ['#b9deff','#a07df2','#42d0c3','#fffa66','#ff7b00','#ff0000','#cccccc','#00ff00','#01c618'];
    $TxtColStati = ['#3c434a','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'];
    $elencoStatiFatture = ["Non saldata","Saldata parzialmente","Saldata","Nota di credito"];
    $elencoStatiFattureColori = ["#e60d0d","#ff892e","#61bb2d","#868686"];
    // INIZIO CARICAMENTO CLIENTE IN BASE A ID IN GET
    echo "<div class='wrap pt-0 pt-md-4'>";
    echo "<div class='container-fluid'>";
    echo "<div class='row'>";
    // echo "----------------------nome: $my_user / ruolo: $ruolo<br>";
    if ($kli && $kli !="") {
        if ($ruolo == "amministrazione" || $ruolo == "administrator") { 
            $the_queryKli = new WP_Query( array( 'post_type' => 'klienti', 'post_status' => 'publish', 'page_id' => $kli) );
        } else {
            $the_queryKli = new WP_Query( array( 'post_type' => 'klienti', 'post_status' => 'publish', 'page_id' => $kli, 'meta_key' => 'idComm', 'meta_value' => $my_user_id) );
        }
        if ( $the_queryKli->have_posts() ) {
            while ( $the_queryKli->have_posts() ) {
                $the_queryKli->the_post();
                $kliId = get_the_ID();
                $idComm = get_post_meta($post->ID, 'idComm', true);
                $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                //cliente privato o referente
                $kliNome = get_post_meta($post->ID, 'kliNome', true);
                $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                $kliEmail = get_post_meta($post->ID, 'kliEmail', true);
                $kliTelefono = get_post_meta($post->ID, 'kliTelefono', true);
                $kliCf = get_post_meta($post->ID, 'kliCf', true);
                //dati privato
                $kliPrivIndirizzo = get_post_meta($post->ID, 'kliPrivIndirizzo', true);
                $kliPrivCitta = get_post_meta($post->ID, 'kliPrivCitta', true);
                $kliPrivProv = get_post_meta($post->ID, 'kliPrivProv', true);
                $kliPrivCap = get_post_meta($post->ID, 'kliPrivCap', true);
                //dati azienda
                $kliAziendaNome = get_post_meta($post->ID, 'kliAziendaNome', true);
                $kliAziendaPiva = get_post_meta($post->ID, 'kliAziendaPiva', true);
                $kliAziendaSettore = get_post_meta($post->ID, 'kliAziendaSettore', true);
                $kliAziendaIndirizzo = get_post_meta($post->ID, 'kliAziendaIndirizzo', true);
                $kliAziendaCitta = get_post_meta($post->ID, 'kliAziendaCitta', true);
                $kliAziendaProv = get_post_meta($post->ID, 'kliAziendaProv', true);
                $kliAziendaCap = get_post_meta($post->ID, 'kliAziendaCap', true);
                $kliAziendaSito = get_post_meta($post->ID, 'kliAziendaSito', true);
                $kliAziendaEmail = get_post_meta($post->ID, 'kliAziendaEmail', true);
                $kliAziendaTelefono = get_post_meta($post->ID, 'kliAziendaTelefono', true);
                $kliCodiceDestinatario = get_post_meta($post->ID, 'kliCodiceDestinatario', true);
                $kliPEC = get_post_meta($post->ID, 'kliPEC', true);
                $kliAziendaCF = get_post_meta($post->ID, 'kliAziendaCF', true);
                $kliAziendaREA = get_post_meta($post->ID, 'kliAziendaREA', true);
                // collegamenti con altre entità
                $kliElencoContratti = get_post_meta($post->ID, 'kliElencoContratti', true);

                // echo "CLIENTE<br>";
                echo "<div class='col-12 mb-5 d-flex justify-content-start align-items-center border-bottom'>";
                    echo "<a id='btnTorna' href='".home_url()."/elenco-clienti' class='btn-tondo-b me-3'><i class='ph ph-caret-left'></i></a>";
                    if ($kliTipo=="azienda") {
                        echo "<h1>$kliAziendaNome</h1>";
                    } else {
                        echo "<h1>$kliNome $kliCognome</h1>";
                    }
                // echo "<button onclick='kliModifica($kliId)' class='ms-auto btn btn-arancione mx-2'><i class='ph-bold ph-pencil h3'></i></button>";
                echo "<button title='modifica' onclick='jQuery(\"#modKli_$kliId\").toggle()' class='ms-auto bottoncino-arancione'><i class='ph-fill ph-pencil'></i></button>";
                echo "<a title='avvia telefonata' href='tel:$kliTelefono' class='bottoncino-brand ms-3'><i class='ph-fill ph-phone'></i></a>";
                echo "<a title='contatta su Whatsapp' href='https://api.whatsapp.com/send?phone=$kliTelefono' target='_blank' class='bottoncino-wa ms-3'><i class='ph-fill ph-whatsapp-logo'></i></a>";
                echo "<a title='invia email' href='mailto:$kliEmail' class='bottoncino-brand ms-3'><i class='ph ph-envelope'></i></a>";
                echo "</div>";
                echo "<div id='modKli_$kliId' class='col-12 mb-5' style='display:none'>";
                // INIZIO MODIFICA CLIENTE
                echo "<form method='POST' action='/gestisci-cliente' class='modKli bg-white px-3'>";// INIZIO MODIFICA CLIENTE
                echo "<div class='row'>";
                echo "<div class='col-12'>";
                echo "<input type='text' id='gestione' name='gestione' value='modifica' readonly class='d-none'>";
                echo "<input type='text' id='kkliId' name='kkliId' value='$kliId' readonly class='d-none'>";
                echo "</div>";
                echo "<h4 class='my-3'>MODIFICA CLIENTE</h4>";
                echo "<h4 class=''>Dati personali referente</h4>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<select class='form-select' name='kkliTipo' id='kkliTipo'>";
                if ($kliTipo=="privato") {
                    echo "<option value='privato' selected>privato</option>";
                    echo "<option value='azienda'>azienda</option>";
                } else {
                    echo "<option value='privato'>privato</option>";
                    echo "<option value='azienda' selected>azienda</option>";
                }
                echo "</select>";
                echo "<label for='kkliTipo' >Scegli la tipologia del cliente:</label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliNome' name='kkliNome' class='form-control' value='$kliNome'>";
                echo "<label for='kkliNome' >Nome</label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliCognome' name='kkliCognome' class='form-control' value='$kliCognome'>";
                echo "<label for='kkliCognome' >Cognome</label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='email' id='kkliEmail' name='kkliEmail' class='form-control' value='$kliEmail'>";
                echo "<label for='kkliEmail' >Email</label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliTelefono' name='kkliTelefono' class='form-control' value='$kliTelefono'>";
                echo "<label for='kkliTelefono' >Telefono</label>";
                echo "</div>";
                echo "<h4 class=''>Dati cliente privato</h4>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliCf' name='kkliCf' class='form-control' value='$kliCf'>";
                echo "<label for='kkliCf' >CF </label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliPrivIndirizzo' name='kkliPrivIndirizzo' class='form-control' value='$kliPrivIndirizzo'>";
                echo "<label for='kkliPrivIndirizzo' >Indirizzo</label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliPrivCitta' name='kkliPrivCitta' class='form-control' value='$kliPrivCitta'>";
                echo "<label for='kkliPrivCitta' >Città</label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliPrivProv' name='kkliPrivProv' class='form-control' value='$kliPrivProv'>";
                echo "<label for='kkliPrivProv' >Provincia</label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliPrivCap' name='kkliPrivCap' class='form-control' value='$kliPrivCap'>";
                echo "<label for='kkliPrivCap' >CAP</label>";
                echo "</div>";
                echo "<h4 class=''>Dati per fatturazione</h4>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliPEC' name='kkliPEC' class='form-control' value='$kliPEC'>";
                echo "<label for='kkliPEC' >PEC (obbligatoria in assenza codice destinatario)</label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliCodiceDestinatario' name='kkliCodiceDestinatario' class='form-control' value='$kliCodiceDestinatario'>";
                echo "<label for='kkliCodiceDestinatario' >Codice destinatario (obbligatoria in assenza PEC)</label>";
                echo "</div>";
                echo "<h4 class=''>Dati cliente azienda</h4>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliAziendaNome' name='kkliAziendaNome' class='form-control' value='$kliAziendaNome'>";
                echo "<label for='kkliAziendaNome' >Ragione sociale</label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliAziendaPiva' name='kkliAziendaPiva' class='form-control' value='$kliAziendaPiva'>";
                echo "<label for='kkliAziendaPiva' >Partita IVA</label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliAziendaSettore' name='kkliAziendaSettore' class='form-control' value='$kliAziendaSettore'>";
                echo "<label for='kkliAziendaSettore' >Settore</label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliAziendaIndirizzo' name='kkliAziendaIndirizzo' class='form-control' value='$kliAziendaIndirizzo'>";
                echo "<label for='kkliAziendaIndirizzo' >Indirizzo</label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliAziendaCitta' name='kkliAziendaCitta' class='form-control' value='$kliAziendaCitta'>";
                echo "<label for='kkliAziendaCitta' >Città</label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliAziendaProv' name='kkliAziendaProv' class='form-control' value='$kliAziendaProv'>";
                echo "<label for='kkliAziendaProv' >Indirizzo</label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliAziendaCap' name='kkliAziendaCap' class='form-control' value='$kliAziendaCap'>";
                echo "<label for='kkliAziendaCap' >CAP</label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliAziendaSito' name='kkliAziendaSito' class='form-control' value='$kliAziendaSito'>";
                echo "<label for='kkliAziendaSito' >Sito web</label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='email' id='kkliAziendaEmail' name='kkliAziendaEmail' class='form-control' value='$kliAziendaEmail'>";
                echo "<label for='kkliAziendaEmail' >Email aziendale</label>";
                echo "</div>";
                echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                echo "<input type='text' id='kkliAziendaTelefono' name='kkliAziendaTelefono' class='form-control' value='$kliAziendaTelefono'>";
                echo "<label for='kkliAziendaTelefono' >Telefono aziendale</label>";
                echo "</div>";
                echo "<div class='form-floating pb-3 col-12 d-flex justify-content-evenly align-items-center border-bottom'>";
                echo "<button type='button' onclick='jQuery(\"#modKli_$kliId\").toggle()' class='btn btn-grigio'>Annulla</button>";
                echo "<button type='submit' class='btn btn-verde'>Salva</button>";
                echo "</div>";
                echo "</div>";
                echo "</form>";
                // FINE MODIFICA CLIENTE
                echo "</div>";

                echo "<div class='col-12 mb-5'>";
                    // INIZIO CARICAMENTO CONTRATTI
                    $elencoContratti = [];
                    echo "<h3 class='text-black font-700 text-uppercase'>Vendite</h3>";
                    $the_queryContratti = new WP_Query( array( 'post_type' => 'contratti', 'post_status' => 'publish','orderby' => 'meta_value_num', 'meta_key' => 'contrattoNumero','order' => 'ASC', 'meta_query' => array('key' => 'contrattoCliente', 'value' => $kliId) ));
                    if ( $the_queryContratti->have_posts() ) {
                        echo "<div class='table-responsive'>";
                        echo "<table class='table font-14'>";
                        echo "<thead>";
                        echo "<tr id='elenco_prev'>";
                        echo "<th scope='col'>N/Anno</th>";
                        echo "<th scope='col'>DESCRIZIONE</th>";
                        echo "<th scope='col'>AZIENDA</th>";
                        echo "<th scope='col'>CLIENTE</th>";
                        echo "<th scope='col'>DATA</th>";
                        echo "<th scope='col'>IMPORTO</th>";
                        echo "<th scope='col'>DURATA</div>";
                        echo "<th scope='col'>RATA</div>";
                        echo "<th scope='col'>MOD. PAGAM.</div>";
                        echo "<th scope='col'>STATO</th>";
                        echo "</tr>";
                        echo "</thead>";
                        while ( $the_queryContratti->have_posts() ) {
                            echo "<tbody>";
                            $the_queryContratti->the_post();
                            // dati iniziali
                            $contrattoID = get_the_ID();
                            $contrattoTitolo = get_the_title();
                            $contrattoNumero = get_post_meta($post->ID, 'contrattoNumero', true);
                            $contrattoAnno = get_post_meta($post->ID, 'contrattoAnno', true);
                            $contrattoCliente = get_post_meta($post->ID, 'contrattoCliente', true);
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
                            $contrattoMeseUT = get_post_meta($post->ID, 'contrattoMeseUT', true);
                            $contrattoPrimaRataImportoEuro = get_post_meta($post->ID, 'contrattoPrimaRataImportoEuro', true);
                            $contrattoPrimaRataImportoCent = get_post_meta($post->ID, 'contrattoPrimaRataImportoCent', true);
                            // pagamento
                            $contrattoTotImponibile = get_post_meta($post->ID, 'contrattoTotImponibile', true);
                            $contrattoIva = get_post_meta($post->ID, 'contrattoIva', true);
                            $contrattoSconto = get_post_meta($post->ID, 'contrattoSconto', true);
                            $contrattoTipoSconto = get_post_meta($post->ID, 'contrattoTipoSconto', true);
                            $contrattoModPagamento = get_post_meta($post->ID, 'contrattoModPagamento', true);
                            $contrattoModPagamentoNome = get_post_meta($post->ID, 'contrattoModPagamentoNome', true);
                            // prodotti
                            $contrattoElencoIdProdotti = get_post_meta($post->ID, 'contrattoElencoIdProdotti', true);
                            $contrattoElencoQtaProdotti = get_post_meta($post->ID, 'contrattoElencoQtaProdotti', true);
                            $contrElencoAddon = get_post_meta($post->ID, 'contrElencoAddon', true);
                            $contrElencoAddonRataPartenza = get_post_meta($post->ID, 'contrElencoAddonRataPartenza', true);
                            // altri dati
                            $contrattoStato = get_post_meta($post->ID, 'contrattoStato', true);
                            $contrattoRinnovo = get_post_meta($post->ID, 'contrattoRinnovo', true);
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
                            // recupera nome emittente
                            $the_queryEmittenti = new WP_Query( array( 'post_type' => 'emittenti', 'page_id' => $contrattoEmittente) );
                            if ( $the_queryEmittenti->have_posts() ) {
                                while ( $the_queryEmittenti->have_posts() ) {
                                    $the_queryEmittenti->the_post();
                                    $emittNome = get_post_meta($post->ID, 'emittNome', true);
                                }
                            }
                            $elencoContratti [] = $contrattoID;

                            echo "<tr class='contratto'>";
                            echo "<td scope='row' class='datoNumAnno'>$contrattoNumero/$contrattoAnno</td>";
                            echo "<td class=''><a class='datoTitolo' href='".home_url()."/contratto?contr=$contrattoID'>$contrattoTitolo</a></td>";
                            // echo "<td class=''><a class='datoEmittente' href='".home_url()."/emittente?e=$contrattoEmittente'>$emittNome</a></td>";
                            echo "<td class=''><a class='datoEmittente' href='".home_url()."/elenco-emittenti'>$emittNome</a></td>";
                            echo "<td class=''><a class='datoCliente' href='".home_url()."/cliente?k=$contrattoCliente'>$kliNome $kliCognome</a></td>";
                            echo "<td class='datoData'>$contrattoDataInizio</td>";
                            echo "<td class='datoImporto'>$contrattoTotImponibile €<br>(iva $contrattoIva €)</td>";
                            echo "<td class='datoDurata'>$contrattoDurata mesi</td>";
                            // recupera rate
                            $the_queryRate = new WP_Query( array( 'post_type' => 'fatture', 'meta_key' => 'fatturaNum', 'orderby' => 'meta_value_num','order' => 'ASC','meta_query' => array(array('key' => 'fatturaContrRif','value' => $contrattoID))) );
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
                            echo "</tbody>";
                        }
                        echo "</table>";
                        echo "</div>";
                    } else {
                        echo "<p id='contrKli' class='text-center py-5'>Nessun contratto per questo cliente.</p>";
                    }
                    echo "</div><!-- g-->";

                echo "<div class='col-12 mb-5'>";
                echo "<h3 class='text-black font-700'>RATE</h3>";
                echo "<div class='table-responsive'>";
                    echo "<table class='table font-14'>";
                        echo "<thead>";
                            echo "<tr id='elenco_prev'>";
                                echo "<th scope='col'>Numero</th>";
                                echo "<th scope='col'>Numero in FiC</th>";
                                echo "<th scope='col'>Importo netto</th>";
                                echo "<th scope='col'>Contratto</th>";
                                echo "<th scope='col'>Data emissione</th>";
                                echo "<th scope='col'>Stato</th>";
                                echo "<th scope='col'>Azioni</th>";
                            echo "</tr>";
                        echo "</thead>";
                        echo "<tbody>";
                        $the_queryRate = new WP_Query( array( 'post_type' => 'fatture', 'meta_query' => array(array('key' => 'fatturaContrRif','value' => $elencoContratti,'compare' => 'IN',) )));
                        if ( $the_queryRate->have_posts() ) {
                            while ( $the_queryRate->have_posts() ) {
                                $the_queryRate->the_post();
                                $fattTit = get_the_title();
                                $fattId = get_the_ID();
                                $fatturaNum = get_post_meta($post->ID, 'fatturaNum', true);
                                $fatturaStato = get_post_meta($post->ID, 'fatturaStato', true);
                                $fatturaContrRif = get_post_meta($post->ID, 'fatturaContrRif', true);
                                $fatturaDataEffettiva = get_post_meta($post->ID, 'fatturaDataEffettiva', true);
                                $fatturaNotaInserimento = get_post_meta($post->ID, 'fatturaNotaInserimento', true);
                                $fatturaNotaStorno = get_post_meta($post->ID, 'fatturaNotaStorno', true);
                                $fatturaNotaGenerale = get_post_meta($post->ID, 'fatturaNotaGenerale', true);
                                $fatturaImportoNetto = get_post_meta($post->ID, 'fatturaImportoNetto', true);
                                $fatturaImportoCustomEuro = get_post_meta($post->ID, 'fatturaImportoCustomEuro', true);
                                $fatturaImportoCustomCent = get_post_meta($post->ID, 'fatturaImportoCustomCent', true);
                                $fatturaNotaImportoCustom = get_post_meta($post->ID, 'fatturaNotaImportoCustom', true);
                                $fatturaCambioKli = get_post_meta($post->ID, 'fatturaCambioKli', true);
                                $fatturaGestione = get_post_meta($post->ID, 'fatturaGestione', true);
                                $fatturaIDFic = get_post_meta($post->ID, 'fatturaIDFic', true);
                                $fatturaDataFic = get_post_meta($post->ID, 'fatturaDataFic', true);
                                $fatturaEsitoFic = get_post_meta($post->ID, 'fatturaEsitoFic', true);
                                $fatturaEsitoDataFic = get_post_meta($post->ID, 'fatturaEsitoDataFic', true);
                                $fatturaProforma = get_post_meta($post->ID, 'fatturaProforma', true);
                                $fatturaPayId = get_post_meta($post->ID, 'fatturaPayId', true);
                                $fatturaDuedate = get_post_meta($post->ID, 'fatturaDuedate', true);
                                $fatturaStatoFic = get_post_meta($post->ID, 'fatturaStatoFic', true);
                                $notacreditoIDFic = get_post_meta($post->ID, 'notacreditoIDFic', true);
                                $notacreditoEsitoFic = get_post_meta($post->ID, 'notacreditoEsitoFic', true);
                                $notacreditoEsitoDataFic = get_post_meta($post->ID, 'notacreditoEsitoDataFic', true);
                                $fatturaDataEmissFic = get_post_meta($post->ID, 'fatturaDataEmissFic', true);
                                $fatturaNumberFic = get_post_meta($post->ID, 'fatturaNumberFic', true);
                                $fatturaSaldoParzEuro = get_post_meta($post->ID, 'fatturaSaldoParzEuro', true);
                                $fatturaSaldoParzCent = get_post_meta($post->ID, 'fatturaSaldoParzCent', true);
                                if (!$fatturaNumberFic || $fatturaNumberFic=="") {
                                    $fatturaNumberFic = "nd";
                                }
                                // recupero nome contratto
                                // echo $fatturaContrRif;
                                $the_queryContrFatt = new WP_Query( array( 'post_type' => 'contratti', 'page_id' => $fatturaContrRif));
                                if ( $the_queryContrFatt->have_posts() ) {
                                    while ( $the_queryContrFatt->have_posts() ) {
                                        $the_queryContrFatt->the_post();
                                        $fattContrTit = get_the_title();
                                    }
                                }
                                echo "<tr>";
                                echo "<td class='fatturaNum'>#$fatturaNum</td>";
                                echo "<td class='fatturaNumFic'>#$fatturaNumberFic</td>";
                                echo "<td class='fatturaImpNetto'>$fatturaImportoNetto</td>";
                                echo "<td class='fatturaContrRif'>$fattContrTit</td>";
                                echo "<td class='fatturaDataEmiss'>$fatturaDataEffettiva</td>";
                                echo "<td class='fatturaStato'>$fatturaStato</td>";
                                echo "<td class='fatturaAzioni'><a href='".home_url()."/fattura/?fatt=$fattId' class='bottoncino-brand'><i class='ph-fill ph-eye'></i></a></td>";
                                echo "</tr>";
                            }
                        }
                        echo "</tbody>";
                    echo "</table>";
                echo "</div>";
                echo "</div>";
                echo "<div class='col-12 mb-5'>";
                // INIZIO CARICAMENTO PREVENTIVI 
                echo "<h3 class='text-black font-700'>PREVENTIVI</h3>";
                $the_queryPrev = new WP_Query( array( 'post_type' => 'preventivi', 'post_status' => 'publish','orderby' => 'meta_value_num', 'meta_key' => 'prevNumero','order' => 'ASC', 'meta_query' => array('key' => 'prevKli', 'value' => $kliId) ));
                if ( $the_queryPrev->have_posts() ) {
                    echo "<div class='table-responsive'>";
                    echo "<table class='table font-14'>";
                    echo "<thead>";
                    echo "<tr id='elenco_prev'>";
                    echo "<th scope='col'>Num./anno</th>";
                    echo "<th scope='col'>Descrizione</th>";
                    echo "<th scope='col'>Data</th>";
                    echo "<th scope='col'>Emittente</th>";
                    echo "<th scope='col'>Importo netto</th>";
                    echo "<th scope='col'>Azioni</th>";
                    echo "</tr>";
                    echo "</thead>";
                    while ( $the_queryPrev->have_posts() ) {
                        echo "<tbody>";
                        echo "<tr>";
                        $the_queryPrev->the_post();
                        $prevTitolo = get_post_meta($post->ID, 'prevTitolo', true);
                        $prevNumero = get_post_meta($post->ID, 'prevNumero', true);
                        $prevAnno = get_post_meta($post->ID, 'prevAnno', true);
                        $prevData = get_post_meta($post->ID, 'prevData', true);
                        $prevEmitt = get_post_meta($post->ID, 'prevEmitt', true);
                        $prevElencoProd = get_post_meta($post->ID, 'prevElencoProd', true);
                        $prevStato = get_post_meta($post->ID, 'prevStato', true);
                        $prevId = get_the_ID();
                        $prevTotImponibile = get_post_meta($post->ID, 'prevTotImponibile', true);
                        $prevIva = get_post_meta($post->ID, 'prevIva', true);
                        $prevSconto = get_post_meta($post->ID, 'prevSconto', true);
                        $prevTipoSconto = get_post_meta($post->ID, 'prevTipoSconto', true);
                        if (!$prevTipoSconto || $prevTipoSconto=="") {
                            $prevTipoSconto = "perc";
                        }
                        if (!$prevSconto || $prevSconto=="") {
                            $prevSconto = "0";
                        }
                        $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti', 'page_id' => $prevEmitt) );
                        if ( $the_queryEmitt->have_posts() ) {
                            while ( $the_queryEmitt->have_posts() ) {
                                $the_queryEmitt->the_post();
                                $emittNome = get_post_meta($post->ID, 'emittNome', true);
                            }
                        }
                        echo "<td><span class=''>$prevNumero/$prevAnno</span></td>";
                        echo "<td><span class=''>$prevTitolo</span></td>";
                        echo "<td><span class=''>$prevData</span></td>";
                        echo "<td><span class=''>$emittNome</span></td>";
                        echo "<td><span class=''>$prevTotImponibile € + IVA</span></td>";
                        echo "<td><span class=''><a href='".home_url()."/configura-preventivo?prev=$prevId&back=cliente&get1=k&val1=$kliId' class='bottoncino-brand'><i class='ph-fill ph-eye'></i></a></span></td>";
                        echo "</tr>";
                        echo "</tbody>";
                    }
                    echo "</table>";
                    echo "</div>";
                    echo "</div>";
                } else {
                    echo "<p class='text-center py-5'>Nessun preventivo per questo cliente. <a href='/configura-preventivo?k=$kliId'>Creane uno ora</a></p>";
                }
            }
        }
    } else {
        echo "<p class='text-center'>Nessun cliente selezionato. Torna all'<a href='".home_url()."/elenco-clienti'>elenco clienti</a></p>";
    }
    ?>
    

    <!--INIZIO ALLEGATI -->
    <div class="col-12 mb-5">
        <h3 class="text-black text-uppercase"><strong>Allegati</strong></h3>
        <?php $args = array(
            'post_type' => 'attachment',
            'numberposts' => -1,
            'post_status' => null,
            'post_parent' => $kliId,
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
                <div class="col-12 d-flex justify-content-start align-items-center mb-2 pb-1 border-bottom">
                    <!-- <div class="position-relative">
                        <?php
                        $allegato = home_url()."/".$attachment->post_title;
                         //echo wp_get_attachment_image( $attachment->ID, 'thumbnail' );?>
                        <a href="<?php //echo $attachment->post_title;?>" download class="position-absolute top-0 start-100 translate-middle bottoncino-verde" style="box-shadow:4px 4px 8px rgba(0,0,0,0.25)"><i class="ph-bold ph-download-simple"></i></a>
                    </div> -->
                    <a href="<?php echo $allegato;?>" class="font-16" target="_blank">
                        <?php
                        echo wp_get_attachment_image( $attachment->ID, 'thumbnail' );
                        echo "<span class='mx-2'></span>";
                        echo $attachment->post_title;
                        echo "($pesoFile kb) <i class='ph-bold ph-arrow-square-out font-16'></i>";
                        ?>
                    </a>
                    <a href="<?php echo home_url(); ?>/cancella-file?IDfile=<?php echo $IDfile;?>&rdc=cliente&pTp=k&pID=<?php echo $kliId;?>" class="ms-auto btn-trasp testo-rosso"><i class="ph-fill ph-x-circle font-40"></i></a>
                </div>
                <?php
                }
            } else {
                echo "<p><em>Non ci sono allegati</em></p>";
            }
            ?>
        </div>
        
        
        <div class="col-12 col-md-4">
            <p><strong>Aggiungi un allegato</strong></p>
            <form action="<?php echo home_url(); ?>/carica-file?rdc=cliente&pTp=k&pID=<?php echo $kliId;?>" method="post" enctype="multipart/form-data" class="d-flex justify-content-start align-items-start">
                <input type="file" name="profile_picture" class="form-control me-4" />
                <button type="submit" name="submit" class="btn btn-verde" >Carica</button>
            </form>
        </div>
    </div>
        </div>
        <!--FINE ALLEGATI -->
    <?php
    echo "</div>";
    echo "</div>";
    echo "</div>";
    echo "</div>";
}
$linkBtnTornaVendita = home_url()."/elenco-clienti-vendite";
$linkBtnTorna = home_url()."/elenco-clienti";
?>
<script>
    quantiContr = jQuery("#contrKli").text();
    if (!quantiContr || quantiContr=="") {
        jQuery("#btnTorna").attr('href','<?php echo $linkBtnTornaVendita;?>');
    } else {
        jQuery("#btnTorna").attr('href','<?php echo $linkBtnTorna;?>');
    }
</script>
<?php get_footer('vuoto');?>