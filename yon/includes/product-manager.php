<?php
/**
 * Product Manager per il sistema CRM
 * Gestisce le operazioni CRUD sui prodotti in modo organizzato
 */

if (!defined('ABSPATH')) {
    exit;
}

class CRM_Product_Manager {
    
    private static $instance = null;
    private $error_handler;
    private $query_optimizer;
    
    private function __construct() {
        $this->error_handler = crm_error_handler();
        $this->query_optimizer = crm_query_optimizer();
    }
    
    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Crea un nuovo prodotto
     */
    public function create_product($data) {
        // Validazione dati
        $validation_result = $this->validate_product_data($data);
        if (!empty($validation_result['errors'])) {
            return array(
                'success' => false,
                'errors' => $validation_result['errors']
            );
        }
        
        $sanitized_data = $validation_result['data'];
        
        // Ottieni la categoria dalla tipologia
        $categoria_id = $this->get_categoria_from_tipologia($sanitized_data['nuovoProdottoTipologia']);
        
        // Prepara i dati per la creazione del post
        $post_data = array(
            'post_title'  => $sanitized_data['nuovoProdottoNome'],
            'post_status'  => 'publish',
            'post_type' => 'prodotti',
            'post_content' => $sanitized_data['nuovoProdottoContent'],
            'meta_input' => array(
                'prodDisponibile' => $sanitized_data['nuovoProdottoDisponibile'],
                'prodDescrizione' => $sanitized_data['nuovoProdottoDescrizione'],
                'prodCodice' => $sanitized_data['nuovoProdottoCodice'],
                'prodEAN' => $sanitized_data['nuovoProdottoEAN'],
                'prodPrezzoInternoEuro' => $sanitized_data['nuovoProdottoPrezzoEuro'],
                'prodPrezzoInternoCent' => $sanitized_data['nuovoProdottoPrezzoCent'],
                'prodIva' => $sanitized_data['nuovoProdottoIva'],
                'prodMarca' => $sanitized_data['nuovoProdottoMarca'],
                'prodTipologia' => $sanitized_data['nuovoProdottoTipologia'],
                'prodCategoria' => $categoria_id,
            )
        );
        
        // Crea il prodotto
        $product_id = wp_insert_post($post_data);
        
        if (is_wp_error($product_id)) {
            $error_message = $this->error_handler->handle_wp_error($product_id, 'Creazione prodotto');
            return array(
                'success' => false,
                'errors' => array($error_message)
            );
        }
        
        // Aggiorna il listino se specificato
        $listino_updated = false;
        if ($sanitized_data['nuovoProdottoListino'] && $sanitized_data['nuovoProdottoListino'] > 0) {
            $listino_updated = $this->add_product_to_listino($sanitized_data['nuovoProdottoListino'], $product_id);
        }
        
        // Log dell'operazione
        $this->error_handler->log_error("Prodotto creato con successo", array(
            'product_id' => $product_id,
            'product_name' => $sanitized_data['nuovoProdottoNome'],
            'user_id' => get_current_user_id(),
            'listino_updated' => $listino_updated
        ));
        
        return array(
            'success' => true,
            'product_id' => $product_id,
            'listino_updated' => $listino_updated
        );
    }
    
