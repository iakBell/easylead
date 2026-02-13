<?php
/**
 * OTPManager Class
 * 
 * Gestisce la generazione, validazione e gestione degli OTP (One-Time Password)
 */

// Previeni accesso diretto
if (!defined('ABSPATH') && !function_exists('get_template_directory')) {
    exit;
}

// Carica PHPMailer se necessario
if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    if (function_exists('get_template_directory')) {
        require_once(get_template_directory() . '/PHPMailer/src/PHPMailer.php');
        require_once(get_template_directory() . '/PHPMailer/src/SMTP.php');
        require_once(get_template_directory() . '/PHPMailer/src/Exception.php');
    }
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class OTPManager {
    private $table_name;
    private $default_expiry_minutes = 10; // Scadenza predefinita: 10 minuti
    private $otp_length = 6; // Lunghezza OTP: 6 cifre
    
    public function __construct() {
        global $wpdb;
        $this->table_name = $wpdb->prefix . 'otp_codes';
    }
    
    /**
     * Genera un nuovo OTP
     * 
     * @param string $identifier Identificatore univoco (es. email, telefono, user_id)
     * @param string $purpose Scopo dell'OTP (es. 'login', 'verification', 'password_reset')
     * @param int $expiry_minutes Minuti di validità (default: 10)
     * @return array|false Array con 'otp' e 'id' in caso di successo, false in caso di errore
     */
    public function generateOTP($identifier, $purpose = 'verification', $expiry_minutes = null) {
        global $wpdb;
        
        if (empty($identifier)) {
            return false;
        }
        
        // Usa scadenza predefinita se non specificata
        if ($expiry_minutes === null) {
            $expiry_minutes = $this->default_expiry_minutes;
        }
        
        // Genera OTP numerico di 6 cifre
        $otp = $this->generateNumericOTP($this->otp_length);
        
        // Calcola data di scadenza usando il timezone WordPress (Europe/Rome)
        // current_time('timestamp') restituisce il timestamp nel timezone WordPress
        $current_timestamp = current_time('timestamp');
        $expires_timestamp = $current_timestamp + ($expiry_minutes * 60);
        
        // Converte il timestamp in formato MySQL usando il timezone WordPress
        // Imposta temporaneamente il timezone a Europe/Rome per il calcolo
        $original_timezone = date_default_timezone_get();
        date_default_timezone_set('Europe/Rome');
        $expires_at = date('Y-m-d H:i:s', $expires_timestamp);
        date_default_timezone_set($original_timezone);
        
        $created_at = current_time('mysql');
        
        // Invalida eventuali OTP precedenti per lo stesso identificatore e scopo
        $this->invalidateOTPs($identifier, $purpose);
        
        // Inserisci nuovo OTP nel database
        $result = $wpdb->insert(
            $this->table_name,
            array(
                'identifier' => sanitize_text_field($identifier),
                'otp_code' => $otp,
                'purpose' => sanitize_text_field($purpose),
                'expires_at' => $expires_at,
                'created_at' => $created_at,
                'used' => 0,
                'attempts' => 0
            ),
            array('%s', '%s', '%s', '%s', '%s', '%d', '%d')
        );
        
        if ($result === false) {
            error_log('OTPManager Error: ' . $wpdb->last_error);
            return false;
        }
        
        $otp_id = $wpdb->insert_id;
        
        // Invia OTP automaticamente via email o SMS
        $this->sendOTP($identifier, $otp, $purpose, $expires_at);
        
        return array(
            'otp' => $otp,
            'id' => $otp_id,
            'expires_at' => $expires_at
        );
    }
    
    /**
     * Invia OTP via email o SMS
     * 
     * @param string $identifier Identificatore (email o telefono)
     * @param string $otp_code Codice OTP
     * @param string $purpose Scopo dell'OTP
     * @param string $expires_at Data di scadenza
     * @return bool Successo dell'invio
     */
    private function sendOTP($identifier, $otp_code, $purpose, $expires_at) {
        // Determina se è un'email o un telefono
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            return $this->sendOTPByEmail($identifier, $otp_code, $purpose, $expires_at);
        } elseif ($this->isPhoneNumber($identifier)) {
            return $this->sendOTPBySMS($identifier, $otp_code, $purpose, $expires_at);
        } else {
            // Se non è né email né telefono, prova comunque come email
            // (potrebbe essere un user_id che ha un'email associata)
            $user = get_user_by('login', $identifier);
            if (!$user) {
                $user = get_user_by('email', $identifier);
            }
            if ($user && !empty($user->user_email)) {
                return $this->sendOTPByEmail($user->user_email, $otp_code, $purpose, $expires_at);
            }
            error_log("OTPManager: Impossibile determinare il metodo di invio per identifier: {$identifier}");
            return false;
        }
    }
    
    /**
     * Verifica se una stringa è un numero di telefono
     * 
     * @param string $identifier Identificatore da verificare
     * @return bool
     */
    private function isPhoneNumber($identifier) {
        // Rimuovi spazi, trattini, parentesi e il prefisso +
        $cleaned = preg_replace('/[\s\-\(\)\+]/', '', $identifier);
        // Verifica se contiene solo numeri e ha una lunghezza ragionevole (6-15 cifre)
        return preg_match('/^\d{6,15}$/', $cleaned);
    }
    
    /**
     * Invia OTP via email
     * 
     * @param string $email Indirizzo email
     * @param string $otp_code Codice OTP
     * @param string $purpose Scopo dell'OTP
     * @param string $expires_at Data di scadenza
     * @return bool Successo dell'invio
     */
    private function sendOTPByEmail($email, $otp_code, $purpose, $expires_at) {
        // Carica EmailManager o PHPMailer
        if (!class_exists('EmailManager')) {
            require_once(get_template_directory() . '/EmailManager.php');
        }
        
        // Traduci lo scopo in italiano
        $purpose_text = array(
            'verification' => 'Verifica',
            'login' => 'Accesso',
            'password_reset' => 'Reset Password',
            'transaction' => 'Transazione'
        );
        $purpose_label = isset($purpose_text[$purpose]) ? $purpose_text[$purpose] : $purpose;
        
        // Formatta la data di scadenza usando il timezone Europe/Rome
        $original_timezone = date_default_timezone_get();
        date_default_timezone_set('Europe/Rome');
        $expires_formatted = date('d/m/Y H:i', strtotime($expires_at));
        date_default_timezone_set($original_timezone);
        
        // Crea il corpo dell'email
        $subject = 'Codice OTP - ' . $purpose_label . ' - EasyLead';
        $body = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background-color: #0047B2; color: white; padding: 20px; text-align: center; }
                .content { background-color: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
                .otp-code { background-color: #fff; border: 2px solid #0047B2; border-radius: 8px; padding: 20px; text-align: center; margin: 20px 0; }
                .otp-code span { font-size: 32px; font-weight: bold; color: #0047B2; letter-spacing: 5px; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
                .warning { background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; margin: 20px 0; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>Codice OTP EasyLead</h1>
                </div>
                <div class="content">
                    <p>Gentile utente,</p>
                    <p>Il tuo codice OTP per <strong>' . esc_html($purpose_label) . '</strong> è:</p>
                    <div class="otp-code">
                        <span>' . esc_html($otp_code) . '</span>
                    </div>
                    <p>Questo codice è valido fino a: <strong>' . esc_html($expires_formatted) . '</strong></p>
                    <div class="warning">
                        <strong>⚠️ Attenzione:</strong> Non condividere mai questo codice con nessuno. EasyLead non ti chiederà mai il codice OTP via telefono o email.
                    </div>
                    <p>Se non hai richiesto questo codice, ignora questa email.</p>
                    <p>Cordiali saluti,<br><strong>Team EasyLead</strong></p>
                </div>
                <div class="footer">
                    <p>Questa è un\'email automatica, non rispondere.</p>
                    <p>&copy; ' . date('Y') . ' EasyLead. Tutti i diritti riservati.</p>
                </div>
            </div>
        </body>
        </html>';
        
        try {
            // Usa PHPMailer direttamente
            $mail = new PHPMailer(true);
            
            // Configurazione SMTP
            $mail->isSMTP();
            $mail->Host = 'mail.edg-crm.it';
            $mail->SMTPSecure = "ssl";
            $mail->SMTPAuth = true;
            $mail->Username = "noreply@edg-crm.it";
            $mail->Password = "GdeGde_2024";
            $mail->Port = 465;
            
            // Contenuto email
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $body;
            $mail->setFrom('noreply@edg-crm.it', 'EasyLead');
            $mail->addAddress($email, 'Utente');
            
            if ($mail->send()) {
                error_log("OTPManager: Email inviata con successo a {$email} per OTP {$otp_code}");
                return true;
            } else {
                error_log("OTPManager: Errore invio email a {$email}: " . $mail->ErrorInfo);
                return false;
            }
        } catch (Exception $e) {
            error_log("OTPManager: Eccezione durante invio email a {$email}: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Invia OTP via SMS
     * 
     * @param string $phone_number Numero di telefono
     * @param string $otp_code Codice OTP
     * @param string $purpose Scopo dell'OTP
     * @param string $expires_at Data di scadenza
     * @return bool Successo dell'invio
     */
    private function sendOTPBySMS($phone_number, $otp_code, $purpose, $expires_at) {
        // TODO: Implementare invio SMS con servizio esterno (Twilio, MessageBird, ecc.)
        // Per ora logga solo
        error_log("OTPManager: SMS OTP richiesto per {$phone_number}: {$otp_code}");
        
        // Esempio di implementazione con Twilio (da configurare):
        /*
        if (!class_exists('Twilio\Rest\Client')) {
            require_once(get_template_directory() . '/vendor/autoload.php');
        }
        
        $account_sid = get_option('twilio_account_sid');
        $auth_token = get_option('twilio_auth_token');
        $from_number = get_option('twilio_from_number');
        
        if ($account_sid && $auth_token && $from_number) {
            $client = new \Twilio\Rest\Client($account_sid, $auth_token);
            
            // Formatta l'ora di scadenza usando il timezone Europe/Rome
            $original_timezone = date_default_timezone_get();
            date_default_timezone_set('Europe/Rome');
            $expires_time = date('H:i', strtotime($expires_at));
            date_default_timezone_set($original_timezone);
            $message = "Il tuo codice OTP EasyLead è: {$otp_code}. Valido fino a {$expires_time}. Non condividerlo con nessuno.";
            
            try {
                $client->messages->create(
                    $phone_number,
                    array(
                        'from' => $from_number,
                        'body' => $message
                    )
                );
                error_log("OTPManager: SMS inviato a {$phone_number} per OTP {$otp_code}");
                return true;
            } catch (Exception $e) {
                error_log("OTPManager: Errore invio SMS a {$phone_number}: " . $e->getMessage());
                return false;
            }
        }
        */
        
        // Per ora restituisce false (non implementato)
        return false;
    }
    
    /**
     * Valida un OTP
     * 
     * @param string $identifier Identificatore
     * @param string $otp_code Codice OTP da validare
     * @param string $purpose Scopo dell'OTP (opzionale)
     * @return array Risultato della validazione con 'valid' (bool) e 'message' (string)
     */
    public function validateOTP($identifier, $otp_code, $purpose = null) {
        global $wpdb;
        
        if (empty($identifier) || empty($otp_code)) {
            return array(
                'valid' => false,
                'message' => 'Identificatore e codice OTP sono obbligatori'
            );
        }
        
        // Trova OTP attivo per questo identificatore
        $where_clause = "identifier = %s AND otp_code = %s AND used = 0";
        $where_values = array($identifier, $otp_code);
        
        if ($purpose !== null) {
            $where_clause .= " AND purpose = %s";
            $where_values[] = $purpose;
        }
        
        $query = $wpdb->prepare(
            "SELECT * FROM {$this->table_name} WHERE {$where_clause} ORDER BY created_at DESC LIMIT 1",
            $where_values
        );
        
        $otp_record = $wpdb->get_row($query);
        
        if (!$otp_record) {
            // Incrementa tentativi falliti se esiste un OTP per questo identificatore
            $this->incrementFailedAttempts($identifier, $otp_code);
            
            return array(
                'valid' => false,
                'message' => 'Codice OTP non valido o già utilizzato'
            );
        }
        
        // Verifica scadenza usando il timezone Europe/Rome
        // current_time('timestamp') restituisce il timestamp nel timezone WordPress
        $now_timestamp = current_time('timestamp');
        
        // Imposta il timezone a Europe/Rome per il confronto
        $original_timezone = date_default_timezone_get();
        date_default_timezone_set('Europe/Rome');
        $expires_timestamp = strtotime($otp_record->expires_at);
        date_default_timezone_set($original_timezone);
        
        if ($now_timestamp > $expires_timestamp) {
            // Marca come usato (scaduto)
            $wpdb->update(
                $this->table_name,
                array('used' => 1),
                array('id' => $otp_record->id),
                array('%d'),
                array('%d')
            );
            
            return array(
                'valid' => false,
                'message' => 'Codice OTP scaduto'
            );
        }
        
        // Verifica tentativi massimi (opzionale: blocca dopo 5 tentativi falliti)
        if ($otp_record->attempts >= 5) {
            // Marca come usato (troppi tentativi)
            $wpdb->update(
                $this->table_name,
                array('used' => 1),
                array('id' => $otp_record->id),
                array('%d'),
                array('%d')
            );
            
            return array(
                'valid' => false,
                'message' => 'Troppi tentativi falliti. Genera un nuovo codice OTP.'
            );
        }
        
        // OTP valido: marca come usato
        $wpdb->update(
            $this->table_name,
            array('used' => 1, 'used_at' => $now),
            array('id' => $otp_record->id),
            array('%d', '%s'),
            array('%d')
        );
        
        return array(
            'valid' => true,
            'message' => 'Codice OTP valido',
            'otp_id' => $otp_record->id,
            'purpose' => $otp_record->purpose
        );
    }
    
    /**
     * Genera un OTP numerico
     * 
     * @param int $length Lunghezza del codice
     * @return string Codice OTP
     */
    private function generateNumericOTP($length = 6) {
        $otp = '';
        for ($i = 0; $i < $length; $i++) {
            $otp .= rand(0, 9);
        }
        return $otp;
    }
    
    /**
     * Invalida tutti gli OTP attivi per un identificatore e scopo
     * 
     * @param string $identifier Identificatore
     * @param string $purpose Scopo
     */
    private function invalidateOTPs($identifier, $purpose) {
        global $wpdb;
        
        $wpdb->update(
            $this->table_name,
            array('used' => 1),
            array(
                'identifier' => $identifier,
                'purpose' => $purpose,
                'used' => 0
            ),
            array('%d'),
            array('%s', '%s', '%d')
        );
    }
    
    /**
     * Incrementa i tentativi falliti per un OTP
     * 
     * @param string $identifier Identificatore
     * @param string $otp_code Codice OTP
     */
    private function incrementFailedAttempts($identifier, $otp_code) {
        global $wpdb;
        
        $wpdb->query($wpdb->prepare(
            "UPDATE {$this->table_name} 
             SET attempts = attempts + 1 
             WHERE identifier = %s AND otp_code = %s AND used = 0",
            $identifier,
            $otp_code
        ));
    }
    
    /**
     * Ottiene tutti gli OTP per un identificatore
     * 
     * @param string $identifier Identificatore
     * @param string $purpose Scopo (opzionale)
     * @return array Lista di OTP
     */
    public function getOTPsForIdentifier($identifier, $purpose = null) {
        global $wpdb;
        
        $where_clause = "identifier = %s";
        $where_values = array($identifier);
        
        if ($purpose !== null) {
            $where_clause .= " AND purpose = %s";
            $where_values[] = $purpose;
        }
        
        $query = $wpdb->prepare(
            "SELECT * FROM {$this->table_name} WHERE {$where_clause} ORDER BY created_at DESC",
            $where_values
        );
        
        return $wpdb->get_results($query);
    }
    
    /**
     * Ottiene tutti gli OTP (con filtri opzionali)
     * 
     * @param array $filters Filtri (used, purpose, limit, offset)
     * @return array Lista di OTP
     */
    public function getAllOTPs($filters = array()) {
        global $wpdb;
        
        $where = array('1=1');
        $where_values = array();
        
        if (isset($filters['used']) && $filters['used'] !== '') {
            $where[] = "used = %d";
            $where_values[] = intval($filters['used']);
        }
        
        if (isset($filters['purpose']) && !empty($filters['purpose'])) {
            $where[] = "purpose = %s";
            $where_values[] = $filters['purpose'];
        }
        
        if (isset($filters['identifier']) && !empty($filters['identifier'])) {
            $where[] = "identifier LIKE %s";
            $where_values[] = '%' . $wpdb->esc_like($filters['identifier']) . '%';
        }
        
        $where_clause = implode(' AND ', $where);
        $limit = isset($filters['limit']) ? intval($filters['limit']) : 100;
        $offset = isset($filters['offset']) ? intval($filters['offset']) : 0;
        
        $query = "SELECT * FROM {$this->table_name} WHERE {$where_clause} ORDER BY created_at DESC LIMIT %d OFFSET %d";
        $where_values[] = $limit;
        $where_values[] = $offset;
        
        if (!empty($where_values)) {
            $query = $wpdb->prepare($query, $where_values);
        }
        
        return $wpdb->get_results($query);
    }
    
    /**
     * Conta gli OTP (con filtri opzionali)
     * 
     * @param array $filters Filtri
     * @return int Numero di OTP
     */
    public function countOTPs($filters = array()) {
        global $wpdb;
        
        $where = array('1=1');
        $where_values = array();
        
        if (isset($filters['used']) && $filters['used'] !== '') {
            $where[] = "used = %d";
            $where_values[] = intval($filters['used']);
        }
        
        if (isset($filters['purpose']) && !empty($filters['purpose'])) {
            $where[] = "purpose = %s";
            $where_values[] = $filters['purpose'];
        }
        
        if (isset($filters['identifier']) && !empty($filters['identifier'])) {
            $where[] = "identifier LIKE %s";
            $where_values[] = '%' . $wpdb->esc_like($filters['identifier']) . '%';
        }
        
        $where_clause = implode(' AND ', $where);
        $query = "SELECT COUNT(*) FROM {$this->table_name} WHERE {$where_clause}";
        
        if (!empty($where_values)) {
            $query = $wpdb->prepare($query, $where_values);
        }
        
        return intval($wpdb->get_var($query));
    }
    
    /**
     * Elimina un OTP
     * 
     * @param int $otp_id ID dell'OTP
     * @return bool Successo dell'operazione
     */
    public function deleteOTP($otp_id) {
        global $wpdb;
        
        return $wpdb->delete(
            $this->table_name,
            array('id' => $otp_id),
            array('%d')
        ) !== false;
    }
    
    /**
     * Invalida manualmente un OTP
     * 
     * @param int $otp_id ID dell'OTP
     * @return bool Successo dell'operazione
     */
    public function invalidateOTP($otp_id) {
        global $wpdb;
        
        return $wpdb->update(
            $this->table_name,
            array('used' => 1, 'used_at' => current_time('mysql')),
            array('id' => $otp_id),
            array('%d', '%s'),
            array('%d')
        ) !== false;
    }
    
    /**
     * Pulisce gli OTP scaduti (cron job)
     * 
     * @param int $days Giorni di conservazione (default: 30)
     * @return int Numero di OTP eliminati
     */
    public function cleanupExpiredOTPs($days = 30) {
        global $wpdb;
        
        // Calcola la data di cutoff usando il timezone Europe/Rome
        $original_timezone = date_default_timezone_get();
        date_default_timezone_set('Europe/Rome');
        $cutoff_timestamp = current_time('timestamp') - ($days * 24 * 60 * 60);
        $cutoff_date = date('Y-m-d H:i:s', $cutoff_timestamp);
        $now_mysql = current_time('mysql');
        date_default_timezone_set($original_timezone);
        
        $deleted = $wpdb->query($wpdb->prepare(
            "DELETE FROM {$this->table_name} WHERE (used = 1 AND used_at < %s) OR (used = 0 AND expires_at < %s)",
            $cutoff_date,
            $now_mysql
        ));
        
        return $deleted;
    }
    
    /**
     * Ottiene statistiche OTP
     * 
     * @return array Statistiche
     */
    public function getStatistics() {
        global $wpdb;
        
        $stats = array();
        
        // Totale OTP generati
        $stats['total'] = intval($wpdb->get_var("SELECT COUNT(*) FROM {$this->table_name}"));
        
        // OTP usati
        $stats['used'] = intval($wpdb->get_var("SELECT COUNT(*) FROM {$this->table_name} WHERE used = 1"));
        
        // OTP attivi (non usati e non scaduti) - usa timestamp per confronto corretto
        $now_timestamp = current_time('timestamp');
        $original_timezone = date_default_timezone_get();
        date_default_timezone_set('Europe/Rome');
        $now_mysql = date('Y-m-d H:i:s', $now_timestamp);
        date_default_timezone_set($original_timezone);
        
        $stats['active'] = intval($wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$this->table_name} WHERE used = 0 AND expires_at > %s",
            $now_mysql
        )));
        
        // OTP scaduti (non usati ma scaduti)
        $stats['expired'] = intval($wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM {$this->table_name} WHERE used = 0 AND expires_at <= %s",
            $now_mysql
        )));
        
        // OTP per scopo
        $stats['by_purpose'] = $wpdb->get_results(
            "SELECT purpose, COUNT(*) as count FROM {$this->table_name} GROUP BY purpose",
            OBJECT_K
        );
        
        return $stats;
    }
    
    /**
     * Crea la tabella del database se non esiste
     * 
     * @return bool Successo dell'operazione
     */
    public function createTable() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE IF NOT EXISTS {$this->table_name} (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            identifier varchar(255) NOT NULL,
            otp_code varchar(10) NOT NULL,
            purpose varchar(100) NOT NULL DEFAULT 'verification',
            expires_at datetime NOT NULL,
            created_at datetime NOT NULL,
            used tinyint(1) NOT NULL DEFAULT 0,
            used_at datetime NULL,
            attempts int(11) NOT NULL DEFAULT 0,
            PRIMARY KEY (id),
            KEY identifier (identifier),
            KEY otp_code (otp_code),
            KEY purpose (purpose),
            KEY expires_at (expires_at),
            KEY used (used)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
        
        return true;
    }
}
