<?php
/*Template name: mono*/
?>
<?php get_header(); ?>
<div id="content-wrap" class="container">
	<div class="row">
		
		<section id="content-page" role="main" class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
				

			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			
				<header class="">
					<h1><?php the_title(); ?></h1> <?php edit_post_link(); ?>
					<div class="metadati">Commenti: <?php comments_popup_link( '0', '1', '%', 'none', 'nessun commento'); ?></div>
				</header>
				<div class="testo contenuto">
					<?php the_content(); ?>
					<div class="galleria">
    
    
	<?php $args = array(
		'post_type' => 'attachment',
		'numberposts' => -1,
		'post_status' => null,
		'post_parent' => $post->ID,
		'orderby' => 'title',
		'order' => 'ASC'
	);
	$attachments = get_posts( $args );
	if ( $attachments ) {?>
		<?php foreach ( $attachments as $attachment ) {
		$controllo_nome = apply_filters( 'the_title', $attachment->post_title );
			if (strchr($controllo_nome, "galleria") != FALSE) {
			$foto= wp_get_attachment_image_src( $attachment->ID, 'full');?>
			<div class="col-sm-4 col-md-3 anteprime">
			<?php echo $art; ?>
			<a rel="lightbox" href="<?php echo $foto[0];?>">
			<?php echo wp_get_attachment_image( $attachment->ID, 'thumbnail' );?>
			</a>
			</div>
		<?php }
		}
	}?>
	</div><!-- #galleria -->
					<div class="entry-links"><?php wp_link_pages(); ?></div>
					<?php if ( ! post_password_required() ) comments_template( '', true ); ?>
				</div>
				
			<?php endwhile; endif; ?>
			
			<?php //get_template_part( 'nav', 'below-single' ); ?>

		</section><!-- #content-page -->
		
		<?php //get_sidebar(); ?>
				
	</div><!-- .row -->
</div><!-- #content-wrap -->
<?php get_footer(); ?>