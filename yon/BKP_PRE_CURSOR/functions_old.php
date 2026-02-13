<?php
add_action('after_setup_theme', 'yon_setup');

/*-----------------------------------------------------------------------------*/
/*-------------------------------- inizio AREA RISERVATA ----------------------*/
/*-----------------------------------------------------------------------------*/

// Aggiungo ruoli Utente e Admin
// -----------------------------
function add_reserved_area_roles() {  
	add_role(
		'area_riservata_utente', 'Area riservata: Utente',
		array (
			'read'				=> true,
			'read_private_posts'		=> true,
			'read_private_pages'		=> true,
		)
	);
	add_role(
		'area_riservata_gestore', 'Area riservata: Gestore',
		array (
			'read'				=> true,
			'create_users'			=> true,
			'delete_users'			=> true,
			'edit_users'			=> true,
			'list_users'			=> true,
			'promote_users'			=> true,
			'remove_users'			=> true,

			'delete_others_pages'		=> true,
			'delete_pages'			=> true,
			'delete_private_pages'		=> true,
			'delete_published_pages'	=> true,
			'edit_others_pages'		=> true,
			'edit_pages'			=> true,
			'edit_private_pages'		=> true,
			'edit_published_pages'		=> true,
			'publish_pages'			=> true,
			'read_private_pages'		=> true,

			'delete_others_posts'		=> true,
			'delete_posts'			=> true,
			'delete_private_posts'		=> true,
			'delete_published_posts'	=> true,
			'edit_others_posts'		=> true,
			'edit_posts'			=> true,
			'edit_private_posts'		=> true,
			'edit_published_posts'		=> true,
			'publish_posts'			=> true,
			'read_private_posts'		=> true,
			'upload_files'			=> true,
		)
	);
}
add_action('admin_init', 'add_reserved_area_roles');

// CONFIGURO I PERMESSI DEI RUOLI CREATI
// controllo quali "admin" possono creare/modificare/cancellare un utente ...
// --------------------------------------------------------------------------
function my_get_allowed_roles( $user ) {
    $allowed = array();
    if ( in_array( 'administrator', $user->roles ) ) { // administrator can edit all roles
        $allowed = array_keys( $GLOBALS['wp_roles']->roles );
    } elseif ( in_array( 'area_riservata_gestore', $user->roles ) ) {
        $allowed[] = 'area_riservata_utente';
    }
    return $allowed;
}

// ... quali ruoli possono assegnare questi "admin" ...
// ----------------------------------------------------
function my_editable_roles( $roles ) {
    if ( $user = wp_get_current_user() ) {
        $allowed = my_get_allowed_roles( $user );
        foreach ( $roles as $role => $caps ) {
            if ( ! in_array( $role, $allowed ) )
                unset( $roles[ $role ] );
        }
    }
    return $roles;
}
add_filter( 'editable_roles', 'my_editable_roles' );

// ... e infine evito che gli "admin" possano creare/modificare/cancellare utenti oltre a quelli dei ruoli permessi
// ----------------------------------------------------------------------------------------------------------------
function my_map_meta_cap( $caps, $cap, $user_ID, $args ) {
    if ( ( $cap === 'edit_user' || $cap === 'delete_user' ) && $args ) {
        $the_user = get_userdata( $user_ID ); // The user performing the task
        $user     = get_userdata( $args[0] ); // The user being edited/deleted

        if ( $the_user && $user && $the_user->ID != $user->ID /* User can always edit self */ ) {
            $allowed = my_get_allowed_roles( $the_user );

            if ( array_diff( $user->roles, $allowed ) ) {
                // Target user has roles outside of our limits
                $caps[] = 'not_allowed';
            }
        }
    }

    return $caps;
}
add_filter( 'map_meta_cap', 'my_map_meta_cap', 10, 4 );

// --------------- CUSTOM POST PER AREA RISEVATA
// ---------------------------------------------
add_action('init', 'crea_contenuti');
function crea_contenuti() {
	$args = array(
		'labels'             => $labels,
		'public'             => true,
		//'rewrite'            => array( 'slug' => 'contenuti' ),
		'has_archive'        => true,
		'hierarchical'       => false,
		'supports'           => array(
			'title',
			'editor',
			'thumbnail',
			'comments'
	),
	'menu_icon' => 'dashicons-lock',
	'show_in_rest' => TRUE,
	);
	register_post_type('area-riservata', $args);
}
// ...rendo privato il CUSTOM POST
// -------------------------------
function force_type_private($post)
{
	if ( $post['post_type'] == 'area-riservata' ) {
		if ( $post['post_status'] == 'publish' ) {
			$post['post_status'] = 'private';
		} 
	}
	return $post;
}
add_filter('wp_insert_post_data', 'force_type_private');

// ... creare un metabox da far apparire nei post di tipo “area riservata” che permetta l’associazione al rispettivo destinatario
// ------------------------------------------------------------------------------------------------------------------------------
function users_meta_init(){
	add_meta_box("users-meta", "Visibilità Utenti", "users", "area-riservata", "normal", "high");
}
add_action("admin_init", "users_meta_init");


// LISTA DEGLI UTENTI
function users() {
	global $post;

	$custom = get_post_custom($post->ID);
	$users = isset($custom["users"][0]);
	
	$user_args  = array(
		// cerco solo gli utenti di tipo sottoscrittore
		'role' => 'area_riservata_utente',
		'orderby' => 'display_name'
	);
	
	// creo la WP_User_Query object
	$wp_user_query = new WP_User_Query($user_args);
	
	// richiamo i risultati
	$subscribers = $wp_user_query->get_results();
	
	// controllo i risultati
	if (!empty($subscribers)) {

		// l'attributo di name è la chiave del customfield
		echo "<select name='users'>";
		echo '<option value="all">Tutti</option>';
		
			// loop che mostra tutti i sottoscrittori
			foreach ($subscribers as $subscriber){
		
			// richiamo i dati dei sottoscrittori
			$subscriber_info = get_userdata($subscriber->ID);
			$subscriber_id = get_post_meta($post->ID, 'users', true);
		
				if($subscriber_id == $subscriber_info->ID) { 
					$subscriber_selected = 'selected="selected"'; 
				} else { 
					$subscriber_selected = ''; 
				}
				echo '<option value='.$subscriber_info->ID.' '.$subscriber_selected.'>'.$subscriber_info->display_name.'</option>';
			}
			echo "</select>";
		} else {
		echo 'No authors found';
	}
}

// SALVO IMPOSTAZIONE LISTA
add_action('save_post', 'save_userlist');

function save_userlist() {
	global $post;
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return $post->ID;
	}
	update_post_meta($post->ID, "users", $_POST["users"]);
}

// Creare una login per il riconoscimento degli utenti registrati all’area riservata
// ---------------------------------------------------------------------------------
// se: dati invalidi
function custom_login_failed( $username ) {
    $referrer = $_SERVER['HTTP_REFERER'];
    if ( !empty($referrer) && !strstr($referrer,'wp-login') && !strstr($referrer,'wp-admin') ) {
        wp_redirect( '/area-riservata?dati_errati_o_mancanti', 301 );
        // wp_redirect( home_url() );
   exit;
    }
}
add_action( 'wp_login_failed', 'custom_login_failed' );

// se: dati mancanti ( input vuoti )
function custom_authenticate( $user, $username, $password ) {
    if ( is_wp_error( $user ) && isset( $_SERVER[ 'HTTP_REFERER' ] ) && !strpos( $_SERVER[ 'HTTP_REFERER' ], 'wp-admin' ) && !strpos( $_SERVER[ 'HTTP_REFERER' ], 'wp-login.php' ) ) {
      $referrer = $_SERVER[ 'HTTP_REFERER' ];
      foreach ( $user->errors as $key => $error ) {
         if ( in_array( $key, array( 'empty_password', 'empty_username') ) ) {
            unset( $user->errors[ $key ] );
            $user->errors[ 'custom_'.$key ] = $error;
         }
      }
    }
    return $user;
}
add_filter('authenticate','custom_authenticate', 31, 3);

/*-----------------------------------------------------------------------------*/
/*--------------------------- fine AREA RISERVATA -----------------------------*/
/*-----------------------------------------------------------------------------*/


/*--- INIZO BLOCCO SHORTCODE ---*/

//--- INIZIO SHORTCODE STRUTTURALI basati su BOOTSTRAP 4

//--- inizio WRAP
add_shortcode("wrap","wrap_function");
function wrap_function($atts) {
	extract(
		shortcode_atts(array(
            'class' => 'w-100',
            'id' => '',
		), $atts)
	);
    if ($id) {
        $idStamp = 'id="'.$id.'" ';
    } else {
        $idStamp = '';
    }

	return 	'<div '.$idStamp.'class="wrap '.$class.'">';
}
//--- fine WRAP

//--- inizio CONTENITORE
add_shortcode("container","container_function");
function container_function($atts) {
	extract(
		shortcode_atts(array(
            'fluid' => '',
            'class' => '',
		), $atts)
	);
    if ($fluid) {
        $larg="-fluid";
    } else {
        $larg="";
    }
	return 	'<div class="container'.$larg.' '.$class.'">';
}
//--- fine CONTENITORE

//--- inizio RIGA
add_shortcode("row","row_function");
function row_function($atts) {
	extract(
		shortcode_atts(array(
            'class' => '',
		), $atts)
	);
    
	return 	'<div class="row '.$class.'">';
}
//--- fine RIGA

//--- inizio COLONNA
add_shortcode("col","col_function");
function col_function($atts) {
	extract(
		shortcode_atts(array(
            'class' => '',
		), $atts)
	);
    
    if ($class=="" or !$class) {
        $classe="col-12";
    } else {
        $classe=$class;
    }

	return 	'<div class="'.$classe.'">';
}
//--- fine COLONNA

//--- FINE SHORTCODE STRUTTURALI basati su BOOTSTRAP 4

