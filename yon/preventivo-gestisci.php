<?php
/*Template name: preventivo gestisci*/
?>
<?php get_header('vuoto');?>
    
<?php 
//se nuovo No id prev, sì ID kli, prevElencoProd = il prodotto di aggiungi
//se modifica Sì id prev, sì ID kli, prevElencoProd = precedente prevElencoProd + il prodotto di aggiungi
// Auth + CSRF
if ( ! is_user_logged_in() ) {
    wp_safe_redirect( wp_login_url() );
    exit;
}


// Sanitizzazione input
$prevKli = isset($_POST['prevKli']) ? intval(wp_unslash($_POST['prevKli'])) : 0;
$prevEmitt = isset($_POST['prevEmitt']) ? intval(wp_unslash($_POST['prevEmitt'])) : 0;
$prevModPag = isset($_POST['prevModPag']) ? sanitize_text_field(wp_unslash($_POST['prevModPag'])) : '';
$prevUnaTantum = isset($_POST['prevUnaTantum']) ? floatval(wp_unslash($_POST['prevUnaTantum'])) : 0.0;
$prevImportoRateo = isset($_POST['prevImportoRateo']) ? floatval(wp_unslash($_POST['prevImportoRateo'])) : 0.0;
$prevImportoNumRate = isset($_POST['prevImportoNumRate']) ? intval(wp_unslash($_POST['prevImportoNumRate'])) : 0;
$prevMostraTot = isset($_POST['prevMostraTot']) ? sanitize_text_field(wp_unslash($_POST['prevMostraTot'])) : '';
$gestione = isset($_POST['prevGestione']) ? sanitize_text_field(wp_unslash($_POST['prevGestione'])) : '';
$prevElencoProd = isset($_POST['prevElencoProd']) ? sanitize_text_field(wp_unslash($_POST['prevElencoProd'])) : '';
$prevListRifProd = isset($_POST['prevListRifProd']) ? sanitize_text_field(wp_unslash($_POST['prevListRifProd'])) : '';
$prevElencoQtaProd = isset($_POST['prevElencoQtaProd']) ? sanitize_text_field(wp_unslash($_POST['prevElencoQtaProd'])) : '';
$prevElencoIvaProd = isset($_POST['prevElencoIvaProd']) ? sanitize_text_field(wp_unslash($_POST['prevElencoIvaProd'])) : '';
$prevElencoScontoProd = isset($_POST['prevElencoScontoProd']) ? sanitize_text_field(wp_unslash($_POST['prevElencoScontoProd'])) : '';
$prevElencoTipoScontoProd = isset($_POST['prevElencoTipoScontoProd']) ? sanitize_text_field(wp_unslash($_POST['prevElencoTipoScontoProd'])) : '';
$prezzoSenzaIva = isset($_POST['prezzoSenzaIva']) ? floatval(wp_unslash($_POST['prezzoSenzaIva'])) : 0.0;
$prezzoConIva = isset($_POST['prezzoConIva']) ? floatval(wp_unslash($_POST['prezzoConIva'])) : 0.0;
// echo "gestione: $gestione";
if ($gestione == "nuovo") {
    // echo "nuovo";
    // non ha ancora num e anno prev che sarebbero
    // anno = anno in corso
    // num = calcolo su emittente e relativi anni di emissione prevs
    $tit = "Creo nuovo";
    $dicitura = "creato";
    $prevTitolo = isset($_POST["prevTitolo"]) ? sanitize_text_field(wp_unslash($_POST["prevTitolo"])) : '';
    $prevData = isset($_POST["prevData"]) ? sanitize_text_field(wp_unslash($_POST["prevData"])) : '';
    $prevSconto = isset($_POST['prevSconto']) ? floatval(wp_unslash($_POST['prevSconto'])) : 0.0;
    $prevStato = isset($_POST['prevStato']) ? sanitize_text_field(wp_unslash($_POST['prevStato'])) : '';
    $prevTipoSconto = isset($_POST['prevTipoSconto']) ? sanitize_text_field(wp_unslash($_POST['prevTipoSconto'])) : '';
    $prevAutore = isset($_POST['prevAutore']) ? intval(wp_unslash($_POST['prevAutore'])) : get_current_user_id();
    $prevLeadRif = isset($_POST['prevLeadRif']) ? intval(wp_unslash($_POST['prevLeadRif'])) : 0;
    $prevNota = isset($_POST["prevNota"]) ? wp_kses_post(wp_unslash($_POST["prevNota"])) : '';
    $prevNotaFinale = isset($_POST["prevNotaFinale"]) ? wp_kses_post(wp_unslash($_POST["prevNotaFinale"])) : '';
} else {
    // echo "aggiorna";
    $tit = "Aggiorno il";
    $dicitura = "aggiornato";
    $prevId = isset($_POST["prevId"]) ? intval(wp_unslash($_POST["prevId"])) : 0;
    $prevTitolo = isset($_POST["prevTitolo"]) ? sanitize_text_field(wp_unslash($_POST["prevTitolo"])) : '';
    $prevNota = isset($_POST["prevNota"]) ? wp_kses_post(wp_unslash($_POST["prevNota"])) : '';
    $prevNotaFinale = isset($_POST["prevNotaFinale"]) ? wp_kses_post(wp_unslash($_POST["prevNotaFinale"])) : '';
    $prevNumero = isset($_POST["prevNumero"]) ? intval(wp_unslash($_POST["prevNumero"])) : 0;
    $prevAnno = isset($_POST["prevAnno"]) ? intval(wp_unslash($_POST["prevAnno"])) : 0;
    $prevData = isset($_POST["prevData"]) ? sanitize_text_field(wp_unslash($_POST["prevData"])) : '';
    $prevSconto = isset($_POST['prevSconto']) ? floatval(wp_unslash($_POST['prevSconto'])) : 0.0;
    $prevTipoSconto = isset($_POST['prevTipoSconto']) ? sanitize_text_field(wp_unslash($_POST['prevTipoSconto'])) : '';
    $prevStato = isset($_POST['prevStato']) ? sanitize_text_field(wp_unslash($_POST['prevStato'])) : '';
    $prevAutore = isset($_POST['prevAutore']) ? intval(wp_unslash($_POST['prevAutore'])) : get_current_user_id();
    $prevLeadRif = isset($_POST['prevLeadRif']) ? intval(wp_unslash($_POST['prevLeadRif'])) : 0;
    $the_queryPrev = new WP_Query( array( 'post_type' => 'preventivi', 'p' => $prevId, 'no_found_rows' => true, 'posts_per_page' => 1 ) );
    if ( $the_queryPrev->have_posts() ) {
        while ( $the_queryPrev->have_posts() ) {
            $the_queryPrev->the_post();
            $il_titolo = get_the_title();
        }
    }
    wp_reset_postdata();
}
?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong><?php echo $tit;?> preventivo</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                // LA PARTE CHE SEGUE VA SPOSTATA SU UN ALTRO FILE ???
                if ($gestione == "nuovo") {
                    echo "<p>Creo nuovo preventivo...</p>";
                    
                    //aggiungo il nuovo prev all'emmittente e assegno num e anno al prevs tesso
                    // carico l'emittente
                    $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti', 'p' => $prevEmitt, 'no_found_rows' => true, 'posts_per_page' => 1));
                    if ( $the_queryEmitt->have_posts() ) {
                        while ( $the_queryEmitt->have_posts() ) {
                            $the_queryEmitt->the_post();
                            // prelevo i dati che mi servono
                            $emittTitolo = get_the_title();
                            $emittId = get_the_ID();
                            // prelevo eventuale elenco anni e num prev passati
                            $emittPrevAnni = get_post_meta($post->ID, 'emittPrevAnni', true);
                            $emittPrevNumeri = get_post_meta($post->ID, 'emittPrevNumeri', true);
                        }
                    }
                    wp_reset_postdata();
                    //c'è già un elenco degli anni?
                    // determino anno attuale
                    $annoAttuale = date("Y");
                    if ($emittPrevAnni && $emittPrevAnni !="") {
                        // sì c'è un elenco anni per l'emittente
                        // verifico se l'ultimo anno dell'elenco è quello attuale
                        // trasformo elenco anni in array
                        $emittPrevAnniArray = explode(",", $emittPrevAnni);
                        // deteremino indice ultimo elm dell'array 
                        $emittPrevAnniArrayIndexUlt = (count($emittPrevAnniArray)-1);
                        // determino se l'ultimo item è anno attuale
                        if ($emittPrevAnniArray[$emittPrevAnniArrayIndexUlt] == $annoAttuale) {
                            // sì c'è, quindi ora devo verificare il num di prev emessi nell'ultimo anno
                            // trasformo stringa elenco numPrev in array
                            $emittPrevNumeriArray = explode(",", $emittPrevNumeri);
                            // l'ultimo elm è il numPrev che sto cercando
                            // determino index ultimo elm
                            $emittPrevNumeriArrayIndexUlt = (count($emittPrevNumeriArray)-1);
                            // determino valore ultimo elm
                            $numPrevAttuale = $emittPrevNumeriArray[$emittPrevNumeriArrayIndexUlt];
                            // lo aumento di 1
                            $nuovNumPrevs = $numPrevAttuale +1;
                            // lo sostituisco al vecchio val ultimo index
                            $emittPrevNumeriArray[$emittPrevNumeriArrayIndexUlt]=$nuovNumPrevs;
                            // trasformo di nuovo l'array in stringa
                            $emittPrevNumeri = implode(",",$emittPrevNumeriArray);
                            // l'elenco anni resta invariato perché l'anno in corso già c'era
                            $numPrev = $nuovNumPrevs;
                        } else {
                            // no, non c'è quindi si inizia dal prev num 1, ma va aggiunto:
                            // sia il nuovo anno all'elenco anni
                            // sia la relativa nuova numerazione all'elenco dei numeri per anno
                            $emittPrevAnni = $emittPrevAnni.",".$annoAttuale;
                            $emittPrevNumeri = $emittPrevNumeri.",1";
                            $numPrev = 1;
                        }
                        
                    } else {
                        // no, nn c'è un elenco anni per l'emittente
                        $emittPrevAnni = $annoAttuale;
                        $emittPrevNumeri = "1";
                        $numPrev = 1;
                    }
                    // registro il preventivo
                    $titolo = "Prev. x $prevKli n. ".$emittPrevNumeri." del ".$prevData;
                    $post_arr = array(
                        'post_title'   => $titolo,
                        'post_status'  => 'publish',
                        'post_type' => 'preventivi',
                        'post_author'  => get_current_user_id(),
                        'meta_input'   => array(
                            'prevTitolo' => $prevTitolo,
                            'prevEmitt' => $prevEmitt,
                            'prevModPag' => $prevModPag,
                            'prevUnaTantum' => $prevUnaTantum,
                            'prevImportoRateo' => $prevImportoRateo,
                            'prevImportoNumRate' => $prevImportoNumRate,
                            'prevMostraTot' => $prevMostraTot,
                            'prevKli' => $prevKli,
                            'prevNumero' => $numPrev,
                            'prevAnno' => $annoAttuale,
                            'prevData' => $prevData,
                            'prevElencoProd' => $prevElencoProd,
                            'prevListRifProd' => $prevListRifProd,
                            'prevElencoQtaProd' => $prevElencoQtaProd,
                            'prevElencoIvaProd' => $prevElencoIvaProd,
                            'prevElencoScontoProd' => $prevElencoScontoProd,
                            'prevElencoTipoScontoProd' => $prevElencoTipoScontoProd,
                            'prevSconto' => $prevSconto,
                            'prevStato' => $prevStato,
                            'prevTipoSconto' => $prevTipoSconto,
                            'prevAutore' => $prevAutore,
                            'prevLeadRif' => $prevLeadRif,
                            'prevTotImponibile' =>$prezzoSenzaIva,
                            'prevIva' =>$prezzoConIva,
                            )
                        );
                        // aggiorno l'emittente
                        $post_arrEmitt = array(
                            'ID'   => $emittId,
                            'post_title'   => $emittTitolo,
                            'post_status'  => 'publish',
                            'post_type' => 'emittenti',
                            'meta_input'   => array(
                                'emittPrevAnni' => $emittPrevAnni,
                                'emittPrevNumeri' => $emittPrevNumeri,
                                )
                            );        
                            $post_idEmitt = wp_update_post( $post_arrEmitt, true );
                            //echo "<p class='text-center mb-5 h4'>L'emittente $emittTitolo è stato aggiornato!</p>";
                            
                            if (!is_wp_error($post_idEmitt)) {
                            } else {
                                echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                                echo esc_html( $post_idEmitt->get_error_message() );
                                echo "</p>";
                            }
                        } else {
                            //echo "<p>Modifico preventivo...</p>";
                            $post_arr = array(
                                'ID'   => $prevId,
                                'post_title'   => $il_titolo,
                                'post_status'  => 'publish',
                                'post_type' => 'preventivi',
                                'meta_input'   => array(
                                    'prevTitolo' => $prevTitolo,
                                    'prevNota' => $prevNota,
                                    'prevNotaFinale' => $prevNotaFinale,
                                    'prevKli' => $prevKli,
                                    'prevEmitt' => $prevEmitt,
                                    'prevModPag' => $prevModPag,
                                    'prevUnaTantum' => $prevUnaTantum,
                                    'prevImportoRateo' => $prevImportoRateo,
                                    'prevImportoNumRate' => $prevImportoNumRate,
                                    'prevMostraTot' => $prevMostraTot,
                                    'prevNumero' => $prevNumero,
                                    'prevAnno' => $prevAnno,
                                    'prevData' => $prevData,
                                    'prevElencoProd' => $prevElencoProd,
                                    'prevListRifProd' => $prevListRifProd,
                                    'prevElencoQtaProd' => $prevElencoQtaProd,
                                    'prevElencoIvaProd' => $prevElencoIvaProd,
                                    'prevElencoScontoProd' => $prevElencoScontoProd,
                                    'prevElencoTipoScontoProd' => $prevElencoTipoScontoProd,
                                    // 'prevElencoProd' => $prevElencoProdNew,
                                    // 'prevElencoQtaProd' => $prevElencoQtaProdNew,
                                    'prevSconto' => $prevSconto,
                                    'prevStato' => $prevStato,
                                    'prevTipoSconto' => $prevTipoSconto,
                                    'prevAutore' => $prevAutore,
                                    'prevLeadRif' => $prevLeadRif,
                                    'prevTotImponibile' =>$prezzoSenzaIva,
                                    'prevIva' =>$prezzoConIva,
                                )
                            );
                        }
               
                ?>

                <?php

                if ($prevKli && $prevKli !="" ) {
                    $post_id = wp_insert_post( $post_arr );
                    //echo "<p class='text-center mb-5 h4'>Il preventivo n. $prevNumero del $prevData è stato $dicitura!</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Ops... c'è stato un problema, <a href='".home_url()."/configura-preventivo/?prev=$post_id'>torna al preventivo</a></p>";
                }
                if (!is_wp_error($post_id)) {
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                    echo $post_id->get_error_message();
                    echo "</p>";
                }
                
                ?>

                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <?php if (!$prevId || $prevId=="") { ?>
                        <!-- <input type="text" id="ritorna" value="/configura-preventivo/?prev=<?php //echo $post_id;?>" readonly>
                        <a href="/configura-preventivo/?prev=<?php //echo $post_id;?>" class="btn btn-arancione mt-5">Torna al preventivo</a> -->
                        <script>
                            setTimeout(function() {
                                location.href = "<?php echo home_url(); ?>/configura-preventivo/?prev=<?php echo $post_id;?>";
                            }, 2500);
                        </script>
                        <?php } else { ?>
                            <!-- <input type="text" id="ritorna" value="/configura-preventivo/?prev=<?php //echo $prevId;?>" readonly>
                            <a href="/configura-preventivo/?prev=<?php //echo $prevId;?>" class="btn btn-arancione mt-5">Torna al preventivo</a> -->
                        <script>
                            setTimeout(function() {
                                location.href = "<?php echo home_url(); ?>/configura-preventivo/?prev=<?php echo $prevId;?>";
                            }, 2500);
                        </script>
                    <?php } ?>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>