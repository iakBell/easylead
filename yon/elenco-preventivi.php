<?php
/*Template name: elenco preventivi*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

    //colori stati
    $nomeStati = ['Bozza','Inviato','Revisione','Accettato','Rifiutato'];
    $bgColStati = ['#b9deff','#0047B2','#ff892e','#61bb2d','#bb2d3b'];
    $TxtColStati = ['#3c434a','#ffffff','#ffffff','#ffffff','#ffffff'];
    // ELENCO EMITTENTI
    $elencoEmittenti=[];
    $the_queryEmittenti = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish') );
    if ( $the_queryEmittenti->have_posts() ) {
        while ( $the_queryEmittenti->have_posts() ) {
            $the_queryEmittenti->the_post();
            $emittNome = get_post_meta($post->ID, 'emittNome', true);
            $elencoEmittenti[]=$emittNome;
        }
    }
    $elencoEmittentiTot = count($elencoEmittenti);
    // ELENCO CLIENTI
    $elencoKlienti=[];
    $elencoKlientiID=[];
    $the_queryKlienti = new WP_Query( array( 'post_type' => 'klienti', 'post_status' => 'publish') );
    if ( $the_queryKlienti->have_posts() ) {
        while ( $the_queryKlienti->have_posts() ) {
            $the_queryKlienti->the_post();
            $kliID = get_the_ID();
            $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
            if ($kliTipo=="azienda") {
                $kliNC = get_post_meta($post->ID, 'kliAziendaNome', true);
            } else {
                $kliNome = get_post_meta($post->ID, 'kliNome', true);
                $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                $kliNC = $kliNome." ".$kliCognome;
            }
            $elencoKlienti[]=$kliNC;
            $elencoKlientiID[]=$kliID;
        }
    }
    $elencoKlientiTot = count($elencoKlienti);
    // stati dei preventivi
    $elencoStati = ['Bozza','Inviato','Revisione','Accettato','Rifiutato'];

?>
    
<!-- <div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem"> -->
<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
                <h1 class="mb-0"><strong>Preventivi</strong></h1>
                <!-- <button title="filtra" type="button" onclick="jQuery('#filtri').toggle()" class="bottoncino-arancione ms-auto"><i class="ph ph-faders"></i></button> -->
                <?php if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { ?>
                    <button title="nuovo preventivo" type="button" class="bottoncino-verde ms-auto"  data-bs-toggle="modal" data-bs-target="#nuovoPrev"><i class="ph ph-plus"></i></button>
                    <a title="funnel kanban" href="<?php echo home_url(); ?>/kanban-preventivi" class="ms-3 bottoncino-brand"><i class="ph-fill ph-kanban"></i></a>
                <?php } ?>
            </div>
            <!-- INIZIO FILTRI -->
            <div id="filtri" class="col-12 py-4">
                <div class="mx-2 mb-3 border-bottom d-flex justify-content-start align-items-center flex-wrap font-14 pb-3">
                    <i class="ph ph-magnifying-glass me-3 font-20 mb-3"></i>
                    <div class="me-3 mb-3">
                        <input onkeyup="cercaCerca(this,'.preventivo','.datoNumAnno')" name="numAnnoPrev" class="form-control font-14" placeholder="N/AAAA" type="text" style="width:120px">
                    </div>
                    <div class="me-3 mb-3">
                        <input name="stringTitolo" type="text" class="form-control font-14" onkeyup="cercaCerca(this,'.preventivo','.datoTitolo')" placeholder="Descrizione..." style="width:240px">
                    </div>
                    <div class="me-3 mb-3">
                        <select name='elencoEmittenti' class="form-select font-14" onchange="cercaCerca(this,'.preventivo','.datoEmittente')">
                            <option value="">Scegli azienda...</option>
                            <?php for ($emitt=0;$emitt <$elencoEmittentiTot; $emitt++) {
                                echo "<option value='$elencoEmittenti[$emitt]'>$elencoEmittenti[$emitt]</option>";
                            } ?>
                        </select>
                    </div>
                    <div class="me-3 mb-3">
                        <select name="elencoStati" class="form-select font-14" onchange="cercaCerca(this,'.preventivo','.datoStato')">
                            <option value="">Scegli stato...</option>
                            <?php for ($stat=0;$stat <5; $stat++) {
                                echo "<option value='$elencoStati[$stat]'>$elencoStati[$stat]</option>";
                            } ?>
                        </select>
                    </div>
                    <div class="me-3 mb-3">
                        <select name="elencoKlienti" class="form-select font-14" onchange="cercaCerca(this,'.preventivo','.datoCliente')">
                            <option value="">Scegli cliente...</option>
                            <?php for ($klie=0;$klie <$elencoKlientiTot; $klie++) {
                                echo "<option value='$elencoKlienti[$klie]'>$elencoKlienti[$klie]</option>";
                            } ?>
                        </select>
                    </div>
                    <div class="me-3 mb-3 d-flex justify-content-start align-items-center">
                        <p class='me-3 mb-0'>Dal:</p>
                        <input type="date" class="form-control font-14 me-3 fit-content" value="" id="dataDaPrev" name="dataDaPrev">
                    </div>
                    <div class="me-3 mb-3 d-flex justify-content-start align-items-center">
                        <p class='me-3 mb-0'>al:</p>
                        <input type="date" class="form-control font-14 me-3 fit-content" value="" id="dataAlPrev" name="dataAlPrev">
                        <button title="cerca per data" type="button" class="bottoncino-verde" onclick="cercaPrevPerData()"><i class="ph ph-check"></i></button>
                        <button title="azzera tutti i filtri" id="resetFiltriPrev" type="button" class="ms-3 bottoncino-arancione" ><i class="ph-fill ph-eraser"></i></button>
                    </div>
                </div>
            </div>
            <!-- FINE FILTRI -->
            </div>
            <div class="col-12">
                <div class="table-responsive">
                    <table class="table table-striped font-12">
                        <thead>
                            <tr>
                                <td>N/Anno</td>
                                <td>DESCRIZIONE</td>
                                <td>AZIENDA</td>
                                <td>CLIENTE</td>
                                <td>DATA</td>
                                <td>STATO</td>
                                <td>AZIONI</td>
                            </tr>
                        </thead>
                        <?php
                        if ($ruolo == "administrator" || $ruolo == "amministrazione") {
                            $the_queryPreventivi = new WP_Query( array( 'post_type' => 'preventivi', 'post_status' => 'publish') );
                        } else {
                            $the_queryPreventivi = new WP_Query( array( 'post_type' => 'preventivi', 'post_status' => 'publish', 'meta_key' => 'prevAutore', 'meta_value' => $my_user_id) );
                        }
                        if ( $the_queryPreventivi->have_posts() ) {
                            $indicePreventivi = 1;
                            echo "<tbody>";
                            while ( $the_queryPreventivi->have_posts() ) {
                                $the_queryPreventivi->the_post();
                                $prevId = get_the_ID();
                                $prevTitolo = get_post_meta($post->ID, 'prevTitolo', true);
                                $prevKli = get_post_meta($post->ID, 'prevKli', true);
                                $prevNumero = get_post_meta($post->ID, 'prevNumero', true);
                                $prevAnno = get_post_meta($post->ID, 'prevAnno', true);
                                $prevEmitt = get_post_meta($post->ID, 'prevEmitt', true);
                                $prevData = get_post_meta($post->ID, 'prevData', true);
                                $prevDataArray = explode("-",$prevData);
                                $prevDataIta = $prevDataArray[2]."-".$prevDataArray[1]."-".$prevDataArray[0];
                                $prevElencoProd = get_post_meta($post->ID, 'prevElencoProd', true);
                                $prevStato = get_post_meta($post->ID, 'prevStato', true);
                                for ($stato=0; $stato <5;$stato++) {
                                    if ($prevStato == $nomeStati[$stato]) {
                                        $indexStato =$stato; 
                                    }
                                }
                                // recupera nome kliente
                                $the_queryklienti = new WP_Query( array( 'post_type' => 'klienti', 'page_id' => $prevKli) );
                                if ( $the_queryklienti->have_posts() ) {
                                    while ( $the_queryklienti->have_posts() ) {
                                        $the_queryklienti->the_post();

                                        $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                                        if ($kliTipo=="azienda") {
                                            $nomeKli = get_post_meta($post->ID, 'kliAziendaNome', true);
                                        } else {
                                            $kliNome = get_post_meta($post->ID, 'kliNome', true);
                                            $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                                            $nomeKli = "$kliNome $kliCognome";
                                        }
                                    }
                                }
                                // recupera nome emittente
                                $the_queryEmittenti = new WP_Query( array( 'post_type' => 'emittenti', 'page_id' => $prevEmitt) );
                                if ( $the_queryEmittenti->have_posts() ) {
                                    while ( $the_queryEmittenti->have_posts() ) {
                                        $the_queryEmittenti->the_post();
                                        $emittNome = get_post_meta($post->ID, 'emittNome', true);
                                    }
                                }
                                echo "<tr class='preventivo'>";
                                echo "<td class='datoNumAnno'>$prevNumero/$prevAnno</td>";
                                echo "<td><a class='datoTitolo' href='".home_url()."/configura-preventivo?prev=$prevId'>$prevTitolo</a></td>";
                                echo "<td class='datoEmittente'><a href='".home_url()."/emittente?e=$prevEmitt'>$emittNome</a></td>";
                                echo "<td><a class='datoCliente' href='".home_url()."/cliente?k=$prevKli'>$nomeKli</a></td>";
                                echo "<td>$prevDataIta<span class='datoData d-none'>$prevData</span></td>";
                                echo "<td><div class='datoStato px-3 rounded-pill text-center' style='background-color:$bgColStati[$indexStato];color:$TxtColStati[$indexStato];width: fit-content;'>$nomeStati[$indexStato]</div></td>";
                                echo "<td>";
                                echo "<div class='d-flex'>";
                                if ($prevStato=='Accettato') {
                                    echo "<a class='btn btn-verde font-14 font-400' href='".home_url()."/elenco-contratti?apriNC=1&prev=$prevId'>+ vendita</a>";
                                } else {
                                    echo "<button type='button' class='btn btn-grigio font-14 font-400' style='opacity:.5' onclick='alert(\"I preventivi possono essere trasformati in vendite solo se in stato: Accettato\")'>+ vendita</button>";
                                }
                                if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") {
                                    echo "<button onclick='jQuery(\"#prevDaEliminare\").val($prevId);jQuery(\"#prevDaEliminareTitV\").text(\"$prevTitolo\");jQuery(\"#prevDaEliminareTit\").val(\"$prevTitolo\");' class='bottoncino-rosso ms-3' data-bs-toggle='modal' data-bs-target='#eliminaPrev'><i class='ph ph-trash'></i></button>";
                                }
                                echo "</div>";
                                echo "</td>";
                                echo "</tr>";
                            }
                                echo "</tbody>";
                        }
                        // FINE ELENCO PREVENTIVI PER QUESTO CLIENTE
                        echo "</div>";
                        $indicePreventivi++;
                        ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!----INIZIO MODAL NUOVO PREVENTIVO-------------------------------------------------------------------------------------------------------->

<div class="modal fade" id="nuovoPrev" tabindex="-1" aria-labelledby="nuovoPrevLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <p class="modal-title fs-5" id="nuovoPrevLabel">Nuovo preventivo</p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/configura-preventivo" name="nuovoPrev" onsubmit="return false;">
                <div class="modal-body">
                    <h4 class='mb-3'>Aggiungi un cliente</h4>
                    <p class='mb-3'><strong>Cliente selezionato:</strong> <em><span id='prevKliRifTitolo' class="text-black">nessuno, selezionane uno dall'elenco qui sotto</span></em></p>
                    <div class="d-flex justify-content-start align-items-center mb-3"><i class="ph ph-magnifying-glass font-20 me-3"></i><input name="cercaLead" class="form-control mb-0" placeholder="cerca..." type="text"></div>
                    <input id='prevKliRif' name='prevKliRif' value="" class="form-control d-none"> 
                    <?php 
                    // scegli cliente di riferimento
                    echo "<div id='btnLeadCont' class='d-flex flex-wrap'>";
                    for ($klie=0;$klie <$elencoKlientiTot; $klie++) {
                        echo "<button type='button' onclick='jQuery(\"#btnSalvaGrigio\").addClass(\"d-none\");jQuery(\"#btnSalvaVerde\").removeClass(\"d-none\");jQuery(\"#prevKliRif\").val($elencoKlientiID[$klie]);jQuery(\"#prevKliRifTitolo\").text(\"$elencoKlienti[$klie]\");' class='btn btn-alink mb-3 me-3 border btnLead shadow-sm'>$elencoKlienti[$klie]</button>";
                    }
                    echo "</div>";
                    ?>
                    <div class="d-flex justify-content-end align-items-center border-bottom pb-4 mb-4">
                        <button type="button" class="btn btn-grigio me-3" data-bs-dismiss="modal">Annulla</button>
                        <button id="btnSalvaGrigio" type="button" class="btn btn-grigio">Crea preventivo</button>
                        <button id="btnSalvaVerde" type="button" class="btn btn-verde d-none" onclick="document.nuovoPrev.submit()">Crea preventivo</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!----FINE MODAL NUOVO PREVENTIVO-------------------------------------------------------------------------------------------------------->
<!----INIZIO MODAL ELIMINA PREVENTIVO-------------------------------------------------------------------------------------------------------->

<div class="modal fade" id="eliminaPrev" tabindex="-1" aria-labelledby="eliminaPrevLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <p class="modal-title fs-5" id="eliminaPrevLabel">Elimina preventivo</p>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/elimina-preventivo" name="eliminaPrev" onsubmit="return false;">
                <?php wp_nonce_field('elimina_preventivo_action', 'elimina_preventivo_nonce'); ?>
                <div class="modal-body">
                    <p class='mb-3'>Sei sicuro di voler eliminare il preventivo <span id='prevDaEliminareTitV' class="text-black"></span></p>
                    <input id='prevDaEliminare' name='prevDaEliminare' value="" class="form-control d-none"> 
                    <input id='prevDaEliminareTit' name='prevDaEliminareTit' value="" class="form-control d-none"> 
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="button" class="btn btn-rosso" onclick="document.eliminaPrev.submit()">Elimina</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!----FINE MODAL NUOVO PREVENTIVO-------------------------------------------------------------------------------------------------------->

<?php 
} else {
    get_template_part('pagina-riservata');
}
?>

<?php get_footer('vuoto');?>