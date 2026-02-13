<div class="clearfix"></div>

<!-- CONTROLLO SE SONO STATE IMPOSTATE LE PREFERENZE PER QUESTA LANDING PAGE -->
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); 
	$land_pref_slug = get_post_meta( get_the_ID(), 'land_pref_slug', true );
	endwhile; endif; 
	?>
<!-- FINE CONTROLLO  -->

<!-- INIZIO CARICAMENTO PREFERNZE -->
			
<?php

$the_query0f = new WP_Query( array( 'name' => $land_pref_slug, 'post_type' => 'preferenze') ); 
if ($the_query0f->have_posts()) : 
while ($the_query0f->have_posts()) : $the_query0f->the_post(); 
$footer_larg_s_n = get_post_meta( get_the_ID(), 'footer_larg_s_n', true );
$footer_contenuto = get_post_meta( get_the_ID(), 'footer_contenuto', true );
$footer_widget_s_n = get_post_meta( get_the_ID(), 'footer_widget_s_n', true );
//echo $footer_contenuto;
endwhile; 
else: ?>
<p class="hidden"><small>preferenze non impostate</small></p>
<?php endif; 
wp_reset_postdata();?>
<!-- FINE CARICAMENTO PREFERNZE -->

<?php if($footer_larg_s_n == "s") { 
	$larg_footer = "container-fluid";
} else {
	$larg_footer = "container";
}?>


<div class="footer-wrap <?php echo $larg_footer;?>">

		<?php if($footer_contenuto!="") {?>
	<div class="row">
		<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 crediti">
			<?php
			$the_query = new WP_Query( array( 'pagename' => $footer_contenuto ) );
			if ( $the_query->have_posts() ) {
				while ( $the_query->have_posts() ) {
					$the_query->the_post(); ?>
					<?php the_content(); ?>
				<?php } 
				wp_reset_postdata();
			} else { ?>
			
			<?php } ?>
		</div>
	</div>
	<?php } ?>
	


	<footer id="footer" role="contentinfo" class="<?php echo $larg_footer;?>">
		
	<?php if($footer_widget_s_n=="s") {?>
	
	<div class="row">
		
		<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4">
			<?php get_sidebar('footer-sx'); ?>
			<?php //$the_query = new WP_Query( 'pagename=footer-sx' );
			//if ( $the_query->have_posts() ) {
				//while ( $the_query->have_posts() ) {
					//$the_query->the_post();?>
					<?php //the_content();
				//}
			//} else {
			//}
			//wp_reset_postdata(); ?>
		</div>
		
		<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4">
			<?php get_sidebar('footer-center'); ?>
			<?php //$the_query2 = new WP_Query( 'pagename=footer-center' );
			//if ( $the_query2->have_posts() ) {
				//while ( $the_query2->have_posts() ) {
					//$the_query2->the_post();?>
					<?php //the_content();
				//}
			//} else {
			//}
			//wp_reset_postdata(); ?>
		</div>
		
		<div class="col-xs-12 col-sm-4 col-md-4 col-lg-4">
			<?php get_sidebar('footer-dx'); ?>
			<?php //$the_query2 = new WP_Query( 'pagename=footer-dx' );
			//if ( $the_query2->have_posts() ) {
				//while ( $the_query2->have_posts() ) {
					//$the_query2->the_post();?>
					<?php //the_content();
				//}
			//} else {
			//}
			//wp_reset_postdata(); ?>
		</div>
	
	</div><!-- .row -->
	<?php } ?>
	
	</footer><!-- #footer -->
	
</div><!-- .footer-wrap -->
<script src="<?php bloginfo('template_url');?>/lightbox/lightbox.js"></script>

<?php wp_footer(); ?>
</body>
</html>