<?php
/*Template name: togli prodotto listino*/
?>
<?php get_header('vuoto');?>
    
<?php 

$prodottoId = $_GET['prod'];
$listinoId = $_GET['list'];
// recupero prodotto
$the_queryProdotti = new WP_Query( array( 'post_type' => 'prodotti','page_id' => $prodottoId) );
if ( $the_queryProdotti->have_posts() ) {
    while ( $the_queryProdotti->have_posts() ) {
        $the_queryProdotti->the_post();
        $prodottoTit = get_the_title();
        $prodListino = get_post_meta($post->ID, 'prodListino', true);
        $prodListinoArray = explode(",",$prodListino);
        $prodListinoArrayTot = count($prodListinoArray);
    }
}
// cerco l'id listino e elimino
for ($l=0;$l<$prodListinoArrayTot;$l++) {
    if ($prodListinoArray[$l] == $listinoId) {
        array_splice($prodListinoArray, $l, 1);
        break;
    }
}
$prodListino = implode(",",$prodListinoArray);
echo "elenco listini di $prodottoTit: $prodListino ";
// ora tolgo il prod e il suo prezzoEuro e prezzoCent dal listino
// carico listino
$the_queryListino = new WP_Query( array( 'post_type' => 'listini','page_id' => $listinoId) );
if ( $the_queryListino->have_posts() ) {
    while ( $the_queryListino->have_posts() ) {
        $the_queryListino->the_post();
        $listinoElencoProd = get_post_meta($post->ID, 'listinoElencoProd', true);
        $listinoElencoProdEuro = get_post_meta($post->ID, 'listinoElencoProdEuro', true);
        $listinoElencoProdCent = get_post_meta($post->ID, 'listinoElencoProdCent', true);
    }
}
// individuare l'id del prod nell'array prodotti del listino
$listinoElencoProdArray = explode(",",$listinoElencoProd);
$listinoElencoProdEuroArray = explode(",",$listinoElencoProdEuro);
$listinoElencoProdCentArray = explode(",",$listinoElencoProdCent);
$tot = count($listinoElencoProdArray);
// con un ciclo intercetto l'indice del prodotto
for ($p=0;$p<$tot;$p++) {
    if ($listinoElencoProdArray[$p]==$prodottoId) {
        array_splice($listinoElencoProdArray, $p, 1);
        array_splice($listinoElencoProdEuroArray, $p, 1);
        array_splice($listinoElencoProdCentArray, $p, 1);
        break;
    }
}
$prodotti = implode(",",$listinoElencoProdArray);
$euro = implode(",",$listinoElencoProdEuroArray);
$cent = implode(",",$listinoElencoProdCentArray);
?>
<div class="wrap" style="margin-left:4.5rem">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Elimina un prodotto da un listino</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                $post_arr = array(
                    'ID'   => $prodottoId,
                    'post_status'  => 'publish',
                    'post_type' => 'prodotti',
                    'meta_input'   => array(
                        'prodListino' => $prodListino
                        )
                    );        
                    $post_id = wp_update_post( $post_arr );
                    if (!is_wp_error($post_id)) {
                        echo "<p class='text-center mb-5 h4'>Il prodotto $prodottoTit è stato eliminato dal listino $listinoId</p>";
                        $post_arrListino = array(
                            'ID'   => $listinoId,
                            'post_status'  => 'publish',
                            'post_type' => 'listini',
                            'meta_input'   => array(
                                'listinoElencoProd' => $prodotti,
                                'listinoElencoProdEuro' => $euro,
                                'listinoElencoProdCent' => $cent,
                                )
                            );        
                            $post_idListino = wp_update_post( $post_arrListino );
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
                            location.href = "<?php echo home_url(); ?>/listino/?lstn=<?php echo $listinoId;?>";
                        }, 2500);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>