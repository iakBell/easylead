<?php
/*Template name: vedi risorsa*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    // echo "-----------$my_user_id<br>";
    // var se si proviene da vedi-gruppo
    $back = $_GET["bk"];
    $get1 = $_GET["get1"];
    $val1 = $_GET["val1"];

    switch ($ruolo) {
        case "administrator":
            $scadenzaContr = 1;
            $imgProfilo = 1;
            $editImgProfilo = 1;
            $datiAnagrafici = 1;
            $editDatiAnagrafici = "";
            $datiAmministrativi = 1;
            $editDatiAmministrativi = 1;
            $readAzioni = 1;
            $readChat = 1;
            break;
        case "amministrazione":
            $scadenzaContr = 1;
            $imgProfilo = 1;
            $editImgProfilo = 1;
            $datiAnagrafici = 1;
            $editDatiAnagrafici = "";
            $datiAmministrativi = 1;
            $editDatiAmministrativi = 1;
            $readAzioni = 1;
            $readChat = 1;
          break;
        case "agentehr":
            $scadenzaContr = 1;
            $imgProfilo = 1;
            $editImgProfilo = 1;
            $datiAnagrafici = 1;
            $editDatiAnagrafici = "";
            $datiAmministrativi = 1;
            $editDatiAmministrativi = 1;
            $readAzioni = 1;
            $readChat = 1;
          break;
        case "gestore":
            $scadenzaContr = 1;
            $imgProfilo = 1;
            $editImgProfilo = 0;
            $datiAnagrafici = 1;
            $editDatiAnagrafici = "readonly";
            $datiAmministrativi = 0;
            $editDatiAmministrativi = 0;
            $readAzioni = 0;
            $readChat = 1;
          break;
        case "salesmanager":
            $scadenzaContr = 1;
            $imgProfilo = 1;
            $editImgProfilo = 0;
            $datiAnagrafici = 1;
            $editDatiAnagrafici = "readonly";
            $datiAmministrativi = 0;
            $editDatiAmministrativi = 0;
            $readAzioni = 0;
            $readChat = 1;//solo i propri messaggi
          break;
          case "formatore":
            $scadenzaContr = 1;
            $imgProfilo = 1;
            $editImgProfilo = 0;
            $datiAnagrafici = 1;
            $editDatiAnagrafici = "readonly";
            $datiAmministrativi = 0;
            $editDatiAmministrativi = 0;
            $readAzioni = 0;
            $readChat = 1;//solo i propri messaggi
          break;
        case "agente":
        case "storemanager":
            $scadenzaContr = 0;
            $imgProfilo = 1;
            $editImgProfilo = 0;
            $datiAnagrafici = 1;
            $editDatiAnagrafici = "readonly";
            $datiAmministrativi = 0;
            $editDatiAmministrativi = 0;
            $readAzioni = 0;
            $readChat = 0;
            break;
        default:
            $scadenzaContr = 0;
            $imgProfilo = 0;
            $editImgProfilo = 0;
            $datiAnagrafici = 0;
            $editDatiAnagrafici = "readonly";
            $datiAmministrativi = 0;
            $editDatiAmministrativi = 0;
            $readAzioni = 0;
            $readChat = 0;
    }
    // echo "img profilo $imgProfilo<br>";
    // echo "dati anagrafici $datiAnagrafici<br>";

    $risorsaId = $_GET['rsr'];
    // $scadArray = array("1 mese","2 mesi","3 mesi","6 mesi","9 mesi","12 mesi","18 mesi","24 mesi","30 mesi","36 mesi","indeterminato");
    $livelloArray = array("D2","D1","C2","C1","B2","B1","A2","A1","Quadro","nessuno");
    $contrattoArray = array("Part time 25","Part time 40","Part time 50","Part time 75","Full time","Co.Co.Co.","Co.Co.Pro.","Ritenuta d'acconto","Consulenza","Stage","Apprendistato","Partita IVA");
    $province = ['AG' => 'Agrigento','AL' => 'Alessandria','AN' => 'Ancona','AO' => 'Aosta','AR' => 'Arezzo','AP' => 'Ascoli Piceno','AT' => 'Asti','AV' => 'Avellino','BA' => 'Bari','BT' => 'Barletta-Andria-Trani','BL' => 'Belluno','BN' => 'Benevento','BG' => 'Bergamo','BI' => 'Biella','BO' => 'Bologna','BZ' => 'Bolzano','BS' => 'Brescia','BR' => 'Brindisi','CA' => 'Cagliari','CL' => 'Caltanissetta','CB' => 'Campobasso','CE' => 'Caserta','CT' => 'Catania','CZ' => 'Catanzaro','CH' => 'Chieti','CO' => 'Como','CS' => 'Cosenza','CR' => 'Cremona','KR' => 'Crotone','CN' => 'Cuneo','EN' => 'Enna','FM' => 'Fermo','FE' => 'Ferrara','FI' => 'Firenze','FG' => 'Foggia','FC' => 'Forlì-Cesena','FR' => 'Frosinone','GE' => 'Genova','GO' => 'Gorizia','GR' => 'Grosseto','IM' => 'Imperia','IS' => 'Isernia','AQ' => 'L’aquila','SP' => 'La spezia','LT' => 'Latina','LE' => 'Lecce','LC' => 'Lecco','LI' => 'Livorno','LO' => 'Lodi','LU' => 'Lucca','MC' => 'Macerata','MN' => 'Mantova','MS' => 'Massa-Carrara','MT' => 'Matera','ME' => 'Messina','MI' => 'Milano','MO' => 'Modena','MB' => 'Monza e Brianza','NA' => 'Napoli','NO' => 'Novara','NU' => 'Nuoro','OR' => 'Oristano','PD' => 'Padova','PA' => 'Palermo','PR' => 'Parma','PV' => 'Pavia','PG' => 'Perugia','PU' => 'Pesaro e Urbino','PE' => 'Pescara','PC' => 'Piacenza','PI' => 'Pisa','PT' => 'Pistoia','PN' => 'Pordenone','PZ' => 'Potenza','PO' => 'Prato','RG' => 'Ragusa','RA' => 'Ravenna','RC' => 'Reggio Calabria','RE' => 'Reggio Emilia','RI' => 'Rieti','RN' => 'Rimini','RM' => 'Roma','RO' => 'Rovigo','SA' => 'Salerno','SS' => 'Sassari','SV' => 'Savona','SI' => 'Siena','SR' => 'Siracusa','SO' => 'Sondrio','SU' => 'Sud Sardegna','TA' => 'Taranto','TE' => 'Teramo','TR' => 'Terni','TO' => 'Torino','TP' => 'Trapani','TN' => 'Trento','TV' => 'Treviso','TS' => 'Trieste','UD' => 'Udine','VA' => 'Varese','VE' => 'Venezia','VB' => 'Verbano-Cusio-Ossola','VC' => 'Vercelli','VR' => 'Verona','VV' => 'Vibo valentia','VI' => 'Vicenza','VT' => 'Viterbo','EE' => 'Estero'];
    // CARICO TUTTE LE EMITTENTI
    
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
        if ($risorsaId) {
        $the_queryRisorsa = new WP_Query( array( 'post_type' => 'risorse', 'post_status' => 'publish','page_id' => $risorsaId) );
        } else {
            $risorsaNome ="";
            $risorsaCognome = "";
            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert' style='width:fit-content'>ATTENZIONE: la risorsa <span class='text-black font-600'>".$risorsaNome." ".$risorsaCognome."</span> non è stata trovata!<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
        }
        if ( $the_queryRisorsa->have_posts() ) {
            while ( $the_queryRisorsa->have_posts() ) {
                $the_queryRisorsa->the_post();
                $risorsaTit = get_the_title();
                // Usa get_post_field per ottenere il contenuto raw senza filtri WordPress
                // che rimuovono gli attributi onclick per sicurezza
                $risorsaCont = get_post_field('post_content', $risorsaId);
                // echo "-----$risorsaCont<br>";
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
                $risorsaLivello = get_post_meta($post->ID, 'risorsaLivello', true);
                $risorsaTipoContratto = get_post_meta($post->ID, 'risorsaTipoContratto', true);
                $risorsaDurataContratto = get_post_meta($post->ID, 'risorsaDurataContratto', true);
                $risorsaDataScadenzaContratto = get_post_meta($post->ID, 'risorsaDataScadenzaContratto', true);
                $risorsaOffsetScadenzaContratto = get_post_meta($post->ID, 'risorsaOffsetScadenzaContratto', true);
                $risorsaMensile = get_post_meta($post->ID, 'risorsaMensile', true);
                $risorsaRAL = get_post_meta($post->ID, 'risorsaRAL', true);
                $risorsaStato = get_post_meta($post->ID, 'risorsaStato', true);
                $risorsaUser = get_post_meta($post->ID, 'risorsaUser', true);
                $risorsaAlert = get_post_meta($post->ID, 'risorsaAlert', true);
                $risorsaResp = get_post_meta($post->ID, 'risorsaResp', true);
                $qualeResp = get_user( $risorsaResp );
                $nomeResp = $qualeResp->display_name;
                if ($risorsaAlert=="Si" || $risorsaAlert=="No") {
                    wp_update_post(array(
                        'ID' => $risorsaId,
                        'meta_input' => array(
                            'risorsaAlert' => ""
                        )
                    ));
                } else {
                    // risorsaAlert è l'elenco ID (virgola separati): se contiene l'id del current_user, lo rimuovo e aggiorno il meta
                    $risorsaAlert_ids = array_filter(array_map('trim', explode(',', (string) $risorsaAlert)));
                    $risorsaAlert_ids = array_map('intval', $risorsaAlert_ids);
                    if (in_array((int) $my_user_id, $risorsaAlert_ids, true)) {
                        $risorsaAlert_ids = array_values(array_diff($risorsaAlert_ids, array((int) $my_user_id)));
                        $risorsaAlert_new = implode(',', $risorsaAlert_ids);
                        update_post_meta($risorsaId, 'risorsaAlert', $risorsaAlert_new);
                    }
                }
                $qualeUser = get_user( $risorsaUser );
                $nomeUser = $qualeUser->user_login;
                // echo "-----$risorsaUser<br>";
                if ($ruolo=="agente" || $ruolo=="storemanager") {
                    if ($my_user_id!=$risorsaUser) {
                        $imgProfilo = 0;
                        $datiAnagrafici = 0;
                    }
                }
                // negozio e emittente di riferimento della risorsa (tramite user collegato)
                $negozio_rif_id = 0;
                $emittente_rif_id = 0;
                if ( $risorsaUser ) {
                    $q_neg_sm = new WP_Query( array( 'post_type' => 'negozi', 'post_status' => 'publish', 'posts_per_page' => 1, 'meta_query' => array( array( 'key' => 'negSalesmanagerRif', 'value' => $risorsaUser ) ) ) );
                    if ( $q_neg_sm->have_posts() ) {
                        $q_neg_sm->the_post();
                        $negozio_rif_id = get_the_ID();
                        $emittente_rif_id = (int) get_post_meta( get_the_ID(), 'negAziendaRif', true );
                        wp_reset_postdata();
                    } else {
                        $q_neg_all = new WP_Query( array( 'post_type' => 'negozi', 'post_status' => 'publish' ) );
                        while ( $q_neg_all->have_posts() ) {
                            $q_neg_all->the_post();
                            $nid = get_the_ID();
                            $stm = get_post_meta( $nid, 'negStoremanagerRif', true );
                            $ag = get_post_meta( $nid, 'negAgentiRif', true );
                            $stm_arr = $stm ? array_filter( array_map( 'absint', explode( ',', $stm ) ) ) : array();
                            $ag_arr = $ag ? array_filter( array_map( 'absint', explode( ',', $ag ) ) ) : array();
                            if ( in_array( (int) $risorsaUser, $stm_arr, true ) || in_array( (int) $risorsaUser, $ag_arr, true ) ) {
                                $negozio_rif_id = $nid;
                                $emittente_rif_id = (int) get_post_meta( $nid, 'negAziendaRif', true );
                                break;
                            }
                        }
                        wp_reset_postdata();
                    }
                }
                // sistema ragioni sociali
                $risorsaElencoRagSoc = get_post_meta($post->ID, 'risorsaElencoRagSoc', true);
                $risorsaElencoRagSocArray = explode(',', $risorsaElencoRagSoc);
                $risorsaElencoRagSocArrayTot = count($risorsaElencoRagSocArray);
                $risorsaElencoDateAss = get_post_meta($post->ID, 'risorsaElencoDateAss', true);
                $risorsaElencoDateAssArray = explode(',',$risorsaElencoDateAss);
                $ultRagSocId = $risorsaElencoRagSocArray[$risorsaElencoRagSocArrayTot-1];
                for ($rrr=0;$rrr<$tutteEmittentiIDTot;$rrr++) {
                    if ($tutteEmittentiID[$rrr]==$ultRagSocId) {
                        $ultRagSocTit = $tutteEmittentiTit[$rrr];
                        $ultRagSocData = $risorsaElencoDateAssArray[$risorsaElencoRagSocArrayTot-1];
                    }
                }
                //sistema posizioni
                $risorsaPosizione = get_post_meta($post->ID, 'risorsaPosizione', true);//prende ultima posizione inserita
                $risorsaStoricoPosizioni = get_post_meta($post->ID, 'risorsaStoricoPosizioni', true);
                $risorsaStoricoPosizioniArray = explode(",",$risorsaStoricoPosizioni);
                $risorsaStoricoPosizioniArrayTot = count($risorsaStoricoPosizioniArray);
                $risorsaStoricoDatePosizioni = get_post_meta($post->ID, 'risorsaStoricoDatePosizioni', true);
                $risorsaStoricoDatePosizioniArray  = explode(",",$risorsaStoricoDatePosizioni);
                $risorsaPosizioni = array($risorsaStoricoPosizioniArray,$risorsaStoricoDatePosizioniArray);
                // CARICO IMMAGINE
                if ( has_post_thumbnail() ) {
                    $imgEvid = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
                    $imgEvidID = get_post_thumbnail_id();
                }
                // RECUPERO EVENTUALI ALLEGATI
                $args = array(
                        'post_type' => 'attachment',
                        'numberposts' => -1,
                        'post_status' => null,
                        'post_parent' => $risorsaId,
                        'orderby' => 'title',
                        'order' => 'ASC'
                );
                $attachments = get_posts( $args );
                // CARICO EMITTENTE
                // $the_queryEmittente = new WP_Query( array( 'post_type' => 'emittenti', 'page_id' => $risorsaRagSoc ) );
                // if ( $the_queryEmittente->have_posts() ) {
                //     while ( $the_queryEmittente->have_posts() ) {
                //         $the_queryEmittente->the_post();
                //         $risEmittTit = get_the_title();
                //     }
                // }
            }
            wp_reset_postdata();
        } else {
            $risorsaNome ="";
            $risorsaCognome = "";
            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert' style='width:fit-content'>ATTENZIONE: la risorsa <span class='text-black font-600'>".$risorsaNome." ".$risorsaCognome."</span> non è stata trovata!<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
        }
        ?>
    
    
<div class="wrap">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 py-3 mb-3 d-flex align-items-center">
                <?php
                if ($back) {
                    echo "<a href='".home_url()."/$back?$get1=$val1' class='btn-tondo-b me-3'><i class='ph ph-caret-left'></i></a>";
                } else {
                    echo "<a href='".home_url()."/elenco-risorse' class='btn-tondo-b me-3'><i class='ph ph-caret-left'></i></a>";
                }
                ?>
                <h1 class="mb-0"><strong><?php echo $risorsaNome." ".$risorsaCognome;?></strong></h1>
                <?php
                $first_btn = true;
                if ( $negozio_rif_id ) { echo "<a href='" . esc_url( home_url( '/negozio?n=' . $negozio_rif_id ) ) . "' class='bottoncino-brand " . ( $first_btn ? 'ms-auto' : 'ms-2' ) . "' title='Negozio'><i class='ph ph-storefront'></i></a>"; $first_btn = false; }
                if ( $emittente_rif_id ) { echo "<a href='" . esc_url( home_url( '/emittente?e=' . $emittente_rif_id ) ) . "' class='bottoncino-brand " . ( $first_btn ? 'ms-auto' : 'ms-2' ) . "' title='Emittente'><i class='ph ph-building-office'></i></a>"; $first_btn = false; }
                ?>
                <a href="<?php echo esc_url( home_url( '/struttura' ) ); ?>" class="bottoncino-brand <?php echo $first_btn ? 'ms-auto' : 'ms-2'; ?>" title="Struttura"><i class="ph ph-tree-structure"></i></a>
            </div>
            <div class="col-12 mb-3">
                <?php 
                if ($scadenzaContr==1) {

                    $oggi = date_create("Today");//creo data oggi
                    $scadenza = date_create($risorsaDataScadenzaContratto);//creo data scadenza
                    $deltaScadenza = date_diff($oggi,$scadenza);
                    $delta = $deltaScadenza->format("%a");
                    if ($scadenza>$oggi && $delta <=$risorsaOffsetScadenzaContratto) {
                        if ($delta == 1) {
                            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert' style='width:fit-content'>ATTENZIONE: manca $delta giorno alla scadenza del contratto!<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                        } else {
                            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert' style='width:fit-content'>ATTENZIONE: mancano $delta giorni alla scadenza del contratto!<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                        }   
                    } 
                    if ($scadenza<=$oggi ) {
                        if ($delta == 1) {
                            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert' style='width:fit-content'>ATTENZIONE: contratto scaduto da $delta giorno!<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                        } else {
                            echo "<div class='alert alert-danger alert-dismissible fade show' role='alert' style='width:fit-content'>ATTENZIONE: contratto scaduto da $delta giorni!<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
                        }
                    }
                } 
                ?>
            </div>
            <div class='col-12 col-md-3 mb-4'>
                <?php if ($imgProfilo==1) { ?>
                    <h3 class="py-3 text-black">Immagine del profilo</h3>
                    <?php 
                    if ( ! empty( $imgEvid[0] ) ) {
                        echo "<div class='position-relative mb-3'>";
                        echo "<img src='$imgEvid[0]' class='w-100'>";
                        echo "<a href='".home_url()."/cancella-file?IDfile=$imgEvidID&rdc=risorsa&pTp=rsr&pID=$risorsaId' class='bottoncino-rosso position-absolute top-100 start-100 translate-middle'><i class='ph ph-trash'></i></a>";
                        echo "</div>";
                    } else {
                        echo "<p>Nessuna immagine disponibile per questa risorsa</p>";
                    }
                    $daQuando = $risorsaPosizioni[1][0];
                    $daQuandoArr = explode("-",$daQuando);
                    $daQuandoIta = $daQuandoArr[2]."/".$daQuandoArr[1]."/".$daQuandoArr[0];
                    echo "<div class='w-100 mb-3 border-bottom'>".$risorsaPosizioni[0][0]."<br><span class='font-12'> dal ".$daQuandoIta."</span></div>";
                }
                if ($editImgProfilo==1) {
                ?>
                    <p class='mb-2'><strong>Gestisci immagine profilo:</strong></p>
                    <div class='d-flex justify-content-start align-items-start mb-2'>
                        <form action='<?php echo home_url(); ?>/carica-foto?rdc=risorsa&pTp=rsr&pID=<?php echo $risorsaId;?>&ele=risorse' method='post' enctype='multipart/form-data' class='d-flex justify-content-start align-items-start'>
                            <?php wp_nonce_field('carica_foto', '_wpnonce_carica_foto'); ?>
                            <input type='file' name='profile_picture' class='form-control me-4 p-4 rounded-3' onchange="jQuery('#btnCaricaImgProf').removeClass('d-none')" style="border:4px dashed #dee2e6;"/>
                            <button title="carica foto utente" type='submit' name='submit' id='btnCaricaImgProf' class='bottoncino-verde d-none'><i class="ph-bold ph-upload-simple"></i></button>
                        </form>
                    </div>
                    <p class="font-12"><em>Trascina o premi sfoglia</em></p>
                    
                    <h3 class="py-3 text-black">Allegati</h3>
                    <div class='row mb-3'>
                        <?php 
                        if ( $attachments ) {
                            foreach ( $attachments as $attachment ) {
                                // $controllo_nome = apply_filters( 'the_title', $attachment->post_title );
                                $attachment_metadata = wp_get_attachment_metadata( $attachment->ID );
                                $IDfile = $attachment->ID;
                                $pesoFile = $attachment_metadata['filesize'];
                                $nomeFileCompleto = home_url()."/wp-content/uploads/".$attachment->post_title;
                                $pesoFile = $pesoFile/1000;
                                $pesoFile = number_format($pesoFile,0);
                                ?>
                                <div class="col-12 d-flex justify-content-start align-items-center mb-2 pb-1 border-bottom">
                                    <!-- <div class="position-relative">
                                        <?php //echo wp_get_attachment_image( $attachment->ID, 'thumbnail' );?>
                                        <a href="<?php //echo $attachment->post_title;?>" download class="position-absolute top-0 start-100 translate-middle bottoncino-verde" style="box-shadow:4px 4px 8px rgba(0,0,0,0.25)"><i class="ph-bold ph-download-simple"></i></a>
                                    </div> -->
                                    <a href="<?php echo $nomeFileCompleto;?>" class="font-14" target="_blank">
                                        <?php
                                        // echo "<p class='text-center'>";
                                        echo $attachment->post_title;
                                        echo "($pesoFile kb) <i class='ph-bold ph-arrow-square-out font-16'></i>";
                                        // echo "</p>";
                                        ?>
                                    </a>
                                    <a title="elimina allegato" href="<?php echo home_url(); ?>/cancella-file?IDfile=<?php echo $IDfile;?>&rdc=risorsa&pTp=rsr&pID=<?php echo $risorsaId;?>" class="ms-auto btn-trasp testo-rosso"><i class="ph-fill ph-x-circle"></i></a>
                                </div>
                                <?php
                            }
                        } else {
                            echo "<p><em>Non ci sono allegati</em></p>";
                        }
                        ?>
                        <p class="mt-3 pt-3"><strong>Aggiungi un allegato</strong></p>
                        <form action="<?php echo home_url(); ?>/carica-file?rdc=risorsa&pTp=rsr&pID=<?php echo $risorsaId;?>" method="post" enctype="multipart/form-data" class="d-flex justify-content-start align-items-start">
                            <input type="file" name="profile_picture" class="form-control me-4 p-4 rounded-3 mb-2" onchange="jQuery('#btnCaricaAllegato').removeClass('d-none')" style="border:4px dashed #dee2e6;" />
                            <button title="carica allegato" type="submit" name="submit" class="bottoncino-verde d-none" id="btnCaricaAllegato"><i class="ph-bold ph-upload-simple"></i></button>
                        </form>
                        <p class="font-12"><em>Trascina o premi sfoglia</em></p>
                    </div>
                <?php } ?>
            </div>
            <div class="col-12 col-md-9">
                <?php if ($datiAnagrafici==1) { ?>
                    <form method='POST' action='<?php echo home_url(); ?>/modifica-risorsa' id='modRisorsa' class='giallo px-3' enctype='multipart/form-data'>
                        <div class="accordion mb-4" id="accordionPanelsStayOpenExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button font-30" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
                                        Dati anagrafici
                                    </button>
                                </h2>
                                <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show bg-light">
                                    <div class="accordion-body">
                                        <div class='row'>
                                            <div class='col-12'>
                                                <input type='text' name='risorsaId' value='<?php echo $risorsaId;?>' readonly class='form-control d-none'>
                                                <input type='text' name='modRisorsaTit' class='form-control d-none' value='<?php echo $risorsaTit;?>'>
                                            </div>
                                            
                                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                <label for='modrisorsaNome'>Nome</label>
                                                <input type='text' name='modrisorsaNome' class='form-control' value='<?php echo $risorsaNome;?>' <?php echo $editDatiAnagrafici;?>>
                                            </div>
                                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                <label for='modrisorsaCognome'>Cognome</label>
                                                <input type='text' name='modrisorsaCognome' class='form-control' value='<?php echo $risorsaCognome;?>' <?php echo $editDatiAnagrafici;?>>
                                            </div>
                                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                <label for='modrisorsaDataNascita'>Data di nascita</label>
                                                <input type='date' name='modrisorsaDataNascita' class='form-control' value='<?php echo $risorsaDataNascita;?>' <?php echo $editDatiAnagrafici;?>>
                                            </div>
                                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                <label for='modrisorsaComuneNascita'>Comune di nascita</label>
                                                <input type='text' name='modrisorsaComuneNascita' class='form-control' value='<?php echo $risorsaComuneNascita;?>' <?php echo $editDatiAnagrafici;?>>
                                            </div>
                                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                <label for='modrisorsaProvNascita'>Provincia di nascita</label>
                                                <?php if ($editDatiAnagrafici=="readonly") {
                                                    echo "<input type='text' class='form-select' readonly value='$risorsaProvNascita'>";
                                                } else {        
                                                    echo "<select name='modrisorsaProvNascita' class='form-select'>";
                                                    foreach( $province as $k => $v ) {
                                                        if ($k==$risorsaProvNascita) {
                                                            echo "<option value='$k' selected>$v</option>";
                                                        } else {
                                                            echo "<option value='$k'>$v</option>";
                                                        }
                                                    }
                                                    echo "</select>";
                                                }
                                                ?>
                                                <!-- <input type='text' name='modrisorsaProvNascita' class='form-control' value='<?php //echo $risorsaProvNascita;?>'> -->
                                            </div>
                                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                <label for='modrisorsaCittadinanza'>Cittadinanza</label>
                                                <input type='text' name='modrisorsaCittadinanza' class='form-control' value='<?php echo $risorsaCittadinanza;?>' <?php echo $editDatiAnagrafici;?>>
                                            </div>
                                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                <label for='modrisorsaCF'>CF</label>
                                                <input type='text' name='modrisorsaCF' class='form-control' value='<?php echo $risorsaCF;?>' pattern="^[a-zA-Z]{6}[0-9]{2}[a-zA-Z][0-9]{2}[a-zA-Z][0-9]{3}[a-zA-Z]$" <?php echo $editDatiAnagrafici;?>>
                                            </div>
                                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                <label for='modrisorsaIndirizzoResidenza'>Indirizzo di residenza</label>
                                                <input type='text' name='modrisorsaIndirizzoResidenza' class='form-control' value='<?php echo $risorsaIndirizzoResidenza;?>' <?php echo $editDatiAnagrafici;?>>
                                            </div>
                                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                <label for='modrisorsaComuneResidenza'>Comune di residenza</label>
                                                <input type='text' name='modrisorsaComuneResidenza' class='form-control' value='<?php echo $risorsaComuneResidenza;?>' <?php echo $editDatiAnagrafici;?>>
                                            </div>
                                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                <label for='modrisorsaProvResidenza'>Provincia di residenza</label>
                                                <?php if ($editDatiAnagrafici=="readonly") {
                                                    echo "<input type='text' class='form-control' value='$risorsaProvResidenza' readonly>";
                                                } else {
                                                    echo "<select name='modrisorsaProvResidenza' class='form-select'>";
                                                    foreach( $province as $k => $v ) {
                                                        if ($k==$risorsaProvResidenza) {
                                                            echo "<option value='$k' selected>$v</option>";
                                                        } else {
                                                            echo "<option value='$k'>$v</option>";
                                                        }
                                                    }
                                                    echo "</select>";
                                                }
                                                ?>
                                                <!-- <input type='text' name='modrisorsaProvResidenza' class='form-control' value='<?php //echo $risorsaProvResidenza;?>'> -->
                                            </div>
                                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                <label for='modrisorsaCAPResidenza'>CAP di residenza</label>
                                                <input type='number' name='modrisorsaCAPResidenza' class='form-control' value='<?php echo $risorsaCAPResidenza;?>' max="99999" <?php echo $editDatiAnagrafici;?>>
                                            </div>
                                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                <label for='modrisorsaTelefono'>Telefono</label>
                                                <input type='number' name='modrisorsaTelefono' class='form-control' value='<?php echo $risorsaTelefono;?>' <?php echo $editDatiAnagrafici;?>>
                                            </div>
                                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                <label for='modrisorsaEmail'>Email</label>
                                                <input type='email' name='modrisorsaEmail' class='form-control' value='<?php echo $risorsaEmail;?>' <?php echo $editDatiAnagrafici;?>>
                                            </div>
                                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                <label for='modrisorsaEmail'>Collegato allo user</label>
                                                <input type='text' name='risorsaUser' class='form-control' value='<?php echo $nomeUser;?>' <?php echo $editDatiAnagrafici;?> readonly>
                                            </div>
                                            <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                <label for='modrisorsaResp'>Responsabile (opz.)</label>
                                                <?php if ($ruolo=="administrator" || $ruolo=="amministrazione" || $ruolo=="agentehr") {
                                                ?>
                                                <select name='modrisorsaResp' id='modrisorsaResp' class='form-select'>
                                                    <option value='0'>Scegli il responsabile...</option>
                                                    <?php
                                                    $elencoResp = get_users(array('role' => 'salesmanager'));
                                                    foreach ($elencoResp as $resp) {
                                                        if ($resp->ID==$risorsaResp) {
                                                            echo "<option value='".$resp->ID."' selected>".$resp->display_name."</option>";
                                                        } else {
                                                            echo "<option value='".$resp->ID."'>".$resp->display_name."</option>";
                                                        }
                                                    } ?>
                                                </select>
                                                <?php } else { ?>
                                                    <input type='text' name='modrisorsaResp' class='form-control' value='<?php echo $nomeResp;?>' readonly>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php if ($datiAmministrativi==1) { ?>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed font-30" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="false" aria-controls="panelsStayOpen-collapseTwo">
                                            Dati amministrativi
                                        </button>
                                    </h2>
                                    <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse bg-light">
                                        <div class="accordion-body">
                                            <div class='row'>
                                                
                                                <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                    <p class='mb-0 position-relative'>Ragione Sociale attuale<br>
                                                        <?php 
                                                         if ($risorsaElencoRagSoc && $risorsaElencoRagSoc!="") { 
                                                        //     $ultRagSocId =  $risorsaElencoRagSocArrayTot-1;
                                                        //     // echo "$ultRagSocId - <br>";
                                                        //     for ($riso=0;$riso<$tutteEmittentiIDTot;$riso++) {
                                                        //         if ($risorsaElencoRagSocArray[$ultRagSocId]==$tutteEmittentiID[$riso]) {
                                                        //             $ultRagSocTit = $tutteEmittentiTit[$riso];
                                                        //             $ultRagSocData = $risorsaElencoDateAssArray[$riso];
                                                        //         }
                                                        //     }
                                                        // echo "test: $risorsaElencoRagSoc<br>";
                                                        ?>
                                                        <span class='text-black font-700'><?php echo $ultRagSocTit;?></span> <span class='font-12'> dal <?php echo $ultRagSocData;?></span>
                                                        <?php } else { ?>
                                                            <em class="testo-grigio">Nessuna Ragione Sociale disponibile</em>
                                                        <?php } ?>
                                                        <button type="button" class="bottoncino-arancione position-absolute top-50 end-0 translate-middle-y" data-bs-toggle='modal' data-bs-target='#modRagSoc'><i class="ph ph-pencil"></i></button>
                                                    </p>
                                                </div>
                                                <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                    <p class='mb-0 position-relative'>Posizione attuale<br>
                                                    <!-- <input type='text' name='modrisorsaPosizione' class='form-control' value='<?php //echo $risorsaPosizione;?>'> -->
                                                    <span class='text-black font-700'><?php echo $risorsaPosizioni[0][0]."</span> <span class='font-12'> dal ".$daQuandoIta."</span>";?>
                                                        <button type="button" class="bottoncino-arancione position-absolute top-50 end-0 translate-middle-y" data-bs-toggle='modal' data-bs-target='#modPosizioni'><i class="ph ph-pencil"></i></button>
                                                    </p>
                                                </div>
                                                <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                    <label for='modrisorsaLivello'>Livello</label>
                                                    <select name="modrisorsaLivello" class='form-select'>
                                                        <option>Scegli...</option>
                                                        <?php 
                                                        foreach ($livelloArray as $livello) {
                                                            if ($risorsaLivello==$livello) {
                                                                echo "<option value='$livello' selected>$livello</option>";
                                                            } else {
                                                                echo "<option value='$livello'>$livello</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                    <label for='modrisorsaTipoContratto'>Tipo di contratto</label>
                                                    <select name="modrisorsaTipoContratto" class='form-select'>
                                                        <option>Scegli...</option>
                                                        <?php 
                                                        foreach ($contrattoArray as $contratto) {
                                                            if ($risorsaTipoContratto==$contratto) {
                                                                echo "<option value='$contratto' selected>$contratto</option>";
                                                            } else {
                                                                echo "<option value='$contratto'>$contratto</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                    <label for='modRisorsaDurataContratto'>Scadenza del contratto</label>
                                                    <div class="d-flex justify-content-start align-items-center">
                                                        <input type="number" name="modRisorsaDurataContratto" class='form-control' value='<?php echo $risorsaDurataContratto;?>' style="max-width:90px">
                                                        <p class="ms-2 mb-0"><strong>mesi</strong> <em class="font-12">(0 = indeterminato)</em></p>
                                                    </div>
                                                    <!-- <select name="risorsaDurataContratto" class='form-select'>
                                                        <option>Scegli...</option>
                                                        <?php 
                                                        // foreach ($scadArray as $scad) {
                                                        //     if ($risorsaDurataContratto==$scad) {
                                                        //         echo "<option value='$scad' selected>$scad</option>";
                                                        //     } else {
                                                        //         echo "<option value='$scad'>$scad</option>";
                                                        //     }
                                                        // }
                                                        ?>
                                                    </select> -->
                                                </div>
                                                <div class='mb-3 col-12 col-md-6 col-xxl-4'>
                                                    <label for='modrisorsaDataScadenzaContratto'>Data scadenza del contratto</label>
                                                    <input type='date' name='modrisorsaDataScadenzaContratto' class='form-control' value='<?php echo $risorsaDataScadenzaContratto;?>'>
                                                </div>
                                                <div class='mb-3 col-12 col-md-4'>
                                                    <label for='modrisorsaMensile'>Mensile <small>(usa . per i decimali - Es: 1234.56)</small></label>
                                                    <input type='text' name='modrisorsaMensile' class='form-control' value='<?php echo $risorsaMensile;?>'>
                                                </div>
                                                <div class='mb-3 col-12 col-md-4'>
                                                    <label for='modrisorsaRAL'>RAL</label>
                                                    <div class="d-flex align-items-center">
                                                        <input type='number' name='modrisorsaRAL' class='form-control' value='<?php echo $risorsaRAL;?>' max="999" style="max-width:120px">
                                                        <p class="mb-0 ms-3">K</p>
                                                    </div>
                                                </div>
                                                <div class='mb-3 col-12 col-md-4'>
                                                    <label for='modrisorsaStato'>Stato</label>
                                                    <select name="modrisorsaStato" class='form-select'>
                                                        <option>Scegli...</option>
                                                        <?php 
                                                        $modrisorsaStatoArray =  array("Assunto","Licenziato","Dimesso");
                                                        foreach ($modrisorsaStatoArray as $stat) {
                                                            if ($risorsaStato==$stat) {
                                                                echo "<option value='$stat' selected>$stat</option>";
                                                            } else {
                                                                echo "<option value='$stat'>$stat</option>";
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class='mb-3 col-12'>
                                                    <h4 class="col-12">Collega user di sistema</h4>
                                                    <div class="mb-3">
                                                        <div class="d-flex justify-content-start align-items-center mb-3">
                                                            <?php if ($risorsaUser) { ?>
                                                                <p class="mb-0">User collegato: <span id="modrisorsaUserNome"><?php echo $nomeUser;?></span></p>
                                                                <input type='text' name='modrisorsaUser' id='modrisorsaUser' class='form-control d-none' value='<?php echo $risorsaUser;?>' readonly>
                                                            <?php } else { ?>
                                                                <p class="mb-0">User collegato: <span id="modrisorsaUserNome">nessuno</span></p>
                                                                <input type='text' name='modrisorsaUser' id='modrisorsaUser' class='form-control d-none' value='' readonly>
                                                            <?php } ?>
                                                            <button type="button" class="bottoncino-arancione ms-2" onclick="jQuery('#elencoUser').toggle()"><i class="ph-fill ph-folder-open"></i></button>
                                                        </div>
                                                        <div id="elencoUser" style="display:none">
                                                            <div class="d-flex justify-content-start align-items-center flex-wrap p-3 bg-ev-giallo rounded-4">
                                                                <?php
                                                                $elencoUser = get_users( array( 'role__in' => array( 'agente', 'storemanager' ) ) );
                                                                foreach($elencoUser as $userRis) {
                                                                    $userRisID = $userRis->ID;
                                                                    $userRisName = $userRis->user_login;
                                                                    echo "<button type='button' onclick='jQuery(\"#modrisorsaUser\").val($userRisID);jQuery(\"#modrisorsaUserNome\").text(\"$userRisName\");' class='btn btn-alink-b bg-white m-1 border btnLead shadow-sm'>$userRisName</button>";
                                                                }
                                                                ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <?php if ($readAzioni==1) { ?>
                            <div class='form-floating pb-3 d-flex justify-content-evenly align-items-center border-bottom'>
                                <!-- <button type='button' onclick='comunicaRisorsaDaEliminare("$risorsaId","$risorsaNome $risorsaCognome")' class='btn btn-rosso mx-2' data-bs-toggle='modal' data-bs-target='#eliminaRisorsa'><i class='ph-fill ph-trash me-2'></i> Elimina</button> -->
                                <button type='button' onclick='comunicaRisorsaDaEliminare("<?php echo $risorsaId;?>","<?php echo $risorsaNome;?> <?php echo $risorsaCognome;?>")' class='bottoncino-rosso me-4' data-bs-toggle='modal' data-bs-target='#eliminaRisorsa'><i class='ph ph-trash'></i></button>
                                <!-- <button type='submit' class='btn btn-verde'><i class='ph-fill ph-check-circle me-2'></i>Salva</button> -->
                                <button type='submit' class='bottoncino-verde'><i class='ph ph-check'></i></button>
                            </div>
                        <?php } ?>
                    </form>
                <?php } else {
                    echo "<p class='text-center col-12'>Non sei abilitato per vedere la scheda di questa risorsa</p>";
                } ?>
                <?php if ($readChat ==1) { 
                    if ($ruolo == "salesmanager") {
                        echo "<input id='filtroChatSM' type='text' value='$my_user' class='d-none'>";
                    } else {
                        echo "<input id='filtroChatSM' type='text' value='' class='d-none'>";
                    }?>
                    <div class="p-3">
                        <h3 class="py-3 text-black mb-0">Chat</h3>
                        <div class="d-flex justify-content-start align-items-center">
                            <?php if ($ruolo!="salesmanager") { ?>
                                <div class=" mb-3 d-flex justify-content-between align-items-center w-100">
                                    <input type="text" id="chatTitolo" class="form-control font-12 me-2" style="max-width:120px" placeholder="Titolo">
                                    <p class="mb-0 me-2 font-12">Autore</p>
                                    <select class="form-select font-12" id="elencoAutoriChat" name="elencoAutoriChat" onchange="filtraAutoriChat()" style="width:fit-content">
                                        <option value="">Scegli utente...</option>
                                        <?php
                                    $listaUtentiChat = get_users( array( 'role__in' => array( 'amministrazione', 'administrator','gestore','HR' ) ));
                                    foreach ($listaUtentiChat as $utente) {
                                        echo "<option value='$utente->display_name'>$utente->display_name</option>";
                                    }
                                    ?>
                                </select>
                                <!-- <div class="mx-3 divisore-v"></div> -->
                                <i class="ph ph-arrows-out-line-horizontal font-20 mx-3 text-black"></i>
                                <p class="mb-0 me-2 font-12">Filtra dal</p>
                                <input type="date" id="chatDataDal" class="form-control font-12" style="max-width:150px">
                                <p class="mb-0 mx-2 font-12">al</p>
                                <input type="date" id="chatDataAl" class="form-control font-12" style="max-width:150px">
                                <button type="button" class="bottoncino-brand ms-2" onclick="filtraChatData()"><i class="ph-bold ph-faders"></i></button>
                                <button type="button" class="bottoncino-rosso ms-2" onclick="pulisciFiltriChat()"><i class="ph-fill ph-eraser"></i></button>
                            </div>
                            <?php } ?>
                        </div>
                        <form method="POST" action="<?php echo home_url(); ?>/nuovo-messaggio" name="nuovoMsg" onsubmit="return false;">
                            <?php wp_nonce_field('update_chat_nonce', '_wpnonce'); ?>
                            <input name="IDrisorsa" id="IDrisorsa" type="text" value="<?php echo $risorsaId;?>" readonly class="d-none">
                            <input name="IDautore" type="text" value="<?php echo $my_user_id;?>" readonly class="d-none">
                            <input name="nomeAutore" type="text" value="<?php echo $my_user;?>" readonly class="d-none">
                            <input id="msgRispondi" name="msgRispondi" type="text" value="" readonly class="d-none">
                            <div id="msgContainer" class="p-3 border rounded-2 bg-white shadow-sm overflow-y-scroll" style="height:400px">
                                <?php 
                                if ($risorsaCont) {
                                    // Debug: verifica che il contenuto mantenga gli onclick
                                    error_log('Debug - Contenuto chat con onclick: ' . substr($risorsaCont, 0, 200) . '...');
                                    
                                    // $output = htmlspecialchars($risorsaCont, ENT_COMPAT, 'UTF-8');
                                    $contenuto = html_entity_decode($risorsaCont);
                                    // echo $risorsaCont;
                                    echo $contenuto;
                                    // echo "<textarea name='msgPrecedenti' class='w-100 border-0 h-100' readonly>$contenuto</textarea>";
                                } else {
                                    echo "Non ci sono messaggi";
                                }
                                ?>
                            </div>
                            <div class="mx-4 border p-3 bg-light" style="border-radius:0 0 16px 16px;border-top:none !important;box-shadow:0 8px 4px rgba(0,0,0,.27) inset">
                                <p class="mb-2"><small>Scrivi un nuovo messaggio o fai click su uno precedente per rispondere</small></p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="mb-3 d-flex flex-column w-100 me-3">
                                        <input id="msgTitolo" name="msgTitolo" type="text" value="" class="form-control mb-3" placeholder="Titolo dell'argomento">
                                        <textarea class="border-0 bg-white w-100 me-3 form-control" id="msgNuovo" placeholder="..."></textarea>
                                    </div>
                                    <button type="button" id="inviaMsg" onclick="msgInvia('nuovo')" class="bottoncino-verde"><i class="ph-fill ph-paper-plane-right"></i></button>
                                    <button type="button" id="rispMsg" onclick="msgInvia('rispondi')" class="bottoncino-arancione" style="display:none"><i class="ph-fill ph-share-fat" style="transform:scaleX(-1)"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                <?php } ?>
            </div>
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
            <form method="POST" action="<?php echo home_url(); ?>/elimina-risorsa" name="registraEliminaRisorsa" onsubmit="return false;">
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

<div class="modal fade" id="modRagSoc" tabindex="-1" aria-labelledby="modRagSocLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="modRagSocLabel">Modifica Ragioni Sociali</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/modifica-ragioni-sociali-risorsa" name="registraModRagSoc" onsubmit="return false;">
                <div class="modal-body">
                    <div id="ragSocContainer" class="row">
                    <?php
                    if ($risorsaElencoRagSoc && $risorsaElencoRagSoc!="") {
                        for ($rag = 0; $rag < $risorsaElencoRagSocArrayTot; $rag++) {
                            echo "<div id='rag_$rag' class='ragSoc col-12 border-bottom mb-3 pb-2 d-flex justify-content-start align-items-center'>";
                            for ($rrr=0;$rrr<$tutteEmittentiIDTot;$rrr++) {
                                if ($tutteEmittentiID[$rrr]==$risorsaElencoRagSocArray[$rag]) {
                                    echo "<button type='button' class='bottoncino-rosso font-20 me-3' onclick='eliminaRagSoc($rag)'><i class='ph ph-x'></i></button>";
                                    echo "<span class='ragSocNome d-none'>$tutteEmittentiID[$rrr]</span><span class='me-2 font-700'>$tutteEmittentiTit[$rrr]</span> dal <span class='ragSocData ms-2'>$risorsaElencoDateAssArray[$rag]</span>";
                                }
                            }
                            echo "</div>";
                        }
                    }
                    ?>
                    </div>
                    <p class="me-3 font-600">Aggiungi una ragione sociale:</p>
                    <div class="col-12 d-flex justify-content-start align-items-center">
                        <select id="aggRagSocNome" class="aggRagSocNome form-select">
                        <?php
                        // CARICO TUTTE LE AZIENDE
                        $the_queryEmittenti = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish' ) );
                        if ( $the_queryEmittenti->have_posts() ) {
                            while ( $the_queryEmittenti->have_posts() ) {
                                $the_queryEmittenti->the_post();
                                $emittTit = get_the_title();
                                $emittId = get_the_ID();
                                echo "<option value='$emittId'>$emittTit</option>";
                            }
                            wp_reset_postdata();
                        }
                        ?>
                        </select>
                        <!-- <input type="text" class="aggRagSocNome" class="form-control" placeholder="Nome della Ragione sociale"> -->
                        <p class="mb-0 mx-3">dal:</p>
                        <input type="date" class="aggRagSocData form-control" required>
                        <button type="button" class="bottoncino-verde ms-3" onclick="aggiungiRagioniSociali(<?php echo $risorsaElencoRagSocArrayTot;?>)"><i class="ph ph-check"></i></button>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="d-none">
                        <input type='text' name='risorsaId' value='<?php echo $risorsaId;?>' readonly>
                        <input type='text' name='modRisorsaTit' value='<?php echo $risorsaTit;?>' readonly>
                        <input type="text" name="modRagSocRisorsa" value="<?php echo $risorsaElencoRagSoc;?>">
                        <input type="text" name="modRagSocDateRisorsa" value="<?php echo $risorsaElencoDateAss;?>">
                    </div>
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="button" class="btn btn-verde" onclick="document.registraModRagSoc.submit()">Salva</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="modPosizioni" tabindex="-1" aria-labelledby="modPosizioniLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="modPosizioniLabel">Modifica posizioni</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/modifica-posizioni-risorsa" name="registraModPosizioni" onsubmit="return false;">
                <div class="modal-body">
                    <div id="posContainer" class="row">
                    <?php
                    for ($row = 0; $row < $risorsaStoricoPosizioniArrayTot; $row++) {
                        echo "<div id='pos_$row' class='posizione col-12 border-bottom mb-3 pb-2 d-flex justify-content-start align-items-center'>";
                        echo "<button type='button' class='bottoncino-rosso font-20 me-3' onclick='eliminaPosizione($row)'><i class='ph ph-x'></i></button>";
                        echo "<span class='posNome me-2 font-700'>".$risorsaPosizioni[0][$row]."</span> dal <span class='posData ms-2'>".$risorsaPosizioni[1][$row]."</span>";
                        echo "</div>";
                    }
                    ?>
                    </div>
                    <p class="me-3 font-600">Aggiungi una posizione:</p>
                    <div class="col-12 d-flex justify-content-start align-items-center">
                        <input type="text" class="aggPosNome form-control" placeholder="Nome della posizione">
                        <p class="mb-0 mx-3">dal:</p>
                        <input type="date" class="aggPosData form-control" required>
                        <button type="button" class="bottoncino-verde ms-3" onclick="aggiungiPosizione(<?php echo $risorsaStoricoPosizioniArrayTot;?>)"><i class="ph ph-check"></i></button>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="d-none">
                        <input type='text' name='risorsaId' value='<?php echo $risorsaId;?>' readonly>
                        <input type='text' name='modRisorsaTit' value='<?php echo $risorsaTit;?>' readonly>
                        <input type="text" name="modPosizioniRisorsa" value="<?php echo $risorsaStoricoPosizioni;?>">
                        <input type="text" name="modPosizioniDateRisorsa" value="<?php echo $risorsaStoricoDatePosizioni;?>">
                    </div>
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="button" class="btn btn-verde" onclick="document.registraModPosizioni.submit()">Salva</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="condividiMsg" tabindex="-1" aria-labelledby="condividiMsgLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="condividiMsgLabel">Condividi messaggio</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/condividi-messaggio" name="registracondividiMsg" onsubmit="return false;">
                <div class="modal-body">
                    <div class="row">
                        <p class="col-12">Messaggio da condividere:</p>
                        <div class="col-12 bg-light mb-3" style="border-left:10px solid #ddd">
                            <input type='text' name='testoMsgDaCondividere' value='' readonly class="bg-transparent border-0 p-3 w-100">
                            <!-- <p id='testoMsgDaCondividere' class="p-3 mb-0"></p> -->
                        </div>
                        <input type='text' name='risorsaMsgDaCondividere' value='<?php echo $risorsaTit;?>' readonly class="d-none">
                        <input type='text' name='modRisorsaTit' value='<?php echo $risorsaTit;?>' readonly class="d-none">
                        <input type='text' name='risorsaId' value='<?php echo $risorsaId;?>' readonly class="d-none">
                        <p class="col-12">Invialo per email a:</p>
                        <select class="form-select" id="destinatarioEmailMsgCondividi" name="destinatarioEmailMsgCondividi" onchange="attivaCondivisione()" style="width:fit-content">
                            <option>Scegli utente...</option>
                            <?php
                            $listaUtenti = get_users( array( 'role__in' => array( 'amministrazione', 'administrator','gestore','agentehr' ) ));
                            foreach ($listaUtenti as $utente) {
                                echo "<option value='$utente->user_email'>$utente->display_name</option>";
                            }
                            ?>
                        </select>
                        <!-- <input type='text' name='autoreMsgDaCondividere' value='' readonly>
                        <input type='text' name='dataMsgDaCondividere' value='' readonly> -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="button" id="alertBtnCondMsg" class="btn btn-grigio" onclick="alert('Scegli un destinatario')">Condividi</button>
                    <button type="button" id="btnCondMsg" class="btn btn-verde d-none" onclick="document.registracondividiMsg.submit()">Condividi</button>
                </div>
            </form>
        </div>
    </div>
</div>


<?php } else { 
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

<?php if ($ruolo == "salesmanager") { ?>
    <script>
        jQuery(document).ready(function() {
            filtraChatSM();
        });
    </script>
<?php } else { ?>
    <script>
        jQuery(document).ready(function() {
            attivaMsgChat();
        });
    </script>
<?php }?>

<?php get_footer('vuoto');?>


