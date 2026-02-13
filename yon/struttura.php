<?php
/*Template name: struttura*/
function struttura_get_user_thumb_url( $user_id ) {
    if ( ! $user_id ) return '';
    $q = new WP_Query( array(
        'post_type'      => 'risorse',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'meta_query'     => array( array( 'key' => 'risorsaUser', 'value' => (int) $user_id ) ),
    ) );
    if ( ! $q->have_posts() ) return '';
    $q->the_post();
    $thumb_url = '';
    if ( has_post_thumbnail() ) {
        $src = wp_get_attachment_image_src( get_post_thumbnail_id(), 'medium' );
        $thumb_url = $src ? $src[0] : '';
    }
    wp_reset_postdata();
    return $thumb_url;
}

function struttura_get_risorsa_id_by_user( $user_id ) {
    if ( ! $user_id ) return 0;
    $q = new WP_Query( array(
        'post_type'      => 'risorse',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'meta_query'     => array( array( 'key' => 'risorsaUser', 'value' => (int) $user_id ) ),
    ) );
    $id = $q->have_posts() ? (int) $q->posts[0] : 0;
    wp_reset_postdata();
    return $id;
}
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0]; ?>

<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
                <h1 class="mb-0"><strong>Struttura</strong></h1>
            </div>
        </div>
        <button type="button" class="btn bottoncino-verde rounded-end d-md-none position-absolute noPrint" style="top: 6rem; right: 0; z-index: 1020;" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRisorse" aria-controls="offcanvasRisorse" title="Gestisci risorse">
            <i class="ph-fill ph-user-square" aria-hidden="true"></i>
        </button>
        <div class="row">
            <div class="col-12 col-md-9 struttura-col-main">
                <?php
                $the_query_emitt = new WP_Query( array(
                    'post_type'   => 'emittenti',
                    'post_status' => 'publish',
                    'orderby'    => 'meta_value',
                    'meta_key'   => 'emittNome',
                    'order'      => 'ASC',
                ) );
                if ( $the_query_emitt->have_posts() ) {
                    while ( $the_query_emitt->have_posts() ) {
                        $the_query_emitt->the_post();
                        $emitt_id   = get_the_ID();
                        $emitt_nome = get_post_meta( $emitt_id, 'emittNome', true );
                        if ( ! $emitt_nome ) {
                            $emitt_nome = get_the_title();
                        }
                        $the_query_neg = new WP_Query( array(
                            'post_type'   => 'negozi',
                            'post_status' => 'publish',
                            'meta_key'    => 'negAziendaRif',
                            'meta_value'  => $emitt_id,
                            'orderby'     => 'title',
                            'order'       => 'ASC',
                        ) );
                        $collapse_id = 'emitt-collapse-' . (int) $emitt_id;
                        ?>
                        <div class="mb-3">
                            <button type="button" class="btn btn-link border-0 border-bottom rounded-0 py-2 w-100 text-start d-flex align-items-center text-secondary font-700 text-decoration-none text-uppercase emitt-btn" data-bs-toggle="collapse" data-bs-target="#<?php echo esc_attr( $collapse_id ); ?>" aria-expanded="false" aria-controls="<?php echo esc_attr( $collapse_id ); ?>">
                                <i class="ph ph-caret-right me-2 collapse-caret"></i>
                                <?php echo esc_html( $emitt_nome ); ?>
                                <a href="<?php echo esc_url( home_url( '/emittente?e=' . $emitt_id ) ); ?>" class="ms-auto struttura-pencil-link" onclick="event.stopPropagation();" title="Modifica azienda"><i class="ph ph-pencil struttura-pencil struttura-pencil-emitt" aria-hidden="true"></i></a>
                            </button>
                            <div class="collapse" id="<?php echo esc_attr( $collapse_id ); ?>">
                            <ul class="list-unstyled ms-3 mt-2">
                                <?php
                                if ( ! $the_query_neg->have_posts() ) {
                                    echo '<li class="text-muted small">Nessun negozio</li>';
                                }
                                while ( $the_query_neg->have_posts() ) {
                                    $the_query_neg->the_post();
                                    $negozio_id    = get_the_ID();
                                    $negozio_titolo = get_the_title();
                                    $neg_sm_rif    = get_post_meta( $post->ID, 'negSalesmanagerRif', true );
                                    $neg_stm_rif   = get_post_meta( $post->ID, 'negStoremanagerRif', true );
                                    $neg_ag_rif    = get_post_meta( $post->ID, 'negAgentiRif', true );
                                    $salesmanager_nome = '';
                                    $sm_user = null;
                                    if ( $neg_sm_rif ) {
                                        $sm_user = get_user_by( 'id', (int) $neg_sm_rif );
                                        $salesmanager_nome = $sm_user ? $sm_user->display_name : '';
                                    }
                                    $storemanager_ids   = $neg_stm_rif ? array_filter( array_map( 'absint', explode( ',', $neg_stm_rif ) ) ) : array();
                                    $agente_ids         = $neg_ag_rif ? array_filter( array_map( 'absint', explode( ',', $neg_ag_rif ) ) ) : array();
                                    $negozio_collapse_id = 'negozio-collapse-' . (int) $negozio_id;
                                    ?>
                                    <li class="mb-2">
                                        <button type="button" class="btn btn-link border-0 border-bottom rounded-0 py-2 w-100 text-start d-flex align-items-center text-secondary font-700 text-decoration-none text-uppercase negozio-btn" data-bs-toggle="collapse" data-bs-target="#<?php echo esc_attr( $negozio_collapse_id ); ?>" aria-expanded="false" aria-controls="<?php echo esc_attr( $negozio_collapse_id ); ?>">
                                            <i class="ph ph-caret-right me-2 collapse-caret"></i>
                                            <?php echo esc_html( $negozio_titolo ); ?>
                                            <a href="<?php echo esc_url( home_url( '/negozio?n=' . $negozio_id ) ); ?>" class="ms-auto struttura-pencil-link" onclick="event.stopPropagation();" title="Modifica negozio"><i class="ph ph-pencil struttura-pencil struttura-pencil-negozio" aria-hidden="true"></i></a>
                                        </button>
                                        <div class="collapse ms-3 mt-1" id="<?php echo esc_attr( $negozio_collapse_id ); ?>">
                                            <div class="row g-3 small text-muted">
                                                <div class="col-12 col-md-2 struttura-col-salesmanager rounded p-2" data-negozio-id="<?php echo esc_attr( $negozio_id ); ?>" data-sm-user-id="<?php echo esc_attr( $neg_sm_rif ? (int) $neg_sm_rif : '' ); ?>">
                                                    <span class="d-block fw-bold mb-2">Sales Manager</span>
                                                    <?php if ( $neg_sm_rif && $sm_user ) {
                                                        $sm_thumb = struttura_get_user_thumb_url( (int) $neg_sm_rif );
                                                        $sm_risorsa_id = struttura_get_risorsa_id_by_user( (int) $neg_sm_rif );
                                                        ?>
                                                        <div class="struttura-user-card rounded position-relative text-center struttura-risorsa-trigger struttura-risorsa-draggable" role="button" tabindex="0" draggable="true" data-risorsa-id="<?php echo esc_attr( $sm_risorsa_id ); ?>" data-user-id="<?php echo esc_attr( (int) $neg_sm_rif ); ?>" data-user-name="<?php echo esc_attr( $salesmanager_nome ); ?>" data-ruolo="salesmanager" data-negozio-id="<?php echo esc_attr( $negozio_id ); ?>" title="Gestisci risorsa">
                                                            <?php if ( $sm_thumb ) { ?>
                                                                <img src="<?php echo esc_url( $sm_thumb ); ?>" alt="" width="60" height="60" class="rounded struttura-user-thumb">
                                                            <?php } else { echo get_avatar( (int) $neg_sm_rif, 60, '', '', array( 'class' => 'rounded struttura-user-thumb' ) ); } ?>
                                                            <span class="d-block mt-1 struttura-user-name"><?php echo esc_html( $salesmanager_nome ); ?></span>
                                                            <?php if ( $sm_risorsa_id ) { ?><i class="ph ph-identification-badge position-absolute top-0 start-50 bg-white ms-3 text-black border border-dark rounded-circle p-1" aria-hidden="true"></i><?php } ?>
                                                        </div>
                                                    <?php } ?>
                                                </div>
                                                <div class="col-12 col-md-3 struttura-col-storemanager rounded p-2" data-negozio-id="<?php echo esc_attr( $negozio_id ); ?>" data-user-ids="<?php echo esc_attr( implode( ',', $storemanager_ids ) ); ?>">
                                                    <span class="d-block fw-bold mb-2">Store Manager</span>
                                                    <div class="d-flex flex-wrap gap-3">
                                                    <?php if ( ! empty( $storemanager_ids ) ) {
                                                        foreach ( $storemanager_ids as $uid ) {
                                                            $u = get_user_by( 'id', $uid );
                                                            if ( ! $u ) continue;
                                                            $thumb = struttura_get_user_thumb_url( $uid );
                                                            $stm_risorsa_id = struttura_get_risorsa_id_by_user( $uid );
                                                            ?>
                                                            <div class="struttura-user-card rounded position-relative text-center struttura-risorsa-trigger struttura-risorsa-draggable" role="button" tabindex="0" draggable="true" data-risorsa-id="<?php echo esc_attr( $stm_risorsa_id ); ?>" data-user-id="<?php echo esc_attr( $uid ); ?>" data-user-name="<?php echo esc_attr( $u->display_name ); ?>" data-ruolo="storemanager" data-negozio-id="<?php echo esc_attr( $negozio_id ); ?>" title="Gestisci risorsa">
                                                                <?php if ( $thumb ) { ?>
                                                                    <img src="<?php echo esc_url( $thumb ); ?>" alt="" width="60" height="60" class="rounded struttura-user-thumb">
                                                                <?php } else { echo get_avatar( $uid, 60, '', '', array( 'class' => 'rounded struttura-user-thumb' ) ); } ?>
                                                                <span class="d-block mt-1 struttura-user-name"><?php echo esc_html( $u->display_name ); ?></span>
                                                                <?php if ( $stm_risorsa_id ) { ?><i class="ph ph-identification-badge position-absolute top-0 start-50 bg-white ms-3 text-black border border-dark rounded-circle p-1" aria-hidden="true"></i><?php } ?>
                                                            </div>
                                                            <?php
                                                        }
                                                    } ?>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-6 struttura-col-storespecialist rounded p-2" data-negozio-id="<?php echo esc_attr( $negozio_id ); ?>" data-user-ids="<?php echo esc_attr( implode( ',', $agente_ids ) ); ?>">
                                                    <span class="d-block fw-bold mb-2">Store specialist</span>
                                                    <div class="d-flex flex-wrap gap-3">
                                                    <?php if ( ! empty( $agente_ids ) ) {
                                                        foreach ( $agente_ids as $uid ) {
                                                            $u = get_user_by( 'id', $uid );
                                                            if ( ! $u ) continue;
                                                            $thumb = struttura_get_user_thumb_url( $uid );
                                                            $ag_risorsa_id = struttura_get_risorsa_id_by_user( $uid );
                                                            ?>
                                                            <div class="struttura-user-card rounded position-relative text-center struttura-risorsa-trigger struttura-risorsa-draggable" role="button" tabindex="0" draggable="true" data-risorsa-id="<?php echo esc_attr( $ag_risorsa_id ); ?>" data-user-id="<?php echo esc_attr( $uid ); ?>" data-user-name="<?php echo esc_attr( $u->display_name ); ?>" data-ruolo="agente" data-negozio-id="<?php echo esc_attr( $negozio_id ); ?>" title="Gestisci risorsa">
                                                                <?php if ( $thumb ) { ?>
                                                                    <img src="<?php echo esc_url( $thumb ); ?>" alt="" width="60" height="60" class="rounded struttura-user-thumb">
                                                                <?php } else { echo get_avatar( $uid, 60, '', '', array( 'class' => 'rounded struttura-user-thumb' ) ); } ?>
                                                                <span class="d-block mt-1 struttura-user-name"><?php echo esc_html( $u->display_name ); ?></span>
                                                                <?php if ( $ag_risorsa_id ) { ?><i class="ph ph-identification-badge position-absolute top-0 start-50 bg-white ms-3 text-black border border-dark rounded-circle p-1" aria-hidden="true"></i><?php } ?>
                                                            </div>
                                                            <?php
                                                        }
                                                    } ?>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-md-1 bg-rosso rounded d-flex justify-content-center align-items-center p-2 struttura-col-rimuovi" data-negozio-id="<?php echo esc_attr( $negozio_id ); ?>">
                                                    <i class="ph-fill ph-sign-out text-white h3 mb-0" aria-hidden="true"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                <?php
                                }
                                $the_query_neg->reset_postdata();
                                ?>
                            </ul>
                            </div>
                        </div>
                        <?php
                    }
                    wp_reset_postdata();
                } else {
                    echo '<p class="text-muted">Nessuna azienda (emittente) presente.</p>';
                }
                ?>
            </div>
            <div class="col-12 col-md-3">
                <div id="struttura-risorse-content-wrapper">
                <div id="struttura-risorse-content">
                <h3 class="h5 font-700 mb-3">Risorse disponibili</h3>
                <div class="mb-3">
                    <button type="button" class="btn btn-link border-0 border-bottom rounded-0 py-2 w-100 text-start d-flex align-items-center text-secondary font-700 text-decoration-none text-uppercase risorse-collapse-btn" data-bs-toggle="collapse" data-bs-target="#risorse-collapse-salesmanager" aria-expanded="false" aria-controls="risorse-collapse-salesmanager">
                        <i class="ph ph-caret-right me-2 collapse-caret"></i>
                        Sales Manager
                    </button>
                    <div class="collapse" id="risorse-collapse-salesmanager">
                        <div class="ms-3 mt-2 d-flex flex-wrap gap-3 justify-content-center">
                            <?php
                            $salesmanager_users = get_users( array( 'role' => 'salesmanager', 'orderby' => 'display_name', 'order' => 'ASC' ) );
                            if ( ! empty( $salesmanager_users ) ) {
                                foreach ( $salesmanager_users as $sm_u ) {
                                    $sm_uid = $sm_u->ID;
                                    $sm_thumb = struttura_get_user_thumb_url( $sm_uid );
                                    $sm_risorsa_id = struttura_get_risorsa_id_by_user( $sm_uid );
                                    ?>
                                    <div class="struttura-user-card rounded position-relative text-center struttura-risorsa-trigger struttura-risorsa-draggable" role="button" tabindex="0" draggable="true" data-risorsa-id="<?php echo esc_attr( $sm_risorsa_id ); ?>" data-user-id="<?php echo esc_attr( $sm_uid ); ?>" data-user-name="<?php echo esc_attr( $sm_u->display_name ); ?>" data-ruolo="salesmanager" data-negozio-id="" title="Trascina su un negozio">
                                        <?php if ( $sm_thumb ) { ?>
                                            <img src="<?php echo esc_url( $sm_thumb ); ?>" alt="" width="60" height="60" class="rounded struttura-user-thumb">
                                        <?php } else { echo get_avatar( $sm_uid, 60, '', '', array( 'class' => 'rounded struttura-user-thumb' ) ); } ?>
                                        <span class="d-block mt-1 struttura-user-name"><?php echo esc_html( $sm_u->display_name ); ?></span>
                                        <?php if ( $sm_risorsa_id ) { ?><i class="ph ph-identification-badge position-absolute top-0 start-50 bg-white ms-3 text-black border border-dark rounded-circle p-1" aria-hidden="true"></i><?php } ?>
                                    </div>
                                    <?php
                                }
                            } else {
                                echo '<span class="text-muted small">Nessun Sales Manager.</span>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <button type="button" class="btn btn-link border-0 border-bottom rounded-0 py-2 w-100 text-start d-flex align-items-center text-secondary font-700 text-decoration-none text-uppercase risorse-collapse-btn" data-bs-toggle="collapse" data-bs-target="#risorse-collapse-storemanager" aria-expanded="false" aria-controls="risorse-collapse-storemanager">
                        <i class="ph ph-caret-right me-2 collapse-caret"></i>
                        Store manager/specialist
                    </button>
                    <div class="collapse" id="risorse-collapse-storemanager">
                        <div class="ms-3 mt-2 d-flex flex-wrap gap-3 justify-content-center">
                            <?php
                            $store_agente_users = get_users( array( 'role__in' => array( 'storemanager', 'agente' ), 'orderby' => 'display_name', 'order' => 'ASC' ) );
                            if ( ! empty( $store_agente_users ) ) {
                                foreach ( $store_agente_users as $st_u ) {
                                    $st_uid = $st_u->ID;
                                    $st_ruolo = ! empty( $st_u->roles[0] ) ? $st_u->roles[0] : '';
                                    $st_thumb = struttura_get_user_thumb_url( $st_uid );
                                    $st_risorsa_id = struttura_get_risorsa_id_by_user( $st_uid );
                                    ?>
                                    <div class="struttura-user-card rounded position-relative text-center struttura-risorsa-trigger struttura-risorsa-draggable" role="button" tabindex="0" draggable="true" data-risorsa-id="<?php echo esc_attr( $st_risorsa_id ); ?>" data-user-id="<?php echo esc_attr( $st_uid ); ?>" data-user-name="<?php echo esc_attr( $st_u->display_name ); ?>" data-ruolo="<?php echo esc_attr( $st_ruolo ); ?>" data-negozio-id="" title="Trascina su un negozio">
                                        <?php if ( $st_thumb ) { ?>
                                            <img src="<?php echo esc_url( $st_thumb ); ?>" alt="" width="60" height="60" class="rounded struttura-user-thumb">
                                        <?php } else { echo get_avatar( $st_uid, 60, '', '', array( 'class' => 'rounded struttura-user-thumb' ) ); } ?>
                                        <span class="d-block mt-1 struttura-user-name"><?php echo esc_html( $st_u->display_name ); ?></span>
                                        <?php if ( $st_risorsa_id ) { ?><i class="ph ph-identification-badge position-absolute top-0 start-50 bg-white ms-3 text-black border border-dark rounded-circle p-1" aria-hidden="true"></i><?php } ?>
                                    </div>
                                    <?php
                                }
                            } else {
                                echo '<span class="text-muted small">Nessun Store manager o Store specialist.</span>';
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
</div>

<!-- Offcanvas colonna Risorse disponibili (mobile) -->
<div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="offcanvasRisorse" aria-labelledby="offcanvasRisorseLabel">
    <div class="offcanvas-header pt-0">
        <h5 class="offcanvas-title" id="offcanvasRisorseLabel">Risorse disponibili</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Chiudi"></button>
    </div>
    <div class="offcanvas-body p-3" id="offcanvasRisorseBody"></div>
</div>

<!-- Modale Gestisci risorsa -->
<div class="modal fade" id="modaleGestisciRisorsa" tabindex="-1" aria-labelledby="modaleGestisciRisorsaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-circle">
            <div class="modal-header d-flex justify-content-center flex-column align-items-center border-0 pb-0">
                <button type="button" class="btn-close mx-0 mb-2" data-bs-dismiss="modal" aria-label="Chiudi"></button>
                <h5 class="modal-title" id="modaleGestisciRisorsaLabel">Gestisci <span id="gestisci-risorsa-nome-label">—</span></h5>
            </div>
            <div class="modal-body">
                <input type="hidden" id="gestisci-risorsa-id" value="">
                <input type="hidden" id="gestisci-risorsa-user-id" value="">
                <input type="hidden" id="gestisci-risorsa-ruolo" value="">
                <input type="hidden" id="gestisci-risorsa-negozio-id" value="">
                <span id="gestisci-risorsa-base-url" class="d-none"><?php echo esc_url( home_url( '/risorsa?rsr=' ) ); ?></span>
                <span id="gestisci-risorsa-elenco-risorse-url" class="d-none"><?php echo esc_url( home_url( '/elenco-risorse' ) ); ?></span>
                <div id="gestisci-risorsa-azioni" class="d-flex justify-content-center align-items-center gap-2">
                    <a href="#" id="btn-gestisci-vedi-scheda" class="bottoncino-brand" data-ruoli="salesmanager,storemanager,agente" title="Vedi scheda risorsa"><i class="ph ph-identification-card"></i></a>
                    <a href="#" id="btn-gestisci-crea-scheda" class="bottoncino-verde d-none" data-ruoli="salesmanager,storemanager,agente" title="Crea scheda per questo utente"><i class="ph ph-user-circle-plus"></i></a>
                    <button type="button" class="bottoncino-arancione btn-gestisci-azione btn-sposta-store-manager" data-ruoli="agente" data-azione="sposta-store-manager" title="Sposta in store manager"><i class="ph ph-share-fat" aria-hidden="true"></i></button>
                    <button type="button" class="bottoncino-verde btn-gestisci-azione" data-ruoli="storemanager" data-azione="sposta-store-specialist" title="Sposta in store specialist"><i class="ph ph-share-fat"></i></button>
                    <button type="button" class="bottoncino-rosso btn-gestisci-azione" data-ruoli="salesmanager,storemanager,agente" data-azione="togli-da-negozio" title="Togli da questo negozio"><i class="ph-fill ph-sign-out"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function() {
    (function() {
        var content = document.getElementById('struttura-risorse-content');
        var wrapper = document.getElementById('struttura-risorse-content-wrapper');
        var offcanvasBody = document.getElementById('offcanvasRisorseBody');
        var mdBreakpoint = 768;
        function placeRisorseContent() {
            if (!content || !wrapper || !offcanvasBody) return;
            if (window.innerWidth < mdBreakpoint) {
                if (content.parentNode !== offcanvasBody) offcanvasBody.appendChild(content);
            } else {
                if (content.parentNode !== wrapper) wrapper.appendChild(content);
            }
        }
        placeRisorseContent();
        window.addEventListener('resize', placeRisorseContent);
    })();
    function ruoliContiene(ruoliStr, ruolo) {
        if (!ruolo) return false;
        var list = (ruoliStr || '').split(',').map(function(r) { return r.trim(); });
        return list.indexOf(ruolo) !== -1;
    }
    var strutturaDragJustHappened = false;
    jQuery(document).on('click', '.struttura-risorsa-trigger', function() {
        var card = jQuery(this);
        if (card.hasClass('struttura-risorsa-draggable') && strutturaDragJustHappened) {
            strutturaDragJustHappened = false;
            return;
        }
        var risorsaId = card.data('risorsa-id') || '';
        var userId = card.data('user-id') || '';
        var ruolo = card.data('ruolo') || '';
        var negozioId = card.data('negozio-id') || '';
        var userName = card.data('user-name') || '—';
        var baseUrl = jQuery('#gestisci-risorsa-base-url').text();
        var elencoRisorseUrl = jQuery('#gestisci-risorsa-elenco-risorse-url').text();
        if (risorsaId) {
            window.location.href = baseUrl + risorsaId;
            return;
        }
        jQuery('#gestisci-risorsa-id').val('');
        jQuery('#gestisci-risorsa-user-id').val(userId);
        jQuery('#gestisci-risorsa-ruolo').val(ruolo);
        jQuery('#gestisci-risorsa-negozio-id').val(negozioId);
        jQuery('#gestisci-risorsa-nome-label').text(userName);
        jQuery('#btn-gestisci-vedi-scheda').hide();
        jQuery('#btn-gestisci-crea-scheda').attr('href', elencoRisorseUrl + '?nuova_risorsa_user=' + encodeURIComponent(userId) + '&nuova_risorsa_nome=' + encodeURIComponent(userName)).removeClass('d-none').show();
        jQuery('#gestisci-risorsa-azioni .btn-gestisci-azione').hide();
        var modal = new bootstrap.Modal(document.getElementById('modaleGestisciRisorsa'));
        modal.show();
    });
    jQuery(document).on('keydown', '.struttura-risorsa-trigger', function(e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); jQuery(this).click(); }
    });
    (function() {
        var ajaxurl = <?php echo json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
        var nonceSm = <?php echo json_encode( wp_create_nonce( 'struttura_assegna_sm' ) ); ?>;
        var nonceRisorsa = <?php echo json_encode( wp_create_nonce( 'struttura_assegna_risorsa_negozio' ) ); ?>;
        var nonceRimuovi = <?php echo json_encode( wp_create_nonce( 'struttura_rimuovi_risorsa_negozio' ) ); ?>;
        var draggedCard = null;
        function makeCardForZone(card, negozioId, ruolo, keepDraggable) {
            var clone = card.clone();
            if (!keepDraggable) {
                clone.removeClass('struttura-risorsa-draggable').removeAttr('draggable');
            }
            clone.attr('data-negozio-id', negozioId);
            clone.attr('title', 'Gestisci risorsa');
            clone.data('negozio-id', negozioId);
            if (ruolo) clone.attr('data-ruolo', ruolo).data('ruolo', ruolo);
            return clone;
        }
        jQuery(document).on('dragstart', '.struttura-risorsa-draggable', function(e) {
            strutturaDragJustHappened = true;
            draggedCard = jQuery(this);
            jQuery(this).addClass('struttura-card-dragging');
            var card = jQuery(this);
            var negozioIdVal = card.data('negozio-id');
            var fromLeft = !!(negozioIdVal !== undefined && negozioIdVal !== '' && String(negozioIdVal).length > 0);
            var payload = { userId: card.data('user-id'), ruolo: card.data('ruolo'), fromLeft: fromLeft };
            if (fromLeft) {
                payload.sourceNegozioId = negozioIdVal;
                var ruolo = card.data('ruolo');
                payload.sourceTipo = ruolo === 'salesmanager' ? 'salesmanager' : (ruolo === 'storemanager' ? 'storemanager' : 'storespecialist');
            }
            e.originalEvent.dataTransfer.setData('text/plain', JSON.stringify(payload));
            e.originalEvent.dataTransfer.effectAllowed = 'move';
        });
        jQuery(document).on('dragend', '.struttura-risorsa-draggable', function() {
            jQuery(this).removeClass('struttura-card-dragging');
            jQuery('.struttura-col-salesmanager, .struttura-col-storemanager, .struttura-col-storespecialist, .struttura-col-rimuovi').removeClass('struttura-drop-zone-active');
            draggedCard = null;
            setTimeout(function() { strutturaDragJustHappened = false; }, 0);
        });
        jQuery(document).on('dragover', '.struttura-col-salesmanager', function(e) {
            e.preventDefault();
            e.originalEvent.dataTransfer.dropEffect = 'move';
            jQuery(this).addClass('struttura-drop-zone-active');
        });
        jQuery(document).on('dragleave', '.struttura-col-salesmanager', function(e) {
            if (!e.relatedTarget || !jQuery(this).get(0).contains(e.relatedTarget)) jQuery(this).removeClass('struttura-drop-zone-active');
        });
        jQuery(document).on('drop', '.struttura-col-salesmanager', function(e) {
            e.preventDefault();
            var data;
            try { data = JSON.parse(e.originalEvent.dataTransfer.getData('text/plain')); } catch (err) { return; }
            if (!data || data.ruolo !== 'salesmanager' || data.fromLeft) return;
            var zone = jQuery(this);
            var negozioId = zone.data('negozio-id');
            var currentSmId = zone.data('sm-user-id') || '';
            if (String(data.userId) === String(currentSmId)) {
                alert('Questo utente è già Sales Manager per questo negozio');
                return;
            }
            var cardRef = draggedCard;
            jQuery.post(ajaxurl, {
                action: 'struttura_assegna_salesmanager',
                nonce: nonceSm,
                negozio_id: negozioId,
                user_id: data.userId
            }).done(function(r) {
                if (r && r.success && cardRef && cardRef.length) {
                    zone.children().not(':first').remove();
                    zone.append(makeCardForZone(cardRef, negozioId, 'salesmanager', false));
                    zone.data('sm-user-id', data.userId);
                } else if (!r || !r.success) {
                    alert(r && r.data ? r.data : 'Errore durante l\'assegnazione.');
                }
            }).fail(function() { alert('Errore di connessione.'); });
        });
        jQuery(document).on('dragover', '.struttura-col-storemanager, .struttura-col-storespecialist', function(e) {
            e.preventDefault();
            e.originalEvent.dataTransfer.dropEffect = 'move';
            jQuery(this).addClass('struttura-drop-zone-active');
        });
        jQuery(document).on('dragleave', '.struttura-col-storemanager, .struttura-col-storespecialist', function(e) {
            if (!e.relatedTarget || !jQuery(this).get(0).contains(e.relatedTarget)) jQuery(this).removeClass('struttura-drop-zone-active');
        });
        jQuery(document).on('drop', '.struttura-col-storemanager, .struttura-col-storespecialist', function(e) {
            e.preventDefault();
            var data;
            try { data = JSON.parse(e.originalEvent.dataTransfer.getData('text/plain')); } catch (err) { return; }
            if (!data) return;
            var zone = jQuery(this);
            var isStoremanagerZone = zone.hasClass('struttura-col-storemanager');
            if (data.fromLeft && isStoremanagerZone && data.ruolo === 'storemanager') return;
            if (data.fromLeft && !isStoremanagerZone && data.ruolo === 'agente') return;
            if (data.ruolo !== 'storemanager' && data.ruolo !== 'agente') return;
            var negozioId = zone.data('negozio-id');
            var userIdsStr = zone.data('user-ids') || '';
            var userIds = userIdsStr ? userIdsStr.toString().split(',').map(function(id) { return id.trim(); }).filter(Boolean) : [];
            if (userIds.indexOf(String(data.userId)) !== -1) {
                alert('Risorsa già presente in questo negozio');
                return;
            }
            var tipo = isStoremanagerZone ? 'storemanager' : 'storespecialist';
            var cardRef = draggedCard;
            var fromLeft = !!data.fromLeft;
            var ruoloAttr = (tipo === 'storemanager') ? 'storemanager' : 'agente';
            jQuery.post(ajaxurl, {
                action: 'struttura_assegna_risorsa_negozio',
                nonce: nonceRisorsa,
                negozio_id: negozioId,
                user_id: data.userId,
                tipo: tipo
            }).done(function(r) {
                if (r && r.success && cardRef && cardRef.length) {
                    var container = zone.find('.d-flex.flex-wrap.gap-3');
                    if (!container.length) {
                        zone.find('span.d-block').remove();
                        container = jQuery('<div class="d-flex flex-wrap gap-3"></div>');
                        zone.append(container);
                    }
                    container.append(makeCardForZone(cardRef, negozioId, ruoloAttr, true));
                    userIds.push(String(data.userId));
                    zone.data('user-ids', userIds.join(','));
                    if (fromLeft) {
                        cardRef.remove();
                        if (data.sourceNegozioId && data.sourceTipo) {
                            var srcClass = data.sourceTipo === 'storemanager' ? 'struttura-col-storemanager' : 'struttura-col-storespecialist';
                            jQuery('.' + srcClass).filter(function() { return jQuery(this).data('negozio-id') == data.sourceNegozioId; }).each(function() {
                                var z = jQuery(this);
                                var srcIds = (z.data('user-ids') || '').toString().split(',').map(function(id) { return id.trim(); }).filter(Boolean);
                                srcIds = srcIds.filter(function(id) { return String(id) !== String(data.userId); });
                                z.data('user-ids', srcIds.join(','));
                            });
                            jQuery.post(ajaxurl, {
                                action: 'struttura_rimuovi_risorsa_negozio',
                                nonce: nonceRimuovi,
                                negozio_id: data.sourceNegozioId,
                                user_id: data.userId,
                                tipo: data.sourceTipo
                            });
                        }
                    }
                } else if (!r || !r.success) {
                    alert(r && r.data ? r.data : 'Errore durante l\'assegnazione.');
                }
            }).fail(function() { alert('Errore di connessione.'); });
        });
        jQuery(document).on('dragover', '.struttura-col-rimuovi', function(e) {
            e.preventDefault();
            e.originalEvent.dataTransfer.dropEffect = 'move';
            jQuery(this).addClass('struttura-drop-zone-active');
        });
        jQuery(document).on('dragleave', '.struttura-col-rimuovi', function(e) {
            if (!e.relatedTarget || !jQuery(this).get(0).contains(e.relatedTarget)) jQuery(this).removeClass('struttura-drop-zone-active');
        });
        jQuery(document).on('drop', '.struttura-col-rimuovi', function(e) {
            e.preventDefault();
            var data;
            try { data = JSON.parse(e.originalEvent.dataTransfer.getData('text/plain')); } catch (err) { return; }
            if (!data || !data.fromLeft || !data.sourceNegozioId || !data.sourceTipo) return;
            var zone = jQuery(this);
            var negozioId = zone.data('negozio-id');
            if (String(negozioId) !== String(data.sourceNegozioId)) return;
            var cardRef = draggedCard;
            jQuery.post(ajaxurl, {
                action: 'struttura_rimuovi_risorsa_negozio',
                nonce: nonceRimuovi,
                negozio_id: data.sourceNegozioId,
                user_id: data.userId,
                tipo: data.sourceTipo
            }).done(function(r) {
                if (r && r.success && cardRef && cardRef.length) {
                    cardRef.remove();
                    if (data.sourceTipo === 'salesmanager') {
                        jQuery('.struttura-col-salesmanager').filter(function() { return jQuery(this).data('negozio-id') == data.sourceNegozioId; }).each(function() {
                            var z = jQuery(this);
                            z.children().not(':first').remove();
                            z.data('sm-user-id', '');
                        });
                    } else {
                        var srcClass = data.sourceTipo === 'storemanager' ? 'struttura-col-storemanager' : 'struttura-col-storespecialist';
                        jQuery('.' + srcClass).filter(function() { return jQuery(this).data('negozio-id') == data.sourceNegozioId; }).each(function() {
                            var z = jQuery(this);
                            var srcIds = (z.data('user-ids') || '').toString().split(',').map(function(id) { return id.trim(); }).filter(Boolean);
                            srcIds = srcIds.filter(function(id) { return String(id) !== String(data.userId); });
                            z.data('user-ids', srcIds.join(','));
                        });
                    }
                } else if (!r || !r.success) {
                    alert(r && r.data ? r.data : 'Errore durante la rimozione.');
                }
            }).fail(function() { alert('Errore di connessione.'); });
        });
    })();
});
</script>

