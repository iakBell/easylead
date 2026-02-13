<?php
/**
 * File Manager Functions
 * Funzioni per la gestione di file e cartelle nel sistema
 */

// Previeni accesso diretto
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Ottiene tutte le cartelle con i relativi file (versione ottimizzata)
 * 
 * @param int $page Pagina corrente per la paginazione
 * @param int $per_page File per pagina
 * @return array Array associativo con dati delle cartelle
 */
function get_cartelle_with_files($page = 1, $per_page = 50) {
    // Cache per 5 minuti
    $cache_key = 'cartelle_with_files_' . $page . '_' . $per_page;
    $cached_data = wp_cache_get($cache_key, 'file_manager');
    
    if ($cached_data !== false) {
        return $cached_data;
    }

    global $wpdb;
    
    $cartelle_data = array(
        'cartelle' => array(),
        'total_files' => 0,
        'has_cartelle' => false,
        'pagination' => array(
            'current_page' => $page,
            'per_page' => $per_page,
            'total_pages' => 0
        )
    );

    // Query ottimizzata per ottenere cartelle e conteggio file in una sola query
    $offset = ($page - 1) * $per_page;
    
    $sql = "
        SELECT 
            p.ID as cartella_id,
            p.post_title as cartella_title,
            p.post_excerpt as cartella_description,
            COUNT(a.ID) as file_count,
            GROUP_CONCAT(
                CONCAT(a.ID, '|', a.post_title, '|', a.post_date, '|', a.guid, '|', a.post_mime_type)
                SEPARATOR '||'
            ) as files_data
        FROM {$wpdb->posts} p
        LEFT JOIN {$wpdb->posts} a ON a.post_parent = p.ID 
            AND a.post_type = 'attachment' 
            AND a.post_status = 'inherit'
        WHERE p.post_type = 'folder' 
            AND p.post_status = 'publish'
        GROUP BY p.ID, p.post_title, p.post_excerpt
        ORDER BY p.post_title ASC
        LIMIT %d OFFSET %d
    ";

    $results = $wpdb->get_results($wpdb->prepare($sql, $per_page, $offset));

    if (!empty($results)) {
        $cartelle_data['has_cartelle'] = true;
        
        foreach ($results as $result) {
            $files = array();
            
            // Processa i file se esistono
            if (!empty($result->files_data)) {
                $files_raw = explode('||', $result->files_data);
                foreach ($files_raw as $file_raw) {
                    if (!empty($file_raw)) {
                        $file_parts = explode('|', $file_raw);
                        if (count($file_parts) >= 5) {
                            $file_obj = new stdClass();
                            $file_obj->ID = intval($file_parts[0]);
                            $file_obj->post_title = $file_parts[1];
                            $file_obj->post_date = $file_parts[2];
                            $file_obj->guid = $file_parts[3];
                            $file_obj->post_mime_type = $file_parts[4];
                            $files[] = $file_obj;
                        }
                    }
                }
            }

            $cartelle_data['cartelle'][] = array(
                'id' => intval($result->cartella_id),
                'title' => $result->cartella_title,
                'description' => $result->cartella_description,
                'files' => $files,
                'file_count' => intval($result->file_count)
            );
            
            $cartelle_data['total_files'] += intval($result->file_count);
        }
    }

    // Calcola paginazione
    $total_cartelle = $wpdb->get_var("
        SELECT COUNT(*) 
        FROM {$wpdb->posts} 
        WHERE post_type = 'folder' 
        AND post_status = 'publish'
    ");
    
    $cartelle_data['pagination']['total_pages'] = ceil($total_cartelle / $per_page);
    
    // Cache per 5 minuti
    wp_cache_set($cache_key, $cartelle_data, 'file_manager', 300);
    
    return $cartelle_data;
}

/**
 * Formatta la dimensione del file in KB
 * 
 * @param int $filesize Dimensione in bytes
 * @return string Dimensione formattata
 */
function format_file_size($filesize) {
    if (!$filesize) return '0 kb';
    
    $size_in_kb = $filesize / 1000;
    return number_format($size_in_kb, 0, '', '') . ' kb';
}

/**
 * Ottiene l'icona per il tipo di file
 * 
 * @param string $filename Nome del file
 * @return string Classe CSS per l'icona
 */
function get_file_icon($filename) {
    $icone = array(
        'xls' => '-xls',
        'xlsx' => '-xls', 
        'csv' => '-csv',
        'pdf' => '-pdf',
        'doc' => '-doc',
        'docx' => '-doc',
        'ppt' => '-ppt',
        'pptx' => '-ppt',
        'rtf' => '-text',
        'txt' => '-text',
        'plain' => '-text',
        'mp3' => '-audio',
        'mpeg' => '-video',
        'quicktime' => '-video',
        'mp4' => '-video'
    );
    
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return isset($icone[$extension]) ? $icone[$extension] : '-text';
}

/**
 * Verifica se un file può avere un'anteprima
 * 
 * @param string $filename Nome del file
 * @param object $attachment Oggetto attachment WordPress
 * @return bool True se può avere anteprima
 */
function can_show_preview($filename, $attachment) {
    $image_extensions = array('jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp');
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    // Non mostrare anteprima per PDF
    if ($extension === 'pdf') {
        return false;
    }
    
    // Mostra anteprima solo per immagini
    return in_array($extension, $image_extensions) && wp_get_attachment_image($attachment->ID, 'thumbnail');
}

/**
 * Genera HTML per l'anteprima del file
 * 
 * @param object $attachment Oggetto attachment WordPress
 * @param string $filename Nome del file
 * @return string HTML dell'anteprima
 */
function generate_file_preview_html($attachment, $filename) {
    if (can_show_preview($filename, $attachment)) {
        $anteprima = $attachment->guid;
        return "<div class='ratio ratio-1x1 overflow-hidden' style='width:80px'>
                    <a href='" . esc_url($anteprima) . "' target='_blank' data-lightbox='image-1'>
                        <img src='" . esc_url($anteprima) . "' class='img-fluid'>
                    </a>
                </div>";
    } else {
        $icon_class = get_file_icon($filename);
        return "<p style='width:80px' class='text-uppercase text-center font-12 bg-light py-4 mb-0'>
                    <i class='ph ph-file{$icon_class} font-30 testo-brand'></i>
                </p>";
    }
}

/**
 * Genera HTML per le azioni del file
 * 
 * @param object $attachment Oggetto attachment WordPress
 * @param string $filename Nome del file
 * @return string HTML delle azioni
 */
function generate_file_actions_html($attachment, $filename) {
    $can_preview = can_show_preview($filename, $attachment);
    $file_id = $attachment->ID;
    
    $html = '<div class="d-flex justify-content-start align-items-center">';
    
    // Bottone anteprima
    if ($can_preview) {
        $html .= '<a href="' . esc_url($attachment->guid) . '" target="_blank" class="bottoncino-brand" data-lightbox="image-1" title="Vedi anteprima">
                    <i class="ph ph-eye"></i>
                  </a>';
    } else {
        $html .= '<button type="button" class="bottoncino-grigio" title="Anteprima non disponibile">
                    <i class="ph ph-eye"></i>
                  </button>';
    }
    
    // Bottone download
    $html .= '<a href="' . esc_url($attachment->guid) . '" download class="bottoncino-verde ms-3" title="Scarica file">
                <i class="ph ph-download-simple"></i>
              </a>';
    
    // Bottone elimina
    $html .= '<button type="button" title="elimina allegato" data-bs-toggle="modal" data-bs-target="#eliminaFile" class="bottoncino-rosso ms-3" 
                     data-file-id="' . esc_attr($file_id) . '" data-file-name="' . esc_attr($filename) . '">
                <i class="ph ph-trash"></i>
              </button>';
    
    $html .= '</div>';
    
    return $html;
}

/**
 * Valida e sanitizza i dati di input per le cartelle
 * 
 * @param array $post_data Dati POST
 * @param string $action Azione da validare
 * @return array|WP_Error Dati validati o errore
 */
function validate_cartella_data($post_data, $action = 'create') {
    $errors = array();
    
    // Nome cartella
    if (empty($post_data['nome']) || strlen($post_data['nome']) > 100) {
        $errors[] = 'Nome cartella non valido (max 100 caratteri)';
    }
    
    // Descrizione cartella
    if (isset($post_data['descrizione']) && strlen($post_data['descrizione']) > 500) {
        $errors[] = 'Descrizione cartella troppo lunga (max 500 caratteri)';
    }
    
    // Per modifica, verifica che l'ID esista
    if ($action === 'update' && (empty($post_data['id']) || !get_post($post_data['id']))) {
        $errors[] = 'Cartella non trovata';
    }
    
    if (!empty($errors)) {
        return new WP_Error('validation_error', implode(', ', $errors));
    }
    
    return array(
        'nome' => sanitize_text_field($post_data['nome']),
        'descrizione' => isset($post_data['descrizione']) ? sanitize_textarea_field($post_data['descrizione']) : '',
        'id' => isset($post_data['id']) ? intval($post_data['id']) : 0
    );
}

/**
 * Pulisce la cache del file manager
 * 
 * @param int|null $cartella_id ID della cartella specifica (opzionale)
 */
function clear_file_manager_cache($cartella_id = null) {
    // Pulisce tutta la cache del file manager
    wp_cache_flush_group('file_manager');
    
    // Se specificata una cartella, pulisce anche la cache dei file
    if ($cartella_id) {
        $cache_keys = array(
            'cartelle_with_files_1_50',
            'cartelle_with_files_1_100',
            'cartelle_with_files_1_200'
        );
        
        foreach ($cache_keys as $key) {
            wp_cache_delete($key, 'file_manager');
        }
    }
}

/**
 * Ottiene statistiche sui file
 * 
 * @return array Statistiche sui file
 */
function get_file_manager_stats() {
    $cache_key = 'file_manager_stats';
    $stats = wp_cache_get($cache_key, 'file_manager');
    
    if ($stats !== false) {
        return $stats;
    }
    
    global $wpdb;
    
    $stats = array(
        'total_cartelle' => 0,
        'total_files' => 0,
        'total_size' => 0,
        'file_types' => array()
    );
    
    // Conta cartelle
    $stats['total_cartelle'] = $wpdb->get_var("
        SELECT COUNT(*) 
        FROM {$wpdb->posts} 
        WHERE post_type = 'folder' 
        AND post_status = 'publish'
    ");
    
    // Conta file e dimensioni
    $file_stats = $wpdb->get_row("
        SELECT 
            COUNT(*) as total_files,
            SUM(CAST(meta_value AS UNSIGNED)) as total_size
        FROM {$wpdb->posts} p
        LEFT JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id AND pm.meta_key = '_wp_attachment_metadata'
        WHERE p.post_type = 'attachment'
        AND p.post_status = 'inherit'
    ");
    
    if ($file_stats) {
        $stats['total_files'] = intval($file_stats->total_files);
        $stats['total_size'] = intval($file_stats->total_size);
    }
    
    // Tipi di file più comuni
    $file_types = $wpdb->get_results("
        SELECT 
            SUBSTRING_INDEX(p.post_mime_type, '/', 1) as type,
            COUNT(*) as count
        FROM {$wpdb->posts} p
        WHERE p.post_type = 'attachment'
        AND p.post_status = 'inherit'
        GROUP BY SUBSTRING_INDEX(p.post_mime_type, '/', 1)
        ORDER BY count DESC
        LIMIT 5
    ");
    
    foreach ($file_types as $type) {
        $stats['file_types'][$type->type] = intval($type->count);
    }
    
    // Cache per 10 minuti
    wp_cache_set($cache_key, $stats, 'file_manager', 600);
    
    return $stats;
}

/**
 * Ottimizza le immagini esistenti
 * 
 * @param int $attachment_id ID dell'attachment
 * @return bool|WP_Error Successo o errore
 */
function optimize_attachment_image($attachment_id) {
    $file_path = get_attached_file($attachment_id);
    
    if (!$file_path || !file_exists($file_path)) {
        return new WP_Error('file_not_found', 'File non trovato');
    }
    
    // Verifica che sia un'immagine
    $image_info = getimagesize($file_path);
    if (!$image_info) {
        return new WP_Error('not_an_image', 'Il file non è un\'immagine');
    }
    
    // Ottimizza solo se l'immagine è troppo grande
    $max_width = 1920;
    $max_height = 1080;
    
    if ($image_info[0] <= $max_width && $image_info[1] <= $max_height) {
        return true; // Già ottimizzata
    }
    
    // Ridimensiona l'immagine
    $editor = wp_get_image_editor($file_path);
    
    if (is_wp_error($editor)) {
        return $editor;
    }
    
    $editor->resize($max_width, $max_height, false);
    $result = $editor->save($file_path);
    
    if (is_wp_error($result)) {
        return $result;
    }
    
    // Aggiorna i metadati
    wp_update_attachment_metadata($attachment_id, wp_generate_attachment_metadata($attachment_id, $file_path));
    
    return true;
}

/**
 * Hook per pulire la cache quando vengono modificati file o cartelle
 */
add_action('save_post', function($post_id, $post) {
    if ($post->post_type === 'folder' || $post->post_type === 'attachment') {
        clear_file_manager_cache($post_id);
    }
}, 10, 2);

add_action('delete_post', function($post_id, $post) {
    if ($post->post_type === 'folder' || $post->post_type === 'attachment') {
        clear_file_manager_cache($post_id);
    }
}, 10, 2);
?>
