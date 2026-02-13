<?php
/*Template name: elenco fornitori*/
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
                    <h1 class="mb-0"><strong>Fornitori</strong></h1>
                    <button class='ms-auto bottoncino-verde' data-bs-toggle='modal' data-bs-target='#fornitoreNuovo'><i class='ph ph-plus'></i></button>
                </div>
                <div id="filtraContatti" class="col-12 d-flex justify-content-start align-items-center mb-3">
                    <i class="ph-bold ph-magnifying-glass font-20 me-3"></i>
                    <input onkeyup="cercaCerca(this,'.rowFornitore','.fornNome')" name="cercaContattoNome" class="form-control font-14" placeholder="nome..." type="text" style="width:320px">
                    <input onkeyup="cercaCerca(this,'.rowFornitore','.fornCFIVA')" name="cercaContattoIVA" class="form-control font-14 ms-3" placeholder="CF o P.IVA..." type="text" style="width:320px">
                    <input onkeyup="cercaCerca(this,'.rowFornitore','.fornCodPEC')" name="cercaContattoIVA" class="form-control font-14 ms-3" placeholder="CodDest/PEC..." type="text" style="width:320px">
                    <select onchange="cercaCerca(this,'.rowFornitore','.kliTipo')" name="cercaContattoTipo" class="form-select font-14 ms-3" style="width:200px">
                        <option value="">Scegli tipologia...</option>
                        <option value="privato">Privato</option>
                        <option value="azienda">Azienda</option>
                    </select>
                </div>
                <div class="col-12">
                    <div class="table-responsive font-14">
                        <table class="table">
                            <thead>
                                <tr id='elenco_fornitori'>
                                    <th scope="col">Rag. Sociale</th>
                                    <th scope="col">CF/P.IVA</th>
                                    <th scope="col">Cod. Dest./PEC</th>
                                    <th scope="col">Settore</th>
                                    <th scope="col">Referente</th>
                                    <th scope="col">Listini</th>
                                    <th scope="col">Azioni</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                $the_queryFornitori = new WP_Query( array( 'post_type' => 'fornitori', 'post_status' => 'publish', 'meta_query' => array( array('key' => 'fornitoreVisibile', 'value' => 'si'))) );
                                if ( $the_queryFornitori->have_posts() ) {
                                    $indiceFornitori = 1;
                                    while ( $the_queryFornitori->have_posts() ) {
                                        $the_queryFornitori->the_post();
                                        $fornitoreId = get_the_ID();
                                        // $fornitoreRagSoc = get_the_title();
                                        $fornitoreVisibile = get_post_meta($post->ID, 'fornitoreVisibile', true);
                                        // dati fiscali
                                        // $fornitoreRagSoc = get_post_meta($post->ID, 'fornitoreRagSoc', true);
                                        $fornitoreRagSoc = get_the_title();
                                        $fornitoreSettore = get_post_meta($post->ID, 'fornitoreSettore', true);
                                        $fornitorePiva = get_post_meta($post->ID, 'fornitorePiva', true);
                                        $fornitoreCf = get_post_meta($post->ID, 'fornitoreCf', true);
                                        $fornitoreCodiceDest = get_post_meta($post->ID, 'fornitoreCodiceDest', true);
                                        $fornitorePec = get_post_meta($post->ID, 'fornitorePec', true);
                                        // dati referente
                                        $fornitoreNomeRef = get_post_meta($post->ID, 'fornitoreNomeRef', true);
                                        $fornitoreCognomeRef = get_post_meta($post->ID, 'fornitoreCognomeRef', true);
                                        $fornitoreTelRef = get_post_meta($post->ID, 'fornitoreTelRef', true);
                                        $fornitoreEmailRef = get_post_meta($post->ID, 'fornitoreEmailRef', true);
                                        // dati azienda
                                        $fornitoreIndirizzo = get_post_meta($post->ID, 'fornitoreIndirizzo', true);
                                        $fornitoreCap = get_post_meta($post->ID, 'fornitoreCap', true);
                                        $fornitoreCitta = get_post_meta($post->ID, 'fornitoreCitta', true);
                                        $fornitoreProv = get_post_meta($post->ID, 'fornitoreProv', true);
                                        $fornitoreTelefoni = get_post_meta($post->ID, 'fornitoreTelefoni', true);
                                        $fornitoreEmails = get_post_meta($post->ID, 'fornitoreEmails', true);
                                        // $fornitoreListini = get_post_meta($post->ID, 'fornitoreListini', true);//?????
                                        
                                        // INIZIO CARICAMENTO LISTINI 
                                        $the_queryListini = new WP_Query( array( 'post_type' => 'listini', 'post_status' => 'publish', 'meta_key' => 'listinoFornitoreRif', 'meta_value' => $fornitoreId) );
                                        if ( $the_queryListini->have_posts() ) {
                                            $listiniIdArray = array();
                                            $listiniTitArray = array();
                                            while ( $the_queryListini->have_posts() ) {
                                                $the_queryListini->the_post();
                                                $listinoId = get_the_ID();
                                                $listinoTit = get_the_title();
                                                $listiniIdArray [] = $listinoId;
                                                $listiniTitArray [] = $listinoTit;
                                            }
                                            $listiniIdArrayTot = count($listiniIdArray);
                                        }
                                        // FINE CARICAMENTO PREVENTIVI 
                                        // INIZIO SCHEDA CLIENTE
                                        echo "<tr id='fornitore_$fornitoreId' class='bg-light rowFornitore'>";
                                        echo "<td class='fornNome'><span class='fornitoreRagSoc'>$fornitoreRagSoc</span><span class='fornitoreTit d-none'>$fornitoreRagSoc</span></td>";
                                        echo "<td class='fornCFIVA'><span class='fornitorePiva'>$fornitorePiva</span> / <span class='fornitoreCf'>$fornitoreCf</span></td>";
                                        echo "<td class='fornCodPEC'><span class='fornitoreCodiceDest'>$fornitoreCodiceDest</span> / <span class='fornitorePec'>$fornitorePec</span></td>";
                                        echo "<td><span class='fornitoreSettore'>$fornitoreSettore</span></td>";
                                        echo "<td><span class='fornitoreNomeRef'>$fornitoreNomeRef</span> ";
                                        echo "<span class='fornitoreCognomeRef'>$fornitoreCognomeRef</span><br><a href='tel:$fornitoreTelRef' name='$fornitoreTelRef' class='me-3'><i class='ph-bold ph-phone'></i></a><a href='mailto:$fornitoreEmailRef' name='$fornitoreEmailRef' class='me-3'><i class='ph-bold ph-envelope-simple'></i></a>";
                                        echo "<span class='fornitoreTelRef d-none'>$fornitoreTelRef</span>";
                                        echo "<span class='fornitoreEmailRef d-none'>$fornitoreEmailRef</span></td>";
                                            echo "<td>";
                                            echo "<div class='d-flex flex-column'>";
                                            if ($listiniIdArray[0]!="") {
                                                // echo "tot lstn x $fornitoreRagSoc: $listiniIdArrayTot<br>";
                                                for ($l = 0; $l <$listiniIdArrayTot; $l++) {
                                                    echo "<a class='mb-3' href='".home_url()."/listino?lstn=$listiniIdArray[$l]'>$listiniTitArray[$l] <i class='ph ph-pencil'></i></a><br>";
                                                }
                                                unset($l);
                                            } else {
                                                echo "<span class='font-12'><em>Nessun listino</em></span>";
                                            }
                                            echo "</div>";
                                            echo "</td>";
                                            echo "<td>";
                                                echo "<div class='d-flex'>";
                                                    echo "<button onclick='fornitoreElimina($fornitoreId)' class='bottoncino-rosso mx-2 d-none'><i class='ph-bold ph-trash'></i></button>";
                                                    echo "<button onclick='jQuery(\"#fornitoreModifica_$fornitoreId\").toggle()' class='bottoncino-arancione mx-2'><i class='ph-fill ph-pencil'></i></button>";
                                                echo "</div>";
                                            echo "</td>";
                                        echo "</tr>";// FINE SCHEDA FORNITORE
                                        // INIZIO MODIFICA FORNITORE
                                        echo "<tr id='fornitoreModifica_$fornitoreId' style='display:none'>";
                                        echo "<td colspan='7'>";
                                        echo "<form method='POST' action='".home_url()."/modifica-fornitore' class=' bg-ev-giallo px-3'>";// INIZIO MODIFICA FORNITORE
                                        wp_nonce_field('modifica_fornitore_nonce', 'modifica_fornitore_nonce_field');
                                        echo "<div class='row'>";
                                        echo "<div class='col-12'>";
                                        echo "<input type='text' name='fornitoreId' value='$fornitoreId' readonly class='form-control d-none'>";
                                        echo "<input type='text' name='modFornitoreTit' class='form-control d-none' value='$fornitoreRagSoc'>";
                                        echo "</div>";
                                        echo "<h4 class='my-3'>MODIFICA FORNITORE</h4>";
                                        echo "<h4 class=''>Dati fiscali</h4>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modFornitoreVisibile'>Visibilità:</label>";
                                        echo "<select class='form-select' name='modFornitoreVisibile'>";
                                        if ($fornitoreVisibile=="si") {
                                            echo "<option value='si' selected>Visibile</option>";
                                            echo "<option value='no'>Non visibile</option>";
                                        } else {
                                            echo "<option value='si'>Visibile</option>";
                                            echo "<option value='no' selected>Non visibile</option>";
                                        }
                                        echo "</select>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modFornitoreRagSoc'>Ragione sociale</label>";
                                        echo "<input type='text' name='modFornitoreRagSoc' class='form-control' value='$fornitoreRagSoc'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modFornitoreSettore'>Settore</label>";
                                        echo "<input type='text' name='modFornitoreSettore' class='form-control' value='$fornitoreSettore'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modFornitorePiva'>P.IVA</label>";
                                        echo "<input type='text' name='modFornitorePiva' class='form-control' value='$fornitorePiva'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modFornitoreCf'>CF</label>";
                                        echo "<input type='text' name='modFornitoreCf' class='form-control' value='$fornitoreCf'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modFornitoreCodiceDest'>Codice destinatario</label>";
                                        echo "<input type='text' name='modFornitoreCodiceDest' class='form-control' value='$fornitoreCodiceDest'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modFornitorePec'>PEC</label>";
                                        echo "<input type='text' name='modFornitorePec' class='form-control' value='$fornitorePec'>";
                                        echo "</div>";
                                        echo "<h4 class=''>Dati referente</h4>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modFornitoreNomeRef'>Nome</label>";
                                        echo "<input type='text' name='modFornitoreNomeRef' class='form-control' value='$fornitoreNomeRef'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modFornitoreCognomeRef'>Cognome</label>";
                                        echo "<input type='text' name='modFornitoreCognomeRef' class='form-control' value='$fornitoreCognomeRef'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modFornitoreTelRef'>Telefono</label>";
                                        echo "<input type='text' name='modFornitoreTelRef' class='form-control' value='$fornitoreTelRef'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modFornitoreEmailRef'>Email</label>";
                                        echo "<input type='text' name='modFornitoreEmailRef' class='form-control' value='$fornitoreEmailRef'>";
                                        echo "</div>";
                                        echo "<h4 class=''>Dati aziendali</h4>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modFornitoreIndirizzo'>Indirizzo</label>";
                                        echo "<input type='text' name='modFornitoreIndirizzo' class='form-control' value='$fornitoreIndirizzo'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modFornitoreCap'>CAP</label>";
                                        echo "<input type='text' name='modFornitoreCap' class='form-control' value='$fornitoreCap'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modFornitoreCitta'>Città</label>";
                                        echo "<input type='text' name='modFornitoreCitta' class='form-control' value='$fornitoreCitta'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modFornitoreProv'>Provincia</label>";
                                        echo "<input type='text' name='modFornitoreProv' class='form-control' value='$fornitoreProv'>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modFornitoreTelefoni'>Telefoni</label>";
                                        echo "<input type='text' name='modFornitoreTelefoni' class='form-control' value='$fornitoreTelefoni'>";
                                        echo "<div class='form-text'>Separare con un virgola; es: 3331234567,3337654321</div>";
                                        echo "</div>";
                                        echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        echo "<label for='modFornitoreEmails'>Emails</label>";
                                        echo "<input type='text' name='modFornitoreEmails' class='form-control' value='$fornitoreEmails'>";
                                        echo "<div class='form-text'>Separare con un virgola; es: info@dominio.est,nome@dominio.est</div>";
                                        echo "</div>";
                                        // echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                        // echo "<input type='text' name='modFornitoreListini' class='form-control' value='$fornitoreListini'>";
                                        // echo "<label for='modFornitoreListini'>ID dei listini</label>";
                                        // echo "<div class='form-text'>Separare con un virgola; es: 123,456</div>";
                                        // echo "</div>";
                                        echo "<div class='pb-3 col-12 d-flex justify-content-evenly align-items-center border-bottom'>";
                                        echo "<button type='button' onclick='jQuery(\"fornitoreModifica_$fornitoreId\").toggle()' class='btn btn-grigio'>Annulla</button>";
                                        echo "<button type='submit' class='btn btn-verde'>Salva</button>";
                                        echo "</div>";
                                        echo "</div>";
                                        echo "</form>";
                                        echo "</td>";
                                        echo "</tr>";
                                        // FINE MODIFICA CLIENTE
                                        unset($listiniIdArray);
                                        unset($listiniTitArray);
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

    <div class="modal fade" id="fornitoreNuovo" tabindex="-1" aria-labelledby="fornitoreNuovoLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="fornitoreNuovoLabel">Nuovo fornitore</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/nuovo-fornitore">
                    <?php wp_nonce_field('nuovo_fornitore_nonce', 'nuovo_fornitore_nonce_field'); ?>
                    <div class="modal-body">
                        <div class="row">
                             <h4 class='col-12'>Dati fiscali</h4>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitoreVisibile'>Visibilità:</label>
                                <select class='form-select' name='nuovoFornitoreVisibile'>
                                    <option value='si' selected>Visibile</option>
                                    <option value='no'>Non visibile</option>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitoreRagSoc'>Ragione sociale</label>
                                <input type='text' name='nuovoFornitoreRagSoc' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitoreSettore'>Settore</label>
                                <input type='text' name='nuovoFornitoreSettore' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitorePiva'>P.IVA</label>
                                <input type='text' name='nuovoFornitorePiva' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitoreCf'>CF</label>
                                <input type='text' name='nuovoFornitoreCf' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitoreCodiceDest'>Codice destinatario</label>
                                <input type='text' name='nuovoFornitoreCodiceDest' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitorePec'>PEC</label>
                                <input type='text' name='nuovoFornitorePec' class='form-control' value=''>
                            </div>
                            <h4 class=''>Dati referente</h4>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitoreNomeRef'>Nome</label>
                                <input type='text' name='nuovoFornitoreNomeRef' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitoreCognomeRef'>Cognome</label>
                                <input type='text' name='nuovoFornitoreCognomeRef' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitoreTelRef'>Telefono</label>
                                <input type='text' name='nuovoFornitoreTelRef' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitoreEmailRef'>Email</label>
                                <input type='text' name='nuovoFornitoreEmailRef' class='form-control' value=''>
                            </div>
                            <h4 class=''>Dati aziendali</h4>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitoreIndirizzo'>Indirizzo</label>
                                <input type='text' name='nuovoFornitoreIndirizzo' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitoreCap'>CAP</label>
                                <input type='text' name='nuovoFornitoreCap' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitoreCitta'>Città</label>
                                <input type='text' name='nuovoFornitoreCitta' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitoreProv'>Provincia</label>
                                <input type='text' name='nuovoFornitoreProv' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitoreTelefoni'>Telefoni</label>
                                <input type='text' name='nuovoFornitoreTelefoni' class='form-control' value=''>
                            <div class='form-text'>Separare con un virgola; es: 3331234567,3337654321</div>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitoreEmails'>Emails</label>
                                <input type='text' name='nuovoFornitoreEmails' class='form-control' value=''>
                                <div class='form-text'>Separare con un virgola; es: info@dominio.est,nome@dominio.est</div>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovoFornitoreListini'>ID dei listini</label>
                                <input type='text' name='nuovoFornitoreListini' class='form-control' value=''>
                                <div class='form-text'>Separare con un virgola; es: 123,456</div>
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

    <?php }
} else { 
    get_template_part('pagina-riservata');
} ?>

<?php get_footer('vuoto');?>