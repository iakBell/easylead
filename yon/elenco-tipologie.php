<?php
/*Template name: elenco tipologie*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

    if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { 
        $katArrayId = [];
        $katArrayTit = [];
        $the_queryKategorie = new WP_Query( array( 'post_type' => 'kategorie', 'post_status' => 'publish') );
        if ( $the_queryKategorie->have_posts() ) {
            while ( $the_queryKategorie->have_posts() ) {
                $the_queryKategorie->the_post();
                $kategoriaId = get_the_ID();
                $kategoriaTit = get_the_title();
                $katArrayId []=$kategoriaId;
                $katArrayTit [] = $kategoriaTit;
            }
        }
        $katArrayIdTot = count($katArrayId);
    ?>
        
    <!-- <div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem"> -->
    <div class="wrap pt-0 pt-md-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 d-flex justify-content-start align-items-center py-3">
                    <h1 class="mb-0"><strong>Tipologie</strong></h1>
                    <button class='ms-auto bottoncino-verde' data-bs-toggle='modal' data-bs-target='#nuovaTipologia'><i class='ph ph-plus'></i></button>
                </div>
                <div class="col-12">
                    <div class="table-responsive font-14">
                        <table class="table">
                            <thead>
                                <tr id='elenco_fornitori'>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Visibilità</th>
                                    <th scope="col">Categoria</th>
                                    <th scope="col">Azioni</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                $the_queryTip = new WP_Query( array( 'post_type' => 'tipologie', 'post_status' => 'publish') );
                                if ( $the_queryTip->have_posts() ) {
                                    while ( $the_queryTip->have_posts() ) {
                                        $the_queryTip->the_post();
                                        $tipologiaId = get_the_ID();
                                        $tipologiaTit = get_the_title();
                                        $tipologiaVisibile = get_post_meta($post->ID, 'tipologiaVisibile', true);
                                        $tipologiaKategoriaRif = get_post_meta($post->ID, 'tipologiaKategoriaRif', true);
                                        $katIndex="";
                                        for ($k=0;$k<$katArrayIdTot;$k++) {
                                            if ($tipologiaKategoriaRif==$katArrayId[$k]) {
                                                $katIndex=$k;
                                            }
                                        }
                                        // echo "------------------------$katArrayTit[$katIndex]";
                                        echo "<tr id='tipologia_$tipologiaId' class='bg-light'>";
                                            echo "<td><span class='tipologiaTit'>$tipologiaTit</span></td>";
                                            echo "<td><span class='tipologiaVisibile'>$tipologiaVisibile</span></td>";
                                            echo "<td><span class='tipologiaKategoriaRif'>$katArrayTit[$katIndex]</span></td>";
                                            echo "<td>";
                                                echo "<div class='d-flex'>";
                                                    echo "<button onclick='jQuery(\"#eliminaTipologiaId\").val($tipologiaId);jQuery(\"#eliminaTipologiaTitV\").val(\"$tipologiaTit\");jQuery(\"#eliminaTipologiaTit\").text(\"$tipologiaTit\")' data-bs-toggle='modal' data-bs-target='#eliminaTipologia' class='bottoncino-rosso mx-2'><i class='ph ph-trash'></i></button>";
                                                    echo "<button onclick='jQuery(\"#tipologiaModifica_$tipologiaId\").toggle()' class='bottoncino-arancione mx-2'><i class='ph-fill ph-pencil'></i></button>";
                                                echo "</div>";
                                            echo "</td>";
                                        echo "</tr>";
                                        // INIZIO MODIFICA TIPOLOGIA
                                        echo "<tr id='tipologiaModifica_$tipologiaId' style='display:none'>";
                                        echo "<td colspan='4'>";
                                        echo "<form method='POST' action='".home_url()."/modifica-tipologia' class=' bg-ev-giallo px-3'>";
                                        wp_nonce_field('modifica_tipologia_action', 'modifica_tipologia_nonce');
                                        echo "<div class='row'>";
                                        echo "<div class='col-12'>";
                                        echo "<input type='text' name='tipologiaId' value='$tipologiaId' readonly class='form-control d-none'>";
                                        echo "</div>";
                                        echo "<h4 class='my-3 col-12'>MODIFICA TIPOLOGIA</h4>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modTipologiaTit'>Nome</label>";
                                        echo "<input type='text' name='modTipologiaTit' class='form-control' value='$tipologiaTit'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modTipologiaVisibile'>Visibilità</label>";
                                        echo "<select name='modTipologiaVisibile' class='form-select'>";
                                        if ($tipologiaVisibile=="si") {
                                            echo "<option value='si' selected>Sì</option>";
                                            echo "<option value='no'>No</option>";
                                        } else {
                                            echo "<option value='no' selected>No</option>";
                                            echo "<option value='si'>Sì</option>";
                                        }
                                        echo "</select>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modTipologiaKategoriaRif'>Categoria</label>";
                                        echo "<select name='modTipologiaKategoriaRif' class='form-select'>";
                                        for ($k=0;$k<$katArrayIdTot;$k++) {
                                            if ($tipologiaKategoriaRif==$katArrayId[$k]) {
                                                echo "<option value='$katArrayId[$k]' selected>$katArrayTit[$k]</option>";
                                            } else {
                                                echo "<option value='$katArrayId[$k]'>$katArrayTit[$k]</option>";
                                            }
                                        }
                                        echo "</select>";
                                        echo "</div>";
                                        echo "<div class='my-3 col-12 d-flex justify-content-center align-items-center'>";
                                        echo "<button type='button' class='btn btn-grigio mx-3' onclick='jQuery(\"#tipologiaModifica_$tipologiaId\").toggle()'>Annulla</button>";
                                        echo "<button type='submit' class='btn btn-verde mx-3'>Registra</button>";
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

    <div class="modal fade" id="nuovaTipologia" tabindex="-1" aria-labelledby="nuovaTipologiaLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="nuovaTipologiaLabel">Nuovo tipologia</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/nuova-tipologia">
                    <?php wp_nonce_field('nuova_tipologia_action', 'nuova_tipologia_nonce'); ?>
                    <div class="modal-body">
                        <div class="row">
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaTipologiaTit'>Nome</label>
                                <input type='text' name='nuovaTipologiaTit' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaTipologiaVisibile'>Visibile</label>
                                <select name='nuovaTipologiaVisibile' class='form-select'>
                                    <option value='si'>Sì</option>
                                    <option value='no'>No</option>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaTipologiaKategoriaRif'>Categoria</label>
                                <select name='nuovaTipologiaKategoriaRif' class='form-select'>
                                    <option value="0">Scegli categoria...</option>
                                    <?php 
                                    for ($k=0;$k<$katArrayIdTot;$k++) {    
                                        echo "<option value='$katArrayId[$k]'>$katArrayTit[$k]</option>";
                                    }
                                    ?>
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

    <div class="modal fade" id="eliminaTipologia" tabindex="-1" aria-labelledby="eliminaTipologiaLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="eliminaTipologiaLabel">Elimina tipologia</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/elimina-tipologia">
                    <?php wp_nonce_field('elimina_tipologia_action', 'elimina_tipologia_nonce'); ?>
                    <div class="modal-body">
                        <div class="row">
                            <div class='mb-3 col-12'>
                            <h4>Sei sicuro di voler eliminare la tipologia <strong><span id="eliminaTipologiaTit"></span></strong></h4>
                            <input type='text' name='eliminaTipologiaId' id='eliminaTipologiaId' class='form-control d-none' value='' readonly>
                            <input type='text' name='eliminaTipologiaTitV' id='eliminaTipologiaTitV' class='form-control d-none' value='' readonly>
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

    <?php }
} else {
    get_template_part('pagina-riservata');
 } ?>

<?php get_footer('vuoto');?>