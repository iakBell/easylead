<?php
/**
 * Template name: Collega API Fatture in Cloud
 * Pagina per esperimenti sull'utilizzo delle API di Fatture in Cloud.
 */
?>
<?php get_header(); ?>

<?php
if ( ! is_user_logged_in() ) {
    get_template_part( 'pagina-riservata' );
} else {
    global $current_user;
    $ruolo = $current_user->roles[0] ?? '';
    $can_access = in_array( $ruolo, array( 'administrator', 'amministrazione', 'analista' ), true );
    if ( ! $can_access ) {
        echo '<div class="wrap pt-0 pt-md-4"><div class="container-fluid"><div class="row"><div class="col-12 my-5">';
        echo '<p class="text-center text-danger h4">Accesso negato. Non hai i permessi necessari.</p>';
        echo '</div></div></div></div>';
    } else {
        /**
         * Chiama API Fatture in Cloud per elenco documenti emessi e ricevuti, poi filtra per data = oggi.
         * received_documents richiede il parametro type (es. expense). Evitiamo il filtro q in richiesta per ridurre 422.
         * Restituisce array con 'error' => messaggio in caso di errore, altrimenti 'issued' e 'received' (array di documenti).
         */
        function collega_fic_fetch_documents_today( $company_id, $token ) {
            $today = gmdate( 'Y-m-d' );
            $out = array( 'issued' => array(), 'received' => array() );
            $base = 'https://api-v2.fattureincloud.it/c/' . (int) $company_id;
            $headers = array( 'Authorization: Bearer ' . $token, 'Accept: application/json' );

            // Issued documents: l'API richiede il parametro type. Chiamata per ogni tipo e merge.
            $issued_types = array( 'invoice', 'credit_note', 'quote', 'proforma', 'receipt', 'delivery_note', 'order', 'work_report', 'supplier_order' );
            $issued_raw = array();
            foreach ( $issued_types as $doc_type ) {
                $url_issued = $base . '/issued_documents?page=1&per_page=100&type=' . rawurlencode( $doc_type );
                $curl = curl_init();
                curl_setopt_array( $curl, array(
                    CURLOPT_URL            => $url_issued,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_HTTPHEADER     => $headers,
                    CURLOPT_TIMEOUT        => 30,
                ) );
                $response = curl_exec( $curl );
                $http_code = (int) curl_getinfo( $curl, CURLINFO_HTTP_CODE );
                $curl_err = curl_error( $curl );
                curl_close( $curl );
                if ( $curl_err ) {
                    return array( 'error' => 'Errore di connessione a Fatture in Cloud: ' . $curl_err );
                }
                if ( $http_code < 200 || $http_code >= 300 ) {
                    $decoded = json_decode( $response, true );
                    $msg = isset( $decoded['error'] ) && isset( $decoded['error']['message'] ) ? $decoded['error']['message'] : ( 'HTTP ' . $http_code );
                    return array( 'error' => 'Fatture in Cloud ha rifiutato la richiesta (documenti emessi, type=' . $doc_type . '): ' . esc_html( $msg ) );
                }
                $decoded = json_decode( $response, true );
                $page_data = isset( $decoded['data'] ) && is_array( $decoded['data'] ) ? $decoded['data'] : array();
                $issued_raw = array_merge( $issued_raw, $page_data );
            }
            foreach ( $issued_raw as $doc ) {
                $doc_date = isset( $doc['date'] ) ? $doc['date'] : '';
                if ( $doc_date === $today ) {
                    $out['issued'][] = $doc;
                }
            }

            // Received documents: GET con type=expense (richiesto dall'API) e paginazione
            $url_received = $base . '/received_documents?page=1&per_page=100&type=expense';
            $curl = curl_init();
            curl_setopt_array( $curl, array(
                CURLOPT_URL            => $url_received,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER     => $headers,
                CURLOPT_TIMEOUT        => 30,
            ) );
            $response = curl_exec( $curl );
            $http_code = (int) curl_getinfo( $curl, CURLINFO_HTTP_CODE );
            $curl_err = curl_error( $curl );
            curl_close( $curl );
            if ( $curl_err ) {
                return array( 'error' => 'Errore di connessione a Fatture in Cloud: ' . $curl_err );
            }
            if ( $http_code < 200 || $http_code >= 300 ) {
                $decoded = json_decode( $response, true );
                $msg = isset( $decoded['error'] ) && isset( $decoded['error']['message'] ) ? $decoded['error']['message'] : ( 'HTTP ' . $http_code );
                return array( 'error' => 'Fatture in Cloud ha rifiutato la richiesta (documenti ricevuti): ' . esc_html( $msg ) );
            }
            $decoded = json_decode( $response, true );
            $received_raw = isset( $decoded['data'] ) && is_array( $decoded['data'] ) ? $decoded['data'] : array();
            foreach ( $received_raw as $doc ) {
                $doc_date = isset( $doc['date'] ) ? $doc['date'] : '';
                if ( $doc_date === $today ) {
                    $out['received'][] = $doc;
                }
            }

            return $out;
        }

        $the_query_fic = new WP_Query( array(
            'post_type'   => 'emittenti',
            'post_status' => 'publish',
            'orderby'    => 'meta_value',
            'meta_key'   => 'emittNome',
            'order'      => 'ASC',
        ) );
        $emittenti_list = array();
        if ( $the_query_fic->have_posts() ) {
            while ( $the_query_fic->have_posts() ) {
                $the_query_fic->the_post();
                $emitt_id = get_the_ID();
                $emitt_fid_token  = get_post_meta( $emitt_id, 'emittFidToken', true );
                $emitt_fid_id     = get_post_meta( $emitt_id, 'emittFidID', true );
                $emitt_fic_email  = get_post_meta( $emitt_id, 'emittFicEmail', true );
                $emitt_nome = get_post_meta( $emitt_id, 'emittNome', true );
                if ( ! $emitt_nome ) {
                    $emitt_nome = get_the_title();
                }
                $fic_ok = ( $emitt_fid_token !== '' && $emitt_fid_id !== '' && $emitt_fic_email !== '' );
                $emittenti_list[] = array(
                    'id'     => $emitt_id,
                    'nome'   => $emitt_nome,
                    'fic_ok'  => $fic_ok,
                    'fic_id' => $emitt_fid_id,
                    'token'  => $fic_ok ? $emitt_fid_token : '',
                    'email'  => $emitt_fic_email,
                );
            }
            wp_reset_postdata();
            usort( $emittenti_list, function( $a, $b ) {
                if ( $a['fic_ok'] && ! $b['fic_ok'] ) return -1;
                if ( ! $a['fic_ok'] && $b['fic_ok'] ) return 1;
                return strcasecmp( $a['nome'], $b['nome'] );
            } );
        }
        ?>
<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 py-4">
                <h1 class="mb-4">Check collegamento emittenti con Fatture in Cloud</h1>
                <?php if ( empty( $emittenti_list ) ) : ?>
                    <p class="text-muted">Nessuna emittente.</p>
                <?php else : ?>
                    <p class="small text-muted mb-4">Fatture in entrata e in uscita con data odierna (<?php echo esc_html( gmdate( 'd/m/Y' ) ); ?>).</p>
                    <div class="d-flex flex-column gap-3" style="max-width: 800px;">
                        <?php foreach ( $emittenti_list as $e ) : ?>
                            <div class="border rounded p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <strong><?php echo esc_html( $e['nome'] ); ?></strong>
                                        <br><span class="small text-muted"><?php echo $e['fic_ok'] ? 'ID: ' . esc_html( $e['fic_id'] ) . ' · Email: ' . esc_html( $e['email'] ) : '—'; ?></span>
                                    </div>
                                    <?php if ( $e['fic_ok'] ) : ?>
                                        <i class="ph ph-plugs-connected bottoncino-verde" title="API FIC collegate" aria-hidden="true"></i>
                                    <?php else : ?>
                                        <i class="ph ph-plugs bottoncino-rosso" title="API FIC non collegate" aria-hidden="true"></i>
                                    <?php endif; ?>
                                </div>
                                <?php if ( $e['fic_ok'] ) :
                                    $fic_result = collega_fic_fetch_documents_today( $e['fic_id'], $e['token'] );
                                    if ( isset( $fic_result['error'] ) ) : ?>
                                        <div class="alert alert-danger mb-0 small"><?php echo esc_html( $fic_result['error'] ); ?></div>
                                    <?php else :
                                        $issued  = $fic_result['issued'];
                                        $received = $fic_result['received'];
                                        $total   = count( $issued ) + count( $received );
                                        if ( $total === 0 ) : ?>
                                            <p class="text-success small mb-0"><strong>Collegamento a Fatture in Cloud riuscito.</strong></p>
                                            <p class="text-muted small mb-0">Non ci sono fatture in entrata o in uscita con data odierna.</p>
                                        <?php else : ?>
                                            <p class="text-success small mb-2"><strong>Collegamento riuscito.</strong> Fatture trovate: <?php echo (int) $total; ?>.</p>
                                            <ul class="list-unstyled small mb-0">
                                                <?php
                                                foreach ( array( 'issued' => $issued, 'received' => $received ) as $kind => $docs ) {
                                                    $label = $kind === 'issued' ? 'Uscita' : 'Entrata';
                                                    foreach ( $docs as $doc ) {
                                                        $tipo   = isset( $doc['type'] ) ? $doc['type'] : ( isset( $doc['category'] ) ? $doc['category'] : '—' );
                                                        $numero = isset( $doc['number'] ) ? $doc['number'] : ( isset( $doc['invoice_number'] ) ? $doc['invoice_number'] : ( isset( $doc['id'] ) ? (string) $doc['id'] : '—' ) );
                                                        $data   = isset( $doc['date'] ) ? $doc['date'] : '—';
                                                        $soggetto = '';
                                                        if ( ! empty( $doc['entity']['name'] ) ) {
                                                            $soggetto = $doc['entity']['name'];
                                                        } elseif ( ! empty( $doc['description'] ) ) {
                                                            $soggetto = $doc['description'];
                                                        } else {
                                                            $soggetto = '—';
                                                        }
                                                        $importo = isset( $doc['amount_gross'] ) ? (float) $doc['amount_gross'] : ( isset( $doc['amount_net'] ) ? (float) $doc['amount_net'] : null );
                                                        $importo_str = $importo !== null ? number_format( $importo, 2, ',', '.' ) . ' €' : '—';
                                                        echo '<li class="mb-1">' . esc_html( $label ) . ' · ' . esc_html( $tipo ) . ' n. ' . esc_html( $numero ) . ' del ' . esc_html( $data ) . ' – ' . esc_html( $soggetto ) . ' – ' . esc_html( $importo_str ) . '</li>';
                                                    }
                                                }
                                                ?>
                                            </ul>
                                        <?php endif;
                                    endif;
                                endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php
    }
}
?>

<?php get_footer( 'vuoto' ); ?>
