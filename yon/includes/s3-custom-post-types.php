<?php
/**
 * Registrazione Custom Post Types per Drive S3
 * 
 * Questo file deve essere incluso nel functions.php del tema
 * Aggiungi questa riga in functions.php:
 * require_once(get_template_directory() . '/includes/s3-custom-post-types.php');
 */

// Previeni accesso diretto
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Registra Custom Post Type: Cartelle S3
 */
function register_cartelle_s3_cpt() {
    $labels = array(
        'name' => 'Cartelle S3',
        'singular_name' => 'Cartella S3',
        'menu_name' => 'Cartelle S3',
        'add_new' => 'Aggiungi Cartella',
        'add_new_item' => 'Aggiungi Nuova Cartella',
        'edit_item' => 'Modifica Cartella',
        'new_item' => 'Nuova Cartella',
        'view_item' => 'Vedi Cartella',
        'search_items' => 'Cerca Cartelle',
        'not_found' => 'Nessuna cartella trovata',
        'not_found_in_trash' => 'Nessuna cartella nel cestino'
    );

    $args = array(
        'labels' => $labels,
        'public' => false,
        'publicly_queryable' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'cartella-s3'),
        'capability_type' => 'post',
        'has_archive' => false,
        'hierarchical' => false,
        'menu_position' => 25,
        'menu_icon' => 'dashicons-portfolio',
        'supports' => array('title', 'excerpt'),
        'show_in_rest' => false,
    );

    register_post_type('cartelle-s3', $args);
}
add_action('init', 'register_cartelle_s3_cpt');

/**
 * Registra Custom Post Type: File S3
 */
function register_file_s3_cpt() {
    $labels = array(
        'name' => 'File S3',
        'singular_name' => 'File S3',
        'menu_name' => 'File S3',
        'add_new' => 'Aggiungi File',
        'add_new_item' => 'Aggiungi Nuovo File',
        'edit_item' => 'Modifica File',
        'new_item' => 'Nuovo File',
        'view_item' => 'Vedi File',
        'search_items' => 'Cerca File',
        'not_found' => 'Nessun file trovato',
        'not_found_in_trash' => 'Nessun file nel cestino'
    );

    $args = array(
        'labels' => $labels,
        'public' => false,
        'publicly_queryable' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'file-s3'),
        'capability_type' => 'post',
        'has_archive' => false,
        'hierarchical' => false,
        'menu_position' => 26,
        'menu_icon' => 'dashicons-media-document',
        'supports' => array('title', 'author'),
        'show_in_rest' => false,
    );

    register_post_type('file-s3', $args);
}
add_action('init', 'register_file_s3_cpt');

/**
 * Aggiungi colonne personalizzate per File S3
 */
function add_file_s3_columns($columns) {
    $new_columns = array();
    $new_columns['cb'] = $columns['cb'];
    $new_columns['title'] = 'Nome File';
    $new_columns['cartella'] = 'Cartella';
    $new_columns['size'] = 'Dimensione';
    $new_columns['s3_key'] = 'Chiave S3';
    $new_columns['date'] = 'Data';
    
    return $new_columns;
}
add_filter('manage_file-s3_posts_columns', 'add_file_s3_columns');

/**
 * Popola colonne personalizzate per File S3
 */
function fill_file_s3_columns($column, $post_id) {
    switch ($column) {
        case 'cartella':
            $cartella_id = get_post_meta($post_id, 'cartella_id', true);
            if ($cartella_id) {
                $cartella = get_post($cartella_id);
                if ($cartella) {
                    echo esc_html($cartella->post_title);
                } else {
                    echo '<em>Cartella eliminata</em>';
                }
            } else {
                echo '-';
            }
            break;
            
        case 'size':
            $size = get_post_meta($post_id, 'file_size', true);
            if ($size) {
                echo number_format($size / 1024, 2) . ' KB';
            } else {
                echo '-';
            }
            break;
            
        case 's3_key':
            $key = get_post_meta($post_id, 's3_key', true);
            if ($key) {
                echo '<code class="font-12">' . esc_html($key) . '</code>';
            } else {
                echo '-';
            }
            break;
    }
}
add_action('manage_file-s3_posts_custom_column', 'fill_file_s3_columns', 10, 2);

/**
 * Aggiungi colonne personalizzate per Cartelle S3
 */
function add_cartelle_s3_columns($columns) {
    $new_columns = array();
    $new_columns['cb'] = $columns['cb'];
    $new_columns['title'] = 'Nome Cartella';
    $new_columns['num_files'] = 'N. File';
    $new_columns['description'] = 'Descrizione';
    $new_columns['date'] = 'Data';
    
    return $new_columns;
}
add_filter('manage_cartelle-s3_posts_columns', 'add_cartelle_s3_columns');

/**
 * Popola colonne personalizzate per Cartelle S3
 */
function fill_cartelle_s3_columns($column, $post_id) {
    switch ($column) {
        case 'num_files':
            $count = new WP_Query(array(
                'post_type' => 'file-s3',
                'post_status' => 'publish',
                'posts_per_page' => -1,
                'meta_query' => array(
                    array(
                        'key' => 'cartella_id',
                        'value' => $post_id,
                        'compare' => '='
                    )
                ),
                'fields' => 'ids'
            ));
            echo $count->found_posts;
            wp_reset_postdata();
            break;
            
        case 'description':
            $post = get_post($post_id);
            if ($post && !empty($post->post_excerpt)) {
                echo esc_html(wp_trim_words($post->post_excerpt, 10));
            } else {
                echo '-';
            }
            break;
    }
}
add_action('manage_cartelle-s3_posts_custom_column', 'fill_cartelle_s3_columns', 10, 2);

/**
 * Quando viene eliminato un post File S3, elimina anche da S3
 * (Opzionale - decommentare per attivare l'eliminazione automatica)
 */
/*
function delete_file_from_s3_on_post_delete($post_id) {
    $post = get_post($post_id);
    
    if ($post && $post->post_type === 'file-s3') {
        $s3_key = get_post_meta($post_id, 's3_key', true);
        
        if (!empty($s3_key)) {
            require_once(get_template_directory() . '/includes/S3Manager.php');
            $s3 = new S3Manager();
            
            if ($s3->isEnabled()) {
                $s3->deleteFile($s3_key);
            }
        }
    }
}
add_action('before_delete_post', 'delete_file_from_s3_on_post_delete');
*/

