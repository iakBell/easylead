 <?php
add_action('after_setup_theme', 'yon_setup');

// //* INIZIO PERSONALIZZAZIONE LOGO NEL LOGIN

// //* Personalizzare l'immagine nella pagina di login
function custom_loginlogo() {
    echo '<style type="text/css">
    h1 a {background-image: url(https://edg-crm.it/wp-content/uploads/logo-easy-lead.png) !important;background-size:100% auto !important;width:100% !important;background-repeat:no-repeat !important;background-position:center !important; }
    #loginform {border:none !important;border-radius: 12px !important;box-shadow: rgba(0, 0, 0, 0.15) 0px 8px 16px 0px;position: relative !important;padding:16px !important;padding-bottom: 70px !important;}
    #user_login, #user_pass {border: none !important;border-bottom: 1px solid #ccc !important;border-radius: 0 !important;font-size:18px !important;font-weight:600 !important}
    #wp-submit {background-color:#0047B2 !important;border-radius:50px !important;font-weight:600 !important;text-transform:uppercase !important;position: absolute !important;bottom: 0 !important;width: 100% !important;left: 0 !important;border-radius: 0 0 12px 12px !important;padding: 4px !important;font-size:14px !important}

    label {color:#898989 !important;}
    </style>';
    }
    add_action('login_head', 'custom_loginlogo');
    
    //* Personalizzare il link dell'immagine nella pagina di login
    function custom_loginlogo_url($url) {
        return 'https://www.fit-land.it/';
    }
    add_filter( 'login_headerurl', 'custom_loginlogo_url' );
    
    //* Personalizzare title tag image
    function custom_login_title() {
        return get_option( 'blogname' );
    }
    add_filter( 'login_headertitle', 'custom_login_title' );
// //* FINE PERSONALIZZAZIONE LOGO NEL LOGIN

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
add_role( 'acquirente', 'Acquirente', get_role( 'subscriber' )->capabilities );//IL CLIENTE FINALE SEGNATO IN UNO DEI LEAD DELLE CAMPAGNE
add_role( 'amministrazione', 'Amministrazione', get_role( 'subscriber' )->capabilities );//L'AMMINISTRATORE/OPERATORE CHE CREA LE CAMPAGNE E FA ASSISTENZA
add_role( 'osservatore', 'Osservatore', get_role( 'subscriber' )->capabilities );//L'AMMINISTRATORE/OPERATORE CHE CREA LE CAMPAGNE E FA ASSISTENZA
add_role( 'gestore', 'Gestore', get_role( 'subscriber' )->capabilities );// I NOSTRI PARTNER NELLE CAMPAGNE, AGENTI, RESELLER, ECC.
add_role( 'reseller', 'Reseller', get_role( 'subscriber' )->capabilities );// I NOSTRI PARTNER NELLE CAMPAGNE, AGENTI, RESELLER, ECC.
add_role( 'agente', 'Agente', get_role( 'subscriber' )->capabilities );//IL PROCACCIATORE SI LEADS CHE APPARE COME 'AUTORE' DEL LEAD
add_action('init', function() { //risolvo l’errore if is_user_logged_in()
    if (is_user_logged_in() && is_admin()) { //solo se si trova nel backend
        $user = wp_get_current_user();
        $ruolo = $user->roles[0];
        // if ($ruolo == "negozio") {
        //     wp_redirect('/elenco-leads');
        //     exit;
        // }
        if ($ruolo == "acquirente") {
            wp_redirect('/dashboard');
            exit;
        }
        if ($ruolo == "amministrazione") {
            wp_redirect('/dashboard');
            exit;
        }
        if ($ruolo == "osservatore") {
            wp_redirect('/dashboard');
            exit;
        }
        if ($ruolo == "gestore") {
            wp_redirect('/dashboard');
            exit;
        }
        if ($ruolo == "reseller") {
            wp_redirect('/dashboard');
            exit;
        }
        if ($ruolo == "agente") {
            wp_redirect('/elenco-leads');
            exit;
        }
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
        'supports' => array('title'),
        'menu_icon' => 'dashicons-editor-quote',
        )
    );
}
add_action('init', 'create_emittenti');
/*---- FINE EMITTENTI ----*/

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
        'supports' => array('title'),
        'menu_icon' => 'dashicons-list-view',
        )
    );
}
add_action('init', 'create_prodotti');
/*---- FINE PRODOTTO ----*/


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

    $docLead = get_post_meta($post->ID, 'docLead', true);
    
    ?>
      
      
      <div style="padding:8px;background-color:#padding:8px;background-color: #d3efd6;">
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
        <?php echo "<p style='margin:0 8px 16px 8px'><a href='/wp-admin/post.php?post=".$campagnaLeadID."&action=edit' target='_blank'>Modifica la campagna ".$campagnaLeadID."</a></p>";?>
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
        <p style="margin:0 0 4px 8px"><strong>File</strong></p>
        <input style="width: 100%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 4px 8px" name="docLead" value="<?php echo $docLead; ?>" id="docLead">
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
    $docLead_a = sanitize_text_field( $_POST['docLead'] );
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
    update_post_meta( $post_id, 'docLead', $docLead_a );
    update_post_meta( $post_id, 'codDestCliente', $codDestCliente_a );
    update_post_meta( $post_id, 'pecCliente', $pecCliente_a );

       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataL' );
  /*---FINE CAMPI PERSONALIZZATI PER LEADS---*/

    function aggiung_js_admin() {
    wp_register_script( 'aggiorna_aggiungi_js_admin', '/wp-content/themes/yon/js/comandi-admin.js', array( 'jquery' ), '1.0', true );
    wp_enqueue_script( 'aggiorna_aggiungi_js_admin' );
}