    /**
     * Valida i dati del prodotto
     */
    private function validate_product_data($data) {
        $validation_rules = array(
            'nuovoProdottoNome' => array(
                'required' => true,
                'sanitize' => 'text',
                'min_length' => 1,
                'max_length' => 255,
                'error_message' => 'Il nome del prodotto è obbligatorio.'
            ),
            'nuovoProdottoContent' => array(
                'sanitize' => 'textarea',
                'max_length' => 10000
            ),
            'nuovoProdottoDescrizione' => array(
                'sanitize' => 'text',
                'max_length' => 500
            ),
            'nuovoProdottoDisponibile' => array(
                'sanitize' => 'text'
            ),
            'nuovoProdottoCodice' => array(
                'sanitize' => 'text',
                'max_length' => 50
            ),
            'nuovoProdottoEAN' => array(
                'sanitize' => 'text',
                'max_length' => 20,
                'pattern' => '/^[0-9]*$/'
            ),
            'nuovoProdottoPrezzoEuro' => array(
                'sanitize' => 'float'
            ),
            'nuovoProdottoPrezzoCent' => array(
                'sanitize' => 'int'
            ),
            'nuovoProdottoIva' => array(
                'sanitize' => 'float'
            ),
            'nuovoProdottoMarca' => array(
                'sanitize' => 'text',
                'max_length' => 100
            ),
            'nuovoProdottoTipologia' => array(
                'required' => true,
                'sanitize' => 'int',
                'error_message' => 'La tipologia è obbligatoria.'
            ),
            'nuovoProdottoListino' => array(
                'sanitize' => 'int'
            )
        );
        
        $validation_result = $this->error_handler->validate_input($data, $validation_rules);
        $errors = $validation_result['errors'];
        
        // Validazioni aggiuntive specifiche per i prodotti
        if ($validation_result['data']['nuovoProdottoTipologia'] == 0) {
            $errors[] = 'La tipologia è obbligatoria.';
        }
        
        if ($validation_result['data']['nuovoProdottoPrezzoEuro'] < 0 || $validation_result['data']['nuovoProdottoPrezzoEuro'] > 999999) {
            $errors[] = 'Il prezzo in euro deve essere compreso tra 0 e 999999.';
        }
        
        if ($validation_result['data']['nuovoProdottoPrezzoCent'] < 0 || $validation_result['data']['nuovoProdottoPrezzoCent'] > 99) {
            $errors[] = 'I centesimi devono essere compresi tra 0 e 99.';
        }
        
        if ($validation_result['data']['nuovoProdottoIva'] < 0 || $validation_result['data']['nuovoProdottoIva'] > 100) {
            $errors[] = 'La percentuale IVA deve essere compresa tra 0 e 100.';
        }
        
        return array(
            'errors' => $errors,
            'data' => $validation_result['data']
        );
    }
    
    /**
     * Ottiene la categoria dalla tipologia
     */
    private function get_categoria_from_tipologia($tipologia_id) {
        if (!$tipologia_id || $tipologia_id <= 0) {
            return '';
        }
        
        $tipologia_post = get_post($tipologia_id);
        if (!$tipologia_post || $tipologia_post->post_type !== 'tipologie') {
            return '';
        }
        
        return get_post_meta($tipologia_id, 'tipologiaKategoriaRif', true);
    }
    
    /**
     * Aggiunge un prodotto a un listino
     */
    private function add_product_to_listino($listino_id, $product_id) {
        $listino_post = get_post($listino_id);
        if (!$listino_post || $listino_post->post_type !== 'listini') {
            return false;
        }
        
        $listinoElencoProd = get_post_meta($listino_id, 'listinoElencoProd', true);
        $listinoElencoProdEuro = get_post_meta($listino_id, 'listinoElencoProdEuro', true);
        $listinoElencoProdCent = get_post_meta($listino_id, 'listinoElencoProdCent', true);
        
        // Verifica se il prodotto è già nel listino
        if ($listinoElencoProd && strpos($listinoElencoProd, (string)$product_id) !== false) {
            return true; // Già presente
        }
        
        // Aggiungi il prodotto al listino
        if ($listinoElencoProd && $listinoElencoProd !== "") {
            $listinoElencoProd .= "," . $product_id;
            $listinoElencoProdEuro .= ",0";
            $listinoElencoProdCent .= ",00";
        } else {
            $listinoElencoProd = $product_id;
            $listinoElencoProdEuro = "0";
            $listinoElencoProdCent = "00";
        }
        
        $post_data = array(
            'ID' => $listino_id,
            'meta_input' => array(
                'listinoElencoProd' => $listinoElencoProd,
                'listinoElencoProdEuro' => $listinoElencoProdEuro,
                'listinoElencoProdCent' => $listinoElencoProdCent,
            )
        );
        
        $result = wp_update_post($post_data);
        return !is_wp_error($result);
    }
    
