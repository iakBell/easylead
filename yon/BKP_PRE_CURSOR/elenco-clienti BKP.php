<?php
/*Template name: clienti*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    $province = ['AG' => 'Agrigento','AL' => 'Alessandria','AN' => 'Ancona','AO' => 'Aosta','AR' => 'Arezzo','AP' => 'Ascoli Piceno','AT' => 'Asti','AV' => 'Avellino','BA' => 'Bari','BT' => 'Barletta-Andria-Trani','BL' => 'Belluno','BN' => 'Benevento','BG' => 'Bergamo','BI' => 'Biella','BO' => 'Bologna','BZ' => 'Bolzano','BS' => 'Brescia','BR' => 'Brindisi','CA' => 'Cagliari','CL' => 'Caltanissetta','CB' => 'Campobasso','CE' => 'Caserta','CT' => 'Catania','CZ' => 'Catanzaro','CH' => 'Chieti','CO' => 'Como','CS' => 'Cosenza','CR' => 'Cremona','KR' => 'Crotone','CN' => 'Cuneo','EN' => 'Enna','FM' => 'Fermo','FE' => 'Ferrara','FI' => 'Firenze','FG' => 'Foggia','FC' => 'Forlì-Cesena','FR' => 'Frosinone','GE' => 'Genova','GO' => 'Gorizia','GR' => 'Grosseto','IM' => 'Imperia','IS' => 'Isernia','AQ' => 'L’aquila','SP' => 'La spezia','LT' => 'Latina','LE' => 'Lecce','LC' => 'Lecco','LI' => 'Livorno','LO' => 'Lodi','LU' => 'Lucca','MC' => 'Macerata','MN' => 'Mantova','MS' => 'Massa-Carrara','MT' => 'Matera','ME' => 'Messina','MI' => 'Milano','MO' => 'Modena','MB' => 'Monza e Brianza','NA' => 'Napoli','NO' => 'Novara','NU' => 'Nuoro','OR' => 'Oristano','PD' => 'Padova','PA' => 'Palermo','PR' => 'Parma','PV' => 'Pavia','PG' => 'Perugia','PU' => 'Pesaro e Urbino','PE' => 'Pescara','PC' => 'Piacenza','PI' => 'Pisa','PT' => 'Pistoia','PN' => 'Pordenone','PZ' => 'Potenza','PO' => 'Prato','RG' => 'Ragusa','RA' => 'Ravenna','RC' => 'Reggio Calabria','RE' => 'Reggio Emilia','RI' => 'Rieti','RN' => 'Rimini','RM' => 'Roma','RO' => 'Rovigo','SA' => 'Salerno','SS' => 'Sassari','SV' => 'Savona','SI' => 'Siena','SR' => 'Siracusa','SO' => 'Sondrio','SU' => 'Sud Sardegna','TA' => 'Taranto','TE' => 'Teramo','TR' => 'Terni','TO' => 'Torino','TP' => 'Trapani','TN' => 'Trento','TV' => 'Treviso','TS' => 'Trieste','UD' => 'Udine','VA' => 'Varese','VE' => 'Venezia','VB' => 'Verbano-Cusio-Ossola','VC' => 'Vercelli','VR' => 'Verona','VV' => 'Vibo valentia','VI' => 'Vicenza','VT' => 'Viterbo','EE' => 'Estero'];
    ?>
    
<!-- <div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem"> -->
<div class="wrap pt-0 pt-md-4 position-relative">
    <div class="position-absolute px-3 py-2 text-center top-0 start-50 translate-middle-x"><button type="button" data-bs-toggle="modal" data-bs-target="#info" class="btn btn-brand font-14 font-400">Comincia da qui</button></div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
                <h1 class="mb-0"><strong>Contatti profilati</strong></h1>
                <?php if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { ?>
                    <!-- <a href="/plancia-leads" class="ms-auto btn btn-brand"><i class="ph-fill ph-grid-nine h3"></i></a> -->
                    <!-- <button title="apri i filtri" type="button" class="ms-auto bottoncino-arancione" onclick="jQuery('#filtraContatti').toggle()"><i class="ph ph-faders"></i></button> -->
                    <a title="pipeline kanban" href="/elenco-leads" class="ms-auto bottoncino-brand"><i class="ph-fill ph-kanban"></i></a>
                    <button title="nuovo contatto" class='ms-3 bottoncino-verde' data-bs-toggle='modal' data-bs-target='#kliNuovo'><i class='ph ph-plus'></i></button>
                <?php } ?>
            </div>
            <div id="filtraContatti" class="col-12 d-flex justify-content-start align-items-center mb-3">
                <i class="ph-bold ph-magnifying-glass font-20 me-3"></i>
                <input onkeyup="cercaCerca(this,'.rowContatto','.kliNome')" name="cercaContattoNome" class="form-control" placeholder="nome..." type="text" style="width:320px">
                <input onkeyup="cercaCerca(this,'.rowContatto','.kliCf')" name="cercaContattoIVA" class="form-control ms-3" placeholder="CF o P.IVA..." type="text" style="width:320px">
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
                                <th scope="col">Lead</th>
                                <th scope="col">Preventivi</th>
                                <th scope="col">Azioni</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        if ($ruolo == "amministrazione" || $ruolo == "administrator") { 
                            $the_queryKli = new WP_Query( array( 'post_type' => 'klienti', 'post_status' => 'publish') );
                        } else {
                            $the_queryKli = new WP_Query( array( 'post_type' => 'klienti', 'post_status' => 'publish', 'meta_key' => 'idComm', 'meta_value' => $my_user_id) );
                        }
                            if ( $the_queryKli->have_posts() ) {
                                $indiceKli = 1;
                                while ( $the_queryKli->have_posts() ) {
                                    $the_queryKli->the_post();
                                    $kliId = get_the_ID();
                                    $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
                                    $idComm = get_post_meta($post->ID, 'idComm', true);
                                    $kliCodiceDestinatario = get_post_meta($post->ID, 'kliCodiceDestinatario', true);
                                    $kliPEC = get_post_meta($post->ID, 'kliPEC', true);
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
                                    $kliAziendaSettore = get_post_meta($post->ID, 'kliAziendaSettore', true);
                                    $kliAziendaIndirizzo = get_post_meta($post->ID, 'kliAziendaIndirizzo', true);
                                    $kliAziendaCitta = get_post_meta($post->ID, 'kliAziendaCitta', true);
                                    $kliAziendaProv = get_post_meta($post->ID, 'kliAziendaProv', true);
                                    $kliAziendaCap = get_post_meta($post->ID, 'kliAziendaCap', true);
                                    $kliAziendaSito = get_post_meta($post->ID, 'kliAziendaSito', true);
                                    $kliAziendaEmail = get_post_meta($post->ID, 'kliAziendaEmail', true);
                                    $kliAziendaTelefono = get_post_meta($post->ID, 'kliAziendaTelefono', true);
                                    if ($kliTipo=="azienda") {
                                        $kliIdentita = $kliAziendaNome;
                                    } else {
                                        $kliIdentita = "$kliNome $kliCognome";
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
                                    wp_reset_postdata();
                                    // FINE CARICAMENTO PREVENTIVI 
                                    // INIZIO SCHEDA CLIENTE
                                    // echo "<div id='kli_$kliId' class='border-bottom w-100 row border-3'>";
                                    echo "<tr id='kli_$kliId' class='bg-light rowContatto'>";
                                    echo "<td><span class='kliNome'>$kliIdentita</span></td>";
                                    if ($kliTipo=="azienda") {
                                        echo "<td><span class='kliCf'>$kliAziendaCF</span> / <span class='kliPiva'>$kliAziendaPiva</span></td>";
                                    } else {
                                        echo "<td><span class='kliCf'>$kliCf</span></td>";
                                    }
                                        echo "<td><span class='kliTipo text-uppercase'>$kliTipo</span></td>";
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
                                                echo "<button title='crea nuovo preventivo per $kliIdentita' onclick='prevNuovo($kliId)' class='mx-2 bottoncino-verde'><i class='ph ph-plus'></i></button>";
                                            echo "</div>";
                                        echo "</td>";
                                        echo "<td>";
                                            echo "<div class='d-flex'>";
                                                echo "<a title='vedi scheda di $kliIdentita' href='/cliente?k=$kliId' class='bottoncino-brand mx-2'><i class='ph-fill ph-eye'></i></a>";
                                                echo "<button title='elimina scheda di $kliIdentita' onclick='kliElimina($kliId)' class='bottoncino-rosso mx-2 d-none'><i class='ph ph-trash'></i></button>";
                                                echo "<a title='avvia chiamata verso $kliIdentita' href='tel:$kliTelefono' class='bottoncino-brand mx-2'><i class='ph-fill ph-phone'></i></a>";
                                                echo "<a title='invia email a $kliIdentita' href='mailto:$kliEmail' class='bottoncino-brand mx-2'><i class='ph ph-envelope'></i></a>";
                                                echo "<a title='avvia chiamata Whatsapp con $kliIdentita' href='https://api.whatsapp.com/send?phone=$kliTelefono' target='_blank' class='bottoncino-wa mx-2'><i class='ph-fill ph-whatsapp-logo'></i></a>";
                                                // echo "<button onclick='kliModifica(\"#kli_$kliId\")' class='bottoncino-arancione mx-2'><i class='ph-bold ph-pencil'></i></button>";
                                                echo "<button title='modifica scheda di $kliIdentita' onclick='kliModifica($kliId)' class='bottoncino-arancione mx-2'><i class='ph-fill ph-pencil'></i></button>";
                                            echo "</div>";
                                        echo "</td>";
                                    echo "</tr>";// FINE SCHEDA CLIENTE
                                    echo "<tr id='kliLeadsRif_$kliId' style='display:none'>";
                                    echo "<td colspan='6'>";
                                    $the_queryLeads = new WP_Query( array( 'post_type' => 'leads', 'meta_query' => array(array('key' => 'emailCliente', 'value' => $kliEmail)) ) );
                                    if ( $the_queryLeads->have_posts() ) {
                                        echo "ELENCO LEADS DI RIFERIMENTO PER QUESTO CONTATTO:<br>";
                                        while ( $the_queryLeads->have_posts() ) {
                                            $the_queryLeads->the_post();
                                            $campagnaLeadID = get_post_meta($post->ID, 'campagnaLeadID', true);
                                            $titoloLead = get_the_title();
                                            echo "<a href='/elenco-leads/?camp=$campagnaLeadID'>$titoloLead</a><br>";
                                        }
                                    } else {
                                        echo "<em>Non ci sono leads di riferimento per questo contatto</em>";
                                    }
                                    wp_reset_postdata();
                                    echo "</td>";
                                    echo "</tr>";
                                    // INIZIO MODIFICA CLIENTE
                                    echo "<tr id='modKli_$kliId' style='display:none'>";
                                    echo "<td colspan='6' class='p-0'>";
                                    echo "<form method='POST' action='/gestisci-cliente' class=' bg-ev-giallo px-3'>";// INIZIO MODIFICA CLIENTE
                                    echo "<div class='row'>";
                                    echo "<div class='col-12'>";
                                    echo "<input type='text' name='gestione' value='modifica' readonly class='d-none'>";
                                    echo "<input type='text' name='kkliId' value='$kliId' readonly class='d-none'>";
                                    echo "</div>";
                                    echo "<h4 class='my-3'>MODIFICA CONTATTO</h4>";
                                    echo "<h4 class=''>Dati personali referente</h4>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliTipo'>Scegli la tipologia del cliente:</label>";
                                    echo "<select class='form-select' name='kkliTipo'>";
                                    if ($kliTipo=="privato") {
                                        echo "<option value='privato' selected>privato</option>";
                                        echo "<option value='azienda'>azienda</option>";
                                    } else {
                                        echo "<option value='privato'>privato</option>";
                                        echo "<option value='azienda' selected>azienda</option>";
                                    }
                                    echo "</select>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliNome' >Nome</label>";
                                    echo "<input type='text' name='kkliNome' class='form-control' value='$kliNome'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliCognome' >Cognome</label>";
                                    echo "<input type='text' name='kkliCognome' class='form-control' value='$kliCognome'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliEmail' >Email</label>";
                                    echo "<input type='email' name='kkliEmail' class='form-control' value='$kliEmail'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliTelefono' >Telefono</label>";
                                    echo "<input type='text' name='kkliTelefono' class='form-control' value='$kliTelefono'>";
                                    echo "</div>";
                                    echo "<h4 class=''>Dati cliente privato</h4>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliCf' >CF </label>";
                                    echo "<input type='text' name='kkliCf' class='form-control' value='$kliCf'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliPrivIndirizzo' >Indirizzo</label>";
                                    echo "<input type='text' name='kkliPrivIndirizzo' class='form-control' value='$kliPrivIndirizzo'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-4'>";
                                    echo "<label for='kkliPrivCitta' >Città</label>";
                                    echo "<input type='text' name='kkliPrivCitta' class='form-control' value='$kliPrivCitta'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-4'>";
                                    echo "<label for='kkliPrivProv' >Provincia</label>";
                                    echo "<select name='kkliPrivProv' class='form-select'>";
                                    foreach( $province as $k => $v ) {
                                        if ($k==$kliPrivProv) {
                                            echo "<option value='$k' selected>$v</option>";
                                        } else {
                                            echo "<option value='$k'>$v</option>";
                                        }
                                    }
                                    echo "</select>";
                                    
                                    // echo "<input type='text' name='kkliPrivProv' class='form-control' value='$kliPrivProv'>";
                                    
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-4'>";
                                    echo "<label for='kkliPrivCap' >CAP</label>";
                                    echo "<input type='text' name='kkliPrivCap' class='form-control' value='$kliPrivCap'>";
                                    echo "</div>";
                                    echo "<h4 class=''>Dati obbligatori per fatturazione</h4>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliCodiceDestinatario'>Codice destinatario</label>";
                                    echo "<input type='text' name='kkliCodiceDestinatario' class='form-control' value='$kliCodiceDestinatario'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliPEC'>PEC</label>";
                                    echo "<input type='text' name='kkliPEC' class='form-control' value='$kliPEC'>";
                                    echo "</div>";
                                    echo "<h4 class=''>Dati cliente azienda</h4>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliAziendaNome' >Ragione sociale</label>";
                                    echo "<input type='text' name='kkliAziendaNome' class='form-control' value='$kliAziendaNome'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliAziendaPiva' >Partita IVA</label>";
                                    echo "<input type='text' name='kkliAziendaPiva' class='form-control' value='$kliAziendaPiva'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliAziendaCF'>CF azienda</label>";
                                    echo "<input type='text' name='kkliAziendaCF' class='form-control' value='$kliAziendaCF'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliAziendaSettore' >Settore</label>";
                                    echo "<input type='text' name='kkliAziendaSettore' class='form-control' value='$kliAziendaSettore'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliAziendaIndirizzo' >Indirizzo</label>";
                                    echo "<input type='text' name='kkliAziendaIndirizzo' class='form-control' value='$kliAziendaIndirizzo'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliAziendaCitta' >Città</label>";
                                    echo "<input type='text' name='kkliAziendaCitta' class='form-control' value='$kliAziendaCitta'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliAziendaProv' >Provincia</label>";
                                    echo "<select name='kkliAziendaProv' class='form-select'>";
                                    foreach( $province as $k => $v ) {
                                        if ($k==$kliAziendaProv) {
                                            echo "<option value='$k' selected>$v</option>";
                                        } else {
                                            echo "<option value='$k'>$v</option>";
                                        }
                                    }
                                    echo "</select>";
                                    // echo "<input type='text' name='kkliAziendaProv' class='form-control' value='$'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliAziendaCap' >CAP</label>";
                                    echo "<input type='text' name='kkliAziendaCap' class='form-control' value='$kliAziendaCap'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliAziendaSito' >Sito web</label>";
                                    echo "<input type='text' name='kkliAziendaSito' class='form-control' value='$kliAziendaSito'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliAziendaEmail' >Email aziendale</label>";
                                    echo "<input type='email' name='kkliAziendaEmail' class='form-control' value='$kliAziendaEmail'>";
                                    echo "</div>";
                                    echo "<div class='mb-3 col-12 col-md-6 col-xxl-4'>";
                                    echo "<label for='kkliAziendaTelefono' >Telefono aziendale</label>";
                                    echo "<input type='text' name='kkliAziendaTelefono' class='form-control' value='$kliAziendaTelefono'>";
                                    echo "</div>";
                                    echo "<div class='pb-3 col-12 d-flex justify-content-evenly align-items-center border-bottom'>";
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
                                    echo "<form method='POST' action='/configura-preventivo' class='bg-white px-3 row'>";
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
                                        echo "<input type='text' id='prevAziendaIndirizzo' name='prevAziendaIndirizzo' class='' value='$kliAziendaIndirizzo' readonly>";
                                        echo "<input type='text' id='prevAziendaCitta' name='prevAziendaCitta' class='' value='$kliAziendaCitta' readonly>";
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
                                    echo "<td colspan='6'>";
                                    $the_queryPrevElenco = new WP_Query( array( 'post_type' => 'preventivi','orderby' => 'meta_value_num', 'meta_key' => 'prevNumero','order' => 'ASC','meta_query' => array( array('key' => 'prevKli','value' => $kliId),) ) );

                                    if ( $the_queryPrevElenco->have_posts() ) {
                                        while ( $the_queryPrevElenco->have_posts() ) {
                                            $the_queryPrevElenco->the_post();
                                            $prevTitolo = get_post_meta($post->ID, 'prevTitolo', true);
                                            $prevKli = get_post_meta($post->ID, 'prevKli', true);
                                            $prevNumero = get_post_meta($post->ID, 'prevNumero', true);
                                            $prevData = get_post_meta($post->ID, 'prevData', true);
                                            $prevElencoProd = get_post_meta($post->ID, 'prevElencoProd', true);
                                            $prevStato = get_post_meta($post->ID, 'prevStato', true);
                                            $prevId = $post->ID;
                                            echo "<p class='border-bottom'>N. <span class='text-black font-700'>$prevNumero</span> del <em class='text-black'>$prevData</em> - <a href='/configura-preventivo/?prev=$prevId'>$prevTitolo</a></p>";
                                        }
                                    }
                                    wp_reset_postdata();
                                            echo "</td>";
                                        echo "</tr>";
                                        // FINE ELENCO PREVENTIVI PER QUESTO CLIENTE
                                    $indicePrev = 0;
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

<div class="modal fade" id="kliNuovo" tabindex="-1" aria-labelledby="kliNuovoLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="kliNuovoLabel">Nuovo contatto</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="/gestisci-cliente">
                <div class="modal-body">
                    <div class="row">
                        <input type="text" name="gestione" value="nuovo" readonly class="d-none">
                        <input type="text" name="idComm" value="<?php echo $idComm;?>" readonly class="d-none">
                        <h4 class="col-12">Dati personali referente</h4>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliTipo" class="form-label">Scegli la tipologia del contatto:</label>
                            <select class="form-select" name="kkliTipo" id="kkliTipo">
                                <option value="azienda" selected>azienda</option>
                                <option value="privato">privato</option>
                            </select>
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliNome" class="form-label">Nome</label>
                            <input type="text" name="kkliNome" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliCognome" class="form-label">Cognome</label>
                            <input type="text" name="kkliCognome" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliEmail" class="form-label">Email</label>
                            <input type="email" name="kkliEmail" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliTelefono" class="form-label">Telefono</label>
                            <input type="text" name="kkliTelefono" class="form-control" value="">
                        </div>
                        <h4 class="col-12">Dati contatto privato</h4>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliCf" class="form-label">CF </label>
                            <input type="text" name="kkliCf" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliPrivIndirizzo" class="form-label">Indirizzo</label>
                            <input type="text" name="kkliPrivIndirizzo" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliPrivCitta" class="form-label">Città</label>
                            <input type="text" name="kkliPrivCitta" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliPrivProv" class="form-label">Provincia</label>
                            <?php
                            echo "<select name='kkliPrivProv' class='form-select'>";
                                foreach( $province as $k => $v ) {
                                    echo "<option value='$k'>$v</option>";
                                }
                            echo "</select>";
                            ?>
                            <!-- <input type="text" name="kkliPrivProv" class="form-control" value=""> -->
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliPrivCap" class="form-label">CAP</label>
                            <input type="text" name="kkliPrivCap" class="form-control" value="">
                        </div>
                        <h4 class="col-12">Dati obbligatori per fatturazione</h4>
                        <p><em>In caso la tipologia contatto è "azienda", uno dei due campi qui sotto deve essere compilato</em></p>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliCodiceDestinatario" class="form-label">Codice destinatario</label>
                            <input type="text" name="kkliCodiceDestinatario" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliPEC" class="form-label">PEC</label>
                            <input type="text" name="kkliPEC" class="form-control" value="">
                        </div>
                        <h4 class="col-12">Dati contatto azienda</h4>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaNome" class="form-label">Ragione sociale</label>
                            <input type="text" name="kkliAziendaNome" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaPiva" class="form-label">Partita IVA</label>
                            <input type="text" name="kkliAziendaPiva" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaCF" class="form-label">CF azienda</label>
                            <input type="text" name="kkliAziendaCF" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaSettore" class="form-label">Settore</label>
                            <input type="text" name="kkliAziendaSettore" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaIndirizzo" class="form-label">Indirizzo</label>
                            <input type="text" name="kkliAziendaIndirizzo" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaCitta" class="form-label">Città</label>
                            <input type="text" name="kkliAziendaCitta" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaProv" class="form-label">Provincia</label>
                            <?php
                            echo "<select name='kkliAziendaProv' class='form-select'>";
                                foreach( $province as $k => $v ) {
                                    echo "<option value='$k'>$v</option>";
                                }
                            echo "</select>";
                            ?>
                            <!-- <input type="text" name="kkliAziendaProv" class="form-control" value=""> -->
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaCap" class="form-label">CAP</label>
                            <input type="text" name="kkliAziendaCap" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaSito" class="form-label">Sito web</label>
                            <input type="text" name="kkliAziendaSito" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaEmail" class="form-label">Email aziendale</label>
                            <input type="email" name="kkliAziendaEmail" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6 col-xxl-4">
                            <label for="kkliAziendaTelefono" class="form-label">Telefono aziendale</label>
                            <input type="text" name="kkliAziendaTelefono" class="form-control" value="">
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

<!-- INIZIO INFO -->
<div class="modal fade" id="info" tabindex="-1" aria-labelledby="infoLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="infoLabel">I Contatti Profilati di EasyLead</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">    
                <p class="font-14">Questo elenco contiene i nominativi e le relative informazioni di tutti i contatti che non hanno ancora ricevuto alcuna proposta di vendita.</p>
                <p class="font-14">È possibile creare nuovi contatti mediante il bottone <span class="bg-verde rounded-circle text-white p-2"><i class="ph ph-plus font-20"></i></span> in alto a destra<br>
                nel compilare il modulo per aggiungere un nuovo contatto, fare attenzione ai campi obbligatori, come il codice destinatario e/o la PEC.</p>
                <p class="font-14">L'elenco dei contatti profilati è preceduto dalla <strong>barra dei filtri</strong> che permette di cercare i contatti per nome, CF/P.IVA, privati o business</p>
                <p class="font-14">Per ogni contatto sono disponibili le seguenti info:<br>
                - le info principali del contatto<br>
                - un link che mostra i lead con cui il contatto è entrato nel sistema<br>
                - un link che mostra i preventivi già creati per il contatto e il bottone per crearne uno nuovo<br>
                - le azioni che permettono di:<br>
                - - <i class="ph-fill ph-eye me-2 font-20 testo-blu"></i>visualizzare la scheda completa<br>
                - - <i class="ph-fill ph-phone me-2 font-20 testo-blu"></i>avviare una telefonata<br>
                - - <i class="ph ph-envelope me-2 font-20 testo-blu"></i>inviare una email<br>
                - - <i class="ph-fill ph-whatsapp-logo me-2 font-20 testo-verde-wa"></i>inviare un messaggio whatsapp<br>
                - - <i class="ph-fill ph-pencil me-2 font-20 testo-arancione"></i>modificare la scheda del contatto</p>
                <p class="font-14">Il bottone <span class="bg-blu rounded-circle text-white p-2"><i class="ph-fill ph-kanban font-20"></i></span> porta alla pagina campagne in modalità kanban.</p>
            
            </div>
        </div>
    </div>
</div>
<!-- FINE INFO -->


<?php } else { ?>
    <div class="wrap">
        <div class="contaier">
            <div class="row">
                <div class="col-12 text-center">
                    <h3 class="text-center">Pagina riservata</h3>
                    <p class="text-center py-5"><a href="/wp-login.php" class="btn-brand text-uppercase">ACCEDI</a></p>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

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