add_action( 'admin_enqueue_scripts', 'aggiung_js_admin' );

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
                    $agente_queryLand = new WP_User_Query( array( 'meta_key' => 'reseller', 'meta_value' => $resellerLanding, 'meta_compare' => '=',  'role' => 'agente') );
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
            $ruoliDisp = ["gestore","agente","osservatore","reseller"];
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

    $listaResellerCampagnaArray = explode("|", $listaResellerCampagna);
    $listaResellerCampagnaArrayTot = count($listaResellerCampagnaArray);
    
    $listaAgentiCampagnaArray = explode("|", $listaAgentiCampagna);
    $listaAgentiCampagnaArrayTot = count($listaAgentiCampagnaArray);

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
        
        <p style="margin:8px 0 8px 8px"><strong>Reseller e agenti</strong> <span id="salvaResAge" style="color:#f00;font-weight:700;display:none;"><em>Modifiche non salvate: premi il bottone Aggiorna</em></span></p>
        <?php $listaReseller = get_users( array( 'role' => 'reseller' ) );?>
        <div style="margin: 0 0 20px 20px">
            <?php
            $resN=0;
            foreach($listaReseller as $reseller) {
                echo '<div style="display:flex;flex-direction:column;padding-bottom:8px;margin-bottom:8px" class="bloccoResellerAgenti">';
                echo '<div style="display:flex;border-bottom:1px solid #ccc;justify-content:start;align-items:center;padding-bottom:8px;margin: 0 0 0 0"><div style="width:20%;margin:0 20px 0 0">'.$reseller->display_name.'</div>';
                $resPresente = 0;
                for ($res = 0; $res <= $listaResellerCampagnaArrayTot; $res++) {
                    if ($reseller->display_name == $listaResellerCampagnaArray[$res]) {
                        $resPresente = 1;
                    }
                }
                // echo '<select id="res_'.$resN.'" name="res_'.$resN.'" class="selRes" onchange="attivaAgenti(this,'.$listaResellerCampagnaArrayTot.')">';
                echo '<select id="res_'.$resN.'" name="res_'.$resN.'" class="selRes">';
                if($resPresente ==1) {
                    echo '<option value="'.$reseller->display_name.'" selected>Abilitato</option>';
                    echo '<option value="0">Disabilitato</option>';
                } else {
                    echo '<option value="0" selected>Disabilitato</option>';
                    echo '<option value="'.$reseller->display_name.'">Abilitato</option>';
                }
                echo '</select></div>';
                $resPresente = 0;
                $agente_query = new WP_User_Query( array( 'meta_key' => 'reseller', 'meta_value' => $reseller->display_name, 'meta_compare' => '=',  'role' => 'agente') );
                if ( ! empty( $agente_query->get_results() ) ) {
                    $agN=0;
                    foreach ( $agente_query->get_results() as $agenteQ ) {
                        echo '<div style="display:flex;justify-content:start;align-items:center;border-bottom:1px solid #ccc;margin:0 12px;padding:4px 0 4px 0"><div style="width:20%;margin:4px 0 8px 8px">'.$agenteQ->display_name.'</div>';
                        $agePresente = 0;
                        for ($age = 0; $age <= $listaAgentiCampagnaArrayTot; $age++) {
                            if ($agenteQ->display_name == $listaAgentiCampagnaArray[$age]) {
                                $agePresente = 1;
                            }
                        }
                        // echo '<select id="age_'.$resN.'_'.$agN.'" name="age_'.$resN.'_'.$agN.'" style="margin:4px 12px 4px 20px;" class="selAge" onchange="attivaAgente('.$resN.','.$agN.')">';
                        echo '<select id="age_'.$resN.'_'.$agN.'" name="age_'.$resN.'_'.$agN.'" style="margin:4px 12px 4px 20px;" class="selAge">';
                        if($agePresente ==1) {
                            echo '<option value="'.$agenteQ->user_login.'" selected>Abilitato</option>';
                            echo '<option value="0">Disabilitato</option>';
                        } else {
                            echo '<option value="0" selected>Disabilitato</option>';
                            echo '<option value="'.$agenteQ->user_login.'">Abilitato</option>';
                        }
                        echo '</select></div>';
                        $agN++;
                    }
                } else {
                    echo 'Non ho trovato agenti collegati al reseller selezionato. Aggiungi utenti di tipo agente e collegali al reseller selezionato<br>';
                }
                $resN++;
                echo '</div>';
            }
            ?>
        </div>
        <input type="text" name="listaResellerCampagna" id="listaResellerCampagna" value="<?php echo $listaResellerCampagna; ?>" style="width:100%"><br>
        <input type="text" name="listaAgentiCampagna" id="listaAgentiCampagna" value="<?php echo $listaAgentiCampagna; ?>" style="width:100%">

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
    $prevEmitt = get_post_meta($post->ID, 'prevEmitt', true);
    $prevKli = get_post_meta($post->ID, 'prevKli', true);
    $prevNumero = get_post_meta($post->ID, 'prevNumero', true);
    $prevAnno = get_post_meta($post->ID, 'prevAnno', true);
    $prevData = get_post_meta($post->ID, 'prevData', true);
    $prevStato = get_post_meta($post->ID, 'prevStato', true);
    $prevLeadRif = get_post_meta($post->ID, 'prevLeadRif', true);
    $prevContrRif = get_post_meta($post->ID, 'prevContrRif', true);
    $prevElencoProd = get_post_meta($post->ID, 'prevElencoProd', true);
    $prevElencoQtaProd = get_post_meta($post->ID, 'prevElencoQtaProd', true);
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
            <p style="margin:0 0 0 8px;width:25%"><strong>Elenco quantità prodotti (1,2,...)</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prevElencoQtaProd" value="<?php echo $prevElencoQtaProd; ?>" id="prevElencoQtaProd" type="text">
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
            $the_queryLeads = new WP_Query( array( 'post_type' => 'leads', 'post_status' => 'publish', 'meta_key' =>'statoLead', 'meta_value' => 'Accettato' ) );//carico tutte le campagne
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
    $prevAutore_a = sanitize_text_field( $_POST['prevAutore'] );
    $prevKli_a = sanitize_text_field( $_POST['prevKli'] );
    $prevEmitt_a = sanitize_text_field( $_POST['prevEmitt'] );
    $prevNumero_a = sanitize_text_field( $_POST['prevNumero'] );
    $prevAnno_a = sanitize_text_field( $_POST['prevAnno'] );
    $prevData_a = sanitize_text_field( $_POST['prevData'] );
    $prevElencoProd_a = sanitize_text_field( $_POST['prevElencoProd'] );
    $prevElencoQtaProd_a = sanitize_text_field( $_POST['prevElencoQtaProd'] );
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
    update_post_meta( $post_id, 'prevAutore', $prevAutore_a );
    update_post_meta( $post_id, 'prevEmitt', $prevEmitt_a );
    update_post_meta( $post_id, 'prevKli', $prevKli_a );
    update_post_meta( $post_id, 'prevNumero', $prevNumero_a );
    update_post_meta( $post_id, 'prevAnno', $prevAnno_a );
    update_post_meta( $post_id, 'prevData', $prevData_a );
    update_post_meta( $post_id, 'prevElencoProd', $prevElencoProd_a );
    update_post_meta( $post_id, 'prevElencoQtaProd', $prevElencoQtaProd_a );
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
    $emittCodDest = get_post_meta($post->ID, 'emittCodDest', true);
    $emittPrevAnni = get_post_meta($post->ID, 'emittPrevAnni', true);
    $emittPrevNumeri = get_post_meta($post->ID, 'emittPrevNumeri', true);
    $emittContrAnni = get_post_meta($post->ID, 'emittContrAnni', true);
    $emittContrNumeri = get_post_meta($post->ID, 'emittContrNumeri', true);
    $emittElencoUtenti = get_post_meta($post->ID, 'emittElencoUtenti', true);
    $emittFidToken = get_post_meta($post->ID, 'emittFidToken', true);
    $emittFidID = get_post_meta($post->ID, 'emittFidID', true);
    $emittFicEmail = get_post_meta($post->ID, 'emittFicEmail', true);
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
    $emittCodDest_a = sanitize_text_field( $_POST['emittCodDest'] );
    $emittPrevAnni_a = sanitize_text_field( $_POST['emittPrevAnni'] );
    $emittPrevNumeri_a = sanitize_text_field( $_POST['emittPrevNumeri'] );
    $emittContrAnni_a = sanitize_text_field( $_POST['emittContrAnni'] );
    $emittContrNumeri_a = sanitize_text_field( $_POST['emittContrNumeri'] );
    $emittElencoUtenti_a = sanitize_text_field( $_POST['emittElencoUtenti'] );
    $emittFidToken_a = sanitize_text_field( $_POST['emittFidToken'] );
    $emittFidID_a = sanitize_text_field( $_POST['emittFidID'] );
    $emittFicEmail_a = sanitize_text_field( $_POST['emittFicEmail'] );
    
    update_post_meta( $post_id, 'emittNome', $emittNome_a );
    update_post_meta( $post_id, 'emittPiva', $emittPiva_a );
    update_post_meta( $post_id, 'emittIndirizzo', $emittIndirizzo_a );
    update_post_meta( $post_id, 'emittCap', $emittCap_a );
    update_post_meta( $post_id, 'emittCitta', $emittCitta_a );
    update_post_meta( $post_id, 'emittProv', $emittProv_a );
    update_post_meta( $post_id, 'emittCF', $emittCF_a );
    update_post_meta( $post_id, 'emittCodDest', $emittCodDest_a );
    update_post_meta( $post_id, 'emittPrevAnni', $emittPrevAnni_a );
    update_post_meta( $post_id, 'emittPrevNumeri', $emittPrevNumeri_a );
    update_post_meta( $post_id, 'emittContrAnni', $emittContrAnni_a );
    update_post_meta( $post_id, 'emittContrNumeri', $emittContrNumeri_a );
    update_post_meta( $post_id, 'emittElencoUtenti', $emittElencoUtenti_a );
    update_post_meta( $post_id, 'emittFidToken', $emittFidToken_a );
    update_post_meta( $post_id, 'emittFidID', $emittFidID_a );
    update_post_meta( $post_id, 'emittFicEmail', $emittFicEmail_a );
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataEMITTENTI' );

