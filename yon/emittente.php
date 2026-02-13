<?php
/*Template name: emittente*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    $emitt_id = isset($_GET['emitt']) ? sanitize_text_field($_GET['emitt']) : (isset($_GET['e']) ? sanitize_text_field($_GET['e']) : '');
    // colori stati contratti
    $nomeStati = ['Bozza','Emesso','Firmato','Iniziato','In essere','In scadenza','Disdetto','Variato','Rinnovato'];
    $bgColStati = ['#b9deff','#a07df2','#42d0c3','#fffa66','#ff7b00','#ff0000','#cccccc','#00ff00','#01c618'];
    $TxtColStati = ['#3c434a','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'];
    $elencoStatiFatture = ["Non saldata","Saldata parzialmente","Saldata","Nota di credito"];
    $elencoStatiFattureColori = ["#e60d0d","#ff892e","#61bb2d","#868686"];

    echo "<div class='wrap pt-0 pt-md-4'>";
    echo "<div class='container-fluid'>";
    echo "<div class='row'>";

    if ($emitt_id && $emitt_id !== '') {
        if ($ruolo === 'amministrazione' || $ruolo === 'administrator') {
            $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish', 'p' => $emitt_id ) );
        } else {
            $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish', 'p' => $emitt_id, 'meta_key' => 'emittElencoUtenti', 'meta_value' => $my_user_id, 'meta_compare' => 'LIKE' ) );
        }
        if ( $the_queryEmitt->have_posts() ) {
            while ( $the_queryEmitt->have_posts() ) {
                $the_queryEmitt->the_post();
                $emittId = get_the_ID();
                $emittNome = get_post_meta($post->ID, 'emittNome', true);
                $emittIndirizzo = get_post_meta($post->ID, 'emittIndirizzo', true);
                $emittCap = get_post_meta($post->ID, 'emittCap', true);
                $emittCitta = get_post_meta($post->ID, 'emittCitta', true);
                $emittProv = get_post_meta($post->ID, 'emittProv', true);
                $emittPiva = get_post_meta($post->ID, 'emittPiva', true);
                $emittCF = get_post_meta($post->ID, 'emittCF', true);
                $emittCodDest = get_post_meta($post->ID, 'emittCodDest', true);
                $emittPEC = get_post_meta($post->ID, 'emittPEC', true);
                $emittREA = get_post_meta($post->ID, 'emittREA', true);
                $emittPrevAnni = get_post_meta($post->ID, 'emittPrevAnni', true);
                $emittPrevNumeri = get_post_meta($post->ID, 'emittPrevNumeri', true);
                $emittContrAnni = get_post_meta($post->ID, 'emittContrAnni', true);
                $emittContrNumeri = get_post_meta($post->ID, 'emittContrNumeri', true);
                $emittElencoUtenti = get_post_meta($post->ID, 'emittElencoUtenti', true);
                $emittFidToken = get_post_meta($post->ID, 'emittFidToken', true);
                $emittFidID = get_post_meta($post->ID, 'emittFidID', true);
                $emittFicEmail = get_post_meta($post->ID, 'emittFicEmail', true);
                $emittCostoRIDEuro = get_post_meta($post->ID, 'emittCostoRIDEuro', true);
                $emittCostoRIDCent = get_post_meta($post->ID, 'emittCostoRIDCent', true);
                if (($emittCostoRIDEuro === '' || $emittCostoRIDEuro === null) && ($emittCostoRIDCent === '' || $emittCostoRIDCent === null)) {
                    $emittCostoRIDEuro = '0';
                    $emittCostoRIDCent = '0';
                }

                echo "<div class='col-12 mb-5 d-flex justify-content-start align-items-center border-bottom'>";
                echo "<a id='btnTorna' href='".home_url()."/elenco-emittenti' class='btn-tondo-b me-3'><i class='ph ph-caret-left'></i></a>";
                echo "<h1>$emittNome</h1>";
                echo "<button type='button' class='ms-auto bottoncino-arancione' title='modifica società' data-bs-toggle='modal' data-bs-target='#modEmittModal'><i class='ph ph-pencil'></i></button>";
                echo "<a href='" . esc_url( home_url( '/struttura' ) ) . "' class='bottoncino-brand ms-2' title='Struttura'><i class='ph ph-tree-structure'></i></a>";
                echo "</div>";

                // SEZIONE NEGOZI
                echo "<div class='col-12 mb-5'>";
                echo "<h3 class='text-black font-700 text-uppercase'>Negozi</h3>";
                $the_queryNegozi = new WP_Query( array( 'post_type' => 'negozi', 'post_status' => 'publish', 'meta_key' => 'negAziendaRif', 'meta_value' => $emittId, 'orderby' => 'title', 'order' => 'ASC' ) );
                if ( $the_queryNegozi->have_posts() ) {
                    echo "<div class='table-responsive'>";
                    echo "<table class='table font-14'>";
                    echo "<thead><tr>";
                    echo "<th scope='col'>Nome</th>";
                    echo "<th scope='col'>Sales manager di riferimento</th>";
                    echo "<th scope='col'>Store manager</th>";
                    echo "<th scope='col'>Store specialist</th>";
                    echo "<th scope='col'>Azioni</th>";
                    echo "</tr></thead><tbody>";
                    while ( $the_queryNegozi->have_posts() ) {
                        $the_queryNegozi->the_post();
                        $negozio_id = get_the_ID();
                        $negozio_titolo = get_the_title();
                        $neg_sm_rif = get_post_meta( $post->ID, 'negSalesmanagerRif', true );
                        $neg_stm_rif = get_post_meta( $post->ID, 'negStoremanagerRif', true );
                        $neg_ag_rif = get_post_meta( $post->ID, 'negAgentiRif', true );
                        $sm_nome = '';
                        if ( $neg_sm_rif ) {
                            $sm_user = get_user_by( 'id', (int) $neg_sm_rif );
                            $sm_nome = $sm_user ? $sm_user->display_name : '';
                        }
                        $stm_ids = $neg_stm_rif ? array_filter( array_map( 'absint', explode( ',', $neg_stm_rif ) ) ) : array();
                        $stm_nomi = array();
                        foreach ( $stm_ids as $uid ) {
                            $u = get_user_by( 'id', $uid );
                            if ( $u ) $stm_nomi[] = $u->display_name;
                        }
                        $ag_ids = $neg_ag_rif ? array_filter( array_map( 'absint', explode( ',', $neg_ag_rif ) ) ) : array();
                        $ag_nomi = array();
                        foreach ( $ag_ids as $uid ) {
                            $u = get_user_by( 'id', $uid );
                            if ( $u ) $ag_nomi[] = $u->display_name;
                        }
                        $negozio_link = home_url( '/negozio?n=' . (int) $negozio_id );
                        echo "<tr>";
                        echo "<td>" . esc_html( $negozio_titolo ) . "</td>";
                        echo "<td>" . esc_html( $sm_nome ? $sm_nome : '—' ) . "</td>";
                        echo "<td>" . esc_html( ! empty( $stm_nomi ) ? implode( ', ', $stm_nomi ) : '—' ) . "</td>";
                        echo "<td>" . esc_html( ! empty( $ag_nomi ) ? implode( ', ', $ag_nomi ) : '—' ) . "</td>";
                        echo "<td><a href='" . esc_url( $negozio_link ) . "' class='btn bottoncino-arancione' title='Modifica negozio'><i class='ph ph-pencil'></i></a></td>";
                        echo "</tr>";
                    }
                    wp_reset_postdata();
                    echo "</tbody></table>";
                    echo "</div>";
                } else {
                    echo "<p class='text-center py-5'>Nessun negozio per questa emittente.</p>";
                }
                echo "</div>";

                // SEZIONE VENDITE (CONTRATTI)
                echo "<div class='col-12 mb-5'>";
                $elencoContratti = [];
                echo "<h3 class='text-black font-700 text-uppercase'>Vendite</h3>";
                $the_queryContratti = new WP_Query( array( 'post_type' => 'contratti', 'post_status' => 'publish', 'orderby' => 'meta_value_num', 'meta_key' => 'contrattoNumero', 'order' => 'ASC', 'meta_query' => array( array( 'key' => 'contrattoEmittente', 'value' => $emittId ) ) ) );
                if ( $the_queryContratti->have_posts() ) {
                    echo "<div class='table-responsive'>";
                    echo "<table class='table font-14'>";
                    echo "<thead>";
                    echo "<tr id='elenco_prev'>";
                    echo "<th scope='col'>N/Anno</th>";
                    echo "<th scope='col'>DESCRIZIONE</th>";
                    echo "<th scope='col'>CLIENTE</th>";
                    echo "<th scope='col'>DATA</th>";
                    echo "<th scope='col'>IMPORTO</th>";
                    echo "<th scope='col'>DURATA</th>";
                    echo "<th scope='col'>RATA</th>";
                    echo "<th scope='col'>MOD. PAGAM.</th>";
                    echo "<th scope='col'>STATO</th>";
                    echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                    while ( $the_queryContratti->have_posts() ) {
                        $the_queryContratti->the_post();
                        $contrattoID = get_the_ID();
                        $contrattoTitolo = get_the_title();
                        $contrattoNumero = get_post_meta($post->ID, 'contrattoNumero', true);
                        $contrattoAnno = get_post_meta($post->ID, 'contrattoAnno', true);
                        $contrattoCliente = get_post_meta($post->ID, 'contrattoCliente', true);
                        $contrattoDataInizio = get_post_meta($post->ID, 'contrattoDataInizio', true);
                        $contrattoDurata = get_post_meta($post->ID, 'contrattoDurata', true);
                        $contrattoFrequenza = get_post_meta($post->ID, 'contrattoFrequenza', true);
                        $contrattoTotImponibile = get_post_meta($post->ID, 'contrattoTotImponibile', true);
                        $contrattoIva = get_post_meta($post->ID, 'contrattoIva', true);
                        $contrattoModPagamentoNome = get_post_meta($post->ID, 'contrattoModPagamentoNome', true);
                        $contrattoStato = get_post_meta($post->ID, 'contrattoStato', true);

                        $numRateDot = $contrattoDurata / $contrattoFrequenza;
                        $numRateArray = explode(".", $numRateDot);
                        $numRate = $numRateArray[0];
                        $numRateResto = $contrattoDurata % $contrattoFrequenza;
                        if ($numRateResto > 0) {
                            $numRate++;
                        }
                        $indexStato = 0;
                        for ($stato = 0; $stato < 8; $stato++) {
                            if ($contrattoStato == $nomeStati[$stato]) {
                                $indexStato = $stato;
                            }
                        }

                        $nomeCliente = '';
                        if ($contrattoCliente) {
                            $kliTipo = get_post_meta($contrattoCliente, 'kliTipo', true);
                            $kliNome = get_post_meta($contrattoCliente, 'kliNome', true);
                            $kliCognome = get_post_meta($contrattoCliente, 'kliCognome', true);
                            $kliAziendaNome = get_post_meta($contrattoCliente, 'kliAziendaNome', true);
                            $nomeCliente = ($kliTipo === 'azienda') ? $kliAziendaNome : trim($kliNome . ' ' . $kliCognome);
                            if ($nomeCliente === '') {
                                $nomeCliente = get_the_title($contrattoCliente);
                            }
                        }

                        $the_queryRate = new WP_Query( array( 'post_type' => 'fatture', 'meta_key' => 'fatturaNum', 'orderby' => 'meta_value_num', 'order' => 'ASC', 'meta_query' => array( array( 'key' => 'fatturaContrRif', 'value' => $contrattoID ) ) ) );
                        $fatturaNum = 0;
                        $fatturaStato = '';
                        if ( $the_queryRate->have_posts() ) {
                            while ( $the_queryRate->have_posts() ) {
                                $the_queryRate->the_post();
                                $fatturaNum = get_post_meta($post->ID, 'fatturaNum', true);
                                $fatturaStato = get_post_meta($post->ID, 'fatturaStato', true);
                            }
                        }
                        $colFattPallina = "#ccc";
                        for ($colFatt = 0; $colFatt < 4; $colFatt++) {
                            if ($fatturaStato == $elencoStatiFatture[$colFatt]) {
                                $colFattPallina = $elencoStatiFattureColori[$colFatt];
                            }
                        }
                        $elencoContratti[] = $contrattoID;

                        echo "<tr class='contratto'>";
                        echo "<td scope='row' class='datoNumAnno'>$contrattoNumero/$contrattoAnno</td>";
                        echo "<td class=''><a class='datoTitolo' href='".home_url()."/contratto?contr=$contrattoID'>$contrattoTitolo</a></td>";
                        echo "<td class=''><a class='datoCliente' href='".home_url()."/cliente?k=$contrattoCliente'>$nomeCliente</a></td>";
                        echo "<td class='datoData'>$contrattoDataInizio</td>";
                        echo "<td class='datoImporto'>$contrattoTotImponibile €<br>(iva $contrattoIva €)</td>";
                        echo "<td class='datoDurata'>$contrattoDurata mesi</td>";
                        echo "<td class='datoRata'><span class='px-2 text-center font-700 text-white' style='border-radius:50px 0 0 50px;background-color:$colFattPallina'>$fatturaNum</span><span class='px-2 text-center font-700 bg-secondary text-light' style='border-radius:0 50px 50px 0;'>$numRate</span></td>";
                        echo "<td class='datoModPag'>$contrattoModPagamentoNome</td>";
                        echo "<td class=''><div class='datoStato px-3 rounded-pill text-center' style='background-color:$bgColStati[$indexStato];color:$TxtColStati[$indexStato];width: fit-content;'>$nomeStati[$indexStato]</div></td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                    echo "</table>";
                    echo "</div>";
                } else {
                    echo "<p id='contrEmitt' class='text-center py-5'>Nessun contratto per questa emittente.</p>";
                }
                echo "</div>";

                // SEZIONE PREVENTIVI
                echo "<div class='col-12 mb-5'>";
                echo "<h3 class='text-black font-700'>PREVENTIVI</h3>";
                $the_queryPrev = new WP_Query( array( 'post_type' => 'preventivi', 'post_status' => 'publish', 'orderby' => 'meta_value_num', 'meta_key' => 'prevNumero', 'order' => 'ASC', 'meta_query' => array( array( 'key' => 'prevEmitt', 'value' => $emittId ) ) ) );
                if ( $the_queryPrev->have_posts() ) {
                    echo "<div class='table-responsive'>";
                    echo "<table class='table font-14'>";
                    echo "<thead>";
                    echo "<tr id='elenco_prev'>";
                    echo "<th scope='col'>Num./anno</th>";
                    echo "<th scope='col'>Descrizione</th>";
                    echo "<th scope='col'>Data</th>";
                    echo "<th scope='col'>Cliente</th>";
                    echo "<th scope='col'>Importo netto</th>";
                    echo "<th scope='col'>Azioni</th>";
                    echo "</tr>";
                    echo "</thead>";
                    echo "<tbody>";
                    while ( $the_queryPrev->have_posts() ) {
                        $the_queryPrev->the_post();
                        $prevTitolo = get_post_meta($post->ID, 'prevTitolo', true);
                        $prevNumero = get_post_meta($post->ID, 'prevNumero', true);
                        $prevAnno = get_post_meta($post->ID, 'prevAnno', true);
                        $prevData = get_post_meta($post->ID, 'prevData', true);
                        $prevKli = get_post_meta($post->ID, 'prevKli', true);
                        $prevTotImponibile = get_post_meta($post->ID, 'prevTotImponibile', true);
                        $prevId = get_the_ID();

                        $nomeClientePrev = '';
                        if ($prevKli) {
                            $kliTipo = get_post_meta($prevKli, 'kliTipo', true);
                            $kliNome = get_post_meta($prevKli, 'kliNome', true);
                            $kliCognome = get_post_meta($prevKli, 'kliCognome', true);
                            $kliAziendaNome = get_post_meta($prevKli, 'kliAziendaNome', true);
                            $nomeClientePrev = ($kliTipo === 'azienda') ? $kliAziendaNome : trim($kliNome . ' ' . $kliCognome);
                            if ($nomeClientePrev === '') {
                                $nomeClientePrev = get_the_title($prevKli);
                            }
                        }

                        echo "<tr>";
                        echo "<td><span class=''>$prevNumero/$prevAnno</span></td>";
                        echo "<td><span class=''>$prevTitolo</span></td>";
                        echo "<td><span class=''>$prevData</span></td>";
                        echo "<td><a href='".home_url()."/cliente?k=$prevKli'>$nomeClientePrev</a></td>";
                        echo "<td><span class=''>$prevTotImponibile € + IVA</span></td>";
                        echo "<td><a href='".home_url()."/configura-preventivo?prev=$prevId&back=emittente&get1=e&val1=$emittId' class='bottoncino-brand'><i class='ph-fill ph-eye'></i></a></td>";
                        echo "</tr>";
                    }
                    echo "</tbody>";
                    echo "</table>";
                    echo "</div>";
                } else {
                    echo "<p class='text-center py-5'>Nessun preventivo per questa emittente.</p>";
                }
                echo "</div>";

                // Modale modifica emittente (valorizzata con dati correnti)
                ?>
                <div class="modal fade" id="modEmittModal" tabindex="-1" aria-labelledby="modEmittModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h3 class="modal-title" id="modEmittModalLabel">Modifica emittente</h3>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
                            </div>
                            <form method="POST" action="<?php echo esc_url( home_url( '/gestisci-emittente' ) ); ?>" name="aggiornaEmitt">
                                <?php wp_nonce_field( 'gestisci_emittente_action', 'gestisci_emittente_nonce' ); ?>
                                <input type="hidden" name="redirect_after_save" value="<?php echo esc_attr( home_url( '/emittente?e=' . $emittId ) ); ?>">
                                <div class="modal-body bg-ev-giallo px-3">
                                    <input type="hidden" name="emittId" value="<?php echo esc_attr( $emittId ); ?>">
                                    <div class="row">
                                        <h4 class="my-3">Dati emittente</h4>
                                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                                            <label for="emittNome">Ragione sociale</label>
                                            <input type="text" id="emittNome" name="emittNome" class="form-control" value="<?php echo esc_attr( $emittNome ); ?>">
                                        </div>
                                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                                            <label for="emittIndirizzo">Indirizzo</label>
                                            <input type="text" id="emittIndirizzo" name="emittIndirizzo" class="form-control" value="<?php echo esc_attr( $emittIndirizzo ); ?>">
                                        </div>
                                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                                            <label for="emittCap">CAP</label>
                                            <input type="text" id="emittCap" name="emittCap" class="form-control" value="<?php echo esc_attr( $emittCap ); ?>">
                                        </div>
                                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                                            <label for="emittCitta">Città</label>
                                            <input type="text" id="emittCitta" name="emittCitta" class="form-control" value="<?php echo esc_attr( $emittCitta ); ?>">
                                        </div>
                                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                                            <label for="emittProv">Provincia</label>
                                            <input type="text" id="emittProv" name="emittProv" class="form-control" value="<?php echo esc_attr( $emittProv ); ?>">
                                        </div>
                                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                                            <label for="emittPiva">P.IVA</label>
                                            <input type="text" id="emittPiva" name="emittPiva" class="form-control" value="<?php echo esc_attr( $emittPiva ); ?>">
                                        </div>
                                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                                            <label for="emittCF">C.F.</label>
                                            <input type="text" id="emittCF" name="emittCF" class="form-control" value="<?php echo esc_attr( $emittCF ); ?>">
                                        </div>
                                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                                            <label for="emittPEC">PEC</label>
                                            <input type="text" id="emittPEC" name="emittPEC" class="form-control" value="<?php echo esc_attr( $emittPEC ); ?>">
                                        </div>
                                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                                            <label for="emittREA">REA</label>
                                            <input type="text" id="emittREA" name="emittREA" class="form-control" value="<?php echo esc_attr( $emittREA ); ?>">
                                        </div>
                                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                                            <label for="emittCodDest">Codice destinatario</label>
                                            <input type="text" id="emittCodDest" name="emittCodDest" class="form-control" value="<?php echo esc_attr( $emittCodDest ); ?>">
                                        </div>
                                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                                            <label for="emittPrevAnni">Anni di emissione preventivi</label>
                                            <input type="text" id="emittPrevAnni" name="emittPrevAnni" class="form-control" value="<?php echo esc_attr( $emittPrevAnni ); ?>">
                                        </div>
                                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                                            <label for="emittPrevNumeri">Numeri di emissione preventivi in base agli anni</label>
                                            <input type="text" id="emittPrevNumeri" name="emittPrevNumeri" class="form-control" value="<?php echo esc_attr( $emittPrevNumeri ); ?>">
                                        </div>
                                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                                            <label for="emittContrAnni">Anni di emissione contratti</label>
                                            <input type="text" id="emittContrAnni" name="emittContrAnni" class="form-control" value="<?php echo esc_attr( $emittContrAnni ); ?>">
                                        </div>
                                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                                            <label for="emittContrNumeri">Numeri di emissione contratti in base agli anni</label>
                                            <input type="text" id="emittContrNumeri" name="emittContrNumeri" class="form-control" value="<?php echo esc_attr( $emittContrNumeri ); ?>">
                                        </div>
                                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                                            <label for="emittElencoUtenti">ID degli utenti che possono accedere a questa Emittente</label>
                                            <input type="text" id="emittElencoUtenti" name="emittElencoUtenti" class="form-control" value="<?php echo esc_attr( $emittElencoUtenti ); ?>">
                                        </div>
                                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                                            <label for="emittCostoRIDEuro">Costo RID</label>
                                            <div class="d-flex justify-content-start align-items-center">
                                                <input type="number" id="emittCostoRIDEuro" name="emittCostoRIDEuro" class="form-control" value="<?php echo esc_attr( $emittCostoRIDEuro ); ?>" min="0" style="width:120px">
                                                <span class="mx-2">,</span>
                                                <input type="number" id="emittCostoRIDCent" name="emittCostoRIDCent" class="form-control" value="<?php echo esc_attr( $emittCostoRIDCent ); ?>" max="99" style="width:120px">
                                                <span class="ms-2">€</span>
                                            </div>
                                        </div>
                                        <h4 class="col-12 text-uppercase testo-rosso mt-3">Dati per Fatture in Cloud</h4>
                                        <p class="col-12">NON modificare se non sai a cosa serva</p>
                                        <div class="mb-3 col-12 col-md-4">
                                            <label for="emittFidToken">Token</label>
                                            <input type="text" id="emittFidToken" name="emittFidToken" class="form-control" value="<?php echo esc_attr( $emittFidToken ); ?>">
                                        </div>
                                        <div class="mb-3 col-12 col-md-4">
                                            <label for="emittFidID">ID</label>
                                            <input type="text" id="emittFidID" name="emittFidID" class="form-control" value="<?php echo esc_attr( $emittFidID ); ?>">
                                        </div>
                                        <div class="mb-3 col-12 col-md-4">
                                            <label for="emittFicEmail">Email account</label>
                                            <input type="text" id="emittFicEmail" name="emittFicEmail" class="form-control" value="<?php echo esc_attr( $emittFicEmail ); ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer d-flex justify-content-evenly align-items-center border-top">
                                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                                    <button type="submit" class="btn btn-verde">Salva</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php
            }
            wp_reset_postdata();
        } else {
            echo "<p class='text-center'>Emittente non trovata. Torna all'<a href='".home_url()."/elenco-emittenti'>elenco emittenti</a></p>";
        }
    } else {
        echo "<p class='text-center'>Nessuna emittente selezionata. Torna all'<a href='".home_url()."/elenco-emittenti'>elenco emittenti</a></p>";
    }

    echo "</div>";
    echo "</div>";
    echo "</div>";
} else {
    echo "<p class='text-center'>Effettua l'accesso per visualizzare questa pagina.</p>";
}
?>
<?php get_footer('vuoto');?>
