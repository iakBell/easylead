<?php get_header('landing'); ?>

<section id="content-archive" role="main" class="wrapper">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<?php if ( have_posts() ) {
					while ( have_posts() ) {
						the_post(); ?>
							<h2><?php the_contant(); ?></h2>
					<?php }
					wp_reset_postdata();
				} else { ?>
					<p>Non ci sono contenuti</p>
		<?php } ?>
				</div>
				</div>
				</div>
				</section>

<?php get_footer(); ?>