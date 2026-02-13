<?php
/*Template name: listino*/
?>
<?php get_header();?>

<?php
if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

    $listinoId = $_GET['lstn'];
            
    $the_queryListino = new WP_Query( array( 'post_type' => 'listini','page_id' => $listinoId) );
    if ( $the_queryListino->have_posts() ) {
        while ( $the_queryListino->have_posts() ) {
            $the_queryListino->the_post();
            $listinoID = get_the_ID();
            $listinoTit = get_the_title();
            $listinoVisibile = get_post_meta($post->ID, 'listinoVisibile', true);
            $listinoFornitoreRif = get_post_meta($post->ID, 'listinoFornitoreRif', true);
            $listinoElencoProd = get_post_meta($post->ID, 'listinoElencoProd', true);
            $listinoElencoProdArray = explode(",",$listinoElencoProd);
            $listinoElencoProdArrayTot = count($listinoElencoProdArray);
            $listinoElencoProdEuro = get_post_meta($post->ID, 'listinoElencoProdEuro', true);
            $listinoElencoProdEuroArray = explode(",",$listinoElencoProdEuro);
            $listinoElencoProdCent = get_post_meta($post->ID, 'listinoElencoProdCent', true);
            $listinoElencoProdCentArray = explode(",",$listinoElencoProdCent);
            // echo "prods: $listinoElencoProd";
        }
        wp_reset_postdata();
    }
    //elenco indicizzato kategorie
    $katIds = array();
    $katTit = array();
    $the_queryCategorie = new WP_Query( array( 'post_type' => 'kategorie') );
    if ( $the_queryCategorie->have_posts() ) {
        while ( $the_queryCategorie->have_posts() ) {
            $the_queryCategorie->the_post();
            $catId = get_the_ID();
            $catTit = get_the_title();
            $katIds []= $catId;
            $katTit []= $catTit;
        }
    }
    $katIdsTot = count($katIds);
    
    //elenco indicizzato tipologie
    $tipoIds = array();
    $tipoTit = array();
    $the_queryTipologie = new WP_Query( array( 'post_type' => 'tipologie') );
    if ( $the_queryTipologie->have_posts() ) {
        while ( $the_queryTipologie->have_posts() ) {
            $the_queryTipologie->the_post();
            $tipoId = get_the_ID();
            $tipoTit = get_the_title();
            $tipologiaIds []= $tipoId;
            $tipologiaTit []= $tipoTit;
        }
    }
    $tipolIdsTot = count($tipologiaIds);
?>    
    
