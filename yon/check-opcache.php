<?php
/**
 * Script di verifica e reset OPcache.
 * Caricalo nella root del tema (stessa cartella di function.php), poi apri nel browser:
 *   https://tuosito.it/wp-content/themes/yon/check-opcache.php
 * Dopo aver verificato/azzerato la cache, ELIMINA QUESTO FILE per sicurezza.
 */

// Solo se sei loggato come admin (adatta l'URL se il tema è in un path diverso)
$load = dirname( __FILE__ ) . '/../../../wp-load.php';
if ( ! file_exists( $load ) ) {
    $load = dirname( __FILE__ ) . '/../../wp-load.php';
}
if ( file_exists( $load ) ) {
    require_once $load;
    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( 'Accesso non autorizzato.' );
    }
} else {
    die( 'wp-load.php non trovato. Posiziona questo file nella cartella del tema.' );
}

header( 'Content-Type: text/html; charset=utf-8' );
echo '<h1>Verifica OPcache</h1>';

if ( ! function_exists( 'opcache_get_status' ) ) {
    echo '<p><strong>OPcache non è abilitato</strong> su questo server. Le modifiche a function.php non sono cachate da OPcache.</p>';
    echo '<p>Se le modifiche non si vedono comunque, controlla: tema attivo (Aspetto → Temi), path del tema, o altri livelli di cache (plugin, server).</p>';
    echo '<p><a href="' . esc_url( admin_url() ) . '">Torna alla Dashboard</a></p>';
    return;
}

$status = opcache_get_status( false );
if ( ! $status ) {
    echo '<p>OPcache è presente ma non attivo o senza status.</p>';
    echo '<p><a href="' . esc_url( admin_url() ) . '">Torna alla Dashboard</a></p>';
    return;
}

echo '<p><strong>OPcache è attivo.</strong> I file PHP (incluso function.php) possono essere serviti dalla cache.</p>';
echo '<h2>Statistiche</h2><ul>';
echo '<li>File in cache: ' . ( isset( $status['opcache_statistics']['num_cached_scripts'] ) ? (int) $status['opcache_statistics']['num_cached_scripts'] : 'n/d' ) . '</li>';
echo '<li>Hit rate: ' . ( isset( $status['opcache_statistics']['opcache_hit_rate'] ) ? round( $status['opcache_statistics']['opcache_hit_rate'], 1 ) : 'n/d' ) . '%</li>';
echo '</ul>';

$func_file = dirname( __FILE__ ) . '/function.php';
$func_cached = false;
if ( ! empty( $status['scripts'] ) && isset( $status['scripts'][ $func_file ] ) ) {
    $func_cached = true;
}
echo '<p>File <code>function.php</code> del tema: ' . ( $func_cached ? '<strong>risulta in cache</strong>.' : 'non trovato nell’elenco cache (path potrebbe essere diverso).' ) . '</p>';

if ( function_exists( 'opcache_reset' ) ) {
    if ( isset( $_GET['reset'] ) && $_GET['reset'] === '1' ) {
        opcache_reset();
        echo '<p style="color:green;"><strong>OPcache azzerata.</strong> Ricarica il pannello WordPress (e questa pagina con check_functions=1) per vedere le modifiche.</p>';
        echo '<p><a href="?' . esc_attr( http_build_query( array( 'reset' => '0' ) ) ) . '">Aggiorna senza riscrivere cache</a></p>';
    } else {
        echo '<p><a href="?' . esc_attr( http_build_query( array( 'reset' => '1' ) ) ) . '" style="display:inline-block; padding:8px 16px; background:#2271b1; color:#fff; text-decoration:none; border-radius:4px;">Azzera OPcache ora</a></p>';
    }
} else {
    echo '<p>opcache_reset() non disponibile. Prova a riavviare PHP-FPM o il servizio web dal pannello di hosting.</p>';
}

echo '<p><a href="' . esc_url( admin_url( 'index.php?check_functions=1' ) ) . '">Vai alla Dashboard con check_functions=1</a></p>';
echo '<p><strong>Dopo aver finito, elimina questo file (check-opcache.php) dal server.</strong></p>';
