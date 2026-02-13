<?php
/*Template name: dissocia listino prodotto*/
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
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Dissocia listino</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <p class="text-center h4"><strong>Esito:</strong></p>
                                
                <?php 
                // Verifica nonce per sicurezza CSRF
                if (!isset($_POST['_wpnonce_dissocia_listino_prodotto']) || !wp_verify_nonce($_POST['_wpnonce_dissocia_listino_prodotto'], 'dissocia_listino_prodotto')) {
                    echo "<p class='text-center text-danger mb-5 h4'>Errore di sicurezza: richiesta non valida</p>";
                } else {
                    // Validazione e sanitizzazione input
                    $prodottoId = isset($_POST['prodottoID']) ? intval($_POST['prodottoID']) : 0;
                    $listinoID = isset($_POST['listinoID']) ? intval($_POST['listinoID']) : 0;

                // Verifica esistenza dei post
                if (!$prodottoId || !$listinoID || 
                    !get_post($prodottoId) || !get_post($listinoID)) {
                    echo "<p class='text-center text-danger mb-5 h4'>ID non validi o post non esistenti</p>";
                } else {
                    // Ottieni i meta del listino
                    $listinoElencoProd = get_post_meta($listinoID, 'listinoElencoProd', true);
                    $listinoElencoProdEuro = get_post_meta($listinoID, 'listinoElencoProdEuro', true);
                    $listinoElencoProdCent = get_post_meta($listinoID, 'listinoElencoProdCent', true);

                    // Converti in array e rimuovi il prodotto
                    $prodArray = explode(",", $listinoElencoProd);
                    $euroArray = explode(",", $listinoElencoProdEuro);
                    $centArray = explode(",", $listinoElencoProdCent);

                    $key = array_search($prodottoId, $prodArray);
                    if ($key !== false) {
                        unset($prodArray[$key]);
                        unset($euroArray[$key]);
                        unset($centArray[$key]);

                        // Ricrea gli array con indici sequenziali
                        $prodArray = array_values($prodArray);
                        $euroArray = array_values($euroArray);
                        $centArray = array_values($centArray);

                        // Aggiorna il post
                        $post_arrList = array(
                            'ID' => $listinoID,
                            'post_status' => 'publish',
                            'post_type' => 'listini',
                            'post_author' => get_current_user_id(),
                            'meta_input' => array(
                                'listinoElencoProd' => implode(",", $prodArray),
                                'listinoElencoProdEuro' => implode(",", $euroArray),
                                'listinoElencoProdCent' => implode(",", $centArray),
                            )
                        );
                        
                        $post_idList = wp_update_post($post_arrList);
                        
                        if (is_wp_error($post_idList)) {
                            echo "<p class='text-center text-danger mb-5 h4'>Errore durante l'aggiornamento:<br>";
                            echo $post_idList->get_error_message();
                            echo "</p>";
                        } else {
                            echo "<p class='text-center text-success mb-5 h4'>Listino dissociato con successo</p>";
                        }
                    } else {
                        echo "<p class='text-center text-warning mb-5 h4'>Prodotto non trovato nel listino</p>";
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
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>

<?php } else { ?>
    <div class="wrap">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h3 class="text-center">Pagina riservata</h3>
                    <p class="text-center py-5"><a href="<?php echo home_url(); ?>/wp-login.php" class="btn-brand text-uppercase">ACCEDI</a></p>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<?php get_footer('vuoto');?>