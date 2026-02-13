<?php get_header(); ?>
<div id="content-wrap" class="container">
	<div class="row">
		<header class="col-md-12">
		<?php the_post(); ?>
<h1 class="entry-title author"><?php _e( 'Gli articoli di', 'yon' ); ?>: <?php the_author_link(); ?></h1>
<?php if ( '' != get_the_author_meta( 'user_description' ) ) echo apply_filters( 'archive_meta', '<div class="archive-meta">' . get_the_author_meta( 'user_description' ) . '</div>' ); ?>
<?php rewind_posts(); ?>
		</header>
		ARC
		<section id="content-author" role="main" class="col-xs-12 col-sm-8 col-md-8 col-lg-9">
		
		<div class="row">
		<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 banner-sotto-titolo text-center">
			<?php
			$args = array(
				'post_type' => 'banner',
				'posts_per_page' => 1,
				'tax_query' => array(
					array(
						'taxonomy'	=> 'spazio',
						'field'		=> 'slug',
						'terms'		=> 'sotto-titolo',
					),
				),
			);
			$the_query_tsx = new WP_Query( $args );
			if ( $the_query_tsx->have_posts() ) {
				while ( $the_query_tsx->have_posts() ) {
					$the_query_tsx->the_post();
					$link = get_post_meta( get_the_ID(), 'link', true );
					$data_scadenza = get_post_meta( get_the_ID(), 'data_scadenza', true );
					if ($data_scadenza > current_time('mysql')) {?>
					<?php if ( has_post_thumbnail() ) { 
						if ($link != "") {?>
						<a href="<?php echo $link;?>" target="_blank"><?php the_post_thumbnail();?></a>
						<?php } else { ?>
						<a href="#"><?php the_post_thumbnail();?></a>
						<?php } ?>
					<?php } else { ?>
						<p>Spazio disponibile</p>
					<?php };?>
					<?php } else { ?>
					<p>SPAZIO DISPONIBILE</p>
					
				<?php }
				}
				} else {
				}
			wp_reset_postdata();?>
		</div>
		</div>
		
		<div class="riquadro">
				
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
				
				<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
				<div class="occhiello">
				
				<div class="anteprima-occhiello">
				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail('thumbnail'); ?>
				<?php endif; ?>
				</div>
				
				<div class="testo-occhiello">
					<h2><?php the_title(); ?></h2>
					<?php the_excerpt(); ?>
					<div class="metadati"><?php the_time('j F Y'); ?> | commenti: <?php comments_popup_link( 'Commenta per primo', '1', '%', 'none', 'X'); ?> | <?php the_author_posts_link(); ?></div>
				</div>
				
				<div class="clearfix"></div>
				</div>
				</a>
				
			<?php endwhile; endif; ?>
			
			<?php get_template_part( 'nav', 'below' ); ?>
			<div class="clearfix"></div>
		</div>
		
		<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 banner-sotto-titolo text-center">
			<?php
			$args = array(
				'post_type' => 'banner',
				'posts_per_page' => 1,
				'tax_query' => array(
					array(
						'taxonomy'	=> 'spazio',
						'field'		=> 'slug',
						'terms'		=> 'sotto-testo',
					),
				),
			);
			$the_query_tsx = new WP_Query( $args );
			if ( $the_query_tsx->have_posts() ) {
				while ( $the_query_tsx->have_posts() ) {
					$the_query_tsx->the_post();
					$link = get_post_meta( get_the_ID(), 'link', true );
					$data_scadenza = get_post_meta( get_the_ID(), 'data_scadenza', true );
					if ($data_scadenza > current_time('mysql')) {?>
					<?php if ( has_post_thumbnail() ) { 
						if ($link != "") {?>
						<a href="<?php echo $link;?>" target="_blank"><?php the_post_thumbnail();?></a>
						<?php } else { ?>
						<a href="#"><?php the_post_thumbnail();?></a>
						<?php } ?>
					<?php } else { ?>
						<p>Spazio disponibile</p>
					<?php };?>
					<?php } else { ?>
					<p>SPAZIO DISPONIBILE</p>
					
				<?php }
				}
				} else {
				}
			wp_reset_postdata();?>
		</div>
		
		</section><!-- #content-category -->

	<?php get_sidebar(); ?>
				
	</div><!-- .row -->
</div><!-- #content-wrap -->
<?php get_footer(); ?>

<!--<section id="content" role="main">
<header class="header">
<?php //the_post(); ?>
<h1 class="entry-title author"><?php //_e( 'Author Archives', 'yon' ); ?>: <?php //the_author_link(); ?></h1>
<?php //if ( '' != get_the_author_meta( 'user_description' ) ) echo apply_filters( 'archive_meta', '<div class="archive-meta">' . get_the_author_meta( 'user_description' ) . '</div>' ); ?>
<?php //rewind_posts(); ?>
</header>
<?php //while ( have_posts() ) : the_post(); ?>
<?php //get_template_part( 'entry' ); ?>
<?php //endwhile; ?>
<?php //get_template_part( 'nav', 'below' ); ?>
</section>-->