<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 py-3 mb-3 d-flex justify-content-start align-items-center">
                <a href='<?php echo home_url(); ?>/elenco-listini' class='btn-tondo-b me-2'><i class="ph ph-caret-left"></i></a>
                <h1 class="mb-0"><strong><?php echo $listinoTit;?></strong></h1>
            </div>
            <div class="col-12 mb-3">
                <form class="row" method="POST" action="<?php echo home_url(); ?>/modifica-listino?back=listino&get1=lstn&val1=<?php echo $listinoID;?>" name="modificaListino" onsubmit="return false;">
                    <?php wp_nonce_field('modifica_listino_action', 'modifica_listino_nonce'); ?>
                    <div class='mb-3 col-12 col-md-4'>
                        <label for='modListinoNome'>Nome</label>
                        <input type='text' name='modListinoNome' class='form-control' value='<?php echo $listinoTit;?>'>
                        <input type='text' name='modListinoId' class='form-control d-none' value='<?php echo $listinoID;?>'>
                    </div>
                    <div class='mb-3 col-12 col-md-4'>
                        <label for='modListinoNome'>Attivo</label>
                        <select name="modListinoVisibile" class="form-select">
                            <?php
                            if ($listinoVisibile=="si") {
                                echo "<option value='si' selected>Sì</option>";
                                echo "<option value='no'>No</option>";
                            } else {
                                echo "<option value='si'>Sì</option>";
                                echo "<option value='no' selected>No</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class='mb-5 col-12 col-md-4'>
                        <label for='modlistinoFornitoreRif'>Fornitore</label>
                        <?php
                        $the_queryFornitori = new WP_Query( array( 'post_type' => 'fornitori') );
                        if ( $the_queryFornitori->have_posts() ) {
                            echo "<select name='modlistinoFornitoreRif' class='form-select'>";
                            while ( $the_queryFornitori->have_posts() ) {
                                $the_queryFornitori->the_post();
                                $fornID = get_the_ID();
                                $fornTit = get_the_title();
                                if ($listinoFornitoreRif==$fornID) {
                                    echo "<option value='$fornID' selected>$fornTit</option>";
                                } else {
                                    echo "<option value='$fornID'>$fornTit</option>";
                                }
                            }
                            echo "</select>";
                        }
                        ?>
                    </div>
                    <div class='form-floating pb-4 d-flex justify-content-evenly align-items-center border-bottom mb-4'>
                        <button type='button' onclick='eliminaListino(<?php echo $listinoID;?>)' class='btn btn-rosso mx-2' data-bs-toggle='modal' data-bs-target='#eliminaListino'><i class='ph-fill ph-trash me-2'></i> Elimina</button>
                        <button type="button" class="btn btn-verde" onclick="document.modificaListino.submit()"><i class='ph-fill ph-check-circle me-2'></i>Salva</button>
                    </div>
                </form>
            </div>
            <div class='mb-5 col-12'>
                <h3>Prodotti già presenti in questo preventivo</h3>
                <div class="table-responsive">
                    <table class="table font-12 table-stripedNO">
                        <thead>
                            <tr id='elenco_emitt'>
                                <th scope="col">Nome</th>
                                <th scope="col">Descrizione</th>
                                <th scope="col">Codice/EAN</th>
                                <th scope="col">Marca</th>
                                <th scope="col">Categoria</th>
                                <th scope="col">Tipologia</th>
                                <th scope="col">Prezzo <span class="font-400">(Euro,cent)</span></th>
                                <th scope="col">Azioni</th>
                                <!-- <th scope="col">Azioni</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $the_queryProdottiIn = new WP_Query( array( 'post_type' => 'prodotti', 'post__in' => $listinoElencoProdArray) );
                                if ( $the_queryProdottiIn->have_posts() ) {
                                    while ( $the_queryProdottiIn->have_posts() ) {
                                        $the_queryProdottiIn->the_post();
                                        $prodottoIntID = get_the_ID();
                                        $prodottoIntTit = get_the_title();
                                        $prodDescrizioneInt = get_post_meta($post->ID, 'prodDescrizione', true);
                                        $prodCodiceInt = get_post_meta($post->ID, 'prodCodice', true);
                                        $prodEANInt = get_post_meta($post->ID, 'prodEAN', true);
                                        $prodMarcaInt = get_post_meta($post->ID, 'prodMarca', true);
                                        $prodCategoriaInt = get_post_meta($post->ID, 'prodCategoria', true);
                                        $prodTipologiaInt = get_post_meta($post->ID, 'prodTipologia', true);
                                        // individuo categoria
                                        for ($k=0;$k<$katIdsTot;$k++) {
                                            if ($katIds[$k]==$prodCategoriaInt) {
                                                $prodCategoriaNomeInt= $katTit[$k];
                                            }
                                        }
                                        for ($t=0;$t<$tipolIdsTot;$t++) {
                                            if ($tipologiaIds[$t]==$prodTipologiaInt) {
                                                $prodTipologiaNomeInt= $tipologiaTit[$t];
                                            }
                                        }
                                        $prodIndexInt=9999999999;
                                        for ($p=0;$p<$listinoElencoProdArrayTot;$p++) {
                                            if ($listinoElencoProdArray[$p]==$prodottoIntID) {
                                                $prodIndexInt=$p;
                                                break;
                                            }
                                        }
                                        unset($p);
                                        if ($prodIndexInt!=9999999999) {
                                            $chePrezzoInt="Prezzo da listino";
                                            $prezzoProdEuroInt = $listinoElencoProdEuroArray[$prodIndexInt];
                                            $prezzoProdCentInt = $listinoElencoProdCentArray[$prodIndexInt];
                                        } else {
                                            $chePrezzoInt="Prezzo del prodotto";
                                            $prezzoProdEuroInt = get_post_meta($post->ID, 'prodPrezzoInternoEuro', true);
                                            $prezzoProdCentInt = get_post_meta($post->ID, 'prodPrezzoInternoCent', true);
                                        }
                                        echo "<tr>";
                                        echo "<td>$prodottoIntTit</td>";
                                        echo "<td>$prodDescrizioneInt</td>";
                                        echo "<td>$prodCodiceInt/$prodEANInt</td>";
                                        echo "<td>$prodMarcaInt</td>";
                                        echo "<td>$prodCategoriaNomeInt</td>";
                                        echo "<td>$prodTipologiaNomeInt</td>";
                                        echo "<td>";
                                        echo "<em>$chePrezzoInt</em>";
                                        // echo "<br>$prezzoProdEuroInt,$prezzoProdCentInt €";
                                        echo "<form class='d-flex justify-content-start align-items-center' method='POST' action='".home_url()."/prezzo-prodotto-listino'>";
                                        echo "<input type='number' name='prodPrezzoEuro' class='prodPrezzoEuro me-1 form-control font-12 text-end' style='width:100px' value='$prezzoProdEuroInt'>,";
                                        echo "<input type='number' max='99' name='prodPrezzoCent' class='prodPrezzoCent mx-1 form-control font-12 text-end' style='width:72px' value='$prezzoProdCentInt'>€";
                                        echo "<input name='prodId' value='$prodottoIntID' class='d-none'>";
                                        echo "<input name='listId' value='$listinoID' class='d-none'>";
                                        echo "<button type='submit' title='Salva prezzo' class='testo-verde font-24 btn-alink-w'><i class='ph-fill ph-check-circle'></i></button>";
                                        echo "</form>";
                                        echo "</td>";
                                        echo "<td>";
                                        echo "<div class='d-flex justify-content-center align-items-center py-3'>";
                                        echo "<a title='Escludi prodotto da questo listino' href='".home_url()."/togli-prodotto-listino?prod=$prodottoIntID&list=$listinoID' class='testo-rosso font-24 btn-alink-w'><i class='ph-fill ph-trash'></i></a>";
                                        echo "</div>";
                                        echo "</td>";
                                        echo "</tr>";
                                    }
                                    unset($prodIndexInt);
                                }
                                ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mb-3 col-12">
                <h3 class="mb-3">Gestisci i prodotti per questo listino</h3>
                <div class="mb-4 d-flex justify-content-between align-items-center">
                    <input type="text" id="cercaProd" class="form-control font-12" placeholder="nome prodotto..." onkeyup="cercaCerca(this,'.prodotto','.prodottoTit')">
                    <button type="button" class="testo-rosso font-24 btn-alink-w" onclick="jQuery('#cercaProd').val();cercaCercaReset('.prodotto')"><i class="ph-fill ph-eraser"></i></button>
                    <select class="form-select ms-4 font-12" id="cercaCat" onchange="cercaCerca(this,'.prodotto','.kategoria')">
                        <option value="">Scegli categoria</option>
                        <?php
                        for ($kk=0;$kk<$katIdsTot;$kk++) {
                            echo "<option value='$katTit[$kk]'>$katTit[$kk]</option>";
                        }
                        ?>
                    </select>
                    <select class="form-select ms-4 font-12" id="cercaTipo" onchange="cercaCerca(this,'.prodotto','.tipologia')">
                        <option value="">Scegli tipologia</option>
                        <?php
                        for ($tt=0;$tt<$tipolIdsTot;$tt++) {
                            echo "<option value='$tipologiaTit[$tt]'>$tipologiaTit[$tt]</option>";
                        }
                        ?>
                    </select>
                    <select class="form-select ms-4 font-12" id="cercaPresenti">
                        <option value="">Scegli stato</option>
                        <option value="presenti">Presenti in lisitno</option>
                        <option value="nonPresenti">Non presenti in lisitno</option>
                    </select>

                </div>
                <div class="table-responsive">
                    <table class="table font-12 table-stripedNO">
                        <thead>
                            <tr id='elenco_emitt'>
                                <th scope="col">Nome</th>
                                <th scope="col">Descrizione</th>
                                <th scope="col">Codice/EAN</th>
                                <th scope="col">Marca</th>
                                <th scope="col">Categoria</th>
                                <th scope="col">Tipologia</th>
                                <th scope="col">Lisitni</th>
                                <th scope="col">Prezzo</th>
                                <th scope="col">Stato</th>
                                <!-- <th scope="col">Azioni</th> -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $the_queryProdotti = new WP_Query( array( 'post_type' => 'prodotti', 'post__not_in' => $listinoElencoProdArray) );
                            if ( $the_queryProdotti->have_posts() ) {
                                while ( $the_queryProdotti->have_posts() ) {
                                    $the_queryProdotti->the_post();
                                    $prodottoID = get_the_ID();
                                    $prodottoTit = get_the_title();
                                    // test listino
                                    ///// il seguente non serve più perché i prods in listino vengono gestiti sopra
                                    // $prodInListino = 0;
                                    ///// fine
                                    $prodEvidenziato = "";
                                    $prodListino = get_post_meta($post->ID, 'prodListino', true);
                                    $prodListinoArray = explode(",",$prodListino);
                                    $prodListinoArrayTot = count($prodListinoArray);
                                    $prodListiniNomi = array();
                                    $prodListiniId = array();
                                    $the_queryListiniProdotto = new WP_Query( array( 'post_type' => 'listini', 'post__in' => $prodListinoArray) );
                                    if ( $the_queryListiniProdotto->have_posts() ) {
                                        while ( $the_queryListiniProdotto->have_posts() ) {
                                            $the_queryListiniProdotto->the_post();
                                            $listinoIntID = get_the_ID();
                                            $listinoIntTit = get_the_title();
                                            $prodListiniNomi []=$listinoIntTit;
                                            $prodListiniId []=$listinoIntId;
                                        }
                                    }
                                    $prodQuantiListini = count($prodListiniId);
                                    //// il for sotto era per identificare se nel listino corrente, ora nn serve più
                                    // for ($l=0;$l <$prodListinoArrayTot;$l++) {
                                    //     if ($prodListinoArray[$l]==$listinoID) {
                                    //         $prodInListino = 1;
                                    //         $prodEvidenziato = "bg-ev-giallo";
                                    //         // echo "$prodottoTit: presente";
                                    //     } else {
                                    //         // $prodInListino = 0;
                                    //     }
                                    // }
                                    //// fine for non più utile
                                    $prodNome = get_post_meta($post->ID, 'prodNome', true);
                                    $prodDescrizione = get_post_meta($post->ID, 'prodDescrizione', true);
                                    $prodCodice = get_post_meta($post->ID, 'prodCodice', true);
                                    $prodEAN = get_post_meta($post->ID, 'prodEAN', true);
                                    $prodMarca = get_post_meta($post->ID, 'prodMarca', true);
                                    $prodCategoria = get_post_meta($post->ID, 'prodCategoria', true);
                                    $prodTipologia = get_post_meta($post->ID, 'prodTipologia', true);
                                    // individuo categoria
                                    for ($k=0;$k<$katIdsTot;$k++) {
                                        if ($katIds[$k]==$prodCategoria) {
                                            $prodCategoriaaNome= $katTit[$k];
                                        }
                                    }
                                    for ($t=0;$t<$tipolIdsTot;$t++) {
                                        if ($tipologiaIds[$t]==$prodTipologia) {
                                            $prodTipologiaNome= $tipologiaTit[$t];
                                        }
                                    }
                                    //inizio controllo prezzo
                                    //verifico se il listino passa un prezzo euro e cent
                                    // cerco index
                                    $prodIndex=9999999999;
                                    for ($p=0;$p<$listinoElencoProdArrayTot;$p++) {
                                        if ($listinoElencoProdArray[$p]==$prodottoID) {
                                            $prodIndex=$p;
                                            break;
                                        }
                                    }
                                    unset($p);
                                    if ($prodIndex!=9999999999) {
                                        $chePrezzo="Prezzo da listino";
                                        $prezzoProdEuro = $listinoElencoProdEuroArray[$prodIndex];
                                        $prezzoProdCent = $listinoElencoProdCentArray[$prodIndex];
                                    } else {
                                        $chePrezzo="Prezzo del prodotto";
                                        $prezzoProdEuro = get_post_meta($post->ID, 'prodPrezzoInternoEuro', true);
                                        $prezzoProdCent = get_post_meta($post->ID, 'prodPrezzoInternoCent', true);
                                    }
                                    //fine controllo prezzo
                                    echo "<tr class='prodotto $prodEvidenziato'>";
                                    echo "<td class='$prodEvidenziato'># <span class='prodottoID'>$prodottoID</span> - <span class='prodottoTit'>$prodottoTit</span></td>";
                                    echo "<td class='$prodEvidenziato'><span class='prodDescrizione'>$prodDescrizione</span></td>";
                                    echo "<td class='$prodEvidenziato'><span class='prodCodice'>$prodCodice</span> - <span class='prodEAN'>$prodEAN</span></td>";
                                    echo "<td class='$prodEvidenziato'><span class='prodMarca'>$prodMarca</span></td>";
                                    echo "<td class='kategoria $prodEvidenziato'><span class='prodCategoria'>$prodCategoriaaNome</span></td>";
                                    echo "<td class='tipologia $prodEvidenziato'><span class='prodTipologia'>$prodTipologiaNome</span></td>";
                                    echo "<td>";
                                    for ($l=0;$l <$prodQuantiListini;$l++) {
                                        echo "<a href='".home_url()."/listino?lstn=$prodListiniId[$l]'>$prodListiniNomi[$l]</a><br>";
                                    }
                                    unset($l);
                                    echo "</td>";
                                    echo "<td class='$prodEvidenziato'>";
                                    // echo "<p class='mb-0'><em>$chePrezzo</em></p>";
                                    if ($prodListino && $prodListino!="") {
                                        echo "<p class='mb-0'>Vedi listino/i</p>";
                                    } else {
                                        echo "<p class='mb-0'>$prezzoProdEuro,$prezzoProdCent €</p>";
                                    }
                                    // echo "<form class='d-flex justify-content-start align-items-center' method='POST' action='/prezzo-prodotto-listino'>";
                                    // echo "<input type='number' name='prodPrezzoEuro' class='prodPrezzoEuro me-1 form-control font-12 text-end' style='width:100px' value='$prezzoProdEuro'>,";
                                    // echo "<input type='number' max='99' name='prodPrezzoCent' class='prodPrezzoCent mx-1 form-control font-12 text-end' style='width:72px' value='$prezzoProdCent'>€";
                                    // echo "<input name='prodId' value='$prodottoID' class='d-none'>";
                                    // echo "<input name='listId' value='$listinoID' class='d-none'>";
                                    // if ($prodInListino == 1) {
                                    //     echo "<button type='submit' title='Salva prezzo' class='testo-verde font-24 btn-alink-w'><i class='ph-fill ph-check-circle'></i></button>";
                                    // } else {
                                        // echo "<button type='button' title='Per salvare il prezzo aggiungi il prodotto al listino' class='testo-grigio font-24 btn-alink-w'><i class='ph-fill ph-check-circle'></i></button>";
                                    // }
                                    // echo "</form>";
                                    echo "</td>";
                                    // if ($prodInListino == 1) {
                                    //     echo "<td class='$prodEvidenziato'><div class='mb-0 d-flex justify-content-center align-items-center'>In listino <a title='Escludi prodotto da questo listino' href='/togli-prodotto-listino?prod=$prodottoID&list=$listinoID' class='ms-2 testo-rosso font-24 btn-alink-w'><i class='ph-fill ph-minus-circle'></i></a></div></td>";
                                    // } else {
                                        // echo "<td><div class='mb-0 d-flex justify-content-center align-items-center'>Non in listino <a title='Includi prodotto in questo listino' href='/aggiungi-prodotto-listino?prod=$prodottoID&list=$listinoID' class='ms-2 testo-verde font-24 btn-alink-w'><i class='ph-fill ph-plus-circle'></i></a></div></td>";
                                        $add_nonce = wp_create_nonce('add_product_to_listino_' . $prodottoID . '_' . $listinoID);
                                        echo "<td><div class='mb-0 d-flex justify-content-center align-items-center'><a title='Includi prodotto in questo listino' href='".home_url()."/aggiungi-prodotto-listino?prod=$prodottoID&list=$listinoID&_wpnonce=$add_nonce' class='ms-2 testo-verde font-24 btn-alink-w'><i class='ph-fill ph-plus-circle'></i></a></div></td>";
                                    // }
                                    echo "</tr>";
                                    //reset variabili temporanee
                                    // $prodInListino = 0;
                                    $prezzoProdEuro=0;
                                    
                                    unset($prezzoProdCent);
                                    unset($prodIndex);
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="eliminaListino" tabindex="-1" aria-labelledby="eliminaListinoLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="eliminaListinoLabel">Elimina listino</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/elimina-listino" name="eliminaListinoForm" onsubmit="return false;">
                <div class="modal-body">
                    <div class="row">
                        <h4>Sei sicuro di voler eliminare questo listino:<br><span id="TitListinoDaEliminare" class="text-black"></span></h4>
                            <input type='text' name='eliminaListinoID' id="eliminaListinoID" value='<?php echo $listinoID;?>' class="d-none">
                            <input type='text' name='eliminaListinoTit' id="eliminaListinoTit" value='<?php echo $listinoTit;?>' class="d-none">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="button" class="btn btn-rosso" onclick="document.eliminaListinoForm.submit()">Elimina</button>
                </div>
            </form>
        </div>
    </div>
</div>



<?php 
} else { ?>
    <div class="wrap">
        <div class="contaier">
            <div class="row">
                <div class="col-12 text-center">
                    <h3 class="text-center">Pagina riservata</h3>
                    <p class="text-center py-5"><a href="<?php echo home_url(); ?>/wp-login.php" class="btn-brand text-uppercase">ACCEDI</a></p>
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