//--- INIZIO SHORTCODE CAROSELLO
function crea_carosello($atts) {
    //creiamo/riceviamo gli attributi
    extract(shortcode_atts(array(
        'contenitore' => "largo",
        'stile_contenitore' => "mb-5",
        'num_slides' => 3,
        'tipo_sorgente' => "custom",
        'nome_sorgente' => "carosello",
        'codice_galleria' => "galleria",
        'zoom' => 0
    ), $atts));
    //Codice
    if ($contenitore == "largo" or $contenitore == "" or !$contenitore) {
        $contenitoreN = "container-fluid";
    } else {
        $contenitoreN = "container";
    }

    $contenutoCarosello = '<div class="' . $contenitoreN . ' ' . $stile_contenitore . ' px-0 carosello-shortcode-wrap">';
    $contenutoCarosello .= '<div id="carosello-shortcode-'. $codice_galleria . $post->ID . '" class="carousel slide" data-ride="carousel" data-pause="hover">';
    
    //deduco il tipo di sorgente
    if ($tipo_sorgente == "immagini") {    
        //CATTURO IL NUMERO E I NOMI DELLE IMMAGINI E LI METTO IN UNA LISTA
        // echo 'INIZIO TEST CATTURA IMGS CON FUNCTION<br>';
        // $media = get_attached_media( 'image' );
        // //var_dump($media);
        // foreach ($media as $i) {

        //     $image_attributes = wp_get_attachment_image_src( $i->ID, "full" );
        //     if ( $image_attributes ) {
        //         echo "<img src=\"$image_attributes[0]\" width=\"$image_attributes[1]\" height=\"$image_attributes[2]\" />";
        //     }
        //   }

        // echo 'FINE TEST CATTURA IMGS CON FUNCTION';

        $args = array(
            'post_type' => 'attachment',
            'numberposts' => -1,
            'post_status' => null,
            'post_parent' => $post->ID,
            'orderby' => 'title',
            'order' => 'ASC',
        );
    $attachments = get_posts($args);
    if ($attachments) {
        // echo 'att trovati<br>';
        $num_imgs=0;
        $lista_immagini=[];
        $lista_testi_alt=[];
        foreach ($attachments as $attachment) {
            // echo 'entrato nella routine<br>';
            $controllo_nome = apply_filters('the_title', $attachment->post_title);
            // echo 'start: '.$num_imgs.'<br>';
            // echo $controllo_nome.'<br>';
            if (strchr($controllo_nome, $codice_galleria) != false) {
                // echo 'inizio ciclo: '.$num_imgs.'<br>';
                // echo 'ricevo immagine: '.$controllo_nome.'...<br>';
                $img_id = $attachment->ID;
                $zoom_url_appo = wp_get_attachment_image_src($attachment->ID, 'full');
                $zoom_url = $zoom_url_appo[0];
                array_push($lista_immagini,$zoom_url);
                $testo_alt = $attachment-> _wp_attachment_image_alt;
                array_push($lista_testi_alt,$testo_alt);
                //echo 'img='.$lista_immagini[$num_imgs].'<br>';
                $num_imgs++;
            }
            
        }
        // echo 'img='.$lista_immagini[0].'<br>';
        // echo 'img='.$lista_immagini[1].'<br>';
        // echo 'img='.$lista_immagini[2].'<br>';
        // echo 'img='.$lista_immagini[3];
    }
    //NUMERO IMMAGINI=$num_imgs ; LISTA IMMAGINI=$lista_immagini
    //ORA CREO I PALLINI DEL CAROSELLO
    $contenutoCarosello .= '<ol class="carousel-indicators">';
    $pallini = 0;
    while ($pallini<$num_imgs) {
        $contenutoCarosello .= '<li data-target="#carosello-shortcode-'. $codice_galleria . $post->ID.'" data-slide-to="' . $pallini . '"></li>';
        $pallini++;
    }
    $contenutoCarosello .= '</ol>';
    //VISUALIZZO LE IMMAGINI NEGLI ITEM
    $contenutoCarosello .= '<div class="carousel-inner">';
    $immagini=0;
    while ($immagini<$num_imgs){
        $contenutoCarosello .= '<div class="carousel-item">';
        if ($zoom and $zoom !=0) {
            $contenutoCarosello .= '<a href="'.$lista_immagini[$immagini].'" data-lightbox="'.$codice_galleria.'" data-title="'.$lista_testi_alt[$immagini].'">';
        }
        $contenutoCarosello .= '<img src="'.$lista_immagini[$immagini].'" width="100%" height="auto" class="img-fluid">';
        if ($zoom and $zoom !=0) {
            $contenutoCarosello .= '</a>';
        }
        $contenutoCarosello .= '</div>';
        $immagini++;
    }
    $contenutoCarosello .= '</div>';
    //AGGIUNGO LE FRECCE
    if ($num_imgs > 0) {
        $contenutoCarosello .= '<a class="carousel-control-prev" href="#carosello-shortcode-'. $codice_galleria . $post->ID.'" role="button" data-slide="prev">';
        $contenutoCarosello .= '<span class="carousel-control-prev-icon" aria-hidden="true"></span>';
        $contenutoCarosello .= '<span class="sr-only">Previous</span>';
        $contenutoCarosello .= '</a>';
        $contenutoCarosello .= '<a class="carousel-control-next" href="#carosello-shortcode-'. $codice_galleria . $post->ID.'" role="button" data-slide="next">';
        $contenutoCarosello .= '<span class="carousel-control-next-icon" aria-hidden="true"></span>';
        $contenutoCarosello .= '<span class="sr-only">Next</span>';
        $contenutoCarosello .= '</a>';
    }
    //CONCLUDO
    $contenutoCarosello .= '</div><!--c1-->';
    $contenutoCarosello .= '</div><!--c2-->';

    //FINE CAROSELLO IMMAGINI
    } else {
    //deduco il tipo di sorgente se non è "immagini"
    if ($tipo_sorgente == "custom" or $tipo_sorgente == "" or !$tipo_sorgente) {
        if ($nome_sorgente == "" or !$nome_sorgente) {
            $nome_sorgente == "carosello";
        }
        $the_query_crea_carosello = new WP_Query(array('posts_per_page' => $num_slides, 'post_type' => $nome_sorgente));
    }
    if ($tipo_sorgente == "cat") {
        $the_query_crea_carosello = new WP_Query(array('posts_per_page' => $num_slides, 'category_name' => $nome_sorgente));
    }
    if ($tipo_sorgente == "tag") {
        $the_query_crea_carosello = new WP_Query(array('posts_per_page' => $num_slides, 'tag' => $nome_sorgente));
    }

    //carico i pallini, secondo le priorità di Bootstrap
    //if ($num_slides > 1) {
    if ($the_query_crea_carosello->have_posts()) {
        $contenutoCarosello .= '<ol class="carousel-indicators">';
        $pallini = 0;
        while ($the_query_crea_carosello->have_posts()) {
            $the_query_crea_carosello->the_post();
            $contenutoCarosello .= '<li data-target="#carosello-shortcode-'.$codice_galleria.'" data-slide-to="' . $pallini . '"></li>';
            $pallini++;
        }
        $contenutoCarosello .= '</ol>';
    } else {

    }
    //wp_reset_postdata();
    //} else {

    //}

    if ($the_query_crea_carosello->have_posts()):
        $contenutoCarosello .= '<div class="carousel-inner">';
        while ($the_query_crea_carosello->have_posts()): $the_query_crea_carosello->the_post();
            $contenuto_slide = apply_filters('the_content', get_the_content());
            $contenutoCarosello .= '<div class="carousel-item">';
            $contenutoCarosello .= $contenuto_slide;
            $contenutoCarosello .= '</div>';

        endwhile;
        $contenutoCarosello .= '</div>';
    else:
        $contenutoCarosello .= '<h2 class="text-center">Contenuto temporaneamente non disponibile</h2>';
    endif;

    if ($num_slides > 1) {
        $contenutoCarosello .= '<a class="carousel-control-prev" href="#carosello-shortcode-'.$codice_galleria.'" role="button" data-slide="prev">';
        $contenutoCarosello .= '<span class="carousel-control-prev-icon" aria-hidden="true"></span>';
        $contenutoCarosello .= '<span class="sr-only">Previous</span>';
        $contenutoCarosello .= '</a>';
        $contenutoCarosello .= '<a class="carousel-control-next" href="#carosello-shortcode-'.$codice_galleria.'" role="button" data-slide="next">';
        $contenutoCarosello .= '<span class="carousel-control-next-icon" aria-hidden="true"></span>';
        $contenutoCarosello .= '<span class="sr-only">Next</span>';
        $contenutoCarosello .= '</a>';
    }
    $contenutoCarosello .= '</div><!--c1-->';
    $contenutoCarosello .= '</div><!--c2-->';
}
    //wp_reset_postdata();
    //restituzione
    return $contenutoCarosello;
}
add_shortcode('carosello', 'crea_carosello');
//--- FINE SHORTCODE CAROSELLO