<?php } ?>
<style>
body { position: relative; }
.struttura-col-main { position: sticky; top: 5rem; align-self: start; }
.emitt-btn { font-size: 20px; }
.negozio-btn { font-size: 16px; }
.collapse-caret { transition: transform 0.2s ease; }
button[aria-expanded="true"] .collapse-caret { transform: rotate(90deg); }
.struttura-risorsa-trigger { cursor: pointer; }
.struttura-risorsa-draggable { cursor: grab; }
.struttura-risorsa-draggable:active { cursor: grabbing; }
.struttura-user-card { display: flex; flex-direction: column; align-items: center; transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease; }
.struttura-user-card.struttura-card-dragging { background-color: #fff350; }
.struttura-user-card.struttura-dragging { transform: rotate(-4deg); box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.2); }
.struttura-col-salesmanager,
.struttura-col-storemanager,
.struttura-col-storespecialist,
.struttura-col-rimuovi { transition: background-color 0.2s ease; }
.struttura-col-salesmanager.struttura-drop-zone-active { background-color: #a799ff !important; }
.struttura-col-storemanager.struttura-drop-zone-active { background-color: #ffc160 !important; }
.struttura-col-storespecialist.struttura-drop-zone-active { background-color: #92ff9b !important; }
.struttura-col-rimuovi.struttura-drop-zone-active { background-color: #ff2439 !important; }
.struttura-user-thumb { width: 60px; height: 60px; object-fit: cover; display: block; margin: 0 auto; }
.struttura-user-card .avatar { width: 60px !important; height: 60px !important; display: block !important; margin: 0 auto; border-radius: 0.25rem; }
.struttura-user-name { font-size: 12px; }
.struttura-col-salesmanager { background-color: #e8e6f5; }
.struttura-col-storemanager { background-color: #fff3e0; }
.struttura-col-storespecialist { background-color: #e8f5e9; }
.struttura-col-rimuovi { background-color: #c95762 !important; }
.struttura-pencil { color: #6c757d; transition: color 0.2s ease; }
.struttura-pencil:hover,
.emitt-btn:hover .struttura-pencil-emitt,
.negozio-btn:hover .struttura-pencil-negozio,
.struttura-pencil-link:hover .struttura-pencil { color: #000; }
.struttura-pencil-link { text-decoration: none; color: inherit; }
.emitt-btn .struttura-pencil-emitt { font-size: 20px; }
.negozio-btn .struttura-pencil-negozio { font-size: 16px; }
.btn-sposta-store-manager i { display: inline-block; transform: scaleX(-1); }
#offcanvasRisorseBody h3 { display: none; }
</style>
<?php get_footer('vuoto'); ?>
