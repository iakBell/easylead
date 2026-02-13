<?php
/*Template name: dissocia listino prodotto*/
?>
<?php get_header('vuoto');?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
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
                $prodottoId = $_POST['prodottoID'];
                $listinoID = $_POST['listinoID'];

                // PREPARO PRODOTTO
                // $the_queryProdotto = new WP_Query( array( 'post_type' => 'prodotti', 'page_id' => $prodottoId) );
                // if ( $the_queryProdotto->have_posts() ) {
                //     while ( $the_queryProdotto->have_posts() ) {
                //         $the_queryProdotto->the_post();
                //         $prodListino = get_post_meta($post->ID, 'prodListino', true);
                //         $prodListinoArray = explode(",",$prodListino);
                //         $prodListinoArrayArrayTot = count($prodListinoArray);
                //         for ($ls=0;$ls<$prodListinoArrayArrayTot;$ls++) {
                //             if ($prodListinoArray[$ls]==$listinoID) {
                //                 array_splice($prodListinoArray, $ls, 1);                                
                //                 break;
                //             }
                //         }
                //         unset($ls);
                //         $nuovoProdListino = implode(",",$prodListinoArray);
                //     }
                // }
                // echo "nuovoProdListino: $nuovoProdListino<br>";
                // PREPARO LISTINO 
                $the_queryListino = new WP_Query( array( 'post_type' => 'listini', 'page_id' => $listinoID) );
                if ( $the_queryListino->have_posts() ) {
                    while ( $the_queryListino->have_posts() ) {
                        $the_queryListino->the_post();
                        $listinoElencoProd = get_post_meta($post->ID, 'listinoElencoProd', true);
                        $listinoElencoProdArray = explode(",",$listinoElencoProd);
                        $listinoElencoProdArrayTot = count($listinoElencoProdArray);
                        $listinoElencoProdEuro = get_post_meta($post->ID, 'listinoElencoProdEuro', true);
                        $listinoElencoProdEuroArray = explode(",",$listinoElencoProdEuro);
                        $listinoElencoProdCent = get_post_meta($post->ID, 'listinoElencoProdCent', true);
                        $listinoElencoProdCentArray = explode(",",$listinoElencoProdCent);
                        for ($ls=0;$ls<$listinoElencoProdArrayTot;$ls++) {
                            if ($listinoElencoProdArray[$ls]==$prodottoId) {
                                array_splice($listinoElencoProdArray, $ls, 1);
                                array_splice($listinoElencoProdEuroArray, $ls, 1);
                                array_splice($listinoElencoProdCentArray, $ls, 1);
                                break;
                            }
                        }
                        unset($ls);
                        $nuovolistinoElencoProd = implode(",",$listinoElencoProdArray);
                        $nuovolistinoElencoProdEuro = implode(",",$listinoElencoProdEuroArray);
                        $nuovolistinoElencoProdCent = implode(",",$listinoElencoProdCentArray);
                    }
                }
                // echo "nuovolistinoElencoProd: $nuovolistinoElencoProd<br>";
                // echo "nuovolistinoElencoProdEuro: $nuovolistinoElencoProdEuro<br>";
                // echo "nuovolistinoElencoProdCent: $nuovolistinoElencoProdCent<br>";
                
                if ($prodottoId && $prodottoId !="" && $listinoID && $listinoID !="") {
                    $post_arrList = array(
                        'ID' => $listinoID,
                        'post_status'  => 'publish',
                        'post_type' => 'listini',
                        'post_author'  => get_current_user_id(),
                        'meta_input'   => array(
                            'listinoElencoProd' => $nuovolistinoElencoProd,
                            'listinoElencoProdEuro' => $nuovolistinoElencoProdEuro,
                            'listinoElencoProdCent' => $nuovolistinoElencoProdCent,
                    )
                    );
                    $post_idList = wp_update_post( $post_arrList );
                    
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>LISTINO NON DISSOCIATO</p>";
                }
                if (!is_wp_error($post_id)) {
                } else {
                    echo "<p class='text-center text-danger mb-5 h4'>Descrizione dell'errore:<br>";
                    echo $post_id->get_error_message();
                    echo "</p>";
                }
                ?>
                <div class="d-flex justify-content-center align-items-center flex-column">
                    <i id="gear" class="ph-fill ph-gear-six font-60 text-rosso"></i>
                    <p class="text-center mt-3">Aggiornamento in corso...</p>
                    <script>
                        setTimeout(function() {
                            location.href = "/prodotto/?prd=<?php echo $prodottoId;?>";
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>

<?php } else { ?>
    <div class="wrap">
        <div class="contaier">
            <div class="row">
                <div class="col-12 text-center">
                    <h3 class="text-center">Pagina riservata</h3>
                    <p class="text-center py-5"><a href="/wp-login.php" class="btn-brand text-uppercase">ACCEDI</a></p>
                </div>
            </div>
        </div>
    </div>
<?php } ?>

<?php get_footer('vuoto');?>