//INIZIO SHORTCODE GRIGLIA POSTS
function griglia_post($atts)
{
    extract(shortcode_atts(array(
        'id' => "",
        'category_name' => "blog",
        'num_posts' => 12,
        'main_img' => 1,
        'title' => 1,
        'classi_titoli' => "",
        'summary' => 1,
        'button' => 1,
        'classi_button' => "",
        'button_text' => "Leggi tutto...",
        'template' => "elenco-3-9",//griglia-3, griglia-4, elenco-5-5, elenco-no-foto
        // 'colonne_cell' => 12,
        // 'colonne_tablet' => 6,
        // 'colonne_md' => 4,
        // 'colonne_lg' => 3,
        'nome_artt' => "",
        'nota_finale' => "",
        'classi_nota_finale' => "",
        'offset' => 0,
        'data' => 0,
        'testo_alternativo' => "",
        'elem_pre_titolo' => ""
    ), $atts));
//Codice
    // $num_colonne_cell = $colonne_cell;
    // $num_colonne_tablet = $colonne_tablet;
    // $num_colonne_md = $colonne_md;
    // $num_colonne_lg = $colonne_lg;

    //template: elenco-3-9, griglia-3, griglia-4, elenco-5-5
    if ($template == "elenco-3-9" or $template =="" or !$template) {
        $classi_wrap = "col-12";
        $classi_row_open = "<div class='row'>";
        $classi_row_close = "</div>";
        $classi_img = "col-12 col-md-3";
        $taglia_img = "small";
        $grandezza_titolo = "h2";
        $classi_body_open = "<div class='col-12 col-md-9'>";
        $classi_body_close = "</div>";
        $allinea_bottone = "";
    } elseif ($template == "elenco-5-5") {
        $classi_wrap = "col-12";
        $classi_row_open = "<div class='row'>";
        $classi_row_close = "</div>";
        $classi_img = "col-12 col-md-6 text-right img-elenco-5-5";
        $taglia_img = "medium";
        $grandezza_titolo = "h2";
        $classi_body_open = "<div class='col-12 col-md-6'>";
        $classi_body_close = "</div>";
        $allinea_bottone = "";
    } elseif ($template == "griglia-3") {
        $classi_wrap = "col-12 col-md-4";
        $classi_row_open = "";
        $classi_row_close = "";
        $classi_img = "";
        $taglia_img = "full";
        $grandezza_titolo = "h4";
        $classi_body_open = "";
        $classi_body_close = "";
        $allinea_bottone = "text-center";
    } elseif ($template == "griglia-4") {
        $classi_wrap = "col-12 col-md-3";
        $classi_row_open = "";
        $classi_row_close = "";
        $classi_img = "";
        $taglia_img = "full";
        $grandezza_titolo = "h3";
        $classi_body_open = "";
        $classi_body_close = "";
        $allinea_bottone = "text-center";
    } elseif ($template == "elenco-no-foto") {
        $classi_wrap = "col-12 mb-3";
        $classi_row_open = "";
        $classi_row_close = "";
        $classi_img = "d-none";
        $taglia_img = "full";
        $grandezza_titolo = "p";
        $classi_body_open = "";
        $classi_body_close = "";
        $allinea_bottone = "text-left";
    }
    

    $contenuto = '';
    $contenuto_tot = '';

    global $post;
    if ($nome_artt != "") {
        //$args = array('posts_per_page' => $num_posts, 'name' => $nome_artt);
        $quali_artt = explode(",", $nome_artt);
        //$contenuto = $quali_artt[0];
        $tot = count($quali_artt);
        if ($tot == 0) {
            $contenuto_tot = $testo_alternativo;
        } else {
        for ($i = 1; $i <= $tot; $i++) {
            $num_ID = $i-1;
            $args = array('name' => $quali_artt[$num_ID]);

            $the_queryNA = new WP_Query( $args ); 
		    if ($the_queryNA->have_posts()) : 
            while ($the_queryNA->have_posts()) : $the_queryNA->the_post();
            
            //$contenuto .= $quali_artt[$num_ID];
            $plink = get_the_permalink();
            $contenuto = '<div class="'.$template.' '.$classi_wrap. '"><div class="post-griglia mb-3 '.$allinea_bottone.'">';
        $contenuto .= $classi_row_open;
        if ($main_img != 0) {
            $img_evidenza = get_the_post_thumbnail($post_id, $taglia_img , array( $post_id, $taglia_img, 'class' => 'img-fluid' ));
            $contenuto .= '<div class="img-evidenza '.$classi_img.'"><a href="' . $plink . '">'.$no_btn_pre . $img_evidenza . $no_btn_post .'</a></div>';//$no_btn_pre . $img_evidenza . $no_btn_post .
        }
        $contenuto .= $classi_body_open;
        if ($title != 0) {
            $titolo = get_the_title();
            $contenuto .= '<a href="' . $plink . '"><div class="shortcode-posts-wrap-titolo text-left"><'.$grandezza_titolo.' class="'.$classi_titoli.'">' . $elem_pre_titolo . $titolo . '</'.$grandezza_titolo.'></div></a>';
        }
        if ($summary != 0) {
            $riassunto = get_the_excerpt();
            $contenuto .= '<div class="riassunto-post-griglia riassunto-anteprima text-left">' . $riassunto . '</div>';
        }
        if ($button != 0) {
            $contenuto .= '<div class="shortcode-posts-wrap-button"><a class="'. $classi_button .'" href="' . $plink . '">' . $button_text . '</a></div>';
        }
        if ($nota_finale != "") {
            $contenuto .= '<h4 class="nota-finale '. $classi_nota_finale .'">'.$nota_finale.'</h4>';
        }    
        $contenuto .= $classi_body_close;
        $contenuto .= $classi_row_close;
        $contenuto .= '</div></div>';

        $contenuto_tot .= $contenuto;
        $contenuto = '';
            
            endwhile; 
		endif; 
			wp_reset_postdata();
        }
    }
    } else {
    $args = array('posts_per_page' => $num_posts, 'category_name' => $category_name, 'offset' => $offset);
    $myposts = get_posts($args);
    //echo 'numero post: '.$myposts; 
    if ($myposts) {
    foreach ($myposts as $post): setup_postdata($post);

    $plink = get_the_permalink();
            $contenuto = '<div class="'.$template.' '.$classi_wrap. '"><div class="post-griglia '.$allinea_bottone.'"><a href="'.$plink.'">';
        $contenuto .= $classi_row_open;
        if ($data != 0) {
            $data = get_the_date('d m Y');
        } else {
            $data = "";
        }
        if ($main_img != 0) {
            $img_evidenza = get_the_post_thumbnail($post_id, $taglia_img , array( $post_id, $taglia_img, 'class' => 'img-fluid' ));
            $contenuto .= '<div class="img-evidenza mb-2 '.$classi_img.'"><a href="' . $plink . '">'.$no_btn_pre . $img_evidenza . $no_btn_post .'</a></div>';//$no_btn_pre . $img_evidenza . $no_btn_post .
        }
        $contenuto .= $classi_body_open;
        if ($title != 0) {
            $titolo = get_the_title();
            $contenuto .= '<div class="shortcode-posts-wrap-titolo"><p class="mb-0 text-grigio"><small>'. $data .'</small></p><'.$grandezza_titolo.' class="'.$classi_titoli.'">' .$elem_pre_titolo. $titolo . '</'.$grandezza_titolo.'></div>';
        }
        if ($summary != 0) {
            $riassunto = get_the_excerpt();
            $contenuto .= '<div class="riassunto-post-griglia riassunto-anteprima" style="height:44px;overflow:hidden;">' . $riassunto . '</div>';
        }
        if ($button != 0) {
            $contenuto .= '<a class="my-3" href="' . $plink . '"><div class="shortcode-posts-wrap-button '.$classi_button .'">' . $button_text . '</div></a>';
        }
        if ($nota_finale != "") {
        $contenuto .= '<h4 class="nota-finale '. $classi_nota_finale .'">'.$nota_finale.'</h4>';
        }
        $contenuto .= $classi_body_close;
        $contenuto .= $classi_row_close;
        $contenuto .= '</a></div></div>';

        $contenuto_tot .= $contenuto;
        $contenuto = '';

        // $contenuto = '<div class="col-' . $num_colonne_cell . ' col-sm-' . $num_colonne_tablet . ' col-md-' . $num_colonne_tablet . ' col-lg-' . $num_colonne_md . ' col-xl-' . $num_colonne_lg . ' post-griglia">';
        // if ($main_img != 0) {
        //     $img_evidenza = get_the_post_thumbnail();
        //     $contenuto .= '<div class="img-evidenza"><a href="' . $plink . '">' . $img_evidenza . '</a></div>';
        // }
        // if ($title != 0) {
        //     $titolo = get_the_title();
        //     $contenuto .= '<h3 class="titolo-post-griglia">' . $titolo . '</h3>';
        // }
        // if ($summary != 0) {
        //     $riassunto = get_the_excerpt();
        //     $contenuto .= '<div class="riassunto-post-griglia">' . $riassunto . '</div>';
        // }
        // if ($button != 0) {
        //     $plink = get_the_permalink();
        //     $contenuto .= '<a class="btn btn-post-griglia" href="' . $plink . '">' . $button_text . '</a>';
        // }
        // $contenuto .= '</div>';

        // $contenuto_tot .= $contenuto;
        // $contenuto = '';

    endforeach;
    wp_reset_postdata();
} else {
    $contenuto_tot = $testo_alternativo;
}
}
//restituzione
    return '<div id="'.$id.'" class="row griglia-posts">' . $contenuto_tot . '</div>';
}
add_shortcode('posts', 'griglia_post');
//FINE SHORTCODE GRIGLIA POSTS

//INIZIO SHORTCODE GALLERIA
function galleria_foto($atts)
{
    extract(shortcode_atts(array(
        'codice_galleria' => "galleria",
        'zoom' => 0,
        'colonne_mob' => 12,
        'colonne_tablet' => 6,
        'colonne_md' => 4,
        'colonne_lg' => 3,
        'colonne_xl' => 3,
        'class' => '',
    ), $atts));
//Codice
    $num_colonne_mob = $colonne_mob;
    $num_colonne_tablet = $colonne_tablet;
    $num_colonne_md = $colonne_md;
    $num_colonne_lg = $colonne_lg;
    $num_colonne_xl = $colonne_xl;
    $args = array(
        'post_type' => 'attachment',
        'numberposts' => -1,
        'post_status' => null,
        'post_parent' => $post->ID,
        'orderby' => 'title',
        'order' => 'ASC',
    );
    $attachments = get_posts($args);
    $contenuto = '';
    $contenuto_tot = '';
    if ($attachments) {
        foreach ($attachments as $attachment) {
            $controllo_nome = apply_filters('the_title', $attachment->post_title);
            if (strchr($controllo_nome, $codice_galleria) != false) {
                $img_id = $attachment->ID;
                $zoom_url_app = wp_get_attachment_image_src($attachment->ID, 'full');
                $zoom_url = $zoom_url_app[0];
                $url_src_img_app = wp_get_attachment_image_src($attachment->ID, 'thumbnail');
                $url_src_img = $url_src_img_app[0];
                $text_alt = $attachment-> _wp_attachment_image_alt;
                $dida = $attachment->post_title;
                $contenuto = '<div class="' . $class . ' col-' . $num_colonne_mob . ' col-sm-' . $num_colonne_tablet . ' col-md-' . $num_colonne_md . ' col-lg-' . $num_colonne_lg . ' col-xl-' . $num_colonne_xl . ' gallerie mb-4">';
                if ($zoom == 1) {
                    $contenuto .= '<a href="' . $zoom_url . '" data-lightbox="' . $codice_galleria . '" data-title="' . $text_alt . '" >';
                }
                $contenuto .= '<img src="' . $url_src_img . '" alt="' . $text_alt . '" class="size-thumbnail wp-image-' . $img_id . ' img-fluid shadow" />';
                if ($zoom == 1) {
                    $contenuto .= '</a>';
                }
                // $contenuto .= '<div class="didascalia">' . $dida . '</div>';
                $contenuto .= '</div>';
                $contenuto_tot .= $contenuto;
                $contenuto = '';
            }
        }
    }

//restituzione
    return '<div class="row galleria">' . $contenuto_tot . '</div>';
}
add_shortcode('galleria', 'galleria_foto');
//FINE SHORTCODE GALLERIA

