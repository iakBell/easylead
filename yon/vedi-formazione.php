<?php
/*Template name: vedi formazione*/
?>
<?php get_header();?>
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet" />    
<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    $my_user_nome= $current_user->user_firstname;
    $my_user_cognome= $current_user->user_lastname;
    

    $frm = $_GET['frm'];
    $icone=array("-xls"=>"xls","-xls"=>"xlsx","-csv"=>"csv","-pdf"=>"pdf","-doc"=>"doc","-doc"=>"docx","-ppt"=>"ppt","-ppt"=>"pptx","-text"=>"rtf","-text"=>"txt","-text"=>"plain","-audio"=>"mp3","-video"=>"mpeg","-video"=>"quicktime","-video"=>"mp4");
    ?>

<?php
$elencoClienti = [];
$the_queryCliente = new WP_Query( array( 'post_type' => 'klienti', 'post_status' => 'publish') );
if ( $the_queryCliente->have_posts() ) {
    while ( $the_queryCliente->have_posts() ) {
        $the_queryCliente->the_post();
        $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
        if ($kliTipo == "privato") {
            $kliNome = get_post_meta($post->ID, 'kliNome', true);
            $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
            $kliTitolo = $kliNome." ".$kliCognome;
        } else {
            $kliAziendaNome = get_post_meta($post->ID, 'kliAziendaNome', true);
            $kliTitolo = $kliAziendaNome;
        }
        $elencoClienti [get_the_ID()]= $kliTitolo;
    }
}
$permessoCollaboratore=0;
$elencoCollaboratori = [];
$the_queryRisorse = new WP_Query( array( 'post_type' => 'risorse', 'post_status' => 'publish') );
if ( $the_queryRisorse->have_posts() ) {
    while ( $the_queryRisorse->have_posts() ) {
        $the_queryRisorse->the_post();
        $risorsaID = get_the_ID();
        $elencoCollaboratori [get_the_ID()]= get_the_title();
        $risorsaUser = get_post_meta($post->ID, 'risorsaUser', true);
        if ($risorsaUser==$my_user_id) {
            $permessoCollaboratore=$risorsaID;
        }
    }
}

