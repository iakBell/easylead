<?php
/**
 * Configurazione Cloudflare R2 (Object Storage compatibile S3)
 * 
 * Questo file contiene le configurazioni per connettersi a Cloudflare R2
 * Utilizza chiamate HTTP dirette senza dipendenze esterne (no Composer)
 */

// Previeni accesso diretto (ma permette quando incluso da WordPress)
if (!defined('ABSPATH') && !function_exists('get_template_directory')) {
    exit;
}

// Configurazioni Cloudflare R2
define('S3_ENABLED', true); // Imposta a true quando sei pronto per usare R2

// Credenziali Cloudflare R2
// Ottienile da: Cloudflare Dashboard > R2 > Manage R2 API Tokens
define('S3_ACCESS_KEY', 'f2bf9d18befae58251ffd8b599acea93'); // R2 Access Key ID
define('S3_SECRET_KEY', '7ef7ed57863c997a90fbc9c066a3c1e135de31b5b8c9be905047e537439acb7b'); // R2 Secret Access Key

// Configurazione Bucket
define('S3_BUCKET_NAME', 'easyleadtiberus'); // Nome del bucket R2

// Endpoint Cloudflare R2
// Formato: https://<account-id>.r2.cloudflarestorage.com
// Trova il tuo Account ID in: Cloudflare Dashboard > R2 > Overview
define('S3_ENDPOINT', 'https://25529b265467ab23e6f77416555e2eff.eu.r2.cloudflarestorage.com'); // Endpoint completo (es: https://abc123def456.r2.cloudflarestorage.com)
// Oppure lascia vuoto e usa S3_ACCOUNT_ID (il sistema costruirà l'endpoint automaticamente)
define('S3_ACCOUNT_ID', ''); // Account ID Cloudflare (alternativa a S3_ENDPOINT)

// Regione (usata per la firma delle richieste, non è critica per R2)
define('S3_REGION', 'us-east-1'); // Usa 'us-east-1' per Cloudflare R2 (richiesto per la firma AWS)

// Path style endpoint (sempre true per Cloudflare R2)
define('S3_USE_PATH_STYLE', true); // true per Cloudflare R2

// Cartella base nel bucket per questo progetto
define('S3_BASE_FOLDER', 'easylead-drive/');

// URL pubblico per accedere ai file (se il bucket è pubblico)
// Lascia vuoto se usi signed URLs
define('S3_PUBLIC_URL', '');

// Tempo di validità dei link firmati (in secondi)
define('S3_SIGNED_URL_EXPIRY', 3600); // 1 ora

// Dimensione massima upload (in MB)
define('S3_MAX_UPLOAD_SIZE', 100);

// Tipi di file consentiti
define('S3_ALLOWED_TYPES', [
    'image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp',
    'application/pdf',
    'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'application/vnd.ms-powerpoint', 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    'text/plain', 'text/csv',
    'application/zip', 'application/x-zip-compressed',
    'video/mp4', 'video/quicktime',
    'audio/mpeg', 'audio/mp3'
]);

// Modalità di debug
define('S3_DEBUG', true);

/**
 * Restituisce le configurazioni S3 come array
 */
function get_s3_config() {
    // Costruisci endpoint se non fornito ma abbiamo Account ID
    $endpoint = S3_ENDPOINT;
    if (empty($endpoint) && !empty(S3_ACCOUNT_ID)) {
        $endpoint = 'https://' . S3_ACCOUNT_ID . '.r2.cloudflarestorage.com';
    }
    
    // Usa 'auto' come regione predefinita per R2
    $region = S3_REGION;
    if ($region === 'auto' || empty($region)) {
        $region = 'auto'; // Cloudflare R2 non richiede una regione specifica
    }
    
    return [
        'enabled' => S3_ENABLED,
        'credentials' => [
            'key' => S3_ACCESS_KEY,
            'secret' => S3_SECRET_KEY,
        ],
        'bucket' => S3_BUCKET_NAME,
        'region' => $region,
        'endpoint' => $endpoint,
        'account_id' => S3_ACCOUNT_ID,
        'use_path_style_endpoint' => S3_USE_PATH_STYLE,
    ];
}

