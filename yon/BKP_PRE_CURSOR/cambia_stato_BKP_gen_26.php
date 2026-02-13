<?php
/*Template name: cambia stato*/
?>
    <?php get_header('vuoto');?>
<div class="wrap">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Cambia stato</strong></h1>
            </div> 
            <div class="col-12 mb-5">
                <p class="text-center h4 mb-5"><strong>Esito:</strong></p>
                
                <?php 
                $idLeadCambioStato = isset($_POST['idLeadCambioStato']) ? intval($_POST['idLeadCambioStato']) : 0;
                $nuovoStatoLead = isset($_POST['nuovoStatoLead']) ? sanitize_text_field($_POST['nuovoStatoLead']) : '';
                $titoloLeadCambioStato = isset($_POST['titoloLeadCambioStato']) ? sanitize_text_field($_POST['titoloLeadCambioStato']) : '';
                $campagnaProvenienzaCambioStato = isset($_POST['campagnaProvenienzaCambioStato']) ? intval($_POST['campagnaProvenienzaCambioStato']) : 0;
                $statoProvenienzaCambioStato = isset($_POST['statoProvenienzaCambioStato']) ? sanitize_text_field($_POST['statoProvenienzaCambioStato']) : '';
                $agenteLead = isset($_POST['agenteLead']) ? sanitize_text_field($_POST['agenteLead']) : '';
                $daDove = isset($_POST['daDove']) ? sanitize_text_field($_POST['daDove']) : '';

                $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
                if ( $method !== 'POST' ) { echo "<p class='text-center h4 mb-5 text-danger'>Richiesta non valida.</p>"; exit; }
                if ( empty($_POST['cambia_stato_nonce']) || ! wp_verify_nonce( $_POST['cambia_stato_nonce'], 'cambia_stato_action' ) ) {
                    echo "<p class='text-center h4 mb-5 text-danger'>Verifica sicurezza non riuscita.</p>"; exit;
                }
                if ( ! $idLeadCambioStato ) { echo "<p class='text-center h4 mb-5 text-danger'>ID lead mancante.</p>"; exit; }
                $post_to_edit = get_post($idLeadCambioStato);
                if ( ! $post_to_edit || $post_to_edit->post_type !== 'leads' ) { echo "<p class='text-center h4 mb-5 text-danger'>Lead non valido.</p>"; exit; }
                
                if ($statoProvenienzaCambioStato != $nuovoStatoLead) {

                
                $post_arr = array(
                    'ID'   => $idLeadCambioStato,
                    'post_title'  => $titoloLeadCambioStato,
                    'post_status'  => 'publish',
                    'post_type' => 'leads',
                    'meta_input' => array(
                    'statoLead' => $nuovoStatoLead,
                    )
                );?>

                <?php
                // echo "titolo: $nuovoLeadTitolo<br>campagna: $nuovoLeadCampagna<br>tel: $nuovoLeadTel<br>email: $nuovoLeadEmail";
                if ($idLeadCambioStato && $idLeadCambioStato !="" && $nuovoStatoLead && $nuovoStatoLead != "") {
                    $post_upd = wp_update_post( $post_arr, true );
                }
                if (!is_wp_error($post_upd)) {
                    echo "<p class='text-center h4 mb-5'>Hai cambiato stato al lead: <span class='text-brand font-600'>$titoloLeadCambioStato</span>, in: <span class='text-brand font-600'>$nuovoStatoLead</span></p>";
                } else {
                    echo "<p class='text-center h4 mb-5 text-danger'>ERRORE! NON è stato possibile cambiare stato al Lead <span class='text-brand font-600'>$titoloLeadCambioStato</span>. Descrizione dell'errore:<br>";
                    echo $post_upd->get_error_message();
                    echo "</p>";
                }
                ?>
                <!-- INVIO EMAIL -->
                <!-- CARICO LE VARIABILI DELLA CAMPAGNA PER SAPERE A CHI INVIARE LE EMAIL -->
                <?php 
                $the_queryCampProv = new WP_Query( array( 'post_type' => 'campagne', 'page_id' => $campagnaProvenienzaCambioStato ) );
                if ( $the_queryCampProv->have_posts() ) {
                    while ( $the_queryCampProv->have_posts() ) {
                        $the_queryCampProv->the_post();
                        //INIZIO NUOVI CUSTOM FIELD
                        $gestoreCampagna = get_post_meta($post->ID, 'gestoreCampagna', true);//unico
                        $osservatoreCampagna = get_post_meta($post->ID, 'osservatoreCampagna', true);//unico
                        $listaResellerCampagna = get_post_meta($post->ID, 'listaResellerCampagna', true);//multiplo
                        $listaAgentiCampagna = get_post_meta($post->ID, 'listaAgentiCampagna', true);//multiplo
                        $StConfTitolo_Completo = get_post_meta($post->ID, 'StConfTitolo_Completo', true);
                        $StConfAttivo_Completo = get_post_meta($post->ID, 'StConfAttivo_Completo', true);
                        $StConfEN_Completo = get_post_meta($post->ID, 'StConfEN_Completo', true);
                        $StConfER_Completo = get_post_meta($post->ID, 'StConfER_Completo', true);
                        $StConfAg_Completo = get_post_meta($post->ID, 'StConfAg_Completo', true);
                        $StConfEC_Completo = get_post_meta($post->ID, 'StConfEC_Completo', true);
                        $StConfEAlt_Completo = get_post_meta($post->ID, 'StConfEAlt_Completo', true);
                        $StConfElenchiEAlt_Completo = get_post_meta($post->ID, 'StConfElenchiEAlt_Completo', true);

                        $listaResellerCampagnaArray = explode("|", $listaResellerCampagna);
                        $listaResellerCampagnaArrayTot = count($listaResellerCampagnaArray);
                        
                        $listaAgentiCampagnaArray = explode("|", $listaAgentiCampagna);
                        $listaAgentiCampagnaArrayTot = count($listaAgentiCampagnaArray);
                        //FINE NUOVI CUSTOM FIELD

                        //INIZIO VECCHI CUSTOMM FILED
                        // $listaNegoziCampagna = get_post_meta($post->ID, 'listaNegoziCampagna', true);
                        // $listaNegoziCampagnaArray = explode(",", $listaNegoziCampagna);
                        // $totNegozi = count($listaNegoziCampagnaArray);
                        
                        // $listaResellerCampagna = get_post_meta($post->ID, 'listaResellerCampagna', true);
                        
                        $StConfTitolo_Completo = get_post_meta($post->ID, 'StConfTitolo_Completo', true);
                        $StConfTitolo_CompletoArray = explode("|", $StConfTitolo_Completo);
                        $totCicli = count($StConfTitolo_CompletoArray);
                        
                        $StConfAttivo_Completo = get_post_meta($post->ID, 'StConfAttivo_Completo', true);
                        $StConfAttivo_CompletoArray = explode("|", $StConfAttivo_Completo);
                        
                        $StConfEN_Completo = get_post_meta($post->ID, 'StConfEN_Completo', true);
                        $StConfEN_CompletoArray = explode("|", $StConfEN_Completo);
                        
                        $StConfER_Completo = get_post_meta($post->ID, 'StConfER_Completo', true);
                        $StConfER_CompletoArray = explode("|", $StConfER_Completo);
                        
                        $StConfAg_Completo = get_post_meta($post->ID, 'StConfAg_Completo', true);
                        $StConfAg_CompletoArray = explode("|", $StConfAg_Completo);
                        $totAgenti = count($StConfAg_CompletoArray);
                        
                        $StConfEC_Completo = get_post_meta($post->ID, 'StConfEC_Completo', true);
                        $StConfEC_CompletoArray = explode("|", $StConfEC_Completo);
                        
                        $StConfEAlt_Completo = get_post_meta($post->ID, 'StConfEAlt_Completo', true);
                        $StConfEAlt_CompletoArray = explode("|", $StConfEAlt_Completo);
                        $totAlt = count($StConfEAlt_CompletoArray);


                        $StConfElenchiEAlt_Completo = get_post_meta($post->ID, 'StConfElenchiEAlt_Completo', true);
                        $StConfElenchiEAlt_CompletoArray = explode("|", $StConfElenchiEAlt_Completo);
                        //FINE VECCHI CUSTOM FIELD
                    }
                }
                for ($c=0; $c < $totCicli; $c++) {
                    if ($StConfTitolo_CompletoArray[$c]==$nuovoStatoLead) {
                        $qualeCiclo = $c;
                    }
                }
                // echo "ciclo: ".$qualeCiclo;
                //NOME STATO
                // echo "per lo stato ".$StConfTitolo_CompletoArray[$qualeCiclo]."la campagna ha le seguenti regole:<br>";
                //VISIBILITA'
                // echo "visibilità stato: ".$StConfAttivo_CompletoArray[$qualeCiclo]."<br>";
                //
                // INCLUDO LE IMPOSTAZIONI DEL SERVER
                include( get_template_directory() .'/EmailManager.php');

                //SPEDIRE A EMAIL al GESTORE
                // echo "invio email al gestore: ".$StConfEN_Completo[$qualeCiclo]."<br>";
                $indirizzoG = "";
                if ($StConfEN_Completo[$qualeCiclo]=='s') {
                    // echo "recupero email gestore...<br>";// RIATTIVARE SE SERVE
                    $gestore = get_user_by('login',$gestoreCampagna);
                    $indirizzoG = $gestore->user_email;
                    
                    $oggettoG = "EasyLead: un lead ha cambiato stato";
                    $testoEmailG = "Salve ".$gestore->user_login.",<br>la richiesta ".$titoloLeadCambioStato." si trova ora in stato: ".$nuovoStatoLead."<br>Il team di EasyLead";
                    $emailHelperG = new EmailManager();
                    $emailHelperG->TestEmail($oggettoG,$indirizzoG,$testoEmailG);
                    if ($emailHelperG==true) {
                        // echo "<p class='text-center'>Email al Gestore inviata</p>";
                    } else {
                        // echo "<p class='text-center'>Esito: ERRORE, email al Gestore non inviata</p>";
                    }
                }


                //SPEDIRE A EMAIL AL RESELLER DELL'AGENTE
                // $indirizzo = "";
                if ($StConfER_CompletoArray[$qualeCiclo]=='s') {
                    // for ($rese =0; $rese <$listaResellerCampagnaArrayTot; $rese++) {
                    //     echo "recupero email reseller...<br>";
                    //     $reseller = get_user_by('login',$listaResellerCampagnaArray[$rese]);
                    //     $indirizzoR [] = $reseller->user_email;
                    // }
                    $agenteXReseller = get_user_by('login',$agenteLead);
                    // echo "Agente x res: $agenteXReseller->display_name";// RIATTIVARE SE SERVE
                    $nomeResellerTemp = $agenteXReseller->reseller;
                    // echo "Nome reseller temp: $nomeResellerTemp";
                    $nomeReseller = get_user_by('login',$nomeResellerTemp);
                    // echo "Nome reseller da estrazione user: $nomeReseller->display_name";
                    $indirizzoR = $nomeReseller->user_email;
                    // echo "email reseller da estraz user: $indirizzoR";
                    
                    $oggettoR = "EasyLead: un item ha cambiato stato";
                    $testoEmailR = "Salve,<br>l'item ".$titoloLeadCambioStato." si trova ora in stato: ".$nuovoStatoLead."<br>Il team di EasyLead";
                    $emailHelperR = new EmailManager();
                    $emailHelperR->TestEmail($oggettoR,$indirizzoR,$testoEmailR);
                    if ($emailHelperR==true) {
                        // echo "<p class='text-center'>Email inviata ai reseller</p>";
                    } else {
                        // echo "<p class='text-center'>Esito: ERRORE, email non inviata ai reseller</p>";
                    }
                }
                
                //SPEDIRE A EMAIL al reseller ----------------------_____> OSSERVATORE
                // echo "invio email al reseller: ".$StConfER_CompletoArray[$qualeCiclo]."<br>";
                // $indirizzoR = "";
                // if ($StConfER_CompletoArray[$qualeCiclo]=='s') {
                //     echo "recupero email reseller...<br>";
                //     $reseller = get_user_by('login',$listaResellerCampagna);
                //     $indirizzoR .= $reseller->user_email;
                    
                //     $oggettoR = "EasyLead: un item ha cambiato stato";
                //     $testoEmailR = "Salve,<br>l'item ".$titoloLeadCambioStato." si trova ora in stato: ".$nuovoStatoLead."<br>Il team di EasyLead";
                //     $emailHelperR = new EmailManager();
                //     $emailHelperR->TestEmail($oggettoR,$indirizzoR,$testoEmailR);
                //     if ($emailHelperR==true) {
                //         // echo "<p class='text-center'>Email inviata</p>";
                //     } else {
                //         // echo "<p class='text-center'>Esito: ERRORE, email non inviata</p>";
                //     }
                // }
                
                //SPEDIRE EMAIL ALL'AGENTE DEL SINGOLO LEAD
                // echo "invio email all'agente: ".$agenteLead."<br>";
                if ($StConfAg_CompletoArray[$qualeCiclo]=='s') {
                    echo "recupero email agente...<br>";
                    $agente = get_user_by('login',$agenteLead);
                    $indirizzoAg = $agente->user_email;
                    
                    $oggettoAg = "EasyLead: un item ha cambiato stato";
                    $testoEmailAg = "Salve,<br>l'item ".$titoloLeadCambioStato." si trova ora in stato: ".$nuovoStatoLead."<br>Il team di EasyLead";
                    $emailHelperAg = new EmailManager();
                    $emailHelperAg->TestEmail($oggettoAg,$indirizzoAg,$testoEmailAg);
                    if ($emailHelperAg==true) {
                        // echo "<p class='text-center'>Email inviata</p>";
                    } else {
                        // echo "<p class='text-center'>Esito: ERRORE, email non inviata</p>";
                    }
                }

                //SPEDIRE A EMAIL al CLIENTE (che sta nel lead = emailCliente)
                // echo "invio email al cliente: ".$StConfEC_CompletoArray[$qualeCiclo]."<br>";
                $indirizzoC = "";
                if ($StConfEC_CompletoArray[$qualeCiclo]=='s') {
                    // echo "recupero email cliente...<br>";
                    $the_queryLead = new WP_Query( array( 'post_type' => 'leads', 'page_id' => $idLeadCambioStato ) );
                    if ( $the_queryLead->have_posts() ) {
                        while ( $the_queryLead->have_posts() ) {
                            $the_queryLead->the_post();
                            $emailCliente = get_post_meta($post->ID, 'emailCliente', true);
                            $indirizzoC .= $emailCliente;
                        }
                    }
                    
                    $oggettoC = "EasyLead: la tua richiesta ha cambiato stato";
                    $testoEmailC = "Salve,<br>la richiesta ".$titoloLeadCambioStato." si trova ora in stato: ".$nuovoStatoLead."<br>Il team di EasyLead";
                    $emailHelperC = new EmailManager();
                    $emailHelperC->TestEmail($oggettoC,$indirizzoC,$testoEmailC);
                    if ($emailHelperC==true) {
                        // echo "<p class='text-center'>Email inviata</p>";
                    } else {
                        // echo "<p class='text-center'>Esito: ERRORE, email non inviata</p>";
                    }
                }
                //SPEDIRE A EMAIL a INDIRIZZI ALTERNATIVI (che sta nel lead = emailCliente)
                // echo "invio email a indirizzi alternativi: ".$StConfEAlt_CompletoArray[$qualeCiclo]."<br>";
                // $indirizzoAlt = "";
                if ($StConfEAlt_CompletoArray[$qualeCiclo]=='s') {
                    $arrayEmailAlt = explode(",", $StConfElenchiEAlt_CompletoArray[$qualeCiclo]);
                    $totEmailAlt = count($arrayEmailAlt);
                    for ($emA = 0; $emA <$totEmailAlt; $emA++) {
                        $indirizzoAlt[] = $arrayEmailAlt[$emA];
                        // echo $arrayEmailAlt[$emA];
                    }
                    $oggettoAlt = "EasyLead: un item ha cambiato stato";
                    $testoEmailAlt = "Salve,<br>l'item ".$titoloLeadCambioStato." si trova ora in stato: ".$nuovoStatoLead."<br>Il team di EasyLead";
                    $emailHelperAlt = new EmailManager();
                    $emailHelperAlt->TestEmail($oggettoAlt,$indirizzoAlt,$testoEmailAlt);
                    if ($emailHelperAlt==true) {
                        // echo "<p class='text-center'>Email inviata</p>";
                    } else {
                        // echo "<p class='text-center'>Esito: ERRORE, email non inviata</p>";
                    }
                }

                ?>
            </div> 
            <?php } else {
                echo "<p class='text-center'>Attenzione: lo stato di partenza è uguale a quello di destinazione, quindi non è stato effettuato alcuno spostamento</p>";
                }?>
                <?php if ($daDove == "plancia") { ?>
                    
                    <div class="d-flex justify-content-center align-items-center flex-column">
                        <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                        <p class="text-center mt-3">Aggiornamento in corso...</p>
                        <script>
                            setTimeout(function() {
                                location.href = "<?php echo home_url(); ?>/plancia-leads";
                            }, 2500);
                        </script>
                    </div>
                    
                <?php } else { ?>
                    <div class="d-flex justify-content-center align-items-center flex-column">
                        <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                        <p class="text-center mt-3">Aggiornamento in corso...</p>
                        <script>
                            setTimeout(function() {
                                location.href = "<?php echo home_url(); ?>/elenco-leads?camp=<?php echo $campagnaProvenienzaCambioStato;?>";
                            }, 2500);
                        </script>
                    </div>

                <?php } ?>

        </div>
    </div>
</div>



<?php get_footer('vuoto');?>