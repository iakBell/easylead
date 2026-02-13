<?php
/*Template name: elenco corsisti*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

    if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { 
        //creo elenco corsi
        $formazArrayId = [];
        $formazArrayTit = [];
        $the_queryFormaz = new WP_Query( array( 'post_type' => 'formazione', 'post_status' => 'publish') );
        if ( $the_queryFormaz->have_posts() ) {
            while ( $the_queryFormaz->have_posts() ) {
                $the_queryFormaz->the_post();
                $formazId = get_the_ID();
                $formazTit = get_the_title();
                $formazArrayId [] = $formazId;
                $formazArrayTit []=$formazTit;
            }
        }
        wp_reset_postdata();
        $formazArrayIdTot = count($formazArrayId);
        //creo elenco klienti
        $elencoKlientiId = [];
        $elencoKlientiTit = [];
        $the_queryModKliente = new WP_Query( array( 'post_type' => 'klienti', 'post_status' => 'publish') );
        if ( $the_queryModKliente->have_posts() ) {
            while ( $the_queryModKliente->have_posts() ) {
                $the_queryModKliente->the_post();
                $klienteModId = get_the_ID();
                $klienteModTit = get_the_title();
                $elencoKlientiId [] = $klienteModId;
                $elencoKlientiTit [] = $klienteModTit;
                
            }
        }
        $elencoKlientiIdTot = count($elencoKlientiId);
        wp_reset_postdata();
        // echo var_dump($elencoKlientiId);
        // echo var_dump($elencoKlientiTit);
    ?>
        
    <!-- <div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem"> -->
    <div class="wrap pt-0 pt-md-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 d-flex justify-content-start align-items-center py-3">
                    <h1 class="mb-0"><strong>Corsisti</strong></h1>
                    <button class='ms-auto bottoncino-verde' data-bs-toggle='modal' data-bs-target='#nuovaCorsista'><i class='ph ph-plus'></i></button>
                </div>
                <!-- INIZIO FILTRI DA ADATTARE -->
            <div id="filtri" class="col-12 py-4">
                <div class="mx-2 mb-3 border-bottom d-flex justify-content-start align-items-center flex-wrap font-14">
                    <i class="ph ph-magnifying-glass me-3 font-20 mb-3"></i>
                    <div class="me-3 mb-3">
                        <input onkeyup="cercaCerca(this,'.corsista','.corsistaNome')" name="stringNome" class="form-control font-14" placeholder="Nome..." type="text" style="width:120px">
                    </div>
                    <div class="me-3 mb-3">
                        <input name="stringCognome" type="text" class="form-control font-14" onkeyup="cercaCerca(this,'.corsista','.corsistaCognome')" placeholder="Cognome..." style="width:240px">
                    </div>
                    <div class="me-3 mb-3">
                        <input name="stringEmail" type="text" class="form-control font-14" onkeyup="cercaCerca(this,'.corsista','.corsistaEmail')" placeholder="Email..." style="width:240px">
                    </div>
                    <div class="me-3 mb-3">
                        <input name="stringTelefono" type="text" class="form-control font-14" onkeyup="cercaCerca(this,'.corsista','.corsistaTelefono')" placeholder="Telefono..." style="width:240px">
                    </div>
                    <div class="me-3 mb-3">
                        <select name='elencoKlienti' class="form-select font-14" onchange="cercaCerca(this,'.corsista','.corsistaKli')">
                            <option value="">Scegli azienda...</option>
                            <?php for ($kli=0;$kli <$elencoKlientiIdTot; $kli++) {
                                echo "<option value='$elencoKlientiTit[$kli]'>$elencoKlientiTit[$kli]</option>";
                            } ?>
                        </select>
                    </div>
                    <div class="me-3 mb-3">
                        <select name="elencoCorsi" class="form-select font-14" onchange="cercaCerca(this,'.corsista','.corsistaElencoCorsi')">
                            <option value="">Scegli corso...</option>
                            <?php for ($cors=0;$cors <$formazArrayIdTot; $cors++) {
                                echo "<option value='$formazArrayTit[$cors]'>$formazArrayTit[$cors]</option>";
                            } ?>
                        </select>
                    </div>
                    <button title="azzera tutti i filtri" onclick="resetFiltriCorsista()" type="button" class="ms-3 mb-3 bottoncino-arancione" ><i class="ph-bold ph-arrows-clockwise"></i></button>
                </div>
            </div>
            <!-- FINE FILTRI -->
                <div class="col-12">
                    <div class="table-responsive font-14">
                        <table class="table">
                            <thead>
                                <tr id='elenco_fornitori'>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Cognome</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Telefono</th>
                                    <th scope="col">Azienda</th>
                                    <th scope="col">Corsi</th>
                                    <th scope="col">Azioni</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                $the_queryCorsisti = new WP_Query( array( 'post_type' => 'corsisti', 'post_status' => 'publish') );
                                if ( $the_queryCorsisti->have_posts() ) {
                                    while ( $the_queryCorsisti->have_posts() ) {
                                        $the_queryCorsisti->the_post();
                                        $corsistaId = get_the_ID();
                                        $corsistaTit = get_the_title();
                                        $corsistaNome = get_post_meta($post->ID, 'corsistaNome', true);
                                        $corsistaCognome = get_post_meta($post->ID, 'corsistaCognome', true);
                                        $corsistaEmail = get_post_meta($post->ID, 'corsistaEmail', true);
                                        $corsistaTelefono = get_post_meta($post->ID, 'corsistaTelefono', true);
                                        $corsistaKli = get_post_meta($post->ID, 'corsistaKli', true);
                                        $corsistaElencoIDCorsi = get_post_meta($post->ID, 'corsistaElencoIDCorsi', true);
                                        $corsistaElencoIDCorsiArray = explode("|", $corsistaElencoIDCorsi);
                                        $corsistaElencoIDCorsiArrayTot = count($corsistaElencoIDCorsiArray);
                                        $corsistaElencoVoti = get_post_meta($post->ID, 'corsistaElencoVoti', true);
                                        $corsistaElencoVotiArray = explode("|", $corsistaElencoVoti);
                                        $elencoCorsi = "";
                                        for ($i=0;$i<$corsistaElencoIDCorsiArrayTot;$i++) {
                                            for ($c=0;$c<$formazArrayIdTot;$c++) {
                                                if ($corsistaElencoIDCorsiArray[$i]==$formazArrayId[$c]) {
                                                    $elencoCorsi .= "<a href='".home_url()."/vedi-formazione?frm=$formazArrayId[$c]'>$formazArrayTit[$c]</a><br>";
                                                }
                                            }    
                                        }
                                        $the_queryKliente = new WP_Query( array( 'post_type' => 'klienti', 'post_status' => 'publish', 'p' => $corsistaKli ) );
                                        if ( $the_queryKliente->have_posts() ) {
                                            while ( $the_queryKliente->have_posts() ) {
                                                $the_queryKliente->the_post();
                                                $klienteTit = get_the_title();
                                                $klienteCorsista = "<a href='".home_url()."/cliente?k=$corsistaKli'>$klienteTit</a>";
                                            }
                                        }
                                        echo "<tr id='corsista_$corsistaId' class='corsista bg-light'>";
                                            echo "<td><span class='corsistaNome'>$corsistaNome</span></td>";
                                            echo "<td><span class='corsistaCognome'>$corsistaCognome</span></td>";
                                            echo "<td><span class='corsistaEmail'><a href='mailto:$corsistaEmail'>$corsistaEmail</a></span></td>";
                                            echo "<td><span class='corsistaTelefono'><a href='tel:$corsistaTelefono'>$corsistaTelefono</a></span></td>";
                                            echo "<td><span class='corsistaKli'>$klienteCorsista</span></td>";
                                            echo "<td><span class='corsistaElencoCorsi'>$elencoCorsi</span></td>";
                                            echo "<td>";
                                                echo "<div class='d-flex'>";
                                                echo "<button onclick='jQuery(\"#corsistaModifica_$corsistaId\").toggle()' class='bottoncino-arancione mx-2'><i class='ph ph-pencil'></i></button>";
                                                if (!$corsistaElencoIDCorsi || $corsistaElencoIDCorsi=="" || $corsistaElencoIDCorsi=="null") {
                                                        echo "<button onclick='jQuery(\"#eliminaCorsistaId\").val($corsistaId);jQuery(\"#eliminaCorsistaTitV\").val(\"$corsistaTit\");jQuery(\"#eliminaCorsistaTit\").text(\"$corsistaTit\")' data-bs-toggle='modal' data-bs-target='#eliminaCorsista' class='bottoncino-rosso mx-2'><i class='ph ph-trash'></i></button>";
                                                    }
                                                echo "</div>";
                                            echo "</td>";
                                        echo "</tr>";
                                        // INIZIO MODIFICA TIPOLOGIA
                                        echo "<tr id='corsistaModifica_$corsistaId' style='display:none'>";
                                        echo "<td colspan='7'>";
                                        echo "<form method='POST' action='".home_url()."/modifica-corsista' class=' bg-ev-giallo px-3'>";
                                        wp_nonce_field('modifica_corsista_action', '_wpnonce');
                                        echo "<div class='row'>";
                                        echo "<div class='col-12'>";
                                        echo "<input type='text' name='corsistaId' value='$corsistaId' readonly class='form-control d-none'>";
                                        echo "</div>";
                                        echo "<h4 class='my-3 col-12'>MODIFICA CORSISTA</h4>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modCorsistaNome'>Nome</label>";
                                        echo "<input type='text' name='modCorsistaNome' class='form-control' value='$corsistaNome'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modCorsistaCognome'>Cognome</label>";
                                        echo "<input type='text' name='modCorsistaCognome' class='form-control' value='$corsistaCognome'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modCorsistaEmail'>Email</label>";
                                        echo "<input type='text' name='modCorsistaEmail' class='form-control' value='$corsistaEmail'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modCorsistaTelefono'>Telefono</label>";
                                        echo "<input type='text' name='modCorsistaTelefono' class='form-control' value='$corsistaTelefono'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modCorsistaKli'>Azienda</label>";
                                        echo "<select name='modCorsistaKli' class='form-select'>";
                                        echo "<option value='0'>Scegli azienda...</option>";
                                        for ($k=0;$k<$elencoKlientiIdTot;$k++) {
                                            if ($corsistaKli==$elencoKlientiId[$k]) {
                                                echo "<option value='$elencoKlientiId[$k]' selected>$elencoKlientiTit[$k]</option>";
                                            } else {
                                                echo "<option value='$elencoKlientiId[$k]'>$elencoKlientiTit[$k]</option>";
                                            }
                                        }
                                        unset($k);
                                        echo "</select>";
                                        echo "</div>";
                                        echo "<div class='my-3 col-12 d-flex justify-content-center align-items-center'>";
                                        echo "<button type='button' class='btn btn-grigio mx-3'>Annulla</button>";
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

    <div class="modal fade" id="nuovaCorsista" tabindex="-1" aria-labelledby="nuovaCorsistaLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="nuovaCorsistaLabel">Nuovo corsista</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/nuovo-corsista">
                    <?php wp_nonce_field('nuovo_corsista_action', '_wpnonce'); ?>
                    <div class="modal-body">
                        <div class="row">
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoCorsistaNome'>Nome</label>
                                <input type='text' name='nuovoCorsistaNome' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoCorsistaCognome'>Cognome</label>
                                <input type='text' name='nuovoCorsistaCognome' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoCorsistaEmail'>Email</label>
                                <input type='text' name='nuovoCorsistaEmail' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoCorsistaTelefono'>Telefono</label>
                                <input type='text' name='nuovoCorsistaTelefono' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoCorsistaKli'>Azienda</label>
                                <select name='nuovoCorsistaKli' class='form-select'>
                                    <option value='0'>Scegli azienda...</option>
                                    <?php
                                    for ($k=0;$k<$elencoKlientiIdTot;$k++) {    
                                        echo "<option value='$elencoKlientiId[$k]'>$elencoKlientiTit[$k]</option>";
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

    <div class="modal fade" id="eliminaCorsista" tabindex="-1" aria-labelledby="eliminaCorsistaLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="eliminaCorsistaLabel">Elimina corsista</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/elimina-corsista">
                    <?php wp_nonce_field('elimina_corsista_action', 'elimina_corsista_nonce'); ?>
                    <div class="modal-body">
                        <div class="row">
                            <div class='mb-3 col-12'>
                            <h4>Sei sicuro di voler eliminare il corsista <strong><span id="eliminaCorsistaTit"></span></strong></h4>
                            <input type='text' name='eliminaCorsistaId' id='eliminaCorsistaId' class='form-control d-none' value='' readonly>
                            <input type='text' name='eliminaCorsistaTitV' id='eliminaCorsistaTitV' class='form-control d-none' value='' readonly>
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