    /**
     * Ottiene tutti i prodotti con dati ottimizzati
     */
    public function get_all_products() {
        return $this->query_optimizer->get_products_optimized();
    }
    
    /**
     * Ottiene un prodotto specifico
     */
    public function get_product($product_id) {
        $product = get_post($product_id);
        if (!$product || $product->post_type !== 'prodotti') {
            return null;
        }
        
        $meta_data = $this->query_optimizer->get_bulk_post_meta(array($product_id), array(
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
        ));
        
        return array(
            'id' => $product_id,
            'title' => $product->post_title,
            'content' => $product->post_content,
            'meta' => isset($meta_data[$product_id]) ? $meta_data[$product_id] : array()
        );
    }
    
    /**
     * Aggiorna un prodotto esistente
     */
    public function update_product($product_id, $data) {
        // Validazione dati (simile a create_product)
        $validation_result = $this->validate_product_data($data);
        if (!empty($validation_result['errors'])) {
            return array(
                'success' => false,
                'errors' => $validation_result['errors']
            );
        }
        
        $sanitized_data = $validation_result['data'];
        
        // Ottieni la categoria dalla tipologia
        $categoria_id = $this->get_categoria_from_tipologia($sanitized_data['nuovoProdottoTipologia']);
        
        // Prepara i dati per l'aggiornamento
        $post_data = array(
            'ID' => $product_id,
            'post_title'  => $sanitized_data['nuovoProdottoNome'],
            'post_content' => $sanitized_data['nuovoProdottoContent'],
            'meta_input' => array(
                'prodDisponibile' => $sanitized_data['nuovoProdottoDisponibile'],
                'prodDescrizione' => $sanitized_data['nuovoProdottoDescrizione'],
                'prodCodice' => $sanitized_data['nuovoProdottoCodice'],
                'prodEAN' => $sanitized_data['nuovoProdottoEAN'],
                'prodPrezzoInternoEuro' => $sanitized_data['nuovoProdottoPrezzoEuro'],
                'prodPrezzoInternoCent' => $sanitized_data['nuovoProdottoPrezzoCent'],
                'prodIva' => $sanitized_data['nuovoProdottoIva'],
                'prodMarca' => $sanitized_data['nuovoProdottoMarca'],
                'prodTipologia' => $sanitized_data['nuovoProdottoTipologia'],
                'prodCategoria' => $categoria_id,
            )
        );
        
        $result = wp_update_post($post_data);
        
        if (is_wp_error($result)) {
            $error_message = $this->error_handler->handle_wp_error($result, 'Aggiornamento prodotto');
            return array(
                'success' => false,
                'errors' => array($error_message)
            );
        }
        
        // Pulisci la cache
        $this->query_optimizer->clear_cache();
        
        return array(
            'success' => true,
            'product_id' => $product_id
        );
    }
    
    /**
     * Elimina un prodotto
     */
    public function delete_product($product_id) {
        $product = get_post($product_id);
        if (!$product || $product->post_type !== 'prodotti') {
            return array(
                'success' => false,
                'errors' => array('Prodotto non trovato.')
            );
        }
        
        $result = wp_delete_post($product_id, true);
        
        if (!$result) {
            return array(
                'success' => false,
                'errors' => array('Errore durante l\'eliminazione del prodotto.')
            );
        }
        
        // Pulisci la cache
        $this->query_optimizer->clear_cache();
        
        // Log dell'operazione
        $this->error_handler->log_error("Prodotto eliminato", array(
            'product_id' => $product_id,
            'product_name' => $product->post_title,
            'user_id' => get_current_user_id()
        ));
        
        return array(
            'success' => true,
            'product_id' => $product_id
        );
    }
}

// Funzione helper per accesso rapido
function crm_product_manager() {
    return CRM_Product_Manager::get_instance();
}
