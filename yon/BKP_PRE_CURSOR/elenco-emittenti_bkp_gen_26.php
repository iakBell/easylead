<?php
/*Template name: emittenti*/
?>
<?php get_header();?>


<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0]; ?>

<!-- <div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem"> -->
<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
                <h1 class="mb-0"><strong>Aziende</strong></h1>
                <?php if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { ?>
                    <button class='ms-auto bottoncino-verde' title="aggiungi nuova società" data-bs-toggle='modal' data-bs-target='#emittNuovo'><i class='ph ph-plus'></i></button>
                <?php } ?>
            </div>
            <div id="filtraContatti" class="col-12 d-flex justify-content-start align-items-center mb-3">
                <i class="ph-bold ph-magnifying-glass font-20 me-3"></i>
                <input onkeyup="cercaCerca(this,'.rowEmitt','.emittNome')" name="cercaContattoNome" class="form-control" placeholder="nome azienda..." type="text" style="width:320px">
            </div>
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table font-14">
                        <thead>
                            <tr id='elenco_emitt'>
                                <td>RAG. SOCIALE</td>
                                <td>PREVENTIVI</td>
                                <td>VENDITE</td>
                                <td>AZIONI</td>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        // LOOP PRINCIPALE EMITTENTI
                        if ($ruolo == "amministrazione" || $ruolo == "administrator") {
                        $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish') );
                        } else {
                            $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish', 'meta_key' => 'emittElencoUtenti', 'meta_value' => $my_user_id, 'meta_compare' => 'LIKE') );
                        }
                            if ( $the_queryEmitt->have_posts() ) {
                                while ( $the_queryEmitt->have_posts() ) {
                                    $the_queryEmitt->the_post();
                                    $emittId = get_the_ID();
                                    $emittNome = get_post_meta($post->ID, 'emittNome', true);
                                    $emittIndirizzo = get_post_meta($post->ID, 'emittIndirizzo', true);
                                    $emittCap = get_post_meta($post->ID, 'emittCap', true);
                                    $emittCitta = get_post_meta($post->ID, 'emittCitta', true);
                                    $emittProv = get_post_meta($post->ID, 'emittProv', true);
                                    $emittPiva = get_post_meta($post->ID, 'emittPiva', true);
                                    $emittCF = get_post_meta($post->ID, 'emittCF', true);
                                    $emittCodDest = get_post_meta($post->ID, 'emittCodDest', true);
                                    $emittPrevAnni = get_post_meta($post->ID, 'emittPrevAnni', true);
                                    $emittPrevNumeri = get_post_meta($post->ID, 'emittPrevNumeri', true);
                                    $emittContrAnni = get_post_meta($post->ID, 'emittContrAnni', true);
                                    $emittContrNumeri = get_post_meta($post->ID, 'emittContrNumeri', true);
                                    $emittElencoUtenti = get_post_meta($post->ID, 'emittElencoUtenti', true);
                                    $emittFidToken = get_post_meta($post->ID, 'emittFidToken', true);
                                    $emittFidID = get_post_meta($post->ID, 'emittFidID', true);
                                    $emittFicEmail = get_post_meta($post->ID, 'emittFicEmail', true);
                                    $emittCostoRIDEuro = get_post_meta($post->ID, 'emittCostoRIDEuro', true);
                                    $emittCostoRIDCent = get_post_meta($post->ID, 'emittCostoRIDCent', true);
                                    // INIZIO CARICAMENTO PREVENTIVI 
                                    $the_queryPrev = new WP_Query( array( 'post_type' => 'preventivi', 'post_status' => 'publish', 'meta_key' => 'prevEmitt', 'meta_value' => $emittId) );
                                    $indicePrev = 0;
                                    if ( $the_queryPrev->have_posts() ) {
                                        while ( $the_queryPrev->have_posts() ) {
                                            $the_queryPrev->the_post();
                                            $indicePrev++;
                                        }
                                    }
                                    // FINE CARICAMENTO PREVENTIVI 
                                    // INIZIO CARICAMENTO CONTRATTI
                                    $the_queryContr = new WP_Query( array( 'post_type' => 'contratti', 'post_status' => 'publish', 'meta_key' => 'contrattoEmittente', 'meta_value' => $emittId) );
                                    $indiceContr = 0;
                                    if ( $the_queryContr->have_posts() ) {
                                        while ( $the_queryContr->have_posts() ) {
                                            $the_queryContr->the_post();
                                            $indiceContr++;
                                        }
                                    }
                                    // FINE CARICAMENTO CONTRATTI
                                    // INIZIO SCHEDA EMITTENTE
                                    echo "<tr id='emitt_$emittId' class='rowEmitt'>";
                                        // RAGIOONE SOCIALE / NOME
                                        echo "<td>";
                                            echo "<span class='emittNome'>$emittNome</span>";
                                        echo "</td>";
                                        // PREVENTIVI 
                                        // BOTTONI PREVENTIVI
                                        echo "<td>";
                                            echo "<div class='d-flex'>";
                                                echo "<button class='btn btn-link mx-2' onclick='elencoPrev($emittId)'>";
                                                    if ($indicePrev == 1) {
                                                        echo "$indicePrev preventivo";
                                                    } else {
                                                        echo "$indicePrev preventivi";
                                                    }
                                                echo "</button>";
                                                // echo "<a href='".home_url()."/elenco-clienti' class='mx-2 bottoncino-arancione'><i class='ph-bold ph-plus-circle'></i></a>";
                                            echo "</div>";
                                        echo "</td>";
                                        // CONTRATTI 
                                        // BOTTONI CONTRATTI
                                        echo "<td>";
                                            echo "<div class='d-flex'>";
                                                echo "<button type='button' class='btn btn-link mx-2' onclick='elencoContr($emittId)'>";
                                                    if ($indiceContr == 1) {
                                                        echo "$indiceContr vendita";
                                                    } else {
                                                        echo "$indiceContr vendite";
                                                    }
                                                echo "</button>";
                                                echo "<a href='".home_url()."/elenco-contratti?apriNC=1' title='nuova vendita' class='mx-2 bottoncino-verde'><i class='ph ph-plus'></i></a>";
                                            echo "</div>";
                                        echo "</td>";
                                        // AZIONI
                                        echo "<td>";
                                            echo "<div class='d-flex'>";
                                                // echo "<a href='".home_url()."/emittente?k=$emittId' class='bottoncino-brand mx-2'><i class='ph-bold ph-eye'></i></a>";
                                                echo "<button onclick='emittModifica($emittId)' title='modifica società' class='bottoncino-arancione mx-2'><i class='ph ph-pencil'></i></button>";
                                                echo "<button onclick='emittElimina($emittId)' class='bottoncino-rosso mx-2 d-none'><i class='ph ph-trash'></i></button>";
                                            echo "</div>";
                                        echo "</td>";
                                    
                                    echo "</tr>";
                                    // FINE SCHEDA EMITTENTE
                                    // INIZIO MODIFICA EMITTENTE
                                    echo "<tr id='modEmitt_$emittId' style='display:none'>";
                                    echo "<td colspan='4'>";
                                    echo "<form method='POST' action='".home_url()."/gestisci-emittente' class='bg-ev-giallo px-3' name='aggiornaEmitt'>";// INIZIO MODIFICA EMITTENTE
                                    wp_nonce_field('gestisci_emittente_action', 'gestisci_emittente_nonce');
                                    echo "<div class='row'>";
                                    echo "<div class='col-12'>";
                                    echo "<input type='text' id='emittId' name='emittId' value='$emittId' readonly class='d-none'>";
                                    echo "</div>";
                                    echo "<h4 class='my-3'>MODIFICA EMITTENTE</h4>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='emittNome'>Ragione sociale</label>";
                                    echo "<input type='text' id='emittNome' name='emittNome' class='form-control' value='$emittNome'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='emittIndirizzo'>Indirizzo</label>";
                                    echo "<input type='text' id='emittIndirizzo' name='emittIndirizzo' class='form-control' value='$emittIndirizzo'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='emittCap'>CAP</label>";
                                    echo "<input type='text' id='emittCap' name='emittCap' class='form-control' value='$emittCap'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='emittCitta'>Città</label>";
                                    echo "<input type='text' id='emittCitta' name='emittCitta' class='form-control' value='$emittCitta'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='emittProv'>Provincia</label>";
                                    echo "<input type='text' id='emittProv' name='emittProv' class='form-control' value='$emittProv'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='emittPiva'>P.IVA</label>";
                                    echo "<input type='text' id='emittPiva' name='emittPiva' class='form-control' value='$emittPiva'>";
                                    echo "</div>"; 
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='emittCF'>C.F.</label>";
                                    echo "<input type='text' id='emittCF' name='emittCF' class='form-control' value='$emittCF'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='emittCodDest'>Codice destinatario</label>";
                                    echo "<input type='text' id='emittCodDest' name='emittCodDest' class='form-control' value='$emittCodDest'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='emittPrevAnni'>Anni di emissione preventivi</label>";
                                    echo "<input type='text' id='emittPrevAnni' name='emittPrevAnni' class='form-control' value='$emittPrevAnni'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='emittPrevNumeri'>Numeri di emissione preventivi in base agli anni</label>";
                                    echo "<input type='text' id='emittPrevNumeri' name='emittPrevNumeri' class='form-control' value='$emittPrevNumeri'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='emittContrAnni'>Anni di emissione contratti</label>";
                                    echo "<input type='text' id='emittContrAnni' name='emittContrAnni' class='form-control' value='$emittContrAnni'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='emittContrNumeri'>Numeri di emissione contratti in base agli anni</label>";
                                    echo "<input type='text' id='emittContrNumeri' name='emittContrNumeri' class='form-control' value='$emittContrNumeri'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='emittElencoUtenti'>ID degli utenti che possono accedere a questa Emittente</label>";
                                    echo "<input type='text' id='emittElencoUtenti' name='emittElencoUtenti' class='form-control' value='$emittElencoUtenti'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='emittCostoRIDEuro'>Costo RID</label>";
                                    echo "<div class='d-flex justify-content-start align-items-center'>";
                                    echo "<input type='number' id='emittCostoRIDEuro' name='emittCostoRIDEuro' class='form-control' value='$emittCostoRIDEuro' min='0' style='width:120px'>";
                                    echo "<span class='mx-2'>,</span>";
                                    echo "<input type='number' id='emittCostoRIDCent' name='emittCostoRIDCent' class='form-control' value='$emittCostoRIDCent' max='99' style='width:120px'>";
                                    echo "<span class='ms-2'>€</span>";
                                    echo "</div>";
                                    echo "</div>";
                                    echo "<h4 class='col-12 text-uppercase testo-rosso'>Dati per Fatture in Cloud</h4>";
                                    echo "<p class='col-12'>NON modificare se non sai a cosa serva</p>";
                                    echo "<div class='mb-3 col-12 col-md-4'>";
                                    echo "<label for='emittFidToken'>Token</label>";
                                    echo "<input type='text' id='emittFidToken' name='emittFidToken' class='form-control' value='$emittFidToken'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-4'>";
                                    echo "<label for='emittFidID'>ID</label>";
                                    echo "<input type='text' id='emittFidID' name='emittFidID' class='form-control' value='$emittFidID'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-4'>";
                                    echo "<label for='emittFicEmail'>Email account</label>";
                                    echo "<input type='text' id='emittFicEmail' name='emittFicEmail' class='form-control' value='$emittFicEmail'>";
                                    echo "</div>";
                                    echo "<div class='pb-3 col-12 d-flex justify-content-evenly align-items-center border-bottom'>";
                                    echo "<button type='button' onclick='emittModChiudi($emittId)' class='btn btn-grigio'>Annulla</button>";?>
                                    <button type='submit' class='btn btn-verde'>Salva</button>
                                    <?php echo "</div>";
                                    echo "</div>";
                                    echo "</form>";
                                    echo "</td>";
                                    echo "</tr>";
                                    // FINE MODIFICA EMITTENTE
                                    // INIZIO ELENCO PREVENTIVI PER QUESTO EMITTENTE
                                    $the_queryPrevElenco = new WP_Query( array( 'post_type' => 'preventivi','orderby' => 'meta_value_num', 'meta_key' => 'prevNumero','order' => 'ASC','meta_query' => array( array('key' => 'prevEmitt','value' => $emittId),) ) );
                                    
                                    if ( $the_queryPrevElenco->have_posts() ) {
                                        echo "<tr id='elencoPrev_$emittId' style='display:none'>";
                                        echo "<td colspan='4'>";
                                        echo "<p>PREVENTIVI</p>";
                                        while ( $the_queryPrevElenco->have_posts() ) {
                                            $the_queryPrevElenco->the_post();
                                            $prevTitolo = get_post_meta($post->ID, 'prevTitolo', true);
                                            $prevKli = get_post_meta($post->ID, 'prevKli', true);
                                            $prevNumero = get_post_meta($post->ID, 'prevNumero', true);
                                            $prevData = get_post_meta($post->ID, 'prevData', true);
                                            $prevElencoProd = get_post_meta($post->ID, 'prevElencoProd', true);
                                            $prevStato = get_post_meta($post->ID, 'prevStato', true);
                                            $prevId = $post->ID;
                                            echo "<p class='border-bottom'>N. <span class='text-black font-700'>$prevNumero</span> del <em class='text-black'>$prevData</em> - <a href='".home_url()."/configura-preventivo/?prev=$prevId'>$prevTitolo</a></p>";
                                        }
                                        echo "</td>";
                                        echo "</tr>";
                                    }
                                    // FINE ELENCO PREVENTIVI PER QUESTO CLIENTE
                                    // INIZIO ELENCO CONTRATTI PER QUESTO EMITTENTE
                                    $the_queryContrElenco = new WP_Query( array( 'post_type' => 'contratti', 'post_status' => 'publish', 'meta_key' => 'contrattoEmittente', 'meta_value' => $emittId) );
                                    
                                    if ( $the_queryContrElenco->have_posts() ) {
                                        echo "<tr id='elencoContr_$emittId' style='display:none'>";
                                        echo "<td colspan='4'>";
                                        echo "<p>CONTRATTI</p>";
                                        while ( $the_queryContrElenco->have_posts() ) {
                                            $the_queryContrElenco->the_post();
                                            $contrattoNumero = get_post_meta($post->ID, 'contrattoNumero', true);
                                            $contrattoAnno = get_post_meta($post->ID, 'contrattoAnno', true);
                                            $contrattoCliente = get_post_meta($post->ID, 'contrattoCliente', true);
                                            $contrattoDataInizio = get_post_meta($post->ID, 'contrattoDataInizio', true);
                                            $contrID = get_the_ID();                                    
                                                echo "<p class='border-bottom'><a href='".home_url()."/contratto/?contr=$contrID'>N. <span class='text-black font-700'>$contrattoNumero/$contrattoAnno</span></a> del <em class='text-black'>$contrattoDataInizio</em> - a $contrattoCliente</p>";
                                        }
                                        echo "</td>";
                                        echo "</tr>";
                                    }
                                    // FINE ELENCO CONTRATTI PER QUESTO CLIENTE
                                    echo "</div>";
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

<div class="modal fade" id="emittNuovo" tabindex="-1" aria-labelledby="emittNuovoLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="emittNuovoLabel">Nuova emittente</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/nuova-emittente" name="registraNuovaEmitt" onsubmit="return false;">
                <?php wp_nonce_field('nuova_emittente_action', 'nuova_emittente_nonce'); ?>
                <div class="modal-body">
                    <div class="row">
                        <input type="text" id="emittNuovaElencoUtenti" name="emittNuovaElencoUtenti" class="form-control d-none" value="<?php echo $my_user_id;?>" readonly>
                        <div class="mb-3 col-12">
                            <label for="emittNuovaNome" class="form-label">Ragione sociale</label>
                            <input type="text" id="emittNuovaNome" name="emittNuovaNome" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12">
                            <label for="emittNuovaIndirizzo" class="form-label">Indirizzo</label>
                            <input type="text" id="emittNuovaIndirizzo" name="emittNuovaIndirizzo" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-4">
                            <label for="emittNuovaCap" class="form-label">CAP</label>
                            <input type="text" id="emittNuovaCap" name="emittNuovaCap" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-4">
                            <label for="emittNuovaCitta" class="form-label">Città</label>
                            <input type="text" id="emittNuovaCitta" name="emittNuovaCitta" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-4">
                            <label for="emittNuovaProv" class="form-label">Provincia</label>
                            <input type="text" id="emittNuovaProv" name="emittNuovaProv" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="emittNuovaPiva" class="form-label">P.IVA</label>
                            <input type="text" id="emittNuovaPiva" name="emittNuovaPiva" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="emittNuovaCF" class="form-label">CF</label>
                            <input type="text" id="emittNuovaCF" name="emittNuovaCF" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="emittNuovaCodDest" class="form-label">Codice Destinatario</label>
                            <input type="text" id="emittNuovaCodDest" name="emittNuovaCodDest" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 d-none">
                            <label for="emittNuovaPrevAnni" class="form-label">Elenco annualità di emissione preventivi (es.: 2010,2011,2012)</label>
                            <input type="text" id="emittNuovaPrevAnni" name="emittNuovaPrevAnni" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 d-none">
                            <label for="emittNuovaPrevNumeri" class="form-label">Elenco numero preventivi per le suddette annualità (es.: 256,238,340)</label>
                            <input type="text" id="emittNuovaPrevNumeri" name="emittNuovaPrevNumeri" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 d-none">
                            <label for="emittNuovaContrAnni" class="form-label">Elenco annualità di emissione contratti (es.: 2010,2011,2012)</label>
                            <input type="text" id="emittNuovaContrAnni" name="emittNuovaContrAnni" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 d-none">
                            <label for="emittNuovaContrNumeri" class="form-label">Elenco numero contratti per le suddette annualità (es.: 256,238,340)</label>
                            <input type="text" id="emittNuovaContrNumeri" name="emittNuovaContrNumeri" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-4">
                            <label for="emittNuovaCostoRIDEuro" class="form-label">Costo RID</label>
                            <div class="d-flex justify-content-start align-items-center">
                                <input type="number" id="emittNuovaCostoRIDEuro" name="emittNuovaCostoRIDEuro" class="form-control" value="" min="0" style="width:120px">
                                <span class="mx-2">,</span>
                                <input type="number" id="emittNuovaCostoRIDCent" name="emittNuovaCostoRIDCent" class="form-control" value="" max="99" style="width:120px">
                                <span class="ms-2">€</span>
                            </div>
                        </div>
                        <h4 class="col-12 testo-rosso text-uppercase">Dati per Fatture in Cloud</h4>
                        <p class="col-12 testo-rosso">Inserire SOLO se si sa a cosa servano</p>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="emittNuovaFidToken" class="form-label">Token</label>
                            <input type="text" id="emittNuovaFidToken" name="emittNuovaFidToken" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="emittNuovaFidID" class="form-label">ID</label>
                            <input type="text" id="emittNuovaFidID" name="emittNuovaFidID" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="emittNuovaFicEmail" class="form-label">Email</label>
                            <input type="text" id="emittNuovaFicEmail" name="emittNuovaFicEmail" class="form-control" value="">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="button" class="btn btn-verde" onclick="document.registraNuovaEmitt.submit()">Registra</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php } else {
    get_template_part('pagina-riservata');
}?>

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