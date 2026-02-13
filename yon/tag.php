<?php get_header(); ?>
<?php $tagg = get_the_tags();
$the_tag= esc_html( $tagg[0]->slug );?>
<header class="tag-wrap testata-tag" style="background-image:url(<?php bloginfo('url');?>/wp-content/uploads/<?php echo $the_tag;?>.jpg);">
	<div class="container">
	<div class="row">
		<h1 class="col-xs-12 col-sm-12 col-md-12 col-lg-12 titolo"><?php single_tag_title(); ?></h1>
		<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
			<?php echo tag_description();?>
		</div>
	</div>
	</div>
</header>
			
<div id="content-wrap" class="container tagg">
	<div class="row">
			
		<section id="content-tag" role="main" class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
		
		<div class="row">
				
			<?php
			$the_query = new WP_Query( array('tag' => $the_tag, 'posts_per_page' => -1, 'orderby' => 'name', 'order' => 'ASC' ) );
			if ( $the_query->have_posts() ) {
				while ( $the_query->have_posts() ) {
				$the_query->the_post();
			?>
			
				<?php //if($the_cat=="news") {
					if ( has_post_thumbnail()) {
						$image_url = wp_get_attachment_image_src( get_post_thumbnail_id(), 'medium');
				$bg = $image_url[0];
					} else { 
					$bg =  get_bloginfo('url').'/wp-content/uploads/noimg.jpg';
					}?>
					
					<article class="col-xs-12 col-sm-4 col-md-4 col-lg-4">
						<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>"> 
							<div class="elemento-news text-center" style="background-color:#ccc;background-image:url(<?php echo $bg;?>);background-size:cover;">						
								<?php //the_post_thumbnail('medium'); ?>
								<div class="titolo-elemento-news"><?php the_title(); ?></div>
					    	</div>
					    </a>
					</article>
					

				<!-- <article class="col-xs-12 col-sm-12 col-md-12 col-lg-12 elemento">
					
						<a href="<?php //the_permalink(); ?>" title="<?php //the_title_attribute(); ?>">
							<?php //the_title(); ?></a>
				</article>-->
				
			<?php }
			wp_reset_postdata();
			}?>

					
			<?php //get_template_part( 'nav', 'below' ); ?>
		</div>
				
		</section><!-- #content-tag -->
		
		<?php //get_sidebar(); ?>
				
	</div><!-- .row -->
</div><!-- #content-wrap -->
<?php get_footer(); ?>