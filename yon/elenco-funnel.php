<?php
/*Template name: funnel*/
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
    
                <h1 class="mb-0"><strong>Funnel</strong></h1>
                <?php if ($ruolo == "gestore" || $ruolo == "amministrazione") { ?>
                    <button class='ms-auto me-3 bottoncino-verde' data-bs-toggle='modal' data-bs-target='#funnelNuovo' title="Aggiungi funnel"><i class='ph ph-plus'></i></button>
                    <a class='me-3 bottoncino-brand' href="<?php echo home_url(); ?>/elenco-pipeline" title="Elenco pipeline"><i class="ph ph-pipe"></i></a>
                <?php } ?>
            </div>
            <div class="col-12">
                <div class="table-responsive font-14">
                    <table class="table">
                        <thead>
                            <tr id='elenco_funnel'>
                                <td>
                                    #
                                </td>
                                <td>
                                    NOME
                                </td>
                                <td>
                                    VISIBILITÀ
                                </td>
                                <td>
                                    PIPELINE
                                </td>
                                <td>
                                    AZIONI
                                </td>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        // LOOP PRINCIPALE FUNNEL
                        $the_queryFunnel = new WP_Query( array( 'post_type' => 'funnel', 'post_status' => 'publish') );
                            if ( $the_queryFunnel->have_posts() ) {
                                while ( $the_queryFunnel->have_posts() ) {
                                    $the_queryFunnel->the_post();
                                    $funnelID = get_the_ID();
                                    $funnelNome = get_the_title();
                                    $funnelVisibile = get_post_meta($post->ID, 'funnelVisibile', true);
                                    if ($funnelVisibile == "si") {
                                        $funnelVisibileUI = "Visibile";
                                    } else {
                                        $funnelVisibileUI = "Non visibile";
                                    }
                                    echo "<tr>";
                                    echo "<td class='py-3'>$funnelID</td>";
                                    echo "<td class='py-3'><button type='button' onclick='jQuery(\"#modFunnel_$funnelID\").toggle();' class='btn-a bg-transparent border-0'>$funnelNome</button></td>";
                                    echo "<td class='py-3'>$funnelVisibileUI</td>";
                                    echo "<td class='py-3'>";
                                    echo "<div class='d-flex'>";
                                    // INIZIO CARICAMENTO PIPELINE 
                                    $the_queryPipelineAssoc = new WP_Query( array( 'post_type' => 'campagne', 'meta_query' => array( array('key' => 'isPipeline', 'value' => 'si'), array( 'key' => 'pipelineFunnel', 'value' => $funnelID) )));
                                    $funnelHaPipeline = $the_queryPipelineAssoc->have_posts();
                                    if ( $funnelHaPipeline ) {
                                        $the_queryPipeline = $the_queryPipelineAssoc;
                                        while ( $the_queryPipeline->have_posts() ) {
                                            $the_queryPipeline->the_post();
                                            $pipelineID = get_the_ID();
                                            $pipelineTit = get_the_title();
                                            echo "<a href='".home_url()."/pipeline-funnel-riferimento?pip=$pipelineID&tit=$pipelineTit&fnl=0&act=dissocia' class='chips-ico-w position-relative mb-3 me-3' style='width:fit-content'>";
                                            the_title();
                                            echo "<i class='ph-bold ph-link-break font-20 position-absolute top-50 end-0 translate-middle-y me-1'></i>";
                                            echo "</a>";
                                        }
                                    } else {
                                        echo "<span class='position-relative mb-3 me-3 d-inline-block px-3 py-2 rounded' style='width:fit-content; border:1px solid #ccc; background:#fff; box-shadow:0 1px 3px rgba(0,0,0,0.12); color:#666;'>No pipeline</span>";
                                    }
                                    // FINE CARICAMENTO PIPELINE 
                                    echo "</div>";
                                    echo "</td>";
                                    echo "<td class='py-3'>";
                                    echo "<div class='d-flex flex-wrap align-items-center gap-2'>";
                                    // Bottone Elimina funnel: grigio e inattivo se ha pipeline, verde e attivo altrimenti
                                    if ( $funnelHaPipeline ) {
                                        echo "<button type='button' class='bottoncino-grigio' disabled title='Elimina funnel (disponibile solo se non associato a pipeline)'><i class='ph ph-trash'></i></button>";
                                    } else {
                                        $funnelNomeJs = esc_js($funnelNome);
                                        echo "<button type='button' class='bottoncino-rosso' title='Elimina funnel' data-bs-toggle='modal' data-bs-target='#eliminaFunnel' onclick=\"jQuery('#eliminaFunnelId').val('$funnelID'); jQuery('#eliminaFunnelTit').text('$funnelNomeJs'); jQuery('#eliminaFunnelTitV').val('$funnelNomeJs');\"><i class='ph ph-trash'></i></button>";
                                    }
                                    // INIZIO CARICAMENTO PIPELINE DISPONIBILI
                                    $the_queryPipeline = new WP_Query( array( 'post_type' => 'campagne', 'meta_query' => array( array('key' => 'isPipeline', 'value' => 'si'), array( 'key' => 'pipelineFunnel', 'value' => 0) )));
                                    if ( $the_queryPipeline->have_posts() ) {
                                        echo "<form action='".home_url()."/pipeline-funnel-riferimento?act=associa' method='POST' class='d-flex'>";
                                        echo "<select name='pip' class='form-select me-3'>";
                                        echo "<option value=''>Scegli pipeline</option>";
                                        while ( $the_queryPipeline->have_posts() ) {
                                            $the_queryPipeline->the_post();
                                            $pipelineID = get_the_ID();
                                            $pipelineTit = get_the_title();
                                            echo "<option value='$pipelineID'>$pipelineTit</option>";
                                        }
                                        echo "</select>";
                                        echo "<input name='fnl' class='form-control d-none' value='$funnelID' readonly>";
                                        echo "<button type='submit' class='bottoncino-verde' title='Associa pipeline al funnel'><i class='ph-bold ph-link'></i></button>";
                                        echo "</form>";
                                    } else {
                                        echo "<button type='button' class='bottoncino-grigio' disabled title='Non ci sono pipeline disponibili'><i class='ph-bold ph-link'></i></button>";
                                    }
                                    // FINE CARICAMENTO PIPELINE DISPONIBILI
                                    echo "</div>";
                                    echo "</td>";
                                    echo "</tr>";

                                    // INIZIO MODIFICA FUNNEL
                                    echo "<tr id='modFunnel_$funnelID' style='display:none'>";
                                    echo "<td colspan='5'>";
                                    echo "<form method='POST' action='".home_url()."/modifica-funnel' class=' bg-ev-giallo px-3'>";// INIZIO MODIFICA FUNNEL
                                    echo "<div class='row'>";
                                    echo "<div class='col-12 mb-4'>";
                                    echo "<input type='text' id='funnelID' name='funnelID' value='$funnelID' readonly class='d-none'>";
                                    echo "<h4 class='my-3'>MODIFICA FUNNEL</h4>";
                                    echo "<div class='row mb-4'><div class='col-2'>";
                                    echo "<label for='funnelVisibile'>Visibilità</label>";
                                    echo "</div><div class='col-2'>";
                                    echo "<select id='funnelVisibile' name='funnelVisibile' class='form-select w-70'>";
                                    if ($funnelVisibile == "si") {
                                        echo "<option value='si' selected>Sì</option>";
                                        echo "<option value='no'>No</option>";
                                    } else {
                                        echo "<option value='no' selected>No</option>";
                                        echo "<option value='si'>Sì</option>";
                                    }
                                    echo "</select>";
                                    echo "</div>";
                                    echo "</div>";
                                    echo "<div class='row'><div class='col-2'>";
                                    echo "<label for='funnelNome'>Nome</label>";
                                    echo "</div><div class='col-3'>";
                                    echo "<input type='text' id='funnelNome' name='funnelNome' value='$funnelNome' class='form-control'>";
                                    echo "</div>";
                                    echo "</div>";
                                    echo "</div>";
                                    echo "<div class='form-floating pb-3 col-12 d-flex justify-content-evenly align-items-center border-bottom'>";
                                    echo "<button type='button' onclick='jQuery(\"#modFunnel_$funnelID\").toggle();' class='btn btn-grigio'>Annulla</button>";
                                    echo "<button type='submit' class='btn btn-verde'>Salva</button>";
                                    echo "</div>";
                                    echo "</div>";
                                    echo "</form>";
                                    echo "</td>";
                                    echo "</tr>";
                                    // FINE MODIFICA FUNNEL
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

<div class="modal fade" id="funnelNuovo" tabindex="-1" aria-labelledby="funnelNuovoLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="funnelNuovoLabel">Nuovo funnel</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/nuovo-funnel">
                <div class="modal-body">
                    <div class="row">
                        <div class="mb-3 col-12">
                            <label for="funnelNuovoNome" class="form-label">Nome del funnel</label>
                            <input type="text" id="funnelNuovoNome" name="funnelNuovoNome" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12">
                            <label for="funnelNuovoVisibile" class="form-label">Visbilità</label>
                            <select class="form-select" id="funnelNuovoVisibile" name="funnelNuovoVisibile" class="form-select">
                                <option value="" selected>Scegli</option>
                                <option value="si">Sì</option>
                                <option value="no">No</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde">Registra</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="eliminaFunnel" tabindex="-1" aria-labelledby="eliminaFunnelLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="eliminaFunnelLabel">Elimina funnel</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/elimina-funnel">
                <div class="modal-body">
                    <p class="mb-0">Sei sicuro di voler eliminare il funnel <strong><span id="eliminaFunnelTit"></span></strong>?</p>
                    <input type="hidden" name="eliminaFunnelId" id="eliminaFunnelId" value="">
                    <input type="hidden" name="eliminaFunnelTitV" id="eliminaFunnelTitV" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-rosso">Elimina</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php } else {
    get_template_part('pagina-riservata');
 }?>
<?php get_footer('vuoto');?>