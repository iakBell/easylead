<?php
/*Template name: elenco prodotti*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

    // CARICO TUTTE LE CATEGORIE
    $the_queryKategrieNew = new WP_Query( array( 'post_type' => 'kategorie', 'post_status' => 'publish' ) );
    if ( $the_queryKategrieNew->have_posts() ) {
        $tutteLeKatTit = array();
        $tutteLeKatID = array();
        while ( $the_queryKategrieNew->have_posts() ) {
            $the_queryKategrieNew->the_post();
            $kateTit = get_the_title();
            $kateId = get_the_ID();
            $tutteLeKatTit []=$kateTit;
            $tutteLeKatID []=$kateId;
        }
        $tutteLeKatIDTot = count($tutteLeKatID);
        wp_reset_postdata();
    }
    // CARICO TUTTE LE TIPOLOGIE
    $the_queryTipolNew = new WP_Query( array( 'post_type' => 'tipologie', 'post_status' => 'publish' ) );
    if ( $the_queryTipolNew->have_posts() ) {
        $tutteLeTipolTit = array();
        $tutteLeTipolID = array();
        while ( $the_queryTipolNew->have_posts() ) {
            $the_queryTipolNew->the_post();
            $tipoloTit = get_the_title();
            $tipoloId = get_the_ID();
            $tutteLeTipolTit []=$tipoloTit;
            $tutteLeTipolID []=$tipoloId;
        }
        $tutteLeTipolIDTot = count($tutteLeTipolID);
        wp_reset_postdata();
    }
    // CARICO TUTTI I LISTINI
    $the_queryListiniNew = new WP_Query( array( 'post_type' => 'listini', 'post_status' => 'publish' ) );
    if ( $the_queryListiniNew->have_posts() ) {
        $tuttiListiniTit = array();
        $tuttiListiniID = array();
        while ( $the_queryListiniNew->have_posts() ) {
            $the_queryListiniNew->the_post();
            $LisitnoTit = get_the_title();
            $LisitnoId = get_the_ID();
            $tuttiListiniTit []=$LisitnoTit;
            $tuttiListiniID []=$LisitnoId;
        }
        $tuttiListiniIDTot = count($tuttiListiniID);
        wp_reset_postdata();
    }
    
    if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { ?>
        
    <!-- <div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem"> -->
<div class="wrap pt-0 pt-md-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 d-flex justify-content-start align-items-center py-3">
                    <h1 class="mb-0"><strong>Prodotti</strong></h1>
                    <button class='ms-auto bottoncino-verde' data-bs-toggle='modal' data-bs-target='#prodottoNuovo'><i class='ph ph-plus'></i></button>
                </div>
                <!--  INIZIO FILTRI -->
                <div id="filtraProdotti" class="col-12 d-flex justify-content-start align-items-center mb-3">
                    <i class="ph-bold ph-magnifying-glass font-20"></i>
                    <input onkeyup="cercaCerca(this,'.rowProdotto','.prodottoNome')" name="cercaProdottoNome" class="form-control font-12 ms-3 filtroProd" placeholder="nome..." type="text" style="width:200px">
                    <input onkeyup="cercaCerca(this,'.rowProdotto','.prodottoDescrizione')" name="cercaProdottoDescrizione" class="form-control font-12 ms-3 filtroProd" placeholder="descrizione..." type="text" style="width:200px">
                    <input onkeyup="cercaCerca(this,'.rowProdotto','.prodottoCodice')" name="cercaProdottoCodice" class="form-control font-12 ms-3 filtroProd" placeholder="codice..." type="text" style="width:200px">
                    <select onchange="cercaCerca(this,'.rowProdotto','.prodottoCategoria')" name="cercaProdottoCategoria" class="form-select ms-3 font-12 filtroProd">
                        <option value="">Scegli categoria...</option>
                        <?php foreach ($tutteLeKatTit as $katTit) {
                            echo "<option value='$katTit'>$katTit</option>";
                        } ?>
                    </select>
                    <select onchange="cercaCerca(this,'.rowProdotto','.prodottoTipologia')" name="cercaProdottoTipologia" class="form-select ms-3 font-12 filtroProd">
                        <option value="">Scegli tipologia...</option>
                        <?php foreach ($tutteLeTipolTit as $tipoloTit) {
                            echo "<option value='$tipoloTit'>$tipoloTit</option>";
                        } ?>
                    </select>
                    <select onchange="cercaCerca(this,'.rowProdotto','.prodottoListino')" name="cercaProdottoListino" class="form-select ms-3 font-12 filtroProd">
                        <option value="">Scegli listino...</option>
                        <?php foreach ($tuttiListiniTit as $listinoTit) {
                            echo "<option value='$listinoTit'>$listinoTit</option>";
                        } ?>
                    </select>
                    <button type="button" class="bottoncino-arancione ms-3" onclick="filtriReset('.filtroProd','.rowProdotto')"><i class="ph ph-eraser"></i></button>
                </div>
                <!-- FINE FILTRI -->
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table font-12">
                            <thead>
                                <tr id='elenco_fornitori'>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Descrizione</th>
                                    <th scope="col">Codice/EAN</th>
                                    <th scope="col">Prezzo</th>
                                    <th scope="col">% IVA</th>
                                    <th scope="col">Marca</th>
                                    <th scope="col">Categoria</th>
                                    <th scope="col">Tipologia</th>
                                    <th scope="col">Disponibilità</th>
                                    <th scope="col">Listini</th>
                                    <th scope="col">Azioni</th><!-- 11 -->
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                $the_queryProdotti = new WP_Query( array( 'post_type' => 'prodotti', 'post_status' => 'publish') );
                                if ( $the_queryProdotti->have_posts() ) {
                                    $indiceFornitori = 1;
                                    while ( $the_queryProdotti->have_posts() ) {
                                        $the_queryProdotti->the_post();
                                        $prodId = get_the_ID();
                                        $prodTit = get_the_title();
                                        $prodContent = get_the_content();
                                        // $prodNome = get_post_meta($post->ID, 'prodNome', true);
                                        $prodDescrizione = get_post_meta($post->ID, 'prodDescrizione', true);
                                        $prodCodice = get_post_meta($post->ID, 'prodCodice', true);
                                        $prodEAN = get_post_meta($post->ID, 'prodEAN', true);
                                        // $prodPrezzo = get_post_meta($post->ID, 'prodPrezzo', true);
                                        $prodPrezzoInternoEuro = get_post_meta($post->ID, 'prodPrezzoInternoEuro', true);
                                        $prodPrezzoInternoCent = get_post_meta($post->ID, 'prodPrezzoInternoCent', true);
                                        $prodMarca = get_post_meta($post->ID, 'prodMarca', true);
                                        $prodCategoria = get_post_meta($post->ID, 'prodCategoria', true);
                                        $prodTipologia = get_post_meta($post->ID, 'prodTipologia', true);
                                        $prodDisponibile = get_post_meta($post->ID, 'prodDisponibile', true);
                                        $prodIva = get_post_meta($post->ID, 'prodIva', true);
                                        // echo "--------------------------------prodKat: $prodCategoria ";
                                        // CARICAMENTO CATEGORIA
                                        if ($prodCategoria && $prodCategoria!="" && $prodCategoria!=0) {
                                            $the_queryKategrie = new WP_Query( array( 'post_type' => 'kategorie', 'post_status' => 'publish','page_id' => $prodCategoria ) );
                                            if ( $the_queryKategrie->have_posts() ) {
                                                
                                                while ( $the_queryKategrie->have_posts() ) {
                                                    $the_queryKategrie->the_post();
                                                    $katTit = get_the_title();
                                                    // the_title();
                                                    // echo "<br>";
                                                }
                                                wp_reset_postdata();
                                            }
                                        }
                                        // CARICAMENTO TIPOLOGIA
                                        if ($prodTipologia && $prodTipologia!="") {
                                            $the_querytipologie = new WP_Query( array( 'post_type' => 'tipologie', 'post_status' => 'publish','page_id' => $prodTipologia ) );
                                            if ( $the_querytipologie->have_posts() ) {
                                                
                                                while ( $the_querytipologie->have_posts() ) {
                                                    $the_querytipologie->the_post();
                                                    $tipoTit = get_the_title();
                                                }
                                                wp_reset_postdata();
                                            }
                                        }
                                        // INIZIO CARICAMENTO LISTINI CABLATI
                                        // --------------------------------------------ELIMINARE L'IF E CERCARE IL LISTINO MEDIANTE L'ARRAY PROD DEL LISTINO STESSO
                                        
                                        $the_queryListini = new WP_Query( array( 'post_type' => 'listini', 'post_status' => 'publish') );
                                        if ( $the_queryListini->have_posts() ) {
                                            $listiniIdArray = array();
                                            $listiniTitArray = array();
                                            while ( $the_queryListini->have_posts() ) {
                                                $the_queryListini->the_post();
                                                $listinoElencoProd = get_post_meta($post->ID, 'listinoElencoProd', true);
                                                $listinoElencoProdArray = explode(",", $listinoElencoProd);
                                                if (in_array($prodId,$listinoElencoProdArray)) {
                                                    $listiniIdArray [] = get_the_ID();
                                                    $listiniTitArray [] = get_the_title();
                                                }
                                                
                                                // for ($ls=0;$ls<$prodListinoArrayTot;$ls++) {
                                                //     if ($listinoID==$prodListinoArray[$ls]) {
                                                //         $listiniTitArray [] = $listinoTit;
                                                //         $listiniIdArray [] = $listinoID;
                                                //         // echo "listino in listProd";
                                                //         break;
                                                //     }
                                                // }
                                                // unset($ls);
                                            }
                                            // echo "listinoTit: $listinoTit ($prodListino)<br>";
                                            // echo "FINE $prodTit - $prodListino<br><br>";
                                            $listiniIdArrayTot = count($listiniTitArray);
                                            // echo "listiniIdArrayTot: $listiniIdArrayTot<br>";
                                            $elencoListiniProdotto = "";
                                            for ($l=0;$l<$listiniIdArrayTot;$l++) {
                                                $elencoListiniProdotto .= "<i class='ph ph-caret-right me-2'></i><a href='/listino/?lstn=$listiniIdArray[$l]' class='prodottoListino'>".$listiniTitArray[$l]."</a><br>";
                                            }
                                            unset($ls);
                                            wp_reset_postdata();
                                        }
                                        // FINE CARICAMENTO LISTINI 
                                        
                                        // INIZIO SCHEDA PRODOTTO
                                        echo "<tr id='prodotto_$prodId' class='bg-light rowProdotto'>";
                                            echo "<td><span class='prodottoNome'>$prodTit</span><span class='prodottoTit d-none'>$prodTit</span></td>";
                                            echo "<td><span class='prodottoDescrizione'>$prodDescrizione</span></td>";
                                            echo "<td><span class='prodottoCodice'>$prodCodice</span> / <span class='prodottoEAN'>$prodEAN</span></td>";
                                            echo "<td><span class='prodottoPrezzo' style='white-space:nowrap'>$prodPrezzoInternoEuro,$prodPrezzoInternoCent €</span></td>";
                                            echo "<td><span class='prodottoIVA'>$prodIva</span></td>";
                                            echo "<td><span class='prodottoMarca'>$prodMarca</span></td>";
                                            echo "<td><span class='prodottoCategoria'>$katTit</span></td>";
                                            echo "<td><span class='prodottoTipologia'>$tipoTit</span></td>";
                                            echo "<td><span class='prodottoDisponibile'>$prodDisponibile</span></td>";
                                            echo "<td><span class='prodottoListinoGroup' style='white-space: nowrap;'>$elencoListiniProdotto</span></td>";
                                            echo "<td>";
                                                echo "<div class='d-flex'>";
                                                // echo "<a href='/prodotto?prd=$prodId' class='bottoncino-brand mx-2'><i class='ph-bold ph-eye'></i></a>";
                                                // echo "<button onclick='jQuery(\"#prodottoModifica_$prodId\").toggle()' class='bottoncino-arancione mx-2'><i class='ph-bold ph-pencil'></i></button>";
                                                echo "<a href='/prodotto?prd=$prodId' class='bottoncino-arancione mx-2'><i class='ph-fill ph-pencil'></i></a>";
                                                echo "<button onclick='comunicaProdDaEliminare(\"$prodId\",\"$prodTit\")' class='bottoncino-rosso mx-2' data-bs-toggle='modal' data-bs-target='#eliminaProdotto'><i class='ph ph-trash'></i></button>";
                                                echo "</div>";
                                            echo "</td>";
                                        echo "</tr>";// FINE SCHEDA PRODOTTO
                                        // INIZIO MODIFICA PRODOTTO
                                        // echo "<tr id='prodottoModifica_$prodId' style='display:none'>";
                                        // echo "<td colspan='11'>";
                                        // echo "<form method='POST' action='/modifica-prodotto' class=' bg-ev-giallo px-3'>";// INIZIO MODIFICA PRODOTTO
                                        // echo "<div class='row'>";
                                        // echo "<div class='col-12'>";
                                        // echo "<input type='text' name='prodottoId' value='$prodId' readonly class='form-control d-none'>";
                                        // echo "<input type='text' name='modProdottoTit' class='form-control d-none' value='$prodTit'>";
                                        // echo "</div>";
                                        // echo "<h4 class='my-3'>MODIFICA PRODOTTO</h4>";
                                        // echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        // echo "<select class='form-select' name='modProdottoDisponibile'>";
                                        // if ($prodDisponibile=="si") {
                                        //     echo "<option value='si' selected>Disponibile</option>";
                                        //     echo "<option value='no'>Non disponibile</option>";
                                        // } else {
                                        //     echo "<option value='si'>Disponibile</option>";
                                        //     echo "<option value='no' selected>Non disponibile</option>";
                                        // }
                                        // echo "</select>";
                                        // echo "<label for='modProdottoDisponibile'>Disponibilità:</label>";
                                        // echo "</div>";
                                        // echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        // echo "<input type='text' name='modProdottoNome' class='form-control' value='$prodTit'>";
                                        // echo "<label for='modProdottoNome'>Nome</label>";
                                        // echo "</div>";
                                        // echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        // echo "<input type='text' name='modProdottoDescrizione' class='form-control' value='$prodDescrizione'>";
                                        // echo "<label for='modProdottoDescrizione'>Descrizione</label>";
                                        // echo "</div>";
                                        // echo "<div class='mb-3 col-12'>";
                                        // echo "<textarea name='modprodContent' class='form-control'>$prodContent</textarea>";
                                        // echo "<label for='modprodContent'>Specifiche</label>";
                                        // echo "</div>";
                                        // echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        // echo "<input type='text' name='modProdottoCodice' class='form-control' value='$prodCodice'>";
                                        // echo "<label for='modProdottoCodice'>Codice</label>";
                                        // echo "</div>";
                                        // echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        // echo "<input type='text' name='modProdottoEAN' class='form-control' value='$prodEAN'>";
                                        // echo "<label for='modProdottoEAN'>EAN</label>";
                                        // echo "</div>";
                                        // echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        // echo "<input type='text' name='modProdottoPrezzo' class='form-control' value='$prodPrezzo'>";
                                        // echo "<label for='modProdottoPrezzo'>Prezzo</label>";
                                        // echo "<div class='form-text'>Separare i decimali con un . (punto), non con virgola (es: 5.99 e non <del>5,99</del>)</div>";
                                        // echo "</div>";
                                        // echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        // echo "<input type='number' name='modProdottoIva' class='form-control' value='$prodIva'>";
                                        // echo "<label for='modProdottoIva'>% IVA</label>";
                                        // echo "</div>";
                                        // echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        // echo "<input type='text' name='modProdottoMarca' class='form-control' value='$prodMarca'>";
                                        // echo "<label for='modProdottoMarca'>Marca</label>";
                                        // echo "</div>";
                                        // echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        // echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        // echo "<select name='modProdottoTipologia' class='form-select'>";
                                        // echo "<option value='0'>Scegli una tipologia</option>";
                                        // for ($ti=0; $ti <$tutteLeTipolIDTot;$ti++) {
                                        //     if ($tutteLeTipolID[$ti] == $prodTipologia) {
                                        //         echo "<option value='$tutteLeTipolID[$ti]' selected>$tutteLeTipolTit[$ti]</option>";
                                        //     } else {
                                        //         echo "<option value='$tutteLeTipolID[$ti]'>$tutteLeTipolTit[$ti]</option>";
                                        //     }
                                        // }
                                        // echo "</select>";
                                        // echo "<label for=''>Tipologia</label>";
                                        // echo "</div>";
                                        // echo "<div class='pb-3 col-12 d-flex justify-content-evenly align-items-center border-bottom'>";
                                        // echo "<button type='button' onclick='jQuery(\"#prodottoModifica_$prodId\").toggle()' class='btn btn-grigio'>Annulla</button>";
                                        // echo "<button type='submit' class='btn btn-verde'>Salva</button>";
                                        // echo "</div>";
                                        // echo "</div>";
                                        // echo "</form>";
                                        // echo "</td>";
                                        // echo "</tr>";
                                        // FINE MODIFICA PRODOTTO
                                        $katTit = "";
                                        $tipoTit = "";
                                        $listinoID = "";
                                        $listinoTit = "";
                                        $elencoListiniProdotto = "";
                                    }
                                    wp_reset_postdata();
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="prodottoNuovo" tabindex="-1" aria-labelledby="prodottoNuovoLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="prodottoNuovoLabel">Nuovo prodotto</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="/nuovo-prodotto" name="registraNuovoProdotto" onsubmit="return false;">
                    <div class="modal-body">
                        <div class="row">
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='nuovoProdottoNome'>Nome *</label>
                                <input type='text' name='nuovoProdottoNome' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-8'>
                                <label for='nuovoProdottoDescrizione'>Descrizione</label>
                                <input type='text' name='nuovoProdottoDescrizione' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12'>
                                <label for='nuovoProdottoContent'>Specifiche</label>
                                <textarea name='nuovoProdottoContent' class='form-control'></textarea>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoProdottoDisponibile'>Disponibilità:</label>
                                <select class='form-select' name='nuovoProdottoDisponibile'>
                                    <option value='si' selected>Disponibile</option>
                                    <option value='no'>Non disponibile</option>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoProdottoCodice'>Codice</label>
                                <input type='text' name='nuovoProdottoCodice' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoProdottoEAN'>EAN</label>
                                <input type='text' name='nuovoProdottoEAN' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-4 col-xxl-4'>
                                <label for='nuovoProdottoPrezzo'>Prezzo</label>
                                <div class="d-flex justify-content-start align-items-end">
                                    <input type='number' name='nuovoProdottoPrezzoEuro' class='form-control' value='' style="width:100px" placeholder="Euro">
                                    <p class="mb-0 mx-2">,</p>
                                    <input type='number' name='nuovoProdottoPrezzoCent' class='form-control' value='' max="99" style="width:100px" placeholder="cent">
                                    <p class="mb-0 ms-2">€</p>
                                    <button type="button" onclick="jQuery('#avvisoPrezzo').toggle();" class="btn btn-alink testo-rosso"><i class="ph-fill ph-info font-20"></i></button>
                                </div>
                                <p id="avvisoPrezzo" class="px-3 py-2 bg-ev-giallo rounded-2 font-14 text-black mt-3" style="display:none">ATTENZIONE: il prezzo interno del prodotto verrà sovrascritto dall'eventuale prezzo del listino a cui verrà associato il prodotto stesso</p>
                            </div>
                            <div class='mb-3 col-12 col-md-4 col-xxl-4'>
                                <label for='nuovoProdottoIva'>% IVA</label>
                                <div class="d-flex justify-content-start align-items-end">
                                    <input type='text' name='nuovoProdottoIva' class='form-control' value=''>
                                    <button type="button" onclick="jQuery('#avvisoIva').toggle();" class="btn btn-alink testo-rosso"><i class="ph-fill ph-info font-20"></i></button>
                                </div>
                                <p id="avvisoIva" class="px-3 py-2 bg-ev-giallo rounded-2 font-14 text-black mt-3" style="display:none">ATTENZIONE: questo valore potrà essere eventualmente modificato in fase di preventivazione</p>
                            </div>
                            <div class='mb-3 col-12 col-md-4 col-xxl-4'>
                                <label for='nuovoProdottoMarca'>Marca</label>
                                <input type='text' name='nuovoProdottoMarca' class='form-control' value=''>
                            </div>
                            <!-- <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                            <select name='nuovoProdottoCategoria' class='form-select'>
                                <option value='0'>Scegli una categoria</option>
                                <?php
                                // for ($ka=0; $ka <$tutteLeKatIDTot;$ka++) {
                                //     echo "<option value='$tutteLeKatID[$ka]'>$tutteLeKatTit[$ka]</option>";
                                // }
                                ?>
                            </select>
                            <label for='nuovoProdottoCategoria'>Categoria</label>
                            </div> -->
                            <div class='mb-3 col-12 col-md-6 col-xxl-6'>
                                <label for='nuovoProdottoTipologia'>Tipologia</label>
                                <div class="d-flex justify-content-start align-items-end">
                                    <select name='nuovoProdottoTipologia' class='form-select'>
                                        <option value='0'>Scegli una tipologia</option>
                                        <?php
                                        for ($ti=0; $ti <$tutteLeTipolIDTot;$ti++) {
                                            echo "<option value='$tutteLeTipolID[$ti]'>$tutteLeTipolTit[$ti]</option>";
                                        }
                                        ?>
                                    </select>
                                    <button type="button" onclick="jQuery('#avvisoTipologia').toggle();" class="btn btn-alink testo-rosso"><i class="ph-fill ph-info font-20"></i></button>
                                </div>
                                <p id="avvisoTipologia" class="px-3 py-2 bg-ev-giallo rounded-2 font-14 text-black mt-3" style="display:none">ATTENZIONE: non è necessario scegliere la Categoria perché la Tipologia è già associataa una categoria</p>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-6'>
                                <label for='nuovoProdottoListino'>Listino</label>
                                <div class="d-flex justify-content-start align-items-end">
                                    <select name='nuovoProdottoListino' class='form-select'>
                                        <option value='0'>Scegli un listino</option>
                                        <?php
                                        for ($ti=0; $ti <$tuttiListiniIDTot;$ti++) {
                                            echo "<option value='$tuttiListiniID[$ti]'>$tuttiListiniTit[$ti]</option>";
                                        }
                                        ?>
                                    </select>
                                    <button type="button" onclick="jQuery('#avvisoListino').toggle();" class="btn btn-alink testo-rosso"><i class="ph-fill ph-info font-20"></i></button>
                                </div>
                                <p id="avvisoListino" class="px-3 py-2 bg-ev-giallo rounded-2 font-14 text-black mt-3" style="display:none">ATTENZIONE: una volta scelto il listino, è possibile accedere al listino stesso per impostare il prezzo prodotto</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                        <button type="button" class="btn btn-verde" onclick="document.registraNuovoProdotto.submit()">Registra</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<div class="modal fade" id="eliminaProdotto" tabindex="-1" aria-labelledby="eliminaProdottoLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="eliminaProdottoLabel">Elimina prodotto</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="/elimina-prodotto" name="registraEliminaProdotto" onsubmit="return false;">
                    <div class="modal-body">
                        <div class="row">
                            <h4>Sei sicuro di voler eliminare il prodotto:<br><span id="eliminaProdTitID" class="text-black"></span></h4>
                                <input type='text' name='eliminaProdottoID' id="eliminaProdottoID" value='' class="d-none">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                        <button type="button" class="btn btn-rosso" onclick="document.registraEliminaProdotto.submit()">Elimina</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <?php }
} else { ?>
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