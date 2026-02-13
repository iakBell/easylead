<?php get_header(); ?>

<div class="wrap-contenuto py-2">
<div class="container">
<div class="row">
<div class="col-12">
			
			<?php
//se l'utente è loggato mostra messaggio di benvenuto e post
if ( is_user_logged_in() ) {?>

	<?php //info dell'utente loggato
		  global $current_user; 
		  get_currentuserinfo(); 
		  $my_user = $current_user->user_login ; 
		  $my_user_level = $current_user->user_level ;
		  $my_user_id = $current_user->ID;
		  echo '<h2>Benvenuto, '. $my_user.'</h2><a href="'. wp_logout_url( home_url() ).'" title="Logout" class="btn btn-danger">Logout</a>	';
		  echo '<p><em>Ecco i contenuti a te riservati</p></em>';
	?>
	<hr />
			<div class="row border-bottom my-4">
				<div class="col-12 text-center">
					<?php wpbeginner_numeric_posts_nav(); ?>
				</div>
			<?php //get_template_part( 'nav', 'below' ); ?>
			</div>
	<?php // se c'è contenuto nella pagina lo pubblico
		while ( have_posts() ) : the_post(); ?>
		<?php //get_template_part( 'content', 'page' ); ?>
	<?php endwhile; // end of the loop. ?>

	<?php //se l'utente è l'admin mostro tutti i contenuti, altrimenti mostro quelli dell'utente associato al post
		 $offset = (($paged - 1)*20) + 1;
		//  echo $offset; 
		  if( $my_user_level == 10 ) {
		
			  //loop con tutti i contenuti
			  $wpquery = new WP_Query(array(
					'post_type'	=> 'area-riservata',
					'offset' => $offset,
					'posts_per_page' => 20,
					'post_type'	=> 'area-riservata'
			  ));
			
		  } else {
				
			  //loop con i contenuti del relativo utente + quelli contrassegnati come all
			  $wpquery = new WP_Query(array(
				'offset' => $offset,
					'post_type'	=> 'area-riservata',
					'posts_per_page' => 20,
					'meta_query' => array(
						'relation' => 'OR',
							 array(
								'key' => 'users',
								'value' => $my_user_id,
								'compare' => '='
							 ),
							 array(
								'key' => 'users',
								'value' => 'all',
								'compare' => '='
							 )
						 )
					)
				);
		  }

	?>
	<?php if ( $wpquery -> have_posts() ) : while ( $wpquery -> have_posts() ) : $wpquery -> the_post(); ?>
	
		<?php //richiamo le info dell'utente associato al post
			  $user_selected = get_post_meta($post->ID, 'users', TRUE);
			  $user_info = get_userdata($user_selected); 	   
		?>
			  
		<div class="post row mb-5 pb-3 border-bottom">
			<div class="col-3 col-md-2">
			<?php if ( has_post_thumbnail()) { ?>
				<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>"><?php the_post_thumbnail('medium'); ?></a>
			<?php } else { ?>
				<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>"><img src="/wp-content/uploads/logo-mobile.png" class="w-100 d-block"></a>
			<?php } ?>
		</div>
		<div class="col-9 col-md-10">
			<h2 class="titolo"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			
			<?php //the_excerpt('Leggi...');?>
			
				<?php if($user_selected == 'all') { ?>
					<small><i><?php  echo 'Contenuto per tutti'; ?></i></small>
				<?php } else  { ?>
					<small><i><?php  echo 'Contenuto riservato per l\'utente: ' . $user_info->user_login . "\n";	 ?></i></small>
				<?php } ?>
			
		</div>
		</div>						
	<?php endwhile; else: ?>
	
		<div class="post">
			<h3>Spiacenti, non ci sono contenuti...</h3>
		</div>
		
	<?php endif; ?>

<?php } else { ?>

	<h2>Esegui l'accesso</h2>
		<form name="loginform" id="loginform" action="<?php echo home_url(); ?>/wp-login.php" method="post">
			
			<div class="login-username form-group">
				<label for="user_login">Nome utente o indirizzo email</label>
				<input type="text" name="log" id="user_login" class="input form-control" value="" size="20">
		</div>
			<div class="login-password form-group">
				<label for="user_pass">Password</label>
				<input type="password" name="pwd" id="user_pass" class="input form-control" value="" size="20">
		</div>
			
			<p class="login-remember"><label><input name="rememberme" type="checkbox" id="rememberme" value="forever"> Ricordami</label></p>
			<p class="login-submit">
				<input type="submit" name="wp-submit" id="wp-submit" class="btn btn-primary" value="Login">
				<input type="hidden" name="redirect_to" value="/area-riservata/">
			</p>
			
		</form>

<?php } ?>
			<div class="row">
				<div class="col-12 text-center">
					<?php wpbeginner_numeric_posts_nav(); ?>
				</div>
				<?php //get_template_part( 'nav', 'below' ); ?>
			</div>
					<?php //get_sidebar(); ?>
	<!-- <footer class="container">
		<div class="row">
			<?php //get_template_part('nav', 'below-single');?>
			<?php //if ( ! post_password_required() ) comments_template( '', true ); ?>
		</div>
	</footer> -->
</div>
</div>
</div>
</div>


</div>

<?php get_footer(); ?>