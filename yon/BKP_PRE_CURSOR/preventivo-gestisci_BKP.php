<?php
/*Template name: preventivo gestisci*/
?>
<?php get_header('vuoto');?>
    
<?php 
//se nuovo No id prev, sì ID kli, prevElencoProd = il prodotto di aggiungi
//se modifica Sì id prev, sì ID kli, prevElencoProd = precedente prevElencoProd + il prodotto di aggiungi
$prevKli = $_POST['prevKli'];
$prevEmitt = $_POST['prevEmitt'];
$gestione = $_POST['prevGestione']; 
$prevElencoProd = $_POST['prevElencoProd'];
$prevElencoQtaProd = $_POST['prevElencoQtaProd'];
if ($gestione == "nuovo") {
    // non ha ancora num e anno prev che sarebbero
    // anno = anno in corso
    // num = calcolo su emittente e relativi anni di emissione prevs
    $tit = "Crea";
    $dicitura = "creato";
    $prevTitolo = $_POST["prevTitolo"];
    // $prevElencoProd = $_POST['prodAppoId'];
    // $prevElencoQtaProd = $_POST['prevElencoQtaProd'];
    $prevData = $_POST["prevData"];
    $prevSconto = $_POST['prevSconto'];
    $prevTipoSconto = $_POST['prevTipoSconto'];
    // echo "$tit<br>";
    // echo "$dicitura<br>";
    // echo "$prevTitolo<br>";
    // echo "$prevNumero<br>";
    // echo "$prevData<br>";
    // echo "$prevElencoProd<br>";
} else {
    $tit = "Aggiorna";
    $dicitura = "aggiornato";
    // $prevNuovoProd = $_POST['prodAppoId'];
    // $prevElencoQtaProd = $_POST['prevElencoQtaProd'];
    $prevId = $_POST["prevId"];
    $prevTitolo = $_POST["prevTitolo"];
    $prevNumero = $_POST["prevNumero"];
    $prevAnno = $_POST["prevAnno"];
    $prevData = $_POST["prevData"];
    $prevSconto = $_POST['prevSconto'];
    $prevTipoSconto = $_POST['prevTipoSconto'];
    $the_queryPrev = new WP_Query( array( 'post_type' => 'preventivi','page_id' => $prevId ) );
    if ( $the_queryPrev->have_posts() ) {
        while ( $the_queryPrev->have_posts() ) {
            $the_queryPrev->the_post();
            $prevElencoProdEsistenti = get_post_meta($post->ID, 'prevElencoProd', true);
            $prevElencoQtaProdEsistenti = get_post_meta($post->ID, 'prevElencoQtaProd', true);
            // echo "prod esistenti QTA: $prevElencoQtaProdEsistenti";
            $il_titolo = get_the_title();
        }
    }
    // verifico se ci sono già prodotti
    if ($prevElencoProdEsistenti && $prevElencoProdEsistenti !="") {
        // Sì, esistono già dei prodotti, ora verifico se si vuole aggiungere un nuovo prodotto
        if ($prevNuovoProd != "") {
            // sì, c'è da aggiungere ANCHE un nuovo prodotto
            $prevElencoProdNew = $prevElencoProdEsistenti.",".$prevNuovoProd;
            $prevElencoQtaProdNew = $prevElencoQtaProdEsistenti.",1";
        } else {
            // NO, solo prodotti già esistenti
            $prevElencoProdNew = $prevElencoProdEsistenti;
            $prevElencoQtaProdNew = $prevElencoQtaProd;
        }
    } else {
        // No, non ci sono ancora prodotti
        $prevElencoProdNew = $prevNuovoProd;
        $prevElencoQtaProdNew = "1";
    }
    //caricare i dati del prev mediante wp_query
}
?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong><?php echo $tit;?> o aggiorna un preventivo</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                // LA PARTE CHE SEGUE VA SPOSTATA SU UN ALTRO FILE ???
                if ($gestione == "nuovo") {
                    echo "<p>Creo nuovo preventivo...</p>";
                    
                    //aggiungo il nuovo prev all'emmittente e assegno num e anno al prevs tesso
                    // carico l'emittente
                    $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti', 'page_id' => $prevEmitt));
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
                            'prevKli' => $prevKli,
                            'prevNumero' => $numPrev,
                            'prevAnno' => $annoAttuale,
                            'prevData' => $prevData,
                            'prevElencoProd' => $prevElencoProd,
                            'prevElencoQtaProd' => $prevElencoQtaProd,
                            'prevSconto' => $prevSconto,
                            'prevTipoSconto' => $prevTipoSconto,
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
                            $post_idEmitt = wp_insert_post( $post_arrEmitt );
                            echo "<p class='text-center mb-5 h4'>L'emittente $emittTitolo è stato aggiornato!</p>";
                            
                            if (!is_wp_error($post_idEmitt)) {
                            } else {
                                echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                                echo $post_idEmitt->get_error_message();
                                echo "</p>";
                            }
                        } else {    
                            echo "<p>Modifico preventivo...</p>";
                            $post_arr = array(
                                'ID'   => $prevId,
                                'post_title'   => $il_titolo,
                                'post_status'  => 'publish',
                                'post_type' => 'preventivi',
                                'meta_input'   => array(
                                    'prevTitolo' => $prevTitolo,
                                    'prevKli' => $prevKli,
                                    'prevEmitt' => $prevEmitt,
                                    'prevNumero' => $prevNumero,
                                    'prevAnno' => $prevAnno,
                                    'prevData' => $prevData,
                                    'prevElencoProd' => $prevElencoProd,
                                    'prevElencoQtaProd' => $prevElencoQtaProd,
                            // 'prevElencoProd' => $prevElencoProdNew,
                            // 'prevElencoQtaProd' => $prevElencoQtaProdNew,
                            'prevSconto' => $prevSconto,
                            'prevTipoSconto' => $prevTipoSconto,
                        )
                    );
                }
               
                ?>

                <?php

                if ($prevKli && $prevKli !="" ) {
                    $post_id = wp_insert_post( $post_arr );
                    echo "<p class='text-center mb-5 h4'>Il preventivo n. $prevNumero del $prevData è stato $dicitura!</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>CLIENTE NON REGISTRATO</p>";
                }
                if (!is_wp_error($post_id)) {
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                    echo $post_id->get_error_message();
                    echo "</p>";
                }
                
                ?>

                <p class="text-center">
                    <?php if (!$prevId || $prevId=="") { ?>
                            <a href="/configura-preventivo/?prev=<?php echo $post_id;?>" class="btn btn-rosso">Torna al preventivo</a>
                        <?php } else { ?>
                            <a href="/configura-preventivo/?prev=<?php echo $prevId;?>" class="btn btn-rosso">Torna al preventivo</a>
                    <?php } ?>
                </p>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>