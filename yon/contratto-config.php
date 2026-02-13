<?php
/*Template name: contratto configura*/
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

//se questa var esiste allora si è di ritorno da un salva ?>
<div class="wrap noPrint" style="margin-left:4.5rem">
    <div class="container">
        <div class="row">
            <form class="col-12 text-black" method='POST' action='<?php echo home_url(); ?>/gestisci-contratto'>
                <?php 
                if ($contrId && $contrId!="") { //di ritorno da un SALVA
                    // echo "prevId =$prevId";
                    $the_queryPrev = new WP_Query( array( 'post_type' => 'contratti','page_id' => $contrId ) );
                    if ( $the_queryPrev->have_posts() ) {
                        while ( $the_queryPrev->have_posts() ) {
                            $the_queryPrev->the_post();
                            $tit = get_the_title();
                            $contrattoNumero = get_post_meta($post->ID, 'contrattoNumero', true);
                            $contrattoAnno = get_post_meta($post->ID, 'contrattoAnno', true);
                            $contrattoCliente = get_post_meta($post->ID, 'contrattoCliente', true);
                            $contrattoEmittente = get_post_meta($post->ID, 'contrattoEmittente', true);
                            $contrattoPartenza = get_post_meta($post->ID, 'contrattoPartenza', true);
                            $contrattoFine = get_post_meta($post->ID, 'contrattoFine', true);
                            $contrattoDataInizio = get_post_meta($post->ID, 'contrattoDataInizio', true);
                            $contrattoDurata = get_post_meta($post->ID, 'contrattoDurata', true);
                            $contrattoFrequenza = get_post_meta($post->ID, 'contrattoFrequenza', true);
                            $contrattoModPagamento = get_post_meta($post->ID, 'contrattoModPagamento', true);
                            $contrattoElencoIdProdotti = get_post_meta($post->ID, 'contrattoElencoIdProdotti', true);
                            $contrattoElencoQtaProdotti = get_post_meta($post->ID, 'contrattoElencoQtaProdotti', true);
                            $contrattoElencoPrezziProdotti = get_post_meta($post->ID, 'contrattoElencoPrezziProdotti', true);
                            $contrattoStato = get_post_meta($post->ID, 'contrattoStato', true);
                            $contrattoPrevRif = get_post_meta($post->ID, 'contrattoPrevRif', true);
                            $contrattoRinnovo = get_post_meta($post->ID, 'contrattoRinnovo', true);
                            $contrattoAutore = get_post_meta($post->ID, 'contrattoAutore', true);
                        }
                    }
                } else {

                }
                if ($gestione == "nuovo") {
                    $tit = "Crea nuovo contratto";
                    $dicitura = "creato";
                } else {
                    $dicitura = "aggiornato";
                    $tit = "Aggiorna contratto";
                }
                ?>
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4  "><strong><?php echo $tit;?></strong></h1>
                <div class="w-100 border-bottom mb-4"></diV>
                <div class="row mb-3">
                    
                    <div class="col-12 d-flex justify-content-end align-items-center mb-4">
                        <p class="mb-0 me-2"><strong>Contratto N.</strong></p>
                        <div class="d-flex">
                            <?php
                            // ASSEGNO NUMERO AL CONTRATTO
                            // verifico se già lo avesse
                            if ($contrattoNumero && $contrattoNumero!= "") {
                                // già lo ha quindi mi arriva dai custom field del prev stesso
                                echo "<input style='max-width:100px' class='form-control me-2 text-end' name='contrattoNumero' value='$contrattoNumero' id='contrattoNumero' type='text' readonly>";
                                echo "/";
                                echo "<input style='max-width:100px' class='form-control ms-2' name='contrattoAnno' value='$contrattoAnno' id='contrattoAnno' type='text' readonly>";
                            } else {
                                echo "Scegliere emittente";
                            } 
                            ?>
                        </div>
                        <p class="mb-0 mx-2"><strong>del</strong></p>
                        <?php if ($contrattoDataInizio && $contrattoDataInizio !="") {
                            echo "<input style='max-width:160px' class='form-control   ' name='contrattoDataInizio' value='$contrattoDataInizio' id='contrattoDataInizio' type='date'>";
                        } else {
                            echo "<input style='max-width:160px' class='form-control   ' name='contrattoDataInizio' value='' id='contrattoDataInizio' type='date'>";
                        }
                        $nomeStati = ['Bozza','Emesso','Firmato','Iniziato','In essere','In scadenza','Disdetto','Variato','Rinnovato'];
                        $bgColStati = ['#b9deff','#a07df2','#42d0c3','#fffa66','#ff7b00','#ff0000','#cccccc','#00ff00','#01c618'];
                        $TxtColStati = ['#3c434a','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff','#ffffff'];
                        $nomeStatiArrayTot = count($nomeStatiArray);
                        echo "</div>";
                        echo "<div class='col-12 d-flex justify-content-end align-items-center mb-4 border-bottom pb-4'>";
                        echo "<p class='mx-3 mb-0'>Stato:</p>";
                        echo "<select id='contrattoStato' name='contrattoStato' class='form-select' style='width:140px;''>";
                        for ($stato = 0;$stato<$nomeStatiArrayTot;$stato++) {
                            if ($nomeStatiArray[$stato]== $prevStato) {
                                echo "<option value='$nomeStatiArray[$stato]' selected>$nomeStatiArray[$stato]</option>";
                            } else {
                                echo "<option value='$nomeStatiArray[$stato]'>$nomeStatiArray[$stato]</option>";
                            }
                        }
                        echo "</select>";
                        $listaAutori = get_users( );
                        if ($contrId && $contrId!="") {
                            echo "<p class='mx-3 mb-0'>Autore: </p><input id='contrattoAutore' name='contrattoAutore' value='$contrattoAutore' class='form-control' style='width:200px' readonly>";
                            echo "<select id='contrattoAutoreScegli' name='contrattoAutoreScegli' class='form-select' style='width:200px'>";
                            echo "<option value='0'>Nessun autore</option>";
                            foreach ($listaAutori as $autore) {
                                if($autore->display_name != $contrattoAutore) {
                                    echo "<option value='$autore->display_name'>$autore->display_name</option>";
                                } else {
                                    echo "<option value='$autore->display_name' selected>$autore->display_name</option>";
                                }
                            }
                            echo "</select>";
                        } else {
                            echo "<p class='mx-3 mb-0'>Autore: </p><input id='contrattoAutore' name='contrattoAutore' value='$my_user' class='form-control' style='width:200px' readonly>";    
                        } ?>
                        <p class='mx-3 mb-0'>Preventivo di riferimento:</p>
                        <?php 
                        // prevAutore
                        $the_queryPreventivi = new WP_Query( array( 'post_type' => 'preventivi', 'post_status' => 'publish', 'meta_key' =>'prevStato', 'meta_value' => 'Accettato'));//carico tutte le campagne
                        if ( $the_queryPreventivi->have_posts() ) {
                            echo "<select id='contrattoPrevRif' name='contrattoPrevRif' class='form-select' style='width:200px'>";
                            echo "<option value='0'>Scegli lead...</option>";
                            while ( $the_queryPreventivi->have_posts() ) {
                                $the_queryPreventivi->the_post();
                                $titoloPrev = get_the_title();
                                $prevId = get_the_ID();
                                if ($prevId== $contrattoPrevRif ) {
                                    echo "<option value='$prevId' selected>$titoloPrev</option>";
                                } else {
                                    echo "<option value='$prevId'>$titoloPrev</option>";
                                }
                            }
                            echo "</select>";
                        }
                        ?>
                    </div>
                </div>
                <div class="row mb-3 justify-content-start align-items-start">
                    <div class="col-12">
                        <div class="row">
                            <div class="col-12 col-md-6">
                                <p class="mb-0  "><strong>Emittente:</strong></p>
                               
                            </div>
                            <div class="col-12 col-md-6">
                                <p class="mb-0  "><strong>Intestazione:</strong></p>
                               
                            </div>
                            <div class="col-12 d-flex justify-content-start align-items-center">
                                <p class="mb-0 me-2  "><strong>Titolo:</strong></p>
                                
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row mb-3 justify-content-start align-items-center border-bottom pb-3">
                    <div class="col-12">
                        <p><strong>Prodotti</strong></p>
                        <?php
                        if ($prevNumero && $prevNumero!= "") {
                            // echo "<div id='elencoProdotti' class=''>";
                            echo "<div id='elencoProdotti' class='table-responsive'>";
                            echo "<table class='table'>";
                            // echo "<div class='d-flex justify-content-start align-items-ceneter bg-grigioCc mb-2 py-2 border-bottom border-3'>";
                            // echo "<div ><p class='mb-0'>NOME</p></div>";
                            // echo "<div class='w-10'><p class='mb-0'>CODICE</p></div>";
                            // echo "<div class='w-10'><p class='mb-0'>EAN</p></div>";
                            // echo "<div class='w-10'><p class='mb-0'>Listino</p></div>";
                            // echo "<div ><p class='mb-0'>Categoria/Tipologia</p></div>";
                            // echo "<div class='w-10'><p class='mb-0'>Disponibilità</p></div>";
                            // echo "<div class='w-10'><p class='mb-0'>Prezzo</p></div>";
                            // echo "<div class='w-10'><p class='mb-0'>Azioni</p></div>";
                            // echo "</div>";
                            echo "<thead>";
                            echo "<tr>";
                            echo "<th scope='col' class=' '>CODICE</th>";
                            echo "<th scope='col'>NOME</th>";
                            echo "<th scope='col'>EAN</th>";
                            echo "<th scope='col' class=' '>Listino</th>";
                            echo "<th scope='col' class=' '>Categoria/Tipologia</th>";
                            echo "<th scope='col' class=' '>Disponibilità</th>";
                            echo "<th scope='col'>Prezzo</th>";
                            echo "<th scope='col'>Quantità</th>";
                            echo "<th scope='col'>IVA</th>";
                            echo "<th scope='col' class=' '>Azioni</th>";
                            echo "</tr>";
                            echo "</thead>";
                            echo "<tbody>";
                            if ($prevElencoProdArray && $prevElencoProdArray!="") {
                                $indicePrev =0;
                                foreach ($prevElencoProdArray as $prodotto) {
                                    // echo "indice: $indicePrev";
                                    $the_queryProd = new WP_Query( array( 'post_type' => 'prodotti', 'page_id' => $prodotto ) );
                                    if ( $the_queryProd->have_posts() ) {
                                            while ( $the_queryProd->have_posts() ) {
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
                                                // echo "<div class='d-flex justify-content-start align-items-ceneter py-2 border-bottom'>";
                                                // echo "<div class='w-20'><p class='mb-0'>$prodNome</p></div>";
                                                // echo "<div class='w-10'><p class='mb-0'>$prodCodice</p></div>";
                                                // echo "<div class='w-10'><p class='mb-0'>$prodEAN</p></div>";
                                                // echo "<div class='w-10'><p class='mb-0'>$prodListino</p></div>";
                                                // echo "<div class='w-20'><p class='mb-0'>$prodCategoria/$prodTipologia</p></div>";
                                                // echo "<div class='w-10'><p class='mb-0'>$prodDisponibile</p></div>";
                                                // echo "<div class='w-10'><p class='mb-0'>$prodPrezzo</p></div>";
                                                // echo "<div class='w-10'><p class='mb-0'>Cancella</p></div>";
                                                // echo "</div>";
                                                echo "<tr class='singoloProdotto'>";
                                                echo "<th scope='row' class=' '>$prodCodice</th>";
                                                echo "<td>$prodNome</td>";
                                                echo "<td>$prodEAN</td>";
                                                echo "<td class=' '>$prodListino</td>";
                                                echo "<td class=' '>$prodCategoria/$prodTipologia</td>";
                                                echo "<td class=' '>$prodDisponibile</td>";
                                                echo "<td style='text-align:right' class='prodPrezzo'>$prodPrezzo</td>";
                                                echo "<td ><input type='number' class='prodQta' value='$prevElencoQtaProdArray[$indicePrev]' style='width:100px' onchange='aggiornaQta()'></td>";
                                                echo "<td class='prodIva'>$prodIva</td>";
                                                echo "<td class='text-center'><button type='button' class='bottoncino-rosso cancellaProd font-20' onclick='cancProd(this,\"$prodotto\")'><i class='ph-bold ph-trash'></i></button><button type='submit' class='btn btn-verde avvisoSalva d-none'>Salva</button></td>";
                                                echo "</tr>";
                                            }
                                        }
                                        $indicePrev++;
                                    }
                                } else {
                                    echo "<tr><td colspan='10' style='text-align:center;padding-top:16px;padding-bottom:16px;color:#8e8e8e'><em>Non ci sono ancora prodotti per questo preventivo</em></td></tr>";
                                } 
                                echo "<tr>";
                                echo "<th scope='row'></th>";
                                echo "<td colspan='5' style='text-align:right'>Totale senza IVA</td>";
                                echo "<td id='prezzoSenzaIva' style='text-align:right;font-weight:700'>calcolo...</td>";
                                echo "<td colspan='3'></td>";
                                echo "</tr>";
                                echo "<tr>";
                                echo "<th scope='row'></th>";
                                echo "<td colspan='5' style='text-align:right'>IVA</td>";
                                echo "<td id='prezzoConIva' style='text-align:right;font-weight:700'>calcolo...</td>";
                                echo "<td colspan='3'></td>";
                                echo "</tr>";
                                echo "<tr>";
                                echo "<th scope='row'></th>";
                                echo "<td colspan='5' style='text-align:right;;vertical-align:middle'>Sconto</td>";
                                echo "<td style='display:flex;justify-content:end;align-item:center'><input type='number' name='prevSconto' id='prevSconto' value='$prevSconto' class='form-control   ' style='width:100px'></td>";
                                echo "<td colspan='3'>";
                                echo "<select class='form-select   ' id='prevTipoSconto' name='prevTipoSconto'>";
                                if ($prevTipoSconto == "perc" ) {
                                    echo "<option value='perc' selected>%</option>";
                                    echo "<option value='euro'>€</option>";
                                } else {
                                    echo "<option value='euro' selected>€</option>";
                                    echo "<option value='perc'>%</option>";
                                }
                                echo "</select>";
                                echo "</td>";
                                echo "</tr>";
                                echo "<tr>";
                                echo "<th scope='row'></th>";
                                echo "<td colspan='5' style='text-align:right;vertical-align:middle'>Totale preventivo</td>";
                                echo "<td id='prezzoDef' style='text-align:right;font-weight:700;vertical-align:middle'>calcolo...</td>";
                                echo "<td colspan='3' style=';vertical-align:middle;text-align:right'></td>";
                                echo "</tr>";
                                echo "</tbody>";
                                echo "</table>";   
                                echo "</div>";
                                if ($prevElencoProd && $prevElencoProd!="") {
                                    echo "<div class='pb-4 ms-2 text-end' style='color:#8e8e8e'><button id='prevSalva' type='submit' class='btn btn-verde'>Salva</button></div>";
                                } else {
                                    echo "<div class='pb-4 ms-2 text-end' style='color:#8e8e8e'><em>Ora puoi aggiungere prodotti</em><br><button id='prevSalva' type='submit' class='btn btn-verde'>Salva</button></div>";
                                }
                            } else {
                                echo "<div class='pb-4 ms-2 text-end' style='color:#8e8e8e'><em>Per aggiungere prodotti, salva il preventivo</em><br><button id='prevSalvaOff' type='button' class='btn btn-grigio'>Salva</button><button id='prevSalva' type='button' class='btn btn-verde d-none'>Salva</button></div>";
                            }
                            ?>
                        <div class="bg-ev-giallo p-3 d-none">
                            <?php echo $prevElencoProd." - ".$prevElencoQtaProd."<br>";
                            // echo "elenco QTA prod: $prevElencoQtaProdArray[0], $prevElencoQtaProdArray[1]<br>";?>
                            <p><small>Debug: id prodotti</small></p>
                            <input class="form-control" name="prevElencoProd" value="<?php echo $prevElencoProd; ?>" id="prevElencoProd" type="text" ><br>
                            <input class="form-control" name="prevElencoQtaProd" value="<?php echo $prevElencoQtaProd; ?>" id="prevElencoQtaProd" type="text" ><br>
                            <!-- <p><small>Debug: prezzi prodotti. nv=non variato</small></p>
                            <input class="form-control" name="prevElencoPrezziProd" value="<?php //echo $prevElencoPrezziProd; ?>" id="prevElencoPrezziProd" type="text" >
                            <p><button id="prevSalva" type="submit" class="btn btn-verde d-none">Salva</button></p> -->
                        </div>
                    </div>
                    <div class="col-12">
                        <p><strong>Aggiungi prodotti a questo preventivo</strong></p>
                        <input id="prodAppoId" name="prodAppoId" class="d-none">
                        <input id="prevGestione" name="prevGestione" value="<?php echo $gestione;?>" class="d-none">
                        <div class="d-flex justify-content-start align-items-center">
                            <p id="prodScelto" class="d-none mb-0 me-4"></p>
                            <button id="apriElencoProd" type="button" class="btn btn-brand me-4">Scegli...</button>
                            <button id="prodAggiungi" type="submit" class="btn btn-verde d-none me-4">Aggiungi</button>
                            <button id="prodAggiungiOff" type="button" class="btn btn-grigio d-none">Aggiungi</button>
                            <button id="prodReset" type="button" class="btn btn-grigio d-none">Annulla</button>
                        </div>
                    </div>
                    <div id="elencoProdottiScegli" class="col-12 d-none mt-3">
                        <?php
                        // carico listini
                        $the_queryListini = new WP_Query( array( 'post_type' => 'listini', 'post_status' => 'publish', 'meta_key' =>'listinoVisibile', 'meta_value' => 'si' ) );//carico tutte le campagne
                        if ( $the_queryListini->have_posts() ) {
                            $listiniNomeArray = [];
                            $listiniIdArray = [];
                            while ( $the_queryListini->have_posts() ) {
                                $the_queryListini->the_post();
                                $listinoNome = get_the_title();
                                $listinoId = get_the_ID();
                                $listiniNomeArray []=$listinoNome;
                                $listiniIdArray []=$listinoId;
                                $listiniIdArrayTot =count($listiniIdArray);
                            }
                        }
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
                        $the_queryProd = new WP_Query( array( 'post_type' => 'prodotti', 'meta_key' => 'prodDisponibile', 'meta_value' => 'si' ) );
                        if ( $the_queryProd->have_posts() ) {
                            echo "<div class='row bg-white py-2 border-bottom'>";
                            echo "<div class='col-3 font-700 font-12'>Nome Prodotto</div>";
                            echo "<div class='col-3 font-700 font-12'>Listino</div>";
                            echo "<div class='col-2 font-700 font-12'>Categoria</div>";
                            echo "<div class='col-2 font-700 font-12'>Tipologia</div>";
                            echo "</div>";
                            echo "<div class='row bg-white py-3 border-bottom'>";
                            echo "<div class='col-3 font-700 font-12'><input id='cercaNomeProd' name='cercaNomeProd' class='form-control'></div>";
                            echo "<div class='col-3 font-700 font-12'><select id='cercaListinoProd' name='cercaListinoProd' class='form-select'>";
                            echo "<option value=''>Scegli...</option>";
                            for ($l=0;$l<$listiniIdArrayTot;$l++) {
                                echo "<option value='$listiniNomeArray[$l]'>$listiniNomeArray[$l]</option>";
                            }
                            echo "</select></div>";
                            echo "<div class='col-2 font-700 font-12'><select id='cercaCategoriaProd' name='cercaCategoriaProd' class='form-select'>";
                            echo "<option value=''>Scegli...</option>";
                            for ($k=0;$k<$kategorieIdArrayTot;$k++) {
                                echo "<option value='$kategorieNomeArray[$k]'>$kategorieNomeArray[$k]</option>";
                            }
                            echo "</select></div>";
                            echo "<div class='col-2 font-700 font-12'><select id='cercaTipologiaProd' name='cercaTipologiaProd' class='form-select'>";
                            echo "<option value=''>Scegli...</option>";
                            for ($t=0;$t<$tipologieIdArrayTot;$t++) {
                                echo "<option value='$tipologieNomeArray[$t]'>$tipologieNomeArray[$t]</option>";
                            }
                            echo "</select></div>";
                            echo "<div class='col-2 font-13 d-flex align-items-center'><button type='button' class='btn btn-grigio font-12' onclick='resetFiltriProd()'>Reset</button></div>";
                            echo "</div>";
                            while ( $the_queryProd->have_posts() ) {
                                $the_queryProd->the_post();
                                $prodScegliTit = get_the_title();
                                $prodScegliId = get_the_ID();
                                $prodScegliNome = get_post_meta($post->ID, 'prodNome', true);
                                $prodScegliDescrizione = get_post_meta($post->ID, 'prodDescrizione', true);
                                $prodScegliCodice = get_post_meta($post->ID, 'prodCodice', true);
                                $prodScegliEAN = get_post_meta($post->ID, 'prodEAN', true);
                                $prodScegliPrezzoAppo = get_post_meta($post->ID, 'prodPrezzo', true);
                                $prodScegliPrezzo = number_format($prodPrezzoAppo,2,",",".");
                                $prodScegliMarca = get_post_meta($post->ID, 'prodMarca', true);
                                // cerco nome listino
                                $prodScegliListino = get_post_meta($post->ID, 'prodListino', true);
                                $prodScegliListinoArray = explode(',', $prodScegliListino);
                                $prodScegliListinoArrayTot=count($prodScegliListinoArray);
                                $elencoListini ="";
                                // primo for per i listini scelti
                                for ($lstRif=0;$lstRif<$prodScegliListinoArrayTot;$lstRif++) {
                                    // secondo for per tutti i lisitni
                                    for ($lst=0;$lst<$listiniIdArrayTot;$lst++) {
                                        if ($prodScegliListinoArray[$lstRif] == $listiniIdArray[$lst]) {
                                            if ($elencoListini=="") {
                                                $elencoListini .=$listiniNomeArray[$lst];
                                            } else {
                                                $elencoListini .=", ".$listiniNomeArray[$lst];
                                            }
                                        }
                                    }
                                }
                                $prodScegliCategoria = get_post_meta($post->ID, 'prodCategoria', true);
                                $elencoCateg="";
                                for ($categ=0;$categ<$kategorieIdArrayTot;$categ++) {
                                    if ($prodScegliCategoria == $kategorieIdArray[$categ]) {
                                        $elencoCateg =$kategorieNomeArray[$categ];
                                    }
                                }
                                $prodScegliTipologia = get_post_meta($post->ID, 'prodTipologia', true);
                                $elencoTipol="";
                                for ($tipol=0;$tipol<$tipologieIdArrayTot;$tipol++) {
                                    if ($prodScegliTipologia == $tipologieIdArray[$tipol]) {
                                        $elencoTipol =$tipologieNomeArray[$tipol];
                                    }
                                }
                                $prodScegliDisponibile = get_post_meta($post->ID, 'prodDisponibile', true);
                                $prodScegliIva = get_post_meta($post->ID, 'prodIva', true);
                                echo "<div class='row py-2 border-bottom rigaProd'>";
                                echo "<div class='col-3 font-13 d-flex align-items-center nomeProdElenco'>$prodScegliNome</div>";
                                echo "<div class='col-3 font-13 d-flex align-items-center statoProdElenco'>$elencoListini</div>";
                                echo "<div class='col-2 font-13 d-flex align-items-center categProdElenco'>$elencoCateg</div>";
                                echo "<div class='col-2 font-13 d-flex align-items-center tipolProdElenco'>$elencoTipol</div>";
                                echo "<div class='col-2 font-13 d-flex align-items-center'><button type='button' class='btn btn-brand font-12 selezProd' onclick='prodPronto($prodScegliId,\"$prodScegliNome\")'>Seleziona</button></div>";
                                echo "</div>";
                            }
                        }
                        ?>
                    </div>
                </div>
            </form>
        </div>
        <div class="row  ">
            <div class="col-12 my-5">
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
echo "<div class='soloP'>";
echo "<p class=' text-end'>Prev. N. $prevNumero / $prevAnno del $prevDataIta</p>";
echo "<p class=''><strong>$emittNome</strong><br>";
echo "$emittIndirizzo<br>";
echo "$emittCap $emittCitta ($emittProv)<br>";
echo "P.IVA: $emittPiva<br>";
echo "CF: $emittCF</p>";
if ($prevKliTipo=="azienda") {
echo "<p class=' text-end'><strong>$prevAziendaNome</strong><br>";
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
echo "<p class='font-16'>OFFERTA: $prevTitolo</p>";
echo "<p class=''><strong>Prodotti</strong></p>";
echo "<div class='w-100 d-flex mb-2 border-bottom pb-2'>";
echo "<div class='w-60 ps-2'>NOME PRODOTTO</div>";
echo "<div class='w-20 text-end'>PREZZO UNIT.</div>";
echo "<div class='w-10 text-center'>IVA</div>";
echo "<div class='w-10 text-center'>QT.À</div>";
echo "</div>";
$indicePrev =0;
foreach ($prevElencoProdArray as $prodotto) {
    $the_queryProdPrint = new WP_Query( array( 'post_type' => 'prodotti', 'page_id' => $prodotto ) );
    if ( $the_queryProdPrint->have_posts() ) {
        while ( $the_queryProdPrint->have_posts() ) {
            $the_queryProdPrint->the_post();
            $prodNome = get_post_meta($post->ID, 'prodNome', true);
            $prodDescrizione = get_post_meta($post->ID, 'prodDescrizione', true);
            $prodPrezzoAppo = get_post_meta($post->ID, 'prodPrezzo', true);
            $prodPrezzo = number_format($prodPrezzoAppo,2,",",".");
            $prodIva = get_post_meta($post->ID, 'prodIva', true);
            echo "<div class='w-100 d-flex'>";
            echo "<div class='w-60 ps-2'><strong>$prodNome</strong></div>";
            echo "<div class='w-20 text-end'>$prodPrezzo €</div>";
            echo "<div class='w-10 text-center'>$prodIva %</div>";
            echo "<div class='w-10 text-center'>$prevElencoQtaProdArray[$indicePrev]</div>";
            echo "</div>";
            echo "<div class='w-60 pb-2 ps-3 pe-3'>$prodDescrizione</div>";
            echo "<div class='w-100 mb-3 border-bottom'></div>";
        }
    }
    $indicePrev++;
}
if ($prevSconto && $prevSconto !="") {
    if ($prevTipoSconto=="euro") {
        $prevTipoScontoSimb="€";
    } else {
        $prevTipoScontoSimb="%";
    }
    echo "<div class='w-100 d-flex pb-3'>";
    echo "<div class='w-80 ps-2 text-end'>SCONTO</div>";
    echo "<div class='w-20 text-end'>$prevSconto $prevTipoScontoSimb</div>";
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
echo "<div class='w-100 mb-2 border-bottom'></div>";
echo "</div>";
?>


<script>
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