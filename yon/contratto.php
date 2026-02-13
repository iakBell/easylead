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

    // Settings movimenti per la modale "Aggiungi ai movimenti" (nuovoMovCore, nuovoMovStato, nuovoMovTag, nuovoMovVerifica)
    $elencoCoreMov = '';
    $elencoCoreMovArray = array();
    $elencoCoreMovTot = 0;
    $elencoStatiMov = '';
    $elencoStatiMovArray = array();
    $elencoStatiMovTot = 0;
    $elencoTagMov = '';
    $elencoTagMovArray = array();
    $elencoTagMovTot = 0;
    $elencoVerificheMov = '';
    $elencoVerificheMovArray = array();
    $elencoVerificheMovTot = 0;
    $the_querySettingsMov = new WP_Query( array( 'post_type' => 'settings', 'post_status' => 'publish', 'name' => 'movimenti' ) );
    if ( $the_querySettingsMov->have_posts() ) {
        $the_querySettingsMov->the_post();
        $elencoCoreMov = get_post_meta($post->ID, 'elencoCoreMov', true);
        $elencoCoreMovArray = $elencoCoreMov ? explode('|', $elencoCoreMov) : array();
        $elencoCoreMovTot = count($elencoCoreMovArray);
        $elencoStatiMov = get_post_meta($post->ID, 'elencoStatiMov', true);
        $elencoStatiMovArray = $elencoStatiMov ? explode('|', $elencoStatiMov) : array();
        $elencoStatiMovTot = count($elencoStatiMovArray);
        $elencoTagMov = get_post_meta($post->ID, 'elencoTagMov', true);
        $elencoTagMovArray = $elencoTagMov ? explode('|', $elencoTagMov) : array();
        $elencoTagMovTot = count($elencoTagMovArray);
        $elencoVerificheMov = get_post_meta($post->ID, 'elencoVerificheMov', true);
        $elencoVerificheMovArray = $elencoVerificheMov ? explode('|', $elencoVerificheMov) : array();
        $elencoVerificheMovTot = count($elencoVerificheMovArray);
    }
    wp_reset_postdata();

    // Post type "iva" per la select nuovoMovTipoIVA (custom field ivaPerc)
    $tutteIvaPerc = array();
    $tutteIvaPercTot = 0;
    $the_queryIva = new WP_Query( array( 'post_type' => 'iva', 'post_status' => 'publish' ) );
    if ( $the_queryIva->have_posts() ) {
        while ( $the_queryIva->have_posts() ) {
            $the_queryIva->the_post();
            $tutteIvaPerc[] = get_post_meta($post->ID, 'ivaPerc', true);
        }
        $tutteIvaPercTot = count($tutteIvaPerc);
        wp_reset_postdata();
    }

