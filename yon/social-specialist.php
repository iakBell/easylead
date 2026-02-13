<?php
/* Template name: Social Specialist */
?>
<?php
// --- Invia record via email: POST sulla stessa pagina, risposta JSON (evita admin-ajax.php e redirect) ---
if ( isset( $_POST['invia_record'] ) && isset( $_POST['invia_record_nonce'] ) && is_user_logged_in() && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['invia_record_nonce'] ) ), 'soc_spec_invia_record' ) ) {
    header( 'Content-Type: application/json; charset=utf-8' );
    $email_raw = isset( $_POST['email'] ) ? wp_unslash( $_POST['email'] ) : '';
    $email_list = array_filter( array_map( 'trim', explode( ',', (string) $email_raw ) ) );
    $email_list = array_filter( array_map( 'sanitize_email', $email_list ) );
    $email_list = array_filter( $email_list, 'is_email' );
    if ( empty( $email_list ) ) {
        wp_send_json_error( array( 'message' => 'Nessun indirizzo email valido. Inserisci uno o più indirizzi separati da virgola.' ) );
    }
    $body_raw = isset( $_POST['body'] ) ? wp_unslash( $_POST['body'] ) : '';
    $body = is_string( $body_raw ) ? wp_kses_post( $body_raw ) : '';
    if ( $body === '' ) {
        wp_send_json_error( array( 'message' => 'Nessun contenuto da inviare (nessuna riga visibile?).' ) );
    }
    $subject = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : 'Record Social Specialist';
    if ( $subject === '' ) {
        $subject = 'Record Social Specialist';
    }
    $html = '<!DOCTYPE html><html><head><meta charset="utf-8"></head><body>';
    $html .= '<p>In allegato i record Social Specialist richiesti.</p>';
    $html .= $body;
    $html .= '</body></html>';
    try {
        if ( ! class_exists( 'NotificationCenter' ) ) {
            require_once get_template_directory() . '/includes/NotificationCenter.php';
        }
        $notification = new NotificationCenter();
        $result = $notification->send( array(
            'to'      => array_values( $email_list ),
            'subject' => $subject,
            'body'    => $html,
        ) );
        if ( ! empty( $result['success'] ) ) {
            wp_send_json_success( array( 'message' => 'Email inviata con successo.' ) );
        }
        $err_msg = isset( $result['message'] ) ? $result['message'] : 'Errore nell\'invio dell\'email.';
        $err_data = array( 'message' => $err_msg );
        if ( ! empty( $result['error_info'] ) ) {
            $err_data['error_info'] = $result['error_info'];
        }
        wp_send_json_error( $err_data );
    } catch ( Exception $e ) {
        wp_send_json_error( array(
            'message'    => 'Errore durante l\'invio.',
            'error_info' => $e->getMessage(),
        ) );
    }
}

// --- Rimuovi Social Specialist: imposta a draft i post selezionati (nessuna cancellazione fisica) ---
if ( isset( $_POST['rimuovi_social_specialist'] ) && isset( $_POST['rimuovi_social_specialist_nonce'] ) && is_user_logged_in() && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rimuovi_social_specialist_nonce'] ) ), 'soc_spec_rimuovi' ) ) {
    header( 'Content-Type: application/json; charset=utf-8' );
    $ruoli_ok = array( 'administrator', 'amministrazione', 'analyst', 'subanalyst' );
    $user = wp_get_current_user();
    $ruolo = isset( $user->roles[0] ) ? $user->roles[0] : '';
    if ( ! in_array( $ruolo, $ruoli_ok, true ) ) {
        wp_send_json_error( array( 'message' => 'Non hai i permessi per questa azione.' ) );
    }
    $ids_raw = isset( $_POST['ids'] ) && is_array( $_POST['ids'] ) ? $_POST['ids'] : ( isset( $_POST['ids'] ) ? array( $_POST['ids'] ) : array() );
    $ids = array_filter( array_map( 'absint', $ids_raw ) );
    if ( empty( $ids ) ) {
        wp_send_json_error( array( 'message' => 'Nessun Social Specialist selezionato.' ) );
    }
    $count = 0;
    foreach ( $ids as $post_id ) {
        if ( ! $post_id ) {
            continue;
        }
        $post = get_post( $post_id );
        if ( $post && $post->post_type === 'social-specialist' ) {
            wp_update_post( array( 'ID' => $post_id, 'post_status' => 'draft' ) );
            $count++;
        }
    }
    wp_send_json_success( array( 'message' => $count > 0 ? sprintf( '%d Social Specialist eliminati.', $count ) : 'Nessun social specialist aggiornato.' ) );
}
?>
<?php get_header(); ?>

<?php
if ( ! is_user_logged_in() ) {
    get_template_part( 'pagina-riservata' );
    get_footer( 'vuoto' );
    exit;
}

global $current_user;
$ruolo = isset( $current_user->roles[0] ) ? $current_user->roles[0] : '';

