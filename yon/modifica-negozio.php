<?php
/*Template name: modifica negozio*/
?>
<?php get_header('vuoto');?>

<?php if ( ! is_user_logged_in() ) {
    get_template_part( 'pagina-riservata' );
    exit;
}

global $current_user;
$ruolo = $current_user->roles[0];

if ( $ruolo !== 'gestore' && $ruolo !== 'amministrazione' && $ruolo !== 'administrator' ) {
    ?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica negozio</strong></h1>
            </div>
            <div class="col-12 my-5">
                <p class="text-center text-danger h4">Accesso negato. Non hai i permessi necessari.</p>
            </div>
        </div>
    </div>
</div>
<?php
    get_footer( 'vuoto' );
    exit;
}

if ( ! isset( $_POST['modifica_negozio_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['modifica_negozio_nonce'] ) ), 'modifica_negozio_action' ) ) {
    wp_die( 'Operazione non autorizzata. Token di sicurezza mancante o non valido.' );
}

$negozio_id   = isset( $_POST['negozio_id'] ) ? absint( $_POST['negozio_id'] ) : 0;
$negozio_titolo = isset( $_POST['negozio_titolo'] ) ? sanitize_text_field( wp_unslash( $_POST['negozio_titolo'] ) ) : '';
$negozio_negTipologia = isset( $_POST['negozio_negTipologia'] ) ? sanitize_text_field( wp_unslash( $_POST['negozio_negTipologia'] ) ) : 'Negozio';
if ( $negozio_negTipologia !== 'Negozio' && $negozio_negTipologia !== 'Dipartimento' ) {
    $negozio_negTipologia = 'Negozio';
}
$negozio_negAziendaRif = isset( $_POST['negozio_negAziendaRif'] ) ? absint( $_POST['negozio_negAziendaRif'] ) : 0;
$negozio_negSalesmanagerRif = isset( $_POST['negozio_negSalesmanagerRif'] ) ? absint( $_POST['negozio_negSalesmanagerRif'] ) : 0;
$negozio_negIndirizzo = isset( $_POST['negozio_negIndirizzo'] ) ? sanitize_text_field( wp_unslash( $_POST['negozio_negIndirizzo'] ) ) : '';
$negozio_negCap = isset( $_POST['negozio_negCap'] ) ? sanitize_text_field( wp_unslash( $_POST['negozio_negCap'] ) ) : '';
if ( strlen( $negozio_negCap ) > 5 ) {
    $negozio_negCap = substr( $negozio_negCap, 0, 5 );
}
$negozio_negComune = isset( $_POST['negozio_negComune'] ) ? sanitize_text_field( wp_unslash( $_POST['negozio_negComune'] ) ) : '';
$negozio_negProvincia = isset( $_POST['negozio_negProvincia'] ) ? sanitize_text_field( wp_unslash( $_POST['negozio_negProvincia'] ) ) : '';
if ( strlen( $negozio_negProvincia ) > 3 ) {
    $negozio_negProvincia = substr( $negozio_negProvincia, 0, 3 );
}
$negozio_negTel = isset( $_POST['negozio_negTel'] ) ? sanitize_text_field( wp_unslash( $_POST['negozio_negTel'] ) ) : '';
$negozio_negEmail = isset( $_POST['negozio_negEmail'] ) ? sanitize_email( wp_unslash( $_POST['negozio_negEmail'] ) ) : '';
$negozio_negWhatsapp = isset( $_POST['negozio_negWhatsapp'] ) ? sanitize_text_field( wp_unslash( $_POST['negozio_negWhatsapp'] ) ) : '';
$negozio_negStoremanagerRif_raw = isset( $_POST['negozio_negStoremanagerRif'] ) && is_array( $_POST['negozio_negStoremanagerRif'] ) ? $_POST['negozio_negStoremanagerRif'] : array();
$negozio_negStoremanagerRif = implode( ',', array_filter( array_map( 'absint', $negozio_negStoremanagerRif_raw ) ) );
$negozio_negAgentiRif_raw = isset( $_POST['negozio_negAgentiRif'] ) && is_array( $_POST['negozio_negAgentiRif'] ) ? $_POST['negozio_negAgentiRif'] : array();
$negozio_negAgentiRif = implode( ',', array_filter( array_map( 'absint', $negozio_negAgentiRif_raw ) ) );

$redirect_after_save = isset( $_POST['redirect_after_save'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_after_save'] ) ) : '';

$post_obj = $negozio_id > 0 ? get_post( $negozio_id ) : null;

if ( ! $post_obj || $post_obj->post_type !== 'negozi' ) {
    ?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica negozio</strong></h1>
            </div>
            <div class="col-12 my-5">
                <p class="text-center text-danger h4">ID negozio non valido o negozio non trovato.</p>
            </div>
        </div>
    </div>
</div>
<?php
    get_footer( 'vuoto' );
    exit;
}

if ( $negozio_titolo === '' ) {
    ?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica negozio</strong></h1>
            </div>
            <div class="col-12 my-5">
                <p class="text-center text-danger h4">Inserire il nome del negozio.</p>
            </div>
        </div>
    </div>
</div>
<?php
    get_footer( 'vuoto' );
    exit;
}

$post_arr = array(
    'ID'         => $negozio_id,
    'post_title' => $negozio_titolo,
    'post_type'  => 'negozi',
);
$updated = wp_update_post( $post_arr );

if ( ! is_wp_error( $updated ) ) {
    update_post_meta( $negozio_id, 'negTipologia', $negozio_negTipologia );
    update_post_meta( $negozio_id, 'negAziendaRif', $negozio_negAziendaRif );
    update_post_meta( $negozio_id, 'negSalesmanagerRif', $negozio_negSalesmanagerRif );
    update_post_meta( $negozio_id, 'negIndirizzo', $negozio_negIndirizzo );
    update_post_meta( $negozio_id, 'negCap', $negozio_negCap );
    update_post_meta( $negozio_id, 'negComune', $negozio_negComune );
    update_post_meta( $negozio_id, 'negProvincia', $negozio_negProvincia );
    update_post_meta( $negozio_id, 'negTel', $negozio_negTel );
    update_post_meta( $negozio_id, 'negEmail', $negozio_negEmail );
    update_post_meta( $negozio_id, 'negWhatsapp', $negozio_negWhatsapp );
update_post_meta( $negozio_id, 'negStoremanagerRif', $negozio_negStoremanagerRif );
    update_post_meta( $negozio_id, 'negAgentiRif', $negozio_negAgentiRif );
    }
?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Modifica negozio</strong></h1>
            </div>
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                <?php
                if ( ! is_wp_error( $updated ) ) {
                    echo "<p class='text-center mb-5 h4'>Il negozio <span class='text-black font-600'>" . esc_html( $negozio_titolo ) . "</span> è stato aggiornato.</p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Errore: " . esc_html( $updated->get_error_message() ) . "</p>";
                }
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Reindirizzamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo esc_url( $redirect_after_save ? $redirect_after_save : home_url( '/elenco-negozi' ) ); ?>";
                        }, 2000);
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
<?php get_footer( 'vuoto' ); ?>
