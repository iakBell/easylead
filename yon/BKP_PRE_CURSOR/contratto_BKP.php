<?php
/*Template name: configura contratto BKP*/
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
$elencoStatiFatture = ["Non saldata","Saldata parzialmente","Saldata","Nota di credito"];
$elencoStatiFattureColori = ["#fff6a9","#fdd7b6","#cfffb3","#ff929c"];
//se questa var esiste allora si è di ritorno da un salva ?>
<div class="wrap noPrint" style="margin-left:4.5rem">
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
                            // $contrattoSconto = get_post_meta($post->ID, 'contrattoSconto', true);// ELIMINARE
                            // $contrattoTipoSconto = get_post_meta($post->ID, 'contrattoTipoSconto', true);// ELIMINARE
                            $contrattoAutore = get_post_meta($post->ID, 'contrattoAutore', true);
                            $contrattoTotImponibile = get_post_meta($post->ID, 'contrattoTotImponibile', true);
                            $contrattoIva = get_post_meta($post->ID, 'contrattoIva', true);
                            $contrattoMeseUT = get_post_meta($post->ID, 'contrattoMeseUT', true);
                            $contrElencoAddon = get_post_meta($post->ID, 'contrElencoAddon', true);
                            $contrElencoAddonRataPartenza = get_post_meta($post->ID, 'contrElencoAddonRataPartenza', true);
                            $contrElencoAddonArray = explode(',', $contrElencoAddon);
                            $quantiPrev = count($contrElencoAddonArray);
                            // echo "-------------------------------------------------$contrattoMeseUT";
                            // echo "elenco QTA prod: $prevElencoQtaProd";
                            if ($contrattoElencoIdProdotti && $contrattoElencoIdProdotti!="") {
                                $contrattoElencoIdProdottiArray = explode(",", $contrattoElencoIdProdotti);
                                $contrattoElencoIdProdottiArrayTot = count($contrattoElencoIdProdottiArray);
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
                                }
                            }
                        }
                    }
                ?>
                <h1 class="py-3 text-center mb-0 pt-4  "><strong><?php echo $contrattoTitolo;?></strong></h1>
                <div class="w-100 border-bottom mb-4"></diV>
                <div class="row">
                    <div class="col-12 col-md-3">
                        <p class="mb-0"><strong>Contratto N. <?php echo $contrattoNumero."/".$contrattoAnno;?></strong></p>
                    </div>
                    <div class="col-12 col-md-3">
                        <p class="mb-0"><strong>Data inizio: </strong><?php echo $contrattoDataInizio;?></p>
                    </div>
                    <div class="col-12 col-md-3 d-flex justify-content-start align-items-center">
                        <?php 
                        $elencoStatiArray = ['Bozza','Emesso','Firmato','Iniziato','In essere','In scadenza','Disdetto','Rinnovato'];
                        $elencoStatiArrayTot = count($elencoStatiArray);            
                        echo "<p class='mb-0 me-2'><strong>Stato:</strong></p>";
                        echo "<select id='contrattoStato' name='contrattoStato' class='form-select' style='width:140px;''>";
                        for ($stato = 0;$stato<$elencoStatiArrayTot;$stato++) {
                            if ($elencoStatiArray[$stato]== $contrattoStato) {
                                echo "<option value='$elencoStatiArray[$stato]' selected>$elencoStatiArray[$stato]</option>";
                            } else {
                                echo "<option value='$elencoStatiArray[$stato]'>$elencoStatiArray[$stato]</option>";
                            }
                        }
                        echo "</select>";
                        echo "</div>";
                        $the_queryPrev = new WP_Query( array( 'post_type' => 'preventivi', 'page_id' => $contrattoPrevRif));//carico tutte le campagne
                        if ( $the_queryPrev->have_posts() ) {
                            while ( $the_queryPrev->have_posts() ) {
                                $the_queryPrev->the_post();
                                $prevPrincID = get_the_ID();
                                $titoloPrev = get_the_title();
                            }
                        }
                        ?>
                    <div class="col-12 col-md-3">
                        <p class='mb-0'><strong>Preventivo di riferimento:</strong> <?php echo $titoloPrev;?></p>
                    </div>
                </div>
                <div class="row mb-3 justify-content-start align-items-start">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-12 col-md-3">
                                <p class="mb-0  "><strong>Emittente:</strong> <?php echo $emittNome;?></p>
                            </div>
                            <div class="col-12 col-md-3">
                                <p class="mb-0  "><strong>Cliente:</strong> <?php echo $kliNome." ".$kliCognome.$kliAziendaNome;?></p>
                            </div>
                            <div class="col-md-6 d-none d-md-block"></div>
                            <div class="col-12 col-md-3">
                                <p class="mb-0  "><strong>Imponibile:</strong> <?php echo $contrattoTotImponibile." €";?></p>
                            </div>
                            <div class="col-12 col-md-3">
                                <p class="mb-0  "><strong>IVA:</strong> <?php echo $contrattoIva." €";?></p>
                            </div>
                            <div class="col-12 col-md-3">
                                <?php 
                                $contrattoTotImponibileN = str_replace(",",".",$contrattoTotImponibile);
                                $contrattoIvaN = str_replace(",",".",$contrattoIva);
                                $totContr = $contrattoTotImponibileN + $contrattoIvaN;?>
                                <p class="mb-0  "><strong>Totale:</strong> <?php echo $totContr." €";?></p>
                            </div>
                            <div class="col-md-3 d-none d-md-block"></div>
                            <div class="col-md-3 d-none d-md-block"></div>
                            <div class="col-12 col-md-3">
                                <p class="mb-0  "><strong>Durata del contratto:</strong> <?php echo $contrattoDurata;?> mesi</p>
                            </div>
                            <div class="col-12 col-md-3">
                                <?php if ($contrattoFrequenza==1) {?>
                                <p class="mb-0  "><strong>Frequenza di fatturazione:</strong> <?php echo $contrattoFrequenza;?> mese</p>
                                <?php } else { ?>
                                    <p class="mb-0  "><strong>Frequenza di fatturazione:</strong> <?php echo $contrattoFrequenza;?> mesi</p>
                                <?php } ?>
                            </div>
                            <div class="col-12 col-md-3">
                                <p class="mb-0  "><strong>Mese fatturaz. prima rata:</strong> <?php echo $contrattoMeseUT;?></p>
                            </div>
                            <div class="col-12">
                                <p class="mb-0  "><strong>Rate:</strong></p>
                            </div>
                        
                            <?php 
                            // creo il piano di rateizzazione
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
                            $importoMensile = $contrattoTotImponibileN/$contrattoDurata;
                            // VERIFCA SE CI SIANO ADDON
                            // se l'elenco addon è != ""
                            if 
                            // Carico gli addon (preventivi in lista)
                            $importoMenisleDaAddon =0;
                            $the_queryAddon = new WP_Query( array( 'post_type' => 'preventivi') );
                            if ( $the_queryAddon->have_posts() ) {
                                while ( $the_queryAddon->have_posts() ) {
                                    $the_queryAddon->the_post();
                                    $IdPrevInElenco = get_the_ID();
                                    for ($addOn =1; $addOn < $quantiPrev; $addOn++) {
                                        if ($IdPrevInElenco == $contrElencoAddonArray[$addOn]) {
                                            $prevTotImponibile = get_post_meta($post->ID, 'prevTotImponibile', true);// DATO X CONTRATTO
                                            echo "Importo addon: $prevTotImponibile<br>";
                                        }
                                    }
                                }
                            }
                            // se ce ne sono, calcolo il loro importo mensile
                            // sommo i vari importi mensili degli addon
                            // li aggiungo alla rata solo se <= a quella di partenza

                            echo "<div class='col-12 d-flex justify-content-evenly align-items-center flex-wrap bg-white py-4'>";
                            $meseC = $mese;
                            $annoC = $anno;
                            $dataOggi = date_create("now");
                            // echo "Oggi:".$dataOggi->format("Y-n-j")."<br>";
                            // echo $dataOggi->format("Y-n-j");
                            $testFatt = 1;
                            for ($rata=1;$rata<=$numRate;$rata++) {

                                // SISTEMA DI CARICAMENTO FATTURE GIÀ EMESSE
                                // inizialmente ipotizzo che la fattura ci sia e... 
                                if ($testFatt == 1) {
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
                                            $fatturaNotaStorno = get_post_meta($post->ID, 'fatturaNotaStorno', true);
                                            $fatturaNotaGenerale = get_post_meta($post->ID, 'fatturaNotaGenerale', true);
                                            $fatturaDataEffettivaArray = explode("-",$fatturaDataEffettiva);
                                            $fatturaDataEffettivaV = "$fatturaDataEffettivaArray[2]/$fatturaDataEffettivaArray[1]/$fatturaDataEffettivaArray[0]";
                                            // $fatturaDataEffettivaC = date_create($fatturaDataEffettiva);
                                            // $fatturaDataEffettivaV = $fatturaDataEffettivaC->format("j/n/Y");
                                            // echo "Emessa";
                                            $rataEsiste = 1;
                                            for ($sf=0; $sf<4; $sf++) {
                                                if ($elencoStatiFatture[$sf] == $fatturaStato) {
                                                    $coloreStato = $elencoStatiFattureColori[$sf];
                                                }
                                            }
                                        }
                                    } else {

                                        //... ma se non c'è la fattura...
                                        // ...imposto il test di caricamento a zero, così le prossime nemmeno le carica
                                        $testFatt = 0;
                                        $ultimaFatt = $rata;
                                        $fattId = NULL;
                                        // echo "Nessuna fattura emessa<br>";
                                        $coloreStato ="#e6e5e5";
                                    }
                                }
                                // TEST SE IL CONTRATTO È UNA TANTUM
                                if ($contrattoDurata == $contrattoFrequenza) {
                                // if ($contrattoMeseUT && $contrattoMeseUT!="") {
                                    echo "<div class='bg-ev-giallo px-3 py-2 rounded-4 shadow'>Nota: contratto di tipo UNA TANTUM</div>";
                                    // SE SÌ, STAMPO L'UNICA RATA
                                    $importoRata = $importoMensile*$contrattoFrequenza;
                                    $meseC = $meseC + $contrattoMeseUT;
                                    // echo $contrattoMeseUT;
                                    $importoRataVisivo = str_replace(".",",", $importoRata);
                                    if ($meseC > 12) {
                                        $meseC = $meseC-12;
                                        $annoC++;
                                    }
                                    echo "<div class='px-3 py-2 m-2 mb-4 rounded-4 position-relative shadow' style='background-color:$coloreStato'>";
                                    // if ($contrattoElencoFattureArray[$rataInElenco] !="") {
                                    if ($fattId && $fattId !="") {
                                        echo "<a class='bottoncino-brand position-absolute top-0 end-0' href='/fattura?fatt=$fattId'><i class='ph-bold ph-eye'></i></a>";
                                    }
                                    echo "<p class='me-3'>#$rata</p><p class='font-14'>Importo: <strong>$importoRataVisivo € + IVA</strong><br>Data scadenza: <strong>$giorno/$meseC/$annoC</strong><br>";
                                    $dataFatt = date_create($annoC."-".$meseC."-".$giorno);
                                    $dataDiff = date_diff($dataFatt,$dataOggi);
                                    $emettibilita = $dataDiff->format("%R%a");
                                    if ($emettibilita>=0) {
                                        echo "Emettibile da: <strong class='testo-verde'>$emettibilita giorni</strong><br>";
                                        if ($ultimaFatt == $rata) {
                                            echo "<form action='/crea-fattura' method='POST'>";
                                            echo "<input name='fattContrID' value='$contrId' type='text' class='d-none'>";
                                            echo "<input name='NumFatt' value='$rata' type='text' class='d-none'>";
                                            // echo "<input name='fattContrTitolo' value='$contrattoTitolo' type='text'>";
                                            // echo "<input name='fattTitolo' value='Rata n.$rata contr. n. $contrattoNumero/$contrattoAnno di $contrattoEmittente' type='text'>";
                                            // $dataOggiV = $dataOggi->format("Y-n-j");
                                            // echo "<input name='fattData' value='$dataOggiV' type='date'>";
                                            echo "<button type='submit' class='bottoncino-verde position-absolute top-0 end-0'><i class='ph-bold ph-floppy-disk'></i></button>";
                                            echo "</form>";
                                        }
                                    } else {
                                        echo "Emettibile tra: <strong class='testo-rosso'>$emettibilita giorni</strong><br>";
                                    }
                                    if ($rataEsiste == 1) {
                                        echo "Data emissione: <strong>$fatturaDataEffettiva</strong><br>";
                                        echo "Stato: <strong>$fatturaStato</strong>";
                                        $rataEsiste =0;
                                    } else {
                                        echo "<span class='font-14'>Data emissione: <em>Non emessa</em><br>";
                                        echo "Stato: - </span>";
                                    }
                                    echo "</p>";
                                    echo "</div>";
                                } else {
                                    // SE NON È UNA TANTUMA, STAMPO LE RATE
                                    // STAMPO LA RATA SE È TRA LA PRIMA E LA PENULTIMA
                                    if ($rata>0 && $rata <$numRate) {
                                        // echo "Rata successiva";
                                        // echo "Multi rata: $rata/$numRate";
                                        $importoRata = $importoMensile*$contrattoFrequenza;
                                        $importoRataV = number_format($importoRata,2);
                                        $importoRataVisivo = str_replace(".",",", $importoRataV);
                                        // $importoRataVisivo = str_replace(".",",", $importoRata);
                                        if ($rata == 1) {
                                            $meseC = $meseC + $contrattoMeseUT;
                                        } else {
                                            $meseC = $meseC + $contrattoFrequenza;
                                        }
                                        if ($meseC > 12) {
                                            $meseC = $meseC-12;
                                            $annoC++;
                                        }
                                        
                                        echo "<div class='px-3 py-2 m-2 mb-4 rounded-4 position-relative shadow' style='background-color:$coloreStato'>";
                                        // if ($contrattoElencoFattureArray[$rataInElenco] !="") {
                                        if ($fattId && $fattId !="") {
                                            echo "<a class='bottoncino-brand position-absolute top-0 end-0' href='/fattura?fatt=$fattId'><i class='ph-bold ph-eye'></i></a>";
                                        }
                                        echo "<p class='me-3'>#$rata</p> <p class='font-14'>Importo: <strong>$importoRataVisivo € + IVA</strong><br>Data scadenza: <strong>$giorno/$meseC/$annoC</strong><br>";
                                        $dataFatt = date_create($annoC."-".$meseC."-".$giorno);
                                        $dataDiff = date_diff($dataFatt,$dataOggi);
                                        $emettibilita = $dataDiff->format("%R%a");
                                        if ($emettibilita>=0) {
                                            echo "Emettibile da: <strong class='testo-verde'>$emettibilita giorni</strong><br>";
                                            if ($ultimaFatt == $rata) {
                                                echo "<form action='/crea-fattura' method='POST'>";
                                                echo "<input name='fattContrID' value='$contrId' type='text' class='d-none'>";
                                                echo "<input name='NumFatt' value='$rata' type='text' class='d-none'>";
                                                // echo "<input name='fattContrTitolo' value='$contrattoTitolo' type='text'>";
                                                // echo "<input name='fattTitolo' value='Rata n.$rata contr. n. $contrattoNumero/$contrattoAnno di $contrattoEmittente' type='text'>";
                                                // $dataOggiV = $dataOggi->format("Y-n-j");
                                                // echo "<input name='fattData' value='$dataOggiV' type='date'>";
                                                echo "<button type='submit' class='bottoncino-verde position-absolute top-0 end-0'><i class='ph-bold ph-floppy-disk'></i></button>";
                                                echo "</form>";
                                            }
                                        } else {
                                            echo "Emettibile tra: <strong class='testo-rosso'>$emettibilita giorni</strong><br>";
                                        }
                                        if ($rataEsiste == 1) {
                                            echo "Data emissione: <strong>$fatturaDataEffettiva</strong><br>";
                                            echo "Stato: <strong>$fatturaStato</strong>";
                                            $rataEsiste =0;
                                        } else {
                                            echo "<span class='font-14'>Data emissione: <em>Non emessa</em><br>";
                                            echo "Stato: - </span>";
                                        }
                                        echo "</p>";
                                    }
                                    // STAMPO L'ULTIMA RATA
                                    if ($rata == $numRate) {
                                        if ($numRateResto>0) {
                                            $meseC = $meseC + $numRateResto;
                                            $importoRata = $importoMensile*$numRateResto;
                                        } else {
                                            $importoRata = $importoMensile*$contrattoFrequenza;
                                            $meseC = $meseC + $contrattoFrequenza;
                                        }
                                        $importoRataV = number_format($importoRata,2);
                                        $importoRataVisivo = str_replace(".",",", $importoRataV);
                                        if ($meseC > 12) {
                                            $meseC = $meseC-12;
                                            $annoC++;
                                        }
                                        echo "<div class='px-3 py-2 m-2 mb-4 rounded-4 position-relative shadow' style='background-color:$coloreStato'>";
                                        // if ($contrattoElencoFattureArray[$rataInElenco] !="") {
                                        if ($fattId && $fattId !="") {
                                            echo "<a class='bottoncino-brand position-absolute top-0 end-0' href='/fattura?fatt=$fattId'><i class='ph-bold ph-eye'></i></a>";
                                        }
                                        echo "<p class='me-3'>#$rata</p><p class='font-14'>Importo: <strong>$importoRataVisivo € + IVA</strong><br>Data scadenza: <strong>$giorno/$meseC/$annoC</strong><br>";
                                        $dataFatt = date_create($annoC."-".$meseC."-".$giorno);
                                        $dataDiff = date_diff($dataFatt,$dataOggi);
                                        $emettibilita = $dataDiff->format("%R%a");
                                        if ($emettibilita>=0) {
                                            echo "Emettibile da: <strong class='testo-verde'>$emettibilita giorni</strong><br>";
                                            if ($ultimaFatt == $rata) {
                                                echo "<form action='/crea-fattura' method='POST'>";
                                                echo "<input name='fattContrID' value='$contrId' type='text' class='d-none'>";
                                                echo "<input name='NumFatt' value='$rata' type='text' class='d-none'>";
                                                // echo "<input name='fattContrTitolo' value='$contrattoTitolo' type='text'>";
                                                // echo "<input name='fattTitolo' value='Rata n.$rata contr. n. $contrattoNumero/$contrattoAnno di $contrattoEmittente' type='text'>";
                                                // $dataOggiV = $dataOggi->format("Y-n-j");
                                                // echo "<input name='fattData' value='$dataOggiV' type='date'>";
                                                echo "<button type='submit' class='bottoncino-verde position-absolute top-0 end-0'><i class='ph-bold ph-floppy-disk'></i></button>";
                                                echo "</form>";
                                            }
                                        } else {
                                            echo "Emettibile tra: <strong class='testo-rosso'>$emettibilita giorni</strong><br>";
                                        }
                                        if ($rataEsiste == 1) {
                                            echo "Data emissione: <strong>$fatturaDataEffettiva</strong><br>";
                                            echo "Stato: <strong>$fatturaStato</strong>";
                                            $rataEsiste =0;
                                        } else {
                                            echo "<span class='font-14'>Data emissione: <em>Non emessa</em><br>";
                                            echo "Stato: - </span>";
                                        }
                                        echo "</p>";
                                    }
                                    echo "</div>";
                                }
                            }
                            echo "Ultima rata: $ultimaFatt";
                            echo "</div>";
                            // echo "Mese: ---------------------------------------$mese";
                            ?>
                        </div>
                    </div>
                </div>
                <div class="row mb-3 justify-content-start align-items-center border-bottom pb-3">
                    <div class="col-12 my-5">
                        <h3><strong>Prodotti ereditati dal preventivo "<?php echo $titoloPrev;?>"</strong></h3>
                        <?php
                        if ($contrattoPrevRif && $contrattoPrevRif!= "") {
                            echo "<div id='elencoProdotti' class='table-responsive'>";
                            echo "<table class='table'>";
                            echo "<thead>";
                            echo "<tr>";
                            echo "<th scope='col'>NOME</th>";
                            echo "<th scope='col'>IMPORTO</th>";
                            echo "</tr>";
                            echo "</thead>";
                            echo "<tbody>";
                            if ($contrattoElencoIdProdottiArray && $contrattoElencoIdProdottiArray!="") {
                                $indicePrev =0;
                                foreach ($contrattoElencoIdProdottiArray as $prodotto) {
                                    $the_queryProd = new WP_Query( array( 'post_type' => 'prodotti', 'page_id' => $prodotto ) );
                                    if ( $the_queryProd->have_posts() ) {
                                            while ( $the_queryProd->have_posts() ) {
                                                // echo $indicePrev;
                                                $the_queryProd->the_post();
                                                $prodNome = get_post_meta($post->ID, 'prodNome', true);
                                                $prodDescrizione = get_post_meta($post->ID, 'prodDescrizione', true);
                                                $prodCodice = get_post_meta($post->ID, 'prodCodice', true);
                                                $prodEAN = get_post_meta($post->ID, 'prodEAN', true);
                                                $prodPrezzoAppo = get_post_meta($post->ID, 'prodPrezzo', true);
                                                $prodPrezzo = number_format($prodPrezzoAppo,2,",",".");
                                                $prodMarca = get_post_meta($post->ID, 'prodMarca', true);
                                                $prodListino = get_post_meta($post->ID, 'prodListino', true);
                                                $prodCategoria = get_post_meta($post->ID, 'prodCategoria', true);
                                                $prodTipologia = get_post_meta($post->ID, 'prodTipologia', true);
                                                $prodDisponibile = get_post_meta($post->ID, 'prodDisponibile', true);
                                                $prodIva = get_post_meta($post->ID, 'prodIva', true);
                                                $prodTit = get_the_title();
                                                echo "<tr class='singoloProdotto'>";
                                                echo "<td class='prodDescr'><strong>$prodNome</strong></td>";
                                                echo "<td class='prodPrezzoUnit'>$prodPrezzo € x $contrattoElencoQtaProdottiArray[$indicePrev]</td>";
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
                                        echo "<td>$contrElencoAddonRataPartenza[$c]</td>";
                                        echo "</tr>";
                                    }
                                }
                            }
                        } else {
                            echo "<tr>";
                            echo "<td colspan='3'><em>Nessun addon collegato a questo contratto</em></td>";
                            echo "</tr>";
                        }
                        echo "</tbody>";
                        echo "</table>";   
                        echo "</div>";
                        ?>
                        <div class="col-12">
                            <h4>Aggiungi nuovo addon</h4>
                        <form action='/contratto-aggiorna-addon' method='POST' class="d-flex justify-content-start align-items-center mb-4">
                            <p class="me-2 mb-0">Seleziona: </p>
                        <?php 
                        // $contrElencoAddonArray = explode(',', $contrElencoAddon);
                        // $quantiPrev = count($contrElencoAddonArray);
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
                        echo "<input type='text' value='$contrId' name='contrIDxAddon' id='contrIDxAddon' class='d-none'>";
                        echo "<input type='text' value='$contrattoTitolo' name='contrTitoloxAddon' id='contrTitoloxAddon' class='d-none'>";
                        echo "</form>";
                        echo "</div>";
                        ?>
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