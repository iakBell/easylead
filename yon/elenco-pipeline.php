<?php
/*Template name: pipeline*/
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
    
                <h1 class="mb-0"><strong>Pipeline</strong></h1>
                <?php if ($ruolo == "gestore" || $ruolo == "amministrazione") { ?>
                    <button class='ms-auto me-3 bottoncino-verde' data-bs-toggle='modal' data-bs-target='#pipelineNuovo' title="Aggiungi pipeline"><i class='ph ph-plus'></i></button>
                    <a class='me-3 bottoncino-brand' href="<?php echo home_url(); ?>/elenco-funnel" title="Elenco funnel"><i class="ph ph-funnel"></i></a>
                <?php } ?>
            </div>
            <div class="col-12">
                <div class="table-responsive font-14">
                    <table class="table">
                        <thead>
                            <tr id='elenco_pipeline'>
                                <td>
                                    #
                                </td>
                                <td>
                                    NOME
                                </td>
                                <td>
                                    GESTORE
                                </td>
                                <td>
                                    FUNNEL
                                </td>
                                <td>
                                    AZIONI
                                </td>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        // LOOP PRINCIPALE PIPELINE
                        $the_queryPipeline = new WP_Query( array( 'post_type' => 'campagne', 'meta_query' => array( array('key' => 'isPipeline', 'value' => 'si'))));
                            if ( $the_queryPipeline->have_posts() ) {
                                while ( $the_queryPipeline->have_posts() ) {
                                    $the_queryPipeline->the_post();
                                    $pipelineID = get_the_ID();
                                    $pipelineNome = get_the_title();
                                    $pipelineFunnel = get_post_meta($post->ID, 'pipelineFunnel', true);
                                    $gestoreCampagna = get_post_meta($post->ID, 'gestoreCampagna', true);
                                    echo "<tr>";
                                    echo "<td class='py-3'>$pipelineID</td>";
                                    echo "<td class='py-3'><button type='button' onclick='jQuery(\"#modPipeline_$pipelineID\").toggle();' class='btn-a bg-transparent border-0'>$pipelineNome</button></td>";
                                    echo "<td>$gestoreCampagna</td>";
                                    echo "<td>";
                                    if ($pipelineFunnel !=0) {

                                        $the_queryFunnel = new WP_Query( array( 'post_type' => 'funnel', 'page_id' => $pipelineFunnel));
                                        if ( $the_queryFunnel->have_posts() ) {
                                            while ( $the_queryFunnel->have_posts() ) {
                                                $the_queryFunnel->the_post();
                                                $funnelTit = get_the_title();
                                                echo "<a href='".home_url()."/elenco-funnel'>$funnelTit</a>";
                                            }
                                        } else {
                                            echo "<small><em>Questa pipeline non è associata ad alcun funnel</em></small>";
                                        }
                                    } else {
                                        echo "<small><em>Questa pipeline non è associata ad alcun funnel</em></small>";
                                    }
                                    echo "</td>";
                                    echo "<td>";
                                    echo "AZIONI";
                                    echo "</td>";
                                    echo "</tr>";

                                    // INIZIO MODIFICA PIPELINE
                                    echo "<tr id='modPipeline_$pipelineID' style='display:none'>";
                                    echo "<td colspan='6'>";
                                    echo "<form method='POST' action='".home_url()."/modifica-pipeline' class=' bg-ev-giallo px-3'>";// INIZIO MODIFICA PIPELINE
                                    echo "<div class='row'>";
                                    echo "<div class='col-12 mb-4'>";
                                    echo "<input type='text' id='pipelineID' name='pipelineID' value='$pipelineID' readonly class='d-none'>";
                                    echo "<h4 class='my-3'>MODIFICA PIPELINE</h4>";
                                    echo "<div class='row'>";
                                    echo  "<div class='col-12 col-md-6 mb-3'>";
                                    echo "<label for='pipelineNome'>Nome</label>";
                                    echo "</div>";
                                    echo  "<div class='col-12 col-md-6 mb-3'>";
                                    echo "<input type='text' id='pipelineNome' name='pipelineNome' value='$pipelineNome' class='form-control'>";
                                    echo "</div>";
                                    echo  "<div class='col-12 col-md-6 mb-3'>";
                                    echo "<label for='pipelineNome'>Scegli un funnel o nessuno per dissociare</label>";
                                    echo "</div>";
                                    echo  "<div class='col-12 col-md-6 mb-3'>";
                                    $the_queryFunnel = new WP_Query( array( 'post_type' => 'funnel', 'post_status' => 'publish' ) );
                                    echo "<select name='pipelineNuovoFunnel' class='form-select'>";
                                    $selectedNessun = ( empty($pipelineFunnel) || $pipelineFunnel == '0' ) ? ' selected' : '';
                                    echo "<option value='0'$selectedNessun>Nessun funnel</option>";
                                    if ( $the_queryFunnel->have_posts() ) {
                                        while ( $the_queryFunnel->have_posts() ) {
                                            $the_queryFunnel->the_post();
                                            $funnelTitolo = get_the_title();
                                            $funnelID = get_the_ID();
                                            $selected = ( (string)$funnelID === (string)$pipelineFunnel ) ? ' selected' : '';
                                            echo "<option value='$funnelID'$selected>$funnelTitolo</option>";
                                        }
                                    }
                                    echo "</select>";
                                    echo "</div>";
                                    echo  "<div class='col-12 col-md-6 mb-3'>";
                                    // INIZIO GESTORI
                                    echo "<label for='pipelineNome'>Gestore (attuale: $gestoreCampagna)</label>";
                                    echo "</div>";
                                    echo  "<div class='col-12 col-md-6 mb-3'>";
                                    $listaGestori = get_users( array( 'role' => 'gestore' ) );
                                    echo "<select name='nuovoGestore' class='form-select'>";
                                    foreach ($listaGestori as $gest) {
                                        $gestNome = $gest->display_name;
                                        $gestID = $gest -> ID;
                                        if ($gestNome == $gestoreCampagna) {
                                            echo "<option value='$gestNome' selected>$gestNome</option>";
                                        } else {
                                            echo "<option value='$gestNome'>$gestNome</option>";
                                        }
                                    }
                                    echo "</select>";
                                    echo "</div>";
                                    // FINE GESTORI
                                    echo "</div>";// fine row
                                    echo "</div>";
                                    echo "<div class='form-floating pb-3 col-12 d-flex justify-content-evenly align-items-center border-bottom'>";
                                    echo "<button type='button' onclick='jQuery(\"#modPipeline_$pipelineID\").toggle();' class='btn btn-grigio'>Annulla</button>";
                                    echo "<button type='submit' class='btn btn-verde'>Salva</button>";
                                    echo "</div>";
                                    echo "</div>";
                                    echo "</form>";
                                    echo "</td>";
                                    echo "</tr>";
                                    // FINE MODIFICA PIPELINE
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

<div class="modal fade" id="pipelineNuovo" tabindex="-1" aria-labelledby="pipelineNuovoLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="pipelineNuovoLabel">Nuovo pipeline</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/nuova-pipeline">
                <div class="modal-body">
                    <div class="row">
                        <div class="mb-3 col-12">
                            <label for="pipelineNuovoNome" class="form-label">Nome della pipeline</label>
                            <input type="text" id="pipelineNuovoNome" name="pipelineNuovoNome" class="form-control" value="">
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

<?php } else {
    get_template_part('pagina-riservata');
}?>
<?php get_footer('vuoto');?>