/*--- INIZIO SHORTCODE CHIAMA PAGINA ---*/
function chiama_pagina($atts)
{
    extract(shortcode_atts(array(
        'slug_pagina' => "",
    ), $atts));
//Codice

    $contenuto = '';
    $the_query = new WP_Query(array('pagename' => $slug_pagina));
    if ($the_query->have_posts()) {
        while ($the_query->have_posts()) {
            $the_query->the_post();
            $contenuto = get_the_content();
        }
        wp_reset_postdata();
    } else {

    }

//restituzione
    return $contenuto;
}
add_shortcode('pagina', 'chiama_pagina');
/*--- FINE SHORTCODE CHIAMA PAGINA ---*/

/*--- INIZIO SHORTCODE CHIAMA ARTICOLO ---*/
function chiama_articolo($atts)
{
    extract(shortcode_atts(array(
        'slug_articolo' => "",
    ), $atts));
//Codice

    $contenuto = '';
    $the_query = new WP_Query(array('name' => $slug_articolo));
    if ($the_query->have_posts()) {
        while ($the_query->have_posts()) {
            $the_query->the_post();
            $contenuto = get_the_content();
        }
        wp_reset_postdata();
    } else {

    }

//restituzione
    return $contenuto;
}
add_shortcode('articolo', 'chiama_articolo');
/*--- FINE SHORTCODE CHIAMA ARTICOLO ---*/

/*--- INIZIO SHORTCODE CHIAMA ULTIMO ARTICOLO ---*/
function chiama_ultimo_articolo($atts)
{
    extract(shortcode_atts(array(
        'category_name' => "blog",
    ), $atts));
//Codice

    $contenuto = '';
    $the_query = new WP_Query(array('category_name' => $category_name, 'posts_per_page' => 1));
    if ($the_query->have_posts()) {
        while ($the_query->have_posts()) {
            $the_query->the_post();
            $titolo = get_the_title();
            $riassunto = get_the_excerpt();
            $data = get_the_date('d m Y');
            $plink = get_the_permalink();
            //$img_evidenza = get_the_post_thumbnail($post_id, 'full' , array( $post_id, 'full', 'class' => 'img-fluid' ));
            $image_url = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full');
		    $bg = $image_url[0];
            $contenuto = '<div class="col-12 col-md-6"><a href="'.$plink.'"><div class="py-4 py-md-4 px-md-5">';
            $contenuto .= '<p class="mb-1 text-grigio"><small>'. $data .'</small></p>';
            $contenuto .= '<h4 class="mb-4">'. $titolo .'</h4>';
            $contenuto .= '<p class="text-grigio" style="line-height:1.3em;height:133px;overflow:hidden">'. $riassunto .'</p><p class="text-nero bold-500">Read More <i class="fas fa-chevron-right"></i></p>';
            $contenuto .= '</div></a></div>';
            $contenuto .= '<div class="col-12 col-md-6 miniatura-mob zoom" style="background-image:url('.$bg.');background-position:center"></div>';
        }
        wp_reset_postdata();
    } else {

    }

//restituzione
    return $contenuto;
}
add_shortcode('ultimo_articolo', 'chiama_ultimo_articolo');
/*--- FINE SHORTCODE CHIAMA ULTIMO ARTICOLO ---*/


/*--- INIZIO SHORTCODE PAGINAZIONE ---*/
function wpbeginner_numeric_posts_nav() {
 
    if( is_singular() )
        return;
 
    global $wp_query;
 
    /** Stop execution if there's only 1 page */
    if( $wp_query->max_num_pages <= 1 )
        return;
 
    $paged = get_query_var( 'paged' ) ? absint( get_query_var( 'paged' ) ) : 1;
    $max   = intval( $wp_query->max_num_pages );
 
    /** Add current page to the array */
    if ( $paged >= 1 )
        $links[] = $paged;
 
    /** Add the pages around the current page to the array */
    if ( $paged >= 3 ) {
        $links[] = $paged - 1;
        $links[] = $paged - 2;
    }
 
    if ( ( $paged + 2 ) <= $max ) {
        $links[] = $paged + 2;
        $links[] = $paged + 1;
    }
 
    echo '<div class="navigation d-flex justify-content-center"><ul class="d-flex align-items-center">'. "\n";
 
    /** Previous Post Link */
    if ( get_previous_posts_link() )
        printf( '<li>%s</li>' . "\n", get_previous_posts_link('<i class="fas fa-chevron-left fa-lg mr-2"></i>') );
 
    /** Link to first page, plus ellipses if necessary */
    /**if ( ! in_array( 1, $links ) ) {
        $class = 1 == $paged ? ' class="active"' : '';
 
        printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( 1 ) ), '1' );
 
        if ( ! in_array( 2, $links ) )
            echo '<li>…</li>';
    }*/
     /** Frase che indica a che pagina siamo */
    printf( '<li class="h5 text-black mb-0"><span class="bold-600">Pagina '.$paged.' di</span> '.$max.'</li>' );

    /** Link to current page, plus 2 pages in either direction if necessary */
    /**sort( $links );
    foreach ( (array) $links as $link ) {
        $class = $paged == $link ? ' class="active"' : '';
        printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( $link ) ), $link );
    }*/
 
    /** Link to last page, plus ellipses if necessary */
    /**if ( ! in_array( $max, $links ) ) {
        if ( ! in_array( $max - 1, $links ) )
            echo '<li>…</li>' . "\n";
 
        $class = $paged == $max ? ' class="active"' : '';
        printf( '<li%s><a href="%s">%s</a></li>' . "\n", $class, esc_url( get_pagenum_link( $max ) ), $max );
    }*/
 
    /** Next Post Link */
    if ( get_next_posts_link() )
        printf( '<li>%s</li>' . "\n", get_next_posts_link('<i class="fas fa-chevron-right fa-lg ml-2"></i>') );
 
    echo '</ul></div>' . "\n";
 
}
/*--- FINE SHORTCODE PAGINAZIONE ---*/

/*--- FINE BLOCCO SHORTCODE ---+/

/*--- INIZIO MENU CODIFICATI ---*/
function create_codemenu()
{
    register_post_type('codemenu',
        array(
            'labels' => array(
                'name' => __('Codemenu'),
                'singular_name' => __('Code menu'),
            ),
            'public' => true,
            'has_archive' => true,
            'supports' => array('title', 'editor'),
            'menu_icon' => 'dashicons-list-view',
        )
    );
}
add_action('init', 'create_codemenu');
/*--- FINE MENU CODIFICATI ---*/

/*--- INIZIO CAMPI PERSONALIZZATI PER CREAZIONE LANDING PAGE E AGGIUNTA CONTENUTI PRE E POST PAGINA ---*/