/*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: EMITTENTI ---------------------------*/

/*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: CONTRATTI ----------------*/
 
function campi_personalizzati_inner_custom_box_contratti( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_contratti', 'campi_personalizzati_inner_custom_box_contratti_nonce' );
  
    $contrattoNumero = get_post_meta($post->ID, 'contrattoNumero', true);
    $contrattoAnno = get_post_meta($post->ID, 'contrattoAnno', true);
    $contrattoCliente = get_post_meta($post->ID, 'contrattoCliente', true);
    $contrattoEmittente = get_post_meta($post->ID, 'contrattoEmittente', true);
    $contrattoDataInizio = get_post_meta($post->ID, 'contrattoDataInizio', true);
    $contrattoDurata = get_post_meta($post->ID, 'contrattoDurata', true);
    $contrattoFrequenza = get_post_meta($post->ID, 'contrattoFrequenza', true);
    $contrattoPartenza = get_post_meta($post->ID, 'contrattoPartenza', true);
    $contrattoFine = get_post_meta($post->ID, 'contrattoFine', true);
    $contrattoModPagamento = get_post_meta($post->ID, 'contrattoModPagamento', true);
    $contrattoModPagamentoNome = get_post_meta($post->ID, 'contrattoModPagamentoNome', true);
    $contrattoElencoIdProdotti = get_post_meta($post->ID, 'contrattoElencoIdProdotti', true);
    $contrattoElencoQtaProdotti = get_post_meta($post->ID, 'contrattoElencoQtaProdotti', true);
    $contrattoStato = get_post_meta($post->ID, 'contrattoStato', true);
    $contrattoPrevRif = get_post_meta($post->ID, 'contrattoPrevRif', true);
    $contrattoRinnovo = get_post_meta($post->ID, 'contrattoRinnovo', true);
    $contrattoSconto = get_post_meta($post->ID, 'contrattoSconto', true);
    $contrattoTipoSconto = get_post_meta($post->ID, 'contrattoTipoSconto', true);
    $contrattoAutore = get_post_meta($post->ID, 'contrattoAutore', true);
    $contrattoTotImponibile = get_post_meta($post->ID, 'contrattoTotImponibile', true);
    $contrattoIva = get_post_meta($post->ID, 'contrattoIva', true);
    $contrattoMeseUT = get_post_meta($post->ID, 'contrattoMeseUT', true);
    $contrElencoAddon = get_post_meta($post->ID, 'contrElencoAddon', true);
    $contrElencoAddonRataPartenza = get_post_meta($post->ID, 'contrElencoAddonRataPartenza', true);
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
            <p style="margin:0 0 0 8px;width:25%"><strong>Data inizio fatturazione</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoDataInizio" value="<?php echo $contrattoDataInizio; ?>" class="regular-text" id="contrattoDataInizio" type="date">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data partenza contratto</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoPartenza" value="<?php echo $contrattoPartenza; ?>" class="regular-text" id="contrattoPartenza" type="date">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Data fine contratto</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoFine" value="<?php echo $contrattoFine; ?>" class="regular-text" id="contrattoFine" type="date">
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
                <p style="margin:0 0 0 8px;width:25%"><strong>Imposta dopo quanti mesi partirà la prima fattura, anche in caso di UNA TANTUM (Nota: questo valore deve essere minore o uguale alla frequenza)</strong></p>
                <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="contrattoMeseUT" value="<?php echo $contrattoMeseUT; ?>" class="regular-text" id="contrattoMeseUT" type="number" min="1" size="12">
                <p style="margin:0 0 0 8px;">mesi</p>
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
            $statoContrArray = ['Bozza','Emesso','Firmato','Iniziato','In essere','In scadenza','Disdetto','Rinnovato'];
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
    $contrattoModPagamento_a = sanitize_text_field( $_POST['contrattoModPagamento'] );
    $contrattoModPagamentoNome_a = sanitize_text_field( $_POST['contrattoModPagamentoNome'] );
    $contrattoElencoIdProdotti_a = sanitize_text_field( $_POST['contrattoElencoIdProdotti'] );
    $contrattoElencoQtaProdotti_a = sanitize_text_field( $_POST['contrattoElencoQtaProdotti'] );
    $contrattoStato_a = sanitize_text_field( $_POST['contrattoStato'] );
    $contrattoPrevRif_a = sanitize_text_field( $_POST['contrattoPrevRif'] );
    $contrattoRinnovo_a = sanitize_text_field( $_POST['contrattoRinnovo'] );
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
    update_post_meta( $post_id, 'contrattoModPagamento', $contrattoModPagamento_a );
    update_post_meta( $post_id, 'contrattoModPagamentoNome', $contrattoModPagamentoNome_a );
    update_post_meta( $post_id, 'contrattoElencoIdProdotti', $contrattoElencoIdProdotti_a );
    update_post_meta( $post_id, 'contrattoElencoQtaProdotti', $contrattoElencoQtaProdotti_a );
    update_post_meta( $post_id, 'contrattoStato', $contrattoStato_a );
    update_post_meta( $post_id, 'contrattoPrevRif', $contrattoPrevRif_a );
    update_post_meta( $post_id, 'contrattoRinnovo', $contrattoRinnovo_a );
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
            <p style="margin:0 0 0 8px;width:25%"><strong>Importo netto</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaImportoNetto" value="<?php echo $fatturaImportoNetto; ?>" class="regular-text" id="fatturaImportoNetto" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Saldo parziale</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaSaldoParzEuro" value="<?php echo $fatturaSaldoParzEuro; ?>" class="regular-text" id="fatturaSaldoParzEuro" type="number">
            <p style="margin-left:4px;">,</p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fatturaSaldoParzCent" value="<?php echo $fatturaSaldoParzCent; ?>" class="regular-text" id="fatturaSaldoParzCent" type="number" size="2">
            <p style="margin-left:8px;">€</p>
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
    
    update_post_meta( $post_id, 'fatturaStato', $fatturaStato_a );
    update_post_meta( $post_id, 'fatturaNum', $fatturaNum_a );
    update_post_meta( $post_id, 'fatturaContrRif', $fatturaContrRif_a );
    update_post_meta( $post_id, 'fatturaNotaInserimento', $fatturaNotaInserimento_a );
    update_post_meta( $post_id, 'fatturaNotaStorno', $fatturaNotaStorno_a );
    update_post_meta( $post_id, 'fatturaNotaGenerale', $fatturaNotaGenerale_a );
    update_post_meta( $post_id, 'fatturaDataEffettiva', $fatturaDataEffettiva_a );
    update_post_meta( $post_id, 'fatturaImportoNetto', $fatturaImportoNetto_a );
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
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataFATTURE' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: FATTURE ---------------------------*/

/*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: FORNITORI ----------------*/
 
function campi_personalizzati_inner_custom_box_fornitori( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_fornitori', 'campi_personalizzati_inner_custom_box_fornitori_nonce' );
  
    $fornitoreVisibile = get_post_meta($post->ID, 'fornitoreVisibile', true);
    // dati fiscali
    $fornitoreRagSoc = get_post_meta($post->ID, 'fornitoreRagSoc', true);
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
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Ragione Sociale</strong></p>
            <input style="border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="fornitoreRagSoc" value="<?php echo $fornitoreRagSoc;?>" class="regular-text" id="fornitoreRagSoc" type="text">
        </div>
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
    $fornitoreRagSoc_a = sanitize_text_field( $_POST['fornitoreRagSoc']);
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
    update_post_meta( $post_id, 'fornitoreRagSoc', $fornitoreRagSoc_a);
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
    
    update_post_meta( $post_id, 'listinoVisibile', $listinoVisibile_a );
    update_post_meta( $post_id, 'listinoFornitoreRif', $listinoFornitoreRif_a );
       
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

  /*-------------- INIZIO CAMPI PERSONALIZZATI PER CUSTOM POST: PRODOTTI ----------------*/
 
function campi_personalizzati_inner_custom_box_prodotti( $post ) {
    wp_nonce_field( 'campi_personalizzati_inner_custom_box_prodotti', 'campi_personalizzati_inner_custom_box_prodotti_nonce' );
  
    $prodNome = get_post_meta($post->ID, 'prodNome', true);
    $prodDescrizione = get_post_meta($post->ID, 'prodDescrizione', true);
    $prodCodice = get_post_meta($post->ID, 'prodCodice', true);
    $prodEAN = get_post_meta($post->ID, 'prodEAN', true);
    $prodPrezzo = get_post_meta($post->ID, 'prodPrezzo', true);
    $prodMarca = get_post_meta($post->ID, 'prodMarca', true);
    $prodListino = get_post_meta($post->ID, 'prodListino', true);
    $prodListinoArray = explode(",",$prodListino);
    $prodListinoArrayTot = count($prodListinoArray);
    $prodCategoria = get_post_meta($post->ID, 'prodCategoria', true);
    $prodTipologia = get_post_meta($post->ID, 'prodTipologia', true);
    $prodDisponibile = get_post_meta($post->ID, 'prodDisponibile', true);
    $prodIva = get_post_meta($post->ID, 'prodIva', true);
    if (!$prodIva || $prodIva == "") {
        $prodIva = "22";
    }

    ?>

    <div style="padding:8px;background-color:#efefef">
        <p style="margin:0 0 4px 0"><strong>DATI DEL PRODOTTO</strong></p>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Nome</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prodNome" value="<?php echo $prodNome; ?>" class="form-control" id="prodNome" type="text">
        </div>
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
            <p style="margin:0 0 0 8px;width:25%"><strong>Prezzo</strong><br><span style="font-size:12px;color:#f00"><em>(separa i decimali con . e non con , Es.: 10.90)</em></span></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prodPrezzo" value="<?php echo $prodPrezzo; ?>" class="form-control" id="prodPrezzo" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>IVA</strong><br><span style="font-size:12px;color:#f00"><em>(modificabile nei preventivi)</em></span></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prodIva" value="<?php echo $prodIva; ?>" class="form-control" id="prodIva" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Marca</strong></p>
            <input style="width: 70%; border: 1px solid #ddd; box-shadow: inset 0 1px 2px rgba(0,0,0,.07);margin:0 0 0 8px" name="prodMarca" value="<?php echo $prodMarca; ?>" class="form-control" id="prodMarca" type="text">
        </div>
        <div style="display:flex;justify-content:start;align-items:center;margin:0 0 12px 0">
            <p style="margin:0 0 0 8px;width:25%"><strong>Listini di riferimento</strong></p>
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
                echo "<option value='' selected>Scegli...</option>";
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
            if ($prodCategoria && $prodCategoria !="") {   
                $the_queryTipologie = new WP_Query( array( 'post_type' => 'tipologie', 'post_status' => 'publish', 'meta_key' => 'tipologiaKategoriaRif', 'meta_value' => $prodCategoria ) );//carico tutte le campagne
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
            } else {
                echo "<p style='margin:0 0 0 8px;width:25%'><em>Scegli prima una categoria</em></p>";
            }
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
                  'meta-box-campi_personalizzatiK',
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

    $prodNome_a = sanitize_text_field( $_POST['prodNome'] );
    $prodDescrizione_a = sanitize_text_field( $_POST['prodDescrizione'] );
    $prodCodice_a = sanitize_text_field( $_POST['prodCodice'] );
    $prodEAN_a = sanitize_text_field( $_POST['prodEAN'] );
    $prodPrezzo_a = sanitize_text_field( $_POST['prodPrezzo'] );
    $prodListino_a = sanitize_text_field( $_POST['prodListino'] );
    $prodCategoria_a = sanitize_text_field( $_POST['prodCategoria'] );
    $prodTipologia_a = sanitize_text_field( $_POST['prodTipologia'] );
    $prodMarca_a = sanitize_text_field( $_POST['prodMarca'] );
    $prodDisponibile_a = sanitize_text_field( $_POST['prodDisponibile'] );
    $prodIva_a = sanitize_text_field( $_POST['prodIva'] );
    
    update_post_meta( $post_id, 'prodNome', $prodNome_a );
    update_post_meta( $post_id, 'prodDescrizione', $prodDescrizione_a );
    update_post_meta( $post_id, 'prodCodice', $prodCodice_a );
    update_post_meta( $post_id, 'prodEAN', $prodEAN_a );
    update_post_meta( $post_id, 'prodPrezzo', $prodPrezzo_a );
    update_post_meta( $post_id, 'prodListino', $prodListino_a );
    update_post_meta( $post_id, 'prodCategoria', $prodCategoria_a );
    update_post_meta( $post_id, 'prodTipologia', $prodTipologia_a );
    update_post_meta( $post_id, 'prodMarca', $prodMarca_a );
    update_post_meta( $post_id, 'prodDisponibile', $prodDisponibile_a );
    update_post_meta( $post_id, 'prodIva', $prodIva_a );
       
  }
  add_action( 'save_post', 'campi_personalizzati_save_postdataPRODOTTI' );
  /*---------------------------- FINE CAMPI PERSONALIZZATI PER CUSTOM POST: PRODOTTI ---------------------------*/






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
if ( current_user_can( 'edit_user', $user_id ) )
update_user_meta( $user_id, 'reseller', $_POST['reseller'] );
update_user_meta( $user_id, 'cf', $_POST['cf'] );
update_user_meta( $user_id, 'indirizzo', $_POST['indirizzo'] );
update_user_meta( $user_id, 'comune', $_POST['comune'] );
update_user_meta( $user_id, 'cap', $_POST['cap'] );
update_user_meta( $user_id, 'provincia', $_POST['provincia'] );
update_user_meta( $user_id, 'telefono', $_POST['telefono'] );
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