<?php
/**
 * S3 Cartelle Functions
 * Funzioni helper per la gestione delle cartelle S3 usando post type WordPress
 */

// Previeni accesso diretto
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Ottiene lo slug S3 di una cartella (post type "cartelle")
 * 
 * @param int $cartella_id ID del post "cartelle"
 * @return string Slug S3 della cartella
 */
function get_s3_folder_slug($cartella_id) {
    if (!$cartella_id) {
        return '';
    }
    
    $slug = get_post_meta($cartella_id, 's3_folder_slug', true);
    
    if (empty($slug)) {
        // Genera slug dal titolo della cartella
        $title = get_the_title($cartella_id);
        if (empty($title)) {
            $post = get_post($cartella_id);
            if ($post) {
                $title = $post->post_title;
            }
        }
        
        if (!empty($title)) {
            if (function_exists('sanitize_file_name')) {
                $slug = sanitize_file_name($title);
            } else {
                $slug = strtolower($title);
                $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
                $slug = preg_replace('/-+/', '-', $slug);
                $slug = trim($slug, '-');
            }
            
            // Salva lo slug come meta field
            update_post_meta($cartella_id, 's3_folder_slug', $slug);
        }
    }
    
    return $slug;
}

/**
 * Ottiene il percorso S3 completo di una cartella (incluso parent se presente)
 * 
 * @param int $cartella_id ID del post "cartelle"
 * @return string Percorso completo S3 (es: "parent/child")
 */
function get_s3_folder_path($cartella_id) {
    if (!$cartella_id) {
        return '';
    }
    
    $post = get_post($cartella_id);
    if (!$post || $post->post_type !== 'cartelle') {
        return '';
    }
    
    $slug = get_s3_folder_slug($cartella_id);
    
    // Se ha un parent, costruisci il percorso completo
    if ($post->post_parent > 0) {
        $parent_path = get_s3_folder_path($post->post_parent);
        if (!empty($parent_path)) {
            return $parent_path . '/' . $slug;
        }
    }
    
    return $slug;
}

/**
 * Ottiene tutte le cartelle organizzate per gerarchia
 * 
 * @return array Array associativo con cartelle principali e sottocartelle
 */
function get_s3_cartelle_hierarchy() {
    $cartelle = get_posts(array(
        'post_type' => 'cartelle',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => 'title',
        'order' => 'ASC'
    ));
    
    $cartellePrincipali = array();
    $sottocartelle = array();
    
    foreach ($cartelle as $cartella) {
        $cartella_id = $cartella->ID;
        $cartella_nome = $cartella->post_title;
        $cartella_descr = $cartella->post_excerpt;
        $cartella_slug = get_s3_folder_slug($cartella_id);
        $cartella_path = get_s3_folder_path($cartella_id);
        
        $cartella_data = array(
            'id' => $cartella_id,
            'nome' => $cartella_nome,
            'slug' => $cartella_slug,
            'path' => $cartella_path,
            'descr' => $cartella_descr,
            'parent_id' => $cartella->post_parent
        );
        
        if ($cartella->post_parent == 0) {
            // Cartella principale
            $cartellePrincipali[$cartella_id] = $cartella_data;
        } else {
            // Sottocartella
            $parent_id = $cartella->post_parent;
            if (!isset($sottocartelle[$parent_id])) {
                $sottocartelle[$parent_id] = array();
            }
            $sottocartelle[$parent_id][$cartella_id] = $cartella_data;
        }
    }
    
    return array(
        'principali' => $cartellePrincipali,
        'sottocartelle' => $sottocartelle
    );
}

/**
 * Ottiene i file S3 di una cartella (solo file direttamente nella cartella, escludendo sottocartelle)
 * 
 * @param int $cartella_id ID del post "cartelle"
 * @param object $s3 Istanza di S3Manager
 * @return array Array di file S3
 */