function campi_personalizzatiL_inner_custom_box($post)
{

    // Add an nonce field so we can check for it later.
    wp_nonce_field('campi_personalizzatiL_inner_custom_box', 'campi_personalizzatiL_inner_custom_box_nonce');

    //fasce negli articoli per creare landing page
    $land_pref_slug = get_post_meta($post->ID, 'land_pref_slug', true);
    $testata_pagina = get_post_meta($post->ID, 'testata_pagina', true);
    $pie_pagina = get_post_meta($post->ID, 'pie_pagina', true);
    //personalizzazione testata
    
    $testata_s_n = get_post_meta($post->ID, 'testata_s_n', true);
    $wrapClass = get_post_meta($post->ID, 'wrapClass', true);
    $wrapColore = get_post_meta($post->ID, 'wrapColore', true);
    $wrapImg = get_post_meta($post->ID, 'wrapImg', true);
    $containerLarg = get_post_meta($post->ID, 'containerLarg', true);
    $titoloClass = get_post_meta($post->ID, 'titoloClass', true);
    $sottotitoloTesto = get_post_meta($post->ID, 'sottotitoloTesto', true);
    $sottotitoloClass = get_post_meta($post->ID, 'sottotitoloClass', true);
    $fraseClass = get_post_meta($post->ID, 'fraseClass', true);
    $fraseTesto = get_post_meta($post->ID, 'fraseTesto', true);
    // inizio da cancellare
    // $titolo_s_n = get_post_meta($post->ID, 'titolo_s_n', true);
    // $testatina_s_n = get_post_meta($post->ID, 'testatina_s_n', true);
    // $sottotitolo = get_post_meta($post->ID, 'sottotitolo', true);
    // $testata_sfondo = get_post_meta($post->ID, 'testata_sfondo', true);
    // $nota_sotto_titolo = get_post_meta($post->ID, 'nota_sotto_titolo', true);
    // $colore_box = get_post_meta($post->ID, 'colore_box', true);
    // fine da cancellare
    ?>
<table style="width:100%;">
	<tr>
		<td width="30%"><h1>PERSONALIZZAZIONE DELLA TESTATA</h1>
        <p>La testata è costituita da: wrapper/container/titolo/sottotitolo/frase<br>
        Per ognuno di questi elementi è possibile personalizzare alcune caratteristiche<br>
        È possibile anche nascondere del tutto la testata e il titolo</p>
        </td>	
    </tr>
    <table width="100%">
        <tr>
        <td>Vuoi <strong>nascondere</strong> la testata e il titolo della pagina?</td>
        <td>
            <table>
                <tr>
                    <td>
                        <label>
        <?php if ($testata_s_n == "n") {?>
        nascondi <input type="radio" name="testata_s_n" value="n" class="form-control" checked>
        <?php } else {?>
            nascondi <input type="radio" name="testata_s_n" value="n" class="form-control">
        <?php }?>
                        </label>
                    </td>
                    <td>
                        <label>
        <?php if ($testata_s_n == "s") {?>
        mostra <input type="radio" name="testata_s_n" value="s" class="form-control" checked>
        <?php } else {?>
            mostra <input type="radio" name="testata_s_n" value="s" class="form-control">
        <?php }?>
                        </label>
                    </td>
                </tr>
            </table>
        </td>
        </tr>
        <tr>
            <td><strong>WRAPPER</strong></td>
        </tr>
        <tr style="background-color:#eee;">
            <td width="30%"><strong>Classi per il wrapper:</strong></td>
            <td width="70%"><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="wrapClass" value="<?php echo $wrapClass; ?>" id="wrapClass"></td>
        </tr>
        <tr>
			  <td width="30%"><strong>Immagine di sfondo nel wrapper (vale per l'intera testata)</strong><br><small>Carica in MEDIA l'immagine di sfondo, poi copia e incolla qui il titolo, ad esempio: <del>http://www.nomesito.com/wp-content/uploads/</del><strong>sfondo-testata.png</strong>.<br />ATTENZIONE: questa opzione funziona solo se è disattivata l'opzione "Organizza gli uploads sulla base di mese e anno" in MEDIA.</small></td>
			  <td width="70%"><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="wrapImg" value="<?php echo $wrapImg; ?>" id="wrapImg"></td>
		</tr>
        <tr style="background-color:#eee;">
			  <td width="30%"><strong>Colore di sfondo nel wrapper (vale per l'intera testata)</strong><br><small>Copia/incolla uno dei seguenti formati di colore e poi modifica i valori:<br>#000000 <em>colore pieno esadecimale</em><br>rgb(0,0,0) <em>colore pieno in RGB</em><br>rgba(0,0,0,0.3) <em>colore rgb + trasparenza (da 0.00 a 1.00)</em></small></td>
			  <td width="70%"><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="wrapColore" value="<?php echo $wrapColore; ?>" id="wrapColore"></td>
		</tr>
		<tr style="background-color:#eee;">
        <td>Larghezza del container:</td>
        <td>
            <table>
                <tr>
                    <td>
                        <label>
        <?php if ($containerLarg == "n") {?>
        centrato con margini laterali<input type="radio" name="containerLarg" value="n" class="form-control" checked>
        <?php } else {?>
            centrato con margini laterali<input type="radio" name="containerLarg" value="n" class="form-control">
        <?php }?>
                        </label>
                    </td>
                    <td>
                        <label>
        <?php if ($containerLarg == "s") {?>
        larghezza schermo <input type="radio" name="containerLarg" value="s" class="form-control" checked>
        <?php } else {?>
            larghezza schermo <input type="radio" name="containerLarg" value="s" class="form-control">
        <?php }?>
                        </label>
                    </td>
                </tr>
            </table>
        </td>
        </tr>
        <tr>
            <td><strong>TITOLO</strong></td>
        </tr>
        <tr style="background-color:#eee;">
			  <td width="30%"><strong>Classi CSS per il titolo</strong><br><small>Vedi classi Bootstrap per padding, margin, allineamento e colore testo (es.: "py-3 mt-5 text-center text-white")</small></td>
			  <td width="70%"><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="titoloClass" value="<?php echo $titoloClass; ?>" id="titoloClass"></td>
		</tr>
        <tr>
            <td><strong>SOTTOTITOLO</strong></td>
        </tr>
        <tr style="background-color:#eee;">
			  <td width="30%"><strong>Inserisci un testo per visualizzare il Sottotitolo o lascia in bianco per non visualizzarlo</strong></td>
			  <td width="70%"><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="sottotitoloTesto" value="<?php echo $sottotitoloTesto; ?>" id="sottotitoloTesto"></td>
		</tr>
        <tr>
			  <td width="30%"><strong>Classi CSS per il Sottotitolo</strong><br><small>Vedi classi Bootstrap per padding, margin, allineamento e colore testo (es.: "py-3 mt-5 text-center text-white")</small></td>
			  <td width="70%"><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="sottotitoloClass" value="<?php echo $sottotitoloClass; ?>" id="sottotitoloClass"></td>
		</tr>
        <tr>
            <td><strong>FRASE</strong></td>
        </tr>
        <tr style="background-color:#eee;">
			  <td width="30%"><strong>Inserisci un testo per visualizzare una Frase sotto al Sottotitolo o lascia in bianco per non visualizzarla</strong></td>
			  <td width="70%"><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="fraseTesto" value="<?php echo $fraseTesto; ?>" id="fraseTesto"></td>
		</tr>
        <tr>
			  <td width="30%"><strong>Classi CSS per la Frase</strong><br><small>Vedi classi Bootstrap per padding, margin, allineamento e colore testo (es.: "py-3 mt-5 text-center text-white")</small></td>
			  <td width="70%"><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="fraseClass" value="<?php echo $fraseClass; ?>" id="fraseClass"></td>
		</tr>

		  </table>
		  <tr><td><h1>VUOI AGGIUNGERE DEI CONTENUTI PRIMA DEL CONTENUTO DI QUESTA PAGINA?</h1></td></tr>
		  <tr><td><p>Crea nuovi contenuti alla voce "Pre-cont", e poi copia e incollane gli slug nel campo "PRE-CONT" qui sotto. Puoi incollare uno o più slug separandoli con una virgola (es.: "pre-cont-01,pre-cont-02"). Non inserire spazi e non mettere mai la virgola alla fine della lista di contenuti.<br />Lascia vuoto per non aggiungere pre-contenuto.</p></td></tr>
		  <table width="100%">
		  <tr style="background-color: #eee;">
			  <td width="30%">PRE-CONT:</td>
			  <td width="70%"><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="testata_pagina" value="<?php echo $testata_pagina; ?>" id="testata_pagina"></td>
		  </tr>
		  </table>
		  <tr><td><h1>VUOI AGGIUNGERE DEI CONTENUTI DOPO IL CONTENUTO DI QUESTA PAGINA?</h1></td></tr>
		  <tr><td><p>Crea nuovi contenuti alla voce "Post-cont", e poi copia e incollane gli slug nel campo "POST-CONT" qui sotto. Puoi incollare uno o più slug separandoli con una virgola (es.: "post-cont-01,post-cont-02"). Non inserire spazi e non mettere mai la virgola alla fine della lista di contenuti.<br />Lascia vuoto per non aggiungere post-contenuto.</p></td></tr>
		  <table width="100%">
		  <tr style="background-color: #eee;">
			  <td width="30%">POST-CONT:</td>
			  <td width="70%"><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="pie_pagina" value="<?php echo $pie_pagina; ?>" id="pie_pagina"></td>
		  </tr>
		  </table>
		  <tr><td><h1>TRASFORMA QUESTA PAGINA IN UNA LANDING PAGE</h1></td></tr>
		  <tr><td><p>Crea un nuovo set di preferenze in <strong><em>Preferenze/Aggiungi nuovo</em></strong>, poi copia lo slug e incollalo nel campo "SLUG PREFERENZA" qui sotto.<br />Lascia vuoto per non trasformare questa pagina in una landing page.</p></td></tr>
		  <table width="100%">
		  <tr style="background-color: #eee;">
			  <td width="30%">SLUG PREFERENZA:</td>
			  <td width="70%"><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="land_pref_slug" value="<?php echo $land_pref_slug; ?>" id="land_pref_slug"></td>
		  </tr>
		  </table>
	  </table>


	<?php }

function campi_personalizzatiL_add_custom_box()
{

    $screens = array(
        'page', // The post type you want this to show up on, can be post, page, or custom post type
        'normal', // The placement of your meta box, can be normal or side
        'high'); // The priority in which this will be displayed

    foreach ($screens as $screen) {

        add_meta_box(
            'meta-box-campi_personalizzatiL',
            'OPZIONI PAGINA', //** B **
            'campi_personalizzatiL_inner_custom_box',
            $screen
        );
    }
}
add_action('add_meta_boxes', 'campi_personalizzatiL_add_custom_box');

function campi_personalizzatiL_save_postdata($post_id)
{

    // Check if our nonce is set.
    if (!isset($_POST['campi_personalizzatiL_inner_custom_box_nonce'])) {
        return $post_id;
    }

    $nonce = $_POST['campi_personalizzatiL_inner_custom_box_nonce'];

    // Verify that the nonce is valid.
    if (!wp_verify_nonce($nonce, 'campi_personalizzatiL_inner_custom_box')) {
        return $post_id;
    }

    // If this is an autosave, our form has not been submitted, so we don't want to do anything.
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return $post_id;
    }

    // Check the user's permissions.
    if ('page' == $_POST['post_type']) {

        if (!current_user_can('edit_page', $post_id)) {
            return $post_id;
        }

    } else {

        if (!current_user_can('edit_post', $post_id)) {
            return $post_id;
        }

    }

    /* OK, its safe for us to save the data now. */

    // Sanitize user input.
    $mydata1L = sanitize_text_field($_POST['land_pref_slug']);
    $mytestatapagina = sanitize_text_field($_POST['testata_pagina']);
    $pie_pagina = sanitize_text_field($_POST['pie_pagina']);
    $my_testata_s_n = $_POST['testata_s_n'];
    $mywrapClass = sanitize_text_field($_POST['wrapClass']);
    $mywrapImg = sanitize_text_field($_POST['wrapImg']);
    $mywrapColore = sanitize_text_field($_POST['wrapColore']);
    $mycontainerLarg = $_POST['containerLarg'];
    $mytitoloClass = sanitize_text_field($_POST['titoloClass']);
    $mysottotitoloTesto = sanitize_text_field($_POST['sottotitoloTesto']);
    $mysottotitoloClass = sanitize_text_field($_POST['sottotitoloClass']);
    $myfraseTesto = sanitize_text_field($_POST['fraseTesto']);
    $myfraseClass = sanitize_text_field($_POST['fraseClass']);

    // Update the meta field in the database.
    update_post_meta($post_id, 'land_pref_slug', $mydata1L);
    update_post_meta($post_id, 'testata_pagina', $mytestatapagina);
    update_post_meta($post_id, 'pie_pagina', $pie_pagina);
    update_post_meta($post_id, 'testata_s_n', $my_testata_s_n);
    update_post_meta($post_id, 'wrapClass', $mywrapClass);
    update_post_meta($post_id, 'wrapImg', $mywrapImg);
    update_post_meta($post_id, 'wrapColore', $mywrapColore);
    update_post_meta($post_id, 'containerLarg', $mycontainerLarg);
    update_post_meta($post_id, 'titoloClass', $mytitoloClass);
    update_post_meta($post_id, 'sottotitoloTesto', $mysottotitoloTesto);
    update_post_meta($post_id, 'sottotitoloClass', $mysottotitoloClass);
    update_post_meta($post_id, 'fraseTesto', $myfraseTesto);
    update_post_meta($post_id, 'fraseClass', $myfraseClass);
}
add_action('save_post', 'campi_personalizzatiL_save_postdata');

/*--- FINE CAMPI PERSONALIZZATI PER CREAZIONE LANDING PAGE E AGGIUNTA CONTENUTI PRE E POST PAGINA ---*/

/*--- INIZIO CAMPI PERSONALIZZATI PER CALL TO ACTION (POST CONT) NEGLI ARTICOLI ---*/

function campi_personalizzatiL_inner_custom_box_articoli($post)
{

    // Add an nonce field so we can check for it later.
    wp_nonce_field('campi_personalizzatiL_inner_custom_box_articoli', 'campi_personalizzatiL_inner_custom_box_articoli_nonce');

    //fasce negli articoli per creare landing page

    $pie_pagina_articoli = get_post_meta($post->ID, 'pie_pagina_articoli', true);
    $testata_pagina = get_post_meta($post->ID, 'testata_pagina', true);
    ?>
	  <table style="width:100%;">
      <tr><td colspan="2"><h1>VUOI AGGIUNGERE DEI CONTENUTI PRIMA DEL CONTENUTO DI QUESTA PAGINA?</h1></td></tr>
		  <tr><td colspan="2"><p>Crea nuovi contenuti alla voce "Pre-cont", e poi copia e incollane gli slug nel campo "PRE-CONT" qui sotto. Puoi incollare uno o più slug separandoli con una virgola (es.: "pre-cont-01,pre-cont-02"). Non inserire spazi e non mettere mai la virgola alla fine della lista di contenuti.<br />Lascia vuoto per non aggiungere pre-contenuto.</p></td></tr>
		  
		  <tr style="background-color: #eee;">
			  <td width="30%">PRE-CONT:</td>
			  <td width="70%"><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="testata_pagina" value="<?php echo $testata_pagina; ?>" id="testata_pagina"></td>
		  </tr>
		  <tr><td colspan="2"><h1>VUOI AGGIUNGERE DEI CONTENUTI DOPO IL CONTENUTO DI QUESTA PAGINA?</h1></td></tr>
		  <tr><td colspan="2"><p>Crea nuovi contenuti alla voce "Post-cont", e poi copia e incollane gli slug nel campo "POST-CONT" qui sotto. Puoi incollare uno o più slug separandoli con una virgola (es.: "post-cont-01,post-cont-02"). Non inserire spazi e non mettere mai la virgola alla fine della lista di contenuti.<br />Lascia vuoto per non aggiungere post-contenuto.</p></td></tr>
		  
		  <tr style="background-color: #eee;">
			  <td width="30%">POST-CONT:</td>
			  <td width="70%"><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="pie_pagina_articoli" value="<?php echo $pie_pagina_articoli; ?>" id="pie_pagina_articoli"></td>
		  </tr>

	  </table>


	<?php }

function campi_personalizzatiL_add_custom_box_articoli()
{

    $screens = array(
        'post', // The post type you want this to show up on, can be post, page, or custom post type
        'normal', // The placement of your meta box, can be normal or side
        'high'); // The priority in which this will be displayed

    foreach ($screens as $screen) {

        add_meta_box(
            'meta-box-campi_personalizzatiA',
            'OPZIONI PAGINA', //** B **
            'campi_personalizzatiL_inner_custom_box_articoli',
            $screen
        );
    }
}
add_action('add_meta_boxes', 'campi_personalizzatiL_add_custom_box_articoli');

function campi_personalizzatiL_save_postdata_articoli($post_id)
{

    // Check if our nonce is set.
    if (!isset($_POST['campi_personalizzatiL_inner_custom_box_articoli_nonce'])) {
        return $post_id;
    }

    $nonce = $_POST['campi_personalizzatiL_inner_custom_box_articoli_nonce'];

    // Verify that the nonce is valid.
    if (!wp_verify_nonce($nonce, 'campi_personalizzatiL_inner_custom_box_articoli')) {
        return $post_id;
    }

    // If this is an autosave, our form has not been submitted, so we don't want to do anything.
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return $post_id;
    }

    // Check the user's permissions.
    if ('post' == $_POST['post_type']) {

        if (!current_user_can('edit_page', $post_id)) {
            return $post_id;
        }

    } else {

        if (!current_user_can('edit_post', $post_id)) {
            return $post_id;
        }

    }

    /* OK, its safe for us to save the data now. */

    // Sanitize user input.

    $pie_pagina_articoli = sanitize_text_field($_POST['pie_pagina_articoli']);
    $testata_pagina = sanitize_text_field($_POST['testata_pagina']);

    // Update the meta field in the database.
    update_post_meta($post_id, 'pie_pagina_articoli', $pie_pagina_articoli);
    update_post_meta($post_id, 'testata_pagina', $testata_pagina);

}
add_action('save_post', 'campi_personalizzatiL_save_postdata_articoli');

