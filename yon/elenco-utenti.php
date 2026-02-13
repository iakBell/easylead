<?php
/*Template name: elenco utenti*/
?>
<?php get_header();?>


<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
    
    if ($ruolo == "amministrazione" || $ruolo == "administrator" || $ruolo == "agentehr") { 

    ?>

<!-- <div class="wrap pt-0 pt-md-4" style="margin-left:4.5rem"> -->
<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
                <h1 class="mb-0"><strong>Utenti</strong></h1>
                <button class='bottoncino-verde ms-auto' title="aggiungi nuovo user" data-bs-toggle='modal' data-bs-target='#userNuovo'><i class='ph ph-plus'></i></button>
            </div>
            <!-- INIZIO FILTRI -->
            <div id="filtri" class="col-12 pt-3 pb-2">
                <div class="row">
                    <div class="mb-2 col-12 d-flex justify-content-start align-items-center">
                        <i class="ph ph-magnifying-glass font-20 me-3"></i>
                        <input name="cercaUserNome" type="text" class="form-control me-3 font-14" onkeyup="cercaCerca(this,'.utente','.utenteNome')" placeholder="nome...">
                        <input name="cercaUserEmail" type="text" class="form-control me-3 font-14" onkeyup="cercaCerca(this,'.utente','.utenteEmail')" placeholder="email...">
                        <select name="cercaUserRuolo" class="form-select font-14 me-3" onchange="cercaCerca(this,'.utente','.utenteRuolo')">
                            <option value="">Scegli ruolo...</option>
                            <option value='agente'>Agente</option>
                            <option value='gestore'>Gestore</option>
                            <option value='reseller'>Reseller</option>
                            <option value='salesmanager'>Sales manager</option>
                            <option value='formatore'>Formatore</option>
                            <option value='agentehr'>Manager HR</option>
                            <option value='amministrazione'>Amministrazione</option>
                            <option value='administrator'>Web admin</option>
                        </select>
                        <select name="cercaUserResp" class="form-select font-14 me-3" onchange="cercaCerca(this,'.utente','.utenteResp')">
                            <option value="">Scegli responsabile...</option>
                            <?php
                            $elencoResp = get_users(array('role' => 'reseller'));
                            foreach ($elencoResp as $resp) {
                                echo "<option value='".$resp->display_name."'>".$resp->display_name."</option>";
                            } ?>
                        </select>
                        <select name="cercaUserAgente" class="form-select font-14 me-3" onchange="cercaCerca(this,'.utente','.utenteSM')">
                            <option value="">Scegli sales manager...</option>
                            <?php
                            $elencoSm = get_users(array('role' => 'salesmanager'));
                            foreach ($elencoSm as $sm) {
                                echo "<option value='".$sm->display_name."'>".$sm->display_name."</option>";
                            } ?>
                        </select>
                    </div>
                </div>
            </div>
            <!-- FINE FILTRI -->
            <div class="col-12">
                <div class="table-responsive font-12">
                    <table class="table">
                        <thead>
                            <tr id='elenco_emitt'>
                                <th scope="col">Nome</th>
                                <th scope="col">Email</th>
                                <th scope="col">Ruolo</th>
                                <th scope="col">Negozio/dipartimento</th>
                                <th scope="col">Responsabile</th>
                                <th scope="col">Sales manager</th>
                                <th scope="col">Gruppo</th>
                                <th scope="col">Azioni</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $elencoUsers = get_users( );
                            foreach ($elencoUsers as $utente) {
                                $userRuolo = $utente->roles[0];
                                if ($userRuolo!="administrator") {

                                    echo "<tr class='utente'>";
                                    echo "<td class='utenteNome'>".esc_html( $utente->display_name )."</td>";
                                    echo "<td class='utenteEmail'>".$utente->user_email."</td>";
                                    echo "<td class='utenteRuolo'>".$userRuolo."</td>";
                                    $negozio_rif_id = get_user_meta( $utente->ID, 'negozio_rif', true );
                                    $negozio_rif_nome = '';
                                    if ( $negozio_rif_id ) {
                                        $neg_post = get_post( (int) $negozio_rif_id );
                                        $negozio_rif_nome = $neg_post && $neg_post->post_type === 'negozi' ? $neg_post->post_title : '';
                                    }
                                    echo "<td class='utenteNegozio'>".esc_html( $negozio_rif_nome ? $negozio_rif_nome : '—' )."</td>";
                                    if ($userRuolo=="agente" || $userRuolo=="storemanager") {
                                        echo "<td class='utenteResp'>".$utente->reseller."</td>";
                                    } else {
                                        echo "<td></td>";
                                    }
                                    if ($userRuolo=="agente" || $userRuolo=="storemanager") {
                                        echo "<td class='utenteSM'>".$utente->salesmanager."</td>";
                                    } else {
                                        echo "<td></td>";
                                    }
                                    echo "<td>gruppo</td>";
                                    echo "<td><div class='d-flex justify-content-start align-items-center'><a href='".home_url()."/vedi-utente?ut=$utente->ID' class='bottoncino-arancione me-3'><i class='ph-fill ph-pencil'></i></a>";
                                    echo "<button type='button' class='bottoncino-rosso'><i class='ph ph-trash'></i></button></div></td>";
                                    echo "</tr>";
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

<div class="modal fade" id="userNuovo" tabindex="-1" aria-labelledby="userNuovoLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="" id="userNuovoLabel">Nuovo utente</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo home_url(); ?>/nuovo-utente" name="registraNuovoUtente" onsubmit="return false;">
                <div class="modal-body">
                    <div class="row mb-5">
                        <div class="mb-3 col-12 col-md-6">
                            <label for="nuovoUtenteLogin" class="form-label">Nome utente</label>
                            <input type="text" id="nuovoUtenteLogin" name="nuovoUtenteLogin" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="nuovoUtentePassword" class="form-label">Scegli una password</label>
                            <input type="text" id="nuovoUtentePassword" name="nuovoUtentePassword" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="nuovoUtenteRuolo" class="form-label">Ruolo</label>
                            <select id="nuovoUtenteRuolo" name="nuovoUtenteRuolo" class="form-select">
                                <option value='agente'>Agente</option>
                                <option value='reseller'>Reseller</option>
                                <option value='gestore'>Gestore</option>
                                <option value='salesmanager'>Sales manager</option>
                                <option value='formatore'>Formatore</option>
                                <option value='agentehr'>Manager HR</option>
                                <option value='amministrazione'>Amministrazione</option>
                            </select>
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="nuovoUtenteNome" class="form-label">Nome</label>
                            <input type="text" id="nuovoUtenteNome" name="nuovoUtenteNome" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="nuovoUtenteCognome" class="form-label">Cognome</label>
                            <input type="text" id="nuovoUtenteCognome" name="nuovoUtenteCognome" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="nuovoUtenteEmail" class="form-label">Email</label>
                            <input type="email" id="nuovoUtenteEmail" name="nuovoUtenteEmail" class="form-control" value="">
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="nuovoUtenteResp" class="form-label">Responsabile per agenti</label>
                            <select name="nuovoUtenteResp" id="nuovoUtenteResp" class="form-select">
                                <option value="">Scegli responsabile...</option>
                                <?php
                                $elencoResp = get_users(array('role' => 'reseller'));
                                foreach ($elencoResp as $resp) {
                                    echo "<option value='".$resp->display_name."'>".$resp->display_name."</option>";
                                } ?>
                            </select>
                        </div>
                        <div class="mb-3 col-12 col-md-6">
                            <label for="nuovoUtenteSM" class="form-label">SM per negozianti</label>
                            <select id="nuovoUtenteSM" name="nuovoUtenteSM" class="form-select me-3">
                                <option value="">Scegli sales manager...</option>
                                <?php
                                $elencoSm = get_users(array('role' => 'salesmanager'));
                                foreach ($elencoSm as $sm) {
                                    echo "<option value='".$sm->display_name."'>".$sm->display_name."</option>";
                                } ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="button" class="btn btn-verde" onclick="document.registraNuovoUtente.submit()">Registra</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php } else {
    get_template_part('pagina-riservata');

}
}
?>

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