<?php
/*Template name: clienti vendite*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    // echo "------------------$ruolo";
    ?>    

    
<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
                <h1 class="mb-0"><strong>Clienti</strong></h1>
                <?php if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { ?>
                    <!-- <a href="/plancia-leads" class="ms-auto btn btn-brand"><i class="ph-fill ph-grid-nine h3"></i></a>
                    <a href="/elenco-leads" class="ms-3 btn btn-brand"><i class="ph-fill ph-kanban h3"></i></a> -->
                    <button class='ms-auto bottoncino-verde' title='nuovo cliente' data-bs-toggle='modal' data-bs-target='#kliNuovo'><i class='ph ph-plus'></i></button>
                <?php } ?>
            </div>
            <div id="filtraContatti" class="col-12 d-flex justify-content-start align-items-center mb-3">
                <i class="ph-bold ph-magnifying-glass font-20 me-3"></i>
                <input onkeyup="cercaCerca(this,'.rowContatto','.kliNome')" name="cercaContattoNome" class="form-control" placeholder="nome..." type="text" style="width:320px">
                <input onkeyup="cercaCerca(this,'.rowContatto','.kliCFPIVA')" name="cercaContattoIVA" class="form-control ms-3" placeholder="CF o P.IVA..." type="text" style="width:320px">
                <select onchange="cercaCerca(this,'.rowContatto','.kliTipo')" name="cercaContattoTipo" class="form-select ms-3" style="width:200px">
                    <option value="">Scegli tipologia...</option>
                    <option value="privato">Privato</option>
                    <option value="azienda">Azienda</option>
                </select>
            </div>
            <div class="col-12">
                <div class="table-responsive font-14">
                    <table class="table">
                        <thead>
                            <tr id='elenco_kli'>
                                <th scope="col">Nome/Rag. Sociale</th>
                                <th scope="col">CF / P.IVA</th>
                                <th scope="col">Tipo</th>
                                <th scope="col">Vendite</th>
                                <th scope="col">Lead</th>
                                <th scope="col">Preventivi</th>
                                <th scope="col">Azioni</th>
                            </tr>
                        </thead>
                       
                        <tbody>
                        <?php
                        if ($ruolo == "amministrazione" || $ruolo == "administrator") {
                            $the_queryKli = new WP_Query( array( 'post_type' => 'klienti', 'post_status' => 'publish', 'meta_query' => array( array('key' => 'kliElencoContratti', 'value' => '', 'compare' => '!='))) );
                            // echo "RUOLO:amm/admin";
                        } else {
                            $the_queryKli = new WP_Query( array( 'post_type' => 'klienti', 'post_status' => 'publish', 'meta_query' => array( array('key' => 'idComm', 'value' => $my_user_id), array('key' => 'kliElencoContratti', 'value' => '', 'compare' => '!='))) );
                            // echo "-----------------------RUOLO: $ruolo id: $my_user_id";
                        }
                            if ( $the_queryKli->have_posts() ) {
                                $indiceKli = 1;
                                while ( $the_queryKli->have_posts() ) {
                                    $the_queryKli->the_post();
                                    $kliId = get_the_ID();
                                    $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                                    $kliElencoContratti = get_post_meta($post->ID, 'kliElencoContratti', true);
                                    $kliCodiceDestinatario = get_post_meta($post->ID, 'kliCodiceDestinatario', true);
                                    // echo "----------------------$kliId";
                                    //cliente privato o referente
                                    $kliNome = get_post_meta($post->ID, 'kliNome', true);
                                    $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                                    $kliEmail = get_post_meta($post->ID, 'kliEmail', true);
                                    $kliTelefono = get_post_meta($post->ID, 'kliTelefono', true);
                                    $kliCf = get_post_meta($post->ID, 'kliCf', true);
                                    //dati privato
                                    $kliPrivIndirizzo = get_post_meta($post->ID, 'kliPrivIndirizzo', true);
                                    $kliPrivCitta = get_post_meta($post->ID, 'kliPrivCitta', true);
                                    $kliPrivProv = get_post_meta($post->ID, 'kliPrivProv', true);
                                    $kliPrivCap = get_post_meta($post->ID, 'kliPrivCap', true);
                                    //dati azienda
                                    $kliAziendaNome = get_post_meta($post->ID, 'kliAziendaNome', true);
                                    $kliAziendaPiva = get_post_meta($post->ID, 'kliAziendaPiva', true);
                                    $kliAziendaCF = get_post_meta($post->ID, 'kliAziendaCF', true);
                                    $kliAziendaPEC = get_post_meta($post->ID, 'kliAziendaPEC', true);
                                    $kliAziendaREA = get_post_meta($post->ID, 'kliAziendaREA', true);
                                    $kliAziendaSettore = get_post_meta($post->ID, 'kliAziendaSettore', true);
                                    $kliAziendaIndirizzo = get_post_meta($post->ID, 'kliAziendaIndirizzo', true);
                                    $kliAziendaCitta = get_post_meta($post->ID, 'kliAziendaCitta', true);
                                    $kliAziendaProv = get_post_meta($post->ID, 'kliAziendaProv', true);
                                    $kliAziendaCap = get_post_meta($post->ID, 'kliAziendaCap', true);
                                    $kliAziendaSito = get_post_meta($post->ID, 'kliAziendaSito', true);
                                    $kliAziendaEmail = get_post_meta($post->ID, 'kliAziendaEmail', true);
                                    $kliAziendaTelefono = get_post_meta($post->ID, 'kliAziendaTelefono', true);
                                    if ($kliTipo == "privato") {
                                        $nominativoCliente = "$kliNome $kliCognome";
                                    } else{
                                        $nominativoCliente = "$kliAziendaNome";
                                    }
                                    // INIZIO CARICAMENTO PREVENTIVI 
                                    $the_queryPrev = new WP_Query( array( 'post_type' => 'preventivi', 'post_status' => 'publish', 'meta_key' => 'prevKli', 'meta_value' => $kliId) );
                                    $indicePrev = 0;
                                    if ( $the_queryPrev->have_posts() ) {
                                        while ( $the_queryPrev->have_posts() ) {
                                            $the_queryPrev->the_post();
                                            $indicePrev++;

                                        }
                                    }
                                    // FINE CARICAMENTO PREVENTIVI 
                                    // INIZIO SCHEDA CLIENTE
                                    // echo "<div id='kli_$kliId' class='border-bottom w-100 row border-3'>";
                                    echo "<tr id='kli_$kliId' class='bg-light rowContatto'>";
                                        echo "<td><span class='kliNome'>$nominativoCliente</span></td>";
                                        if ($kliTipo == "privato") {
                                            echo "<td><span class='kliCF kliCFPIVA'>$kliCf</span></td>";
                                        } else {
                                            echo "<td><span class='kliAziendaCF kliCFPIVA'>$kliAziendaCF</span> / <span class='kliPiva'>$kliAziendaPiva</span></td>";
                                        }
                                        echo "<td><span class='kliTipo text-uppercase'>$kliTipo</span></td>";
                                        echo "<td><span class='kliContratti'><button class='btn btn-link' type='button' onclick='$(\"#kliContrRif_$kliId\").toggle();'>Vedi..</button></span></td>";
                                        echo "<td class='kliLeadsRif'><button class='btn btn-link' type='button' onclick='$(\"#kliLeadsRif_$kliId\").toggle();'>Vedi..</button></td>";
                                        echo "<td>";
                                            echo "<div class='d-flex'>";
                                                echo "<button class='btn btn-link mx-2' onclick='elencoPrev($kliId)'>";
                                                    if ($indicePrev == 1) {
                                                        echo "$indicePrev preventivo";
                                                    } else {
                                                        echo "$indicePrev preventivi";
                                                    }
                                                echo "</button>";
                                                echo "<button onclick='prevNuovo($kliId)' class='mx-2 bottoncino-verde'><i class='ph ph-plus'></i></button>";
                                            echo "</div>";
                                        echo "</td>";
                                        echo "<td>";
                                            echo "<div class='d-flex'>";
                                                echo "<a href='".home_url()."/cliente?k=$kliId' class='bottoncino-brand mx-2' title='dettaglio cliente'><i class='ph-fill ph-eye'></i></a>";
                                                echo "<button onclick='kliElimina($kliId)' class='bottoncino-rosso mx-2 d-none' title='elimina scheda cliente'><i class='ph-bold ph-trash'></i></button>";
                                                echo "<a href='tel:$kliTelefono' class='bottoncino-brand mx-2' title='avvia telefonata con questo cliente'><i class='ph-fill ph-phone'></i></a>";
                                                echo "<a href='mailto:$kliEmail' class='bottoncino-brand mx-2' title='invia una email a questo cliente'><i class='ph ph-envelope'></i></a>";
                                                echo "<a href='https://api.whatsapp.com/send?phone=$kliTelefono' target='_blank' class='bottoncino-wa mx-2' title='avvia whatsapp con cliente'><i class='ph-fill ph-whatsapp-logo'></i></a>";
                                                // echo "<button onclick='kliModifica(\"#kli_$kliId\")' class='bottoncino-arancione mx-2'><i class='ph-bold ph-pencil'></i></button>";
                                                echo "<button onclick='kliModifica($kliId)' class='bottoncino-arancione mx-2' title='modifica scheda cliente'><i class='ph-fill ph-pencil'></i></button>";
                                            echo "</div>";
                                        echo "</td>";
                                    echo "</tr>";// FINE SCHEDA CLIENTE
                                    // ELENCO CONTRATTI (VENDITE)
                                    echo "<tr id='kliContrRif_$kliId' style='display:none'>";
                                    echo "<td colspan='7' class='ps-3' style='border-left:4px solid #dee2e6;border-bottom:4px solid #dee2e6'>";
                                    $the_queryContr = new WP_Query( array( 'post_type' => 'contratti', 'meta_query' => array(array('key' => 'contrattoCliente', 'value' => $kliId)) ) );
                                    if ( $the_queryContr->have_posts() ) {
                                        echo "<p><em>Vendite per $nominativoCliente:</em></p>";
                                        while ( $the_queryContr->have_posts() ) {
                                            $the_queryContr->the_post();
                                            $contrID = get_the_ID();
                                            $contrTitolo = get_the_title();
                                            echo "<p class='border-bottom'><a href='".home_url()."/contratto/?contr=$contrID'>$contrTitolo</a></p>";
                                        }
                                    } else {
                                        echo "<em>Non ci sono vendite di riferimento per questo cliente</em>";
                                    }
                                    echo "</td>";
                                    echo "</tr>";
                                    // ELENCO LEADS
                                    echo "<tr id='kliLeadsRif_$kliId' style='display:none'>";
                                    echo "<td colspan='7' class='ps-3' style='border-left:4px solid #dee2e6;border-bottom:4px solid #dee2e6'>";
                                    $the_queryLeads = new WP_Query( array( 'post_type' => 'leads', 'meta_query' => array(array('key' => 'emailCliente', 'value' => $kliEmail)) ) );
                                    if ( $the_queryLeads->have_posts() ) {
                                        echo "<p><em>Leads per $nominativoCliente:</em></p>";
                                        while ( $the_queryLeads->have_posts() ) {
                                            $the_queryLeads->the_post();
                                            $campagnaLeadID = get_post_meta($post->ID, 'campagnaLeadID', true);
                                            $titoloLead = get_the_title();
                                            echo "<p class='border-bottom'><a href='".home_url()."/elenco-leads/?camp=$campagnaLeadID'>$titoloLead</a></p>";
                                        }
                                    } else {
                                        echo "<em>Non ci sono leads di riferimento per questo contatto</em>";
                                    }
                                    echo "</td>";
                                    echo "</tr>";
                                    // INIZIO MODIFICA CLIENTE
                                    echo "<tr id='modKli_$kliId' style='display:none'>";
                                    echo "<td colspan='7'>";
                                    echo "<form method='POST' action='".home_url()."/gestisci-cliente' class=' bg-ev-giallo px-3'>";// INIZIO MODIFICA CLIENTE
                                    echo "<div class='row'>";
                                    echo "<div class='col-12'>";
                                    echo "<input type='text' id='gestione' name='gestione' value='modifica' readonly class='d-none'>";
                                    echo "<input type='text' id='kkliId' name='kkliId' value='$kliId' readonly class='d-none'>";
                                    echo "</div>";
                                    echo "<h4 class='my-3'>MODIFICA CLIENTE</h4>";
                                    echo "<h4 class=''>Dati personali referente</h4>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<select class='form-select' name='kkliTipo' id='kkliTipo'>";
                                    if ($kliTipo=="privato") {
                                        echo "<option value='privato' selected>privato</option>";
                                        echo "<option value='azienda'>azienda</option>";
                                    } else {
                                        echo "<option value='privato'>privato</option>";
                                        echo "<option value='azienda' selected>azienda</option>";
                                    }
                                    echo "</select>";
                                    echo "<label for='kkliTipo' >Scegli la tipologia del cliente:</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliNome' name='kkliNome' class='form-control' value='$kliNome'>";
                                    echo "<label for='kkliNome' >Nome</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliCognome' name='kkliCognome' class='form-control' value='$kliCognome'>";
                                    echo "<label for='kkliCognome' >Cognome</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='email' id='kkliEmail' name='kkliEmail' class='form-control' value='$kliEmail'>";
                                    echo "<label for='kkliEmail' >Email</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliTelefono' name='kkliTelefono' class='form-control' value='$kliTelefono'>";
                                    echo "<label for='kkliTelefono' >Telefono</label>";
                                    echo "</div>";
                                    echo "<h4 class=''>Dati cliente privato</h4>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliCf' name='kkliCf' class='form-control' value='$kliCf'>";
                                    echo "<label for='kkliCf' >CF </label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliPrivIndirizzo' name='kkliPrivIndirizzo' class='form-control' value='$kliPrivIndirizzo'>";
                                    echo "<label for='kkliPrivIndirizzo' >Indirizzo</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliPrivCitta' name='kkliPrivCitta' class='form-control' value='$kliPrivCitta'>";
                                    echo "<label for='kkliPrivCitta' >Città</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliPrivProv' name='kkliPrivProv' class='form-control' value='$kliPrivProv'>";
                                    echo "<label for='kkliPrivProv' >Provincia</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliPrivCap' name='kkliPrivCap' class='form-control' value='$kliPrivCap'>";
                                    echo "<label for='kkliPrivCap' >CAP</label>";
                                    echo "</div>";
                                    echo "<h4 class=''>Dati cliente azienda</h4>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliAziendaNome' name='kkliAziendaNome' class='form-control' value='$kliAziendaNome'>";
                                    echo "<label for='kkliAziendaNome' >Ragione sociale</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliAziendaPiva' name='kkliAziendaPiva' class='form-control' value='$kliAziendaPiva'>";
                                    echo "<label for='kkliAziendaPiva' >Partita IVA</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliAziendaCF' name='kkliAziendaCF' class='form-control' value='$kliAziendaCF'>";
                                    echo "<label for='kkliAziendaCF'>CF azienda</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliCodiceDestinatario' name='kkliCodiceDestinatario' class='form-control' value='$kliCodiceDestinatario'>";
                                    echo "<label for='kkliCodiceDestinatario' >Codice destinatario</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliAziendaPEC' name='kkliAziendaPEC' class='form-control' value='$kliPEC'>";
                                    echo "<label for='kkliAziendaPEC'>PEC azienda</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliAziendaREA' name='kkliAziendaREA' class='form-control' value='$kliAziendaREA'>";
                                    echo "<label for='kkliAziendaREA'>REA</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliAziendaSettore' name='kkliAziendaSettore' class='form-control' value='$kliAziendaSettore'>";
                                    echo "<label for='kkliAziendaSettore' >Settore</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliAziendaIndirizzo' name='kkliAziendaIndirizzo' class='form-control' value='$kliAziendaIndirizzo'>";
                                    echo "<label for='kkliAziendaIndirizzo' >Indirizzo</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliAziendaCitta' name='kkliAziendaCitta' class='form-control' value='$kliAziendaCitta'>";
                                    echo "<label for='kkliAziendaCitta' >Città</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliAziendaProv' name='kkliAziendaProv' class='form-control' value='$kliAziendaProv'>";
                                    echo "<label for='kkliAziendaProv' >Indirizzo</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliAziendaCap' name='kkliAziendaCap' class='form-control' value='$kliAziendaCap'>";
                                    echo "<label for='kkliAziendaCap' >CAP</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliAziendaSito' name='kkliAziendaSito' class='form-control' value='$kliAziendaSito'>";
                                    echo "<label for='kkliAziendaSito' >Sito web</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='email' id='kkliAziendaEmail' name='kkliAziendaEmail' class='form-control' value='$kliAziendaEmail'>";
                                    echo "<label for='kkliAziendaEmail' >Email aziendale</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<input type='text' id='kkliAziendaTelefono' name='kkliAziendaTelefono' class='form-control' value='$kliAziendaTelefono'>";
                                    echo "<label for='kkliAziendaTelefono' >Telefono aziendale</label>";
                                    echo "</div>";
                                    echo "<div class='form-floating my-4 pb-3 col-12 d-flex justify-content-evenly align-items-center'>";
                                    echo "<button type='button' onclick='kliModChiudi($kliId)' class='btn btn-grigio'>Annulla</button>";
                                    echo "<button type='submit' class='btn btn-verde'>Salva</button>";
                                    echo "</div>";
                                    echo "</div>";
                                    echo "</form>";
                                    echo "</td>";
                                    echo "</tr>";
                                    // FINE MODIFICA CLIENTE
                                    // INIZIO NUOVO PREV X QUESTO CLIENTE
                                    echo "<tr id='prevNuovo_$kliId' style='display:none'>";
                                    echo "<td colspan='6'>";
                                    echo "<form method='POST' action='".home_url()."/configura-preventivo' class='bg-white px-3 row'>";
                                    echo "<h4 class='col-12 text-center py-3'>Vuoi creare un nuovo preventivo per questo cliente?</h4>";
                                    echo "<div class='d-none'>";
                                    echo "<input type='text' id='prevKli' name='prevKli' class='d-noneNo' value='$kliId' readonly>";
                                    echo "<input type='text' id='prevKliTipo' name='prevKliTipo' class='d-noneNo' value='$kliTipo' readonly>";
                                    echo "<input type='text' id='prevGestione' name='prevGestione' class='d-noneNo' value='nuovo' readonly>";
                                    echo "<input type='text' id='prevNome' name='prevNome' class='' value='$kliNome' readonly>";
                                    echo "<input type='text' id='prevCognome' name='prevCognome' class='' value='$kliCognome' readonly>";
                                    echo "<input type='text' id='prevEmail' name='prevEmail' class='' value='$kliEmail' readonly>";
                                    echo "<input type='text' id='prevTelefono' name='prevTelefono' class='' value='$kliTelefono' readonly>";
                                    if ($kliTipo == "azienda") {
                                        echo "azienda";
                                        echo "<input type='text' id='prevAziendaNome' name='prevAziendaNome' class='' value='$kliAziendaNome' readonly>";
                                        echo "<input type='text' id='prevAziendaPiva' name='prevAziendaPiva' class='' value='$kliAziendaPiva' readonly>";
                                        echo "<input type='text' id='prevAziendaCF' name='prevAziendaCF' class='' value='$kliAziendaCF' readonly>";
                                        echo "<input type='text' id='prevAziendaPEC' name='prevAziendaPEC' class='' value='$kliAziendaPEC' readonly>";
                                        echo "<input type='text' id='prevAziendaREA' name='prevAziendaREA' class='' value='$kliAziendaREA' readonly>";
                                        echo "<input type='text' id='prevAziendaIndirizzo' name='prevAziendaIndirizzo' class='' value='$kliAziendaIndirizzo' readonly>";
                                        echo "<input type='text' id='prevAziendaCitta' name='prevCAziendaitta' class='' value='$kliAziendaCitta' readonly>";
                                        echo "<input type='text' id='prevAziendaProv' name='prevAziendaProv' class='' value='$kliAziendaProv' readonly>";
                                        echo "<input type='text' id='prevAziendaCap' name='prevAziendaCap' class='' value='$kliAziendaCap' readonly>";
                                    } else {
                                        echo "privato";
                                        echo "<input type='text' id='prevCf' name='prevCf' class='' value='$kliCf' readonly>";
                                        echo "<input type='text' id='prevIndirizzo' name='prevIndirizzo' class='' value='$kliPrivIndirizzo' readonly>";
                                        echo "<input type='text' id='prevCitta' name='prevCitta' class='' value='$kliPrivCitta' readonly>";
                                        echo "<input type='text' id='prevProv' name='prevProv' class='' value='$kliPrivProv' readonly>";
                                        echo "<input type='text' id='prevCap' name='prevCap' class='' value='$kliPrivCap' readonly>";
                                    }
                                    echo "</div>";
                                    echo "<div class='form-floating pb-3 col-12 d-flex justify-content-evenly align-items-center border-bottom'>";
                                    echo "<button type='button' onclick='prevNuovo($kliId)' class='btn btn-grigio'>Annulla</button>";
                                    echo "<button type='submit' class='btn btn-verde'>Crea preventivo</button>";
                                    echo "</div>";
                                    echo "</form>";
                                    echo "</td>";
                                    echo "</tr>";
                                    // FINE NUOVO PREV X QUESTO CLIENTE
                                    // INIZIO ELENCO PREVENTIVI PER QUESTO CLIENTE
                                    // $the_queryPrevElenco = new WP_Query( array( 'post_type' => 'preventivi', 'post_status' => 'publish', 'meta_key' => 'prevKli', 'meta_value' => , 'orderby' => array( 'meta_value_num' => 'prevNumero', 'order' => 'ASC' ) ) );
                                    echo "<tr id='elencoPrev_$kliId' class='col-12 bg-white' style='display:none'>";
                                    echo "<td colspan='7' class='ps-3' style='border-left:4px solid #dee2e6;border-bottom:4px solid #dee2e6'>";
                                    $the_queryPrevElenco = new WP_Query( array( 'post_type' => 'preventivi','orderby' => 'meta_value_num', 'meta_key' => 'prevNumero','order' => 'ASC','meta_query' => array( array('key' => 'prevKli','value' => $kliId),) ) );
                                    if ( $the_queryPrevElenco->have_posts() ) {
                                        echo "<p><em>Preventivi per $nominativoCliente:</em></p>";
                                        while ( $the_queryPrevElenco->have_posts() ) {
                                            $the_queryPrevElenco->the_post();
                                            $prevTitolo = get_post_meta($post->ID, 'prevTitolo', true);
                                            $prevKli = get_post_meta($post->ID, 'prevKli', true);
                                            $prevNumero = get_post_meta($post->ID, 'prevNumero', true);
                                            $prevData = get_post_meta($post->ID, 'prevData', true);
                                            $prevElencoProd = get_post_meta($post->ID, 'prevElencoProd', true);
                                            $prevStato = get_post_meta($post->ID, 'prevStato', true);
                                            $prevId = $post->ID;
                                                    echo "<p class='border-bottom'>N. <span class='text-black font-700'>$prevNumero</span> del <em class='text-black'>$prevData</em> - <a href='".home_url()."/configura-preventivo/?prev=$prevId'>$prevTitolo</a></p>";
                                                }
                                            }
                                            echo "</td>";
                                        echo "</tr>";
                                        // FINE ELENCO PREVENTIVI PER QUESTO CLIENTE
                                    $indicePrev = 0;
                                }
                            } else {
                                echo "<p class='text-center'><em>I clienti diventano tali solo se hanno almeno una vendita a carico, altrimenti sono <a href='".home_url()."/elenco-clienti'>contatti</a>.</em></p>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="kliNuovo" tabindex="-1" aria-labelledby="kliNuovoLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="kliNuovoLabel">Nuovo cliente</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/gestisci-cliente" name="registraNuovoCliente" onsubmit="return false;">
                <?php wp_nonce_field('registra_nuovo_cliente', 'registra_nuovo_cliente_nonce'); ?>
                <div class="modal-body">
                    <div class="row">
                        <input type="text" id="gestione" name="gestione" value="nuovo" readonly class="d-none">
                        <input type="text" name="idComm" value="<?php echo $my_user_id;?>" readonly class="d-none">
                        <h4 class="col-12">Dati personali referente</h4>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliTipo" class="form-label testo-blu">Scegli la tipologia del cliente*</label>
                            <select class="form-select" name="kkliTipo" id="kkliTipo">
                                <option value="azienda" selected>azienda</option>
                                <option value="privato">privato</option>
                            </select>
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliNome" class="form-label testo-blu">Nome*</label>
                            <input type="text" id="kkliNome" name="kkliNome" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliCognome" class="form-label testo-blu">Cognome*</label>
                            <input type="text" id="kkliCognome" name="kkliCognome" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliEmail" class="form-label testo-blu">Email*</label>
                            <input type="email" id="kkliEmail" name="kkliEmail" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliTelefono" class="form-label testo-blu">Telefono*</label>
                            <input type="text" id="kkliTelefono" name="kkliTelefono" class="form-control" value="">
                        </div>
                        <h4 class="col-12">Dati cliente privato</h4>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliCf" class="form-label">CF </label>
                            <input type="text" id="kkliCf" name="kkliCf" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliPrivIndirizzo" class="form-label">Indirizzo</label>
                            <input type="text" id="kkliPrivIndirizzo" name="kkliPrivIndirizzo" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliPrivCitta" class="form-label">Città</label>
                            <input type="text" id="kkliPrivCitta" name="kkliPrivCitta" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliPrivProv" class="form-label">Provincia</label>
                            <input type="text" id="kkliPrivProv" name="kkliPrivProv" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliPrivCap" class="form-label">CAP</label>
                            <input type="text" id="kkliPrivCap" name="kkliPrivCap" class="form-control" value="">
                        </div>
                        <h4 class="col-12">Dati cliente azienda</h4>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaNome" class="form-label testo-blu">Ragione sociale*</label>
                            <input type="text" id="kkliAziendaNome" name="kkliAziendaNome" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaPiva" class="form-label testo-blu">Partita IVA*</label>
                            <input type="text" id="kkliAziendaPiva" name="kkliAziendaPiva" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaCF" class="form-label">CF azienda</label>
                            <input type="text" id="kkliAziendaCF" name="kkliAziendaCF" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliPEC" class="form-label testo-blu">PEC azienda*</label>
                            <input type="text" id="kkliPEC" name="kkliPEC" class="form-control" value="">
                            <p class="font-12"><em>Obbligatorio uno tra PEC o codice destinatrio</em></p>
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliCodiceDestinatario" class="form-label testo-blu">Codice destinatario*</label>
                            <input type="text" id="kkliCodiceDestinatario" name="kkliCodiceDestinatario" class="form-control" value="">
                            <p class="font-12"><em>Obbligatorio uno tra PEC o codice destinatrio</em></p>
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaREA" class="form-label">REA</label>
                            <input type="text" id="kkliAziendaREA" name="kkliAziendaREA" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaSettore" class="form-label">Settore</label>
                            <input type="text" id="kkliAziendaSettore" name="kkliAziendaSettore" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaIndirizzo" class="form-label">Indirizzo</label>
                            <input type="text" id="kkliAziendaIndirizzo" name="kkliAziendaIndirizzo" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaCitta" class="form-label">Città</label>
                            <input type="text" id="kkliAziendaCitta" name="kkliAziendaCitta" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaProv" class="form-label">Provincia</label>
                            <input type="text" id="kkliAziendaProv" name="kkliAziendaProv" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaCap" class="form-label">CAP</label>
                            <input type="text" id="kkliAziendaCap" name="kkliAziendaCap" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaSito" class="form-label">Sito web</label>
                            <input type="text" id="kkliAziendaSito" name="kkliAziendaSito" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaEmail" class="form-label">Email aziendale</label>
                            <input type="email" id="kkliAziendaEmail" name="kkliAziendaEmail" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaTelefono" class="form-label">Telefono aziendale</label>
                            <input type="text" id="kkliAziendaTelefono" name="kkliAziendaTelefono" class="form-control" value="">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde" onclick="document.registraNuovoCliente.submit()">Registra</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php 
} else {
    get_template_part('pagina-riservata');
} ?>

<script>
jQuery(document).ready(function() {
  jQuery(window).keydown(function(event){
    if(event.keyCode == 13) {
      event.preventDefault();
      return false;
    }
  });
});
</script>

<?php get_footer('vuoto');?>