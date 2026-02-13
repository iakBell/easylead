<?php
/*Template name: aggiungi prodotto listino*/
?>
<?php get_header('vuoto');?>
    
<?php 
// Security checks
if ( ! is_user_logged_in() ) {
    echo "<p class='text-center text-danger mb-5 h4'>Accesso negato. Effettua il login per continuare.</p>";
    exit;
}


// Validate and sanitize input data
$prodottoId = isset($_GET['prod']) ? intval($_GET['prod']) : 0;
$listinoId = isset($_GET['list']) ? intval($_GET['list']) : 0;
$prodottoEuro = isset($_POST['prodPrezzoEuro']) ? floatval($_POST['prodPrezzoEuro']) : 0.0;
$prodottoCent = isset($_POST['prodPrezzoCent']) ? intval($_POST['prodPrezzoCent']) : 0;

// CSRF Protection - check for nonce if provided
$nonce = isset($_GET['_wpnonce']) ? sanitize_text_field($_GET['_wpnonce']) : '';
if ($nonce && !wp_verify_nonce($nonce, 'add_product_to_listino_' . $prodottoId . '_' . $listinoId)) {
    echo "<p class='text-center text-danger mb-5 h4'>Token di sicurezza non valido.</p>";
    exit;
}

// Validate input ranges
if ($prodottoCent < 0 || $prodottoCent > 99) {
    $prodottoCent = 0;
}

// Check if required parameters are provided
if (!$prodottoId || !$listinoId) {
    echo "<p class='text-center text-danger mb-5 h4'>Parametri mancanti o non validi.</p>";
    exit;
}
// Verify that the product and listino exist
$prodotto_exists = get_post($prodottoId);
$listino_exists = get_post($listinoId);

if (!$prodotto_exists || $prodotto_exists->post_type !== 'prodotti') {
    echo "<p class='text-center text-danger mb-5 h4'>Prodotto non trovato o non valido.</p>";
    exit;
}

if (!$listino_exists || $listino_exists->post_type !== 'listini') {
    echo "<p class='text-center text-danger mb-5 h4'>Listino non trovato o non valido.</p>";
    exit;
}

// Get listino data
$the_queryListino = new WP_Query( array( 'post_type' => 'listini','page_id' => $listinoId) );
// Initialize variables
$listinoElencoProd = '';
$listinoElencoProdEuro = '';
$listinoElencoProdCent = '';

if ( $the_queryListino->have_posts() ) {
    while ( $the_queryListino->have_posts() ) {
        $the_queryListino->the_post();
        $listinoElencoProd = get_post_meta($post->ID, 'listinoElencoProd', true);
        $listinoElencoProdEuro = get_post_meta($post->ID, 'listinoElencoProdEuro', true);
        $listinoElencoProdCent = get_post_meta($post->ID, 'listinoElencoProdCent', true);
    }
    wp_reset_postdata();
}

// Check if product is already in the listino
$existingProducts = $listinoElencoProd ? explode(',', $listinoElencoProd) : array();
if (in_array($prodottoId, $existingProducts)) {
    echo "<p class='text-center text-warning mb-5 h4'>Il prodotto è già presente in questo listino.</p>";
    echo "<script>setTimeout(function() { location.href = '".home_url()."/listino/?lstn=" . esc_js($listinoId) . "'; }, 2500);</script>";
    exit;
}

// Add product to listino
if ($listinoElencoProd && $listinoElencoProd != "") {
    $listinoElencoProd .= "," . $prodottoId;
    $listinoElencoProdEuro .= "," . $prodottoEuro;
    $listinoElencoProdCent .= "," . $prodottoCent;
} else {
    $listinoElencoProd = $prodottoId;
    $listinoElencoProdEuro = $prodottoEuro;
    $listinoElencoProdCent = $prodottoCent;
}
?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Aggiungi un prodotto a un listino</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                // Update the listino with the new product
                $post_arrListino = array(
                    'ID' => $listinoId,
                    'post_status' => 'publish',
                    'post_type' => 'listini',
                    'meta_input' => array(
                        'listinoElencoProd' => $listinoElencoProd,
                        'listinoElencoProdEuro' => $listinoElencoProdEuro,
                        'listinoElencoProdCent' => $listinoElencoProdCent,
                    )
                );
                
                $post_idListino = wp_update_post($post_arrListino);
                
                if (!is_wp_error($post_idListino)) {
                    $prodotto_nome = get_the_title($prodottoId);
                    $listino_nome = get_the_title($listinoId);
                    echo "<p class='text-center mb-5 h4 text-success'>Il prodotto <strong>" . esc_html($prodotto_nome) . "</strong> è stato aggiunto al listino <strong>" . esc_html($listino_nome) . "</strong></p>";
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Errore durante l'aggiornamento del listino:<br>";
                    echo esc_html($post_idListino->get_error_message());
                    echo "</p>";
                }
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/listino/?lstn=<?php echo esc_js($listinoId); ?>";
                        }, 2500);
                    </script>
                </div>

    
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>