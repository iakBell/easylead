<?php get_header(); ?>

<div class="wrap">
	<div class="container">
		<div class="row">
			<div class="col-12 mt-5">
				<p>Benvenuto nel CRM,<br>esegui l'accesso per accedere alla tua dashboard.</p>
				<?php 
				// if ( have_posts() ) {
				// 	while ( have_posts() ) {
				// 		the_post(); 
				// 		the_content();
				// 	}
				// }
				?>
			</div>
			<div class="col-12">
				<p class="text-center py-5"><a href="<?php echo home_url(); ?>/wp-login.php" class="btn-brand text-uppercase">ACCEDI</a></p>
			</div>
		</div>
	</div>
</div>

<?php get_footer(); ?>