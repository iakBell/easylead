<?php
/*Template name: elenco categorie*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

    if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { ?>
        
    <!-- <div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem"> -->
    <div class="wrap pt-0 pt-md-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 d-flex justify-content-start align-items-center py-3">
                    <h1 class="mb-0"><strong>Categorie</strong></h1>
                    <button class='ms-auto bottoncino-verde' data-bs-toggle='modal' data-bs-target='#nuovaCategoria'><i class='ph ph-plus'></i></button>
                </div>
                <div class="col-12">
                    <div class="table-responsive font-14">
                        <table class="table">
                            <thead>
                                <tr id='elenco_fornitori'>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Azioni</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                $the_queryKategorie = new WP_Query( array( 'post_type' => 'kategorie', 'post_status' => 'publish') );
                                if ( $the_queryKategorie->have_posts() ) {
                                    while ( $the_queryKategorie->have_posts() ) {
                                        $the_queryKategorie->the_post();
                                        $kategoriaId = get_the_ID();
                                        $kategoriaTit = get_the_title();         
                                        echo "<tr id='kategoria_$kategoriaId' class='bg-light'>";
                                            echo "<td><span class='kategoriaTit'>$kategoriaTit</span></td>";
                                            echo "<td>";
                                                echo "<div class='d-flex'>";
                                                echo "<button onclick='jQuery(\"#kategoriaModifica_$kategoriaId\").toggle()' class='bottoncino-arancione mx-2'><i class='ph-fill ph-pencil'></i></button>";
                                                    echo "<button onclick='jQuery(\"#eliminaKategoriaId\").val($kategoriaId);jQuery(\"#eliminaKategoriaTitV\").val(\"$kategoriaTit\");jQuery(\"#eliminaKategoriaTit\").text(\"$kategoriaTit\")' data-bs-toggle='modal' data-bs-target='#eliminaCategoria' class='bottoncino-rosso mx-2'><i class='ph ph-trash'></i></button>";
                                                echo "</div>";
                                            echo "</td>";
                                        echo "</tr>";
                                        // INIZIO MODIFICA KATEGORIA
                                        echo "<tr id='kategoriaModifica_$kategoriaId' style='display:none'>";
                                        echo "<td colspan='2'>";
                                        echo "<form method='POST' action='".home_url()."/modifica-categoria' class=' bg-ev-giallo px-3 font-14'>";
                                        wp_nonce_field('modifica_categoria_action', 'modifica_categoria_nonce');
                                        echo "<div class='row'>";
                                        echo "<div class='col-12'>";
                                        echo "<input type='text' name='kategoriaId' value='$kategoriaId' readonly class='form-control d-none'>";
                                        echo "</div>";
                                        echo "<h4 class='my-3 col-12'>MODIFICA CATEGORIA</h4>";
                                        echo "<div class='mb-3 col-12 col-md-6'>";
                                        echo "<label for='kategoriaTit'>Nome</label>";
                                        echo "<input type='text' name='kategoriaTit' class='form-control font-14' value='$kategoriaTit'>";
                                        echo "</div>";
                                        echo "<div class='my-3 col-12 d-flex justify-content-center align-items-center'>";
                                        echo "<button type='button' class='btn btn-grigio mx-3' data-bs-dismiss='modal'>Annulla</button>";
                                        echo "<button type='submit' class='btn btn-verde mx-3'>Registra</button>";
                                        echo "</div>";
                                        echo "</div>";
                                        echo "</form>";
                                        echo "</td>";
                                        echo "</tr>";
                                        // FINE MODIFICA KATEGORIA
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

    <div class="modal fade" id="nuovaCategoria" tabindex="-1" aria-labelledby="nuovaCategoriaLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="nuovaCategoriaLabel">Nuova categoria</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/nuova-categoria">
                    <?php wp_nonce_field('nuova_categoria_action', 'nuova_categoria_nonce'); ?>
                    <div class="modal-body">
                        <div class="row">
                            <div class='mb-3 col-12 col-md-6'>
                                <label for='nuovaKategoriaTit'>Nome</label>
                                <input type='text' name='nuovaKategoriaTit' class='form-control font-14' value=''>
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

    <div class="modal fade" id="eliminaCategoria" tabindex="-1" aria-labelledby="eliminaCategoriaLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="eliminaCategoriaLabel">Elimina categoria</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/elimina-categoria">
                    <?php wp_nonce_field('elimina_categoria_action', 'elimina_categoria_nonce'); ?>
                    <div class="modal-body">
                        <div class="row">
                            <div class='mb-3 col-12'>
                            <h4>Sei sicuro di voler eliminare la categoria <strong><span id="eliminaKategoriaTit"></span></strong></h4>
                            <input type='text' name='eliminaKategoriaId' id='eliminaKategoriaId' class='form-control d-none' value='' readonly>
                            <input type='text' name='eliminaKategoriaTitV' id='eliminaKategoriaTitV' class='form-control d-none' value='' readonly>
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