function get_s3_files_by_cartella($cartella_id, $s3) {
    if (!$cartella_id || !$s3) {
        return array();
    }
    
    $cartella_path = get_s3_folder_path($cartella_id);
    if (empty($cartella_path)) {
        return array();
    }
    
    // Ottieni tutti i file da S3 usando il percorso della cartella
    // Questo include anche i file nelle sottocartelle
    $all_files = $s3->listFiles($cartella_path);
    
    // Filtra solo i file che appartengono direttamente a questa cartella
    // (escludendo quelli nelle sottocartelle)
    $files = array();
    $baseFolder = $s3->getBaseFolder();
    $cartella_prefix = $baseFolder . $cartella_path . '/';
    $cartella_prefix_length = strlen($cartella_prefix);
    
    // Ottieni tutte le sottocartelle di questa cartella per escludere i loro file
    $sottocartelle_ids = get_posts(array(
        'post_type' => 'cartelle',
        'post_parent' => $cartella_id,
        'post_status' => 'publish',
        'posts_per_page' => -1,
        'fields' => 'ids'
    ));
    
    $sottocartelle_paths = array();
    foreach ($sottocartelle_ids as $sottocartella_id) {
        $sottocartella_path = get_s3_folder_path($sottocartella_id);
        if (!empty($sottocartella_path)) {
            $sottocartelle_paths[] = $baseFolder . $sottocartella_path . '/';
        }
    }
    
        foreach ($all_files as $file) {
            $file_key = $file['key'];
            
            // Verifica che il file appartenga a questa cartella (inizia con il prefisso)
            if (strpos($file_key, $cartella_prefix) !== 0) {
                continue;
            }
            
            // Estrai il percorso relativo alla cartella
            $relative_path = substr($file_key, $cartella_prefix_length);
            
            // Se il percorso relativo contiene "/", il file è in una sottocartella
            if (strpos($relative_path, '/') !== false) {
                // Verifica se appartiene a una sottocartella conosciuta
                $is_in_subfolder = false;
                foreach ($sottocartelle_paths as $sottocartella_path) {
                    if (strpos($file_key, $sottocartella_path) === 0) {
                        $is_in_subfolder = true;
                        break;
                    }
                }
                if ($is_in_subfolder) {
                    continue; // Salta file nelle sottocartelle
                }
            }
            
            // Estrai il nome del file dalla chiave (ultima parte dopo l'ultimo "/")
            // Se il file non ha 'name', aggiungilo
            if (!isset($file['name'])) {
                $file['name'] = basename($file_key);
            }
            
            // Il file appartiene direttamente a questa cartella
            $files[] = $file;
        }
    
    return $files;
}

/**
 * Crea una nuova cartella S3 (post type "cartelle")
 * 
 * @param string $nome Nome della cartella
 * @param string $descr Descrizione della cartella
 * @param int $parent_id ID della cartella padre (0 per cartella principale)
 * @return int|WP_Error ID del post creato o WP_Error in caso di errore
 */
function create_s3_cartella($nome, $descr = '', $parent_id = 0) {
    if (empty($nome)) {
        return new WP_Error('empty_name', 'Il nome della cartella è obbligatorio');
    }
    
    // Verifica che non esista già una cartella con lo stesso nome nello stesso parent
    $existing = get_posts(array(
        'post_type' => 'cartelle',
        'post_status' => 'publish',
        'post_parent' => $parent_id,
        'title' => $nome,
        'posts_per_page' => 1
    ));
    
    if (!empty($existing)) {
        return new WP_Error('duplicate', 'Una cartella con questo nome esiste già');
    }
    
    // Crea il post
    $post_data = array(
        'post_title' => $nome,
        'post_excerpt' => $descr,
        'post_type' => 'cartelle',
        'post_status' => 'publish',
        'post_author' => get_current_user_id(),
        'post_parent' => $parent_id
    );
    
    $post_id = wp_insert_post($post_data);
    
    if (is_wp_error($post_id)) {
        return $post_id;
    }
    
    // Genera e salva lo slug S3
    $slug = get_s3_folder_slug($post_id);
    
    return $post_id;
}

/**
 * Trova una cartella per nome (case-insensitive)
 * 
 * @param string $nome Nome della cartella
 * @param int $parent_id ID della cartella padre (0 per cartella principale)
 * @return int|false ID del post o false se non trovato
 */
function find_s3_cartella_by_name($nome, $parent_id = 0) {
    if (empty($nome)) {
        return false;
    }
    
    $cartelle = get_posts(array(
        'post_type' => 'cartelle',
        'post_status' => 'publish',
        'post_parent' => $parent_id,
        'posts_per_page' => -1
    ));
    
    foreach ($cartelle as $cartella) {
        if (strcasecmp($cartella->post_title, $nome) === 0) {
            return $cartella->ID;
        }
    }
    
    return false;
}
