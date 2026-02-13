<?php
/**
 * S3Manager Class
 * 
 * Gestisce tutte le operazioni con Cloudflare R2 (compatibile S3)
 * Utilizza chiamate HTTP dirette senza dipendenze esterne (no Composer)
 */

// Previeni accesso diretto (ma permette quando incluso da WordPress)
if (!defined('ABSPATH') && !function_exists('get_template_directory')) {
    exit;
}

// Carica configurazione S3
if (function_exists('get_template_directory')) {
require_once(get_template_directory() . '/s3-config.php');
} else {
    // Fallback: percorso relativo
    require_once(dirname(__FILE__) . '/../s3-config.php');
}

class S3Manager {
    private $bucket;
    private $baseFolder;
    private $config;
    private $endpoint;
    private $accessKey;
    private $secretKey;
    private $region;
    
    public function __construct() {
        $this->config = get_s3_config();
        $this->bucket = S3_BUCKET_NAME;
        $this->baseFolder = S3_BASE_FOLDER;
        $this->accessKey = S3_ACCESS_KEY;
        $this->secretKey = S3_SECRET_KEY;
        $this->region = S3_REGION;
        
        // Costruisci l'endpoint Cloudflare R2
        if (!empty($this->config['endpoint'])) {
            $this->endpoint = rtrim($this->config['endpoint'], '/');
        } else if (!empty($this->config['account_id'])) {
            // Endpoint predefinito Cloudflare R2
            // Formato: https://<account-id>.r2.cloudflarestorage.com
            $this->endpoint = 'https://' . $this->config['account_id'] . '.r2.cloudflarestorage.com';
        } else {
            $this->endpoint = '';
        }
        
        // Usa 'auto' come regione se non specificata (per la firma AWS usiamo 'us-east-1' come default)
        if ($this->region === 'auto' || empty($this->region)) {
            $this->region = 'us-east-1'; // Regione di default per la firma AWS (R2 non richiede regione specifica)
        }
    }
    
    /**
     * Ottiene il baseFolder
     * 
     * @return string Base folder path
     */
    public function getBaseFolder() {
        return $this->baseFolder;
    }
    
    /**
     * Verifica se S3 è abilitato e configurato
     */
    public function isEnabled() {
        if (!S3_ENABLED) {
            return false;
        }
        if (empty($this->accessKey) || empty($this->secretKey) || empty($this->bucket)) {
            return false;
        }
        if (empty($this->endpoint)) {
            error_log('S3Manager: Endpoint non configurato');
            return false;
        }
        return true;
    }
    
