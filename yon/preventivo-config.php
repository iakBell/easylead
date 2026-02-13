<?php
/*Template name: preventivo configura*/
?>
<?php get_header('vuoto');?>
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />    

<?php 
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    // echo "<div class='ms-5'>Salve $my_user</div>";

    // INDIVIDUO LE CAMPAGNE RELATIVE A QUESTO USER
    $elencoCampagneNome = [];
    $elencoCampagneId = [];
    $the_queryCampagne = new WP_Query( array( 'post_type' => 'campagne', 'post_status' => 'publish', 'meta_key' =>'gestoreCampagna', 'meta_value' => $my_user ) );//carico tutte le campagne
    if ( $the_queryCampagne->have_posts() ) {
        while ( $the_queryCampagne->have_posts() ) {
            $the_queryCampagne->the_post();
            $listinoNome = get_the_title();
            $listinoId = get_the_ID();
            $elencoCampagneNome[]=$listinoNome;
            $elencoCampagneId [] = $listinoId;
        }
    }
    $elencoIva = [];
    $the_queryIva = new WP_Query( array( 'post_type' => 'iva', 'post_status' => 'publish' ) );//carico tutte le ive
    if ( $the_queryIva->have_posts() ) {
        while ( $the_queryIva->have_posts() ) {
            $the_queryIva->the_post();
            $ivaPerc = get_post_meta($post->ID, 'ivaPerc', true);
            $elencoIva [] = $ivaPerc;
        }
    }
    // foreach ($elencoCampagneNome as $campa) {
    //     echo $campa;
    // }
    
    $back = isset($_GET["back"]) ? sanitize_text_field($_GET["back"]) : '';
$get1 = isset($_GET["get1"]) ? sanitize_text_field($_GET["get1"]) : '';
$val1 = isset($_GET["val1"]) ? sanitize_text_field($_GET["val1"]) : '';

$prevId = isset($_GET['prev']) ? sanitize_text_field($_GET['prev']) : '';
$postKli = isset($_GET['k']) ? sanitize_text_field($_GET['k']) : '';
if (!$postKli || $postKli=="" ) {
    $postKli = isset($_POST['prevKliRif']) ? sanitize_text_field($_POST['prevKliRif']) : '';
}  
$prevLeadRif = isset($_GET['lead']) ? sanitize_text_field($_GET['lead']) : '';

//se questa var esiste allora si è di ritorno da un salva ?>

