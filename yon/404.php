<?php
/**
 * The template for displaying 404 pages (Not Found)
 *
 */

get_header(); ?>

	<div class="wrap pt-5">
		<div class="container mt-5">
			<div class="row">
				<div class="col-12">
					<h1 class="page-title"><?php _e( 'Contenuto non trovato', 'yon' ); ?></h1>
					<p><?php _e( 'Il contenuto che stai cercando non esiste oppure è stato cancellato o spostato.<br>Utilizza il menu laterale per ulteriori ricerche.', 'yon' ); ?></p>
					<?php //get_search_form(); ?>
				</div>
			</div>
		</div>
	</div>
</div>

<?php get_footer('vuoto'); ?>