    /**
     * Firma una richiesta usando AWS Signature Version 4
     * 
     * @param string $method Metodo HTTP (GET, PUT, DELETE, HEAD)
     * @param string $uri URI della richiesta
     * @param array $headers Headers della richiesta
     * @param string $payload Payload della richiesta (hash SHA256)
     * @return array Headers firmati
     */
    private function signRequest($method, $uri, $headers = [], $payload = '') {
        $timestamp = time();
        $date = gmdate('Ymd', $timestamp);
        $datetime = gmdate('Ymd\THis\Z', $timestamp);
        
        // Calcola hash del payload se non fornito
        if (empty($payload)) {
            $payload = hash('sha256', '');
        }
        
        // Estrai path e query string dall'URI
        // Gestisci sia URI relativi che assoluti
        if (strpos($uri, '?') !== false) {
            $parts = explode('?', $uri, 2);
            $canonicalPath = $parts[0];
            $queryString = $parts[1];
        } else {
            $canonicalPath = $uri;
            $queryString = '';
        }
        
        // Normalizza il path (deve iniziare con /)
        if (substr($canonicalPath, 0, 1) !== '/') {
            $canonicalPath = '/' . $canonicalPath;
        }
        
        // URL-encode il path secondo le regole AWS (slash e asterisco non vengono encoded)
        $canonicalPath = str_replace(['%2F', '%2A'], ['/', '*'], rawurlencode($canonicalPath));
        
        // Per la query string, ordina i parametri alfabeticamente e URL-encode i valori
        if (!empty($queryString)) {
            $queryParams = [];
            parse_str($queryString, $queryParams);
            ksort($queryParams);
            $sortedQueryParts = [];
            foreach ($queryParams as $key => $value) {
                $sortedQueryParts[] = rawurlencode($key) . '=' . rawurlencode($value);
            }
            $queryString = implode('&', $sortedQueryParts);
        }
        
        // Headers canonici
        $canonicalHeaders = [];
        $signedHeaders = [];
        
        // Aggiungi headers standard
        $headers['host'] = parse_url($this->endpoint, PHP_URL_HOST);
        $headers['x-amz-date'] = $datetime;
        // x-amz-content-sha256 viene aggiunto in makeRequest prima di chiamare signRequest
        if (!isset($headers['x-amz-content-sha256'])) {
            $headers['x-amz-content-sha256'] = $payload;
        }
        if (!isset($headers['content-type'])) {
            $headers['content-type'] = '';
        }
        
        // Ordina headers
        ksort($headers);
        
        foreach ($headers as $key => $value) {
            $canonicalHeaders[] = strtolower($key) . ':' . trim($value);
            $signedHeaders[] = strtolower($key);
        }
        
        $canonicalHeadersString = implode("\n", $canonicalHeaders) . "\n";
        $signedHeadersString = implode(';', $signedHeaders);
        
        // Canonical request - include la query string se presente
        $canonicalRequest = $method . "\n" .
                          $canonicalPath . "\n" .
                          $queryString . "\n" .
                          $canonicalHeadersString . "\n" .
                          $signedHeadersString . "\n" .
                          $payload;
        
        // Debug: log della canonical request per troubleshooting
        if (defined('S3_DEBUG') && S3_DEBUG) {
            error_log('S3Manager signRequest: canonicalRequest = ' . str_replace("\n", "\\n", $canonicalRequest));
        }
        
        // String to sign
        $algorithm = 'AWS4-HMAC-SHA256';
        $credentialScope = $date . '/' . $this->region . '/s3/aws4_request';
        $stringToSign = $algorithm . "\n" .
                       $datetime . "\n" .
                       $credentialScope . "\n" .
                       hash('sha256', $canonicalRequest);
        
        // Calcola la firma
        $kDate = hash_hmac('sha256', $date, 'AWS4' . $this->secretKey, true);
        $kRegion = hash_hmac('sha256', $this->region, $kDate, true);
        $kService = hash_hmac('sha256', 's3', $kRegion, true);
        $kSigning = hash_hmac('sha256', 'aws4_request', $kService, true);
        $signature = hash_hmac('sha256', $stringToSign, $kSigning);
        
        // Aggiungi Authorization header
        $authorization = $algorithm . ' ' .
                        'Credential=' . $this->accessKey . '/' . $credentialScope . ', ' .
                        'SignedHeaders=' . $signedHeadersString . ', ' .
                        'Signature=' . $signature;
        
        $headers['authorization'] = $authorization;
        
        return $headers;
    }
    
    /**
     * Esegue una richiesta HTTP a Cloudflare R2
     * 
     * @param string $method Metodo HTTP
     * @param string $key Chiave S3
     * @param array $options Opzioni aggiuntive
     * @return array Risultato della richiesta
     */
    private function makeRequest($method, $key, $options = []) {
        if (!$this->isEnabled()) {
            return ['success' => false, 'error' => 'S3 non abilitato'];
        }
        
        // Costruisci URI (Cloudflare R2 usa sempre path style)
        if (S3_USE_PATH_STYLE) {
            $uri = '/' . $this->bucket . '/' . $key;
        } else {
            // Virtual-hosted style (non usato per R2 ma supportato)
            $uri = '/' . $key;
        }
        
        // Headers iniziali
        $headers = [];
        if (isset($options['content_type'])) {
            $headers['content-type'] = $options['content_type'];
        }
        if (isset($options['metadata'])) {
            foreach ($options['metadata'] as $metaKey => $metaValue) {
                $headers['x-amz-meta-' . strtolower($metaKey)] = $metaValue;
            }
        }
        
        // Calcola hash SHA256 del payload (richiesto da Cloudflare R2)
        $payloadHash = '';
        if (isset($options['body'])) {
            $payloadHash = hash('sha256', $options['body']);
            $headers['content-length'] = strlen($options['body']);
        } else if (isset($options['file_path'])) {
            $fileContent = file_get_contents($options['file_path']);
            $payloadHash = hash('sha256', $fileContent);
            $headers['content-length'] = filesize($options['file_path']);
        } else {
            $payloadHash = hash('sha256', '');
        }
        
        // Aggiungi x-amz-content-sha256 header (richiesto da Cloudflare R2)
        $headers['x-amz-content-sha256'] = $payloadHash;
        
        // Firma la richiesta (passa l'hash come payload per la firma)
        $signedHeaders = $this->signRequest($method, $uri, $headers, $payloadHash);
        
        // Prepara headers per cURL
        $curlHeaders = [];
        foreach ($signedHeaders as $key => $value) {
            $curlHeaders[] = $key . ': ' . $value;
        }
        
        // URL completo
        $url = $this->endpoint . $uri;
        
        // Inizializza cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $curlHeaders);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30); // Timeout di 30 secondi
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); // Timeout di connessione di 10 secondi
        
