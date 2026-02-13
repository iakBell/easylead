<?php
/*Template name: prodotto*/
?>
<?php get_header();?>

<!-- Include stylesheet -->
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

    $prodottoId = sanitize_text_field($_GET['prd']);
    // INIZIO CARICAMENTO TIPOLOGIE
    $elencoTipId = [];
    $elencoTipTit = [];
    $the_queryTip = new WP_Query( array( 'post_type' => 'tipologie', 'post_status' => 'publish') );
    if ( $the_queryTip->have_posts() ) {
        while ( $the_queryTip->have_posts() ) {
            $the_queryTip->the_post();
            $tipologiaId = get_the_ID();
            $tipologiaTit = get_the_title();
            $elencoTipId []=$tipologiaId;
            $elencoTipTit []=$tipologiaTit;
        }
    }
    $elencoTipIdTot = count($elencoTipId);
    // FINE CARICAMENTO TIPOLOGIE

    // INIZIO CARICAMENTO LISTINI
    $elencoListiniId = [];
    $elencoListiniTit = [];
    $listiniCollegatiId = [];
    $listiniCollegatiTit = [];
    $the_queryListini = new WP_Query( array( 'post_type' => 'listini', 'post_status' => 'publish') );
    if ( $the_queryListini->have_posts() ) {
        while ( $the_queryListini->have_posts() ) {
            $the_queryListini->the_post();
            $listinoId = get_the_ID();
            $listinoTit = get_the_Title();
            $listinoElencoProd = get_post_meta($post->ID, 'listinoElencoProd', true);
            $listinoElencoProdArray = explode(",",$listinoElencoProd);
            $ce = 0;
            foreach($listinoElencoProdArray as $prod) {
                if ($prod==$prodottoId) {
                    $ce=1;
                }
            }
            if ($ce ==1) {
                $listiniCollegatiId []=$listinoId;
                $listiniCollegatiTit []=$listinoTit;
                // echo "collegato: $lisitnoTit<br>";
            } else {
                $elencoListiniId [] = $listinoId;
                $elencoListiniTit [] = $listinoTit;
                // echo "non collegato: $lisitnoTit<br>";
            }
        }
    }
    unset($ce);
    $elencoListiniIdTot = count($elencoListiniId);
    $listiniCollegatiIdTot = count($listiniCollegatiId);
    // echo var_dump($listiniCollegatiId) . "<br>";
    // echo var_dump($listiniCollegatiTit) . "<br>";
    // VERIFICA SE IL PROD È COLLEGATO A QUALCHE LISTINO

    // FINE CARICAMENTO LISTINI

        $the_queryProdotto = new WP_Query( array( 'post_type' => 'prodotti', 'post_status' => 'publish','page_id' => $prodottoId) );
        if ( $the_queryProdotto->have_posts() ) {
            while ( $the_queryProdotto->have_posts() ) {
                $the_queryProdotto->the_post();
                $prodContent = get_the_content();
                $prodNome = get_the_title();
                $prodDescrizione = get_post_meta($post->ID, 'prodDescrizione', true);
                $prodCodice = get_post_meta($post->ID, 'prodCodice', true);
                $prodEAN = get_post_meta($post->ID, 'prodEAN', true);
                // $prodPrezzo = get_post_meta($post->ID, 'prodPrezzo', true);
                $prodPrezzoInternoEuro = get_post_meta($post->ID, 'prodPrezzoInternoEuro', true);
                $prodPrezzoInternoCent = get_post_meta($post->ID, 'prodPrezzoInternoCent', true);
                $prodMarca = get_post_meta($post->ID, 'prodMarca', true);
                $prodListino = get_post_meta($post->ID, 'prodListino', true);
                $prodListinoArray = explode(",",$prodListino);
                $prodListinoArrayTot = count($prodListinoArray);
                $prodCategoria = get_post_meta($post->ID, 'prodCategoria', true);
                $prodTipologia = get_post_meta($post->ID, 'prodTipologia', true);
                $prodDisponibile = get_post_meta($post->ID, 'prodDisponibile', true);
                $prodIva = get_post_meta($post->ID, 'prodIva', true);
                // CARICO IMMAGINE
                if ( has_post_thumbnail() ) {
                    $imgEvid = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
                }
                // RECUPERO EVENTUALI ALLEGATI
                $args = array(
                        'post_type' => 'attachment',
                        'numberposts' => -1,
                        'post_status' => null,
                        'post_parent' => $prodottoId,
                        'orderby' => 'title',
                        'order' => 'ASC'
                );
                $attachments = get_posts( $args );
                
            }
            wp_reset_postdata();
        }
        ?>
    
    