/*--- FINE CAMPI PERSONALIZZATI PER CALL TO ACTION (POST CONT) NEGLI ARTICOLI ---*/

/*--- INIZIO PRE-CONT ---*/
function create_precont()
{
    register_post_type('precont',
        array(
            'labels' => array(
                'name' => __('Precont'),
                'singular_name' => __('Pre-contenuto'),
            ),
            'public' => true,
            'has_archive' => true,
            'supports' => array('title', 'editor', 'thumbnail'),
            'menu_icon' => 'dashicons-pressthis',
        )
    );
}
add_action('init', 'create_precont');
/*--- FINE PRE-CONT ---*/

/*--- INIZIO POST-CONT ---*/
function create_postcont()
{
    register_post_type('postcont',
        array(
            'labels' => array(
                'name' => __('Postcont'),
                'singular_name' => __('Post-contenuto'),
            ),
            'public' => true,
            'has_archive' => true,
            'supports' => array('title', 'editor', 'thumbnail'),
            'menu_icon' => 'dashicons-pressthis',
        )
    );
}
add_action('init', 'create_postcont');
/*--- FINE POST-CONT ---*/

/*--- INIZIO CUSTOM-POST-TYPE per PREFERENZE ---*/
function create_preferenze()
{
    register_post_type('preferenze',
        array(
            'labels' => array(
                'name' => __('Preferenze'),
                'singular_name' => __('preferenza'),
            ),
            'public' => true,
            'has_archive' => true,
            'supports' => array('title'),
            'menu_icon' => 'dashicons-admin-tools',
        )
    );
}
add_action('init', 'create_preferenze');
/*--- FINE CUSTOM-POST-TYPE per PREFERENZE ---*/

/*--- CAMPI PERSONALIZZATI PER PREFERENZE---*/
 
