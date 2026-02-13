<?php get_header('landing');?>
LANDING

<div id="landing-content" class="mx-2">


<div class="wrap-contenuto py-2">
<div class="container">
<div class="row">
<div class="col-12">
			<?php if (have_posts()): while (have_posts()): the_post();?>
			<?php the_content();?>
					<?php endwhile;endif;?>
					<?php //get_sidebar(); ?>
</div>
</div>
</div>
</div>


</div>


<?php get_footer(); ?>