        // Aggiungi body se presente
        if (isset($options['body'])) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $options['body']);
        } else if (isset($options['file_path'])) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, file_get_contents($options['file_path']));
        }
        
        // Esegui richiesta
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            error_log('S3Manager cURL Error: ' . $error);
            return ['success' => false, 'error' => $error];
        }
        
        $responseHeaders = substr($response, 0, $headerSize);
        $responseBody = substr($response, $headerSize);
        
        if ($httpCode >= 200 && $httpCode < 300) {
            return [
                'success' => true,
                'body' => $responseBody,
                'headers' => $responseHeaders,
                'http_code' => $httpCode
            ];
        } else {
            error_log('S3Manager HTTP Error ' . $httpCode . ': ' . $responseBody);
            return [
                'success' => false,
                'error' => 'HTTP ' . $httpCode . ': ' . $responseBody,
                'http_code' => $httpCode
            ];
        }
    }
    
    /**
     * Upload di un file su Cloudflare R2
     * 
     * @param string $filePath Path del file locale
     * @param string $folder Cartella di destinazione su R2
     * @param string $fileName Nome del file su R2
     * @return array ['success' => bool, 'url' => string, 'key' => string, 'error' => string]
     */
    public function uploadFile($filePath, $folder, $fileName = null) {
        if (!$this->isEnabled()) {
            return ['success' => false, 'error' => 'S3 non abilitato'];
        }
        
        if (!file_exists($filePath)) {
            return ['success' => false, 'error' => 'File non trovato'];
        }
        
        // Genera nome file se non fornito
        if ($fileName === null) {
            $fileName = basename($filePath);
        }
        
        // Sanitize filename
        if (function_exists('sanitize_file_name')) {
        $fileName = sanitize_file_name($fileName);
        } else {
            // Fallback: sanitizzazione manuale
            $fileName = preg_replace('/[^a-zA-Z0-9._-]/', '-', $fileName);
        }
        
        // Costruisci la chiave S3
        $key = $this->baseFolder . $folder . '/' . $fileName;
        
        try {
            // Determina il content type
            $mimeType = mime_content_type($filePath);
            
            // Prepara metadata
            $metadata = [];
            if (function_exists('get_current_user_id')) {
                $metadata['uploaded-by'] = (string)get_current_user_id();
            }
            if (function_exists('current_time')) {
                $metadata['upload-date'] = current_time('mysql');
            } else {
                $metadata['upload-date'] = date('Y-m-d H:i:s');
            }
            
            // Upload del file
            $result = $this->makeRequest('PUT', $key, [
                'file_path' => $filePath,
                'content_type' => $mimeType,
                'metadata' => $metadata
            ]);
            
            if (!$result['success']) {
                return $result;
            }
            
            // Genera URL
            $url = $this->getFileUrl($key);
            
            if (S3_DEBUG) {
                error_log('S3Manager: File caricato - ' . $key);
            }
            
            return [
                'success' => true,
                'url' => $url,
                'key' => $key,
                'size' => filesize($filePath),
                'mime_type' => $mimeType
            ];
            
        } catch (Exception $e) {
            error_log('S3Manager Upload Error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    /**
     * Elimina un file da Cloudflare R2
     * 
     * @param string $key Chiave del file su R2
     * @return array ['success' => bool, 'error' => string]
     */
    public function deleteFile($key) {
        if (!$this->isEnabled()) {
            return ['success' => false, 'error' => 'S3 non abilitato'];
        }
        
        try {
            $result = $this->makeRequest('DELETE', $key);
            
            if (S3_DEBUG) {
                error_log('S3Manager: File eliminato - ' . $key);
            }
            
            return $result;
            
        } catch (Exception $e) {
            error_log('S3Manager Delete Error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    /**
     * Copia un file da una posizione all'altra su Cloudflare R2
     * 
     * @param string $sourceKey Chiave sorgente del file
     * @param string $destKey Chiave destinazione del file
     * @return array ['success' => bool, 'error' => string]
     */
    public function copyFile($sourceKey, $destKey) {
        if (!$this->isEnabled()) {
            return ['success' => false, 'error' => 'S3 non abilitato'];
        }
        
        try {
            // Usa l'operazione COPY di S3 (più efficiente di download+upload)
            $uri = '/' . $this->bucket . '/' . $destKey;
            
            // Headers per COPY
            $headers = [];
            $headers['x-amz-copy-source'] = '/' . $this->bucket . '/' . $sourceKey;
            $headers['x-amz-metadata-directive'] = 'COPY';
            
            // Calcola hash del payload (vuoto per COPY)
            $payloadHash = hash('sha256', '');
            $headers['x-amz-content-sha256'] = $payloadHash;
            
            // Firma la richiesta
            $signedHeaders = $this->signRequest('PUT', $uri, $headers, $payloadHash);
            
            // Prepara headers per cURL
            $curlHeaders = [];
            foreach ($signedHeaders as $key => $value) {
                $curlHeaders[] = $key . ': ' . $value;
            }
            
            $url = $this->endpoint . $uri;
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
            curl_setopt($ch, CURLOPT_HTTPHEADER, $curlHeaders);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HEADER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
            $error = curl_error($ch);
            curl_close($ch);
            
            if ($error) {
                error_log('S3Manager Copy Error: ' . $error);
                return ['success' => false, 'error' => $error];
            }
            
            $responseBody = substr($response, $headerSize);
            
            if ($httpCode >= 200 && $httpCode < 300) {
                if (S3_DEBUG) {
                    error_log('S3Manager: File copiato da ' . $sourceKey . ' a ' . $destKey);
                }
                return ['success' => true];
            } else {
                error_log('S3Manager Copy Error HTTP ' . $httpCode . ': ' . $responseBody);
                return ['success' => false, 'error' => 'HTTP ' . $httpCode . ': ' . $responseBody];
            }
            
        } catch (Exception $e) {
            error_log('S3Manager Copy Error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    /**
     * Scarica un file da Cloudflare R2
     * 
     * @param string $key Chiave del file su R2
     * @param string $saveTo Path locale dove salvare il file
     * @return array ['success' => bool, 'path' => string, 'error' => string]
     */
    public function downloadFile($key, $saveTo) {
        if (!$this->isEnabled()) {
            return ['success' => false, 'error' => 'S3 non abilitato'];
        }
        
        try {
            $result = $this->makeRequest('GET', $key);
            
            if (!$result['success']) {
                return $result;
            }
            
            // Salva il file
            file_put_contents($saveTo, $result['body']);
            
            return ['success' => true, 'path' => $saveTo];
            
        } catch (Exception $e) {
            error_log('S3Manager Download Error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    /**
     * Genera un URL firmato temporaneo per accedere a un file
     * 
     * @param string $key Chiave del file su R2
     * @param int $expiry Tempo di validità in secondi
     * @return string URL firmato
     */
    public function getSignedUrl($key, $expiry = null) {
        if (!$this->isEnabled()) {
            return '';
        }
        
        if ($expiry === null) {
            $expiry = S3_SIGNED_URL_EXPIRY;
        }
        
        try {
            $timestamp = time();
            $date = gmdate('Ymd', $timestamp);
            $datetime = gmdate('Ymd\THis\Z', $timestamp);
            
            // Path per path-style endpoint (Cloudflare R2)
            // Il path nella canonical request NON deve essere URL-encoded
            // Formato: /bucket/key
            $canonicalPath = '/' . $this->bucket . '/' . $key;
            
            // Query string per presigned URL
            $queryParams = [
                'X-Amz-Algorithm' => 'AWS4-HMAC-SHA256',
                'X-Amz-Credential' => $this->accessKey . '/' . $date . '/' . $this->region . '/s3/aws4_request',
                'X-Amz-Date' => $datetime,
                'X-Amz-Expires' => (string)$expiry,
                'X-Amz-SignedHeaders' => 'host'
            ];
            
            // Ordina i parametri per la canonical query string
            ksort($queryParams);
            $canonicalQueryString = '';
            foreach ($queryParams as $k => $v) {
                $canonicalQueryString .= rawurlencode($k) . '=' . rawurlencode($v) . '&';
            }
            $canonicalQueryString = rtrim($canonicalQueryString, '&');
            
            // Headers canonici
            $host = parse_url($this->endpoint, PHP_URL_HOST);
            // La canonical request richiede una riga vuota dopo gli headers
            $canonicalHeaders = 'host:' . $host . "\n\n";
            $signedHeaders = 'host';
            
            // Per presigned URLs, usa UNSIGNED-PAYLOAD (non l'hash)
            $payloadHash = 'UNSIGNED-PAYLOAD';
            
            // Canonical request (formato AWS Signature V4)
            $canonicalRequest = 'GET' . "\n" .
                              $canonicalPath . "\n" .
                              $canonicalQueryString . "\n" .
                              $canonicalHeaders .
                              $signedHeaders . "\n" .
                              $payloadHash;
            
            // String to sign
            $credentialScope = $date . '/' . $this->region . '/s3/aws4_request';
            $stringToSign = 'AWS4-HMAC-SHA256' . "\n" .
                           $datetime . "\n" .
                           $credentialScope . "\n" .
                           hash('sha256', $canonicalRequest);
            
            // Calcola la firma
            $kDate = hash_hmac('sha256', $date, 'AWS4' . $this->secretKey, true);
            $kRegion = hash_hmac('sha256', $this->region, $kDate, true);
            $kService = hash_hmac('sha256', 's3', $kRegion, true);
            $kSigning = hash_hmac('sha256', 'aws4_request', $kService, true);
            $signature = hash_hmac('sha256', $stringToSign, $kSigning);
            
            // Aggiungi la firma ai parametri della query
            $queryParams['X-Amz-Signature'] = $signature;
            
            // Costruisci la query string finale
            ksort($queryParams);
            $finalQueryString = '';
            foreach ($queryParams as $k => $v) {
                $finalQueryString .= rawurlencode($k) . '=' . rawurlencode($v) . '&';
            }
            $finalQueryString = rtrim($finalQueryString, '&');
            
            // Costruisci URL finale (path-style: endpoint/bucket/key)
            $url = $this->endpoint . '/' . $this->bucket . '/' . $key . '?' . $finalQueryString;
            
            // Debug
            if (defined('S3_DEBUG') && S3_DEBUG) {
                error_log('S3Manager Signed URL Debug:');
                error_log('  Key: ' . $key);
                error_log('  Bucket: ' . $this->bucket);
                error_log('  Region: ' . $this->region);
                error_log('  Access Key: ' . substr($this->accessKey, 0, 8) . '...');
                error_log('  Secret Key length: ' . strlen($this->secretKey));
                error_log('  Canonical Path: ' . $canonicalPath);
                error_log('  Canonical Query String: ' . $canonicalQueryString);
                error_log('  Canonical Headers: ' . str_replace("\n", "\\n", $canonicalHeaders));
                error_log('  Canonical Request (hex): ' . bin2hex($canonicalRequest));
                error_log('  Canonical Request (text): ' . str_replace("\n", "\\n", $canonicalRequest));
                error_log('  String to Sign: ' . str_replace("\n", "\\n", $stringToSign));
                error_log('  String to Sign (hex): ' . bin2hex($stringToSign));
                error_log('  Signature: ' . $signature);
                error_log('  Final URL: ' . $url);
            }
            
            return $url;
            
        } catch (Exception $e) {
            error_log('S3Manager Signed URL Error: ' . $e->getMessage());
            return '';
        }
    }
    
    /**
     * Ottiene l'URL di un file (pubblico o firmato)
     * 
     * @param string $key Chiave del file su R2
     * @return string URL del file
     */
    public function getFileUrl($key) {
        // Se c'è un URL pubblico configurato, usalo
        if (!empty(S3_PUBLIC_URL)) {
            return rtrim(S3_PUBLIC_URL, '/') . '/' . $key;
        }
        
        // Altrimenti genera un URL firmato
        return $this->getSignedUrl($key);
    }
    
    /**
     * Lista i file in una cartella
     * 
     * @param string $folder Nome della cartella
     * @return array Lista di file
     */
    public function listFiles($folder = '') {
        if (!$this->isEnabled()) {
            return [];
        }
        
        $prefix = $this->baseFolder . $folder;
        if (!empty($prefix) && substr($prefix, -1) !== '/') {
            $prefix .= '/';
        }
        
        try {
            // Costruisci query string per ListObjectsV2
            $queryString = 'list-type=2&prefix=' . rawurlencode($prefix);
            $uri = '/' . $this->bucket . '?' . $queryString;
            
            // Headers
            $headers = [];
            $headers['host'] = parse_url($this->endpoint, PHP_URL_HOST);
            $headers['x-amz-date'] = gmdate('Ymd\THis\Z');
            
            // Firma la richiesta
            $signedHeaders = $this->signRequest('GET', $uri, $headers, hash('sha256', ''));
            
            // Prepara headers per cURL
            $curlHeaders = [];
            foreach ($signedHeaders as $key => $value) {
                $curlHeaders[] = $key . ': ' . $value;
            }
            
            // URL completo
            $url = $this->endpoint . $uri;
            
            // Esegui richiesta
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $curlHeaders);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30); // Timeout di 30 secondi
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); // Timeout di connessione di 10 secondi
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            if ($error || $httpCode !== 200) {
                error_log('S3Manager List Error: HTTP ' . $httpCode . ' - ' . $error);
                return [];
            }
            
            // Parse XML response
            $xml = simplexml_load_string($response);
            if (!$xml) {
                error_log('S3Manager List Folders: Failed to parse XML response. Response length: ' . strlen($response));
                if (strlen($response) < 1000) {
                    error_log('S3Manager List Folders: XML response content: ' . $response);
                }
                return [];
            }
            
            // Debug: log del numero di oggetti trovati (sempre)
            if (isset($xml->Contents)) {
                error_log('S3Manager List Folders: Found ' . count($xml->Contents) . ' objects in XML response');
            } else {
                error_log('S3Manager List Folders: No Contents found in XML response');
            }
            
            $files = [];
            if (isset($xml->Contents)) {
                foreach ($xml->Contents as $object) {
                    $key = (string)$object->Key;
                    // Salta se è una cartella (termina con /)
                    if (substr($key, -1) === '/') {
                        continue;
                    }
                    // Estrai il nome del file dalla chiave (ultima parte dopo l'ultimo "/")
                    $fileName = basename($key);
                    $files[] = [
                        'key' => $key,
                        'name' => $fileName,
                        'size' => (int)$object->Size,
                        'modified' => strtotime((string)$object->LastModified),
                        'url' => $this->getFileUrl($key)
                    ];
                }
            }
            
            return $files;
            
        } catch (Exception $e) {
            error_log('S3Manager List Error: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Lista le cartelle (oggetti con key che termina con "/")
     * 
     * @return array Lista di cartelle con i loro file
     */
    public function listFolders() {
        if (!$this->isEnabled()) {
            return [];
        }
        
        try {
            // Lista tutti gli oggetti nel bucket (inclusi quelli che terminano con /)
            $prefix = $this->baseFolder;
            if (!empty($prefix) && substr($prefix, -1) !== '/') {
                $prefix .= '/';
            }
            
            // Costruisci query string per ListObjectsV2
            $queryString = 'list-type=2&prefix=' . rawurlencode($prefix);
            $uri = '/' . $this->bucket . '?' . $queryString;
            
            // Headers
            $headers = [];
            $headers['host'] = parse_url($this->endpoint, PHP_URL_HOST);
            $headers['x-amz-date'] = gmdate('Ymd\THis\Z');
            
            // Firma la richiesta
            $signedHeaders = $this->signRequest('GET', $uri, $headers, hash('sha256', ''));
            
            // Prepara headers per cURL
            $curlHeaders = [];
            foreach ($signedHeaders as $key => $value) {
                $curlHeaders[] = $key . ': ' . $value;
            }
            
            // URL completo
            $url = $this->endpoint . $uri;
            
            // Esegui richiesta
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $curlHeaders);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30); // Timeout di 30 secondi
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10); // Timeout di connessione di 10 secondi
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            if ($error || $httpCode !== 200) {
                error_log('S3Manager List Folders Error: HTTP ' . $httpCode . ' - ' . $error);
                if (S3_DEBUG) {
                    error_log('S3Manager List Folders Response: ' . substr($response, 0, 500));
                }
                return [];
            }
            
            // Parse XML response
            $xml = simplexml_load_string($response);
            if (!$xml) {
                error_log('S3Manager List Folders: Failed to parse XML. Response length: ' . strlen($response));
                if (strlen($response) < 2000) {
                    error_log('S3Manager List Folders: XML response content: ' . $response);
                }
                return [];
            }
            
            // Debug: log della risposta XML
            error_log('S3Manager List Folders: XML parsed successfully');
            error_log('S3Manager List Folders: baseFolder = "' . $this->baseFolder . '"');
            if (isset($xml->IsTruncated)) {
                error_log('S3Manager List Folders: IsTruncated = ' . (string)$xml->IsTruncated);
            }
            if (isset($xml->Contents)) {
                error_log('S3Manager List Folders: Found ' . count($xml->Contents) . ' objects in first page');
            } else {
                error_log('S3Manager List Folders: No Contents found in XML response');
                // Log dell'intera struttura XML per debug
                error_log('S3Manager List Folders: XML structure: ' . print_r($xml, true));
            }
            
            // Organizza per cartella
            $folders = [];
            
            // Prima passata: registra tutte le cartelle (anche vuote)
            if (isset($xml->Contents)) {
                foreach ($xml->Contents as $object) {
                    $key = (string)$object->Key;
                    
                    // Rimuovi il baseFolder dal key (gestisci sia con che senza trailing slash)
                    $baseFolderClean = rtrim($this->baseFolder, '/');
                    $relativeKey = $key;
                    if (strpos($key, $baseFolderClean) === 0) {
                        $relativeKey = substr($key, strlen($baseFolderClean));
                        // Rimuovi lo slash iniziale se presente
                        $relativeKey = ltrim($relativeKey, '/');
                    }
                    
                    // Debug: log di tutte le chiavi trovate
                    error_log('S3Manager List Folders: Processing key: ' . $key . ', relativeKey: ' . $relativeKey);
                    
                    // Se è una cartella (termina con /), registrala
                    if (substr($key, -1) === '/') {
                        $folderName = rtrim($relativeKey, '/');
                        // Rimuovi eventuali slash finali residui e spazi
                        $folderName = trim($folderName, '/');
                        if (!empty($folderName) && !isset($folders[$folderName])) {
                            $folders[$folderName] = [
                                'name' => $folderName,
                                'files' => []
                            ];
                            // Debug: log sempre
                            error_log('S3Manager List Folders: Registered folder: "' . $folderName . '" from key: ' . $key . ', relativeKey: ' . $relativeKey);
                        } else if (empty($folderName)) {
                            // Cartella root (baseFolder stesso) - salta
                            if (S3_DEBUG) {
                                error_log('S3Manager List Folders: Skipping root folder (empty folderName)');
                            }
                        }
                    }
                }
            }
            
            // Seconda passata: aggiungi i file alle cartelle
            if (isset($xml->Contents)) {
                foreach ($xml->Contents as $object) {
                    $key = (string)$object->Key;
                    
                    // Salta le cartelle stesse (terminano con /)
                    if (substr($key, -1) === '/') {
                        continue;
                    }
                    
                    // Rimuovi il baseFolder dal key (gestisci sia con che senza trailing slash)
                    $baseFolderClean = rtrim($this->baseFolder, '/');
                    $relativeKey = $key;
                    if (strpos($key, $baseFolderClean) === 0) {
                        $relativeKey = substr($key, strlen($baseFolderClean));
                        // Rimuovi lo slash iniziale se presente
                        $relativeKey = ltrim($relativeKey, '/');
                    }
                    
                    // Estrai il nome della cartella (path completo fino all'ultimo slash per supportare nidificazione)
                    $parts = explode('/', $relativeKey);
                    
                    if (count($parts) > 1) {
                        // Prendi tutto il path tranne l'ultima parte (nome file)
                        $fileName = array_pop($parts);
                        $folderName = implode('/', $parts);
                        
                        // Se non esiste ancora, crea l'array per questa cartella (supporta nidificazione)
                        if (!isset($folders[$folderName])) {
                            $folders[$folderName] = [
                                'name' => $folderName,
                                'files' => []
                            ];
                        }
                        
                        // Aggiungi il file alla cartella
                        $folders[$folderName]['files'][] = [
                            'key' => $key,
                            'name' => $fileName,
                            'size' => (int)$object->Size,
                            'modified' => strtotime((string)$object->LastModified),
                            'url' => $this->getFileUrl($key)
                        ];
                    } else {
                        // File nella root (senza cartella)
                        if (!isset($folders[''])) {
                            $folders[''] = [
                                'name' => '',
                                'files' => []
                            ];
                        }
                        $folders['']['files'][] = [
                            'key' => $key,
                            'name' => $relativeKey,
                            'size' => (int)$object->Size,
                            'modified' => strtotime((string)$object->LastModified),
                            'url' => $this->getFileUrl($key)
                        ];
                    }
                }
            }
            
            // Debug: log delle cartelle trovate (sempre)
            // Debug: log delle cartelle trovate (sempre)
            if (count($folders) > 0) {
                error_log('S3Manager List Folders: Final result - Found ' . count($folders) . ' folders: ' . implode(', ', array_keys($folders)));
            } else {
                error_log('S3Manager List Folders: Final result - NO FOLDERS FOUND!');
                // Se non ci sono cartelle, verifica se ci sono oggetti nella risposta
                if (isset($xml->Contents) && count($xml->Contents) > 0) {
                    error_log('S3Manager List Folders: But found ' . count($xml->Contents) . ' objects in response');
                    foreach ($xml->Contents as $obj) {
                        $objKey = (string)$obj->Key;
                        error_log('S3Manager List Folders: Object key: ' . $objKey);
                    }
                }
            }
            
            return $folders;
            
        } catch (Exception $e) {
            error_log('S3Manager List Folders Error: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Verifica se un file esiste su Cloudflare R2
     * 
     * @param string $key Chiave del file
     * @return bool
     */
    public function fileExists($key) {
        if (!$this->isEnabled()) {
            return false;
        }
        
        try {
            $result = $this->makeRequest('HEAD', $key);
            return $result['success'] && isset($result['http_code']) && $result['http_code'] === 200;
        } catch (Exception $e) {
            return false;
        }
    }
    
    /**
     * Crea una cartella su Cloudflare R2
     * 
     * In S3/R2 le cartelle non esistono realmente, ma si crea un oggetto vuoto
     * con una key che termina con "/" per rappresentare una cartella
     * 
     * @param string $folderName Nome della cartella
     * @param string $parentFolder Nome della cartella padre (opzionale)
     * @return array ['success' => bool, 'key' => string, 'error' => string]
     */
    public function createFolder($folderName, $parentFolder = '') {
        if (!$this->isEnabled()) {
            return ['success' => false, 'error' => 'S3 non abilitato'];
        }
        
        // Il nome della cartella dovrebbe già essere sanitizzato quando viene passato
        // Non fare ulteriore sanitizzazione per evitare doppie modifiche
        $folderName = trim($folderName, '/');
        
        if (empty($folderName)) {
            return ['success' => false, 'error' => 'Nome cartella non valido'];
        }
        
        // Costruisci il path completo: se c'è una cartella padre, la nuova cartella va dentro di essa
        $fullPath = $folderName;
        if (!empty($parentFolder)) {
            $parentFolder = trim($parentFolder, '/');
            $fullPath = $parentFolder . '/' . $folderName;
        }
        
        // Costruisci la chiave S3 (termina con / per indicare una cartella)
        $key = $this->baseFolder . $fullPath . '/';
        
        // Debug: log della chiave creata (sempre, non solo se S3_DEBUG)
        error_log('S3Manager createFolder: Creating folder with key: ' . $key . ', folderName: ' . $folderName . ', baseFolder: ' . $this->baseFolder);
        
        try {
            // Crea un oggetto vuoto con content-type application/x-directory
            // Questo è il modo standard per creare "cartelle" in S3
            $metadata = [];
            if (function_exists('get_current_user_id')) {
                $metadata['created-by'] = (string)get_current_user_id();
            }
            if (function_exists('current_time')) {
                $metadata['created-date'] = current_time('mysql');
            } else {
                $metadata['created-date'] = date('Y-m-d H:i:s');
            }
            
            $result = $this->makeRequest('PUT', $key, [
                'body' => '',
                'content_type' => 'application/x-directory',
                'metadata' => $metadata
            ]);
            
            if (!$result['success']) {
                return $result;
            }
            
            // Debug: log sempre (non solo se S3_DEBUG)
            error_log('S3Manager createFolder: Cartella creata con successo - key: ' . $key);
            
            return [
                'success' => true,
                'key' => $key
            ];
            
        } catch (Exception $e) {
            error_log('S3Manager Create Folder Error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    /**
     * Ottiene i metadati di un file
     * 
     * @param string $key Chiave del file
     * @return array Metadati del file
     */
    public function getFileMetadata($key) {
        if (!$this->isEnabled()) {
            return [];
        }
        
        try {
            $result = $this->makeRequest('HEAD', $key);
            
            if (!$result['success']) {
                return [];
            }
            
            // Parse headers
            $headers = [];
            $headerLines = explode("\n", $result['headers']);
            foreach ($headerLines as $line) {
                if (strpos($line, ':') !== false) {
                    list($name, $value) = explode(':', $line, 2);
                    $headers[strtolower(trim($name))] = trim($value);
                }
            }
            
            $metadata = [];
            foreach ($headers as $name => $value) {
                if (strpos($name, 'x-amz-meta-') === 0) {
                    $metaKey = substr($name, 11);
                    $metadata[$metaKey] = $value;
                }
            }
            
            return [
                'size' => isset($headers['content-length']) ? (int)$headers['content-length'] : 0,
                'type' => isset($headers['content-type']) ? $headers['content-type'] : '',
                'modified' => isset($headers['last-modified']) ? strtotime($headers['last-modified']) : time(),
                'metadata' => $metadata
            ];
            
        } catch (Exception $e) {
            error_log('S3Manager Metadata Error: ' . $e->getMessage());
            return [];
        }
    }
}
