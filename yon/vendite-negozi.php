<?php
/* Template name: Vendite negozi */
?>
<?php get_header(); ?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user_id = $current_user->ID;
    $ruolo = isset( $current_user->roles[0] ) ? $current_user->roles[0] : '';

    // Accesso consentito solo a administrator e amministrazione
    if ( $ruolo !== 'administrator' && $ruolo !== 'amministrazione' ) {
        ?>
<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Vendite negozi</strong></h1>
            </div>
            <div class="col-12 my-5">
                <p class="text-center text-danger h4">Accesso negato. Non hai i permessi necessari per accedere a questa pagina.</p>
            </div>
        </div>
    </div>
</div>
<?php
        get_footer( 'vuoto' );
        exit;
    }

    /**
     * Ottiene un Access Token OAuth2 (client_credentials) e lo usa per le API vendite/chiusure.
     * Il token viene salvato in wp_options e riutilizzato fino a scadenza (expires_in - 60 secondi di buffer).
     *
     * @return string|null Access token o null in caso di errore.
     */
    function vendite_negozi_get_oauth_token() {
        $client_id     = defined( 'VENDITE_NEGOZI_CLIENT_ID' ) ? VENDITE_NEGOZI_CLIENT_ID : 'dc96f4959186b960bb958f3929647af6';
        $client_secret = defined( 'VENDITE_NEGOZI_CLIENT_SECRET' ) ? VENDITE_NEGOZI_CLIENT_SECRET : '0164055c6b7ea119917b8d7bd36b46de6754fe1c5ec27eb8168215ad1b5a311f';
        $cached_token  = get_option( 'vendite_negozi_oauth_token', '' );
        $expiry        = (int) get_option( 'vendite_negozi_oauth_token_expiry', 0 );
        if ( $cached_token !== '' && $expiry > time() ) {
            return $cached_token;
        }
        $token_url = 'http://85.94.215.97/api/oauth/token';
        $body      = array(
            'grant_type'    => 'client_credentials',
            'client_id'     => $client_id,
            'client_secret' => $client_secret,
        );
        $resp = wp_remote_post( $token_url, array(
            'timeout'   => 30,
            'sslverify' => false,
            'headers'   => array( 'Content-Type' => 'application/x-www-form-urlencoded' ),
            'body'      => http_build_query( $body ),
        ) );
        if ( is_wp_error( $resp ) || wp_remote_retrieve_response_code( $resp ) !== 200 ) {
            return null;
        }
        $json = json_decode( wp_remote_retrieve_body( $resp ), true );
        if ( empty( $json['access_token'] ) ) {
            return null;
        }
        $expires_in = isset( $json['expires_in'] ) ? (int) $json['expires_in'] : 3600;
        update_option( 'vendite_negozi_oauth_token', $json['access_token'] );
        update_option( 'vendite_negozi_oauth_token_expiry', time() + $expires_in - 60 );
        return $json['access_token'];
    }

    // --- Gestione SYNC (POST) ---
    // ISTRUZIONI FORNITORE: Sync iniziale GET .../fetch?limit=500 (+ offset se hasMore).
    // Sync successivi GET .../fetch?since_id=LAST_ID (solo vendite con ID > LAST_ID).
    // Salvare lastSyncedId = response.syncInfo.maxId in DB locale (wp_options).
    if ( isset( $_POST['vendite_negozi_sync'] ) && ! empty( $_POST['vendite_negozi_sync_nonce'] ) && wp_verify_nonce( $_POST['vendite_negozi_sync_nonce'], 'vendite_negozi_sync' ) ) {
        set_time_limit( 300 );
        $api_fetch_url = 'http://85.94.215.97/api/v1/sales/full/fetch';
        $oauth_token   = vendite_negozi_get_oauth_token();
        $auth_headers  = array(
            'Accept' => 'application/json',
        );
        if ( $oauth_token ) {
            $auth_headers['Authorization'] = 'Bearer ' . $oauth_token;
        }
        $request_args   = array( 'timeout' => 120, 'sslverify' => false, 'headers' => $auth_headers );
        $last_synced_id = get_option( 'vendite_negozi_last_synced_id', '' );
        $total_synced   = 0;
        $synced_sales   = array();

        if ( $last_synced_id === '' || $last_synced_id === false ) {
            // 1. PRIMA VOLTA: GET .../fetch?limit=500, salva lastSyncedId = response.syncInfo.maxId; se hasMore continua con offset
            $offset = 0;
            $limit  = 500;
            do {
                $url     = add_query_arg( array( 'limit' => $limit, 'offset' => $offset ), $api_fetch_url );
                $resp    = wp_remote_get( $url, $request_args );
                $code    = wp_remote_retrieve_response_code( $resp );
                $body    = wp_remote_retrieve_body( $resp );
                $decoded = is_string( $body ) ? json_decode( $body, true ) : null;
                if ( $code !== 200 || ! is_array( $decoded ) || empty( $decoded['success'] ) ) {
                    break;
                }
                $page_data = isset( $decoded['data'] ) && is_array( $decoded['data'] ) ? $decoded['data'] : array();
                $synced_sales = array_merge( $synced_sales, $page_data );
                $total_synced += isset( $decoded['pagination']['count'] ) ? (int) $decoded['pagination']['count'] : count( $page_data );
                $max_id = isset( $decoded['syncInfo']['maxId'] ) ? $decoded['syncInfo']['maxId'] : ( isset( $decoded['pagination']['maxId'] ) ? $decoded['pagination']['maxId'] : ( isset( $decoded['syncInfo']['nextSinceId'] ) ? $decoded['syncInfo']['nextSinceId'] : null ) );
                if ( $max_id !== null ) {
                    update_option( 'vendite_negozi_last_synced_id', $max_id );
                }
                $has_more = ! empty( $decoded['pagination']['hasMore'] );
                if ( ! $has_more ) {
                    break;
                }
                $offset += $limit;
            } while ( true );
        } else {
            // 2. SYNC SUCCESSIVI: GET .../fetch?since_id=LAST_ID, solo vendite nuove; aggiorna lastSyncedId = response.syncInfo.maxId
            $url     = add_query_arg( array( 'since_id' => $last_synced_id ), $api_fetch_url );
            $resp    = wp_remote_get( $url, $request_args );
            $code    = wp_remote_retrieve_response_code( $resp );
            $body    = wp_remote_retrieve_body( $resp );
            $decoded = is_string( $body ) ? json_decode( $body, true ) : null;
            if ( $code === 200 && is_array( $decoded ) && ! empty( $decoded['success'] ) ) {
                $synced_sales = isset( $decoded['data'] ) && is_array( $decoded['data'] ) ? $decoded['data'] : array();
                $total_synced = isset( $decoded['pagination']['count'] ) ? (int) $decoded['pagination']['count'] : count( $synced_sales );
                $max_id = isset( $decoded['syncInfo']['maxId'] ) ? $decoded['syncInfo']['maxId'] : ( isset( $decoded['syncInfo']['nextSinceId'] ) ? $decoded['syncInfo']['nextSinceId'] : ( isset( $decoded['pagination']['maxId'] ) ? $decoded['pagination']['maxId'] : null ) );
                if ( $max_id !== null ) {
                    update_option( 'vendite_negozi_last_synced_id', $max_id );
                }
            }
        }

        update_option( 'vendite_negozi_synced_data', $synced_sales );

        wp_safe_redirect( add_query_arg( array( 'sync_done' => 1, 'sync_count' => $total_synced ), get_permalink() ) );
        exit;
    }

    $view_closures = isset( $_GET['view'] ) && $_GET['view'] === 'closures';
