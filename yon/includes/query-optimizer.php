<?php
/**
 * Query Optimizer per il sistema CRM
 * Ottimizza le query e riduce le chiamate al database
 */

if (!defined('ABSPATH')) {
    exit;
}

class CRM_Query_Optimizer {
    
    private static $instance = null;
    private $cache = array();
    private $cache_duration = 300; // 5 minuti
    
    private function __construct() {
        // Hook per pulire la cache
        add_action('save_post', array($this, 'clear_cache'));
        add_action('delete_post', array($this, 'clear_cache'));
    }
    
    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Carica tutti i post di un tipo specifico con cache
     */
    public function get_posts_cached($post_type, $args = array()) {
        $cache_key = 'posts_' . $post_type . '_' . md5(serialize($args));
        
        if (isset($this->cache[$cache_key])) {
            return $this->cache[$cache_key];
        }
        
        $default_args = array(
            'post_type' => $post_type,
            'post_status' => 'publish',
            'numberposts' => -1,
            'fields' => 'ids'
        );
        
        $args = wp_parse_args($args, $default_args);
        $posts = get_posts($args);
        
        $this->cache[$cache_key] = $posts;
        return $posts;
    }
    
    /**
     * Carica i meta fields di più post in una sola query
     */
    public function get_bulk_post_meta($post_ids, $meta_keys) {
        if (empty($post_ids) || empty($meta_keys)) {
            return array();
        }
        
        $cache_key = 'meta_' . md5(serialize($post_ids) . serialize($meta_keys));
        
        if (isset($this->cache[$cache_key])) {
            return $this->cache[$cache_key];
        }
        
        global $wpdb;
        
        $post_ids_str = implode(',', array_map('intval', $post_ids));
        $meta_keys_str = "'" . implode("','", array_map('esc_sql', $meta_keys)) . "'";
        
        $query = "
            SELECT post_id, meta_key, meta_value 
            FROM {$wpdb->postmeta} 
            WHERE post_id IN ($post_ids_str) 
            AND meta_key IN ($meta_keys_str)
        ";
        
        $results = $wpdb->get_results($query);
        
        $meta_data = array();
        foreach ($results as $row) {
            if (!isset($meta_data[$row->post_id])) {
                $meta_data[$row->post_id] = array();
            }
            $meta_data[$row->post_id][$row->meta_key] = $row->meta_value;
        }
        
        $this->cache[$cache_key] = $meta_data;
        return $meta_data;
    }
    
    /**
     * Carica i titoli di più post in una sola query
     */
    public function get_bulk_post_titles($post_ids) {
        if (empty($post_ids)) {
            return array();
        }
        
        $cache_key = 'titles_' . md5(serialize($post_ids));
        
        if (isset($this->cache[$cache_key])) {
            return $this->cache[$cache_key];
        }
        
        global $wpdb;
        
        $post_ids_str = implode(',', array_map('intval', $post_ids));
        
        $query = "
            SELECT ID, post_title 
            FROM {$wpdb->posts} 
            WHERE ID IN ($post_ids_str) 
            AND post_status = 'publish'
        ";
        
        $results = $wpdb->get_results($query);
        
        $titles = array();
        foreach ($results as $row) {
            $titles[$row->ID] = $row->post_title;
        }
        
        $this->cache[$cache_key] = $titles;
        return $titles;
    }
    
    /**
     * Carica i dati dei prodotti in modo ottimizzato
     */
    public function get_products_optimized($args = array()) {
        $default_args = array(
            'post_type' => 'prodotti',
            'post_status' => 'publish',
            'numberposts' => -1,
            'fields' => 'ids'
        );
        
        $args = wp_parse_args($args, $default_args);
        $product_ids = $this->get_posts_cached('prodotti', $args);
        
        if (empty($product_ids)) {
            return array();
        }
        
        // Carica tutti i meta fields necessari in una sola query
        $meta_keys = array(
            'prodDisponibile',
            'prodDescrizione',
            'prodCodice',
            'prodEAN',
            'prodPrezzoInternoEuro',
            'prodPrezzoInternoCent',
            'prodIva',
            'prodMarca',
            'prodCategoria',
            'prodTipologia'
        );
        
        $meta_data = $this->get_bulk_post_meta($product_ids, $meta_keys);
        $titles = $this->get_bulk_post_titles($product_ids);
        
        // Combina i dati
        $products = array();
        foreach ($product_ids as $product_id) {
            $products[$product_id] = array(
                'id' => $product_id,
                'title' => isset($titles[$product_id]) ? $titles[$product_id] : '',
                'meta' => isset($meta_data[$product_id]) ? $meta_data[$product_id] : array()
            );
        }
        
        return $products;
    }
    
