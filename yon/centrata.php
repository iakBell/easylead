<?php
/*Template name: centrata*/
?>
<?php get_header();?>

<?php if (have_posts()): while (have_posts()): the_post();
	//banner iniziali e finali
	$testata_pagina = get_post_meta(get_the_ID(), 'testata_pagina', true);//fasce precont
	$testata_paginaArray = explode(",", $testata_pagina);
	$pie_pagina = get_post_meta(get_the_ID(), 'pie_pagina', true);//fasce postcont
	$pie_paginaArray = explode(",", $pie_pagina);
	//personalizzazione testata
	$testata_s_n = get_post_meta(get_the_ID(), 'testata_s_n', true);
	$wrapClass = get_post_meta(get_the_ID(), 'wrapClass', true);
	$wrapColore = get_post_meta(get_the_ID(), 'wrapColore', true);
	$wrapImg = get_post_meta(get_the_ID(), 'wrapImg', true);
	$containerLarg = get_post_meta(get_the_ID(), 'containerLarg', true);
	$titoloClass = get_post_meta(get_the_ID(), 'titoloClass', true);
	$sottotitoloClass = get_post_meta(get_the_ID(), 'sottotitoloClass', true);
	$sottotitoloTesto = get_post_meta(get_the_ID(), 'sottotitoloTesto', true);
	$fraseClass = get_post_meta(get_the_ID(), 'fraseClass', true);
	$fraseTesto = get_post_meta(get_the_ID(), 'fraseTesto', true);

	// $sottotitolo = get_post_meta(get_the_ID(), 'sottotitolo', true);
	// $nota_sotto_titolo = get_post_meta(get_the_ID(), 'nota_sotto_titolo', true);
	// $testata_sfondo = get_post_meta(get_the_ID(), 'testata_sfondo', true);
	// $testata_img = get_post_meta(get_the_ID(), 'testata_img', true);
	// $sottotitolo_testo = get_post_meta(get_the_ID(), 'sottotitolo_testo', true);
	// $colore_box = get_post_meta(get_the_ID(), 'colore_box', true);
		//echo $cit_img;
		//echo $testata_pagina;
		//echo $pie_pagina;
?>
<?php if (has_post_thumbnail()) {
		$image_url = wp_get_attachment_image_src(get_post_thumbnail_id(), 'full');
		$bg = $image_url[0];
		// echo $bg;
}?>

<!-- INIZIO FASCE PRIMA DEL CONTENUTO-->
<?php
if ($testata_pagina != "") {
    echo '<div id="wrap-fasce-precont">';

    $tot = count($testata_paginaArray);
    for ($i = 1; $i <= $tot; $i++) {
        $num_ID = $i - 1;
        $id_fasce = $testata_paginaArray[$num_ID];
        //echo $id_fasce;
        $the_queryCT = new WP_Query(array('name' => $id_fasce, 'post_type' => 'precont'));
        if ($the_queryCT->have_posts()):
            while ($the_queryCT->have_posts()): $the_queryCT->the_post();?>
				<div class="wrap-fascia-precont wrap-fascia-precont-<?php echo $id_fasce; ?> wrap-fascia-precont-<?php echo $i; ?>">

						<a id="<?php echo $id_fasce; ?>"></a>

								<?php the_content();?>

				</div>
				<?php endwhile;
        else: ?>
			<p class="invisible"><small>Preferenze: ID contenuti non impostati</small></p>
		<?php endif;
        wp_reset_postdata();
    }?>
</div><!-- #wrap-fasce-->
<?php }?>
<!-- FINE FASCE PRIMA DEL CONTENUTO -->

<a id="inizio_contenuti"></a>
<div id="content-page" class="pt-4 moleskine-style-center mx-2">
		
		<!-- INIZIO SISTEMA PER PERSONALIZZARE TESTATA E TITOLO -->
		<?php if( $testata_s_n !="n") {?>
		<div class="wrapper-titolo <?php echo $wrapClass;?>" style="background-image:url(/wp-content/uploads/<?php echo $wrapImg; ?>);background-size: cover;background-color:<?php echo $wrapColore;?>;background-position:center;">
			<?php if( $containerLarg=="s") {?>
				<div class="container">
			<?php } else {?>
				<div class="container-fluid">
			<?php } ?>
				<div class="row">
					<h1 class="col-12 text-center <?php echo $titoloClass;?> titolo-pagina text-uppercase text-center"><?php the_title();?></h1>	
					<h2 class="col-12 <?php echo $sottotitoloClass;?>"><?php echo $sottotitoloTesto;?></h2>
					<h3 class="col-12 <?php echo $fraseClass;?>"><?php echo $fraseTesto;?></p>
				</div>
			</div>
		</div>
		<?php }?>
		<!-- FINE SISTEMA PER PERSONALIZZARE TESTATA E TITOLO -->

	</div><!-- content-page -->
		
	<div class="wrapper py-5">
	<?php if( $containerLarg=="s") {?>
				<div class="container">
			<?php } else {?>
				<div class="container-fluid">
			<?php } ?>
			<div class="row">
				<div class="col-12">
					<?php the_content();?>
				</div>
			</div>
		</div>
	</div>
	</div><!-- content-page -->
	<?php //get_sidebar(); ?>
	<?php endwhile;endif;?>

<!-- <footer class="row titolo"> -->
	<?php //get_template_part( 'nav', 'below' ); ?>
	<?php //if ( ! post_password_required() ) comments_template( '', true ); ?>
<!-- </footer> -->

<!-- INIZIO FASCE DOPO DEL CONTENUTO-->
<?php
if ($pie_pagina != "") {
    echo '<div id="wrap-fasce-postcont">';

	$totP = count($pie_paginaArray);
    for ($iP = 1; $iP <= $totP; $iP++) {
        $num_IDP = $iP - 1;
		$id_fasceP = $pie_paginaArray[$num_IDP];
		//echo $id_fasceP;
        $the_queryCP = new WP_Query(array('name' => $id_fasceP, 'post_type' => 'postcont'));
        if ($the_queryCP->have_posts()):
            while ($the_queryCP->have_posts()): $the_queryCP->the_post();?>
				<div class="wrap-fascia-postcont wrap-fascia-postcont-<?php echo $id_fasceP; ?> wrap-fascia-postcont-<?php echo $iP; ?>">
					<a id="<?php echo $id_fasceP; ?>"></a>
					<?php the_content();?>
				</div>
			<?php endwhile;
        else: ?>
			<p class="invisible"><small>Preferenze: ID contenuti non impostati</small></p>
		<?php endif;
        wp_reset_postdata();
    }?>
</div><!-- #wrap-fasce-->
<?php }?>
<!-- FINE FASCE DOPO DEL CONTENUTO -->

<?php get_footer();?>