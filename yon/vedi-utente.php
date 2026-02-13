<?php
/*Template name: vedi utente*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    
    $utenteId = isset( $_GET['ut'] ) ? absint( $_GET['ut'] ) : 0;
    $utente = $utenteId ? get_user( $utenteId ) : null;
    if ( ! $utente ) {
        wp_safe_redirect( home_url( '/elenco-utenti' ) );
        exit;
    }
    $utente_negozio_rif = get_user_meta( $utenteId, 'negozio_rif', true );
    $elencoRuoli= array('agente', 'reseller', 'gestore', 'salesmanager', 'formatore', 'agentehr', 'amministrazione');
    $elencoNomeRuoli= array('Agente', 'Reseller', 'Gestore', 'Sales Manager', 'Formatore', 'Manager HR', 'Amministrazione');
    $elencoRuoliTot = count($elencoRuoli);

?>    
    
<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 py-3 mb-3 d-flex align-items-center">
            <a href='<?php echo home_url(); ?>/elenco-utenti' class='btn-tondo-b me-3'><i class="ph ph-caret-left"></i></a> <h1 class="mb-0"><strong><?php echo $utente->display_name;?></strong></h1>
            </div>
            <div class="col-12">
                <form method='POST' action='<?php echo home_url(); ?>/modifica-utente' id='modUtente' class='giallo px-3' enctype='multipart/form-data'>
                    
                    <div class='row mb-5'>
                        <div class='col-12'>
                            <input type='text' name='utenteId' value='<?php echo $utenteId;?>' readonly class='form-control d-none'>
                        </div>
                        
                        <div class="mb-3 col-12 col-md-6">
                            <label for="modUtenteLogin" class="form-label">Nome utente</label>
                            <input type="text" id="modUtenteLogin" name="modUtenteLogin" class="form-control" value="<?php echo $utente->user_login;?>">
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="modUtentePassword" class="form-label">Password</label>
                            <input type="text" id="modUtentePassword" name="modUtentePassword" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="modUtenteRuolo" class="form-label">Ruolo</label>
                            <select id="modUtenteRuolo" name="modUtenteRuolo" class="form-select">
                                <option value='agente'>Agente</option>
                                <?php
                                for ($rl=0;$rl<$elencoRuoliTot;$rl++) {
                                    if ($elencoRuoli[$rl] == $utente->roles[0]) {
                                        echo "<option value='$elencoRuoli[$rl]' selected>$elencoNomeRuoli[$rl]</option>";
                                    } else {
                                        echo "<option value='$elencoRuoli[$rl]'>$elencoNomeRuoli[$rl]</option>";
                                    }
                                }
                                unset($rl);
                                ?>
                            </select>
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="modUtenteNome" class="form-label">Nome</label>
                            <input type="text" id="modUtenteNome" name="modUtenteNome" class="form-control" value="<?php echo $utente->first_name;?>">
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="modUtenteCognome" class="form-label">Cognome</label>
                            <input type="text" id="modUtenteCognome" name="modUtenteCognome" class="form-control" value="<?php echo $utente->last_name;?>">
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="modUtenteEmail" class="form-label">Email</label>
                            <input type="email" id="modUtenteEmail" name="modUtenteEmail" class="form-control" value="<?php echo $utente->user_email;?>">
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="modUtenteResp" class="form-label">Responsabile (attuale: <?php echo $utente->reseller;?>)</label>
                            <select name="modUtenteResp" id="modUtenteResp" class="form-select">
                                <option value="">Scegli responsabile...</option>
                                <?php
                                $elencoResp = get_users(array('role' => 'reseller'));
                                foreach ($elencoResp as $resp) {
                                    if ($resp->display_name == $utente->reseller) {
                                        echo "<option value='".$resp->display_name."' selected>".$resp->display_name."</option>";
                                    } else {
                                        echo "<option value='".$resp->display_name."'>".$resp->display_name."</option>";
                                    }
                                } ?>
                            </select>
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="modUtenteSM" class="form-label">SM (attuale: <?php echo $utente->salesmanager;?>)</label>
                            <select id="modUtenteSM" name="modUtenteSM" class="form-select me-3">
                                <option value="">Scegli sales manager...</option>
                                <?php
                                $elencoSm = get_users(array('role' => 'salesmanager'));
                                foreach ($elencoSm as $sm) {
                                    if ($sm->display_name == $utente->salesmanager) {
                                        echo "<option value='".$sm->display_name."' selected>".$sm->display_name."</option>";
                                    } else {
                                        echo "<option value='".$sm->display_name."'>".$sm->display_name."</option>";
                                    }
                                } ?>
                            </select>
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="modUtenteNegozio" class="form-label">Negozio/dipartimento</label>
                            <select id="modUtenteNegozio" name="modUtenteNegozio" class="form-select">
                                <option value="">Nessun negozio</option>
                                <?php
                                $the_query_negozi = new WP_Query( array( 'post_type' => 'negozi', 'post_status' => 'publish', 'orderby' => 'title', 'order' => 'ASC', 'posts_per_page' => -1 ) );
                                if ( $the_query_negozi->have_posts() ) {
                                    while ( $the_query_negozi->have_posts() ) {
                                        $the_query_negozi->the_post();
                                        $neg_id = get_the_ID();
                                        $neg_titolo = get_the_title();
                                        $selected = (string) $neg_id === (string) $utente_negozio_rif ? ' selected' : '';
                                        echo '<option value="' . esc_attr( $neg_id ) . '"' . $selected . '>' . esc_html( $neg_titolo ) . '</option>';
                                    }
                                    wp_reset_postdata();
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class='form-floating pb-3 d-flex justify-content-evenly align-items-center border-bottom'>
                        <button type='button' class='btn btn-rosso mx-2' data-bs-toggle='modal' data-bs-target='#eliminaUtente'><i class='ph-fill ph-trash me-2'></i> Elimina</button>
                        <button type='submit' class='btn btn-verde'><i class='ph-fill ph-check-circle me-2'></i>Salva</button>
                    </div>
                </form>
                
               
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="eliminaUtente" tabindex="-1" aria-labelledby="eliminaUtenteLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="eliminaUtenteLabel">Elimina utente</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- <form method="POST" action="/elimina-risorsa" name="registraEliminaUtente" onsubmit="return false;"> -->
                <div class="modal-body">
                    <div class="row">
                        <h4>Funzione attualmente disabilitata</h4>
                            <!-- <input type='text' name='eliminaUtenteID' id="eliminaUtenteID" value='' class="d-noneNNNN"> -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <!-- <button type="button" class="btn btn-rosso" onclick="document.registraEliminaUtente.submit()">Elimina</button> -->
                </div>
            <!-- </form> -->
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