    /**
     * Carica le relazioni listino-prodotto in modo ottimizzato
     */
    public function get_listini_prodotti_optimized($listino_ids) {
        if (empty($listino_ids)) {
            return array();
        }
        
        $cache_key = 'listini_prodotti_' . md5(serialize($listino_ids));
        
        if (isset($this->cache[$cache_key])) {
            return $this->cache[$cache_key];
        }
        
        $meta_keys = array(
            'listinoElencoProd',
            'listinoElencoProdEuro',
            'listinoElencoProdCent'
        );
        
        $meta_data = $this->get_bulk_post_meta($listino_ids, $meta_keys);
        $titles = $this->get_bulk_post_titles($listino_ids);
        
        $listini_prodotti = array();
        
        foreach ($listino_ids as $listino_id) {
            $prodotti_listino = isset($meta_data[$listino_id]['listinoElencoProd']) ? 
                $meta_data[$listino_id]['listinoElencoProd'] : '';
            
            if ($prodotti_listino) {
                $prodotti_ids = explode(',', $prodotti_listino);
                foreach ($prodotti_ids as $prod_id) {
                    if (!isset($listini_prodotti[$prod_id])) {
                        $listini_prodotti[$prod_id] = array();
                    }
                    $listini_prodotti[$prod_id][] = array(
                        'id' => $listino_id,
                        'titolo' => isset($titles[$listino_id]) ? $titles[$listino_id] : ''
                    );
                }
            }
        }
        
        $this->cache[$cache_key] = $listini_prodotti;
        return $listini_prodotti;
    }
    
    /**
     * Carica categorie e tipologie con cache
     */
    public function get_categories_and_typologies() {
        $cache_key = 'categories_typologies';
        
        if (isset($this->cache[$cache_key])) {
            return $this->cache[$cache_key];
        }
        
        $categorie_data = $this->get_posts_cached('kategorie');
        $tipologie_data = $this->get_posts_cached('tipologie');
        
        $categorie_titles = $this->get_bulk_post_titles($categorie_data);
        $tipologie_titles = $this->get_bulk_post_titles($tipologie_data);
        
        $result = array(
            'categorie' => array(
                'ids' => $categorie_data,
                'titles' => $categorie_titles,
                'count' => count($categorie_data)
            ),
            'tipologie' => array(
                'ids' => $tipologie_data,
                'titles' => $tipologie_titles,
                'count' => count($tipologie_data)
            )
        );
        
        $this->cache[$cache_key] = $result;
        return $result;
    }
    
    /**
     * Pulisce la cache
     */
    public function clear_cache($post_id = null) {
        $this->cache = array();
        
        // Pulisce anche la cache di WordPress se disponibile
        if (function_exists('wp_cache_flush')) {
            wp_cache_flush();
        }
    }
    
    /**
     * Ottimizza una query WP_Query
     */
    public function optimize_wp_query($query_args) {
        // Aggiungi cache se non specificato
        if (!isset($query_args['cache_results'])) {
            $query_args['cache_results'] = true;
        }
        
        // Limita i campi se non specificato
        if (!isset($query_args['fields']) && !isset($query_args['no_found_rows'])) {
            $query_args['fields'] = 'ids';
        }
        
        return $query_args;
    }
    
    /**
     * Esegue una query ottimizzata
     */
    public function query_posts_optimized($args) {
        $args = $this->optimize_wp_query($args);
        return new WP_Query($args);
    }
    
    /**
     * Pre-carica i dati per una vista
     */
    public function preload_view_data($view_type) {
        switch ($view_type) {
            case 'prodotti':
                return $this->get_products_optimized();
            case 'categorie_tipologie':
                return $this->get_categories_and_typologies();
            default:
                return array();
        }
    }
}

// Funzione helper per accesso rapido
function crm_query_optimizer() {
    return CRM_Query_Optimizer::get_instance();
}

// Hook per pulire la cache quando necessario
add_action('wp_ajax_clear_crm_cache', function() {
    if (current_user_can('manage_options')) {
        crm_query_optimizer()->clear_cache();
        wp_send_json_success('Cache cleared');
    }
    wp_send_json_error('Unauthorized');
});
