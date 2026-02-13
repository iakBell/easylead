<?php get_header();?>

<?php if (have_posts()): while (have_posts()): the_post();
	$pie_pagina_articoli = get_post_meta(get_the_ID(), 'pie_pagina_articoli', true);
	$pie_pagina_articoliArray = explode(",", $pie_pagina_articoli);
	$categories = get_the_category();
	if ( ! empty( $categories ) ) {
		$categoria = '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '" class="text-istituzionale">' . esc_html( $categories[0]->name ) . '</a>';
	}

	$attiva_voti = get_post_meta($post->ID, 'attiva_voti', true);
	$voto_let = get_post_meta(get_the_ID(), 'voto_let', true);
	if ($voto_let && $voto_let != "") {
		$voto_letArray = explode(";", $voto_let);
	} else {
		$voto_letArray = "<span style='color:#ccc'>Ancora non ci sono voti in questa materia</span>";
	}
    $voto_ant = get_post_meta(get_the_ID(), 'voto_ant', true);
	if ($voto_ant && $voto_ant != "") {
		$voto_antArray = explode(";", $voto_ant);
	} else {
		$voto_antArray = "<span style='color:#ccc'>Ancora non ci sono voti in questa materia</span>";
	}
    $voto_geo = get_post_meta(get_the_ID(), 'voto_geo', true);
	if ($voto_geo && $voto_geo != "") {
		$voto_geoArray = explode(";", $voto_geo);
	} else {
		$voto_geoArray = "<span style='color:#ccc'>Ancora non ci sono voti in questa materia</span>";
	}
    $voto_sto = get_post_meta(get_the_ID(), 'voto_sto', true);
	if ($voto_sto && $voto_sto != "") {
		$voto_stoArray = explode(";", $voto_sto);
	} else {
		$voto_stoArray = "<span style='color:#ccc'>Ancora non ci sono voti in questa materia</span>";
	}
    $voto_mat = get_post_meta(get_the_ID(), 'voto_mat', true);
	if ($voto_mat && $voto_mat != "") {
		$voto_matArray = explode(";", $voto_mat);
	} else {
		$voto_matArray = "<span style='color:#ccc'>Ancora non ci sono voti in questa materia</span>";
	}
    $voto_gmt = get_post_meta(get_the_ID(), 'voto_gmt', true);
	if ($voto_gmt && $voto_gmt != "") {
		$voto_gmtArray = explode(";", $voto_gmt);
	} else {
		$voto_gmtArray = "<span style='color:#ccc'>Ancora non ci sono voti in questa materia</span>";
	}
    $voto_sci = get_post_meta(get_the_ID(), 'voto_sci', true);
	if ($voto_sci && $voto_sci != "") {
		$voto_sciArray = explode(";", $voto_sci);
	} else {
		$voto_sciArray = "<span style='color:#ccc'>Ancora non ci sono voti in questa materia</span>";
	}
    $voto_ing = get_post_meta(get_the_ID(), 'voto_ing', true);
	if ($voto_ing && $voto_ing != "") {
		$voto_ingArray = explode(";", $voto_ing);
	} else {
		$voto_ingArray = "<span style='color:#ccc'>Ancora non ci sono voti in questa materia</span>";
	}
    $voto_spa = get_post_meta(get_the_ID(), 'voto_spa', true);
	if ($voto_spa && $voto_spa != "") {
		$voto_spaArray = explode(";", $voto_spa);
	} else {
		$voto_spaArray = "<span style='color:#ccc'>Ancora non ci sono voti in questa materia</span>";
	}
    $voto_art = get_post_meta(get_the_ID(), 'voto_art', true);
	if ($voto_art && $voto_art != "") {
		$voto_artArray = explode(";", $voto_art);
	} else {
		$voto_artArray = "<span style='color:#ccc'>Ancora non ci sono voti in questa materia</span>";
	}
    $voto_tec = get_post_meta(get_the_ID(), 'voto_tec', true);
	if ($voto_tec && $voto_tec != "") {
		$voto_tecArray = explode(";", $voto_tec);
	} else {
		$voto_tecArray = "<span style='color:#ccc'>Ancora non ci sono voti in questa materia</span>";
	}
    $voto_mus = get_post_meta(get_the_ID(), 'voto_mus', true);
	if ($voto_mus && $voto_mus != "") {
		$voto_musArray = explode(";", $voto_mus);
	} else {
		$voto_musArray = "<span style='color:#ccc'>Ancora non ci sono voti in questa materia</span>";
	}
    $voto_inf = get_post_meta(get_the_ID(), 'voto_inf', true);
	if ($voto_inf && $voto_inf != "") {
		$voto_infArray = explode(";", $voto_inf);
	} else {
		$voto_infArray = "<span style='color:#ccc'>Ancora non ci sono voti in questa materia</span>";
	}
    $voto_mot = get_post_meta(get_the_ID(), 'voto_mot', true);
	if ($voto_mot && $voto_mot != "") {
		$voto_motArray = explode(";", $voto_mot);
	} else {
		$voto_motArray = "<span style='color:#ccc'>Ancora non ci sono voti in questa materia</span>";
	}
    $voto_rel = get_post_meta(get_the_ID(), 'voto_rel', true);
	if ($voto_rel && $voto_rel != "") {
		$voto_relArray = explode(";", $voto_rel);
	} else {
		$voto_relArray = "<span style='color:#ccc'>Ancora non ci sono voti in questa materia</span>";
	}
	endwhile;
