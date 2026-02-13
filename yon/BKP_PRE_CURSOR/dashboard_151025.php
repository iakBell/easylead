<?php
/*Template name: dashboard*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

?>
    
<div class="wrap pt-0 pt-md-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
                <h1 class="mb-0"><strong>Dashboard</strong></h1>
            </div>
            <div id="overviewDashboard" class="col-12 mb-4">
                <?php
                // CALCOLA DATI PER I BOX DI OVERVIEW
                
                // Box 1 - Preventivi emessi
                $the_queryPreventivi = new WP_Query( array( 'post_type' => 'preventivi', 'post_status' => 'publish', 'posts_per_page' => -1 ) );
                $totalePreventivi = 0;
                $numPreventivi = 0;
                
                if ( $the_queryPreventivi->have_posts() ) {
                    while ( $the_queryPreventivi->have_posts() ) {
                        $the_queryPreventivi->the_post();
                        $prevTotImponibile = floatval(get_post_meta($post->ID, 'prevTotImponibile', true));
                        $prevIva = floatval(get_post_meta($post->ID, 'prevIva', true));
                        $totalePreventivi += ($prevTotImponibile + $prevIva);
                        $numPreventivi++;
                    }
                    wp_reset_postdata();
                }
                
                $totalePreventiviFormatted = number_format($totalePreventivi, 2, ',', '.');
                
                // Box 2 - Vendite (Contratti)
                $the_queryContratti = new WP_Query( array( 'post_type' => 'contratti', 'post_status' => 'publish', 'posts_per_page' => -1 ) );
                $totaleContratti = 0;
                $numContratti = 0;
                
                if ( $the_queryContratti->have_posts() ) {
                    while ( $the_queryContratti->have_posts() ) {
                        $the_queryContratti->the_post();
                        $contrattoTotImponibile = floatval(get_post_meta($post->ID, 'contrattoTotImponibile', true));
                        $contrattoIva = floatval(get_post_meta($post->ID, 'contrattoIva', true));
                        $totaleContratti += ($contrattoTotImponibile + $contrattoIva);
                        $numContratti++;
                    }
                    wp_reset_postdata();
                }
                
                $totaleContrattiFormatted = number_format($totaleContratti, 2, ',', '.');
                
                // Box 3 - Fatture (tutte, qualsiasi stato)
                $the_queryFatture = new WP_Query( array( 
                    'post_type' => 'fatture', 
                    'post_status' => 'publish', 
                    'posts_per_page' => -1
                ) );
                $totaleFatture = 0;
                $numFatture = 0;
                
                if ( $the_queryFatture->have_posts() ) {
                    while ( $the_queryFatture->have_posts() ) {
                        $the_queryFatture->the_post();
                        $fatturaImportoCustomEuro = get_post_meta($post->ID, 'fatturaImportoCustomEuro', true);
                        $fatturaImportoCustomCent = get_post_meta($post->ID, 'fatturaImportoCustomCent', true);
                        
                        if (!empty($fatturaImportoCustomEuro) || !empty($fatturaImportoCustomCent)) {
                            // Usa i valori custom se presenti
                            $euro = floatval($fatturaImportoCustomEuro);
                            $cent = floatval($fatturaImportoCustomCent);
                            $importoFattura = $euro + ($cent / 100);
                        } else {
                            // Altrimenti usa l'importo netto + 22% IVA
                            $fatturaImportoNetto = floatval(get_post_meta($post->ID, 'fatturaImportoNetto', true));
                            $importoFattura = $fatturaImportoNetto * 1.22; // Aggiunge 22% IVA
                        }
                        
                        $totaleFatture += $importoFattura;
                        $numFatture++;
                    }
                    wp_reset_postdata();
                }
                
                $totaleFattureFormatted = number_format($totaleFatture, 2, ',', '.');
                
                // Box 4 - Fatture Saldate
                $the_queryFattureSaldate = new WP_Query( array( 
                    'post_type' => 'fatture', 
                    'post_status' => 'publish', 
                    'posts_per_page' => -1,
                    'meta_query' => array(
                        array(
                            'key' => 'fatturaStato',
                            'value' => array('Parzialmente saldata', 'Saldata'),
                            'compare' => 'IN'
                        )
                    )
                ) );
                $totaleFattureSaldate = 0;
                $numFattureSaldate = 0;
                
                if ( $the_queryFattureSaldate->have_posts() ) {
                    while ( $the_queryFattureSaldate->have_posts() ) {
                        $the_queryFattureSaldate->the_post();
                        $fatturaImportoCustomEuro = get_post_meta($post->ID, 'fatturaImportoCustomEuro', true);
                        $fatturaImportoCustomCent = get_post_meta($post->ID, 'fatturaImportoCustomCent', true);
                        
                        if (!empty($fatturaImportoCustomEuro) || !empty($fatturaImportoCustomCent)) {
                            // Usa i valori custom se presenti
                            $euro = floatval($fatturaImportoCustomEuro);
                            $cent = floatval($fatturaImportoCustomCent);
                            $importoFattura = $euro + ($cent / 100);
                        } else {
                            // Altrimenti usa l'importo netto + 22% IVA
                            $fatturaImportoNetto = floatval(get_post_meta($post->ID, 'fatturaImportoNetto', true));
                            $importoFattura = $fatturaImportoNetto * 1.22; // Aggiunge 22% IVA
                        }
                        
                        $totaleFattureSaldate += $importoFattura;
                        $numFattureSaldate++;
                    }
                    wp_reset_postdata();
                }
                
                $totaleFattureSaldateFormatted = number_format($totaleFattureSaldate, 2, ',', '.');
                
                // Box 5 - Note di Credito
                $the_queryNoteCredito = new WP_Query( array( 
                    'post_type' => 'fatture', 
                    'post_status' => 'publish', 
                    'posts_per_page' => -1,
                    'meta_query' => array(
                        array(
                            'key' => 'fatturaStato',
                            'value' => 'Nota di credito',
                            'compare' => '='
                        )
                    )
                ) );
                $totaleNoteCredito = 0;
                $numNoteCredito = 0;
                
                if ( $the_queryNoteCredito->have_posts() ) {
                    while ( $the_queryNoteCredito->have_posts() ) {
                        $the_queryNoteCredito->the_post();
                        $fatturaImportoCustomEuro = get_post_meta($post->ID, 'fatturaImportoCustomEuro', true);
                        $fatturaImportoCustomCent = get_post_meta($post->ID, 'fatturaImportoCustomCent', true);
                        
                        if (!empty($fatturaImportoCustomEuro) || !empty($fatturaImportoCustomCent)) {
                            // Usa i valori custom se presenti
                            $euro = floatval($fatturaImportoCustomEuro);
                            $cent = floatval($fatturaImportoCustomCent);
                            $importoFattura = $euro + ($cent / 100);
                        } else {
                            // Altrimenti usa l'importo netto + 22% IVA
                            $fatturaImportoNetto = floatval(get_post_meta($post->ID, 'fatturaImportoNetto', true));
                            $importoFattura = $fatturaImportoNetto * 1.22; // Aggiunge 22% IVA
                        }
                        
                        $totaleNoteCredito += $importoFattura;
                        $numNoteCredito++;
                    }
                    wp_reset_postdata();
                }
                
                $totaleNoteCreditoFormatted = number_format($totaleNoteCredito, 2, ',', '.');
                
                // Box 6 - Fatture Residue (Emittibile o Non emittibile)
                $the_queryFattureResidue = new WP_Query( array( 
                    'post_type' => 'fatture', 
                    'post_status' => 'publish', 
                    'posts_per_page' => -1,
                    'meta_query' => array(
                        array(
                            'key' => 'fatturaStato',
                            'value' => array('Emittibile', 'Non emittibile'),
                            'compare' => 'IN'
                        )
                    )
                ) );
                $totaleFattureResidue = 0;
                $numFattureResidue = 0;
                
                if ( $the_queryFattureResidue->have_posts() ) {
                    while ( $the_queryFattureResidue->have_posts() ) {
                        $the_queryFattureResidue->the_post();
                        $fatturaImportoCustomEuro = get_post_meta($post->ID, 'fatturaImportoCustomEuro', true);
                        $fatturaImportoCustomCent = get_post_meta($post->ID, 'fatturaImportoCustomCent', true);
                        
                        if (!empty($fatturaImportoCustomEuro) || !empty($fatturaImportoCustomCent)) {
                            // Usa i valori custom se presenti
                            $euro = floatval($fatturaImportoCustomEuro);
                            $cent = floatval($fatturaImportoCustomCent);
                            $importoFattura = $euro + ($cent / 100);
                        } else {
                            // Altrimenti usa l'importo netto + 22% IVA
                            $fatturaImportoNetto = floatval(get_post_meta($post->ID, 'fatturaImportoNetto', true));
                            $importoFattura = $fatturaImportoNetto * 1.22; // Aggiunge 22% IVA
                        }
                        
                        $totaleFattureResidue += $importoFattura;
                        $numFattureResidue++;
                    }
                    wp_reset_postdata();
                }
                
                $totaleFattureResidueFormatted = number_format($totaleFattureResidue, 2, ',', '.');
                ?>
                
                <div class="row g-3">
                    <!-- Box 1 - Preventivi Emessi -->
                    <div class="col-12 col-md-6 col-xl-3">
                        <div class="bg-white p-3 rounded shadow-sm border-start border-5" style="border-color: #00BCD4 !important;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">PREVENTIVI EMESSI</div>
                                    <div class="fs-4 fw-bold" style="color: #00BCD4;"><?php echo $totalePreventiviFormatted; ?> €</div>
                                    <div class="small text-muted"><?php echo $numPreventivi; ?> preventivi</div>
                                </div>
                                <i class="ph-fill ph-file-text" style="font-size: 40px; color: #00BCD4; opacity: 0.3;"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Box 2 - Vendite -->
                    <div class="col-12 col-md-6 col-xl-3">
                        <div class="bg-white p-3 rounded shadow-sm border-start border-5" style="border-color: #0047B2 !important;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">VENDITE</div>
                                    <div class="fs-4 fw-bold" style="color: #0047B2;"><?php echo $totaleContrattiFormatted; ?> €</div>
                                    <div class="small text-muted"><?php echo $numContratti; ?> contratti</div>
                                </div>
                                <i class="ph-fill ph-handshake" style="font-size: 40px; color: #0047B2; opacity: 0.3;"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Box 3 - Fatture Emesse -->
                    <div class="col-12 col-md-6 col-xl-3">
                        <div class="bg-white p-3 rounded shadow-sm border-start border-5" style="border-color: #FF9417 !important;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">FATTURE EMESSE</div>
                                    <div class="fs-4 fw-bold" style="color: #FF9417;"><?php echo $totaleFattureFormatted; ?> €</div>
                                    <div class="small text-muted"><?php echo $numFatture; ?> fatture</div>
                                </div>
                                <i class="ph-fill ph-currency-circle-dollar" style="font-size: 40px; color: #FF9417; opacity: 0.3;"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Box 4 - Fatture Saldate -->
                    <div class="col-12 col-md-6 col-xl-3">
                        <div class="bg-white p-3 rounded shadow-sm border-start border-5" style="border-color: #61bb2d !important;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">FATTURE SALDATE</div>
                                    <div class="fs-4 fw-bold" style="color: #61bb2d;"><?php echo $totaleFattureSaldateFormatted; ?> €</div>
                                    <div class="small text-muted"><?php echo $numFattureSaldate; ?> fatture</div>
                                </div>
                                <i class="ph-fill ph-check-circle" style="font-size: 40px; color: #61bb2d; opacity: 0.3;"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Box 5 - Note di Credito -->
                    <div class="col-12 col-md-6 col-xl-3">
                        <div class="bg-white p-3 rounded shadow-sm border-start border-5" style="border-color: #bb2d3b !important;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">NOTE DI CREDITO</div>
                                    <div class="fs-4 fw-bold" style="color: #bb2d3b;"><?php echo $totaleNoteCreditoFormatted; ?> €</div>
                                    <div class="small text-muted"><?php echo $numNoteCredito; ?> note</div>
                                </div>
                                <i class="ph-fill ph-receipt" style="font-size: 40px; color: #bb2d3b; opacity: 0.3;"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Box 6 - Fatture Residue -->
                    <div class="col-12 col-md-6 col-xl-3">
                        <div class="bg-white p-3 rounded shadow-sm border-start border-5" style="border-color: #495057 !important;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-muted small">FATTURE RESIDUE</div>
                                    <div class="fs-4 fw-bold" style="color: #495057;"><?php echo $totaleFattureResidueFormatted; ?> €</div>
                                    <div class="small text-muted"><?php echo $numFattureResidue; ?> fatture</div>
                                </div>
                                <i class="ph-fill ph-clock" style="font-size: 40px; color: #495057; opacity: 0.3;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="elencoContratti" class="row">
            <?php
            //colori stati
            $nomeStati = ['Bozza','Emesso','Firmato','Iniziato','In essere','In scadenza','Disdetto','Rinnovato'];
            $bgColStati = ['#b9deff','#a07df2','#42d0c3','#fffa66','#ff7b00','#ff0000','#cccccc','#01c618'];
            $TxtColStati = ['#3c434a','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'];
            $elencoStatiFatture = ["Non saldata","Saldata parzialmente","Saldata","Nota di credito"];
            $elencoStatiFattureColori = ["#e60d0d","#ff892e","#61bb2d","#868686"];
            
            if ($ruolo == "administrator" || $ruolo == "amministrazione") {
                $the_queryContratti = new WP_Query( array( 'post_type' => 'contratti', 'post_status' => 'publish' ) );
            } else {
                if ($ruolo == "agente"){ ?>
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
                <?php } else {
                    $the_queryContratti = new WP_Query( array( 'post_type' => 'contratti', 'post_status' => 'publish','orderby' => 'meta_value','meta_key' => 'contrattoEmittente','meta_query' => array(array('key' => 'contrattoAutore','value' => $my_user_id ))) );
                }
            }
            
            if ( $the_queryContratti->have_posts() ) {
                $arrayImporti = array();
                $arrayPagati = array();
                $arrayResidui = array();
                ?>
                
                <!-- Header riepilogo sticky -->
                <div class='col-12 order-first mb-4 py-3 border-bottom border-2 border-light bg-white sticky-top' style='box-shadow: 0 2px 5px rgba(0,0,0,.25)'>
                    <div class='row'>
                        <div class='col-12 col-md-4'>
                            <div class='d-flex justify-content-center align-items-center'>
                                <h3 class='testo-blu text-center font-700'><small>TOTALE</small><br><span id="totaleVendite">0,00</span> €</h3>
                            </div>
                        </div>
                        <div class='col-12 col-md-4'>
                            <div class='d-flex justify-content-center align-items-center'>
                                <h3 class='testo-verde text-center font-700'><small>PAGATO</small><br><span id="pagatoVendite">0,00</span> €</h3>
                            </div>
                        </div>
                        <div class='col-12 col-md-4'>
                            <div class='d-flex justify-content-center align-items-center'>
                                <h3 class='testo-rosso text-center font-700'><small>RESIDUO</small><br><span id="residuoVendite">0,00</span> €</h3>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tabella contratti -->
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
                                    <th scope="col">PAGATO</th>
                                    <th scope="col">RESIDUO</th>
                                    <th scope="col">RATA</th>
                                    <th scope="col">STATO</th>
                                </tr>
                            </thead>
                            <tbody>
                <?php
                while ( $the_queryContratti->have_posts() ) {
                    $the_queryContratti->the_post();
                    $contrId = get_the_ID();
                    $contrattoTitolo = get_the_title();
                    $contrattoTotImponibile = get_post_meta($post->ID, 'contrattoTotImponibile', true);
                    $importoNettoDot = str_replace(",",".",$contrattoTotImponibile);
                    $importoNetto = number_format($importoNettoDot,2,".","");
                    $arrayImporti [] = $importoNetto;
                    $contrattoIva = get_post_meta($post->ID, 'contrattoIva', true);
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
                    $contrattoStato = get_post_meta($post->ID, 'contrattoStato', true);
                    
                    // Calcola numero rate
                    $numRateDot = $contrattoDurata / $contrattoFrequenza;
                    $numRateArray = explode (".",$numRateDot);
                    $numRate = $numRateArray[0];
                    $numRateResto = $contrattoDurata % $contrattoFrequenza;
                    if ($numRateResto>0) {
                        $numRate++;
                    }
                    
                    // Determina indice stato per colori
                    for ($stato=0; $stato <8;$stato++) {
                        if ($contrattoStato == $nomeStati[$stato]) {
                            $indexStato =$stato; 
                        }
                    }
                    
                    // Recupero rate del contratto
                    $the_queryRate = new WP_Query( array( 'post_type' => 'fatture', 'meta_key' => 'fatturaNum', 'orderby' => 'meta_value_num','order' => 'ASC','meta_query' => array(array('key' => 'fatturaContrRif', 'value' => $contrId)) ) );
                    $importoPagatoContrattoArray = array();
                    $fatturaNum = 0;
                    $fatturaStato = "";
                    if ( $the_queryRate->have_posts() ) {
                        while ( $the_queryRate->have_posts() ) {
                            $the_queryRate->the_post();
                            $rataId = get_the_ID();
                            $fatturaNum = get_post_meta($post->ID, 'fatturaNum', true);
                            $fatturaStato = get_post_meta($post->ID, 'fatturaStato', true);
                            $fatturaImportoNetto = get_post_meta($post->ID, 'fatturaImportoNetto', true);
                            $rataImportoNetto = str_replace(",",".",$fatturaImportoNetto);
                            $importoPagatoContrattoArray [] = $rataImportoNetto;
                        }
                    }
                    
                    // Colore pallina fattura
                    $colFattPallina="#ccc";
                    for ($colFatt =0; $colFatt<4; $colFatt++) {
                        if ($fatturaStato == $elencoStatiFatture[$colFatt]) {
                            $colFattPallina=$elencoStatiFattureColori[$colFatt];
                        }
                    }
                    
                    // recupera nome kliente
                    $the_queryklienti = new WP_Query( array( 'post_type' => 'klienti', 'page_id' => $contrattoCliente) );
                    if ( $the_queryklienti->have_posts() ) {
                        while ( $the_queryklienti->have_posts() ) {
                            $the_queryklienti->the_post();
                            $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                            $kliAziendaNome = get_post_meta($post->ID, 'kliAziendaNome', true);
                            $kliNome = get_post_meta($post->ID, 'kliNome', true);
                            $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                            if ($kliTipo == "privato") {
                                $cliente = "$kliNome $kliCognome";
                            } else {
                                if ($kliAziendaNome != "") {
                                    $cliente = "$kliAziendaNome";
                                } else {
                                    $cliente = "$kliNome $kliCognome";
                                }
                            }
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
                        $importoNettoIt = number_format($importoNetto,2,",",".");
                        $importoPagatoContratto = array_sum($importoPagatoContrattoArray);
                        $importoPagatoContrattoIt = number_format($importoPagatoContratto,2,",",".");
                        $arrayPagatiTotali [] = $importoPagatoContratto;
                        $residuoContratto = $importoNetto-$importoPagatoContratto;
                        $residuoContrattoIt = number_format($residuoContratto,2,",",".");
                        $arrayResidui [] = $residuoContratto;
                        
                        echo "<tr class='contratto'>";
                        echo "<td scope='row' class='datoNumAnno'>$contrattoNumero/$contrattoAnno</td>";
                        echo "<td class=''><a class='datoTitolo' href='/contratto?contr=$contrId'>$contrattoTitolo</a></td>";
                        echo "<td class=''><a class='datoEmittente' href='/gestisci-emittente?e=$contrattoEmittente'>$emittNome</a></td>";
                        echo "<td class=''><a class='datoCliente' href='/cliente?k=$contrattoCliente'>$cliente</a></td>";
                        echo "<td class=''>$contrDataIta<span class='datoData d-none'>$contrattoDataInizio</span></td>";
                        echo "<td class='datoImporto testo-blu'><strong>$importoNettoIt €</strong><br><small>(iva $contrattoIva €)</small></td>";
                        echo "<td class='datoPagato testo-verde'><strong>$importoPagatoContrattoIt €</strong></td>";
                        echo "<td class='datoResiduo testo-rosso'><strong>$residuoContrattoIt €</strong></td>";
                        echo "<td class='datoRata'><span class='px-2 text-center font-700 text-white' style='border-radius:50px 0 0 50px;background-color:$colFattPallina'>$fatturaNum</span><span class='px-2 text-center font-700 bg-secondary text-light' style='border-radius:0 50px 50px 0;'>$numRate</span></td>";
                        echo "<td class=''><div class='datoStato px-3 rounded-pill text-center' style='background-color:$bgColStati[$indexStato];color:$TxtColStati[$indexStato];width: fit-content;'>$nomeStati[$indexStato]</div></td>";
                        echo "</tr>";
                    }
                    $abilita=0;
                }
                wp_reset_postdata();
                
                // Calcola totali
                $totaleImporti = array_sum($arrayImporti);
                $totaleImportiIt = number_format($totaleImporti,2,",",".");
                $totPagati = array_sum($arrayPagatiTotali);
                $totPagatiIt = number_format($totPagati,2,",",".");
                $totResidui = array_sum($arrayResidui);
                $totResiduiIt = number_format($totResidui,2,",",".");
                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <script>
                // Aggiorna i totali nell'header sticky
                jQuery(document).ready(function() {
                    jQuery('#totaleVendite').text('<?php echo $totaleImportiIt; ?>');
                    jQuery('#pagatoVendite').text('<?php echo $totPagatiIt; ?>');
                    jQuery('#residuoVendite').text('<?php echo $totResiduiIt; ?>');
                });
                </script>
                
            <?php } else { ?>
                <div class="col-12">
                    <p>Non ci sono dati sulle vendite da analizzare. Scegli un contenuto dal menu.</p>
                </div>
            <?php } ?>
        </div>
    </div>
</div>


<?php } else { ?>
    <div class="wrap mt-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h3 class="text-center">Pagina riservata</h3>
                    <p class="text-center py-5"><a href="/wp-login.php" class="btn-brand text-uppercase">ACCEDI</a></p>
                </div>
            </div>
        </div>
    </div>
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