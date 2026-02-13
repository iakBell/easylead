<?php
/*Template name: gestisci campagna*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

    if ($ruolo == "gestore" || $ruolo == "amministrazione" || $ruolo == "administrator") { 
        $campID = $_GET["campID"];
        if ($campID && $campID !="") {

            $the_queryCampagna = new WP_Query( array( 'post_type' => 'campagne', 'page_id' => $campID));
            if ( $the_queryCampagna->have_posts() ) {
                while ( $the_queryCampagna->have_posts() ) {
                    $the_queryCampagna->the_post();
                    // $isPipeline = get_post_meta($post->ID, 'isPipeline', true);//unico
                    // $pipelineFunnel = get_post_meta($post->ID, 'pipelineFunnel', true);//unico
                    // $pipelineOrdine = get_post_meta($post->ID, 'pipelineOrdine', true);//unico
                    $campTit = get_the_title();
                    $gestoreCampagna = get_post_meta($post->ID, 'gestoreCampagna', true);//unico
                    $osservatoreCampagna = get_post_meta($post->ID, 'osservatoreCampagna', true);//unico
                    // reseller
                    $listaResellerCampagna = get_post_meta($post->ID, 'listaResellerCampagna', true);//multiplo
                    $listaResellerCampagnaArray = explode("|",$listaResellerCampagna);
                    // agenti
                    $listaAgentiCampagna = get_post_meta($post->ID, 'listaAgentiCampagna', true);//multiplo
                    $listaAgentiCampagnaArray = explode("|",$listaAgentiCampagna);
                    // titoli
                    $StConfTitolo_Completo = get_post_meta($post->ID, 'StConfTitolo_Completo', true);
                    $StConfTitolo_CompletoArray = explode("|",$StConfTitolo_Completo);
                    // attivo
                    $StConfAttivo_Completo = get_post_meta($post->ID, 'StConfAttivo_Completo', true);
                    $StConfAttivo_CompletoArray = explode("|",$StConfAttivo_Completo);
                    // email gestore
                    $StConfEN_Completo = get_post_meta($post->ID, 'StConfEN_Completo', true);
                    $StConfEN_CompletoArray = explode("|",$StConfEN_Completo);
                    // email reseller
                    $StConfER_Completo = get_post_meta($post->ID, 'StConfER_Completo', true);
                    $StConfER_CompletoArray = explode("|",$StConfER_Completo);
                    // email agente
                    $StConfAg_Completo = get_post_meta($post->ID, 'StConfAg_Completo', true);
                    $StConfAg_CompletoArray = explode("|",$StConfAg_Completo);
                    // email cliente
                    $StConfEC_Completo = get_post_meta($post->ID, 'StConfEC_Completo', true);
                    $StConfEC_CompletoArray = explode("|",$StConfEC_Completo);
                    // email persoanlizzate
                    $StConfEAlt_Completo = get_post_meta($post->ID, 'StConfEAlt_Completo', true);
                    $StConfEAlt_CompletoArray = explode("|",$StConfEAlt_Completo);
                    // elenchi email personalizzate
                    $StConfElenchiEAlt_Completo = get_post_meta($post->ID, 'StConfElenchiEAlt_Completo', true);
                    $StConfElenchiEAlt_CompletoArray = explode("|",$StConfElenchiEAlt_Completo);
                    // testi di cortesia
                    $gestAtt = "(gestore attuale: <span class='text-black'>$gestoreCampagna</span>)";
                    $gestOss = "(partner attuale: <span class='text-black'>$osservatoreCampagna</span>)";
                }
            }
        } else {
            // STABILIRE LE CONDIZIONI SE LA CAMPAGNA È NUOVA
            $gestoreCampagna = "";
            $osservatoreCampagna = "";
            $listaResellerCampagna = "";
            $listaAgentiCampagna = "";
            $StConfTitolo_Completo = "";
            $StConfTitolo_CompletoArray = [];
            $StConfAttivo_Completo = "";
            $StConfAttivo_CompletoArray = [];
            $StConfEN_Completo = "";
            $StConfEN_CompletoArray = [];
            $StConfER_Completo = "";
            $StConfER_CompletoArray = [];
            $StConfAg_Completo = "";
            $StConfAg_CompletoArray = [];
            $StConfEC_Completo = "";
            $StConfEC_CompletoArray = [];
            $StConfEAlt_Completo = "";
            $StConfEAlt_CompletoArray = [];
            $StConfElenchiEAlt_Completo = "";
            $StConfElenchiEAlt_CompletoArray = [];
            $gestAtt = "";
            $gestOss = "";
        }
    ?>
        
    <div class="wrap pt-0 pt-md-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 d-flex justify-content-start align-items-center mb-5">
                    <?php if ($campID && $campID !="") {
                        echo "<h1 class='mb-0'><strong>Modifica campagna <span class='text-black'>$campTit</span></strong></h1>";
                    } else {
                        echo "<h1 class='mb-0'><strong>Nuova campagna</strong></h1>";
                    } ?>
                </div>
                <div class="col-12 bg-rosso my-4 d-none">
                    <p class="text-white font-600 text-center my-4">PAGINA IN LAVORAZIONE - NON UTILIZZARE</p>
                </div>
                <form method="POST" action="<?php echo home_url(); ?>/modifica-campagna" enctype="multipart/form-data" name="modCamp" onsubmit="return false;" class="col-12">
                    <div class="row">
                        <?php if (!$campTit || $campTit =="") { ?>
                            <div class="col-12">
                                <h3>Nome campagna</h3>
                            </div>
                            <div class="col-12 mb-4">
                                <input type="text" id="campTit" name="campTit" value="" class="form-control">
                            </div>
                            <?php } else {
                            echo "<input type='text' id='campTit' name='campTit' value='$campTit' class='form-control d-none'>";
                            echo "<input type='text' id='campID' name='campID' value='$campID' class='form-control d-none'>";
                        } ?>
                        <div class="col-12">
                            <h3>Utenti</h3>
                        </div>
                        <div class="col-12 col-md-4 mb-4">
                            <label for="gestoreCampagna" class="mb-2">Scegli gestore <?php echo $gestAtt;?></label>
                            <select id="gestoreCampagna" name="gestoreCampagna" class="form-select">
                                <?php 
                                $listaGestori = get_users( array( 'role' => 'gestore' ) );
                                foreach($listaGestori as $gestore) {
                                    if($gestore->display_name == $gestoreCampagna) { ?>
                                        <option value="<?php echo $gestore->display_name; ?>" selected><?php echo $gestore->display_name; ?></option>
                                    <?php } else { ?>
                                        <option value="<?php echo $gestore->display_name; ?>"><?php echo $gestore->display_name; ?></option>
                                    <?php }
                                } ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-4 mb-4">
                            <label for="osservatoreCampagna" class="mb-2">Scegli partner <?php echo $gestOss;?></label>
                            <select id="osservatoreCampagna" name="osservatoreCampagna" class="form-select">
                                <option value="0">Nessun partner</option>
                                <?php 
                                $listaOsservatori = get_users( array( 'role' => 'osservatore' ) );
                                foreach($listaOsservatori as $osservatore) {
                                    if($osservatore->display_name == $osservatoreCampagna) { ?>
                                        <option value="<?php echo $osservatore->display_name; ?>" selected><?php echo $osservatore->display_name; ?></option>
                                    <?php } else { ?>
                                        <option value="<?php echo $osservatore->display_name; ?>"><?php echo $osservatore->display_name; ?></option>
                                    <?php }
                                } ?>
                            </select>
                        </div>
                        <div class="col-12 mb-4">
                            <p class="mb-2">Scegli i reseller</p>
                            <div id="boxReseller" class="bg-white border rounded-2 d-flex justify-content-start align-items-center p-2">
                                <?php
                                $listaReseller = get_users( array( 'role' => 'reseller' ) );
                                foreach ($listaReseller as $reseller) {
                                    if ($listaResellerCampagna == "") {
                                        echo "<button type='button' onclick='gestisciElenco(\"#boxReseller\",\"#listaResellerCampagna\",this,\"btn-verde\",\"btn-rosso\")' class='btn btn-rosso me-4 mb-4 font-400'>$reseller->user_login</button>";
                                    } else {
                                        if (in_array($reseller->user_login, $listaResellerCampagnaArray)) {
                                            echo "<button type='button' onclick='gestisciElenco(\"#boxReseller\",\"#listaResellerCampagna\",this,\"btn-verde\",\"btn-rosso\")' class='btn btn-verde me-4 mb-4 font-400'>$reseller->user_login</button>";
                                        } else {
                                            echo "<button type='button' onclick='gestisciElenco(\"#boxReseller\",\"#listaResellerCampagna\",this,\"btn-verde\",\"btn-rosso\")' class='btn btn-rosso me-4 mb-4 font-400'>$reseller->user_login</button>";
                                        }
                                    }
                                }
                                ?>
                            </div>
                            <input type="text" id="listaResellerCampagna" name="listaResellerCampagna" value="<?php echo $listaResellerCampagna;?>" class="w-100 d-none">
                        </div>
                        <div class="col-12 mb-4">
                            <p class="mb-2">Scegli gli agenti</p>
                            <div id="boxAgenti" class="bg-white border rounded-2 d-flex justify-content-start align-items-center p-2 mb-4 flex-wrap">
                            <?php $resellerCont=1;
                            foreach($listaReseller as $reseller) { 
                                echo "<p class='mb-2 d-block w-100'><em>Agenti subordinati al reseller <span class='ext-black'>$reseller->display_name</span></em></p>";?>
                                    <?php
                                    $agente_query = new WP_User_Query( array( 'meta_key' => 'reseller', 'meta_value' => $reseller->display_name, 'meta_compare' => '=',  'role__in' => array( 'agente', 'storemanager' ) ) );
                                    // echo var_dump($agente_query);
                                    foreach ($agente_query->get_results() as $agente) {
                                        if ($listaAgentiCampagna =="") {
                                            echo "<button type='button' onclick='gestisciElenco(\"#boxAgenti\",\"#listaAgentiCampagna\",this,\"btn-verde\",\"btn-rosso\")' class='btn btn-rosso me-4 mb-4 font-400'>$agente->user_login</button>";
                                        } else {
                                            if (in_array($agente->user_login, $listaAgentiCampagnaArray)) {
                                                echo "<button type='button' onclick='gestisciElenco(\"#boxAgenti\",\"#listaAgentiCampagna\",this,\"btn-verde\",\"btn-rosso\")' class='btn btn-verde me-4 mb-4 font-400'>$agente->user_login</button>";
                                            } else {
                                                echo "<button type='button' onclick='gestisciElenco(\"#boxAgenti\",\"#listaAgentiCampagna\",this,\"btn-verde\",\"btn-rosso\")' class='btn btn-rosso me-4 mb-4 font-400'>$agente->user_login</button>";
                                            }
                                        }
                                    } 
                                    ?>
                            <?php 
                                $resellerCont++;
                            } ?>
                            </div>
                            <input type="text" id="listaAgentiCampagna" name="listaAgentiCampagna" value="<?php echo $listaAgentiCampagna;?>" class="w-100 d-none">
                        </div>
                        <div class="col-12">
                            <h3>Stati</h3>
                            <p class=""><em>Per registrare una campagna è necessario configurare almeno uno stato</em></p>
                            <div class="table-responsive">
                                <table class="table font-14">
                                    <thead>
                                        <tr id='elenco_pacchetti'>
                                            <th scope="col">Nome stato</th>
                                            <th scope="col">Attivo per questa campagna</th>
                                            <th scope="col">Messaggio email al Gestore</th>
                                            <th scope="col">Messaggio email al Reseller</th>
                                            <th scope="col">Messaggio email all'Agente</th>
                                            <th scope="col">Messaggio email al Cliente</th>
                                            <th scope="col">Messaggio email a indirizzi personalizzati</th>
                                            <th scope="col">Elenco indirizzi personalizzati</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                    $the_queryStati = new WP_Query( array( 'post_type' => 'stati','orderby' => 'meta_value_num', 'meta_key' => 'ordineStato','order' => 'ASC'));
                                    if ( $the_queryStati->have_posts() ) {
                                        while ( $the_queryStati->have_posts() ) {
                                            $the_queryStati->the_post();
                                            $statoID = get_the_ID();
                                            $statoTit = get_the_title();
                                            $statoPosiz = array_search($statoTit,$StConfTitolo_CompletoArray);
                                            echo "<tr class='stato'>";
                                            echo "<td class='statoTit bg-transparent'>$statoTit</td>";
                                            echo "<td class='bg-transparent'>";
                                            echo "<select class='statoAttivo form-select' onchange='aggiornaStati()'>";
                                            if (!$StConfAttivo_CompletoArray[$statoPosiz] || $StConfAttivo_CompletoArray[$statoPosiz]=="") {
                                                echo "<option value='n'>No</option>";
                                                echo "<option value='s'>Sì</option>";
                                            } else {
                                                if ($StConfAttivo_CompletoArray[$statoPosiz]=="s") {
                                                    echo "<option value='s' selected>Sì</option>";
                                                    echo "<option value='n'>No</option>";
                                                } else {
                                                    echo "<option value='s'>Sì</option>";
                                                    echo "<option value='n' selected>No</option>";
                                                }
                                            }
                                            echo "</select>";
                                            echo "</td>";
                                            echo "<td class='bg-transparent'>";
                                            echo "<select class='statoEmailGestore form-select' onchange='aggiornaStati()'>";
                                            if (!$StConfEN_CompletoArray[$statoPosiz] || $StConfEN_CompletoArray[$statoPosiz]=="") {
                                                echo "<option value='n'>No</option>";
                                                echo "<option value='s'>Sì</option>";
                                            } else {
                                                if ($StConfEN_CompletoArray[$statoPosiz]=="s") {
                                                    echo "<option value='s' selected>Sì</option>";
                                                    echo "<option value='n'>No</option>";
                                                } else {
                                                    echo "<option value='s'>Sì</option>";
                                                    echo "<option value='n' selected>No</option>";
                                                }
                                            }
                                            echo "</select>";
                                            echo "</td>";
                                            echo "<td class='bg-transparent'>";
                                            echo "<select class='statoEmailPartner form-select' onchange='aggiornaStati()'>";
                                            if (!$StConfER_CompletoArray[$statoPosiz] || $StConfER_CompletoArray[$statoPosiz]=="") {
                                                echo "<option value='n'>No</option>";
                                                echo "<option value='s'>Sì</option>";
                                            } else {
                                                if ($StConfER_CompletoArray[$statoPosiz]=="s") {
                                                    echo "<option value='s' selected>Sì</option>";
                                                    echo "<option value='n'>No</option>";
                                                } else {
                                                    echo "<option value='s'>Sì</option>";
                                                    echo "<option value='n' selected>No</option>";
                                                }
                                            }
                                            echo "</select>";
                                            echo "</td>";
                                            echo "<td class='bg-transparent'>";
                                            echo "<select class='statoEmailAgente form-select' onchange='aggiornaStati()'>";
                                            if (!$StConfAg_CompletoArray[$statoPosiz] || $StConfAg_CompletoArray[$statoPosiz]=="") {
                                                echo "<option value='n'>No</option>";
                                                echo "<option value='s'>Sì</option>";
                                            } else {
                                                if ($StConfAg_CompletoArray[$statoPosiz]=="s") {
                                                    echo "<option value='s' selected>Sì</option>";
                                                    echo "<option value='n'>No</option>";
                                                } else {
                                                    echo "<option value='s'>Sì</option>";
                                                    echo "<option value='n' selected>No</option>";
                                                }
                                            }
                                            echo "</select>";
                                            echo "</td>";
                                            echo "<td class='bg-transparent'>";
                                            echo "<select class='statoEmailCliente form-select' onchange='aggiornaStati()'>";
                                            if (!$StConfEC_CompletoArray[$statoPosiz] || $StConfEC_CompletoArray[$statoPosiz]=="") {
                                                echo "<option value='n'>No</option>";
                                                echo "<option value='s'>Sì</option>";
                                            } else {
                                                if ($StConfEC_CompletoArray[$statoPosiz]=="s") {
                                                    echo "<option value='s' selected>Sì</option>";
                                                    echo "<option value='n'>No</option>";
                                                } else {
                                                    echo "<option value='s'>Sì</option>";
                                                    echo "<option value='n' selected>No</option>";
                                                }
                                            }
                                            echo "</select>";
                                            echo "</td>";
                                            echo "<td class='bg-transparent'>";
                                            echo "<select class='statoEmailPers form-select' onchange='aggiornaStati()'>";
                                            if (!$StConfEAlt_CompletoArray[$statoPosiz] || $StConfEAlt_CompletoArray[$statoPosiz]=="") {
                                                echo "<option value='n'>No</option>";
                                                echo "<option value='s'>Sì</option>";
                                            } else {
                                                if ($StConfEAlt_CompletoArray[$statoPosiz]=="s") {
                                                    echo "<option value='s' selected>Sì</option>";
                                                    echo "<option value='n'>No</option>";
                                                } else {
                                                    echo "<option value='s'>Sì</option>";
                                                    echo "<option value='n' selected>No</option>";
                                                }
                                            }
                                            echo "</select>";
                                            echo "</td>";
                                            echo "<td class='bg-transparent'>";
                                            if ($StConfElenchiEAlt_CompletoArray[$statoPosiz] && $StConfElenchiEAlt_CompletoArray[$statoPosiz]!="") {
                                                echo "<input type='text' class='statoElencoEmail form-control' value='$StConfElenchiEAlt_CompletoArray[$statoPosiz]' onchange='aggiornaStati()'>";
                                            } else {
                                                echo "<input type='text' class='statoElencoEmail form-control' value='' onchange='aggiornaStati()'>";
                                            }
                                            echo "</input>";
                                            echo "</td>";
                                            echo "</tr>";
                                        }
                                    }
                                    ?>
                                    </tbody>
                                </table>
                                <input type="text" id="StConfTitolo_Completo" name="StConfTitolo_Completo" value="<?php echo $StConfTitolo_Completo;?>" class="w-100 d-none">
                                <input type="text" id="StConfAttivo_Completo" name="StConfAttivo_Completo" value="<?php echo $StConfAttivo_Completo;?>" class="w-100 d-none">
                                <input type="text" id="StConfEN_Completo" name="StConfEN_Completo" value="<?php echo $StConfEN_Completo;?>" class="w-100 d-none">
                                <input type="text" id="StConfER_Completo" name="StConfER_Completo" value="<?php echo $StConfER_Completo;?>" class="w-100 d-none">
                                <input type="text" id="StConfAg_Completo" name="StConfAg_Completo" value="<?php echo $StConfAg_Completo;?>" class="w-100 d-none">
                                <input type="text" id="StConfEC_Completo" name="StConfEC_Completo" value="<?php echo $StConfEC_Completo;?>" class="w-100 d-none">
                                <input type="text" id="StConfEAlt_Completo" name="StConfEAlt_Completo" value="<?php echo $StConfEAlt_Completo;?>" class="w-100 d-none">
                                <input type="text" id="StConfElenchiEAlt_Completo" name="StConfElenchiEAlt_Completo" value="<?php echo $StConfElenchiEAlt_Completo;?>" class="w-100 d-none">
                            </div>
                        </div>
                        <div class="col-12 d-flex justify-content-evenly align-items-center py-3">
                            <a href="<?php echo home_url(); ?>/elenco-leads" class="btn btn-grigio" >Annulla</a>
                            <button id="btnRegGrigio" type="button" class="btn btn-grigio" onclick="alert('Per registrare una campagna è necessario configurare almeno uno stato')">Registra</button>
                            <button id="btnRegVerde" type="button" class="btn btn-verde d-none" onclick="document.modCamp.submit()">Registra</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <?php }
} else { 
    get_template_part('pagina-riservata');
 } ?>
<script>
    window.addEventListener("load", function() {
        aggiornaStati();
        // datIniz =jQuery("#StConfTitolo_Completo").val();
        // if (datIniz!="") {
        //     jQuery("#btnRegGrigio").addClass("d-none");
        //     jQuery("#btnRegVerde").removeClass("d-none");
        // }
    });
</script>
<?php get_footer('vuoto');?>