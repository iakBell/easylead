<?php get_header(); ?>
<div id="content-wrap" class="container">
	<div class="row">
		<?php if ( have_posts() ) : ?>
		<header class="col-md-12">
					<h1><?php printf( __( 'Risultati per: %s', 'yon' ), get_search_query() ); ?></h1>
				</header>
				
		<section id="content-search" role="main" class="col-xs-12 col-sm-8 col-md-8 col-lg-9">
		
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
					$link = get_post_meta( get_the_ID(), 'link', true );?>
					<?php if ( has_post_thumbnail() ) { 
						if ($link != "") {?>
						<a href="<?php echo $link;?>" target="_blank"><?php the_post_thumbnail();?></a>
						<?php } else { ?>
						<a href="#"><?php the_post_thumbnail();?></a>
						<?php } ?>
					<?php } else { ?>
						<p>Spazio disponibile</p>
					<?php } ;?>
				<?php }
				} else { ?>
				<?php }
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
					$link = get_post_meta( get_the_ID(), 'link', true );?>
					<?php if ( has_post_thumbnail() ) { 
						if ($link != "") {?>
						<a href="<?php echo $link;?>" target="_blank"><?php the_post_thumbnail();?></a>
						<?php } else { ?>
						<a href="#"><?php the_post_thumbnail();?></a>
						<?php } ?>
					<?php } else { ?>
						<p>Spazio disponibile</p>
					<?php } ;?>
				<?php }
				} else { ?>
				<?php }
			wp_reset_postdata();?>
		</div>
		
		</section><!-- #content-category -->
		<?php else : ?>
		<header class="col-md-12">
			<h1><?php printf( __( 'Nessun risultato per: %s', 'yon' ), get_search_query() ); ?></h1>
			</header>
		<section id="content-search-vuoto" class="col-xs-12 col-sm-8 col-md-8 col-lg-8">
		<div class="riquadro">
			
				<p><?php printf( __( 'La ricerca per <strong>%s</strong>, non ha prodotto contenuti. Riprova con un termine diverso oppure naviga tra i menu.', 'yon' ), get_search_query() ); ?></p>
		</div>
		</section>

			<?php endif; ?>
		<?php get_sidebar(); ?>
				
	</div><!-- .row -->
</div><!-- #content-wrap -->
<?php get_footer(); ?>