$ruoli_consentiti = array( 'administrator', 'amministrazione', 'analyst', 'subanalyst' );
if ( ! in_array( $ruolo, $ruoli_consentiti, true ) ) {
    ?>
<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Social Specialist!</strong></h1>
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

// URL della pagina Social Specialist (redirect e form devono puntare qui)
$social_specialist_page_url = home_url( '/social-specialist/' );
$ss_page = get_page_by_path( 'social-specialist' );
if ( $ss_page ) {
    $social_specialist_page_url = get_permalink( $ss_page );
}
// Email utenti con ruolo analyst o subanalyst (per prefill modale invio record)
$soc_spec_emails_analyst = '';
$soc_spec_users_roles = get_users( array( 'role__in' => array( 'analyst', 'subanalyst' ), 'fields' => array( 'user_email' ) ) );
if ( ! empty( $soc_spec_users_roles ) ) {
    $soc_spec_emails_analyst = implode( ', ', array_filter( array_map( function( $u ) {
        $email = isset( $u->user_email ) ? trim( $u->user_email ) : '';
        return is_email( $email ) ? $email : '';
    }, $soc_spec_users_roles ) ) );
}
/** Punteggi configurabili: 6 valori per video istituzionali (0-5) e 6 per video creativi. Default: ist [0,0,0,20,40,40], cre [0,0,0,10,20,20]. */
function soc_spec_get_punteggi_ist() {
    $val = get_option( 'soc_spec_punteggi_ist', array() );
    if ( ! is_array( $val ) ) {
        return array( 0, 0, 0, 20, 40, 40 );
    }
    $val = array_map( 'absint', array_values( $val ) );
    if ( count( $val ) === 5 ) {
        $val[] = isset( $val[4] ) ? $val[4] : 40;
    }
    if ( count( $val ) !== 6 ) {
        return array( 0, 0, 0, 20, 40, 40 );
    }
    return $val;
}

function soc_spec_get_punteggi_cre() {
    $val = get_option( 'soc_spec_punteggi_cre', array() );
    if ( ! is_array( $val ) ) {
        return array( 0, 0, 0, 10, 20, 20 );
    }
    $val = array_map( 'absint', array_values( $val ) );
    if ( count( $val ) === 5 ) {
        $val[] = isset( $val[4] ) ? $val[4] : 20;
    }
    if ( count( $val ) !== 6 ) {
        return array( 0, 0, 0, 10, 20, 20 );
    }
    return $val;
}

// --- Setting punteggi (modale): salva i 10 valori (5 ist, 5 cre) ---
if ( isset( $_POST['setting_punteggi_social_specialist'] ) && isset( $_POST['setting_punteggi_nonce'] ) && wp_verify_nonce( $_POST['setting_punteggi_nonce'], 'setting_punteggi_social_specialist' ) ) {
    $ist = array();
    $cre = array();
    for ( $i = 0; $i < 6; $i++ ) {
        $ist[ $i ] = isset( $_POST[ 'setting_punteggi_ist_' . $i ] ) ? max( 0, (int) $_POST[ 'setting_punteggi_ist_' . $i ] ) : 0;
        $cre[ $i ] = isset( $_POST[ 'setting_punteggi_cre_' . $i ] ) ? max( 0, (int) $_POST[ 'setting_punteggi_cre_' . $i ] ) : 0;
    }
    update_option( 'soc_spec_punteggi_ist', $ist );
    update_option( 'soc_spec_punteggi_cre', $cre );
    wp_safe_redirect( add_query_arg( 'setting_punteggi_ok', '1', $social_specialist_page_url ) );
    exit;
}

// --- Crea nuovo Social Specialist da modale (POST) ---
if ( isset( $_POST['nuovo_social_specialist'] ) && isset( $_POST['nuovo_social_specialist_nonce'] ) && wp_verify_nonce( $_POST['nuovo_social_specialist_nonce'], 'nuovo_social_specialist' ) ) {
    $risorsa_id = isset( $_POST['soc_spec_risorsa_id'] ) ? absint( $_POST['soc_spec_risorsa_id'] ) : 0;
    if ( $risorsa_id > 0 ) {
        $risorsa_post = get_post( $risorsa_id );
        if ( $risorsa_post && $risorsa_post->post_type === 'risorse' ) {
            $nome    = get_post_meta( $risorsa_id, 'risorsaNome', true );
            $cognome = get_post_meta( $risorsa_id, 'risorsaCognome', true );
            $titolo  = trim( (string) $nome . ' ' . (string) $cognome );
            if ( $titolo === '' ) {
                $titolo = 'Risorsa #' . $risorsa_id;
            }
            $new_post = array(
                'post_type'   => 'social-specialist',
                'post_title'  => $titolo,
                'post_status' => 'publish',
                'post_author' => get_current_user_id(),
            );
            $post_id = wp_insert_post( $new_post );
            if ( $post_id && ! is_wp_error( $post_id ) ) {
                update_post_meta( $post_id, 'socSpecIdRisorsa', (string) $risorsa_id );
                // socSpecBrand = nome dell'emittente il cui id è l'ultimo item in risorsaElencoRagSoc della risorsa collegata
                $risorsa_elenco_rag_soc = get_post_meta( $risorsa_id, 'risorsaElencoRagSoc', true );
                $rag_soc_arr = array_filter( array_map( 'trim', explode( ',', (string) $risorsa_elenco_rag_soc ) ) );
                if ( ! empty( $rag_soc_arr ) ) {
                    $ultimo_emittente_id = (int) end( $rag_soc_arr );
                    if ( $ultimo_emittente_id > 0 ) {
                        $emittente_post = get_post( $ultimo_emittente_id );
                        if ( $emittente_post && $emittente_post->post_type === 'emittenti' ) {
                            update_post_meta( $post_id, 'socSpecBrand', $emittente_post->post_title );
                        }
                    }
                }
            }
        }
    }
    wp_safe_redirect( $social_specialist_page_url );
    exit;
}

// --- Modifica record (modale): aggiorna valori all'indice del mese/anno ---
if ( isset( $_POST['modifica_record_social_specialist'] ) && isset( $_POST['modifica_record_nonce'] ) && wp_verify_nonce( $_POST['modifica_record_nonce'], 'modifica_record_social_specialist' ) ) {
    $post_id   = isset( $_POST['modifica_record_post_id'] ) ? absint( $_POST['modifica_record_post_id'] ) : 0;
    $mese_anno = isset( $_POST['modifica_record_mese_anno'] ) ? preg_replace( '/[^0-9]/', '', (string) $_POST['modifica_record_mese_anno'] ) : '';
    if ( $post_id > 0 && strlen( $mese_anno ) === 6 ) {
        $post = get_post( $post_id );
        if ( $post && $post->post_type === 'social-specialist' ) {
            $mesi_arr = soc_spec_parse_csv( get_post_meta( $post_id, 'socSpecMeseAnno', true ) );
            $idx = array_search( $mese_anno, $mesi_arr, true );
            if ( $idx !== false ) {
                $num_ist   = isset( $_POST['modifica_num_ist'] ) ? min( 5, max( 0, (int) $_POST['modifica_num_ist'] ) ) : 0;
                $num_cre   = isset( $_POST['modifica_num_cre'] ) ? min( 5, max( 0, (int) $_POST['modifica_num_cre'] ) ) : 0;
                $punteggio = soc_spec_calcola_punteggio( $num_ist, $num_cre );
                $like      = isset( $_POST['modifica_like'] ) ? absint( $_POST['modifica_like'] ) : 0;
                $commenti  = isset( $_POST['modifica_commenti'] ) ? absint( $_POST['modifica_commenti'] ) : 0;
                $view      = isset( $_POST['modifica_view'] ) ? absint( $_POST['modifica_view'] ) : 0;

                $meta_keys = array( 'socSpecVideoIst', 'socSpecVideoCre', 'socSpecLike', 'socSpecCommenti', 'socSpecView', 'socSpecRisultati' );
                $new_vals  = array( (string) $num_ist, (string) $num_cre, (string) $like, (string) $commenti, (string) $view, (string) $punteggio );
                foreach ( $meta_keys as $k => $meta_key ) {
                    $cur  = get_post_meta( $post_id, $meta_key, true );
                    $arr  = soc_spec_parse_csv( $cur );
                    if ( isset( $arr[ $idx ] ) ) {
                        $arr[ $idx ] = $new_vals[ $k ];
                        update_post_meta( $post_id, $meta_key, implode( ',', $arr ) );
                    }
                }
                wp_safe_redirect( add_query_arg( 'modifica_record_ok', '1', $social_specialist_page_url ) );
                exit;
            }
        }
    }
    wp_safe_redirect( $social_specialist_page_url );
    exit;
}

// --- Elimina record (modale): rimuove tutti i valori all'indice del mese/anno ---
if ( isset( $_POST['elimina_record_social_specialist'] ) && isset( $_POST['elimina_record_nonce'] ) && wp_verify_nonce( $_POST['elimina_record_nonce'], 'elimina_record_social_specialist' ) ) {
    $post_id   = isset( $_POST['elimina_record_post_id'] ) ? absint( $_POST['elimina_record_post_id'] ) : 0;
    $mese_anno = isset( $_POST['elimina_record_mese_anno'] ) ? preg_replace( '/[^0-9]/', '', (string) $_POST['elimina_record_mese_anno'] ) : '';
    if ( $post_id > 0 && strlen( $mese_anno ) === 6 ) {
        $post = get_post( $post_id );
        if ( $post && $post->post_type === 'social-specialist' ) {
            $mesi_arr = soc_spec_parse_csv( get_post_meta( $post_id, 'socSpecMeseAnno', true ) );
            $idx = array_search( $mese_anno, $mesi_arr, true );
            if ( $idx !== false ) {
                $meta_keys = array( 'socSpecMeseAnno', 'socSpecVideoIst', 'socSpecVideoCre', 'socSpecLike', 'socSpecCommenti', 'socSpecView', 'socSpecRisultati' );
                foreach ( $meta_keys as $meta_key ) {
                    $cur = get_post_meta( $post_id, $meta_key, true );
                    $arr = soc_spec_parse_csv( $cur );
                    if ( isset( $arr[ $idx ] ) ) {
                        array_splice( $arr, $idx, 1 );
                        update_post_meta( $post_id, $meta_key, implode( ',', $arr ) );
                    }
                }
                wp_safe_redirect( add_query_arg( 'elimina_record_ok', '1', $social_specialist_page_url ) );
                exit;
            }
        }
    }
    wp_safe_redirect( $social_specialist_page_url );
    exit;
}

function soc_spec_ok_no( $val ) {
    return ( $val !== '' && $val !== null ) ? 'OK' : 'NO';
}

/**
 * Calcola il punteggio in Euro da numero di check video istituzionali e creativi.
 * Usa i punteggi configurabili (5 valori per ist, 5 per cre); indice min(num, 4) per 4+.
 *
 * @param int $num_ist Numero di video istituzionali selezionati (0-5).
 * @param int $num_cre Numero di video creativi selezionati (0-5).
 * @return int Punteggio in Euro.
 */
function soc_spec_calcola_punteggio( $num_ist, $num_cre ) {
    $punteggi_ist = soc_spec_get_punteggi_ist();
    $punteggi_cre = soc_spec_get_punteggi_cre();
    $num_ist = min( 5, max( 0, (int) $num_ist ) );
    $num_cre = min( 5, max( 0, (int) $num_cre ) );
    $idx_ist = min( $num_ist, 5 );
    $idx_cre = min( $num_cre, 5 );
    $punti_ist = isset( $punteggi_ist[ $idx_ist ] ) ? (int) $punteggi_ist[ $idx_ist ] : 0;
    $punti_cre = isset( $punteggi_cre[ $idx_cre ] ) ? (int) $punteggi_cre[ $idx_cre ] : 0;
    return (int) ( $punti_ist + $punti_cre );
}

// --- Nuovo record (modale): salva e calcola socSpecRisultati ---
if ( isset( $_POST['nuovo_record_social_specialist'] ) && isset( $_POST['nuovo_record_nonce'] ) && wp_verify_nonce( $_POST['nuovo_record_nonce'], 'nuovo_record_social_specialist' ) ) {
    $post_id = isset( $_POST['nuovo_record_soc_spec_id'] ) ? absint( $_POST['nuovo_record_soc_spec_id'] ) : 0;
    $mese_anno = isset( $_POST['nuovo_record_mese_anno'] ) ? preg_replace( '/[^0-9]/', '', (string) $_POST['nuovo_record_mese_anno'] ) : '';
    if ( $post_id > 0 && strlen( $mese_anno ) === 6 ) {
        $post = get_post( $post_id );
        if ( $post && $post->post_type === 'social-specialist' ) {
            $mesi_esistenti = soc_spec_parse_csv( get_post_meta( $post_id, 'socSpecMeseAnno', true ) );
            if ( in_array( $mese_anno, $mesi_esistenti, true ) ) {
                wp_safe_redirect( add_query_arg( 'nuovo_record_duplicate', '1', $social_specialist_page_url ) );
                exit;
            }
            $num_ist = isset( $_POST['newSocSpecNumIst'] ) ? min( 5, max( 0, (int) $_POST['newSocSpecNumIst'] ) ) : 0;
            $num_cre = isset( $_POST['newSocSpecNumCre'] ) ? min( 5, max( 0, (int) $_POST['newSocSpecNumCre'] ) ) : 0;
            $punteggio = soc_spec_calcola_punteggio( $num_ist, $num_cre );
            $like     = isset( $_POST['newSocSpecLike'] ) ? absint( $_POST['newSocSpecLike'] ) : 0;
            $commenti = isset( $_POST['newSocSpecCommenti'] ) ? absint( $_POST['newSocSpecCommenti'] ) : 0;
            $view     = isset( $_POST['newSocSpecView'] ) ? absint( $_POST['newSocSpecView'] ) : 0;

            $append_val = function ( $meta_key, $new_val ) use ( $post_id ) {
                $cur = get_post_meta( $post_id, $meta_key, true );
                $arr = soc_spec_parse_csv( $cur );
                $arr[] = (string) $new_val;
                update_post_meta( $post_id, $meta_key, implode( ',', $arr ) );
            };

            $append_val( 'socSpecMeseAnno', $mese_anno );
            $append_val( 'socSpecVideoIst', (string) $num_ist );
            $append_val( 'socSpecVideoCre', (string) $num_cre );
            $append_val( 'socSpecLike', (string) $like );
            $append_val( 'socSpecCommenti', (string) $commenti );
            $append_val( 'socSpecView', (string) $view );
            $append_val( 'socSpecRisultati', (string) $punteggio );
            wp_safe_redirect( add_query_arg( 'nuovo_record_ok', '1', $social_specialist_page_url ) );
            exit;
        }
    }
    wp_safe_redirect( $social_specialist_page_url );
    exit;
}

$query = new WP_Query( array(
    'post_type'      => 'social-specialist',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'title',
    'order'          => 'ASC',
) );

$query_risorse = new WP_Query( array(
    'post_type'      => 'risorse',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'title',
    'order'          => 'ASC',
) );

// Elenchi per filtri: risorse, anni e brand presenti nei record
$elenco_risorse_soc_spec = array();
$elenco_anni_soc_spec    = array();
$elenco_brand_soc_spec   = array();
$query_filtri = new WP_Query( array(
    'post_type'      => 'social-specialist',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => 'title',
    'order'          => 'ASC',
) );
while ( $query_filtri->have_posts() ) {
    $query_filtri->the_post();
    $pid = get_the_ID();
    $id_risorsa = (int) get_post_meta( $pid, 'socSpecIdRisorsa', true );
    $r_nome = '';
    if ( $id_risorsa > 0 ) {
        $r_post = get_post( $id_risorsa );
        if ( $r_post && $r_post->post_type === 'risorse' ) {
            $nome  = get_post_meta( $id_risorsa, 'risorsaNome', true );
            $cognome = get_post_meta( $id_risorsa, 'risorsaCognome', true );
            $r_nome = trim( (string) $nome . ' ' . (string) $cognome );
        }
        if ( $r_nome === '' ) {
            $r_nome = 'Risorsa #' . $id_risorsa;
        }
    } else {
        $r_nome = '—';
    }
    if ( $r_nome !== '' && ! in_array( $r_nome, $elenco_risorse_soc_spec, true ) ) {
        $elenco_risorse_soc_spec[] = $r_nome;
    }
    $brand_val = get_post_meta( $pid, 'socSpecBrand', true );
    $brand_val = $brand_val !== '' ? trim( (string) $brand_val ) : '';
    if ( $brand_val !== '' && ! in_array( $brand_val, $elenco_brand_soc_spec, true ) ) {
        $elenco_brand_soc_spec[] = $brand_val;
    }
    $mesi_f = soc_spec_parse_csv( get_post_meta( $pid, 'socSpecMeseAnno', true ) );
    foreach ( $mesi_f as $mmaaaa ) {
        $mmaaaa = trim( (string) $mmaaaa );
        if ( strlen( $mmaaaa ) >= 6 ) {
            $anno = substr( $mmaaaa, 2, 4 );
            if ( ! in_array( $anno, $elenco_anni_soc_spec, true ) ) {
                $elenco_anni_soc_spec[] = $anno;
            }
        }
    }
}
wp_reset_postdata();
rsort( $elenco_anni_soc_spec );
$mesi_nomi = array( '01' => 'Gen', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr', '05' => 'Mag', '06' => 'Giu', '07' => 'Lug', '08' => 'Ago', '09' => 'Set', '10' => 'Ott', '11' => 'Nov', '12' => 'Dic' );

// Elenco Social Specialist (publish) per modale Rimuovi: id => nome cognome
$elenco_ss_rimuovi = array();
if ( ! empty( $query->posts ) ) {
    foreach ( $query->posts as $ss_post ) {
        $pid = $ss_post->ID;
        $id_risorsa = (int) get_post_meta( $pid, 'socSpecIdRisorsa', true );
        $label = '';
        if ( $id_risorsa > 0 ) {
            $r_post = get_post( $id_risorsa );
            if ( $r_post && $r_post->post_type === 'risorse' ) {
                $nome = get_post_meta( $id_risorsa, 'risorsaNome', true );
                $cognome = get_post_meta( $id_risorsa, 'risorsaCognome', true );
                $label = trim( (string) $nome . ' ' . (string) $cognome );
            }
            if ( $label === '' ) {
                $label = 'Risorsa #' . $id_risorsa;
            }
        }
        if ( $label === '' ) {
            $label = $ss_post->post_title ?: ( 'Social Specialist #' . $pid );
        }
        $elenco_ss_rimuovi[ $pid ] = $label;
    }
}
?>

<div class="wrap pt-0 pt-md-4">
    <div class="container-fluid">
        <?php if ( isset( $_GET['nuovo_record_duplicate'] ) && $_GET['nuovo_record_duplicate'] === '1' ) : ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-danger" role="alert">Questa risorsa ha già un record per questa data</div>
            </div>
        </div>
        <?php endif; ?>
        <?php if ( isset( $_GET['nuovo_record_ok'] ) && $_GET['nuovo_record_ok'] === '1' ) : ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Record aggiunto. La pagina è stata aggiornata.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php if ( isset( $_GET['modifica_record_ok'] ) && $_GET['modifica_record_ok'] === '1' ) : ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Record aggiornato.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php if ( isset( $_GET['elimina_record_ok'] ) && $_GET['elimina_record_ok'] === '1' ) : ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Record eliminato.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php if ( isset( $_GET['setting_punteggi_ok'] ) && $_GET['setting_punteggi_ok'] === '1' ) : ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Punteggi aggiornati.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Chiudi"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
                <h1 class="mb-0"><strong>Social Specialist</strong></h1>
                <button type="button" class="ms-2 ms-auto bottoncino-verde" title="Nuovo Social Specialist" data-bs-toggle="modal" data-bs-target="#nuovoSocialSpecialist"><i class="ph ph-user-plus"></i></button>
                <?php $has_published_ss = ! empty( $query->posts ); ?>
                <button type="button" class="ms-2 <?php echo $has_published_ss ? 'bottoncino-rosso' : 'bottoncino-grigio'; ?>" title="Rimuovi Social Specialist" <?php echo $has_published_ss ? 'data-bs-toggle="modal" data-bs-target="#modalRimuoviSocialSpecialist"' : 'disabled'; ?>><i class="ph ph-user-minus"></i></button>
                <button type="button" class="ms-2 bottoncino-verde" id="btnNuovoRecord" title="Nuovo record" data-bs-toggle="modal" data-bs-target="#nuovoRecord"><i class="ph ph-video"></i></button>
                <button type="button" id="btnClassificaSocSpec" class="ms-2 bottoncino-verde" title="Classifica"><i class="ph ph-crown"></i></button>
                <button type="button" id="btnToggleFiltriSocSpec" title="Mostra/Nascondi filtri" class="ms-2 bottoncino-brand"><i class="ph ph-faders"></i></button>
                <button type="button" class="ms-2 bottoncino-brand" title="Setting punteggi" data-bs-toggle="modal" data-bs-target="#settingPunteggiModal"><i class="ph-fill ph-gear"></i></button>
            </div>
        </div>
        <!-- Wrapper filtri (flex) -->
        <div class="d-flex align-items-start flex-wrap py-2">
            <div id="filtriSocSpecWrapper" style="display:none">
                <div class="mx-2 mb-3 d-flex justify-content-start align-items-center flex-wrap font-14">
                    <i class="ph ph-magnifying-glass me-3 font-20 mb-3"></i>
                    <div class="me-3 mb-3">
                        <label for="filtroSocSpecRisorsa" class="form-label small text-muted mb-1">Social specialist</label>
                        <select id="filtroSocSpecRisorsa" name="filtroSocSpecRisorsa[]" class="form-select font-14" multiple size="5" onchange="filtriSocSpecApplica()">
                            <option value="">Tutti i social specialist</option>
                            <?php foreach ( $elenco_risorse_soc_spec as $r_nome_opt ) : ?>
                                <option value="<?php echo esc_attr( $r_nome_opt ); ?>"><?php echo esc_html( $r_nome_opt ); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Ctrl+click per selezioni multiple</small>
                    </div>
                    <div class="me-3 mb-3">
                        <label for="filtroSocSpecMese" class="form-label small text-muted mb-1">Mesi</label>
                        <select id="filtroSocSpecMese" name="filtroSocSpecMese[]" class="form-select font-14" multiple size="5" onchange="filtriSocSpecApplica()">
                            <option value="">Tutti i mesi</option>
                            <?php foreach ( $mesi_nomi as $mm => $nome_mese ) : ?>
                                <option value="<?php echo esc_attr( $mm ); ?>"><?php echo esc_html( $nome_mese ); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Ctrl+click per selezioni multiple</small>
                    </div>
                    <div class="me-3 mb-3">
                        <label for="filtroSocSpecAnno" class="form-label small text-muted mb-1">Anni</label>
                        <select id="filtroSocSpecAnno" name="filtroSocSpecAnno[]" class="form-select font-14" multiple size="5" onchange="filtriSocSpecApplica()">
                            <option value="">Tutti gli anni</option>
                            <?php foreach ( $elenco_anni_soc_spec as $anno_opt ) : ?>
                                <option value="<?php echo esc_attr( $anno_opt ); ?>"><?php echo esc_html( $anno_opt ); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Ctrl+click per selezioni multiple</small>
                    </div>
                    <div class="me-3 mb-3">
                        <label for="filtroSocSpecBrand" class="form-label small text-muted mb-1">Brand</label>
                        <select id="filtroSocSpecBrand" name="filtroSocSpecBrand[]" class="form-select font-14" multiple size="5" onchange="filtriSocSpecApplica()">
                            <option value="">Tutti i brand</option>
                            <?php foreach ( $elenco_brand_soc_spec as $brand_opt ) : ?>
                                <option value="<?php echo esc_attr( $brand_opt ); ?>"><?php echo esc_html( $brand_opt ); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Ctrl+click per selezioni multiple</small>
                    </div>
                    <div class="me-3 mb-3">
                        <button type="button" id="resetFiltriSocSpec" title="Azzera filtri" class="bottoncino-rosso"><i class="ph-fill ph-eraser"></i></button>
                    </div>
                    <div class="me-3 mb-3">
                        <button type="button" id="btnInviaRecord" title="Invia record" class="bottoncino-arancione" data-bs-toggle="modal" data-bs-target="#modalInviaRecord"><i class="ph ph-paper-plane-tilt"></i></button>
                    </div>
                </div>
            </div>
        </div>
        <!-- FINE FILTRI -->
        <div class="row">
            <div class="col-12">
                <?php
                if ( ! $query->have_posts() ) {
                    echo '<p class="text-muted">Nessun record inserito.</p>';
                } else {
                    $any_table_shown = false;
                    $prev_risorsa_row = null;
                    $row_bg_light = false;
                    ?>
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered table-sm font-14">
                            <thead>
                                <tr>
                                    <th>RISORSA</th>
                                    <th>BRAND</th>
                                    <th>MESE</th>
                                    <th>VIDEO ISTITUZIONALE</th>
                                    <th>VIDEO CREATIVO</th>
                                    <th>LIKE</th>
                                    <th>COMMENTI</th>
                                    <th>VIEW</th>
                                    <th>RISULTATI</th>
                                    <th>AZIONI</th>
                                </tr>
                            </thead>
                            <tbody>
                    <?php
                    while ( $query->have_posts() ) {
                        $query->the_post();
                        $post_id = get_the_ID();
                        $id_risorsa = (int) get_post_meta( $post_id, 'socSpecIdRisorsa', true );
                        $risorsa_nome = '';
                        if ( $id_risorsa > 0 ) {
                            $risorsa_post = get_post( $id_risorsa );
                            if ( $risorsa_post && $risorsa_post->post_type === 'risorse' ) {
                                $nome  = get_post_meta( $id_risorsa, 'risorsaNome', true );
                                $cognome = get_post_meta( $id_risorsa, 'risorsaCognome', true );
                                $risorsa_nome = trim( (string) $nome . ' ' . (string) $cognome );
                            }
                            if ( $risorsa_nome === '' ) {
                                $risorsa_nome = 'Risorsa #' . $id_risorsa;
                            }
                        } else {
                            $risorsa_nome = '—';
                        }

                        $soc_spec_brand = get_post_meta( $post_id, 'socSpecBrand', true );
                        $soc_spec_brand = $soc_spec_brand !== '' ? trim( (string) $soc_spec_brand ) : '—';

                        $mesi      = soc_spec_parse_csv( get_post_meta( $post_id, 'socSpecMeseAnno', true ) );
                        if ( empty( $mesi ) ) {
                            continue;
                        }
                        $any_table_shown = true;
                        $ist_counts = soc_spec_parse_csv( get_post_meta( $post_id, 'socSpecVideoIst', true ) );
                        $cre_counts = soc_spec_parse_csv( get_post_meta( $post_id, 'socSpecVideoCre', true ) );
                        $like     = soc_spec_parse_csv( get_post_meta( $post_id, 'socSpecLike', true ) );
                        $commenti = soc_spec_parse_csv( get_post_meta( $post_id, 'socSpecCommenti', true ) );
                        $view     = soc_spec_parse_csv( get_post_meta( $post_id, 'socSpecView', true ) );
                        $risultati = soc_spec_parse_csv( get_post_meta( $post_id, 'socSpecRisultati', true ) );

                        $n = max( 1, count( $mesi ), count( $ist_counts ), count( $like ) );
                        $sorted_indices = range( 0, $n - 1 );
                        usort( $sorted_indices, function( $a, $b ) use ( $mesi ) {
                            $key_a = soc_spec_mese_anno_sort_key( soc_spec_val_at( $mesi, $a ) );
                            $key_b = soc_spec_mese_anno_sort_key( soc_spec_val_at( $mesi, $b ) );
                            return strcmp( $key_b, $key_a );
                        } );
                        foreach ( $sorted_indices as $j => $i ) {
                            $mese_label = soc_spec_format_mese_anno( soc_spec_val_at( $mesi, $i ) );
                            $like_val   = soc_spec_val_at( $like, $i );
                            $comm_val   = soc_spec_val_at( $commenti, $i );
                            $view_val   = soc_spec_val_at( $view, $i );
                            $ris_val    = soc_spec_val_at( $risultati, $i );
                            $ist_count  = (int) soc_spec_val_at( $ist_counts, $i );
                            $cre_count  = (int) soc_spec_val_at( $cre_counts, $i );
                            $ist_icons = '';
                            $cre_icons = '';
                            for ( $v = 0; $v < 5; $v++ ) {
                                $video_num = $v + 1;
                                $ist_icons .= ( $video_num <= $ist_count ) ? '<i class="ph-fill ph-check-circle testo-verde h3"></i>' : '<i class="ph-fill ph-x-circle testo-rosso h3"></i>';
                                $cre_icons .= ( $video_num <= $cre_count ) ? '<i class="ph-fill ph-check-circle testo-verde h3"></i>' : '<i class="ph-fill ph-x-circle testo-rosso h3"></i>';
                            }
                            $mese_anno_val = soc_spec_val_at( $mesi, $i );
                            $mese_anno_display = soc_spec_mese_anno_to_display( $mese_anno_val );
                            $data_mese = ( strlen( $mese_anno_val ) >= 6 ) ? substr( $mese_anno_val, 0, 2 ) : '';
                            $data_anno = ( strlen( $mese_anno_val ) >= 6 ) ? substr( $mese_anno_val, 2, 4 ) : '';
                            if ( $risorsa_nome !== $prev_risorsa_row ) {
                                $prev_risorsa_row = $risorsa_nome;
                                $row_bg_light = ! $row_bg_light;
                            }
                            $tr_class = 'soc-spec-row' . ( $row_bg_light ? ' bg-light' : '' );
                            echo '<tr class="' . esc_attr( $tr_class ) . '" data-risorsa="' . esc_attr( $risorsa_nome ) . '" data-brand="' . esc_attr( $soc_spec_brand ) . '" data-mese="' . esc_attr( $data_mese ) . '" data-anno="' . esc_attr( $data_anno ) . '">';
                            echo '<td class="align-middle">' . esc_html( $risorsa_nome ) . '</td>';
                            echo '<td class="align-middle">' . esc_html( $soc_spec_brand ) . '</td>';
                            echo '<td class="align-middle">' . esc_html( $mese_label ) . '</td>';
                            echo '<td class="align-middle">' . $ist_icons . '</td>';
                            echo '<td class="align-middle">' . $cre_icons . '</td>';
                            echo '<td class="align-middle">' . esc_html( $like_val ) . '</td>';
                            echo '<td class="align-middle">' . esc_html( $comm_val ) . '</td>';
                            echo '<td class="align-middle">' . esc_html( $view_val ) . '</td>';
                            echo '<td class="align-middle"><strong>' . esc_html( $ris_val ) . '</strong> €</td>';
                            echo '<td class="align-middle"><div class="d-flex gap-1">';
                            echo '<button type="button" class="bottoncino-arancione btn-modifica-record" title="Modifica" data-bs-toggle="modal" data-bs-target="#modificaRecord" data-post-id="' . esc_attr( $post_id ) . '" data-mese-anno="' . esc_attr( $mese_anno_val ) . '" data-mese-anno-display="' . esc_attr( $mese_anno_display ) . '" data-num-ist="' . esc_attr( $ist_count ) . '" data-num-cre="' . esc_attr( $cre_count ) . '" data-like="' . esc_attr( $like_val ) . '" data-commenti="' . esc_attr( $comm_val ) . '" data-view="' . esc_attr( $view_val ) . '"><i class="ph-fill ph-pencil"></i></button>';
                            echo '<button type="button" class="bottoncino-rosso btn-elimina-record" title="Cancella" data-bs-toggle="modal" data-bs-target="#eliminaRecordModal" data-post-id="' . esc_attr( $post_id ) . '" data-mese-anno="' . esc_attr( $mese_anno_val ) . '" data-mese-anno-display="' . esc_attr( $mese_anno_display ) . '" data-risorsa-nome="' . esc_attr( $risorsa_nome ) . '"><i class="ph ph-trash"></i></button>';
                            echo '</div></td>';
                            echo '</tr>';
                        }
                        // Riga riassuntiva per questo social-specialist
                        $sum_ist   = 0;
                        $sum_cre   = 0;
                        $sum_like  = 0;
                        $sum_comm  = 0;
                        $sum_view  = 0;
                        $sum_ris   = 0;
                        foreach ( $sorted_indices as $i ) {
                            $sum_ist  += (int) soc_spec_val_at( $ist_counts, $i );
                            $sum_cre  += (int) soc_spec_val_at( $cre_counts, $i );
                            $sum_like += (int) preg_replace( '/[^0-9\-]/', '', (string) soc_spec_val_at( $like, $i ) );
                            $sum_comm += (int) preg_replace( '/[^0-9\-]/', '', (string) soc_spec_val_at( $commenti, $i ) );
                            $sum_view += (int) preg_replace( '/[^0-9\-]/', '', (string) soc_spec_val_at( $view, $i ) );
                            $ris_val  = preg_replace( '/[^0-9.,\-]/', '', (string) soc_spec_val_at( $risultati, $i ) );
                            $sum_ris  += (float) str_replace( ',', '.', $ris_val );
                        }
                        $mesi_riepilogo = soc_spec_mesi_riepilogo( $mesi );
                        $row_bg_light = ! $row_bg_light;
                        $tr_class_totale = 'soc-spec-row soc-spec-row-totale d-none' . ( $row_bg_light ? ' bg-light' : '' );
                        echo '<tr class="' . esc_attr( $tr_class_totale ) . '" data-risorsa="' . esc_attr( $risorsa_nome ) . '" data-brand="' . esc_attr( $soc_spec_brand ) . '" data-mese="" data-anno="">';
                        echo '<td class="align-middle fw-bold">' . esc_html( $risorsa_nome ) . '</td>';
                        echo '<td class="align-middle fw-bold">' . esc_html( $soc_spec_brand ) . '</td>';
                        echo '<td class="align-middle fw-bold">' . esc_html( $mesi_riepilogo ) . '</td>';
                        echo '<td class="align-middle fw-bold" colspan="2">Totale video ' . esc_html( (string) ( $sum_ist + $sum_cre ) ) . '</td>';
                        echo '<td class="align-middle fw-bold">' . esc_html( (string) $sum_like ) . '</td>';
                        echo '<td class="align-middle fw-bold">' . esc_html( (string) $sum_comm ) . '</td>';
                        echo '<td class="align-middle fw-bold">' . esc_html( (string) $sum_view ) . '</td>';
                        echo '<td class="align-middle fw-bold">' . number_format( $sum_ris, 2, ',', '.' ) . ' €</td>';
                        echo '<td class="align-middle"></td>';
                        echo '</tr>';
                    }
                    if ( ! $any_table_shown ) {
                        echo '<tr><td colspan="10" class="text-muted">Nessun record inserito.</td></tr>';
                    }
                    ?>
                            </tbody>
                        </table>
                    </div>
                    <?php
                    wp_reset_postdata();
                }
                ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="nuovoSocialSpecialist" tabindex="-1" aria-labelledby="nuovoSocialSpecialistLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="nuovoSocialSpecialistLabel">Nuovo Social specialist</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
            </div>
            <form method="post" action="<?php echo esc_url( $social_specialist_page_url ); ?>">
                <?php wp_nonce_field( 'nuovo_social_specialist', 'nuovo_social_specialist_nonce' ); ?>
                <input type="hidden" name="nuovo_social_specialist" value="1">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="soc_spec_risorsa_id" class="form-label">Seleziona uno Store Manager o uno Store Specialist dall'elenco</label>
                        <select name="soc_spec_risorsa_id" id="soc_spec_risorsa_id" class="form-select" required>
                            <option value="">Scegli risorsa...</option>
                            <?php
                            if ( $query_risorse->have_posts() ) {
                                while ( $query_risorse->have_posts() ) {
                                    $query_risorse->the_post();
                                    $rid = get_the_ID();
                                    $storico_pos = get_post_meta( $rid, 'risorsaStoricoPosizioni', true );
                                    $storico_arr = $storico_pos !== '' ? array_map( 'trim', explode( ',', (string) $storico_pos ) ) : array();
                                    $ultima_pos  = ! empty( $storico_arr ) ? end( $storico_arr ) : '';
                                    if ( $ultima_pos !== 'Store Specialist' && $ultima_pos !== 'Store Manager' ) {
                                        continue;
                                    }
                                    $r_nome   = get_post_meta( $rid, 'risorsaNome', true );
                                    $r_cognome = get_post_meta( $rid, 'risorsaCognome', true );
                                    $r_label  = trim( (string) $r_nome . ' ' . (string) $r_cognome );
                                    if ( $r_label === '' ) {
                                        $r_label = get_the_title();
                                    }
                                    if ( $ultima_pos !== '' ) {
                                        $r_label .= ' (' . esc_html( $ultima_pos ) . ')';
                                    }
                                    echo '<option value="' . esc_attr( $rid ) . '">' . esc_html( $r_label ) . '</option>';
                                }
                                wp_reset_postdata();
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde">Aggiungi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="nuovoRecord" tabindex="-1" aria-labelledby="nuovoRecordLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="nuovoRecordLabel">Nuovo record</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
            </div>
            <form method="post" action="<?php echo esc_url( $social_specialist_page_url ); ?>" id="formNuovoRecord">
                <?php wp_nonce_field( 'nuovo_record_social_specialist', 'nuovo_record_nonce' ); ?>
                <input type="hidden" name="nuovo_record_social_specialist" value="1">
                <div class="modal-body">
                    <div id="nuovoRecordError" class="alert alert-danger d-none" role="alert"></div>
                    <div class="mb-3">
                        <label for="nuovo_record_soc_spec_id" class="form-label">Social Specialist</label>
                        <select name="nuovo_record_soc_spec_id" id="nuovo_record_soc_spec_id" class="form-select" required>
                            <option value="">Scegli Social Specialist...</option>
                            <?php
                            if ( ! empty( $query->posts ) ) {
                                foreach ( $query->posts as $ss_post ) {
                                    $ss_id       = $ss_post->ID;
                                    $id_risorsa  = (int) get_post_meta( $ss_id, 'socSpecIdRisorsa', true );
                                    $ss_label    = $ss_post->post_title;
                                    if ( $id_risorsa > 0 ) {
                                        $risorsa_post = get_post( $id_risorsa );
                                        if ( $risorsa_post && $risorsa_post->post_type === 'risorse' ) {
                                            $r_nome     = get_post_meta( $id_risorsa, 'risorsaNome', true );
                                            $r_cognome  = get_post_meta( $id_risorsa, 'risorsaCognome', true );
                                            $ss_label   = trim( (string) $r_nome . ' ' . (string) $r_cognome );
                                            if ( $ss_label === '' ) {
                                                $ss_label = $ss_post->post_title;
                                            }
                                            $storico_pos = get_post_meta( $id_risorsa, 'risorsaStoricoPosizioni', true );
                                            $storico_arr = $storico_pos !== '' ? array_map( 'trim', explode( ',', (string) $storico_pos ) ) : array();
                                            $ultima_pos  = ! empty( $storico_arr ) ? end( $storico_arr ) : '';
                                            if ( $ultima_pos !== '' ) {
                                                $ss_label .= ' (' . $ultima_pos . ')';
                                            }
                                        }
                                    }
                                    $mesi_esistenti = get_post_meta( $ss_id, 'socSpecMeseAnno', true );
                                    echo '<option value="' . esc_attr( $ss_id ) . '" data-mesi="' . esc_attr( $mesi_esistenti ) . '">' . esc_html( $ss_label ) . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="nuovo_record_mese_anno" class="form-label">Mese Anno (MM/AAAA)</label>
                        <input type="text" class="form-control" name="nuovo_record_mese_anno" id="nuovo_record_mese_anno" value="<?php echo esc_attr( date( 'm/Y' ) ); ?>" placeholder="es. 01/2026" maxlength="7" pattern="(0[1-9]|1[0-2])/[0-9]{4}" inputmode="numeric" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-12 col-md-6">
                            <h6 class="form-label mb-2">Video istituzionali</h6>
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary" id="newSocSpecNumIstMinus" aria-label="Meno">−</button>
                                <input type="number" class="form-control text-center" name="newSocSpecNumIst" id="newSocSpecNumIst" min="0" max="5" step="1" value="0" aria-label="Numero video istituzionali">
                                <button type="button" class="btn btn-outline-secondary" id="newSocSpecNumIstPlus" aria-label="Più">+</button>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <h6 class="form-label mb-2">Video creativi</h6>
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary" id="newSocSpecNumCreMinus" aria-label="Meno">−</button>
                                <input type="number" class="form-control text-center" name="newSocSpecNumCre" id="newSocSpecNumCre" min="0" max="5" step="1" value="0" aria-label="Numero video creativi">
                                <button type="button" class="btn btn-outline-secondary" id="newSocSpecNumCrePlus" aria-label="Più">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <h6 class="form-label mb-2">Metriche</h6>
                        <div class="row">
                            <div class="col-12 col-md-4 mb-2 mb-md-0">
                                <label for="newSocSpecLike" class="form-label">Like</label>
                                <input type="number" class="form-control" name="newSocSpecLike" id="newSocSpecLike" min="0" step="1" value="">
                            </div>
                            <div class="col-12 col-md-4 mb-2 mb-md-0">
                                <label for="newSocSpecCommenti" class="form-label">Commenti</label>
                                <input type="number" class="form-control" name="newSocSpecCommenti" id="newSocSpecCommenti" min="0" step="1" value="">
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="newSocSpecView" class="form-label">View</label>
                                <input type="number" class="form-control" name="newSocSpecView" id="newSocSpecView" min="0" step="1" value="">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="nuovo_record_risultato" class="form-label">Risultato</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="text" class="form-control" id="nuovo_record_risultato" value="" readonly aria-label="Risultato in Euro" style="width:120px;text-align:right">
                            <span class="text-nowrap">€</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <p class="text-muted small mb-0 me-auto align-self-center">Il record verrà salvato e la pagina ricaricata.</p>
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde">Aggiungi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modificaRecord" tabindex="-1" aria-labelledby="modificaRecordLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modificaRecordLabel">Modifica record</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
            </div>
            <form method="post" action="<?php echo esc_url( $social_specialist_page_url ); ?>" id="formModificaRecord">
                <?php wp_nonce_field( 'modifica_record_social_specialist', 'modifica_record_nonce' ); ?>
                <input type="hidden" name="modifica_record_social_specialist" value="1">
                <input type="hidden" name="modifica_record_post_id" id="modifica_record_post_id" value="">
                <input type="hidden" name="modifica_record_mese_anno" id="modifica_record_mese_anno" value="">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="modifica_mese_anno_display" class="form-label">Mese Anno (MM/AAAA)</label>
                        <input type="text" class="form-control" id="modifica_mese_anno_display" value="" readonly disabled aria-label="Mese anno (solo lettura)">
                    </div>
                    <div class="row mb-3">
                        <div class="col-12 col-md-6">
                            <h6 class="form-label mb-2">Video istituzionali</h6>
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary" id="modificaNumIstMinus" aria-label="Meno">−</button>
                                <input type="number" class="form-control text-center" name="modifica_num_ist" id="modifica_num_ist" min="0" max="5" step="1" value="0" aria-label="Numero video istituzionali">
                                <button type="button" class="btn btn-outline-secondary" id="modificaNumIstPlus" aria-label="Più">+</button>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <h6 class="form-label mb-2">Video creativi</h6>
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary" id="modificaNumCreMinus" aria-label="Meno">−</button>
                                <input type="number" class="form-control text-center" name="modifica_num_cre" id="modifica_num_cre" min="0" max="5" step="1" value="0" aria-label="Numero video creativi">
                                <button type="button" class="btn btn-outline-secondary" id="modificaNumCrePlus" aria-label="Più">+</button>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <h6 class="form-label mb-2">Metriche</h6>
                        <div class="row">
                            <div class="col-12 col-md-4 mb-2 mb-md-0">
                                <label for="modifica_like" class="form-label">Like</label>
                                <input type="number" class="form-control" name="modifica_like" id="modifica_like" min="0" step="1" value="">
                            </div>
                            <div class="col-12 col-md-4 mb-2 mb-md-0">
                                <label for="modifica_commenti" class="form-label">Commenti</label>
                                <input type="number" class="form-control" name="modifica_commenti" id="modifica_commenti" min="0" step="1" value="">
                            </div>
                            <div class="col-12 col-md-4">
                                <label for="modifica_view" class="form-label">View</label>
                                <input type="number" class="form-control" name="modifica_view" id="modifica_view" min="0" step="1" value="">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="modifica_risultato" class="form-label">Risultato</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="text" class="form-control" id="modifica_risultato" value="" readonly aria-label="Risultato in Euro" style="width:120px;text-align:right">
                            <span class="text-nowrap">€</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde">Salva</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$soc_spec_punteggi_ist = soc_spec_get_punteggi_ist();
$soc_spec_punteggi_cre = soc_spec_get_punteggi_cre();
?>
<div class="modal fade" id="settingPunteggiModal" tabindex="-1" aria-labelledby="settingPunteggiModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="settingPunteggiModalLabel">Setting punteggi</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
            </div>
            <form method="post" action="<?php echo esc_url( $social_specialist_page_url ); ?>" id="formSettingPunteggi">
                <?php wp_nonce_field( 'setting_punteggi_social_specialist', 'setting_punteggi_nonce' ); ?>
                <input type="hidden" name="setting_punteggi_social_specialist" value="1">
                <div class="modal-body">
                    <p class="text-muted small mb-3">Valori in Euro per ogni numero di video (0, 1, 2, 3, 4, 5). Solo numeri &ge; 0.</p>
                    <div class="row mb-3">
                        <div class="col-12 col-md-6">
                            <h6 class="form-label mb-2">Video istituzionali</h6>
                            <?php for ( $i = 0; $i < 6; $i++ ) : ?>
                            <div class="mb-2">
                                <label for="setting_punteggi_ist_<?php echo (int) $i; ?>" class="form-label"><?php echo esc_html( $i . ' video' ); ?> (€)</label>
                                <input type="number" class="form-control" name="setting_punteggi_ist_<?php echo (int) $i; ?>" id="setting_punteggi_ist_<?php echo (int) $i; ?>" min="0" step="1" value="<?php echo esc_attr( isset( $soc_spec_punteggi_ist[ $i ] ) ? (int) $soc_spec_punteggi_ist[ $i ] : 0 ); ?>">
                            </div>
                            <?php endfor; ?>
                        </div>
                        <div class="col-12 col-md-6">
                            <h6 class="form-label mb-2">Video creativi</h6>
                            <?php for ( $i = 0; $i < 6; $i++ ) : ?>
                            <div class="mb-2">
                                <label for="setting_punteggi_cre_<?php echo (int) $i; ?>" class="form-label"><?php echo esc_html( $i . ' video' ); ?> (€)</label>
                                <input type="number" class="form-control" name="setting_punteggi_cre_<?php echo (int) $i; ?>" id="setting_punteggi_cre_<?php echo (int) $i; ?>" min="0" step="1" value="<?php echo esc_attr( isset( $soc_spec_punteggi_cre[ $i ] ) ? (int) $soc_spec_punteggi_cre[ $i ] : 0 ); ?>">
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde">Salva</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="eliminaRecordModal" tabindex="-1" aria-labelledby="eliminaRecordModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="eliminaRecordModalLabel">Elimina record</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
            </div>
            <form method="post" action="<?php echo esc_url( $social_specialist_page_url ); ?>" id="formEliminaRecord">
                <?php wp_nonce_field( 'elimina_record_social_specialist', 'elimina_record_nonce' ); ?>
                <input type="hidden" name="elimina_record_social_specialist" value="1">
                <input type="hidden" name="elimina_record_post_id" id="elimina_record_post_id" value="">
                <input type="hidden" name="elimina_record_mese_anno" id="elimina_record_mese_anno" value="">
                <div class="modal-body">
                    <p class="mb-0">Vuoi eliminare il record di <strong id="eliminaRecordRisorsaNome"></strong> per il mese <strong id="eliminaRecordMeseAnno"></strong>? Tutti i dati relativi a quel mese/anno verranno rimossi.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-rosso">Elimina</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalRimuoviSocialSpecialist" tabindex="-1" aria-labelledby="modalRimuoviSocialSpecialistLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalRimuoviSocialSpecialistLabel">Rimuovi Social Specialist</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
            </div>
            <form id="formRimuoviSocialSpecialist" method="post">
                <div class="modal-body">
                    <div id="rimuoviSsError" class="alert alert-danger d-none" role="alert"></div>
                    <div class="mb-3">
                        <label for="rimuovi_ss_ids" class="form-label">Social Specialist</label>
                        <select name="rimuovi_ss_ids[]" id="rimuovi_ss_ids" class="form-select" multiple size="10">
                            <?php foreach ( $elenco_ss_rimuovi as $ss_id => $ss_label ) : ?>
                                <option value="<?php echo esc_attr( $ss_id ); ?>"><?php echo esc_html( $ss_label ); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="form-text text-muted">Tieni premuto Ctrl (o Cmd su Mac) per selezionare più voci.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-rosso">Elimina</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalInviaRecord" tabindex="-1" aria-labelledby="modalInviaRecordLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalInviaRecordLabel">Invia record via email</h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
            </div>
            <form id="formInviaRecord" method="post">
                <div class="modal-body">
                    <p class="text-muted small mb-3">Verranno inviate le righe attualmente visibili in tabella (in base ai filtri applicati).<br>Le email degli utenti analyst e subanalyst sono già scritte nel campo degli indirizzi email, se vuoi puoi aggiungere altri indirizzi.</p>
                    <div id="inviaRecordError" class="alert alert-danger d-none" role="alert"></div>
                    <div class="mb-3">
                        <label for="invia_record_email" class="form-label">Indirizzi email destinatari (separati da virgola)</label>
                        <input type="text" class="form-control" id="invia_record_email" name="invia_record_email" value="<?php echo esc_attr( $soc_spec_emails_analyst ); ?>" required placeholder="es. email1@dominio.it, email2@dominio.it">
                    </div>
                    <div class="mb-3">
                        <label for="invia_record_subject" class="form-label">Oggetto (opzionale)</label>
                        <input type="text" class="form-control" id="invia_record_subject" name="invia_record_subject" value="Record Social Specialist" placeholder="Record Social Specialist">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-grigio" data-bs-dismiss="modal">Annulla</button>
                    <button type="submit" class="btn btn-verde" id="btnInviaRecordSubmit">Invia</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
window.socSpecInviaRecordAjaxUrl = <?php echo wp_json_encode( $social_specialist_page_url ); ?>;
window.socSpecInviaRecordNonce = <?php echo wp_json_encode( wp_create_nonce( 'soc_spec_invia_record' ) ); ?>;
window.socSpecRimuoviAjaxUrl = <?php echo wp_json_encode( $social_specialist_page_url ); ?>;
window.socSpecRimuoviNonce = <?php echo wp_json_encode( wp_create_nonce( 'soc_spec_rimuovi' ) ); ?>;
(function() {
    var socSpecPunteggiIst = <?php echo wp_json_encode( $soc_spec_punteggi_ist ); ?>;
    var socSpecPunteggiCre = <?php echo wp_json_encode( $soc_spec_punteggi_cre ); ?>;
    function socSpecCalcolaPunteggio() {
        var istEl = document.getElementById('newSocSpecNumIst');
        var creEl = document.getElementById('newSocSpecNumCre');
        var numIst = istEl ? Math.min(5, Math.max(0, parseInt(istEl.value, 10) || 0)) : 0;
        var numCre = creEl ? Math.min(5, Math.max(0, parseInt(creEl.value, 10) || 0)) : 0;
        var idxIst = Math.min(numIst, 5);
        var idxCre = Math.min(numCre, 5);
        var puntiIst = (socSpecPunteggiIst && socSpecPunteggiIst[idxIst] !== undefined) ? parseInt(socSpecPunteggiIst[idxIst], 10) : 0;
        var puntiCre = (socSpecPunteggiCre && socSpecPunteggiCre[idxCre] !== undefined) ? parseInt(socSpecPunteggiCre[idxCre], 10) : 0;
        return puntiIst + puntiCre;
    }
    function aggiornaRisultato() {
        var el = document.getElementById('nuovo_record_risultato');
        if (el) el.value = socSpecCalcolaPunteggio();
    }
    function setupNumStepper(inputId, minusId, plusId) {
        var input = document.getElementById(inputId);
        var minusBtn = document.getElementById(minusId);
        var plusBtn = document.getElementById(plusId);
        if (!input || !minusBtn || !plusBtn) return;
        function clamp() {
            var v = parseInt(input.value, 10);
            if (isNaN(v)) v = 0;
            input.value = Math.min(5, Math.max(0, v));
            aggiornaRisultato();
        }
        minusBtn.addEventListener('click', function() {
            var v = parseInt(input.value, 10) || 0;
            input.value = Math.max(0, v - 1);
            aggiornaRisultato();
        });
        plusBtn.addEventListener('click', function() {
            var v = parseInt(input.value, 10) || 0;
            input.value = Math.min(5, v + 1);
            aggiornaRisultato();
        });
        input.addEventListener('input', clamp);
        input.addEventListener('change', clamp);
    }
    function aggiornaStatoBtnNuovoRecord() {
        var btn = document.getElementById('btnNuovoRecord');
        var select = document.getElementById('nuovo_record_soc_spec_id');
        if (!btn || !select) return;
        var hasRisorse = select.options.length > 1;
        btn.disabled = !hasRisorse;
        if (hasRisorse) {
            btn.classList.remove('bottoncino-grigio');
            btn.classList.add('bottoncino-verde');
            btn.title = 'Nuovo record';
        } else {
            btn.classList.remove('bottoncino-verde');
            btn.classList.add('bottoncino-grigio');
            btn.title = 'Aggiungi prima una risorsa';
        }
    }
    var modal = document.getElementById('nuovoRecord');
    if (modal) {
        modal.addEventListener('show.bs.modal', aggiornaRisultato);
    }
    aggiornaStatoBtnNuovoRecord();
    setupNumStepper('newSocSpecNumIst', 'newSocSpecNumIstMinus', 'newSocSpecNumIstPlus');
    setupNumStepper('newSocSpecNumCre', 'newSocSpecNumCreMinus', 'newSocSpecNumCrePlus');
    var istInput = document.getElementById('newSocSpecNumIst');
    var creInput = document.getElementById('newSocSpecNumCre');
    if (istInput) istInput.addEventListener('input', aggiornaRisultato);
    if (istInput) istInput.addEventListener('change', aggiornaRisultato);
    if (creInput) creInput.addEventListener('input', aggiornaRisultato);
    if (creInput) creInput.addEventListener('change', aggiornaRisultato);
    var meseAnnoEl = document.getElementById('nuovo_record_mese_anno');
    if (meseAnnoEl) {
        meseAnnoEl.addEventListener('input', function() {
            var v = this.value.replace(/\D/g, '');
            if (v.length > 2) {
                this.value = v.slice(0, 2) + '/' + v.slice(2, 6);
            } else {
                this.value = v;
            }
        });
    }
    function socSpecCalcolaPunteggioModifica() {
        var istEl = document.getElementById('modifica_num_ist');
        var creEl = document.getElementById('modifica_num_cre');
        var numIst = istEl ? Math.min(5, Math.max(0, parseInt(istEl.value, 10) || 0)) : 0;
        var numCre = creEl ? Math.min(5, Math.max(0, parseInt(creEl.value, 10) || 0)) : 0;
        var idxIst = Math.min(numIst, 5);
        var idxCre = Math.min(numCre, 5);
        var puntiIst = (socSpecPunteggiIst && socSpecPunteggiIst[idxIst] !== undefined) ? parseInt(socSpecPunteggiIst[idxIst], 10) : 0;
        var puntiCre = (socSpecPunteggiCre && socSpecPunteggiCre[idxCre] !== undefined) ? parseInt(socSpecPunteggiCre[idxCre], 10) : 0;
        return puntiIst + puntiCre;
    }
    function aggiornaRisultatoModifica() {
        var el = document.getElementById('modifica_risultato');
        if (el) el.value = socSpecCalcolaPunteggioModifica();
    }
    function setupNumStepperModifica(inputId, minusId, plusId) {
        var input = document.getElementById(inputId);
        var minusBtn = document.getElementById(minusId);
        var plusBtn = document.getElementById(plusId);
        if (!input || !minusBtn || !plusBtn) return;
        function clamp() {
            var v = parseInt(input.value, 10);
            if (isNaN(v)) v = 0;
            input.value = Math.min(5, Math.max(0, v));
            aggiornaRisultatoModifica();
        }
        minusBtn.addEventListener('click', function() {
            var v = parseInt(input.value, 10) || 0;
            input.value = Math.max(0, v - 1);
            aggiornaRisultatoModifica();
        });
        plusBtn.addEventListener('click', function() {
            var v = parseInt(input.value, 10) || 0;
            input.value = Math.min(5, v + 1);
            aggiornaRisultatoModifica();
        });
        input.addEventListener('input', clamp);
        input.addEventListener('change', clamp);
    }
    var modalModifica = document.getElementById('modificaRecord');
    if (modalModifica) {
        modalModifica.addEventListener('show.bs.modal', function(e) {
            var btn = e.relatedTarget;
            if (btn && btn.classList && btn.classList.contains('btn-modifica-record')) {
                document.getElementById('modifica_record_post_id').value = btn.getAttribute('data-post-id') || '';
                document.getElementById('modifica_record_mese_anno').value = btn.getAttribute('data-mese-anno') || '';
                document.getElementById('modifica_mese_anno_display').value = btn.getAttribute('data-mese-anno-display') || '';
                document.getElementById('modifica_num_ist').value = btn.getAttribute('data-num-ist') || '0';
                document.getElementById('modifica_num_cre').value = btn.getAttribute('data-num-cre') || '0';
                document.getElementById('modifica_like').value = btn.getAttribute('data-like') || '';
                document.getElementById('modifica_commenti').value = btn.getAttribute('data-commenti') || '';
                document.getElementById('modifica_view').value = btn.getAttribute('data-view') || '';
                aggiornaRisultatoModifica();
            }
        });
    }
    setupNumStepperModifica('modifica_num_ist', 'modificaNumIstMinus', 'modificaNumIstPlus');
    setupNumStepperModifica('modifica_num_cre', 'modificaNumCreMinus', 'modificaNumCrePlus');
    var eliminaModal = document.getElementById('eliminaRecordModal');
    if (eliminaModal) {
        eliminaModal.addEventListener('show.bs.modal', function(e) {
            var btn = e.relatedTarget;
            if (btn && btn.classList && btn.classList.contains('btn-elimina-record')) {
                document.getElementById('elimina_record_post_id').value = btn.getAttribute('data-post-id') || '';
                document.getElementById('elimina_record_mese_anno').value = btn.getAttribute('data-mese-anno') || '';
                var risorsaEl = document.getElementById('eliminaRecordRisorsaNome');
                var meseEl = document.getElementById('eliminaRecordMeseAnno');
                if (risorsaEl) risorsaEl.textContent = btn.getAttribute('data-risorsa-nome') || '—';
                if (meseEl) meseEl.textContent = btn.getAttribute('data-mese-anno-display') || '';
            }
        });
    }
    (function clampSettingPunteggiInputs() {
        for (var i = 0; i < 6; i++) {
            ['ist', 'cre'].forEach(function(tipo) {
                var id = 'setting_punteggi_' + tipo + '_' + i;
                var el = document.getElementById(id);
                if (el) {
                    el.addEventListener('input', function() {
                        var v = parseInt(this.value, 10);
                        if (isNaN(v) || v < 0) this.value = '0';
                    });
                    el.addEventListener('change', function() {
                        var v = parseInt(this.value, 10);
                        if (isNaN(v) || v < 0) this.value = '0';
                    });
                }
            });
        }
    })();
    var modifIst = document.getElementById('modifica_num_ist');
    var modifCre = document.getElementById('modifica_num_cre');
    if (modifIst) { modifIst.addEventListener('input', aggiornaRisultatoModifica); modifIst.addEventListener('change', aggiornaRisultatoModifica); }
    if (modifCre) { modifCre.addEventListener('input', aggiornaRisultatoModifica); modifCre.addEventListener('change', aggiornaRisultatoModifica); }
    function isSoloNumeri(val) {
        if (val === '' || val === null || val === undefined) return true;
        return /^\d+$/.test(String(val).trim());
    }
    function validaFormNuovoRecord() {
        var errorEl = document.getElementById('nuovoRecordError');
        var msg = [];
        var socSpecId = document.getElementById('nuovo_record_soc_spec_id');
        var meseAnno = document.getElementById('nuovo_record_mese_anno');
        var numIst = document.getElementById('newSocSpecNumIst');
        var numCre = document.getElementById('newSocSpecNumCre');
        var like = document.getElementById('newSocSpecLike');
        var commenti = document.getElementById('newSocSpecCommenti');
        var view = document.getElementById('newSocSpecView');
        if (!socSpecId || !socSpecId.value || socSpecId.value === '') {
            msg.push('Seleziona un Social Specialist.');
        }
        if (!meseAnno || !meseAnno.value || meseAnno.value.trim() === '') {
            msg.push('Mese e anno sono obbligatori.');
        } else {
            var ma = meseAnno.value.replace(/\D/g, '');
            if (ma.length !== 6) {
                msg.push('Mese anno deve essere in formato MM/AAAA (es. 01/2026).');
            } else {
                var mm = parseInt(ma.slice(0, 2), 10);
                if (mm < 1 || mm > 12) msg.push('Il mese deve essere compreso tra 01 e 12.');
            }
        }
        if (numIst) {
            var v = parseInt(numIst.value, 10);
            if (isNaN(v) || v < 0 || v > 5) msg.push('Video istituzionali deve essere un numero tra 0 e 5.');
        }
        if (numCre) {
            var v = parseInt(numCre.value, 10);
            if (isNaN(v) || v < 0 || v > 5) msg.push('Video creativi deve essere un numero tra 0 e 5.');
        }
        if (like && like.value !== '' && !isSoloNumeri(like.value)) {
            msg.push('Like deve contenere solo numeri.');
        }
        if (commenti && commenti.value !== '' && !isSoloNumeri(commenti.value)) {
            msg.push('Commenti deve contenere solo numeri.');
        }
        if (view && view.value !== '' && !isSoloNumeri(view.value)) {
            msg.push('View deve contenere solo numeri.');
        }
        var opt = socSpecId && socSpecId.options[socSpecId.selectedIndex];
        if (opt && opt.value && meseAnno && meseAnno.value) {
            var dataMesi = (opt.getAttribute('data-mesi') || '').trim();
            var maVal = meseAnno.value.replace(/\D/g, '');
            if (dataMesi !== '' && maVal.length === 6) {
                var mesiArr = dataMesi.split(',').map(function(s) { return s.trim(); });
                if (mesiArr.indexOf(maVal) !== -1) {
                    msg.push('Questa risorsa ha già un record per questa data, modifica il record');
                }
            }
        }
        if (msg.length > 0 && errorEl) {
            errorEl.textContent = msg.join(' ');
            errorEl.classList.remove('d-none');
            return false;
        }
        if (errorEl) {
            errorEl.textContent = '';
            errorEl.classList.add('d-none');
        }
        return true;
    }
    var formNuovoRecord = document.getElementById('formNuovoRecord');
    if (formNuovoRecord) {
        formNuovoRecord.addEventListener('submit', function(e) {
            if (!validaFormNuovoRecord()) {
                e.preventDefault();
            }
        });
    }
})();
</script>

<?php get_footer( 'vuoto' ); ?>