<div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3 mb-3">
                <a href='/elenco-prodotti' class='btn-tondo-b me-3'><i class="ph ph-caret-left"></i></a>
                <h1 class="mb-0"><strong><?php echo $prodNome;?></strong></h1>
            </div>
            <div class='col-12 col-md-3 mb-4'>
                <h3 class="py-3 text-black">Immagine del prodotto</h3>
                <?php 
                if ( ! empty( $imgEvid[0] ) ) {
                    echo "<img src='$imgEvid[0]' class='w-100 mb-3'>";
                    echo "<p class='mb-3'><strong>Modifica immagine:</strong></p>";
                } else {
                    echo "<p>Nessuna immagine disponibile per questa risorsa</p>";
                    echo "<p class='mb-3'><strong>Carica immagine:</strong></p>";
                }
                ?>
                <p class="font-12"><em>Trascina o premi sfoglia</em></p>
                <div class='d-flex justify-content-start align-items-start mb-4'>
                    <form action='/carica-foto?rdc=prodotto&pTp=prd&pID=<?php echo $prodottoId;?>&ele=prodotti' method='post' enctype='multipart/form-data' class='d-flex justify-content-start align-items-start'>
                        <?php wp_nonce_field('carica_foto', '_wpnonce_carica_foto'); ?>
                        <input type='file' name='profile_picture'  class="form-control me-4 p-4 rounded-3" style="border:4px dashed #dee2e6;" />
                        <button type='submit' name='submit' class='bottoncino-verde'><i class="ph-bold ph-upload-simple"></i></button>
                    </form>
                </div>
                
            </div>
            <div class="col-12 col-md-9">
                <form method='POST' action='/modifica-prodotto' id='modRisorsa' class='giallo px-3' enctype='multipart/form-data'>
                    <?php wp_nonce_field('modifica_prodotto', '_wpnonce_modifica_prodotto'); ?>
                    <div class='row'>
                        <div class='col-12'>
                            <input type='text' name='prodottoId' value='<?php echo $prodottoId;?>' readonly class='form-control d-none'>
                        </div>
                        <div class='mb-3 col-12'>
                            <label for='modProdottoNome'>Nome</label>
                            <input type='text' name='modProdottoNome' class='form-control' value='<?php echo $prodNome;?>'>
                        </div>
                        <div class='mb-3 col-12'>
                            <label for='modProdottoDescrizione'>Descrizione</label>
                            <input type='text' name='modProdottoDescrizione' class='form-control' value='<?php echo $prodDescrizione;?>'>
                        </div>
                        <div class='mb-3 col-12 position-relative'>
                            <p class='d-flex justify-content-start align-items-center'>Specifiche <button type="button" class="bottoncino-arancione ms-3" data-bs-toggle='modal' data-bs-target='#descrProd'><i class="ph-fill ph-pencil"></i></button></p>
                            
                            <div class="font-12 p-3 bg-white rounded-2"><?php echo $prodContent;?></div>
                        </div>
                        <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                            <label for='modProdottoDisponibile'>Disponibile</label>
                            <select class='form-select' name='modProdottoDisponibile'>
                            <?php if ($prodDisponibile=="si") { ?>
                                <option value='si' selected>Disponibile</option>
                                <option value='no'>Non disponibile</option>
                            <?php } else { ?>
                                <option value='si'>Disponibile</option>
                                <option value='no' selected>Non disponibile</option>
                            <?php } ?>
                            </select>
                        </div>
                        <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                            <label for='modProdottoCodice'>Codice</label>
                            <input type='text' name='modProdottoCodice' class='form-control' value='<?php echo $prodCodice;?>'>
                        </div>
                        <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                            <label for='modProdottoEAN'>Codice EAN</label>
                            <input type='text' name='modProdottoEAN' class='form-control' value='<?php echo $prodEAN;?>'>
                        </div>
                        <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                            <label for='modProdottoMarca'>Marca</label>
                            <input type='text' name='modProdottoMarca' class='form-control' value='<?php echo $prodMarca;?>'>
                        </div>
                        
                        <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                            <label for='modProdottoTipologia'>Tipologia</label>
                            <select name='modProdottoTipologia' class='form-select'>
                                <?php
                                for ($t=0;$t<$elencoTipIdTot;$t++) {
                                    if ($elencoTipId[$t]==$prodTipologia) {
                                        echo "<option value='$elencoTipId[$t]' selected>$elencoTipTit[$t]</option>";
                                    } else {
                                        echo "<option value='$elencoTipId[$t]'>$elencoTipTit[$t]</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class='mb-3 col-12 col-md-6'>
                            <label for='modProdottoPrezzo'>Prezzo</label>
                            <div class="d-flex justify-content-start align-items-end">
                                <input type='number' name='modProdottoPrezzoEuro' class='form-control' value='<?php echo $prodPrezzoInternoEuro;?>'>
                                <p class="mb-0 mx-2">,</p>
                                <input type='number' name='modProdottoPrezzoCent' class='form-control' value='<?php echo $prodPrezzoInternoCent;?>'>
                                <p class="mb-0 ms-2">€</p>
                                <button type="button" onclick="jQuery('#avvisoPrezzo').toggle();" class="btn btn-alink testo-rosso"><i class="ph-fill ph-info font-20"></i></button>
                            </div>
                            <p id="avvisoPrezzo" class="px-3 py-2 bg-ev-giallo rounded-2 font-14 text-black mt-3" style="display:none">ATTENZIONE: il prezzo interno del prodotto verrà sovrascritto dal prezzo del lisitno associato al prodotto stesso</p>
                        </div>
                        <div class='mb-3 col-12 col-md-6'>
                            <label for='modProdottoIva'>IVA</label>
                            <input type='text' name='modProdottoIva' class='form-control' value='<?php echo $prodIva;?>'>
                        </div>
                        <div class='pb-3 d-flex justify-content-evenly align-items-center border-bottom mb-3 pb-5 mt-3'>
                            <button type='button' onclick='comunicaProdottoDaEliminare($prodottoId,"$prodNome")' class='bottoncino-rosso mx-2' data-bs-toggle='modal' data-bs-target='#eliminaProdotto'><i class='ph ph-trash'></i></button>
                            <!-- <a href='/elenco-prodotti' class='btn btn-brand'>Elenco prodotti</a> -->
                            <button type='submit' class='bottoncino-verde'><i class='ph ph-check'></i></button>
                        </div>
                        <div class='mb-5 col-12'>
                            <h4 class='mb-3'>Gestisci listini per questo prodotto</h4>
                            <div class="d-flex bg-white p-3 rounded-4">
                                <?php
                                for ($lc=0;$lc<$listiniCollegatiIdTot;$lc++) {
                                    echo "<div class='d-flex justify-content-start align-items-center mb-3 me-3 bg-white rounded-pill pe-3 shadow' style='width:fit-content;'>";
                                    echo "<button type='button' onclick='jQuery(\"#prodottoID\").val($prodottoId);jQuery(\"#listinoID\").val($listiniCollegatiId[$lc]);jQuery(\"#dissociaListinoProdotto\").text(\"$listiniCollegatiTit[$lc]\");' class='bottoncino-rosso' data-bs-toggle='modal' data-bs-target='#dissociaList'><i class='ph ph-x'></i></button>";
                                    echo "<p class='listinoCollegato mb-0 ms-2'>$listiniCollegatiTit[$lc]</p>";
                                    echo "</div>";
                                }
                                unset ($lc);
                                ?>
                                <button type="button" data-bs-toggle='modal' data-bs-target='#associaListino' class="bottoncino-verde mb-3"><i class="ph ph-plus"></i></button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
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
                <?php wp_nonce_field('elimina_prodotto', '_wpnonce_elimina_prodotto'); ?>
                <div class="modal-body">
                    <div class="row">
                        <h4>Sei sicuro di voler eliminare il prodotto:<br><span id="eliminaProdottoTitID" class="text-black"></span>?</h4>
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

<div class="modal fade" id="dissociaList" tabindex="-1" aria-labelledby="dissociaListLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="dissociaListLabel">Dissocia listino</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="/dissocia-listino-prodotto" name="dissociaListinoProdotto" onsubmit="return false;">
                <?php wp_nonce_field('dissocia_listino_prodotto', '_wpnonce_dissocia_listino_prodotto'); ?>
                <div class="modal-body">
                    <div class="row">
                        <h4>Sei sicuro di voler dissociare il listino: <span id="dissociaListinoProdotto" class="text-black"></span> da questo prodotto?</h4>
                            <input type='text' name='prodottoID' id="prodottoID" value='' class="d-none">
                            <input type='text' name='listinoID' id="listinoID" value='' class="d-none">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="button" class="btn btn-rosso" onclick="document.dissociaListinoProdotto.submit()">Dissocia</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="associaListino" tabindex="-1" aria-labelledby="associaListinoLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="associaListinoLabel">Associa listino a questo prodotto</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="/associa-listino-prodotto" name="associaListinoProdotto" onsubmit="return false;">
                <?php wp_nonce_field('associa_listino_prodotto', '_wpnonce_associa_listino_prodotto'); ?>
                <div class="modal-body">
                    <div class="row">
                        <input type='text' name='prodottoId' value='<?php echo $prodottoId;?>' class="d-none">
                        <input type='text' name='nuovoListAss' id='nuovoListAss' value='' class="d-none">
                        <?php
                        for ($lc=0;$lc<$elencoListiniIdTot;$lc++) {
                            echo "<div class='listinoDaColl d-flex justify-content-start align-items-center mb-3 me-3 bg-white rounded-pill pe-3 shadow' style='width:fit-content;'>";
                            echo "<button type='button' onclick='questoList(this,$elencoListiniId[$lc]);' class='bottoncino-verde'><i class='ph ph-plus'></i></button>";
                            echo "<p class='mb-0 ms-2'>$elencoListiniTit[$lc]</p>";
                            echo "</div>";
                        }
                        unset ($lc);
                        ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="button" class="btn btn-verde" onclick="document.associaListinoProdotto.submit()">Associa</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="descrProd" tabindex="-1" aria-labelledby="descrProdLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="descrProdLabel">Descrizione per questo prodotto</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- <form id="update-product-form" method="POST"  action="<?php //echo get_template_directory_uri(); ?>/aggiorna-descrizione-prodotto.php" class="position-relative"> -->
                    <form id="update-product-form" class="position-relative">
                        <!-- Nonce per CSRF protection -->
                        <?php wp_nonce_field('update_product_description', '_wpnonce'); ?>
                        
                        <!-- Campo nascosto per l'ID prodotto -->
                        <input type="hidden" name="prodottoP" value="<?php echo $prodottoId; ?>">
                        <!-- Create the editor container -->
                        <div id="editor" class="h-auto bg-white text-black" style="min-height:200px;border-radius: 0 0 8px 8px">
                        </div>
                        <!-- Pulsante di invio -->
                        <button id="btnPrendiHTML" type="submit" class="btn btn-brand font-400 position-absolute bottom-0 end-0 me-3 mb-2 d-none">Aggiorna</button>
                        <!-- <button onclick="prendiHTML(this,<?php //echo $prodottoId;?>)" type="button" id="btnPrendiHTML" class="btn btn-brand font-400 position-absolute bottom-0 end-0 me-3 mb-2 d-none">Aggiorna</button> -->
                        <textarea id='modprodContent' name='modprodContent' class='form-control d-none'><?php echo $prodContent;?></textarea>
                        <div id="message-area" style="margin-top: 20px;"></div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
            </div>
        </div>
    </div>
</div>

<!-- Include the Quill library -->
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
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
    
    // Make quill globally accessible
    window.quill = quill;
});
</script>



