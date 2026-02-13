<?php
/*Template name: elenco risorse*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_name = $current_user->display_name;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

    // CARICO TUTTE LE AZIENDE
    $the_queryEmittenti = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish' ) );
    if ( $the_queryEmittenti->have_posts() ) {
        $tutteEmittentiTit = array();
        $tutteEmittentiID = array();
        while ( $the_queryEmittenti->have_posts() ) {
            $the_queryEmittenti->the_post();
            $emittTit = get_the_title();
            $emittId = get_the_ID();
            $tutteEmittentiTit []=$emittTit;
            $tutteEmittentiID []=$emittId;
        }
        $tutteEmittentiIDTot = count($tutteEmittentiID);
        wp_reset_postdata();
    }
    $province = ['AG' => 'Agrigento','AL' => 'Alessandria','AN' => 'Ancona','AO' => 'Aosta','AR' => 'Arezzo','AP' => 'Ascoli Piceno','AT' => 'Asti','AV' => 'Avellino','BA' => 'Bari','BT' => 'Barletta-Andria-Trani','BL' => 'Belluno','BN' => 'Benevento','BG' => 'Bergamo','BI' => 'Biella','BO' => 'Bologna','BZ' => 'Bolzano','BS' => 'Brescia','BR' => 'Brindisi','CA' => 'Cagliari','CL' => 'Caltanissetta','CB' => 'Campobasso','CE' => 'Caserta','CT' => 'Catania','CZ' => 'Catanzaro','CH' => 'Chieti','CO' => 'Como','CS' => 'Cosenza','CR' => 'Cremona','KR' => 'Crotone','CN' => 'Cuneo','EN' => 'Enna','FM' => 'Fermo','FE' => 'Ferrara','FI' => 'Firenze','FG' => 'Foggia','FC' => 'Forlì-Cesena','FR' => 'Frosinone','GE' => 'Genova','GO' => 'Gorizia','GR' => 'Grosseto','IM' => 'Imperia','IS' => 'Isernia','AQ' => 'L’aquila','SP' => 'La spezia','LT' => 'Latina','LE' => 'Lecce','LC' => 'Lecco','LI' => 'Livorno','LO' => 'Lodi','LU' => 'Lucca','MC' => 'Macerata','MN' => 'Mantova','MS' => 'Massa-Carrara','MT' => 'Matera','ME' => 'Messina','MI' => 'Milano','MO' => 'Modena','MB' => 'Monza e Brianza','NA' => 'Napoli','NO' => 'Novara','NU' => 'Nuoro','OR' => 'Oristano','PD' => 'Padova','PA' => 'Palermo','PR' => 'Parma','PV' => 'Pavia','PG' => 'Perugia','PU' => 'Pesaro e Urbino','PE' => 'Pescara','PC' => 'Piacenza','PI' => 'Pisa','PT' => 'Pistoia','PN' => 'Pordenone','PZ' => 'Potenza','PO' => 'Prato','RG' => 'Ragusa','RA' => 'Ravenna','RC' => 'Reggio Calabria','RE' => 'Reggio Emilia','RI' => 'Rieti','RN' => 'Rimini','RM' => 'Roma','RO' => 'Rovigo','SA' => 'Salerno','SS' => 'Sassari','SV' => 'Savona','SI' => 'Siena','SR' => 'Siracusa','SO' => 'Sondrio','SU' => 'Sud Sardegna','TA' => 'Taranto','TE' => 'Teramo','TR' => 'Terni','TO' => 'Torino','TP' => 'Trapani','TN' => 'Trento','TV' => 'Treviso','TS' => 'Trieste','UD' => 'Udine','VA' => 'Varese','VE' => 'Venezia','VB' => 'Verbano-Cusio-Ossola','VC' => 'Vercelli','VR' => 'Verona','VV' => 'Vibo valentia','VI' => 'Vicenza','VT' => 'Viterbo'];
    $statiRisorsa = array("Assunto","Licenziato","Dimesso");
    if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator" || $ruolo == "agentehr" || $ruolo == "salesmanager") { 
        // in caso di salesmanager, va individuata una lista di risorse collegate (risorsa -> userid)
        if ($ruolo == "salesmanager") {
            // echo "$my_user_id<br>";
            $userSMRif = new WP_User_Query( array('meta_query' => array( array( 'key' => 'salesmanager', 'value' => $my_name, 'compare'=>'=' )) ));
            $negozianti = $userSMRif->get_results();

            if (!empty($negozianti)) {
                $negoziantiSMRif ="";
                foreach ($negozianti as $negoziante) {
                    $negoziante_info = get_userdata($negoziante->ID);
                    if ($negoziantiSMRif=="") {
                        $negoziantiSMRif .= $negoziante_info->ID;
                    } else {
                        $negoziantiSMRif .= ",$negoziante_info->ID";
                    }
                }
            } else {
                // echo "nessun neg";
            }
            // echo "$negoziantiSMRif<br>";
        }
    ?>
<div class="wrap pt-0 pt-md-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 d-flex justify-content-start align-items-center py-3">
                    <h1 class="mb-0"><strong>Risorse</strong></h1>
                    <?php if ($ruolo == "amministrazione" || $ruolo == "administrator" || $ruolo == "agentehr") { ?>
                        <button title="Nuova risorsa" class='ms-auto bottoncino-verde' data-bs-toggle='modal' data-bs-target='#risorsaNuova'><i class='ph ph-plus'></i></button>
                    <?php } ?>
                </div>
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table font-12">
                            <thead>
                                <tr id='elenco_fornitori'>
                                    <th scope="col">Nome</th>
                                    <th scope="col">Data di nascita</th>
                                    <th scope="col">CF</th>
                                    <th scope="col">Cittadinanza</th>
                                    <th scope="col">Ragione sociale</th>
                                    <th scope="col">Posizione</th>
                                    <th scope="col">Contratto</th>
                                    <th scope="col">Scadenza</th>
                                    <th scope="col">Stato</th>
                                    <th scope="col">Azioni</th><!-- 9 -->
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                if ($ruolo == "salesmanager") {
                                    $the_queryRisorse = new WP_Query( array( 'post_type' => 'risorse', 'post_status' => 'publish','orderby' => 'title','order' => 'ASC','meta_query'=>array(array('key'=>'risorsaResp','value'=>$my_user_id))) );
                                } else{
                                    $the_queryRisorse = new WP_Query( array( 'post_type' => 'risorse', 'post_status' => 'publish','orderby' => 'title','order' => 'ASC',) );
                                }
                                if ( $the_queryRisorse->have_posts() ) {
                                    while ( $the_queryRisorse->have_posts() ) {
                                        $the_queryRisorse->the_post();
                                        $risorsaId = get_the_ID();
                                        $risorsaTit = get_the_title();
                                        $risorsaNome = get_post_meta($post->ID, 'risorsaNome', true);
                                        $risorsaCognome = get_post_meta($post->ID, 'risorsaCognome', true);
                                        $risorsaDataNascita = get_post_meta($post->ID, 'risorsaDataNascita', true);
                                        $risorsaComuneNascita = get_post_meta($post->ID, 'risorsaComuneNascita', true);
                                        $risorsaProvNascita = get_post_meta($post->ID, 'risorsaProvNascita', true);
                                        $risorsaCittadinanza = get_post_meta($post->ID, 'risorsaCittadinanza', true);
                                        $risorsaCF = get_post_meta($post->ID, 'risorsaCF', true);
                                        $risorsaIndirizzoResidenza = get_post_meta($post->ID, 'risorsaIndirizzoResidenza', true);
                                        $risorsaComuneResidenza = get_post_meta($post->ID, 'risorsaComuneResidenza', true);
                                        $risorsaProvResidenza = get_post_meta($post->ID, 'risorsaProvResidenza', true);
                                        $risorsaCAPResidenza = get_post_meta($post->ID, 'risorsaCAPResidenza', true);
                                        $risorsaTelefono = get_post_meta($post->ID, 'risorsaTelefono', true);
                                        $risorsaEmail = get_post_meta($post->ID, 'risorsaEmail', true);
                                        // $risorsaRagSoc = get_post_meta($post->ID, 'risorsaRagSoc', true);
                                        // $risorsaDataAssunzione = get_post_meta($post->ID, 'risorsaDataAssunzione', true);
                                        //sistema rag soc
                                        $risorsaElencoRagSoc = get_post_meta($post->ID, 'risorsaElencoRagSoc', true);
                                        $risorsaElencoRagSocArray = explode(",",$risorsaElencoRagSoc);
                                        $risorsaElencoDateAss = get_post_meta($post->ID, 'risorsaElencoDateAss', true);
                                        $risorsaElencoDateAssArray = explode(",", $risorsaElencoDateAss);
                                        $risorsaPosizione = get_post_meta($post->ID, 'risorsaPosizione', true);
                                        $risorsaStoricoPosizioni = get_post_meta($post->ID, 'risorsaStoricoPosizioni', true);
                                        $risorsaStoricoPosizioniArray = explode(",",$risorsaStoricoPosizioni);
                                        $risorsaLivello = get_post_meta($post->ID, 'risorsaLivello', true);
                                        $risorsaOrarioLavoro = get_post_meta($post->ID, 'risorsaOrarioLavoro', true);// modalità part-time, 9-18,...
                                        $risorsaTipoContratto = get_post_meta($post->ID, 'risorsaTipoContratto', true);// elenco Susanna
                                        $risorsaDataScadenzaContratto = get_post_meta($post->ID, 'risorsaDataScadenzaContratto', true);
                                        $risorsaOffsetScadenzaContratto = get_post_meta($post->ID, 'risorsaOffsetScadenzaContratto', true);
                                        $risorsaMensile = get_post_meta($post->ID, 'risorsaMensile', true);
                                        $risorsaRAL = get_post_meta($post->ID, 'risorsaRAL', true);
                                        $risorsaStato = get_post_meta($post->ID, 'risorsaStato', true);
                                        $risorsaAlert = get_post_meta($post->ID, 'risorsaAlert', true);
                                        // CARICO IMMAGINE
                                        if ( has_post_thumbnail() ) {
                                            $imgEvid = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
                                        }
                                        // // CARICO EMITTENTE
                                        // $the_queryEmittente = new WP_Query( array( 'post_type' => 'emittenti', 'page_id' => $risorsaRagSoc ) );
                                        // if ( $the_queryEmittente->have_posts() ) {
                                        //     while ( $the_queryEmittente->have_posts() ) {
                                        //         $the_queryEmittente->the_post();
                                        //         $risEmittTit = get_the_title();
                                        //     }
                                        // }

                                        $oggi = date_create("Today");//creo data oggi
                                        $scadenza = date_create($risorsaDataScadenzaContratto);//creo data scadenza
                                        $deltaScadenza = date_diff($oggi,$scadenza);
                                        $delta = $deltaScadenza->format("%a");
                                        $deltaRel = $deltaScadenza->format("%R%a");
                                        // $oggiV = $oggi->format();
                                        // echo "delta: $delta | delta rel: $deltaRel | offset: $risorsaOffsetScadenzaContratto | scad: $risorsaDataScadenzaContratto<br>";
                                        // if ($scadenza>$oggi && $delta <=$risorsaOffsetScadenzaContratto) {
                                        if ($deltaRel<=0 && $delta <=$risorsaOffsetScadenzaContratto) {
                                            // echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>ATTENZIONE: mancano $delta giorni alla scadenza del contratto di <a href='/risorsa?rsr=$risorsaId'>$risorsaNome $risorsaCognome</a><button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                                            if ($delta == 1) {
                                                echo "<div class='alert alert-danger alert-dismissible fade show' role='alert' style='width:fit-content'>ATTENZIONE: manca $delta giorno alla scadenza del contratto di <a href='/risorsa?rsr=$risorsaId'>$risorsaNome $risorsaCognome</a><button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                                            } else {
                                                echo "<div class='alert alert-danger alert-dismissible fade show' role='alert' style='width:fit-content'>ATTENZIONE: mancano $delta giorni alla scadenza del contratto di <a href='/risorsa?rsr=$risorsaId'>$risorsaNome $risorsaCognome</a><button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                                            }
                                        } else {
                                            // echo "ERROR<br>";
                                        }
                                        

                                        // INIZIO SCHEDA CLIENTE
                                        echo "<tr id='risorsa_$risorsaId' class='bg-light'>";
                                            echo "<td>";
                                            if ( ! empty( $imgEvid[0] ) ) {
                                                echo "<img src='$imgEvid[0]' class='my-2 me-3 rounded-circle' style='width:100px'>";
                                            }
                                            echo "<span class='risorsaNome'>$risorsaNome</span> <span class='risorsaCognome'>$risorsaCognome</span> (<span class='risorsaId'>$risorsaId</span>)";
                                            if ($risorsaAlert=="Si") {
                                                echo "<i class='ph-fill ph-chat-circle-dots testo-arancione font-20 ms-2'></i>";
                                            }
                                            echo "</td>";
                                            echo "<td><span class='risorsaDataNascita'>$risorsaDataNascita</span></td>";
                                            echo "<td><span class='risorsaCF'>$risorsaCF</span></td>";
                                            echo "<td><span class='risorsaCittadinanza'>$risorsaCittadinanza</span></td>";
                                            for ($emi=0;$emi<$tutteEmittentiIDTot;$emi++) {
                                                if ($tutteEmittentiID[$emi]==$risorsaElencoRagSocArray[0]) {
                                                    $ultimaRagSoc = $tutteEmittentiTit[$emi];
                                                }
                                            }
                                            echo "<td><span class='risorsaRagSoc'>$ultimaRagSoc</span></td>";
                                            echo "<td><span class='risorsaPosizione'>$risorsaStoricoPosizioniArray[0]</span></td>";
                                            echo "<td><span class='risorsaTipoContratto'>$risorsaTipoContratto</span></td>";
                                            echo "<td><span class='risorsaDataScadenzaContratto'>$risorsaDataScadenzaContratto</span></td>";
                                            echo "<td><span class='risorsaStato'>$risorsaStato</span></td>";
                                            echo "<td>";
                                                echo "<div class='d-flex'>";
                                                echo "<a href='/risorsa?rsr=$risorsaId' title='Vedi scheda di $risorsaNome $risorsaCognome' class='bottoncino-arancione mx-2'><i class='ph-fill ph-pencil'></i></a>";
                                                // echo "<button title='Modifica scheda di $risorsaNome $risorsaCognome' onclick='jQuery(\"#risorsaModifica_$risorsaId\").toggle()' class='bottoncino-arancione mx-2'><i class='ph-bold ph-pencil'></i></button>";
                                                echo "<button title='Elimina scheda di $risorsaNome $risorsaCognome' onclick='comunicaRisorsaDaEliminare(\"$risorsaId\",\"$risorsaNome $risorsaCognome\")' class='bottoncino-rosso mx-2' data-bs-toggle='modal' data-bs-target='#eliminaRisorsa'><i class='ph ph-trash'></i></button>";
                                                echo "</div>";
                                            echo "</td>";
                                        echo "</tr>";// FINE SCHEDA RISORSA
                                        $imgEvid="";
                                    }
                                    wp_reset_postdata();
                                    $deltaScadenza="";
                                } else {
                                    echo "<tr><td colspan='10'><em>Non hai ancora risorse collegate a te</em></td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="risorsaNuova" tabindex="-1" aria-labelledby="risorsaNuovaLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="risorsaNuovaLabel">Nuova risorsa</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="/nuova-risorsa" name="registraNuovaRisorsa" onsubmit="return false;">
                    <?php wp_nonce_field('nuova_risorsa_action', '_wpnonce'); ?>
                    <div class="modal-body">
                        <div class="row">
                            <h4 class="col-12">Dati anagrafici</h4>
                            <div class='mb-3 col-12 col-md-6'>
                                <label for='nuovaRisorsaNome'>Nome</label>
                                <input type='text' name='nuovaRisorsaNome' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6'>
                                <label for='nuovaRisorsaCognome'>Cognome</label>
                                <input type='text' name='nuovaRisorsaCognome' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaDataNascita'>Data di nascita</label>
                                <input type='date' name='nuovaRisorsaDataNascita' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaComuneNascita'>Comune di nascita</label>
                                <input type='text' name='nuovaRisorsaComuneNascita' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaProvNascita'>Provincia di nascita</label>
                                <?php
                                    echo "<select name='nuovaRisorsaProvNascita' class='form-select'>";
                                    echo "<option >Scegli...</option>";
                                    foreach( $province as $k => $v ) {
                                        echo "<option value='$k'>$v</option>";
                                    }
                                    echo "</select>";
                                ?>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaCittadinanza'>Cittadinanza</label>
                                <input type='text' name='nuovaRisorsaCittadinanza' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaCF'>CF</label>
                                <input type='text' name='nuovaRisorsaCF' class='form-control' value='' pattern="^[a-zA-Z]{6}[0-9]{2}[a-zA-Z][0-9]{2}[a-zA-Z][0-9]{3}[a-zA-Z]$">
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaIndirizzoresidenza'>Indirizzo di residenza</label>
                                <input type='text' name='nuovaRisorsaIndirizzoresidenza' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaComuneResidenza'>Comune di residenza</label>
                                <input type='text' name='nuovaRisorsaComuneResidenza' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaProvResidenza'>Provincia di residenza</label>
                                <?php
                                    echo "<select name='nuovaRisorsaProvResidenza' class='form-select'>";
                                    echo "<option >Scegli...</option>";
                                    foreach( $province as $k => $v ) {
                                        echo "<option value='$k'>$v</option>";
                                    }
                                    echo "</select>";
                                ?>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaCAPResidenza'>CAP di residenza</label>
                                <input type='text' name='nuovaRisorsaCAPResidenza' class='form-control' value='' max="99999">
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaTelefono'>Telefono</label>
                                <input type='number' name='nuovaRisorsaTelefono' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaEmail'>Email</label>
                                <input type='email' name='nuovaRisorsaEmail' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaResp'>Responsabile (opz.)</label>
                                <select name='nuovaRisorsaResp' class='form-select'>
                                    <option value='0'>Scegli il responsabile...</option>
                                    <?php
                                    $elencoResp = get_users(array('role' => 'salesmanager'));
                                    foreach ($elencoResp as $resp) {
                                        echo "<option value='".$resp->ID."'>".$resp->display_name."</option>";
                                    } ?>
                                </select>
                            </div>
                            <h4 class="col-12">Collega user di sistema</h4>
                            <div class='mb-3 col-12'>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-start align-items-center mb-3">
                                        <p class="mb-0">User collegato: <span id="nuovaRisorsaUserNome">nessuno</span></p>
                                        <input type='text' name='nuovaRisorsaUser' id='nuovaRisorsaUser' class='form-control d-none' value='' readonly>
                                        <button type="button" class="bottoncino-arancione ms-2" onclick="jQuery('#elencoUser').toggle()"><i class="ph-fill ph-folder-open"></i></button>
                                    </div>
                                    <div id="elencoUser" style="display:none">
                                        <div class="d-flex justify-content-start align-items-center flex-wrap p-3 bg-ev-giallo rounded-4">
                                            <?php
                                            $elencoUser = get_users( array( 'role' => 'agente' ) );
                                            foreach($elencoUser as $userRis) {
                                                $userRisID = $userRis->ID;
                                                $userRisName = $userRis->user_login;
                                                echo "<button type='button' onclick='jQuery(\"#nuovaRisorsaUser\").val($userRisID);jQuery(\"#nuovaRisorsaUserNome\").text(\"$userRisName\");' class='btn btn-alink-b bg-white m-1 border btnLead shadow-sm'>$userRisName</button>";
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <h4 class="col-12">Dati amministrativi</h4>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='nuovaRisorsaTipoContratto'>Tipo di contratto</label>
                                <?php $risorsaTipoContrattoArray = array("Part time 25","Part time 40","Part time 50","Part time 75","Full time","Co.Co.Co.","Co.Co.Pro.","Ritenuta d'acconto","Consulenza","Stage","Apprendistato","Partita IVA");
                                echo "<select id='nuovaRisorsaTipoContratto' name='nuovaRisorsaTipoContratto' class='form-select'>";
                                    echo "<option>Scegli...</option>";
                                    foreach ($risorsaTipoContrattoArray as $tipoContratto) {
                                        echo "<option value='$tipoContratto'>$tipoContratto</option>";
                                    }
                                echo "</select>";
                                ?>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='nuovaRisorsaDataScadenzaContratto'>Data di scadenza del contratto</label>
                                <input type='date' name='nuovaRisorsaDataScadenzaContratto' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='nuovaRisorsaOffsetScadenzaContratto'>Giorni prima dell'alert</label>
                                <input type='number' name='nuovaRisorsaOffsetScadenzaContratto' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaRagSoc'>Ragione Sociale</label>
                                <select name='nuovaRisorsaRagSoc' class='form-select'>
                                    <option value='0'>Scegli azienda...</option>
                                    <?php
                                    for ($nrs=0;$nrs<$tutteEmittentiIDTot;$nrs++) {
                                        echo "<option value='$tutteEmittentiID[$nrs]' selected>$tutteEmittentiTit[$nrs]</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaDataAssunzione'>Data di assunzione</label>
                                <input type='date' name='nuovaRisorsaDataAssunzione' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaPosizione'>Posizione</label>
                                <input type='text' name='nuovaRisorsaPosizione' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaStoricoDatePosizioni'>Data inizio posizione</label>
                                <input type='date' name='nuovaRisorsaStoricoDatePosizioni' class='form-control' value=''>
                            </div>
                            
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaLivello'>Livello</label>
                                <?php $risorsaLivelloArray = array("D2","D1","C2","C1","B2","B1","A2","A1","Quadro","nessuno");
                                echo "<select id='nuovaRisorsaLivello' name='nuovaRisorsaLivello' class='form-select'>";
                                    echo "<option>Scegli...</option>";
                                    foreach ($risorsaLivelloArray as $Livello) {
                                        echo "<option value='$Livello'>$Livello</option>";
                                    }
                                echo "</select>";
                                ?>
                            </div>
                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                <label for='nuovaRisorsaDurataContratto'>Scadenza del contratto</label>
                                <div class="d-flex justify-content-start align-items-center">
                                    <input type="number" name="nuovaRisorsaDurataContratto" class='form-control' value='' style="max-width:90px">
                                    <p class="ms-2 mb-0"><strong>mesi</strong> <em class="font-12">(0 = indeterminato)</em></p>
                                </div>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='nuovaRisorsaMensile'>Compenso mensile</label>
                                <input type='text' name='nuovaRisorsaMensile' class='form-control' value=''>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='nuovaRisorsaRAL'>RAL</label>
                                <div class="d-flex align-items-center">
                                    <input type='number' name='nuovaRisorsaRAL' class='form-control' value=''  max="999" style="max-width:120px">
                                    <p class="mb-0 ms-3">K</p>
                                </div>
                            </div>
                            <div class='mb-3 col-12 col-md-4'>
                                <label for='nuovaRisorsaStato'>Stato</label>
                                <?php 
                                echo "<select id='nuovaRisorsaStato' name='nuovaRisorsaStato' class='form-select'>";
                                    echo "<option>Scegli...</option>";
                                    foreach ($statiRisorsa as $stato) {
                                        echo "<option value='$stato'>$stato</option>";
                                    }
                                echo "</select>";
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                        <button type="button" class="btn btn-verde" onclick="document.registraNuovaRisorsa.submit()">Registra</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<div class="modal fade" id="eliminaRisorsa" tabindex="-1" aria-labelledby="eliminaRisorsaLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="" id="eliminaRisorsaLabel">Elimina risorsa</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="/elimina-risorsa" name="registraEliminaRisorsa" onsubmit="return false;">
                    <?php wp_nonce_field('elimina_risorsa_action', '_wpnonce'); ?>
                    <div class="modal-body">
                        <div class="row">
                            <h4>Sei sicuro di voler eliminare la risorsa:<br><span id="eliminaRisorsaTitID" class="text-black"></span></h4>
                                <input type='text' name='eliminaRisorsaID' id="eliminaRisorsaID" value='' class="d-none">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                        <button type="button" class="btn btn-rosso" onclick="document.registraEliminaRisorsa.submit()">Elimina</button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <?php }
} else { ?>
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