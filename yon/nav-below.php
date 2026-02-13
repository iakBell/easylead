<?php //global $wp_query; if ( $wp_query->max_num_pages > 1 ) { ?>
<nav id="nav-below" class="navigation col-md-12" role="navigation">
<div class="row">
<div class="nav-previous col-md-6"><?php next_posts_link(sprintf( __( '%s older', 'yon' ), '<span class="meta-nav">&larr;</span>' ) ) ?></div>
<div class="nav-next col-md-6 text-right"><?php previous_posts_link(sprintf( __( 'newer %s', 'yon' ), '<span class="meta-nav">&rarr;</span>' ) ) ?></div>
</div>
</nav>
<?php //} ?>