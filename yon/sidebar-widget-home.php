<aside role="complementary" class="col-md-12 sidebar-home">
<!-- <div class="riquadro">-->
<?php if ( is_active_sidebar( 'widget-home' ) ) : ?>
<div id="primary" class="widget-area row">

	
<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 banner-sidebar text-center">
			<form role="search" method="get" class="search-form" action="<?php echo home_url( '/' ); ?>">
			<div class="form-group">
			<label for="cerca" class="label-cerca">
				<span class="screen-reader-text"><?php echo _x( 'Search for:', 'label' ) ?></span>
				<input type="search" id="cerca" class="search-field form-control" placeholder="<?php echo esc_attr_x( 'cerca', 'placeholder' ) ?>" value="<?php echo get_search_query() ?>" name="s" title="<?php echo esc_attr_x( 'Search for:', 'label' ) ?>" />
			</label>
			<button type="submit" class="search-submit btn btn-warning" value=" "><i class="fa fa-search" aria-hidden="true"></i></button>
			</div>
		</form>
		
			
			<?php
			$args = array(
				'post_type' => 'banner',
				'posts_per_page' => 4,
				'tax_query' => array(
					array(
						'taxonomy'	=> 'spazio',
						'field'		=> 'slug',
						'terms'		=> 'sidebar',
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
<ul class="xoxo">
		
<!-- <li class="widget-container">
	<form role="search" method="get" class="search-form" action="<?php //echo home_url( '/' ); ?>">
    <label>
        <span class="screen-reader-text"><?php //echo _x( 'Search for:', 'label' ) ?></span>
        <input type="search" class="search-field"
            placeholder="<?php //echo esc_attr_x( 'cerca', 'placeholder' ) ?>"
            value="<?php //echo get_search_query() ?>" name="s"
            title="<?php //echo esc_attr_x( 'Search for:', 'label' ) ?>" />
    </label>
    <button type="submit" class="btn btn-default search-submit"><i class="fa fa-search"></i></button>
</form>
</li>-->
<?php dynamic_sidebar( 'widget-home' ); ?>
<!-- <li class="widget-container"><?php //echo do_shortcode('[custom-facebook-feed]');?></li> -->
</ul>
</div>
<?php endif; ?>
<!--</div>-->
</aside>