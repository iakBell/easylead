<?php
/*Template name: kanban preventivi*/
?>
<?php get_header();?>

<?php if ( is_user_logged_in() ) {
    global $current_user;
    $my_user = $current_user->user_login;
    $my_user_email = $current_user->email;
    $my_user_id = $current_user->ID;
    $ruolo = $current_user->roles[0];
?>

    
<!-- PREPARO LISTA STATI -->
<?php 
$nomeStati = ['Bozza','Inviato','Revisione','Accettato','Rifiutato'];
$bgColStati = ['#b9deff','#0047B2','#ff892e','#61bb2d','#bb2d3b'];
$TxtColStati = ['#3c434a','#ffffff','#ffffff','#ffffff','#ffffff'];
?>

<!-- CREO COLONNE IN BASE ALLA LISTA STATI -->
<div class="wrap h-100 pt-0 pt-md-4 position-relative" style="background-color:#FAFAFA;margin-left:4.5rem">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 d-flex justify-content-start align-items-center py-3">
                <h1 class="mb-0"><strong>Preventivi</strong></h1>
                <?php if ($ruolo == "gestore" || $ruolo == "amministrazione") { ?>
                    <a href="<?php echo home_url(); ?>/elenco-preventivi" class="ms-auto btn btn-brand"><i class="ph-fill ph-grid-nine h3"></i></a>
                <?php } ?>
            </div>
            <div class="col-12">
                <div class="planciaStati overflow-auto h-100 d-flex align-items-start justify-content-start" style="white-space:nowrap">
                    <?php 
                    for ($x = 0; $x < 5; $x++) { ?>
                            <div class="stato d-inline-block bg-light h-100">
                                <div class="py-3 text-center text-uppercase mb-0 h5 font-600 sticky-top shadow" style="background-color:<?php echo $bgColStati[$x];?>;color:<?php echo $TxtColStati[$x];?>;border-radius:1rem 1rem 0 0"><?php echo $nomeStati[$x];?></div>
                                <div class="py-2 mb-1 h-100 bg-grigioCc">
                                    <?php
                                    $the_query = new WP_Query( array('post_type' => 'preventivi', 'meta_query' => array( array( 'key' => 'prevStato', 'value' => $nomeStati[$x], 'compare' => '=', ), array( 'key' => 'prevAutore', 'value' => $my_user_id ),), ) );
                                    if ( $the_query->have_posts() ) {
                                        $indicePrev = 1;
                                        while ( $the_query->have_posts() ) {
                                            $the_query->the_post();
                                            $titolo = get_the_title();
                                            $idPrev = get_the_ID();
                                            $prevTitolo = get_post_meta($post->ID, 'prevTitolo', true);
                                            $prevAutore = get_post_meta($post->ID, 'prevAutore', true);
                                            $prevEmitt = get_post_meta($post->ID, 'prevEmitt', true);
                                            $prevKli = get_post_meta($post->ID, 'prevKli', true);
                                            $prevNumero = get_post_meta($post->ID, 'prevNumero', true);
                                            $prevAnno = get_post_meta($post->ID, 'prevAnno', true);
                                            $prevData = get_post_meta($post->ID, 'prevData', true);
                                            // recupera nome kliente
                                            $the_queryklienti = new WP_Query( array( 'post_type' => 'klienti', 'page_id' => $prevKli) );
                                            if ( $the_queryklienti->have_posts() ) {
                                                while ( $the_queryklienti->have_posts() ) {
                                                    $the_queryklienti->the_post();
                                                    $kliNome = get_post_meta($post->ID, 'kliNome', true);
                                                    $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
                                                }
                                            }
                                            // recupera nome emittente
                                            $the_queryEmittenti = new WP_Query( array( 'post_type' => 'emittenti', 'page_id' => $prevEmitt) );
                                            if ( $the_queryEmittenti->have_posts() ) {
                                                while ( $the_queryEmittenti->have_posts() ) {
                                                    $the_queryEmittenti->the_post();
                                                    $emittNome = get_post_meta($post->ID, 'emittNome', true);
                                                }
                                            }
                                            ?>
                                            <div class="singolo-prev bg-white rounded-4 shadow mb-3 px-3 py-4 position-relative mx-2">
                                                <a href="<?php echo home_url(); ?>/configura-preventivo?prev=<?php echo $idPrev;?>" class="bottoncino-brand position-absolute bottom-0 end-0 me-2 mb-2"><i class="ph-bold ph-pencil"></i></a>
                                                <p class="titoloPrev mb-1 pb-1 font-16 text-black mt-1 border-bottom" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;"><strong class="text-black"><?php echo $prevTitolo;?></strong></p>
                                                <p class='mb-1 pb-2 text-black'>N. <strong><?php echo $idPrev."/".$prevAnno;?></strong> <em>del <?php echo $prevData."</em><br><strong>".$emittNome."</strong>";?></p>
                                                <p class='font-14 mb-1'>Cliente: <strong class="text-black"><?php echo $kliNome." ".$kliCognome;?></strong></p>
                                            </div>
                                            
                                            <?php wp_reset_postdata();
                                        }
                                    } else {
                                        // esc_html_e( 'Nessun lead presente' );
                                    }
                                    wp_reset_postdata();
                                    ?>
                                </div>
                            </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php } else { 
    get_template_part('pagina-riservata');
 } ?>



<?php get_footer('vuoto');?>