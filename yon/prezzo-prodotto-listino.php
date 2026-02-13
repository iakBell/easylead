<?php
/*Template name: prezzo prodotto listino*/
?>
<?php get_header('vuoto');?>
    
<?php 

$prodottoId = $_POST['prodId'];
$listinoId = $_POST['listId'];
$prodottoEuro = $_POST['prodPrezzoEuro'];
$prodottoCent = $_POST['prodPrezzoCent'];
if (!$prodottoEuro || $prodottoEuro=="") {
    $prodottoEuro="0";
}
if ($prodottoCent<10) {
    // echo "---------------------minore di 10<br>";
    $prodottoCent = $prodottoCent*10;
} 
if ($prodottoCent==0) {
    // echo "---------------------minore di 10<br>";
    $prodottoCent = "00";
} 
// echo "------------------------------------$prodottoCent<br>";
// echo "------------------------------------ $prodottoId - $listinoId - $prodottoEuro - $prodottoCent<br>";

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
// echo "------------------------------------id: $listinoElencoProd - €: $listinoElencoProdEuro -cent: $listinoElencoProdCent<br>";
// individuare l'id del prod nell'array prodotti del listino
$listinoElencoProdArray = explode(",",$listinoElencoProd);
$tot = count($listinoElencoProdArray);
// echo "----------------------------------- tot: $tot<br>";
// con un ciclo intercetto l'indice del prodotto
$prodIndex=0;
for ($p=0;$p<$tot;$p++) {
    if ($listinoElencoProdArray[$p]==$prodottoId) {
        $prodIndex=$p;
        break;
    }
}
unset($p);
// echo "----------------------------------- index: $prodIndex<br>";
// ora cambio euro e cent negli array dei prezzi e poi li implodo in stringhe
$listinoElencoProdEuroArray = explode (",",$listinoElencoProdEuro);
// echo "--------------------------------prima: $listinoElencoProdEuroArray[$prodIndex]";
$listinoElencoProdEuroArray[$prodIndex] = $prodottoEuro;
// echo "--------------------------------dopo: $listinoElencoProdEuroArray[$prodIndex]";
// echo "----------------------------------- prod Euro: $listinoElencoProdEuroArray[$prodIndex]<br>";
// echo var_dump ($listinoElencoProdEuroArray);
// echo "STOP DUMP_VAR<br>";

$nuoviEuro = implode(",",$listinoElencoProdEuroArray);
// echo "----------------------------------- nuovi Euro: $nuoviEuro<br>";

$listinoElencoProdCentArray = explode (",",$listinoElencoProdCent);
$listinoElencoProdCentArray[$prodIndex] = $prodottoCent;
// echo "----------------------------------- prod Cent: $listinoElencoProdCentArray[$prodIndex]<br>";
$nuoviCent = implode(",",$listinoElencoProdCentArray);

?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Cambia prezzo a un prodotto in listino</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                $post_arr = array(
                    'ID'   => $listinoId,
                    'post_status'  => 'publish',
                    'post_type' => 'listini',
                    'meta_input'   => array(
                        'listinoElencoProdEuro' => $nuoviEuro,
                        'listinoElencoProdCent' => $nuoviCent,
                        )
                    );        
                    $post_id = wp_update_post( $post_arr );
                    
                    if (!is_wp_error($post_id)) {
                        echo "<p class='text-center mb-5 h4'>Il prezzo del prodotto $prodottoId è stato modificato nel listino $listinoId</p>";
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