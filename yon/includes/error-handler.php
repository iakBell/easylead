<?php
/**
 * Error Handler per il sistema CRM
 * Gestisce centralmente errori, logging e messaggi utente
 */

if (!defined('ABSPATH')) {
    exit;
}

class CRM_Error_Handler {
    
    private static $instance = null;
    private $log_file;
    
    private function __construct() {
        $this->log_file = WP_CONTENT_DIR . '/crm-errors.log';
    }
    
    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Logga un errore nel file di log
     */
    public function log_error($message, $context = array()) {
        $timestamp = current_time('Y-m-d H:i:s');
        $user_id = get_current_user_id();
        $user_info = $user_id ? "User ID: $user_id" : "Guest";
        
        $log_entry = sprintf(
            "[%s] %s - %s - %s\n",
            $timestamp,
            $user_info,
            $message,
            !empty($context) ? json_encode($context) : ''
        );
        
        error_log($log_entry, 3, $this->log_file);
    }
    
    /**
     * Mostra un messaggio di errore formattato
     */
    public function display_error($message, $type = 'danger', $dismissible = true) {
        $dismissible_class = $dismissible ? 'alert-dismissible fade show' : '';
        $icon = $this->get_icon_for_type($type);
        
        echo "<div class='alert alert-{$type} {$dismissible_class}' role='alert'>";
        if ($dismissible) {
            echo "<button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>";
        }
        echo "<h5>{$icon} " . ucfirst($type) . "</h5>";
        echo "<p>" . esc_html($message) . "</p>";
        echo "</div>";
    }
    
    /**
     * Mostra un messaggio di successo
     */
    public function display_success($message, $dismissible = true) {
        $this->display_error($message, 'success', $dismissible);
    }
    
    /**
     * Mostra un messaggio di warning
     */
    public function display_warning($message, $dismissible = true) {
        $this->display_error($message, 'warning', $dismissible);
    }
    
    /**
     * Mostra un messaggio di info
     */
    public function display_info($message, $dismissible = true) {
        $this->display_error($message, 'info', $dismissible);
    }
    
    /**
     * Gestisce errori di WordPress
     */
    public function handle_wp_error($wp_error, $context = '') {
        if (is_wp_error($wp_error)) {
            $error_message = $wp_error->get_error_message();
            $error_code = $wp_error->get_error_code();
            
            $this->log_error("WordPress Error: {$error_message}", array(
                'error_code' => $error_code,
                'context' => $context
            ));
            
            return $error_message;
        }
        return false;
    }
    
    /**
     * Valida e sanitizza input con gestione errori
     */
    public function validate_input($input, $rules) {
        $errors = array();
        $sanitized = array();
        
        foreach ($rules as $field => $rule) {
            $value = isset($input[$field]) ? $input[$field] : '';
            
            // Sanitizzazione
            if (isset($rule['sanitize'])) {
                $sanitized[$field] = $this->sanitize_value($value, $rule['sanitize']);
            } else {
                $sanitized[$field] = sanitize_text_field($value);
            }
            
            // Validazione
            if (isset($rule['required']) && $rule['required'] && empty($sanitized[$field])) {
                $errors[] = isset($rule['error_message']) ? $rule['error_message'] : "Il campo {$field} è obbligatorio.";
            }
            
            if (isset($rule['min_length']) && strlen($sanitized[$field]) < $rule['min_length']) {
                $errors[] = "Il campo {$field} deve essere di almeno {$rule['min_length']} caratteri.";
            }
            
            if (isset($rule['max_length']) && strlen($sanitized[$field]) > $rule['max_length']) {
                $errors[] = "Il campo {$field} non può superare i {$rule['max_length']} caratteri.";
            }
            
            if (isset($rule['pattern']) && !preg_match($rule['pattern'], $sanitized[$field])) {
                $errors[] = "Il campo {$field} non ha un formato valido.";
            }
        }
        
        return array(
            'errors' => $errors,
            'data' => $sanitized
        );
    }
    
    /**
     * Sanitizza un valore secondo il tipo specificato
     */
    private function sanitize_value($value, $type) {
        switch ($type) {
            case 'text':
                return sanitize_text_field($value);
            case 'textarea':
                return sanitize_textarea_field($value);
            case 'email':
                return sanitize_email($value);
            case 'url':
                return esc_url_raw($value);
            case 'int':
                return intval($value);
            case 'float':
                return floatval($value);
            case 'html':
                return wp_kses_post($value);
            default:
                return sanitize_text_field($value);
        }
    }
    
    /**
     * Ottiene l'icona appropriata per il tipo di messaggio
     */
    private function get_icon_for_type($type) {
        $icons = array(
            'success' => '<i class="ph ph-check-circle me-2"></i>',
            'danger' => '<i class="ph ph-x-circle me-2"></i>',
            'warning' => '<i class="ph ph-warning me-2"></i>',
            'info' => '<i class="ph ph-info me-2"></i>'
        );
        
        return isset($icons[$type]) ? $icons[$type] : '';
    }
    
    /**
     * Mostra errori di validazione in formato lista
     */
    public function display_validation_errors($errors) {
        if (empty($errors)) {
            return;
        }
        
        echo "<div class='alert alert-danger'>";
        echo "<h5><i class='ph ph-warning-circle me-2'></i>Errori di validazione:</h5>";
        echo "<ul class='mb-0'>";
        foreach ($errors as $error) {
            echo "<li>" . esc_html($error) . "</li>";
        }
        echo "</ul>";
        echo "</div>";
    }
}

// Funzione helper per accesso rapido
function crm_error_handler() {
    return CRM_Error_Handler::get_instance();
}
