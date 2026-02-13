<aside id="sidebar" role="complementary" class="hidden-xs col-sm-4 col-md-4 col-lg-4" style="box-shadow: 0 3px 15px #<?php echo strip_tags(category_description());?> inset;">
<div class="riquadro">
<?php if ( is_active_sidebar( 'primary-widget-area' ) ) : ?>
<div id="primary" class="widget-area">

<ul class="xoxo">
<?php dynamic_sidebar( 'primary-widget-area' ); ?>
</ul>
<div class="clearfix"></div>
</div>
<?php endif; ?>
</div>
</aside>