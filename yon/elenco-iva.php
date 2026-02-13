<?php
/*Template name: elenco iva*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    ?>
        
    <!-- <div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem"> -->
    <div class="wrap pt-0 pt-md-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 d-flex justify-content-start align-items-center py-3">
                    <h1 class="mb-0"><strong>IVA</strong></h1>
                    <button class='ms-auto bottoncino-verde' data-bs-toggle='modal' data-bs-target='#nuovaIva'><i class='ph ph-plus'></i></button>
                </div>
                <div class="col-12">
                    <div class="table-responsive font-14">
                        <table class="table">
                            <thead>
                                <tr id='elenco_fornitori'>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Descrizione</th>
                                    <th scope="col">Aliquota</th>
                                    <th scope="col">Azioni</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                $the_queryIva = new WP_Query( array( 'post_type' => 'iva', 'post_status' => 'publish') );
                                if ( $the_queryIva->have_posts() ) {
                                    while ( $the_queryIva->have_posts() ) {
                                        $the_queryIva->the_post();
                                        $ivaId = get_the_ID();
                                        $ivaTit = get_the_title();
                                        $ivaPerc = get_post_meta($post->ID, 'ivaPerc', true);
                                        $ivaDescr = get_post_meta($post->ID, 'ivaDescr', true);
                                        
                                        // echo "------------------------$katArrayTit[$katIndex]";
                                        echo "<tr id='iva_$ivaId' class='bg-light'>";
                                            echo "<td><span class='ivaTit'>$ivaTit</span></td>";
                                            echo "<td><span class='ivaDescr'>$ivaDescr</span></td>";
                                            echo "<td><span class='ivaPerc'>$ivaPerc%</span></td>";
                                            echo "<td>";
                                                echo "<div class='d-flex'>";
                                                echo "<button onclick='jQuery(\"#ivaModifica_$ivaId\").toggle()' class='bottoncino-arancione mx-2'><i class='ph ph-pencil'></i></button>";
                                                echo "<button onclick='jQuery(\"#eliminaIvaId\").val($ivaId);jQuery(\"#eliminaIvaTitV\").val(\"$ivaTit\");jQuery(\"#eliminaIvaTit\").text(\"$ivaTit\")' data-bs-toggle='modal' data-bs-target='#eliminaIva' class='bottoncino-rosso mx-2'><i class='ph ph-trash'></i></button>";
                                                echo "</div>";
                                            echo "</td>";
                                        echo "</tr>";
                                        // INIZIO MODIFICA TIPOLOGIA
                                        echo "<tr id='ivaModifica_$ivaId' style='display:none'>";
                                        echo "<td colspan='4'>";
                                        echo "<form method='POST' action='".home_url()."/modifica-iva' class=' bg-ev-giallo px-3'>";
                                        wp_nonce_field('modifica_iva_action', 'modifica_iva_nonce');
                                        echo "<div class='row'>";
                                        echo "<div class='col-12'>";
                                        echo "<input type='text' name='ivaId' value='$ivaId' readonly class='form-control d-none'>";
                                        echo "</div>";
                                        echo "<h4 class='my-3 col-12'>MODIFICA IVA</h4>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modIvaTit'>Nome</label>";
                                        echo "<input type='text' name='modIvaTit' class='form-control' value='$ivaTit'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modIvaDescr'>Descrizione</label>";
                                        echo "<input type='text' name='modIvaDescr' class='form-control' value='$ivaDescr'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modIvaPerc'>Aliquota</label>";
                                        echo "<div class='d-flex justify-content-start align-items-center'>";
                                        echo "<input type='number' name='modIvaPerc' class='form-control me-2' value='$ivaPerc' style='width:100px'>";
                                        echo "%";
                                        echo "</div>";
                                        echo "</div>";
                                        echo "<div class='my-3 col-12 d-flex justify-content-center align-items-center'>";
                                        echo "<button type='button' class='btn btn-grigio mx-3'>Annulla</button>";
                                        echo "<button type='submit' class='btn btn-verde mx-3'>Salva</button>";
                                        echo "</div>";
                                        echo "</div>";
                                        echo "</form>";
                                        echo "</td>";
                                        echo "</tr>";
                                        // FINE MODIFICA TIPOLOGIA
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

    <div class="modal fade" id="nuovaIva" tabindex="-1" aria-labelledby="nuovaIvaLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="nuovaIvaLabel">Nuovo IVA</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/nuova-iva">
                    <?php wp_nonce_field('nuova_iva_action', 'nuova_iva_nonce'); ?>
                    <div class="modal-body">
                        <div class="row">
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaIvaTit'>Nome</label>
                                <input type='text' name='nuovaIvaTit' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaIvaDescr'>Descrizione</label>
                                <input type='text' name='nuovaIvaDescr' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaIvaPerc'>Aliquota</label>
                                <div class="d-flex justify-content-start align-items-center">
                                    <input type='number' style='width:100px' name='nuovaIvaPerc' class='form-control me-2' value=''>
                                    %
                                </div>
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

    <div class="modal fade" id="eliminaIva" tabindex="-1" aria-labelledby="eliminaIvaLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="eliminaIvaLabel">Elimina IVA</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/elimina-iva">
                    <?php wp_nonce_field('elimina_iva_action', 'elimina_iva_nonce'); ?>
                    <div class="modal-body">
                        <div class="row">
                            <div class='mb-3 col-12'>
                            <h4>Sei sicuro di voler eliminare l'IVA' <strong><span id="eliminaIvaTit"></span></strong></h4>
                            <input type='text' name='eliminaIvaId' id='eliminaIvaId' class='form-control d-noneNO' value='' readonly>
                            <input type='text' name='eliminaIvaTitV' id='eliminaIvaTitV' class='form-control d-noneNO' value='' readonly>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                        <button type="submit" class="btn btn-rosso">Elimina</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php 
} else { 
    get_template_part('pagina-riservata');
 } ?>

<?php get_footer('vuoto');?>