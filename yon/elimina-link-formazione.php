<?php
/*Template name: elimina link formazione*/
?>
<?php get_header('vuoto');?>
    
<?php 

$formazId = $_GET['frm'];
$eliminaLink = $_GET['link'];
$the_queryFormazione = new WP_Query( array( 'post_type' => 'formazione', 'page_id' => $formazId) );
if ( $the_queryFormazione->have_posts() ) {
    while ( $the_queryFormazione->have_posts() ) {
        $the_queryFormazione->the_post();
        $formazLinkNome = get_post_meta($post->ID, 'formazLinkNome', true);
        $formazURLNome = get_post_meta($post->ID, 'formazURLNome', true);
        $formazLinkNomeArray = explode("|", $formazLinkNome);
        $formazURLNomeArray = explode("|", $formazURLNome);
    }
}
array_splice($formazLinkNomeArray, $eliminaLink, 1);
array_splice($formazURLNomeArray, $eliminaLink, 1);

$formazLinkNome = implode("|",$formazLinkNomeArray);
$formazURLNome = implode("|",$formazURLNomeArray);
?>
<div class="wrap">
    <div class="container">
        <div class="row">
            <div class="col-12 border-bottom mb-3">
                <h1 class="text-uppercase py-3 text-center mb-0 pt-4"><strong>Elimina un link da un'istanza di formazione</strong></h1>
            </div> 
            <div class="col-12 my-5">
                <?php
                $post_arr = array(
                    'ID'   => $formazId,
                    'post_status'  => 'publish',
                    'post_type' => 'formazione',
                    'meta_input'   => array(
                        'formazLinkNome' => $formazLinkNome,
                        'formazURLNome' => $formazURLNome
                        )
                    );        
                    $post_id = wp_update_post( $post_arr );
                    
                    if (!is_wp_error($post_id)) {
                        echo "<p class='text-center mb-5 h4'>Il link è stato eliminato</p>";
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
                            location.href = "<?php echo home_url(); ?>/vedi-formazione/?frm=<?php echo $formazId;?>";
                        }, 2000);
                    </script>
                </div>
            </div> 
        </div>
    </div>
</div>
<?php get_footer('vuoto');?>