?>

<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-0 pb-0">
                <h1 class="mb-0 py-3"><strong>Vendite e chiusure negozi</strong></h1>
                <ul class="nav nav-tabs border-0 gap-1 pt-0" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a href="<?php echo esc_url( get_permalink() ); ?>" class="nav-link <?php echo ! $view_closures ? 'active' : ''; ?> rounded-top" role="tab" aria-selected="<?php echo ! $view_closures ? 'true' : 'false'; ?>">Vendite</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a href="<?php echo esc_url( add_query_arg( 'view', 'closures', get_permalink() ) ); ?>" class="nav-link <?php echo $view_closures ? 'active' : ''; ?> rounded-top" role="tab" aria-selected="<?php echo $view_closures ? 'true' : 'false'; ?>">Chiusure</a>
                    </li>
                    <li class="nav-item ms-3 align-self-center">
                        <select class="form-select form-select-sm" name="ragione_sociale" id="ragione_sociale_vendite" aria-label="Ragione sociale">
                            <option value="">Scegli azienda</option>
                            <option value="65">CMS Srl</option>
                            <option value="phone-phone-srl">Phone &amp; Phone Srl</option>
                            <option value="cms-evolution-srl">CMS Evolution Srl</option>
                        </select>
                    </li>
                    <?php if ( ! $view_closures ) { ?>
                    <li class="nav-item ms-auto">
                        <form method="post" action="<?php echo esc_url( get_permalink() ); ?>" class="d-inline">
                            <?php wp_nonce_field( 'vendite_negozi_sync', 'vendite_negozi_sync_nonce' ); ?>
                            <input type="hidden" name="vendite_negozi_sync" value="1">
                            <button type="submit" class="bottoncino-brand"><i class="ph ph-arrows-clockwise"></i></button>
                        </form>
                    </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
        <?php
        if ( ! $view_closures && isset( $_GET['sync_done'] ) && isset( $_GET['sync_count'] ) ) {
            $sync_count = (int) $_GET['sync_count'];
            echo '<div class="alert alert-success mb-3" role="alert">Sincronizzazione completata. Ricevute <strong>' . (int) $sync_count . '</strong> vendite. Il prossimo SYNC userà since_id salvato.</div>';
        }

        if ( $view_closures ) {
            // --- Chiusure: GET /api/v1/closures (lista) o GET /api/v1/closures/:id (dettaglio) ---
            $closures_base = 'http://85.94.215.97/api/v1/closures';
            $closures_result = null;
            $closures_error  = null;
            $closures_meta   = null;
            $closures_summary = null;
            $closure_single  = false; // true se abbiamo richiesto dettaglio singola chiusura

            $c_id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
            $c_organization_id = isset( $_GET['organization_id'] ) ? absint( $_GET['organization_id'] ) : 0;
            $c_attivita_id     = isset( $_GET['attivita_id'] ) ? absint( $_GET['attivita_id'] ) : 0;
            $c_attivita_nome   = isset( $_GET['attivita_nome'] ) ? sanitize_text_field( $_GET['attivita_nome'] ) : '';
            $c_stato           = isset( $_GET['stato'] ) && in_array( $_GET['stato'], array( 'CHIUSO', 'APERTO' ), true ) ? sanitize_text_field( $_GET['stato'] ) : '';
            $c_from_date       = isset( $_GET['from_date'] ) ? sanitize_text_field( $_GET['from_date'] ) : '';
            $c_to_date         = isset( $_GET['to_date'] ) ? sanitize_text_field( $_GET['to_date'] ) : '';
            $c_corrispettivi_min = isset( $_GET['corrispettivi_min'] ) ? sanitize_text_field( $_GET['corrispettivi_min'] ) : '';
            $c_corrispettivi_max = isset( $_GET['corrispettivi_max'] ) ? sanitize_text_field( $_GET['corrispettivi_max'] ) : '';
            $c_include_iva     = isset( $_GET['include_iva'] ) && $_GET['include_iva'] === '1';
            $c_include_payments = isset( $_GET['include_payments'] ) && $_GET['include_payments'] === '1';
            $c_include_cassa   = isset( $_GET['include_cassa'] ) && $_GET['include_cassa'] === '1';
            $c_page            = isset( $_GET['page'] ) ? max( 1, absint( $_GET['page'] ) ) : 1;
            $c_per_page        = isset( $_GET['per_page'] ) ? min( 100, max( 1, absint( $_GET['per_page'] ) ) ) : 20;
            $c_order_by        = isset( $_GET['order_by'] ) && in_array( $_GET['order_by'], array( 'data_chiusura', 'totale_corrispettivi', 'numero_vendite_totali' ), true ) ? sanitize_text_field( $_GET['order_by'] ) : '';
            $c_order_dir       = isset( $_GET['order_dir'] ) && in_array( $_GET['order_dir'], array( 'asc', 'desc' ), true ) ? sanitize_text_field( $_GET['order_dir'] ) : 'desc';

            $closures_query = array();
            if ( $c_organization_id > 0 ) {
                $closures_query['organization_id'] = $c_organization_id;
            }
            if ( $c_attivita_id > 0 ) {
                $closures_query['attivita_id'] = $c_attivita_id;
            }
            if ( $c_attivita_nome !== '' ) {
                $closures_query['attivita_nome'] = $c_attivita_nome;
            }
            if ( $c_stato !== '' ) {
                $closures_query['stato'] = $c_stato;
            }
            if ( $c_from_date !== '' ) {
                $closures_query['from_date'] = $c_from_date;
            }
            if ( $c_to_date !== '' ) {
                $closures_query['to_date'] = $c_to_date;
            }
            if ( $c_corrispettivi_min !== '' ) {
                $closures_query['corrispettivi_min'] = $c_corrispettivi_min;
            }
            if ( $c_corrispettivi_max !== '' ) {
                $closures_query['corrispettivi_max'] = $c_corrispettivi_max;
            }
            if ( $c_include_iva ) {
                $closures_query['include_iva'] = 'true';
            }
            if ( $c_include_payments ) {
                $closures_query['include_payments'] = 'true';
            }
            if ( $c_include_cassa ) {
                $closures_query['include_cassa'] = 'true';
            }
            $closures_query['page']     = $c_page;
            $closures_query['per_page'] = $c_per_page;
            if ( $c_order_by !== '' ) {
                $closures_query['order_by']  = $c_order_by;
                $closures_query['order_dir'] = $c_order_dir;
            }

            if ( $c_id > 0 ) {
                $closures_url   = $closures_base . '/' . $c_id;
                $closure_single = true;
            } else {
                $closures_url = add_query_arg( $closures_query, $closures_base );
            }

            $oauth_token = vendite_negozi_get_oauth_token();
            $closures_headers = array( 'Accept' => 'application/json' );
            if ( $oauth_token ) {
                $closures_headers['Authorization'] = 'Bearer ' . $oauth_token;
            }

            $closures_response = wp_remote_get( $closures_url, array(
                'timeout'   => 30,
                'sslverify' => false,
                'headers'   => $closures_headers,
            ) );

            if ( is_wp_error( $closures_response ) ) {
                $closures_error = 'Errore di connessione: ' . $closures_response->get_error_message();
            } elseif ( wp_remote_retrieve_response_code( $closures_response ) !== 200 ) {
                $closures_error = 'Errore API: risposta ' . wp_remote_retrieve_response_code( $closures_response );
                $body = wp_remote_retrieve_body( $closures_response );
                if ( $body ) {
                    $closures_error .= ' – ' . esc_html( wp_trim_words( $body, 15 ) );
                }
            } else {
                $body = wp_remote_retrieve_body( $closures_response );
                $decoded = json_decode( $body, true );
                if ( json_last_error() !== JSON_ERROR_NONE ) {
                    $closures_error = 'Risposta non valida (JSON non decodificabile).';
                } elseif ( empty( $decoded['success'] ) || $decoded['success'] !== true ) {
                    $closures_error = isset( $decoded['message'] ) ? $decoded['message'] : 'Risposta API non di successo.';
                } else {
                    $closures_result  = isset( $decoded['data'] ) ? $decoded['data'] : null;
                    $closures_meta    = isset( $decoded['meta'] ) ? $decoded['meta'] : null;
                    $closures_summary = isset( $decoded['summary'] ) ? $decoded['summary'] : null;
                }
            }
            ?>
            <div class="row mb-4">
                <div class="col-12 mt-4">
                    <form method="get" action="<?php echo esc_url( add_query_arg( 'view', 'closures', get_permalink() ) ); ?>" class="border rounded p-3 bg-light">
                        <input type="hidden" name="view" value="closures">
                        <div class="row g-2 align-items-end flex-wrap">
                            <div class="col-auto">
                                <label for="cl_id" class="form-label small mb-0">ID chiusura</label>
                                <input type="number" id="cl_id" name="id" class="form-control form-control-sm" value="<?php echo $c_id ? esc_attr( $c_id ) : ''; ?>" placeholder="Dettaglio singola" min="1">
                            </div>
                            <div class="col-auto">
                                <label for="cl_organization_id" class="form-label small mb-0">ID organizzazione</label>
                                <input type="number" id="cl_organization_id" name="organization_id" class="form-control form-control-sm" value="<?php echo $c_organization_id ? esc_attr( $c_organization_id ) : ''; ?>" placeholder="Opz." min="0">
                            </div>
                            <div class="col-auto">
                                <label for="cl_attivita_id" class="form-label small mb-0">ID attività</label>
                                <input type="number" id="cl_attivita_id" name="attivita_id" class="form-control form-control-sm" value="<?php echo $c_attivita_id ? esc_attr( $c_attivita_id ) : ''; ?>" placeholder="Opz." min="0">
                            </div>
                            <div class="col-auto">
                                <label for="cl_attivita_nome" class="form-label small mb-0">Attività (nome)</label>
                                <input type="text" id="cl_attivita_nome" name="attivita_nome" class="form-control form-control-sm" value="<?php echo esc_attr( $c_attivita_nome ); ?>" placeholder="LIKE">
                            </div>
                            <div class="col-auto">
                                <label for="cl_stato" class="form-label small mb-0">Stato</label>
                                <select id="cl_stato" name="stato" class="form-select form-select-sm">
                                    <option value="">—</option>
                                    <option value="CHIUSO" <?php selected( $c_stato, 'CHIUSO' ); ?>>CHIUSO</option>
                                    <option value="APERTO" <?php selected( $c_stato, 'APERTO' ); ?>>APERTO</option>
                                </select>
                            </div>
                            <div class="col-auto">
                                <label for="cl_from_date" class="form-label small mb-0">Da (YYYY-MM-DD)</label>
                                <input type="date" id="cl_from_date" name="from_date" class="form-control form-control-sm" value="<?php echo esc_attr( $c_from_date ); ?>">
                            </div>
                            <div class="col-auto">
                                <label for="cl_to_date" class="form-label small mb-0">A (YYYY-MM-DD)</label>
                                <input type="date" id="cl_to_date" name="to_date" class="form-control form-control-sm" value="<?php echo esc_attr( $c_to_date ); ?>">
                            </div>
                            <div class="col-auto">
                                <label for="cl_corrispettivi_min" class="form-label small mb-0">Corrispettivi min</label>
                                <input type="number" step="any" id="cl_corrispettivi_min" name="corrispettivi_min" class="form-control form-control-sm" value="<?php echo esc_attr( $c_corrispettivi_min ); ?>" placeholder="Opz.">
                            </div>
                            <div class="col-auto">
                                <label for="cl_corrispettivi_max" class="form-label small mb-0">Corrispettivi max</label>
                                <input type="number" step="any" id="cl_corrispettivi_max" name="corrispettivi_max" class="form-control form-control-sm" value="<?php echo esc_attr( $c_corrispettivi_max ); ?>" placeholder="Opz.">
                            </div>
                            <div class="col-auto">
                                <label class="form-label small mb-0 d-block">Dettagli</label>
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" id="cl_include_iva" name="include_iva" value="1" class="form-check-input" <?php checked( $c_include_iva ); ?>>
                                    <label for="cl_include_iva" class="form-check-label small">IVA</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" id="cl_include_payments" name="include_payments" value="1" class="form-check-input" <?php checked( $c_include_payments ); ?>>
                                    <label for="cl_include_payments" class="form-check-label small">Pagamenti</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input type="checkbox" id="cl_include_cassa" name="include_cassa" value="1" class="form-check-input" <?php checked( $c_include_cassa ); ?>>
                                    <label for="cl_include_cassa" class="form-check-label small">Cassa</label>
                                </div>
                            </div>
                            <div class="col-auto">
                                <label for="cl_per_page" class="form-label small mb-0">Per pagina</label>
                                <select id="cl_per_page" name="per_page" class="form-select form-select-sm">
                                    <option value="20" <?php selected( $c_per_page, 20 ); ?>>20</option>
                                    <option value="50" <?php selected( $c_per_page, 50 ); ?>>50</option>
                                    <option value="100" <?php selected( $c_per_page, 100 ); ?>>100</option>
                                </select>
                            </div>
                            <div class="col-auto">
                                <label for="cl_order_by" class="form-label small mb-0">Ordina</label>
                                <select id="cl_order_by" name="order_by" class="form-select form-select-sm">
                                    <option value="">—</option>
                                    <option value="data_chiusura" <?php selected( $c_order_by, 'data_chiusura' ); ?>>Data chiusura</option>
                                    <option value="totale_corrispettivi" <?php selected( $c_order_by, 'totale_corrispettivi' ); ?>>Totale corrispettivi</option>
                                    <option value="numero_vendite_totali" <?php selected( $c_order_by, 'numero_vendite_totali' ); ?>>N. vendite</option>
                                </select>
                            </div>
                            <div class="col-auto">
                                <label for="cl_order_dir" class="form-label small mb-0">Direzione</label>
                                <select id="cl_order_dir" name="order_dir" class="form-select form-select-sm">
                                    <option value="desc" <?php selected( $c_order_dir, 'desc' ); ?>>Desc</option>
                                    <option value="asc" <?php selected( $c_order_dir, 'asc' ); ?>>Asc</option>
                                </select>
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="bottoncino-verde" title="Applica filtri"><i class="ph ph-check"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <?php
                    if ( $closures_error ) {
                        echo '<div class="alert alert-danger" role="alert">' . esc_html( $closures_error ) . '</div>';
                    } elseif ( $closures_result !== null ) {
                        if ( $closure_single ) {
                            // Dettaglio singola chiusura (GET /api/v1/closures/:id)
                            $row = is_array( $closures_result ) ? $closures_result : array();
                            $back_url = add_query_arg( 'view', 'closures', get_permalink() );
                            echo '<p class="mb-3"><a href="' . esc_url( $back_url ) . '" class="btn btn-outline-secondary btn-sm">← Torna all\'elenco chiusure</a></p>';
                            echo '<div class="table-responsive"><table class="table table-bordered table-sm font-14 mb-4"><tbody>';
                            $main_keys = array( 'id', 'numeroInternoChiusura', 'stato', 'dataChiusura', 'dataAperturaTimestamp', 'dataChiusuraTimestamp', 'totaleCorrispettivi', 'totaleFatture', 'numeroVenditeTotali', 'numeroVenditeScontrinate', 'numeroVenditeFatturate' );
                            foreach ( $main_keys as $k ) {
                                if ( ! isset( $row[ $k ] ) ) {
                                    continue;
                                }
                                $val = $row[ $k ];
                                if ( is_array( $val ) || is_object( $val ) ) {
                                    $val = wp_json_encode( $val );
                                }
                                echo '<tr><td class="text-nowrap bg-light">' . esc_html( $k ) . '</td><td>' . esc_html( (string) $val ) . '</td></tr>';
                            }
                            if ( ! empty( $row['attivita'] ) ) {
                                $a = $row['attivita'];
                                $a_label = is_array( $a ) && isset( $a['nominativo'] ) ? $a['nominativo'] : wp_json_encode( $a );
                                echo '<tr><td class="text-nowrap bg-light">attivita</td><td>' . esc_html( (string) $a_label ) . '</td></tr>';
                            }
                            if ( ! empty( $row['ragioneSociale'] ) ) {
                                $rs = $row['ragioneSociale'];
                                $rs_label = is_array( $rs ) && isset( $rs['azienda'] ) ? $rs['azienda'] . ( isset( $rs['partitaIva'] ) ? ' (P.IVA ' . $rs['partitaIva'] . ')' : '' ) : wp_json_encode( $rs );
                                echo '<tr><td class="text-nowrap bg-light">ragioneSociale</td><td>' . esc_html( (string) $rs_label ) . '</td></tr>';
                            }
                            echo '</tbody></table></div>';
                            if ( ! empty( $row['iva'] ) && is_array( $row['iva'] ) ) {
                                echo '<h6 class="mt-3 mb-2">IVA</h6>';
                                echo '<div class="table-responsive"><table class="table table-bordered table-sm font-14"><thead><tr><th>Etichetta</th><th>Corrispettivi</th><th>Fatture</th></tr></thead><tbody>';
                                foreach ( $row['iva'] as $iva_row ) {
                                    echo '<tr><td>' . esc_html( isset( $iva_row['etichetta'] ) ? (string) $iva_row['etichetta'] : '' ) . '</td><td>' . esc_html( isset( $iva_row['corrispettivi'] ) ? (string) $iva_row['corrispettivi'] : '' ) . '</td><td>' . esc_html( isset( $iva_row['fatture'] ) ? (string) $iva_row['fatture'] : '' ) . '</td></tr>';
                                }
                                echo '</tbody></table></div>';
                            }
                            if ( ! empty( $row['pagamenti'] ) && is_array( $row['pagamenti'] ) ) {
                                echo '<h6 class="mt-3 mb-2">Pagamenti</h6>';
                                echo '<div class="table-responsive"><table class="table table-bordered table-sm font-14"><tbody>';
                                foreach ( $row['pagamenti'] as $pk => $pv ) {
                                    echo '<tr><td class="text-nowrap bg-light">' . esc_html( (string) $pk ) . '</td><td>' . esc_html( (string) $pv ) . '</td></tr>';
                                }
                                echo '</tbody></table></div>';
                            }
                            if ( ! empty( $row['cassa'] ) && is_array( $row['cassa'] ) ) {
                                echo '<h6 class="mt-3 mb-2">Cassa</h6>';
                                echo '<div class="table-responsive"><table class="table table-bordered table-sm font-14"><tbody>';
                                foreach ( $row['cassa'] as $ck => $cv ) {
                                    echo '<tr><td class="text-nowrap bg-light">' . esc_html( (string) $ck ) . '</td><td>' . esc_html( (string) $cv ) . '</td></tr>';
                                }
                                echo '</tbody></table></div>';
                            }
                        } else {
                            if ( is_array( $closures_summary ) && ! empty( $closures_summary ) ) {
                                echo '<div class="alert alert-light border mb-3"><strong>Riepilogo:</strong> ';
                                $parts = array();
                                if ( isset( $closures_summary['totaleCorrispettivi'] ) ) {
                                    $parts[] = 'Totale corrispettivi: ' . esc_html( (string) $closures_summary['totaleCorrispettivi'] );
                                }
                                if ( isset( $closures_summary['totaleChiusure'] ) ) {
                                    $parts[] = 'Chiusure: ' . (int) $closures_summary['totaleChiusure'];
                                }
                                if ( isset( $closures_summary['totaleVendite'] ) ) {
                                    $parts[] = 'Vendite: ' . (int) $closures_summary['totaleVendite'];
                                }
                                echo implode( ' — ', $parts );
                                echo '</div>';
                            }
                            if ( is_array( $closures_meta ) && ! empty( $closures_meta ) ) {
                                echo '<p class="mb-2"><strong>Pagina</strong> ' . (int) ( isset( $closures_meta['page'] ) ? $closures_meta['page'] : 1 ) . ' di ' . (int) ( isset( $closures_meta['totalPages'] ) ? $closures_meta['totalPages'] : 1 ) . ' (totale ' . (int) ( isset( $closures_meta['total'] ) ? $closures_meta['total'] : 0 ) . ' chiusure).</p>';
                            }
                            $list = is_array( $closures_result ) ? $closures_result : array();
                            if ( count( $list ) > 0 ) {
                                echo '<div class="table-responsive"><table class="table table-striped table-bordered font-14"><thead><tr>';
                                echo '<th scope="col">id</th><th scope="col">N. interno</th><th scope="col">Stato</th><th scope="col">Data chiusura</th><th scope="col">Tot. corrispettivi</th><th scope="col">Tot. fatture</th><th scope="col">N. vendite</th><th scope="col">Scontrini</th><th scope="col">Fatture</th><th scope="col">Attività</th>';
                                echo '</tr></thead><tbody>';
                                foreach ( $list as $list_row ) {
                                    $attivita = isset( $list_row['attivita'] ) && is_array( $list_row['attivita'] ) && isset( $list_row['attivita']['nominativo'] ) ? $list_row['attivita']['nominativo'] : ( isset( $list_row['attivita'] ) ? wp_json_encode( $list_row['attivita'] ) : '' );
                                    $detail_link = isset( $list_row['id'] ) ? add_query_arg( array( 'view' => 'closures', 'id' => (int) $list_row['id'] ), get_permalink() ) : '';
                                    echo '<tr>';
                                    echo '<td>' . ( $detail_link ? '<a href="' . esc_url( $detail_link ) . '">' . esc_html( (string) $list_row['id'] ) . '</a>' : '' ) . '</td>';
                                    echo '<td>' . esc_html( isset( $list_row['numeroInternoChiusura'] ) ? (string) $list_row['numeroInternoChiusura'] : '' ) . '</td>';
                                    echo '<td>' . esc_html( isset( $list_row['stato'] ) ? (string) $list_row['stato'] : '' ) . '</td>';
                                    echo '<td>' . esc_html( isset( $list_row['dataChiusura'] ) ? (string) $list_row['dataChiusura'] : '' ) . '</td>';
                                    echo '<td>' . esc_html( isset( $list_row['totaleCorrispettivi'] ) ? (string) $list_row['totaleCorrispettivi'] : '' ) . '</td>';
                                    echo '<td>' . esc_html( isset( $list_row['totaleFatture'] ) ? (string) $list_row['totaleFatture'] : '' ) . '</td>';
                                    echo '<td>' . esc_html( isset( $list_row['numeroVenditeTotali'] ) ? (string) $list_row['numeroVenditeTotali'] : '' ) . '</td>';
                                    echo '<td>' . esc_html( isset( $list_row['numeroVenditeScontrinate'] ) ? (string) $list_row['numeroVenditeScontrinate'] : '' ) . '</td>';
                                    echo '<td>' . esc_html( isset( $list_row['numeroVenditeFatturate'] ) ? (string) $list_row['numeroVenditeFatturate'] : '' ) . '</td>';
                                    echo '<td>' . esc_html( (string) $attivita ) . '</td>';
                                    echo '</tr>';
                                }
                                echo '</tbody></table></div>';
                                if ( is_array( $closures_meta ) && isset( $closures_meta['totalPages'] ) && (int) $closures_meta['totalPages'] > 1 ) {
                                    $base_link = add_query_arg( 'view', 'closures', get_permalink() );
                                    $current_page = (int) ( isset( $closures_meta['page'] ) ? $closures_meta['page'] : 1 );
                                    $total_pages = (int) $closures_meta['totalPages'];
                                    $closure_get = $_GET;
                                    unset( $closure_get['view'] );
                                    echo '<nav class="mt-2"><ul class="pagination pagination-sm">';
                                    for ( $p = 1; $p <= $total_pages; $p++ ) {
                                        $closure_get['page'] = $p;
                                        $link = add_query_arg( $closure_get, $base_link );
                                        echo '<li class="page-item' . ( $p === $current_page ? ' active' : '' ) . '"><a class="page-link" href="' . esc_url( $link ) . '">' . (int) $p . '</a></li>';
                                    }
                                    echo '</ul></nav>';
                                }
                            } else {
                                echo '<p class="text-muted">Nessuna chiusura trovata per i filtri impostati.</p>';
                            }
                        }
                    } else {
                        echo '<p class="text-muted">Usa i filtri sopra e clicca "Applica filtri" per caricare le chiusure fiscali giornaliere.</p>';
                    }
                    ?>
                </div>
            </div>
            <?php
        } else {
            // --- Vendite: lista GET /api/v1/sales/full oppure dettaglio GET /api/v1/sales/:id/full ---
            $api_base_url = 'http://85.94.215.97/api/v1/sales';
            $api_result   = null;
            $api_error    = null;
            $sale_single  = false;

            $param_id              = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
            $param_from            = isset( $_GET['from'] ) ? sanitize_text_field( $_GET['from'] ) : '';
            $param_to              = isset( $_GET['to'] ) ? sanitize_text_field( $_GET['to'] ) : '';
            $param_organization_id = isset( $_GET['organization_id'] ) ? absint( $_GET['organization_id'] ) : 0;

            if ( $param_id > 0 ) {
                $api_url    = $api_base_url . '/' . $param_id . '/full';
                $sale_single = true;
            } else {
                $query_args = array();
                if ( $param_from !== '' && $param_to !== '' ) {
                    $query_args['from'] = $param_from;
                    $query_args['to']   = $param_to;
                }
                if ( $param_organization_id > 0 ) {
                    $query_args['organization_id'] = $param_organization_id;
                }
                $api_url = add_query_arg( $query_args, $api_base_url . '/full' );
            }

            $oauth_token = vendite_negozi_get_oauth_token();
            $api_headers = array( 'Accept' => 'application/json' );
            if ( $oauth_token ) {
                $api_headers['Authorization'] = 'Bearer ' . $oauth_token;
            }

            $response = wp_remote_get( $api_url, array(
                'timeout'   => 30,
                'sslverify' => false,
                'headers'   => $api_headers,
            ) );

            if ( is_wp_error( $response ) ) {
                $api_error = 'Errore di connessione: ' . $response->get_error_message();
            } elseif ( wp_remote_retrieve_response_code( $response ) !== 200 ) {
                $api_error = 'Errore API: risposta ' . wp_remote_retrieve_response_code( $response );
                $body = wp_remote_retrieve_body( $response );
                if ( $body ) {
                    $api_error .= ' – ' . esc_html( wp_trim_words( $body, 15 ) );
                }
            } else {
                $body = wp_remote_retrieve_body( $response );
                $decoded = json_decode( $body, true );
                if ( json_last_error() !== JSON_ERROR_NONE ) {
                    $api_error = 'Risposta non valida (JSON non decodificabile).';
                } elseif ( empty( $decoded['success'] ) || $decoded['success'] !== true ) {
                    $api_error = isset( $decoded['message'] ) ? $decoded['message'] : 'Risposta API non di successo.';
                } else {
                    $api_result = isset( $decoded['data'] ) ? $decoded['data'] : null;
                    $api_count  = isset( $decoded['count'] ) ? $decoded['count'] : null;
                }
            }
            ?>
            <div class="row mb-4">
                <div class="col-12 mt-4">
                    <form method="get" action="<?php echo esc_url( get_permalink() ); ?>" class="border rounded p-3 bg-light">
                        <div class="row g-2 align-items-end flex-wrap">
                            <div class="col-auto">
                                <label for="vendite_id" class="form-label small mb-0">ID vendita</label>
                                <input type="number" id="vendite_id" name="id" class="form-control form-control-sm" value="<?php echo $param_id ? esc_attr( $param_id ) : ''; ?>" placeholder="Es. 123" min="1">
                            </div>
                            <div class="col-auto">
                                <label for="vendite_from" class="form-label small mb-0">Da (YYYY-MM-DD)</label>
                                <input type="date" id="vendite_from" name="from" class="form-control form-control-sm" value="<?php echo esc_attr( $param_from ); ?>">
                            </div>
                            <div class="col-auto">
                                <label for="vendite_to" class="form-label small mb-0">A (YYYY-MM-DD)</label>
                                <input type="date" id="vendite_to" name="to" class="form-control form-control-sm" value="<?php echo esc_attr( $param_to ); ?>">
                            </div>
                            <div class="col-auto">
                                <label for="vendite_org" class="form-label small mb-0">ID organizzazione</label>
                                <input type="number" id="vendite_org" name="organization_id" class="form-control form-control-sm" value="<?php echo $param_organization_id ? esc_attr( $param_organization_id ) : ''; ?>" placeholder="Opzionale" min="0">
                            </div>
                            <div class="col-auto">
                                <button type="submit" class="bottoncino-verde" title="Applica filtri"><i class="ph ph-check"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <?php
            $synced_sales_data = get_option( 'vendite_negozi_synced_data', array() );
            if ( ! empty( $synced_sales_data ) && is_array( $synced_sales_data ) ) {
                $synced_count = count( $synced_sales_data );
                $first_sale  = reset( $synced_sales_data );
                $synced_cols = is_array( $first_sale ) ? array_keys( $first_sale ) : array();
                echo '<div class="row mb-4"><div class="col-12">';
                echo '<h6 class="mb-2"><strong>Vendite sincronizzate</strong> (' . (int) $synced_count . ')</h6>';
                echo '<div class="table-responsive"><table class="table table-striped table-bordered font-14"><thead><tr>';
                foreach ( $synced_cols as $col ) {
                    echo '<th scope="col">' . esc_html( (string) $col ) . '</th>';
                }
                echo '</tr></thead><tbody>';
                foreach ( $synced_sales_data as $srow ) {
                    $detail_link = isset( $srow['id'] ) ? add_query_arg( 'id', (int) $srow['id'], get_permalink() ) : '';
                    echo '<tr>';
                    foreach ( $synced_cols as $col ) {
                        $cell = isset( $srow[ $col ] ) ? $srow[ $col ] : '';
                        if ( $col === 'id' && $detail_link ) {
                            echo '<td><a href="' . esc_url( $detail_link ) . '">' . esc_html( (string) $cell ) . '</a></td>';
                        } else {
                            if ( is_array( $cell ) || is_object( $cell ) ) {
                                $cell = wp_json_encode( $cell );
                            }
                            echo '<td>' . esc_html( (string) $cell ) . '</td>';
                        }
                    }
                    echo '</tr>';
                }
                echo '</tbody></table></div></div></div>';
            }
            ?>
            <div class="row">
                <div class="col-12">
                    <?php
                    if ( $api_error ) {
                        echo '<div class="alert alert-danger" role="alert">' . esc_html( $api_error ) . '</div>';
                    } elseif ( $api_result !== null ) {
                        if ( $sale_single ) {
                            // Dettaglio vendita completa (GET /api/v1/sales/:id/full)
                            $row = is_array( $api_result ) ? $api_result : array();
                            $back_url = get_permalink();
                            echo '<p class="mb-3"><a href="' . esc_url( $back_url ) . '" class="btn btn-outline-secondary btn-sm">← Torna all\'elenco vendite</a></p>';
                            echo '<div class="table-responsive"><table class="table table-bordered table-sm font-14 mb-4"><tbody>';
                            $main_keys = array( 'id', 'stato', 'dataVendita', 'totale' );
                            foreach ( $main_keys as $k ) {
                                if ( ! isset( $row[ $k ] ) ) {
                                    continue;
                                }
                                $val = $row[ $k ];
                                if ( is_array( $val ) || is_object( $val ) ) {
                                    $val = wp_json_encode( $val );
                                }
                                echo '<tr><td class="text-nowrap bg-light">' . esc_html( $k ) . '</td><td>' . esc_html( (string) $val ) . '</td></tr>';
                            }
                            if ( ! empty( $row['organizzazione'] ) ) {
                                $o = $row['organizzazione'];
                                $o_label = is_array( $o ) ? ( isset( $o['id'] ) ? 'id ' . $o['id'] : wp_json_encode( $o ) ) : (string) $o;
                                echo '<tr><td class="text-nowrap bg-light">organizzazione</td><td>' . esc_html( (string) $o_label ) . '</td></tr>';
                            }
                            if ( ! empty( $row['ragioneSociale'] ) ) {
                                $rs = $row['ragioneSociale'];
                                $rs_label = is_array( $rs ) && isset( $rs['azienda'] ) ? $rs['azienda'] . ( isset( $rs['partitaIva'] ) ? ' (P.IVA ' . $rs['partitaIva'] . ')' : '' ) : wp_json_encode( $rs );
                                echo '<tr><td class="text-nowrap bg-light">ragioneSociale</td><td>' . esc_html( (string) $rs_label ) . '</td></tr>';
                            }
                            if ( ! empty( $row['cliente'] ) ) {
                                $c = $row['cliente'];
                                $c_label = is_array( $c ) && isset( $c['nominativo'] ) ? $c['nominativo'] : wp_json_encode( $c );
                                echo '<tr><td class="text-nowrap bg-light">cliente</td><td>' . esc_html( (string) $c_label ) . '</td></tr>';
                            }
                            if ( ! empty( $row['addetto'] ) ) {
                                $add = $row['addetto'];
                                $add_label = is_array( $add ) && isset( $add['nominativo'] ) ? $add['nominativo'] : wp_json_encode( $add );
                                echo '<tr><td class="text-nowrap bg-light">addetto</td><td>' . esc_html( (string) $add_label ) . '</td></tr>';
                            }
                            echo '</tbody></table></div>';
                            if ( ! empty( $row['addetto']['attivita'] ) && is_array( $row['addetto']['attivita'] ) ) {
                                echo '<h6 class="mt-3 mb-2">Attività addetto</h6>';
                                echo '<div class="table-responsive"><table class="table table-bordered table-sm font-14"><thead><tr><th>Nominativo</th><th>Indirizzo</th><th>Città</th><th>Provincia</th></tr></thead><tbody>';
                                foreach ( $row['addetto']['attivita'] as $att ) {
                                    echo '<tr><td>' . esc_html( isset( $att['nominativo'] ) ? (string) $att['nominativo'] : '' ) . '</td><td>' . esc_html( isset( $att['indirizzo'] ) ? (string) $att['indirizzo'] : '' ) . '</td><td>' . esc_html( isset( $att['citta'] ) ? (string) $att['citta'] : '' ) . '</td><td>' . esc_html( isset( $att['provincia'] ) ? (string) $att['provincia'] : '' ) . '</td></tr>';
                                }
                                echo '</tbody></table></div>';
                            }
                            if ( ! empty( $row['pagamento'] ) && is_array( $row['pagamento'] ) ) {
                                echo '<h6 class="mt-3 mb-2">Pagamento</h6>';
                                echo '<div class="table-responsive"><table class="table table-bordered table-sm font-14"><tbody>';
                                foreach ( $row['pagamento'] as $pk => $pv ) {
                                    echo '<tr><td class="text-nowrap bg-light">' . esc_html( (string) $pk ) . '</td><td>' . esc_html( (string) $pv ) . '</td></tr>';
                                }
                                echo '</tbody></table></div>';
                            }
                            if ( ! empty( $row['articoli'] ) && is_array( $row['articoli'] ) ) {
                                echo '<h6 class="mt-3 mb-2">Articoli</h6>';
                                echo '<div class="table-responsive"><table class="table table-bordered table-sm font-14"><thead><tr><th>Descrizione</th><th>Marca</th><th>Categoria</th><th>Tipologia</th><th>Prezzo</th><th>Dettaglio / Q&amp;A</th></tr></thead><tbody>';
                                foreach ( $row['articoli'] as $art ) {
                                    $cat = isset( $art['categoria'] ) && is_array( $art['categoria'] ) && isset( $art['categoria']['nome'] ) ? $art['categoria']['nome'] : '';
                                    $tip = isset( $art['tipologia'] ) && is_array( $art['tipologia'] ) && isset( $art['tipologia']['nome'] ) ? $art['tipologia']['nome'] : '';
                                    $prezzo = '';
                                    $dettaglio_qa = '';
                                    if ( ! empty( $art['dettaglio'] ) && is_array( $art['dettaglio'] ) ) {
                                        if ( isset( $art['dettaglio']['prezzo'] ) ) {
                                            $prezzo = (string) $art['dettaglio']['prezzo'];
                                        }
                                        if ( ! empty( $art['dettaglio']['domandeRisposte'] ) && is_array( $art['dettaglio']['domandeRisposte'] ) ) {
                                            $qa_parts = array();
                                            foreach ( $art['dettaglio']['domandeRisposte'] as $qa ) {
                                                $qa_parts[] = ( isset( $qa['domandaTesto'] ) ? $qa['domandaTesto'] : '' ) . ': ' . ( isset( $qa['risposta'] ) ? $qa['risposta'] : '' );
                                            }
                                            $dettaglio_qa = implode( ' | ', $qa_parts );
                                        }
                                    }
                                    echo '<tr><td>' . esc_html( isset( $art['descrizione'] ) ? (string) $art['descrizione'] : '' ) . '</td><td>' . esc_html( isset( $art['marca'] ) ? (string) $art['marca'] : '' ) . '</td><td>' . esc_html( (string) $cat ) . '</td><td>' . esc_html( (string) $tip ) . '</td><td>' . esc_html( (string) $prezzo ) . '</td><td>' . esc_html( (string) $dettaglio_qa ) . '</td></tr>';
                                }
                                echo '</tbody></table></div>';
                            }
                        } else {
                            if ( isset( $api_count ) && $api_count !== null ) {
                                echo '<p class="mb-3"><strong>Risultati:</strong> ' . (int) $api_count . ' vendite.</p>';
                            }
                            $sales = is_array( $api_result ) ? $api_result : array();
                            $is_list = isset( $sales[0] );
                            if ( $is_list && count( $sales ) > 0 ) {
                                $first = reset( $sales );
                                $cols = is_array( $first ) ? array_keys( $first ) : array();
                                echo '<div class="table-responsive"><table class="table table-striped table-bordered font-14"><thead><tr>';
                                foreach ( $cols as $col ) {
                                    echo '<th scope="col">' . esc_html( $col ) . '</th>';
                                }
                                echo '</tr></thead><tbody>';
                                foreach ( $sales as $srow ) {
                                    $detail_link = isset( $srow['id'] ) ? add_query_arg( 'id', (int) $srow['id'], get_permalink() ) : '';
                                    echo '<tr>';
                                    foreach ( $cols as $col ) {
                                        $cell = isset( $srow[ $col ] ) ? $srow[ $col ] : '';
                                        if ( $col === 'id' && $detail_link ) {
                                            echo '<td><a href="' . esc_url( $detail_link ) . '">' . esc_html( (string) $cell ) . '</a></td>';
                                        } else {
                                            if ( is_array( $cell ) || is_object( $cell ) ) {
                                                $cell = wp_json_encode( $cell );
                                            }
                                            echo '<td>' . esc_html( (string) $cell ) . '</td>';
                                        }
                                    }
                                    echo '</tr>';
                                }
                                echo '</tbody></table></div>';
                            } else {
                                echo '<p class="text-muted">Nessuna vendita trovata per i filtri impostati.</p>';
                            }
                        }
                    } else {
                        echo '<p class="text-muted">Imposta almeno "ID vendita" oppure "Da" e "A" (date) e clicca Applica filtri per caricare i dati.</p>';
                    }
                    ?>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</div>

<?php
} else {
    get_template_part( 'pagina-riservata' );
}
?>

<?php get_footer( 'vuoto' ); ?>
