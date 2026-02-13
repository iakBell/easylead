<?php
/*Template name: elenco prodotti*/

// Includi il query optimizer
require_once get_template_directory() . '/includes/query-optimizer.php';

?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = !empty($current_user->roles) ? $current_user->roles[0] : '';

    // Inizializza il query optimizer
    if (!function_exists('crm_query_optimizer')) {
        wp_die('Errore: Query optimizer non disponibile. Contattare l\'amministratore.');
    }
    $query_optimizer = crm_query_optimizer();
    
    // CARICO TUTTE LE CATEGORIE, TIPOLOGIE E LISTINI IN MODO EFFICIENTE
    $categories_typologies = $query_optimizer->get_categories_and_typologies();
    
    // Controlli di sicurezza per i dati delle categorie
    $tutteLeKatTit = isset($categories_typologies['categorie']['titles']) ? $categories_typologies['categorie']['titles'] : array();
    $tutteLeKatID = isset($categories_typologies['categorie']['ids']) ? $categories_typologies['categorie']['ids'] : array();
    $tutteLeKatIDTot = isset($categories_typologies['categorie']['count']) ? $categories_typologies['categorie']['count'] : 0;

    // Controlli di sicurezza per i dati delle tipologie
    $tutteLeTipolTit = isset($categories_typologies['tipologie']['titles']) ? $categories_typologies['tipologie']['titles'] : array();
    $tutteLeTipolID = isset($categories_typologies['tipologie']['ids']) ? $categories_typologies['tipologie']['ids'] : array();
    $tutteLeTipolIDTot = isset($categories_typologies['tipologie']['count']) ? $categories_typologies['tipologie']['count'] : 0;

    // Controlli di sicurezza per i dati dei listini
    $listini_data = $query_optimizer->get_posts_cached('listini');
    $listini_data = is_array($listini_data) ? $listini_data : array();
    $tuttiListiniTitAssoc = $query_optimizer->get_bulk_post_titles($listini_data);
    $tuttiListiniTit = is_array($tuttiListiniTitAssoc) ? array_values($tuttiListiniTitAssoc) : array();
    $tuttiListiniID = $listini_data;
    $tuttiListiniIDTot = count($listini_data);
    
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
                    <!-- Loading indicator -->
                    <div id="loading-indicator" class="text-center py-4" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Caricamento...</span>
                        </div>
                        <p class="mt-2">Caricamento prodotti...</p>
                    </div>
                    
                    <!-- Error message -->
                    <div id="error-message" class="alert alert-danger" style="display: none;">
                        <i class="ph ph-warning-circle me-2"></i>
                        <span id="error-text">Si è verificato un errore durante il caricamento dei prodotti.</span>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table font-12 table-hover" id="prodotti-table">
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
                                // OTTIMIZZAZIONE: Carico tutti i prodotti con query ottimizzate
                                $prodotti_data = $query_optimizer->get_products_optimized();
                                $prodotti_data = is_array($prodotti_data) ? $prodotti_data : array();
                                
                                if (!empty($prodotti_data)) {
                                    // Pre-carico tutte le categorie e tipologie in array associativi per lookup veloce
                                    $categorie_lookup = isset($categories_typologies['categorie']['titles']) ? $categories_typologies['categorie']['titles'] : array();
                                    $tipologie_lookup = isset($categories_typologies['tipologie']['titles']) ? $categories_typologies['tipologie']['titles'] : array();
                                    
                                    // Pre-carico tutti i listini con i loro prodotti per lookup veloce
                                    $listini_prodotti = $query_optimizer->get_listini_prodotti_optimized($listini_data);
                                    $listini_prodotti = is_array($listini_prodotti) ? $listini_prodotti : array();
                                    
                                    // Ora genero la tabella con i dati pre-caricati
                                    foreach ($prodotti_data as $prod_id => $prod_data) {
                                        $meta = isset($prod_data['meta']) && is_array($prod_data['meta']) ? $prod_data['meta'] : array();
                                        
                                        // Lookup categoria e tipologia
                                        $katTit = (isset($meta['prodCategoria']) && isset($categorie_lookup[$meta['prodCategoria']])) ? $categorie_lookup[$meta['prodCategoria']] : '';
                                        $tipoTit = (isset($meta['prodTipologia']) && isset($tipologie_lookup[$meta['prodTipologia']])) ? $tipologie_lookup[$meta['prodTipologia']] : '';
                                        
                                        // Lookup listini
                                        $elencoListiniProdotto = '';
                                        if (isset($listini_prodotti[$prod_id])) {
                                            foreach ($listini_prodotti[$prod_id] as $listino) {
                                                $elencoListiniProdotto .= "<i class='ph ph-caret-right me-2'></i><a href='/listino/?lstn={$listino['id']}' class='prodottoListino'>" . esc_html($listino['titolo']) . "</a><br>";
                                            }
                                        }
                                        
                                        // INIZIO SCHEDA PRODOTTO
                                        echo "<tr id='prodotto_$prod_id' class='bg-light rowProdotto'>";
                                            echo "<td><span class='prodottoNome'>" . esc_html($prod_data['title']) . "</span><span class='prodottoTit d-none'>" . esc_html($prod_data['title']) . "</span></td>";
                                            echo "<td><span class='prodottoDescrizione'>" . esc_html(isset($meta['prodDescrizione']) ? $meta['prodDescrizione'] : '') . "</span></td>";
                                            echo "<td><span class='prodottoCodice'>" . esc_html(isset($meta['prodCodice']) ? $meta['prodCodice'] : '') . "</span> / <span class='prodottoEAN'>" . esc_html(isset($meta['prodEAN']) ? $meta['prodEAN'] : '') . "</span></td>";
                                            echo "<td><span class='prodottoPrezzo' style='white-space:nowrap'>" . esc_html(isset($meta['prodPrezzoInternoEuro']) ? $meta['prodPrezzoInternoEuro'] : '0') . "," . esc_html(isset($meta['prodPrezzoInternoCent']) ? $meta['prodPrezzoInternoCent'] : '00') . " €</span></td>";
                                            echo "<td><span class='prodottoIVA'>" . esc_html(isset($meta['prodIva']) ? $meta['prodIva'] : '') . "</span></td>";
                                            echo "<td><span class='prodottoMarca'>" . esc_html(isset($meta['prodMarca']) ? $meta['prodMarca'] : '') . "</span></td>";
                                            echo "<td><span class='prodottoCategoria'>" . esc_html($katTit) . "</span></td>";
                                            echo "<td><span class='prodottoTipologia'>" . esc_html($tipoTit) . "</span></td>";
                                            echo "<td><span class='prodottoDisponibile'>" . esc_html(isset($meta['prodDisponibile']) ? $meta['prodDisponibile'] : '') . "</span></td>";
                                            echo "<td><span class='prodottoListinoGroup' style='white-space: nowrap;'>$elencoListiniProdotto</span></td>";
                                            echo "<td>";
                                                echo "<div class='d-flex'>";
                                                echo "<a href='/prodotto?prd=$prod_id' class='bottoncino-arancione mx-2' data-bs-toggle='tooltip' title='Modifica prodotto'><i class='ph-fill ph-pencil'></i></a>";
                                                echo "<button onclick='comunicaProdDaEliminare(\"$prod_id\",\"" . esc_js($prod_data['title']) . "\")' class='bottoncino-rosso mx-2' data-bs-toggle='modal' data-bs-target='#eliminaProdotto' title='Elimina prodotto'><i class='ph ph-trash'></i></button>";
                                                echo "</div>";
                                            echo "</td>";
                                        echo "</tr>";// FINE SCHEDA PRODOTTO
                                    }
                                } else {
                                    // Nessun prodotto trovato
                                    echo "<tr><td colspan='11' class='text-center py-4'>";
                                    echo "<i class='ph ph-package font-48 text-muted mb-3 d-block'></i>";
                                    echo "<h5 class='text-muted'>Nessun prodotto trovato</h5>";
                                    echo "<p class='text-muted'>Inizia aggiungendo il tuo primo prodotto cliccando sul pulsante + in alto.</p>";
                                    echo "</td></tr>";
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
                <form method="POST" action="/nuovo-prodotto" name="registraNuovoProdotto" class="needs-validation" novalidate>
                    <?php wp_nonce_field('nuovo_prodotto_nonce', 'nuovo_prodotto_nonce_field'); ?>
                    <div class="modal-body">
                        <div class="row">
                            <div class='mb-3 col-12 col-md-4'>
                                <label for="nuovoProdottoNome" class="text-blu">Nome *</label>
                                <input type='text' name='nuovoProdottoNome' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-8'>
                                <label for='nuovoProdottoDescrizione'>Descrizione</label>
                                <input type='text' name='nuovoProdottoDescrizione' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12'>
                                <label for='nuovoProdottoContent'>Specifiche</label>
                                <textarea name='nuovoProdottoContent' class='form-control mb-0'></textarea>
                                <p class="font-12 text-muted mb-0"><em>Una volta salvato il prodotto, potrai <span class="text-black font-600">formattare</span> il testo di questo campo.</em></p>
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
                                <p id="avvisoTipologia" class="px-3 py-2 bg-ev-giallo rounded-2 font-14 text-black mt-3" style="display:none">ATTENZIONE: non è necessario scegliere la Categoria perché la Tipologia è già associata una categoria</p>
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
                        <button type="button" class="btn btn-verde" onclick="submitProductForm()">Registra</button>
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
                    <?php wp_nonce_field('elimina_prodotto_nonce', 'elimina_prodotto_nonce_field'); ?>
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
        <div class="container">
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
  // Previeni submit con Enter nei campi di ricerca
  jQuery(window).keydown(function(event){
    if(event.keyCode == 13) {
      event.preventDefault();
      return false;
    }
  });
});
</script>


<?php get_footer('vuoto');?>