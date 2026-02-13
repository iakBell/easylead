<?php get_header(); ?>
<?php $catt = get_the_category();
$the_cat= esc_html( $catt[0]->slug );?>
<?php $image_cat = get_term_meta(get_query_var('cat'), 'image_cat', true);
//$citazione = get_term_meta(get_query_var('cat'), 'citazione_testo', true);
//$colore_cat = get_term_meta(get_query_var('cat'), 'colore_cat', true);
//$icona_cat = get_term_meta(get_query_var('cat'), 'icona_cat', true);
//echo $immagine . '/-'.$citazione.'/'.$autore;
// echo 'img '.$image_cat;
?>

<a id="inizio_contenuti"></a>
	<div id="cat-page" class="mx-2">
	<div class="wrapper mb-5">
		<div class="container pt-5">
			<header class="row">
				<h1 class="col-12 text-uppercase titolo-pagina text-center"><?php single_cat_title(); ?></h1>
				<div class="col-12">
				<?php if ($image_cat) { ?>
					<img src="/wp-content/uploads/<?php echo $image_cat;?>" class="img-fluid w-100">
				<?php } ?>
				<?php if (category_description()) { ?>
					<div class="text-center mx-auto px-5 py-4 h4 bg-white">
						<?php echo category_description();?>
					</div>
				<?php } ?>
				</div>
			</header>
		</div>
	</div>

	<div class="wrapper mb-5">
		<div class="container">
			<header class="row">
				<div class="col-12">
					<?php echo do_shortcode('[pagina slug_pagina='.$the_cat.']');?>
				</div>
			</header>
		</div>
	</div>

	<div class="wrapper">
		<div class="container">
			<div class="row">
					<?php	if ( have_posts() ) {
						while ( have_posts() ) {
						the_post();	?>					
					<article class="col-12 col-sm-6 col-md-4 anteprima-articolo mb-4">
							<div class="elemento-news text-center bg-white p-4 shadow position-relative">
							<!-- inserire immagini quadrate dimensioni: 1024x1024 -->
								<?php if ( has_post_thumbnail()) { ?>
									<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>"><?php the_post_thumbnail('medium'); ?></a>
								 <?php } else { ?>
									<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>"><img src="/wp-content/uploads/noimg.jpg" class="w-100 d-block" alt="<?php the_title(); ?>"></a>
								 <?php } ?>
								<a class="w-100 stretched-link px-3 py-3 bg-white position-absolute" href="<?php the_permalink(); ?>" style="bottom:0;left:0;" title="<?php the_title_attribute(); ?>"><?php the_title(); ?></a>
					    	</div>
						<?php $riassunto = get_the_excerpt(); ?>
						<!-- <p class="riassunto-anteprima"><?php //echo $riassunto; ?></p> -->
						<!-- <div class="w-100"><small><a class="btn btn-brand w-100" href="<?php //the_permalink(); ?>">Leggi <i class="fas fa-angle-double-right mx-1"></i></a></small></div> -->
					</article>
			<?php }
			wp_reset_postdata();
			}?>
			</div>
			<div class="row">
				<div class="col-12 text-center">
					<?php wpbeginner_numeric_posts_nav(); ?>
				</div>
			<?php //get_template_part( 'nav', 'below' ); ?>
			</div>
				
	</div><!-- .container -->
</div><!-- wrapper -->

</div><!-- content -->

			<?php //get_template_part( 'nav', 'below' ); ?>
		
<?php get_footer(); ?>