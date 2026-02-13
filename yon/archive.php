<?php get_header(); ?>
<div id="content-wrap" class="container">
	<div class="row">
		<header class="header col-12">
			<h1 class="entry-title"><?php 
			if ( is_day() ) { printf( __( 'Archivio giornaliero %s', 'yon' ), get_the_time( get_option( 'date_format' ) ) ); }
			elseif ( is_month() ) { printf( __( 'Archivio mensile %s', 'yon' ), get_the_time( 'F Y' ) ); }
			elseif ( is_year() ) { printf( __( 'Archivio annuale %s', 'yon' ), get_the_time( 'Y' ) ); }
			else { _e( 'Elenco contenuti ', 'yon' ); }
			?></h1>
		</header>
	</div>
</div>

<section id="content-archive" role="main" class="wrapper">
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
		  echo '<h4 class="mb-5">Benvenuto, '. $my_user .'</h4>';?>
	<?php if ( have_posts() ) {
		while ( have_posts() ) {
			the_post(); ?>
				<div class="row mb-5">
					<div class="col-12 col-md-2">
						<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
							<?php if ( has_post_thumbnail() ) { ?>
								<?php the_post_thumbnail('thumbnail'); ?>
							<?php } else { ?>
								<img src="/wp-content/uploads/logo-mobile.png" class="w-100 d-block img-fluid" >
							<?php } ?>
						</a>
					</div>
					<div class="col-12 col-md-10">
						<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
							<h2><?php the_title(); ?></h2>
							<?php the_excerpt(); ?>
							<div class="metadati"><?php the_time('j F Y'); ?> | commenti: <?php comments_popup_link( 'Commenta per primo', '1', '%', 'none', 'X'); ?> | <?php the_author_posts_link(); ?></div>				
						</a>
					</div>
				</div>
		<?php }
			wp_reset_postdata();
		} else { ?>
		<p>Non ci sono contenuti</p>
	<?php } 
	} else { ?>
	
		<h2>Esegui l'accesso</h2>
		<form name="loginform" id="loginform" action="http://www.scuolasanfilipponeri.it/wp-login.php" method="post">
			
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
			<input type="hidden" name="redirect_to" value="http://www.scuolasanfilipponeri.it/area-riservata/">
		</p>
			
		</form>
	
	<?php } ?>

			<div class="row">
				<div class="col-12 text-center">
					<?php wpbeginner_numeric_posts_nav(); ?>
				</div>
				<?php //get_template_part( 'nav', 'below' ); ?>
			</div>

		</div>
	</div>
	</div>
</section>

<?php get_footer(); ?>