<?php } else { ?>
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
document.addEventListener('DOMContentLoaded', function() {
    // Wait for quill to be initialized
    setTimeout(function() {
        if (window.quill) {
            window.quill.on('text-change', () => {
                jQuery("#btnPrendiHTML").removeClass("d-none");
            });
            
            // Set initial content
            var htmlIniziale = jQuery("#modprodContent").val();
            if (htmlIniziale) {
                jQuery(".ql-editor").html(htmlIniziale);
            }
            jQuery("#btnPrendiHTML").addClass("d-none");
        }
    }, 100);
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('update-product-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (window.quill) {
                const length = window.quill.getLength();
                const html = window.quill.getSemanticHTML(0, length);
                $("#modprodContent").val(html);
                
                const formData = new FormData(this);
                formData.append('action', 'update_product_description');
                
                fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    const messageArea = document.getElementById('message-area');
                    if (data.success) {
                        messageArea.innerHTML = '<div class="alert alert-success">' + data.data.message + '</div>';
                    } else {
                        messageArea.innerHTML = '<div class="alert alert-danger">Errore: ' + data.data + '</div>';
                    }
                })
                .catch(error => {
                    document.getElementById('message-area').innerHTML = '<div class="alert alert-danger">Errore di connessione</div>';
                });
            }
        });
    }
});
</script>

<?php get_footer('vuoto');?>