endif; ?>

<div id="content-single" class="mx-2">

<div class="wrap-titolo wrap-titolo-single">
	<div class="container">
		<header class="row titolo titolo-single">
			<h1 class="col-12 titolo-articolo mt-5"><?php the_title();?></h1>
			<h4><?php //$titolo = esc_attr($titolo);
			//echo $titolo;?></h4>
			<!-- <div class="col-12 metadati bordo-inf"><?php //the_date('d/m/Y', 'Pubblicato il ');?></div>		 -->
		</header>
	</div>
</div>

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
		  echo 'Benvenuto, '. $my_user;//. '  (usr_lev: '.$my_user_level.' - usr_cod: '.$my_user_id.')'; ?>
		  <br><a href="<?php echo wp_logout_url( home_url() ); ?>" title="Logout">Logout</a>
	
	<hr />

	<?php // se c'è contenuto nella pagina lo pubblico
		while ( have_posts() ) : the_post(); ?>
		<?php //get_template_part( 'content', 'page' ); 
		the_content();?>
	<?php endwhile; // end of the loop. ?>

	<!-- <h3>Altri contenuti</h3> -->
	<?php //se l'utente è l'admin mostro tutti i contenuti, altrimenti mostro quelli dell'utente associato al post
		  if( $my_user_level == 10 ) {
		
			  //loop con tutti i contenuti
			  $wpquery = new WP_Query(array(
					'post_type'	=> 'area-riservata',
			  ));
			
		  } else {

			  //loop con i contenuti del relativo utente + quelli contrassegnati come all
			  $wpquery = new WP_Query(array(
					'post_type'	=> 'area-riservata',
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
	<?php //if ( $wpquery -> have_posts() ) : while ( $wpquery -> have_posts() ) : $wpquery -> the_post(); ?>
	
		<?php //richiamo le info dell'utente associato al post
			//   $user_selected = get_post_meta($post->ID, 'users', TRUE);
			//   $user_info = get_userdata($user_selected); 	   
		?>
			  
		<!-- <div class="post"> -->
			
			<!-- <h5><a href="<?php //the_permalink(); ?>"><?php //the_title(); ?></a></h5> -->
			
			<?php //the_excerpt('Leggi...');?>
			
			<?php //if($user_selected == 'all') { ?>
				<!-- <small><i><?php  echo 'Contenuto per tutti'; ?></i></small> -->
			<?php //} else  { ?>
				<!-- <small><i><?php //echo 'Contenuto riservato per l\'utente: ' . $user_info->user_login . "\n";	 ?></i></small> -->
			<?php //} ?>
		</div>
									
	<?php //endwhile; else: ?>
	
		<!-- <div class="post">
			<h3>Spiacenti, non ci sono contenuti...</h3>
		</div> -->
		
	<?php //endif; ?>

<?php } else { ?>

	<h2>Login</h2>
	<?php wp_login_form(); ?>

<?php } ?>
					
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

<!-- INIZIO VOTI -->
<?php if ($attiva_voti == "s") { ?>
<div class="wrap-contenuto py-2">
	<div class="container">
		<div class="row">
			<div class="col-12">
			<div class="row">
			<h2 class="col-12 my-3">VOTI</h2>
				<?php 
				echo "<div class='col-12 col-sm-6 col-md-4 mb-4 border-bottom'><h4>ITALIANO</h4>";
				if ($voto_let && $voto_let != "") {
					echo "<ul>";
					$lung = count($voto_letArray);
					for ($i=0; $i<$lung; $i++) {
						echo "<li>".$voto_letArray[$i]."</li>";
					}
					echo "</ul>";
				} else {
					echo $voto_letArray;
				}
				echo "</div>";

				echo "<div class='col-12 col-sm-6 col-md-4 mb-4 border-bottom'><h4>ANTOLOGIA</h4>";
				if ($voto_ant && $voto_ant != "") {
					echo "</ul>";
					$lung = count($voto_antArray);
					for ($i=0; $i<$lung; $i++) {
						echo "<li>".$voto_antArray[$i]."</li>";
					}
					echo "</ul>";
				} else {
					echo $voto_antArray;
				}
				echo "</div>";

				echo "<div class='col-12 col-sm-6 col-md-4 mb-4 border-bottom'><h4>GEOGRAFIA</h4>";
				if ($voto_geo && $voto_geo != "") {
					echo "</ul>";
					$lung = count($voto_geoArray);
					for ($i=0; $i<$lung; $i++) {
						echo "<li>".$voto_geoArray[$i]."</li>";
					}
					echo "</ul>";
				} else {
					echo $voto_geoArray;
				}
				echo "</div>";

				echo "<div class='col-12 col-sm-6 col-md-4 mb-4 border-bottom'><h4>STORIA</h4>";
				if ($voto_sto && $voto_sto != "") {
					echo "</ul>";
					$lung = count($voto_stoArray);
					for ($i=0; $i<$lung; $i++) {
						echo "<li>".$voto_stoArray[$i]."</li>";
					}
					echo "</ul>";
				} else {
					echo $voto_stoArray;
				}
				echo "</div>";

				echo "<div class='col-12 col-sm-6 col-md-4 mb-4 border-bottom'><h4>MATEMATICA</h4>";
				if ($voto_mat && $voto_mat != "") {
					echo "</ul>";
					$lung = count($voto_matArray);
					for ($i=0; $i<$lung; $i++) {
						echo "<li>".$voto_matArray[$i]."</li>";
					}
					echo "</ul>";
				} else {
					echo $voto_matArray;
				}
				echo "</div>";

				echo "<div class='col-12 col-sm-6 col-md-4 mb-4 border-bottom'><h4>GEOMETRIA</h4>";
				if ($voto_gmt && $voto_gmt != "") {
					echo "</ul>";
					$lung = count($voto_gmtArray);
					for ($i=0; $i<$lung; $i++) {
						echo "<li>".$voto_gmtArray[$i]."</li>";
					}
					echo "</ul>";
				} else {
					echo $voto_gmtArray;
				}
				echo "</div>";

				echo "<div class='col-12 col-sm-6 col-md-4 mb-4 border-bottom'><h4>SCIENZE</h4>";
				if ($voto_sci && $voto_sci != "") {
					echo "</ul>";
					$lung = count($voto_sciArray);
					for ($i=0; $i<$lung; $i++) {
						echo "<li>".$voto_sciArray[$i]."</li>";
					}
					echo "</ul>";
				} else {
					echo $voto_sciArray;
				}
				echo "</div>";

				echo "<div class='col-12 col-sm-6 col-md-4 mb-4 border-bottom'><h4>INGLESE</h4>";
				if ($voto_ing && $voto_ing != "") {
					echo "</ul>";
					$lung = count($voto_ingArray);
					for ($i=0; $i<$lung; $i++) {
						echo "<li>".$voto_ingArray[$i]."</li>";
					}
					echo "</ul>";
				} else {
					echo $voto_ingArray;
				}
				echo "</div>";

				echo "<div class='col-12 col-sm-6 col-md-4 mb-4 border-bottom'><h4>SPAGNOLO</h4>";
				if ($voto_spa && $voto_spa != "") {
					echo "</ul>";
					$lung = count($voto_spaArray);
					for ($i=0; $i<$lung; $i++) {
						echo "<li>".$voto_spaArray[$i]."</li>";
					}
					echo "</ul>";
				} else {
					echo $voto_spaArray;
				}
				echo "</div>";

				echo "<div class='col-12 col-sm-6 col-md-4 mb-4 border-bottom'><h4>ARTE</h4>";
				if ($voto_art && $voto_art != "") {
					echo "</ul>";
					$lung = count($voto_artArray);
					for ($i=0; $i<$lung; $i++) {
						echo "<li>".$voto_artArray[$i]."</li>";
					}
					echo "</ul>";
				} else {
					echo $voto_artArray;
				}
				echo "</div>";

				echo "<div class='col-12 col-sm-6 col-md-4 mb-4 border-bottom'><h4>TECNICA</h4>";
				if ($voto_tec && $voto_tec != "") {
					echo "</ul>";
					$lung = count($voto_tecArray);
					for ($i=0; $i<$lung; $i++) {
						echo "<li>".$voto_tecArray[$i]."</li>";
					}
					echo "</ul>";
				} else {
					echo $voto_tecArray;
				}
				echo "</div>";

				echo "<div class='col-12 col-sm-6 col-md-4 mb-4 border-bottom'><h4>MUSICA</h4>";
				if ($voto_mus && $voto_mus != "") {
					echo "</ul>";
					$lung = count($voto_musArray);
					for ($i=0; $i<$lung; $i++) {
						echo "<li>".$voto_musArray[$i]."</li>";
					}
					echo "</ul>";
				} else {
					echo $voto_musArray;
				}
				echo "</div>";

				echo "<div class='col-12 col-sm-6 col-md-4 mb-4 border-bottom'><h4>INFORMATICA</h4>";
				if ($voto_inf && $voto_inf != "") {
					echo "</ul>";
					$lung = count($voto_infArray);
					for ($i=0; $i<$lung; $i++) {
						echo "<li>".$voto_infArray[$i]."</li>";
					}
					echo "</ul>";
				} else {
					echo $voto_infArray;
				}
				echo "</div>";

				echo "<div class='col-12 col-sm-6 col-md-4 mb-4 border-bottom'><h4>EDUCAZIONE MOTORIA</h4>";
				if ($voto_mot && $voto_mot != "") {
					echo "</ul>";
					$lung = count($voto_motArray);
					for ($i=0; $i<$lung; $i++) {
						echo "<li>".$voto_motArray[$i]."</li>";
					}
					echo "</ul>";
				} else {
					echo $voto_motArray;
				}
				echo "</div>";

				echo "<div class='col-12 col-sm-6 col-md-4 mb-4 border-bottom'><h4>RELIGIONE</h4>";
				if ($voto_rel && $voto_rel != "") {
					echo "</ul>";
					$lung = count($voto_relArray);
					for ($i=0; $i<$lung; $i++) {
						echo "<li>".$voto_relArray[$i]."</li>";
					}
					echo "</ul>";
				} else {
					echo $voto_relArray;
				}
				echo "</div>";

				?>

			</div>
			</div>
		</div>
	</div>
</div>
<?php } ?>
<!-- FINE VOTI -->

<!-- INIZIO FASCE DOPO DEL CONTENUTO-->
<?php
if ($pie_pagina_articoli != "") {
    echo '<div id="wrap-fasce-postcont">';

    $totP = count($pie_pagina_articoliArray);
    for ($iP = 1; $iP <= $totP; $iP++) {
        $num_IDP = $iP - 1;
		$id_fasceP = $pie_pagina_articoliArray[$num_IDP];
		//echo $id_fasceP;
        $the_queryCP = new WP_Query(array('name' => $id_fasceP, 'post_type' => 'postcont'));
        if ($the_queryCP->have_posts()) {
            while ($the_queryCP->have_posts()): $the_queryCP->the_post();?>
				<div class="wrap-fascia-postcont wrap-fascia-postcont-<?php echo $id_fasceP; ?> wrap-fascia-postcont-<?php echo $iP; ?>">

					<a id="<?php echo $id_fasceP; ?>"></a>

					<?php the_content();?>

				</div>
			<?php endwhile;
        } else { ?>
			<p class="invisible"><small>Preferenze: ID contenuti non impostati</small></p>
		<?php }
        wp_reset_postdata();
    }?>
</div><!-- #wrap-fasce-->
<?php } ?>
<!-- FINE FASCE DOPO DEL CONTENUTO -->

<?php get_footer(); ?>