<?php
/*Template name: configurazione email*/
/**
 * File di configurazione per l'invio email con PHPMailer
 * Modifica questi valori con le tue impostazioni SMTP
 */

// Configurazione SMTP
define('SMTP_HOST', 'mail.edg-crm.it'); // Server SMTP
define('SMTP_PORT', 587); // Porta SMTP (465 per SSL, 587 per TLS)
define('SMTP_USERNAME', 'info@edg-crm.it'); // La tua email
define('SMTP_PASSWORD', 'Info_!_12345'); // Password app (non la password normale)
define('SMTP_ENCRYPTION', 'tls'); // ssl per porta 465, tls per porta 587

// Configurazione alternativa (decommentare se porta 587 non funziona):
// define('SMTP_PORT', 465);
// define('SMTP_ENCRYPTION', 'ssl');

// Configurazione email
define('FROM_EMAIL', 'noreply@edg-crm.it'); // Email mittente
define('FROM_NAME', 'EasyLead'); // Nome mittente

// Configurazione PDF
define('PDF_TEMP_DIR', dirname(__FILE__) . '/pdf_temp/'); // Directory temporanea PDF
define('PDF_CLEANUP_HOURS', 24); // Ore dopo le quali eliminare i PDF

// Configurazione debug
define('DEBUG_EMAIL', false); // true per abilitare debug email
define('KEEP_PDF_AFTER_SEND', false); // true per mantenere PDF dopo invio

// Esempi di configurazione per provider comuni:

/*
// Gmail
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password'); // Usa password app, non quella normale
define('SMTP_ENCRYPTION', 'tls');

// Outlook/Hotmail
define('SMTP_HOST', 'smtp-mail.outlook.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@outlook.com');
define('SMTP_PASSWORD', 'your-password');
define('SMTP_ENCRYPTION', 'tls');

// Yahoo
define('SMTP_HOST', 'smtp.mail.yahoo.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@yahoo.com');
define('SMTP_PASSWORD', 'your-app-password');
define('SMTP_ENCRYPTION', 'tls');

// Server personalizzato
define('SMTP_HOST', 'mail.yourdomain.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'noreply@yourdomain.com');
define('SMTP_PASSWORD', 'your-password');
define('SMTP_ENCRYPTION', 'tls');
*/
?>
