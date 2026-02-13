<?php
/**
 * Versione file functions: aggiorna questo valore dopo ogni modifica e ricarica.
 * In admin, aggiungi ?check_functions=1 all'URL per vedere in fondo alla pagina
 * "Functions caricato: YON_FUNC_20250203" e verificare che il server usi questo file.
 */
if ( ! defined( 'YON_FUNCTIONS_VERSION' ) ) {
    define( 'YON_FUNCTIONS_VERSION', 'YON_FUNC_20250203' );
}

add_action('after_setup_theme', 'yon_setup');

// Debug: in admin mostra quale function.php è caricata (usa ?check_functions=1 in URL oppure in wp-config.php: define('YON_CHECK_FUNCTIONS', true); )
add_action( 'admin_notices', function() {
    $mostra = ( isset( $_GET['check_functions'] ) && $_GET['check_functions'] === '1' ) || ( defined( 'YON_CHECK_FUNCTIONS' ) && YON_CHECK_FUNCTIONS );
    if ( ! $mostra ) {
        return;
    }
    $v = defined( 'YON_FUNCTIONS_VERSION' ) ? YON_FUNCTIONS_VERSION : 'non definita';
    $tema = function_exists( 'wp_get_theme' ) ? wp_get_theme()->get( 'Name' ) : 'n/d';
    echo '<div class="notice notice-info" style="margin:12px 0 0 0; padding:14px 18px; font-size:14px; border-left-color:#2271b1;"><p style="margin:0;"><strong>Functions tema Yon:</strong> caricato <code>' . esc_html( $v ) . '</code> &nbsp;|&nbsp; Tema attivo: <code>' . esc_html( $tema ) . '</code> &nbsp;|&nbsp; File: <code>' . esc_html( __FILE__ ) . '</code></p></div>';
}, 1 );

// DRIVE S3
// require_once(get_template_directory() . '/includes/s3-custom-post-types.php');
require_once(get_template_directory() . '/includes/s3-rewrite-rules.php');
require_once(get_template_directory() . '/includes/s3-cartelle-functions.php');

// //* INIZIO PERSONALIZZAZIONE LOGO NEL LOGIN

// //* Personalizzare l'immagine nella pagina di login
function custom_loginlogo() {
    echo '<style type="text/css">
    h1 a {background-image: url('.home_url().'/wp-content/uploads/easylead-logo.png) !important;background-size:auto 100% !important;width:100% !important;background-repeat:no-repeat !important;background-position:center !important; }
    #loginform {border:none !important;border-radius: 12px !important;box-shadow: rgba(0, 0, 0, 0.15) 0px 8px 16px 0px;position: relative !important;padding:16px !important;padding-bottom: 70px !important;}
    #user_login, #user_pass {border: none !important;border-bottom: 1px solid #ccc !important;border-radius: 0 !important;font-size:18px !important;font-weight:600 !important;margin-bottom:32px}
    #wp-submit {background-color:#0047B2 !important;border-radius:50px !important;font-weight:600 !important;text-transform:uppercase !important;position: absolute !important;bottom: 0 !important;width: 100% !important;left: 0 !important;border-radius: 0 0 12px 12px !important;padding: 4px !important;font-size:14px !important}
    #lostpasswordform {position: relative;}
    label {color:#898989 !important;}
    </style>';
    }
    add_action('login_head', 'custom_loginlogo');
    
    //* Personalizzare il link dell'immagine nella pagina di login
    function custom_loginlogo_url($url) {
        return home_url().'/staging';
    }
    add_filter( 'login_headerurl', 'custom_loginlogo_url' );
    
    //* Personalizzare title tag image
    function custom_login_title() {
        return get_option( 'blogname' );
    }
    add_filter( 'login_headertitle', 'custom_login_title' );
// //* FINE PERSONALIZZAZIONE LOGO NEL LOGIN

// DISABILITA AUTENTICAZIONE A DUE FATTORI
add_action('init', 'disable_two_factor_authentication');
function disable_two_factor_authentication() {
    // Disabilita 2FA per tutti i plugin comuni
    add_filter('two_factor_user_api_login_enable', '__return_false');
    add_filter('two_factor_providers', '__return_empty_array');
    add_filter('wp_2fa_enabled', '__return_false');
    add_filter('itsec_two_factor_enabled', '__return_false');
    add_filter('wordfence_2fa_enabled', '__return_false');
    
    // Rimuovi hook di 2FA se presenti
    remove_action('login_form', 'wp_2fa_login_form');
    remove_filter('authenticate', 'wp_2fa_authenticate');
    remove_action('login_head', 'wp_2fa_login_head');
}

function the_title_trim($title) {
    $title = esc_attr($title);
    $findthese = array(
        '#Protected:#',
        '#Protetto:#',
        '#Private:#',
        '#Privato:#',
    );

    $replacewith = array(
        '<i class="fas fa-shield-alt"></i>', // What to replace "Protected:" 
        '<i class="fas fa-shield-alt"></i>', // What to replace "Protetto:" 
        '<i class="fas fa-lock fa-xs"></i>', // What to replace "Private:" 
        '<i class="fas fa-lock fa-xs"></i>' // What to replace "Privato:" 
    );
    $title = preg_replace($findthese, $replacewith, $title);
    return $title;
}
add_filter ('the_title', 'the_title_trim');

/*--- INIZO BLOCCO SHORTCODE ---*/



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
    printf( '<li class="h5 text-black mb-0 mx-4"><span class="bold-600">Pagina '.$paged.' di</span> '.$max.'</li>' );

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


/*------------------------*/
/*--- INIZIO EASY LEAD ---*/
/*------------------------*/
if ( ! current_user_can( 'manage_options' ) ) {
    show_admin_bar( false );
}
/*----- INIZIO RUOLI ------*/
//add_role( 'negozio', 'Negozio', get_role( 'subscriber' )->capabilities );// I NOSTRI NEGOZI DOVE VERRANNO FATTE LE CONVERSIONI
// RUOLI ESTERNI
add_role( 'acquirente', 'Acquirente', get_role( 'subscriber' )->capabilities );//IL CLIENTE FINALE SEGNATO IN UNO DEI LEAD DELLE CAMPAGNE
add_role( 'osservatore', 'Osservatore', get_role( 'subscriber' )->capabilities );//L'AMMINISTRATORE/OPERATORE CHE CREA LE CAMPAGNE E FA ASSISTENZA
add_role( 'reseller', 'Reseller', get_role( 'subscriber' )->capabilities );// I NOSTRI PARTNER NELLE CAMPAGNE, AGENTI, RESELLER, ECC.
// RUOLI INTERNI
add_role( 'amministrazione', 'Amministrazione', get_role( 'subscriber' )->capabilities );//L'AMMINISTRATORE/OPERATORE CHE CREA LE CAMPAGNE E FA ASSISTENZA
add_role( 'analyst', 'Analyst', get_role( 'subscriber' )->capabilities );//ANALIZZA I MOVIMENTI DI CASSA
add_role( 'subanalyst', 'Subanalyst', get_role( 'subscriber' )->capabilities );//ANALIZZA I MOVIMENTI DI CASSA
add_role( 'agentehr', 'HR', get_role( 'subscriber' )->capabilities );//OPERATORE HUMAN RESEARCH
add_role( 'formatore', 'Formatore', get_role( 'subscriber' )->capabilities );//ANALIZZA I MOVIMENTI DI CASSA
add_role( 'gestore', 'Gestore', get_role( 'subscriber' )->capabilities );// I NOSTRI PARTNER NELLE CAMPAGNE, AGENTI, RESELLER, ECC.
add_role( 'salesmanager', 'Sales manager', get_role( 'subscriber' )->capabilities );//OPERATORE HUMAN RESEARCH
add_role( 'storemanager', 'Store manager', get_role( 'subscriber' )->capabilities );//OPERATORE DEL NEGOZIO
add_role( 'agente', 'Agente', get_role( 'subscriber' )->capabilities );//IL PROCACCIATORE SI LEADS CHE APPARE COME 'AUTORE' DEL LEAD

/**
 * Formatta una data (Y-m-d o simile) per la sola visualizzazione in italiano (d/m/Y).
 * Non modifica i dati salvati.
 *
 * @param string $data_str Data in formato ISO o Y-m-d.
 * @return string Data in formato d/m/Y o stringa vuota se input vuoto/non valido.
 */
function data_italiana_display( $data_str ) {
    if ( '' === trim( (string) $data_str ) ) {
        return '';
    }
    $d = date_create( trim( $data_str ) );
    return $d ? $d->format( 'd/m/Y' ) : $data_str;
}

add_action('admin_init', function() { // Redirect ruoli in backend (non su AJAX né su edit social-specialist)
    if ( ( defined( 'DOING_AJAX' ) && DOING_AJAX ) || ( ! empty( $_SERVER['REQUEST_URI'] ) && strpos( $_SERVER['REQUEST_URI'], 'admin-ajax.php' ) !== false ) ) {
        return;
    }
    if ( ! is_user_logged_in() || ! is_admin() ) {
        return;
    }
    // Non reindirizzare quando si modifica/crea un post tipo social-specialist (per vedere meta box e campi).
    $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
    if ( $screen && isset( $screen->post_type ) && $screen->post_type === 'social-specialist' ) {
        return;
    }
    if ( isset( $_GET['post_type'] ) && $_GET['post_type'] === 'social-specialist' ) {
        return;
    }
    if ( ! empty( $_GET['post'] ) ) {
        $post_id = absint( $_GET['post'] );
        if ( $post_id && get_post_type( $post_id ) === 'social-specialist' ) {
            return;
        }
    }
    $user = wp_get_current_user();
    $ruolo = isset( $user->roles[0] ) ? $user->roles[0] : '';
    if ( empty( $ruolo ) ) {
        return;
    }
    // if ($ruolo == "negozio") {
    //     wp_redirect('/elenco-leads');
    //     exit;
    // }
    if ($ruolo == "acquirente") {
            wp_redirect(home_url('/dashboard'));
            exit;
        }
        if ($ruolo == "amministrazione") {
            wp_redirect(home_url('/dashboard'));
            exit;
        }
        if ($ruolo == "osservatore") {
            wp_redirect(home_url('/dashboard'));
            exit;
        }
        if ($ruolo == "gestore") {
            wp_redirect(home_url('/dashboard'));
            exit;
        }
        if ($ruolo == "reseller") {
            wp_redirect(home_url('/dashboard'));
            exit;
        }
        if ($ruolo == "agente" || $ruolo == "storemanager") {
            wp_redirect(home_url('/elenco-leads'));
            exit;
        }
        if ($ruolo == "salesmanager" || $ruolo == "formatore") {
            wp_redirect(home_url('/elenco-risorse'));
            exit;
        }
        if ($ruolo == "agentehr") {
            wp_redirect(home_url('/elenco-risorse'));
            exit;
        }
    if ($ruolo == "analyst" || $ruolo == "subanalyst") {
        wp_redirect(home_url('/elenco-movimenti'));
        exit;
    }
});
/*------ FINE RUOLI -------*/
/*------ INIZIO EXPORT CSV --------*/
// function export_to_csv( $data_array, $filename = 'default'  ) {
//     echo "_____________________________________________________$filename<br>";
//     // Gestione minima degli errori
//     if ( !is_array( $data_array ) || empty( $data_array ) )
//     return false;
// // Manda l'header corrispondente al formato csv
// header( 'Content-Type: text/csv' );
// header( 'Content-Disposition: attachment;filename=' . $filename  . '.csv');
// // Apre il file in modalità scrittura
// $fp = fopen( 'php://output', 'w' );
// fputcsv( $fp, [
//     'id',
//     'post_author',
//     'post_date',
//     'post_content',
//     'post_title',
//     'post_status',
// ] );
// // Inserisce i dati nel file
// foreach ( $data_array as $data ) {
//     // Fa il casting dei dati
//     if ( !is_array( $data ) )
//     $data = (array) $data;
// // Inserisce i dati nel file, riga x riga, nel formato standard csv
// echo "<br>---------------------------------------------- $fp";
// fputcsv( $fp, $data, ',', '"' );
// }
// // Chiude il file
// fclose( $fp );
// // Ferma l'esecuzione del php
// exit;
// }
/*------ FINE EXPORT CSV --------*/

/*--- INIZIO LEADS ---*/
function create_leads()
{
    register_post_type('leads',
    array(
        'labels' => array(
            'name' => __('Leads'),
            'singular_name' => __('Lead'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-groups',
        )
    );
}
add_action('init', 'create_leads');
/*---- FINE LEADS ----*/

/*--- INIZIO STATI ---*/
function create_stati()
{
    register_post_type('stati',
    array(
        'labels' => array(
            'name' => __('Stati'),
            'singular_name' => __('Stato'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-sticky',
        )
    );
}
add_action('init', 'create_stati');
/*---- FINE STATI ----*/

/*--- INIZIO FUNNEL ---*/
function create_funnel()
{
    register_post_type('funnel',
    array(
        'labels' => array(
            'name' => __('Funnel'),
            'singular_name' => __('Funnel'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-filter',
        )
    );
}
add_action('init', 'create_funnel');
/*---- FINE FUNNEL ----*/

/*---- FINE PROGETTI ----*/
function create_progetti()
{
    register_post_type('progetti',
    array(
        'labels' => array(
            'name' => __('Progetti'),
            'singular_name' => __('Progetto'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-lightbulb',
        )
    );
}
add_action('init', 'create_progetti');
/*---- FINE PROGETTI ----*/

/*--- INIZIO CAMPAGNE ---*/
function create_campagne()
{
    register_post_type('campagne',
    array(
        'labels' => array(
            'name' => __('Campagne'),
            'singular_name' => __('Campagna'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-image-filter',
        )
    );
}
add_action('init', 'create_campagne');
/*---- FINE CAMPAGNE ----*/

/*--- INIZIO CLIENTI ---*/
function create_klienti()
{
    register_post_type('klienti',
    array(
        'labels' => array(
            'name' => __('Clienti'),
            'singular_name' => __('Cliente'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-id',
        )
    );
}
add_action('init', 'create_klienti');
/*---- FINE CLIENTI ----*/

/*--- INIZIO EMITTENTI ---*/
function create_emittenti()
{
    register_post_type('emittenti',
    array(
        'labels' => array(
            'name' => __('Emittenti'),
            'singular_name' => __('Emittente'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title','thumbnail'),
        'menu_icon' => 'dashicons-editor-quote',
        )
    );
}
add_action('init', 'create_emittenti');
/*---- FINE EMITTENTI ----*/

/*--- INIZIO NEGOZI ---*/
function create_negozi() {
    register_post_type( 'negozi',
        array(
            'labels' => array(
                'name'               => __( 'Negozi' ),
                'singular_name'      => __( 'Negozio' ),
            ),
            'public'       => true,
            'has_archive'  => true,
            'supports'     => array( 'title' ),
            'menu_icon'    => 'dashicons-store',
        )
    );
}
add_action( 'init', 'create_negozi' );

/*---- FINE NEGOZI ----*/

/*---------------------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: NEGOZI ---------------------------*/
function campi_personalizzati_inner_custom_box_negozi( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_negozi', 'campi_personalizzati_inner_custom_box_negozi_nonce' );

    $negAziendaRif = get_post_meta( $post->ID, 'negAziendaRif', true );
    $negSalesmanagerRif = get_post_meta( $post->ID, 'negSalesmanagerRif', true );
    $negIndirizzo = get_post_meta( $post->ID, 'negIndirizzo', true );
    $negCap = get_post_meta( $post->ID, 'negCap', true );
    $negComune = get_post_meta( $post->ID, 'negComune', true );
    $negProvincia = get_post_meta( $post->ID, 'negProvincia', true );
    $negTel = get_post_meta( $post->ID, 'negTel', true );
    $negEmail = get_post_meta( $post->ID, 'negEmail', true );
    $negWhatsapp = get_post_meta( $post->ID, 'negWhatsapp', true );
    $negStoremanagerRif = get_post_meta( $post->ID, 'negStoremanagerRif', true );
    $negStoremanagerRif_arr = is_string( $negStoremanagerRif ) ? array_filter( array_map( 'absint', explode( ',', $negStoremanagerRif ) ) ) : array();
    $negAgentiRif = get_post_meta( $post->ID, 'negAgentiRif', true );
    $negAgentiRif_arr = is_string( $negAgentiRif ) ? array_filter( array_map( 'absint', explode( ',', $negAgentiRif ) ) ) : array();
    $negTipologia = get_post_meta( $post->ID, 'negTipologia', true );
    if ( $negTipologia !== 'Negozio' && $negTipologia !== 'Dipartimento' ) {
        $negTipologia = 'Negozio';
    }
    ?>
    <div style="padding:8px;background-color:#efefef">
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Tipologia</strong></p>
            <select id="negTipologia" name="negTipologia" style="margin:0 0 0 8px;">
                <option value="Negozio"<?php echo $negTipologia === 'Negozio' ? ' selected' : ''; ?>>Negozio</option>
                <option value="Dipartimento"<?php echo $negTipologia === 'Dipartimento' ? ' selected' : ''; ?>>Dipartimento</option>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Azienda</strong></p>
            <?php
            $the_queryEmittente = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish', 'orderby' => 'meta_value', 'meta_key' => 'emittNome', 'order' => 'ASC' ) );
            if ( $the_queryEmittente->have_posts() ) {
                echo "<select id='negAziendaRif' name='negAziendaRif' style='margin:0 0 0 8px;'>";
                echo "<option value=''>Scegli...</option>";
                while ( $the_queryEmittente->have_posts() ) {
                    $the_queryEmittente->the_post();
                    $emittId = get_the_ID();
                    $emittNome = get_post_meta( $emittId, 'emittNome', true );
                    if ( (string) $emittId === (string) $negAziendaRif ) {
                        echo "<option value='" . esc_attr( $emittId ) . "' selected>" . esc_html( $emittNome ) . "</option>";
                    } else {
                        echo "<option value='" . esc_attr( $emittId ) . "'>" . esc_html( $emittNome ) . "</option>";
                    }
                }
                echo "</select>";
            } else {
                echo "Non ci sono emittenti";
            }
            wp_reset_postdata();
            ?>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Sales manager</strong></p>
            <?php
            $salesmanager_users = get_users( array( 'role' => 'salesmanager', 'orderby' => 'display_name', 'order' => 'ASC' ) );
            if ( ! empty( $salesmanager_users ) ) {
                echo "<select id='negSalesmanagerRif' name='negSalesmanagerRif' style='margin:0 0 0 8px;'>";
                echo "<option value=''>Nessuno</option>";
                foreach ( $salesmanager_users as $sm_user ) {
                    $selected = (string) $sm_user->ID === (string) $negSalesmanagerRif ? ' selected' : '';
                    echo "<option value='" . esc_attr( $sm_user->ID ) . "'" . $selected . ">" . esc_html( $sm_user->display_name ) . "</option>";
                }
                echo "</select>";
            } else {
                echo "Non ci sono utenti con ruolo Sales manager";
            }
            ?>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Indirizzo</strong></p>
            <input type="text" id="negIndirizzo" name="negIndirizzo" value="<?php echo esc_attr( $negIndirizzo ); ?>" style="margin:0 0 0 8px;flex:1;max-width:400px">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>CAP</strong></p>
            <input type="text" id="negCap" name="negCap" value="<?php echo esc_attr( $negCap ); ?>" maxlength="5" pattern="[0-9]{5}" inputmode="numeric" placeholder="5 cifre" style="margin:0 0 0 8px;width:100px">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Comune</strong></p>
            <input type="text" id="negComune" name="negComune" value="<?php echo esc_attr( $negComune ); ?>" style="margin:0 0 0 8px;flex:1;max-width:300px">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Provincia</strong></p>
            <input type="text" id="negProvincia" name="negProvincia" value="<?php echo esc_attr( $negProvincia ); ?>" maxlength="3" style="margin:0 0 0 8px;width:60px;text-transform:uppercase">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Tel</strong></p>
            <input type="tel" id="negTel" name="negTel" value="<?php echo esc_attr( $negTel ); ?>" style="margin:0 0 0 8px;width:180px">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Email</strong></p>
            <input type="email" id="negEmail" name="negEmail" value="<?php echo esc_attr( $negEmail ); ?>" style="margin:0 0 0 8px;flex:1;max-width:320px">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>WhatsApp</strong></p>
            <input type="text" id="negWhatsapp" name="negWhatsapp" value="<?php echo esc_attr( $negWhatsapp ); ?>" style="margin:0 0 0 8px;flex:1;max-width:220px">
        </div>
        <div style="margin:0 0 12px 0">
            <p style="margin:0 0 8px 0"><strong>Store manager</strong></p>
            <p style="margin:0 0 10px 0;color:#50575e">Scegli uno Store manager e aggiungilo alla lista</p>
            <input type="hidden" name="negStoremanagerRif" id="negStoremanagerRif_hidden" value="<?php echo esc_attr( $negStoremanagerRif ); ?>">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                <select id="negStoremanagerRif_select" style="min-width:200px">
                    <option value="">— Scegli —</option>
                    <?php
                    $storemanager_users = get_users( array( 'role' => 'storemanager', 'orderby' => 'display_name', 'order' => 'ASC' ) );
                    if ( ! empty( $storemanager_users ) ) {
                        foreach ( $storemanager_users as $stm_user ) {
                            echo "<option value='" . esc_attr( $stm_user->ID ) . "'>" . esc_html( $stm_user->display_name ) . "</option>";
                        }
                    }
                    ?>
                </select>
                <button type="button" id="negStoremanagerRif_aggiungi" class="button">Aggiungi</button>
            </div>
            <div style="background:#f0f0f1;border:1px solid #c3c4c7;border-radius:4px;padding:12px;margin-bottom:12px">
                <div id="negStoremanagerRif_list" style="display:flex;flex-wrap:wrap;gap:6px;align-items:center;min-height:32px">
                    <?php
                    if ( ! empty( $negStoremanagerRif_arr ) && ! empty( $storemanager_users ) ) {
                        $stm_by_id = array();
                        foreach ( $storemanager_users as $stm_user ) {
                            $stm_by_id[ (int) $stm_user->ID ] = $stm_user->display_name;
                        }
                        foreach ( $negStoremanagerRif_arr as $stm_id ) {
                            $nome = isset( $stm_by_id[ $stm_id ] ) ? $stm_by_id[ $stm_id ] : 'ID ' . $stm_id;
                            echo '<button type="button" class="button storemanager-chip-admin" data-id="' . esc_attr( $stm_id ) . '" style="display:inline-flex;align-items:center;gap:4px">' . esc_html( $nome ) . ' <span style="color:#b32d2e">×</span></button>';
                        }
                    }
                    ?>
                </div>
            </div>
            <button type="submit" name="save" class="button button-primary">Salva</button>
        </div>
        <div style="margin:0 0 12px 0">
            <p style="margin:0 0 8px 0"><strong>Agenti</strong></p>
            <p style="margin:0 0 10px 0;color:#50575e">Scegli un Agente e aggiungilo alla lista</p>
            <input type="hidden" name="negAgentiRif" id="negAgentiRif_hidden" value="<?php echo esc_attr( $negAgentiRif ); ?>">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                <select id="negAgentiRif_select" style="min-width:200px">
                    <option value="">— Scegli —</option>
                    <?php
                    $agente_users = get_users( array( 'role' => 'agente', 'orderby' => 'display_name', 'order' => 'ASC' ) );
                    if ( ! empty( $agente_users ) ) {
                        foreach ( $agente_users as $ag_user ) {
                            echo "<option value='" . esc_attr( $ag_user->ID ) . "'>" . esc_html( $ag_user->display_name ) . "</option>";
                        }
                    }
                    ?>
                </select>
                <button type="button" id="negAgentiRif_aggiungi" class="button">Aggiungi</button>
            </div>
            <div style="background:#f0f0f1;border:1px solid #c3c4c7;border-radius:4px;padding:12px;margin-bottom:12px">
                <div id="negAgentiRif_list" style="display:flex;flex-wrap:wrap;gap:6px;align-items:center;min-height:32px">
                    <?php
                    if ( ! empty( $negAgentiRif_arr ) && ! empty( $agente_users ) ) {
                        $ag_by_id = array();
                        foreach ( $agente_users as $ag_user ) {
                            $ag_by_id[ (int) $ag_user->ID ] = $ag_user->display_name;
                        }
                        foreach ( $negAgentiRif_arr as $ag_id ) {
                            $nome = isset( $ag_by_id[ $ag_id ] ) ? $ag_by_id[ $ag_id ] : 'ID ' . $ag_id;
                            echo '<button type="button" class="button agente-chip-admin" data-id="' . esc_attr( $ag_id ) . '" style="display:inline-flex;align-items:center;gap:4px">' . esc_html( $nome ) . ' <span style="color:#b32d2e">×</span></button>';
                        }
                    }
                    ?>
                </div>
            </div>
            <button type="submit" name="save" class="button button-primary">Salva</button>
        </div>
        <script>
        (function(){
            var sel = document.getElementById('negStoremanagerRif_select');
            var hid = document.getElementById('negStoremanagerRif_hidden');
            var list = document.getElementById('negStoremanagerRif_list');
            var btnAdd = document.getElementById('negStoremanagerRif_aggiungi');
            if (!sel || !hid || !list) return;
            function getIds() {
                var v = (hid.value || '').trim();
                return v ? v.split(',').map(function(x){ return x.trim(); }).filter(Boolean) : [];
            }
            function setIds(ids) {
                hid.value = ids.join(',');
            }
            function addChip(id, label) {
                var ids = getIds();
                if (ids.indexOf(String(id)) !== -1) return;
                ids.push(String(id));
                setIds(ids);
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'button storemanager-chip-admin';
                btn.setAttribute('data-id', id);
                btn.style.cssText = 'display:inline-flex;align-items:center;gap:4px';
                btn.innerHTML = (label || id) + ' <span style="color:#b32d2e">×</span>';
                btn.onclick = function(){ removeChip(id); };
                list.appendChild(btn);
            }
            function removeChip(id) {
                var ids = getIds().filter(function(x){ return x !== String(id); });
                setIds(ids);
                var el = list.querySelector('[data-id="' + id + '"]');
                if (el) el.remove();
            }
            list.querySelectorAll('.storemanager-chip-admin').forEach(function(btn){
                btn.onclick = function(){ removeChip(btn.getAttribute('data-id')); };
            });
            btnAdd.onclick = function() {
                var opt = sel.options[sel.selectedIndex];
                if (opt && opt.value) {
                    addChip(opt.value, opt.text);
                }
            };
        })();
        (function(){
            var sel = document.getElementById('negAgentiRif_select');
            var hid = document.getElementById('negAgentiRif_hidden');
            var list = document.getElementById('negAgentiRif_list');
            var btnAdd = document.getElementById('negAgentiRif_aggiungi');
            if (!sel || !hid || !list) return;
            function getIds() {
                var v = (hid.value || '').trim();
                return v ? v.split(',').map(function(x){ return x.trim(); }).filter(Boolean) : [];
            }
            function setIds(ids) {
                hid.value = ids.join(',');
            }
            function addChip(id, label) {
                var ids = getIds();
                if (ids.indexOf(String(id)) !== -1) return;
                ids.push(String(id));
                setIds(ids);
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'button agente-chip-admin';
                btn.setAttribute('data-id', id);
                btn.style.cssText = 'display:inline-flex;align-items:center;gap:4px';
                btn.innerHTML = (label || id) + ' <span style="color:#b32d2e">×</span>';
                btn.onclick = function(){ removeChip(id); };
                list.appendChild(btn);
            }
            function removeChip(id) {
                var ids = getIds().filter(function(x){ return x !== String(id); });
                setIds(ids);
                var el = list.querySelector('[data-id="' + id + '"]');
                if (el) el.remove();
            }
            list.querySelectorAll('.agente-chip-admin').forEach(function(btn){
                btn.onclick = function(){ removeChip(btn.getAttribute('data-id')); };
            });
            btnAdd.onclick = function() {
                var opt = sel.options[sel.selectedIndex];
                if (opt && opt.value) {
                    addChip(opt.value, opt.text);
                }
            };
        })();
        </script>
    </div>
<?php
}

function campi_personalizzati_add_custom_boxNEGOZI() {
    $screens = array( 'negozi' );
    foreach ( $screens as $screen ) {
        add_meta_box(
            'meta-box-campi_personalizzatiK',
            'Azienda emittente di riferimento',
            'campi_personalizzati_inner_custom_box_negozi',
            $screen,
            'normal',
            'high'
        );
    }
}
add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxNEGOZI' );

function campi_personalizzati_save_postdataNEGOZI( $post_id ) {
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_negozi_nonce'] ) ) {
        return $post_id;
    }
    $nonce = $_POST['campi_personalizzati_inner_custom_box_negozi_nonce'];
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_negozi' ) ) {
        return $post_id;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return $post_id;
    }
    if ( 'negozi' === $_POST['post_type'] ) {
        if ( ! current_user_can( 'edit_page', $post_id ) ) {
            return $post_id;
        }
    } else {
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return $post_id;
        }
    }
    $negTipologia_a = isset( $_POST['negTipologia'] ) ? sanitize_text_field( wp_unslash( $_POST['negTipologia'] ) ) : '';
    if ( $negTipologia_a !== 'Negozio' && $negTipologia_a !== 'Dipartimento' ) {
        $negTipologia_a = 'Negozio';
    }
    update_post_meta( $post_id, 'negTipologia', $negTipologia_a );
    $negAziendaRif_a = isset( $_POST['negAziendaRif'] ) ? absint( $_POST['negAziendaRif'] ) : 0;
    $negSalesmanagerRif_a = isset( $_POST['negSalesmanagerRif'] ) ? absint( $_POST['negSalesmanagerRif'] ) : 0;
    update_post_meta( $post_id, 'negAziendaRif', $negAziendaRif_a );
    update_post_meta( $post_id, 'negSalesmanagerRif', $negSalesmanagerRif_a );
    $negIndirizzo_a = isset( $_POST['negIndirizzo'] ) ? sanitize_text_field( wp_unslash( $_POST['negIndirizzo'] ) ) : '';
    $negCap_a = isset( $_POST['negCap'] ) ? sanitize_text_field( wp_unslash( $_POST['negCap'] ) ) : '';
    if ( strlen( $negCap_a ) > 5 ) {
        $negCap_a = substr( $negCap_a, 0, 5 );
    }
    $negComune_a = isset( $_POST['negComune'] ) ? sanitize_text_field( wp_unslash( $_POST['negComune'] ) ) : '';
    $negProvincia_a = isset( $_POST['negProvincia'] ) ? sanitize_text_field( wp_unslash( $_POST['negProvincia'] ) ) : '';
    if ( strlen( $negProvincia_a ) > 3 ) {
        $negProvincia_a = substr( $negProvincia_a, 0, 3 );
    }
    $negTel_a = isset( $_POST['negTel'] ) ? sanitize_text_field( wp_unslash( $_POST['negTel'] ) ) : '';
    $negEmail_a = isset( $_POST['negEmail'] ) ? sanitize_email( wp_unslash( $_POST['negEmail'] ) ) : '';
    $negWhatsapp_a = isset( $_POST['negWhatsapp'] ) ? sanitize_text_field( wp_unslash( $_POST['negWhatsapp'] ) ) : '';
    update_post_meta( $post_id, 'negIndirizzo', $negIndirizzo_a );
    update_post_meta( $post_id, 'negCap', $negCap_a );
    update_post_meta( $post_id, 'negComune', $negComune_a );
    update_post_meta( $post_id, 'negProvincia', $negProvincia_a );
    update_post_meta( $post_id, 'negTel', $negTel_a );
    update_post_meta( $post_id, 'negEmail', $negEmail_a );
    update_post_meta( $post_id, 'negWhatsapp', $negWhatsapp_a );
    if ( isset( $_POST['negStoremanagerRif'] ) ) {
        if ( is_array( $_POST['negStoremanagerRif'] ) ) {
            $negStoremanagerRif_a = array_filter( array_map( 'absint', $_POST['negStoremanagerRif'] ) );
        } else {
            $negStoremanagerRif_str = sanitize_text_field( wp_unslash( $_POST['negStoremanagerRif'] ) );
            $negStoremanagerRif_a = array_filter( array_map( 'absint', explode( ',', $negStoremanagerRif_str ) ) );
        }
        update_post_meta( $post_id, 'negStoremanagerRif', implode( ',', $negStoremanagerRif_a ) );
    }
    if ( isset( $_POST['negAgentiRif'] ) ) {
        if ( is_array( $_POST['negAgentiRif'] ) ) {
            $negAgentiRif_a = array_filter( array_map( 'absint', $_POST['negAgentiRif'] ) );
        } else {
            $negAgentiRif_str = sanitize_text_field( wp_unslash( $_POST['negAgentiRif'] ) );
            $negAgentiRif_a = array_filter( array_map( 'absint', explode( ',', $negAgentiRif_str ) ) );
        }
        update_post_meta( $post_id, 'negAgentiRif', implode( ',', $negAgentiRif_a ) );
    }
}
add_action( 'save_post', 'campi_personalizzati_save_postdataNEGOZI' );
/*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: NEGOZI ---------------------------*/

/*--- INIZIO PREVENTIVI ---*/
function create_preventivi()
{
    register_post_type('preventivi',
    array(
        'labels' => array(
            'name' => __('Preventivi'),
            'singular_name' => __('Preventivo'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-media-document',
        )
    );
}
add_action('init', 'create_preventivi');
/*---- FINE PREVENTIVI ----*/

/*--- INIZIO CONTRATTI ---*/
function create_contratti()
{
    register_post_type('contratti',
    array(
        'labels' => array(
            'name' => __('Contratti'),
            'singular_name' => __('Contratto'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-welcome-write-blog',
        )
    );
}
add_action('init', 'create_contratti');
/*---- FINE CONTRATTI ----*/

/*--- INIZIO FATTURE ---*/
function create_fatture()
{
    register_post_type('fatture',
    array(
        'labels' => array(
            'name' => __('Fatture'),
            'singular_name' => __('Fattura'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-archive',
        )
    );
}
add_action('init', 'create_fatture');
/*---- FINE FATTURE ----*/

/*--- INIZIO IVA ---*/
function create_iva()
{
    register_post_type('iva',
    array(
        'labels' => array(
            'name' => __('IVA'),
            'singular_name' => __('IVA'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-hammer',
        )
    );
}
add_action('init', 'create_iva');
/*---- FINE IVA ----*/

/*--- INIZIO FORNITORI ---*/
function create_fornitori()
{
    register_post_type('fornitori',
    array(
        'labels' => array(
            'name' => __('Fornitori'),
            'singular_name' => __('Fornitore'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-businessman',
        )
    );
}
add_action('init', 'create_fornitori');
/*---- FINE FORNITORI ----*/

/*--- INIZIO LISTINI ---*/
function create_listini()
{
    register_post_type('listini',
    array(
        'labels' => array(
            'name' => __('Listini'),
            'singular_name' => __('Listino'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-list-view',
        )
    );
}
add_action('init', 'create_listini');
/*---- FINE LISTINI ----*/

/*--- INIZIO KATEGORIE ---*/
function create_kategorie()
{
    register_post_type('kategorie',
    array(
        'labels' => array(
            'name' => __('Categorie'),
            'singular_name' => __('Categoria'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-category',
        )
    );
}
add_action('init', 'create_kategorie');
/*---- FINE KATEGORIE ----*/

/*--- INIZIO TIPOLOGIE ---*/
function create_tipologie()
{
    register_post_type('tipologie',
    array(
        'labels' => array(
            'name' => __('Tipologie'),
            'singular_name' => __('Tipologia'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-image-filter',
        )
    );
}
add_action('init', 'create_tipologie');
/*---- FINE TIPOLOGIE ----*/

/*--- INIZIO PRODOTTI ---*/
function create_prodotti()
{
    register_post_type('prodotti',
    array(
        'labels' => array(
            'name' => __('Prodotti'),
            'singular_name' => __('Prodotto'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title','editor','thumbnail'),
        'menu_icon' => 'dashicons-list-view',
        )
    );
}
add_action('init', 'create_prodotti');
/*---- FINE PRODOTTO ----*/
/*--- INIZIO RISORSE ---*/
function create_risorse()
{
    register_post_type('risorse',
    array(
        'labels' => array(
            'name' => __('Risorse'),
            'singular_name' => __('Risorsa'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title','editor', 'thumbnail'),
        'menu_icon' => 'dashicons-id',
        )
    );
}
add_action('init', 'create_risorse');
/*---- FINE RISORSE ----*/
/*--- INIZIO SOCIAL SPECIALIST ---*/
function create_social_specialist()
{
    register_post_type('social-specialist',
    array(
        'labels' => array(
            'name' => __('Social Specialist'),
            'singular_name' => __('Social Specialist'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-share',
        )
    );
}
add_action('init', 'create_social_specialist');
/*---- FINE SOCIAL SPECIALIST ----*/
/*--- INIZIO GRUPPI ---*/
function create_gruppi()
{
    register_post_type('gruppi',
    array(
        'labels' => array(
            'name' => __('Gruppi'),
            'singular_name' => __('Gruppo'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-marker',
        )
    );
}
add_action('init', 'create_gruppi');
/*---- FINE GRUPPI ----*/
/*--- INIZIO FORMAZIONE ---*/
function create_formazione()
{
    register_post_type('formazione',
    array(
        'labels' => array(
            'name' => __('Formazione'),
            'singular_name' => __('Formazione'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-clock',
        )
    );
}
add_action('init', 'create_formazione');
/*---- FINE FORMAZIONE ----*/
/*--- INIZIO CORSISTI ---*/
function create_corsisti()
{
    register_post_type('corsisti',
    array(
        'labels' => array(
            'name' => __('Corsisti'),
            'singular_name' => __('Corsista'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title','editor'),
        'menu_icon' => 'dashicons-welcome-learn-more',
        )
    );
}
add_action('init', 'create_corsisti');
/*---- FINE CORSISTI ----*/
/*--- INIZIO CARTELLE ---*/
function create_cartelle()
{
    register_post_type('cartelle',
    array(
        'labels' => array(
            'name' => __('Cartelle'),
            'singular_name' => __('Cartella'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title','excerpt','editor'),
        'menu_icon' => 'dashicons-open-folder',
        'uploaded_to_this_item' => true,

        )
    );
}
add_action('init', 'create_cartelle');
/*---- FINE CARTELLE ----*/
/*--- INIZIO FOLDER ---*/
function create_folder()
{
    register_post_type('folder',
    array(
        'labels' => array(
            'name' => __('Folders'),
            'singular_name' => __('Folder'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title','excerpt','editor'),
        'menu_icon' => 'dashicons-open-folder',
        'uploaded_to_this_item' => true,

        )
    );
}
add_action('init', 'create_folder');
/*---- FINE FOLDER ----*/
/*--- INIZIO MOVIMENTI ---*/
function create_movimenti()
{
    register_post_type('movimenti',
    array(
        'labels' => array(
            'name' => __('Movimenti'),
            'singular_name' => __('Movimento'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor','revisions'),
        'menu_icon' => 'dashicons-chart-line',
        'uploaded_to_this_item' => true,

        )
    );
}
add_action('init', 'create_movimenti');
/*---- FINE MOVIMENTI ----*/
/*--- INIZIO CHAT ---*/
function create_chat()
{
    register_post_type('chat',
    array(
        'labels' => array(
            'name' => __('Chat'),
            'singular_name' => __('Chat'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title','editor','thumbnail','revisions'),
        'menu_icon' => 'dashicons-testimonial',
        'uploaded_to_this_item' => true,

        )
    );
}
add_action('init', 'create_chat');
/*---- FINE CHAT ----*/
/*--- INIZIO SETTINGS ---*/
function create_settings()
{
    register_post_type('settings',
    array(
        'labels' => array(
            'name' => __('Settings'),
            'singular_name' => __('Setting'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-admin-generic',
        'uploaded_to_this_item' => true,

        )
    );
}
add_action('init', 'create_settings');
/*---- FINE SETTINGS ----*/

/*--- INIZIO OTP ---*/
function create_otp()
{
    register_post_type('otp',
    array(
        'labels' => array(
            'name' => __('OTP'),
            'singular_name' => __('OTP'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title'),
        'menu_icon' => 'dashicons-lock',
        'show_in_menu' => true,
        'menu_position' => 30,
        )
    );
}
add_action('init', 'create_otp');
/*---- FINE OTP ----*/

/*--- INIZIO FUNZIONI AJAX PER RISORSE ---*/

function cambia_acc($dato){
	$dato = str_replace("€", "&euro;",   $dato);
	$dato = str_replace("è", "&egrave;", $dato);
	$dato = str_replace("é", "&eacute;", $dato);
	$dato = str_replace("à", "&agrave;", $dato);
	$dato = str_replace("À", "&Agrave;", $dato);
	$dato = str_replace("á", "&aacute;", $dato);
	$dato = str_replace("ò", "&ograve;", $dato);
	$dato = str_replace("ó", "&oacute;", $dato);
	$dato = str_replace("ì", "&igrave;", $dato);
	$dato = str_replace("í", "&iacute;", $dato);
	$dato = str_replace("ù", "&ugrave;", $dato);
	$dato = str_replace("ú", "&uacute;", $dato);
	$dato = str_replace("ñ", "&ntilde;", $dato);
	$dato = str_replace("ç", "&ccedil;", $dato);
	$dato = str_replace("'", "&#039;",   $dato);
	$dato = str_replace('"', "&quot;",   $dato);
	$dato = str_replace('°', "&deg;",    $dato);
	$dato = str_replace('’', "&acute;",  $dato);
	$dato = str_replace('»', "&raquo;",  $dato);
	$dato = str_replace('«', "&laquo;",  $dato);
	$dato = str_replace('“', "&quot;",   $dato);
	$dato = str_replace('”', "&quot;",   $dato);
	$dato = str_replace('®', "&reg;",    $dato);
	$dato = str_replace("™", "&trade;",  $dato);

	return $dato;
}

/*--- FINE FUNZIONI AJAX PER RISORSE ---*/

// Struttura: assegna Sales Manager a negozio (drag & drop dalla colonna Risorse disponibili)
add_action( 'wp_ajax_struttura_assegna_salesmanager', 'struttura_assegna_salesmanager_ajax' );
function struttura_assegna_salesmanager_ajax() {
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'struttura_assegna_sm' ) ) {
        wp_send_json_error( 'Verifica di sicurezza fallita' );
    }
    if ( ! is_user_logged_in() ) {
        wp_send_json_error( 'Utente non autenticato' );
    }
    $user = wp_get_current_user();
    $ruolo = ! empty( $user->roles[0] ) ? $user->roles[0] : '';
    if ( ! in_array( $ruolo, array( 'gestore', 'amministrazione', 'administrator', 'agentehr' ), true ) ) {
        wp_send_json_error( 'Permessi insufficienti' );
    }
    $negozio_id = isset( $_POST['negozio_id'] ) ? absint( $_POST['negozio_id'] ) : 0;
    $user_id = isset( $_POST['user_id'] ) ? absint( $_POST['user_id'] ) : 0;
    if ( ! $negozio_id || ! $user_id ) {
        wp_send_json_error( 'Parametri mancanti' );
    }
    $negozio = get_post( $negozio_id );
    if ( ! $negozio || $negozio->post_type !== 'negozi' || $negozio->post_status !== 'publish' ) {
        wp_send_json_error( 'Negozio non valido' );
    }
    $target_user = get_user_by( 'id', $user_id );
    if ( ! $target_user || ! in_array( 'salesmanager', (array) $target_user->roles, true ) ) {
        wp_send_json_error( 'L\'utente selezionato non è un Sales Manager' );
    }
    update_post_meta( $negozio_id, 'negSalesmanagerRif', $user_id );
    wp_send_json_success();
}

add_action( 'wp_ajax_struttura_assegna_risorsa_negozio', 'struttura_assegna_risorsa_negozio_ajax' );
function struttura_assegna_risorsa_negozio_ajax() {
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'struttura_assegna_risorsa_negozio' ) ) {
        wp_send_json_error( 'Verifica di sicurezza fallita' );
    }
    if ( ! is_user_logged_in() ) {
        wp_send_json_error( 'Utente non autenticato' );
    }
    $user = wp_get_current_user();
    $ruolo = ! empty( $user->roles[0] ) ? $user->roles[0] : '';
    if ( ! in_array( $ruolo, array( 'gestore', 'amministrazione', 'administrator', 'agentehr' ), true ) ) {
        wp_send_json_error( 'Permessi insufficienti' );
    }
    $negozio_id = isset( $_POST['negozio_id'] ) ? absint( $_POST['negozio_id'] ) : 0;
    $user_id = isset( $_POST['user_id'] ) ? absint( $_POST['user_id'] ) : 0;
    $tipo = isset( $_POST['tipo'] ) ? sanitize_text_field( wp_unslash( $_POST['tipo'] ) ) : '';
    if ( ! $negozio_id || ! $user_id || ! in_array( $tipo, array( 'storemanager', 'storespecialist' ), true ) ) {
        wp_send_json_error( 'Parametri mancanti o non validi' );
    }
    $negozio = get_post( $negozio_id );
    if ( ! $negozio || $negozio->post_type !== 'negozi' || $negozio->post_status !== 'publish' ) {
        wp_send_json_error( 'Negozio non valido' );
    }
    $target_user = get_user_by( 'id', $user_id );
    $target_ruolo = ! empty( $target_user->roles[0] ) ? $target_user->roles[0] : '';
    if ( ! $target_user || ! in_array( $target_ruolo, array( 'storemanager', 'agente' ), true ) ) {
        wp_send_json_error( 'L\'utente selezionato non è un Store Manager o Store specialist' );
    }
    if ( $tipo === 'storemanager' ) {
        $meta_key = 'negStoremanagerRif';
    } else {
        $meta_key = 'negAgentiRif';
    }
    $current = get_post_meta( $negozio_id, $meta_key, true );
    $ids = is_string( $current ) ? array_filter( array_map( 'absint', explode( ',', $current ) ) ) : array();
    if ( in_array( $user_id, $ids, true ) ) {
        wp_send_json_error( 'Questa risorsa è già presente in questo negozio' );
    }
    $ids[] = $user_id;
    update_post_meta( $negozio_id, $meta_key, implode( ',', $ids ) );
    wp_send_json_success();
}

add_action( 'wp_ajax_struttura_rimuovi_risorsa_negozio', 'struttura_rimuovi_risorsa_negozio_ajax' );
function struttura_rimuovi_risorsa_negozio_ajax() {
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'struttura_rimuovi_risorsa_negozio' ) ) {
        wp_send_json_error( 'Verifica di sicurezza fallita' );
    }
    if ( ! is_user_logged_in() ) {
        wp_send_json_error( 'Utente non autenticato' );
    }
    $user = wp_get_current_user();
    $ruolo = ! empty( $user->roles[0] ) ? $user->roles[0] : '';
    if ( ! in_array( $ruolo, array( 'gestore', 'amministrazione', 'administrator', 'agentehr' ), true ) ) {
        wp_send_json_error( 'Permessi insufficienti' );
    }
    $negozio_id = isset( $_POST['negozio_id'] ) ? absint( $_POST['negozio_id'] ) : 0;
    $user_id = isset( $_POST['user_id'] ) ? absint( $_POST['user_id'] ) : 0;
    $tipo = isset( $_POST['tipo'] ) ? sanitize_text_field( wp_unslash( $_POST['tipo'] ) ) : '';
    if ( ! $negozio_id || ! $user_id || ! in_array( $tipo, array( 'salesmanager', 'storemanager', 'storespecialist' ), true ) ) {
        wp_send_json_error( 'Parametri mancanti o non validi' );
    }
    $negozio = get_post( $negozio_id );
    if ( ! $negozio || $negozio->post_type !== 'negozi' || $negozio->post_status !== 'publish' ) {
        wp_send_json_error( 'Negozio non valido' );
    }
    if ( $tipo === 'salesmanager' ) {
        $current_sm = get_post_meta( $negozio_id, 'negSalesmanagerRif', true );
        if ( (int) $current_sm === $user_id ) {
            update_post_meta( $negozio_id, 'negSalesmanagerRif', '' );
        }
    } else {
        if ( $tipo === 'storemanager' ) {
            $meta_key = 'negStoremanagerRif';
        } else {
            $meta_key = 'negAgentiRif';
        }
        $current = get_post_meta( $negozio_id, $meta_key, true );
        $ids = is_string( $current ) ? array_filter( array_map( 'absint', explode( ',', $current ) ) ) : array();
        $ids = array_values( array_diff( $ids, array( $user_id ) ) );
        update_post_meta( $negozio_id, $meta_key, implode( ',', $ids ) );
    }
    wp_send_json_success();
}

// INIZIO CODICE DA CURSOR
// Funzione AJAX per recuperare la descrizione di un prodotto
add_action('wp_ajax_get_prodotto_descrizione', 'get_prodotto_descrizione_callback');
add_action('wp_ajax_nopriv_get_prodotto_descrizione', 'get_prodotto_descrizione_callback');

function get_prodotto_descrizione_callback() {
    // Verifica il nonce per la sicurezza
    if (!wp_verify_nonce($_POST['nonce'], 'get_prodotto_descrizione')) {
        wp_send_json_error('Verifica di sicurezza fallita');
    }
    
    
    // Recupera e valida l'ID del prodotto
    $prodotto_id = isset($_POST['prodotto_id']) ? intval($_POST['prodotto_id']) : 0;
    
    if ($prodotto_id <= 0) {
        wp_send_json_error('ID prodotto non valido');
    }
    
    // Recupera il prodotto
    $prodotto = get_post($prodotto_id);
    
    if (!$prodotto || $prodotto->post_type !== 'post') {
        wp_send_json_error('Prodotto non trovato');
    }
    
    // Restituisce la descrizione
    wp_send_json_success(array(
        'descrizione' => $prodotto->post_content,
        'titolo' => $prodotto->post_title
    ));
}
// FINE CODICE DA CURSOR


/*--- INIZIO LANDING ---*/
// function create_landing()
// {
//     register_post_type('landing',
//     array(
//         'labels' => array(
//             'name' => __('Landings'),
//             'singular_name' => __('Landing'),
//         ),
//         'public' => true,
//         'has_archive' => true,
//         'supports' => array('title', 'editor', 'thumbnail'),
//         'menu_icon' => 'dashicons-megaphone',
//         )
//     );
// }
// add_action('init', 'create_landing');
/*---- FINE LANDING ----*/


/*--- CAMPI PERSONALIZZATI PER LEADS---*/
 
function campi_personalizzati_inner_custom_box_leads( $post ) {

    // Add an nonce field so we can check for it later.
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_leads', 'campi_personalizzati_inner_custom_box_leads_nonce' );
    
    $tipoLead = get_post_meta($post->ID, 'tipoLead', true);
    // $campagnaLead = get_post_meta($post->ID, 'campagnaLead', true);
    $campagnaLeadID = get_post_meta($post->ID, 'campagnaLeadID', true);
    $agenteLead = get_post_meta($post->ID, 'agenteLead', true);
    // $negozioLead = get_post_meta($post->ID, 'negozioLead', true);
    // $resellerLead = get_post_meta($post->ID, 'resellerLead', true);
    $statoLead = get_post_meta($post->ID, 'statoLead', true);
    $nomeCliente = get_post_meta($post->ID, 'nomeCliente', true);
    $cognomeCliente = get_post_meta($post->ID, 'cognomeCliente', true);
    $indirizzoCliente = get_post_meta($post->ID, 'indirizzoCliente', true);
    $cittaCliente = get_post_meta($post->ID, 'cittaCliente', true);
    $provCliente = get_post_meta($post->ID, 'provCliente', true);
    $capCliente = get_post_meta($post->ID, 'capCliente', true);
    $telCliente = get_post_meta($post->ID, 'telCliente', true);
    $emailCliente = get_post_meta($post->ID, 'emailCliente', true);
    $cfCliente = get_post_meta($post->ID, 'cfCliente', true);
    $ivaAziendaCliente = get_post_meta($post->ID, 'ivaAziendaCliente', true);
    $nomeAziendaCliente = get_post_meta($post->ID, 'nomeAziendaCliente', true);
    $settoreAziendaCliente = get_post_meta($post->ID, 'settoreAziendaCliente', true);
    $indirizzoAziendaCliente = get_post_meta($post->ID, 'indirizzoAziendaCliente', true);
    $cittaAziendaCliente = get_post_meta($post->ID, 'cittaAziendaCliente', true);
    $provAziendaCliente = get_post_meta($post->ID, 'provAziendaCliente', true);
    $capAziendaCliente = get_post_meta($post->ID, 'capAziendaCliente', true);
    $codDestCliente = get_post_meta($post->ID, 'codDestCliente', true);
    $pecCliente = get_post_meta($post->ID, 'pecCliente', true);
    
    $noteLead = get_post_meta($post->ID, 'noteLead', true);
    $notaGestore = get_post_meta($post->ID, 'notaGestore', true);
    $notaReseller = get_post_meta($post->ID, 'notaReseller', true);
    $notaAgente = get_post_meta($post->ID, 'notaAgente', true);
    
    $dataInserimento = get_post_meta($post->ID, 'dataInserimento', true);
    
    $leadIDKli = get_post_meta($post->ID, 'leadIDKli', true);
    
    ?>
      
      
      <div style="padding:8px;background-color:#padding:8px;background-color: #d3efd6;">
          <p style="margin:0 0 4px 8px"><strong>CLIENTE ASSEGNATO</strong></p>
          <input type="text" style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="leadIDKli" value="<?php echo $leadIDKli; ?>" id="leadIDKli">
          <p style="margin:0 0 4px 0"><strong>CAMPAGNA</strong></p>
          <label for style="margin:0 0 4px 8px"><strong>Scegli una campagna per questo lead</strong></label>
          <!-- INIZIO CREO LISTA CAMPAGNE -->
          <?php //$campagneLeadArray = array('');
         $the_queryC = new WP_Query( array( 'post_type' => 'campagne' ) );//carico tutte le campagne
         if ( $the_queryC->have_posts() ) {
             while ( $the_queryC->have_posts() ) {
                 $the_queryC->the_post();
                 // $listaAgentiCampagna = get_post_meta($post->ID, 'listaAgentiCampagna', true);
                 // echo "lista ag.: ".$listaAgentiCampagna;
                 // $agentiLeadArray[] = $listaAgentiCampagna;
                 $campagneLeadArray[] = get_the_title();
                 $campagneLeadIDArray[] = get_the_ID();//aggiungo l'id, su cui fare il test
                }
            }
            ?>
        <!-- FINE CREO LISTA CAMPAGNE -->
        <?php 
        $the_queryCampNome = new WP_Query( array( 'post_type' => 'campagne', 'page_id' => $campagnaLeadID ) );//carico tutte le campagne
        if ( $the_queryCampNome->have_posts() ) {
            while ( $the_queryCampNome->have_posts() ) {
                $the_queryCampNome->the_post();
                $nomeCampagna = get_the_title();
            }
        }
        echo $nomeCampagna." - ".$campagnaLeadID;
        ?>
        <select id="campagnaLeadID" name="campagnaLeadID" style="margin:0 0 4px 0">
            <?php
                $totCampagneLeadIDArray = count ($campagneLeadIDArray);
                for ($campID = 0; $campID < $totCampagneLeadIDArray; $campID++) {
                    if ($campagneLeadIDArray[$campID] != $campagnaLeadID) { ?>
                        <option value="<?php echo $campagneLeadIDArray[$campID];?>"><?php echo $campagneLeadIDArray[$campID].' - '.$campagneLeadArray[$campID];?></option>
                        <?php } else { 
                            $numCicloFor = $campID;
                            ?>
                        <option value="<?php echo $campagneLeadIDArray[$campID];?>" selected><?php echo $campagneLeadIDArray[$campID].' - '.$campagneLeadArray[$campID]; ?></option>
                        <?php
                    $titCamp = $campagneLeadArray[$campID];
                }
            }
            ?>
        </select>
        <?php echo "<p style='margin:0 8px 16px 8px'><a href='".home_url()."/wp-admin/post.php?post=".$campagnaLeadID."&action=edit' target='_blank'>Modifica la campagna ".$campagnaLeadID."</a></p>";?>
        <!-- <input value="<?php //echo $campagnaLead;?>" id="campagnaLead" name="campagnaLead" type="text" style="display:noneNO"> -->
        <!-- INIZIO SCELTA AGENTE -->
        <div style="display:flex;margin:0 0 8px 0">
            <p for="agenteLead" style="margin:0 0 4px 8px;width:fit-content;flex-shrink:0"><strong>Attuale agente: </strong></p>
            <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="agenteLead" readonly value="<?php echo $agenteLead;?>" class="form-control" id="agenteLead" readonly>
        </div>
        <label for="agenteLeadScegli" style="margin:0 8px 4px 8px"><strong>Seleziona un altro agente</strong></label>
        <?php if ($campagnaLeadID && $campagnaLeadID!="") {
            $the_queryCa = new WP_Query( array( 'post_type' => 'campagne', 'page_id' => $campagnaLeadID ) );//carico tutte le campagne
            if ( $the_queryCa->have_posts() ) {
                while ( $the_queryCa->have_posts() ) {
                    $the_queryCa->the_post();
                    $lac = get_post_meta($campagnaLeadID, 'listaAgentiCampagna', true);
                    $agentiPerLoopArray = explode("|", $lac);
                    $agentiPerLoopArrayTot = count($agentiPerLoopArray);
                }
            }
            global $current_user;
            $my_user = $current_user->user_login;
            ?>
            <select id="agenteLeadScegli" name="agenteLeadScegli" style="margin:0 8px 4px 0">
                <option value="">Scegli...</option>
                <option value="<?php echo $my_user;?>"><?php echo $my_user;?></option>
                <?php for ($ageID = 0; $ageID < $agentiPerLoopArrayTot; $ageID++) {
                    if ($agentiPerLoopArray[$ageID]!=$agenteLeadScegli ) { ?>
                        <option value="<?php echo $agentiPerLoopArray[$ageID];?>"><?php echo $agentiPerLoopArray[$ageID];?></option>
                        <?php } else { ?>
                            <option value="<?php echo $agentiPerLoopArray[$ageID];?>" selected><?php echo $agentiPerLoopArray[$ageID];?></option>
                            <?php $nomeAgente = $agentiPerLoopArray[$ageID];
                    }
                } ?>
            </select>
            <button id="agenteLeadScegliBtn" type="button" style="padding:8px 16px;border-radius:50px;border:none;background-color:#00a612;color:#fff;cursor:pointer">CAMBIA</button>
            <p id="agenteLeadScegliAvviso" style="display:none;color:#f00;margin-left:8px">Ora premi il bottone "Aggiorna"</p>
            <?php } else { ?>
                <p style="margin:0 0 8px 0">Per scegliere un agente, prima seleziona una campagna</p>
                <?php } ?>
                <!-- FINE SCELTA AGENTE -->
            </div>
            <div style="padding:8px;background-color:#c8d0ff">
                <p style="margin:0 0 4px 0"><strong>STATO</strong></p>
                <label for="statoLead">Stato del lead:</label>
        <!-- INIZIO CREO LISTA STATI -->
         <?php $statoLeadArray = array('');
         $the_query = new WP_Query( array( 'post_type' => 'stati','orderby' => 'meta_value_num', 'meta_key' => 'ordineStato','order' => 'ASC' ) );
        if ( $the_query->have_posts() ) {
            while ( $the_query->have_posts() ) {
                $the_query->the_post();
                $statoLeadArray[] = get_the_title();
            }
        }
        ?>
        <!-- FINE CREO LISTA STATI -->
        <select id="statoLead" name="statoLead" style="margin-right:20px;margin-left:20px">
            <?php foreach($statoLeadArray as $key => $valuestLead) {
                if($valuestLead != $statoLead) { ?>
                    <option><?php echo $valuestLead; ?></option>
                <?php } else { ?>
                    <option selected><?php echo $valuestLead; ?></option>
                <?php }
            } ?>
        </select>
    </div>
    <div style="padding:8px;background-color:#ffe0e0">
        <p style="margin:0 0 4px 0"><strong>CLIENTE</strong></p>
        <label for style="margin:0 0 4px 8px"><strong>Indica tipo cliente</strong></label>
        <select id="tipoLead" name="tipoLead" style="margin:0 0 4px 0">
            <?php $tipoLeadArray = array('privato','business');?>
            <?php foreach($tipoLeadArray as $key => $valueTipolead) {
                if($valueTipolead != $tipoLead) { ?>
                    <option><?php echo $valueTipolead; ?></option>
                <?php } else { ?>
                    <option selected><?php echo $valueTipolead; ?></option>
                <?php }
            } ?>
        </select>
    </div>
    <div style="padding:8px;background-color:#f8c797">
        <p style="margin:0 0 4px 0"><strong>DATA INSERIMENTO</strong></p>
        <p style="margin:0 0 4px 8px"><strong>Data di inserimento di questo lead (non modificabile)</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="dataInserimento" value="<?php echo $dataInserimento; ?>" id="dataInserimento">
    </div>    
    <div style="padding:8px;background-color:#f8c797">
        <p style="margin:0 0 4px 0"><strong>DATI CLIENTE</strong></p>
        <p style="margin:0 0 4px 8px"><strong>Nome</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="nomeCliente" value="<?php echo $nomeCliente; ?>" id="nomeCliente">
        <p style="margin:0 0 4px 8px"><strong>Cognome</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="cognomeCliente" value="<?php echo $cognomeCliente; ?>" id="cognomeCliente">
        <p style="margin:0 0 4px 8px"><strong>Email</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="emailCliente" value="<?php echo $emailCliente; ?>" id="emailCliente">
        <p style="margin:0 0 4px 8px"><strong>Numero di telefono</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="telCliente" value="<?php echo $telCliente; ?>" id="telCliente">
        <p style="margin:0 0 4px 8px"><strong>Codice destinatario</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="codDestCliente" value="<?php echo $codDestCliente; ?>" id="codDestCliente">
        <p style="margin:0 0 4px 8px"><strong>PEC</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="pecCliente" value="<?php echo $pecCliente; ?>" id="pecCliente">
    </div>    
    <div style="padding:8px;background-color:#fcc4ff">
        <p style="margin:0 0 4px 0"><strong>DATI CLIENTE PRIVATO</strong></p>
        <p style="margin:0 0 4px 8px"><strong>Indirizzo completo</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="indirizzoCliente" value="<?php echo $indirizzoCliente; ?>" id="indirizzoCliente">
        <p style="margin:0 0 4px 8px"><strong>Città</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="cittaCliente" value="<?php echo $cittaCliente; ?>" id="cittaCliente">
        <p style="margin:0 0 4px 8px"><strong>Provincia</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="provCliente" value="<?php echo $provCliente; ?>" id="provCliente">
        <p style="margin:0 0 4px 8px"><strong>CAP</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="capCliente" value="<?php echo $capCliente; ?>" id="capCliente">
        <p style="margin:0 0 4px 8px"><strong>Codice Fiscale</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="cfCliente" value="<?php echo $cfCliente; ?>" id="cfCliente">
    </div>
    <div style="padding:8px;background-color:#fff2bf">
        <p style="margin:0 0 4px 0"><strong>DATI CLIENTE BUSINESS</strong></p>
        <p style="margin:0 0 4px 0"><strong>AZIENDA (se privato non compilare i seguenti)</strong></p>
        <p style="margin:0 0 4px 8px"><strong>Ragione sociale</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="nomeAziendaCliente" value="<?php echo $nomeAziendaCliente; ?>" id="nomeAziendaCliente">
        <p style="margin:0 0 4px 8px"><strong>Settore commerciale</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="settoreAziendaCliente" value="<?php echo $settoreAziendaCliente; ?>" id="settoreAziendaCliente">
        <p style="margin:0 0 4px 8px"><strong>P.IVA</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="ivaAziendaCliente" value="<?php echo $ivaAziendaCliente; ?>" id="ivaAziendaCliente" type="number" size="11">
        <p style="margin:0 0 4px 8px"><strong>Sede legale</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="indirizzoAziendaCliente" value="<?php echo $indirizzoAziendaCliente; ?>" id="indirizzoAziendaCliente">
        <p style="margin:0 0 4px 8px"><strong>Città</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="cittaAziendaCliente" value="<?php echo $cittaAziendaCliente; ?>" id="cittaAziendaCliente">
        <p style="margin:0 0 4px 8px"><strong>Provincia</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="provAziendaCliente" value="<?php echo $provAziendaCliente; ?>" id="provAziendaCliente">
        <p style="margin:0 0 4px 8px"><strong>CAP</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="capAziendaCliente" value="<?php echo $capAziendaCliente; ?>" id="capAziendaCliente">
    </div>
    <div style="padding:8px;background-color:#e2f7fb">
        <p style="margin:0 0 4px 8px"><strong>NOTE</strong></p>
        <p style="margin:0 0 4px 8px"><strong>Nota cliente</strong></p>
        <textarea style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="noteLead" id="noteLead"><?php echo $noteLead; ?></textarea>
        <p style="margin:0 0 4px 8px"><strong>Nota gestore</strong></p>
        <textarea style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="notaGestore" id="notaGestore"><?php echo $notaGestore; ?></textarea>
        <p style="margin:0 0 4px 8px"><strong>Nota reseller</strong></p>
        <textarea style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="notaReseller" id="notaReseller"><?php echo $notaReseller; ?></textarea>
        <p style="margin:0 0 4px 8px"><strong>Nota agente</strong></p>
        <textarea style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="notaAgente" id="notaAgente"><?php echo $notaAgente; ?></textarea>
    </div>
    <?php
  
  }
  
  function campi_personalizzati_add_custom_boxL() {
  
      $screens = array( 
                  'leads', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiL',
                  'Inserisci i dati del lead', //** B **
                  'campi_personalizzati_inner_custom_box_leads',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxL' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdataL( $post_id ) {
  
    // Check if our nonce is set.
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_leads_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_leads_nonce'];
  
    // Verify that the nonce is valid.
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_leads' ) )
        return $post_id;
  
    // If this is an autosave, our form has not been submitted, so we don't want to do anything.
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    // Check the user's permissions.
    if ( 'leads' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
  
    /* OK, its safe for us to save the data now. */
  
      
    // Sanitize user input.
    $tipoLead_a = $_POST['tipoLead'];
    // $campagnaLead_a = $_POST['campagnaLead'];
    $campagnaLeadID_a = $_POST['campagnaLeadID'];
    $agenteLead_a = $_POST['agenteLead'];
    $statoLead_a = $_POST['statoLead'];
    $nomeCliente_a = sanitize_text_field( $_POST['nomeCliente'] );
    $cognomeCliente_a = sanitize_text_field( $_POST['cognomeCliente'] );
    $indirizzoCliente_a = sanitize_text_field( $_POST['indirizzoCliente'] );
    $cittaCliente_a = sanitize_text_field( $_POST['cittaCliente'] );
    $provCliente_a = sanitize_text_field( $_POST['provCliente'] );
    $capCliente_a = sanitize_text_field( $_POST['capCliente'] );
    $telCliente_a = sanitize_text_field( $_POST['telCliente'] );
    $emailCliente_a = sanitize_text_field( $_POST['emailCliente'] );
    $cfCliente_a = sanitize_text_field( $_POST['cfCliente'] );
    $ivaAziendaCliente_a = sanitize_text_field( $_POST['ivaAziendaCliente'] );
    $nomeAziendaCliente_a = sanitize_text_field( $_POST['nomeAziendaCliente'] );
    $settoreAziendaCliente_a = sanitize_text_field( $_POST['settoreAziendaCliente'] );
    $indirizzoAziendaCliente_a = sanitize_text_field( $_POST['indirizzoAziendaCliente'] );
    $cittaAziendaCliente_a = sanitize_text_field( $_POST['cittaAziendaCliente'] );
    $provAziendaCliente_a = sanitize_text_field( $_POST['provAziendaCliente'] );
    $capAziendaCliente_a = sanitize_text_field( $_POST['capAziendaCliente'] );
    $noteLead_a = sanitize_text_field( $_POST['noteLead'] );
    $notaGestore_a = sanitize_text_field( $_POST['notaGestore'] );
    $notaReseller_a = sanitize_text_field( $_POST['notaReseller'] );
    $notaAgente_a = sanitize_text_field( $_POST['notaAgente'] );
    $dataInserimento_a = sanitize_text_field( $_POST['dataInserimento'] );
    $leadIDKli_a = sanitize_text_field( $_POST['leadIDKli'] );
    $codDestCliente_a = sanitize_text_field( $_POST['codDestCliente'] );
    $pecCliente_a = sanitize_text_field( $_POST['pecCliente'] );
    
    // Update the meta field in the database.
    update_post_meta( $post_id, 'tipoLead', $tipoLead_a );
    // update_post_meta( $post_id, 'campagnaLead', $campagnaLead_a );
    update_post_meta( $post_id, 'campagnaLeadID', $campagnaLeadID_a );
    update_post_meta( $post_id, 'agenteLead', $agenteLead_a );
    update_post_meta( $post_id, 'statoLead', $statoLead_a );
    update_post_meta( $post_id, 'nomeCliente', $nomeCliente_a );
    update_post_meta( $post_id, 'cognomeCliente', $cognomeCliente_a );
    update_post_meta( $post_id, 'indirizzoCliente', $indirizzoCliente_a );
    update_post_meta( $post_id, 'cittaCliente', $cittaCliente_a );
    update_post_meta( $post_id, 'provCliente', $provCliente_a );
    update_post_meta( $post_id, 'capCliente', $capCliente_a );
    update_post_meta( $post_id, 'telCliente', $telCliente_a );
    update_post_meta( $post_id, 'emailCliente', $emailCliente_a );
    update_post_meta( $post_id, 'cfCliente', $cfCliente_a );
    update_post_meta( $post_id, 'ivaAziendaCliente', $ivaAziendaCliente_a );
    update_post_meta( $post_id, 'nomeAziendaCliente', $nomeAziendaCliente_a );
    update_post_meta( $post_id, 'settoreAziendaCliente', $settoreAziendaCliente_a );
    update_post_meta( $post_id, 'indirizzoAziendaCliente', $indirizzoAziendaCliente_a );
    update_post_meta( $post_id, 'cittaAziendaCliente', $cittaAziendaCliente_a );
    update_post_meta( $post_id, 'provAziendaCliente', $provAziendaCliente_a );
    update_post_meta( $post_id, 'capAziendaCliente', $capAziendaCliente_a );
    update_post_meta( $post_id, 'noteLead', $noteLead_a );
    update_post_meta( $post_id, 'notaGestore', $notaGestore_a );
    update_post_meta( $post_id, 'notaReseller', $notaReseller_a );
    update_post_meta( $post_id, 'notaAgente', $notaAgente_a );
    update_post_meta( $post_id, 'dataInserimento', $dataInserimento_a );
    update_post_meta( $post_id, 'leadIDKli', $leadIDKli_a );
    update_post_meta( $post_id, 'codDestCliente', $codDestCliente_a );
    update_post_meta( $post_id, 'pecCliente', $pecCliente_a );

       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataL' );
  /*---FINE CAMPI PERSONALIZZATI PER LEADS---*/

    function aggiungi_js_admin() {
    wp_register_script( 'aggiorna_aggiungi_js_admin', '/wp-content/themes/yon/js/comandi-admin.js', array( 'jquery' ), '1.0', true );
    wp_enqueue_script( 'aggiorna_aggiungi_js_admin' );
}

add_action( 'admin_enqueue_scripts', 'aggiungi_js_admin' );

/*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: STATI ----------------*/

/*--- CAMPI PERSONALIZZATI PER LANDING---*/
 
function campi_personalizzati_inner_custom_box_landing( $post ) {

    // Add an nonce field so we can check for it later.
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_landing', 'campi_personalizzati_inner_custom_box_landing_nonce' );
    //valori obbligatori
    $campagnaLandingID = get_post_meta($post->ID, 'campagnaLandingID', true);
    $campagnaLanding = get_post_meta($post->ID, 'campagnaLanding', true);
    $resellerLanding = get_post_meta($post->ID, 'resellerLanding', true);
    $agenteLanding = get_post_meta($post->ID, 'agenteLanding', true);
    $emailCliCreazioneLeadLanding = get_post_meta($post->ID, 'emailCliCreazioneLeadLanding', true);
    //valori default
    $tipoLeadLanding = get_post_meta($post->ID, 'tipoLeadLanding', true);
    $tipoLeadObblLanding = get_post_meta($post->ID, 'tipoLeadObblLanding', true);
    $nomeClienteLanding = get_post_meta($post->ID, 'nomeClienteLanding', true);
    $nomeClienteObblLanding = get_post_meta($post->ID, 'nomeClienteObblLanding', true);
    $cognomeClienteLanding = get_post_meta($post->ID, 'cognomeClienteLanding', true);
    $cognomeClienteObblLanding = get_post_meta($post->ID, 'cognomeClienteObblLanding', true);
    $telClienteLanding = get_post_meta($post->ID, 'telClienteLanding', true);
    $telClienteObblLanding = get_post_meta($post->ID, 'telClienteObblLanding', true);
    $emailClienteLanding = get_post_meta($post->ID, 'emailClienteLanding', true);
    $emailClienteObblLanding = get_post_meta($post->ID, 'emailClienteObblLanding', true);
    // non default
    $indirizzoClienteLanding = get_post_meta($post->ID, 'indirizzoClienteLanding', true);
    $indirizzoClienteObblLanding = get_post_meta($post->ID, 'indirizzoClienteObblLanding', true);
    $cittaClienteLanding = get_post_meta($post->ID, 'cittaClienteLanding', true);
    $cittaClienteObblLanding = get_post_meta($post->ID, 'cittaClienteObblLanding', true);
    $provClienteLanding = get_post_meta($post->ID, 'provClienteLanding', true);
    $provClienteObblLanding = get_post_meta($post->ID, 'provClienteObblLanding', true);
    $capClienteLanding = get_post_meta($post->ID, 'capClienteLanding', true);
    $capClienteObblLanding = get_post_meta($post->ID, 'capClienteObblLanding', true);
    $cfClienteLanding = get_post_meta($post->ID, 'cfClienteLanding', true);
    $cfClienteObblLanding = get_post_meta($post->ID, 'cfClienteObblLanding', true);
    $ivaAziendaClienteLanding = get_post_meta($post->ID, 'ivaAziendaClienteLanding', true);
    $ivaAziendaClienteObblLanding = get_post_meta($post->ID, 'ivaAziendaClienteObblLanding', true);
    $nomeAziendaClienteLanding = get_post_meta($post->ID, 'nomeAziendaClienteLanding', true);
    $nomeAziendaClienteObblLanding = get_post_meta($post->ID, 'nomeAziendaClienteObblLanding', true);
    $settoreAziendaClienteLanding = get_post_meta($post->ID, 'settoreAziendaClienteLanding', true);
    $settoreAziendaClienteObblLanding = get_post_meta($post->ID, 'settoreAziendaClienteObblLanding', true);
    $indirizzoAziendaClienteLanding = get_post_meta($post->ID, 'indirizzoAziendaClienteLanding', true);
    $indirizzoAziendaClienteObblLanding = get_post_meta($post->ID, 'indirizzoAziendaClienteObblLanding', true);
    $cittaAziendaClienteLanding = get_post_meta($post->ID, 'cittaAziendaClienteLanding', true);
    $cittaAziendaClienteObblLanding = get_post_meta($post->ID, 'cittaAziendaClienteObblLanding', true);
    $provAziendaClienteLanding = get_post_meta($post->ID, 'provAziendaClienteLanding', true);
    $provAziendaClienteObblLanding = get_post_meta($post->ID, 'provAziendaClienteObblLanding', true);
    $capAziendaClienteLanding = get_post_meta($post->ID, 'capAziendaClienteLanding', true);
    $capAziendaClienteObblLanding = get_post_meta($post->ID, 'capAziendaClienteObblLanding', true);
    $noteLeadLanding = get_post_meta($post->ID, 'noteLeadLanding', true);
    $noteLeadObblLanding = get_post_meta($post->ID, 'noteLeadObblLanding', true);

    if (!$nomeClienteLanding || $nomeClienteLanding=="") {
        $nomeClienteLanding = "s";
    } 
    if (!$nomeClienteObblLanding || $nomeClienteObblLanding=="") {
        $nomeClienteObblLanding = "s";
    }
    if (!$cognomeClienteLanding || $cognomeClienteLanding=="") {
        $cognomeClienteLanding = "s";
    } 
    if (!$cognomeClienteObblLanding || $cognomeClienteObblLanding=="") {
        $cognomeClienteObblLanding = "s";
    } 
    if (!$tipoLeadLanding || $tipoLeadLanding=="") {
        $tipoLeadLanding = "s";
    } 
    if (!$tipoLeadObblLanding || $tipoLeadObblLanding=="") {
        $tipoLeadObblLanding = "s";
    } 
    if (!$telClienteLanding || $telClienteLanding=="") {
        $telClienteLanding = "s";
    }
    if (!$telClienteObblLanding || $telClienteObblLanding=="") {
        $telClienteObblLanding = "s";
    }
    if (!$emailClienteLanding || $emailClienteLanding=="") {
        $emailClienteLanding = "s";
    }
    if (!$emailClienteObblLanding || $emailClienteObblLanding=="") {
        $emailClienteObblLanding = "s";
    }
    ?>
    
    
<div style="padding:8px;padding:8px;background-color: #d3efd6;">
    <p style="margin:0 0 4px 0;font-size:18px"><strong>CAMPAGNA</strong></p>
    <label for="campagnaLandingID" style="margin:0 16px 4px 8px"><em>Scegli la campagna di riferimento per questa landing</em></label>
    <!-- INIZIO CREO LISTA CAMPAGNE -->
    <?php
    $campagneLeadLandingArray=array();
    $campagneLeadLandingIDArray=array();
    $the_queryCaLand = new WP_Query( array( 'post_type' => 'campagne' ) );//carico tutte le campagne
    if ( $the_queryCaLand->have_posts() ) {
        while ( $the_queryCaLand->have_posts() ) {
            $the_queryCaLand->the_post();
            $campagneLeadLandingArray[] = get_the_title();
            $campagneLeadLandingIDArray[] = get_the_ID();//aggiungo l'id, su cui fare il test
        }
        $totcampagneLeadLandingIDArray = count ($campagneLeadLandingIDArray);
    }
    ?>
    <!-- FINE CREO LISTA CAMPAGNE -->
    <select id="campagnaLandingID" name="campagnaLandingID" style="margin:0 0 4px 0">
        <option value="nessuna">NO LANDING</option>
        <?php
        for ($and = 0; $and < $totcampagneLeadLandingIDArray; $and++) {
            if ($campagneLeadLandingIDArray[$and] != $campagnaLandingID) { ?>
                <option value="<?php echo $campagneLeadLandingIDArray[$and];?>"><?php echo $campagneLeadLandingIDArray[$and].' - '.$campagneLeadLandingArray[$and];?></option>
                <?php } else { ?>
                    <option value="<?php echo $campagneLeadLandingIDArray[$and];?>" selected><?php echo $campagneLeadLandingIDArray[$and].' - '.$campagneLeadLandingArray[$and]; ?></option>
                    <?php $titCamp = $campagneLeadLandingArray[$and];
            }
        } ?>
    </select>
    <input value="<?php echo $titCamp;?>" id="campagnaLanding" name="campagnaLanding" type="text" readonly style="display:none">
    <p style="margin:0 0 12px 0">Dopo aver scelto la campagna, scegli anche il template "landing" nel box a destra "<strong>Attributi della pagina</strong>", poi pubblica.<br>Se non scegli il template "Landing", questa pagina non si trasformerà in una landing.<br>
    La campagna è già dotata di gestore e osservatore (partner), quindi è necessario scegliere un reseller e il relativo agente</p>
    <!-- INIZIO NEGOZIO E AGENTE -->
     <p style="margin:0 0 4px 0;font-size:18px"><strong>RESELLER E AGENTE DI RIFERIMENTO</strong></p>
    <?php
        if ($campagnaLandingID && $campagnaLandingID !="") { 
            $the_queryCaLand = new WP_Query( array( 'post_type' => 'campagne', 'page_id' => $campagnaLandingID ) );//carico tutte le campagne
            if ( $the_queryCaLand->have_posts() ) {
                while ( $the_queryCaLand->have_posts() ) {
                    $the_queryCaLand->the_post();
                    //creo lista e totale reseller
                    $listaResellerCampagnaXLand = get_post_meta($campagnaLandingID, 'listaResellerCampagna', true);//multiplo
                    $listaResellerCampagnaXLandArray = explode("|",$listaResellerCampagnaXLand);
                    $listaResellerCampagnaXLandTot = count($listaResellerCampagnaXLandArray);
                    //creo lista e totale agenti
                    // $listaAgentiCampagnaXLand = get_post_meta($campagnaLandingID, 'listaAgentiCampagna', true);//multiplo
                    // $listaAgentiCampagnaXLandArray = explode("|",$listaAgentiCampagnaXLand);
                    // $listaAgentiCampagnaXLandTot = count($listaAgentiCampagnaXLandArray);
                    // $negoziStr = get_post_meta($campagnaLandingID, 'listaNegoziCampagna', true);
                    // $negoziArr = explode(",", $negoziStr);
                    // $negoziArrTot = count($negoziArr);
                    // $agentiStr = get_post_meta($campagnaLandingID, 'listaAgentiCampagna', true);
                    // $agentiArr = explode(",", $agentiStr);
                    // $agentiArrTot = count($agentiArr);
                }
            } ?>
            <div style="display:flex;justify-content:start;align-items:center;margin:0 0 16px 0">
                <label for="resellerLanding" style="margin:0 16px 4px 8px">Scegli il reseller di riferimento per questa landing</label>
                <select id="resellerLanding" name="resellerLanding" style="margin:0 0 0px 0">
                    <option value="">Nessun reseller</option>
                    <?php
                    for ($reseLand = 0; $reseLand < $listaResellerCampagnaXLandTot; $reseLand++) {
                        if ($listaResellerCampagnaXLandArray[$reseLand] != $resellerLanding) { ?>
                            <option value="<?php echo $listaResellerCampagnaXLandArray[$reseLand];?>"><?php echo $listaResellerCampagnaXLandArray[$reseLand];?></option>
                        <?php } else { ?>
                            <option value="<?php echo $listaResellerCampagnaXLandArray[$reseLand];?>" selected><?php echo $listaResellerCampagnaXLandArray[$reseLand];?></option>
                        <?php }
                    } ?>
                </select>
            </div>
            <div style="display:flex;justify-content:start;align-items:center;margin:0 0 16px 0">
                <label for="agenteLanding" style="margin:0 16px 4px 8px">Scegli l'agente di riferimento per questa landing</label>
                <?php if ($resellerLanding && $resellerLanding!="") { 
                    $agente_queryLand = new WP_User_Query( array( 'meta_key' => 'reseller', 'meta_value' => $resellerLanding, 'meta_compare' => '=',  'role__in' => array( 'agente', 'storemanager' ) ) );
                        if ( ! empty( $agente_queryLand->get_results() ) ) {
                            echo "<select id='agenteLanding' name='agenteLanding' style='margin:0 0 0px 0'>";
                            foreach ( $agente_queryLand->get_results() as $agenteLand ) {
                                $nomeAgente = $agenteLand->display_name;
                                if ($nomeAgente == $agenteLanding) {
                                    echo "<option value='$nomeAgente' selected>$nomeAgente</option>";
                                } else {
                                    echo "<option value='$nomeAgente'>$nomeAgente</option>";
                                }
                            }
                            echo "</select>";
                        } else {
                            echo 'Non ho trovato reseller, aggiungine uno';
                        }
                    ?>
                    
                <?php } else {
                    echo "Scegli un reseller e SALVA/AGGIORNA per visualizzare la lista dei relativi agenti";
                } ?>
            </div>

            <!-- <select id="agenteLanding" name="agenteLanding" style="margin:0 0 0px 0">
                <option value="">Nessun agente</option>
                <?php
                // for ($agenteLand = 0; $agenteLand < $listaAgentiCampagnaXLandTot; $agenteLand++) {
                //     if ($listaAgentiCampagnaXLandArray[$agenteLand] != $agenteLanding) { ?>
                        <option value="<?php //echo $listaAgentiCampagnaXLandArray[$agenteLand];?>"><?php //echo $listaAgentiCampagnaXLandArray[$agenteLand];?></option>
                    <?php //} else { ?>
                        <option value="<?php //echo $listaAgentiCampagnaXLandArray[$agenteLand];?>" selected><?php //echo $listaAgentiCampagnaXLandArray[$agenteLand];?></option>
                    <?php //}
                //} ?>
            </select> -->
            
            <div style="display:flex;justify-content:start;align-items:center;margin:0 0 16px 0">
                <label for="emailCliCreazioneLeadLanding" style="margin:0 16px 4px 8px">Invia un'email al cliente quando crei la relativa lead</label>
                <select id="emailCliCreazioneLeadLanding" name="emailCliCreazioneLeadLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                    <?php if ($emailCliCreazioneLeadLanding=="s") { ?>
                        <option value="s" selected>Sì</option>
                        <option value="n">No</option>
                    <?php } else { ?>
                        <option value="n" selected>No</option>
                        <option value="s">Sì</option>
                    <?php } ?>
                </select>
            </div>

    <?php } else { ?>
        <p style="margin:0 0 12px 0">Per aggiungere un NEGOZIO e/o un AGENTE a questa landing, è necessario selezionare prima una campagna</p>
    <?php } ?>
</div>
<div style="padding:8px;padding:8px;background-color: #fff6af;">
    <div style="margin:0 0 8px 0;padding:8px 8px 16px 8px">
        <p style="margin:0 0 4px 0;font-size:18px;"><strong>DATI DA RICHIEDERE</strong></p>
        <p style="margin:0 0 12px 0"><strong>Decidi quali campi dovranno essere mostrati per la creazione del lead e quali saranno obbligatori</strong></p>
    </div>
    <p style="margin:16px 0 0 0">DATI ESSENZIALI (attivi per default)</p>
    <div style="display:flex;padding:8px 16px;border-bottom:1px solid #ccc">
        <div style="width:30%;font-weight:700;text-transform:uppercase">Nome</div>
        <div style="width:20%;font-weight:700;text-transform:uppercase">Visibile</div>
        <div style="width:20%;font-weight:700;text-transform:uppercase">Obbligatorio</div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex;">
        <div style="width:30%">
            <label for="tipoLeadLanding" style="margin:0 16px 4px 8px"><em>Tipo di cliente (privato o azienda)</em></label>
        </div>
        <div style="width:20%">
            <select id="tipoLeadLanding" name="tipoLeadLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($tipoLeadLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="tipoLeadObblLanding" name="tipoLeadObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($tipoLeadObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex;">
        <div style="width:30%">
            <label for="nomeClienteLanding" style="margin:0 8px 4px 8px"><em>Nome del cliente</em></label>
        </div>
        <div style="width:20%">
            <select id="nomeClienteLanding" name="nomeClienteLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
            <?php if ($nomeClienteLanding=="s") { ?>
                <option value="s" selected>Sì</option>
                <option value="n">No</option>
            <?php } else { ?>
                <option value="n" selected>No</option>
                <option value="s">Sì</option>
            <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="nomeClienteObblLanding" name="nomeClienteObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($nomeClienteObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex;">
        <div style="width:30%">
            <label for="cognomeClienteLanding" style="margin:0 8px 4px 8px"><em>Cognome del cliente</em></label>
        </div>
        <div style="width:20%">
            <select id="cognomeClienteLanding" name="cognomeClienteLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($cognomeClienteLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="cognomeClienteObblLanding" name="cognomeClienteObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($cognomeClienteObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex;">
        <div style="width:30%">
            <label for="telClienteLanding" style="margin:0 8px 4px 8px"><em>Telefono del cliente</em></label>
        </div>
        <div style="width:20%">
            <select id="telClienteLanding" name="telClienteLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($telClienteLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="telClienteObblLanding" name="telClienteObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($telClienteObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex;">
        <div style="width:30%">
            <label for="emailClienteLanding" style="margin:0 8px 4px 8px"><em>Email del cliente</em></label>
        </div>
        <div style="width:20%">
            <select id="emailClienteLanding" name="emailClienteLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($emailClienteLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="emailClienteObblLanding" name="emailClienteObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($emailClienteObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
    <p style="margin:16px 0 0px 8px">DATI PER CLIENTI DI TIPO PRIVATO</p>
    <div style="display:flex;padding:8px 16px;border-bottom:1px solid #ccc">
        <div style="width:30%;font-weight:700;text-transform:uppercase">Nome</div>
        <div style="width:20%;font-weight:700;text-transform:uppercase">Visibile</div>
        <div style="width:20%;font-weight:700;text-transform:uppercase">Obbligatorio</div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex">
        <div style="width:30%">
            <label for="indirizzoClienteLanding" style="margin:0 8px 4px 8px"><em>Indirizzo</em></label>
        </div>
        <div style="width:20%">
            <select id="indirizzoClienteLanding" name="indirizzoClienteLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($indirizzoClienteLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="indirizzoClienteObblLanding" name="indirizzoClienteObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($indirizzoClienteObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex">
        <div style="width:30%">
            <label for="cittaClienteLanding" style="margin:0 8px 4px 8px"><em>Città</em></label>
        </div>
        <div style="width:20%">
            <select id="cittaClienteLanding" name="cittaClienteLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($cittaClienteLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="cittaClienteObblLanding" name="cittaClienteObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($cittaClienteObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex">
        <div style="width:30%">
            <label for="provClienteLanding" style="margin:0 8px 4px 8px"><em>Provincia</em></label>
        </div>
        <div style="width:20%">
            <select id="provClienteLanding" name="provClienteLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($provClienteLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="provClienteObblLanding" name="provClienteObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($provClienteObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex">
        <div style="width:30%">
            <label for="capClienteLanding" style="margin:0 8px 4px 8px"><em>CAP</em></label>
        </div>
        <div style="width:20%">
            <select id="capClienteLanding" name="capClienteLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($capClienteLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="capClienteObblLanding" name="capClienteObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($capClienteObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex">
        <div style="width:30%">
            <label for="cfClienteLanding" style="margin:0 8px 4px 8px"><em>Codice fiscale</em></label>
        </div>
        <div style="width:20%">
            <select id="cfClienteLanding" name="cfClienteLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($cfClienteLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="cfClienteObblLanding" name="cfClienteObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($cfClienteObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex">
        <div style="width:30%">
            <label for="ivaAziendaClienteLanding" style="margin:0 8px 4px 8px"><em>Partita IVA</em></label>
        </div>
        <div style="width:20%">
            <select id="ivaAziendaClienteLanding" name="ivaAziendaClienteLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($ivaAziendaClienteLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="ivaAziendaClienteObblLanding" name="ivaAziendaClienteObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($ivaAziendaClienteObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
    <p style="margin:16px 0 0px 8px">DATI PER CLIENTI DI TIPO BUSINESS</p>
    <div style="display:flex;padding:8px 16px;border-bottom:1px solid #ccc">
        <div style="width:30%;font-weight:700;text-transform:uppercase">Nome</div>
        <div style="width:20%;font-weight:700;text-transform:uppercase">Visibile</div>
        <div style="width:20%;font-weight:700;text-transform:uppercase">Obbligatorio</div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex">
        <div style="width:30%">
            <label for="nomeAziendaClienteLanding" style="margin:0 8px 4px 8px"><em>Ragione sociale</em></label>
        </div>
        <div style="width:20%">
            <select id="nomeAziendaClienteLanding" name="nomeAziendaClienteLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($nomeAziendaClienteLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="nomeAziendaClienteObblLanding" name="nomeAziendaClienteObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($nomeAziendaClienteObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex">
        <div style="width:30%">
            <label for="settoreAziendaClienteLanding" style="margin:0 8px 4px 8px"><em>Seettore commerciale</em></label>
        </div>
        <div style="width:20%">
            <select id="settoreAziendaClienteLanding" name="settoreAziendaClienteLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($settoreAziendaClienteLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="settoreAziendaClienteObblLanding" name="settoreAziendaClienteObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($settoreAziendaClienteObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex">
        <div style="width:30%">
            <label for="indirizzoAziendaClienteLanding" style="margin:0 8px 4px 8px"><em>Indirizzo</em></label>
        </div>
        <div style="width:20%">
            <select id="indirizzoAziendaClienteLanding" name="indirizzoAziendaClienteLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($indirizzoAziendaClienteLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="indirizzoAziendaClienteObblLanding" name="indirizzoAziendaClienteObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($indirizzoAziendaClienteObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex">
        <div style="width:30%">
            <label for="cittaAziendaClienteLanding" style="margin:0 8px 4px 8px"><em>Città</em></label>
        </div>
        <div style="width:20%">
            <select id="cittaAziendaClienteLanding" name="cittaAziendaClienteLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($cittaAziendaClienteLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="cittaAziendaClienteObblLanding" name="cittaAziendaClienteObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($cittaAziendaClienteObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex">
        <div style="width:30%">
            <label for="provAziendaClienteLanding" style="margin:0 8px 4px 8px"><em>Provincia</em></label>
        </div>
        <div style="width:20%">
            <select id="provAziendaClienteLanding" name="provAziendaClienteLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($provAziendaClienteLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="provAziendaClienteObblLanding" name="provAziendaClienteObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($provAziendaClienteObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex">
        <div style="width:30%">
            <label for="capAziendaClienteLanding" style="margin:0 8px 4px 8px"><em>CAP</em></label>
        </div>
        <div style="width:20%">
            <select id="capAziendaClienteLanding" name="capAziendaClienteLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($capAziendaClienteLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="capAziendaClienteObblLanding" name="capAziendaClienteObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($capAziendaClienteObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
    <p style="margin:16px 0 0px 8px">ALTRO</p>
    <div style="display:flex;padding:8px 16px;border-bottom:1px solid #ccc">
        <div style="width:30%;font-weight:700;text-transform:uppercase">Nome</div>
        <div style="width:20%;font-weight:700;text-transform:uppercase">Visibile</div>
        <div style="width:20%;font-weight:700;text-transform:uppercase">Obbligatorio</div>
    </div>
    <div style="border-bottom:1px solid #ccc;margin:0 0 8px 0;padding:8px 8px 16px 8px;display:flex">
        <div style="width:30%">
            <label for="noteLeadLanding" style="margin:0 8px 4px 8px"><em>Nota</em></label>
        </div>
        <div style="width:20%">
            <select id="noteLeadLanding" name="noteLeadLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($noteLeadLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
        <div style="width:20%">
            <select id="noteLeadObblLanding" name="noteLeadObblLanding" style="margin: 0 2% 0 0;flex:0 0 14%;">
                <?php if ($noteLeadObblLanding=="s") { ?>
                    <option value="s" selected>Sì</option>
                    <option value="n">No</option>
                <?php } else { ?>
                    <option value="n" selected>No</option>
                    <option value="s">Sì</option>
                <?php } ?>
            </select>
        </div>
    </div>
</div>
    
<?php  
}


function campi_personalizzati_add_custom_boxLanding() {
      $screens = array( 
                  'page', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed  
      foreach ( $screens as $screen ) {
          add_meta_box(
                  'meta-box-campi_personalizzatiL',
                  'VUOI TRASFORMARE QUESTA PAGINA IN UNA LANDING?', //** B **
                  'campi_personalizzati_inner_custom_box_landing',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxLanding' );

  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdataLanding( $post_id ) {
    // Check if our nonce is set.
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_landing_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_landing_nonce'];
  
    // Verify that the nonce is valid.
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_landing' ) )
        return $post_id;
  
    // If this is an autosave, our form has not been submitted, so we don't want to do anything.
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    // Check the user's permissions.
    if ( 'page' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
  
    /* OK, its safe for us to save the data now. */
  
      
    // Sanitize user input.
    $tipoLeadLanding_a = $_POST['tipoLeadLanding'];
    $tipoLeadObblLanding_a = $_POST['tipoLeadObblLanding'];
    $campagnaLanding_a = $_POST['campagnaLanding'];
    $campagnaLandingID_a = $_POST['campagnaLandingID'];
    $resellerLanding_a = $_POST['resellerLanding'];
    $agenteLanding_a = $_POST['agenteLanding'];
    $emailCliCreazioneLeadLanding_a = $_POST['emailCliCreazioneLeadLanding'];
    
    $nomeClienteLanding_a = sanitize_text_field( $_POST['nomeClienteLanding'] );
    $nomeClienteObblLanding_a = sanitize_text_field( $_POST['nomeClienteObblLanding'] );
    $cognomeClienteLanding_a = sanitize_text_field( $_POST['cognomeClienteLanding'] );
    $cognomeClienteObblLanding_a = sanitize_text_field( $_POST['cognomeClienteObblLanding'] );
    $telClienteLanding_a = sanitize_text_field( $_POST['telClienteLanding'] );
    $telClienteObblLanding_a = sanitize_text_field( $_POST['telClienteObblLanding'] );
    $emailClienteLanding_a = sanitize_text_field( $_POST['emailClienteLanding'] );
    $emailClienteObblLanding_a = sanitize_text_field( $_POST['emailClienteObblLanding'] );

    $indirizzoClienteLanding_a = sanitize_text_field( $_POST['indirizzoClienteLanding'] );
    $indirizzoClienteObblLanding_a = sanitize_text_field( $_POST['indirizzoClienteObblLanding'] );
    $cittaClienteLanding_a = sanitize_text_field( $_POST['cittaClienteLanding'] );
    $cittaClienteObblLanding_a = sanitize_text_field( $_POST['cittaClienteObblLanding'] );
    $provClienteLanding_a = sanitize_text_field( $_POST['provClienteLanding'] );
    $provClienteObblLanding_a = sanitize_text_field( $_POST['provClienteObblLanding'] );
    $capClienteLanding_a = sanitize_text_field( $_POST['capClienteLanding'] );
    $capClienteObblLanding_a = sanitize_text_field( $_POST['capClienteObblLanding'] );
    $cfClienteLanding_a = sanitize_text_field( $_POST['cfClienteLanding'] );
    $cfClienteObblLanding_a = sanitize_text_field( $_POST['cfClienteObblLanding'] );
    $ivaAziendaClienteLanding_a = sanitize_text_field( $_POST['ivaAziendaClienteLanding'] );
    $ivaAziendaClienteObblLanding_a = sanitize_text_field( $_POST['ivaAziendaClienteObblLanding'] );
    $nomeAziendaClienteLanding_a = sanitize_text_field( $_POST['nomeAziendaClienteLanding'] );
    $nomeAziendaClienteObblLanding_a = sanitize_text_field( $_POST['nomeAziendaClienteObblLanding'] );
    $settoreAziendaClienteLanding_a = sanitize_text_field( $_POST['settoreAziendaClienteLanding'] );
    $settoreAziendaClienteObblLanding_a = sanitize_text_field( $_POST['settoreAziendaClienteObblLanding'] );
    $indirizzoAziendaClienteLanding_a = sanitize_text_field( $_POST['indirizzoAziendaClienteLanding'] );
    $indirizzoAziendaClienteObblLanding_a = sanitize_text_field( $_POST['indirizzoAziendaClienteObblLanding'] );
    $cittaAziendaClienteLanding_a = sanitize_text_field( $_POST['cittaAziendaClienteLanding'] );
    $cittaAziendaClienteObblLanding_a = sanitize_text_field( $_POST['cittaAziendaClienteObblLanding'] );
    $provAziendaClienteLanding_a = sanitize_text_field( $_POST['provAziendaClienteLanding'] );
    $provAziendaClienteObblLanding_a = sanitize_text_field( $_POST['provAziendaClienteObblLanding'] );
    $capAziendaClienteLanding_a = sanitize_text_field( $_POST['capAziendaClienteLanding'] );
    $capAziendaClienteObblLanding_a = sanitize_text_field( $_POST['capAziendaClienteObblLanding'] );
    $noteLeadLanding_a = sanitize_text_field( $_POST['noteLeadLanding'] );
    $noteLeadObblLanding_a = sanitize_text_field( $_POST['noteLeadObblLanding'] );
    
    // Update the meta field in the database.
    update_post_meta( $post_id, 'tipoLeadLanding', $tipoLeadLanding_a );
    update_post_meta( $post_id, 'tipoLeadObblLanding', $tipoLeadObblLanding_a );
    update_post_meta( $post_id, 'campagnaLanding', $campagnaLanding_a );
    update_post_meta( $post_id, 'campagnaLandingID', $campagnaLandingID_a );
    update_post_meta( $post_id, 'resellerLanding', $resellerLanding_a );
    update_post_meta( $post_id, 'agenteLanding', $agenteLanding_a );
    update_post_meta( $post_id, 'emailCliCreazioneLeadLanding', $emailCliCreazioneLeadLanding_a );
    update_post_meta( $post_id, 'nomeClienteLanding', $nomeClienteLanding_a );
    update_post_meta( $post_id, 'nomeClienteObblLanding', $nomeClienteObblLanding_a );
    update_post_meta( $post_id, 'cognomeClienteLanding', $cognomeClienteLanding_a );
    update_post_meta( $post_id, 'cognomeClienteObblLanding', $cognomeClienteObblLanding_a );
    update_post_meta( $post_id, 'telClienteLanding', $telClienteLanding_a );
    update_post_meta( $post_id, 'telClienteObblLanding', $telClienteObblLanding_a );
    update_post_meta( $post_id, 'emailClienteLanding', $emailClienteLanding_a );
    update_post_meta( $post_id, 'emailClienteObblLanding', $emailClienteObblLanding_a );

    update_post_meta( $post_id, 'indirizzoClienteLanding', $indirizzoClienteLanding_a );
    update_post_meta( $post_id, 'cittaClienteLanding', $cittaClienteLanding_a );
    update_post_meta( $post_id, 'provClienteLanding', $provClienteLanding_a );
    update_post_meta( $post_id, 'capClienteLanding', $capClienteLanding_a );
    update_post_meta( $post_id, 'cfClienteLanding', $cfClienteLanding_a );
    update_post_meta( $post_id, 'ivaAziendaClienteLanding', $ivaAziendaClienteLanding_a );
    update_post_meta( $post_id, 'nomeAziendaClienteLanding', $nomeAziendaClienteLanding_a );
    update_post_meta( $post_id, 'settoreAziendaClienteLanding', $settoreAziendaClienteLanding_a );
    update_post_meta( $post_id, 'indirizzoAziendaClienteLanding', $indirizzoAziendaClienteLanding_a );
    update_post_meta( $post_id, 'cittaAziendaClienteLanding', $cittaAziendaClienteLanding_a );
    update_post_meta( $post_id, 'provAziendaClienteLanding', $provAziendaClienteLanding_a );
    update_post_meta( $post_id, 'capAziendaClienteLanding', $capAziendaClienteLanding_a );
    update_post_meta( $post_id, 'noteLeadLanding', $noteLeadLanding_a );
    update_post_meta( $post_id, 'indirizzoClienteObblLanding', $indirizzoClienteObblLanding_a );
    update_post_meta( $post_id, 'cittaClienteObblLanding', $cittaClienteObblLanding_a );
    update_post_meta( $post_id, 'provClienteObblLanding', $provClienteObblLanding_a );
    update_post_meta( $post_id, 'capClienteObblLanding', $capClienteObblLanding_a );
    update_post_meta( $post_id, 'cfClienteObblLanding', $cfClienteObblLanding_a );
    update_post_meta( $post_id, 'ivaAziendaClienteObblLanding', $ivaAziendaClienteObblLanding_a );
    update_post_meta( $post_id, 'nomeAziendaClienteObblLanding', $nomeAziendaClienteObblLanding_a );
    update_post_meta( $post_id, 'settoreAziendaClienteObblLanding', $settoreAziendaClienteObblLanding_a );
    update_post_meta( $post_id, 'indirizzoAziendaClienteObblLanding', $indirizzoAziendaClienteObblLanding_a );
    update_post_meta( $post_id, 'cittaAziendaClienteObblLanding', $cittaAziendaClienteObblLanding_a );
    update_post_meta( $post_id, 'provAziendaClienteObblLanding', $provAziendaClienteObblLanding_a );
    update_post_meta( $post_id, 'capAziendaClienteObblLanding', $capAziendaClienteObblLanding_a );
    update_post_meta( $post_id, 'noteLeadObblLanding', $noteLeadObblLanding_a );
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataLanding' );
  /*---FINE CAMPI PERSONALIZZATI PER LANDING ---*/


/*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: STATI ----------------*/
 
function campi_personalizzati_inner_custom_box_stati( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_stati', 'campi_personalizzati_inner_custom_box_stati_nonce' );
  
    $coloreBgStato = get_post_meta($post->ID, 'coloreBgStato', true);
    $coloreTextStato = get_post_meta($post->ID, 'coloreTextStato', true);
    $sospendiStato = get_post_meta($post->ID, 'sospendiStato', true);
    $ordineStato = get_post_meta($post->ID, 'ordineStato', true);
    $ruoloEsclusivoStato = get_post_meta($post->ID, 'ruoloEsclusivoStato', true);//diventa una lista di ruoli
    ?>

    <div style="padding:8px;background-color:#efefef">
        <p style="margin:0 0 4px 0"><strong>PARAMETRI PER QUESTO STATO</strong></p>
        <p style="margin:0 0 4px 8px"><strong>Colore sfondo</strong></p>
        <input style="width: 10%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 20px 8px" name="coloreBgStato" value="<?php echo $coloreBgStato; ?>" class="form-control d-inline" id="coloreBgStato" type="color" onchange="testStato()">
        <p style="margin:0 0 4px 8px"><strong>Colore testo</strong></p>
        <input style="width: 10%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 20px 8px" name="coloreTextStato" value="<?php echo $coloreTextStato; ?>" class="form-control" id="coloreTextStato" type="color" onchange="testStato()">
        <p style="margin:0 0 4px 8px"><strong>Ordine (inserisci un numero intero. Es: inserisci 1 per il primo stato)</strong></p>
        <input style="width: 10%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 20px 8px" name="ordineStato" value="<?php echo $ordineStato; ?>" class="form-control" id="ordineStato" type="number" onchange="testStato()">
        <p style="margin:0 0 4px 8px"><strong>Attiva/disattiva questo stato</strong></p>
        <select id="sospendiStato" name="sospendiStato" style="margin:0 0 20px 8px">
            <?php $sospendiStatoArray = array('attivo','non attivo');
            foreach($sospendiStatoArray as $key => $valueSospendi) {
                if($valueSospendi != $sospendiStato) { ?>
                    <option><?php echo $valueSospendi; ?></option>
                    <?php } else { ?>
                        <option selected><?php echo $valueSospendi; ?></option>
                        <?php }
            } ?>
        </select>
        <p style="margin:0 0 4px 8px"><strong>Abilita i ruoli che possono vedere questo stato:</strong><br>
        <span id="salvaAbilitazRuoli" style="display:none;color:#f00;">ATTENZIONE: premi il bottone AGGIORNA, ci sono modifiche non salvate</span></p>
        
            <?php
            // global $wp_roles;
            // $roles = $wp_roles->get_names();
            // echo '<ul>';
            // foreach($roles as $role) {
            //     echo '<li>'.$role.'</li>';
            // }
            // echo '</ul>';
            // echo $ruoloEsclusivoStato;
            $ruoloEsclusivoStatoArray = explode("|",$ruoloEsclusivoStato);
            $ruoloEsclusivoStatoArrayTot = count($ruoloEsclusivoStatoArray);
            $ruoliDisp = ["gestore","agente","storemanager","osservatore","reseller"];
            $ruoliDispTot = count ($ruoliDisp); ?>
            <?php for ($ruol = 0; $ruol < $ruoliDispTot; $ruol++) { ?>
                <div class="bloccoAbilitaRuolo" style='border-bottom:1px #ccc solid;margin:8px 0 8px 12px;padding-bottom:8px;display:flex'>
                    <div style='width:20%' class="nomeAbilitaRuolo"><?php echo $ruoliDisp[$ruol];?></div>
                    <div style='width:20%'>
                        <select class="selAbilitaRuolo">
                            <?php
                            $ruoloce = 0;
                            for ($ruolEscl = 0; $ruolEscl <= $ruoloEsclusivoStatoArrayTot; $ruolEscl++) {
                                if ($ruoliDisp[$ruol]==$ruoloEsclusivoStatoArray[$ruolEscl]) {
                                    $ruoloce = 1;
                                    echo $ruoloEsclusivoStatoArray[$ruolEscl];
                                }
                            } 
                            if ($ruoloce == 1) { ?>
                                <option slected value="1">Abilitato</option>
                                <option value="0">Disabilitato</option>
                            <?php } else { ?>
                                <option slected value="0">Disabilitato</option>
                                <option value="1">Abilitato</option>
                            <?php }
                            $ruoloce = 0; ?>
                        </select>
                    </div>
                </div>
            <?php } ?>
            <input id="ruoloEsclusivoStato" name="ruoloEsclusivoStato" type="text" value="<?php echo $ruoloEsclusivoStato;?>" style="width:100%">
            <?php 
            // foreach($ruoloEsclusivoStatoArray as $key => $valueRuoloEsclusivo) {
            //     if($valueRuoloEsclusivo != $ruoloEsclusivoStato) { 
            //         ?>
            <!-- //     <option><?php //echo $valueRuoloEsclusivo; ?></option> -->
                 <?php //} else { ?>
            <!-- //         <option selected><?php //echo $valueRuoloEsclusivo; ?></option> -->
                     <?php //}
            // } ?>
     
        <div style="margin:8px 0 8px 12px">
            <?php 
                        
                        
            ?>
        </div>
        <br><strong style="margin: 0 0 8px 8px">Esempio:</strong><div id="btnStatoEsempio" style="border-radius:8px 8px 0 0;width:fit-content;background-color:<?php echo $coloreBgStato; ?>;color:<?php echo $coloreTextStato; ?>;padding:5px 10px;margin:10px 30px">NOME STATO</div>
    </div>
      
    <?php
  
  }
  
  function campi_personalizzati_add_custom_boxSTATI() {
  
      $screens = array( 
                  'stati', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiL',
                  'Inserisci i dati del lead', //** B **
                  'campi_personalizzati_inner_custom_box_stati',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxSTATI' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdataSTATI( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_stati_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_stati_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_stati' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'stati' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
  
    
    $coloreBgStato_a = sanitize_text_field( $_POST['coloreBgStato'] );
    $coloreTextStato_a = sanitize_text_field( $_POST['coloreTextStato'] );
    $sospendiStato_a = sanitize_text_field( $_POST['sospendiStato'] );
    $ordineStato_a = sanitize_text_field( $_POST['ordineStato'] );
    $ruoloEsclusivoStato_a = sanitize_text_field( $_POST['ruoloEsclusivoStato'] );
    
    update_post_meta( $post_id, 'coloreBgStato', $coloreBgStato_a );
    update_post_meta( $post_id, 'coloreTextStato', $coloreTextStato_a );
    update_post_meta( $post_id, 'sospendiStato', $sospendiStato_a );
    update_post_meta( $post_id, 'ordineStato', $ordineStato_a );
    update_post_meta( $post_id, 'ruoloEsclusivoStato', $ruoloEsclusivoStato_a );
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataSTATI' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: STATI ---------------------------*/

  /*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: CAMPAGNE ----------------*/
 
function campi_personalizzati_inner_custom_box_campagne( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_campagne', 'campi_personalizzati_inner_custom_box_campagne_nonce' );
  
    $isPipeline = get_post_meta($post->ID, 'isPipeline', true);//unico
    $pipelineFunnel = get_post_meta($post->ID, 'pipelineFunnel', true);//unico
    $pipelineOrdine = get_post_meta($post->ID, 'pipelineOrdine', true);//unico
    $gestoreCampagna = get_post_meta($post->ID, 'gestoreCampagna', true);//unico
    $osservatoreCampagna = get_post_meta($post->ID, 'osservatoreCampagna', true);//unico
    $listaResellerCampagna = get_post_meta($post->ID, 'listaResellerCampagna', true);//multiplo
    $listaAgentiCampagna = get_post_meta($post->ID, 'listaAgentiCampagna', true);//multiplo
    $StConfTitolo_Completo = get_post_meta($post->ID, 'StConfTitolo_Completo', true);
    $StConfAttivo_Completo = get_post_meta($post->ID, 'StConfAttivo_Completo', true);
    $StConfEN_Completo = get_post_meta($post->ID, 'StConfEN_Completo', true);
    $StConfER_Completo = get_post_meta($post->ID, 'StConfER_Completo', true);
    $StConfAg_Completo = get_post_meta($post->ID, 'StConfAg_Completo', true);
    $StConfEC_Completo = get_post_meta($post->ID, 'StConfEC_Completo', true);
    $StConfEAlt_Completo = get_post_meta($post->ID, 'StConfEAlt_Completo', true);
    $StConfElenchiEAlt_Completo = get_post_meta($post->ID, 'StConfElenchiEAlt_Completo', true);

    // $listaResellerCampagnaArray = explode("|", $listaResellerCampagna);
    // $listaResellerCampagnaArrayTot = count($listaResellerCampagnaArray);
    
    // $listaAgentiCampagnaArray = explode("|", $listaAgentiCampagna);
    // $listaAgentiCampagnaArrayTot = count($listaAgentiCampagnaArray);

    if (!$pipelineFunnel) {
        $pipelineFunnel="";
    }
    ?>

    <div style="padding:8px;background-color:#efefef">
        <h3 style="margin:0;color:#ff7700"><strong>PIPELINE</strong></h3>
        <p style="margin:8px 0 4px 8px;color:#ff7700"><em>Usa solo se questa campagna è una pipeline</em></p>
        <div style="margin:8px 0 16px 8px">
            <p style="margin:0;flex:0 0 16%">Vuoi rendere questa campagna una <strong>pipeline</strong>?</p>
            <select id="isPipeline" name="isPipeline" style="margin: 0 2% 0 0;flex:0 0 12%;" class="scltCamp">
                <?php if ($isPipeline=="si") { ?>
                    <option value="si" selected>Sì</option>
                    <option value="no">No</option>
                    <?php } elseif ($isPipeline=="no") { ?>
                        <option value="no" selected>No</option>
                        <option value="si">Sì</option>
                    <?php } else { ?>
                        <option value="">Scegli...</option>
                        <option value="si">Sì</option>
                        <option value="no">No</option>
                <?php } ?>
            </select>
        </div>
        <div style="margin-bottom: 16px">
        <p style="margin:8px 0 4px 8px">Scegli un funnel per questa pipeline</p>
            <?php
            $the_queryFunnel = new WP_Query( array( 'post_type' => 'funnel' ) );
            if ( $the_queryFunnel->have_posts() ) {
                echo "<select name='pipelineFunnel' id='pipelineFunnel' style='margin: 0 0 16px 8px'>";
                echo "<option value='0'>Scegli funnel...</option>";
                while ( $the_queryFunnel->have_posts() ) {
                    $the_queryFunnel->the_post();
                    $funnelID = get_the_ID();
                    $funnelTit = get_the_title();
                    if ($funnelID == $pipelineFunnel) {
                        echo "<option value='$funnelID' selected>$funnelTit</option>";
                    } else {
                        echo "<option value='$funnelID'>$funnelTit</option>";
                    }
                }
                echo "</select>";
            } else {
                echo "<p style='margin:8px 0 4px 8px;color:#ff7700'><em>Nessun funnel disponibile</em></pstyle=>";
            }
            ?>
        </div>
        
        <h3 style="margin:0"><strong>UTENTI</strong></h3>
        <p style="margin:8px 0 4px 8px"><strong>Gestore</strong></p>
        <?php $listaGestori = get_users( array( 'role' => 'gestore' ) );?>
        <select id="gestoreCampagna" name="gestoreCampagna" style="margin: 0 0 20px 20px">
            <option value="0">Nessun gestore</option>
            <?php foreach($listaGestori as $gestore) {
                if($gestore->display_name != $gestoreCampagna) { ?>
                    <option value="<?php echo $gestore->display_name; ?>"><?php echo $gestore->display_name; ?></option>
                <?php } else { ?>
                    <option value="<?php echo $gestore->display_name; ?>" selected><?php echo $gestore->display_name; ?></option>
                <?php }
            } ?>
        </select>

        <p style="margin:8px 0 4px 8px"><strong>Partner</strong></p>
        <?php $listaOsservatori = get_users( array( 'role' => 'osservatore' ) );?>
        <select id="osservatoreCampagna" name="osservatoreCampagna" style="margin: 0 0 20px 20px">
            <option value="0">Nessun partner</option>
            <?php foreach($listaOsservatori as $osservatore) {
                if($osservatore->display_name != $osservatoreCampagna) { ?>
                    <option value="<?php echo $osservatore->display_name; ?>"><?php echo $osservatore->display_name; ?></option>
                <?php } else { ?>
                    <option value="<?php echo $osservatore->display_name; ?>" selected><?php echo $osservatore->display_name; ?></option>
                <?php }
            } ?>
        </select>
        <br>
        
        <p style="margin:8px 0 8px 8px"><strong>Reseller</strong> <span id="salvaResAge" style="color:#f00;font-weight:700;display:none;"><em>Modifiche non salvate: premi il bottone Aggiorna</em></span></p>
        <input type="text" name="listaResellerCampagna" id="listaResellerCampagna" value="<?php echo $listaResellerCampagna; ?>" style="width:100%"><br>
        <p style="margin:8px 0 8px 8px"><strong>Agenti</strong> <span id="salvaResAge" style="color:#f00;font-weight:700;display:none;"><em>Modifiche non salvate: premi il bottone Aggiorna</em></span></p>
        <input type="text" name="listaAgentiCampagna" id="listaAgentiCampagna" value="<?php echo $listaAgentiCampagna; ?>" style="width:100%">
        <?php //$listaReseller = get_users( array( 'role' => 'reseller' ) );?>
        <div style="margin: 0 0 20px 20px">
            <?php
            // $resN=0;
            // foreach($listaReseller as $reseller) {
            //     echo '<div style="display:flex;flex-direction:column;padding-bottom:8px;margin-bottom:8px" class="bloccoResellerAgenti">';
            //     echo '<div style="display:flex;border-bottom:1px solid #ccc;justify-content:start;align-items:center;padding-bottom:8px;margin: 0 0 0 0"><div style="width:20%;margin:0 20px 0 0">'.$reseller->display_name.'</div>';
            //     $resPresente = 0;
            //     for ($res = 0; $res <= $listaResellerCampagnaArrayTot; $res++) {
            //         if ($reseller->display_name == $listaResellerCampagnaArray[$res]) {
            //             $resPresente = 1;
            //         }
            //     }
            //     // echo '<select id="res_'.$resN.'" name="res_'.$resN.'" class="selRes" onchange="attivaAgenti(this,'.$listaResellerCampagnaArrayTot.')">';
            //     echo '<select id="res_'.$resN.'" name="res_'.$resN.'" class="selRes">';
            //     if($resPresente ==1) {
            //         echo '<option value="'.$reseller->display_name.'" selected>Abilitato</option>';
            //         echo '<option value="0">Disabilitato</option>';
            //     } else {
            //         echo '<option value="0" selected>Disabilitato</option>';
            //         echo '<option value="'.$reseller->display_name.'">Abilitato</option>';
            //     }
            //     echo '</select></div>';
            //     $resPresente = 0;
            //     $agente_query = new WP_User_Query( array( 'meta_key' => 'reseller', 'meta_value' => $reseller->display_name, 'meta_compare' => '=',  'role' => 'agente') );
            //     if ( ! empty( $agente_query->get_results() ) ) {
            //         $agN=0;
            //         foreach ( $agente_query->get_results() as $agenteQ ) {
            //             echo '<div style="display:flex;justify-content:start;align-items:center;border-bottom:1px solid #ccc;margin:0 12px;padding:4px 0 4px 0"><div style="width:20%;margin:4px 0 8px 8px">'.$agenteQ->display_name.'</div>';
            //             $agePresente = 0;
            //             for ($age = 0; $age <= $listaAgentiCampagnaArrayTot; $age++) {
            //                 if ($agenteQ->display_name == $listaAgentiCampagnaArray[$age]) {
            //                     $agePresente = 1;
            //                 }
            //             }
            //             // echo '<select id="age_'.$resN.'_'.$agN.'" name="age_'.$resN.'_'.$agN.'" style="margin:4px 12px 4px 20px;" class="selAge" onchange="attivaAgente('.$resN.','.$agN.')">';
            //             echo '<select id="age_'.$resN.'_'.$agN.'" name="age_'.$resN.'_'.$agN.'" style="margin:4px 12px 4px 20px;" class="selAge">';
            //             if($agePresente ==1) {
            //                 echo '<option value="'.$agenteQ->user_login.'" selected>Abilitato</option>';
            //                 echo '<option value="0">Disabilitato</option>';
            //             } else {
            //                 echo '<option value="0" selected>Disabilitato</option>';
            //                 echo '<option value="'.$agenteQ->user_login.'">Abilitato</option>';
            //             }
            //             echo '</select></div>';
            //             $agN++;
            //         }
            //     } else {
            //         echo 'Non ho trovato agenti collegati al reseller selezionato. Aggiungi utenti di tipo agente e collegali al reseller selezionato<br>';
            //     }
            //     $resN++;
            //     echo '</div>';
            // }
            ?>
        </div>

        <div style="border-radius:8px;border:1px solid #ddd;padding:16px;background-color:#fff">
            <h3 style="margin:0"><strong>CONFIGURAZIONE CAMPAGNA o PIPELINE</strong></h3>
            <p style="margin:0 0 20px 0"><em>1. Decidi quali stati dovranno essere visibili nella tua campagna o pipeline.<br>
                2. Ogni volta che uno dei lead di questa campagna o pipeline, cambierà stato, sarà possibile inviare notifiche via email a: gestore, reseller, agenti, cliente o verso indirizzi personalizzati</em></p>
            <!-- INIZIO CREO LISTA STATI -->
            <!-- <div style="display:flex;justify-content:end;padding:8px;margin-bottom:16px;border-top:1px solid #ddd;background-color:#fafafa;border-bottom:1px solid #dddddd;">
                <button type="button" onclick="configuraCampagna(<?php //echo $numStatiConfig;?>)" style="margin-right:16px;">SALVA</button> poi premi Aggiorna
            </div> -->
            <div style="display:flex;flex-direction:column">
                <div style="display:flex;justify-content:space-between;padding-bottom:16px;margin-bottom:0;border-bottom:1px solid #dddddd;color:#b0b0b0">
                    <p style="margin:0;flex:0 0 16%">NOME STATO</p>
                    <p style="margin: 0 2% 0 0;flex:0 0 12%;">Stato Attivo</p>
                    <p style="margin: 0 2% 0 0;flex:0 0 12%;">Email Gestore</p>
                    <p style="margin: 0 2% 0 0;flex:0 0 12%;">Email Reseller</p>
                    <p style="margin: 0 2% 0 0;flex:0 0 12%;">Email Agenti</p>
                    <p style="margin: 0 2% 0 0;flex:0 0 12%;">Email Cliente</p>
                    <p style="margin: 0 0 0 0;flex:0 0 12%;">Email Personaliz.</p>
                </div>
                <?php $statoLeadArray = array('');
                $the_queryListaStati = new WP_Query( array( 'post_type' => 'stati','orderby' => 'meta_value_num', 'meta_key' => 'ordineStato','order' => 'ASC' ) );
                if ( $the_queryListaStati->have_posts() ) {
                    $numStatiConfig = 0;
                    $StConfElenchiEAlt_CompletoArray = explode("|", $StConfElenchiEAlt_Completo);
                    $StConfAttivo_CompletoArray = explode("|", $StConfAttivo_Completo);
                    $StConfEN_CompletoArray = explode("|", $StConfEN_Completo);
                    $StConfER_CompletoArray = explode("|", $StConfER_Completo);
                    $StConfAg_CompletoArray = explode("|", $StConfAg_Completo);
                    $StConfEC_CompletoArray = explode("|", $StConfEC_Completo);
                    $StConfEAlt_CompletoArray = explode("|", $StConfEAlt_Completo);
                    while ( $the_queryListaStati->have_posts() ) {
                        $the_queryListaStati->the_post();
                        $titoloStato = get_the_title();?>
                        <div id="StConf_<?php echo $numStatiConfig;?>" style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;">
                            <p id="StConfTitolo_<?php echo $numStatiConfig;?>" style="margin:0;flex:0 0 16%"><?php echo $titoloStato;?></p>
                            <select id="StConfAttivo_<?php echo $numStatiConfig;?>" name="StConfAttivo_<?php echo $numStatiConfig;?>" style="margin: 0 2% 0 0;flex:0 0 12%;" class="scltCamp">
                                <?php if ($StConfAttivo_CompletoArray[$numStatiConfig]=="s") { ?>
                                    <option value="s" selected>Sì</option>
                                    <option value="n">No</option>
                                <?php } else { ?>
                                    <option value="n" selected>No</option>
                                    <option value="s">Sì</option>
                                <?php } ?>
                            </select>
                            <select id="StConfEN_<?php echo $numStatiConfig;?>" name="StConfEN_<?php echo $numStatiConfig;?>" style="margin: 0 2% 0 0;flex:0 0 12%;" class="scltCamp">
                                <?php if ($StConfEN_CompletoArray[$numStatiConfig]=="s") { ?>
                                    <option value="s" selected>Sì</option>
                                    <option value="n">No</option>
                                <?php } else { ?>
                                    <option value="n" selected>No</option>
                                    <option value="s">Sì</option>
                                <?php } ?>
                            </select>
                            <select id="StConfER_<?php echo $numStatiConfig;?>" name="StConfER_<?php echo $numStatiConfig;?>" style="margin: 0 2% 0 0;flex:0 0 12%;" class="scltCamp">
                                <?php if ($StConfER_CompletoArray[$numStatiConfig]=="s") { ?>
                                    <option value="s" selected>Sì</option>
                                    <option value="n">No</option>
                                <?php } else { ?>
                                    <option value="n" selected>No</option>
                                    <option value="s">Sì</option>
                                <?php } ?>
                            </select>
                            <select id="StConfAg_<?php echo $numStatiConfig;?>" name="StConfAg_<?php echo $numStatiConfig;?>" style="margin: 0 2% 0 0;flex:0 0 12%;" class="scltCamp">
                                <?php if ($StConfAg_CompletoArray[$numStatiConfig]=="s") { ?>
                                    <option value="s" selected>Sì</option>
                                    <option value="n">No</option>
                                <?php } else { ?>
                                    <option value="n" selected>No</option>
                                    <option value="s">Sì</option>
                                <?php } ?>
                            </select>
                            <select id="StConfEC_<?php echo $numStatiConfig;?>" name="StConfEC_<?php echo $numStatiConfig;?>" style="margin: 0 2% 0 0;flex:0 0 12%;" class="scltCamp">
                                <?php if ($StConfEC_CompletoArray[$numStatiConfig]=="s") { ?>
                                    <option value="s" selected>Sì</option>
                                    <option value="n">No</option>
                                <?php } else { ?>
                                    <option value="n" selected>No</option>
                                    <option value="s">Sì</option>
                                <?php } ?>
                            </select>
                            <select id="StConfEAlt_<?php echo $numStatiConfig;?>" name="StConfEAlt_<?php echo $numStatiConfig;?>" style="margin: 0 0 0 0;flex:0 0 12%;" class="scltCamp">
                                <?php if ($StConfEAlt_CompletoArray[$numStatiConfig]=="s") { ?>
                                    <option value="s" selected>Sì</option>
                                    <option value="n">No</option>
                                <?php } else { ?>
                                    <option value="n" selected>No</option>
                                    <option value="s">Sì</option>
                                <?php } ?>
                            </select>
                        </div>
                        <div style="display:flex;padding:8px 0;border-bottom:1px solid #dddddd;justify-content:start;align-items:center">
                            <p style="width:25%;margin:0 8px 0 0;text-align:right">Elenco email personalizzate:</p>
                            <input id="StConfElencoEmailAlt_<?php echo $numStatiConfig;?>" name="StConfElencoEmailAlt_<?php echo $numStatiConfig;?>" type="text" value="<?php echo $StConfElenchiEAlt_CompletoArray[$numStatiConfig];?>" style="width:70%" class="scltCampTxt">
                        </div>
                    <?php 
                    $numStatiConfig++;
                    }
                    // echo $numStatiConfig;
                }
                ?>
                <div style="display:flex;justify-content:end;align-items:center;padding:8px;margin-top:0;border-bottom:1px solid #ddd;border-top:1px solid #ddd;background-color:#fafafa;margin-bottom:24px;order:-1">
                    <button id="btnSalva1" type="button" onclick="configuraCampagna(<?php echo $numStatiConfig;?>)" style="margin-right:16px;margin-right: 16px;padding: 10px 20px;border-radius: 50px;background-color: #cecece;color: #fff;font-weight: 900;cursor: pointer;border: none;">SALVA</button> <span id="aggiorna1" style="display:none;font-weight:900">ora premi Aggiorna</span>
                </div>
                <div style="display:flex;justify-content:end;align-items:center;padding:8px;margin-top:0;border-bottom:1px solid #ddd;background-color:#fafafa;margin-bottom:24px;">
                    <button id="btnSalva2" type="button" onclick="configuraCampagna(<?php echo $numStatiConfig;?>)" style="margin-right:16px;padding: 10px 20px;border-radius: 50px;background-color: #cecece;color: #fff;font-weight: 900;cursor: pointer;border: none;">SALVA</button> <span id="aggiorna2" style="display:none;font-weight:900">ora premi Aggiorna</span>
                </div>
            </div>
            <div style="display:none">
                <div style="display:flex;margin-bottom:16px"><p style="width:20%;margin-right:5%;">Ttitoli: </p><input id="StConfTitolo_Completo" name="StConfTitolo_Completo" type="text" value="<?php echo $StConfTitolo_Completo;?>" style="width:75%"></div>
                <div style="display:flex;margin-bottom:16px"><p style="width:20%;margin-right:5%;">Attivi: </p><input id="StConfAttivo_Completo" name="StConfAttivo_Completo" type="text" value="<?php echo $StConfAttivo_Completo;?>" style="width:75%"></div>
                <div style="display:flex;margin-bottom:16px"><p style="width:20%;margin-right:5%;">Email Gestore: </p><input id="StConfEN_Completo" name="StConfEN_Completo" type="text" value="<?php echo $StConfEN_Completo;?>" style="width:75%"></div>
                <div style="display:flex;margin-bottom:16px"><p style="width:20%;margin-right:5%;">Email Reseller: </p><input id="StConfER_Completo" name="StConfER_Completo" type="text" value="<?php echo $StConfER_Completo;?>" style="width:75%"></div>
                <div style="display:flex;margin-bottom:16px"><p style="width:20%;margin-right:5%;">Email Agenti: </p><input id="StConfAg_Completo" name="StConfAg_Completo" type="text" value="<?php echo $StConfAg_Completo;?>" style="width:75%"></div>
                <div style="display:flex;margin-bottom:16px"><p style="width:20%;margin-right:5%;">Email Cliente: </p><input id="StConfEC_Completo" name="StConfEC_Completo" type="text" value="<?php echo $StConfEC_Completo;?>" style="width:75%"></div>
                <div style="display:flex;margin-bottom:16px"><p style="width:20%;margin-right:5%;">Email personaliz.: </p><input id="StConfEAlt_Completo" name="StConfEAlt_Completo" type="text" value="<?php echo $StConfEAlt_Completo;?>" style="width:75%"></div>
                <div style="display:flex;margin-bottom:16px"><p style="width:20%;margin-right:5%;">Elenchi Email personaliz.: </p><input id="StConfElenchiEAlt_Completo" name="StConfElenchiEAlt_Completo" type="text" value="<?php echo $StConfElenchiEAlt_Completo;?>" style="width:75%"></div>
            </div>
            <!-- FINE CREO LISTA STATI -->
            
        </div>
    </div>
      
    <?php
  
  }
  
  function campi_personalizzati_add_custom_boxcampagne() {
  
      $screens = array( 
                  'campagne', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiL',
                  'Inserisci i riferimenti per questa Campagna', //** B **
                  'campi_personalizzati_inner_custom_box_campagne',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxcampagne' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdatacampagne( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_campagne_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_campagne_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_campagne' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'campagne' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
  
    
    $isPipeline_a = sanitize_text_field( $_POST['isPipeline'] );
    $pipelineFunnel_a = sanitize_text_field( $_POST['pipelineFunnel'] );
    $pipelineOrdine_a = sanitize_text_field( $_POST['pipelineOrdine'] );
    $gestoreCampagna_a = sanitize_text_field( $_POST['gestoreCampagna'] );
    $osservatoreCampagna_a = sanitize_text_field( $_POST['osservatoreCampagna'] );
    $listaAgentiCampagna_a = sanitize_text_field( $_POST['listaAgentiCampagna'] );
    $listaResellerCampagna_a = $_POST['listaResellerCampagna'];
    $StConfTitolo_Completo_a = sanitize_text_field( $_POST['StConfTitolo_Completo'] );
    $StConfAttivo_Completo_a = sanitize_text_field( $_POST['StConfAttivo_Completo'] );
    $StConfER_Completo_a = sanitize_text_field( $_POST['StConfER_Completo'] );
    $StConfEN_Completo_a = sanitize_text_field( $_POST['StConfEN_Completo'] );
    $StConfAg_Completo_a = sanitize_text_field( $_POST['StConfAg_Completo'] );
    $StConfEC_Completo_a = sanitize_text_field( $_POST['StConfEC_Completo'] );
    $StConfEAlt_Completo_a = sanitize_text_field( $_POST['StConfEAlt_Completo'] );
    $StConfElenchiEAlt_Completo_a = sanitize_text_field( $_POST['StConfElenchiEAlt_Completo'] );
    
    update_post_meta( $post_id, 'isPipeline', $isPipeline_a );
    update_post_meta( $post_id, 'pipelineFunnel', $pipelineFunnel_a );
    update_post_meta( $post_id, 'pipelineOrdine', $pipelineOrdine_a );
    update_post_meta( $post_id, 'gestoreCampagna', $gestoreCampagna_a );
    update_post_meta( $post_id, 'osservatoreCampagna', $osservatoreCampagna_a );
    update_post_meta( $post_id, 'listaAgentiCampagna', $listaAgentiCampagna_a );
    update_post_meta( $post_id, 'listaResellerCampagna', $listaResellerCampagna_a );
    update_post_meta( $post_id, 'StConfEAlt_Completo', $StConfEAlt_Completo_a );
    update_post_meta( $post_id, 'StConfEC_Completo', $StConfEC_Completo_a );
    update_post_meta( $post_id, 'StConfER_Completo', $StConfER_Completo_a );
    update_post_meta( $post_id, 'StConfAg_Completo', $StConfAg_Completo_a );
    update_post_meta( $post_id, 'StConfEN_Completo', $StConfEN_Completo_a );
    update_post_meta( $post_id, 'StConfAttivo_Completo', $StConfAttivo_Completo_a );
    update_post_meta( $post_id, 'StConfTitolo_Completo', $StConfTitolo_Completo_a );
    update_post_meta( $post_id, 'StConfElenchiEAlt_Completo', $StConfElenchiEAlt_Completo_a );
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdatacampagne' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: CAMPAGNE ---------------------------*/


  /*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: KLIENTI ----------------*/
 
function campi_personalizzati_inner_custom_box_klienti( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_klienti', 'campi_personalizzati_inner_custom_box_klienti_nonce' );
  
    $idComm = get_post_meta($post->ID, 'idComm', true);
    $kliTipo = get_post_meta($post->ID, 'kliTipo', true);
    $kliCodiceDestinatario = get_post_meta($post->ID, 'kliCodiceDestinatario', true);
    $kliPEC = get_post_meta($post->ID, 'kliPEC', true);
    //cliente privato o referente
    $kliNome = get_post_meta($post->ID, 'kliNome', true);
    $kliCognome = get_post_meta($post->ID, 'kliCognome', true);
    $kliEmail = get_post_meta($post->ID, 'kliEmail', true);
    $kliTelefono = get_post_meta($post->ID, 'kliTelefono', true);
    $kliCf = get_post_meta($post->ID, 'kliCf', true);
    //dati privato
    $kliPrivIndirizzo = get_post_meta($post->ID, 'kliPrivIndirizzo', true);
    $kliPrivCitta = get_post_meta($post->ID, 'kliPrivCitta', true);
    $kliPrivProv = get_post_meta($post->ID, 'kliPrivProv', true);
    $kliPrivCap = get_post_meta($post->ID, 'kliPrivCap', true);
    //dati azienda
    $kliAziendaNome = get_post_meta($post->ID, 'kliAziendaNome', true);
    $kliAziendaPiva = get_post_meta($post->ID, 'kliAziendaPiva', true);
    $kliAziendaCF = get_post_meta($post->ID, 'kliAziendaCF', true);
    $kliAziendaPEC = get_post_meta($post->ID, 'kliAziendaPEC', true);
    $kliAziendaREA = get_post_meta($post->ID, 'kliAziendaREA', true);
    $kliAziendaSettore = get_post_meta($post->ID, 'kliAziendaSettore', true);
    $kliAziendaIndirizzo = get_post_meta($post->ID, 'kliAziendaIndirizzo', true);
    $kliAziendaCitta = get_post_meta($post->ID, 'kliAziendaCitta', true);
    $kliAziendaProv = get_post_meta($post->ID, 'kliAziendaProv', true);
    $kliAziendaCap = get_post_meta($post->ID, 'kliAziendaCap', true);
    $kliAziendaSito = get_post_meta($post->ID, 'kliAziendaSito', true);
    $kliAziendaEmail = get_post_meta($post->ID, 'kliAziendaEmail', true);
    $kliAziendaTelefono = get_post_meta($post->ID, 'kliAziendaTelefono', true);
    $kliElencoContratti = get_post_meta($post->ID, 'kliElencoContratti', true);
    ?>

    <div style="padding:8px;background-color:#efefef">
        <p style="margin:0 0 4px 0"><strong>RIFERIMENTI DI SISTEMA</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 8px 8px;width:25%"><strong>ID del commerciale di riferimento</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="idComm" value="<?php echo $idComm; ?>" class="form-control d-inline" id="idComm" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 8px 8px;width:25%"><strong>Elenco ID dei contratti di riferimento</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliElencoContratti" value="<?php echo $kliElencoContratti; ?>" class="form-control d-inline" id="kliElencoContratti" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 8px 8px;width:25%"><strong>Codice destinatario per ricezione fatture elettroniche</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliCodiceDestinatario" value="<?php echo $kliCodiceDestinatario; ?>" class="form-control d-inline" id="kliCodiceDestinatario" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 8px 8px;width:25%"><strong>PEC per ricezione fatture elettroniche (alternativa al cod. dest.)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliPEC" value="<?php echo $kliPEC; ?>" class="form-control d-inline" id="kliPEC" type="text">
        </div>
        <p style="margin:0 0 4px 0"><strong>DATI CLIENTE</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 8px 8px;width:25%"><strong>Tipologia di cliente</strong></p>
            <select id="kliTipo" name="kliTipo" style="width:50%">
                <?php $kliTipoArray = array('azienda','privato');
                if (!$kliTipo || $kliTipo=="") {
                    echo "<option value=''>Scegli...</option>";
                }
                foreach($kliTipoArray as $key => $valuekliTipo) {
                    if($valuekliTipo == $kliTipo) { ?>
                        <option value="<?php echo $valuekliTipo; ?>" selected><?php echo $valuekliTipo; ?></option>
                        <?php } else { ?>
                            <option value="<?php echo $valuekliTipo; ?>"><?php echo $valuekliTipo; ?></option>
                            <?php }
                } ?>
            </select>
        </div>
        <p style="margin:0 0 4px 0"><strong>Dati personali</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Nome</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliNome" value="<?php echo $kliNome; ?>" id="kliNome" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Cognome</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliCognome" value="<?php echo $kliCognome; ?>" id="kliCognome" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Email</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliEmail" value="<?php echo $kliEmail; ?>" id="kliEmail" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Telefono</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliTelefono" value="<?php echo $kliTelefono; ?>" id="kliTelefono" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Codice Fiscale</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliCf" value="<?php echo $kliCf; ?>" id="kliCf" type="text">
        </div>
        <p style="margin:0 0 4px 0"><strong>Dati per cliente privato</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Indirizzo</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliPrivIndirizzo" value="<?php echo $kliPrivIndirizzo; ?>" id="kliPrivIndirizzo" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Città</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliPrivCitta" value="<?php echo $kliPrivCitta; ?>" id="kliPrivCitta" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Provincia</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliPrivProv" value="<?php echo $kliPrivProv; ?>" id="kliPrivProv" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>CAP</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliPrivCap" value="<?php echo $kliPrivCap; ?>" id="kliPrivCap" type="text">
        </div>
        <p style="margin:0 0 4px 0"><strong>Dati aziendali</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Ragione sociale (nome azienda)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliAziendaNome" value="<?php echo $kliAziendaNome; ?>" id="kliAziendaNome" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Partita IVA</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliAziendaPiva" value="<?php echo $kliAziendaPiva; ?>" id="kliAziendaPiva" type="number" size="11">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>CF azienda</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliAziendaCF" value="<?php echo $kliAziendaCF; ?>" id="kliAziendaCF" type="number" size="11">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>PEC</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliAziendaPEC" value="<?php echo $kliAziendaPEC; ?>" id="kliAziendaPEC" type="number" size="11">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>REA</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliAziendaREA" value="<?php echo $kliAziendaREA; ?>" id="kliAziendaREA" type="number" size="11">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Settore</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliAziendaSettore" value="<?php echo $kliAziendaSettore; ?>" id="kliAziendaSettore" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Indirizzo</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliAziendaIndirizzo" value="<?php echo $kliAziendaIndirizzo; ?>" id="kliAziendaIndirizzo" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Città</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliAziendaCitta" value="<?php echo $kliAziendaCitta; ?>" id="kliAziendaCitta" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Provincia</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliAziendaProv" value="<?php echo $kliAziendaProv; ?>" id="kliAziendaProv" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>CAP</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliAziendaCap" value="<?php echo $kliAziendaCap; ?>" id="kliAziendaCap" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Sito</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliAziendaSito" value="<?php echo $kliAziendaSito; ?>" id="kliAziendaSito" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Email</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliAziendaEmail" value="<?php echo $kliAziendaEmail; ?>" id="kliAziendaEmail" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Telefono</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="kliAziendaTelefono" value="<?php echo $kliAziendaTelefono; ?>" id="kliAziendaTelefono" type="text">
        </div>
        <?php
  
}
  
  function campi_personalizzati_add_custom_boxKLIENTI() {
  
      $screens = array( 
                  'klienti', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiK',
                  'Inserisci i dati del cliente', //** B **
                  'campi_personalizzati_inner_custom_box_klienti',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxKLIENTI' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdataKLIENTI( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_klienti_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_klienti_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_klienti' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'klienti' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
    
    $idComm_a = sanitize_text_field( $_POST['idComm'] );
    $kliTipo_a = sanitize_text_field( $_POST['kliTipo'] );
    $kliNome_a = sanitize_text_field( $_POST['kliNome'] );
    $kliCognome_a = sanitize_text_field( $_POST['kliCognome'] );
    $kliEmail_a = sanitize_text_field( $_POST['kliEmail'] );
    $kliTelefono_a = sanitize_text_field( $_POST['kliTelefono'] );
    $kliCf_a = sanitize_text_field( $_POST['kliCf'] );
    $kliPrivIndirizzo_a = sanitize_text_field( $_POST['kliPrivIndirizzo'] );
    $kliPrivCitta_a = sanitize_text_field( $_POST['kliPrivCitta'] );
    $kliPrivProv_a = sanitize_text_field( $_POST['kliPrivProv'] );
    $kliPrivCap_a = sanitize_text_field( $_POST['kliPrivCap'] );
    $kliAziendaNome_a = sanitize_text_field( $_POST['kliAziendaNome'] );
    $kliAziendaPiva_a = sanitize_text_field( $_POST['kliAziendaPiva'] );
    $kliAziendaCF_a = sanitize_text_field( $_POST['kliAziendaCF'] );
    $kliAziendaPEC_a = sanitize_text_field( $_POST['kliAziendaPEC'] );
    $kliAziendaREA_a = sanitize_text_field( $_POST['kliAziendaREA'] );
    $kliAziendaSettore_a = sanitize_text_field( $_POST['kliAziendaSettore'] );
    $kliAziendaIndirizzo_a = sanitize_text_field( $_POST['kliAziendaIndirizzo'] );
    $kliAziendaCitta_a = sanitize_text_field( $_POST['kliAziendaCitta'] );
    $kliAziendaProv_a = sanitize_text_field( $_POST['kliAziendaProv'] );
    $kliAziendaCap_a = sanitize_text_field( $_POST['kliAziendaCap'] );
    $kliAziendaSito_a = sanitize_text_field( $_POST['kliAziendaSito'] );
    $kliAziendaEmail_a = sanitize_text_field( $_POST['kliAziendaEmail'] );
    $kliAziendaTelefono_a = sanitize_text_field( $_POST['kliAziendaTelefono'] );
    $kliElencoContratti_a = sanitize_text_field( $_POST['kliElencoContratti'] );
    $kliCodiceDestinatario_a = sanitize_text_field( $_POST['kliCodiceDestinatario'] );
    $kliPEC_a = sanitize_text_field( $_POST['kliPEC'] );
    
    
    update_post_meta( $post_id, 'idComm', $idComm_a );
    update_post_meta( $post_id, 'kliTipo', $kliTipo_a );
    update_post_meta( $post_id, 'kliNome', $kliNome_a );
    update_post_meta( $post_id, 'kliCognome', $kliCognome_a );
    update_post_meta( $post_id, 'kliEmail', $kliEmail_a );
    update_post_meta( $post_id, 'kliTelefono', $kliTelefono_a );
    update_post_meta( $post_id, 'kliCf', $kliCf_a );
    update_post_meta( $post_id, 'kliPrivIndirizzo', $kliPrivIndirizzo_a );
    update_post_meta( $post_id, 'kliPrivCitta', $kliPrivCitta_a );
    update_post_meta( $post_id, 'kliPrivProv', $kliPrivProv_a );
    update_post_meta( $post_id, 'kliPrivCap', $kliPrivCap_a );
    update_post_meta( $post_id, 'kliAziendaNome', $kliAziendaNome_a );
    update_post_meta( $post_id, 'kliAziendaPiva', $kliAziendaPiva_a );
    update_post_meta( $post_id, 'kliAziendaCF', $kliAziendaCF_a );
    update_post_meta( $post_id, 'kliAziendaPEC', $kliAziendaPEC_a );
    update_post_meta( $post_id, 'kliAziendaREA', $kliAziendaREA_a );
    update_post_meta( $post_id, 'kliAziendaSettore', $kliAziendaSettore_a );
    update_post_meta( $post_id, 'kliAziendaIndirizzo', $kliAziendaIndirizzo_a );
    update_post_meta( $post_id, 'kliAziendaCitta', $kliAziendaCitta_a );
    update_post_meta( $post_id, 'kliAziendaProv', $kliAziendaProv_a );
    update_post_meta( $post_id, 'kliAziendaCap', $kliAziendaCap_a );
    update_post_meta( $post_id, 'kliAziendaSito', $kliAziendaSito_a );
    update_post_meta( $post_id, 'kliAziendaEmail', $kliAziendaEmail_a );
    update_post_meta( $post_id, 'kliAziendaTelefono', $kliAziendaTelefono_a );
    update_post_meta( $post_id, 'kliElencoContratti', $kliElencoContratti_a );
    update_post_meta( $post_id, 'kliCodiceDestinatario', $kliCodiceDestinatario_a );
    update_post_meta( $post_id, 'kliPEC', $kliPEC_a );
    
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataKLIENTI' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: KLIENTI ---------------------------*/


/*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: PREVENTIVI ----------------*/
 
function campi_personalizzati_inner_custom_box_preventivi( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_preventivi', 'campi_personalizzati_inner_custom_box_preventivi_nonce' );
  
    $prevTitolo = get_post_meta($post->ID, 'prevTitolo', true);
    $prevAutore = get_post_meta($post->ID, 'prevAutore', true);
    $prevNota = get_post_meta($post->ID, 'prevNota', true);
    $prevEmitt = get_post_meta($post->ID, 'prevEmitt', true);
    $prevModPag = get_post_meta($post->ID, 'prevModPag', true);
    $prevUnaTantum = get_post_meta($post->ID, 'prevUnaTantum', true);
    $prevImportoRateo = get_post_meta($post->ID, 'prevImportoRateo', true);
    $prevImportoNumRate = get_post_meta($post->ID, 'prevImportoNumRate', true);
    $prevMostraTot = get_post_meta($post->ID, 'prevMostraTot', true);
    $prevKli = get_post_meta($post->ID, 'prevKli', true);
    $prevNumero = get_post_meta($post->ID, 'prevNumero', true);
    $prevAnno = get_post_meta($post->ID, 'prevAnno', true);
    $prevData = get_post_meta($post->ID, 'prevData', true);
    $prevStato = get_post_meta($post->ID, 'prevStato', true);
    $prevLeadRif = get_post_meta($post->ID, 'prevLeadRif', true);
    $prevContrRif = get_post_meta($post->ID, 'prevContrRif', true);
    $prevElencoProd = get_post_meta($post->ID, 'prevElencoProd', true);
    $prevListRifProd = get_post_meta($post->ID, 'prevListRifProd', true);
    $prevElencoQtaProd = get_post_meta($post->ID, 'prevElencoQtaProd', true);
    $prevElencoIvaProd = get_post_meta($post->ID, 'prevElencoIvaProd', true);
    $prevElencoScontoProd = get_post_meta($post->ID, 'prevElencoScontoProd', true);
    $prevElencoTipoScontoProd = get_post_meta($post->ID, 'prevElencoTipoScontoProd', true);
    $prevTotImponibile = get_post_meta($post->ID, 'prevTotImponibile', true);// DATO X CONTRATTO
    $prevIva = get_post_meta($post->ID, 'prevIva', true);// DATO X CONTRATTO
    $prevSconto = get_post_meta($post->ID, 'prevSconto', true);// DATO X CONTRATTO
    $prevTipoSconto = get_post_meta($post->ID, 'prevTipoSconto', true);// DATO X CONTRATTO
    if (!$prevTipoSconto || $prevTipoSconto=="") {
        $prevTipoSconto = "perc";
    }
    if (!$prevSconto || $prevSconto=="") {
        $prevSconto = "0";
    }
    ?>

    <div style="padding:8px;background-color:#efefef">
        <p style="margin:0 0 4px 0"><strong>DATI</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Titolo</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prevTitolo" value="<?php echo $prevTitolo; ?>" id="prevTitolo" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Nota</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prevNota" value="<?php echo $prevNota; ?>" id="prevNota" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Autore</strong></p>
            <?php $listaAutori = get_users( );?><!-- array( 'role' => array('gestore','admin','agente','amministrazione','reseller') ) -->
            <select id="prevAutore" name="prevAutore" style="margin: 0 0 0 8px">
                <option value="0">Nessun autore</option>
                <?php foreach($listaAutori as $autore) {
                    if($autore->ID != $prevAutore) { ?>
                        <option value="<?php echo $autore->ID; ?>"><?php echo $autore->display_name; ?></option>
                    <?php } else { ?>
                        <option value="<?php echo $autore->ID; ?>" selected><?php echo $autore->display_name; ?></option>
                    <?php }
                } ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Emittente</strong></p>
        <?php $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish'));//,'orderby' => 'meta_value_num', 'meta_key' => 'kliNome','order' => 'ASC' ) );
        // echo $prevEmitt;
        if ( $the_queryEmitt->have_posts() ) {
            echo "<select id='prevEmitt' name='prevEmitt' style='margin:0 0 0 8px;'>";
            echo "<option value=''>Scegli...</option>";
            while ( $the_queryEmitt->have_posts() ) {
                $the_queryEmitt->the_post();
                //cliente privato o referente
                $emittId = get_the_ID();
                $emittNome = get_post_meta($emittId, 'emittNome', true);
                if ($emittId == $prevEmitt) {
                    echo "<option value='$emittId' selected>$emittNome ($emittId)</option>";
                } else {
                    echo "<option value='$emittId'>$emittNome ($emittId)</option>";
                }
            }
            echo "</select>";
        } else {
            echo "Non ci sono società emittenti";
        }
        wp_reset_postdata();
        ?>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Modalità di pagamento</strong></p>
            <select id="prevModPag" name="prevModPag" style="margin: 0 0 0 8px">
                <option>Scegli...</option>
                <?php 
                $elencoModPag = ["Bonifico Bancario","Pagamento SEPA"];
                foreach ($elencoModPag as $mod) {
                    if ($mod == $prevModPag) {
                        echo "<option value='$mod' selected>$mod</option>";
                    } else {
                        echo "<option value='$mod'>$mod</option>";
                    }
                }
                ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Eventuale importo una tantum €</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prevUnaTantum" value="<?php echo $prevUnaTantum; ?>" id="prevUnaTantum" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Importo rateo €</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prevImportoRateo" value="<?php echo $prevImportoRateo; ?>" id="prevImportoRateo" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Numero di rateo</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prevImportoNumRate" value="<?php echo $prevImportoNumRate; ?>" id="prevImportoNumRate" type="number">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Mostra il totale in stampa</strong></p>
            <select id="prevMostraTot" name="prevMostraTot" style="margin: 0 0 0 8px">
                <option>Scegli...</option>
                <?php 
                $elencoOpzMostraTot = ["No","Sì"];
                foreach ($elencoOpzMostraTot as $opz) {
                    if ($opz == $prevMoprevMostraTotdPag) {
                        echo "<option value='$opz' selected>$opz</option>";
                    } else {
                        echo "<option value='$opz'>$opz</option>";
                    }
                }
                ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Cliente</strong></p>
        <?php $the_queryKli = new WP_Query( array( 'post_type' => 'klienti', 'post_status' => 'publish'));//,'orderby' => 'meta_value_num', 'meta_key' => 'kliNome','order' => 'ASC' ) );
        // echo $prevKli;
        if ( $the_queryKli->have_posts() ) {
            echo "<select id='prevKli' name='prevKli' style='margin:0 0 0 8px;'>";
            echo "<option value=''>Scegli...</option>";
            while ( $the_queryKli->have_posts() ) {
                $the_queryKli->the_post();
                //cliente privato o referente
                $kliId = get_the_ID();
                $klienteNome = get_post_meta($kliId, 'kliNome', true);
                $klienteCognome = get_post_meta($kliId, 'kliCognome', true);
                if ($kliId == $prevKli) {
                    echo "<option value='$kliId' selected>$klienteNome $klienteCognome ($kliId)</option>";
                } else {
                    echo "<option value='$kliId'>$klienteNome $klienteCognome ($kliId)</option>";
                }
            }
            echo "</select>";
        } else {
            echo "Non ci sono clienti";
        }
        wp_reset_postdata();
        ?>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Numero / Anno</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 8px 0 8px;width:120px" name="prevNumero" value="<?php echo $prevNumero; ?>" id="prevNumero" type="number" placeholder="NN">
            /
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px;width:120px" name="prevAnno" value="<?php echo $prevAnno; ?>" id="prevAnno" type="number" placeholder="AAAA">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prevData" value="<?php echo $prevData; ?>" id="prevData" type="date">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco prodotti (idProd,idProd,...)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prevElencoProd" value="<?php echo $prevElencoProd; ?>" id="prevElencoProd" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Listini riferimento prodotti per prezzo</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prevListRifProd" value="<?php echo $prevListRifProd; ?>" id="prevListRifProd" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco quantità prodotti (1,2,...)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prevElencoQtaProd" value="<?php echo $prevElencoQtaProd; ?>" id="prevElencoQtaProd" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco iva prodotti (4,5,22,...)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prevElencoIvaProd" value="<?php echo $prevElencoIvaProd; ?>" id="prevElencoIvaProd" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco sconto prodotti</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prevElencoScontoProd" value="<?php echo $prevElencoScontoProd; ?>" id="prevElencoScontoProd" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco tipologia di sconto prodotti</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prevElencoTipoScontoProd" value="<?php echo $prevElencoTipoScontoProd; ?>" id="prevElencoTipoScontoProd" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Sconto (importo in numeri)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prevSconto" value="<?php echo $prevSconto; ?>" id="prevSconto" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Sconto (tipologia)</strong></p>
            <select style="margin:0 0 0 8px" name="prevTipoSconto" id="prevTipoSconto">
                <?php if ($prevTipoSconto == "perc") { ?>
                    <option value="perc" selected>%</option>
                    <option value="euro">€</option>
                <?php } else { ?>
                    <option value="euro" selected>€</option>
                    <option value="perc">%</option>
                <?php } ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Totale imponibile (senza sconto)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prevTotImponibile" value="<?php echo $prevTotImponibile; ?>" id="prevTotImponibile" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Iva sul tot imponibile (senza sconto)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prevIva" value="<?php echo $prevIva; ?>" id="prevIva" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Stato</strong></p>
            <?php $prevStatoArray = array("Bozza", "Inviato", "Revisione", "Accettato", "Rifiutato");
            echo "<select id='prevStato' name='prevStato'>";
                foreach ($prevStatoArray as $statoPrev) {
                   if ($statoPrev == $prevStato) {
                    echo "<option value='$prevStato' selected>$prevStato</option>";
                } else {
                       echo "<option value='$statoPrev'>$statoPrev</option>";
                   }
                }
            echo "</select>";
            ?>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Lead di riferimento</strong></p>
            <?php 
            $the_queryLeads = new WP_Query( array( 'post_type' => 'leads', 'post_status' => 'publish' ) );//carico tutte le campagne
            if ( $the_queryLeads->have_posts() ) {
                echo "<select id='prevLeadRif' name='prevLeadRif' style='margin:0 0 0 8px'>";
                while ( $the_queryLeads->have_posts() ) {
                    $the_queryLeads->the_post();
                    $titoloLead = get_the_title();
                    $leadId = get_the_ID();
                    if ($prevLeadRif == $leadId) {
                        echo "<option value='$leadId' selected>$titoloLead</option>";
                    } else {
                        echo "<option value='$leadId'>$titoloLead</option>";
                    }
                }
                echo "</select>";
                // echo $prodListino;
            }
            ?>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Contratto generato da questo preventivo (questo dato viene scritto in fase di creazione del preventivo)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prevContrRif" value="<?php echo $prevContrRif; ?>" id="prevContrRif" type="text">
        </div>
    </div>
        <?php
  
}
  
  function campi_personalizzati_add_custom_boxPREVENTIVI() {
  
      $screens = array( 
                  'preventivi', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiK',
                  'Inserisci i dati del cliente', //** B **
                  'campi_personalizzati_inner_custom_box_preventivi',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxPREVENTIVI' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdataPREVENTIVI( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_preventivi_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_preventivi_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_preventivi' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'preventivi' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
    
    $prevTitolo_a = sanitize_text_field( $_POST['prevTitolo'] );
    $prevNota_a = sanitize_text_field( $_POST['prevNota'] );
    $prevAutore_a = sanitize_text_field( $_POST['prevAutore'] );
    $prevKli_a = sanitize_text_field( $_POST['prevKli'] );
    $prevEmitt_a = sanitize_text_field( $_POST['prevEmitt'] );
    $prevModPag_a = sanitize_text_field( $_POST['prevModPag'] );
    $prevUnaTantum_a = sanitize_text_field( $_POST['prevUnaTantum'] );
    $prevImportoRateo_a = sanitize_text_field( $_POST['prevImportoRateo'] );
    $prevImportoNumRate_a = sanitize_text_field( $_POST['prevImportoNumRate'] );
    $prevMostraTot_a = sanitize_text_field( $_POST['prevMostraTot'] );
    $prevNumero_a = sanitize_text_field( $_POST['prevNumero'] );
    $prevAnno_a = sanitize_text_field( $_POST['prevAnno'] );
    $prevData_a = sanitize_text_field( $_POST['prevData'] );
    $prevElencoProd_a = sanitize_text_field( $_POST['prevElencoProd'] );
    $prevListRifProd_a = sanitize_text_field( $_POST['prevListRifProd'] );
    $prevElencoQtaProd_a = sanitize_text_field( $_POST['prevElencoQtaProd'] );
    $prevElencoIvaProd_a = sanitize_text_field( $_POST['prevElencoIvaProd'] );
    $prevStato_a = sanitize_text_field( $_POST['prevStato'] );
    $prevLeadRif_a = sanitize_text_field( $_POST['prevLeadRif'] );
    $prevSconto_a = sanitize_text_field( $_POST['prevSconto'] );
    $prevTipoSconto_a = sanitize_text_field( $_POST['prevTipoSconto'] );
    $prevElencoScontoProd_a = sanitize_text_field( $_POST['prevElencoScontoProd'] );
    $prevElencoTipoScontoProd_a = sanitize_text_field( $_POST['prevElencoTipoScontoProd'] );
    $prevContrRif_a = sanitize_text_field( $_POST['prevContrRif'] );
    $prevTotImponibile_a = sanitize_text_field( $_POST['prevTotImponibile'] );
    $prevIva_a = sanitize_text_field( $_POST['prevIva'] );
    
    update_post_meta( $post_id, 'prevTitolo', $prevTitolo_a );
    update_post_meta( $post_id, 'prevNota', $prevNota_a );
    update_post_meta( $post_id, 'prevAutore', $prevAutore_a );
    update_post_meta( $post_id, 'prevEmitt', $prevEmitt_a );
    update_post_meta( $post_id, 'prevModPag', $prevModPag_a );
    update_post_meta( $post_id, 'prevUnaTantum', $prevUnaTantum_a );
    update_post_meta( $post_id, 'prevImportoRateo', $prevImportoRateo_a );
    update_post_meta( $post_id, 'prevImportoNumRate', $prevImportoNumRate_a );
    update_post_meta( $post_id, 'prevMostraTot', $prevMostraTot_a );
    update_post_meta( $post_id, 'prevKli', $prevKli_a );
    update_post_meta( $post_id, 'prevNumero', $prevNumero_a );
    update_post_meta( $post_id, 'prevAnno', $prevAnno_a );
    update_post_meta( $post_id, 'prevData', $prevData_a );
    update_post_meta( $post_id, 'prevElencoProd', $prevElencoProd_a );
    update_post_meta( $post_id, 'prevListRifProd', $prevListRifProd_a );
    update_post_meta( $post_id, 'prevElencoQtaProd', $prevElencoQtaProd_a );
    update_post_meta( $post_id, 'prevElencoIvaProd', $prevElencoIvaProd_a );
    update_post_meta( $post_id, 'prevStato', $prevStato_a );
    update_post_meta( $post_id, 'prevLeadRif', $prevLeadRif_a );
    update_post_meta( $post_id, 'prevSconto', $prevSconto_a );
    update_post_meta( $post_id, 'prevTipoSconto', $prevTipoSconto_a );
    update_post_meta( $post_id, 'prevElencoScontoProd', $prevElencoScontoProd_a );
    update_post_meta( $post_id, 'prevElencoTipoScontoProd', $prevElencoTipoScontoProd_a );
    update_post_meta( $post_id, 'prevContrRif', $prevContrRif_a );
    update_post_meta( $post_id, 'prevTotImponibile', $prevTotImponibile_a );
    update_post_meta( $post_id, 'prevIva', $prevIva_a );
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataPREVENTIVI' );
/*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: PREVENTIVI ---------------------------*/

/*---------------------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: EMITTENTI ---------------------------*/
function campi_personalizzati_inner_custom_box_emittenti( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_emittenti', 'campi_personalizzati_inner_custom_box_emittenti_nonce' );
  
    $emittNome = get_post_meta($post->ID, 'emittNome', true);
    $emittIndirizzo = get_post_meta($post->ID, 'emittIndirizzo', true);
    $emittCap = get_post_meta($post->ID, 'emittCap', true);
    $emittCitta = get_post_meta($post->ID, 'emittCitta', true);
    $emittProv = get_post_meta($post->ID, 'emittProv', true);
    $emittPiva = get_post_meta($post->ID, 'emittPiva', true);
    $emittCF = get_post_meta($post->ID, 'emittCF', true);
    $emittPEC = get_post_meta($post->ID, 'emittPEC', true);
    $emittREA = get_post_meta($post->ID, 'emittREA', true);
    $emittCodDest = get_post_meta($post->ID, 'emittCodDest', true);
    $emittPrevAnni = get_post_meta($post->ID, 'emittPrevAnni', true);
    $emittPrevNumeri = get_post_meta($post->ID, 'emittPrevNumeri', true);
    $emittContrAnni = get_post_meta($post->ID, 'emittContrAnni', true);
    $emittContrNumeri = get_post_meta($post->ID, 'emittContrNumeri', true);
    $emittElencoUtenti = get_post_meta($post->ID, 'emittElencoUtenti', true);
    $emittFidToken = get_post_meta($post->ID, 'emittFidToken', true);
    $emittFidID = get_post_meta($post->ID, 'emittFidID', true);
    $emittFicEmail = get_post_meta($post->ID, 'emittFicEmail', true);
    $emittCostoRIDEuro = get_post_meta($post->ID, 'emittCostoRIDEuro', true);
    $emittCostoRIDCent = get_post_meta($post->ID, 'emittCostoRIDCent', true);
    if ($emittCostoRIDEuro == "" && $emittCostoRIDCent == "" && $emittCostoRIDCent == 0) {
        $emittCostoRIDEuro = 0;
        $emittCostoRIDCent = 0;
    }
    ?>

    <div style="padding:8px;background-color:#efefef">
        <p style="margin:0 0 4px 0"><strong>DATI</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Ragione Sociale</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittNome" value="<?php echo $emittNome; ?>" id="emittNome" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Indirizzo</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittIndirizzo" value="<?php echo $emittIndirizzo; ?>" id="emittIndirizzo" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>CAP</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittCap" value="<?php echo $emittCap; ?>" id="emittCap" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Città</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittCitta" value="<?php echo $emittCitta; ?>" id="emittCitta" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Provincia</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittProv" value="<?php echo $emittProv; ?>" id="emittProv" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>P. IVA</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittPiva" value="<?php echo $emittPiva; ?>" id="emittPiva" type="number" size="11">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>CF</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittCF" value="<?php echo $emittCF; ?>" id="emittCF" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Codice destinatario</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittCodDest" value="<?php echo $emittCodDest; ?>" id="emittCodDest" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>PEC</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittPEC" value="<?php echo $emittPEC; ?>" id="emittPEC" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>REA</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittREA" value="<?php echo $emittREA; ?>" id="emittREA" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Anni di attività emissione preventivi</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittPrevAnni" value="<?php echo $emittPrevAnni; ?>" id="emittPrevAnni" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Numeri di preventivi emessi per gli anni di attività</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittPrevNumeri" value="<?php echo $emittPrevNumeri; ?>" id="emittPrevNumeri" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Anni di attività emissione contratti</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittContrAnni" value="<?php echo $emittContrAnni; ?>" id="emittContrAnni" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Numeri di contratti emessi per gli anni di attività</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittContrNumeri" value="<?php echo $emittContrNumeri; ?>" id="emittContrNumeri" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco degli id degli user che possono emettere preventivi e contratti per queste emittenti</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittElencoUtenti" value="<?php echo $emittElencoUtenti; ?>" id="emittElencoUtenti" type="text">
        </div>
        <div style="margin:0 0 12px 0">
            <p style="margin:0 0 4px 0"><strong>FATTURE IN CLOUD</strong></p>
            <p style="margin:0 0 0 8px">Per collegare questa emittente a Fatture in Cloud, inserire il token di un account e l'ID specifico dell'azienda.<br><em>Nota: si consiglia di assegnare a più aziende il token di uno stesso account, delegato a gestire tutte queste aziende.</em></p>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Token dell'account di Fatture In Cloud</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittFidToken" value="<?php echo $emittFidToken; ?>" id="emittFidToken" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>ID aziendale di Fatture In Cloud</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittFidID" value="<?php echo $emittFidID; ?>" id="emittFidID" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Email certificata dell'account di Fatture In Cloud</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittFicEmail" value="<?php echo $emittFicEmail; ?>" id="emittFicEmail" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Costo RID</strong></p>
            <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
                <input style="width: 30%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittCostoRIDEuro" value="<?php echo $emittCostoRIDEuro; ?>" id="emittCostoRIDEuro" type="number" min="0">
                <span style="margin:0 0 0 8px">,</span>
                <input style="width: 30%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="emittCostoRIDCent" value="<?php echo $emittCostoRIDCent; ?>" id="emittCostoRIDCent" type="number" min="0" max="99">
                <span style="margin:0 0 0 8px">€</span>
            </div>
        </div>
    </div>
<?php  
}
  
  function campi_personalizzati_add_custom_boxEMITTENTI() {
  
      $screens = array( 
                  'emittenti', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiK',
                  'Inserisci i dati della azienda emittente', //** B **
                  'campi_personalizzati_inner_custom_box_emittenti',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxEMITTENTI' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdataEMITTENTI( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_emittenti_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_emittenti_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_emittenti' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'emittenti' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
    
    $emittNome_a = sanitize_text_field( $_POST['emittNome'] );
    $emittPiva_a = sanitize_text_field( $_POST['emittPiva'] );
    $emittIndirizzo_a = sanitize_text_field( $_POST['emittIndirizzo'] );
    $emittCap_a = sanitize_text_field( $_POST['emittCap'] );
    $emittCitta_a = sanitize_text_field( $_POST['emittCitta'] );
    $emittProv_a = sanitize_text_field( $_POST['emittProv'] );
    $emittCF_a = sanitize_text_field( $_POST['emittCF'] );
    $emittPEC_a = sanitize_text_field( $_POST['emittPEC'] );
    $emittREA_a = sanitize_text_field( $_POST['emittREA'] );
    $emittCodDest_a = sanitize_text_field( $_POST['emittCodDest'] );
    $emittPrevAnni_a = sanitize_text_field( $_POST['emittPrevAnni'] );
    $emittPrevNumeri_a = sanitize_text_field( $_POST['emittPrevNumeri'] );
    $emittContrAnni_a = sanitize_text_field( $_POST['emittContrAnni'] );
    $emittContrNumeri_a = sanitize_text_field( $_POST['emittContrNumeri'] );
    $emittElencoUtenti_a = sanitize_text_field( $_POST['emittElencoUtenti'] );
    $emittFidToken_a = sanitize_text_field( $_POST['emittFidToken'] );
    $emittFidID_a = sanitize_text_field( $_POST['emittFidID'] );
    $emittFicEmail_a = sanitize_text_field( $_POST['emittFicEmail'] );
    $emittCostoRIDEuro_a = sanitize_text_field( $_POST['emittCostoRIDEuro'] );
    $emittCostoRIDCent_a = sanitize_text_field( $_POST['emittCostoRIDCent'] );
    
    update_post_meta( $post_id, 'emittNome', $emittNome_a );
    update_post_meta( $post_id, 'emittPiva', $emittPiva_a );
    update_post_meta( $post_id, 'emittIndirizzo', $emittIndirizzo_a );
    update_post_meta( $post_id, 'emittCap', $emittCap_a );
    update_post_meta( $post_id, 'emittCitta', $emittCitta_a );
    update_post_meta( $post_id, 'emittProv', $emittProv_a );
    update_post_meta( $post_id, 'emittCF', $emittCF_a );
    update_post_meta( $post_id, 'emittPEC', $emittPEC_a );
    update_post_meta( $post_id, 'emittREA', $emittREA_a );
    update_post_meta( $post_id, 'emittCodDest', $emittCodDest_a );
    update_post_meta( $post_id, 'emittPrevAnni', $emittPrevAnni_a );
    update_post_meta( $post_id, 'emittPrevNumeri', $emittPrevNumeri_a );
    update_post_meta( $post_id, 'emittContrAnni', $emittContrAnni_a );
    update_post_meta( $post_id, 'emittContrNumeri', $emittContrNumeri_a );
    update_post_meta( $post_id, 'emittElencoUtenti', $emittElencoUtenti_a );
    update_post_meta( $post_id, 'emittFidToken', $emittFidToken_a );
    update_post_meta( $post_id, 'emittFidID', $emittFidID_a );
    update_post_meta( $post_id, 'emittFicEmail', $emittFicEmail_a );
    update_post_meta( $post_id, 'emittCostoRIDEuro', $emittCostoRIDEuro_a );
    update_post_meta( $post_id, 'emittCostoRIDCent', $emittCostoRIDCent_a );
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataEMITTENTI' );

/*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: EMITTENTI ---------------------------*/

/*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: CONTRATTI ----------------*/
 
function campi_personalizzati_inner_custom_box_contratti( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_contratti', 'campi_personalizzati_inner_custom_box_contratti_nonce' );
    // dati iniziali
    $contrattoNumero = get_post_meta($post->ID, 'contrattoNumero', true);
    $contrattoAnno = get_post_meta($post->ID, 'contrattoAnno', true);
    $contrattoCliente = get_post_meta($post->ID, 'contrattoCliente', true);// CLIENTE
    $contrattoEmittente = get_post_meta($post->ID, 'contrattoEmittente', true);
    $contrattoPrevRif = get_post_meta($post->ID, 'contrattoPrevRif', true);
    $contrattoAutore = get_post_meta($post->ID, 'contrattoAutore', true);
    // date durata
    $contrattoPartenza = get_post_meta($post->ID, 'contrattoPartenza', true);
    $contrattoFine = get_post_meta($post->ID, 'contrattoFine', true);
    // dati fatturazione
    $contrattoDataInizio = get_post_meta($post->ID, 'contrattoDataInizio', true);
    $contrattoDurata = get_post_meta($post->ID, 'contrattoDurata', true);
    $contrattoFrequenza = get_post_meta($post->ID, 'contrattoFrequenza', true);
    $contrattoMeseUT = get_post_meta($post->ID, 'contrattoMeseUT', true);
    $contrattoPrimaRataImportoEuro = get_post_meta($post->ID, 'contrattoPrimaRataImportoEuro', true);
    $contrattoPrimaRataImportoCent = get_post_meta($post->ID, 'contrattoPrimaRataImportoCent', true);
    // pagamento
    $contrattoTotImponibile = get_post_meta($post->ID, 'contrattoTotImponibile', true);
    $contrattoIva = get_post_meta($post->ID, 'contrattoIva', true);
    $contrattoSconto = get_post_meta($post->ID, 'contrattoSconto', true);
    $contrattoTipoSconto = get_post_meta($post->ID, 'contrattoTipoSconto', true);
    $contrattoModPagamento = get_post_meta($post->ID, 'contrattoModPagamento', true);
    $contrattoModPagamentoNome = get_post_meta($post->ID, 'contrattoModPagamentoNome', true);
    $contrattoRataCambioKli = get_post_meta($post->ID, 'contrattoRataCambioKli', true);// CLIENTE
    $contrattoRataPassword = get_post_meta($post->ID, 'contrattoRataPassword', true);
    $contrattoDescrizioneGenerale = get_post_meta($post->ID, 'contrattoDescrizioneGenerale', true);
    // prodotti
    $contrattoElencoIdProdotti = get_post_meta($post->ID, 'contrattoElencoIdProdotti', true);
    $contrattoElencoQtaProdotti = get_post_meta($post->ID, 'contrattoElencoQtaProdotti', true);
    $contrElencoAddon = get_post_meta($post->ID, 'contrElencoAddon', true);
    $contrElencoAddonRataPartenza = get_post_meta($post->ID, 'contrElencoAddonRataPartenza', true);
    // altri dati
    $contrattoStato = get_post_meta($post->ID, 'contrattoStato', true);
    $contrattoVenditaCollegata = get_post_meta($post->ID, 'contrattoVenditaCollegata', true);
    $contrattoRinnovo = get_post_meta($post->ID, 'contrattoRinnovo', true);
    $importoDaScalareEuro = get_post_meta($post->ID, 'importoDaScalareEuro', true);
    $importoDaScalareCent = get_post_meta($post->ID, 'importoDaScalareCent', true);
    if (!$importoDaScalareEuro || $importoDaScalareEuro=="") {
        $importoDaScalareEuro = 0;
    }
    if (!$importoDaScalareCent || $importoDaScalareCent=="") {
        $importoDaScalareCent = 0;
    }
    // $contrattoElencoFatture = get_post_meta($post->ID, 'contrattoElencoFatture', true);

    if (!$contrattoStato || $contrattoStato=="") {
        $contrattoStato = "Bozza";
    }
    if (!$contrattoRinnovo || $contrattoRinnovo=="") {
        $contrattoRinnovo = "Si";
    }
    if (!$contrattoMeseUT || $contrattoMeseUT=="") {
        if ($contrattoFrequenza == 1) {
            $contrattoMeseUT = 0;
        } else {
            $contrattoMeseUT = 1;
        }
    }
    if ($contrattoDurata == $contrattoFrequenza) {
        $avvisoUT = "Questo contratto è di tipo UNA TANTUM";
    } else {
        $avvisoUT = "";
    }
    ?>

    <div style="padding:8px;background-color:#efefef">
        <p style="margin:0 0 4px 0"><strong>DATI DEL CONTRATTO</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Numero / Anno</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 8px 0 8px;width:120px" name="contrattoNumero" value="<?php echo $contrattoNumero; ?>" id="contrattoNumero" type="number" placeholder="NN">
            /
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px;width:120px" name="contrattoAnno" value="<?php echo $contrattoAnno; ?>" id="contrattoAnno" type="number" placeholder="AAAA">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Cliente</strong></p>
            <?php
            $the_queryKli = new WP_Query( array( 'post_type' => 'klienti', 'post_status' => 'publish','orderby' => 'meta_value', 'meta_key' => 'kliNome','order' => 'ASC' ) );
            // echo $prevKli;
            if ( $the_queryKli->have_posts() ) {
                echo "<select id='contrattoCliente' name='contrattoCliente' style='margin:0 0 0 8px;'>";
                echo "<option value=''>Scegli...</option>";
                while ( $the_queryKli->have_posts() ) {
                    $the_queryKli->the_post();
                    //cliente privato o referente
                    $kliId = get_the_ID();
                    $klienteNome = get_post_meta($kliId, 'kliNome', true);
                    $klienteCognome = get_post_meta($kliId, 'kliCognome', true);
                    if ($kliId == $contrattoCliente) {
                        echo "<option value='$kliId' selected>$klienteNome $klienteCognome ($kliId)</option>";
                    } else {
                        echo "<option value='$kliId'>$klienteNome $klienteCognome ($kliId)</option>";
                    }
                }
                echo "</select>";
            } else {
                echo "Non ci sono clienti";
            }
            wp_reset_postdata();
            ?>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Azienda emittente</strong></p>
            <?php
            $the_queryEmittente = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish','orderby' => 'meta_value', 'meta_key' => 'emittNome','order' => 'ASC' ) );
            // echo $prevEmittente;
            if ( $the_queryEmittente->have_posts() ) {
                echo "<select id='contrattoEmittente' name='contrattoEmittente' style='margin:0 0 0 8px;'>";
                echo "<option value=''>Scegli...</option>";
                while ( $the_queryEmittente->have_posts() ) {
                    $the_queryEmittente->the_post();
                    //cliente privato o referente
                    $emittId = get_the_ID();
                    $emittNome = get_post_meta($emittId, 'emittNome', true);
                    if ($emittId == $contrattoEmittente) {
                        echo "<option value='$emittId' selected>$emittNome ($emittId)</option>";
                    } else {
                        echo "<option value='$emittId'>$emittNome ($emittId)</option>";
                    }
                }
                echo "</select>";
            } else {
                echo "Non ci sono emittenti";
            }
            wp_reset_postdata();
            ?>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Preventivo di riferimento</strong></p>
            <?php
            $the_queryPrevContr = new WP_Query( array( 'post_type' => 'preventivi', 'post_status' => 'publish', 'meta_key' => 'prevStato','meta_value' => 'Accettato' ) );
            // echo $prevPrevContr;
            if ( $the_queryPrevContr->have_posts() ) {
                echo "<select id='contrattoPrevRif' name='contrattoPrevRif' style='margin:0 0 0 8px;'>";
                echo "<option value=''>Scegli...</option>";
                while ( $the_queryPrevContr->have_posts() ) {
                    $the_queryPrevContr->the_post();
                    //cliente privato o referente
                    $prevContrId = get_the_ID();
                    $prevNumero = get_post_meta($prevContrId, 'prevNumero', true);
                    $prevAnno = get_post_meta($prevContrId, 'prevAnno', true);
                    $prevData = get_post_meta($prevContrId, 'prevData', true);
                    $prevStato = get_post_meta($prevContrId, 'prevStato', true);
                    $prevTitolo = get_post_meta($prevContrId, 'prevTitolo', true);
                    $prevEmitt = get_post_meta($prevContrId, 'prevEmitt', true);
                    $prevKli = get_post_meta($prevContrId, 'prevKli', true);
                    if ($prevContrId == $contrattoPrevRif) {
                        echo "<option value='$prevContrId' selected>$prevNumero/$prevAnno di $prevEmitt a $prevKli ($prevContrId)</option>";
                    } else {
                        echo "<option value='$prevContrId'>$prevNumero/$prevAnno di $prevEmitt a $prevKli ($prevContrId)</option>";
                    }
                }
                echo "</select>";
            } else {
                echo "Non ci sono emittenti";
            }
            wp_reset_postdata();
            ?>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data partenza contratto</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoPartenza" value="<?php echo $contrattoPartenza; ?>" class="regular-text" id="contrattoPartenza" type="date">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data fine contratto</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoFine" value="<?php echo $contrattoFine; ?>" class="regular-text" id="contrattoFine" type="date">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data inizio fatturazione</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoDataInizio" value="<?php echo $contrattoDataInizio; ?>" class="regular-text" id="contrattoDataInizio" type="date">
        </div>
        <div style="padding:16px 24px;border-radius:12px;background-color:#fff;">
            <p>Nota: se è previsto un pagamento UNA TANTUM, impostare: <em>durata = frequenza</em></p>
            <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
                <p style="margin:0 0 0 8px;width:25%"><strong>Durata in mesi</strong></p>
                <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoDurata" value="<?php echo $contrattoDurata; ?>" class="regular-text" id="contrattoDurata" type="number">
                <p style="margin:0 0 0 8px;">mesi</p>
            </div>
            <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
                <p style="margin:0 0 0 8px;width:25%"><strong>Frequenza emissione fatture (in mesi)</strong></p>
                <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoFrequenza" value="<?php echo $contrattoFrequenza; ?>" class="regular-text" id="contrattoFrequenza" type="number" min="1" size="12">
                <p style="margin:0 0 0 8px;">mesi</p>
                <p style="margin:0 0 0 8px;color: #f00"><em><?php echo $avvisoUT;?></em></p>
            </div>
            <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
                <p style="margin:0 0 0 8px;width:25%"><strong>Importo prima rata</strong></p>
                <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoPrimaRataImportoEuro" value="<?php echo $contrattoPrimaRataImportoEuro; ?>" class="regular-text" id="contrattoPrimaRataImportoEuro" type="number" min="1" size="12">
                <p style="margin:0 0 0 8px;">,</p>
                <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoPrimaRataImportoCent" value="<?php echo $contrattoPrimaRataImportoCent; ?>" class="regular-text" id="contrattoPrimaRataImportoCent" type="number" max="99" size="12">
            </div>
            <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
                <p style="margin:0 0 0 8px;width:25%"><strong>Imposta dopo quanti mesi partirà la prima fattura, anche in caso di UNA TANTUM (Nota: questo valore deve essere minore o uguale alla frequenza)</strong></p>
                <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoMeseUT" value="<?php echo $contrattoMeseUT; ?>" class="regular-text" id="contrattoMeseUT" type="number" min="1" size="12">
                <p style="margin:0 0 0 8px;">mesi</p>
            </div>
            <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
                <p style="margin:0 0 0 8px;width:25%"><strong>Password per la fatturazione</strong></p>
                <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoRataPassword" value="<?php echo $contrattoRataPassword; ?>" class="regular-text" id="contrattoRataPassword" type="text">
            </div>
            <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
                <p style="margin:0 0 0 8px;width:25%"><strong>Descrizione generale</strong></p>
                <textarea style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoDescrizioneGenerale" id="contrattoDescrizioneGenerale" rows="4"><?php echo $contrattoDescrizioneGenerale; ?></textarea>
            </div>
        </div>
        <p style="margin:12px 0 8px 8px;text-transform:uppercase"><strong>Modalità di pagamento da Fatture in Cloud</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>ID</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoModPagamento" value="<?php echo $contrattoModPagamento; ?>" class="regular-text" id="contrattoModPagamento" type="text" readonly>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0;border-bottom:1px solid #dedede;padding-bottom:8px">
            <p style="margin:0 0 0 8px;width:25%"><strong>Nome</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoModPagamentoNome" value="<?php echo $contrattoModPagamentoNome; ?>" class="regular-text" id="contrattoModPagamentoNome" type="text" readonly>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0;border-bottom:1px solid #dedede;padding-bottom:8px">
            <p style="margin:0 0 0 8px;width:25%"><strong>Num rata con cambio cliente</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoRataCambioKli" value="<?php echo $contrattoRataCambioKli; ?>" class="regular-text" id="contrattoRataCambioKli" type="number">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Importo da scalare</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="importoDaScalareEuro" value="<?php echo $importoDaScalareEuro; ?>" class="regular-text" id="importoDaScalareEuro" type="number" min="0" step="1" pattern="[0-9]+">
            <p style="margin:0 0 0 8px;">,</p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="importoDaScalareCent" value="<?php echo $importoDaScalareCent; ?>" class="regular-text" id="importoDaScalareCent" type="number" min="0" max="99" step="1" pattern="[0-9]{1,2}">
        </div>
        
            <?php
            /////////////////////////////////////////////////////////////////////////
            //////////// CODICE VALIDO SE UTENTE NON HA FATTURE IN CLOUD ////////////
            /////////////////////////////////////////////////////////////////////////
            // $modPagArray = ['RID','Bonifico','Digitale','altro'];
            // echo "<select id='contrattoModPagamento' name='contrattoModPagamento' style='margin:0 0 0 8px;'>";
            // foreach ($modPagArray as $modPag) {
                //     if ($modPag == $contrattoModPagamento) {
                    //         echo "<option value='$modPag' selected>$modPag</option>";
                    //     } else {
                        //         echo "<option value='$modPag'>$modPag</option>";
                        //     }
                        // }
                    // echo "</select>";
            /////////////////////////////////////////////////////////////////////////
            //////////// CODICE VALIDO SE UTENTE NON HA FATTURE IN CLOUD ////////////
            /////////////////////////////////////////////////////////////////////////
            ?>
    
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco prodotti per id (eredita dal preventivo)</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoElencoIdProdotti" value="<?php echo $contrattoElencoIdProdotti; ?>" class="regular-text" id="contrattoElencoIdProdotti" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco quantità prodotti (eredita dal preventivo)</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoElencoQtaProdotti" value="<?php echo $contrattoElencoQtaProdotti; ?>" class="regular-text" id="contrattoElencoQtaProdotti" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Sconto (eredita dal preventivo)</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoSconto" value="<?php echo $contrattoSconto; ?>" class="regular-text" id="contrattoSconto" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Tipo sconto (eredita dal preventivo)</strong></p>
            <select style="margin:0 0 0 8px" name="contrattoTipoSconto" id="contrattoTipoSconto">
                <?php if ($contrattoTipoSconto == "perc") { ?>
                    <option value="perc" selected>%</option>
                    <option value="euro">€</option>
                <?php } else { ?>
                    <option value="euro" selected>€</option>
                    <option value="perc">%</option>
                <?php } ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Totale imponibile (eredita dal preventivo)</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoTotImponibile" value="<?php echo $contrattoTotImponibile; ?>" class="regular-text" id="contrattoTotImponibile" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Totale importo iva (eredita dal preventivo)</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoIva" value="<?php echo $contrattoIva; ?>" class="regular-text" id="contrattoIva" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Stato</strong></p>
            <?php
            $statoContrArray = ['Bozza','Emesso','Firmato','Iniziato','In essere','In scadenza','Disdetto','Variato','Rinnovato'];
            echo "<select id='contrattoStato' name='contrattoStato' style='margin:0 0 0 8px;'>";
            foreach ($statoContrArray as $statoContr) {
                if ($statoContr == $contrattoStato) {
                    echo "<option value='$statoContr' selected>$statoContr</option>";
                } else {
                    echo "<option value='$statoContr'>$statoContr</option>";
                }
            }
            echo "</select>";
            ?>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Vendita collegata</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoVenditaCollegata" value="<?php echo $contrattoVenditaCollegata; ?>" class="regular-text" id="contrattoVenditaCollegata" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Rinnovo automatico</strong></p>
            <?php
            $contrattoRinnovoArray = ['Si','No'];
            echo "<select id='contrattoRinnovo' name='contrattoRinnovo' style='margin:0 0 0 8px;'>";
            foreach ($contrattoRinnovoArray as $contrattoRinn) {
                if ($contrattoRinn == $contrattoRinnovo) {
                    echo "<option value='$contrattoRinn' selected>$contrattoRinn</option>";
                } else {
                    echo "<option value='$contrattoRinn'>$contrattoRinn</option>";
                }
            }
            echo "</select>";
            ?>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Autore</strong></p>
            <?php $listaAutori = get_users( );?><!-- array( 'role' => array('gestore','admin','agente','amministrazione','reseller') ) -->
            <select id="contrattoAutore" name="contrattoAutore" style="margin: 0 0 0 8px">
                <option value="0">Nessun autore</option>
                <?php foreach($listaAutori as $autore) {
                    if($autore->id != $contrattoAutore) { ?>
                        <option value="<?php echo $autore->ID; ?>"><?php echo $autore->display_name; ?></option>
                    <?php } else { ?>
                        <option value="<?php echo $autore->ID; ?>" selected><?php echo $autore->display_name; ?></option>
                    <?php }
                } ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco addon (ID dei preventivi aggiuntivi)</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrElencoAddon" value="<?php echo $contrElencoAddon; ?>" class="regular-text" id="contrElencoAddon" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco rata di partenza addon</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrElencoAddonRataPartenza" value="<?php echo $contrElencoAddonRataPartenza; ?>" class="regular-text" id="contrElencoAddonRataPartenza" type="text">
        </div>
        <!-- <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco ID fatture collegate</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoElencoFatture" value="<?php //echo $contrattoElencoFatture; ?>" class="regular-text" id="contrattoElencoFatture" type="text">
        </div> -->
    </div>
<?php }
  
  function campi_personalizzati_add_custom_boxCONTRATTI() {
  
      $screens = array( 
                  'contratti', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiK',
                  'Inserisci i dati del contratto', //** B **
                  'campi_personalizzati_inner_custom_box_contratti',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxCONTRATTI' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdataCONTRATTI( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_contratti_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_contratti_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_contratti' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'contratti' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }

    $contrattoNumero_a = sanitize_text_field( $_POST['contrattoNumero'] );
    $contrattoAnno_a = sanitize_text_field( $_POST['contrattoAnno'] );
    $contrattoCliente_a = sanitize_text_field( $_POST['contrattoCliente'] );
    $contrattoEmittente_a = sanitize_text_field( $_POST['contrattoEmittente'] );
    $contrattoDataInizio_a = sanitize_text_field( $_POST['contrattoDataInizio'] );
    $contrattoDurata_a = sanitize_text_field( $_POST['contrattoDurata'] );
    $contrattoPartenza_a = sanitize_text_field( $_POST['contrattoPartenza'] );
    $contrattoFine_a = sanitize_text_field( $_POST['contrattoFine'] );
    $contrattoFrequenza_a = sanitize_text_field( $_POST['contrattoFrequenza'] );
    $contrattoPrimaRataImportoEuro_a = sanitize_text_field( $_POST['contrattoPrimaRataImportoEuro'] );
    $contrattoPrimaRataImportoCent_a = sanitize_text_field( $_POST['contrattoPrimaRataImportoCent'] );
    $contrattoModPagamento_a = sanitize_text_field( $_POST['contrattoModPagamento'] );
    $contrattoModPagamentoNome_a = sanitize_text_field( $_POST['contrattoModPagamentoNome'] );
    $contrattoRataCambioKli_a = sanitize_text_field( $_POST['contrattoRataCambioKli'] );
    $contrattoRataPassword_a = sanitize_text_field( $_POST['contrattoRataPassword'] );
    $contrattoDescrizioneGenerale_a = sanitize_text_field( $_POST['contrattoDescrizioneGenerale'] );
    $contrattoElencoIdProdotti_a = sanitize_text_field( $_POST['contrattoElencoIdProdotti'] );
    $contrattoElencoQtaProdotti_a = sanitize_text_field( $_POST['contrattoElencoQtaProdotti'] );
    $contrattoStato_a = sanitize_text_field( $_POST['contrattoStato'] );
    $contrattoVenditaCollegata_a = sanitize_text_field( $_POST['contrattoVenditaCollegata'] );
    $contrattoPrevRif_a = sanitize_text_field( $_POST['contrattoPrevRif'] );
    $contrattoRinnovo_a = sanitize_text_field( $_POST['contrattoRinnovo'] );
    $importoDaScalareEuro_a = sanitize_text_field( $_POST['importoDaScalareEuro'] );
    $importoDaScalareCent_a = sanitize_text_field( $_POST['importoDaScalareCent'] );
    $contrattoAutore_a = sanitize_text_field( $_POST['contrattoAutore'] );
    $contrattoSconto_a = sanitize_text_field( $_POST['contrattoSconto'] );
    $contrattoTipoSconto_a = sanitize_text_field( $_POST['contrattoTipoSconto'] );
    $contrattoTotImponibile_a = sanitize_text_field( $_POST['contrattoTotImponibile'] );
    $contrattoIva_a = sanitize_text_field( $_POST['contrattoIva'] );
    $contrattoMeseUT_a = sanitize_text_field( $_POST['contrattoMeseUT'] );
    $contrElencoAddon_a = sanitize_text_field( $_POST['contrElencoAddon'] );
    $contrElencoAddonRataPartenza_a = sanitize_text_field( $_POST['contrElencoAddonRataPartenza'] );
    // $contrattoElencoFatture_a = sanitize_text_field( $_POST['contrattoElencoFatture'] );
    
    update_post_meta( $post_id, 'contrattoNumero', $contrattoNumero_a );
    update_post_meta( $post_id, 'contrattoAnno', $contrattoAnno_a );
    update_post_meta( $post_id, 'contrattoCliente', $contrattoCliente_a );
    update_post_meta( $post_id, 'contrattoEmittente', $contrattoEmittente_a );
    update_post_meta( $post_id, 'contrattoDataInizio', $contrattoDataInizio_a );
    update_post_meta( $post_id, 'contrattoDurata', $contrattoDurata_a );
    update_post_meta( $post_id, 'contrattoPartenza', $contrattoPartenza_a );
    update_post_meta( $post_id, 'contrattoFine', $contrattoFine_a );
    update_post_meta( $post_id, 'contrattoFrequenza', $contrattoFrequenza_a );
    update_post_meta( $post_id, 'contrattoPrimaRataImportoEuro', $contrattoPrimaRataImportoEuro_a );
    update_post_meta( $post_id, 'contrattoPrimaRataImportoCent', $contrattoPrimaRataImportoCent_a );
    update_post_meta( $post_id, 'contrattoModPagamento', $contrattoModPagamento_a );
    update_post_meta( $post_id, 'contrattoModPagamentoNome', $contrattoModPagamentoNome_a );
    update_post_meta( $post_id, 'contrattoRataCambioKli', $contrattoRataCambioKli_a );
    update_post_meta( $post_id, 'contrattoRataPassword', $contrattoRataPassword_a );
    update_post_meta( $post_id, 'contrattoDescrizioneGenerale', $contrattoDescrizioneGenerale_a );
    update_post_meta( $post_id, 'contrattoElencoIdProdotti', $contrattoElencoIdProdotti_a );
    update_post_meta( $post_id, 'contrattoElencoQtaProdotti', $contrattoElencoQtaProdotti_a );
    update_post_meta( $post_id, 'contrattoStato', $contrattoStato_a );
    update_post_meta( $post_id, 'contrattoVenditaCollegata', $contrattoVenditaCollegata_a );
    update_post_meta( $post_id, 'contrattoPrevRif', $contrattoPrevRif_a );
    update_post_meta( $post_id, 'contrattoRinnovo', $contrattoRinnovo_a );
    update_post_meta( $post_id, 'importoDaScalareEuro', $importoDaScalareEuro_a );
    update_post_meta( $post_id, 'importoDaScalareCent', $importoDaScalareCent_a );
    update_post_meta( $post_id, 'contrattoAutore', $contrattoAutore_a );
    update_post_meta( $post_id, 'contrattoSconto', $contrattoSconto_a );
    update_post_meta( $post_id, 'contrattoTipoSconto', $contrattoTipoSconto_a );
    update_post_meta( $post_id, 'contrattoTotImponibile', $contrattoTotImponibile_a );
    update_post_meta( $post_id, 'contrattoIva', $contrattoIva_a );
    update_post_meta( $post_id, 'contrattoMeseUT', $contrattoMeseUT_a );
    update_post_meta( $post_id, 'contrElencoAddon', $contrElencoAddon_a );
    update_post_meta( $post_id, 'contrElencoAddonRataPartenza', $contrElencoAddonRataPartenza_a );
    // update_post_meta( $post_id, 'contrattoElencoFatture', $contrattoElencoFatture_a );
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataCONTRATTI' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: CONTRATTI ---------------------------*/

  /*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: FATTURE ----------------*/
 
function campi_personalizzati_inner_custom_box_fatture( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_fatture', 'campi_personalizzati_inner_custom_box_fatture_nonce' );
  
    $fatturaNum = get_post_meta($post->ID, 'fatturaNum', true);
    $fatturaStato = get_post_meta($post->ID, 'fatturaStato', true);
    $fatturaContrRif = get_post_meta($post->ID, 'fatturaContrRif', true);
    $fatturaDataEffettiva = get_post_meta($post->ID, 'fatturaDataEffettiva', true);
    $fatturaNotaInserimento = get_post_meta($post->ID, 'fatturaNotaInserimento', true);
    $fatturaNotaStorno = get_post_meta($post->ID, 'fatturaNotaStorno', true);
    $fatturaNotaGenerale = get_post_meta($post->ID, 'fatturaNotaGenerale', true);
    $fatturaImportoNetto = get_post_meta($post->ID, 'fatturaImportoNetto', true);
    $fatturaIva = get_post_meta($post->ID, 'fatturaIva', true);
    $fatturaImportoCustomEuro = get_post_meta($post->ID, 'fatturaImportoCustomEuro', true);
    $fatturaImportoCustomCent = get_post_meta($post->ID, 'fatturaImportoCustomCent', true);
    $fatturaNotaImportoCustom = get_post_meta($post->ID, 'fatturaNotaImportoCustom', true);
    $fatturaCambioKli = get_post_meta($post->ID, 'fatturaCambioKli', true);
    $fatturaGestione = get_post_meta($post->ID, 'fatturaGestione', true);
    $fatturaIDFic = get_post_meta($post->ID, 'fatturaIDFic', true);
    $fatturaDataFic = get_post_meta($post->ID, 'fatturaDataFic', true);
    $fatturaEsitoFic = get_post_meta($post->ID, 'fatturaEsitoFic', true);
    $fatturaEsitoDataFic = get_post_meta($post->ID, 'fatturaEsitoDataFic', true);
    $fatturaProforma = get_post_meta($post->ID, 'fatturaProforma', true);
    $fatturaPayId = get_post_meta($post->ID, 'fatturaPayId', true);
    $fatturaDuedate = get_post_meta($post->ID, 'fatturaDuedate', true);
    $fatturaStatoFic = get_post_meta($post->ID, 'fatturaStatoFic', true);
    $notacreditoIDFic = get_post_meta($post->ID, 'notacreditoIDFic', true);
    $notacreditoEsitoFic = get_post_meta($post->ID, 'notacreditoEsitoFic', true);
    $notacreditoEsitoDataFic = get_post_meta($post->ID, 'notacreditoEsitoDataFic', true);
    $fatturaDataEmissFic = get_post_meta($post->ID, 'fatturaDataEmissFic', true);
    $fatturaNumberFic = get_post_meta($post->ID, 'fatturaNumberFic', true);
    $fatturaSaldoParzEuro = get_post_meta($post->ID, 'fatturaSaldoParzEuro', true);
    $fatturaSaldoParzCent = get_post_meta($post->ID, 'fatturaSaldoParzCent', true);
    $fatturaSaldoParzDate = get_post_meta($post->ID, 'fatturaSaldoParzDate', true);
    
    if (!$fatturaStato && $fatturaStato=="") {
        $fatturaStato = "Non emittibile";
    }
    ?>

    <div style="padding:8px;background-color:#efefef">
        <p style="margin:0 0 4px 0"><strong>DATI DEL LISTINO</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Numero fattura</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaNum" value="<?php echo $fatturaNum; ?>" class="regular-text" id="fatturaNum" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Contratto di riferimento</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaContrRif" value="<?php echo $fatturaContrRif; ?>" class="regular-text" id="fatturaContrRif" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Cliente solo per questa fattura</strong><br>Se diverso dal cliente del contratto di riferimento</p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaCambioKli" value="<?php echo $fatturaCambioKli; ?>" class="regular-text" id="fatturaCambioKli" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Stati</strong></p>
            <?php $fattureStatiArray = array("Non emittibile", "Emittibile", "Emessa", "Parzialmente saldata", "Saldata", "Nota di credito");
            echo "<select id='fatturaStato' name='fatturaStato'>";
            foreach ($fattureStatiArray as $fattStato) {
                if ($fattStato == $fatturaStato) {
                    echo "<option value='$fattStato' selected>$fattStato</option>";
                } else {
                    echo "<option value='$fattStato'>$fattStato</option>";
                }
            }
            echo "</select>";
            ?>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data effettiva</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaDataEffettiva" value="<?php echo $fatturaDataEffettiva; ?>" class="regular-text" id="fatturaDataEffettiva" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Nota inserimento RID</strong></p>
            <textarea style="width: 75%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="fatturaNotaInserimento" class="regular-text" id="fatturaNotaInserimento"><?php echo $fatturaNotaInserimento; ?></textarea>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Nota storno RID</strong></p>
            <textarea style="width: 75%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="fatturaNotaStorno" class="regular-text" id="fatturaNotaStorno"><?php echo $fatturaNotaStorno; ?></textarea>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Nota generale</strong></p>
            <textarea style="width: 75%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="fatturaNotaGenerale" class="regular-text" id="fatturaNotaGenerale"><?php echo $fatturaNotaGenerale; ?></textarea>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Descrizione fattura</strong></p>
            <textarea style="width: 75%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="fatturaDescr" class="regular-text" id="fatturaDescr"><?php echo $fatturaDescr; ?></textarea>
        </div>
        
        <?php if ($fatturaIDFic && $fatturaIDFic!="") { ?>
            <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
                <p style="margin:0 0 0 8px;width:25%"><strong>Gestione fattura:</strong></p>
                <input type="text" style="width: 75%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="fatturaGestione" class="regular-text" id="fatturaGestione" value="Fatture in Cloud">
            </div>
        <?php } else { ?>
            <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
                <p style="margin:0 0 0 8px;width:25%"><strong>Gestione fattura:</strong></p>
                <?php $fatturaGestioneArray = array("Fatture in Cloud", "Interna");
                echo "<select id='fatturaGestione' name='fatturaGestione'>";
                echo "<option>Scegli...</option>";
                foreach ($fatturaGestioneArray as $fattGest) {
                    if ($fattGest == $fatturaGestione) {
                        echo "<option value='$fattGest' selected>$fattGest</option>";
                    } else {
                        echo "<option value='$fattGest'>$fattGest</option>";
                    }
                }
                echo "</select>";
                ?>
            </div>
        <?php } ?>

        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Importo netto</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaImportoNetto" value="<?php echo $fatturaImportoNetto; ?>" class="regular-text" id="fatturaImportoNetto" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>IVA</strong></p>
            <select style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaIva" class="regular-text" id="fatturaIva">
                <option value="">Seleziona IVA</option>
                <?php
                $the_queryIVA = new WP_Query( array( 'post_type' => 'iva', 'post_status' => 'publish' ) );
                if ($the_queryIVA->have_posts()) {
                    while ($the_queryIVA->have_posts()) {
                        $the_queryIVA->the_post();
                        $ivaID = get_the_ID();
                        $ivaPerc = get_post_meta($ivaID, 'ivaPerc', true);
                        if ($ivaPerc == $fatturaIva) { ?>
                            <option value="<?php echo $ivaPerc; ?>" selected><?php echo $ivaPerc."%"; ?></option>
                        <?php } else { ?>
                            <option value="<?php echo $ivaPerc; ?>"><?php echo $ivaPerc."%"; ?></option>
                        <?php }
                    }
                }
                wp_reset_postdata();
                ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Importo personalizzato<br></strong>Impostare zero euro per annullare la fattura</p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px;text-align:right" name="fatturaImportoCustomEuro" value="<?php echo $fatturaImportoCustomEuro; ?>" class="regular-text" id="fatturaImportoCustomEuro" type="number" placeholder="Euro">
                
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaImportoCustomCent" value="<?php echo $fatturaImportoCustomCent; ?>" class="regular-text" id="fatturaImportoCustomCent" type="number" size="2" placeholder="Cent">
            <p style="margin-left:8px;">€</p>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Nota obbligatoria </strong></p>
            <textarea style="width: 75%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="fatturaNotaImportoCustom" class="regular-text" id="fatturaNotaImportoCustom"><?php echo $fatturaNotaImportoCustom; ?></textarea>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Saldo parziale Euro</strong><br> (es: 50|100|20)</p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px;width: 75%;" name="fatturaSaldoParzEuro" value="<?php echo $fatturaSaldoParzEuro; ?>" class="regular-text" id="fatturaSaldoParzEuro" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Saldo parziale Cent</strong><br> (es: 50|100|20)</p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px;width: 75%;" name="fatturaSaldoParzCent" value="<?php echo $fatturaSaldoParzCent; ?>" class="regular-text" id="fatturaSaldoParzCent" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Saldo parziale Date</strong><br> (es: 2025-10-18|2025-11-19|2025-12-20)</p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px;width: 75%;" name="fatturaSaldoParzDate" value="<?php echo $fatturaSaldoParzDate; ?>" class="regular-text" id="fatturaSaldoParzDate" type="text">
        </div>
        <p style="margin:0 0 4px 0"><strong>PARAMETRI FATTURE IN CLOUD</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>ID della fattura in Fatture in Cloud</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaIDFic" value="<?php echo $fatturaIDFic; ?>" class="regular-text" id="fatturaIDFic" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data della fattura su Fatture in Cloud</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaDataFic" value="<?php echo $fatturaDataFic; ?>" class="regular-text" id="fatturaDataFic" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data creazione della fattura su Fatture in Cloud</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaDataEmissFic" value="<?php echo $fatturaDataEmissFic; ?>" class="regular-text" id="fatturaDataEmissFic" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Numero progressivo della fattura su Fatture in Cloud</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaNumberFic" value="<?php echo $fatturaNumberFic; ?>" class="regular-text" id="fatturaNumberFic" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Esito dell'invio fattura allo SDI</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaEsitoFic" value="<?php echo $fatturaEsitoFic; ?>" class="regular-text" id="fatturaEsitoFic" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data esito dell'invio fattura allo SDI</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaEsitoDataFic" value="<?php echo $fatturaEsitoDataFic; ?>" class="regular-text" id="fatturaEsitoDataFic" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Date degli invii proforma da Fatture in Cloud</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaProforma" value="<?php echo $fatturaProforma; ?>" class="regular-text" id="fatturaProforma" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>ID del pagamento su Fatture in Cloud</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaPayId" value="<?php echo $fatturaPayId; ?>" class="regular-text" id="fatturaPayId" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data pagamento su Fatture in Cloud</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaDuedate" value="<?php echo $fatturaDuedate; ?>" class="regular-text" id="fatturaDuedate" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Stato fattura su Fatture in Cloud</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaStatoFic" value="<?php echo $fatturaStatoFic; ?>" class="regular-text" id="fatturaStatoFic" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>ID nota di credito su Fatture in Cloud</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="notacreditoIDFic" value="<?php echo $notacreditoIDFic; ?>" class="regular-text" id="notacreditoIDFic" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Esito nota di credito su Fatture in Cloud</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="notacreditoEsitoFic" value="<?php echo $notacreditoEsitoFic; ?>" class="regular-text" id="notacreditoEsitoFic" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data esito nota di credito su Fatture in Cloud</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="notacreditoEsitoDataFic" value="<?php echo $notacreditoEsitoDataFic; ?>" class="regular-text" id="notacreditoEsitoDataFic" type="text">
        </div>
    </div>
<?php }
  
  function campi_personalizzati_add_custom_boxFATTURE() {
  
      $screens = array( 
                  'fatture', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiK',
                  'Inserisci i dati del cliente', //** B **
                  'campi_personalizzati_inner_custom_box_fatture',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxFATTURE' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdataFATTURE( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_fatture_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_fatture_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_fatture' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'fatture' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }

    $fatturaStato_a = sanitize_text_field( $_POST['fatturaStato'] );
    $fatturaNum_a = sanitize_text_field( $_POST['fatturaNum'] );
    $fatturaContrRif_a = sanitize_text_field( $_POST['fatturaContrRif'] );
    $fatturaNotaInserimento_a = sanitize_text_field( $_POST['fatturaNotaInserimento'] );
    $fatturaNotaStorno_a = sanitize_text_field( $_POST['fatturaNotaStorno'] );
    $fatturaNotaGenerale_a = sanitize_text_field( $_POST['fatturaNotaGenerale'] );
    $fatturaDataEffettiva_a = sanitize_text_field( $_POST['fatturaDataEffettiva'] );
    $fatturaImportoNetto_a = sanitize_text_field( $_POST['fatturaImportoNetto'] );
    $fatturaIva_a = sanitize_text_field( $_POST['fatturaIva'] );
    $fatturaImportoCustomEuro_a = sanitize_text_field( $_POST['fatturaImportoCustomEuro'] );
    $fatturaImportoCustomCent_a = sanitize_text_field( $_POST['fatturaImportoCustomCent'] );
    $fatturaNotaImportoCustom_a = sanitize_text_field( $_POST['fatturaNotaImportoCustom'] );
    $fatturaCambioKli_a = sanitize_text_field( $_POST['fatturaCambioKli'] );
    $fatturaGestione_a = sanitize_text_field( $_POST['fatturaGestione'] );
    $fatturaDescr_a = sanitize_text_field( $_POST['fatturaDescr'] );
    $fatturaIDFic_a = sanitize_text_field( $_POST['fatturaIDFic'] );
    $fatturaDataFic_a = sanitize_text_field( $_POST['fatturaDataFic'] );
    $fatturaEsitoFic_a = sanitize_text_field( $_POST['fatturaEsitoFic'] );
    $fatturaEsitoDataFic_a = sanitize_text_field( $_POST['fatturaEsitoDataFic'] );
    $fatturaProforma_a = sanitize_text_field( $_POST['fatturaProforma'] );
    $fatturaPayId_a = sanitize_text_field( $_POST['fatturaPayId'] );
    $fatturaDuedate_a = sanitize_text_field( $_POST['fatturaDuedate'] );
    $fatturaStatoFic_a = sanitize_text_field( $_POST['fatturaStatoFic'] );
    $notacreditoIDFic_a = sanitize_text_field( $_POST['notacreditoIDFic'] );
    $notacreditoEsitoFic_a = sanitize_text_field( $_POST['notacreditoEsitoFic'] );
    $notacreditoEsitoDataFic_a = sanitize_text_field( $_POST['notacreditoEsitoDataFic'] );
    $fatturaDataEmissFic_a = sanitize_text_field( $_POST['fatturaDataEmissFic'] );
    $fatturaNumberFic_a = sanitize_text_field( $_POST['fatturaNumberFic'] );
    $fatturaSaldoParzEuro_a = sanitize_text_field( $_POST['fatturaSaldoParzEuro'] );
    $fatturaSaldoParzCent_a = sanitize_text_field( $_POST['fatturaSaldoParzCent'] );
    $fatturaSaldoParzDate_a = sanitize_text_field( $_POST['fatturaSaldoParzDate'] );

    update_post_meta( $post_id, 'fatturaStato', $fatturaStato_a );
    update_post_meta( $post_id, 'fatturaNum', $fatturaNum_a );
    update_post_meta( $post_id, 'fatturaContrRif', $fatturaContrRif_a );
    update_post_meta( $post_id, 'fatturaNotaInserimento', $fatturaNotaInserimento_a );
    update_post_meta( $post_id, 'fatturaNotaStorno', $fatturaNotaStorno_a );
    update_post_meta( $post_id, 'fatturaNotaGenerale', $fatturaNotaGenerale_a );
    update_post_meta( $post_id, 'fatturaDataEffettiva', $fatturaDataEffettiva_a );
    update_post_meta( $post_id, 'fatturaImportoNetto', $fatturaImportoNetto_a );
    update_post_meta( $post_id, 'fatturaIva', $fatturaIva_a );
    update_post_meta( $post_id, 'fatturaImportoCustomEuro', $fatturaImportoCustomEuro_a );
    update_post_meta( $post_id, 'fatturaImportoCustomCent', $fatturaImportoCustomCent_a );
    update_post_meta( $post_id, 'fatturaNotaImportoCustom', $fatturaNotaImportoCustom_a );
    update_post_meta( $post_id, 'fatturaCambioKli', $fatturaCambioKli_a );
    update_post_meta( $post_id, 'fatturaGestione', $fatturaGestione_a );
    update_post_meta( $post_id, 'fatturaDescr', $fatturaDescr_a );
    update_post_meta( $post_id, 'fatturaIDFic', $fatturaIDFic_a );
    update_post_meta( $post_id, 'fatturaDataFic', $fatturaDataFic_a );
    update_post_meta( $post_id, 'fatturaEsitoFic', $fatturaEsitoFic_a );
    update_post_meta( $post_id, 'fatturaEsitoDataFic', $fatturaEsitoDataFic_a );
    update_post_meta( $post_id, 'fatturaProforma', $fatturaProforma_a );
    update_post_meta( $post_id, 'fatturaPayId', $fatturaPayId_a );
    update_post_meta( $post_id, 'fatturaDuedate', $fatturaDuedate_a );
    update_post_meta( $post_id, 'fatturaStatoFic', $fatturaStatoFic_a );
    update_post_meta( $post_id, 'notacreditoIDFic', $notacreditoIDFic_a );
    update_post_meta( $post_id, 'notacreditoEsitoFic', $notacreditoEsitoFic_a );
    update_post_meta( $post_id, 'notacreditoEsitoDataFic', $notacreditoEsitoDataFic_a );
    update_post_meta( $post_id, 'fatturaDataEmissFic', $fatturaDataEmissFic_a );
    update_post_meta( $post_id, 'fatturaNumberFic', $fatturaNumberFic_a );
    update_post_meta( $post_id, 'fatturaSaldoParzEuro', $fatturaSaldoParzEuro_a );
    update_post_meta( $post_id, 'fatturaSaldoParzCent', $fatturaSaldoParzCent_a );
    update_post_meta( $post_id, 'fatturaSaldoParzDate', $fatturaSaldoParzDate_a );
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataFATTURE' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: FATTURE ---------------------------*/

/*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: FORNITORI ----------------*/
 
function campi_personalizzati_inner_custom_box_fornitori( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_fornitori', 'campi_personalizzati_inner_custom_box_fornitori_nonce' );
  
    $fornitoreVisibile = get_post_meta($post->ID, 'fornitoreVisibile', true);
    // dati fiscali
    // $fornitoreRagSoc = get_post_meta($post->ID, 'fornitoreRagSoc', true);
    $fornitoreSettore = get_post_meta($post->ID, 'fornitoreSettore', true);
    $fornitorePiva = get_post_meta($post->ID, 'fornitorePiva', true);
    $fornitoreCf = get_post_meta($post->ID, 'fornitoreCf', true);
    $fornitoreCodiceDest = get_post_meta($post->ID, 'fornitoreCodiceDest', true);
    $fornitorePec = get_post_meta($post->ID, 'fornitorePec', true);
    // dati referente
    $fornitoreNomeRef = get_post_meta($post->ID, 'fornitoreNomeRef', true);
    $fornitoreCognomeRef = get_post_meta($post->ID, 'fornitoreCognomeRef', true);
    $fornitoreTelRef = get_post_meta($post->ID, 'fornitoreTelRef', true);
    $fornitoreEmailRef = get_post_meta($post->ID, 'fornitoreEmailRef', true);
    // dati azienda
    $fornitoreIndirizzo = get_post_meta($post->ID, 'fornitoreIndirizzo', true);
    $fornitoreCap = get_post_meta($post->ID, 'fornitoreCap', true);
    $fornitoreCitta = get_post_meta($post->ID, 'fornitoreCitta', true);
    $fornitoreProv = get_post_meta($post->ID, 'fornitoreProv', true);
    $fornitoreTelefoni = get_post_meta($post->ID, 'fornitoreTelefoni', true);
    $fornitoreEmails = get_post_meta($post->ID, 'fornitoreEmails', true);
    // $fornitoreListini = get_post_meta($post->ID, 'fornitoreListini', true);

    if (!$fornitoreVisibile || $fornitoreVisibile=="") {
        $fornitoreVisibile = "si";
    }
    ?>

    <div style="padding:8px;background-color:#efefef">
        <p style="margin:0 0 4px 0"><strong>DATI DEL FORNITORE</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Visibile</strong></p>
            <select id="fornitoreVisibile" name="fornitoreVisibile" style="margin:0 0 0 8px">
                <?php if ($fornitoreVisibile == "si") {
                    echo "<option value='si' selected>Sì</option>";
                    echo "<option value='no'>No</option>";
                } else {
                    echo "<option value='no' selected>No</option>";
                    echo "<option value='si'>Sì</option>";
                } ?>
            </select>
        </div>
        <p style="margin:0 0 4px 0"><strong>DATI FISCALI</strong></p>
        <!-- <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Ragione Sociale</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitoreRagSoc" value="<?php //echo $fornitoreRagSoc;?>" class="regular-text" id="fornitoreRagSoc" type="text">
        </div> -->
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Settore</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitoreSettore" value="<?php echo $fornitoreSettore;?>" class="regular-text" id="fornitoreSettore" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>P.IVA</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitorePiva" value="<?php echo $fornitorePiva;?>" class="regular-text" id="fornitorePiva" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>CF</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitoreCf" value="<?php echo $fornitoreCf;?>" class="regular-text" id="fornitoreCf" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Codice destinatario</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitoreCodiceDest" value="<?php echo $fornitoreCodiceDest;?>" class="regular-text" id="fornitoreCodiceDest" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>PEC</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitorePec" value="<?php echo $fornitorePec;?>" class="regular-text" id="fornitorePec" type="text">
        </div>
        <p style="margin:0 0 4px 0"><strong>DATI REFERENTE</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Nome del referente</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitoreNomeRef" value="<?php echo $fornitoreNomeRef;?>" class="regular-text" id="fornitoreNomeRef" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Cognome del referente</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitoreCognomeRef" value="<?php echo $fornitoreCognomeRef;?>" class="regular-text" id="fornitoreCognomeRef" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Telefono del referente</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitoreTelRef" value="<?php echo $fornitoreTelRef;?>" class="regular-text" id="fornitoreTelRef" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Email del referente</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitoreEmailRef" value="<?php echo $fornitoreEmailRef;?>" class="regular-text" id="fornitoreEmailRef" type="text">
        </div>
        <p style="margin:0 0 4px 0"><strong>DATI AZIENDALI</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Indirizzo</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitoreIndirizzo" value="<?php echo $fornitoreIndirizzo;?>" class="regular-text" id="fornitoreIndirizzo" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>CAP</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitoreCap" value="<?php echo $fornitoreCap;?>" class="regular-text" id="fornitoreCap" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Città</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitoreCitta" value="<?php echo $fornitoreCitta;?>" class="regular-text" id="fornitoreCitta" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Provincia</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitoreProv" value="<?php echo $fornitoreProv;?>" class="regular-text" id="fornitoreProv" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 4px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Telefoni</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitoreTelefoni" value="<?php echo $fornitoreTelefoni;?>" class="regular-text" id="fornitoreTelefoni" type="text">
        </div>
        <p style="margin:0 0 12px 28%"><em><small>Separare con una virgola; es: 3331234567,3330987654</small></em></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 4px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Emails</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitoreEmails" value="<?php echo $fornitoreEmails;?>" class="regular-text" id="fornitoreEmails" type="text">
        </div>
        <p style="margin:0 0 12px 28%"><em><small>Separare con una virgola; es: nome@dom.est,info@dominio.est</small></em></p>
        <!-- <div style="display:flex;justify-content:start;align-items:center;margin:0 0 4px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>ID dei listini</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitoreListini" value="<?php //echo $fornitoreListini;?>" class="regular-text" id="fornitoreListini" type="text">
        </div>
        <p style="margin:0 0 12px 28%"><em><small>Separare con una virgola; es: 123,456</small></em></p> -->
    </div>
<?php }
  
  function campi_personalizzati_add_custom_boxFORNITORI() {
  
      $screens = array( 
                  'fornitori', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiK',
                  'Inserisci i dati del fornitore', //** B **
                  'campi_personalizzati_inner_custom_box_fornitori',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxFORNITORI' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdataFORNITORI( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_fornitori_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_fornitori_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_fornitori' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'fornitori' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
    
    $fornitoreVisibile_a = sanitize_text_field( $_POST['fornitoreVisibile'] );
    // $fornitoreRagSoc_a = sanitize_text_field( $_POST['fornitoreRagSoc']);
    $fornitoreSettore_a = sanitize_text_field( $_POST['fornitoreSettore']);
    $fornitorePiva_a = sanitize_text_field( $_POST['fornitorePiva']);
    $fornitoreCf_a = sanitize_text_field( $_POST['fornitoreCf']);
    $fornitoreCodiceDest_a = sanitize_text_field( $_POST['fornitoreCodiceDest']);
    $fornitorePec_a = sanitize_text_field( $_POST['fornitorePec']);
    // dati referente
    $fornitoreNomeRef_a = sanitize_text_field( $_POST['fornitoreNomeRef']);
    $fornitoreCognomeRef_a = sanitize_text_field( $_POST['fornitoreCognomeRef']);
    $fornitoreTelRef_a = sanitize_text_field( $_POST['fornitoreTelRef']);
    $fornitoreEmailRef_a = sanitize_text_field( $_POST['fornitoreEmailRef']);
    // dati azienda
    $fornitoreIndirizzo_a = sanitize_text_field( $_POST['fornitoreIndirizzo']);
    $fornitoreCap_a = sanitize_text_field( $_POST['fornitoreCap']);
    $fornitoreCitta_a = sanitize_text_field( $_POST['fornitoreCitta']);
    $fornitoreProv_a = sanitize_text_field( $_POST['fornitoreProv']);
    $fornitoreTelefoni_a = sanitize_text_field( $_POST['fornitoreTelefoni']);
    $fornitoreEmails_a = sanitize_text_field( $_POST['fornitoreEmails']);
    // $fornitoreListini_a = sanitize_text_field( $_POST['fornitoreListini']);
    
    update_post_meta( $post_id, 'fornitoreVisibile', $fornitoreVisibile_a );
    // update_post_meta( $post_id, 'fornitoreRagSoc', $fornitoreRagSoc_a);
    update_post_meta( $post_id, 'fornitoreSettore', $fornitoreSettore_a );
    update_post_meta( $post_id, 'fornitorePiva', $fornitorePiva_a );
    update_post_meta( $post_id, 'fornitoreCf', $fornitoreCf_a );
    update_post_meta( $post_id, 'fornitoreCodiceDest', $fornitoreCodiceDest_a );
    update_post_meta( $post_id, 'fornitorePec', $fornitorePec_a );
    // dati referente
    update_post_meta( $post_id, 'fornitoreNomeRef', $fornitoreNomeRef_a );
    update_post_meta( $post_id, 'fornitoreCognomeRef', $fornitoreCognomeRef_a );
    update_post_meta( $post_id, 'fornitoreTelRef', $fornitoreTelRef_a );
    update_post_meta( $post_id, 'fornitoreEmailRef', $fornitoreEmailRef_a );
    // dati azienda
    update_post_meta( $post_id, 'fornitoreIndirizzo', $fornitoreIndirizzo_a );
    update_post_meta( $post_id, 'fornitoreCap', $fornitoreCap_a );
    update_post_meta( $post_id, 'fornitoreCitta', $fornitoreCitta_a );
    update_post_meta( $post_id, 'fornitoreProv', $fornitoreProv_a );
    update_post_meta( $post_id, 'fornitoreTelefoni', $fornitoreTelefoni_a );
    update_post_meta( $post_id, 'fornitoreEmails', $fornitoreEmails_a );
    // update_post_meta( $post_id, 'fornitoreListini', $fornitoreListini_a );
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataFORNITORI' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: FORNITORI ---------------------------*/

/*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: FUNNEL ----------------*/
 
function campi_personalizzati_inner_custom_box_funnel( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_funnel', 'campi_personalizzati_inner_custom_box_funnel_nonce' );
  
    $funnelVisibile = get_post_meta($post->ID, 'funnelVisibile', true);

    ?>

    <div style="padding:8px;background-color:#efefef">
        <p style="margin:0 0 4px 0"><strong>DATI DEL FUNNEL</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Visibile</strong></p>
            <select id="funnelVisibile" name="funnelVisibile" style="margin:0 0 0 8px">
                <?php if ($funnelVisibile == "si") {
                    echo "<option value='si' selected>Sì</option>";
                    echo "<option value='no'>No</option>";
                } else {
                    echo "<option value='no' selected>No</option>";
                    echo "<option value='si'>Sì</option>";
                } ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Info sui funnel</strong></p>
            <p>I funnel sono insiemi di pipeline. Per creare una pipeline, utilizzare lo strumento <strong>Campagna</strong> e valorizzare solo i dati per pipeline.<br>Molto importante impostare le notifiche.<br>Altri dati essenziali sono le date, gli utenti.<br>
        Al posto dei leads, le pipeline hanno i <strong>Progetti</strong>, che contengono task, utenti e commenti.</p>
        </div>
    </div>
<?php }
  
  function campi_personalizzati_add_custom_boxFUNNEL() {
  
      $screens = array( 
                  'funnel', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiK',
                  'Inserisci i dati del cliente', //** B **
                  'campi_personalizzati_inner_custom_box_funnel',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxFUNNEL' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdataFUNNEL( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_funnel_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_funnel_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_funnel' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'funnel' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
    
    $funnelVisibile_a = sanitize_text_field( $_POST['funnelVisibile'] );
    
    update_post_meta( $post_id, 'funnelVisibile', $funnelVisibile_a );
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataFUNNEL' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: FUNNEL ---------------------------*/

/*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: PROGETTI ----------------*/
 
function campi_personalizzati_inner_custom_box_progetti( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_progetti', 'campi_personalizzati_inner_custom_box_progetti_nonce' );
  
    $progettoVisibile = get_post_meta($post->ID, 'progettoVisibile', true);
    $progettoPipeline = get_post_meta($post->ID, 'progettoPipeline', true);

    ?>

    <div style="padding:8px;background-color:#efefef">
        <p style="margin:0 0 4px 0"><strong>DATI DEL PROGETTO</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Visibile</strong></p>
            <select id="progettoVisibile" name="progettoVisibile" style="margin:0 0 0 8px">
                <?php if ($progettoVisibile == "si") {
                    echo "<option value='si' selected>Sì</option>";
                    echo "<option value='no'>No</option>";
                } else {
                    echo "<option value='no' selected>No</option>";
                    echo "<option value='si'>Sì</option>";
                } ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Pipeline</strong></p>
            <?php
            $the_queryPipeline = new WP_Query( array( 'post_type' => 'campagne' ) );//carico tutte le campagne
            if ( $the_queryPipeline->have_posts() ) {
                echo "<select id='' name='' style=''>";
                echo "<option value=''>Scegli pipeline...</option>";
                while ( $the_queryPipeline->have_posts() ) {
                    $the_queryPipeline->the_post();
                    $pipID = get_the_ID();
                    $pipTit = get_the_title();
                    if ($pipID == $progettoPipeline) {
                        echo "<option value='$progettoPipeline' selected>$pipTit</option>";
                    } else {
                        echo "<option value='$progettoPipeline'>$pipTit</option>";
                    }
                }
                echo "</select>";
            }
            ?>
        </div>
    </div>
<?php }
  
  function campi_personalizzati_add_custom_boxPROGETTI() {
  
      $screens = array( 
                  'progetti', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiK',
                  'Inserisci i dati del cliente', //** B **
                  'campi_personalizzati_inner_custom_box_progetti',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxPROGETTI' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdataPROGETTI( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_progetti_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_progetti_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_progetti' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'progetti' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
    
    $progettoVisibile_a = sanitize_text_field( $_POST['progettoVisibile'] );
    $progettoPipeline_a = sanitize_text_field( $_POST['progettoPipeline'] );
    
    update_post_meta( $post_id, 'progettoVisibile', $progettoVisibile_a );
    update_post_meta( $post_id, 'progettoPipeline', $progettoPipeline_a );
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataPROGETTI' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: PROGETTI ---------------------------*/

/*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: LISTINI ----------------*/
 
function campi_personalizzati_inner_custom_box_listini( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_listini', 'campi_personalizzati_inner_custom_box_listini_nonce' );
  
    $listinoVisibile = get_post_meta($post->ID, 'listinoVisibile', true);
    $listinoFornitoreRif = get_post_meta($post->ID, 'listinoFornitoreRif', true);
    $listinoElencoProd = get_post_meta($post->ID, 'listinoElencoProd', true);
    $listinoElencoProdEuro = get_post_meta($post->ID, 'listinoElencoProdEuro', true);
    $listinoElencoProdCent = get_post_meta($post->ID, 'listinoElencoProdCent', true);

    ?>

    <div style="padding:8px;background-color:#efefef">
        <p style="margin:0 0 4px 0"><strong>DATI DEL LISTINO</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Visibile</strong></p>
            <select id="listinoVisibile" name="listinoVisibile" style="margin:0 0 0 8px">
                <?php if ($listinoVisibile == "si") {
                    echo "<option value='si' selected>Sì</option>";
                    echo "<option value='no'>No</option>";
                } else {
                    echo "<option value='no' selected>No</option>";
                    echo "<option value='si'>Sì</option>";
                } ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Fornitore</strong></p>
            <?php 
            $the_queryFornitori = new WP_Query( array( 'post_type' => 'fornitori', 'post_status' => 'publish', 'meta_key' =>'fornitoreVisibile', 'meta_value' => 'si' ) );//carico tutte le campagne
            if ( $the_queryFornitori->have_posts() ) {
                echo "<select id='listinoFornitoreRif' name='listinoFornitoreRif' style='margin:0 0 0 8px'>";
                echo "<option value='' selected>Scegli...</option>";
                while ( $the_queryFornitori->have_posts() ) {
                    $the_queryFornitori->the_post();
                    $fornitoreNome = get_the_title();
                    $fornitoreId = get_the_ID();
                    if ($listinoFornitoreRif == $fornitoreId) {
                        echo "<option value='$fornitoreId' selected>$fornitoreNome</option>";
                    } else {
                        echo "<option value='$fornitoreId'>$fornitoreNome</option>";
                    }
                }
                echo "</select>";
                // echo $prodListino;
            } ?>
        </div>
        <p style="margin:0 0 4px 0"><strong>PRODOTTI</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco ID prodotti (dividere con virgola, senza spazi. Es.: 345,678)</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="listinoElencoProd" value="<?php echo $listinoElencoProd;?>" class="regular-text" id="listinoElencoProd" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco prezzi EURO (dividere con virgola, senza spazi. Es.: 100,150)</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="listinoElencoProdEuro" value="<?php echo $listinoElencoProdEuro;?>" class="regular-text" id="listinoElencoProdEuro" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco prezzi CENTESIMI (dividere con virgola, senza spazi. Es.: 10,00)</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="listinoElencoProdCent" value="<?php echo $listinoElencoProdCent;?>" class="regular-text" id="listinoElencoProdCent" type="text">
        </div>

    </div>
<?php }
  
  function campi_personalizzati_add_custom_boxLISTINI() {
  
      $screens = array( 
                  'listini', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiK',
                  'Inserisci i dati del cliente', //** B **
                  'campi_personalizzati_inner_custom_box_listini',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxLISTINI' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdataLISTINI( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_listini_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_listini_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_listini' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'listini' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
    
    $listinoVisibile_a = sanitize_text_field( $_POST['listinoVisibile'] );
    $listinoFornitoreRif_a = sanitize_text_field( $_POST['listinoFornitoreRif'] );
    $listinoElencoProd_a = sanitize_text_field( $_POST['listinoElencoProd'] );
    $listinoElencoProdEuro_a = sanitize_text_field( $_POST['listinoElencoProdEuro'] );
    $listinoElencoProdCent_a = sanitize_text_field( $_POST['listinoElencoProdCent'] );
    
    update_post_meta( $post_id, 'listinoVisibile', $listinoVisibile_a );
    update_post_meta( $post_id, 'listinoFornitoreRif', $listinoFornitoreRif_a );
    update_post_meta( $post_id, 'listinoElencoProd', $listinoElencoProd_a );
    update_post_meta( $post_id, 'listinoElencoProdEuro', $listinoElencoProdEuro_a );
    update_post_meta( $post_id, 'listinoElencoProdCent', $listinoElencoProdCent_a );
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataLISTINI' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: LISTINI ---------------------------*/

/*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: TIPOLOGIE ----------------*/
 
function campi_personalizzati_inner_custom_box_tipologie( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_tipologie', 'campi_personalizzati_inner_custom_box_tipologie_nonce' );
  
    $tipologiaVisibile = get_post_meta($post->ID, 'tipologiaVisibile', true);
    $tipologiaKategoriaRif = get_post_meta($post->ID, 'tipologiaKategoriaRif', true);

    ?>

    <div style="padding:8px;background-color:#efefef">
        <p style="margin:0 0 4px 0"><strong>DATI DELLA TIPOLOGIA</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Visibile</strong></p>
            <select id="tipologiaVisibile" name="tipologiaVisibile" style="margin:0 0 0 8px">
                <?php if ($tipologiaVisibile == "si") {
                    echo "<option value='si' selected>Sì</option>";
                    echo "<option value='no'>No</option>";
                } else {
                    echo "<option value='no' selected>No</option>";
                    echo "<option value='si'>Sì</option>";
                } ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Categoria</strong></p>
            <?php 
            $the_queryKateg = new WP_Query( array( 'post_type' => 'kategorie', 'post_status' => 'publish' ) );//carico tutte le campagne
            if ( $the_queryKateg->have_posts() ) {
                echo "<select id='tipologiaKategoriaRif' name='tipologiaKategoriaRif' style='margin:0 0 0 8px'>";
                echo "<option value='' selected>Scegli...</option>";
                while ( $the_queryKateg->have_posts() ) {
                    $the_queryKateg->the_post();
                    $kategTitolo = get_the_title();
                    $kategId = get_the_ID();
                    if ($tipologiaKategoriaRif == $kategId) {
                        echo "<option value='$kategId' selected>$kategTitolo</option>";
                    } else {
                        echo "<option value='$kategId'>$kategTitolo</option>";
                    }
                }
                echo "</select>";
                // echo $prodListino;
            }
            ?>
        </div>
    </div>
<?php }
  
  function campi_personalizzati_add_custom_boxTIPOLOGIE() {
  
      $screens = array( 
                  'tipologie', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiK',
                  'Inserisci i dati del cliente', //** B **
                  'campi_personalizzati_inner_custom_box_tipologie',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxTIPOLOGIE' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdataTIPOLOGIE( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_tipologie_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_tipologie_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_tipologie' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'tipologie' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
    
    $tipologiaVisibile_a = sanitize_text_field( $_POST['tipologiaVisibile'] );
    $tipologiaKategoriaRif_a = sanitize_text_field( $_POST['tipologiaKategoriaRif'] );
    
    update_post_meta( $post_id, 'tipologiaVisibile', $tipologiaVisibile_a );
    update_post_meta( $post_id, 'tipologiaKategoriaRif', $tipologiaKategoriaRif_a );
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataTIPOLOGIE' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: TIPOLOGIE ---------------------------*/

  /*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: IVA ----------------*/
 
function campi_personalizzati_inner_custom_box_iva( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_iva', 'campi_personalizzati_inner_custom_box_iva_nonce' );
  
    $ivaPerc = get_post_meta($post->ID, 'ivaPerc', true);
    $ivaDescr = get_post_meta($post->ID, 'ivaDescr', true);

    ?>

    <div style="padding:8px;background-color:#efefef">
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Percentuale (num. intero)</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 8px 0 8px" name="ivaPerc" value="<?php echo $ivaPerc;?>" class="regular-text" id="ivaPerc" type="number">%
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Descrizione</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="ivaDescr" value="<?php echo $ivaDescr;?>" class="regular-text" id="ivaDescr" type="text">
        </div>
    </div>
<?php }
  
  function campi_personalizzati_add_custom_boxIVA() {
  
      $screens = array( 
                  'iva', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiIVA',
                  'Inserisci i dati di questa tipologia IVA', //** B **
                  'campi_personalizzati_inner_custom_box_iva',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxIVA' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdataIVA( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_iva_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_iva_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_iva' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'iva' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
    
    $ivaPerc_a = sanitize_text_field( $_POST['ivaPerc'] );
    $ivaDescr_a = sanitize_text_field( $_POST['ivaDescr'] );
    
    update_post_meta( $post_id, 'ivaPerc', $ivaPerc_a );
    update_post_meta( $post_id, 'ivaDescr', $ivaDescr_a );
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataIVA' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: IVA ---------------------------*/

  /*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: PRODOTTI ----------------*/
 
function campi_personalizzati_inner_custom_box_prodotti( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_prodotti', 'campi_personalizzati_inner_custom_box_prodotti_nonce' );
  
    // $prodNome = get_post_meta($post->ID, 'prodNome', true);
    $prodDescrizione = get_post_meta($post->ID, 'prodDescrizione', true);
    $prodCodice = get_post_meta($post->ID, 'prodCodice', true);
    $prodEAN = get_post_meta($post->ID, 'prodEAN', true);
    $prodMarca = get_post_meta($post->ID, 'prodMarca', true);
    $prodCategoria = get_post_meta($post->ID, 'prodCategoria', true);
    $prodTipologia = get_post_meta($post->ID, 'prodTipologia', true);
    // $prodListino = get_post_meta($post->ID, 'prodListino', true);
    // $prodListinoArray = explode(",",$prodListino);
    // $prodListinoArrayTot = count($prodListinoArray);
    $prodDisponibile = get_post_meta($post->ID, 'prodDisponibile', true);
    $prodPrezzoInternoEuro = get_post_meta($post->ID, 'prodPrezzoInternoEuro', true);
    $prodPrezzoInternoCent = get_post_meta($post->ID, 'prodPrezzoInternoCent', true);
    $prodIva = get_post_meta($post->ID, 'prodIva', true);
    if (!$prodIva || $prodIva == "") {
        $prodIva = "22";
    }
    // if (!$prodPrezzoInternoEuro || $prodPrezzoInternoEuro=="") {
    //     $prodPrezzoInternoEuro="0";
    // }
    // if ($prodPrezzoInternoCent<10) {
    //     $prodPrezzoInternoCent = $prodPrezzoInternoCent*10;
    // }
    ?>

    <div style="padding:8px;background-color:#efefef">
        <p style="margin:0 0 4px 0"><strong>DATI DEL PRODOTTO</strong></p>
        <!-- <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Nome</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prodNome" value="<?php //echo $prodNome; ?>" class="form-control" id="prodNome" type="text">
        </div> -->
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Descrizione</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prodDescrizione" value="<?php echo $prodDescrizione; ?>" class="form-control" id="prodDescrizione" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Codice</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prodCodice" value="<?php echo $prodCodice; ?>" class="form-control" id="prodCodice" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Codice EAN</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prodEAN" value="<?php echo $prodEAN; ?>" class="form-control" id="prodEAN" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Prezzo</strong><br><span style="font-size:12px;color:#f00"></span></p>
            <input style="width: 100px; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prodPrezzoInternoEuro" value="<?php echo $prodPrezzoInternoEuro; ?>" class="form-control" id="prodPrezzoInternoCent" type="number" placeholder="€">
            <p>,</p>
            <input style="width: 70px; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prodPrezzoInternoCent" value="<?php echo $prodPrezzoInternoCent; ?>" class="form-control" id="prodPrezzoInternoCent" type="number" max="99" placeholder="cent">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>IVA</strong><br><span style="font-size:12px;color:#f00"><em>(modificabile nei preventivi)</em></span></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prodIva" value="<?php echo $prodIva; ?>" class="form-control" id="prodIva" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Brand</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prodMarca" value="<?php echo $prodMarca; ?>" class="form-control" id="prodMarca" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Listini di riferimento <span style="color:#f00">DPRECATO, NON USARE: funzione in fase di eliminazione</span></strong></p>
            <?php 
            $the_queryListini = new WP_Query( array( 'post_type' => 'listini', 'post_status' => 'publish', 'meta_key' =>'listinoVisibile', 'meta_value' => 'si' ) );//carico tutte le campagne
            if ( $the_queryListini->have_posts() ) {
                echo "<select id='prodListinoScegli' name='prodListinoScegli' style='margin:0 0 0 8px'>";
                while ( $the_queryListini->have_posts() ) {
                    $the_queryListini->the_post();
                    $presente =0;
                    $listinoNome = get_the_title();
                    $listinoId = get_the_ID();
                    for ($list=0;$list<$prodListinoArrayTot;$list++) {
                        if ($listinoId==$prodListinoArray[$list]) {
                            $presente =1;
                        }
                    }
                    if ($presente == 0) {
                    //     echo "<option value='$listinoId' selected>$listinoNome</option>";
                    // } else {
                        echo "<option value='$listinoId'>$listinoNome</option>";
                    }
                }
                echo "</select>";
                // echo $prodListino;
            } ?>
            <button type="button" class="button" style="margin:0 8px" onclick="aggiungiListino(this)">Aggiungi</button>
            <button id="salvaListini" type="submit" class="button button-primary button-large" style="margin:0 8px;display:none">Salva</button>
            <p><input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prodListino" value="<?php echo $prodListino; ?>" class="form-control" id="prodListino" type="text"></p>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Categoria</strong></p>
            <?php 
            $the_queryKateg = new WP_Query( array( 'post_type' => 'kategorie', 'post_status' => 'publish' ) );//carico tutte le campagne
            if ( $the_queryKateg->have_posts() ) {
                echo "<select id='prodCategoria' name='prodCategoria' style='margin:0 0 0 8px'>";
                echo "<option value='0' selected>Scegli...</option>";
                while ( $the_queryKateg->have_posts() ) {
                    $the_queryKateg->the_post();
                    $kategTitolo = get_the_title();
                    $kategId = get_the_ID();
                    if ($prodCategoria == $kategId) {
                        echo "<option value='$kategId' selected>$kategTitolo</option>";
                    } else {
                        echo "<option value='$kategId'>$kategTitolo</option>";
                    }
                }
                echo "</select>";
                // echo $prodListino;
            }
            ?>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Tipologia</strong></p>
            <?php 
            // echo "cat: $prodCategoria";
            // if ($prodCategoria && $prodCategoria !="") {   
                // $the_queryTipologie = new WP_Query( array( 'post_type' => 'tipologie', 'post_status' => 'publish', 'meta_key' => 'tipologiaKategoriaRif', 'meta_value' => $prodCategoria ) );//carico tutte le campagne
                $the_queryTipologie = new WP_Query( array( 'post_type' => 'tipologie', 'post_status' => 'publish' ) );//carico tutte le campagne
                if ( $the_queryTipologie->have_posts() ) {
                    echo "<select id='prodTipologia' name='prodTipologia' style='margin:0 0 0 8px'>";
                    echo "<option value='' selected>Scegli...</option>";
                    while ( $the_queryTipologie->have_posts() ) {
                        $the_queryTipologie->the_post();
                        $tipologiaTitolo = get_the_title();
                        $tipologiaId = get_the_ID();
                        if ($prodTipologia == $tipologiaId) {
                            echo "<option value='$tipologiaId' selected>$tipologiaTitolo</option>";
                        } else {
                            echo "<option value='$tipologiaId'>$tipologiaTitolo</option>";
                        }
                    }
                    echo "</select>";
                    // echo $prodListino;
                }
            // } else {
            //     echo "<p style='margin:0 0 0 8px;width:25%'><em>Scegli prima una categoria</em></p>";
            // }
            ?>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Disponibile</strong></p>
            <select id="prodDisponibile" name="prodDisponibile" style="margin:0 0 0 8px">
                <?php if (!$prodDisponibile || $prodDisponibile == "si") {
                    echo "<option value='si' selected>Sì</option>";
                    echo "<option value='no'>No</option>";
                } else {
                    echo "<option value='no' selected>No</option>";
                    echo "<option value='si'>Sì</option>";
                } ?>
            </select>
        </div>
    </div>
<?php }
  
  function campi_personalizzati_add_custom_boxPRODOTTI() {
  
      $screens = array( 
                  'prodotti', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_IVA',
                  'Inserisci i dati del prodotto', //** B **
                  'campi_personalizzati_inner_custom_box_prodotti',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxPRODOTTI' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdataPRODOTTI( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_prodotti_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_prodotti_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_prodotti' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'prodotti' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }

    // $prodNome_a = sanitize_text_field( $_POST['prodNome'] );
    $prodDescrizione_a = sanitize_text_field( $_POST['prodDescrizione'] );
    $prodCodice_a = sanitize_text_field( $_POST['prodCodice'] );
    $prodEAN_a = sanitize_text_field( $_POST['prodEAN'] );
    $prodPrezzoInternoEuro_a = sanitize_text_field( $_POST['prodPrezzoInternoEuro'] );
    $prodPrezzoInternoCent_a = sanitize_text_field( $_POST['prodPrezzoInternoCent'] );
    $prodListino_a = sanitize_text_field( $_POST['prodListino'] );
    $prodCategoria_a = sanitize_text_field( $_POST['prodCategoria'] );
    $prodTipologia_a = sanitize_text_field( $_POST['prodTipologia'] );
    $prodMarca_a = sanitize_text_field( $_POST['prodMarca'] );
    $prodDisponibile_a = sanitize_text_field( $_POST['prodDisponibile'] );
    $prodIva_a = sanitize_text_field( $_POST['prodIva'] );
    
    // update_post_meta( $post_id, 'prodNome', $prodNome_a );
    update_post_meta( $post_id, 'prodDescrizione', $prodDescrizione_a );
    update_post_meta( $post_id, 'prodCodice', $prodCodice_a );
    update_post_meta( $post_id, 'prodEAN', $prodEAN_a );
    update_post_meta( $post_id, 'prodPrezzoInternoEuro', $prodPrezzoInternoEuro_a );
    update_post_meta( $post_id, 'prodPrezzoInternoCent', $prodPrezzoInternoCent_a );
    update_post_meta( $post_id, 'prodListino', $prodListino_a );
    update_post_meta( $post_id, 'prodCategoria', $prodCategoria_a );
    update_post_meta( $post_id, 'prodTipologia', $prodTipologia_a );
    update_post_meta( $post_id, 'prodMarca', $prodMarca_a );
    update_post_meta( $post_id, 'prodDisponibile', $prodDisponibile_a );
    update_post_meta( $post_id, 'prodIva', $prodIva_a );
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataPRODOTTI' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: PRODOTTI ---------------------------*/


  /*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: RISORSE ----------------*/
 
function campi_personalizzati_inner_custom_box_risorse( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_risorse', 'campi_personalizzati_inner_custom_box_risorse_nonce' );
  
    
    $risorsaNome = get_post_meta($post->ID, 'risorsaNome', true);
    $risorsaUser = get_post_meta($post->ID, 'risorsaUser', true);
    $risorsaCognome = get_post_meta($post->ID, 'risorsaCognome', true);
    $risorsaDataNascita = get_post_meta($post->ID, 'risorsaDataNascita', true);
    $risorsaComuneNascita = get_post_meta($post->ID, 'risorsaComuneNascita', true);
    $risorsaProvNascita = get_post_meta($post->ID, 'risorsaProvNascita', true);
    $risorsaCittadinanza = get_post_meta($post->ID, 'risorsaCittadinanza', true);
    $risorsaCF = get_post_meta($post->ID, 'risorsaCF', true);
    $risorsaIndirizzoResidenza = get_post_meta($post->ID, 'risorsaIndirizzoResidenza', true);
    $risorsaComuneResidenza = get_post_meta($post->ID, 'risorsaComuneResidenza', true);
    $risorsaProvResidenza = get_post_meta($post->ID, 'risorsaProvResidenza', true);
    $risorsaCAPResidenza = get_post_meta($post->ID, 'risorsaCAPResidenza', true);
    $risorsaTelefono = get_post_meta($post->ID, 'risorsaTelefono', true);
    $risorsaEmail = get_post_meta($post->ID, 'risorsaEmail', true);
    // $risorsaRagSoc = get_post_meta($post->ID, 'risorsaRagSoc', true);
    // $risorsaDataAssunzione = get_post_meta($post->ID, 'risorsaDataAssunzione', true);
    //sistema rag soc
    $risorsaElencoRagSoc = get_post_meta($post->ID, 'risorsaElencoRagSoc', true);
    $risorsaElencoDateAss = get_post_meta($post->ID, 'risorsaElencoDateAss', true);
    //sistema posizioni
    $risorsaPosizione = get_post_meta($post->ID, 'risorsaPosizione', true);
    $risorsaStoricoPosizioni = get_post_meta($post->ID, 'risorsaStoricoPosizioni', true);
    $risorsaStoricoDatePosizioni = get_post_meta($post->ID, 'risorsaStoricoDatePosizioni', true);
    $risorsaLivello = get_post_meta($post->ID, 'risorsaLivello', true);
    $risorsaDurataContratto = get_post_meta($post->ID, 'risorsaDurataContratto', true);// modalità part-time, 9-18,...
    $risorsaTipoContratto = get_post_meta($post->ID, 'risorsaTipoContratto', true);// elenco Susanna
    $risorsaDataScadenzaContratto = get_post_meta($post->ID, 'risorsaDataScadenzaContratto', true);
    $risorsaOffsetScadenzaContratto = get_post_meta($post->ID, 'risorsaOffsetScadenzaContratto', true);
    $risorsaMensile = get_post_meta($post->ID, 'risorsaMensile', true);
    $risorsaRAL = get_post_meta($post->ID, 'risorsaRAL', true);
    $risorsaStato = get_post_meta($post->ID, 'risorsaStato', true);
    $risorsaAlert = get_post_meta($post->ID, 'risorsaAlert', true);
    $risorsaResp = get_post_meta($post->ID, 'risorsaResp', true);


    if (!$risorsaStato || $risorsaStato!="") {
        $risorsaStato = "Assunto";
    }
    ?>

    <div style="padding:8px;background-color:#efefef">
        <p style="margin:0 0 4px 0"><strong>DATI DI QUESTA RISORSA</strong></p>
        <p style="margin:0 0 4px 0"><strong>Anagrafica</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Nome</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaNome" value="<?php echo $risorsaNome; ?>" id="risorsaNome" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>User collegato (inserisci l'id di un utente con ruolo "agente" o "storemanager")</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaUser" value="<?php echo $risorsaUser; ?>" id="risorsaUser" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Cognome</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaCognome" value="<?php echo $risorsaCognome; ?>" id="risorsaCognome" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data di nascita</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaDataNascita" value="<?php echo $risorsaDataNascita; ?>" id="risorsaDataNascita" type="date">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Comune di nascita</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaComuneNascita" value="<?php echo $risorsaComuneNascita; ?>" id="risorsaComuneNascita" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Provincia di nascita</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaProvNascita" value="<?php echo $risorsaProvNascita; ?>" id="risorsaProvNascita" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Cittadinanza</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaCittadinanza" value="<?php echo $risorsaCittadinanza; ?>" id="risorsaCittadinanza" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>CF</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaCF" value="<?php echo $risorsaCF; ?>" id="risorsaCF" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Indirizzo di residenza</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaIndirizzoResidenza" value="<?php echo $risorsaIndirizzoResidenza; ?>" id="risorsaIndirizzoResidenza" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Comune di residenza</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaComuneResidenza" value="<?php echo $risorsaComuneResidenza; ?>" id="risorsaComuneResidenza" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Provincia di residenza</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaProvResidenza" value="<?php echo $risorsaProvResidenza; ?>" id="risorsaProvResidenza" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>CAP di residenza</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaCAPResidenza" value="<?php echo $risorsaCAPResidenza; ?>" id="risorsaCAPResidenza" type="number" maxlength="5" minlength="5">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Telefono</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaTelefono" value="<?php echo $risorsaTelefono; ?>" id="risorsaTelefono" type="number">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Email</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaEmail" value="<?php echo $risorsaEmail; ?>" id="risorsaEmail" type="email">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Responsabile (opz.)</strong></p>
            <select name="risorsaResp" id="risorsaResp" class="form-select">
                <option value='0'>Scegli il responsabile...</option>
                <?php
                $elencoResp = get_users(array('role' => 'salesmanager'));
                foreach ($elencoResp as $resp) {
                    if ($resp->ID==$risorsaResp) {
                        echo "<option value='".$resp->ID."' selected>".$resp->display_name."</option>";
                    } else {
                        echo "<option value='".$resp->ID."'>".$resp->display_name."</option>";
                    }
                } ?>
            </select>
        </div>
        <p style="margin:0 0 4px 0"><strong>Amministrativa</strong></p>

        <!-- <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%;color:#f000"><strong>Ragione Sociale CANC</strong></p>
            <?php 
            // $the_queryEmitt = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish'));
            // if ( $the_queryEmitt->have_posts() ) {
            //     echo "<select id='risorsaRagSoc' name='risorsaRagSoc' style='margin:0 0 0 8px;'>";
            //     echo "<option value=''>Scegli...</option>";
            //     while ( $the_queryEmitt->have_posts() ) {
            //         $the_queryEmitt->the_post();
            //         //cliente privato o referente
            //         $emittId = get_the_ID();
            //         $emittNome = get_post_meta($emittId, 'emittNome', true);
            //         if ($emittId == $risorsaRagSoc) {
            //             echo "<option value='$emittId' selected>$emittNome ($emittId)</option>";
            //         } else {
            //             echo "<option value='$emittId'>$emittNome ($emittId)</option>";
            //         }
            //     }
            //     echo "</select>";
            // } else {
            //     echo "Non ci sono società emittenti";
            // }
            // wp_reset_postdata();
            ?>
        </div> -->
        <!-- <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%;color:#f00"><strong>Data assunzione CANC</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaDataAssunzione" value="<?php //echo $risorsaDataAssunzione; ?>" id="risorsaDataAssunzione" type="date">
        </div> -->
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco Ragioni Sociali</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaElencoRagSoc" value="<?php echo $risorsaElencoRagSoc; ?>" id="risorsaElencoRagSoc" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco Date Assunzioni Ragioni Sociali</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaElencoDateAss" value="<?php echo $risorsaElencoDateAss; ?>" id="risorsaElencoDateAss" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Posizione attuale</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaPosizione" value="<?php echo $risorsaPosizione; ?>" id="risorsaPosizione" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Storico posizioni</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaStoricoPosizioni" value="<?php echo $risorsaStoricoPosizioni; ?>" id="risorsaStoricoPosizioni" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Storico date posizioni</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaStoricoDatePosizioni" value="<?php echo $risorsaStoricoDatePosizioni; ?>" id="risorsaStoricoDatePosizioni" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Livello</strong></p>
            <select name="risorsaLivello" id="risorsaLivello">
                <option>Scegli...</option>
            <?php 
            $livelloArray = array("D2","D1","C2","C1","A2","A1","Quadro","nessuno");
            foreach ($livelloArray as $livello) {
                if ($risorsaLivello==$livello) {
                    echo "<option value='$livello' selected>$livello</option>";
                } else {
                    echo "<option value='$livello'>$livello</option>";
                }
            }
            ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Durata contratto</strong></p>
            <input type="number" name="risorsaDurataContratto" id="risorsaDurataContratto" class='form-control' value='<?php echo $risorsaDurataContratto;?>'>
            <p style="margin:0 0 0 8px;">mesi (0 = indeterminato)</p>
            <!-- <select name="risorsaDurataContratto" id="risorsaDurataContratto" class=''>
                <option>Scegli...</option>
            <?php 
            // $scadArray = array("1 mese","2 mesi","3 mesi","6 mesi","9 mesi","12 mesi","18 mesi","24 mesi","30 mesi","36 mesi","indeterminato");
            // foreach ($scadArray as $scad) {
            //     if ($risorsaDurataContratto==$scad) {
            //         echo "<option value='$scad' selected>$scad</option>";
            //     } else {
            //         echo "<option value='$scad'>$scad</option>";
            //     }
            // }
            ?>
            </select> -->
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Tipo contratto</strong></p>
            <?php
            // $risorsaTipoContrattoArray = array("Co.co.co", "P.iva", "Determinato", "Indeterminato", "Apprendistato", "Stage");
            $risorsaTipoContrattoArray = array("Part time 25","Part time 40","Part time 50","Part time 75","Full time","Co.Co.Co.","Co.Co.Pro.","Ritenuta d'acconto","Consulenza","Stage","Apprendistato","Partita IVA");
            echo "<select id='risorsaTipoContratto' name='risorsaTipoContratto'>";
            echo "<option>Scegli...</option>";
            foreach ($risorsaTipoContrattoArray as $tipoContratto) {
                if ($tipoContratto == $risorsaTipoContratto) {
                    echo "<option value='$tipoContratto' selected>$tipoContratto</option>";
                } else {
                    echo "<option value='$tipoContratto'>$tipoContratto</option>";
                }
            }
            echo "</select>";
            ?>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data scadenza contratto</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaDataScadenzaContratto" value="<?php echo $risorsaDataScadenzaContratto; ?>" id="risorsaDataScadenzaContratto" type="date">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Quanti giorni prima della scadenza va visualizzato l'alert?</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaOffsetScadenzaContratto" value="<?php echo $risorsaOffsetScadenzaContratto; ?>" id="risorsaOffsetScadenzaContratto" type="number">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Stipendio mensile lordo (usare . per i decimali. Es: 2345.90)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaMensile" value="<?php echo $risorsaMensile; ?>" id="risorsaMensile" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>RAL</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="risorsaRAL" value="<?php echo $risorsaRAL; ?>" id="risorsaRAL" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Stato</strong></p>
            <?php
            $risorsaStatoArray = array("Assunto","Licenziato","Dimesso");
            echo "<select id='risorsaStato' name='risorsaStato'>";
            echo "<option>Scegli...</option>";
            foreach ($risorsaStatoArray as $stato) {
                if ($stato == $risorsaStato) {
                    echo "<option value='$stato' selected>$stato</option>";
                } else {
                    echo "<option value='$stato'>$stato</option>";
                }
            }
            echo "</select>";
            ?>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Alert</strong></p>
            <input type="text" name="risorsaAlert" id="risorsaAlert" value="<?php echo $risorsaAlert; ?>">
            <?php
            // $risorsaAlertArray = array("Si","No");
            // echo "<select id='risorsaAlert' name='risorsaAlert'>";
            // echo "<option>Scegli...</option>";
        ?>
        </div>
        <?php
            // foreach ($risorsaAlertArray as $alert) {
            //     if ($alert == $risorsaAlert) {
            //         echo "<option value='$alert' selected>$alert</option>";
            //     } else {
            //         echo "<option value='$alert'>$alert</option>";
            //     }
            // }
            // echo "</select>";
        ?>
    </div>
<?php }
  
  function campi_personalizzati_add_custom_boxRISORSE() {
  
      $screens = array( 
                  'risorse', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiR',
                  'Inserisci i dati della risorsa', //** B **
                  'campi_personalizzati_inner_custom_box_risorse',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxRISORSE' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdataRISORSE( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_risorse_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_risorse_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_risorse' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'risorse' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
    
    $risorsaNome_a = sanitize_text_field( $_POST['risorsaNome'] );
    $risorsaUser_a = sanitize_text_field( $_POST['risorsaUser'] );
    $risorsaCognome_a = sanitize_text_field( $_POST['risorsaCognome'] );
    $risorsaDataNascita_a = sanitize_text_field( $_POST['risorsaDataNascita'] );
    $risorsaComuneNascita_a = sanitize_text_field( $_POST['risorsaComuneNascita'] );
    $risorsaProvNascita_a = sanitize_text_field( $_POST['risorsaProvNascita'] );
    $risorsaCittadinanza_a = sanitize_text_field( $_POST['risorsaCittadinanza'] );
    $risorsaCF_a = sanitize_text_field( $_POST['risorsaCF'] );
    $risorsaIndirizzoResidenza_a = sanitize_text_field( $_POST['risorsaIndirizzoResidenza'] );
    $risorsaComuneResidenza_a = sanitize_text_field( $_POST['risorsaComuneResidenza'] );
    $risorsaProvResidenza_a = sanitize_text_field( $_POST['risorsaProvResidenza'] );
    $risorsaCAPResidenza_a = sanitize_text_field( $_POST['risorsaCAPResidenza'] );
    $risorsaTelefono_a = sanitize_text_field( $_POST['risorsaTelefono'] );
    $risorsaEmail_a = sanitize_text_field( $_POST['risorsaEmail'] );
    $risorsaResp_a = sanitize_text_field( $_POST['risorsaResp'] );
    // $risorsaRagSoc_a = sanitize_text_field( $_POST['risorsaRagSoc'] );
    // $risorsaDataAssunzione_a = sanitize_text_field( $_POST['risorsaDataAssunzione'] );
    $risorsaElencoRagSoc_a = sanitize_text_field( $_POST['risorsaElencoRagSoc'] );
    $risorsaElencoDateAss_a = sanitize_text_field( $_POST['risorsaElencoDateAss'] );
    $risorsaPosizione_a = sanitize_text_field( $_POST['risorsaPosizione'] );
    $risorsaStoricoPosizioni_a = sanitize_text_field( $_POST['risorsaStoricoPosizioni'] );
    $risorsaStoricoDatePosizioni_a = sanitize_text_field( $_POST['risorsaStoricoDatePosizioni'] );
    $risorsaLivello_a = sanitize_text_field( $_POST['risorsaLivello'] );
    $risorsaTipoContratto_a = sanitize_text_field( $_POST['risorsaTipoContratto'] );
    $risorsaDurataContratto_a = sanitize_text_field( $_POST['risorsaDurataContratto'] );
    $risorsaDataScadenzaContratto_a = sanitize_text_field( $_POST['risorsaDataScadenzaContratto'] );
    $risorsaOffsetScadenzaContratto_a = sanitize_text_field( $_POST['risorsaOffsetScadenzaContratto'] );
    $risorsaMensile_a = sanitize_text_field( $_POST['risorsaMensile'] );
    $risorsaRAL_a = sanitize_text_field( $_POST['risorsaRAL'] );
    $risorsaStato_a = sanitize_text_field( $_POST['risorsaStato'] );
    $risorsaAlert_a = sanitize_text_field( $_POST['risorsaAlert'] );
    
    update_post_meta( $post_id, 'risorsaNome', $risorsaNome_a );
    update_post_meta( $post_id, 'risorsaUser', $risorsaUser_a );
    update_post_meta( $post_id, 'risorsaCognome', $risorsaCognome_a );
    update_post_meta( $post_id, 'risorsaDataNascita', $risorsaDataNascita_a );
    update_post_meta( $post_id, 'risorsaComuneNascita', $risorsaComuneNascita_a );
    update_post_meta( $post_id, 'risorsaProvNascita', $risorsaProvNascita_a );
    update_post_meta( $post_id, 'risorsaCittadinanza', $risorsaCittadinanza_a );
    update_post_meta( $post_id, 'risorsaCF', $risorsaCF_a );
    update_post_meta( $post_id, 'risorsaIndirizzoResidenza', $risorsaIndirizzoResidenza_a );
    update_post_meta( $post_id, 'risorsaComuneResidenza', $risorsaComuneResidenza_a );
    update_post_meta( $post_id, 'risorsaProvResidenza', $risorsaProvResidenza_a );
    update_post_meta( $post_id, 'risorsaCAPResidenza', $risorsaCAPResidenza_a );
    update_post_meta( $post_id, 'risorsaTelefono', $risorsaTelefono_a );
    update_post_meta( $post_id, 'risorsaEmail', $risorsaEmail_a );
    update_post_meta( $post_id, 'risorsaResp', $risorsaResp_a );
    // update_post_meta( $post_id, 'risorsaRagSoc', $risorsaRagSoc_a );
    // update_post_meta( $post_id, 'risorsaDataAssunzione', $risorsaDataAssunzione_a );
    update_post_meta( $post_id, 'risorsaElencoRagSoc', $risorsaElencoRagSoc_a );
    update_post_meta( $post_id, 'risorsaElencoDateAss', $risorsaElencoDateAss_a );
    update_post_meta( $post_id, 'risorsaPosizione', $risorsaPosizione_a );
    update_post_meta( $post_id, 'risorsaStoricoDatePosizioni', $risorsaStoricoDatePosizioni_a );
    update_post_meta( $post_id, 'risorsaStoricoPosizioni', $risorsaStoricoPosizioni_a );
    update_post_meta( $post_id, 'risorsaLivello', $risorsaLivello_a );
    update_post_meta( $post_id, 'risorsaTipoContratto', $risorsaTipoContratto_a );
    update_post_meta( $post_id, 'risorsaDurataContratto', $risorsaDurataContratto_a );
    update_post_meta( $post_id, 'risorsaDataScadenzaContratto', $risorsaDataScadenzaContratto_a );
    update_post_meta( $post_id, 'risorsaOffsetScadenzaContratto', $risorsaOffsetScadenzaContratto_a );
    update_post_meta( $post_id, 'risorsaMensile', $risorsaMensile_a );
    update_post_meta( $post_id, 'risorsaRAL', $risorsaRAL_a );
    update_post_meta( $post_id, 'risorsaStato', $risorsaStato_a );
    update_post_meta( $post_id, 'risorsaAlert', $risorsaAlert_a );
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataRISORSE' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: RISORSE ---------------------------*/

/*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: SOCIAL SPECIALIST ----------------*/

function campi_personalizzati_inner_custom_box_social_specialist( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_social_specialist', 'campi_personalizzati_inner_custom_box_social_specialist_nonce' );

    $socSpecIdRisorsa   = get_post_meta( $post->ID, 'socSpecIdRisorsa', true );
    $socSpecBrand       = get_post_meta( $post->ID, 'socSpecBrand', true );
    $socSpecMeseAnno    = get_post_meta( $post->ID, 'socSpecMeseAnno', true );
    $socSpecVideoIst    = get_post_meta( $post->ID, 'socSpecVideoIst', true );
    $socSpecVideoCre    = get_post_meta( $post->ID, 'socSpecVideoCre', true );
    $socSpecLike        = get_post_meta( $post->ID, 'socSpecLike', true );
    $socSpecCommenti    = get_post_meta( $post->ID, 'socSpecCommenti', true );
    $socSpecView        = get_post_meta( $post->ID, 'socSpecView', true );
    $socSpecRisultati   = get_post_meta( $post->ID, 'socSpecRisultati', true );
    ?>
    <div style="padding:8px;background-color:#efefef">
        <p style="margin:0 0 4px 0"><strong>DATI DEL SOCIAL SPECIALIST</strong></p>
        <p style="margin:0 0 12px 0;font-size:12px;color:#555">Tutti i campi sotto (eccetto ID Risorsa) accettano valori separati da virgola: lo stesso indice in campi diversi forma una riga della matrice (es. il 2° valore di Mese Anno corrisponde al 2° di Video Ist 3).</p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>ID Risorsa</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="socSpecIdRisorsa" value="<?php echo esc_attr( $socSpecIdRisorsa ); ?>" id="socSpecIdRisorsa" type="number" min="1" step="1" placeholder="ID numerico della risorsa collegata">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Brand</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="socSpecBrand" value="<?php echo esc_attr( $socSpecBrand ); ?>" id="socSpecBrand" type="text" placeholder="Brand della risorsa">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Mese Anno</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="socSpecMeseAnno" value="<?php echo esc_attr( $socSpecMeseAnno ); ?>" id="socSpecMeseAnno" type="text" placeholder="MMAAAA separati da virgola (es. 012026, 022026, 032026 = gen-feb-mar 2026)">
        </div>
        <p style="margin:12px 0 4px 0"><strong>Video Istituzionali</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Video Ist (0-5)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="socSpecVideoIst" value="<?php echo esc_attr( $socSpecVideoIst ); ?>" id="socSpecVideoIst" type="text" placeholder="0-5 per mese, separati da virgola (es. 2,3,1,4)">
        </div>
        <p style="margin:12px 0 4px 0"><strong>Video Creativi</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Video Cre (0-5)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="socSpecVideoCre" value="<?php echo esc_attr( $socSpecVideoCre ); ?>" id="socSpecVideoCre" type="text" placeholder="0-5 per mese, separati da virgola (es. 1,2,0,3)">
        </div>
        <p style="margin:12px 0 4px 0"><strong>Metriche</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Like</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="socSpecLike" value="<?php echo esc_attr( $socSpecLike ); ?>" id="socSpecLike" type="text" placeholder="val1, val2, val3...">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Commenti</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="socSpecCommenti" value="<?php echo esc_attr( $socSpecCommenti ); ?>" id="socSpecCommenti" type="text" placeholder="val1, val2, val3...">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>View</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="socSpecView" value="<?php echo esc_attr( $socSpecView ); ?>" id="socSpecView" type="text" placeholder="val1, val2, val3...">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Risultati</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="socSpecRisultati" value="<?php echo esc_attr( $socSpecRisultati ); ?>" id="socSpecRisultati" type="text" placeholder="val1, val2, val3...">
        </div>
    </div>
<?php
}

function campi_personalizzati_add_custom_box_social_specialist() {
    add_meta_box(
        'meta-box-campi_personalizzati_social_specialist',
        'Inserisci i dati Social Specialist',
        'campi_personalizzati_inner_custom_box_social_specialist',
        'social-specialist',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_box_social_specialist' );

function campi_personalizzati_save_postdata_social_specialist( $post_id ) {
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_social_specialist_nonce'] ) )
        return $post_id;
    $nonce = $_POST['campi_personalizzati_inner_custom_box_social_specialist_nonce'];
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_social_specialist' ) )
        return $post_id;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
        return $post_id;
    if ( 'social-specialist' == ( isset( $_POST['post_type'] ) ? $_POST['post_type'] : '' ) ) {
        if ( ! current_user_can( 'edit_page', $post_id ) )
            return $post_id;
    } else {
        if ( ! current_user_can( 'edit_post', $post_id ) )
            return $post_id;
    }
    if ( isset( $_POST['socSpecIdRisorsa'] ) ) {
        update_post_meta( $post_id, 'socSpecIdRisorsa', (string) absint( $_POST['socSpecIdRisorsa'] ) );
    }
    $meta_keys = array(
        'socSpecBrand',
        'socSpecMeseAnno',
        'socSpecVideoIst', 'socSpecVideoCre',
        'socSpecLike', 'socSpecCommenti', 'socSpecView', 'socSpecRisultati'
    );
    foreach ( $meta_keys as $key ) {
        if ( isset( $_POST[ $key ] ) ) {
            update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
        }
    }
}
add_action( 'save_post', 'campi_personalizzati_save_postdata_social_specialist' );

/*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: SOCIAL SPECIALIST ---------------------------*/

/*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: GRUPPI ----------------*/
 
function campi_personalizzati_inner_custom_box_GRUPPI( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_GRUPPI', 'campi_personalizzati_inner_custom_box_GRUPPI_nonce' );
  
    $gruppoElencoUser = get_post_meta($post->ID, 'gruppoElencoUser', true);
    $gruppoRespUser = get_post_meta($post->ID, 'gruppoRespUser', true);
    ?>

    <div style="padding:8px;background-color:#efefef">
        <p style="margin:0 0 4px 0"><strong>DATI DEL GRUPPO</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco ID dei partecipanti al gruppo (id1,od2,id3,...)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="gruppoElencoUser" value="<?php echo $gruppoElencoUser; ?>" id="gruppoElencoUser" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>ID utente responsabile del gruppo</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="gruppoRespUser" value="<?php echo $gruppoRespUser; ?>" id="gruppoRespUser" type="text">
        </div>
    </div>
<?php }
  
  function campi_personalizzati_add_custom_boxGRUPPI() {
  
      $screens = array( 
                  'gruppi', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiG',
                  'Inserisci i dati del gruppo', //** B **
                  'campi_personalizzati_inner_custom_box_GRUPPI',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxGRUPPI' );

  function campi_personalizzati_save_postdataGRUPPI( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_GRUPPI_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_GRUPPI_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_GRUPPI' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'gruppi' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
    
    $gruppoElencoUser_a = sanitize_text_field( $_POST['gruppoElencoUser'] );
    $gruppoRespUser_a = sanitize_text_field( $_POST['gruppoRespUser'] );
    
    update_post_meta( $post_id, 'gruppoElencoUser', $gruppoElencoUser_a );
    update_post_meta( $post_id, 'gruppoRespUser', $gruppoRespUser_a );
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataGRUPPI' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: GRUPPI ---------------------------*/

  /*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: FORMAZIONE ----------------*/
 
function campi_personalizzati_inner_custom_box_FORMAZIONE( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_FORMAZIONE', 'campi_personalizzati_inner_custom_box_FORMAZIONE_nonce' );
  
    $formazIdCli = get_post_meta($post->ID, 'formazIdCli', true);
    $formazElencoCollaboratori = get_post_meta($post->ID, 'formazElencoCollaboratori', true);
    //PACCHETTI
    $formazElencoNomePack = get_post_meta($post->ID, 'formazElencoNomePack', true);
    $formazElencoSecPack = get_post_meta($post->ID, 'formazElencoSecPack', true);
    $formazElencoErogatoPack = get_post_meta($post->ID, 'formazElencoErogatoPack', true);
    $formazElencoScadPack = get_post_meta($post->ID, 'formazElencoScadPack', true);
    //SESSIONI
    $formazSessElencoIdColl = get_post_meta($post->ID, 'formazSessElencoIdColl', true);
    $formazSessElencoNomiPack = get_post_meta($post->ID, 'formazSessElencoNomiPack', true);
    $formazSessElencoDataOraInizio = get_post_meta($post->ID, 'formazSessElencoDataOraInizio', true);
    $formazSessElencoSecCons = get_post_meta($post->ID, 'formazSessElencoSecCons', true);
    //LINK
    $formazLinkNome = get_post_meta($post->ID, 'formazLinkNome', true);
    $formazURLNome = get_post_meta($post->ID, 'formazURLNome', true);

    ?>

    <div style="padding:8px;background-color:#efefef">
        <p style="margin:0 0 4px 0"><strong>DATI</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>ID cliente</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="formazIdCli" value="<?php echo $formazIdCli; ?>" id="formazIdCli" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco ID dei collaboratori abilitati</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="formazElencoCollaboratori" value="<?php echo $formazElencoCollaboratori; ?>" id="formazElencoCollaboratori" type="text">
        </div>
        <p style="margin:0 0 4px 0"><strong>PACCHETTI</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Nomi</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="formazElencoNomePack" value="<?php echo $formazElencoNomePack; ?>" id="formazElencoNomePack" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Minuti totali</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="formazElencoSecPack" value="<?php echo $formazElencoSecPack; ?>" id="formazElencoSecPack" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Minuti erogati</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="formazElencoErogatoPack" value="<?php echo $formazElencoErogatoPack; ?>" id="formazElencoErogatoPack" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Scadenza</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="formazElencoScadPack" value="<?php echo $formazElencoScadPack; ?>" id="formazElencoScadPack" type="text">
        </div>
        <p style="margin:0 0 4px 0"><strong>SESSIONI</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Collaboratori</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="formazSessElencoIdColl" value="<?php echo $formazSessElencoIdColl; ?>" id="formazSessElencoIdColl" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Pacchetti</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="formazSessElencoNomiPack" value="<?php echo $formazSessElencoNomiPack; ?>" id="formazSessElencoNomiPack" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data e ora inizio</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="formazSessElencoDataOraInizio" value="<?php echo $formazSessElencoDataOraInizio; ?>" id="formazSessElencoDataOraInizio" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Durata</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="formazSessElencoSecCons" value="<?php echo $formazSessElencoSecCons; ?>" id="formazSessElencoSecCons" type="text">
        </div>
        <p style="margin:0 0 4px 0"><strong>LINK</strong></p>
            <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
                <p style="margin:0 0 0 8px;width:25%"><strong>Elenco nomi link</strong></p>
                <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="formazLinkNome" value="<?php echo $formazLinkNome; ?>" id="formazLinkNome" type="text">
            </div>
            <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
                <p style="margin:0 0 0 8px;width:25%"><strong>Elenco URL link</strong></p>
                <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="formazURLNome" value="<?php echo $formazURLNome; ?>" id="formazURLNome" type="text">
            </div>
    </div>
<?php }
  
  function campi_personalizzati_add_custom_boxFORMAZIONE() {
  
      $screens = array( 
                  'formazione', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiG',
                  'Inserisci i dati della istanza di formazione', //** B **
                  'campi_personalizzati_inner_custom_box_FORMAZIONE',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxFORMAZIONE' );

  function campi_personalizzati_save_postdataFORMAZIONE( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_FORMAZIONE_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_FORMAZIONE_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_FORMAZIONE' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'formazione' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
    
    $formazIdCli_a = sanitize_text_field( $_POST['formazIdCli'] );
    $formazElencoCollaboratori_a = sanitize_text_field( $_POST['formazElencoCollaboratori'] );
    $formazElencoNomePack_a = sanitize_text_field( $_POST['formazElencoNomePack'] );
    $formazElencoSecPack_a = sanitize_text_field( $_POST['formazElencoSecPack'] );
    $formazElencoErogatoPack_a = sanitize_text_field( $_POST['formazElencoErogatoPack'] );
    $formazElencoScadPack_a = sanitize_text_field( $_POST['formazElencoScadPack'] );
    $formazSessElencoIdColl_a = sanitize_text_field( $_POST['formazSessElencoIdColl'] );
    $formazSessElencoNomiPack_a = sanitize_text_field( $_POST['formazSessElencoNomiPack'] );
    $formazSessElencoDataOraInizio_a = sanitize_text_field( $_POST['formazSessElencoDataOraInizio'] );
    $formazSessElencoSecCons_a = sanitize_text_field( $_POST['formazSessElencoSecCons'] );
    $formazLinkNome_a = sanitize_text_field( $_POST['formazLinkNome'] );
    $formazURLNome_a = sanitize_text_field( $_POST['formazURLNome'] );
    update_post_meta( $post_id, 'formazIdCli', $formazIdCli_a );
    update_post_meta( $post_id, 'formazElencoCollaboratori', $formazElencoCollaboratori_a );
    update_post_meta( $post_id, 'formazElencoNomePack', $formazElencoNomePack_a );
    update_post_meta( $post_id, 'formazElencoSecPack', $formazElencoSecPack_a );
    update_post_meta( $post_id, 'formazElencoErogatoPack', $formazElencoErogatoPack_a );
    update_post_meta( $post_id, 'formazElencoScadPack', $formazElencoScadPack_a );
    update_post_meta( $post_id, 'formazSessElencoIdColl', $formazSessElencoIdColl_a );
    update_post_meta( $post_id, 'formazSessElencoNomiPack', $formazSessElencoNomiPack_a );
    update_post_meta( $post_id, 'formazSessElencoDataOraInizio', $formazSessElencoDataOraInizio_a );
    update_post_meta( $post_id, 'formazSessElencoSecCons', $formazSessElencoSecCons_a );
    update_post_meta( $post_id, 'formazLinkNome', $formazLinkNome_a );
    update_post_meta( $post_id, 'formazURLNome', $formazURLNome_a );
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataFORMAZIONE' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: FORMAZIONE ---------------------------*/

/*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: CORSISTI ----------------*/
 
function campi_personalizzati_inner_custom_box_CORSISTI( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_CORSISTI', 'campi_personalizzati_inner_custom_box_CORSISTI_nonce' );
  
    $corsistaNome = get_post_meta($post->ID, 'corsistaNome', true);
    $corsistaCognome = get_post_meta($post->ID, 'corsistaCognome', true);
    $corsistaEmail = get_post_meta($post->ID, 'corsistaEmail', true);
    $corsistaTelefono = get_post_meta($post->ID, 'corsistaTelefono', true);
    $corsistaKli = get_post_meta($post->ID, 'corsistaKli', true);
    $corsistaElencoIDCorsi = get_post_meta($post->ID, 'corsistaElencoIDCorsi', true);
    $corsistaElencoVoti = get_post_meta($post->ID, 'corsistaElencoVoti', true);
    
    // le note per ogni corso si trovano nel post content e vengono indicate con un tag <p> con id notCorso_idCorso
    

    ?>

    <div style="padding:8px;background-color:#efefef">
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Nome</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="corsistaNome" value="<?php echo $corsistaNome; ?>" id="corsistaNome" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Cognome</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="corsistaCognome" value="<?php echo $corsistaCognome; ?>" id="corsistaCognome" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Email</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="corsistaEmail" value="<?php echo $corsistaEmail; ?>" id="corsistaEmail" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Telefono</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="corsistaTelefono" value="<?php echo $corsistaTelefono; ?>" id="corsistaTelefono" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Cliente</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="corsistaKli" value="<?php echo $corsistaKli; ?>" id="corsistaKli" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco ID corsi</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="corsistaElencoIDCorsi" value="<?php echo $corsistaElencoIDCorsi; ?>" id="corsistaElencoIDCorsi" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco voti</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="corsistaElencoVoti" value="<?php echo $corsistaElencoVoti; ?>" id="corsistaElencoVoti" type="text">
        </div>
        
    </div>
<?php }
  
  function campi_personalizzati_add_custom_boxCORSISTI() {
  
      $screens = array( 
                  'corsisti', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiG',
                  'Inserisci i dati del corsista', //** B **
                  'campi_personalizzati_inner_custom_box_CORSISTI',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxCORSISTI' );

  function campi_personalizzati_save_postdataCORSISTI( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_CORSISTI_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_CORSISTI_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_CORSISTI' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'corsisti' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
    

    $corsistaNome_a = sanitize_text_field( $_POST['corsistaNome'] );
    $corsistaCognome_a = sanitize_text_field( $_POST['corsistaCognome'] );
    $corsistaEmail_a = sanitize_text_field( $_POST['corsistaEmail'] );
    $corsistaTelefono_a = sanitize_text_field( $_POST['corsistaTelefono'] );
    $corsistaKli_a = sanitize_text_field( $_POST['corsistaKli'] );
    $corsistaElencoIDCorsi_a = sanitize_text_field( $_POST['corsistaElencoIDCorsi'] );
    $corsistaElencoVoti_a = sanitize_text_field( $_POST['corsistaElencoVoti'] );

    update_post_meta( $post_id, 'corsistaNome', $corsistaNome_a );
    update_post_meta( $post_id, 'corsistaCognome', $corsistaCognome_a );
    update_post_meta( $post_id, 'corsistaEmail', $corsistaEmail_a );
    update_post_meta( $post_id, 'corsistaTelefono', $corsistaTelefono_a );
    update_post_meta( $post_id, 'corsistaKli', $corsistaKli_a );
    update_post_meta( $post_id, 'corsistaElencoIDCorsi', $corsistaElencoIDCorsi_a );
    update_post_meta( $post_id, 'corsistaElencoVoti', $corsistaElencoVoti_a );
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataCORSISTI' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: CORSISTI ---------------------------*/
/*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: MOVIMENTI ----------------*/
 
function campi_personalizzati_inner_custom_box_MOVIMENTI( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_MOVIMENTI', 'campi_personalizzati_inner_custom_box_MOVIMENTI_nonce' );
  
    $movDataInserimento = get_post_meta($post->ID, 'movDataInserimento', true);    
    $movDataFlusso = get_post_meta($post->ID, 'movDataFlusso', true);
    $movRagSoc = get_post_meta($post->ID, 'movRagSoc', true);
    $movTipo = get_post_meta($post->ID, 'movTipo', true);    
    $movCore = get_post_meta($post->ID, 'movCore', true);    
    $movCausale = get_post_meta($post->ID, 'movCausale', true);    
    $movDestinatario = get_post_meta($post->ID, 'movDestinatario', true);
    $movDestinatarioTipo = get_post_meta($post->ID, 'movDestinatarioTipo', true);
    $movStato = get_post_meta($post->ID, 'movStato', true);    
    $movTag = get_post_meta($post->ID, 'movTag', true);    
    $movImporto = get_post_meta($post->ID, 'movImporto', true);
    $movImportoCent = get_post_meta($post->ID, 'movImportoCent', true);
    $movTipoIVA = get_post_meta($post->ID, 'movTipoIVA', true);
    $movIVA = get_post_meta($post->ID, 'movIVA', true);    
    $movVerifica = get_post_meta($post->ID, 'movVerifica', true);    
    $movNote = get_post_meta($post->ID, 'movNote', true);
    $movRicorrente = get_post_meta($post->ID, 'movRicorrente', true);
    $movFrequenza = get_post_meta($post->ID, 'movFrequenza', true);
    $movRicCodice = get_post_meta($post->ID, 'movRicCodice', true);
    $movFattCollegata = get_post_meta($post->ID, 'movFattCollegata', true);
    ?>

    <div style="padding:8px;background-color:#efefef">
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data inserimento</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="movDataInserimento" value="<?php echo $movDataInserimento; ?>" id="movDataInserimento" type="date">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data flusso</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="movDataFlusso" value="<?php echo $movDataFlusso; ?>" id="movDataFlusso" type="date">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Ragione Sociale</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="movRagSoc" value="<?php echo $movRagSoc; ?>" id="movRagSoc" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Tipo</strong></p>
            <select id="movTipo" name="movTipo">
                <option value="" selected>Seleziona tipo</option>
                <?php $tipoArray = array('entrata','uscita');?>
                <?php foreach($tipoArray as $key => $valueTipo) {
                    if($valueTipo == $movTipo) { ?>
                        <option value="<?php echo $valueTipo; ?>" selected><?php echo $valueTipo; ?></option>
                    <?php } else { ?>
                        <option value="<?php echo $valueTipo; ?>"><?php echo $valueTipo; ?></option>
                    <?php }
                } ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Core</strong></p>
            <select id="movCore" name="movCore">
                <option value="" selected>Seleziona core</option>
                <?php $coreArray = array('Comarketing','Incentivazione','Consulenza','Sito Web','Social Media Marketing','Commissioning Brand','Attività Sell-in','Attività Sell-out','Altro');?>
                <?php foreach($coreArray as $key => $valueCore) {
                    if($valueCore == $movCore) { ?>
                        <option value="<?php echo $valueCore; ?>" selected><?php echo $valueCore; ?></option>
                    <?php } else { ?>
                        <option value="<?php echo $valueCore; ?>"><?php echo $valueCore; ?></option>
                    <?php }
                } ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Causale</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="movCausale" value="<?php echo $movCausale; ?>" id="movCausale" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Destinatario tipo</strong></p>
            <select id="movDestinatarioTipo" name="movDestinatarioTipo">
                <option value="" selected>Seleziona tipo</option>
                <?php if ($movDestinatarioTipo == "klienti") { ?>
                    <option value="klienti" selected>Cliente</option>
                <?php } else { ?>
                    <option value="klienti">Cliente</option>
                <?php } ?>
                <?php if ($movDestinatarioTipo == "risorse") { ?>
                    <option value="risorse" selected>Risorsa</option>
                <?php } else { ?>
                    <option value="risorse">Risorsa</option>
                <?php } ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Destinatario</strong> (id di un cliente o una risorsa)</p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="movDestinatario" value="<?php echo $movDestinatario; ?>" id="movDestinatario" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Stato</strong></p>
            <select id="movStato" name="movStato">
                <option value="" selected>Seleziona stato</option>
                <?php $statoArray = array('Annullato','Da saldare','In lavrazione','Saldato','Saldato parziale','Sospeso');?>
                <?php foreach($statoArray as $key => $valueStato) {
                    if($valueStato == $movStato) { ?>
                        <option value="<?php echo $valueStato; ?>" selected><?php echo $valueStato; ?></option>
                    <?php } else { ?>
                        <option value="<?php echo $valueStato; ?>"><?php echo $valueStato; ?></option>
                    <?php }
                } ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Tag</strong></p>
            <select id="movTag" name="movTag">
                <option value="" selected>Seleziona tag</option>
                <?php $tagArray = array('Tag 1','Tag 2','Tag 3','Tag 4','Tag 5');?>
                <?php foreach($tagArray as $key => $valueTag) {
                    if($valueTag == $movTag) { ?>
                        <option value="<?php echo $valueTag; ?>" selected><?php echo $valueTag; ?></option>
                    <?php } else { ?>
                        <option value="<?php echo $valueTag; ?>"><?php echo $valueTag; ?></option>
                    <?php }
                } ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Importo</strong></p>
            <input style="width: 120px; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="movImporto" value="<?php echo $movImporto; ?>" id="movImporto" type="number"> €
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Importo cent</strong></p>
            <input style="width: 120px; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="movImportoCent" value="<?php echo $movImportoCent; ?>" id="movImportoCent" type="number"> €
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Tipo IVA</strong></p>
            <select id="movTipoIVA" name="movTipoIVA">
                <option value="" selected>Seleziona tipo IVA</option>
                <?php
                $the_queryIVA = new WP_Query( array( 'post_type' => 'iva', 'post_status' => 'any' ) );
                if ($the_queryIVA->have_posts()) {
                    while ($the_queryIVA->have_posts()) {
                        $the_queryIVA->the_post();
                        $ivaID = get_the_ID();
                        $ivaPercM = get_post_meta($ivaID, 'ivaPerc', true);
                        if ($ivaPercM == $movTipoIVA) { ?>
                            <option value="<?php echo $ivaPercM; ?>" selected><?php echo $ivaPercM."%"; ?></option>
                        <?php } else { ?>
                            <option value="<?php echo $ivaPercM; ?>"><?php echo $ivaPercM."%"; ?></option>
                        <?php }
                    }
                }
                wp_reset_postdata();
                ?>
            </select>
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>IVA</strong></p>
            <input style="width: 120px; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="movIVA" value="<?php echo $movIVA; ?>" id="movIVA" type="number"> €
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Verifica</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="movVerifica" value="<?php echo $movVerifica; ?>" id="movVerifica" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Note</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="movNote" value="<?php echo $movNote; ?>" id="movNote" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Numero di ricorrenza</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="movRicorrente" value="<?php echo $movRicorrente; ?>" id="movRicorrente" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Frequenza in mesi</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="movFrequenza" value="<?php echo $movFrequenza; ?>" id="movFrequenza" type="number">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Codice ricorrenza</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="movRicCodice" value="<?php echo $movRicCodice; ?>" id="movRicCodice" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Fattura collegata</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="movFattCollegata" value="<?php echo $movFattCollegata; ?>" id="movFattCollegata" type="number">
        </div>
    </div>
<?php }
  
  function campi_personalizzati_add_custom_boxMOVIMENTI() {
  
      $screens = array( 
                  'movimenti', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiG',
                  'Inserisci i dati del movimento', //** B **
                  'campi_personalizzati_inner_custom_box_MOVIMENTI',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxMOVIMENTI' );

  function campi_personalizzati_save_postdataMOVIMENTI( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_MOVIMENTI_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_MOVIMENTI_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_MOVIMENTI' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'movimenti' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
    

    $movDataInserimento_a = sanitize_text_field( $_POST['movDataInserimento'] );
    $movDataFlusso_a = sanitize_text_field( $_POST['movDataFlusso'] );
    $movRagSoc_a = sanitize_text_field( $_POST['movRagSoc'] );
    $movDestinatarioTipo_a = sanitize_text_field( $_POST['movDestinatarioTipo'] );
    $movTipo_a = sanitize_text_field( $_POST['movTipo'] );
    $movCore_a = sanitize_text_field( $_POST['movCore'] );
    $movCausale_a = sanitize_text_field( $_POST['movCausale'] );
    $movDestinatario_a = sanitize_text_field( $_POST['movDestinatario'] );
    $movStato_a = sanitize_text_field( $_POST['movStato'] );
    $movTag_a = sanitize_text_field( $_POST['movTag'] );
    $movImporto_a = sanitize_text_field( $_POST['movImporto'] );
    $movImportoCent_a = sanitize_text_field( $_POST['movImportoCent'] );
    $movTipoIVA_a = sanitize_text_field( $_POST['movTipoIVA'] );
    $movIVA_a = sanitize_text_field( $_POST['movIVA'] );
    $movVerifica_a = sanitize_text_field( $_POST['movVerifica'] );
    $movNote_a = sanitize_text_field( $_POST['movNote'] );
    $movRicorrente_a = sanitize_text_field( $_POST['movRicorrente'] );
    $movFrequenza_a = sanitize_text_field( $_POST['movFrequenza'] );
    $movRicCodice_a = sanitize_text_field( $_POST['movRicCodice'] );
    $movFattCollegata_a = sanitize_text_field( $_POST['movFattCollegata'] );
    update_post_meta( $post_id, 'movDataInserimento', $movDataInserimento_a );
    update_post_meta( $post_id, 'movDataFlusso', $movDataFlusso_a );
    update_post_meta( $post_id, 'movRagSoc', $movRagSoc_a );
    update_post_meta( $post_id, 'movDestinatarioTipo', $movDestinatarioTipo_a );
    update_post_meta( $post_id, 'movTipo', $movTipo_a );
    update_post_meta( $post_id, 'movCore', $movCore_a );
    update_post_meta( $post_id, 'movCausale', $movCausale_a );
    update_post_meta( $post_id, 'movDestinatario', $movDestinatario_a );
    update_post_meta( $post_id, 'movStato', $movStato_a );
    update_post_meta( $post_id, 'movTag', $movTag_a );
    update_post_meta( $post_id, 'movImporto', $movImporto_a );
    update_post_meta( $post_id, 'movImportoCent', $movImportoCent_a );
    update_post_meta( $post_id, 'movTipoIVA', $movTipoIVA_a );
    update_post_meta( $post_id, 'movIVA', $movIVA_a );
    update_post_meta( $post_id, 'movVerifica', $movVerifica_a );
    update_post_meta( $post_id, 'movNote', $movNote_a );
    update_post_meta( $post_id, 'movRicorrente', $movRicorrente_a );
    update_post_meta( $post_id, 'movFrequenza', $movFrequenza_a );
    update_post_meta( $post_id, 'movRicCodice', $movRicCodice_a );
    update_post_meta( $post_id, 'movFattCollegata', $movFattCollegata_a );
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataMOVIMENTI' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: MOVIMENTI ---------------------------*/

  /*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: CHAT ----------------*/
 
function campi_personalizzati_inner_custom_box_chat( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_chat', 'campi_personalizzati_inner_custom_box_chat_nonce' );
  
    $chatTipo = get_post_meta($post->ID, 'chatTipo', true);
    $chatCreatore = get_post_meta($post->ID, 'chatCreatore', true);
    $chatAmministratori = get_post_meta($post->ID, 'chatAmministratori', true);
    $chatPartecipanti = get_post_meta($post->ID, 'chatPartecipanti', true);
    $chatNotifichePartecipanti = get_post_meta($post->ID, 'chatNotifichePartecipanti', true);
    $chatDivietoScrittura = get_post_meta($post->ID, 'chatDivietoScrittura', true);
    $chatGruppi = get_post_meta($post->ID, 'chatGruppi', true);
    $chatDataCreazione = get_post_meta($post->ID, 'chatDataCreazione', true);
    ?>

    <div style="padding:8px;background-color:#efefef">
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Tipo di chat (s=singola, g=gruppo)</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="chatTipo" value="<?php echo $chatTipo;?>" class="regular-text" id="chatTipo" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Creatore</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="chatCreatore" value="<?php echo $chatCreatore;?>" class="regular-text" id="chatCreatore" type="number" min="1" step="1">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Amministratori</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="chatAmministratori" value="<?php echo $chatAmministratori;?>" class="regular-text" id="chatAmministratori" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Partecipanti</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="chatPartecipanti" value="<?php echo $chatPartecipanti;?>" class="regular-text" id="chatPartecipanti" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Notifiche partecipanti</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="chatNotifichePartecipanti" value="<?php echo $chatNotifichePartecipanti;?>" class="regular-text" id="chatNotifichePartecipanti" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Divieto scrittura</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="chatDivietoScrittura" value="<?php echo $chatDivietoScrittura;?>" class="regular-text" id="chatDivietoScrittura" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Gruppi</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="chatGruppi" value="<?php echo $chatGruppi;?>" class="regular-text" id="chatGruppi" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data creazione</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="chatDataCreazione" value="<?php echo $chatDataCreazione;?>" class="regular-text" id="chatDataCreazione" type="date">
        </div>
    </div>
<?php }
  
  function campi_personalizzati_add_custom_boxCHAT() {
  
      $screens = array( 
                  'chat', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiCHAT',
                  'Inserisci i dati di questa tipologia IVA', //** B **
                  'campi_personalizzati_inner_custom_box_chat',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxCHAT' );
  
  
  /**
   * When the post is saved, saves our custom data.
   *
   * @param int $post_id The ID of the post being saved.
   */
  function campi_personalizzati_save_postdataCHAT( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_chat_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_chat_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_chat' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'chat' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
    
    $chatTipo_a = sanitize_text_field( $_POST['chatTipo'] );
    $chatCreatore_a = sanitize_text_field( $_POST['chatCreatore'] );
    $chatAmministratori_a = sanitize_text_field( $_POST['chatAmministratori'] );
    $chatPartecipanti_a = sanitize_text_field( $_POST['chatPartecipanti'] );
    $chatNotifichePartecipanti_a = sanitize_text_field( $_POST['chatNotifichePartecipanti'] );
    $chatDivietoScrittura_a = sanitize_text_field( $_POST['chatDivietoScrittura'] );
    $chatGruppi_a = sanitize_text_field( $_POST['chatGruppi'] );
    $chatDataCreazione_a = sanitize_text_field( $_POST['chatDataCreazione'] );
    
    update_post_meta( $post_id, 'chatTipo', $chatTipo_a );
    update_post_meta( $post_id, 'chatCreatore', $chatCreatore_a );
    update_post_meta( $post_id, 'chatAmministratori', $chatAmministratori_a );
    update_post_meta( $post_id, 'chatPartecipanti', $chatPartecipanti_a );
    update_post_meta( $post_id, 'chatNotifichePartecipanti', $chatNotifichePartecipanti_a );
    update_post_meta( $post_id, 'chatDivietoScrittura', $chatDivietoScrittura_a );
    update_post_meta( $post_id, 'chatGruppi', $chatGruppi_a );
    update_post_meta( $post_id, 'chatDataCreazione', $chatDataCreazione_a );
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataCHAT' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: CHAT ---------------------------*/

  /*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: SETTINGS ----------------*/
 
function campi_personalizzati_inner_custom_box_SETTINGS( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_SETTINGS', 'campi_personalizzati_inner_custom_box_SETTINGS_nonce' );
  
    $elencoTipoMov = get_post_meta($post->ID, 'elencoTipoMov', true);    
    $elencoCoreMov = get_post_meta($post->ID, 'elencoCoreMov', true);    
    $elencoStatiMov = get_post_meta($post->ID, 'elencoStatiMov', true);    
    $elencoTagMov = get_post_meta($post->ID, 'elencoTagMov', true);    
    $elencoVerificheMov = get_post_meta($post->ID, 'elencoVerificheMov', true);    
    ?>

    <div style="padding:8px;background-color:#efefef">
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco TIPI di movimento (separa con |)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="elencoTipoMov" value="<?php echo $elencoTipoMov; ?>" id="elencoTipoMov" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco CORE dei movimenti (separa con |)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="elencoCoreMov" value="<?php echo $elencoCoreMov; ?>" id="elencoCoreMov" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco STATI dei movimenti (separa con |)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="elencoStatiMov" value="<?php echo $elencoStatiMov; ?>" id="elencoStatiMov" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco TAG dei movimenti (separa con |)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="elencoTagMov" value="<?php echo $elencoTagMov; ?>" id="elencoTagMov" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco VERIFICHE dei movimenti (separa con |)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="elencoVerificheMov" value="<?php echo $elencoVerificheMov; ?>" id="elencoVerificheMov" type="text">
        </div>
    </div>
<?php }
  
  function campi_personalizzati_add_custom_boxSETTINGS() {
  
      $screens = array( 
                  'settings', 		// The post type you want this to show up on, can be post, page, or custom post type
                  'normal', 	// The placement of your meta box, can be normal or side
                  'high' );		// The priority in which this will be displayed
  
      foreach ( $screens as $screen ) {
  
          add_meta_box(
                  'meta-box-campi_personalizzatiG',
                  'Inserisci i dati delle impostazioni', //** B **
                  'campi_personalizzati_inner_custom_box_SETTINGS',
              $screen
          );
      }
  }
  add_action( 'add_meta_boxes', 'campi_personalizzati_add_custom_boxSETTINGS' );

  function campi_personalizzati_save_postdataSETTINGS( $post_id ) {
  
    if ( ! isset( $_POST['campi_personalizzati_inner_custom_box_SETTINGS_nonce'] ) )
      return $post_id;
  
    $nonce = $_POST['campi_personalizzati_inner_custom_box_SETTINGS_nonce'];
  
    if ( ! wp_verify_nonce( $nonce, 'campi_personalizzati_inner_custom_box_SETTINGS' ) )
        return $post_id;
  
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) 
        return $post_id;
  
    if ( 'settings' == $_POST['post_type'] ) {
  
      if ( ! current_user_can( 'edit_page', $post_id ) )
          return $post_id;
    
    } else {
  
      if ( ! current_user_can( 'edit_post', $post_id ) )
          return $post_id;
    }
    

    $elencoTipoMov_a = sanitize_text_field( $_POST['elencoTipoMov'] );
    $elencoCoreMov_a = sanitize_text_field( $_POST['elencoCoreMov'] );
    $elencoStatiMov_a = sanitize_text_field( $_POST['elencoStatiMov'] );
    $elencoTagMov_a = sanitize_text_field( $_POST['elencoTagMov'] );
    $elencoVerificheMov_a = sanitize_text_field( $_POST['elencoVerificheMov'] );

    update_post_meta( $post_id, 'elencoTipoMov', $elencoTipoMov_a );
    update_post_meta( $post_id, 'elencoCoreMov', $elencoCoreMov_a );
    update_post_meta( $post_id, 'elencoStatiMov', $elencoStatiMov_a );
    update_post_meta( $post_id, 'elencoTagMov', $elencoTagMov_a );
    update_post_meta( $post_id, 'elencoVerificheMov', $elencoVerificheMov_a );

  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataSETTINGS' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: SETTINGS ---------------------------*/

  /* INIZIO NUOVI CAMPI DI REGISTRAZIONE */

//vedi fit-land

add_action( 'user_register', 'custom_reg_user_register' );
function custom_reg_user_register( $user_id ) {
 
    if ( ! empty( $_POST['reseller'] ) ) {
        update_user_meta( $user_id, 'reseller', $_POST['reseller'] );
    }
    if ( ! empty( $_POST['cf'] ) ) {
        update_user_meta( $user_id, 'cf', trim( $_POST['cf'] ) );
    }
    if ( ! empty( $_POST['indirizzo'] ) ) {
        update_user_meta( $user_id, 'indirizzo', trim( $_POST['indirizzo'] ) );
    }
    
    if ( ! empty( $_POST['comune'] ) ) {
        update_user_meta( $user_id, 'comune', trim( $_POST['comune'] ) );
    }
    if ( ! empty( $_POST['cap'] ) ) {
        update_user_meta( $user_id, 'cap', trim( $_POST['cap'] ) );
    }

    if ( ! empty( $_POST['provincia'] ) ) {
        update_user_meta( $user_id, 'provincia', trim( $_POST['provincia'] ) );
    }
    if ( ! empty( $_POST['telefono'] ) ) {
        update_user_meta( $user_id, 'telefono', trim( $_POST['telefono'] ) );
    }

}
 
// Hooks near the bottom of profile page (if current user)
add_action('show_user_profile', 'custom_user_profile_fields');
 
// Hooks near the bottom of the profile page (if not current user)
add_action('edit_user_profile', 'custom_user_profile_fields');
 
// @param WP_User $user
function custom_user_profile_fields( $user ) {
?>

<table class="form-table">
    <tr>
        <th>
            <h2>Dati completi utente</h2>
        </th>
    </tr>
    <tr>
        <th>
            <label for="emittente_rif"><?php _e( 'Emittente di riferimento' ); ?></label>
        </th>
        <td>
        <?php
        $attualeEmittenteRif = get_the_author_meta( 'emittente_rif', $user->ID );
        $the_query_emittenti = new WP_Query( array( 'post_type' => 'emittenti', 'post_status' => 'publish', 'orderby' => 'meta_value', 'meta_key' => 'emittNome', 'order' => 'ASC' ) );
        ?>
        <select id="emittente_rif" name="emittente_rif" style="margin:0 0 4px 0">
            <option value="">Nessuna</option>
            <?php
            if ( $the_query_emittenti->have_posts() ) {
                while ( $the_query_emittenti->have_posts() ) {
                    $the_query_emittenti->the_post();
                    $emitt_id = get_the_ID();
                    $emitt_nome = get_post_meta( $emitt_id, 'emittNome', true );
                    $selected = ( (string) $emitt_id === (string) $attualeEmittenteRif ) ? ' selected' : '';
                    echo '<option value="' . esc_attr( $emitt_id ) . '"' . $selected . '>' . esc_html( $emitt_nome ) . '</option>';
                }
                wp_reset_postdata();
            }
            ?>
        </select>
        </td>
    </tr>
    <tr>
        <th>
            <label for="reseller"><?php _e( 'Reseller' ); ?> (valido per agenti)</label>
            <?php 
            $reseller_query = new WP_User_Query( array( 'role' => 'reseller') );
            if ( ! empty( $reseller_query->get_results() ) ) {
                foreach ( $reseller_query->get_results() as $resellerQ ) {
                    $listaResellerXAgente [] = $resellerQ->display_name;
                    // echo '<p>' . $reseller->display_name . '</p>';
                    // echo "nome primo reseller: ".$listaResellerXAgente[0];
                }
            } else {
                echo 'Non ho trovato reseller, aggiungine uno';
            }
            ?>
        </th>
        <td>
        <?php $attualeReseller = esc_attr( get_the_author_meta( 'reseller', $user->ID ) );
        //echo "res attuale: ".$attualeReseller."<br>";?>
        <select id="reseller" name="reseller" style="margin:0 0 4px 0">
            <option value="">Nessuno</option>
            <?php
                $listaResellerXAgenteTot = count ($listaResellerXAgente);
                for ($resellerName = 0; $resellerName < $listaResellerXAgenteTot; $resellerName++) {
                    if ($listaResellerXAgente[$resellerName] != $attualeReseller) { ?>
                        <option value="<?php echo $listaResellerXAgente[$resellerName];?>"><?php echo $listaResellerXAgente[$resellerName];?></option>
                    <?php } else { 
                        $numCicloForRes = $resellerName;
                        ?>
                        <option value="<?php echo $listaResellerXAgente[$resellerName];?>" selected><?php echo $listaResellerXAgente[$resellerName]; ?></option>
                    <?php
                    }
                }
            ?>
        </select>
        <!-- <input type="text" name="reseller" id="reseller" value="<?php //echo esc_attr( get_the_author_meta( 'reseller', $user->ID ) ); ?>" class="regular-text" /> -->
        </td>
    </tr>
    <tr>
        <th>
            <label for="salesmanager"><?php _e( 'Sales manager' ); ?> (valido per agenti e/o negozianti)</label>
            <?php 
            $salesmanager_query = new WP_User_Query( array( 'role' => 'salesmanager') );
            if ( ! empty( $salesmanager_query->get_results() ) ) {
                foreach ( $salesmanager_query->get_results() as $salesmanagerQ ) {
                    $listaSalesmanagerXNegozianti [] = $salesmanagerQ->display_name;
                    // echo '<p>' . $salesmanager->display_name . '</p>';
                    // echo "nome primo salesmanager: ".$listaSalesmanagerXNegozianti[0];
                }
            } else {
                echo 'Non ho trovato salesmanager, aggiungine uno';
            }
            ?>
        </th>
        <td>
        <?php $attualeSalesmanager = esc_attr( get_the_author_meta( 'salesmanager', $user->ID ) );
        //echo "res attuale: ".$attualeSalesmanager."<br>";?>
        <select id="salesmanager" name="salesmanager" style="margin:0 0 4px 0">
            <option value="">Nessuno</option>
            <?php
                $listaSalesmanagerXNegoziantiTot = count ($listaSalesmanagerXNegozianti);
                for ($salesmanagerName = 0; $salesmanagerName < $listaSalesmanagerXNegoziantiTot; $salesmanagerName++) {
                    if ($listaSalesmanagerXNegozianti[$salesmanagerName] != $attualeSalesmanager) { ?>
                        <option value="<?php echo $listaSalesmanagerXNegozianti[$salesmanagerName];?>"><?php echo $listaSalesmanagerXNegozianti[$salesmanagerName];?></option>
                    <?php } else { 
                        $numCicloForSal = $salesmanagerName;
                        ?>
                        <option value="<?php echo $listaSalesmanagerXNegozianti[$salesmanagerName];?>" selected><?php echo $listaSalesmanagerXNegozianti[$salesmanagerName]; ?></option>
                    <?php
                    }
                }
            ?>
        </select>
        <!-- <input type="text" name="reseller" id="reseller" value="<?php //echo esc_attr( get_the_author_meta( 'reseller', $user->ID ) ); ?>" class="regular-text" /> -->
        </td>
    </tr>
    <tr>
        <th>
            <label for="cf"><?php _e( 'Codice Fiscale' ); ?></label>
        </th>
        <td>
            <input type="text" name="cf" id="cf" value="<?php echo esc_attr( get_the_author_meta( 'cf', $user->ID ) ); ?>" class="regular-text" />
        </td>
    </tr>
    <tr>
        <th>
            <label for="indirizzo"><?php _e( 'Indirizzo' ); ?></label>
        </th>
        <td>
            <input type="text" name="indirizzo" id="indirizzo" value="<?php echo esc_attr( get_the_author_meta( 'indirizzo', $user->ID ) ); ?>" class="regular-text" />
        </td>
    </tr>
    <tr>
        <th>
            <label for="provincia"><?php _e( 'CAP' ); ?></label>
        </th>
        <td>
            <input type="text" name="cap" id="cap" value="<?php echo esc_attr( get_the_author_meta( 'cap', $user->ID ) ); ?>" class="regular-text" />
        </td>
    </tr>
    <tr>
        <th>
            <label for="comune"><?php _e( 'Comune' ); ?></label>
        </th>
        <td>
            <input type="text" name="comune" id="comune" value="<?php echo esc_attr( get_the_author_meta( 'comune', $user->ID ) ); ?>" class="regular-text" />
        </td>
    </tr>
    <tr>
        <th>
            <label for="provincia"><?php _e( 'Provincia' ); ?></label>
        </th>
        <td>
            <input type="text" name="provincia" id="provincia" value="<?php echo esc_attr( get_the_author_meta( 'provincia', $user->ID ) ); ?>" class="regular-text" />
        </td>
    </tr>
    <tr>
        <th>
            <label for="telefono"><?php _e( 'Telefono' ); ?></label>
        </th>
        <td>
            <input type="text" name="telefono" id="telefono" value="<?php echo esc_attr( get_the_author_meta( 'telefono', $user->ID ) ); ?>" class="regular-text" />
        </td>
    </tr>
</table>
<?php
}
 
add_action( 'personal_options_update', 'update_extra_profile_fields' );
 
add_action( 'edit_user_profile_update', 'update_extra_profile_fields' );
 
function update_extra_profile_fields( $user_id ) {
if ( current_user_can( 'edit_user', $user_id ) ) {
    update_user_meta( $user_id, 'reseller', isset( $_POST['reseller'] ) ? sanitize_text_field( wp_unslash( $_POST['reseller'] ) ) : '' );
    update_user_meta( $user_id, 'salesmanager', isset( $_POST['salesmanager'] ) ? sanitize_text_field( wp_unslash( $_POST['salesmanager'] ) ) : '' );
    update_user_meta( $user_id, 'emittente_rif', isset( $_POST['emittente_rif'] ) ? absint( $_POST['emittente_rif'] ) : 0 );
    update_user_meta( $user_id, 'cf', isset( $_POST['cf'] ) ? sanitize_text_field( wp_unslash( $_POST['cf'] ) ) : '' );
    update_user_meta( $user_id, 'indirizzo', isset( $_POST['indirizzo'] ) ? sanitize_text_field( wp_unslash( $_POST['indirizzo'] ) ) : '' );
    update_user_meta( $user_id, 'comune', isset( $_POST['comune'] ) ? sanitize_text_field( wp_unslash( $_POST['comune'] ) ) : '' );
    update_user_meta( $user_id, 'cap', isset( $_POST['cap'] ) ? sanitize_text_field( wp_unslash( $_POST['cap'] ) ) : '' );
    update_user_meta( $user_id, 'provincia', isset( $_POST['provincia'] ) ? sanitize_text_field( wp_unslash( $_POST['provincia'] ) ) : '' );
    update_user_meta( $user_id, 'telefono', isset( $_POST['telefono'] ) ? sanitize_text_field( wp_unslash( $_POST['telefono'] ) ) : '' );
}
}

/* FINE NUOVI CAMPI DI REGISTRAZIONE */

/*------------------------*/
/*--- FINE EASY LEAD ---*/
/*------------------------*/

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

// Endpoint personalizzato per caricare movimenti
add_action('init', function() {
    if (isset($_GET['action']) && $_GET['action'] === 'load_more_movements') {
        load_more_movements_ajax();
        exit;
    }
});

// Debug: verifica che la funzione sia registrata
add_action('wp_ajax_debug_ajax', function() {
    wp_send_json_success('AJAX is working');
});

// Versione semplificata per test
add_action('wp_ajax_test_load_more', 'test_load_more_ajax');
function test_load_more_ajax() {
    // Pulisce output buffer
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    wp_send_json_success(array(
        'html' => '<tr><td>Test movimento</td></tr>',
        'has_more' => false,
        'next_offset' => 50,
        'total' => 100,
        'movements_loaded' => 1
    ));
}

function load_more_movements_ajax() {
    // Disabilita tutti gli output buffer e pulisce tutto
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    // Disabilita eventuali output automatici
    if (function_exists('wp_debug_backtrace_summary')) {
        remove_action('wp_footer', 'wp_debug_backtrace_summary');
    }
    
    // Funzione per caricare altri movimenti
    
    // Verifica che sia una richiesta AJAX (rimosso per endpoint personalizzato)
    // if (!wp_doing_ajax()) {
    //     error_log('Not an AJAX request');
    //     wp_send_json_error('Not an AJAX request');
    //     return;
    // }
    
    // Verifica nonce per sicurezza
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'load_more_movements_nonce')) {
        error_log('Security check failed');
        wp_send_json_error('Security check failed');
        return;
    }
    
    // Verifica che tutti i parametri siano presenti
    if (!isset($_POST['offset']) || !isset($_POST['ruolo']) || !isset($_POST['user_id'])) {
        error_log('Missing required parameters');
        wp_send_json_error('Missing required parameters');
        return;
    }
    
    $offset = intval($_POST['offset']);
    $ruolo = sanitize_text_field($_POST['ruolo']);
    $user_id = intval($_POST['user_id']);
    
    error_log('Parameters: offset=' . $offset . ', ruolo=' . $ruolo . ', user_id=' . $user_id);
    
    // Query per caricare altri movimenti
    if ($ruolo == "subanalyst") {
        $the_queryMov = new WP_Query(array(
            'post_type' => 'movimenti',
            'post_status' => 'publish',
            'orderby' => 'meta_value',
            'meta_key' => 'movDataInserimento',
            'author' => $user_id,
            'posts_per_page' => 50,
            'offset' => $offset
        ));
    } else {
        $the_queryMov = new WP_Query(array(
            'post_type' => 'movimenti',
            'post_status' => 'publish',
            'orderby' => 'meta_value',
            'meta_key' => 'movDataInserimento',
            'posts_per_page' => 50,
            'offset' => $offset
        ));
    }
    
    $movements_html = '';
    $has_more = false;
    $movements_loaded = 0;
    
    // Carica tutti gli array necessari per la conversione ID -> Nome
    $tutteEmittentiTit = array();
    $tutteEmittentiID = array();
    $the_queryEmittenti = new WP_Query(array('post_type' => 'emittenti', 'post_status' => 'publish'));
    if ($the_queryEmittenti->have_posts()) {
        while ($the_queryEmittenti->have_posts()) {
            $the_queryEmittenti->the_post();
            $tutteEmittentiTit[] = get_the_title();
            $tutteEmittentiID[] = get_the_ID();
        }
        wp_reset_postdata();
    }
    $tutteEmittentiIDTot = count($tutteEmittentiID);
    
    $tuttiKlientiTit = array();
    $tuttiKlientiID = array();
    $the_queryKlienti = new WP_Query(array('post_type' => 'klienti', 'post_status' => 'publish'));
    if ($the_queryKlienti->have_posts()) {
        while ($the_queryKlienti->have_posts()) {
            $the_queryKlienti->the_post();
            $kliId = get_the_ID();
            $kliTipo = get_post_meta($kliId, 'kliTipo', true);
            if ($kliTipo == "azienda") {
                $kliAziendaNome = get_post_meta($kliId, 'kliAziendaNome', true);
                if (empty($kliAziendaNome) || $kliAziendaNome == null) {
                    $kliTit = get_post_meta($kliId, 'kliNome', true) . ' ' . get_post_meta($kliId, 'kliCognome', true);
                } else {
                    $kliTit = $kliAziendaNome;
                }
            } else {
                $kliTit = get_post_meta($kliId, 'kliNome', true) . ' ' . get_post_meta($kliId, 'kliCognome', true);
            }
            $tuttiKlientiTit[] = $kliTit;
            $tuttiKlientiID[] = $kliId;
        }
        wp_reset_postdata();
    }
    $tuttiKlientiIDTot = count($tuttiKlientiID);
    
    $tutteRisorseTit = array();
    $tutteRisorseID = array();
    $the_queryRisorse = new WP_Query(array('post_type' => 'risorse', 'post_status' => 'publish'));
    if ($the_queryRisorse->have_posts()) {
        while ($the_queryRisorse->have_posts()) {
            $the_queryRisorse->the_post();
            $tutteRisorseTit[] = get_the_title();
            $tutteRisorseID[] = get_the_ID();
        }
        wp_reset_postdata();
    }
    $tutteRisorseIDTot = count($tutteRisorseID);
    
    $tuttiFornitoriTit = array();
    $tuttiFornitoriID = array();
    $the_queryFornitori = new WP_Query(array('post_type' => 'fornitori', 'post_status' => 'publish'));
    if ($the_queryFornitori->have_posts()) {
        while ($the_queryFornitori->have_posts()) {
            $the_queryFornitori->the_post();
            $tuttiFornitoriTit[] = get_the_title();
            $tuttiFornitoriID[] = get_the_ID();
        }
        wp_reset_postdata();
    }
    $tuttiFornitoriIDTot = count($tuttiFornitoriID);
    
    try {
        if ($the_queryMov->have_posts()) {
        while ($the_queryMov->have_posts()) {
            $the_queryMov->the_post();
            $movId = get_the_ID();
            $movTitolo = get_the_title();
            $movContenuto = get_the_content();
            $movAuthor = get_the_author_meta('ID');
            $movDataInserimento = get_post_meta($movId, 'movDataInserimento', true);
            
            // Converti data inserimento da yyyy-mm-dd a dd/mm/yyyy
            if ($movDataInserimento && strpos($movDataInserimento, '-') !== false) {
                $dataParti = explode('-', $movDataInserimento);
                if (count($dataParti) == 3) {
                    $movDataInserimento = $dataParti[2] . '/' . $dataParti[1] . '/' . $dataParti[0];
                }
            }
            
            $movDataFlusso = get_post_meta($movId, 'movDataFlusso', true);
            // Converti data flusso da yyyy-mm-dd a dd/mm/yyyy
            if ($movDataFlusso && strpos($movDataFlusso, '-') !== false) {
                $dataParti = explode('-', $movDataFlusso);
                if (count($dataParti) == 3) {
                    $movDataFlusso = $dataParti[2] . '/' . $dataParti[1] . '/' . $dataParti[0];
                }
            }
            
            $movRagSoc = get_post_meta($movId, 'movRagSoc', true);
            $movRagSocNome = '';
            for ($emitt=0;$emitt<$tutteEmittentiIDTot; $emitt++) {
                if ($tutteEmittentiID[$emitt] == $movRagSoc) {
                    $movRagSocNome = $tutteEmittentiTit[$emitt];
                    break;
                }
            }
            
            $movTipo = get_post_meta($movId, 'movTipo', true);
            $movCore = get_post_meta($movId, 'movCore', true);
            $movCausale = get_post_meta($movId, 'movCausale', true);
            
            $movDestinatario = get_post_meta($movId, 'movDestinatario', true);
            $movDestinatarioTipo = get_post_meta($movId, 'movDestinatarioTipo', true);
            $movDestinatarioNome = '';
            
            // Debug temporaneo
            error_log("Movimento $movId: movDestinatario=$movDestinatario, movDestinatarioTipo=$movDestinatarioTipo");
            
            if ($movDestinatarioTipo == "klienti") {
                for ($kli=0;$kli<$tuttiKlientiIDTot; $kli++) {
                    if ($tuttiKlientiID[$kli] == $movDestinatario) {
                        $movDestinatarioNome = $tuttiKlientiTit[$kli];
                        error_log("Trovato cliente: $movDestinatarioNome");
                        break;
                    }
                }
            } elseif ($movDestinatarioTipo == "fornitori") {
                for ($for=0;$for<$tuttiFornitoriIDTot; $for++) {
                    if ($tuttiFornitoriID[$for] == $movDestinatario) {
                        $movDestinatarioNome = $tuttiFornitoriTit[$for];
                        break;
                    }
                }
            } else {
                for ($ris=0;$ris<$tutteRisorseIDTot; $ris++) {
                    if ($tutteRisorseID[$ris] == $movDestinatario) {
                        $movDestinatarioNome = $tutteRisorseTit[$ris];
                        break;
                    }
                }
            }
            
            error_log("Risultato finale: movDestinatarioNome=$movDestinatarioNome");
            $movStato = get_post_meta($movId, 'movStato', true);
            $movTag = get_post_meta($movId, 'movTag', true);
            $movImporto = get_post_meta($movId, 'movImporto', true);
            $movImportoCent = get_post_meta($movId, 'movImportoCent', true);
            $movTipoIVA = get_post_meta($movId, 'movTipoIVA', true);
            $movIVA = get_post_meta($movId, 'movIVA', true);
            $movVerifica = get_post_meta($movId, 'movVerifica', true);
            $movNote = get_post_meta($movId, 'movNote', true);
            $movRicorrente = get_post_meta($movId, 'movRicorrente', true);
            
            // Genera HTML per il movimento (stesso formato del template originale)
            $movements_html .= "<tr id='mov_$movId' class='mov bg-light'>";
            $movements_html .= "<td><input onclick='selezionaMov()' type='checkbox' class='movSelezione' value='$movId'></td>";
            $movements_html .= "<td class='movDataInserimento'>$movDataInserimento</td>";
            $movements_html .= "<td class='movDataFlusso'>$movDataFlusso</td>";
            $movements_html .= "<td class='movRicorrente'>$movRicorrente</td>";
            $movements_html .= "<td><span class='movRagSoc'>$movRagSocNome</span><span class='movRagSocID d-none'>$movRagSoc</span><span class='codice d-none'></span></td>";
            $movements_html .= "<td class='movTipo'>$movTipo</td>";
            $movements_html .= "<td class='movCore'>$movCore</td>";
            $movements_html .= "<td class='movCausale'>$movCausale</td>";
            $movements_html .= "<td><span class='movDestinatarioTipo d-none'>$movDestinatarioTipo</span><span class='movDestinatario'>$movDestinatarioNome</span><span class='movDestinatarioID d-none'>$movDestinatario</span></td>";
            $movements_html .= "<td class='movStato'>$movStato</td>";
            $movements_html .= "<td class='movTag'>$movTag</td>";
            $movements_html .= "<td><span class='movImporto'>$movImporto</span>,<span class='movImportoCent'>$movImportoCent</span> €</td>";
            $movements_html .= "<td><span class='movIVA d-none'>$movIVA</span><span class='movIVADisplay'>$movIVA</span><span class='movTipoIVA d-none'>$movTipoIVA</span> €</td>";
            $movements_html .= "<td><span class='movVerifica'>$movVerifica</span></td>";
            $movements_html .= "<td class='movNote'><button type='button' class='btn btn-link p-0 movNoteToggle' title='Mostra/nascondi note' aria-label='Mostra/nascondi note' onclick='toggleNotaMov(this)'><i class='ph ph-eye'></i></button><span class='movNoteTesto d-none'>" . esc_html($movNote) . "</span></td>";
            $movements_html .= "<td>";
            $movements_html .= "<div class='d-flex justify-content-end align-items-center'>";
            $movements_html .= "<span class='movTitolo d-none'>$movTitolo</span>";
            if ($ruolo == "amministrazione" || $ruolo == "administrator") {
                if ($movContenuto != "") {
                    $movements_html .= "<div class='movContenuto d-none'>$movContenuto</div>";
                } else { 
                    $movements_html .= "<div class='movContenuto d-none'>Nessun log disponibile per questo movimento</div>";
                }
                $movements_html .= "<button title='Visualizza log movimento' onclick='logMov($movId)' class='bottoncino-brand me-2' data-bs-toggle='modal' data-bs-target='#logMov'><i class='ph ph-notebook'></i></button>";
                $movements_html .= "<button title='Modifica movimento' onclick='modificaMov($movId)' class='bottoncino-arancione mx-2' data-bs-toggle='modal' data-bs-target='#modificaMov'><i class='ph-fill ph-pencil'></i></button>";
                $movements_html .= "<button title='Elimina movimento' onclick='jQuery(\"#eliminaMovId\").val($movId); jQuery(\"#eliminaMovTit\").text(\"$movDataInserimento - $movDataFlusso - $movRagSocNome\");' class='bottoncino-rosso mx-2' data-bs-toggle='modal' data-bs-target='#eliminaMov'><i class='ph ph-trash'></i></button>";
            }
            $movements_html .= "</div>";
            $movements_html .= "</td>";
            $movements_html .= "</tr>";
            $movements_loaded++;
        }
        wp_reset_postdata();
        
        // Controlla se ci sono altri movimenti
        $total_movements = wp_count_posts('movimenti')->publish;
        $next_offset = $offset + 50;
        $has_more = $next_offset < $total_movements;
        }
        
    } catch (Exception $e) {
        wp_send_json_error('Error processing movements: ' . $e->getMessage());
        return;
    }
    
    // Pulisce di nuovo tutto l'output buffer
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    error_log('Sending JSON response: movements_loaded=' . $movements_loaded . ', has_more=' . ($has_more ? 'true' : 'false'));
    
    // Forza l'output JSON pulito
    header('Content-Type: application/json');
    wp_send_json_success(array(
        'html' => $movements_html,
        'has_more' => $has_more,
        'next_offset' => $next_offset,
        'total' => $total_movements,
        'movements_loaded' => $movements_loaded
    ));
}

/*--- RICERCA FILE S3 ---*/
function cerca_file_s3_ajax() {
    // Verifica utente loggato
    if (!is_user_logged_in()) {
        wp_send_json_error(['message' => 'Accesso non autorizzato']);
        return;
    }
    
    // Verifica nonce
    if (isset($_POST['cerca_file_s3_nonce'])) {
        if (!wp_verify_nonce($_POST['cerca_file_s3_nonce'], 'cerca_file_s3_action')) {
            wp_send_json_error(['message' => 'Verifica di sicurezza fallita']);
            return;
        }
    }
    
    // Carica S3Manager
    try {
        require_once(get_template_directory() . '/includes/S3Manager.php');
        $s3 = new S3Manager();
        
        if (!$s3->isEnabled()) {
            wp_send_json_error(['message' => 'S3 non abilitato']);
            return;
        }
    } catch (Exception $e) {
        wp_send_json_error(['message' => 'Errore caricamento S3Manager: ' . $e->getMessage()]);
        return;
    }
    
    // Recupera parametri di ricerca
    $nomeFiltro = isset($_POST['nome']) ? sanitize_text_field($_POST['nome']) : '';
    $pesoFiltro = isset($_POST['peso']) ? sanitize_text_field($_POST['peso']) : '';
    $dataDal = isset($_POST['dataDal']) ? sanitize_text_field($_POST['dataDal']) : '';
    $dataAl = isset($_POST['dataAl']) ? sanitize_text_field($_POST['dataAl']) : '';
    $cartellaFiltro = isset($_POST['cartella']) ? sanitize_text_field($_POST['cartella']) : '';
    
    // Lista tutte le cartelle e file
    $allFolders = $s3->listFolders();
    $allFiles = [];
    
    // Raccogli tutti i file da tutte le cartelle
    foreach ($allFolders as $folderName => $folderData) {
        foreach ($folderData['files'] as $file) {
            // Estrai il nome del file dalla chiave se non presente
            if (!isset($file['name']) || empty($file['name'])) {
                $key = $file['key'];
                // Rimuovi il baseFolder e la cartella dal key per ottenere solo il nome file
                $baseFolder = $s3->getBaseFolder();
                $relativeKey = str_replace($baseFolder, '', $key);
                $parts = explode('/', $relativeKey);
                $file['name'] = end($parts);
            }
            $file['folder'] = $folderName ? $folderName : '';
            $allFiles[] = $file;
        }
    }
    
    // Applica filtri
    $filteredFiles = [];
    
    foreach ($allFiles as $file) {
        $fileName = $file['name'];
        $fileSize = $file['size'];
        $fileModified = $file['modified'];
        $fileFolder = $file['folder'];
        
        // Filtro per nome
        if (!empty($nomeFiltro)) {
            if (stripos($fileName, $nomeFiltro) === false) {
                continue;
            }
        }
        
        // Filtro per peso (in KB)
        if (!empty($pesoFiltro)) {
            $pesoKB = round($fileSize / 1024, 0);
            if ($pesoKB != intval($pesoFiltro)) {
                continue;
            }
        }
        
        // Filtro per data
        if (!empty($dataDal) || !empty($dataAl)) {
            $fileDate = date('Y-m-d', $fileModified);
            if (!empty($dataDal) && $fileDate < $dataDal) {
                continue;
            }
            if (!empty($dataAl) && $fileDate > $dataAl) {
                continue;
            }
        }
        
        // Filtro per cartella
        if (!empty($cartellaFiltro)) {
            if ($fileFolder !== $cartellaFiltro) {
                continue;
            }
        }
        
        // File passa tutti i filtri
        $filteredFiles[] = $file;
    }
    
    // Prepara i risultati per la visualizzazione
    $results = [];
    foreach ($filteredFiles as $file) {
        $fileName = $file['name'];
        $fileSize = $file['size'];
        $fileModified = $file['modified'];
        $fileUrl = $file['url'];
        $fileKey = $file['key'];
        $fileFolder = $file['folder'];
        
        // Determina data e ora
        $fileDate = date('Y-m-d', $fileModified);
        $fileTime = date('H:i:s', $fileModified);
        
        // Determina l'estensione per l'icona
        $parts = explode('.', $fileName);
        $ext = (count($parts) > 1) ? strtolower(end($parts)) : '';
        
        // Converti dimensione in KB
        $pesoKB = round($fileSize / 1024, 0);
        
        // Determina se è un'immagine (non PDF)
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
        $isImage = in_array(strtolower($ext), $imageExtensions) && strtolower($ext) !== 'pdf';
        
        $results[] = [
            'name' => $fileName,
            'size' => $pesoKB,
            'date' => $fileDate,
            'time' => $fileTime,
            'folder' => $fileFolder,
            'url' => $fileUrl,
            'key' => $fileKey,
            'ext' => $ext,
            'isImage' => $isImage && $ext !== 'pdf'
        ];
    }
    
    // Restituisci risultati come JSON
    wp_send_json_success([
        'files' => $results,
        'count' => count($results)
    ]);
}
add_action('wp_ajax_cerca_file_s3', 'cerca_file_s3_ajax');

/**
 * AJAX handler per ricaricare le cartelle e i file da S3 (per reset filtri)
 */
function crm_s3_reload_folders_ajax() {
    // Verifica utente loggato
    if (!is_user_logged_in()) {
        wp_send_json_error(['message' => 'Accesso non autorizzato'], 401);
        return;
    }
    
    // Verifica nonce (opzionale per questo endpoint, ma meglio averlo)
    if (isset($_POST['reload_folders_nonce']) && !wp_verify_nonce($_POST['reload_folders_nonce'], 'reload_folders_action')) {
        wp_send_json_error(['message' => 'Verifica di sicurezza fallita']);
        return;
    }
    
    // Carica S3Manager
    try {
        require_once(get_template_directory() . '/includes/S3Manager.php');
        $s3 = new S3Manager();
        
        if (!$s3->isEnabled()) {
            wp_send_json_error(['message' => 'S3 non abilitato']);
            return;
        }
    } catch (Exception $e) {
        wp_send_json_error(['message' => 'Errore caricamento S3Manager: ' . $e->getMessage()]);
        return;
    }
    
    // Recupera cartelle e file direttamente da S3
    $folders = $s3->listFolders();
    
    // Separa cartelle principali (senza /) e sottocartelle (con /)
    $cartellePrincipali = [];
    $sottocartelle = [];
    
    // Organizza i dati delle cartelle: separa principali e sottocartelle
    foreach ($folders as $folderName => $folderData) {
        if (empty($folderName)) {
            continue; // Salta cartella root vuota
        }
        
        if (strpos($folderName, '/') === false) {
            // Cartella principale (senza slash)
            $cartellePrincipali[$folderName] = $folderData;
        } else {
            // Sottocartella: estrai il nome della cartella padre
            $parts = explode('/', $folderName, 2);
            $padreNome = $parts[0];
            $figliaNome = $parts[1];
            
            // Assicurati che la cartella padre esista nelle cartelle principali
            if (!isset($cartellePrincipali[$padreNome])) {
                $cartellePrincipali[$padreNome] = [
                    'name' => $padreNome,
                    'files' => []
                ];
            }
            
            if (!isset($sottocartelle[$padreNome])) {
                $sottocartelle[$padreNome] = [];
            }
            $sottocartelle[$padreNome][$folderName] = $folderData;
        }
    }
    
    // Prepara i dati per il JSON
    $icone = array(
        "xls" => "xls", "xlsx" => "xls", "csv" => "csv",
        "pdf" => "pdf",
        "doc" => "doc", "docx" => "doc",
        "ppt" => "ppt", "pptx" => "ppt",
        "rtf" => "text", "txt" => "text",
        "mp3" => "audio",
        "mpeg" => "video", "mp4" => "video", "mov" => "video",
        "zip" => "zip"
    );
    
    $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
    
    $result = [
        'cartellePrincipali' => [],
        'sottocartelle' => []
    ];
    
    // Processa cartelle principali
    foreach ($cartellePrincipali as $cartellaNome => $folderData) {
        $files = $folderData['files'];
        $numFile = count($files);
        $numSottocartelle = isset($sottocartelle[$cartellaNome]) ? count($sottocartelle[$cartellaNome]) : 0;
        
        // Processa file della cartella principale
        $filesData = [];
        foreach ($files as $file) {
            $fileName = $file['name'];
            $s3Key = $file['key'];
            $fileSize = $file['size'];
            $fileModified = $file['modified'];
            $fileUrl = $file['url'];
            
            $fileDate = date('Y-m-d', $fileModified);
            $fileTime = date('H:i:s', $fileModified);
            
            $scomponiNome = explode(".", $fileName);
            $scomponiNomeTot = count($scomponiNome);
            $tipoFileExt = ($scomponiNomeTot > 1) ? strtolower($scomponiNome[$scomponiNomeTot-1]) : '';
            $tipoFile = isset($icone[$tipoFileExt]) ? $icone[$tipoFileExt] : 'text';
            
            $pesoFileKb = round($fileSize / 1024, 0);
            $isImage = in_array(strtolower($tipoFileExt), $imageExtensions);
            
            $filesData[] = [
                'name' => $fileName,
                'key' => $s3Key,
                'size' => $pesoFileKb,
                'date' => $fileDate,
                'time' => $fileTime,
                'url' => $fileUrl,
                'ext' => $tipoFileExt,
                'isImage' => $isImage && $tipoFileExt !== 'pdf'
            ];
        }
        
        $result['cartellePrincipali'][] = [
            'nome' => $cartellaNome,
            'slug' => sanitize_title($cartellaNome),
            'numFile' => $numFile,
            'numSottocartelle' => $numSottocartelle,
            'files' => $filesData
        ];
    }
    
    // Processa sottocartelle
    foreach ($sottocartelle as $padreNome => $subfolders) {
        foreach ($subfolders as $sottocartellaNome => $sottocartellaData) {
            $sottoFiles = $sottocartellaData['files'];
            $sottoNumFile = count($sottoFiles);
            $sottocartellaNomeBreve = substr($sottocartellaNome, strpos($sottocartellaNome, '/') + 1);
            
            $filesData = [];
            foreach ($sottoFiles as $file) {
                $fileName = $file['name'];
                $s3Key = $file['key'];
                $fileSize = $file['size'];
                $fileModified = $file['modified'];
                $fileUrl = $file['url'];
                
                $fileDate = date('Y-m-d', $fileModified);
                $fileTime = date('H:i:s', $fileModified);
                
                $scomponiNome = explode(".", $fileName);
                $scomponiNomeTot = count($scomponiNome);
                $tipoFileExt = ($scomponiNomeTot > 1) ? strtolower($scomponiNome[$scomponiNomeTot-1]) : '';
                
                $pesoFileKb = round($fileSize / 1024, 0);
                $isImage = in_array(strtolower($tipoFileExt), $imageExtensions);
                
                $filesData[] = [
                    'name' => $fileName,
                    'key' => $s3Key,
                    'size' => $pesoFileKb,
                    'date' => $fileDate,
                    'time' => $fileTime,
                    'url' => $fileUrl,
                    'ext' => $tipoFileExt,
                    'isImage' => $isImage && $tipoFileExt !== 'pdf'
                ];
            }
            
            $result['sottocartelle'][] = [
                'nome' => $sottocartellaNome,
                'nomeBreve' => $sottocartellaNomeBreve,
                'slug' => sanitize_title($sottocartellaNome),
                'padreSlug' => sanitize_title($padreNome),
                'padreNome' => $padreNome,
                'numFile' => $sottoNumFile,
                'files' => $filesData
            ];
        }
    }
    
    wp_send_json_success($result);
}
add_action('wp_ajax_crm_s3_reload_folders', 'crm_s3_reload_folders_ajax');

/**
 * AJAX: invio record Social Specialist via email (solo utenti loggati).
 * Expects: invia_record_nonce, email, body (HTML tabella), optional subject.
 */
function soc_spec_invia_record_ajax() {
    header( 'Content-Type: application/json; charset=utf-8' );
    if ( ! is_user_logged_in() ) {
        wp_send_json_error( array( 'message' => 'Accesso non autorizzato. Esegui di nuovo l\'accesso.' ) );
    }
    $nonce = isset( $_POST['invia_record_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['invia_record_nonce'] ) ) : '';
    if ( ! wp_verify_nonce( $nonce, 'soc_spec_invia_record' ) ) {
        wp_send_json_error( array( 'message' => 'Sicurezza: richiesta non valida.' ) );
    }
    $email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
    if ( ! is_email( $email ) ) {
        wp_send_json_error( array( 'message' => 'Indirizzo email non valido.' ) );
    }
    $body_raw = isset( $_POST['body'] ) ? wp_unslash( $_POST['body'] ) : '';
    $body = is_string( $body_raw ) ? wp_kses_post( $body_raw ) : '';
    if ( $body === '' ) {
        wp_send_json_error( array( 'message' => 'Nessun contenuto da inviare (nessuna riga visibile?).' ) );
    }
    $subject = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : 'Record Social Specialist';
    if ( $subject === '' ) {
        $subject = 'Record Social Specialist';
    }
    $html = '<!DOCTYPE html><html><head><meta charset="utf-8"></head><body>';
    $html .= '<p>In allegato i record Social Specialist richiesti.</p>';
    $html .= $body;
    $html .= '</body></html>';
    try {
        if ( ! class_exists( 'NotificationCenter' ) ) {
            require_once get_template_directory() . '/includes/NotificationCenter.php';
        }
        $notification = new NotificationCenter();
        $result = $notification->send( array(
            'to'      => array( $email ),
            'subject' => $subject,
            'body'    => $html,
        ) );
        if ( ! empty( $result['success'] ) ) {
            wp_send_json_success( array( 'message' => 'Email inviata con successo.' ) );
        }
        $err_msg = isset( $result['message'] ) ? $result['message'] : 'Errore nell\'invio dell\'email.';
        $err_data = array( 'message' => $err_msg );
        if ( ! empty( $result['error_info'] ) ) {
            $err_data['error_info'] = $result['error_info'];
        }
        if ( function_exists( 'error_log' ) ) {
            error_log( 'soc_spec_invia_record: ' . $err_msg . ' | ' . ( isset( $result['error_info'] ) ? $result['error_info'] : '' ) );
        }
        wp_send_json_error( $err_data );
    } catch ( Exception $e ) {
        wp_send_json_error( array(
            'message'    => 'Errore durante l\'invio.',
            'error_info' => $e->getMessage(),
        ) );
    }
}
add_action( 'wp_ajax_soc_spec_invia_record', 'soc_spec_invia_record_ajax' );

/*--- INIZIO SISTEMA OTP ---*/
// Carica OTPManager
require_once(get_template_directory() . '/includes/OTPManager.php');

// Crea la tabella OTP all'attivazione del tema
function create_otp_table() {
    $otp_manager = new OTPManager();
    $otp_manager->createTable();
}
add_action('after_switch_theme', 'create_otp_table');

// Crea la tabella anche al caricamento se non esiste (per sicurezza)
function ensure_otp_table_exists() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'otp_codes';
    
    // Verifica se la tabella esiste
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        $otp_manager = new OTPManager();
        $otp_manager->createTable();
    }
}
add_action('init', 'ensure_otp_table_exists');

/*---- FINE SISTEMA OTP ----*/

/*---- INIZIO CENTRO NOTIFICHE ----*/
// Carica NotificationCenter per gestione centralizzata delle email
require_once(get_template_directory() . '/includes/NotificationCenter.php');

/**
 * Funzione helper globale per inviare notifiche email
 * 
 * Esempio di utilizzo:
 * send_notification([
 *     'to' => ['email1@example.com', 'email2@example.com'],
 *     'subject' => 'Titolo email',
 *     'body' => '<h1>Contenuto HTML</h1><p>Può contenere <a href="...">link</a></p>'
 * ]);
 * 
 * @param array $params Parametri dell'email (vedi NotificationCenter::send())
 * @return array Risultato dell'invio
 */
function send_notification($params) {
    $notification = new NotificationCenter();
    return $notification->send($params);
}

/**
 * Funzione helper per inviare notifiche a utenti WordPress per ruolo
 * 
 * Esempio di utilizzo:
 * send_notification_to_roles(['administrator', 'agentehr'], 'Titolo', '<p>Contenuto</p>');
 * 
 * @param array|string $roles Ruolo/i WordPress
 * @param string $subject Oggetto email
 * @param string $body Corpo email HTML
 * @param array $options Opzioni aggiuntive
 * @return array Risultato dell'invio
 */
function send_notification_to_roles($roles, $subject, $body, $options = array()) {
    $notification = new NotificationCenter();
    return $notification->sendToRoles($roles, $subject, $body, $options);
}
/*---- FINE CENTRO NOTIFICHE ----*/

/*---- INIZIO VERIFICA SCADENZE RISORSE ----*/
/**
 * Funzione condivisa per verificare le scadenze dei contratti delle risorse
 * Restituisce un array con tutte le risorse che hanno scadenze < 14 giorni
 *
 * @return array Array di risorse in scadenza con i seguenti campi:
 *   - id: ID della risorsa
 *   - nome: Nome completo della risorsa
 *   - giorni: Giorni assoluti di differenza
 *   - giorniRel: Giorni relativi con segno (+/-)
 *   - scadenza: Data di scadenza (formato YYYY-MM-DD)
 *   - scaduto: true se già scaduto, false se in scadenza
 */
function verifica_scadenze_risorse() {
    // Recupera tutte le risorse
    $the_queryRisorse = new WP_Query( array( 'post_type' => 'risorse', 'post_status' => 'publish', 'posts_per_page' => -1 ) );

    if ( !$the_queryRisorse->have_posts() ) {
        return array();
    }

    $risorseInScadenza = array();
    $oggi = date_create("Today");

    while ( $the_queryRisorse->have_posts() ) {
        $the_queryRisorse->the_post();
        $risorsaId = get_the_ID();
        $risorsaNome = get_post_meta($risorsaId, 'risorsaNome', true);
        $risorsaCognome = get_post_meta($risorsaId, 'risorsaCognome', true);
        $risorsaDataScadenzaContratto = get_post_meta($risorsaId, 'risorsaDataScadenzaContratto', true);

        // Verifica se la data di scadenza esiste e non è vuota
        if ($risorsaDataScadenzaContratto && $risorsaDataScadenzaContratto != '') {
            $scadenza = date_create($risorsaDataScadenzaContratto);

            if ($scadenza) {
                $deltaScadenza = date_diff($oggi, $scadenza);
                $delta = $deltaScadenza->format("%a");
                $deltaRel = $deltaScadenza->format("%R%a");

                // Verifica se la differenza è < 14 giorni (sia per scadenze future che passate)
                if (abs($delta) < 14) {
                    $nomeCompleto = trim($risorsaNome . ' ' . $risorsaCognome);
                    if ($nomeCompleto == '') {
                        $nomeCompleto = get_the_title();
                    }

                    $risorseInScadenza[] = array(
                        'id' => $risorsaId,
                        'nome' => $nomeCompleto,
                        'giorni' => $delta,
                        'giorniRel' => $deltaRel,
                        'scadenza' => $risorsaDataScadenzaContratto,
                        'scaduto' => ($scadenza < $oggi)
                    );
                }
            }
        }
    }
    wp_reset_postdata();

    return $risorseInScadenza;
}

/**
 * Verifica le scadenze delle risorse e invia notifiche email agli utenti HR e amministratori
 * 
 * Questa funzione combina la verifica delle scadenze con l'invio automatico di email
 * utilizzando il nuovo sistema NotificationCenter.
 * 
 * @param array $options Opzioni aggiuntive:
 *   - 'roles' (array): Ruoli WordPress a cui inviare (default: ['agentehr', 'administrator'])
 *   - 'send_if_empty' (bool): Invia email anche se non ci sono scadenze (default: false)
 * 
 * @return array Risultato dell'operazione:
 *   - 'success' (bool): true se l'operazione è riuscita
 *   - 'risorse_count' (int): Numero di risorse in scadenza trovate
 *   - 'email_sent' (bool): true se l'email è stata inviata
 *   - 'message' (string): Messaggio descrittivo
 */
function verifica_e_notifica_scadenze_risorse($options = array()) {
    // Opzioni predefinite
    $default_options = array(
        'roles' => array('agentehr', 'administrator'),
        'send_if_empty' => false
    );
    $options = array_merge($default_options, $options);
    
    // Verifica le scadenze
    $risorseInScadenza = verifica_scadenze_risorse();
    $risorseCount = count($risorseInScadenza);
    
    // Se non ci sono risorse in scadenza e non è richiesto l'invio vuoto, esci
    if ($risorseCount == 0 && !$options['send_if_empty']) {
        return array(
            'success' => true,
            'risorse_count' => 0,
            'email_sent' => false,
            'message' => 'Nessuna risorsa in scadenza trovata'
        );
    }
    
    // Prepara il corpo dell'email
    $oggetto = 'Avviso: Contratti risorse in scadenza';
    
    $corpoHTML = '<html><body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">';
    $corpoHTML .= '<div style="max-width: 800px; margin: 0 auto; padding: 20px;">';
    $corpoHTML .= '<h2 style="color: #dc3545;">Contratti Risorse in Scadenza</h2>';
    $corpoHTML .= '<p>Gentile utente,</p>';
    
    if ($risorseCount > 0) {
        $corpoHTML .= '<p>Si informa che sono presenti <strong>' . $risorseCount . ' risorsa/e</strong> con contratti in scadenza o già scaduti (entro 14 giorni).</p>';
        $corpoHTML .= '<table style="width: 100%; border-collapse: collapse; margin: 20px 0;">';
        $corpoHTML .= '<thead><tr style="background-color: #f8f9fa;">';
        $corpoHTML .= '<th style="padding: 12px; text-align: left; border: 1px solid #dee2e6;">Risorsa</th>';
        $corpoHTML .= '<th style="padding: 12px; text-align: left; border: 1px solid #dee2e6;">Data Scadenza</th>';
        $corpoHTML .= '<th style="padding: 12px; text-align: left; border: 1px solid #dee2e6;">Stato</th>';
        $corpoHTML .= '</tr></thead><tbody>';
        
        foreach ($risorseInScadenza as $risorsa) {
            $giorni = abs($risorsa['giorniRel']);
            $coloreStato = $risorsa['scaduto'] ? '#dc3545' : '#ffc107';
            $testoStato = '';
            
            if ($risorsa['scaduto']) {
                if ($giorni == 0) {
                    $testoStato = 'Scaduto oggi';
                } elseif ($giorni == 1) {
                    $testoStato = 'Scaduto da un giorno';
                } else {
                    $testoStato = 'Scaduto da ' . $giorni . ' giorni';
                }
            } else {
                if ($giorni == 0) {
                    $testoStato = 'Scade oggi';
                } elseif ($giorni == 1) {
                    $testoStato = 'Manca 1 giorno alla scadenza';
                } else {
                    $testoStato = 'Mancano ' . $giorni . ' giorni alla scadenza';
                }
            }
            
            // Formatta la data in formato italiano
            $dataScadenzaArray = explode("-", $risorsa['scadenza']);
            $dataScadenzaIta = $dataScadenzaArray[2] . "-" . $dataScadenzaArray[1] . "-" . $dataScadenzaArray[0];
            
            // Link alla risorsa
            $linkRisorsa = home_url('/risorsa?rsr=' . $risorsa['id']);
            
            $corpoHTML .= '<tr>';
            $corpoHTML .= '<td style="padding: 10px; border: 1px solid #dee2e6;"><a href="' . esc_url($linkRisorsa) . '" style="color: #007cba; text-decoration: none;">' . esc_html($risorsa['nome']) . '</a></td>';
            $corpoHTML .= '<td style="padding: 10px; border: 1px solid #dee2e6;">' . esc_html($dataScadenzaIta) . '</td>';
            $corpoHTML .= '<td style="padding: 10px; border: 1px solid #dee2e6; color: ' . $coloreStato . '; font-weight: bold;">' . esc_html($testoStato) . '</td>';
            $corpoHTML .= '</tr>';
        }
        
        $corpoHTML .= '</tbody></table>';
        $corpoHTML .= '<p style="margin-top: 20px;">Per maggiori dettagli, <a href="' . esc_url(home_url('/verifica-scadenze-risorse')) . '" style="color: #007cba; text-decoration: none;">accedi al sistema CRM</a>.</p>';
    } else {
        $corpoHTML .= '<p>Non ci sono risorse con contratti in scadenza nei prossimi 14 giorni.</p>';
    }
    
    $corpoHTML .= '<p style="margin-top: 10px; color: #666; font-size: 12px;">Questa è una email automatica generata dal sistema di verifica scadenze.</p>';
    $corpoHTML .= '</div></body></html>';
    
    // Invia la notifica usando il nuovo sistema
    $result = send_notification_to_roles(
        $options['roles'],
        $oggetto,
        $corpoHTML
    );
    
    // Aggiorna le opzioni WordPress con l'ultima verifica
    update_option('risorse_scadenze_ultima_verifica', current_time('mysql'));
    update_option('risorse_scadenze_count', $risorseCount);
    
    if ($result['success']) {
        return array(
            'success' => true,
            'risorse_count' => $risorseCount,
            'email_sent' => true,
            'message' => "Verifica completata. Trovate {$risorseCount} risorsa/e in scadenza. Email inviata con successo."
        );
    } else {
        return array(
            'success' => false,
            'risorse_count' => $risorseCount,
            'email_sent' => false,
            'message' => "Verifica completata. Trovate {$risorseCount} risorsa/e in scadenza. Errore nell'invio email: " . $result['message']
        );
    }
}
/*---- FINE VERIFICA SCADENZE RISORSE ----*/

/*---- Helper Social Specialist (usati da social-specialist.php) ----*/
if ( ! function_exists( 'soc_spec_format_mese_anno' ) ) {
    function soc_spec_format_mese_anno( $mmaaaa ) {
        $mmaaaa = trim( (string) $mmaaaa );
        if ( strlen( $mmaaaa ) < 6 ) {
            return $mmaaaa;
        }
        $mm   = substr( $mmaaaa, 0, 2 );
        $yyyy = substr( $mmaaaa, 2, 4 );
        $mesi = array( '01' => 'Gen', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr', '05' => 'Mag', '06' => 'Giu', '07' => 'Lug', '08' => 'Ago', '09' => 'Set', '10' => 'Ott', '11' => 'Nov', '12' => 'Dic' );
        return isset( $mesi[ $mm ] ) ? $mesi[ $mm ] . ' ' . $yyyy : $mm . '/' . $yyyy;
    }
}
if ( ! function_exists( 'soc_spec_parse_csv' ) ) {
    function soc_spec_parse_csv( $str ) {
        if ( $str === '' || $str === null ) {
            return array();
        }
        return array_map( 'trim', explode( ',', (string) $str ) );
    }
}
if ( ! function_exists( 'soc_spec_val_at' ) ) {
    function soc_spec_val_at( $arr, $i ) {
        return isset( $arr[ $i ] ) ? $arr[ $i ] : '';
    }
}
if ( ! function_exists( 'soc_spec_mese_anno_sort_key' ) ) {
    function soc_spec_mese_anno_sort_key( $mmaaaa ) {
        $mmaaaa = trim( (string) $mmaaaa );
        if ( strlen( $mmaaaa ) < 6 ) {
            return '000000';
        }
        return substr( $mmaaaa, 2, 4 ) . substr( $mmaaaa, 0, 2 );
    }
}
if ( ! function_exists( 'soc_spec_mese_anno_to_display' ) ) {
    function soc_spec_mese_anno_to_display( $mmaaaa ) {
        $mmaaaa = trim( (string) $mmaaaa );
        if ( strlen( $mmaaaa ) < 6 ) {
            return $mmaaaa;
        }
        return substr( $mmaaaa, 0, 2 ) . '/' . substr( $mmaaaa, 2, 4 );
    }
}
if ( ! function_exists( 'soc_spec_mesi_riepilogo' ) ) {
    /**
     * Dato un array di mese_anno (MMYYYY), restituisce stringa con mesi in ordine cronologico,
     * anno mostrato una sola volta alla fine dei mesi dello stesso anno (es. "Gen, Feb, Mar 2024, Apr 2025").
     */
    function soc_spec_mesi_riepilogo( $mesi_arr ) {
        $mesi_arr = array_filter( array_map( 'trim', (array) $mesi_arr ) );
        if ( empty( $mesi_arr ) ) {
            return '—';
        }
        $mesi_nomi = array( '01' => 'Gen', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr', '05' => 'Mag', '06' => 'Giu', '07' => 'Lug', '08' => 'Ago', '09' => 'Set', '10' => 'Ott', '11' => 'Nov', '12' => 'Dic' );
        usort( $mesi_arr, function( $a, $b ) {
            return strcmp( soc_spec_mese_anno_sort_key( $a ), soc_spec_mese_anno_sort_key( $b ) );
        } );
        $by_year = array();
        foreach ( $mesi_arr as $mmaaaa ) {
            if ( strlen( $mmaaaa ) < 6 ) {
                continue;
            }
            $yyyy = substr( $mmaaaa, 2, 4 );
            $mm   = substr( $mmaaaa, 0, 2 );
            if ( ! isset( $by_year[ $yyyy ] ) ) {
                $by_year[ $yyyy ] = array();
            }
            $by_year[ $yyyy ][] = isset( $mesi_nomi[ $mm ] ) ? $mesi_nomi[ $mm ] : $mm;
        }
        $parts = array();
        foreach ( $by_year as $anno => $nomi ) {
            $parts[] = implode( ', ', $nomi ) . ' ' . $anno;
        }
        return implode( ', ', $parts );
    }
}
/*---- FINE Helper Social Specialist ----*/