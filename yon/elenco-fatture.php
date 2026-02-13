<?php
/*Template name: elenco fatture*/
?>
<?php get_header();?>


<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0]; 
    // stati e colori
    $nomeStati = ['Bozza','Emesso','Firmato','Iniziato','In essere','In scadenza','Disdetto','Variato','Rinnovato'];
    $bgColStati = ['#b9deff','#a07df2','#42d0c3','#fffa66','#ff7b00','#ff0000','#cccccc','#00ff00','#01c618'];
    $TxtColStati = ['#3c434a','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'];
    // $elencoStatiFatture = ["Non saldata","Saldata parzialmente","Saldata","Nota di credito"];
    // $elencoStatiFattureColori = ["#ea3838","#ff9a42","#61bb2d","#0047B2"];
    $elencoStatiFatture = ["Non emittibile", "Emittibile", "Emessa", "Parzialmente saldata", "Saldata", "Nota di credito"];
    $elencoStatiFattureColori = ["#bdbdbd", "#e7cf00", "#980000", "#f06501", "#06b600", "#0097f4"];
    $fattColTot = count($elencoStatiFattureColori);

?>
<!-- <div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem"> -->
<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-0"><strong>Fatture</strong></h1>
                <div id="filtri" class="py-3">
                    <?php
                    // Calcolo statistiche fatture
                    
                    // Box 1 - Totale fatture (tutte)
                    $the_queryTutteFatture = new WP_Query( array( 
                        'post_type' => 'fatture', 
                        'post_status' => 'publish', 
                        'posts_per_page' => -1
                    ) );
                    $totaleFatture = 0;
                    $numFatture = 0;
                    
                    if ( $the_queryTutteFatture->have_posts() ) {
                        while ( $the_queryTutteFatture->have_posts() ) {
                            $the_queryTutteFatture->the_post();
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
                    
                    // Box 2 - Fatture Emesse
                    $the_queryFattureEmesse = new WP_Query( array( 
                        'post_type' => 'fatture', 
                        'post_status' => 'publish', 
                        'posts_per_page' => -1,
                        'meta_query' => array(
                            array(
                                'key' => 'fatturaStato',
                                'value' => 'Emessa',
                                'compare' => '='
                            )
                        )
                    ) );
                    $totaleFattureEmesse = 0;
                    $numFattureEmesse = 0;
                    
                    if ( $the_queryFattureEmesse->have_posts() ) {
                        while ( $the_queryFattureEmesse->have_posts() ) {
                            $the_queryFattureEmesse->the_post();
                            $fatturaImportoCustomEuro = get_post_meta($post->ID, 'fatturaImportoCustomEuro', true);
                            $fatturaImportoCustomCent = get_post_meta($post->ID, 'fatturaImportoCustomCent', true);
                            
                            if (!empty($fatturaImportoCustomEuro) || !empty($fatturaImportoCustomCent)) {
                                $euro = floatval($fatturaImportoCustomEuro);
                                $cent = floatval($fatturaImportoCustomCent);
                                $importoFattura = $euro + ($cent / 100);
                            } else {
                                $fatturaImportoNetto = floatval(get_post_meta($post->ID, 'fatturaImportoNetto', true));
                                $importoFattura = $fatturaImportoNetto * 1.22;
                            }
                            
                            $totaleFattureEmesse += $importoFattura;
                            $numFattureEmesse++;
                        }
                        wp_reset_postdata();
                    }
                    
                    // Box 3 - Fatture Saldate (solo completamente saldate)
                    $the_queryFattureSaldate = new WP_Query( array( 
                        'post_type' => 'fatture', 
                        'post_status' => 'publish', 
                        'posts_per_page' => -1,
                        'meta_query' => array(
                            array(
                                'key' => 'fatturaStato',
                                'value' => 'Saldata',
                                'compare' => '='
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
                                $euro = floatval($fatturaImportoCustomEuro);
                                $cent = floatval($fatturaImportoCustomCent);
                                $importoFattura = $euro + ($cent / 100);
                            } else {
                                $fatturaImportoNetto = floatval(get_post_meta($post->ID, 'fatturaImportoNetto', true));
                                $importoFattura = $fatturaImportoNetto * 1.22;
                            }
                            
                            $totaleFattureSaldate += $importoFattura;
                            $numFattureSaldate++;
                        }
                        wp_reset_postdata();
                    }
                    
                    // Box 4 - Fatture Emittibili
                    $the_queryFattureEmittibili = new WP_Query( array( 
                        'post_type' => 'fatture', 
                        'post_status' => 'publish', 
                        'posts_per_page' => -1,
                        'meta_query' => array(
                            array(
                                'key' => 'fatturaStato',
                                'value' => 'Emittibile',
                                'compare' => '='
                            )
                        )
                    ) );
                    $totaleFattureEmittibili = 0;
                    $numFattureEmittibili = 0;
                    
                    if ( $the_queryFattureEmittibili->have_posts() ) {
                        while ( $the_queryFattureEmittibili->have_posts() ) {
                            $the_queryFattureEmittibili->the_post();
                            $fatturaImportoCustomEuro = get_post_meta($post->ID, 'fatturaImportoCustomEuro', true);
                            $fatturaImportoCustomCent = get_post_meta($post->ID, 'fatturaImportoCustomCent', true);
                            
                            if (!empty($fatturaImportoCustomEuro) || !empty($fatturaImportoCustomCent)) {
                                $euro = floatval($fatturaImportoCustomEuro);
                                $cent = floatval($fatturaImportoCustomCent);
                                $importoFattura = $euro + ($cent / 100);
                            } else {
                                $fatturaImportoNetto = floatval(get_post_meta($post->ID, 'fatturaImportoNetto', true));
                                $importoFattura = $fatturaImportoNetto * 1.22;
                            }
                            
                            $totaleFattureEmittibili += $importoFattura;
                            $numFattureEmittibili++;
                        }
                        wp_reset_postdata();
                    }
                    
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
                                $euro = floatval($fatturaImportoCustomEuro);
                                $cent = floatval($fatturaImportoCustomCent);
                                $importoFattura = $euro + ($cent / 100);
                            } else {
                                $fatturaImportoNetto = floatval(get_post_meta($post->ID, 'fatturaImportoNetto', true));
                                $importoFattura = $fatturaImportoNetto * 1.22;
                            }
                            
                            $totaleNoteCredito += $importoFattura;
                            $numNoteCredito++;
                        }
                        wp_reset_postdata();
                    }
                    
                    // Box 6 - Fatture Parzialmente Saldate
                    $the_queryFattureParzialmenteSaldate = new WP_Query( array( 
                        'post_type' => 'fatture', 
                        'post_status' => 'publish', 
                        'posts_per_page' => -1,
                        'meta_query' => array(
                            array(
                                'key' => 'fatturaStato',
                                'value' => 'Parzialmente saldata',
                                'compare' => '='
                            )
                        )
                    ) );
                    $totaleFattureParzialmenteSaldate = 0;
                    $numFattureParzialmenteSaldate = 0;
                    
                    if ( $the_queryFattureParzialmenteSaldate->have_posts() ) {
                        while ( $the_queryFattureParzialmenteSaldate->have_posts() ) {
                            $the_queryFattureParzialmenteSaldate->the_post();
                            $fatturaImportoCustomEuro = get_post_meta($post->ID, 'fatturaImportoCustomEuro', true);
                            $fatturaImportoCustomCent = get_post_meta($post->ID, 'fatturaImportoCustomCent', true);
                            
                            if (!empty($fatturaImportoCustomEuro) || !empty($fatturaImportoCustomCent)) {
                                $euro = floatval($fatturaImportoCustomEuro);
                                $cent = floatval($fatturaImportoCustomCent);
                                $importoFattura = $euro + ($cent / 100);
                            } else {
                                $fatturaImportoNetto = floatval(get_post_meta($post->ID, 'fatturaImportoNetto', true));
                                $importoFattura = $fatturaImportoNetto * 1.22;
                            }
                            
                            $totaleFattureParzialmenteSaldate += $importoFattura;
                            $numFattureParzialmenteSaldate++;
                        }
                        wp_reset_postdata();
                    }
                    
                    // Formatta i valori
                    $totaleFattureFormatted = number_format($totaleFatture, 2, ',', '.');
                    $totaleFattureEmesseFormatted = number_format($totaleFattureEmesse, 2, ',', '.');
                    $totaleFattureSaldateFormatted = number_format($totaleFattureSaldate, 2, ',', '.');
                    $totaleFattureEmittibiliFormatted = number_format($totaleFattureEmittibili, 2, ',', '.');
                    $totaleNoteCreditoFormatted = number_format($totaleNoteCredito, 2, ',', '.');
                    $totaleFattureParzialmenteSaldateFormatted = number_format($totaleFattureParzialmenteSaldate, 2, ',', '.');
                    ?>
                    
                    <div class="row g-3 mb-3">
                        <!-- Box 1 - Totale -->
                        <div class="col-12 col-md-6 col-xl-2">
                            <div class="bg-white p-3 rounded shadow-sm border-start border-5" style="border-color: #0047B2 !important;">
                                <div class="text-muted small">TOTALE</div>
                                <div class="fs-5 fw-bold" style="color: #0047B2;"><?php echo $totaleFattureFormatted; ?> €</div>
                                <div class="small text-muted"><?php echo $numFatture; ?> fatture</div>
                            </div>
                        </div>
                        
                        <!-- Box 2 - Emittibili -->
                        <div class="col-12 col-md-6 col-xl-2">
                            <div class="bg-white p-3 rounded shadow-sm border-start border-5" style="border-color: #e7cf00 !important;">
                                <div class="text-muted small">EMITTIBILI</div>
                                <div class="fs-5 fw-bold" style="color: #e7cf00;"><?php echo $totaleFattureEmittibiliFormatted; ?> €</div>
                                <div class="small text-muted"><?php echo $numFattureEmittibili; ?> fatture</div>
                            </div>
                        </div>
                        
                        <!-- Box 3 - Emesse -->
                        <div class="col-12 col-md-6 col-xl-2">
                            <div class="bg-white p-3 rounded shadow-sm border-start border-5" style="border-color: #980000 !important;">
                                <div class="text-muted small">EMESSE</div>
                                <div class="fs-5 fw-bold" style="color: #980000;"><?php echo $totaleFattureEmesseFormatted; ?> €</div>
                                <div class="small text-muted"><?php echo $numFattureEmesse; ?> fatture</div>
                            </div>
                        </div>
                        
                        <!-- Box 4 - Saldate -->
                        <div class="col-12 col-md-6 col-xl-2">
                            <div class="bg-white p-3 rounded shadow-sm border-start border-5" style="border-color: #06b600 !important;">
                                <div class="text-muted small">SALDATE</div>
                                <div class="fs-5 fw-bold" style="color: #06b600;"><?php echo $totaleFattureSaldateFormatted; ?> €</div>
                                <div class="small text-muted"><?php echo $numFattureSaldate; ?> fatture</div>
                            </div>
                        </div>
                        
                        <!-- Box 5 - Parzialmente Saldate -->
                        <div class="col-12 col-md-6 col-xl-2">
                            <div class="bg-white p-3 rounded shadow-sm border-start border-5" style="border-color: #f06501 !important;">
                                <div class="text-muted small">PARZIALMENTE SALDATE</div>
                                <div class="fs-5 fw-bold" style="color: #f06501;"><?php echo $totaleFattureParzialmenteSaldateFormatted; ?> €</div>
                                <div class="small text-muted"><?php echo $numFattureParzialmenteSaldate; ?> fatture</div>
                            </div>
                        </div>
                        
                        <!-- Box 6 - Note di Credito -->
                        <div class="col-12 col-md-6 col-xl-2">
                            <div class="bg-white p-3 rounded shadow-sm border-start border-5" style="border-color: #0097f4 !important;">
                                <div class="text-muted small">NOTE DI CREDITO</div>
                                <div class="fs-5 fw-bold" style="color: #0097f4;"><?php echo $totaleNoteCreditoFormatted; ?> €</div>
                                <div class="small text-muted"><?php echo $numNoteCredito; ?> note</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Grafico timeline fatture -->
                    <div class="row g-3 mt-3">
                        <div class="col-12">
                            <div class="bg-white p-4 rounded shadow-sm">
                                <h5 class="mb-3">Timeline Fatture</h5>
                                <div style="overflow-x: auto; overflow-y: hidden;">
                                    <div style="position: relative; height: 600px; min-width: 100%;">
                                        <canvas id="graficoFatture"></canvas>
                                    </div>
                                </div>
                                <div id="messaggioGraficoFatture" class="text-center py-5 d-none">
                                    <i class="ph ph-warning-circle" style="font-size: 48px; color: #FF9417;"></i>
                                    <p class="mt-3 mb-0">Nessuna fattura da visualizzare</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <p>LEGENDA:<br>
                <!-- <i class='ph-fill ph-number-circle-one' style='font-size:24px;color:#bdbdbd'></i>=<em>Non emessa</em>;  -->
                    <?php 
                    for ($leg=0; $leg<6;$leg++) {
                        echo "<i class='ph-fill ph-number-circle-one' style='font-size:24px;color:$elencoStatiFattureColori[$leg]'></i>=<em>$elencoStatiFatture[$leg]</em>; ";
                    }
                    ?>
                </p>
            </div>
            
            <!-- INIZIO FILTRI JS -->
            <div id="filtriJS" class="col-12">
                <div class="mx-2 mb-3 border-bottom d-flex justify-content-start align-items-center flex-wrap font-14 pb-3">
                    <i class="ph ph-magnifying-glass me-3 font-20"></i>
                    
                    <!-- Numero e Anno Contratto -->
                    <div class="form-group me-3 mb-3 mb-md-0 font-14">
                        <input id="numAnnoContrFatt" name="numAnnoContrFatt" type="text" class="form-control font-14" placeholder="Num/Anno Contratto..." onkeyup="cercaCerca('#numAnnoContrFatt', '.fattura-row', '.datoNumAnnoContr')">
                    </div>
                    
                    <!-- Stato Fattura -->
                    <div class="form-group me-3 mb-3 mb-md-0">
                        <select id="elencoStatiFatt" class="form-select font-14" onchange="cercaCerca('#elencoStatiFatt', '.fattura-row', '.datoStatoFatt')">
                            <option value="">Stato...</option>
                            <?php 
                            foreach ($nomeStati as $stato) {
                                echo "<option value='$stato'>$stato</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <!-- Data Inizio -->
                    <div class="form-group me-3 mb-3 mb-md-0 d-flex justify-content-start align-items-center">
                        <p class='me-2 mb-0'>dal:</p>
                        <input type="date" class="form-control font-14" value="" id="dataDaFatt" name="dataDaFatt" onchange="cercaPerData('#dataDaFatt', '#dataAlFatt', '.fattura-row', '.datoDataFatt')">
                    </div>
                    
                    <!-- Data Fine -->
                    <div class="form-group me-3 mb-3 mb-md-0 d-flex justify-content-start align-items-center">
                        <p class='me-2 mb-0'>al:</p>
                        <input type="date" class="form-control font-14" value="" id="dataAlFatt" name="dataAlFatt" onchange="cercaPerData('#dataDaFatt', '#dataAlFatt', '.fattura-row', '.datoDataFatt')">
                    </div>
                    
                    <!-- Azienda Emittente -->
                    <div class="form-group me-3 mb-3 mb-md-0">
                        <select id="elencoEmittentiFatt" class="form-select font-14" onchange="cercaCerca('#elencoEmittentiFatt', '.fattura-row', '.datoEmittente')">
                            <option value="">Emittente...</option>
                            <?php 
                            $the_queryEmittenti = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish' ) );
                            if ( $the_queryEmittenti->have_posts() ) {
                                while ( $the_queryEmittenti->have_posts() ) {
                                    $the_queryEmittenti->the_post();
                                    $emittId = get_the_ID();
                                    $emittNome = get_post_meta($post->ID, 'emittNome', true);
                                    echo "<option value='$emittNome'>$emittNome</option>";
                                }
                            }
                            wp_reset_postdata();
                            ?>
                        </select>
                    </div>
                    
                    <!-- Cliente -->
                    <div class="form-group me-3 mb-3 mb-md-0">
                        <select id="elencoClientiFatt" class="form-select font-14" onchange="cercaCerca('#elencoClientiFatt', '.fattura-row', '.datoCliente')">
                            <option value="">Cliente...</option>
                            <?php 
                            $the_queryClienti = new WP_Query( array( 'post_type' => 'klienti', 'post_status' => 'publish' ) );
                            if ( $the_queryClienti->have_posts() ) {
                                while ( $the_queryClienti->have_posts() ) {
                                    $the_queryClienti->the_post();
                                    $kliId = get_the_ID();
                                    $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                                    if ($kliTipo == "privato") {
                                        $kliNome = get_post_meta($post->ID, 'kliNome', true);
                                        $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                                        $clienteNome = "$kliNome $kliCognome";
                                    } else {
                                        $clienteNome = get_post_meta($post->ID, 'kliAziendaNome', true);
                                    }
                                    echo "<option value='$clienteNome'>$clienteNome</option>";
                                }
                            }
                            wp_reset_postdata();
                            ?>
                        </select>
                    </div>
                    
                    <!-- Bottone Reset Filtri -->
                    <button title="Pulisci i filtri" id="resetFiltriFatt" type="button" class="me-3 bottoncino-arancione">
                        <i class="ph ph-arrows-clockwise"></i>
                    </button>
                </div>
            </div>
            <!-- FINE FILTRI JS -->
            
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-striped font-14">
                        <thead>
                            <tr id='elenco_emitt'>
                                <td>CONTRATTO</td>
                                <td>STATO</td>
                                <td>IMPORTO</td>
                                <td>PAGATO</td>
                                <td>RESIDUO</td>
                                <td>INIZIO</td>
                                <td>RATE</td>
                                <td>FINE</td>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $the_queryContr = new WP_Query( array( 'post_type' => 'contratti', 'post_status' => 'publish', 'orderby' => 'meta_value', 'meta_key' => 'contrattoDataInizio') );
                            if ( $the_queryContr->have_posts() ) {
                                while ( $the_queryContr->have_posts() ) {
                                    $the_queryContr->the_post();
                                    $contrId = get_the_ID();
                                    $contrattoNumero = get_post_meta($post->ID, 'contrattoNumero', true);
                                    $contrattoAnno = get_post_meta($post->ID, 'contrattoAnno', true);
                                    $contrattoCliente = get_post_meta($post->ID, 'contrattoCliente', true);
                                    $contrattoEmittente = get_post_meta($post->ID, 'contrattoEmittente', true);
                                    $contrattoDataInizio = get_post_meta($post->ID, 'contrattoDataInizio', true);
                                    $contrattoDurata = get_post_meta($post->ID, 'contrattoDurata', true);
                                    $contrattoFrequenza = get_post_meta($post->ID, 'contrattoFrequenza', true);
                                    $contrattoModPagamento = get_post_meta($post->ID, 'contrattoModPagamento', true);
                                    $contrattoElencoIdProdotti = get_post_meta($post->ID, 'contrattoElencoIdProdotti', true);
                                    $contrattoElencoQtaProdotti = get_post_meta($post->ID, 'contrattoElencoQtaProdotti', true);
                                    $contrattoStato = get_post_meta($post->ID, 'contrattoStato', true);
                                    $contrattoPrevRif = get_post_meta($post->ID, 'contrattoPrevRif', true);
                                    $contrattoRinnovo = get_post_meta($post->ID, 'contrattoRinnovo', true);
                                    $contrattoAutore = get_post_meta($post->ID, 'contrattoAutore', true);
                                    $contrattoTotImponibile = get_post_meta($post->ID, 'contrattoTotImponibile', true);
                                    $contrattoIva = get_post_meta($post->ID, 'contrattoIva', true);
                                    $contrattoMeseUT = get_post_meta($post->ID, 'contrattoMeseUT', true);
                                    $contrElencoAddon = get_post_meta($post->ID, 'contrElencoAddon', true);
                                    $contrElencoAddonRataPartenza = get_post_meta($post->ID, 'contrElencoAddonRataPartenza', true);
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
                                    // INIZIO CARICAMENTO EVENTUALI FATTURE
                                    $numFatt = 0;
                                    $statiFatt = [];
                                    $idFatt = [];
                                    $importiFatt = [];
                                    $the_queryFatture = new WP_Query( array( 'post_type' => 'fatture','meta_query' => array(array('key' =>'fatturaContrRif','value' => $contrId)),'orderby'=>'meta_value_num','meta_key'=>'fatturaNum','order' =>'ASC') );
                                    if ( $the_queryFatture->have_posts() ) {
                                        while ( $the_queryFatture->have_posts() ) {
                                            $the_queryFatture->the_post();
                                            $fatturaStato = get_post_meta($post->ID, 'fatturaStato', true);
                                            $fatturaImportoNetto = get_post_meta($post->ID, 'fatturaImportoNetto', true);
                                            $fatturaImportoNettoDot = str_replace(",",".",$fatturaImportoNetto);
                                            $statiFatt[] = $fatturaStato;
                                            $fattID = get_the_ID();
                                            // echo $fattID;
                                            $idFatt[] = $fattID;
                                            if ($fatturaStato == "Saldata") {
                                                $importiFatt[] = $fatturaImportoNettoDot;
                                            }
                                            $numFatt++;

                                        }
                                    }
                                    $rateRest = $numRate- $numFatt;
                                    // echo "Fatt emesse: $numFatt / Rate restanti: $rateRest";
                                    // INIZIO CARICAMENTO EMITTENTI
                                    $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti', 'page_id' => $contrattoEmittente) );
                                    if ( $the_queryEmitt->have_posts() ) {
                                        while ( $the_queryEmitt->have_posts() ) {
                                            $the_queryEmitt->the_post();
                                            $emitt = get_the_title();
                                        }
                                    }
                                    // FINE CARICAMENTO EMITTENTI
                                    // INIZIO CARICAMENTO CLIENTE
                                    $the_queryCliente = new WP_Query( array( 'post_type' => 'klienti', 'page_id' => $contrattoCliente) );
                                    if ( $the_queryCliente->have_posts() ) {
                                        while ( $the_queryCliente->have_posts() ) {
                                            $the_queryCliente->the_post();
                                            $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                                            if ($kliTipo == "privato") {
                                                $kliNome = get_post_meta($post->ID, 'kliNome', true);
                                                $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                                                $cliente = "$kliNome $kliCognome";
                                            } else {
                                                $cliente = get_post_meta($post->ID, 'kliAziendaNome', true);
                                            }
                                        }
                                    }
                                    // FINE CARICAMENTO CLIENTE
                                    // INIZIO CARICAMENTO PREVENTIVI 
                                    $the_queryPrev = new WP_Query( array( 'post_type' => 'preventivi', 'post_status' => 'publish', 'page_id' => $contrattoPrevRif) );
                                    if ( $the_queryPrev->have_posts() ) {
                                        while ( $the_queryPrev->have_posts() ) {
                                            $the_queryPrev->the_post();
                                        }
                                    }
                                    // FINE CARICAMENTO PREVENTIVI 
                                    echo "<tr class='fattura-row'>";
                                    // calcolo importo
                                    echo "<td class='datoNumAnnoContr'><a href='".home_url()."/contratto?contr=$contrId'>N. $contrattoNumero/$contrattoAnno</a><br><span class='datoEmittente'>Da: $emitt</span><br><span class='datoCliente'>A: <strong>$cliente</strong></span></td>";
                                    echo "<td><div class='datoStatoFatt px-3 rounded-pill text-center' style='background-color:$bgColStati[$indexStato];color:$TxtColStati[$indexStato];width: fit-content;'>$nomeStati[$indexStato]</div></td>";
                                    echo "<td>$contrattoTotImponibile € (+iva)</td>";
                                    // calcola il pagato
                                    $pagato = 0;
                                    foreach ($importiFatt as $importo) {
                                        $pagato = $pagato+$importo;
                                    }
                                    $pagatoVirgola = str_replace(".",",",$pagato);
                                    if ($pagato && $pagato>0) {
                                        $colPagato = "#61bb2d";
                                    } else {
                                        $colPagato = "#000";
                                    }
                                    echo "<td style='color:$colPagato'>$pagatoVirgola € (+ iva)</td>";
                                    // calcolo residuo
                                    $contrattoTotImponibileDot = str_replace(",",".",$contrattoTotImponibile);
                                    $residuo = $contrattoTotImponibileDot - $pagato;
                                    $residuoVirgola = str_replace(".",",",$residuo);
                                    if ($residuo && $residuo>0) {
                                        $colResiduo = "#ea3838";
                                    } else {
                                        $colResiduo = "#000";
                                    }
                                    echo "<td style='color:$colResiduo'>$residuoVirgola € (+ iva)</td>";
                                    // FORMATTO DATA INIZIO
                                    $contrattoDataInizioArray = explode("-",$contrattoDataInizio);
                                    $contrattoDataInizioIta = $contrattoDataInizioArray[2]."/".$contrattoDataInizioArray[1]."/".$contrattoDataInizioArray[0];
                                    // FORMATTO DATA FINE
                                    $dataFineCalc = strtotime($contrattoDataInizio."+".$contrattoDurata." Months");
                                    $dataFine = date("d/m/Y", $dataFineCalc);
                                    echo "<td class='datoDataFatt'><i class='ph-fill ph-flag'></i> $contrattoDataInizioIta</td>";
                                    echo "<td>";
                                    echo "<div class='d-flex'>";
                                    for($rata =1;$rata<=$numFatt;$rata++) {
                                        $stat = $rata-1;
                                        // echo "<div class='float-left'>$rata $statiFatt[$stat]</div>";
                                        for ($fattCol = 0; $fattCol<$fattColTot;$fattCol++) {
                                            if ($statiFatt[$stat] == $elencoStatiFatture[$fattCol]) {
                                                $coloreFatt = $elencoStatiFattureColori[$fattCol];
                                                // echo $coloreFatt;
                                                // echo "statoFattura: $statiFatt[$stat]";
                                            }
                                        }
                                        echo "<a href='".home_url()."/fattura/?fatt=$idFatt[$stat]' class='text-white rounded-circle d-flex justify-content-center align-items-center me-2' style='background-color:$coloreFatt;width:36px;height:36px'>$rata</a>";
                                    }
                                    // $rateManc = $numRate-$numFatt;
                                    // echo $rateManc;
                                    $rataPart = $numFatt+1;
                                    // echo $rataPart;
                                    for($rata =$rataPart;$rata<=$numRate;$rata++) {
                                        echo "<div class='text-white rounded-circle d-flex justify-content-center align-items-center font-700 me-2' style='width:36px;height:36px;background-color:#e3e3e3'>$rata</div>";
                                    }
                                    echo "</div>";
                                    echo "</td>";
                                    echo "<td><i class='ph-fill ph-prohibit'></i> $dataFine</td>";
                                    echo "</tr>";
                                }
                            }
                            $numFatt = 0;
                            $importiFatt =0;
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
console.log('*** SCRIPT TAG INIZIA ***');
// Recupera i dati delle fatture per il grafico
<?php
echo "console.log('*** BLOCCO PHP ESEGUITO ***');\n";
// Query per recuperare tutte le fatture
$the_queryFattureGrafico = new WP_Query( array( 
    'post_type' => 'fatture', 
    'post_status' => 'publish',
    'posts_per_page' => -1
) );

echo "console.log('Query eseguita, posts trovati: " . $the_queryFattureGrafico->post_count . "');\n";

$datiFatture = array();
$fatturePerContratto = array();
$dataMinima = null;
$dataMassima = null;

if ( $the_queryFattureGrafico->have_posts() ) {
    $contatoreProcessate = 0;
    while ( $the_queryFattureGrafico->have_posts() ) {
        $the_queryFattureGrafico->the_post();
        $contatoreProcessate++;
        
        $fatturaId = get_the_ID();
        $fatturaNum = get_post_meta($post->ID, 'fatturaNum', true);
        $fatturaAnno = get_post_meta($post->ID, 'fatturaAnno', true);
        $fatturaData = get_post_meta($post->ID, 'fatturaData', true);
        $fatturaDataEmissione = get_post_meta($post->ID, 'fatturaDataEmissione', true);
        $fatturaStato = get_post_meta($post->ID, 'fatturaStato', true);
        $fatturaContrRif = get_post_meta($post->ID, 'fatturaContrRif', true);
        $fatturaImportoCustomEuro = get_post_meta($post->ID, 'fatturaImportoCustomEuro', true);
        $fatturaImportoCustomCent = get_post_meta($post->ID, 'fatturaImportoCustomCent', true);
        
        // Usa fatturaData se presente, altrimenti fatturaDataEmissione, altrimenti la data di oggi
        if (!$fatturaData && $fatturaDataEmissione) {
            $fatturaData = $fatturaDataEmissione;
        }
        
        echo "console.log('Fattura #" . $contatoreProcessate . " - ID: " . $fatturaId . ", Data: " . ($fatturaData ? $fatturaData : 'VUOTA') . ", DataEmissione: " . ($fatturaDataEmissione ? $fatturaDataEmissione : 'VUOTA') . ", ContrRif: " . ($fatturaContrRif ? $fatturaContrRif : 'VUOTO') . "');\n";
        
        if (!empty($fatturaImportoCustomEuro) || !empty($fatturaImportoCustomCent)) {
            $euro = floatval($fatturaImportoCustomEuro);
            $cent = floatval($fatturaImportoCustomCent);
            $importoFattura = $euro + ($cent / 100);
        } else {
            $fatturaImportoNetto = floatval(get_post_meta($post->ID, 'fatturaImportoNetto', true));
            $importoFattura = $fatturaImportoNetto;
        }
        
        // Trova colore in base allo stato
        $coloreFattura = '#bdbdbd'; // default
        for ($i = 0; $i < count($elencoStatiFatture); $i++) {
            if ($fatturaStato == $elencoStatiFatture[$i]) {
                $coloreFattura = $elencoStatiFattureColori[$i];
                break;
            }
        }
        
        // Recupera info contratto direttamente usando l'ID
        $contrattoTitolo = '';
        $nomeCliente = '';
        $nomeEmittente = '';
        $contrattoDataInizio = '';
        $contrattoFrequenza = 1;
        
        if ($fatturaContrRif) {
            // Usa direttamente l'ID del contratto senza WP_Query
            $contrattoNumero = get_post_meta($fatturaContrRif, 'contrattoNumero', true);
            $contrattoAnno = get_post_meta($fatturaContrRif, 'contrattoAnno', true);
            $contrattoCliente = get_post_meta($fatturaContrRif, 'contrattoCliente', true);
            $contrattoEmittente = get_post_meta($fatturaContrRif, 'contrattoEmittente', true);
            $contrattoDataInizio = get_post_meta($fatturaContrRif, 'contrattoDataInizio', true);
            $contrattoFrequenza = get_post_meta($fatturaContrRif, 'contrattoFrequenza', true);
            $contrattoTitolo = $contrattoNumero . '/' . $contrattoAnno;
            
            // Recupera nome cliente
            if ($contrattoCliente) {
                $kliTipo = get_post_meta($contrattoCliente, 'kliTipo', true);
                $kliAziendaNome = get_post_meta($contrattoCliente, 'kliAziendaNome', true);
                $kliNome = get_post_meta($contrattoCliente, 'kliNome', true);
                $kliCognome = get_post_meta($contrattoCliente, 'kliCognome', true);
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
            
            // Recupera nome emittente
            if ($contrattoEmittente) {
                $nomeEmittente = get_post_meta($contrattoEmittente, 'emittNome', true);
            }
        }
        
        echo "console.log('Controllo calcolo - FatturaData: " . ($fatturaData ? 'presente' : 'vuota') . ", ContrattoDataInizio: " . ($contrattoDataInizio ? $contrattoDataInizio : 'VUOTO') . ", FatturaNum: " . ($fatturaNum ? $fatturaNum : 'VUOTO') . "');\n";
        
        // Se la data è vuota, calcolala in base al contratto
        if (!$fatturaData && $contrattoDataInizio && $fatturaNum) {
            // Calcola la data: contrattoDataInizio + (1 mese × fatturaNum)
            $mesiDaAggiungere = $fatturaNum * 1;
            $timestampDataFattura = strtotime("+$mesiDaAggiungere months", strtotime($contrattoDataInizio));
            $fatturaData = date('Y-m-d', $timestampDataFattura);
            echo "console.log('✓ Data calcolata per fattura #" . $fatturaNum . ": " . $fatturaData . " (data inizio: " . $contrattoDataInizio . " + " . $mesiDaAggiungere . " mesi)');\n";
        } else {
            echo "console.log('✗ Calcolo NON eseguito - fatturaData già presente: " . ($fatturaData ? 'SI' : 'NO') . "');\n";
        }
        
        // Aggiorna data minima e massima
        if ($fatturaData && $fatturaContrRif) {
            if ($dataMinima === null || strtotime($fatturaData) < strtotime($dataMinima)) {
                $dataMinima = $fatturaData;
            }
            if ($dataMassima === null || strtotime($fatturaData) > strtotime($dataMassima)) {
                $dataMassima = $fatturaData;
            }
            
            $labelFattura = 'F.' . $fatturaNum . '/' . $fatturaAnno . ' - ' . $contrattoTitolo;
            
            $datiFatture[] = array(
                'id' => $fatturaId,
                'numero' => $fatturaNum,
                'anno' => $fatturaAnno,
                'label' => $labelFattura,
                'data' => $fatturaData,
                'stato' => $fatturaStato,
                'colore' => $coloreFattura,
                'importo' => $importoFattura,
                'contratto' => $contrattoTitolo,
                'contrattoId' => $fatturaContrRif,
                'cliente' => $nomeCliente,
                'emittente' => $nomeEmittente
            );
            
            // Raggruppa per contratto
            if (!isset($fatturePerContratto[$fatturaContrRif])) {
                $fatturePerContratto[$fatturaContrRif] = array(
                    'titolo' => $contrattoTitolo,
                    'fatture' => array()
                );
            }
            $fatturePerContratto[$fatturaContrRif]['fatture'][] = end($datiFatture);
        }
    }
    wp_reset_postdata();
}

// Aggiungi fatture previste per ogni contratto
echo "console.log('Aggiunta fatture previste...');\n";
$the_queryTuttiContratti = new WP_Query( array( 
    'post_type' => 'contratti', 
    'post_status' => 'publish',
    'posts_per_page' => -1
) );

if ( $the_queryTuttiContratti->have_posts() ) {
    while ( $the_queryTuttiContratti->have_posts() ) {
        $the_queryTuttiContratti->the_post();
        
        $contrId = get_the_ID();
        $contrattoNumero = get_post_meta($contrId, 'contrattoNumero', true);
        $contrattoAnno = get_post_meta($contrId, 'contrattoAnno', true);
        $contrattoDataInizio = get_post_meta($contrId, 'contrattoDataInizio', true);
        $contrattoDurata = get_post_meta($contrId, 'contrattoDurata', true);
        $contrattoFrequenza = get_post_meta($contrId, 'contrattoFrequenza', true);
        $contrattoCliente = get_post_meta($contrId, 'contrattoCliente', true);
        $contrattoEmittente = get_post_meta($contrId, 'contrattoEmittente', true);
        
        if (!$contrattoDataInizio || !$contrattoDurata || !$contrattoFrequenza || $contrattoFrequenza == 0) {
            continue;
        }
        
        // Calcola numero totale di fatture previste
        $numFatturePreviste = ceil($contrattoDurata / $contrattoFrequenza);
        
        // Trova quale è l'ultima fattura esistente per questo contratto
        $ultimaFatturaEsistente = 0;
        if (isset($fatturePerContratto[$contrId]) && isset($fatturePerContratto[$contrId]['fatture'])) {
            foreach ($fatturePerContratto[$contrId]['fatture'] as $fatt) {
                if ($fatt['numero'] > $ultimaFatturaEsistente) {
                    $ultimaFatturaEsistente = $fatt['numero'];
                }
            }
        }
        
        $contrattoTitolo = $contrattoNumero . '/' . $contrattoAnno;
        
        // Calcola importo previsto per rata
        $contrattoTotImponibile = get_post_meta($contrId, 'contrattoTotImponibile', true);
        $importoNettoDot = str_replace(",", ".", $contrattoTotImponibile);
        $importoNetto = floatval($importoNettoDot);
        $importoPrevitoPerFattura = $numFatturePreviste > 0 ? $importoNetto / $numFatturePreviste : 0;
        
        // Recupera nome cliente
        $nomeCliente = '';
        if ($contrattoCliente) {
            $kliTipo = get_post_meta($contrattoCliente, 'kliTipo', true);
            $kliAziendaNome = get_post_meta($contrattoCliente, 'kliAziendaNome', true);
            $kliNome = get_post_meta($contrattoCliente, 'kliNome', true);
            $kliCognome = get_post_meta($contrattoCliente, 'kliCognome', true);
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
        
        // Recupera nome emittente
        $nomeEmittente = '';
        if ($contrattoEmittente) {
            $nomeEmittente = get_post_meta($contrattoEmittente, 'emittNome', true);
        }
        
        // Aggiungi le fatture previste mancanti
        for ($numFatt = 1; $numFatt <= $numFatturePreviste; $numFatt++) {
            // Verifica se questa fattura esiste già
            $fatturaEsiste = false;
            if (isset($fatturePerContratto[$contrId]) && isset($fatturePerContratto[$contrId]['fatture'])) {
                foreach ($fatturePerContratto[$contrId]['fatture'] as $fatt) {
                    if ($fatt['numero'] == $numFatt) {
                        $fatturaEsiste = true;
                        break;
                    }
                }
            }
            
            // Se la fattura non esiste, creala come "prevista"
            if (!$fatturaEsiste) {
                // Calcola la data: contrattoDataInizio + (1 mese × numFatt)
                $mesiDaAggiungere = $numFatt * 1;
                $timestampDataFattura = strtotime("+$mesiDaAggiungere months", strtotime($contrattoDataInizio));
                $fatturaDataPrevista = date('Y-m-d', $timestampDataFattura);
                
                // Aggiorna data minima e massima
                if ($dataMinima === null || strtotime($fatturaDataPrevista) < strtotime($dataMinima)) {
                    $dataMinima = $fatturaDataPrevista;
                }
                if ($dataMassima === null || strtotime($fatturaDataPrevista) > strtotime($dataMassima)) {
                    $dataMassima = $fatturaDataPrevista;
                }
                
                $labelFattura = 'F.' . $numFatt . '/' . $contrattoAnno . ' - ' . $contrattoTitolo . ' (prevista)';
                
                $fatturaPrevista = array(
                    'id' => null,
                    'numero' => $numFatt,
                    'anno' => $contrattoAnno,
                    'label' => $labelFattura,
                    'data' => $fatturaDataPrevista,
                    'stato' => 'Prevista',
                    'colore' => '#cccccc',
                    'importo' => $importoPrevitoPerFattura,
                    'contratto' => $contrattoTitolo,
                    'contrattoId' => $contrId,
                    'cliente' => $nomeCliente,
                    'emittente' => $nomeEmittente,
                    'prevista' => true
                );
                
                $datiFatture[] = $fatturaPrevista;
                
                // Raggruppa per contratto
                if (!isset($fatturePerContratto[$contrId])) {
                    $fatturePerContratto[$contrId] = array(
                        'titolo' => $contrattoTitolo,
                        'fatture' => array()
                    );
                }
                $fatturePerContratto[$contrId]['fatture'][] = $fatturaPrevista;
            }
        }
    }
    wp_reset_postdata();
}

// Converti i dati PHP in JavaScript
$jsonDatiFatture = json_encode($datiFatture, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$jsonFatturePerContratto = json_encode($fatturePerContratto, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

echo "console.log('Generazione variabili JavaScript...');\n";
echo "window.datiFatture = " . $jsonDatiFatture . ";\n";
echo "window.fatturePerContratto = " . $jsonFatturePerContratto . ";\n";
echo "window.dataMinima = " . json_encode($dataMinima) . ";\n";
echo "window.dataMassima = " . json_encode($dataMassima) . ";\n";
echo "console.log('Variabili generate. datiFatture count: " . count($datiFatture) . "');\n";
echo "console.log('window.datiFatture:', window.datiFatture);\n";

// Debug: verifica che il JSON sia stato generato correttamente
if (count($datiFatture) > 0) {
    echo "console.log('PHP: Totale " . count($datiFatture) . " fatture (esistenti + previste)');\n";
} else {
    echo "console.log('PHP: NESSUNA fattura trovata!');\n";
}
?>

// Assicurati che le variabili esistano
if (typeof window.datiFatture === 'undefined') {
    console.error('ERRORE: window.datiFatture non definito!');
    window.datiFatture = [];
}
if (typeof window.fatturePerContratto === 'undefined') {
    console.error('ERRORE: window.fatturePerContratto non definito!');
    window.fatturePerContratto = {};
}

console.log('=== SCRIPT GRAFICO FATTURE CARICATO ===');
console.log('datiFatture disponibili:', window.datiFatture.length);
console.log('fatturePerContratto disponibili:', Object.keys(window.fatturePerContratto).length);

// Funzione per creare il grafico delle fatture
function creaGraficoFatture() {
    console.log('=== INIZIO creaGraficoFatture ===');
    console.log('Dati fatture:', window.datiFatture);
    console.log('Fatture per contratto:', window.fatturePerContratto);
    
    if (!window.datiFatture || window.datiFatture.length === 0) {
        console.log('Nessuna fattura da visualizzare');
        jQuery('#graficoFatture').hide();
        jQuery('#messaggioGraficoFatture').removeClass('d-none');
        return;
    }
    
    jQuery('#graficoFatture').show();
    jQuery('#messaggioGraficoFatture').addClass('d-none');
    
    // Prepara i dati per il grafico
    var datasets = [];
    var colori = ['#0047B2', '#61bb2d', '#FF9417', '#bb2d3b', '#00BCD4', '#9C27B0', '#4CAF50', '#F44336', '#2196F3', '#FFC107', '#E91E63', '#3F51B5'];
    
    console.log('Preparazione dati per istogrammi...');
    
    // Raggruppa per contratto per creare gli istogrammi
    var indexContratto = 0;
    for (var contrattoId in window.fatturePerContratto) {
        var contratto = window.fatturePerContratto[contrattoId];
        
        if (contratto.fatture && contratto.fatture.length > 0) {
            var datiFatture = contratto.fatture.map(function(fattura) {
                // Normalizza la data al primo giorno del mese
                var dataObj = new Date(fattura.data);
                var dataNormalizzata = new Date(dataObj.getFullYear(), dataObj.getMonth(), 1);
                
                return {
                    x: dataNormalizzata,
                    y: fattura.importo,
                    fattura: fattura
                };
            });
            
            // Ordina per data
            datiFatture.sort(function(a, b) {
                return a.x - b.x;
            });
            
            console.log('Contratto ' + contratto.titolo + ', fatture:', datiFatture);
            
            datasets.push({
                type: 'bar',
                label: contratto.titolo,
                data: datiFatture,
                backgroundColor: contratto.fatture.map(function(f) { return f.colore; }),
                borderColor: contratto.fatture.map(function(f) { return f.colore; }),
                borderWidth: 2,
                borderRadius: 4,
                contratto: contratto,
                barThickness: 15,
                minBarLength: 2
            });
            
            indexContratto++;
        }
    }
    
    console.log('Datasets creati:', datasets);
    console.log('Data minima:', window.dataMinima, 'Data massima:', window.dataMassima);
    
    if (datasets.length === 0) {
        jQuery('#graficoFatture').hide();
        jQuery('#messaggioGraficoFatture').removeClass('d-none');
        return;
    }
    
    // Calcola il valore massimo tra tutte le fatture
    var importoMassimo = 0;
    window.datiFatture.forEach(function(fattura) {
        if (fattura.importo > importoMassimo) {
            importoMassimo = fattura.importo;
        }
    });
    
    // Aggiungi solo il 10% di margine sopra
    var maxAsseY = Math.ceil(importoMassimo * 1.1);
    console.log('Importo massimo trovato:', importoMassimo, 'Max asse Y:', maxAsseY);
    
    // Conta il numero di barre per mese
    var barrePerMese = {};
    window.datiFatture.forEach(function(fattura) {
        var dataObj = new Date(fattura.data);
        var meseAnno = dataObj.getFullYear() + '-' + (dataObj.getMonth() + 1);
        barrePerMese[meseAnno] = (barrePerMese[meseAnno] || 0) + 1;
    });
    
    console.log('Barre per mese:', barrePerMese);
    
    // Calcola la larghezza necessaria del canvas
    var numeroMesi = Object.keys(barrePerMese).length;
    var larghezzaBarraSingola = 15; // barThickness
    var spaziaturaMese = 40; // Spazio extra per etichette e padding
    
    var larghezzaTotale = 0;
    for (var mese in barrePerMese) {
        var numBarre = barrePerMese[mese];
        var larghezzaMese = (numBarre * larghezzaBarraSingola) + spaziaturaMese;
        larghezzaTotale += larghezzaMese;
    }
    
    // Imposta una larghezza minima
    var larghezzaMinima = 800;
    var larghezzaCanvas = Math.max(larghezzaTotale, larghezzaMinima);
    
    console.log('Larghezza calcolata canvas:', larghezzaCanvas + 'px');
    
    // Crea il grafico
    var ctx = document.getElementById('graficoFatture');
    if (ctx && typeof Chart !== 'undefined') {
        if (window.graficoFattureChart) {
            window.graficoFattureChart.destroy();
        }
        
        // Registra il plugin datalabels se disponibile
        var pluginsToUse = [];
        if (typeof ChartDataLabels !== 'undefined') {
            console.log('Plugin datalabels disponibile');
            pluginsToUse.push(ChartDataLabels);
        } else {
            console.log('Plugin datalabels NON disponibile');
        }
        
        // Imposta dimensioni canvas
        ctx.width = larghezzaCanvas;
        ctx.height = 600;
        
        window.graficoFattureChart = new Chart(ctx, {
            plugins: pluginsToUse,
            data: {
                datasets: datasets
            },
            options: {
                responsive: false,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'nearest',
                    intersect: false
                },
                grouped: true,
                scales: {
                    x: {
                        type: 'time',
                        stacked: false,
                        distribution: 'linear',
                        bounds: 'ticks',
                        time: {
                            unit: 'month',
                            round: 'month',
                            displayFormats: {
                                month: 'MMM yyyy'
                            },
                            tooltipFormat: 'dd/MM/yyyy'
                        },
                        offset: true,
                        ticks: {
                            source: 'auto',
                            autoSkip: false,
                            maxRotation: 45,
                            minRotation: 0,
                            padding: 20,
                            callback: function(value, index, ticks) {
                                var date = new Date(value);
                                var mesi = ['Gen', 'Feb', 'Mar', 'Apr', 'Mag', 'Giu', 'Lug', 'Ago', 'Set', 'Ott', 'Nov', 'Dic'];
                                return mesi[date.getMonth()] + ' ' + date.getFullYear();
                            }
                        },
                        title: {
                            display: true,
                            text: 'Timeline',
                            font: {
                                size: 14
                            }
                        },
                        grid: {
                            offset: true,
                            drawTicks: true,
                            tickLength: 10
                        }
                    },
                    y: {
                        beginAtZero: true,
                        max: maxAsseY,
                        title: {
                            display: true,
                            text: 'Importo (€)',
                            font: {
                                size: 14
                            }
                        },
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString('it-IT') + ' €';
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                size: 11
                            }
                        }
                    },
                    datalabels: {
                        display: true,
                        anchor: 'end',
                        align: 'top',
                        rotation: -90,
                        offset: 4,
                        color: '#000000',
                        font: {
                            size: 10,
                            weight: 'bold'
                        },
                        formatter: function(value, context) {
                            if (value.fattura) {
                                return value.fattura.contratto;
                            }
                            return '';
                        }
                    },
                    tooltip: {
                        callbacks: {
                            title: function(context) {
                                var dataset = context[0].dataset;
                                if (context[0].raw.fattura) {
                                    var fattura = context[0].raw.fattura;
                                    var titolo = 'Fattura #' + fattura.numero;
                                    if (fattura.prevista) {
                                        titolo += ' (PREVISTA)';
                                    }
                                    return titolo;
                                }
                                return dataset.contratto.titolo;
                            },
                            label: function(context) {
                                var dataset = context.dataset;
                                
                                // Tooltip per le fatture (istogrammi)
                                if (context.raw.fattura) {
                                    var fattura = context.raw.fattura;
                                    var dataFattura = new Date(fattura.data);
                                    var importoFormattato = context.parsed.y.toLocaleString('it-IT', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                                    
                                    var info = [
                                        'Importo: ' + importoFormattato + ' €',
                                        'Data: ' + dataFattura.toLocaleDateString('it-IT'),
                                        'Stato: ' + fattura.stato,
                                        'Contratto: ' + fattura.contratto,
                                        'Cliente: ' + fattura.cliente,
                                        'Emittente: ' + fattura.emittente
                                    ];
                                    
                                    return info;
                                }
                                
                                return '';
                            }
                        }
                    }
                },
                onClick: function(evt, elements) {
                    if (elements.length > 0) {
                        var element = elements[0];
                        var dataset = datasets[element.datasetIndex];
                        var dataPoint = dataset.data[element.index];
                        
                        // Se è un punto con fattura esistente (non prevista), vai alla fattura
                        if (dataPoint && dataPoint.fattura && dataPoint.fattura.id && !dataPoint.fattura.prevista) {
                            window.location.href = '<?php echo home_url(); ?>/fattura/?fatt=' + dataPoint.fattura.id;
                        }
                    }
                }
            }
        });
    }
}

// Carica Chart.js e crea il grafico
console.log('Script caricato, jQuery ready...');
jQuery(document).ready(function() {
    console.log('jQuery ready eseguito');
    console.log('Verifica Chart.js:', typeof Chart);
    
    if (typeof Chart === 'undefined') {
        console.log('Caricamento Chart.js...');
        var script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js';
        script.onload = function() {
            console.log('Chart.js caricato');
            // Carica anche l'adapter per le date (include date-fns)
            var adapterScript = document.createElement('script');
            adapterScript.src = 'https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns@3.0.0/dist/chartjs-adapter-date-fns.bundle.min.js';
            adapterScript.onload = function() {
                console.log('Adapter caricato');
                // Carica il plugin datalabels
                var datalabelsScript = document.createElement('script');
                datalabelsScript.src = 'https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js';
                datalabelsScript.onload = function() {
                    console.log('Datalabels caricato, chiamata creaGraficoFatture...');
                    creaGraficoFatture();
                };
                document.head.appendChild(datalabelsScript);
            };
            document.head.appendChild(adapterScript);
        };
        document.head.appendChild(script);
    } else {
        console.log('Chart.js già presente, chiamata creaGraficoFatture...');
        creaGraficoFatture();
    }
});

// Gestione reset filtri fatture
jQuery(document).ready(function($) {
    $('#resetFiltriFatt').on('click', function() {
        // Reset tutti i campi filtro
        $('#numAnnoContrFatt').val('');
        $('#elencoStatiFatt').val('');
        $('#dataDaFatt').val('');
        $('#dataAlFatt').val('');
        $('#elencoEmittentiFatt').val('');
        $('#elencoClientiFatt').val('');
        
        // Mostra tutte le righe
        $('.fattura-row').show();
    });
});
</script>

<?php } else { 
    get_template_part('pagina-riservata');
}?>
<?php get_footer('vuoto');?>