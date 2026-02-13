<?php
/*Template name: crea contratto*/
?>
<?php get_header('vuoto');?>
    
<?php 
// prima è necessario importare tutti i dati POST[] disponibili...
// quindi isolare i'id del preventivo scelto per generare il contratto
$qualePreventivo = $_POST['NewcontrattoPrevRif'];
$NewcontrattoPartenza = $_POST['NewcontrattoPartenza'];
$NewcontrattoFine = $_POST['NewcontrattoFine'];
$NewcontrattoDataInizio = $_POST['NewcontrattoDataInizio'];
$NewcontrattoDurata = $_POST['NewcontrattoDurata'];
$NewcontrattoFrequenza = $_POST['NewcontrattoFrequenza'];
$NewcontrattoPrimaRataImportoEuro = $_POST['NewcontrattoPrimaRataImportoEuro'];
$NewcontrattoPrimaRataImportoCent = $_POST['NewcontrattoPrimaRataImportoCent'];
$NewcontrattoModPagamento = $_POST['NewcontrattoModPagamento'];
$NewcontrattoModPagamentoNome = $_POST['NewcontrattoModPagamentoNome'];
$NewcontrattoRataPassword = $_POST['NewcontrattoRataPassword'];
$NewcontrattoDescrizioneGenerale = $_POST['NewcontrattoDescrizioneGenerale'];
echo "NewcontrattoDescrizioneGenerale: $NewcontrattoDescrizioneGenerale";
// $NewcontrattoStato = $_POST['NewcontrattoStato'];
$NewcontrattoRinnovo = $_POST['NewcontrattoRinnovo'];
$NewcontrattoAutore = $_POST['NewcontrattoAutore'];
// $NewcontrattoMeseUT = $_POST['NewcontrattoMeseUT'];
// if (!$NewcontrattoMeseUT || $NewcontrattoMeseUT=="") {
//     $NewcontrattoMeseUT = 1;
// }
// dopo aver ottenuto l'id preventivo, vanno recuperati i relativi dati e creato il contratto
$the_queryPreventivo = new WP_Query( array( 'post_type' => 'preventivi', 'page_id' => $qualePreventivo ) );
if ( $the_queryPreventivo->have_posts() ) {
    while ( $the_queryPreventivo->have_posts() ) {
        $the_queryPreventivo->the_post();
        // recuperare i dati dal preventivo
        $prevTitolo = get_post_meta($post->ID, 'prevTitolo', true);
        $prevAutore = get_post_meta($post->ID, 'prevAutore', true);
        $prevEmitt = get_post_meta($post->ID, 'prevEmitt', true);
        $prevKli = get_post_meta($post->ID, 'prevKli', true);
        $prevNumero = get_post_meta($post->ID, 'prevNumero', true);
        $prevAnno = get_post_meta($post->ID, 'prevAnno', true);
        $prevData = get_post_meta($post->ID, 'prevData', true);
        $prevStato = get_post_meta($post->ID, 'prevStato', true);
        $prevLeadRif = get_post_meta($post->ID, 'prevLeadRif', true);
        $prevElencoProd = get_post_meta($post->ID, 'prevElencoProd', true);
        $prevElencoQtaProd = get_post_meta($post->ID, 'prevElencoQtaProd', true);
        $prevSconto = get_post_meta($post->ID, 'prevSconto', true);
        $prevTipoSconto = get_post_meta($post->ID, 'prevTipoSconto', true);
        $prevContrRif = get_post_meta($post->ID, 'prevContrRif', true);
        $prevTotImponibile = get_post_meta($post->ID, 'prevTotImponibile', true);// DATO X CONTRATTO
        $prevIva = get_post_meta($post->ID, 'prevIva', true);// DATO X CONTRATTO
        // echo "---------------------- nel post del while dell'if della query: $qualePreventivo<br>ID dell'emittente del prev: $prevEmitt";
    }
}
// creare numero / anno per il contratto che si sta creando
// per creare numero / anno, va interrogata l'emittente...
?>
<div class="wrap" style="margin-left:4.5rem;">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Creazione di un nuovo contratto</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php                    
                    // ...carico l'emittente
                    $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti', 'page_id' => $prevEmitt));
                    if ( $the_queryEmitt->have_posts() ) {
                        while ( $the_queryEmitt->have_posts() ) {
                            // echo "nel while dell'if della query dell'emittente con id: $prevEmitt<br>";
                            $the_queryEmitt->the_post();
                            // prelevo i dati che mi servono
                            $emittTitolo = get_the_title();
                            $emittId = get_the_ID();
                            $emittNome = get_post_meta($post->ID, 'emittNome', true);
                            // prelevo eventuale elenco anni e num prev passati
                            $emittContrAnni = get_post_meta($post->ID, 'emittContrAnni', true);
                            $emittContrNumeri = get_post_meta($post->ID, 'emittContrNumeri', true);
                        }
                    }
                    //c'è già un elenco degli anni?
                    // determino anno attuale
                    $annoAttuale = date("Y");
                    if ($emittContrAnni && $emittContrAnni !="") {
                        // sì c'è un elenco anni per l'emittente
                        // verifico se l'ultimo anno dell'elenco è quello attuale
                        // trasformo elenco anni in array
                        $emittContrAnniArray = explode(",", $emittContrAnni);
                        // deteremino indice ultimo elm dell'array 
                        $emittContrAnniArrayIndexUlt = (count($emittContrAnniArray)-1);
                        // determino se l'ultimo item è anno attuale
                        if ($emittContrAnniArray[$emittContrAnniArrayIndexUlt] == $annoAttuale) {
                            // echo "nell'if dell'if del calcolo anni: $emittContrAnniArray[$emittContrAnniArrayIndexUlt] = $annoAttuale";
                            // sì c'è, quindi ora devo verificare il num di prev emessi nell'ultimo anno
                            // trasformo stringa elenco numContr in array
                            $emittContrNumeriArray = explode(",", $emittContrNumeri);
                            // l'ultimo elm è il numContr che sto cercando
                            // determino index ultimo elm
                            $emittContrNumeriArrayIndexUlt = (count($emittContrNumeriArray)-1);
                            // determino valore ultimo elm
                            $numContrAttuale = $emittContrNumeriArray[$emittContrNumeriArrayIndexUlt];
                            // lo aumento di 1
                            $nuovNumContrs = $numContrAttuale +1;
                            // lo sostituisco al vecchio val ultimo index
                            $emittContrNumeriArray[$emittContrNumeriArrayIndexUlt]=$nuovNumContrs;
                            // trasformo di nuovo l'array in stringa
                            $emittContrNumeri = implode(",",$emittContrNumeriArray);
                            // l'elenco anni resta invariato perché l'anno in corso già c'era
                            $numContr = $nuovNumContrs;
                        } else {
                            // no, non c'è quindi si inizia dal prev num 1, ma va aggiunto:
                            // sia il nuovo anno all'elenco anni
                            // sia la relativa nuova numerazione all'elenco dei numeri per anno
                            $emittContrAnni = $emittContrAnni.",".$annoAttuale;
                            $emittContrNumeri = $emittContrNumeri.",1";
                            $numContr = 1;
                        }
                        
                    } else {
                        // no, nn c'è un elenco anni per l'emittente
                        $emittContrAnni = $annoAttuale;
                        $emittContrNumeri = "1";
                        $numContr = 1;
                    }
                    // recupero nome cliente
                    $the_queryKli = new WP_Query( array( 'post_type' => 'klienti', 'page_id' => $prevKli));
                    if ( $the_queryKli->have_posts() ) {
                        while ( $the_queryKli->have_posts() ) {
                            $the_queryKli->the_post();
                            $kliElencoContratti = get_post_meta($post->ID, 'kliElencoContratti', true);
                            $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                            if ($kliTipo == 'privato') {
                                $kliNome = get_post_meta($post->ID, 'kliNome', true);
                                $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                                $destinContr = $kliNome." ".$kliCognome;
                            } else {
                                $destinContr = get_post_meta($post->ID, 'kliAziendaNome', true);
                            }
                        }
                    }
                    // registro il preventivo
                    $titolo = "Contr. n. ".$numContr."/".$annoAttuale." - da ".$emittNome." a ".$destinContr;
                    $post_arr = array(
                        'post_title'   => $titolo,
                        'post_status'  => 'publish',
                        'post_type' => 'contratti',
                        'post_author'  => get_current_user_id(),
                        'meta_input'   => array(
                            'contrattoNumero' => $numContr,
                            'contrattoAnno' => $annoAttuale,
                            'contrattoCliente' => $prevKli,
                            'contrattoEmittente' => $prevEmitt,
                            'contrattoPartenza' => $NewcontrattoPartenza,
                            'contrattoFine' => $NewcontrattoFine,
                            'contrattoDataInizio' => $NewcontrattoDataInizio,
                            'contrattoDurata' => $NewcontrattoDurata,
                            'contrattoFrequenza' => $NewcontrattoFrequenza,
                            'contrattoPrimaRataImportoEuro' => $NewcontrattoPrimaRataImportoEuro,
                            'contrattoPrimaRataImportoCent' => $NewcontrattoPrimaRataImportoCent,
                            'contrattoModPagamento' => $NewcontrattoModPagamento,
                            'contrattoModPagamentoNome' => $NewcontrattoModPagamentoNome,
                            'contrattoElencoIdProdotti' => $prevElencoProd,
                            'contrattoElencoQtaProdotti' => $prevElencoQtaProd,
                            // 'contrattoElencoPrezziProdotti' => I PREZZI LI RECUPERA IN RUN TIME DAI SINGOLI PRODOTTI
                            'contrattoStato' => 'Bozza',
                            'contrattoDescrizioneGenerale' => $NewcontrattoDescrizioneGenerale,
                            'contrattoPrevRif' => $qualePreventivo,
                            'contrattoRinnovo' => $NewcontrattoRinnovo,
                            'contrattoRataPassword' => $NewcontrattoRataPassword,
                            'contrattoAutore' => $NewcontrattoAutore,
                            'contrattoSconto' => $prevSconto,
                            'contrattoTipoSconto' => $prevTipoSconto,
                            'contrattoTotImponibile' => $prevTotImponibile,
                            'contrattoIva' => $prevIva,
                            // 'contrattoMeseUT' => $NewcontrattoMeseUT,
                            )
                        );
                        // aggiorno l'emittente con num e anno del nuovo contratto
                        $post_arrEmitt = array(
                            'ID'   => $emittId,
                            'post_title'   => $emittTitolo,
                            'post_status'  => 'publish',
                            'post_type' => 'emittenti',
                            'meta_input'   => array(
                                'emittContrAnni' => $emittContrAnni,
                                'emittContrNumeri' => $emittContrNumeri,
                                )
                            );        
                        $post_idEmitt = wp_insert_post( $post_arrEmitt );
                        echo "<p class='text-center mb-5 h4'>L'emittente $emittTitolo è stato aggiornato!</p>";
                        
                        if (!is_wp_error($post_idEmitt)) {
                        } else {
                            echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                            echo $post_idEmitt->get_error_message();
                            echo "</p>";
                        }
                        
               
                ?>

                <?php

                if ($prevKli && $prevKli !="" ) {
                    $post_id = wp_insert_post( $post_arr );
                    echo "<p class='text-center mb-5 h4'>Il contratto n. $numContr/$annoAttuale del $prevData è stato creato</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>CONTRATTO NON REGISTRATO</p>";
                }
                if (!is_wp_error($post_id)) {
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                    echo $post_id->get_error_message();
                    echo "</p>";
                }
                
                // aggiorno elenco contratti del KLIENTE con id del nuovo contratto
                if ($kliElencoContratti && $kliElencoContratti!="") {
                    $newKliElencoContratti = $kliElencoContratti.",".$post_id;
                } else {
                    $newKliElencoContratti = $post_id;
                }
                $post_arrKli = array(
                    'ID'   => $prevKli,
                    'post_type' => 'klienti',
                    'meta_input'   => array(
                        'kliElencoContratti' => $newKliElencoContratti,
                        )
                    );        
                $post_idKli = wp_update_post( $post_arrKli );
                echo "<p class='text-center mb-5 h4'>Il cliente $prevKli è stato aggiornato!</p>";
                
                if (!is_wp_error($post_idKli)) {
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                    echo $post_idKli->get_error_message();
                    echo "</p>";
                }
                
                // aggiorno il preventivo nel campo del contratto di riferimento
                if ($prevContrRif && $prevContrRif !="") {
                    $totNumContratti = "$prevContrRif,$post_id";
                } else {
                    $totNumContratti = $post_id;
                }
                $post_arrPrev = array(
                    'ID'   => $qualePreventivo,
                    'post_title'   => $prevTitolo,
                    'post_status'  => 'publish',
                    'post_type' => 'preventivi',
                    'meta_input'   => array(
                        'prevContrRif' => $totNumContratti,
                        )
                    );        
                $post_idPrev = wp_insert_post( $post_arrPrev );
                echo "<p class='text-center mb-5 h4'>Il preventivo $prevTitolo è stato aggiornato</p>";
                
                if (!is_wp_error($post_idPrev)) {
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                    echo $post_idPrev->get_error_message();
                    echo "</p>";
                }
                    
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/elenco-contratti";
                        }, 3000);
                    </script>
                </div>
                <p class="text-center">
                    
                </p>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>