function campi_personalizzati_inner_custom_box( $post ) {

    // Add an nonce field so we can check for it later.
    wp_nonce_field( 'campi_personalizzati_inner_custom_box', 'campi_personalizzati_inner_custom_box_nonce' );
  
    /*
     * Use get_post_meta() to retrieve an existing value
     * from the database and use the value for the form.
     */
       //testata
      $testata_larg_s_n = get_post_meta($post->ID, 'testata_larg_s_n', true);
      $testata_sfondo = get_post_meta($post->ID, 'testata_sfondo', true);
      //logo
      $logo = get_post_meta($post->ID, 'logo', true);
      $logo_xs = get_post_meta($post->ID, 'logo_xs', true);
      //menu
      $code_nome = get_post_meta($post->ID, 'code_nome', true);
      $mp_nome = get_post_meta($post->ID, 'mp_nome', true);
      $ms_nome = get_post_meta($post->ID, 'ms_nome', true);
      //carosello
      $carosello_larg = get_post_meta($post->ID, 'carosello_larg', true);
      $carosello_num_slides = get_post_meta($post->ID, 'carosello_num_slides', true);
      $carosello_id_alt = get_post_meta($post->ID, 'carosello_id_alt', true);
      //fasce
      $fasce_larg = get_post_meta($post->ID, 'fasce_larg', true);
      $fasce_slug_id = get_post_meta($post->ID, 'fasce_slug_id', true);
      $fasce_quali = get_post_meta($post->ID, 'fasce_quali', true);
      //cntenuto non trovato
      $page_404 = get_post_meta($post->ID, 'page_404', true);
      //footer
      $footer_larg_s_n = get_post_meta($post->ID, 'footer_larg_s_n', true);
      $footer_contenuto = get_post_meta($post->ID, 'footer_contenuto', true);
      $footer_widget_s_n = get_post_meta($post->ID, 'footer_widget_s_n', true);
      $footer_sfondo = get_post_meta($post->ID, 'footer_sfondo', true);
      ?>
      
      <table>
      <tr><td colspan="2"><h1>PREFERENZE PERSONALIZZATE</h1></td></tr>
      <tr><td colspan="2"><p style="color:#f00">ATTENZIONE: se stai creando il set di preferenze per la home page, devi intitolarlo <strong>home</strong> e anche il suo slug DEVE essere "home" (nel primo box di questa pagina)!</p></td></tr>
      <tr><td colspan="2"><h3>TESTATA</h3></td></tr>
      <tr style="background-color:#eee;">
      <td><strong>Testata a piena larghezza?</strong></td>
      
      <td>
          <table>
              <tr>
                  <td>
                      <label>
      <?php if($testata_larg_s_n=="s") {?>
      sì <input type="radio" name="testata_larg_s_n" value="s" checked>
      <?php } else { ?>
        sì <input type="radio" name="testata_larg_s_n" value="s"> 
      <?php } ?>
                      </label>
                  </td>
                      <td>
                      <label>
      <?php if($testata_larg_s_n=="n") {?>
        no <input type="radio" name="testata_larg_s_n" value="n" checked>
      <?php } else { ?>
        no <input type="radio" name="testata_larg_s_n" value="n"> 
      <?php } ?>
                      </label>
                  </td>
              </tr>
          </table>
      </td>
      
      </tr>
      <tr>
      <td><strong>Immagine di sfondo per testata</strong><br /><small>Carica in MEDIA l'immagine di sfondo, poi copia e incolla qui il titolo, ad esempio: <del>http://www.nomesito.com/wp-content/uploads/</del><strong>sfondo-testata.png</strong>.<br />ATTENZIONE: questa opzione funziona solo se è disattivata l'opzione "Organizza gli uploads sulla base di mese e anno" in MEDIA.</small></td>
      <td><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="testata_sfondo" value="<?php echo $testata_sfondo; ?>" id="testata_sfondo"></td>
      </tr>
      
      <tr><td colspan="2"><h3>LOGO</h3></td></tr>
      <tr><td colspan="2"><small><em>IMPORTANTE:</em> si prega di togliere la spunta a "Organizza gli upload in cartelle sulla base di mese e anno" in IMPOSTAZIONI / MEDIA</small></td></tr>
      <tr>
      <td><strong>LOGO per tablet, portatili e grandi schermi</strong></td>
      <td><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="logo" value="<?php echo $logo; ?>" class="form-control" id="logo"></td>
      </tr>
      <tr><td colspan="2"><small>Carica in MEDIA l'immagine del logo, poi copia e incolla qui il titolo, ad esempio: <del>http://www.nomesito.com/wp-content/uploads/</del><strong>logo-big.png</strong></small></td></tr>
      <tr style="background-color:#eee;">
      <td><strong>LOGO per smartphone</strong></td>
      <td><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="logo_xs" value="<?php echo $logo_xs; ?>" class="form-control" id="logo_xs"></td>
      </tr>
      <tr style="background-color:#eee;"><td colspan="2"><small><em>SUGGERIMENTO:</em> utilizzare un file di dimensione 512x512 pixel e poi aggiungerlo anche in ASPETTO / PERSONALIZZA / DENOMINAZIONE SITO -> Seleziona un'immagine</small></td></tr>
      <tr><td colspan="2"><h3>MENU</h3></td></tr>
      <tr style="background-color:#eee;">
    <td><strong>Nome Code Menu</strong><br /><em>Crea uno o più menu dalla voce Code Menu. Poi scrivi qui lo slug del Code Menu che vuoi visualizzare (lascia vuoto per non visualizzare nessun Code Menu).</em></td>
    <td><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="code_nome" value="<?php echo $code_nome; ?>" class="form-control" id="code_nome"></td>
    </tr>
      <tr style="background-color:#eee;">
      <td><strong>Nome menu principale</strong><br /><em>Crea un menu in: ASPETTO/MENU. Poi scrivi il nome qui (lascia vuoto per non visualizzare un menu principale).</em></td>
      <td><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="mp_nome" value="<?php echo $mp_nome; ?>" class="form-control" id="mp_nome"></td>
      </tr>
      
      <tr>
      <td><strong>Nome menu secondario</strong><br /><em>Crea un menu in: ASPETTO/MENU. Poi scrivi il nome qui (lascia vuoto per non visualizzare un menu principale).</em></td>
      <td><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="ms_nome" value="<?php echo $ms_nome; ?>" class="form-control" id="ms_nome"></td>
      </tr>
      
      <tr><td colspan="2"><h3>CAROSELLO</h3></td></tr>
      
      <tr>
      <td>Numero di slide per il carosello.<br />Inserisci 0 (zero) per non visualizzare alcun carosello.</td>
      <td><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="carosello_num_slides" value="<?php echo $carosello_num_slides; ?>" class="form-control" id="carosello_num_slides"></td>
      </tr>
      
      <tr>
      <td width="50%"><strong>Contenuto alternativo al carosello</strong><br /><small>Se vuoi visualizzare un contenuto fisso al posto del carosello inserisci l'id del contenuto desiderato (pagina o articolo). Esempio: "44"</td>
      <td><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="carosello_id_alt" value="<?php echo $carosello_id_alt; ?>" class="form-control" id="carosello_id_alt"></td>
      </tr>
      
      <tr style="background-color:#eee;">
      <td>Carosello o contenuto a piena larghezza?</td>
      
      <td>
          <table>
              <tr>
                  <td>
                      <label>
      <?php if($carosello_larg=="s") {?>
      sì <input type="radio" name="carosello_larg" value="s" class="form-control" checked>
      <?php } else { ?>
        sì <input type="radio" name="carosello_larg" value="s" class="form-control"> 
      <?php } ?>
                      </label>
                  </td>
                      <td>
                      <label>
      <?php if($carosello_larg=="n") {?>
        no <input type="radio" name="carosello_larg" value="n" class="form-control" checked>
      <?php } else { ?>
        no <input type="radio" name="carosello_larg" value="n" class="form-control"> 
      <?php } ?>
                      </label>
                  </td>
              </tr>
          </table>
      </td>
      
      </tr>
  
      <tr><td colspan="2"><h3>FASCE</h3><br />
      
          <tr style="background-color:#eee;">
      <!-- <td colspan="2">Vuoi le fasce a piena larghezza? Allora utilizza la classe "<em>container-fluid</em>" di Bootstrap 4 nel contenuto delle pagine.</td> -->
      <td>Vuoi le fasce a piena larghezza?</td>
      <td>
          <table>
              <tr>
                  <td>
                      <label>
      <?php if($fasce_larg=="s") {?>
      sì <input type="radio" name="fasce_larg" value="s" class="form-control" checked>
      <?php } else { ?>
        sì <input type="radio" name="fasce_larg" value="s" class="form-control"> 
      <?php } ?>
                      </label>
                  </td>
                      <td>
                      <label>
      <?php if($fasce_larg=="n") {?>
        no <input type="radio" name="fasce_larg" value="n" class="form-control" checked>
      <?php } else { ?>
        no <input type="radio" name="fasce_larg" value="n" class="form-control"> 
      <?php } ?>
                      </label>
                  </td>
              </tr>
          </table>
      </td> 
      
      </tr>
      
      
      Le fasce sono delle pagine appositamente formattate che verranno pubblicate in sequenza una sotto l'altra.</td></tr>
      <tr>
      <td>Vuoi indicare le fasce (pagine) mediante gli slug (permalink) o gli ID?</td>
      <td>
          <table>
              <tr>
                  <td>
                      <label>
      <?php if($fasce_slug_id=="s") {?>
      slug <input type="radio" name="fasce_slug_id" value="s" class="form-control" checked>
      <?php } else { ?>
      slug <input type="radio" name="fasce_slug_id" value="s" class="form-control"> 
      <?php } ?>
                      </label>
                  </td>
                      <td>
                      <label>
      <?php if($fasce_slug_id=="i") {?>
      ID <input type="radio" name="fasce_slug_id" value="i" class="form-control" checked>
      <?php } else { ?>
      ID <input type="radio" name="fasce_slug_id" value="i" class="form-control"> 
      <?php } ?>
                      </label>
                  </td>
              </tr>
          </table>
      </td>
      </tr>
      <tr style="background-color: #eee;">
      <td><strong>Specifica le fasce (pagine) che vuoi visualizzare in sequenza</strong><br /><small>Indica gli ID o gli slug delle pagine da visualizzare, separati da una virgola e senza spazi (es.: "22,37,41" oppure "contatti,mia-pagina,pagina-aziendale").<br />Lasciare vuoto per non inserire alcuna fascia (pagina). È possibile inserire solo ID o slug di pagine (non articoli).</small></td>
      <td><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="fasce_quali" value="<?php echo $fasce_quali; ?>" class="form-control" id="fasce_quali"></td>
      </tr>
      
  
  
      
      <tr><td colspan="2"><h3>FOOTER</h3></td></tr>
      <tr>
      <td>Footer a piena larghezza?</td>
      <td>
          <table>
              <tr>
                  <td>
                      <label>
      <?php if($footer_larg_s_n=="s") {?>
      sì <input type="radio" name="footer_larg_s_n" value="s" checked>
      <?php } else { ?>
        sì <input type="radio" name="footer_larg_s_n" value="s"> 
      <?php } ?>
                      </label>
                  </td>
                      <td>
                      <label>
      <?php if($footer_larg_s_n=="n") {?>
        no <input type="radio" name="footer_larg_s_n" value="n" checked>
      <?php } else { ?>
        no <input type="radio" name="footer_larg_s_n" value="n"> 
      <?php } ?>
                      </label>
                  </td>
              </tr>
          </table>
      </td>
      </tr>
      <tr style="background-color: #eee;">
      <td><strong>Inserire un contenuto nel footer</strong><br /><small>Specificare lo slug (permalink) della pagina da visualizzare.<br />Lasciare vuoto per non inserire alcun contenuto. È possibile inserire solo lo slug di <strong>una</strong> pagina (non articolo).</small></td>
      <td><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="footer_contenuto" value="<?php echo $footer_contenuto; ?>"  id="footer_contenuto"></td>
      </tr>
      
      <tr>
      <td><strong>Inserire un'immagine di sfondo nel footer</strong><br /><small>Carica in MEDIA l'immagine da utilizzare per lo sfondo, poi copia e incolla qui il titolo, ad esempio: <del>http://www.nomesito.com/wp-content/uploads/</del><strong>sfondo-footer.png</strong></small></td>
      <td><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="footer_sfondo" value="<?php echo $footer_sfondo; ?>"  id="footer_sfondo"></td>
      </tr>
      
      <tr style="background-color: #eee;">
      <td>Attivare 3 aree widget?</td>
      <td>
          <table>
              <tr>
                  <td>
                      <label>
      <?php if($footer_widget_s_n=="s") {?>
      sì <input type="radio" name="footer_widget_s_n" value="s" checked>
      <?php } else { ?>
        sì <input type="radio" name="footer_widget_s_n" value="s"> 
      <?php } ?>
                      </label>
                  </td>
                      <td>
                      <label>
      <?php if($footer_widget_s_n=="n") {?>
        no <input type="radio" name="footer_widget_s_n" value="n" checked>
      <?php } else { ?>
        no <input type="radio" name="footer_widget_s_n" value="n"> 
      <?php } ?>
                      </label>
                  </td>
              </tr>
          </table>
      </td>
      </tr>
      
      <tr><td colspan="2"><h3>PAGINA 404</h3></td></tr>
      
      <tr>
      <td><strong>Pagina "Non trovato"</strong><br /><small>Indicare lo slug (permalink) della pagina da visualizzare in caso di errore 404, cioè: contenuto non più disponibile o errore di digitazione nell'url da parte del visitatore. È possibile inserire solo lo slug di <strong>una</strong> pagina (non articolo).</td>
      <td><input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);" name="page_404" value="<?php echo $page_404; ?>" id="page_404"></td>
      </tr>
      
      </table>
  
    <?php
  
  }
  
  
  /**
   * Adds a box to the main column on the Post and Page edit screens.
   */
  function campi_personalizzati_add_custom_box() {
  
      $screens = array( 
                  'preferenze', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 						// The placement of your meta box, can be normal or side
                  'high' );						// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzati',
                  'Crea un set di preferenze', //** B **
                  'campi_personalizzati_inner_custom_box',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_box' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdata( $post_id ) {
  
    /*
     * We need to verify this came from the our screen and with proper authorization,
     * because save_post can be triggered at other times.
     */
  
    // Check if our nonce is set.
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_nonce'];
  
    // Verify that the nonce is valid.
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box' ) )
        return $post_id;
  
    // If this is an autosave, our form has not been submitted, so we don't want to do anything.
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    // Check the user's permissions.
    if ( 'preferenze' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
  
    /* OK, its safe for us to save the data now. */
  
      
    // Sanitize user input.
      $mydata0_1 = sanitize_text_field( $_POST['testata_larg_s_n'] );
      $mydata0_2 = sanitize_text_field( $_POST['testata_sfondo'] );
      $mydata1 = sanitize_text_field( $_POST['logo'] );
      $mydata2 = sanitize_text_field( $_POST['logo_xs'] );
      $mydatam_1 = sanitize_text_field($_POST['code_nome']);
      $mydatam_2 = sanitize_text_field( $_POST['mp_nome'] );
      $mydatam_4 = sanitize_text_field( $_POST['ms_nome'] );
      $mydata4 = sanitize_text_field( $_POST['carosello_num_slides'] );
      $mydata4_1 = sanitize_text_field( $_POST['carosello_id_alt'] );
      $mydata4_2 = sanitize_text_field( $_POST['carosello_larg'] );
      $mydata6 = sanitize_text_field( $_POST['fasce_quali'] );
      $mydata6_1 = sanitize_text_field( $_POST['fasce_slug_id'] );
      $mydata6_2 = sanitize_text_field( $_POST['fasce_larg'] );
      $mydata9 = sanitize_text_field( $_POST['page_404'] );
      $mydata10_1 = $_POST['footer_larg_s_n'];
      $mydata10_2 = sanitize_text_field( $_POST['footer_contenuto'] );
      $mydata10_3 = $_POST['footer_widget_s_n'];
      $mydata10_4 = sanitize_text_field( $_POST['footer_sfondo']);
    // Update the meta field in the database.
    update_post_meta( $post_id, 'testata_larg_s_n', $mydata0_1 );
    update_post_meta( $post_id, 'testata_sfondo', $mydata0_2 );
    update_post_meta( $post_id, 'logo', $mydata1 );
    update_post_meta( $post_id, 'logo_xs', $mydata2 );
    update_post_meta($post_id, 'code_nome', $mydatam_1);
    update_post_meta( $post_id, 'mp_nome', $mydatam_2 );
    update_post_meta( $post_id, 'ms_s_n', $mydatam_3 );
    update_post_meta( $post_id, 'ms_nome', $mydatam_4 );
    update_post_meta( $post_id, 'carosello_num_slides', $mydata4 );
    update_post_meta( $post_id, 'carosello_id_alt', $mydata4_1 );
    update_post_meta( $post_id, 'carosello_larg', $mydata4_2 );
    update_post_meta( $post_id, 'fasce_quali', $mydata6 );
    update_post_meta( $post_id, 'fasce_slug_id', $mydata6_1 );
    update_post_meta( $post_id, 'fasce_larg', $mydata6_2 );
    update_post_meta( $post_id, 'page_404', $mydata9 );
    update_post_meta( $post_id, 'footer_larg_s_n', $mydata10_1 );
    update_post_meta( $post_id, 'footer_contenuto', $mydata10_2 );
    update_post_meta( $post_id, 'footer_widget_s_n', $mydata10_3 );
    update_post_meta( $post_id, 'footer_sfondo', $mydata10_4 );
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdata' );
  /*---FINE CAMPI PERSONALIZZATI PER PREFERENZE---*/

/*---INIZIO CAMPI PERSONALIZZATI PER CATEGORY-CATEGORIE-CATEGORIA ---*/
add_action('category_add_form_fields', 'category_metabox_add', 10, 1);
add_action('category_edit_form_fields', 'category_metabox_edit', 10, 1);

function category_metabox_add($tag)
{?>
	<div class="form-field">
		<label for="image_cat"><?php _e('Immagine sfondo per titolo categoria')?></label>
		<input name="image_cat" id="image_cat" type="text" value="" size="40" aria-required="true" />
		<p class="description"><?php _e('Immagine utilizzata come sfondo del titolo. Caricare immagine in MEDIA e riportare solo il nome file senza url.');?></p>
	</div>
	<div class="form-field">
		<label for="testo_cat"><?php _e('Testo sottotitolo')?></label>
		<input name="testo_cat" id="testo_cat" type="text" value="" size="40" aria-required="true" />
	</div>
	<div class="form-field">
		<label for="colore_cat"><?php _e('Colore della categoria')?></label>
		<input name="colore_cat" id="colore_cat" type="text" value="" size="40" aria-required="true" />
		<p class="description"><?php _e('Inserire solo i numeri del valore esadecimale senza il simbolo #. Es.: ff0000 e non #ff0000');?></p>
	</div>
	<div class="form-field">
		<label for="icona_cat"><?php _e('Icona categoria')?></label>
		<input name="icona_cat" id="icona_cat" type="text" value="" size="40" aria-required="true" />
		<p class="description"><?php _e('Immagine utilizzata come icona nel menu e nella pagina di categoria. Caricare immagine 512px di larghezza in MEDIA e riportare solo il nome file senza url.');?></p>
	</div>
<?php }

function category_metabox_edit($tag)
{?>
	<tr class="form-field">
		<th scope="row" valign="top">
			<label for="image_cat"><?php _e('Immagine per categoria');?></label>
		</th>
		<td>
			<input name="image_cat" id="image_cat" type="text" value="<?php echo get_term_meta($tag->term_id, 'image_cat', true); ?>" size="40" aria-required="true" />
			<p class="description"><?php _e('Immagine utilizzata come sfondo del titolo. Caricare immagine in MEDIA e riportare solo il nome file senza url.');?></p>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row" valign="top">
			<label for="testo_cat"><?php _e('Testo sottotitolo');?></label>
		</th>
		<td>
			<input name="testo_cat" id="testo_cat" type="text" value="<?php echo get_term_meta($tag->term_id, 'testo_cat', true); ?>" size="40" aria-required="true" />
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row" valign="top">
			<label for="colore_cat"><?php _e('Colore della categoria');?></label>
		</th>
		<td>
			<input name="colore_cat" id="colore_cat" type="text" value="<?php echo get_term_meta($tag->term_id, 'colore_cat', true); ?>" size="40" aria-required="true" />
			<p class="description"><?php _e('Inserire solo i numeri del valore esadecimale senza il simbolo #. Es.: ff0000 e non #ff0000');?></p>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row" valign="top">
			<label for="icona_cat"><?php _e('Icona categoria');?></label>
		</th>
		<td>
			<input name="icona_cat" id="icona_cat" type="text" value="<?php echo get_term_meta($tag->term_id, 'icona_cat', true); ?>" size="40" aria-required="true" />
			<p class="description"><?php _e('Immagine utilizzata come icona nel menu e nella pagina di categoria. Caricare immagine 512px di larghezza in MEDIA e riportare solo il nome file senza url.');?></p>
		</td>
	</tr>
<?php }

add_action('created_category', 'save_category_metadata', 10, 1);
add_action('edited_category', 'save_category_metadata', 10, 1);

function save_category_metadata($term_id)
{
    if (isset($_POST['image_cat'])) {
        update_term_meta($term_id, 'image_cat', $_POST['image_cat']);
    }

    if (isset($_POST['citazione_testo'])) {
        update_term_meta($term_id, 'testo_cat', $_POST['testo_cat']);
    }

    if (isset($_POST['colore_cat'])) {
        update_term_meta($term_id, 'colore_cat', $_POST['colore_cat']);
    }

    if (isset($_POST['icona_cat'])) {
        update_term_meta($term_id, 'icona_cat', $_POST['icona_cat']);
    }

}
/*---FINE CAMPI PERSONALIZZATI PER CATEGORY-CATEGORIE-CATEGORIA ---*/

// CUSTOM-POST-TYPE per CAROSELLO
function create_carosello()
{
    register_post_type('carosello',
        array(
            'labels' => array(
                'name' => __('Carosello'),
                'singular_name' => __('Slide'),
            ),
            'public' => true,
            'has_archive' => true,
            'supports' => array('title', 'editor', 'thumbnail'),
            'menu_icon' => 'dashicons-slides',
        )
    );
}
add_action('init', 'create_carosello');
// fine custom post

function yon_setup()
{
    load_theme_textdomain('yon', get_template_directory() . '/languages');
    add_theme_support('automatic-feed-links');
    add_theme_support('post-thumbnails');
    global $content_width;
    if (!isset($content_width)) {
        $content_width = 640;
    }

    register_nav_menus(
        array('main-menu' => __('Main Menu', 'yon'))
    );
}
add_action('wp_enqueue_scripts', 'yon_load_scripts');
function yon_load_scripts()
{
    wp_enqueue_script('jquery');
}
add_action('comment_form_before', 'yon_enqueue_comment_reply_script');
function yon_enqueue_comment_reply_script()
{
    if (get_option('thread_comments')) {wp_enqueue_script('comment-reply');}
}
add_filter('the_title', 'yon_title');
function yon_title($title)
{
    if ($title == '') {
        return '&rarr;';
    } else {
        return $title;
    }
}
add_filter('wp_title', 'yon_filter_wp_title');
function yon_filter_wp_title($title)
{
    return $title . esc_attr(get_bloginfo('name'));
}

function wpdocs_excerpt_more($more)
{
    return ' ';
}
add_filter('excerpt_more', 'wpdocs_excerpt_more');

function wpdocs_custom_excerpt_length($length)
{
    return 25;
}
add_filter('excerpt_length', 'wpdocs_custom_excerpt_length', 999);

add_action('widgets_init', 'yon_widgets_init');
function yon_widgets_init()
{
    register_sidebar(array(
        'name' => __('Sidebar Widget Area', 'yon'),
        'id' => 'primary-widget-area',
        'before_widget' => '<li id="%1$s" class="widget-container %2$s">',
        'after_widget' => "</li>",
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
    register_sidebar(array(
        'name' => __('Sidebar Widget Home', 'yon'),
        'id' => 'widget-home',
        'before_widget' => '<li id="%1$s" class="widget-container %2$s">',
        'after_widget' => '</li><div class="clearfix"></div>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
    register_sidebar(array(
        'name' => __('Footer center', 'yon'),
        'id' => 'footer-center',
        'before_widget' => '<li id="%1$s" class="widget-container %2$s">',
        'after_widget' => "</li>",
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
    register_sidebar(array(
        'name' => __('Footer sinsitra', 'yon'),
        'id' => 'footer-sx',
        'before_widget' => '<li id="%1$s" class="widget-container %2$s">',
        'after_widget' => "</li>",
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
    register_sidebar(array(
        'name' => __('Footer destra', 'yon'),
        'id' => 'footer-dx',
        'before_widget' => '<li id="%1$s" class="widget-container %2$s">',
        'after_widget' => "</li>",
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
}
function yon_custom_pings($comment)
{
    $GLOBALS['comment'] = $comment;
    ?>
<li <?php comment_class();?> id="li-comment-<?php comment_ID();?>"><?php echo comment_author_link(); ?></li>
<?php
}
add_filter('get_comments_number', 'yon_comments_number');
function yon_comments_number($count)
{
    if (!is_admin()) {
        global $id;
        $comments_by_type = &separate_comments(get_comments('status=approve&post_id=' . $id));
        return count($comments_by_type['comment']);
    } else {
        return $count;
    }

}