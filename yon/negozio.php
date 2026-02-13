<?php
/*Template name: negozio*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user_id = $current_user->ID;
    $ruolo      = $current_user->roles[0];

    $negozio_id = isset( $_GET['negozio'] ) ? absint( $_GET['negozio'] ) : ( isset( $_GET['n'] ) ? absint( $_GET['n'] ) : 0 );

    $can_access = in_array( $ruolo, array( 'gestore', 'amministrazione', 'administrator' ), true );

    if ( ! $can_access ) {
        echo '<div class="wrap pt-0 pt-md-4"><div class="container-fluid"><div class="row"><div class="col-12 my-5">';
        echo '<p class="text-center text-danger h4">Accesso negato. Non hai i permessi necessari.</p>';
        echo '<p class="text-center mt-3"><a href="' . esc_url( home_url( '/elenco-negozi' ) ) . '" class="btn btn-arancione">Torna all\'elenco negozi</a></p>';
        echo '</div></div></div></div>';
    } elseif ( ! $negozio_id ) {
        echo '<div class="wrap pt-0 pt-md-4"><div class="container-fluid"><div class="row"><div class="col-12 my-5">';
        echo '<p class="text-center">Nessun negozio selezionato. Torna all\'<a href="' . esc_url( home_url( '/elenco-negozi' ) ) . '">elenco negozi</a>.</p>';
        echo '</div></div></div></div>';
    } else {
        $post_negozio = get_post( $negozio_id );
        if ( ! $post_negozio || $post_negozio->post_type !== 'negozi' || $post_negozio->post_status !== 'publish' ) {
            echo '<div class="wrap pt-0 pt-md-4"><div class="container-fluid"><div class="row"><div class="col-12 my-5">';
            echo '<p class="text-center">Negozio non trovato. Torna all\'<a href="' . esc_url( home_url( '/elenco-negozi' ) ) . '">elenco negozi</a>.</p>';
            echo '</div></div></div></div>';
        } else {
            $negozio_titolo   = $post_negozio->post_title;
            $neg_tipologia    = get_post_meta( $negozio_id, 'negTipologia', true );
            $neg_azienda_rif  = get_post_meta( $negozio_id, 'negAziendaRif', true );
            $neg_sm_rif      = get_post_meta( $negozio_id, 'negSalesmanagerRif', true );
            $neg_stm_rif     = get_post_meta( $negozio_id, 'negStoremanagerRif', true );
            $neg_agenti_rif  = get_post_meta( $negozio_id, 'negAgentiRif', true );
            $neg_indirizzo   = get_post_meta( $negozio_id, 'negIndirizzo', true );
            $neg_cap        = get_post_meta( $negozio_id, 'negCap', true );
            $neg_comune     = get_post_meta( $negozio_id, 'negComune', true );
            $neg_provincia  = get_post_meta( $negozio_id, 'negProvincia', true );
            $neg_tel        = get_post_meta( $negozio_id, 'negTel', true );
            $neg_email     = get_post_meta( $negozio_id, 'negEmail', true );
            $neg_whatsapp  = get_post_meta( $negozio_id, 'negWhatsapp', true );

            if ( $neg_tipologia !== 'Negozio' && $neg_tipologia !== 'Dipartimento' ) {
                $neg_tipologia = 'Negozio';
            }

            $storemanager_ids = $neg_stm_rif ? array_filter( array_map( 'absint', explode( ',', $neg_stm_rif ) ) ) : array();
            $agente_ids      = $neg_agenti_rif ? array_filter( array_map( 'absint', explode( ',', $neg_agenti_rif ) ) ) : array();

            $stm_users = get_users( array( 'role' => 'storemanager', 'orderby' => 'display_name', 'order' => 'ASC' ) );
            $storemanager_display_names = array();
            foreach ( $stm_users as $u ) {
                $storemanager_display_names[ (string) $u->ID ] = $u->display_name;
            }
            $agente_users = get_users( array( 'role' => 'agente', 'orderby' => 'display_name', 'order' => 'ASC' ) );
            $agente_display_names = array();
            foreach ( $agente_users as $u ) {
                $agente_display_names[ (string) $u->ID ] = $u->display_name;
            }
            ?>
<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 mb-4 d-flex justify-content-start align-items-center border-bottom pb-3">
                <a href="<?php echo esc_url( home_url( '/elenco-negozi' ) ); ?>" class="btn-tondo-b me-3"><i class="ph ph-caret-left"></i></a>
                <h1 class="mb-0"><?php echo esc_html( $negozio_titolo ); ?></h1>
                <a href="<?php echo esc_url( home_url( '/struttura' ) ); ?>" class="bottoncino-brand ms-auto" title="Struttura"><i class="ph ph-tree-structure"></i></a>
            </div>
            <div class="col-12">
                <form method="post" action="<?php echo esc_url( home_url( '/modifica-negozio' ) ); ?>" name="formModificaNegozio">
                    <?php wp_nonce_field( 'modifica_negozio_action', 'modifica_negozio_nonce' ); ?>
                    <input type="hidden" name="negozio_id" value="<?php echo esc_attr( $negozio_id ); ?>">
                    <input type="hidden" name="redirect_after_save" value="<?php echo esc_attr( home_url( '/negozio?n=' . $negozio_id ) ); ?>">
                    <div class="row">
                        <div class="col-12">
                            <div class="row">
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="negozio_titolo" class="form-label">Nome negozio o dipartimento</label>
                                    <input type="text" id="negozio_titolo" name="negozio_titolo" class="form-control" value="<?php echo esc_attr( $negozio_titolo ); ?>" required>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="negozio_negTipologia" class="form-label">Tipologia</label>
                                    <select id="negozio_negTipologia" name="negozio_negTipologia" class="form-select">
                                        <option value="Negozio" <?php selected( $neg_tipologia, 'Negozio' ); ?>>Negozio</option>
                                        <option value="Dipartimento" <?php selected( $neg_tipologia, 'Dipartimento' ); ?>>Dipartimento</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="negozio_negAziendaRif" class="form-label">Azienda</label>
                                    <select id="negozio_negAziendaRif" name="negozio_negAziendaRif" class="form-select">
                                        <option value="">Nessuna</option>
                                        <?php
                                        $the_query_emitt = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish', 'orderby' => 'meta_value', 'meta_key' => 'emittNome', 'order' => 'ASC' ) );
                                        if ( $the_query_emitt->have_posts() ) {
                                            while ( $the_query_emitt->have_posts() ) {
                                                $the_query_emitt->the_post();
                                                $emitt_id = get_the_ID();
                                                $emitt_nome = get_post_meta( $emitt_id, 'emittNome', true );
                                                echo '<option value="' . esc_attr( $emitt_id ) . '" ' . selected( (int) $neg_azienda_rif, $emitt_id, false ) . '>' . esc_html( $emitt_nome ) . '</option>';
                                            }
                                            wp_reset_postdata();
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-6 mb-3">
                                    <label for="negozio_negSalesmanagerRif" class="form-label">Sales manager</label>
                                    <select id="negozio_negSalesmanagerRif" name="negozio_negSalesmanagerRif" class="form-select">
                                        <option value="">Nessuno</option>
                                        <?php
                                        $sm_users_list = get_users( array( 'role' => 'salesmanager', 'orderby' => 'display_name', 'order' => 'ASC' ) );
                                        foreach ( $sm_users_list as $u ) {
                                            echo '<option value="' . esc_attr( $u->ID ) . '" ' . selected( (int) $neg_sm_rif, $u->ID, false ) . '>' . esc_html( $u->display_name ) . '</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Store manager</label>
                                    <div class="row g-3 align-items-start">
                                        <div class="col-12 col-md-6">
                                            <p class="form-label text-muted small mb-2">Scegli uno Store manager e aggiungilo alla lista</p>
                                            <div class="d-flex align-items-center gap-2">
                                                <select id="negozio_negStoremanagerRif_select" class="form-select flex-grow-1">
                                                    <option value="">— Scegli —</option>
                                                    <?php foreach ( $stm_users as $stm_u ) { echo '<option value="' . esc_attr( $stm_u->ID ) . '">' . esc_html( $stm_u->display_name ) . '</option>'; } ?>
                                                </select>
                                                <button type="button" class="bottoncino-arancione btn-aggiungi-storemanager-scheda" title="Aggiungi alla lista"><i class="ph-fill ph-arrow-fat-line-right"></i></button>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="bg-light p-3 border rounded">
                                                <div class="d-flex flex-wrap gap-2 align-items-center" id="negozio_negStoremanagerRif_chips"></div>
                                                <div id="negozio_negStoremanagerRif_hidden_container"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Store Specialist</label>
                                    <div class="row g-3 align-items-start">
                                        <div class="col-12 col-md-6">
                                            <p class="form-label text-muted small mb-2">Scegli un Agente e aggiungilo alla lista</p>
                                            <div class="d-flex align-items-center gap-2">
                                                <select id="negozio_negAgentiRif_select" class="form-select flex-grow-1">
                                                    <option value="">— Scegli —</option>
                                                    <?php foreach ( $agente_users as $ag_u ) { echo '<option value="' . esc_attr( $ag_u->ID ) . '">' . esc_html( $ag_u->display_name ) . '</option>'; } ?>
                                                </select>
                                                <button type="button" class="bottoncino-arancione btn-aggiungi-agente-scheda" title="Aggiungi alla lista"><i class="ph-fill ph-arrow-fat-line-right"></i></button>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <div class="bg-light p-3 border rounded">
                                                <div class="d-flex flex-wrap gap-2 align-items-center" id="negozio_negAgentiRif_chips"></div>
                                                <div id="negozio_negAgentiRif_hidden_container"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="negozio_negIndirizzo" class="form-label">Indirizzo</label>
                                    <input type="text" id="negozio_negIndirizzo" name="negozio_negIndirizzo" class="form-control" value="<?php echo esc_attr( $neg_indirizzo ); ?>">
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label for="negozio_negCap" class="form-label">CAP</label>
                                    <input type="text" id="negozio_negCap" name="negozio_negCap" class="form-control" value="<?php echo esc_attr( $neg_cap ); ?>" maxlength="5" pattern="[0-9]{5}" inputmode="numeric" placeholder="5 cifre">
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label for="negozio_negComune" class="form-label">Comune</label>
                                    <input type="text" id="negozio_negComune" name="negozio_negComune" class="form-control" value="<?php echo esc_attr( $neg_comune ); ?>">
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label for="negozio_negProvincia" class="form-label">Provincia</label>
                                    <input type="text" id="negozio_negProvincia" name="negozio_negProvincia" class="form-control" value="<?php echo esc_attr( $neg_provincia ); ?>" maxlength="3" placeholder="es. RM">
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label for="negozio_negTel" class="form-label">Telefono</label>
                                    <input type="tel" id="negozio_negTel" name="negozio_negTel" class="form-control" value="<?php echo esc_attr( $neg_tel ); ?>">
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label for="negozio_negEmail" class="form-label">Email</label>
                                    <input type="email" id="negozio_negEmail" name="negozio_negEmail" class="form-control" value="<?php echo esc_attr( $neg_email ); ?>">
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label for="negozio_negWhatsapp" class="form-label">WhatsApp</label>
                                    <input type="text" id="negozio_negWhatsapp" name="negozio_negWhatsapp" class="form-control" value="<?php echo esc_attr( $neg_whatsapp ); ?>">
                                </div>
                                <div class="col-12 mb-4 d-flex justify-content-end gap-2">
                                    <a href="<?php echo esc_url( home_url( '/elenco-negozi' ) ); ?>" class="btn btn-grigio">Annulla</a>
                                    <button type="submit" class="btn btn-verde">Salva</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
var storemanagerDisplayNames = <?php echo json_encode( $storemanager_display_names ); ?>;
var agenteDisplayNames = <?php echo json_encode( $agente_display_names ); ?>;
var initialStoremanagerIds = <?php echo json_encode( array_values( $storemanager_ids ) ); ?>;
var initialAgenteIds = <?php echo json_encode( array_values( $agente_ids ) ); ?>;

function renderStoremanagerChip(container, hiddenContainer, id, label, removeClass) {
    var idStr = String(id);
    if (hiddenContainer.find('input[value="' + idStr + '"]').length) return;
    hiddenContainer.append('<input type="hidden" name="negozio_negStoremanagerRif[]" value="' + idStr.replace(/"/g, '&quot;') + '">');
    var chip = jQuery('<button type="button" class="btn btn-outline-secondary storemanager-chip">' + (label || idStr) + ' <i class="ph ph-x"></i></button>');
    chip.data('id', idStr);
    chip.on('click', function(e) { e.preventDefault(); chip.remove(); hiddenContainer.find('input[value="' + idStr + '"]').remove(); });
    container.append(chip);
}
function renderAgenteChip(container, hiddenContainer, id, label) {
    var idStr = String(id);
    if (hiddenContainer.find('input[value="' + idStr + '"]').length) return;
    hiddenContainer.append('<input type="hidden" name="negozio_negAgentiRif[]" value="' + idStr.replace(/"/g, '&quot;') + '">');
    var chip = jQuery('<button type="button" class="btn btn-outline-secondary agente-chip">' + (label || idStr) + ' <i class="ph ph-x"></i></button>');
    chip.data('id', idStr);
    chip.on('click', function(e) { e.preventDefault(); chip.remove(); hiddenContainer.find('input[value="' + idStr + '"]').remove(); });
    container.append(chip);
}

jQuery(document).ready(function() {
    jQuery(window).keydown(function(event){ if (event.keyCode == 13) { event.preventDefault(); return false; } });
    var stmContainer = jQuery('#negozio_negStoremanagerRif_chips');
    var stmHidden = jQuery('#negozio_negStoremanagerRif_hidden_container');
    stmContainer.empty();
    stmHidden.empty();
    initialStoremanagerIds.forEach(function(id) { renderStoremanagerChip(stmContainer, stmHidden, id, storemanagerDisplayNames[String(id)] || ('ID ' + id), 'storemanager-chip'); });
    var agContainer = jQuery('#negozio_negAgentiRif_chips');
    var agHidden = jQuery('#negozio_negAgentiRif_hidden_container');
    agContainer.empty();
    agHidden.empty();
    initialAgenteIds.forEach(function(id) { renderAgenteChip(agContainer, agHidden, id, agenteDisplayNames[String(id)] || ('ID ' + id)); });
    jQuery('.btn-aggiungi-storemanager-scheda').on('click', function() {
        var sel = jQuery('#negozio_negStoremanagerRif_select');
        var opt = sel.find('option:selected');
        if (!opt.length || !opt.val()) return;
        renderStoremanagerChip(stmContainer, stmHidden, opt.val(), opt.text(), 'storemanager-chip');
    });
    jQuery('.btn-aggiungi-agente-scheda').on('click', function() {
        var sel = jQuery('#negozio_negAgentiRif_select');
        var opt = sel.find('option:selected');
        if (!opt.length || !opt.val()) return;
        renderAgenteChip(agContainer, agHidden, opt.val(), opt.text());
    });
});
</script>
            <?php
        }
    }
} else {
    get_template_part( 'pagina-riservata' );
}
?>
<?php get_footer( 'vuoto' ); ?>
