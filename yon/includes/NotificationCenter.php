<?php
/**
 * NotificationCenter - Centro notifiche centralizzato per l'invio di email
 * 
 * Questa classe gestisce l'invio di email attraverso PHPMailer con configurazione SMTP centralizzata.
 * Può essere utilizzata da qualsiasi funzione del sistema per inviare notifiche email.
 * 
 * Esempio di utilizzo:
 * $notification = new NotificationCenter();
 * $notification->send([
 *     'to' => ['email1@example.com', 'email2@example.com'],
 *     'subject' => 'Titolo email',
 *     'body' => '<h1>Contenuto HTML</h1><p>Può contenere <a href="...">link</a></p>'
 * ]);
 */

// Carica PHPMailer se necessario
if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
    require_once(get_template_directory() . '/PHPMailer/src/PHPMailer.php');
    require_once(get_template_directory() . '/PHPMailer/src/SMTP.php');
    require_once(get_template_directory() . '/PHPMailer/src/Exception.php');
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class NotificationCenter {
    
    /**
     * Configurazione SMTP predefinita
     */
    private $smtp_config = array(
        'host' => 'mail.edg-crm.it',
        'port' => 465,
        'encryption' => 'ssl',
        'username' => 'noreply@edg-crm.it',
        'password' => 'GdeGde_2024',
        'from_email' => 'noreply@edg-crm.it',
        'from_name' => 'EasyLead CRM'
    );
    
    /**
     * Abilita/disabilita logging degli errori
     */
    private $enable_logging = true;
    
    /**
     * Costruttore
     * 
     * @param array $custom_config Configurazione SMTP personalizzata (opzionale)
     */
    public function __construct($custom_config = array()) {
        // Se viene fornita una configurazione personalizzata, uniscila a quella predefinita
        if (!empty($custom_config)) {
            $this->smtp_config = array_merge($this->smtp_config, $custom_config);
        }
    }
    
    /**
     * Invia una notifica email
     * 
     * @param array $params Parametri dell'email:
     *   - 'to' (array|string): Indirizzo/i email destinatario/i (obbligatorio)
     *   - 'subject' (string): Oggetto dell'email (obbligatorio)
     *   - 'body' (string): Corpo dell'email in HTML (obbligatorio)
     *   - 'alt_body' (string): Versione testo dell'email (opzionale)
     *   - 'cc' (array|string): Indirizzo/i email in copia (opzionale)
     *   - 'bcc' (array|string): Indirizzo/i email in copia nascosta (opzionale)
     *   - 'reply_to' (array|string): Indirizzo/i email per risposta (opzionale)
     *   - 'attachments' (array): Array di percorsi file da allegare (opzionale)
     * 
     * @return array Risultato dell'invio:
     *   - 'success' (bool): true se l'invio è riuscito
     *   - 'message' (string): Messaggio di successo o errore
     *   - 'error_info' (string): Informazioni dettagliate sull'errore (se presente)
     */
    public function send($params) {
        // Validazione parametri obbligatori
        if (empty($params['to'])) {
            return $this->error('Destinatario email non specificato');
        }
        
        if (empty($params['subject'])) {
            return $this->error('Oggetto email non specificato');
        }
        
        if (empty($params['body'])) {
            return $this->error('Corpo email non specificato');
        }
        
        // Normalizza destinatari in array
        $to = is_array($params['to']) ? $params['to'] : array($params['to']);
        
        // Verifica che tutti gli indirizzi email siano validi
        foreach ($to as $email) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $this->error("Indirizzo email non valido: {$email}");
            }
        }
        
        try {
            $mail = new PHPMailer(true);
            
            // Configurazione SMTP
            $mail->isSMTP();
            $mail->Host = $this->smtp_config['host'];
            $mail->SMTPSecure = $this->smtp_config['encryption'];
            $mail->SMTPAuth = true;
            $mail->Username = $this->smtp_config['username'];
            $mail->Password = $this->smtp_config['password'];
            $mail->Port = $this->smtp_config['port'];
            
            // Opzioni SMTP per evitare problemi con certificati SSL
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );
            
            // Timeout aumentato per connessioni lente
            $mail->Timeout = 60;
            
            // Configurazione mittente
            $mail->setFrom(
                $this->smtp_config['from_email'],
                $this->smtp_config['from_name']
            );
            
            // Aggiungi destinatari
            foreach ($to as $email) {
                $mail->addAddress($email);
            }
            
            // Aggiungi CC se specificato
            if (!empty($params['cc'])) {
                $cc = is_array($params['cc']) ? $params['cc'] : array($params['cc']);
                foreach ($cc as $email) {
                    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $mail->addCC($email);
                    }
                }
            }
            
            // Aggiungi BCC se specificato
            if (!empty($params['bcc'])) {
                $bcc = is_array($params['bcc']) ? $params['bcc'] : array($params['bcc']);
                foreach ($bcc as $email) {
                    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $mail->addBCC($email);
                    }
                }
            }
            
            // Aggiungi Reply-To se specificato
            if (!empty($params['reply_to'])) {
                $reply_to = is_array($params['reply_to']) ? $params['reply_to'] : array($params['reply_to']);
                foreach ($reply_to as $email) {
                    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        $mail->addReplyTo($email);
                    }
                }
            }
            
            // Contenuto email (UTF-8 per lettere accentate)
            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';
            $mail->isHTML(true);
            $mail->Subject = $params['subject'];
            $mail->Body = $params['body'];
            
            // Versione testo alternativo (se specificata)
            if (!empty($params['alt_body'])) {
                $mail->AltBody = $params['alt_body'];
            } else {
                // Genera automaticamente versione testo da HTML
                $mail->AltBody = strip_tags($params['body']);
            }
            
            // Aggiungi allegati se specificati
            if (!empty($params['attachments']) && is_array($params['attachments'])) {
                foreach ($params['attachments'] as $attachment) {
                    if (is_array($attachment)) {
                        // Formato: ['path' => '/path/to/file.pdf', 'name' => 'filename.pdf']
                        $path = isset($attachment['path']) ? $attachment['path'] : $attachment[0];
                        $name = isset($attachment['name']) ? $attachment['name'] : basename($path);
                        if (file_exists($path)) {
                            $mail->addAttachment($path, $name);
                        }
                    } else {
                        // Formato semplice: '/path/to/file.pdf'
                        if (file_exists($attachment)) {
                            $mail->addAttachment($attachment);
                        }
                    }
                }
            }
            
            // Invia email
            if ($mail->send()) {
                $recipients_str = implode(', ', $to);
                $this->log("Email inviata con successo a: {$recipients_str} - Oggetto: {$params['subject']}");
                return array(
                    'success' => true,
                    'message' => "Email inviata con successo a " . count($to) . " destinatario/i",
                    'recipients' => $to
                );
            } else {
                $error_info = $mail->ErrorInfo;
                $this->log("Errore invio email: {$error_info}", 'error');
                return $this->error("Errore durante l'invio dell'email", $error_info);
            }
            
        } catch (Exception $e) {
            $error_message = $e->getMessage();
            $this->log("Eccezione durante invio email: {$error_message}", 'error');
            return $this->error("Eccezione durante l'invio dell'email: {$error_message}");
        }
    }
    
    /**
     * Metodo helper per inviare email a più destinatari con lo stesso contenuto
     * 
     * @param array|string $to Destinatari (array o stringa singola)
     * @param string $subject Oggetto email
     * @param string $body Corpo email HTML
     * @param array $options Opzioni aggiuntive (cc, bcc, attachments, ecc.)
     * 
     * @return array Risultato dell'invio
     */
    public function sendNotification($to, $subject, $body, $options = array()) {
        $params = array_merge(array(
            'to' => $to,
            'subject' => $subject,
            'body' => $body
        ), $options);
        
        return $this->send($params);
    }
    
    /**
     * Metodo helper per inviare email a utenti WordPress per ruolo
     * 
     * @param array|string $roles Ruolo/i WordPress (es. 'administrator' o ['administrator', 'agentehr'])
     * @param string $subject Oggetto email
     * @param string $body Corpo email HTML
     * @param array $options Opzioni aggiuntive
     * 
     * @return array Risultato dell'invio
     */
    public function sendToRoles($roles, $subject, $body, $options = array()) {
        $roles = is_array($roles) ? $roles : array($roles);
        $recipients = array();
        
        foreach ($roles as $role) {
            $users = get_users(array('role' => $role));
            foreach ($users as $user) {
                if (!empty($user->user_email)) {
                    $recipients[] = $user->user_email;
                }
            }
        }
        
        if (empty($recipients)) {
            return $this->error('Nessun utente trovato per i ruoli specificati');
        }
        
        // Rimuovi duplicati
        $recipients = array_unique($recipients);
        
        $params = array_merge(array(
            'to' => $recipients,
            'subject' => $subject,
            'body' => $body
        ), $options);
        
        return $this->send($params);
    }
    
    /**
     * Genera un array di errore standardizzato
     * 
     * @param string $message Messaggio di errore
     * @param string $error_info Informazioni aggiuntive sull'errore
     * 
     * @return array Array di errore
     */
    private function error($message, $error_info = '') {
        $result = array(
            'success' => false,
            'message' => $message
        );
        
        if (!empty($error_info)) {
            $result['error_info'] = $error_info;
        }
        
        return $result;
    }
    
    /**
     * Log messaggi (se abilitato)
     * 
     * @param string $message Messaggio da loggare
     * @param string $level Livello di log ('info', 'error', 'warning')
     */
    private function log($message, $level = 'info') {
        if ($this->enable_logging) {
            $log_message = "[NotificationCenter] [{$level}] {$message}";
            error_log($log_message);
        }
    }
    
    /**
     * Abilita/disabilita logging
     * 
     * @param bool $enable true per abilitare, false per disabilitare
     */
    public function setLogging($enable) {
        $this->enable_logging = (bool)$enable;
    }
}
