<?php
/*Template name: fattura BKP*/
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


$fattIdPost = $_GET["fatt"];
// $importoNetto = $_GET["imp"];
// $importoNetto = str_replace(",",".",$importoNetto);
// echo "Importo rata: $importoNetto";
// $importoLordo = $importoNetto*1.22;
// $importoLordo = number_format($importoLordo,2);
// echo "Importo rata: $importoLordo";

$elencoStatiFatture = ["Non saldata","Saldata parzialmente","Saldata","Nota di credito"];
?>
<div class="wrap noPrint" style="margin-left:4.5rem">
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
                        $fatturaContrRif = get_post_meta($post->ID, 'fatturaContrRif', true);
                        $fatturaDataEffettiva = get_post_meta($post->ID, 'fatturaDataEffettiva', true);
                        $fatturaNotaInserimento = get_post_meta($post->ID, 'fatturaNotaInserimento', true);
                        $fatturaNotaStorno = get_post_meta($post->ID, 'fatturaNotaStorno', true);
                        $fatturaNotaGenerale = get_post_meta($post->ID, 'fatturaNotaGenerale', true);
                        $fatturaImportoNetto = get_post_meta($post->ID, 'fatturaImportoNetto', true);
                        $importoNetto = str_replace(",",".",$fatturaImportoNetto);
                        // echo "Importo rata: $importoNetto";
                        $importoLordo = $importoNetto*1.22;
                        $importoLordo = number_format($importoLordo,2);
                        // echo "Importo rata: $importoLordo";
                        $fatturaDataEffettivaArray = explode("/",$fatturaDataEffettiva);
                        $fatturaDataEffettivaEng = $fatturaDataEffettivaArray[2]."-".$fatturaDataEffettivaArray[1]."-".$fatturaDataEffettivaArray[0];
                        $fatturaIDFic = get_post_meta($post->ID, 'fatturaIDFic', true);
                        $fatturaDataFic = get_post_meta($post->ID, 'fatturaDataFic', true);
                        $fatturaEsitoFic = get_post_meta($post->ID, 'fatturaEsitoFic', true);
                        $fatturaEsitoDataFic = get_post_meta($post->ID, 'fatturaEsitoDataFic', true);
                        $fatturaProforma = get_post_meta($post->ID, 'fatturaProforma', true);
                        $fatturaPayId = get_post_meta($post->ID, 'fatturaPayId', true);
                        $fatturaDuedate = get_post_meta($post->ID, 'fatturaDuedate', true);
                        $fatturaStatoFic = get_post_meta($post->ID, 'fatturaStatoFic', true);
                        $fatturaProformaArray = explode(",", $fatturaProforma);
                    }
                }

                if ($fatturaIDFic && $fatturaIDFic !="") {

                    // VERIFICA CORRETTEZZA XML SU FiC
                    $curl = curl_init();
                    $urlVerifica = "https://api-v2.fattureincloud.it/c/1148883/issued_documents/$fatturaIDFic/e_invoice/xml_verify";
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
                            'Authorization: Bearer a/eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJyZWYiOiJVWmdEUGxUSVRLbnU1YmZpbXlZdW1jeVdlVTBhaDFQaiJ9.jiVrKc4XN94v9kDt0mmTbE92BFeEwKGctrGo2tPYqGw'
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

                // QUESTO FILE SERVE SOLO PER CONFIGURARE, LA CREAZIONE O MODIFICA VA SPOSTATA SU UN ALTRO FILE
                    // echo "prevId =$prevId";
                    $the_queryContratto = new WP_Query( array( 'post_type' => 'contratti','page_id' => $fatturaContrRif ) );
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
                            $contrattoModPagamentoNome = get_post_meta($post->ID, 'contrattoModPagamentoNome', true);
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
                        }
                    }
                     // CARICO I DATI DEL CLIENTE IN CASO DOVESSERO ESSERE UTILI
                    $the_queryKliente = new WP_Query( array( 'post_type' => 'klienti','page_id' => $contrattoCliente ) );
                    if ( $the_queryKliente->have_posts() ) {
                        while ( $the_queryKliente->have_posts() ) {
                            $the_queryKliente->the_post();
                            $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                            $kliCodiceDestinatario = get_post_meta($post->ID, 'kliCodiceDestinatario', true);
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
                            $emittFicEmail = get_post_meta($post->ID, 'emittFicEmail', true);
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
                    $titoloPag = "Fattura N. $fatturaNum del Contratto $contrattoNumero/$contrattoAnno di $emittNome";
                ?>
                <h1 class="py-3 text-center mb-4 pt-4  "><strong><?php echo $titoloPag;?></strong></h1>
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
                                        <td><?php echo $kliNome." ".$kliCognome.$kliAziendaNome;?></td>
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
                                        $elencoStatiArray = ['Bozza','Emesso','Firmato','Iniziato','In essere','In scadenza','Disdetto','Rinnovato'];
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
                    <div class="col-12 border-bottom mb-4"></div>
                    <form class="col-12 text-black" method='POST' action='/aggiorna-fattura'>
                        <div class="row">
                            <div class="col-12 col-md-6 mb-4">
                                <h3 class="font-700 text-uppercase">Dati della fattura</h3>
                                <div class="d-none">
                                    <label>ID interno <input type="text" id="fattId" name="fattId" value="<?php echo $fattId;?>" class="form-control w-40"></label>
                                    <label>ID contratto di riferimento <input type="text" id="fatturaContrRif" name="fatturaContrRif" value="<?php echo $fatturaContrRif;?>" class="form-control w-40"></label>
                                    <label>Numero fattura <input type="text" id="fatturaNum" name="fatturaNum" value="<?php echo $fatturaNum;?>" class="form-control w-40"></label>
                                </div>
                                <p class=""><strong>Numero di fattura:</strong> <?php echo $fatturaNum;?></p>
                                <!-- <select name="fatturaStato" id="fatturaStato" class="form-select ms-3" style="max-width:200px"> -->
                                    <?php
                                        // for ($fs =0;$fs <4;$fs++ ) {
                                            //     if ($fatturaStato == $elencoStatiFatture[$fs]) {
                                                //         echo "<option value='$elencoStatiFatture[$fs]' selected>$elencoStatiFatture[$fs]</option>";
                                                //     } else {
                                                    //         echo "<option value='$elencoStatiFatture[$fs]'>$elencoStatiFatture[$fs]</option>";
                                                    //     }
                                                    // } 
                                        
                                        ?>
                                    <!-- </select> -->
                                    <!-- </p> -->
                                <div class="d-flex justify-content-start align-items-center mb-3"><strong class="me-3">Data creazione:</strong> <input type="text" id="fatturaDataEffettiva" name="fatturaDataEffettiva" value="<?php echo $fatturaDataEffettiva;?>" class="form-control ms-3" style="max-width:200px" readonly></div>
                            </div>
                            <div class="col-12 col-md-6 mb-4">
                                <p class=""><strong>Nota Inserimento RID:</strong></p>
                                <textarea name="fatturaNotaInserimento" id="fatturaNotaInserimento" class="form-control mb-4"><?php echo $fatturaNotaInserimento;?></textarea>
                                <p class=""><strong>Nota Storno RID:</strong></p>
                                <textarea name="fatturaNotaStorno" id="fatturaNotaStorno" class="form-control mb-4"><?php echo $fatturaNotaStorno;?></textarea>
                                <p class=""><strong>Nota generale:</strong></p>
                                <textarea name="fatturaNotaGenerale" id="fatturaNotaGenerale" class="form-control mb-4"><?php echo $fatturaNotaGenerale;?></textarea>
                            </div>
                            <div class="col-12 border-bottom mb-4"></div>
                            <div class="col-12 mb-4">
                                <h3 class="font-700 text-uppercase">Dati da Fatture in Cloud</h3>
                                <?php
                                    if ($fatturaStatoFic == "paid") {
                                        echo "<p class='d-flex justify-content-start align-items-center mb-3'><strong>Stato</strong> <span class='testo-verde font-700 ms-2'>SALDATA</span>";
                                    } else {
                                        echo "<p class='d-flex justify-content-start align-items-center mb-3'><strong>Stato</strong> <span class='testo-rosso font-700 ms-2'>NON SALDATA</span>";
                                    }
                                ?>
                                </p>
                                <?php if ($fatturaIDFic && $fatturaIDFic!="") { ?>
                                        <div class="d-flex justify-content-start align-items-center mb-3"><strong class="me-3">ID in Fatture in Cloud</strong> <input type="text" id="fatturaIDFic" name="fatturaIDFic" value="<?php echo $fatturaIDFic;?>" class="form-control ms-3" style="max-width:200px" readonly></div>
                                        <div class="d-flex justify-content-start align-items-center mb-3"><strong class="me-3">Data in Fatture in Cloud</strong> <input type="text" id="fatturaDataFic" name="fatturaDataFic" value="<?php echo $fatturaDataFic;?>" class="form-control ms-3" style="max-width:200px" readonly></div>
                                        <?php if ($fatturaEsitoDataFic && $fatturaEsitoDataFic !="") { ?>
                                            <div class="alert alert-success" role="alert" style="width:fit-content;">Questa fattura è stata inviata allo SDI in data: <strong><?php echo $fatturaEsitoDataFic;?></strong></div>
                                            <div class="alert alert-success" role="alert" style="width:fit-content;">È stata inviata come proforma in data:<ul>
                                                <?php
                                                foreach ($fatturaProformaArray as $proforma) {
                                                    echo "<li>$proforma</li>";
                                                }
                                                ?>
                                                </ul>
                                            </div>
                                            <p><button type="button" class="btn btn-brand me-3" data-bs-toggle="modal" data-bs-target="#FicModalProforma">Invia fattura proforma</button>
                                            <?php if ($fatturaEsitoFic == "CARICATO") { 
                                                if ($fatturaStatoFic !="paid") { ?>
                                                    <button type="button" class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#FicSaldata">Rendi saldata</button>
                                                    <?php } ?>
                                            <?php } ?>
                                            </p>
                                        <?php } else { ?>
                                            <p>
                                                <button type="button" class="btn btn-rosso me-4" data-bs-toggle="modal" data-bs-target="#FicModalElimina">Elimina fattura da FiC</button>
                                                <?php if ($verificaFattEsito && $verificaFattEsito == TRUE) { ?>
                                                    <button type="button" class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#FicModalInvio">Invia fattura allo SDI</button>
                                                <?php } else { ?>
                                                    <div class="alert alert-danger" role="alert" style="width:fit-content;"><strong>ATTENZIONE:</strong> la verifica della fattura NON è andata a buon fine.</div>
                                                <?php } ?>
                                            </p>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <div class="alert alert-warning" role="alert" style="width:fit-content;"><em>Questa fattura NON risulta ancora registrata sulla piattaforma Fatture in Cloud.</em></div>
                                        <p><button type="button" class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#FicModal">Apri la procedura di registrazione</button></p>
                                    <?php } ?>
                                </div>
                            <div class="col-12 border-bottom mb-4"></div>
                                <div class="col-12 d-flex justify-content-evenly align-items-center">
                                    <a href="/contratto?contr=<?php echo $fatturaContrRif;?>" class="btn btn-rosso">Torna al contratto</a><button type="submit" class="btn btn-verde">Salva</button>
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
$curl = curl_init();

curl_setopt_array($curl, array(
CURLOPT_URL => 'https://api-v2.fattureincloud.it/c/1148883/info/payment_methods',
CURLOPT_RETURNTRANSFER => true,
CURLOPT_ENCODING => '',
CURLOPT_MAXREDIRS => 10,
CURLOPT_TIMEOUT => 0,
CURLOPT_FOLLOWLOCATION => true,
CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
CURLOPT_CUSTOMREQUEST => 'GET',
CURLOPT_HTTPHEADER => array(
    'Authorization: Bearer a/eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJyZWYiOiJVWmdEUGxUSVRLbnU1YmZpbXlZdW1jeVdlVTBhaDFQaiJ9.jiVrKc4XN94v9kDt0mmTbE92BFeEwKGctrGo2tPYqGw'
),
));

$response = curl_exec($curl);

curl_close($curl);
// echo "$response<br>";
$data = json_decode($response, true);
$elencoData = $data['data'];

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
                    <form action="/salva-fattura-su-fatture-in-cloud" method="POST" class="row">
                        <div class="col-12 col-md-3 mb-3 d-none">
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
                            Descriz. item: <input name="descrizione_item" value="Rata N. <?php echo $fatturaNum;?>" placeholder="Rata 1" class="form-control"><br>
                            Prezzo netto: <input name="prezzo_netto" value="<?php echo $importoNetto;?>" placeholder="Prezzo netto" class="form-control"><br>
                            Prezzo lordo: <input name="prezzo_lordo" value="<?php echo $importoLordo;?>" placeholder="Prezzo lordo" class="form-control"><br>
                            Cod. destinatario: <input name="codice_destinatario" value="<?php echo $kliCodiceDestinatario;?>" placeholder="Codice destinatario" class="form-control"><br>
                            Contratto rif: <input name="contr_rif" value="<?php echo $fatturaContrRif;?>" placeholder="Contratto di riferimento" class="form-control"><br>
                        </div>
                        <p class="text-black mb-4">L'attaule metodo di pagmento per questa fattura è:<br><strong><?php echo $contrattoModPagamentoNome;?></strong> (ereditato dal contratto)<br>
                        <strong>Se vuoi modificarlo solo per questa fattura</strong>, selezionane uno dal menu qui sotto:</p>
                        <?php
                        $codMPBonifico = stristr($contrattoModPagamentoNome,"bonific");
                        echo "------------------------------------------------------Bonifico: $codMPBonifico<br>";
                        if ($codMPBonifico!=FALSE) {
                            $MPcode = "MP05";
                        }
                        $codMPRid = stristr($contrattoModPagamentoNome,"rid");
                        // echo "RID: $codMPRid<br>";
                        if ($codMPRid!=FALSE) {
                            $MPcode = "MP09";
                        }
                        $codMPCarta = stristr($contrattoModPagamentoNome,"carta");
                        // echo "Carta: $codMPCarta<br>";
                        if ($codMPCarta!=FALSE) {
                            $MPcode = "MP08";
                        }
                        $codMPContanti = stristr($contrattoModPagamentoNome,"contanti");
                        // echo "Contanti: $codMPContanti<br>";
                        if ($codMPContanti!=FALSE) {
                            $MPcode = "MP01";
                        }
                        echo "<select class='form-select mb-4' id='CambiaModPagamento' name='CambiaModPagamento' style='max-width:fit-content'>";
                        echo "<option value=''>Cambia metodo di pagamento...</option>";
                            foreach ($elencoData as $dato) {
                                $tempId = $dato['id'];
                                $tempName = $dato['name'];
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
                <h3 class="modal-title" id="FicModalInvioLabel">Invia fattura allo SDI</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="/invia-fattura-sdi" method="POST">
                    <input name="contrattoOrig" value="<?php echo $fatturaContrRif;?>" type="text">
                    <input name="codEmittente" value="1148883" type="text">
                    <input name="IDfattura" value="<?php echo $fatturaIDFic;?>" type="text">
                    <input name="fatturaID" value="<?php echo $fattId;?>" type="text">
                    <input name="fatturaTitolo" value="<?php echo $fattTitolo;?>" type="text">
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
                <form action="/salda-fattura" method="POST">
                    <input name="fatturaPayId" value="<?php echo $fatturaPayId;?>" type="text">
                    <input name="fatturaDuedate" value="<?php echo $fatturaDuedate;?>" type="text">
                    <?php 
                    $oggi = date_create("Today");//calcolo l'ora attuale
                    $oggiF =  $oggi->format("Y-m-d");
                    ?>
                    <input name="dataOggi" value="<?php echo $oggiF;?>" type="text">
                    <input name="fatturaID" value="<?php echo $fattId;?>" type="text">
                    <input name="fatturaTitolo" value="<?php echo $fattTitolo;?>" type="text">
                    <input name="codEmittente" value="1148883" type="text">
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
                <form action="/elimina-fattura-fic" method="POST">
                    <input name="contrattoOrig" value="<?php echo $fatturaContrRif;?>" type="text">
                    <input name="fatturaID" value="<?php echo $fattId;?>" type="text">
                    <input name="fatturaTitolo" value="<?php echo $fattTitolo;?>" type="text">
                    <input name="codEmittente" value="1148883" type="text">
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
                <form action="/invia-fattura-proforma" method="POST">
                    <input name="codEmittente" value="1148883" type="text">
                    <div class="col-12 col-md-3 mb-3"><input name="idFattFic" value="<?php echo $fatturaIDFic;?>" placeholder="id fatt FiC" class="form-control"></div>
                    <div class="col-12 col-md-3 mb-3"><input name="idFattPost" value="<?php echo $fattId;?>" placeholder="id fatt FiC" class="form-control"></div>
                    <div class="col-12 col-md-3 mb-3"><input name="fatturaTitolo" value="<?php echo $fattTitolo;?>" type="text"></div>
                    <div class="col-12 col-md-3 mb-3"><input name="senderEmail" value="<?php echo $emittFicEmail;?>" placeholder="senderEmail" class="form-control"></div>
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