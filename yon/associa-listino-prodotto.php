<?php
/*Template name: associa listino prodotto*/
?>
<?php get_header('vuoto');?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->user_email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Associa prodotto a listino</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                                
                <?php 
                // Verifica nonce per sicurezza CSRF
                if (!isset($_POST['_wpnonce_associa_listino_prodotto']) || !wp_verify_nonce($_POST['_wpnonce_associa_listino_prodotto'], 'associa_listino_prodotto')) {
                    echo "<p class='text-center text-danger mb-5 h4'>Errore di sicurezza: richiesta non valida</p>";
                } else {
                    // Validazione e sanitizzazione input
                    $prodottoId = isset($_POST['prodottoId']) ? intval($_POST['prodottoId']) : 0;
                    $nuovoListAss = isset($_POST['nuovoListAss']) ? intval($_POST['nuovoListAss']) : 0;

                    // Verifica esistenza dei post
                    if (!$prodottoId || !$nuovoListAss || !get_post($prodottoId) || !get_post($nuovoListAss)) {
                        echo "<p class='text-center text-danger mb-5 h4'>ID non validi o post non esistenti</p>";
                    } else {
                        // Verifica che il prodotto sia di tipo 'prodotti' e il listino di tipo 'listini'
                        $prodotto_post = get_post($prodottoId);
                        $listino_post = get_post($nuovoListAss);
                        
                        if ($prodotto_post->post_type !== 'prodotti' || $listino_post->post_type !== 'listini') {
                            echo "<p class='text-center text-danger mb-5 h4'>Tipo di post non valido</p>";
                        } else {
                            // Ottieni i meta del listino
                            $listinoElencoProd = get_post_meta($nuovoListAss, 'listinoElencoProd', true);
                            $listinoElencoProdEuro = get_post_meta($nuovoListAss, 'listinoElencoProdEuro', true);
                            $listinoElencoProdCent = get_post_meta($nuovoListAss, 'listinoElencoProdCent', true);

                            // Verifica se il prodotto è già associato al listino
                            if ($listinoElencoProd && strpos($listinoElencoProd, $prodottoId) !== false) {
                                echo "<p class='text-center text-warning mb-5 h4'>Prodotto già associato a questo listino</p>";
                            } else {
                                // Prepara i nuovi valori
                                if ($listinoElencoProd && $listinoElencoProd != "") {
                                    $nuovolistinoElencoProd = $listinoElencoProd . "," . $prodottoId;
                                    $nuovolistinoElencoProdEuro = $listinoElencoProdEuro . ",0";
                                    $nuovolistinoElencoProdCent = $listinoElencoProdCent . ",00";
                                } else {
                                    $nuovolistinoElencoProd = $prodottoId;
                                    $nuovolistinoElencoProdEuro = "0";
                                    $nuovolistinoElencoProdCent = "00";
                                }
                                
                                // Aggiorna il listino
                                $post_arrList = array(
                                    'ID' => $nuovoListAss,
                                    'post_status' => 'publish',
                                    'post_type' => 'listini',
                                    'post_author' => get_current_user_id(),
                                    'meta_input' => array(
                                        'listinoElencoProd' => $nuovolistinoElencoProd,
                                        'listinoElencoProdEuro' => $nuovolistinoElencoProdEuro,
                                        'listinoElencoProdCent' => $nuovolistinoElencoProdCent,
                                    )
                                );
                                
                                $post_idList = wp_update_post($post_arrList);
                                
                                if (is_wp_error($post_idList)) {
                                    echo "<p class='text-center text-danger mb-5 h4'>Errore durante l'aggiornamento:<br>";
                                    echo esc_html($post_idList->get_error_message());
                                    echo "</p>";
                                } else {
                                    echo "<p class='text-center text-success mb-5 h4'>Prodotto associato al listino con successo</p>";
                                }
                            }
                        }
                    }
                }
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "<?php echo home_url(); ?>/prodotto/?prd=<?php echo $prodottoId;?>";
                        }, 3000);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>

<?php } else {  
    get_template_part('pagina-riservata');
} ?>

<?php get_footer('vuoto');?>