// echo "coll collegato: $permessoCollaboratore";
// echo "Elenco id user risorse:";
// echo var_dump($elencoCollaUserId);
// echo "<br>";
// echo var_dump($elencoCollaboratori);
$the_queryFormazione = new WP_Query( array( 'post_type' => 'formazione', 'page_id' => $frm) );
if ( $the_queryFormazione->have_posts() ) {
    while ( $the_queryFormazione->have_posts() ) {
        $the_queryFormazione->the_post();
        $formazId = get_the_ID();
        $formazTit = get_the_title();
        $formazIdCli = get_post_meta($post->ID, 'formazIdCli', true);
        $formazElencoCollaboratori = get_post_meta($post->ID, 'formazElencoCollaboratori', true);
        $formazElencoCollaboratoriArray = explode(",", $formazElencoCollaboratori);
        //PACCHETTI
        $formazElencoNomePack = get_post_meta($post->ID, 'formazElencoNomePack', true);
        $formazElencoNomePackArray = explode(",",$formazElencoNomePack);
        $formazElencoNomePackArrayTot = count($formazElencoNomePackArray);
        $formazElencoSecPack = get_post_meta($post->ID, 'formazElencoSecPack', true);
        $formazElencoSecPackArray = explode(",",$formazElencoSecPack);
        $formazElencoErogatoPack = get_post_meta($post->ID, 'formazElencoErogatoPack', true);
        $formazElencoErogatoPackArray = explode(",", $formazElencoErogatoPack);
        $formazElencoScadPack = get_post_meta($post->ID, 'formazElencoScadPack', true);
        $formazElencoScadPackArray = explode(",",$formazElencoScadPack);
        //SESSIONI
        $formazSessElencoIdColl = get_post_meta($post->ID, 'formazSessElencoIdColl', true);
        $formazSessElencoIdCollArray = explode(",",$formazSessElencoIdColl);
        $formazSessElencoIdCollArrayTot = count($formazSessElencoIdCollArray);
        $formazSessElencoNomiPack = get_post_meta($post->ID, 'formazSessElencoNomiPack', true);
        $formazSessElencoNomiPackArray = explode(",",$formazSessElencoNomiPack);
        $formazSessElencoDataOraInizio = get_post_meta($post->ID, 'formazSessElencoDataOraInizio', true);
        $formazSessElencoDataOraInizioArray = explode(",",$formazSessElencoDataOraInizio);
        $formazSessElencoSecCons = get_post_meta($post->ID, 'formazSessElencoSecCons', true);
        $formazSessElencoSecConsArray = explode(",",$formazSessElencoSecCons);
        // CONTROLO SE COLLABORTORE ABILITATO
        // echo "Id coll sessioni: $formazSessElencoIdColl<br>";
        ?>
        <div class="wrap pt-0 pt-md-4">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 d-flex justify-content-start align-items-center py-3">
                        <a href='<?php echo home_url(); ?>/elenco-formazione' class='btn-tondo-b me-3'><i class='ph ph-caret-left'></i></a>
                        <h1 class="mb-0"><strong><?php echo $formazTit;?></strong></h1>
                        <input id="frmId" value="<?php echo $frm;?>" class="form-control d-none">
                    </div>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-12 mb-5">
                                <div class="row">
                                    <div class="col-12 col-md-6">
                                        <label for="formazTit">Titolo</label>
                                        <?php if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { ?>
                                            <div class="d-flex justify-content-start align-items-center">
                                                <input type="text" id="formazTit" name="formazTit" class="form-control me-3" value="<?php echo $formazTit;?>">
                                                <button id="btnCambiaFormazTit" type="button" data-bs-toggle='modal' data-bs-target='#cambiaFormazTit' class="bottoncino-arancione" onclick="modFormazTit()"><i class='ph ph-pencil'></i></button>
                                            </div>
                                        <?php } else { ?>
                                            <p class="mb-0 font-600"><?php echo $formazTit;?></p>
                                        <?php }?>
                                    </div>
                                    <div class="col-12 col-md-6 d-flex">
                                        <div class="me-5">
                                            <p class="mb-0">Cliente attuale</p>
                                            <p class="font-600 mt-2"><?php echo $elencoClienti[$formazIdCli];?></p>
                                        </div>
                                            <?php if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { ?>
                                                <div class="me-5">
                                                    <p class="mb-0">Cambia cliente</p>
                                                    <div class="d-flex justify-content-start align-items-center">
                                                        <select class="form-select me-4" id="selCambiaClienteFormaz">
                                                            <option>Scegli...</option>
                                                            <?php 
                                                        foreach ($elencoClienti as $id => $tit) {
                                                            echo "<option value='$id'>$tit</option>";
                                                        }
                                                        ?>
                                                    </select>
                                                    <button id="btnCambiaClienteFormaz" type="button" data-bs-toggle='modal' data-bs-target='#cambiaClienteFormaz' class="bottoncino-verde" style="display:none"><i class='ph ph-check'></i></button>
                                                </div>
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mb-5">
                                <h4>Formatori</h4>
                                <div class="row">
                                    <?php if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { ?>
                                        <div class="col-12 col-md-8">
                                            <p class="mb-0">Elenco formatori abilitati:</p>
                                            <div id="containerCollaboratori" class="p-3 rounded-3 border bg-white">
                                                <?php 
                                                foreach ($elencoCollaboratori as $idColl => $titColl) {
                                                    if (in_array($idColl, $formazElencoCollaboratoriArray)) {
                                                        echo "<button type='button' onclick='eliminaCollaboratoreFormaz($idColl,\"$titColl\")' class='btn btn-arancione me-4 mb-4' data-bs-toggle='modal' data-bs-target='#eliminaCollaboratoreFormaz'>$titColl<i class='ph-fill ph-x-circle ms-2'></i></button>";
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <p class="mb-0">Aggiungi formatori</p>
                                            <div class="d-flex justify-content-start align-items-center">
                                                <select class="form-select me-4" id="selAggiungiCollaboratoreFormaz">
                                                    <option>Scegli...</option>
                                                    <?php 
                                                    foreach ($elencoCollaboratori as $idColl => $titColl) {
                                                        if (!in_array($idColl, $formazElencoCollaboratoriArray)) {
                                                            echo "<option value='$idColl'>$titColl</option>";
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                                <button id="btnAggiungiCollaboratoreFormaz" type="button" data-bs-toggle='modal' data-bs-target='#aggiungiCollaboratoreFormaz' class="bottoncino-verde" style="display:none"><i class='ph ph-check'></i></button>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <div class="col-12">
                                            <p class="mb-0">Elenco formatori abilitati:</p>
                                            <div class="p-3 rounded-3 border bg-white">
                                                <?php 
                                                foreach ($elencoCollaboratori as $idColl => $titColl) {
                                                    if (in_array($idColl, $formazElencoCollaboratoriArray)) {
                                                        echo "<strong class='me-3'>$titColl</strong>";
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="col-12 mb-5">
                                <h4>Corsisti</h4>
                                <div class="row">
                                    <?php if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { ?>
                                        <div class="col-12">
                                            <p class="mb-0">Elenco dipendenti della <?php echo $elencoClienti[$formazIdCli];?>:</p>
                                            <div id="containerCollaboratori" class="p-3 rounded-3 border bg-white">
                                                <div class="table-responsive">
                                                    <table class="table font-14">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col">Nome</th>
                                                                <th scope="col">Cognome</th>
                                                                <th scope="col">Email</th>
                                                                <th scope="col">Telefono</th>
                                                                <th scope="col">Voto</th>
                                                                <th scope="col">Nota</th>
                                                                <th scope="col">Stato</th>
                                                                <th scope="col">Azioni</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php 
                                                            //creo elenco corsisti
                                                            $elencoCorsisti = array();
                                                            $the_queryCorsisti = new WP_Query( array( 'post_type' => 'corsisti', 'post_status' => 'publish','meta_key' => 'corsistaKli', 'meta_value' => $formazIdCli) );
                                                            if ( $the_queryCorsisti->have_posts() ) {
                                                                while ( $the_queryCorsisti->have_posts() ) {
                                                                    $the_queryCorsisti->the_post();
                                                                    $corsistaId = get_the_ID();
                                                                    $corsistaTit = get_the_title();
                                                                    $corsistaContent = get_the_content();
                                                                    $corsistaNome = get_post_meta($post->ID, 'corsistaNome', true);
                                                                    $corsistaCognome = get_post_meta($post->ID, 'corsistaCognome', true);
                                                                    $corsistaEmail = get_post_meta($post->ID, 'corsistaEmail', true);
                                                                    $corsistaTelefono = get_post_meta($post->ID, 'corsistaTelefono', true);
                                                                    $corsistaElencoIDCorsi = get_post_meta($post->ID, 'corsistaElencoIDCorsi', true);
                                                                    $corsistaElencoIDCorsiArray = explode("|",$corsistaElencoIDCorsi);
                                                                    $corsistaElencoIDCorsiArrayTot = count($corsistaElencoIDCorsiArray);
                                                                    $corsistaElencoVoti = get_post_meta($post->ID, 'corsistaElencoVoti', true);
                                                                    $corsistaElencoVotiArray = explode("|",$corsistaElencoVoti);
                                                                    $elencoCorsisti []= $corsistaId;
                                                                    for ($i=0;$i<$corsistaElencoIDCorsiArrayTot;$i++) { 
                                                                        if ($corsistaElencoIDCorsiArray[$i]==$frm) {
                                                                            $corsistaStato = "Iscritto";
                                                                            $corsistaVoto = $corsistaElencoVotiArray[$i];
                                                                            break;
                                                                        } else {
                                                                            $corsistaStato = "Non iscritto";
                                                                        }
                                                                    }
                                                                    switch ($corsistaVoto) {
                                                                        case 0:
                                                                            $coloreStar1 = "text-grigio";
                                                                            $coloreStar2 = "text-grigio";
                                                                            $coloreStar3 = "text-grigio";
                                                                            $coloreStar4 = "text-grigio";
                                                                            $coloreStar5 = "text-grigio";
                                                                            break;
                                                                        case 1:
                                                                            $coloreStar1 = "text-arancione";
                                                                            $coloreStar2 = "text-grigio";
                                                                            $coloreStar3 = "text-grigio";
                                                                            $coloreStar4 = "text-grigio";
                                                                            $coloreStar5 = "text-grigio";
                                                                            break;
                                                                        case 2:
                                                                            $coloreStar1 = "text-arancione";
                                                                            $coloreStar2 = "text-arancione";
                                                                            $coloreStar3 = "text-grigio";
                                                                            $coloreStar4 = "text-grigio";
                                                                            $coloreStar5 = "text-grigio";
                                                                            break;
                                                                        case 3:
                                                                            $coloreStar1 = "text-arancione";
                                                                            $coloreStar2 = "text-arancione";
                                                                            $coloreStar3 = "text-arancione";
                                                                            $coloreStar4 = "text-grigio";
                                                                            $coloreStar5 = "text-grigio";
                                                                            break;
                                                                        case 4:
                                                                            $coloreStar1 = "text-arancione";
                                                                            $coloreStar2 = "text-arancione";
                                                                            $coloreStar3 = "text-arancione";
                                                                            $coloreStar4 = "text-arancione";
                                                                            $coloreStar5 = "text-grigio";
                                                                            break;
                                                                        case 5:
                                                                            $coloreStar1 = "text-arancione";
                                                                            $coloreStar2 = "text-arancione";
                                                                            $coloreStar3 = "text-arancione";
                                                                            $coloreStar4 = "text-arancione";
                                                                            $coloreStar5 = "text-arancione";
                                                                            break;
                                                                            default:
                                                                                $coloreStar1 = "text-grigio";
                                                                                $coloreStar2 = "text-grigio";
                                                                                $coloreStar3 = "text-grigio";
                                                                                $coloreStar4 = "text-grigio";
                                                                                $coloreStar5 = "text-grigio";
                                                                                break;
                                                                    }
                                                                    echo "<tr id='corsista_$corsistaId"."_"."$formazId'>";
                                                                    echo "<td class='corsistaNome'>$corsistaNome</td>";
                                                                    echo "<td class='corsistaCognome'>$corsistaCognome</td>";
                                                                    echo "<td class='corsistaEmail'>$corsistaEmail</td>";
                                                                    echo "<td class='corsistaTelefono'>$corsistaTelefono</td>";
                                                                    echo "<td class='corsistaVoto'>";
                                                                    echo "<div class='d-flex justify-content-start align-items-center'>";
                                                                    echo "<i id='star1' onclick='jQuery(\"#valutaCorsistaId\").val($corsistaId);jQuery(\"#corsistaVoto\").val(1);jQuery(\"#nomeCorsista\").text(\"$corsistaNome $corsistaCognome\");jQuery(\"#votoCorsista\").text(1)' class='ph-fill ph-star font-20 $coloreStar1 star' data-bs-toggle='modal' data-bs-target='#starVoto'></i>";
                                                                    echo "<i id='star2' onclick='jQuery(\"#valutaCorsistaId\").val($corsistaId);jQuery(\"#corsistaVoto\").val(2);jQuery(\"#nomeCorsista\").text(\"$corsistaNome $corsistaCognome\");jQuery(\"#votoCorsista\").text(2)' class='ph-fill ph-star font-20 ms-1 $coloreStar2 star' data-bs-toggle='modal' data-bs-target='#starVoto'></i>";
                                                                    echo "<i id='star3' onclick='jQuery(\"#valutaCorsistaId\").val($corsistaId);jQuery(\"#corsistaVoto\").val(3);jQuery(\"#nomeCorsista\").text(\"$corsistaNome $corsistaCognome\");jQuery(\"#votoCorsista\").text(3)' class='ph-fill ph-star font-20 ms-1 $coloreStar3 star' data-bs-toggle='modal' data-bs-target='#starVoto'></i>";
                                                                    echo "<i id='star4' onclick='jQuery(\"#valutaCorsistaId\").val($corsistaId);jQuery(\"#corsistaVoto\").val(4);jQuery(\"#nomeCorsista\").text(\"$corsistaNome $corsistaCognome\");jQuery(\"#votoCorsista\").text(4)' class='ph-fill ph-star font-20 ms-1 $coloreStar4 star' data-bs-toggle='modal' data-bs-target='#starVoto'></i>";
                                                                    echo "<i id='star5' onclick='jQuery(\"#valutaCorsistaId\").val($corsistaId);jQuery(\"#corsistaVoto\").val(5);jQuery(\"#nomeCorsista\").text(\"$corsistaNome $corsistaCognome\");jQuery(\"#votoCorsista\").text(5)' class='ph-fill ph-star font-20 ms-1 $coloreStar5 star' data-bs-toggle='modal' data-bs-target='#starVoto'></i>";
                                                                    echo "</div>";
                                                                    echo "</td>";
                                                                    echo "<td>";
                                                                    echo "<button type='button' onclick='preparaModificaNotaCorsista($corsistaId,$formazId,\"$corsistaNome $corsistaCognome\")' class='bottoncino-arancione' data-bs-toggle='modal' data-bs-target='#modificaNotaCorsista'><i class='ph ph-pencil'></i></button>";
                                                                    echo "<div class='corsistaContent d-none'>";
                                                                    echo $corsistaContent;
                                                                    echo "</div>";
                                                                    // echo "<div id='corsista_$corsistaId"."_"."$formazId'></div>";
                                                                    echo "</button>";
                                                                    echo "<td class='corsistaStato'>$corsistaStato</td>";
                                                                    echo "<td>";
                                                                    echo "<div class='d-flex justify-content-start align-items-center'>";
                                                                    if ($corsistaStato == "Iscritto") {
                                                                        echo "<button type='button' onclick='jQuery(\"#cancNomeCorsista\").text(\"$corsistaNome $corsistaCognome\");jQuery(\"#cancCorsistaId\").val($corsistaId);jQuery(\"#formazId\").val($formazId)' class='bottoncino-rosso' title='Cancella iscrizione corsista' data-bs-toggle='modal' data-bs-target='#cancellaIscrizioneCorsista'><i class='ph ph-prohibit'></i></button>";
                                                                    } else {
                                                                        echo "<button type='button' onclick='jQuery(\"#iscriviNomeCorsista\").text(\"$corsistaNome $corsistaCognome\");jQuery(\"#iscriviCorsistaId\").val($corsistaId);jQuery(\"#formazId\").val($formazId)' class='bottoncino-verde' title='Iscrivi corsista' data-bs-toggle='modal' data-bs-target='#iscriviCorsista'><i class='ph ph-check'></i></button>";
                                                                    }
                                                                    echo "</div>";
                                                                    echo "</td>";
                                                                    echo "</tr>";
                                                                }
                                                            }
                                                            wp_reset_postdata();
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                    <div id="elencoCorsisti">
                                                        <?php
                                                        // foreach ($elencoCorsisti as $corsista) {
                                                        //     echo "$corsista|";
                                                        // }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>                                        
                                    <?php }?>                                        
                                </div>
                            </div>
                            <div class="col-12 mb-5">
                                <div class="d-flex justify-content-start align-items-center mb-4">
                                    <h4 class="mb-0">Pacchetti</h4>
                                    <button class='bottoncino-verde ms-4' data-bs-toggle='modal' data-bs-target='#nuovoPacc' type="button"><i class='ph-bold ph-plus'></i></button>
                                </div>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr id='elenco_pacchetti'>
                                                <th scope="col">Nome pacchetto</th>
                                                <th scope="col">Durata</th>
                                                <th scope="col">Erogato</th>
                                                <th scope="col">Disponibili</th>
                                                <th scope="col">Scadenza</th>
                                                <th scope="col">Stato</th>
                                                <th scope="col">Azioni</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // echo "elenco pack: $formazElencoNomePack";
                                            $oggi = date_create("Today");//creo data oggi
                                            if (!$formazElencoNomePack || $formazElencoNomePack=="") {
                                                echo "<tr><td colspan='7'><em>Non ci sono pacchetti, aggiungine uno</em></td></tr>";
                                            } else {

                                                for ($f=0;$f<$formazElencoNomePackArrayTot;$f++) {
                                                    // echo "primo pack erogato: $formazElencoErogatoPackArray[$f]";
                                                    // inizio calcolo scadenza
                                                    $scadenza = date_create($formazElencoScadPackArray[$f]);//creo data scadenza
                                                    $deltaScadenza = date_diff($oggi,$scadenza);
                                                    $delta = $deltaScadenza->format("%a");
                                                    if ($scadenza>=$oggi) {
                                                        if ($delta==1) {
                                                            $scadenzaPacc = "<span class='testo-verde'>Attivo (scade tra: $delta giorno)</span>";
                                                        } else {
                                                            if ($delta==0) {
                                                                $scadenzaPacc = "<span class='testo-arancione'>Scade oggi</span>";
                                                            } else {
                                                                $scadenzaPacc = "<span class='testo-verde'>Attivo (scade tra: $delta giorni)</span>";
                                                            }
                                                        }
                                                    } else {
                                                        if ($delta==1) {
                                                            $scadenzaPacc = "<span class='testo-rosso'>Scaduto da $delta giorno</span>";
                                                        } else {
                                                            $scadenzaPacc = "<span class='testo-rosso'>Scaduto da $delta giorni</span>";
                                                        }
                                                        
                                                    }
                                                    // echo "scadenza: $delta<br>";
                                                    // fine calcolo scadenza
                                                    // inizio calcolo durata totale
                                                    $tot = $formazElencoSecPackArray[$f];
                                                    $oreAppo = $tot/60;
                                                    $ore =(int)$oreAppo;
                                                    $min = $tot%60;
                                                    // fine calcolo durata totale
                                                    // inizio calcolo minuti erosi
                                                    $totErog = $formazElencoErogatoPackArray[$f];
                                                    // echo "totErog: $totErog";
                                                    $oreAppoErog = $totErog/60;
                                                    $oreErog =(int)$oreAppoErog;
                                                    $minErog = $totErog%60;
                                                    // fine calcolo minuti erosi
                                                    // inizio calcolo minuti restanti
                                                    $totRest = $tot-$totErog;
                                                    $oreAppoRest = $totRest/60;
                                                    $oreRest =(int)$oreAppoRest;
                                                    // echo "resto: $oreAppoRest";
                                                    $minRest = $totRest%60;
                                                    // fine calcolo minuti restanti
                                                    echo "<tr id='pacc_$f' class='pacc'>";
                                                    echo "<td class='paccNome'>$formazElencoNomePackArray[$f]</td>";
                                                    echo "<td>";
                                                    echo "<span class='paccSec'>$ore h";
                                                    if ($min>0) {
                                                        echo " $min '";
                                                    }
                                                    echo "</span>";
                                                    echo "<span class='d-none totMin'>$formazElencoSecPackArray[$f]</span>";
                                                    echo "</td>";
                                                    echo "<td>";
                                                    echo "<span class='paccErog'>$oreErog h";
                                                    if ($minErog>0) {
                                                        echo " $minErog '";
                                                    }
                                                    echo "</span>";
                                                    echo "<span class='d-none totErog'>$formazElencoErogatoPackArray[$f]</span>";
                                                    echo "</td>";
                                                    echo "<td>";
                                                    echo  "<span class='paccRest'>$oreRest h";
                                                    if ($minRest>0) {
                                                        echo " $minRest '";
                                                    }
                                                    echo "</span>";
                                                    echo "<span class='d-none totRest'>$totRest</span>";
                                                    echo "</td>";
                                                    echo "<td class='paccScad'>$formazElencoScadPackArray[$f]</td>";
                                                    echo "<td class='paccStato'>";
                                                    if ($totRest<=0) {
                                                        $scadenzaPacc = "<span class='testo-rosso font-600'>Esaurito</span>";
                                                    } 
                                                    echo "$scadenzaPacc";
                                                    echo "</td>";
                                                    echo "<td class='paccAzioni'>";
                                                    echo "<div class='d-flex justify-content-start align-items-center'>";
                                                    if ($formazElencoErogatoPackArray[$f]>0) {
                                                        echo "<button title='Pacchetto non eliminabile perché erogato' class='bottoncino-grigio me-4' type='button'><i class='ph ph-trash'></i></button>";
                                                    } else {
                                                        if ($scadenza>=$oggi) {
                                                            if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") {
                                                                echo "<button onclick='jQuery(\"#eliminaPaccNome\").val(\"$formazElencoNomePackArray[$f]\")' class='bottoncino-rosso me-4' data-bs-toggle='modal' data-bs-target='#eliminaPacc' type='button'><i class='ph ph-trash'></i></button>";
                                                            }
                                                        } else {
                                                            echo "<button class='bottoncino-grigio me-4' type='button' titolo='Pacchetto scaduto'><i class='ph ph-trash'></i></button>";
                                                        }
                                                    }
                                                    if ($scadenza>=$oggi) {
                                                        if ($totRest>0) {
                                                            if ($permessoCollaboratore!=0) {
                                                                echo "<button title='Avvia sessione' type='button' class='bottoncino-brand' data-bs-toggle='modal' data-bs-target='#avviaSessione' onclick='avviaSess($f)'><i class='ph-fill ph-play'></i></button>";
                                                            }
                                                        } else {
                                                            echo "<button title='Pacchetto esaurito' type='button' class='bottoncino-grigio'><i class='ph-fill ph-play'></i></button>";
                                                        }
                                                    } else {
                                                        echo "<button title='Pacchetto scaduto' type='button' class='bottoncino-grigio'><i class='ph-fill ph-play'></i></button>";
                                                    }
                                                    echo "</div>";
                                                    echo "</td>";
                                                    echo "</tr>";
                                                }
                                            }
                                            unset($f);
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-12 mb-5">
                                <div class="d-flex justify-content-start align-items-center mb-4">
                                    <h4 class="">Sessioni</h4>
                                    <a class='bottoncino-verde ms-4' href="<?php echo home_url(); ?>/export-sessioni?frmID=<?php echo $frm;?>"><i class='ph ph-file-csv'></i></a>
                                </div>
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr id='elenco_sessioni'>
                                                    <th scope="col">Data</th>
                                                    <th scope="col">Pacchetto</th>
                                                    <th scope="col">Formatore</th>
                                                    <th scope="col">Durata</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // echo "elenco pack: $formazElencoNomePack";
                                                if (!$formazElencoNomePack || $formazElencoNomePack=="") {
                                                    echo "<tr><td colspan='4'><em>Non ci sono sessioni</em></td></tr>";
                                                } else {
                                                    if ($formazSessElencoIdColl && $formazSessElencoIdColl !="") {
                                                        for ($sss=0;$sss<$formazSessElencoIdCollArrayTot;$sss++) {
                                                            echo "<tr class='sessione'>";
                                                            echo "<td>$formazSessElencoDataOraInizioArray[$sss]</td>";
                                                            echo "<td>$formazSessElencoNomiPackArray[$sss]</td>";
                                                            // $qualeUser = get_user($formazSessElencoIdCollArray[$sss]);
                                                            $the_queryRisorsa = new WP_Query( array( 'post_type' => 'risorse', 'page_id' => $formazSessElencoIdCollArray[$sss]) );
                                                            if ( $the_queryRisorsa->have_posts() ) {
                                                                while ( $the_queryRisorsa->have_posts() ) {
                                                                    $the_queryRisorsa->the_post();
                                                                    $risorsaNome = get_post_meta($post->ID, 'risorsaNome', true);
                                                                    $risorsaCognome = get_post_meta($post->ID, 'risorsaCognome', true);
                                                                }
                                                            }
                                                            echo "<td>$risorsaNome $risorsaCognome</td>";
                                                            $durPack = $formazSessElencoSecConsArray[$sss];
                                                            $durPackH = $durPack/60;
                                                            $durPackH =(int)$durPackH;
                                                            $durPackM = $durPack%60;
                                                            echo "<td>$durPackH h $durPackM m</td>";
                                                            echo "</tr>";
                                                            unset($collPack);
                                                        } 
                                                        unset($sss);
                                                    } else {
                                                        echo "<tr><td colspan='4'><em>Non ci sono sessioni</em></td></tr>";
                                                    }
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mb-5">
                                <div class="d-flex justify-content-start align-items-center mb-4">
                                    <h4 class="">Allegati</h4>
                                    <button class='bottoncino-verde ms-4' onclick="jQuery('#aggiungiAllegato').toggleClass('d-none')"><i class='ph ph-plus'></i></button>
                                </div>
                                <div id="aggiungiAllegato" class="p-4 bg-white rounded-5 d-none mb-4">
                                    <p class=""><strong>Aggiungi un allegato</strong></p>
                                    <p class="font-12"><em>Trascina o premi sfoglia</em></p>
                                    <form action="<?php echo home_url(); ?>/carica-file?rdc=vedi-formazione&pTp=frm&pID=<?php echo $frm;?>" method="post" enctype="multipart/form-data" class="d-flex justify-content-start align-items-start">
                                        <input type="file" name="profile_picture" class="form-control me-4 p-4 rounded-3" onchange="jQuery('#btnCaricaAllegato').removeClass('d-none')" style="border:4px dashed #dee2e6;" />
                                        <button title="carica allegato" type="submit" name="submit" class="bottoncino-verde d-none" id="btnCaricaAllegato"><i class="ph-bold ph-upload-simple"></i></button>
                                    </form>
                                </div>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr id='elenco_sessioni'>
                                                <th scope="col">Anterpima</th>
                                                <th scope="col">Nome</th>
                                                <th scope="col">Peso</th>
                                                <th scope="col">Data</th>
                                                <th scope="col">Ora</th>
                                                <th scope="col">Azioni</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $args = array(
                                                    'post_type' => 'attachment',
                                                    'numberposts' => -1,
                                                    'post_status' => null,
                                                    'post_parent' => $frm,
                                                    'orderby' => 'title',
                                                    'order' => 'ASC'
                                            );
                                            $attachments = get_posts( $args );
                                            if ( $attachments ) {
                                                foreach ( $attachments as $attachment ) {
                                                    // $controllo_nome = apply_filters( 'the_title', $attachment->post_title );
                                                    $attachment_metadata = wp_get_attachment_metadata( $attachment->ID );
                                                    $anteprimaIMG = wp_get_attachment_image( $attachment->ID, 'thumbnail' );
                                                    $anteprima = $attachment->guid;
                                                    $IDfile = $attachment->ID;
                                                    $dataOraFile = $attachment->post_date;
                                                    $dataOraFileArray = explode(" ",$dataOraFile);
                                                    $dataFile = $dataOraFileArray[0];
                                                    $oraFile = $dataOraFileArray[1];
                                                    $pesoFile = $attachment_metadata['filesize'];
                                                    $pesoFile = $pesoFile/1000;
                                                    $pesoFile = number_format($pesoFile,0);
                                                    $scomponiNome = explode(".",$attachment->post_title);
                                                    $scomponiNomeTot = count($scomponiNome);
                                                    $tipoFileExt = $scomponiNome[$scomponiNomeTot-1];
                                                    $tipoFile = array_search($tipoFileExt,$icone);
                                                    $nomeFileCompleto = home_url()."/wp-content/uploads/".$attachment->post_title;
                                                    ?>
                                                    <tr>
                                                        <td>
                                                        <?php
                                                        if (!$anteprimaIMG || $tipoFileExt=="pdf") {
                                                            echo "<p style='width:80px' class='text-uppercase text-center font-12 bg-light py-4 mb-0'><i class='ph ph-file$tipoFile font-30 testo-brand'></i></p>";
                                                        } else {
                                                            echo "<div class='ratio ratio-1x1 overflow-hidden' style='width:80px'><a href='$nomeFileCompleto' target='_blank' data-lightbox='image-1'><img src='$anteprima' class=''></a></div></td>";
                                                        } ?>
                                                        </td>
                                                        <td>
                                                            <?php echo $attachment->post_title;?>
                                                        </td>
                                                        <td>
                                                            <?php echo $pesoFile;?> kb
                                                        </td>
                                                        <td>
                                                            <?php echo $dataFile;?>
                                                        </td>
                                                        <td>
                                                            <?php echo $oraFile;?>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex justify-content-start align-items-center">
                                                                <?php if (!$anteprimaIMG || $tipoFileExt=="pdf") { ?>
                                                                    <a type="button" class="bottoncino-verde" title="Scarica allegato" href="<?php echo $nomeFileCompleto;?>" download><i class="ph ph-download-simple"></i></a>
                                                                <?php } else { ?>
                                                                    <a href="<?php echo $nomeFileCompleto;?>" target="_blank" class="bottoncino-brand" data-lightbox="image-1" title="Vedi anteprima"><i class="ph ph-eye"></i></a>
                                                                <?php } ?>
                                                                <a title="elimina allegato" href="<?php echo home_url(); ?>/cancella-file?IDfile=<?php echo $IDfile;?>&rdc=vedi-formazione&pTp=frm&pID=<?php echo $frm;?>" class="ms-3 bottoncino-rosso"><i class="ph ph-trash"></i></a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            } else {
                                                echo "<tr><td colspan='6'><em>Non ci sono allegati</em></td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-12 mb-5">
                                <div class="d-flex justify-content-start align-items-center mb-4">
                                    <h4 class="">Link utili</h4>
                                    <button class='bottoncino-verde ms-4' onclick="jQuery('#aggiungiLink').toggleClass('d-none')"><i class='ph ph-plus'></i></button>
                                </div>
                                <div id="aggiungiLink" class="p-4 bg-white rounded-5 d-none mb-4">
                                    <p class=""><strong>Aggiungi un Link</strong></p>
                                    <form action="<?php echo home_url(); ?>/aggiungi-link-formazione?frm=<?php echo $frm;?>" method="post" enctype="multipart/form-data">
                                        <div class="mb-3">
                                            <label for="nuovoformazLinkNome">Nome</label>    
                                            <input type="text" name="nuovoformazLinkNome" class="form-control" value="" required pattern="[A-Za-z0-9 ]+" title="Puoi inserire solo lettere, numeri e lo spazio"/>
                                        </div>
                                        <div class="mb-3">
                                            <label for="nuovoformazURLNome">URL</label>    
                                            <input type="text" name="nuovoformazURLNome" class="form-control" value="" required pattern="^(http(s)?:\\/\\/)+[\\w\\-\\._~:\\/?#[\\]@!\\$&'\$$\$$\\*\\+,;=.]+$" title="Inserisci un URL valido"/>
                                        </div>
                                        <button title="aggiungi link" type="submit" name="submit" class="btn btn-verde ms-auto">Aggiungi link</button>
                                    </form>
                                </div>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr id='elenco_sessioni'>
                                                <th scope="col">Nome</th>
                                                <th scope="col">URL</th>
                                                <th scope="col">Azioni</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $formazLinkNome = get_post_meta($frm, 'formazLinkNome', true);
                                            $formazURLNome = get_post_meta($frm, 'formazURLNome', true);
                                            $formazLinkNomeArray = explode("|", $formazLinkNome);
                                            $formazURLNomeArray = explode("|", $formazURLNome);
                                            $formazLinkNomeArrayTot = count($formazLinkNomeArray);
                                            if ($formazLinkNome && $formazLinkNome!="" && $formazLinkNomeArrayTot>0) {
                                                for ($link=0;$link<$formazLinkNomeArrayTot;$link++) {
                                                    echo "<tr>";
                                                        echo "<td>";
                                                            echo $formazLinkNomeArray[$link];
                                                            // echo "tot: $formazLinkNomeArrayTot";
                                                        echo "</td>";
                                                        echo "<td>";
                                                            echo "<a href='".home_url()."/$formazURLNomeArray[$link]'>$formazURLNomeArray[$link]</a>";
                                                        echo "</td>";
                                                        echo "<td>";
                                                            echo "<div class='d-flex justify-content-start align-items-center'>";
                                                                echo "<a href='".home_url()."/elimina-link-formazione?frm=$frm&link=$link' class='ms-3 bottoncino-rosso'><i class='ph ph-trash'></i></a>";
                                                            echo "</div>";
                                                        echo "</td>";
                                                    echo "</tr>";   
                                                }
                                            } else {
                                                echo "<tr><td colspan='3'><em>Non ci sono link</em></td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php
    }
}
wp_reset_postdata();
?>

<div class="modal fade" id="avviaSessione" tabindex="-1" aria-labelledby="avviaSessioneLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false" >
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content bg-light">
            <div class="modal-header">
                <h3 class="" id="avviaSessioneLabel">Avvia sessione</h3>
                <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
            </div>
            <div class="modal-body">
                <input id="fid" name="formazId" class="form-control d-none" readonly value="<?php echo $formazId;?>">
                <div class="row">
                    <div class="col-12 col-md-6 mb-3">
                        <p class='mb-2'><em>Data:</em> <span class="font-600 mb-0"><?php echo $oggi->format("Y-m-d");?></span></p>
                        <input type="date" name="sessData" class="form-control d-none" value="<?php echo $oggi->format("Y-m-d");?>" readonly>
                        <p class='mb-2'><em>Nome pacchetto:</em> <span id="sessNomePaccV" class="font-600 mb-0"></span></p>
                        <input id="sessNomePacc" type="text" name="sessNomePacc" class="form-control d-none" value="" readonly>
                        <p class='mb-2'><em>Formatore:</em> <span class="font-600 mb-0"><?php echo $my_user_nome." ".$my_user_cognome;?></span></p>
                        <input type="text" name="sessNomeColl" id="sessNomeColl" class="form-control d-none" value="<?php echo $permessoCollaboratore;?>" readonly>
                        <p class='mb-2'><em>Durata:</em> <span id="sessDurataV" class="font-600 mb-0"></span></p>
                        <input type="number" id="sessDurata" name="sessDurata" class="form-control d-none" value="" readonly>
                        <p class='mb-2'><em>Erogato:</em> <span id="sessErogatoV" class="font-600 mb-0"></span></p>
                        <input type="number" id="sessErogato" name="sessErogato" class="form-control d-none" value="" readonly>
                        <p class='mb-2'><em>Disponibili:</em> <span id="sessRestV" class="font-600 mb-0"></span></p>
                        <input type="number" id="sessRest" name="sessRest" class="form-control d-none" value="" readonly>
                        
                        <input type="text" id="formazElencoErogatoPack" name="formazElencoErogatoPack" class="form-control" value="<?php echo $formazElencoErogatoPack;?>" readonly>
                        <input type="number" id="qualePack" name="qualePack" class="form-control" value="" readonly>
                        <input type="number" id="durataPack" name="durataPack" class="form-control" value="0" readonly>
                    </div>
                    <div class="col-12 col-md-6 mb-3 d-flex justify-content-center align-items-center flex-column">
                        <div class="d-flex justify-content-center align-items-center mb-4">
                            <div class="border rounded-5 bg-white position-relative">
                                <div class="position-absolute top-100 start-50 w-100 d-flex font-12 justify-content-evenly translate-middle pb-4" style="width:320px">
                                    <div class="flex-shrink-0 flex-grow-0 text-center" style="width:106px">ore</div>
                                    <div class="flex-shrink-0 flex-grow-0 text-center" style="width:108px">min</div>
                                    <div class="flex-shrink-0 flex-grow-0 text-center" style="width:106px">sec</div>
                                </div>
                                <div class="mb-0 text-center pb-3 font-60 d-flex" style="width:320px">
                                    <div id="oreRuntime" class="flex-shrink-0 flex-grow-0" style="width:100px">0</div>
                                    <div style="width:10px">:</div>
                                    <div id="minRuntime" class="flex-shrink-0 flex-grow-0" style="width:100px">0</div>
                                    <div style="width:10px">:</div>
                                    <div id="secRuntime" class="flex-shrink-0 flex-grow-0" style="width:100px">0</div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center align-items-center mb-4">
                            <!--  -->
                            <!-- onclick="fermaTimer()" -->
                            <button type="button" class="mx-3 btn btn-verde" id="btnAvviaSessione" onclick="avviaTimer()">Avvia sessione <i class="ph-fill ph-check-circle font-20"></i></button>
                            <button type="button" class="mx-3 btn btn-rosso d-none" data-bs-dismiss="modal" aria-label="Close" id="btnChiudiSessione">Chiudi sessione <i class="ph-fill ph-x-circle font-20"></i></button>
                        </div>
                        <div class="d-flex justify-content-center align-items-center mb-4">
                            <p id="quantoManca" class=""></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="cambiaFormazTit" tabindex="-1" aria-labelledby="cambiaFormazTitLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="cambiaFormazTitLabel">Cambia titolo</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/cambia-titolo-formazione">
                <?php wp_nonce_field('cambia_titolo_formazione_action', 'cambia_titolo_formazione_nonce'); ?>
                <div class="modal-body">
                    <input name="formazId" class="form-control d-none" readonly value="<?php echo $formazId;?>">
                    <div class="row">
                        <div class="col-12 mb-4">
                            <label for="modFormazTit">Scrivi qui il nuovo titolo di questa istanza di formazione</label>
                            <input id="modFormazTit" name="modFormazTit" type="text" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde">Cambia</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="eliminaPacc" tabindex="-1" aria-labelledby="eliminaPaccLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="eliminaPaccLabel">Elimina pacchetto</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/elimina-pacchetto-formazione">
                <div class="modal-body">
                    <input name="formazId" class="form-control d-none" readonly value="<?php echo $formazId;?>">
                    <div class="row">
                        <div class="col-12 mb-4">
                            <label for="eliminaPaccNome">Sei certo di voler eliminare il pacchetto:</label>
                            <input id="eliminaPaccNome" name="eliminaPaccNome" type="text" class="form-control" required>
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

<div class="modal fade" id="nuovoPacc" tabindex="-1" aria-labelledby="nuovoPaccLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="nuovoPaccLabel">Aggiungi un nuovo pacchetto</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/aggiungi-pacchetto-formazione">
                <?php wp_nonce_field('aggiungi_pacchetto_action', 'aggiungi_pacchetto_nonce'); ?>
                <div class="modal-body">
                    <input name="formazId" class="form-control d-none" readonly value="<?php echo $formazId;?>">
                    <input name="cliId" class="form-control d-none" readonly value="<?php echo $formazIdCli;?>">
                    <div class="row">
                        <div class="col-12 mb-4">
                            <label for="nuovoPaccNome">Nome pacchetto</label>
                            <input name="nuovoPaccNome" type="text" class="form-control" required pattern="[A-Za-z0-9 ]+" title="Puoi inserire solo caratteri, numeri e lo spazio">
                        </div>
                        <div class="col-12 col-md-6 mb-4">
                            <p class="mb-0">Durata pacchetto (ore:minuti)</p>
                            <div class="d-flex align-items-center justify-content-start">
                                <input name="nuovoPaccSecOre" type="number" class="form-control me-2" style="width:100px" min="0" required>:<input name="nuovoPaccSecMin" min="0" type="number" max="59" class="form-control ms-2" style="width:100px" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-4">
                            <label for="nuovoPaccScad">Data scadenza pacchetto</label>
                            <input name="nuovoPaccScad" type="date" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde">Aggiungi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="cambiaClienteFormaz" tabindex="-1" aria-labelledby="cambiaClienteFormazLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="cambiaClienteFormazLabel">Cambia cliente a questa istanza di formazione</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/cambia-cliente-formazione">
                <?php wp_nonce_field('cambia_cliente_formazione_action', 'cambia_cliente_formazione_nonce'); ?>
                <div class="modal-body">    
                    <h4 class='tetx-black'>Sei sicuro di voler cambiare il cliente di questa istanza di formazione?</h4>
                    <input id="nuovoCli" name="nuovoCli" class="form-control d-none" readonly value="">
                    <input name="formazId" class="form-control d-none" readonly value="<?php echo $formazId;?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde">Cambia</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="aggiungiCollaboratoreFormaz" tabindex="-1" aria-labelledby="aggiungiCollaboratoreFormazLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="aggiungiCollaboratoreFormazLabel">Aggiungi formatore a questa istanza di formazione</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/aggiungi-collaboratore-formazione">
                <?php wp_nonce_field('aggiungi_collaboratore_action', 'aggiungi_collaboratore_nonce'); ?>
                <div class="modal-body">    
                    <h4 class='tetx-black'>Stai per aggiungere il formatore <span id="nomeCollaboratore" class="font-700 text-black"></span> all'istanza <strong class="text-black"><?php echo $formazTit;?></strong></h4>
                    <input id="nuovoCollaboratore" name="nuovoCollaboratore" class="form-control d-none" readonly value="">
                    <input name="formazId" class="form-control d-none" readonly value="<?php echo $formazId;?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde">Aggiungi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="eliminaCollaboratoreFormaz" tabindex="-1" aria-labelledby="eliminaCollaboratoreFormazLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="eliminaCollaboratoreFormazLabel">Elimina formatore da questa istanza di formazione</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/elimina-collaboratore-formazione">
                <div class="modal-body">    
                    <h4 class='tetx-black'>Stai per eliminare il formatore <span id="eliminaNomeCollaboratore" class="font-700 text-black"></span> dall'istanza <strong class="text-black"><?php echo $formazTit;?></strong></h4>
                    <input id="eliminaCollaboratore" name="eliminaCollaboratore" class="form-control d-none" readonly value="">
                    <input name="formazId" class="form-control d-none" readonly value="<?php echo $formazId;?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-rosso">Elimina</button>
                </div>
            </form>
        </div>
    </div>
</div>



<div class="modal fade" id="starVoto" tabindex="-1" aria-labelledby="starVotoLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="starVotoLabel">Valuta il corsista</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/valuta-corsista">
                <div class="modal-body">    
                    <h4 class='tetx-black'>Sei certo di voler assegnare il voto <span id="votoCorsista" class="font-700 text-black"></span> / 5 al corsista <span id="nomeCorsista" class="font-700 text-black"></span></h4>
                    <input type="number" id="valutaCorsistaId" name="valutaCorsistaId" class="form-control d-none" readonly value="">
                    <input type="number" id="corsistaVoto" name="corsistaVoto" class="form-control d-none" readonly value="">
                    <input type="number" name="formazId" class="form-control d-none" readonly value="<?php echo $formazId;?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde">Valuta</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="cancellaIscrizioneCorsista" tabindex="-1" aria-labelledby="cancellaIscrizioneCorsistaLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="cancellaIscrizioneCorsistaLabel">Cancella iscrizione corsista</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/cancella-corsista">
                <div class="modal-body">
                    <h4 class='tetx-black'>Sei sicuro di voler cancellare l'iscrizione del corsista <span id="cancNomeCorsista" class="font-700 text-black"></span></h4>
                    <input type="number" id="cancCorsistaId" name="cancCorsistaId" class="form-control d-none" readonly value="">
                    <input type="number" name="formazId" class="form-control d-none" readonly value="<?php echo $formazId;?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-rosso">Cancella</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="iscriviCorsista" tabindex="-1" aria-labelledby="iscriviCorsistaLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="iscriviCorsistaLabel">Iscrivi corsista</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/iscrivi-corsista">
                <div class="modal-body">
                    <h4 class='tetx-black'>Sei sicuro di voler iscrivere il corsista <span id="iscriviNomeCorsista" class="font-700 text-black"></span></h4>
                    <input type="number" id="iscriviCorsistaId" name="corsistaId" class="form-control d-noneNo" readonly value="">
                    <input type="number" name="formazId" class="form-control d-noneNo" readonly value="<?php echo $formazId;?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde">Iscrivi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modificaNotaCorsista" tabindex="-1" aria-labelledby="modificaNotaCorsistaLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="modificaNotaCorsistaLabel">Modifica nota del corsista <span id="modificaNotaNomeCorsista" class="font-700 text-black"></span></h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/modifica-nota-corsista">
                <?php wp_nonce_field('update_corsista_intro_nonce', '_wpnonce'); ?>
                <div class="modal-body">
                    <input type="number" id="modNotaCorsistaId" name="corsistaP" class="form-control d-none" readonly value="">
                    <input type="number" name="formazId" class="form-control d-none" readonly value="<?php echo $formazId;?>">
                    <div id="editor" class="h-auto bg-white text-black" style="min-height:200px;border-radius: 0 0 8px 8px">
                        
                    </div>
                    <button type="button" id="btnRegistraNotaCorsista" class="btn btn-brand font-400 position-absolute bottom-0 end-0 me-3 mb-2 d-none">Registra</button>
                    <!-- <textarea id='modNotaCorsistaContent' name='modNotaCorsistaContent' class='form-control d-none'></textarea> -->
                    <div id="message-area" style="margin-top: 20px;"></div>
                </div>
            </form>
        </div>
    </div>
</div>

    <?php } else { 
        get_template_part('pagina-riservata');
     } ?>

<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>

document.addEventListener('DOMContentLoaded', function() {
    const quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Descrizione...',
        // modules: {
        //     toolbar:"#toolbar",
        // }
    });
    // Make quill globally accessible
    window.quill = quill;
});

document.addEventListener('DOMContentLoaded', function() {
        // Wait for quill to be initialized
        setTimeout(function() {
            if (window.quill) {
                window.quill.on('text-change', () => {
                jQuery("#btnRegistraNotaCorsista").removeClass("d-none");
                });
                
                // Set initial content
                var htmlIniziale = jQuery("#modNotaCorsistaContent").val();
                if (htmlIniziale) {
                    jQuery(".ql-editor").html(htmlIniziale);
                }
                jQuery("#btnRegistraNotaCorsista").addClass("d-none");
            }
            
        }, 100);
    });

document.addEventListener('DOMContentLoaded', function() {
    elencoCorsisti = document.getElementById("elencoCorsisti").value;
    // recuperaNoteCorsista(<?php //echo $frm;?>,elencoCorsisti);
});
</script>
<?php get_footer('vuoto');?>