$contrId = $_GET['contr'];
$permessoFatturare = isset($_POST['permessoFatturare']) ? intval($_POST['permessoFatturare']) : 0;
// echo "permessoFatturare: $permessoFatturare<br>";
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
                            $contrattoRataPassword = get_post_meta($post->ID, 'contrattoRataPassword', true);
                            // prodotti
                            $contrattoElencoIdProdotti = get_post_meta($post->ID, 'contrattoElencoIdProdotti', true);
                            $contrattoElencoQtaProdotti = get_post_meta($post->ID, 'contrattoElencoQtaProdotti', true);
                            $contrElencoAddon = get_post_meta($post->ID, 'contrElencoAddon', true);
                            $contrElencoAddonArray = explode(',', $contrElencoAddon);
                            $contrElencoAddonRataPartenza = get_post_meta($post->ID, 'contrElencoAddonRataPartenza', true);
                            $contrElencoAddonRataPartenzaArray = explode(",",$contrElencoAddonRataPartenza);
                            // altri dati
                            $contrattoStato = get_post_meta($post->ID, 'contrattoStato', true);
                            $contrattoVenditaCollegata = get_post_meta($post->ID, 'contrattoVenditaCollegata', true);
                            $contrattoRinnovo = get_post_meta($post->ID, 'contrattoRinnovo', true);
                            $contrattoDescrizioneGenerale = get_post_meta($post->ID, 'contrattoDescrizioneGenerale', true);
                            $importoDaScalareEuro = get_post_meta($post->ID, 'importoDaScalareEuro', true);
                            $importoDaScalareCent = get_post_meta($post->ID, 'importoDaScalareCent', true);
                            // il seguenta calcolo deve avvenire solo se l'importo dato da $importoDaScalareEuro.$importoDaScalareCent è maggiore di 0
                            if ($importoDaScalareEuro > 0 || $importoDaScalareCent > 0) {
                                $importoDaScalare = $importoDaScalareEuro.".".$importoDaScalareCent;
                                $rataDaScalare = $importoDaScalare / $contrattoDurata;
                                $rataDaScalareFormattata = number_format($rataDaScalare, 2, '.', '.');
                                // echo "importoDaScalare: $importoDaScalare<br>";
                                // echo "rataDaScalare: $rataDaScalareFormattata<br>";
                            } else {
                                $rataDaScalareFormattata = 0;
                                // echo "importoDaScalare: 0<br>";
                                // echo "rataDaScalare: 0<br>";
                            }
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
                    <a href='<?php echo home_url(); ?>/elenco-contratti' class='btn-tondo-b me-3'><i class="ph ph-caret-left"></i></a>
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
                        <p class='mb-0'><strong>Preventivo di riferimento:</strong> <a href="<?php echo home_url(); ?>/configura-preventivo?prev=<?php echo $prevPrincID;?>"><?php echo $titoloPrev;?></a></p>
                        <p class="mb-0  "><strong>Emittente:</strong> <a href="<?php echo home_url(); ?>/elenco-emittenti"><?php echo $emittNome;?></a></p>
                        <p class="mb-0  "><strong>Cliente:</strong> <a href="<?php echo home_url(); ?>/cliente/?k=<?php echo $contrattoCliente;?>"><?php echo $kliNome." ".$kliCognome." (".$kliAziendaNome.")";?></a></p>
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
                        <?php //if ($contrattoModPagamentoNome!="") { ?>
                            <p class="mb-0  "><strong>Modalità di pagamento:</strong> <?php echo $contrattoModPagamentoNome;?></p>
                        <?php //} else { ?>
                            <p class="mb-0  "><strong>Modifica metodo di pagamento:</strong></p>
                            <form action="<?php echo home_url(); ?>/contratto-cambia-metodo-pagamento" method="POST" class="d-flex justify-content-start align-items-start">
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
                        <?php //} ?>
                        <p class="mb-0  "><strong>Descrizione generale:</strong></p>
                        <p class="mb-0  "><?php echo $contrattoDescrizioneGenerale;?></p>
                    </div>
                    <form action="<?php echo home_url(); ?>/cambia-stato-contratto" method="POST" class="col-12 col-md-3">
                        <?php 
                        $elencoStatiArray = ['Bozza','Emesso','Firmato','Iniziato','In essere','In scadenza','Disdetto','Variato','Rinnovato'];
                        $elencoStatiArrayTot = count($elencoStatiArray);
                        // carica contratto in cui il custom post $$contrattoVenditaCollegata sia uguale all'id del contratto corrente
                        echo "<div class='d-flex justify-content-start align-items-start mb-3'>";
                        $the_queryContratti = new WP_Query(array(
                            'post_type' => 'contratti',
                            'post_status' => 'publish',
                            'posts_per_page' => -1,
                            'orderby' => 'title',
                            'order' => 'ASC',
                            'meta_query' => array(
                                array(
                                    'key' => 'contrattoVenditaCollegata',
                                    'value' => $contrId,
                                    'compare' => '='
                                    )
                                    )
                                ));
                                if ($the_queryContratti->have_posts()) {
                                    while ($the_queryContratti->have_posts()) {
                                        $the_queryContratti->the_post();
                                        $contrattoId = get_the_ID();
                                        $contrattoTitolo = get_the_title();
                                        echo "<p class='mb-0 me-2'><strong>Contratto collegato:</strong> <a href='".home_url()."/contratto?contr=$contrattoId'>".esc_html($contrattoTitolo)."</a></p>";
                                    }
                                }
                                wp_reset_postdata();
                                echo "</div>";
                                echo "<div class='d-flex justify-content-start align-items-start mb-3'>";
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
                        echo "</div>";
                        if ($contrattoStato=="Variato") {
                            echo "<div class='d-flex justify-content-start align-items-start mb-3'>";
                            
                            if ($contrattoVenditaCollegata!="") {
                                // Recupera il titolo del contratto collegato
                                $contrattoCollegatoTitolo = get_the_title($contrattoVenditaCollegata);
                                if (empty($contrattoCollegatoTitolo)) {
                                    $contrattoCollegatoTitolo = "Contratto #" . $contrattoVenditaCollegata;
                                }
                                echo "<p class='mb-0 me-2'><strong>Vendita collegata:</strong> <a href='".home_url()."/contratto?contr=$contrattoVenditaCollegata'>".esc_html($contrattoCollegatoTitolo)."</a></p>";
                            } else {
                                echo "<p class='mb-0 me-2'><span class='text-muted'>Nessuna vendita collegata</span></p>";
                            }
                            
                            echo "</div>";
                            
                            // Menu a discesa con elenco contratti
                            echo "<div class='mb-3'>";
                            echo "<p class='mb-0 me-2'><strong>Collega una vendita:</strong></p>";
                            echo "<p><select class='form-select' name='contrattoSelezionato' id='contrattoSelezionato'>";
                            echo "<option value=''>Seleziona una vendita...</option>";
                            
                            // Query per ottenere tutti i contratti
                            $the_queryContratti = new WP_Query(array(
                                'post_type' => 'contratti',
                                'post_status' => 'publish',
                                'posts_per_page' => -1,
                                'orderby' => 'title',
                                'order' => 'ASC'
                            ));
                            
                            if ($the_queryContratti->have_posts()) {
                                while ($the_queryContratti->have_posts()) {
                                    $the_queryContratti->the_post();
                                    $contrattoId = get_the_ID();
                                    $contrattoTitolo = get_the_title();
                                    echo "<option value='" . esc_attr($contrattoId) . "'>" . esc_html($contrattoTitolo) . "</option>";
                                }
                                wp_reset_postdata();
                            }
                            
                            echo "</p></select>";
                            echo "</div>";
                        }
                        ?>
                        <input type="text" id="cambiaContrattoVenditaCollegata" name="cambiaContrattoVenditaCollegata" value="<?php echo $contrattoVenditaCollegata;?>" class="d-none" readonly>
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
                                    // echo "importo netto: $fatturaImportoNetto<br>";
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
                                // echo var_dump($decrementoSaldate);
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
                                    $importoMensile = ((($contrattoTotImponibileN-$TOTimpCust)-$SOMMAdecrementoSaldate)/($contrattoDurata-$decrementoContrDurata)) - $rataDaScalareFormattata;
                                    // $importoMensile = (($contrattoTotImponibileN-$TOTimpCust)-$SOMMAdecrementoSaldate)/($contrattoDurata);
                                    // echo "importo mensile: $importoMensile = ((($contrattoTotImponibileN - $TOTimpCust) - $SOMMAdecrementoSaldate)/($contrattoDurata-$decrementoContrDurata)) - $rataDaScalareFormattata<br>";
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
                            if ($contrattoStato=="Disdetto" || $contrattoStato=="Variato") {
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
                                                                    $importoRataMensileSingoloAddon = $prevTotImponibile/12;
                                                                    // echo "prevTotImponibile: $prevTotImponibile<br>";
                                                                    $importoRataMensileSingoloAddon = number_format($importoRataMensileSingoloAddon,2);
                                                                    // echo "importoRataMensileSingoloAddon: $importoRataMensileSingoloAddon<br>";
                                                                    $importoRataMensileSingoloAddonTot = $importoRataMensileSingoloAddonTot + $importoRataMensileSingoloAddon;
                                                                    // echo "importoRataMensileSingoloAddonTot: $importoRataMensileSingoloAddonTot<br>";
                                                                    $presenzaAddonNellaRata = "sì";
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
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
                                                $importoRataCalcolo = ($importoMensile*$contrattoFrequenza)+$importoRataMensileSingoloAddonTot;
                                                $importoRata = number_format($importoRataCalcolo,2,".","");
                                                // echo "importo rata: $importoRata = ($importoMensile * $contrattoFrequenza) + $importoRataMensileSingoloAddonTot<br>";
                                                // $meseC = $meseC + $contrattoMeseUT;
                                                // echo $contrattoMeseUT;
                                                if ($fatturaImportoNetto != "" && !$fatturaImportoCustomEuro && $fatturaImportoCustomEuro!="0") {
                                                    $importoRataVisivo = $fatturaImportoNetto;
                                                } else {
                                                    $importoRataVisivo = str_replace(".",",", $importoRata);
                                                    // echo "importo rata visivo: $importoRataVisivo<br>";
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
                                                                $query_mov_fatt = new WP_Query( array( 'post_type' => 'movimenti', 'post_status' => 'publish', 'meta_query' => array(array('key' => 'movFattCollegata', 'value' => $fattId)), 'posts_per_page' => 1 ) );
                                                                $movimentoGiaCollegato = $query_mov_fatt->have_posts();
                                                                wp_reset_postdata();
                                                                echo "<a class='bottoncino-brand' style='top:8px;right:8px' href='".home_url()."/fattura?fatt=$fattId'><i class='ph ph-eye'></i></a>";
                                                                if ($movimentoGiaCollegato) {
                                                                    echo "<button type='button' class='bottoncino-grigio ms-3' title='Movimento già aggiunto per questa fattura' style='top:8px;right:8px' disabled><i class='ph ph-chart-line-up'></i></button>";
                                                                } else {
                                                                    echo "<button type='button' class='bottoncino-verde ms-3' title='Aggiungi ai movimenti' style='top:8px;right:8px' onclick='aggiungiAiMovimentiContratto(this)' data-fatt-id='".esc_attr($fattId)."' data-contr-id='".esc_attr($contrId)."' data-contr-nome='".esc_attr($contrattoTitolo)."'><i class='ph ph-chart-line-up'></i></button>";
                                                                }
                                                            }
                                                            // ripristinare se richiesto
                                                            // echo "$fattFic $fattSdiFic $NCFic $NCSdiFic";
                                                        echo "</div>";
                                                    echo "</td>";
                                                    $importoRataIntero = ($fatturaImportoNetto != "" && !$fatturaImportoCustomEuro && $fatturaImportoCustomEuro!="0") ? (int)floor(floatval(str_replace(',', '.', $fatturaImportoNetto))) : (int)floor(floatval($importoRata));
                                                    $importoRataValNum = ($fatturaImportoNetto != "" && !$fatturaImportoCustomEuro && $fatturaImportoCustomEuro!="0") ? floatval(str_replace(',', '.', $fatturaImportoNetto)) : floatval($importoRata);
                                                    $importoRataCentesimi = sprintf('%02d', (int)round(fmod($importoRataValNum, 1) * 100));
                                                    echo "<td class='importoRata' data-importo-euro='".$importoRataIntero."' data-importo-cent='".$importoRataCentesimi."'>$importoRataVisivo € + IVA</td>";
                                                    echo "<td class='dataScadenza'>$giorno/$meseC/$annoC</td>";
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
                                                    echo "<td>";
                                                    if ($emettibilita>=0) {
                                                        echo "<strong class='testo-verde'>$emettibilita giorni</strong>";
                                                    } else {
                                                        echo "<strong class='testo-rosso'>$emettibilita giorni</strong>";
                                                    }
                                                    if ($ultimaFatt == $rata) {
                                                        echo "<form action='".home_url()."/crea-fattura' method='POST'>";
                                                        echo "<input name='fattContrID' value='$contrId' type='text' class='d-none'>";
                                                        echo "<input name='NumFatt' value='$rata' type='text' class='d-none'>";
                                                        echo "<input name='ImportoRata' value='$importoRata' type='text' class='d-none'>";
                                                        
                                                        if ($contrattoStato!="Disdetto" && $contrattoStato!="Variato") {
                                                            // echo "TEST: OK";
                                                            echo "<button type='submit' class='bottoncino-verde' style='top:8px;right:8px;'><i class='ph ph-floppy-disk'></i></button>";
                                                        } else {
                                                            // echo "TEST: KO";
                                                            echo "<button type='button' class='btn btn-alink top-0 end-0 font-30'><i class='ph-fill ph-prohibit'></i></button>";
                                                        }
                                                        echo "</form>";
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
                                                    // STAMPO L'ULTIMA RATA
                                                    if ($rata == $numRate) {
                                                        if ($numRateResto>0) {
                                                            $meseC = $meseC + $numRateResto;
                                                            // if ($fatturaImportoCustomEuro && $fatturaImportoCustomEuro!="" || $fatturaImportoCustomEuro==0) {
                                                            if ($fatturaImportoCustomEuro === "0" || $fatturaImportoCustomEuro>0) {
                                                                $importoRata = "$fatturaImportoCustomEuro.$fatturaImportoCustomCent";
                                                            } else {
                                                                $importoRata = ($importoMensile*$numRateResto)+$importoRataMensileSingoloAddon;
                                                                // echo "importo ultima rata: $importoRata = ($importoMensile * $numRateResto) + $importoRataMensileSingoloAddon<br>";
                                                                // echo "importo rata2: $importoRata";
                                                            }
                                                        } else {
                                                            if ($fatturaImportoCustomEuro==="0" || $fatturaImportoCustomEuro>0) {
                                                                $importoRata = "$fatturaImportoCustomEuro.$fatturaImportoCustomCent";
                                                            } else {
                                                                $importoRata = ($importoMensile*$contrattoFrequenza)+$importoRataMensileSingoloAddon;
                                                                // echo "importo ultima rata: $importoRata = ($importoMensile * $contrattoFrequenza) + $importoRataMensileSingoloAddon<br>";
                                                                // echo "importo rata3: $importoRata";
                                                            }
                                                            $meseC = $meseC + $contrattoFrequenza;
                                                        }
                                                        $importoRataV = number_format($importoRata,2,".","");
                                                        // echo "importo rataV: $importoRataV";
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
                                                                    $query_mov_fatt = new WP_Query( array( 'post_type' => 'movimenti', 'post_status' => 'publish', 'meta_query' => array(array('key' => 'movFattCollegata', 'value' => $fattId)), 'posts_per_page' => 1 ) );
                                                                    $movimentoGiaCollegato = $query_mov_fatt->have_posts();
                                                                    wp_reset_postdata();
                                                                    echo "<a class='bottoncino-brand' style='top:8px;right:8px' href='".home_url()."/fattura?fatt=$fattId'><i class='ph ph-eye'></i></a>";
                                                                    if ($movimentoGiaCollegato) {
                                                                        echo "<button type='button' class='bottoncino-grigio ms-3' title='Movimento già aggiunto per questa fattura' style='top:8px;right:8px' disabled><i class='ph ph-chart-line-up'></i></button>";
                                                                    } else {
                                                                        echo "<button type='button' class='bottoncino-verde ms-3' title='Aggiungi ai movimenti' style='top:8px;right:8px' onclick='aggiungiAiMovimentiContratto(this)' data-fatt-id='".esc_attr($fattId)."' data-contr-id='".esc_attr($contrId)."' data-contr-nome='".esc_attr($contrattoTitolo)."'><i class='ph ph-chart-line-up'></i></button>";
                                                                    }
                                                                }
                                                                // ripristinare se richiesto    
                                                                // echo "$fattFic $fattSdiFic $NCFic $NCSdiFic";
                                                            echo "</div>";
                                                        echo "</td>";
                                                        $importoRataIntero = ($fatturaImportoNetto != "" && !$fatturaImportoCustomEuro && $fatturaImportoCustomEuro!="0") ? (int)floor(floatval(str_replace(',', '.', $fatturaImportoNetto))) : (int)floor(floatval($importoRataV));
                                                        $importoRataValNum = ($fatturaImportoNetto != "" && !$fatturaImportoCustomEuro && $fatturaImportoCustomEuro!="0") ? floatval(str_replace(',', '.', $fatturaImportoNetto)) : floatval($importoRataV);
                                                        $importoRataCentesimi = sprintf('%02d', (int)round(fmod($importoRataValNum, 1) * 100));
                                                        echo "<td class='importoRata' data-importo-euro='".$importoRataIntero."' data-importo-cent='".$importoRataCentesimi."'>$importoRataVisivo € + IVA</td>";
                                                        echo "<td class='dataScadenza'>$giorno/$meseC/$annoC</td>";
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
                                                        echo "<td>";
                                                        if ($emettibilita>=0) {
                                                            echo "<strong class='testo-verde'>$emettibilita giorni</strong>";
                                                        } else {
                                                            echo "<strong class='testo-rosso'>$emettibilita giorni</strong>";
                                                        }
                                                        if ($contrattoStato!="Disdetto" && $contrattoStato!="Variato") {
                                                                if ($ultimaFatt == $rata) {
                                                                    echo "<form action='".home_url()."/crea-fattura' method='POST'>";
                                                                        echo "<input name='fattContrID' value='$contrId' type='text' class='d-none'>";
                                                                        echo "<input name='NumFatt' value='$rata' type='text' class='d-none'>";
                                                                        echo "<input name='ImportoRata' value='$importoRataV' type='text' class='d-none'>";
                                                                        echo "<input name='ImportoIva' value='$importoIva' type='text' class='d-none'>";
                                                                            if ($permessoFatturare==$rata) {
                                                                                echo "<button type='submit' class='bottoncino-verde' style='top:8px;right:8px;'><i class='ph ph-floppy-disk'></i></button>";
                                                                            } else {
                                                                                echo "<button type='button' class='bottoncino-rosso' data-bs-toggle='modal' data-bs-target='#verificaPassword'><i class='ph-fill ph-lock-key'></i></button>";
                                                                            }
                                                                    echo "</form>";
                                                                }
                                                            } else {
                                                                echo "<button type='button' class='btn btn-alink top-0 end-0 font-30'><i class='ph-fill ph-prohibit'></i></button>";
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
                                                    // STAMPO LE RATE SUCCESSIVE
                                                    // echo "Rata successiva";
                                                    // echo "Multi rata: $rata/$numRate";
                                                    if ($rata == 1 && $contrattoPrimaRata) {
                                                        $importoRata = ($contrattoPrimaRata)+$importoRataMensileSingoloAddon;
                                                        
                                                    } else {
                                                        // if ($fatturaImportoCustomEuro!="" || $fatturaImportoCustomEuro==0) {
                                                        if ($fatturaImportoCustomEuro === "0" || $fatturaImportoCustomEuro>0) {
                                                            $importoRata = "$fatturaImportoCustomEuro.$fatturaImportoCustomCent";
                                                            // echo "-------------------- imp cust 0 o magg 0 - $rata";
                                                        } else {
                                                            $importoRata = ($importoMensile*$contrattoFrequenza)+$importoRataMensileSingoloAddon;
                                                        }
                                                    }
                                                    // echo "importo rata $rata: $importoRata<br>";
                                                    $importoRataV = number_format($importoRata,2,".","");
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
                                                                    $query_mov_fatt = new WP_Query( array( 'post_type' => 'movimenti', 'post_status' => 'publish', 'meta_query' => array(array('key' => 'movFattCollegata', 'value' => $fattId)), 'posts_per_page' => 1 ) );
                                                                    $movimentoGiaCollegato = $query_mov_fatt->have_posts();
                                                                    wp_reset_postdata();
                                                                    echo "<a class='bottoncino-brand' style='top:8px;right:8px' href='".home_url()."/fattura?fatt=$fattId'><i class='ph ph-eye'></i></a>";
                                                                    if ($movimentoGiaCollegato) {
                                                                        echo "<button type='button' class='bottoncino-grigio ms-3' title='Movimento già aggiunto per questa fattura' style='top:8px;right:8px' disabled><i class='ph ph-chart-line-up'></i></button>";
                                                                    } else {
                                                                        echo "<button type='button' class='bottoncino-verde ms-3' title='Aggiungi ai movimenti' style='top:8px;right:8px' onclick='aggiungiAiMovimentiContratto(this)' data-fatt-id='".esc_attr($fattId)."' data-contr-id='".esc_attr($contrId)."' data-contr-nome='".esc_attr($contrattoTitolo)."'><i class='ph ph-chart-line-up'></i></button>";
                                                                    }
                                                                }
                                                                // $fattFic = $fatturaIDFic !="" ? "<i class='ph ph-file font-30 ms-2'></i>" : "<i class='ph ph-file font-30 ms-2 testo-grigio'></i>";
                                                                // $fattSdiFic = $fatturaDataFic !="" ? "<i class='ph ph-file-arrow-up font-30 ms-2'></i>" : "<i class='ph ph-file-arrow-up font-30 ms-2 testo-grigio'></i>";
                                                                // $NCFic = $notacreditoEsitoFic || $notacreditoEsitoFic !="" ? "<i class='ph ph-file-x font-30 ms-2 testo-blu'></i>" : "<i class='ph ph-file-x font-30 ms-2 testo-grigio'></i>";
                                                                // $NCSdiFic = $notacreditoEsitoDataFic !="" ? "<i class='ph ph-file-arrow-up font-30 ms-2 testo-blu'></i>" : "<i class='ph ph-file-arrow-up font-30 ms-2 testo-grigio'></i>";
                                                                
                                                                // ripristinare se richiesto
                                                                // echo "$fattFic $fattSdiFic $NCFic $NCSdiFic";
                                                            echo "</div>";
                                                        echo "</td>";
                                                        $importoRataIntero = ($fatturaImportoNetto != "" && !$fatturaImportoCustomEuro && $fatturaImportoCustomEuro!="0") ? (int)floor(floatval(str_replace(',', '.', $fatturaImportoNetto))) : (int)floor(floatval($importoRataV));
                                                        $importoRataValNum = ($fatturaImportoNetto != "" && !$fatturaImportoCustomEuro && $fatturaImportoCustomEuro!="0") ? floatval(str_replace(',', '.', $fatturaImportoNetto)) : floatval($importoRataV);
                                                        $importoRataCentesimi = sprintf('%02d', (int)round(fmod($importoRataValNum, 1) * 100));
                                                        echo "<td class='importoRata' data-importo-euro='".$importoRataIntero."' data-importo-cent='".$importoRataCentesimi."'>$importoRataVisivo € + IVA</td>";
                                                        echo "<td class='dataScadenza'>$giorno/$meseC/$annoC</td>";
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
                                                        echo "<td>";
                                                        if ($emettibilita>=0) {
                                                            echo "<strong class='testo-verde'>$emettibilita giorni</strong>";
                                                        } else {
                                                            echo "<strong class='testo-rosso'>$emettibilita giorni</strong>";
                                                        }
                                                        if ($contrattoStato!="Disdetto" && $contrattoStato!="Variato") {// RIPRISTINARE
                                                            if ($ultimaFatt == $rata) {
                                                                echo "<form action='".home_url()."/crea-fattura' method='POST'>";
                                                                echo "<input name='fattContrID' value='$contrId' type='text' class='d-none'>";
                                                                echo "<input name='NumFatt' value='$rata' type='text' class='d-none'>";
                                                                echo "<input name='ImportoRata' value='$importoRataV' type='text' class='d-none'>";
                                                                    if ($rata != 1) {
                                                                        if ($permessoFatturare==$rata) {
                                                                            echo "<button type='submit' class='bottoncino-verde' style='top:8px;right:8px;'><i class='ph ph-floppy-disk'></i></button>";
                                                                        } else {
                                                                            echo "<button type='button' class='bottoncino-rosso' data-bs-toggle='modal' data-bs-target='#verificaPassword'><i class='ph-fill ph-lock-key'></i></button>";
                                                                        }
                                                                    } else {
                                                                        echo "<button type='submit' class='bottoncino-verde' style='top:8px;right:8px;'><i class='ph ph-floppy-disk'></i></button>";
                                                                    }
                                                                echo "</form>";
                                                            }
                                                            } else {// RIPRISTINARE
                                                                echo "<button type='button' class='btn btn-alink top-0 end-0 font-30'><i class='ph-fill ph-prohibit'></i></button>";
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
                                                echo "<td class='prodDescr'><a href='".home_url()."/prodotto?prd=$prodotto' target='_blank'>$prodNome <i class='ph-fill ph-arrow-square-out'></i></a></td>";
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
                        <p>Aggiungendo uno o più addon a questa vendita, il relativo importo totale verrà diviso per il numero di rate di questo contratto e il risultato verrà aggiunto alle sole rate mancanti.</p>
                        <div id='elencoProdotti' class='table-responsive mb-4'>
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
                            <form action='<?php echo home_url(); ?>/contratto-aggiorna-addon' method='POST' class="d-flex justify-content-start align-items-center mb-4">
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
                            <h3><strong>Importo da scalare</strong></h3>
                            <p>L'importo da scalare verrà diviso per il numero di rate di questo contratto e il risultato verrà <strong>sottratto</strong> alle sole rate mancanti.</p>
                            <form action="<?php echo home_url(); ?>/scalare-importo" method="post" class="d-flex justify-content-start align-items-center">
                                <?php wp_nonce_field('scalare_importo_action', 'scalare_importo_nonce'); ?>
                                <input type="hidden" name="contrId" value="<?php echo esc_attr($contrId); ?>">
                                <input type="number" name="importoDaScalareEuro" id="importoDaScalareEuro" value="<?php echo $importoDaScalareEuro; ?>" class="form-control" style="width:100px" min="0" step="1" pattern="[0-9]+" onchange="aggiornaBottoniScalaImporto()">
                                <p class="mb-0 mx-2">,</p>
                                <input type="number" name="importoDaScalareCent" id="importoDaScalareCent" value="<?php echo $importoDaScalareCent; ?>" class="form-control" style="width:100px" min="0" max="99" step="1" pattern="[0-9]{1,2}" onchange="aggiornaBottoniScalaImporto()">
                                <p class="mb-0 ms-2">€</p>
                                <button type="submit" id="btnScalaImporto" class="btn btn-verde ms-3 d-none">Scala importo</button>
                                <button type="button" id="btnAnnullaScala" class="btn btn-grigio ms-3">Annulla</button>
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
                                    <?php echo wp_get_attachment_image( $attachment->ID, 'thumbnail' );
                                    $allegato = home_url()."/".$attachment->post_title;?>
                                    <a href="<?php echo $allegato;?>" download class="position-absolute top-0 start-100 translate-middle bottoncino-verde" style="box-shadow:4px 4px 8px rgba(0,0,0,0.25)"><i class="ph ph-download-simple"></i></a>
                                    <a title="elimina allegato" href="<?php echo home_url(); ?>/cancella-file?IDfile=<?php echo $IDfile;?>&rdc=contratto&pTp=contr&pID=<?php echo $contrId;?>" class="position-absolute top-0 start-100 translate-middle bottoncino-rosso" style="box-shadow:4px 4px 8px rgba(0,0,0,0.25)"><i class="ph ph-trash"></i></a>
                                </div>
                                <a href="<?php echo $allegato;?>" class="text-center" target="_blank">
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
                            <form action="<?php echo home_url(); ?>/carica-file?rdc=contratto&pTp=contr&pID=<?php echo $contrId;?>" method="post" enctype="multipart/form-data" class="d-flex justify-content-start align-items-start">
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

<div class="modal fade" id="verificaPassword" tabindex="-1" aria-labelledby="verificaPasswordLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="verificaPasswordLabel">Verifica password</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/verifica-password-fattura" name="verificaPassword">
                <?php wp_nonce_field('verifica_password_fattura_action', 'verifica_password_fattura_nonce'); ?>
                <div class="modal-body">
                    
                        <p class="col-12">Inserisci la password per emettere la fattura:</p>
                        <div class="d-flex align-items-center" style="width:fit-content;">
                            <input type='password' id='passwordRata' name='passwordRata' value='' class="form-control" placeholder="Password" style="width:200px">
                            <button type="button" class="bottoncino-verde ms-2" id="togglePasswordRata" onclick="togglePasswordVisibility('passwordRata', 'togglePasswordRata')">
                                <i class="ph ph-eye" id="iconPasswordRata"></i>
                            </button>
                        </div>
                        <input type='text' name='contrId' value='<?php echo $contrId;?>' class="d-none">
                        <input tyep="text" name="numeroRataDaSbloccare" value='<?php echo $ultimaFatt;?>' class="d-none">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" id="btnVerificaPassword" class="btn btn-verde">Verifica</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modale "Aggiungi ai movimenti": stessa struttura di #nuovoMov in elenco-movimenti.php, campi non popolati (si popoleranno via JS onclick) -->
<div class="modal fade" id="nuovoMovContratto" tabindex="-1" aria-labelledby="nuovoMovContrattoLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="nuovoMovContrattoLabel">Nuovo movimento</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/nuovo-movimento" name="registraNuovoMovContratto" onsubmit="return false;">
                <?php wp_nonce_field('nuovo_movimento_action', '_wpnonce'); ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <p class="font-12"><em>Per modificare i valori delle select "tipo", "core", "stato", "tag" e "verifica", chiudi questa finestra e fai click sul bottone <i class="ph-fill ph-gear-six testo-blu font-20"></i></em></p>
                            <input type="hidden" name="nuovoMovFattCollegata" id="nuovoMovFattCollegata" value="">
                        </div>
                        <div class='mb-3 col-12 col-md-4'>
                            <label for='nuovoMovDataInserimento' class="testo-blu">Data inserimento*</label>
                            <input type='date' name='nuovoMovDataInserimento' id='nuovoMovDataInserimento' class='form-control' value=''>
                        </div>
                        <div class='mb-3 col-12 col-md-4'>
                            <label for='nuovoMovDataFlusso'>Data flusso</label>
                            <input type='date' name='nuovoMovDataFlusso' id='nuovoMovDataFlusso' class='form-control' value=''>
                        </div>
                        <div class='mb-3 col-12 col-md-4'>
                            <label for='nuovoMovRagSoc' class="testo-blu">Ragione sociale*</label>
                            <input type='hidden' name='nuovoMovRagSoc' id='nuovoMovRagSoc' value='<?php echo esc_attr($contrattoEmittente); ?>'>
                            <p class="mb-0 form-control-plaintext"><?php echo esc_html($emittNome); ?></p>
                        </div>
                        <div class='mb-3 col-12 col-md-4'>
                            <label for='nuovoMovTipo' class="testo-blu">Tipo*</label>
                            <input type='text' name='nuovoMovTipo' id='nuovoMovTipo' class='form-control' value='Entrata' readonly>
                        </div>
                        <div class='mb-3 col-12 col-md-4'>
                            <label for='nuovoMovCore'>Core</label>
                            <select name='nuovoMovCore' id='nuovoMovCore' class='form-select'>
                                <option value=''>Scegli il core...</option>
                                <?php for ($core = 0; $core < $elencoCoreMovTot; $core++) {
                                    echo '<option value="' . esc_attr($elencoCoreMovArray[$core]) . '">' . esc_html($elencoCoreMovArray[$core]) . '</option>';
                                } ?>
                            </select>
                        </div>
                        <div class='mb-3 col-12 col-md-4'>
                            <label for='nuovoMovCausale'>Causale</label>
                            <input type='text' name='nuovoMovCausale' id='nuovoMovCausale' class='form-control' value=''>
                        </div>
                        <h4 class="col-12 bg-light mb-0 py-3 testo-blu">Destinatario*</h4>
                        <div class="col-12 bg-light pb-4 mb-3">
                        <?php
                        $postTypeDestinatario = $contrattoCliente ? get_post_type($contrattoCliente) : '';
                        $etichettaDestinatario = (isset($kliTipo) && $kliTipo === 'privato')
                            ? trim((isset($kliNome) ? $kliNome : '') . ' ' . (isset($kliCognome) ? $kliCognome : ''))
                            : (isset($kliAziendaNome) ? $kliAziendaNome : ($contrattoCliente ? get_the_title($contrattoCliente) : ''));
                        ?>
                        <input type='hidden' name='nuovoMovDestinatario' value='<?php echo esc_attr($contrattoCliente); ?>'>
                        <input type='hidden' name='nuovoMovDestinatarioTipo' value='<?php echo esc_attr($postTypeDestinatario); ?>'>
                        <p class="mb-0 form-control-plaintext"><?php echo esc_html($etichettaDestinatario); ?></p>
                        </div>
                        <div class='mb-3 col-12 col-md-4'>
                            <label for='nuovoMovStato'>Stato</label>
                            <select name='nuovoMovStato' id='nuovoMovStato' class='form-select'>
                                <option value=''>Scegli...</option>
                                <?php for ($stato = 0; $stato < $elencoStatiMovTot; $stato++) {
                                    echo '<option value="' . esc_attr($elencoStatiMovArray[$stato]) . '">' . esc_html($elencoStatiMovArray[$stato]) . '</option>';
                                } ?>
                            </select>
                        </div>
                        <div class='mb-3 col-12 col-md-4'>
                            <label for='nuovoMovTag'>Tag</label>
                            <select name='nuovoMovTag' id='nuovoMovTag' class='form-select'>
                                <option value=''>Scegli...</option>
                                <?php for ($tag = 0; $tag < $elencoTagMovTot; $tag++) {
                                    echo '<option value="' . esc_attr($elencoTagMovArray[$tag]) . '">' . esc_html($elencoTagMovArray[$tag]) . '</option>';
                                } ?>
                            </select>
                        </div>
                        <div class='mb-3 col-12 col-md-4'>
                            <label for='nuovoMovVerifica'>Verifica</label>
                            <select name='nuovoMovVerifica' id='nuovoMovVerifica' class='form-select'>
                                <option value=''>Scegli...</option>
                                <?php for ($verifica = 0; $verifica < $elencoVerificheMovTot; $verifica++) {
                                    echo '<option value="' . esc_attr($elencoVerificheMovArray[$verifica]) . '">' . esc_html($elencoVerificheMovArray[$verifica]) . '</option>';
                                } ?>
                            </select>
                        </div>
                        <div class='mb-3 col-12 col-md-5'>
                            <label for='nuovoMovImporto' class="testo-blu">Importo*</label>
                            <div class="d-flex justify-content-start align-items-center">
                                <input type='number' onchange='calcolaIVAMov()' name='nuovoMovImporto' id='nuovoMovImporto' class='form-control' value='' readonly>,
                                <input type='number' onchange='calcolaIVAMov()' name='nuovoMovImportoCent' id='nuovoMovImportoCent' class='form-control' value='00' min='0' max='99' step='1' readonly> <p class="mb-0 mx-2">€</p>
                            </div>
                        </div>
                        <div class='mb-3 col-12 col-md-2'>
                            <label for='nuovoMovTipoIVA' class="testo-blu">Percentuale IVA*</label>
                            <select name='nuovoMovTipoIVA' id='nuovoMovTipoIVA' class='form-select' onchange='calcolaIVAMov()'>
                                <option value=''>Scegli l&apos;IVA...</option>
                                <?php for ($iva = 0; $iva < $tutteIvaPercTot; $iva++) {
                                    echo '<option value="' . esc_attr($tutteIvaPerc[$iva]) . '">' . esc_html($tutteIvaPerc[$iva]) . '</option>';
                                } ?>
                            </select>
                        </div>
                        <div class='mb-3 col-12 col-md-5'>
                            <label for='nuovoMovIVA' class="testo-blu">IVA*</label>
                            <div class="d-flex justify-content-start align-items-center">
                                <input type='number' name='nuovoMovIVA' id='nuovoMovIVA' class='form-control bg-light' value='' step='0.01' readonly> <p class="mb-0 mx-2">€</p>
                            </div>
                        </div>
                        <div class='mb-3 col-12 d-none'>
                            <h4>Ricorrente?</h4>
                            <div class="d-flex justify-content-start align-items-center">
                                <p class="mb-0 mx-2">Numero di ricorrenze: </p>
                                <input type='number' name='nuovoMovRipete' id='nuovoMovRipete' class='form-control' value='1' step='1' min='1' style="width: 100px;" readonly>
                                <p class="mb-0 mx-2">Frequenza in mesi: </p>
                                <input type='number' name='nuovoMovFrequenza' id='nuovoMovFrequenza' class='form-control' value='' step='1' min='1' style="width: 100px;">
                            </div>
                        </div>
                        <div class='mb-3 col-12 d-none'>
                            <p class="text-muted font-12">Lascia vuoto se non ricorrente, altrimenti inserisci il numero di volte e la frequenza in mesi<br>
                            Se è ricorrente, il movimento verrà ripetuto per il numero di volte specificato e le date verranno calcolate automaticamente in base alle volte e alla frequenza</p>
                        </div>
                        <div class='mb-3 col-12'>
                            <label for='nuovoMovNote'>Note</label>
                            <textarea name='nuovoMovNote' id='nuovoMovNote' class='form-control'></textarea>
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

function togglePasswordVisibility(inputId, buttonId) {
    var input = document.getElementById(inputId);
    var icon = document.getElementById('iconPasswordRata');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('ph-eye');
        icon.classList.add('ph-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('ph-eye-slash');
        icon.classList.add('ph-eye');
    }
}

// Gestione cambio contratto selezionato
jQuery(document).ready(function($) {
    $('#contrattoSelezionato').on('change', function() {
        var contrattoId = $(this).val();
        $('#cambiaContrattoVenditaCollegata').val(contrattoId);
        
        // Attiva il bottone Salva se è stato selezionato un contratto
        if (contrattoId !== '') {
            $('#cambiaStatoContratto').show();
        } else {
            $('#cambiaStatoContratto').hide();
        }
    });
});

// Funzione per aggiornare la visibilità dei bottoni Scala importo e Annulla
function aggiornaBottoniScalaImporto() {
    var euro = parseFloat(document.getElementById('importoDaScalareEuro').value) || 0;
    var cent = parseFloat(document.getElementById('importoDaScalareCent').value) || 0;
    var btnScala = document.getElementById('btnScalaImporto');
    var btnAnnulla = document.getElementById('btnAnnullaScala');
    
    if (euro > 0 || cent > 0) {
        // Almeno uno dei due campi è maggiore di zero: mostra Scala importo, nascondi Annulla
        btnScala.classList.remove('d-none');
        btnAnnulla.classList.add('d-none');
    } else {
        // Entrambi i campi sono zero: nascondi Scala importo, mostra Annulla
        btnScala.classList.add('d-none');
        btnAnnulla.classList.remove('d-none');
    }
}
</script>
<?php get_footer('vuoto');?>