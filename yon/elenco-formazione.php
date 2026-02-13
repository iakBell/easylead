<?php
/*Template name: elenco formazione*/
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
    <div class="wrap pt-0 pt-md-4 position-relative">
        <div class="position-absolute px-3 pb-2 text-center top-0 start-50 translate-middle-x"><a href="<?php echo home_url(); ?>/guida/#gestioneFormazione" target="_blank" class="btn font-14 font-400 btn-comincia">Comincia da qui</a></div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 d-flex justify-content-start align-items-center py-3">
                    <h1 class="mb-0"><strong>Formazione</strong></h1>
                    <button class='ms-auto bottoncino-verde' data-bs-toggle='modal' data-bs-target='#nuovaFormaz'><i class='ph-bold ph-plus'></i></button>
                </div>
                <div class="col-12">
                    <div class="table-responsive font-14">
                        <table class="table">
                            <thead>
                                <tr id='elenco_formazione'>
                                    <th scope="col">Titolo</th>
                                    <th scope="col">Cliente</th>
                                    <th scope="col">Azioni</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $the_queryFormazione = new WP_Query( array( 'post_type' => 'formazione', 'post_status' => 'publish') );
                                if ( $the_queryFormazione->have_posts() ) {
                                    while ( $the_queryFormazione->have_posts() ) {
                                        $the_queryFormazione->the_post();
                                        $formazId = get_the_ID();
                                        $formazTit = get_the_title();
                                        $formazIdCli = get_post_meta($post->ID, 'formazIdCli', true);
                                        $formazElencoCollaboratori = get_post_meta($post->ID, 'formazElencoCollaboratori', true);
                                        //PACCHETTI
                                        $formazElencoNomePack = get_post_meta($post->ID, 'formazElencoNomePack', true);
                                        $formazElencoSecPack = get_post_meta($post->ID, 'formazElencoSecPack', true);
                                        $formazElencoScadPack = get_post_meta($post->ID, 'formazElencoScadPack', true);
                                        //SESSIONI
                                        $formazSessElencoIdColl = get_post_meta($post->ID, 'formazSessElencoIdColl', true);
                                        $formazSessElencoNomiPack = get_post_meta($post->ID, 'formazSessElencoNomiPack', true);
                                        $formazSessElencoDataOraInizio = get_post_meta($post->ID, 'formazSessElencoDataOraInizio', true);
                                        $formazSessElencoSecCons = get_post_meta($post->ID, 'formazSessElencoSecCons', true);
                                        
                                        echo "<tr id='formazione_$formazId' class='bg-light'>";
                                        echo "<td>";
                                        echo "<span class='formazTit'>$formazTit</span>";
                                        echo "</td>";
                                        echo "<td>";

                                            $the_queryKliente = new WP_Query( array( 'post_type' => 'klienti', 'page_id' => $formazIdCli) );
                                            if ( $the_queryKliente->have_posts() && !empty($formazIdCli) ) {
                                                while ( $the_queryKliente->have_posts() ) {
                                                    $the_queryKliente->the_post();
                                                    $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                                                    if ( $kliTipo === 'azienda' ) {
                                                        $klienteDisplay = get_post_meta($post->ID, 'kliAziendaNome', true);
                                                        if ( $klienteDisplay === '' ) {
                                                            $klienteDisplay = get_the_title();
                                                        }
                                                    } else {
                                                        $klienteDisplay = get_the_title();
                                                    }
                                                    echo "<a href='".home_url()."/cliente?k=".esc_attr($formazIdCli)."' class='formazCli'>".esc_html($klienteDisplay)."</a>";
                                                }
                                            } else {
                                                echo "<span class='formazCli'><em>Cliente non trovato</em></span>";
                                            }
                                            echo "</td>";
                                            echo "<td>";
                                                echo "<div class='d-flex'>";
                                                echo "<a href='".home_url()."/vedi-formazione?frm=$formazId' class='bottoncino-arancione mx-2'><i class='ph ph-pencil'></i></a>";
                                                    echo "<button onclick='jQuery(\"#eliminaFormazId\").val($formazId);jQuery(\"#eliminaFormazTit\").text(\"$formazTit\");jQuery(\"#eliminaFormazTitV\").val(\"$formazTit\")' data-bs-toggle='modal' data-bs-target='#eliminaFormaz' class='bottoncino-rosso mx-2'><i class='ph ph-trash'></i></button>";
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

    <div class="modal fade" id="nuovaFormaz" tabindex="-1" aria-labelledby="nuovaFormazLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="nuovaFormazLabel">Nuova istanza di formazione</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/nuova-formazione">
                    <div class="modal-body">
                        <div class="row">
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaFormazTit'>Nome</label>
                                <input type='text' name='nuovaFormazTit' class='form-control' value=''>
                            </div>                            
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaFormazIdCli'>Cliente</label>
                                <select type='text' name='nuovaFormazIdCli' class='form-select'>
                                    <option>Scegli cliente...</option>
                                    <?php
                                    $the_queryKlienti = new WP_Query( array( 'post_type' => 'klienti', 'post_status' => 'publish') );
                                    if ( $the_queryKlienti->have_posts() ) {
                                        while ( $the_queryKlienti->have_posts() ) {
                                            $the_queryKlienti->the_post();
                                            $klientiId = get_the_ID();
                                            $klientiTit = get_the_title();
                                            echo "<option value='$klientiId'>$klientiTit</option>";
                                        }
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

    <div class="modal fade" id="eliminaFormaz" tabindex="-1" aria-labelledby="eliminaFormazLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="eliminaFormazLabel">Elimina istanza di formazione</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/elimina-formazione">
                    <div class="modal-body">
                        <div class="row">
                            <div class='mb-3 col-12'>
                            <h4>Sei sicuro di voler eliminare l'istanza di formazione <strong><span id="eliminaFormazTit"></span></strong></h4>
                            <input type='text' name='eliminaFormazId' id='eliminaFormazId' class='form-control d-none' value='' readonly>
                            <input type='text' name='eliminaFormazTitV' id='eliminaFormazTitV' class='form-control d-none' value='' readonly>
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