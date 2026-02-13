<?php
/*Template name: elenco gruppi*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

    ?>
        
    <!-- <div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem"> -->
    <div class="wrap pt-0 pt-md-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 d-flex justify-content-start align-items-center py-3">
                    <h1 class="mb-0"><strong>Gruppi</strong></h1>
                    <button class='ms-auto bottoncino-verde' data-bs-toggle='modal' data-bs-target='#nuovoGruppo'><i class='ph-bold ph-plus'></i></button>
                </div>
                <div class="col-12">
                    <div class="table-responsive font-14">
                        <table class="table">
                            <thead>
                                <tr id='elenco_gruppi'>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Numero utenti</th>
                                    <th scope="col">Azioni</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $the_queryGruppi = new WP_Query( array( 'post_type' => 'gruppi', 'post_status' => 'publish') );
                                if ( $the_queryGruppi->have_posts() ) {
                                    while ( $the_queryGruppi->have_posts() ) {
                                        $the_queryGruppi->the_post();
                                        $gruppoId = get_the_ID();
                                        $gruppoTit = get_the_title();
                                        $gruppoElencoUser = get_post_meta($post->ID, 'gruppoElencoUser', true);
                                        // echo "$gruppoElencoUser<br>";
                                        $gruppoElencoUserArray = explode(",",$gruppoElencoUser);
                                        $gruppoElencoUserTot = count($gruppoElencoUserArray);
                                        // echo var_dump($gruppoElencoUserArray);
                                        if ($gruppoElencoUserArray[0] =="") {
                                            $userTot="<em>nessun utente per questo gruppo</em>";
                                        } else {
                                            $userTot=$gruppoElencoUserTot;
                                        }
                                        
                                        echo "<tr id='gruppo_$gruppoId' class='bg-light'>";
                                            echo "<td><span class='gruppoTit'>$gruppoTit</span></td>";
                                            echo "<td><span class='gruppoNumUtenti'>$userTot</span></td>";
                                            echo "<td>";
                                                echo "<div class='d-flex'>";
                                                    echo "<button onclick='jQuery(\"#eliminaGruppoId\").val($gruppoId);jQuery(\"#eliminaGruppoTit\").text(\"$gruppoTit\");jQuery(\"#eliminaGruppoTitV\").val(\"$gruppoTit\")' data-bs-toggle='modal' data-bs-target='#eliminaGruppo' class='bottoncino-rosso mx-2'><i class='ph-bold ph-trash'></i></button>";
                                                    echo "<a href='".home_url()."/vedi-gruppo?grp=$gruppoId' class='bottoncino-arancione mx-2'><i class='ph-bold ph-pencil'></i></a>";
                                                echo "</div>";
                                            echo "</td>";
                                        echo "</tr>";
                                    }
                                }
                                wp_reset_postdata();
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="nuovoGruppo" tabindex="-1" aria-labelledby="nuovoGruppoLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="nuovoGruppoLabel">Nuovo gruppo</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/nuovo-gruppo">
                    <div class="modal-body">
                        <div class="row">
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoGruppoTit'>Nome</label>
                                <input type='text' name='nuovoGruppoTit' class='form-control' value=''>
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

    <div class="modal fade" id="eliminaGruppo" tabindex="-1" aria-labelledby="eliminaGruppoLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="eliminaGruppoLabel">Elimina gruppo</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/elimina-gruppo">
                    <div class="modal-body">
                        <div class="row">
                            <div class='mb-3 col-12'>
                            <h4>Sei sicuro di voler eliminare il gruppo <strong><span id="eliminaGruppoTit"></span></strong></h4>
                            <input type='text' name='eliminaGruppoId' id='eliminaGruppoId' class='form-control d-none' value='' readonly>
                            <input type='text' name='eliminaGruppoTitV' id='eliminaGruppoTitV' class='form-control d-none' value='' readonly>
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

    <?php } else { 
    get_template_part('pagina-riservata');
} ?>

<?php get_footer('vuoto');?>