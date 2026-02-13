<?php
/*Template name: vedi gruppo*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];

    $gruppoId = $_GET['grp'];
    
    $the_queryGruppo = new WP_Query( array( 'post_type' => 'gruppi', 'page_id' => $gruppoId) );
    if ( $the_queryGruppo->have_posts() ) {
        while ( $the_queryGruppo->have_posts() ) {
            $the_queryGruppo->the_post();
            $gruppoId = get_the_ID();
            $gruppoTit = get_the_title();
            $gruppoRespUser = get_post_meta($post->ID, 'gruppoRespUser', true);
            $gruppoElencoUser = get_post_meta($post->ID, 'gruppoElencoUser', true);
            $gruppoElencoUserArray = explode(",",$gruppoElencoUser);
            $gruppoElencoUserTot = count($gruppoElencoUserArray);
            if ($gruppoElencoUserArray[0] =="") {
                $userTot="nessun utente per questo gruppo";
            } else {
                $userTot="utenti = $gruppoElencoUserTot";
            }
        }
    }
    //elenco risorse collegate a un utente
    $elencoRisorseUsrId= [];
    $elencoRisorseId= [];
    $the_queryRisorse = new WP_Query( array( 'post_type' => 'risorse') );
    if ( $the_queryRisorse->have_posts() ) {
        while ( $the_queryRisorse->have_posts() ) {
            $the_queryRisorse->the_post();
            $risorsaUser = get_post_meta($post->ID, 'risorsaUser', true);
            if ($risorsaUser && $risorsaUser !="") {
                $elencoRisorseUsrId[]=$risorsaUser;
                $elencoRisorseId[]=get_the_ID();
            }
        }
    }
    // echo var_dump($elencoRisorseUsrId);
    // echo "<br>";
    // echo var_dump($elencoRisorseId);
    // echo "<br>";
    ?>
    
    
<div class="wrap">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 py-3 mb-3 d-flex align-items-center">
                <a href="<?php echo home_url(); ?>/elenco-gruppi' class='btn-tondo-b me-3'><i class="ph ph-caret-left"></i></a><h1 class="mb-0"><strong><?php echo $gruppoTit;?></strong></h1>
            </div>

            <div class='mb-4 pb-5 border-bottom col-12'>
                <form method='POST' action="<?php echo home_url(); ?>/modifica-gruppo' id='modRisorsa' enctype='multipart/form-data'>    
                    <label for='modGruppoTit'>Nome gruppo</label>
                    <div class="d-flex align-items-center">
                        <input type='text' name='modGruppoId' class='form-control me-4 d-none' value='<?php echo $gruppoId;?>' readonly >
                        <input type='text' name='modGruppoTit' class='form-control me-4' value='<?php echo $gruppoTit;?>'>
                        <button type='submit' class='bottoncino-verde'><i class='ph ph-check'></i></button>
                    </div>
                </form>
            </div>
                
            <div class='mb-3 col-12'>
                <div class="d-flex align-items-center">
                    <h4 for='modGruppoTit'>Gestione utenti per questo gruppo <small><em>(<?php echo $userTot;?>)</em></small></h4>
                    <!-- <button type="button" class="ms-auto btn btn-arancione" onclick="jQuery('#filtri').toggle()"><i class="ph ph-magnifying-glass h3"></i></button> -->
                </div>
                <div class="table-responsive">
                <table class="table font-14">
                    <thead>
                        <tr id='elenco_utenti'>
                            <th scope="col">Nome</th>
                            <th scope="col">Ruolo</th>
                            <th scope="col">Email</th>
                            <th scope="col">Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr id="filtri">
                            <td><input id="cercaNomeUtente" type="text" placeholder="nome..." class="form-control font-14" onkeyup="cercaCerca(this,'.utente','.nomeUtente')"></td>
                            <td>
                                <select id="cercaRuoloUtente" class="form-select font-14" onchange="cercaCerca(this,'.utente','.ruoloUtente')">
                                    <option value="">Filtra per ruolo...</option>
                                    <option value='agente'>Agente</option>
                                    <option value='reseller'>Reseller</option>
                                    <option value='gestore'>Gestore</option>
                                    <option value='salesmanager'>Sales manager</option>
                                    <option value='agentehr'>HR</option>
                                    <option value='amministrazione'>Amministrazione</option>
                                </select>
                            </td>
                            <td><input id="cercaEmailUtente" type="text" placeholder="email..." class="form-control font-14" onkeyup="cercaCerca(this,'.utente','.emailUtente')"></td>
                            <td>
                                <select id="cercaStatoUtente" class="form-select font-14" onchange="cercaCerca(this,'.utente','.statoUtente')">
                                    <option value="">Filtra per stato...</option>
                                    <option value='presente'>Presente</option>
                                    <option value='assente'>Non presente</option>
                                </select>
                            </td>
                        </tr>
                    <?php
                    $elencoUsers = get_users( );
                    foreach ($elencoUsers as $utente) {
                        $userRuolo = $utente->roles[0];
                        $userNome = $utente->display_name;
                        $userEmail = $utente->user_email;
                        $userID = $utente->ID;
                        $utPres=0;
                        $bgCol="";
                        for ($u=0;$u<$gruppoElencoUserTot;$u++) {
                            if ($gruppoElencoUserArray[$u] == $userID) {
                                $utPres=1;
                                $bgCol="bg-ev-giallo";
                                break;
                            }
                        }
                        //inizio vediamo se ha una scheda risorsa
                        $scheda =array_search($userID,$elencoRisorseUsrId);
                        // echo "ha una scheda? $scheda<br>";
                        if ($scheda===false) {
                        }  else {
                            $idScheda = $elencoRisorseId[$scheda];
                        }
                        // fine vediamo se ha una scheda risorsa
                        echo "<tr class='utente $bgCol'>";
                        echo "<td class='bg-transparent nomeUtente'>$userID - $userNome</td>";
                        echo "<td class='bg-transparent ruoloUtente'>$userRuolo</td>";
                        echo "<td class='bg-transparent emailUtente'>$userEmail</td>";
                        echo "<td class='bg-transparent'>";
                        echo "<div class='d-flex justify-content-start align-items-center'>";
                        if ($utPres==1) {
                            echo "<span class='statoUtente d-none'>presente</span><a title='Escludi utente da questo gruppo' href='/togli-utente-gruppo?grp=$gruppoId&ut=$userID' class='bottoncino-rosso'><i class='ph ph-user-minus'></i></a>";
                        } else {
                            echo "<span class='statoUtente d-none'>assente</span><a href='/aggiungi-utente-gruppo?grp=$gruppoId&ut=$userID' title='Aggiungi utente a questo gruppo' class='bottoncino-verde'><i class='ph ph-user-plus'></i></a>";
                        }
                        if ($userID==$gruppoRespUser) {
                            echo "<a href='".home_url()."/utente-responsabile-gruppo?grp=$gruppoId&ut=no' title='Utente responsabile del gruppo' class='bottoncino-giallo ms-3'><i class='ph ph-crown'></i></a>";
                        } else {
                            echo "<a href='".home_url()."/utente-responsabile-gruppo?grp=$gruppoId&ut=$userID' title='Rendi responsabile del gruppo' class='bottoncino-grigio ms-3'><i class='ph ph-crown'></i></a>";
                        }
                        if ($idScheda) {
                            echo "<a title='Vedi scheda di questo utente' class='ms-3 bottoncino-brand' href='".home_url()."/risorsa/?rsr=$idScheda&bk=vedi-gruppo&get1=grp&val1=$gruppoId'><i class='ph ph-user-list'></i></a>";
                        }
                        echo "</div>";
                        echo "</td>";
                        echo "</tr>";
                        unset($u);
                        unset($idScheda);
                        unset($scheda);
                    }
                    ?>
                    </tbody>
                </table>
            </div>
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

<?php get_footer('vuoto');?>


