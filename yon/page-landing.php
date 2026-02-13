<?php get_header('landing');?>




<a id="inizio_contenuti"></a>
	<div id="content-page">

		<div class="wrap-content pb-4">
			<?php if( $containerLarg!="s") {?>
				<div class="container">
					<?php } else {?>
						<div class="container-fluid">
							<?php } ?>
							<?php the_content();?>
						</div>
					</div>			
				</div>
				<?php //get_sidebar(); ?>
				<?php endwhile;endif;?>
				
				<!-- <footer class="row titolo"> -->
					<?php //get_template_part( 'nav', 'below' ); ?>
					<?php //if ( ! post_password_required() ) comments_template( '', true ); ?>
					<!-- </footer> -->
					
				</div><!-- content-page -->


<?php get_footer();?>