<div class="wrap noPrint">
    <div class="container-fluid">
        <div class="row">
            <?php $gestisciPreventivo = home_url().'/gestisci-preventivo';?>
            <form class="col-12 text-black" method='POST' action='<?php echo esc_url($gestisciPreventivo);?>'>
                <?php wp_nonce_field('preventivo_config_nonce', 'preventivo_config_nonce'); ?>
                <?php 
                // QUESTO FILE SERVE SOLO PER CONFIGURARE, LA CREAZIONE O MODIFICA VA SPOSTATA SU UN ALTRO FILE
                if ($prevId && $prevId!="") { //di ritorno da un SALVA
                    // echo "prevId =$prevId";
                    $visibProd = "";
                    $the_queryPrev = new WP_Query( array( 'post_type' => 'preventivi','page_id' => absint($prevId) ) );
                    if ( $the_queryPrev->have_posts() ) {
                        while ( $the_queryPrev->have_posts() ) {
                            $the_queryPrev->the_post();
                            $prevTitolo = get_post_meta($post->ID, 'prevTitolo', true);
                            $prevNota = get_post_meta($post->ID, 'prevNota', true); 
                            $prevNotaFinale = get_post_meta($post->ID, 'prevNotaFinale', true); 
                            $prevAutore = get_post_meta($post->ID, 'prevAutore', true);
                            $prevNumero = get_post_meta($post->ID, 'prevNumero', true);
                            $prevAnno = get_post_meta($post->ID, 'prevAnno', true);
                            $prevData = get_post_meta($post->ID, 'prevData', true);
                            $prevStato = get_post_meta($post->ID, 'prevStato', true);
                            $prevEmitt = get_post_meta($post->ID, 'prevEmitt', true);
                            $prevModPag = get_post_meta($post->ID, 'prevModPag', true);
                            $prevUnaTantum = get_post_meta($post->ID, 'prevUnaTantum', true);
                            $prevImportoRateo = get_post_meta($post->ID, 'prevImportoRateo', true);
                            $prevImportoNumRate = get_post_meta($post->ID, 'prevImportoNumRate', true);
                            $prevMostraTot = get_post_meta($post->ID, 'prevMostraTot', true);
                            $prevKli = get_post_meta($post->ID, 'prevKli', true);
                            $prevIva = get_post_meta($post->ID, 'prevIva', true);
                            $prevLeadRif = get_post_meta($post->ID, 'prevLeadRif', true);
                            $prevElencoProd = get_post_meta($post->ID, 'prevElencoProd', true);
                            $prevListRifProd = get_post_meta($post->ID, 'prevListRifProd', true);
                            $prevElencoQtaProd = get_post_meta($post->ID, 'prevElencoQtaProd', true);
                            $prevElencoIvaProd = get_post_meta($post->ID, 'prevElencoIvaProd', true);
                            $prevElencoScontoProd = get_post_meta($post->ID, 'prevElencoScontoProd', true);
                            $prevElencoTipoScontoProd = get_post_meta($post->ID, 'prevElencoTipoScontoProd', true);
                            if ($prevElencoProd && $prevElencoProd!="") {
                                $prevElencoProdArray = explode(",", $prevElencoProd);
                                $prevElencoProdArrayTot = count($prevElencoProdArray);
                                $prevListRifProdArray = explode(",",  $prevListRifProd);
                                $prevElencoQtaProdArray = explode(",", $prevElencoQtaProd);
                                $prevElencoIvaProdArray = explode(",", $prevElencoIvaProd);
                                $prevElencoScontoProdArray = explode(",",$prevElencoScontoProd);
                                $prevElencoTipoScontoProdArray = explode(",",$prevElencoTipoScontoProd);
                            }
                            //SCONTI PER SINGOLO PRODOTTO
                            //SCONTO TOTALE PREVENTIVO
                            $prevSconto = get_post_meta($post->ID, 'prevSconto', true);
                            $prevTipoSconto = get_post_meta($post->ID, 'prevTipoSconto', true);
                            // echo "prevTipoSconto: $prevTipoSconto";
                            // $prevElencoProdArrayCount = count($prevElencoProdArray);
                            $the_queryPrevKli = new WP_Query( array( 'post_type' => 'klienti','page_id' => absint($prevKli) ) );
                            if ( $the_queryPrevKli->have_posts() ) {
                                while ( $the_queryPrevKli->have_posts() ) {
                                    $the_queryPrevKli->the_post();
                                    $prevKliTipo = get_post_meta($post->ID, 'kliTipo', true);
                                    //cliente privato o referente
                                    $prevNome = get_post_meta($post->ID, 'kliNome', true);
                                    $prevCognome = get_post_meta($post->ID, 'kliCognome', true);
                                    $prevEmail = get_post_meta($post->ID, 'kliEmail', true);
                                    $prevTelefono = get_post_meta($post->ID, 'kliTelefono', true);
                                    if ($prevKliTipo == "privato") {
                                        //dati privato
                                        $prevCf = get_post_meta($post->ID, 'kliCf', true);
                                        $prevIndirizzo = get_post_meta($post->ID, 'kliPrivIndirizzo', true);
                                        $prevCitta = get_post_meta($post->ID, 'kliPrivCitta', true);
                                        $prevProv = get_post_meta($post->ID, 'kliPrivProv', true);
                                        $prevCap = get_post_meta($post->ID, 'kliPrivCap', true);
                                    } else {
                                        //dati azienda
                                        $prevAziendaNome = get_post_meta($post->ID, 'kliAziendaNome', true);
                                        $prevAziendaPiva = get_post_meta($post->ID, 'kliAziendaPiva', true);
                                        $prevAziendaIndirizzo = get_post_meta($post->ID, 'kliAziendaIndirizzo', true);
                                        $prevAziendaCitta = get_post_meta($post->ID, 'kliAziendaCitta', true);
                                        $prevAziendaProv = get_post_meta($post->ID, 'kliAziendaProv', true);
                                        $prevAziendaCap = get_post_meta($post->ID, 'kliAziendaCap', true);
                                    }
                                }
                            }
                        }
                    }
                    wp_reset_postdata();
                } else { //altrimenti siamo in creazione NUOVO o MODIFICA di uno già esistente dall'elenco 
                    // echo "prevId =NO";
                    $visibProd = "d-none";
                    if ($postKli && $postKli !="") {
                        $prevKli = $postKli;
                        $gestione = 'nuovo'; 
                        $the_queryPrevKli = new WP_Query( array( 'post_type' => 'klienti','page_id' => absint($prevKli) ) );
                        if ( $the_queryPrevKli->have_posts() ) {
                            while ( $the_queryPrevKli->have_posts() ) {
                                $the_queryPrevKli->the_post();
                                $prevKliTipo = get_post_meta($post->ID, 'kliTipo', true);
                                //cliente privato o referente
                                $prevNome = get_post_meta($post->ID, 'kliNome', true);
                                $prevCognome = get_post_meta($post->ID, 'kliCognome', true);
                                $prevEmail = get_post_meta($post->ID, 'kliEmail', true);
                                $prevTelefono = get_post_meta($post->ID, 'kliTelefono', true);
                                if ($prevKliTipo == "privato") {
                                    //dati privato
                                    $prevCf = get_post_meta($post->ID, 'kliCf', true);
                                    $prevIndirizzo = get_post_meta($post->ID, 'kliPrivIndirizzo', true);
                                    $prevCitta = get_post_meta($post->ID, 'kliPrivCitta', true);
                                    $prevProv = get_post_meta($post->ID, 'kliPrivProv', true);
                                    $prevCap = get_post_meta($post->ID, 'kliPrivCap', true);
                                } else {
                                    
                                    //dati azienda
                                    $prevAziendaNome = get_post_meta($post->ID, 'kliAziendaNome', true);
                                    $prevAziendaPiva = get_post_meta($post->ID, 'kliAziendaPiva', true);
                                    $prevAziendaIndirizzo = get_post_meta($post->ID, 'kliAziendaIndirizzo', true);
                                    $prevAziendaCitta = get_post_meta($post->ID, 'kliAziendaCitta', true);
                                    $prevAziendaProv = get_post_meta($post->ID, 'kliAziendaProv', true);
                                    $prevAziendaCap = get_post_meta($post->ID, 'kliAziendaCap', true);
                                }
                            }
                        }
                        wp_reset_postdata();
                    } else {

                        $prevEmitt = isset($_POST['prevEmitt']) ? sanitize_text_field($_POST['prevEmitt']) : '';
                        $prevKli = isset($_POST['prevKli']) ? sanitize_text_field($_POST['prevKli']) : '';
                        $gestione = isset($_POST['prevGestione']) ? sanitize_text_field($_POST['prevGestione']) : ''; 
                        // echo "prevId non esiste, gestione=$gestione e prevKli=$prevKli";
                        
                        // dati del referente
                        $prevKliTipo = isset($_POST["prevKliTipo"]) ? sanitize_text_field($_POST["prevKliTipo"]) : '';
                        $prevNome = isset($_POST['prevNome']) ? sanitize_text_field($_POST['prevNome']) : '';
                        $prevCognome = isset($_POST['prevCognome']) ? sanitize_text_field($_POST['prevCognome']) : '';
                        $prevEmail = isset($_POST['prevEmail']) ? sanitize_text_field($_POST['prevEmail']) : '';
                        $prevTelefono = isset($_POST['prevTelefono']) ? sanitize_text_field($_POST['prevTelefono']) : '';
                        
                        if ($prevKliTipo=="azienda") {
                            $prevAziendaNome = isset($_POST['prevAziendaNome']) ? sanitize_text_field($_POST['prevAziendaNome']) : '';
                            $prevAziendaPiva = isset($_POST['prevAziendaPiva']) ? sanitize_text_field($_POST['prevAziendaPiva']) : '';
                            $prevAziendaIndirizzo = isset($_POST['prevAziendaIndirizzo']) ? sanitize_text_field($_POST['prevAziendaIndirizzo']) : '';
                            $prevAziendaCitta = isset($_POST['prevCAziendaitta']) ? sanitize_text_field($_POST['prevCAziendaitta']) : '';
                            $prevAziendaProv = isset($_POST['prevAziendaProv']) ? sanitize_text_field($_POST['prevAziendaProv']) : '';
                            $prevAziendaCap = isset($_POST['prevAziendaCap']) ? sanitize_text_field($_POST['prevAziendaCap']) : '';
                        } else {
                            $prevCf = isset($_POST['prevCf']) ? sanitize_text_field($_POST['prevCf']) : '';
                            $prevIndirizzo = isset($_POST['prevIndirizzo']) ? sanitize_text_field($_POST['prevIndirizzo']) : '';
                            $prevCitta = isset($_POST['prevCitta']) ? sanitize_text_field($_POST['prevCitta']) : '';
                            $prevProv = isset($_POST['prevProv']) ? sanitize_text_field($_POST['prevProv']) : '';
                            $prevCap = isset($_POST['prevCap']) ? sanitize_text_field($_POST['prevCap']) : '';
                        }
                    }
                }
                if ($gestione == "nuovo") {
                    $tit = "Crea nuovo preventivo";
                    $dicitura = "creato";
                } else {
                    $dicitura = "aggiornato";
                    $tit = "Aggiorna preventivo";
                }
                ?>
                <div class="d-flex justify-content-start align-items-center">
                    <?php
                    if ($back && $back!="") {
                        $homeUrl = home_url(); // URL base del sito
                        $indirizzoBack = $homeUrl ."/".$back."?$get1=$val1";
                        echo "<a href='". esc_url($indirizzoBack) ."' class='btn-tondo-b me-3 mt-2'><i class='ph-bold ph-caret-left'></i></a>";
                    } else { ?>
                        <a href="<?php echo home_url(); ?>/elenco-preventivi" class="btn-tondo-b me-3 mt-2"><i class="ph-bold ph-caret-left"></i></a>
                    <?php } ?>
                    <h1 class="text-uppercase py-3 mb-0 pt-4"><strong><?php echo esc_html($tit);?></strong></h1>
                </div>
                <div class="w-100 border-bottom mb-4"></div>
                <div class="row mb-3">
                    
                    <div class="col-12 d-flex justify-content-start align-items-center mb-4">
                        <p class="mb-0 me-2"><strong>Preventivo N.</strong></p>
                        <div class="d-flex">
                            <?php
                            // ASSEGNO NUMERO AL PREVENTIVO
                            // verifico se già lo avesse
                            if ($prevNumero && $prevNumero!= "") {
                                // già lo ha quindi mi arriva dai custom field del prev stesso
                                echo "<input style='max-width:100px' class='form-control me-2 text-end' name='prevNumero' value='". esc_attr($prevNumero) ."' id='prevNumero' type='text' readonly>";
                                echo "/";
                                echo "<input style='max-width:100px' class='form-control ms-2' name='prevAnno' value='". esc_attr($prevAnno) ."' id='prevAnno' type='text' readonly>";
                            } else {
                                echo esc_html("Scegliere emittente");
                            } 
                            ?>
                        </div>
                        <p class="mb-0 mx-2 testo-blu"><strong>del*</strong></p>
                        <?php if ($prevData && $prevData !="") {
                            echo "<input style='max-width:160px' class='form-control' name='prevData' value='". esc_attr($prevData) ."' id='prevData' type='date'>";
                        } else {
                            echo "<input style='max-width:160px' class='form-control' name='prevData' value='' id='prevData' type='date'>";
                        } 
                        $elencoStatiArray = array("Bozza","Inviato","Revisione","Accettato","Rifiutato");
                        $elencoStatiArrayTot = count($elencoStatiArray);
                        echo "</div>";
                        echo "<div class='col-12 d-flex justify-content-start align-items-center mb-4 border-bottom pb-4'>";
                        echo "<p class='mx-3 mb-0'>Stato:</p>";
                        echo "<select id='prevStato' name='prevStato' class='form-select' style='width:140px;''>";
                        for ($stato = 0;$stato<$elencoStatiArrayTot;$stato++) {
                            if ($elencoStatiArray[$stato]== $prevStato) {
                                echo "<option value='$elencoStatiArray[$stato]' selected>$elencoStatiArray[$stato]</option>";
                            } else {
                                echo "<option value='$elencoStatiArray[$stato]'>$elencoStatiArray[$stato]</option>";
                            }
                        }
                        echo "</select>";
                        if ($prevId && $prevId!="") {
                            $listaAutori = get_users( );
                            foreach ($listaAutori as $autore) {
                                if($autore->ID == $prevAutore) {
                                    $nomePrevAutore = $autore->display_name;
                                }
                            }
                                
                            echo "<p class='mx-3 mb-0'>Autore: ". esc_html($nomePrevAutore) ."</p><input id='prevAutore' name='prevAutore' value='". esc_attr($prevAutore) ."' class='form-control' style='width:200px' readonly>";
                        } else {
                            echo "<p class='mx-3 mb-0'>Autore: ". esc_html($my_user) ."</p><input id='prevAutore' name='prevAutore' value='". esc_attr($my_user_id) ."' class='form-control' style='width:60px' readonly>";    
                        } 
                        if ($prevLeadRif && $prevLeadRif !="") {
                            $the_queryLeadRif = new WP_Query( array( 'post_type' => 'leads','page_id' => absint($prevLeadRif) ) );
                            if ( $the_queryLeadRif->have_posts() ) {
                                while ( $the_queryLeadRif->have_posts() ) {
                                    $the_queryLeadRif->the_post();
                                    $leadTitolo = get_the_title();
                                }
                            }
                            wp_reset_postdata();
                        }
                        ?>
                        <p class='mx-3 mb-0'>Lead di riferimento: <strong><span id='prevLeadRifTitolo'><?php echo esc_html($leadTitolo);?></span></strong></p>
                        <button type="button" class="btn btn-verde" data-bs-toggle="modal" data-bs-target="#cercaLead">Scegli</button>
                        <input id='prevLeadRif' name='prevLeadRif' value="<?php echo esc_attr($prevLeadRif);?>" class="form-control d-none"> 
                        
                    </div>
                </div>
                <div class="row mb-3 justify-content-start align-items-start">
                    <div class="col-12 d-flex mb-3 d-none">
                        <p class="mb-0 me-3"><strong>ID cliente/ID preventivo:</strong></p>
                        <input id="prevKli" name="prevKli" value="<?php echo esc_attr($prevKli);?>" class="me-3" readonly> / <input id="prevId" name="prevId" value="<?php echo esc_attr($prevId);?>" class="ms-3" readonly>
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <p class="mb-0 testo-blu"><strong>Emittente*:</strong></p>
                                <?php if (!$prevEmitt || $prevEmitt=="") {
                                    $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish'));
                                    if ( $the_queryEmitt->have_posts() ) {
                                        echo "<select id='prevEmitt' name='prevEmitt' class='ms-2 form-select w-70'>";
                                        echo "<option value='' selected>Scegli...</option>";
                                        while ( $the_queryEmitt->have_posts() ) {
                                            $the_queryEmitt->the_post();
                                            //cliente privato o referente
                                            $emittId = get_the_ID();
                                            $emittNome = get_post_meta($emittId, 'emittNome', true);
                                            echo "<option value='$emittId'>$emittNome ($emittId)</option>";
                                        }
                                        echo "</select>";
                                    }
                                    wp_reset_postdata();
                                } else {
                                    $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti', 'page_id' => absint($prevEmitt)));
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
                                            echo "<p style='margin-left:8px'><strong>$emittNome</strong><br>";
                                            echo "$emittIndirizzo<br>";
                                            echo "$emittCap $emittCitta ($emittProv)<br>";
                                            echo "P.IVA: $emittPiva<br>";
                                            echo "CF: $emittCF</p>";
                                        }
                                    }
                                    wp_reset_postdata();
                                    echo "<input id='prevEmitt' name='prevEmitt' value='". esc_attr($prevEmitt) ."' class='me-3 d-none' readonly>";
                                } ?>
                            </div>
                            <div class="col-12 col-md-6">
                                <p class="mb-0 testo-blu"><strong>Intestazione*:</strong></p>
                                <?php if ($prevKliTipo=="azienda") {
                                    echo "<p style='margin-left:8px'><strong>". esc_html($prevAziendaNome) ."</strong><br>";
                                    echo "$prevAziendaIndirizzo<br>";
                                    echo "$prevAziendaCap ". esc_html($prevAziendaCitta) ." ($prevAziendaProv)<br>";
                                    echo "P.IVA: ". esc_html($prevAziendaPiva) ."</p>";
                                    echo "<p>Alla cortese att.ne di ". esc_html($prevNome) ." ". esc_html($prevCognome) ."<br>
                                    <em>Email:</em> ". esc_html($prevEmail) ."<br> <em>Tel.:</em> ". esc_html($prevTelefono) ."</p>";
                                } else {
                                    echo "<p style='margin-left:8px'><strong>". esc_html($prevNome) ." ". esc_html($prevCognome) ."</strong><br>";
                                    echo "$prevIndirizzo<br>";
                                    echo "$prevCap ". esc_html($prevCitta) ." ($prevProv)</p>";
                                    echo "<p style='margin-left:8px'><em>CF:</em> ". esc_html($prevCf) ."<br>
                                    <em>Email:</em> ". esc_html($prevEmail) ."<br><em>Tel.:</em> ". esc_html($prevTelefono) ."</p>";
                                } ?>
                            </div>
                            <div class="col-12 d-flex justify-content-start align-items-center mb-5">
                                <p class="mb-0 me-2 testo-blu"><strong>Titolo*:</strong></p>
                                <?php if ($prevTitolo && $prevTitolo!= "") {
                                    echo "<input class='form-control   ' name='prevTitolo' value='$prevTitolo' id='prevTitolo' type='text'>";
                                } else {
                                    echo "<input class='form-control   ' name='prevTitolo' value='' id='prevTitolo' type='text'>";
                                } ?>
                            </div>
                            <div class="col-12 mb-3 bg-arancione pt-2 d-none">
                                <h5 class="text-white text-center">ORA È POSSIBILE TESTARE QUESTA PAGINA</h5>
                            </div>
                            <div class="col-12 mb-3">
                                <h5>Note di stampa</h5>
                            </div>
                            <div class="col-12 col-md-6  mb-3">
                                <label for="prevModPag">Modalità di pagamento:</label>
                                <select id="prevModPag" name="prevModPag" class="form-select">
                                    <option>--</option>
                                    <?php 
                                    $elencoModPag = ["Bonifico Bancario","Pagamento SEPA"];
                                    foreach ($elencoModPag as $mod) {
                                        if ($mod == $prevModPag) {
                                            echo "<option value='$mod' selected>$mod</option>";
                                        } else {
                                            echo "<option value='$mod'>$mod</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-6 mb-3">
                                <label for="prevUnaTantum">Una tantum (in €):</label>
                                <input class='form-control' name='prevUnaTantum' value='<?php echo $prevUnaTantum;?>' id='prevUnaTantum' type='text'>
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label for="prevImportoRateo">Importo rate (in €):</label>
                                <input class='form-control' name='prevImportoRateo' value='<?php echo $prevImportoRateo;?>' id='prevImportoRateo' type='text'>
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label for="prevImportoNumRate">Numero di rate:</label>
                                <input class='form-control' name='prevImportoNumRate' value='<?php echo $prevImportoNumRate;?>' id='prevImportoNumRate' type='number'>
                            </div>
                            <div class="col-12 col-md-4 mb-3">
                                <label for="prevMostraTot">Vuoi mostrare il totale?</label>
                                <select id="prevMostraTot" name="prevMostraTot" class="form-select">
                                    <option>Scegli...</option>
                                    <?php 
                                    $elencoOpzMostraTot = ["No","Sì"];
                                    foreach ($elencoOpzMostraTot as $opz) {
                                        if ($opz == $prevMostraTot) {
                                            echo "<option value='$opz' selected>$opz</option>";
                                        } else {
                                            echo "<option value='$opz'>$opz</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                            <?php if ($prevId && $prevId!="") { ?>
                            <div class="col-12 col-md-12 mb-3">
                                <label for="prevNota" class="d-flex justify-content-start align-items-center">Introduzione:<button type="button" class="bottoncino-arancione ms-3" data-bs-toggle="modal" data-bs-target="#introPreventivo"><i class="ph-fill ph-pencil"></i></button>
                                </label>
                                <div class="p-3 rounded-3 bg-white"><?php echo $prevNota;?></div>
                                <textarea class='form-control d-none' name='prevNota' id='prevNota'><?php echo $prevNota;?></textarea>
                            </div>
                            <div class="col-12 col-md-12 mb-3">
                                <label for="prevNotaFinale" class="d-flex justify-content-start align-items-center">Nota finale:<button type="button" class="bottoncino-arancione ms-3" data-bs-toggle="modal" data-bs-target="#finalePreventivo"><i class="ph-fill ph-pencil"></i></button>
                                </label>
                                <div class="p-3 rounded-3 bg-white"><?php echo $prevNotaFinale;?></div>
                                <textarea class='form-control d-none' name='prevNotaFinale' id='prevNotaFinale'><?php echo $prevNotaFinale;?></textarea>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                
                <div class="row mb-3 justify-content-start align-items-center border-bottom pb-3">
                    <div class="col-12">
                        <?php
                        if ($prevNumero && $prevNumero!= "") {
                            echo "<p><strong>Prodotti</strong></p>";
                            echo "<div id='elencoProdotti' class='table-responsive'>";
                            echo "<table class='table'>";
                            echo "<thead>";
                            echo "<tr>";
                            echo "<th scope='col' class=' '>CODICE</th>";
                            echo "<th scope='col' class=' '>IMG</th>";
                            echo "<th scope='col'>NOME</th>";
                            echo "<th scope='col'>Prezzo</th>";
                            echo "<th scope='col'>Quantità</th>";
                            echo "<th scope='col'>IVA</th>";
                            echo "<th scope='col' colspan='2'>Sconto</th>";
                            echo "<th scope='col' class=' '>Azioni</th>";
                            echo "</tr>";
                            echo "</thead>";
                            echo "<tbody>";
                            if ($prevElencoProdArray && $prevElencoProdArray!="") {
                                $indicePrev =0;
                                for ($prod=0;$prod<$prevElencoProdArrayTot; $prod++) {
                                    // echo "indice: $indicePrev";
                                    $the_queryProd = new WP_Query( array( 'post_type' => 'prodotti', 'page_id' => $prevElencoProdArray[$prod] ) );
                                    if ( $the_queryProd->have_posts() ) {
                                        while ( $the_queryProd->have_posts() ) {
                                            $the_queryProd->the_post();
                                            $prodTit = get_the_title();
                                            $prodDescrizione = get_post_meta($post->ID, 'prodDescrizione', true);
                                            $prodCodice = get_post_meta($post->ID, 'prodCodice', true);
                                            $prodEAN = get_post_meta($post->ID, 'prodEAN', true);
                                            $prodMarca = get_post_meta($post->ID, 'prodMarca', true);
                                            $prodListino = get_post_meta($post->ID, 'prodListino', true);
                                            $prodCategoria = get_post_meta($post->ID, 'prodCategoria', true);
                                            $prodTipologia = get_post_meta($post->ID, 'prodTipologia', true);
                                            $prodDisponibile = get_post_meta($post->ID, 'prodDisponibile', true);
                                            // $prodIva = get_post_meta($post->ID, 'prodIva', true);
                                            if ( has_post_thumbnail() ) {
                                                $imgEvid = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
                                            }
                                            // INIZIA CERCA PREZZO
                                            if ($prevListRifProdArray[$prod] && $prevListRifProdArray[$prod]!="n") {
                                                // echo "<br>$prod";
                                                // echo "<br>prevListRifProdArray: $prevListRifProdArray[$prod]<br>";
                                                // echo var_dump($prevListRifProdArray);
                                                $prodPrezzo = "da listino";
                                                //carica listino
                                                $the_queryListRifProd = new WP_Query( array( 'post_type' => 'listini', 'page_id' => $prevListRifProdArray[$prod] ) );
                                                if ( $the_queryListRifProd->have_posts() ) {
                                                    while ( $the_queryListRifProd->have_posts() ) {
                                                        $the_queryListRifProd->the_post();
                                                        $listinoElencoProd = get_post_meta($post->ID, 'listinoElencoProd', true);
                                                        // echo "Elenco prods listino: $listinoElencoProd<br>";
                                                        $listinoElencoProdArray = explode(",",$listinoElencoProd);
                                                        $listinoElencoProdArrayTot = count($listinoElencoProdArray);
                                                        $listinoElencoProdEuro = get_post_meta($post->ID, 'listinoElencoProdEuro', true);
                                                        $listinoElencoProdEuroArray = explode(",",$listinoElencoProdEuro);
                                                        $listinoElencoProdCent = get_post_meta($post->ID, 'listinoElencoProdCent', true);
                                                        $listinoElencoProdCentArray = explode(",",$listinoElencoProdCent);
                                                        for ($pr=0;$pr<$listinoElencoProdArrayTot;$pr++) {
                                                            // echo "id prod in list: $listinoElencoProdArray[$pr]<br>";
                                                            // echo "id prod in prev: $prevElencoProdArray[$prod]<br>";
                                                            if ($listinoElencoProdArray[$pr]==$prevElencoProdArray[$prod]) {
                                                                $prodPrezzoEuro = $listinoElencoProdEuroArray[$pr];
                                                                $prodPrezzoCent = $listinoElencoProdCentArray[$pr];
                                                            }
                                                        }
                                                        unset($pr);
                                                    }
                                                }
                                                //individua index id prod
                                            } else {
                                                $prodPrezzoEuro = get_post_meta($post->ID, 'prodPrezzoInternoEuro', true);
                                                $prodPrezzoCent = get_post_meta($post->ID, 'prodPrezzoInternoCent', true);
                                            }
                                            $prodPrezzo = $prodPrezzoEuro.".".$prodPrezzoCent;
                                            // FINE CERCA PREZZO
                                            echo "<tr id='scontaProd_$prevElencoProdArray[$prod]' class='singoloProdotto'>";
                                            echo "<th scope='row' class=' '>$prodCodice</th>";
                                            echo "<td>";
                                            if ( ! empty( $imgEvid[0] ) ) {
                                                echo "<img src='$imgEvid[0]' class='mb-3' width='120px'>";
                                            } else {
                                                echo "<div class='bg-light border' style='width:120px;height:80px'></div>";
                                            }
                                            echo"</td>";
                                            echo "<td>$prodTit";
                                            echo "</td>";
                                            // echo "<td>$prodEAN</td>";
                                            // echo "<td class=' '>$prodListino</td>";
                                            // echo "<td class=' '>$prodCategoria/$prodTipologia</td>";
                                            // echo "<td class=' '>$prodDisponibile</td>";
                                            echo "<td style='text-align:right' class='prodPrezzo'>$prodPrezzo</td>";//////////////////////////////////////PREZZO!!!
                                            echo "<td ><input type='number' class='prodQta form-control ' value='$prevElencoQtaProdArray[$indicePrev]' style='width:100px' onchange='aggiornaQta(\"$prevElencoProdArray[$prod]\")'></td>";
                                            echo "<td>";
                                            echo "<select class='prodIva form-select' name='prodIva' onchange='aggiornaIve(\"$prevElencoProdArray[$prod]\")'>";
                                            foreach ($elencoIva as $iva) {
                                                if ($prevElencoIvaProdArray[$indicePrev]==$iva) {
                                                    echo "<option value='$iva' selected>$iva</option>";
                                                } else {
                                                    echo "<option value='$iva'>$iva</option>";
                                                }
                                            }
                                            echo "</select>";
                                            echo "</td>";
                                            echo "<td class='' colspan='2'>";
                                            echo "<div class='d-flex justify-content-start align-items-center'>";
                                            echo "<input type='number' name='prodSconto' class='form-control prodSconto me-2' value='$prevElencoScontoProdArray[$indicePrev]' style='width:100px' min='0' onchange='scontaProd(\"$prevElencoProdArray[$prod]\")'>";
                                            echo "<select class='form-select prodTipoSconto' style='width:100px' onchange='scontaProd(\"$prevElencoProdArray[$prod]\")'>";
                                            if ($prevElencoTipoScontoProdArray[$indicePrev] == "perc" ) {
                                                echo "<option value='perc' selected>%</option>";
                                                echo "<option value='euro'>€</option>";
                                            } else {
                                                echo "<option value='euro' selected>€</option>";
                                                echo "<option value='perc'>%</option>";
                                            }
                                            echo "</select>";
                                            echo "</div>";
                                            echo "</td>";
                                            echo "<td class='text-center'>";
                                            if ($prevStato !="Accettato") {
                                                echo "<button type='button' class='bottoncino-rosso cancellaProd font-20' onclick='cancProd(this,\"$prevElencoProdArray[$prod]\")'><i class='ph-bold ph-trash'></i></button><button type='button' onclick='calcolaTotali();jQuery(this).addClass(\"d-none\");jQuery(this).siblings(\".avvisoPremiSalva\").removeClass(\"d-none\");' class='btn btn-verde avvisoSalva d-none'>Aggiorna totali</button>";
                                                echo "<p class='avvisoPremiSalva d-none text-rosso'>Fai click sul bottone Salva</p>";
                                            }
                                            echo "</td>";
                                            echo "</tr>";
                                        }

                                        unset($imgEvid);
                                        unset($prodPrezzo);
                                    }
                                    wp_reset_postdata();
                                    $indicePrev++;
                                }
                                unset($prod);
                            } else {
                                echo "<tr><td colspan='10' style='text-align:center;padding-top:16px;padding-bottom:16px;color:#8e8e8e'><em>Non ci sono ancora prodotti per questo preventivo</em></td></tr>";
                            } 
                            //VISUALIZZAZIONE DEL TOTALE
                            echo "<tr>";
                            echo "<th scope='row'></th>";
                            echo "<td colspan='5' style='text-align:right'>Totale imponibile</td>";
                            echo "<td id='totaleImponibilePrev' colspan='3' style='font-weight:700'></td>";
                            echo "</tr>";
                            echo "<tr>";
                            echo "<th scope='row'></th>";
                            echo "<td colspan='5' style='text-align:right'>Sconto preventivo</td>";
                            echo "<td id='scontoTotPrev' colspan='3' style='font-weight:700'></td>";
                            echo "</tr>";
                            echo "<tr>";
                            echo "<th scope='row'></th>";
                            echo "<td colspan='5' style='text-align:right'>Totale prodotti</td>";
                            echo "<td id='prezzoTotPrev' colspan='3' style='font-weight:700'></td>";
                            echo "</tr>";
                           
                                // INIZIO SCONTO
                                // echo "<tr>";
                                // echo "<th scope='row'></th>";
                                // echo "<td colspan='5' style='text-align:right;;vertical-align:middle'>Sconto</td>";
                                // echo "<td colspan='3'><div style='display:flex;justify-content:start;align-item:center'><input type='number' name='prevSconto' id='prevSconto' value='$prevSconto' class='form-control me-2' style='width:100px'>";
                                // echo "<select class='form-select' id='prevTipoSconto' name='prevTipoSconto' style='width:100px'>";
                                // if ($prevTipoSconto == "perc" ) {
                                //     echo "<option value='perc' selected>%</option>";
                                //     echo "<option value='euro'>€</option>";
                                // } else {
                                //     echo "<option value='euro' selected>€</option>";
                                //     echo "<option value='perc'>%</option>";
                                // }
                                // echo "</select>";
                                // echo "</div>";
                                // echo "</td>";
                                
                                // echo "</tr>";
                                // FINE SCONTO
                                // INIZIO TOTALI
                                echo "<tr>";
                                echo "<th scope='row'></th>";
                                echo "<td colspan='5' style='text-align:right'>Totale senza IVA</td>";
                                echo "<td colspan='3' style='font-weight:700'><input id='prezzoSenzaIva' name='prezzoSenzaIva' type='text' class='border-0 bg-transparent font-700' style='width:120px' placeholder='calcolo...' readonly></td>";
                                
                                echo "</tr>";
                                echo "<tr>";
                                echo "<th scope='row'></th>";
                                echo "<td colspan='5' style='text-align:right'>IVA</td>";
                                echo "<td colspan='3' style='font-weight:700'><input id='prezzoConIva' name='prezzoConIva' placeholder='calcolo...' class='border-0 bg-transparent font-700' style='width:120px' readonly></td>";
                                
                                echo "</tr>";
                                // FINE TOTALI
                                echo "<tr>";
                                echo "<th scope='row'></th>";
                                echo "<td colspan='5' style='text-align:right;vertical-align:middle'>Totale preventivo</td>";
                                echo "<td colspan='3' id='prezzoDef' style=';font-weight:700;vertical-align:middle'>calcolo...</td>";
                                echo "</tr>";
                                echo "</tbody>";
                                echo "</table>";   
                                echo "</div>";
                                if ($prevStato !="Accettato") {
                                    // if ($prevElencoProd && $prevElencoProd!="") {

                                    echo "<div class='d-flex justify-content-end align-items-center pb-3 mb-3 border-bottom'>";
                                    // echo "<button type='button' onclick='window.print()' class='btn btn-brand me-4'>Stampa</button>";
                                    echo "<a href='".home_url()."/scarica-pdf?prev=$prevId' id='btnGeneraPdf' target='_blank' class='btn btn-arancione me-4' title='Stampa, scarica o editare il preventivo in formato PDF'>Genera PDF</a>";
                                    echo "<button id='prevSalva' type='submit' class='btn btn-verde'>Salva</button>";
                                    echo "<button type='button' class='btn btn-verde ms-4' data-bs-toggle='modal' data-bs-target='#generaVendita'>Genera vendita...</button>";
                                    echo "</div>";
                                    // echo "</div>";
                                    
                                    // } else {
                                    //     echo "<div class='d-flex justify-content-end align-items-center'>";
                                    //     echo "<button type='button' onclick='window.print()' class='btn btn-brand me-4'>Stampa</button>";
                                    //     echo "<button id='prevSalva' type='submit' class='btn btn-verde'>Salva</button>";
                                    //     echo "</diV>";
                                    // }
                                } else {
                                    echo "<div class='d-flex justify-content-end align-items-end flex-column'>";
                                    echo "<p class='text-rosso'><em>Questo preventivo è stato accettato quindi non può essere modificato.</em></p>";
                                    echo "<a href='".home_url()."/elenco-contratti?apriNC=1&prev=$prevId' class='btn btn-verde'>Genera vendita</a>";
                                    echo "</div>";
                                }
                            } else {
                                echo "<div class='pb-4 ms-2 text-end' style='color:#8e8e8e'>";
                                echo "<button id='prevSalvaOff' type='button' class='btn btn-grigio'>Aggiungi prodotti</button><button id='prevSalva' type='button' class='btn btn-verde d-none'>Aggiungi prodotti</button>";
                                echo "<p class='mt-3'><em>Per aggiungere prodotti, salva il preventivo</em></p>";
                                echo "</div>";
                            }
                            ?>
                        <div class="bg-ev-giallo p-3 d-none">
                            <?php //echo $prevElencoProd." - ".$prevElencoQtaProd."<br>";
                            // echo "elenco QTA prod: $prevElencoQtaProdArray[0], $prevElencoQtaProdArray[1]<br>";?>
                            <p><small>Debug prodotti:</small></p>
                            <div class="d-flex"><span class="w-25">ids:</span> <input class="form-control" name="prevElencoProd" value="<?php echo $prevElencoProd; ?>" id="prevElencoProd" type="text" ></div>
                            <div class="d-flex"><span class="w-25">listini rif:</span> <input class="form-control" name="prevListRifProd" value="<?php echo $prevListRifProd; ?>" id="prevListRifProd" type="text" ></div>
                            <div class="d-flex"><span class="w-25">qta:</span> <input class="form-control" name="prevElencoQtaProd" value="<?php echo $prevElencoQtaProd; ?>" id="prevElencoQtaProd" type="text" ></div>
                            <div class="d-flex"><span class="w-25">iva:</span> <input class="form-control" name="prevElencoIvaProd" value="<?php echo $prevElencoIvaProd; ?>" id="prevElencoIvaProd" type="text" ></div>
                            <div class="d-flex"><span class="w-25">sconto:</span> <input class="form-control" name="prevElencoScontoProd" value="<?php echo $prevElencoScontoProd; ?>" id="prevElencoScontoProd" type="text" ></div>
                            <div class="d-flex"><span class="w-25">tipo sconto:</span> <input class="form-control" name="prevElencoTipoScontoProd" value="<?php echo $prevElencoTipoScontoProd; ?>" id="prevElencoTipoScontoProd" type="text" ></div>
                            <!-- <p><small>Debug: prezzi prodotti. nv=non variato</small></p>
                            <input class="form-control" name="prevElencoPrezziProd" value="<?php //echo $prevElencoPrezziProd; ?>" id="prevElencoPrezziProd" type="text" >
                            <p><button id="prevSalva" type="submit" class="btn btn-verde d-none">Salva</button></p> -->
                        </div>
                    </div>
                    <?php 
                    // VERIFICA SE STATO DIVERSO DA ACCETTATO
                    if ($prevStato !="Accettato") {
                    ?>
                        <div class="col-12 <?php echo $visibProd;?>">
                        <h3 class="mb-2">Gestisci prodotti per questo preventivo</h3>
                            <div class="d-none d-flex justify-content-start align-items-center">
                                <input id="prodAppoId" name="prodAppoId" class="form-control me-3" placeholder="prodAppoId">
                                <input id="prevGestione" name="prevGestione" value="<?php echo $gestione;?>" class="form-control me-3" placeholder="prevGestione">
                                <input id="prevListino" name="prevListino" value="<?php echo $gestione;?>" class="form-control me-3" placeholder="prevListino">
                            </div>
                            <div class="d-flex justify-content-start align-items-center">
                                <p id="prodScelto" class="mb-0 me-4">Prodotti selezionati:<br></p>
                                <!-- <button id="apriElencoProd" type="button" class="btn btn-brand me-4">Scegli...</button> -->
                                <button id="prodAggiungi" type="submit" class="btn btn-verde d-none me-4">Aggiungi</button>
                                <button id="prodAggiungiOff" type="button" class="btn btn-grigio d-none">Aggiungi</button>
                                <!-- <button id="prodReset" type="button" class="btn btn-grigio d-none">Annulla</button> -->
                            </div>
                        </div>
                        <div id="elencoProdottiScegli" class="col-12 mt-3 <?php echo $visibProd;?>">
                            <?php
                            // carico listini
                            $the_queryListini = new WP_Query( array( 'post_type' => 'listini', 'post_status' => 'publish', 'meta_key' =>'listinoVisibile', 'meta_value' => 'si' ) );//carico tutte le campagne
                            if ( $the_queryListini->have_posts() ) {
                                $listiniNomeArray = [];
                                $listiniIdArray = [];
                                $listinoElencoProdArray = [];
                                $listinoElencoEuroArray = [];
                                $listinoElencoCentArray = [];
                                while ( $the_queryListini->have_posts() ) {
                                    $the_queryListini->the_post();
                                    $listinoNome = get_the_title();
                                    $listinoId = get_the_ID();
                                    $listinoElencoProd = get_post_meta($post->ID, 'listinoElencoProd', true);
                                    $listinoElencoProdEuro = get_post_meta($post->ID, 'listinoElencoProdEuro', true);
                                    $listinoElencoProdCent = get_post_meta($post->ID, 'listinoElencoProdCent', true);
                                    //creo gli array
                                    $listiniNomeArray []=$listinoNome;
                                    $listiniIdArray []=$listinoId;
                                    $listinoElencoProdArray []=$listinoElencoProd;
                                    $listinoElencoEuroArray []=$listinoElencoProdEuro;
                                    $listinoElencoCentArray []=$listinoElencoProdCent;
                                }
                                
                                $listiniIdArrayTot =count($listiniIdArray);
                            }
                            wp_reset_postdata();
                            // carico categorie
                            $the_queryKategorie = new WP_Query( array( 'post_type' => 'kategorie', 'post_status' => 'publish' ) );//carico tutte le campagne
                            if ( $the_queryKategorie->have_posts() ) {
                                $kategorieNomeArray = [];
                                $kategorieIdArray = [];
                                while ( $the_queryKategorie->have_posts() ) {
                                    $the_queryKategorie->the_post();
                                    $kategoriaNome = get_the_title();
                                    $kategoriaId = get_the_ID();
                                    $kategorieNomeArray []=$kategoriaNome;
                                    $kategorieIdArray []=$kategoriaId;
                                    $kategorieIdArrayTot=count($kategorieIdArray);
                                }
                            }
                            wp_reset_postdata();
                            // carico tipologie
                            $the_queryTipologie = new WP_Query( array( 'post_type' => 'tipologie', 'post_status' => 'publish' ) );//carico tutte le campagne
                            if ( $the_queryTipologie->have_posts() ) {
                                $tipologieNomeArray = [];
                                $tipologieIdArray = [];
                                while ( $the_queryTipologie->have_posts() ) {
                                    $the_queryTipologie->the_post();
                                    $tipologiaNome = get_the_title();
                                    $tipologiaId = get_the_ID();
                                    $tipologieNomeArray []=$tipologiaNome;
                                    $tipologieIdArray []=$tipologiaId;
                                    $tipologieIdArrayTot=count($tipologieIdArray);
                                }
                            }
                            wp_reset_postdata();
                            // $the_queryProd = new WP_Query( array( 'post_type' => 'prodotti', 'meta_key' => 'prodDisponibile', 'meta_value' => 'si' ) );
                            // $the_queryProd = new WP_Query( array( 'post_type' => 'prodotti', 'meta_query' => array(array('key' => 'prodDisponibile', 'value' => 'si'),array('key'=>'prevElencoProd','value'=>array($prevElencoProd),'compare' =>'NOT IN') ) ));
                            $the_queryProd = new WP_Query( array( 'post_type' => 'prodotti', 'meta_query' => array(array('key' => 'prodDisponibile', 'value' => 'si') ) ));
                            if ( $the_queryProd->have_posts() ) {
                                echo "<div class='table-responsive'>";
                                echo "<table class='table'>";
                                echo "<thead>";
                                echo "<tr>";
                                echo "<th scope='col' class=' '></th>";
                                echo "<th scope='col' class=' '>Fornitore</th>";
                                echo "<th scope='col' class=' '>Prodotto</th>";
                                echo "<th scope='col' class=' '>Categoria</th>";
                                echo "<th scope='col' class=' '>Tipologia</th>";
                                echo "<th scope='col' class=' '>Listino</th>";
                                echo "<th scope='col' class=' '>Prezzo</th>";
                                echo "<th scope='col' class=' '>Azioni</th>";
                                echo "</tr>";
                                
                                echo "</thead>";
                                echo "<tbody>";
                                echo "<tr>";
                                echo "<td class='bg-light'></td>";
                                echo "<td class='bg-light'></td>";
                                echo "<td class='bg-light'><input id='cercaNomeProd' name='cercaNomeProd' class='form-control'></td>";
                                echo "<td class='bg-light'>";
                                echo "<select id='cercaCategoriaProd' name='cercaCategoriaProd' class='form-select'>";
                                echo "<option value=''>Scegli...</option>";
                                for ($k=0;$k<$kategorieIdArrayTot;$k++) {
                                    echo "<option value='$kategorieNomeArray[$k]'>$kategorieNomeArray[$k]</option>";
                                }
                                unset($k);
                                echo "</select>";
                                echo "</td>";
                                echo "<td class='bg-light'>";
                                echo "<select id='cercaTipologiaProd' name='cercaTipologiaProd' class='form-select'>";
                                echo "<option value=''>Scegli...</option>";
                                for ($t=0;$t<$tipologieIdArrayTot;$t++) {
                                    echo "<option value='$tipologieNomeArray[$t]'>$tipologieNomeArray[$t]</option>";
                                }
                                unset($t);
                                echo "</select>";
                                echo "</td>";
                                echo "<td class='bg-light'><select id='cercaListinoProd' name='cercaListinoProd' class='form-select'>";
                                echo "<option value=''>Scegli...</option>";
                                for ($l=0;$l<$listiniIdArrayTot;$l++) {
                                    echo "<option value='$listiniNomeArray[$l]'>$listiniNomeArray[$l]</option>";
                                }
                                unset($l);
                                echo "</select>";
                                echo "</td>";
                                echo "<td class='bg-light'></td>";
                                echo "<td class='font-13 bg-light'><button type='button' class='bottoncino-arancione' onclick='resetFiltriProd()'><i class='ph ph-arrows-clockwise'></i></button></td>";
                                echo "</tr>";
                                while ( $the_queryProd->have_posts() ) {
                                    $the_queryProd->the_post();
                                    $prodScegliId = get_the_ID();// ---------------------- USARE QUESTO PER TESTARE ELENCO PRODS ARRAY DEL LISTINO
                                    //echo "<tr><td>SIAMO QUI</td></tr>";
                                    $prodScegliTit = get_the_title();
                                    $prodScegliDescrizione = get_post_meta($post->ID, 'prodDescrizione', true);
                                    $prodScegliCodice = get_post_meta($post->ID, 'prodCodice', true);
                                    $prodScegliEAN = get_post_meta($post->ID, 'prodEAN', true);
                                    $prodScegliMarca = get_post_meta($post->ID, 'prodMarca', true);
                                    $prodPrezzoInternoEuro = get_post_meta($post->ID, 'prodPrezzoInternoEuro', true);
                                    $prodPrezzoInternoCent = get_post_meta($post->ID, 'prodPrezzoInternoCent', true);
                                    // cerco nome listino
                                    $prodScegliListino = get_post_meta($post->ID, 'prodListino', true);// --------------- DEPRECATA
                                    $prodScegliListinoArray = explode(',', $prodScegliListino);// --------------- DEPRECATA
                                    $prodScegliListinoArrayTot=count($prodScegliListinoArray);// --------------- DEPRECATA
                                    $elencoListini ="";// --------------- DEPRECATA
                                    if ( has_post_thumbnail() ) {
                                        $imgEvid = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
                                    }
                                    // primo for per i listini che ha il prodotto
                                    $elencoPrezzi="";
                                    // echo "to id listini: $listiniIdArrayTot<br>";
                                    // secondo for per tutti i lisitni per individuare quello compreso nel primo for
                                    for ($lst=0;$lst<$listiniIdArrayTot;$lst++) {
                                        $arrTemp = explode(",",$listinoElencoProdArray[$lst]);
                                        $arrEuroTemp = explode(",",$listinoElencoEuroArray[$lst]);
                                        $arrCentTemp = explode(",",$listinoElencoCentArray[$lst]);
                                        $arrTempTot = count($arrTemp);
                                        // echo "listino: $lst; prod: $prodScegliId; prods: $listinoElencoProdArray[$lst]<br>";
                                        if (in_array($prodScegliId,$arrTemp)) {
                                            // echo "C'è?<br>";
                                            for ($prodPos=0;$prodPos<$arrTempTot;$prodPos++) {
                                                if ($arrTemp[$prodPos]==$prodScegliId) {
                                                    $elencoPrezzi .= "<div class='d-flex justify-content-between align-items-center mb-2 flex-wrap' style='white-space:nowrap'>".$arrEuroTemp[$prodPos].",".$arrCentTemp[$prodPos]." € <button type='button' class='btn btn-brand font-12 selezProd ms-2' onclick='prodPronto($prodScegliId,\"$prodScegliTit\",$listiniIdArray[$lst],this)'>Seleziona</button><button type='button' class='btn btn-rosso font-12 deSelezProd d-none' onclick='disattSelez(this,$prodScegliId,\"$prodScegliTit\")'>Deseleziona</button><p class='font-12 text-center avvAggiungi w-100 text-wrap mx-auto text-center d-none'><em>Ora fai click sul bottone <strong>AGGIUNGI</strong> in alto</em></p></div>";
                                                    $elencoListini .="<div class='mb-2 py-1'>".$listiniNomeArray[$lst]."</div>";//
                                                }
                                            }
                                        } 

                                        unset($prodPresente);
                                    }
                                    // unset($lst);
                                    
                                    // unset($lstRif);
                                    $prodScegliCategoria = get_post_meta($post->ID, 'prodCategoria', true);
                                    $elencoCateg="";
                                    for ($categ=0;$categ<$kategorieIdArrayTot;$categ++) {
                                        if ($prodScegliCategoria == $kategorieIdArray[$categ]) {
                                            $elencoCateg =$kategorieNomeArray[$categ];
                                        }
                                    }
                                    unset($categ);
                                    $prodScegliTipologia = get_post_meta($post->ID, 'prodTipologia', true);
                                    $elencoTipol="";
                                    for ($tipol=0;$tipol<$tipologieIdArrayTot;$tipol++) {
                                        if ($prodScegliTipologia == $tipologieIdArray[$tipol]) {
                                            $elencoTipol =$tipologieNomeArray[$tipol];
                                        }
                                    }
                                    unset($tipol);
                                    $prodScegliDisponibile = get_post_meta($post->ID, 'prodDisponibile', true);
                                    // $prodScegliIva = get_post_meta($post->ID, 'prodIva', true);
                                    echo "<tr class='rigaProd'>";
                                    echo "<td>";
                                    echo "<div class='d-flex align-items-center'>";
                                    if ( ! empty( $imgEvid[0] ) ) {
                                        echo "<img src='$imgEvid[0]' class='' width='120px'>";
                                    } else {
                                        echo "<div class='bg-light border' style='width:120px;height:80px'></div>";
                                    }
                                    echo "</div>";
                                    echo "</td>";
                                    echo "<td class='font-13 bg-transparent prodBrand'>$prodMarca</td>";
                                    // echo "<td class='font-13 bg-transparent prodNome'>$prodScegliTit($prodScegliId)</td>";
                                    echo "<td class='font-13 bg-transparent prodNome font-600'>$prodScegliTit</td>";
                                    echo "<td class='font-13 bg-transparent prodCat'>$elencoCateg</td>";
                                    echo "<td class='font-13 bg-transparent prodTipo'>$elencoTipol</td>";

                                    if ($elencoListini=="") {
                                        echo "<td class='font-13 bg-transparent prodListino testo-grigio'>Nessun listino associato</td>";
                                    } else {
                                        echo "<td class='font-13 bg-transparent prodListino'>$elencoListini</td>";
                                    }
                                    if ($elencoPrezzi=="") {
                                        if ($prodPrezzoInternoEuro !="") {
                                            echo "<td colspan='2' class='font-13 prodElencoPrezzi przInt'>";
                                            echo "<div class='d-flex justify-content-between align-items-center mb-2 flex-wrap' style='white-space:nowrap'>";
                                            echo "$prodPrezzoInternoEuro,$prodPrezzoInternoCent € <button type='button' class='btn btn-brand font-12 selezProd' onclick='prodPronto($prodScegliId,\"$prodScegliTit\",\"n\",this)'>Seleziona</button>";
                                            echo "<button type='button' class='font-12 btn btn-rosso deSelezProd d-none' onclick='disattSelez(this,$prodScegliId,\"$prodScegliTit\")'>Deseleziona</button>";
                                            echo "<p class='font-12 text-center avvAggiungi w-100 text-wrap mx-auto text-center d-none'>";
                                            echo "<em>Ora fai click sul bottone <strong>AGGIUNGI</strong> in alto</em>";
                                            echo "</p>";
                                            echo "</div>";
                                            echo "</td>";
                                        } else {
                                            echo "<td colspan='2' class='font-13 prodElencoPrezzi przNo'><div class='d-flex justify-content-between align-items-center mb-2 testo-grigio' style='white-space:nowrap'>Imposta un prezzo</div></td>";
                                        }
                                    } else {
                                        echo "<td colspan='2' class='font-13 prodElencoPrezzi przElenco'>$elencoPrezzi</td>";
                                    }
                                    // echo "<td class='font-13'><button type='button' class='btn btn-brand font-12 selezProd' onclick='prodPronto($prodScegliId,\"$prodScegliNome\")'>Seleziona</button></td>";
                                    $imgEvid="";
                                    unset($elencoPrezzi);
                                }
                                echo "</tr>";
                                echo "</tbody>";
                                echo "</table>";
                                echo "</div>";
                            }
                            wp_reset_postdata();
                            ?>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </form>
        </div>
        <!--INIZIO ALLEGATI -->
        <?php if ($prevId && $prevId!="" && $prevId!=0) { ?>
            <h3 class="mb-4 text-black"><strong>Allegati</strong></h3>

        
        <?php $args = array(
            'post_type' => 'attachment',
            'numberposts' => -1,
            'post_status' => null,
            'post_parent' => $prevId,
            'orderby' => 'title',
            'order' => 'ASC'
        );
        $attachments = get_posts( $args );
        echo "<div class='row mb-4 py-4 bg-white'>";
        if ( $attachments ) {
            foreach ( $attachments as $attachment ) {
                // $controllo_nome = apply_filters( 'the_title', $attachment->post_title );
                // $foto= wp_get_attachment_image_src( $attachment->ID, 'full');
                $IDfile = $attachment->ID;
                $attachment_metadata = wp_get_attachment_metadata( $attachment->ID );
                $pesoFile = $attachment_metadata['filesize'];
                $pesoFile = $pesoFile/1000;
                $pesoFile = number_format($pesoFile,0);
                ?>
                <div class="col-12 col-md-4 d-flex justify-content-center align-items-center flex-column">
                    <div class="position-relative">
                        <?php echo wp_get_attachment_image( $attachment->ID, 'thumbnail' );
                        $allegato = home_url()."/".$attachment->post_title;?>
                        <a href="<?php echo $allegato;?>" download class="position-absolute top-0 start-0 translate-middle bottoncino-verde" style="box-shadow:4px 4px 8px rgba(0,0,0,0.25)"><i class="ph-bold ph-download-simple"></i></a>
                        <a title="elimina allegato" href="<?php echo home_url(); ?>/cancella-file?IDfile=<?php echo $IDfile;?>&rdc=configura-preventivo&pTp=prev&pID=<?php echo $prevId;?>" class="position-absolute top-0 start-100 translate-middle bottoncino-rosso" style="box-shadow:4px 4px 8px rgba(0,0,0,0.25)"><i class="ph ph-trash"></i></a>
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
            ?>
        </div>
            
        <div class="row">
            <div class="col-12 col-md-6">
                <p class="mb-2"><strong>Aggiungi un allegato</strong></p>
                <p class="font-12"><em>Trascina o premi sfoglia</em></p>
                <form action="<?php echo home_url(); ?>/carica-file?rdc=configura-preventivo&pTp=prev&pID=<?php echo $prevId;?>" method="post" enctype="multipart/form-data" class="d-flex justify-content-start align-items-center">
                    <input type="file" name="profile_picture" class="form-control me-4 p-4 rounded-3" onchange="jQuery('#btnCaricaAllegato').removeClass('d-none')" style="border:4px dashed #dee2e6;" />
                    <button type="submit" name="submit" class="btn btn-verde d-none" id="btnCaricaAllegato">Carica</button>
                </form>
            </div>
        </div>
        <!--FINE ALLEGATI -->
        <div class="row  ">

            <div class="col-12 my-5">
                <!-- <button type="button" onclick="window.print()" class="btn btn-brand me-3">Stampa</button> -->
                <?php if ($prevId && $prevId!="") { ?>
                <!-- <a href="/genera-pdf-preventivo-avanzato?prev=<?php //echo esc_attr($prevId); ?>" class="btn btn-rosso" target="_blank">Scarica PDF</a> -->
                <?php } ?>
            </div>
            <div class="col-12 my-5 d-none">
                <p class="font-700 text-dark">Per stampare o salvare un PDF di questo preventivo:</p>
                <ul>
                    <li>Tieni premuto CTRL+P (o CMD+P su Mac) per aprire la finestra di dialogo per la stampa da browser</li>
                    <li>Scegli una stampante o l'opzione "Salva PDF"</li>
                    <li>Consiglio. Imposta i seguenti margini: superiore 2,5 cm (o 1 pollice), laterali e inferiore 1,25 cm (o 0,5 pollici)</li>
                    <li>Deseleziona la stampa delle intestazioni, del pie' di pagina e degli sfondi</li>
                    <li>Quindi premi "Salva" o "Stampa"</li>
                </ul>
                <p class="text-center mb-0 d-none"><a href="<?php echo home_url(); ?>/elenco-clienti" class="btn btn-rosso">Vai all'elenco clienti</a></p>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<div class="modal fade" id="cercaLead" tabindex="-1" aria-labelledby="cercaLeadLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="cercaLeadLabel">Scegli un lead di riferimento</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <input name="cercaLead" class="form-control mb-4" placeholder="cerca..." type="text">
        <!-- <button type="button" class="bottoncino-verde ms-3"><i class="ph-bold ph-magnifying-glass"></i></button> -->
        <?php 
        // scegli lead di riferimento
        $the_queryLeads = new WP_Query( array( 'post_type' => 'leads', 'post_status' => 'publish'));
        if ( $the_queryLeads->have_posts() ) {
            echo "<div id='btnLeadCont' class='d-flex flex-column'>";
            while ( $the_queryLeads->have_posts() ) {
                $the_queryLeads->the_post();
                $titoloLead = get_the_title();
                $leadId = get_the_ID();
                echo "<button type='button' onclick='jQuery(\"#prevLeadRif\").val($leadId);jQuery(\"#prevLeadRifTitolo\").text(\"#$leadId\"+\" - \"+\"$titoloLead\");' class='btn btn-alink mb-3 border btnLead' data-bs-dismiss='modal'>$titoloLead</button>";
            }
            echo "</div>";
        }
        wp_reset_postdata();
        ?>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="generaVendita" tabindex="-1" aria-labelledby="generaVenditaLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="generaVenditaLabel">Genera vendita</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/preventivo-accettato-vendita">
                <div class="modal-body">
                    <div class="row">
                        <div class='mb-3 col-12'>
                            <h4>Per generare una vendita da questo preventivo, è necessario metterlo in stato <strong>"Accettato"</strong>.<br>
                        Vuoi metterlo in stato "Accettato" e generare una vendita <strong>direttamente</strong> da questa finestra di dialogo?</h4>
                            <input type='text' name='idPrev' class='form-control d-none' value='<?php echo $prevId;?>'>                        
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde">Procedi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="introPreventivo" tabindex="-1" aria-labelledby="introPreventivoLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="introPreventivoLabel">Introduzione</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="update-preventivo-form" class="position-relative">
                        <!-- Nonce per CSRF protection -->
                        <?php wp_nonce_field('update_preventivo_intro', '_wpnonce'); ?>
                        
                        <!-- Campo nascosto per l'ID preventivo -->
                        <input type="hidden" name="preventivoP" value="<?php echo $prevId; ?>">
                        <!-- Create the editor container -->
                        <div id="editor" class="h-auto bg-white text-black" style="min-height:200px;border-radius: 0 0 8px 8px">
                            <?php echo $prevNota;?>
                        </div>
                        <!-- Pulsante di invio -->
                        <button onclick="prendiHTMLPrev(this,<?php echo $prevId;?>)" type="button" id="btnPrendiHTML" class="btn btn-brand font-400 position-absolute bottom-0 end-0 me-3 mb-2 d-none">Aggiorna</button>
                        <textarea id='modprevContent' name='modprevContent' class='form-control d-none'></textarea>
                        <div id="message-area" style="margin-top: 20px;"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="finalePreventivo" tabindex="-1" aria-labelledby="finalePreventivoLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="finalePreventivoLabel">Nota finale</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <form id="update-preventivo-finale-form" class="position-relative">
                        <!-- Nonce per CSRF protection -->
                        <?php wp_nonce_field('update_preventivo_finale', '_wpnonce'); ?>
                        
                        <!-- Campo nascosto per l'ID preventivo -->
                        <input type="hidden" name="preventivoP" value="<?php echo $prevId; ?>">
                        <!-- Create the editorFinale container -->
                        <div id="editorFinale" class="h-auto bg-white text-black" style="min-height:200px;border-radius: 0 0 8px 8px">
                            <?php echo $prevNotaFinale;?>
                        </div>
                        <!-- Pulsante di invio -->
                        <button type="button" id="prendiHTMLPrevFinale" class="btn btn-brand font-400 position-absolute bottom-0 end-0 me-3 mb-2 d-none" data-preventivo-id="<?php echo $prevId;?>">Aggiorna</button>
                        <textarea id='modprevContentFinale' name='modprevContentFinale' class='form-control d-none'></textarea>
                        <div id="message-area-finale" style="margin-top: 20px;"></div>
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
$prevDataArray = explode("-",$prevData);
$prevDataIta = $prevDataArray[2]."/".$prevDataArray[1]."/".$prevDataArray[0];
echo "<div class='soloP' style='color:#030B6D'>";
echo "<p class='w-50 float-start'><strong>$emittNome</strong><br>";
echo "$emittIndirizzo<br>";
echo "$emittCap $emittCitta ($emittProv)<br>";
echo "P.IVA: $emittPiva<br>";
echo "CF: $emittCF</p>";
echo "<p class=' text-end w-50 float-start mb-5 pb-5'><strong>Prev. N. $prevNumero / $prevAnno del $prevDataIta</strong></p>";
if ($prevKliTipo=="azienda") {
echo "<p class='w-50 text-end ms-auto'><strong>$prevAziendaNome</strong><br>";
echo "$prevAziendaIndirizzo<br>";
echo "$prevAziendaCap $prevAziendaCitta ($prevAziendaProv)<br>";
echo "P.IVA: $prevAziendaPiva</p>";
echo "<p>Alla cortese att.ne di $prevNome $prevCognome<br>
<em>Email:</em> $prevEmail<br> <em>Tel.:</em> $prevTelefono</p>";
} else {
echo "<p class=' text-end'><strong>$prevNome $prevCognome</strong><br>";
echo "$prevIndirizzo<br>";
echo "$prevCap $prevCitta ($prevProv)</p>";
echo "<p class=' text-end'><em>CF:</em> $prevCf<br>
<em>Email:</em> $prevEmail<br><em>Tel.:</em> $prevTelefono</p>";
}
echo "<h3 class='text-uppercase font-600 text-black mb-4' style='border-bottom:2px solid #000;color:#251C36'>OFFERTA: $prevTitolo</h3>";
if ($prevNota && $prevNota!="") {
    echo "$prevNota";
}
if ($prevModPag && $prevModPag!="" && $prevModPag!="--") {
    echo "<p class='font-16'><strong>MODALITÀ DI PAGAMENTO:</strong> $prevModPag<br>";
}
if ($prevUnaTantum && $prevUnaTantum!="") {
    echo "<strong>IMPORTO UNA TANTUM:</strong> € $prevUnaTantum<br>";
}
if ($prevImportoRateo && $prevImportoRateo!="") {
    echo "<strong>RATEO:</strong> $prevImportoNumRate rate da € $prevImportoRateo + IVA</p>";
}

// echo "<p class=''><strong>Prodotti</strong></p>";
echo "<div class='w-100 d-flex mb-2 border-bottom border-top py-2' style='background-color:#7057A8!important'>";
echo "<div class='w-70 ps-2'>DESCRIZIONE</div>";
echo "<div class='w-10 text-end'>Prezzo</div>";
echo "<div class='w-10 text-center'>Iva</div>";
echo "<div class='w-10 text-center'>Qt.à</div>";
echo "</div>";
$indicePrev =0;
// echo var_dump($prevElencoProdArray);
// foreach ($prevElencoProdArray as $prodotto) {
// echo "tot elenco prod: $prevElencoProdArrayTot";
for ($prod=0;$prod<$prevElencoProdArrayTot; $prod++) {
    $the_queryProdPrint = new WP_Query( array( 'post_type' => 'prodotti', 'page_id' => $prevElencoProdArray[$prod] ) );
    if ( $the_queryProdPrint->have_posts() ) {
        while ( $the_queryProdPrint->have_posts() ) {
            $the_queryProdPrint->the_post();
            $contenuto = get_the_content();
            $prodNome = get_the_title();
            $prodDescrizione = get_post_meta($post->ID, 'prodDescrizione', true);
            $prodPrezzoAppo = get_post_meta($post->ID, 'prodPrezzo', true);
            // $prodPrezzo = number_format($prodPrezzoAppo,2,",",".");
            $prodPrezzo = str_replace(",", ".", $prodPrezzoAppo);
            $prodIva = get_post_meta($post->ID, 'prodIva', true);
            if ( has_post_thumbnail() ) {
                $imgEvid2 = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
            }
            echo "<div class='w-100 d-flex'>";
            echo "<div class='w-15'>";
            if ( ! empty( $imgEvid2[0] ) ) {
                echo "<img src='$imgEvid2[0]' class='mb-3 float-start me-4'>";
            } 
            echo "</div>";
            echo "<div class='w-55 ps-2 font-12' style='overflow-wrap:break-word'>";
            // INIZIA CERCA PREZZO
            if ($prevListRifProdArray[$prod] && $prevListRifProdArray[$prod]!="n") {
                $prodPrezzo = "da listino";
                // echo var_dump($prevListRifProdArray);
                //carica listino
                $the_queryListRifProd = new WP_Query( array( 'post_type' => 'listini', 'page_id' => $prevListRifProdArray[$prod] ) );
                if ( $the_queryListRifProd->have_posts() ) {
                    while ( $the_queryListRifProd->have_posts() ) {
                        $the_queryListRifProd->the_post();
                        $listinoElencoProd = get_post_meta($post->ID, 'listinoElencoProd', true);
                        $listinoElencoProdArray = explode(",",$listinoElencoProd);
                        $listinoElencoProdArrayTot = count($listinoElencoProdArray);
                        $listinoElencoProdEuro = get_post_meta($post->ID, 'listinoElencoProdEuro', true);
                        $listinoElencoProdEuroArray = explode(",",$listinoElencoProdEuro);
                        $listinoElencoProdCent = get_post_meta($post->ID, 'listinoElencoProdCent', true);
                        $listinoElencoProdCentArray = explode(",",$listinoElencoProdCent);
                        for ($pr=0;$pr<$listinoElencoProdArrayTot;$pr++) {
                            if ($listinoElencoProdArray[$pr]==$prevElencoProdArray[$prod]) {
                                $prodPrezzoEuro = $listinoElencoProdEuroArray[$pr];
                                $prodPrezzoCent = $listinoElencoProdCentArray[$pr];
                            }
                        }
                        unset($pr);
                    }
                }
                //individua index id prod
            } else {
                // echo "prodottto: $prodotto<br>";
                // echo var_dump($prevListRifProdArray);
                // echo "non da listino: $prevListRifProd";
                $prodPrezzoEuro = get_post_meta($post->ID, 'prodPrezzoInternoEuro', true);
                $prodPrezzoCent = get_post_meta($post->ID, 'prodPrezzoInternoCent', true);
            }
            $prodPrezzo = $prodPrezzoEuro.".".$prodPrezzoCent;
            // FINE CERCA PREZZO
            echo "<p><strong>$prodNome</strong><br>";
            echo "<strong>$prodDescrizione</strong></p>";
            echo "$contenuto";
            echo "</div>";
            echo "<div class='w-10 text-end'>$prodPrezzo €</div>";
            echo "<div class='w-10 text-center'>$prodIva %</div>";
            echo "<div class='w-10 text-center'>$prevElencoQtaProdArray[$indicePrev]</div>";
            echo "</div>";
            echo "<div class='w-100 mb-3 border-bottom'></div>";
            unset($prodPrezzo);
            unset($imgEvid2);
        }
        wp_reset_postdata();
    }
    $indicePrev++;
}
unset($prod);
if ($prevMostraTot == "Sì") {
    if ($prevSconto && $prevSconto !="") {
        if ($prevTipoSconto=="euro") {
            $prevTipoScontoSimb="€";
        } else {
            $prevTipoScontoSimb="%";
        }
        echo "<div class='w-100 d-flex pb-3'>";
        echo "<div class='w-80 ps-2 text-end'>SCONTO</div>";
        echo "<div id='prevScontoPrint' class='w-20 text-end'>$prevSconto $prevTipoScontoSimb</div>";
        echo "</div>";
        echo "<div class='w-100 mb-2 border-bottom'></div>";
    }
    echo "<div class='w-100 d-flex pb-2'>";
    echo "<div class='w-80 ps-2 text-end'>IVA</div>";
    echo "<div id='prezzoIvaPrint' class='w-20 text-end font-700'></div>";
    echo "</div>";
    echo "<div class='w-100 mb-2 border-bottom'></div>";
    echo "<div class='w-100 d-flex pb-2'>";
    echo "<div class='w-80 ps-2 text-end'>TOTALE</div>";
    echo "<div id='prezzoDfPrint' class='w-20 text-end font-700'></div>";
    echo "</div>";
    if ($prevNotaFinale && $prevNotaFinale!="") {
        echo "<div class='mt-4'>$prevNotaFinale</div>";
    }
    echo "<div class='w-100 mb-2 border-bottom'></div>";
    echo "</div>";
}
?>


<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<!-- Include custom commands - RIMOSSO: già caricato in header e footer -->
<!-- Initialize Quill editor -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Descrizione...',
        // modules: {
        //     toolbar:"#toolbar",
        // }
    });
    
    // Initialize Quill for the final note editor
    const quillFinale = new Quill('#editorFinale', {
        theme: 'snow',
        placeholder: 'Nota finale...',
        // modules: {
        //     toolbar:"#toolbar",
        // }
    });
    
    // Make quill globally accessible
    window.quill = quill;
    window.quillFinale = quillFinale;
});

    document.addEventListener('DOMContentLoaded', function() {
        // Wait for quill to be initialized
        setTimeout(function() {
            if (window.quill) {
                window.quill.on('text-change', () => {
                jQuery("#btnPrendiHTML").removeClass("d-none");
                });
                
                // Set initial content
                var htmlIniziale = jQuery("#modprevContent").val();
                if (htmlIniziale) {
                    jQuery(".ql-editor").html(htmlIniziale);
                }
                jQuery("#btnPrendiHTML").addClass("d-none");
            }
            
            // Handle quillFinale events
            if (window.quillFinale) {
                window.quillFinale.on('text-change', () => {
                    jQuery("#prendiHTMLPrevFinale").removeClass("d-none");
                });
                
                // Set initial content for final note
                var htmlInizialeFinale = jQuery("#modprevContentFinale").val();
                if (htmlInizialeFinale) {
                    jQuery("#editorFinale .ql-editor").html(htmlInizialeFinale);
                }
                jQuery("#prendiHTMLPrevFinale").addClass("d-none");
            }
            
            // Add event listener for the final note button
            jQuery("#prendiHTMLPrevFinale").on('click', function() {
                var preventivoId = jQuery(this).data('preventivo-id');
                if (typeof prendiHTMLPrevFinale === 'function') {
                    prendiHTMLPrevFinale(this, preventivoId);
                } else {
                    console.error('prendiHTMLPrevFinale function not found');
                }
            });
        }, 100);
    });

window.addEventListener("load", function() {
	calcolaTotali();
	// avvia();
});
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